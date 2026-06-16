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

/* @bundles/CoreBundle/Loader/ParameterLoader.php */
class __TwigTemplate_005c79721ba76b29b58082c4f0641a78 extends Template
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

namespace Mautic\\CoreBundle\\Loader;

use Symfony\\Component\\Dotenv\\Dotenv;
use Symfony\\Component\\Filesystem\\Path;
use Symfony\\Component\\Finder\\Finder;
use Symfony\\Component\\HttpFoundation\\ParameterBag;

class ParameterLoader
{
    private string \$configBaseDir;

    private ParameterBag \$parameterBag;

    private ParameterBag \$localParameterBag;

    /**
     * @var array<string, mixed>
     */
    private array \$localParameters = [];

    /**
     * @var array<string, mixed>
     */
    private static array \$defaultParameters = [];

    public function __construct(
        private string \$rootPath = __DIR__.\x27/../../../\x27,
    ) {
        \$this->configBaseDir = static::getLocalConfigBaseDir(\$this->rootPath);

        \$this->loadDefaultParameters();
        \$this->loadLocalParameters();
        \$this->createParameterBags();
    }

    /**
     * @return array<string, mixed>
     */
    public function getDefaultParameters(): array
    {
        return self::\$defaultParameters;
    }

    public function getParameterBag(): ParameterBag
    {
        return \$this->parameterBag;
    }

    public function getLocalParameterBag(): ParameterBag
    {
        return \$this->localParameterBag;
    }

    public function loadIntoEnvironment(): void
    {
        \$envVariables      = new ParameterBag();
        \$defaultParameters = new ParameterBag(self::\$defaultParameters);

        // Load from local configuration file first
        EnvVars\\ConfigEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);

