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

/* @bundles/CoreBundle/Event/EntityExportEvent.php */
class __TwigTemplate_5503adafe76353bd6b0b6acbf8848389 extends Template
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

namespace Mautic\\CoreBundle\\Event;

use Symfony\\Contracts\\EventDispatcher\\Event;

final class EntityExportEvent extends Event
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private array \$entities     = [];
    /**
     * @var array<string, array<string, mixed>>
     */
    private array \$dependencies = [];

    public function __construct(private string \$entityName, private int \$entityId)
    {
    }

    public function getEntityName(): string
    {
        return \$this->entityName;
    }

    public function getEntityId(): int
    {
        return \$this->entityId;
    }

    /**
     * Add a single entity to the collection.
     *
     * @param array<string, mixed> \$entity
     */
    public function addEntity(string \$entityName, array \$entity): void
    {
        \$this->entities[\$entityName][] = \$entity;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function getEntities(): array
    {
        return \$this->entities;
    }

    /**
     * Add multiple entities to the collection.
     *
     * @param array<string, array<string, mixed>> \$entities
     */
    public function addEntities(array \$entities): void
    {
        \$this->entities = array_merge(\$this->entities, \$entities);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function getDependencies(): array
    {
        return \$this->dependencies;
    }

    /**
     * Add a single entity to the dependencies.
     *
     * @param array<string, mixed> \$entity
     */
    public function addDependencyEntity(string \$entityName, array \$entity): void
    {
        \$this->dependencies[\$entityName][] = \$entity;
    }

    /**
     * Add multiple entities to the dependencies.
     *
     * @param array<string, array<string, mixed>> \$entities
     */
    public function addDependencies(array \$entities): void
    {
        foreach (\$entities as \$entityName => \$entityList) {
            foreach (\$entityList as \$entity) {
                \$this->addDependencyEntity(\$entityName, \$entity);
            }
        }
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
        return "@bundles/CoreBundle/Event/EntityExportEvent.php";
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
        return new Source("", "@bundles/CoreBundle/Event/EntityExportEvent.php", "/var/www/html/mautic/app/bundles/CoreBundle/Event/EntityExportEvent.php");
    }
}
