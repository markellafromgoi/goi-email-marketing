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

/* @bundles/LeadBundle/Form/Type/DashboardSegmentsBuildTime.php */
class __TwigTemplate_ddbb5ded586654e9fe472a3574ab6717 extends Template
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

use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class DashboardSegmentsBuildTime extends AbstractType
{
    public function __construct(
        private ListModel \$segmentModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27order\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.core.order\x27,
                \x27choices\x27           => [
                    \x27mautic.widget.segments.build.time.shortest\x27 => \x27ASC\x27,
                    \x27mautic.widget.segments.build.time.longest\x27  => \x27DESC\x27,
                ],
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27empty_data\x27 => \x27\x27,
                \x27required\x27   => false,
            ]
        );

        \$lists    = \$this->segmentModel->getUserLists();
        \$segments = [];
        foreach (\$lists as \$list) {
            \$segments[\$list[\x27name\x27]] = \$list[\x27id\x27];
        }

        \$builder->add(\x27segments\x27, ChoiceType::class, [
            \x27label\x27             => \x27mautic.lead.list.filter\x27,
            \x27multiple\x27          => true,
            \x27choices\x27           => \$segments,
            \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
            \x27required\x27          => false,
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
        return "@bundles/LeadBundle/Form/Type/DashboardSegmentsBuildTime.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/DashboardSegmentsBuildTime.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/DashboardSegmentsBuildTime.php");
    }
}
