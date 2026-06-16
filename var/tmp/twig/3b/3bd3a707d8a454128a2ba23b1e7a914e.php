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

/* @bundles/LeadBundle/Form/Type/AddToCompanyActionType.php */
class __TwigTemplate_164c4a322a4c13d65d79fc16691a8e00 extends Template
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
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ButtonType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class AddToCompanyActionType extends AbstractType
{
    public function __construct(
        protected RouterInterface \$router,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27company\x27,
            CompanyListType::class,
            [
                \x27multiple\x27    => false,
                \x27required\x27    => true,
                \x27modal_route\x27 => false,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.company.choosecompany.notblank\x27]
                    ),
                ],
            ]
        );

        \$windowUrl = \$this->router->generate(
            \x27mautic_company_action\x27,
            [
                \x27objectAction\x27 => \x27new\x27,
                \x27contentOnly\x27  => 1,
                \x27updateSelect\x27 => \x27campaignevent_properties_company\x27,
            ]
        );

        \$builder->add(
            \x27newCompanyButton\x27,
            ButtonType::class,
            [
                \x27attr\x27 => [
                    \x27class\x27   => \x27btn btn-primary btn-nospin\x27,
                    \x27onclick\x27 => \x27Mautic.loadNewWindow({\"windowUrl\": \"\x27.\$windowUrl.\x27\"})\x27,
                    \x27icon\x27    => \x27ri-add-line\x27,
                ],
                \x27label\x27 => \x27mautic.company.new.company\x27,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27addtocompany_action\x27;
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
        return "@bundles/LeadBundle/Form/Type/AddToCompanyActionType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/AddToCompanyActionType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/AddToCompanyActionType.php");
    }
}
