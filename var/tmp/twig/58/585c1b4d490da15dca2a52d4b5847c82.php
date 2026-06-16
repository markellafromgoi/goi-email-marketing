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

/* @bundles/MarketplaceBundle/Command/RemoveCommand.php */
class __TwigTemplate_fd9c2a199020bb5b09d56732159290e9 extends Template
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
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputArgument;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;

#[AsCommand(
    name: RemoveCommand::NAME,
    description: \x27Removes a plugin that is currently installed\x27
)]
class RemoveCommand extends Command
{
    public const NAME = \x27mautic:marketplace:remove\x27;

    public function __construct(
        private ComposerHelper \$composer,
        private LoggerInterface \$logger,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this->addArgument(\x27package\x27, InputArgument::REQUIRED, \x27The Packagist package of the plugin to remove (e.g. mautic/example-plugin)\x27);

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$output->writeln(\x27Removing \x27.\$input->getArgument(\x27package\x27).\x27, this might take a while...\x27);
        \$packageVendorAndName = \$input->getArgument(\x27package\x27);

        // Just checking the package type so that the user doesn\x27t accidentially removes a core package
        if (!in_array(\$packageVendorAndName, \$this->composer->getMauticPluginPackages())) {
            \$output->writeln(\x27This package cannot be removed, it must be of type mautic-plugin\x27);

            return Command::FAILURE;
        }

        \$removeResult = \$this->composer->remove(\$packageVendorAndName);

        if (0 !== \$removeResult->exitCode) {
            \$message = \x27Error while removing plugin through Composer: \x27.\$removeResult->output;
            \$this->logger->error(\$message);
            \$output->writeLn(\$message);

            return Command::FAILURE;
        }

        \$output->writeln(\$input->getArgument(\x27package\x27).\x27 has successfully been removed.\x27);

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
        return "@bundles/MarketplaceBundle/Command/RemoveCommand.php";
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
        return new Source("", "@bundles/MarketplaceBundle/Command/RemoveCommand.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Command/RemoveCommand.php");
    }
}
