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

/* @bundles/EmailBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_29bc9dbf9b6009ddf5149344492b4546 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Doctrine\\Provider\\GeneratedColumnsProviderInterface;
use Mautic\\CoreBundle\\Helper\\Chart\\BarChart;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Helper\\Chart\\SeriesPieChart;
use Mautic\\EmailBundle\\Entity\\EmailRepository;
use Mautic\\EmailBundle\\Entity\\StatRepository;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Report\\DncReportService;
use Mautic\\LeadBundle\\Report\\FieldsBuilder;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\Event\\ReportGraphEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_EMAILS       = \x27emails\x27;

    public const CONTEXT_EMAIL_STATS  = \x27email.stats\x27;

    public const EMAILS_PREFIX        = \x27e\x27;

    public const EMAIL_STATS_PREFIX   = \x27es\x27;

    public const EMAIL_VARIANT_PREFIX = \x27vp\x27;

    public const DNC_PREFIX           = \x27dnc\x27;

    public const CLICK_PREFIX         = \x27cut\x27;

    public const TRACKABLE_PREFIX     = \x27tr\x27;

    public const REDIRECT_PREFIX      = \x27pr\x27;

    public const CLICK_THROUGH_PREFIX = \x27ct\x27;

    public const DNC_COLUMNS = [
        \x27unsubscribed\x27 => [
            \x27alias\x27   => \x27unsubscribed\x27,
            \x27label\x27   => \x27mautic.email.report.unsubscribed\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL((SELECT SUM(IF(\x27.self::DNC_PREFIX.\x27.id IS NOT NULL AND \x27.self::DNC_PREFIX.\x27.channel_id=\x27.self::EMAILS_PREFIX.\x27.id AND dnc.reason=\x27.DoNotContact::UNSUBSCRIBED.\x27 , 1, 0)) FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_donotcontact dnc), 0)\x27,
        ],
        \x27unsubscribed_ratio\x27 => [
            \x27alias\x27   => \x27unsubscribed_ratio\x27,
            \x27label\x27   => \x27mautic.email.report.unsubscribed_ratio\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL((SELECT ROUND((SUM(IF(\x27.self::DNC_PREFIX.\x27.id IS NOT NULL AND \x27.self::DNC_PREFIX.\x27.channel_id=\x27.self::EMAILS_PREFIX.\x27.id AND dnc.reason=\x27.DoNotContact::UNSUBSCRIBED.\x27 , 1, 0))/\x27.self::EMAILS_PREFIX.\x27.sent_count)*100, 1) FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_donotcontact dnc), \\\x270.0\\\x27)\x27,
            \x27suffix\x27  => \x27%\x27,
        ],
        \x27unsubscribed_to_open_ratio\x27 => [
            \x27alias\x27   => \x27unsubscribed_to_open_ratio\x27,
            \x27label\x27   => \x27mautic.email.report.unsubscribed_to_open_ratio\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL((SELECT ROUND((SUM(IF(\x27.self::DNC_PREFIX.\x27.id IS NOT NULL AND \x27.self::DNC_PREFIX.\x27.channel_id=\x27.self::EMAILS_PREFIX.\x27.id AND dnc.reason=\x27.DoNotContact::UNSUBSCRIBED.\x27 , 1, 0))/\x27.self::EMAILS_PREFIX.\x27.read_count)*100, 1) FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_donotcontact dnc), \\\x270.0\\\x27)\x27,
            \x27suffix\x27  => \x27%\x27,
        ],
        \x27bounced\x27 => [
            \x27alias\x27   => \x27bounced\x27,
            \x27label\x27   => \x27mautic.email.report.bounced\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL((SELECT SUM(IF(\x27.self::DNC_PREFIX.\x27.id IS NOT NULL AND \x27.self::DNC_PREFIX.\x27.channel_id=\x27.self::EMAILS_PREFIX.\x27.id AND dnc.reason=\x27.DoNotContact::BOUNCED.\x27 , 1, 0)) FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_donotcontact dnc), 0)\x27,
        ],
        \x27bounced_ratio\x27 => [
            \x27alias\x27   => \x27bounced_ratio\x27,
            \x27label\x27   => \x27mautic.email.report.bounced_ratio\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL((SELECT ROUND((SUM(IF(\x27.self::DNC_PREFIX.\x27.id IS NOT NULL AND \x27.self::DNC_PREFIX.\x27.channel_id=\x27.self::EMAILS_PREFIX.\x27.id AND dnc.reason=\x27.DoNotContact::BOUNCED.\x27 , 1, 0))/\x27.self::EMAILS_PREFIX.\x27.sent_count)*100, 1) FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_donotcontact dnc), \\\x270.0\\\x27)\x27,
            \x27suffix\x27  => \x27%\x27,
        ],
    ];

    public const EMAIL_STATS_COLUMNS = [
        self::EMAIL_STATS_PREFIX.\x27.email_address\x27 => [
            \x27label\x27 => \x27mautic.email.report.stat.email_address\x27,
            \x27type\x27  => \x27email\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.date_sent\x27 => [
            \x27label\x27          => \x27mautic.email.report.stat.date_sent\x27,
            \x27type\x27           => \x27datetime\x27,
            \x27groupByFormula\x27 => \x27DATE(\x27.self::EMAIL_STATS_PREFIX.\x27.date_sent)\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.is_read\x27 => [
            \x27label\x27 => \x27mautic.email.report.stat.is_read\x27,
            \x27type\x27  => \x27bool\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.is_failed\x27 => [
            \x27label\x27 => \x27mautic.email.report.stat.is_failed\x27,
            \x27type\x27  => \x27bool\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.viewed_in_browser\x27 => [
            \x27label\x27 => \x27mautic.email.report.stat.viewed_in_browser\x27,
            \x27type\x27  => \x27bool\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.date_read\x27 => [
            \x27label\x27          => \x27mautic.email.report.stat.date_read\x27,
            \x27type\x27           => \x27datetime\x27,
            \x27groupByFormula\x27 => \x27DATE(\x27.self::EMAIL_STATS_PREFIX.\x27.date_read)\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.retry_count\x27 => [
            \x27label\x27 => \x27mautic.email.report.stat.retry_count\x27,
            \x27type\x27  => \x27int\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.source\x27 => [
            \x27label\x27 => \x27mautic.report.field.source\x27,
            \x27type\x27  => \x27string\x27,
        ],
        self::EMAIL_STATS_PREFIX.\x27.source_id\x27 => [
            \x27label\x27 => \x27mautic.report.field.source_id\x27,
            \x27type\x27  => \x27int\x27,
        ],
    ];

    public const EMAIL_VARIANT_COLUMNS = [
        self::EMAIL_VARIANT_PREFIX.\x27.id\x27 => [
            \x27label\x27 => \x27mautic.email.report.variant_parent_id\x27,
            \x27type\x27  => \x27int\x27,
        ],
        self::EMAIL_VARIANT_PREFIX.\x27.subject\x27 => [
            \x27label\x27 => \x27mautic.email.report.variant_parent_subject\x27,
            \x27type\x27  => \x27string\x27,
        ],
    ];

    public const CLICK_COLUMNS = [
        \x27hits\x27 => [
            \x27alias\x27   => \x27hits\x27,
            \x27label\x27   => \x27mautic.email.report.hits_count\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL(\x27.self::CLICK_PREFIX.\x27.hits, 0)\x27,
        ],
        \x27unique_hits\x27 => [
            \x27alias\x27   => \x27unique_hits\x27,
            \x27label\x27   => \x27mautic.email.report.unique_hits_count\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL(\x27.self::CLICK_PREFIX.\x27.unique_hits, 0)\x27,
        ],
        \x27hits_ratio\x27 => [
            \x27alias\x27   => \x27hits_ratio\x27,
            \x27label\x27   => \x27mautic.email.report.hits_ratio\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL(ROUND(\x27.self::CLICK_PREFIX.\x27.hits/(\x27.self::EMAILS_PREFIX.\x27.sent_count)*100, 1), \\\x270.0\\\x27)\x27,
            \x27suffix\x27  => \x27%\x27,
        ],
        \x27unique_ratio\x27 => [
            \x27alias\x27   => \x27unique_ratio\x27,
            \x27label\x27   => \x27mautic.email.report.unique_ratio\x27,
            \x27type\x27    => \x27string\x27,
            \x27formula\x27 => \x27IFNULL(ROUND(\x27.self::CLICK_PREFIX.\x27.unique_hits/(\x27.self::EMAILS_PREFIX.\x27.sent_count)*100, 1), \\\x270.0\\\x27)\x27,
            \x27suffix\x27  => \x27%\x27,
        ],
    ];

    public function __construct(
        private Connection \$db,
        private CompanyReportData \$companyReportData,
        private StatRepository \$statRepository,
        private EmailRepository \$emailRepository,
        private GeneratedColumnsProviderInterface \$generatedColumnsProvider,
        private FieldsBuilder \$fieldsBuilder,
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
        if (!\$event->checkContext([self::CONTEXT_EMAILS, self::CONTEXT_EMAIL_STATS])) {
            return;
        }

        \$prefix  = self::EMAILS_PREFIX.\x27.\x27;
        \$columns = [
            \$prefix.\x27subject\x27 => [
                \x27label\x27 => \x27mautic.email.subject\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27lang\x27 => [
                \x27label\x27 => \x27mautic.core.language\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27read_count\x27 => [
                \x27label\x27 => \x27mautic.email.report.read_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27read_ratio\x27 => [
                \x27alias\x27   => \x27read_ratio\x27,
                \x27label\x27   => \x27mautic.email.report.read_ratio\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27IFNULL(ROUND((\x27.\$prefix.\x27read_count/\x27.\$prefix.\x27sent_count)*100, 1), \\\x270.0\\\x27)\x27,
                \x27suffix\x27  => \x27%\x27,
            ],
            \$prefix.\x27sent_count\x27 => [
                \x27label\x27 => \x27mautic.email.report.sent_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27revision\x27 => [
                \x27label\x27 => \x27mautic.email.report.revision\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27variant_start_date\x27 => [
                \x27label\x27          => \x27mautic.email.report.variant_start_date\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27groupByFormula\x27 => \x27DATE(\x27.\$prefix.\x27variant_start_date)\x27,
            ],
            \$prefix.\x27variant_sent_count\x27 => [
                \x27label\x27 => \x27mautic.email.report.variant_sent_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27variant_read_count\x27 => [
                \x27label\x27 => \x27mautic.email.report.variant_read_count\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27click_through_count\x27 => [
                \x27alias\x27   => \x27click_through_count\x27,
                \x27label\x27   => \x27mautic.email.report.click_through_count\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27IFNULL(\x27.self::CLICK_THROUGH_PREFIX.\x27.click_through_count, 0)\x27,
            ],
            \x27click_through_rate\x27 => [
                \x27alias\x27   => \x27click_through_rate\x27,
                \x27label\x27   => \x27mautic.email.report.click_through_rate\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27IFNULL(ROUND(\x27.self::CLICK_THROUGH_PREFIX.\x27.click_through_count/\x27.\$prefix.\x27sent_count * 100, 1), \\\x270.0\\\x27)\x27,
                \x27suffix\x27  => \x27%\x27,
            ],
            \x27click_to_open_rate\x27 => [
                \x27alias\x27   => \x27click_to_open_rate\x27,
                \x27label\x27   => \x27mautic.email.report.click_to_open_rate\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27IFNULL(ROUND(\x27.self::CLICK_THROUGH_PREFIX.\x27.click_through_count/\x27.\$prefix.\x27read_count * 100, 1), \\\x270.0\\\x27)\x27,
                \x27suffix\x27  => \x27%\x27,
            ],
        ];

        \$columns = array_merge(
            \$columns,
            \$event->getStandardColumns(\$prefix, [], \x27mautic_email_action\x27),
            \$event->getCategoryColumns(),
            self::DNC_COLUMNS,
            self::EMAIL_VARIANT_COLUMNS,
            self::CLICK_COLUMNS,
            \$this->dncReportService->getDncColumns()
        );
        \$data = [
            \x27display_name\x27 => \x27mautic.email.emails\x27,
            \x27columns\x27      => \$columns,
        ];
        \$event->addTable(self::CONTEXT_EMAILS, \$data);
        \$context = self::CONTEXT_EMAILS;
        \$event->addGraph(\$context, \x27pie\x27, \x27mautic.email.graph.pie.read.ingored.unsubscribed.bounced\x27);
        \$event->addGraph(\$context, \x27pie\x27, \x27mautic.email.graph.pie.sent.read.clicked.unsubscribed\x27);
        \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.clicks\x27);
        \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.table\x27);

        if (\$event->checkContext(self::CONTEXT_EMAIL_STATS)) {
            // Ratios are not applicable for individual stats
            unset(\$columns[\x27read_ratio\x27], \$columns[\x27unsubscribed_ratio\x27], \$columns[\x27bounced_ratio\x27], \$columns[\x27hits_ratio\x27], \$columns[\x27unique_ratio\x27]);

            // Click through value are not applicable for individual stats
            unset(\$columns[\x27click_through_count\x27], \$columns[\x27click_through_rate\x27], \$columns[\x27click_to_open_rate\x27]);

            // Email counts are not applicable for individual stats
            unset(\$columns[\$prefix.\x27read_count\x27], \$columns[\$prefix.\x27variant_sent_count\x27], \$columns[\$prefix.\x27variant_read_count\x27]);

            // Prevent null DNC records from filtering the results
            \$columns[\x27unsubscribed\x27][\x27type\x27]    = \x27bool\x27;
            \$columns[\x27unsubscribed\x27][\x27formula\x27] = \x27IF(dnc.id IS NOT NULL AND dnc.reason=\x27.DoNotContact::UNSUBSCRIBED.\x27, 1, 0)\x27;

            \$columns[\x27bounced\x27][\x27type\x27]    = \x27bool\x27;
            \$columns[\x27bounced\x27][\x27formula\x27] = \x27IF(dnc.id IS NOT NULL AND dnc.reason=\x27.DoNotContact::BOUNCED.\x27, 1, 0)\x27;

            // clicked column for individual stats
            \$columns[\x27is_hit\x27] = [
                \x27alias\x27   => \x27is_hit\x27,
                \x27label\x27   => \x27mautic.email.report.is_hit\x27,
                \x27type\x27    => \x27bool\x27,
                \x27formula\x27 => \x27IF(\x27.self::CLICK_PREFIX.\x27.hits is NULL, 0, 1)\x27,
            ];

            // time between sent and read
            \$columns[\x27read_delay\x27] = [
                \x27alias\x27   => \x27read_delay\x27,
                \x27label\x27   => \x27mautic.email.report.read.delay\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27IF(es.date_read IS NOT NULL, TIMEDIFF(es.date_read, es.date_sent), \\\x27-\\\x27)\x27,
            ];

            \$columns = array_merge(
                \$columns,
                self::EMAIL_STATS_COLUMNS,
                \$event->getCampaignByChannelColumns(),
                \$event->getLeadColumns(),
                \$event->getIpColumn(),
                \$this->companyReportData->getCompanyData()
            );

            \$filters = array_merge(
                \$columns,
                \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27s.\x27)
            );

            \$data = [
                \x27display_name\x27 => \x27mautic.email.stats.report.table\x27,
                \x27columns\x27      => \$columns,
                \x27filters\x27      => \$filters,
            ];
            \$event->addTable(self::CONTEXT_EMAIL_STATS, \$data, self::CONTEXT_EMAILS);

            // Register Graphs
            \$context = self::CONTEXT_EMAIL_STATS;
            \$event->addGraph(\$context, \x27line\x27, \x27mautic.email.graph.line.stats\x27);
            \$event->addGraph(\$context, \x27pie\x27, \x27mautic.email.graph.pie.ignored.read.failed\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.sent\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.read\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.read.percent\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.unsubscribed\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.bounced\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.failed\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.email.table.most.emails.clicks\x27);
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

        \$qbcut                  = \$this->db->createQueryBuilder(); // channel_url_trackables subquery
        \$qbct                   = \$this->db->createQueryBuilder(); // click-though subquery
        \$useDncColumns          = \$event->usesColumn(array_keys(self::DNC_COLUMNS));
        \$useVariantColumns      = \$event->usesColumn(array_keys(self::EMAIL_VARIANT_COLUMNS));
        \$useClickColumns        = \$event->usesColumn(array_keys(self::CLICK_COLUMNS)) || \$event->usesColumn(\x27is_hit\x27);
        \$useClickThroughColumns = \$event->usesColumn([\x27click_through_count\x27, \x27click_through_rate\x27, \x27click_to_open_rate\x27]);

        switch (\$context) {
            case self::CONTEXT_EMAILS:
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27emails\x27, self::EMAILS_PREFIX)
                    ->leftJoin(self::EMAILS_PREFIX, MAUTIC_TABLE_PREFIX.\x27emails\x27, self::EMAIL_VARIANT_PREFIX, \x27vp.id = e.variant_parent_id\x27);

                \$event->addCategoryLeftJoin(\$qb, self::EMAILS_PREFIX)
                    ->applyDateFilters(\$qb, \x27date_added\x27, self::EMAILS_PREFIX);

                if (!\$hasGroupBy) {
                    \$qb->groupBy(\x27e.id\x27);
                }

                if (\$useClickColumns) {
                    \$qbcut->select(
                        \x27COUNT(cut2.channel_id) AS trackable_count, SUM(cut2.hits) AS hits\x27,
                        \x27SUM(cut2.unique_hits) AS unique_hits\x27,
                        \x27cut2.channel_id\x27
                    )
                        ->from(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut2\x27)
                        ->where(\x27cut2.channel = \\\x27email\\\x27\x27)
                        ->groupBy(\x27cut2.channel_id\x27);
                    \$qb->leftJoin(self::EMAILS_PREFIX, sprintf(\x27(%s)\x27, \$qbcut->getSQL()), self::CLICK_PREFIX, \x27e.id = cut.channel_id\x27);
                }

                if (\$useDncColumns) {
                    \$this->addDNCTableForEmails(\$qb);
                }

                if (\$useClickThroughColumns) {
                    \$qbct->select(
                        \x27COUNT(DISTINCT ph.lead_id) AS click_through_count\x27,
                        \x27cut.channel_id\x27,
                    )
                        ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27)
                        ->innerJoin(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut\x27, \x27cut.redirect_id = ph.redirect_id AND cut.channel_id = ph.source_id\x27)
                        ->groupBy(\x27cut.channel_id\x27);
                    \$qb->leftJoin(self::EMAILS_PREFIX, sprintf(\x27(%s)\x27, \$qbct->getSQL()), self::CLICK_THROUGH_PREFIX, \x27e.id = ct.channel_id\x27);
                }

                break;
            case self::CONTEXT_EMAIL_STATS:
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, self::EMAIL_STATS_PREFIX);

                if (\$event->usesColumnWithPrefix(self::EMAILS_PREFIX)
                    || \$event->usesColumnWithPrefix(ReportGeneratorEvent::CATEGORY_PREFIX)
                    || \$useVariantColumns
                ) {
                    \$qb->leftJoin(self::EMAIL_STATS_PREFIX, MAUTIC_TABLE_PREFIX.\x27emails\x27, self::EMAILS_PREFIX, \x27e.id = es.email_id\x27);
                }

                if (\$useVariantColumns) {
                    \$qb->leftJoin(self::EMAILS_PREFIX, MAUTIC_TABLE_PREFIX.\x27emails\x27, self::EMAIL_VARIANT_PREFIX, \x27vp.id = e.variant_parent_id\x27);
                }

                if (\$useDncColumns) {
                    \$this->addDNCTableForEmailStats(\$qb);
                }

                if (\$event->hasFilter(\x27s.leadlist_id\x27)) {
                    \$qb->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27s\x27, \x27s.lead_id = l.id AND s.manually_removed = 0\x27);
                }

                \$event->addCategoryLeftJoin(\$qb, self::EMAILS_PREFIX)
                    ->addLeadLeftJoin(\$qb, self::EMAIL_STATS_PREFIX)
                    ->addIpAddressLeftJoin(\$qb, self::EMAIL_STATS_PREFIX)
                    ->applyDateFilters(\$qb, \x27date_sent\x27, self::EMAIL_STATS_PREFIX);
                if (\$useClickColumns) {
                    \$qbcut->select(
                        \x27COUNT(ph.id) AS hits\x27,
                        \x27COUNT(DISTINCT(ph.redirect_id)) AS unique_hits\x27,
                        \x27cut2.channel_id\x27,
                        \x27ph.lead_id\x27
                    )
                        ->from(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut2\x27)
                        ->join(
                            \x27cut2\x27,
                            MAUTIC_TABLE_PREFIX.\x27page_hits\x27,
                            \x27ph\x27,
                            \x27cut2.redirect_id = ph.redirect_id AND cut2.channel_id = ph.source_id\x27
                        )
                        ->where(\x27cut2.channel = \\\x27email\\\x27 AND ph.source = \\\x27email\\\x27\x27)
                        ->groupBy(\x27cut2.channel_id, ph.lead_id\x27);

                    if (\$event->hasFilter(\x27e.id\x27)) {
                        \$filterParam = \$event->createParameterName();
                        \$qbcut->andWhere(\$qb->expr()->in(\x27cut2.channel_id\x27, \":{\$filterParam}\"));
                        \$qb->setParameter(\$filterParam, \$event->getFilterValues(\x27e.id\x27), ArrayParameterType::INTEGER);
                    }

                    \$qb->leftJoin(
                        self::EMAIL_STATS_PREFIX,
                        \"({\$qbcut->getSQL()})\",
                        self::CLICK_PREFIX,
                        \x27es.email_id = cut.channel_id AND es.lead_id = cut.lead_id\x27
                    );
                }

                \$event->addCampaignByChannelJoin(
                    \$qb,
                    self::EMAIL_STATS_PREFIX,
                    \x27email\x27,
                    ReportGeneratorEvent::CONTACT_PREFIX,
                    \x27email_id\x27
                );

                if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
                    \$event->addCompanyLeftJoin(\$qb);
                }

                if (!\$event->hasGroupBy()) {
                    \$qb->groupBy(\x27es.id\x27);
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
        \$graphs = \$event->getRequestedGraphs();

        if (!\$event->checkContext([self::CONTEXT_EMAIL_STATS, self::CONTEXT_EMAILS])) {
            return;
        }

        if (\$event->checkContext(self::CONTEXT_EMAILS)
            && !in_array(\x27mautic.email.graph.pie.read.ingored.unsubscribed.bounced\x27, \$graphs)
            && !in_array(\x27mautic.email.graph.pie.sent.read.clicked.unsubscribed\x27, \$graphs)
            && !in_array(\x27mautic.email.table.most.emails.clicks\x27, \$graphs)) {
            return;
        }

        \$qb = \$event->getQueryBuilder();
        foreach (\$graphs as \$g) {
            \$options      = \$event->getOptions(\$g);
            \$queryBuilder = clone \$qb;
            /** @var ChartQuery \$chartQuery */
            \$chartQuery   = clone \$options[\x27chartQuery\x27];
            \$origQuery    = clone \$queryBuilder;
            // just limit date for contacts emails
            if (\$event->checkContext(self::CONTEXT_EMAIL_STATS)) {
                \$chartQuery->applyDateFilters(\$queryBuilder, \x27date_sent\x27, self::EMAIL_STATS_PREFIX);
            }

            switch (\$g) {
                case \x27mautic.email.graph.line.stats\x27:
                    \$chartQuery->setGeneratedColumnProvider(\$this->generatedColumnsProvider);
                    \$chart     = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$sendQuery = clone \$queryBuilder;
                    \$readQuery = clone \$origQuery;
                    \$readQuery->andWhere(\$qb->expr()->isNotNull(\x27date_read\x27));
                    \$failedQuery = clone \$queryBuilder;
                    \$failedQuery->andWhere(\$qb->expr()->eq(\x27es.is_failed\x27, \x27:true\x27));
                    \$failedQuery->setParameter(\x27true\x27, true, \x27boolean\x27);
                    \$chartQuery->applyDateFilters(\$readQuery, \x27date_read\x27, self::EMAIL_STATS_PREFIX);
                    \$chartQuery->modifyTimeDataQuery(\$sendQuery, \x27date_sent\x27, self::EMAIL_STATS_PREFIX);
                    \$chartQuery->modifyTimeDataQuery(\$readQuery, \x27date_read\x27, self::EMAIL_STATS_PREFIX);
                    \$chartQuery->modifyTimeDataQuery(\$failedQuery, \x27date_sent\x27, self::EMAIL_STATS_PREFIX);
                    \$sends  = \$chartQuery->loadAndBuildTimeData(\$sendQuery);
                    \$reads  = \$chartQuery->loadAndBuildTimeData(\$readQuery);
                    \$failes = \$chartQuery->loadAndBuildTimeData(\$failedQuery);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.email.sent.emails\x27), \$sends);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.email.read.emails\x27), \$reads);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.email.failed.emails\x27), \$failes);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;

                    \$event->setGraph(\$g, \$data);
                    break;

                case \x27mautic.email.graph.pie.ignored.read.failed\x27:
                    \$queryBuilder->resetQueryPart(\x27groupBy\x27);
                    \$counts = \$this->statRepository->getIgnoredReadFailed(\$queryBuilder);
                    \$chart  = new PieChart();
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.email.read.emails\x27), \$counts[\x27read\x27]);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.email.failed.emails\x27), \$counts[\x27failed\x27]);
                    \$chart->setDataset(
                        \$options[\x27translator\x27]->trans(\x27mautic.email.ignored.emails\x27),
                        \$counts[\x27ignored\x27]
                    );
                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-flag-fill\x27,
                        ]
                    );
                    break;

                case \x27mautic.email.graph.pie.sent.read.clicked.unsubscribed\x27:
                    \$counts       = \$this->emailRepository->getSentReadNotReadCount(\$queryBuilder);
                    \$clicked      = \$this->emailRepository->getUniqueClicks(\$queryBuilder);
                    \$unsubscribed = \$this->emailRepository->getUnsubscribedCount(\$queryBuilder);
                    \$unsubCount   = \$this->countVsRead(\$unsubscribed, \x27unsubscribed\x27, \$counts);
                    \$clickedCount = \$this->countVsRead(\$clicked, \x27clicked\x27, \$counts);

                    \$chart  = new SeriesPieChart();
                    \$chart->setTotalCount(\$counts[\x27sent_count\x27]);
                    \$chart->setLabels([
                        \$chart->buildFullLabel(\$options[\x27translator\x27]->trans(\x27mautic.email.report.unsubscribed\x27), \$unsubCount[\x27unsubscribed\x27]),
                        \$chart->buildFullLabel(\$options[\x27translator\x27]->trans(\x27mautic.email.clicked\x27), \$clicked),
                        \$chart->buildFullLabel(\$options[\x27translator\x27]->trans(\x27mautic.email.stat.read\x27), \$counts[\x27read_count\x27]),
                        \$chart->buildFullLabel(\$options[\x27translator\x27]->trans(\x27mautic.email.stat.notread\x27), \$counts[\x27not_read\x27]),
                        \$chart->buildFullLabel(\$options[\x27translator\x27]->trans(\x27mautic.email.stat.sent\x27), \$counts[\x27sent_count\x27]),
                    ]);

                    \$chart->setDataset([\$unsubCount[\x27unsubscribed\x27], 0, \$unsubCount[\x27vsRead\x27], \$unsubCount[\x27vsNotRead\x27], 0]);
                    \$chart->setDataset([0, \$clicked, \$clickedCount[\x27vsRead\x27], \$clickedCount[\x27vsNotRead\x27], 0]);
                    \$chart->setDataset([0, 0, \$counts[\x27read_count\x27], \$counts[\x27not_read\x27], 0]);
                    \$chart->setDataset([0, 0, 0, 0, \$counts[\x27sent_count\x27]]);

                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-flag-line\x27,
                        ]
                    );
                    break;
                case \x27mautic.email.graph.bar.read.clicked.unsubscribed.bounced\x27:
                    \$queryBuilder->select(\x27e.id, e.name, e.sent_count, e.read_count,
                        count(CASE WHEN \x27.self::DNC_PREFIX.\x27.id and \x27.self::DNC_PREFIX.\x27.reason = \x27.DoNotContact::UNSUBSCRIBED.\x27 THEN 1 ELSE null END) as unsubscribed,
                        count(CASE WHEN \x27.self::DNC_PREFIX.\x27.id and \x27.self::DNC_PREFIX.\x27.reason = \x27.DoNotContact::BOUNCED.\x27 THEN 1 ELSE null END) as bounced\x27
                    )
                    ->groupBy(\x27e.id\x27);

                    \$this->addDNCTableForEmails(\$queryBuilder);

                    \$data = \$queryBuilder->executeQuery()->fetchAllAssociative();

                    if (is_array(\$data)) {
                        \$names        = array_column(\$data, \x27name\x27);
                        \$sentCount    = array_column(\$data, \x27sent_count\x27);
                        \$readCount    = array_column(\$data, \x27read_count\x27);
                        \$unsubscribed = array_column(\$data, \x27unsubscribed\x27);
                        \$bounced      = array_column(\$data, \x27bounced\x27);

                        \$sentCount[]    = 0;
                        \$readCount[]    = 0;
                        \$unsubscribed[] = 0;
                        \$bounced[]      = 0;

                        \$chart = new BarChart(\$names);

                        \$chart->setDataset(\x27Sent Count\x27, \$sentCount);
                        \$chart->setDataset(\x27Read Count\x27, \$readCount);
                        \$chart->setDataset(\x27Unsubscribed Count\x27, \$unsubscribed);
                        \$chart->setDataset(\x27Bounced Count\x27, \$bounced);

                        \$event->setGraph(
                            \$g,
                            [
                                \x27data\x27      => \$chart->render(),
                                \x27name\x27      => \$g,
                                \x27iconClass\x27 => \x27ri-flag-line\x27,
                            ]
                        );
                    }
                    break;
                case \x27mautic.email.graph.pie.read.ingored.unsubscribed.bounced\x27:
                    \$queryBuilder->select(\x27SUM(DISTINCT e.sent_count) as sent_count,
                        SUM(DISTINCT e.read_count) as read_count,
                        count(CASE WHEN \x27.self::DNC_PREFIX.\x27.id and \x27.self::DNC_PREFIX.\x27.reason = \x27.DoNotContact::UNSUBSCRIBED.\x27 THEN 1 ELSE null END) as unsubscribed,
                        count(CASE WHEN \x27.self::DNC_PREFIX.\x27.id and \x27.self::DNC_PREFIX.\x27.reason = \x27.DoNotContact::BOUNCED.\x27 THEN 1 ELSE null END) as bounced\x27
                    );
                    \$this->addDNCTableForEmails(\$queryBuilder);
                    \$queryBuilder->resetQueryPart(\x27groupBy\x27);
                    \$counts = \$queryBuilder->executeQuery()->fetchAssociative();
                    \$chart  = new PieChart();
                    \$chart->setDataset(
                        \$options[\x27translator\x27]->trans(\x27mautic.email.stat.read\x27),
                        \$counts[\x27read_count\x27] ?? 0
                    );
                    \$chart->setDataset(
                        \$options[\x27translator\x27]->trans(\x27mautic.email.graph.pie.ignored.read.failed.ignored\x27),
                        (\$counts[\x27sent_count\x27] ?? 0) - (\$counts[\x27read_count\x27] ?? 0)
                    );
                    \$chart->setDataset(
                        \$options[\x27translator\x27]->trans(\x27mautic.email.unsubscribed\x27),
                        \$counts[\x27unsubscribed\x27] ?? 0
                    );
                    \$chart->setDataset(
                        \$options[\x27translator\x27]->trans(\x27mautic.email.bounced\x27),
                        \$counts[\x27bounced\x27] ?? 0
                    );

                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-flag-fill\x27,
                        ]
                    );
                    break;

                case \x27mautic.email.table.most.emails.sent\x27:
                    \$this->joinEmailsTableIfMissing(\$queryBuilder, \$event);
                    \$queryBuilder->select(\x27e.id, e.subject as title, SUM(DISTINCT e. sent_count) as sent\x27)
                        ->groupBy(\x27e.id, e.subject\x27)
                        ->orderBy(\x27sent\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostEmails(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-send-plane-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_email_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.email.table.most.emails.read\x27:
                    \$this->joinEmailsTableIfMissing(\$queryBuilder, \$event);
                    \$queryBuilder->select(\x27e.id, e.subject as title, SUM(DISTINCT e. read_count) as opens\x27)
                        ->groupBy(\x27e.id, e.subject\x27)
                        ->orderBy(\x27opens\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostEmails(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-eye-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_email_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.email.table.most.emails.failed\x27:
                    \$this->joinEmailsTableIfMissing(\$queryBuilder, \$event);
                    \$queryBuilder->select(
                        \x27e.id, e.subject as title, count(CASE WHEN es.is_failed THEN 1 ELSE null END) as failed\x27
                    )
                        ->andWhere(\x27es.is_failed = 1\x27)
                        ->having(\x27count(CASE WHEN es.is_failed THEN 1 ELSE null END) > 0\x27)
                        ->groupBy(\x27e.id, e.subject\x27)
                        ->orderBy(\x27failed\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostEmails(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-alert-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_email_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.email.table.most.emails.unsubscribed\x27:
                    \$this->joinEmailsTableIfMissing(\$queryBuilder, \$event);
                    \$this->addDNCTableForEmailStats(\$queryBuilder);
                    \$queryBuilder->select(
                        \x27e.id, e.subject as title, count(CASE WHEN dnc.id  and dnc.reason = \x27.DoNotContact::UNSUBSCRIBED.\x27 THEN 1 ELSE null END) as unsubscribed\x27
                    )
                        ->having(
                            \x27count(CASE WHEN dnc.id and dnc.reason = \x27.DoNotContact::UNSUBSCRIBED.\x27 THEN 1 ELSE null END) > 0\x27
                        )
                        ->groupBy(\x27e.id, e.subject\x27)
                        ->orderBy(\x27unsubscribed\x27, \x27DESC\x27);

                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostEmails(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-alert-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_email_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.email.table.most.emails.bounced\x27:
                    \$this->joinEmailsTableIfMissing(\$queryBuilder, \$event);
                    \$this->addDNCTableForEmailStats(\$queryBuilder);
                    \$queryBuilder->select(
                        \x27e.id, e.subject as title, count(CASE WHEN dnc.id  and dnc.reason = \x27.DoNotContact::BOUNCED.\x27 THEN 1 ELSE null END) as bounced\x27
                    )
                        ->having(
                            \x27count(CASE WHEN dnc.id and dnc.reason = \x27.DoNotContact::BOUNCED.\x27 THEN 1 ELSE null END) > 0\x27
                        )
                        ->groupBy(\x27e.id, e.subject\x27)
                        ->orderBy(\x27bounced\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostEmails(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-alert-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_email_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.email.table.most.emails.read.percent\x27:
                    \$this->joinEmailsTableIfMissing(\$queryBuilder, \$event);
                    \$queryBuilder->select(\x27e.id, e.subject as title, round(e.read_count / e.sent_count * 100) as ratio\x27)
                        ->groupBy(\x27e.id, e.subject\x27)
                        ->orderBy(\x27ratio\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->statRepository->getMostEmails(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-speed-up-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_email_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.email.table.most.emails.clicks\x27:
                    \$this->addTrackableTablesForEmailStats(\$queryBuilder);
                    \$queryBuilder->select(\x27e.id, e.subject as `title`, tr.hits as `clicks`, tr.unique_hits as `unique clicks`, pr.url as `URL`\x27)
                        ->andWhere(\x27pr.url IS NOT NULL\x27)
                        ->groupBy(\x27e.id, tr.redirect_id, tr.hits\x27)
                        ->orderBy(\x27tr.hits\x27, \x27DESC\x27)
                        ->setMaxResults(10);

                    \$items                  = \$queryBuilder->executeQuery()->fetchAllAssociative();
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-external-link-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_email_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
            }
            unset(\$queryBuilder);
        }
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        \$data = \$event->getData();

        if (\$event->checkContext([self::CONTEXT_EMAIL_STATS])) {
            \$data = \$this->dncReportService->processDncStatusDisplay(\$data);
        }

        \$event->setData(\$data);
        unset(\$data);
    }

    /**
     * @param array<string, int> \$emailCounts
     *
     * @return array<string, int>
     */
    private function countVsRead(int \$value, string \$label, array \$emailCounts): array
    {
        if ((\$emailCounts[\x27read_count\x27] - \$value) > 0) {
            \$result[\x27vsRead\x27]    = \$emailCounts[\x27read_count\x27] - \$value;
            \$result[\x27vsNotRead\x27] = \$emailCounts[\x27not_read\x27];
        } else {
            \$result[\x27vsRead\x27]    = 0;
            \$result[\x27vsNotRead\x27] = \$emailCounts[\x27sent_count\x27] - \$value;
        }

        \$result[\$label] = \$value;

        return \$result;
    }

    private function joinEmailsTableIfMissing(QueryBuilder \$queryBuilder, ReportGraphEvent \$event): void
    {
        if (\$event->checkContext(self::CONTEXT_EMAIL_STATS) && !\$this->isJoined(\$queryBuilder, MAUTIC_TABLE_PREFIX.\x27emails\x27, self::EMAIL_STATS_PREFIX, self::EMAILS_PREFIX)) {
            \$queryBuilder->leftJoin(self::EMAIL_STATS_PREFIX, MAUTIC_TABLE_PREFIX.\x27emails\x27, self::EMAILS_PREFIX, \x27e.id = es.email_id\x27);
        }
    }

    /**
     * Add the Do Not Contact table to the query builder.
     */
    private function addDNCTableForEmails(QueryBuilder \$qb): void
    {
        \$table = MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27;

        if (!\$this->isJoined(\$qb, \$table, self::EMAILS_PREFIX, self::DNC_PREFIX)) {
            \$qb->leftJoin(
                self::EMAILS_PREFIX,
                \$table,
                self::DNC_PREFIX,
                \x27e.id = dnc.channel_id AND dnc.channel=\\\x27email\\\x27\x27
            );
        }
    }

    private function addTrackableTablesForEmailStats(QueryBuilder \$qb): void
    {
        \$trTable = MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27;
        \$prTable = MAUTIC_TABLE_PREFIX.\x27page_redirects\x27;

        if (!\$this->isJoined(\$qb, \$trTable, self::EMAILS_PREFIX, self::TRACKABLE_PREFIX)) {
            \$qb->leftJoin(
                self::EMAILS_PREFIX,
                \$trTable,
                self::TRACKABLE_PREFIX,
                \x27e.id = tr.channel_id AND tr.channel = \\\x27email\\\x27\x27
            );
        }
        if (!\$this->isJoined(\$qb, \$prTable, self::TRACKABLE_PREFIX, self::REDIRECT_PREFIX)) {
            \$qb->leftJoin(
                self::TRACKABLE_PREFIX,
                \$prTable,
                self::REDIRECT_PREFIX,
                \x27tr.redirect_id = pr.id\x27
            );
        }
    }

    /**
     * Add the Do Not Contact table to the query builder.
     */
    private function addDNCTableForEmailStats(QueryBuilder \$qb): void
    {
        \$table = MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27;

        if (!\$this->isJoined(\$qb, \$table, self::EMAIL_STATS_PREFIX, self::DNC_PREFIX)) {
            \$qb->leftJoin(
                self::EMAIL_STATS_PREFIX,
                \$table,
                self::DNC_PREFIX,
                \x27es.email_id = dnc.channel_id AND dnc.channel=\\\x27email\\\x27 AND es.lead_id = dnc.lead_id\x27
            );
        }
    }

    private function isJoined(\$query, \$table, \$fromAlias, \$alias): bool
    {
        \$joins = \$query->getQueryParts()[\x27join\x27];
        if (empty(\$joins) || (!empty(\$joins) && empty(\$joins[\$fromAlias]))) {
            return false;
        }

        foreach (\$joins[\$fromAlias] as \$join) {
            if (\$join[\x27joinTable\x27] == \$table && \$join[\x27joinAlias\x27] == \$alias) {
                return true;
            }
        }

        return false;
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
        return "@bundles/EmailBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/ReportSubscriber.php");
    }
}
