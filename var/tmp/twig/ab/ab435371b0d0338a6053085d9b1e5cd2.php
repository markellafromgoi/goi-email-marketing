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

/* @bundles/ProjectBundle/Config/config.php */
class __TwigTemplate_d137d11f52676d31349999f79adc58d7 extends Template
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

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_project_index\x27 => [
                \x27path\x27       => \x27/projects/{page}\x27,
                \x27controller\x27 => \x27Mautic\\ProjectBundle\\Controller\\ProjectController::indexAction\x27,
            ],
            \x27mautic_project_action\x27 => [
                \x27path\x27       => \x27/projects/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\ProjectBundle\\Controller\\ProjectController::executeAction\x27,
            ],
        ],
    ],
    \x27menu\x27 => [
        \x27main\x27 => [
            \x27project.menu.index\x27 => [
                \x27id\x27        => Mautic\\ProjectBundle\\Controller\\ProjectController::ROUTE_INDEX,
                \x27route\x27     => Mautic\\ProjectBundle\\Controller\\ProjectController::ROUTE_INDEX,
                \x27access\x27    => Mautic\\ProjectBundle\\Security\\Permissions\\ProjectPermissions::CAN_VIEW,
                \x27iconClass\x27 => \x27ri-archive-stack-fill\x27,
                \x27priority\x27  => 1,
            ],
        ],
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ProjectBundle/Config/config.php";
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
        return new Source("", "@bundles/ProjectBundle/Config/config.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Config/config.php");
    }
}
