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

/* @bundles/ReportBundle/Model/ReportExporter.php */
class __TwigTemplate_bf088686bab0a93373572dbf497601b4 extends Template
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

use Mautic\\CoreBundle\\Event\\JobExtendTimeEvent;
use Mautic\\ReportBundle\\Adapter\\ReportDataAdapter;
use Mautic\\ReportBundle\\Entity\\Scheduler;
use Mautic\\ReportBundle\\Event\\ReportScheduleSendEvent;
use Mautic\\ReportBundle\\Exception\\FileIOException;
use Mautic\\ReportBundle\\ReportEvents;
use Mautic\\ReportBundle\\Scheduler\\Enum\\SchedulerEnum;
use Mautic\\ReportBundle\\Scheduler\\Option\\ExportOption;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class ReportExporter
{
    public function __construct(
        private ScheduleModel \$schedulerModel,
        private ReportDataAdapter \$reportDataAdapter,
        private ReportExportOptions \$reportExportOptions,
        private ReportFileWriter \$reportFileWriter,
        private EventDispatcherInterface \$eventDispatcher,
    ) {
    }

    /**
     * @throws FileIOException
     */
    public function processExport(ExportOption \$exportOption): void
    {
        \$schedulers = \$this->schedulerModel->getScheduledReportsForExport(\$exportOption);
        foreach (\$schedulers as \$scheduler) {
            \$this->processReport(\$scheduler);
        }
    }

    /**
     * @throws FileIOException
     */
    private function processReport(Scheduler \$scheduler): void
    {
        \$report = \$scheduler->getReport();

        \$dateTo = clone \$scheduler->getScheduleDate();
        \$dateTo->setTime(0, 0, 0);

        \$dateFrom = clone \$dateTo;
        switch (\$report->getScheduleUnit()) {
            case SchedulerEnum::UNIT_NOW:
                \$dateFrom->sub(new \\DateInterval(\x27P10Y\x27));
                \$this->schedulerModel->turnOffScheduler(\$report);
                break;
            case SchedulerEnum::UNIT_DAILY:
                \$dateFrom->sub(new \\DateInterval(\x27P1D\x27));
                break;
            case SchedulerEnum::UNIT_WEEKLY:
                \$dateFrom->sub(new \\DateInterval(\x27P7D\x27));
                break;
            case SchedulerEnum::UNIT_MONTHLY:
                \$dateFrom->sub(new \\DateInterval(\x27P1M\x27));
                break;
        }

        \$this->reportExportOptions->setDateFrom(\$dateFrom);
        \$this->reportExportOptions->setDateTo(\$dateTo->sub(new \\DateInterval(\x27PT1S\x27)));

        // just published reports, but schedule continue
        if (\$report->isPublished()) {
            \$this->reportExportOptions->beginExport();
            while (true) {
                \$data = \$this->reportDataAdapter->getReportData(\$report, \$this->reportExportOptions);

                \$this->reportFileWriter->writeReportData(\$scheduler, \$data, \$this->reportExportOptions);

                \$totalResults = \$data->getTotalResults();
                unset(\$data);

                if (\$this->reportExportOptions->getNumberOfProcessedResults() >= \$totalResults) {
                    break;
                }
                \$this->eventDispatcher->dispatch(new JobExtendTimeEvent());
                \$this->reportExportOptions->nextBatch();
            }

            \$file  = \$this->reportFileWriter->getFilePath(\$scheduler);
            \$event = new ReportScheduleSendEvent(\$scheduler, \$file);
            \$this->eventDispatcher->dispatch(\$event, ReportEvents::REPORT_SCHEDULE_SEND);
        }

        \$this->schedulerModel->reportWasScheduled(\$report);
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
        return "@bundles/ReportBundle/Model/ReportExporter.php";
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
        return new Source("", "@bundles/ReportBundle/Model/ReportExporter.php", "/var/www/html/mautic/app/bundles/ReportBundle/Model/ReportExporter.php");
    }
}
