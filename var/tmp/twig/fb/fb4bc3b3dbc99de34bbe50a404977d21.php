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

/* @bundles/MarketplaceBundle/EventListener/MenuSubscriber.php */
class __TwigTemplate_e2236809a47d0e59e350aa0d8983e0d0 extends Template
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

namespace Mautic\\MarketplaceBundle\\EventListener;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\MenuEvent;
use Mautic\\MarketplaceBundle\\Security\\Permissions\\MarketplacePermissions;
use Mautic\\MarketplaceBundle\\Service\\Config;
use Mautic\\MarketplaceBundle\\Service\\RouteProvider;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class MenuSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private Config \$config,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::BUILD_MENU => [\x27onBuildMenu\x27, 9999],
        ];
    }

    public function onBuildMenu(MenuEvent \$event): void
    {
        if (\x27admin\x27 !== \$event->getType() || !\$this->config->marketplaceIsEnabled()) {
            return;
        }

        \$event->addMenuItems(
            [
                \x27priority\x27 => 81,
                \x27items\x27    => [
                    \x27marketplace.title\x27 => [
                        \x27id\x27        => \x27marketplace\x27,
                        \x27route\x27     => RouteProvider::ROUTE_LIST,
                        \x27access\x27    => MarketplacePermissions::CAN_VIEW_PACKAGES,
                        \x27parent\x27    => \x27mautic.core.integrations\x27,
                        \x27iconClass\x27 => \x27ri-shopping-bag-2-line\x27,
                        \x27priority\x27  => 16,
                    ],
                ],
            ]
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
        return "@bundles/MarketplaceBundle/EventListener/MenuSubscriber.php";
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
        return new Source("", "@bundles/MarketplaceBundle/EventListener/MenuSubscriber.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/EventListener/MenuSubscriber.php");
    }
}
