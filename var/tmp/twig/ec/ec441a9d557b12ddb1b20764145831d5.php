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

/* @bundles/LeadBundle/Form/Type/ConfigType.php */
class __TwigTemplate_3a6763d4b6ae2aa938ce048bab3cfaf2 extends Template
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

use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Validator\\Constraints\\GreaterThanOrEqual;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class ConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27contact_allow_multiple_companies\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.config.allow_multiple_companies\x27,
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.allow_multiple_companies.tooltip\x27,
                ],
                \x27data\x27 => (bool) (\$options[\x27data\x27][\x27contact_allow_multiple_companies\x27] ?? true),
            ]
        );

        \$builder->add(
            \x27contact_unique_identifiers_operator\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \x27mautic.core.config.contact_unique_identifiers_operator.or\x27    => CompositeExpression::TYPE_OR,
                    \x27mautic.core.config.contact_unique_identifiers_operator.and\x27   => CompositeExpression::TYPE_AND,
                ],
                \x27label\x27             => \x27mautic.core.config.unique_identifiers_operator\x27,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.unique_identifiers_operator.tooltip\x27,
                ],
                \x27placeholder\x27       => false,
            ]
        );

        \$builder->add(
            \x27background_import_if_more_rows_than\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.lead.background.import.if.more.rows.than\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.lead.background.import.if.more.rows.than.tooltip\x27,
                ],
            ]
        );

        \$builder->add(\x27contact_export_limit\x27, NumberType::class, [
            \x27label\x27      => \x27mautic.lead.export.limit.rows\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.lead.export.limit.rows.tooltip\x27,
            ],
            \x27required\x27    => false,
            \x27data\x27        => \$options[\x27data\x27][\x27contact_export_limit\x27] ?? 0,
            \x27constraints\x27 => [
                new GreaterThanOrEqual([
                    \x27value\x27 => 0,
                ]),
            ],
        ]);

        \$formModifier = static function (FormInterface \$form, \$currentColumns): void {
            \$order        = [];
            \$orderColumns = [];
            if (!empty(\$currentColumns)) {
                \$orderColumns = array_values(\$currentColumns);
                \$order        = htmlspecialchars(json_encode(\$orderColumns), ENT_QUOTES, \x27UTF-8\x27);
            }
            \$form->add(
                \x27contact_columns\x27,
                ContactColumnsType::class,
                [
                    \x27label\x27       => \x27mautic.config.tab.columns\x27,
                    \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27        => [
                        \x27class\x27         => \x27form-control multiselect\x27,
                        \x27data-sortable\x27 => \x27true\x27,
                        \x27data-order\x27    => \$order,
                    ],
                    \x27multiple\x27    => true,
                    \x27required\x27    => true,
                    \x27expanded\x27    => false,
                    \x27constraints\x27 => [
                        new NotBlank(
                            [\x27message\x27 => \x27mautic.core.value.required\x27]
                        ),
                    ],
                    \x27data\x27=> array_flip(\$orderColumns),
                ]
            );
        };

        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data    = \$event->getData();
                \$columns = \$data[\x27contact_columns\x27] ?? [];
                \$formModifier(\$event->getForm(), \$columns);
            }
        );

        // Build the columns selector
        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data    = \$event->getData();
                \$columns = \$data[\x27contact_columns\x27] ?? [];
                \$formModifier(\$event->getForm(), \$columns);
            }
        );

        \$builder->add(
            \x27contact_export_in_background\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.lead.background.export.csv\x27,
                \x27data\x27  => \$options[\x27data\x27][\x27contact_export_in_background\x27] ?? false,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.lead.background.export.csv.tooltip\x27,
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27leadconfig\x27;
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
        return "@bundles/LeadBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/ConfigType.php");
    }
}
