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

/* @bundles/EmailBundle/Model/EmailModel.php */
class __TwigTemplate_607ed4efa52c22772c9e8ad76b47bf2c extends Template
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

namespace Mautic\\EmailBundle\\Model;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\OptimisticLockException;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\ApiBundle\\Model\\ApiEntityLockTrait;
use Mautic\\ApiBundle\\Model\\ApiLockAwareInterface;
use Mautic\\ChannelBundle\\Entity\\MessageQueue;
use Mautic\\ChannelBundle\\Model\\MessageQueueModel;
use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\CoreBundle\\Helper\\CacheStorageHelper;
use Mautic\\CoreBundle\\Helper\\Chart\\BarChart;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelperInterface;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Mautic\\CoreBundle\\Model\\BuilderModelTrait;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Model\\TranslationModelTrait;
use Mautic\\CoreBundle\\Model\\VariantModelTrait;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Entity\\EmailRepository;
use Mautic\\EmailBundle\\Entity\\Stat;
use Mautic\\EmailBundle\\Entity\\StatDevice;
use Mautic\\EmailBundle\\Entity\\StatRepository;
use Mautic\\EmailBundle\\Event\\EmailBuilderEvent;
use Mautic\\EmailBundle\\Event\\EmailEvent;
use Mautic\\EmailBundle\\Event\\EmailOpenEvent;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\EmailBundle\\Exception\\EmailCouldNotBeSentException;
use Mautic\\EmailBundle\\Exception\\FailedToSendToContactException;
use Mautic\\EmailBundle\\Form\\Type\\EmailType;
use Mautic\\EmailBundle\\Helper\\BotRatioHelper;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\EmailBundle\\Helper\\StatsCollectionHelper;
use Mautic\\EmailBundle\\MonitoredEmail\\Mailbox;
use Mautic\\EmailBundle\\Stats\\FetchOptions\\EmailStatOptions;
use Mautic\\EmailBundle\\Stats\\Helper\\FilterTrait;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadDevice;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\DoNotContact as DNC;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\LeadBundle\\Tracker\\DeviceTracker;
use Mautic\\PageBundle\\Entity\\RedirectRepository;
use Mautic\\PageBundle\\Entity\\Trackable;
use Mautic\\PageBundle\\Entity\\TrackableRepository;
use Mautic\\PageBundle\\Model\\TrackableModel;
use Mautic\\UserBundle\\Model\\UserModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Helper\\ProgressBar;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Email>
 *
 * @implements AjaxLookupModelInterface<Email>
 */
class EmailModel extends FormModel implements AjaxLookupModelInterface, GlobalSearchInterface, ApiLockAwareInterface
{
    use VariantModelTrait;
    use TranslationModelTrait;
    use BuilderModelTrait;
    use FilterTrait;
    use ApiEntityLockTrait;

    /**
     * @var bool
     */
    protected \$updatingTranslationChildren = false;

    /**
     * @var array
     */
    protected \$emailSettings = [];

