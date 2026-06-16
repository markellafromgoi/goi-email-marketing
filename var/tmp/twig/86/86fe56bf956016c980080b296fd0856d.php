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

/* @bundles/CoreBundle/Assets/js/1a.content.js */
class __TwigTemplate_2335c9f3da7c72ad54938e403ce977a2 extends Template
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
        yield "const ckEditors = new Map();
MauticVars.maxButtons = [\x27undo\x27, \x27redo\x27, \x27|\x27, \x27bold\x27, \x27italic\x27, \x27underline\x27, \x27heading\x27, \x27fontfamily\x27, \x27fontsize\x27, \x27fontColor\x27, \x27fontBackgroundColor\x27, \x27alignment\x27, \x27numberedList\x27, \x27bulletedList\x27, \x27blockQuote\x27, \x27TokenPlugin\x27, \x27removeFormat\x27, \x27link\x27, \x27ckfinder\x27, \x27mediaEmbed\x27, \x27insertTable\x27, \x27sourceEditing\x27];

/**
 * Takes a given route, retrieves the HTML, and then updates the content
 *
 * @param route
 * @param link
 * @param method
 * @param target
 * @param showPageLoading
 * @param callback
 * @param data
 */
Mautic.loadContent = function (route, link, method, target, showPageLoading, callback, data) {
    if (typeof Mautic.loadContentXhr == \x27undefined\x27) {
        Mautic.loadContentXhr = {};
    } else if (typeof Mautic.loadContentXhr[target] != \x27undefined\x27) {
        Mautic.loadContentXhr[target].abort();
    }

    showPageLoading = (typeof showPageLoading == \x27undefined\x27 || showPageLoading) ? true : false;

    Mautic.loadContentXhr[target] = mQuery.ajax({
        showLoadingBar: showPageLoading,
        url: route,
        type: method,
        dataType: \"json\",
        data: data,
        success: function (response) {
            if (response) {
                response.stopPageLoading = showPageLoading;

                if (response.callback) {
                    window[\"Mautic\"][response.callback].apply(\x27window\x27, [response]);
                    return;
                }
                if (response.redirect) {
                    Mautic.redirectWithBackdrop(response.redirect);
                } else if (target || response.target) {
                    if (target) response.target = target;
                    Mautic.processPageContent(response);
                } else {
                    //clear the live cache
                    MauticVars.liveCache = new Array();
                    MauticVars.lastSearchStr = \x27\x27;

                    //set route and activeLink if the response didn\x27t override
                    if (typeof response.route === \x27undefined\x27) {
                        response.route = route;
                    }

                    if (typeof response.activeLink === \x27undefined\x27 && link) {
                        response.activeLink = link;
                    }

                    Mautic.processPageContent(response);
                }

                //restore button class if applicable
                Mautic.stopIconSpinPostEvent();
            }
            MauticVars.routeInProgress = \x27\x27;
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown, true);

            //clear routeInProgress
            MauticVars.routeInProgress = \x27\x27;

            //restore button class if applicable
            Mautic.stopIconSpinPostEvent();

            //stop loading bar
            Mautic.stopPageLoadingBar();
        },
        complete: function () {
            if (typeof callback !== \x27undefined\x27) {
                if (typeof callback == \x27function\x27) {
                    callback();
                } else {
                    window[\"Mautic\"][callback].apply(\x27window\x27, []);
                }
            }
            Mautic.generatePageTitle( route );
            delete Mautic.loadContentXhr[target];
        }
    });

    //prevent firing of href link
    //mQuery(link).attr(\"href\", \"javascript: void(0)\");
    return false;
};

/**
 *  Load results with  ajax in batch mode
 *
 * @param elementName
 * @param route
 * @param callback
 */
Mautic.loadAjaxColumn = function(elementName, route, callback){
    var className = \x27.\x27+elementName;
    if (mQuery(className).length) {
        var ids = [];
        mQuery(className).each(function () {
            if(!mQuery(this).text()) {
                var id = mQuery(this).attr(\x27data-value\x27);
                ids.push(id);
            }
        });

        var batchIds;

        // If not gonna load any data, then just callback
        if(ids.length == 0) {
            Mautic.getCallback(callback);
        }

        // Get all stats numbers in batches of 10
        while (ids.length > 0) {
            batchIds = ids.splice(0, 10);
            Mautic.ajaxActionRequest(
                route,
                {ids: batchIds, entityId: Mautic.getEntityId()},
                function (response) {
                    if (response.success && response.stats) {
                        for (var i = 0; i < response.stats.length; i++) {
                            var stat = response.stats[i];
                            if (mQuery(\x27#\x27 + elementName + \x27-\x27 + stat.id).length) {
                                mQuery(\x27#\x27 + elementName + \x27-\x27 + stat.id).html(stat.data);
                            }
                        }
                        if(batchIds.length < 10) {
                            Mautic.getCallback(callback);
                        }
                    }
                },
                false,
                true,
                \"GET\"
            );
        }
    }
}

/**
 *  Sort table by column
 *
 * @param tableId
 * @param sortElement
 */
Mautic.sortTableByColumn = function(tableId, sortElement, removeZero){
    var tbody = mQuery(tableId).find(\x27tbody\x27);
    tbody.find(\x27tr\x27).each(function () {
        if(parseInt(mQuery(this).find(sortElement).text()) == 0) {
            mQuery(this).remove();
        }
    })
    tbody.find(\x27tr\x27).sort(function(a, b) {
        var tda = parseFloat(mQuery(a).find(sortElement).text()); // target order attribute
        var tdb = parseFloat(mQuery(b).find(sortElement).text()); // target order attribute
        // if a < b return 1
        return tda < tdb ? 1
            // else if a > b return -1
            : tda > tdb ? -1
            // else they are equal - return 0
            : 0;
    }).appendTo(tbody);
}

/**
 * @param callback
 */
Mautic.getCallback = function (callback) {
    if (callback && typeof callback !== \x27undefined\x27) {
        if (typeof callback == \x27function\x27) {
            callback();
        } else {
            window[\"Mautic\"][callback].apply(\x27window\x27, []);
        }
    }
}


/**
 * Generates the title of the current page
 *
 * @param route
 */
Mautic.generatePageTitle = function(route){

    if (-1 !== route.indexOf(\x27timeline\x27)) {
        return
    } else if (-1 !== route.indexOf(\x27/view\x27)) {
        //loading view of module title
        var currentModule = route.split(\x27/\x27)[3];

        //check if we find spans
        var titleWithHTML = mQuery(\x27.page-header h1\x27).find(\x27span.span-block\x27);
        var currentModuleItem = \x27\x27;

        if( 1 < titleWithHTML.length ){
            currentModuleItem = titleWithHTML.eq(0).text() + \x27 - \x27 + titleWithHTML.eq(1).text();
        } else {
            currentModuleItem = mQuery(\x27.page-header h1\x27).text();
        }

        // Safely set the text content to prevent XSS
        currentModuleItem = mQuery(\x27<div>\x27).text(currentModuleItem).html();

        mQuery(\x27title\x27).html( currentModule[0].toUpperCase() + currentModule.slice(1) + \x27 | \x27 + currentModuleItem + \x27 | Mautic\x27 );
    } else {
        //loading basic title
        mQuery(\x27title\x27).html( mQuery(\x27.page-header h1\x27).text() + \x27 | Mautic\x27 );
    }
};

/**
 * Updates new content
 * @param response
 */
Mautic.processPageContent = function (response) {
    if (response) {
        Mautic.deactivateBackgroup();

        if (response.errors && \x27dev\x27 == mauticEnv) {
            alert(response.errors[0].message);
            console.log(response.errors);
        }

        if (!response.target) {
            response.target = \x27#app-content\x27;
        }

        //inactive tooltips, etc
        Mautic.onPageUnload(response.target, response);

        //set content
        if (response.newContent) {
            if (response.replaceContent && response.replaceContent == \x27true\x27) {
                mQuery(response.target).replaceWith(response.newContent);
            } else {
                mQuery(response.target).html(response.newContent);
            }
        }

        if (response.notifications) {
            Mautic.setNotifications(response.notifications);
        }

        if (response.route) {
            //update URL in address bar
            history.pushState(null, \"Mautic\", response.route);

            //update Title
            Mautic.generatePageTitle( response.route );
        }

        if (response.target == \x27#app-content\x27) {
            //update type of content displayed
            if (response.mauticContent) {
                mauticContent = response.mauticContent;
            }

            if (response.activeLink) {
                var link = response.activeLink;
                if (link !== undefined && link.charAt(0) != \x27#\x27) {
                    link = \"#\" + link;
                }

                var parent = mQuery(link).parent();

                //remove current classes from menu items
                mQuery(\".nav-sidebar\").find(\".active\").removeClass(\"active\");

                //add current to parent <li>
                parent.addClass(\"active\");

                //get parent
                var openParent = parent.closest(\x27li.open\x27);

                //remove ancestor classes
                mQuery(\".nav-sidebar\").find(\".open\").each(function () {
                    if (!openParent.hasClass(\x27open\x27) || (openParent.hasClass(\x27open\x27) && openParent[0] !== mQuery(this)[0])) {
                        mQuery(this).removeClass(\x27open\x27);
                    }
                });

                //add current_ancestor classes
                //mQuery(parent).parentsUntil(\".nav-sidebar\", \"li\").addClass(\"current_ancestor\");
            }

            mQuery(\x27body\x27).animate({
                scrollTop: 0
            }, 0);

        } else {
            var overflow = mQuery(response.target).css(\x27overflow\x27);
            var overflowY = mQuery(response.target).css(\x27overflowY\x27);
            if (overflow == \x27auto\x27 || overflow == \x27scroll\x27 || overflowY == \x27auto\x27 || overflowY == \x27scroll\x27) {
                mQuery(response.target).animate({
                    scrollTop: 0
                }, 0);
            }
        }

        if (response.overlayEnabled) {
            mQuery(response.overlayTarget + \x27 .content-overlay\x27).remove();
        }

        //activate content specific stuff
        Mautic.onPageLoad(response.target, response);
    }
};

/**
 * Initiate various functions on page load, manual or ajax
 */
Mautic.onPageLoad = function (container, response, inModal) {
    mQuery(container).trigger(\x27mautic:onPageLoad:before\x27, [container, response, inModal]);

    Mautic.initDateRangePicker(container + \x27 #daterange_date_from\x27, container + \x27 #daterange_date_to\x27);

    //initiate links
    Mautic.makeLinksAlive(mQuery(container + \" a[data-toggle=\x27ajax\x27]\"));

    //initialize forms
    mQuery(container + \" form[data-toggle=\x27ajax\x27]\").each(function (index) {
        Mautic.ajaxifyForm(mQuery(this).attr(\x27name\x27));
    });

    //initialize ajax\x27d modals
    Mautic.makeModalsAlive(mQuery(container + \" *[data-toggle=\x27ajaxmodal\x27]\"))

    //initialize embedded modal forms
    Mautic.activateModalEmbeddedForms(container);

    //initalize live search boxes
    mQuery(container + \" *[data-toggle=\x27livesearch\x27]\").each(function (index) {
        Mautic.activateLiveSearch(mQuery(this), \"lastSearchStr\", \"liveCache\");
    });

    //initialize tooltips
    var pageTooltips = mQuery(container + \" *[data-toggle=\x27tooltip\x27]\");
    pageTooltips.tooltip({html: true, container: \x27body\x27});

    // Enable tooltips on checkbox & radio input\x27s to
    // show when hovering their parent LABEL element
    pageTooltips.each(function(i) {
        var thisTooltip   = mQuery(pageTooltips.get(i));
        var elementParent = thisTooltip.parent();

        if (elementParent.get(0).tagName === \x27LABEL\x27) {
            elementParent.append(\x27<i class=\"ri-question-line\"></i>\x27);

            elementParent.hover(function () {
                thisTooltip.tooltip(\x27show\x27)
            }, function () {
                thisTooltip.tooltip(\x27hide\x27);
            });
        }
    });


    //initialize sortable lists
    mQuery(container + \" *[data-toggle=\x27sortablelist\x27]\").each(function (index) {
        Mautic.activateSortable(this);
    });

    //downloads
    mQuery(container + \" a[data-toggle=\x27download\x27]\").off(\x27click.download\x27);
    mQuery(container + \" a[data-toggle=\x27download\x27]\").on(\x27click.download\x27, function (event) {
        event.preventDefault();

        Mautic.initiateFileDownload(mQuery(this).attr(\x27href\x27));
    });

    Mautic.makeConfirmationsAlive(mQuery(container + \" a[data-toggle=\x27confirmation\x27]\"));

    //initialize date/time
    mQuery(container + \" *[data-toggle=\x27datetime\x27]\").each(function() {
        Mautic.activateDateTimeInputs(this, \x27datetime\x27);
    });

    mQuery(container + \" *[data-toggle=\x27date\x27]\").each(function() {
        Mautic.activateDateTimeInputs(this, \x27date\x27);
    });

    mQuery(container + \" *[data-toggle=\x27time\x27]\").each(function() {
        Mautic.activateDateTimeInputs(this, \x27time\x27);
    });

    // Initialize callback options
    mQuery(container + \" *[data-onload-callback]\").each(function() {
        var callback = function(el) {
            if (typeof window[\"Mautic\"][mQuery(el).attr(\x27data-onload-callback\x27)] == \x27function\x27) {
                window[\"Mautic\"][mQuery(el).attr(\x27data-onload-callback\x27)].apply(\x27window\x27, [el]);
            }
        }

        mQuery(document).ready(callback(this));
    });

    mQuery(container + \" *[data-copy]\").off(\x27click.copy\x27).on(\x27click.copy\x27, function (event) {
        event.preventDefault();
        Mautic.copyToClipboard(mQuery(this).data(\x27copy\x27));
    });

    mQuery(container + \" input[data-toggle=\x27color\x27]\").each(function() {
        Mautic.activateColorPicker(this);
    });

    mQuery(container + \" select\").not(\x27.multiselect, .not-chosen\x27).each(function() {
        Mautic.activateChosenSelect(this);
    });

    mQuery(container + \" select.multiselect\").each(function() {
        Mautic.activateMultiSelect(this);
    });

    Mautic.activateLookupTypeahead(mQuery(container));

    // Fix dropdowns in responsive tables - https://github.com/twbs/bootstrap/issues/11037#issuecomment-163746965
    mQuery(container + \" .table-responsive\").on(\x27shown.bs.dropdown\x27, function (e) {
        var table = mQuery(this),
            menu = mQuery(e.target).find(\".dropdown-menu\"),
            tableOffsetHeight = table.offset().top + table.height(),
            menuOffsetHeight = menu.offset().top + menu.outerHeight(true);

        if (menuOffsetHeight > tableOffsetHeight)
            table.css(\"padding-bottom\", menuOffsetHeight - tableOffsetHeight + 16)
    });
    mQuery(container + \" .table-responsive\").on(\"hide.bs.dropdown\", function () {
        mQuery(this).css(\"padding-bottom\", 0);
    })

    //initialize tab/hash activation
    mQuery(container + \" .nav-tabs[data-toggle=\x27tab-hash\x27]\").each(function() {
        // Show tab based on hash
        var hash  = document.location.hash;
        var prefix = \x27tab-\x27;

        if (hash) {
            var hashPieces = hash.split(\x27?\x27);
            hash           = hashPieces[0].replace(\"#\", \"#\" + prefix);
            var activeTab  = mQuery(this).find(\x27a[href=\x27 + hash + \x27]\x27).first();

            if (mQuery(activeTab).length) {
                mQuery(\x27.nav-tabs li\x27).removeClass(\x27active\x27);
                mQuery(\x27.tab-pane\x27).removeClass(\x27in active\x27);
                mQuery(activeTab).parent().addClass(\x27active\x27);
                mQuery(hash).addClass(\x27in active\x27);
            }
        }

        mQuery(this).find(\x27a\x27).on(\x27shown.bs.tab\x27, function (e) {
            window.location.hash = e.target.hash.replace(\"#\" + prefix, \"#\");
        });
    });

    // Initialize tab overflow
    mQuery(container + \" .nav-overflow-tabs ul\").each(function() {
        Mautic.activateOverflowTabs(this);
    });

    mQuery(container + \" .nav.sortable\").each(function() {
        Mautic.activateSortableTabs(this);
    });

    // Initialize tab delete buttons
    Mautic.activateTabDeleteButtons(container);

    //spin icons on button click
    mQuery(container + \x27 .btn:not(.btn-nospin)\x27).on(\x27click.spinningicons\x27, function (event) {
        Mautic.startIconSpinOnEvent(event);
    });

    mQuery(container + \x27 input[class=list-checkbox]\x27).on(\x27change\x27, function () {
        var disabled = Mautic.batchActionPrecheck(container) ? false : true;
        var color    = (disabled) ? \x27btn-ghost\x27 : \x27btn-info\x27;
        var button   = container + \x27 th.col-actions .btn.dropdown-toggle\x27;
        mQuery(button).prop(\x27disabled\x27, disabled);
        mQuery(button).removeClass(\x27btn-ghost btn-info\x27).addClass(color);
    });

    //Copy form buttons to the toolbar
    mQuery(container + \" .bottom-form-buttons\").each(function() {
        if (inModal || mQuery(this).closest(\x27.modal\x27).length) {
            var modal = (inModal) ? container : mQuery(this).closest(\x27.modal\x27);
            if (mQuery(modal).find(\x27.modal-form-buttons\x27).length) {
                //hide the bottom buttons
                mQuery(modal).find(\x27.bottom-form-buttons\x27).addClass(\x27hide\x27);
                var buttons = mQuery(modal).find(\x27.bottom-form-buttons\x27).html();

                //make sure working with a clean slate
                mQuery(modal).find(\x27.modal-form-buttons\x27).html(\x27\x27);

                mQuery(buttons).filter(\"button\").each(function (i, v) {
                    //get the ID
                    var id = mQuery(this).attr(\x27id\x27);
                    var button = mQuery(\"<button type=\x27button\x27 />\")
                        .addClass(mQuery(this).attr(\x27class\x27))
                        .addClass(\x27btn-copy\x27)
                        .html(mQuery(this).html())
                        .appendTo(mQuery(modal).find(\x27.modal-form-buttons\x27))
                        .on(\x27click.ajaxform\x27, function (event) {
                            if (mQuery(this).hasClass(\x27disabled\x27)) {

                                return false;
                            }

                            // Disable the form buttons until this action is complete
                            if (!mQuery(this).hasClass(\x27btn-dnd\x27)) {
                                mQuery(this).parent().find(\x27button\x27).prop(\x27disabled\x27, true);
                            }

                            event.preventDefault();
                            if (!mQuery(this).hasClass(\x27btn-nospin\x27)) {
                                Mautic.startIconSpinOnEvent(event);
                            }
                            mQuery(\x27#\x27 + id).click();
                        });
                });
            }
        } else {
            //hide the toolbar actions if applicable
            mQuery(\x27.toolbar-action-buttons\x27).addClass(\x27hide\x27);

            if (mQuery(\x27.toolbar-form-buttons\x27).hasClass(\x27hide\x27)) {
                //hide the bottom buttons
                mQuery(container + \x27 .bottom-form-buttons\x27).addClass(\x27hide\x27);
                var buttons = mQuery(container + \" .bottom-form-buttons\").html();

                //make sure working with a clean slate
                mQuery(container + \x27 .toolbar-form-buttons .toolbar-standard\x27).html(\x27\x27);
                mQuery(container + \x27 .toolbar-form-buttons .toolbar-dropdown .drop-menu\x27).html(\x27\x27);

                var lastIndex = mQuery(buttons).filter(\"button\").length - 1;
                mQuery(buttons).filter(\"button\").each(function (i, v) {
                    //get the ID
                    var id = mQuery(this).attr(\x27id\x27);

                    var buttonClick = function (event) {
                        event.preventDefault();

                        // Disable the form buttons until this action is complete
                        if (!mQuery(this).hasClass(\x27btn-dnd\x27)) {
                            mQuery(this).parent().find(\x27button\x27).prop(\x27disabled\x27, true);
                        }

                        Mautic.startIconSpinOnEvent(event);
                        mQuery(\x27#\x27 + id).click();
                    };

                    mQuery(\"<button type=\x27button\x27 />\")
                        .addClass(mQuery(this).attr(\x27class\x27))
                        .addClass(\x27btn-copy\x27)
                        .attr(\x27id\x27, mQuery(this).attr(\x27id\x27) + \x27_toolbar\x27)
                        .html(mQuery(this).html())
                        .on(\x27click.ajaxform\x27, buttonClick)
                        .appendTo(\x27.toolbar-form-buttons .toolbar-standard\x27);

                    if (i === lastIndex) {
                        mQuery(\".toolbar-form-buttons .toolbar-dropdown .btn-main\")
                            .off(\x27.ajaxform\x27)
                            .attr(\x27id\x27, mQuery(this).attr(\x27id\x27) + \x27_toolbar_mobile\x27)
                            .html(mQuery(this).html())
                            .on(\x27click.ajaxform\x27, buttonClick);
                    } else {
                        mQuery(\"<a />\")
                            .attr(\x27id\x27, mQuery(this).attr(\x27id\x27) + \x27_toolbar_mobile\x27)
                            .html(mQuery(this).html())
                            .on(\x27click.ajaxform\x27, buttonClick)
                            .appendTo(mQuery(\x27<li />\x27).prependTo(\x27.toolbar-form-buttons .toolbar-dropdown .dropdown-menu\x27))
                    }

                });
                mQuery(\x27.toolbar-form-buttons\x27).removeClass(\x27hide\x27);
            }
        }
    });
    Mautic.getBuilderContainer = function() {
        return container;
    }

    // This turns all textarea elements with class \"editor\" into CKEditor ones, except for Dynamic Content elements, which can be initialized with Mautic.setDynamicContentEditors().
    if (mQuery(container + \x27 textarea.editor:not(\".editor-dynamic-content\")\x27).length) {
        mQuery(container + \x27 textarea.editor:not(\".editor-dynamic-content\")\x27).each(function () {
            const textarea = mQuery(this);
            let minButtons = [\x27undo\x27, \x27redo\x27, \x27|\x27, \x27bold\x27, \x27italic\x27, \x27underline\x27];

            if (textarea.hasClass(\x27editor-dynamic-content\x27) || textarea.hasClass(\x27editor-basic\x27)) {
                minButtons = [\x27undo\x27, \x27redo\x27, \x27|\x27, \x27bold\x27, \x27italic\x27, \x27underline\x27, \x27heading\x27, \x27fontfamily\x27, \x27fontsize\x27, \x27fontColor\x27, \x27fontBackgroundColor\x27, \x27alignment\x27, \x27numberedList\x27, \x27bulletedList\x27, \x27blockQuote\x27, \x27removeFormat\x27, \x27link\x27, \x27ckfinder\x27, \x27mediaEmbed\x27, \x27insertTable\x27, \x27sourceEditing\x27];
            }

            let ckEditorToolbar = minButtons;
            if (textarea.hasClass(\x27editor-advanced\x27) || textarea.hasClass(\x27editor-basic-fullpage\x27)) {
                ckEditorToolbar = MauticVars.maxButtons;
            }

            Mautic.ConvertFieldToCkeditor(textarea, ckEditorToolbar);
        });
    }

    //prevent auto closing dropdowns for dropdown forms
    if (mQuery(container + \x27 .dropdown-menu-form\x27).length) {
        mQuery(container + \x27 .dropdown-menu-form\x27).on(\x27click\x27, function (e) {
            e.stopPropagation();
        });
    }

    if (response && response.updateSelect && typeof response.id !== \x27undefined\x27) {
        // An new item is to be injected
        Mautic.updateEntitySelect(response);
    }

    //run specific on loads
    var contentSpecific = false;
    if (response && response.mauticContent) {
        contentSpecific = response.mauticContent;
    } else if (container == \x27body\x27) {
        contentSpecific = mauticContent;
    }

    if (response && response.sidebar) {
        var sidebarContent = mQuery(\x27.app-sidebar.sidebar-left\x27);
        var newSidebar     = mQuery(response.sidebar);
        var nav            = sidebarContent.find(\x27li\x27);

        if (nav.length) {
            var openNavIndex;

            nav.each(function(i, el) {
                var \$el = mQuery(el);

                if (\$el.hasClass(\x27open\x27)) {
                    openNavIndex = i;
                }
            });

            var openNav = mQuery(newSidebar.find(\x27li\x27)[openNavIndex]);

            openNav.addClass(\x27open\x27);
            openNav.find(\x27ul\x27).removeClass(\x27collapse\x27);
        }

        sidebarContent.html(newSidebar);
    }

    if (container == \x27#app-content\x27 || container == \x27body\x27) {
        //register global keyboard shortcuts
        Mautic.bindGlobalKeyboardShortcuts();

        mQuery(\".sidebar-left a[data-toggle=\x27ajax\x27]\").on(\x27click.ajax\x27, function (event) {
            mQuery(\"html\").removeClass(\x27sidebar-open-ltr\x27);
        });
    }

    if (contentSpecific && typeof Mautic[contentSpecific + \"OnLoad\"] == \x27function\x27) {
        if (inModal || typeof Mautic.loadedContent[contentSpecific] == \x27undefined\x27) {
            Mautic.loadedContent[contentSpecific] = true;
            Mautic[contentSpecific + \"OnLoad\"](container, response);
        }
    }

    if (!inModal && container == \x27body\x27) {
        //prevent notification dropdown from closing if clicking an action
        mQuery(\x27#notificationsDropdown\x27).on(\x27click\x27, function (e) {
            if (mQuery(e.target).hasClass(\x27do-not-close\x27)) {
                e.stopPropagation();
            }
        });

        const \$modal = mQuery(\x27#gsearchModal\x27),
        \$input = mQuery(\x27#globalSearchInput\x27),
        \$results = mQuery(\x27.gsearch--results\x27),
        \$panel = mQuery(\x27#globalSearchPanel\x27);

        \$input.on(\x27change keyup paste\x27, function () {
            const hasValue = mQuery(this).val();
            \$results.toggleClass(\x27hide\x27, !hasValue);
            if (!hasValue) \$panel.empty();
        });

        Mautic.activateLiveSearch(\"#globalSearchInput\", \"lastGlobalSearchStr\", \"globalLivecache\");

        \$modal
            .on(\x27shown.bs.modal\x27, () => setTimeout(() => \$input.focus(), 100))
            .on(\x27hidden.bs.modal\x27, () => {
                \$input.val(\x27\x27);
                \$results.addClass(\x27hide\x27);
                \$panel.empty();
            });

        \$results.on(\x27click\x27, \x27a\x27, () => \$modal.modal(\x27hide\x27));
    }

    Mautic.renderCharts(container);
    Mautic.stopIconSpinPostEvent();

    //stop loading bar
    if ((response && typeof response.stopPageLoading != \x27undefined\x27 && response.stopPageLoading) || container == \x27#app-content\x27 || container == \x27.page-list\x27) {
        Mautic.stopPageLoadingBar();
    }

    const maps= mQuery(container).find(\x27[data-load=\"map\"]\x27);
    if(maps.length) {
        maps.each((index,map) => map.addEventListener(\x27click\x27, () => {
            const scopeId = event.target.getAttribute(\x27href\x27);
            const scope = mQuery(scopeId);

            if (scope.length) {
                // Check if map is not already rendered
                if (scope.children(\x27.map-rendered\x27).length) {
                    return;
                }

                // Loaded via AJAX not to block loading a whole page
                const mapUrl = scope.attr(\x27data-map-url\x27);

                scope.load(mapUrl, \x27\x27, () => {
                    const map = Mautic.initMap(scope, \x27regions\x27);
                });
            }
        }, false));
    }

    mQuery(container).trigger(\x27mautic:onPageLoad:after\x27, [container, response, inModal]);
};

Mautic.setDynamicContentEditors = function(container) {
    // The editor for dynamic content should only be initialized when the modal is opened due to conflicts and not being able to edit content otherwise
    if (mQuery(container + \x27 textarea.editor-dynamic-content\x27).length) {
        console.log(\x27[Builder] Using CKEditor for the Dynamic Content editor\x27);
        mQuery(container + \x27 textarea.editor-dynamic-content\x27).each(function () {
            const textarea = mQuery(this);
            const maxButtons = [\x27undo\x27, \x27redo\x27, \x27|\x27, \x27bold\x27, \x27italic\x27, \x27underline\x27, \x27heading\x27, \x27fontfamily\x27, \x27fontsize\x27, \x27fontColor\x27, \x27fontBackgroundColor\x27, \x27alignment\x27, \x27numberedList\x27, \x27bulletedList\x27, \x27blockQuote\x27, \x27removeFormat\x27, \x27link\x27, \x27ckfinder\x27, \x27mediaEmbed\x27, \x27insertTable\x27, \x27TokenPlugin\x27, \x27sourceEditing\x27];
            let minButtons = [\x27undo\x27, \x27redo\x27, \x27|\x27, \x27bold\x27, \x27italic\x27, \x27underline\x27];

            if (textarea.hasClass(\x27editor-dynamic-content\x27) || textarea.hasClass(\x27editor-basic\x27)) {
                minButtons = [\x27undo\x27, \x27redo\x27, \x27|\x27, \x27bold\x27, \x27italic\x27, \x27underline\x27, \x27heading\x27, \x27fontfamily\x27, \x27fontsize\x27, \x27fontColor\x27, \x27fontBackgroundColor\x27, \x27alignment\x27, \x27numberedList\x27, \x27bulletedList\x27, \x27blockQuote\x27, \x27removeFormat\x27, \x27link\x27, \x27ckfinder\x27, \x27mediaEmbed\x27, \x27insertTable\x27, \x27sourceEditing\x27];
            }

            let ckEditorToolbar = minButtons;
            if (textarea.hasClass(\x27editor-advanced\x27) || textarea.hasClass(\x27editor-basic-fullpage\x27)) {
                ckEditorToolbar = maxButtons;
            }

            Mautic.ConvertFieldToCkeditor(textarea, ckEditorToolbar);
        });
    }
}

/**
 * @param jQueryObject
 */
Mautic.activateLookupTypeahead = function(containerEl) {
    containerEl.find(\"*[data-toggle=\x27field-lookup\x27]\").each(function () {
        var lookup = mQuery(this),
            callback = lookup.attr(\x27data-callback\x27) ? lookup.attr(\x27data-callback\x27) : \x27activateFieldTypeahead\x27;

        Mautic[callback](
            lookup.attr(\x27id\x27),
            lookup.attr(\x27data-target\x27),
            lookup.attr(\x27data-options\x27),
            lookup.attr(\x27data-action\x27)
        );
    });
};

/**
 * @param jQueryObject
 */
Mautic.makeConfirmationsAlive = function(jQueryObject) {
    jQueryObject.off(\x27click.confirmation\x27);
    jQueryObject.on(\x27click.confirmation\x27, function (event) {
        event.preventDefault();
        MauticVars.ignoreIconSpin = true;
        return Mautic.showConfirmation(this);
    });
};

/**
 *
 * @param jQueryObject
 */
Mautic.makeModalsAlive = function(jQueryObject) {
    jQueryObject.off(\x27click.ajaxmodal\x27);
    jQueryObject.on(\x27click.ajaxmodal\x27, function (event) {
        event.preventDefault();

        Mautic.ajaxifyModal(this, event);
    });
};

/**
 *
 * @param jQueryObject
 */
Mautic.makeLinksAlive = function(jQueryObject) {
    jQueryObject.off(\x27click.ajax\x27);
    jQueryObject.on(\x27click.ajax\x27, function (event) {
        event.preventDefault();

        return Mautic.ajaxifyLink(this, event);
    });
};

/**
 * Functions to be ran on ajax page unload
 */
Mautic.onPageUnload = function (container, response) {
    //unload tooltips so they don\x27t double show
    if (typeof container != \x27undefined\x27) {
        mQuery(container + \" *[data-toggle=\x27tooltip\x27]\").tooltip(\x27destroy\x27);

        //unload lingering modals from body so that there will not be multiple modals generated from new ajaxed content
        if (typeof MauticVars.modalsReset == \x27undefined\x27) {
            MauticVars.modalsReset = {};
        }

        if (ckEditors.size > 0) {
            ckEditors.forEach(function(value, key, map){
                if (container === \x27#app-content\x27 || container === \x27body\x27 || mQuery(container).find(key).length > 0 || mQuery(key).closest(container).length > 0) {
                    map.get(key).destroy();
                    map.delete(key);
                }
            });
        }

        mQuery(container + \" input[data-toggle=\x27color\x27]\").each(function() {
            mQuery(this).minicolors(\x27destroy\x27);
        });
    }

    //run specific unloads
    var contentSpecific = false;
    if (container == \x27#app-content\x27) {
        //full page gets precedence
        Mousetrap.reset();

        contentSpecific = mauticContent;

        // trash created chart objects to save some memory
        if (typeof Mautic.chartObjects !== \x27undefined\x27) {
            mQuery.each(Mautic.chartObjects, function (i, chart) {
                chart.destroy();
            });
            Mautic.chartObjects = [];
        }

        // trash created map objects to save some memory
        if (typeof Mautic.mapObjects !== \x27undefined\x27) {
            mQuery.each(Mautic.mapObjects, (i, map) => {
                map.destroyMap();
            });
            Mautic.mapObjects = [];
        }

        // trash tokens to save some memory
        if (typeof Mautic.builderTokens !== \x27undefined\x27) {
            Mautic.builderTokens = {};
        }
    } else if (response && response.mauticContent) {
        contentSpecific = response.mauticContent;
    }

    if (contentSpecific) {
        if (typeof Mautic[contentSpecific + \"OnUnload\"] == \x27function\x27) {
            Mautic[contentSpecific + \"OnUnload\"](container, response);
        }

        if (typeof Mautic.loadedContent[contentSpecific] !== \x27undefined\x27) {
            delete Mautic.loadedContent[contentSpecific];
        }
    }
};

/**
 * Retrieves content of href via ajax
 * @param el
 * @param event
 * @returns {boolean}
 */
Mautic.ajaxifyLink = function (el, event, extraData = {}) {
    if (mQuery(el).hasClass(\x27disabled\x27)) {
        return false;
    }

    var route = mQuery(el).attr(\x27href\x27);
    if (route.indexOf(\x27javascript\x27) >= 0 || MauticVars.routeInProgress === route) {
        return false;
    }

    if (route.indexOf(\x27batchExport\x27) >= 0) {
        Mautic.initiateFileDownload(route);
        return true;
    }

    if (event.ctrlKey || event.metaKey) {
        //open the link in a new window
        route = route.split(\"?\")[0];
        window.open(route, \x27_blank\x27);
        return;
    }

    //prevent leaving if currently in a form
    if (mQuery(\".form-exit-unlock-id\").length) {
        if (mQuery(el).attr(\x27data-ignore-formexit\x27) != \x27true\x27) {
            var unlockParameter = (mQuery(\x27.form-exit-unlock-parameter\x27).length) ? mQuery(\x27.form-exit-unlock-parameter\x27).val() : \x27\x27;
            Mautic.unlockEntity(mQuery(\x27.form-exit-unlock-model\x27).val(), mQuery(\x27.form-exit-unlock-id\x27).val(), unlockParameter);
        }
    }

    var link = mQuery(el).attr(\x27data-menu-link\x27);
    if (link !== undefined && link.charAt(0) != \x27#\x27) {
        link = \"#\" + CSS.escape(link);
    }

    var method = mQuery(el).attr(\x27data-method\x27);
    if (!method) {
        method = \x27GET\x27
    }

    MauticVars.routeInProgress = route;

    var target = mQuery(el).attr(\x27data-target\x27);
    if (!target) {
        target = null;
    }

    //give an ajaxified link the option of not displaying the global loading bar
    var showLoadingBar = (mQuery(el).attr(\x27data-hide-loadingbar\x27)) ? false : true;

    Mautic.loadContent(route, link, method, target, showLoadingBar, undefined, extraData);
};

/**
 * Convert to chosen select
 *
 * @param el
 */
Mautic.activateChosenSelect = function(el, ignoreGlobal, jQueryVariant) {
    var mQuery = (typeof jQueryVariant != \x27undefined\x27) ? jQueryVariant : window.mQuery;
    const \$select = mQuery(el);
    if (\$select.parents(\x27.no-chosen\x27).length && !ignoreGlobal) {
        // Globally ignored chosens because they are handled manually due to hidden elements, etc
        return;
    }

    var noResultsText = \$select.data(\x27no-results-text\x27);
    if (!noResultsText) {
        noResultsText = mauticLang[\x27chosenNoResults\x27];
    }

    var isLookup = \$select.attr(\x27data-chosen-lookup\x27);

    if (isLookup) {
        if (\$select.attr(\x27data-new-route\x27)) {
            // Register method to initiate new
            \$select.on(\x27change\x27, function () {
                var url = \$select.attr(\x27data-new-route\x27);
                // If the element is already in a modal then use a popup
                if (\$select.val() == \x27new\x27 && (\$select.attr(\x27data-popup\x27) == \"true\" || \$select.closest(\x27.modal\x27).length > 0)) {
                    var queryGlue = url.indexOf(\x27?\x27) >= 0 ? \x27&\x27 : \x27?\x27;
                    // De-select the new select option
                    \$select.find(\x27option[value=\"new\"]\x27).prop(\x27selected\x27, false);
                    \$select.trigger(\x27chosen:updated\x27);

                    Mautic.loadNewWindow({
                        \"windowUrl\": url + queryGlue + \"contentOnly=1&updateSelect=\" + \$select.attr(\x27id\x27)
                    });
                } else {
                    Mautic.loadAjaxModalBySelectValue(this, \x27new\x27, url, \$select.attr(\x27data-header\x27));
                }
            });
        }

        var multiPlaceholder = mauticLang[\x27mautic.core.lookup.search_options\x27],
            singlePlaceholder = mauticLang[\x27mautic.core.lookup.search_options\x27];
    } else {
        var multiPlaceholder = mauticLang[\x27chosenChooseMore\x27],
            singlePlaceholder = mauticLang[\x27chosenChooseOne\x27];
    }

    if (typeof \$select.data(\x27chosen-placeholder\x27) !== \x27undefined\x27) {
        multiPlaceholder = singlePlaceholder = \$select.data(\x27chosen-placeholder\x27);
    }

    const hideResultsOnSelect = !\$select.attr(\x27data-chosen-keep-results-on-select\x27);

    \$select.chosen({
        placeholder_text_multiple: multiPlaceholder,
        placeholder_text_single: singlePlaceholder,
        no_results_text: noResultsText,
        width: \"100%\",
        allow_single_deselect: true,
        include_group_label_in_selected: true,
        search_contains: true,
        hide_results_on_select: hideResultsOnSelect,
    });

    if (isLookup) {
        const searchTerm = \$select.attr(\x27data-model\x27);
        const minTermLength = \$select.attr(\x27data-chosen-min-term-length\x27);

        if (searchTerm) {
            \$select.ajaxChosen({
                type: \x27GET\x27,
                url: mauticAjaxUrl + \x27?action=\x27 + \$select.attr(\x27data-chosen-lookup\x27),
                dataType: \x27json\x27,
                afterTypeDelay: 2,
                minTermLength: minTermLength ? minTermLength : 2,
                jsonTermKey: searchTerm,
                keepTypingMsg: \"Keep typing...\",
                lookingForMsg: \"Looking for\"
            }, function (data) {
                const results = [];

                mQuery.each(data, function (i, value) {
                    results.push(typeof value === \x27object\x27 ? value : {value: value, text: value});
                });

                return results;
            });
        }
    }
};

/**
 * Check and destroy chosen select
 *
 * @param el
 */
Mautic.destroyChosen = function(el) {
    if(el.get(0)) {
        var eventObject = mQuery._data(el.get(0), \x27events\x27);
    }

    // Check if object has chosen event
    if (eventObject !== undefined && eventObject[\x27chosen:activate\x27] !== undefined) {
        el.chosen(\x27destroy\x27);
        el.off(\x27chosen:activate chosen:close chosen:open chosen:updated\x27); //Clear chosen events because chosen(\x27destroy\x27) doesn\x27t
    }
};

/**
 * Activate a typeahead lookup
 */
Mautic.activateFieldTypeahead = function (field, target, options, action) {
    var fieldId = \x27#\x27 + field;
    var fieldEl = mQuery(\x27#\x27 + field);

    if (fieldEl.length && fieldEl.parent(\x27.twitter-typeahead\x27).length) {
        return; // If the parent exist then the typeahead was already initialized. Abort.
    }

    if (options && typeof options === \x27String\x27) {
        var keys = values = [];

        options = options.split(\x27||\x27);
        if (options.length == 2) {
            keys = options[1].split(\x27|\x27);
            values = options[0].split(\x27|\x27);
        } else {
            values = options[0].split(\x27|\x27);
        }

        var fieldTypeahead = Mautic.activateTypeahead(fieldId, {
            dataOptions: values,
            dataOptionKeys: keys,
            minLength: 0
        });
    } else {
        var typeAheadOptions = {
            prefetch: true,
            remote: true,
            action: action + \"&field=\" + target
        };

        if ((\x27undefined\x27 !== typeof options) && (\x27undefined\x27 !== typeof options.limit)) {
            typeAheadOptions.limit = options.limit;
        }

        if ((\x27undefined\x27 !== typeof options) && (\x27undefined\x27 !== typeof options.noRrecordMessage)) {
            typeAheadOptions.noRrecordMessage = options.noRrecordMessage;
        }

        var fieldTypeahead = Mautic.activateTypeahead(fieldId, typeAheadOptions);
    }

    var callback = function (event, datum) {
        if (fieldEl.length && datum[\"value\"]) {
            fieldEl.val(datum[\"value\"]);

            var lookupCallback = mQuery(fieldId).data(\x27lookup-callback\x27);
            if (lookupCallback && typeof Mautic[lookupCallback] == \x27function\x27) {
                Mautic[lookupCallback](field, datum);
            }
        }
    };

    mQuery(fieldTypeahead).on(\x27typeahead:selected\x27, callback).on(\x27typeahead:autocompleted\x27, callback);
};

/**
 * Convert to multiselect
 *
 * @param el
 */
Mautic.activateMultiSelect = function(el) {
    var moveOption = function(v, prev) {
        var theOption = mQuery(el).find(\x27option[value=\"\x27 + v + \x27\"]\x27).first();
        var lastSelected = mQuery(el).find(\x27option:not(:disabled)\x27).filter(function () {
            return mQuery(this).prop(\x27selected\x27);
        }).last();

        if (typeof prev !== \x27undefined\x27) {
            if (prev) {
                var prevOption = mQuery(el).find(\x27option[value=\"\x27 + prev + \x27\"]\x27).first();
                theOption.insertAfter(prevOption);
                return;
            }
        } else if (lastSelected.length) {
            theOption.insertAfter(lastSelected);
            return;
        }
        theOption.prependTo(el);
    };

    mQuery(el).multiSelect({
        afterInit: function(container) {
            var funcName = mQuery(el).data(\x27afterInit\x27);
            if (funcName) {
                Mautic[funcName](\x27init\x27, container);
            }

            var selectThat = this,
                \$selectableSearch      = this.\$selectableUl.prev(),
                \$selectionSearch       = this.\$selectionUl.prev(),
                selectableSearchString = \x27#\x27 + this.\$container.attr(\x27id\x27) + \x27 .ms-elem-selectable:not(.ms-selected)\x27,
                selectionSearchString  = \x27#\x27 + this.\$container.attr(\x27id\x27) + \x27 .ms-elem-selection.ms-selected\x27;

            this.qs1 = \$selectableSearch.quicksearch(selectableSearchString)
                .on(\x27keydown\x27, function (e) {
                    if (e.which === 40) {
                        selectThat.\$selectableUl.focus();
                        return false;
                    }
                });

            this.qs2 = \$selectionSearch.quicksearch(selectionSearchString)
                .on(\x27keydown\x27, function (e) {
                    if (e.which == 40) {
                        selectThat.\$selectionUl.focus();
                        return false;
                    }
                });

            var selectOrder = mQuery(el).data(\x27order\x27);
            if (selectOrder && selectOrder.length > 1) {
                this.deselect_all();
                mQuery.each(selectOrder, function(k, v) {
                    selectThat.select(v);
                });
            }

            var isSortable = mQuery(el).data(\x27sortable\x27);
            if (isSortable) {
                mQuery(el).parent(\x27.choice-wrapper\x27).find(\x27.ms-selection\x27).first().sortable({
                    items: \x27.ms-elem-selection\x27,
                    helper: \x27clone\x27,
                    axis: \x27y\x27,
                    scroll: false,
                    update: function(event, ui) {
                        var prev      = ui.item.prev();
                        var prevValue = (prev.length) ? prev.data(\x27ms-value\x27) : \x27\x27;
                        moveOption(ui.item.data(\x27ms-value\x27), prevValue);
                    }
                });
            }
        },
        afterSelect: function(value) {
            var funcName = mQuery(el).data(\x27afterSelect\x27);
            if (funcName) {
                Mautic[funcName](\x27select\x27, value);
            }
            this.qs1.cache();
            this.qs2.cache();

            moveOption(value);
        },
        afterDeselect: function(value) {
            var funcName = mQuery(el).data(\x27afterDeselect\x27);
            if (funcName) {
                Mautic[funcName](\x27deselect\x27, value);
            }

            this.qs1.cache();
            this.qs2.cache();
        },
        selectableHeader: \"<input type=\x27text\x27 class=\x27ms-search form-control\x27 autocomplete=\x27off\x27>\",
        selectionHeader:  \"<input type=\x27text\x27 class=\x27ms-search form-control\x27 autocomplete=\x27off\x27>\",
        keepOrder: true
    });
};

/**
 * Activate modal buttons for embedded forms
 *
 * @param container
 */
Mautic.activateModalEmbeddedForms = function(container) {
    mQuery(container + \" *[data-embedded-form=\x27cancel\x27]\").off(\x27click.embeddedform\x27);
    mQuery(container + \" *[data-embedded-form=\x27cancel\x27]\").on(\x27click.embeddedform\x27, function (event) {
        event.preventDefault();

        var modal = mQuery(this).closest(\x27.modal\x27);
        mQuery(modal).modal(\x27hide\x27);

        if (mQuery(this).attr(\x27data-embedded-form-clear\x27) === \x27true\x27) {
            Mautic.resetForm(modal);
        }

        if (typeof mQuery(this).attr(\x27data-embedded-form-callback\x27) != \x27undefined\x27) {
            if (typeof window[\"Mautic\"][mQuery(this).attr(\x27data-embedded-form-callback\x27)] == \x27function\x27) {
                window[\"Mautic\"][mQuery(this).attr(\x27data-embedded-form-callback\x27)].apply(\x27window\x27, [this, modal]);
            }
        }
    });

    // Configure the modal
    mQuery(container + \" *[data-embedded-form=\x27add\x27]\").each(function() {
        var submitButton = this;
        var modal = mQuery(this).closest(\x27.modal\x27);
        if (typeof mQuery(modal).data(\x27bs.modal\x27) !== \x27undefined\x27 && typeof mQuery(modal).data(\x27bs.modal\x27).options !== \x27undefined\x27) {
            mQuery(modal).data(\x27bs.modal\x27).options.keyboard = false;
            mQuery(modal).data(\x27bs.modal\x27).options.backdrop = \x27static\x27;
        } else {
            mQuery(modal).attr(\x27data-keyboard\x27, false);
            mQuery(modal).attr(\x27data-backdrop\x27, \x27static\x27);
        }

        mQuery(modal).on(\x27show.bs.modal\x27, function () {
            // Don\x27t allow submitting with enter key
            mQuery(this).on(\"keydown.embeddedForm\", \":input:not(textarea)\", function(event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                    if (event.metaKey || event.ctrlKey) {
                        // Submit the modal
                        mQuery(submitButton).click();
                    }
                }
            });
        });

        //clean slate upon close
        mQuery(modal).on(\x27hidden.bs.modal\x27, function () {
            mQuery(this).off(\"keydown.embeddedForm\", \":input:not(textarea)\");
        });
    });

    mQuery(container + \" *[data-embedded-form=\x27add\x27]\").off(\x27click.embeddedform\x27);
    mQuery(container + \" *[data-embedded-form=\x27add\x27]\").on(\x27click.embeddedform\x27, function (event) {
        event.preventDefault();

        var modal = mQuery(this).closest(\x27.modal\x27);
        mQuery(modal).modal(\x27hide\x27);

        if (typeof mQuery(this).attr(\x27data-embedded-form-callback\x27) != \x27undefined\x27) {
            if (typeof window[\"Mautic\"][mQuery(this).attr(\x27data-embedded-form-callback\x27)] == \x27function\x27) {
                window[\"Mautic\"][mQuery(this).attr(\x27data-embedded-form-callback\x27)].apply(\x27window\x27, [this, modal]);
            }
        }
    });
};

/**
 * Activate containers datetime inputs
 * @param container
 */
Mautic.activateDateTimeInputs = function(el, type) {
    if (typeof type == \x27undefined\x27) {
        type = \x27datetime\x27;
    }

    var format = mQuery(el).data(\x27format\x27);
    if (type == \x27datetime\x27) {
        mQuery(el).datetimepicker({
            format: (format) ? format : \x27Y-m-d H:i\x27,
            lazyInit: true,
            validateOnBlur: false,
            allowBlank: true,
            scrollMonth: false,
            scrollInput: false
        });
    } else if(type == \x27date\x27) {
        mQuery(el).datetimepicker({
            timepicker: false,
            format: (format) ? format : \x27Y-m-d\x27,
            lazyInit: true,
            validateOnBlur: false,
            allowBlank: true,
            scrollMonth: false,
            scrollInput: false,
            closeOnDateSelect: true
        });
    } else if (type == \x27time\x27) {
        mQuery(el).datetimepicker({
            datepicker: false,
            format: (format) ? format : \x27H:i\x27,
            lazyInit: true,
            validateOnBlur: false,
            allowBlank: true,
            scrollMonth: false,
            scrollInput: false
        });
    }

    mQuery(el).addClass(\x27calendar-activated\x27);
};

/**
 * Activates Typeahead.js command lists for search boxes
 * @param elId
 * @param modelName
 */
Mautic.activateSearchAutocomplete = function (elId, modelName) {
    if (mQuery(\x27#\x27 + elId).length) {
        var livesearch = (mQuery(\x27#\x27 + elId).attr(\"data-toggle=[\x27livesearch\x27]\")) ? true : false;

        var typeaheadObject = Mautic.activateTypeahead(\x27#\x27 + elId, {
            prefetch: true,
            remote: false,
            limit: 0,
            action: \x27commandList&model=\x27 + modelName,
            multiple: true
        });
        mQuery(typeaheadObject).on(\x27typeahead:selected\x27, function (event, datum) {
            if (livesearch) {
                //force live search update,
                MauticVars.lastSearchStr = \x27\x27;
                mQuery(\x27#\x27 + elId).keyup();
            }
        }).on(\x27typeahead:autocompleted\x27, function (event, datum) {
            if (livesearch) {
                //force live search update
                MauticVars.lastSearchStr = \x27\x27;
                mQuery(\x27#\x27 + elId).keyup();
            }
        });
    }
};

/**
 * Activate live search feature
 *
 * @param el
 * @param searchStrVar
 * @param liveCacheVar
 */
Mautic.activateLiveSearch = function (el, searchStrVar, liveCacheVar) {
    if (!mQuery(el).length) {
        return;
    }

    //find associated button
    var btn = \"button[data-livesearch-parent=\x27\" + mQuery(el).attr(\x27id\x27) + \"\x27]\";

    mQuery(el).on(\x27focus\x27, function () {
        Mautic.currentSearchString = mQuery(this).val().trim();
    });
    mQuery(el).on(\x27change keyup paste\x27, {}, function (event) {
        var searchStr = mQuery(el).val().trim();

        var spaceKeyPressed = (event.which == 32 || event.keyCode == 32);
        var enterKeyPressed = (event.which == 13 || event.keyCode == 13);
        var deleteKeyPressed = (event.which == 8 || event.keyCode == 8);

        if (!enterKeyPressed && Mautic.currentSearchString && Mautic.currentSearchString == searchStr) {
            return;
        }

        var target = mQuery(el).attr(\x27data-target\x27);
        var diff = searchStr.length - MauticVars[searchStrVar].length;

        if (diff < 0) {
            diff = parseInt(diff) * -1;
        }

        var overlayEnabled = mQuery(el).attr(\x27data-overlay\x27);
        if (!overlayEnabled || overlayEnabled == \x27false\x27) {
            overlayEnabled = false;
        } else {
            overlayEnabled = true;
        }

        var overlayTarget = mQuery(el).attr(\x27data-overlay-target\x27);
        if (!overlayTarget) overlayTarget = target;

        if (overlayEnabled) {
            mQuery(el).off(\x27blur.livesearchOverlay\x27);
            mQuery(el).on(\x27blur.livesearchOverlay\x27, function() {
                mQuery(overlayTarget + \x27 .content-overlay\x27).remove();
            });
        }

        if (!deleteKeyPressed && overlayEnabled) {
            var overlay = mQuery(\x27<div />\x27, {\"class\": \"content-overlay\"}).html(mQuery(el).attr(\x27data-overlay-text\x27));
            if (mQuery(el).attr(\x27data-overlay-background\x27)) {
                overlay.css(\x27background\x27, mQuery(el).attr(\x27data-overlay-background\x27));
            }
            if (mQuery(el).attr(\x27data-overlay-color\x27)) {
                overlay.css(\x27color\x27, mQuery(el).attr(\x27data-overlay-color\x27));
            }
        }

        //searchStr in MauticVars[liveCacheVar] ||
        if ((!searchStr && MauticVars[searchStrVar].length) || diff >= 3 || spaceKeyPressed || enterKeyPressed) {
            MauticVars[searchStrVar] = searchStr;
            event.data.livesearch = true;

            Mautic.filterList(event,
                mQuery(el).attr(\x27id\x27),
                mQuery(el).attr(\x27data-action\x27),
                target,
                liveCacheVar,
                overlayEnabled,
                overlayTarget
            );
        } else if (overlayEnabled) {
            if (!mQuery(overlayTarget + \x27 .content-overlay\x27).length) {
                mQuery(overlayTarget).prepend(overlay);
            }
        }
    });

    if (mQuery(btn).length) {
        mQuery(btn).on(\x27click\x27, {\x27parent\x27: mQuery(el).attr(\x27id\x27)}, function (event) {
            var searchStr = mQuery(el).val().trim();
            MauticVars[searchStrVar] = searchStr;

            Mautic.filterButtonClicked = true;
            Mautic.filterList(event,
                event.data.parent,
                mQuery(\x27#\x27 + event.data.parent).attr(\x27data-action\x27),
                mQuery(\x27#\x27 + event.data.parent).attr(\x27data-target\x27),
                \x27liveCache\x27,
                mQuery(this).attr(\x27data-livesearch-action\x27)
            );
        });

        if (mQuery(el).val()) {
            mQuery(btn).attr(\x27data-livesearch-action\x27, \x27clear\x27);
            mQuery(btn + \x27 i\x27).removeClass(\x27ri-search-line\x27).addClass(\x27ri-eraser-line\x27);
        } else {
            mQuery(btn).attr(\x27data-livesearch-action\x27, \x27search\x27);
            mQuery(btn + \x27 i\x27).removeClass(\x27ri-eraser-line\x27).addClass(\x27ri-search-line\x27);
        }
    }
};

/**
 * Converts an input to a color picker
 * @param el
 */
Mautic.activateColorPicker = function(el, options) {
    let input = mQuery(el);
    var pickerOptions = input.data(\x27color-options\x27);
    if (!pickerOptions) {
        pickerOptions = {
            theme: \x27bootstrap\x27,
            change: function (hex) {
                input.trigger(\x27change.minicolors\x27, hex);
            }
        };
    }

    if (typeof options == \x27object\x27) {
        pickerOptions = mQuery.extend(pickerOptions, options);
    }

    input.minicolors(pickerOptions);

    // The previous version of the Minicolors library did not use the # in the value. This is for backwards compatibility.
    input.val(input.val().replace(\x27#\x27, \x27\x27));

    input.on(\x27blur\x27, function() {
        input.val(input.val().replace(\x27#\x27, \x27\x27));
    });
};

/**
 * Activates typeahead
 * @param el
 * @param options
 * @returns {*}
 */
Mautic.activateTypeahead = function (el, options) {
    if (typeof options == \x27undefined\x27 || !mQuery(el).length) {
        return;
    }

    if (typeof options.remote == \x27undefined\x27) {
        options.remote = (options.action) ? true : false;
    }

    if (typeof options.prefetch == \x27undefined\x27) {
        options.prefetch = false;
    }

    if (typeof options.limit == \x27undefined\x27) {
        options.limit = 5;
    }

    if (!options.displayKey) {
        options.displayKey = \x27value\x27;
    }

    if (typeof options.multiple == \x27undefined\x27) {
        options.multiple = false;
    }

    if (typeof options.minLength == \x27undefined\x27) {
        options.minLength = 2;
    }

    if (options.prefetch || options.remote) {
        if (typeof options.action == \x27undefined\x27) {
            return;
        }

        var sourceOptions = {
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace(options.displayKey),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            dupDetector: function (remoteMatch, localMatch) {
                return (remoteMatch[options.displayKey] == localMatch[options.displayKey]);
            },
            ttl: 15000,
            limit: options.limit
        };

        var filterClosure = function (list) {
            if (typeof list.ignore_wdt != \x27undefined\x27) {
                delete list.ignore_wdt;
            }

            if (typeof list.success != \x27undefined\x27) {
                delete list.success;
            }

            if (typeof list == \x27object\x27) {
                if (typeof list[0] != \x27undefined\x27) {
                    //meant to be an array and not an object
                    list = mQuery.map(list, function (el) {
                        return el;
                    });
                } else {
                    //empty object so return empty array
                    list = [];
                }
            }

            return list;
        };

        if (options.remote) {
            sourceOptions.remote = {
                url: mauticAjaxUrl + \"?action=\" + options.action + \"&filter=%QUERY\",
                filter: filterClosure,
                wildcard: \x27%QUERY\x27,
            };
        }

        if (options.prefetch) {
            sourceOptions.prefetch = {
                url: mauticAjaxUrl + \"?action=\" + options.action,
                filter: filterClosure
            };
        }

        var theBloodhound = new Bloodhound(sourceOptions);
        theBloodhound.initialize();
    } else {
        var substringMatcher = function (strs, strKeys) {
            return function findMatches(q, cb) {
                var matches, substrRegex;

                // an array that will be populated with substring matches
                matches = [];

                // regex used to determine if a string contains the substring `q`
                substrRegex = new RegExp(q, \x27i\x27);

                // iterate through the pool of strings and for any string that
                // contains the substring `q`, add it to the `matches` array
                mQuery.each(strs, function (i, str) {
                    if (typeof str == \x27object\x27) {
                        str = str[options.displayKey];
                    }

                    if (substrRegex.test(str)) {
                        // the typeahead jQuery plugin expects suggestions to a
                        // JavaScript object, refer to typeahead docs for more info
                        var match = {};

                        match[options.displayKey] = str;

                        if (strKeys.length && typeof strKeys[i] != \x27undefined\x27) {
                            match[\x27id\x27] = strKeys[i];
                        }
                        matches.push(match);
                    }
                });

                cb(matches);
            };
        };

        var lookupOptions = (options.dataOptions) ? options.dataOptions : mQuery(el).data(\x27options\x27);
        var lookupKeys = (options.dataOptionKeys) ? options.dataOptionKeys : [];
        if (!lookupOptions) {
            return;
        }
    }

    var noRrecordMessage = (options.noRrecordMessage) ? options.noRrecordMessage : mQuery(el).data(\x27no-record-message\x27);
    var theName = el.replace(/[^a-z0-9\\s]/gi, \x27\x27).replace(/[-\\s]/g, \x27_\x27);
    var dataset = {
        name: theName,
        displayKey: options.displayKey,
        source: (typeof theBloodhound != \x27undefined\x27) ? theBloodhound.ttAdapter() : substringMatcher(lookupOptions, lookupKeys)
    };

    if (noRrecordMessage) {
        dataset.templates = {
            empty: \"<p>\" + noRrecordMessage + \"<p>\"
        }
    }

    var theTypeahead = mQuery(el).typeahead(
        {
            hint: true,
            highlight: true,
            minLength: options.minLength,
            multiple: options.multiple
        },
        dataset
    ).on(\x27keypress\x27, function (event) {
        if ((event.keyCode || event.which) == 13) {
            mQuery(el).typeahead(\x27close\x27);
        }
    }).on(\x27focus\x27, function() {
        if(mQuery(el).typeahead(\x27val\x27) === \x27\x27 && !options.minLength) {
            mQuery(el).data(\x27ttTypeahead\x27).input.trigger(\x27queryChanged\x27, \x27\x27);
        }
    });

    return theTypeahead;
};

/**
 * Activate sortable
 *
 * @param el
 */
Mautic.activateSortable = function(el) {
    var prefix = mQuery(el).attr(\x27data-prefix\x27);
    if (mQuery(\x27#\x27 + prefix + \x27_additem\x27).length) {
        mQuery(\x27#\x27 + prefix + \x27_additem\x27).click(function () {
            var count = mQuery(\x27#\x27 + prefix + \x27_itemcount\x27).val();
            var prototype = mQuery(\x27#\x27 + prefix + \x27_additem\x27).attr(\x27data-prototype\x27);
            prototype = prototype.replace(/__name__/g, count);
            mQuery(prototype).appendTo(mQuery(\x27#\x27 + prefix + \x27_list div.list-sortable\x27));
            mQuery(\x27#\x27 + prefix + \x27_list_\x27 + count).focus();
            count++;
            mQuery(\x27#\x27 + prefix + \x27_itemcount\x27).val(count);
            return false;
        });
    }

    mQuery(\x27#\x27 + prefix + \x27_list div.list-sortable\x27).sortable({
        items: \x27div.sortable\x27,
        handle: \x27span.postaddon\x27,
        axis: \x27y\x27,
        containment: \x27#\x27 + prefix + \x27_list\x27,
        stop: function (i) {
            var order = 0;
            mQuery(\x27#\x27 + prefix + \x27_list div.list-sortable div.input-group input\x27).each(function () {
                var name = mQuery(this).attr(\x27name\x27);
                if (mQuery(this).hasClass(\x27sortable-label\x27)) {
                    name = name.replace(/(\\[list\\]\\[[0-9]+\\]\\[label\\])\$/g, \x27\x27) + \x27[list][\x27 + order + \x27][label]\x27;
                } else if (mQuery(this).hasClass(\x27sortable-value\x27)) {
                    name = name.replace(/(\\[list\\]\\[[0-9]+\\]\\[value\\])\$/g, \x27\x27) + \x27[list][\x27 + order + \x27][value]\x27;
                    order++;
                } else {
                    name = name.replace(/(\\[list\\]\\[[0-9]+\\])\$/g, \x27\x27) + \x27[list][\x27 + order + \x27]\x27;
                    order++;
                }
                mQuery(this).attr(\x27name\x27, name);
            });
        }
    });
};

/**
 * Download a link via iframe
 *
 * @param link
 */
Mautic.initiateFileDownload = function (link) {
    if (mauticContactExportInBackground === 1 && link.indexOf(\x27filetype=csv\x27) >= 0) {
        Mautic.processCsvContactExport(link);
        return;
    }

    // For direct downloads, use iframe with response checking
    const iframe = mQuery(\"<iframe/>\")
        .attr({
            src: link,
            style: \"visibility:hidden;display:none\"
        })
        .appendTo(mQuery(\x27body\x27));

    iframe.on(\x27load\x27, function() {
        try {
            const iframeContent = iframe.contents().text();
            const response = JSON.parse(iframeContent);

            // If we get here, it\x27s JSON error response
            if (response.message) {
                const flashMessage = Mautic.addErrorFlashMessage(response.message);
                Mautic.setFlashes(flashMessage);
            }
        } catch (e) {
            // If JSON.parse fails, it means we got a file download - this is expected
        }
    });
};

Mautic.processCsvContactExport = function (route) {
    mQuery.ajax({
        showLoadingBar: true,
        url: route,
        type: \"POST\",
        dataType: \"json\",
        success: function (response) {
            Mautic.processPageContent(response);

            if (typeof callback == \x27function\x27) {
                callback(response);
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        }
    });
};

/**
 * Copies text to the clipboard.
 *
 * @param {string} text
 */
Mautic.copyToClipboard = function (text) {
    const textArea = document.createElement(\x27textarea\x27);
    textArea.innerHTML = text;
    const decodedText = textArea.value || textArea.innerText;

    navigator.clipboard.writeText(decodedText).then(function () {
        const message = Mautic.translate(\x27mautic.core.notice.copiedtoclipboard\x27);
        const flashMessage = Mautic.addInfoFlashMessage(message);
        Mautic.setFlashes(flashMessage);
    }).catch(function (err) {
        console.error(\x27Clipboard write error:\x27, err);
        const message = Mautic.translate(\x27mautic.core.error.copyfailed\x27);
        const flashMessage = Mautic.addErrorFlashMessage(message);
        Mautic.setFlashes(flashMessage);
    });
};

/**
 * Quick filters for list views
 */

/**
 * Initializes the filter commands by collecting them from the DOM.
 */
Mautic.initFilterCommands = function () {
    const filterElements = document.querySelectorAll(\x27.label[data-filter]\x27);
    Mautic.filterCommands = Array.from(filterElements).map(function (el) {
        return el.dataset.filter;
    });

    // Include select field options as filter commands
    const selectFields = document.querySelectorAll(\x27.popover-content select\x27);

    selectFields.forEach(function (selectElement) {
        const options = Array.from(selectElement.options).map(option => option.value);
        Mautic.filterCommands.push(...options);
    });
};

/**
 * Toggles the active state of a filter label and manages conflicting filters.
 *
 * @param {HTMLElement} element
 */
Mautic.toggleFilter = function (element) {
    const filterValue = element.dataset.filter;
    const conflictGroup = element.dataset.conflictGroup || null;

    // If the filter is in a conflict group, deactivate other filters in the same group
    if (conflictGroup) {
        // Get all filters in the same conflict group
        const filtersInGroup = document.querySelectorAll(`.label[data-conflict-group=\"\${conflictGroup}\"]`);
        filtersInGroup.forEach(function (filterElement) {
            if (filterElement !== element) {
                filterElement.classList.remove(\x27active\x27);
            }
        });
    }

    // Toggle active class on the clicked element
    element.classList.toggle(\x27active\x27);
};

/**
 * Applies the selected filters when the \"Apply filters\" button is clicked.
 */
Mautic.applyFilters = function () {
    const searchInput = document.getElementById(\x27list-search\x27);
    let currentSearchValue = searchInput.value || \x27\x27;
    currentSearchValue = Mautic.removeFilterCommands(currentSearchValue);

    const activeFilters = document.querySelectorAll(\x27.label.active\x27);
    let filterCommands = Array.from(activeFilters).map(function (filterElement) {
        return filterElement.dataset.filter;
    });

    const selectFields = document.querySelectorAll(\x27.popover-content select\x27);
    selectFields.forEach(function (selectElement) {
        const selectedOptions = Array.from(selectElement.selectedOptions).map(option => option.value);
        filterCommands.push(...selectedOptions);
    });

    const newSearchValue = (currentSearchValue + \x27 \x27 + filterCommands.join(\x27 \x27)).trim();
    searchInput.value = newSearchValue;

    // Properly destroy and reinitialize popover
    const popoverTrigger = mQuery(\x27[data-toggle=\"popover\"]\x27);
    popoverTrigger.popover(\x27destroy\x27);
    popoverTrigger.popover({
        html: true,
        container: \x27body\x27
    });

    const enterKeyEvent = new KeyboardEvent(\x27keyup\x27, {
        key: \x27Enter\x27,
        keyCode: 13,
        which: 13,
        bubbles: true
    });
    searchInput.dispatchEvent(enterKeyEvent);
};

/**
 * Resets the filters when the \"Reset filters\" button is clicked.
 */
Mautic.resetFilters = function () {
    const searchInput = document.getElementById(\x27list-search\x27);
    let currentSearchValue = searchInput.value || \x27\x27;
    currentSearchValue = Mautic.removeFilterCommands(currentSearchValue);
    searchInput.value = currentSearchValue.trim();

    const activeFilters = document.querySelectorAll(\x27.label.active\x27);
    activeFilters.forEach(function (filterElement) {
        filterElement.classList.remove(\x27active\x27);
    });

    const selectFields = document.querySelectorAll(\x27.popover-content select\x27);
    selectFields.forEach(function (selectElement) {
        selectElement.value = null;
        if (typeof mQuery !== \x27undefined\x27) {
            mQuery(selectElement).trigger(\x27chosen:updated\x27);
        }
    });

    // Properly destroy the popover instead of hiding it
    const popoverTrigger = mQuery(\x27[data-toggle=\"popover\"]\x27);
    popoverTrigger.popover(\x27destroy\x27);

    const enterKeyEvent = new KeyboardEvent(\x27keyup\x27, {
        key: \x27Enter\x27,
        keyCode: 13,
        which: 13,
        bubbles: true
    });
    searchInput.dispatchEvent(enterKeyEvent);
};

/**
 * Removes existing filter commands from the search input value.
 *
 * @param {string} searchValue
 * @returns {string}
 */
Mautic.removeFilterCommands = function (searchValue) {
    if (!Mautic.filterCommands || Mautic.filterCommands.length === 0) {
        Mautic.initFilterCommands();
    }

    // Escape special characters in filter commands for regex
    const escapedCommands = Mautic.filterCommands.map(cmd => cmd.replace(/[-\\/\\\\^\$*+?.()|[\\]{}]/g, \x27\\\\\$&\x27));

    // Create a regex to match filter commands as whole words
    const regex = new RegExp(\x27\\\\b(\x27 + escapedCommands.join(\x27|\x27) + \x27)\\\\b\x27, \x27g\x27);

    // Remove filter commands and extra spaces
    return searchValue.replace(regex, \x27\x27).replace(/\\s{2,}/g, \x27 \x27).trim();
};

/**
 * Parses the search input value and returns an array of active filter commands.
 *
 * @returns {Array<string>}
 */
Mautic.getActiveFilterCommands = function () {
    const searchInput = document.getElementById(\x27list-search\x27);
    if (!searchInput) {
        return []; // Return an empty array if there\x27s no search input
    }
    const searchValue = searchInput.value || \x27\x27;

    if (!Mautic.filterCommands || Mautic.filterCommands.length === 0) {
        Mautic.initFilterCommands();
    }

    // Escape special characters in filter commands for regex
    const escapedCommands = Mautic.filterCommands.map(cmd => cmd.replace(/[-\\/\\\\^\$*+?.()|[\\]{}]/g, \x27\\\\\$&\x27));

    // Create a regex to match filter commands as whole words
    const regex = new RegExp(\x27\\\\b(\x27 + escapedCommands.join(\x27|\x27) + \x27)\\\\b\x27, \x27g\x27);

    const matches = searchValue.match(regex);
    return matches ? matches : [];
};

/**
 * Initializes the active states of filter labels based on the current search input.
 *
 * @param {HTMLElement} popoverElement
 */
Mautic.initializePopoverFilters = function (popoverElement) {
    const activeFilterCommands = Mautic.getActiveFilterCommands();

    // Handle regular filter labels
    activeFilterCommands.forEach(function (filterCommand) {
        const label = popoverElement.querySelector(`.label[data-filter=\"\${filterCommand}\"]`);
        if (label) {
            label.classList.add(\x27active\x27);
        }

        // Handle select fields
        const selectFields = popoverElement.querySelectorAll(\x27select\x27);
        selectFields.forEach(function (selectElement) {
            // Check if the value matches either the raw value or a category format
            Array.from(selectElement.options).forEach(function (option) {
                const isSelected = activeFilterCommands.some(cmd =>
                    cmd === option.value ||
                    cmd === `category:\${option.value}`
                );
                option.selected = isSelected;
            });

            // Initialize chosen
            mQuery(selectElement).chosen({
                width: \x27100%\x27,
                allow_single_deselect: true
            });

            // Update the UI
            mQuery(selectElement).trigger(\x27chosen:updated\x27);
        });
    });
};

/**
 * Handles the insertion of the popover and initializes active filter labels.
 */
Mautic.handlePopoverInsertion = function () {
    mQuery(document).on(\x27inserted.bs.popover\x27, \x27[data-toggle=\"popover\"]\x27, function () {
        const popoverId = mQuery(this).attr(\x27aria-describedby\x27);
        if (!popoverId) return;

        const popoverElement = document.getElementById(popoverId);
        if (!popoverElement) return;

        Mautic.initializePopoverFilters(popoverElement);

        // Initialize Chosen after popover content is inserted
        mQuery(\x27.popover-content select\x27).chosen({
            width: \x27100%\x27,
            allow_single_deselect: true
        });
    });
};

// Initialize filter commands on page load
document.addEventListener(\x27DOMContentLoaded\x27, function () {
    Mautic.initFilterCommands();
    Mautic.handlePopoverInsertion();
});
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/1a.content.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/1a.content.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/1a.content.js");
    }
}
