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

/* @bundles/ReportBundle/Form/Type/ReportSettingsType.php */
class __TwigTemplate_b2a85d70027331f025e0500d688b539b extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class ReportSettingsType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27showGraphsAboveTable\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.report.report.form.display.graphs.above.table\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27filter-value\x27,
                ],
                \x27data\x27 => !empty(\$options[\x27data\x27][\x27showGraphsAboveTable\x27]) ? \$options[\x27data\x27][\x27showGraphsAboveTable\x27] : false,
            ]
        );

        \$builder->add(
            \x27showDynamicFilters\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.report.report.form.display.show.dynamic.filters\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27filter-value\x27,
                ],
                \x27data\x27 => !empty(\$options[\x27data\x27][\x27showDynamicFilters\x27]) ? \$options[\x27data\x27][\x27showDynamicFilters\x27] : false,
            ]
        );

        \$builder->add(
            \x27hideDateRangeFilter\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.report.report.form.display.hide.date.ranges\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27filter-value\x27,
                ],
                \x27data\x27 => !empty(\$options[\x27data\x27][\x27hideDateRangeFilter\x27]) ? \$options[\x27data\x27][\x27hideDateRangeFilter\x27] : false,
            ]
        );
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
        return "@bundles/ReportBundle/Form/Type/ReportSettingsType.php";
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
        return new Source("", "@bundles/ReportBundle/Form/Type/ReportSettingsType.php", "/var/www/html/mautic/app/bundles/ReportBundle/Form/Type/ReportSettingsType.php");
    }
}
