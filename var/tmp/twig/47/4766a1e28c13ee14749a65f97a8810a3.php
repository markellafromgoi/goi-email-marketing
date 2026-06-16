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

/* @bundles/CampaignBundle/EventListener/CampaignImportExportSubscriber.php */
class __TwigTemplate_fb64f3708f9586283df45f4054d4755c extends Template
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

namespace Mautic\\CampaignBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Event\\CampaignEvent;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PointBundle\\Entity\\Group;
use Mautic\\UserBundle\\Model\\UserModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class CampaignImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private CampaignModel \$campaignModel,
        private UserModel \$userModel,
        private EntityManagerInterface \$entityManager,
        private EventDispatcherInterface \$dispatcher,
        private LoggerInterface \$logger,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onCampaignExport\x27, 0],
            EntityImportEvent::class        => [\x27onCampaignImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onCampaignExport(EntityExportEvent \$event): void
    {
        if (Campaign::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$campaignId   = \$event->getEntityId();
        \$campaignData = \$this->fetchCampaignData(\$campaignId);

        if (!\$campaignData) {
            \$this->logger->warning(\"Campaign data not found for ID: \$campaignId\");

            return;
        }

        \$event->addEntity(Campaign::ENTITY_NAME, \$campaignData);
        \$this->logAction(\x27export\x27, \$campaignId, []);

        \$campaignEvent = new EntityExportEvent(Event::ENTITY_NAME, \$campaignId);
        \$campaignEvent = \$this->dispatcher->dispatch(\$campaignEvent);
        \$event->addEntities(\$campaignEvent->getEntities());
        \$event->addDependencies(\$campaignEvent->getDependencies());

        \$this->exportRelatedEntities(\$event, \$campaignId);
        \$event->addEntity(\x27dependencies\x27, \$event->getDependencies());
    }

    public function onCampaignImport(EntityImportEvent \$event): void
    {
        if (Campaign::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$userId   = \$event->getUserId();
        \$userName = \$this->getUserName(\$userId);

        \$entityData = \$event->getEntityData();
        if (!\$entityData) {
            \$this->logger->warning(\x27No entity data provided for import.\x27);
            \$event->setStatus(EntityImportEvent::ERRORS, [\x27message\x27 => \x27No entity data provided.\x27]);

            return;
        }

        \$this->importCampaigns(\$event, \$entityData, \$userName);
        \$this->importDependentEntities(\$event, \$entityData, \$userId);
    }

    /**
     * @return array<string, mixed>
     */
    private function fetchCampaignData(int \$campaignId): array
    {
        \$campaign = \$this->campaignModel->getEntity(\$campaignId);
        if (!\$campaign) {
            \$this->logger->warning(\"Campaign not found for ID: \$campaignId\");

            return [];
        }

        return [
            \x27id\x27              => \$campaign->getId(),
            \x27name\x27            => \$campaign->getName(),
            \x27description\x27     => \$campaign->getDescription(),
            \x27is_published\x27    => \$campaign->getIsPublished(),
            \x27canvas_settings\x27 => \$campaign->getCanvasSettings(),
            \x27uuid\x27            => \$campaign->getUuid(),
        ];
    }

    private function exportRelatedEntities(EntityExportEvent \$event, int \$campaignId): void
    {
        \$campaignSources = \$this->campaignModel->getLeadSources(\$campaignId);

        foreach (\$campaignSources as \$entityName => \$entities) {
            foreach (\$entities as \$entityId => \$label) {
                \$this->dispatchAndAddEntity(\$event, \$entityName, (int) \$entityId, [
                    Campaign::ENTITY_NAME => \$campaignId,
                    \$entityName           => (int) \$entityId,
                ]);
            }
        }
    }

    /**
     * @param array<string, int> \$dependency
     */
    private function dispatchAndAddEntity(EntityExportEvent \$event, string \$type, int \$entityId, array \$dependency): void
    {
        \$entityEvent = new EntityExportEvent(\$type, \$entityId);
        \$entityEvent = \$this->dispatcher->dispatch(\$entityEvent);

        \$eventData = \$event->getEntities();
        \$event->addDependencies(\$entityEvent->getDependencies());

        foreach (\$entityEvent->getEntities() as \$key => \$values) {
            if (!isset(\$eventData[\$key])) {
                \$event->addEntities(\$entityEvent->getEntities());
            } else {
                \$existingIds = array_column(\$values, \x27id\x27);

                foreach (\$eventData[\$key] as \$dataValue) {
                    if (!in_array(\$dataValue[\x27id\x27], \$existingIds)) {
                        \$values[] = \$dataValue;
                    }
                }

                \$event->addEntities([\$key => \$values]);
            }
        }
        \$event->addDependencyEntity(\$type, \$dependency);
    }

    /**
     * Import Campaigns and track progress.
     *
     * @param array<string, array<string, mixed>> \$entityData
     */
    private function importCampaigns(EntityImportEvent \$event, array \$entityData, string \$user): void
    {
        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];
        \$allowedTags = [\x27p\x27, \x27b\x27, \x27strong\x27, \x27i\x27, \x27em\x27, \x27u\x27, \x27ul\x27, \x27ol\x27, \x27li\x27, \x27br\x27, \x27span\x27, \x27h1\x27, \x27h2\x27, \x27h3\x27, \x27h4\x27, \x27h5\x27, \x27h6\x27];

        foreach (\$entityData[Campaign::ENTITY_NAME] as \$campaignData) {
            \$object = \$this->entityManager->getRepository(Campaign::class)->findOneBy([\x27uuid\x27 => \$campaignData[\x27uuid\x27]]);
            \$isNew  = !\$object;

            \$object ??= new Campaign();
            \$isNew && \$object->setDateAdded(new \\DateTime());
            \$object->setUuid(\$campaignData[\x27uuid\x27]);
            \$object->setDateModified(new \\DateTime());

            if (\$isNew) {
                \$object->setCreatedByUser(\$user);
            } else {
                \$object->setModifiedByUser(\$user);
            }

            \$object->setName(InputHelper::stripTags(\$campaignData[\x27name\x27] ?? \x27\x27, \$allowedTags));
            \$object->setDescription(InputHelper::stripTags(\$campaignData[\x27description\x27] ?? \x27\x27, \$allowedTags));
            \$object->setIsPublished(false);
            \$object->setCanvasSettings(\$campaignData[\x27canvas_settings\x27] ?? \x27\x27);

            \$this->campaignModel->saveEntity(\$object);

            \$event->addEntityIdMap((int) \$campaignData[\x27id\x27], \$object->getId());
            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$object->getName();
            \$stats[\$status][\x27ids\x27][]   = \$object->getId();
            ++\$stats[\$status][\x27count\x27];

            \$campaignEvent = new CampaignEvent(\$object, \$isNew);
            \$this->dispatcher->dispatch(\$campaignEvent);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Campaign::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            Campaign::ENTITY_NAME,
            Campaign::class,
            \x27name\x27,
            \$this->entityManager
        );
    }

    /**
     * Import Dependent Entities Dynamically and Track Progress.
     *
     * @param array<string, mixed> \$entityData
     */
    private function importDependentEntities(EntityImportEvent \$event, array \$entityData, ?int \$userId): void
    {
        \$this->updateDependencies(\$entityData[\x27dependencies\x27], \$event->getEntityIdMap(), Campaign::ENTITY_NAME);

        foreach (\$entityData as \$entity => \$data) {
            if (in_array(\$entity, [\x27dependencies\x27, Campaign::ENTITY_NAME, Email::ENTITY_NAME, Event::ENTITY_NAME, Action::ENTITY_NAME, Field::ENTITY_NAME], true)) {
                continue;
            }
            \$subEvent = new EntityImportEvent(\$entity, \$data, \$userId);
            \$subEvent = \$this->dispatcher->dispatch(\$subEvent);
            \$this->mergeStatus(\$event, \$subEvent);

            \$this->logger->info(\x27Imported dependent entity: \x27.\$entity, [\x27entityIdMap\x27 => \$subEvent->getEntityIdMap()]);

            \$this->updateDependencies(\$entityData[\x27dependencies\x27], \$subEvent->getEntityIdMap(), \$entity);
        }

        foreach ([Field::ENTITY_NAME, Action::ENTITY_NAME] as \$entity) {
            if (!isset(\$entityData[\$entity])) {
                continue;
            }
            \$this->updateFormRelatedData(\$entityData, \$entityData[\x27dependencies\x27], \$entity);

            \$subEvent = new EntityImportEvent(\$entity, \$entityData[\$entity], \$userId);
            \$subEvent = \$this->dispatcher->dispatch(\$subEvent);
            \$this->mergeStatus(\$event, \$subEvent);

            \$this->logger->info(\x27Imported dependent entity: \x27.\$entity, [\x27entityIdMap\x27 => \$subEvent->getEntityIdMap()]);

            \$this->updateDependencies(\$entityData[\x27dependencies\x27], \$subEvent->getEntityIdMap(), \$entity);
        }

        if (isset(\$entityData[Email::ENTITY_NAME])) {
            \$this->updateEmails(\$entityData, \$entityData[\x27dependencies\x27]);

            \$emailEvent = new EntityImportEvent(Email::ENTITY_NAME, \$entityData[Email::ENTITY_NAME], \$userId);
            \$emailEvent = \$this->dispatcher->dispatch(\$emailEvent);
            \$this->mergeStatus(\$event, \$emailEvent);

            \$this->logger->info(\x27Imported dependent entity: \x27.Email::ENTITY_NAME, [\x27entityIdMap\x27 => \$emailEvent->getEntityIdMap()]);

            \$this->updateDependencies(\$entityData[\x27dependencies\x27], \$emailEvent->getEntityIdMap(), Email::ENTITY_NAME);
        }

        \$this->processDependencies(\$entityData[\x27dependencies\x27]);
        if (isset(\$entityData[Event::ENTITY_NAME])) {
            \$this->updateEvents(\$entityData, \$entityData[\x27dependencies\x27]);

            \$campaignEvent  = new EntityImportEvent(Event::ENTITY_NAME, \$entityData[Event::ENTITY_NAME], \$userId);
            \$campaignEvent  = \$this->dispatcher->dispatch(\$campaignEvent);
            \$this->mergeStatus(\$event, \$campaignEvent);

            \$this->updateCampaignCanvasSettings(\$entityData, \$campaignEvent->getEntityIdMap(), \$event->getEntityIdMap());
        }

        \$this->logger->info(\x27Final entity ID map after import: \x27, [\x27entityIdMap\x27 => \$event->getEntityIdMap()]);
    }

    private function mergeStatus(EntityImportEvent \$mainEvent, EntityImportEvent \$subEvent): void
    {
        \$subStatus = \$subEvent->getStatus();

        foreach ([EntityImportEvent::NEW, EntityImportEvent::UPDATE, EntityImportEvent::ERRORS] as \$type) {
            if (!isset(\$subStatus[\$type])) {
                continue;
            }

            \$mainStatus = \$mainEvent->getStatus();

            foreach (\$subStatus[\$type] as \$entityName => \$statusData) {
                if (!isset(\$mainStatus[\$type][\$entityName])) {
                    \$mainStatus[\$type][\$entityName] = [
                        \x27names\x27 => [],
                        \x27ids\x27   => [],
                        \x27count\x27 => 0,
                    ];
                }

                \$mainStatus[\$type][\$entityName][\x27names\x27] = array_merge(
                    \$mainStatus[\$type][\$entityName][\x27names\x27],
                    \$statusData[\x27names\x27] ?? []
                );
                \$mainStatus[\$type][\$entityName][\x27ids\x27] = array_merge(
                    \$mainStatus[\$type][\$entityName][\x27ids\x27],
                    \$statusData[\x27ids\x27] ?? []
                );
                \$mainStatus[\$type][\$entityName][\x27count\x27] += \$statusData[\x27count\x27] ?? 0;
            }

            \$mainEvent->setStatus(\$type, \$mainStatus[\$type]);
        }
    }

    private function getUserName(?int \$userId): string
    {
        if (!\$userId) {
            return \x27\x27;
        }

        \$user = \$this->userModel->getEntity(\$userId);
        if (!\$user) {
            \$this->logger->warning(\"User ID \$userId not found. Campaigns will not have a created_by_user field set.\");

            return \x27\x27;
        }

        return \$user->getFirstName().\x27 \x27.\$user->getLastName();
    }

    /**
     * @param array<string, mixed> \$data
     * @param array<int, int>      \$eventIdMap
     * @param array<int, int>      \$campaignIdMap
     */
    private function updateCampaignCanvasSettings(array &\$data, array \$eventIdMap, array \$campaignIdMap): void
    {
        foreach (\$data[Campaign::ENTITY_NAME] as &\$campaignData) {
            if (!empty(\$campaignData[\x27canvas_settings\x27])) {
                \$canvasSettings = &\$campaignData[\x27canvas_settings\x27];

                \$this->updateCanvasNodes(\$canvasSettings, \$eventIdMap);
                \$this->updateCanvasConnections(\$canvasSettings, \$eventIdMap);
            }
        }
        unset(\$campaignData);

        \$this->persistUpdatedCanvasSettings(\$data, \$campaignIdMap);
    }

    /**
     * @param array<string, mixed> \$canvasSettings
     * @param array<int, int>      \$eventIdMap
     */
    private function updateCanvasNodes(array &\$canvasSettings, array \$eventIdMap): void
    {
        if (!isset(\$canvasSettings[\x27nodes\x27])) {
            return;
        }

        foreach (\$canvasSettings[\x27nodes\x27] as &\$node) {
            if (isset(\$node[\x27id\x27]) && isset(\$eventIdMap[\$node[\x27id\x27]])) {
                \$node[\x27id\x27] = \$eventIdMap[\$node[\x27id\x27]];
            }
        }
        unset(\$node);
    }

    /**
     * @param array<string, mixed> \$canvasSettings
     * @param array<int, int>      \$eventIdMap
     */
    private function updateCanvasConnections(array &\$canvasSettings, array \$eventIdMap): void
    {
        if (!isset(\$canvasSettings[\x27connections\x27])) {
            return;
        }

        foreach (\$canvasSettings[\x27connections\x27] as &\$connection) {
            if (isset(\$connection[\x27sourceId\x27]) && isset(\$eventIdMap[\$connection[\x27sourceId\x27]])) {
                \$connection[\x27sourceId\x27] = \$eventIdMap[\$connection[\x27sourceId\x27]];
            }
            if (isset(\$connection[\x27targetId\x27]) && isset(\$eventIdMap[\$connection[\x27targetId\x27]])) {
                \$connection[\x27targetId\x27] = \$eventIdMap[\$connection[\x27targetId\x27]];
            }
        }
        unset(\$connection);
    }

    /**
     * @param array<string, mixed> \$data
     * @param array<int, int>      \$campaignIdMap
     */
    private function persistUpdatedCanvasSettings(array &\$data, array \$campaignIdMap): void
    {
        foreach (\$data[Campaign::ENTITY_NAME] as \$campaignData) {
            \$campaign = \$this->entityManager->getRepository(Campaign::class)->find(\$campaignIdMap[\$campaignData[\x27id\x27]] ?? null);

            if (\$campaign) {
                \$campaign->setCanvasSettings(\$campaignData[\x27canvas_settings\x27] ?? \x27\x27);
                \$this->entityManager->persist(\$campaign);
                \$this->entityManager->flush();
            }
        }
    }

    /**
     * @param array<int, array<string, mixed>>     \$dependencies
     * @param array<int, array<string, mixed>|int> \$idMap
     */
    private function updateDependencies(array &\$dependencies, array \$idMap, string \$key): void
    {
        foreach (\$dependencies as &\$dependencyGroup) {
            foreach (\$dependencyGroup as &\$items) {
                foreach (\$items as &\$dependency) {
                    if (isset(\$dependency[\$key])) {
                        // If the value is an array, update each element inside it
                        if (is_array(\$dependency[\$key])) {
                            foreach (\$dependency[\$key] as &\$subKey) {
                                if (isset(\$idMap[\$subKey])) {
                                    \$subKey = \$idMap[\$subKey];
                                }
                            }
                            unset(\$subKey);
                        } else {
                            // If it\x27s a single value, update it normally
                            if (isset(\$idMap[\$dependency[\$key]])) {
                                \$dependency[\$key] = \$idMap[\$dependency[\$key]];
                            }
                        }
                    }
                }
                unset(\$dependency);
            }
            unset(\$items);
        }
        unset(\$dependencyGroup);
    }

    /**
     * @param array<int, array<string, mixed>> \$dependencies
     */
    private function processDependencies(array \$dependencies): void
    {
        foreach (\$dependencies as &\$dependencyGroup) {
            foreach (\$dependencyGroup as \$key => \$items) {
                if (Form::ENTITY_NAME === \$key) {
                    foreach (\$items as &\$dependency) {
                        if (isset(\$dependency[Campaign::ENTITY_NAME])) {
                            \$this->insertCampaignFormXref(\$dependency[Campaign::ENTITY_NAME], \$dependency[Form::ENTITY_NAME]);
                        }
                    }
                    unset(\$dependency);
                }
                if (LeadList::ENTITY_NAME === \$key) {
                    foreach (\$items as &\$dependency) {
                        if (isset(\$dependency[Campaign::ENTITY_NAME])) {
                            \$this->insertCampaignSegmentXref(\$dependency[Campaign::ENTITY_NAME], \$dependency[LeadList::ENTITY_NAME]);
                        }
                    }
                    unset(\$dependency);
                }
            }
        }
        unset(\$dependencyGroup);
    }

    private function insertCampaignFormXref(int \$campaignId, int \$formId): void
    {
        \$connection = \$this->entityManager->getConnection();
        \$tableName  = MAUTIC_TABLE_PREFIX.\x27campaign_form_xref\x27;

        \$exists = \$connection->fetchOne(
            \"SELECT 1 FROM {\$tableName} WHERE campaign_id = :campaignId AND form_id = :formId\",
            [\x27campaignId\x27 => \$campaignId, \x27formId\x27 => \$formId]
        );

        if (!\$exists) {
            \$connection->insert(\$tableName, [
                \x27campaign_id\x27 => \$campaignId,
                \x27form_id\x27     => \$formId,
            ]);
        }
        \$this->logger->info(\"Inserted campaign_form_xref: campaign_id={\$campaignId}, form_id={\$formId}\");
    }

    private function insertCampaignSegmentXref(int \$campaignId, int \$segmentId): void
    {
        \$connection = \$this->entityManager->getConnection();
        \$tableName  = MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref\x27;

        \$exists = \$connection->fetchOne(
            \"SELECT 1 FROM {\$tableName} WHERE campaign_id = :campaignId AND leadlist_id = :leadlistId\",
            [
                \x27campaignId\x27 => \$campaignId,
                \x27leadlistId\x27 => \$segmentId,
            ]
        );

        if (!\$exists) {
            \$connection->insert(\$tableName, [
                \x27campaign_id\x27     => \$campaignId,
                \x27leadlist_id\x27     => \$segmentId,
            ]);
        }
        \$this->logger->info(\"Inserted campaign_leadlist_xref: campaign_id={\$campaignId}, leadlist_id={\$segmentId}\");
    }

    /**
     * @param array<string, mixed>             \$data
     * @param array<int, array<string, mixed>> \$dependencies
     */
    private function updateEvents(array &\$data, array \$dependencies): void
    {
        if (empty(\$data[Event::ENTITY_NAME])) {
            return;
        }

        \$eventDependencies = \$this->getSubDependencies(\$dependencies, Event::ENTITY_NAME);
        if (empty(\$eventDependencies)) {
            return;
        }

        foreach (\$data[Event::ENTITY_NAME] as &\$event) {
            foreach (\$eventDependencies as \$eventDependency) {
                if (isset(\$event[\x27id\x27]) && \$event[\x27id\x27] === \$eventDependency[Event::ENTITY_NAME]) {
                    \$event[\x27campaign_id\x27] = \$eventDependency[Campaign::ENTITY_NAME];
                    \$this->updateEventChannel(\$event, \$eventDependency);
                }
            }
        }
        unset(\$event);
    }

    /**
     * @param array<string, mixed>             \$data
     * @param array<int, array<string, mixed>> \$dependencies
     */
    private function updateEmails(array &\$data, array \$dependencies): void
    {
        if (empty(\$data[Email::ENTITY_NAME])) {
            return;
        }

        \$emailDependencies = \$this->getSubDependencies(\$dependencies, Email::ENTITY_NAME);
        if (empty(\$emailDependencies)) {
            return;
        }

        foreach (\$data[Email::ENTITY_NAME] as &\$email) {
            foreach (\$emailDependencies as \$dependency) {
                if (isset(\$email[\x27id\x27]) && \$email[\x27id\x27] === \$dependency[Email::ENTITY_NAME]) {
                    if (isset(\$email[\x27unsubscribeform_id\x27]) && isset(\$dependency[Form::ENTITY_NAME])) {
                        \$email[\x27unsubscribeform_id\x27] = \$dependency[Form::ENTITY_NAME];
                    }
                    if (isset(\$email[\x27preference_center_id\x27]) && isset(\$dependency[Page::ENTITY_NAME])) {
                        \$email[\x27preference_center_id\x27] = \$dependency[Page::ENTITY_NAME];
                    }
                }
            }
        }
        unset(\$email);
    }

    /**
     * @param array<string, mixed>             \$data
     * @param array<int, array<string, mixed>> \$dependencies
     */
    private function updateFormRelatedData(array &\$data, array \$dependencies, string \$entity): void
    {
        if (empty(\$data[Form::ENTITY_NAME])) {
            return;
        }

        \$formDependencies = \$this->getSubDependencies(\$dependencies, Form::ENTITY_NAME);
        if (empty(\$formDependencies)) {
            return;
        }

        foreach (\$data[\$entity] as &\$item) {
            foreach (\$formDependencies as \$dependency) {
                if (isset(\$dependency[\$entity]) && isset(\$item[\x27id\x27]) && \$item[\x27id\x27] === \$dependency[\$entity]) {
                    if (isset(\$item[\x27form\x27]) && isset(\$dependency[Form::ENTITY_NAME])) {
                        \$item[\x27form\x27] = \$dependency[Form::ENTITY_NAME];
                    }
                }
            }
        }
        unset(\$item);
    }

    /**
     * @param array<string, mixed> \$event
     * @param array<string, mixed> \$eventDependency
     */
    private function updateEventChannel(array &\$event, array \$eventDependency): void
    {
        if (!empty(\$event[\x27channel\x27]) && isset(\$eventDependency[\$event[\x27channel\x27]])) {
            \$channelKey = \$event[\x27channel\x27];
            \$channelId  = \$eventDependency[\$channelKey];

            \$event[\x27channel_id\x27] = \$channelId;
            \$this->updateChannelProperties(\$event, \$channelKey, \$channelId);
        } else {
            \$this->processNonChannelEvent(\$event, \$eventDependency);
        }
    }

    /**
     * Correctly updates channel properties, considering both array and non-array values.
     *
     * @param array<string, mixed> \$event
     */
    private function updateChannelProperties(array &\$event, string \$channelKey, int \$channelId): void
    {
        // Define the possible locations where the channel ID may be stored
        \$propertyPaths = [
            \"properties.\$channelKey\",
            \"properties.{\$channelKey}s\",
            \"properties.properties.\$channelKey\",
            \"properties.properties.{\$channelKey}s\",
        ];

        foreach (\$propertyPaths as \$path) {
            \$existingValue = \$this->getNestedValue(\$event, \$path);

            if (!is_null(\$existingValue)) {
                if (is_array(\$existingValue)) {
                    // If the existing value is an array, replace it with a single-element array
                    \$this->setNestedValue(\$event, \$path, [\$channelId]);
                } else {
                    // If it\x27s a single value, replace it directly
                    \$this->setNestedValue(\$event, \$path, \$channelId);
                }
            }
        }
    }

    /**
     * @param array<string, mixed> \$event
     * @param array<string, mixed> \$eventDependency
     */
    private function processNonChannelEvent(array &\$event, array \$eventDependency): void
    {
        \$eventType  = \$event[\x27type\x27] ?? null;

        switch (\$eventType) {
            case \x27lead.pageHit\x27:
                \$this->updateProperty(\$event, \x27properties.page\x27, \$eventDependency, Page::ENTITY_NAME);
                break;
            case \x27lead.changelist\x27:
                \$this->updateArrayProperty(\$event, \x27properties.addToLists\x27, \$eventDependency, LeadList::ENTITY_NAME);
                \$this->updateArrayProperty(\$event, \x27properties.removeFromLists\x27, \$eventDependency, LeadList::ENTITY_NAME);
                break;
            case \x27lead.segments\x27:
                if (!empty(\$eventDependency[\x27lists\x27]) && is_array(\$eventDependency[\x27lists\x27])) {
                    \$this->setNestedValue(\$event, \x27properties.segments\x27, \$eventDependency[\x27lists\x27]);
                }

                \$this->updateArrayProperty(\$event, \x27properties.segments\x27, \$eventDependency, LeadList::ENTITY_NAME);
                break;
            case \x27form.submit\x27:
                \$this->updateArrayProperty(\$event, \x27properties.forms\x27, \$eventDependency, Form::ENTITY_NAME);
                break;
            case \x27email.send.to.user\x27:
                \$this->updateArrayProperty(\$event, \x27properties.useremail.email\x27, \$eventDependency, Email::ENTITY_NAME);
                break;
            case \x27lead.changepoints\x27:
            case \x27lead.points\x27:
                \$this->updateProperty(\$event, \x27properties.group\x27, \$eventDependency, Group::ENTITY_NAME);
                break;
        }
    }

    /**
     * Update a single property if it exists and is a valid reference.
     *
     * @param array<string, mixed> \$event
     * @param array<string, mixed> \$eventDependency
     */
    private function updateProperty(array &\$event, string \$propertyPath, array \$eventDependency, string \$entityName): void
    {
        \$propertyValue = \$this->getNestedValue(\$event, \$propertyPath);
        if (!empty(\$propertyValue) && isset(\$eventDependency[\$entityName][\$propertyValue])) {
            \$this->setNestedValue(\$event, \$propertyPath, \$eventDependency[\$entityName][\$propertyValue]);
        }
    }

    /**
     * Update an array property if it exists and contains valid references.
     *
     * @param array<string, mixed> \$event
     * @param array<string, mixed> \$eventDependency
     */
    private function updateArrayProperty(array &\$event, string \$propertyPath, array \$eventDependency, string \$entityName): void
    {
        \$propertyValue = \$this->getNestedValue(\$event, \$propertyPath);
        if (!empty(\$propertyValue) && is_array(\$propertyValue)) {
            foreach (\$propertyValue as &\$id) {
                if (isset(\$eventDependency[\$entityName][\$id])) {
                    \$id = \$eventDependency[\$entityName][\$id];
                }
            }
            unset(\$id);
            \$this->setNestedValue(\$event, \$propertyPath, \$propertyValue);
        }
    }

    /**
     * Retrieve a nested array value using dot notation.
     *
     * @param array<string, mixed> \$array
     */
    private function getNestedValue(array &\$array, string \$path): mixed
    {
        \$keys = explode(\x27.\x27, \$path);
        \$temp = &\$array;

        foreach (\$keys as \$key) {
            if (!isset(\$temp[\$key])) {
                return null;
            }
            \$temp = &\$temp[\$key];
        }

        return \$temp;
    }

    /**
     * Set a nested array value using dot notation.
     *
     * @param array<string, mixed> &\$array
     */
    private function setNestedValue(array &\$array, string \$path, mixed \$value): void
    {
        \$keys = explode(\x27.\x27, \$path);
        \$temp = &\$array;

        foreach (\$keys as \$key) {
            if (!isset(\$temp[\$key]) || !is_array(\$temp[\$key])) {
                \$temp[\$key] = [];
            }
            \$temp = &\$temp[\$key];
        }

        \$temp = \$value;
    }

    /**
     * @param array<int, array<string, mixed>> \$dependencies
     * @param string                           \$entity
     *
     * @return array<int, array<string, mixed>>
     */
    private function getSubDependencies(array \$dependencies, \$entity): array
    {
        foreach (\$dependencies as \$dependencyGroup) {
            if (isset(\$dependencyGroup[\$entity])) {
                return \$dependencyGroup[\$entity];
            }
        }

        return [];
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Campaign::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(Campaign::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, []);
            }
        }

        \$this->entityManager->flush();
    }

    /**
     * @param array<string, mixed> \$details
     */
    private function logAction(string \$action, int \$objectId, array \$details): void
    {
        \$this->auditLogModel->writeToLog([
            \x27bundle\x27    => \x27campaign\x27,
            \x27object\x27    => \x27campaign\x27,
            \x27objectId\x27  => \$objectId,
            \x27action\x27    => \$action,
            \x27details\x27   => \$details,
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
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
        return "@bundles/CampaignBundle/EventListener/CampaignImportExportSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/CampaignImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/CampaignImportExportSubscriber.php");
    }
}
