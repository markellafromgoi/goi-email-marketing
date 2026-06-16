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

/* @bundles/ReportBundle/Scheduler/Command/ExportSchedulerCommand.php */
class __TwigTemplate_e6e2baced2ce6173d4833b789fc589a1 extends Template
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

namespace Mautic\\ReportBundle\\Scheduler\\Command;

use Mautic\\ReportBundle\\Exception\\FileIOException;
use Mautic\\ReportBundle\\Model\\ReportCleanup;
use Mautic\\ReportBundle\\Model\\ReportExporter;
use Mautic\\ReportBundle\\Scheduler\\Option\\ExportOption;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:reports:scheduler\x27,
    description: \"Processes scheduler for report\x27s export\"
)]
class ExportSchedulerCommand extends Command
{
    public function __construct(
        private ReportExporter \$reportExporter,
        private ReportCleanup \$reportCleanup,
        private TranslatorInterface \$translator,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->addOption(\x27--report\x27, \x27report\x27, InputOption::VALUE_OPTIONAL, \x27ID of report. Process all reports if not set.\x27);
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$report = \$input->getOption(\x27report\x27);

        if (!is_null(\$report) && !is_numeric(\$report)) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.report.schedule.command.invalid_parameter\x27).\x27</error>\x27);

            return Command::INVALID;
        }

        try {
            \$exportOption = new ExportOption((int) \$report);
        } catch (\\InvalidArgumentException \$e) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.report.schedule.command.invalid_parameter\x27).\x27</error>\x27);

            return Command::SUCCESS;
        }

        try {
            if (\$exportOption->getReportId()) {
                \$this->reportCleanup->cleanup(\$exportOption->getReportId());
            } else {
                \$this->reportCleanup->cleanupAll();
            }

            \$this->reportExporter->processExport(\$exportOption);

            \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.report.schedule.command.finished\x27).\x27</info>\x27);
        } catch (FileIOException \$e) {
            \$output->writeln(\x27<error>\x27.\$e->getMessage().\x27</error>\x27);
        }

        return Command::SUCCESS;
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
        return "@bundles/ReportBundle/Scheduler/Command/ExportSchedulerCommand.php";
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
        return new Source("", "@bundles/ReportBundle/Scheduler/Command/ExportSchedulerCommand.php", "/var/www/html/mautic/app/bundles/ReportBundle/Scheduler/Command/ExportSchedulerCommand.php");
    }
}
