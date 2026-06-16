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

/* @bundles/ReportBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_c8c95feb4aac5e5c70c2bf1610143a0b extends Template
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

namespace Mautic\\ReportBundle\\EventListener;

use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\DashboardBundle\\Entity\\Widget;
use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Mautic\\ReportBundle\\Entity\\Report;
use Mautic\\ReportBundle\\Form\\Type\\ReportWidgetType;
use Mautic\\ReportBundle\\Model\\ReportModel;

class DashboardSubscriber extends MainDashboardSubscriber
{
    private const TABLE_ROW_LIMIT = 10;

    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27report\x27;

    /**
     * Define the widget(s).
     *
     * @var string
     */
    protected \$types = [
        \x27report\x27 => [
            \x27formAlias\x27 => ReportWidgetType::class,
        ],
    ];

    /**
     * Define permissions to see those widgets.
     *
     * @var array
     */
    protected \$permissions = [
        \x27report:reports:viewown\x27,
        \x27report:reports:viewother\x27,
    ];

    public function __construct(
        protected ReportModel \$reportModel,
        protected CorePermissions \$security,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);

        if (\x27report\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();
            if (!\$event->isCached()) {
                [\$reportId, \$graph]     = explode(\x27:\x27, \$params[\x27graph\x27]);
                \$report                 = \$this->reportModel->getEntity(\$reportId);

                if (\$report && \$this->security->hasEntityAccess(\x27report:reports:viewown\x27, \x27report:reports:viewother\x27, \$report->getCreatedBy())) {
                    \$reportOptions = \$this->prepareReportOptions(\$graph, \$params);
                    \$reportData    = \$this->reportModel->getReportData(\$report, null, \$reportOptions);

                    if (isset(\$reportData[\x27graphs\x27][\$graph])) {
                        \$graphData = \$reportData[\x27graphs\x27][\$graph];
                        if (!isset(\$graphData[\x27data\x27])) {
                            \$graphData[\x27data\x27] = \$reportData[\x27data\x27];
                        }

                        \$templateData = \$this->prepareTemplateData(\$graphData, \$widget, \$report, \$params, \$reportData[\x27columns\x27]);
                        \$event->setTemplateData(\$templateData);
                    }
                }
            }
            \$event->setTemplate(\x27@MauticReport/SubscribedEvents/Dashboard/widget.html.twig\x27);
            \$event->stopPropagation();
        }
    }

    /**
     * @param array<string, int|string|bool|array<string, mixed>> \$params
     *
     * @return array<string, int|string|bool|\\DateTime>
     */
    private function prepareReportOptions(string \$graph, array \$params): array
    {
        \$graphData = \$this->reportModel->getGraphData(\$params[\x27graph\x27]);
        \$type      = \$graphData[\$graph][\x27type\x27] ?? \x27table\x27;

        \$options = [
            \x27ignoreTableData\x27 => \x27table\x27 !== \$type,
            \x27graphName\x27       => \$graph,
            \x27dateFrom\x27        => \$params[\x27dateFrom\x27],
            \x27dateTo\x27          => \$params[\x27dateTo\x27],
        ];

        if (\x27table\x27 === \$type) {
            \$options[\x27paginate\x27] = true;
            \$options[\x27limit\x27]    = self::TABLE_ROW_LIMIT;
            \$options[\x27page\x27]     = 1;
        }

        return \$options;
    }

    /**
     * @param array<string, string|array<int|string, string|bool|int|mixed>> \$graphData
     * @param array<string, int|string|bool|array<string, mixed>>            \$params
     * @param string[][]                                                     \$columns
     *
     * @return array<string, array<int|string, string[]|string>|bool|\\DateTime|int|string>
     */
    private function prepareTemplateData(array \$graphData, Widget \$widget, Report \$report, array \$params, array \$columns): array
    {
        \$templateData = [
            \x27chartData\x27   => \$graphData[\x27data\x27],
            \x27chartType\x27   => \$graphData[\x27type\x27],
            \x27chartHeight\x27 => \$widget->getHeight() - 90,
            \x27reportId\x27    => \$report->getId(),
            \x27dateFrom\x27    => \$params[\x27dateFrom\x27],
            \x27dateTo\x27      => \$params[\x27dateTo\x27],
        ];

        if (\x27table\x27 === \$graphData[\x27type\x27]) {
            \$templateData[\x27chartHeight\x27] = \$widget->getHeight();
            \$templateData[\x27tableHeader\x27] = \$this->getTableHeader(\$columns, \$report->getColumns());
        }

        return \$templateData;
    }

    /**
     * @param string[][]                \$columns
     * @param array<int|string, string> \$columnOrder
     *
     * @return array<int, string>
     */
    private function getTableHeader(array \$columns, array \$columnOrder): array
    {
        return array_values(array_filter(
            array_map(fn (\$key) => \$columns[\$key][\x27label\x27] ?? null, \$columnOrder)
        ));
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
        return "@bundles/ReportBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/ReportBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/ReportBundle/EventListener/DashboardSubscriber.php");
    }
}
