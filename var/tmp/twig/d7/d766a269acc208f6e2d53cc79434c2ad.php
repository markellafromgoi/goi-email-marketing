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

/* @bundles/ReportBundle/Model/ReportModel.php */
class __TwigTemplate_0d17b11c477f5258c2b220e365a24725 extends Template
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

namespace Mautic\\ReportBundle\\Model;

use Doctrine\\DBAL\\Connections\\PrimaryReadReplicaConnection;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\ReportBundle\\Builder\\MauticReportBuilder;
use Mautic\\ReportBundle\\Crate\\ReportDataResult;
use Mautic\\ReportBundle\\Entity\\Report;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportEvent;
use Mautic\\ReportBundle\\Event\\ReportGraphEvent;
use Mautic\\ReportBundle\\Event\\ReportQueryEvent;
use Mautic\\ReportBundle\\Generator\\ReportGenerator;
use Mautic\\ReportBundle\\Helper\\ReportHelper;
use Mautic\\ReportBundle\\ReportEvents;
use PhpOffice\\PhpSpreadsheet\\Spreadsheet;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Exception\\SessionNotFoundException;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\Session\\Session;
use Symfony\\Component\\HttpFoundation\\Session\\SessionInterface;
use Symfony\\Component\\HttpFoundation\\StreamedResponse;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;
use Twig\\Environment;

/**
 * @extends FormModel<Report>
 */
class ReportModel extends FormModel implements GlobalSearchInterface
{
    public const CHANNEL_FEATURE = \x27reporting\x27;

    /**
     * @var array
     */
    private \$reportBuilderData;

    /**
     * @var mixed
     */
    protected \$defaultPageLimit;

