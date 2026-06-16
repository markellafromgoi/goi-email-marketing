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

/* @bundles/CategoryBundle/Form/Type/CategoryListType.php */
class __TwigTemplate_ce20ce5ce6572e9751780178fcd2a1f7 extends Template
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

use Doctrine\\ORM\\EntityManager;
use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\CoreBundle\\Form\\DataTransformer\\IdToEntityModelTransformer;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class CategoryListType extends AbstractType
{
    public function __construct(
        private EntityManager \$em,
        private TranslatorInterface \$translator,
        private CategoryModel \$model,
        private RouterInterface \$router,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        if (true === \$options[\x27return_entity\x27]) {
            \$transformer = new IdToEntityModelTransformer(\$this->em, \\Mautic\\CategoryBundle\\Entity\\Category::class, \x27id\x27);
            \$builder->addModelTransformer(\$transformer);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27choices\x27 => function (Options \$options): array {
                \$createNew  = \$this->translator->trans(\x27mautic.category.createnew\x27);
                \$categories = \$this->model->getLookupResults(\$options[\x27bundle\x27], \x27\x27, 0);
                \$choices    = [];
                foreach (\$categories as \$l) {
                    \$choices[\$l[\x27title\x27].\x27 (\x27.\$l[\x27id\x27].\x27)\x27] = \$l[\x27id\x27];
                }
                \$choices[\$createNew] = \x27new\x27;

                return \$choices;
            },
            \x27label\x27             => \x27mautic.core.category\x27,
            \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
            \x27multiple\x27          => false,
            \x27placeholder\x27       => \x27mautic.core.form.uncategorized\x27,
            \x27attr\x27              => function (Options \$options): array {
                \$modalHeader = \$this->translator->trans(\x27mautic.category.header.new\x27);
                \$newUrl      = \$this->router->generate(\x27mautic_category_action\x27, [
                    \x27objectAction\x27 => \x27new\x27,
                    \x27bundle\x27       => \$options[\x27bundle\x27],
                    \x27inForm\x27       => 1,
                ]);

                return [
                    \x27class\x27    => \x27form-control category-select\x27,
                    \x27onchange\x27 => \"Mautic.loadAjaxModalBySelectValue(this, \x27new\x27, \x27{\$newUrl}\x27, \x27{\$modalHeader}\x27);\",
                ];
            },
            \x27required\x27      => false,
            \x27return_entity\x27 => true,
        ]);

        \$resolver->setRequired([\x27bundle\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27category\x27;
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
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
        return "@bundles/CategoryBundle/Form/Type/CategoryListType.php";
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
        return new Source("", "@bundles/CategoryBundle/Form/Type/CategoryListType.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Form/Type/CategoryListType.php");
    }
}
