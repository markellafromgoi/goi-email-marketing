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

/* @bundles/StageBundle/Config/config.php */
class __TwigTemplate_eb5bc63cd027a8e90ade5c92d02cd387 extends Template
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
            \x27mautic_stage_index\x27 => [
                \x27path\x27       => \x27/stages/{page}\x27,
                \x27controller\x27 => \x27Mautic\\StageBundle\\Controller\\StageController::indexAction\x27,
            ],
            \x27mautic_stage_action\x27 => [
                \x27path\x27       => \x27/stages/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\StageBundle\\Controller\\StageController::executeAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_stagesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27stages\x27,
                \x27path\x27            => \x27/stages\x27,
                \x27controller\x27      => Mautic\\StageBundle\\Controller\\Api\\StageApiController::class,
            ],
            \x27mautic_api_stageddcontact\x27 => [
                \x27path\x27       => \x27/stages/{id}/contact/{contactId}/add\x27,
                \x27controller\x27 => \x27Mautic\\StageBundle\\Controller\\Api\\StageApiController::addContactAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_stageremovecontact\x27 => [
                \x27path\x27       => \x27/stages/{id}/contact/{contactId}/remove\x27,
                \x27controller\x27 => \x27Mautic\\StageBundle\\Controller\\Api\\StageApiController::removeContactAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27mautic.stages.menu.index\x27 => [
                \x27route\x27     => \x27mautic_stage_index\x27,
                \x27iconClass\x27 => \x27ri-barricade-fill flip-vertically\x27,
                \x27access\x27    => [\x27stage:stages:view\x27],
                \x27priority\x27  => 25,
            ],
        ],
    ],

    \x27categories\x27 => [
        \x27stage\x27 => [
            \x27class\x27 => Mautic\\StageBundle\\Entity\\Stage::class,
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
        return "@bundles/StageBundle/Config/config.php";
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
        return new Source("", "@bundles/StageBundle/Config/config.php", "/var/www/html/mautic/app/bundles/StageBundle/Config/config.php");
    }
}
