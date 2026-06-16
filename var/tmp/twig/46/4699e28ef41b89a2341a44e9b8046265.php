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

/* @bundles/CoreBundle/Helper/Chart/ChartQuery.php */
class __TwigTemplate_def784301bfa358df04bd6b8fc4e5bd3 extends Template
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

namespace Mautic\\CoreBundle\\Helper\\Chart;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Doctrine\\GeneratedColumn\\GeneratedColumn;
use Mautic\\CoreBundle\\Doctrine\\Provider\\GeneratedColumnsProviderInterface;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

/**
 * Methods to get the chart data as native queries to get better performance and work with date/time native SQL queries.
 */
class ChartQuery extends AbstractChart
{
    private DateTimeHelper \$dateTimeHelper;

    private ?GeneratedColumnsProviderInterface \$generatedColumnProvider = null;

    /**
     * Match date/time unit to a SQL datetime format
     * {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}.
     *
     * @var array
     */
    protected \$sqlFormats = [
        \x27s\x27 => \x27Y-m-d H:i:s\x27,
        \x27i\x27 => \x27Y-m-d H:i:00\x27,
        \x27H\x27 => \x27Y-m-d H:00:00\x27,
        \x27d\x27 => \x27Y-m-d 00:00:00\x27,
        \x27D\x27 => \x27Y-m-d 00:00:00\x27, // (\x27D\x27 is BC. Can be removed when all charts use this class)
        \x27W\x27 => \x27Y-m-d 00:00:00\x27,
        \x27m\x27 => \x27Y-m-01 00:00:00\x27,
        \x27M\x27 => \x27Y-m-00 00:00:00\x27, // (\x27M\x27 is BC. Can be removed when all charts use this class)
        \x27Y\x27 => \x27Y-01-01 00:00:00\x27,
    ];

    /**
     * Match date/time unit to a MySql datetime format
     * {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * {@link dev.mysql.com/doc/refman/5.5/en/date-and-time-functions.html#function_date-format}.
     *
     * @var array
     */
    protected \$mysqlTimeUnits = [
        \x27s\x27 => \x27%Y-%m-%d %H:%i:%s\x27,
        \x27i\x27 => \x27%Y-%m-%d %H:%i\x27,
        \x27H\x27 => \x27%Y-%m-%d %H:00\x27,
        \x27d\x27 => \x27%Y-%m-%d\x27,
        \x27D\x27 => \x27%Y-%m-%d\x27, // (\x27D\x27 is BC. Can be removed when all charts use this class)
        \x27W\x27 => \x27%Y %U\x27,
        \x27m\x27 => \x27%Y-%m\x27,
        \x27M\x27 => \x27%Y-%m\x27, // (\x27M\x27 is BC. Can be removed when all charts use this class)
        \x27Y\x27 => \x27%Y\x27,
    ];

    /**
     * Possible values are \x27d\x27/\x27H\x27/\x27i\x27/\x27i\x27/\x27W\x27/\x27m\x27/\x27Y\x27.
     *
     * @see DateRangeUnitTrait::getTimeUnitFromDateRange()
     *
     * @param string|null \$unit
     */
    public function __construct(
        protected Connection \$connection,
        \\DateTime \$dateFrom,
        \\DateTime \$dateTo,
        \$unit = null,
    ) {
        \$this->dateTimeHelper = new DateTimeHelper();
        \$this->unit           = \$unit ?? \$this->getTimeUnitFromDateRange(\$dateFrom, \$dateTo);
        \$this->isTimeUnit     = in_array(\$this->unit, [\x27H\x27, \x27i\x27, \x27s\x27]);
        \$this->setDateRange(\$dateFrom, \$dateTo);
    }

    public function setGeneratedColumnProvider(GeneratedColumnsProviderInterface \$generatedColumnProvider): void
    {
        \$this->generatedColumnProvider = \$generatedColumnProvider;
    }

