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

/* @bundles/CoreBundle/Command/EntityImportCommand.php */
class __TwigTemplate_0b78b1405f7b5c3aa0d940e49bb92100 extends Template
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

use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ImportHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

final class EntityImportCommand extends ModeratedCommand
{
    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
        private ImportHelper \$importHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure(): void
    {
        \$this
            ->setName(\x27mautic:entity:import\x27)
            ->setDescription(\x27Import entity data from a ZIP file.\x27)
            ->addOption(\x27entity\x27, null, InputOption::VALUE_REQUIRED, \x27The name of the entity to import (e.g., campaign, email)\x27)
            ->addOption(
                \x27file\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27The file path of the ZIP file to import.\x27
            )
            ->addOption(
                \x27user\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27The user ID of the person importing the entity.\x27
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$entityName = \$input->getOption(\x27entity\x27);
        \$filePath   = \$input->getOption(\x27file\x27);
        \$userId     = (int) \$input->getOption(\x27user\x27);

        if (!\$filePath || !file_exists(\$filePath)) {
            \$output->writeln(\x27<error>You must specify a valid file path using --file.</error>\x27);

            return self::FAILURE;
        }

        try {
            \$fileData = \$this->importHelper->readZipFile(\$filePath);
        } catch (\\RuntimeException \$e) {
            \$output->writeln(\x27<error>\x27.\$e->getMessage().\x27</error>\x27);

            return self::FAILURE;
        }

        \$validationResult = \$this->validateData(\$fileData, \$entityName);
        if (!\$validationResult[\x27isValid\x27]) {
            \$output->writeln(\x27<error>Invalid data: \x27.\$validationResult[\x27message\x27].\x27</error>\x27);

            return self::FAILURE;
        }

        foreach (\$fileData as \$entity) {
            \$event = new EntityImportEvent(\$entityName, \$entity, \$userId);
            \$this->dispatcher->dispatch(\$event);
        }

        \$output->writeln(\x27<info>Campaign data imported successfully.</info>\x27);

        return self::SUCCESS;
    }

    /**
     * @param array<string, mixed> \$data
     *
     * @return array{isValid: bool, message: string}
     */
    private function validateData(array \$data, string \$entityName): array
    {
        foreach (\$data as \$entity) {
            if (!isset(\$entity[\$entityName]) || !isset(\$entity[\x27dependencies\x27])) {
                return [\x27isValid\x27 => false, \x27message\x27 => \x27Missing required keys.\x27];
            }
        }

        return [\x27isValid\x27 => true, \x27message\x27 => \x27\x27];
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
        return "@bundles/CoreBundle/Command/EntityImportCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/EntityImportCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/EntityImportCommand.php");
    }
}
