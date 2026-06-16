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

/* @bundles/CoreBundle/Assets/js/10.entity.js */
class __TwigTemplate_18682a973b2150599ce41bdd1f2e9172 extends Template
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
        yield "//live search vars
MauticVars.liveCache            = new Array();
MauticVars.lastSearchStr        = \"\";
MauticVars.globalLivecache      = new Array();
MauticVars.lastGlobalSearchStr  = \"\";

/**
 * Check if the the entity ID is temporary (for new entities)
 *
 * @param string idInputSelector
 */
Mautic.isNewEntity = function(idInputSelector) {
    id = mQuery(idInputSelector);
    if (id.length) {
        return id.val().match(\"^new_\");
    }
    return null;
};

/**
 * Get entity ID of pages that have an input with id of entityId
 *
 * @returns {*}
 */
Mautic.getEntityId = function() {
    return (mQuery(\x27input#entityId\x27).length) ? mQuery(\x27input#entityId\x27).val() : 0;
};

/**
 * Reorder table data
 * @param name
 * @param orderby
 * @param tmpl
 * @param target
 */
Mautic.reorderTableData = function (name, orderby, tmpl, target, baseUrl) {
    if (typeof baseUrl == \x27undefined\x27) {
        baseUrl = window.location.pathname;

        // Reset to first page by modifying the path
        baseUrl = baseUrl.replace(/\\/\\d+\$/, \x27/1\x27);
    }

    // Start building the query parameters
    var params = [];

    if (tmpl) {
        params.push(\x27tmpl=\x27 + tmpl);
    }

    if (name) {
        params.push(\x27name=\x27 + name);
    }

    if (orderby) {
        params.push(\x27orderby=\x27 + encodeURIComponent(orderby));
    }

    var route = baseUrl + (params.length ? \x27?\x27 + params.join(\x27&\x27) : \x27\x27);

    Mautic.loadContent(route, \x27\x27, \x27POST\x27, target);
};

/**
 *
 * @param name
 * @param filterby
 * @param filterValue
 * @param tmpl
 * @param target
 */
Mautic.filterTableData = function (name, filterby, filterValue, tmpl, target, baseUrl) {
    if (typeof baseUrl == \x27undefined\x27) {
        baseUrl = window.location.pathname;
    }

    if (baseUrl.indexOf(\x27tmpl\x27) == -1) {
        baseUrl = baseUrl + \"?tmpl=\" + tmpl
    }

    var value = \x27\x27;
    if (mQuery.isArray(filterValue)) {
        for (var i = 0; i < filterValue.length; i++) {
            value += \x27&value[]=\x27 + encodeURIComponent(filterValue[i]);
        }
    } else {
        value = \"&value=\" + encodeURIComponent(filterValue)
    }

    var route = baseUrl + \"&name=\" + name + \"&filterby=\" + encodeURIComponent(filterby) + value
    Mautic.loadContent(route, \x27\x27, \x27POST\x27, target);
};

/**
 *
 * @param name
 * @param limit
 * @param tmpl
 * @param target
 */
Mautic.limitTableData = function (name, limit, tmpl, target, baseUrl) {
    if (typeof baseUrl == \x27undefined\x27) {
        baseUrl = window.location.pathname;
    }

    if (baseUrl.indexOf(\x27tmpl\x27) == -1) {
        baseUrl = baseUrl + \"?tmpl=\" + tmpl
    }

    var route = baseUrl + \"&name=\" + name + \"&limit=\" + limit;
    Mautic.loadContent(route, \x27\x27, \x27POST\x27, target);
};


/**
 * Filters list based on search contents
 */
Mautic.filterList = function (e, elId, route, target, liveCacheVar, action, overlayEnabled, overlayTarget) {
    if (typeof liveCacheVar == \x27undefined\x27) {
        liveCacheVar = \"liveCache\";
    }

    var el = mQuery(\x27#\x27 + elId);
    //only submit if the element exists, its a livesearch, or on button click

    if (el.length && (e.data.livesearch || mQuery(e.target).prop(\x27tagName\x27) == \x27BUTTON\x27 || mQuery(e.target).parent().prop(\x27tagName\x27) == \x27BUTTON\x27)) {
        var value = el.val().trim();
        //should the content be cleared?
        if (!value) {
            //force action since we have no content
            action = \x27clear\x27;
        } else if (action == \x27clear\x27) {
            el.val(\x27\x27);
            el.typeahead(\x27val\x27, \x27\x27);
            value = \x27\x27;
        }

        //make the request
        //@TODO reevaluate search caching as it seems to cause issues
        if (false && value && value in MauticVars[liveCacheVar]) {
            var response = {\"newContent\": MauticVars[liveCacheVar][value]};
            response.target = target;
            response.overlayEnabled = overlayEnabled;
            response.overlayTarget = overlayTarget;

            Mautic.processPageContent(response);
        } else {
            var searchName = el.attr(\x27name\x27);
            if (searchName == \x27undefined\x27) {
                searchName = \x27search\x27;
            }

            if (typeof Mautic.liveSearchXhr !== \x27undefined\x27) {
                // ensure current search request is aborted
                // with different statusText.
                Mautic[\x27liveSearchXhr\x27].abort(\x27searchCompleted\x27);
            }

            var btn = \"button[data-livesearch-parent=\x27\" + elId + \"\x27]\";
            if (mQuery(btn).length && !mQuery(btn).hasClass(\x27btn-nospin\x27) && !Mautic.filterButtonClicked) {
                Mautic.startIconSpinOnEvent(btn);
            }

            var tmpl = mQuery(\x27#\x27 + elId).data(\x27tmpl\x27);
            if (!tmpl) {
                tmpl = \x27list\x27;
            }

            var tmplParam = (route.indexOf(\x27tmpl\x27) == -1) ? \x27&tmpl=\x27 + tmpl : \x27\x27;

            // In a modal?
            var checkInModalTarget = (overlayTarget) ? overlayTarget : target;
            var modalParent        = mQuery(checkInModalTarget).closest(\x27.modal\x27);
            var inModal            = mQuery(modalParent).length > 0;

            if (inModal) {
                var modalTarget = \x27#\x27 + mQuery(modalParent).attr(\x27id\x27);
                Mautic.startModalLoadingBar(modalTarget);
            }
            var showLoading = (inModal) ? false : true;

            Mautic.liveSearchXhr = mQuery.ajax({
                showLoadingBar: showLoading,
                url: route,
                type: \"GET\",
                data: searchName + \"=\" + encodeURIComponent(value) + tmplParam,
                dataType: \"json\",
                success: function (response) {
                    //cache the response
                    if (response.newContent) {
                        MauticVars[liveCacheVar][value] = response.newContent;
                    }
                    //note the target to be updated
                    response.target = target;
                    response.overlayEnabled = overlayEnabled;
                    response.overlayTarget = overlayTarget;

                    //update the buttons class and action
                    if (mQuery(btn).length) {
                        if (action == \x27clear\x27) {
                            mQuery(btn).attr(\x27data-livesearch-action\x27, \x27search\x27);
                            mQuery(btn).children(\x27i\x27).first().removeClass(\x27ri-eraser-line\x27).addClass(\x27ri-search-line\x27);
                        } else {
                            mQuery(btn).attr(\x27data-livesearch-action\x27, \x27clear\x27);
                            mQuery(btn).children(\x27i\x27).first().removeClass(\x27ri-search-line\x27).addClass(\x27ri-eraser-line\x27);
                        }
                    }

                    if (inModal) {
                        Mautic.processModalContent(response);
                        Mautic.stopModalLoadingBar(modalTarget);
                    } else {
                        Mautic.processPageContent(response);
                        Mautic.stopPageLoadingBar();
                    }
                },
                error: function (request, textStatus, errorThrown) {
                    Mautic.processAjaxError(request, textStatus, errorThrown);

                    //update the buttons class and action
                    if (mQuery(btn).length) {
                        if (action == \x27clear\x27) {
                            mQuery(btn).attr(\x27data-livesearch-action\x27, \x27search\x27);
                            mQuery(btn).children(\x27i\x27).first().removeClass(\x27ri-eraser-line\x27).addClass(\x27ri-search-line\x27);
                        } else {
                            mQuery(btn).attr(\x27data-livesearch-action\x27, \x27clear\x27);
                            mQuery(btn).children(\x27i\x27).first().removeClass(\x27ri-search-line\x27).addClass(\x27ri-eraser-line\x27);
                        }
                    }
                },
                complete: function() {
                    delete Mautic.liveSearchXhr;
                    delete Mautic.filterButtonClicked;
                }
            });
        }
    }
};

/**
 * Apply filter
 * @param list
 */
Mautic.setSearchFilter = function (el, searchId, string) {
    if (typeof searchId == \x27undefined\x27)
        searchId = \x27#list-search\x27;
    else
        searchId = \x27#\x27 + searchId;

    if (string || string === \x27\x27) {
        var current = string;
    } else {
        var filter  = mQuery(el).val();
        var current = mQuery(\x27#list-search\x27).typeahead(\x27val\x27) + \" \" + filter;
    }

    //append the filter
    mQuery(searchId).typeahead(\x27val\x27, current);

    //submit search
    var e = mQuery.Event(\"keypress\", {which: 13});
    e.data = {};
    e.data.livesearch = true;
    Mautic.filterList(
        e,
        \x27list-search\x27,
        mQuery(searchId).attr(\x27data-action\x27),
        mQuery(searchId).attr(\x27data-target\x27),
        \x27liveCache\x27
    );
};

/**
 * Unlock an entity
 *
 * @param model
 * @param id
 */
Mautic.unlockEntity = function (model, id, parameter) {
    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: \"action=unlockEntity&model=\" + model + \"&id=\" + id + \"&parameter=\" + parameter,
        dataType: \"json\"
    });
};

/**
 * Toggles published status of an entity
 *
 * @param el
 * @param model
 * @param id
 */
Mautic.togglePublishStatus = function (event, el, model, id, extra, backdrop) {
    event.preventDefault();

    var wasPublished = mQuery(el).hasClass(\x27ri-toggle-fill\x27);
    var element = mQuery(el);

    element.removeClass(\x27ri-toggle-fill ri-toggle-line\x27).addClass(\x27ri-spin ri-loader-3-line\x27);

    //destroy tooltips so it can be regenerated
    element.tooltip(\x27destroy\x27);
    //clear the lookup cache
    MauticVars.liveCache = new Array();

    if (backdrop) {
        Mautic.activateBackdrop();
    }

    if (extra) {
        extra = \x27&\x27 + extra;
    }
    element.tooltip(\x27destroy\x27);
    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: \"action=togglePublishStatus&model=\" + model + \x27&id=\x27 + id + extra,
        dataType: \"json\",
        success: function (response) {
            if (response.reload) {
                Mautic.redirectWithBackdrop(window.location);
            } else if (response.statusHtml) {
                element.replaceWith(response.statusHtml);
                element.tooltip({html: true, container: \x27body\x27});
            }
        },
        error: function (request, textStatus, errorThrown) {
            var addClass = (wasPublished) ? \x27ri-toggle-fill\x27 : \x27ri-toggle-line\x27;
            element.removeClass(\x27ri-spin ri-loader-3-line\x27).addClass(addClass);

            Mautic.processAjaxError(request, textStatus, errorThrown);
        }
    });
};

/**
 * Executes a batch action
 *
 * @param action
 */
Mautic.executeBatchAction = function (action, el) {
    if (typeof Mautic.activeActions == \x27undefined\x27) {
        Mautic.activeActions = {};
    } else if (typeof Mautic.activeActions[action] != \x27undefined\x27) {
        // Action is currently being executed
        return;
    }

    var items = Mautic.getCheckedListIds(el, true);

    var queryGlue = action.indexOf(\x27?\x27) >= 0 ? \x27&\x27 : \x27?\x27;

    // Append the items to the action to send with the POST
    var action = action + queryGlue + \x27ids=\x27 + items;

    // Hand over processing to the executeAction method
    Mautic.executeAction(action);
};

/**
 * Checks that items are checked before showing confirmation
 *
 * @param container
 * @returns int
 */
Mautic.batchActionPrecheck = function(container) {
    if (typeof container == \x27undefined\x27) {
        container = \x27\x27;
    }

    return mQuery(container + \x27 input[class=list-checkbox]:checked\x27).length;
};

/**
 * Retrieves the IDs of the items checked in a list
 *
 * @param el
 * @param stringify
 * @returns {*}
 */
Mautic.getCheckedListIds = function(el, stringify) {
    var checkboxes = \x27input[class=list-checkbox]:checked\x27;

    // Check for a target
    if (typeof el != \x27undefined\x27 && el) {
        var target = mQuery(el).data(\x27target\x27);
        if (target) {
            checkboxes = target + \x27 \x27 + checkboxes;
        }
    }

    // Retrieve all of the selected items
    var items = mQuery(checkboxes).map(function () {
        return mQuery(this).val();
    }).get();

    if (stringify) {
        items = JSON.stringify(items);
    }

    return items;
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/10.entity.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/10.entity.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/10.entity.js");
    }
}
