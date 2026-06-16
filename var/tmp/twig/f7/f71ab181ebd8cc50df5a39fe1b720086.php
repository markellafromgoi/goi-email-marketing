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

/* @bundles/CampaignBundle/EventListener/CampaignEventImportExportSubscriber.php */
class __TwigTemplate_455a088cd82108e4125660a17aa2ec56 extends Template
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
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CampaignBundle\\Model\\EventModel;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UuidHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PointBundle\\Entity\\Group;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class CampaignEventImportExportSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private CampaignModel \$campaignModel,
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private EventDispatcherInterface \$dispatcher,
        private EventModel \$eventModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onExport\x27, 0],
            EntityImportEvent::class        => [\x27onImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onExport(EntityExportEvent \$event): void
    {
        if (Event::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$campaignId = (int) \$event->getEntityId();
        \$campaign   = \$this->campaignModel->getEntity(\$campaignId);

        if (!\$campaign instanceof Campaign) {
            return;
        }

        \$campaignEvents = \$campaign->getEvents();
        \$data           = [];

        foreach (\$campaignEvents as \$campaignEvent) {
            if (!\$campaignEvent instanceof Event) {
                continue;
            }

            \$eventData  = \$this->createEventData(\$campaign, \$campaignEvent);

            \$this->handleChannelExport(\$campaignEvent, \$data, \$event);

            \$event->addEntity(Event::ENTITY_NAME, \$eventData);

            \$this->logAction(\x27export\x27, \$campaignEvent->getId(), \$eventData);
        }

        /** @var array<string, array<int, array<string, mixed>>> \$data */
        foreach (\$data as \$entityName => \$entities) {
            /** @var array<string, mixed> \$entities */
            \$event->addEntities([\$entityName => \$entities]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function createEventData(Campaign \$campaign, Event \$campaignEvent): array
    {
        \$parentId = \$campaignEvent->getParent()?->getId();

        return [
            \x27id\x27                           => \$campaignEvent->getId(),
            \x27campaign_id\x27                  => \$campaign->getId(),
            \x27name\x27                         => \$campaignEvent->getName(),
            \x27description\x27                  => \$campaignEvent->getDescription(),
            \x27type\x27                         => \$campaignEvent->getType(),
            \x27event_type\x27                   => \$campaignEvent->getEventType(),
            \x27event_order\x27                  => \$campaignEvent->getOrder(),
            \x27properties\x27                   => \$campaignEvent->getProperties(),
            \x27trigger_interval\x27             => \$campaignEvent->getTriggerInterval(),
            \x27trigger_interval_unit\x27        => \$campaignEvent->getTriggerIntervalUnit(),
            \x27trigger_mode\x27                 => \$campaignEvent->getTriggerMode(),
            \x27trigger_date\x27                 => \$campaignEvent->getTriggerDate()?->format(DATE_ATOM),
            \x27trigger_hour\x27                 => \$campaignEvent->getTriggerHour()?->format(\x27H:i:s\x27),
            \x27triggerRestrictedStartHour\x27   => \$campaignEvent->getTriggerRestrictedStartHour()?->format(\x27H:i:s\x27),
            \x27triggerRestrictedStopHour\x27    => \$campaignEvent->getTriggerRestrictedStopHour()?->format(\x27H:i:s\x27),
            \x27triggerRestrictedDaysOfWeek\x27  => \$campaignEvent->getTriggerRestrictedDaysOfWeek(),
            \x27triggerWindow\x27                => \$campaignEvent->getTriggerWindow(),
            \x27decisionPath\x27                 => \$campaignEvent->getDecisionPath(),
            \x27channel\x27                      => \$campaignEvent->getChannel(),
            \x27channel_id\x27                   => \$campaignEvent->getChannelId(),
            \x27parent_id\x27                    => \$parentId,
            \x27uuid\x27                         => \$campaignEvent->getUuid(),
        ];
    }

    /** @phpstan-ignore-next-line */
    private function handleChannelExport(Event \$campaignEvent, array &\$data, EntityExportEvent \$event): void
    {
        \$channel      = \$campaignEvent->getChannel();
        \$channelId    = \$campaignEvent->getChannelId();
        \$dependencies = [
            Campaign::ENTITY_NAME => (int) \$campaignEvent->getCampaign()->getId(),
            Event::ENTITY_NAME    => (int) \$campaignEvent->getId(),
        ];

        if (\$channel && \$channelId) {
            \$dependencies[\$channel] = (int) \$channelId;
            \$subEvent               = new EntityExportEvent(\$channel, (int) \$channelId);
            \$this->dispatcher->dispatch(\$subEvent);
            \$event->addDependencies(\$subEvent->getDependencies());
            \$this->mergeExportData(\$data, \$subEvent);
        } else {
            \$eventType  = \$campaignEvent->getType();
            \$properties = \$campaignEvent->getProperties();

            switch (\$eventType) {
                case \x27lead.pageHit\x27:
                    if (!empty(\$properties[\x27page\x27])) {
                        \$dependencies[Page::ENTITY_NAME] = (int) \$properties[\x27page\x27];
                        \$this->exportEntity(Page::ENTITY_NAME, (int) \$properties[\x27page\x27], \$data, \$event);
                    }
                    break;
                case \x27lead.changelist\x27:
                    if (!empty(\$properties[\x27addToLists\x27]) && is_array(\$properties[\x27addToLists\x27])) {
                        foreach (\$properties[\x27addToLists\x27] as \$segmentId) {
                            \$dependencies[LeadList::ENTITY_NAME][] = (int) \$segmentId;
                            \$this->exportEntity(LeadList::ENTITY_NAME, (int) \$segmentId, \$data, \$event);
                        }
                    }
                    if (!empty(\$properties[\x27removeFromLists\x27]) && is_array(\$properties[\x27removeFromLists\x27])) {
                        foreach (\$properties[\x27removeFromLists\x27] as \$segmentId) {
                            \$dependencies[LeadList::ENTITY_NAME][] = (int) \$segmentId;
                            \$this->exportEntity(LeadList::ENTITY_NAME, (int) \$segmentId, \$data, \$event);
                        }
                    }
                    break;
                case \x27lead.segments\x27:
                    if (!empty(\$properties[\x27segments\x27]) && is_array(\$properties[\x27segments\x27])) {
                        foreach (\$properties[\x27segments\x27] as \$segmentId) {
                            \$dependencies[LeadList::ENTITY_NAME][] = (int) \$segmentId;
                            \$this->exportEntity(LeadList::ENTITY_NAME, (int) \$segmentId, \$data, \$event);
                        }
                    }
                    break;
                case \x27form.submit\x27:
                    if (!empty(\$properties[\x27forms\x27]) && is_array(\$properties[\x27forms\x27])) {
                        foreach (\$properties[\x27forms\x27] as \$formId) {
                            \$dependencies[Form::ENTITY_NAME][] = (int) \$formId;
                            \$this->exportEntity(Form::ENTITY_NAME, (int) \$formId, \$data, \$event);
                        }
                    }
                    break;
                case \x27lead.changepoints\x27:
                case \x27lead.points\x27:
                    if (!empty(\$properties[\x27group\x27])) {
                        \$dependencies[Group::ENTITY_NAME] = (int) \$properties[\x27group\x27];
                        \$this->exportEntity(Group::ENTITY_NAME, (int) \$properties[\x27group\x27], \$data, \$event);
                    }
                    break;
                case \x27email.send.to.user\x27:
                    if (!empty(\$properties[\x27useremail\x27])) {
                        \$dependencies[Email::ENTITY_NAME] = (int) \$properties[\x27useremail\x27][\x27email\x27];
                        \$this->exportEntity(Email::ENTITY_NAME, (int) \$properties[\x27useremail\x27][\x27email\x27], \$data, \$event);
                    }
                    break;
            }
        }

        \$event->addDependencyEntity(Event::ENTITY_NAME, \$dependencies);
    }

    /** @phpstan-ignore-next-line */
    private function mergeExportData(array &\$data, EntityExportEvent \$subEvent): void
    {
        foreach (\$subEvent->getEntities() as \$key => \$values) {
            if (!isset(\$data[\$key])) {
                \$data[\$key] = \$values;
            } else {
                \$existingIds = array_column(\$data[\$key], \x27id\x27);
                \$data[\$key]  = array_merge(\$data[\$key], array_filter(\$values, fn (\$value) => !in_array(\$value[\x27id\x27], \$existingIds)));
            }
        }
    }

    /** @phpstan-ignore-next-line */
    private function exportEntity(string \$entityName, ?int \$entityId, array &\$data, EntityExportEvent \$event): void
    {
        if (\$entityId) {
            \$subEvent = new EntityExportEvent(\$entityName, \$entityId);
            \$this->dispatcher->dispatch(\$subEvent);
            \$event->addDependencies(\$subEvent->getDependencies());
            \$this->mergeExportData(\$data, \$subEvent);
        }
    }

    public function onImport(EntityImportEvent \$event): void
    {
        if (Event::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            if (!is_array(\$element)) {
                continue;
            }

            \$campaignEvent = \$this->entityManager->getRepository(Event::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27] ?? null]);
            \$isNew         = !\$campaignEvent;

            \$campaignEvent ??= new Event();
            \$campaignEvent->setUuid(\$element[\x27uuid\x27] ?? null);

            \$campaignEvent->setName(\$element[\x27name\x27] ?? \x27\x27);
            \$campaignEvent->setDescription(\$element[\x27description\x27] ?? \x27\x27);
            \$campaignEvent->setType(\$element[\x27type\x27] ?? \x27\x27);
            \$campaignEvent->setEventType(\$element[\x27event_type\x27] ?? \x27\x27);
            \$campaignEvent->setOrder(\$element[\x27event_order\x27] ?? 0);
            \$campaignEvent->setProperties(\$element[\x27properties\x27] ?? []);
            \$campaignEvent->setTriggerInterval(\$element[\x27trigger_interval\x27] ?? 0);
            \$campaignEvent->setTriggerIntervalUnit(\$element[\x27trigger_interval_unit\x27] ?? \x27\x27);
            \$campaignEvent->setTriggerMode(\$element[\x27trigger_mode\x27] ?? \x27\x27);
            \$campaignEvent->setTriggerDate(isset(\$element[\x27trigger_date\x27]) ? new \\DateTime(\$element[\x27triggerDate\x27]) : null);
            \$campaignEvent->setTriggerHour(\$element[\x27trigger_hour\x27] ?? null);
            \$campaignEvent->setDecisionPath(\$element[\x27decisionPath\x27] ?? \x27\x27);
            \$campaignEvent->setTriggerWindow(\$element[\x27triggerWindow\x27] ?? null);
            \$campaignEvent->setTriggerRestrictedDaysOfWeek(\$element[\x27triggerRestrictedDaysOfWeek\x27] ?? null);
            \$campaignEvent->setTriggerRestrictedStopHour(\$element[\x27triggerRestrictedStopHour\x27] ?? null);
            \$campaignEvent->setTriggerRestrictedStartHour(\$element[\x27triggerRestrictedStartHour\x27] ?? null);
            \$campaignEvent->setChannel(\$element[\x27channel\x27] ?? \x27\x27);
            \$campaignEvent->setChannelId(\$element[\x27channel_id\x27] ?? 0);

            \$campaign = \$this->campaignModel->getEntity(\$element[\x27campaign_id\x27]);
            if (\$campaign instanceof Campaign) {
                \$campaignEvent->setCampaign(\$campaign);
            }

            \$this->eventModel->saveEntity(\$campaignEvent);

            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$campaignEvent->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$campaignEvent->getName();
            \$stats[\$status][\x27ids\x27][]   = \$campaignEvent->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$campaignEvent->getId(), \$element);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Event::ENTITY_NAME => \$info]);
            }
        }

        \$this->updateParentEvents(\$event);
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        if (Event::ENTITY_NAME !== \$event->getEntityName() || empty(\$event->getEntityData())) {
            return;
        }

        \$summary = [
            EntityImportEvent::NEW    => [\x27names\x27 => []],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27uuids\x27 => []],
            \x27errors\x27                  => [],
        ];

        foreach (\$event->getEntityData() as \$element) {
            if (!empty(\$element[\x27uuid\x27]) && !UuidHelper::isValidUuid(\$element[\x27uuid\x27])) {
                \$summary[\x27errors\x27][] = sprintf(\x27Invalid UUID format for %s\x27, \$event->getEntityName());
                break;
            }

            \$existing = \$this->entityManager->getRepository(Event::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27] ?? null]);

            if (\$existing) {
                \$summary[EntityImportEvent::UPDATE][\x27names\x27][]   = \$existing->getName();
                \$summary[EntityImportEvent::UPDATE][\x27uuids\x27][]   = \$existing->getUuid();
            } else {
                \$summary[EntityImportEvent::NEW][\x27names\x27][] = \$element[\x27name\x27] ?? \x27\x27;
            }
        }

        foreach (\$summary as \$type => \$data) {
            if (\x27errors\x27 === \$type) {
                if (count(\$data) > 0) {
                    \$event->setSummary(\x27errors\x27, [\x27messages\x27 => \$data]);
                }
                break;
            }

            if (isset(\$data[\x27names\x27]) && count(\$data[\x27names\x27]) > 0) {
                \$event->setSummary(\$type, [Event::ENTITY_NAME => \$data]);
            }
        }
    }

    private function updateParentEvents(EntityImportEvent \$event): void
    {
        \$idMap = \$event->getEntityIdMap();

        foreach (\$event->getEntityData() as \$element) {
            if (isset(\$element[\x27parent_id\x27])) {
                \$originalParentId = (int) \$element[\x27parent_id\x27];
                \$newParentId      = \$idMap[\$originalParentId] ?? null;

                if (\$newParentId) {
                    \$campaignEventId = \$idMap[(int) \$element[\x27id\x27]];
                    \$campaignEvent   = \$this->entityManager->getRepository(Event::class)->find(\$campaignEventId);
                    \$parentEvent     = \$this->entityManager->getRepository(Event::class)->find(\$newParentId);

                    if (\$campaignEvent && \$parentEvent) {
                        \$campaignEvent->setParent(\$parentEvent);
                        \$this->entityManager->persist(\$campaignEvent);
                    }
                }
            }
            if (\x27campaign.jump_to_event\x27 === \$element[\x27type\x27]) {
                \$originalJumpToEventId = (int) \$element[\x27properties\x27][\x27jumpToEvent\x27];
                \$newJumpToEventId      = \$idMap[\$originalJumpToEventId] ?? null;

                if (\$newJumpToEventId) {
                    \$campaignEventId = \$idMap[(int) \$element[\x27id\x27]];
                    \$campaignEvent   = \$this->entityManager->getRepository(Event::class)->find(\$campaignEventId);

                    \$element[\x27properties\x27][\x27jumpToEvent\x27] = \$newJumpToEventId;
                    if (\$campaignEvent) {
                        \$campaignEvent->setProperties(\$element[\x27properties\x27] ?? []);
                        \$this->entityManager->persist(\$campaignEvent);
                    }
                }
            }
        }

        \$this->entityManager->flush();
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Event::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(Event::class)->find(\$id);

            if (\$entity) {
                \$dependentEvents = \$this->entityManager->getRepository(Event::class)->findBy([\x27parent\x27 => \$id]);

                foreach (\$dependentEvents as \$dependentEvent) {
                    // Set parent_id to null
                    \$dependentEvent->setParent(null);
                    \$this->entityManager->persist(\$dependentEvent);
                }

                // Make sure changes are saved
                \$this->entityManager->flush();

                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Event::class]);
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
            \x27object\x27    => \x27campaignEvent\x27,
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
        return "@bundles/CampaignBundle/EventListener/CampaignEventImportExportSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/CampaignEventImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/CampaignEventImportExportSubscriber.php");
    }
}
