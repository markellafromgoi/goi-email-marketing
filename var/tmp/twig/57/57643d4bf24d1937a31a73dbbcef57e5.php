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

/* @bundles/NotificationBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_d0c1bf59857f3fddbcf9ced26000aafc extends Template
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

namespace Mautic\\NotificationBundle\\EventListener;

use Doctrine\\DBAL\\Connection;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\NotificationBundle\\Entity\\StatRepository;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\Event\\ReportGraphEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const MOBILE_NOTIFICATIONS       = \x27mobile_notifications\x27;

    public const MOBILE_NOTIFICATIONS_STATS = \x27mobile_notifications.stats\x27;

    public function __construct(
        private Connection \$db,
        private CompanyReportData \$companyReportData,
        private StatRepository \$statRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ReportEvents::REPORT_ON_BUILD          => [\x27onReportBuilder\x27, 0],
            ReportEvents::REPORT_ON_GENERATE       => [\x27onReportGenerate\x27, 0],
            ReportEvents::REPORT_ON_GRAPH_GENERATE => [\x27onReportGraphGenerate\x27, 0],
        ];
    }

    /**
     * Add available tables and columns to the report builder lookup.
     */
    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$event->checkContext([self::MOBILE_NOTIFICATIONS, self::MOBILE_NOTIFICATIONS_STATS])) {
            return;
        }

        \$prefix               = \x27pn.\x27;
        \$channelUrlTrackables = \x27cut.\x27;
        \$columns              = [
            \$prefix.\x27heading\x27 => [
                \x27label\x27 => \x27mautic.notification.mobile_notification.heading\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27lang\x27 => [
                \x27label\x27 => \x27mautic.core.language\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27read_count\x27 => [
                \x27label\x27 => \x27mautic.mobile_notification.report.read_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27read_ratio\x27 => [
                \x27alias\x27   => \x27read_ratio\x27,
                \x27label\x27   => \x27mautic.mobile_notification.report.read_ratio\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27CONCAT(ROUND((\x27.\$prefix.\x27read_count/\x27.\$prefix.\x27sent_count)*100),\\\x27%\\\x27)\x27,
            ],
            \$prefix.\x27sent_count\x27 => [
                \x27label\x27 => \x27mautic.mobile_notification.report.sent_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27hits\x27 => [
                \x27alias\x27   => \x27hits\x27,
                \x27label\x27   => \x27mautic.mobile_notification.report.hits_count\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \$channelUrlTrackables.\x27hits\x27,
            ],
            \x27unique_hits\x27 => [
                \x27alias\x27   => \x27unique_hits\x27,
                \x27label\x27   => \x27mautic.mobile_notification.report.unique_hits_count\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \$channelUrlTrackables.\x27unique_hits\x27,
            ],
            \x27hits_ratio\x27 => [
                \x27alias\x27   => \x27hits_ratio\x27,
                \x27label\x27   => \x27mautic.mobile_notification.report.hits_ratio\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27CONCAT(ROUND(\x27.\$channelUrlTrackables.\x27hits/(\x27.\$prefix.\x27sent_count * \x27.\$channelUrlTrackables
                    .\x27trackable_count)*100),\\\x27%\\\x27)\x27,
            ],
            \x27unique_ratio\x27 => [
                \x27alias\x27   => \x27unique_ratio\x27,
                \x27label\x27   => \x27mautic.mobile_notification.report.unique_ratio\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27CONCAT(ROUND(\x27.\$channelUrlTrackables.\x27unique_hits/(\x27.\$prefix.\x27sent_count * \x27.\$channelUrlTrackables
                    .\x27trackable_count)*100),\\\x27%\\\x27)\x27,
            ],
        ];

        \$columns = array_merge(
            \$columns,
            \$event->getStandardColumns(\$prefix, [], \x27mautic_mobile_notification_action\x27),
            \$event->getCategoryColumns()
        );
        \$data = [
            \x27display_name\x27 => \x27mautic.notification.mobile_notifications\x27,
            \x27columns\x27      => \$columns,
        ];

        \$event->addTable(self::MOBILE_NOTIFICATIONS, \$data);

        if (\$event->checkContext(self::MOBILE_NOTIFICATIONS_STATS)) {
            // Ratios are not applicable for individual stats
            unset(\$columns[\x27read_ratio\x27], \$columns[\x27unsubscribed_ratio\x27], \$columns[\x27hits_ratio\x27], \$columns[\x27unique_ratio\x27]);

            // Mobile Notification counts are not applicable for individual stats
            unset(\$columns[\$prefix.\x27read_count\x27]);

            \$statPrefix  = \x27pns.\x27;
            \$statColumns = [
                \$statPrefix.\x27date_sent\x27 => [
                    \x27label\x27          => \x27mautic.mobile_notifications.report.stat.date_sent\x27,
                    \x27type\x27           => \x27datetime\x27,
                    \x27groupByFormula\x27 => \x27DATE(\x27.\$statPrefix.\x27date_sent)\x27,
                ],
                \$statPrefix.\x27date_read\x27 => [
                    \x27label\x27          => \x27mautic.mobile_notifications.report.stat.date_read\x27,
                    \x27type\x27           => \x27datetime\x27,
                    \x27groupByFormula\x27 => \x27DATE(\x27.\$statPrefix.\x27date_read)\x27,
                ],
                \$statPrefix.\x27source\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$statPrefix.\x27source_id\x27 => [
                    \x27label\x27 => \x27mautic.report.field.source_id\x27,
                    \x27type\x27  => \x27int\x27,
                ],
            ];

            \$companyColumns = \$this->companyReportData->getCompanyData();

            \$mobileStatsColumns = array_merge(
                \$columns,
                \$statColumns,
                \$event->getLeadColumns(),
                \$event->getIpColumn(),
                \$companyColumns
            );

            \$data = [
                \x27display_name\x27 => \x27mautic.mobile_notification.stats.report.table\x27,
                \x27columns\x27      => \$mobileStatsColumns,
            ];
            \$context = self::MOBILE_NOTIFICATIONS_STATS;

            // Register table
            \$event->addTable(\$context, \$data, self::MOBILE_NOTIFICATIONS);

            // Register Graphs
            \$event->addGraph(\$context, \x27line\x27, \x27mautic.mobile_notification.graph.line.stats\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.mobile_notification.table.most.mobile_notifications.sent\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.mobile_notification.table.most.mobile_notifications.read\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.mobile_notification.table.most.mobile_notifications.read.percent\x27);
        }
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::MOBILE_NOTIFICATIONS, self::MOBILE_NOTIFICATIONS_STATS])) {
            return;
        }

        \$qb = \$event->getQueryBuilder();

        // channel_url_trackables subquery
        \$qbcut        = \$this->db->createQueryBuilder();
        \$clickColumns = [\x27hits\x27, \x27unique_hits\x27, \x27hits_ratio\x27, \x27unique_ratio\x27];

        // Ensure this only stats mobile notifications
        \$qb->andWhere(\x27pn.mobile = 1\x27);

        switch (\$event->getContext()) {
            case self::MOBILE_NOTIFICATIONS:
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27push_notifications\x27, \x27pn\x27);
                \$event->addCategoryLeftJoin(\$qb, \x27pn\x27);

                if (\$event->usesColumn(\$clickColumns)) {
                    \$qbcut->select(
                        \x27COUNT(cut2.channel_id) AS trackable_count, SUM(cut2.hits) AS hits\x27,
                        \x27SUM(cut2.unique_hits) AS unique_hits\x27,
                        \x27cut2.channel_id\x27
                    )
                        ->from(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut2\x27)
                        ->where(\x27cut2.channel = \\\x27notification\\\x27\x27)
                        ->groupBy(\x27cut2.channel_id\x27);
                    \$qb->leftJoin(\x27pn\x27, sprintf(\x27(%s)\x27, \$qbcut->getSQL()), \x27cut\x27, \x27pn.id = cut.channel_id\x27);
                }
                break;
            case self::MOBILE_NOTIFICATIONS_STATS:
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27push_notification_stats\x27, \x27pns\x27)
                    ->leftJoin(\x27pns\x27, MAUTIC_TABLE_PREFIX.\x27push_notifications\x27, \x27pn\x27, \x27pn.id = pns.notification_id\x27);

                \$event->addCategoryLeftJoin(\$qb, \x27pn\x27)
                    ->addLeadLeftJoin(\$qb, \x27pns\x27)
                    ->addIpAddressLeftJoin(\$qb, \x27pns\x27)
                    ->applyDateFilters(\$qb, \x27date_sent\x27, \x27pns\x27);

                if (\$event->usesColumn(\$clickColumns)) {
                    \$qbcut->select(\x27COUNT(ph.id) AS hits\x27, \x27COUNT(DISTINCT(ph.redirect_id)) AS unique_hits\x27, \x27cut2.channel_id\x27, \x27ph.lead_id\x27)
                        ->from(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut2\x27)
                        ->join(
                            \x27cut2\x27,
                            MAUTIC_TABLE_PREFIX.\x27page_hits\x27,
                            \x27ph\x27,
                            \x27cut2.redirect_id = ph.redirect_id AND cut2.channel_id = ph.source_id\x27
                        )
                        ->where(\x27cut2.channel = \\\x27email\\\x27 AND ph.source = \\\x27email\\\x27\x27)
                        ->groupBy(\x27cut2.channel_id, ph.lead_id\x27);
                    \$qb->leftJoin(\x27pn\x27, sprintf(\x27(%s)\x27, \$qbcut->getSQL()), \x27cut\x27, \x27pn.id = cut.channel_id AND pns.lead_id = cut.lead_id\x27);
                }

                if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
                    \$event->addCompanyLeftJoin(\$qb);
                }

                break;
        }

        \$event->setQueryBuilder(\$qb);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGraphGenerate(ReportGraphEvent \$event): void
    {
        // Context check, we only want to fire for Mobile Notification reports
        if (!\$event->checkContext(self::MOBILE_NOTIFICATIONS_STATS)) {
            return;
        }

        \$graphs = \$event->getRequestedGraphs();
        \$qb     = \$event->getQueryBuilder();

        foreach (\$graphs as \$g) {
            \$options      = \$event->getOptions(\$g);
            \$queryBuilder = clone \$qb;

            \$chartQuery = clone \$options[\x27chartQuery\x27];
            \$origQuery  = clone \$queryBuilder;
            \$chartQuery->applyDateFilters(\$queryBuilder, \x27date_sent\x27, \x27pns\x27);

            switch (\$g) {
                case \x27mautic.mobile_notification.graph.line.stats\x27:
                    \$chart     = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$sendQuery = clone \$queryBuilder;
                    \$readQuery = clone \$origQuery;

                    \$readQuery->andWhere(\$qb->expr()->isNotNull(\x27date_read\x27));
                    \$chartQuery->applyDateFilters(\$readQuery, \x27date_read\x27, \x27pns\x27);
                    \$chartQuery->modifyTimeDataQuery(\$sendQuery, \x27date_sent\x27, \x27pns\x27);
                    \$chartQuery->modifyTimeDataQuery(\$readQuery, \x27date_read\x27, \x27pns\x27);

                    \$sends = \$chartQuery->loadAndBuildTimeData(\$sendQuery);
                    \$reads = \$chartQuery->loadAndBuildTimeData(\$readQuery);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.mobile_notification.sent.mobile_notifications\x27), \$sends);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.mobile_notification.read.mobile_notifications\x27), \$reads);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;

                    \$event->setGraph(\$g, \$data);
                    break;

                case \x27mautic.mobile_notification.table.most.mobile_notifications.sent\x27:
                    \$queryBuilder->select(\x27pn.id, pn.heading as title, count(pns.id) as sent\x27)
                        ->groupBy(\x27pn.id, pn.heading\x27)
                        ->orderBy(\x27sent\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostNotifications(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-send-plane-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_mobile_notification_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.mobile_notification.table.most.mobile_notifications.read\x27:
                    \$queryBuilder->select(\x27pn.id, pn.heading as title, count(CASE WHEN pns.date_read THEN 1 ELSE null END) as \"read\"\x27)
                        ->groupBy(\x27pn.id, pn.heading\x27)
                        ->orderBy(\x27\"read\"\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostNotifications(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-eye-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_mobile_notification_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.mobile_notification.table.most.mobile_notifications.read.percent\x27:
                    \$queryBuilder->select(\x27pn.id, pn.heading as title, round(pn.read_count / pn.sent_count * 100) as ratio\x27)
                        ->groupBy(\x27pn.id, pn.heading\x27)
                        ->orderBy(\x27ratio\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostNotifications(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-speed-up-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_mobile_notification_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
            }
            unset(\$queryBuilder);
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
        return "@bundles/NotificationBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/NotificationBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/NotificationBundle/EventListener/ReportSubscriber.php");
    }
}
