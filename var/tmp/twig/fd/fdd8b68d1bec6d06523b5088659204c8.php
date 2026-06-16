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

/* @bundles/CoreBundle/Twig/Helper/AssetsHelper.php */
class __TwigTemplate_11433ed9b47a24da9b2c1304e077c677 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Helper;

use Mautic\\CoreBundle\\Helper\\AssetGenerationHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\InstallBundle\\Install\\InstallService;
use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Helper\\BuilderIntegrationsHelper;
use Symfony\\Component\\Asset\\Packages;

final class AssetsHelper
{
    /**
     * Used for Mautic app.
     */
    public const CONTEXT_APP = \x27app\x27;

    /**
     * Used within the content iframe when building content with a theme.
     */
    public const CONTEXT_BUILDER = \x27builder\x27;

    private ?AssetGenerationHelper \$assetHelper = null;

    private string \$context = self::CONTEXT_APP;

    /**
     * @var array<mixed, mixed>
     */
    private array \$assets = [
        self::CONTEXT_APP => [],
    ];

    private ?string \$version = null;

    /**
     * @var string
     */
    private \$siteUrl;

    private ?PathsHelper \$pathsHelper = null;

    private BuilderIntegrationsHelper \$builderIntegrationsHelper;

    private InstallService \$installService;

    public function __construct(
        private Packages \$packages,
    ) {
    }

    /**
     * Gets asset prefix.
     *
     * @param bool \$includeEndingSlash
     *
     * @return string
     */
    public function getAssetPrefix(\$includeEndingSlash = false)
    {
        \$prefix = \$this->pathsHelper->getSystemPath(\x27asset_prefix\x27);
        if (!empty(\$prefix)) {
            if (\$includeEndingSlash && !str_ends_with(\$prefix, \x27/\x27)) {
                \$prefix .= \x27/\x27;
            } elseif (!\$includeEndingSlash && str_ends_with(\$prefix, \x27/\x27)) {
                \$prefix = substr(\$prefix, 0, -1);
            }
        }

        return \$prefix;
    }

    public function getImagesPath(bool \$absolute = false): string
    {
        return \$this->pathsHelper->getSystemPath(\x27images\x27, \$absolute);
    }

    /**
     * Returns the path to an asset that may be overridden in the media folder.
     *
     * This function is meant for assets that may be overridden in the media folder.
     * This could be logo\x27s, country flags, ...
     * So to be able to override an asset, it has to exist in the assets folder.
     *
     * @param string     \$path
     * @param bool|false \$absolute
     *
     * @return string|bool
     */
    public function getOverridableUrl(\$path, \$absolute = false)
    {
        \$mediaPath  = \$this->pathsHelper->getSystemPath(\x27media\x27, false);
        \$assetsPath = \$this->pathsHelper->getSystemPath(\x27assets\x27, false);

        if (!file_exists(\$this->pathsHelper->getAssetsPath().DIRECTORY_SEPARATOR.\$path)) {
            return false;
        }

        if (file_exists(\$this->pathsHelper->getMediaPath().DIRECTORY_SEPARATOR.\$path)) {
            \$path = \$mediaPath.DIRECTORY_SEPARATOR.\$path;
        } else {
            \$path = \$assetsPath.DIRECTORY_SEPARATOR.\$path;
        }

        return \$this->getUrl(\$path, null, null, \$absolute);
    }

    /**
     * Set asset url path.
     *
     * @param string      \$path
     * @param string|null \$packageName
     * @param string|null \$version
     * @param bool|false  \$absolute
     * @param bool|false  \$ignorePrefix
     */
    public function getUrl(\$path, \$packageName = null, \$version = null, \$absolute = false, \$ignorePrefix = false): string
    {
        // if we have http in the url it is absolute and we can just return it
        if (str_starts_with(\$path, \x27http\x27)) {
            return \$path;
        }

        // otherwise build the complete path
        if (!\$ignorePrefix) {
            \$assetPrefix = \$this->getAssetPrefix(!str_starts_with(\$path, \x27/\x27));
            \$path        = \$assetPrefix.\$path;
        }

        \$path = \$this->appendVersion(\$path, \$version);
        \$url  = \$this->packages->getUrl(\$path, \$packageName);

        if (\$absolute) {
            \$url = \$this->getBaseUrl().\x27/\x27.\$path;
        }

        return \$url;
    }

