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

/* @bundles/CampaignBundle/Form/Type/CampaignLeadSourceType.php */
class __TwigTemplate_df6bf1087cdd70827f712691467d1107 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class CampaignLeadSourceType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$sourceType    = \$options[\x27data\x27][\x27sourceType\x27];
        \$sourceChoices = \$options[\x27source_choices\x27] ?? [];
        foreach (\$sourceChoices as \$key => \$val) {
            \$sourceChoices[\$key] = \$val.\x27 (\x27.\$key.\x27)\x27;
        }

        switch (\$sourceType) {
            case \x27lists\x27:
                \$builder->add(
                    \x27lists\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27           => array_flip(\$sourceChoices),
                        \x27multiple\x27          => true,
                        \x27label\x27             => \x27mautic.campaign.leadsource.lists\x27,
                        \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27              => [
                            \x27class\x27 => \x27form-control\x27,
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
                break;
            case \x27forms\x27:
                \$builder->add(
                    \x27forms\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27           => array_flip(\$sourceChoices),
                        \x27multiple\x27          => true,
                        \x27label\x27             => \x27mautic.campaign.leadsource.forms\x27,
                        \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27              => [
                            \x27class\x27 => \x27form-control\x27,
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
                break;
            default:
                break;
        }

        \$builder->add(\x27sourceType\x27, HiddenType::class);

        \$builder->add(\x27droppedX\x27, HiddenType::class);

        \$builder->add(\x27droppedY\x27, HiddenType::class);

        \$update = !empty(\$options[\x27data\x27][\$sourceType]);
        if (!empty(\$update)) {
            \$btnValue = \x27mautic.core.form.update\x27;
            \$btnIcon  = \x27ri-edit-line\x27;
        } else {
            \$btnValue = \x27mautic.core.form.add\x27;
            \$btnIcon  = \x27ri-add-line\x27;
        }

        \$builder->add(\x27buttons\x27, FormButtonsType::class, [
            \x27save_text\x27       => \$btnValue,
            \x27save_icon\x27       => \$btnIcon,
            \x27save_onclick\x27    => \x27Mautic.submitCampaignSource(event)\x27,
            \x27apply_text\x27      => false,
            \x27container_class\x27 => \x27bottom-form-buttons\x27,
        ]);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27source_choices\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27campaign_leadsource\x27;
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
        return "@bundles/CampaignBundle/Form/Type/CampaignLeadSourceType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/CampaignLeadSourceType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/CampaignLeadSourceType.php");
    }
}
