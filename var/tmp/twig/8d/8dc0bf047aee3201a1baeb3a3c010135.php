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

/* @bundles/ChannelBundle/ChannelEvents.php */
class __TwigTemplate_0277a2eec0ad6a52fd1d8417d29475d6 extends Template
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

namespace Mautic\\ChannelBundle;

final class ChannelEvents
{
    /**
     * The mautic.add_channel event registers communication channels.
     *
     * The event listener receives a Mautic\\ChannelBundle\\Event\\ChannelEvent instance.
     *
     * @var string
     */
    public const ADD_CHANNEL = \x27mautic.add_channel\x27;

    /**
     * The mautic.channel_broadcast event is dispatched by the mautic:send:broadcast command to process communication to pending contacts.
     *
     * The event listener receives a Mautic\\ChannelBundle\\Event\\ChannelBroadcastEvent instance.
     *
     * @var string
     */
    public const CHANNEL_BROADCAST = \x27mautic.channel_broadcast\x27;

    /**
     * The mautic.message_queued event is dispatched to save a message to the queue.
     *
     * The event listener receives a Mautic\\ChannelBundle\\Event\\MessageQueueEvent instance.
     *
     * @var string
     */
    public const MESSAGE_QUEUED = \x27mautic.message_queued\x27;

    /**
     * The mautic.process_message_queue event is dispatched to be processed by a listener.
     *
     * The event listener receives a Mautic\\ChannelBundle\\Event\\MessageQueueProcessEvent instance.
     *
     * @var string
     */
    public const PROCESS_MESSAGE_QUEUE = \x27mautic.process_message_queue\x27;

    /**
     * The mautic.process_message_queue_batch event is dispatched to process a batch of messages by channel and channel ID.
     *
     * The event listener receives a Mautic\\ChannelBundle\\Event\\MessageQueueBatchProcessEvent instance.
     *
     * @var string
     */
    public const PROCESS_MESSAGE_QUEUE_BATCH = \x27mautic.process_message_queue_batch\x27;

    /**
     * The mautic.channel.on_campaign_batch_action event is dispatched when the campaign action triggers.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\PendingEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_BATCH_ACTION = \x27mautic.channel.on_campaign_batch_action\x27;

    /**
     * The mautic.message_pre_save event is dispatched right before a form is persisted.
     *
     * The event listener receives a
     * Mautic\\ChannelEvent\\Event\\MessageEvent instance.
     *
     * @var string
     */
    public const MESSAGE_PRE_SAVE = \x27mautic.message_pre_save\x27;

    /**
     * The mautic.message_post_save event is dispatched right after a form is persisted.
     *
     * The event listener receives a
     * Mautic\\ChannelEvent\\Event\\MessageEvent instance.
     *
     * @var string
     */
    public const MESSAGE_POST_SAVE = \x27mautic.message_post_save\x27;

    /**
     * The mautic.message_pre_delete event is dispatched before a form is deleted.
     *
     * The event listener receives a
     * Mautic\\ChannelEvent\\Event\\MessageEvent instance.
     *
     * @var string
     */
    public const MESSAGE_PRE_DELETE = \x27mautic.message_pre_delete\x27;

    /**
     * The mautic.message_post_delete event is dispatched after a form is deleted.
     *
     * The event listener receives a
     * Mautic\\ChannelEvent\\Event\\MessageEvent instance.
     *
     * @var string
     */
    public const MESSAGE_POST_DELETE = \x27mautic.message_post_delete\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ChannelBundle/ChannelEvents.php";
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
        return new Source("", "@bundles/ChannelBundle/ChannelEvents.php", "/var/www/html/mautic/app/bundles/ChannelBundle/ChannelEvents.php");
    }
}
