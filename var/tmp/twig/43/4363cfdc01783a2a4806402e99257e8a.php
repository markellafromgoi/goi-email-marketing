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

/* @bundles/InstallBundle/Command/InstallCommand.php */
class __TwigTemplate_5cf9cf4330c80c009ae8e7818ab5694a extends Template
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

namespace Mautic\\InstallBundle\\Command;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\InstallBundle\\Configurator\\Step\\CheckStep;
use Mautic\\InstallBundle\\Configurator\\Step\\DoctrineStep;
use Mautic\\InstallBundle\\Install\\InstallService;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Helper\\QuestionHelper;
use Symfony\\Component\\Console\\Input\\InputArgument;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Question\\ConfirmationQuestion;

/**
 * CLI Command to install Mautic.
 */
#[AsCommand(
    name: InstallCommand::COMMAND,
    description: \x27Installs Mautic\x27
)]
class InstallCommand extends Command
{
    public const COMMAND = \x27mautic:install\x27;

    public function __construct(
        private InstallService \$installer,
        private ManagerRegistry \$doctrineRegistry,
    ) {
        parent::__construct();
    }

    /**
     * Note: in every option (addOption()), please leave the default value empty to prevent problems with values from local.php being overwritten.
     */
    protected function configure()
    {
        \$this
            ->setName(self::COMMAND)
            ->setHelp(\x27This command allows you to trigger the install process. It will try to get configuration values both from the local config file and command line options/arguments, where the latter takes precedence.\x27)
            ->addArgument(
                \x27site_url\x27,
                InputArgument::REQUIRED,
                \x27Site URL.\x27,
                null
            )
            ->addArgument(
                \x27step\x27,
                InputArgument::OPTIONAL,
                \x27Install process start index. 0 for requirements check, 1 for database, 2 for admin, 3 for configuration, 4 for final step. Each successful step will trigger the next until completion.\x27,
                \x270\x27
            )
            ->addOption(
                \x27--force\x27,
                \x27-f\x27,
                InputOption::VALUE_NONE,
                \x27Do not ask confirmation if recommendations triggered.\x27,
                null
            )
            ->addOption(
                \x27--db_driver\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database driver.\x27,
                null
            )
            ->addOption(
                \x27--db_host\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database host.\x27,
                null
            )
            ->addOption(
                \x27--db_port\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database port.\x27,
                null
            )
            ->addOption(
                \x27--db_name\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database name.\x27,
                null
            )
            ->addOption(
                \x27--db_user\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database user.\x27,
                null
            )
            ->addOption(
                \x27--db_password\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database password.\x27,
                null
            )
            ->addOption(
                \x27--db_table_prefix\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database tables prefix.\x27,
                null
            )
            ->addOption(
                \x27--db_backup_tables\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Backup database tables if they exist; otherwise drop them. (true|false)\x27,
                null
            )
            ->addOption(
                \x27--db_backup_prefix\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Database backup tables prefix.\x27,
                null
            )
            ->addOption(
                \x27--admin_firstname\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Admin first name.\x27,
                null
            )
            ->addOption(
                \x27--admin_lastname\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Admin last name.\x27,
                null
            )
            ->addOption(
                \x27--admin_username\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Admin username.\x27,
                null
            )
            ->addOption(
                \x27--admin_email\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Admin email.\x27,
                null
            )
            ->addOption(
                \x27--admin_password\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Admin user.\x27,
                null
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        // Check Mautic is not already installed
        if (\$this->installer->checkIfInstalled()) {
            \$output->writeln(\x27Mautic already installed\x27);

            return Command::SUCCESS;
        }

        \$output->writeln([
            \x27Mautic Install\x27,
            \x27==============\x27,
            \x27\x27,
        ]);

        if (!defined(\x27IS_PHPUNIT\x27)) {
            // Prevents querying of database tables that do not exist during the installation process
            define(\x27MAUTIC_INSTALLER\x27, 1);
        }

        // Build objects to pass to the install service from local.php or command line options
        \$output->writeln(\x27Parsing options and arguments...\x27);
        \$options = \$input->getOptions();

        // Convert boolean options to actual booleans.
        \$options[\x27db_backup_tables\x27] = (bool) filter_var(\$options[\x27db_backup_tables\x27], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        /**
         * We need to have some default database parameters, as it could be the case that the
         * user didn\x27t set them both in local.php and the command line options.
         */
        \$dbParams = [
            \x27driver\x27        => \x27pdo_mysql\x27,
            \x27host\x27          => null,
            \x27port\x27          => null,
            \x27name\x27          => null,
            \x27user\x27          => null,
            \x27password\x27      => null,
            \x27table_prefix\x27  => null,
            \x27backup_tables\x27 => true,
            \x27backup_prefix\x27 => \x27bak_\x27,
        ];
        \$adminParam = [
            \x27firstname\x27 => \x27Admin\x27,
            \x27lastname\x27  => \x27Mautic\x27,
            \x27username\x27  => \x27admin\x27,
        ];
        \$allParams = \$this->installer->localConfigParameters();

        // Initialize DB and admin params from local.php
        foreach ((array) \$allParams as \$opt => \$value) {
            if (str_starts_with(\$opt, \x27db_\x27)) {
                \$dbParams[substr(\$opt, 3)] = \$value;
            } elseif (str_starts_with(\$opt, \x27admin_\x27)) {
                \$adminParam[substr(\$opt, 6)] = \$value;
            }
        }

        // Initialize DB and admin params from cli options
        foreach (\$options as \$opt => \$value) {
            if (isset(\$value)) {
                if (str_starts_with(\$opt, \x27db_\x27)) {
                    \$dbParams[substr(\$opt, 3)] = \$value;
                    \$allParams[\$opt]           = \$value;
                } elseif (str_starts_with(\$opt, \x27admin_\x27)) {
                    \$adminParam[substr(\$opt, 6)] = \$value;
                }
            }
        }

        if (!empty(\$allParams[\x27site_url\x27])) {
            \$siteUrl = \$allParams[\x27site_url\x27];
        } else {
            \$siteUrl               = \$input->getArgument(\x27site_url\x27);
            \$allParams[\x27site_url\x27] = \$siteUrl;
        }

        \$step = (float) \$input->getArgument(\x27step\x27);

        switch (\$step) {
            default:
            case InstallService::CHECK_STEP:
                \$output->writeln(\$step.\x27 - Checking installation requirements...\x27);
                \$messages = \$this->stepAction(\$this->installer, [\x27site_url\x27 => \$siteUrl], \$step);
                if (!empty(\$messages)) {
                    if (isset(\$messages[\x27requirements\x27]) && !empty(\$messages[\x27requirements\x27])) {
                        // Stop install if requirements not met
                        \$output->writeln(\x27Missing requirements:\x27);
                        \$this->handleInstallerErrors(\$output, \$messages[\x27requirements\x27]);
                        \$output->writeln(\x27Install canceled\x27);

                        return (int) -\$step;
                    } elseif (isset(\$messages[\x27optional\x27]) && !empty(\$messages[\x27optional\x27])) {
                        \$output->writeln(\x27Missing optional settings:\x27);
                        \$this->handleInstallerErrors(\$output, \$messages[\x27optional\x27]);

                        if (empty(\$options[\x27force\x27])) {
                            // Ask user to confirm install when optional settings missing

                            /** @var QuestionHelper \$helper */
                            \$helper   = \$this->getHelper(\x27question\x27);
                            \$question = new ConfirmationQuestion(\x27Continue with install anyway? [yes/no]\x27, false);

                            if (!\$helper->ask(\$input, \$output, \$question)) {
                                return (int) -\$step;
                            }
                        }
                    }
                }
                \$output->writeln(\x27Ready to Install!\x27);
                // Keep on with next step
                \$step = InstallService::DOCTRINE_STEP;

                // no break
            case InstallService::DOCTRINE_STEP:
                \$output->writeln(\$step.\x27 - Creating database...\x27);

                /**
                 * This is needed for installations with database prefixes to work correctly.
                 */
                \$connectionWrapper = \$this->doctrineRegistry->getConnection();
                \$connectionWrapper->initConnection(\$dbParams);

                \$messages = \$this->stepAction(\$this->installer, \$dbParams, \$step);
                if (!empty(\$messages)) {
                    \$output->writeln(\x27Errors in database configuration/installation:\x27);
                    \$this->handleInstallerErrors(\$output, \$messages);

                    \$output->writeln(\x27Install canceled\x27);

                    return (int) -\$step;
                }

                \$step = InstallService::DOCTRINE_STEP + .1;
                \$output->writeln(\$step.\x27 - Creating schema...\x27);
                \$messages = \$this->stepAction(\$this->installer, \$dbParams, \$step);
                if (!empty(\$messages)) {
                    \$output->writeln(\x27Errors in schema configuration/installation:\x27);
                    \$this->handleInstallerErrors(\$output, \$messages);

                    \$output->writeln(\x27Install canceled\x27);

                    return -InstallService::DOCTRINE_STEP;
                }

                \$step = InstallService::DOCTRINE_STEP + .2;
                \$output->writeln(\$step.\x27 - Loading fixtures...\x27);
                \$messages = \$this->stepAction(\$this->installer, \$dbParams, \$step);
                if (!empty(\$messages)) {
                    \$output->writeln(\x27Errors in fixtures configuration/installation:\x27);
                    \$this->handleInstallerErrors(\$output, \$messages);

                    \$output->writeln(\x27Install canceled\x27);

                    return -InstallService::DOCTRINE_STEP;
                }

                // Keep on with next step
                \$step = InstallService::USER_STEP;

                // no break
            case InstallService::USER_STEP:
                \$output->writeln(\$step.\x27 - Creating admin user...\x27);
                \$messages = \$this->stepAction(\$this->installer, \$adminParam, \$step);
                if (!empty(\$messages)) {
                    \$output->writeln(\x27Errors in admin user configuration/installation:\x27);
                    \$this->handleInstallerErrors(\$output, \$messages);

                    \$output->writeln(\x27Install canceled\x27);

                    return (int) -\$step;
                }
                // Keep on with next step
                \$step = InstallService::FINAL_STEP;

                // no break
            case InstallService::FINAL_STEP:
                \$output->writeln(\$step.\x27 - Final steps...\x27);
                \$messages = \$this->stepAction(\$this->installer, \$allParams, \$step);
                if (!empty(\$messages)) {
                    \$output->writeln(\x27Errors in final step:\x27);
                    \$this->handleInstallerErrors(\$output, \$messages);

                    \$output->writeln(\x27Install canceled\x27);

                    return (int) -\$step;
                }
        }

        \$output->writeln([
            \x27\x27,
            \x27================\x27,
            \x27Install complete\x27,
            \x27================\x27,
        ]);

        return Command::SUCCESS;
    }

    /**
     * Controller action for install steps.
     *
     * @param InstallService \$installer The install process
     * @param array          \$params    The install parameters
     * @param float          \$index     The step number to process
     *
     * @throws \\Exception
     */
    protected function stepAction(InstallService \$installer, array \$params, float \$index = 0): array
    {
        if (\$index - floor(\$index) > 0) {
            \$subIndex = (int) (round(\$index - floor(\$index), 1) * 10);
            \$index    = floor(\$index);
        }
        \$index = (int) \$index;

        \$messages = [];

        switch (\$index) {
            case InstallService::CHECK_STEP:
                // Check installation requirements
                \$step = \$installer->getStep(\$index);
                if (\$step instanceof CheckStep) {
                    // Set all step fields based on parameters
                    \$step->site_url = \$params[\x27site_url\x27];
                }

                \$messages[\x27requirements\x27] = \$installer->checkRequirements(\$step);
                \$messages[\x27optional\x27]     = \$installer->checkOptionalSettings(\$step);
                break;

            case InstallService::DOCTRINE_STEP:
                \$step = \$installer->getStep(\$index);
                if (\$step instanceof DoctrineStep) {
                    // Set all step fields based on parameters
                    foreach (\$step as \$key => \$value) {
                        if (isset(\$params[\$key])) {
                            \$step->\$key = \$params[\$key];
                        }
                    }
                }

                if (!isset(\$subIndex)) {
                    // Install database
                    \$messages = \$installer->createDatabaseStep(\$step, \$params);

                    break;
                }

                switch (\$subIndex) {
                    case 1:
                        // Install schema
                        \$messages = \$installer->createSchemaStep(\$params);
                        break;

                    case 2:
                        // Install fixtures
                        \$messages = \$installer->createFixturesStep();
                        break;
                }
                break;

            case InstallService::USER_STEP:
                // Create admin user
                \$messages = \$installer->createAdminUserStep(\$params);
                break;

            case InstallService::FINAL_STEP:
                // Save final configuration
                \$siteUrl  = \$params[\x27site_url\x27];
                \$messages = \$installer->createFinalConfigStep(\$siteUrl);
                if (empty(\$messages)) {
                    \$installer->finalMigrationStep();
                }
                break;
        }

        return \$messages;
    }

    /**
     * Handle install command errors.
     *
     * @param array<string,string> \$messages
     */
    private function handleInstallerErrors(OutputInterface \$output, array \$messages): void
    {
        foreach (\$messages as \$type => \$message) {
            \$output->writeln(\"  - [\$type] \$message\");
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
        return "@bundles/InstallBundle/Command/InstallCommand.php";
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
        return new Source("", "@bundles/InstallBundle/Command/InstallCommand.php", "/var/www/html/mautic/app/bundles/InstallBundle/Command/InstallCommand.php");
    }
}
