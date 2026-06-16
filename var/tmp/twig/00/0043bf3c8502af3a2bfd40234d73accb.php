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

/* @bundles/LeadBundle/Event/LeadTimelineEvent.php */
class __TwigTemplate_08f6698204a1e1ca15122df6083fb866 extends Template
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

namespace Mautic\\LeadBundle\\Event;

use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Contracts\\EventDispatcher\\Event;

class LeadTimelineEvent extends Event
{
    /**
     * Container with all filtered events.
     *
     * @var array
     */
    protected \$events = [];

    /**
     * Container with all registered events types.
     *
     * @var array
     */
    protected \$eventTypes = [];

    /**
     * Array of filters
     *  search => (string) search term
     *  includeEvents => (array) event types to include
     *  excludeEvents => (array) event types to exclude.
     *
     * @var mixed[]
     */
    protected array \$filters;

    /**
     * @var array<string, int>
     */
    protected \$totalEvents = [];

    /**
     * @var array
     */
    protected \$totalEventsByUnit = [];

    /**
     * @var bool
     */
    protected \$countOnly = false;

    /**
     * @var \\DateTimeInterface|null
     */
    protected \$dateFrom;

    /**
     * @var \\DateTimeInterface|null
     */
    protected \$dateTo;

    /**
     * Time unit to group counts by (M = month, D = day, Y = year, null = no grouping).
     *
     * @var string
     */
    protected \$groupUnit;

    /**
     * @var ChartQuery
     */
    protected \$chartQuery;

    /**
     * @var bool
     */
    protected \$fetchTypesOnly = false;

    /**
     * @var array
     */
    protected \$serializerGroups = [
        \x27ipAddressList\x27,
    ];

    /**
     * @param Lead|null   \$lead        Lead entity for the lead the timeline is being generated for
     * @param int         \$page
     * @param int         \$limit       Limit per type
     * @param bool        \$forTimeline
     * @param string|null \$siteDomain
     */
    public function __construct(
        protected ?Lead \$lead = null,
        array \$filters = [],
        protected ?array \$orderBy = null,
        protected \$page = 1,
        protected \$limit = 25,
        protected \$forTimeline = true,
        protected \$siteDomain = null,
    ) {
        \$this->filters = !empty(\$filters)
            ? \$filters
            :
            [
                \x27search\x27        => \x27\x27,
                \x27includeEvents\x27 => [],
                \x27excludeEvents\x27 => [],
            ];

        if (!empty(\$filters[\x27dateFrom\x27])) {
            \$this->dateFrom = (\$filters[\x27dateFrom\x27] instanceof \\DateTime) ? \$filters[\x27dateFrom\x27] : new \\DateTime(\$filters[\x27dateFrom\x27]);
        }

        if (!empty(\$filters[\x27dateTo\x27])) {
            \$this->dateTo = (\$filters[\x27dateTo\x27] instanceof \\DateTime) ? \$filters[\x27dateTo\x27] : new \\DateTime(\$filters[\x27dateTo\x27]);
        }
    }

