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

/* @bundles/DashboardBundle/Assets/js/dashboard.js */
class __TwigTemplate_ad75eb235f08cdaa059b4f698cc7d2c3 extends Template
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
        yield "// DashboardBundle
// Use absolute path to keep dashboard working when app is in subdir
Mautic.widgetUrl = mauticBasePath + \x27/s/dashboard/widget/\x27;

/**
 * @type jQuery DOM element to be replaced with spinner
 */
Mautic.dashboardSubmitButton = false; // Button text, to be get and shown instead of spinner

/**
 * Init dashboard events
 * @param container
 */
Mautic.dashboardOnLoad = function (container) {
    Mautic.loadWidgets();
};

/**
 * Load all widgets on initial page render
 */
Mautic.loadWidgets = function () {
    Mautic.dashboardFilterPreventSubmit();

    jQuery(\x27.widget\x27).each(function() {
        let widgetId = jQuery(this).attr(\x27data-widget-id\x27);
        let container = jQuery(\x27.widget[data-widget-id=\"\x27+widgetId+\x27\"]\x27);
        jQuery.ajax({
            url: Mautic.widgetUrl+widgetId+\x27?ignoreAjax=true\x27,
        }).done(function(response) {
            Mautic.widgetOnLoad(container, response);
        });
    });

    jQuery(document).ajaxComplete(function(){
        Mautic.initDashboardFilter();
    });
};

/**
 * Init dashboard filter events after widget load
 */
Mautic.initDashboardFilter = function () {
    let form = jQuery(\x27form[name=\"daterange\"]\x27);
    form.find(\x27button\x27)
        .replaceWith(Mautic.dashboardSubmitButton);
    form
        .unbind(\x27submit\x27)
        .on(\x27submit\x27, function(e){
            e.preventDefault();
            Mautic.dashboardFilterPreventSubmit();
            jQuery(\x27.widget\x27).each(function() {
                let widgetId = jQuery(this).attr(\x27data-widget-id\x27);
                let element = jQuery(\x27.widget[data-widget-id=\"\x27 + widgetId + \x27\"]\x27);
                jQuery.ajax({
                    type: \x27POST\x27,
                    url: Mautic.widgetUrl + widgetId + \x27?ignoreAjax=true\x27,
                    data: form.serializeArray(),
                    success: function (response) {
                        Mautic.widgetOnLoad(element, response);
                    }
                });
            });
        });
};

/**
 * Prevent filter from submit, show spinner instead of send button
 */
Mautic.dashboardFilterPreventSubmit = function() {
    let form = jQuery(\x27form[name=\"daterange\"]\x27);
    let button = form.find(\x27button:first\x27);
    Mautic.dashboardSubmitButton = button.clone();
    button.width(button.width()+\x27px\x27); // Keep button width
    button.html(\x27<i class=\"ri-loader-3-line ri-spin\"></i>\x27);
    jQuery(\x27.widget\x27).find(\x27.card-body\x27).html(\x27<div class=\"spinner\"><i class=\"ri-loader-3-line ri-spin\"></i></div>\x27);
    form
        .unbind(\x27submit\x27)
        .on(\x27submit\x27, function(e){
            e.preventDefault();
        });
};

Mautic.dashboardOnUnload = function(id) {
    // Trash initialized dashboard vars on app content change.
    mQuery(\x27.jvectormap-tip\x27).remove();
};

/**
 * Render widget from XHR to DOM
 *
 * @param container
 * @param response
 */
Mautic.widgetOnLoad = function(container, response) {
    if (!response.widgetId) return;
    // target in DOM
    var widget = mQuery(\x27.widget[data-widget-id=\"\x27 + response.widgetId + \x27\"]\x27);
    // source from response
    var widgetHtml = mQuery(response.widgetHtml);

    // initialize edit button modal again
    widgetHtml.find(\"*[data-toggle=\x27ajaxmodal\x27]\").on(\x27click.ajaxmodal\x27, function (event) {
        event.preventDefault();
        Mautic.ajaxifyModal(this, event);
    });

    // Create the new widget wrapper and add it to the 0 position if doesn\x27t exist (probably a new one)
    if (!widget.length) {
        widget = mQuery(\x27<div/>\x27)
            .addClass(\x27widget\x27)
            .attr(\x27data-widget-id\x27, response.widgetId);
        mQuery(\x27#dashboard-widgets\x27).prepend(widget);
    }

    widget.html(widgetHtml)
        .css(\x27width\x27, response.widgetWidth + \x27%\x27)
        .css(\x27height\x27, response.widgetHeight + \x27%\x27);
    Mautic.renderCharts(widgetHtml);

    const map = widgetHtml.find(\x27.vector-map\x27).first();
    if (map.length && !map.hasClass(\x27map-rendered\x27)) {
        Mautic.initMap(widgetHtml, \x27regions\x27);
    }

    Mautic.initWidgetRemoveEvents();
    Mautic.initWidgetSorting();
    Mautic.initDashboardFilter();
};

Mautic.initWidgetRemoveEvents = function () {
    jQuery(\x27.remove-widget\x27)
        .unbind(\x27click\x27)
        .on(\x27click\x27, function(e) {
            e.preventDefault();
            element = jQuery(this);
            let url = element.attr(\x27href\x27);
            element.closest(\x27.widget\x27).remove();
            jQuery.ajax({
                url: url,
            });
        });
};

Mautic.initWidgetSorting = function () {
    var widgetsWrapper = mQuery(\x27#dashboard-widgets\x27);
    var bodyOverflow = {};

    widgetsWrapper.sortable({
        handle: \x27.card-header h4\x27,
        placeholder: \x27sortable-placeholder\x27,
        items: \x27.widget\x27,
        opacity: 0.9,
        scroll: true,
        scrollSpeed: 10,
        tolerance: \"pointer\",
        cursor: \x27move\x27,
        appendTo: \x27#dashboard-widgets\x27,

        helper: function(e, ui) {
            // Ensure the draggable retains it\x27s original size and that the margin doesn\x27t cause things to bounce around
            ui.children().each(function() {
                mQuery(this).width(mQuery(this).width());
                mQuery(this).height(mQuery(this).height());
            });

            // Fix body overflow that messes sortable up
            bodyOverflow.overflowX = mQuery(\x27body\x27).css(\x27overflow-x\x27);
            bodyOverflow.overflowY = mQuery(\x27body\x27).css(\x27overflow-y\x27);
            mQuery(\x27body\x27).css({
                overflowX: \x27visible\x27,
                overflowY: \x27visible\x27
            });

            mQuery(\"#dashboard-widgets .widget\").each(function(i) {
                var item = mQuery(this);
                var item_clone = item.clone();

                var canvas = item.find(\x27canvas\x27).first();
                if (canvas.length) {
                    // Copy the canvas
                    var destCanvas = item_clone.find(\x27canvas\x27).first();
                    var destCtx = destCanvas[0].getContext(\x272d\x27);
                    destCtx.drawImage(canvas[0], 0, 0);
                }

                item.data(\"clone\", item_clone);
                var position = item.position();
                item_clone
                    .css({
                        left: position.left,
                        top: position.top,
                        width: item.width(),
                        visibility: \"visible\",
                        position: \"absolute\",
                        zIndex: 1
                    });

                item.css(\x27visibility\x27, \x27hidden\x27);
                mQuery(\"#cloned-widgets\").append(item_clone);
            });

            return ui;
        },
        start: function(e, ui) {
            ui.helper.css(\x27visibility\x27, \x27visible\x27);
            ui.helper.data(\"clone\").hide();
        },
        sort: function(e, ui) {
            var tile = ui.item.find(\x27.tile\x27).first();
            // Prevent margin from pushing the elements out of the way
            ui.placeholder.css({
                marginTop: \"5px\",
                marginBottom: \"5px\",
                marginLeft: 0,
                marginRight: 0
            });
        },
        stop: function() {
            // Restore original overflow
            mQuery(\x27body\x27).css(bodyOverflow);

            mQuery(\"#dashboard-widgets .widget.exclude-me\").each(function() {
                var item = mQuery(this);
                var clone = item.data(\"clone\");
                var position = item.position();

                clone.css(\"left\", position.left);
                clone.css(\"top\", position.top);
                clone.show();
                item.removeClass(\"exclude-me\");
            });

            mQuery(\"#dashboard-widgets .widget\").css(\"visibility\", \"visible\");
            mQuery(\"#cloned-widgets .widget\").remove();

            Mautic.saveWidgetSorting();
        },
        change: function(e, ui) {
            mQuery(\"#dashboard-widgets .widget:not(.exclude-me)\").each(function() {
                var item = mQuery(this);
                var clone = item.data(\"clone\");
                clone.stop(true, false);
                var position = item.position();
                clone.animate({
                    left: position.left,
                    top: position.top
                }, 200);
            });
        }
    }).disableSelection();
}

Mautic.saveWidgetSorting = function () {
    var widgetsWrapper = mQuery(\x27#dashboard-widgets\x27);
    var widgets = widgetsWrapper.children();
    var ordering = [];
    widgets.each(function(index, value) {
        ordering.push(mQuery(this).attr(\x27data-widget-id\x27));
    });

    Mautic.ajaxActionRequest(\x27dashboard:updateWidgetOrdering\x27, {\x27ordering\x27: ordering}, function(response) {
        // @todo handle errors
    });
}

Mautic.updateWidgetForm = function (element) {
    Mautic.activateLabelLoadingIndicator(\x27widget_type\x27);
    var formWrapper = mQuery(element).closest(\x27form\x27);
    var WidgetFormValues = formWrapper.serializeArray();
    Mautic.ajaxActionRequest(\x27dashboard:updateWidgetForm\x27, WidgetFormValues, function(response) {
        if (response.formHtml) {
            var formHtml = mQuery(response.formHtml);
            formHtml.find(\x27#widget_buttons\x27).addClass(\x27hide hidden\x27);
            formWrapper.html(formHtml.children());
            Mautic.onPageLoad(\x27#widget_params\x27);
        }
        Mautic.removeLabelLoadingIndicator();
    });
};

Mautic.exportDashboardLayout = function(text, baseUrl) {
    var name = prompt(text, \"\");

    if (name !== null) {
        if (name) {
            baseUrl = baseUrl + \"?name=\" + encodeURIComponent(name);
        }

        window.location = baseUrl;
    }
};

Mautic.saveDashboardLayout = function(text) {
    var name = prompt(text, \"\");

    if (name) {
        mQuery.ajax({
            type: \x27POST\x27,
            url: mauticBaseUrl+\x27s/dashboard/save\x27,
            data: {name: name}
        });
    }
};

Mautic.setDateRange = function(option) {
    var today = new Date();
    var fromDate, toDate;

    switch(option) {
      case \x27today\x27:
        fromDate = today;
        toDate = today;
        break;
      case \x27yesterday\x27:
        fromDate = new Date(today.getTime() - (24 * 60 * 60 * 1000));
        toDate = fromDate;
        break;
      default:
        if (typeof option === \x27number\x27) {
          fromDate = new Date(today.getTime() - (option * 24 * 60 * 60 * 1000));
          toDate = today;
        } else {
          console.error(\x27Invalid option\x27);
          return;
        }
    }

    document.getElementById(\x27daterange_date_from\x27).value = Mautic.formatDate(fromDate);
    document.getElementById(\x27daterange_date_to\x27).value = Mautic.formatDate(toDate);
    document.getElementById(\x27daterange_apply\x27).click();
};

Mautic.formatDate = function(date) {
    var monthNames = [\"Jan\", \"Feb\", \"Mar\", \"Apr\", \"May\", \"Jun\",
      \"Jul\", \"Aug\", \"Sep\", \"Oct\", \"Nov\", \"Dec\"
    ];

    return monthNames[date.getMonth()] + \" \" + date.getDate() + \", \" + date.getFullYear();
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/DashboardBundle/Assets/js/dashboard.js";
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
        return new Source("", "@bundles/DashboardBundle/Assets/js/dashboard.js", "/var/www/html/mautic/app/bundles/DashboardBundle/Assets/js/dashboard.js");
    }
}
