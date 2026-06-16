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

/* @bundles/MarketplaceBundle/Command/ListCommand.php */
class __TwigTemplate_90c86502ce5c84f5e69fcf256920d57d extends Template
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

use Mautic\\MarketplaceBundle\\DTO\\PackageBase;
use Mautic\\MarketplaceBundle\\Service\\PluginCollector;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Helper\\Table;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Style\\SymfonyStyle;
use Symfony\\Component\\Stopwatch\\Stopwatch;

#[AsCommand(
    name: ListCommand::NAME,
    description: \x27Lists plugins that are available at Packagist.org\x27
)]
class ListCommand extends Command
{
    public const NAME = \x27mautic:marketplace:list\x27;

    public function __construct(
        private PluginCollector \$pluginCollector,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this->addOption(\x27page\x27, \x27p\x27, InputOption::VALUE_OPTIONAL, \x27Page number\x27, 1);
        \$this->addOption(\x27limit\x27, \x27l\x27, InputOption::VALUE_OPTIONAL, \x27Packages per page\x27, 15);
        \$this->addOption(\x27filter\x27, \x27f\x27, InputOption::VALUE_OPTIONAL, \x27Filter the packages\x27, \x27\x27);
        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$io        = new SymfonyStyle(\$input, \$output);
        \$stopwatch = new Stopwatch();
        \$stopwatch->start(\x27command\x27);

        \$table = new Table(\$output);
        \$table->setHeaders([\x27name\x27, \x27downloads\x27, \x27favers\x27]);

        \$plugins = \$this->pluginCollector->collectPackages(\$input->getOption(\x27page\x27), \$input->getOption(\x27limit\x27), \$input->getOption(\x27filter\x27));

        /** @var PackageBase \$plugin */
        foreach (\$plugins as \$plugin) {
            \$color       = \x27white\x27;
            \$delimiter   = \"\\n    \";
            \$description = \$plugin->description ? \$delimiter.wordwrap(\$plugin->description, 50, \$delimiter) : \x27\x27;
            \$table->addRow([
                \"<fg={\$color}>{\$plugin->name}{\$description}</>\",
                \"<fg={\$color}>{\$plugin->downloads}</>\",
                \"<fg={\$color}>{\$plugin->favers}</>\",
            ]);
        }

        \$table->render();

        \$event = \$stopwatch->stop(\x27command\x27);

        \$io->writeln(\"<fg=green>Total packages: {\$this->pluginCollector->getTotal()}</>\");
        \$io->writeln(\"<fg=green>Execution time: {\$event->getDuration()} ms</>\");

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
        return "@bundles/MarketplaceBundle/Command/ListCommand.php";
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
        return new Source("", "@bundles/MarketplaceBundle/Command/ListCommand.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Command/ListCommand.php");
    }
}
