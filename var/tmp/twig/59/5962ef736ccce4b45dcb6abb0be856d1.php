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

/* @bundles/CampaignBundle/Controller/Api/EventLogApiController.php */
class __TwigTemplate_0ad3cadd8bbbae5d4316720c8ae2deef extends Template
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

namespace Mautic\\CampaignBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use FOS\\RestBundle\\View\\View;
use Mautic\\ApiBundle\\Controller\\FetchCommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\ApiBundle\\Serializer\\Exclusion\\FieldInclusionStrategy;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Model\\EventLogModel;
use Mautic\\CampaignBundle\\Model\\EventModel;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Controller\\LeadAccessTrait;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

/**
 * @extends FetchCommonApiController<LeadEventLog>
 */
class EventLogApiController extends FetchCommonApiController
{
    use LeadAccessTrait;

    private const LOG_SERIALIZATION = 30;

    /**
     * @var Campaign
     */
    protected \$campaign;

    /**
     * @var Lead
     */
    protected \$contact;

    /**
     * @var EventLogModel|null
     */
    protected \$model;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        AppVersion \$appVersion,
        RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$campaignEventLogModel = \$modelFactory->getModel(\x27campaign.event_log\x27);
        \\assert(\$campaignEventLogModel instanceof EventLogModel);
        \$this->model                    = \$campaignEventLogModel;
        \$this->entityClass              = LeadEventLog::class;
        \$this->entityNameOne            = \x27event\x27;
        \$this->entityNameMulti          = \x27events\x27;
        \$this->parentChildrenLevelDepth = 1;
        \$this->serializerGroups         = [
            \x27campaignList\x27,
            \x27ipAddressList\x27,
            self::LOG_SERIALIZATION => \x27campaignEventLogDetails\x27,
        ];

        // Only include the id of the parent
        \$this->addExclusionStrategy(new FieldInclusionStrategy([\x27id\x27], 1, \x27parent\x27));

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * @return Response
     */
    public function getEntitiesAction(Request \$request, UserHelper \$userHelper)
    {
        \$this->serializerGroups[self::LOG_SERIALIZATION] = \x27campaignEventStandaloneLogDetails\x27;
        \$this->serializerGroups[]                        = \x27campaignEventStandaloneList\x27;
        \$this->serializerGroups[]                        = \x27leadBasicList\x27;

        return parent::getEntitiesAction(\$request, \$userHelper);
    }

    /**
     * Get a list of events.
     *
     * @return Response
     */
    public function getContactEventsAction(Request \$request, UserHelper \$userHelper, \$contactId, \$campaignId = null)
    {
        // Ensure contact exists and user has access
        \$contact = \$this->checkLeadAccess(\$contactId, \x27view\x27);
        if (\$contact instanceof Response) {
            return \$contact;
        }

        // Ensure campaign exists and user has access
        if (!empty(\$campaignId)) {
            \$campaign = \$this->getModel(\x27campaign\x27)->getEntity(\$campaignId);
            if (null == \$campaign || !\$campaign->getId()) {
                return \$this->notFound();
            }
            if (!\$this->checkEntityAccess(\$campaign)) {
                return \$this->accessDenied();
            }
            // Check that contact is part of the campaign
            \$membership = \$campaign->getContactMembership(\$contact);
            if (0 === count(\$membership)) {
                return \$this->returnError(
                    \$this->translator->trans(
                        \x27mautic.campaign.error.contact_not_in_campaign\x27,
                        [\x27%campaign%\x27 => \$campaignId, \x27%contact%\x27 => \$contactId]
                    ),
                    Response::HTTP_CONFLICT
                );
            }

            \$this->campaign           = \$campaign;
            \$this->serializerGroups[] = \x27campaignEventWithLogsList\x27;
            \$this->serializerGroups[] = \x27campaignLeadList\x27;
        } else {
            unset(\$this->serializerGroups[self::LOG_SERIALIZATION]);
            \$this->serializerGroups[] = \x27campaignEventStandaloneList\x27;
            \$this->serializerGroups[] = \x27campaignEventStandaloneLogDetails\x27;
        }

        \$this->contact                   = \$contact;
        \$this->extraGetEntitiesArguments = [
            \x27contact_id\x27  => \$contactId,
            \x27campaign_id\x27 => \$campaignId,
        ];

        return \$this->getEntitiesAction(\$request, \$userHelper);
    }

