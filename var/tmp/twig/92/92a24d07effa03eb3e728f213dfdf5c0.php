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

/* @bundles/CampaignBundle/Executioner/Scheduler/Mode/Interval.php */
class __TwigTemplate_dba68090c4bd70276e97e304d02da32f extends Template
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

namespace Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\DAO\\GroupExecutionDateDAO;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Psr\\Log\\LoggerInterface;

class Interval implements ScheduleModeInterface
{
    public const LOG_DATE_FORMAT = \x27Y-m-d H:i:s T\x27;

    private ?\\DateTimeZone \$defaultTimezone = null;

    public function __construct(
        private LoggerInterface \$logger,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    /**
     * @throws NotSchedulableException
     */
    public function getExecutionDateTime(Event \$event, \\DateTimeInterface \$compareFromDateTime, \\DateTimeInterface \$comparedToDateTime): \\DateTimeInterface
    {
        \$interval = \$event->getTriggerInterval();
        \$unit     = \$event->getTriggerIntervalUnit();

        try {
            \$this->logger->debug(
                \x27CAMPAIGN: (\x27.\$event->getId().\x27) Adding interval of \x27.\$interval.\$unit.\x27 to \x27.\$comparedToDateTime->format(self::LOG_DATE_FORMAT)
            );
            /** @var \\DateTime \$comparedToDateTime */
            \$comparedToDateTime->add((new DateTimeHelper())->buildInterval(\$interval, \$unit));
        } catch (\\Exception \$exception) {
            \$this->logger->error(\x27CAMPAIGN: Determining interval scheduled failed with \"\x27.\$exception->getMessage().\x27\"\x27);

            throw new NotSchedulableException(\$exception->getMessage());
        }

        if (\$comparedToDateTime > \$compareFromDateTime) {
            \$this->logger->debug(
                \x27CAMPAIGN: (\x27.\$event->getId().\x27) \x27.\$comparedToDateTime->format(self::LOG_DATE_FORMAT).\x27 is later than \x27
                .\$compareFromDateTime->format(self::LOG_DATE_FORMAT).\x27 and thus returning \x27.\$comparedToDateTime->format(self::LOG_DATE_FORMAT)
            );

            // the event is to be scheduled based on the time interval
            return \$comparedToDateTime;
        }

        \$this->logger->debug(
            \x27CAMPAIGN: (\x27.\$event->getId().\x27) \x27.\$comparedToDateTime->format(self::LOG_DATE_FORMAT).\x27 is earlier than \x27
            .\$compareFromDateTime->format(self::LOG_DATE_FORMAT).\x27 and thus returning \x27.\$compareFromDateTime->format(self::LOG_DATE_FORMAT)
        );

        return \$compareFromDateTime;
    }

    /**
     * @return \\DateTimeInterface
     *
     * @throws NotSchedulableException
     */
    public function validateExecutionDateTime(LeadEventLog \$log, \\DateTimeInterface \$compareFromDateTime)
    {
        \$event         = \$log->getEvent();
        \$dateTriggered = clone \$log->getDateTriggered();

        if (!\$this->isContactSpecificExecutionDateRequired(\$event)) {
            return \$this->getExecutionDateTime(\$event, \$compareFromDateTime, \$dateTriggered);
        }

        \$interval      = \$event->getTriggerInterval();
        \$unit          = \$event->getTriggerIntervalUnit();

        if (\$interval && \$unit) {
            /** @var \\DateTime \$dateTriggered */
            \$dateTriggered->add((new DateTimeHelper())->buildInterval(\$interval, \$unit));
        }

        if (\$dateTriggered < \$compareFromDateTime) {
            \$this->logger->debug(
                sprintf(\x27CAMPAIGN: (%s) %s is earlier than %s and thus setting %s\x27, \$event->getId(), \$dateTriggered->format(self::LOG_DATE_FORMAT), \$compareFromDateTime->format(self::LOG_DATE_FORMAT), \$compareFromDateTime->format(self::LOG_DATE_FORMAT))
            );
            \$dateTriggered = clone \$compareFromDateTime;
        }

        \$hour      = \$event->getTriggerHour();
        \$startTime = \$event->getTriggerRestrictedStartHour();
        \$endTime   = \$event->getTriggerRestrictedStopHour();
        \$dow       = \$event->getTriggerRestrictedDaysOfWeek();

        return \$this->getGroupExecutionDateTime(\$event->getId(), \$log->getLead(), \$dateTriggered, \$hour, \$startTime, \$endTime, \$dow);
    }

    /**
     * @return GroupExecutionDateDAO[]
     */
    public function groupContactsByDate(Event \$event, ArrayCollection \$contacts, \\DateTimeInterface \$executionDate, ?\\DateTimeInterface \$compareFromDateTime = null): array
    {
        \$groupedExecutionDates = [];
        \$hour                  = \$event->getTriggerHour();
        \$startTime             = \$event->getTriggerRestrictedStartHour();
        \$endTime               = \$event->getTriggerRestrictedStopHour();
        \$daysOfWeek            = \$event->getTriggerRestrictedDaysOfWeek();

        /** @var Lead \$contact */
        foreach (\$contacts as \$contact) {
            \$groupExecutionDate = \$this->getGroupExecutionDateTime(
                \$event->getId(),
                \$contact,
                \$executionDate,
                \$hour,
                \$startTime,
                \$endTime,
                \$daysOfWeek
            );
            \$key = \$groupExecutionDate->format(DateTimeHelper::FORMAT_DB);
            if (!isset(\$groupedExecutionDates[\$key])) {
                \$groupedExecutionDates[\$key] = new GroupExecutionDateDAO(\$groupExecutionDate);
            }

            \$groupedExecutionDates[\$key]->addContact(\$contact);
        }

        return \$groupedExecutionDates;
    }

    /**
     * Checks if an event has a relative time configured.
     */
    public function isContactSpecificExecutionDateRequired(Event \$event): bool
    {
        if (\$this->isTriggerModeOptimized(\$event)) {
            return true;
        }

        if (!\$this->isTriggerModeInterval(\$event) || \$this->isRestrictedToDailyScheduling(\$event) || \$this->hasTimeRelatedRestrictions(\$event) || \$this->isNegativePath(\$event)) {
            return false;
        }

        return true;
    }

    private function isTriggerModeInterval(Event \$event): bool
    {
        return Event::TRIGGER_MODE_INTERVAL === \$event->getTriggerMode();
    }

    private function isTriggerModeOptimized(Event \$event): bool
    {
        return Event::TRIGGER_MODE_OPTIMIZED === \$event->getTriggerMode();
    }

    private function isRestrictedToDailyScheduling(Event \$event): bool
    {
        return !in_array(\$event->getTriggerIntervalUnit(), [\x27i\x27, \x27h\x27, \x27d\x27, \x27m\x27, \x27y\x27])
            && empty(\$event->getTriggerRestrictedDaysOfWeek());
    }

    private function hasTimeRelatedRestrictions(Event \$event): bool
    {
        return null === \$event->getTriggerHour()
            && (null === \$event->getTriggerRestrictedStartHour() || null === \$event->getTriggerRestrictedStopHour())
            && empty(\$event->getTriggerRestrictedDaysOfWeek());
    }

    private function isNegativePath(Event \$event): bool
    {
        if (\$event->getParent()) {
            return Event::TYPE_DECISION === \$event->getParent()->getEventType() && Event::TYPE_ACTION === \$event->getEventType() && Event::PATH_INACTION === \$event->getDecisionPath();
        }

        return false;
    }

    /**
     * @return \\DateTimeInterface
     */
    private function getGroupExecutionDateTime(
        \$eventId,
        Lead \$contact,
        \\DateTimeInterface \$compareFromDateTime,
        ?\\DateTimeInterface \$hour = null,
        ?\\DateTimeInterface \$startTime = null,
        ?\\DateTimeInterface \$endTime = null,
        array \$daysOfWeek = [],
    ) {
        \$this->logger->debug(
            sprintf(\x27CAMPAIGN: Comparing calculated executed time for event ID %s and contact ID %s with %s\x27, \$eventId, \$contact->getId(), \$compareFromDateTime->format(\x27Y-m-d H:i:s e\x27))
        );

        if (\$hour) {
            \$this->logger->debug(
                sprintf(\x27CAMPAIGN: Scheduling event ID %s for contact ID %s based on hour of %s\x27, \$eventId, \$contact->getId(), \$hour->format(\x27H:i e\x27))
            );
            \$groupDateTime = \$this->getExecutionDateTimeFromHour(\$contact, \$hour, \$eventId, \$compareFromDateTime);
        } elseif (\$startTime && \$endTime) {
            \$this->logger->debug(
                sprintf(
                    \x27CAMPAIGN: Scheduling event ID %s for contact ID %s based on hour range of %s to %s\x27,
                    \$eventId,
                    \$contact->getId(),
                    \$startTime->format(\x27H:i e\x27),
                    \$endTime->format(\x27H:i e\x27)
                )
            );

            \$groupDateTime = \$this->getExecutionDateTimeBetweenHours(\$contact, \$startTime, \$endTime, \$eventId, \$compareFromDateTime);
        } else {
            \$this->logger->debug(
                sprintf(\x27CAMPAIGN: Scheduling event ID %s for contact ID %s without hour restrictions.\x27, \$eventId, \$contact->getId())
            );

            \$groupDateTime = clone \$compareFromDateTime;
        }

        if ([] !== \$daysOfWeek) {
            \$this->logger->debug(
                sprintf(
                    \x27CAMPAIGN: Scheduling event ID %s for contact ID %s based on DOW restrictions of %s\x27,
                    \$eventId,
                    \$contact->getId(),
                    implode(\x27,\x27, \$daysOfWeek)
                )
            );

            if (in_array(7, \$daysOfWeek, true) || in_array(\x277\x27, \$daysOfWeek, true)) {
                throw new \\LogicException(\x27The Mautic accepts only 0-6 as day of week (0 is Sunday).\x27);
            }

            // Schedule for the next day of the week if applicable
            while (!in_array((int) \$groupDateTime->format(\x27w\x27), \$daysOfWeek)) {
                /** @var \\DateTime \$groupDateTime */
                \$groupDateTime->modify(\x27+1 day\x27);
            }
        }

        return \$groupDateTime;
    }

    /**
     * @return \\DateTimeInterface
     */
    private function getExecutionDateTimeFromHour(Lead \$contact, \\DateTimeInterface \$hour, \$eventId, \\DateTimeInterface \$compareFromDateTime)
    {
        /** @var \\DateTime \$groupHour */
        \$groupHour = clone \$hour;

        /** @var \\DateTime \$groupExecutionDate */
        \$groupExecutionDate = \$this->getGroupExecutionDateWithTimeZone(\$contact, \$eventId, \$compareFromDateTime);
        \$groupExecutionDate->setTime((int) \$groupExecutionDate->format(\x27H\x27), (int) \$groupExecutionDate->format(\x27i\x27));

        \$testGroupHour = clone \$groupExecutionDate;
        \$testGroupHour->setTime(\$groupHour->format(\x27H\x27), \$groupHour->format(\x27i\x27));

        if (\$groupExecutionDate <= \$testGroupHour) {
            // Schedule for the configured hour today if it\x27s not passed yet.
            return \$testGroupHour;
        }

        // Execute rigt away if the hour has passed.
        return \$groupExecutionDate;
    }

    /**
     * @return \\DateTimeInterface
     */
    private function getExecutionDateTimeBetweenHours(
        Lead \$contact,
        \\DateTimeInterface \$startTime,
        \\DateTimeInterface \$endTime,
        \$eventId,
        \\DateTimeInterface \$compareFromDateTime,
    ) {
        /* @var \\DateTime \$startTime */
        \$startTime = clone \$startTime;
        /* @var \\DateTime \$endTime */
        \$endTime   = clone \$endTime;

        if (\$endTime < \$startTime) {
            // End time is after start time so switch them
            \$tempStartTime = clone \$startTime;
            \$startTime     = clone \$endTime;
            \$endTime       = clone \$tempStartTime;
            unset(\$tempStartTime);
        }

        /** @var \\DateTime \$groupExecutionDate */
        \$groupExecutionDate = \$this->getGroupExecutionDateWithTimeZone(\$contact, \$eventId, \$compareFromDateTime);

        // Is the time between the start and end hours?
        \$testStartDateTime = clone \$groupExecutionDate;
        \$testStartDateTime->setTime(\$startTime->format(\x27H\x27), \$startTime->format(\x27i\x27));

        \$testStopDateTime = clone \$groupExecutionDate;
        \$testStopDateTime->setTime(\$endTime->format(\x27H\x27), \$endTime->format(\x27i\x27));

        if (\$groupExecutionDate < \$testStartDateTime) {
            // Too early so set it to the start date
            return \$testStartDateTime;
        }

        if (\$groupExecutionDate >= \$testStopDateTime) {
            // Too late so try again tomorrow
            \$groupExecutionDate->modify(\x27+1 day\x27)->setTime((int) \$startTime->format(\x27H\x27), (int) \$startTime->format(\x27i\x27));
        }

        return \$groupExecutionDate;
    }

    /**
     * @return \\DateTimeZone
     */
    private function getDefaultTimezone()
    {
        if (\$this->defaultTimezone) {
            return \$this->defaultTimezone;
        }

        \$this->defaultTimezone = new \\DateTimeZone(
            \$this->coreParametersHelper->getDefaultTimezone()
        );

        return \$this->defaultTimezone;
    }

    private function getGroupExecutionDateWithTimeZone(Lead \$contact, int \$eventId, \\DateTimeInterface \$compareFromDateTime): \\DateTimeInterface
    {
        /** @var \\DateTime \$groupExecutionDate */
        \$groupExecutionDate = clone \$compareFromDateTime;
        \$contactTimezone    = \$this->getDefaultTimezone();
        // Set execution to UTC
        if (\$timezone = \$contact->getTimezone()) {
            try {
                // Set the group\x27s timezone to the contact\x27s
                \$contactTimezone = new \\DateTimeZone(\$timezone);

                \$this->logger->debug(
                    \x27CAMPAIGN: (\x27.\$eventId.\x27) Setting \x27.\$timezone.\x27 for contact \x27.\$contact->getId()
                );
            } catch (\\Exception) {
                // Timezone is not recognized so use the default
                \$this->logger->debug(
                    \x27CAMPAIGN: (\x27.\$eventId.\x27) \x27.\$timezone.\x27 for contact \x27.\$contact->getId().\x27 is not recognized\x27
                );
            }
        }

        \$groupExecutionDate->setTimezone(\$contactTimezone);

        return \$groupExecutionDate;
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
        return "@bundles/CampaignBundle/Executioner/Scheduler/Mode/Interval.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/Scheduler/Mode/Interval.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/Scheduler/Mode/Interval.php");
    }
}
