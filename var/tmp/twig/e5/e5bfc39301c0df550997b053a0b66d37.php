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

/* @bundles/CoreBundle/Command/EntityExportCommand.php */
class __TwigTemplate_1ba67d34a5f60a71e1cf5c0b753a5a90 extends Template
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

namespace Mautic\\CoreBundle\\Command;

use Mautic\\AssetBundle\\Event\\AssetExportListEvent;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ExportHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

final class EntityExportCommand extends ModeratedCommand
{
    public const COMMAND_NAME = \x27mautic:entity:export\x27;

    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private ExportHelper \$exportHelper,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure(): void
    {
        \$this
            ->setName(self::COMMAND_NAME)
            ->setDescription(\x27Export entity data.\x27)
            ->addOption(\x27entity\x27, null, InputOption::VALUE_REQUIRED, \x27The name of the entity to export (e.g., campaign, email)\x27)
            ->addOption(\x27id\x27, null, InputOption::VALUE_REQUIRED, \x27Comma-separated list of entity IDs to export (e.g., --id=1,2,3)\x27)
            ->addOption(\x27json-only\x27, null, InputOption::VALUE_NONE, \x27Output only JSON data.\x27)
            ->addOption(\x27zip-file\x27, null, InputOption::VALUE_NONE, \x27Save JSON data to a zip file.\x27)
            ->addOption(\x27path\x27, null, InputOption::VALUE_REQUIRED, \x27Custom directory to save exported files.\x27); // NEW OPTION
        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$entityName = \$input->getOption(\x27entity\x27);
        \$idOption   = \$input->getOption(\x27id\x27);

        \$entityIds = array_filter(array_map(\x27intval\x27, explode(\x27,\x27, (string) \$idOption)));

        if (empty(\$entityName) || empty(\$entityIds)) {
            \$output->writeln(\x27<error>You must specify the entity and at least one valid entity ID.</error>\x27);

            return self::FAILURE;
        }

        \$allData = [];

        foreach (\$entityIds as \$entityId) {
            \$event = \$this->dispatchEntityExportEvent(\$entityName, \$entityId);
            \$data  = \$event->getEntities();

            if (!empty(\$data)) {
                \$allData[] = \$data;
            }
        }

        if (empty(\$allData)) {
            \$output->writeln(\x27<error>No data found for export.</error>\x27);

            return self::FAILURE;
        }

        \$assetListEvent = new AssetExportListEvent(\$allData);
        \$assetListEvent = \$this->dispatcher->dispatch(\$assetListEvent);
        \$assetList      = \$assetListEvent->getList();

        return \$this->outputData(\$allData, \$assetList, \$input, \$output);
    }

    private function dispatchEntityExportEvent(string \$entityName, int \$entityId): EntityExportEvent
    {
        \$event = new EntityExportEvent(\$entityName, \$entityId);

        return \$this->dispatcher->dispatch(\$event);
    }

    /**
     * @param array<array<string, mixed>> \$data
     * @param array<string|int, string>   \$assetList
     */
    private function outputData(array \$data, array \$assetList, InputInterface \$input, OutputInterface \$output): int
    {
        \$jsonOutput = json_encode(\$data, JSON_PRETTY_PRINT);
        \$customPath = \$input->getOption(\x27path\x27);

        if (\$input->getOption(\x27json-only\x27)) {
            \$output->writeln(\$jsonOutput);
        } elseif (\$input->getOption(\x27zip-file\x27)) {
            \$resolvedPath = \x27\x27;
            if (\$customPath) {
                \$resolvedPath = \$this->resolveAndValidatePath(\$customPath, \$output);
                if (null === \$resolvedPath) {
                    return self::FAILURE;
                }
            }
            \$zipPath = \$this->exportHelper->writeToZipFile(\$jsonOutput, \$assetList, \$resolvedPath);
            \$output->writeln(\x27<info>ZIP file created at:</info> \x27.\$zipPath);
        } else {
            \$output->writeln(\x27<error>You must specify one of --json-only or --zip-file options.</error>\x27);

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * Validate and resolve the provided path.
     */
    private function resolveAndValidatePath(string \$path, OutputInterface \$output): ?string
    {
        \$resolvedPath = realpath(\$path) ?: \$path; // Accept both absolute and relative
        if (!is_dir(\$resolvedPath)) {
            \$output->writeln(\x27<error>The specified path is not a valid directory: \x27.\$resolvedPath.\x27</error>\x27);

            return null;
        }
        if (!is_writable(\$resolvedPath)) {
            \$output->writeln(\x27<error>The specified directory is not writable: \x27.\$resolvedPath.\x27</error>\x27);

            return null;
        }

        return \$resolvedPath;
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
        return "@bundles/CoreBundle/Command/EntityExportCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/EntityExportCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/EntityExportCommand.php");
    }
}
