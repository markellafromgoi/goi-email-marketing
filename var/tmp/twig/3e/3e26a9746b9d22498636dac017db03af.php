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

/* @bundles/CoreBundle/CoreEvents.php */
class __TwigTemplate_dabcba3377988822b62ab8f47cfda595 extends Template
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

namespace Mautic\\CoreBundle;

final class CoreEvents
{
    /**
     * The mautic.build_menu event is thrown to render menu items.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\MenuEvent instance.
     *
     * @var string
     */
    public const BUILD_MENU = \x27mautic.build_menu\x27;

    /**
     * The mautic.build_route event is thrown to build Mautic bundle routes.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\RouteEvent instance.
     *
     * @var string
     */
    public const BUILD_ROUTE = \x27mautic.build_route\x27;

    /**
     * The mautic.global_search event is thrown to build global search results from applicable bundles.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\GlobalSearchEvent instance.
     *
     * @var string
     */
    public const GLOBAL_SEARCH = \x27mautic.global_search\x27;

    /**
     * The mautic.list_stats event is thrown to build statistical results from applicable bundles/database tables.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\StatsEvent instance.
     *
     * @var string
     */
    public const LIST_STATS = \x27mautic.list_stats\x27;

    /**
     * The mautic.build_command_list event is thrown to build global search\x27s autocomplete list.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\CommandListEvent instance.
     *
     * @var string
     */
    public const BUILD_COMMAND_LIST = \x27mautic.build_command_list\x27;

    /**
     * The mautic.on_fetch_icons event is thrown to fetch icons of menu items.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\IconEvent instance.
     *
     * @var string
     */
    public const FETCH_ICONS = \x27mautic.on_fetch_icons\x27;

    /**
     * The mautic.pre_upgrade is dispatched before an upgrade.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\UpgradeEvent instance.
     *
     * @var string
     */
    public const PRE_UPGRADE = \x27mautic.pre_upgrade\x27;

    /**
     * The mautic.post_upgrade is dispatched after an upgrade.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\UpgradeEvent instance.
     *
     * @var string
     */
    public const POST_UPGRADE = \x27mautic.post_upgrade\x27;

    /**
     * The mautic.build_embeddable_js event is dispatched to allow plugins to extend the mautic tracking js.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\BuildJsEvent instance.
     *
     * @var string
     */
    public const BUILD_MAUTIC_JS = \x27mautic.build_embeddable_js\x27;

    /**
     * The mautic.maintenance_cleanup_data event is dispatched to purge old data.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\MaintenanceEvent instance.
     *
     * @var string
     */
    public const MAINTENANCE_CLEANUP_DATA = \x27mautic.maintenance_cleanup_data\x27;

    /**
     * The mautic.view_inject_custom_buttons event is dispatched to inject custom buttons into Mautic\x27s UI by plugins/other bundles.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\CustomButtonEvent instance.
     *
     * @var string
     */
    public const VIEW_INJECT_CUSTOM_BUTTONS = \x27mautic.view_inject_custom_buttons\x27;

    /**
     * The mautic.view_inject_custom_content event is dispatched by views to collect custom content to be injected in UIs.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\CustomContentEvent instance.
     *
     * @var string
     */
    public const VIEW_INJECT_CUSTOM_CONTENT = \x27mautic.view_inject_custom_content\x27;

    /**
     * The mautic.view_inject_custom_template event is dispatched when a template is to be rendered giving opportunity to change template or
     * vars.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\CustomTemplateEvent instance.
     *
     * @var string
     */
    public const VIEW_INJECT_CUSTOM_TEMPLATE = \x27mautic.view_inject_custom_template\x27;

    /**
     * The mautic.view_inject_custom_assets event is dispatched when assets are rendered.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\CustomAssetsEvent instance.
     *
     * @var string
     */
    public const VIEW_INJECT_CUSTOM_ASSETS = \x27mautic.view_inject_custom_assets\x27;

    /**
     * The mautic.on_generated_columns_build event is dispatched when a list of generated columns is being built.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\GeneratedColumnsEvent instance.
     *
     * @var string
     */
    public const ON_GENERATED_COLUMNS_BUILD = \x27mautic.on_generated_columns_build\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/CoreEvents.php";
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
        return new Source("", "@bundles/CoreBundle/CoreEvents.php", "/var/www/html/mautic/app/bundles/CoreBundle/CoreEvents.php");
    }
}
