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

/* @bundles/ConfigBundle/Config/config.php */
class __TwigTemplate_1ac251952e518a8af0183a1429fa6048 extends Template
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
            \x27mautic_config_action\x27 => [
                \x27path\x27       => \x27/config/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\ConfigBundle\\Controller\\ConfigController::executeAction\x27,
            ],
            \x27mautic_sysinfo_index\x27 => [
                \x27path\x27       => \x27/sysinfo\x27,
                \x27controller\x27 => \x27Mautic\\ConfigBundle\\Controller\\SysinfoController::indexAction\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27admin\x27 => [
            \x27mautic.config.menu.index\x27 => [
                \x27route\x27           => \x27mautic_config_action\x27,
                \x27routeParameters\x27 => [\x27objectAction\x27 => \x27edit\x27],
                \x27iconClass\x27       => \x27ri-settings-5-line\x27,
                \x27id\x27              => \x27mautic_config_index\x27,
                \x27parent\x27          => \x27mautic.core.general\x27,
                \x27access\x27          => \x27admin\x27,
                \x27priority\x27        => 16,
            ],
            \x27mautic.sysinfo.menu.index\x27 => [
                \x27route\x27     => \x27mautic_sysinfo_index\x27,
                \x27iconClass\x27 => \x27ri-information-2-line\x27,
                \x27id\x27        => \x27mautic_sysinfo_index\x27,
                \x27parent\x27    => \x27mautic.core.general\x27,
                \x27access\x27    => \x27admin\x27,
                \x27priority\x27  => 04,
                \x27checks\x27    => [
                    \x27parameters\x27 => [
                        \x27sysinfo_disabled\x27 => false,
                    ],
                ],
            ],
        ],
    ],

    \x27parameters\x27 => [
        \x27config_allowed_parameters\x27 => [
            \x27kernel.project_dir\x27,
            \x27kernel.logs_dir\x27,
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
        return "@bundles/ConfigBundle/Config/config.php";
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
        return new Source("", "@bundles/ConfigBundle/Config/config.php", "/var/www/html/mautic/app/bundles/ConfigBundle/Config/config.php");
    }
}
