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

/* @bundles/EmailBundle/EmailEvents.php */
class __TwigTemplate_3d2043884a9e57c93f23bdf198241002 extends Template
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

namespace Mautic\\EmailBundle;

/**
 * Events available for EmailBundle.
 */
final class EmailEvents
{
    /**
     * The mautic.email_token_replacement event is thrown right before the content is returned.
     *
     * The event listener receives a
     * Mautic\\CoreBundle\\Event\\TokenReplacementEvent instance.
     *
     * @var string
     */
    public const TOKEN_REPLACEMENT = \x27mautic.email_token_replacement\x27;

    /**
     * The mautic.email_address_token_replacement event is thrown right before a email address token needs replacement.
     *
     * The event listener receives a
     * Mautic\\CoreBundle\\Event\\TokenReplacementEvent instance.
     *
     * @var string
     */
    public const ON_EMAIL_ADDRESS_TOKEN_REPLACEMENT = \x27mautic.email_address_token_replacement\x27;

    /**
     * The mautic.email_on_open event is dispatched when an email is opened.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailOpenEvent instance.
     *
     * @var string
     */
    public const EMAIL_ON_OPEN = \x27mautic.email_on_open\x27;

    /**
     * The mautic.email_on_send event is dispatched when an email is sent.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailSendEvent instance.
     *
     * @var string
     */
    public const EMAIL_ON_SEND = \x27mautic.email_on_send\x27;

    /**
     * The mautic.email_pre_send event is dispatched when an email is clicked.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailSendEvent instance.
     *
     * @var string
     */
    public const EMAIL_PRE_SEND = \x27mautic.email_pre_send\x27;

    /**
     * The mautic.email_on_display event is dispatched when an email is viewed via a browser.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailSendEvent instance.
     *
     * @var string
     */
    public const EMAIL_ON_DISPLAY = \x27mautic.email_on_display\x27;

    /**
     * The mautic.email_on_build event is dispatched before displaying the email builder form to allow adding of tokens.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_ON_BUILD = \x27mautic.email_on_build\x27;

    /**
     * The mautic.email_pre_save event is dispatched right before a email is persisted.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_PRE_SAVE = \x27mautic.email_pre_save\x27;

    /**
     * The mautic.email_post_save event is dispatched right after a email is persisted.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_POST_SAVE = \x27mautic.email_post_save\x27;

    /**
     * The mautic.email_pre_delete event is dispatched prior to when a email is deleted.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_PRE_DELETE = \x27mautic.email_pre_delete\x27;

    /**
     * The mautic.email_post_delete event is dispatched after a email is deleted.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_POST_DELETE = \x27mautic.email_post_delete\x27;

    /**
     * The mautic.monitored_email_config event is dispatched during the configuration in order to inject custom folder locations.
     *
     * The event listener receives a Mautic\\CoreBundle\\Event\\MonitoredEmailEvent instance.
     *
     * @var string
     */
    public const MONITORED_EMAIL_CONFIG = \x27mautic.monitored_email_config\x27;

    /**
     * The mautic.on_email_parse event is dispatched when a monitored email box retrieves messages.
     *
     * The event listener receives a Mautic\\EmailBundle\\Event\\ParseEmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_PARSE = \x27mautic.on_email_parse\x27;

    /**
     * The mautic.on_email_pre_fetch event is dispatched prior to fetching email through a configured monitored inbox in order to set
     * search criteria for the mail to be fetched.
     *
     * The event listener receives a Mautic\\EmailBundle\\Event\\ParseEmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_PRE_FETCH = \x27mautic.on_email_pre_fetch\x27;

    /**
     * The mautic.on_email_failed event is dispatched when an email has failed to clear the queue and is about to be deleted
     * in order to give a bundle a chance to do an action based on failed email if required.
     *
     * The event listener receives a Mautic\\EmailBundle\\Event\\QueueEmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_FAILED = \x27mautic.on_email_failed\x27;

    /**
     * The mautic.on_email_resend event is dispatched when an attempt to resend an email occurs
     * in order to give a bundle a chance to do an action based on failed email if required.
     *
     * The event listener receives a Mautic\\EmailBundle\\Event\\QueueEmailEvent instance.
     *
     * @var string
     */
    public const EMAIL_RESEND = \x27mautic.on_email_resend\x27;

