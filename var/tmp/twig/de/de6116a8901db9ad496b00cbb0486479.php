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

/* @bundles/CoreBundle/Helper/AssetGenerationHelper.php */
class __TwigTemplate_6b3a0c1e00e6ce17c207914a5fca0f85 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use MatthiasMullie\\Minify;
use Symfony\\Component\\Finder\\Finder;

class AssetGenerationHelper
{
    // Temporary array of libraries to load from node_modules before we switch
    // to Symfony Encore. This is the first step to load libraries from NPM.
    private const NODE_MODULES = [
        \x27mousetrap/mousetrap.js\x27, // Needed for keyboard shortcuts
        \x27jquery/dist/jquery.js\x27, // Needed for everything. It\x27s the underlying framework.
        \x27js-cookie/src/js.cookie.js\x27, // Needed for cookies.
        \x27bootstrap/dist/js/bootstrap.js\x27, // Needed for the UI components like bodal boxes.
        \x27jquery-form/src/jquery.form.js\x27, // Needed for ajax forms with file attachments.
        \x27moment/min/moment.min.js\x27, // Needed for date/time formatting.
        \x27jquery.caret/dist/jquery.caret.js\x27, // Needed for the text editor Twitter-like mentions (tokens).
        \x27jquery.cookie/jquery.cookie.js\x27, // A simple, lightweight jQuery plugin for reading, writing and deleting cookies.
        \x27jsplumb/dist/js/jsplumb.js\x27, // Needed for the campaign builder.
        \x27typeahead.js/dist/typeahead.bundle.js\x27, // Needed for the Twitter-like mentions (tokens).
        \x27jquery-datetimepicker/build/jquery.datetimepicker.full.js\x27, // Needed for the date/time UI selector.
        \x27shufflejs/dist/shuffle.js\x27, // Needed for the plugin list page.
        \x27@claviska/jquery-minicolors/jquery.minicolors.js\x27, // Needed for the color picker.
        \x27dropzone/dist/dropzone.js\x27, // Needed for the file upload in the asset detail page.
        \x27multiselect/js/jquery.multi-select.js\x27, // Needed for the multiselect UI component.
        \x27chart.js/dist/Chart.js\x27, // Needed for the charts.
        \x27chosen-js/chosen.jquery.js\x27,
        \x27at.js/dist/js/jquery.atwho.js\x27,
        \x27jvectormap-next/jquery-jvectormap.js\x27,
        \x27jquery.quicksearch/src/jquery.quicksearch.js\x27,
        \x27jquery-ui/ui/version.js\x27,
        \x27jquery-ui/ui/widget.js\x27,
        \x27jquery-ui/ui/plugin.js\x27,
        \x27jquery-ui/ui/position.js\x27,
        \x27jquery-ui/ui/data.js\x27,
        \x27jquery-ui/ui/disable-selection.js\x27,
        \x27jquery-ui/ui/focusable.js\x27,
        \x27jquery-ui/ui/form-reset-mixin.js\x27,
        \x27jquery-ui/ui/jquery-patch.js\x27,
        \x27jquery-ui/ui/keycode.js\x27,
        \x27jquery-ui/ui/labels.js\x27,
        \x27jquery-ui/ui/scroll-parent.js\x27,
        \x27jquery-ui/ui/tabbable.js\x27,
        \x27jquery-ui/ui/unique-id.js\x27,
        \x27jquery-ui/ui/effect.js\x27,
        \x27jquery-ui/ui/widgets/mouse.js\x27,
        \x27jquery-ui/ui/widgets/draggable.js\x27,
        \x27jquery-ui/ui/widgets/droppable.js\x27,
        \x27jquery-ui/ui/widgets/selectable.js\x27,
        \x27jquery-ui/ui/widgets/sortable.js\x27,
        \x27jquery-ui/ui/vendor/jquery-color/jquery.color.js\x27,
        \x27jquery-ui/ui/effects/effect-drop.js\x27,
        \x27jquery-ui/ui/effects/effect-fade.js\x27,
        \x27jquery-ui/ui/effects/effect-size.js\x27,
        \x27jquery-ui/ui/effects/effect-slide.js\x27,
        \x27jquery-ui/ui/effects/effect-transfer.js\x27,
        \x27jquery-ui/ui/safe-active-element.js\x27, // needed for ElFinder
        \x27jquery-ui/ui/widgets/button.js\x27, // needed for ElFinder
        \x27jquery-ui/ui/widgets/resizable.js\x27, // needed for ElFinder
        \x27jquery-ui/ui/widgets/slider.js\x27, // needed for ElFinder
        \x27jquery-ui/ui/widgets/controlgroup.js\x27, // needed for ElFinder
        \x27jquery-ui-touch-punch/jquery.ui.touch-punch.js\x27, // Needed for touch devices, and needs to be added after the jquery-ui components
    ];

