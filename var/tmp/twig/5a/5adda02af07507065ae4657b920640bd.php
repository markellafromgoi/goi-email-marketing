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

/* @bundles/LeadBundle/Form/Type/DashboardLeadsInTimeWidgetType.php */
class __TwigTemplate_0977221fbd0242681843bd4afa8d245f extends Template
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

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class DashboardLeadsInTimeWidgetType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27flag\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.list.filter\x27,
                \x27choices\x27           => [
                    \x27mautic.lead.show.all\x27                               => \x27\x27,
                    \x27mautic.lead.show.identified\x27                        => \x27identified\x27,
                    \x27mautic.lead.show.anonymous\x27                         => \x27anonymous\x27,
                    \x27mautic.lead.show.identified.vs.anonymous\x27           => \x27identifiedVsAnonymous\x27,
                    \x27mautic.lead.show.top\x27                               => \x27top\x27,
                    \x27mautic.lead.show.top.leads.identified.vs.anonymous\x27 => \x27topIdentifiedVsAnonymous\x27,
                ],
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27empty_data\x27 => \x27\x27,
                \x27required\x27   => false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27lead_dashboard_leads_in_time_widget\x27;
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
        return "@bundles/LeadBundle/Form/Type/DashboardLeadsInTimeWidgetType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/DashboardLeadsInTimeWidgetType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/DashboardLeadsInTimeWidgetType.php");
    }
}
