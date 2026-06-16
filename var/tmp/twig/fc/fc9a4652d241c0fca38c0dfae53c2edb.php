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

/* @bundles/NotificationBundle/Assets/js/notification.js */
class __TwigTemplate_87b8492f9f24a48aa5ab7742d5e1f153 extends Template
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
        yield "/** NotificationBundle **/
Mautic.notificationOnLoad = function (container, response) {
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27notification\x27);
    }

    Mautic.activatePreviewPanelUpdate();
};

Mautic.selectNotificationType = function(notificationType) {
    if (notificationType == \x27list\x27) {
        mQuery(\x27#leadList\x27).removeClass(\x27hide\x27);
        mQuery(\x27#publishStatus\x27).addClass(\x27hide\x27);
        mQuery(\x27.page-header h3\x27).text(mauticLang.newListNotification);
    } else {
        mQuery(\x27#publishStatus\x27).removeClass(\x27hide\x27);
        mQuery(\x27#leadList\x27).addClass(\x27hide\x27);
        mQuery(\x27.page-header h3\x27).text(mauticLang.newTemplateNotification);
    }

    mQuery(\x27#notification_notificationType\x27).val(notificationType);

    mQuery(\x27body\x27).removeClass(\x27noscroll\x27);

    mQuery(\x27.notification-type-modal\x27).remove();
    mQuery(\x27.notification-type-modal-backdrop\x27).remove();
};

Mautic.standardNotificationUrl = function(options) {
    if (!options) {
        return;
    }

    var url = options.windowUrl;
    if (url) {
        var editEmailKey = \x27/notifications/edit/notificationId\x27;
        var previewEmailKey = \x27/notifications/preview/notificationId\x27;
        if (url.indexOf(editEmailKey) > -1 ||
            url.indexOf(previewEmailKey) > -1) {
            options.windowUrl = url.replace(\x27notificationId\x27, mQuery(\x27#campaignevent_properties_notification\x27).val());
        }
    }

    return options;
};

Mautic.disabledNotificationAction = function(opener) {
    if (typeof opener == \x27undefined\x27) {
        opener = window;
    }

    var notification = opener.mQuery(\x27#campaignevent_properties_notification\x27).val();

    var disabled = notification === \x27\x27 || notification === null;

    opener.mQuery(\x27#campaignevent_properties_editNotificationButton\x27).prop(\x27disabled\x27, disabled);
};

Mautic.activatePreviewPanelUpdate = function () {
    var notificationPreview = mQuery(\x27#notification-preview\x27);
    var notificationForm    = mQuery(\x27form[name=\"notification\"]\x27);

    if (notificationPreview.length && notificationForm.length) {
        var inputs = notificationForm.find(\x27input,textarea\x27);

        inputs.on(\x27blur\x27, function () {
            var \$this = mQuery(this);
            var name  = \$this.attr(\x27name\x27);

            if (name === \x27notification[heading]\x27) {
                notificationPreview.find(\x27h4\x27).text(\$this.val());
            }

            if (name === \x27notification[message]\x27) {
                notificationPreview.find(\x27p\x27).text(\$this.val());
            }

            if (name === \x27notification[url]\x27) {
                notificationPreview.find(\x27span\x27).not(\x27.ri-notification-3-fill\x27).text(\$this.val());
            }
        });
    }
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/NotificationBundle/Assets/js/notification.js";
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
        return new Source("", "@bundles/NotificationBundle/Assets/js/notification.js", "/var/www/html/mautic/app/bundles/NotificationBundle/Assets/js/notification.js");
    }
}
