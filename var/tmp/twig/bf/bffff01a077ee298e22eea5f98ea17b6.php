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

/* @bundles/ProjectBundle/Event/EntityTypeDetailRouteEvent.php */
class __TwigTemplate_65e316303ef53399011b8743ed7f2813 extends Template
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

namespace Mautic\\ProjectBundle\\Event;

use Mautic\\ProjectBundle\\DTO\\DetailRoute;
use Symfony\\Contracts\\EventDispatcher\\Event;

final class EntityTypeDetailRouteEvent extends Event
{
    /**
     * @var array<string, ?DetailRoute>
     */
    private array \$routes = [];

    public function addRoute(string \$entityType, ?DetailRoute \$route): void
    {
        \$this->routes[\$entityType] = \$route;
    }

    public function getRoute(string \$entityType): ?DetailRoute
    {
        if (array_key_exists(\$entityType, \$this->routes)) {
            return \$this->routes[\$entityType];
        }

        // Default lives here (single place), not in the service or Twig.
        return new DetailRoute(\x27mautic_\x27.\$entityType.\x27_action\x27, \x27objectId\x27, [\x27objectAction\x27 => \x27view\x27]);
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
        return "@bundles/ProjectBundle/Event/EntityTypeDetailRouteEvent.php";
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
        return new Source("", "@bundles/ProjectBundle/Event/EntityTypeDetailRouteEvent.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Event/EntityTypeDetailRouteEvent.php");
    }
}
