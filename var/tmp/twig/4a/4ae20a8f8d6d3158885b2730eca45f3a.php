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

/* @bundles/CoreBundle/Form/Type/ConfigThemeType.php */
class __TwigTemplate_b0ae2b7d430962057f89dbfc3acadfb4 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\DataTransformer\\ArrayStringTransformer;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class ConfigThemeType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27brand_name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.brand_name\x27,
                \x27label_attr\x27 => [
                    \x27class\x27 => \x27control-label\x27,
                ],
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.brand_name.tooltip\x27,
                ],
                \x27required\x27 => false,
                \x27data\x27     => \$options[\x27data\x27][\x27brand_name\x27] ?? \x27\x27,
            ]
        );

        \$builder->add(
            \x27primary_brand_color\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.primary_brand_color\x27,
                \x27label_attr\x27 => [
                    \x27class\x27 => \x27control-label\x27,
                ],
                \x27attr\x27  => [
                    \x27class\x27        => \x27form-control minicolors-input\x27,
                    \x27tooltip\x27      => \x27mautic.core.config.form.primary_brand_color.tooltip\x27,
                    \x27data-toggle\x27  => \x27color\x27,
                    \x27autocomplete\x27 => \x27false\x27,
                    \x27size\x27         => \x277\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27theme\x27,
            ThemeListType::class,
            [
                \x27label\x27 => \x27mautic.core.config.form.theme\x27,
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.theme.tooltip\x27,
                ],
            ]
        );

        // Accent
        \$builder->add(
            \x27accent\x27,
            HiddenType::class,
            [
                \x27label\x27      => \x27mautic.user.preferences.accent\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        // Rounded corners
        \$builder->add(
            \x27rounded_corners\x27,
            HiddenType::class,
            [
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \$builder->create(
                \x27theme_import_allowed_extensions\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.core.config.form.theme.import.allowed.extensions\x27,
                    \x27label_attr\x27 => [
                        \x27class\x27 => \x27control-label\x27,
                    ],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27required\x27   => false,
                ]
            )->addViewTransformer(new ArrayStringTransformer())
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27themeconfig\x27;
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
        return "@bundles/CoreBundle/Form/Type/ConfigThemeType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/ConfigThemeType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/ConfigThemeType.php");
    }
}