    /**
     * The mautic.email.on_campaign_batch_action event is dispatched when the campaign action triggers.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\PendingEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_BATCH_ACTION = \x27mautic.email.on_campaign_batch_action\x27;

    /**
     * The mautic.email.on_campaign_trigger_decision event is fired when the campaign action triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_DECISION = \x27mautic.email.on_campaign_trigger_decision\x27;

    /**
     * The mautic.email.on_campaign_trigger_condition event is dispatched when the campaign condition triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_CONDITION = \x27mautic.email.on_campaign_trigger_condition\x27;

    /**
     * The mautic.email_on_reply event is dispatched when an reply came to an email.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailOpenEvent instance.
     *
     * @var string
     */
    public const EMAIL_ON_REPLY = \x27mautic.email_on_reply\x27;

    /**
     * The mautic.email.on_email_validation event is dispatched when an email is validated through the validator.
     *
     * The event listener receives a Mautic\\EmailBundle\\Event\\EmailValidationEvent
     *
     * @var string
     */
    public const ON_EMAIL_VALIDATION = \x27mautic.email.on_email_validation\x27;

    /**
     * The mautic.email.on_sent_email_to_user event is dispatched when email is sent to user.
     *
     * The event listener receives a
     * Mautic\\PointBundle\\Events\\TriggerExecutedEvent
     *
     * @var string
     */
    public const ON_SENT_EMAIL_TO_USER = \x27mautic.email.on_sent_email_to_user\x27;

    /**
     * @deprecated 2.13.0; to be removed in 3.0. Listen to ON_CAMPAIGN_BATCH_ACTION instead.
     *
     * The mautic.email.on_campaign_trigger_action event is fired when the campaign action triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_ACTION = \x27mautic.email.on_campaign_trigger_action\x27;

    /**
     * The mautic.email.on_transport_webhook event is fired when an email transport service sends Mautic a webhook request.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\TransportWebhookEvent
     *
     * @var string
     */
    public const ON_TRANSPORT_WEBHOOK = \x27mautic.email.on_transport_webhook\x27;

    /**
     * The mautic.email.on_open_rate_winner event is fired when there is a need to determine open rate winner.
     *
     * The event listener receives a
     * Mautic\\CoreBundle\\Event\\DetermineWinnerEvent
     *
     * @var string
     */
    public const ON_DETERMINE_OPEN_RATE_WINNER = \x27mautic.email.on_open_rate_winner\x27;

    /**
     * The mautic.email.on_open_rate_winner event is fired when there is a need to determine clickthrough rate winner.
     *
     * The event listener receives a
     * Mautic\\CoreBundles\\Event\\DetermineWinnerEvent
     *
     * @var string
     */
    public const ON_DETERMINE_CLICKTHROUGH_RATE_WINNER = \x27mautic.email.on_clickthrough_rate_winner\x27;

    /**
     * The mautic.email.on_email_stat_pre_save event is fired before an email stat batch is saved.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailStatEvent
     */
    public const ON_EMAIL_STAT_PRE_SAVE = \x27mautic.email.on_email_stat_pre_save\x27;

    /**
     * The mautic.email.on_email_stat_post_save event is fired after an email stat batch is saved.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailStatEvent
     */
    public const ON_EMAIL_STAT_POST_SAVE = \x27mautic.email.on_email_stat_post_save\x27;

    /**
     * The mautic.email.on_edit_submit event is fired after an email edit is successfully submitted.
     *
     * The event listener receives a
     * Mautic\\EmailBundle\\Event\\EmailEditSubmitEvent
     */
    public const ON_EMAIL_EDIT_SUBMIT = \x27mautic.email.on_edit_submit\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/EmailEvents.php";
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
        return new Source("", "@bundles/EmailBundle/EmailEvents.php", "/var/www/html/mautic/app/bundles/EmailBundle/EmailEvents.php");
    }
}
