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

/* @bundles/CoreBundle/Assets/js/12.tabs.js */
class __TwigTemplate_4eb7ea2f482616a943f19d110ebbfe07 extends Template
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
        yield "Mautic.overflowNavOptions = {
    \"parent\": \".nav-overflow-tabs\",
    \"more\": Mautic.translate(\x27mautic.core.tabs.more\x27)
};

/**
 * Toggle a tab based on published status
 *
 * @param el
 */
Mautic.toggleTabPublished = function(el) {
    if (mQuery(el).val() === \"1\" && mQuery(el).prop(\x27checked\x27)) {
        Mautic.publishTab(el);
    } else {
        Mautic.unpublishTab(el);
    }
}

/**
 * Publish a tab
 *
 * @param tab
 */
Mautic.publishTab = function(tab) {
    mQuery(\x27a[href=\"#\x27+Mautic.getTabId(tab)+\x27\"]\x27).find(\x27.fa\x27).removeClass(\x27text-secondary\x27).addClass(\x27text-success\x27);
};

/**
 * Unpublish a tab
 *
 * @param tab
 */
Mautic.unpublishTab = function(tab) {
    mQuery(\x27a[href=\"#\x27+Mautic.getTabId(tab)+\x27\"]\x27).find(\x27.fa\x27).removeClass(\x27text-success\x27).addClass(\x27text-secondary\x27);
};

/**
 * Get the tab ID from the given element
 *
 * @param tab
 * @returns {*}
 */
Mautic.getTabId = function(tab) {
    if (!mQuery(tab).hasClass(\x27tab-pane\x27)) {
        tab = mQuery(tab).closest(\x27.tab-pane\x27);
    }

    return mQuery(tab).attr(\x27id\x27);
};

/**
 *
 * @param tabs
 * @param options
 */
Mautic.activateOverflowTabs = function(tabs, options) {
    if (!options) {
        options = {};
    }

    var localOptions = Mautic.overflowNavOptions;

    mQuery.extend(localOptions, options);
    mQuery(tabs).overflowNavs(localOptions);

    var resizeMe = function(tabs, options) {
        mQuery(window).on(\x27resize\x27, {tabs: tabs, options: options},
            function (event) {
                mQuery(event.data.tabs).overflowNavs(event.data.options);
            }
        );
    };

    resizeMe(tabs, localOptions);
};

/**
 * Activate sortable tabs
 * @param tabs
 */
Mautic.activateSortableTabs = function(tabs) {
    mQuery(tabs).sortable(
        {
            container: \x27ul.nav\x27,
            axis: mQuery(tabs).hasClass(\x27tabs-right\x27) || mQuery(tabs).hasClass(\x27tabs-left\x27) ? \x27y\x27 : \x27x\x27,
            stop: function (e, ui) {
                var action = mQuery(tabs).attr(\x27data-sort-action\x27);
                mQuery.ajax({
                    type: \"POST\",
                    url: action,
                    data: mQuery(tabs).sortable(\"serialize\", {attribute: \x27data-tab-id\x27})
                });
            }
        }
    );
};

/**
 * Activate hover delete buttons
 *
 * @param container
 */
Mautic.activateTabDeleteButtons = function(container) {
    mQuery(container + \" .nav.nav-deletable>li a\").each(
        function() {
            Mautic.activateTabDeleteButton(this);
        }
    );
};

/**
 * Activate hover and click for tab deletes
 *
 * @param tab
 */
Mautic.activateTabDeleteButton = function(tab) {
    var btn = mQuery(\x27<span class=\"btn btn-danger btn-xs btn-delete pull-right hide\"><i class=\"ri-close-line\"></i></span>\x27)
        .on(\x27click\x27,
            function() {
                return Mautic.deleteTab(btn)
            }
        ).appendTo(tab);

    mQuery(tab).hover(
        function() {
            mQuery(btn).removeClass(\x27hide\x27);
        },
        function () {
            mQuery(btn).addClass(\x27hide\x27);
        }
    );
};

/**
 * Delete a tab
 *
 * @param tab
 */
Mautic.deleteTab = function(deleteBtn) {
    var tab = mQuery(deleteBtn).closest(\x27li\x27);
    var tabContent = mQuery(deleteBtn).closest(\x27a\x27).attr(\x27href\x27);

    var parent = mQuery(tab).closest(\x27ul\x27);
    var wasActive = (mQuery(tab.hasClass(\x27active\x27)));

    var action = mQuery(parent).attr(\x27data-delete-action\x27);
    if (action) {
        var success = false;
        mQuery.ajax({
            url: action,
            type: \x27POST\x27,
            dataType: \"json\",
            data: {tab: tabContent},
            success: function (response) {
                if (response && response.success) {
                    mQuery(tab).remove();
                    mQuery(tabContent).remove();

                    if (wasActive) {
                        mQuery(parent).find(\x27li:first a\x27).click();
                    }

                    if (!mQuery(parent).find(\x27li\x27).length) {
                        mQuery(\x27.tab-content .placeholder\x27).removeClass(\x27hide\x27);
                    }
                } else {
                    Mautic.stopIconSpinPostEvent();
                }
            }
        });
    } else {
        mQuery(tab).remove();
        mQuery(tabContent).remove();

        if (wasActive) {
            mQuery(parent).find(\x27li:first a\x27).click();
        }

        if (!mQuery(parent).find(\x27li\x27).length) {
            mQuery(\x27.tab-content .placeholder\x27).removeClass(\x27hide\x27);
        }
    }

    return false;
};

// Initialize the Tabs Scroll functionality
Mautic.initTabsScroll = function() {
    mQuery(\x27.nav-tabs\x27).each(function() {
        var \$navTabs = mQuery(this);

        // Avoid initializing the same nav-tabs multiple times
        if (\$navTabs.parent().hasClass(\x27nav-tabs-wrapper\x27)) {
            return; // Already initialized
        }

        // Create wrapper
        var \$navTabsWrapper = mQuery(\x27<div class=\"nav-tabs-wrapper\"></div>\x27);

        // Wrap the nav-tabs with the wrapper
        \$navTabs.wrap(\$navTabsWrapper);

        // After wrapping, update the reference
        \$navTabsWrapper = \$navTabs.parent(\x27.nav-tabs-wrapper\x27);

        // Append scroll buttons with type=\"button\" and specified icons
        var \$leftBtn = mQuery(\x27<button type=\"button\" class=\"scroll-btn left-btn\"><i class=\"ri-arrow-left-wide-line\"></i></button>\x27);
        var \$rightBtn = mQuery(\x27<button type=\"button\" class=\"scroll-btn right-btn\"><i class=\"ri-arrow-right-wide-line\"></i></button>\x27);

        \$navTabsWrapper.append(\$leftBtn);
        \$navTabsWrapper.append(\$rightBtn);

        var scrollAmount = 150;

        // Function to update button states and visibility
        function updateButtons() {
            var scrollLeft = \$navTabs.scrollLeft();
            var maxScrollLeft = \$navTabs[0].scrollWidth - \$navTabs[0].clientWidth;

            if (maxScrollLeft > 0) {
                // Tabs overflow the container, show buttons
                \$navTabsWrapper.addClass(\x27show-scroll-buttons\x27);
            } else {
                // No overflow, hide buttons
                \$navTabsWrapper.removeClass(\x27show-scroll-buttons\x27);
            }

            // Update button disabled state
            \$leftBtn.prop(\x27disabled\x27, scrollLeft <= 0);
            \$rightBtn.prop(\x27disabled\x27, scrollLeft >= (maxScrollLeft - 1));
        }

        // Scroll Left
        \$leftBtn.on(\x27click\x27, function(event) {
            event.preventDefault();
            event.stopPropagation();
            \$navTabs.animate({ scrollLeft: \$navTabs.scrollLeft() - scrollAmount }, 300, updateButtons);
        });

        // Scroll Right
        \$rightBtn.on(\x27click\x27, function(event) {
            event.preventDefault();
            event.stopPropagation();
            \$navTabs.animate({ scrollLeft: \$navTabs.scrollLeft() + scrollAmount }, 300, updateButtons);
        });

        // Update buttons on scroll and resize
        \$navTabs.on(\x27scroll\x27, updateButtons);
        mQuery(window).on(\x27resize\x27, debounce(updateButtons, 100));

        // Initial button state
        updateButtons();
    });
};

// Debounce function to limit how often a function can fire
function debounce(func, wait) {
    let timeout;
    return function() {
        clearTimeout(timeout);
        timeout = setTimeout(func, wait);
    };
}

// Initialize on document ready
mQuery(document).ready(function() {
    Mautic.initTabsScroll();
});

// Re-initialize on every AJAX complete
mQuery(document).ajaxComplete(function(event, xhr, settings) {
    Mautic.initTabsScroll();
});";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/12.tabs.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/12.tabs.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/12.tabs.js");
    }
}
