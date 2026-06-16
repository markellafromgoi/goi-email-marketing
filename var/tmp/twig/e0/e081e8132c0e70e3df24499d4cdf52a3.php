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

/* @bundles/CoreBundle/Helper/PathsHelper.php */
class __TwigTemplate_ca4af65832672855e261b74619bf4c91 extends Template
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

use Mautic\\CoreBundle\\Loader\\ParameterLoader;

class PathsHelper
{
    /**
     * @var array<string, string>
     */
    private array \$paths;

    /**
     * @var string
     */
    private \$theme;

    private string \$imagePath;

    private string \$dashboardImportDir;

    private string \$dashboardUserImportDir;

    private string \$kernelCacheDir;

    private string \$kernelLogsDir;

    private string \$kernelRootDir;

    private string \$temporaryDir;

    private ?\\Mautic\\UserBundle\\Entity\\User \$user;

    private string \$importLeadsDir;

    private string \$importCampaignDir;

    public function __construct(UserHelper \$userHelper, CoreParametersHelper \$coreParametersHelper, string \$cacheDir, string \$logsDir, string \$rootDir)
    {
        \$root                         = \$rootDir.\x27/app\x27; // Do not rename the variable, used in paths_helper.php
        \$projectRoot                  = \$this->getVendorRootPath();
        \$this->user                   = \$userHelper->getUser();
        \$this->theme                  = \$coreParametersHelper->get(\x27theme\x27);
        \$this->imagePath              = \$this->removeTrailingSlash((string) \$coreParametersHelper->get(\x27image_path\x27));
        \$this->dashboardImportDir     = \$this->removeTrailingSlash((string) \$coreParametersHelper->get(\x27dashboard_import_dir\x27));
        \$this->importLeadsDir         = \$this->removeTrailingSlash((string) \$coreParametersHelper->get(\x27import_leads_dir\x27));
        \$this->importCampaignDir      = \$this->removeTrailingSlash((string) \$coreParametersHelper->get(\x27import_campaigns_dir\x27));
        \$this->temporaryDir           = \$this->removeTrailingSlash((string) \$coreParametersHelper->get(\x27tmp_path\x27));
        \$this->dashboardUserImportDir = \$this->removeTrailingSlash((string) \$coreParametersHelper->get(\x27dashboard_import_user_dir\x27));
        \$this->kernelCacheDir         = \$this->removeTrailingSlash(\$cacheDir);
        \$this->kernelLogsDir          = \$this->removeTrailingSlash(\$logsDir);
        \$this->kernelRootDir          = \$this->removeTrailingSlash(\$root);

        \$paths = [];
        include \$root.\x27/config/paths_helper.php\x27;

        \$this->paths = \$paths;
    }

    public function getLocalConfigurationFile(): string
    {
        return ParameterLoader::getLocalConfigFile(\$this->kernelRootDir);
    }

    public function getCachePath(): string
    {
        return \$this->getSystemPath(\x27cache\x27, true);
    }

    public function getRootPath(): string
    {
        return \$this->getSystemPath(\x27root\x27, true);
    }

    public function getTemporaryPath(): string
    {
        return \$this->getSystemPath(\x27tmp\x27, true);
    }

    public function getLogsPath(): string
    {
        return \$this->getSystemPath(\x27logs\x27, true);
    }

    public function getImagePath(): string
    {
        return \$this->getSystemPath(\x27images\x27, true);
    }

    public function getTranslationsPath(): string
    {
        return \$this->getSystemPath(\x27translations\x27, true);
    }

    public function getThemesPath(): string
    {
        return \$this->getSystemPath(\x27themes\x27, true);
    }

    public function getAssetsPath(): string
    {
        return \$this->getSystemPath(\x27assets\x27, true);
    }

    public function getMediaPath(): string
    {
        return \$this->getSystemPath(\x27media\x27, true);
    }

    public function getCoreBundlesPath(): string
    {
        return \$this->getSystemPath(\x27bundles\x27, true);
    }

    public function getPluginsPath(): string
    {
        return \$this->getSystemPath(\x27plugins\x27, true);
    }

    public function getImportLeadsPath(): string
    {
        return \$this->getSystemPath(\x27import.leads.dir\x27, true);
    }

    public function getImportCampaignsPath(): string
    {
        return \$this->getSystemPath(\x27import.campaigns.dir\x27, true);
    }

    /**
     * Returns absolute path to the root directory where the \"vendor\" directory is located.
     */
    public function getVendorRootPath(): string
    {
        \$reflection = new \\ReflectionClass(\\Composer\\Autoload\\ClassLoader::class);

        return dirname(\$reflection->getFileName(), 3);
    }

    /**
     * Get the path to specified area.  Returns relative by default with the exception of cache and log
     * which will be absolute regardless of \$fullPath setting.
     *
     * @param string \$name
     * @param bool   \$fullPath
     *
     * @return string
     *
     * @throws \\InvalidArgumentException
     */
    public function getSystemPath(\$name, \$fullPath = false)
    {
        switch (\$name) {
            case \x27currentTheme\x27:
            case \x27current_theme\x27:
                \$path = \$this->paths[\x27themes\x27].\x27/\x27.\$this->theme;
                break;

            case \x27cache\x27:
                return \$this->kernelCacheDir;
            case \x27logs\x27:
                return \$this->kernelLogsDir;
            case \x27temporary\x27:
            case \x27tmp\x27:
                if (!file_exists(\$this->temporaryDir)) {
                    mkdir(\$this->temporaryDir, 0777, true);
                }

                return \$this->temporaryDir;
            case \x27images\x27:
                \$path = \$this->imagePath;
                break;

            case \x27dashboard.user\x27:
            case \x27dashboard.global\x27:
                // these are absolute regardless as they are configurable
                \$globalPath = \$this->dashboardImportDir;

                if (\x27dashboard.global\x27 == \$name) {
                    return \$globalPath;
                }

                if (!\$userPath = \$this->dashboardUserImportDir) {
                    \$userPath = \$globalPath;
                }

                \$userPath .= \x27/\x27.\$this->user->getId();

                if (!file_exists(\$userPath)) {
                    mkdir(\$userPath, 0777, true);
                }

                return \$userPath;

            case \x27import.leads.dir\x27:
                return \$this->importLeadsDir;

            case \x27import.campaigns.dir\x27:
                return \$this->importCampaignDir;

            default:
                if (isset(\$this->paths[\$name])) {
                    \$path = \$this->paths[\$name];
                } elseif (str_contains(\$name, \x27_root\x27)) {
                    // Assume system root if one is not set specifically
                    \$path = \$this->paths[\x27root\x27];
                } else {
                    throw new \\InvalidArgumentException(\"\$name does not exist.\");
                }
        }

        if (!\$fullPath) {
            return \$path;
        }

        \$rootPath = (!empty(\$this->paths[\$name.\x27_root\x27])) ? \$this->paths[\$name.\x27_root\x27] : \$this->paths[\x27root\x27];
        if (!str_contains(\$path, \$rootPath)) {
            return \$rootPath.\x27/\x27.\$path;
        }

        return \$path;
    }

    private function removeTrailingSlash(string \$dir): string
    {
        if (str_ends_with(\$dir, \x27/\x27)) {
            \$dir = substr(\$dir, 0, -1);
        }

        return \$dir;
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
        return "@bundles/CoreBundle/Helper/PathsHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/PathsHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/PathsHelper.php");
    }
}
