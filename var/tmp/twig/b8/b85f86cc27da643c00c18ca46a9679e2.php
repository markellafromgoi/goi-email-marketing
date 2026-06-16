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

/* @bundles/ReportBundle/Builder/MauticReportBuilder.php */
class __TwigTemplate_a4befc8b3e8444fde032201f70c09c7d extends Template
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

namespace Mautic\\ReportBundle\\Builder;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\ReportBundle\\Entity\\Report;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

final class MauticReportBuilder implements ReportBuilderInterface
{
    /**
     * @var array
     */
    public const OPERATORS = [
        \x27default\x27 => [
            \x27eq\x27         => \x27mautic.core.operator.equals\x27,
            \x27gt\x27         => \x27mautic.core.operator.greaterthan\x27,
            \x27gte\x27        => \x27mautic.core.operator.greaterthanequals\x27,
            \x27lt\x27         => \x27mautic.core.operator.lessthan\x27,
            \x27lte\x27        => \x27mautic.core.operator.lessthanequals\x27,
            \x27neq\x27        => \x27mautic.core.operator.notequals\x27,
            \x27like\x27       => \x27mautic.core.operator.islike\x27,
            \x27notLike\x27    => \x27mautic.core.operator.isnotlike\x27,
            \x27empty\x27      => \x27mautic.core.operator.isempty\x27,
            \x27notEmpty\x27   => \x27mautic.core.operator.isnotempty\x27,
            \x27contains\x27   => \x27mautic.core.operator.contains\x27,
            \x27startsWith\x27 => \x27mautic.core.operator.starts.with\x27,
            \x27endsWith\x27   => \x27mautic.core.operator.ends.with\x27,
        ],
        \x27bool\x27 => [
            \x27eq\x27  => \x27mautic.core.operator.equals\x27,
            \x27neq\x27 => \x27mautic.core.operator.notequals\x27,
        ],
        \x27int\x27 => [
            \x27eq\x27  => \x27mautic.core.operator.equals\x27,
            \x27gt\x27  => \x27mautic.core.operator.greaterthan\x27,
            \x27gte\x27 => \x27mautic.core.operator.greaterthanequals\x27,
            \x27lt\x27  => \x27mautic.core.operator.lessthan\x27,
            \x27lte\x27 => \x27mautic.core.operator.lessthanequals\x27,
            \x27neq\x27 => \x27mautic.core.operator.notequals\x27,
        ],
        \x27multiselect\x27 => [
            \x27in\x27    => \x27mautic.core.operator.in\x27,
            \x27notIn\x27 => \x27mautic.core.operator.notin\x27,
        ],
        \x27select\x27 => [
            \x27eq\x27  => \x27mautic.core.operator.equals\x27,
            \x27neq\x27 => \x27mautic.core.operator.notequals\x27,
        ],
        \x27text\x27 => [
            \x27eq\x27         => \x27mautic.core.operator.equals\x27,
            \x27neq\x27        => \x27mautic.core.operator.notequals\x27,
            \x27empty\x27      => \x27mautic.core.operator.isempty\x27,
            \x27notEmpty\x27   => \x27mautic.core.operator.isnotempty\x27,
            \x27like\x27       => \x27mautic.core.operator.islike\x27,
            \x27notLike\x27    => \x27mautic.core.operator.isnotlike\x27,
            \x27contains\x27   => \x27mautic.core.operator.contains\x27,
            \x27startsWith\x27 => \x27mautic.core.operator.starts.with\x27,
            \x27endsWith\x27   => \x27mautic.core.operator.ends.with\x27,
        ],
    ];

    /**
     * Standard Channel Columns.
     */
    public const CHANNEL_COLUMN_CATEGORY_ID     = \x27channel.category_id\x27;

    public const CHANNEL_COLUMN_NAME            = \x27channel.name\x27;

    public const CHANNEL_COLUMN_DESCRIPTION     = \x27channel.description\x27;

    public const CHANNEL_COLUMN_DATE_ADDED      = \x27channel.date_added\x27;

    public const CHANNEL_COLUMN_CREATED_BY      = \x27channel.created_by\x27;

    public const CHANNEL_COLUMN_CREATED_BY_USER = \x27channel.created_by_user\x27;

