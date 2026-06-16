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

/* @bundles/CoreBundle/Assets/js/1.core.js */
class __TwigTemplate_9835bec77f8985eeb157810f37c8767e extends Template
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
        yield "var MauticVars  = {};
var mQuery      = jQuery.noConflict(true);
window.jQuery   = mQuery;

// Polyfil for ES6 startsWith method
if (!String.prototype.startsWith) {
    String.prototype.startsWith = function(searchString, position){
        position = position || 0;
        return this.substr(position, searchString.length) === searchString;
    };
}

//set default ajax options
MauticVars.activeRequests = 0;

mQuery.ajaxSetup({
    beforeSend: function (request, settings) {
        if (settings.showLoadingBar) {
            Mautic.startPageLoadingBar();
        }

        if (typeof IdleTimer != \x27undefined\x27) {
            //append last active time
            var userLastActive = IdleTimer.getLastActive();
            var queryGlue = (settings.url.indexOf(\"?\") == -1) ? \x27?\x27 : \x27&\x27;

            settings.url = settings.url + queryGlue + \x27mauticUserLastActive=\x27 + userLastActive;
        }

        if (mQuery(\x27#mauticLastNotificationId\x27).length) {
            //append last notifications
            var queryGlue = (settings.url.indexOf(\"?\") == -1) ? \x27?\x27 : \x27&\x27;

            settings.url = settings.url + queryGlue + \x27mauticLastNotificationId=\x27 + mQuery(\x27#mauticLastNotificationId\x27).val();
        }

        // Set CSRF token to each AJAX POST request
        if (settings.type == \x27POST\x27) {
            request.setRequestHeader(\x27X-CSRF-Token\x27, mauticAjaxCsrf);
        }

        return true;
    },

    cache: false
});

// Attach document click handler once
mQuery(document).on(\x27click\x27, function (e) {
    var target = mQuery(e.target);
    // Check if the click is outside the popover and its trigger
    if (!target.closest(\x27.popover\x27).length && !target.closest(\x27[data-toggle=\"popover\"]\x27).length) {
        mQuery(\x27[data-toggle=\"popover\"]\x27).each(function () {
            var \$this = mQuery(this);
            var popover = \$this.data(\x27bs.popover\x27);
            if (popover && popover.tip().hasClass(\x27in\x27)) {
                \$this.popover(\x27hide\x27);
                popover.inState.click = false; // Reset the internal click state
            }
        });
    }
});

mQuery(document).ajaxComplete(function(event, xhr, settings) {
    Mautic.stopPageLoadingBar();
    if (xhr.responseJSON && xhr.responseJSON.flashes) {
        Mautic.setFlashes(xhr.responseJSON.flashes);
    }
    Mautic.attachDismissHandlers();

    // Initialize popovers with custom configuration
    mQuery(\x27[data-toggle=\"popover\"]\x27).popover({
        sanitize: false,
        content: function() {
            return mQuery(this).data(\x27content\x27);
        }
    });

    // Handle popover shown event
    mQuery(\x27[data-toggle=\"popover\"]\x27).on(\x27shown.bs.popover\x27, function () {
        mQuery(\x27.popover-content select\x27).chosen({
            allow_single_deselect: true,
            disable_search_threshold: 10
        });

        mQuery(\x27.popover-content [data-toggle=\"tooltip\"]\x27).tooltip();
    });
});

// Force stop the page loading bar when no more requests are being in progress
mQuery( document ).ajaxStop(function(event) {
    // Seems to be stuck
    MauticVars.activeRequests = 0;
    Mautic.stopPageLoadingBar();
});

mQuery( document ).ready(function() {
    if (typeof mauticContent !== \x27undefined\x27) {
        mQuery(\"html\").Core({
            console: false
        });
    }

    Mautic.initListGroupToggle(\x27body\x27);

    // Prevent backspace from activating browser back
    mQuery(document).on(\x27keydown\x27, function (e) {
        if (e.which === 8 && !mQuery(e.target).is(\"input:not([readonly]):not([type=radio]):not([type=checkbox]), textarea, [contentEditable], [contentEditable=true]\")) {
            e.preventDefault();
        }
    });

    // Try to keep alive the session.
    setInterval(function() {
        if (window.location.pathname.startsWith(\x27/s/\x27) && window.location.pathname !== \x27/s/login\x27) {
            mQuery.get(\x27/s/keep-alive\x27)
                .fail(function(errorThrown) {
                    console.error(\x27Error with keep-alive:\x27, errorThrown);
                });
        }
    }, mauticSessionLifetime * 1000 / 2);

    Mautic.attachDismissHandlers();
});

if (typeof history != \x27undefined\x27) {
    //back/forward button pressed
    window.addEventListener(\x27popstate\x27, function (event) {
        window.location.reload();
    });
}

//used for spinning icons to show something is in progress)
MauticVars.iconClasses          = {};

//prevent multiple ajax calls from multiple clicks
MauticVars.routeInProgress       = \x27\x27;

//prevent interval ajax requests from overlapping
MauticVars.moderatedIntervals    = {};
MauticVars.intervalsInProgress   = {};

var Mautic = {
    loadedContent: {},
    keyboardShortcutHtml: {},

    /**
     * Initializes dismissed elements by injecting necessary CSS.
     */
    initializeDismissedElements: function() {
        // Ensure MauticVars and dismissedElements exist
        this.dismissedElements = JSON.parse(localStorage.getItem(\x27dismissedElements\x27)) || [];
        this.dismissedStyle = null;

        if (this.dismissedElements.length > 0) {
            // Combine IDs with commas for efficient CSS
            var selector = this.dismissedElements.map(function(id) {
                return \x27#\x27 + id;
            }).join(\x27, \x27);

            var css = selector + \x27 { display: none !important; }\x27;

            // Create a style element and append the CSS
            this.dismissedStyle = document.createElement(\x27style\x27);
            this.dismissedStyle.type = \x27text/css\x27;
            this.dismissedStyle.appendChild(document.createTextNode(css));

            // Append the style element to the document head
            var head = document.head || document.getElementsByTagName(\x27head\x27)[0];
            head.appendChild(this.dismissedStyle);
        }
    },

    /**
     * Dismisses an element by ID.
     *
     * @param {string} elementId - The ID of the element to dismiss.
     */
    dismissElement: function(elementId) {
        if (this.dismissedElements.indexOf(elementId) === -1) {
            this.dismissedElements.push(elementId);
            localStorage.setItem(\x27dismissedElements\x27, JSON.stringify(this.dismissedElements));

            // Inject CSS to hide the newly dismissed element
            if (this.dismissedStyle) {
                var newSelector = \x27#\x27 + elementId;
                this.dismissedStyle.appendChild(document.createTextNode(newSelector + \x27 { display: none !important; }\x27));
            } else {
                // Create a new style element if not existing
                var css = \x27#\x27 + elementId + \x27 { display: none !important; }\x27;
                this.dismissedStyle = document.createElement(\x27style\x27);
                this.dismissedStyle.type = \x27text/css\x27;
                this.dismissedStyle.appendChild(document.createTextNode(css));

                // Append the style element to the document head
                var head = document.head || document.getElementsByTagName(\x27head\x27)[0];
                head.appendChild(this.dismissedStyle);
            }

            // Hide the element
            var element = mQuery(\x27#\x27 + elementId);
            if (element.length) {
                element.hide();
            }
        }
    },

    /**
     * Resets all dismissed elements.
     */
    resetDismissedElements: function() {
        // Clear the dismissedElements array
        this.dismissedElements = [];
        localStorage.setItem(\x27dismissedElements\x27, JSON.stringify(this.dismissedElements));

        // Remove the injected CSS that hides dismissed elements
        if (this.dismissedStyle && this.dismissedStyle.parentNode) {
            this.dismissedStyle.parentNode.removeChild(this.dismissedStyle);
            this.dismissedStyle = null;
        }

        // Show all dismissible elements
        mQuery(\x27[user-dismiss]\x27).each(function () {
            var dismissButton = mQuery(this);
            var dismissType = dismissButton.attr(\x27user-dismiss\x27);
            var dismissibleElement = dismissButton.closest(\x27.\x27 + dismissType);

            // Remove any inline display styles and show the element
            dismissibleElement.css(\x27display\x27, \x27\x27);
        });

        // Create the flash message
        const flashMessage = Mautic.addInfoFlashMessage(
            Mautic.translate(\x27mautic.user.config.title.experience_and_learning.reset_confirmation\x27)
        );
        Mautic.setFlashes(flashMessage);
    },

    /**
     * Attaches event handlers to dismiss buttons.
     */
    attachDismissHandlers: function() {
        mQuery(\x27[user-dismiss]\x27).each(function () {
            var dismissButton = mQuery(this);
            var dismissType = dismissButton.attr(\x27user-dismiss\x27);
            var dismissibleElement = dismissButton.closest(\x27.\x27 + dismissType);
            var elementId = dismissibleElement.attr(\x27id\x27);

            // Attach dismiss event handler to the close button
            dismissButton.off(\x27click\x27).on(\x27click\x27, function (e) {
                e.preventDefault();
                Mautic.dismissElement(elementId);
            });
        });
    },

    /**
     * Initializes the dismiss functionality.
     */
    initDismiss: function() {
        this.initializeDismissedElements();
        this.attachDismissHandlers();
    },

    /**
     *
     * @param sequence
     * @param description
     * @param func
     * @param section
     */
    addKeyboardShortcut: function (sequence, description, func, section) {
        Mousetrap.bind(sequence, func);
        var sectionName = section || \x27global\x27;

        if (!Mautic.keyboardShortcutHtml.hasOwnProperty(sectionName)) {
            Mautic.keyboardShortcutHtml[sectionName] = {};
        }

        Mautic.keyboardShortcutHtml[sectionName][sequence] = \x27<div class=\"col-xs-6\"><mark>\x27 + sequence + \x27</mark>: \x27 + description + \x27</div>\x27;
    },

    /**
     * Binds global keyboard shortcuts
     */
    bindGlobalKeyboardShortcuts: function () {
        Mautic.addKeyboardShortcut(\x27g d\x27, \x27Load the Dashboard\x27, function (e) {
            mQuery(\x27#mautic_dashboard_index\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27g c\x27, \x27Load Contacts\x27, function (e) {
            mQuery(\x27#mautic_contact_index\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27g e\x27, \x27Load Emails\x27, function (e) {
            mQuery(\x27#mautic_email_index\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27g f\x27, \x27Load Forms\x27, function (e) {
            mQuery(\x27#mautic_form_index\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27g s\x27, \x27Load Segments\x27, function (e) {
            mQuery(\x27#mautic_segment_index\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27g p\x27, \x27Load Segments\x27, function (e) {
            mQuery(\x27#mautic_page_index\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27f m\x27, \x27Toggle Admin Menu\x27, function (e) {
            mQuery(\"#admin-menu\").click();
        });

        Mautic.addKeyboardShortcut(\x27f n\x27, \x27Show Notifications\x27, function (e) {
            mQuery(\x27.dropdown-notification\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27f /\x27, \x27Global Search\x27, function (e) {
            mQuery(\x27.search-button\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27/\x27, \x27Search current list\x27, function (e) {
            e.preventDefault();
            e.stopPropagation();
            mQuery(\x27#list-search\x27).focus();
        });

        Mautic.addKeyboardShortcut(\x27e\x27, \x27Edit current resource\x27, function(e) {
            mQuery(\x27#edit\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27c\x27, \x27Create current resource\x27, function(e) {
            mQuery(\x27#new\x27).click();
        });

        Mautic.addKeyboardShortcut([\x27del\x27, \x27meta+backspace\x27], \x27Delete current resource\x27, function(e) {
            mQuery(\x27#delete\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27enter\x27, \x27Modal confirm action\x27, function(e) {
            mQuery(\x27#confirm\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27s\x27, \x27General send example button\x27, function(e) {
            mQuery(\x27#sendEmailButton\x27).click();
        });

        Mautic.addKeyboardShortcut(\x27g i\x27, \x27Back to index (list)\x27, function(e) {
            mQuery(\x27[id*=\"buttons_cancel\"]\x27).click();
            mQuery(\x27#close\x27).click();
        });

        Mousetrap.bind(\x27?\x27, function (e) {
            var modalWindow = mQuery(\x27#keyboardShortcutsModal\x27);
            modalWindow.modal();
        });

    },

    /**
     * Initializes list group toggle functionality.
     */
    initListGroupToggle: function(container) {
        mQuery(container).on(\x27click\x27, \x27.list-group[data-toggle=\"list-group\"] .list-group-item\x27, function(e) {
            e.preventDefault(); // Prevent default action if necessary

            var \$item = mQuery(this);
            var \$input = \$item.find(\x27input\x27);

            // If the input is disabled or readonly, do nothing
            if (\$input.prop(\x27disabled\x27) || \$input.prop(\x27readonly\x27)) {
                return;
            }

            var type = \$input.prop(\x27type\x27);

            if (type === \x27radio\x27) {
                // Remove \x27active\x27 class from all items in the group
                \$item.closest(\x27.list-group\x27).find(\x27.list-group-item\x27).removeClass(\x27active\x27);

                // Add \x27active\x27 class to the clicked item
                \$item.addClass(\x27active\x27);

                // Set the input as checked
                \$input.prop(\x27checked\x27, true);
            } else if (type === \x27checkbox\x27) {
                // Toggle \x27active\x27 class on the clicked item
                \$item.toggleClass(\x27active\x27);

                // Update the input\x27s checked property based on the \x27active\x27 class
                \$input.prop(\x27checked\x27, \$item.hasClass(\x27active\x27));
            }

            // Trigger the \x27change\x27 event on the input
            \$input.trigger(\x27change\x27);
        });
    },

    /**
     * Translations
     *
     * @param id     string
     * @param params object
     */
    translate: function (id, params) {
        if (!mauticLang.hasOwnProperty(id)) {
            return id;
        }

        var translated = mauticLang[id];

        if (params) {
            for (var key in params) {
                if (!params.hasOwnProperty(key)) continue;

                var regEx = new RegExp(\x27%\x27 + key + \x27%\x27, \x27g\x27);
                translated = translated.replace(regEx, params[key])
            }
        }

        return translated;
    },

    /**
     * Stops the ajax page loading indicator
     */
    stopPageLoadingBar: function () {
        if (MauticVars.activeRequests < 1) {
            MauticVars.activeRequests = 0;
        } else {
            MauticVars.activeRequests--;
        }

        if (MauticVars.loadingBarTimeout) {
            clearTimeout(MauticVars.loadingBarTimeout);
        }

        if (MauticVars.activeRequests == 0) {
            mQuery(\x27.loading-bar\x27).removeClass(\x27active\x27);
        }
    },

    /**
     * Activate page loading bar
     */
    startPageLoadingBar: function () {
        mQuery(\x27.loading-bar\x27).addClass(\x27active\x27);
        MauticVars.activeRequests++;
    },

    /**
     * Starts the ajax loading indicator for the right canvas
     */
    startCanvasLoadingBar: function () {
        mQuery(\x27.canvas-loading-bar\x27).addClass(\x27active\x27);
    },

    /**
     * Starts the ajax loading indicator for modals
     *
     * @param modalTarget
     */
    startModalLoadingBar: function (modalTarget) {
        mQuery(modalTarget + \x27 .modal-loading-bar\x27).addClass(\x27active\x27);
    },

    /**
     * Stops the ajax loading indicator for the right canvas
     */
    stopCanvasLoadingBar: function () {
        mQuery(\x27.canvas-loading-bar\x27).removeClass(\x27active\x27);
    },

    /**
     * Stops the ajax loading indicator for modals
     */
    stopModalLoadingBar: function (modalTarget) {
        mQuery(modalTarget + \x27 .modal-loading-bar\x27).removeClass(\x27active\x27);
    },

    /**
     * Activate label loading spinner
     *
     * @param button (jQuery element)
     */
    activateButtonLoadingIndicator: function (button) {
        button.prop(\x27disabled\x27, true);
        if (!button.find(\x27.ri-loader-3-line.ri-spin\x27).length) {
            button.append(mQuery(\x27<i class=\"ri-loader-3-line ri-spin ri-fw\"></i>\x27));
        }
    },

    /**
     * Remove the spinner from label
     *
     * @param button (jQuery element)
     */
    removeButtonLoadingIndicator: function (button) {
        button.prop(\x27disabled\x27, false);
        button.find(\x27.ri-loader-3-line\x27).remove();
    },

    /**
     * Activate label loading spinner
     *
     * @param el
     */
    activateLabelLoadingIndicator: function (el) {
        var labelSpinner = mQuery(\"label[for=\x27\" + el + \"\x27]\");
        Mautic.labelSpinner = mQuery(\x27<i class=\"ri-loader-3-line ri-spin ri-fw\"></i>\x27);
        labelSpinner.append(Mautic.labelSpinner);
    },

    /**
     * Remove the spinner from label
     */
    removeLabelLoadingIndicator: function () {
        mQuery(Mautic.labelSpinner).remove();
    },

    /**
     * Open a popup
     * @param options
     */
    loadNewWindow: function (options) {
        if (options.windowUrl) {
            Mautic.startModalLoadingBar();

            var popupName = \x27mauticpopup\x27;
            if (options.popupName) {
                popupName = options.popupName;
            }

            setTimeout(function () {
                var opener = window.open(options.windowUrl, popupName, \x27height=600,width=1100\x27);

                if (!opener || opener.closed || typeof opener.closed == \x27undefined\x27) {
                    alert(mauticLang.popupBlockerMessage);
                } else {
                    opener.onload = function () {
                        Mautic.stopModalLoadingBar();
                        Mautic.stopIconSpinPostEvent();
                    };
                }
            }, 100);
        }
    },

    /**
     * Inserts a new javascript file request into the document head
     *
     * @param url
     * @param onLoadCallback
     * @param alreadyLoadedCallback
     */
    loadScript: function (url, onLoadCallback, alreadyLoadedCallback) {
        // check if the asset has been loaded
        if (typeof Mautic.headLoadedAssets == \x27undefined\x27) {
            Mautic.headLoadedAssets = {};
        } else if (typeof Mautic.headLoadedAssets[url] != \x27undefined\x27) {
            // URL has already been appended to head

            if (alreadyLoadedCallback && typeof Mautic[alreadyLoadedCallback] == \x27function\x27) {
                Mautic[alreadyLoadedCallback]();
            }

            return;
        }

        // Note that asset has been appended
        Mautic.headLoadedAssets[url] = 1;

        mQuery.getScript(url, function (data, textStatus, jqxhr) {
            if (textStatus == \x27success\x27) {
                if (onLoadCallback && typeof Mautic[onLoadCallback] == \x27function\x27) {
                    Mautic[onLoadCallback]();
                } else if (typeof Mautic[mauticContent + \"OnLoad\"] == \x27function\x27) {
                    // Likely a page refresh; execute onLoad content
                    if (typeof Mautic.loadedContent[mauticContent] == \x27undefined\x27) {
                        Mautic.loadedContent[mauticContent] = true;
                        Mautic[mauticContent + \"OnLoad\"](\x27#app-content\x27, {});
                    }
                }
            }
        });
    },

    /**
     * Inserts a new stylesheet into the document head
     *
     * @param url
     */
    loadStylesheet: function (url) {
        // check if the asset has been loaded
        if (typeof Mautic.headLoadedAssets == \x27undefined\x27) {
            Mautic.headLoadedAssets = {};
        } else if (typeof Mautic.headLoadedAssets[url] != \x27undefined\x27) {
            // URL has already been appended to head
            return;
        }

        // Note that asset has been appended
        Mautic.headLoadedAssets[url] = 1;

        var link = document.createElement(\"link\");
        link.type = \"text/css\";
        link.rel = \"stylesheet\";
        link.href = url;
        mQuery(\x27head\x27).append(link);
    },

    /**
     * Just a little visual that an action is taking place
     *
     * @param event|string
     */
    startIconSpinOnEvent: function (target) {
        if (MauticVars.ignoreIconSpin) {
            MauticVars.ignoreIconSpin = false;
            return;
        }

        if (typeof target == \x27object\x27 && typeof(target.target) !== \x27undefined\x27) {
            target = target.target;
        }

        if (mQuery(target).length) {
            var hasBtn = mQuery(target).hasClass(\x27btn\x27);
            var hasIcon = mQuery(target).attr(\x27class\x27) && mQuery(target).attr(\x27class\x27).startsWith(\x27ri-\x27);
            var dontspin = mQuery(target).hasClass(\x27btn-nospin\x27);

            var icon = (hasBtn && mQuery(target).find(\x27i[class^=\"ri-\"]\x27).length) ? mQuery(target).find(\x27i[class^=\"ri-\"]\x27) : target;

            if (!dontspin && ((hasBtn && mQuery(target).find(\x27i[class^=\"ri-\"]\x27).length) || hasIcon)) {
                var el = (hasIcon) ? target : mQuery(target).find(\x27i[class^=\"ri-\"]\x27).first();
                var identifierClass = (new Date).getTime();

                if (typeof MauticVars.iconClasses === \x27undefined\x27) {
                    MauticVars.iconClasses = {};
                }
                MauticVars.iconClasses[identifierClass] = mQuery(el).attr(\x27class\x27);

                var specialClasses = [\x27ri-fw\x27, \x27ri-lg\x27, \x27ri-2x\x27, \x27ri-3x\x27, \x27ri-4x\x27, \x27ri-5x\x27, \x27ri-li\x27, \x27text-white\x27, \x27text-secondary\x27];
                var appendClasses = \"\";

                for (var j = 0; j < specialClasses.length; j++) {
                    if (mQuery(el).hasClass(specialClasses[j])) {
                        appendClasses += \" \" + specialClasses[j];
                    }
                }
                mQuery(el).removeClass();
                mQuery(el).addClass(\x27ri-loader-3-line ri-spin \x27 + identifierClass + appendClasses);
            }
        }
    },

    /**
     * Stops the icon spinning after an event is complete
     */
    stopIconSpinPostEvent: function (specificId) {
        if (typeof specificId != \x27undefined\x27 && specificId in MauticVars.iconClasses) {
            mQuery(\x27.\x27 + specificId).removeClass(\x27ri-loader-3-line ri-spin \x27 + specificId).addClass(MauticVars.iconClasses[specificId]);
            delete MauticVars.iconClasses[specificId];
        } else {
            mQuery.each(MauticVars.iconClasses, function (index, value) {
                mQuery(\x27.\x27 + index).removeClass(\x27ri-loader-3-line ri-spin \x27 + index).addClass(value);
                delete MauticVars.iconClasses[index];
            });
        }
    },

    /**
     * Displays backdrop with wait message then redirects
     *
     * @param url
     */
    redirectWithBackdrop: function (url) {
        Mautic.activateBackdrop();
        setTimeout(function () {
            window.location = url;
        }, 50);
    },

    /**
     * Acivates a backdrop
     */
    activateBackdrop: function (hideWait) {
        if (!mQuery(\x27#mautic-backdrop\x27).length) {
            var container = mQuery(\x27<div />\x27, {
                id: \x27mautic-backdrop\x27
            });

            mQuery(\x27<div />\x27, {
                \x27class\x27: \x27modal-backdrop fade in\x27
            }).appendTo(container);

            if (typeof hideWait == \x27undefined\x27) {
                mQuery(\x27<div />\x27, {
                    \"class\": \x27mautic-pleasewait\x27
                }).html(mauticLang.pleaseWait)
                    .appendTo(container);
            }

            container.appendTo(\x27body\x27);
        }
    },

    /**
     * Deactivates backdrop
     */
    deactivateBackgroup: function () {
        if (mQuery(\x27#mautic-backdrop\x27).length) {
            mQuery(\x27#mautic-backdrop\x27).remove();
        }
    },

    /**
     * Executes an object action
     *
     * @param action
     */
    executeAction: function (action, callback) {
        if (typeof Mautic.activeActions == \x27undefined\x27) {
            Mautic.activeActions = {};
        } else if (typeof Mautic.activeActions[action] != \x27undefined\x27) {
            // Action is currently being executed
            return;
        }

        Mautic.activeActions[action] = true;

        //dismiss modal if activated
        Mautic.dismissConfirmation();

        if (action.indexOf(\x27batchExport\x27) >= 0) {
            delete Mautic.activeActions[action]
            Mautic.initiateFileDownload(action);
            return;
        }

        mQuery.ajax({
            showLoadingBar: true,
            url: action,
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
            },
            complete: function () {
                delete Mautic.activeActions[action]
            }
        });
    },

    /**
     * Processes ajax errors
     *
     *
     * @param request
     * @param textStatus
     * @param errorThrown
     */
    processAjaxError: function (request, textStatus, errorThrown, mainContent, target) {
        if (textStatus == \x27abort\x27) {
            Mautic.stopPageLoadingBar();
            Mautic.stopCanvasLoadingBar();
            Mautic.stopIconSpinPostEvent();
            return;
        }

        var inDevMode = typeof mauticEnv !== \x27undefined\x27 && mauticEnv == \x27dev\x27;

        if (inDevMode) {
            console.log(request);
        }

        if (typeof request.responseJSON !== \x27undefined\x27) {
            response = request.responseJSON;
        } else if (typeof(request.responseText) !== \x27undefined\x27) {
            const flashMessage = Mautic.addFlashMessage(Mautic.translate(\x27mautic.core.request.error\x27));
            Mautic.setFlashes(flashMessage);

            //Symfony may have added some excess buffer if an exception was hit during a sub rendering and because
            //it uses ob_start, PHP dumps the buffer upon hitting the exception.  So let\x27s filter that out.
            var errorStart = request.responseText.indexOf(\x27{\"newContent\x27);
            var jsonString = request.responseText.slice(errorStart);

            if (jsonString) {
                try {
                    var response = JSON.parse(jsonString);
                    if (inDevMode) {
                        console.log(response);
                    }
                } catch (err) {
                    if (inDevMode) {
                        console.log(err);
                    }
                }
            } else {
                response = {};
            }
        }

        if (response) {
            if (response.newContent && mainContent) {
                //an error page was returned
                mQuery(\x27#app-content .content-body\x27).html(response.newContent);
                if (response.route && response.route.indexOf(\"ajax\") == -1) {
                    //update URL in address bar
                    history.pushState(null, \"Mautic\", response.route);
                }
            } else if (response.newContent && mQuery(\x27.modal.in\x27).length) {
                //assume a modal was the recipient of the information
                mQuery(\x27.modal.in .modal-body-content\x27).html(response.newContent);
                mQuery(\x27.modal.in .modal-body-content\x27).removeClass(\x27hide\x27);
                if (mQuery(\x27.modal.in  .loading-placeholder\x27).length) {
                    mQuery(\x27.modal.in  .loading-placeholder\x27).addClass(\x27hide\x27);
                }
            } else if (response.closeModal) {
                if (typeof target !== \"undefined\") {
                    mQuery(\x27body\x27).removeClass(\x27noscroll\x27);
                    mQuery(target).modal(\x27hide\x27);
                }
            } else if (inDevMode) {
                console.log(response);

                if (response.errors && response.errors[0] && response.errors[0].message) {
                    alert(response.errors[0].message);
                }
            }
        }

        Mautic.stopPageLoadingBar();
        Mautic.stopCanvasLoadingBar();
        Mautic.stopIconSpinPostEvent();
    },

    /**
     * Moderates intervals to prevent ajax overlaps
     *
     * @param key
     * @param callback
     * @param timeout
     */
    setModeratedInterval: function (key, callback, timeout, params) {
        if (typeof MauticVars.intervalsInProgress[key] != \x27undefined\x27) {
            //action is still pending so clear and reschedule
            clearTimeout(MauticVars.moderatedIntervals[key]);
        } else {
            MauticVars.intervalsInProgress[key] = true;

            //perform callback
            if (typeof params == \x27undefined\x27) {
                params = [];
            }

            if (typeof callback == \x27function\x27) {
                callback(params);
            } else {
                window[\"Mautic\"][callback].apply(\x27window\x27, params);
            }
        }

        //schedule new timeout
        MauticVars.moderatedIntervals[key] = setTimeout(function () {
            Mautic.setModeratedInterval(key, callback, timeout, params)
        }, timeout);
    },

    /**
     * Call at the end of the moderated interval callback function to let setModeratedInterval know
     * the action is done and it\x27s safe to execute again
     *
     * @param key
     */
    moderatedIntervalCallbackIsComplete: function (key) {
        delete MauticVars.intervalsInProgress[key];
    },

    /**
     * Clears a moderated interval
     *
     * @param key
     */
    clearModeratedInterval: function (key) {
        Mautic.moderatedIntervalCallbackIsComplete(key);
        clearTimeout(MauticVars.moderatedIntervals[key]);
        delete MauticVars.moderatedIntervals[key];
    },

    /**
     * Sets flashes
     * @param flashes The flash message HTML to append
     * @param autoClose Optional boolean to determine if the flash should automatically close, defaults to true
     */
    setFlashes: function (flashes, autoClose = true) {
        mQuery(\x27#flashes\x27).append(flashes);

        mQuery(\x27#flashes .alert-new\x27).each(function () {
            var me = this;
            // Only set the timeout if autoClose is true
            if (autoClose) {
                window.setTimeout(function () {
                    mQuery(me).fadeTo(500, 0).slideUp(500, function () {
                        mQuery(this).remove();
                    });
                }, 4000);
            }

            mQuery(this).removeClass(\x27alert-new\x27);
        });
    },

    addFlashMessage: function (message) {
        const elDiv = document.createElement(\x27div\x27);
        elDiv.className = \x27alert alert-growl alert-growl--error alert-new\x27;

        const elButton = document.createElement(\x27button\x27);
        elButton.classList.add(\x27close\x27);
        elButton.type = \"button\";
        elButton.dataset.dismiss = \"alert\";
        elButton.ariaHidden = \"true\";
        elButton.ariaLabel = \"Close\";

        const elI = document.createElement(\x27i\x27);
        elI.className = \x27ri-close-line\x27;

        const elSpan = document.createElement(\x27span\x27);
        elSpan.innerHTML = message;

        elButton.append(elI);
        elDiv.append(elButton);
        elDiv.append(elSpan);

        return elDiv;
    },

    addErrorFlashMessage: function(message) {
        return this.addFlashMessage(message);
    },

    addInfoFlashMessage: function(message) {
        const el = this.addFlashMessage(message);
        el.classList.remove(\x27alert-growl--error\x27);
        return el;
    },

    /**
     *
     * @param notifications
     */
    setNotifications: function (notifications) {
        if (notifications.lastId) {
            mQuery(\x27#mauticLastNotificationId\x27).val(notifications.lastId);
        }

        if (mQuery(\x27#notifications .mautic-update\x27)) {
            mQuery(\x27#notifications .mautic-update\x27).remove();
        }

        if (notifications.hasNewNotifications) {
            if (mQuery(\x27#newNotificationIndicator\x27).hasClass(\x27hide\x27)) {
                mQuery(\x27#newNotificationIndicator\x27).removeClass(\x27hide\x27);
            }
        }

        if (notifications.content) {
            mQuery(\x27#notifications\x27).prepend(notifications.content);

            if (!mQuery(\x27#notificationMautibot\x27).hasClass(\x27hide\x27)) {
                mQuery(\x27#notificationMautibot\x27).addClass(\x27hide\x27);
            }
        }
    },

    /**
     * Marks notifications as read and clears unread indicators
     */
    showNotifications: function () {
        mQuery(\"#notificationsDropdown\").off(\x27hide.bs.dropdown\x27);
        mQuery(\x27#notificationsDropdown\x27).on(\x27hidden.bs.dropdown\x27, function () {
            if (!mQuery(\x27#newNotificationIndicator\x27).hasClass(\x27hide\x27)) {
                mQuery(\x27#notifications .is-unread\x27).remove();
                mQuery(\x27#newNotificationIndicator\x27).addClass(\x27hide\x27);
            }
        });
    },

    /**
     * Clear notification(s)
     * @param id
     */
    clearNotification: function (id) {
        if (id) {
            mQuery(\"#notification\" + id).fadeTo(\"fast\", 0.01).slideUp(\"fast\", function () {
                mQuery(this).find(\"*[data-toggle=\x27tooltip\x27]\").tooltip(\x27destroy\x27);
                mQuery(this).remove();

                if (!mQuery(\x27#notifications .notification\x27).length) {
                    if (mQuery(\x27#notificationMautibot\x27).hasClass(\x27hide\x27)) {
                        mQuery(\x27#notificationMautibot\x27).removeClass(\x27hide\x27);
                    }
                }
            });
        } else {
            mQuery(\"#notifications .notification\").fadeOut(300, function () {
                mQuery(this).remove();

                if (mQuery(\x27#notificationMautibot\x27).hasClass(\x27hide\x27)) {
                    mQuery(\x27#notificationMautibot\x27).removeClass(\x27hide\x27);
                }
            });
        }

        mQuery.ajax({
            url: mauticAjaxUrl,
            type: \"GET\",
            data: \"action=clearNotification&id=\" + id
        });
    },

    /**
     * Execute an action to AjaxController
     *
     * @param action
     * @param data
     * @param successClosure
     * @param showLoadingBar
     * @param queue
     * @param method
     */
    ajaxActionRequest: function (action, data, successClosure, showLoadingBar, queue, method = \"POST\") {
        if (typeof Mautic.ajaxActionXhrQueue == \x27undefined\x27) {
            Mautic.ajaxActionXhrQueue = {};
        }
        if (typeof Mautic.ajaxActionXhr == \x27undefined\x27) {
            Mautic.ajaxActionXhr = {};
        } else if (typeof Mautic.ajaxActionXhr[action] != \x27undefined\x27) {
            if (queue) {
                if (typeof Mautic.ajaxActionXhrQueue[action] == \x27undefined\x27) {
                    Mautic.ajaxActionXhrQueue[action] = [];
                }

                Mautic.ajaxActionXhrQueue[action].push({action: action, data: data, successClosure: successClosure, showLoadingBar: showLoadingBar, method: method});

                return;
            } else {
                Mautic.removeLabelLoadingIndicator();
                Mautic.ajaxActionXhr[action].abort();
            }
        }

        if (typeof showLoadingBar == \x27undefined\x27) {
            showLoadingBar = false;
        }

        Mautic.ajaxActionXhr[action] = mQuery.ajax({
            url: mauticAjaxUrl + \x27?action=\x27 + action,
            type: method,
            data: data,
            showLoadingBar: showLoadingBar,
            success: function (response) {
                if (typeof successClosure == \x27function\x27) {
                    successClosure(response);
                }
            },
            error: function (request, textStatus, errorThrown) {
                Mautic.processAjaxError(request, textStatus, errorThrown, true);
            },
            complete: function () {
                delete Mautic.ajaxActionXhr[action];

                if (typeof Mautic.ajaxActionXhrQueue[action] !== \x27undefined\x27 && Mautic.ajaxActionXhrQueue[action].length) {
                    var next = Mautic.ajaxActionXhrQueue[action].shift();

                    Mautic.ajaxActionRequest(next.action, next.data, next.successClosure, next.showLoadingBar, false, next.method);
                }
            }
        });
    },

    /**
     * Check if the browser supports local storage
     *
     * @returns {boolean}
     */
    isLocalStorageSupported: function() {
        try {
            // Check if localStorage is supported
            localStorage.setItem(\x27mautic.test\x27, \x27mautic\x27);
            localStorage.removeItem(\x27mautic.test\x27);

            return true;
        } catch (e) {
            return false;
        }
    }
};

Mautic.initDismiss();";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/1.core.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/1.core.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/1.core.js");
    }
}
