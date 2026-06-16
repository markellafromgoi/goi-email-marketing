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

/* @bundles/PluginBundle/Config/config.php */
class __TwigTemplate_a7f08bd6804f04890abe283644fc8c7c extends Template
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
            \x27mautic_integration_auth_callback_secure\x27 => [
                \x27path\x27       => \x27/plugins/integrations/authcallback/{integration}\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\AuthController::authCallbackAction\x27,
            ],
            \x27mautic_integration_auth_postauth_secure\x27 => [
                \x27path\x27       => \x27/plugins/integrations/authstatus/{integration}\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\AuthController::authStatusAction\x27,
            ],
            \x27mautic_plugin_index\x27 => [
                \x27path\x27       => \x27/plugins\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\PluginController::indexAction\x27,
            ],
            \x27mautic_plugin_config\x27 => [
                \x27path\x27       => \x27/plugins/config/{name}/{page}\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\PluginController::configAction\x27,
            ],
            \x27mautic_plugin_info\x27 => [
                \x27path\x27       => \x27/plugins/info/{name}\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\PluginController::infoAction\x27,
            ],
            \x27mautic_plugin_reload\x27 => [
                \x27path\x27       => \x27/plugins/reload\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\PluginController::reloadAction\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_integration_auth_user\x27 => [
                \x27path\x27       => \x27/plugins/integrations/authuser/{integration}\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\AuthController::authUserAction\x27,
            ],
            \x27mautic_integration_auth_callback\x27 => [
                \x27path\x27       => \x27/plugins/integrations/authcallback/{integration}\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\AuthController::authCallbackAction\x27,
            ],
            \x27mautic_integration_auth_postauth\x27 => [
                \x27path\x27       => \x27/plugins/integrations/authstatus/{integration}\x27,
                \x27controller\x27 => \x27Mautic\\PluginBundle\\Controller\\AuthController::authStatusAction\x27,
            ],
        ],
    ],
    \x27menu\x27 => [
        \x27admin\x27 => [
            \x27priority\x27 => 50,
            \x27items\x27    => [
                \x27mautic.plugin.plugins\x27 => [
                    \x27id\x27        => \x27mautic_plugin_root\x27,
                    \x27access\x27    => \x27plugin:plugins:manage\x27,
                    \x27route\x27     => \x27mautic_plugin_index\x27,
                    \x27parent\x27    => \x27mautic.core.integrations\x27,
                    \x27iconClass\x27 => \x27ri-plug-line\x27,
                ],
            ],
        ],
    ],

    \x27services\x27 => [
        \x27other\x27 => [
            \x27mautic.helper.integration\x27 => [
                \x27class\x27     => Mautic\\PluginBundle\\Helper\\IntegrationHelper::class,
                \x27arguments\x27 => [
                    \x27service_container\x27,
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.helper.paths\x27,
                    \x27mautic.helper.bundle\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27twig\x27,
                    \x27mautic.plugin.model.plugin\x27,
                ],
            ],
            \x27mautic.plugin.helper.reload\x27 => [
                \x27class\x27     => Mautic\\PluginBundle\\Helper\\ReloadHelper::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
        ],
        \x27facades\x27 => [
            \x27mautic.plugin.facade.reload\x27 => [
                \x27class\x27     => Mautic\\PluginBundle\\Facade\\ReloadFacade::class,
                \x27arguments\x27 => [
                    \x27mautic.plugin.model.plugin\x27,
                    \x27mautic.plugin.helper.reload\x27,
                    \x27translator\x27,
                ],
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
        return "@bundles/PluginBundle/Config/config.php";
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
        return new Source("", "@bundles/PluginBundle/Config/config.php", "/var/www/html/mautic/app/bundles/PluginBundle/Config/config.php");
    }
}
