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

/* @bundles/LeadBundle/Form/Type/FilterType.php */
class __TwigTemplate_aeb048d2a883a4d3d4bd6daa60e98c8f extends Template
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

use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Provider\\FormAdjustmentsProviderInterface;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class FilterType extends AbstractType
{
    public function __construct(
        private FormAdjustmentsProviderInterface \$formAdjustmentsProvider,
        private ListModel \$listModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$fieldChoices = \$this->listModel->getChoiceFields();

        \$builder->add(
            \x27glue\x27,
            ChoiceType::class,
            [
                \x27label\x27   => false,
                \x27choices\x27 => [
                    \x27mautic.lead.list.form.glue.and\x27 => \x27and\x27,
                    \x27mautic.lead.list.form.glue.or\x27  => \x27or\x27,
                ],
                \x27attr\x27 => [
                    \x27class\x27    => \x27label label-warm-gray not-chosen glue-select\x27,
                    \x27onchange\x27 => \x27Mautic.updateFilterPositioning(this)\x27,
                ],
            ]
        );

        \$formModifier = function (FormEvent \$event) use (\$fieldChoices): void {
            \$data        = (array) \$event->getData();
            \$form        = \$event->getForm();
            \$fieldAlias  = \$data[\x27field\x27] ?? \x27\x27;
            \$fieldObject = \$data[\x27object\x27] ?? \x27behaviors\x27;
            // Looking for behaviors for BC reasons as some filters were moved from \x27lead\x27 to \x27behaviors\x27.
            \$field       = \$fieldChoices[\$fieldObject][\$fieldAlias] ?? \$fieldChoices[\x27behaviors\x27][\$fieldAlias] ?? null;
            \$operators   = \$field[\x27operators\x27] ?? [];
            \$operator    = \$data[\x27operator\x27] ?? null;

            if (\$operators && !\$operator) {
                \$operator = array_key_first(\$operators);
            }

            // Keep legacy operators available for existing saved segments, but not for new filters.
            // @see https://github.com/mautic/mautic/pull/16012
            \$legacyOperators  = [OperatorOptions::INCLUDING_ALL, OperatorOptions::EXCLUDING_ALL];
            \$isLegacyOperator = null !== \$operator && in_array(\$operator, \$legacyOperators, true);

            if (\$isLegacyOperator && !in_array(\$operator, \$operators, true)) {
                \$deprecatedOperatorTypes = \$this->listModel->getOperatorsForFieldType([
                    \x27include\x27 => \$legacyOperators,
                ]);
                \$operators += array_filter(\$deprecatedOperatorTypes, static fn (\$v) => \$v === \$operator);
            }

            \$form->add(
                \x27operator\x27,
                ChoiceType::class,
                [
                    \x27label\x27   => false,
                    \x27choices\x27 => \$operators,
                    \x27attr\x27    => [
                        \x27class\x27    => \x27form-control not-chosen\x27,
                        \x27onchange\x27 => \x27Mautic.convertLeadFilterInput(this)\x27,
                    ],
                ]
            );

            \$form->add(
                \x27properties\x27,
                FilterPropertiesType::class,
                [
                    \x27label\x27 => false,
                ]
            );

            if (null === \$field) {
                // The field was probably deleted since the segment was created.
                // Do not show up the filter based on a deleted field.
                return;
            }

            \$filterPropertiesType = \$form->get(\x27properties\x27);

            \$this->setPropertiesFormData(\$filterPropertiesType, \$data);

            if (\$fieldAlias && \$operator) {
                \$this->formAdjustmentsProvider->adjustForm(
                    \$filterPropertiesType,
                    \$fieldAlias,
                    \$fieldObject,
                    \$operator,
                    \$field
                );
            }
        };

        \$builder->addEventListener(FormEvents::PRE_SET_DATA, \$formModifier);
        \$builder->addEventListener(FormEvents::PRE_SUBMIT, \$formModifier);
        \$builder->add(\x27field\x27, HiddenType::class);
        \$builder->add(\x27object\x27, HiddenType::class);
        \$builder->add(\x27type\x27, HiddenType::class);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27label\x27          => false,
                \x27error_bubbling\x27 => false,
            ]
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27fields\x27] = \$this->listModel->getChoiceFields();
    }

    public function getBlockPrefix(): string
    {
        return \x27leadlist_filter\x27;
    }

    /**
     * We have to ensure that the old data[filter] and data[display] will get to the properties form
     * to keep BC for segments created before the properties form was added and the fitler and display
     * fields were moved there.
     *
     * @param FormInterface<mixed> \$filterPropertiesType
     * @param mixed[]              \$data
     */
    private function setPropertiesFormData(FormInterface \$filterPropertiesType, array \$data): void
    {
        if (empty(\$data[\x27properties\x27])) {
            \$propertiesData = [
                \x27filter\x27  => \$data[\x27filter\x27] ?? null,
                \x27display\x27 => \$data[\x27display\x27] ?? null,
            ];
            \$filterPropertiesType->setData(\$propertiesData);
        } else {
            \$filterPropertiesType->setData(\$data[\x27properties\x27] ?? []);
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
        return "@bundles/LeadBundle/Form/Type/FilterType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/FilterType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/FilterType.php");
    }
}
