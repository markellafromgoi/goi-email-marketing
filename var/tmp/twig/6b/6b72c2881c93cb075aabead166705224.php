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

/* @bundles/CategoryBundle/Form/Type/CategoryType.php */
class __TwigTemplate_3e65ee1bd2df46def0a7f8a36f66b145 extends Template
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

namespace Mautic\\CategoryBundle\\Form\\Type;

use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Category>
 */
class CategoryType extends AbstractType
{
    public function __construct(
        private RequestStack \$requestStack,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27category.category\x27, \$options));

        if (!\$options[\x27data\x27]->getId()) {
            // Do not allow custom bundle
            if (true == \$options[\x27show_bundle_select\x27]) {
                // Create new category from category bundle - let user select the bundle
                \$selected = \$this->requestStack->getSession()->get(\x27mautic.category.type\x27, \x27category\x27);
                \$builder->add(
                    \x27bundle\x27,
                    CategoryBundlesType::class,
                    [
                        \x27label\x27      => \x27mautic.core.type\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                        \x27required\x27   => true,
                        \x27data\x27       => \$selected,
                    ]
                );
            } else {
                // Create new category directly from another bundle - preset bundle
                \$builder->add(
                    \x27bundle\x27,
                    HiddenType::class,
                    [
                        \x27data\x27 => \$options[\x27bundle\x27],
                    ]
                );
            }
        }

        \$builder->add(
            \x27title\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.title\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27description\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.description\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27alias\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.alias\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.category.form.alias.help\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27color\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.color\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27data-toggle\x27 => \x27color\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27label\x27 => \x27mautic.core.form.available\x27,
        ]);

        \$builder->add(
            \x27inForm\x27,
            HiddenType::class,
            [
                \x27mapped\x27 => false,
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class,
            [
                \x27apply_text\x27 => false,
            ]);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27         => Category::class,
                \x27show_bundle_select\x27 => false,
                \x27bundle\x27             => function (Options \$options) {
                    if (!\$bundle = \$options[\x27data\x27]->getBundle()) {
                        \$bundle = \x27category\x27;
                    }

                    return \$bundle;
                },
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27category_form\x27;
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
        return "@bundles/CategoryBundle/Form/Type/CategoryType.php";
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
        return new Source("", "@bundles/CategoryBundle/Form/Type/CategoryType.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Form/Type/CategoryType.php");
    }
}
