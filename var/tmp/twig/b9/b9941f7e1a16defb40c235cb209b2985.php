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

/* @bundles/LeadBundle/Form/Type/FilterTrait.php */
class __TwigTemplate_91e312c8bc78d0fc5b764e7ba81f73c4 extends Template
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

use Doctrine\\DBAL\\Connection;
use Mautic\\LeadBundle\\Entity\\RegexTrait;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

trait FilterTrait
{
    use RegexTrait;

    /**
     * @var Connection
     */
    protected \$connection;

    public function setConnection(Connection \$connection): void
    {
        \$this->connection = \$connection;
    }

    /**
     * @param string \$eventName
     */
    public function buildFiltersForm(\$eventName, FormEvent \$event, TranslatorInterface \$translator, \$currentListId = null): void
    {
        \$data    = \$event->getData();
        \$form    = \$event->getForm();
        \$options = \$form->getConfig()->getOptions();

        if (!isset(\$data[\x27type\x27])) {
            \$data[\x27type\x27]     = TextType::class;
            \$data[\x27field\x27]    = \x27\x27;
            \$data[\x27operator\x27] = null;
        }

        \$fieldType   = \$data[\x27type\x27];
        \$fieldName   = \$data[\x27field\x27] ?? \x27\x27;
        \$type        = TextType::class;
        \$attr        = [\x27class\x27 => \x27form-control filter-value\x27];
        \$displayType = HiddenType::class;
        \$displayAttr = [];
        \$operator    = \$data[\x27operator\x27] ?? \x27\x27;
        \$field       = [];

        if (isset(\$options[\x27fields\x27][\x27behaviors\x27][\$fieldName])) {
            \$field = \$options[\x27fields\x27][\x27behaviors\x27][\$fieldName];
        } elseif (isset(\$data[\x27object\x27]) && isset(\$options[\x27fields\x27][\$data[\x27object\x27] ?? \x27\x27][\$fieldName])) {
            \$field = \$options[\x27fields\x27][\$data[\x27object\x27] ?? \x27\x27][\$fieldName];
        }

        \$customOptions = [];
        switch (\$fieldType) {
            case \x27assets\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }

                \$customOptions[\x27choices\x27]                   = \$options[\x27assets\x27];
                \$customOptions[\x27multiple\x27]                  = true;
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$type                                       = ChoiceType::class;
                break;
            case \x27leadlist\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }

                // Don\x27t show the current list ID in the choices
                if (!empty(\$currentListId)) {
                    unset(\$options[\x27lists\x27][\$currentListId]);
                }

