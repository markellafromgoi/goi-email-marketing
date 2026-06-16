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

/* @bundles/CoreBundle/Assets/js/4.builder.js */
class __TwigTemplate_d7879d6fa96f0ce32d3173cdd6884bf7 extends Template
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
        yield "Mautic.launchBuilder = function () {
    alert(\x27Please enable the GrapesJS builder plugin (or another builder plugin) to use this feature.\x27);
};

/**
 * Adds a hidded field which adds inBuilder=1 param to the request and will be returned in the response
 *
 * @param jQuery object of form
 */
Mautic.inBuilderSubmissionOn = function(form) {
    const inBuilder = mQuery(\x27<input type=\"hidden\" name=\"inBuilder\" value=\"1\" />\x27);
    const applyButton = mQuery(\x27#btn-views-apply\x27).css(\x27pointer-events\x27, \x27none\x27);
    form.append(inBuilder);
    form.one(\x27submit:success\x27, function (event, action, data) {
        if (data?.newContent) {
            // update the value of the optimistic lock version
            const selector = \x27#page_version, #emailform_version\x27;
            const version = mQuery(data.newContent).find(selector).val();
            mQuery(this).find(selector).val(version);
        }
        applyButton.css(\x27pointer-events\x27, \x27auto\x27);
    });
}

/**
 * Removes the hidded field which adds inBuilder=1 param to the request
 *
 * @param jQuery object of form
 */
Mautic.inBuilderSubmissionOff = function(form) {
    Mautic.isInBuilder = false;
    mQuery(\x27input[name=\"inBuilder\"]\x27).remove();
}

/**
 * Processes the Apply\x27s button response
 *
 * @param  object response
 */
Mautic.processBuilderErrors = function(response) {
    if (response.validationError) {
        mQuery(\x27.btn-apply-builder\x27).attr(\x27disabled\x27, true);
        mQuery(\x27#builder-errors span\x27).text(response.validationError);
        mQuery(\x27#builder-errors\x27).show(\x27fast\x27);
    }
};

/**
 * Opens Filemanager window
 */
Mautic.openMediaManager = function() {
    Mautic.openServerBrowser(
        mauticBasePath + \x27/elfinder\x27,
        screen.width * 0.7,
        screen.height * 0.7
    );
}

/**
 * Removes stuff the Builder needs for it\x27s magic but cannot be in the HTML result
 *
 * @param  object htmlContent
 */
Mautic.sanitizeHtmlBeforeSave = function(htmlContent) {
    // Remove Mautic\x27s assets
    htmlContent.find(\x27[data-source=\"mautic\"]\x27).remove();
    htmlContent.find(\x27.atwho-container\x27).remove();
    htmlContent.find(\x27.fr-image-overlay, .fr-quick-insert, .fr-tooltip, .fr-toolbar, .fr-popup, .fr-image-resizer\x27).remove();

    // Remove the slot focus highlight
    htmlContent.find(\x27[data-slot-focus], [data-section-focus]\x27).remove();

    // Replace all url(\"\${URL}\") with url(\x27\${URL}\x27)
    var customHtml = Mautic.domToString(htmlContent).replace(/url\\(&quot;(.+)&quot;\\)/g, \x27url(\\\x27\$1\\\x27)\x27);

    // Convert dynamic slot definitions into tokens
    // customHtml = Mautic.convertDynamicContentSlotsToTokens(customHtml);

    // return Mautic.prepareCodeModeBlocksBeforeSave(customHtml);
    return customHtml;
};

/**
 * Serializes DOM (full HTML document) to string
 *
 * @param  object dom
 * @return string
 */
Mautic.domToString = function(dom) {
    if (typeof dom === \x27string\x27) {
        return dom;
    }
    var xs = new XMLSerializer();
    return xs.serializeToString(dom.get(0));
};

/**
 * Opens new window on the URL
 */
Mautic.openServerBrowser = function(url, width, height) {
    var iLeft = (screen.width - width) / 2 ;
    var iTop = (screen.height - height) / 2 ;
    var sOptions = \"toolbar=no,status=no,resizable=yes,dependent=yes\" ;
    sOptions += \",width=\" + width ;
    sOptions += \",height=\" + height ;
    sOptions += \",left=\" + iLeft ;
    sOptions += \",top=\" + iTop ;
    var oWindow = window.open( url, \"BrowseWindow\", sOptions ) ;
}

/**
 * Initialize theme selection
 *
 * @param themeField
 */
Mautic.initSelectTheme = function(themeField) {
    var customHtml = mQuery(\x27textarea.builder-html\x27);
    var isNew = Mautic.isNewEntity(\x27#page_sessionId, #emailform_sessionId\x27);
    Mautic.showChangeThemeWarning = true;
    Mautic.builderTheme = themeField.val();

    if (isNew) {
        Mautic.showChangeThemeWarning = false;

        // Populate default content
        if (!customHtml.length || !customHtml.val().length) {
            Mautic.setThemeHtml(Mautic.builderTheme);
        }
    }

    if (customHtml.length) {
        mQuery(\x27[data-theme]\x27).click(function(e) {
            e.preventDefault();
            var currentLink = mQuery(this);
            var theme = currentLink.attr(\x27data-theme\x27);
            var isCodeMode = (theme === \x27mautic_code_mode\x27);
            Mautic.builderTheme = theme;

            if (Mautic.showChangeThemeWarning && customHtml.val().length) {
                if (!isCodeMode) {
                    if (confirm(Mautic.translate(\x27mautic.core.builder.theme_change_warning\x27))) {
                        customHtml.val(\x27\x27);
                        Mautic.showChangeThemeWarning = false;
                    } else {
                        return;
                    }
                } else {
                    if (confirm(Mautic.translate(\x27mautic.core.builder.code_mode_warning\x27))) {
                    } else {
                        return;
                    }
                }
            }

            // Set the theme field value
            themeField.val(theme);

            // Code Mode
            if (isCodeMode) {
                mQuery(\x27.builder\x27).addClass(\x27code-mode\x27);
                mQuery(\x27.builder .code-editor\x27).removeClass(\x27hide\x27);
                mQuery(\x27.builder .code-mode-toolbar\x27).removeClass(\x27hide\x27);
                mQuery(\x27.builder .builder-toolbar\x27).addClass(\x27hide\x27);
            } else {
                mQuery(\x27.builder\x27).removeClass(\x27code-mode\x27);
                mQuery(\x27.builder .code-editor\x27).addClass(\x27hide\x27);
                mQuery(\x27.builder .code-mode-toolbar\x27).addClass(\x27hide\x27);
                mQuery(\x27.builder .builder-toolbar\x27).removeClass(\x27hide\x27);

                // Load the theme HTML to the source textarea
                Mautic.setThemeHtml(theme);
            }

            // Manipulate classes to achieve the theme selection illusion
            mQuery(\x27.theme-list .panel\x27).removeClass(\x27theme-selected\x27);
            currentLink.closest(\x27.panel\x27).addClass(\x27theme-selected\x27);
            mQuery(\x27.theme-list .select-theme-selected\x27).addClass(\x27hide\x27);
            mQuery(\x27.theme-list .select-theme-link\x27).removeClass(\x27hide\x27);
            currentLink.closest(\x27.panel\x27).find(\x27.select-theme-selected\x27).removeClass(\x27hide\x27);
            currentLink.addClass(\x27hide\x27);
        });
    }
};

/**
 * Set theme\x27s HTML
 *
 * @param theme
 */
Mautic.setThemeHtml = function(theme) {
    mQuery.get(mQuery(\x27#builder_url\x27).val()+\x27?template=\x27 + theme, function(themeHtml) {
        var textarea = mQuery(\x27textarea.builder-html\x27);
        textarea.val(themeHtml);
    });
};

Mautic.toggleBuilderButton = function (hide) {
    if (mQuery(\x27.toolbar-form-buttons .toolbar-standard .btn-builder\x27)) {
        if (hide) {
            // Move the builder button out of the group and hide it
            mQuery(\x27.toolbar-form-buttons .toolbar-standard .btn-builder\x27)
                .addClass(\x27hide btn-standard-toolbar\x27)
                .appendTo(\x27.toolbar-form-buttons\x27)

            mQuery(\x27.toolbar-form-buttons .toolbar-dropdown i.ri-instance-fill\x27).parent().addClass(\x27hide\x27);
        } else {
            if (!mQuery(\x27.btn-standard-toolbar.btn-builder\x27).length) {
                mQuery(\x27.toolbar-form-buttons .toolbar-standard .btn-builder\x27).addClass(\x27btn-standard-toolbar\x27)
            } else {
                // Move the builder button out of the group and hide it
                mQuery(\x27.toolbar-form-buttons .btn-standard-toolbar.btn-builder\x27)
                    .prependTo(\x27.toolbar-form-buttons .toolbar-standard\x27)
                    .removeClass(\x27hide\x27);

                mQuery(\x27.toolbar-form-buttons .toolbar-dropdown i.ri-instance-fill\x27).parent().removeClass(\x27hide\x27);
            }
        }
    }
};

Mautic.removeAddVariantButton = function() {
    // Remove the Add Variant button for dynamicContent slots
    parent.mQuery(\x27#customize-slot-panel\x27).find(\x27.panel-heading button\x27).remove();
    Mautic.reattachDEC();
};

Mautic.reattachDEC = function() {
    if (typeof Mautic.activeDEC !== \x27undefined\x27) {
        var element = Mautic.activeDEC.detach();
        Mautic.activeDECParent.append(element);
    }
};


Mautic.isCodeMode = function() {
    return mQuery(\x27a[data-theme=mautic_code_mode]\x27).first().hasClass(\x27hide\x27);
};

window.document.fileManagerInsertImageCallback = function(selector, url) {
    if (Mautic.isCodeMode()) {
        Mautic.insertTextAtCMCursor(url);
    }
};

/**
 * @returns {string}
 */
Mautic.getBuilderTokensMethod = function() {
    var method = \x27page:getBuilderTokens\x27;
    if (parent.mQuery(\x27.builder\x27).hasClass(\x27email-builder\x27)) {
        method = \x27email:getBuilderTokens\x27;
    }
    return method;
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/4.builder.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/4.builder.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/4.builder.js");
    }
}
