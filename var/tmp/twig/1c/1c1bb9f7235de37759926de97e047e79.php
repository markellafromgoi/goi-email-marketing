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

/* @bundles/AssetBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_ae17b11531f3dd5fd8a4f12258cecd91 extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Mautic\\AssetBundle\\Entity\\DownloadRepository;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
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
    public const CONTEXT_ASSET          = \x27assets\x27;

    public const CONTEXT_ASSET_DOWNLOAD = \x27asset.downloads\x27;

    public function __construct(
        private CompanyReportData \$companyReportData,
        private DownloadRepository \$downloadRepository,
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
        if (!\$event->checkContext([self::CONTEXT_ASSET, self::CONTEXT_ASSET_DOWNLOAD])) {
            return;
        }

        // Assets
        \$prefix  = \x27a.\x27;
        \$columns = [
            \$prefix.\x27download_count\x27 => [
                \x27alias\x27 => \x27download_count\x27,
                \x27label\x27 => \x27mautic.asset.report.download_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27unique_download_count\x27 => [
                \x27alias\x27 => \x27unique_download_count\x27,
                \x27label\x27 => \x27mautic.asset.report.unique_download_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27alias\x27 => [
                \x27label\x27 => \x27mautic.core.alias\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27lang\x27 => [
                \x27label\x27 => \x27mautic.core.language\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27title\x27 => [
                \x27label\x27 => \x27mautic.core.title\x27,
                \x27type\x27  => \x27string\x27,
            ],
        ];

        \$columns = array_merge(
            \$columns,
            \$event->getStandardColumns(\$prefix, [\x27name\x27], \x27mautic_asset_action\x27),
            \$event->getCategoryColumns()
        );

        \$event->addTable(
            self::CONTEXT_ASSET,
            [
                \x27display_name\x27 => \x27mautic.asset.assets\x27,
                \x27columns\x27      => \$columns,
            ]
        );

        if (\$event->checkContext([self::CONTEXT_ASSET_DOWNLOAD])) {
            // asset downloads calculate this columns
            \$columns[\$prefix.\x27download_count\x27][\x27formula\x27]        = \x27COUNT(ad.id)\x27;
            \$columns[\$prefix.\x27unique_download_count\x27][\x27formula\x27] = \x27COUNT(DISTINCT ad.lead_id)\x27;

            // Downloads
            \$downloadPrefix  = \x27ad.\x27;
            \$downloadColumns = [
                \$downloadPrefix.\x27date_download\x27 => [
                    \x27label\x27          => \x27mautic.asset.report.download.date_download\x27,
                    \x27type\x27           => \x27datetime\x27,
                    \x27groupByFormula\x27 => \x27DATE(\x27.\$downloadPrefix.\x27date_download)\x27,
                ],
                \$downloadPrefix.\x27code\x27 => [
                    \x27label\x27 => \x27mautic.asset.report.download.code\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$downloadPrefix.\x27referer\x27 => [
                    \x27label\x27 => \x27mautic.core.referer\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$downloadPrefix.\x27source\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$downloadPrefix.\x27source_id\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source_id\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \$downloadPrefix.\x27utm_campaign\x27 => [
                    \x27label\x27 => \x27mautic.report.field.utm_campaign\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$downloadPrefix.\x27utm_content\x27 => [
                    \x27label\x27 => \x27mautic.report.field.utm_content\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$downloadPrefix.\x27utm_medium\x27 => [
                    \x27label\x27 => \x27mautic.report.field.utm_medium\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$downloadPrefix.\x27utm_source\x27 => [
                    \x27label\x27 => \x27mautic.report.field.utm_source\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$downloadPrefix.\x27utm_term\x27 => [
                    \x27label\x27 => \x27mautic.report.field.utm_term\x27,
                    \x27type\x27  => \x27string\x27,
                ],
            ];

            \$companyColumns          = \$this->companyReportData->getCompanyData();
            \$commonColumnsAndFilters = array_merge(
                \$columns,
                \$downloadColumns,
                \$event->getCampaignByChannelColumns(),
                \$event->getLeadColumns(),
                \$event->getIpColumn(),
                \$companyColumns
            );

            \$assetDownloadColumns = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncColumns());
            \$assetDownloadFilters = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncFilters());

            \$event->addTable(
                self::CONTEXT_ASSET_DOWNLOAD,
                [
                    \x27display_name\x27 => \x27mautic.asset.report.downloads.table\x27,
                    \x27columns\x27      => \$assetDownloadColumns,
                    \x27filters\x27      => \$assetDownloadFilters,
                ],
                self::CONTEXT_ASSET
            );

            // Add Graphs
            \$context = self::CONTEXT_ASSET_DOWNLOAD;
            \$event->addGraph(\$context, \x27line\x27, \x27mautic.asset.graph.line.downloads\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.asset.table.most.downloaded\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.asset.table.top.referrers\x27);
            \$event->addGraph(\$context, \x27pie\x27, \x27mautic.asset.graph.pie.statuses\x27, [\x27translate\x27 => false]);
        }
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::CONTEXT_ASSET, self::CONTEXT_ASSET_DOWNLOAD])) {
            return;
        }

        \$queryBuilder = \$event->getQueryBuilder();

        if (\$event->checkContext(self::CONTEXT_ASSET)) {
            \$queryBuilder->from(MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27);
            \$event->addCategoryLeftJoin(\$queryBuilder, \x27a\x27);
        } elseif (\$event->checkContext(self::CONTEXT_ASSET_DOWNLOAD)) {
            \$event->applyDateFilters(\$queryBuilder, \x27date_download\x27, \x27ad\x27);

            \$queryBuilder->from(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27, \x27ad\x27)
                ->leftJoin(\x27ad\x27, MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27, \x27a.id = ad.asset_id\x27);
            \$event->addCategoryLeftJoin(\$queryBuilder, \x27a\x27);
            \$event->addLeadLeftJoin(\$queryBuilder, \x27ad\x27);
            \$event->addIpAddressLeftJoin(\$queryBuilder, \x27ad\x27);
            \$event->addCampaignByChannelJoin(\$queryBuilder, \x27a\x27, \x27asset\x27);

            if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
                \$event->addCompanyLeftJoin(\$queryBuilder);
            }

            if (!\$event->hasGroupBy()) {
                \$queryBuilder->groupBy(\x27ad.id\x27);
            }
        }

        \$event->setQueryBuilder(\$queryBuilder);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGraphGenerate(ReportGraphEvent \$event): void
    {
        // Context check, we only want to fire for Lead reports
        if (!\$event->checkContext(self::CONTEXT_ASSET_DOWNLOAD)) {
            return;
        }

        \$graphs = \$event->getRequestedGraphs();
        \$qb     = \$event->getQueryBuilder();

        foreach (\$graphs as \$g) {
            \$options      = \$event->getOptions(\$g);
            \$queryBuilder = clone \$qb;
            \$chartQuery   = clone \$options[\x27chartQuery\x27];
            \$chartQuery->applyDateFilters(\$queryBuilder, \x27date_download\x27, \x27ad\x27);

            switch (\$g) {
                case \x27mautic.asset.graph.line.downloads\x27:
                    \$chart = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$chartQuery->modifyTimeDataQuery(\$queryBuilder, \x27date_download\x27, \x27ad\x27);
                    \$downloads = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\$g), \$downloads);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;

                    \$event->setGraph(\$g, \$data);
                    break;
                case \x27mautic.asset.table.most.downloaded\x27:
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->downloadRepository->getMostDownloaded(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-download-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_asset_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
                case \x27mautic.asset.table.top.referrers\x27:
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->downloadRepository->getTopReferrers(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-download-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_asset_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
                case \x27mautic.asset.graph.pie.statuses\x27:
                    \$items                  = \$this->downloadRepository->getHttpStatuses(\$queryBuilder);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-earth-line\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
            }

            unset(\$queryBuilder);
        }
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        \$data = \$event->getData();

        if (\$event->checkContext([self::CONTEXT_ASSET_DOWNLOAD])) {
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
        return "@bundles/AssetBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/ReportSubscriber.php");
    }
}
