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

/* @bundles/FormBundle/Form/Type/FieldType.php */
class __TwigTemplate_4b0c5b565e361581d20b4096cacda317 extends Template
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

use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\FormBundle\\Collector\\AlreadyMappedFieldCollectorInterface;
use Mautic\\FormBundle\\Collector\\FieldCollectorInterface;
use Mautic\\FormBundle\\Collector\\ObjectCollectorInterface;
use Mautic\\FormBundle\\Exception\\FieldNotFoundException;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class FieldType extends AbstractType
{
    use FormFieldTrait;

    public function __construct(
        private TranslatorInterface \$translator,
        private ObjectCollectorInterface \$objectCollector,
        private FieldCollectorInterface \$fieldCollector,
        private AlreadyMappedFieldCollectorInterface \$mappedFieldCollector,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        // Populate settings
        \$cleanMasks = [
            \x27labelAttributes\x27     => \x27string\x27,
            \x27inputAttributes\x27     => \x27string\x27,
            \x27containerAttributes\x27 => \x27string\x27,
            \x27label\x27               => \x27strict_html\x27,
            \x27helpMessage\x27         => \x27strict_html\x27,
        ];

        \$addHelpMessage         =
        \$addShowLabel           =
        \$allowCustomAlias       =
        \$addDefaultValue        =
        \$addLabelAttributes     =
        \$addInputAttributes     =
        \$addContainerAttributes =
        \$addMappedFieldList     =
        \$addSaveResult          =
        \$addBehaviorFields      =
        \$addIsRequired          =
        \$addFieldWidth          = true;

        if (!empty(\$options[\x27customParameters\x27])) {
            \$type = \x27custom\x27;

            \$customParams    = \$options[\x27customParameters\x27];
            \$formTypeOptions = [
                \x27required\x27 => false,
                \x27label\x27    => false,
            ];
            if (!empty(\$customParams[\x27formTypeOptions\x27])) {
                \$formTypeOptions = array_merge(\$formTypeOptions, \$customParams[\x27formTypeOptions\x27]);
            }

            \$addFields = [
                \x27labelText\x27,
                \x27addHelpMessage\x27,
                \x27addShowLabel\x27,
                \x27labelText\x27,
                \x27addDefaultValue\x27,
                \x27addLabelAttributes\x27,
                \x27labelAttributesText\x27,
                \x27addInputAttributes\x27,
                \x27inputAttributesText\x27,
                \x27addContainerAttributes\x27,
                \x27containerAttributesText\x27,
                \x27addMappedFieldList\x27,
                \x27addSaveResult\x27,
                \x27addBehaviorFields\x27,
                \x27addIsRequired\x27,
                \x27addFieldWidth\x27,
                \x27addHtml\x27,
            ];

            foreach (\$addFields as \$f) {
                if (isset(\$customParams[\x27builderOptions\x27][\$f])) {
                    \${\$f} = (bool) \$customParams[\x27builderOptions\x27][\$f];
                }
            }
        } else {
            \$type = \$options[\x27data\x27][\x27type\x27];
            switch (\$type) {
                case \x27freetext\x27:
                    \$addHelpMessage      = \$addDefaultValue      = \$addIsRequired      = \$addMappedFieldList      = \$addSaveResult      = \$addBehaviorFields      = false;
                    \$labelText           = \x27mautic.form.field.form.header\x27;
                    \$showLabelText       = \x27mautic.form.field.form.showheader\x27;
                    \$inputAttributesText = \x27mautic.form.field.form.freetext_attributes\x27;
                    \$labelAttributesText = \x27mautic.form.field.form.header_attributes\x27;

                    // Allow html
                    \$cleanMasks[\x27properties\x27] = \x27html\x27;
                    break;
                case \x27freehtml\x27:
                    \$addHelpMessage      = \$addDefaultValue      = \$addIsRequired      = \$addMappedFieldList      = \$addSaveResult      = \$addBehaviorFields      = false;
                    \$labelText           = \x27mautic.form.field.form.header\x27;
                    \$showLabelText       = \x27mautic.form.field.form.showheader\x27;
                    \$inputAttributesText = \x27mautic.form.field.form.freehtml_attributes\x27;
                    \$labelAttributesText = \x27mautic.form.field.form.header_attributes\x27;
                    // Allow html
                    \$cleanMasks[\x27properties\x27] = \x27html\x27;
                    break;
                case \x27button\x27:
                    \$addHelpMessage = \$addShowLabel = \$addDefaultValue = \$addLabelAttributes = \$addIsRequired = \$addMappedFieldList = \$addSaveResult = \$addBehaviorFields = false;
                    break;
                case \x27hidden\x27:
                    \$addHelpMessage = \$addShowLabel = \$addLabelAttributes = \$addIsRequired = \$addFieldWidth = false;
                    break;
                case \x27captcha\x27:
                    \$addShowLabel = \$addIsRequired = \$addDefaultValue = \$addMappedFieldList = \$addSaveResult = \$addBehaviorFields = false;
                    break;
                case \x27pagebreak\x27:
                    \$addShowLabel = \$allowCustomAlias = \$addHelpMessage = \$addIsRequired = \$addDefaultValue = \$addMappedFieldList = \$addSaveResult = \$addBehaviorFields = \$addFieldWidth = false;
                    break;
                case \x27select\x27:
                    \$cleanMasks[\x27properties\x27][\x27list\x27][\x27list\x27][\x27label\x27] = \x27strict_html\x27;
                    break;
                case \x27checkboxgrp\x27:
                case \x27radiogrp\x27:
                    \$cleanMasks[\x27properties\x27][\x27optionlist\x27][\x27list\x27][\x27label\x27] = \x27strict_html\x27;
                    break;
                case \x27file\x27:
                    \$addShowLabel = \$addDefaultValue = \$addBehaviorFields = false;
                    break;
                case \x27slider\x27:
                    \$addIsRequired = false;
                    break;
            }
        }

        // disable progressing profiling  for conditional fields
        if (!empty(\$options[\x27data\x27][\x27parent\x27])) {
            \$addBehaviorFields = false;
            \$builder->add(
                \x27conditions\x27,
                FormFieldConditionType::class,
                [
                    \x27label\x27      => false,
                    \x27data\x27       => \$options[\x27data\x27][\x27conditions\x27] ?? [],
                    \x27formId\x27     => \$options[\x27data\x27][\x27formId\x27],
                    \x27parent\x27     => \$options[\x27data\x27][\x27parent\x27] ?? null,
                ]
            );
        }

        \$builder->add(
            \x27parent\x27,
            HiddenType::class,
            [
                \x27label\x27=> false,
            ]
        );

        \$builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent \$event): void {
            \$data = \$event->getData();

            if (!is_array(\$data)) {
                return;
            }

            \$isNew      = empty(\$data[\x27id\x27]) || (is_string(\$data[\x27id\x27]) && str_contains(\$data[\x27id\x27], \x27new\x27));
            \$hasNoLabel = empty(\$data[\x27label\x27]);
            \$type       = \$data[\x27type\x27] ?? null;

            if (\$isNew && \$hasNoLabel && is_string(\$type) && \x27\x27 !== \$type) {
                \$translated = \$this->translator->trans(\x27mautic.form.field.type.\x27.\$type);
                if (\$translated === \x27mautic.form.field.type.\x27.\$type) {
                    \$translated = ucfirst(\$type);
                }
                \$data[\x27label\x27] = \$translated;
                \$event->setData(\$data);
            }
        });

        // Build form fields
        \$builder->add(
            \x27label\x27,
            TextType::class,
            [
                \x27label\x27       => !empty(\$labelText) ? \$labelText : \x27mautic.form.field.form.label\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27constraints\x27 => [
                    new Assert\\NotBlank(
                        [\x27message\x27 => \x27mautic.form.field.label.notblank\x27]
                    ),
                ],
            ]
        );

        if (\$allowCustomAlias) {
            \$builder->add(
                \x27alias\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.form.field.form.alias\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.form.field.form.alias.tooltip\x27,
                    ],
                    \x27disabled\x27 => (!empty(\$options[\x27data\x27][\x27id\x27]) && !str_contains(\$options[\x27data\x27][\x27id\x27], \x27new\x27)) ? true : false,
                    \x27required\x27 => false,
                ]
            );
        }

        if (\$addShowLabel) {
            \$default = (!isset(\$options[\x27data\x27][\x27showLabel\x27])) ? true : (bool) \$options[\x27data\x27][\x27showLabel\x27];
            \$builder->add(
                \x27showLabel\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => (!empty(\$showLabelText)) ? \$showLabelText : \x27mautic.form.field.form.showlabel\x27,
                    \x27data\x27  => \$default,
                ]
            );
        }

        if (\$addDefaultValue) {
            \$builder->add(
                \x27defaultValue\x27,
                (\x27textarea\x27 == \$type) ? TextareaType::class : TextType::class,
                [
                    \x27label\x27      => \x27mautic.core.defaultvalue\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                    \x27required\x27   => false,
                ]
            );
        }

        if (\$addHelpMessage) {
            \$builder->add(
                \x27helpMessage\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.form.field.form.helpmessage\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.form.field.help.helpmessage\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );
        }

        if (\$addIsRequired) {
            \$default = (!isset(\$options[\x27data\x27][\x27isRequired\x27])) ? false : (bool) \$options[\x27data\x27][\x27isRequired\x27];
            \$builder->add(
                \x27isRequired\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.core.required\x27,
                    \x27data\x27  => \$default,
                ]
            );

            \$builder->add(
                \x27validationMessage\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.form.field.form.validationmsg\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27tooltip\x27      => \$this->translator->trans(\x27mautic.core.form.default\x27).\x27: \x27.\$this->translator->trans(\x27mautic.form.field.generic.required\x27, [], \x27validators\x27),
                        \x27data-show-on\x27 => \x27{\"formfield_isRequired_1\": \"checked\"}\x27,
                    ],
                    \x27required\x27   => false,
                ]
            );
        }

        if (\$addLabelAttributes) {
            \$builder->add(
                \x27labelAttributes\x27,
                TextType::class,
                [
                    \x27label\x27      => (!empty(\$labelAttributesText)) ? \$labelAttributesText : \x27mautic.form.field.form.labelattr\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27     => \x27form-control\x27,
                        \x27tooltip\x27   => \x27mautic.form.field.help.attr\x27,
                        \x27maxlength\x27 => \x27191\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );
        }

        if (\$addInputAttributes) {
            \$builder->add(
                \x27inputAttributes\x27,
                TextType::class,
                [
                    \x27label\x27      => (!empty(\$inputAttributesText)) ? \$inputAttributesText : \x27mautic.form.field.form.inputattr\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27     => \x27form-control\x27,
                        \x27tooltip\x27   => \x27mautic.form.field.help.attr\x27,
                        \x27maxlength\x27 => \x27191\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );
        }

        if (\$addContainerAttributes) {
            \$builder->add(
                \x27containerAttributes\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.form.field.form.container_attr\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27     => \x27form-control\x27,
                        \x27tooltip\x27   => \x27mautic.form.field.help.container_attr\x27,
                        \x27maxlength\x27 => \x27191\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );
        }

        if (\$addFieldWidth) {
            \$builder->add(
                \x27fieldWidth\x27,
                ChoiceType::class,
                [
                    \x27label\x27      => \x27mautic.form.field.form.field_width\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.form.field.help.field_width\x27,
                    ],
                    \x27choices\x27 => [
                        \x27mautic.form.field.form.field_width.one_hundred\x27    => \x27100%\x27,
                        \x27mautic.form.field.form.field_width.seventy_five\x27   => \x2775%\x27,
                        \x27mautic.form.field.form.field_width.sixty_six\x27      => \x2766.66%\x27,
                        \x27mautic.form.field.form.field_width.fifty\x27          => \x2750%\x27,
                        \x27mautic.form.field.form.field_width.thirty_three\x27   => \x2733.33%\x27,
                        \x27mautic.form.field.form.field_width.twenty_five\x27    => \x2725%\x27,
                    ],
                    \x27data\x27     => \$options[\x27data\x27][\x27fieldWidth\x27] ?? \x27100%\x27,
                    \x27required\x27 => false,
                ]
            );
        }

        if (\$addSaveResult) {
            \$default = (!isset(\$options[\x27data\x27][\x27saveResult\x27]) || null === \$options[\x27data\x27][\x27saveResult\x27]) ? true
                : (bool) \$options[\x27data\x27][\x27saveResult\x27];
            \$builder->add(
                \x27saveResult\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.form.field.form.saveresult\x27,
                    \x27data\x27  => \$default,
                    \x27attr\x27  => [
                        \x27tooltip\x27 => \x27mautic.form.field.help.saveresult\x27,
                    ],
                ]
            );
        }

        if (\$addBehaviorFields) {
            \$alwaysDisplay = \$options[\x27data\x27][\x27alwaysDisplay\x27] ?? false;
            \$builder->add(
                \x27alwaysDisplay\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.form.field.form.always_display\x27,
                    \x27attr\x27  => [
                        \x27tooltip\x27 => \x27mautic.form.field.form.always_display.tooltip\x27,
                    ],
                    \x27data\x27  => \$alwaysDisplay,
                ]
            );

            \$default = (!isset(\$options[\x27data\x27][\x27showWhenValueExists\x27]) || null === \$options[\x27data\x27][\x27showWhenValueExists\x27]) ? true
                : (bool) \$options[\x27data\x27][\x27showWhenValueExists\x27];
            \$builder->add(
                \x27showWhenValueExists\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.form.field.form.show.when.value.exists\x27,
                    \x27data\x27  => \$default,
                    \x27attr\x27  => [
                        \x27tooltip\x27      => \x27mautic.form.field.help.show.when.value.exists\x27,
                        \x27data-show-on\x27 => \x27{\"formfield_alwaysDisplay_0\": \"checked\"}\x27,
                    ],
                ]
            );

            \$builder->add(
                \x27showAfterXSubmissions\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.form.field.form.show.after.x.submissions\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27tooltip\x27      => \x27mautic.form.field.help.show.after.x.submissions\x27,
                        \x27data-show-on\x27 => \x27{\"formfield_alwaysDisplay_0\": \"checked\"}\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$isAutoFillValue = (!isset(\$options[\x27data\x27][\x27isAutoFill\x27])) ? false : (bool) \$options[\x27data\x27][\x27isAutoFill\x27];
            \$builder->add(
                \x27isAutoFill\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.form.field.form.auto_fill\x27,
                    \x27data\x27  => \$isAutoFillValue,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27auto-fill-data\x27,
                        \x27tooltip\x27 => \x27mautic.form.field.help.auto_fill\x27,
                    ],
                ]
            );

            \$isReadOnlyValue = (bool) (\$options[\x27data\x27][\x27isReadOnly\x27] ?? false);
            \$builder->add(
                \x27isReadOnly\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.form.field.form.read_only\x27,
                    \x27data\x27  => \$isReadOnlyValue,
                    \x27attr\x27  => [
                        \x27class\x27           => \x27read-only-data\x27,
                        \x27tooltip\x27         => \x27mautic.form.field.help.auto_fill\x27,
                        \x27data-disable-on\x27 => \x27{\"formfield_isAutoFill_0\": \"checked\"}\x27,
                        \x27data-enable-on\x27  => \x27{\"formfield_isAutoFill_1\": \"checked\"}\x27,
                    ],
                ]
            );
        }

        \$func = function (FormEvent \$event) use (\$addMappedFieldList, \$type) {
            \$fieldData = \$event->getData();
            \$form      = \$event->getForm();

            if (\$addMappedFieldList) {
                \$mappedObject = \$fieldData[\x27mappedObject\x27] ?? \x27contact\x27;
                \$mappedField  = \$fieldData[\x27mappedField\x27] ?? null;
                \$form->add(
                    \x27mappedObject\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27    => \$this->objectCollector->getObjects()->toChoices(),
                        \x27label\x27      => \x27mautic.form.field.form.mapped.object\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [
                            \x27class\x27    => \x27form-control\x27,
                            \x27tooltip\x27  => \x27mautic.form.field.help.mapped.object\x27,
                            \x27onchange\x27 => \x27Mautic.fetchFieldsOnObjectChange();\x27,
                        ],
                        \x27required\x27 => false,
                        \x27data\x27     => \$mappedObject,
                    ]
                );

                \$fields       = \$this->fieldCollector->getFields(\$mappedObject);
                \$mappedFields = [];
                if (!empty(\$fieldData[\x27formId\x27])) {
                    \$mappedFields = \$this->mappedFieldCollector->getFields((string) \$fieldData[\x27formId\x27], \$mappedObject);
                }
                \$fields = \$fields->removeFieldsWithKeys(\$mappedFields, (string) \$mappedField);

                \$form->add(
                    \x27mappedField\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27     => \$fields->toChoices(),
                        \x27choice_attr\x27 => function (\$val) use (\$fields): array {
                            try {
                                \$field = \$fields->getFieldByKey(\$val);
                                if (\$field->isListType()) {
                                    return [\x27data-list-type\x27 => 1];
                                }
                            } catch (FieldNotFoundException) {
                            }

                            return [];
                        },
                        \x27label\x27      => \x27mautic.form.field.form.mapped.field\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [
                            \x27class\x27   => \x27form-control\x27,
                            \x27tooltip\x27 => \x27mautic.form.field.help.mapped.field\x27,
                        ],
                        \x27required\x27 => false,
                        \x27data\x27     => \$mappedField ?? (empty(\$fieldData[\x27id\x27]) ? \$this->getDefaultMappedField((string) \$type) : \x27\x27),
                    ]
                );

                \$form->add(
                    \x27originalMappedField\x27,
                    HiddenType::class,
                    [
                        \x27label\x27    => false,
                        \x27required\x27 => false,
                        \x27data\x27     => \$mappedField,
                    ]
                );
            }
        };

        \$builder->addEventListener(FormEvents::PRE_SET_DATA, \$func);
        \$builder->addEventListener(FormEvents::PRE_SUBMIT, \$func);

        \$builder->add(\x27type\x27, HiddenType::class);

        \$update = (!empty(\$options[\x27data\x27][\x27id\x27])) ? true : false;
        if (!empty(\$update)) {
            \$btnValue = \x27mautic.core.form.update\x27;
            \$btnIcon  = \x27ri-edit-line\x27;
        } else {
            \$btnValue = \x27mautic.core.form.add\x27;
            \$btnIcon  = \x27ri-add-line\x27;
        }

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27save_text\x27       => \$btnValue,
                \x27save_icon\x27       => \$btnIcon,
                \x27apply_text\x27      => false,
                \x27container_class\x27 => \x27bottom-form-buttons\x27,
            ]
        );

        \$builder->add(
            \x27formId\x27,
            HiddenType::class,
            [
                \x27mapped\x27 => false,
            ]
        );

        // Put properties last so that the other values are available to form events
        \$propertiesData = \$options[\x27data\x27][\x27properties\x27] ?? [];
        if (!empty(\$options[\x27customParameters\x27])) {
            \$formTypeOptions = array_merge(\$formTypeOptions, [\x27data\x27 => \$propertiesData]);
            \$builder->add(\x27properties\x27, \$customParams[\x27formType\x27], \$formTypeOptions);
        } else {
            switch (\$type) {
                case \x27select\x27:
                case \x27country\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldSelectType::class,
                        [
                            \x27field_type\x27 => \$type,
                            \x27label\x27      => false,
                            \x27parentData\x27 => \$options[\x27data\x27],
                            \x27data\x27       => \$propertiesData,
                        ]
                    );
                    break;
                case \x27checkboxgrp\x27:
                case \x27radiogrp\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldGroupType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$propertiesData,
                        ]
                    );
                    break;
                case \x27freetext\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldTextType::class,
                        [
                            \x27required\x27 => false,
                            \x27label\x27    => false,
                            \x27editor\x27   => true,
                            \x27data\x27     => \$propertiesData,
                        ]
                    );
                    break;
                case \x27freehtml\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldHTMLType::class,
                        [
                            \x27required\x27 => false,
                            \x27label\x27    => false,
                            \x27editor\x27   => true,
                            \x27data\x27     => \$propertiesData,
                        ]
                    );
                    break;
                case \x27number\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldNumberType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$propertiesData,
                        ]
                    );
                    break;
                case \x27slider\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldSliderType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$propertiesData,
                        ]
                    );
                    break;
                case \x27date\x27:
                case \x27email\x27:
                case \x27text\x27:
                case \x27url\x27:
                case \x27tel\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldPlaceholderType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$propertiesData,
                        ]
                    );
                    break;
                case \x27captcha\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldCaptchaType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$propertiesData,
                        ]
                    );
                    break;
                case \x27pagebreak\x27:
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldPageBreakType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$propertiesData,
                        ]
                    );
                    break;
                case \x27file\x27:
                    if (!isset(\$propertiesData[\x27public\x27])) {
                        \$propertiesData[\x27public\x27] = false;
                    }
                    \$builder->add(
                        \x27properties\x27,
                        FormFieldFileType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$propertiesData,
                        ]
                    );
                    break;
            }
        }

        \$builder->addEventSubscriber(new CleanFormSubscriber(\$cleanMasks));

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27customParameters\x27 => false,
        ]);

        \$resolver->setDefined([\x27customParameters\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27formfield\x27;
    }

    private function getDefaultMappedField(string \$type): string
    {
        return match (\$type) {
            \x27email\x27         => \x27email\x27,
            \x27country\x27       => \x27country\x27,
            \x27tel\x27           => \x27phone\x27,
            \x27companyLookup\x27 => \x27company\x27,
            default         => \x27\x27,
        };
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
        return "@bundles/FormBundle/Form/Type/FieldType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FieldType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FieldType.php");
    }
}
