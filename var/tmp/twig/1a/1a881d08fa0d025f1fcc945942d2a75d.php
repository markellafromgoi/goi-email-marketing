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

/* @bundles/LeadBundle/Entity/TimelineTrait.php */
class __TwigTemplate_c995e57b988819220bdb4b6b852a9a8b extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\Serializer;

trait TimelineTrait
{
    /**
     * @param QueryBuilder \$query                 DBAL QueryBuilder
     * @param array<mixed> \$options               Query optons from LeadTimelineEvent
     * @param string       \$eventNameColumn       Name of column to sort event name by
     * @param string       \$timestampColumn       Name of column to sort timestamp by
     * @param array<mixed> \$serializedColumns     Array of columns to unserialize
     * @param array<mixed> \$dateTimeColumns       Array of columns to be converted to \\DateTime
     * @param mixed|null   \$resultsParserCallback Callback to custom parse results
     * @param string|null  \$secondaryOrdering     Name of column for secondary sort
     *
     * @return array<mixed>
     */
    private function getTimelineResults(
        QueryBuilder \$query,
        array \$options,
        \$eventNameColumn,
        \$timestampColumn,
        \$serializedColumns = [],
        \$dateTimeColumns = [],
        \$resultsParserCallback = null,
        ?string \$secondaryOrdering = null,
    ) {
        if (!empty(\$options[\x27unitCounts\x27])) {
            [\$tablePrefix, \$column] = explode(\x27.\x27, \$timestampColumn);

            // Get counts grouped by unit based on date range
            /** @var ChartQuery \$cq */
            \$cq = \$options[\x27chartQuery\x27];
            \$cq->modifyTimeDataQuery(\$query, \$column, \$tablePrefix);
            \$cq->applyDateFilters(\$query, \$column, \$tablePrefix);
            \$data = \$query->executeQuery()->fetchAllAssociative();

            return \$cq->completeTimeData(\$data);
        }

        if (!empty(\$options[\x27fromDate\x27]) && !empty(\$options[\x27toDate\x27])) {
            \$query->andWhere(\$timestampColumn.\x27 BETWEEN :dateFrom AND :dateTo\x27)
                ->setParameter(\x27dateFrom\x27, \$options[\x27fromDate\x27]->format(\x27Y-m-d H:i:s\x27))
                ->setParameter(\x27dateTo\x27, \$options[\x27toDate\x27]->format(\x27Y-m-d H:i:s\x27));
        } elseif (!empty(\$options[\x27fromDate\x27])) {
            \$query->andWhere(\$query->expr()->gte(\$timestampColumn, \x27:dateFrom\x27))
                ->setParameter(\x27dateFrom\x27, \$options[\x27fromDate\x27]->format(\x27Y-m-d H:i:s\x27));
        } elseif (!empty(\$options[\x27toDate\x27])) {
            \$query->andWhere(\$query->expr()->lte(\$timestampColumn, \x27:dateTo\x27))
                ->setParameter(\x27dateTo\x27, \$options[\x27toDate\x27]->format(\x27Y-m-d H:i:s\x27));
        }

        if (isset(\$options[\x27leadIds\x27])) {
            \$leadColumn = \$this->getTableAlias().\x27.lead_id\x27;
            \$query->addSelect(\$leadColumn);
            \$query->andWhere(
                \$query->expr()->in(\$leadColumn, \$options[\x27leadIds\x27])
            );
        }

        if (isset(\$options[\x27order\x27])) {
            [\$orderBy, \$orderByDir] = \$options[\x27order\x27];

            \$orderBy    = match (\$orderBy) {
                \x27eventLabel\x27 => \$eventNameColumn,
                default      => \$timestampColumn,
            };
            \$orderByDir = \x27ASC\x27 === strtoupper((string) \$orderByDir) ? \x27ASC\x27 : \x27DESC\x27;

            \$query->orderBy(\$orderBy, \$orderByDir);

            if (\$secondaryOrdering) {
                \$query->addOrderBy(\$secondaryOrdering, \$orderByDir);
            }
        }

        if (!empty(\$options[\x27limit\x27])) {
            \$query->setMaxResults(\$options[\x27limit\x27]);
            if (!empty(\$options[\x27start\x27])) {
                \$query->setFirstResult(\$options[\x27start\x27]);
            }
        }

        \$results = \$query->executeQuery()->fetchAllAssociative();

        if (!empty(\$serializedColumns) || !empty(\$dateTimeColumns) || is_callable(\$resultsParserCallback)) {
            // Convert to array or \\DateTime since we\x27re using DBAL here
            foreach (\$results as &\$result) {
                foreach (\$serializedColumns as \$col) {
                    if (isset(\$result[\$col])) {
                        \$result[\$col] = (null == \$result[\$col]) ? [] : Serializer::decode(\$result[\$col]);
                    }
                }

                foreach (\$dateTimeColumns as \$col) {
                    if (isset(\$result[\$col]) && !empty(\$result[\$col])) {
                        \$dt           = new DateTimeHelper(\$result[\$col], \x27Y-m-d H:i:s\x27, \x27UTC\x27);
                        \$result[\$col] = \$dt->getLocalDateTime();
                        unset(\$dt);
                    }
                }

                if (is_callable(\$resultsParserCallback)) {
                    \$resultsParserCallback(\$result);
                }
            }
        }

        if (!empty(\$options[\x27paginated\x27])) {
            // Get a total count along with results
            \$query->resetQueryParts([\x27select\x27, \x27orderBy\x27])
                ->setFirstResult(0)
                ->setMaxResults(null)
                ->select(\x27count(*)\x27);

            \$total = \$query->executeQuery()->fetchOne();

            return [
                \x27total\x27   => \$total,
                \x27results\x27 => \$results,
            ];
        }

        return \$results;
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
        return "@bundles/LeadBundle/Entity/TimelineTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/TimelineTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/TimelineTrait.php");
    }
}
