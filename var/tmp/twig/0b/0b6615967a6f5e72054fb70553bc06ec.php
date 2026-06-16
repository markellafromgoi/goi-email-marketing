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

/* @bundles/IntegrationsBundle/Command/CleanupCommand.php */
class __TwigTemplate_5ea67c8cc47c25861f82b079f826f43e extends Template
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

use Mautic\\IntegrationsBundle\\Entity\\FieldChangeRepository;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Style\\SymfonyStyle;

#[AsCommand(
    name: CleanupCommand::NAME,
    description: \x27Delete records from field changes which are invalid\x27
)]
class CleanupCommand extends Command
{
    public const NAME = \x27mautic:integrations:cleanup\x27;

    public function __construct(private FieldChangeRepository \$fieldChangeRepository)
    {
        parent::__construct();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$io = new SymfonyStyle(\$input, \$output);

        \$numberOfRecordsDeleted = \$this->fieldChangeRepository->deleteOrphanLeadChanges();
        \$io->success(\"\$numberOfRecordsDeleted records deleted.\");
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
        return "@bundles/IntegrationsBundle/Command/CleanupCommand.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Command/CleanupCommand.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Command/CleanupCommand.php");
    }
}