    /**
     * Add an event to the container.
     *
     * The data should be an associative array with the following data:
     * \x27event\x27     => string    The event name
     * \x27timestamp\x27 => \\DateTime The timestamp of the event
     * \x27extra\x27     => array     An optional array of extra data for the event
     *
     * @param array \$data Data array for the table
     */
    public function addEvent(array \$data): void
    {
        if (\$this->countOnly) {
            // BC support for old format
            if (\$this->groupUnit && \$this->chartQuery) {
                \$countData = [
                    [
                        \x27date\x27  => \$data[\x27timestamp\x27],
                        \x27count\x27 => 1,
                    ],
                ];

                \$count = \$this->chartQuery->completeTimeData(\$countData);
                \$this->addToCounter(\$data[\x27event\x27], \$count);
            } else {
                if (!isset(\$this->totalEvents[\$data[\x27event\x27]])) {
                    \$this->totalEvents[\$data[\x27event\x27]] = 0;
                }
                ++\$this->totalEvents[\$data[\x27event\x27]];
            }
        } else {
            if (!isset(\$this->events[\$data[\x27event\x27]])) {
                \$this->events[\$data[\x27event\x27]] = [];
            }

            if (!\$this->isForTimeline()) {
                // standardize the payload
                \$keepThese = [
                    \x27event\x27      => true,
                    \x27eventId\x27    => true,
                    \x27eventLabel\x27 => true,
                    \x27eventType\x27  => true,
                    \x27timestamp\x27  => true,
                    \x27contactId\x27  => true,
                    \x27extra\x27      => true,
                ];

                \$data = array_intersect_key(\$data, \$keepThese);

                // Rename extra to details
                if (isset(\$data[\x27extra\x27])) {
                    \$data[\x27details\x27] = \$data[\x27extra\x27];
                    \$data[\x27details\x27] = \$this->prepareDetailsForAPI(\$data[\x27details\x27]);
                    unset(\$data[\x27extra\x27]);
                }

                // Ensure a full URL
                if (\$this->siteDomain && isset(\$data[\x27eventLabel\x27]) && is_array(\$data[\x27eventLabel\x27]) && isset(\$data[\x27eventLabel\x27][\x27href\x27])) {
                    // If this does not have a http, then assume a Mautic URL
                    if (!str_contains(\$data[\x27eventLabel\x27][\x27href\x27], \x27://\x27)) {
                        \$data[\x27eventLabel\x27][\x27href\x27] = \$this->siteDomain.\$data[\x27eventLabel\x27][\x27href\x27];
                    }
                }
            }

            if (empty(\$data[\x27eventId\x27])) {
                // Every entry should have an eventId so generate one if the listener itself didn\x27t handle this
                \$data[\x27eventId\x27] = \$this->generateEventId(\$data);
            }

            \$this->events[\$data[\x27event\x27]][] = \$data;
        }
    }

    /**
     * Fetch the events.
     *
     * @return array Events sorted by timestamp with most recent event first
     */
    public function getEvents()
    {
        if (empty(\$this->events)) {
            return [];
        }

        \$events = call_user_func_array(\x27array_merge\x27, array_values(\$this->events));

        foreach (\$events as &\$e) {
            if (!\$e[\x27timestamp\x27] instanceof \\DateTime) {
                \$dt             = new DateTimeHelper(\$e[\x27timestamp\x27], \x27Y-m-d H:i:s\x27, \x27UTC\x27);
                \$e[\x27timestamp\x27] = \$dt->getDateTime();
                unset(\$dt);
            }
        }

        if (!empty(\$this->orderBy)) {
            usort(
                \$events,
                function (\$a, \$b) {
                    switch (\$this->orderBy[0]) {
                        case \x27eventLabel\x27:
                            \$aLabel = \x27\x27;
                            if (isset(\$a[\x27eventLabel\x27])) {
                                \$aLabel = (is_array(\$a[\x27eventLabel\x27])) ? \$a[\x27eventLabel\x27][\x27label\x27] : \$a[\x27eventLabel\x27];
                            }

                            \$bLabel = \x27\x27;
                            if (isset(\$b[\x27eventLabel\x27])) {
                                \$bLabel = (is_array(\$b[\x27eventLabel\x27])) ? \$b[\x27eventLabel\x27][\x27label\x27] : \$b[\x27eventLabel\x27];
                            }

                            return strnatcmp(\$aLabel, \$bLabel);

                        case \x27timestamp\x27:
                            if (\$a[\x27timestamp\x27] == \$b[\x27timestamp\x27]) {
                                \$aPriority = isset(\$a[\x27eventPriority\x27]) ? (int) \$a[\x27eventPriority\x27] : 0;
                                \$bPriority = isset(\$b[\x27eventPriority\x27]) ? (int) \$b[\x27eventPriority\x27] : 0;

                                return \$aPriority - \$bPriority;
                            }

                            return \$a[\x27timestamp\x27] < \$b[\x27timestamp\x27] ? -1 : 1;
                    }
                }
            );

            if (\x27DESC\x27 == \$this->orderBy[1]) {
                \$events = array_reverse(\$events);
            }
        }

        return \$events;
    }

    /**
     * Get the max number of pages for pagination.
     *
     * @return float|int
     */
    public function getMaxPage()
    {
        if (!\$this->totalEvents) {
            return 1;
        }

        // Find the type that has the largest number of total records
        \$largest = max(\$this->totalEvents);

        // Max page is \$largest / \$limit
        return (\$largest) ? ceil(\$largest / \$this->limit) : 1;
    }

    /**
     * Add an event type to the container.
     *
     * @param string \$eventTypeKey  Identifier of the event type
     * @param string \$eventTypeName Name of the event type for humans
     */
    public function addEventType(\$eventTypeKey, \$eventTypeName): void
    {
        \$this->eventTypes[\$eventTypeKey] = \$eventTypeName;
    }

    /**
     * Fetch the event types.
     *
     * @return array of available types
     */
    public function getEventTypes()
    {
        natcasesort(\$this->eventTypes);

        return \$this->eventTypes;
    }

    /**
     * Fetch the filter array for queries.
     *
     * @return array of wanted filteres. Empty == all
     */
    public function getEventFilters()
    {
        return \$this->filters[\x27search\x27];
    }

    /**
     * Fetch the order for queries.
     *
     * @return array|null
     */
    public function getEventOrder()
    {
        return \$this->orderBy;
    }

    /**
     * Fetch start/limit for queries.
     */
    public function getEventLimit(): array
    {
        return [
            \x27leadId\x27 => (\$this->lead instanceof Lead) ? \$this->lead->getId() : null,
            \x27limit\x27  => \$this->limit,
            \x27start\x27  => (1 >= \$this->page) ? 0 : (\$this->page - 1) * \$this->limit,
        ];
    }

    public function getQueryOptions(): array
    {
        return array_merge(
            [
                \x27search\x27     => \$this->filters[\x27search\x27],
                \x27order\x27      => \$this->orderBy,
                \x27paginated\x27  => !\$this->countOnly,
                \x27unitCounts\x27 => \$this->countOnly && \$this->groupUnit,
                \x27unit\x27       => \$this->groupUnit,
                \x27fromDate\x27   => \$this->dateFrom,
                \x27toDate\x27     => \$this->dateTo,
                \x27chartQuery\x27 => \$this->chartQuery,
            ],
            \$this->getEventLimit()
        );
    }

    /**
     * Fetches the lead being acted on.
     *
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * Returns the lead ID if any.
     */
    public function getLeadId(): ?int
    {
        return (\$this->lead instanceof Lead) ? \$this->lead->getId() : null;
    }

    /**
     * Determine if an event type should be included.
     *
     * @param bool \$inclusive
     */
    public function isApplicable(\$eventType, \$inclusive = false): bool
    {
        if (\$this->fetchTypesOnly) {
            return false;
        }

        if (in_array(\$eventType, \$this->filters[\x27excludeEvents\x27])) {
            return false;
        }

        if (!empty(\$this->filters[\x27includeEvents\x27])) {
            if (!in_array(\$eventType, \$this->filters[\x27includeEvents\x27])) {
                return false;
            }
        } elseif (\$inclusive) {
            return false;
        }

        return true;
    }

    /**
     * Check if the event is getting an engagement count only.
     *
     * @return bool
     */
    public function isEngagementCount()
    {
        return \$this->countOnly;
    }

    /**
     * Get the date range to get counts by.
     */
    public function getCountDateRange(): array
    {
        return [\x27from\x27 => \$this->dateFrom, \x27to\x27 => \$this->dateTo];
    }

    /**
     * Get the unit counts are to be grouped by.
     *
     * @return string
     */
    public function getCountGroupingUnit()
    {
        return \$this->groupUnit;
    }

    /**
     * Get total number of events for pagination.
     *
     * @return mixed[]
     */
    public function getEventCounter(): array
    {
        // BC support for old formats
        foreach (\$this->events as \$type => \$events) {
            if (!isset(\$this->totalEvents[\$type])) {
                \$this->totalEvents[\$type] = count(\$events);
            }
        }

        \$counter = [
            \x27total\x27 => array_sum(\$this->totalEvents),
        ];

        if (\$this->countOnly && \$this->groupUnit) {
            \$counter[\x27byUnit\x27] = \$this->totalEventsByUnit;
        }

        return \$counter;
    }

    /**
     * Add to the event counters.
     *
     * @param int|array \$count
     */
    public function addToCounter(\$eventType, \$count): void
    {
        if (!isset(\$this->totalEvents[\$eventType])) {
            \$this->totalEvents[\$eventType] = 0;
        }

        if (is_array(\$count)) {
            if (isset(\$count[\x27total\x27])) {
                \$this->totalEvents[\$eventType] += \$count[\x27total\x27];
            } elseif (\$this->isEngagementCount() && \$this->groupUnit) {
                // Group counts across events by unit
                foreach (\$count as \$key => \$data) {
                    if (!isset(\$this->totalEventsByUnit[\$key])) {
                        \$this->totalEventsByUnit[\$key] = 0;
                    }
                    \$this->totalEventsByUnit[\$key] += (int) \$data;
                    \$this->totalEvents[\$eventType] += (int) \$data;
                }
            } else {
                \$this->totalEvents[\$eventType] = array_sum(\$count);
            }
        } else {
            \$this->totalEvents[\$eventType] += (int) \$count;
        }
    }

    /**
     * Subtract from the total counter if there is an event that was skipped for whatever reason.
     */
    public function subtractFromCounter(\$eventType, \$count = 1): void
    {
        \$this->totalEvents[\$eventType] -= \$count;
    }

    /**
     * Calculate engagement counts only.
     */
    public function setCountOnly(\\DateTime \$dateFrom, \\DateTime \$dateTo, \$groupUnit = null, ?ChartQuery \$chartQuery = null): void
    {
        \$this->countOnly  = true;
        \$this->dateFrom   = \$dateFrom;
        \$this->dateTo     = \$dateTo;
        \$this->groupUnit  = \$groupUnit;
        \$this->chartQuery = \$chartQuery;
    }

    /**
     * Get chart query helper to format dates.
     *
     * @return ChartQuery
     */
    public function getChartQuery()
    {
        return \$this->chartQuery;
    }

    /**
     * Check if the data is to be display for the contact\x27s timeline or used for the API.
     *
     * @return bool
     */
    public function isForTimeline()
    {
        return \$this->forTimeline;
    }

    /**
     * Add a serializer group for API formatting.
     */
    public function addSerializerGroup(\$group): void
    {
        if (is_array(\$group)) {
            \$this->serializerGroups = array_merge(
                \$this->serializerGroups,
                \$group
            );
        } else {
            \$this->serializerGroups[\$group] = \$group;
        }
    }

    /**
     * @return array
     */
    public function getSerializerGroups()
    {
        return \$this->serializerGroups;
    }

    /**
     * Will cause isApplicable to return false for all in order to just compile a list of event types.
     */
    public function fetchTypesOnly(): void
    {
        \$this->fetchTypesOnly = true;
    }

    /**
     * Convert all snake case keys o camel case for API congruency.
     */
    private function prepareDetailsForAPI(array \$details): array
    {
        foreach (\$details as \$key => &\$detailValues) {
            if (is_array(\$detailValues)) {
                \$this->prepareDetailsForAPI(\$detailValues);
            }

            if (\x27lead_id\x27 === \$key) {
                // Don\x27t include this as it should be included in parent as contactId
                unset(\$details[\$key]);
                continue;
            }

            if (strstr(\$key, \x27_\x27)) {
                \$newKey           = lcfirst(str_replace(\x27_\x27, \x27\x27, ucwords(\$key, \x27_\x27)));
                \$details[\$newKey] = \$details[\$key];
                unset(\$details[\$key]);
            }
        }

        return \$details;
    }

    /**
     * Generate something consistent for this event to identify this log entry.
     */
    private function generateEventId(array \$data): string
    {
        return \$data[\x27eventType\x27].hash(\x27crc32\x27, json_encode(\$data), false);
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
        return "@bundles/LeadBundle/Event/LeadTimelineEvent.php";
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
        return new Source("", "@bundles/LeadBundle/Event/LeadTimelineEvent.php", "/var/www/html/mautic/app/bundles/LeadBundle/Event/LeadTimelineEvent.php");
    }
}
