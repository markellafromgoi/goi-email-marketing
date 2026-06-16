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

/* @bundles/CoreBundle/Command/CleanupMaintenanceCommand.php */
class __TwigTemplate_c1d53ae728cd4652a08b74958d715bc4 extends Template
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

namespace Mautic\\CoreBundle\\Command;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\MaintenanceEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Helper\\Table;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Question\\ConfirmationQuestion;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to purge old data per settings.
 */
#[AsCommand(
    name: CleanupMaintenanceCommand::NAME,
    description: \x27Updates the Mautic application\x27
)]
class CleanupMaintenanceCommand extends ModeratedCommand
{
    public const NAME = \x27mautic:maintenance:cleanup\x27;

    public function __construct(
        private TranslatorInterface \$translator,
        private EventDispatcherInterface \$dispatcher,
        PathsHelper \$pathsHelper,
        private CoreParametersHelper \$coreParametersHelper,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure(): void
    {
        \$this
            ->setDefinition(
                [
                    new InputOption(
                        \x27days-old\x27,
                        \x27d\x27,
                        InputOption::VALUE_OPTIONAL,
                        \x27Purge records older than this number of days. Defaults to 365.\x27,
                        365
                    ),
                    new InputOption(\x27dry-run\x27, \x27r\x27, InputOption::VALUE_NONE, \x27Performs a dry run. Shows no. of affected rows. Won\\\x27t actually delete anything.\x27),
                    new InputOption(\x27gdpr\x27, \x27g\x27, InputOption::VALUE_NONE, \x27Deletes records of inactive users to fulfill GDPR requirements.\x27),
                ]
            )
            ->setHelp(
                <<<\x27EOT\x27
<info>%command.name%</info> purges records of anonymous contacts (<comment>unless the <info>--gdpr</info> flag is set</comment>) that are older than 365 days.
Adjust the threshold by using <info>--days-old</info>.

<comment><info>%command.name% --gdpr</info> purges records of anonymous <options=bold>and identified</> contacts.
The command purges only identified contacts that were <options=bold>inactive for more than 3 years</> (1095 days).</comment>

If you set <info>--gdpr</info> then <info>%command.name%</info> will ignore <info>--days-old</info>.
The threshold is hard coded to <info>1095</info> days. This is security measure to prevent accidental loss of contact data.

<comment>Examples:</comment>

<info>php %command.full_name%</info>
Deletes records of anonymous contacts older than 365 days.

<info>php %command.full_name% --days-old=90</info>
Deletes records of anonymous contacts older than 90 days.

<info>php %command.full_name% --gdpr</info>
Deletes records of anonymous <options=bold>and inactive identified</> contacts older than 1095 days.

<comment>Add <info>--dry-run</info> to do a dry run without deleting any records.</comment>

<info>php %command.full_name% --dry-run</info>
Shows you how many records of anonymous contacts <info>%command.name%</info> will purge.

The <info>%command.name%</info> command dispatches the <info>CoreEvents::MAINTENANCE_CLEANUP_DATA</info> event in order to purge old data (data must be supported by event listeners, as not all data is applicable to be purged).
EOT
            );
        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        if (!\$this->checkRunStatus(\$input, \$output)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }
        \$daysOld       = \$input->getOption(\x27days-old\x27);
        \$dryRun        = (bool) \$input->getOption(\x27dry-run\x27);
        \$noInteraction = \$input->getOption(\x27no-interaction\x27);
        \$gdpr          = \$input->getOption(\x27gdpr\x27);

        if (empty(\$daysOld) && empty(\$gdpr)) {
            // Safety catch; bail
            return \\Symfony\\Component\\Console\\Command\\Command::FAILURE;
        }

        if (!empty(\$gdpr)) {
            // Override threshold to delete records of inactive users, default 3 years
            \$daysOld = \$this->coreParametersHelper->get(\x27mautic.gdpr_user_purge_threshold\x27, 1095);
        }

        if (empty(\$dryRun) && empty(\$noInteraction)) {
            /** @var \\Symfony\\Component\\Console\\Helper\\SymfonyQuestionHelper \$helper */
            \$helper   = \$this->getHelperSet()->get(\x27question\x27);
            \$question = new ConfirmationQuestion(
                \x27<info>\x27.\$this->translator->trans(\x27mautic.maintenance.confirm_data_purge\x27, [\x27%days%\x27 => \$daysOld]).\x27</info> \x27, false
            );

            if (!\$helper->ask(\$input, \$output, \$question)) {
                \$this->completeRun();

                return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
            }
        }

        \$event = new MaintenanceEvent(\$daysOld, !empty(\$dryRun), !empty(\$gdpr));
        \$this->dispatcher->dispatch(\$event, CoreEvents::MAINTENANCE_CLEANUP_DATA);
        \$stats = \$event->getStats();

        \$rows = [];
        foreach (\$stats as \$key => \$count) {
            \$rows[] = [\$key, \$count];
        }

        \$table = new Table(\$output);
        \$table
            ->setHeaders([\$this->translator->trans(\x27mautic.maintenance.header.key\x27), \$this->translator->trans(\x27mautic.maintenance.header.records_affected\x27)])
            ->setRows(\$rows);
        \$table->render();

        if (\x27dev\x27 == MAUTIC_ENV) {
            \$output->writeln(\x27<comment>Debug</comment>\x27);
            \$debug = \$event->getDebug();

            foreach (\$debug as \$key => \$query) {
                \$output->writeln(\"<info>\$key</info>\");
                \$output->writeln(\$query);
            }
        }
        // store to audit log
        \$this->storeToAuditLog(\$stats, \$dryRun, \$input->getOptions());

        \$this->completeRun();

        return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
    }

    /**
     * @param array<int|string>                                   \$stats
     * @param array<string|bool|int|float|array<int|string>|null> \$options
     */
    protected function storeToAuditLog(array \$stats, bool \$dryRun, array \$options): void
    {
        \$notEmptyStats = array_filter(\$stats);
        if (!\$dryRun && count(\$notEmptyStats)) {
            \$log = [
                \x27userName\x27  => \x27system\x27,
                \x27userId\x27    => 0,
                \x27bundle\x27    => \x27core\x27,
                \x27object\x27    => \x27maintenance\x27,
                \x27objectId\x27  => 0,
                \x27action\x27    => \x27cleanup\x27,
                \x27details\x27   => [
                    \x27options\x27 => array_filter(\$options),
                    \x27stats\x27   => \$notEmptyStats,
                ],
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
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
        return "@bundles/CoreBundle/Command/CleanupMaintenanceCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/CleanupMaintenanceCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/CleanupMaintenanceCommand.php");
    }
}
