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

/* @bundles/PluginBundle/EventListener/PluginSubscriber.php */
class __TwigTemplate_77f8a4819e73878ae64b916faec22dc6 extends Template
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

namespace Mautic\\PluginBundle\\EventListener;

use Mautic\\PluginBundle\\Bundle\\PluginDatabase;
use Mautic\\PluginBundle\\Event\\PluginInstallEvent;
use Mautic\\PluginBundle\\Event\\PluginUpdateEvent;
use Mautic\\PluginBundle\\PluginEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class PluginSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly PluginDatabase \$pluginDatabase)
    {
    }

    public function onInstall(PluginInstallEvent \$event): void
    {
        \$metadata = \$event->getMetadata();

        if (null === \$metadata) {
            return;
        }

        \$this->pluginDatabase->installPluginSchema(
            \$metadata,
            \$event->getInstalledSchema()
        );
    }

    public function onUpdate(PluginUpdateEvent \$event): void
    {
        \$this->pluginDatabase->onPluginUpdate(\$event->getPlugin());
    }

    /**
     * @return array<string, string|array{0: string, 1: int}|list<array{0: string, 1?: int}>>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            PluginEvents::ON_PLUGIN_INSTALL => [\x27onInstall\x27, 0],
            PluginEvents::ON_PLUGIN_UPDATE  => [\x27onUpdate\x27, 0],
        ];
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
        return "@bundles/PluginBundle/EventListener/PluginSubscriber.php";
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
        return new Source("", "@bundles/PluginBundle/EventListener/PluginSubscriber.php", "/var/www/html/mautic/app/bundles/PluginBundle/EventListener/PluginSubscriber.php");
    }
}
