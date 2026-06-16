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

/* @bundles/CampaignBundle/Controller/CampaignController.php */
class __TwigTemplate_d3ec2245335c778e9d09f92069bbdc45 extends Template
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

use Doctrine\\DBAL\\Cache\\CacheException;
use Doctrine\\ORM\\EntityManager;
use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\AssetBundle\\Event\\AssetExportListEvent;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Entity\\Summary;
use Mautic\\CampaignBundle\\Entity\\SummaryRepository;
use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CampaignBundle\\EventListener\\CampaignActionJumpToEventSubscriber;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CampaignBundle\\Model\\EventModel;
use Mautic\\CampaignBundle\\Service\\PublishStateService;
use Mautic\\CoreBundle\\Controller\\AbstractStandardFormController;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\ExportHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Controller\\EntityContactsTrait;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\BinaryFileResponse;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

class CampaignController extends AbstractStandardFormController
{
    use EntityContactsTrait;

    /**
     * @var array<string, mixed>
     */
    protected array \$campaignElements = [];

    /**
     * @var array<string, mixed>
     */
    protected \$addedSources = [];

    /**
     * @var array<string, mixed>
     */
    protected \$campaignEvents = [];

    /**
     * @var array<string, mixed>
     */
    protected \$campaignSources = [];

    /**
     * @var array<string, mixed>
     */
    protected \$connections = [];

    /**
     * @var array<string, mixed>
     */
    protected \$deletedEvents = [];

    /**
     * @var array<string, mixed>
     */
    protected \$deletedSources = [];

    /**
     * @var array<string, mixed>
     */
    protected \$listFilters = [];

    /**
     * @var array<string, mixed>
     */
    protected \$modifiedEvents = [];

    protected \$sessionId;

