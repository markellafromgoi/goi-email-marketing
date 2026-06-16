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

/* @bundles/CoreBundle/Form/Type/EntityLookupType.php */
class __TwigTemplate_409a995b5fc01d1fa46b8a1a54c4b915 extends Template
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

use Doctrine\\DBAL\\Connection;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Form\\ChoiceLoader\\EntityLookupChoiceLoader;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class EntityLookupType extends AbstractType
{
    /**
     * @var EntityLookupChoiceLoader[]
     */
    private ?array \$choiceLoaders = null;

    /**
     * @param ModelFactory<object> \$modelFactory
     */
    public function __construct(
        private ModelFactory \$modelFactory,
        private TranslatorInterface \$translator,
        private Connection \$connection,
        private RouterInterface \$router,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        // Let the form builder notify us about initial/submitted choices
        \$formModifier = function (FormEvent \$event): void {
            \$options = \$event->getForm()->getConfig()->getOptions();
            \$model   = \$this->getModelName(\$options);
            \$this->choiceLoaders[\$model]->setOptions(\$options);
            \$this->choiceLoaders[\$model]->onFormPostSetData(\$event);
        };

        \$builder->addEventListener(
            FormEvents::POST_SET_DATA,
            \$formModifier
        );

        \$builder->addEventListener(
            FormEvents::POST_SUBMIT,
            \$formModifier
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27model\x27, \x27ajax_lookup_action\x27]);
        \$resolver->setDefined([\x27model_lookup_method\x27, \x27repo_lookup_method\x27, \x27lookup_arguments\x27, \x27model_key\x27]);
        \$resolver->setDefaults(
            [
                \x27modal_route\x27            => false,
                \x27modal_route_parameters\x27 => [\x27objectAction\x27 => \x27new\x27],
                \x27modal_header\x27           => \x27\x27,
                \x27force_popup\x27            => false,
                \x27entity_label_column\x27    => \x27name\x27,
                \x27entity_id_column\x27       => \x27id\x27,
                \x27choice_loader\x27          => function (Options \$options) {
                    // This class is defined as a service therefore the choice loader has to be unique per field that inherits this class as a parent
                    // if you have multiple lookup fields with same type then use different - 2 \x27key\x27 for all fields
                    \$model                       = \$this->getModelName(\$options);
                    \$this->choiceLoaders[\$model] = new EntityLookupChoiceLoader(
                        \$this->modelFactory,
                        \$this->translator,
                        \$this->connection,
                        \$options
                    );

                    return \$this->choiceLoaders[\$model];
                },
                \x27choice_translation_domain\x27 => false,
                \x27expanded\x27                  => false,
                \x27multiple\x27                  => false,
                \x27required\x27                  => false,
                \x27placeholder\x27               => \x27\x27,
            ]
        );
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$attr =
            [
                \x27class\x27              => \"form-control {\$options[\x27model\x27]}-select\",
                \x27data-chosen-lookup\x27 => \$options[\x27ajax_lookup_action\x27],
                \x27data-model\x27         => \$options[\x27model\x27],
            ];

        if (!empty(\$options[\x27modal_route\x27])) {
            \$attr = array_merge(
                \$attr,
                [
                    \x27data-new-route\x27          => \$this->router->generate(\$options[\x27modal_route\x27], \$options[\x27modal_route_parameters\x27]),
                    \x27data-header\x27             => \$options[\x27modal_header\x27] ? \$this->translator->trans(\$options[\x27modal_header\x27]) : \x27false\x27,
                    \x27data-chosen-placeholder\x27 => \$this->translator->trans(\x27mautic.core.lookup.search_options\x27, [], \x27javascript\x27),
                ]
            );
        }

        if (\$options[\x27force_popup\x27]) {
            \$attr[\x27data-popup\x27] = \x27true\x27;
        }

        \$view->vars[\x27attr\x27] = array_merge(\$view->vars[\x27attr\x27], \$attr);
    }

    /**
     * @param Options<mixed[]>|array<mixed> \$options
     */
    private function getModelName(\$options): string
    {
        \$key = \$options[\x27model_key\x27] ?? null;
        if (!\$key) {
            return \$options[\x27model\x27];
        }

        return sprintf(\x27%s.%s\x27, \$options[\x27model\x27], \$key);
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
        return "@bundles/CoreBundle/Form/Type/EntityLookupType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/EntityLookupType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/EntityLookupType.php");
    }
}
