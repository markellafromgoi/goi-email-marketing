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

/* @bundles/ReportBundle/Form/Type/FilterSelectorType.php */
class __TwigTemplate_6f9dcc5e178517f91a1ad445ac56e9ab extends Template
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

namespace Mautic\\ReportBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class FilterSelectorType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        // Build a list of columns
        \$builder->add(
            \x27column\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => array_flip(\$options[\x27filterList\x27]),
                \x27expanded\x27          => false,
                \x27multiple\x27          => false,
                \x27label\x27             => \x27mautic.report.report.label.filtercolumn\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label filter-column\x27],
                \x27placeholder\x27       => false,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27 => \x27form-control filter-columns\x27,
                ],
            ]
        );

        \$formModifier = function (FormEvent \$formEvent) use (\$options): void {
            \$data   = \$formEvent->getData();
            \$column = \$data[\x27column\x27] ?? null;
            \$form   = \$formEvent->getForm();
            if (null === \$column) {
                \$column = array_key_first(\$options[\x27filterList\x27]);
            }
            \$choices = \$options[\x27operatorList\x27][\$column] ?? [];

            // Build a list of condition values
            \$form->add(
                \x27condition\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => array_flip(\$choices),
                    \x27expanded\x27          => false,
                    \x27multiple\x27          => false,
                    \x27label\x27             => \x27mautic.report.report.label.filtercondition\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label filter-condition\x27],
                    \x27placeholder\x27       => false,
                    \x27required\x27          => false,
                    \x27attr\x27              => [
                        \x27class\x27 => \x27form-control not-chosen\x27,
                    ],
                ]
            );

            if (array_key_exists(\x27in\x27, \$choices) && isset(\$data[\x27value\x27]) && is_array(\$data[\x27value\x27])) {
                \$form->add(\x27value\x27, CollectionType::class, [
                    \x27entry_type\x27    => TextType::class,
                    \x27allow_add\x27     => true,
                    \x27allow_delete\x27  => true,
                    \x27label\x27         => \x27mautic.report.report.label.filtervalue\x27,
                    \x27label_attr\x27    => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27          => [\x27class\x27 => \x27form-control filter-value\x27],
                    \x27required\x27      => false,
                ]);
            } else {
                \$form->add(
                    \x27value\x27,
                    TextType::class,
                    [
                        \x27label\x27      => \x27mautic.report.report.label.filtervalue\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [\x27class\x27 => \x27form-control filter-value\x27],
                        \x27required\x27   => false,
                    ]
                );
            }
        };

        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            fn (FormEvent \$event) => \$formModifier(\$event)
        );

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            fn (FormEvent \$event) => \$formModifier(\$event)
        );

        \$builder->add(
            \x27glue\x27,
            ChoiceType::class,
            [
                \x27label\x27             => false,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [\x27class\x27 => \x27form-control filter-glue not-chosen\x27],
                \x27required\x27          => false,
                \x27choices\x27           => [
                    \x27mautic.report.report.glue.choice.and\x27 => \x27and\x27,
                    \x27mautic.report.report.glue.choice.or\x27  => \x27or\x27,
                ],
                \x27placeholder\x27 => false,
            ]
        );

        \$builder->add(
            \x27dynamic\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.report.report.label.filterdynamic\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.report.report.label.filterdynamic_tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars = array_replace(
            \$view->vars,
            [
                \x27filterList\x27 => \$options[\x27filterList\x27],
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27filterList\x27    => [],
                \x27operatorList\x27  => [],
                \x27operatorGroup\x27 => \x27default\x27,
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
        return "@bundles/ReportBundle/Form/Type/FilterSelectorType.php";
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
        return new Source("", "@bundles/ReportBundle/Form/Type/FilterSelectorType.php", "/var/www/html/mautic/app/bundles/ReportBundle/Form/Type/FilterSelectorType.php");
    }
}
