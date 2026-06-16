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

/* @bundles/ChannelBundle/Assets/js/channel.js */
class __TwigTemplate_d6133ed4d12d7f3fda99296695338447 extends Template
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
        yield "Mautic.messagesOnLoad = function(container) {
    mQuery(container + \x27 .sortable-panel-wrapper .modal\x27).each(function() {
      // Move modals outside of the wrapper
      mQuery(this).closest(\x27.panel\x27).append(mQuery(this));
    });
};

Mautic.toggleChannelFormDisplay = function (el, channel) {
    Mautic.toggleTabPublished(el);

    if (mQuery(el).val() === \"1\" && mQuery(el).prop(\x27checked\x27)) {
        mQuery(el).closest(\x27.tab-pane\x27).find(\x27.message_channel_properties_\x27 + channel).removeClass(\x27hide\x27)
    } else {
        mQuery(el).closest(\x27.tab-pane\x27).find(\x27.message_channel_properties_\x27 + channel).addClass(\x27hide\x27);
    }
};

Mautic.cancelQueuedMessageEvent = function (channelId) {
    Mautic.ajaxActionRequest(\x27channel:cancelQueuedMessageEvent\x27,
        {
            channelId: channelId
        }, function (response) {
            if (response.success) {
                mQuery(\x27#queued-message-\x27+channelId).addClass(\x27disabled\x27);
                mQuery(\x27#queued-status-\x27+channelId).html(Mautic.translate(\x27mautic.message.queue.status.cancelled\x27));
            }
        }, false
    );
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ChannelBundle/Assets/js/channel.js";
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
        return new Source("", "@bundles/ChannelBundle/Assets/js/channel.js", "/var/www/html/mautic/app/bundles/ChannelBundle/Assets/js/channel.js");
    }
}
