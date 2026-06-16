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

/* @bundles/CoreBundle/Twig/Helper/ThemeHelper.php */
class __TwigTemplate_f4e7bfc27ae5f445e810b054bc140195 extends Template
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

use Mautic\\CoreBundle\\Exception\\BadConfigurationException;
use Mautic\\CoreBundle\\Exception\\FileNotFoundException;
use Mautic\\CoreBundle\\Helper\\PathsHelper;

/**
 * final class ThemeHelper.
 */
final class ThemeHelper
{
    private string \$themeDir;

    private string \$themePath;

    /**
     * @var mixed
     */
    private \$config;

    /**
     * @param string \$theme
     *
     * @throws BadConfigurationException
     * @throws FileNotFoundException
     */
    public function __construct(
        PathsHelper \$pathsHelper,
        private \$theme,
    ) {
        \$this->themeDir  = \$pathsHelper->getSystemPath(\x27themes\x27).\x27/\x27.\$this->theme;
        \$this->themePath = \$pathsHelper->getSystemPath(\x27themes_root\x27).\x27/\x27.\$this->themeDir;

        // check to make sure the theme exists
        if (!file_exists(\$this->themePath)) {
            throw new FileNotFoundException(\$this->theme.\x27 not found!\x27);
        }

        // get the config
        if (file_exists(\$this->themePath.\x27/config.json\x27)) {
            \$this->config = json_decode(file_get_contents(\$this->themePath.\x27/config.json\x27), true);
        } else {
            throw new BadConfigurationException(\$this->theme.\x27 is missing a required config file\x27);
        }

        if (!isset(\$this->config[\x27name\x27])) {
            throw new BadConfigurationException(\$this->theme.\x27 does not have a valid config file\x27);
        }
    }

    /**
     * Return  name of the template.
     *
     * @return mixed
     */
    public function getName()
    {
        return \$this->config[\x27name\x27];
    }

    /**
     * Returns the theme folder name.
     *
     * @return string
     */
    public function getTheme()
    {
        return \$this->theme;
    }

    /**
     * Get the theme\x27s config.
     *
     * @return mixed
     */
    public function getConfig()
    {
        return \$this->config;
    }

    /**
     * Returns path to this theme.
     *
     * @param bool \$relative
     */
    public function getThemePath(\$relative = false): string
    {
        return (\$relative) ? \$this->themeDir : \$this->themePath;
    }

    /**
     * Returns template.
     *
     * @param string \$code
     *
     * @return bool|string
     */
    public function getErrorPageTemplate(\$code)
    {
        \$errorPage = \$this->getThemePath().\"/error_{\$code}.html.twig\";
        if (file_exists(\$errorPage)) {
            return \"@themes/{\$this->theme}/error_{\$code}.html.twig\";
        }

        return false;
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
        return "@bundles/CoreBundle/Twig/Helper/ThemeHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/ThemeHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/ThemeHelper.php");
    }
}
