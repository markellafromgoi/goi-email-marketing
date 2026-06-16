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

/* @bundles/PageBundle/Form/Type/ConfigType.php */
class __TwigTemplate_037ae9c96e0b7b8b3884a6dcbef5bf87 extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class ConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27cat_in_page_url\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.cat.in.url\x27,
                \x27data\x27  => (bool) \$options[\x27data\x27][\x27cat_in_page_url\x27],
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.page.config.form.cat.in.url.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27google_analytics\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.page.config.form.google.analytics\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27data\x27       => htmlspecialchars_decode((string) \$options[\x27data\x27][\x27google_analytics\x27]),
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.page.config.form.google.analytics.tooltip\x27,
                    \x27rows\x27    => 10,
                ],
                \x27required\x27 => false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27pageconfig\x27;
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
        return "@bundles/PageBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/ConfigType.php");
    }
}
