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

/* @bundles/InstallBundle/Configurator/Step/CheckStep.php */
class __TwigTemplate_a45cb4ab85bd6fbe8d1c239b419321b5 extends Template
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

namespace Mautic\\InstallBundle\\Configurator\\Step;

use Mautic\\CoreBundle\\Configurator\\Configurator;
use Mautic\\CoreBundle\\Configurator\\Step\\StepInterface;
use Mautic\\CoreBundle\\Helper\\FileHelper;
use Mautic\\CoreBundle\\Security\\Cryptography\\Cipher\\Symmetric\\OpenSSLCipher;
use Mautic\\InstallBundle\\Configurator\\Form\\CheckStepType;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class CheckStep implements StepInterface
{
    /**
     * Flag if the configuration file is writable.
     */
    private bool \$configIsWritable;

    /**
     * Absolute path to cache directory.
     * Required in step.
     *
     * @var string
     */
    public \$cache_path = \x27%kernel.project_dir%/var/cache\x27;

    /**
     * Absolute path to log directory.
     * Required in step.
     *
     * @var string
     */
    public \$log_path = \x27%kernel.project_dir%/var/logs\x27;

    /**
     * Set the domain URL for use in getting the absolute URL for cli/cronjob generated URLs.
     *
     * @var string
     */
    public \$site_url = \x27\x27;

    /**
     * Recommended minimum memory limit for Mautic.
     *
     * @var string
     */
    public const RECOMMENDED_MEMORY_LIMIT = \x27512M\x27;

    /**
     * @param Configurator \$configurator Configurator service
     * @param string       \$projectDir   Kernel root path
     * @param RequestStack \$requestStack Request stack
     */
    public function __construct(
        Configurator \$configurator,
        private string \$projectDir,
        RequestStack \$requestStack,
        private OpenSSLCipher \$openSSLCipher,
    ) {
        \$request = \$requestStack->getCurrentRequest();

        \$this->configIsWritable = \$configurator->isFileWritable();
        if (!empty(\$request)) {
            \$this->site_url     = \$request->getSchemeAndHttpHost().\$request->getBasePath();
        }
    }

    public function getFormType(): string
    {
        return CheckStepType::class;
    }

    public function checkRequirements(): array
    {
        \$messages = [];

        if (!is_dir(\$this->projectDir.\x27/vendor/composer\x27)) {
            \$messages[] = \x27mautic.install.composer.dependencies\x27;
        }

        if (!\$this->configIsWritable) {
            \$messages[] = \x27mautic.install.config.unwritable\x27;
        }

        if (!is_writable(str_replace(\x27%kernel.project_dir%\x27, \$this->projectDir, \$this->cache_path))) {
            \$messages[] = \x27mautic.install.cache.unwritable\x27;
        }

        if (!is_writable(str_replace(\x27%kernel.project_dir%\x27, \$this->projectDir, \$this->log_path))) {
            \$messages[] = \x27mautic.install.logs.unwritable\x27;
        }

        \$timezones = [];

        foreach (\\DateTimeZone::listAbbreviations() as \$abbreviations) {
            foreach (\$abbreviations as \$abbreviation) {
                \$timezones[\$abbreviation[\x27timezone_id\x27] ?? \x27\x27] = true;
            }
        }

        if (!isset(\$timezones[date_default_timezone_get()])) {
            \$messages[] = \x27mautic.install.timezone.not.supported\x27;
        }

        if (!function_exists(\x27json_encode\x27)) {
            \$messages[] = \x27mautic.install.function.jsonencode\x27;
        }

        if (!function_exists(\x27session_start\x27)) {
            \$messages[] = \x27mautic.install.function.sessionstart\x27;
        }

        if (!function_exists(\x27ctype_alpha\x27)) {
            \$messages[] = \x27mautic.install.function.ctypealpha\x27;
        }

        if (!function_exists(\x27token_get_all\x27)) {
            \$messages[] = \x27mautic.install.function.tokengetall\x27;
        }

        if (!function_exists(\x27simplexml_import_dom\x27)) {
            \$messages[] = \x27mautic.install.function.simplexml\x27;
        }

        if (false === \$this->openSSLCipher->isSupported()) {
            \$messages[] = \x27mautic.install.extension.openssl\x27;
        }

        if (!function_exists(\x27curl_init\x27)) {
            \$messages[] = \x27mautic.install.extension.curl\x27;
        }

        if (!function_exists(\x27finfo_open\x27)) {
            \$messages[] = \x27mautic.install.extension.fileinfo\x27;
        }

        if (!function_exists(\x27mb_strtolower\x27)) {
            \$messages[] = \x27mautic.install.extension.mbstring\x27;
        }

        if (extension_loaded(\x27xdebug\x27)) {
            if (ini_get(\x27xdebug.show_exception_trace\x27)) {
                \$messages[] = \x27mautic.install.xdebug.exception.trace\x27;
            }

            if (ini_get(\x27xdebug.scream\x27)) {
                \$messages[] = \x27mautic.install.xdebug.scream\x27;
            }
        }

        return \$messages;
    }

    public function checkOptionalSettings(): array
    {
        \$messages = [];

        if (extension_loaded(\x27xdebug\x27)) {
            \$cfgValue = ini_get(\x27xdebug.max_nesting_level\x27);

            if (\$cfgValue <= 100) {
                \$messages[] = \x27mautic.install.xdebug.nesting\x27;
            }
        }

        if (!extension_loaded(\x27zip\x27)) {
            \$messages[] = \x27mautic.install.extension.zip\x27;
        }

        // We set a default timezone in the app bootstrap, but advise the user if their PHP config is missing it
        if (!ini_get(\x27date.timezone\x27)) {
            \$messages[] = \x27mautic.install.date.timezone.not.set\x27;
        }

        if (!class_exists(\x27\\\\DomDocument\x27)) {
            \$messages[] = \x27mautic.install.module.phpxml\x27;
        }

        if (!function_exists(\x27iconv\x27)) {
            \$messages[] = \x27mautic.install.function.iconv\x27;
        }

        if (!extension_loaded(\x27xml\x27)) {
            \$messages[] = \x27mautic.install.function.xml\x27;
        }

        if (!function_exists(\x27imap_open\x27)) {
            \$messages[] = \x27mautic.install.extension.imap\x27;
        }

        if (!\$this->site_url || !str_starts_with(\$this->site_url, \x27https\x27)) {
            \$messages[] = \x27mautic.install.ssl.certificate\x27;
        }

        if (!defined(\x27PHP_WINDOWS_VERSION_BUILD\x27)) {
            if (!function_exists(\x27posix_isatty\x27)) {
                \$messages[] = \x27mautic.install.function.posix.enable\x27;
            }
        }

        \$memoryLimit    = FileHelper::convertPHPSizeToBytes(ini_get(\x27memory_limit\x27));
        \$suggestedLimit = FileHelper::convertPHPSizeToBytes(self::RECOMMENDED_MEMORY_LIMIT);
        if (\$memoryLimit > -1 && \$memoryLimit < \$suggestedLimit) {
            \$messages[] = \x27mautic.install.memory.limit\x27;
        }

        if (!class_exists(\x27\\\\Locale\x27)) {
            \$messages[] = \x27mautic.install.module.intl\x27;
        }

        if (class_exists(\x27\\\\Collator\x27)) {
            try {
                if (is_null(new \\Collator(\x27fr_FR\x27))) {
                    \$messages[] = \x27mautic.install.intl.config\x27;
                }
            } catch (\\Exception) {
                \$messages[] = \x27mautic.install.intl.config\x27;
            }
        }

        if (-1 !== (int) ini_get(\x27zend.assertions\x27)) {
            \$messages[] = \x27mautic.install.zend_assertions\x27;
        }

        return \$messages;
    }

    public function getTemplate(): string
    {
        return \x27@MauticInstall/Install/check.html.twig\x27;
    }

    /**
     * @return mixed[]
     */
    public function update(StepInterface \$data): array
    {
        \$parameters = [];

        foreach (\$data as \$key => \$value) {
            // Exclude keys from the config
            if (!in_array(\$key, [\x27configIsWritable\x27, \x27projectDir\x27])) {
                \$parameters[\$key] = \$value;
            }
        }

        return \$parameters;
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
        return "@bundles/InstallBundle/Configurator/Step/CheckStep.php";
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
        return new Source("", "@bundles/InstallBundle/Configurator/Step/CheckStep.php", "/var/www/html/mautic/app/bundles/InstallBundle/Configurator/Step/CheckStep.php");
    }
}
