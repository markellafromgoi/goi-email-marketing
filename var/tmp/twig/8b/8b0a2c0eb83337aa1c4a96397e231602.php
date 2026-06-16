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

/* @bundles/AssetBundle/Form/Type/FormSubmitActionDownloadFileType.php */
class __TwigTemplate_a23da9300fa0aa597590f158ccf07ca8 extends Template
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

use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class FormSubmitActionDownloadFileType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27asset\x27,
            AssetListType::class,
            [
                \x27expanded\x27    => false,
                \x27multiple\x27    => false,
                \x27label\x27       => \x27mautic.asset.form.submit.assets\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27 => \x27mautic.asset.form.submit.latest.category\x27,
                \x27required\x27    => false,
                \x27attr\x27        => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.asset.form.submit.assets_descr\x27,
                ],
            ]
        );

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27label\x27         => \x27mautic.asset.form.submit.latest.category\x27,
                \x27label_attr\x27    => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27   => false,
                \x27required\x27      => false,
                \x27bundle\x27        => \x27asset\x27,
                \x27return_entity\x27 => false,
                \x27attr\x27          => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \x27mautic.asset.form.submit.latest.category_descr\x27,
                    \x27data-show-on\x27 => \x27{\"formaction_properties_asset\":\"\"}\x27,
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27asset_submitaction_downloadfile\x27;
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
        return "@bundles/AssetBundle/Form/Type/FormSubmitActionDownloadFileType.php";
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
        return new Source("", "@bundles/AssetBundle/Form/Type/FormSubmitActionDownloadFileType.php", "/var/www/html/mautic/app/bundles/AssetBundle/Form/Type/FormSubmitActionDownloadFileType.php");
    }
}
