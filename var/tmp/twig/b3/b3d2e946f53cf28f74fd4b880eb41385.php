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

/* @bundles/UserBundle/Form/Type/UserPreferencesType.php */
class __TwigTemplate_7245172649d0f425f3220c28002e2c7f extends Template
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

namespace Mautic\\UserBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class UserPreferencesType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        // Theme
        \$builder->add(
            \x27theme\x27,
            HiddenType::class,
            [
                \x27label\x27      => \x27mautic.user.preferences.theme\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        // Reduce Transparency
        \$builder->add(
            \x27reduce_transparency\x27,
            HiddenType::class,
            [
                \x27label\x27      => \x27mautic.user.preferences.reduce_transparency\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
            ]
        );

        // Reduce Motion
        \$builder->add(
            \x27reduce_motion\x27,
            HiddenType::class,
            [
                \x27label\x27      => \x27mautic.user.preferences.reduce_motion\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
            ]
        );

        // Contrast Borders
        \$builder->add(
            \x27contrast_borders\x27,
            HiddenType::class,
            [
                \x27label\x27      => \x27mautic.user.preferences.contrast_borders\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
            ]
        );

        // Enable Underlines
        \$builder->add(
            \x27enable_underlines\x27,
            HiddenType::class,
            [
                \x27label\x27      => \x27mautic.user.preferences.enable_underlines\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
            ]
        );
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
        return "@bundles/UserBundle/Form/Type/UserPreferencesType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/UserPreferencesType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/UserPreferencesType.php");
    }
}
