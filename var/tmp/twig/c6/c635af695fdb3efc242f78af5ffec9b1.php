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

/* @bundles/ReportBundle/Config/services.php */
class __TwigTemplate_2282c5d7529985e9b26897829275cef2 extends Template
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

declare(strict_types=1);

use Mautic\\CoreBundle\\DependencyInjection\\MauticCoreExtension;
use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
        \x27Generator\x27,
        \x27Builder/MauticReportBuilder.php\x27,
        \x27Form/DataTransformer/ReportFilterDataTransformer.php\x27,
        \x27Scheduler/Entity\x27,
        \x27Scheduler/Option\x27,
    ];

    \$services->load(\x27Mautic\\\\ReportBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\ReportBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27);

    \$services->alias(\x27mautic.report.model.report\x27, Mautic\\ReportBundle\\Model\\ReportModel::class);
    \$services->alias(\x27mautic.report.model.csv_exporter\x27, Mautic\\ReportBundle\\Model\\CsvExporter::class);
    \$services->alias(\x27mautic.report.model.excel_exporter\x27, Mautic\\ReportBundle\\Model\\ExcelExporter::class);
    \$services->alias(\x27mautic.report.model.report_exporter\x27, Mautic\\ReportBundle\\Model\\ReportExporter::class);
    \$services->alias(\x27mautic.report.model.schedule_model\x27, Mautic\\ReportBundle\\Model\\ScheduleModel::class);
    \$services->alias(\x27mautic.report.model.report_export_options\x27, Mautic\\ReportBundle\\Model\\ReportExportOptions::class);
    \$services->alias(\x27mautic.report.model.report_file_writer\x27, Mautic\\ReportBundle\\Model\\ReportFileWriter::class);
    \$services->alias(\x27mautic.report.model.export_handler\x27, Mautic\\ReportBundle\\Model\\ExportHandler::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ReportBundle/Config/services.php";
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
        return new Source("", "@bundles/ReportBundle/Config/services.php", "/var/www/html/mautic/app/bundles/ReportBundle/Config/services.php");
    }
}
