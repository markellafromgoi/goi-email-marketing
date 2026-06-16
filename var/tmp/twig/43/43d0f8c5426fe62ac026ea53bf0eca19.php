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

/* @bundles/CampaignBundle/Form/Type/CampaignEventJumpToEventType.php */
class __TwigTemplate_ddbbc8556806a41fa60e390ca835f3d1 extends Template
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

namespace Mautic\\CampaignBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventJumpToEventType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$jumpProps = \$builder->getData();
        \$selected  = \$jumpProps[\x27jumpToEvent\x27] ?? null;

        \$builder->add(
            \x27jumpToEvent\x27,
            ChoiceType::class,
            [
                \x27choices\x27    => [],
                \x27multiple\x27   => false,
                \x27label\x27      => \x27mautic.campaign.form.jump_to_event\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27                => \x27form-control\x27,
                    \x27data-onload-callback\x27 => \x27updateJumpToEventOptions\x27,
                    \x27data-selected\x27        => \$selected,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        // Allows additional values (new events) to be selected before persisting
        \$builder->get(\x27jumpToEvent\x27)->resetViewTransformers();
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_jump_to_event\x27;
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
        return "@bundles/CampaignBundle/Form/Type/CampaignEventJumpToEventType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/CampaignEventJumpToEventType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/CampaignEventJumpToEventType.php");
    }
}
