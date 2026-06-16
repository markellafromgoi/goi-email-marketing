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

/* @bundles/SmsBundle/Assets/js/sms.js */
class __TwigTemplate_e881a52304da24583cb3472f6a43f9d9 extends Template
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
        yield "/** SmsBundle **/
Mautic.smsOnLoad = function (container, response) {
    const smsMessage = mQuery(\x27#sms_message\x27);

    if (smsMessage.length) {
        Mautic.setSmsCharactersCount(smsMessage);
        smsMessage.on(\x27input\x27, () => {
            Mautic.setSmsCharactersCount(smsMessage);
        });
    }

    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27sms\x27);
    }

    if (mQuery(\x27table.sms-list\x27).length) {
        var ids = [];
        mQuery(\x27td.col-stats\x27).each(function () {
            var id = mQuery(this).attr(\x27data-stats\x27);
            ids.push(id);
        });

        // Get all stats numbers in batches of 10
        while (ids.length > 0) {
            let batchIds = ids.splice(0, 10);
            Mautic.ajaxActionRequest(
                \x27sms:getSmsCountStats\x27,
                {ids: batchIds},
                function (response) {
                    if (response.success && response.stats) {
                        for (var i = 0; i < response.stats.length; i++) {
                            var stat = response.stats[i];
                            if (mQuery(\x27#pending-\x27 + stat.id).length) {
                                if (stat.pending) {
                                    mQuery(\x27#pending-\x27 + stat.id + \x27 > a\x27).html(stat.pending);
                                    mQuery(\x27#pending-\x27 + stat.id).removeClass(\x27hide\x27);
                                }
                            }
                        }
                    }
                },
                false,
                true
            );
        }
    }

    Mautic.initSmsAtWho();
};

Mautic.setSmsCharactersCount = function (smsMessage) {
    mQuery(\x27#sms_nb_char\x27).text((smsMessage.val().length))
};


Mautic.initSmsAtWho = function () {
    var smsMessage = mQuery(\x27#sms_message, #send_sms_message\x27);
    smsMessage.each(function () {
        var obj = mQuery(this);
        var callbackAttr = obj.attr(\x27data-token-callback\x27);
        if (typeof callbackAttr == \x27undefined\x27) {
            obj.attr(\x27data-token-callback\x27, \x27sms:getBuilderTokens\x27);
            obj.attr(\x27data-token-activator\x27, \x27{\x27);
            obj.attr(\x27data-token-visual\x27, \x27false\x27);
            Mautic.initAtWho(obj, obj.attr(\x27data-token-callback\x27));
        }
    })
}

Mautic.selectSmsType = function(smsType) {
    if (smsType == \x27list\x27) {
        mQuery(\x27#leadList\x27).removeClass(\x27hide\x27);
        mQuery(\x27#publishStatus\x27).addClass(\x27hide\x27);
        mQuery(\x27.page-header h3\x27).text(mauticLang.newListSms);
    } else {
        mQuery(\x27#publishStatus\x27).removeClass(\x27hide\x27);
        mQuery(\x27#leadList\x27).addClass(\x27hide\x27);
        mQuery(\x27.page-header h3\x27).text(mauticLang.newTemplateSms);
    }

    mQuery(\x27#sms_smsType\x27).val(smsType);

    mQuery(\x27body\x27).removeClass(\x27noscroll\x27);

    mQuery(\x27.sms-type-modal\x27).remove();
    mQuery(\x27.sms-type-modal-backdrop\x27).remove();
};

Mautic.standardSmsUrl = function(options) {
    if (!options) {
        return;
    }

    var url = options.windowUrl;
    if (url) {
        var editEmailKey = \x27/sms/edit/smsId\x27;
        if (url.indexOf(editEmailKey) > -1) {
            options.windowUrl = url.replace(\x27smsId\x27, mQuery(\x27#campaignevent_properties_sms\x27).val());
        }
    }

    return options;
};

Mautic.disabledSmsAction = function(opener) {
    if (typeof opener == \x27undefined\x27) {
        opener = window;
    }

    var sms = opener.mQuery(\x27#campaignevent_properties_sms\x27).val();

    var disabled = sms === \x27\x27 || sms === null;

    opener.mQuery(\x27#campaignevent_properties_editSmsButton\x27).prop(\x27disabled\x27, disabled);
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/SmsBundle/Assets/js/sms.js";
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
        return new Source("", "@bundles/SmsBundle/Assets/js/sms.js", "/var/www/html/mautic/app/bundles/SmsBundle/Assets/js/sms.js");
    }
}
