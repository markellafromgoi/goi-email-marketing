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

/* @bundles/CampaignBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_2a250cde4ec880a16faeea01e3d63123 extends Template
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

namespace Mautic\\CampaignBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Report\\DncReportService;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\Event\\ReportGraphEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_CAMPAIGN_LEAD_EVENT_LOG = \x27campaign_lead_event_log\x27;

    public function __construct(
        private CompanyReportData \$companyReportData,
        private DncReportService \$dncReportService,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ReportEvents::REPORT_ON_BUILD          => [\x27onReportBuilder\x27, 0],
            ReportEvents::REPORT_ON_GENERATE       => [\x27onReportGenerate\x27, 0],
            ReportEvents::REPORT_ON_GRAPH_GENERATE => [\x27onReportGraphGenerate\x27, 0],
            ReportEvents::REPORT_ON_DISPLAY        => [\x27onReportDisplay\x27, 0],
        ];
    }

    /**
     * Add available tables and columns to the report builder lookup.
     */
    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$event->checkContext(self::CONTEXT_CAMPAIGN_LEAD_EVENT_LOG)) {
            return;
        }

        \$prefix           = \x27log.\x27;
        \$aliasPrefix      = \x27log_\x27;
        \$campaignPrefix   = \x27c.\x27;
        \$eventPrefix      = \x27e.\x27;
        \$eventAliasPrefix = \x27e_\x27;
        \$catPrefix        = \x27cat.\x27;
        \$leadPrefix       = \x27l.\x27;

        \$columns = [
            // Log columns
            \$prefix.\x27date_triggered\x27 => [
                \x27label\x27          => \x27mautic.report.campaign.log.date_triggered\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27alias\x27          => \$aliasPrefix.\x27date_triggered\x27,
                \x27groupByFormula\x27 => \x27DATE(\x27.\$prefix.\x27date_triggered)\x27,
            ],
            \$prefix.\x27is_scheduled\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.log.is_scheduled\x27,
                \x27type\x27  => \x27boolean\x27,
                \x27alias\x27 => \$aliasPrefix.\x27is_scheduled\x27,
            ],
            \$prefix.\x27trigger_date\x27 => [
                \x27label\x27          => \x27mautic.report.campaign.log.trigger_date\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27alias\x27          => \$aliasPrefix.\x27trigger_date\x27,
                \x27groupByFormula\x27 => \x27DATE(\x27.\$prefix.\x27trigger_date)\x27,
            ],
            \$prefix.\x27system_triggered\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.log.system_triggered\x27,
                \x27type\x27  => \x27boolean\x27,
                \x27alias\x27 => \$aliasPrefix.\x27system_triggered\x27,
            ],
            \$prefix.\x27non_action_path_taken\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.log.non_action_path_taken\x27,
                \x27type\x27  => \x27boolean\x27,
                \x27alias\x27 => \$aliasPrefix.\x27non_action_path_taken\x27,
            ],
            \$prefix.\x27channel\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.log.channel\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \$aliasPrefix.\x27channel\x27,
            ],
            \$prefix.\x27channel_id\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.log.channel_id\x27,
                \x27type\x27  => \x27int\x27,
                \x27alias\x27 => \$aliasPrefix.\x27channel_id\x27,
            ],
            \$prefix.\x27rotation\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.rotation\x27,
                \x27type\x27  => \x27int\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27rotation\x27,
            ],

            // Event columns
            \$eventPrefix.\x27name\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.name\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27name\x27,
            ],
            \$eventPrefix.\x27description\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.description\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27description\x27,
            ],
            \$eventPrefix.\x27type\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.type\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27type\x27,
            ],
            \$eventPrefix.\x27event_type\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.event_type\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27event_type\x27,
            ],
            \$eventPrefix.\x27trigger_date\x27 => [
                \x27label\x27          => \x27mautic.report.campaign.event.trigger_date\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27alias\x27          => \$eventAliasPrefix.\x27trigger_date\x27,
                \x27groupByFormula\x27 => \x27DATE(\x27.\$eventPrefix.\x27trigger_date)\x27,
            ],
            \$eventPrefix.\x27trigger_mode\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.trigger_mode\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27trigger_mode\x27,
            ],
            \$eventPrefix.\x27channel\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.channel\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27channel\x27,
            ],
            \$eventPrefix.\x27channel_id\x27 => [
                \x27label\x27 => \x27mautic.report.campaign.event.channel_id\x27,
                \x27type\x27  => \x27int\x27,
                \x27alias\x27 => \$eventAliasPrefix.\x27channel_id\x27,
            ],
        ];

        \$companyColumns = \$this->companyReportData->getCompanyData();

        \$commonColumnsAndFilters = array_merge(
            \$columns,
            \$event->getStandardColumns(\$campaignPrefix, [], \x27mautic_campaign_action\x27),
            \$event->getCategoryColumns(\$catPrefix),
            \$event->getLeadColumns(\$leadPrefix),
            \$event->getIpColumn(),
            \$event->getChannelColumns(),
            \$companyColumns
        );
        \$reportColumns = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncColumns());
        \$reportFilters = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncFilters());

        \$data = [
            \x27display_name\x27 => \x27mautic.campaign.events\x27,
            \x27columns\x27      => \$reportColumns,
            \x27filters\x27      => \$reportFilters,
        ];
        \$event->addTable(self::CONTEXT_CAMPAIGN_LEAD_EVENT_LOG, \$data);

        // Register graphs
        // \$event->addGraph(\$context, \x27line\x27, \x27mautic.page.graph.line.hits\x27);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext(self::CONTEXT_CAMPAIGN_LEAD_EVENT_LOG)) {
            return;
        }

        \$qb = \$event->getQueryBuilder();

        \$qb->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27)
            ->leftJoin(\x27log\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27c.id = log.campaign_id\x27)
            ->leftJoin(\x27log\x27, MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27e\x27, \x27e.id = log.event_id\x27);

        \$event
            ->addLeadLeftJoin(\$qb, \x27log\x27)
            ->addIpAddressLeftJoin(\$qb, \x27log\x27)
            ->addCategoryLeftJoin(\$qb, \x27c\x27, \x27cat\x27)
            ->addChannelLeftJoins(\$qb, \x27log\x27);

        if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
            \$event->addCompanyLeftJoin(\$qb);
        }

        \$event->applyDateFilters(\$qb, \x27date_triggered\x27, \x27log\x27);

        \$event->setQueryBuilder(\$qb);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGraphGenerate(ReportGraphEvent \$event): void
    {
        if (!\$event->checkContext(self::CONTEXT_CAMPAIGN_LEAD_EVENT_LOG)) {
            return;
        }

        \$graphs = \$event->getRequestedGraphs();
        \$qb     = \$event->getQueryBuilder();

        foreach (\$graphs as \$g) {
            \$options      = \$event->getOptions(\$g);
            \$queryBuilder = clone \$qb;

            /** @var ChartQuery \$chartQuery */
            \$chartQuery = clone \$options[\x27chartQuery\x27];
            \$chartQuery->applyDateFilters(\$queryBuilder, \x27date_triggered\x27, \x27log\x27);

            switch (\$g) {
                /*
                case \x27mautic.page.graph.line.hits\x27:
                    \$chart = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$chartQuery->modifyTimeDataQuery(\$queryBuilder, \x27date_hit\x27, \x27ph\x27);
                    \$hits = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\$g), \$hits);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;

                    \$event->setGraph(\$g, \$data);
                    break;
                */
            }

            unset(\$queryBuilder);
        }
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        \$data = \$event->getData();

        if (\$event->checkContext([self::CONTEXT_CAMPAIGN_LEAD_EVENT_LOG])) {
            \$data = \$this->dncReportService->processDncStatusDisplay(\$data);
        }

        \$event->setData(\$data);
        unset(\$data);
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
        return "@bundles/CampaignBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/ReportSubscriber.php");
    }
}