    /**
     * Get base URL.
     *
     * @return string
     */
    public function getBaseUrl()
    {
        return \$this->siteUrl;
    }

    /**
     * Define the context for which the assets will be injected and/or retrieved.
     *
     * If changing the context from app, it\x27s important to reset the context back to app after
     * injecting/fetching assets for a different context.
     *
     * @param string \$context
     *
     * @return \$this
     */
    public function setContext(\$context = self::CONTEXT_APP)
    {
        \$this->context = \$context;
        if (!isset(\$this->assets[\$context])) {
            \$this->assets[\$context] = [];
        }

        return \$this;
    }

    /**
     * Adds a JS script to the template.
     *
     * @param string|array<string, string> \$script
     * @param string                       \$location
     * @param bool                         \$async
     * @param string                       \$name
     *
     * @return \$this
     */
    public function addScript(\$script, \$location = \x27head\x27, \$async = false, \$name = null)
    {
        \$assets     = &\$this->assets[\$this->context];
        \$addScripts = function (\$s) use (\$location, &\$assets, \$async, \$name): void {
            \$name = \$name ?: \x27script_\x27.hash(\x27sha1\x27, uniqid((string) mt_rand()));

            if (\x27head\x27 == \$location) {
                // special place for these so that declarations and scripts can be mingled
                \$assets[\x27headDeclarations\x27][\$name] = [\x27script\x27 => [\$s, \$async]];
            } else {
                if (!isset(\$assets[\x27scripts\x27][\$location])) {
                    \$assets[\x27scripts\x27][\$location] = [];
                }

                if (!in_array(\$s, \$assets[\x27scripts\x27][\$location])) {
                    \$assets[\x27scripts\x27][\$location][\$name] = [\$s, \$async];
                }
            }
        };

        if (is_array(\$script)) {
            foreach (\$script as \$s) {
                \$addScripts(\$s);
            }
        } else {
            \$addScripts(\$script);
        }

        return \$this;
    }

    /**
     * Adds JS script declarations to the template.
     *
     * @param string \$script
     * @param string \$location
     *
     * @return \$this
     */
    public function addScriptDeclaration(\$script, \$location = \x27head\x27)
    {
        if (\x27head\x27 == \$location) {
            // special place for these so that declarations and scripts can be mingled
            \$this->assets[\$this->context][\x27headDeclarations\x27][] = [\x27declaration\x27 => \$script];
        } else {
            if (!isset(\$this->assets[\$this->context][\x27scriptDeclarations\x27][\$location])) {
                \$this->assets[\$this->context][\x27scriptDeclarations\x27][\$location] = [];
            }

            if (!in_array(\$script, \$this->assets[\$this->context][\x27scriptDeclarations\x27][\$location])) {
                \$this->assets[\$this->context][\x27scriptDeclarations\x27][\$location][] = \$script;
            }
        }

        return \$this;
    }

    /**
     * Adds a stylesheet to be loaded in the template header.
     *
     * @param string|array<string, string> \$stylesheet
     *
     * @return \$this
     */
    public function addStylesheet(\$stylesheet)
    {
        \$addSheet = function (\$s): void {
            if (!isset(\$this->assets[\$this->context][\x27stylesheets\x27])) {
                \$this->assets[\$this->context][\x27stylesheets\x27] = [];
            }

            if (!in_array(\$s, \$this->assets[\$this->context][\x27stylesheets\x27])) {
                \$this->assets[\$this->context][\x27stylesheets\x27][] = \$s;
            }
        };

        if (is_array(\$stylesheet)) {
            foreach (\$stylesheet as \$s) {
                \$addSheet(\$s);
            }
        } else {
            \$addSheet(\$stylesheet);
        }

        return \$this;
    }

    /**
     * Add style tag to the header.
     *
     * @param string \$styles
     *
     * @return \$this
     */
    public function addStyleDeclaration(\$styles)
    {
        if (!isset(\$this->assets[\$this->context][\x27styleDeclarations\x27])) {
            \$this->assets[\$this->context][\x27styleDeclarations\x27] = [];
        }

        if (!in_array(\$styles, \$this->assets[\$this->context][\x27styleDeclarations\x27])) {
            \$this->assets[\$this->context][\x27styleDeclarations\x27][] = \$styles;
        }

        return \$this;
    }

