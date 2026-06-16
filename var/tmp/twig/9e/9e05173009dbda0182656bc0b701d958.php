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

/* @bundles/CoreBundle/Form/Type/DynamicListType.php */
class __TwigTemplate_4ce55cdd26ed4ac807c111fa0c3849cf extends Template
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

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\Count;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class DynamicListType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event): void {
                \$data = \$event->getData();

                // Reorder list in case keys were dynamically removed.
                if (is_array(\$data)) {
                    \$data = array_values(\$data);
                    \$event->setData(\$data);
                }
            }
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27isSortable\x27] = (!empty(\$options[\x27sortable\x27]));
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27remove_onclick\x27  => \x27Mautic.removeFormListOption(this);\x27,
                \x27option_required\x27 => true,
                \x27option_notblank\x27 => true,
                \x27remove_icon\x27     => \x27ri-close-line\x27,
                \x27sortable\x27        => \x27ri-more-2-line handle\x27,
                \x27label\x27           => false,
                \x27entry_options\x27   => [
                    \x27label\x27    => false,
                    \x27required\x27 => false,
                    \x27attr\x27     => [
                        \x27class\x27         => \x27form-control\x27,
                        \x27preaddon\x27      => fn (Options \$options) => \$options[\x27remove_icon\x27],
                        \x27preaddon_attr\x27 => fn (Options \$options): array => [
                            \x27onclick\x27 => \$options[\x27remove_onclick\x27],
                        ],
                        \x27postaddon\x27     => fn (Options \$options) => \$options[\x27sortable\x27],
                    ],

                    \x27constraints\x27    => fn (Options \$options): array => (\$options[\x27option_notblank\x27]) ? [
                        new NotBlank(
                            [\x27message\x27 => \x27mautic.form.lists.notblank\x27]
                        ),
                    ] : [],
                    \x27error_bubbling\x27 => true,
                ],
                \x27allow_add\x27       => true,
                \x27allow_delete\x27    => true,
                \x27prototype\x27       => true,
                \x27constraints\x27     => fn (Options \$options): array => (\$options[\x27option_required\x27]) ? [
                    new Count(
                        [
                            \x27minMessage\x27 => \x27mautic.form.lists.count\x27,
                            \x27min\x27        => 1,
                        ]
                    ),
                ] : [],
                \x27error_bubbling\x27  => false,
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
        return \x27dynamiclist\x27;
    }

    public function getParent(): ?string
    {
        return CollectionType::class;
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
        return "@bundles/CoreBundle/Form/Type/DynamicListType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/DynamicListType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/DynamicListType.php");
    }
}
