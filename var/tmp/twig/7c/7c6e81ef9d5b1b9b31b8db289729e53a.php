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

/* @bundles/ConfigBundle/Model/SysinfoModel.php */
class __TwigTemplate_ecdf1da0ffffbcef883e55e22bd76060 extends Template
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

namespace Mautic\\ConfigBundle\\Model;

use Doctrine\\DBAL\\Connection;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Loader\\ParameterLoader;
use Mautic\\InstallBundle\\Configurator\\Step\\CheckStep;
use Mautic\\InstallBundle\\Install\\InstallService;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class SysinfoModel
{
    /**
     * @var string|null
     */
    protected \$phpInfo;

    /**
     * @var array<string,bool>|null
     */
    protected \$folders;

    public function __construct(
        protected PathsHelper \$pathsHelper,
        protected CoreParametersHelper \$coreParametersHelper,
        private TranslatorInterface \$translator,
        protected Connection \$connection,
        private InstallService \$installService,
        private CheckStep \$checkStep,
    ) {
    }

    /**
     * Method to get the PHP info.
     *
     * @return string
     */
    public function getPhpInfo()
    {
        if (!is_null(\$this->phpInfo)) {
            return \$this->phpInfo;
        }

        if (function_exists(\x27phpinfo\x27) && \x27cli\x27 !== php_sapi_name()) {
            ob_start();
            \$currentTz = date_default_timezone_get();
            date_default_timezone_set(\x27UTC\x27);
            phpinfo(INFO_GENERAL | INFO_CONFIGURATION | INFO_MODULES);
            \$phpInfo = ob_get_contents();
            ob_end_clean();
            preg_match_all(\x27#<body[^>]*>(.*)</body>#siU\x27, \$phpInfo, \$output);
            \$output        = preg_replace(\x27#<table[^>]*>#\x27, \x27<table class=\"table table-bordered\">\x27, \$output[1][0]);
            \$output        = preg_replace(\x27#(\\w),(\\w)#\x27, \x27\\1, \\2\x27, \$output);
            \$output        = preg_replace(\x27#<hr />#\x27, \x27\x27, \$output);
            \$output        = str_replace(\x27<div class=\"center\">\x27, \x27\x27, \$output);
            \$output        = preg_replace(\x27#<tr class=\"h\">(.*)<\\/tr>#\x27, \x27<thead><tr class=\"h\">\$1</tr></thead><tbody>\x27, \$output);
            \$output        = str_replace(\x27</table>\x27, \x27</tbody></table>\x27, \$output);
            \$output        = str_replace(\x27</div>\x27, \x27\x27, \$output);
            \$this->phpInfo = \$output;
            // ensure TZ is set back to default
            date_default_timezone_set(\$currentTz);
        } elseif (function_exists(\x27phpversion\x27)) {
            \$this->phpInfo = \$this->translator->trans(\x27mautic.sysinfo.phpinfo.phpversion\x27, [\x27%phpversion%\x27 => phpversion()]);
        } else {
            \$this->phpInfo = \$this->translator->trans(\x27mautic.sysinfo.phpinfo.missing\x27);
        }

        return \$this->phpInfo;
    }

    /**
     * @return string[]
     */
    public function getRecommendations(): array
    {
        return \$this->installService->checkOptionalSettings(\$this->checkStep);
    }

    /**
     * @return string[]
     */
    public function getRequirements(): array
    {
        return \$this->installService->checkRequirements(\$this->checkStep);
    }

    /**
     * Method to get important folders with a writable flag.
     *
     * @return array
     */
    public function getFolders()
    {
        if (!is_null(\$this->folders)) {
            return \$this->folders;
        }

        \$importantFolders = [
            ParameterLoader::getLocalConfigFile(\$this->pathsHelper->getSystemPath(\x27root\x27).\x27/app\x27),
            \$this->coreParametersHelper->get(\x27cache_path\x27),
            \$this->coreParametersHelper->get(\x27log_path\x27),
            \$this->coreParametersHelper->get(\x27upload_dir\x27),
            \$this->pathsHelper->getSystemPath(\x27images\x27, true),
            \$this->pathsHelper->getSystemPath(\x27translations\x27, true),
        ];

        foreach (\$importantFolders as \$folder) {
            \$folderPath = realpath(\$folder);
            \$folderKey  = \$folderPath ?: \$folder;
            \$isWritable = \$folderPath && is_writable(\$folderPath);

            \$this->folders[\$folderKey] = \$isWritable;
        }

        return \$this->folders;
    }

    /**
     * Method to tail (a few last rows) of a file.
     *
     * @param int \$lines
     */
    public function getLogTail(\$lines = 10): ?string
    {
        \$log = \$this->coreParametersHelper->get(\x27log_path\x27).\x27/mautic_\x27.MAUTIC_ENV.\x27-\x27.date(\x27Y-m-d\x27).\x27.php\x27;

        if (!file_exists(\$log)) {
            return null;
        }

        return \$this->tail(\$log, \$lines);
    }

    public function getDbInfo(): array
    {
        return [
            \x27version\x27  => \$this->connection->executeQuery(\x27SELECT VERSION()\x27)->fetchOne(),
            \x27driver\x27   => \$this->connection->getParams()[\x27driver\x27],
            \x27platform\x27 => \$this->connection->getDatabasePlatform()::class,
        ];
    }

    /**
     * Method to tail (a few last rows) of a file.
     *
     * @param int \$lines
     * @param int \$buffer
     */
    public function tail(\$filename, \$lines = 10, \$buffer = 4096): string
    {
        \$f      = fopen(\$filename, \x27rb\x27);
        \$output = \x27\x27;

        fseek(\$f, -1, SEEK_END);

        if (\"\\n\" != fread(\$f, 1)) {
            --\$lines;
        }

        while (ftell(\$f) > 0 && \$lines >= 0) {
            \$seek = min(ftell(\$f), \$buffer);
            fseek(\$f, -\$seek, SEEK_CUR);
            \$output = (\$chunk = fread(\$f, \$seek)).\$output;
            fseek(\$f, -mb_strlen(\$chunk, \x278bit\x27), SEEK_CUR);
            \$lines -= substr_count(\$chunk, \"\\n\");
        }

        while (\$lines++ < 0) {
            \$output = substr(\$output, strpos(\$output, \"\\n\") + 1);
        }

        fclose(\$f);

        return \$output;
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
        return "@bundles/ConfigBundle/Model/SysinfoModel.php";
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
        return new Source("", "@bundles/ConfigBundle/Model/SysinfoModel.php", "/var/www/html/mautic/app/bundles/ConfigBundle/Model/SysinfoModel.php");
    }
}
