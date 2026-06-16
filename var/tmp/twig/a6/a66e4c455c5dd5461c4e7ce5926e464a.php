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

/* @bundles/MarketplaceBundle/Config/config.php */
class __TwigTemplate_f09009b6430fc09447297d177eb36cd1 extends Template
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

declare(strict_types=1);

use Mautic\\MarketplaceBundle\\Service\\Config;
use Mautic\\MarketplaceBundle\\Service\\RouteProvider;

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            RouteProvider::ROUTE_LIST => [
                \x27path\x27       => \x27/marketplace/{page}\x27,
                \x27controller\x27 => \x27Mautic\\MarketplaceBundle\\Controller\\Package\\ListController::listAction\x27,
                \x27method\x27     => \x27GET|POST\x27,
                \x27defaults\x27   => [\x27page\x27 => 1],
            ],
            RouteProvider::ROUTE_DETAIL => [
                \x27path\x27       => \x27/marketplace/detail/{vendor}/{package}\x27,
                \x27controller\x27 => \x27Mautic\\MarketplaceBundle\\Controller\\Package\\DetailController::viewAction\x27,
                \x27method\x27     => \x27GET\x27,
            ],
            RouteProvider::ROUTE_INSTALL => [
                \x27path\x27       => \x27/marketplace/install/{vendor}/{package}\x27,
                \x27controller\x27 => \x27Mautic\\MarketplaceBundle\\Controller\\Package\\InstallController::viewAction\x27,
                \x27method\x27     => \x27GET|POST\x27,
            ],
            RouteProvider::ROUTE_REMOVE => [
                \x27path\x27       => \x27/marketplace/remove/{vendor}/{package}\x27,
                \x27controller\x27 => \x27Mautic\\MarketplaceBundle\\Controller\\Package\\RemoveController::viewAction\x27,
                \x27method\x27     => \x27GET|POST\x27,
            ],
            RouteProvider::ROUTE_CLEAR_CACHE => [
                \x27path\x27       => \x27/marketplace/clear/cache\x27,
                \x27controller\x27 => \x27Mautic\\MarketplaceBundle\\Controller\\CacheController::clearAction\x27,
                \x27method\x27     => \x27GET\x27,
            ],
        ],
    ],
    \x27services\x27 => [
        \x27permissions\x27 => [
            \x27marketplace.permissions\x27 => [
                \x27class\x27     => Mautic\\MarketplaceBundle\\Security\\Permissions\\MarketplacePermissions::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                    \x27marketplace.service.config\x27,
                ],
            ],
        ],
        \x27api\x27 => [
            \x27marketplace.api.connection\x27 => [
                \x27class\x27     => Mautic\\MarketplaceBundle\\Api\\Connection::class,
                \x27arguments\x27 => [
                    \x27mautic.http.client\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
        ],
        \x27other\x27 => [
            \x27marketplace.service.plugin_collector\x27 => [
                \x27class\x27     => Mautic\\MarketplaceBundle\\Service\\PluginCollector::class,
                \x27arguments\x27 => [
                    \x27marketplace.api.connection\x27,
                    \x27marketplace.service.allowlist\x27,
                ],
            ],
            \x27marketplace.service.route_provider\x27 => [
                \x27class\x27     => RouteProvider::class,
                \x27arguments\x27 => [\x27router\x27],
            ],
            \x27marketplace.service.config\x27 => [
                \x27class\x27     => Config::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27marketplace.service.allowlist\x27 => [
                \x27class\x27     => Mautic\\MarketplaceBundle\\Service\\Allowlist::class,
                \x27arguments\x27 => [
                    \x27marketplace.service.config\x27,
                    \x27mautic.cache.provider\x27,
                    \x27mautic.http.client\x27,
                ],
            ],
        ],
    ],
    // NOTE: when adding new parameters here, please add them to the developer documentation as well:
    \x27parameters\x27 => [
        Config::MARKETPLACE_ENABLED                     => true,
        Config::MARKETPLACE_ALLOWLIST_URL               => \x27https://raw.githubusercontent.com/mautic/marketplace-allowlist/main/allowlist.json\x27,
        Config::MARKETPLACE_ALLOWLIST_CACHE_TTL_SECONDS => 3600,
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
        return "@bundles/MarketplaceBundle/Config/config.php";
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
        return new Source("", "@bundles/MarketplaceBundle/Config/config.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Config/config.php");
    }
}