    /**
     * @return Response
     */
    public function editContactEventAction(Request \$request, \$eventId, \$contactId)
    {
        \$parameters = \$request->request->all();

        // Ensure contact exists and user has access
        \$contact = \$this->checkLeadAccess(\$contactId, \x27edit\x27);
        if (\$contact instanceof Response) {
            return \$contact;
        }

        /** @var EventModel \$eventModel */
        \$eventModel = \$this->getModel(\x27campaign.event\x27);
        /** @var Event \$event */
        \$event = \$eventModel->getEntity(\$eventId);
        if (null === \$event || !\$event->getId()) {
            return \$this->notFound();
        }

        // Ensure campaign edit access
        \$campaign = \$event->getCampaign();
        if (!\$this->checkEntityAccess(\$campaign, \x27edit\x27)) {
            return \$this->accessDenied();
        }

        \$result = \$this->model->updateContactEvent(\$event, \$contact, \$parameters);

        if (is_string(\$result)) {
            return \$this->returnError(\$result, Response::HTTP_CONFLICT);
        }
        [\$log, \$created] = \$result;

        \$event->addContactLog(\$log);
        \$view = \$this->view(
            [
                \$this->entityNameOne => \$event,
            ],
            (\$created) ? Response::HTTP_CREATED : Response::HTTP_OK
        );
        \$this->serializerGroups[] = \x27campaignEventWithLogsDetails\x27;
        \$this->serializerGroups[] = \x27campaignBasicList\x27;
        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
    }

    /**
     * @return array|Response
     */
    public function editEventsAction(Request \$request)
    {
        \$parameters = \$request->request->all();

        \$valid = \$this->validateBatchPayload(\$parameters);
        if (\$valid instanceof Response) {
            return \$valid;
        }

        \$events   = \$this->getBatchEntities(\$parameters, \$errors, false, \x27eventId\x27, \$this->getModel(\x27campaign.event\x27), false);
        \$contacts = \$this->getBatchEntities(\$parameters, \$errors, false, \x27contactId\x27, \$this->getModel(\x27lead\x27), false);

        \$this->inBatchMode = true;
        \$errors            = [];
        foreach (\$parameters as \$key => \$params) {
            if (!isset(\$params[\x27eventId\x27]) || !isset(\$params[\x27contactId\x27]) || !isset(\$events[\$params[\x27eventId\x27]])
                || !isset(\$contacts[\$params[\x27contactId\x27]])
            ) {
                \$errors[\$key] = \$this->notFound(\x27mautic.campaign.error.edit_events.request_invalid\x27);

                continue;
            }

            \$event = \$events[\$params[\x27eventId\x27]];

            // Ensure contact exists and user has access
            \$contact = \$this->checkLeadAccess(\$contacts[\$params[\x27contactId\x27]], \x27edit\x27);
            if (\$contact instanceof Response) {
                \$errors[\$key] = \$contact->getContent();

                continue;
            }

            // Ensure campaign edit access
            \$campaign = \$event->getCampaign();
            if (!\$this->checkEntityAccess(\$campaign, \x27edit\x27)) {
                \$errors[\$key] = \$this->accessDenied();

                continue;
            }

            \$result = \$this->model->updateContactEvent(\$event, \$contact, \$params);

            if (is_string(\$result)) {
                \$errors[\$key] = \$this->returnError(\$result, Response::HTTP_CONFLICT);
            } else {
                [\$log, \$created] = \$result;
                \$event->addContactLog(\$log);
            }
        }

        \$payload = [
            \$this->entityNameMulti => \$events,
        ];

        if (!empty(\$errors)) {
            \$payload[\x27errors\x27] = \$errors;
        }

        \$view                     = \$this->view(\$payload, Response::HTTP_OK);
        \$this->serializerGroups[] = \x27campaignEventWithLogsList\x27;
        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
    }

    protected function view(\$data = null, ?int \$statusCode = null, array \$headers = []): View
    {
        if (\$this->campaign) {
            \$data[\x27campaign\x27] = \$this->campaign;

            if (\$this->contact) {
                [\$data[\x27membership\x27], \$ignore] = \$this->prepareEntitiesForView(\$this->campaign->getContactMembership(\$this->contact));
            }
        }

        return parent::view(\$data, \$statusCode, \$headers);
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
        return "@bundles/CampaignBundle/Controller/Api/EventLogApiController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/Api/EventLogApiController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/Api/EventLogApiController.php");
    }
}
