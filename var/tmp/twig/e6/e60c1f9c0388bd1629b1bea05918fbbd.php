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

/* @bundles/IntegrationsBundle/Command/SyncCommand.php */
class __TwigTemplate_457625acb40cea9db8fd7ede23defda4 extends Template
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

namespace Mautic\\IntegrationsBundle\\Command;

use Mautic\\IntegrationsBundle\\Exception\\InvalidValueException;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\InputOptionsDAO;
use Mautic\\IntegrationsBundle\\Sync\\SyncService\\SyncServiceInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Style\\SymfonyStyle;

#[AsCommand(
    name: SyncCommand::NAME,
    description: \x27Fetch objects from integration.\x27
)]
class SyncCommand extends Command
{
    public const NAME = \x27mautic:integrations:sync\x27;

    public function __construct(
        private SyncServiceInterface \$syncService,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
            ->addArgument(
                \x27integration\x27,
                InputOption::VALUE_REQUIRED,
                \x27Fetch objects from integration.\x27,
                null
            )
            ->addOption(
                \x27--start-datetime\x27,
                \x27-t\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Set start date/time for updated values in UTC timezone.\x27
            )
            ->addOption(
                \x27--end-datetime\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Set start date/time for updated values in UTC timezone.\x27
            )
            ->addOption(
                \x27--mautic-object-id\x27,
                null,
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                \x27Provide specific Mautic object IDs you want to sync. If some object IDs are provided then the start/end dates have no effect. Example: --mautic-object-id=contact:12 --mautic-object-id=company:13\x27
            )
            ->addOption(
                \x27--integration-object-id\x27,
                null,
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                \x27Provide specific integration object IDs you want to sync. If some object IDs are provided then the start/end dates have no effect. It depends on each integration if this is supported. Example: --integration-object-id=Account:12 --integration-object-id=Lead:13\x27
            )
            ->addOption(
                \x27--first-time-sync\x27,
                \x27-f\x27,
                InputOption::VALUE_NONE,
                \x27Notate if this is a first time sync where Mautic will sync existing objects instead of just tracked changes\x27
            )
            ->addOption(
                \x27--disable-push\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Notate if the sync should execute only pushing items from Mautic to the integration\x27
            )
            ->addOption(
                \x27--disable-pull\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Notate if the sync should execute only pulling items from integration to the Mautic\x27
            )
            ->addOption(
                \x27--option\x27,
                null,
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                \x27Provide option pass to InputOptions Example: --option=\"type:1\" --option=\"channel_id:1\"\x27
            )
            ->addOption(
                \x27--disable-activity-push\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Notate if the sync should disable the activities sync if the integration supports it\x27
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$io = new SymfonyStyle(\$input, \$output);

        try {
            \$inputOptions = new InputOptionsDAO(array_merge(\$input->getArguments(), \$input->getOptions()));
        } catch (InvalidValueException \$e) {
            \$io->error(\$e->getMessage());

            return Command::FAILURE;
        }

        try {
            defined(\x27MAUTIC_INTEGRATION_SYNC_IN_PROGRESS\x27) or define(\x27MAUTIC_INTEGRATION_SYNC_IN_PROGRESS\x27, \$inputOptions->getIntegration());

            // Tell audit log to use integration name rather than \"System\"
            defined(\x27MAUTIC_AUDITLOG_USER\x27) or define(\x27MAUTIC_AUDITLOG_USER\x27, \$inputOptions->getIntegration());

            \$this->syncService->processIntegrationSync(\$inputOptions);
        } catch (\\Throwable \$e) {
            if (\x27dev\x27 === \$input->getOption(\x27env\x27) || (defined(\x27MAUTIC_ENV\x27) && MAUTIC_ENV === \x27dev\x27)) {
                throw \$e;
            }

            \$io->error(\$e->getMessage());

            return Command::FAILURE;
        }

        \$io->success(\x27Execution time: \x27.number_format(microtime(true) - \$_SERVER[\x27REQUEST_TIME_FLOAT\x27], 3));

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
        return "@bundles/IntegrationsBundle/Command/SyncCommand.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Command/SyncCommand.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Command/SyncCommand.php");
    }
}
