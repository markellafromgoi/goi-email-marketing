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

/* @bundles/LeadBundle/Segment/Stat/ChartQuery/SegmentContactsLineChartQuery.php */
class __TwigTemplate_3755c7f0b1fe694887db951acac6243a extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Stat\\ChartQuery;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\LeadBundle\\Entity\\LeadEventLog;
use Mautic\\LeadBundle\\Segment\\Exception\\SegmentNotFoundException;

class SegmentContactsLineChartQuery extends ChartQuery
{
    /**
     * @var int
     */
    private \$segmentId;

    private ?array \$addedEventLogStats = null;

    private ?array \$removedEventLogStats = null;

    /**
     * @param string|null \$unit
     *
     * @throws SegmentNotFoundException
     */
    public function __construct(
        Connection \$connection,
        \\DateTime \$dateFrom,
        \\DateTime \$dateTo,
        private array \$filters = [],
        \$unit = null,
    ) {
        \$this->connection = \$connection;
        \$this->dateFrom   = \$dateFrom;
        \$this->dateTo     = \$dateTo;
        \$this->unit       = \$unit;

        if (!isset(\$this->filters[\x27leadlist_id\x27][\x27value\x27])) {
            throw new SegmentNotFoundException(\x27Segment ID required\x27);
        }
        \$this->segmentId  = \$this->filters[\x27leadlist_id\x27][\x27value\x27];
        parent::__construct(\$connection, \$dateFrom, \$dateTo, \$unit);
    }

    public function setDateRange(\\DateTimeInterface \$dateFrom, \\DateTimeInterface \$dateTo): void
    {
        parent::setDateRange(\$dateFrom, \$dateTo);
        \$this->init();
    }

    public function getTotalStats(int \$total): array
    {
        \$totalCountDateTo = \$this->getTotalToDateRange(\$total);
        // count array SUM and then reverse
        // require start from end and  substract added/removed logs
        \$sums     = array_reverse(ArrayHelper::sub(\$this->getAddedEventLogStats(), \$this->getRemovedEventLogStats()));
        \$totalSum = 0;
        \$totals   = array_map(function (\$sum) use (\$totalCountDateTo, &\$totalSum) {
            \$total = \$totalCountDateTo - \$totalSum;
            \$totalSum += \$sum;
            if (\$total > -1) {
                return \$total;
            }

            return 0;
        }, \$sums);

        return array_reverse(\$totals);
    }

    /**
     * Return total of contact to date end of graph.
     */
    private function getTotalToDateRange(int \$total): int
    {
        \$queryForTotal = clone \$this;
        // try figure out total count in dateTo
        \$queryForTotal->setDateRange(\$this->dateTo, new \\DateTime());

        return \$total - array_sum(ArrayHelper::sub(\$queryForTotal->getAddedEventLogStats(), \$queryForTotal->getRemovedEventLogStats()));
    }

    /**
     * Get data about add/remove from segment based on LeadEventLog.
     *
     * @param string \$action
     */
    public function getDataFromLeadEventLog(\$action): array
    {
        \$qb = \$this->prepareTimeDataQuery(
            \x27lead_event_log\x27,
            \x27date_added\x27,
            [
                \x27object\x27    => \x27segment\x27,
                \x27bundle\x27    => \x27lead\x27,
                \x27action\x27    => \$action,
                \x27object_id\x27 => \$this->segmentId,
            ]
        );
        \$qb = \$this->optimizeSearchInLeadEventLog(\$qb);

        return \$this->loadAndBuildTimeData(\$qb);
    }

    /**
     * @return int
     */
    public function getSegmentId()
    {
        return \$this->segmentId;
    }

    /**
     * @return array
     */
    public function getAddedEventLogStats()
    {
        return \$this->addedEventLogStats;
    }

    /**
     * @return array
     */
    public function getRemovedEventLogStats()
    {
        return \$this->removedEventLogStats;
    }

    /**
     * Init basic stats.
     */
    private function init(): void
    {
        \$this->addedEventLogStats   = \$this->getDataFromLeadEventLog(\x27added\x27);
        \$this->removedEventLogStats = \$this->getDataFromLeadEventLog(\x27removed\x27);
    }

    private function optimizeSearchInLeadEventLog(QueryBuilder \$qb): QueryBuilder
    {
        \$fromPart             = \$qb->getQueryPart(\x27from\x27);
        \$fromPart[0][\x27alias\x27] = sprintf(\x27%s USE INDEX (%s)\x27, \$fromPart[0][\x27alias\x27], MAUTIC_TABLE_PREFIX.LeadEventLog::INDEX_SEARCH);
        \$qb->resetQueryPart(\x27from\x27);
        \$qb->from(\$fromPart[0][\x27table\x27], \$fromPart[0][\x27alias\x27]);

        return \$qb;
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
        return "@bundles/LeadBundle/Segment/Stat/ChartQuery/SegmentContactsLineChartQuery.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Stat/ChartQuery/SegmentContactsLineChartQuery.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Stat/ChartQuery/SegmentContactsLineChartQuery.php");
    }
}
