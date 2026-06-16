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

/* @bundles/CampaignBundle/EventListener/CampaignActionJumpToEventSubscriber.php */
class __TwigTemplate_76f0ad83aeb89bd3da534854ef8e548d extends Template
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

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\EventRepository;
use Mautic\\CampaignBundle\\Entity\\LeadRepository;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignEvent;
use Mautic\\CampaignBundle\\Event\\PendingEvent;
use Mautic\\CampaignBundle\\Executioner\\EventExecutioner;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\EventScheduler;
use Mautic\\CampaignBundle\\Form\\Type\\CampaignEventJumpToEventType;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CampaignActionJumpToEventSubscriber implements EventSubscriberInterface
{
    public const EVENT_NAME = \x27campaign.jump_to_event\x27;

    public function __construct(
        private EventRepository \$eventRepository,
        private EventExecutioner \$eventExecutioner,
        private TranslatorInterface \$translator,
        private LeadRepository \$leadRepository,
        private EventScheduler \$eventScheduler,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_POST_SAVE     => [\x27processCampaignEventsAfterSave\x27, 1],
            CampaignEvents::CAMPAIGN_ON_BUILD      => [\x27onCampaignBuild\x27, 0],
            CampaignEvents::ON_EVENT_JUMP_TO_EVENT => [\x27onJumpToEvent\x27, 0],
        ];
    }

    /**
     * Add event triggers and actions.
     */
    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        // Add action to jump to another event in the campaign flow.
        \$event->addAction(self::EVENT_NAME, [
            \x27label\x27                  => \x27mautic.campaign.event.jump_to_event\x27,
            \x27description\x27            => \x27mautic.campaign.event.jump_to_event_descr\x27,
            \x27formType\x27               => CampaignEventJumpToEventType::class,
            \x27template\x27               => \x27@MauticCampaign/Event/jump.html.twig\x27,
            \x27batchEventName\x27         => CampaignEvents::ON_EVENT_JUMP_TO_EVENT,
            \x27connectionRestrictions\x27 => [
                \x27target\x27 => [
                    Event::TYPE_DECISION  => [\x27none\x27],
                    Event::TYPE_ACTION    => [\x27none\x27],
                    Event::TYPE_CONDITION => [\x27none\x27],
                ],
            ],
        ]);
    }

    /**
     * Process campaign.jump_to_event actions.
     *
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogNotProcessedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Exception\\CannotProcessEventException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException
     */
    public function onJumpToEvent(PendingEvent \$campaignEvent): void
    {
        \$event      = \$campaignEvent->getEvent();
        \$jumpTarget = \$this->getJumpTargetForEvent(\$event, \x27e.id\x27);

        if (null === \$jumpTarget) {
            // Target event has been removed.
            \$pending  = \$campaignEvent->getPending();
            \$contacts = \$campaignEvent->getContacts();
            foreach (\$contacts as \$logId => \$contact) {
                // Pass with an error for the UI.
                \$campaignEvent->passWithError(
                    \$pending->get(\$logId),
                    \$this->translator->trans(\x27mautic.campaign.campaign.jump_to_event.target_not_exist\x27)
                );
            }
        } else {
            \$contacts = \$campaignEvent->getContactsKeyedById();

            // Increment the campaign rotation for the given contacts and current campaign
            \$this->leadRepository->incrementCampaignRotationForContacts(
                \$contacts->getKeys(),
                \$event->getCampaign()->getId()
            );

            // Schedule the jump action as per configuration, if any.
            \$executionDate       = \$event->getTriggerDate() ?? new \\DateTime();
            \$targetExecutionDate = \$this->eventScheduler->getExecutionDateTime(\$jumpTarget, \$executionDate);
            if (\$this->eventScheduler->shouldScheduleEvent(\$jumpTarget, \$targetExecutionDate, \$executionDate)) {
                \$this->eventScheduler->schedule(\$jumpTarget, \$targetExecutionDate, \$contacts);
            } else {
                \$this->eventExecutioner->executeForContacts(\$jumpTarget, \$contacts);
            }

            \$campaignEvent->passRemaining();
        }
    }

    /**
     * Update campaign events.
     *
     * This block specifically handles the campaign.jump_to_event properties
     * to ensure that it has the actual ID and not the temp_id as the
     * target for the jump.
     */
    public function processCampaignEventsAfterSave(CampaignEvent \$campaignEvent): void
    {
        \$campaign = \$campaignEvent->getCampaign();
        \$events   = \$campaign->getEvents();
        \$toSave   = [];

        foreach (\$events as \$event) {
            if (self::EVENT_NAME !== \$event->getType()) {
                continue;
            }

            \$jumpTarget = \$this->getJumpTargetForEvent(\$event, \x27e.tempId\x27);

            if (null !== \$jumpTarget) {
                \$event->setProperties(array_merge(
                    \$event->getProperties(),
                    [
                        \x27jumpToEvent\x27 => \$jumpTarget->getId(),
                    ]
                ));

                \$toSave[] = \$event;
            }
        }

        if (count(\$toSave)) {
            \$this->eventRepository->saveEntities(\$toSave);
        }
    }

    /**
     * Inspect a jump event and get its target.
     */
    private function getJumpTargetForEvent(Event \$event, string \$column): ?Event
    {
        \$properties  = \$event->getProperties();
        \$jumpToEvent = \$this->eventRepository->getEntities([
            \x27ignore_paginator\x27 => true,
            \x27filter\x27           => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \$column,
                        \x27value\x27  => \$properties[\x27jumpToEvent\x27],
                        \x27expr\x27   => \x27eq\x27,
                    ],
                    [
                        \x27column\x27 => \x27e.campaign\x27,
                        \x27value\x27  => \$event->getCampaign(),
                        \x27expr\x27   => \x27eq\x27,
                    ],
                ],
            ],
        ]);

        if (count(\$jumpToEvent)) {
            return \$jumpToEvent[0];
        }

        return null;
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
        return "@bundles/CampaignBundle/EventListener/CampaignActionJumpToEventSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/CampaignActionJumpToEventSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/CampaignActionJumpToEventSubscriber.php");
    }
}
