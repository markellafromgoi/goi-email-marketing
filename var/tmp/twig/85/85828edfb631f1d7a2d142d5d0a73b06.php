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

/* @bundles/LeadBundle/Command/ImportCommand.php */
class __TwigTemplate_47ab9cd850713b008d4dc46f4a19bcc9 extends Template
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

namespace Mautic\\LeadBundle\\Command;

use Mautic\\CoreBundle\\Model\\NotificationModel;
use Mautic\\CoreBundle\\ProcessSignal\\ProcessSignalService;
use Mautic\\LeadBundle\\Entity\\Import;
use Mautic\\LeadBundle\\Exception\\ImportDelayedException;
use Mautic\\LeadBundle\\Exception\\ImportFailedException;
use Mautic\\LeadBundle\\Helper\\Progress;
use Mautic\\LeadBundle\\Model\\ImportModel;
use Mautic\\UserBundle\\Security\\UserTokenSetter;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to import data.
 */
#[AsCommand(
    name: ImportCommand::COMMAND_NAME,
    description: \x27Imports data to Mautic\x27
)]
class ImportCommand extends Command
{
    public const COMMAND_NAME = \x27mautic:import\x27;

    public function __construct(
        private TranslatorInterface \$translator,
        private ImportModel \$importModel,
        private ProcessSignalService \$processSignalService,
        private UserTokenSetter \$userTokenSetter,
        private LoggerInterface \$logger,
        private NotificationModel \$notificationModel,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
            ->addOption(\x27--id\x27, \x27-i\x27, InputOption::VALUE_OPTIONAL, \x27Specific ID to import. Defaults to next in the queue.\x27, false)
            ->addOption(\x27--limit\x27, \x27-l\x27, InputOption::VALUE_OPTIONAL, \x27Maximum number of records to import for this script execution.\x27, 0)
            ->setHelp(
                <<<\x27EOT\x27
The <info>%command.name%</info> command starts to import CSV files when some are created.

<info>php %command.full_name%</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$start    = microtime(true);
        \$progress = new Progress(\$output);
        \$id       = (int) \$input->getOption(\x27id\x27);
        \$limit    = (int) \$input->getOption(\x27limit\x27);

        \$this->processSignalService->registerSignalHandler(fn (int \$signal) => \$output->writeln(sprintf(\x27Signal %d caught.\x27, \$signal)));

        if (\$id) {
            \$import = \$this->importModel->getEntity(\$id);

            // This specific import was not found
            if (!\$import) {
                \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.core.error.notfound\x27, [], \x27flashes\x27).\x27</error>\x27);

                return Command::FAILURE;
            }
        } else {
            \$import = \$this->importModel->getImportToProcess();

            // No import waiting in the queue. Finish silently.
            if (null === \$import) {
                return Command::SUCCESS;
            }
        }

        \$user = \$import->getModifiedBy();

        if (!\$user) {
            throw new \\RuntimeException(\x27Import does not have \"modifiedBy\" property set.\x27);
        }

        \$this->userTokenSetter->setUser(\$user);

        \$output->writeln(\x27<info>\x27.\$this->translator->trans(
            \x27mautic.lead.import.is.starting\x27,
            [
                \x27%id%\x27    => \$import->getId(),
                \x27%lines%\x27 => \$import->getLineCount(),
            ]
        ).\x27</info>\x27);

        try {
            \$this->importModel->beginImport(\$import, \$progress, \$limit, \$start);
        } catch (ImportFailedException \$e) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(
                \x27mautic.lead.import.failed\x27,
                [
                    \x27%reason%\x27 => \$import->getStatusInfo(),
                ]
            ).\x27</error>\x27);

            \$this->logError(\$import, \$e);

            \$this->notify(
                \$import,
                \$start,
                \$this->translator->trans(\x27mautic.lead.import.failed\x27, [\x27%reason%\x27 => \$import->getStatusInfo()]),
                \x27error\x27
            );

            return Command::FAILURE;
        } catch (ImportDelayedException \$e) {
            \$output->writeln(\x27<info>\x27.\$this->translator->trans(
                \x27mautic.lead.import.delayed\x27,
                [
                    \x27%reason%\x27 => \$import->getStatusInfo(),
                ]
            ).\x27</info>\x27);

            \$this->logError(\$import, \$e);

            \$this->notify(
                \$import,
                \$start,
                \$this->translator->trans(\x27mautic.lead.import.delayed\x27, [\x27%reason%\x27 => \$import->getStatusInfo()]),
                \x27warning\x27
            );

            return Command::FAILURE;
        }

        // Success
        \$output->writeln(\x27<info>\x27.\$this->translator->trans(
            \x27mautic.lead.import.result\x27,
            [
                \x27%lines%\x27   => \$import->getProcessedRows(),
                \x27%created%\x27 => \$import->getInsertedCount(),
                \x27%updated%\x27 => \$import->getUpdatedCount(),
                \x27%ignored%\x27 => \$import->getIgnoredCount(),
                \x27%time%\x27    => round(microtime(true) - \$start, 2),
            ]
        ).\x27</info>\x27);

        // Notification is now handled in ImportModel::beginImport to avoid duplicates
        // and to include the link to the imported file

        return Command::SUCCESS;
    }

    private function logError(Import \$import, \\Exception \$exception): void
    {
        \$message = \x27 Import id: \x27.\$import->getId();
        \$message .= \x27 Import Status: \x27.\$import->getStatus();
        \$message .= \x27 Reason: \x27.\$import->getStatusInfo();
        \$message .= \x27 Exception: \x27.\$exception;

        \$this->logger->warning(\$message);
    }

    private function notify(Import \$import, float \$start, string \$header, string \$type = \x27info\x27): void
    {
        \$this->notificationModel->addNotification(
            \$this->translator->trans(
                \x27mautic.lead.import.result\x27,
                [
                    \x27%lines%\x27   => \$import->getProcessedRows(),
                    \x27%created%\x27 => \$import->getInsertedCount(),
                    \x27%updated%\x27 => \$import->getUpdatedCount(),
                    \x27%ignored%\x27 => \$import->getIgnoredCount(),
                    \x27%time%\x27    => round(microtime(true) - \$start, 2),
                ]
            ),
            \$type,
            false,
            \$header,
            \x27ri-download-line\x27
        );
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
        return "@bundles/LeadBundle/Command/ImportCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Command/ImportCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Command/ImportCommand.php");
    }
}
