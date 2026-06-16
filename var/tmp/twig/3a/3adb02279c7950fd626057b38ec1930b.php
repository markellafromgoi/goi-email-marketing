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

/* @bundles/DynamicContentBundle/Assets/js/dynamicContent.js */
class __TwigTemplate_ab412c4a8bd40ad3a114e36a425ad46c extends Template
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
        yield "Mautic.toggleDwcFilters = function () {
    mQuery(\"#dwcFiltersTab, #slotNameDiv\").toggleClass(\"hide\");
    if (mQuery(\"#dwcFiltersTab\").hasClass(\x27hide\x27)) {
        mQuery(\x27.nav-tabs a[href=\"#details\"]\x27).click();
    } else {
        Mautic.dynamicContentOnLoad();
    }
};

Mautic.dwcGenerator = (function() {
    // Selectors
    const copyBtnSelector = \x27#generator-copy-dynamic-content-slot\x27;
    const pluginTabSelector = \x27#dwc--generator-plugins\x27;
    const htmlTabSelector = \x27#dwc--generator-html\x27;
    const codeContainerSelector = \x27.dwc--generator-content-code\x27;
    const inputSelector = \x27.dwc--generator-content-input\x27;
    const switchCodeWrapperBtnSelector = \x27#generator-switch-code-wrapper\x27;
    const switchHtmlTagBtnSelector = \x27#generator-switch-html-tag\x27;

    // State variables
    let isPluginBracketMode = true; // True means {mautic ...}, false means [mautic ...]
    let isUsingDiv = true; // True means using <div> for HTML snippet, false means using <span>

    // Determine the active tab (plugin or HTML)
    const getActiveTabType = () => {
        const activePane = document.querySelector(\x27.tab-pane.active.in\x27) || document.querySelector(\x27.tab-pane.active\x27);
        if (!activePane) return \x27plugin\x27; // Default to \x27plugin\x27 if none found
        return activePane.id === \x27dwc--generator-plugins\x27 ? \x27plugin\x27 : \x27html\x27;
    };

    const toggleState = (currentState) => !currentState;

    // Restore input value after content changes
    const updateInputValue = (container, inputValue) => {
        const input = container.querySelector(inputSelector);
        if (input && inputValue !== null) input.value = inputValue;
    };

    // Toggle between {mautic ...} and [mautic ...] in the plugin tab
    const switchCodeWrapper = () => {
        const pluginTab = document.querySelector(pluginTabSelector);
        if (!pluginTab) return;

        const pre = pluginTab.querySelector(codeContainerSelector);
        if (!pre) return;

        const input = pluginTab.querySelector(inputSelector);
        const inputValue = input ? input.value : \x27\x27;
        let code = pre.innerHTML;

        if (isPluginBracketMode) {
            // Convert {mautic ...} to [mautic ...]
            code = code
                .replace(/\\{mautic/g, \x27[mautic\x27)
                .replace(/slot=\".*?\"\\}/g, match => match.replace(\x27}\x27, \x27]\x27)) // Replace } with ] in the first part
                .replace(/\\{\\/mautic\\}/g, \x27[/mautic]\x27);
        } else {
            // Convert [mautic ...] to {mautic ...}
            code = code
                .replace(/\\[mautic/g, \x27{mautic\x27)
                .replace(/slot=\".*?\"\\]/g, match => match.replace(\x27]\x27, \x27}\x27)) // Replace ] with } in the first part
                .replace(/\\[\\/mautic\\]/g, \x27{/mautic}\x27);
        }

        pre.innerHTML = code;
        updateInputValue(pluginTab, inputValue);
        isPluginBracketMode = toggleState(isPluginBracketMode);
    };

    // Toggle between <div> and <span> in the HTML tab
    const switchHtmlTag = () => {
        const htmlTab = document.querySelector(htmlTabSelector);
        if (!htmlTab) return;

        const pre = htmlTab.querySelector(codeContainerSelector);
        if (!pre) return;

        const input = htmlTab.querySelector(inputSelector);
        const inputValue = input ? input.value : \x27\x27;
        let code = pre.innerHTML;

        // Replace HTML tags based on the current state
        code = isUsingDiv
            ? code.replace(/&lt;div/g, \x27&lt;span\x27).replace(/&lt;\\/div&gt;/g, \x27&lt;/span&gt;\x27)
            : code.replace(/&lt;span/g, \x27&lt;div\x27).replace(/&lt;\\/span&gt;/g, \x27&lt;/div&gt;\x27);

        pre.innerHTML = code;
        updateInputValue(htmlTab, inputValue);
        isUsingDiv = toggleState(isUsingDiv);
    };

    // Copy the current code snippet to the clipboard, customized for the active tab
    const copyCode = () => {
        const activeTab = getActiveTabType();
        const container = document.querySelector(
            `\${activeTab === \x27plugin\x27 ? pluginTabSelector : htmlTabSelector} \${codeContainerSelector}`
        );

        if (!container) return;

        const input = container.querySelector(inputSelector);
        const userValue = (input ? input.value : \x27\x27).trim();
        let code;

        if (activeTab === \x27plugin\x27) {
            const slotMatch = container.textContent.match(/slot=\"([^\"]+)\"/);
            const slotName = slotMatch ? slotMatch[1] : \x27\x27;
            const wrapper = isPluginBracketMode
                ? { open: `{mautic type=\"content\" slot=\"\${slotName}\"}`, close: \x27{/mautic}\x27 }
                : { open: `[mautic type=\"content\" slot=\"\${slotName}\"]`, close: \x27[/mautic]\x27 };

            code = `\${wrapper.open}\${userValue}\${wrapper.close}`.trim();
        } else {
            const tag = isUsingDiv ? \x27div\x27 : \x27span\x27;
            const slotMatch = container.innerHTML.match(/data-param-slot-name=\"([^\"]+)\"/);
            const slotName = slotMatch ? slotMatch[1] : \x27\x27;
            code = `<\${tag} data-slot=\"dwc\" data-param-slot-name=\"\${slotName}\">\${userValue}</\${tag}>`;
        }

        navigator.clipboard.writeText(code).then(() => {
            const flashMessage = Mautic.addInfoFlashMessage(Mautic.translate(\x27mautic.core.copied\x27));
            Mautic.setFlashes(flashMessage);
        });
    };

    // Initialize event listeners for all buttons
    const init = () => {
        const copyBtn = document.querySelector(copyBtnSelector);
        if (copyBtn) copyBtn.addEventListener(\x27click\x27, copyCode);

        const switchCodeBtn = document.querySelector(switchCodeWrapperBtnSelector);
        if (switchCodeBtn) switchCodeBtn.addEventListener(\x27click\x27, switchCodeWrapper);

        const switchTagBtn = document.querySelector(switchHtmlTagBtnSelector);
        if (switchTagBtn) switchTagBtn.addEventListener(\x27click\x27, switchHtmlTag);
    };

    return { init };
})();

Mautic.toggleContentEditor = function () {
    const typeField = mQuery(\x27#dwc_type\x27).val();
    const contentField = mQuery(\x27#dwc_content\x27);
    if (typeField === \x27html\x27) {
        Mautic.ConvertFieldToCkeditor(contentField, MauticVars.maxButtons);
    } else if (typeField === \x27text\x27) {
        if (ckEditors.size > 0) {
            ckEditors.forEach(function(value, key, map){
                map.get(key).destroy()
            })
            ckEditors.clear();
        }
    }
};

Mautic.dynamicContentOnLoad = function (container, response) {
    if (typeof container !== \x27object\x27) {
        if (mQuery(container + \x27 #list-search\x27).length) {
            Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27dynamicContent\x27);
        }
    }

    var availableFilters = mQuery(\x27div.dwc-filter\x27).find(\x27select[data-mautic=\"available_filters\"]\x27);
    Mautic.activateChosenSelect(availableFilters, false);

    Mautic.dynamicFiltersOnLoad(\x27div.dwc-filter\x27);
    Mautic.dwcGenerator.init();
};

Mautic.dynamicFiltersOnLoad = function(container, response) {

    mQuery(\x27#campaign-share-tab\x27).hover(function () {
        if (Mautic.shareTableLoaded != true) {
            Mautic.loadAjaxColumn(\x27campaign-share-stat\x27, \x27lead:getCampaignShareStats\x27, \x27afterStatsLoad\x27);
            Mautic.shareTableLoaded = true;
        }
    })

    Mautic.afterStatsLoad = function () {
        Mautic.sortTableByColumn(\x27#campaign-share-table\x27, \x27.campaign-share-stat\x27, true)
    }


    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27lead.list\x27);
    }

    var prefix = \x27leadlist\x27;
    var parent = mQuery(\x27.dynamic-content-filter, .dwc-filter\x27);
    if (parent.length) {
        prefix = parent.attr(\x27id\x27);
    }

    if (mQuery(\x27#\x27 + prefix + \x27_filters\x27).length) {
        mQuery(\x27#available_filters\x27).on(\x27change\x27, function() {
            if (mQuery(this).val()) {
                Mautic.addDwcFilter(mQuery(this).val(),mQuery(\x27option:selected\x27,this).data(\x27field-object\x27));
                mQuery(this).val(\x27\x27);
                mQuery(this).trigger(\x27chosen:updated\x27);
            }
        });

        mQuery(\x27#\x27 + prefix + \x27_filters .remove-selected\x27).each( function (index, el) {
            mQuery(el).on(\x27click\x27, function () {
                mQuery(this).closest(\x27.panel\x27).animate(
                    {\x27opacity\x27: 0},
                    \x27fast\x27,
                    function () {
                        mQuery(this).remove();
                        Mautic.reorderSegmentFilters();
                    }
                );

                if (!mQuery(\x27#\x27 + prefix + \x27_filters li:not(.placeholder)\x27).length) {
                    mQuery(\x27#\x27 + prefix + \x27_filters li.placeholder\x27).removeClass(\x27hide\x27);
                } else {
                    mQuery(\x27#\x27 + prefix + \x27_filters li.placeholder\x27).addClass(\x27hide\x27);
                }
            });
        });

        var bodyOverflow = {};
        mQuery(\x27#\x27 + prefix + \x27_filters\x27).sortable({
            items: \x27.panel\x27,
            helper: function(e, ui) {
                ui.children().each(function() {
                    if (mQuery(this).is(\":visible\")) {
                        mQuery(this).width(mQuery(this).width());
                    }
                });

                // Fix body overflow that messes sortable up
                bodyOverflow.overflowX = mQuery(\x27body\x27).css(\x27overflow-x\x27);
                bodyOverflow.overflowY = mQuery(\x27body\x27).css(\x27overflow-y\x27);
                mQuery(\x27body\x27).css({
                    overflowX: \x27visible\x27,
                    overflowY: \x27visible\x27
                });

                return ui;
            },
            scroll: true,
            axis: \x27y\x27,
            stop: function(e, ui) {
                // Restore original overflow
                mQuery(\x27body\x27).css(bodyOverflow);

                // First in the list should be an \"and\"
                ui.item.find(\x27select.glue-select\x27).first().val(\x27and\x27);

                Mautic.reorderSegmentFilters();
            }
        });

    }

    // segment contact filters
    var segmentContactForm = mQuery(\x27#segment-contact-filters\x27);

    if (segmentContactForm.length) {
        segmentContactForm.on(\x27change\x27, function() {
            segmentContactForm.submit();
        }).on(\x27keyup\x27, function() {
            segmentContactForm.delay(200).submit();
        }).on(\x27submit\x27, function(e) {
            e.preventDefault();
            Mautic.refreshSegmentContacts(segmentContactForm);
        });
    }
};

Mautic.addDwcFilter = function (elId, elObj) {
    var filterId = \x27#available_\x27 + elObj + \x27_\x27 + elId;
    var filterOption = mQuery(filterId);
    var label = filterOption.text();
    var alias = filterOption.val();

    // Create a new filter

    var filterNum = parseInt(mQuery(\x27.available-filters\x27).data(\x27index\x27));
    mQuery(\x27.available-filters\x27).data(\x27index\x27, filterNum + 1);

    var prototypeStr = mQuery(\x27.available-filters\x27).data(\x27prototype\x27);
    var fieldType = filterOption.data(\x27field-type\x27);
    var fieldObject = filterOption.data(\x27field-object\x27);
    var isSpecial = (mQuery.inArray(fieldType, [\x27leadlist\x27, \x27campaign\x27, \x27device_type\x27,  \x27device_brand\x27, \x27device_os\x27, \x27lead_email_received\x27, \x27lead_email_sent\x27, \x27tags\x27, \x27multiselect\x27, \x27boolean\x27, \x27select\x27, \x27country\x27, \x27timezone\x27, \x27region\x27, \x27stage\x27, \x27locale\x27, \x27globalcategory\x27]) != -1);

    prototypeStr = prototypeStr.replace(/__name__/g, filterNum);
    prototypeStr = prototypeStr.replace(/__label__/g, label);

    // Convert to DOM
    prototype = mQuery(prototypeStr);

    var prefix = \x27leadlist\x27;
    var parent = mQuery(filterId).parents(\x27.dynamic-content-filter, .dwc-filter\x27);
    if (parent.length) {
        prefix = parent.attr(\x27id\x27);
    }

    var filterBase  = prefix + \"[filters][\" + filterNum + \"]\";
    var filterIdBase = prefix + \"_filters_\" + filterNum + \"_\";

    if (isSpecial) {
        var templateField = fieldType;
        if (fieldType == \x27boolean\x27 || fieldType == \x27multiselect\x27) {
            templateField = \x27select\x27;
        }

        var template = mQuery(\x27#templates .\x27 + templateField + \x27-template\x27).clone();
        template.attr(\x27name\x27, mQuery(template).attr(\x27name\x27).replace(/__name__/g, filterNum));
        template.attr(\x27id\x27, mQuery(template).attr(\x27id\x27).replace(/__name__/g, filterNum));
        prototype.find(\x27input[name=\"\x27 + filterBase + \x27[filter]\"]\x27).replaceWith(template);
    }

    if (mQuery(\x27#\x27 + prefix + \x27_filters div.panel\x27).length == 0) {
        // First filter so hide the glue footer
        prototype.find(\".panel-heading\").addClass(\x27hide\x27);
    }

    if (fieldObject == \x27company\x27) {
        prototype.find(\".object-icon\").removeClass(\x27ri-user-6-fill\x27).addClass(\x27ri-building-2-line\x27);
    } else {
        prototype.find(\".object-icon\").removeClass(\x27ri-building-2-line\x27).addClass(\x27ri-user-6-fill\x27);
    }
    prototype.find(\".inline-spacer\").append(fieldObject);

    prototype.find(\"a.remove-selected\").on(\x27click\x27, function() {
        mQuery(this).closest(\x27.panel\x27).animate(
            {\x27opacity\x27: 0},
            \x27fast\x27,
            function () {
                mQuery(this).remove();
                Mautic.reorderSegmentFilters();
            }
        );
    });

    prototype.find(\"input[name=\x27\" + filterBase + \"[field]\x27]\").val(elId);
    prototype.find(\"input[name=\x27\" + filterBase + \"[type]\x27]\").val(fieldType);
    prototype.find(\"input[name=\x27\" + filterBase + \"[object]\x27]\").val(fieldObject);

    var filterEl = (isSpecial) ? \"select[name=\x27\" + filterBase + \"[filter]\x27]\" : \"input[name=\x27\" + filterBase + \"[filter]\x27]\";

    prototype.appendTo(\x27#\x27 + prefix + \x27_filters\x27);

    var filter = mQuery(\x27#\x27 + filterIdBase + \x27filter\x27);

    //activate fields
    if (isSpecial) {
        if (fieldType == \x27select\x27 || fieldType == \x27multiselect\x27 || fieldType == \x27boolean\x27 || fieldType == \x27leadlist\x27) {
            // Generate the options
            var fieldOptions = filterOption.data(\"field-list\");
            mQuery.each(fieldOptions, function(val, index) {
                if (mQuery.isPlainObject(index)) {
                    var optGroup = index;
                    mQuery.each(optGroup, function(value, index) {
                        mQuery(\x27<option class=\"\x27 + optGroup + \x27\">\x27).val(index).text(value).appendTo(filterEl);
                    });
                    mQuery(\x27.\x27 + index).wrapAll(\"<optgroup label=\x27\"+index+\"\x27 />\");
                } else {
                    mQuery(\x27<option>\x27).val(index).text(val).appendTo(filterEl);
                }
            });
        }
    } else if (fieldType == \x27lookup\x27) {
        var fieldCallback = filterOption.data(\"field-callback\");
        if (fieldCallback && typeof Mautic[fieldCallback] == \x27function\x27) {
            var fieldOptions = filterOption.data(\"field-list\");
            Mautic[fieldCallback](filterIdBase + \x27filter\x27, elId, fieldOptions);
        } else {
            filter.attr(\x27data-target\x27, alias);
            Mautic.activateLookupTypeahead(filter.parent());
        }
    } else if (fieldType == \x27datetime\x27) {
        filter.datetimepicker({
            format: \x27Y-m-d H:i\x27,
            lazyInit: true,
            validateOnBlur: false,
            allowBlank: true,
            scrollMonth: false,
            scrollInput: false
        });
    } else if (fieldType == \x27date\x27) {
        filter.datetimepicker({
            timepicker: false,
            format: \x27Y-m-d\x27,
            lazyInit: true,
            validateOnBlur: false,
            allowBlank: true,
            scrollMonth: false,
            scrollInput: false,
            closeOnDateSelect: true
        });
    } else if (fieldType == \x27time\x27) {
        filter.datetimepicker({
            datepicker: false,
            format: \x27H:i\x27,
            lazyInit: true,
            validateOnBlur: false,
            allowBlank: true,
            scrollMonth: false,
            scrollInput: false
        });
    } else if (fieldType == \x27lookup_id\x27) {
        //switch the filter and display elements
        var oldFilter = mQuery(filterEl);
        var newDisplay = oldFilter.clone();
        newDisplay.attr(\x27name\x27, filterBase + \x27[display]\x27)
            .attr(\x27id\x27, filterIdBase + \x27display\x27);

        var oldDisplay = prototype.find(\"input[name=\x27\" + filterBase + \"[display]\x27]\");
        var newFilter = mQuery(oldDisplay).clone();
        newFilter.attr(\x27name\x27, filterBase + \x27[filter]\x27);
        newFilter.attr(\x27id\x27, filterIdBase + \x27filter\x27);

        oldFilter.replaceWith(newFilter);
        oldDisplay.replaceWith(newDisplay);

        var fieldCallback = filterOption.data(\"field-callback\");
        if (fieldCallback && typeof Mautic[fieldCallback] == \x27function\x27) {
            var fieldOptions = filterOption.data(\"field-list\");
            Mautic[fieldCallback](filterIdBase + \x27display\x27, elId, fieldOptions);
        }
    } else {
        filter.attr(\x27type\x27, fieldType);
    }

    var operators = filterOption.data(\x27field-operators\x27);
    mQuery(\x27#\x27 + filterIdBase + \x27operator\x27).html(\x27\x27);
    mQuery.each(operators, function (label, value) {
        var newOption = mQuery(\x27<option/>\x27).val(value).text(label);
        newOption.appendTo(mQuery(\x27#\x27 + filterIdBase + \x27operator\x27));
    });

    // Convert based on first option in list
    Mautic.convertDwcFilterInput(\x27#\x27 + filterIdBase + \x27operator\x27);

    // Reposition if applicable
    Mautic.updateFilterPositioning(mQuery(\x27#\x27 + filterIdBase + \x27glue\x27));
};

Mautic.convertDwcFilterInput = function(el) {
    var prefix = \x27leadlist\x27;

    var parent = mQuery(el).parents(\x27.dynamic-content-filter, .dwc-filter\x27);
    if (parent.length) {
        prefix = parent.attr(\x27id\x27);
    }

    var operator = mQuery(el).val();

    // Extract the filter number
    var regExp    = /_filters_(\\d+)_operator/;
    var matches   = regExp.exec(mQuery(el).attr(\x27id\x27));
    var filterNum = matches[1];
    var filterId  = \x27#\x27 + prefix + \x27_filters_\x27 + filterNum + \x27_filter\x27;

    // Reset has-error
    if (mQuery(filterId).parent().hasClass(\x27has-error\x27)) {
        mQuery(filterId).parent().find(\x27div.help-block\x27).hide();
        mQuery(filterId).parent().removeClass(\x27has-error\x27);
    }

    var disabled = (operator == \x27empty\x27 || operator == \x27!empty\x27);
    mQuery(filterId+\x27, #\x27 + prefix + \x27_filters_\x27 + filterNum + \x27_display\x27).prop(\x27disabled\x27, disabled);

    if (disabled) {
        mQuery(filterId).val(\x27\x27);
    }

    var newName = \x27\x27;
    var lastPos;

    if (mQuery(filterId).is(\x27select\x27)) {
        var isMultiple  = mQuery(filterId).attr(\x27multiple\x27);
        var multiple    = (operator == \x27in\x27 || operator == \x27!in\x27);
        var placeholder = mQuery(filterId).attr(\x27data-placeholder\x27);

        if (multiple && !isMultiple) {
            mQuery(filterId).attr(\x27multiple\x27, \x27multiple\x27);

            // Update the name
            newName =  mQuery(filterId).attr(\x27name\x27) + \x27[]\x27;
            mQuery(filterId).attr(\x27name\x27, newName);

            placeholder = mauticLang[\x27chosenChooseMore\x27];
        } else if (!multiple && isMultiple) {
            mQuery(filterId).removeAttr(\x27multiple\x27);

            // Update the name
            newName = mQuery(filterId).attr(\x27name\x27);
            lastPos = newName.lastIndexOf(\x27[]\x27);
            newName = newName.substring(0, lastPos);

            mQuery(filterId).attr(\x27name\x27, newName);

            placeholder = mauticLang[\x27chosenChooseOne\x27];
        }

        if (multiple) {
            // Remove empty option
            mQuery(filterId).find(\x27option[value=\"\"]\x27).remove();

            // Make sure none are selected
            mQuery(filterId + \x27 option:selected\x27).removeAttr(\x27selected\x27);
        } else {
            // Add empty option
            mQuery(filterId).prepend(\"<option value=\x27\x27 selected></option>\");
        }

        // Destroy the chosen and recreate
        Mautic.destroyChosen(mQuery(filterId));

        mQuery(filterId).attr(\x27data-placeholder\x27, placeholder);

        Mautic.activateChosenSelect(mQuery(filterId));
    }
};

Mautic.standardDynamicContentUrl = function(options) {
    if (!options) {
        return;
    }

    var url = options.windowUrl;
    if (url) {
        var editDynamicContentKey = \x27/dwc/edit/dynamicContentId\x27;
        var previewDynamicContentKey = \x27/dwc/preview/dynamicContentId\x27;
        if (url.indexOf(editDynamicContentKey) > -1 ||
            url.indexOf(previewDynamicContentKey) > -1) {
            options.windowUrl = url.replace(\x27dynamicContentId\x27, mQuery(\x27#campaignevent_properties_dynamicContent\x27).val());
        }
    }

    return options;
};

Mautic.disabledDynamicContentAction = function(opener) {
    if (typeof opener == \x27undefined\x27) {
        opener = window;
    }

    var dynamicContent = opener.mQuery(\x27#campaignevent_properties_dynamicContent\x27).val();

    var disabled = dynamicContent === \x27\x27 || dynamicContent === null;

    opener.mQuery(\x27#campaignevent_properties_editDynamicContentButton\x27).prop(\x27disabled\x27, disabled);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/DynamicContentBundle/Assets/js/dynamicContent.js";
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
        return new Source("", "@bundles/DynamicContentBundle/Assets/js/dynamicContent.js", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Assets/js/dynamicContent.js");
    }
}