    /**
     * Apply where filters to the query.
     *
     * @param QueryBuilder \$query
     * @param array        \$filters
     */
    public function applyFilters(&\$query, \$filters): void
    {
        if (\$filters && is_array(\$filters)) {
            foreach (\$filters as \$column => \$value) {
                \$valId = \$column.\x27_val\x27;

                // Special case: Lead list filter
                if (\x27leadlist_id\x27 === \$column) {
                    \$query->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27lll\x27, \x27lll.lead_id = \x27.\$value[\x27list_column_name\x27]);
                    \$query->andWhere(\x27lll.leadlist_id = :\x27.\$valId);
                    \$query->setParameter(\$valId, \$value[\x27value\x27]);
                } elseif (isset(\$value[\x27expression\x27]) && method_exists(\$query->expr(), \$value[\x27expression\x27])) {
                    \$query->andWhere(\$query->expr()->{\$value[\x27expression\x27]}(\$column));
                    if (isset(\$value[\x27value\x27])) {
                        \$query->setParameter(\$valId, \$value[\x27value\x27]);
                    }
                } elseif (isset(\$value[\x27subquery\x27])) {
                    \$query->andWhere(\$value[\x27subquery\x27]);
                } else {
                    \$column = str_replace(\x27t.\x27, \x27\x27, \$column);
                    \$valId  = str_replace(\x27t.\x27, \x27\x27, \$valId);
                    if (is_array(\$value)) {
                        \$query->andWhere(\$query->expr()->in(\x27t.\x27.\$column, \$value));
                    } else {
                        \$query->andWhere(\x27t.\x27.\$column.\x27 = :\x27.\$valId);
                        \$query->setParameter(\$valId, \$value);
                    }
                }
            }
        }
    }

    /**
     * Apply date filters to the query.
     *
     * @param QueryBuilder \$query
     * @param string       \$dateColumn
     * @param string       \$tablePrefix
     */
    public function applyDateFilters(&\$query, \$dateColumn, \$tablePrefix = \x27t\x27): void
    {
        // Check if the date filters have already been applied
        if (\$parameters = \$query->getParameters()) {
            if (array_key_exists(\x27dateTo\x27, \$parameters) || array_key_exists(\x27dateFrom\x27, \$parameters)) {
                return;
            }
        }

        if (\$dateColumn) {
            \$generatedColumn = \$this->getGeneratedColumnForDateColumn(\$query, (string) \$dateColumn, (string) \$tablePrefix);

            if (\$generatedColumn) {
                \$dateColumn = \$generatedColumn->getFilterDateColumn() ?: \$dateColumn;
            }

            if (\$this->dateFrom && \$this->dateTo) {
                // Between is faster so if we know both dates...
                /** @var \\DateTime \$dateFrom */
                \$dateFrom = clone \$this->dateFrom;
                /** @var \\DateTime \$dateTo */
                \$dateTo   = clone \$this->dateTo;
                if (\$this->isTimeUnit) {
                    \$dateFrom->setTimeZone(new \\DateTimeZone(\x27UTC\x27));
                }
                if (\$this->isTimeUnit) {
                    \$dateTo->setTimeZone(new \\DateTimeZone(\x27UTC\x27));
                }
                \$query->andWhere(\$tablePrefix.\x27.\x27.\$dateColumn.\x27 BETWEEN :dateFrom AND :dateTo\x27);
                \$query->setParameter(\x27dateFrom\x27, \$dateFrom->format(\x27Y-m-d H:i:s\x27));
                \$query->setParameter(\x27dateTo\x27, \$dateTo->format(\x27Y-m-d H:i:s\x27));
            } else {
                // Apply the start date/time if set
                if (\$this->dateFrom) {
                    /** @var \\DateTime \$dateFrom */
                    \$dateFrom = clone \$this->dateFrom;
                    if (\$this->isTimeUnit) {
                        \$dateFrom->setTimeZone(new \\DateTimeZone(\x27UTC\x27));
                    }
                    \$query->andWhere(\$tablePrefix.\x27.\x27.\$dateColumn.\x27 >= :dateFrom\x27);
                    \$query->setParameter(\x27dateFrom\x27, \$dateFrom->format(\x27Y-m-d H:i:s\x27));
                }

                // Apply the end date/time if set
                if (\$this->dateTo) {
                    /** @var \\DateTime \$dateTo */
                    \$dateTo = clone \$this->dateTo;
                    if (\$this->isTimeUnit) {
                        \$dateTo->setTimeZone(new \\DateTimeZone(\x27UTC\x27));
                    }
                    \$query->andWhere(\$tablePrefix.\x27.\x27.\$dateColumn.\x27 <= :dateTo\x27);
                    \$query->setParameter(\x27dateTo\x27, \$dateTo->format(\x27Y-m-d H:i:s\x27));
                }
            }
        }
    }

    /**
     * Get the right unit for current database platform.
     *
     * @param string \$unit {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     *
     * @return string
     */
    public function translateTimeUnit(\$unit = null)
    {
        if (null === \$unit) {
            \$unit = \$this->unit;
        }

        if (!isset(\$this->mysqlTimeUnits[\$unit])) {
            throw new \\UnexpectedValueException(\x27Date/Time unit \"\x27.\$unit.\x27\" is not available for MySql.\x27);
        }

        return \$this->mysqlTimeUnits[\$unit];
    }

    /**
     * Prepare database query for fetching the line time chart data.
     *
     * @param string \$table   without prefix
     * @param string \$column  name. The column must be type of datetime
     * @param array  \$filters will be added to where claues
     *
     * @return QueryBuilder
     */
    public function prepareTimeDataQuery(\$table, \$column, \$filters = [], \$countColumn = \x27*\x27, \$isEnumerable = true, bool \$useSqlOrder = true)
    {
        // Convert time unitst to the right form for current database platform
        \$query = \$this->connection->createQueryBuilder();
        \$query->from(\$this->prepareTable(\$table), \x27t\x27);

        \$this->modifyTimeDataQuery(\$query, \$column, \x27t\x27, \$countColumn, \$isEnumerable, \$useSqlOrder);
        \$this->applyFilters(\$query, \$filters);
        \$this->applyDateFilters(\$query, \$column);

        return \$query;
    }

    /**
     * Modify database query for fetching the line time chart data.
     *
     * @param string      \$column       name
     * @param string      \$tablePrefix
     * @param string      \$countColumn
     * @param bool|string \$isEnumerable true = COUNT, string sum = SUM
     */
    public function modifyTimeDataQuery(QueryBuilder \$query, \$column, \$tablePrefix = \x27t\x27, \$countColumn = \x27*\x27, \$isEnumerable = true, bool \$useSqlOrder = true): void
    {
        // Convert time units to the right form for current database platform
        \$limit         = \$this->countAmountFromDateRange();
        \$dateConstruct = \$this->getDateConstruct(\$query, \$tablePrefix, \$column);

        if (true === \$isEnumerable) {
            \$count = \x27COUNT(\x27.\$countColumn.\x27) AS count\x27;
        } elseif (\x27sum\x27 == \$isEnumerable) {
            \$count = \x27SUM(\x27.\$countColumn.\x27) AS count\x27;
        } else {
            \$count = \$countColumn.\x27 AS count\x27;
        }

        \$query->select(\$dateConstruct.\x27 AS date, \x27.\$count);
        \$query->groupBy(\$dateConstruct);
        if (\$useSqlOrder) {
            // Some queries needs to avoid this because of query performance
            \$query->orderBy(\$dateConstruct, \x27ASC\x27);
        }
        \$query->setMaxResults(\$limit);
    }

    /**
     * Fetch data for a time related dataset.
     *
     * @param string \$table   without prefix
     * @param string \$column  name. The column must be type of datetime
     * @param array  \$filters will be added to where claues
     */
    public function fetchTimeData(\$table, \$column, \$filters = []): array
    {
        \$query = \$this->prepareTimeDataQuery(\$table, \$column, \$filters);

        return \$this->loadAndBuildTimeData(\$query);
    }

    /**
     * Fetch data and sum it for a time related dataset.
     *
     * @param string \$table     without prefix
     * @param string \$column    name. The column must be type of datetime
     * @param array  \$filters   will be added to where claues
     * @param string \$sumColumn name that will be summed
     */
    public function fetchSumTimeData(\$table, \$column, \$filters, \$sumColumn): array
    {
        \$query = \$this->prepareTimeDataQuery(\$table, \$column, \$filters, \$sumColumn, \x27sum\x27);

        return \$this->loadAndBuildTimeData(\$query);
    }

    /**
     * Loads data from prepared query and builds the chart data.
     *
     * @param QueryBuilder \$query
     */
    public function loadAndBuildTimeData(\$query): array
    {
        \$rawData =  \$query->executeQuery()->fetchAllAssociative();

        return \$this->completeTimeData(\$rawData);
    }

    /**
     * Go through the raw data and add the missing times.
     */
    public function completeTimeData(\$rawData, \$countAverage = false): array
    {
        \$data          = [];
        \$averageCounts = [];
        \$oneUnit       = \$this->getUnitInterval();
        \$limit         = \$this->countAmountFromDateRange();
        /** @var \\DateTime \$previousDate */
        \$previousDate  = clone \$this->dateFrom;
        \$utcTz         = new \\DateTimeZone(\x27UTC\x27);

        // Do not let hours to mess with date comparisions.
        \$previousDate->setTime(0, 0, 0);

        if (\x27Y\x27 === \$this->unit) {
            \$previousDate->modify(\x27first day of January\x27);
        } elseif (\x27m\x27 == \$this->unit) {
            \$previousDate->modify(\x27first day of this month\x27);
        } elseif (\x27W\x27 === \$this->unit) {
            \$previousDate->modify(\x27Monday this week\x27);
        }

        // Convert data from DB to the chart.js format
        for (\$i = 0; \$i < \$limit; ++\$i) {
            \$nextDate = clone \$previousDate;

            if (\x27m\x27 === \$this->unit) {
                \$nextDate->modify(\x27first day of next month\x27);
            } elseif (\x27W\x27 === \$this->unit) {
                \$nextDate->modify(\x27Monday next week\x27);
            } else {
                \$nextDate->add(\$oneUnit);
            }

            foreach (\$rawData as \$key => &\$item) {
                if (!isset(\$item[\x27date_comparison\x27])) {
                    if (!\$item[\x27date\x27] instanceof \\DateTime) {
                        /*
                         * PHP DateTime cannot parse the Y W (ex 2016 09)
                         * format, so we transform it into d-M-Y.
                         */
                        if (\x27W\x27 === \$this->unit && isset(\$item[\x27date\x27])) {
                            [\$year, \$week]     = explode(\x27 \x27, \$item[\x27date\x27]);
                            \$newDate           = new \\DateTime();
                            \$newDate->setISODate(\$year, \$week);
                            \$item[\x27date\x27] = \$newDate->format(\x27d-M-Y\x27);
                            unset(\$newDate);
                        }

                        // Time based data from the database will always in UTC; otherwise assume local
                        // since changing the timezone could result in wrong placement
                        \$itemDate = new \\DateTime(\$item[\x27date\x27], (\$this->isTimeUnit) ? \$utcTz : \$this->timezone);
                    } else {
                        \$itemDate = clone \$item[\x27date\x27];
                    }

                    if (!\$this->isTimeUnit) {
                        // Hours do not matter so let\x27s reset to 00:00:00 for date comparison
                        \$itemDate->setTime(0, 0, 0);
                    } else {
                        // Convert to the timezone used for comparison
                        \$itemDate->setTimezone(\$this->timezone);
                    }

                    \$item[\x27date_comparison\x27] = \$itemDate;
                } else {
                    \$itemDate = \$item[\x27date_comparison\x27];
                }

                // Place the right suma is between the time unit and time unit +1
                if (isset(\$item[\x27count\x27]) && \$itemDate >= \$previousDate && \$itemDate < \$nextDate) {
                    \$data[\$i] = \$item[\x27count\x27];
                    unset(\$rawData[\$key]);
                    continue;
                }

                // Add the right item is between the time unit and time unit +1
                if (isset(\$item[\x27data\x27]) && \$itemDate >= \$previousDate && \$itemDate < \$nextDate) {
                    if (isset(\$data[\$i])) {
                        \$data[\$i] += \$item[\x27data\x27];
                        if (\$countAverage) {
                            ++\$averageCounts[\$i];
                        }
                    } else {
                        \$data[\$i] = \$item[\x27data\x27];
                        if (\$countAverage) {
                            \$averageCounts[\$i] = 1;
                        }
                    }
                    unset(\$rawData[\$key]);
                    continue;
                }
            }

            // Chart.js requires the 0 for empty data, but the array slot has to exist
            if (!isset(\$data[\$i])) {
                \$data[\$i] = 0;
                if (\$countAverage) {
                    \$averageCounts[\$i] = 0;
                }
            }

            \$previousDate = \$nextDate;
        }

        if (\$countAverage) {
            foreach (\$data as \$key => \$value) {
                if (!empty(\$averageCounts[\$key])) {
                    \$data[\$key] = round(\$data[\$key] / \$averageCounts[\$key], 2);
                }
            }
        }

        return \$data;
    }

    /**
     * Count occurences of a value in a column.
     *
     * @param string \$table        without prefix
     * @param string \$uniqueColumn name
     * @param string \$dateColumn   name
     * @param array  \$filters      will be added to where claues
     * @param array  \$options      for special behavior
     *
     * @return QueryBuilder \$query
     */
    public function getCountQuery(\$table, \$uniqueColumn, \$dateColumn = null, \$filters = [], \$options = [], \$tablePrefix = \x27t\x27)
    {
        \$query = \$this->connection->createQueryBuilder();
        \$query->from(\$this->prepareTable(\$table), \$tablePrefix);
        \$this->modifyCountQuery(\$query, \$uniqueColumn, \$dateColumn, \$tablePrefix);
        \$this->applyFilters(\$query, \$filters);
        \$this->applyDateFilters(\$query, \$dateColumn);

        return \$query;
    }

    /**
     * Modify the query to count occurences of a value in a column.
     *
     * @param string \$uniqueColumn name
     * @param array  \$options      for special behavior
     * @param string \$tablePrefix
     */
    public function modifyCountQuery(QueryBuilder &\$query, \$uniqueColumn, \$options = [], \$tablePrefix = \x27t\x27)
    {
        \$query->select(\x27COUNT(\x27.\$tablePrefix.\x27.\x27.\$uniqueColumn.\x27) AS count\x27);

        // Count only unique values
        if (!empty(\$options[\x27getUnique\x27])) {
            \$selectAlso = \x27\x27;
            if (isset(\$options[\x27selectAlso\x27])) {
                \$selectAlso = \x27, \x27.implode(\x27, \x27, \$options[\x27selectAlso\x27]);
            }
            // Modify the previous query
            \$query->select(\$tablePrefix.\x27.\x27.\$uniqueColumn.\$selectAlso);
            \$query->having(\x27COUNT(*) = 1\x27)
                ->groupBy(\$tablePrefix.\x27.\x27.\$uniqueColumn.\$selectAlso);

            // Create a new query with subquery of the previous query
            \$uniqueQuery = \$this->connection->createQueryBuilder();
            \$uniqueQuery->select(\x27COUNT(\x27.\$tablePrefix.\x27.\x27.\$uniqueColumn.\x27) AS count\x27)
                ->from(\x27(\x27.\$query->getSql().\x27)\x27, \$tablePrefix);

            // Apply params from the previous query to the new query
            \$uniqueQuery->setParameters(\$query->getParameters());

            // Replace the new query with previous query
            \$query = \$uniqueQuery;
        }

        return \$query;
    }

    /**
     * Count occurences of a value in a column.
     *
     * @param string \$table        without prefix
     * @param string \$uniqueColumn name
     * @param string \$dateColumn   name
     * @param array  \$filters      will be added to where claues
     * @param array  \$options      for special behavior
     */
    public function count(\$table, \$uniqueColumn, \$dateColumn = null, \$filters = [], \$options = []): int
    {
        \$query = \$this->getCountQuery(\$table, \$uniqueColumn, \$dateColumn, \$filters);

        return \$this->fetchCount(\$query);
    }

    /**
     * Fetch the count integet from a query.
     */
    public function fetchCount(QueryBuilder \$query): int
    {
        \$data = \$query->executeQuery()->fetchAssociative();

        return (int) \$data[\x27count\x27];
    }

    /**
     * Get the query to count how many rows is between a range of date diff in seconds.
     *
     * @param string \$table       without prefix
     * @param string \$dateColumn1
     * @param string \$dateColumn2
     * @param int    \$startSecond
     * @param int    \$endSecond
     * @param array  \$filters     will be added to where claues
     * @param string \$tablePrefix
     *
     * @return QueryBuilder \$query
     */
    public function getCountDateDiffQuery(\$table, \$dateColumn1, \$dateColumn2, \$startSecond = 0, \$endSecond = 60, \$filters = [], \$tablePrefix = \x27t\x27)
    {
        \$query = \$this->connection->createQueryBuilder();
        \$query->from(\$this->prepareTable(\$table), \$tablePrefix);
        \$this->modifyCountDateDiffQuery(\$query, \$dateColumn1, \$dateColumn2, \$startSecond, \$endSecond, \$tablePrefix);
        \$this->applyFilters(\$query, \$filters);
        \$this->applyDateFilters(\$query, \$dateColumn1);

        return \$query;
    }

    /**
     * Modify the query to count how many rows is between a range of date diff in seconds.
     *
     * @param string \$dateColumn1
     * @param string \$dateColumn2
     * @param int    \$startSecond
     * @param int    \$endSecond
     * @param string \$tablePrefix
     */
    public function modifyCountDateDiffQuery(QueryBuilder &\$query, \$dateColumn1, \$dateColumn2, \$startSecond = 0, \$endSecond = 60, \$tablePrefix = \x27t\x27): void
    {
        \$query->select(\x27COUNT(\x27.\$tablePrefix.\x27.\x27.\$dateColumn1.\x27) AS count\x27);
        \$query->where(\x27TIMESTAMPDIFF(SECOND, \x27.\$tablePrefix.\x27.\x27.\$dateColumn1.\x27, \x27.\$tablePrefix.\x27.\x27.\$dateColumn2.\x27) >= :startSecond\x27);
        \$query->andWhere(\x27TIMESTAMPDIFF(SECOND, \x27.\$tablePrefix.\x27.\x27.\$dateColumn1.\x27, \x27.\$tablePrefix.\x27.\x27.\$dateColumn2.\x27) < :endSecond\x27);

        \$query->setParameter(\x27startSecond\x27, \$startSecond);
        \$query->setParameter(\x27endSecond\x27, \$endSecond);
    }

    /**
     * Count how many rows is between a range of date diff in seconds.
     *
     * @param QueryBuilder \$query
     */
    public function fetchCountDateDiff(\$query): int
    {
        \$data = \$query->executeQuery()->fetchAssociative();

        return (int) \$data[\x27count\x27];
    }

    /**
     * @return mixed
     */
    protected function prepareTable(\$table)
    {
        if (MAUTIC_TABLE_PREFIX && str_starts_with(\$table, MAUTIC_TABLE_PREFIX)) {
            return \$table;
        }

        if (str_starts_with(\$table, \x27(\x27)) {
            return \$table;
        }

        return MAUTIC_TABLE_PREFIX.\$table;
    }

    /**
     * @param string \$tablePrefix
     * @param string \$column
     */
    private function getDateConstruct(QueryBuilder \$query, \$tablePrefix, \$column): string
    {
        \$generatedColumn = \$this->getGeneratedColumnForDateColumn(\$query, (string) \$column, (string) \$tablePrefix);

        if (\$generatedColumn) {
            return \$tablePrefix.\x27.\x27.\$generatedColumn->getColumnName();
        }

        \$dbUnit                = \$this->translateTimeUnit(\$this->unit);
        \$columnName            = \$tablePrefix.\x27.\x27.\$column;
        \$defaultTimezoneOffset = \$this->dateTimeHelper->getLocalTimezoneOffset();
        \$columnName            = \"CONVERT_TZ(\$columnName, \x27+00:00\x27, \x27{\$defaultTimezoneOffset}\x27)\";

        return \x27DATE_FORMAT(\x27.\$columnName.\x27, \\\x27\x27.\$dbUnit.\x27\\\x27)\x27;
    }

    private function getGeneratedColumnForDateColumn(QueryBuilder \$query, string \$dateColumn, string \$tablePrefix): ?GeneratedColumn
    {
        if (!\$this->generatedColumnProvider) {
            return null;
        }

        \$tableName = \$this->getTableNameByAlias(\$query, \$tablePrefix);

        try {
            return \$this->generatedColumnProvider->getGeneratedColumns()
                ->getGeneratedColumnForDateColumn(\$tableName, \$dateColumn, \$this->unit);
        } catch (\\UnexpectedValueException) {
            return null;
        }
    }

    private function getTableNameByAlias(QueryBuilder \$query, string \$alias): string
    {
        foreach (\$query->getQueryPart(\x27from\x27) as \$from) {
            \$fromAlias = \$from[\x27alias\x27] ?? null;
            \$fromTable = \$from[\x27table\x27] ?? null;

            if (\$alias === \$fromAlias && null !== \$fromTable) {
                return \$fromTable;
            }
        }

        foreach (\$query->getQueryPart(\x27join\x27) as \$joins) {
            foreach (\$joins as \$join) {
                \$joinAlias = \$join[\x27joinAlias\x27] ?? null;
                \$joinTable = \$join[\x27joinTable\x27] ?? null;

                if (\$alias === \$joinAlias && null !== \$joinTable) {
                    return \$joinTable;
                }
            }
        }

        throw new \\LogicException(sprintf(\x27Cannot find a table name for the alias \"%s\".\x27, \$alias));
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
        return "@bundles/CoreBundle/Helper/Chart/ChartQuery.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Chart/ChartQuery.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Chart/ChartQuery.php");
    }
}
