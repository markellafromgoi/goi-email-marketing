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

/* @bundles/SmsBundle/SmsEvents.php */
class __TwigTemplate_b0716a9a0a958b4f82136091d756f8fc extends Template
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

namespace Mautic\\SmsBundle;

/**
 * Events available for SmsBundle.
 */
final class SmsEvents
{
    /**
     * The mautic.sms_token_replacement event is thrown right before the content is returned.
     *
     * The event listener receives a
     * Mautic\\CoreBundle\\Event\\TokenReplacementEvent instance.
     *
     * @var string
     */
    public const TOKEN_REPLACEMENT = \x27mautic.sms_token_replacement\x27;

    /**
     * The mautic.sms_on_send event is thrown when a sms is sent.
     *
     * The event listener receives a
     * Mautic\\SmsBundle\\Event\\SmsSendEvent instance.
     *
     * @var string
     */
    public const SMS_ON_SEND = \x27mautic.sms_on_send\x27;

    /**
     * The mautic.sms_pre_save event is thrown right before a sms is persisted.
     *
     * The event listener receives a
     * Mautic\\SmsBundle\\Event\\SmsEvent instance.
     *
     * @var string
     */
    public const SMS_PRE_SAVE = \x27mautic.sms_pre_save\x27;

    /**
     * The mautic.sms_post_save event is thrown right after a sms is persisted.
     *
     * The event listener receives a
     * Mautic\\SmsBundle\\Event\\SmsEvent instance.
     *
     * @var string
     */
    public const SMS_POST_SAVE = \x27mautic.sms_post_save\x27;

    /**
     * The mautic.sms_pre_delete event is thrown prior to when a sms is deleted.
     *
     * The event listener receives a
     * Mautic\\SmsBundle\\Event\\SmsEvent instance.
     *
     * @var string
     */
    public const SMS_PRE_DELETE = \x27mautic.sms_pre_delete\x27;

    /**
     * The mautic.sms_post_delete event is thrown after a sms is deleted.
     *
     * The event listener receives a
     * Mautic\\SmsBundle\\Event\\SmsEvent instance.
     *
     * @var string
     */
    public const SMS_POST_DELETE = \x27mautic.sms_post_delete\x27;

    /**
     * The mautic.sms.on_campaign_trigger_action event is fired when the campaign action triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_ACTION = \x27mautic.sms.on_campaign_trigger_action\x27;

    /**
     * The mautic.sms.on_reply event is dispatched when a SMS service receives a reply.
     *
     * The event listener receives a Mautic\\SmsBundle\\Event\\ReplyEvent
     *
     * @var string
     */
    public const ON_REPLY = \x27mautic.sms.on_reply\x27;

    /**
     * The mautic.sms.on_campaign_reply event is dispatched when a SMS reply campaign decision is processed.
     *
     * The event listener receives a Mautic\\SmsBundle\\Event\\ReplyEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_REPLY = \x27mautic.sms.on_campaign_reply\x27;

    /**
     * The mautic.sms.on_tokens_build event is dispatched when a contact generate tokens are build.
     *
     * The event listener receives a
     * Mautic\\SmsBundle\\Event\\TokensBuildEvent
     */
    public const ON_SMS_TOKENS_BUILD = \x27mautic.sms.on_tokens_build\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/SmsBundle/SmsEvents.php";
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
        return new Source("", "@bundles/SmsBundle/SmsEvents.php", "/var/www/html/mautic/app/bundles/SmsBundle/SmsEvents.php");
    }
}
