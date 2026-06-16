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

/* @bundles/DynamicContentBundle/Form/Type/DynamicContentSendType.php */
class __TwigTemplate_06148784edc846fd29d56b5566b042d5 extends Template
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

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ButtonType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class DynamicContentSendType extends AbstractType
{
    public function __construct(
        protected RouterInterface \$router,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27dynamicContent\x27,
            DynamicContentListType::class,
            [
                \x27label\x27      => \x27mautic.dynamicContent.send.selectDynamicContents\x27,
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

        if (!empty(\$options[\x27update_select\x27])) {
            \$windowUrl = \$this->router->generate(
                \x27mautic_dynamicContent_action\x27,
                [
                    \x27objectAction\x27 => \x27new\x27,
                    \x27contentOnly\x27  => 1,
                    \x27updateSelect\x27 => \$options[\x27update_select\x27],
                ]
            );

            \$builder->add(
                \x27newDynamicContentButton\x27,
                ButtonType::class,
                [
                    \x27label\x27 => \x27mautic.dynamicContent.send.new.dynamicContent\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27btn btn-primary btn-nospin\x27,
                        \x27onclick\x27 => \x27Mautic.loadNewWindow({
                            \"windowUrl\": \"\x27.\$windowUrl.\x27\"
                        })\x27,
                        \x27icon\x27 => \x27ri-add-line\x27,
                    ],
                ]
            );

            \$dynamicContent = is_array(\$options[\x27data\x27]) && array_key_exists(\x27dynamicContent\x27, \$options[\x27data\x27]) ? \$options[\x27data\x27][\x27dynamicContent\x27]
                : null;

            // create button edit notification
            \$windowUrlEdit = \$this->router->generate(
                \x27mautic_dynamicContent_action\x27,
                [
                    \x27objectAction\x27 => \x27edit\x27,
                    \x27objectId\x27     => \x27dynamicContentId\x27,
                    \x27contentOnly\x27  => 1,
                    \x27updateSelect\x27 => \$options[\x27update_select\x27],
                ]
            );

            \$builder->add(
                \x27editDynamicContentButton\x27,
                ButtonType::class,
                [
                    \x27label\x27 => \x27mautic.dynamicContent.send.edit.dynamicContent\x27,
                    \x27attr\x27  => [
                        \x27class\x27    => \x27btn btn-primary btn-nospin\x27,
                        \x27onclick\x27  => \x27Mautic.loadNewWindow(Mautic.standardDynamicContentUrl({\"windowUrl\": \"\x27.\$windowUrlEdit.\x27\"}))\x27,
                        \x27disabled\x27 => !isset(\$dynamicContent),
                        \x27icon\x27     => \x27ri-edit-line\x27,
                    ],
                ]
            );
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefined([\x27update_select\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27dwcsend_list\x27;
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
        return "@bundles/DynamicContentBundle/Form/Type/DynamicContentSendType.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Form/Type/DynamicContentSendType.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Form/Type/DynamicContentSendType.php");
    }
}
