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

/* @bundles/EmailBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_62a371828bdb4157abc9f4972c835d90 extends Template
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

use Mautic\\EmailBundle\\Entity\\EmailReplyRepository;
use Mautic\\EmailBundle\\Entity\\StatRepository;
use Mautic\\LeadBundle\\Event\\LeadMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EmailReplyRepository \$emailReplyRepository,
        private StatRepository \$statRepository,
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::TIMELINE_ON_GENERATE => [\x27onTimelineGenerate\x27, 0],
            LeadEvents::LEAD_POST_MERGE      => [\x27onLeadMerge\x27, 0],
        ];
    }

    /**
     * Compile events for the lead timeline.
     */
    public function onTimelineGenerate(LeadTimelineEvent \$event): void
    {
        \$this->addEmailEvents(\$event, \x27read\x27);
        \$this->addEmailEvents(\$event, \x27sent\x27);
        \$this->addEmailEvents(\$event, \x27failed\x27);
        \$this->addEmailReplies(\$event);
    }

    public function onLeadMerge(LeadMergeEvent \$event): void
    {
        \$this->statRepository->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );
    }

    private function addEmailEvents(LeadTimelineEvent \$event, \$state): void
    {
        // Set available event types
        \$eventTypeKey  = \x27email.\x27.\$state;
        \$eventTypeName = \$this->translator->trans(\x27mautic.email.\x27.\$state);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup(\x27emailList\x27);

        // Decide if those events are filtered
        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$queryOptions          = \$event->getQueryOptions();
        \$queryOptions[\x27state\x27] = \$state;
        \$stats                 = \$this->statRepository->getLeadStats(\$event->getLeadId(), \$queryOptions);

        // Add total to counter
        \$event->addToCounter(\$eventTypeKey, \$stats);

        if (!\$event->isEngagementCount()) {
            // Add the events to the event array
            foreach (\$stats[\x27results\x27] as \$stat) {
                if (!empty(\$stat[\x27email_name\x27])) {
                    \$label = \$stat[\x27email_name\x27];
                } elseif (!empty(\$stat[\x27storedSubject\x27])) {
                    \$label = \$this->translator->trans(\x27mautic.email.timeline.event.custom_email\x27).\x27: \x27.\$stat[\x27storedSubject\x27];
                } else {
                    \$label = \$this->translator->trans(\x27mautic.email.timeline.event.custom_email\x27);
                }

                if (!empty(\$stat[\x27idHash\x27])) {
                    \$eventName = [
                        \x27label\x27      => \$label,
                        \x27href\x27       => \$this->router->generate(\x27mautic_email_webview\x27, [\x27idHash\x27 => \$stat[\x27idHash\x27]]),
                        \x27isExternal\x27 => true,
                    ];
                } else {
                    \$eventName = \$label;
                }
                if (\x27failed\x27 == \$state or \x27sent\x27 == \$state) { // this is to get the correct column for date dateSent
                    \$dateSent = \x27sent\x27;
                } else {
                    \$dateSent = \x27read\x27;
                }

                \$contactId = \$stat[\x27lead_id\x27];
                unset(\$stat[\x27lead_id\x27]);
                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$stat[\x27id\x27],
                        \x27eventLabel\x27 => \$eventName,
                        \x27eventType\x27  => \$eventTypeName,
                        \x27timestamp\x27  => \$stat[\x27date\x27.ucfirst(\$dateSent)],
                        \x27extra\x27      => [
                            \x27stat\x27 => \$stat,
                            \x27type\x27 => \$state,
                        ],
                        \x27contentTemplate\x27 => \x27@MauticEmail/SubscribedEvents/Timeline/index.html.twig\x27,
                        \x27icon\x27            => (\x27read\x27 == \$state) ? \x27ri-mail-open-line\x27 : \x27ri-mail-unread-line\x27,
                        \x27contactId\x27       => \$contactId,
                    ]
                );
            }
        }
    }

    private function addEmailReplies(LeadTimelineEvent \$event): void
    {
        \$eventTypeKey  = \x27email.replied\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.email.replied\x27);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup(\x27emailList\x27);

        // Decide if those events are filtered
        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$options          = \$event->getQueryOptions();
        \$replies          = \$this->emailReplyRepository->getByLeadIdForTimeline(\$event->getLeadId(), \$options);
        if (!\$event->isEngagementCount()) {
            foreach (\$replies[\x27results\x27] as \$reply) {
                \$label = \$this->translator->trans(\x27mautic.email.timeline.event.email_reply\x27);
                if (!empty(\$reply[\x27email_name\x27])) {
                    \$label .= \x27: \x27.\$reply[\x27email_name\x27];
                } elseif (!empty(\$reply[\x27storedSubject\x27])) {
                    \$label .= \x27: \x27.\$reply[\x27storedSubject\x27];
                }

                \$contactId = \$reply[\x27lead_id\x27];
                unset(\$reply[\x27lead_id\x27]);

                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$reply[\x27id\x27],
                        \x27eventLabel\x27 => \$label,
                        \x27eventType\x27  => \$eventTypeName,
                        \x27timestamp\x27  => \$reply[\x27date_replied\x27],
                        \x27icon\x27       => \x27ri-mail-unread-line\x27,
                        \x27contactId\x27  => \$contactId,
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
        return "@bundles/EmailBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/LeadSubscriber.php");
    }
}