    private string \$version;

    public function __construct(
        private BundleHelper \$bundleHelper,
        private PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
        AppVersion \$appVersion,
    ) {
        \$this->version = substr(hash(\x27sha1\x27, \$coreParametersHelper->get(\x27secret_key\x27).\$appVersion->getVersion()), 0, 8);
    }

    /**
     * Generates and returns assets.
     *
     * @param bool \$forceRegeneration
     *
     * @return array
     */
    public function getAssets(\$forceRegeneration = false)
    {
        static \$assets = [];

        if (empty(\$assets)) {
            \$loadAll    = true;
            \$env        = (\$forceRegeneration) ? \x27prod\x27 : MAUTIC_ENV;
            \$rootPath   = \$this->pathsHelper->getSystemPath(\x27assets_root\x27);
            \$assetsPath = \$this->pathsHelper->getSystemPath(\x27media\x27);

            \$assetsFullPath = \"\$rootPath/\$assetsPath\";
            if (\x27prod\x27 == \$env) {
                \$loadAll = false; // by default, loading should not be required

                // check for libraries and app files and generate them if they don\x27t exist if in prod environment
                \$prodFiles = [
                    \x27css/libraries.css\x27,
                    \x27css/app.css\x27,
                    \x27js/libraries.js\x27,
                    \x27js/app.js\x27,
                ];

                foreach (\$prodFiles as \$file) {
                    if (!file_exists(\"\$assetsFullPath/\$file\")) {
                        \$loadAll = true; // it\x27s missing so compile it
                        break;
                    }
                }
            }

            if (\$loadAll || \$forceRegeneration) {
                if (\x27prod\x27 == \$env) {
                    ini_set(\x27max_execution_time\x27, \x27300\x27);

                    \$inProgressFile = \"\$assetsFullPath/generation_in_progress.txt\";

                    if (!\$forceRegeneration) {
                        while (file_exists(\$inProgressFile)) {
                            // dummy loop to prevent conflicts if one process is actively regenerating assets
                        }
                    }
                    file_put_contents(\$inProgressFile, date(\x27r\x27));
                }

                foreach (self::NODE_MODULES as \$path) {
                    \$relPath  = \"node_modules/{\$path}\";
                    \$fullPath = \"{\$this->pathsHelper->getVendorRootPath()}/{\$relPath}\";
                    \$ext      = pathinfo(\$relPath, PATHINFO_EXTENSION);
                    \$details  = [
                        \x27fullPath\x27 => \$fullPath,
                        \x27relPath\x27  => \$relPath,
                    ];

                    if (\x27prod\x27 == \$env) {
                        \$assets[\$ext][\x27libraries\x27][\$relPath] = \$details;
                    } else {
                        \$assets[\$ext][\$relPath] = \$details;
                    }
                }

                \$modifiedLast = [];

                // get a list of all core asset files
                \$bundles = \$this->bundleHelper->getMauticBundles();

                \$fileTypes = [\x27css\x27, \x27js\x27];
                foreach (\$bundles as \$bundle) {
                    foreach (\$fileTypes as \$ft) {
                        if (!isset(\$modifiedLast[\$ft])) {
                            \$modifiedLast[\$ft] = [];
                        }
                        \$dir = \"{\$bundle[\x27directory\x27]}/Assets/\$ft\";
                        if (file_exists(\$dir)) {
                            \$modifiedLast[\$ft] = array_merge(\$modifiedLast[\$ft], \$this->findAssets(\$dir, \$ft, \$env, \$assets));
                        }
                    }
                }
                \$modifiedLast = array_merge(\$modifiedLast, \$this->findOverrides(\$env, \$assets));

                // combine the files into their corresponding name and put in the root media folder
                if (\x27prod\x27 == \$env) {
                    \$checkPaths = [
                        \$assetsFullPath,
                        \"\$assetsFullPath/css\",
                        \"\$assetsFullPath/js\",
                    ];
                    array_walk(\$checkPaths, function (\$path): void {
                        if (!file_exists(\$path)) {
                            mkdir(\$path);
                        }
                    });

                    foreach (\$assets as \$type => \$groups) {
                        foreach (\$groups as \$group => \$files) {
                            \$assetFile = \"\$assetsFullPath/\$type/\$group.\$type\";

                            // only refresh if a change has occurred
                            \$modified = (\$forceRegeneration || !file_exists(\$assetFile)) ? true : filemtime(\$assetFile) < \$modifiedLast[\$type][\$group];

                            if (\$modified) {
                                if (file_exists(\$assetFile)) {
                                    // delete it
                                    unlink(\$assetFile);
                                }

                                \$missing = [];
                                foreach (\$files as \$file) {
                                    if (file_exists(\$file[\x27fullPath\x27])) {
                                        continue;
                                    }

                                    \$missing[] = \$file[\x27fullPath\x27];
                                }

                                if ([] !== \$missing) {
                                    throw new \\ErrorException(\x27These files are missing: \x27.implode(\x27, \x27, \$missing).\x27. Have you forgot to install/update modules?\x27);
                                }

                                if (\x27css\x27 == \$type) {
                                    \$minifier = new Minify\\CSS(...array_column(\$files, \x27fullPath\x27));
                                    \$minifier->minify(\$assetFile);
                                } else {
                                    \$minifier = new Minify\\JS(...array_column(\$files, \x27fullPath\x27));
                                    \$minifier->minify(\$assetFile);
                                }
                            }
                        }
                    }

                    unlink(\$inProgressFile);
                }
            }

            if (\x27prod\x27 == \$env) {
                // return prod generated assets
                \$assets = [
                    \x27css\x27 => [
                        \"{\$assetsPath}/css/libraries.css?v{\$this->version}\",
                        \"{\$assetsPath}/css/app.css?v{\$this->version}\",
                    ],
                    \x27js\x27 => [
                        \"{\$assetsPath}/js/libraries.js?v{\$this->version}\",
                        \"{\$assetsPath}/js/app.js?v{\$this->version}\",
                    ],
                ];
            } else {
                foreach (\$assets as &\$typeAssets) {
                    \$typeAssets = array_keys(\$typeAssets);
                }
            }
        }

        return \$assets;
    }

    /**
     * Finds directory assets.
     *
     * @param string \$dir
     * @param string \$ext
     * @param string \$env
     * @param array  \$assets
     */
    protected function findAssets(\$dir, \$ext, \$env, &\$assets): array
    {
        \$rootPath    = str_replace(\x27\\\\\x27, \x27/\x27, \$this->pathsHelper->getSystemPath(\x27assets_root\x27).\x27/\x27);
        \$directories = new Finder();
        \$directories->directories()->exclude(\x27*less\x27)->depth(\x270\x27)->ignoreDotFiles(true)->in(\$dir);

        \$modifiedLast = [];

        if (count(\$directories)) {
            foreach (\$directories as \$directory) {
                \$group = \$directory->getBasename();

                // Only auto load directories app or libraries
                if (!in_array(\$group, [\x27app\x27, \x27libraries\x27])) {
                    continue;
                }

                \$files         = new Finder();
                \$thisDirectory = str_replace(\x27\\\\\x27, \x27/\x27, \$directory->getRealPath());
                \$files->files()->depth(\x270\x27)->name(\x27*.\x27.\$ext)->in(\$thisDirectory);

                \$sort = fn (\\SplFileInfo \$a, \\SplFileInfo \$b): int => strnatcmp(\$a->getRealpath(), \$b->getRealpath());
                \$files->sort(\$sort);

                foreach (\$files as \$file) {
                    \$fullPath = \$file->getPathname();
                    \$relPath  = str_replace(\$rootPath, \x27\x27, \$file->getPathname());
                    if (str_starts_with(\$relPath, \x27/\x27)) {
                        \$relPath = substr(\$relPath, 1);
                    }

                    \$details = [
                        \x27fullPath\x27 => \$fullPath,
                        \x27relPath\x27  => \$relPath,
                    ];

                    if (\x27prod\x27 == \$env) {
                        \$lastModified = filemtime(\$fullPath);
                        if (!isset(\$modifiedLast[\$group]) || \$lastModified > \$modifiedLast[\$group]) {
                            \$modifiedLast[\$group] = \$lastModified;
                        }
                        \$assets[\$ext][\$group][\$relPath] = \$details;
                    } else {
                        \$assets[\$ext][\$relPath] = \$details;
                    }
                }
                unset(\$files);
            }
        }

        unset(\$directories);
        \$files = new Finder();
        \$files->files()->depth(\x270\x27)->ignoreDotFiles(true)->name(\x27*.\x27.\$ext)->in(\$dir);

        \$sort = fn (\\SplFileInfo \$a, \\SplFileInfo \$b): int => strnatcmp(\$a->getRealpath(), \$b->getRealpath());
        \$files->sort(\$sort);

        foreach (\$files as \$file) {
            \$fullPath = str_replace(\x27\\\\\x27, \x27/\x27, \$file->getPathname());
            \$relPath  = str_replace(\$rootPath, \x27\x27, \$fullPath);

            \$details = [
                \x27fullPath\x27 => \$fullPath,
                \x27relPath\x27  => \$relPath,
            ];

            if (\x27prod\x27 == \$env) {
                \$lastModified = filemtime(\$fullPath);
                if (!isset(\$modifiedLast[\x27app\x27]) || \$lastModified > \$modifiedLast[\x27app\x27]) {
                    \$modifiedLast[\x27app\x27] = \$lastModified;
                }
                \$assets[\$ext][\x27app\x27][\$relPath] = \$details;
            } else {
                \$assets[\$ext][\$relPath] = \$details;
            }
        }
        unset(\$files);

        return \$modifiedLast;
    }

    /**
     * Find asset overrides in the template.
     */
    protected function findOverrides(\$env, &\$assets): array
    {
        \$rootPath      = \$this->pathsHelper->getSystemPath(\x27assets_root\x27);
        \$currentTheme  = \$this->pathsHelper->getSystemPath(\x27current_theme\x27);
        \$modifiedLast  = [];
        \$types         = [\x27css\x27, \x27js\x27];
        \$overrideFiles = [
            \x27libraries\x27 => \x27libraries_custom\x27,
            \x27app\x27       => \x27app_custom\x27,
        ];

        foreach (\$types as \$ext) {
            foreach (\$overrideFiles as \$group => \$of) {
                if (file_exists(\"\$rootPath/\$currentTheme/\$ext/\$of.\$ext\")) {
                    \$fullPath = \"\$rootPath/\$currentTheme/\$ext/\$of.\$ext\";
                    \$relPath  = \"\$currentTheme/\$ext/\$of.\$ext\";

                    \$details = [
                        \x27fullPath\x27 => \$fullPath,
                        \x27relPath\x27  => \$relPath,
                    ];

                    if (\x27prod\x27 == \$env) {
                        \$lastModified = filemtime(\$fullPath);
                        if (!isset(\$modifiedLast[\$ext][\$group]) || \$lastModified > \$modifiedLast[\$ext][\$group]) {
                            \$modifiedLast[\$ext][\$group] = \$lastModified;
                        }
                        \$assets[\$ext][\$group][\$relPath] = \$details;
                    } else {
                        \$assets[\$ext][\$relPath] = \$details;
                    }
                }
            }
        }

        return \$modifiedLast;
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
        return "@bundles/CoreBundle/Helper/AssetGenerationHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/AssetGenerationHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/AssetGenerationHelper.php");
    }
}
