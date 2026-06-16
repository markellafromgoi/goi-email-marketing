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

/* @bundles/ConfigBundle/Assets/js/config.js */
class __TwigTemplate_23f2512daaed166adc6efe15064b98dc extends Template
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
        yield "//ConfigBundle

Mautic.removeConfigValue = function(action, el) {
    Mautic.executeAction(action, function(response) {
    \tif (response.success) {
            mQuery(el).parent().addClass(\x27hide\x27);
        }
\t});
};

/**
 *
 * @returns string|false
 */
Mautic.parseQuery = function (query) {
    var vars = query.split(\x27&\x27);
    var queryString = {};
    for (var i = 0; i < vars.length; i++) {
        var pair = vars[i].split(\x27=\x27);
        var key = decodeURIComponent(pair[0]);
        var value = decodeURIComponent(pair[1]);
        // If first entry with this name
        if (typeof queryString[key] === \x27undefined\x27) {
            queryString[key] = decodeURIComponent(value);
            // If second entry with this name
        } else if (typeof queryString[key] === \x27string\x27) {
            var arr = [queryString[key], decodeURIComponent(value)];
            queryString[key] = arr;
            // If third or later entry with this name
        } else {
            queryString[key].push(decodeURIComponent(value));
        }
    }
    return queryString;
}

Mautic.parseUrlHashParameter = function(url) {
    var url = url.split(\x27#\x27);
    if (\x27undefined\x27 != typeof url[1]) {
        return url[1];
    }

    return false;
}

Mautic.observeConfigTabs = function() {

    if (!mQuery(\x27#config_coreconfig_last_shown_tab\x27).length) {
        return;
    }

    var parameters = Mautic.parseQuery(window.location.search.substr(1));
    if (\x27undefined\x27 != typeof parameters[\x27tab\x27]) {
        mQuery(\x27#config_coreconfig_last_shown_tab\x27).val(parameters[\x27tab\x27]);
        mQuery(\x27a[data-toggle=\"tab\"]\x27).each(function (i, tab) {
            if (mQuery(tab).attr(\x27href\x27) == (\x27#\x27 + parameters[\x27tab\x27])) {
                mQuery(tab).tab(\x27show\x27);
            }
        });
    }

    mQuery(\x27a[data-toggle=\"tab\"]\x27).on(\x27show.bs.tab\x27, function (e) {
        var tab = Mautic.parseUrlHashParameter(e.target.href);
        if (tab) {
            mQuery(\x27#config_coreconfig_last_shown_tab\x27).val(tab);
        }
    });
}

Mautic.resetEmailsToNotification = function(obj) {
    const send_to_owner = obj.value;
    if (parseInt(send_to_owner, 10) === 1)
    {
        mQuery(obj).closest(\x27.panel-body\x27).find(\x27.notification_email_addresses\x27).val(\x27\x27);
    }
};

Mautic.configDsnTestExecute = function(element, action, key) {
    const \$button = mQuery(element),
        \$container = \$button.closest(\x27.config-dsn-container\x27);

    \$container.find(\x27.ri-loader-3-line\x27).removeClass(\x27hide\x27);

    Mautic.ajaxActionRequest(action, {key: key}, function(response) {
        const theClass = (response.success) ? \x27has-success\x27 : \x27has-error\x27,
            theMessage = response.message;
        \$container.find(\x27.config-dsn-test-container\x27).removeClass(\x27has-success has-error\x27).addClass(theClass);
        \$container.find(\x27.help-block .status-msg\x27).html(theMessage);
        \$container.find(\x27.ri-loader-3-line\x27).addClass(\x27hide\x27);
    });
};

Mautic.configDsnTestDisable = function(element) {
    const \$container = mQuery(element).closest(\x27.config-dsn-container\x27);

    \$container.find(\x27.help-block .status-msg\x27).html(\x27\x27);
    \$container.find(\x27.help-block .save-config-msg\x27).removeClass(\x27hide\x27);
    \$container.find(\x27.config-dsn-test-button\x27).prop(\x27disabled\x27, true).addClass(\x27disabled\x27);
};


Mautic.showAnonymizeWarningMessage = function(anonymize_ip) {
    if (mQuery(anonymize_ip).siblings(\x27.toggle__label\x27).attr(\x27aria-checked\x27) === \x27true\x27) {
        mQuery(\x27.anonymize_ip_address\x27).addClass(\x27hide\x27);
    } else {
        mQuery(\x27.anonymize_ip_address\x27).removeClass(\x27hide\x27);
    }
};

mQuery(Mautic.observeConfigTabs);
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ConfigBundle/Assets/js/config.js";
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
        return new Source("", "@bundles/ConfigBundle/Assets/js/config.js", "/var/www/html/mautic/app/bundles/ConfigBundle/Assets/js/config.js");
    }
}
