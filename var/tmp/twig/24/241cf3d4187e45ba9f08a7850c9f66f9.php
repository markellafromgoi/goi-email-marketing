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

/* @bundles/LeadBundle/Model/LeadModel.php */
class __TwigTemplate_9a7f5e81e84eeee463921a4a7acd43e0 extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\Model;

use Doctrine\\DBAL\\Exception as DBALException;
use Doctrine\\ORM\\EntityManager;
use Doctrine\\ORM\\NonUniqueResultException;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Illuminate\\Support\\Collection;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\CoreBundle\\Form\\RequestTrait;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Entity\\Stat;
use Mautic\\EmailBundle\\Entity\\StatRepository;
use Mautic\\EmailBundle\\Helper\\EmailValidator;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\CompanyLead;
use Mautic\\LeadBundle\\Entity\\DoNotContact as DNC;
use Mautic\\LeadBundle\\Entity\\FrequencyRule;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadCategory;
use Mautic\\LeadBundle\\Entity\\LeadEventLog;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Mautic\\LeadBundle\\Entity\\OperatorListTrait;
use Mautic\\LeadBundle\\Entity\\PointsChangeLog;
use Mautic\\LeadBundle\\Entity\\StagesChangeLog;
use Mautic\\LeadBundle\\Entity\\Tag;
use Mautic\\LeadBundle\\Entity\\UtmTag;
use Mautic\\LeadBundle\\Event\\CategoryChangeEvent;
use Mautic\\LeadBundle\\Event\\DoNotContactAddEvent;
use Mautic\\LeadBundle\\Event\\DoNotContactRemoveEvent;
use Mautic\\LeadBundle\\Event\\LeadEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\Event\\SaveBatchLeadsEvent;
use Mautic\\LeadBundle\\Exception\\ImportFailedException;
use Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier;
use Mautic\\LeadBundle\\Form\\Type\\LeadType;
use Mautic\\LeadBundle\\Helper\\CustomFieldValueHelper;
use Mautic\\LeadBundle\\Helper\\IdentifyCompanyHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\LeadBundle\\Tracker\\DeviceTracker;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\PointBundle\\Entity\\GroupContactScore;
use Mautic\\PointBundle\\Entity\\GroupContactScoreRepository;
use Mautic\\StageBundle\\Entity\\Stage;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Security\\Provider\\UserProvider;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Intl\\Countries;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Lead>
 */
class LeadModel extends FormModel
{
    use DefaultValueTrait;
    use OperatorListTrait;
    use RequestTrait;

    public const CHANNEL_FEATURE = \x27contact_preference\x27;

    /**
     * @var array
     */
    protected \$leadFields = [];

    protected \$leadTrackingId;

    /**
     * @var bool
     */
    protected \$leadTrackingCookieGenerated = false;

    /**
     * @var array
     */
    protected \$availableLeadFields = [];

    private bool \$repoSetup = false;

    private array \$flattenedFields = [];

    private array \$fieldsByGroup = [];

