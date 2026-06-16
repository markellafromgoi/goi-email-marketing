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

/* @bundles/EmailBundle/EventListener/WebhookSubscriber.php */
class __TwigTemplate_b8b9e2e892075b63b7a44e8de56843a6 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Event\\EmailOpenEvent;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\WebhookBundle\\Event\\WebhookBuilderEvent;
use Mautic\\WebhookBundle\\Event\\WebhookQueueEvent;
use Mautic\\WebhookBundle\\Model\\WebhookModel;
use Mautic\\WebhookBundle\\WebhookEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class WebhookSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private WebhookModel \$webhookModel,
        private bool \$includeDetails,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_ON_SEND          => [\x27onEmailSend\x27, 0],
            EmailEvents::EMAIL_ON_OPEN          => [\x27onEmailOpen\x27, 0],
            WebhookEvents::WEBHOOK_ON_BUILD     => [\x27onWebhookBuild\x27, 0],
            WebhookEvents::WEBHOOK_QUEUE_ON_ADD => [\x27onWebhookQueueOnAdd\x27, 0],
        ];
    }

    /**
     * Add event triggers and actions.
     */
    public function onWebhookBuild(WebhookBuilderEvent \$event): void
    {
        // add checkbox to the webhook form for new leads
        \$mailSend= [
            \x27label\x27       => \x27mautic.email.webhook.event.send\x27,
            \x27description\x27 => \x27mautic.email.webhook.event.send_desc\x27,
        ];
        \$mailOpen = [
            \x27label\x27       => \x27mautic.email.webhook.event.open\x27,
            \x27description\x27 => \x27mautic.email.webhook.event.open_desc\x27,
        ];

        // add it to the list
        \$event->addEvent(EmailEvents::EMAIL_ON_SEND, \$mailSend);
        \$event->addEvent(EmailEvents::EMAIL_ON_OPEN, \$mailOpen);
    }

    public function onEmailSend(EmailSendEvent \$event): void
    {
        // Ignore test email sends.
        if (\$event->isInternalSend() || null === \$event->getLead()) {
            return;
        }

        \$payload = [
            \x27email\x27       => \$event->getEmail(),
            \x27contact\x27     => \$event->getLead(),
            \x27contentHash\x27 => \$event->getContentHash(),
            \x27idHash\x27      => \$event->getIdHash(),
            \x27subject\x27     => \$event->getSubject(),
            \x27source\x27      => \$event->getSource(),
            \x27headers\x27     => \$event->getTextHeaders(),
        ];

        if (\$this->includeDetails) {
            \$payload[\x27content\x27] = \$event->getContent();
            \$payload[\x27tokens\x27]  = \$event->getTokens();
        }

        \$this->webhookModel->queueWebhooksByType(EmailEvents::EMAIL_ON_SEND, \$payload);
    }

    public function onEmailOpen(EmailOpenEvent \$event): void
    {
        \$this->webhookModel->queueWebhooksByType(
            EmailEvents::EMAIL_ON_OPEN,
            [
                \x27stat\x27 => \$event->getStat(),
            ],
            [
                \x27statDetails\x27,
                \x27leadList\x27,
                \x27emailDetails\x27,
            ]
        );
    }

    public function onWebhookQueueOnAdd(WebhookQueueEvent \$event): void
    {
        if (\$this->includeDetails) {
            return;
        }

        \$webhookQueue = \$event->getWebhookQueue();
        \$eventType    = \$webhookQueue->getEvent()->getEventType();

        if (!in_array(\$eventType, [EmailEvents::EMAIL_ON_SEND, EmailEvents::EMAIL_ON_OPEN])) {
            return;
        }

        \$payload = json_decode(\$webhookQueue->getPayload(), true);

        if (!is_array(\$payload)) {
            return;
        }

        if (EmailEvents::EMAIL_ON_SEND === \$eventType) {
            unset(\$payload[\x27email\x27][\x27customHtml\x27]);
            unset(\$payload[\x27email\x27][\x27plainText\x27]);
        } elseif (EmailEvents::EMAIL_ON_OPEN === \$eventType) {
            unset(\$payload[\x27stat\x27][\x27email\x27][\x27customHtml\x27]);
            unset(\$payload[\x27stat\x27][\x27email\x27][\x27plainText\x27]);
        }

        \$webhookQueue->setPayload(json_encode(\$payload));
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
        return "@bundles/EmailBundle/EventListener/WebhookSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/WebhookSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/WebhookSubscriber.php");
    }
}
