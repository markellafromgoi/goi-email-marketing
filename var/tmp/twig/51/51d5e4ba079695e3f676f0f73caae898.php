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

/* @bundles/FormBundle/Assets/js/form.js */
class __TwigTemplate_79663d4baf5a2eb74c398d83c45a9ea3 extends Template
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
        yield "//FormBundle
Mautic.formOnLoad = function (container) {

    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27form.form\x27);
    }

    Mautic.toggleThemeSelectorVisibility();
    mQuery(\x27#mauticform_renderStyle_0, #mauticform_renderStyle_1\x27).on(\x27change\x27, Mautic.toggleThemeSelectorVisibility);

    Mautic.formBuilderNewComponentInit();
    Mautic.iniNewConditionalField();

    var bodyOverflow = {};

    if (mQuery(\x27#mauticforms_fields\x27)) {
        //make the fields sortable
        mQuery(\x27#mauticforms_fields\x27).sortable({
            items: \x27.form-field-wrapper\x27,
            cancel: \x27\x27,
            helper: function(e, ui) {
                ui.children().each(function() {
                    mQuery(this).width(mQuery(this).width());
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
            containment: \x27#mauticforms_fields .drop-here\x27,
            stop: function(e, ui) {
                // Restore original overflow
                mQuery(\x27body\x27).css(bodyOverflow);
                mQuery(ui.item).attr(\x27style\x27, \x27\x27);

                mQuery.ajax({
                    type: \"POST\",
                    url: mauticAjaxUrl + \"?action=form:reorderFields\",
                    data: mQuery(\x27#mauticforms_fields\x27).sortable(\"serialize\", {attribute: \x27data-sortable-id\x27}) + \"&formId=\" + mQuery(\x27#mauticform_sessionId\x27).val()
                });
            }
        });

        Mautic.initFormFieldButtons();
    }

    if (mQuery(\x27#mauticforms_actions\x27)) {
        //make the fields sortable
        mQuery(\x27#mauticforms_actions\x27).sortable({
            items: \x27.panel\x27,
            cancel: \x27\x27,
            helper: function(e, ui) {
                ui.children().each(function() {
                    mQuery(this).width(mQuery(this).width());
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
            containment: \x27#mauticforms_actions .drop-here\x27,
            stop: function(e, ui) {
                // Restore original overflow
                mQuery(\x27body\x27).css(bodyOverflow);
                mQuery(ui.item).attr(\x27style\x27, \x27\x27);

                mQuery.ajax({
                    type: \"POST\",
                    url: mauticAjaxUrl + \"?action=form:reorderActions\",
                    data: mQuery(\x27#mauticforms_actions\x27).sortable(\"serialize\") + \"&formId=\" + mQuery(\x27#mauticform_sessionId\x27).val()
                });
            }
        });

        mQuery(\x27#mauticforms_actions .mauticform-row\x27).on(\x27dblclick.mauticformactions\x27, function(event) {
            event.preventDefault();
            mQuery(this).find(\x27.btn-edit\x27).first().click();
        });
    }

    Mautic.initHideItemButton(\x27#mauticforms_fields\x27);
    Mautic.initHideItemButton(\x27#mauticforms_actions\x27);
};

Mautic.formBuilderNewComponentInit = function () {
    mQuery(\x27select.form-builder-new-component:not(.initialized)\x27).change(function (e) {
        const select = mQuery(this);
        select.addClass(\x27initialized\x27);
        select.find(\x27option:selected\x27);
        Mautic.ajaxifyModal(select.find(\x27option:selected\x27));
        // Reset the dropdown
        select.val(\x27\x27);
        select.chosen(\x27destroy\x27).chosen();
    });
};

Mautic.changeSelectOptions = function(selectEl, options) {
    selectEl.empty();
    mQuery.each(options, function(key, field) {
        selectEl.append(
            mQuery(\x27<option></option>\x27)
                .attr(\x27value\x27, field.value)
                .attr(\x27data-list-type\x27, field.isListType ? 1 : 0)
                .text(field.label)
        );
    });
    selectEl.trigger(\x27chosen:updated\x27);
};

Mautic.fetchFieldsOnObjectChange = function() {
    var fieldSelect = mQuery(\x27select#formfield_mappedField\x27);
    fieldSelect.attr(\x27disable\x27, true);
    mQuery.ajax({
        url: mauticAjaxUrl + \"?action=form:getFieldsForObject\",
        data: {
            mappedObject: mQuery(\x27select#formfield_mappedObject\x27).val(),
            mappedField: mQuery(\x27input#formfield_originalMappedField\x27).val(),
            formId: mQuery(\x27input#mauticform_sessionId\x27).val()
        },
        success: function (response) {
            Mautic.changeSelectOptions(fieldSelect, response.fields);
        },
        error: function (response, textStatus, errorThrown) {
            Mautic.processAjaxError(response, textStatus, errorThrown);
        },
        complete: function () {
            fieldSelect.removeAttr(\x27disable\x27);
        }
    });
};

Mautic.formResultBatchSubmit = function () {
    if (!mQuery(\x27#lead_batch_ids\x27).val()) {
        return false;
    }

    return mQuery(\x27#lead_batch_add\x27).val() || mQuery(\x27#lead_batch_remove\x27).val();
};

Mautic.updateFormFields = function () {
    Mautic.activateLabelLoadingIndicator(\x27campaignevent_properties_field\x27);

    var formId = mQuery(\x27#campaignevent_properties_form\x27).val();
    Mautic.ajaxActionRequest(\x27form:updateFormFields\x27, {\x27formId\x27: formId}, function(response) {
        if (response.fields) {
            var select = mQuery(\x27#campaignevent_properties_field\x27);
            select.find(\x27option\x27).remove();
            var fieldOptions = {};
            mQuery.each(response.fields, function(key, field) {
                var option = mQuery(\x27<option></option>\x27)
                    .attr(\x27value\x27, field.alias)
                    .text(field.label);
                select.append(option);
                fieldOptions[field.alias] = field.options;
            });
            select.attr(\x27data-field-options\x27, JSON.stringify(fieldOptions));
            select.trigger(\x27chosen:updated\x27);
            Mautic.updateFormFieldValues(select);
        }
        Mautic.removeLabelLoadingIndicator();
    });
};

Mautic.updateFormFieldValues = function (field) {
    field = mQuery(field);
    var fieldValue = field.val();
    var options = jQuery.parseJSON(field.attr(\x27data-field-options\x27));
    var valueField = mQuery(\x27#campaignevent_properties_value\x27);
    var valueFieldAttrs = {
        \x27class\x27: valueField.attr(\x27class\x27),
        \x27id\x27: valueField.attr(\x27id\x27),
        \x27name\x27: valueField.attr(\x27name\x27),
        \x27autocomplete\x27: valueField.attr(\x27autocomplete\x27),
        \x27value\x27: valueField.attr(\x27value\x27)
    };

    if (typeof options[fieldValue] !== \x27undefined\x27 && !mQuery.isEmptyObject(options[fieldValue])) {
        var newValueField = mQuery(\x27<select/>\x27)
            .attr(\x27class\x27, valueFieldAttrs[\x27class\x27])
            .attr(\x27id\x27, valueFieldAttrs[\x27id\x27])
            .attr(\x27name\x27, valueFieldAttrs[\x27name\x27])
            .attr(\x27autocomplete\x27, valueFieldAttrs[\x27autocomplete\x27])
            .attr(\x27value\x27, valueFieldAttrs[\x27value\x27]);
        mQuery.each(options[fieldValue], function(key, optionVal) {
            var option = mQuery(\"<option></option>\")
                .attr(\x27value\x27, key)
                .text(optionVal);
            newValueField.append(option);
        });
        valueField.replaceWith(newValueField);
    } else {
        var newValueField = mQuery(\x27<input/>\x27)
            .attr(\x27type\x27, \x27text\x27)
            .attr(\x27class\x27, valueFieldAttrs[\x27class\x27])
            .attr(\x27id\x27, valueFieldAttrs[\x27id\x27])
            .attr(\x27name\x27, valueFieldAttrs[\x27name\x27])
            .attr(\x27autocomplete\x27, valueFieldAttrs[\x27autocomplete\x27])
            .attr(\x27value\x27, valueFieldAttrs[\x27value\x27]);
        valueField.replaceWith(newValueField);
    }
};

Mautic.formFieldOnLoad = function (container, response) {
    //new field created so append it to the form
    if (response.fieldHtml) {
        var newHtml = response.fieldHtml;
        var fieldId = \x27#mauticform_\x27 + response.fieldId;
        var fieldContainer = mQuery(fieldId).closest(\x27.form-field-wrapper\x27);

        if (mQuery(fieldId).length) {
            //replace content
            mQuery(fieldContainer).replaceWith(newHtml);
            var newField = false;
        } else {
            var parentContainer = mQuery(\x27#mauticform_\x27+response.parent);
            if (parentContainer.length) {
                (parentContainer.parents(\x27.panel:first\x27)).append(newHtml);
            }else {
                //append content
                var panel = mQuery(\x27#mauticforms_fields .mauticform-button-wrapper\x27).closest(\x27.form-field-wrapper\x27);
                panel.before(newHtml);
            }
            var newField = true;
        }

        // Get the updated element
        var fieldContainer = mQuery(fieldId).closest(\x27.form-field-wrapper\x27);

        //activate new stuff
        mQuery(fieldContainer).find(\"[data-toggle=\x27ajax\x27]\").click(function (event) {
            event.preventDefault();
            return Mautic.ajaxifyLink(this, event);
        });

        //initialize tooltips
        mQuery(fieldContainer).find(\"*[data-toggle=\x27tooltip\x27]\").tooltip({html: true});

        //initialize ajax\x27d modals
        mQuery(fieldContainer).find(\"[data-toggle=\x27ajaxmodal\x27]\").on(\x27click.ajaxmodal\x27, function (event) {
            event.preventDefault();
            Mautic.ajaxifyModal(this, event);
        });

        Mautic.initFormFieldButtons(fieldContainer);
        Mautic.initHideItemButton(fieldContainer);

        //show fields panel
        if (!mQuery(\x27#fields-panel\x27).hasClass(\x27in\x27)) {
            mQuery(\x27a[href=\"#fields-panel\"]\x27).trigger(\x27click\x27);
        }

        if (newField) {
            mQuery(\x27.bundle-main-inner-wrapper\x27).scrollTop(mQuery(\x27.bundle-main-inner-wrapper\x27).height());
        }

        if (mQuery(\x27#form-field-placeholder\x27).length) {
            mQuery(\x27#form-field-placeholder\x27).remove();
        }

        Mautic.activateChosenSelect(mQuery(\x27.form-builder-new-component\x27));
        Mautic.formBuilderNewComponentInit();
        Mautic.iniNewConditionalField();
    }
};

Mautic.iniNewConditionalField = function(){
    mQuery(\x27.add-new-conditional-field\x27).click(function (e) {
        e.preventDefault();
        mQuery(this).parent().next().show(\x27normal\x27);
    })
    mQuery(\x27.add-new-conditional-field\x27).parent().next().hide();

}

Mautic.initFormFieldButtons = function (container) {
    if (typeof container == \x27undefined\x27) {
        mQuery(\x27#mauticforms_fields .mauticform-row\x27).off(\".mauticformfields\");
        var container = \x27#mauticforms_fields\x27;
    }

    mQuery(container).find(\x27.mauticform-row\x27).on(\x27dblclick.mauticformfields\x27, function(event) {
        event.preventDefault();
        mQuery(this).closest(\x27.form-field-wrapper\x27).find(\x27.btn-edit\x27).first().click();
    });
};

Mautic.formActionOnLoad = function (container, response) {
    //new action created so append it to the form
    if (response.actionHtml) {
        var newHtml = response.actionHtml;
        var actionId = \x27#mauticform_action_\x27 + response.actionId;
        if (mQuery(actionId).length) {
            //replace content
            mQuery(actionId).replaceWith(newHtml);
            var newField = false;
        } else {
            //append content
            mQuery(newHtml).appendTo(\x27#mauticforms_actions .drop-here\x27);
            var newField = true;
        }
        //activate new stuff
        mQuery(actionId + \" [data-toggle=\x27ajax\x27]\").click(function (event) {
            event.preventDefault();
            return Mautic.ajaxifyLink(this, event);
        });
        //initialize tooltips
        mQuery(actionId + \" *[data-toggle=\x27tooltip\x27]\").tooltip({html: true});

        //initialize ajax\x27d modals
        mQuery(actionId + \" [data-toggle=\x27ajaxmodal\x27]\").on(\x27click.ajaxmodal\x27, function (event) {
            event.preventDefault();

            Mautic.ajaxifyModal(this, event);
        });

        Mautic.initHideItemButton(actionId);

        mQuery(\x27#mauticforms_actions .mauticform-row\x27).off(\".mauticform\");
        mQuery(\x27#mauticforms_actions .mauticform-row\x27).on(\x27dblclick.mauticformactions\x27, function(event) {
            event.preventDefault();
            mQuery(this).find(\x27.btn-edit\x27).first().click();
        });

        //show actions panel
        if (!mQuery(\x27#actions-panel\x27).hasClass(\x27in\x27)) {
            mQuery(\x27a[href=\"#actions-panel\"]\x27).trigger(\x27click\x27);
        }

        if (newField) {
            mQuery(\x27.bundle-main-inner-wrapper\x27).scrollTop(mQuery(\x27.bundle-main-inner-wrapper\x27).height());
        }

        if (mQuery(\x27#form-action-placeholder\x27).length) {
            mQuery(\x27#form-action-placeholder\x27).remove();
        }
    }
};

Mautic.initHideItemButton = function(container) {
    mQuery(container).find(\x27[data-hide-panel]\x27).click(function(e) {
        e.preventDefault();
        mQuery(this).closest(\x27.form-field-wrapper, .mauticform-row\x27).hide(\x27fast\x27);
    });
}

Mautic.onPostSubmitActionChange = function(value) {
    if (value == \x27return\x27) {
        //remove required class
        mQuery(\x27#mauticform_postActionProperty\x27).prev().removeClass(\x27required\x27);
    } else {
        mQuery(\x27#mauticform_postActionProperty\x27).prev().addClass(\x27required\x27);
    }

    mQuery(\x27#mauticform_postActionProperty\x27).next().html(\x27\x27);
    mQuery(\x27#mauticform_postActionProperty\x27).parent().removeClass(\x27has-error\x27);
};

/**
 * @deprecated since Mautic 7.1, to be removed in 8.0 with no replacement.
 * @param formType
 */
Mautic.selectFormType = function(formType) {
    mQuery(\x27#mauticform_formType\x27).val(formType);
};

/**
 * Toggles theme selection field visibility and manages theme selection
 */
Mautic.toggleThemeSelectorVisibility = function () {
    var selectField = mQuery(\x27#mauticform_template\x27);
    var chosenContainer = mQuery(\x27#mauticform_template_chosen\x27);

    if (mQuery(\x27#mauticform_renderStyle_0\x27).prop(\x27checked\x27)) {
        selectField.val(\x27\x27).trigger(\x27chosen:updated\x27);
        chosenContainer.addClass(\x27chosen-disabled\x27);
    } else {
        chosenContainer.removeClass(\x27chosen-disabled\x27);
    }
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/FormBundle/Assets/js/form.js";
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
        return new Source("", "@bundles/FormBundle/Assets/js/form.js", "/var/www/html/mautic/app/bundles/FormBundle/Assets/js/form.js");
    }
}