    public function __construct(
        protected IpLookupHelper \$ipLookupHelper,
        protected ThemeHelperInterface \$themeHelper,
        protected Mailbox \$mailboxHelper,
        protected MailHelper \$mailHelper,
        protected LeadModel \$leadModel,
        protected CompanyModel \$companyModel,
        protected TrackableModel \$pageTrackableModel,
        protected UserModel \$userModel,
        protected MessageQueueModel \$messageQueueModel,
        protected SendEmailToContact \$sendModel,
        private DeviceTracker \$deviceTracker,
        private RedirectRepository \$redirectRepository,
        private CacheStorageHelper \$cacheStorageHelper,
        private ContactTracker \$contactTracker,
        private DNC \$doNotContact,
        private StatsCollectionHelper \$statsCollectionHelper,
        CorePermissions \$security,
        EntityManagerInterface \$em,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
        private EmailStatModel \$emailStatModel,
        private BotRatioHelper \$botRatioHelper,
    ) {
        \$this->connection = \$em->getConnection(); // Necessary for FilterTrait
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    public function getRepository(): EmailRepository
    {
        return \$this->em->getRepository(Email::class);
    }

    public function getStatRepository(): StatRepository
    {
        return \$this->emailStatModel->getRepository();
    }

    /**
     * @return \\Mautic\\EmailBundle\\Entity\\CopyRepository
     */
    public function getCopyRepository()
    {
        return \$this->em->getRepository(\\Mautic\\EmailBundle\\Entity\\Copy::class);
    }

    /**
     * @return \\Mautic\\EmailBundle\\Entity\\StatDeviceRepository
     */
    public function getStatDeviceRepository()
    {
        return \$this->em->getRepository(StatDevice::class);
    }

    public function getPermissionBase(): string
    {
        return \x27email:emails\x27;
    }

    /**
     * @param Email \$entity
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        \$type = \$entity->getEmailType();
        if (empty(\$type)) {
            // Just in case JS failed
            \$entity->setEmailType(\x27template\x27);
        }

        // Ensure that list emails are published
        if (\x27list\x27 == \$entity->getEmailType()) {
            // Ensure that this email has the same lists assigned as the translated parent if applicable
            if (\$translationParent = \$entity->getTranslationParent()) {
                \\assert(\$translationParent instanceof Email);
                \$parentLists = \$translationParent->getLists()->toArray();
                \$entity->setLists(\$parentLists);
            }
        } else {
            // Ensure that all lists are been removed in case of a clone
            \$entity->setLists([]);
        }

        if (!\$this->updatingTranslationChildren) {
            if (!\$entity->isNew()) {
                // increase the revision
                \$revision = \$entity->getRevision();
                ++\$revision;
                \$entity->setRevision(\$revision);
            }

            // Reset a/b test if applicable
            if (\$isVariant = \$entity->isVariant()) {
                \$variantStartDate = new \\DateTime();
                \$resetVariants    = \$this->preVariantSaveEntity(\$entity, [\x27setVariantSentCount\x27, \x27setVariantReadCount\x27], \$variantStartDate);
            }

            parent::saveEntity(\$entity, \$unlock);

            if (\$isVariant) {
                \$emailIds = \$entity->getRelatedEntityIds();
                \$this->postVariantSaveEntity(\$entity, \$resetVariants, \$emailIds, \$variantStartDate);
            }

            \$this->postTranslationEntitySave(\$entity);

            // Force translations for this entity to use the same segments
            if (\x27list\x27 == \$entity->getEmailType() && \$entity->hasTranslations()) {
                \$translations                      = \$entity->getTranslationChildren()->toArray();
                \$this->updatingTranslationChildren = true;
                foreach (\$translations as \$translation) {
                    \$this->saveEntity(\$translation);
                }
                \$this->updatingTranslationChildren = false;
            }
        } else {
            parent::saveEntity(\$entity, false);
        }
    }

    /**
     * Save an array of entities.
     */
    public function saveEntities(\$entities, \$unlock = true): void
    {
        // iterate over the results so the events are dispatched on each delete
        \$batchSize = 20;
        \$i         = 0;
        foreach (\$entities as \$entity) {
            \$isNew = (\$entity->getId()) ? false : true;

            // set some defaults
            \$this->setTimestamps(\$entity, \$isNew, \$unlock);

            if (\$dispatchEvent = \$entity instanceof Email) {
                \$event = \$this->dispatchEvent(\x27pre_save\x27, \$entity, \$isNew);
            }

            \$this->getRepository()->saveEntity(\$entity, false);

            if (\$dispatchEvent) {
                \$this->dispatchEvent(\x27post_save\x27, \$entity, \$isNew, \$event);
            }

            if (0 === ++\$i % \$batchSize) {
                \$this->em->flush();
            }
        }
        \$this->em->flush();
    }

    /**
     * @param Email \$entity
     */
    public function deleteEntity(\$entity): void
    {
        if (\$entity->isVariant() && \$entity->getIsPublished()) {
            \$this->resetVariants(\$entity);
        }

        parent::deleteEntity(\$entity);
    }

    /**
     * @param string|null \$action
     * @param array       \$options
     *
     * @return FormInterface<Email>
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): FormInterface
    {
        if (!\$entity instanceof Email) {
            throw new MethodNotAllowedHttpException([\x27Email\x27]);
        }
        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(EmailType::class, \$entity, \$options);
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Email
    {
        if (null === \$id) {
            \$entity = new Email();
            \$entity->setSessionId(\x27new_\x27.hash(\x27sha1\x27, uniqid(mt_rand())));
        } else {
            \$entity = parent::getEntity(\$id);
            if (null !== \$entity) {
                \$entity->setSessionId(\$entity->getId());
                \$this->setCachedCount(\$entity);
            }
        }

        return \$entity;
    }

    /**
     * Return a list of entities.
     *
     * @param array \$args [start, limit, filter, orderBy, orderByDir]
     *
     * @return Paginator|array<string, int|object>
     */
    public function getEntities(array \$args = [])
    {
        \$entities = parent::getEntities(\$args);

        foreach (\$entities as \$entity) {
            \$this->setCachedCount(\$entity);
        }

        return \$entities;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Email) {
            throw new MethodNotAllowedHttpException([\x27Email\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = EmailEvents::EMAIL_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = EmailEvents::EMAIL_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = EmailEvents::EMAIL_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = EmailEvents::EMAIL_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new EmailEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * @param Stat|string|null \$stat                    The null is just for BC reasons, should be Stat|string
     * @param bool             \$throwDoctrineExceptions in asynchronous processing; we do not wish to ignore the error, rather let the messenger do the handling
     *
     * @throws OptimisticLockException|\\Exception
     */
    public function hitEmail(
        \$stat,
        Request \$request,
        bool \$viaBrowser = false,
        bool \$activeRequest = true,
        ?\\DateTimeInterface \$hitDateTime = null,
        bool \$throwDoctrineExceptions = false,
    ): void {
        if (!\$stat instanceof Stat) {
            \$stat = \$this->getEmailStatus(\$stat);
        }

        if (!\$stat) {
            trigger_deprecation(\x27mautic/mautic\x27, \x275.0\x27, \x27Calls to hitEmail without a stat are deprecated\x27);

            return;
        }

        if (!\$this->ipLookupHelper->isRequestTrackable()) {
            return;
        }

        \$ipAddress = \$this->ipLookupHelper->getIpAddress();

        \$readDateTime = new DateTimeHelper(\$hitDateTime);
        \$userAgent    = \$request->server->get(\x27HTTP_USER_AGENT\x27);
        if (\$this->botRatioHelper->isHitByBot(\$stat, \$readDateTime->getDateTime(), \$ipAddress, (string) \$userAgent)) {
            return;
        }

        \$email = \$stat->getEmail();

        if ((int) \$stat->isRead()) {
            if (\$viaBrowser && !\$stat->getViewedInBrowser()) {
                // opened via browser so note it
                \$stat->setViewedInBrowser(\$viaBrowser);
            }
        }

        \$stat->setLastOpened(\$readDateTime->getDateTime());

        \$lead = \$stat->getLead();
        if (null !== \$lead) {
            // Set the lead as current lead
            if (\$activeRequest) {
                \$this->contactTracker->setTrackedContact(\$lead);
            } else {
                \$this->contactTracker->setSystemContact(\$lead);
            }
        }

        \$firstTime = false;
        if (!\$stat->getIsRead()) {
            \$firstTime = true;
            \$stat->setIsRead(true);
            \$stat->setDateRead(\$readDateTime->getDateTime());
        }

        if (\$viaBrowser) {
            \$stat->setViewedInBrowser(\$viaBrowser);
        }

        \$stat->addOpenDetails(
            [
                \x27datetime\x27  => \$readDateTime->toUtcString(),
                \x27useragent\x27 => \$userAgent,
                \x27inBrowser\x27 => \$viaBrowser,
            ]
        );

        \$stat->setIpAddress(\$ipAddress);

        if (\$this->dispatcher->hasListeners(EmailEvents::EMAIL_ON_OPEN)) {
            \$event = new EmailOpenEvent(\$stat, \$request, \$firstTime);
            \$this->dispatcher->dispatch(\$event, EmailEvents::EMAIL_ON_OPEN);
        }

        // Only up counts if associated with both an email and lead
        if (\$firstTime && \$email && \$lead) {
            try {
                \$this->getRepository()->incrementRead(\$email->getId(), \$stat->getId(), \$email->isVariant());
            } catch (\\Exception \$exception) {
                error_log(\$exception);
            }
        }
        if (\$email) {
            \$this->em->persist(\$email);
        }

        \$this->emailStatModel->saveEntity(\$stat);

        // Flush the email stat entity in different transactions than the device stat entity to avoid deadlocks.
        if (\$throwDoctrineExceptions) {
            \$this->em->flush();
        } else {
            \$this->flushAndCatch();
        }

        if (\$lead) {
            \$trackedDevice = \$this->deviceTracker->createDeviceFromUserAgent(
                \$lead,
                \$userAgent
            );

            // As the entity might be cached, present in EM, but not attached, we need to reload it
            if (\$trackedDevice->getId()) {
                \$trackedDevice = \$this->em->getRepository(LeadDevice::class)->find(\$trackedDevice->getId());
            }

            \$emailOpenStat = new StatDevice();
            \$emailOpenStat->setIpAddress(\$ipAddress);
            \$emailOpenStat->setDevice(\$trackedDevice);
            \$emailOpenStat->setDateOpened(\$readDateTime->toUtcString());
            \$emailOpenStat->setStat(\$stat);

            \$this->em->persist(\$emailOpenStat);
            if (\$throwDoctrineExceptions) {
                \$this->em->flush();
            } else {
                \$this->flushAndCatch();
            }

            if (null !== \$hitDateTime && \$lead->getLastActive() < \$hitDateTime) { // We need to perform the update after all is saved
                \$this->leadModel->getRepository()->updateLastActive(\$lead->getId(), \$hitDateTime);
            }
        }
    }

    public function saveEmailStat(Stat \$stat): void
    {
        \$this->emailStatModel->saveEntity(\$stat);
    }

    /**
     * Get array of page builder tokens from bundles subscribed PageEvents::PAGE_ON_BUILD.
     *
     * @param array|string \$requestedComponents all | tokens | abTestWinnerCriteria
     *
     * @return array
     */
    public function getBuilderComponents(?Email \$email = null, \$requestedComponents = \x27all\x27, string \$tokenFilter = \x27\x27)
    {
        \$event = new EmailBuilderEvent(\$this->translator, \$email, \$requestedComponents, \$tokenFilter);
        \$this->dispatcher->dispatch(\$event, EmailEvents::EMAIL_ON_BUILD);

        return \$this->getCommonBuilderComponents(\$requestedComponents, \$event);
    }

    /**
     * @param array    \$options
     * @param int|null \$companyId
     * @param int|null \$campaignId
     * @param int|null \$segmentId
     */
    public function getSentEmailToContactData(\$limit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$options = [], \$companyId = null, \$campaignId = null, \$segmentId = null): array
    {
        \$createdByUserId = null;
        \$canViewOthers   = empty(\$options[\x27canViewOthers\x27]) ? false : \$options[\x27canViewOthers\x27];

        if (!\$canViewOthers) {
            \$createdByUserId = \$this->userHelper->getUser()->getId();
        }

        \$stats = \$this->getStatRepository()->getSentEmailToContactData(\$limit, \$dateFrom, \$dateTo, \$createdByUserId, \$companyId, \$campaignId, \$segmentId);
        \$data  = [];

        foreach (\$stats as \$stat) {
            \$statId = \$stat[\x27id\x27];

            if (empty(\$stat[\x27segment_id\x27]) && !empty(\$stat[\x27campaign_id\x27])) {
                // Let\x27s fetch the segment based on current campaign/segment membership
                \$segmentMembership = \$this->em->getRepository(\\Mautic\\CampaignBundle\\Entity\\Campaign::class)
                    ->getContactSingleSegmentByCampaign(\$stat[\x27lead_id\x27], \$stat[\x27campaign_id\x27]);

                if (\$segmentMembership) {
                    \$stat[\x27segment_id\x27]   = \$segmentMembership[\x27id\x27];
                    \$stat[\x27segment_name\x27] = \$segmentMembership[\x27name\x27];
                }
            }

            \$item = [
                \x27contact_id\x27    => \$stat[\x27lead_id\x27],
                \x27contact_email\x27 => \$stat[\x27email_address\x27],
                \x27open\x27          => \$stat[\x27is_read\x27],
                \x27click\x27         => \$stat[\x27link_hits\x27] ?? 0,
                \x27links_clicked\x27 => [],
                \x27email_id\x27      => (string) \$stat[\x27email_id\x27],
                \x27email_name\x27    => (string) \$stat[\x27email_name\x27],
                \x27segment_id\x27    => (string) \$stat[\x27segment_id\x27],
                \x27segment_name\x27  => (string) \$stat[\x27segment_name\x27],
                \x27company_id\x27    => (string) \$stat[\x27company_id\x27],
                \x27company_name\x27  => (string) \$stat[\x27company_name\x27],
                \x27campaign_id\x27   => (string) \$stat[\x27campaign_id\x27],
                \x27campaign_name\x27 => (string) \$stat[\x27campaign_name\x27],
                \x27date_sent\x27     => \$stat[\x27date_sent\x27],
                \x27date_read\x27     => \$stat[\x27date_read\x27],
            ];

            if (\$item[\x27click\x27] && \$item[\x27email_id\x27] && \$item[\x27contact_id\x27]) {
                \$item[\x27links_clicked\x27] = \$this->getStatRepository()->getUniqueClickedLinksPerContactAndEmail(\$item[\x27contact_id\x27], \$item[\x27email_id\x27]);
            }

            \$data[\$statId] = \$item;
        }

        return \$data;
    }

    /**
     * @param int      \$limit
     * @param array    \$options
     * @param int|null \$companyId
     * @param int|null \$campaignId
     * @param int|null \$segmentId
     */
    public function getMostHitEmailRedirects(\$limit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$options = [], \$companyId = null, \$campaignId = null, \$segmentId = null): array
    {
        \$createdByUserId = null;
        \$canViewOthers   = empty(\$options[\x27canViewOthers\x27]) ? false : \$options[\x27canViewOthers\x27];

        if (!\$canViewOthers) {
            \$createdByUserId = \$this->userHelper->getUser()->getId();
        }

        \$redirects = \$this->redirectRepository->getMostHitEmailRedirects(\$limit, \$dateFrom, \$dateTo, \$createdByUserId, \$companyId, \$campaignId, \$segmentId);
        \$data      = [];
        foreach (\$redirects as \$redirect) {
            \$data[] = [
                \x27url\x27         => (string) \$redirect[\x27url\x27],
                \x27unique_hits\x27 => (string) \$redirect[\x27unique_hits\x27],
                \x27hits\x27        => (string) \$redirect[\x27hits\x27],
                \x27email_id\x27    => (string) \$redirect[\x27email_id\x27],
                \x27email_name\x27  => (string) \$redirect[\x27email_name\x27],
            ];
        }

        return \$data;
    }

    /**
     * @return Stat|null
     */
    public function getEmailStatus(\$idHash)
    {
        return \$this->getStatRepository()->getEmailStatus(\$idHash);
    }

    /**
     * Search for an email stat by email and lead IDs.
     *
     * @return array
     */
    public function getEmailStati(\$emailId, \$leadId)
    {
        return \$this->getStatRepository()->findBy(
            [
                \x27email\x27 => (int) \$emailId,
                \x27lead\x27  => (int) \$leadId,
            ],
            [\x27dateSent\x27 => \x27DESC\x27]
        );
    }

    /**
     * @return array<string, array<int, array<string, int|string>>>
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function getCountryStats(Email \$entity, \\DateTimeImmutable \$dateFrom, \\DateTimeImmutable \$dateTo, bool \$includeVariants = false): array
    {
        \$emailIds = (\$includeVariants && (\$entity->isVariant() || \$entity->isTranslation())) ? \$entity->getRelatedEntityIds() : [\$entity->getId()];

        \$emailStats            = \$this->getStatRepository()->getStatsSummaryByCountry(\$dateFrom, \$dateTo, \$emailIds);
        \$results[\x27read_count\x27] = \$results[\x27clicked_through_count\x27] = [];

        foreach (\$emailStats as \$e) {
            \$results[\x27read_count\x27][]            = array_intersect_key(\$e, array_flip([\x27country\x27, \x27read_count\x27]));
            \$results[\x27clicked_through_count\x27][] = array_intersect_key(\$e, array_flip([\x27country\x27, \x27clicked_through_count\x27]));
        }

        return \$results;
    }

    /**
     * Get a stats for email by list.
     *
     * @param bool \$includeVariants
     */
    public function getEmailListStats(\$email, \$includeVariants = false, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null): array
    {
        if (!\$email instanceof Email) {
            \$email = \$this->getEntity(\$email);
        }

        \$emailIds = (\$includeVariants && (\$email->isVariant() || \$email->isTranslation())) ? \$email->getRelatedEntityIds() : [\$email->getId()];

        \$lists     = \$email->getLists();
        \$listCount = count(\$lists);
        \$chart     = new BarChart(
            [
                \$this->translator->trans(\x27mautic.email.sent\x27),
                \$this->translator->trans(\x27mautic.email.read\x27),
                \$this->translator->trans(\x27mautic.email.failed\x27),
                \$this->translator->trans(\x27mautic.email.unique_clicked\x27),
                \$this->translator->trans(\x27mautic.email.unsubscribed\x27),
                \$this->translator->trans(\x27mautic.email.bounced\x27),
            ]
        );

        \$statRepo = \$this->getStatRepository();

        /** @var \\Mautic\\LeadBundle\\Entity\\DoNotContactRepository \$dncRepo */
        \$dncRepo = \$this->em->getRepository(DoNotContact::class);

        /** @var TrackableRepository \$trackableRepo */
        \$trackableRepo = \$this->em->getRepository(Trackable::class);
        \$query         = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$key           = (\$listCount > 1) ? 1 : 0;

        if (\$listCount > 1) {
            \$sentCounts         = \$statRepo->getSentCount(\$emailIds, \$lists->getKeys(), \$query);
            \$readCounts         = \$statRepo->getReadCount(\$emailIds, \$lists->getKeys(), \$query);
            \$failedCounts       = \$statRepo->getFailedCount(\$emailIds, \$lists->getKeys(), \$query);
            \$clickCounts        = \$trackableRepo->getCount(\x27email\x27, \$emailIds, \$lists->getKeys(), \$query, false, \x27DISTINCT ph.lead_id\x27);
            \$unsubscribedCounts = \$dncRepo->getCount(\x27email\x27, \$emailIds, DoNotContact::UNSUBSCRIBED, \$lists->getKeys(), \$query);
            \$bouncedCounts      = \$dncRepo->getCount(\x27email\x27, \$emailIds, DoNotContact::BOUNCED, \$lists->getKeys(), \$query);

            foreach (\$lists as \$l) {
                \$sentCount         = \$sentCounts[\$l->getId()] ?? 0;
                \$readCount         = \$readCounts[\$l->getId()] ?? 0;
                \$failedCount       = \$failedCounts[\$l->getId()] ?? 0;
                \$clickCount        = \$clickCounts[\$l->getId()] ?? 0;
                \$unsubscribedCount = \$unsubscribedCounts[\$l->getId()] ?? 0;
                \$bouncedCount      = \$bouncedCounts[\$l->getId()] ?? 0;

                \$chart->setDataset(
                    \$l->getName(),
                    [
                        \$sentCount,
                        \$readCount,
                        \$failedCount,
                        \$clickCount,
                        \$unsubscribedCount,
                        \$bouncedCount,
                    ],
                    \$key
                );

                ++\$key;
            }
        }

        if (\$listCount) {
            \$combined = [
                \$statRepo->getSentCount(\$emailIds, null, \$query),
                \$statRepo->getReadCount(\$emailIds, null, \$query),
                \$statRepo->getFailedCount(\$emailIds, null, \$query),
                \$trackableRepo->getCount(\x27email\x27, \$emailIds, null, \$query, true, \x27DISTINCT ph.lead_id\x27),
                \$dncRepo->getCount(\x27email\x27, \$emailIds, DoNotContact::UNSUBSCRIBED, null, \$query),
                \$dncRepo->getCount(\x27email\x27, \$emailIds, DoNotContact::BOUNCED, null, \$query),
            ];

            if (\$listCount > 1) {
                \$chart->setDataset(
                    \$this->translator->trans(\x27mautic.email.lists.combined\x27),
                    \$combined,
                    0
                );
            } else {
                \$chart->setDataset(
                    \$lists->first()->getName(),
                    \$combined,
                    0
                );
            }
        }

        return \$chart->render();
    }

    /**
     * Get a stats for email by list.
     *
     * @param Email|int \$email
     * @param bool      \$includeVariants
     */
    public function getEmailDeviceStats(\$email, \$includeVariants = false, \$dateFrom = null, \$dateTo = null): array
    {
        if (!\$email instanceof Email) {
            \$email = \$this->getEntity(\$email);
        }

        \$emailIds      = (\$includeVariants) ? \$email->getRelatedEntityIds() : [\$email->getId()];
        \$templateEmail = \x27template\x27 === \$email->getEmailType();
        \$results       = \$this->getStatDeviceRepository()->getDeviceStats(\$emailIds, \$dateFrom, \$dateTo);

        // Organize by list_id (if a segment email) and/or device
        \$stats   = [];
        \$devices = [];
        foreach (\$results as \$result) {
            if (empty(\$result[\x27device\x27])) {
                \$result[\x27device\x27] = \$this->translator->trans(\x27mautic.core.unknown\x27);
            } else {
                \$result[\x27device\x27] = mb_substr(\$result[\x27device\x27], 0, 12);
            }
            \$devices[\$result[\x27device\x27]] = \$result[\x27device\x27];

            if (\$templateEmail) {
                // List doesn\x27t matter
                \$stats[\$result[\x27device\x27]] = \$result[\x27count\x27];
            } elseif (null !== \$result[\x27list_id\x27]) {
                if (!isset(\$stats[\$result[\x27list_id\x27]])) {
                    \$stats[\$result[\x27list_id\x27]] = [];
                }

                if (!isset(\$stats[\$result[\x27list_id\x27]][\$result[\x27device\x27]])) {
                    \$stats[\$result[\x27list_id\x27]][\$result[\x27device\x27]] = (int) \$result[\x27count\x27];
                } else {
                    \$stats[\$result[\x27list_id\x27]][\$result[\x27device\x27]] += (int) \$result[\x27count\x27];
                }
            }
        }

        \$listCount = 0;
        if (!\$templateEmail) {
            \$lists     = \$email->getLists();
            \$listNames = [];
            foreach (\$lists as \$l) {
                \$listNames[\$l->getId()] = \$l->getName();
            }
            \$listCount = count(\$listNames);
        }

        natcasesort(\$devices);
        \$chart = new BarChart(array_values(\$devices));

        if (\$templateEmail) {
            // Populate the data
            \$chart->setDataset(
                null,
                array_values(\$stats),
                0
            );
        } else {
            \$combined = [];
            \$key      = (\$listCount > 1) ? 1 : 0;
            foreach (\$listNames as \$id => \$name) {
                // Fill in missing devices
                \$listStats = [];
                foreach (\$devices as \$device) {
                    \$listStat    = (!isset(\$stats[\$id][\$device])) ? 0 : \$stats[\$id][\$device];
                    \$listStats[] = \$listStat;

                    if (!isset(\$combined[\$device])) {
                        \$combined[\$device] = 0;
                    }

                    \$combined[\$device] += \$listStat;
                }

                // Populate the data
                \$chart->setDataset(
                    \$name,
                    \$listStats,
                    \$key
                );

                ++\$key;
            }

            if (\$listCount > 1) {
                \$chart->setDataset(
                    \$this->translator->trans(\x27mautic.email.lists.combined\x27),
                    array_values(\$combined),
                    0
                );
            }
        }

        return \$chart->render();
    }

    /**
     * @param bool \$includeVariants
     *
     * @throws \\Mautic\\EmailBundle\\Stats\\Exception\\InvalidStatHelperException
     */
    public function getEmailGeneralStats(\$email, \$includeVariants, \$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo): array
    {
        if (!\$email instanceof Email) {
            \$email = \$this->getEntity(\$email);
        }

        \$ids = (\$includeVariants) ? \$email->getRelatedEntityIds() : [\$email->getId()];

        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo);

        \$fetchOptions = new EmailStatOptions();
        \$fetchOptions->setEmailIds(\$ids);
        \$fetchOptions->setCanViewOthers(\$this->security->isGranted(\x27email:emails:viewother\x27));
        \$fetchOptions->setUnit(\$chart->getUnit());

        \$chart->setDataset(
            \$this->translator->trans(\x27mautic.email.sent.emails\x27),
            \$this->statsCollectionHelper->fetchSentStats(\$dateFrom, \$dateTo, \$fetchOptions)
        );

        \$chart->setDataset(
            \$this->translator->trans(\x27mautic.email.read.emails\x27),
            \$this->statsCollectionHelper->fetchOpenedStats(\$dateFrom, \$dateTo, \$fetchOptions)
        );

        \$chart->setDataset(
            \$this->translator->trans(\x27mautic.email.failed.emails\x27),
            \$this->statsCollectionHelper->fetchFailedStats(\$dateFrom, \$dateTo, \$fetchOptions)
        );

        \$chart->setDataset(
            \$this->translator->trans(\x27mautic.email.unique_clicked\x27),
            \$this->statsCollectionHelper->fetchClickedStats(\$dateFrom, \$dateTo, \$fetchOptions)
        );

        \$chart->setDataset(
            \$this->translator->trans(\x27mautic.email.unsubscribed\x27),
            \$this->statsCollectionHelper->fetchUnsubscribedStats(\$dateFrom, \$dateTo, \$fetchOptions)
        );

        \$chart->setDataset(
            \$this->translator->trans(\x27mautic.email.bounced\x27),
            \$this->statsCollectionHelper->fetchBouncedStats(\$dateFrom, \$dateTo, \$fetchOptions)
        );

        return \$chart->render();
    }

    /**
     * Get an array of tracked links.
     */
    public function getEmailClickStats(\$emailId): array
    {
        return \$this->pageTrackableModel->getTrackableList(\x27email\x27, \$emailId);
    }

    /**
     * Get the number of leads this email will be sent to.
     *
     * @param mixed \$listId          Leads for a specific lead list
     * @param bool  \$countOnly       If true, return count otherwise array of leads
     * @param int   \$limit           Max number of leads to retrieve
     * @param bool  \$includeVariants If false, emails sent to a variant will not be included
     * @param int   \$minContactId    Filter by min contact ID
     * @param int   \$maxContactId    Filter by max contact ID
     * @param bool  \$countWithMaxMin Add min_id and max_id info to the count result
     * @param bool  \$storeToCache    Whether to store the result to the cache
     *
     * @return int|array
     */
    public function getPendingLeads(
        Email \$email,
        \$listId = null,
        \$countOnly = false,
        \$limit = null,
        \$includeVariants = true,
        \$minContactId = null,
        \$maxContactId = null,
        \$countWithMaxMin = false,
        \$storeToCache = true,
        ?int \$maxThreads = null,
        ?int \$threadId = null,
    ) {
        \$variantIds = (\$includeVariants) ? \$email->getRelatedEntityIds() : null;

        \$total      = \$this->getRepository()->getEmailPendingLeads(
            \$email->getId(),
            \$variantIds,
            \$listId,
            \$countOnly,
            \$limit,
            \$minContactId,
            \$maxContactId,
            \$countWithMaxMin,
            \$maxThreads,
            \$threadId,
            \$email->isSegmentEmail() && !\$email->getContinueSending() ? \$email->getPublishUp() : null,
        );

        if (\$storeToCache) {
            if (\$countOnly && \$countWithMaxMin) {
                \$toStore = \$total[\x27count\x27];
            } elseif (\$countOnly) {
                \$toStore = \$total;
            } else {
                \$toStore = count(\$total);
            }

            \$this->cacheStorageHelper->set(sprintf(\x27%s|%s|%s\x27, \x27email\x27, \$email->getId(), \x27pending\x27), \$toStore);
        }

        return \$total;
    }

    /**
     * @param bool \$includeVariants
     */
    public function getQueuedCounts(Email \$email, \$includeVariants = true): int
    {
        \$ids = (\$includeVariants) ? \$email->getRelatedEntityIds() : null;
        if (!in_array(\$email->getId(), \$ids)) {
            \$ids[] = \$email->getId();
        }

        \$queued = (int) \$this->messageQueueModel->getQueuedChannelCount(\x27email\x27, \$ids);
        \$this->cacheStorageHelper->set(sprintf(\x27%s|%s|%s\x27, \x27email\x27, \$email->getId(), \x27queued\x27), \$queued);

        return \$queued;
    }

    public function getDeliveredCount(Email \$email, bool \$includeVariants = false): int
    {
        \$emailIds = (\$includeVariants && (\$email->isVariant() || \$email->isTranslation())) ? \$email->getRelatedEntityIds() : [\$email->getId()];

        \$statRepo = \$this->getStatRepository();

        /** @var \\Mautic\\LeadBundle\\Entity\\DoNotContactRepository \$dncRepo */
        \$dncRepo = \$this->em->getRepository(DoNotContact::class);

        \$failedCount    = (int) \$statRepo->getFailedCount(\$emailIds);
        \$bouncedCount   = (int) \$dncRepo->getCount(\x27email\x27, \$emailIds, DoNotContact::BOUNCED);
        \$sentCount      = (int) \$email->getSentCount(\$includeVariants);
        \$deliveredCount = \$sentCount - \$failedCount - \$bouncedCount;

        // we never want to display a negative number of delivered emails
        return max(\$deliveredCount, 0);
    }

    /**
     * Send an email to lead lists.
     *
     * @param array    \$lists
     * @param int|null \$limit
     * @param int|null \$batch        True to process and batch all pending leads
     * @param int      \$minContactId
     * @param int      \$maxContactId
     *
     * @return array array(int \$sentCount, int \$failedCount, array \$failedRecipientsByList)
     */
    public function sendEmailToLists(
        Email \$email,
        \$lists = null,
        \$limit = null,
        \$batch = null,
        ?OutputInterface \$output = null,
        \$minContactId = null,
        \$maxContactId = null,
        ?int \$maxThreads = null,
        ?int \$threadId = null,
    ): array {
        // get the leads
        if (empty(\$lists)) {
            \$lists = \$email->getLists();
        }

        // Safety check
        if (\x27list\x27 !== \$email->getEmailType()) {
            return [0, 0, []];
        }

        // Doesn\x27t make sense to send unpublished emails. Probably a user error.
        // @todo throw an exception in Mautic 3 here.
        if (!\$email->isPublished()) {
            return [0, 0, []];
        }

        \$options = [
            \x27source\x27        => [\x27email\x27, \$email->getId()],
            \x27allowResends\x27  => false,
            \x27customHeaders\x27 => [
                \x27Precedence\x27 => \x27Bulk\x27,
                \x27X-EMAIL-ID\x27 => \$email->getId(),
            ],
        ];

        \$failedRecipientsByList = [];
        \$sentCount              = 0;
        \$failedCount            = 0;

        \$progress = false;
        if (\$batch && \$output) {
            \$progressCounter = 0;
            \$totalLeadCount  = \$this->getPendingLeads(\$email, null, true, null, true, \$minContactId, \$maxContactId, false, false, \$maxThreads, \$threadId);
            if (!\$totalLeadCount) {
                return [0, 0, []];
            }

            // Broadcast send through CLI
            \$output->writeln(\"\\n<info>\".\$email->getName().\x27</info>\x27);
            \$progress = new ProgressBar(\$output, \$totalLeadCount);
        }

        foreach (\$lists as \$list) {
            if (!\$batch && null !== \$limit && \$limit <= 0) {
                // Hit the max for this batch
                break;
            }

            \$options[\x27listId\x27] = \$list->getId();
            \$leads             = \$this->getPendingLeads(\$email, \$list->getId(), false, \$batch ?: \$limit, true, \$minContactId, \$maxContactId, false, false, \$maxThreads, \$threadId);
            \$leadCount         = count(\$leads);

            while (\$leadCount) {
                if (null != \$limit) {
                    // Only retrieve the difference between what has already been sent and the limit
                    \$limit -= \$leadCount;

                    // recalculate
                    if (\$limit < 0) {
                        \$leads     = array_slice(\$leads, 0, \$limit);
                        \$leadCount = count(\$leads);
                        \$limit     = 0;
                    }
                }

                \$sentCount += \$leadCount;

                \$listErrors = \$this->sendEmail(\$email, \$leads, \$options);

                if (!empty(\$listErrors)) {
                    \$listFailedCount = count(\$listErrors);

                    \$sentCount -= \$listFailedCount;
                    \$failedCount += \$listFailedCount;

                    \$failedRecipientsByList[\$options[\x27listId\x27]] = \$listErrors;
                }

                if (null !== \$limit && 0 == \$limit) {
                    break;
                }

                if (\$batch) {
                    if (\$progress) {
                        \$progressCounter += \$leadCount;
                        \$progress->setProgress(\$progressCounter);
                    }

                    // Get the next batch of leads
                    \$leads     = \$this->getPendingLeads(\$email, \$list->getId(), false, \$batch, true, \$minContactId, \$maxContactId, false, false, \$maxThreads, \$threadId);
                    \$leadCount = count(\$leads);
                } else {
                    \$leadCount = 0;
                }
            }
        }

        if (\$progress) {
            \$progress->finish();
        }

        return [\$sentCount, \$failedCount, \$failedRecipientsByList];
    }

    /**
     * Gets template, stats, weights, etc for an email in preparation to be sent.
     *
     * @param bool \$includeVariants
     *
     * @return array
     */
    public function &getEmailSettings(Email \$email, \$includeVariants = true)
    {
        if (empty(\$this->emailSettings[\$email->getId()])) {
            // store the settings of all the variants in order to properly disperse the emails
            // set the parent\x27s settings
            \$emailSettings = [
                \$email->getId() => [
                    \x27template\x27     => \$email->getTemplate(),
                    \x27sentCount\x27    => \$email->getSentCount(),
                    \x27variantCount\x27 => \$email->getVariantSentCount(),
                    \x27isVariant\x27    => null !== \$email->getVariantStartDate(),
                    \x27entity\x27       => \$email,
                    \x27translations\x27 => \$email->getTranslations(true),
                    \x27languages\x27    => [\x27default\x27 => \$email->getId()],
                ],
            ];

            if (\$emailSettings[\$email->getId()][\x27translations\x27]) {
                // Add in the sent counts for translations of this email
                /** @var Email \$translation */
                foreach (\$emailSettings[\$email->getId()][\x27translations\x27] as \$translation) {
                    if (\$translation->isPublished()) {
                        \$emailSettings[\$email->getId()][\x27sentCount\x27] += \$translation->getSentCount();
                        \$emailSettings[\$email->getId()][\x27variantCount\x27] += \$translation->getVariantSentCount();

                        // Prevent empty key due to misconfiguration - pretty much ignored
                        if (!\$language = \$translation->getLanguage()) {
                            \$language = \x27unknown\x27;
                        }
                        \$core = \$this->getTranslationLocaleCore(\$language);
                        if (!isset(\$emailSettings[\$email->getId()][\x27languages\x27][\$core])) {
                            \$emailSettings[\$email->getId()][\x27languages\x27][\$core] = [];
                        }
                        \$emailSettings[\$email->getId()][\x27languages\x27][\$core][\$language] = \$translation->getId();
                    }
                }
            }

            if (\$includeVariants && \$email->isVariant()) {
                // get a list of variants for A/B testing
                \$childrenVariant = \$email->getVariantChildren();

                if (count(\$childrenVariant)) {
                    \$variantWeight = 0;
                    \$totalSent     = \$emailSettings[\$email->getId()][\x27variantCount\x27];

                    foreach (\$childrenVariant as \$child) {
                        if (\$child->isPublished()) {
                            \$variantSettings                = \$child->getVariantSettings();
                            \$emailSettings[\$child->getId()] = [
                                \x27template\x27     => \$child->getTemplate(),
                                \x27sentCount\x27    => \$child->getSentCount(),
                                \x27variantCount\x27 => \$child->getVariantSentCount(),
                                \x27isVariant\x27    => null !== \$email->getVariantStartDate(),
                                \x27weight\x27       => (\$variantSettings[\x27weight\x27] / 100),
                                \x27entity\x27       => \$child,
                                \x27translations\x27 => \$child->getTranslations(true),
                                \x27languages\x27    => [\x27default\x27 => \$child->getId()],
                            ];

                            \$variantWeight += \$variantSettings[\x27weight\x27];

                            if (\$emailSettings[\$child->getId()][\x27translations\x27]) {
                                // Add in the sent counts for translations of this email
                                /** @var Email \$translation */
                                foreach (\$emailSettings[\$child->getId()][\x27translations\x27] as \$translation) {
                                    if (\$translation->isPublished()) {
                                        \$emailSettings[\$child->getId()][\x27sentCount\x27] += \$translation->getSentCount();
                                        \$emailSettings[\$child->getId()][\x27variantCount\x27] += \$translation->getVariantSentCount();

                                        // Prevent empty key due to misconfiguration - pretty much ignored
                                        if (!\$language = \$translation->getLanguage()) {
                                            \$language = \x27unknown\x27;
                                        }
                                        \$core = \$this->getTranslationLocaleCore(\$language);
                                        if (!isset(\$emailSettings[\$child->getId()][\x27languages\x27][\$core])) {
                                            \$emailSettings[\$child->getId()][\x27languages\x27][\$core] = [];
                                        }
                                        \$emailSettings[\$child->getId()][\x27languages\x27][\$core][\$language] = \$translation->getId();
                                    }
                                }
                            }

                            \$totalSent += \$emailSettings[\$child->getId()][\x27variantCount\x27];
                        }
                    }

                    // set parent weight
                    \$emailSettings[\$email->getId()][\x27weight\x27] = ((100 - \$variantWeight) / 100);
                } else {
                    \$emailSettings[\$email->getId()][\x27weight\x27] = 1;
                }
            }

            \$this->emailSettings[\$email->getId()] = \$emailSettings;
        }

        if (\$includeVariants && \$email->isVariant()) {
            // now find what percentage of current leads should receive the variants
            if (!isset(\$totalSent)) {
                \$totalSent = 0;
                foreach (\$this->emailSettings[\$email->getId()] as \$details) {
                    \$totalSent += \$details[\x27variantCount\x27];
                }
            }

            foreach (\$this->emailSettings[\$email->getId()] as &\$details) {
                // Determine the deficit for email ordering
                if (\$totalSent) {
                    \$details[\x27weight_deficit\x27] = \$details[\x27weight\x27] - (\$details[\x27variantCount\x27] / \$totalSent);
                    \$details[\x27send_weight\x27]    = (\$details[\x27weight\x27] - (\$details[\x27variantCount\x27] / \$totalSent)) + \$details[\x27weight\x27];
                } else {
                    \$details[\x27weight_deficit\x27] = \$details[\x27weight\x27];
                    \$details[\x27send_weight\x27]    = \$details[\x27weight\x27];
                }
            }

            // Reorder according to send_weight so that campaigns which currently send one at a time alternate
            uasort(\$this->emailSettings[\$email->getId()], function (\$a, \$b): int {
                if (\$a[\x27weight_deficit\x27] === \$b[\x27weight_deficit\x27]) {
                    if (\$a[\x27variantCount\x27] === \$b[\x27variantCount\x27]) {
                        return 0;
                    }

                    // if weight is the same - sort by least number sent
                    return (\$a[\x27variantCount\x27] < \$b[\x27variantCount\x27]) ? -1 : 1;
                }

                // sort by the one with the greatest deficit first
                return (\$a[\x27weight_deficit\x27] > \$b[\x27weight_deficit\x27]) ? -1 : 1;
            });
        }

        return \$this->emailSettings[\$email->getId()];
    }

    /**
     * Send an email to lead(s).
     *
     * @param \$options = array()
     *                 array source array(\x27model\x27, \x27id\x27)
     *                 array emailSettings
     *                 int   listId
     *                 bool  allowResends     If false, exact emails (by id) already sent to the lead will not be resent
     *                 bool  ignoreDNC        If true, emails listed in the do not contact table will still get the email
     *                 array assetAttachments Array of optional Asset IDs to attach
     *
     * @return string[]|bool|string|null
     */
    public function sendEmail(Email \$email, \$leads, \$options = [])
    {
        \$listId              = ArrayHelper::getValue(\x27listId\x27, \$options);
        \$ignoreDNC           = ArrayHelper::getValue(\x27ignoreDNC\x27, \$options, false);
        \$tokens              = ArrayHelper::getValue(\x27tokens\x27, \$options, []);
        \$assetAttachments    = ArrayHelper::getValue(\x27assetAttachments\x27, \$options, []);
        \$customHeaders       = ArrayHelper::getValue(\x27customHeaders\x27, \$options, []);
        \$emailType           = ArrayHelper::getValue(\x27email_type\x27, \$options, \x27\x27);
        \$isMarketing         = (in_array(\$emailType, [MailHelper::EMAIL_TYPE_MARKETING]) || !empty(\$listId));
        \$emailAttempts       = ArrayHelper::getValue(\x27email_attempts\x27, \$options, 3);
        \$emailPriority       = ArrayHelper::getValue(\x27email_priority\x27, \$options, MessageQueue::PRIORITY_NORMAL);
        \$messageQueue        = ArrayHelper::getValue(\x27resend_message_queue\x27, \$options);
        \$returnErrorMessages = ArrayHelper::getValue(\x27return_errors\x27, \$options, false);
        \$channel             = ArrayHelper::getValue(\x27channel\x27, \$options);
        \$dncAsError          = ArrayHelper::getValue(\x27dnc_as_error\x27, \$options, false);
        \$errors              = [];

        if (empty(\$channel)) {
            \$channel = \$options[\x27source\x27] ?? [];
        }

        if (!\$email->getId()) {
            return false;
        }

        // Ensure \$sendTo is indexed by lead ID
        \$leadIds     = [];
        \$singleEmail = false;
        if (isset(\$leads[\x27id\x27])) {
            \$singleEmail           = \$leads[\x27id\x27];
            \$leadIds[\$leads[\x27id\x27]] = \$leads[\x27id\x27];
            \$leads                 = [\$leads[\x27id\x27] => \$leads];
            \$sendTo                = \$leads;
        } else {
            \$sendTo = [];
            foreach (\$leads as \$lead) {
                \$sendTo[\$lead[\x27id\x27]]  = \$lead;
                \$leadIds[\$lead[\x27id\x27]] = \$lead[\x27id\x27];
            }
        }

        /** @var EmailRepository \$emailRepo */
        \$emailRepo = \$this->getRepository();

        // get email settings such as templates, weights, etc
        \$emailSettings = &\$this->getEmailSettings(\$email);

        if (!\$ignoreDNC) {
            \$dnc = \$emailRepo->getDoNotEmailList(\$leadIds);

            foreach (\$dnc as \$removeMeId => \$removeMeEmail) {
                if (\$dncAsError) {
                    \$errors[\$removeMeId] = \$this->translator->trans(\x27mautic.email.dnc\x27);
                }
                unset(\$sendTo[\$removeMeId]);
                unset(\$leadIds[\$removeMeId]);
            }
        }

        // Process frequency rules for email
        if (\$isMarketing && count(\$sendTo)) {
            \$campaignEventId = (is_array(\$channel) && !empty(\$channel) && \x27campaign.event\x27 === \$channel[0] && !empty(\$channel[1])) ? \$channel[1]
                : null;

            \$this->messageQueueModel->processFrequencyRules(
                \$sendTo,
                \x27email\x27,
                \$email->getId(),
                \$campaignEventId,
                \$emailAttempts,
                \$emailPriority,
                \$messageQueue
            );
        }

        // get a count of leads
        \$count = count(\$sendTo);

        // no one to send to so bail or if marketing email from a campaign has been put in a queue
        if (empty(\$count)) {
            if (\$returnErrorMessages) {
                return \$singleEmail && isset(\$errors[\$singleEmail]) ? \$errors[\$singleEmail] : \$errors;
            }

            return \$singleEmail ? true : \$errors;
        }

        // Hydrate contacts with company profile fields
        \$this->getContactCompanies(\$sendTo);

        foreach (\$emailSettings as \$eid => \$details) {
            if (isset(\$details[\x27send_weight\x27])) {
                \$emailSettings[\$eid][\x27limit\x27] = ceil(\$count * \$details[\x27send_weight\x27]);
            } else {
                \$emailSettings[\$eid][\x27limit\x27] = \$count;
            }
        }

        // Randomize the contacts for statistic purposes
        shuffle(\$sendTo);

        // Organize the contacts according to the variant and translation they are to receive
        \$groupedContactsByEmail = [];
        \$offset                 = 0;
        foreach (\$emailSettings as \$eid => \$details) {
            if (empty(\$details[\x27limit\x27])) {
                continue;
            }
            \$groupedContactsByEmail[\$eid] = [];
            if (\$details[\x27limit\x27]) {
                // Take a chunk of contacts based on variant weights
                if (\$batchContacts = array_slice(\$sendTo, \$offset, \$details[\x27limit\x27])) {
                    \$offset += \$details[\x27limit\x27];

                    // Group contacts by preferred locale
                    foreach (\$batchContacts as \$key => \$contact) {
                        if (!empty(\$contact[\x27preferred_locale\x27])) {
                            \$locale     = \$contact[\x27preferred_locale\x27];
                            \$localeCore = \$this->getTranslationLocaleCore(\$locale);

                            if (isset(\$details[\x27languages\x27][\$localeCore])) {
                                if (isset(\$details[\x27languages\x27][\$localeCore][\$locale])) {
                                    // Exact match
                                    \$translatedId                                  = \$details[\x27languages\x27][\$localeCore][\$locale];
                                    \$groupedContactsByEmail[\$eid][\$translatedId][] = \$contact;
                                } else {
                                    // Grab the closest match
                                    \$bestMatch                                     = array_keys(\$details[\x27languages\x27][\$localeCore])[0];
                                    \$translatedId                                  = \$details[\x27languages\x27][\$localeCore][\$bestMatch];
                                    \$groupedContactsByEmail[\$eid][\$translatedId][] = \$contact;
                                }

                                unset(\$batchContacts[\$key]);
                            }
                        }
                    }

                    // If there are any contacts left over, assign them to the default
                    if (count(\$batchContacts)) {
                        \$translatedId                                = \$details[\x27languages\x27][\x27default\x27];
                        \$groupedContactsByEmail[\$eid][\$translatedId] = \$batchContacts;
                    }
                }
            }
        }

        foreach (\$groupedContactsByEmail as \$parentId => \$translatedEmails) {
            \$useSettings = \$emailSettings[\$parentId];
            foreach (\$translatedEmails as \$translatedId => \$contacts) {
                \$emailEntity = (\$translatedId === \$parentId) ? \$useSettings[\x27entity\x27] : \$useSettings[\x27translations\x27][\$translatedId];

                \$this->sendModel->setEmail(\$emailEntity, \$channel, \$customHeaders, \$assetAttachments, \$emailType)
                    ->setListId(\$listId);

                foreach (\$contacts as \$contact) {
                    try {
                        if (\x27list\x27 === \$email->getEmailType()
                            && \$this->getStatRepository()->checkContactSentEmail(
                                \$contact[\x27id\x27],
                                \$email->getId(),
                            )) {
                            // This segment email is already sent to this contact
                            continue;
                        }

                        \$this->sendModel->setContact(\$contact, \$tokens)
                            ->send();

                        // Update \$emailSetting so campaign a/b tests are handled correctly
                        ++\$emailSettings[\$parentId][\x27sentCount\x27];

                        if (!empty(\$emailSettings[\$parentId][\x27isVariant\x27])) {
                            ++\$emailSettings[\$parentId][\x27variantCount\x27];
                        }
                    } catch (FailedToSendToContactException) {
                        // move along to the next contact
                    }
                }
            }
        }

        // Flush the queue and store pending email stats
        \$this->sendModel->finalFlush();

        // Get the errors to return

        // Don\x27t use array_merge or it will reset contact ID based keys
        \$errorMessages  = \$errors + \$this->sendModel->getErrors();
        \$failedContacts = \$this->sendModel->getFailedContacts();

        // Get sent counts to update email stats
        \$sentCounts = \$this->sendModel->getSentCounts();

        // Reset the model for the next send
        \$this->sendModel->reset();

        // Update sent counts
        foreach (\$sentCounts as \$emailId => \$count) {
            \$isVariant = \$this->isEmailVariant(\$emailId, \$emailSettings);

            // Retry a few times in case of deadlock errors
            \$strikes = 3;
            while (\$strikes >= 0) {
                try {
                    \$this->getRepository()->upCountSent(\$emailId, (int) \$count, \$isVariant);
                    break;
                } catch (\\Exception \$exception) {
                    error_log(\$exception);
                }
                --\$strikes;
            }
        }

        unset(\$emailSettings, \$options, \$sendTo);

        \$success = empty(\$failedContacts);
        if (!\$success && \$returnErrorMessages) {
            return \$singleEmail ? \$errorMessages[\$singleEmail] : \$errorMessages;
        }

        return \$singleEmail ? \$success : \$failedContacts;
    }

    /**
     * Send an email to lead(s).
     *
     * @param array|int \$users
     * @param bool      \$saveStat
     *
     * @return bool|string[]
     *
     * @throws \\Doctrine\\ORM\\ORMException
     */
    public function sendEmailToUser(
        Email \$email,
        \$users,
        ?array \$lead = null,
        array \$tokens = [],
        array \$assetAttachments = [],
        \$saveStat = false,
        array \$to = [],
        array \$cc = [],
        array \$bcc = [],
    ) {
        if (!\$emailId = \$email->getId()) {
            return false;
        }

        // In case only user ID was provided
        if (!is_array(\$users)) {
            \$users = [[\x27id\x27 => \$users]];
        }

        // Get email settings
        \$emailSettings = &\$this->getEmailSettings(\$email, false);

        // No one to send to so bail
        if (empty(\$users) && empty(\$to)) {
            return false;
        }

        \$mailer            = \$this->mailHelper->getMailer();
        if (!isset(\$lead[\x27companies\x27])) {
            \$lead[\x27companies\x27] = \$this->companyModel->getRepository()->getCompaniesByLeadId(\$lead[\x27id\x27]);
        }
        \$mailer->setLead(\$lead, true);
        \$mailer->setTokens(\$tokens);
        \$mailer->setEmail(\$email, false, \$assetAttachments, !\$saveStat);
        \$mailer->setCc(\$cc);
        \$mailer->setBcc(\$bcc);

        \$errors = [];

        \$firstMail = true;
        foreach (\$to as \$toAddress) {
            \$idHash = uniqid();
            \$mailer->setIdHash(\$idHash, \$saveStat);

            if (!\$mailer->addTo(\$toAddress)) {
                \$errors[] = \"{\$toAddress}: \".\$this->translator->trans(\x27mautic.email.bounce.reason.bad_email\x27);
                continue;
            }

            if (!\$mailer->queue(true)) {
                \$errorArray = \$mailer->getErrors();
                unset(\$errorArray[\x27failures\x27]);
                \$errors[] = \"{\$toAddress}: \".implode(\x27; \x27, \$errorArray);
            }

            if (\$saveStat) {
                \$saveEntities[] = \$mailer->createEmailStat(false, \$toAddress);
            }

            // If this is the first message, flush the queue. This process clears the cc and bcc.
            if (true === \$firstMail) {
                try {
                    \$this->flushQueue(\$mailer);
                } catch (EmailCouldNotBeSentException \$e) {
                    \$errors[] = \$e->getMessage();
                }
                \$firstMail = false;
            }
        }

        foreach (\$users as \$user) {
            \$idHash = uniqid();
            \$mailer->setIdHash(\$idHash, \$saveStat);

            if (!is_array(\$user)) {
                \$id   = \$user;
                \$user = [\x27id\x27 => \$id];
            } else {
                \$id = \$user[\x27id\x27];
            }

            if (!isset(\$user[\x27email\x27])) {
                \$userEntity = \$this->userModel->getEntity(\$id);

                if (null === \$userEntity) {
                    continue;
                }

                \$user[\x27email\x27]     = \$userEntity->getEmail();
                \$user[\x27firstname\x27] = \$userEntity->getFirstName();
                \$user[\x27lastname\x27]  = \$userEntity->getLastName();
            }

            if (!\$mailer->setTo(\$user[\x27email\x27], \$user[\x27firstname\x27].\x27 \x27.\$user[\x27lastname\x27])) {
                \$errors[] = \"{\$user[\x27email\x27]}: \".\$this->translator->trans(\x27mautic.email.bounce.reason.bad_email\x27);
                continue;
            }

            if (!\$mailer->queue(true)) {
                \$errorArray = \$mailer->getErrors();
                unset(\$errorArray[\x27failures\x27]);
                \$errors[] = \"{\$user[\x27email\x27]}: \".implode(\x27; \x27, \$errorArray);
            }

            if (\$saveStat) {
                \$saveEntities[] = \$mailer->createEmailStat(false, \$user[\x27email\x27]);
            }

            // If this is the first message, flush the queue. This process clears the cc and bcc.
            if (true === \$firstMail) {
                try {
                    \$this->flushQueue(\$mailer);
                } catch (EmailCouldNotBeSentException \$e) {
                    \$errors[] = \$e->getMessage();
                }
                \$firstMail = false;
            }
        }

        try {
            \$this->flushQueue(\$mailer);
        } catch (EmailCouldNotBeSentException \$e) {
            \$errors[] = \$e->getMessage();
        }

        if (isset(\$saveEntities)) {
            \$this->emailStatModel->saveEntities(\$saveEntities);
        }

        // save some memory
        unset(\$mailer);

        return \$errors;
    }

    /**
     * @throws EmailCouldNotBeSentException
     */
    private function flushQueue(MailHelper \$mailer): void
    {
        if (!\$mailer->flushQueue()) {
            \$errorArray = \$mailer->getErrors();
            unset(\$errorArray[\x27failures\x27]);

            throw new EmailCouldNotBeSentException(implode(\x27; \x27, \$errorArray));
        }
    }

    /**
     * Dispatches EmailSendEvent so you could get tokens form it or tokenized content.
     *
     * @param string \$idHash
     */
    public function dispatchEmailSendEvent(Email \$email, array \$leadFields = [], \$idHash = null, array \$tokens = []): EmailSendEvent
    {
        \$event = new EmailSendEvent(
            null,
            [
                \x27content\x27      => \$email->getCustomHtml(),
                \x27email\x27        => \$email,
                \x27idHash\x27       => \$idHash,
                \x27tokens\x27       => \$tokens,
                \x27internalSend\x27 => true,
                \x27lead\x27         => \$leadFields,
            ]
        );

        \$this->dispatcher->dispatch(\$event, EmailEvents::EMAIL_ON_DISPLAY);

        return \$event;
    }

    /**
     * @param int  \$reason
     * @param bool \$flush
     *
     * @return bool|DoNotContact
     */
    public function setDoNotContact(Stat \$stat, \$comments, \$reason = DoNotContact::BOUNCED, \$flush = true)
    {
        \$lead = \$stat->getLead();

        if (\$lead instanceof Lead) {
            \$email   = \$stat->getEmail();
            \$channel = (\$email) ? [\x27email\x27 => \$email->getId()] : \x27email\x27;

            return \$this->doNotContact->addDncForContact(\$lead->getId(), \$channel, \$reason, \$comments, \$flush);
        }

        return false;
    }

    public function setDoNotContactLead(Lead \$lead, string \$comments, int \$reason = DoNotContact::BOUNCED, bool \$flush = true): false|DoNotContact
    {
        return \$this->doNotContact->addDncForContact(\$lead->getId(), \x27email\x27, \$reason, \$comments, \$flush);
    }

    /**
     * Remove a Lead\x27s EMAIL DNC entry.
     *
     * @param string \$email
     */
    public function removeDoNotContact(\$email): void
    {
        /** @var \\Mautic\\LeadBundle\\Entity\\LeadRepository \$leadRepo */
        \$leadRepo = \$this->em->getRepository(Lead::class);
        \$leadId   = (array) \$leadRepo->getLeadByEmail(\$email, true);

        /** @var Lead[] \$leads */
        \$leads = [];

        foreach (\$leadId as \$lead) {
            \$leads[] = \$leadRepo->getEntity(\$lead[\x27id\x27]);
        }

        foreach (\$leads as \$lead) {
            \$this->doNotContact->removeDncForContact(\$lead->getId(), \x27email\x27);
        }
    }

    /**
     * @param int    \$reason
     * @param string \$comments
     * @param bool   \$flush
     */
    public function setEmailDoNotContact(\$email, \$reason = DoNotContact::BOUNCED, \$comments = \x27\x27, \$flush = true, \$leadId = null): array
    {
        /** @var \\Mautic\\LeadBundle\\Entity\\LeadRepository \$leadRepo */
        \$leadRepo = \$this->em->getRepository(Lead::class);

        if (null === \$leadId) {
            \$leadId = (array) \$leadRepo->getLeadByEmail(\$email, true);
        } elseif (!is_array(\$leadId)) {
            \$leadId = [\$leadId];
        }

        \$dnc = [];
        foreach (\$leadId as \$lead) {
            \$dnc[] = \$this->doNotContact->addDncForContact(
                \$this->em->getReference(Lead::class, \$lead),
                \x27email\x27,
                \$reason,
                \$comments,
                \$flush
            );
        }

        return \$dnc;
    }

    /**
     * Get the settings for a monitored mailbox or false if not enabled.
     *
     * @return bool|array
     */
    public function getMonitoredMailbox(\$bundleKey, \$folderKey)
    {
        if (\$this->mailboxHelper->isConfigured(\$bundleKey, \$folderKey)) {
            return \$this->mailboxHelper->getMailboxSettings();
        }

        return false;
    }

    /**
     * Joins the email table and limits created_by to currently logged in user.
     */
    public function limitQueryToCreator(QueryBuilder &\$q): void
    {
        \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27e.id = t.email_id\x27)
            ->andWhere(\x27e.created_by = :userId\x27)
            ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
    }

    /**
     * @param string \$column
     * @param bool   \$canViewOthers
     */
    public function getBestHours(
        \$column,
        \\DateTime \$dateFrom,
        \\DateTime \$dateTo,
        array \$filter = [],
        \$canViewOthers = true,
        \$timeFormat = 24,
    ): array {
        \$companyId  = ArrayHelper::pickValue(\x27companyId\x27, \$filter);
        \$campaignId = ArrayHelper::pickValue(\x27campaignId\x27, \$filter);
        \$segmentId  = ArrayHelper::pickValue(\x27segmentId\x27, \$filter);

        \$format = \x27%H:00\x27;
        if (12 == \$timeFormat) {
            \$format = \x27%h %p\x27;
        }

        \$query      = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);

        \$q                     = \$query->prepareTimeDataQuery(\x27email_stats\x27, \$column, \$filter);
        \$columnWithTimezone    = \x27t.\x27.\$column;
        \$defaultTimezoneOffset = (new DateTimeHelper())->getLocalTimezoneOffset();
        \$columnName            = \"CONVERT_TZ(\$columnWithTimezone, \x27+00:00\x27, \x27{\$defaultTimezoneOffset}\x27)\";
        \$q->select(\x27CONCAT(TIME_FORMAT(\x27.\$columnName.\x27, \\\x27\x27.\$format.\x27\\\x27),\\\x27-\\\x27,TIME_FORMAT(\x27.\$columnName.\x27 + INTERVAL 1 HOUR, \\\x27\x27.\$format.\x27\\\x27),\\\x27\\\x27) as hour, COUNT(t.id) AS count\x27)
        ->groupBy(\x27hour\x27)
        ->orderBy(\x27count\x27, \x27DESC\x27)
        ->setMaxResults(24);

        if (!\$canViewOthers) {
            \$this->limitQueryToCreator(\$q);
        }

        \$this->addCompanyFilter(\$q, \$companyId);
        \$this->addCampaignFilter(\$q, \$campaignId);
        \$this->addSegmentFilter(\$q, \$segmentId);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        \$chart  = new BarChart(array_column(\$result, \x27hour\x27));
        \$counts = array_column(\$result, \x27count\x27);
        \$total  = array_sum(\$counts);

        array_walk(\$counts, function (&\$percentage) use (\$total): void {
            \$percentage = round((\$percentage / \$total) * 100, 1);
        });

        \$chart->setDataset(\$this->translator->trans(\x27mautic.widget.emails.best.hours.reads_total\x27, [\x27%reads%\x27=>\$total]), \$counts);

        return \$chart->render();
    }

    /**
     * Get line chart data of emails sent and read.
     *
     * @param string|null \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string|null \$dateFormat
     * @param bool        \$canViewOthers
     *
     * @throws \\Mautic\\EmailBundle\\Stats\\Exception\\InvalidStatHelperException
     */
    public function getEmailsLineChartData(
        \$unit,
        \\DateTime \$dateFrom,
        \\DateTime \$dateTo,
        \$dateFormat = null,
        array \$filter = [],
        \$canViewOthers = true,
    ): array {
        \$fetchOptions = new EmailStatOptions();
        \$fetchOptions->setCanViewOthers(\$canViewOthers);

        \$flag    = ArrayHelper::pickValue(\x27flag\x27, \$filter, false);
        \$dataset = ArrayHelper::pickValue(\x27dataset\x27, \$filter, []);

        if (!is_null(\$companyId = ArrayHelper::pickValue(\x27companyId\x27, \$filter, null))) {
            \$fetchOptions->setCompanyId((int) \$companyId);
        }

        if (!is_null(\$campaignId = ArrayHelper::pickValue(\x27campaignId\x27, \$filter, null))) {
            \$fetchOptions->setCampaignId((int) \$campaignId);
        }

        if (!is_null(\$segmentId = ArrayHelper::pickValue(\x27segmentId\x27, \$filter, null))) {
            \$fetchOptions->setSegmentId((int) \$segmentId);
        }

        if (!is_null(\$emailId = ArrayHelper::pickValue(\x27email_id\x27, \$filter, null))) {
            \$fetchOptions->setEmailIds([(int) \$emailId]);
        }

        // Set anything left over to be passed to prepareTimeDataQuery
        \$fetchOptions->setFilters(\$filter);

        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        if (in_array(\$flag, [\x27all\x27, \x27sent_and_opened_and_failed\x27, \x27sent_and_opened\x27]) || !\$flag || in_array(\x27sent\x27, \$dataset)) {
            \$chart->setDataset(
                \$this->translator->trans(\x27mautic.email.sent.emails\x27),
                \$this->statsCollectionHelper->fetchSentStats(\$dateFrom, \$dateTo, \$fetchOptions)
            );
        }

        if (in_array(\$flag, [\x27all\x27, \x27sent_and_opened_and_failed\x27, \x27sent_and_opened\x27, \x27opened\x27]) || in_array(\x27opened\x27, \$dataset)) {
            \$chart->setDataset(
                \$this->translator->trans(\x27mautic.email.read.emails\x27),
                \$this->statsCollectionHelper->fetchOpenedStats(\$dateFrom, \$dateTo, \$fetchOptions)
            );
        }

        if (in_array(\$flag, [\x27all\x27, \x27sent_and_opened_and_failed\x27, \x27failed\x27]) || in_array(\x27failed\x27, \$dataset)) {
            \$chart->setDataset(
                \$this->translator->trans(\x27mautic.email.failed.emails\x27),
                \$this->statsCollectionHelper->fetchFailedStats(\$dateFrom, \$dateTo, \$fetchOptions)
            );
        }

        if (in_array(\$flag, [\x27all\x27, \x27clicked\x27]) || in_array(\x27clicked\x27, \$dataset)) {
            \$chart->setDataset(
                \$this->translator->trans(\x27mautic.email.clicked\x27),
                \$this->statsCollectionHelper->fetchClickedStats(\$dateFrom, \$dateTo, \$fetchOptions)
            );
        }

        if (in_array(\$flag, [\x27all\x27, \x27unsubscribed\x27]) || in_array(\x27unsubscribed\x27, \$dataset)) {
            \$chart->setDataset(
                \$this->translator->trans(\x27mautic.email.unsubscribed\x27),
                \$this->statsCollectionHelper->fetchUnsubscribedStats(\$dateFrom, \$dateTo, \$fetchOptions)
            );
        }

        if (in_array(\$flag, [\x27all\x27, \x27bounced\x27]) || in_array(\x27bounced\x27, \$dataset)) {
            \$chart->setDataset(
                \$this->translator->trans(\x27mautic.email.bounced\x27),
                \$this->statsCollectionHelper->fetchBouncedStats(\$dateFrom, \$dateTo, \$fetchOptions)
            );
        }

        return \$chart->render();
    }

    /**
     * Get pie chart data of ignored vs opened emails.
     *
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     * @param bool   \$canViewOthers
     */
    public function getIgnoredVsReadPieChartData(\$dateFrom, \$dateTo, \$filters = [], \$canViewOthers = true): array
    {
        \$chart = new PieChart();
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);

        \$readFilters                = \$filters;
        \$readFilters[\x27is_read\x27]     = true;
        \$failedFilters              = \$filters;
        \$failedFilters[\x27is_failed\x27] = true;

        \$sentQ   = \$query->getCountQuery(\x27email_stats\x27, \x27id\x27, \x27date_sent\x27, \$filters);
        \$readQ   = \$query->getCountQuery(\x27email_stats\x27, \x27id\x27, \x27date_sent\x27, \$readFilters);
        \$failedQ = \$query->getCountQuery(\x27email_stats\x27, \x27id\x27, \x27date_sent\x27, \$failedFilters);

        if (!\$canViewOthers) {
            \$this->limitQueryToCreator(\$sentQ);
            \$this->limitQueryToCreator(\$readQ);
            \$this->limitQueryToCreator(\$failedQ);
        }

        \$sent   = \$query->fetchCount(\$sentQ);
        \$read   = \$query->fetchCount(\$readQ);
        \$failed = \$query->fetchCount(\$failedQ);

        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.graph.pie.ignored.read.failed.ignored\x27), \$sent - \$read - \$failed);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.graph.pie.ignored.read.failed.read\x27), \$read);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.graph.pie.ignored.read.failed.failed\x27), \$failed);

        return \$chart->render();
    }

    /**
     * Get pie chart data of ignored vs opened emails.
     */
    public function getDeviceGranularityPieChartData(\$dateFrom, \$dateTo): array
    {
        \$chart = new PieChart();

        \$deviceStats = \$this->getStatDeviceRepository()->getDeviceStats(
            null,
            \$dateFrom,
            \$dateTo
        );

        if (empty(\$deviceStats)) {
            \$deviceStats[] = [
                \x27count\x27   => 0,
                \x27device\x27  => \$this->translator->trans(\x27mautic.report.report.noresults\x27),
                \x27list_id\x27 => 0,
            ];
        }

        foreach (\$deviceStats as \$device) {
            \$chart->setDataset(
                \$device[\x27device\x27] ?: \$this->translator->trans(\x27mautic.core.unknown\x27),
                \$device[\x27count\x27]
            );
        }

        return \$chart->render();
    }

    /**
     * Get a list of emails in a date range, grouped by a stat date count.
     *
     * @param int   \$limit
     * @param array \$filters
     * @param array \$options
     */
    public function getEmailStatList(\$limit = 10, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$filters = [], \$options = []): array
    {
        \$canViewOthers = empty(\$options[\x27canViewOthers\x27]) ? false : \$options[\x27canViewOthers\x27];
        \$q             = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(DISTINCT t.id) AS count, e.id, e.name\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27t\x27)
            ->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27e.id = t.email_id\x27)
            ->orderBy(\x27count\x27, \x27DESC\x27)
            ->groupBy(\x27e.id\x27)
            ->setMaxResults(\$limit);

        if (!\$canViewOthers) {
            \$q->andWhere(\x27e.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);

        if (isset(\$options[\x27groupBy\x27]) && \x27sends\x27 == \$options[\x27groupBy\x27]) {
            \$chartQuery->applyDateFilters(\$q, \x27date_sent\x27);
        }

        if (isset(\$options[\x27groupBy\x27]) && \x27reads\x27 == \$options[\x27groupBy\x27]) {
            \$chartQuery->applyDateFilters(\$q, \x27date_read\x27);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a list of emails in a date range.
     *
     * @param int   \$limit
     * @param array \$filters
     * @param array \$options
     */
    public function getEmailList(\$limit = 10, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$filters = [], \$options = []): array
    {
        \$canViewOthers = empty(\$options[\x27canViewOthers\x27]) ? false : \$options[\x27canViewOthers\x27];
        \$q             = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27t.id, t.name, t.date_added, t.date_modified\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27t\x27)
            ->setMaxResults(\$limit);

        if (!\$canViewOthers) {
            \$q->andWhere(\x27t.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a list of upcoming emails.
     *
     * @param int  \$limit
     * @param bool \$canViewOthers
     */
    public function getUpcomingEmails(\$limit = 10, \$canViewOthers = true): array
    {
        /** @var \\Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository \$leadEventLogRepository */
        \$leadEventLogRepository = \$this->em->getRepository(\\Mautic\\CampaignBundle\\Entity\\LeadEventLog::class);
        \$leadEventLogRepository->setCurrentUser(\$this->userHelper->getUser());

        return \$leadEventLogRepository->getUpcomingEvents(
            [
                \x27type\x27          => \x27email.send\x27,
                \x27limit\x27         => \$limit,
                \x27canViewOthers\x27 => \$canViewOthers,
            ]
        );
    }

    /**
     * @param string \$type
     * @param string \$filter
     * @param int    \$limit
     * @param int    \$start
     * @param array  \$options
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10, \$start = 0, \$options = []): array
    {
        \$results = [];
        switch (\$type) {
            case \x27email\x27:
                \$emailRepo = \$this->getRepository();
                \$emailRepo->setCurrentUser(\$this->userHelper->getUser());
                \$emails = \$emailRepo->getEmailList(
                    \$filter,
                    \$limit,
                    \$start,
                    \$this->security->isGranted(\x27email:emails:viewother\x27),
                    \$options[\x27top_level\x27] ?? false,
                    \$options[\x27email_type\x27] ?? null,
                    \$options[\x27ignore_ids\x27] ?? [],
                    \$options[\x27variant_parent\x27] ?? null
                );

                foreach (\$emails as \$email) {
                    if (empty(\$options[\x27name_is_key\x27])) {
                        \$results[\$email[\x27language\x27]][\$email[\x27id\x27]] = \$email[\x27name\x27];
                    } else {
                        \$results[\$email[\x27language\x27]][\$email[\x27name\x27]] = \$email[\x27id\x27];
                    }
                }

                // sort by language
                ksort(\$results);

                break;
        }

        return \$results;
    }

    /**
     * @param string|array<string> \$filter
     * @param array<string,mixed>  \$options
     *
     * @return array<string,array<string,string>>
     */
    public function getLookupResultsWithIdName(
        string \$type, string|array \$filter = \x27\x27, int \$limit = 10, int \$start = 0, array \$options = [],
    ): array {
        \$results    = \$this->getLookupResults(\$type, \$filter, \$limit, \$start, \$options);
        \$newResults = [];

        foreach (\$results as \$language => \$emails) {
            if (!isset(\$options[\x27name_is_key\x27]) || empty(\$options[\x27name_is_key\x27])) {
                foreach (\$emails as \$name => \$id) {
                    \$newResults[\$language][\$name] = sprintf(\x27%s (%s)\x27, \$id, \$name);
                }
            } else {
                foreach (\$emails as \$id => \$name) {
                    \$newResults[\$language][\$id] = sprintf(\x27%s (%s)\x27, \$name, \$id);
                }
            }
        }
        // sort by language
        ksort(\$newResults);

        return \$newResults;
    }

    /**
     * @param array<int|string, int|string|array<int|string, mixed>|null> \$contact
     *
     * @return array<int|string, int|string|array<int|string, mixed>|null>
     */
    public function enrichedContactWithCompanies(array \$contact): array
    {
        if (!isset(\$contact[\x27id\x27]) || isset(\$contact[\x27companies\x27])) {
            return \$contact;
        }

        \$companies = \$this->companyModel
            ->getRepository()
            ->getCompaniesForContacts([\$contact[\x27id\x27]]);

        \$contact[\x27companies\x27] = \$companies[\$contact[\x27id\x27]] ?? [];

        return \$contact;
    }

    private function getContactCompanies(array &\$sendTo): void
    {
        foreach (\$sendTo as \$key => \$contact) {
            \$sendTo[\$key] = \$this->enrichedContactWithCompanies(\$contact);
        }
    }

    /**
     * Send an email to lead(s).
     *
     * @param array                   \$tokens
     * @param array                   \$assetAttachments
     * @param array<string>|Lead|null \$leadFields
     * @param bool                    \$saveStat
     *
     * @return bool|string[]
     *
     * @throws \\Doctrine\\ORM\\ORMException
     */
    public function sendSampleEmailToUser(
        \$email,
        \$users,
        \$leadFields = null,
        \$tokens = [],
        \$assetAttachments = [],
        \$saveStat = true,
    ) {
        if (!\$emailId = \$email->getId()) {
            return false;
        }

        if (!is_array(\$users)) {
            \$user  = [\x27id\x27 => \$users];
            \$users = [\$user];
        }

        // get email settings
        \$emailSettings = &\$this->getEmailSettings(\$email, false);

        // noone to send to so bail
        if (empty(\$users)) {
            return false;
        }

        // Generate and replace tokens
        \$event = new EmailSendEvent(
            null,
            [
                \x27content\x27      => \$email->getCustomHtml(),
                \x27email\x27        => \$email,
                \x27idHash\x27       => \x27xxxxxxxxxxxxxx\x27, // bogus ID
                \x27tokens\x27       => [\x27{tracking_pixel}\x27 => \x27\x27], // Override tracking_pixel
                \x27internalSend\x27 => true,
                \x27lead\x27         => \$leadFields,
            ]
        );
        \$this->dispatcher->dispatch(\$event, EmailEvents::EMAIL_ON_DISPLAY);

        \$mailer = \$this->mailHelper->getMailer(true);
        \$mailer->setLead(\$leadFields, true);
        \$mailer->setTokens(\$tokens);
        \$mailer->setEmail(\$email, false, \$assetAttachments, !\$saveStat);

        \$errors = [];
        foreach (\$users as \$user) {
            \$idHash = uniqid();
            \$mailer->setIdHash(\$idHash, \$saveStat);

            if (!is_array(\$user)) {
                \$id   = \$user;
                \$user = [\x27id\x27 => \$id];
            } else {
                \$id = \$user[\x27id\x27];
            }

            if (!isset(\$user[\x27email\x27])) {
                \$userEntity        = \$this->userModel->getEntity(\$id);
                \$user[\x27email\x27]     = \$userEntity->getEmail();
                \$user[\x27firstname\x27] = \$userEntity->getFirstName();
                \$user[\x27lastname\x27]  = \$userEntity->getLastName();
            }

            if (!\$mailer->setTo(\$user[\x27email\x27], \$user[\x27firstname\x27].\x27 \x27.\$user[\x27lastname\x27])) {
                \$errors[] = \"{\$user[\x27email\x27]}: \".\$this->translator->trans(\x27mautic.email.bounce.reason.bad_email\x27);
            } else {
                if (!\$mailer->queue(true)) {
                    \$errorArray = \$mailer->getErrors();
                    unset(\$errorArray[\x27failures\x27]);
                    \$errors[] = \"{\$user[\x27email\x27]}: \".implode(\x27; \x27, \$errorArray);
                }

                if (\$saveStat) {
                    \$saveEntities[] = \$mailer->createEmailStat(false, \$user[\x27email\x27]);
                }
            }
        }

        // flush the message
        if (!\$mailer->flushQueue()) {
            \$errorArray = \$mailer->getErrors();
            unset(\$errorArray[\x27failures\x27]);
            \$errors[] = implode(\x27; \x27, \$errorArray);
        }

        if (isset(\$saveEntities)) {
            \$this->emailStatModel->saveEntities(\$saveEntities);
        }

        // save some memory
        unset(\$mailer);

        return \$errors;
    }

    public function getEmailsIdsWithDependenciesOnSegment(\$segmentId): array
    {
        \$entities =  \$this->getEntities(
            [
                \x27filter\x27         => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27l.id\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => \$segmentId,
                        ],
                    ],
                ],
            ]
        );

        \$ids = [];
        foreach (\$entities as \$entity) {
            \$ids[] = \$entity->getId();
        }

        return \$ids;
    }

    public function isUpdatingTranslationChildren(): bool
    {
        return \$this->updatingTranslationChildren;
    }

    /**
     * @param string                                   \$route
     * @param array<string, string>|array<string, int> \$routeParams
     * @param bool                                     \$absolute
     * @param array<array<string>>                     \$clickthrough
     *
     * @return string
     */
    public function buildUrl(\$route, \$routeParams = [], \$absolute = true, \$clickthrough = [])
    {
        \$parts = parse_url(\$this->coreParametersHelper->get(\x27site_url\x27) ?: \x27\x27);

        \$context         = \$this->router->getContext();
        \$original_host   = \$context->getHost();
        \$original_scheme = \$context->getScheme();

        if (!empty(\$parts[\x27host\x27])) {
            \$this->router->getContext()->setHost(\$parts[\x27host\x27]);
        }
        if (!empty(\$parts[\x27scheme\x27])) {
            \$this->router->getContext()->setScheme(\$parts[\x27scheme\x27]);
        }

        \$url = parent::buildUrl(\$route, \$routeParams, \$absolute, \$clickthrough);

        \$context->setHost(\$original_host);
        \$context->setScheme(\$original_scheme);

        return \$url;
    }

    /**
     * @throws \\Psr\\Cache\\InvalidArgumentException
     */
    protected function setCachedCount(mixed \$entity): void
    {
        \$queued  = \$this->cacheStorageHelper->get(sprintf(\x27%s|%s|%s\x27, \x27email\x27, \$entity->getId(), \x27queued\x27));
        \$pending = \$this->cacheStorageHelper->get(sprintf(\x27%s|%s|%s\x27, \x27email\x27, \$entity->getId(), \x27pending\x27));

        if (false !== \$queued) {
            \$entity->setQueuedCount(\$queued);
        }

        if (false !== \$pending) {
            \$entity->setPendingCount(\$pending);
        }
    }

    /**
     * Check if an email is a variant by looking it up in emailSettings.
     * Handles both parent emails and translations (translations inherit variant status from parent).
     *
     * @param array<int, array<string, mixed>> \$emailSettings
     */
    private function isEmailVariant(int \$emailId, array \$emailSettings): bool
    {
        // Check if it\x27s a parent email in emailSettings
        if (isset(\$emailSettings[\$emailId])) {
            return (bool) \$emailSettings[\$emailId][\x27isVariant\x27];
        }

        // It\x27s likely a translation - find it in translations and check if the parent is a variant
        foreach (\$emailSettings as \$settings) {
            if (isset(\$settings[\x27translations\x27][\$emailId])) {
                // Check the parent\x27s variant status (translations inherit variant status from parent)
                return (bool) \$settings[\x27isVariant\x27];
            }
        }

        // Default to false if not found (shouldn\x27t happen in normal operation)
        return false;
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
        return "@bundles/EmailBundle/Model/EmailModel.php";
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
        return new Source("", "@bundles/EmailBundle/Model/EmailModel.php", "/var/www/html/mautic/app/bundles/EmailBundle/Model/EmailModel.php");
    }
}
