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

/* @bundles/PageBundle/EventListener/WebhookSubscriber.php */
class __TwigTemplate_64cc438332ddd11d236fc2272f327a4b extends Template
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

use Mautic\\PageBundle\\Event\\PageHitEvent;
use Mautic\\PageBundle\\PageEvents;
use Mautic\\WebhookBundle\\Event\\WebhookBuilderEvent;
use Mautic\\WebhookBundle\\Model\\WebhookModel;
use Mautic\\WebhookBundle\\WebhookEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class WebhookSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private WebhookModel \$webhookModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            WebhookEvents::WEBHOOK_ON_BUILD => [\x27onWebhookBuild\x27, 0],
            PageEvents::PAGE_ON_HIT         => [\x27onPageHit\x27, 0],
        ];
    }

    /**
     * Add event triggers and actions.
     */
    public function onWebhookBuild(WebhookBuilderEvent \$event): void
    {
        // add checkbox to the webhook form for new leads
        \$pageHit = [
            \x27label\x27       => \x27mautic.page.webhook.event.hit\x27,
            \x27description\x27 => \x27mautic.page.webhook.event.hit_desc\x27,
        ];

        // add it to the list
        \$event->addEvent(PageEvents::PAGE_ON_HIT, \$pageHit);
    }

    public function onPageHit(PageHitEvent \$event): void
    {
        \$this->webhookModel->queueWebhooksByType(
            PageEvents::PAGE_ON_HIT,
            [
                \x27hit\x27 => \$event->getHit(),
            ],
            [
                \x27hitDetails\x27,
                \x27emailDetails\x27,
                \x27pageList\x27,
                \x27leadList\x27,
            ]
        );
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
        return "@bundles/PageBundle/EventListener/WebhookSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/WebhookSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/WebhookSubscriber.php");
    }
}
