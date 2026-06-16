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

/* @bundles/PluginBundle/Assets/js/plugin.js */
class __TwigTemplate_73fa1f872abd02c6da1d38af7d2cc34f extends Template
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
        yield "/* PluginBundle */
Mautic.matchedFields = function (index, object, integration) {
    var compoundMauticFields = [\x27mauticContactId\x27,\x27mauticContactTimelineLink\x27];

    if (mQuery(\x27#integration_details_featureSettings_updateDncByDate_0\x27).is(\x27:checked\x27)) {
        compoundMauticFields.push(\x27mauticContactIsContactableByEmail\x27);
    }
    var integrationField = mQuery(\x27#integration_details_featureSettings_\x27+object+\x27Fields_i_\x27 + index).attr(\x27data-value\x27);
    var mauticField = mQuery(\x27#integration_details_featureSettings_\x27+object+\x27Fields_m_\x27 + index + \x27 option:selected\x27).val();

    if(mQuery(\x27.btn-arrow\x27 + index).parent().attr(\x27data-force-direction\x27) != 1) {
        if (mQuery.inArray(mauticField, compoundMauticFields) >= 0) {
            mQuery(\x27.btn-arrow\x27 + index).removeClass(\x27active\x27);
            mQuery(\x27#integration_details_featureSettings_\x27 + object + \x27Fields_update_mautic\x27 + index + \x27_0\x27).attr(\x27checked\x27, \x27checked\x27);
            mQuery(\x27input[name=\"integration_details[featureSettings][\x27 + object + \x27Fields][update_mautic\x27 + index + \x27]\"]\x27).prop(\x27disabled\x27, true).trigger(\"chosen:updated\");
            mQuery(\x27.btn-arrow\x27 + index).addClass(\x27disabled\x27);
        }
        else {
            mQuery(\x27input[name=\"integration_details[featureSettings][\x27 + object + \x27Fields][update_mautic\x27 + index + \x27]\"]\x27).prop(\x27disabled\x27, false).trigger(\"chosen:updated\");
            mQuery(\x27.btn-arrow\x27 + index).removeClass(\x27disabled\x27);
        }
    }

    if (object == \x27lead\x27) {
        var updateMauticField = mQuery(\x27input[name=\"integration_details[featureSettings][\x27+object+\x27Fields][update_mautic\x27 + index + \x27]\"]:checked\x27).val();
    } else {
        var updateMauticField = mQuery(\x27input[name=\"integration_details[featureSettings][\x27+object+\x27Fields][update_mautic_company\x27 + index + \x27]\"]:checked\x27).val();
    }
    Mautic.ajaxActionRequest(\x27plugin:matchFields\x27, {object: object, integration: integration, integrationField : integrationField, mauticField: mauticField, updateMautic : updateMauticField}, function(response) {
        var theMessage = (response.success) ? \x27<i class=\"ri-check-line-circle text-success\"></i>\x27 : \x27\x27;
        mQuery(\x27#matched-\x27 + index + \"-\" + object).html(theMessage);
    });
};
Mautic.initiateIntegrationAuthorization = function() {
    mQuery(\x27#integration_details_in_auth\x27).val(1);

    Mautic.postForm(mQuery(\x27form[name=\"integration_details\"]\x27), \x27loadIntegrationAuthWindow\x27);
};

Mautic.loadIntegrationAuthWindow = function(response) {
    if (response.newContent) {
        Mautic.processModalContent(response, \x27#IntegrationEditModal\x27);
    } else {
        Mautic.stopPageLoadingBar();
        Mautic.stopIconSpinPostEvent();
        mQuery(\x27#integration_details_in_auth\x27).val(0);

        if (response.authUrl) {
            var generator = window.open(response.authUrl, \x27integrationauth\x27, \x27height=500,width=500\x27);

            if (!generator || generator.closed || typeof generator.closed == \x27undefined\x27) {
                alert(mauticLang.popupBlockerMessage);
            }
        }
    }
};

Mautic.refreshIntegrationForm = function() {
    var opener = window.opener;
    if(opener) {
            var form = opener.mQuery(\x27form[name=\"integration_details\"]\x27);
            if (form.length) {
                var action = form.attr(\x27action\x27);
                if (action) {
                    opener.Mautic.startModalLoadingBar(\x27#IntegrationEditModal\x27);
                    opener.Mautic.loadAjaxModal(\x27#IntegrationEditModal\x27, action);
                }
            }
    }

    window.close()
};

Mautic.integrationOnLoad = function(container, response) {
    if (response && response.name) {
        var integration = \x27.integration-\x27 + response.name;
        if (response.enabled) {
            mQuery(integration).removeClass(\x27integration-disabled\x27);
        } else {
            mQuery(integration).addClass(\x27integration-disabled\x27);
        }
    } else {
        Mautic.filterIntegrations();
    }
    mQuery(\x27[data-toggle=\"tooltip\"]\x27).tooltip();
};

Mautic.integrationConfigOnLoad = function(container) {
    if (mQuery(\x27.fields-container select.integration-field\x27).length) {
        var selects = mQuery(\x27.fields-container select.integration-field\x27);
        selects.on(\x27change\x27, function() {
            var select   = mQuery(this),
                newValue = select.val(),
                previousValue = select.attr(\x27data-value\x27);
            select.attr(\x27data-value\x27, newValue);

            var groupSelects = mQuery(this).closest(\x27.fields-container\x27).find(\x27select.integration-field\x27).not(select);

            // Enable old value
            if (previousValue) {
                mQuery(\x27option[value=\"\x27 + previousValue + \x27\"]\x27, groupSelects).each(function() {
                    if (!mQuery(this).closest(\x27select\x27).prop(\x27disabled\x27)) {
                        mQuery(this).prop(\x27disabled\x27, false);
                        mQuery(this).removeAttr(\x27disabled\x27);
                    }
                });
            }

            if (newValue) {
                mQuery(\x27option[value=\"\x27 + newValue + \x27\"]\x27, groupSelects).each(function() {
                    if (!mQuery(this).closest(\x27select\x27).prop(\x27disabled\x27)) {
                        mQuery(this).prop(\x27disabled\x27, true);
                        mQuery(this).attr(\x27disabled\x27, \x27disabled\x27);
                    }
                });
            }

            groupSelects.each(function() {
                mQuery(this).trigger(\x27chosen:updated\x27);
            });
        });

        selects.each(function() {
            if (!mQuery(this).closest(\x27.field-container\x27).hasClass(\x27hide\x27)) {
                mQuery(this).trigger(\x27change\x27);
            }
        });
    }
};

Mautic.filterIntegrations = function(update) {
    var filter = mQuery(\x27#integrationFilter\x27).val();

    if (update) {
        mQuery.ajax({
            url: mauticAjaxUrl,
            type: \"POST\",
            data: \"action=plugin:setIntegrationFilter&plugin=\" + filter
        });
    }

    //activate shuffles
    if (mQuery(\x27.native-integrations\x27).length) {
        //give a slight delay in order for images to load so that shuffle starts out with correct dimensions
        setTimeout(function () {
            var Shuffle = window.Shuffle,
                element = document.querySelector(\x27.native-integrations\x27),
                shuffleOptions = {
                    itemSelector: \x27.shuffle-item\x27
                };

            // Using global variable to make it available outside of the scope of this function
            window.nativeIntegrationsShuffleInstance = new Shuffle(element, shuffleOptions);

            window.nativeIntegrationsShuffleInstance.filter(function(\$el) {
                if (filter) {
                    return mQuery(\$el).hasClass(\x27plugin\x27 + filter);
                } else {
                    // Shuffle.js has a bug. It hides the first item when we reset the filter.
                    // This fixes it.
                    mQuery(shuffleOptions.itemSelector).first().css(\x27transform\x27, \x27\x27);
                    return true;
                }
            });

            // Update shuffle on sidebar minimize/maximize
            mQuery(\"html\")
                .on(\"fa.sidebar.minimize\", function() {
                    setTimeout(function() {
                        window.nativeIntegrationsShuffleInstance.update();
                    }, 1000);
                })
                .on(\"fa.sidebar.maximize\", function() {
                    setTimeout(function() {
                        window.nativeIntegrationsShuffleInstance.update();
                    }, 1000);
                });

            // This delay is needed so that the tab has time to render and the sizes are correctly calculated
            mQuery(\x27#plugin-nav-tabs a\x27).click(function () {
                setTimeout(function() {
                    window.nativeIntegrationsShuffleInstance.update();
                }, 500);
            });
        }, 500);
    }
};

Mautic.getIntegrationLeadFields = function (integration, el, settings) {

    if (typeof settings == \x27undefined\x27) {
        settings = {};
    }
    settings.integration = integration;
    settings.object      = \x27lead\x27;

    Mautic.getIntegrationFields(settings, 1, el);
};

Mautic.getIntegrationCompanyFields = function (integration, el, settings) {
    if (typeof settings == \x27undefined\x27) {
        settings = {};
    }
    settings.integration = integration;
    settings.object      = \x27company\x27;

    Mautic.getIntegrationFields(settings, 1, el);
};

Mautic.getIntegrationFields = function(settings, page, el) {
    var object    = settings.object ? settings.object : \x27lead\x27;
    var fieldsTab = (\x27lead\x27 === object) ? \x27#fields-tab\x27 : \x27#\x27+object+\x27-fields-container\x27;

    if (el && mQuery(el).is(\x27input\x27)) {
        Mautic.activateLabelLoadingIndicator(mQuery(el).attr(\x27id\x27));

        var namePrefix = mQuery(el).attr(\x27name\x27).split(\x27[\x27)[0];
        if (\x27integration_details\x27 !== namePrefix) {
            var nameParts = mQuery(el).attr(\x27name\x27).match(/\\[.*?\\]+/g);
            nameParts = nameParts.slice(0, -1);
            settings.prefix = namePrefix + nameParts.join(\x27\x27) + \"[\" + object + \"Fields]\";
        }
    }
    var fieldsContainer = \x27#\x27+object+\x27FieldsContainer\x27;

    var inModal = mQuery(fieldsContainer).closest(\x27.modal\x27);
    if (inModal) {
        var modalId = \x27#\x27+mQuery(fieldsContainer).closest(\x27.modal\x27).attr(\x27id\x27);
        Mautic.startModalLoadingBar(modalId);
    }

    Mautic.ajaxActionRequest(\x27plugin:getIntegrationFields\x27,
        {
            page: page,
            integration: (settings.integration) ? settings.integration : null,
            settings: settings
        },
        function(response) {
            if (response.success) {
                mQuery(fieldsContainer).replaceWith(response.html);
                Mautic.onPageLoad(fieldsContainer);
                Mautic.integrationConfigOnLoad(fieldsContainer);
                if (mQuery(fieldsTab).length) {
                    mQuery(fieldsTab).removeClass(\x27hide\x27);
                }
            } else {
                if (mQuery(fieldsTab).length) {
                    mQuery(fieldsTab).addClass(\x27hide\x27);
                }
            }

            if (el) {
                Mautic.removeLabelLoadingIndicator();
            }

            if (inModal) {
                Mautic.stopModalLoadingBar(modalId);
            }
        }
    );
};

Mautic.getIntegrationConfig = function (el, settings) {
    Mautic.activateLabelLoadingIndicator(mQuery(el).attr(\x27id\x27));

    if (typeof settings == \x27undefined\x27) {
        settings = {};
    }

    settings.name = mQuery(el).attr(\x27name\x27);
    var data = {integration: mQuery(el).val(), settings: settings};
    mQuery(\x27.integration-campaigns-status\x27).html(\x27\x27);
    mQuery(\x27.integration-config-container\x27).html(\x27\x27);

    Mautic.ajaxActionRequest(\x27plugin:getIntegrationConfig\x27, data,
        function (response) {
            if (response.success) {
                mQuery(\x27.integration-config-container\x27).html(response.html);
                Mautic.onPageLoad(\x27.integration-config-container\x27, response);
            }

            Mautic.integrationConfigOnLoad(\x27.integration-config-container\x27);
            Mautic.removeLabelLoadingIndicator();
        },
        false,
        false,
        \"GET\"
    );


};

Mautic.getIntegrationCampaignStatus = function (el, settings) {
    Mautic.activateLabelLoadingIndicator(mQuery(el).attr(\x27id\x27));
    if (typeof settings == \x27undefined\x27) {
        settings = {};
    }

    // Extract the name and ID prefixes
    var prefix = mQuery(el).attr(\x27name\x27).split(\"[\")[0];

    settings.name = mQuery(\x27#\x27+prefix+\x27_properties_integration\x27).attr(\x27name\x27);
    var data = {integration:mQuery(\x27#\x27+prefix+\x27_properties_integration\x27).val(),campaign: mQuery(el).val(), settings: settings};

    mQuery(\x27.integration-campaigns-status\x27).html(\x27\x27);
    mQuery(\x27.integration-campaigns-status\x27).removeClass(\x27hide\x27);
    Mautic.ajaxActionRequest(\x27plugin:getIntegrationCampaignStatus\x27, data,
        function (response) {

            if (response.success) {
                mQuery(\x27.integration-campaigns-status\x27).append(response.html);
                Mautic.onPageLoad(\x27.integration-campaigns-status\x27, response);
            }

            Mautic.integrationConfigOnLoad(\x27.integration-campaigns-status\x27);
            Mautic.removeLabelLoadingIndicator();
        },
        false,
        false,
        \"GET\"
    );
};

Mautic.initPluginEvents = function () {
    const \$integrationModal = mQuery(\x27#IntegrationEditModal\x27);

    \$integrationModal.off(\x27mautic:onPageLoad:before\x27);
    \$integrationModal.on(\x27mautic:onPageLoad:before\x27, function(e, container, response) {
        if (container === \x27#IntegrationEditModal\x27 && response && response.pluginVersion) {
            const \$modalLabel = mQuery(\x27#IntegrationEditModal-label\x27);
            if (\$modalLabel.find(\x27.plugin-version-badge\x27).length === 0) {
                const \$badge = mQuery(\x27<span>\x27)
                    .addClass(\x27plugin-version-badge label label-default ml-xs\x27)
                    .text(\x27v\x27 + String(response.pluginVersion));

                \$modalLabel.append(\x27 \x27).append(\$badge);
            }
        }
    });
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PluginBundle/Assets/js/plugin.js";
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
        return new Source("", "@bundles/PluginBundle/Assets/js/plugin.js", "/var/www/html/mautic/app/bundles/PluginBundle/Assets/js/plugin.js");
    }
}
