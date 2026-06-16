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

/* @bundles/CoreBundle/Command/FindUpdatesCommand.php */
class __TwigTemplate_b63913872f6e4c7b2348f17d05a2317e extends Template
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

use Mautic\\CoreBundle\\Helper\\UpdateHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to fetch application updates.
 */
#[AsCommand(
    name: \x27mautic:update:find\x27,
    description: \x27Fetches updates for Mautic\x27
)]
class FindUpdatesCommand extends Command
{
    public function __construct(
        private TranslatorInterface \$translator,
        private UpdateHelper \$updateHelper,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->setHelp(<<<\x27EOT\x27
The <info>%command.name%</info> command checks for updates for the Mautic application.

<info>php %command.full_name%</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$updateData = \$this->updateHelper->fetchData(true);

        if (\$updateData[\x27error\x27]) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\$updateData[\x27message\x27]).\x27</error>\x27);
        } elseif (\x27mautic.core.updater.running.latest.version\x27 == \$updateData[\x27message\x27]) {
            \$output->writeln(\x27<info>\x27.\$this->translator->trans(\$updateData[\x27message\x27]).\x27</info>\x27);
        } else {
            \$output->writeln(\$this->translator->trans(\$updateData[\x27message\x27], [\x27%version%\x27 => \$updateData[\x27version\x27], \x27%announcement%\x27 => \$updateData[\x27announcement\x27]]));
            \$output->writeln(\$this->translator->trans(\x27mautic.core.updater.cli.update\x27));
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
        return "@bundles/CoreBundle/Command/FindUpdatesCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/FindUpdatesCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/FindUpdatesCommand.php");
    }
}
