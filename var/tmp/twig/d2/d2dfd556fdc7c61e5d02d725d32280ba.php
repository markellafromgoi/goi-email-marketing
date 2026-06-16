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

/* @bundles/CoreBundle/Event/EntityImportAnalyzeEvent.php */
class __TwigTemplate_ec642df62d8645be035a2c4e2f49fb63 extends Template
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

final class EntityImportAnalyzeEvent extends Event
{
    /**
     * @var array<string, mixed>
     */
    private array \$summary = [];

    /**
     * @param array<string, mixed> \$data
     */
    public function __construct(private string \$entityName, private array \$data)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function getEntityData(): array
    {
        return \$this->data;
    }

    public function getEntityName(): string
    {
        return \$this->entityName;
    }

    /**
     * @param array<string, mixed> \$value
     */
    public function setSummary(string \$key, array \$value): void
    {
        \$this->summary[\$key] = \$value;
    }

    /**
     * @return array<string, mixed>
     */
    public function getSummary(): ?array
    {
        return \$this->summary ?? null;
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
        return "@bundles/CoreBundle/Event/EntityImportAnalyzeEvent.php";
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
        return new Source("", "@bundles/CoreBundle/Event/EntityImportAnalyzeEvent.php", "/var/www/html/mautic/app/bundles/CoreBundle/Event/EntityImportAnalyzeEvent.php");
    }
}
