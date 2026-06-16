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

/* @bundles/ReportBundle/Form/Type/AggregatorType.php */
class __TwigTemplate_7bdacb20b02d8e2f5ffdd9163ae0d6ea extends Template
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
class AggregatorType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27function\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \$this->translator->trans(\x27mautic.report.report.label.aggregators.count\x27) => \x27COUNT\x27,
                    \$this->translator->trans(\x27mautic.report.report.label.aggregators.avg\x27)   => \x27AVG\x27,
                    \$this->translator->trans(\x27mautic.report.report.label.aggregators.sum\x27)   => \x27SUM\x27,
                    \$this->translator->trans(\x27mautic.report.report.label.aggregators.min\x27)   => \x27MIN\x27,
                    \$this->translator->trans(\x27mautic.report.report.label.aggregators.max\x27)   => \x27MAX\x27,
                ],
                \x27expanded\x27    => false,
                \x27multiple\x27    => false,
                \x27label\x27       => \x27mautic.report.function\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27 => false,
                \x27required\x27    => false,
                \x27attr\x27        => [
                    \x27class\x27 => \x27form-control not-chosen\x27,
                ],
            ]
        );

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
        return "@bundles/ReportBundle/Form/Type/AggregatorType.php";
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
        return new Source("", "@bundles/ReportBundle/Form/Type/AggregatorType.php", "/var/www/html/mautic/app/bundles/ReportBundle/Form/Type/AggregatorType.php");
    }
}
