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

/* @bundles/ApiBundle/Event/ApiInitializeEvent.php */
class __TwigTemplate_ab79a32525cbf694ce3e68f30ce68899 extends Template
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

namespace Mautic\\ApiBundle\\Event;

use JMS\\Serializer\\Exclusion\\ExclusionStrategyInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

final class ApiInitializeEvent extends Event
{
    /**
     * @param string[]                     \$serializerGroups
     * @param ExclusionStrategyInterface[] \$exclusionStrategies
     */
    public function __construct(
        private string \$entityClass,
        private array \$serializerGroups,
        private array \$exclusionStrategies,
    ) {
    }

    public function getEntityClass(): string
    {
        return \$this->entityClass;
    }

    /**
     * @return string[]
     */
    public function getSerializerGroups(): array
    {
        return \$this->serializerGroups;
    }

    public function addSerializerGroup(string \$serializerGroup): void
    {
        \$this->serializerGroups[] = \$serializerGroup;
    }

    /**
     * @return ExclusionStrategyInterface[]
     */
    public function getExclusionStrategies(): array
    {
        return \$this->exclusionStrategies;
    }

    public function addExclusionStrategy(ExclusionStrategyInterface \$exclusionStrategy): void
    {
        \$this->exclusionStrategies[] = \$exclusionStrategy;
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
        return "@bundles/ApiBundle/Event/ApiInitializeEvent.php";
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
        return new Source("", "@bundles/ApiBundle/Event/ApiInitializeEvent.php", "/var/www/html/mautic/app/bundles/ApiBundle/Event/ApiInitializeEvent.php");
    }
}
