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

/* @bundles/LeadBundle/Controller/Api/LeadApiController.php */
class __TwigTemplate_3edccaa3d8444c79678a40014a492d98 extends Template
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

namespace Mautic\\LeadBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Controller\\FrequencyRuleTrait;
use Mautic\\LeadBundle\\Controller\\LeadDetailsTrait;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Deduplicate\\ContactMerger;
use Mautic\\LeadBundle\\Deduplicate\\Exception\\SameContactException;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\DoNotContact as DoNotContactModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Lead>
 */
class LeadApiController extends CommonApiController
{
    use CustomFieldsApiControllerTrait;
    use FrequencyRuleTrait;
    use LeadDetailsTrait;

    public const MODEL_ID = \x27lead.lead\x27;

    /**
     * @var LeadModel|null
     */
    protected \$model;

    private DoNotContactModel \$doNotContactModel;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        DoNotContactModel \$doNotContactModel,
        AppVersion \$appVersion,
        private ContactMerger \$contactMerger,
        private UserHelper \$userHelper,
        private IpLookupHelper \$ipLookupHelper,
        RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$this->doNotContactModel = \$doNotContactModel;

        \$leadModel = \$modelFactory->getModel(self::MODEL_ID);
        \\assert(\$leadModel instanceof LeadModel);
        \$this->model            = \$leadModel;
        \$this->entityClass      = Lead::class;
        \$this->entityNameOne    = \x27contact\x27;
        \$this->entityNameMulti  = \x27contacts\x27;
        \$this->serializerGroups = [\x27leadDetails\x27, \x27frequencyRulesList\x27, \x27doNotContactList\x27, \x27userList\x27, \x27stageList\x27, \x27publishDetails\x27, \x27ipAddress\x27, \x27tagList\x27, \x27utmtagsList\x27];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Obtains a list of users for lead owner edits.
     *
     * @return Response
     */
    public function getOwnersAction(Request \$request)
    {
        if (!\$this->security->isGranted(
            [\x27lead:leads:create\x27, \x27lead:leads:editown\x27, \x27lead:leads:editother\x27],
            \x27MATCH_ONE\x27
        )
        ) {
            return \$this->accessDenied();
        }

        \$filter  = \$request->query->get(\x27filter\x27, null);
        \$limit   = \$request->query->get(\x27limit\x27, null);
        \$start   = \$request->query->get(\x27start\x27, null);
        \$users   = \$this->model->getLookupResults(\x27user\x27, \$filter, \$limit, \$start);
        \$view    = \$this->view(\$users, Response::HTTP_OK);
        \$context = \$view->getContext()->setGroups([\x27userList\x27]);
        \$view->setContext(\$context);

        return \$this->handleView(\$view);
    }

    protected function getTotalCountTtl(): ?int
    {
        return \$this->coreParametersHelper->get(\x27contact_api_count_cache_ttl\x27, 5);
    }

