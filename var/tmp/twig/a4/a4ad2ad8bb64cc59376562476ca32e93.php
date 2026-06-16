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

/* @bundles/CampaignBundle/Controller/Api/CampaignApiController.php */
class __TwigTemplate_3312abec54cda37c796effe9b036744d extends Template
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
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Helper\\CampaignContactCountHelper;
use Mautic\\CampaignBundle\\Membership\\MembershipManager;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CampaignBundle\\Model\\EventModel;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ImportHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Controller\\LeadAccessTrait;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Validator\\ConstraintViolationInterface;
use Symfony\\Component\\Validator\\ConstraintViolationListInterface;
use Symfony\\Component\\Validator\\Validator\\ValidatorInterface;

/**
 * @extends CommonApiController<Campaign>
 */
class CampaignApiController extends CommonApiController
{
    use LeadAccessTrait;

    /**
     * @var CampaignModel|null
     */
    protected \$model;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        private RequestStack \$requestStack,
        private MembershipManager \$membershipManager,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
        private ValidatorInterface \$validator,
        private EventModel \$eventModel,
        private CampaignContactCountHelper \$contactCountHelper,
    ) {
        \$campaignModel = \$modelFactory->getModel(\x27campaign\x27);
        \\assert(\$campaignModel instanceof CampaignModel);

        \$this->model             = \$campaignModel;
        \$this->entityClass       = Campaign::class;
        \$this->entityNameOne     = \x27campaign\x27;
        \$this->entityNameMulti   = \x27campaigns\x27;
        \$this->permissionBase    = \x27campaign:campaigns\x27;
        \$this->serializerGroups  = [
            \x27campaignDetails\x27,
            \x27campaignEventDetails\x27,
            \x27categoryList\x27,
            \x27publishDetails\x27,
            \x27leadListList\x27,
            \x27formList\x27,
        ];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    public function getEntitiesAction(Request \$request, UserHelper \$userHelper)
    {
        \$response = parent::getEntitiesAction(\$request, \$userHelper);

        \$withCounts = \$request->query->has(\x27withContactCounts\x27)
            && \x27false\x27 !== strtolower((string) \$request->query->get(\x27withContactCounts\x27, \x27true\x27));
        if (!\$withCounts) {
            return \$response;
        }

        \$content = json_decode(\$response->getContent(), true);

        if (!isset(\$content[\$this->entityNameMulti]) || empty(\$content[\$this->entityNameMulti])) {
            return \$response;
        }

        \$campaignIds = array_keys(\$content[\$this->entityNameMulti]);

        \$contactCounts = \$this->contactCountHelper->getContactCounts(\$campaignIds);

        foreach (\$content[\$this->entityNameMulti] as \$id => &\$campaign) {
            \$campaign[\x27contactCount\x27]          = \$contactCounts[\$id][\x27contactCount\x27] ?? 0;
            \$campaign[\x27contactCountFetchedAt\x27] = \$contactCounts[\$id][\x27countFetchedAt\x27] ?? null;
        }

        \$response->setContent(json_encode(\$content));

        return \$response;
    }

    /**
     * Adds a lead to a campaign.
     *
     * @param int \$id     Campaign ID
     * @param int \$leadId Lead ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function addLeadAction(\$id, \$leadId)
    {
        \$entity = \$this->model->getEntity(\$id);
        if (null !== \$entity) {
            \$leadModel = \$this->getModel(\x27lead\x27);
            \$lead      = \$leadModel->getEntity(\$leadId);

            if (null == \$lead) {
                return \$this->notFound();
            } elseif (!\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getOwner())) {
                return \$this->accessDenied();
            }

            \$this->membershipManager->addContact(\$lead, \$entity);

            \$view = \$this->view([\x27success\x27 => 1], Response::HTTP_OK);

            return \$this->handleView(\$view);
        }

        return \$this->notFound();
    }

    /**
     * Removes given lead from a campaign.
     *
     * @param int \$id     Campaign ID
     * @param int \$leadId Lead ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function removeLeadAction(\$id, \$leadId)
    {
        \$entity = \$this->model->getEntity(\$id);
        if (null !== \$entity) {
            \$lead = \$this->checkLeadAccess(\$leadId, \x27edit\x27);
            if (\$lead instanceof Response) {
                return \$lead;
            }

            \$this->membershipManager->removeContact(\$lead, \$entity);

            \$view = \$this->view([\x27success\x27 => 1], Response::HTTP_OK);

            return \$this->handleView(\$view);
        }

        return \$this->notFound();
    }

    /**
     * @param Campaign &\$entity
     * @param string   \$action
     */
    protected function preSaveEntity(&\$entity, \$form, \$parameters, \$action = \x27edit\x27)
    {
        \$method = \$this->requestStack->getCurrentRequest()->getMethod();

        if (\x27POST\x27 === \$method || \x27PUT\x27 === \$method) {
            if (empty(\$parameters[\x27events\x27])) {
                \$msg = \$this->translator->trans(\x27mautic.campaign.form.events.notempty\x27, [], \x27validators\x27);

                return \$this->returnError(\$msg, Response::HTTP_BAD_REQUEST);
            } elseif (empty(\$parameters[\x27lists\x27]) && empty(\$parameters[\x27forms\x27])) {
                \$msg = \$this->translator->trans(\x27mautic.campaign.form.sources.notempty\x27, [], \x27validators\x27);

                return \$this->returnError(\$msg, Response::HTTP_BAD_REQUEST);
            }
        }

        \$deletedSources = [\x27lists\x27 => [], \x27forms\x27 => []];
        \$deletedEvents  = [];
        \$currentSources = [
            \x27lists\x27 => isset(\$parameters[\x27lists\x27]) ? \$this->modifyCampaignEventArray(\$parameters[\x27lists\x27]) : [],
            \x27forms\x27 => isset(\$parameters[\x27forms\x27]) ? \$this->modifyCampaignEventArray(\$parameters[\x27forms\x27]) : [],
        ];

        // delete events and sources which does not exist in the PUT request
        if (\x27PUT\x27 === \$method) {
            \$requestEventIds   = [];
            \$requestSegmentIds = [];
            \$requestFormIds    = [];

            foreach (\$parameters[\x27events\x27] as \$key => \$requestEvent) {
                if (!isset(\$requestEvent[\x27id\x27])) {
                    return \$this->returnError(\x27\$campaign[events][\x27.\$key.\x27][\"id\"] is missing\x27, Response::HTTP_BAD_REQUEST);
                }
                \$requestEventIds[] = \$requestEvent[\x27id\x27];
            }

            foreach (\$entity->getEvents() as \$currentEvent) {
                if (!in_array(\$currentEvent->getId(), \$requestEventIds)) {
                    \$deletedEvents[] = [\x27id\x27 => \$currentEvent->getId()];
                }
            }

            if (isset(\$parameters[\x27lists\x27])) {
                foreach (\$parameters[\x27lists\x27] as \$requestSegment) {
                    if (!isset(\$requestSegment[\x27id\x27])) {
                        return \$this->returnError(\x27\$campaign[lists][\x27.\$key.\x27][\"id\"] is missing\x27, Response::HTTP_BAD_REQUEST);
                    }
                    \$requestSegmentIds[] = \$requestSegment[\x27id\x27];
                }
            }

            foreach (\$entity->getLists() as \$currentSegment) {
                if (!in_array(\$currentSegment->getId(), \$requestSegmentIds)) {
                    \$deletedSources[\x27lists\x27][\$currentSegment->getId()] = \x27ignore\x27;
                }
            }

            if (isset(\$parameters[\x27forms\x27])) {
                foreach (\$parameters[\x27forms\x27] as \$requestForm) {
                    if (!isset(\$requestForm[\x27id\x27])) {
                        return \$this->returnError(\x27\$campaign[forms][\x27.\$key.\x27][\"id\"] is missing\x27, Response::HTTP_BAD_REQUEST);
                    }
                    \$requestFormIds[] = \$requestForm[\x27id\x27];
                }
            }

            foreach (\$entity->getForms() as \$currentForm) {
                if (!in_array(\$currentForm->getId(), \$requestFormIds)) {
                    \$deletedSources[\x27forms\x27][\$currentForm->getId()] = \x27ignore\x27;
                }
            }
        }

        // Set lead sources
        \$this->model->setLeadSources(\$entity, \$currentSources, \$deletedSources);

        // Build and set Event entities
        if (isset(\$parameters[\x27events\x27]) && isset(\$parameters[\x27canvasSettings\x27])) {
            \$this->model->setEvents(\$entity, \$parameters[\x27events\x27], \$parameters[\x27canvasSettings\x27], \$deletedEvents);
        }

        /** @var array<ConstraintViolationListInterface<ConstraintViolationInterface>> \$eventViolations */
        \$eventViolations = array_filter(
            array_map(
                fn (Event \$event) => \$this->validator->validate(\$event),
                \$entity->getEvents()->toArray()
            ),
            fn (\$error) => \$error->count() > 0
        );

        if (count(\$eventViolations) > 0) {
            \$errors = [];
            foreach (\$eventViolations as \$violationList) {
                foreach (\$violationList as \$violation) {
                    \\assert(\$violation instanceof ConstraintViolationInterface);
                    \$errors[] = [
                        \x27code\x27    => \$violation->getCode(),
                        \x27message\x27 => \$violation->getMessage(),
                        \x27details\x27 => \$violation->getPropertyPath(),
                        \x27type\x27    => \x27validation\x27,
                    ];
                }
            }

            \$view = \$this->view([\x27errors\x27 => \$errors], Response::HTTP_UNPROCESSABLE_ENTITY);

            return \$this->handleView(\$view);
        }

        // Persist to the database before building connection so that IDs are available
        \$this->model->saveEntity(\$entity);

        // Update canvas settings with new event IDs then save
        if (isset(\$parameters[\x27canvasSettings\x27])) {
            \$this->model->setCanvasSettings(\$entity, \$parameters[\x27canvasSettings\x27]);
        }

        if (Request::METHOD_PUT === \$method && !empty(\$deletedEvents)) {
            \$this->eventModel->deleteEvents(\$entity->getEvents()->toArray(), \$deletedEvents);
        }
    }

    /**
     * Change the array structure.
     *
     * @param array \$events
     */
    public function modifyCampaignEventArray(\$events): array
    {
        \$updatedEvents = [];

        if (\$events && is_array(\$events)) {
            foreach (\$events as \$event) {
                if (!empty(\$event[\x27id\x27])) {
                    \$updatedEvents[\$event[\x27id\x27]] = \x27ignore\x27;
                }
            }
        }

        return \$updatedEvents;
    }

    /**
     * Obtains a list of campaign contacts.
     *
     * @return Response
     */
    public function getContactsAction(Request \$request, \$id)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity)) {
            return \$this->accessDenied();
        }

        \$where = InputHelper::clean(\$request->query->get(\x27where\x27) ?? []);
        \$order = InputHelper::clean(\$request->query->get(\x27order\x27) ?? []);
        \$start = (int) \$request->query->get(\x27start\x27, 0);
        \$limit = (int) \$request->query->get(\x27limit\x27, 100);

        \$where[] = [
            \x27col\x27  => \x27campaign_id\x27,
            \x27expr\x27 => \x27eq\x27,
            \x27val\x27  => \$id,
        ];

        \$where[] = [
            \x27col\x27  => \x27manually_removed\x27,
            \x27expr\x27 => \x27eq\x27,
            \x27val\x27  => 0,
        ];

        return \$this->forward(
            \x27Mautic\\CoreBundle\\Controller\\Api\\StatsApiController::listAction\x27,
            [
                \x27table\x27     => \x27campaign_leads\x27,
                \x27itemsName\x27 => \x27contacts\x27,
                \x27order\x27     => \$order,
                \x27where\x27     => \$where,
                \x27start\x27     => \$start,
                \x27limit\x27     => \$limit,
            ]
        );
    }

    public function cloneCampaignAction(\$campaignId)
    {
        if (empty(\$campaignId) || false == intval(\$campaignId)) {
            return \$this->notFound();
        }

        \$original = \$this->model->getEntity(\$campaignId);
        if (empty(\$original)) {
            return \$this->notFound();
        }
        \$entity = clone \$original;

        if (!\$this->checkEntityAccess(\$entity, \x27create\x27)) {
            return \$this->accessDenied();
        }

        \$this->model->saveEntity(\$entity);

        \$headers = [];
        // return the newly created entities location if applicable

        \$route               = \x27mautic_api_campaigns_getone\x27;
        \$headers[\x27Location\x27] = \$this->generateUrl(
            \$route,
            array_merge([\x27id\x27 => \$entity->getId()], \$this->routeParams),
            true
        );

        \$view = \$this->view([\$this->entityNameOne => \$entity], Response::HTTP_OK, \$headers);

        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
    }

    /**
     * Get a list of events.
     */
    public function exportCampaignAction(Request \$request, int \$campaignId): Response
    {
        // Check if the campaign exists
        \$campaign = \$this->model->getEntity(\$campaignId);
        if (!\$campaign) {
            return \$this->notFound();
        }

        // Check if user has permission to export campaigns
        if (!\$this->security->isGranted(\x27campaign:export:enable\x27, \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        // Dispatch event to collect campaign data for export
        \$event = new EntityExportEvent(Campaign::ENTITY_NAME, \$campaignId);
        \$this->dispatcher->dispatch(\$event);
        \$data = \$event->getEntities();

        // Prepare response
        \$view = \$this->view([\$data], Response::HTTP_OK);
        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
    }

    public function importCampaignAction(Request \$request, UserHelper \$userHelper, ImportHelper \$importHelper): Response
    {
        // Check if user has permission to import campaigns
        if (!\$this->security->isGranted(\x27campaign:imports:create\x27)) {
            return \$this->accessDenied();
        }

        // Decode request JSON
        \$data = json_decode(\$request->getContent(), true);

        if (!\$data || !isset(\$data[0][Campaign::ENTITY_NAME])) {
            \$files = \$request->files->all();

            if (1 !== count(\$files)) {
                return \$this->handleView(
                    \$this->view([\x27error\x27 => \$this->translator->trans(\x27mautic.campaign.api.import.incorrect_zip_file\x27, [], \x27messages\x27)], Response::HTTP_BAD_REQUEST)
                );
            }

            \$uploadedFile = array_values(\$files)[0];

            if (!\$uploadedFile->isValid()) {
                return \$this->handleView(
                    \$this->view([\x27error\x27 => \$this->translator->trans(\x27mautic.campaign.api.import.upload_failed\x27, [], \x27messages\x27)], Response::HTTP_BAD_REQUEST)
                );
            }

            if (\x27zip\x27 !== strtolower(\$uploadedFile->getClientOriginalExtension())) {
                return \$this->handleView(
                    \$this->view([\x27error\x27 => \$this->translator->trans(\x27mautic.campaign.api.import.incorrect_upload_file_format\x27, [], \x27messages\x27)], Response::HTTP_BAD_REQUEST)
                );
            }

            \$zipPath = \$uploadedFile->getPathname();

            if (!file_exists(\$zipPath)) {
                return \$this->handleView(
                    \$this->view([\x27error\x27 => \$this->translator->trans(\x27mautic.campaign.api.import.uploaded_file_no_exist\x27, [], \x27messages\x27)], Response::HTTP_INTERNAL_SERVER_ERROR)
                );
            }

            try {
                \$data = \$importHelper->readZipFile(\$zipPath);
            } catch (\\RuntimeException \$e) {
                unlink(\$zipPath);

                return \$this->handleView(
                    \$this->view([\x27error\x27 => \$e->getMessage()], Response::HTTP_BAD_REQUEST)
                );
            }
        }
        \$importHelper->recursiveRemoveEmailaddress(\$data);
        \$userId = \$userHelper->getUser()->getId();

        foreach (\$data as \$entity) {
            \$event  = new EntityImportEvent(Campaign::ENTITY_NAME, \$entity, \$userId);
            \$this->dispatcher->dispatch(\$event);
        }
        \$view = \$this->view([\$this->translator->trans(\x27mautic.campaign.campaign.import.finished\x27, [], \x27messages\x27)], Response::HTTP_CREATED);
        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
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
        return "@bundles/CampaignBundle/Controller/Api/CampaignApiController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/Api/CampaignApiController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/Api/CampaignApiController.php");
    }
}
