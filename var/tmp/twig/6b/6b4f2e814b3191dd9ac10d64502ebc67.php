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

/* @bundles/LeadBundle/Form/Type/CompanyChangeScoreActionType.php */
class __TwigTemplate_3d5b00a3c6c7a4654f9d2b738211946a extends Template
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
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotEqualTo;

/**
 * @extends AbstractType<mixed>
 */
class CompanyChangeScoreActionType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27score\x27,
            NumberType::class,
            [
                \x27label\x27       => \x27mautic.lead.lead.events.changecompanyscore\x27,
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27scale\x27       => 0,
                \x27data\x27        => \$options[\x27data\x27][\x27score\x27] ?? 0,
                \x27constraints\x27 => [
                    new NotEqualTo(
                        [
                            \x27value\x27   => 0,
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27scorecontactscompanies_action\x27;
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
        return "@bundles/LeadBundle/Form/Type/CompanyChangeScoreActionType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CompanyChangeScoreActionType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CompanyChangeScoreActionType.php");
    }
}
