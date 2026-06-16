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

/* @bundles/CampaignBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_6a7a8666d5eb424779548e7f6e768ab5 extends Template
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

namespace Mautic\\CampaignBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\EventRepository;
use Mautic\\CampaignBundle\\Entity\\Lead as CampaignLead;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Entity\\LeadRepository;
use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\LeadBundle\\Event\\LeadMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EventCollector \$eventCollector,
        private TranslatorInterface \$translator,
        private EntityManagerInterface \$entityManager,
        private RouterInterface \$router,
        private EventRepository \$eventRepository,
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
        \$this->addTimelineEvents(\$event, \x27campaign.event\x27, \$this->translator->trans(\x27mautic.campaign.triggered\x27));
        \$this->addTimelineEvents(\$event, \x27campaign.event.scheduled\x27, \$this->translator->trans(\x27mautic.campaign.scheduled\x27));
    }

    /**
     * Update records after lead merge.
     */
    public function onLeadMerge(LeadMergeEvent \$event): void
    {
        /** @var LeadEventLogRepository \$leadEventLogRepository */
        \$leadEventLogRepository = \$this->entityManager->getRepository(LeadEventLog::class);

        /** @var LeadRepository \$campaignLeadRepository */
        \$campaignLeadRepository = \$this->entityManager->getRepository(CampaignLead::class);

        \$leadEventLogRepository->updateLead(\$event->getLoser()->getId(), \$event->getVictor()->getId());
        \$campaignLeadRepository->updateLead(\$event->getLoser()->getId(), \$event->getVictor()->getId());
    }

    /**
     * @param string \$eventTypeKey
     * @param string \$eventTypeName
     */
    private function addTimelineEvents(LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup(\x27campaignList\x27);

        // Decide if those events are filtered
        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        /** @var LeadEventLogRepository \$leadEventLogRepository */
        \$leadEventLogRepository = \$this->entityManager->getRepository(LeadEventLog::class);

        \$options                   = \$event->getQueryOptions();
        \$options[\x27scheduledState\x27] = (\x27campaign.event\x27 === \$eventTypeKey) ? false : true;
        \$logs                      = \$leadEventLogRepository->getLeadLogs(\$event->getLeadId(), \$options);
        \$eventSettings             = \$this->eventCollector->getEventsArray();

        // Add total number to counter
        \$event->addToCounter(\$eventTypeKey, \$logs);

        if (!\$event->isEngagementCount()) {
            foreach (\$logs[\x27results\x27] as \$log) {
                \$template = (!empty(\$eventSettings[\x27action\x27][\$log[\x27type\x27]][\x27timelineTemplate\x27]))
                    ? \$eventSettings[\x27action\x27][\$log[\x27type\x27]][\x27timelineTemplate\x27] : \x27@MauticCampaign/SubscribedEvents/Timeline/index.html.twig\x27;

                \$label = \$log[\x27event_name\x27].\x27 / \x27.\$log[\x27campaign_name\x27];

                // Case 1: This event was executed as a redirect because original event was deleted
                // Show \"Rescheduled from\" message when:
                // - Check metadata for rescheduled event information
                if (!empty(\$log[\x27metadata\x27])
                    && is_array(\$log[\x27metadata\x27])
                    && !empty(\$log[\x27metadata\x27][\x27redirect_applied\x27])
                    && !empty(\$log[\x27metadata\x27][\x27originalEventName\x27])) {
                    \$label = \$log[\x27event_name\x27].\x27 / \x27.\$log[\x27campaign_name\x27].
                        \x27 <span class=\"small\">\x27.\$this->translator->trans(\x27mautic.campaign.event.redirected\x27,
                            [\x27%original%\x27 => \$log[\x27metadata\x27][\x27originalEventName\x27]]).\x27</span>\x27;
                }

                // Case 2: Event executed before being deleted - show \"Deleted\" label
                // Show only if:
                // - Event is marked as deleted
                // - Event has been triggered (not just scheduled)
                if (!empty(\$log[\x27event_deleted_timestamp\x27])) {
                    \$label .= \x27 <span class=\"label label-danger\">\x27.\$this->translator->trans(\x27mautic.campaign.deleted\x27).
                        \x27</span>\x27;
                }

                // Case 3: Event scheduled to execute deleted event - don\x27t show any special message
                // (default display with no additional labels)

                if (empty(\$log[\x27isScheduled\x27]) && empty(\$log[\x27dateTriggered\x27])) {
                    // Note as cancelled
                    \$label .= \x27 <i data-toggle=\"tooltip\" title=\"\x27.\$this->translator->trans(\x27mautic.campaign.event.cancelled\x27)
                        .\x27\" class=\"ri-calendar-close-fill text-warning timeline-campaign-event-cancelled-\x27.\$log[\x27event_id\x27].\x27\"></i>\x27;
                }

                if ((!empty(\$log[\x27metadata\x27][\x27errors\x27]) && empty(\$log[\x27dateTriggered\x27])) || !empty(\$log[\x27metadata\x27][\x27failed\x27]) || !empty(\$log[\x27fail_reason\x27])) {
                    \$label .= \x27 <i data-toggle=\"tooltip\" title=\"\x27.\$this->translator->trans(\x27mautic.campaign.event.has_last_attempt_error\x27)
                        .\x27\" class=\"ri-alert-line text-danger\"></i>\x27;
                }

                \$extra = [
                    \x27log\x27 => \$log,
                ];

                if (!empty(\$log[\x27parent_id\x27])) {
                    \$parentEvent = \$this->getParentEvent(\$log[\x27parent_id\x27]);
                    if (\$parentEvent) {
                        \$extra[\x27parentDetails\x27] = \$this->getParentDetails(\$parentEvent, \$log);

                        \$toolTipClass = \x27yes\x27 === \$log[\x27decision_path\x27] ? \x27text-success\x27 : \x27text-danger\x27;
                        \$toolTip      = \$this->translator->trans(\x27mautic.campaign.event.path.tooltip\x27, [\x27%path%\x27 => ucfirst(\$log[\x27decision_path\x27])]);

                        \$label .= sprintf(\x27 <i class=\"ri-node-tree %s\" data-toggle=\"tooltip\" title=\"%s\"></i>\x27, \$toolTipClass, \$toolTip);
                    }
                }

                if (\$event->isForTimeline()) {
                    \$extra[\x27campaignEventSettings\x27] = \$eventSettings;
                }

                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$log[\x27log_id\x27],
                        \x27eventLabel\x27 => [
                            \x27label\x27 => \$label,
                            \x27href\x27  => \$this->router->generate(
                                \x27mautic_campaign_action\x27,
                                [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$log[\x27campaign_id\x27]]
                            ),
                        ],
                        \x27eventType\x27       => \$eventTypeName,
                        \x27timestamp\x27       => \$log[\x27dateTriggered\x27],
                        \x27extra\x27           => \$extra,
                        \x27contentTemplate\x27 => \$template,
                        \x27icon\x27            => \x27ri-time-line\x27,
                        \x27contactId\x27       => \$log[\x27lead_id\x27],
                    ]
                );
            }
        }
    }

    /**
     * Fetch the parent event if exists.
     */
    private function getParentEvent(int \$parentId): ?Event
    {
        \$entities = \$this->eventRepository->findBy([
            \x27id\x27        => \$parentId,
            \x27eventType\x27 => [Event::TYPE_CONDITION, Event::TYPE_DECISION],
        ]);

        return \$entities[0] ?? null;
    }

    /**
     * Get details for the parent event.
     *
     * @param array<string, mixed> \$log
     *
     * @return array<string, mixed>
     */
    private function getParentDetails(Event \$parentEvent, array \$log): array
    {
        \$properties = ArrayHelper::removeEmptyValues(\$parentEvent->getProperties());

        // Remove unnecessary properties
        \$keysToRemove = [\x27canvasSettings\x27, \x27anchor\x27, \x27type\x27, \x27eventType\x27, \x27campaignId\x27, \x27_token\x27, \x27buttons\x27, \x27anchorEventType\x27, \x27tempId\x27, \x27id\x27, \x27order\x27, \x27contactLog\x27, \x27changes\x27, \x27failedCount\x27, \x27properties\x27];
        foreach (\$keysToRemove as \$key) {
            unset(\$properties[\$key]);
        }

        return [
            \x27name\x27       => \$parentEvent->getName(),
            \x27type\x27       => \$parentEvent->getEventType(),
            \x27path\x27       => \$log[\x27decision_path\x27],
            \x27properties\x27 => \$properties,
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
        return "@bundles/CampaignBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/LeadSubscriber.php");
    }
}
