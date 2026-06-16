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

/* @bundles/SmsBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_3c3eea4121bb4d629f82e26038a79507 extends Template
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

namespace Mautic\\SmsBundle\\EventListener;

use Doctrine\\ORM\\EntityManager;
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
        private EntityManager \$em,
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
        \$this->addSmsEvents(\$event, \x27sent\x27);
        \$this->addSmsEvents(\$event, \x27failed\x27);
    }

    protected function addSmsEvents(LeadTimelineEvent \$event, \$state)
    {
        // Set available event types
        \$eventTypeKey  = \x27sms.\x27.\$state;
        \$eventTypeName = \$this->translator->trans(\x27mautic.sms.timeline.status.\x27.\$state);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup(\x27smsList\x27);

        // Decide if those events are filtered
        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        /** @var \\Mautic\\SmsBundle\\Entity\\StatRepository \$statRepository */
        \$statRepository        = \$this->em->getRepository(\\Mautic\\SmsBundle\\Entity\\Stat::class);
        \$queryOptions          = \$event->getQueryOptions();
        \$queryOptions[\x27state\x27] = \$state;
        \$stats                 = \$statRepository->getLeadStats(\$event->getLeadId(), \$queryOptions);

        // Add total to counter
        \$event->addToCounter(\$eventTypeKey, \$stats);

        if (!\$event->isEngagementCount()) {
            // Add the events to the event array
            foreach (\$stats[\x27results\x27] as \$stat) {
                if (!empty(\$stat[\x27sms_name\x27])) {
                    \$label = \$stat[\x27sms_name\x27];
                } else {
                    \$label = \$this->translator->trans(\x27mautic.sms.timeline.event.custom_sms\x27);
                }

                \$eventName = [
                    \x27label\x27      => \$label,
                    \x27href\x27       => \$this->router->generate(\x27mautic_sms_action\x27, [\x27objectAction\x27=>\x27view\x27, \x27objectId\x27 => \$stat[\x27sms_id\x27]]),
                ];
                if (\x27failed\x27 == \$state or \x27sent\x27 == \$state) { // this is to get the correct column for date dateSent
                    \$dateSent = \x27sent\x27;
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
                            \x27stat\x27   => \$stat,
                            \x27type\x27   => \$state,
                        ],
                        \x27contentTemplate\x27 => \x27@MauticSms/SubscribedEvents/Timeline/index.html.twig\x27,
                        \x27icon\x27            => (\x27read\x27 == \$state) ? \x27ri-chat-1-fill\x27 : \x27ri-message-2-fill\x27,
                        \x27contactId\x27       => \$contactId,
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
        return "@bundles/SmsBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/SmsBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/SmsBundle/EventListener/LeadSubscriber.php");
    }
}
