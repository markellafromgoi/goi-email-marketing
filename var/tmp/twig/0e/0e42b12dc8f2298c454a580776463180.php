<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/LeadBundle/EventListener/SearchSubscriber.php */
class __TwigTemplate_bdab9e066728b882c7cd09711bdea6d8 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<?php

namespace Mautic\\LeadBundle\\EventListener;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\ChannelBundle\\Entity\\MessageQueue;
use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\DTO\\GlobalSearchFilterDTO;
use Mautic\\CoreBundle\\Event\\CommandListEvent;
use Mautic\\CoreBundle\\Event\\GlobalSearchEvent;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\GlobalSearch;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Entity\\EmailRepository;
use Mautic\\LeadBundle\\Event\\LeadBuildSearchEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Environment;

class SearchSubscriber implements EventSubscriberInterface
{
    private \\Mautic\\LeadBundle\\Entity\\LeadRepository \$leadRepo;

    public function __construct(
        private LeadModel \$leadModel,
        private CompanyModel \$companyModel,
        private ListModel \$listModel,
        private EmailRepository \$emailRepository,
        private TranslatorInterface \$translator,
        private CorePermissions \$security,
        private Environment \$twig,
        private GlobalSearch \$globalSearch,
    ) {
        \$this->leadRepo        = \$leadModel->getRepository();
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::GLOBAL_SEARCH  => [
                [\x27onGlobalSearchForContacts\x27, 0],
                [\x27onGlobalSearchForCompanies\x27, 0],
                [\x27onGlobalSearchForSegments\x27, 0],
            ],
            CoreEvents::BUILD_COMMAND_LIST         => [\x27onBuildCommandList\x27, 0],
            LeadEvents::LEAD_BUILD_SEARCH_COMMANDS => [\x27onBuildSearchCommands\x27, 0],
        ];
    }

    public function onGlobalSearchForContacts(GlobalSearchEvent \$event): void
    {
        \$str = \$event->getSearchString();
        if (empty(\$str)) {
            return;
        }

        \$anonymous = \$this->translator->trans(\x27mautic.lead.lead.searchcommand.isanonymous\x27);
        \$mine      = \$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27);
        \$filter    = [\x27string\x27 => \$str, \x27force\x27 => \x27\x27];

        // only show results that are not anonymous so as to not clutter up things
        if (!str_contains(\$str, \"\$anonymous\")) {
            \$filter[\x27force\x27] = \" !\$anonymous\";
        }

        \$permissions = \$this->security->isGranted(
            [\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27],
            \x27RETURN_ARRAY\x27
        );

        if (\$permissions[\x27lead:leads:viewown\x27] || \$permissions[\x27lead:leads:viewother\x27]) {
            // only show own leads if the user does not have permission to view others
            if (!\$permissions[\x27lead:leads:viewother\x27]) {
                \$filter[\x27force\x27] .= \" \$mine\";
            }

            \$results = \$this->leadModel->getEntities(
                [
                    \x27limit\x27          => GlobalSearchEvent::RESULTS_LIMIT,
                    \x27filter\x27         => \$filter,
                    \x27withTotalCount\x27 => true,
                ]);

            \$this->addGlobalSearchResults(
                \$this->twig,
                \$event,
                \$results,
                \x27mautic.lead.leads\x27,
                \x27@MauticLead/SubscribedEvents/Search/global.html.twig\x27
            );
        }
    }

    public function onGlobalSearchForSegments(GlobalSearchEvent \$event): void
    {
        \$results = \$this->globalSearch->performSearch(
            new GlobalSearchFilterDTO(\$event->getSearchString()),
            \$this->listModel,
            \x27@MauticLead/SubscribedEvents/Search/global_segment.html.twig\x27
        );

        if (!empty(\$results)) {
            \$event->addResults(\x27mautic.segment.segment\x27, \$results);
        }
    }

    public function onGlobalSearchForCompanies(GlobalSearchEvent \$event): void
    {
        \$str = \$event->getSearchString();
        if (empty(\$str)) {
            return;
        }

        \$filter = [\x27string\x27 => \$str, \x27force\x27 => \x27\x27];

        \$permissions = \$this->security->isGranted(
            [\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27],
            \x27RETURN_ARRAY\x27
        );

        if (\$permissions[\x27lead:leads:viewown\x27] || \$permissions[\x27lead:leads:viewother\x27]) {
            \$results = \$this->companyModel->getEntities(
                [
                    \x27limit\x27          => GlobalSearchEvent::RESULTS_LIMIT,
                    \x27filter\x27         => \$filter,
                    \x27withTotalCount\x27 => true,
                ]);

            \$this->addGlobalSearchResults(
                \$this->twig,
                \$event,
                \$results,
                \x27mautic.company.company\x27,
                \x27@MauticLead/SubscribedEvents/Search/global_company.html.twig\x27
            );
        }
    }

    public function onBuildCommandList(CommandListEvent \$event): void
    {
        if (\$this->security->isGranted([\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27], \x27MATCH_ONE\x27)) {
            \$event->addCommands(
                \x27mautic.lead.leads\x27,
                \$this->leadModel->getCommandList()
            );
        }
    }

    /**
     * @throws \\InvalidArgumentException
     */
    public function onBuildSearchCommands(LeadBuildSearchEvent \$event): void
    {
        switch (\$event->getCommand()) {
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_read\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_read\x27, [], null, \x27en_US\x27):
                \$this->buildEmailReadQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_sent\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_sent\x27, [], null, \x27en_US\x27):
                \$this->buildEmailSentQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_queued\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_queued\x27, [], null, \x27en_US\x27):
                \$this->buildEmailQueuedQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_pending\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.email_pending\x27, [], null, \x27en_US\x27):
                \$this->buildEmailPendingQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.page_source\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.page_source\x27, [], null, \x27en_US\x27):
                \$this->buildPageHitSourceQuery(\$event);
                break;

            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.page_source_id\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.page_source_id\x27, [], null, \x27en_US\x27):
                \$this->buildPageHitSourceIdQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.import_id\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.import_id\x27, [], null, \x27en_US\x27):
                \$this->buildImportIdQuery(\$event);
                break;

            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.import_action\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.import_action\x27, [], null, \x27en_US\x27):
                \$this->buildImportActionQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.page_id\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.page_id\x27, [], null, \x27en_US\x27):
                \$this->buildPageHitIdQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.sms_sent\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.sms_sent\x27, [], null, \x27en_US\x27):
                \$this->buildSmsSentQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.web_sent\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.web_sent\x27, [], null, \x27en_US\x27):
                \$this->buildWebSentQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.mobile_sent\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.mobile_sent\x27, [], null, \x27en_US\x27):
                \$this->buildMobileSentQuery(\$event);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.campaign_membership\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.campaign_membership\x27, [], null, \x27en_US\x27):
                \$this->buildCampaignMembershipQuery(\$event);
                break;
        }
    }

    private function buildEmailPendingQuery(LeadBuildSearchEvent \$event): void
    {
        \$q       = \$event->getQueryBuilder();
        \$emailId = (int) \$event->getString();
        /** @var Email \$email */
        \$email = \$this->emailRepository->getEntity(\$emailId);
        if (null !== \$email) {
            \$variantIds = \$email->getRelatedEntityIds();
            \$nq         = \$this->emailRepository->getEmailPendingQuery(\$emailId, \$variantIds);
            if (!\$nq instanceof QueryBuilder) {
                return;
            }

            \$nq->select(\x27l.id\x27); // select only id
            \$nsql = \$nq->getSQL();
            foreach (\$nq->getParameters() as \$pk => \$pv) { // replace all parameters
                \$nsql = preg_replace(\x27/:\x27.\$pk.\x27/\x27, is_bool(\$pv) ? (int) \$pv : \$pv, \$nsql);
            }
            \$query = \$q->expr()->in(\x27l.id\x27, sprintf(\x27(%s)\x27, \$nsql));
            \$event->setSubQuery(\$query);

            return;
        }

        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27message_queue\x27,
                \x27alias\x27      => \x27mq\x27,
                \x27condition\x27  => \x27l.id = mq.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27mq.channel_id\x27,
            \x27params\x27 => [
                \x27mq.channel\x27 => \x27email\x27,
                \x27mq.status\x27  => MessageQueue::STATUS_PENDING,
            ],
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildPageHitSourceQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27page_hits\x27,
                \x27alias\x27      => \x27ph\x27,
                \x27condition\x27  => \x27l.id = ph.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27ph.source\x27,
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildPageHitSourceIdQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27page_hits\x27,
                \x27alias\x27      => \x27ph\x27,
                \x27condition\x27  => \x27l.id = ph.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27ph.source_id\x27,
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildImportIdQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27lead_event_log\x27,
                \x27alias\x27      => \x27lel\x27,
                \x27condition\x27  => \x27l.id = lel.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27lel.object_id\x27,
            \x27params\x27 => [
                \x27lel.object\x27 => \x27import\x27,
            ],
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildImportActionQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27lead_event_log\x27,
                \x27alias\x27      => \x27lel\x27,
                \x27condition\x27  => \x27l.id = lel.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27lel.action\x27,
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildPageHitIdQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27page_hits\x27,
                \x27alias\x27      => \x27ph\x27,
                \x27condition\x27  => \x27l.id = ph.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27ph.redirect_id\x27,
        ];
        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildEmailQueuedQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27message_queue\x27,
                \x27alias\x27      => \x27mq\x27,
                \x27condition\x27  => \x27l.id = mq.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27mq.channel_id\x27,
        ];

        \$alias = \$event->getAlias();
        \$q     = \$event->getQueryBuilder();
        \$expr  = \$q->expr()->and(sprintf(\x27%s = :%s\x27, \$config[\x27column\x27], \$alias));

        \$expr = \$expr->with(sprintf(\x27%s = %s\x27,
            \x27mq.channel\x27,
            \$q->createNamedParameter(\x27email\x27)
        ));

        \$expr = \$expr->with(sprintf(\x27%s IN (%s, %s)\x27,
            \x27mq.status\x27,
            \$q->createNamedParameter(MessageQueue::STATUS_PENDING),
            \$q->createNamedParameter(MessageQueue::STATUS_RESCHEDULED)
        ));

        \$this->leadRepo->applySearchQueryRelationship(\$q, \$tables, true, \$expr);
        \$event->setReturnParameters(true);
        \$event->setStrict(true);
        \$event->setSearchStatus(true);
    }

    private function buildEmailSentQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27email_stats\x27,
                \x27alias\x27      => \x27es\x27,
                \x27condition\x27  => \x27l.id = es.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27es.email_id\x27,
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildEmailReadQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27email_stats\x27,
                \x27alias\x27      => \x27es\x27,
                \x27condition\x27  => \x27l.id = es.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27es.email_id\x27,
            \x27params\x27 => [
                \x27es.is_read\x27 => 1,
            ],
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildSmsSentQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27sms_message_stats\x27,
                \x27alias\x27      => \x27ss\x27,
                \x27condition\x27  => \x27l.id = ss.lead_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27ss.sms_id\x27,
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildWebSentQuery(LeadBuildSearchEvent \$event): void
    {
        \$this->buildNotificationSentQuery(\$event);
    }

    private function buildMobileSentQuery(LeadBuildSearchEvent \$event): void
    {
        \$this->buildNotificationSentQuery(\$event, true);
    }

    /**
     * @param bool \$isMobile
     */
    private function buildNotificationSentQuery(LeadBuildSearchEvent \$event, \$isMobile = false): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27push_notification_stats\x27,
                \x27alias\x27      => \x27ns\x27,
                \x27condition\x27  => \x27l.id = ns.lead_id\x27,
            ],
            [
                \x27from_alias\x27 => \x27ns\x27,
                \x27table\x27      => \x27push_notifications\x27,
                \x27alias\x27      => \x27pn\x27,
                \x27condition\x27  => \x27pn.id = ns.notification_id\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27pn.id\x27,
            \x27params\x27 => [
                \x27pn.mobile\x27 => (int) \$isMobile,
            ],
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildCampaignMembershipQuery(LeadBuildSearchEvent \$event): void
    {
        \$tables = [
            [
                \x27from_alias\x27 => \x27l\x27,
                \x27table\x27      => \x27campaign_leads\x27,
                \x27alias\x27      => \x27lc\x27,
                \x27condition\x27  => \x27l.id = lc.lead_id and lc.manually_removed = 0\x27,
            ],
        ];

        \$config = [
            \x27column\x27 => \x27lc.campaign_id\x27,
        ];

        \$this->buildJoinQuery(\$event, \$tables, \$config);
    }

    private function buildJoinQuery(LeadBuildSearchEvent \$event, array \$tables, array \$config): void
    {
        if (!isset(\$config[\x27column\x27]) || 0 === count(\$tables)) {
            return;
        }

        \$alias = \$event->getAlias();
        \$q     = \$event->getQueryBuilder();
        \$expr  = \$q->expr()->and(sprintf(\x27%s = :%s\x27, \$config[\x27column\x27], \$alias));

        if (isset(\$config[\x27params\x27])) {
            \$params = (array) \$config[\x27params\x27];
            foreach (\$params as \$name => \$value) {
                \$param = \$q->createNamedParameter(\$value);
                \$expr  = \$expr->with(sprintf(\x27%s = %s\x27, \$name, \$param));
            }
        }

        \$this->leadRepo->applySearchQueryRelationship(\$q, \$tables, true, \$expr);

        \$event->setReturnParameters(true); // replace search string
        \$event->setStrict(true);           // don\x27t use like
        \$event->setSearchStatus(true);     // finish searching
    }

    /**
     * @param array<string, mixed> \$results
     * @param array<string, mixed> \$templateParameters
     */
    private function addGlobalSearchResults(
        Environment \$twig,
        GlobalSearchEvent \$event,
        array \$results,
        string \$resultKey,
        string \$template,
        array \$templateParameters = [],
    ): void {
        \$count = \$results[\x27count\x27] ? (int) \$results[\x27count\x27] : 0;

        if (0 === \$count) {
            return;
        }

        \$renderedResults = array_map(
            fn (\$item) => \$twig->render(\$template, array_merge([\x27item\x27 => \$item], \$templateParameters)),
            \$results[\x27results\x27]
        );

        if (\$count > GlobalSearchEvent::RESULTS_LIMIT) {
            \$renderedResults[] = \$twig->render(\$template, [
                \x27showMore\x27     => true,
                \x27searchString\x27 => \$event->getSearchString(),
                \x27remaining\x27    => \$count - GlobalSearchEvent::RESULTS_LIMIT,
            ]);
        }

        \$renderedResults[\x27count\x27] = \$count;
        \$event->addResults(\$resultKey, \$renderedResults);
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/EventListener/SearchSubscriber.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/LeadBundle/EventListener/SearchSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SearchSubscriber.php");
    }
}
