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

/* @bundles/CoreBundle/Helper/LanguageHelper.php */
class __TwigTemplate_9813f77203d93d4d45ffc0d472d0b242 extends Template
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

use GuzzleHttp\\Client;
use Mautic\\CoreBundle\\Helper\\Language\\Installer;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Finder\\Finder;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * Helper class for managing Mautic\x27s installed languages.
 */
class LanguageHelper
{
    private string \$cacheFile;

    private Installer \$installer;

    private array \$supportedLanguages = [];

    private string \$installedTranslationsDirectory;

    private string \$defaultTranslationsDirectory;

    public function __construct(
        private PathsHelper \$pathsHelper,
        private LoggerInterface \$logger,
        private CoreParametersHelper \$coreParametersHelper,
        private Client \$client,
        private TranslatorInterface \$translator,
    ) {
        \$this->defaultTranslationsDirectory   = __DIR__.\x27/../Translations\x27;
        \$this->installedTranslationsDirectory = \$this->pathsHelper->getSystemPath(\x27translations_root\x27).\x27/translations\x27;
        \$this->installer                      = new Installer(\$this->installedTranslationsDirectory);

        // Moved to outside environment folder so that it doesn\x27t get wiped on each config update
        \$this->cacheFile = \$pathsHelper->getSystemPath(\x27cache\x27).\x27/../languageList.txt\x27;
    }

    /**
     * @return array<string>
     */
    public function getSupportedLanguages(): array
    {
        if (!empty(\$this->supportedLanguages)) {
            return \$this->supportedLanguages;
        }

        \$this->loadSupportedLanguages();

        return \$this->supportedLanguages;
    }

    /**
     * Extracts a downloaded package for the specified language.
     *
     * This will attempt to download the package if it is not found
     */
    public function extractLanguagePackage(\$languageCode): array
    {
        \$packagePath = \$this->pathsHelper->getSystemPath(\x27cache\x27).\x27/\x27.\$languageCode.\x27.zip\x27;

        // Make sure the package actually exists
        if (!file_exists(\$packagePath)) {
            // Let\x27s try to fetch it
            \$result = \$this->fetchPackage(\$languageCode);

            // If there was a failure, there\x27s nothing else we can do here
            if (\$result[\x27error\x27]) {
                return \$result;
            }
        }

        \$zipper  = new \\ZipArchive();
        \$archive = \$zipper->open(\$packagePath);

        if (true !== \$archive) {
            \$error = match (\$archive) {
                \\ZipArchive::ER_EXISTS => \x27mautic.core.update.archive_file_exists\x27,
                \\ZipArchive::ER_INCONS, \\ZipArchive::ER_INVAL, \\ZipArchive::ER_MEMORY => \x27mautic.core.update.archive_zip_corrupt\x27,
                \\ZipArchive::ER_NOENT => \x27mautic.core.update.archive_no_such_file\x27,
                \\ZipArchive::ER_NOZIP => \x27mautic.core.update.archive_not_valid_zip\x27,
                default               => \x27mautic.core.update.archive_could_not_open\x27,
            };

            return [
                \x27error\x27   => true,
                \x27message\x27 => \$error,
            ];
        }

        // Extract the archive file now
        \$tempDir = \$this->pathsHelper->getSystemPath(\x27tmp\x27);

        if (!\$zipper->extractTo(\$tempDir)) {
            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.update.archive_failed_to_extract\x27,
            ];
        }

        \$this->installer->install(\$tempDir, \$languageCode)
            ->cleanup();

        \$zipper->close();

        // We can remove the package now
        @unlink(\$packagePath);

