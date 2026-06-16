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

/* @bundles/PluginBundle/Event/PluginUpdateEvent.php */
class __TwigTemplate_98668544d9060b3fe9da6a357a353ee8 extends Template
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

namespace Mautic\\PluginBundle\\Event;

use Doctrine\\DBAL\\Schema\\Schema;
use Doctrine\\ORM\\Mapping\\ClassMetadata;
use Mautic\\PluginBundle\\Entity\\Plugin;
use Symfony\\Contracts\\EventDispatcher\\Event;

class PluginUpdateEvent extends Event
{
    /**
     * @param array<class-string, ClassMetadata>|null \$metadata null value is when the plugin does not have Entities (an Entity directory)
     */
    public function __construct(
        private Plugin \$plugin,
        private string \$oldVersion,
        private ?array \$metadata,
        private ?Schema \$installedSchema,
    ) {
    }

    public function getPlugin(): Plugin
    {
        return \$this->plugin;
    }

    public function getOldVersion(): string
    {
        return \$this->oldVersion;
    }

    /**
     * @return array<class-string, ClassMetadata>|null
     */
    public function getMetadata(): ?array
    {
        return \$this->metadata;
    }

    public function getInstalledSchema(): ?Schema
    {
        return \$this->installedSchema;
    }

    public function checkContext(string \$pluginName): bool
    {
        return \$pluginName === \$this->plugin->getName();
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
        return "@bundles/PluginBundle/Event/PluginUpdateEvent.php";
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
        return new Source("", "@bundles/PluginBundle/Event/PluginUpdateEvent.php", "/var/www/html/mautic/app/bundles/PluginBundle/Event/PluginUpdateEvent.php");
    }
}