    /**
     * Adds a custom declaration to <head />.
     *
     * @param string \$declaration
     * @param string \$location
     *
     * @return \$this
     */
    public function addCustomDeclaration(\$declaration, \$location = \x27head\x27)
    {
        if (\x27head\x27 == \$location) {
            \$this->assets[\$this->context][\x27headDeclarations\x27][] = [\x27custom\x27 => \$declaration];
        } else {
            if (!isset(\$this->assets[\$this->context][\x27customDeclarations\x27][\$location])) {
                \$this->assets[\$this->context][\x27customDeclarations\x27][\$location] = [];
            }

            if (!in_array(\$declaration, \$this->assets[\$this->context][\x27customDeclarations\x27][\$location])) {
                \$this->assets[\$this->context][\x27customDeclarations\x27][\$location][] = \$declaration;
            }
        }

        return \$this;
    }

    /**
     * Outputs the stylesheets and style declarations.
     */
    public function outputStyles(): void
    {
        echo \$this->getStyles();
    }

    /**
     * Outputs the stylesheets and style declarations.
     */
    public function getStyles(): string
    {
        \$styles = \x27\x27;
        if (isset(\$this->assets[\$this->context][\x27stylesheets\x27])) {
            foreach (array_reverse(\$this->assets[\$this->context][\x27stylesheets\x27]) as \$s) {
                \$styles .= \x27<link rel=\"stylesheet\" href=\"\x27.\$this->getUrl(\$s).\x27\" data-source=\"mautic\" />\x27.\"\\n\";
            }
        }

        if (isset(\$this->assets[\$this->context][\x27styleDeclarations\x27])) {
            \$styles .= \"<style data-source=\\\"mautic\\\">\\n\";
            foreach (array_reverse(\$this->assets[\$this->context][\x27styleDeclarations\x27]) as \$d) {
                \$styles .= \"\$d\\n\";
            }
            \$styles .= \"</style>\\n\";
        }

        return \$styles;
    }

    /**
     * Outputs the script files and declarations.
     *
     * @param string \$location
     */
    public function outputScripts(\$location): void
    {
        if (isset(\$this->assets[\$this->context][\x27scripts\x27][\$location])) {
            foreach (array_reverse(\$this->assets[\$this->context][\x27scripts\x27][\$location]) as \$s) {
                [\$script, \$async] = \$s;
                echo \x27<script src=\"\x27.\$this->getUrl(\$script).\x27\"\x27.(\$async ? \x27 async\x27 : \x27\x27).\x27 data-source=\"mautic\"></script>\x27.\"\\n\";
            }
        }

        if (isset(\$this->assets[\$this->context][\x27scriptDeclarations\x27][\$location])) {
            echo \"<script data-source=\\\"mautic\\\">\\n\";
            foreach (array_reverse(\$this->assets[\$this->context][\x27scriptDeclarations\x27][\$location]) as \$d) {
                echo \"\$d\\n\";
            }
            echo \"</script>\\n\";
        }

        if (isset(\$this->assets[\$this->context][\x27customDeclarations\x27][\$location])) {
            foreach (array_reverse(\$this->assets[\$this->context][\x27customDeclarations\x27][\$location]) as \$d) {
                echo \"\$d\\n\";
            }
        }
    }

    /**
     * Output head scripts, stylesheets, and custom declarations.
     */
    public function outputHeadDeclarations(): void
    {
        echo \$this->getHeadDeclarations();
    }