        return [
            \x27error\x27   => false,
            \x27message\x27 => \x27mautic.core.language.helper.language.saved.successfully\x27,
        ];
    }

    /**
     * Fetches the list of available languages.
     *
     * @param bool \$overrideCache
     *
     * @return array
     */
    public function fetchLanguages(\$overrideCache = false, \$returnError = true)
    {
        \$overrideFile = \$this->coreParametersHelper->get(\x27language_list_file\x27);
        if (!empty(\$overrideFile) && is_readable(\$overrideFile)) {
            \$overrideData = json_decode(file_get_contents(\$overrideFile), true);
            if (isset(\$overrideData[\x27languages\x27])) {
                return \$overrideData[\x27languages\x27];
            } elseif (isset(\$overrideData[\x27name\x27])) {
                return \$overrideData;
            }

            return [];
        }

        // Check if we have a cache file and try to return cached data if so
        if (!\$overrideCache && is_readable(\$this->cacheFile)) {
            \$cacheData = json_decode(file_get_contents(\$this->cacheFile), true);

            // If we\x27re within the cache time, return the cached data
            if (\$cacheData[\x27checkedTime\x27] > strtotime(\x27-12 hours\x27)) {
                return \$cacheData[\x27languages\x27];
            }
        }

        // Get the language data
        try {
            \$data = \$this->client->get(
                \$this->coreParametersHelper->get(\x27translations_list_url\x27),
                [\\GuzzleHttp\\RequestOptions::TIMEOUT => 10]
            );
            \$manifest  = json_decode(\$data->getBody(), true);
            \$languages = [];

            // translate the manifest (plain array) to a format
            // expected everywhere else inside mautic (locale keyed sorted array)
            foreach (\$manifest[\x27languages\x27] as \$lang) {
                \$languages[\$lang[\x27locale\x27]] = \$lang;
            }
            ksort(\$languages);
        } catch (\\Exception \$exception) {
            // Log the error
            \$this->logger->error(\x27An error occurred while attempting to fetch the language list: \x27.\$exception->getMessage());

            return (!\$returnError)
                ? []
                : [
                    \x27error\x27   => true,
                    \x27message\x27 => \x27mautic.core.language.helper.error.fetching.languages\x27,
                ];
        }

        if (200 != \$data->getStatusCode()) {
            // Log the error
            \$this->logger->error(
                sprintf(
                    \x27An unexpected %1\$s code was returned while attempting to fetch the language.  The message received was: %2\$s\x27,
                    \$data->code,
                    (string) \$data->getBody()
                )
            );

            return (!\$returnError)
                ? []
                : [
                    \x27error\x27   => true,
                    \x27message\x27 => \x27mautic.core.language.helper.error.fetching.languages\x27,
                ];
        }

        // Store to cache
        \$cacheData = [
            \x27checkedTime\x27 => time(),
            \x27languages\x27   => \$languages,
        ];

        file_put_contents(\$this->cacheFile, json_encode(\$cacheData));

        return \$languages;
    }

    /**
     * Fetches a language package from the remote server.
     *
     * @param string \$languageCode
     */
    public function fetchPackage(\$languageCode): array
    {
        // Check if we have a cache file, generate it if not
        if (!is_readable(\$this->cacheFile)) {
            \$this->fetchLanguages();
        }

        if (!is_readable(\$this->cacheFile)) {
            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.language.helper.error.fetching.languages\x27,
            ];
        }

        \$cacheData = json_decode(file_get_contents(\$this->cacheFile), true);

        // Make sure the language actually exists
        if (!isset(\$cacheData[\x27languages\x27][\$languageCode])) {
            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.language.helper.invalid.language\x27,
                \x27vars\x27    => [
                    \x27%language%\x27 => \$languageCode,
                ],
            ];
        }

        \$langUrl = \$this->coreParametersHelper->get(\x27translations_fetch_url\x27).\$languageCode.\x27.zip\x27;

        // GET the update data
        try {
            \$data = \$this->client->get(\$langUrl);
        } catch (\\Exception \$exception) {
            \$this->logger->error(\x27An error occurred while attempting to fetch the package: \x27.\$exception->getMessage());

            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.language.helper.error.fetching.package.exception\x27,
                \x27vars\x27    => [
                    \x27%exception%\x27 => \$exception->getMessage(),
                ],
            ];
        }

        if (\$data->getStatusCode() >= 300 && \$data->getStatusCode() < 400) {
            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.language.helper.error.follow.redirects\x27,
                \x27vars\x27    => [
                    \x27%url%\x27 => \$langUrl,
                ],
            ];
        } elseif (200 != \$data->getStatusCode()) {
            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.language.helper.error.on.language.server.side\x27,
                \x27vars\x27    => [
                    \x27%code%\x27 => \$data->getStatusCode(),
                ],
            ];
        }

        // Set the filesystem target
        \$target = \$this->pathsHelper->getSystemPath(\x27cache\x27).\x27/\x27.\$languageCode.\x27.zip\x27;

        // Write the response to the filesystem
        file_put_contents(\$target, \$data->getBody());

        // Return an array for the sake of consistency
        return [
            \x27error\x27 => false,
        ];
    }

    /**
     * Returns Mautic translation files.
     *
     * @param string[] \$forBundles empty array means all bundles
     *
     * @return array<string,string[]>
     */
    public function getLanguageFiles(array \$forBundles = []): array
    {
        \$files         = [];
        \$mauticBundles = \$this->coreParametersHelper->get(\x27bundles\x27);
        \$pluginBundles = \$this->coreParametersHelper->get(\x27plugin.bundles\x27);

        foreach (array_merge(\$mauticBundles, \$pluginBundles) as \$bundle) {
            // Apply the bundle filter.
            if (!empty(\$forBundles) && !in_array(\$bundle[\x27bundle\x27], \$forBundles)) {
                continue;
            }

            // Parse the namespace into a filepath
            \$translationsDir = \$bundle[\x27directory\x27].\x27/Translations/en_US\x27;

            if (is_dir(\$translationsDir)) {
                \$files[\$bundle[\x27bundle\x27]] = [];

                // Get files within the directory
                \$finder = new Finder();
                \$finder->files()->in(\$translationsDir)->name(\x27*.ini\x27);

                /** @var \\Symfony\\Component\\Finder\\SplFileInfo \$file */
                foreach (\$finder as \$file) {
                    \$files[\$bundle[\x27bundle\x27]][] = \$file->getPathname();
                }

                asort(\$files[\$bundle[\x27bundle\x27]]);
                \$files[\$bundle[\x27bundle\x27]] = array_values(\$files[\$bundle[\x27bundle\x27]]);
            }
        }

        return \$files;
    }

    public function createLanguageFile(string \$filePath, string \$content): void
    {
        \$bundleDir   = dirname(\$filePath, 1);
        \$languageDir = dirname(\$filePath, 2);

        foreach ([\$languageDir, \$bundleDir] as \$dir) {
            if (is_dir(\$dir)) {
                continue;
            }

            if (!mkdir(\$dir)) {
                throw new \\RuntimeException(\$this->translator->trans(\x27mautic.core.command.transifex_error_creating_directory\x27, [\x27%directory%\x27 => \$dir]));
            }
        }

        if (!file_put_contents(\$filePath, \$content)) {
            throw new \\RuntimeException(\$this->translator->trans(\x27mautic.core.command.transifex_error_creating_file\x27, [\x27%file%\x27 => \$filePath]));
        }
    }

    private function loadSupportedLanguages(): void
    {
        // Find available translations
        \$finder = new Finder();
        \$finder
            ->directories()
            ->in(\$this->defaultTranslationsDirectory)
            ->in(\$this->installedTranslationsDirectory)
            ->ignoreDotFiles(true)
            ->depth(\x27== 0\x27);

        foreach (\$finder as \$dir) {
            \$locale = \$dir->getFilename();

            // Check config exists
            \$configFile = \$dir->getRealpath().\x27/config.json\x27;
            if (!file_exists(\$configFile)) {
                continue;
            }

            \$config                            = json_decode(file_get_contents(\$configFile), true);
            \$this->supportedLanguages[\$locale] = (!empty(\$config[\x27name\x27])) ? \$config[\x27name\x27] : \$locale;
        }
    }

    /**
     * @return array<string>
     */
    public function getLanguageChoices(): array
    {
        // Get the list of available languages
        \$languages   = \$this->fetchLanguages(false, false);
        \$choices     = [];

        foreach (\$languages as \$code => \$langData) {
            \$choices[\$langData[\x27name\x27]] = \$code;
        }

        \$choices = array_merge(\$choices, array_flip(\$this->getSupportedLanguages()));

        // Alpha sort the languages by name
        ksort(\$choices, SORT_FLAG_CASE | SORT_NATURAL);

        return \$choices;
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
        return "@bundles/CoreBundle/Helper/LanguageHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/LanguageHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/LanguageHelper.php");
    }
}
