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

/* @bundles/ProjectBundle/Event/EntityTypeModelMappingEvent.php */
class __TwigTemplate_cb967e79d9f11a02139e5b8592bf19a2 extends Template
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

use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * Event dispatched to allow bundles to extend entity type to model key mappings.
 */
final class EntityTypeModelMappingEvent extends Event
{
    /**
     * @param array<string, string> \$mappings
     */
    public function __construct(private array \$mappings = [])
    {
    }

    /**
     * Add a model key mapping.
     */
    public function addMapping(string \$entityType, string \$modelKey): void
    {
        \$this->mappings[\$entityType] = \$modelKey;
    }

    /**
     * Add multiple model key mappings.
     *
     * @param array<string, string> \$mappings
     */
    public function addMappings(array \$mappings): void
    {
        \$this->mappings = array_merge(\$this->mappings, \$mappings);
    }

    /**
     * Get all model key mappings.
     *
     * @return array<string, string>
     */
    public function getMappings(): array
    {
        return \$this->mappings;
    }

    /**
     * Get model key for entity type or return entity type if no mapping exists.
     */
    public function getModelKey(string \$entityType): string
    {
        return \$this->mappings[\$entityType] ?? \$entityType;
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
        return "@bundles/ProjectBundle/Event/EntityTypeModelMappingEvent.php";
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
        return new Source("", "@bundles/ProjectBundle/Event/EntityTypeModelMappingEvent.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Event/EntityTypeModelMappingEvent.php");
    }
}
