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

/* @bundles/ProjectBundle/Event/EntityTypeNormalizationEvent.php */
class __TwigTemplate_f3efde753a870a7345133691223c1721 extends Template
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
 * Event dispatched to allow bundles to extend entity type normalization mappings.
 */
final class EntityTypeNormalizationEvent extends Event
{
    /**
     * @param array<string, string> \$mappings
     */
    public function __construct(private array \$mappings = [])
    {
    }

    /**
     * Add a normalization mapping.
     */
    public function addMapping(string \$from, string \$to): void
    {
        \$this->mappings[\$from] = \$to;
    }

    /**
     * Add multiple normalization mappings.
     *
     * @param array<string, string> \$mappings
     */
    public function addMappings(array \$mappings): void
    {
        \$this->mappings = array_merge(\$this->mappings, \$mappings);
    }

    /**
     * Get all normalization mappings.
     *
     * @return array<string, string>
     */
    public function getMappings(): array
    {
        return \$this->mappings;
    }

    /**
     * Get normalized entity type or return original if no mapping exists.
     */
    public function getNormalizedType(string \$entityType): string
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
        return "@bundles/ProjectBundle/Event/EntityTypeNormalizationEvent.php";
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
        return new Source("", "@bundles/ProjectBundle/Event/EntityTypeNormalizationEvent.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Event/EntityTypeNormalizationEvent.php");
    }
}
