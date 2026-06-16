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

/* @bundles/AssetBundle/Form/Type/ConfigType.php */
class __TwigTemplate_760cbd690f7cf08dd72f725bb60f3e46 extends Template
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

namespace Mautic\\AssetBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\DataTransformer\\ArrayStringTransformer;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class ConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27upload_dir\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.asset.config.form.upload.dir\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.asset.config.form.upload.dir.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank([
                        \x27message\x27 => \x27mautic.core.value.required\x27,
                    ]),
                ],
            ]
        );

        \$builder->add(
            \x27max_size\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.asset.config.form.max.size\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.asset.config.form.max.size.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank([
                        \x27message\x27 => \x27mautic.core.value.required\x27,
                    ]),
                ],
            ]
        );

        \$arrayStringTransformer = new ArrayStringTransformer();
        \$builder->add(
            \$builder->create(
                \x27allowed_extensions\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.asset.config.form.allowed.extensions\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.asset.config.form.allowed.extensions.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            )->addViewTransformer(\$arrayStringTransformer)
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27assetconfig\x27;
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
        return "@bundles/AssetBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/AssetBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/AssetBundle/Form/Type/ConfigType.php");
    }
}
