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

/* @bundles/PointBundle/EventListener/SearchSubscriber.php */
class __TwigTemplate_b09a29f8dded81c9ebbe243127331d46 extends Template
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

namespace Mautic\\PointBundle\\EventListener;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\DTO\\GlobalSearchFilterDTO;
use Mautic\\CoreBundle\\Event as MauticEvents;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\GlobalSearch;
use Mautic\\PointBundle\\Model\\PointGroupModel;
use Mautic\\PointBundle\\Model\\PointModel;
use Mautic\\PointBundle\\Model\\TriggerModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class SearchSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private PointModel \$pointModel,
        private TriggerModel \$pointTriggerModel,
        private PointGroupModel \$pointGroupModel,
        private CorePermissions \$security,
        private GlobalSearch \$globalSearch,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::GLOBAL_SEARCH => [
                [\x27onGlobalSearchPointActions\x27, 0],
                [\x27onGlobalSearchPointTriggers\x27, 0],
                [\x27onGlobalSearchPointGroup\x27, 0],
            ],
            CoreEvents::BUILD_COMMAND_LIST => [\x27onBuildCommandList\x27, 0],
        ];
    }

    public function onGlobalSearchPointActions(MauticEvents\\GlobalSearchEvent \$event): void
    {
        \$filterDTO = new GlobalSearchFilterDTO(\$event->getSearchString());
        \$results   = \$this->globalSearch->performSearch(
            \$filterDTO,
            \$this->pointModel,
            \x27@MauticPoint/SubscribedEvents/Search/global_point.html.twig\x27
        );

        if (!empty(\$results)) {
            \$event->addResults(\x27mautic.point.actions.header.index\x27, \$results);
        }
    }

    public function onGlobalSearchPointGroup(MauticEvents\\GlobalSearchEvent \$event): void
    {
        \$filterDTO = new GlobalSearchFilterDTO(\$event->getSearchString());
        \$results   = \$this->globalSearch->performSearch(
            \$filterDTO,
            \$this->pointGroupModel,
            \x27@MauticPoint/SubscribedEvents/Search/global_group.html.twig\x27
        );

        if (!empty(\$results)) {
            \$event->addResults(\x27mautic.point.group.header.index\x27, \$results);
        }
    }

    public function onGlobalSearchPointTriggers(MauticEvents\\GlobalSearchEvent \$event): void
    {
        \$filterDTO = new GlobalSearchFilterDTO(\$event->getSearchString());
        \$results   = \$this->globalSearch->performSearch(
            \$filterDTO,
            \$this->pointTriggerModel,
            \x27@MauticPoint/SubscribedEvents/Search/global_trigger.html.twig\x27
        );

        if (!empty(\$results)) {
            \$event->addResults(\x27mautic.point.trigger.header.index\x27, \$results);
        }
    }

    public function onBuildCommandList(MauticEvents\\CommandListEvent \$event): void
    {
        \$security = \$this->security;
        if (\$security->isGranted(\x27point:points:view\x27)) {
            \$event->addCommands(
                \x27mautic.point.actions.header.index\x27,
                \$this->pointModel->getCommandList()
            );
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
        return "@bundles/PointBundle/EventListener/SearchSubscriber.php";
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
        return new Source("", "@bundles/PointBundle/EventListener/SearchSubscriber.php", "/var/www/html/mautic/app/bundles/PointBundle/EventListener/SearchSubscriber.php");
    }
}
