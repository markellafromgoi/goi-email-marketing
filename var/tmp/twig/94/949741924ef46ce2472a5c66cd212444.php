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

/* @bundles/ReportBundle/ReportEvents.php */
class __TwigTemplate_a6f4d2285ecf02ce26cdcf1ff2e01e62 extends Template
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

namespace Mautic\\ReportBundle;

/**
 * Events available for ReportBundle.
 */
final class ReportEvents
{
    /**
     * The mautic.report_pre_save event is dispatched right before a report is persisted.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportEvent instance.
     *
     * @var string
     */
    public const REPORT_PRE_SAVE = \x27mautic.report_pre_save\x27;

    /**
     * The mautic.report_post_save event is dispatched right after a report is persisted.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportEvent instance.
     *
     * @var string
     */
    public const REPORT_POST_SAVE = \x27mautic.report_post_save\x27;

    /**
     * The mautic.report_pre_delete event is dispatched prior to when a report is deleted.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportEvent instance.
     *
     * @var string
     */
    public const REPORT_PRE_DELETE = \x27mautic.report_pre_delete\x27;

    /**
     * The mautic.report_post_delete event is dispatched after a report is deleted.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportEvent instance.
     *
     * @var string
     */
    public const REPORT_POST_DELETE = \x27mautic.report_post_delete\x27;

    /**
     * The mautic.report_on_build event is dispatched before displaying the report builder form to allow
     * bundles to specify report sources and columns.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportBuilderEvent instance.
     *
     * @var string
     */
    public const REPORT_ON_BUILD = \x27mautic.report_on_build\x27;

    /**
     * The mautic.report_on_generate event is dispatched when generating a report to build the base query.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportGeneratorEvent instance.
     *
     * @var string
     */
    public const REPORT_ON_GENERATE = \x27mautic.report_on_generate\x27;

    /**
     * The mautic.report_query_pre_execute event is dispatched to allow a plugin to alter the query before execution.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportQueryEvent instance.
     *
     * @var string
     */
    public const REPORT_QUERY_PRE_EXECUTE = \x27mautic.report_query_pre_execute\x27;

    /**
     * The mautic.report_on_display event is dispatched when displaying a report.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportDataEvent instance.
     *
     * @var string
     */
    public const REPORT_ON_DISPLAY = \x27mautic.report_on_display\x27;

    /**
     * The mautic.report_on_graph_generate event is dispatched to generate a graph data.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportGraphEvent instance.
     *
     * @var string
     */
    public const REPORT_ON_GRAPH_GENERATE = \x27mautic.report_on_graph_generate\x27;

    /**
     * The mautic.report_schedule_send event is dispatched to send an exported report to a user.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ReportScheduleSendEvent instance.
     *
     * @var string
     */
    public const REPORT_SCHEDULE_SEND = \x27mautic.report_schedule_send\x27;

    /**
     * The mautic.report_on_column_collect event is dispatched during the report building to allow
     * bundles to add the columns of mapped objects.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\ColumnCollectEvent instance.
     *
     * @var string
     */
    public const REPORT_ON_COLUMN_COLLECT = \x27mautic.report_on_column_collect\x27;

    /**
     * The mautic.report_cleanup event is dispatched to cleanup report files after they had been sent via email.
     *
     * The event listener receives a Mautic\\ReportBundle\\Event\\PermanentReportFileCreated instance.
     *
     * @var string
     */
    public const REPORT_PERMANENT_FILE_CREATED = \x27mautic.report_permanent_file_created\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ReportBundle/ReportEvents.php";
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
        return new Source("", "@bundles/ReportBundle/ReportEvents.php", "/var/www/html/mautic/app/bundles/ReportBundle/ReportEvents.php");
    }
}
