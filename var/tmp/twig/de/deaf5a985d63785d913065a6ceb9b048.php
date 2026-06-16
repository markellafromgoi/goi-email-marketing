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

/* @bundles/MarketplaceBundle/Service/RouteProvider.php */
class __TwigTemplate_6710822d88ffccd65533c9be3b438ea9 extends Template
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

namespace Mautic\\MarketplaceBundle\\Service;

use Symfony\\Component\\Routing\\RouterInterface;

class RouteProvider
{
    public const ROUTE_LIST = \x27mautic_marketplace_list\x27;

    public const ROUTE_DETAIL = \x27mautic_marketplace_detail\x27;

    public const ROUTE_INSTALL = \x27mautic_marketplace_install\x27;

    public const ROUTE_REMOVE = \x27mautic_marketplace_remove\x27;

    public const ROUTE_CLEAR_CACHE = \x27mautic_marketplace_clear_cache\x27;

    public function __construct(
        private RouterInterface \$router,
    ) {
    }

    public function buildListRoute(int \$page = 1): string
    {
        return \$this->router->generate(static::ROUTE_LIST, [\x27page\x27 => \$page]);
    }

    public function buildDetailRoute(string \$vendor, string \$package): string
    {
        return \$this->router->generate(
            static::ROUTE_DETAIL,
            [\x27vendor\x27 => \$vendor, \x27package\x27 => \$package]
        );
    }

    public function buildInstallRoute(string \$vendor, string \$package): string
    {
        return \$this->router->generate(
            static::ROUTE_DETAIL,
            [\x27vendor\x27 => \$vendor, \x27package\x27 => \$package]
        );
    }

    public function buildRemoveRoute(string \$vendor, string \$package): string
    {
        return \$this->router->generate(
            static::ROUTE_REMOVE,
            [\x27vendor\x27 => \$vendor, \x27package\x27 => \$package]
        );
    }

    public function buildClearCacheRoute(): string
    {
        return \$this->router->generate(
            static::ROUTE_CLEAR_CACHE
        );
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
        return "@bundles/MarketplaceBundle/Service/RouteProvider.php";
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
        return new Source("", "@bundles/MarketplaceBundle/Service/RouteProvider.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Service/RouteProvider.php");
    }
}
