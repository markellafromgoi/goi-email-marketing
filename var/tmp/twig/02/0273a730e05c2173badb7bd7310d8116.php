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

/* @bundles/EmailBundle/Assets/js/config.js */
class __TwigTemplate_0100b3cb133b16d1f545aa381c98349c extends Template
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
        yield "Mautic.testMonitoredEmailServerConnection = function(mailbox) {
    var data = {
        host:       mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_host\x27).val(),
        port:       mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_port\x27).val(),
        encryption: mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_encryption\x27).val(),
        user:       mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_user\x27).val(),
        password:   mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_password\x27).val(),
        mailbox:    mailbox
    };

    var abortCall = false;
    if (!data.host) {
        mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_host\x27).parent().addClass(\x27has-error\x27);
        abortCall = true;
    } else {
        mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_host\x27).parent().removeClass(\x27has-error\x27);
    }

    if (!data.port) {
        mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_port\x27).parent().addClass(\x27has-error\x27);
        abortCall = true;
    } else {
        mQuery(\x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_port\x27).parent().removeClass(\x27has-error\x27);
    }

    if (abortCall) {
        return;
    }

    mQuery(\x27#\x27 + mailbox + \x27TestButtonContainer .ri-loader-3-line\x27).removeClass(\x27hide\x27);

    Mautic.ajaxActionRequest(\x27email:testMonitoredEmailServerConnection\x27, data, function(response) {
        var theClass = (response.success) ? \x27has-success\x27 : \x27has-error\x27;
        var theMessage = response.message;
        mQuery(\x27#\x27 + mailbox + \x27TestButtonContainer\x27).removeClass(\x27has-success has-error\x27).addClass(theClass);
        mQuery(\x27#\x27 + mailbox + \x27TestButtonContainer .help-block\x27).html(theMessage);
        mQuery(\x27#\x27 + mailbox + \x27TestButtonContainer .ri-loader-3-line\x27).addClass(\x27hide\x27);

        if (response.folders) {
            if (mailbox == \x27general\x27) {
                // Update applicable folders
                mQuery(\x27select[data-imap-folders]\x27).each(
                    function(index) {
                        var thisMailbox = mQuery(this).data(\x27imap-folders\x27);
                        if (mQuery(\x27#config_emailconfig_monitored_email_\x27 + thisMailbox + \x27_override_settings_0\x27).is(\x27:checked\x27)) {
                            var folder = \x27#config_emailconfig_monitored_email_\x27 + thisMailbox + \x27_folder\x27;
                            var curVal = mQuery(folder).val();
                            mQuery(folder).html(response.folders);
                            mQuery(folder).val(curVal);
                            mQuery(folder).trigger(\x27chosen:updated\x27);
                        }
                    }
                );
            } else {
                // Find and update folder lists
                var folder = \x27#config_emailconfig_monitored_email_\x27 + mailbox + \x27_folder\x27;
                var curVal = mQuery(folder).val();
                mQuery(folder).html(response.folders);
                mQuery(folder).val(curVal);
                mQuery(folder).trigger(\x27chosen:updated\x27);
            }
        }
    });
};

Mautic.disableSendTestEmailButton = function(element) {
    mQuery(element).closest(\x27.tab-pane\x27).find(\x27.config-dsn-test-container\x27).each(function () {Mautic.configDsnTestDisable(this)});
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/Assets/js/config.js";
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
        return new Source("", "@bundles/EmailBundle/Assets/js/config.js", "/var/www/html/mautic/app/bundles/EmailBundle/Assets/js/config.js");
    }
}