    /**
     * Obtains a list of custom fields.
     *
     * @return Response
     */
    public function getFieldsAction()
    {
        if (!\$this->security->isGranted([\x27lead:leads:editown\x27, \x27lead:leads:editother\x27], \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$fields = \$this->getModel(\x27lead.field\x27)->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27f.isPublished\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => true,
                            \x27object\x27 => \x27lead\x27,
                        ],
                    ],
                ],
            ]
        );

        \$view    = \$this->view(\$fields, Response::HTTP_OK);
        \$context = \$view->getContext()->setGroups([\x27leadFieldList\x27]);
        \$view->setContext(\$context);

        return \$this->handleView(\$view);
    }

    /**
     * Obtains a list of notes on a specific lead.
     *
     * @return Response
     */
    public function getNotesAction(Request \$request, \$id)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->security->hasEntityAccess(\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27, \$entity->getPermissionUser())) {
            return \$this->accessDenied();
        }

        \$results = \$this->getModel(\x27lead.note\x27)->getEntities(
            [
                \x27start\x27  => \$request->query->get(\x27start\x27, \x270\x27),
                \x27limit\x27  => \$request->query->get(\x27limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27)),
                \x27filter\x27 => [
                    \x27string\x27 => \$request->query->get(\x27search\x27, \x27\x27),
                    \x27force\x27  => [
                        [
                            \x27column\x27 => \x27n.lead\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => \$entity,
                        ],
                    ],
                ],
                \x27orderBy\x27    => \$request->query->get(\x27orderBy\x27, \x27n.dateAdded\x27),
                \x27orderByDir\x27 => \$request->query->get(\x27orderByDir\x27, \x27DESC\x27),
            ]
        );

        [\$notes, \$count] = \$this->prepareEntitiesForView(\$results);

        \$view = \$this->view(
            [
                \x27total\x27 => \$count,
                \x27notes\x27 => \$notes,
            ],
            Response::HTTP_OK
        );

        \$context = \$view->getContext()->setGroups([\x27leadNoteDetails\x27]);
        \$view->setContext(\$context);

        return \$this->handleView(\$view);
    }

    /**
     * Obtains a list of devices on a specific lead.
     *
     * @return Response
     */
    public function getDevicesAction(Request \$request, \$id)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->security->hasEntityAccess(\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27, \$entity->getPermissionUser())) {
            return \$this->accessDenied();
        }

        \$results = \$this->getModel(\x27lead.device\x27)->getEntities(
            [
                \x27start\x27  => \$request->query->get(\x27start\x27, \x270\x27),
                \x27limit\x27  => \$request->query->get(\x27limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27)),
                \x27filter\x27 => [
                    \x27string\x27 => \$request->query->get(\x27search\x27, \x27\x27),
                    \x27force\x27  => [
                        [
                            \x27column\x27 => \x27d.lead\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => \$entity,
                        ],
                    ],
                ],
                \x27orderBy\x27    => \$request->query->get(\x27orderBy\x27, \x27d.dateAdded\x27),
                \x27orderByDir\x27 => \$request->query->get(\x27orderByDir\x27, \x27DESC\x27),
            ]
        );

        [\$devices, \$count] = \$this->prepareEntitiesForView(\$results);

        \$view = \$this->view(
            [
                \x27total\x27   => \$count,
                \x27devices\x27 => \$devices,
            ],
            Response::HTTP_OK
        );

        \$context = \$view->getContext()->setGroups([\x27leadDeviceDetails\x27]);
        \$view->setContext(\$context);

        return \$this->handleView(\$view);
    }

    /**
     * Obtains a list of contact segments the contact is in.
     *
     * @return Response
     */
    public function getListsAction(\$id)
    {
        \$entity = \$this->model->getEntity(\$id);
        if (null !== \$entity) {
            if (!\$this->security->hasEntityAccess(\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27, \$entity->getPermissionUser())) {
                return \$this->accessDenied();
            }

            \$lists = \$this->model->getLists(\$entity, true, true);

            foreach (\$lists as &\$l) {
                unset(\$l[\x27leads\x27][0][\x27leadlist_id\x27]);
                unset(\$l[\x27leads\x27][0][\x27lead_id\x27]);

                \$l = array_merge(\$l, \$l[\x27leads\x27][0]);

                unset(\$l[\x27leads\x27]);
            }

            \$view = \$this->view(
                [
                    \x27total\x27 => count(\$lists),
                    \x27lists\x27 => \$lists,
                ],
                Response::HTTP_OK
            );

            return \$this->handleView(\$view);
        }

        return \$this->notFound();
    }

    /**
     * Obtains a list of contact companies the contact is in.
     *
     * @return Response
     */
    public function getCompaniesAction(\$id)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->security->hasEntityAccess(\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27, \$entity->getPermissionUser())) {
            return \$this->accessDenied();
        }

        \$companies = \$this->model->getCompanies(\$entity);

        \$view = \$this->view(
            [
                \x27total\x27     => count(\$companies),
                \x27companies\x27 => \$companies,
            ],
            Response::HTTP_OK
        );

        return \$this->handleView(\$view);
    }

    /**
     * Obtains a list of campaigns the lead is part of.
     *
     * @return Response
     */
    public function getCampaignsAction(\$id)
    {
        \$entity = \$this->model->getEntity(\$id);
        if (null !== \$entity) {
            if (!\$this->security->hasEntityAccess(\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27, \$entity->getPermissionUser())) {
                return \$this->accessDenied();
            }

            /** @var \\Mautic\\CampaignBundle\\Model\\CampaignModel \$campaignModel */
            \$campaignModel = \$this->getModel(\x27campaign\x27);
            \$campaigns     = \$campaignModel->getLeadCampaigns(\$entity, true);

            foreach (\$campaigns as &\$c) {
                if (!empty(\$c[\x27lists\x27])) {
                    \$c[\x27listMembership\x27] = array_keys(\$c[\x27lists\x27]);
                    unset(\$c[\x27lists\x27]);
                }

                unset(\$c[\x27leads\x27][0][\x27campaign_id\x27]);
                unset(\$c[\x27leads\x27][0][\x27lead_id\x27]);

                \$c = array_merge(\$c, \$c[\x27leads\x27][0]);

                unset(\$c[\x27leads\x27]);
            }

            \$view = \$this->view(
                [
                    \x27total\x27     => count(\$campaigns),
                    \x27campaigns\x27 => \$campaigns,
                ],
                Response::HTTP_OK
            );

            return \$this->handleView(\$view);
        }

        return \$this->notFound();
    }

    /**
     * Obtains a list of contact events.
     *
     * @return Response
     */
    public function getActivityAction(Request \$request, \$id)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity)) {
            return \$this->accessDenied();
        }

        return \$this->getAllActivityAction(\$request, \$entity);
    }

    /**
     * Obtains a list of contact events.
     *
     * @return Response
     */
    public function getAllActivityAction(Request \$request, \$lead = null)
    {
        \$canViewOwn    = \$this->security->isGranted(\x27lead:leads:viewown\x27);
        \$canViewOthers = \$this->security->isGranted(\x27lead:leads:viewother\x27);

        if (!\$canViewOthers && !\$canViewOwn) {
            return \$this->accessDenied();
        }

        \$filters = \$this->sanitizeEventFilter(InputHelper::clean(\$request->query->all()[\x27filters\x27] ?? \$request->request->all()[\x27filters\x27] ?? []));
        \$limit   = (int) \$request->get(\x27limit\x27, 25);
        \$page    = (int) \$request->get(\x27page\x27, 1);
        \$order   = InputHelper::clean(\$request->get(\x27order\x27, [\x27timestamp\x27, \x27DESC\x27]));

        [\$events, \$serializerGroups] = \$this->model->getEngagements(\$lead, \$filters, \$order, \$page, \$limit, false);

        \$view    = \$this->view(\$events);
        \$context = \$view->getContext()->setGroups(\$serializerGroups);
        \$view->setContext(\$context);

        return \$this->handleView(\$view);
    }

    /**
     * Adds a DNC to the contact.
     *
     * @return Response
     */
    public function addDncAction(Request \$request, \$id, \$channel)
    {
        \$entity = \$this->model->getEntity((int) \$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity, \x27edit\x27)) {
            return \$this->accessDenied();
        }

        \$channelId = (int) \$request->request->get(\x27channelId\x27);
        if (\$channelId) {
            \$channel = [\$channel => \$channelId];
        }

        // If no reason is set, default to 3 (manual)
        \$reason = (int) \$request->request->get(\x27reason\x27, DoNotContact::MANUAL);

        // If a reason is set, but it\x27s empty or 0, show an error.
        if (0 === \$reason) {
            return \$this->returnError(
                \x27Invalid reason code given\x27,
                Response::HTTP_BAD_REQUEST,
                [\x27Reason code needs to be an integer and higher than 0.\x27]
            );
        }

        \$comments = InputHelper::clean(\$request->request->get(\x27comments\x27));

        \$doNotContact = \$this->doNotContactModel;
        \$doNotContact->addDncForContact(\$entity->getId(), \$channel, \$reason, \$comments);
        \$view = \$this->view([\$this->entityNameOne => \$entity]);

        return \$this->handleView(\$view);
    }

    /**
     * Removes a DNC from the contact.
     *
     * @return Response
     */
    public function removeDncAction(\$id, \$channel)
    {
        \$doNotContact = \$this->doNotContactModel;

        \$entity = \$this->model->getEntity((int) \$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity, \x27edit\x27)) {
            return \$this->accessDenied();
        }

        \$result = \$doNotContact->removeDncForContact(\$entity->getId(), \$channel);
        \$view   = \$this->view(
            [
                \x27recordFound\x27        => \$result,
                \$this->entityNameOne => \$entity,
            ]
        );

        return \$this->handleView(\$view);
    }

    /**
     * Add/Remove a UTM Tagset to/from the contact.
     *
     * @param int              \$id
     * @param string           \$method
     * @param array<mixed>|int \$data
     *
     * @return Response
     */
    protected function applyUtmTagsAction(\$id, \$method, \$data)
    {
        \$entity = \$this->model->getEntity((int) \$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity, \x27edit\x27)) {
            return \$this->accessDenied();
        }

        // calls add/remove method as appropriate
        \$result = \$this->model->\$method(\$entity, \$data);

        if (false === \$result) {
            return \$this->badRequest();
        }

        if (\x27removeUtmTags\x27 == \$method) {
            \$view = \$this->view(
                [
                    \x27recordFound\x27        => \$result,
                    \$this->entityNameOne => \$entity,
                ]
            );
        } else {
            \$view = \$this->view([\$this->entityNameOne => \$entity]);
        }

        return \$this->handleView(\$view);
    }

    /**
     * Adds a UTM Tagset to the contact.
     *
     * @param int \$id
     *
     * @return Response
     */
    public function addUtmTagsAction(Request \$request, \$id)
    {
        return \$this->applyUtmTagsAction(\$id, \x27addUTMTags\x27, \$request->request->all());
    }

    /**
     * Remove a UTM Tagset for the contact.
     *
     * @param int \$id
     * @param int \$utmid
     *
     * @return Response
     */
    public function removeUtmTagsAction(\$id, \$utmid)
    {
        return \$this->applyUtmTagsAction(\$id, \x27removeUtmTags\x27, (int) \$utmid);
    }

    /**
     * Creates new entity from provided params.
     *
     * @return object
     */
    public function getNewEntity(array \$params)
    {
        return \$this->model->checkForDuplicateContact(\$params);
    }

    protected function prepareParametersForBinding(Request \$request, \$parameters, \$entity, \$action)
    {
        // Unset the tags from params to avoid a validation error
        if (isset(\$parameters[\x27tags\x27])) {
            unset(\$parameters[\x27tags\x27]);
        }

        // keep existing tags
        foreach (\$entity->getTags() as \$tag) {
            \$parameters[\x27tags\x27][] = \$tag->getId();
        }

        // keep existing owner if it is not set or should be reset to null
        if (!array_key_exists(\x27owner\x27, \$parameters) && \$entity->getOwner()) {
            \$parameters[\x27owner\x27] = \$entity->getOwner()->getId();
        }
        // keep existing stage if it is not set or should be reset to null
        if (!array_key_exists(\x27stage\x27, \$parameters) && \$entity->getStage()) {
            \$parameters[\x27stage\x27] = \$entity->getStage()->getId();
        }

        return \$parameters;
    }

    /**
     * @param Lead   \$entity
     * @param array  \$parameters
     * @param string \$action
     */
    protected function preSaveEntity(&\$entity, \$form, \$parameters, \$action = \x27edit\x27)
    {
        if (\x27edit\x27 === \$action) {
            // Merge existing duplicate contact based on unique fields if exist
            // new endpoints will leverage getNewEntity in order to return the correct status codes
            \$existingEntity = \$this->model->checkForDuplicateContact(\$this->entityRequestParameters);
            \\assert(\$existingEntity instanceof Lead);

            \$contactMerger = \$this->contactMerger;

            if (\$entity->getId() && \$existingEntity->getId()) {
                try {
                    \$entity = \$contactMerger->merge(\$entity, \$existingEntity);
                } catch (SameContactException) {
                }
            } elseif (\$existingEntity->getId()) {
                \$entity = \$existingEntity;
            }
        }

        \$manipulatorObject = \$this->inBatchMode ? \x27api-batch\x27 : \x27api-single\x27;

        \$entity->setManipulator(new LeadManipulator(
            \x27lead\x27,
            \$manipulatorObject,
            null,
            \$this->userHelper->getUser()->getName()
        ));

        if (isset(\$parameters[\x27companies\x27])) {
            \$this->model->modifyCompanies(\$entity, \$parameters[\x27companies\x27]);
            unset(\$parameters[\x27companies\x27]);
        }

        if (isset(\$parameters[\x27owner\x27])) {
            \$owner = \$this->getModel(\x27user.user\x27)->getEntity((int) \$parameters[\x27owner\x27]);
            \$entity->setOwner(\$owner);
            unset(\$parameters[\x27owner\x27]);
        }

        if (isset(\$parameters[\x27stage\x27])) {
            \$stage = \$this->getModel(\x27stage.stage\x27)->getEntity((int) \$parameters[\x27stage\x27]);
            \$entity->setStage(\$stage);
            unset(\$parameters[\x27stage\x27]);
        }

        if (isset(\$this->entityRequestParameters[\x27tags\x27])) {
            \$this->model->modifyTags(\$entity, \$this->entityRequestParameters[\x27tags\x27], null, false);
        }

        // Since the request can be from 3rd party, check for an IP address if included
        if (isset(\$this->entityRequestParameters[\x27ipAddress\x27])) {
            \$ipAddress = \$this->ipLookupHelper->getIpAddress(\$this->entityRequestParameters[\x27ipAddress\x27]);
            \\assert(\$ipAddress instanceof IpAddress);

            if (!\$entity->getIpAddresses()->contains(\$ipAddress)) {
                \$entity->addIpAddress(\$ipAddress);
            }

            unset(\$this->entityRequestParameters[\x27ipAddress\x27]);
        }

        // Check for lastActive date
        if (isset(\$this->entityRequestParameters[\x27lastActive\x27])) {
            \$lastActive = new DateTimeHelper(\$this->entityRequestParameters[\x27lastActive\x27]);
            \$entity->setLastActive(\$lastActive->getDateTime());
            unset(\$this->entityRequestParameters[\x27lastActive\x27]);
        }

        // Batch DNC settings
        if (!empty(\$parameters[\x27doNotContact\x27]) && is_array(\$parameters[\x27doNotContact\x27])) {
            foreach (\$parameters[\x27doNotContact\x27] as \$dnc) {
                \$channel  = !empty(\$dnc[\x27channel\x27]) ? \$dnc[\x27channel\x27] : \x27email\x27;
                \$comments = !empty(\$dnc[\x27comments\x27]) ? \$dnc[\x27comments\x27] : \x27\x27;

                \$reason = (int) ArrayHelper::getValue(\x27reason\x27, \$dnc, DoNotContact::MANUAL);

                \$doNotContact = \$this->doNotContactModel;

                if (DoNotContact::IS_CONTACTABLE === \$reason) {
                    if (!empty(\$entity->getId())) {
                        // Remove DNC record
                        \$doNotContact->removeDncForContact(\$entity->getId(), \$channel, false);
                    }
                } elseif (empty(\$entity->getId())) {
                    // Contact doesn\x27t exist yet. Directly create a DNC record on the entity.
                    \$doNotContact->createDncRecord(\$entity, \$channel, \$reason, \$comments);
                } else {
                    // Add DNC record to existing contact
                    \$doNotContact->addDncForContact(\$entity->getId(), \$channel, \$reason, \$comments, false);
                }
            }
            unset(\$parameters[\x27doNotContact\x27]);
        }

        if (!empty(\$parameters[\x27frequencyRules\x27])) {
            \$viewParameters = [];
            \$data           = \$this->getFrequencyRuleFormData(\$entity, null, null, false, \$parameters[\x27frequencyRules\x27]);

            if (true !== \$frequencyForm = \$this->getFrequencyRuleForm(\$entity, \$viewParameters, \$data)) {
                \$formErrors = \$this->getFormErrorMessages(\$frequencyForm);
                \$msg        = \$this->getFormErrorMessage(\$formErrors);

                if (!\$msg) {
                    \$msg = \$this->translator->trans(\x27mautic.core.error.badrequest\x27, [], \x27flashes\x27);
                }

                return \$this->returnError(\$msg, Response::HTTP_BAD_REQUEST, \$formErrors);
            }

            unset(\$parameters[\x27frequencyRules\x27]);
        }

        \$isPostOrPatch = \x27POST\x27 === \$this->requestStack->getCurrentRequest()->getMethod() || \x27PATCH\x27 === \$this->requestStack->getCurrentRequest()->getMethod();
        \$this->setCustomFieldValues(\$entity, \$form, \$parameters, \$isPostOrPatch);
    }

    /**
     * Helper method to be used in FrequencyRuleTrait.
     */
    protected function isFormCancelled(?FormInterface \$form = null): bool
    {
        return false;
    }

    /**
     * Helper method to be used in FrequencyRuleTrait.
     */
    protected function isFormValid(FormInterface \$form, ?array \$data = null): bool
    {
        \$form->submit(\$data, \x27PATCH\x27 !== \$this->requestStack->getCurrentRequest()->getMethod());

        return \$form->isSubmitted() && \$form->isValid();
    }

    /**
     * @param Lead \$entity
     */
    protected function detachEntity(object \$entity): void
    {
        if (empty(\$entity->getPreviousId())) {
            parent::detachEntity(\$entity);
        }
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
        return "@bundles/LeadBundle/Controller/Api/LeadApiController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/Api/LeadApiController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/Api/LeadApiController.php");
    }
}
