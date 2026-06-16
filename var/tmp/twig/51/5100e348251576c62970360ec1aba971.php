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

/* @bundles/PluginBundle/Form/Type/FieldsTypeTrait.php */
class __TwigTemplate_4fdfcd6573f391281c7df1be165d76ab extends Template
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

namespace Mautic\\PluginBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\ButtonGroupType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

trait FieldsTypeTrait
{
    /**
     * @param string \$fieldObject
     */
    protected function buildFormFields(
        FormBuilderInterface \$builder,
        array \$options,
        array \$integrationFields,
        array \$mauticFields,
        \$fieldObject,
        \$limit,
        \$start,
    ) {
        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$options, \$integrationFields, \$mauticFields, \$fieldObject, \$limit, \$start): void {
                \$form           = \$event->getForm();
                \$index          = 0;
                \$choices        = [];
                \$requiredFields = [];
                \$optionalFields = [];
                \$group          = [];
                \$fieldData      = \$event->getData();

                foreach (\$mauticFields as \$key => \$value) {
                    if (is_array(\$value)) {
                        \$mauticFields[\$key] = array_flip(\$value);
                    }
                }

                // First loop to build options
                foreach (\$integrationFields as \$field => \$details) {
                    \$groupName = \x270default\x27;
                    if (is_array(\$details)) {
                        if (isset(\$details[\x27group\x27])) {
                            if (!isset(\$choices[\$details[\x27group\x27]])) {
                                \$choices[\$details[\x27group\x27]] = [];
                            }
                            \$label           = \$details[\x27optionLabel\x27] ?? \$details[\x27label\x27];
                            \$group[\$field]   = \$groupName = \$details[\x27group\x27];
                            \$choices[\$field] = \$label;
                        } else {
                            \$choices[\$field] = \$details[\x27label\x27];
                        }
                    } else {
                        \$choices[\$field] = \$details;
                    }

                    if (!isset(\$requiredFields[\$groupName])) {
                        \$requiredFields[\$groupName] = [];
                        \$optionalFields[\$groupName] = [];
                    }

                    if (is_array(\$details) && (!empty(\$details[\x27required\x27]) || \x27Email\x27 == \$choices[\$field])) {
                        \$requiredFields[\$groupName][\$field] = \$details;
                    } else {
                        \$optionalFields[\$groupName][\$field] = \$details;
                    }
                }

                // Order the fields by label
                ksort(\$requiredFields, SORT_NATURAL);
                ksort(\$optionalFields, SORT_NATURAL);

                \$sortFieldsFunction = function (\$a, \$b): int {
                    if (is_array(\$a)) {
                        \$aLabel = \$a[\x27optionLabel\x27] ?? \$a[\x27label\x27];
                    } else {
                        \$aLabel = \$a;
                    }

                    if (is_array(\$b)) {
                        \$bLabel = \$b[\x27optionLabel\x27] ?? \$b[\x27label\x27];
                    } else {
                        \$bLabel = \$b;
                    }

                    return strnatcasecmp(\$aLabel, \$bLabel);
                };

                \$fields = [];
                foreach (\$requiredFields as \$groupedFields) {
                    uasort(\$groupedFields, \$sortFieldsFunction);

                    \$fields = array_merge(\$fields, \$groupedFields);
                }
                foreach (\$optionalFields as \$groupedFields) {
                    uasort(\$groupedFields, \$sortFieldsFunction);

                    \$fields = array_merge(\$fields, \$groupedFields);
                }

                // Ensure that fields aren\x27t hidden
                if (\$start > count(\$fields) || 0 == \$options[\x27page\x27]) {
                    \$start = 0;
                }

                \$paginatedFields = array_slice(\$fields, \$start, \$limit);
                \$fieldsName      = \x27leadFields\x27;
                if (\$fieldObject) {
                    \$fieldsName = \$fieldObject.\x27Fields\x27;
                }
                if (isset(\$fieldData[\$fieldsName])) {
                    \$fieldData[\$fieldsName] = \$options[\x27integration_object\x27]->formatMatchedFields(\$fieldData[\$fieldsName]);
                }

                foreach (\$paginatedFields as \$field => \$details) {
                    \$matched  = isset(\$fieldData[\$fieldsName][\$field]);
                    \$required = (int) (!empty(\$integrationFields[\$field][\x27required\x27]) || \x27Email\x27 == \$choices[\$field]);
                    ++\$index;
                    \$form->add(
                        \x27label_\x27.\$index,
                        TextType::class,
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$choices[\$field],
                            \x27attr\x27  => [
                                \x27class\x27         => \x27form-control integration-fields\x27,
                                \x27data-required\x27 => \$required,
                                \x27data-label\x27    => \$choices[\$field],
                                \x27placeholder\x27   => \$group[\$field] ?? \x27\x27,
                                \x27readonly\x27      => true,
                            ],
                            \x27by_reference\x27 => true,
                            \x27mapped\x27       => false,
                        ]
                    );
                    if (isset(\$options[\x27enable_data_priority\x27]) and \$options[\x27enable_data_priority\x27]) {
                        \$updateName = \x27update_mautic\x27;

                        if (\$fieldObject) {
                            \$updateName .= \x27_\x27.\$fieldObject;
                        }

                        \$forceDirection = false;
                        \$disabled       = (isset(\$fieldData[\$fieldsName][\$field])) ? \$options[\x27integration_object\x27]->isCompoundMauticField(\$fieldData[\$fieldsName][\$field]) : false;
                        \$data           = isset(\$fieldData[\$updateName][\$field]) ? (int) \$fieldData[\$updateName][\$field] : 1;

                        // Force to use just one way for certainly fields
                        if (isset(\$fields[\$field][\x27update_mautic\x27])) {
                            \$data           = (bool) \$fields[\$field][\x27update_mautic\x27];
                            \$disabled       = true;
                            \$forceDirection = true;
                        }

                        \$form->add(
                            \$updateName.\$index,
                            ButtonGroupType::class,
                            [
                                \x27choices\x27 => [
                                    \x27<btn class=\"btn-nospin ri-arrow-left-circle-line\"></btn>\x27    => 0,
                                    \x27<btn class=\"btn-nospin ri-arrow-right-circle-line\"></btn>\x27   => 1,
                                ],
                                \x27label\x27             => false,
                                \x27data\x27              => \$data,
                                \x27placeholder\x27       => false,
                                \x27attr\x27              => [
                                    \x27data-toggle\x27   => \x27tooltip\x27,
                                    \x27title\x27         => \x27mautic.plugin.direction.data.update\x27,
                                    \x27disabled\x27      => \$disabled,
                                    \x27forceDirection\x27=> \$forceDirection,
                                ],
                            ]
                        );
                    }

                    if (!\$fieldObject) {
                        \$mauticFields[\x27mautic.lead.report.contact_id\x27]                        = \x27mauticContactId\x27;
                        \$mauticFields[\x27mautic.plugin.integration.contact.timeline.link\x27]      = \x27mauticContactTimelineLink\x27;
                        \$mauticFields[\x27mautic.plugin.integration.contact.donotcontact.email\x27] = \x27mauticContactIsContactableByEmail\x27;
                    }

                    \$form->add(
                        \x27m_\x27.\$index,
                        ChoiceType::class,
                        [
                            \x27choices\x27    => \$mauticFields,
                            \x27label\x27      => false,
                            \x27data\x27       => \$matched && isset(\$fieldData[\$fieldsName][\$field]) ? \$fieldData[\$fieldsName][\$field] : \x27\x27,
                            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                            \x27attr\x27       => [
                                \x27class\x27            => \x27field-selector\x27,
                                \x27data-placeholder\x27 => \x27 \x27,
                                \x27data-required\x27    => \$required,
                                \x27data-value\x27       => \$matched && isset(\$fieldData[\$fieldsName][\$field]) ? \$fieldData[\$fieldsName][\$field] : \x27\x27,
                                \x27data-choices\x27     => \$mauticFields,
                            ],
                        ]
                    );
                    \$form->add(
                        \x27i_\x27.\$index,
                        HiddenType::class,
                        [
                            \x27data\x27 => \$field,
                            \x27attr\x27 => [
                                \x27data-required\x27 => \$required,
                                \x27data-value\x27    => \$field,
                            ],
                        ]
                    );
                    \$form->add(
                        \$field,
                        HiddenType::class,
                        [
                            \x27data\x27 => \$index,
                            \x27attr\x27 => [
                                \x27data-required\x27 => \$required,
                                \x27data-value\x27    => \$index,
                            ],
                        ]
                    );
                }
            }
        );
    }

    protected function configureFieldOptions(OptionsResolver \$resolver, \$object)
    {
        \$resolver->setRequired([\x27integration_fields\x27, \x27mautic_fields\x27, \x27integration\x27, \x27integration_object\x27, \x27page\x27]);
        \$resolver->setDefined([(\x27lead\x27 === \$object) ? \x27update_mautic\x27 : \x27update_mautic_company\x27]);
        \$resolver->setDefaults(
            [
                \x27special_instructions\x27 => function (Options \$options) {
                    [\$specialInstructions, \$alertType] = \$options[\x27integration_object\x27]->getFormNotes(\x27leadfield_match\x27);

                    return \$specialInstructions;
                },
                \x27alert_type\x27 => function (Options \$options) {
                    [\$specialInstructions, \$alertType] = \$options[\x27integration_object\x27]->getFormNotes(\x27leadfield_match\x27);

                    return \$alertType;
                },
                \x27allow_extra_fields\x27   => true,
                \x27enable_data_priority\x27 => false,
                \x27totalFields\x27          => fn (Options \$options): int => count(\$options[\x27integration_fields\x27]),
                \x27fixedPageNum\x27         => fn (Options \$options): float => ceil(\$options[\x27totalFields\x27] / \$options[\x27limit\x27]),
                \x27limit\x27                => 10,
                \x27start\x27                => fn (Options \$options): int => (1 === (int) \$options[\x27page\x27]) ? 0 : ((int) \$options[\x27page\x27] - 1) * (int) \$options[\x27limit\x27],
            ]
        );
    }

    protected function buildFieldView(FormView \$view, array \$options)
    {
        \$view->vars[\x27specialInstructions\x27] = \$options[\x27special_instructions\x27];
        \$view->vars[\x27alertType\x27]           = \$options[\x27alert_type\x27];
        \$view->vars[\x27integration\x27]         = \$options[\x27integration\x27];
        \$view->vars[\x27totalFields\x27]         = \$options[\x27totalFields\x27];
        \$view->vars[\x27page\x27]                = \$options[\x27page\x27];
        \$view->vars[\x27fixedPageNum\x27]        = \$options[\x27fixedPageNum\x27];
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
        return "@bundles/PluginBundle/Form/Type/FieldsTypeTrait.php";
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
        return new Source("", "@bundles/PluginBundle/Form/Type/FieldsTypeTrait.php", "/var/www/html/mautic/app/bundles/PluginBundle/Form/Type/FieldsTypeTrait.php");
    }
}
