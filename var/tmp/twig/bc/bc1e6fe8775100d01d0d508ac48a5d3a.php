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

/* @bundles/CoreBundle/Command/GenerateProductionAssetsCommand.php */
class __TwigTemplate_c2565a848608948ce151161c5571bda9 extends Template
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

use MatthiasMullie\\Minify;
use Mautic\\CoreBundle\\Helper\\AssetGenerationHelper;
use Mautic\\CoreBundle\\Helper\\Filesystem;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\ArrayInput;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\NullOutput;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Filesystem\\Path;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to generate production assets.
 */
#[AsCommand(
    name: \x27mautic:assets:generate\x27,
    description: \x27Combines and minifies asset files into single production files\x27
)]
class GenerateProductionAssetsCommand extends Command
{
    public function __construct(
        private AssetGenerationHelper \$assetGenerationHelper,
        private PathsHelper \$pathsHelper,
        private TranslatorInterface \$translator,
        private Filesystem \$filesystem,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
            ->setHelp(
                <<<\x27EOT\x27
                The <info>%command.name%</info> command Combines and minifies files from node_modules and each bundle\x27s Assets/css/* and Assets/js/* folders into single production files stored in root/media/css and root/media/js respectively. It allso runs the command elfinder:install internally to install ElFinder assets.

<info>php %command.full_name%</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$mediaDir  = \$this->pathsHelper->getSystemPath(\x27media\x27, true);
        \$assetsDir = \$this->pathsHelper->getSystemPath(\x27assets\x27, true);
        \$vendorDir = \$this->pathsHelper->getVendorRootPath();

        \$relativeMediaPath = Path::makeRelative(\$mediaDir, \$vendorDir);

        // Check that the directory node_modules exists.
        \$nodeModulesDir = \$vendorDir.\x27/node_modules\x27;
        if (!\$this->filesystem->exists(\$nodeModulesDir)) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\"{\$nodeModulesDir} does not exist. Execute `npm install` to generate it.\").\x27</error>\x27);

            return Command::FAILURE;
        }

        \$ckeditorFile = \$mediaDir.\x27/libraries/ckeditor/ckeditor.js\x27;
        if (!\$this->filesystem->exists(\$ckeditorFile)) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\"{\$ckeditorFile} does not exist. Execute `npm install` to generate it.\").\x27</error>\x27);

            return Command::FAILURE;
        }

        \$this->installElFinderAssets(\$relativeMediaPath);

        // Combine and minify bundle assets
        \$this->assetGenerationHelper->getAssets(true);

        \$this->moveExtraLibraries(\$nodeModulesDir, \$mediaDir);

        foreach ([\x27mediaelementplayer\x27, \x27modal\x27] as \$css_file) {
            \$minifier = new Minify\\CSS(\$assetsDir.\x27/css/\x27.\$css_file.\x27.css\x27);
            \$minifier->minify(\$mediaDir.\x27/css/\x27.\$css_file.\x27.min.css\x27);
        }

        // Minify Mautic Form SDK
        \$minifier = new Minify\\JS(\$assetsDir.\x27/js/mautic-form-src.js\x27);
        \$minifier->minify(\$mediaDir.\x27/js/mautic-form.js\x27);

        // Fix the MauticSDK loader
        file_put_contents(
            \$mediaDir.\x27/js/mautic-form.js\x27,
            str_replace(\"\x27mautic-form-src.js\x27\", \"\x27mautic-form.js\x27\", file_get_contents(\$mediaDir.\x27/js/mautic-form.js\x27))
        );

        // Check that the production assets were correctly generated.
        \$productionAssets = [
            \x27bundles/fmelfinder/css/elfinder.min.css\x27,
            \x27bundles/fmelfinder/css/theme.css\x27,
            \x27bundles/fmelfinder/js/elfinder.min.js\x27,
            \x27css/app.css\x27,
            \x27css/libraries.css\x27,
            \x27js/app.js\x27,
            \x27js/libraries.js\x27,
            \x27js/mautic-form.js\x27,
            \x27js/jquery.min.js\x27,
            \x27js/froogaloop.min.js\x27,
        ];

        foreach (\$productionAssets as \$relativePath) {
            \$absolutePath = \$mediaDir.\x27/\x27.\$relativePath;
            if (!\$this->filesystem->exists(\$absolutePath)) {
                \$output->writeln(\x27<error>The file \x27.\$this->translator->trans(\"{\$absolutePath} does not exist. Generating production assets was not sucessful.\").\x27</error>\x27);

                return Command::FAILURE;
            }
        }

        \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.core.command.asset_generate_success\x27).\x27</info>\x27);

        return Command::SUCCESS;
    }

    private function installElFinderAssets(string \$mediaDir): void
    {
        \$command = \$this->getApplication()->find(\x27elfinder:install\x27);

        \$command->run(new ArrayInput([\x27--docroot\x27 => \$mediaDir]), new NullOutput());
    }

    /**
     * Following libraries are loaded by public, not administration related features so those cannot be built into one JS file.
     */
    private function moveExtraLibraries(string \$nodeModulesDir, string \$assetsDir): void
    {
        \$this->filesystem->copy(\"{\$nodeModulesDir}/jquery/dist/jquery.min.js\", \"{\$assetsDir}/js/jquery.min.js\");
        \$this->filesystem->copy(\"{\$nodeModulesDir}/vimeo-froogaloop2/javascript/froogaloop.min.js\", \"{\$assetsDir}/js/froogaloop.min.js\");
        \$this->copyCarbonPictograms(\$nodeModulesDir);
    }

    /**
     * Copy all pictogram SVGs from node_modules to the CoreBundle/Assets/pictograms directory.
     */
    private function copyCarbonPictograms(string \$nodeModulesDir): void
    {
        \$pictogramsSourceDir = \"{\$nodeModulesDir}/@carbon/pictograms/svg\";
        \$coreBundleAssetsDir = \$this->pathsHelper->getRootPath().\x27/app/bundles/CoreBundle/Assets/pictograms\x27;

        if (!\$this->filesystem->exists(\$coreBundleAssetsDir)) {
            \$this->filesystem->mkdir(\$coreBundleAssetsDir, 0777);
        }

        if (\$this->filesystem->exists(\$pictogramsSourceDir)) {
            \$this->filesystem->mirror(\$pictogramsSourceDir, \$coreBundleAssetsDir, null, [\x27override\x27 => true, \x27delete\x27 => true]);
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
        return "@bundles/CoreBundle/Command/GenerateProductionAssetsCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/GenerateProductionAssetsCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/GenerateProductionAssetsCommand.php");
    }
}
