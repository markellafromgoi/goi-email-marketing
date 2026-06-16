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

/* @bundles/FormBundle/Form/Type/CampaignEventFormFieldValueType.php */
class __TwigTemplate_3950401230f33f66b9884bc440a265a7 extends Template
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

namespace Mautic\\FormBundle\\Form\\Type;

use Mautic\\FormBundle\\Model\\FormModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventFormFieldValueType extends AbstractType
{
    public function __construct(
        private FormModel \$model,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27form\x27,
            FormListType::class,
            [
                \x27label\x27       => \x27mautic.form.campaign.event.forms\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27    => false,
                \x27placeholder\x27 => \x27mautic.core.select\x27,
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.form.campaign.event.forms_descr\x27,
                    \x27onchange\x27 => \x27Mautic.updateFormFields(this)\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.core.value.required\x27]
                    ),
                ],
            ]
        );

        \$operators = \$this->model->getFilterExpressionFunctions();
        \$choices   = [];

        foreach (\$operators as \$key => \$operator) {
            \$choices[\$operator[\x27label\x27]] = \$key;
        }

        \$builder->add(
            \x27operator\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => \$choices,
            ]
        );

        // function to add \x27template\x27 choice field dynamically
        \$func = function (FormEvent \$e): void {
            \$data    = \$e->getData();
            \$form    = \$e->getForm();
            \$fields  = [];
            \$options = [];

            if (\$form->has(\x27field\x27)) {
                \$form->remove(\x27field\x27);
            }

            if (empty(\$data[\x27form\x27])) {
                \$fields[\x27Select form first\x27] = 0;
            } else {
                \$formEntity = \$this->model->getEntity(\$data[\x27form\x27]);
                \$formFields = \$formEntity->getFields();

                foreach (\$formFields as \$field) {
                    if (\x27button\x27 != \$field->getType()) {
                        \$fields[\$field->getLabel()]  = \$field->getAlias();
                        \$options[\$field->getAlias()] = [];
                        \$properties                  = \$field->getProperties();
                        \$list                        = [];
                        if (!empty(\$properties[\x27list\x27][\x27list\x27])) {
                            \$list = \$properties[\x27list\x27][\x27list\x27];
                        } elseif (!empty(\$properties[\x27optionlist\x27][\x27list\x27])) {
                            \$list = \$properties[\x27optionlist\x27][\x27list\x27];
                        }

                        if (!empty(\$list)) {
                            \$options[\$field->getAlias()] = [];
                            foreach (\$list as \$option) {
                                if (is_array(\$option) && isset(\$option[\x27value\x27]) && isset(\$option[\x27label\x27])) {
                                    // The select box needs values to be [value] => label format so make sure we have that style then put it in
                                    \$options[\$field->getAlias()][\$option[\x27value\x27]] = \$option[\x27label\x27];
                                } elseif (is_array(\$option)) {
                                    foreach (\$option as \$opt) {
                                        \$options[\$field->getAlias()][\$opt] = \$opt;
                                    }
                                } elseif (!is_array(\$option)) {
                                    // Kept here for BC
                                    \$options[\$field->getAlias()][\$option] = \$option;
                                }
                            }
                        }
                    }
                }
            }

            \$form->add(
                \x27field\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => \$fields,
                    \x27attr\x27              => [
                        \x27onchange\x27           => \x27Mautic.updateFormFieldValues(this)\x27,
                        \x27data-field-options\x27 => json_encode(\$options),
                    ],
                    \x27required\x27    => true,
                    \x27constraints\x27 => [
                        new NotBlank(
                            [\x27message\x27 => \x27mautic.core.value.required\x27]
                        ),
                    ],
                ]
            );

            // Display selectbox for a field with choices, textbox for others
            if (empty(\$data[\x27field\x27]) || empty(\$options[\$data[\x27field\x27]])) {
                \$form->add(
                    \x27value\x27,
                    TextType::class,
                    [
                        \x27label\x27      => \x27mautic.form.field.form.value\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [
                            \x27class\x27 => \x27form-control\x27,
                        ],
                        \x27required\x27    => true,
                        \x27constraints\x27 => [
                            new NotBlank(
                                [\x27message\x27 => \x27mautic.core.value.required\x27]
                            ),
                        ],
                    ]
                );
            } else {
                \$form->add(
                    \x27value\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27    => array_flip(\$options[\$data[\x27field\x27]]),
                        \x27label\x27      => \x27mautic.form.field.form.value\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [
                            \x27class\x27 => \x27form-control not-chosen\x27,
                        ],
                        \x27required\x27    => true,
                        \x27constraints\x27 => [
                            new NotBlank(
                                [\x27message\x27 => \x27mautic.core.value.required\x27]
                            ),
                        ],
                    ]
                );
            }
        };

        // Register the function above as EventListener on PreSet and PreBind
        \$builder->addEventListener(FormEvents::PRE_SET_DATA, \$func);
        \$builder->addEventListener(FormEvents::PRE_SUBMIT, \$func);
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_form_field_value\x27;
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
        return "@bundles/FormBundle/Form/Type/CampaignEventFormFieldValueType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/CampaignEventFormFieldValueType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/CampaignEventFormFieldValueType.php");
    }
}
