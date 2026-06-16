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

/* @bundles/PointBundle/Assets/js/point.js */
class __TwigTemplate_b5dead6a7122503b953698480ece8d45 extends Template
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
        yield "//PointBundle
Mautic.pointOnLoad = function (container) {
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27point\x27);
    }
};

Mautic.pointTriggerOnLoad = function (container) {
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27point.trigger\x27);
    }

    if (mQuery(\x27#triggerEvents\x27)) {
        //make the fields sortable
        mQuery(\x27#triggerEvents\x27).sortable({
            items: \x27.trigger-event-row\x27,
            handle: \x27.reorder-handle\x27,
            stop: function(i) {
                mQuery.ajax({
                    type: \"POST\",
                    url: mauticAjaxUrl + \"?action=point:reorderTriggerEvents\",
                    data: mQuery(\x27#triggerEvents\x27).sortable(\"serialize\") + \"&triggerId=\" + mQuery(\x27#pointtrigger_sessionId\x27).val()
                });
            }
        });

        mQuery(\x27#triggerEvents .trigger-event-row\x27).on(\x27mouseover.triggerevents\x27, function() {
            mQuery(this).find(\x27.form-buttons\x27).removeClass(\x27hide\x27);
        }).on(\x27mouseout.triggerevents\x27, function() {
            mQuery(this).find(\x27.form-buttons\x27).addClass(\x27hide\x27);
        }).on(\x27dblclick.triggerevents\x27, function(event) {
            event.preventDefault();
            mQuery(this).find(\x27.btn-edit\x27).first().click();
        });
    }
};

Mautic.pointTriggerEventOnLoad = function (container, response) {
    //new action created so append it to the form
    if (response.eventHtml) {
        var newHtml = response.eventHtml;
        var eventId = \x27#triggerEvent_\x27 + response.eventId;
        if (mQuery(eventId).length) {
            //replace content
            mQuery(eventId).replaceWith(newHtml);
            var newField = false;
        } else {
            //append content
            mQuery(newHtml).appendTo(\x27#triggerEvents\x27);
            var newField = true;
        }

        //initialize tooltips
        mQuery(eventId + \" *[data-toggle=\x27tooltip\x27]\").tooltip({html: true});

        //activate new stuff
        mQuery(eventId + \" a[data-toggle=\x27ajax\x27]\").click(function (event) {
            event.preventDefault();
            return Mautic.ajaxifyLink(this, event);
        });

        //initialize ajax\x27d modals
        mQuery(eventId + \" a[data-toggle=\x27ajaxmodal\x27]\").on(\x27click.ajaxmodal\x27, function (event) {
            event.preventDefault();

            Mautic.ajaxifyModal(this, event);
        });

        mQuery(\x27#triggerEvents .trigger-event-row\x27).off(\".triggerevents\");
        mQuery(\x27#triggerEvents .trigger-event-row\x27).on(\x27mouseover.triggerevents\x27, function() {
            mQuery(this).find(\x27.form-buttons\x27).removeClass(\x27hide\x27);
        }).on(\x27mouseout.triggerevents\x27, function() {
            mQuery(this).find(\x27.form-buttons\x27).addClass(\x27hide\x27);
        }).on(\x27dblclick.triggerevents\x27, function(event) {
            event.preventDefault();
            mQuery(this).find(\x27.btn-edit\x27).first().click();
        });

        //show events panel
        if (!mQuery(\x27#events-panel\x27).hasClass(\x27in\x27)) {
            mQuery(\x27a[href=\"#events-panel\"]\x27).trigger(\x27click\x27);
        }

        if (mQuery(\x27#triggerEventPlaceholder\x27).length) {
            mQuery(\x27#triggerEventPlaceholder\x27).remove();
        }
    }
};

Mautic.getPointActionPropertiesForm = function(actionType) {
    Mautic.activateLabelLoadingIndicator(\x27point_type\x27);

    var query = \"action=point:getActionForm&actionType=\" + actionType;
    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: query,
        dataType: \"json\",
        success: function (response) {
            if (typeof response.html != \x27undefined\x27) {
                mQuery(\x27#pointActionProperties\x27).html(response.html);
                Mautic.onPageLoad(\x27#pointActionProperties\x27, response);
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function() {
            Mautic.removeLabelLoadingIndicator();
        }
    });
};
Mautic.EnablesOption = function (urlActionProperty) {
    if (urlActionProperty === \x27point_properties_returns_within\x27 && mQuery(\x27#point_properties_returns_within\x27).val() > 0) {
        mQuery(\x27#point_properties_returns_after\x27).val(0);
    } else {
        if (urlActionProperty === \x27point_properties_returns_after\x27 && mQuery(\x27#point_properties_returns_after\x27).val() > 0) {
            mQuery(\x27#point_properties_returns_within\x27).val(0);
        }
    }
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PointBundle/Assets/js/point.js";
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
        return new Source("", "@bundles/PointBundle/Assets/js/point.js", "/var/www/html/mautic/app/bundles/PointBundle/Assets/js/point.js");
    }
}