    public function __construct(
        protected RequestStack \$requestStack,
        protected IpLookupHelper \$ipLookupHelper,
        protected PathsHelper \$pathsHelper,
        protected IntegrationHelper \$integrationHelper,
        protected FieldModel \$leadFieldModel,
        protected FieldsWithUniqueIdentifier \$fieldsWithUniqueIdentifier,
        protected ListModel \$leadListModel,
        protected FormFactoryInterface \$formFactory,
        protected CompanyModel \$companyModel,
        protected CategoryModel \$categoryModel,
        protected ChannelListHelper \$channelListHelper,
        CoreParametersHelper \$coreParametersHelper,
        protected EmailValidator \$emailValidator,
        protected UserProvider \$userProvider,
        private ContactTracker \$contactTracker,
        private DeviceTracker \$deviceTracker,
        private IpAddressModel \$ipAddressModel,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @return LeadRepository
     */
    public function getRepository()
    {
        /** @var LeadRepository \$repo */
        \$repo = \$this->em->getRepository(Lead::class);
        \$repo->setDispatcher(\$this->dispatcher);

        if (!\$this->repoSetup) {
            \$this->repoSetup = true;

            // set the point trigger model in order to get the color code for the lead
            \$fields = \$this->leadFieldModel->getFieldList(true, false);

            \$socialFields = (!empty(\$fields[\x27social\x27])) ? array_keys(\$fields[\x27social\x27]) : [];
            \$repo->setAvailableSocialFields(\$socialFields);

            \$searchFields = [];
            foreach (\$fields as \$groupFields) {
                \$searchFields = array_merge(\$searchFields, array_keys(\$groupFields));
            }
            \$repo->setAvailableSearchFields(\$searchFields);
        }

        return \$repo;
    }

    /**
     * Get the tags repository.
     *
     * @return \\Mautic\\LeadBundle\\Entity\\TagRepository
     */
    public function getTagRepository()
    {
        return \$this->em->getRepository(Tag::class);
    }

    /**
     * @return \\Mautic\\LeadBundle\\Entity\\PointsChangeLogRepository
     */
    public function getPointLogRepository()
    {
        return \$this->em->getRepository(PointsChangeLog::class);
    }

    /**
     * Get the tags repository.
     *
     * @return \\Mautic\\LeadBundle\\Entity\\UtmTagRepository
     */
    public function getUtmTagRepository()
    {
        return \$this->em->getRepository(UtmTag::class);
    }

    /**
     * Get the tags repository.
     *
     * @return \\Mautic\\LeadBundle\\Entity\\LeadDeviceRepository
     */
    public function getDeviceRepository()
    {
        return \$this->em->getRepository(\\Mautic\\LeadBundle\\Entity\\LeadDevice::class);
    }

    /**
     * Get the lead event log repository.
     *
     * @return \\Mautic\\LeadBundle\\Entity\\LeadEventLogRepository
     */
    public function getEventLogRepository()
    {
        return \$this->em->getRepository(LeadEventLog::class);
    }

    /**
     * Get the frequency rules repository.
     *
     * @return \\Mautic\\LeadBundle\\Entity\\FrequencyRuleRepository
     */
    public function getFrequencyRuleRepository()
    {
        return \$this->em->getRepository(FrequencyRule::class);
    }

    /**
     * Get the Stages change log repository.
     *
     * @return \\Mautic\\LeadBundle\\Entity\\StagesChangeLogRepository
     */
    public function getStagesChangeLogRepository()
    {
        return \$this->em->getRepository(StagesChangeLog::class);
    }

    /**
     * Get the lead categories repository.
     *
     * @return \\Mautic\\LeadBundle\\Entity\\LeadCategoryRepository
     */
    public function getLeadCategoryRepository()
    {
        return \$this->em->getRepository(LeadCategory::class);
    }

    /**
     * @return \\Mautic\\LeadBundle\\Entity\\MergeRecordRepository
     */
    public function getMergeRecordRepository()
    {
        return \$this->em->getRepository(\\Mautic\\LeadBundle\\Entity\\MergeRecord::class);
    }

    /**
     * @return \\Mautic\\LeadBundle\\Entity\\LeadListRepository
     */
    public function getLeadListRepository()
    {
        return \$this->em->getRepository(LeadList::class);
    }

    public function getGroupContactScoreRepository(): GroupContactScoreRepository
    {
        return \$this->em->getRepository(GroupContactScore::class);
    }

    public function getPermissionBase(): string
    {
        return \x27lead:leads\x27;
    }

    public function getNameGetter(): string
    {
        return \x27getPrimaryIdentifier\x27;
    }

    /**
     * @param Lead        \$entity
     * @param string|null \$action
     * @param array       \$options
     *
     * @return \\Symfony\\Component\\Form\\FormInterface<Lead>
     *
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Lead) {
            throw new MethodNotAllowedHttpException([\x27Lead\x27], \x27Entity must be of class Lead()\x27);
        }
        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(LeadType::class, \$entity, \$options);
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Lead
    {
        if (null === \$id) {
            return new Lead();
        }

        \$entity = parent::getEntity(\$id);

        if (null === \$entity) {
            // Check if this contact was merged into another and if so, return the new contact
            if (\$entity = \$this->getMergeRecordRepository()->findMergedContact(\$id)) {
                // Hydrate fields with custom field data
                \$fields = \$this->getRepository()->getFieldValues(\$entity->getId());
                \$entity->setFields(\$fields);
            }
        }

        return \$entity;
    }

    /**
     * @param array<mixed> \$args
     *
     * @return array|Paginator|mixed
     */
    public function getEntities(array \$args = [])
    {
        \$entities   = parent::getEntities(\$args);
        \$contactIds = \$this->getContactIdsFromArgs(\$args);
        for (\$i = 0; \$i < count(\$contactIds); ++\$i) {
            \$contactId = (int) \$contactIds[\$i];
            if (empty(\$entities[\$contactId])) {
                if (\$entity = \$this->getMergeRecordRepository()->findMergedContact(\$contactId)) {
                    \$entity->setPreviousId(\$contactId);

                    if (isset(\$entities[\$entity->getId()])) {
                        // The entity is already in the array, so skip the field hydration.
                        continue;
                    }

                    // Hydrate fields with custom field data
                    \$fields = \$this->getRepository()->getFieldValues(\$entity->getId());
                    \$entity->setFields(\$fields);

                    // Add the entity to the array to the right place.
                    \$entities = array_slice(\$entities, \$i, 0, true) + [\$entity->getId() => \$entity] + \$entities;
                }
            }
        }

        return \$entities;
    }

    /**
     * {@inheritdoc}
     *
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Lead) {
            throw new MethodNotAllowedHttpException([\x27Lead\x27], \x27Entity must be of class Lead()\x27);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = LeadEvents::LEAD_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = LeadEvents::LEAD_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = LeadEvents::LEAD_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = LeadEvents::LEAD_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new LeadEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }
            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * {@inheritdoc}
     */
    protected function dispatchEventFromBatch(string \$action, object &\$entity, bool \$isNew = false, ?Event \$event = null): ?Event
    {
        if (empty(\$event)) {
            \$event = new LeadEvent(\$entity, \$isNew);
            \$event->setAlreadyProcessedInBatch(true);
            \$event->setEntityManager(\$this->em);
        }

        return \$this->dispatchEvent(\$action, \$entity, \$isNew, \$event);
    }

    /**
     * {@inheritdoc}
     */
    protected function dispatchBatchEvent(string \$action, array &\$entitiesBatchParams, ?Event \$event = null): ?Event
    {
        if (count(\$entitiesBatchParams) < 1) {
            throw new MethodNotAllowedHttpException([\x27Lead\x27], \x27For the batch operation the array must be used\x27);
        }
        foreach (\$entitiesBatchParams as \$entityParam) {
            if (!\$entityParam[\x27entity\x27] instanceof Lead) {
                throw new MethodNotAllowedHttpException([\x27Lead\x27], \x27Entity must be of class Lead()\x27);
            }
        }

        switch (\$action) {
            case \x27pre_batch_save\x27:
                \$name = LeadEvents::LEAD_PRE_BATCH_SAVE;
                break;
            case \x27post_batch_save\x27:
                \$name = LeadEvents::LEAD_POST_BATCH_SAVE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            \$leadEvents = [];
            if (empty(\$event)) {
                foreach (\$entitiesBatchParams as \$entityParam) {
                    if (!\$leadEvent = \$entityParam[\x27event\x27]) {
                        \$leadEvent = new LeadEvent(\$entityParam[\x27entity\x27], \$entityParam[\x27isNew\x27]);
                    }
                    \$leadEvent->setEntityManager(\$this->em);
                    \$leadEvents[] = \$leadEvent;
                }
                \$event = new SaveBatchLeadsEvent(\$leadEvents);
            }
            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * @param Lead \$entity
     * @param bool \$unlock
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        \$companyFieldMatches = [];
        \$fields              = \$entity->getFields();
        \$company             = null;

        // check to see if we can glean information from ip address
        if (!\$entity->imported && count(\$ips = \$entity->getIpAddresses())) {
            \$details = \$ips->first()->getIpDetails();
            // Only update with IP details if none of the following are set to prevent wrong combinations
            if (empty(\$fields[\x27core\x27][\x27city\x27][\x27value\x27]) && empty(\$fields[\x27core\x27][\x27state\x27][\x27value\x27]) && empty(\$fields[\x27core\x27][\x27country\x27][\x27value\x27]) && empty(\$fields[\x27core\x27][\x27zipcode\x27][\x27value\x27])) {
                if (\$this->coreParametersHelper->get(\x27anonymize_ip\x27) && \$this->ipLookupHelper->getRealIp()) {
                    \$details = \$this->ipLookupHelper->getIpDetails(\$this->ipLookupHelper->getRealIp());
                }

                if (!empty(\$details[\x27city\x27])) {
                    \$entity->addUpdatedField(\x27city\x27, \$details[\x27city\x27]);
                    \$companyFieldMatches[\x27city\x27] = \$details[\x27city\x27];
                }

                if (!empty(\$details[\x27region\x27])) {
                    \$entity->addUpdatedField(\x27state\x27, \$details[\x27region\x27]);
                    \$companyFieldMatches[\x27state\x27] = \$details[\x27region\x27];
                }

                if (!empty(\$details[\x27country\x27])) {
                    \$entity->addUpdatedField(\x27country\x27, \$details[\x27country\x27]);
                    \$companyFieldMatches[\x27country\x27] = \$details[\x27country\x27];
                }

                if (!empty(\$details[\x27zipcode\x27])) {
                    \$entity->addUpdatedField(\x27zipcode\x27, \$details[\x27zipcode\x27]);
                }
            }

            if (!\$entity->getCompany() && !empty(\$details[\x27organization\x27]) && \$this->coreParametersHelper->get(\x27ip_lookup_create_organization\x27, false)) {
                \$entity->addUpdatedField(\x27company\x27, \$details[\x27organization\x27]);
            }
        }

        \$updatedFields   = \$entity->getUpdatedFields();
        \$changeLogEntity = null;
        if (isset(\$updatedFields[\x27company\x27])) {
            \$companyFieldMatches[\x27company\x27]            = \$updatedFields[\x27company\x27];
            [\$company, \$leadAdded, \$companyEntity]     = IdentifyCompanyHelper::identifyLeadsCompany(\$companyFieldMatches, \$entity, \$this->companyModel);
            if (\$leadAdded) {
                \$changeLogEntity = \$entity->addCompanyChangeLogEntry(\x27form\x27, \x27Identify Company\x27, \x27Lead added to the company, \x27.\$company[\x27companyname\x27], \$company[\x27id\x27]);
            }
        }

        \$this->validateSelectFields(\$entity, \$fields);

        \$this->processManipulator(\$entity);

        \$this->setEntityDefaultValues(\$entity);

        \$this->ipAddressModel->saveIpAddressesReferencesForContact(\$entity);

        parent::saveEntity(\$entity, \$unlock);

        if (!empty(\$company)) {
            // Save after the lead in for new leads created through the API and maybe other places
            \$this->companyModel->addLeadToCompany(\$companyEntity, \$entity);
            \$this->setPrimaryCompany(\$companyEntity->getId(), \$entity->getId());
        } elseif (array_key_exists(\x27company\x27, \$updatedFields) && empty(\$updatedFields[\x27company\x27])) {
            \$this->companyModel->getCompanyLeadRepository()->removeContactPrimaryCompany(\$entity->getId());
        }

        if (null !== \$changeLogEntity) {
            \$this->em->detach(\$changeLogEntity);
        }
    }

    /**
     * @param object \$entity
     */
    public function deleteEntity(\$entity): void
    {
        // Delete custom avatar if one exists
        \$imageDir = \$this->pathsHelper->getSystemPath(\x27images\x27, true);
        \$avatar   = \$imageDir.\x27/lead_avatars/avatar\x27.\$entity->getId();

        if (file_exists(\$avatar)) {
            unlink(\$avatar);
        }

        parent::deleteEntity(\$entity);
    }

    /**
     * Populates custom field values for updating the lead. Also retrieves social media data.
     *
     * @param bool|false \$overwriteWithBlank
     * @param bool|true  \$fetchSocialProfiles
     * @param bool|false \$bindWithForm        Send \$data through the Lead form and only use valid data (should be used with request data)
     *
     * @throws ImportFailedException
     */
    public function setFieldValues(Lead \$lead, array \$data, \$overwriteWithBlank = false, \$fetchSocialProfiles = true, \$bindWithForm = false): void
    {
        if (\$fetchSocialProfiles) {
            // @todo - add a catch to NOT do social gleaning if a lead is created via a form, etc as we do not want the user to experience the wait
            // generate the social cache
            [\$socialCache, \$socialFeatureSettings] = \$this->integrationHelper->getUserProfiles(
                \$lead,
                \$data,
                true,
                null,
                false,
                true
            );

            // set the social cache while we have it
            if (!empty(\$socialCache)) {
                \$lead->setSocialCache(\$socialCache);
            }
        }

        if (isset(\$data[\x27stage\x27])) {
            \$stagesChangeLogRepo  = \$this->getStagesChangeLogRepository();
            \$currentLeadStageId   = \$stagesChangeLogRepo->getCurrentLeadStage(\$lead->getId());
            \$currentLeadStageName = null;
            if (\$currentLeadStageId) {
                /** @var Stage|null \$currentStage */
                \$currentStage = \$this->em->getRepository(Stage::class)->findByIdOrName(\$currentLeadStageId);
                if (\$currentStage) {
                    \$currentLeadStageName = \$currentStage->getName();
                }
            }

            \$newLeadStageIdOrName = is_object(\$data[\x27stage\x27]) ? \$data[\x27stage\x27]->getId() : \$data[\x27stage\x27];
            if ((int) \$newLeadStageIdOrName !== \$currentLeadStageId && \$newLeadStageIdOrName !== \$currentLeadStageName) {
                /** @var Stage|null \$newStage */
                \$newStage = \$this->em->getRepository(Stage::class)->findByIdOrName(\$newLeadStageIdOrName);
                if (\$newStage) {
                    \$lead->stageChangeLogEntry(
                        \$newStage,
                        \$newStage->getId().\x27:\x27.\$newStage->getName(),
                        \$this->translator->trans(\x27mautic.stage.event.changed\x27)
                    );
                } else {
                    throw new ImportFailedException(\$this->translator->trans(\x27mautic.lead.import.stage.not.exists\x27, [\x27%id%\x27 => \$newLeadStageIdOrName]));
                }
            }
        }

        // save the field values
        \$fieldValues = \$lead->getFields();

        if (empty(\$fieldValues) || \$bindWithForm) {
            // Lead is new or they haven\x27t been populated so let\x27s build the fields now
            if (empty(\$this->flattenedFields)) {
                /** @var Paginator<mixed[]> \$paginator */
                \$paginator = \$this->leadFieldModel->getEntities(
                    [
                        \x27filter\x27         => [\x27isPublished\x27 => true, \x27object\x27 => \x27lead\x27],
                        \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                        \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
                    ]
                );
                \$this->flattenedFields = iterator_to_array(\$paginator->getIterator());
                \$this->fieldsByGroup   = \$this->organizeFieldsByGroup(\$this->flattenedFields);
            }

            if (empty(\$fieldValues)) {
                \$fieldValues = \$this->fieldsByGroup;
            }
        }

        if (\$bindWithForm) {
            // Cleanup the field values
            \$form = \$this->createForm(
                new Lead(), // use empty lead to prevent binding errors
                \$this->formFactory,
                null,
                [\x27fields\x27 => \$this->flattenedFields, \x27csrf_protection\x27 => false, \x27allow_extra_fields\x27 => true]
            );

            // Unset stage and owner from the form because it\x27s already been handled
            unset(\$data[\x27stage\x27], \$data[\x27owner\x27], \$data[\x27tags\x27]);
            // Prepare special fields
            \$this->prepareParametersFromRequest(\$form, \$data, \$lead, [], \$this->fieldsByGroup);
            // Submit the data
            \$form->submit(\$data);

            if (\$form->getErrors()->count()) {
                \$this->logger->debug(\x27LEAD: form validation failed with an error of \x27.\$form->getErrors());
            }
            foreach (\$form as \$field => \$formField) {
                if (isset(\$data[\$field])) {
                    if (\$formField->getErrors()->count()) {
                        \$this->logger->debug(\x27LEAD: \x27.\$field.\x27 failed form validation with an error of \x27.\$formField->getErrors());
                        // Don\x27t save bad data
                        unset(\$data[\$field]);
                    } else {
                        \$data[\$field] = \$formField->getData();
                    }
                }
            }
        }

        // update existing values
        foreach (\$fieldValues as \$group => &\$groupFields) {
            if (\x27all\x27 === \$group) {
                continue;
            }

            foreach (\$groupFields as \$alias => &\$field) {
                if (!isset(\$field[\x27value\x27])) {
                    \$field[\x27value\x27] = null;
                }

                // Only update fields that are part of the passed \$data array
                if (array_key_exists(\$alias, \$data)) {
                    if (!\$bindWithForm) {
                        \$this->cleanFields(\$data, \$field);
                    }
                    \$curValue = \$field[\x27value\x27];
                    \$newValue = \$data[\$alias] ?? \x27\x27;

                    if (is_array(\$newValue)) {
                        \$newValue = implode(\x27|\x27, \$newValue);
                    }

                    \$isEmpty = (null == \$newValue || \x27\x27 == \$newValue);
                    if (\$curValue !== \$newValue && (!\$isEmpty || \$overwriteWithBlank)) {
                        \$field[\x27value\x27] = \$newValue;
                        \$lead->addUpdatedField(\$alias, \$newValue, \$curValue);
                    }

                    // if empty, check for social media data to plug the hole
                    if (empty(\$newValue) && !empty(\$socialCache)) {
                        foreach (\$socialCache as \$service => \$details) {
                            // check to see if a field has been assigned

                            if (!empty(\$socialFeatureSettings[\$service][\x27leadFields\x27])
                                && in_array(\$field[\x27alias\x27], \$socialFeatureSettings[\$service][\x27leadFields\x27])
                            ) {
                                // check to see if the data is available
                                \$key = array_search(\$field[\x27alias\x27], \$socialFeatureSettings[\$service][\x27leadFields\x27]);
                                if (isset(\$details[\x27profile\x27][\$key])) {
                                    // Found!!
                                    \$field[\x27value\x27] = \$details[\x27profile\x27][\$key];
                                    \$lead->addUpdatedField(\$alias, \$details[\x27profile\x27][\$key]);
                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        \$lead->setFields(\$fieldValues);
    }

    /**
     * Disassociates a user from leads.
     */
    public function disassociateOwner(\$userId): void
    {
        \$leads = \$this->getRepository()->findByOwner(\$userId);
        foreach (\$leads as \$lead) {
            \$lead->setOwner(null);
            \$this->saveEntity(\$lead);
        }
    }

    /**
     * Get list of entities for autopopulate fields.
     *
     * @return array
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10, \$start = 0)
    {
        \$results    = [];

        switch (\$type) {
            case \x27user\x27:
                \$results = \$this->em->getRepository(User::class)->getUserList(\$filter, \$limit, \$start, [\x27lead\x27 => \x27leads\x27]);
                break;
            case \x27contact\x27:
                \$fetchResults = \$this->getEntities([\x27start\x27 => \$start, \x27limit\x27 => \$limit, \x27filter\x27 => \$filter]);

                \$results = [];

                /** @var Lead \$fetchResult */
                foreach (\$fetchResults as \$fetchResult) {
                    \$results[] = [
                        \x27value\x27 => \$fetchResult->getName() ?: \$fetchResult->getEmail(),
                        \x27id\x27    => \$fetchResult->getId(),
                    ];
                }

                break;
        }

        return \$results;
    }

    /**
     * Obtain an array of users for api lead edits.
     *
     * @return array<mixed>
     */
    public function getOwnerList()
    {
        return \$this->em->getRepository(User::class)->getUserList(\x27\x27, 0);
    }

    /**
     * Obtains a list of leads based off IP.
     *
     * @return array<mixed>
     */
    public function getLeadsByIp(\$ip)
    {
        return \$this->getRepository()->getLeadsByIp(\$ip);
    }

    /**
     * Obtains a list of leads based a list of IDs.
     *
     * @return array<mixed>
     */
    public function getLeadsByIds(array \$ids)
    {
        return \$this->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \x27l.id\x27,
                        \x27expr\x27   => \x27in\x27,
                        \x27value\x27  => \$ids,
                    ],
                ],
            ],
        ]);
    }

    public function canEditContact(Lead \$contact): bool
    {
        return \$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$contact->getPermissionUser());
    }

    /**
     * Gets the details of a lead if not already set.
     *
     * @return array<mixed>
     */
    public function getLeadDetails(\$lead)
    {
        if (\$lead instanceof Lead) {
            \$fields = \$lead->getFields();
            if (!empty(\$fields)) {
                return \$fields;
            }
        }

        \$leadId = (\$lead instanceof Lead) ? \$lead->getId() : (int) \$lead;

        return \$this->getRepository()->getFieldValues(\$leadId);
    }

    /**
     * Reorganizes a field list to be keyed by field\x27s group then alias.
     */
    public function organizeFieldsByGroup(\$fields): array
    {
        \$array = [];

        foreach (\$fields as \$field) {
            if (\$field instanceof LeadField) {
                \$alias = \$field->getAlias();
                if (\$field->isPublished() and \x27Lead\x27 === \$field->getObject()) {
                    \$group                                = \$field->getGroup();
                    \$array[\$group][\$alias][\x27id\x27]          = \$field->getId();
                    \$array[\$group][\$alias][\x27group\x27]       = \$group;
                    \$array[\$group][\$alias][\x27label\x27]       = \$field->getLabel();
                    \$array[\$group][\$alias][\x27alias\x27]       = \$alias;
                    \$array[\$group][\$alias][\x27type\x27]        = \$field->getType();
                    \$array[\$group][\$alias][\x27properties\x27]  = \$field->getProperties();
                }
            } else {
                \$alias = \$field[\x27alias\x27];
                if (\$field[\x27isPublished\x27] and \x27lead\x27 === \$field[\x27object\x27]) {
                    \$group                                = \$field[\x27group\x27];
                    \$array[\$group][\$alias][\x27id\x27]          = \$field[\x27id\x27];
                    \$array[\$group][\$alias][\x27group\x27]       = \$group;
                    \$array[\$group][\$alias][\x27label\x27]       = \$field[\x27label\x27];
                    \$array[\$group][\$alias][\x27alias\x27]       = \$alias;
                    \$array[\$group][\$alias][\x27type\x27]        = \$field[\x27type\x27];
                    \$array[\$group][\$alias][\x27properties\x27]  = \$field[\x27properties\x27] ?? [];
                }
            }
        }

        // make sure each group key is present
        \$groups = [\x27core\x27, \x27social\x27, \x27personal\x27, \x27professional\x27];
        foreach (\$groups as \$g) {
            if (!isset(\$array[\$g])) {
                \$array[\$g] = [];
            }
        }

        return \$array;
    }

    /**
     * Returns flat array for single lead.
     *
     * @return array
     */
    public function getLead(\$leadId)
    {
        return \$this->getRepository()->getLead(\$leadId);
    }

    /**
     * @param bool \$returnWithQueryFields
     *
     * @return array|Lead
     */
    public function checkForDuplicateContact(array \$queryFields, \$returnWithQueryFields = false, \$onlyPubliclyUpdateable = false)
    {
        // Search for lead by request and/or update lead fields if some data were sent in the URL query
        if (empty(\$this->availableLeadFields)) {
            \$filter = [\x27isPublished\x27 => true, \x27object\x27 => \x27lead\x27];

            if (\$onlyPubliclyUpdateable) {
                \$filter[\x27isPubliclyUpdatable\x27] = true;
            }

            \$this->availableLeadFields = \$this->leadFieldModel->getFieldList(
                false,
                false,
                \$filter
            );
        }

        \$lead            = new Lead();
        \$uniqueFields    = \$this->fieldsWithUniqueIdentifier->getFieldsWithUniqueIdentifier();
        \$uniqueFieldData = [];
        \$inQuery         = array_intersect_key(\$queryFields, \$this->availableLeadFields);
        \$values          = \$onlyPubliclyUpdateable ? \$inQuery : \$queryFields;

        // Run values through setFieldValues to clean them first
        \$this->setFieldValues(\$lead, \$values, false, false);
        \$cleanFields = \$lead->getFields();

        foreach (\$inQuery as \$k => \$v) {
            if (empty(\$queryFields[\$k])) {
                unset(\$inQuery[\$k]);
            }
        }

        foreach (\$cleanFields as \$group) {
            foreach (\$group as \$key => \$field) {
                if (array_key_exists(\$key, \$uniqueFields) && !empty(\$field[\x27value\x27])) {
                    \$uniqueFieldData[\$key] = \$field[\x27value\x27];
                }
            }
        }

        // Check for leads using unique identifier
        if (count(\$uniqueFieldData)) {
            \$existingLeads = \$this->getRepository()->getLeadsByUniqueFields(\$uniqueFieldData);

            if (!empty(\$existingLeads)) {
                \$this->logger->debug(\"LEAD: Existing contact ID# {\$existingLeads[0]->getId()} found through query identifiers.\");
                \$lead = \$existingLeads[0];
            }
        }

        return \$returnWithQueryFields ? [\$lead, \$inQuery] : \$lead;
    }

    /**
     * Get a list of segments this lead belongs to.
     *
     * @param bool \$forLists
     * @param bool \$arrayHydration
     * @param bool \$isPublic
     *
     * @return mixed
     */
    public function getLists(Lead \$lead, \$forLists = false, \$arrayHydration = false, \$isPublic = false, \$isPreferenceCenter = false)
    {
        \$repo = \$this->em->getRepository(LeadList::class);

        return \$repo->getLeadLists(\$lead->getId(), \$forLists, \$arrayHydration, \$isPublic, \$isPreferenceCenter);
    }

    /**
     * Get a list of companies this contact belongs to.
     *
     * @return array<mixed>
     */
    public function getCompanies(Lead \$lead)
    {
        \$repo = \$this->em->getRepository(CompanyLead::class);

        return \$repo->getCompaniesByLeadId(\$lead->getId());
    }

    /**
     * Add lead to lists.
     *
     * @param array|Lead|int \$lead
     * @param array|LeadList \$lists
     * @param bool           \$manuallyAdded
     */
    public function addToLists(\$lead, \$lists, \$manuallyAdded = true): void
    {
        \$this->leadListModel->addLead(\$lead, \$lists, \$manuallyAdded);
    }

    /**
     * Remove lead from lists.
     *
     * @param bool \$manuallyRemoved
     */
    public function removeFromLists(\$lead, \$lists, \$manuallyRemoved = true): void
    {
        \$this->leadListModel->removeLead(\$lead, \$lists, \$manuallyRemoved);
    }

    /**
     * Add lead to Stage.
     *
     * @param array|Lead  \$lead
     * @param array|Stage \$stage
     * @param bool        \$manuallyAdded
     *
     * @return \$this
     */
    public function addToStages(\$lead, \$stage, \$manuallyAdded = true)
    {
        if (!\$lead instanceof Lead) {
            \$leadId = (is_array(\$lead) && isset(\$lead[\x27id\x27])) ? \$lead[\x27id\x27] : \$lead;
            \$lead   = \$this->em->getReference(Lead::class, \$leadId);
        }
        \$lead->setStage(\$stage);
        \$lead->stageChangeLogEntry(
            \$stage,
            \$stage->getId().\x27: \x27.\$stage->getName(),
            \$this->translator->trans(\x27mautic.stage.event.added.batch\x27)
        );

        return \$this;
    }

    /**
     * Remove lead from Stage.
     *
     * @param bool \$manuallyRemoved
     *
     * @return \$this
     */
    public function removeFromStages(\$lead, \$stage, \$manuallyRemoved = true)
    {
        \$lead->setStage(null);
        \$lead->stageChangeLogEntry(
            \$stage,
            \$stage->getId().\x27: \x27.\$stage->getName(),
            \$this->translator->trans(\x27mautic.stage.event.removed.batch\x27)
        );

        return \$this;
    }

    /**
     * @param string \$channel
     *
     * @return array<mixed>
     */
    public function getFrequencyRules(Lead \$lead, \$channel = null)
    {
        if (is_array(\$channel)) {
            \$channel = key(\$channel);
        }

        /** @var \\Mautic\\LeadBundle\\Entity\\FrequencyRuleRepository \$frequencyRuleRepo */
        \$frequencyRuleRepo = \$this->em->getRepository(FrequencyRule::class);
        \$frequencyRules    = \$frequencyRuleRepo->getFrequencyRules(\$channel, \$lead->getId());

        if (empty(\$frequencyRules)) {
            return [];
        }

        return \$frequencyRules;
    }

    /**
     * Set frequency rules for lead per channel.
     *
     * @param array<mixed>    \$data
     * @param array<LeadList> \$leadLists
     *
     * @return bool Returns true
     */
    public function setFrequencyRules(Lead \$lead, \$data, \$leadLists, \$persist = true): bool
    {
        // One query to get all the lead\x27s current frequency rules and go ahead and create entities for them
        \$frequencyRules = \$lead->getFrequencyRules()->toArray();
        \$entities       = [];
        \$channels       = \$this->getPreferenceChannels();

        foreach (\$channels as \$ch) {
            if (empty(\$data[\x27lead_channels\x27][\x27preferred_channel\x27])) {
                \$data[\x27lead_channels\x27][\x27preferred_channel\x27] = \$ch;
            }

            \$frequencyRule = \$frequencyRules[\$ch] ?? new FrequencyRule();
            \$frequencyRule->setChannel(\$ch);
            \$frequencyRule->setLead(\$lead);
            \$frequencyRule->setDateAdded(new \\DateTime());

            if (!empty(\$data[\x27lead_channels\x27][\x27frequency_number_\x27.\$ch]) && !empty(\$data[\x27lead_channels\x27][\x27frequency_time_\x27.\$ch])) {
                \$frequencyRule->setFrequencyNumber(\$data[\x27lead_channels\x27][\x27frequency_number_\x27.\$ch]);
                \$frequencyRule->setFrequencyTime(\$data[\x27lead_channels\x27][\x27frequency_time_\x27.\$ch]);
            } else {
                \$frequencyRule->setFrequencyNumber(null);
                \$frequencyRule->setFrequencyTime(null);
            }

            \$frequencyRule->setPauseFromDate(!empty(\$data[\x27lead_channels\x27][\x27contact_pause_start_date_\x27.\$ch]) ? \$data[\x27lead_channels\x27][\x27contact_pause_start_date_\x27.\$ch] : null);
            \$frequencyRule->setPauseToDate(!empty(\$data[\x27lead_channels\x27][\x27contact_pause_end_date_\x27.\$ch]) ? \$data[\x27lead_channels\x27][\x27contact_pause_end_date_\x27.\$ch] : null);

            \$frequencyRule->setLead(\$lead);
            \$frequencyRule->setPreferredChannel(\$data[\x27lead_channels\x27][\x27preferred_channel\x27] === \$ch);

            if (\$persist) {
                \$entities[\$ch] = \$frequencyRule;
            } else {
                \$lead->addFrequencyRule(\$frequencyRule);
            }
        }

        if (!empty(\$entities)) {
            \$this->em->getRepository(FrequencyRule::class)->saveEntities(\$entities);
        }

        foreach (\$data[\x27lead_lists\x27] as \$leadList) {
            if (!isset(\$leadLists[\$leadList])) {
                \$this->addToLists(\$lead, [\$leadList]);
            }
        }
        // Delete lists that were removed
        \$deletedLists = array_diff(array_keys(\$leadLists), \$data[\x27lead_lists\x27]);
        if (!empty(\$deletedLists)) {
            \$this->removeFromLists(\$lead, \$deletedLists);
        }

        if (!empty(\$data[\x27global_categories\x27])) {
            \$this->addToCategory(\$lead, \$data[\x27global_categories\x27]);
        }
        \$leadCategories = \$this->getLeadCategories(\$lead);

        // Update categories relations as removed those are removed.
        \$unsubscribedCategories = array_diff(\$leadCategories, \$data[\x27global_categories\x27]);

        if (!empty(\$unsubscribedCategories)) {
            \$this->unsubscribeCategories(\$unsubscribedCategories);
        }

        // Add non associated categories relations as removed.
        \$nonAssociatedCategories = \$this->getLeadCategoryRepository()->getNonAssociatedCategoryIdsForAContact(\$lead, [\x27global\x27, \x27email\x27]);

        \$unsubscribeNewCategories = array_diff(\$nonAssociatedCategories, \$data[\x27global_categories\x27]);
        if (!empty(\$unsubscribeNewCategories)) {
            \$this->addToCategory(\$lead, \$unsubscribeNewCategories, false);
        }

        // Delete channels that were removed
        \$deleted = array_diff_key(\$frequencyRules, \$entities);
        if (!empty(\$deleted)) {
            \$this->em->getRepository(FrequencyRule::class)->deleteEntities(\$deleted);
        }

        return true;
    }

    /**
     * @param array<int|Category> \$categories
     *
     * @return mixed[]
     */
    public function addToCategory(Lead \$lead, array \$categories, bool \$subscribedFlag = true): array
    {
        \$results = [];
        foreach (\$categories as \$category) {
            if (!\$category instanceof Category) {
                \$category = \$this->categoryModel->getEntity(\$category);
            }

            \$dispatchEvent = false;

            /** @var ?LeadCategory \$leadCategory */
            \$leadCategory = \$this->getLeadCategoryRepository()->findOneBy([\x27lead\x27 => \$lead, \x27category\x27 => \$category]);
            if (is_null(\$leadCategory)) {
                \$dispatchEvent = true;

                \$newLeadCategory = new LeadCategory();
                \$newLeadCategory->setLead(\$lead);
                \$newLeadCategory->setCategory(\$category);
                \$newLeadCategory->setDateAdded(new \\DateTime());
                \$newLeadCategory->setManuallyAdded(\$subscribedFlag);
                \$newLeadCategory->setManuallyRemoved(!\$subscribedFlag);
                \$results[\$category->getId()] = \$newLeadCategory;
            } elseif (true === \$leadCategory->getManuallyRemoved()) {
                \$dispatchEvent = true;

                \$leadCategory->setManuallyAdded(\$subscribedFlag);
                \$leadCategory->setManuallyRemoved(!\$subscribedFlag);
                \$leadCategory->setDateAdded(new \\DateTime());
                \$results[\$category->getId()] = \$leadCategory;
            }

            if (\$dispatchEvent) {
                if (\$this->dispatcher->hasListeners(LeadEvents::LEAD_CATEGORY_CHANGE)) {
                    \$this->dispatcher->dispatch(new CategoryChangeEvent(\$lead, \$category), LeadEvents::LEAD_CATEGORY_CHANGE);
                }
            }
        }

        if (!empty(\$results)) {
            \$this->getLeadCategoryRepository()->saveEntities(\$results);
        }

        return \$results;
    }

    /**
     * @param mixed[] \$categories
     */
    private function unsubscribeCategories(array \$categories): void
    {
        \$unsubscribedCats = [];
        foreach (\$categories as \$key => \$category) {
            /** @var LeadCategory \$category */
            \$category     = \$this->getLeadCategoryRepository()->getEntity(\$key);
            \$category->setManuallyRemoved(true);
            \$category->setManuallyAdded(false);
            \$category->setDateAdded(new \\DateTime());

            \$unsubscribedCats[] = \$category;

            if (\$this->dispatcher->hasListeners(LeadEvents::LEAD_CATEGORY_CHANGE)) {
                \$this->dispatcher->dispatch(new CategoryChangeEvent(\$category->getLead(), \$category->getCategory(), false), LeadEvents::LEAD_CATEGORY_CHANGE);
            }
        }

        if (!empty(\$unsubscribedCats)) {
            \$this->getLeadCategoryRepository()->saveEntities(\$unsubscribedCats);
        }
    }

    public function removeFromCategories(\$categories): void
    {
        \$deleteCats = [];
        if (is_array(\$categories)) {
            foreach (\$categories as \$key => \$category) {
                /** @var LeadCategory \$category */
                \$category     = \$this->getLeadCategoryRepository()->getEntity(\$key);
                \$deleteCats[] = \$category;

                if (\$this->dispatcher->hasListeners(LeadEvents::LEAD_CATEGORY_CHANGE)) {
                    \$this->dispatcher->dispatch(new CategoryChangeEvent(\$category->getLead(), \$category->getCategory(), false), LeadEvents::LEAD_CATEGORY_CHANGE);
                }
            }
        } elseif (\$categories instanceof LeadCategory) {
            \$deleteCats[] = \$categories;

            if (\$this->dispatcher->hasListeners(LeadEvents::LEAD_CATEGORY_CHANGE)) {
                \$this->dispatcher->dispatch(new CategoryChangeEvent(\$categories->getLead(), \$categories->getCategory(), false), LeadEvents::LEAD_CATEGORY_CHANGE);
            }
        }

        if (!empty(\$deleteCats)) {
            \$this->getLeadCategoryRepository()->deleteEntities(\$deleteCats);
        }
    }

    public function getLeadCategories(Lead \$lead): array
    {
        \$leadCategories   = \$this->getLeadCategoryRepository()->getLeadCategories(\$lead);
        \$leadCategoryList = [];
        foreach (\$leadCategories as \$category) {
            \$leadCategoryList[\$category[\x27id\x27]] = \$category[\x27category_id\x27];
        }

        return \$leadCategoryList;
    }

    /**
     * @param string[] \$types
     *
     * @return array<int, int>
     */
    public function getSubscribedAndNewCategoryIds(Lead \$lead, array \$types): array
    {
        return \$this->getLeadCategoryRepository()->getSubscribedAndNewCategoryIds(\$lead, \$types);
    }

    /**
     * @return mixed[]
     */
    public function getUnsubscribedLeadCategoriesIds(Lead \$lead): array
    {
        \$leadCategories   = \$this->getLeadCategoryRepository()->getUnsubscribedLeadCategories(\$lead);
        \$leadCategoryList = [];
        foreach (\$leadCategories as \$category) {
            \$leadCategoryList[\$category[\x27id\x27]] = \$category[\x27category_id\x27];
        }

        return \$leadCategoryList;
    }

    /**
     * @param array<string>                \$fields
     * @param array<mixed>                 \$data
     * @param int|string|null              \$owner
     * @param LeadList|mixed[]|string|null \$list
     * @param string[]|string|null         \$tags
     * @param ?int                         \$importId
     */
    public function import(array \$fields, array \$data, \$owner = null, \$list = null, \$tags = null, bool \$persist = true, ?LeadEventLog \$eventLog = null, \$importId = null, bool \$skipIfExists = false): bool
    {
        \$fields    = array_flip(\$fields);

        // Extract company data and import separately
        // Modifies the data array
        \$company                           = null;
        [\$companyFields, \$companyData]     = \$this->companyModel->extractCompanyDataFromImport(\$fields, \$data);
        \$fieldData                         = \$this->getCleanedFieldData(\$fields, \$data);

        if (array_key_exists(\x27id\x27, \$fieldData)) {
            \$lead = \$this->getEntity(\$fieldData[\x27id\x27]);
        }

        \$lead ??= \$this->checkForDuplicateContact(\$fieldData);
        \$merged = (bool) \$lead->getId();

        if (\$merged) {
            \$granted = \$this->security->hasEntityAccess(
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
                \$lead->getPermissionUser()
            );
        } else {
            \$granted = \$this->security->isGranted(\x27lead:leads:create\x27);
        }

        if (!\$granted) {
            throw new \\Exception(\$this->translator->trans(\x27mautic.lead.import.error.unauthorized\x27, [\x27%username%\x27 => \$this->userHelper->getUser()->getUsername()]));
        }

        if (!empty(\$fields[\x27dateAdded\x27]) && !empty(\$data[\$fields[\x27dateAdded\x27]])) {
            \$dateAdded = new DateTimeHelper(\$data[\$fields[\x27dateAdded\x27]]);
            \$lead->setDateAdded(\$dateAdded->getUtcDateTime());
        }
        unset(\$fieldData[\x27dateAdded\x27]);

        if (!empty(\$fields[\x27dateModified\x27]) && !empty(\$data[\$fields[\x27dateModified\x27]])) {
            \$dateModified = new DateTimeHelper(\$data[\$fields[\x27dateModified\x27]]);
            \$lead->setDateModified(\$dateModified->getUtcDateTime());
        }
        unset(\$fieldData[\x27dateModified\x27]);

        if (!empty(\$fields[\x27lastActive\x27]) && !empty(\$data[\$fields[\x27lastActive\x27]])) {
            \$lastActive = new DateTimeHelper(\$data[\$fields[\x27lastActive\x27]]);
            \$lead->setLastActive(\$lastActive->getUtcDateTime());
        }
        unset(\$fieldData[\x27lastActive\x27]);

        if (!empty(\$fields[\x27dateIdentified\x27]) && !empty(\$data[\$fields[\x27dateIdentified\x27]])) {
            \$dateIdentified = new DateTimeHelper(\$data[\$fields[\x27dateIdentified\x27]]);
            \$lead->setDateIdentified(\$dateIdentified->getUtcDateTime());
        }
        unset(\$fieldData[\x27dateIdentified\x27]);

        if (!empty(\$fields[\x27createdByUser\x27]) && !empty(\$data[\$fields[\x27createdByUser\x27]])) {
            \$userRepo      = \$this->em->getRepository(User::class);
            \$createdByUser = \$userRepo->findByIdentifier(\$data[\$fields[\x27createdByUser\x27]]);
            if (null !== \$createdByUser) {
                \$lead->setCreatedBy(\$createdByUser);
            }
        }
        unset(\$fieldData[\x27createdByUser\x27]);

        if (!empty(\$fields[\x27modifiedByUser\x27]) && !empty(\$data[\$fields[\x27modifiedByUser\x27]])) {
            \$userRepo       = \$this->em->getRepository(User::class);
            \$modifiedByUser = \$userRepo->findByIdentifier(\$data[\$fields[\x27modifiedByUser\x27]]);
            if (null !== \$modifiedByUser) {
                \$lead->setModifiedBy(\$modifiedByUser);
            }
        }
        unset(\$fieldData[\x27modifiedByUser\x27]);

        if (!empty(\$fields[\x27ip\x27]) && !empty(\$data[\$fields[\x27ip\x27]])) {
            \$addresses = explode(\x27,\x27, \$data[\$fields[\x27ip\x27]]);
            foreach (\$addresses as \$address) {
                \$address = trim(\$address);
                if (!\$ipAddress = \$this->ipAddressModel->findOneByIpAddress(\$address)) {
                    \$ipAddress = new IpAddress();
                    \$ipAddress->setIpAddress(\$address);
                }
                \$lead->addIpAddress(\$ipAddress);
            }
        }
        unset(\$fieldData[\x27ip\x27]);

        if (!empty(\$fields[\x27points\x27]) && !empty(\$data[\$fields[\x27points\x27]]) && null === \$lead->getId()) {
            // Add points only for new leads
            \$lead->setPoints(\$data[\$fields[\x27points\x27]]);

            // add a lead point change log
            \$log = new PointsChangeLog();
            \$log->setDelta(\$data[\$fields[\x27points\x27]]);
            \$log->setLead(\$lead);
            \$log->setType(\x27lead\x27);
            \$log->setEventName(\$this->translator->trans(\x27mautic.lead.import.event.name\x27));
            \$log->setActionName(\$this->translator->trans(\x27mautic.lead.import.action.name\x27, [
                \x27%name%\x27 => \$this->userHelper->getUser()->getUserIdentifier(),
            ]));
            \$log->setIpAddress(\$this->ipLookupHelper->getIpAddress());
            \$log->setDateAdded(new \\DateTime());
            \$lead->addPointsChangeLog(\$log);
        }

        if (!empty(\$fields[\x27stage\x27]) && !empty(\$data[\$fields[\x27stage\x27]])) {
            static \$stages = [];
            \$stageName     = \$data[\$fields[\x27stage\x27]];
            if (!array_key_exists(\$stageName, \$stages)) {
                // Set stage for contact
                \$stage = \$this->em->getRepository(Stage::class)->getStageByName(\$stageName);

                if (empty(\$stage)) {
                    \$stage = new Stage();
                    \$stage->setName(\$stageName);
                    \$stages[\$stageName] = \$stage;
                }
            } else {
                \$stage = \$stages[\$stageName];
            }

            \$lead->setStage(\$stage);

            // add a contact stage change log
            \$log = new StagesChangeLog();
            \$log->setStage(\$stage);
            \$log->setEventName(\$stage->getId().\x27:\x27.\$stage->getName());
            \$log->setLead(\$lead);
            \$log->setActionName(
                \$this->translator->trans(
                    \x27mautic.stage.import.action.name\x27,
                    [
                        \x27%name%\x27 => \$this->userHelper->getUser()->getUserIdentifier(),
                    ]
                )
            );
            \$log->setDateAdded(new \\DateTime());
            \$lead->stageChangeLog(\$log);
        }
        unset(\$fieldData[\x27stage\x27]);

        // Set unsubscribe status
        if (!empty(\$fields[\x27doNotEmail\x27]) && isset(\$data[\$fields[\x27doNotEmail\x27]]) && (!empty(\$fields[\x27email\x27]) && !empty(\$data[\$fields[\x27email\x27]]))) {
            \$doNotEmail = filter_var(\$data[\$fields[\x27doNotEmail\x27]], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (null !== \$doNotEmail) {
                \$reason = \$this->translator->trans(\x27mautic.lead.import.by.user\x27, [
                    \x27%user%\x27 => \$this->userHelper->getUser()->getUserIdentifier(),
                ]);

                // The email must be set for successful unsubscribtion
                \$lead->addUpdatedField(\x27email\x27, \$data[\$fields[\x27email\x27]]);
                if (\$doNotEmail) {
                    \$event = new DoNotContactAddEvent(\$lead, \x27email\x27, \$reason, DNC::MANUAL);
                    \$this->dispatcher->dispatch(\$event, DoNotContactAddEvent::ADD_DONOT_CONTACT);
                } else {
                    \$event = new DoNotContactRemoveEvent(\$lead, \x27email\x27);
                    \$this->dispatcher->dispatch(\$event, DoNotContactRemoveEvent::REMOVE_DONOT_CONTACT);
                }
            }
        }

        unset(\$fieldData[\x27doNotEmail\x27]);

        if (!empty(\$fields[\x27ownerusername\x27]) && !empty(\$data[\$fields[\x27ownerusername\x27]])) {
            try {
                \$newOwner = \$this->userProvider->loadUserByIdentifier(\$data[\$fields[\x27ownerusername\x27]]);
                \$lead->setOwner(\$newOwner);
                // reset default import owner if exists owner for contact
                \$owner = null;
            } catch (NonUniqueResultException) {
                // user not found
            }
        }
        unset(\$fieldData[\x27ownerusername\x27]);

        if (!empty(\$fields[\x27tags\x27]) && !empty(\$data[\$fields[\x27tags\x27]])) {
            \$leadTags = explode(\x27|\x27, \$data[\$fields[\x27tags\x27]]);
            \$this->modifyTags(\$lead, \$leadTags, null, false);
        }
        unset(\$fieldData[\x27tags\x27]);

        if (null !== \$owner) {
            \$lead->setOwner(\$this->em->getReference(User::class, \$owner));
        }

        if (null !== \$tags) {
            \$this->modifyTags(\$lead, \$tags, null, false);
        }

        if (empty(\$this->leadFields)) {
            \$this->leadFields = \$this->leadFieldModel->getEntities(
                [
                    \x27filter\x27 => [
                        \x27force\x27 => [
                            [
                                \x27column\x27 => \x27f.isPublished\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => true,
                            ],
                            [
                                \x27column\x27 => \x27f.object\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => \x27lead\x27,
                            ],
                        ],
                    ],
                    \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                    \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
                ]
            );
        }

        \$fieldErrors = [];

        foreach (\$this->leadFields as \$leadField) {
            // Skip If value already exists
            if (\$skipIfExists && !\$lead->isNew() && !\$this->isValueAlreadyExists(\$lead, \$leadField)) {
                unset(\$fieldData[\$leadField[\x27alias\x27]]);
                continue;
            }

            if (\x27company\x27 === \$leadField[\x27alias\x27] && !empty(\$companyData)) {
                \$company = \$this->companyModel->importCompany(array_flip(\$companyFields), \$companyData);
            }

            if (isset(\$fieldData[\$leadField[\x27alias\x27]])) {
                if (\x27NULL\x27 === \$fieldData[\$leadField[\x27alias\x27]]) {
                    \$fieldData[\$leadField[\x27alias\x27]] = null;

                    continue;
                }

                try {
                    \$this->cleanFields(\$fieldData, \$leadField);
                } catch (\\Exception \$exception) {
                    \$fieldErrors[] = \$leadField[\x27alias\x27].\x27: \x27.\$exception->getMessage();
                }

                if (
                    \x27email\x27 === \$leadField[\x27type\x27]
                    && isset(\$fieldData[\$leadField[\x27alias\x27]])
                    && \x27\x27 !== \$fieldData[\$leadField[\x27alias\x27]]
                ) {
                    try {
                        \$this->emailValidator->validate(\$fieldData[\$leadField[\x27alias\x27]], false);
                    } catch (\\Exception \$exception) {
                        \$fieldErrors[] = \$leadField[\x27alias\x27].\x27: \x27.\$exception->getMessage();
                    }
                }

                // Skip if the value is in the CSV row
                continue;
            } elseif (\$lead->isNew() && !empty(\$leadField[\x27defaultValue\x27])) {
                // Fill in the default value if any
                \$fieldData[\$leadField[\x27alias\x27]] = (\x27multiselect\x27 === \$leadField[\x27type\x27]) ? [\$leadField[\x27defaultValue\x27]] : \$leadField[\x27defaultValue\x27];
            }
        }

        if (\$fieldErrors) {
            \$fieldErrors = implode(\"\\n\", \$fieldErrors);

            throw new \\Exception(\$fieldErrors);
        }

        // All clear
        foreach (\$fieldData as \$field => \$value) {
            \$lead->addUpdatedField(\$field, \$value);
        }

        \$lead->imported = true;

        if (\$eventLog) {
            \$action = \$merged ? \x27updated\x27 : \x27inserted\x27;
            \$eventLog->setAction(\$action);
        }

        if (\$persist) {
            \$lead->setManipulator(new LeadManipulator(
                \x27lead\x27,
                \x27import\x27,
                \$importId,
                \$this->userHelper->getUser()->getName()
            ));
            \$this->saveEntity(\$lead);

            if (null !== \$list) {
                \$this->addToLists(\$lead, [\$list]);
            }

            if (null !== \$company) {
                \$this->companyModel->addLeadToCompany(\$company, \$lead);
                \$this->setPrimaryCompany(\$company->getId(), \$lead->getId());
            }

            if (\$eventLog) {
                \$lead->addEventLog(\$eventLog);
            }
        }

        return \$merged;
    }

    /**
     * Update a leads tags.
     *
     * @param bool|false \$removeOrphans
     */
    public function setTags(Lead \$lead, array \$tags, \$removeOrphans = false): void
    {
        /** @var Tag[] \$currentTags */
        \$currentTags  = \$lead->getTags();
        \$leadModified = \$tagsDeleted = false;

        foreach (\$currentTags as \$tag) {
            if (!in_array(\$tag->getId(), \$tags)) {
                // Tag has been removed
                \$lead->removeTag(\$tag);
                \$leadModified = \$tagsDeleted = true;
            } else {
                // Remove tag so that what\x27s left are new tags
                \$key = array_search(\$tag->getId(), \$tags);
                unset(\$tags[\$key]);
            }
        }

        if (!empty(\$tags)) {
            foreach (\$tags as \$tag) {
                if (is_numeric(\$tag)) {
                    // Existing tag being added to this lead
                    \$lead->addTag(
                        \$this->em->getReference(Tag::class, \$tag)
                    );
                } else {
                    \$lead->addTag(
                        \$this->getTagRepository()->getTagByNameOrCreateNewOne(\$tag)
                    );
                }
            }
            \$leadModified = true;
        }

        if (\$leadModified) {
            \$this->saveEntity(\$lead);

            // Delete orphaned tags
            if (\$tagsDeleted && \$removeOrphans) {
                \$this->getTagRepository()->deleteOrphans();
            }
        }
    }

    /**
     * Update a leads UTM tags.
     */
    public function setUtmTags(Lead \$lead, UtmTag \$utmTags): void
    {
        \$lead->setUtmTags(\$utmTags);

        \$this->saveEntity(\$lead);
    }

    /**
     * Add leads UTM tags via API.
     *
     * @param array \$params
     */
    public function addUTMTags(Lead \$lead, \$params): void
    {
        // known \"synonym\" fields expected
        \$synonyms = [\x27useragent\x27  => \x27user_agent\x27,
            \x27remotehost\x27          => \x27remote_host\x27, ];

        // convert \x27query\x27 option to an array if necessary
        if (isset(\$params[\x27query\x27]) && !is_array(\$params[\x27query\x27])) {
            // assume it\x27s a query string; convert it to array
            parse_str(\$params[\x27query\x27], \$queryResult);
            if (!empty(\$queryResult)) {
                \$params[\x27query\x27] = \$queryResult;
            } else {
                // Something wrong with, remove it
                unset(\$params[\x27query\x27]);
            }
        }

        // Fix up known synonym/mismatch field names
        foreach (\$synonyms as \$expected => \$replace) {
            if (array_key_exists(\$expected, \$params) && !isset(\$params[\$replace])) {
                // add expected key name
                \$params[\$replace] = \$params[\$expected];
            }
        }

        // see if active date set, so we can use it
        \$updateLastActive = false;
        \$lastActive       = new \\DateTime();
        // should be: yyyy-mm-ddT00:00:00+00:00
        if (isset(\$params[\x27lastActive\x27])) {
            \$lastActive       = new \\DateTime(\$params[\x27lastActive\x27]);
            \$updateLastActive = true;
        }
        \$params[\x27date_added\x27] = \$lastActive;

        // New utmTag
        \$utmTags = new UtmTag();

        // get available fields and their setter.
        \$fields = \$utmTags->getFieldSetterList();

        // cycle through calling appropriate setter
        foreach (\$fields as \$q => \$setter) {
            if (isset(\$params[\$q])) {
                \$utmTags->\$setter(\$params[\$q]);
            }
        }

        // create device
        if (!empty(\$params[\x27useragent\x27])) {
            \$this->deviceTracker->createDeviceFromUserAgent(\$lead, \$params[\x27useragent\x27]);
        }

        // add the lead
        \$utmTags->setLead(\$lead);
        if (\$updateLastActive) {
            \$lead->setLastActive(\$lastActive);
        }

        \$this->setUtmTags(\$lead, \$utmTags);
    }

    /**
     * Removes a UtmTag set from a Lead.
     *
     * @param int \$utmId
     */
    public function removeUtmTags(Lead \$lead, \$utmId): bool
    {
        /** @var UtmTag \$utmTag */
        foreach (\$lead->getUtmTags() as \$utmTag) {
            if (\$utmTag->getId() === \$utmId) {
                \$lead->removeUtmTagEntry(\$utmTag);
                \$this->saveEntity(\$lead);

                return true;
            }
        }

        return false;
    }

    /**
     * Modify tags with support to remove via a prefixed minus sign.
     *
     * @param bool            \$persist    True if tags modified
     * @param string[]|string \$tags       can be CSV string
     * @param string[]        \$removeTags
     */
    public function modifyTags(Lead \$lead, \$tags, ?array \$removeTags = null, bool \$persist = true): bool
    {
        \$tagsModified = false;
        \$leadTags     = \$lead->getTags();

        if (!\$leadTags->isEmpty()) {
            \$this->logger->debug(\x27CONTACT: Contact currently has tags \x27.implode(\x27, \x27, \$leadTags->getKeys()));
        } else {
            \$this->logger->debug(\x27CONTACT: Contact currently does not have any tags\x27);
        }

        if (!is_array(\$tags)) {
            \$tags = explode(\x27,\x27, \$tags);
        }

        if (empty(\$tags) && empty(\$removeTags)) {
            return false;
        }

        \$this->logger->debug(\x27CONTACT: Adding \x27.implode(\x27, \x27, \$tags).\x27 to contact ID# \x27.\$lead->getId());

        array_walk(\$tags, function (&\$val): void {
            \$val = html_entity_decode(trim(\$val), ENT_QUOTES);
            \$val = InputHelper::_(\$val, \x27string\x27);
        });
        // Remove any tags that became empty after filtering
        \$tags = array_filter(\$tags, fn (\$tag) => strlen(\$tag) > 0);

        // See which tags already exist
        \$foundTags = \$this->getTagRepository()->getTagsByName(\$tags);
        foreach (\$tags as \$tag) {
            if (str_starts_with(\$tag, \x27-\x27)) {
                // Tag to be removed
                \$tag = substr(\$tag, 1);

                if (array_key_exists(\$tag, \$foundTags) && \$leadTags->contains(\$foundTags[\$tag])) {
                    \$tagsModified = true;
                    \$lead->removeTag(\$foundTags[\$tag]);

                    \$this->logger->debug(\x27CONTACT: Removed \x27.\$tag);
                }
            } else {
                \$tagToBeAdded = null;

                if (!array_key_exists(\$tag, \$foundTags)) {
                    \$tagToBeAdded = new Tag(\$tag, false);
                } elseif (!\$leadTags->contains(\$foundTags[\$tag])) {
                    \$tagToBeAdded = \$foundTags[\$tag];
                }

                if (\$tagToBeAdded) {
                    \$lead->addTag(\$tagToBeAdded);
                    \$tagsModified = true;
                    \$this->logger->debug(\x27CONTACT: Added \x27.\$tag);
                }
            }
        }

        if (!empty(\$removeTags)) {
            \$this->logger->debug(\x27CONTACT: Removing \x27.implode(\x27, \x27, \$removeTags).\x27 for contact ID# \x27.\$lead->getId());

            array_walk(\$removeTags, function (&\$val): void {
                \$val = html_entity_decode(trim(\$val), ENT_QUOTES);
                \$val = InputHelper::_(\$val, \x27string\x27);
            });
            // Remove any tags that became empty after filtering
            \$removeTags = array_filter(\$removeTags, fn (\$tag) => strlen(\$tag) > 0);

            // See which tags really exist
            \$foundRemoveTags = \$this->getTagRepository()->getTagsByName(\$removeTags);

            foreach (\$removeTags as \$tag) {
                // Tag to be removed
                if (array_key_exists(\$tag, \$foundRemoveTags) && \$leadTags->contains(\$foundRemoveTags[\$tag])) {
                    \$lead->removeTag(\$foundRemoveTags[\$tag]);
                    \$tagsModified = true;

                    \$this->logger->debug(\x27CONTACT: Removed \x27.\$tag);
                }
            }
        }

        if (\$persist) {
            \$this->saveEntity(\$lead);
        }

        return \$tagsModified;
    }

    /**
     * Modify companies for lead.
     *
     * @param int[] \$companies
     */
    public function modifyCompanies(Lead \$lead, array \$companies): void
    {
        // See which companies belong to the lead already
        \$leadCompanies = \$this->companyModel->getCompanyLeadRepository()->getCompaniesByLeadId(\$lead->getId());

        \$requestedCompanies = new Collection(\$companies);
        \$currentCompanies   = (new Collection(\$leadCompanies))->keyBy(\x27company_id\x27);

        // Add companies that are not in the array of found companies
        \$addCompanies = \$requestedCompanies->reject(
            // Reject if the lead is already in the given company
            fn (\$companyId) => \$currentCompanies->has(\$companyId)
        );
        if (\$addCompanies->count()) {
            \$this->companyModel->addLeadToCompany(\$addCompanies->toArray(), \$lead);
        }

        // Remove companies that are not in the array of given companies
        \$removeCompanies = \$currentCompanies->reject(
            fn (array \$company) =>
                // Reject if the found company is still in the list of companies given
                \$requestedCompanies->contains(\$company[\x27company_id\x27])
        );
        if (\$removeCompanies->count()) {
            \$this->companyModel->removeLeadFromCompany(\$removeCompanies->keys()->toArray(), \$lead);
        }
    }

    /**
     * Get array of available lead tags.
     *
     * @return mixed[]
     */
    public function getTagList(): array
    {
        return \$this->getTagRepository()->getSimpleList(null, [], \x27tag\x27, \x27id\x27);
    }

    /**
     * Get bar chart data of contacts.
     *
     * @param string    \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param \\DateTime \$dateFrom
     * @param \\DateTime \$dateTo
     * @param string    \$dateFormat
     * @param array     \$filter
     * @param bool      \$canViewOthers
     */
    public function getLeadsLineChartData(\$unit, \$dateFrom, \$dateTo, \$dateFormat = null, \$filter = [], \$canViewOthers = true): array
    {
        \$flag        = null;
        \$topLists    = null;
        \$allLeadsT   = \$this->translator->trans(\x27mautic.lead.all.leads\x27);
        \$identifiedT = \$this->translator->trans(\x27mautic.lead.identified\x27);
        \$anonymousT  = \$this->translator->trans(\x27mautic.lead.lead.anonymous\x27);

        if (isset(\$filter[\x27flag\x27])) {
            \$flag = \$filter[\x27flag\x27];
            unset(\$filter[\x27flag\x27]);
        }

        if (!\$canViewOthers) {
            \$filter[\x27owner_id\x27] = \$this->userHelper->getUser()->getId();
        }

        \$chart                              = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query                              = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$anonymousFilter                    = \$filter;
        \$anonymousFilter[\x27date_identified\x27] = [
            \x27expression\x27 => \x27isNull\x27,
        ];
        \$identifiedFilter                    = \$filter;
        \$identifiedFilter[\x27date_identified\x27] = [
            \x27expression\x27 => \x27isNotNull\x27,
        ];

        if (\x27top\x27 == \$flag) {
            \$topLists = \$this->leadListModel->getTopLists(6, \$dateFrom, \$dateTo);
            foreach (\$topLists as \$list) {
                \$filter[\x27leadlist_id\x27] = [
                    \x27value\x27            => \$list[\x27id\x27],
                    \x27list_column_name\x27 => \x27t.id\x27,
                ];
                \$all = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$filter);
                \$chart->setDataset(\$list[\x27name\x27].\x27: \x27.\$allLeadsT, \$all);
            }
        } elseif (\x27topIdentifiedVsAnonymous\x27 == \$flag) {
            \$topLists = \$this->leadListModel->getTopLists(3, \$dateFrom, \$dateTo);
            foreach (\$topLists as \$list) {
                \$anonymousFilter[\x27leadlist_id\x27] = [
                    \x27value\x27            => \$list[\x27id\x27],
                    \x27list_column_name\x27 => \x27t.id\x27,
                ];
                \$identifiedFilter[\x27leadlist_id\x27] = [
                    \x27value\x27            => \$list[\x27id\x27],
                    \x27list_column_name\x27 => \x27t.id\x27,
                ];
                \$identified = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$identifiedFilter);
                \$anonymous  = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$anonymousFilter);
                \$chart->setDataset(\$list[\x27name\x27].\x27: \x27.\$identifiedT, \$identified);
                \$chart->setDataset(\$list[\x27name\x27].\x27: \x27.\$anonymousT, \$anonymous);
            }
        } elseif (\x27identified\x27 == \$flag) {
            \$identified = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$identifiedFilter);
            \$chart->setDataset(\$identifiedT, \$identified);
        } elseif (\x27anonymous\x27 == \$flag) {
            \$anonymous = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$anonymousFilter);
            \$chart->setDataset(\$anonymousT, \$anonymous);
        } elseif (\x27identifiedVsAnonymous\x27 == \$flag) {
            \$identified = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$identifiedFilter);
            \$anonymous  = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$anonymousFilter);
            \$chart->setDataset(\$identifiedT, \$identified);
            \$chart->setDataset(\$anonymousT, \$anonymous);
        } else {
            \$all = \$query->fetchTimeData(\x27leads\x27, \x27date_added\x27, \$filter);
            \$chart->setDataset(\$allLeadsT, \$all);
        }