        // Load special values used in Mautic configuration files in app/config
        EnvVars\\ApiEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);
        EnvVars\\ElFinderEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);
        EnvVars\\MigrationsEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);
        EnvVars\\SAMLEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);
        EnvVars\\SessionEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);
        EnvVars\\SiteUrlEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);
        EnvVars\\TwigEnvVars::load(\$this->parameterBag, \$defaultParameters, \$envVariables);

        // Load the values into the environment for cache use
        \$dotenv = new Dotenv(MAUTIC_ENV);
        foreach (\$envVariables->all() as \$key => \$value) {
            if (null === \$value) {
                \$envVariables->set(\$key, \x27\x27);
            }
        }
        \$dotenv->populate(\$envVariables->all());
    }

    public static function getLocalConfigFile(string \$root, bool \$updateDefaultParameters = true): string
    {
        \$root        = realpath(\$root);
        \$projectRoot = self::getProjectDirByRoot(\$root);

        /** @var array<string> \$paths */
        \$paths = [];
        include \$root.\x27/config/paths.php\x27;

        if (!isset(\$paths[\x27local_config\x27])) {
            if (\$updateDefaultParameters) {
                self::\$defaultParameters[\x27local_config_path\x27] = \$projectRoot.\x27/config/local.php\x27;
            }

            return \$projectRoot.\x27/config/local.php\x27;
        }

        \$newConfigPath = str_replace(\x27%kernel.project_dir%\x27, \$projectRoot, \$paths[\x27local_config\x27]);
        \$oldConfigPath = str_replace(\x27%kernel.project_dir%\x27, \$root, \$paths[\x27local_config\x27]);

        \$paths[\x27local_config\x27] = \$newConfigPath;

        // Check if the local config files are still present in the /app/config dir, instead of the /config dir
        if (!file_exists(\$newConfigPath) && file_exists(\$oldConfigPath)) {
            \$paths[\x27local_config\x27] = \$oldConfigPath;
        }

        if (\$updateDefaultParameters) {
            self::\$defaultParameters[\x27local_config_path\x27] = \$paths[\x27local_config\x27];
        }

        // We need this for the file manager
        if (isset(\$paths[\x27local_root\x27])) {
            if (\$updateDefaultParameters) {
                self::\$defaultParameters[\x27local_root\x27] = \$paths[\x27local_root\x27];
            }
        }

        return \$paths[\x27local_config\x27];
    }

    private function loadDefaultParameters(): void
    {
        if (self::\$defaultParameters) {
            // This is loaded within and outside the container so use static variable to prevent recompiling
            // multiple times
            return;
        }

        \$finder = (new Finder())
            ->files()
            ->followLinks()
            ->depth(\x27== 0\x27)
            ->in(__DIR__.\x27/../../../bundles/*/Config\x27)
            ->in(__DIR__.\x27/../../../../plugins/*/Config\x27)
            ->name(\x27config.php\x27);

        foreach (\$finder as \$file) {
            /** @var array<string, mixed> \$config */
            \$config = include \$file->getPathname();

            \$parameters              = \$config[\x27parameters\x27] ?? [];
            self::\$defaultParameters = array_merge(self::\$defaultParameters, \$parameters);
        }
    }

    private function loadLocalParameters(): void
    {
        \$compiledParameters = [];
        \$localConfigFile    = self::getLocalConfigFile(\$this->rootPath);

        // Load parameters array from local configuration
        if (file_exists(\$localConfigFile)) {
            /** @var array<string, mixed> \$parameters */
            \$parameters = [];
            include \$localConfigFile;

            // Override default with local
            \$compiledParameters = array_merge(\$compiledParameters, \$parameters);
        }

        // Force local specific params
        \$localParametersFile = \$this->getLocalParametersFile();
        if (file_exists(\$localParametersFile)) {
            include \$localParametersFile;
            /** @var array<string, mixed> \$parameters */

            // override default with forced
            \$compiledParameters = array_merge(\$compiledParameters, \$parameters);
        }

        // Load from environment
        \$envParameters = getenv(\x27MAUTIC_CONFIG_PARAMETERS\x27);
        if (\$envParameters) {
            \$compiledParameters = array_merge(\$compiledParameters, json_decode(\$envParameters, true));
        }

        // Hardcode the db_driver to pdo_mysql, as it is currently the only supported driver.
        // We set in here, to ensure it is always set to this value.
        \$compiledParameters[\x27db_driver\x27] = \x27pdo_mysql\x27;

        \$this->localParameters = \$compiledParameters;
    }

    private function createParameterBags(): void
    {
        \$this->localParameterBag = new ParameterBag(\$this->localParameters);
        \$this->parameterBag      = new ParameterBag(array_merge(self::\$defaultParameters, \$this->localParameters));
    }

    private function getLocalParametersFile(): string
    {
        // load the local parameter file from the same dir as the local config file.
        return \$this->configBaseDir.\x27/config/parameters_local.php\x27;
    }

    public static function getLocalConfigBaseDir(string \$root): string
    {
        \$rootDir         = Path::canonicalize(\$root);
        \$projectDir      = self::getProjectDirByRoot(\$rootDir);
        \$localConfigFile = self::getLocalConfigFile(\$root, false);

        if (Path::isBasePath(\$rootDir, \$localConfigFile)) {
            return \$rootDir;
        } elseif (Path::isBasePath(\$projectDir, \$localConfigFile)) {
            return \$projectDir;
        }

        return \$root;
    }

    public static function getProjectDirByRoot(string \$root): string
    {
        \$dir = \$rootDir = \\dirname(\$root, 1);
        while (!is_file(\$dir.\x27/composer.json\x27)) {
            if (\$dir === \\dirname(\$dir)) {
                return \$rootDir;
            }
            \$dir = \\dirname(\$dir);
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
        return "@bundles/CoreBundle/Loader/ParameterLoader.php";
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
        return new Source("", "@bundles/CoreBundle/Loader/ParameterLoader.php", "/var/www/html/mautic/app/bundles/CoreBundle/Loader/ParameterLoader.php");
    }
}
