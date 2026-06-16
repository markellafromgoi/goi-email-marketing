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

/* @bundles/LeadBundle/Form/Type/EntityFieldsBuildFormTrait.php */
class __TwigTemplate_cc6e7033879a1d6b48d926b6231a5d5d extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\BooleanType;
use Mautic\\CoreBundle\\Form\\Type\\CountryType;
use Mautic\\CoreBundle\\Form\\Type\\LocaleType;
use Mautic\\CoreBundle\\Form\\Type\\LookupType;
use Mautic\\CoreBundle\\Form\\Type\\MultiselectType;
use Mautic\\CoreBundle\\Form\\Type\\RegionType;
use Mautic\\CoreBundle\\Form\\Type\\SelectType;
use Mautic\\CoreBundle\\Form\\Type\\TimezoneType;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Exception\\FieldNotFoundException;
use Mautic\\LeadBundle\\Form\\FieldAliasToFqcnMap;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\EmailAddress;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Validator\\Constraints\\Length;
use Mautic\\LeadBundle\\Validator\\Constraints\\SafeUrl;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateTimeType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\EmailType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TimeType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\UrlType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

trait EntityFieldsBuildFormTrait
{
    /**
     * @return array<string, \x27html\x27|\x27raw\x27>
     */
    private function getFormFields(FormBuilderInterface \$builder, array \$options, \$object = \x27lead\x27): array
    {
        \$cleaningRules = [];
        \$fieldValues   = [];
        \$isObject      = false;
        if (!empty(\$options[\x27data\x27])) {
            \$isObject    = is_object(\$options[\x27data\x27]);
            \$fieldValues = (\$isObject) ? \$options[\x27data\x27]->getFields() : \$options[\x27data\x27];
        }
        \$mapped = !\$isObject;

        foreach (\$options[\x27fields\x27] as \$field) {
            if (false === \$field[\x27isPublished\x27] || \$field[\x27object\x27] !== \$object) {
                continue;
            }
            \$attr       = [\x27class\x27 => \x27form-control\x27];
            \$properties = \$field[\x27properties\x27];
            \$type       = \$field[\x27type\x27];
            \$required   = (\$isObject) ? \$field[\x27isRequired\x27] : false;
            \$alias      = \$field[\x27alias\x27];
            \$group      = \$field[\x27group\x27];

            try {
                \$type = FieldAliasToFqcnMap::getFqcn(\$type);
            } catch (FieldNotFoundException) {
            }

            if (\$field[\x27isUniqueIdentifer\x27]) {
                \$attr[\x27data-unique-identifier\x27] = \$field[\x27alias\x27];
            }

            if (\$isObject) {
                \$value = \$fieldValues[\$group][\$alias][\x27value\x27] ?? \$field[\x27defaultValue\x27];
            } else {
                \$value = \$fieldValues[\$alias] ?? \x27\x27;
            }

            \$constraints = [];
            if (\$required && empty(\$options[\x27ignore_required_constraints\x27])) {
                \$constraints[] = new NotBlank(
                    [\x27message\x27 => \x27mautic.lead.customfield.notblank\x27]
                );
            } elseif (!empty(\$options[\x27ignore_required_constraints\x27])) {
                \$required            = false;
                \$field[\x27isRequired\x27] = false;
            }

            if (\$field[\x27charLengthLimit\x27] > 0) {
                \$constraints[] = new Length([\x27max\x27 => \$field[\x27charLengthLimit\x27]]);
            }

            switch (\$type) {
                case NumberType::class:
                    if (empty(\$properties[\x27scale\x27])) {
                        \$properties[\x27scale\x27] = null;
                    } // ensure default locale is used
                    else {
                        \$properties[\x27scale\x27] = (int) \$properties[\x27scale\x27];
                    }

                    if (\x27\x27 === \$value) {
                        // Prevent transform errors
                        \$value = null;
                    }

                    \$builder->add(
                        \$alias,
                        \$type,
                        [
                            \x27required\x27      => \$required,
                            \x27label\x27         => \$field[\x27label\x27],
                            \x27label_attr\x27    => [\x27class\x27 => \x27control-label\x27],
                            \x27attr\x27          => \$attr,
                            \x27data\x27          => (null !== \$value) ? (float) \$value : \$value,
                            \x27mapped\x27        => \$mapped,
                            \x27constraints\x27   => \$constraints,
                            \x27scale\x27         => \$properties[\x27scale\x27],
                            \x27rounding_mode\x27 => isset(\$properties[\x27roundmode\x27]) ? (int) \$properties[\x27roundmode\x27] : 0,
                        ]
                    );
                    break;
                case DateType::class:
                case DateTimeType::class:
                case TimeType::class:
                    \$opts                = [
                        \x27required\x27    => \$required,
                        \x27label\x27       => \$field[\x27label\x27],
                        \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27        => \$attr,
                        \x27mapped\x27      => \$mapped,
                        \x27constraints\x27 => \$constraints,
                    ];

                    if (!empty(\$options[\x27ignore_date_type\x27])) {
                        \$type = TextType::class;
                    } else {
                        \$opts[\x27html5\x27]  = false;
                        \$opts[\x27input\x27]  = \x27string\x27;
                        \$opts[\x27widget\x27] = \x27single_text\x27;
                        \$opts[\x27html5\x27]  = false;
                        if (\$value) {
                            try {
                                \$dtHelper = new DateTimeHelper(\$value, null, \x27local\x27);
                            } catch (\\Exception) {
                                // Rather return empty value than break the page
                                \$value = null;
                            }
                        }
                        if (DateTimeType::class === \$type) {
                            \$opts[\x27attr\x27][\x27data-toggle\x27] = \x27datetime\x27;
                            \$opts[\x27model_timezone\x27]      = \x27UTC\x27;
                            \$opts[\x27view_timezone\x27]       = date_default_timezone_get();
                            \$opts[\x27format\x27]              = \x27yyyy-MM-dd HH:mm:ss\x27;
                            \$opts[\x27with_seconds\x27]        = true;

                            \$opts[\x27data\x27] = (!empty(\$value)) ? \$dtHelper->toLocalString(\x27Y-m-d H:i:s\x27) : null;
                        } elseif (DateType::class === \$type) {
                            \$opts[\x27attr\x27][\x27data-toggle\x27] = \x27date\x27;
                            \$opts[\x27data\x27]                = (!empty(\$value)) ? \$dtHelper->toLocalString(\x27Y-m-d\x27) : null;
                        } else {
                            \$opts[\x27attr\x27][\x27data-toggle\x27] = \x27time\x27;
                            // \$opts[\x27with_seconds\x27]   = true; // @todo figure out why this cause the contact form to fail.
                            \$opts[\x27data\x27]          = (!empty(\$value)) ? \$dtHelper->toLocalString(\x27H:i:s\x27) : null;
                        }

                        \$builder->addEventListener(
                            FormEvents::PRE_SUBMIT,
                            function (FormEvent \$event) use (\$alias, \$type): void {
                                \$data = \$event->getData();

                                if (!empty(\$data[\$alias])) {
                                    if (false === (\$timestamp = strtotime(\$data[\$alias]))) {
                                        \$timestamp = null;
                                    }
                                    if (\$timestamp) {
                                        \$dtHelper = new DateTimeHelper(date(\x27Y-m-d H:i:s\x27, \$timestamp), null, \x27local\x27);
                                        switch (\$type) {
                                            case DateTimeType::class:
                                                \$data[\$alias] = \$dtHelper->toLocalString(\x27Y-m-d H:i:s\x27);
                                                break;
                                            case DateType::class:
                                                \$data[\$alias] = \$dtHelper->toLocalString(\x27Y-m-d\x27);
                                                break;
                                            case TimeType::class:
                                                \$data[\$alias] = \$dtHelper->toLocalString(\x27H:i:s\x27);
                                                break;
                                        }
                                    }
                                }
                                \$event->setData(\$data);
                            }
                        );
                    }

                    \$builder->add(\$alias, \$type, \$opts);
                    break;
                case SelectType::class:
                case MultiselectType::class:
                case BooleanType::class:
                    if (MultiselectType::class === \$type) {
                        \$constraints[] = new Length([\x27max\x27 => 65535]);
                    }

                    \$typeProperties = [
                        \x27required\x27    => \$required,
                        \x27label\x27       => \$field[\x27label\x27],
                        \x27attr\x27        => \$attr,
                        \x27mapped\x27      => \$mapped,
                        \x27constraints\x27 => \$constraints,
                    ];

                    \$emptyValue = \x27\x27;

                    if (array_key_exists(\x27use_nullable_yes_no_type\x27, \$options) && true === \$options[\x27use_nullable_yes_no_type\x27] && BooleanType::class === \$type) {
                        \$type       = NullableYesNoButtonGroupType::class;
                        \$emptyValue = \x27mautic.core.form.no_change\x27;
                    } elseif (in_array(\$type, [SelectType::class, MultiselectType::class]) && !empty(\$properties[\x27list\x27])) {
                        \$typeProperties[\x27choices\x27]      = array_flip(FormFieldHelper::parseList(\$properties[\x27list\x27]));
                        \$cleaningRules[\$field[\x27alias\x27]] = \x27raw\x27;
                    }
                    if (BooleanType::class === \$type && !empty(\$properties[\x27yes\x27]) && !empty(\$properties[\x27no\x27])) {
                        \$typeProperties[\x27yes_label\x27] = \$properties[\x27yes\x27];
                        \$typeProperties[\x27no_label\x27]  = \$properties[\x27no\x27];
                        \$emptyValue                  = \x27 x \x27;
                        if (\x27\x27 !== \$value && null !== \$value) {
                            \$value = (int) \$value;
                        }
                    }

                    \$typeProperties[\x27data\x27]        = MultiselectType::class === \$type ? FormFieldHelper::parseList(\$value) : \$value;
                    \$typeProperties[\x27placeholder\x27] = \$emptyValue;
                    \$builder->add(
                        \$alias,
                        \$type,
                        \$typeProperties
                    );
                    break;
                case CountryType::class:
                case RegionType::class:
                case TimezoneType::class:
                case LocaleType::class:
                    \$builder->add(
                        \$alias,
                        \$type,
                        [
                            \x27required\x27          => \$required,
                            \x27label\x27             => \$field[\x27label\x27],
                            \x27data\x27              => \$value,
                            \x27attr\x27              => [
                                \x27class\x27            => \x27form-control\x27,
                                \x27data-placeholder\x27 => \$field[\x27label\x27],
                            ],
                            \x27mapped\x27      => \$mapped,
                            \x27constraints\x27 => \$constraints,
                        ]
                    );
                    break;
                default:
                    \$attr[\x27data-encoding\x27] = \x27raw\x27;
                    switch (\$type) {
                        case LookupType::class:
                            \$attr[\x27data-target\x27] = \$alias;
                            \$constraints[]       = new Length([\x27max\x27 => 191]);
                            if (!empty(\$properties[\x27list\x27])) {
                                \$attr[\x27data-options\x27] = FormFieldHelper::formatList(FormFieldHelper::FORMAT_BAR, array_keys(FormFieldHelper::parseList(\$properties[\x27list\x27])));
                            }
                            break;
                        case EmailType::class:
                            // Enforce a valid email
                            \$attr[\x27data-encoding\x27] = \x27email\x27;
                            \$constraints[]         = new EmailAddress();
                            break;
                        case TextType::class:
                            \$constraints[] = new Length([\x27max\x27 => 191]);
                            break;

                        case MultiselectType::class:
                            \$constraints[] = new Length([\x27max\x27 => 65535]);
                            break;
                        case HtmlType::class:
                            \$cleaningRules[\$field[\x27alias\x27]] = \x27html\x27;
                            break;
                        case UrlType::class:
                            \$constraints[] = new SafeUrl();
                    }

                    \$builder->add(
                        \$alias,
                        \$type,
                        [
                            \x27required\x27    => \$field[\x27isRequired\x27],
                            \x27label\x27       => \$field[\x27label\x27],
                            \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                            \x27attr\x27        => \$attr,
                            \x27data\x27        => \$value,
                            \x27mapped\x27      => \$mapped,
                            \x27constraints\x27 => \$constraints,
                        ]
                    );
                    break;
            }
        }

        return \$cleaningRules;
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
        return "@bundles/LeadBundle/Form/Type/EntityFieldsBuildFormTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/EntityFieldsBuildFormTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/EntityFieldsBuildFormTrait.php");
    }
}
