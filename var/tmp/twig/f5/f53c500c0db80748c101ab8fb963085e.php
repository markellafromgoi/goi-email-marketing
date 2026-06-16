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

/* @bundles/CoreBundle/Helper/ThemeHelper.php */
class __TwigTemplate_7ddd391d0b981b77fa8727223dd3624f extends Template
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

use Mautic\\CoreBundle\\Exception\\BadConfigurationException;
use Mautic\\CoreBundle\\Exception\\FileExistsException;
use Mautic\\CoreBundle\\Exception\\FileNotFoundException;
use Mautic\\CoreBundle\\Twig\\Helper\\ThemeHelper as twigThemeHelper;
use Mautic\\CoreBundle\\Twig\\Sandbox\\ThemeSandboxPolicy;
use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Helper\\BuilderIntegrationsHelper;
use Symfony\\Component\\Filesystem\\Exception\\IOException;
use Symfony\\Component\\Finder\\Finder;
use Symfony\\Component\\Finder\\SplFileInfo;
use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Environment;
use Twig\\Extension\\SandboxExtension;

class ThemeHelper implements ThemeHelperInterface
{
    public const HIDDEN_THEMES_TXT = \x27hidden-themes.txt\x27;

    /**
     * @var array<string, mixed[]>
     */
    private array \$themes = [];

    /**
     * @var array<string, mixed[]>
     */
    private array \$themesInfo = [];

    private array \$steps = [];

    /**
     * @var string
     */
    private \$defaultTheme;

    /**
     * @var twigThemeHelper[]
     */
    private array \$themeHelpers = [];

    private Filesystem \$filesystem;

    private Finder \$finder;

    private bool \$themesLoadedFromFilesystem = false;
    private ?Environment \$sandboxEnv         = null;

    /**
     * Default themes which cannot be deleted.
     *
     * @var string[]
     */
    protected \$defaultThemes = [
        \x27_1-2-1-2-column\x27,
        \x27_1-2-1-column\x27,
        \x27_1-2-column\x27,
        \x27_1-3-1-3-column\x27,
        \x27_1-3-column\x27,
        \x27_connect-through-content\x27,
        \x27_educate\x27,
        \x27_gallery\x27,
        \x27_make-announcement\x27,
        \x27_showcase\x27,
        \x27_simple-text\x27,
        \x27_survey\x27,
        \x27_welcome\x27,
        \x27attract\x27,
        \x27aurora\x27,
        \x27blank\x27,
        \x27blend\x27,
        \x27brienz\x27,
        \x27capture\x27,
        \x27cards\x27,
        \x27chord\x27,
        \x27confirmme\x27,
        \x27creative\x27,
        \x27eclipse\x27,
        \x27formscape\x27,
        \x27fresh-center\x27,
        \x27fresh-fixed\x27,
        \x27fresh-left\x27,
        \x27fresh-wide\x27,
        \x27goldstar\x27,
        \x27mono\x27,
        \x27neopolitan\x27,
        \x27oxygen\x27,
        \x27paprika\x27,
        \x27reachout\x27,
        \x27skyline\x27,
        \x27sparse\x27,
        \x27sunday\x27,
        \x27system\x27,
        \x27trulypersonal\x27,
        \x27vibrant\x27,
    ];

    /**
     * @var array<int, string>
     */
    private array \$hiddenThemes = [];

    public function __construct(
        private PathsHelper \$pathsHelper,
        private Environment \$twig,
        private TranslatorInterface \$translator,
        private CoreParametersHelper \$coreParametersHelper,
        Filesystem \$filesystem,
        Finder \$finder,
        private BuilderIntegrationsHelper \$builderIntegrationsHelper,
    ) {
        \$this->filesystem                = clone \$filesystem;
        \$this->finder                    = clone \$finder;
    }

    public function getDefaultThemes()
    {
        return \$this->defaultThemes;
    }

    /**
     * @param string[] \$themes
     */
    public function addDefaultThemes(array \$themes): void
    {
        \$this->defaultThemes = array_merge(\$this->defaultThemes, \$themes);
    }

    public function setDefaultTheme(\$defaultTheme): void
    {
        \$this->defaultTheme = \$defaultTheme;
    }

