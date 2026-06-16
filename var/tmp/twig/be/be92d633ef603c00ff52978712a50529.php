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

/* @bundles/CoreBundle/Event/EntityImportEvent.php */
class __TwigTemplate_c9f68c7ff2e972ef74cd5f5118d61068 extends Template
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

final class EntityImportEvent extends Event
{
    /**
     * @var array<int, int>
     */
    private array \$idMap = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private array \$dependencies = [];

    public const UPDATE = \x27update\x27;
    public const NEW    = \x27new\x27;
    public const ERRORS = \x27errors\x27;

    /**
     * @var array<string, array<string, mixed>>
     */
    private array \$status = [
        self::UPDATE => [],
        self::NEW    => [],
        self::ERRORS => [],
    ];

    /** @phpstan-ignore-next-line */
    public function __construct(private string \$entityName, private array \$data, private ?int \$userId)
    {
    }

    public function getEntityName(): string
    {
        return \$this->entityName;
    }

    /**
     * @return mixed[]
     */
    public function getEntityData(): array
    {
        return \$this->data;
    }

    public function getUserId(): ?int
    {
        return \$this->userId;
    }

    public function addEntityIdMap(int \$originalId, int \$newId): void
    {
        \$this->idMap[\$originalId] = \$newId;
    }

    /**
     * @return array<int, int>
     */
    public function getEntityIdMap(): array
    {
        return \$this->idMap;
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
        \$this->dependencies = array_merge(\$this->dependencies, \$entities);
    }

    /**
     * @param array<string, mixed> \$value
     */
    public function setStatus(string \$key, array \$value): void
    {
        \$this->status[\$key] = \$value;
    }

    /**
     * @return mixed|null
     */
    public function getStatus(): mixed
    {
        return \$this->status ?? null;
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
        return "@bundles/CoreBundle/Event/EntityImportEvent.php";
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
        return new Source("", "@bundles/CoreBundle/Event/EntityImportEvent.php", "/var/www/html/mautic/app/bundles/CoreBundle/Event/EntityImportEvent.php");
    }
}
