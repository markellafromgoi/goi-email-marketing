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

/* @bundles/CoreBundle/Command/ConvertConfigCommand.php */
class __TwigTemplate_6bc2d3395c4620dc5bd47efc6300d8d1 extends Template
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

use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;

/**
 * CLI Command to convert PHP theme config to JSON.
 */
#[AsCommand(
    name: \x27mautic:theme:json-config\x27,
    description: \x27Converts theme config to JSON from PHP\x27
)]
class ConvertConfigCommand extends Command
{
    public function __construct(
        private PathsHelper \$pathsHelper,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->setDefinition([
                new InputOption(
                    \x27theme\x27, null, InputOption::VALUE_REQUIRED,
                    \x27The name of the theme whose config you are converting.\x27
                ),
                new InputOption(
                    \x27save-php-config\x27, null, InputOption::VALUE_NONE,
                    \x27When used, the theme\\\x27s PHP config file will be saved.\x27
                ),
            ])
            ->setHelp(<<<\x27EOT\x27
The <info>%command.name%</info> command converts a PHP theme config file to JSON.

<info>php %command.full_name%</info>

You must specify the name of the theme via the --theme parameter:

<info>php %command.full_name% --theme=<theme></info>

You may opt to save the PHP config file by using the --save-php-config option.

<info>php %command.full_name% --save-php-config</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$options       = \$input->getOptions();
        \$theme         = \$options[\x27theme\x27];
        \$savePhpConfig = \$options[\x27save-php-config\x27];

        \$themePath = realpath(\$this->pathsHelper->getSystemPath(\x27themes\x27, true).\x27/\x27.\$theme);

        if (empty(\$themePath)) {
            \$output->writeln(\"\\n\\n<error>The specified theme (\$theme) does not exist.</error>\");

            return Command::FAILURE;
        }

        \$jsonConfigPath = \$themePath.\x27/config.json\x27;

        if (file_exists(\$jsonConfigPath)) {
            \$output->writeln(\"\\n\\n<error>The specified theme (\$theme) already has a JSON config file.\");

            return Command::FAILURE;
        }

        \$configPath = \$themePath.\x27/config.php\x27;

        if (!file_exists(\$configPath)) {
            \$output->writeln(\"\\n\\n<error>The php config file for the specified theme (\$theme) could not be found.</error>\");

            return Command::FAILURE;
        }

        \$config = include \$configPath;

        if (!is_array(\$config) || !array_key_exists(\x27name\x27, \$config)) {
            \$output->writeln(\"\\n\\n<error>The php config file for the specified theme (\$theme) is not a valid config file.</error>\");

            return Command::FAILURE;
        }

        \$jsonConfig = json_encode(\$config, JSON_PRETTY_PRINT);

        if (!file_put_contents(\$jsonConfigPath, \$jsonConfig)) {
            \$output->writeln(\"\\n\\n<error>Error writing json config file for the specified theme (\$theme).</error>\");

            return Command::FAILURE;
        }
        \$output->writeln(\"\\n\\n<info>Successfully wrote json config file for the specified theme (\$theme).</info>\");

        if (!\$savePhpConfig) {
            if (!unlink(\$configPath)) {
                \$output->writeln(\"\\n\\n<error>Error deleting php config file for the specified theme (\$theme).</error>\");
            } else {
                \$output->writeln(\"\\n\\n<info>PHP config file for theme (\$theme) has been deleted.</info>\");
            }
        } else {
            \$output->writeln(\"\\n\\n<info>PHP config file for theme (\$theme) was preserved.</info>\");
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
        return "@bundles/CoreBundle/Command/ConvertConfigCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/ConvertConfigCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/ConvertConfigCommand.php");
    }
}
