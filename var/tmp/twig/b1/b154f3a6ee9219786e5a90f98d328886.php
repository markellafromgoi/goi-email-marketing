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

/* @bundles/PageBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_8bb3ba7ecfb03dbfbbd50536cef09968 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Report\\DncReportService;
use Mautic\\PageBundle\\Entity\\HitRepository;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\Event\\ReportGraphEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_PAGES      = \x27pages\x27;

    public const CONTEXT_PAGE_HITS  = \x27page.hits\x27;

    public const CONTEXT_VIDEO_HITS = \x27video.hits\x27;

    public function __construct(
        private CompanyReportData \$companyReportData,
        private HitRepository \$hitRepository,
        private TranslatorInterface \$translator,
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
        if (!\$event->checkContext([self::CONTEXT_PAGES, self::CONTEXT_PAGE_HITS, self::CONTEXT_VIDEO_HITS])) {
            return;
        }

        \$prefix            = \x27p.\x27;
        \$translationPrefix = \x27tp.\x27;
        \$variantPrefix     = \x27vp.\x27;

        \$columns = [
            \$prefix.\x27title\x27 => [
                \x27label\x27 => \x27mautic.core.title\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27alias\x27 => [
                \x27label\x27 => \x27mautic.core.alias\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27revision\x27 => [
                \x27label\x27 => \x27mautic.page.report.revision\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27hits\x27 => [
                \x27label\x27 => \x27mautic.page.field.hits\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27unique_hits\x27 => [
                \x27label\x27 => \x27mautic.page.field.unique_hits\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$translationPrefix.\x27id\x27 => [
                \x27label\x27 => \x27mautic.page.report.translation_parent_id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$translationPrefix.\x27title\x27 => [
                \x27label\x27 => \x27mautic.page.report.translation_parent_title\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$variantPrefix.\x27id\x27 => [
                \x27label\x27 => \x27mautic.page.report.variant_parent_id\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$variantPrefix.\x27title\x27 => [
                \x27label\x27 => \x27mautic.page.report.variant_parent_title\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27lang\x27 => [
                \x27label\x27 => \x27mautic.core.language\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27variant_start_date\x27 => [
                \x27label\x27          => \x27mautic.page.report.variant_start_date\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27groupByFormula\x27 => \x27DATE(\x27.\$prefix.\x27variant_start_date)\x27,
            ],
            \$prefix.\x27variant_hits\x27 => [
                \x27label\x27 => \x27mautic.page.report.variant_hits\x27,
                \x27type\x27  => \x27int\x27,
            ],
        ];
        \$columns = array_merge(
            \$columns,
            \$event->getStandardColumns(\x27p.\x27, [\x27name\x27, \x27description\x27], \x27mautic_page_action\x27),
            \$event->getCategoryColumns()
        );
        \$data = [
            \x27display_name\x27 => \x27mautic.page.pages\x27,
            \x27columns\x27      => \$columns,
        ];
        \$event->addTable(self::CONTEXT_PAGES, \$data);

        if (\$event->checkContext(self::CONTEXT_PAGE_HITS)) {
            \$hitPrefix   = \x27ph.\x27;
            \$redirectHit = \x27r.\x27;
            \$hitColumns  = [
                \$hitPrefix.\x27id\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.id\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \$hitPrefix.\x27date_hit\x27 => [
                    \x27label\x27          => \x27mautic.page.report.hits.date_hit\x27,
                    \x27type\x27           => \x27datetime\x27,
                    \x27groupByFormula\x27 => \x27DATE(\x27.\$hitPrefix.\x27date_hit)\x27,
                ],
                \$hitPrefix.\x27date_left\x27 => [
                    \x27label\x27          => \x27mautic.page.report.hits.date_left\x27,
                    \x27type\x27           => \x27datetime\x27,
                    \x27groupByFormula\x27 => \x27DATE(\x27.\$hitPrefix.\x27date_left)\x27,
                ],
                \$hitPrefix.\x27time_spent\x27 => [
                    \x27label\x27   => \x27mautic.page.report.hits.time_spent\x27,
                    \x27type\x27    => \x27string\x27,
                    \x27formula\x27 => \x27IF(\x27.\$hitPrefix.\x27date_left IS NOT NULL, SEC_TO_TIME(TIMESTAMPDIFF(SECOND, \x27.\$hitPrefix.\x27date_hit, \x27.\$hitPrefix.\x27date_left)), \\\x27\\\x27)\x27,
                ],
                \$hitPrefix.\x27country\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.country\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27region\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.region\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27city\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.city\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27isp\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.isp\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27organization\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.organization\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27code\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.code\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \$hitPrefix.\x27referer\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.referer\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27url\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.url\x27,
                    \x27type\x27  => \x27url\x27,
                ],
                \$hitPrefix.\x27url_title\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.url_title\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27user_agent\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.user_agent\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27remote_host\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.remote_host\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27browser_languages\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.browser_languages\x27,
                    \x27type\x27  => \x27array\x27,
                ],
                \$hitPrefix.\x27source\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27source_id\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source_id\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \$redirectHit.\x27url\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.redirect_url\x27,
                    \x27type\x27  => \x27url\x27,
                ],
                \$redirectHit.\x27hits\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.redirect_hit_count\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \$redirectHit.\x27unique_hits\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.redirect_unique_hits\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \x27ds.device\x27 => [
                    \x27label\x27 => \x27mautic.lead.device\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \x27ds.device_brand\x27 => [
                    \x27label\x27 => \x27mautic.lead.device_brand\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \x27ds.device_model\x27 => [
                    \x27label\x27 => \x27mautic.lead.device_model\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \x27ds.device_os_name\x27 => [
                    \x27label\x27 => \x27mautic.lead.device_os_name\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \x27ds.device_os_shortname\x27 => [
                    \x27label\x27 => \x27mautic.lead.device_os_shortname\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \x27ds.device_os_version\x27 => [
                    \x27label\x27 => \x27mautic.lead.device_os_version\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \x27ds.device_os_platform\x27 => [
                    \x27label\x27 => \x27mautic.lead.device_os_platform\x27,
                    \x27type\x27  => \x27string\x27,
                ],
            ];

            \$companyColumns = \$this->companyReportData->getCompanyData();

            \$commonColumnsAndFilters = array_merge(
                \$columns,
                \$hitColumns,
                \$event->getCampaignByChannelColumns(),
                \$event->getLeadColumns(),
                \$event->getIpColumn(),
                \$companyColumns
            );

            \$pageHitsColumns = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncColumns());
            \$pageHitsFilters = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncFilters());

            \$data = [
                \x27display_name\x27 => \x27mautic.page.hits\x27,
                \x27columns\x27      => \$pageHitsColumns,
                \x27filters\x27      => \$pageHitsFilters,
            ];
            \$event->addTable(self::CONTEXT_PAGE_HITS, \$data, self::CONTEXT_PAGES);

            // Register graphs
            \$context = self::CONTEXT_PAGE_HITS;
            \$event->addGraph(\$context, \x27line\x27, \x27mautic.page.graph.line.hits\x27);
            \$event->addGraph(\$context, \x27line\x27, \x27mautic.page.graph.line.time.on.site\x27);
            \$event->addGraph(\$context, \x27pie\x27, \x27mautic.page.graph.pie.time.on.site\x27, [\x27translate\x27 => false]);
            \$event->addGraph(\$context, \x27pie\x27, \x27mautic.page.graph.pie.new.vs.returning\x27);
            \$event->addGraph(\$context, \x27pie\x27, \x27mautic.page.graph.pie.devices\x27);
            \$event->addGraph(\$context, \x27pie\x27, \x27mautic.page.graph.pie.languages\x27, [\x27translate\x27 => false]);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.page.table.referrers\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.page.table.most.visited\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.page.table.most.visited.unique\x27);
        }
        if (\$event->checkContext(self::CONTEXT_VIDEO_HITS)) {
            \$hitPrefix  = \x27vh.\x27;
            \$hitColumns = [
                \$hitPrefix.\x27id\x27 => [
                    \x27label\x27 => \x27mautic.core.id\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \$hitPrefix.\x27date_hit\x27 => [
                    \x27label\x27          => \x27mautic.page.report.hits.date_hit\x27,
                    \x27type\x27           => \x27datetime\x27,
                    \x27groupByFormula\x27 => \x27DATE(\x27.\$hitPrefix.\x27date_hit)\x27,
                ],
                \$hitPrefix.\x27country\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.country\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27region\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.region\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27city\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.city\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27isp\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.isp\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27organization\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.organization\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27code\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.code\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \$hitPrefix.\x27referer\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.referer\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27url\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.url\x27,
                    \x27type\x27  => \x27url\x27,
                ],
                \$hitPrefix.\x27user_agent\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.user_agent\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27remote_host\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.remote_host\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27browser_languages\x27 => [
                    \x27label\x27 => \x27mautic.page.report.hits.browser_languages\x27,
                    \x27type\x27  => \x27array\x27,
                ],
                \$hitPrefix.\x27channel\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$hitPrefix.\x27channel_id\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source_id\x27,
                    \x27type\x27  => \x27int\x27,
                ],
                \x27time_watched\x27 => [
                    \x27label\x27   => \x27mautic.page.report.hits.time_watched\x27,
                    \x27type\x27    => \x27string\x27,
                    \x27formula\x27 => \x27if(\x27.\$hitPrefix.\x27duration = 0,\\\x27-\\\x27,SEC_TO_TIME(\x27.\$hitPrefix.\x27time_watched))\x27,
                ],
                \x27duration\x27 => [
                    \x27label\x27   => \x27mautic.page.report.hits.duration\x27,
                    \x27type\x27    => \x27string\x27,
                    \x27formula\x27 => \x27if(\x27.\$hitPrefix.\x27duration = 0,\\\x27-\\\x27,SEC_TO_TIME(\x27.\$hitPrefix.\x27duration))\x27,
                ],
            ];

            \$data = [
                \x27display_name\x27 => \x27mautic.\x27.self::CONTEXT_VIDEO_HITS,
                \x27columns\x27      => array_merge(\$hitColumns, \$event->getLeadColumns(), \$event->getIpColumn()),
            ];
            \$event->addTable(self::CONTEXT_VIDEO_HITS, \$data, \x27videos\x27);
        }
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        \$context    = \$event->getContext();
        \$qb         = \$event->getQueryBuilder();
        \$hasGroupBy = \$event->hasGroupBy();

        switch (\$context) {
            case self::CONTEXT_PAGES:
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27)
                    ->leftJoin(\x27p\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27tp\x27, \x27p.id = tp.id\x27)
                    ->leftJoin(\x27p\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27vp\x27, \x27p.id = vp.id\x27);
                \$event->addCategoryLeftJoin(\$qb, \x27p\x27);
                break;
            case self::CONTEXT_PAGE_HITS:
                \$event->applyDateFiltersWithoutNullValues(\$qb, \x27date_hit\x27, \x27ph\x27);
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27)
                    ->leftJoin(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27ph.page_id = p.id\x27)
                    ->leftJoin(\x27p\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27tp\x27, \x27p.id = tp.id\x27)
                    ->leftJoin(\x27p\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27vp\x27, \x27p.id = vp.id\x27)
                    ->leftJoin(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27page_redirects\x27, \x27r\x27, \x27r.id = ph.redirect_id\x27)
                    ->leftJoin(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27lead_devices\x27, \x27ds\x27, \x27ds.id = ph.device_id\x27);

                \$event->addIpAddressLeftJoin(\$qb, \x27ph\x27);
                \$event->addCategoryLeftJoin(\$qb, \x27p\x27);
                \$event->addLeadLeftJoin(\$qb, \x27ph\x27);
                \$event->addCampaignByChannelJoin(\$qb, \x27p\x27, \x27page\x27);

                if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
                    \$event->addCompanyLeftJoin(\$qb);
                }

                break;
            case \x27video.hits\x27:
                if (!\$hasGroupBy) {
                    \$qb->groupBy(\x27vh.id\x27);
                }
                \$event->applyDateFilters(\$qb, \x27date_hit\x27, \x27vh\x27);

                \$qb->from(MAUTIC_TABLE_PREFIX.\x27video_hits\x27, \x27vh\x27);

                \$event->addIpAddressLeftJoin(\$qb, \x27vh\x27);
                \$event->addLeadLeftJoin(\$qb, \x27vh\x27);
                break;
        }
        \$event->setQueryBuilder(\$qb);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGraphGenerate(ReportGraphEvent \$event): void
    {
        // Context check, we only want to fire for Lead reports
        if (!\$event->checkContext(self::CONTEXT_PAGE_HITS)) {
            return;
        }

        \$graphs = \$event->getRequestedGraphs();
        \$qb     = \$event->getQueryBuilder();

        foreach (\$graphs as \$g) {
            \$options      = \$event->getOptions(\$g);
            \$queryBuilder = clone \$qb;

            /** @var ChartQuery \$chartQuery */
            \$chartQuery = clone \$options[\x27chartQuery\x27];
            \$chartQuery->applyDateFilters(\$queryBuilder, \x27date_hit\x27, \x27ph\x27);

            switch (\$g) {
                case \x27mautic.page.graph.line.hits\x27:
                    \$chart = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$chartQuery->modifyTimeDataQuery(\$queryBuilder, \x27date_hit\x27, \x27ph\x27);
                    \$hits = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\$g), \$hits);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;

                    \$event->setGraph(\$g, \$data);
                    break;

                case \x27mautic.page.graph.line.time.on.site\x27:
                    \$chart = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$queryBuilder->select(\x27TIMESTAMPDIFF(SECOND, ph.date_hit, ph.date_left) as data, ph.date_hit as date\x27);
                    \$queryBuilder->andWhere(\$qb->expr()->isNotNull(\x27ph.date_left\x27));

                    \$hits = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\$g), \$hits);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;

                    \$event->setGraph(\$g, \$data);
                    break;

                case \x27mautic.page.graph.pie.time.on.site\x27:
                    \$timesOnSite = \$this->hitRepository->getDwellTimeLabels();
                    \$chart       = new PieChart();

                    foreach (\$timesOnSite as \$time) {
                        \$q = clone \$queryBuilder;
                        \$chartQuery->modifyCountDateDiffQuery(\$q, \x27date_hit\x27, \x27date_left\x27, \$time[\x27from\x27], \$time[\x27till\x27], \x27ph\x27);
                        \$data = \$chartQuery->fetchCountDateDiff(\$q);
                        \$chart->setDataset(\$time[\x27label\x27], \$data);
                    }

                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-time-line\x27,
                        ]
                    );
                    break;

                case \x27mautic.page.graph.pie.new.vs.returning\x27:
                    \$chart   = new PieChart();
                    \$allQ    = clone \$queryBuilder;
                    \$uniqueQ = clone \$queryBuilder;
                    \$chartQuery->modifyCountQuery(\$allQ, \x27date_hit\x27, [], \x27ph\x27);
                    \$chartQuery->modifyCountQuery(\$uniqueQ, \x27date_hit\x27, [\x27getUnique\x27 => true, \x27selectAlso\x27 => [\x27ph.page_id\x27]], \x27ph\x27);
                    \$all       = \$chartQuery->fetchCount(\$allQ);
                    \$unique    = \$chartQuery->fetchCount(\$uniqueQ);
                    \$returning = \$all - \$unique;
                    \$chart->setDataset(\$this->translator->trans(\x27mautic.page.unique\x27), \$unique);
                    \$chart->setDataset(\$this->translator->trans(\x27mautic.page.graph.pie.new.vs.returning.returning\x27), \$returning);

                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-information-2-line\x27,
                        ]
                    );
                    break;

                case \x27mautic.page.graph.pie.languages\x27:
                    \$queryBuilder->select(\x27ph.page_language, COUNT(distinct(ph.id)) as the_count\x27)
                        ->groupBy(\x27ph.page_language\x27)
                        ->andWhere(\$qb->expr()->isNotNull(\x27ph.page_language\x27));
                    \$data  = \$queryBuilder->executeQuery()->fetchAllAssociative();
                    \$chart = new PieChart();

                    foreach (\$data as \$lang) {
                        \$chart->setDataset(\$lang[\x27page_language\x27], \$lang[\x27the_count\x27]);
                    }

                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-earth-line\x27,
                        ]
                    );
                    break;
                case \x27mautic.page.graph.pie.devices\x27:
                    \$queryBuilder->select(\x27ds.device, COUNT(distinct(ph.id)) as the_count\x27)
                        ->groupBy(\x27ds.device\x27);
                    \$data     = \$queryBuilder->executeQuery()->fetchAllAssociative();
                    \$chart    = new PieChart();

                    foreach (\$data as \$device) {
                        \$label = substr(empty(\$device[\x27device\x27]) ? \$this->translator->trans(\x27mautic.core.no.info\x27) : \$device[\x27device\x27], 0, 12);
                        \$chart->setDataset(\$label, \$device[\x27the_count\x27]);
                    }

                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-earth-line\x27,
                        ]
                    );
                    break;
                case \x27mautic.page.table.referrers\x27:
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->hitRepository->getReferers(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-login-box-line\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.page.table.most.visited\x27:
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->hitRepository->getMostVisited(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-eye-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_page_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.page.table.most.visited.unique\x27:
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->hitRepository->getMostVisited(\$queryBuilder, \$limit, \$offset, \x27p.unique_hits\x27, \x27sessions\x27);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-eye-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_page_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
            }

            unset(\$queryBuilder);
        }
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        \$data = \$event->getData();

        if (\$event->checkContext([self::CONTEXT_PAGE_HITS])) {
            \$data = \$this->dncReportService->processDncStatusDisplay(\$data);
        }

        \$event->setData(\$data);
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
        return "@bundles/PageBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/ReportSubscriber.php");
    }
}
