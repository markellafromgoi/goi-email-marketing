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

/* @bundles/ReportBundle/Form/Type/TableOrderType.php */
class __TwigTemplate_af5d1ea5150f697f6d0a7d895440020a extends Template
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

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class TableOrderType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        // Build a list of columns
        \$builder->add(
            \x27column\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => array_flip(\$options[\x27columnList\x27]),
                \x27expanded\x27          => false,
                \x27multiple\x27          => false,
                \x27label\x27             => \x27mautic.report.report.label.filtercolumn\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27       => false,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27 => \x27form-control\x27,
                ],
            ]
        );

        // Direction
        \$builder->add(
            \x27direction\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \$this->translator->trans(\x27mautic.report.report.label.tableorder_dir.asc\x27)  => \x27ASC\x27,
                    \$this->translator->trans(\x27mautic.report.report.label.tableorder_dir.desc\x27) => \x27DESC\x27,
                ],
                \x27expanded\x27    => false,
                \x27multiple\x27    => false,
                \x27label\x27       => \x27mautic.core.order\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27 => false,
                \x27required\x27    => false,
                \x27attr\x27        => [
                    \x27class\x27 => \x27form-control not-chosen\x27,
                ],
            ]
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars = array_replace(\$view->vars, [
            \x27columnList\x27 => \$options[\x27columnList\x27],
        ]);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27columnList\x27 => [],
        ]);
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
        return "@bundles/ReportBundle/Form/Type/TableOrderType.php";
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
        return new Source("", "@bundles/ReportBundle/Form/Type/TableOrderType.php", "/var/www/html/mautic/app/bundles/ReportBundle/Form/Type/TableOrderType.php");
    }
}
