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

/* @bundles/CampaignBundle/Controller/AjaxController.php */
class __TwigTemplate_479d059bb7f19ba46836d60772e9d306 extends Template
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

namespace Mautic\\CampaignBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Model\\EventLogModel;
use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class AjaxController extends CommonAjaxController
{
    public function __construct(
        private DateHelper \$dateHelper,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        parent::__construct(\$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    public function updateConnectionsAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$session        = \$request->getSession();
        \$campaignId     = InputHelper::clean(\$request->query->get(\x27campaignId\x27));
        \$canvasSettings = \$request->request->all()[\x27canvasSettings\x27] ?? [];
        if (empty(\$campaignId)) {
            \$dataArray = [\x27success\x27 => 0];
        } else {
            \$session->set(\x27mautic.campaign.\x27.\$campaignId.\x27.events.canvassettings\x27, \$canvasSettings);

            \$dataArray = [\x27success\x27 => 1];
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function updateScheduledCampaignEventAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$eventId      = (int) \$request->request->get(\x27eventId\x27);
        \$contactId    = (int) \$request->request->get(\x27contactId\x27);
        \$newDate      = InputHelper::clean(\$request->request->get(\x27date\x27));
        \$originalDate = InputHelper::clean(\$request->request->get(\x27originalDate\x27));

        \$dataArray = [\x27success\x27 => 0, \x27date\x27 => \$originalDate];

        if (!empty(\$eventId) && !empty(\$contactId) && !empty(\$newDate)) {
            if (\$log = \$this->getContactEventLog(\$eventId, \$contactId)) {
                \$newDate = new \\DateTime(\$newDate);

                if (\$newDate >= new \\DateTime()) {
                    \$log->setTriggerDate(\$newDate, \x27Manual date change via AJAX\x27);

                    /** @var EventLogModel \$logModel */
                    \$logModel = \$this->getModel(\x27campaign.event_log\x27);
                    \$logModel->saveEntity(\$log);

                    \$dataArray = [
                        \x27success\x27 => 1,
                        \x27date\x27    => \$newDate->format(\x27Y-m-d H:i:s\x27),
                    ];
                }
            }
        }

        // Format the date to match the view
        \$dataArray[\x27formattedDate\x27] = \$this->dateHelper->toFull(\$dataArray[\x27date\x27]);

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function cancelScheduledCampaignEventAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];

        \$eventId   = (int) \$request->request->get(\x27eventId\x27);
        \$contactId = (int) \$request->request->get(\x27contactId\x27);
        if (!empty(\$eventId) && !empty(\$contactId)) {
            if (\$log = \$this->getContactEventLog(\$eventId, \$contactId)) {
                \$log->setIsScheduled(false);

                /** @var EventLogModel \$logModel */
                \$logModel           = \$this->getModel(\x27campaign.event_log\x27);
                \$metadata           = \$log->getMetadata();
                \$metadata[\x27errors\x27] = \$this->translator->trans(
                    \x27mautic.campaign.event.cancelled.time\x27,
                    [\x27%date%\x27 => \$log->getTriggerDate()->format(\x27Y-m-d H:i:s\x27)]
                );
                \$log->setMetadata(\$metadata);
                \$logModel->getRepository()->saveEntity(\$log);

                \$dataArray = [\x27success\x27 => 1];
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * @return LeadEventLog|null
     */
    protected function getContactEventLog(\$eventId, \$contactId)
    {
        \$contact = \$this->getModel(\x27lead\x27)->getEntity(\$contactId);
        if (\$contact) {
            if (\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$contact->getPermissionUser())) {
                /** @var EventLogModel \$logModel */
                \$logModel = \$this->getModel(\x27campaign.event_log\x27);

                /** @var LeadEventLog \$log */
                \$log = \$logModel->getRepository()
                                ->findOneBy(
                                    [
                                        \x27lead\x27  => \$contactId,
                                        \x27event\x27 => \$eventId,
                                    ],
                                    [\x27dateTriggered\x27 => \x27desc\x27]
                                );

                if (\$log && (\$log->getTriggerDate() > new \\DateTime())) {
                    return \$log;
                }
            }
        }

        return null;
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
        return "@bundles/CampaignBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/AjaxController.php");
    }
}