                \$customOptions[\x27choices\x27]                   = \$options[\x27lists\x27];
                \$customOptions[\x27multiple\x27]                  = in_array(\$data[\x27operator\x27], [\x27in\x27, \x27!in\x27]);
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$type                                       = ChoiceType::class;
                break;
            case \x27campaign\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }

                \$customOptions[\x27choices\x27]                   = \$options[\x27campaign\x27];
                \$customOptions[\x27multiple\x27]                  = true;
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$type                                       = ChoiceType::class;
                break;
            case \x27lead_email_received\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }

                \$customOptions[\x27choices\x27]                   = \$options[\x27emails\x27];
                \$customOptions[\x27multiple\x27]                  = true;
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$type                                       = ChoiceType::class;
                break;
            case \x27device_type\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }

                \$customOptions[\x27choices\x27]           = \$options[\x27deviceTypes\x27];
                \$customOptions[\x27multiple\x27]          = true;
                \$type                               = ChoiceType::class;
                break;
            case \x27device_brand\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }

                \$customOptions[\x27choices\x27]           = \$options[\x27deviceBrands\x27];
                \$customOptions[\x27multiple\x27]          = true;
                \$type                               = ChoiceType::class;
                break;
            case \x27device_os\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }

                \$customOptions[\x27choices\x27]           = \$options[\x27deviceOs\x27];
                \$customOptions[\x27multiple\x27]          = true;
                \$type                               = ChoiceType::class;
                break;
            case \x27tags\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }
                \$customOptions[\x27choices\x27]                   = \$options[\x27tags\x27];
                \$customOptions[\x27multiple\x27]                  = true;
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$type                                       = ChoiceType::class;
                \$attr                                       = array_merge(
                    \$attr,
                    [
                        \x27data-placeholder\x27     => \$translator->trans(\x27mautic.lead.tags.select_or_create\x27),
                        \x27data-no-results-text\x27 => \$translator->trans(\x27mautic.lead.tags.enter_to_create\x27),
                        \x27data-allow-add\x27       => \x27true\x27,
                        \x27onchange\x27             => \x27Mautic.createLeadTag(this)\x27,
                    ]
                );
                break;
            case \x27stage\x27:
                \$customOptions[\x27choices\x27]                   = \$options[\x27stage\x27];
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$type                                       = ChoiceType::class;
                break;
            case \x27globalcategory\x27:
                if (!isset(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                }
                \$customOptions[\x27choices\x27]           = \$options[\x27globalcategory\x27];
                \$customOptions[\x27multiple\x27]          = true;
                \$type                               = ChoiceType::class;
                break;
            case \x27timezone\x27:
            case \x27country\x27:
            case \x27region\x27:
            case \x27locale\x27:
                switch (\$fieldType) {
                    case \x27timezone\x27:
                        \$choiceKey = \x27timezones\x27;
                        break;
                    case \x27country\x27:
                        \$choiceKey = \x27countries\x27;
                        break;
                    case \x27region\x27:
                        \$choiceKey = \x27regions\x27;
                        break;
                    case \x27locale\x27:
                        \$choiceKey = \x27locales\x27;
                        break;
                }

                \$type                                       = ChoiceType::class;
                \$customOptions[\x27choices\x27]                   = \$options[\$choiceKey];
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$customOptions[\x27multiple\x27]                  = in_array(\$operator, [\x27in\x27, \x27!in\x27]);

                if (\$customOptions[\x27multiple\x27]) {
                    array_unshift(\$customOptions[\x27choices\x27], [\x27\x27 => \x27\x27]);

                    if (!isset(\$data[\x27filter\x27])) {
                        \$data[\x27filter\x27] = [];
                    }
                }

                break;
            case \x27time\x27:
            case \x27date\x27:
            case \x27datetime\x27:
                \$attr[\x27data-toggle\x27] = \$fieldType;
                break;
            case \x27lookup_id\x27:
                \$type        = HiddenType::class;
                \$displayType = TextType::class;
                \$displayAttr = array_merge(
                    \$displayAttr,
                    [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-toggle\x27          => \x27field-lookup\x27,
                        \x27data-target\x27          => \$data[\x27field\x27],
                        \x27data-action\x27          => \$field[\x27properties\x27][\x27data-action\x27] ?? \x27lead:fieldList\x27,
                        \x27data-lookup-callback\x27 => \$field[\x27properties\x27][\x27data-lookup-callback\x27] ?? \x27updateLookupListFilter\x27,
                        \x27data-callback\x27        => \$field[\x27properties\x27][\x27callback\x27] ?? \x27activateFieldTypeahead\x27,
                        \x27placeholder\x27          => \$translator->trans(
                            \x27mautic.lead.list.form.filtervalue\x27
                        ),
                    ]
                );

                if (isset(\$field[\x27properties\x27][\x27list\x27])) {
                    \$displayAttr[\x27data-options\x27] = \$field[\x27properties\x27][\x27list\x27];
                }

                break;
            case \x27select\x27:
            case \x27multiselect\x27:
            case \x27boolean\x27:
                \$attr = array_merge(
                    \$attr,
                    [
                        \x27placeholder\x27 => \$translator->trans(\x27mautic.lead.list.form.filtervalue\x27),
                    ]
                );

                if (in_array(\$operator, [\x27in\x27, \x27!in\x27])) {
                    \$customOptions[\x27multiple\x27] = true;
                    if (!isset(\$data[\x27filter\x27])) {
                        \$data[\x27filter\x27] = [];
                    } elseif (!is_array(\$data[\x27filter\x27])) {
                        \$data[\x27filter\x27] = [\$data[\x27filter\x27]];
                    }
                }

                \$choices = [];
                if (!empty(\$field[\x27properties\x27][\x27list\x27])) {
                    \$list    = \$field[\x27properties\x27][\x27list\x27];
                    \$choices = (\x27boolean\x27 === \$fieldType)
                        ? FormFieldHelper::parseBooleanList(\$list)
                        : FormFieldHelper::parseList(\$list);
                }

                if (\x27select\x27 === \$fieldType) {
                    // array_unshift cannot be used because numeric values get lost as keys
                    \$choices     = array_reverse(\$choices, true);
                    \$choices[\x27\x27] = \x27\x27;
                    \$choices     = array_reverse(\$choices, true);
                }

                \$customOptions[\x27choices\x27]                   = \$choices;
                \$customOptions[\x27choice_translation_domain\x27] = false;
                \$type                                       = ChoiceType::class;
                break;
            case \x27lookup\x27:
                \$attr = array_merge(
                    \$attr,
                    [
                        \x27data-toggle\x27 => \x27field-lookup\x27,
                        \x27data-target\x27 => \$data[\x27field\x27] ?? \x27\x27,
                        \x27data-action\x27 => \x27lead:fieldList\x27,
                        \x27placeholder\x27 => \$translator->trans(\x27mautic.lead.list.form.filtervalue\x27),
                    ]
                );

                if (isset(\$field[\x27properties\x27][\x27list\x27])) {
                    \$attr[\x27data-options\x27] = \$field[\x27properties\x27][\x27list\x27];
                }

                break;
        }

        \$customOptions[\x27constraints\x27] = [];
        if (in_array(\$operator, [\x27empty\x27, \x27!empty\x27])) {
            \$attr[\x27disabled\x27] = \x27disabled\x27;
        } elseif (\$operator) {
            \$customOptions[\x27constraints\x27][] = new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.value.required\x27,
                ]
            );

            if (in_array(\$operator, [\x27regexp\x27, \x27!regexp\x27]) && \$this->connection) {
                // Let\x27s add a custom valdiator to test the regex
                \$customOptions[\x27constraints\x27][] =
                    new Callback(
                        function (\$regex, ExecutionContextInterface \$context): void {
                            // Let\x27s test the regex\x27s syntax by making a fake query
                            try {
                                \$qb = \$this->connection->createQueryBuilder();
                                \$qb->select(\x27l.id\x27)
                                    ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
                                    ->where(\x27l.id REGEXP :regex\x27)
                                    ->setParameter(\x27regex\x27, \$this->prepareRegex(\$regex))
                                    ->setMaxResults(1);
                                \$qb->executeQuery()->fetchAllAssociative();
                            } catch (\\Exception) {
                                \$context->buildViolation(\x27mautic.core.regex.invalid\x27)->addViolation();
                            }
                        }
                    );
            }
        }

        // @todo implement in UI
        if (in_array(\$operator, [\x27between\x27, \x27!between\x27])) {
            \$form->add(
                \x27filter\x27,
                CollectionType::class,
                [
                    \x27label\x27         => false,
                    \x27entry_type\x27    => \$type,
                    \x27entry_options\x27 => [
                        \x27label\x27 => false,
                        \x27attr\x27  => \$attr,
                    ],
                ]
            );
        } else {
            foreach (\$customOptions[\x27constraints\x27] as \$i => \$constraint) {
                if (NotBlank::class === \$constraint::class) {
                    array_splice(\$customOptions[\x27constraints\x27], \$i, 1);
                }
            }

            if (in_array(\$data[\x27operator\x27], [\x27empty\x27, \x27!empty\x27])) {
                // @see Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType::configureOptions
                \$data[\x27filter\x27] = null;
            }

            \$form->add(
                \x27filter\x27,
                \$type,
                array_merge(
                    [
                        \x27label\x27          => false,
                        \x27attr\x27           => \$attr,
                        \x27data\x27           => \$data[\x27filter\x27] ?? \x27\x27,
                        \x27error_bubbling\x27 => false,
                    ],
                    \$customOptions
                )
            );
        }

        \$form->add(
            \x27display\x27,
            \$displayType,
            [
                \x27label\x27          => false,
                \x27attr\x27           => \$displayAttr,
                \x27data\x27           => \$data[\x27display\x27] ?? \x27\x27,
                \x27error_bubbling\x27 => false,
            ]
        );

        \$form->add(
            \x27operator\x27,
            ChoiceType::class,
            [
                \x27label\x27   => false,
                \x27choices\x27 => \$field[\x27operators\x27] ?? [],
                \x27attr\x27    => [
                    \x27class\x27    => \x27form-control not-chosen filter-operator\x27,
                    \x27onchange\x27 => \x27Mautic.convertDwcFilterInput(this)\x27,
                ],
            ]
        );

        if (FormEvents::PRE_SUBMIT === \$eventName) {
            \$event->setData(\$data);
        }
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
        return "@bundles/LeadBundle/Form/Type/FilterTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/FilterTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/FilterTrait.php");
    }
}