    public function __construct(
        FormFactoryInterface \$formFactory,
        FormFieldHelper \$fieldHelper,
        private EventCollector \$eventCollector,
        private DateHelper \$dateHelper,
        ManagerRegistry \$managerRegistry,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        private LoggerInterface \$logger,
        private RequestStack \$requestStack,
        CorePermissions \$security,
        private EntityManager \$em,
        private PublishStateService \$publishStateService,
    ) {
        parent::__construct(\$formFactory, \$fieldHelper, \$managerRegistry, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    protected function getPermissions(): array
    {
        // set some permissions
        return (array) \$this->security->isGranted(
            [
                \x27campaign:campaigns:viewown\x27,
                \x27campaign:campaigns:viewother\x27,
                \x27campaign:campaigns:create\x27,
                \x27campaign:campaigns:editown\x27,
                \x27campaign:campaigns:editother\x27,
                \x27campaign:campaigns:cloneown\x27,
                \x27campaign:campaigns:cloneother\x27,
                \x27campaign:campaigns:deleteown\x27,
                \x27campaign:campaigns:deleteother\x27,
                \x27campaign:campaigns:publishown\x27,
                \x27campaign:campaigns:publishother\x27,
                \x27campaign:imports:create\x27,
            ],
            \x27RETURN_ARRAY\x27
        );
    }

    public function batchDeleteAction(Request \$request): JsonResponse|RedirectResponse
    {
        return \$this->batchDeleteStandard(\$request);
    }

    public function cloneAction(Request \$request, \$objectId): JsonResponse|RedirectResponse|Response
    {
        return \$this->cloneStandard(\$request, \$objectId);
    }

    /**
     * @param array<int, mixed> \$assetList
     */
    private function handleExportDownload(
        ExportHelper \$exportHelper,
        string \$jsonOutput,
        array \$assetList,
        string \$exportFileName,
    ): JsonResponse|BinaryFileResponse {
        \$filePath = \$exportHelper->writeToZipFile(\$jsonOutput, \$assetList, \x27\x27);
        if (!file_exists(\$filePath)) {
            \$this->logger->error(\x27Export file could not be created\x27, [\x27filePath\x27 => \$filePath]);
            \$this->addFlashMessage(\x27mautic.campaign.error.export.file_not_found\x27, [\x27%path%\x27 => \$filePath], FlashBag::LEVEL_ERROR);

            return new JsonResponse([
                \x27error\x27   => \$this->translator->trans(\x27mautic.campaign.error.export.file_not_found\x27, [\x27%path%\x27 => \$filePath], \x27flashes\x27),
                \x27flashes\x27 => \$this->getFlashContent(),
            ], 400);
        }

        return \$exportHelper->downloadAsZip(\$filePath, \$exportFileName);
    }

    public function exportAction(ExportHelper \$exportHelper, CampaignModel \$campaignModel, int \$objectId): JsonResponse|BinaryFileResponse|Response
    {
        if (!\$this->security->isGranted(\x27campaign:export:enable\x27, \x27MATCH_ONE\x27)) {
            \$this->logger->error(\x27Access denied for campaign export\x27, [\x27user\x27 => \$this->user->getId()]);

            return \$this->accessDenied();
        }

        \$campaign = \$campaignModel->getEntity(\$objectId);

        if (empty(\$campaign)) {
            \$this->logger->error(\x27Campaign not found for export\x27, [\x27objectId\x27 => \$objectId]);

            return \$this->notFound();
        }

        \$date           = (new \\DateTimeImmutable())->format(DateTimeHelper::FORMAT_DB);
        \$exportFileName = \$this->translator->trans(\x27mautic.campaign.campaign_export_file.name\x27, [\x27%date%\x27 => \$date]);

        \$event = new EntityExportEvent(Campaign::ENTITY_NAME, \$objectId);
        \$event = \$this->dispatcher->dispatch(\$event);
        \$data  = \$event->getEntities();

        \$jsonOutput = json_encode([\$data], JSON_PRETTY_PRINT);

        \$assetListEvent = new AssetExportListEvent([\$data]);
        \$assetListEvent = \$this->dispatcher->dispatch(\$assetListEvent);
        \$assetList      = \$assetListEvent->getList();

        return \$this->handleExportDownload(\$exportHelper, \$jsonOutput, \$assetList, \$exportFileName);
    }

    public function batchExportAction(Request \$request, ExportHelper \$exportHelper): JsonResponse|BinaryFileResponse|Response
    {
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27campaign:campaigns:viewown\x27,
                \x27campaign:campaigns:viewother\x27,
                \x27campaign:campaigns:create\x27,
                \x27campaign:campaigns:editown\x27,
                \x27campaign:campaigns:editother\x27,
                \x27campaign:campaigns:deleteown\x27,
                \x27campaign:campaigns:deleteother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27campaign:campaigns:viewown\x27] && !\$permissions[\x27campaign:campaigns:viewother\x27]) {
            return \$this->accessDenied();
        } elseif (!\$this->security->isGranted(\x27campaign:export:enable\x27, \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$session     = \$request->getSession();
        \$filter      = \$session->get(\x27mautic.campaign.filter\x27, \x27\x27);
        \$orderByDir  = \$session->get(\x27mautic.campaign.orderbydir\x27, \x27ASC\x27);

        \$ids            = \$request->get(\x27ids\x27);
        \$date           = (new \\DateTimeImmutable())->format(DateTimeHelper::FORMAT_DB);
        \$exportFileName = \$this->translator->trans(\x27mautic.campaign.campaign_export_file.name\x27, [\x27%date%\x27 => \$date]);
        \$objectIds      = json_decode(\$ids, true);

        if (empty(\$ids)) {
            \$repo = \$this->em->getRepository(Campaign::class);
            \$repo->setTranslator(\$this->translator);

            \$args = [
                \x27filter\x27           => \$filter,
                \x27orderBy\x27          => \x27c.id\x27,
                \x27orderByDir\x27       => \$orderByDir,
                \x27ignore_paginator\x27 => true, // to get full result, not paginated
            ];

            // Query campaigns
            \$campaigns = \$repo->getEntities(\$args);

            // Get campaign IDs
            \$objectIds = array_map(fn (\$c) => \$c->getId(), \$campaigns);
        }
        \$allData = [];

        if (empty(\$objectIds)) {
            \$this->addFlashMessage(\x27mautic.campaign.error.export.no_campaigns_selected\x27, [], FlashBag::LEVEL_WARNING);

            return new JsonResponse([
                \x27error\x27   => \$this->translator->trans(\x27mautic.campaign.error.export.no_campaigns_selected\x27, [], \x27flashes\x27),
                \x27flashes\x27 => \$this->getFlashContent(),
            ], 400);
        }

        foreach (\$objectIds as \$objectId) {
            \$event = new EntityExportEvent(Campaign::ENTITY_NAME, (int) \$objectId);
            \$event = \$this->dispatcher->dispatch(\$event);
            \$data  = \$event->getEntities();

            if (!empty(\$data)) {
                \$allData[] = \$data;
            }
        }

        \$assetListEvent = new AssetExportListEvent(\$allData);
        \$assetListEvent = \$this->dispatcher->dispatch(\$assetListEvent);
        \$assetList      = \$assetListEvent->getList();

        \$jsonOutput = json_encode(\$allData, JSON_PRETTY_PRINT);

        return \$this->handleExportDownload(\$exportHelper, \$jsonOutput, \$assetList, \$exportFileName);
    }

    /**
     * @param string|int \$objectId
     * @param int        \$page
     * @param int|null   \$count
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function contactsAction(
        Request \$request,
        PageHelperFactoryInterface \$pageHelperFactory,
        \$objectId,
        \$page = 1,
        \$count = null,
        ?\\DateTimeInterface \$dateFrom = null,
        ?\\DateTimeInterface \$dateTo = null,
    ) {
        \$session = \$request->getSession();
        \$session->set(\x27mautic.campaign.contact.page\x27, \$page);

        \$permissions = [
            \x27campaign:campaigns:view\x27,
            \x27lead:leads:viewown\x27,
            \x27lead:leads:viewother\x27,
        ];

        return \$this->generateContactsGrid(
            \$request,
            \$pageHelperFactory,
            \$objectId,
            \$page,
            \$permissions,
            \x27campaign\x27,
            \x27campaign_leads\x27,
            null,
            \x27campaign_id\x27,
            [\x27manually_removed\x27 => 0],
            null,
            null,
            [],
            null,
            \x27entity.lead_id\x27,
            \x27DESC\x27,
            \$count,
            \$dateFrom,
            \$dateTo
        );
    }

    public function EventStatsAction(int \$objectId, string \$dateFromValue, string \$dateToValue): JsonResponse
    {
        \$response        = [];
        // CRITICAL: Always include deleted events in individual tabs by setting ignoreDeleted=false
        // This ensures deleted events appear in the action/decision/condition tabs
        \$events          = \$this->getCampaignModel()->getEventRepository()->getCampaignEvents(\$objectId, false);

        \$dateFrom        = null;
        \$dateTo          = null;
        if (\$this->coreParametersHelper->get(\x27campaign_by_range\x27)) {
            \$dateFrom = new \\DateTimeImmutable(\$dateFromValue);
            \$dateTo   = new \\DateTimeImmutable(\$dateToValue);
            \$dateTo   = \$dateTo->modify(\x27+1 day\x27);
        }

        \$hasCampaignLeads = \$this->getCampaignModel()->getRepository()->hasCampaignLeads(\$objectId);
        \$logCounts        = \$this->processCampaignLogCounts(\$objectId, \$dateFrom, \$dateTo);

        \$campaignLogCounts          = \$logCounts[\x27campaignLogCounts\x27] ?? [];
        \$campaignLogCountsProcessed = \$logCounts[\x27campaignLogCountsProcessed\x27] ?? [];

        \$this->processCampaignEvents(\$events, \$hasCampaignLeads, \$campaignLogCounts, \$campaignLogCountsProcessed);
        \$this->addSchedulingLabels(\$events);
        \$sortedEvents           = \$this->processCampaignEventsFromParentCondition(\$events);

        \$sourcesList     = \$this->getCampaignModel()->getSourceLists(null, false, true);
        \$campaign        = \$this->getCampaignModel()->getEntity(\$objectId);
        \$this->prepareCampaignSourcesForEdit(\$objectId, \$sourcesList, true);
        // Filter out deleted events for the preview (but keep them for action/decision/condition tabs)
        \$previewEvents = array_filter(\$events, fn (\$event) => empty(\$event[\x27deleted\x27]));

        \$response[\x27preview\x27]    = trim(
            \$this->renderView(
                \x27@MauticCampaign/Campaign/_preview.html.twig\x27,
                [
                    \x27campaignId\x27      => \$objectId,
                    \x27campaign\x27        => \$campaign,
                    \x27campaignEvents\x27  => \$previewEvents,
                    \x27campaignSources\x27 => \$this->campaignSources,
                    \x27eventSettings\x27   => \$this->eventCollector->getEventsArray(),
                    \x27canvasSettings\x27  => \$campaign->getCanvasSettings(),
                ]
            )
        );
        \$response[\x27decisions\x27]  = trim(\$this->renderView(\x27@MauticCampaign/Campaign/_events.html.twig\x27, [\x27events\x27 => \$sortedEvents[\x27decision\x27]]));
        \$response[\x27actions\x27]    = trim(\$this->renderView(\x27@MauticCampaign/Campaign/_events.html.twig\x27, [\x27events\x27 => \$sortedEvents[\x27action\x27]]));
        \$response[\x27conditions\x27] = trim(\$this->renderView(\x27@MauticCampaign/Campaign/_events.html.twig\x27, [\x27events\x27 => \$sortedEvents[\x27condition\x27]]));

        return new JsonResponse(array_filter(\$response));
    }

    public function GraphAction(Request \$request, int \$objectId, string \$dateFrom, string \$dateTo): Response
    {
        \$dateRangeValues = [\x27date_from\x27 => \$dateFrom, \x27date_to\x27 => \$dateTo];
        \$action          = \$this->generateUrl(\x27mautic_campaign_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm   = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);
        \$stats           = \$this->getCampaignModel()->getCampaignMetricsLineChartData(
            null,
            new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
            new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
            null,
            [\x27campaign_id\x27 => \$objectId]
        );

        return \$this->ajaxAction(
            \$request,
            [
                \x27contentTemplate\x27 => \x27@MauticCampaign/Campaign/graph.html.twig\x27,
                \x27viewParameters\x27  => [
                    \x27campiagnId\x27    => \$objectId,
                    \x27stats\x27         => \$stats,
                    \x27dateRangeForm\x27 => \$dateRangeForm->createView(),
                ],
            ]
        );
    }

    public function deleteAction(Request \$request, \$objectId): JsonResponse|RedirectResponse
    {
        return \$this->deleteStandard(\$request, \$objectId);
    }

    /**
     * @param bool \$ignorePost
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false): JsonResponse|RedirectResponse|Response
    {
        return \$this->editStandard(\$request, \$objectId, \$ignorePost);
    }

    /**
     * @param int \$page
     */
    public function indexAction(Request \$request, \$page = null): Response
    {
        return \$this->indexStandard(\$request, \$page);
    }

    protected function getDefaultOrderColumn()
    {
        return \x27dateModified\x27;
    }

    protected function getDefaultOrderDirection()
    {
        return \x27DESC\x27;
    }

    /**
     * Generates new form and processes post data.
     *
     * @return RedirectResponse|Response
     */
    public function newAction(Request \$request)
    {
        /** @var CampaignModel \$model */
        \$model    = \$this->getModel(\x27campaign\x27);
        \$campaign = \$model->getEntity();

        if (!\$this->security->isGranted(\x27campaign:campaigns:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.campaign.page\x27, 1);

        \$options = \$this->getEntityFormOptions();
        \$action  = \$this->generateUrl(\x27mautic_campaign_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$form    = \$model->createForm(\$campaign, \$this->formFactory, \$action, \$options);

        // /Check for a submitted form and process it
        \$isPost = \x27POST\x27 === \$request->getMethod();
        \$this->beforeFormProcessed(\$campaign, \$form, \x27new\x27, \$isPost);

        if (\$isPost) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    if (\$valid = \$this->beforeEntitySave(\$campaign, \$form, \x27new\x27)) {
                        \$campaign->setDateModified(new \\DateTime());
                        \$model->saveEntity(\$campaign);
                        \$this->afterEntitySave(\$campaign, \$form, \x27new\x27, \$valid);

                        if (method_exists(\$this, \x27viewAction\x27)) {
                            \$viewParameters = [\x27objectId\x27 => \$campaign->getId(), \x27objectAction\x27 => \x27view\x27];
                            \$returnUrl      = \$this->generateUrl(\x27mautic_campaign_action\x27, \$viewParameters);
                            \$template       = \x27Mautic\\CampaignBundle\\Controller\\CampaignController::viewAction\x27;
                        } else {
                            \$viewParameters = [\x27page\x27 => \$page];
                            \$returnUrl      = \$this->generateUrl(\x27mautic_campaign_index\x27, \$viewParameters);
                            \$template       = \x27Mautic\\CampaignBundle\\Controller\\CampaignController::indexAction\x27;
                        }
                    }
                }

                \$this->afterFormProcessed(\$valid, \$campaign, \$form, \x27new\x27);
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\$this->getIndexRoute(), \$viewParameters);
                \$template       = \x27Mautic\\CampaignBundle\\Controller\\CampaignController::indexAction\x27;
            }

            \$passthrough = [
                \x27mauticContent\x27 => \x27cammpaign\x27,
            ];

            if (\$isInPopup = isset(\$form[\x27updateSelect\x27])) {
                \$template    = false;
                \$passthrough = array_merge(
                    \$passthrough,
                    \$this->getUpdateSelectParams(\$form[\x27updateSelect\x27]->getData(), \$campaign)
                );
            }

            if (\$cancelled || (\$valid && !\$this->isFormApplied(\$form))) {
                if (\$isInPopup) {
                    \$passthrough[\x27closeModal\x27] = true;
                }

                return \$this->postActionRedirect(
                    \$this->getPostActionRedirectArguments(
                        [
                            \x27returnUrl\x27       => \$returnUrl,
                            \x27viewParameters\x27  => \$viewParameters,
                            \x27contentTemplate\x27 => \$template,
                            \x27passthroughVars\x27 => \$passthrough,
                            \x27entity\x27          => \$campaign,
                        ],
                        \x27new\x27
                    )
                );
            } elseif (\$valid && \$this->isFormApplied(\$form)) {
                return \$this->editAction(\$request, \$campaign->getId(), true);
            }
        }

        \$delegateArgs = [
            \x27viewParameters\x27 => [
                \x27permissionBase\x27  => \$model->getPermissionBase(),
                \x27mauticContent\x27   => \x27campaign\x27,
                \x27actionRoute\x27     => \x27mautic_campaign_action\x27,
                \x27indexRoute\x27      => \x27mautic_campaign_index\x27,
                \x27tablePrefix\x27     => \x27c\x27,
                \x27modelName\x27       => \x27campaign\x27,
                \x27translationBase\x27 => \$this->getTranslationBase(),
                \x27tmpl\x27            => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27entity\x27          => \$campaign,
                \x27form\x27            => \$this->getFormView(\$form, \x27new\x27),
            ],
            \x27contentTemplate\x27 => \x27@MauticCampaign/Campaign/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27mauticContent\x27 => \x27campaign\x27,
                \x27route\x27         => \$this->generateUrl(
                    \x27mautic_campaign_action\x27,
                    [
                        \x27objectAction\x27 => (!empty(\$valid) ? \x27edit\x27 : \x27new\x27), // valid means a new form was applied
                        \x27objectId\x27     => (\$campaign) ? \$campaign->getId() : 0,
                    ]
                ),
                \x27validationError\x27 => \$this->getFormErrorForBuilder(\$form),
            ],
            \x27entity\x27 => \$campaign,
            \x27form\x27   => \$form,
        ];

