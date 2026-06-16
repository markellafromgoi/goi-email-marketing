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

/* @bundles/CoreBundle/Twig/Extension/ThemesExtension.php */
class __TwigTemplate_afbf2a5eed7378d5e54f802dc47506af extends Template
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

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

final class ThemesExtension extends AbstractExtension
{
    public function __construct(private CoreParametersHelper \$coreParametersHelper)
    {
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27getTextOnBrandColor\x27, [\$this, \x27getTextOnBrandColor\x27]),
            new TwigFunction(\x27getTextOnBrandHelperColor\x27, [\$this, \x27getTextOnBrandHelperColor\x27]),
            new TwigFunction(\x27getBrandPrimaryColor\x27, [\$this, \x27getBrandPrimaryColor\x27]),
            new TwigFunction(\x27getRoundedCorners\x27, [\$this, \x27getRoundedCorners\x27]),
        ];
    }

    public function getBrandPrimaryColor(): string
    {
        return \$this->coreParametersHelper->get(\x27primary_brand_color\x27, \x27000000\x27);
    }

    public function getTextOnBrandColor(): string
    {
        \$primaryColor = \$this->getBrandPrimaryColor();

        \$r = hexdec(substr(\$primaryColor, 0, 2));
        \$g = hexdec(substr(\$primaryColor, 2, 2));
        \$b = hexdec(substr(\$primaryColor, 4, 2));

        // Calculate perceived brightness
        \$brightness = (\$r * 299 + \$g * 587 + \$b * 114) / 1000;

        // Determine text color based on brightness threshold
        return \$brightness > 125 ? \x27000000\x27 : \x27ffffff\x27;
    }

    public function getTextOnBrandHelperColor(): string
    {
        return \x27000000\x27 === \$this->getTextOnBrandColor() ? \x276d6d6d\x27 : \x27b3b3b3\x27;
    }

    public function getRoundedCorners(string \$size = \x27lg\x27): int
    {
        \$baseRadius = (int) \$this->coreParametersHelper->get(\x27rounded_corners\x27, 0);

        \$radiusMapping = [
            8  => [\x27md\x27 => 4, \x27sm\x27 => 3],
            16 => [\x27md\x27 => 6, \x27sm\x27 => 4],
            32 => [\x27md\x27 => 8, \x27sm\x27 => 5],
        ];

        \$roundedCorners = [
            \x27lg\x27 => \$baseRadius,
            \x27md\x27 => \$radiusMapping[\$baseRadius][\x27md\x27] ?? 0,
            \x27sm\x27 => \$radiusMapping[\$baseRadius][\x27sm\x27] ?? 0,
        ];

        return \$roundedCorners[\$size] ?? 0;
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
        return "@bundles/CoreBundle/Twig/Extension/ThemesExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/ThemesExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/ThemesExtension.php");
    }
}
