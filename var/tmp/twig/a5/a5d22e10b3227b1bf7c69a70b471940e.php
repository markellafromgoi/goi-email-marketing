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

/* @bundles/LeadBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_f600101d8d05b342443613aa93928118 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Report\\DncReportService;
use Mautic\\LeadBundle\\Report\\FieldsBuilder;
use Mautic\\ReportBundle\\Event\\ColumnCollectEvent;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\Event\\ReportGraphEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Mautic\\StageBundle\\Model\\StageModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_LEADS                     = \x27leads\x27;

    public const CONTEXT_LEAD_POINT_LOG            = \x27lead.pointlog\x27;

    public const CONTEXT_CONTACT_ATTRIBUTION_MULTI = \x27contact.attribution.multi\x27;

    public const CONTEXT_CONTACT_ATTRIBUTION_FIRST = \x27contact.attribution.first\x27;

    public const CONTEXT_CONTACT_ATTRIBUTION_LAST  = \x27contact.attribution.last\x27;

    public const CONTEXT_CONTACT_FREQUENCYRULES    = \x27contact.frequencyrules\x27;

    public const CONTEXT_CONTACT_MESSAGE_FREQUENCY = \x27contact.message.frequency\x27;

    public const CONTEXT_COMPANIES                 = \x27companies\x27;

    public const GROUP_CONTACTS = \x27contacts\x27;

    /**
     * @var string[]
     */
    private array \$leadContexts = [
        self::CONTEXT_LEADS,
        self::CONTEXT_LEAD_POINT_LOG,
        self::CONTEXT_CONTACT_ATTRIBUTION_MULTI,
        self::CONTEXT_CONTACT_ATTRIBUTION_FIRST,
        self::CONTEXT_CONTACT_ATTRIBUTION_LAST,
        self::CONTEXT_CONTACT_FREQUENCYRULES,
    ];

    /**
     * @var string[]
     */
    private array \$companyContexts = [self::CONTEXT_COMPANIES];

    private ?array \$channels = null;

    private ?array \$channelActions = null;

    public function __construct(
        private LeadModel \$leadModel,
        private FieldModel \$fieldModel,
        private StageModel \$stageModel,
        private CampaignModel \$campaignModel,
        private EventCollector \$eventCollector,
        private CompanyModel \$companyModel,
        private CompanyReportData \$companyReportData,
        private FieldsBuilder \$fieldsBuilder,
        private Translator \$translator,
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
            ReportEvents::REPORT_ON_COLUMN_COLLECT => [\x27onReportColumnCollect\x27, 0],
        ];
    }

    /**
     * Add available tables and columns to the report builder lookup.
     */
    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$event->checkContext(\$this->leadContexts) && !\$event->checkContext(\$this->companyContexts)) {
            return;
        }

        if (\$event->checkContext(\$this->leadContexts)) {
            \$companyColumns = \$this->companyReportData->getCompanyData();

            \$columns = array_merge(
                \$this->fieldsBuilder->getLeadFieldsColumns(\x27l.\x27),
                \$companyColumns
            );

            \$filters = array_merge(
                \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27s.\x27),
                \$companyColumns
            );

            if (\$event->checkContext([self::CONTEXT_CONTACT_FREQUENCYRULES])) {
                \$this->injectFrequencyReportData(\$event, \$columns, \$filters);
            }

            \$attributionTypes = [
                self::CONTEXT_CONTACT_ATTRIBUTION_MULTI,
                self::CONTEXT_CONTACT_ATTRIBUTION_FIRST,
                self::CONTEXT_CONTACT_ATTRIBUTION_LAST,
            ];

            if (\$event->checkContext(\$attributionTypes)) {
                \$context = \$event->getContext();
                foreach (\$attributionTypes as \$attributionType) {
                    if (empty(\$context) || \$event->checkContext(\$attributionType)) {
                        \$type = str_replace(\x27contact.attribution.\x27, \x27\x27, \$attributionType);
                        \$this->injectAttributionReportData(\$event, \$columns, \$filters, \$type);
                    }
                }
            }

            if (\$event->checkContext([self::CONTEXT_LEADS, self::CONTEXT_LEAD_POINT_LOG])) {
                // Add shared graphs
                \$event->addGraph(self::CONTEXT_LEADS, \x27line\x27, \x27mautic.lead.graph.line.leads\x27);
                \$event->addGraph(self::CONTEXT_LEAD_POINT_LOG, \x27line\x27, \x27mautic.lead.graph.line.leads\x27);

                if (\$event->checkContext(self::CONTEXT_LEAD_POINT_LOG)) {
                    \$this->injectPointsReportData(\$event, \$columns, \$filters);
                }
            }

            if (\$event->checkContext([self::CONTEXT_LEADS])) {
                \$stageColumns = [
                    \x27l.stage_id\x27           => [
                        \x27label\x27 => \x27mautic.lead.report.attribution.stage_id\x27,
                        \x27type\x27  => \x27int\x27,
                    ],
                    \x27ss.name\x27               => [
                        \x27alias\x27 => \x27stage_name\x27,
                        \x27label\x27 => \x27mautic.lead.report.attribution.stage_name\x27,
                        \x27type\x27  => \x27string\x27,
                    ],
                    \x27ss.date_added\x27 => [
                        \x27alias\x27   => \x27stage_date_added\x27,
                        \x27label\x27   => \x27mautic.lead.report.attribution.stage_date_added\x27,
                        \x27type\x27    => \x27string\x27,
                        \x27formula\x27 => \x27(SELECT MAX(stage_log.date_added) FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_stages_change_log stage_log WHERE stage_log.stage_id = l.stage_id AND stage_log.lead_id = l.id)\x27,
                    ],
                ];
                \$columns      = array_merge(\$columns, \$stageColumns, \$this->dncReportService->getDncColumns());
            }

            \$data = [
                \x27display_name\x27 => \x27mautic.lead.leads\x27,
                \x27columns\x27      => \$columns,
                \x27filters\x27      => \$filters,
            ];

            \$event->addTable(self::CONTEXT_LEADS, \$data, self::GROUP_CONTACTS);
        }

        if (\$event->checkContext(\$this->companyContexts)) {
            \$companyColumns = \$this->fieldsBuilder->getCompanyFieldsColumns(\x27comp.\x27);

            \$companyFilters = \$companyColumns;

            \$data = [
                \x27display_name\x27 => \x27mautic.lead.lead.companies\x27,
                \x27columns\x27      => \$companyColumns,
                \x27filters\x27      => \$companyFilters,
            ];

            foreach (\$this->companyContexts as \$context) {
                \$event->addTable(\$context, \$data, self::CONTEXT_COMPANIES);
                \$event->addGraph(\$context, \x27line\x27, \x27mautic.lead.graph.line.companies\x27);
                \$event->addGraph(\$context, \x27pie\x27, \x27mautic.lead.graph.pie.companies.industry\x27);
                \$event->addGraph(\$context, \x27pie\x27, \x27mautic.lead.table.pie.company.country\x27);
                \$event->addGraph(\$context, \x27table\x27, \x27mautic.lead.company.table.top.cities\x27);
            }
        }
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext(\$this->leadContexts) && !\$event->checkContext(\$this->companyContexts)) {
            return;
        }

        \$context = \$event->getContext();
        \$qb      = \$event->getQueryBuilder();

        switch (\$context) {
            case self::CONTEXT_LEADS:
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27);

                if (\$event->usesColumn([\x27u.first_name\x27, \x27u.last_name\x27])) {
                    \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
                }

                if (\$event->usesColumn(\x27i.ip_address\x27)) {
                    \$event->addLeadIpAddressLeftJoin(\$qb);
                }

                if (\$event->usesColumn(\x27ss.name\x27)) {
                    \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27stages\x27, \x27ss\x27, \x27ss.id = l.stage_id\x27);
                }

                if (\$event->hasFilter(\x27s.leadlist_id\x27)) {
                    \$qb->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27s\x27, \x27s.lead_id = l.id AND s.manually_removed = 0\x27);
                    \$event->applyDateFilters(\$qb, \x27date_added\x27, \x27s\x27);
                } else {
                    \$event->applyDateFilters(\$qb, \x27date_added\x27, \x27l\x27);
                }
                \$event->addCompanyLeftJoin(\$qb);
                break;

            case self::CONTEXT_LEAD_POINT_LOG:
                \$event->applyDateFilters(\$qb, \x27date_added\x27, \x27lp\x27);
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27lead_points_change_log\x27, \x27lp\x27)
                    ->leftJoin(\x27lp\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = lp.lead_id\x27);

                if (\$event->usesColumn([\x27u.first_name\x27, \x27u.last_name\x27])) {
                    \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
                }

                if (\$event->usesColumn(\x27i.ip_address\x27)) {
                    \$event->addLeadIpAddressLeftJoin(\$qb);
                }

                if (\$event->usesColumn(\x27s.leadlist_id\x27)) {
                    \$qb->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27s\x27, \x27s.lead_id = l.id AND s.manually_removed = 0\x27);
                }

                if (\$event->usesColumn([\x27pl.id\x27, \x27pl.name\x27])) {
                    \$qb->leftJoin(\x27lp\x27, MAUTIC_TABLE_PREFIX.\x27point_groups\x27, \x27pl\x27, \x27lp.group_id = pl.id\x27);
                }

                break;
            case self::CONTEXT_CONTACT_FREQUENCYRULES:
                \$event->applyDateFilters(\$qb, \x27date_added\x27, \x27lf\x27);
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27lead_frequencyrules\x27, \x27lf\x27)
                    ->leftJoin(\x27lf\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = lf.lead_id\x27);

                if (\$event->usesColumn([\x27u.first_name\x27, \x27u.last_name\x27])) {
                    \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
                }

                if (\$event->usesColumn(\x27i.ip_address\x27)) {
                    \$event->addLeadIpAddressLeftJoin(\$qb);
                }

                if (\$event->usesColumn(\x27s.leadlist_id\x27)) {
                    \$qb->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27s\x27, \x27s.lead_id = l.id AND s.manually_removed = 0\x27);
                }

                break;

            case self::CONTEXT_CONTACT_ATTRIBUTION_MULTI:
            case self::CONTEXT_CONTACT_ATTRIBUTION_FIRST:
            case self::CONTEXT_CONTACT_ATTRIBUTION_LAST:
                \$localDateTriggered = \x27CONVERT_TZ(log.date_triggered,\\\x27UTC\\\x27,\\\x27\x27.date_default_timezone_get().\x27\\\x27)\x27;
                \$event->applyDateFilters(\$qb, \x27attribution_date\x27, \x27l\x27, true);
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
                    ->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27, \x27l.id = log.lead_id\x27)
                    ->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27stages\x27, \x27ss\x27, \x27l.stage_id = ss.id\x27)
                    ->join(\x27log\x27, MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27e\x27, \x27log.event_id = e.id\x27)
                    ->join(\x27log\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27log.campaign_id = c.id\x27)
                    ->andWhere(
                        \$qb->expr()->and(
                            \$qb->expr()->eq(\x27e.event_type\x27, \$qb->expr()->literal(\x27decision\x27)),
                            \$qb->expr()->eq(\x27log.is_scheduled\x27, 0),
                            \$qb->expr()->isNotNull(\x27l.attribution\x27),
                            \$qb->expr()->neq(\x27l.attribution\x27, 0),
                            \$qb->expr()->lte(\"DATE(\$localDateTriggered)\", \x27DATE(l.attribution_date)\x27)
                        )
                    );

                if (\$event->usesColumn([\x27u.first_name\x27, \x27u.last_name\x27])) {
                    \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
                }

                if (\$event->usesColumn(\x27i.ip_address\x27)) {
                    \$event->addIpAddressLeftJoin(\$qb, \x27log\x27);
                }

                if (\$event->usesColumn([\x27cat.id\x27, \x27cat.title\x27])) {
                    \$event->addCategoryLeftJoin(\$qb, \x27c\x27, \x27cat\x27);
                }

                if (\$event->usesColumn(\x27s.leadlist_id\x27)) {
                    \$qb->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27s\x27, \x27s.lead_id = l.id AND s.manually_removed = 0\x27);
                }

                \$subQ = clone \$qb;
                \$subQ->resetQueryParts();

                \$alias = str_replace(\x27contact.attribution.\x27, \x27\x27, \$context);

                \$expr = \$subQ->expr()->and(
                    \$subQ->expr()->eq(\"{\$alias}e.event_type\", \$subQ->expr()->literal(\x27decision\x27)),
                    \$subQ->expr()->eq(\"{\$alias}log.lead_id\", \x27log.lead_id\x27)
                );

                \$subsetFilters = [\x27log.campaign_id\x27, \x27c.name\x27, \x27channel\x27, \x27channel_action\x27, \x27e.name\x27];
                if (\$event->hasFilter(\$subsetFilters)) {
                    // Must use the same filters for determining the min of a given subset
                    \$filters = \$event->getReport()->getFilters();
                    foreach (\$filters as \$filter) {
                        if (in_array(\$filter[\x27column\x27], \$subsetFilters)) {
                            \$filterParam = \$event->createParameterName();
                            if (isset(\$filter[\x27formula\x27])) {
                                \$x = \"({\$filter[\x27formula\x27]}) as {\$alias}_{\$filter[\x27column\x27]}\";
                            } else {
                                \$x = \$alias.\$filter[\x27column\x27];
                            }

                            \$expr = \$expr->with(
                                \$expr->{\$filter[\x27operator\x27]}(\$x, \":\$filterParam\")
                            );
                            \$qb->setParameter(\$filterParam, \$filter[\x27value\x27]);
                        }
                    }
                }

                \$subQ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \"{\$alias}log\")
                    ->join(\"{\$alias}log\", MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \"{\$alias}e\", \"{\$alias}log.event_id = {\$alias}e.id\")
                    ->join(\"{\$alias}e\", MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \"{\$alias}c\", \"{\$alias}e.campaign_id = {\$alias}c.id\")
                    ->where(\$expr);

                if (\x27multi\x27 != \$alias) {
                    // Get the min/max row and group by lead for first touch or last touch events
                    \$func = (\x27first\x27 == \$alias) ? \x27min\x27 : \x27max\x27;
                    \$subQ->select(\"\$func({\$alias}log.date_triggered)\")
                        ->setMaxResults(1);
                    \$qb->andWhere(
                        \$qb->expr()->eq(\x27log.date_triggered\x27, sprintf(\x27(%s)\x27, \$subQ->getSQL()))
                    )->groupBy(\x27l.id\x27);
                } else {
                    // Get the total count of records for this lead that match the filters to divide the attribution by
                    \$subQ->select(\x27count(*)\x27)
                        ->groupBy(\"{\$alias}log.lead_id\");
                    \$qb->addSelect(sprintf(\x27(%s) activity_count\x27, \$subQ->getSQL()));
                }

                break;
            case self::CONTEXT_COMPANIES:
                \$event->applyDateFilters(\$qb, \x27date_added\x27, \x27comp\x27);
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27comp\x27);

                if (\$event->usesColumn([\x27u.first_name\x27, \x27u.last_name\x27])) {
                    \$qb->leftJoin(\x27comp\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = comp.owner_id\x27);
                }

                break;
        }

        if (!\$event->checkContext(self::CONTEXT_COMPANIES) && \$this->companyReportData->eventHasCompanyColumns(\$event)) {
            \$event->addCompanyLeftJoin(\$qb);
        }

        \$event->setQueryBuilder(\$qb);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGraphGenerate(ReportGraphEvent \$event): void
    {
        if (!\$event->checkContext([
            self::CONTEXT_LEADS,
            self::CONTEXT_LEAD_POINT_LOG,
            self::CONTEXT_CONTACT_ATTRIBUTION_MULTI,
            self::CONTEXT_COMPANIES,
        ])) {
            return;
        }

        \$graphs       = \$event->getRequestedGraphs();
        \$qb           = \$event->getQueryBuilder();
        \$pointLogRepo = \$this->leadModel->getPointLogRepository();
        \$companyRepo  = \$this->companyModel->getRepository();

        foreach (\$graphs as \$g) {
            \$queryBuilder = clone \$qb;
            \$options      = \$event->getOptions(\$g);
            /** @var ChartQuery \$chartQuery */
            \$chartQuery    = clone \$options[\x27chartQuery\x27];
            \$attributionQb = clone \$queryBuilder;

            \$chartQuery->applyDateFilters(\$queryBuilder, \x27date_added\x27, \x27l\x27);

            if (\x27lp\x27 === \$queryBuilder->getQueryPart(\x27from\x27)[0][\x27alias\x27]) {
                \$join = \$queryBuilder->getQueryPart(\x27join\x27);
                \$queryBuilder->resetQueryPart(\x27join\x27);

                \$queryBuilder->leftJoin(\x27lp\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = lp.lead_id\x27);
                if (isset(\$join[\x27l\x27])) {
                    \$where = \$queryBuilder->getQueryPart(\x27where\x27);
                    foreach (\$join[\x27l\x27] as \$item) {
                        if (str_contains(\$where, \$item[\x27joinAlias\x27].\x27.leadlist_id\x27)) {
                            \$queryBuilder->add(\x27join\x27, [\x27l\x27 => \$item], true);
                        }
                    }
                }
            }

            switch (\$g) {
                case \x27mautic.lead.graph.pie.attribution_stages\x27:
                case \x27mautic.lead.graph.pie.attribution_campaigns\x27:
                case \x27mautic.lead.graph.pie.attribution_actions\x27:
                case \x27mautic.lead.graph.pie.attribution_channels\x27:
                    \$attributionQb->resetQueryParts([\x27select\x27, \x27orderBy\x27]);
                    \$outerQb = clone \$attributionQb;
                    \$outerQb->resetQueryParts()
                        ->select(\x27slice, sum(contact_attribution) as total_attribution\x27)
                        ->groupBy(\x27slice\x27);

                    \$groupBy = str_replace(\x27mautic.lead.graph.pie.attribution_\x27, \x27\x27, \$g);
                    switch (\$groupBy) {
                        case \x27stages\x27:
                            \$attributionQb->select(\x27CONCAT_WS(\\\x27:\\\x27, ss.id, ss.name) as slice, l.attribution as contact_attribution\x27)
                                ->groupBy(\x27l.id, ss.id\x27);
                            break;
                        case \x27campaigns\x27:
                            \$attributionQb->select(
                                \x27CONCAT_WS(\\\x27:\\\x27, c.id, c.name) as slice, l.attribution as contact_attribution\x27
                            )
                                ->groupBy(\x27l.id, c.id\x27);
                            break;
                        case \x27actions\x27:
                            \$attributionQb->select(\x27SUBSTRING_INDEX(e.type, \\\x27.\\\x27, -1) as slice, l.attribution as contact_attribution\x27)
                                ->groupBy(\x27l.id, SUBSTRING_INDEX(e.type, \\\x27.\\\x27, -1)\x27);
                            break;
                        case \x27channels\x27:
                            \$attributionQb->select(\x27SUBSTRING_INDEX(e.type, \\\x27.\\\x27, 1) as slice, l.attribution as contact_attribution\x27)
                                ->groupBy(\x27l.id, SUBSTRING_INDEX(e.type, \\\x27.\\\x27, 1)\x27);
                            break;
                    }

                    \$outerQb->from(sprintf(\x27(%s) subq\x27, \$attributionQb->getSQL()));
                    \$outerQb->setParameters(
                        \$attributionQb->getParameters()
                    );

                    \$chart = new PieChart();
                    \$data  = \$outerQb->executeQuery()->fetchAllAssociative();

                    foreach (\$data as \$row) {
                        \$label = match (\$groupBy) {
                            \x27actions\x27  => \$this->channelActions[\$row[\x27slice\x27]],
                            \x27channels\x27 => \$this->channels[\$row[\x27slice\x27]],
                            default    => (empty(\$row[\x27slice\x27])) ? \$this->translator->trans(\x27mautic.core.none\x27) : \$row[\x27slice\x27],
                        };
                        \$chart->setDataset(\$label, \$row[\x27total_attribution\x27]);
                    }

                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-money-dollar-circle-line\x27,
                        ]
                    );
                    break;

                case \x27mautic.lead.graph.line.leads\x27:
                    \$chart          = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$parametersKeys = array_keys(\$queryBuilder->getParameters() ?? []);
                    \$leadListFilter = preg_grep(\x27/leadlistid/\x27, \$parametersKeys);
                    \$tablePrefix    = \$leadListFilter ? \x27s\x27 : \x27l\x27;
                    \$chartQuery->modifyTimeDataQuery(\$queryBuilder, \x27date_added\x27, \$tablePrefix);
                    \$leads = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.lead.all.leads\x27), \$leads);
                    \$queryBuilder->andwhere(\$qb->expr()->isNotNull(\x27l.date_identified\x27));
                    \$identified = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.lead.identified\x27), \$identified);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;
                    \$event->setGraph(\$g, \$data);
                    break;

                case \x27mautic.lead.graph.line.points\x27:
                    \$chart = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$chartQuery->modifyTimeDataQuery(\$queryBuilder, \x27date_added\x27, \x27lp\x27);
                    \$leads = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.lead.graph.line.points\x27), \$leads);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;
                    \$event->setGraph(\$g, \$data);
                    break;

                case \x27mautic.lead.table.most.points\x27:
                    \$queryBuilder->select(\x27l.id, l.email as title, sum(lp.delta) as points\x27)
                        ->groupBy(\x27l.id, l.email\x27)
                        ->orderBy(\x27points\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$pointLogRepo->getMostPoints(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-asterisk\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_contact_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.lead.table.top.countries\x27:
                    \$queryBuilder->select(\x27l.country as title, count(l.country) as quantity\x27)
                        ->groupBy(\x27l.country\x27)
                        ->orderBy(\x27quantity\x27, \x27DESC\x27);
                    \$limit  = 10;
                    \$offset = 0;

                    \$items                  = \$pointLogRepo->getMostLeads(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-earth-line\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.lead.table.top.cities\x27:
                    \$queryBuilder->select(\x27l.city as title, count(l.city) as quantity\x27)
                        ->groupBy(\x27l.city\x27)
                        ->orderBy(\x27quantity\x27, \x27DESC\x27);
                    \$limit  = 10;
                    \$offset = 0;

                    \$items                  = \$pointLogRepo->getMostLeads(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-community-line\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.lead.table.top.events\x27:
                    \$queryBuilder->select(\x27lp.event_name as title, count(lp.event_name) as events\x27)
                        ->groupBy(\x27lp.event_name\x27)
                        ->orderBy(\x27events\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$pointLogRepo->getMostPoints(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-calendar-line\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.lead.table.top.actions\x27:
                    \$queryBuilder->select(\x27lp.action_name as title, count(lp.action_name) as actions\x27)
                        ->groupBy(\x27lp.action_name\x27)
                        ->orderBy(\x27actions\x27, \x27DESC\x27);
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$pointLogRepo->getMostPoints(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-flashlight-line\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.lead.table.pie.company.country\x27:
                    \$counts       = \$companyRepo->getCompaniesByGroup(\$queryBuilder, \x27companycountry\x27);
                    \$chart        = new PieChart();
                    \$companyCount = 0;
                    foreach (\$counts as \$count) {
                        if (\x27\x27 != \$count[\x27companycountry\x27]) {
                            \$chart->setDataset(\$count[\x27companycountry\x27], \$count[\x27companies\x27]);
                        }
                        \$companyCount += \$count[\x27companies\x27];
                    }
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.lead.all.companies\x27), \$companyCount);
                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-earth-line\x27,
                        ]
                    );
                    break;
                case \x27mautic.lead.graph.line.companies\x27:
                    \$chart = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$chartQuery->modifyTimeDataQuery(\$queryBuilder, \x27date_added\x27, \x27comp\x27);
                    \$companies = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.lead.all.companies\x27), \$companies);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;
                    \$event->setGraph(\$g, \$data);
                    break;
                case \x27mautic.lead.graph.pie.companies.industry\x27:
                    \$counts       = \$companyRepo->getCompaniesByGroup(\$queryBuilder, \x27companyindustry\x27);
                    \$chart        = new PieChart();
                    \$companyCount = 0;
                    foreach (\$counts as \$count) {
                        if (\x27\x27 != \$count[\x27companyindustry\x27]) {
                            \$chart->setDataset(\$count[\x27companyindustry\x27], \$count[\x27companies\x27]);
                        }
                        \$companyCount += \$count[\x27companies\x27];
                    }
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\x27mautic.lead.all.companies\x27), \$companyCount);
                    \$event->setGraph(
                        \$g,
                        [
                            \x27data\x27      => \$chart->render(),
                            \x27name\x27      => \$g,
                            \x27iconClass\x27 => \x27ri-building-3-line\x27,
                        ]
                    );
                    break;
                case \x27mautic.lead.company.table.top.cities\x27:
                    \$queryBuilder->select(\x27comp.companycity as title, count(comp.companycity) as quantity\x27)
                        ->groupBy(\x27comp.companycity\x27)
                        ->andWhere(
                            \$queryBuilder->expr()->and(
                                \$queryBuilder->expr()->isNotNull(\x27comp.companycity\x27),
                                \$queryBuilder->expr()->neq(\x27comp.companycity\x27, \$queryBuilder->expr()->literal(\x27\x27))
                            )
                        )
                        ->orderBy(\x27quantity\x27, \x27DESC\x27);
                    \$limit  = 10;
                    \$offset = 0;

                    \$items                  = \$companyRepo->getMostCompanies(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-building-2-line\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
            }
            unset(\$queryBuilder);
        }
    }

    public function onReportColumnCollect(ColumnCollectEvent \$event): void
    {
        if (\x27company\x27 === \$event->getObject()) {
            \$fields = \$this->companyReportData->getCompanyData();
            unset(\$fields[\x27companies_lead.is_primary\x27], \$fields[\x27companies_lead.date_added\x27]);
            \$event->addColumns(\$fields);

            return;
        }

        \$properties = \$event->getProperties();
        \$prefix     = \$properties[\x27prefix\x27] ?? \x27l.\x27;

        \$fields     = [];
        \$leadFields = \$this->fieldModel->getPublishedFieldArrays();
        foreach (\$leadFields as \$fieldArray) {
            \$fields[\$prefix.\$fieldArray[\x27alias\x27]] = [
                \x27label\x27 => \$this->translator->trans(\x27mautic.lead.report.field.lead.label\x27, [\x27%field%\x27 => \$fieldArray[\x27label\x27]]),
                \x27type\x27  => \$fieldArray[\x27type\x27],
                \x27alias\x27 => \$fieldArray[\x27alias\x27],
            ];
        }
        \$fields[\$prefix.\x27id\x27] = [
            \x27label\x27 => \x27mautic.lead.report.contact_id\x27,
            \x27type\x27  => \x27int\x27,
            \x27link\x27  => \x27mautic_contact_action\x27,
            \x27alias\x27 => \x27contactId\x27,
        ];

        \$event->addColumns(\$fields);
    }

    private function injectPointsReportData(ReportBuilderEvent \$event, array \$columns, array \$filters): void
    {
        \$pointColumns = [
            \x27lp.id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.points.id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27lp.type\x27 => [
                \x27label\x27 => \x27mautic.lead.report.points.type\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27lp.event_name\x27 => [
                \x27label\x27 => \x27mautic.lead.report.points.event_name\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27lp.action_name\x27 => [
                \x27label\x27 => \x27mautic.lead.report.points.action_name\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27lp.delta\x27 => [
                \x27label\x27 => \x27mautic.lead.report.points.delta\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27lp.date_added\x27 => [
                \x27label\x27          => \x27mautic.lead.report.points.date_added\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27groupByFormula\x27 => \x27DATE(lp.date_added)\x27,
            ],
            \x27pl.id\x27 => [
                \x27alias\x27          => \x27group_id\x27,
                \x27label\x27          => \x27mautic.lead.report.points.group_id\x27,
                \x27type\x27           => \x27int\x27,
            ],
            \x27pl.name\x27 => [
                \x27alias\x27          => \x27group_name\x27,
                \x27label\x27          => \x27mautic.lead.report.points.group_name\x27,
                \x27type\x27           => \x27string\x27,
            ],
        ];
        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.points.table\x27,
            \x27columns\x27      => array_merge(\$columns, \$pointColumns, \$event->getIpColumn()),
            \x27filters\x27      => array_merge(\$filters, \$pointColumns),
        ];
        \$event->addTable(self::CONTEXT_LEAD_POINT_LOG, \$data, self::GROUP_CONTACTS);

        // Register graphs
        \$context = self::CONTEXT_LEAD_POINT_LOG;
        \$event->addGraph(\$context, \x27line\x27, \x27mautic.lead.graph.line.points\x27)
            ->addGraph(\$context, \x27table\x27, \x27mautic.lead.table.most.points\x27)
            ->addGraph(\$context, \x27table\x27, \x27mautic.lead.table.top.countries\x27)
            ->addGraph(\$context, \x27table\x27, \x27mautic.lead.table.top.cities\x27)
            ->addGraph(\$context, \x27table\x27, \x27mautic.lead.table.top.events\x27)
            ->addGraph(\$context, \x27table\x27, \x27mautic.lead.table.top.actions\x27);
    }

    private function injectFrequencyReportData(ReportBuilderEvent \$event, array \$columns, array \$filters): void
    {
        \$frequencyColumns = [
            \x27lf.frequency_number\x27 => [
                \x27label\x27 => \x27mautic.lead.report.frequency.frequency_number\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27lf.frequency_time\x27 => [
                \x27label\x27 => \x27mautic.lead.report.frequency.frequency_time\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27lf.channel\x27 => [
                \x27label\x27 => \x27mautic.lead.report.frequency.channel\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27lf.preferred_channel\x27 => [
                \x27label\x27 => \x27mautic.lead.report.frequency.preferred_channel\x27,
                \x27type\x27  => \x27boolean\x27,
            ],
            \x27lf.pause_from_date\x27 => [
                \x27label\x27 => \x27mautic.lead.report.frequency.pause_from_date\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \x27lf.pause_to_date\x27 => [
                \x27label\x27 => \x27mautic.lead.report.frequency.pause_to_date\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \x27lf.date_added\x27 => [
                \x27label\x27          => \x27mautic.lead.report.frequency.date_added\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27groupByFormula\x27 => \x27DATE(lf.date_added)\x27,
            ],
        ];
        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.frequency.messages\x27,
            \x27columns\x27      => array_merge(\$columns, \$frequencyColumns),
            \x27filters\x27      => array_merge(\$filters, \$frequencyColumns),
        ];
        \$event->addTable(self::CONTEXT_CONTACT_FREQUENCYRULES, \$data, self::GROUP_CONTACTS);
    }

    /**
     * @param string \$type
     */
    private function injectAttributionReportData(ReportBuilderEvent \$event, array \$columns, array \$filters, \$type): void
    {
        \$attributionColumns = [
            \x27log.campaign_id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.attribution.campaign_id\x27,
                \x27type\x27  => \x27int\x27,
                \x27link\x27  => \x27mautic_campaign_action\x27,
            ],
            \x27log.date_triggered\x27 => [
                \x27label\x27          => \x27mautic.lead.report.attribution.action_date\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27groupByFormula\x27 => \x27DATE(log.date_triggered)\x27,
            ],
            \x27c.name\x27 => [
                \x27alias\x27 => \x27campaign_name\x27,
                \x27label\x27 => \x27mautic.lead.report.attribution.campaign_name\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27l.stage_id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.attribution.stage_id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27ss.name\x27 => [
                \x27alias\x27 => \x27stage_name\x27,
                \x27label\x27 => \x27mautic.lead.report.attribution.stage_name\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27channel\x27 => [
                \x27alias\x27   => \x27channel\x27,
                \x27formula\x27 => \x27SUBSTRING_INDEX(e.type, \\\x27.\\\x27, 1)\x27,
                \x27label\x27   => \x27mautic.lead.report.attribution.channel\x27,
                \x27type\x27    => \x27string\x27,
            ],
            \x27channel_action\x27 => [
                \x27alias\x27   => \x27channel_action\x27,
                \x27formula\x27 => \x27SUBSTRING_INDEX(e.type, \\\x27.\\\x27, -1)\x27,
                \x27label\x27   => \x27mautic.lead.report.attribution.channel_action\x27,
                \x27type\x27    => \x27string\x27,
            ],
            \x27e.name\x27 => [
                \x27alias\x27 => \x27action_name\x27,
                \x27label\x27 => \x27mautic.lead.report.attribution.action_name\x27,
                \x27type\x27  => \x27string\x27,
            ],
        ];

        \$columns = array_merge(\$columns, \$event->getCategoryColumns(\x27cat.\x27), \$attributionColumns);
        \$filters = array_merge(\$filters, \$event->getCategoryColumns(\x27cat.\x27), \$attributionColumns);

        // Setup available channels
        \$availableChannels = \$this->eventCollector->getEventsArray();
        \$channels          = [];
        \$channelActions    = [];
        foreach (\$availableChannels[\x27decision\x27] as \$channel => \$decision) {
            \$parts                  = explode(\x27.\x27, \$channel);
            \$channelName            = \$parts[0];
            \$channels[\$channelName] = \$this->translator->hasId(\x27mautic.channel.\x27.\$channelName) ? \$this->translator->trans(
                \x27mautic.channel.\x27.\$channelName
            ) : ucfirst(\$channelName);
            unset(\$parts[0]);
            \$actionValue = implode(\x27.\x27, \$parts);

            if (\$this->translator->hasId(\x27mautic.channel.action.\x27.\$channel)) {
                \$actionName = \$this->translator->trans(\x27mautic.channel.action.\x27.\$channel);
            } elseif (\$this->translator->hasId(\x27mautic.campaign.\x27.\$channel)) {
                \$actionName = \$this->translator->trans(\x27mautic.campaign.\x27.\$channel);
            } else {
                \$actionName = \$channelName.\x27: \x27.\$actionValue;
            }
            \$channelActions[\$actionValue] = \$actionName;
        }
        \$filters[\x27channel\x27] = [
            \x27label\x27 => \x27mautic.lead.report.attribution.channel\x27,
            \x27type\x27  => \x27select\x27,
            \x27list\x27  => \$channels,
        ];
        \$filters[\x27channel_action\x27] = [
            \x27label\x27 => \x27mautic.lead.report.attribution.channel_action\x27,
            \x27type\x27  => \x27select\x27,
            \x27list\x27  => \$channelActions,
        ];
        \$this->channelActions = \$channelActions;
        \$this->channels       = \$channels;
        unset(\$channelActions, \$channels);

        // Setup available channels
        \$campaigns                  = \$this->campaignModel->getRepository()->getSimpleList();
        \$filters[\x27log.campaign_id\x27] = [
            \x27label\x27 => \x27mautic.lead.report.attribution.filter.campaign\x27,
            \x27type\x27  => \x27select\x27,
            \x27list\x27  => \$campaigns,
        ];
        unset(\$campaigns);

        // Setup stages list
        \$userStages = \$this->stageModel->getUserStages();
        \$stages     = [];
        foreach (\$userStages as \$stage) {
            \$stages[\$stage[\x27id\x27]] = \$stage[\x27name\x27];
        }
        \$filters[\x27l.stage_id\x27] = [
            \x27label\x27 => \x27mautic.lead.report.attribution.filter.stage\x27,
            \x27type\x27  => \x27select\x27,
            \x27list\x27  => \$stages,
        ];
        unset(\$stages);

        \$context = \"contact.attribution.\$type\";
        \$event
            ->addGraph(\$context, \x27pie\x27, \x27mautic.lead.graph.pie.attribution_stages\x27)
            ->addGraph(\$context, \x27pie\x27, \x27mautic.lead.graph.pie.attribution_campaigns\x27)
            ->addGraph(\$context, \x27pie\x27, \x27mautic.lead.graph.pie.attribution_actions\x27)
            ->addGraph(\$context, \x27pie\x27, \x27mautic.lead.graph.pie.attribution_channels\x27);

        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.attribution.\x27.\$type,
            \x27columns\x27      => \$columns,
            \x27filters\x27      => \$filters,
        ];

        \$event->addTable(\$context, \$data, self::GROUP_CONTACTS);
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        \$data = \$event->getData();

        if (\$event->checkContext([
            self::CONTEXT_CONTACT_ATTRIBUTION_FIRST,
            self::CONTEXT_CONTACT_ATTRIBUTION_LAST,
            self::CONTEXT_CONTACT_ATTRIBUTION_MULTI,
            self::CONTEXT_CONTACT_MESSAGE_FREQUENCY,
        ])) {
            if (isset(\$data[0][\x27channel\x27]) || isset(\$data[0][\x27channel_action\x27]) || (isset(\$data[0][\x27activity_count\x27]) && isset(\$data[0][\x27attribution\x27]))) {
                foreach (\$data as &\$row) {
                    if (isset(\$row[\x27channel\x27])) {
                        \$row[\x27channel\x27] = \$this->channels[\$row[\x27channel\x27]];
                    }

                    if (isset(\$row[\x27channel_action\x27])) {
                        \$row[\x27channel_action\x27] = \$this->channelActions[\$row[\x27channel_action\x27]];
                    }

                    if (isset(\$row[\x27activity_count\x27]) && isset(\$row[\x27attribution\x27])) {
                        \$row[\x27attribution\x27] = round(\$row[\x27attribution\x27] / \$row[\x27activity_count\x27], 2);
                    }

                    if (isset(\$row[\x27attribution\x27])) {
                        \$row[\x27attribution\x27] = number_format(\$row[\x27attribution\x27], 2);
                    }

                    unset(\$row);
                }
            }
        } elseif (\$event->checkContext([self::CONTEXT_LEADS])) {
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
        return "@bundles/LeadBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ReportSubscriber.php");
    }
}
