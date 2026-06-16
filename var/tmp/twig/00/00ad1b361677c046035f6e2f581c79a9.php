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

/* @bundles/CoreBundle/Twig/Extension/AssetExtension.php */
class __TwigTemplate_dcf7330ae6775901d46c70f7ce039a38 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class AssetExtension extends AbstractExtension
{
    public function __construct(
        protected AssetsHelper \$assetsHelper,
    ) {
    }

    /**
     * @see Twig_Extension::getFunctions()
     */
    public function getFunctions()
    {
        return [
            new TwigFunction(\x27outputScripts\x27, [\$this, \x27outputScripts\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27includeScript\x27, [\$this, \x27includeScript\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27includeStylesheet\x27, [\$this, \x27includeStylesheet\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27outputHeadDeclarations\x27, [\$this, \x27outputHeadDeclarations\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27getAssetUrl\x27, [\$this, \x27getAssetUrl\x27], [\x27is_safe\x27 => [\x27html\x27]]),
            new TwigFunction(\x27getOverridableUrl\x27, [\$this, \x27getOverridableUrl\x27], [\x27is_safe\x27 => [\x27html\x27]]),
            new TwigFunction(\x27addAssetScript\x27, [\$this, \x27addScript\x27], [\x27is_safe\x27 => [\x27html\x27]]),
            new TwigFunction(\x27outputStyles\x27, [\$this, \x27outputStyles\x27], [\x27is_safe\x27 => [\x27html\x27]]),
            new TwigFunction(\x27outputSystemScripts\x27, [\$this, \x27outputSystemScripts\x27], [\x27is_safe\x27 => [\x27html\x27]]),
            new TwigFunction(\x27outputSystemStylesheets\x27, [\$this, \x27outputSystemStylesheets\x27], [\x27is_safe\x27 => [\x27html\x27]]),
            new TwigFunction(\x27assetsGetImagesPath\x27, [\$this, \x27getImagesPath\x27]),
            new TwigFunction(\x27assetsGetPrefix\x27, [\$this, \x27getAssetPrefix\x27]),
            new TwigFunction(\x27assetAddScriptDeclaration\x27, [\$this, \x27addScriptDeclaration\x27]),
            new TwigFunction(\x27assetAddCustomDeclaration\x27, [\$this, \x27addCustomDeclaration\x27]),
            new TwigFunction(\x27assetGetCountryFlag\x27, [\$this, \x27getCountryFlag\x27]),
            new TwigFunction(\x27assetGetBaseUrl\x27, [\$this, \x27getBaseUrl\x27], [\x27is_safe\x27 => [\x27html\x27]]),
            new TwigFunction(\x27assetMakeLinks\x27, [\$this, \x27makeLinks\x27], [\x27is_safe\x27 => [\x27html\x27]]),
        ];
    }

    public function getName(): string
    {
        return \x27coreasset\x27;
    }

    public function outputSystemStylesheets(): string
    {
        ob_start();

        \$this->assetsHelper->outputSystemStylesheets();

        return ob_get_clean();
    }

    /**
     * Loads an addon JS script file.
     */
    public function includeScript(string \$assetFilePath, string \$onLoadCallback = \x27\x27, string \$alreadyLoadedCallback = \x27\x27): string
    {
        return \$this->assetsHelper->includeScript(\$assetFilePath, \$onLoadCallback, \$alreadyLoadedCallback);
    }

    public function includeStylesheet(string \$assetFilePath): string
    {
        return \$this->assetsHelper->includeStylesheet(\$assetFilePath);
    }

    /**
     * @param bool \$includeEditor
     */
    public function outputSystemScripts(\$includeEditor = false): string
    {
        ob_start();

        \$this->assetsHelper->outputSystemScripts(\$includeEditor);

        return ob_get_clean();
    }

    public function outputScripts(string \$name): string
    {
        ob_start();

        \$this->assetsHelper->outputScripts(\$name);

        return ob_get_clean();
    }

    public function outputStyles(): string
    {
        ob_start();

        \$this->assetsHelper->outputStyles();

        return ob_get_clean();
    }

    public function outputHeadDeclarations(): string
    {
        ob_start();

        \$this->assetsHelper->outputHeadDeclarations();

        return ob_get_clean();
    }

    public function addScript(string \$script, string \$location = \x27head\x27, bool \$async = false, ?string \$name = null): AssetsHelper
    {
        return \$this->assetsHelper->addScript(\$script, \$location, \$async, \$name);
    }

    /**
     * @param string|null \$packageName
     * @param string|null \$version
     * @param bool        \$absolute
     * @param bool        \$ignorePrefix
     */
    public function getAssetUrl(string \$path, \$packageName = null, \$version = null, \$absolute = false, \$ignorePrefix = false): string
    {
        return \$this->assetsHelper->getUrl(\$path, \$packageName, \$version, \$absolute, \$ignorePrefix);
    }

    /**
     * @param string     \$path
     * @param bool|false \$absolute
     */
    public function getOverridableUrl(\$path, \$absolute = false): string
    {
        return \$this->assetsHelper->getOverridableUrl(\$path, \$absolute);
    }

    public function getImagesPath(): string
    {
        return \$this->assetsHelper->getImagesPath();
    }

    public function getAssetPrefix(bool \$includeEndingslash = false): string
    {
        return \$this->assetsHelper->getAssetPrefix(\$includeEndingslash);
    }

    public function addScriptDeclaration(string \$script, string \$location = \x27head\x27): string
    {
        \$this->assetsHelper->addScriptDeclaration(\$script, \$location);

        return \x27\x27;
    }

    public function addCustomDeclaration(string \$script, string \$location): string
    {
        \$this->assetsHelper->addCustomDeclaration(\$script, \$location);

        return \x27\x27;
    }

    /**
     * @see Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper::getCountryFlag
     */
    public function getCountryFlag(string \$country, bool \$urlOnly = true, string \$class = \x27\x27): string
    {
        return \$this->assetsHelper->getCountryFlag(\$country, \$urlOnly, \$class);
    }

    public function getBaseUrl(): string
    {
        return (string) \$this->assetsHelper->getBaseUrl();
    }

    /**
     * @param array<string> \$protocols
     * @param array<mixed>  \$attributes
     */
    public function makeLinks(string \$text, array \$protocols = [\x27http\x27, \x27mail\x27], array \$attributes = []): string
    {
        return \$this->assetsHelper->makeLinks(\$text, \$protocols, \$attributes);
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
        return "@bundles/CoreBundle/Twig/Extension/AssetExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/AssetExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/AssetExtension.php");
    }
}
