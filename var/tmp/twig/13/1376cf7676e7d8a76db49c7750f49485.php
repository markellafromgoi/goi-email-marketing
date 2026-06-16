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

/* @bundles/ChannelBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_26e0a14b6cadc94574ffc03ac1164352 extends Template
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

namespace Mautic\\ChannelBundle\\EventListener;

use Mautic\\ChannelBundle\\Entity\\MessageQueueRepository;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        private MessageQueueRepository \$messageQueueRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::TIMELINE_ON_GENERATE => [\x27onTimelineGenerate\x27, 0],
        ];
    }

    /**
     * Compile events for the lead timeline.
     */
    public function onTimelineGenerate(LeadTimelineEvent \$event): void
    {
        \$eventTypeKey  = \x27message.queue\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.message.queue\x27);

        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup(\x27messageQueueList\x27);

        \$label = \$this->translator->trans(\x27mautic.queued.channel\x27);

        // Decide if those events are filtered
        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$logs = \$this->messageQueueRepository->getLeadTimelineEvents(\$event->getLeadId(), \$event->getQueryOptions());

        // Add to counter
        \$event->addToCounter(\$eventTypeKey, \$logs);

        if (!\$event->isEngagementCount()) {
            // Add the logs to the event array
            foreach (\$logs[\x27results\x27] as \$log) {
                \$eventName = [
                    \x27label\x27 => \$label.\$log[\x27channelName\x27].\x27 \x27.\$log[\x27channelId\x27],
                    \x27href\x27  => \$this->router->generate(\x27mautic_\x27.\$log[\x27channelName\x27].\x27_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$log[\x27channelId\x27]]),
                ];
                \$event->addEvent(
                    [
                        \x27eventId\x27    => \$eventTypeKey.\$log[\x27id\x27],
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventLabel\x27 => \$eventName,
                        \x27eventType\x27  => \$eventTypeName,
                        \x27timestamp\x27  => \$log[\x27dateAdded\x27],
                        \x27extra\x27      => [
                            \x27log\x27 => \$log,
                        ],
                        \x27contentTemplate\x27 => \x27@MauticChannel/SubscribedEvents/Timeline/queued_messages.html.twig\x27,
                        \x27icon\x27            => \x27ri-question-answer-line\x27,
                        \x27contactId\x27       => \$log[\x27lead_id\x27],
                    ]
                );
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
        return "@bundles/ChannelBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/ChannelBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/ChannelBundle/EventListener/LeadSubscriber.php");
    }
}
