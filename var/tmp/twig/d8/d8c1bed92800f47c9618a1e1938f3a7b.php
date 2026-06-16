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

/* @bundles/PageBundle/Form/Type/DashboardHitsInTimeWidgetType.php */
class __TwigTemplate_f2e3fcc321f13b2cceb0f1f61194ddab extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class DashboardHitsInTimeWidgetType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27flag\x27, ChoiceType::class, [
            \x27label\x27   => \x27mautic.page.visit.flag.filter\x27,
            \x27choices\x27 => [
                \x27mautic.page.show.total.visits\x27            => \x27\x27,
                \x27mautic.page.show.unique.visits\x27           => \x27unique\x27,
                \x27mautic.page.show.unique.and.total.visits\x27 => \x27total_and_unique\x27,
            ],
            \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
            \x27empty_data\x27        => \x27\x27,
            \x27required\x27          => false,
        ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27page_dashboard_hits_in_time_widget\x27;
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
        return "@bundles/PageBundle/Form/Type/DashboardHitsInTimeWidgetType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/DashboardHitsInTimeWidgetType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/DashboardHitsInTimeWidgetType.php");
    }
}
