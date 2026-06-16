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

/* @bundles/EmailBundle/Controller/AjaxController.php */
class __TwigTemplate_2d12b2d795493fc815cf296c3dfd74e5 extends Template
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

namespace Mautic\\EmailBundle\\Controller;

use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CacheBundle\\Cache\\CacheProvider;
use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Controller\\AjaxLookupControllerTrait;
use Mautic\\CoreBundle\\Controller\\VariantAjaxControllerTrait;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\EmailBundle\\Helper\\PlainTextHelper;
use Mautic\\EmailBundle\\Mailer\\Message\\MauticMessage;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\EmailBundle\\MonitoredEmail\\Mailbox;
use Mautic\\EmailBundle\\Stats\\EmailDependencies;
use Mautic\\PageBundle\\Form\\Type\\AbTestPropertiesType;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Mailer\\Exception\\TransportExceptionInterface;
use Symfony\\Component\\Mailer\\Transport\\TransportInterface;
use Symfony\\Component\\Mime\\Address;
use Twig\\Environment;

class AjaxController extends CommonAjaxController
{
    use VariantAjaxControllerTrait;
    use AjaxLookupControllerTrait;

    public function getAbTestFormAction(Request \$request, FormFactoryInterface \$formFactory, EmailModel \$emailModel, Environment \$twig): JsonResponse
    {
        return \$this->sendJsonResponse(\$this->getAbTestForm(
            \$request,
            \$emailModel,
            fn (\$formType, \$formOptions) => \$formFactory->create(AbTestPropertiesType::class, [], [\x27formType\x27 => \$formType, \x27formTypeOptions\x27 => \$formOptions]),
            fn (\$form)                   => \$this->renderView(\x27@MauticEmail/AbTest/form.html.twig\x27, [\x27form\x27 => \$this->setFormTheme(\$form, \$twig, [\x27@MauticEmail/AbTest/form.html.twig\x27, \x27@MauticEmail/FormTheme/Email/layout.html.twig\x27])]),
            \x27email_abtest_settings\x27,
            \x27emailform\x27
        ));
    }

