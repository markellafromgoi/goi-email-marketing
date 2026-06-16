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

/* @bundles/MarketplaceBundle/Command/InstallCommand.php */
class __TwigTemplate_1c1db59a193f6d18e2c472e78e354e91 extends Template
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

namespace Mautic\\MarketplaceBundle\\Command;

use Mautic\\CoreBundle\\Helper\\ComposerHelper;
use Mautic\\MarketplaceBundle\\Exception\\ApiException;
use Mautic\\MarketplaceBundle\\Model\\PackageModel;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputArgument;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;

#[AsCommand(
    name: InstallCommand::NAME,
    description: \x27Installs a plugin that is available at Packagist.org\x27
)]
class InstallCommand extends Command
{
    public const NAME = \x27mautic:marketplace:install\x27;

    public function __construct(
        private ComposerHelper \$composer,
        private PackageModel \$packageModel,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this->addArgument(\x27package\x27, InputArgument::REQUIRED, \x27The Packagist package to install (e.g. mautic/example-plugin)\x27);
        \$this->addOption(\x27dry-run\x27, null, null, \x27Simulate the installation of the package. Doesn\\\x27t actually install it.\x27);

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$packageName = \$input->getArgument(\x27package\x27);
        \$dryRun      = true === \$input->getOption(\x27dry-run\x27) ? true : false;

        try {
            \$package = \$this->packageModel->getPackageDetail(\$packageName);
        } catch (ApiException \$e) {
            if (404 === \$e->getCode()) {
                throw new \\InvalidArgumentException(\x27Given package \x27.\$packageName.\x27 does not exist in Packagist. Please check the name for typos.\x27);
            }
            throw new \\Exception(\x27Error while trying to get package details: \x27.\$e->getMessage());
        }

        if (empty(\$package->packageBase->type) || \x27mautic-plugin\x27 !== \$package->packageBase->type) {
            throw new \\Exception(\x27Package type is not mautic-plugin. Cannot install this plugin.\x27);
        }

        if (\$dryRun) {
            \$output->writeLn(\x27Note: dry-running this installation!\x27);
        }

        \$output->writeln(\x27Installing \x27.\$input->getArgument(\x27package\x27).\x27, this might take a while...\x27);
        \$result = \$this->composer->install(\$input->getArgument(\x27package\x27), \$dryRun);

        if (0 !== \$result->exitCode) {
            \$output->writeln(\x27<error>Error while installing this plugin.</error>\x27);

            if (\$result->output) {
                \$output->writeln(\$result->output);
            } else {
                // If the output is empty then tell the user where to find more details.
                \$output->writeln(\x27Check the logs for more details or run again with the -vvv parameter.\x27);
            }

            return \$result->exitCode;
        }

        \$output->writeln(\x27All done! \x27.\$input->getArgument(\x27package\x27).\x27 has successfully been installed.\x27);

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
        return "@bundles/MarketplaceBundle/Command/InstallCommand.php";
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
        return new Source("", "@bundles/MarketplaceBundle/Command/InstallCommand.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Command/InstallCommand.php");
    }
}
