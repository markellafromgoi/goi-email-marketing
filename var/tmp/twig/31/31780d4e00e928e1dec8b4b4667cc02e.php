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

/* @bundles/ReportBundle/Form/Type/DynamicFiltersType.php */
class __TwigTemplate_5dbb55cc82ca65ac9a4c701e1bb43b55 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\ButtonGroupType;
use Mautic\\ReportBundle\\Builder\\MauticReportBuilder;
use Mautic\\ReportBundle\\Entity\\Report;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateTimeType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class DynamicFiltersType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        foreach (\$options[\x27report\x27]->getFilters() as \$filter) {
            if (isset(\$filter[\x27dynamic\x27]) && 1 === \$filter[\x27dynamic\x27]) {
                \$column     = \$filter[\x27column\x27];
                \$definition = \$options[\x27filterDefinitions\x27]->definitions[\$column];

                \$operatorGroup = \$definition[\x27operatorGroup\x27] ?? \$definition[\x27type\x27];

                if (!array_key_exists(\$operatorGroup, MauticReportBuilder::OPERATORS)) {
                    \$operatorGroup = \x27default\x27;
                }

                \$operatorLabelKey = \$definition[\x27operators\x27][\$filter[\x27condition\x27]] ?? MauticReportBuilder::OPERATORS[\$operatorGroup][\$filter[\x27condition\x27]] ?? null;
                \$operatorLabel    = \$operatorLabelKey ? \$this->translator->trans(\$operatorLabelKey) : null;

                \$label = \$definition[\x27label\x27];
                if (\$operatorLabel) {
                    \$label .= \x27 (\x27.\$operatorLabel.\x27)\x27;
                }

                \$args = [
                    \x27label\x27      => \$label,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27onchange\x27 => \"Mautic.filterTableData(\x27report.\".\$options[\x27report\x27]->getId().\"\x27,\x27\".\$column.\"\x27,mQuery(this).val(),\x27list\x27,\x27.report-content\x27);\",
                    ],
                    \x27required\x27 => false,
                ];

                if (!empty(\$filter[\x27value\x27])) {
                    \$args[\x27attr\x27][\x27placeholder\x27] = \$filter[\x27value\x27];
                } elseif (!empty(\$definition[\x27defaultValue\x27])) {
                    \$args[\x27attr\x27][\x27placeholder\x27] = \$definition[\x27defaultValue\x27];
                }

                switch (\$definition[\x27type\x27]) {
                    case \x27bool\x27:
                    case \x27boolean\x27:
                        \$type            = ButtonGroupType::class;
                        \$args[\x27choices\x27] = [
                            [
                                \x27mautic.core.form.no\x27      => false,
                                \x27mautic.core.form.yes\x27     => true,
                                \x27mautic.core.filter.clear\x27 => \x272\x27,
                            ],
                        ];

                        if (isset(\$options[\x27data\x27][\$definition[\x27alias\x27]])) {
                            \$args[\x27data\x27] = (1 == (int) \$options[\x27data\x27][\$definition[\x27alias\x27]]);
                        } elseif (isset(\$filter[\x27value\x27]) && \x27\x27 !== \$filter[\x27value\x27]) {
                            \$args[\x27data\x27] = (int) \$filter[\x27value\x27];
                        }
                        break;
                    case \x27date\x27:
                        \$type           = DateType::class;
                        \$args[\x27input\x27]  = \x27string\x27;
                        \$args[\x27widget\x27] = \x27single_text\x27;
                        \$args[\x27html5\x27]  = false;
                        \$args[\x27format\x27] = \x27y-MM-dd\x27;
                        \$args[\x27attr\x27][\x27class\x27] .= \x27 datepicker\x27;
                        break;
                    case \x27datetime\x27:
                        \$type           = DateTimeType::class;
                        \$args[\x27input\x27]  = \x27string\x27;
                        \$args[\x27widget\x27] = \x27single_text\x27;
                        \$args[\x27html5\x27]  = false;
                        \$args[\x27format\x27] = \x27y-MM-dd HH:mm:ss\x27;
                        \$args[\x27attr\x27][\x27class\x27] .= \x27 datetimepicker\x27;
                        break;
                    case \x27multiselect\x27:
                        \$args[\x27multiple\x27]         = true;
                        // no break
                    case \x27select\x27:
                        \$type            = ChoiceType::class;
                        \$args[\x27choices\x27] = array_flip(\$definition[\x27list\x27]);
                        break;
                    default:
                        \$type = TextType::class;
                        break;
                }

                \$builder->add(\$definition[\x27alias\x27], \$type, \$args);
            }
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27report_dynamicfilters\x27;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27filterDefinitions\x27 => [],
                \x27report\x27            => new Report(),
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
        return "@bundles/ReportBundle/Form/Type/DynamicFiltersType.php";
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
        return new Source("", "@bundles/ReportBundle/Form/Type/DynamicFiltersType.php", "/var/www/html/mautic/app/bundles/ReportBundle/Form/Type/DynamicFiltersType.php");
    }
}