    /**
     * Returns head scripts, stylesheets, and custom declarations.
     */
    public function getHeadDeclarations(): string
    {
        \$headOutput = \$this->getStyles();
        if (!empty(\$this->assets[\$this->context][\x27headDeclarations\x27])) {
            \$scriptOpen = false;

            foreach (\$this->assets[\$this->context][\x27headDeclarations\x27] as \$declaration) {
                \$type   = key(\$declaration);
                \$output = \$declaration[\$type];

                switch (\$type) {
                    case \x27script\x27:
                        if (\$scriptOpen) {
                            \$headOutput .= \"\\n</script>\";
                            \$scriptOpen = false;
                        }
                        [\$script, \$async] = \$output;

                        \$headOutput .= \"\\n\".\x27<script src=\"\x27.\$this->getUrl(\$script).\x27\"\x27.(\$async ? \x27 async\x27 : \x27\x27).\x27 data-source=\"mautic\"></script>\x27;
                        break;
                    case \x27custom\x27:
                    case \x27declaration\x27:
                        if (\x27custom\x27 == \$type && \$scriptOpen) {
                            \$headOutput .= \"\\n</script>\";
                            \$scriptOpen = false;
                        } elseif (\x27declaration\x27 == \$type && !\$scriptOpen) {
                            \$headOutput .= \"\\n<script data-source=\\\"mautic\\\">\";
                            \$scriptOpen = true;
                        }
                        \$headOutput .= \"\\n\$output\";
                        break;
                }
            }
            if (\$scriptOpen) {
                \$headOutput .= \"\\n</script>\\n\\n\";
            }
        }

        return \$headOutput;
    }

    /**
     * Output system stylesheets.
     */
    public function outputSystemStylesheets(): void
    {
        \$assets = \$this->assetHelper->getAssets();

        if (isset(\$assets[\x27css\x27])) {
            foreach (\$assets[\x27css\x27] as \$url) {
                echo \x27<link rel=\"stylesheet\" href=\"\x27.\$this->getUrl(\$url).\x27\" data-source=\"mautic\" />\x27.\"\\n\";
            }
        }
    }

    /**
     * Output system scripts.
     *
     * @param bool|false \$includeEditor
     */
    public function outputSystemScripts(\$includeEditor = false): void
    {
        \$assets = \$this->assetHelper->getAssets();

        if (\$includeEditor) {
            \$assets[\x27js\x27] = array_merge(\$assets[\x27js\x27], \$this->getCKEditorScripts());
        }

        if (isset(\$assets[\x27js\x27])) {
            foreach (\$assets[\x27js\x27] as \$url) {
                echo \x27<script src=\"\x27.\$this->getUrl(\$url).\x27\" data-source=\"mautic\"></script>\x27.\"\\n\";
            }
        }

        if (\$this->installService->checkIfInstalled()) {
            /**
             * We want to enable JS consumers to simply query Mautic.getActiveBuilderName() so they can add logic based on the active builder.
             * The \$builderName variable is passed to the template so we can get that info on the JS-side.
             */
            try {
                \$builder     = \$this->builderIntegrationsHelper->getBuilder(\x27email\x27);
                \$builderName = \$builder->getName();
            } catch (IntegrationNotFoundException) {
                // Assume legacy builder
                \$builderName = \x27legacy\x27;
            }

            echo \x27<script>Mautic.getActiveBuilderName = function() { return \\\x27\x27.\$builderName.\x27\\\x27; }</script>\x27.\"\\n\";
        }
    }

    /**
     * Fetch system scripts.
     *
     * @param bool \$render        If true, a string will be returned of rendered script for header
     * @param bool \$includeEditor
     *
     * @return array<string, string>|string
     */
    public function getSystemScripts(\$render = false, \$includeEditor = false)
    {
        \$assets = \$this->assetHelper->getAssets();

        if (\$includeEditor) {
            \$assets[\x27js\x27] = array_merge(\$assets[\x27js\x27], \$this->getCKEditorScripts());
        }

        if (\$render) {
            \$js = \x27\x27;
            if (isset(\$assets[\x27js\x27])) {
                foreach (\$assets[\x27js\x27] as \$url) {
                    \$js .= \x27<script src=\"\x27.\$this->getUrl(\$url).\x27\" data-source=\"mautic\"></script>\x27.\"\\n\";
                }
            }

            return \$js;
        }

        return \$assets[\x27js\x27];
    }

    /**
     * Load CKEditor JS source files.
     *
     * @return array<string>
     */
    private function getCKEditorScripts(): array
    {
        \$base    = \x27media/libraries/ckeditor/\x27;

        return [
            \$base.\x27ckeditor.js?v\x27.\$this->version,
        ];
    }