    public function createThemeHelper(\$themeName): twigThemeHelper
    {
        if (\x27current\x27 === \$themeName) {
            \$themeName = \$this->defaultTheme;
        }

        return new twigThemeHelper(\$this->pathsHelper, \$themeName);
    }

    /**
     * @param string \$newName
     *
     * @return string
     */
    private function getDirectoryName(\$newName)
    {
        return InputHelper::filename(str_replace(\x27 \x27, \x27-\x27, \$newName));
    }

    public function exists(\$theme): bool
    {
        \$root    = \$this->pathsHelper->getSystemPath(\x27themes\x27, true).\x27/\x27;
        \$dirName = \$this->getDirectoryName(\$theme);

        return \$this->filesystem->exists(\$root.\$dirName);
    }

    public function copy(\$theme, \$newName, \$newDirName = null): void
    {
        \$root   = \$this->pathsHelper->getSystemPath(\x27themes\x27, true).\x27/\x27;
        \$themes = \$this->getInstalledThemes();

        // check to make sure the theme exists
        if (!isset(\$themes[\$theme])) {
            throw new FileNotFoundException(\$theme.\x27 not found!\x27);
        }

        \$dirName = \$this->getDirectoryName(\$newDirName ?? \$newName);

        if (\$this->filesystem->exists(\$root.\$dirName)) {
            throw new FileExistsException(\"\$dirName already exists\");
        }

        \$this->filesystem->mirror(\$root.\$theme, \$root.\$dirName);

        \$this->updateConfig(\$root.\$dirName, \$newName);
    }

    public function rename(\$theme, \$newName): void
    {
        \$root   = \$this->pathsHelper->getSystemPath(\x27themes\x27, true).\x27/\x27;
        \$themes = \$this->getInstalledThemes();

        // check to make sure the theme exists
        if (!isset(\$themes[\$theme])) {
            throw new FileNotFoundException(\$theme.\x27 not found!\x27);
        }

        \$dirName = \$this->getDirectoryName(\$newName);

        if (\$this->filesystem->exists(\$root.\$dirName)) {
            throw new FileExistsException(\"\$dirName already exists\");
        }

        \$this->filesystem->rename(\$root.\$theme, \$root.\$dirName);

        \$this->updateConfig(\$root.\$theme, \$dirName);
    }

    public function delete(\$theme): void
    {
        \$root   = \$this->pathsHelper->getSystemPath(\x27themes\x27, true).\x27/\x27;
        \$themes = \$this->getInstalledThemes();

        // check to make sure the theme exists
        if (!isset(\$themes[\$theme])) {
            throw new FileNotFoundException(\$theme.\x27 not found!\x27);
        }

        if (in_array(\$theme, \$this->getDefaultThemes(), true)) {
            \$this->addToHidden(\$theme);

            return;
        }

        \$this->filesystem->remove(\$root.\$theme);
    }

    /**
     * Updates the theme configuration and converts
     * it to json if still using php array.
     */
    private function updateConfig(string \$themePath, string \$newName): void
    {
        \$configJsonPath = \"{\$themePath}/config.json\";

        if (\$this->filesystem->exists(\$configJsonPath)) {
            \$config = json_decode(\$this->filesystem->readFile(\$configJsonPath), true);
        } else {
            throw new FileNotFoundException(\"File {\$configJsonPath} was not found and so the theme config cannot be updated with new name of {\$newName}\");
        }

        \$config[\x27name\x27] = \$newName;

        \$this->filesystem->dumpFile(\$configJsonPath, json_encode(\$config));
    }

    /**
     * @return mixed[]
     */
    public function getOptionalSettings(): array
    {
        \$minors = [];

        foreach (\$this->steps as \$step) {
            foreach (\$step->checkOptionalSettings() as \$minor) {
                \$minors[] = \$minor;
            }
        }

        return \$minors;
    }

    public function checkForTwigTemplate(\$template): string
    {
        if (\$this->twig->getLoader()->exists(\$template)) {
            return \$template;
        }

        // Try any theme as a fall back starting with default
        return \$this->findThemeWithTemplate(\$template);
    }

    public function getInstalledThemes(\$specificFeature = \x27all\x27, \$extended = false, \$ignoreCache = false, \$includeDirs = true)
    {
        // Use a concatenated key since \$includeDirs changes what\x27s returned (\$includeDirs used by API controller to prevent from exposing file paths)
        \$key = \$specificFeature.(int) \$includeDirs;
        if (empty(\$this->themes[\$key]) || \$ignoreCache) {
            \$this->loadThemes(\$specificFeature, \$includeDirs, \$key);
        }

        if (\$extended) {
            return \$this->themesInfo[\$key];
        }

        return \$this->themes[\$key];
    }

    public function getTheme(\$theme = \x27current\x27, \$throwException = false)
    {
        if (empty(\$this->themeHelpers[\$theme])) {
            try {
                \$this->themeHelpers[\$theme] = \$this->createThemeHelper(\$theme);
            } catch (FileNotFoundException \$e) {
                if (!\$throwException) {
                    // theme wasn\x27t found so just use the first available
                    \$themes = \$this->getInstalledThemes();

                    foreach (\$themes as \$installedTheme => \$name) {
                        try {
                            if (isset(\$this->themeHelpers[\$installedTheme])) {
                                // theme found so return it
                                return \$this->themeHelpers[\$installedTheme];
                            }
                            \$this->themeHelpers[\$installedTheme] = \$this->createThemeHelper(\$installedTheme);
                            // found so use this theme
                            \$theme = \$installedTheme;
                            \$found = true;
                            break;
                        } catch (FileNotFoundException) {
                            continue;
                        }
                    }
                }

                if (empty(\$found)) {
                    // if we get to this point then no template was found so throw an exception regardless
                    throw \$e;
                }
            }
        }

        return \$this->themeHelpers[\$theme];
    }

    public function install(\$zipFile): bool
    {
        if (false === \$this->filesystem->exists(\$zipFile)) {
            throw new FileNotFoundException();
        }

        if (false === class_exists(\x27ZipArchive\x27)) {
            throw new \\Exception(\x27mautic.core.ziparchive.not.installed\x27);
        }

        \$themeName = basename(\$zipFile, \x27.zip\x27);

        if (in_array(\$themeName, \$this->getDefaultThemes())) {
            throw new \\Exception(\$this->translator->trans(\x27mautic.core.theme.default.cannot.overwrite\x27, [\x27%name%\x27 => \$themeName], \x27validators\x27));
        }

        \$themePath = \$this->pathsHelper->getSystemPath(\x27themes\x27, true).\x27/\x27.\$themeName;
        \$zipper    = new \\ZipArchive();
        \$archive   = \$zipper->open(\$zipFile);

        if (true !== \$archive) {
            throw new \\Exception(\$this->getExtractError(\$archive));
        }

        \$requiredFiles      = [\x27config.json\x27, \x27html/message.html.twig\x27];
        \$foundRequiredFiles = [];
        \$allowedFiles       = [];
        \$allowedExtensions  = \$this->coreParametersHelper->get(\x27theme_import_allowed_extensions\x27);

        \$config = [];
        for (\$i = 0; \$i < \$zipper->numFiles; ++\$i) {
            \$entry = \$zipper->getNameIndex(\$i);
            if (str_starts_with(\$entry, \x27/\x27)) {
                \$entry = substr(\$entry, 1);
            }

            \$extension = pathinfo(\$entry, PATHINFO_EXTENSION);

            // Check for required files
            if (in_array(\$entry, \$requiredFiles)) {
                \$foundRequiredFiles[] = \$entry;
            }

            // Filter out dangerous files like .php
            if (empty(\$extension) || in_array(strtolower(\$extension), \$allowedExtensions)) {
                \$allowedFiles[] = \$entry;
            }

            if (\x27config.json\x27 === \$entry) {
                \$config = json_decode(\$zipper->getFromName(\$entry), true);
            }
        }

        if (!empty(\$config[\x27features\x27])) {
            foreach (\$config[\x27features\x27] as \$feature) {
                \$featureFile     = sprintf(\x27html/%s.html.twig\x27, strtolower(\$feature));
                \$requiredFiles[] = \$featureFile;

                if (in_array(\$featureFile, \$allowedFiles)) {
                    \$foundRequiredFiles[] = \$featureFile;
                }
            }
        }

        if (\$missingFiles = array_diff(\$requiredFiles, \$foundRequiredFiles)) {
            throw new FileNotFoundException(\$this->translator->trans(\x27mautic.core.theme.missing.files\x27, [\x27%files%\x27 => implode(\x27, \x27, \$missingFiles)], \x27validators\x27));
        }

        // Extract the archive file now
        if (!\$zipper->extractTo(\$themePath, \$allowedFiles)) {
            throw new \\Exception(\x27mautic.core.update.error_extracting_package\x27);
        }
        \$zipper->close();
        unlink(\$zipFile);

        return true;
    }

    /**
     * Renders a theme template in an isolated sandboxed Twig environment.
     *
     * Theme templates are user-uploaded and must not execute in the global
     * Twig environment. This method creates a separate Environment instance
     * that shares the same loader and extensions but applies a denylist
     * policy via ThemeSandboxPolicy — blocking only dangerous functions
     * and filters (map, reduce, filter, configGetParameter, etc.) while
     * allowing all legitimate Mautic and plugin Twig functions.
     *
     * @param string  \$template Twig logical name (e.g. @themes/mytheme/html/page.html.twig)
     * @param mixed[] \$params   Variables passed to the template
     */
    public function renderThemeTemplate(string \$template, array \$params): string
    {
        // Only sandbox user-uploadable theme templates; core templates are safe
        if (!str_contains(\$template, \x27@themes/\x27)) {
            return \$this->twig->render(\$template, \$params);
        }

        if (null === \$this->sandboxEnv) {
            \$this->sandboxEnv = new Environment(\$this->twig->getLoader(), [
                \x27debug\x27            => \$this->twig->isDebug(),
                \x27strict_variables\x27 => \$this->twig->isStrictVariables(),
                \x27autoescape\x27       => \x27html\x27,
                \x27cache\x27            => \$this->twig->getCache(),
                \x27auto_reload\x27      => true,
            ]);

            foreach (\$this->twig->getExtensions() as \$extension) {
                if (!\$this->sandboxEnv->hasExtension(\$extension::class)) {
                    \$this->sandboxEnv->addExtension(\$extension);
                }
            }

            \$this->sandboxEnv->addExtension(new SandboxExtension(new ThemeSandboxPolicy(), true));
        }

        return \$this->sandboxEnv->render(\$template, \$params);
    }

    /**
     * @param \\ZipArchive::ER_* \$archive
     */
    public function getExtractError(int \$archive): string
    {
        return match (\$archive) {
            \\ZipArchive::ER_EXISTS => \x27mautic.core.update.archive_file_exists\x27,
            \\ZipArchive::ER_INCONS, \\ZipArchive::ER_INVAL, \\ZipArchive::ER_MEMORY => \x27mautic.core.update.archive_zip_corrupt\x27,
            \\ZipArchive::ER_NOENT => \x27mautic.core.update.archive_no_such_file\x27,
            \\ZipArchive::ER_NOZIP => \x27mautic.core.update.archive_not_valid_zip\x27,
            default               => \x27mautic.core.update.archive_could_not_open\x27,
        };
    }

    public function zip(\$themeName): string
    {
        \$themePath = \$this->pathsHelper->getSystemPath(\x27themes\x27, true).\x27/\x27.\$themeName;
        \$tmpPath   = \$this->pathsHelper->getSystemPath(\x27tmp\x27, true).\x27/tmp_\x27.\$themeName.\x27.zip\x27;
        \$zipper    = new \\ZipArchive();

        if (\$this->filesystem->exists(\$tmpPath)) {
            \$this->filesystem->remove(\$tmpPath);
        }

        \$archive = \$zipper->open(\$tmpPath, \\ZipArchive::CREATE);

        \$this->finder->files()->in(\$themePath);

        if (true !== \$archive) {
            throw new \\Exception(\$this->getExtractError(\$archive));
        }
        foreach (\$this->finder as \$file) {
            \$filePath  = \$file->getRealPath();
            \$localPath = \$file->getRelativePathname();
            \$zipper->addFile(\$filePath, \$localPath);
        }
        \$zipper->close();

        return \$tmpPath;
    }

    /**
     * @throws BadConfigurationException
     */
    private function findThemeWithTemplate(string \$template): string
    {
        preg_match(\x27/^@themes\\/(.*?)\\/(.*?)\$/\x27, \$template, \$match);

        \$requestedThemeName = \$match[1];
        \$templatePath       = \$match[2];

        // Try the default theme first
        \$defaultTheme = \$this->getTheme();

        if (\$requestedThemeName !== \$defaultTheme->getTheme()) {
            \$defaultTemplate = \x27@themes/\x27.\$defaultTheme->getTheme().\x27/\x27.\$templatePath;
            if (\$this->twig->getLoader()->exists(\$defaultTemplate)) {
                return \$defaultTemplate;
            }
        }

        // Find any theme as a fallback
        \$themes = \$this->getInstalledThemes(\x27all\x27, true);

        foreach (\$themes as \$theme) {
            // Already handled the default
            if (\$theme[\x27key\x27] === \$defaultTheme->getTheme()) {
                continue;
            }

            \$fallbackTemplate = \x27@themes/\x27.\$theme[\x27key\x27].\x27/\x27.\$templatePath;

            if (\$this->twig->getLoader()->exists(\$template)) {
                return \$fallbackTemplate;
            }
        }

        throw new BadConfigurationException(sprintf(\x27Could not find theme %s nor a fall back theme to replace it\x27, \$requestedThemeName));
    }

    private function loadThemes(string \$specificFeature, bool \$includeDirs, string \$key): void
    {
        if (!\$this->themesLoadedFromFilesystem) {
            \$this->themesLoadedFromFilesystem = true;
            // prevent the finder from duplicating directories in its internal state
            // https://symfony.com/doc/current/components/finder.html#usage
            \$dir = \$this->pathsHelper->getSystemPath(\x27themes\x27, true);
            \$this->finder->directories()->depth(\x270\x27)->ignoreDotFiles(true)->in(\$dir)->sortByName();
        }

        \$this->themes[\$key]     = [];
        \$this->themesInfo[\$key] = [];

        foreach (\$this->finder as \$theme) {
            if (!\$this->filesystem->exists(\$theme->getRealPath().\x27/config.json\x27)) {
                continue;
            }

            \$config = json_decode(\$this->filesystem->readFile(\$theme->getRealPath().\x27/config.json\x27), true);

            if (!\$this->shouldLoadTheme(\$config, \$specificFeature)) {
                continue;
            }

            \$this->themes[\$key][\$theme->getBasename()] = \$config[\x27name\x27];

            \$this->themesInfo[\$key][\$theme->getBasename()]           = [];
            \$this->themesInfo[\$key][\$theme->getBasename()][\x27name\x27]   = \$config[\x27name\x27];
            \$this->themesInfo[\$key][\$theme->getBasename()][\x27key\x27]    = \$theme->getBasename();

            // fix for legacy themes who do not have a builder configured
            if (empty(\$config[\x27builder\x27]) || !is_array(\$config[\x27builder\x27])) {
                \$config[\x27builder\x27] = [\x27legacy\x27];
            }

            \$this->themesInfo[\$key][\$theme->getBasename()][\x27config\x27]     = \$config;
            \$this->themesInfo[\$key][\$theme->getBasename()][\x27visibility\x27] = \$this->getVisibility(\$theme);

            if (empty(\$this->themesInfo[\$key][\$theme->getBasename()][\x27visibility\x27])) {
                unset(\$this->themesInfo[\$key][\$theme->getBasename()][\x27visibility\x27]);
            }

            if (!\$includeDirs) {
                continue;
            }

            \$this->themesInfo[\$key][\$theme->getBasename()][\x27dir\x27]            = \$theme->getRealPath();
            \$this->themesInfo[\$key][\$theme->getBasename()][\x27themesLocalDir\x27] = \$this->pathsHelper->getSystemPath(\x27themes\x27);
        }

        \$this->sortThemesInfo(\$key);
    }

    private function shouldLoadTheme(array \$config, string \$featureRequested): bool
    {
        if (\x27all\x27 === \$featureRequested) {
            return true;
        }

        if (!isset(\$config[\x27features\x27])) {
            return false;
        }

        if (!in_array(\$featureRequested, \$config[\x27features\x27])) {
            return false;
        }

        try {
            \$builder     = \$this->builderIntegrationsHelper->getBuilder(\$featureRequested);
            \$builderName = \$builder->getName();
        } catch (IntegrationNotFoundException) {
            // Assume legacy builder
            \$builderName = \x27legacy\x27;
        }

        \$builderRequested = \$config[\x27builder\x27] ?? [\x27legacy\x27];

        // is the theme configured to be used with the current builder
        if (!is_array(\$builderRequested)) {
            throw new BadConfigurationException(sprintf(\x27Theme %s not configured properly: builder property in the config.json\x27, \$config[\x27name\x27]));
        }

        return in_array(\$builderName, \$builderRequested);
    }

    public function getCurrentTheme(string \$template, string \$specificFeature): string
    {
        if (\x27mautic_code_mode\x27 !== \$template && !in_array(\$template, array_keys(\$this->getInstalledThemes(\$specificFeature)))) {
            return \$this->coreParametersHelper->get(\x27theme_email_default\x27);
        }

        return \$template;
    }

    /**
     * @return array|string[]
     */
    private function getHiddenThemes(): array
    {
        if (count(\$this->hiddenThemes)) {
            return \$this->hiddenThemes;
        }

        if (!\$this->filesystem->exists(\$hidden = \$this->pathsHelper->getThemesPath().\x27/\x27.self::HIDDEN_THEMES_TXT)) {
            return [];
        }

        return \$this->hiddenThemes = array_map(fn (\$item) => trim(\$item), explode(\x27|\x27, \$this->filesystem->readFile(\$hidden)));
    }

    /**
     * @throws IOException
     */
    private function addToHidden(string \$theme): void
    {
        \$hidden = \$this->createHiddenTxtIfNotExists();
        \$this->filesystem->appendToFile(\$hidden, sprintf(\x27|%s\x27, \$theme));
    }

    /**
     * @return array<string, bool>
     */
    private function getVisibility(SplFileInfo \$theme): array
    {
        \$themeName = \$theme->getBasename();

        if (!in_array(\$themeName, \$this->defaultThemes, true)) {
            return [];
        }

        return [\x27hidden\x27 => in_array(\$themeName, \$this->getHiddenThemes(), true)];
    }

    /**
     * @throws IOException
     */
    public function toggleVisibility(string \$themeName): void
    {
        if (!in_array(\$themeName, \$this->getDefaultThemes(), true)) {
            return;
        }

        \$hidden       = \$this->createHiddenTxtIfNotExists();
        \$hiddenThemes = array_values(array_filter(array_unique(explode(\x27|\x27, \$this->filesystem->readFile(\$hidden)))));

        if (in_array(\$themeName, \$hiddenThemes, true)) {
            \$this->removeFromHidden(\$themeName, \$hiddenThemes);
        } else {
            \$this->addToHidden(\$themeName);
        }
    }

    private function sortThemesInfo(string \$key): void
    {
        \$hiddenThemes = [];
        \$themes       = [];

        foreach (\$this->themesInfo[\$key] as \$data) {
            if (isset(\$data[\x27visibility\x27][\x27hidden\x27]) && \$data[\x27visibility\x27][\x27hidden\x27]) {
                \$hiddenThemes[\$key][\$data[\x27key\x27]] = \$data;
            } else {
                \$themes[\$key][\$data[\x27key\x27]] = \$data;
            }
        }

        \$this->themesInfo[\$key] = array_merge(\$themes[\$key] ?? [], \$hiddenThemes[\$key] ?? []);
    }

    private function createHiddenTxtIfNotExists(): string
    {
        if (!\$this->filesystem->exists(\$hidden = \$this->pathsHelper->getThemesPath().\x27/\x27.self::HIDDEN_THEMES_TXT)) {
            \$this->filesystem->touch(\$hidden);
        }

        return \$hidden;
    }

    /**
     * @param string[] \$hiddenThemes
     *
     * @throws IOException
     */
    private function removeFromHidden(string \$themeName, array \$hiddenThemes): void
    {
        \$hidden      = \$this->createHiddenTxtIfNotExists();
        \$keyToRemove = array_search(\$themeName, \$hiddenThemes, true);

        if (false !== \$keyToRemove) {
            unset(\$hiddenThemes[\$keyToRemove]);

            if (empty(\$hiddenThemes)) {
                \$this->filesystem->remove(\$hidden);
            } else {
                \$this->filesystem->dumpFile(\$hidden, sprintf(\x27|%s\x27, implode(\x27|\x27, \$hiddenThemes)));
            }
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
        return "@bundles/CoreBundle/Helper/ThemeHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/ThemeHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/ThemeHelper.php");
    }
}