    private ?string \$contentTemplate = null;

    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private Connection \$db,
        private Report \$entity,
        private ChannelListHelper \$channelListHelper,
    ) {
    }

    /**
     * @return QueryBuilder
     *
     * @throws InvalidReportQueryException
     */
    public function getQuery(array \$options)
    {
        \$queryBuilder = \$this->configureBuilder(\$options);

        if (!array_key_exists(\x27select\x27, \$queryBuilder->getQueryParts())) {
            throw new InvalidReportQueryException(\x27Only SELECT statements are valid\x27);
        }

        return \$queryBuilder;
    }

    /**
     * Gets the getContentTemplate path.
     */
    public function getContentTemplate(): ?string
    {
        return \$this->contentTemplate;
    }

    /**
     * This method configures the ReportBuilder. It has to return a configured Doctrine DBAL QueryBuilder.
     *
     * @param array \$options Options array
     *
     * @return QueryBuilder
     */
    private function configureBuilder(array \$options)
    {
        \$event = new ReportGeneratorEvent(\$this->entity, \$options, \$this->db->createQueryBuilder(), \$this->channelListHelper);

        // Trigger the REPORT_ON_GENERATE event to initialize the QueryBuilder
        \$this->dispatcher->dispatch(\$event, ReportEvents::REPORT_ON_GENERATE);

        // Build the QUERY
        \$queryBuilder = \$event->getQueryBuilder();

        // Set Content Template
        \$this->contentTemplate = \$event->getContentTemplate();
        \$standardFilters       = \$this->entity->getFilters();

        // Setup filters
        if (isset(\$options[\x27dynamicFilters\x27])) {
            \$dynamicFilters = \$options[\x27dynamicFilters\x27];

            foreach (\$dynamicFilters as \$key => \$dynamicFilter) {
                foreach (\$standardFilters as \$i => \$filter) {
                    if (\$filter[\x27column\x27] === \$key && \$filter[\x27dynamic\x27]) {
                        \$value     = \$dynamicFilter[\x27value\x27];
                        \$condition = \$filter[\x27condition\x27];

                        switch (\$condition) {
                            case \x27startsWith\x27:
                                \$value = \$value.\x27%\x27;
                                break;
                            case \x27endsWith\x27:
                                \$value = \x27%\x27.\$value;
                                break;
                            case \x27like\x27:
                            case \x27notLike\x27:
                            case \x27contains\x27:
                                if (\x27notLike\x27 === \$condition) {
                                    \$dynamicFilter[\x27expr\x27] = \x27notLike\x27;
                                }

                                \$value = \x27%\x27.\$value.\x27%\x27;
                                break;
                        }

                        \$dynamicFilter[\x27value\x27] = \$value;

                        // Overwrite the standard filter with the dynamic
                        \$standardFilters[\$i] = array_merge(\$filter, \$dynamicFilter);
                    }
                }
            }
        }

        // Build WHERE clause
        if (!empty(\$standardFilters)) {
            if (!\$filterExpr = \$event->getFilterExpression()) {
                \$this->applyFilters(\$standardFilters, \$queryBuilder, \$options[\x27filters\x27]);
            } else {
                \$queryBuilder->andWhere(\$filterExpr);
            }
        }

        // Build ORDER BY clause
        if (!empty(\$options[\x27order\x27])) {
            if (is_array(\$options[\x27order\x27])) {
                if (isset(\$options[\x27order\x27][\x27column\x27])) {
                    \$queryBuilder->orderBy(\$options[\x27order\x27][\x27column\x27], \$options[\x27order\x27][\x27direction\x27]);
                } elseif (!empty(\$options[\x27order\x27][0][1])) {
                    [\$column, \$dir] = \$options[\x27order\x27];
                    \$queryBuilder->orderBy(\$column, \$dir);
                } else {
                    foreach (\$options[\x27order\x27] as \$order) {
                        \$queryBuilder->orderBy(\$order);
                    }
                }
            } else {
                \$queryBuilder->orderBy(\$options[\x27order\x27]);
            }
        } elseif (\$order = \$this->entity->getTableOrder()) {
            foreach (\$order as \$o) {
                if (!empty(\$options[\x27columns\x27][\$o[\x27column\x27]][\x27formula\x27])) {
                    \$queryBuilder->orderBy(\$options[\x27columns\x27][\$o[\x27column\x27]][\x27formula\x27], \$o[\x27direction\x27]);
                } elseif (!empty(\$o[\x27column\x27])) {
                    \$queryBuilder->orderBy(\$o[\x27column\x27], \$o[\x27direction\x27]);
                }
            }
        }

        // Build GROUP BY
        if (\$groupByOptions = \$this->entity->getGroupBy()) {
            \$groupByColumns = [];

            foreach (\$groupByOptions as \$groupBy) {
                if (isset(\$options[\x27columns\x27][\$groupBy])) {
                    \$fieldOptions = \$options[\x27columns\x27][\$groupBy];

                    if (isset(\$fieldOptions[\x27groupByFormula\x27])) {
                        \$groupByColumns[] = \$fieldOptions[\x27groupByFormula\x27];
                    } elseif (isset(\$fieldOptions[\x27formula\x27])) {
                        \$groupByColumns[] = \$fieldOptions[\x27formula\x27];
                    } else {
                        \$groupByColumns[] = \$groupBy;
                    }
                }
            }

            \$queryBuilder->addGroupBy(\$groupByColumns);
        } elseif (!empty(\$options[\x27groupby\x27]) && empty(\$groupByOptions)) {
            \$queryBuilder->addGroupBy(\$options[\x27groupby\x27]);
        }

        // Build LIMIT clause
        if (!empty(\$options[\x27limit\x27])) {
            \$queryBuilder->setFirstResult(\$options[\x27start\x27])
                ->setMaxResults(\$options[\x27limit\x27]);
        }

        if (!empty(\$options[\x27having\x27])) {
            if (is_array(\$options[\x27having\x27])) {
                foreach (\$options[\x27having\x27] as \$having) {
                    \$queryBuilder->andHaving(\$having);
                }
            } else {
                \$queryBuilder->having(\$options[\x27having\x27]);
            }
        }

        \$selectColumns = [];

        // Build SELECT clause
        if (!\$event->getSelectColumns()) {
            \$fields             = \$this->entity->getColumns();
            \$groupByColumns     = \$queryBuilder->getQueryPart(\x27groupBy\x27);
            \$groupByColumnsKeys = array_flip(\$groupByColumns);

            foreach (\$fields as \$field) {
                if (isset(\$options[\x27columns\x27][\$field])) {
                    \$fieldOptions = \$options[\x27columns\x27][\$field];

                    if (array_key_exists(\x27channelData\x27, \$fieldOptions)) {
                        \$selectText = \$this->buildCaseSelect(\$fieldOptions[\x27channelData\x27]);
                    } else {
                        // If there is a group by, and this field has groupByFormula
                        if (isset(\$fieldOptions[\x27groupByFormula\x27]) && isset(\$groupByColumnsKeys[\$fieldOptions[\x27groupByFormula\x27]])) {
                            \$selectText = \$fieldOptions[\x27groupByFormula\x27];
                        } elseif (isset(\$fieldOptions[\x27formula\x27])) {
                            \$selectText = \$fieldOptions[\x27formula\x27];
                        } else {
                            \$selectText = \$this->sanitizeColumnName(\$field);
                        }
                    }

                    // support for prefix and suffix to value in query
                    \$prefix     = \$fieldOptions[\x27prefix\x27] ?? \x27\x27;
                    \$suffix     = \$fieldOptions[\x27suffix\x27] ?? \x27\x27;
                    if (\$prefix || \$suffix) {
                        \$selectText = \x27CONCAT(\\\x27\x27.\$prefix.\x27\\\x27, \x27.\$selectText.\x27,\\\x27\x27.\$suffix.\x27\\\x27)\x27;
                    }

                    if (isset(\$fieldOptions[\x27alias\x27])) {
                        \$selectText .= \x27 AS \x27.\$fieldOptions[\x27alias\x27];
                    }

                    \$selectColumns[] = \$selectText;
                }
            }
        }

        // Generate a count query in case a formula needs total number
        \$countQuery = clone \$queryBuilder;
        \$countQuery->select(\x27COUNT(*) as count\x27);

        \$countSql = sprintf(\x27(%s)\x27, \$countQuery->getSQL());

        // Replace ";
        // line 297
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["count"]) || array_key_exists("count", $context) ? $context["count"] : (function () { throw new RuntimeError('Variable "count" does not exist.', 297, $this->source); })()), "html", null, true);
        yield " with the count query
        array_walk(\$selectColumns, function (&\$columnValue, \$columnIndex) use (\$countSql): void {
            if (str_contains(\$columnValue, \x27";
        // line 299
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["count"]) || array_key_exists("count", $context) ? $context["count"] : (function () { throw new RuntimeError('Variable "count" does not exist.', 299, $this->source); })()), "html", null, true);
        yield "\x27)) {
                \$columnValue = str_replace(\x27";
        // line 300
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["count"]) || array_key_exists("count", $context) ? $context["count"] : (function () { throw new RuntimeError('Variable "count" does not exist.', 300, $this->source); })()), "html", null, true);
        yield "\x27, \$countSql, \$columnValue);
            }
        });

        \$queryBuilder->addSelect(\$selectColumns);

        // Add Aggregators
        \$aggregators      = \$this->entity->getAggregators();
        \$aggregatorSelect = [];

        if (\$aggregators && \$groupByOptions) {
            foreach (\$aggregators as \$aggregator) {
                if (isset(\$options[\x27columns\x27][\$aggregator[\x27column\x27]]) && isset(\$options[\x27columns\x27][\$aggregator[\x27column\x27]][\x27formula\x27])) {
                    \$columnSelect = \$options[\x27columns\x27][\$aggregator[\x27column\x27]][\x27formula\x27];
                } else {
                    \$columnSelect = \$aggregator[\x27column\x27];
                }

                \$selectText = sprintf(\x27%s(%s)\x27, \$aggregator[\x27function\x27], \$columnSelect);

                \$aggregatorSelect[] = sprintf(\"%s AS \x27%s %s\x27\", \$selectText, \$aggregator[\x27function\x27], \$aggregator[\x27column\x27]);
            }

            \$queryBuilder->addSelect(\$aggregatorSelect);
        }

        return \$queryBuilder;
    }

    /**
     * Build a CASE select statement.
     *
     * @param array \$channelData [\x27channelName\x27 => [\x27prefix\x27 => XX, \x27column\x27 => \x27XX.XX\x27]
     */
    private function buildCaseSelect(array \$channelData): string
    {
        \$case = \x27CASE\x27;

        foreach (\$channelData as \$data) {
            \$case .= \x27 WHEN \x27.\$data[\x27column\x27].\x27 IS NOT NULL THEN \x27.\$data[\x27column\x27];
        }

        return \$case.\x27 ELSE NULL END \x27;
    }

    private function applyFilters(array \$filters, QueryBuilder \$queryBuilder, array \$filterDefinitions): void
    {
        \$expr     = \$queryBuilder->expr();
        \$orGroups = [];
        \$andGroup = [];

        if (count(\$filters)) {
            foreach (\$filters as \$i => \$filter) {
                \$exprFunction = \$filter[\x27expr\x27] ?? \$filter[\x27condition\x27];
                \$paramName    = sprintf(\x27i%dc%s\x27, \$i, InputHelper::alphanum(\$filter[\x27column\x27]));

                if (array_key_exists(\x27glue\x27, \$filter) && \x27or\x27 === \$filter[\x27glue\x27]) {
                    if (\$andGroup) {
                        \$orGroups[] = CompositeExpression::and(...\$andGroup);
                        \$andGroup   = [];
                    }
                }

                \$tagCondition = \$this->getTagCondition(\$filter);
                if (\$tagCondition) {
                    \$andGroup[] = \$tagCondition;
                    continue;
                }

                \$dncCondition = \$this->getDncCondition(\$filter);
                if (\$dncCondition) {
                    \$andGroup[] = \$dncCondition;
                    continue;
                }

                switch (\$exprFunction) {
                    case \x27notEmpty\x27:
                        \$andGroup[] = \$expr->isNotNull(\$filter[\x27column\x27]);
                        if (\$this->doesColumnSupportEmptyValue(\$filter, \$filterDefinitions)) {
                            \$andGroup[] = \$expr->neq(\$filter[\x27column\x27], \$expr->literal(\x27\x27));
                        }
                        break;
                    case \x27empty\x27:
                        \$expression = \$queryBuilder->expr()->or(
                            \$queryBuilder->expr()->isNull(\$filter[\x27column\x27])
                        );
                        if (\$this->doesColumnSupportEmptyValue(\$filter, \$filterDefinitions)) {
                            \$expression = \$expression->with(
                                \$queryBuilder->expr()->eq(\$filter[\x27column\x27], \$expr->literal(\x27\x27))
                            );
                        }

                        \$andGroup[] = \$expression;
                        break;
                    case \x27neq\x27:
                        \$columnValue = \":\$paramName\";
                        \$expression  = \$queryBuilder->expr()->or(
                            \$queryBuilder->expr()->isNull(\$filter[\x27column\x27]),
                            \$queryBuilder->expr()->\$exprFunction(\$filter[\x27column\x27], \$columnValue)
                        );
                        \$queryBuilder->setParameter(\$paramName, \$filter[\x27value\x27]);
                        \$andGroup[] = \$expression;
                        break;
                    default:
                        if (\x27\x27 == trim(\$filter[\x27value\x27])) {
                            // Ignore empty
                            break;
                        }

                        \$columnValue = \":\$paramName\";
                        \$type        = \$filterDefinitions[\$filter[\x27column\x27]][\x27type\x27];
                        if (isset(\$filterDefinitions[\$filter[\x27column\x27]][\x27formula\x27])) {
                            \$filter[\x27column\x27] = \$filterDefinitions[\$filter[\x27column\x27]][\x27formula\x27];
                        }

                        switch (\$type) {
                            case \x27bool\x27:
                            case \x27boolean\x27:
                                if ((int) \$filter[\x27value\x27] > 1) {
                                    // Ignore the \"reset\" value of \"2\"
                                    break 2;
                                }

                                \$queryBuilder->setParameter(\$paramName, \$filter[\x27value\x27], \x27boolean\x27);
                                break;

                            case \x27float\x27:
                                \$columnValue = (float) \$filter[\x27value\x27];
                                break;

                            case \x27int\x27:
                            case \x27integer\x27:
                                \$columnValue = (int) \$filter[\x27value\x27];
                                break;

                            case \x27text\x27:
                            case \x27string\x27:
                            case \x27email\x27:
                            case \x27url\x27:
                            case \x27datetime\x27:
                                switch (\$exprFunction) {
                                    case \x27like\x27:
                                    case \x27notLike\x27:
                                        \$filter[\x27value\x27] = !str_contains(\$filter[\x27value\x27], \x27%\x27) ? \x27%\x27.\$filter[\x27value\x27].\x27%\x27 : \$filter[\x27value\x27];
                                        break;
                                    case \x27startsWith\x27:
                                        \$exprFunction    = \x27like\x27;
                                        \$filter[\x27value\x27] = \$filter[\x27value\x27].\x27%\x27;
                                        break;
                                    case \x27endsWith\x27:
                                        \$exprFunction    = \x27like\x27;
                                        \$filter[\x27value\x27] = \x27%\x27.\$filter[\x27value\x27];
                                        break;
                                    case \x27contains\x27:
                                        \$exprFunction    = \x27like\x27;
                                        \$filter[\x27value\x27] = \x27%\x27.\$filter[\x27value\x27].\x27%\x27;
                                        break;
                                }

                                \$queryBuilder->setParameter(\$paramName, \$filter[\x27value\x27]);
                                break;

                            default:
                                \$queryBuilder->setParameter(\$paramName, \$filter[\x27value\x27]);
                        }
                        \$andGroup[] = \$expr->{\$exprFunction}(\$filter[\x27column\x27], \$columnValue);
                }
            }
        }

        if (\$orGroups) {
            // Add the remaining \$andGroup to the rest of the \$orGroups if exists so we don\x27t miss it.
            \$orGroups[] = CompositeExpression::and(...\$andGroup);
            \$queryBuilder->andWhere(CompositeExpression::or(...\$orGroups));
        } elseif (\$andGroup) {
            \$queryBuilder->andWhere(CompositeExpression::and(...\$andGroup));
        }
    }

    /**
     * @param array<string, mixed> \$filter
     */
    public function getTagCondition(array \$filter): ?string
    {
        if (\x27tag\x27 !== \$filter[\x27column\x27]) {
            return null;
        }

        \$tagSubQuery = \$this->db->createQueryBuilder();
        \$tagSubQuery->select(\x27DISTINCT lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_tags_xref\x27, \x27ltx\x27);

        if (in_array(\$filter[\x27condition\x27], [\x27in\x27, \x27notIn\x27]) && !empty(\$filter[\x27value\x27])) {
            \$tagSubQuery->where(\$tagSubQuery->expr()->in(\x27ltx.tag_id\x27, \$filter[\x27value\x27]));
        }

        if (in_array(\$filter[\x27condition\x27], [\x27in\x27, \x27notEmpty\x27])) {
            return \$tagSubQuery->expr()->in(\x27l.id\x27, \$tagSubQuery->getSQL());
        } elseif (in_array(\$filter[\x27condition\x27], [\x27notIn\x27, \x27empty\x27])) {
            return \$tagSubQuery->expr()->notIn(\x27l.id\x27, \$tagSubQuery->getSQL());
        }

        return null;
    }

    /**
     * Get the Do Not Contact (DNC) condition for a query based on the provided filter.
     *
     * @param array{
     *     column: string,
     *     condition: string,
     *     value: string[]
     * } \$filter The filter array containing \x27column\x27, \x27condition\x27, and \x27value\x27 keys
     */
    public function getDncCondition(array \$filter): ?string
    {
        if (\x27dnc_preferences\x27 !== \$filter[\x27column\x27]) {
            return null;
        }

        // Handle empty/notEmpty conditions early to avoid unnecessary processing
        if (in_array(\$filter[\x27condition\x27], [\x27empty\x27, \x27notEmpty\x27], true)) {
            \$operator = \x27empty\x27 === \$filter[\x27condition\x27] ? \x27NOT IN\x27 : \x27IN\x27;

            return sprintf(
                \x27l.id %s (SELECT DISTINCT lead_id FROM %slead_donotcontact)\x27,
                \$operator,
                MAUTIC_TABLE_PREFIX
            );
        }

        // Parse and validate filter values
        \$conditions = array_map(
            function (string \$item) {
                \$parts = explode(\x27:\x27, \$item);
                if (2 !== count(\$parts)) {
                    throw new \\InvalidArgumentException(\x27Invalid DNC filter format\x27);
                }

                return [
                    \x27channel\x27 => \$this->db->quote(\$parts[0]),
                    \x27reason\x27  => (int) \$parts[1],
                ];
            },
            \$filter[\x27value\x27]
        );

        if (empty(\$conditions)) {
            return null;
        }

        // Build the subquery
        \$dncSubQuery = \$this->db->createQueryBuilder()
            ->select(\x27DISTINCT lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27ldnc\x27)
            ->where(implode(\x27 OR \x27, array_map(
                fn (\$condition) => sprintf(
                    \x27(ldnc.channel = %s AND ldnc.reason = %d)\x27,
                    \$condition[\x27channel\x27],
                    \$condition[\x27reason\x27]
                ),
                \$conditions
            )));

        // Generate final condition
        \$operator = \x27in\x27 === \$filter[\x27condition\x27] ? \x27IN\x27 : \x27NOT IN\x27;

        return sprintf(\x27l.id %s (%s)\x27, \$operator, \$dncSubQuery->getSQL());
    }

    /**
     * We must sanitize the table aliases as they might be auto generated.
     * Aliases like \"8e296a06\" makes MySql to think it is a number.
     * Expects param in format \"table_alias.column_name\".
     */
    private function sanitizeColumnName(string \$fullColumnName): string
    {
        [\$tableAlias, \$columnName] = explode(\x27.\x27, \$fullColumnName);

        return \"`{\$tableAlias}`.`{\$columnName}`\";
    }

    /**
     * @param mixed[] \$filter
     * @param mixed[] \$filterDefinitions
     */
    private function doesColumnSupportEmptyValue(array \$filter, array \$filterDefinitions): bool
    {
        \$type = \$filterDefinitions[\$filter[\x27column\x27]][\x27type\x27] ?? null;

        return !in_array(\$type, [\x27date\x27, \x27datetime\x27], true);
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
        return "@bundles/ReportBundle/Builder/MauticReportBuilder.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  349 => 300,  345 => 299,  340 => 297,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/ReportBundle/Builder/MauticReportBuilder.php", "/var/www/html/mautic/app/bundles/ReportBundle/Builder/MauticReportBuilder.php");
    }
}