    public function sendBatchAction(Request \$request): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];

        /** @var EmailModel \$model */
        \$model    = \$this->getModel(\x27email\x27);
        \$objectId = \$request->request->get(\x27id\x27, 0);
        \$pending  = \$request->request->get(\x27pending\x27, 0);
        \$limit    = \$request->request->get(\x27batchlimit\x27, 100);

        if (\$objectId && \$entity = \$model->getEntity(\$objectId)) {
            \$dataArray[\x27success\x27] = 1;
            \$session              = \$request->getSession();
            \$progress             = \$session->get(\x27mautic.email.send.progress\x27, [0, (int) \$pending]);
            \$stats                = \$session->get(\x27mautic.email.send.stats\x27, [\x27sent\x27 => 0, \x27failed\x27 => 0, \x27failedRecipients\x27 => []]);
            \$inProgress           = \$session->get(\x27mautic.email.send.active\x27, false);

            if (\$pending && !\$inProgress && \$entity->isPublished()) {
                \$session->set(\x27mautic.email.send.active\x27, true);
                [\$batchSentCount, \$batchFailedCount, \$batchFailedRecipients] = \$model->sendEmailToLists(\$entity, null, \$limit);

                \$progress[0] += (\$batchSentCount + \$batchFailedCount);
                \$stats[\x27sent\x27] += \$batchSentCount;
                \$stats[\x27failed\x27] += \$batchFailedCount;

                foreach (\$batchFailedRecipients as \$emails) {
                    \$stats[\x27failedRecipients\x27] = \$stats[\x27failedRecipients\x27] + \$emails;
                }

                \$session->set(\x27mautic.email.send.progress\x27, \$progress);
                \$session->set(\x27mautic.email.send.stats\x27, \$stats);
                \$session->set(\x27mautic.email.send.active\x27, false);
            }

            \$dataArray[\x27percent\x27]  = (\$progress[1]) ? ceil((\$progress[0] / \$progress[1]) * 100) : 100;
            \$dataArray[\x27progress\x27] = \$progress;
            \$dataArray[\x27stats\x27]    = \$stats;
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Called by parent::getBuilderTokensAction().
     *
     * @return array
     */
    protected function getBuilderTokens(\$query)
    {
        /** @var EmailModel \$model */
        \$model = \$this->getModel(\x27email\x27);

        return \$model->getBuilderComponents(null, [\x27tokens\x27], (string) \$query);
    }

    public function generatePlaintTextAction(Request \$request): JsonResponse
    {
        \$custom = \$request->request->get(\x27custom\x27);

        \$parser = new PlainTextHelper(
            [
                \x27base_url\x27 => \$request->getSchemeAndHttpHost().\$request->getBasePath(),
            ]
        );

        \$dataArray = [
            \x27text\x27 => \$parser->setHtml(\$custom)->getText(),
        ];

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function getAttachmentsSizeAction(Request \$request, AssetModel \$assetModel): JsonResponse
    {
        \$assets = \$request->query->all()[\x27assets\x27] ?? [];
        \$size   = 0;
        if (\$assets) {
            \$size = \$assetModel->getTotalFilesize(\$assets);
        }

        return \$this->sendJsonResponse([\x27size\x27 => \$size]);
    }

    /**
     * Tests monitored email connection settings.
     */
    public function testMonitoredEmailServerConnectionAction(Request \$request, Mailbox \$mailbox): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0, \x27message\x27 => \x27\x27];

        if (\$this->user->isAdmin()) {
            \$settings = \$request->request->all();

            if (empty(\$settings[\x27password\x27])) {
                \$existingMonitoredSettings = \$this->coreParametersHelper->get(\x27monitored_email\x27);
                if (is_array(\$existingMonitoredSettings) && (!empty(\$existingMonitoredSettings[\$settings[\x27mailbox\x27]][\x27password\x27]))) {
                    \$settings[\x27password\x27] = \$existingMonitoredSettings[\$settings[\x27mailbox\x27]][\x27password\x27];
                }
            }

            try {
                \$mailbox->setMailboxSettings(\$settings);
                \$folders = \$mailbox->getListingFolders();
                if (!empty(\$folders)) {
                    \$dataArray[\x27folders\x27] = \x27\x27;
                    foreach (\$folders as \$folder) {
                        \$dataArray[\x27folders\x27] .= \"<option value=\\\"\$folder\\\">\$folder</option>\\n\";
                    }
                }
                \$dataArray[\x27success\x27] = 1;
                \$dataArray[\x27message\x27] = \$this->translator->trans(\x27mautic.core.success\x27);
            } catch (\\Exception \$e) {
                \$dataArray[\x27message\x27] = \$this->translator->trans(\$e->getMessage());
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function sendTestEmailAction(TransportInterface \$transport, UserHelper \$userHelper, CoreParametersHelper \$parametersHelper): Response
    {
        \$user  = \$userHelper->getUser();
        \$email = (new MauticMessage())
            ->subject(\$this->translator->trans(\x27mautic.email.config.mailer.transport.test_send.subject\x27))
            ->text(\$this->translator->trans(\x27mautic.email.config.mailer.transport.test_send.body\x27))
            ->from(new Address(\$parametersHelper->get(\x27mailer_from_email\x27), \$parametersHelper->get(\x27mailer_from_name\x27) ?: \x27\x27))
            ->to(new Address(\$user->getEmail(), trim(\$user->getFirstName().\x27 \x27.\$user->getLastName()) ?: \x27\x27));

        \$success = 1;
        \$message = \$this->translator->trans(\x27mautic.core.success\x27);

        try {
            \$transport->send(\$email);
        } catch (TransportExceptionInterface \$e) {
            \$success = 0;
            \$message = \$e->getMessage();
        }

        return \$this->sendJsonResponse([\x27success\x27 => \$success, \x27message\x27 => \$message]);
    }

    public function getEmailCountStatsAction(Request \$request): JsonResponse
    {
        /** @var EmailModel \$model */
        \$model = \$this->getModel(\x27email\x27);

        \$id  = \$request->query->get(\x27id\x27);
        \$ids = \$request->query->all()[\x27ids\x27] ?? [];

        // Support for legacy calls
        if (!\$ids && \$id) {
            \$ids = [\$id];
        }

        \$data = [];
        foreach (\$ids as \$id) {
            if (\$email = \$model->getEntity(\$id)) {
                \$pending = \$model->getPendingLeads(\$email, null, true);
                \$queued  = \$model->getQueuedCounts(\$email);

                \$data[] = [
                    \x27id\x27          => \$email->getId(),
                    \x27pending\x27     => \x27list\x27 === \$email->getEmailType() && \$pending ? \$this->translator->trans(
                        \x27mautic.email.stat.leadcount\x27,
                        [\x27%count%\x27 => \$pending]
                    ) : 0,
                    \x27queued\x27      => (\$queued) ? \$this->translator->trans(\x27mautic.email.stat.queued\x27, [\x27%count%\x27 => \$queued]) : 0,
                    \x27sentCount\x27   => \$this->translator->trans(\x27mautic.email.stat.sentcount\x27, [\x27%count%\x27 => \$email->getSentCount(true)]),
                    \x27readCount\x27   => \$this->translator->trans(\x27mautic.email.stat.readcount\x27, [\x27%count%\x27 => \$email->getReadCount(true)]),
                    \x27readPercent\x27 => \$this->translator->trans(\x27mautic.email.stat.readpercent\x27, [\x27%count%\x27 => \$email->getReadPercentage(true)]),
                ];
            }
        }

        // Support for legacy calls
        if (\$request->get(\x27id\x27) && !empty(\$data[0])) {
            \$data = \$data[0];
        } else {
            \$data = [
                \x27success\x27 => 1,
                \x27stats\x27   => \$data,
            ];
        }

        return new JsonResponse(\$data);
    }

    public function getEmailDeliveredCountAction(Request \$request, CacheProvider \$cacheProvider): JsonResponse
    {
        \$emailId = (int) InputHelper::clean(\$request->query->get(\x27id\x27));

        if (0 === \$emailId) {
            return \$this->sendJsonResponse([
                \x27success\x27 => 0,
                \x27message\x27 => \$this->translator->trans(\x27mautic.core.error.badrequest\x27),
            ], 400);
        }

        \$cacheTimeout = (int) \$this->coreParametersHelper->get(\x27cached_data_timeout\x27);
        \$cacheItem    = \$cacheProvider->getItem(\x27email.stats.delivered.\x27.\$emailId);

        if (\$cacheItem->isHit()) {
            \$deliveredCount = \$cacheItem->get();
        } else {
            /** @var EmailModel \$model */
            \$model = \$this->getModel(\x27email\x27);

            \$email = \$model->getEntity(\$emailId);
            if (null === \$email) {
                return \$this->sendJsonResponse([
                    \x27success\x27 => 0,
                    \x27message\x27 => \$this->translator->trans(\x27mautic.api.call.notfound\x27),
                ], 404);
            }
            \$deliveredCount = \$model->getDeliveredCount(\$email);
            \$cacheItem->set(\$deliveredCount);
            \$cacheItem->expiresAfter(\$cacheTimeout * 60);
            \$cacheProvider->save(\$cacheItem);
        }

        return \$this->sendJsonResponse([
            \x27success\x27     => 1,
            \x27delivered\x27   => \$deliveredCount,
        ]);
    }

    public function heatmapAction(Request \$request, EmailModel \$model): JsonResponse
    {
        \$emailId     = (int) \$request->query->get(\x27id\x27);
        \$email       = \$model->getEntity(\$emailId);

        if (null === \$email) {
            return \$this->sendJsonResponse([
                \x27message\x27 => \$this->translator->trans(\x27mautic.api.call.notfound\x27),
            ], 404);
        }

        if (!\$this->security->hasEntityAccess(
            \x27email:emails:viewown\x27,
            \x27email:emails:viewother\x27,
            \$email->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        \$content           = \$email->getCustomHtml();
        \$clickStats        = \$model->getEmailClickStats(\$emailId);
        \$totalUniqueClicks = array_sum(array_column(\$clickStats, \x27unique_hits\x27));
        \$totalClicks       = array_sum(array_column(\$clickStats, \x27hits\x27));
        foreach (\$clickStats as &\$stat) {
            \$stat[\x27unique_hits_rate\x27] = round(\$totalUniqueClicks > 0 ? (\$stat[\x27unique_hits\x27] / \$totalUniqueClicks) : 0, 4);
            \$stat[\x27unique_hits_text\x27] = \$this->translator->trans(\x27mautic.email.heatmap.clicks\x27, [\x27%count%\x27 => \$stat[\x27unique_hits\x27]]);
            \$stat[\x27hits_rate\x27]        = round(\$totalClicks > 0 ? (\$stat[\x27hits\x27] / \$totalClicks) : 0, 4);
            \$stat[\x27hits_text\x27]        = \$this->translator->trans(\x27mautic.email.heatmap.clicks\x27, [\x27%count%\x27 => \$stat[\x27hits\x27]]);
        }
        \$legendTemplate = \$this->renderView(\x27@MauticEmail/Heatmap/heatmap_legend.html.twig\x27, [
            \x27totalClicks\x27       => \$totalClicks,
            \x27totalUniqueClicks\x27 => \$totalUniqueClicks,
        ]);

        return \$this->sendJsonResponse([
            \x27content\x27           => \$content,
            \x27clickStats\x27        => \$clickStats,
            \x27totalUniqueClicks\x27 => \$totalUniqueClicks,
            \x27totalClicks\x27       => \$totalClicks,
            \x27legendTemplate\x27    => \$legendTemplate,
        ]);
    }

    public function getEmailUsagesAction(Request \$request, EmailDependencies \$emailDependencies): JsonResponse
    {
        \$emailId = (int) \$request->query->get(\x27id\x27);

        if (0 === \$emailId) {
            return \$this->sendJsonResponse([
                \x27message\x27 => \$this->translator->trans(\x27mautic.core.error.badrequest\x27),
            ], 400);
        }

        \$usagesHtml = \$this->renderView(\x27@MauticCore/Helper/usage.html.twig\x27, [
            \x27title\x27    => \$this->translator->trans(\x27mautic.email.usages\x27),
            \x27stats\x27    => \$emailDependencies->getChannelsIds(\$emailId),
            \x27noUsages\x27 => \$this->translator->trans(\x27mautic.email.no_usages\x27),
        ]);

        return \$this->sendJsonResponse([
            \x27usagesHtml\x27  => \$usagesHtml,
        ]);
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
        return "@bundles/EmailBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/EmailBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/EmailBundle/Controller/AjaxController.php");
    }
}
