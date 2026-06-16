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

/* @bundles/CoreBundle/Command/InstallDataCommand.php */
class __TwigTemplate_c5e27e7b415f83bafc9661d839a1ddb3 extends Template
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

use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\ArrayInput;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Question\\ConfirmationQuestion;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to install Mautic sample data.
 */
#[AsCommand(
    name: \x27mautic:install:data\x27,
    description: \x27Installs Mautic with sample data\x27
)]
class InstallDataCommand extends Command
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->setDefinition([
                new InputOption(
                    \x27force\x27, null, InputOption::VALUE_NONE, \x27Bypasses the verification check.\x27
                ),
            ])
            ->setHelp(<<<\x27EOT\x27
The <info>%command.name%</info> command re-installs Mautic with sample data.

<info>php %command.full_name%</info>

You can optionally specify to bypass the verification check with the --force option:

<info>php %command.full_name% --force</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$options = \$input->getOptions();
        \$force   = \$options[\x27force\x27];

        if (!\$force) {
            \$helper         = \$this->getHelper(\x27question\x27);
            \$questionString = \$this->translator->trans(\x27mautic.core.command.install_data_confirm\x27).\x27 (y = \x27.\$this->translator->trans(\x27mautic.core.form.yes\x27).\x27, n = \x27.\$this->translator->trans(\x27mautic.core.form.no\x27).\x27): \x27;
            \$question       = new ConfirmationQuestion(\$questionString, false);

            if (!\$helper->ask(\$input, \$output, \$question)) {
                return Command::SUCCESS;
            }
        }

        \$env = \$options[\x27env\x27];

        // TODO - This should respect the --quiet flag
        \$verbosity = \$output->getVerbosity();
        \$output->setVerbosity(OutputInterface::VERBOSITY_QUIET);

        // due to foreign restraint and truncate issues with doctrine, the whole schema must be dropped and recreated
        \$command = \$this->getApplication()->find(\x27doctrine:schema:drop\x27);
        \$input   = new ArrayInput([
            \x27command\x27 => \x27doctrine:schema:drop\x27,
            \x27--force\x27 => true,
            \x27--env\x27   => \$env,
            \x27--quiet\x27 => true,
        ]);
        \$returnCode = \$command->run(\$input, \$output);

        if (0 !== \$returnCode) {
            return (int) \$returnCode;
        }

        // recreate the database
        \$command = \$this->getApplication()->find(\x27doctrine:schema:create\x27);
        \$input   = new ArrayInput([
            \x27command\x27 => \x27doctrine:schema:create\x27,
            \x27--env\x27   => \$env,
            \x27--quiet\x27 => true,
        ]);
        \$returnCode = \$command->run(\$input, \$output);
        if (0 !== \$returnCode) {
            return (int) \$returnCode;
        }

        // now populate the tables with fixture
        \$command = \$this->getApplication()->find(\x27doctrine:fixtures:load\x27);
        \$args    = [
            \x27command\x27  => \x27doctrine:fixtures:load\x27,
            \x27--append\x27 => true,
            \x27--env\x27    => \$env,
            \x27--quiet\x27  => true,
            \x27--group\x27  => [\x27group_mautic_install_data\x27],
        ];

        \$input      = new ArrayInput(\$args);
        \$returnCode = \$command->run(\$input, \$output);

        if (0 !== \$returnCode) {
            return (int) \$returnCode;
        }

        \$output->setVerbosity(\$verbosity);
        \$output->writeln(
            \$this->translator->trans(\x27mautic.core.command.install_data_success\x27)
        );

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
        return "@bundles/CoreBundle/Command/InstallDataCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/InstallDataCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/InstallDataCommand.php");
    }
}
