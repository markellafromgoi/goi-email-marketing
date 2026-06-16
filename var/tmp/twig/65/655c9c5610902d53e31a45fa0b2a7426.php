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

/* @bundles/CoreBundle/Twig/Extension/ThemeExtension.php */
class __TwigTemplate_b2de44cee3024ae52f13969fa5cd0e9c extends Template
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

use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class ThemeExtension extends AbstractExtension
{
    public function __construct(
        private ThemeHelper \$themeHelper,
        private TranslatorInterface \$translator,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction(\x27getThemeName\x27, [\$this, \x27getThemeName\x27]),
        ];
    }

    /**
     * Get the theme display name for the specified theme.
     */
    public function getThemeName(string \$theme = \x27current\x27): string
    {
        // Special case for Code Mode
        if (\x27mautic_code_mode\x27 === \$theme) {
            return \$this->translator->trans(\x27mautic.core.code.mode\x27);
        }

        \$themeConfig = \$this->themeHelper->getTheme(\$theme)->getConfig();

        return \$themeConfig[\x27name\x27] ?? \$theme;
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
        return "@bundles/CoreBundle/Twig/Extension/ThemeExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/ThemeExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/ThemeExtension.php");
    }
}