        return \$chart->render();
    }

    /**
     * Get pie chart data of dwell times.
     *
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     * @param bool   \$canViewOthers
     */
    public function getAnonymousVsIdentifiedPieChartData(\$dateFrom, \$dateTo, \$filters = [], \$canViewOthers = true): array
    {
        \$chart = new PieChart();
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);

        if (!\$canViewOthers) {
            \$filter[\x27owner_id\x27] = \$this->userHelper->getUser()->getId();
        }

        \$identified = \$query->count(\x27leads\x27, \x27date_identified\x27, \x27date_added\x27, \$filters);
        \$all        = \$query->count(\x27leads\x27, \x27id\x27, \x27date_added\x27, \$filters);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.lead.identified\x27), \$identified);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.lead.lead.anonymous\x27), \$all - \$identified);

        return \$chart->render();
    }

    /**
     * Get leads count per country name.
     * Can\x27t use entity, because country is a custom field.
     *
     * @param \\DateTime \$dateFrom
     * @param \\DateTime \$dateTo
     * @param mixed[]   \$filters
     * @param bool      \$canViewOthers
     */
    public function getLeadMapData(\$dateFrom, \$dateTo, \$filters = [], \$canViewOthers = true): array
    {
        if (!\$canViewOthers) {
            \$filter[\x27owner_id\x27] = \$this->userHelper->getUser()->getId();
        }

        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(t.id) as quantity, t.country\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27t\x27)
            ->groupBy(\x27t.country\x27)
            ->where(\$q->expr()->isNotNull(\x27t.country\x27));

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        \$results   = \$q->executeQuery()->fetchAllAssociative();
        \$countries = array_flip(Countries::getNames(\x27en\x27));
        \$mapData   = [];

        // Convert country names to 2-char code
        foreach (\$results as \$leadCountry) {
            if (isset(\$countries[\$leadCountry[\x27country\x27]])) {
                \$mapData[\$countries[\$leadCountry[\x27country\x27]]] = \$leadCountry[\x27quantity\x27];
            }
        }

        return \$mapData;
    }

    /**
     * @param string[] \$aliases
     *
     * @return mixed[]
     *
     * @throws DBALException
     */
    public function getCustomLeadFieldLength(array \$aliases): array
    {
        \$columns = [];
        foreach (\$aliases as \$alias) {
            \$columns[] = sprintf(\x27max(CHAR_LENGTH(`%s`)) `%s`\x27, \$alias, \$alias);
        }

        \$query = \$this->em->getConnection()->createQueryBuilder();
        \$query->select(implode(\x27, \x27, \$columns))
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27);

        return \$query->executeQuery()->fetchAssociative();
    }

    /**
     * Get a list of top (by leads owned) users.
     *
     * @param int    \$limit
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     */
    public function getTopOwners(\$limit = 10, \$dateFrom = null, \$dateTo = null, \$filters = []): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(t.id) AS leads, t.owner_id, u.first_name, u.last_name\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27t\x27)
            ->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = t.owner_id\x27)
            ->where(\$q->expr()->isNotNull(\x27t.owner_id\x27))
            ->orderBy(\x27leads\x27, \x27DESC\x27)
            ->groupBy(\x27t.owner_id, u.first_name, u.last_name\x27)
            ->setMaxResults(\$limit);

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a list of top (by leads owned) users.
     *
     * @param int    \$limit
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     */
    public function getTopCreators(\$limit = 10, \$dateFrom = null, \$dateTo = null, \$filters = []): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(t.id) AS leads, t.created_by, t.created_by_user\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27t\x27)
            ->where(\$q->expr()->isNotNull(\x27t.created_by\x27))
            ->andWhere(\$q->expr()->isNotNull(\x27t.created_by_user\x27))
            ->orderBy(\x27leads\x27, \x27DESC\x27)
            ->groupBy(\x27t.created_by, t.created_by_user\x27)
            ->setMaxResults(\$limit);

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a list of leads in a date range.
     *
     * @param int   \$limit
     * @param array \$filters
     * @param array \$options
     */
    public function getLeadList(\$limit = 10, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$filters = [], \$options = []): array
    {
        if (!empty(\$options[\x27canViewOthers\x27])) {
            \$filter[\x27owner_id\x27] = \$this->userHelper->getUser()->getId();
        }

        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27t.id, t.firstname, t.lastname, t.email, t.date_added, t.date_modified\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27t\x27)
            ->setMaxResults(\$limit);

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        if (empty(\$options[\x27includeAnonymous\x27])) {
            \$q->andWhere(\$q->expr()->isNotNull(\x27t.date_identified\x27));
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$results as &\$result) {
            if (\$result[\x27firstname\x27] || \$result[\x27lastname\x27]) {
                \$result[\x27name\x27] = trim(\$result[\x27firstname\x27].\x27 \x27.\$result[\x27lastname\x27]);
            } elseif (\$result[\x27email\x27]) {
                \$result[\x27name\x27] = \$result[\x27email\x27];
            } else {
                \$result[\x27name\x27] = \x27anonymous\x27;
            }
            unset(\$result[\x27firstname\x27]);
            unset(\$result[\x27lastname\x27]);
            unset(\$result[\x27email\x27]);
        }

        return \$results;
    }

    /**
     * @param array<mixed, mixed>|null \$filters
     */
    public function getEngagements(?Lead \$lead = null, ?array \$filters = null, ?array \$orderBy = null, int \$page = 1, int \$limit = 25, bool \$forTimeline = true): array
    {
        \$event = \$this->dispatcher->dispatch(
            new LeadTimelineEvent(\$lead, \$filters, \$orderBy, \$page, \$limit, \$forTimeline, \$this->coreParametersHelper->get(\x27site_url\x27)),
            LeadEvents::TIMELINE_ON_GENERATE
        );

        \$payload = [
            \x27events\x27   => \$event->getEvents(),
            \x27filters\x27  => \$filters,
            \x27order\x27    => \$orderBy,
            \x27types\x27    => \$event->getEventTypes(),
            \x27total\x27    => \$event->getEventCounter()[\x27total\x27],
            \x27page\x27     => \$page,
            \x27limit\x27    => \$limit,
            \x27maxPages\x27 => \$event->getMaxPage(),
        ];

        return (\$forTimeline) ? \$payload : [\$payload, \$event->getSerializerGroups()];
    }

    /**
     * @return array
     */
    public function getEngagementTypes()
    {
        \$event = new LeadTimelineEvent();
        \$event->fetchTypesOnly();

        \$this->dispatcher->dispatch(\$event, LeadEvents::TIMELINE_ON_GENERATE);

        return \$event->getEventTypes();
    }

    /**
     * Get engagement counts by time unit.
     *
     * @param string \$unit
     */
    public function getEngagementCount(Lead \$lead, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$unit = \x27m\x27, ?ChartQuery \$chartQuery = null): array
    {
        \$event = new LeadTimelineEvent(\$lead);
        \$event->setCountOnly(\$dateFrom, \$dateTo, \$unit, \$chartQuery);

        \$this->dispatcher->dispatch(\$event, LeadEvents::TIMELINE_ON_GENERATE);

        return \$event->getEventCounter();
    }

    public function addToCompany(Lead \$lead, \$company): bool
    {
        // check if lead is in company already
        if (!\$company instanceof Company) {
            \$company = \$this->companyModel->getEntity(\$company);
        }

        // company does not exist anymore
        if (null === \$company) {
            return false;
        }

        \$companyLead = \$this->companyModel->getCompanyLeadRepository()->getCompaniesByLeadId(\$lead->getId(), \$company->getId());

        if (empty(\$companyLead)) {
            \$this->companyModel->addLeadToCompany(\$company, \$lead);

            return true;
        }

        return false;
    }

    /**
     * Get contact channels.
     */
    public function getContactChannels(Lead \$lead): array
    {
        \$allChannels = \$this->getPreferenceChannels();

        \$channels = [];
        foreach (\$allChannels as \$channel) {
            if (DNC::IS_CONTACTABLE === \$this->isContactable(\$lead, \$channel)) {
                \$channels[\$channel] = \$channel;
            }
        }

        return \$channels;
    }

    /**
     * Get contact channels.
     */
    public function getDoNotContactChannels(Lead \$lead): array
    {
        \$allChannels = \$this->getPreferenceChannels();

        \$channels = [];
        foreach (\$allChannels as \$channel) {
            if (DNC::IS_CONTACTABLE !== \$this->isContactable(\$lead, \$channel)) {
                \$channels[\$channel] = \$channel;
            }
        }

        return \$channels;
    }

    public function getPreferenceChannels(): array
    {
        return \$this->channelListHelper->getFeatureChannels(self::CHANNEL_FEATURE, true);
    }

    /**
     * @return array
     */
    public function getPreferredChannel(Lead \$lead)
    {
        \$preferredChannel = \$this->getFrequencyRuleRepository()->getPreferredChannel(\$lead->getId());
        if (!empty(\$preferredChannel)) {
            return \$preferredChannel[0];
        }

        return [];
    }

    /**
     * @return mixed[]
     */
    public function setPrimaryCompany(\$companyId, \$leadId)
    {
        \$companyArray      = [];
        \$oldPrimaryCompany = \$newPrimaryCompany = false;

        \$lead = \$this->getEntity(\$leadId);

        \$companyLeads = \$this->companyModel->getCompanyLeadRepository()->getEntitiesByLead(\$lead);

        /** @var CompanyLead \$companyLead */
        foreach (\$companyLeads as \$companyLead) {
            \$company = \$companyLead->getCompany();

            if (\$companyLead) {
                if (\$companyLead->getPrimary() && !\$oldPrimaryCompany) {
                    \$oldPrimaryCompany = \$companyLead->getCompany()->getId();
                }
                if (\$company->getId() === (int) \$companyId) {
                    \$companyLead->setPrimary(true);
                    \$newPrimaryCompany = \$companyId;
                    \$lead->addUpdatedField(\x27company\x27, \$company->getName());
                } else {
                    \$companyLead->setPrimary(false);
                }
                \$companyArray[] = \$companyLead;
            }
        }

        if (!\$newPrimaryCompany) {
            \$latestCompany = \$this->companyModel->getCompanyLeadRepository()->getLatestCompanyForLead(\$leadId);
            if (!empty(\$latestCompany)) {
                \$lead->addUpdatedField(\x27company\x27, \$latestCompany[\x27companyname\x27])
                    ->setDateModified(new \\DateTime());
            }
        }

        if (!empty(\$companyArray)) {
            \$this->em->getRepository(Lead::class)->saveEntity(\$lead);
            \$this->companyModel->getCompanyLeadRepository()->saveEntities(\$companyArray, false);
        }

        // Clear CompanyLead entities from Doctrine memory
        \$this->companyModel->getCompanyLeadRepository()->detachEntities(\$companyLeads);

        return [\x27oldPrimary\x27 => \$oldPrimaryCompany, \x27newPrimary\x27 => \$companyId];
    }

    public function scoreContactsCompany(Lead \$lead, \$score): bool
    {
        \$success          = false;
        \$entities         = [];
        \$contactCompanies = \$this->companyModel->getCompanyLeadRepository()->getCompaniesByLeadId(\$lead->getId());

        foreach (\$contactCompanies as \$contactCompany) {
            \$company  = \$this->companyModel->getEntity(\$contactCompany[\x27company_id\x27]);
            \$oldScore = \$company->getScore();
            \$newScore = \$score + \$oldScore;
            \$company->setScore(\$newScore);
            \$entities[] = \$company;
            \$success    = true;
        }

        if (!empty(\$entities)) {
            \$this->companyModel->getRepository()->saveEntities(\$entities);
        }

        return \$success;
    }

    public function updateLeadOwner(Lead \$lead, \$ownerId): void
    {
        \$owner = \$this->em->getReference(User::class, \$ownerId);
        \$lead->setOwner(\$owner);

        parent::saveEntity(\$lead);
    }

    private function processManipulator(Lead \$lead): void
    {
        if (\$lead->isNewlyCreated() || \$lead->wasAnonymous()) {
            // Only store an entry once for created and once for identified, not every time the lead is saved
            \$manipulator = \$lead->getManipulator();
            if (null !== \$manipulator && !\$manipulator->wasLogged()) {
                \$manipulationLog = new LeadEventLog();
                \$manipulationLog->setLead(\$lead)
                    ->setBundle(\$manipulator->getBundleName())
                    ->setObject(\$manipulator->getObjectName())
                    ->setObjectId(\$manipulator->getObjectId());
                if (\$lead->isAnonymous()) {
                    \$manipulationLog->setAction(\x27created_contact\x27);
                } else {
                    \$manipulationLog->setAction(\x27identified_contact\x27);
                }
                \$description = \$manipulator->getObjectDescription();
                \$manipulationLog->setProperties([\x27object_description\x27 => \$description]);

                \$lead->addEventLog(\$manipulationLog);
                \$manipulator->setAsLogged();
            }
        }
    }

    /**
     * @param bool \$persist
     */
    protected function createNewContact(IpAddress \$ip, \$persist = true): Lead
    {
        // let\x27s create a lead
        \$lead = new Lead();
        \$lead->addIpAddress(\$ip);
        \$lead->setNewlyCreated(true);

        if (\$persist && !defined(\x27MAUTIC_NON_TRACKABLE_REQUEST\x27)) {
            // Set to prevent loops
            \$this->contactTracker->setTrackedContact(\$lead);

            // Note ignoring a lead manipulator object here on purpose to not falsely record entries
            \$this->saveEntity(\$lead, false);

            \$fields = \$this->getLeadDetails(\$lead);
            \$lead->setFields(\$fields);
        }

        if (\$leadId = \$lead->getId()) {
            \$this->logger->debug(\"LEAD: New lead created with ID# \$leadId.\");
        }

        return \$lead;
    }

    /**
     * @deprecated 2.12.0 to be removed in 3.0; use Mautic\\LeadBundle\\Model\\DoNotContact instead
     *
     * @param string \$channel
     *
     * @return int
     *
     * @see DNC This method can return boolean false, so be
     *                                             sure to always compare the return value against
     *                                             the class constants of DoNotContact
     */
    public function isContactable(Lead \$lead, \$channel)
    {
        if (is_array(\$channel)) {
            \$channel = key(\$channel);
        }

        /** @var \\Mautic\\LeadBundle\\Entity\\DoNotContactRepository \$dncRepo */
        \$dncRepo = \$this->em->getRepository(DNC::class);

        \$dncEntries = \$dncRepo->getEntriesByLeadAndChannel(\$lead, \$channel);

        // If the lead has no entries in the DNC table, we\x27re good to go
        if (empty(\$dncEntries)) {
            return DNC::IS_CONTACTABLE;
        }

        foreach (\$dncEntries as \$dnc) {
            if (DNC::IS_CONTACTABLE !== \$dnc->getReason()) {
                return \$dnc->getReason();
            }
        }

        return DNC::IS_CONTACTABLE;
    }

    public function getAvailableLeadFields(): array
    {
        return \$this->availableLeadFields;
    }

    /**
     * @return array<string, int|float>
     */
    public function getLeadEmailStats(Lead \$lead): array
    {
        /** @var StatRepository \$statRepository */
        \$statRepository = \$this->em->getRepository(Stat::class);

        return \$statRepository->getStatsSummaryForContacts([\$lead->getId()])[\$lead->getId()];
    }

    public function removeTagFromLead(int \$leadId, int \$tagId): void
    {
        \$lead = \$this->getEntity(\$leadId);
        \$tag  = \$this->getTagRepository()->find(\$tagId);

        if (\$lead && \$tag) {
            \$lead->removeTag(\$tag);
            \$this->saveEntity(\$lead);
        }
    }

    /**
     * @param mixed[] \$args
     *
     * @return int[]
     */
    private function getContactIdsFromArgs(array \$args): array
    {
        if (empty(\$args[\x27filter\x27][\x27force\x27]) || !is_array(\$args[\x27filter\x27][\x27force\x27])) {
            return [];
        }
        \$idFilters = array_values(array_filter(
            \$args[\x27filter\x27][\x27force\x27],
            fn (\$filter) => is_array(\$filter) && isset(\$filter[\x27column\x27]) && \x27l.id\x27 === \$filter[\x27column\x27]
        ));

        if (isset(\$idFilters[0][\x27value\x27]) && is_array(\$idFilters[0][\x27value\x27])) {
            return \$idFilters[0][\x27value\x27];
        }

        return [];
    }

    /**
     * @param array<mixed>|null \$fields
     */
    private function validateSelectFields(Lead \$entity, ?array \$fields): void
    {
        if (is_null(\$fields)) {
            return;
        }
        foreach (\$fields as \$group => \$groupFields) {
            foreach (\$groupFields as \$field) {
                if (!is_array(\$field)) {
                    return;
                } elseif (\x27select\x27 !== \$field[\x27type\x27]) {
                    continue;
                }
                \$allowedValues = is_array(\$field[\x27properties\x27])
                    ? \$field[\x27properties\x27]
                    : unserialize(\$field[\x27properties\x27]);

                \$flattenedAllowedValues = array_map(fn (\$item): string => html_entity_decode(\$item[\x27value\x27], ENT_QUOTES), \$allowedValues[\x27list\x27]);

                \$fieldValue = \$entity->getFieldValue(\$field[\x27alias\x27], \$group);
                if (!empty(\$allowedValues[\x27list\x27]) && !in_array(\$fieldValue, \$flattenedAllowedValues)) {
                    // if the set value of the field is not present allowed values array,
                    // update the field value to null
                    \$entity->addUpdatedField(\$field[\x27alias\x27], null);
                }
            }
        }
    }

    /**
     * @param array<mixed> \$fields
     * @param array<mixed> \$data
     *
     * @return array<mixed>
     */
    private function getCleanedFieldData(array \$fields, array \$data): array
    {
        \$fieldData = [];
        foreach (\$fields as \$leadField => \$importField) {
            // Prevent overwriting existing data with empty data
            if (array_key_exists(\$importField, \$data) && !is_null(\$data[\$importField]) && \x27\x27 != \$data[\$importField]) {
                \$fieldEntity = \$this->leadFieldModel->getEntityByAlias(\$leadField);

                \$fieldData[\$leadField] = InputHelper::_(
                    \$data[\$importField],
                    \$fieldEntity instanceof LeadField && \x27html\x27 === \$fieldEntity->getType() ? \x27html\x27 : \x27string\x27
                );
            }
        }

        return \$fieldData;
    }

    /**
     * @param array<mixed> \$leadField
     */
    private function isValueAlreadyExists(?Lead \$lead, array \$leadField): bool
    {
        \$leadFieldValue = \$lead->getFieldValue(\$leadField[\x27alias\x27]);

        if (CustomFieldValueHelper::TYPE_BOOLEAN === \$leadField[\x27type\x27]) {
            return is_null(\$leadFieldValue);
        }

        return empty(\$leadFieldValue);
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
        return "@bundles/LeadBundle/Model/LeadModel.php";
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
        return new Source("", "@bundles/LeadBundle/Model/LeadModel.php", "/var/www/html/mautic/app/bundles/LeadBundle/Model/LeadModel.php");
    }
}
