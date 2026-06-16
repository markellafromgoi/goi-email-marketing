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

/* @bundles/AssetBundle/EventListener/AssetExportListEventSubscriber.php */
class __TwigTemplate_9d15960c60e3af44d35e88dc5f7d3a53 extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Event\\AssetExportListEvent;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class AssetExportListEventSubscriber implements EventSubscriberInterface
{
    public function __construct(private PathsHelper \$pathsHelper)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            AssetExportListEvent::class        => [\x27onExportList\x27, 0],
        ];
    }

    public function onExportList(AssetExportListEvent \$event): void
    {
        \$data = \$event->getEntityData();

        if (empty(\$data)) {
            return;
        }

        foreach (\$event->getEntityData() as \$section) {
            if (!is_array(\$section)) {
                continue;
            }

            if (!isset(\$section[Asset::ENTITY_NAME]) || !is_array(\$section[Asset::ENTITY_NAME])) {
                continue;
            }

            foreach (\$section[Asset::ENTITY_NAME] as \$asset) {
                \$location = \$asset[\x27storage_location\x27] ?? null;
                \$path     = \$asset[\x27path\x27] ?? null;

                if (\x27local\x27 === \$location && !empty(\$path)) {
                    \$assetPath = \$this->pathsHelper->getSystemPath(\x27media\x27).\x27/files/\x27.\$path;
                    \$event->setList(\$assetPath);
                }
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
        return "@bundles/AssetBundle/EventListener/AssetExportListEventSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/AssetExportListEventSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/AssetExportListEventSubscriber.php");
    }
}
