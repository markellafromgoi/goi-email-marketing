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

/* @bundles/CampaignBundle/Executioner/Scheduler/EventScheduler.php */
class __TwigTemplate_6becceb886f7d4f5d97ec1d770fc26b5 extends Template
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

namespace Mautic\\CampaignBundle\\Executioner\\Scheduler;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Enum\\RepublishBehavior;
use Mautic\\CampaignBundle\\Event\\ScheduledBatchEvent;
use Mautic\\CampaignBundle\\Event\\ScheduledEvent;
use Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event\\AbstractEventAccessor;
use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CampaignBundle\\Executioner\\Exception\\IntervalNotConfiguredException;
use Mautic\\CampaignBundle\\Executioner\\Logger\\EventLogger;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\DateTime as DateTimeScheduler;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\Interval as IntervalScheduler;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\Optimized as OptimizedScheduler;
use Mautic\\CampaignBundle\\Service\\PublishStateService;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Service\\OptimisticLockServiceInterface;
use Mautic\\LeadBundle\\Entity\\Lead;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\DependencyInjection\\Attribute\\Autowire;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class EventScheduler
{
    public function __construct(
        #[Autowire(service: \x27monolog.logger.mautic\x27)]
        private LoggerInterface \$logger,
        private EventLogger \$eventLogger,
        private IntervalScheduler \$intervalScheduler,
        private DateTimeScheduler \$dateTimeScheduler,
        private OptimizedScheduler \$optimizedScheduler,
        private EventCollector \$collector,
        private EventDispatcherInterface \$dispatcher,
        private CoreParametersHelper \$coreParametersHelper,
        private OptimisticLockServiceInterface \$optimisticLockService,
        private PublishStateService \$publishStateService,
    ) {
    }

    public function scheduleForContact(Event \$event, \\DateTimeInterface \$executionDate, Lead \$contact): void
    {
        \$contacts = new ArrayCollection([\$contact]);

        \$this->schedule(\$event, \$executionDate, \$contacts);
    }

    /**
     * @param bool \$isInactiveEvent
     */
    public function schedule(Event \$event, \\DateTimeInterface \$executionDate, ArrayCollection \$contacts, \$isInactiveEvent = false): void
    {
        \$config = \$this->collector->getEventConfig(\$event);

        // Load the rotations for creating new log entries
        \$this->eventLogger->hydrateContactRotationsForNewLogs(\$contacts->getKeys(), \$event->getCampaign()->getId());

        // If this is relative to a specific hour, process the contacts in batches by contacts\x27 timezone
        if (\$this->intervalScheduler->isContactSpecificExecutionDateRequired(\$event)) {
            \$groupedExecutionDates = \$this->intervalScheduler->groupContactsByDate(\$event, \$contacts, \$executionDate);

            foreach (\$groupedExecutionDates as \$groupExecutionDateDAO) {
                \$this->scheduleEventForContacts(
                    \$event,
                    \$config,
                    \$groupExecutionDateDAO->getExecutionDate(),
                    \$groupExecutionDateDAO->getContacts(),
                    \$isInactiveEvent
                );
            }

            return;
        }

        // Otherwise just schedule as the default
        \$this->scheduleEventForContacts(\$event, \$config, \$executionDate, \$contacts, \$isInactiveEvent);
    }

    /**
     * @deprecated use rescheduleLogs() instead
     */
    public function reschedule(LeadEventLog \$log, \\DateTimeInterface \$toBeExecutedOn): void
    {
        \$log->setTriggerDate(\$toBeExecutedOn, \x27Event rescheduled\x27);
        \$this->eventLogger->persistLog(\$log);

        \$event  = \$log->getEvent();
        \$config = \$this->collector->getEventConfig(\$event);

        \$this->dispatchScheduledEvent(\$config, \$log, true);
    }

    /**
     * @param ArrayCollection|LeadEventLog[] \$logs
     */
    public function rescheduleLogs(ArrayCollection \$logs, \\DateTimeInterface \$toBeExecutedOn): void
    {
        foreach (\$logs as \$log) {
            \$log->setTriggerDate(\$toBeExecutedOn, \x27Bulk rescheduling of events\x27);
        }

        \$this->eventLogger->persistCollection(\$logs);

        \$event  = \$logs->first()->getEvent();
        \$config = \$this->collector->getEventConfig(\$event);

        \$this->dispatchBatchScheduledEvent(\$config, \$event, \$logs, true);
    }

    public function rescheduleFailures(ArrayCollection \$logs): void
    {
        if (!\$logs->count()) {
            return;
        }

        foreach (\$logs as \$log) {
            try {
                \$this->rescheduleLogs(new ArrayCollection([\$log]), \\DateTime::createFromInterface(\$this->getRescheduleDate(\$log)));
                \$this->optimisticLockService->resetVersion(\$log);
            } catch (IntervalNotConfiguredException) {
                // Do not reschedule if an interval was not configured.
            }
        }

        // Send out a batch event
        \$event  = \$logs->first()->getEvent();
        \$config = \$this->collector->getEventConfig(\$event);

        \$this->dispatchBatchScheduledEvent(\$config, \$event, \$logs, true);
    }

    /**
     * @throws NotSchedulableException
     */
    public function getExecutionDateTime(Event \$event, ?\\DateTimeInterface \$compareFromDateTime = null, ?\\DateTime \$comparedToDateTime = null): \\DateTimeInterface
    {
        if (null === \$compareFromDateTime) {
            \$compareFromDateTime = new \\DateTime();
        } else {
            // Prevent comparisons from modifying original object
            \$compareFromDateTime = clone \$compareFromDateTime;
        }

        if (null === \$comparedToDateTime) {
            \$comparedToDateTime = clone \$compareFromDateTime;
        } else {
            // Prevent comparisons from modifying original object
            \$comparedToDateTime = clone \$comparedToDateTime;
        }

        switch (\$event->getTriggerMode()) {
            case Event::TRIGGER_MODE_IMMEDIATE:
            case Event::TRIGGER_MODE_OPTIMIZED:
            case null: // decision
                \$this->logger->debug(\x27CAMPAIGN: (\x27.\$event->getId().\x27) Executing immediately\x27);

                return \$compareFromDateTime;
            case Event::TRIGGER_MODE_INTERVAL:
                return \$this->intervalScheduler->getExecutionDateTime(\$event, \$compareFromDateTime, \$comparedToDateTime);
            case Event::TRIGGER_MODE_DATE:
                return \$this->dateTimeScheduler->getExecutionDateTime(\$event, \$compareFromDateTime, \$comparedToDateTime);
        }

        throw new NotSchedulableException();
    }

    /**
     * @return bool true if the trigger date was extended, false otherwise
     */
    public function extendTriggerDateWhenCampaignUnpublished(LeadEventLog \$log): bool
    {
        \$event = \$log->getEvent();

        if (Event::TRIGGER_MODE_INTERVAL !== \$event->getTriggerMode()) {
            return false; // Only extend trigger date for interval events
        }

        \$campaignRepublishBehaviorDefault = \$this->coreParametersHelper->get(\x27campaign_republish_behavior\x27, RepublishBehavior::COUNT_ALL_TIME->value);
        \$campaignRepublishBehavior        = \$event->getCampaign()->getRepublishBehavior() ?? \$campaignRepublishBehaviorDefault;

        if (RepublishBehavior::COUNT_ALL_TIME->value === \$campaignRepublishBehavior) {
            return false; // Do not extend trigger date for \"count all time\" behavior. Unpublished time does not matter.
        }

        \$interval = \$event->getTriggerInterval();
        \$unit     = \$event->getTriggerIntervalUnit();

        if (!\$interval || !\$unit) {
            return false;
        }

        \$lastPublishDate   = \$this->publishStateService->getLastPublishDate(\$event->getCampaign());
        \$scheduledInterval = (new DateTimeHelper())->buildInterval(\$interval, \$unit);

        if (RepublishBehavior::RESTART_ON_PUBLISH->value === \$campaignRepublishBehavior && \$lastPublishDate) {
            \$lastPublishDatePlusInterval = \\DateTimeImmutable::createFromInterface(\$lastPublishDate)->add(\$scheduledInterval);
            \$log->setTriggerDate(\\DateTime::createFromImmutable(\$lastPublishDatePlusInterval), \x27Campaign republish behavior: \x27.RepublishBehavior::RESTART_ON_PUBLISH->value);

            return true;
        }

        if (RepublishBehavior::COUNT_ONLY_WHILE_PUBLISHED->value === \$campaignRepublishBehavior) {
            \$unublishedSeconds = \$this->publishStateService->getUnublishedSecondsSince(\$event->getCampaign(), \$log->getDateTriggered()); // Date triggered is set to date when the log was created for unexecuted logs.
            \$ellapsedSeconds   = \$lastPublishDate->getTimestamp() - \$log->getDateTriggered()->getTimestamp(); // Seconds since the event log was created and now.
            \$publishedSeconds  = \$ellapsedSeconds - \$unublishedSeconds;
            \$secondsToAdd      = (new DateTimeHelper())->intervalToSeconds(\$scheduledInterval) - \$publishedSeconds;
            \$newTriggerDate    = \\DateTimeImmutable::createFromInterface(\$lastPublishDate);

            if (\$secondsToAdd > 0) {
                \$newTriggerDate = \$newTriggerDate->add((new DateTimeHelper())->buildInterval(\$secondsToAdd, \x27S\x27));
            }

            \$log->setTriggerDate(\\DateTime::createFromImmutable(\$newTriggerDate), \x27Campaign republish behavior: count_only_while_published\x27);

            return true;
        }

        return false;
    }

    /**
     * @return \\DateTimeInterface
     *
     * @throws NotSchedulableException
     */
    public function validateExecutionDateTime(LeadEventLog \$log, \\DateTime \$currentDateTime)
    {
        if (!\$scheduledDateTime = \$log->getTriggerDate()) {
            throw new NotSchedulableException();
        }

        \$event = \$log->getEvent();

        switch (\$event->getTriggerMode()) {
            case Event::TRIGGER_MODE_IMMEDIATE:
            case Event::TRIGGER_MODE_OPTIMIZED:
            case null: // decision
                \$this->logger->debug(\x27CAMPAIGN: (\x27.\$event->getId().\x27) Executing immediately\x27);

                return \$currentDateTime;
            case Event::TRIGGER_MODE_INTERVAL:
                return \$this->intervalScheduler->validateExecutionDateTime(\$log, \$currentDateTime);
            case Event::TRIGGER_MODE_DATE:
                return \$this->dateTimeScheduler->getExecutionDateTime(\$event, \$currentDateTime, \$scheduledDateTime);
        }

        throw new NotSchedulableException();
    }

    /**
     * @param ArrayCollection|Event[] \$events
     *
     * @throws NotSchedulableException
     */
    public function getSortedExecutionDates(ArrayCollection \$events, \\DateTimeInterface \$lastActiveDate): array
    {
        \$eventExecutionDates = [];

        /** @var Event \$child */
        foreach (\$events as \$child) {
            \$eventExecutionDates[\$child->getId()] = \$this->getExecutionDateTime(\$child, \$lastActiveDate);
        }

        uasort(
            \$eventExecutionDates,
            fn (\\DateTimeInterface \$a, \\DateTimeInterface \$b): int => \$a <=> \$b
        );

        return \$eventExecutionDates;
    }

    public function getExecutionDateForInactivity(\\DateTimeInterface \$eventExecutionDate, \\DateTimeInterface \$earliestExecutionDate, \\DateTimeInterface \$now): \\DateTimeInterface
    {
        if (\$eventExecutionDate->getTimestamp() === \$earliestExecutionDate->getTimestamp()) {
            // Inactivity is based on the \"wait\" period so execute now
            return clone \$now;
        }

        return \$eventExecutionDate;
    }

    public function shouldSchedule(\\DateTimeInterface \$executionDate, \\DateTimeInterface \$now): bool
    {
        // Mainly for functional tests so we don\x27t have to wait minutes but technically can be used in an environment as well if this behavior
        // is desired by system admin
        if (false === (bool) getenv(\x27CAMPAIGN_EXECUTIONER_SCHEDULER_ACKNOWLEDGE_SECONDS\x27)) {
            // Purposively ignore seconds to prevent rescheduling based on a variance of a few seconds
            \$executionDate = new \\DateTime(\$executionDate->format(\x27Y-m-d H:i\x27), \$executionDate->getTimezone());
            \$now           = new \\DateTime(\$now->format(\x27Y-m-d H:i\x27), \$now->getTimezone());
        }

        return \$executionDate > \$now;
    }

    public function shouldScheduleEvent(Event \$event, \\DateTimeInterface \$executionDate, \\DateTimeInterface \$now): bool
    {
        if (\$this->intervalScheduler->isContactSpecificExecutionDateRequired(\$event)) {
            // Event has days in week specified. Needs to be recalculated to the next day configured
            return true;
        }

        return \$this->shouldSchedule(\$executionDate, \$now);
    }

    /**
     * @throws NotSchedulableException
     */
    public function validateAndScheduleEventForContacts(Event \$event, \\DateTimeInterface \$executionDateTime, ArrayCollection \$contacts, \\DateTimeInterface \$comparedFromDateTime): void
    {
        if (\$this->intervalScheduler->isContactSpecificExecutionDateRequired(\$event)) {
            \$this->logger->debug(
                \x27CAMPAIGN: Event ID# \x27.\$event->getId().
                \x27 has to be scheduled based on contact specific parameters \x27.
                \x27 compared to \x27.\$executionDateTime->format(\x27Y-m-d H:i:s\x27)
            );

            \$groupedExecutionDates = \$this->intervalScheduler->groupContactsByDate(\$event, \$contacts, \$executionDateTime);
            \$config                = \$this->collector->getEventConfig(\$event);

            foreach (\$groupedExecutionDates as \$groupExecutionDateDAO) {
                \$this->scheduleEventForContacts(
                    \$event,
                    \$config,
                    \$groupExecutionDateDAO->getExecutionDate(),
                    \$groupExecutionDateDAO->getContacts()
                );
            }

            return;
        }

        if (\$this->shouldSchedule(\$executionDateTime, \$comparedFromDateTime)) {
            \$this->schedule(\$event, \$executionDateTime, \$contacts);

            return;
        }

        throw new NotSchedulableException();
    }

    /**
     * @param bool \$isReschedule
     */
    private function dispatchScheduledEvent(AbstractEventAccessor \$config, LeadEventLog \$log, \$isReschedule = false): void
    {
        \$this->dispatcher->dispatch(
            new ScheduledEvent(\$config, \$log, \$isReschedule),
            CampaignEvents::ON_EVENT_SCHEDULED
        );
    }

    /**
     * @param bool \$isReschedule
     */
    private function dispatchBatchScheduledEvent(AbstractEventAccessor \$config, Event \$event, ArrayCollection \$logs, \$isReschedule = false): void
    {
        if (!\$logs->count()) {
            return;
        }

        \$this->dispatcher->dispatch(
            new ScheduledBatchEvent(\$config, \$event, \$logs, \$isReschedule),
            CampaignEvents::ON_EVENT_SCHEDULED_BATCH
        );
    }

    /**
     * @param bool \$isInactiveEvent
     */
    private function scheduleEventForContacts(Event \$event, AbstractEventAccessor \$config, \\DateTimeInterface \$executionDate, ArrayCollection \$contacts, \$isInactiveEvent = false): void
    {
        foreach (\$contacts as \$contact) {
            // Create the entry
            \$log = \$this->eventLogger->buildLogEntry(\$event, \$contact, \$isInactiveEvent);

            // Determine the execution date based on the trigger mode
            if (Event::TRIGGER_MODE_OPTIMIZED === \$event->getTriggerMode()) {
                \$optimizedExecutionDate = \$this->optimizedScheduler->getExecutionDateTimeForContact(\$event, \$contact);
                \$log->setTriggerDate(\$optimizedExecutionDate, \x27Initial optimized event scheduling\x27);
            } else {
                // For other trigger modes, use the provided execution date
                \$log->setTriggerDate(\$executionDate, \x27Initial event scheduling\x27);
            }

            // Add it to the queue to persist to the DB
            \$this->eventLogger->queueToPersist(\$log);

            // lead actively triggered this event, a decision wasn\x27t involved, or it was system triggered and a \"no\" path so schedule the event to be fired at the defined time
            \$this->logger->debug(
                \x27CAMPAIGN: \x27.ucfirst(\$event->getEventType()).\x27 ID# \x27.\$event->getId().\x27 for contact ID# \x27.\$contact->getId()
                .\x27 has timing that is not appropriate and thus scheduled for \x27.\$executionDate->format(\x27Y-m-d H:i:s T\x27)
            );

            \$this->dispatchScheduledEvent(\$config, \$log);
        }

        // Persist any pending in the queue
        \$logs = \$this->eventLogger->persistQueuedLogs();

        // Send out a batch event
        \$this->dispatchBatchScheduledEvent(\$config, \$event, \$logs);

        // Update log entries and clear from memory
        \$this->eventLogger->persistCollection(\$logs)
            ->clearCollection(\$logs);
    }

    /**
     * @throws IntervalNotConfiguredException
     */
    private function getRescheduleDate(LeadEventLog \$leadEventLog): \\DateTimeInterface
    {
        \$rescheduleDate = new \\DateTime();
        \$logInterval    = \$leadEventLog->getRescheduleInterval();

        if (\$logInterval) {
            return \$rescheduleDate->add(\$logInterval);
        }

        \$defaultIntervalString = \$this->coreParametersHelper->get(\x27campaign_time_wait_on_event_false\x27);

        if (!\$defaultIntervalString) {
            throw new IntervalNotConfiguredException(\x27No Interval has been set on the lead event log nor as campaign_time_wait_on_event_false config value.\x27);
        }

        try {
            return \$rescheduleDate->add(new \\DateInterval(\$defaultIntervalString));
        } catch (\\Exception) {
            // Bad interval
            throw new IntervalNotConfiguredException(\"\x27{\$defaultIntervalString}\x27 is not valid interval string for campaign_time_wait_on_event_false config key.\");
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
        return "@bundles/CampaignBundle/Executioner/Scheduler/EventScheduler.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/Scheduler/EventScheduler.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/Scheduler/EventScheduler.php");
    }
}
