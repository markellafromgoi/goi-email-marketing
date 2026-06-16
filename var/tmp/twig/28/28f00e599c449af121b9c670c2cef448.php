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

/* @bundles/LeadBundle/Form/Type/ConfigCompanyType.php */
class __TwigTemplate_f8f02c809c4ad45fb45a4a431b373b2b extends Template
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

use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class ConfigCompanyType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27company_unique_identifiers_operator\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \x27mautic.core.config.contact_unique_identifiers_operator.or\x27    => CompositeExpression::TYPE_OR,
                    \x27mautic.core.config.contact_unique_identifiers_operator.and\x27   => CompositeExpression::TYPE_AND,
                ],
                \x27label\x27             => \x27mautic.core.config.unique_identifiers_operator\x27,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.unique_identifiers_operator.tooltip\x27,
                ],
                \x27placeholder\x27       => false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27companyconfig\x27;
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
        return "@bundles/LeadBundle/Form/Type/ConfigCompanyType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/ConfigCompanyType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/ConfigCompanyType.php");
    }
}
