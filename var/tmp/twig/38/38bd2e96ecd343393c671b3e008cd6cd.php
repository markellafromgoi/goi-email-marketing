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

/* @bundles/LeadBundle/Form/Type/FieldType.php */
class __TwigTemplate_b66d22f7e57c311fabd8fa316323b599 extends Template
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

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\EntityRepository;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadFieldRepository;
use Mautic\\LeadBundle\\Field\\Helper\\IndexHelper;
use Mautic\\LeadBundle\\Field\\IdentifierFields;
use Mautic\\LeadBundle\\Field\\SchemaDefinition;
use Mautic\\LeadBundle\\Form\\DataTransformer\\FieldToOrderTransformer;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Symfony\\Bridge\\Doctrine\\Form\\Type\\EntityType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Constraints\\IsFalse;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;

/**
 * @extends AbstractType<LeadField>
 */
class FieldType extends AbstractType
{
    /**
     * @var string[]
     */
    private static array \$fieldsWithNoLengthLimit = [
        \x27textarea\x27,
        \x27html\x27,
    ];

    public function __construct(
        private EntityManagerInterface \$em,
        private Translator \$translator,
        private IdentifierFields \$identifierFields,
        private IndexHelper \$indexHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27lead.field\x27, \$options));

        \$builder->add(
            \x27label\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.lead.field.label\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27, \x27length\x27 => 191],
            ]
        );

        \$disabled = (!empty(\$options[\x27data\x27])) ? \$options[\x27data\x27]->isFixed() : false;

        \$builder->add(
            \x27group\x27,
            ChoiceType::class,
            [
                \x27choices\x27 => [
                    \x27mautic.lead.field.group.core\x27         => \x27core\x27,
                    \x27mautic.lead.field.group.social\x27       => \x27social\x27,
                    \x27mautic.lead.field.group.personal\x27     => \x27personal\x27,
                    \x27mautic.lead.field.group.professional\x27 => \x27professional\x27,
                ],
                \x27attr\x27 => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.lead.field.form.group.help\x27,
                    \x27onchange\x27 => \x27Mautic.updateLeadFieldOrderChoiceList();\x27,
                ],
                \x27expanded\x27    => false,
                \x27multiple\x27    => false,
                \x27label\x27       => \x27mautic.lead.field.group\x27,
                \x27placeholder\x27 => false,
                \x27required\x27    => false,
                \x27disabled\x27    => \$disabled,
            ]
        );

        \$new         = \$options[\x27data\x27]->getId() ? false : true;
        \$type        = \$options[\x27data\x27]->getType();
        \$isIndex     = \$options[\x27data\x27]->isIsIndex();
        \$default     = (empty(\$type)) ? \x27text\x27 : \$type;
        \$fieldHelper = new FormFieldHelper();
        \$fieldHelper->setTranslator(\$this->translator);

        \$builder->add(
            \x27type\x27,
            ChoiceType::class,
            [
                \x27choices\x27     => \$fieldHelper->getChoiceList(),
                \x27expanded\x27    => false,
                \x27multiple\x27    => false,
                \x27label\x27       => \x27mautic.lead.field.type\x27,
                \x27placeholder\x27 => false,
                \x27disabled\x27    => (\$disabled || !\$new),
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27onchange\x27 => \x27Mautic.updateLeadFieldProperties(this.value);\x27,
                ],
                \x27data\x27     => \$default,
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27properties_select_template\x27,
            SortableListType::class,
            [
                \x27mapped\x27          => false,
                \x27label\x27           => \x27mautic.lead.field.form.properties.select\x27,
                \x27option_required\x27 => false,
                \x27with_labels\x27     => true,
            ]
        );

        \$builder->add(
            \x27properties_lookup_template\x27,
            SortableListType::class,
            [
                \x27mapped\x27          => false,
                \x27label\x27           => \x27mautic.lead.field.form.properties.select\x27,
                \x27option_required\x27 => false,
                \x27with_labels\x27     => false,
            ]
        );

        \$listChoices = [
            \x27country\x27       => FormFieldHelper::getCountryChoices(),
            \x27region\x27        => FormFieldHelper::getRegionChoices(),
            \x27timezone\x27      => FormFieldHelper::getTimezonesChoices(),
            \x27locale\x27        => FormFieldHelper::getLocaleChoices(),
            \x27select\x27        => [],
        ];
        foreach (\$listChoices as \$listType => \$choices) {
            \$builder->add(
                \x27default_template_\x27.\$listType,
                ChoiceType::class,
                [
                    \x27choices\x27    => \$choices,
                    \x27label\x27      => \x27mautic.core.defaultvalue\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [\x27class\x27 => \x27form-control not-chosen\x27],
                    \x27required\x27   => false,
                    \x27mapped\x27     => false,
                ]
            );
        }

        \$builder->add(
            \x27default_template_text\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.defaultvalue\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
                \x27mapped\x27     => false,
            ]
        );

        \$builder->add(
            \x27default_template_textarea\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.core.defaultvalue\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
                \x27mapped\x27     => false,
            ]
        );

        \$builder->add(
            \x27default_template_boolean\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27       => \x27mautic.core.defaultvalue\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27    => false,
                \x27mapped\x27      => false,
                \x27data\x27        => 0,
            ]
        );

        \$builder->add(
            \x27properties\x27,
            CollectionType::class,
            [
                \x27required\x27       => false,
                \x27allow_add\x27      => true,
                \x27error_bubbling\x27 => false,
            ]
        );

        \$disableDefaultValue = (!\$new && in_array(\$options[\x27data\x27]->getAlias(), \$this->identifierFields->getFieldList(\$options[\x27data\x27]->getObject())));
        \$builder->add(
            \x27defaultValue\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.defaultvalue\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.lead.field.help.defaultvalue\x27,
                ],
                \x27required\x27    => false,
                \x27disabled\x27    => \$disableDefaultValue,
                \x27constraints\x27 => [
                    new Assert\\Callback([\$this, \x27validateDefaultValue\x27]),
                ],
            ]
        );

        /**
         * @see FormEvents::PRE_SET_DATA
         * Used as as form modifier before trying to set data
         */
        \$formModifier = function (FormEvent \$event) use (\$listChoices, \$type, \$options, \$disableDefaultValue): array {
            \$cleaningRules = [];
            \$form          = \$event->getForm();
            \$data          = \$event->getData();
            \$type          = (is_array(\$data)) ? (\$data[\x27type\x27] ?? \$type) : \$data->getType();
            \$constraints   = [];

            switch (\$type) {
                case \x27select\x27:
                case \x27lookup\x27:
                    \$constraints = new Assert\\Callback([\$this, \x27validateDefaultValue\x27]);
                    // no break
                case \x27multiselect\x27:
                    \$cleaningRules[\x27defaultValue\x27] = \x27raw\x27;

                    if (is_array(\$data)) {
                        \$properties = \$data[\x27properties\x27] ?? [];
                    } else {
                        \$properties = \$data->getProperties();
                    }

                    \$propertiesList[\x27list\x27] = isset(\$properties[\x27list\x27]) && \x27lookup\x27 === \$type ? array_flip(array_filter(\$properties[\x27list\x27])) : \$properties[\x27list\x27];

                    \$form->add(
                        \x27properties\x27,
                        SortableListType::class,
                        [
                            \x27required\x27          => false,
                            \x27label\x27             => \x27mautic.lead.field.form.properties.select\x27,
                            \x27data\x27              => \$propertiesList,
                            \x27with_labels\x27       => (\x27lookup\x27 !== \$type),
                            \x27option_constraint\x27 => [],
                        ]
                    );

                    \$list = isset(\$properties[\x27list\x27]) ? FormFieldHelper::parseList(\$properties[\x27list\x27]) : [];
                    \$form->add(
                        \x27defaultValue\x27,
                        ChoiceType::class,
                        [
                            \x27label\x27       => \x27mautic.core.defaultvalue\x27,
                            \x27label_attr\x27  => [\x27class\x27 => \x27control-label is-chosen\x27],
                            \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                            \x27required\x27    => false,
                            \x27choices\x27     => array_flip(\$list),
                            \x27multiple\x27    => \x27multiselect\x27 === \$type,
                            \x27data\x27        => \x27multiselect\x27 === \$type && is_string(\$options[\x27data\x27]->getDefaultValue()) ? explode(\x27|\x27, \$options[\x27data\x27]->getDefaultValue()) : \$options[\x27data\x27]->getDefaultValue(),
                            \x27disabled\x27    => \$disableDefaultValue,
                            \x27constraints\x27 => \$constraints,
                        ]
                    );
                    break;
                case \x27country\x27:
                case \x27locale\x27:
                case \x27timezone\x27:
                case \x27region\x27:
                    \$form->add(
                        \x27defaultValue\x27,
                        ChoiceType::class,
                        [
                            \x27choices\x27    => \$listChoices[\$type],
                            \x27label\x27      => \x27mautic.core.defaultvalue\x27,
                            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                            \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                            \x27required\x27   => false,
                            \x27disabled\x27   => \$disableDefaultValue,
                        ]
                    );
                    break;
                case \x27boolean\x27:
                    if (is_array(\$data)) {
                        \$value    = \$data[\x27defaultValue\x27] ?? false;
                        \$yesLabel = !empty(\$data[\x27properties\x27][\x27yes\x27]) ? \$data[\x27properties\x27][\x27yes\x27] : \x27mautic.core.form.yes\x27;
                        \$noLabel  = !empty(\$data[\x27properties\x27][\x27no\x27]) ? \$data[\x27properties\x27][\x27no\x27] : \x27mautic.core.form.no\x27;
                    } else {
                        \$value    = \$data->getDefaultValue();
                        \$props    = \$data->getProperties();
                        \$yesLabel = !empty(\$props[\x27yes\x27]) ? \$props[\x27yes\x27] : \x27mautic.core.form.yes\x27;
                        \$noLabel  = !empty(\$props[\x27no\x27]) ? \$props[\x27no\x27] : \x27mautic.core.form.no\x27;
                    }

                    if (\x27\x27 !== \$value && null !== \$value) {
                        \$value = (int) \$value;
                    }

                    \$form->add(
                        \x27defaultValue\x27,
                        YesNoButtonGroupType::class,
                        [
                            \x27label\x27       => \x27mautic.core.defaultvalue\x27,
                            \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                            \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                            \x27required\x27    => false,
                            \x27data\x27        => \$value,
                            \x27no_label\x27    => \$noLabel,
                            \x27yes_label\x27   => \$yesLabel,
                            \x27placeholder\x27 => \x27 x \x27,
                        ]
                    );
                    break;
                case \x27datetime\x27:
                case \x27date\x27:
                case \x27time\x27:
                    \$constraints = [];
                    switch (\$type) {
                        case \x27datetime\x27:
                            \$constraints = [
                                new Assert\\Callback(
                                    function (\$object, ExecutionContextInterface \$context): void {
                                        if (!empty(\$object) && false === \\DateTime::createFromFormat(\x27Y-m-d H:i\x27, \$object)) {
                                            \$context->buildViolation(\x27mautic.lead.datetime.invalid\x27)->addViolation();
                                        }
                                    }
                                ),
                            ];
                            break;
                        case \x27date\x27:
                            \$constraints = [
                                new Assert\\Callback(
                                    function (\$object, ExecutionContextInterface \$context): void {
                                        if (!empty(\$object)) {
                                            \$validator  = \$context->getValidator();
                                            \$violations = \$validator->validate(\$object, new Assert\\Date());

                                            if (count(\$violations) > 0) {
                                                \$context->buildViolation(\x27mautic.lead.date.invalid\x27)->addViolation();
                                            }
                                        }
                                    }
                                ),
                            ];
                            break;
                        case \x27time\x27:
                            \$constraints = [
                                new Assert\\Callback(
                                    function (\$object, ExecutionContextInterface \$context): void {
                                        if (!empty(\$object)) {
                                            \$validator  = \$context->getValidator();
                                            \$violations = \$validator->validate(
                                                \$object,
                                                new Assert\\Regex([\x27pattern\x27 => \x27/(2[0-3]|[01][0-9]):([0-5][0-9])/\x27])
                                            );

                                            if (count(\$violations) > 0) {
                                                \$context->buildViolation(\x27mautic.lead.time.invalid\x27)->addViolation();
                                            }
                                        }
                                    }
                                ),
                            ];
                            break;
                    }

                    \$form->add(
                        \x27defaultValue\x27,
                        TextType::class,
                        [
                            \x27label\x27       => \x27mautic.core.defaultvalue\x27,
                            \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                            \x27attr\x27        => [
                                \x27class\x27       => \x27form-control\x27,
                                \x27data-toggle\x27 => \$type,
                            ],
                            \x27required\x27    => false,
                            \x27constraints\x27 => \$constraints,
                        ]
                    );
                    break;
                case \x27tel\x27:
                case \x27url\x27:
                case \x27email\x27:
                    \$constraints = new Assert\\Callback([\$this, \x27validateDefaultValue\x27]);
                    // no break
                case \x27number\x27:
                    \$form->add(
                        \x27defaultValue\x27,
                        TextType::class,
                        [
                            \x27label\x27      => \x27mautic.core.defaultvalue\x27,
                            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                            \x27attr\x27       => [
                                \x27class\x27 => \x27form-control\x27,
                                \x27type\x27  => \$type,
                            ],
                            \x27required\x27    => false,
                            \x27disabled\x27    => \$disableDefaultValue,
                            \x27constraints\x27 => \$constraints,
                        ]
                    );
                    break;
            }

            if (in_array(\$type, LeadField::TYPES_SUPPORTING_LENGTH)) {
                \$this->addLengthValidationField(\$form);
            }

            return \$cleaningRules;
        };

        \$setupOrderField = function (FormInterface \$form, ?string \$object = null, ?string \$group = null) use (\$builder, \$disabled): void {
            /** @var LeadFieldRepository \$leadFieldRepository */
            \$leadFieldRepository = \$this->em->getRepository(LeadField::class);

            \$options = [
                \x27label\x27         => \x27mautic.core.order.field\x27,
                \x27class\x27         => LeadField::class,
                \x27choice_label\x27  => \x27label\x27,
                \x27label_attr\x27    => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27          => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \$disabled ? \x27mautic.core.order.field.tooltip.disabled\x27 : \x27mautic.core.order.field.tooltip\x27,
                ],
                \x27required\x27        => false,
                \x27auto_initialize\x27 => false,
                \x27disabled\x27        => \$disabled,
            ];
            // There\x27s no need to filter list during FormEvents::PRE_SUBMIT.
            if (\$object && \$group) {
                \$options[\x27query_builder\x27] = fn (EntityRepository \$er) => \$er->createQueryBuilder(\x27f\x27)
                    ->orderBy(\x27f.order\x27, Order::Ascending->value)
                    ->where(\x27f.object = :object\x27)
                    ->setParameter(\x27object\x27, \$object)
                    ->andWhere(\x27f.group = :group\x27)
                    ->setParameter(\x27group\x27, \$group)
                    ->andWhere(\x27f.isFixed = FALSE\x27);
            }

            // get order list
            \$transformer = new FieldToOrderTransformer(\$leadFieldRepository);
            \$form->add(
                \$builder->create(
                    \x27order\x27,
                    EntityType::class,
                    \$options,
                )->addModelTransformer(\$transformer)->getForm()
            );
        };

        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$formModifier, \$setupOrderField): void {
                \$formModifier(\$event);
                /** @var LeadField \$field */
                \$field = \$event->getData();
                \$setupOrderField(\$event->getForm(), \$field->getObject(), \$field->getGroup());
            }
        );

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$formModifier, \$disableDefaultValue, \$setupOrderField): void {
                \$data          = \$event->getData();
                \$cleaningRules = \$formModifier(\$event);
                \$masks         = !empty(\$cleaningRules) ? \$cleaningRules : \x27clean\x27;
                // clean the data
                \$data = InputHelper::_(\$data, \$masks);

                if ((isset(\$data[\x27group\x27]) && \x27social\x27 === \$data[\x27group\x27]) || !empty(\$data[\x27isUniqueIdentifer\x27]) || \$disableDefaultValue) {
                    // Don\x27t allow a default for social or unique identifiers
                    \$data[\x27defaultValue\x27] = null;
                }

                if (isset(\$data[\x27type\x27]) && !in_array(\$data[\x27type\x27], LeadField::TYPES_SUPPORTING_LENGTH)) {
                    \$data[\x27charLengthLimit\x27] = null;
                }

                \$event->setData(\$data);
                \$setupOrderField(\$event->getForm());
            }
        );

        \$builder->add(
            \x27alias\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.alias\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27length\x27  => 25,
                    \x27tooltip\x27 => \x27mautic.lead.field.help.alias\x27,
                ],
                \x27required\x27   => false,
                \x27disabled\x27   => (\$disabled || !\$new),
            ]
        );

        \$attr = [];
        if (\$options[\x27data\x27]->getColumnIsNotCreated()) {
            \$attr = [
                \x27tooltip\x27 => \x27mautic.lead.field.being_created_in_background\x27,
            ];
        }

        if (\$options[\x27data\x27]->getColumnIsNotRemoved()) {
            if (array_key_exists(\x27tooltip\x27, \$attr)) {
                \$attr[\x27tooltip\x27] = \$attr[\x27tooltip\x27].\x27 mautic.lead.field.being_removed_in_background\x27;
            } else {
                \$attr[\x27tooltip\x27] = \x27mautic.lead.field.being_removed_in_background\x27;
            }
        }

        \$builder->add(
            \x27isPublished\x27,
            YesNoButtonGroupType::class,
            [
                \x27disabled\x27 => \$options[\x27data\x27]->disablePublishChange(),
                \x27attr\x27     => \$attr,
                \x27data\x27     => (\x27email\x27 == \$options[\x27data\x27]->getAlias()) ? true : \$options[\x27data\x27]->getIsPublished(),
                \x27label\x27    => \x27mautic.core.form.available\x27,
            ]
        );

        \$builder->add(
            \x27isRequired\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.required\x27,
            ]
        );

        \$builder->add(
            \x27isVisible\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.lead.field.form.isvisible\x27,
            ]
        );

        \$builder->add(
            \x27isShortVisible\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.lead.field.form.isshortvisible\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27         => \x27mautic.lead.field.form.isshortvisible.tooltip\x27,
                    \x27data-disable-on\x27 => \x27{\"leadfield_object\":\"company\"}\x27,
                ],
            ]
        );

        \$builder->add(
            \x27isListable\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.lead.field.form.islistable\x27,
            ]
        );

        \$constraints = [];

        if (false === \$options[\x27data\x27]->isIsindex() && false === \$this->indexHelper->isNewIndexAllowed()) {
            \$constraints[] = new IsFalse([\x27message\x27 => \x27mautic.lead.field.form.index_count.error\x27]);
        }

        \$builder->add(
            \x27isIndex\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.lead.field.indexable\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27yes_label\x27  => \x27mautic.lead.field.indexable.yes\x27,
                \x27no_label\x27   => \x27mautic.lead.field.indexable.no\x27,
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \$this->translator->trans(\x27mautic.lead.field.form.isIndex.tooltip\x27, [\x27%indexCount%\x27 => \$this->indexHelper->getIndexCount(), \x27%maxCount%\x27 => \$this->indexHelper->getMaxCount()]),
                    \x27readonly\x27=> (false === \$isIndex && \$this->indexHelper->getIndexCount() >= \$this->indexHelper->getMaxCount()),
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => \$constraints,
            ]
        );

        \$data = \$options[\x27data\x27]->isUniqueIdentifier();
        \$builder->add(
            \x27isUniqueIdentifer\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.lead.field.form.isuniqueidentifer\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27         => \x27mautic.lead.field.form.isuniqueidentifer.tooltip\x27,
                    \x27onchange\x27        => \x27Mautic.displayUniqueIdentifierWarning(this);\x27,
                ],
                \x27data\x27 => (!empty(\$data)),
            ]
        );

        \$builder->add(
            \x27isPubliclyUpdatable\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.lead.field.form.ispubliclyupdatable\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.lead.field.form.ispubliclyupdatable.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27object\x27,
            ChoiceType::class,
            [
                \x27choices\x27 => [
                    \x27mautic.lead.contact\x27    => \x27lead\x27,
                    \x27mautic.company.company\x27 => \x27company\x27,
                ],
                \x27expanded\x27    => false,
                \x27multiple\x27    => false,
                \x27label\x27       => \x27mautic.lead.field.object\x27,
                \x27placeholder\x27 => false,
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27onchange\x27 => \x27Mautic.updateLeadFieldOrderChoiceList();\x27,
                ],
                \x27required\x27    => false,
                \x27disabled\x27    => (\$disabled || !\$new),
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27        => LeadField::class,
                \x27validation_groups\x27 => function (FormInterface \$form): array {
                    \$data = \$form->getData();
                    \\assert(\$data instanceof LeadField);

                    \$groups = [\x27Default\x27];

                    if (\$data->supportsLength()) {
                        \$groups[] = \x27indexableFieldWithLimits\x27;
                    }

                    return \$groups;
                },
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27leadfield\x27;
    }

    public static function validateDefaultValue(?string \$value, ExecutionContextInterface \$context): void
    {
        if (empty(\$value)) {
            return;
        }

        /** @var LeadField \$field */
        \$field = \$context->getRoot()->getViewData();

        if (in_array(\$field->getType(), self::\$fieldsWithNoLengthLimit)) {
            return;
        }

        \$limit              = \$field->getCharLengthLimit();
        \$defaultValueLength = mb_strlen(\$value);

        if (\$defaultValueLength <= \$limit) {
            return;
        }

        \$translationParameters = [
            \x27%currentLength%\x27           => \$defaultValueLength,
            \x27%defaultValueLengthLimit%\x27 => \$limit,
        ];

        \$context
            ->buildViolation(\x27mautic.lead.defaultValue.maxlengthexceeded\x27, \$translationParameters)
            ->addViolation();
    }

    private function addLengthValidationField(FormInterface \$form): void
    {
        \$typesWithMaxLength = implode(\x27\",\"\x27, LeadField::TYPES_SUPPORTING_LENGTH);

        \$form->add(
            \x27charLengthLimit\x27,
            NumberType::class,
            [
                \x27label\x27       => \x27mautic.lead.field.form.maximum.character.length\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-show-on\x27 => \x27{
                        \"leadfield_type\":[\"\x27.\$typesWithMaxLength.\x27\"]
                     }\x27,
                ],
                \x27constraints\x27 => [
                    new Assert\\NotBlank([\x27groups\x27 => \x27indexableFieldWithLimits\x27]),
                    new Assert\\Range([\x27min\x27 => 1, \x27max\x27 => SchemaDefinition::MAX_VARCHAR_LENGTH, \x27groups\x27 => \x27indexableFieldWithLimits\x27]),
                ],
            ]
        );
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
        return "@bundles/LeadBundle/Form/Type/FieldType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/FieldType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/FieldType.php");
    }
}