    public function __construct(
        CoreParametersHelper \$coreParametersHelper,
        protected Environment \$twig,
        protected ChannelListHelper \$channelListHelper,
        protected FieldModel \$fieldModel,
        protected ReportHelper \$reportHelper,
        private CsvExporter \$csvExporter,
        private ExcelExporter \$excelExporter,
        EntityManagerInterface \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        private RequestStack \$requestStack,
    ) {
        \$this->defaultPageLimit  = \$coreParametersHelper->get(\x27default_pagelimit\x27);

        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @return \\Mautic\\ReportBundle\\Entity\\ReportRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Report::class);
    }

    public function getPermissionBase(): string
    {
        return \x27report:reports\x27;
    }

    protected function getSession(): SessionInterface
    {
        try {
            return \$this->requestStack->getSession();
        } catch (SessionNotFoundException) {
            return new Session(); // in case of CLI
        }
    }

    /**
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Report) {
            throw new MethodNotAllowedHttpException([\x27Report\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        \$options = array_merge(\$options, [
            \x27table_list\x27 => \$this->getTableData(\x27all\x27, \$entity->getSource()),
            \x27attr\x27       => [
                \x27readonly\x27 => false,
            ],
        ]);

        // Fire the REPORT_ON_BUILD event off to get the table/column data

        \$reportGenerator = new ReportGenerator(\$this->dispatcher, \$this->em->getConnection(), \$entity, \$this->channelListHelper, \$formFactory);

        return \$reportGenerator->getForm(\$entity, \$options);
    }

    public function getEntity(\$id = null): ?Report
    {
        if (null === \$id) {
            return new Report();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Report) {
            throw new MethodNotAllowedHttpException([\x27Report\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = ReportEvents::REPORT_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = ReportEvents::REPORT_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = ReportEvents::REPORT_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = ReportEvents::REPORT_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new ReportEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Build the table and graph data.
     *
     * @return mixed
     */
    public function buildAvailableReports(\$context, ?string \$reportSource = null)
    {
        if (empty(\$this->reportBuilderData[\$context])) {
            // Check to see if all has been obtained
            if (isset(\$this->reportBuilderData[\x27all\x27])) {
                \$this->reportBuilderData[\$context][\x27tables\x27] = \$this->reportBuilderData[\x27all\x27][\x27tables\x27][\$context] ?? [];
                \$this->reportBuilderData[\$context][\x27graphs\x27] = \$this->reportBuilderData[\x27all\x27][\x27graphs\x27][\$context] ?? [];
            } else {
                // build them
                \$eventContext = (\x27all\x27 == \$context) ? \x27\x27 : \$context;

                \$event = new ReportBuilderEvent(\$this->translator, \$this->channelListHelper, \$eventContext, \$this->fieldModel->getPublishedFieldArrays(), \$this->reportHelper, \$reportSource);
                \$this->dispatcher->dispatch(\$event, ReportEvents::REPORT_ON_BUILD);

                \$tables = \$event->getTables();
                \$graphs = \$event->getGraphs();

                if (\x27all\x27 == \$context) {
                    \$this->reportBuilderData[\$context][\x27tables\x27] = \$tables;
                    \$this->reportBuilderData[\$context][\x27graphs\x27] = \$graphs;
                } else {
                    if (isset(\$tables[\$context])) {
                        \$this->reportBuilderData[\$context][\x27tables\x27] = \$tables[\$context];
                    } else {
                        \$this->reportBuilderData[\$context][\x27tables\x27] = \$tables;
                    }

                    if (isset(\$graphs[\$context])) {
                        \$this->reportBuilderData[\$context][\x27graphs\x27] = \$graphs[\$context];
                    } else {
                        \$this->reportBuilderData[\$context][\x27graphs\x27] = \$graphs;
                    }
                }
            }
        }

        return \$this->reportBuilderData[\$context];
    }

    /**
     * Builds the table lookup data for the report forms.
     *
     * @param string \$context
     *
     * @return array
     */
    public function getTableData(\$context = \x27all\x27, ?string \$reportSource = null)
    {
        \$data = \$this->buildAvailableReports(\$context, \$reportSource);

        \$data = (!isset(\$data[\x27tables\x27])) ? [] : \$data[\x27tables\x27];

        if (array_key_exists(\x27columns\x27, \$data)) {
            \$data[\x27columns\x27] = \$this->preventSameAliases(\$data[\x27columns\x27]);
        }

        return \$data;
    }

    /**
     * Prevent same aliases using numeric suffixes for each alias.
     */
    private function preventSameAliases(array \$columns): array
    {
        \$existingAliases = [];

        foreach (\$columns as \$key => \$column) {
            \$alias = \$column[\x27alias\x27];

            // Count suffixes
            if (!array_key_exists(\$alias, \$existingAliases)) {
                \$existingAliases[\$alias] = 0;
            } else {
                ++\$existingAliases[\$alias];
            }

            // Add numeric suffix
            if (\$existingAliases[\$alias] > 0) {
                \$columns[\$key][\x27alias\x27] = \$alias.\$existingAliases[\$alias];
            }
        }

        return \$columns;
    }

    /**
     * @param string \$context
     *
     * @return mixed
     */
    public function getGraphData(\$context = \x27all\x27)
    {
        \$data = \$this->buildAvailableReports(\$context);

        return (!isset(\$data[\x27graphs\x27])) ? [] : \$data[\x27graphs\x27];
    }

    /**
     * @param string \$context
     *
     * @return \\stdClass [\x27choices\x27 => [], \x27choiceHtml\x27 => \x27\x27, definitions => []]
     */
    public function getColumnList(\$context, \$isGroupBy = false): \\stdClass
    {
        \$tableData           = \$this->getTableData(\$context);
        \$columns             = \$tableData[\x27columns\x27] ?? [];
        \$return              = new \\stdClass();
        \$return->choices     = [];
        \$return->choiceHtml  = \x27\x27;
        \$return->definitions = [];

        foreach (\$columns as \$column => \$data) {
            if (\$isGroupBy && (\x27unsubscribed\x27 == \$column || \x27unsubscribed_ratio\x27 == \$column || \x27unique_ratio\x27 == \$column)) {
                continue;
            }
            if (isset(\$data[\x27label\x27])) {
                \$return->choiceHtml .= \"<option value=\\\"\$column\\\">{\$data[\x27label\x27]}</option>\\n\";
                \$return->choices[\$column]     = \$data[\x27label\x27];
                \$return->definitions[\$column] = \$data;
            }
        }

        return \$return;
    }

    /**
     * @param string \$context
     *
     * return \\stdClass{filterList: mixed[], definitions: mixed[], operatorChoices: mixed[], operatorHtml: mixed[], filterListHtml: string}
     */
    public function getFilterList(\$context = \x27all\x27): \\stdClass
    {
        \$tableData = \$this->getTableData(\$context);

        \$return                  = new \\stdClass();
        \$filters                 = \$tableData[\x27filters\x27] ?? \$tableData[\x27columns\x27] ?? [];
        \$return->choices         = [];
        \$return->choiceHtml      = \x27\x27;
        \$return->definitions     = [];
        \$return->operatorHtml    = [];
        \$return->operatorChoices = [];

        foreach (\$filters as \$filter => \$data) {
            if (isset(\$data[\x27label\x27])) {
                \$return->definitions[\$filter] = \$data;
                \$return->choices[\$filter]     = \$data[\x27label\x27];
                \$return->choiceHtml .= \"<option value=\\\"\$filter\\\">{\$data[\x27label\x27]}</option>\\n\";

                \$return->operatorChoices[\$filter] = \$this->getOperatorOptions(\$data);
                \$return->operatorHtml[\$filter]    = \x27\x27;

                foreach (\$return->operatorChoices[\$filter] as \$value => \$label) {
                    \$return->operatorHtml[\$filter] .= \"<option value=\\\"\$value\\\">\$label</option>\\n\";
                }
            }
        }

        return \$return;
    }

    /**
     * @param string \$context
     *
     * @return \\stdClass [\x27choices\x27 => [], choiceHtml = \x27\x27]
     */
    public function getGraphList(\$context = \x27all\x27): \\stdClass
    {
        \$graphData          = \$this->getGraphData(\$context);
        \$return             = new \\stdClass();
        \$return->choices    = [];
        \$return->choiceHtml = \x27\x27;

        // First sort
        foreach (\$graphData as \$key => \$details) {
            \$return->choices[\$key] = \$this->translator->trans(\$key).\x27 (\x27.\$this->translator->trans(\x27mautic.report.graph.\x27.\$details[\x27type\x27]).\x27)\x27;
        }
        natsort(\$return->choices);

        foreach (\$return->choices as \$key => \$value) {
            \$return->choiceHtml .= \x27<option value=\"\x27.\$key.\x27\">\x27.\$value.\"</option>\\n\";
        }

        return \$return;
    }

    /**
     * Export report.
     *
     * @param string \$format
     * @param int    \$page
     *
     * @return StreamedResponse|Response
     *
     * @throws \\Exception
     */
    public function exportResults(\$format, Report \$report, ReportDataResult \$reportDataResult, \$handle = null, \$page = null)
    {
        \$date = (new DateTimeHelper())->toLocalString();
        \$name = str_replace(\x27 \x27, \x27_\x27, \$date).\x27_\x27.InputHelper::alphanum(\$report->getName(), false, \x27-\x27);

        switch (\$format) {
            case \x27csv\x27:
                if (!is_null(\$handle)) {
                    \$this->csvExporter->export(\$reportDataResult, \$handle, \$page);

                    return;
                }

                \$response = new StreamedResponse(
                    function () use (\$reportDataResult): void {
                        \$handle = fopen(\x27php://output\x27, \x27r+\x27);
                        \$this->csvExporter->export(\$reportDataResult, \$handle);
                        fclose(\$handle);
                    }
                );

                \$fileName = \$name.\x27.csv\x27;
                ExportResponse::setResponseHeaders(\$response, \$fileName);

                return \$response;

            case \x27html\x27:
                \$content = \$this->twig->render(
                    \x27@MauticReport/Report/export.html.twig\x27,
                    [
                        \x27pageTitle\x27        => \$name,
                        \x27report\x27           => \$report,
                        \x27reportDataResult\x27 => \$reportDataResult,
                    ]
                );

                return new Response(\$content);

            case \x27xlsx\x27:
                if (!class_exists(Spreadsheet::class)) {
                    throw new \\Exception(\x27PHPSpreadsheet is required to export to Excel spreadsheets\x27);
                }

                \$response = new StreamedResponse(
                    function () use (\$reportDataResult, \$name): void {
                        \$this->excelExporter->export(\$reportDataResult, \$name);
                    }
                );

                \$fileName = \$name.\x27.xlsx\x27;
                ExportResponse::setResponseHeaders(\$response, \$fileName);

                return \$response;

            default:
                return new Response();
        }
    }

    /**
     * Get report data for view rendering.
     *
     * @return mixed[]
     */
    public function getReportData(Report \$entity, ?FormFactoryInterface \$formFactory = null, array \$options = []): array
    {
        // Clone dateFrom/dateTo because they handled separately in charts
        \$chartDateFrom = isset(\$options[\x27dateFrom\x27]) ? clone \$options[\x27dateFrom\x27] : (new \\DateTime(\x27-30 days\x27));
        \$chartDateTo   = isset(\$options[\x27dateTo\x27]) ? clone \$options[\x27dateTo\x27] : (new \\DateTime());
        \$debugData     = [];

        // UI doesn\x27t set time so reset it to midnight. API can set time so do not reset it. Using DateTimeImmutable to distinguish.
        \$resetTime = !(isset(\$options[\x27dateFrom\x27]) && \$options[\x27dateFrom\x27] instanceof \\DateTimeImmutable);

        if (\$resetTime && isset(\$options[\x27dateFrom\x27])) {
            \$now = new \\DateTime();

            if (!isset(\$options[\x27dateTo\x27])) {
                \$options[\x27dateTo\x27] = \$now;
            }

            // Set time to the last second of the \"to date\" date
            if (\$now->format(\x27Y-m-d\x27) === \$options[\x27dateTo\x27]->format(\x27Y-m-d\x27)) {
                \$options[\x27dateTo\x27] = \$now->setTime(23, 59, 59);
            } else {
                \$options[\x27dateTo\x27]->setTime(23, 59, 59);
            }

            // Convert date ranges to UTC for fetching tabular data
            \$options[\x27dateFrom\x27]->setTimeZone(new \\DateTimeZone(\x27UTC\x27));
            \$options[\x27dateTo\x27]->setTimeZone(new \\DateTimeZone(\x27UTC\x27));
        }

        \$paginate        = !empty(\$options[\x27paginate\x27]);
        \$reportPage      = \$options[\x27reportPage\x27] ?? 1;
        \$data            = \$graphs            = [];
        \$reportGenerator = new ReportGenerator(\$this->dispatcher, \$this->getConnection(), \$entity, \$this->channelListHelper, \$formFactory);

        \$selectedColumns = \$entity->getColumns();
        \$totalResults    = \$limit    = 0;

        // Prepare the query builder
        \$tableDetails      = \$this->getTableData(\$entity->getSource());
        \$dataColumns       = \$dataAggregatorColumns = [];
        \$aggregatorColumns = (\$aggregators = \$entity->getAggregators()) ? \$aggregators : [];

        foreach (\$aggregatorColumns as \$aggregatorColumn) {
            \$selectedColumns[] = \$aggregatorColumn[\x27column\x27];
            // add aggregator columns to dataColumns also
            \$dataColumns[\$aggregatorColumn[\x27function\x27].\x27 \x27.\$aggregatorColumn[\x27column\x27]]           = \$aggregatorColumn[\x27column\x27];
            \$dataAggregatorColumns[\$aggregatorColumn[\x27function\x27].\x27 \x27.\$aggregatorColumn[\x27column\x27]] = \$aggregatorColumn[\x27column\x27];
        }
        // Build a reference for column to data column (without table prefix)
        foreach (\$tableDetails[\x27columns\x27] as \$dbColumn => &\$columnData) {
            \$dataColumns[\$columnData[\x27alias\x27]] = \$dbColumn;
        }

        \$session    = \$this->getSession();
        \$orderBy    = \x27\x27;
        \$orderByDir = \x27ASC\x27;
        // make sure to use the session if it\x27s started. Otherwise this is impossible to test:
        // Failed to start the session because headers have already been sent by \"/var/www/html/vendor/phpunit/phpunit/src/Util/Printer.php\" at line 104.
        if (\$session->isStarted()) {
            \$orderBy    = \$session->get(\x27mautic.report.\x27.\$entity->getId().\x27.orderby\x27, \$orderBy);
            \$orderByDir = \$session->get(\x27mautic.report.\x27.\$entity->getId().\x27.orderbydir\x27, \$orderByDir);
        }

        \$dataOptions = [
            \x27order\x27          => (!empty(\$orderBy)) ? [\$orderBy, \$orderByDir] : false,
            \x27columns\x27        => \$tableDetails[\x27columns\x27],
            \x27filters\x27        => \$tableDetails[\x27filters\x27] ?? \$tableDetails[\x27columns\x27],
            \x27dateFrom\x27       => \$options[\x27dateFrom\x27] ?? null,
            \x27dateTo\x27         => \$options[\x27dateTo\x27] ?? null,
            \x27dynamicFilters\x27 => \$options[\x27dynamicFilters\x27] ?? [],
        ];

        /** @var QueryBuilder \$query */
        \$query                 = \$reportGenerator->getQuery(\$dataOptions);
        \$options[\x27translator\x27] = \$this->translator;

        \$contentTemplate = \$reportGenerator->getContentTemplate();

        // set what page currently on so that we can return here after form submission/cancellation
        \$session = \$this->getSession();
        if (\$session->isStarted()) {
            \$session->set(\x27mautic.report.\x27.\$entity->getId().\x27.page\x27, \$reportPage);
        }

        // Reset the orderBy as it causes errors in graphs and the count query in table data
        \$parts = \$query->getQueryParts();
        \$order = \$parts[\x27orderBy\x27];
        \$query->resetQueryPart(\x27orderBy\x27);

        if (empty(\$options[\x27ignoreGraphData\x27])) {
            \$chartQuery            = new ChartQuery(\$this->em->getConnection(), \$chartDateFrom, \$chartDateTo);
            \$options[\x27chartQuery\x27] = \$chartQuery;

            // Check to see if this is an update from AJAX
            \$selectedGraphs = (!empty(\$options[\x27graphName\x27])) ? [\$options[\x27graphName\x27]] : \$entity->getGraphs();
            if (!empty(\$selectedGraphs)) {
                \$availableGraphs = \$this->getGraphData(\$entity->getSource());
                if (empty(\$query)) {
                    \$query = \$reportGenerator->getQuery();
                }

                \$eventGraphs                     = [];
                \$defaultGraphOptions             = \$options;
                \$defaultGraphOptions[\x27dateFrom\x27] = \$chartDateFrom;
                \$defaultGraphOptions[\x27dateTo\x27]   = \$chartDateTo;

                foreach (\$selectedGraphs as \$g) {
                    if (isset(\$availableGraphs[\$g])) {
                        \$graphOptions    = \$availableGraphs[\$g][\x27options\x27] ?? [];
                        \$graphOptions    = array_merge(\$defaultGraphOptions, \$graphOptions);
                        \$eventGraphs[\$g] = [
                            \x27options\x27 => \$graphOptions,
                            \x27type\x27    => \$availableGraphs[\$g][\x27type\x27],
                        ];
                    }
                }

                \$event = new ReportGraphEvent(\$entity, \$eventGraphs, \$query);
                \$this->dispatcher->dispatch(\$event, ReportEvents::REPORT_ON_GRAPH_GENERATE);
                \$graphs = \$event->getGraphs();

                unset(\$defaultGraphOptions);
            }
        }

        \$columnsAllowed = \$this->getColumnList(\$entity->getSource());
        \$order          = \$this->getOrderBySanitized(\$order, \$columnsAllowed);
        if (\$order[\x27hasOrderBy\x27]) {
            \$query->add(\x27orderBy\x27, \$order[\x27orderBy\x27]);
        }

        // Allow plugin to manipulate the query
        \$event = new ReportQueryEvent(\$entity, \$query, \$totalResults, \$dataOptions);
        \$this->dispatcher->dispatch(\$event, ReportEvents::REPORT_QUERY_PRE_EXECUTE);
        \$query = \$event->getQuery();

        if (empty(\$options[\x27ignoreTableData\x27]) && !empty(\$selectedColumns)) {
            if (\$paginate) {
                // Build the options array to pass into the query
                if (\$session->isStarted()) {
                    \$limit = \$session->get(\x27mautic.report.\x27.\$entity->getId().\x27.limit\x27, \$this->defaultPageLimit);
                }
                if (!empty(\$options[\x27limit\x27])) {
                    \$limit      = \$options[\x27limit\x27];
                    \$reportPage = \$options[\x27page\x27];
                }
                \$start = (1 === \$reportPage) ? 0 : ((\$reportPage - 1) * \$limit);
                if (\$start < 0) {
                    \$start = 0;
                }

                if (empty(\$options[\x27totalResults\x27])) {
                    \$options[\x27totalResults\x27] = \$totalResults = \$this->getTotalCount(\$query, \$debugData);
                } else {
                    \$totalResults = \$options[\x27totalResults\x27];
                }

                if (\$limit > 0) {
                    \$query->setFirstResult(\$start)
                        ->setMaxResults(\$limit);
                }
            }

            \$queryTime = microtime(true);
            \$data      = \$query->executeQuery()->fetchAllAssociative();
            \$queryTime = round((microtime(true) - \$queryTime) * 1000);

            if (\$queryTime >= 1000) {
                \$queryTime *= 1000;

                \$queryTime .= \x27s\x27;
            } else {
                \$queryTime .= \x27ms\x27;
            }

            if (!\$paginate) {
                \$totalResults = count(\$data);
            }

            // Allow plugin to manipulate the data
            \$event = new ReportDataEvent(\$entity, \$data, \$totalResults, \$dataOptions);
            \$this->dispatcher->dispatch(\$event, ReportEvents::REPORT_ON_DISPLAY);
            \$data        = \$event->getData();
            \$dataOptions = \$event->getOptions();
        }

        if (\$this->isDebugMode()) {
            \$debugData[\x27query\x27] = \$query->getSQL();
            \$params             = \$query->getParameters();

            foreach (\$params as \$name => \$param) {
                if (is_array(\$param)) {
                    \$param = implode(\"\x27,\x27\", \$param);
                }
                \$debugData[\x27query\x27] = str_replace(\":\$name\", \"\x27\$param\x27\", \$debugData[\x27query\x27]);
            }

            \$debugData[\x27query_time\x27] = \$queryTime ?? \x27N/A\x27;
        }

        foreach (\$data as \$keys => \$lead) {
            foreach (\$lead as \$key => \$field) {
                \$data[\$keys][\$key] = html_entity_decode((string) \$field, ENT_QUOTES);
            }
        }

        return [
            \x27totalResults\x27      => \$totalResults,
            \x27data\x27              => \$data,
            \x27dataColumns\x27       => \$dataColumns,
            \x27graphs\x27            => \$graphs,
            \x27contentTemplate\x27   => \$contentTemplate,
            \x27columns\x27           => \$dataOptions[\x27columns\x27],
            \x27limit\x27             => (\$paginate) ? \$limit : 0,
            \x27page\x27              => (\$paginate) ? \$reportPage : 1,
            \x27dateFrom\x27          => \$dataOptions[\x27dateFrom\x27],
            \x27dateTo\x27            => \$dataOptions[\x27dateTo\x27],
            \x27debug\x27             => \$debugData,
            \x27aggregatorColumns\x27 => \$dataAggregatorColumns,
        ];
    }

    /**
     * Sanitize order by array comparing it to the allowed columns.
     *
     * @param iterable<mixed> \$orderBys
     *
     * @return iterable<mixed>
     */
    private function getOrderBySanitized(iterable \$orderBys, \\stdClass \$allowedColumns): iterable
    {
        \$hasOrderBy = false;
        foreach (\$orderBys as \$key => \$orderBy) {
            if (\$this->orderByIsValid(\$orderBy, \$allowedColumns->choices)) {
                \$hasOrderBy = true;
                continue;
            }
            \$orderBys[\$key] = \x27\x27;
        }

        return [
            \x27orderBy\x27    => \$orderBys,
            \x27hasOrderBy\x27 => \$hasOrderBy,
        ];
    }

    /**
     * Check if order by is valid.
     *
     * @param array<string, string> \$allowedColumns
     */
    private function orderByIsValid(string \$order, array \$allowedColumns): bool
    {
        if (empty(\$order)) {
            return false;
        }

        \$orderBy         = \$order;
        \$oderByDirection = \x27\x27;

        if (str_contains(\$order, \x27 \x27)) {
            \$orderTemp       = explode(\x27 \x27, \$order);
            \$orderBy         = \$orderTemp[0];
            \$oderByDirection = \$orderTemp[1];
        }

        if (!array_key_exists(\$orderBy, \$allowedColumns) || !in_array(\$oderByDirection, [\x27ASC\x27, \x27DESC\x27, \x27\x27])) {
            return false;
        }

        return true;
    }

    /**
     * @return mixed[]
     */
    public function getReportsWithGraphs(): array
    {
        \$ownedBy = \$this->security->isGranted(\x27report:reports:viewother\x27) ? null : \$this->userHelper->getUser()->getId();

        return \$this->getRepository()->findReportsWithGraphs(\$ownedBy);
    }

    /**
     * Determine what operators should be used for the filter type.
     *
     * @return mixed|string
     */
    private function getOperatorOptions(array \$data)
    {
        if (isset(\$data[\x27operators\x27])) {
            // Custom operators
            \$options = \$data[\x27operators\x27];
        } else {
            \$operator = \$data[\x27operatorGroup\x27] ?? \$data[\x27type\x27];

            if (!array_key_exists(\$operator, MauticReportBuilder::OPERATORS)) {
                \$operator = \x27default\x27;
            }

            \$options = MauticReportBuilder::OPERATORS[\$operator];
        }

        foreach (\$options as &\$label) {
            \$label = \$this->translator->trans(\$label);
        }

        return \$options;
    }

    private function getTotalCount(QueryBuilder \$qb, array &\$debugData): int
    {
        \$countQb = clone \$qb;
        \$countQb->resetQueryParts();

        \$countQb->select(\x27count(*)\x27)
            ->from(\x27(\x27.\$qb->getSQL().\x27)\x27, \x27c\x27);

        if (\$this->isDebugMode()) {
            \$debugData[\x27count_query\x27] = \$countQb->getSQL();
        }

        return (int) \$countQb->executeQuery()->fetchOne();
    }

    /**
     * @param int \$segmentId
     */
    public function getReportsIdsWithDependenciesOnSegment(\$segmentId): array
    {
        \$search = \x27lll.leadlist_id\x27;
        \$filter = [
            \x27force\x27  => [
                [\x27column\x27 => \x27r.filters\x27, \x27expr\x27 => \x27LIKE\x27, \x27value\x27=>\x27%\x27.\$search.\x27\"%\x27],
            ],
        ];
        \$entities = \$this->getEntities(
            [
                \x27filter\x27     => \$filter,
            ]
        );
        \$dependents = [];
        foreach (\$entities as \$entity) {
            \$retrFilters = \$entity->getFilters();
            foreach (\$retrFilters as \$eachFilter) {
                if (\$eachFilter[\x27column\x27] == \$search && \$eachFilter[\x27value\x27] == \$segmentId) {
                    \$dependents[] = \$entity->getId();
                }
            }
        }

        return \$dependents;
    }

    /**
     * @return array<int, int>
     */
    public function getReportsIdsWithDependenciesOnEmail(int \$emailId): array
    {
        \$search = \x27e.id\x27;
        \$filter = [
            \x27force\x27  => [
                [\x27column\x27 => \x27r.source\x27, \x27expr\x27 => \x27IN\x27, \x27value\x27=> [\x27emails\x27, \x27email.stats\x27]],
                [\x27column\x27 => \x27r.filters\x27, \x27expr\x27 => \x27LIKE\x27, \x27value\x27=>\x27%\x27.\$search.\x27\"%\x27],
            ],
        ];
        \$entities = \$this->getEntities(
            [
                \x27filter\x27     => \$filter,
            ]
        );

        \$dependents = [];
        foreach (\$entities as \$entity) {
            foreach (\$entity->getFilters() as \$entityFilter) {
                if (\$entityFilter[\x27column\x27] == \$search && \$entityFilter[\x27value\x27] == \$emailId) {
                    \$dependents[] = \$entity->getId();
                }
            }
        }

        return array_unique(\$dependents);
    }

    /**
     * @return array<int, int>
     */
    public function getReportsIdsWithDependenciesOnTag(int \$tagId): array
    {
        \$search = \x27tag\x27;
        \$filter = [
            \x27force\x27  => [
                [\x27column\x27 => \x27r.filters\x27, \x27expr\x27 => \x27LIKE\x27, \x27value\x27=>\x27%\x27.\$search.\x27\"%\x27],
            ],
        ];
        \$entities = \$this->getEntities(
            [
                \x27filter\x27     => \$filter,
            ]
        );

        \$dependents = [];
        foreach (\$entities as \$entity) {
            foreach (\$entity->getFilters() as \$entityFilter) {
                if (\$entityFilter[\x27column\x27] == \$search && (is_array(\$entityFilter[\x27value\x27]) && in_array(\$tagId, \$entityFilter[\x27value\x27]))) {
                    \$dependents[] = \$entity->getId();
                }
            }
        }

        return array_unique(\$dependents);
    }

    /**
     * @return \\Doctrine\\DBAL\\Connection
     */
    private function getConnection()
    {
        \$connection = \$this->em->getConnection();
        if (\$connection instanceof PrimaryReadReplicaConnection) {
            \$connection->ensureConnectedToReplica();
        }

        return \$connection;
    }

    protected function isDebugMode(): bool
    {
        return MAUTIC_ENV == \x27dev\x27 || \$this->coreParametersHelper->get(\x27debug\x27);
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
        return "@bundles/ReportBundle/Model/ReportModel.php";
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
        return new Source("", "@bundles/ReportBundle/Model/ReportModel.php", "/var/www/html/mautic/app/bundles/ReportBundle/Model/ReportModel.php");
    }
}