        return \$this->delegateView(
            \$this->getViewArguments(\$delegateArgs, \x27new\x27)
        );
    }

    public function viewAction(Request \$request, \$objectId): JsonResponse|Response
    {
        // For the preview/visual view, get only non deleted events.
        // but the action/decision/condition tabs can show deleted events with the proper labeling
        \$result = \$this->viewStandard(\$request, \$objectId, \$this->getModelName(), null, null, \x27campaign\x27);

        // If the response contains events and is a form view, make sure deleted events are marked
        if (\$result instanceof Response && \$this->campaignEvents) {
            // Pre-filter the campaign events for the preview tab (in case something was missed)
            \$this->campaignEvents = array_filter(\$this->campaignEvents, fn (\$event) => empty(\$event[\x27deleted\x27]));

            \$this->campaignElements[\x27campaignEvents\x27] = \$this->campaignEvents;
        }

        return \$result;
    }

    /**
     * @param Campaign \$campaign
     * @param Campaign \$oldCampaign
     */
    protected function afterEntityClone(\$campaign, \$oldCampaign)
    {
        \$tempId   = \x27mautic_\x27.sha1(uniqid(mt_rand(), true));
        \$objectId = \$oldCampaign->getId();

        // Get the events that need to be duplicated as well
        \$events = \$oldCampaign->getEvents()->toArray();

        \$campaign->setIsPublished(false);

        // Clone the campaign\x27s events
        /** @var Event \$event */
        foreach (\$events as \$event) {
            \$tempEventId = \x27new\x27.\$event->getId();

            \$clone = clone \$event;
            \$clone->nullId();
            \$clone->setCampaign(\$campaign);
            \$clone->setTempId(\$tempEventId);

            // Just wipe out the parent as it\x27ll be generated when the cloned entity is saved
            \$clone->setParent(null);

            if (CampaignActionJumpToEventSubscriber::EVENT_NAME === \$clone->getType()) {
                // Update properties to point to the new temp ID
                \$properties                = \$clone->getProperties();
                \$properties[\x27jumpToEvent\x27] = \x27new\x27.\$properties[\x27jumpToEvent\x27];

                \$clone->setProperties(\$properties);
            }

            \$campaign->addEvent(\$tempEventId, \$clone);
        }

        // Update canvas settings with new event ids
        \$canvasSettings = \$campaign->getCanvasSettings();
        if (isset(\$canvasSettings[\x27nodes\x27])) {
            foreach (\$canvasSettings[\x27nodes\x27] as &\$node) {
                // Only events and not lead sources
                if (is_numeric(\$node[\x27id\x27])) {
                    \$node[\x27id\x27] = \x27new\x27.\$node[\x27id\x27];
                }
            }
        }

        if (isset(\$canvasSettings[\x27connections\x27])) {
            foreach (\$canvasSettings[\x27connections\x27] as &\$c) {
                // Only events and not lead sources
                if (is_numeric(\$c[\x27sourceId\x27])) {
                    \$c[\x27sourceId\x27] = \x27new\x27.\$c[\x27sourceId\x27];
                }

                // Only events and not lead sources
                if (is_numeric(\$c[\x27targetId\x27])) {
                    \$c[\x27targetId\x27] = \x27new\x27.\$c[\x27targetId\x27];
                }
            }
        }

        // Simulate edit
        \$campaign->setCanvasSettings(\$canvasSettings);
        \$tempId = \$this->getCampaignSessionId(\$campaign, \x27clone\x27, \$tempId);

        \$campaignSources = \$this->getCampaignModel()->getLeadSources(\$objectId);
        \$this->prepareCampaignSourcesForEdit(\$tempId, \$campaignSources);
    }

    /**
     * @param object    \$entity
     * @param string    \$action
     * @param bool|null \$persistConnections
     */
    protected function afterEntitySave(\$entity, FormInterface \$form, \$action, \$persistConnections = null)
    {
        if (\$persistConnections) {
            // Update canvas settings with new event IDs then save
            \$this->connections = \$this->getCampaignModel()->setCanvasSettings(\$entity, \$this->connections);
        } else {
            // Just update and add to entity
            \$this->connections = \$this->getCampaignModel()->setCanvasSettings(\$entity, \$this->connections, false, \$this->modifiedEvents);
        }
    }

    /**
     * @param bool \$isClone
     */
    protected function afterFormProcessed(\$isValid, \$entity, FormInterface \$form, \$action, \$isClone = false)
    {
        if (!\$isValid) {
            // Add the canvas settings to the entity to be able to rebuild it
            \$this->afterEntitySave(\$entity, \$form, \$action, false);
        } else {
            \$this->sessionId = \$entity->getId();
        }
    }

    /**
     * This method is called before and after form is submitted.
     *
     * @param bool \$isClone
     */
    protected function beforeFormProcessed(\$entity, FormInterface \$form, \$action, \$isPost, \$objectId = null, \$isClone = false)
    {
        \$sessionId = \$this->getCampaignSessionId(\$entity, \$action, \$objectId);

        if (\$isPost) {
            // fetch data from form - use all() to get array data
            \$requestData = \$this->requestStack->getCurrentRequest()->request->all();
            \$campaign    = \$requestData[\x27campaign\x27] ?? [];

            \$campaignElements = \$campaign[\x27campaignElements\x27] ?? [];

            // First load existing events to ensure we have complete data
            if (!\$isClone && \$entity->getId()) {
                \$this->prepareCampaignEventsForEdit(\$entity, \$sessionId, \$isClone);
            }

            // set global elements (this may override some events with form data)
            \$this->setCampaignElements(\$campaignElements, \$isClone);

            \$this->getCampaignModel()->setCanvasSettings(\$entity, \$this->connections, false, \$this->modifiedEvents);
            \$this->prepareCampaignSourcesForEdit(\$sessionId, \$this->campaignSources, true);
        } else {
            if (!\$isClone) {
                // clear out existing fields in case the form was refreshed, browser closed, etc
                \$this->modifiedEvents = \$this->campaignSources = [];

                if (\$entity->getId()) {
                    \$campaignSources = \$this->getCampaignModel()->getLeadSources(\$entity->getId());
                    \$this->prepareCampaignSourcesForEdit(\$sessionId, \$campaignSources);
                } else {
                    \$this->campaignElements[\x27modifiedSources\x27]  = [];
                    \$this->campaignElements[\x27campaignSources\x27]  = [];
                }
            }

            \$this->deletedEvents = [];
            \$this->prepareCampaignEventsForEdit(\$entity, \$sessionId, \$isClone);

            \$form->get(\x27sessionId\x27)->setData(\$sessionId);
            \$this->campaignElements[\x27canvasSettings\x27] = \$entity->getCanvasSettings();
            \$form->get(\x27campaignElements\x27)->setData(json_encode(\$this->campaignElements));
        }
    }

    /**
     * Method to take JSON string or array of campaignElements and set all global variables.
     *
     * @param string|array<string, mixed> \$campaignElements
     */
    private function setCampaignElements(string|array \$campaignElements, bool \$isClone = false): void
    {
        // sets the global campaignElements
        if (is_string(\$campaignElements)) {
            \$this->campaignElements = json_decode(\$campaignElements, true);
        } else {
            \$this->campaignElements = \$campaignElements;
        }

        // set added/updated events - comes from global campaignElements which was set above
        \$this->setCampaignEvents();
        // set added/updated sources - comes from global campaignElements which was set above
        \$this->setCampaignSources(\$isClone);

        \$this->connections = \$this->campaignElements[\x27canvasSettings\x27] ?? [];
    }

    /**
     * @param Campaign \$entity
     * @param bool     \$isClone
     */
    protected function beforeEntitySave(\$entity, FormInterface \$form, \$action, \$objectId = null, \$isClone = false): bool
    {
        if (empty(\$this->campaignEvents)) {
            // set the error
            \$form->addError(
                new FormError(
                    \$this->translator->trans(\x27mautic.campaign.form.events.notempty\x27, [], \x27validators\x27)
                )
            );

            return false;
        }

        if (empty(\$this->campaignSources[\x27lists\x27]) && empty(\$this->campaignSources[\x27forms\x27])) {
            // set the error
            \$form->addError(
                new FormError(
                    \$this->translator->trans(\x27mautic.campaign.form.sources.notempty\x27, [], \x27validators\x27)
                )
            );

            return false;
        }

        if (\$isClone) {
            \$this->setCampaignSources(\$isClone);
            \$this->getCampaignModel()->setLeadSources(\$entity, \$this->campaignElements[\x27campaignSources\x27], []);
            // If this is a clone, we need to save the entity first to properly build the events, sources and canvas settings
            \$this->getCampaignModel()->getRepository()->saveEntity(\$entity);
            // Set as new so that timestamps are still hydrated
            \$entity->setNew();
            \$this->sessionId = \$entity->getId();
        }

        // Set lead sources
        \$this->getCampaignModel()->setLeadSources(\$entity, \$this->addedSources, \$this->deletedSources);

        // Build and set Event entities
        \$this->getCampaignModel()->setEvents(\$entity, \$this->campaignEvents, \$this->connections, \$this->deletedEvents);

        if (\x27edit\x27 === \$action && null !== \$this->connections) {
            if (!empty(\$this->deletedEvents)) {
                /** @var EventModel \$eventModel */
                \$eventModel = \$this->getModel(\x27campaign.event\x27);
                \$eventModel->deleteEvents(\$entity->getEvents()->toArray(), \$this->deletedEvents);
            }
        }

        return true;
    }

    /**
     * @return CampaignModel
     */
    protected function getCampaignModel()
    {
        /** @var CampaignModel \$model */
        \$model = \$this->getModel(\$this->getModelName());

        return \$model;
    }

    /**
     * @return int|string|null
     */
    protected function getCampaignSessionId(Campaign \$campaign, \$action, \$objectId = null)
    {
        if (isset(\$this->sessionId)) {
            return \$this->sessionId;
        }

        if (\$objectId) {
            \$sessionId = \$objectId;
        } elseif (\x27new\x27 === \$action && empty(\$sessionId)) {
            \$sessionId = \x27mautic_\x27.sha1(uniqid(mt_rand(), true));
            if (\$this->requestStack->getCurrentRequest()->request->has(\x27campaign\x27)) {
                \$campaign  = \$this->requestStack->getCurrentRequest()->request->all()[\x27campaign\x27] ?? [];
                \$sessionId = \$campaign[\x27sessionId\x27] ?? \$sessionId;
            }
        } elseif (\x27edit\x27 === \$action) {
            \$sessionId = \$campaign->getId();
        }

        \$this->sessionId = \$sessionId;

        return \$sessionId;
    }

    protected function getTemplateBase(): string
    {
        return \x27@MauticCampaign/Campaign\x27;
    }

    protected function getIndexItems(\$start, \$limit, \$filter, \$orderBy, \$orderByDir, array \$args = [])
    {
        \$session        = \$this->getCurrentRequest()->getSession();
        \$currentFilters = \$session->get(\x27mautic.campaign.list_filters\x27, []);
        \$updatedFilters = \$this->requestStack->getCurrentRequest()->get(\x27filters\x27, false);

        \$sourceLists = \$this->getCampaignModel()->getSourceLists();
        \$listFilters = [
            \x27filters\x27 => [
                \x27placeholder\x27 => \$this->translator->trans(\x27mautic.campaign.filter.placeholder\x27),
                \x27multiple\x27    => true,
                \x27groups\x27      => [
                    \x27mautic.campaign.leadsource.form\x27 => [
                        \x27options\x27 => \$sourceLists[\x27forms\x27],
                        \x27prefix\x27  => \x27form\x27,
                    ],
                    \x27mautic.campaign.leadsource.list\x27 => [
                        \x27options\x27 => \$sourceLists[\x27lists\x27],
                        \x27prefix\x27  => \x27list\x27,
                    ],
                ],
            ],
        ];

        if (\$updatedFilters) {
            // Filters have been updated

            // Parse the selected values
            \$newFilters     = [];
            \$updatedFilters = json_decode(\$updatedFilters, true);

            if (\$updatedFilters) {
                foreach (\$updatedFilters as \$updatedFilter) {
                    [\$clmn, \$fltr] = explode(\x27:\x27, \$updatedFilter);

                    \$newFilters[\$clmn][] = \$fltr;
                }

                \$currentFilters = \$newFilters;
            } else {
                \$currentFilters = [];
            }
        }
        \$session->set(\x27mautic.campaign.list_filters\x27, \$currentFilters);

        \$joinLists = \$joinForms = false;
        if (!empty(\$currentFilters)) {
            \$listIds = [];
            foreach (\$currentFilters as \$type => \$typeFilters) {
                \$listFilters[\x27filters\x27][\x27groups\x27][\x27mautic.campaign.leadsource.\x27.\$type][\x27values\x27] = \$typeFilters;

                foreach (\$typeFilters as \$fltr) {
                    if (\x27list\x27 == \$type) {
                        \$listIds[] = (int) \$fltr;
                    } else {
                        \$formIds[] = (int) \$fltr;
                    }
                }
            }

            if (!empty(\$listIds)) {
                \$joinLists         = true;
                \$filter[\x27force\x27][] = [\x27column\x27 => \x27l.id\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => \$listIds];
            }

            if (!empty(\$formIds)) {
                \$joinForms         = true;
                \$filter[\x27force\x27][] = [\x27column\x27 => \x27f.id\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => \$formIds];
            }
        }

        // Store for customizeViewArguments
        \$this->listFilters = \$listFilters;

        return parent::getIndexItems(
            \$start,
            \$limit,
            \$filter,
            \$orderBy,
            \$orderByDir,
            [
                \x27joinLists\x27 => \$joinLists,
                \x27joinForms\x27 => \$joinForms,
            ]
        );
    }

    protected function getModelName(): string
    {
        return \x27campaign\x27;
    }

    /**
     * Set events from form data.
     */
    private function setCampaignEvents(): void
    {
        \$this->modifiedEvents = (array) (\$this->campaignElements[\x27modifiedEvents\x27] ?? []);
        \$this->deletedEvents  = (array) (\$this->campaignElements[\x27deletedEvents\x27] ?? []);

        // Extract IDs from deleted events and use as keys for filtering
        \$deletedEventIds = array_column(\$this->deletedEvents, \x27id\x27);
        \$deletedEventIds = \$deletedEventIds ? array_fill_keys(\$deletedEventIds, true) : [];

        \$this->campaignEvents = array_diff_key(\$this->modifiedEvents, \$deletedEventIds);
    }

    /**
     * Set sources from form data.
     */
    private function setCampaignSources(bool \$isClone = false): void
    {
        \$campaignSources = \$this->normalizeCampaignSources((array) (\$this->campaignElements[\x27campaignSources\x27] ?? []));
        \$modifiedSources = \$this->normalizeCampaignSources((array) (\$this->campaignElements[\x27modifiedSources\x27] ?? []));

        if (\$campaignSources === \$modifiedSources) {
            if (\$isClone) {
                // Clone hasn\x27t saved the sources yet so return the current list as added
                \$this->addedSources = \$this->campaignSources = \$campaignSources;
            } else {
                \$this->campaignSources = \$campaignSources;
            }
        } else {
            // Deleted sources
            foreach (\$campaignSources as \$type => \$sources) {
                if (isset(\$modifiedSources[\$type])) {
                    \$this->deletedSources[\$type] = array_diff_key(\$sources, \$modifiedSources[\$type]);
                } else {
                    \$this->deletedSources[\$type] = \$sources;
                }
            }

            // Added sources
            foreach (\$modifiedSources as \$type => \$sources) {
                if (isset(\$campaignSources[\$type])) {
                    \$this->addedSources[\$type] = array_diff_key(\$sources, \$campaignSources[\$type]);
                } else {
                    \$this->addedSources[\$type] = \$sources;
                }
            }
            \$this->campaignSources = \$modifiedSources;
        }
    }

    /**
     * @param array<string, array<int|string, mixed>> \$sources
     *
     * @return array<string, array<int, mixed>>
     */
    private function normalizeCampaignSources(array \$sources): array
    {
        \$normalizedSources = [];

        foreach (\$sources as \$type => \$typeSources) {
            if (!is_array(\$typeSources)) {
                continue;
            }

            foreach (\$typeSources as \$sourceId => \$label) {
                if (!ctype_digit((string) \$sourceId)) {
                    continue;
                }

                \$normalizedSources[\$type][(int) \$sourceId] = \$label;
            }
        }

        return \$normalizedSources;
    }

    /**
     * @param string \$action
     *
     * @throws CacheException
     */
    protected function getViewArguments(array \$args, \$action): array
    {
        switch (\$action) {
            case \x27index\x27:
                \$args[\x27viewParameters\x27][\x27filters\x27]     = \$this->listFilters;
                \$args[\x27viewParameters\x27][\x27permissions\x27] = array_merge(\$args[\x27viewParameters\x27][\x27permissions\x27],
                    \$this->security->isGranted(\x27campaign:imports:create\x27, \x27RETURN_ARRAY\x27,
                        null,
                        true));
                \$args[\x27viewParameters\x27][\x27enableExportPermission\x27] = \$this->security->isAdmin() || \$this->security->isGranted(\x27campaign:export:enable\x27, \x27MATCH_ONE\x27);
                break;
            case \x27view\x27:
                /** @var Campaign \$entity */
                \$entity   = \$args[\x27entity\x27];
                \$objectId = \$args[\x27objectId\x27];
                // Init the date range filter form
                \$dateRangeValues     = \$this->requestStack->getCurrentRequest()->get(\x27daterange\x27, []);
                \$action              = \$this->generateUrl(\x27mautic_campaign_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
                \$dateRangeForm       = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);
                \$isEmailStatsEnabled = (bool) \$this->coreParametersHelper->get(\x27campaign_email_stats_enabled\x27, true);
                \$showEmailStats      = \$isEmailStatsEnabled && \$entity->isEmailCampaign();

                \$args[\x27viewParameters\x27] = array_merge(
                    \$args[\x27viewParameters\x27],
                    [
                        \x27campaign\x27         => \$entity,
                        \x27sources\x27          => \$this->getCampaignModel()->getLeadSources(\$entity),
                        \x27showEmailStats\x27   => \$showEmailStats,
                        \x27dateRangeForm\x27    => \$dateRangeForm->createView(),
                        \x27campaignElements\x27 => \$this->campaignElements,
                        \x27lastPublishDate\x27  => \$this->publishStateService->getLastPublishDate(\$entity),
                    ]
                );
                break;
            case \x27new\x27:
            case \x27edit\x27:
                \$session                = \$this->getCurrentRequest()->getSession();
                \$args[\x27viewParameters\x27] = array_merge(
                    \$args[\x27viewParameters\x27],
                    [
                        \x27eventSettings\x27    => \$this->eventCollector->getEventsArray(),
                        \x27campaignEvents\x27   => \$this->campaignEvents,
                        \x27campaignSources\x27  => \$this->campaignSources,
                        \x27deletedEvents\x27    => \$this->deletedEvents,
                        \x27hasEventClone\x27    => \$session->has(\x27mautic.campaign.events.clone.storage\x27),
                        \x27campaignElements\x27 => \$this->campaignElements,
                    ]
                );
                break;
        }

        return \$args;
    }

    /**
     * @param bool \$isClone
     *
     * @return array
     */
    protected function prepareCampaignEventsForEdit(\$entity, \$objectId, \$isClone = false)
    {
        // load existing events into session
        \$campaignEvents = [];

        \$existingEvents = \$entity->getEvents()->toArray();
        foreach (\$existingEvents as \$e) {
            // remove deleted events from existing events
            if (!empty(\$e->getDeleted())) {
                continue;
            }
            \$event = \$e->convertToArray();
            if (\$isClone) {
                \$id          = \$e->getTempId();
                \$event[\x27id\x27] = \$id;
            } else {
                \$id = \$e->getId();
            }

            unset(\$event[\x27campaign\x27]);
            unset(\$event[\x27children\x27]);
            unset(\$event[\x27parent\x27]);
            unset(\$event[\x27log\x27]);

            \$label = \$this->getSchedulingLabel(\$event);
            if (null !== \$label) {
                \$event[\x27label\x27] = \$label;
            }

            \$event[\x27isRedirectTarget\x27] = \$e->isRedirectTarget();

            \$campaignEvents[\$id] = \$event;
        }

        \$this->modifiedEvents                     = \$this->campaignEvents                     = \$campaignEvents;
        \$this->campaignElements[\x27modifiedEvents\x27] = \$campaignEvents;
        \$this->campaignElements[\x27campaignEvents\x27] = \$campaignEvents;
    }

    protected function prepareCampaignSourcesForEdit(\$objectId, \$campaignSources, \$isPost = false)
    {
        \$this->campaignSources = [];
        if (is_array(\$campaignSources)) {
            foreach (\$campaignSources as \$type => \$sources) {
                if (!empty(\$sources)) {
                    \$campaignModel = \$this->getModel(\x27campaign\x27);
                    \\assert(\$campaignModel instanceof CampaignModel);

                    \$sourceList                   = \$campaignModel->getSourceLists(\$type, false, true);
                    \$this->campaignSources[\$type] = [
                        \x27sourceType\x27 => \$type,
                        \x27campaignId\x27 => \$objectId,
                        \x27names\x27      => implode(\x27, \x27, array_intersect_key(\$sourceList, \$sources)),
                    ];
                }
            }
        }

        if (!\$isPost) {
            \$this->campaignElements[\x27campaignSources\x27]  = \$campaignSources;
            \$this->campaignElements[\x27modifiedSources\x27]  = \$campaignSources;
        }
    }

    /**
     * @return array<string, array<int|string, array<int|string, int|string>>>
     *
     * @throws CacheException
     */
    private function processCampaignLogCounts(int \$id, ?\\DateTimeImmutable \$dateFrom, ?\\DateTimeImmutable \$dateTo): array
    {
        if (\$this->coreParametersHelper->get(\x27campaign_use_summary\x27)) {
            /** @var SummaryRepository \$summaryRepo */
            \$summaryRepo                = \$this->doctrine->getManager()->getRepository(Summary::class);
            \$campaignLogCounts          = \$summaryRepo->getCampaignLogCounts(\$id, \$dateFrom, \$dateTo);
            \$campaignLogCountsProcessed = \$this->getCampaignLogCountsProcessed(\$campaignLogCounts);
        } else {
            /** @var LeadEventLogRepository \$eventLogRepo */
            \$eventLogRepo               = \$this->doctrine->getManager()->getRepository(LeadEventLog::class);
            \$campaignLogCounts          = \$eventLogRepo->getCampaignLogCounts(\$id, false, false, false, \$dateFrom, \$dateTo);
            \$campaignLogCountsProcessed = \$eventLogRepo->getCampaignLogCounts(\$id, true, false, false, \$dateFrom, \$dateTo);
        }

        return [
            \x27campaignLogCounts\x27          => \$campaignLogCounts,
            \x27campaignLogCountsProcessed\x27 => \$campaignLogCountsProcessed,
        ];
    }

    /**
     * @param array<int, array<int|string, int|string>>        \$events
     * @param array<int|string, array<int|string, int|string>> \$campaignLogCounts
     * @param array<int|string, array<int|string, int|string>> \$campaignLogCountsProcessed
     */
    private function processCampaignEvents(
        array &\$events,
        bool \$hasCampaignLeads,
        array \$campaignLogCounts,
        array \$campaignLogCountsProcessed,
    ): void {
        foreach (\$events as &\$event) {
            \$event[\x27logCountForPending\x27] =
            \$event[\x27logCountProcessed\x27]  =
            \$event[\x27percent\x27]            =
            \$event[\x27yesPercent\x27]         =
            \$event[\x27noPercent\x27]          = 0;

            if (isset(\$campaignLogCounts[\$event[\x27id\x27]])) {
                \$loggedCount                 = array_sum(\$campaignLogCounts[\$event[\x27id\x27]]);
                \$logCountsProcessed          = isset(\$campaignLogCountsProcessed[\$event[\x27id\x27]]) ? array_sum(\$campaignLogCountsProcessed[\$event[\x27id\x27]]) : 0;
                \$pending                     = \$loggedCount - \$logCountsProcessed;
                \$event[\x27logCountForPending\x27] = \$pending;
                \$event[\x27logCountProcessed\x27]  = \$logCountsProcessed;
                [\$totalNo, \$totalYes]        = \$campaignLogCounts[\$event[\x27id\x27]];
                \$total                       = \$totalYes + \$totalNo;

                if (\$hasCampaignLeads) {
                    \$event[\x27percent\x27]    = min(100, max(0, round((\$loggedCount / \$total) * 100, 1)));
                    \$event[\x27yesPercent\x27] = min(100, max(0, round((\$totalYes / \$total) * 100, 1)));
                    \$event[\x27noPercent\x27]  = min(100, max(0, round((\$totalNo / \$total) * 100, 1)));
                }
            }
        }
    }

    /**
     * @param array<int, array<int|string, int|string>> \$events
     *
     * @return array<string, array<int, array<int|string, int|string>>>
     */
    private function processCampaignEventsFromParentCondition(array &\$events): array
    {
        \$sortedEvents = [
            \x27decision\x27  => [],
            \x27action\x27    => [],
            \x27condition\x27 => [],
        ];

        // rewrite stats data from parent condition if exist
        foreach (\$events as &\$event) {
            if (!empty(\$event[\x27decisionPath\x27])
                && !empty(\$event[\x27parent_id\x27])
                && isset(\$events[\$event[\x27parent_id\x27]])
                && \x27condition\x27 !== \$event[\x27eventType\x27]) {
                \$parentEvent                 = \$events[\$event[\x27parent_id\x27]];
                \$event[\x27percent\x27]            = \$parentEvent[\x27percent\x27];
                \$event[\x27yesPercent\x27]         = \$parentEvent[\x27yesPercent\x27];
                \$event[\x27noPercent\x27]          = \$parentEvent[\x27noPercent\x27];
                if (\x27yes\x27 === \$event[\x27decisionPath\x27]) {
                    \$event[\x27noPercent\x27] = 0;
                } else {
                    \$event[\x27yesPercent\x27] = 0;
                }
            }
            \$sortedEvents[\$event[\x27eventType\x27]][] = \$event;
        }

        return \$sortedEvents;
    }

    /**
     * @param array<int, array<string, mixed>> \$events
     */
    private function addSchedulingLabels(array &\$events): void
    {
        foreach (\$events as &\$event) {
            \$label = \$this->getSchedulingLabel(\$event);
            if (null !== \$label) {
                \$event[\x27label\x27] = \$label;
            }
        }
    }

    /**
     * @param array<string, mixed> \$event
     */
    private function getSchedulingLabel(array \$event): ?string
    {
        switch (\$event[\x27triggerMode\x27] ?? null) {
            case \x27interval\x27:
                if (!empty(\$event[\x27triggerInterval\x27]) && !empty(\$event[\x27triggerIntervalUnit\x27])) {
                    return \$this->translator->trans(
                        \x27mautic.campaign.connection.trigger.interval.label\x27.(\x27no\x27 == \$event[\x27decisionPath\x27] ? \x27_inaction\x27 : \x27\x27),
                        [
                            \x27%number%\x27 => \$event[\x27triggerInterval\x27],
                            \x27%unit%\x27   => \$this->translator->trans(
                                \x27mautic.campaign.event.intervalunit.\x27.\$event[\x27triggerIntervalUnit\x27],
                                [\x27%count%\x27 => \$event[\x27triggerInterval\x27]]
                            ),
                        ]
                    );
                }
                break;
            case \x27date\x27:
                if (!empty(\$event[\x27triggerDate\x27])) {
                    return \$this->translator->trans(
                        \x27mautic.campaign.connection.trigger.date.label\x27.(\x27no\x27 == \$event[\x27decisionPath\x27] ? \x27_inaction\x27 : \x27\x27),
                        [
                            \x27%full%\x27 => \$this->dateHelper->toFull(\$event[\x27triggerDate\x27]),
                            \x27%time%\x27 => \$this->dateHelper->toTime(\$event[\x27triggerDate\x27]),
                            \x27%date%\x27 => \$this->dateHelper->toShort(\$event[\x27triggerDate\x27]),
                        ]
                    );
                }
                break;
        }

        return null;
    }

    /**
     * @param array<int, array<int, string>> \$campaignLogCounts
     *
     * @return array<int, array<int, string>>
     */
    private function getCampaignLogCountsProcessed(array &\$campaignLogCounts): array
    {
        \$campaignLogCountsProcessed = [];

        foreach (\$campaignLogCounts as \$eventId => \$campaignLogCount) {
            \$campaignLogCountsProcessed[\$eventId][] = \$campaignLogCount[2];
            unset(\$campaignLogCounts[\$eventId][2]);
        }

        return \$campaignLogCountsProcessed;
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
        return "@bundles/CampaignBundle/Controller/CampaignController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/CampaignController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/CampaignController.php");
    }
}
