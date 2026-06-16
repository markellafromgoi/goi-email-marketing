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

/* @bundles/StageBundle/EventListener/EntityTypeDetailRouteSubscriber.php */
class __TwigTemplate_7d2323ec0d71f8a47966761c369b0a32 extends Template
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

namespace Mautic\\StageBundle\\EventListener;

use Mautic\\ProjectBundle\\DTO\\DetailRoute;
use Mautic\\ProjectBundle\\Event\\EntityTypeDetailRouteEvent;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class EntityTypeDetailRouteSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            EntityTypeDetailRouteEvent::class => \x27onEntityTypeDetailRoute\x27,
        ];
    }

    public function onEntityTypeDetailRoute(EntityTypeDetailRouteEvent \$event): void
    {
        \$event->addRoute(\x27stage\x27, new DetailRoute(
            \x27mautic_stage_action\x27,
            \x27objectId\x27,
            [\x27objectAction\x27 => \x27edit\x27]
        ));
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
        return "@bundles/StageBundle/EventListener/EntityTypeDetailRouteSubscriber.php";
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
        return new Source("", "@bundles/StageBundle/EventListener/EntityTypeDetailRouteSubscriber.php", "/var/www/html/mautic/app/bundles/StageBundle/EventListener/EntityTypeDetailRouteSubscriber.php");
    }
}
