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

/* @bundles/DashboardBundle/Config/config.php */
class __TwigTemplate_0e246351e0a5e686a05ea8d48f0bad3b extends Template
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
            \x27mautic_dashboard_index\x27 => [
                \x27path\x27       => \x27/dashboard\x27,
                \x27controller\x27 => \x27Mautic\\DashboardBundle\\Controller\\DashboardController::indexAction\x27,
            ],
            \x27mautic_dashboard_widget\x27 => [
                \x27path\x27       => \x27/dashboard/widget/{widgetId}\x27,
                \x27controller\x27 => \x27Mautic\\DashboardBundle\\Controller\\DashboardController::widgetAction\x27,
            ],
            \x27mautic_dashboard_action\x27 => [
                \x27path\x27       => \x27/dashboard/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\DashboardBundle\\Controller\\DashboardController::executeAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_widget_types\x27 => [
                \x27path\x27       => \x27/data\x27,
                \x27controller\x27 => \x27Mautic\\DashboardBundle\\Controller\\Api\\WidgetApiController::getTypesAction\x27,
            ],
            \x27mautic_widget_data\x27 => [
                \x27path\x27       => \x27/data/{type}\x27,
                \x27controller\x27 => \x27Mautic\\DashboardBundle\\Controller\\Api\\WidgetApiController::getDataAction\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27priority\x27 => 100,
            \x27items\x27    => [
                \x27mautic.dashboard.menu.index\x27 => [
                    \x27route\x27     => \x27mautic_dashboard_index\x27,
                    \x27iconClass\x27 => \x27ri-funds-fill\x27,
                ],
            ],
        ],
    ],
    \x27services\x27 => [
        \x27other\x27 => [
            \x27mautic.dashboard.widget\x27 => [
                \x27class\x27     => Mautic\\DashboardBundle\\Dashboard\\Widget::class,
                \x27arguments\x27 => [
                    \x27mautic.dashboard.model.dashboard\x27,
                    \x27mautic.helper.user\x27,
                    \x27request_stack\x27,
                ],
            ],
        ],
    ],
    \x27parameters\x27 => [
        \x27dashboard_import_dir\x27      => \x27%mautic.application_dir%/app/assets/dashboards\x27,
        \x27dashboard_import_user_dir\x27 => \x27%mautic.application_dir%/media/dashboards\x27,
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
        return "@bundles/DashboardBundle/Config/config.php";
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
        return new Source("", "@bundles/DashboardBundle/Config/config.php", "/var/www/html/mautic/app/bundles/DashboardBundle/Config/config.php");
    }
}
