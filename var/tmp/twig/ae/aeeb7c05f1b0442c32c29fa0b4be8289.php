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

/* @bundles/LeadBundle/Form/Type/CampaignEventLeadFieldValueType.php */
class __TwigTemplate_a3dafac6ae6dba4068a39e5213614585 extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\CallbackTransformer;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventLeadFieldValueType extends AbstractType
{
    public function __construct(
        protected Translator \$translator,
        protected LeadModel \$leadModel,
        protected FieldModel \$fieldModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27field\x27,
            LeadFieldsType::class,
            [
                \x27label\x27                 => \x27mautic.lead.campaign.event.field\x27,
                \x27label_attr\x27            => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27              => false,
                \x27with_company_fields\x27   => true,
                \x27with_tags\x27             => true,
                \x27with_utm\x27              => true,
                \x27placeholder\x27           => \x27mautic.core.select\x27,
                \x27attr\x27                  => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.lead.campaign.event.field_descr\x27,
                    \x27onchange\x27 => \x27Mautic.updateLeadFieldValues(this)\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.core.value.required\x27]
                    ),
                ],
            ]
        );

        // function to add \x27template\x27 choice field dynamically
        \$func = function (FormEvent \$e): void {
            \$data = \$e->getData();
            \$form = \$e->getForm();

            \$fieldValues = null;
            \$fieldType   = null;
            \$choiceAttr  = [];
            \$operator    = \x27=\x27;

            if (isset(\$data[\x27field\x27])) {
                \$field    = \$this->fieldModel->getRepository()->findOneBy([\x27alias\x27 => \$data[\x27field\x27]]);
                \$operator = \$data[\x27operator\x27];

                if (\$field) {
                    \$properties = \$field->getProperties();
                    \$fieldType  = \$field->getType();
                    if (!empty(\$properties[\x27list\x27])) {
                        // Lookup/Select options
                        \$fieldValues = FormFieldHelper::parseList(\$properties[\x27list\x27]);
                    } elseif (!empty(\$properties) && \x27boolean\x27 == \$fieldType) {
                        // Boolean options
                        \$fieldValues = [
                            0 => \$properties[\x27no\x27],
                            1 => \$properties[\x27yes\x27],
                        ];
                    } else {
                        switch (\$fieldType) {
                            case \x27country\x27:
                                \$fieldValues = FormFieldHelper::getCountryChoices();
                                break;
                            case \x27region\x27:
                                \$fieldValues = ArrayHelper::flatten(FormFieldHelper::getRegionChoices());
                                break;
                            case \x27timezone\x27:
                                \$fieldValues = ArrayHelper::flatten(FormFieldHelper::getTimezonesChoices());
                                break;
                            case \x27locale\x27:
                                // Locales are flipped. And yes, we will flip the array again below.
                                \$fieldValues = array_flip(FormFieldHelper::getLocaleChoices());
                                break;
                            case \x27date\x27:
                            case \x27datetime\x27:
                                if (\x27date\x27 === \$operator) {
                                    \$fieldHelper = new FormFieldHelper();
                                    \$fieldHelper->setTranslator(\$this->translator);
                                    \$fieldValues = \$fieldHelper->getDateChoices();
                                    \$customText  = \$this->translator->trans(\x27mautic.campaign.event.timed.choice.custom\x27);
                                    \$customValue = (empty(\$data[\x27value\x27]) || isset(\$fieldValues[\$data[\x27value\x27]])) ? \x27custom\x27 : \$data[\x27value\x27];
                                    \$fieldValues = array_merge(
                                        [
                                            \$customValue => \$customText,
                                        ],
                                        \$fieldValues
                                    );

                                    \$choiceAttr = function (\$value, \$key, \$index) use (\$customValue): array {
                                        if (\$customValue === \$value) {
                                            return [\x27data-custom\x27 => 1];
                                        }

                                        return [];
                                    };
                                }
                                break;
                            case \x27boolean\x27:
                            case \x27lookup\x27:
                            case \x27select\x27:
                            case \x27radio\x27:
                                if (!empty(\$properties)) {
                                    \$fieldValues = \$properties;
                                }
                        }
                    }
                }
            }

            \$supportsValue   = !in_array(\$operator, [\x27empty\x27, \x27!empty\x27]);
            \$supportsChoices = !in_array(\$operator, [\x27empty\x27, \x27!empty\x27, \x27regexp\x27, \x27!regexp\x27]);

            // Display selectbox for a field with choices, textbox for others
            if (!empty(\$fieldValues) && \$supportsChoices) {
                \$isMultiple   = in_array(\$operator, [OperatorOptions::INCLUDING_ANY, OperatorOptions::EXCLUDING_ANY]);
                \$value        = \$isMultiple && !is_array(\$data[\x27value\x27]) ? [\$data[\x27value\x27]] : \$data[\x27value\x27];
                \$innerBuilder = \$form->getConfig()->getFormFactory()->createNamedBuilder(\x27value\x27, ChoiceType::class, null, [
                    \x27choices\x27    => array_flip(\$fieldValues),
                    \x27label\x27      => \x27mautic.form.field.form.value\x27,
                    \x27multiple\x27   => \$isMultiple,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27onchange\x27             => \x27Mautic.updateLeadFieldValueOptions(this)\x27,
                        \x27data-toggle\x27          => \$fieldType,
                        \x27data-onload-callback\x27 => \x27updateLeadFieldValueOptions\x27,
                    ],
                    \x27choice_attr\x27 => \$choiceAttr,
                    \x27required\x27    => true,
                    \x27constraints\x27 => [
                        new NotBlank(
                            [\x27message\x27 => \x27mautic.core.value.required\x27]
                        ),
                    ],
                    \x27auto_initialize\x27 => false,
                    \x27data\x27            => \$value,
                ]);

                \$transform = function (\$value) use (\$isMultiple) {
                    if (\$isMultiple) {
                        return !is_array(\$value) ? (array) \$value : \$value;
                    }

                    return is_array(\$value) ? reset(\$value) : \$value;
                };
                \$innerBuilder->addModelTransformer(new CallbackTransformer(\$transform, \$transform));

                \$form->add(\$innerBuilder->getForm());
            } else {
                \$attr = [
                    \x27class\x27                => \x27form-control\x27,
                    \x27data-toggle\x27          => \$fieldType,
                    \x27data-onload-callback\x27 => \x27updateLeadFieldValueOptions\x27,
                ];

                if (!\$supportsValue) {
                    \$attr[\x27disabled\x27] = \x27disabled\x27;
                }

                \$form->add(
                    \x27value\x27,
                    TextType::class,
                    [
                        \x27label\x27       => \x27mautic.form.field.form.value\x27,
                        \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27        => \$attr,
                        \x27constraints\x27 => (\$supportsValue) ? [
                            new NotBlank(
                                [\x27message\x27 => \x27mautic.core.value.required\x27]
                            ),
                        ] : [],
                    ]
                );
            }

            \$form->add(
                \x27operator\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => \$this->leadModel->getOperatorsForFieldType(null == \$fieldType ? \x27default\x27 : \$fieldType, [\x27date\x27]),
                    \x27label\x27             => \x27mautic.lead.lead.submitaction.operator\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27              => [
                        \x27onchange\x27 => \x27Mautic.updateLeadFieldValues(this)\x27,
                    ],
                ]
            );
        };

        // Register the function above as EventListener on PreSet and PreBind
        \$builder->addEventListener(FormEvents::PRE_SET_DATA, \$func);
        \$builder->addEventListener(FormEvents::PRE_SUBMIT, \$func);
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_lead_field_value\x27;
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
        return "@bundles/LeadBundle/Form/Type/CampaignEventLeadFieldValueType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CampaignEventLeadFieldValueType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CampaignEventLeadFieldValueType.php");
    }
}
