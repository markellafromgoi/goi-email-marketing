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

/* @bundles/IntegrationsBundle/Assets/js/integrations.js */
class __TwigTemplate_a01c3a0cfbaa73ca038ef651f1f80c75 extends Template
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
        yield "Mautic.integrationsConfigOnLoad = function () {
    mQuery(\x27.integration-keyword-filter\x27).each(function() {
        mQuery(this).off(\"keyup.integration-filter\").on(\"keyup.integration-filter\", function (event) {
            var integration = mQuery(this).attr(\x27data-integration\x27);
            var object = mQuery(this).attr(\x27data-object\x27);
            Mautic.getPaginatedIntegrationFields(
                {
                    \x27integration\x27: integration,
                    \x27object\x27: object,
                    \x27keyword\x27: mQuery(this).val()
                },
                1,
                this
            );
        });
    });

    Mautic.activateIntegrationFieldUpdateActions();
};

Mautic.getPaginatedIntegrationFields = function(settings, page, element) {
    var requestName = settings.integration + \x27-\x27 + settings.object;
    var action = mauticBaseUrl + \x27s/integration/\x27 + settings.integration + \x27/config/\x27 + settings.object + \x27/\x27 + page;
    if (settings.keyword) {
        action = action + \x27?keyword=\x27 + settings.keyword;
    }

    if (typeof Mautic.activeActions == \x27undefined\x27) {
        Mautic.activeActions = {};
    } else if (typeof Mautic.activeActions[requestName] != \x27undefined\x27) {
        Mautic.activeActions[requestName].abort();
    }

    var object    = settings.object;
    var fieldsTab = \x27#field-mappings-\x27+object+\x27-container\x27;

    if (element && mQuery(element).is(\x27input\x27)) {
        Mautic.activateLabelLoadingIndicator(mQuery(element).attr(\x27id\x27));
    }
    var fieldsContainer = \x27#field-mappings-\x27+object;

    var modalId = \x27#\x27+mQuery(fieldsContainer).closest(\x27.modal\x27).attr(\x27id\x27);
    Mautic.startModalLoadingBar(modalId);

    Mautic.activeActions[requestName] = mQuery.ajax({
        showLoadingBar: false,
        url: action,
        type: \"POST\",
        dataType: \"json\",
        success: function (response) {
            if (response.success) {
                mQuery(fieldsContainer).html(response.html);
                Mautic.onPageLoad(fieldsContainer);
                Mautic.activateIntegrationFieldUpdateActions();
                if (mQuery(fieldsTab).length) {
                    mQuery(fieldsTab).removeClass(\x27hide\x27);
                }
            } else if (mQuery(fieldsTab).length) {
                mQuery(fieldsTab).addClass(\x27hide\x27);
            }

            if (element) {
                Mautic.removeLabelLoadingIndicator();
            }

            Mautic.stopModalLoadingBar(modalId);
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function () {
            delete Mautic.activeActions[requestName]
        }
    });
};

Mautic.updateIntegrationField = function(integration, object, field, fieldOption, fieldValue) {
    var action = mauticBaseUrl + \x27s/integration/\x27 + integration + \x27/config/\x27 + object + \x27/field/\x27 + field;
    var modal = mQuery(\x27form[name=integration_config]\x27).closest(\x27.modal\x27);
    var requestName = integration + object + field + fieldOption;

    // Disable submit buttons until the action is done so nothing is lost
    mQuery(modal).find(\x27.modal-form-buttons .btn\x27).prop(\x27disabled\x27, true);

    if (typeof Mautic.activeActions == \x27undefined\x27) {
        Mautic.activeActions = {};
    } else if (typeof Mautic.activeActions[requestName] != \x27undefined\x27) {
        Mautic.activeActions[requestName].abort();
    }

    Mautic.startModalLoadingBar(mQuery(modal).attr(\x27id\x27));

    // Must use bracket notation to use variable for key
    var obj = {};
    obj[fieldOption] = fieldValue;

    Mautic.activeActions[requestName] = mQuery.ajax({
        showLoadingBar: false,
        url: action,
        type: \"POST\",
        dataType: \"json\",
        data: obj,
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function () {
            modal.find(\x27.modal-form-buttons .btn\x27).prop(\x27disabled\x27, false);
            delete Mautic.activeActions[requestName];
        }
    });
};

Mautic.activateIntegrationFieldUpdateActions = function () {
    mQuery(\x27.integration-mapped-field\x27).each(function() {
        mQuery(this).off(\"change.integration-mapped-field\").on(\"change.integration-mapped-field\", function (event) {
            var integration = mQuery(this).attr(\x27data-integration\x27);
            var object = mQuery(this).attr(\x27data-object\x27);
            var field = mQuery(this).attr(\x27data-field\x27);
            Mautic.updateIntegrationField(integration, object, field, \x27mappedField\x27, mQuery(this).val());
        });
    });

    mQuery(\x27.integration-sync-direction\x27).each(function() {
        mQuery(this).off(\"change.integration-sync-direction\").on(\"change.integration-sync-direction\", function (event) {
            var integration = mQuery(this).attr(\x27data-integration\x27);
            var object = mQuery(this).attr(\x27data-object\x27);
            var field = mQuery(this).attr(\x27data-field\x27);
            Mautic.updateIntegrationField(integration, object, field, \x27syncDirection\x27, mQuery(this).val());
        });
    });
};

Mautic.authorizeIntegration = function () {
    mQuery(\x27#integration_details_in_auth\x27).val(1);
    Mautic.postForm(mQuery(\x27form[name=\"integration_config\"]\x27), \x27loadIntegrationAuthWindow\x27);
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/IntegrationsBundle/Assets/js/integrations.js";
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
        return new Source("", "@bundles/IntegrationsBundle/Assets/js/integrations.js", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Assets/js/integrations.js");
    }
}
