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

/* @bundles/DynamicContentBundle/Form/Type/DynamicContentDecisionType.php */
class __TwigTemplate_e40d933b2789a5ce64fc6a98cb08329c extends Template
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

namespace Mautic\\DynamicContentBundle\\Form\\Type;

use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

class DynamicContentDecisionType extends DynamicContentSendType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27dwc_slot_name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.dynamicContent.send.slot_name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.dynamicContent.send.slot_name.tooltip\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank([\x27message\x27 => \x27mautic.core.value.required\x27]),
                ],
            ]
        );

        parent::buildForm(\$builder, \$options);

        \$builder->add(
            \x27dynamicContent\x27,
            DynamicContentListType::class,
            [
                \x27label\x27      => \x27mautic.dynamicContent.send.selectDynamicContents.default\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.dynamicContent.choose.dynamicContents\x27,
                    \x27onchange\x27 => \x27Mautic.disabledDynamicContentAction()\x27,
                ],
                \x27where\x27       => \x27e.isCampaignBased = 1\x27, // do not show dwc with filters
                \x27multiple\x27    => false,
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank([\x27message\x27 => \x27mautic.core.value.required\x27]),
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27dwcdecision_list\x27;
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
        return "@bundles/DynamicContentBundle/Form/Type/DynamicContentDecisionType.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Form/Type/DynamicContentDecisionType.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Form/Type/DynamicContentDecisionType.php");
    }
}
