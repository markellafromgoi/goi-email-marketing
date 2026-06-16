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

/* @bundles/CampaignBundle/CampaignEvents.php */
class __TwigTemplate_5b337da4388627101e5ab5e992f4d0e3 extends Template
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

namespace Mautic\\CampaignBundle;

/**
 * Events available for CampaignBundle.
 */
final class CampaignEvents
{
    /**
     * The mautic.campaign_pre_save event is dispatched right before a form is persisted.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignEvent instance.
     *
     * @var string
     */
    public const CAMPAIGN_PRE_SAVE = \x27mautic.campaign_pre_save\x27;

    /**
     * The mautic.campaign_post_save event is dispatched right after a form is persisted.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignEvent instance.
     *
     * @var string
     */
    public const CAMPAIGN_POST_SAVE = \x27mautic.campaign_post_save\x27;

    /**
     * The mautic.campaign_pre_delete event is dispatched before a form is deleted.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignEvent instance.
     *
     * @var string
     */
    public const CAMPAIGN_PRE_DELETE = \x27mautic.campaign_pre_delete\x27;

    /**
     * The mautic.campaign_post_delete event is dispatched after a form is deleted.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignEvent instance.
     *
     * @var string
     */
    public const CAMPAIGN_POST_DELETE = \x27mautic.campaign_post_delete\x27;

    /**
     * The mautic.on_campaign_delete event is dispatched when a campaign is deleted.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\DeleteCampaign instance.
     *
     * @var string
     */
    public const ON_CAMPAIGN_DELETE = \x27mautic.on_campaign_delete\x27;

    /**
     * The mautic.campaign_on_build event is dispatched before displaying the campaign builder form to allow adding of custom actions.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent instance.
     *
     * @var string
     */
    public const CAMPAIGN_ON_BUILD = \x27mautic.campaign_on_build\x27;

    /**
     * The mautic.campaign_on_trigger event is dispatched from the mautic:campaign:trigger command.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignTriggerEvent instance.
     *
     * @var string
     */
    public const CAMPAIGN_ON_TRIGGER = \x27mautic.campaign_on_trigger\x27;

    /**
     * The mautic.campaign_on_leadchange event is dispatched when a lead was added or removed from the campaign.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignLeadChangeEvent instance.
     *
     * @var string
     */
    public const CAMPAIGN_ON_LEADCHANGE = \x27mautic.campaign_on_leadchange\x27;

    /**
     * The mautic.campaign_on_leadchange event is dispatched if a batch of leads are changed from CampaignModel::rebuildCampaignLeads().
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignLeadChangeEvent instance.
     *
     * @var string
     */
    public const LEAD_CAMPAIGN_BATCH_CHANGE = \x27mautic.lead_campaign_batch_change\x27;

    /**
     * The mautic.campaign_on_event_executed event is dispatched when a campaign event is executed.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\ExecutedEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_EXECUTED = \x27mautic.campaign_on_event_executed\x27;

    /**
     * The mautic.on_event_delete event is dispatched when a campaign events are deleted.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\DeleteEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_DELETE = \x27mautic.on_event_delete\x27;

    /**
     * The mautic.on_after_events_delete event is dispatched when a campaign events are deleted.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\DeleteEvent instance.
     *
     * @var string
     */
    public const ON_AFTER_EVENTS_DELETE = \x27mautic.on_after_events_delete\x27;

    /**
     * The mautic.campaign_on_event_executed_batch event is dispatched when a batch of campaign events are executed.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\ExecutedBatchEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_EXECUTED_BATCH = \x27mautic.campaign_on_event_executed_batch\x27;

    /**
     * The mautic.campaign_on_event_scheduled event is dispatched when a campaign event is scheduled or scheduling is modified.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\ScheduledEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_SCHEDULED = \x27mautic.campaign_on_event_scheduled\x27;

    /**
     * The mautic.campaign_on_event_scheduled_batch event is dispatched when a batch of events are scheduled at once.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\ScheduledBatchEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_SCHEDULED_BATCH = \x27mautic.campaign_on_event_scheduled_batch\x27;

    /**
     * The mautic.campaign_on_event_failed event is dispatched when an event fails for whatever reason.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\FailedEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_FAILED = \x27mautic.campaign_on_event_failed\x27;

    /**
     * The mautic.campaign_on_event_decision_evaluation event is dispatched when a campaign decision is to be evaluated.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\DecisionEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_DECISION_EVALUATION = \x27mautic.campaign_on_event_decision_evaluation\x27;

    /**
     * The mautic.campaign_on_event_decision_evaluation_results event is dispatched when a batch of contacts were evaluted for a decision.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\DecisionBatchEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_DECISION_EVALUATION_RESULTS = \x27mautic.campaign_on_event_decision_evaluation_results\x27;

    /**
     * The mautic.campaign_on_event_decision_evaluation event is dispatched when a campaign decision is to be evaluated.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\DecisionEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_CONDITION_EVALUATION = \x27mautic.campaign_on_event_decision_evaluation\x27;

    /**
     * The mautic.campaign_on_event_jump_to_event event is dispatched when a campaign jump to event is triggered.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\PendingEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_JUMP_TO_EVENT = \x27mautic.campaign_on_event_jump_to_event\x27;

    /**
     * The mautic.lead.on_campaign_action_change_membership event is dispatched when the campaign action to change a contact\x27s membership is executed.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\PendingEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_ACTION_CHANGE_MEMBERSHIP = \x27mautic.lead.on_campaign_action_change_membership\x27;

    /**
     * @deprecated 2.13.0; to be removed in 3.0. Listen to ON_EVENT_EXECUTED and ON_EVENT_FAILED
     *
     * The mautic.campaign_on_event_execution event is dispatched when a campaign event is executed.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_EXECUTION = \x27mautic.campaign_on_event_execution\x27;

    /**
     * @deprecated 2.13.0; to be removed in 3.0; Listen to ON_EVENT_DECISION_EVALUATION instead
     *
     * The mautic.campaign_on_event_decision_trigger event is dispatched after a lead decision triggers a set of actions or if the decision is set
     * as a root level event.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\CampaignDecisionEvent instance.
     *
     * @var string
     */
    public const ON_EVENT_DECISION_TRIGGER = \x27mautic.campaign_on_event_decision_trigger\x27;

    /**
     * The mautic.campaign_failure_notify event is dispatched after campaign event is failed for a contact.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\NotifyOfFailureEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_FAILURE_NOTIFY = \x27mautic.campaign_failure_notify\x27;

    /**
     * The mautic.campaign_unpublish_notify event is dispatched after campaign event is auto unpublished after failures.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\NotifyOfUnpublishEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_UNPUBLISH_NOTIFY = \x27mautic.campaign_unpublish_notify\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/CampaignEvents.php";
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
        return new Source("", "@bundles/CampaignBundle/CampaignEvents.php", "/var/www/html/mautic/app/bundles/CampaignBundle/CampaignEvents.php");
    }
}
