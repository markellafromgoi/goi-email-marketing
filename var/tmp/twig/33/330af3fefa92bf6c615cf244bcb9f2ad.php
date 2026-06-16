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

/* @bundles/LeadBundle/Command/DeduplicateCommand.php */
class __TwigTemplate_59a242cc508215b0d8cb0469221b3d4c extends Template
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

namespace Mautic\\LeadBundle\\Command;

use Mautic\\CoreBundle\\Service\\ProcessQueue;
use Mautic\\LeadBundle\\Deduplicate\\ContactDeduper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Helper\\ProgressBar;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\DependencyInjection\\ParameterBag\\ParameterBagInterface;
use Symfony\\Component\\Process\\Process;
use Symfony\\Component\\Stopwatch\\Stopwatch;

#[AsCommand(
    name: DeduplicateCommand::NAME,
    description: \x27Merge contacts based on same unique identifiers\x27
)]
class DeduplicateCommand extends Command
{
    public const NAME = \x27mautic:contacts:deduplicate\x27;

    public function __construct(
        private ContactDeduper \$contactDeduper,
        private ParameterBagInterface \$params,
    ) {
        parent::__construct();
    }

    public function configure(): void
    {
        parent::configure();

        \$this
            ->addOption(
                \x27--newer-into-older\x27,
                null,
                InputOption::VALUE_NONE,
                \x27By default, this command will merge older contacts and activity into the newer. Use this flag to reverse that behavior.\x27
            )
            ->addOption(
                \x27--batch\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27How many contact duplicates to process at once. Defaults to 100.\x27,
                100
            )
            ->addOption(
                \x27--processes\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27The commands can run in multiple PHP processes. This option defines how many processes to run. Defaults to 1.\x27,
                1
            )
            ->setHelp(
                <<<\x27EOT\x27
The <info>%command.name%</info> command will dedpulicate contacts based on unique identifier values. 

<info>php %command.full_name%</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$newerIntoOlder  = (bool) \$input->getOption(\x27newer-into-older\x27);
        \$batch           = (int) \$input->getOption(\x27batch\x27);
        \$processes       = (int) \$input->getOption(\x27processes\x27);
        \$uniqueFields    = \$this->contactDeduper->getUniqueFields(\x27lead\x27);
        \$duplicateCount  = \$this->contactDeduper->countDuplicatedContacts(array_keys(\$uniqueFields));
        \$stopwatch       = new Stopwatch();

        if (!\$duplicateCount) {
            \$output->writeln(\x27<error>No contacts to deduplicate.</error>\x27);

            return Command::FAILURE;
        }

        \$stopwatch->start(\x27deduplicate\x27);

        \$output->writeln(\x27Deduplicating contacts based on unique identifiers: \x27.implode(\x27, \x27, \$uniqueFields));
        \$output->writeln(\"{\$duplicateCount} contacts found to deduplicate\");

        \$processQueue = new ProcessQueue(\$processes);
        \$processCount = (int) ceil(\$duplicateCount / \$batch);

        \$output->writeln(\x27\x27);
        \$output->writeln(\"Finding duplicates and creating processes for deduplication. {\$processCount} processes will be queued.\");

        \$contactIds      = \$this->contactDeduper->getDuplicateContactIds(array_keys(\$uniqueFields));
        \$contactIdChunks = array_chunk(\$contactIds, \$batch);
        foreach (\$contactIdChunks as \$contactIdBatch) {
            \$command = [
                \$this->params->get(\x27kernel.project_dir\x27).\x27/bin/console\x27,
                DeduplicateIdsCommand::NAME,
                \x27--contact-ids\x27,
                implode(\x27,\x27, \$contactIdBatch),
                \x27-e\x27,
                MAUTIC_ENV,
            ];

            if (\$newerIntoOlder) {
                \$command[] = \x27--newer-into-older\x27;
            }

            \$envParams = [
                \x27db_table_prefix\x27                     => MAUTIC_TABLE_PREFIX,
                \x27contact_unique_identifiers_operator\x27 => \$this->params->get(\x27mautic.contact_unique_identifiers_operator\x27),
            ];

            \$processQueue->enqueue(new Process(\$command, null, [\x27MAUTIC_CONFIG_PARAMETERS\x27 => json_encode(\$envParams)]));
        }

        \$output->writeln(\x27\x27);
        \$output->writeln(\"Starting to execute the {\$processCount} processes for deduplication. {\$processes} processes will be executed in parallel.\");

        \$progressBar = new ProgressBar(\$output, \$processCount);
        \$progressBar->setFormat(\x27debug\x27);
        \$progressBar->start();

        \$processQueue->refresh();

        while (\$processQueue->isProcessing()) {
            usleep(100);
            \$processQueue->refresh();
            \$progressBar->setProgress(\$processQueue->getProcessedCount());
        }

        \$output->writeln(\x27\x27);
        \$output->writeln(\x27\x27);
        \$output->writeln(\x27All processes have finished. The output of each process is below.\x27);

        foreach (\$processQueue->getProcessed() as \$process) {
            \$output->writeln(\"<comment>{\$process->getCommandLine()}</comment>\");
            if (0 === \$process->getExitCode()) {
                \$output->writeln(\"<info>{\$process->getOutput()}</info>\");
            } else {
                \$output->writeln(\"<error>{\$process->getErrorOutput()}</error>\");
            }
        }

        \$progressBar->finish();

        \$event = \$stopwatch->stop(\x27deduplicate\x27);
        \$output->writeln(\x27\x27);
        \$output->writeln(\"Duration: {\$event->getDuration()} ms, Memory: {\$event->getMemory()} bytes\");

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
        return "@bundles/LeadBundle/Command/DeduplicateCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Command/DeduplicateCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Command/DeduplicateCommand.php");
    }
}