    /**
     * Loads an addon script.
     *
     * @param string \$assetFilePath         The path to the file location. Can use full path or relative to mautic web root
     * @param string \$onLoadCallback        Mautic namespaced function to call for the script onload
     * @param string \$alreadyLoadedCallback Mautic namespaced function to call if the script has already been loaded
     */
    public function includeScript(\$assetFilePath, \$onLoadCallback = \x27\x27, \$alreadyLoadedCallback = \x27\x27): string
    {
        return \x27<script async=\"async\" type=\"text/javascript\" data-source=\"mautic\">Mautic.loadScript(\\\x27\x27.\$this->getUrl(\$assetFilePath).\"\x27, \x27\$onLoadCallback\x27, \x27\$alreadyLoadedCallback\x27);</script>\";
    }

    /**
     * Include stylesheet.
     *
     * @param string \$assetFilePath the path to the file location. Can use full path or relative to mautic web root
     */
    public function includeStylesheet(\$assetFilePath): string
    {
        return \x27<script async=\"async\" type=\"text/javascript\" data-source=\"mautic\">Mautic.loadStylesheet(\\\x27\x27.\$this->getUrl(\$assetFilePath).\x27\\\x27);</script>\x27;
    }

    /**
     * Turn all URLs in clickable links.
     *
     * @param string                \$text
     * @param array<string>         \$protocols  http/https, ftp, mail, twitter
     * @param array<string, string> \$attributes
     *
     * @return string|string[]|null
     */
    public function makeLinks(\$text, \$protocols = [\x27http\x27, \x27mail\x27], array \$attributes = []): string|array|null
    {
        // clear tags in text
        \$text = InputHelper::url(\$text, false, \$protocols);

        // Link attributes
        \$attr = \x27\x27;
        foreach (\$attributes as \$key => \$val) {
            \$attr = \x27 \x27.\$key.\x27=\"\x27.htmlentities(\$val).\x27\"\x27;
        }

        \$links = [];

        // Extract existing links and tags
        \$text = preg_replace_callback(\x27~(<a .*?>.*?</a>|<.*?>)~i\x27, function (\$match) use (&\$links): string {
            return \x27<\x27.array_push(\$links, \$match[1]).\x27>\x27;
        }, \$text);

        // Extract text links for each protocol
        foreach ((array) \$protocols as \$protocol) {
            \$text = match (\$protocol) {
                \x27http\x27, \x27https\x27 => preg_replace_callback(\x27~(?:(https?)://([^\\s<]+)|(www\\.[^\\s<]+?\\.[^\\s<]+))(?<![\\.,:])~i\x27, function (\$match) use (\$protocol, &\$links, \$attr): string {
                    if (\$match[1]) {
                        \$protocol = \$match[1];
                    }
                    \$link = \$this->escape(\$match[2] ?: \$match[3]);

                    return \x27<\x27.array_push(\$links, \"<a \$attr href=\\\"\$protocol://\$link\\\">\$link</a>\").\x27>\x27;
                }, \$text),
                \x27mail\x27 => preg_replace_callback(\x27~([^\\s<]+?@[^\\s<]+?\\.[^\\s<]+)(?<![\\.,:])~\x27, function (\$match) use (&\$links, \$attr): string {
                    \$match[1] = \$this->escape(\$match[1]);

                    return \x27<\x27.array_push(\$links, \"<a \$attr href=\\\"mailto:{\$match[1]}\\\">{\$match[1]}</a>\").\x27>\x27;
                }, \$text),
                \x27twitter\x27 => preg_replace_callback(\x27~(?<!\\w)[@#](\\w++)~\x27, function (\$match) use (&\$links, \$attr): string {
                    \$match[0] = \$this->escape(\$match[0]);
                    \$match[1] = \$this->escape(\$match[1]);

                    return \x27<\x27.array_push(\$links, \"<a \$attr href=\\\"https://twitter.com/\".(\x27@\x27 == \$match[0][0] ? \x27\x27 : \x27search/%23\x27).\$match[1].\"\\\">{\$match[0]}</a>\").\x27>\x27;
                }, \$text),
                default => preg_replace_callback(\x27~\x27.preg_quote(\$protocol, \x27~\x27).\x27://([^\\s<]+?)(?<![\\.,:])~i\x27, function (\$match) use (\$protocol, &\$links, \$attr): string {
                    \$match[1] = \$this->escape(\$match[1]);

                    return \x27<\x27.array_push(\$links, \"<a \$attr href=\\\"\$protocol://{\$match[1]}\\\">{\$match[1]}</a>\").\x27>\x27;
                }, \$text),
            };
        }

        // Insert all link
        return preg_replace_callback(\x27/<(\\d+)>/\x27, function (\$match) use (&\$links): string {
            return \$links[(int) \$match[1] - 1];
        }, \$text);
    }

    /**
     * Returns only first \$charCount chars of the \$text and adds \"...\" if it is shortened.
     *
     * @param string \$text
     * @param int    \$charCount
     *
     * @return string
     */
    public function shortenText(\$text, \$charCount = null)
    {
        if (\$charCount && strlen(\$text) > \$charCount) {
            return mb_substr(\$text, 0, \$charCount, \x27utf-8\x27).\x27...\x27;
        }

        return \$text;
    }

    /**
     * @param string    \$country
     * @param bool|true \$urlOnly
     * @param string    \$class
     *
     * @return string
     */
    public function getCountryFlag(\$country, \$urlOnly = true, \$class = \x27\x27)
    {
        \$country  = ucwords(iconv(\x27UTF-8\x27, \x27ASCII//TRANSLIT\x27, str_replace(\x27 \x27, \x27-\x27, \$country)));
        \$flagImg  = (string) \$this->getOverridableUrl(\x27images/flags/\x27.\$country.\x27.png\x27);

        if (\$urlOnly) {
            return \$flagImg;
        }

        return \x27<img src=\"\x27.\$flagImg.\x27\" class=\"\x27.\$class.\x27\" />\x27;
    }

    /**
     * Clear all the assets.
     */
    public function clear(): void
    {
        \$this->assets = [];
    }

    public function getName(): string
    {
        return \x27assets\x27;
    }

    public function setAssetHelper(AssetGenerationHelper \$helper): void
    {
        \$this->assetHelper = \$helper;
    }

    /**
     * @param ?string \$siteUrl can be null on installation
     */
    public function setSiteUrl(\$siteUrl): void
    {
        if (\$siteUrl && str_ends_with(\$siteUrl, \x27/\x27)) {
            \$siteUrl = substr(\$siteUrl, 0, -1);
        }

        \$this->siteUrl = \$siteUrl;
    }

    public function setPathsHelper(PathsHelper \$pathsHelper): void
    {
        \$this->pathsHelper = \$pathsHelper;
    }

    /**
     * @param string     \$secretKey
     * @param string|int \$version
     */
    public function setVersion(\$secretKey, \$version): void
    {
        \$this->version = substr(hash(\x27sha1\x27, \$secretKey.\$version), 0, 8);
    }

    public function setBuilderIntegrationsHelper(BuilderIntegrationsHelper \$builderIntegrationsHelper): void
    {
        \$this->builderIntegrationsHelper = \$builderIntegrationsHelper;
    }

    public function setInstallService(InstallService \$installService): void
    {
        \$this->installService = \$installService;
    }

    private function escape(string \$string): string
    {
        return htmlspecialchars(\$string, ENT_QUOTES | ENT_SUBSTITUTE, \x27UTF-8\x27, false);
    }

    /**
     * Appends the version to the path if is not present.
     */
    private function appendVersion(string \$path, ?string \$version = null): string
    {
        \$version = \$version ?: \$this->version;

        if (!\$version) {
            // no version is set
            return \$path;
        }

        \$versionArgument   = \x27v\x27.\$version;
        \$querySeparator    = \x27?\x27;
        \$argumentSeparator = \x27&amp;\x27;
        \$query             = explode(\$querySeparator, \$path)[1] ?? \x27\x27;
        parse_str(str_replace(\$argumentSeparator, \x27&\x27, \$query), \$arguments);

        if (isset(\$arguments[\$versionArgument])) {
            // path already contains the version
            return \$path;
        }

        return rtrim(\$path, \$querySeparator).(\$query ? \$argumentSeparator : \$querySeparator).\$versionArgument;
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
        return "@bundles/CoreBundle/Twig/Helper/AssetsHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/AssetsHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/AssetsHelper.php");
    }
}
