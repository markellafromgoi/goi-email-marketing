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

/* @bundles/CoreBundle/Form/Type/SortableListType.php */
class __TwigTemplate_7b01a9a625acfcdd5d20154dcc211df1 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\DataTransformer\\SortableListTransformer;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\Count;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class SortableListType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$constraints = (\$options[\x27option_required\x27]) ? [
            new Count(
                [
                    \x27minMessage\x27 => \x27mautic.form.lists.count\x27,
                    \x27min\x27        => 1,
                ]
            ),
        ] : [];

        if (\$options[\x27constraint_callback\x27] instanceof Callback) {
            \$constraints[] = \$options[\x27constraint_callback\x27];
        }

        if (\$options[\x27option_notblank\x27]) {
            \$options[\x27option_constraint\x27][] = new NotBlank(
                [\x27message\x27 => \x27mautic.form.lists.notblank\x27]
            );
        }

        \$builder->add(
            \$builder->create(
                \x27list\x27,
                CollectionType::class,
                [
                    \x27label\x27          => false,
                    \x27entry_type\x27     => (\$options[\x27with_labels\x27]) ? SortableValueLabelListType::class : \$options[\x27entry_type\x27],
                    \x27entry_options\x27  => [
                        \x27label\x27          => false,
                        \x27required\x27       => false,
                        \x27attr\x27           => [
                            \x27class\x27         => \x27form-control\x27,
                            \x27preaddon\x27      => \$options[\x27remove_icon\x27],
                            \x27preaddon_attr\x27 => [
                                \x27onclick\x27 => \$options[\x27remove_onclick\x27],
                            ],
                            \x27postaddon\x27     => \$options[\x27sortable\x27],
                        ],
                        \x27constraints\x27    => \$options[\x27option_constraint\x27],
                        \x27error_bubbling\x27 => true,
                    ],
                    \x27allow_add\x27      => true,
                    \x27allow_delete\x27   => true,
                    \x27prototype\x27      => true,
                    \x27constraints\x27    => \$constraints,
                    \x27error_bubbling\x27 => false,
                ]
            )
        )->addModelTransformer(new SortableListTransformer(\$options[\x27with_labels\x27], \$options[\x27key_value_pairs\x27]));
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27isSortable\x27]     = (!empty(\$options[\x27sortable\x27]));
        \$view->vars[\x27addValueButton\x27] = \$options[\x27add_value_button\x27];
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27remove_onclick\x27      => \x27Mautic.removeFormListOption(this);\x27,
                \x27option_required\x27     => true,
                \x27option_notblank\x27     => true,
                \x27constraint_callback\x27 => false,
                \x27remove_icon\x27         => \x27ri-close-line\x27,
                \x27sortable\x27            => \x27ri-draggable handle\x27,
                \x27with_labels\x27         => false,
                \x27entry_type\x27          => TextType::class,
                \x27add_value_button\x27    => \x27mautic.core.form.list.additem\x27,
                // Stores as [label => value] array instead of [list => [[label => the label, value => the value], ...]]
                \x27key_value_pairs\x27     => false,
                \x27option_constraint\x27   => [],
            ]
        );

        \$resolver->setDefined(
            [
                \x27sortable\x27,
                \x27remove_onclick\x27,
                \x27option_required\x27,
                \x27option_notblank\x27,
                \x27remove_icon\x27,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27sortablelist\x27;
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
        return "@bundles/CoreBundle/Form/Type/SortableListType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/SortableListType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/SortableListType.php");
    }
}
