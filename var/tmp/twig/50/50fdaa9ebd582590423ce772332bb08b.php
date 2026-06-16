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

/* @bundles/PageBundle/EventListener/PointSubscriber.php */
class __TwigTemplate_f377497d19693c2c636a98d502d75a21 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Mautic\\PageBundle\\Event as Events;
use Mautic\\PageBundle\\Form\\Type\\PointActionPageHitType;
use Mautic\\PageBundle\\Form\\Type\\PointActionUrlHitType;
use Mautic\\PageBundle\\Helper\\PointActionHelper;
use Mautic\\PageBundle\\PageEvents;
use Mautic\\PointBundle\\Event\\PointBuilderEvent;
use Mautic\\PointBundle\\Model\\PointModel;
use Mautic\\PointBundle\\PointEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class PointSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private PointModel \$pointModel,
        private PointActionHelper \$pointActionHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PointEvents::POINT_ON_BUILD => [\x27onPointBuild\x27, 0],
            PageEvents::PAGE_ON_HIT     => [\x27onPageHit\x27, 0],
        ];
    }

    public function onPointBuild(PointBuilderEvent \$event): void
    {
        \$action = [
            \x27group\x27       => \x27mautic.page.point.action\x27,
            \x27label\x27       => \x27mautic.page.point.action.pagehit\x27,
            \x27description\x27 => \x27mautic.page.point.action.pagehit_descr\x27,
            \x27callback\x27    => [PointActionHelper::class, \x27validatePageHit\x27],
            \x27formType\x27    => PointActionPageHitType::class,
        ];

        \$event->addAction(\x27page.hit\x27, \$action);

        \$action = [
            \x27group\x27       => \x27mautic.page.point.action\x27,
            \x27label\x27       => \x27mautic.page.point.action.urlhit\x27,
            \x27description\x27 => \x27mautic.page.point.action.urlhit_descr\x27,
            \x27callback\x27    => [\$this->pointActionHelper, \x27validateUrlHit\x27],
            \x27formType\x27    => PointActionUrlHitType::class,
            \x27formTheme\x27   => \x27@MauticPage/FormTheme/Point/pointaction_urlhit_widget.html.twig\x27,
        ];

        \$event->addAction(\x27url.hit\x27, \$action);
    }

    /**
     * Trigger point actions for page hits.
     */
    public function onPageHit(Events\\PageHitEvent \$event): void
    {
        if (\$event->getPage()) {
            // Mautic Landing Page was hit
            \$this->pointModel->triggerAction(\x27page.hit\x27, \$event->getHit(), null, \$event->getLead());
        } else {
            // Mautic Tracking Pixel was hit
            \$this->pointModel->triggerAction(\x27url.hit\x27, \$event->getHit(), null, \$event->getLead());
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
        return "@bundles/PageBundle/EventListener/PointSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/PointSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/PointSubscriber.php");
    }
}
