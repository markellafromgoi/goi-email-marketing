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

/* @bundles/CoreBundle/Assets/js/6.forms.js */
class __TwigTemplate_9f978a8ddb5e81bc91223f120ccf9937 extends Template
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
        yield "// Show overflow in the App Wrapper when a Chosen dropdown is shown
mQuery(document).on({
    // The order in which the handlers are registered matters
    \"chosen:hiding_dropdown\": function() {
        mQuery(\x27#app-wrapper\x27).css(\x27overflow\x27, \x27hidden\x27);
    },
    \"chosen:showing_dropdown\": function() {
        mQuery(\x27#app-wrapper\x27).css(\x27overflow\x27, \x27visible\x27);
    }
});

/**
 * Replace id and name of form elements within given container
 *
 * @param container
 * @param oldIdPrefix
 * @param oldNamePrefix
 * @param newIdPrefix
 * @param newNamePrefix
 */
Mautic.renameFormElements = function(container, oldIdPrefix, oldNamePrefix, newIdPrefix, newNamePrefix) {
    mQuery(\x27*[id^=\"\x27+oldIdPrefix+\x27\"]\x27, container).each( function() {
        var id = mQuery(this).attr(\x27id\x27);
        id = id.replace(oldIdPrefix, newIdPrefix);
        mQuery(this).attr(\x27id\x27, id);

        var name = mQuery(this).attr(\x27name\x27);
        if (name) {
            name = name.replace(oldNamePrefix, newNamePrefix);
            mQuery(this).attr(\x27name\x27, name);
        }
    });

    mQuery(\x27label[for^=\"\x27+oldIdPrefix+\x27\"]\x27, container).each( function() {
        var id = mQuery(this).attr(\x27for\x27);
        id = id.replace(oldIdPrefix, newIdPrefix);
        mQuery(this).attr(\x27for\x27, id);
    });
};

/**
 * Prepares form for ajax submission
 *
 * @param form
 */
Mautic.ajaxifyForm = function (formName) {
    Mautic.initializeFormFieldStateSwitcher(formName);

    // Prevent enter from submitting form and instead jump to next line
    var form = \x27form[name=\"\x27 + formName + \x27\"]\x27;

    // Handle Command+Enter (Mac) or Control+Enter (Windows/Linux) for form submission
    Mautic.addKeyboardShortcut([\x27meta+enter\x27, \x27ctrl+enter\x27], \x27Submit form\x27, function(e) {
        if (MauticVars.formSubmitInProgress) {
            return false;
        }

        // Find save button first then apply
        var saveButton = mQuery(form).find(\x27button.btn-save\x27);
        var applyButton = mQuery(form).find(\x27button.btn-apply\x27);

        var modalParent = mQuery(form).closest(\x27.modal\x27);
        var inMain = mQuery(modalParent).length > 0 ? false : true;

        if (mQuery(saveButton).length) {
            if (inMain) {
                if (mQuery(form).find(\x27button.btn-save.btn-copy\x27).length) {
                    mQuery(mQuery(form).find(\x27button.btn-save.btn-copy\x27)).trigger(\x27click\x27);
                    return;
                }
            } else {
                if (mQuery(modalParent).find(\x27button.btn-save.btn-copy\x27).length) {
                    mQuery(mQuery(modalParent).find(\x27button.btn-save.btn-copy\x27)).trigger(\x27click\x27);
                    return;
                }
            }
            mQuery(saveButton).trigger(\x27click\x27);
        } else if (mQuery(applyButton).length) {
            if (inMain) {
                if (mQuery(form).find(\x27button.btn-apply.btn-copy\x27).length) {
                    mQuery(mQuery(form).find(\x27button.btn-apply.btn-copy\x27)).trigger(\x27click\x27);
                    return;
                }
            } else {
                if (mQuery(modalParent).find(\x27button.btn-apply.btn-copy\x27).length) {
                    mQuery(mQuery(modalParent).find(\x27button.btn-apply.btn-copy\x27)).trigger(\x27click\x27);
                    return;
                }
            }
            mQuery(applyButton).trigger(\x27click\x27);
        }
    });

    // Handle Enter key for jumping to the next input
    mQuery(form + \x27 input, \x27 + form + \x27 select\x27).off(\x27keydown.ajaxform\x27);
    mQuery(form + \x27 input, \x27 + form + \x27 select\x27).on(\x27keydown.ajaxform\x27, function (e) {
        if (e.keyCode == 13 && mQuery(e.target).is(\x27:input\x27)) {
            var inputs = mQuery(this).parents(\x27form\x27).eq(0).find(\x27:input\x27);
            if (inputs[inputs.index(this) + 1] != null) {
                inputs[inputs.index(this) + 1].focus();
            }
            e.preventDefault();
            return false;
        }
    });

    //activate the submit buttons so symfony knows which were clicked
    mQuery(form + \x27 :submit\x27).each(function () {
        mQuery(this).off(\x27click.ajaxform\x27);
        mQuery(this).on(\x27click.ajaxform\x27, function () {
            if (mQuery(this).attr(\x27name\x27) && !mQuery(\x27input[name=\"\x27 + mQuery(this).attr(\x27name\x27) + \x27\"]\x27).length) {
                mQuery(\x27input.button-clicked\x27).remove(); // ensure the previously clicked buttons are gone
                mQuery(\x27form[name=\"\x27 + formName + \x27\"]\x27).append(
                    mQuery(\x27<input type=\"hidden\" class=\"button-clicked\">\x27).attr({
                        name: mQuery(this).attr(\x27name\x27),
                        value: mQuery(this).attr(\x27value\x27)
                    })
                );
            }
        });
    });

    //activate the forms
    mQuery(form).off(\x27submit.ajaxform\x27);
    mQuery(form).on(\x27submit.ajaxform\x27, (function (e) {
        e.preventDefault();
        var form = mQuery(this);

        // Sync CKEditor content (including source mode) before AJAX submission
        if (typeof ckEditors !== \x27undefined\x27 && ckEditors.size > 0) {
            form.find(\x27textarea.editor\x27).each(function() {
                var editor = ckEditors.get(this);
                if (editor && typeof editor.updateSourceElement === \x27function\x27) {
                    editor.updateSourceElement();
                }
            });
        }

        if (MauticVars.formSubmitInProgress) {
            return false;
        } else {
            var callbackAsync = form.data(\x27submit-callback-async\x27);
            if (callbackAsync && typeof Mautic[callbackAsync] == \x27function\x27) {
                Mautic[callbackAsync].apply(this, [form, function() {
                    Mautic.postMauticForm(form);
                }]);
            } else {
                var callback = form.data(\x27submit-callback\x27);

                // Allow a callback to do stuff before submit and abort if needed
                if (callback && typeof Mautic[callback] == \x27function\x27) {
                    if (!Mautic[callback]()) {
                        return false;
                    }
                }

                Mautic.postMauticForm(form);
            }
        }

        return false;
    }));
};

/**
 * Post a form
 *
 * @param form
 */
Mautic.postMauticForm = function(form) {
    MauticVars.formSubmitInProgress = true;
    Mautic.postForm(form, function (response) {
        if (response.inMain) {
            Mautic.processPageContent(response);
        } else {
            Mautic.processModalContent(response, \x27#\x27 + response.modalId);
        }
    });
};

/**
 * Reset form fields
 *
 * @param form
 */
Mautic.resetForm = function(form) {
    mQuery(\x27:input\x27, form)
        .not(\x27:button, :submit, :reset, :hidden\x27)
        .val(\x27\x27)
        .removeAttr(\x27checked\x27)
        .prop(\x27checked\x27, false)
        .removeAttr(\x27selected\x27)
        .prop(\x27selected\x27, false);

    mQuery(form).find(\x27select:not(.not-chosen):not(.multiselect)\x27).each(function() {
        mQuery(this).find(\x27option:selected\x27).prop(\x27selected\x27, false)
        mQuery(this).trigger(\x27chosen:updated\x27);
    });
};


/**
 * Posts a form and returns the output.
 * Uses jQuery form plugin so it handles files as well.
 *
 * @param form
 * @param callback
 */
Mautic.postForm = function (form, callback, extraData = {}) {
    form = mQuery(form);

    var modalParent = form.closest(\x27.modal\x27);
    var inMain = mQuery(modalParent).length === 0;

    var action = form.attr(\x27action\x27);

    if (!inMain) {
        var modalTarget = \x27#\x27 + mQuery(modalParent).attr(\x27id\x27);
        Mautic.startModalLoadingBar(modalTarget);
    }
    var showLoading = (!inMain || form.attr(\x27data-hide-loadingbar\x27)) ? false : true;

    form.ajaxSubmit({
        data: extraData,
        showLoadingBar: showLoading,
        success: function (data) {
            form.trigger(\x27submit:success\x27, [action, data, inMain]);
            if (!inMain) {
                Mautic.stopModalLoadingBar(modalTarget);
            }

            if (data.redirect) {
                Mautic.redirectWithBackdrop(data.redirect);
            } else {
                MauticVars.formSubmitInProgress = false;
                if (!inMain) {
                    var modalId = mQuery(modalParent).attr(\x27id\x27);
                }

                if (data.sessionExpired) {
                    if (!inMain) {
                        mQuery(\x27#\x27 + modalId).modal(\x27hide\x27);
                        mQuery(\x27.modal-backdrop\x27).remove();
                    }
                    Mautic.processPageContent(data);
                } else if (callback) {
                    data.inMain = inMain;

                    if (!inMain) {
                        data.modalId = modalId;
                    }

                    if (typeof callback == \x27function\x27) {
                        callback(data);
                    } else if (typeof Mautic[callback] == \x27function\x27) {
                        Mautic[callback](data);
                    }
                }
            }
        },
        error: function (request, textStatus, errorThrown) {
            MauticVars.formSubmitInProgress = false;

            Mautic.processAjaxError(request, textStatus, errorThrown, inMain);
        }
    });
};


/**
 * Initialize form field state switcher
 *
 * @param formName
 */
Mautic.initializeFormFieldStateSwitcher = function (formName)
{
    Mautic.switchFormFieldState(formName);

    mQuery(\x27form[name=\"\x27+formName+\x27\"]\x27).on(\x27change\x27, function() {
        Mautic.switchFormFieldState(formName);
    });
};

/**
 * Switch form field state based on selected values
 *
 * Possible state: visible, disabled
 */
Mautic.switchFormFieldState = function (formName) {
    var form   = mQuery(\x27form[name=\"\x27+formName+\x27\"]\x27);
    var visibleFields = {};
    var disabledFields = {};
    var fieldsPriority = {};

    var getFieldParts = function(fieldName) {
        var returnObject = {\"name\": fieldName, \"attribute\": \x27\x27};
        if (fieldName.search(\x27:\x27) !== -1) {
            var returnArray = fieldName.split(\x27:\x27);
            returnObject.name = returnArray[0];
            returnObject.attribute = returnArray[1];
        }

        return returnObject;
    };

    var checkValueCondition = function (sourceFieldVal, condition) {
        var state = true;
        if (typeof condition == \x27object\x27) {
            state = mQuery.inArray(sourceFieldVal, condition) !== -1;
        } else if (condition == \x27empty\x27 || (condition == \x27notEmpty\x27)) {
            var isEmpty = (sourceFieldVal == \x27\x27 || sourceFieldVal == null || sourceFieldVal == \x27undefined\x27);
            state = (condition == \x27empty\x27) ? isEmpty : !isEmpty;
        } else if (condition !== sourceFieldVal) {
            state = false;
        }

        return state;
    };

    var checkFieldCondition = function (fieldId, attribute, condition) {
        var state = true;

        if (attribute) {
            // Compare the attribute value
            if (typeof mQuery(\x27#\x27 + fieldId).attr(attribute) !== \x27undefined\x27) {
                var field = \x27#\x27 + fieldId;
            } else if (mQuery(\x27#\x27 + fieldId).is(\x27select\x27)) {
                // Check the value option
                var field = mQuery(\x27#\x27 + fieldId +\x27 option[value=\"\x27 + mQuery(\x27#\x27 + fieldId).val() + \x27\"]\x27);
            } else {
                return state;
            }

            var attributeValue = (typeof mQuery(field).attr(attribute) !== \x27undefined\x27) ? mQuery(field).attr(attribute) : null;

            return checkValueCondition(attributeValue, condition);
        } else if (mQuery(\x27#\x27 + fieldId).is(\x27:checkbox\x27) || mQuery(\x27#\x27 + fieldId).is(\x27:radio\x27)) {
            return (condition == \x27checked\x27 && mQuery(\x27#\x27 + fieldId).is(\x27:checked\x27)) || (condition == \x27\x27 && !mQuery(\x27#\x27 + fieldId).is(\x27:checked\x27));
        }

        return checkValueCondition(mQuery(\x27#\x27 + fieldId).val(), condition);
    }

    var processConditions = function (attribute, checkState, shouldInvert) {
        form.find(\x27[\x27 + attribute + \x27]\x27).each(function(_, el) {
            var field = mQuery(el);
            var conditions = JSON.parse(field.attr(attribute));

            mQuery.each(conditions, function(fieldId, condition) {
                var fieldParts = getFieldParts(fieldId);
                var stateId = field.attr(\x27id\x27);

                // Evaluate the condition and apply inversion if needed
                var conditionResult = checkFieldCondition(fieldParts.name, fieldParts.attribute, condition);
                if (shouldInvert) {
                    conditionResult = !conditionResult;
                }

                // Set the state only if it\x27s undefined or follows OR logic
                if (typeof checkState[stateId] === \x27undefined\x27 || !checkState[stateId]) {
                    checkState[stateId] = conditionResult;
                }
            });
        });
    };

    var toggleFieldOff = function (field) {
        // Set Yes/No toggle to No.
        if (field.attr(\x27onchange\x27)?.includes(\x27Mautic.toggleYesNo(this)\x27)
            && field.val() === \"1\"
            && field.is(\x27:checked\x27)
        ) {
            label = field.siblings(\x27.toggle__label\x27)
            if (label.attr(\x27aria-checked\x27) === \"true\") {
                label.trigger(\x27click\x27);
            }
        }
    }

    // find all fields to show
    processConditions(\x27data-show-on\x27, visibleFields, false);

    // find all fields to hide
    form.find(\x27[data-hide-on]\x27).each(function(index, el) {
        var field  = mQuery(el);
        var hideOn = JSON.parse(field.attr(\x27data-hide-on\x27));

        if (typeof hideOn.display_priority !== \x27undefined\x27) {
            fieldsPriority[field.attr(\x27id\x27)] = \x27hide\x27;
            delete hideOn.display_priority;
        }

        mQuery.each(hideOn, function(fieldId, condition) {
            var fieldParts = getFieldParts(fieldId);

            // Treat multiple fields as OR statements
            if (typeof visibleFields[field.attr(\x27id\x27)] === \x27undefined\x27 || visibleFields[field.attr(\x27id\x27)]) {
                visibleFields[field.attr(\x27id\x27)] = !checkFieldCondition(fieldParts.name, fieldParts.attribute, condition);
            }
        });
    });

    // show/hide according to conditions
    mQuery.each(visibleFields, function(fieldId, show) {
        var field = mQuery(\x27#\x27 + fieldId);
        var fieldContainer = field.closest(\x27[class*=\"col-\"]\x27);
        if (show) {
            fieldContainer.fadeIn();
        } else {
            toggleFieldOff(field);
            fieldContainer.fadeOut();
        }
    });

    // find all fields to enable
    processConditions(\x27data-enable-on\x27, disabledFields, true);
    // find all fields to disable
    processConditions(\x27data-disable-on\x27, disabledFields, false);

    // disable according to conditions
    mQuery.each(disabledFields, function(fieldId, disable) {
        var field = mQuery(\x27#\x27 + fieldId)
        if (disable) {
            toggleFieldOff(field);
            field.addClass(\x27disabled\x27, disable);
            field.attr(\x27disabled\x27, \x27disabled\x27);
        } else {
            field.removeClass(\x27disabled\x27, disable);
            field.removeAttr(\x27disabled\x27);
        }

    });
};

/**
 * Inserts a new row into a chosen select box
 *
 * @param response
 */
Mautic.updateEntitySelect = function (response) {
    var mQueryParent = (window.opener) ? window.opener.mQuery : mQuery;

    if (response.id) {
        // New entity added through a popup so update the chosen
        var newOption = mQuery(\x27<option />\x27).val(response.id);
        newOption.html(response.name);
        var el = \x27#\x27 + response.updateSelect;

        var sortOptions = function (options) {
            return options.sort(function (a, b) {
                var alc = a.text ? a.text.toLowerCase() : mQuery(a).attr(\"label\").toLowerCase();
                var blc = b.text ? b.text.toLowerCase() : mQuery(b).attr(\"label\").toLowerCase();
                return alc > blc ? 1 : alc < blc ? -1 : 0;
            });
        }

        var emptyOption = false,
            createNewOption = false;

        if (mQueryParent(el).prop(\x27disabled\x27)) {
            mQueryParent(el).prop(\x27disabled\x27, false);
            var emptyOption = mQuery(\x27<option value=\"\">\x27 + mauticLang.chosenChooseOne + \x27</option>\x27);
        } else {
            if (mQueryParent(el + \x27 option[value=\"\"]\x27).length) {
                emptyOption = mQueryParent(el + \x27 option[value=\"\"]\x27).clone();
                // Remove the empty option and add it back after sorting
                mQueryParent(el + \x27 option[value=\"\"]\x27).remove();
            }

            if (mQueryParent(el + \x27 option[value=\"new\"]\x27).length) {
                createNewOption = mQueryParent(el + \x27 option[value=\"new\"]\x27).clone();
                // Remove the new option and add it back after sorting
                mQueryParent(el + \x27 option[value=\"new\"]\x27).remove();
            }
        }

        if (response.group) {
            var optgroup = el + \x27 optgroup[label=\"\x27+response.group+\x27\"]\x27;
            if (mQueryParent(optgroup).length) {
                // update option when new option equal with option item in group.
                var firstOptionGroups = mQueryParent(optgroup);
                var isUpdateOption = false;
                firstOptionGroups.each(function () {
                    var firstOptions = mQuery(this).children();
                    for (var i = 0; i < firstOptions.length; i++) {
                        if (firstOptions[i].value === response.id.toString()) {
                            firstOptions[i].text = response.name;
                            isUpdateOption = true;
                            break;
                        }
                    }
                });

                if (!isUpdateOption) {
                    //the optgroup exist so append to it
                    mQueryParent(optgroup).append(newOption);
                }
            } else {
                //create the optgroup
                var newOptgroup = mQuery(\x27<optgroup label= />\x27);
                newOption.appendTo(newOptgroup);
                mQueryParent(newOptgroup).appendTo(mQueryParent(el));
            }

            var optionGroups = sortOptions(mQueryParent(el + \x27 optgroup\x27));

            optionGroups.each(function () {
                var options = sortOptions(mQuery(this).children());
                mQuery(this).html(options);
            });

            var appendOptions = optionGroups;
        } else {
            newOption.appendTo(mQueryParent(el));

            var appendOptions = sortOptions(mQueryParent(el).children());
        }

        mQueryParent(el).html(appendOptions);

        if (createNewOption) {
            mQueryParent(el).prepend(createNewOption);
        }

        if (emptyOption) {
            mQueryParent(el).prepend(emptyOption);
        }

        newOption.prop(\x27selected\x27, true);
        mQueryParent(el).trigger(\"chosen:updated\");
    }

    if (window.opener) {
        window.close();
    } else {
        mQueryParent(\x27#MauticSharedModal\x27).modal(\x27hide\x27);
    }
};

/**
 * Toggles the class for yes/no button groups
 * @param {HTMLElement} element - The toggle label element
 */
Mautic.toggleYesNo = function(element) {
    let \$label = mQuery(element),
        \$toggle = \$label.closest(\x27.toggle\x27),
        yesId = \$label.data(\x27yes-id\x27),
        noId = \$label.data(\x27no-id\x27),
        \$yesInput = mQuery(\x27#\x27 + yesId),
        \$noInput = mQuery(\x27#\x27 + noId),
        \$switchEl = \$toggle.find(\x27.toggle__switch\x27),
        \$toggleLabel = \$toggle.find(\x27.toggle__label\x27),
        \$textEl = \$toggle.find(\x27.toggle__text\x27),
        isYes = \$yesInput.is(\x27:checked\x27);

    if (\$yesInput.is(\x27:disabled\x27)) {
        return;
    }

    \$noInput.prop(\x27checked\x27, isYes);
    \$yesInput.prop(\x27checked\x27, !isYes).trigger(\x27change\x27);
    \$switchEl.toggleClass(\x27toggle__switch--checked\x27, !isYes);
    \$textEl.text(\$toggle.data(isYes ? \x27no\x27 : \x27yes\x27));
    \$toggleLabel.attr(\x27aria-checked\x27, !isYes);

    Mautic.updatePublishingToggle(element);
};

Mautic.updatePublishingToggle = function(element) {
    let \$label = mQuery(element),
        \$toggle = \$label.closest(\x27.toggle\x27),
        \$form = \$toggle.closest(\x27form\x27),
        yesId = \$label.data(\x27yes-id\x27),
        \$yesInput = mQuery(\x27#\x27 + yesId),
        \$textEl = \$toggle.find(\x27.toggle__text\x27),
        isYes = \$yesInput.is(\x27:checked\x27),
        yesText = \$toggle.data(\x27yes\x27),
        noText = \$toggle.data(\x27no\x27),
        noneText = \$toggle.data(\x27none\x27),
        startText = \$toggle.data(\x27start\x27),
        bothText = \$toggle.data(\x27both\x27),
        endText = \$toggle.data(\x27end\x27),
        \$publishUp = \$form.find(\x27input[name\$=\"[publishUp]\"]\x27),
        \$publishDown = \$form.find(\x27input[name\$=\"[publishDown]\"]\x27),
        hasPublishUp = \$publishUp.length && \$publishUp.val().trim() !== \x27\x27,
        hasPublishDown = \$publishDown.length && \$publishDown.val().trim() !== \x27\x27;

    // Toggle schedule options notice for Segment Emails based on isPublished state
    const \$scheduleOptionsNotice = \$form.find(\x27#scheduleOptionsNotice\x27);
    if (\$scheduleOptionsNotice.length) {
        \$scheduleOptionsNotice.toggle(isYes);
    }

    // Inner function to toggle publish fields and datepicker buttons
    function togglePublishFields(enable) {
        [\$publishUp, \$publishDown].forEach(\$input => {
            \$input.prop(\x27disabled\x27, !enable);
            \$input.closest(\x27.form-group\x27).find(`label.btn-datepicker[for=\"\${\$input.attr(\x27id\x27)}\"]`)
                .toggleClass(\x27disabled\x27, !enable)
                .attr(\x27aria-disabled\x27, !enable);
        });
    }

    if (typeof noneText !== \x27undefined\x27) {
        if (isYes) {
            \$textEl.text(hasPublishUp && hasPublishDown ? bothText : hasPublishUp ? startText : hasPublishDown ? endText : yesText);
            togglePublishFields(true);
        } else {
            \$textEl.text(hasPublishUp || hasPublishDown ? noneText : noText);
            togglePublishFields(false);
        }
    } else {
        \$textEl.text(isYes ? yesText : noText);
    }
};

// Initialize publishing toggles on page load and re-initialize after AJAX content is loaded
Mautic.initializePublishingToggles = function() {
    mQuery(\x27.toggle[data-none]\x27).each(function() {
        const \$label = mQuery(this).find(\x27.toggle__label\x27);
        Mautic.updatePublishingToggle(\$label);
    });

    mQuery(\x27input[name\$=\"[publishUp]\"], input[name\$=\"[publishDown]\"]\x27).off(\x27change\x27).on(\x27change\x27, function() {
        const \$form = mQuery(this).closest(\x27form\x27);
        \$form.find(\x27.toggle[data-none]\x27).each(function() {
            const \$label = mQuery(this).find(\x27.toggle__label\x27);
            Mautic.updatePublishingToggle(\$label);
        });
    });
};

mQuery(document).ready(Mautic.initializePublishingToggles);
mQuery(document).ajaxComplete(Mautic.initializePublishingToggles);

/**
 * Handles keydown events for accessibility
 * @param {KeyboardEvent} event - The keydown event
 * @param {HTMLElement} element - The toggle label element
 */
Mautic.handleKeyDown = function(event, element) {
    if (event.key === \x27 \x27 || event.key === \x27Enter\x27) {
        event.preventDefault();
        Mautic.toggleYesNo(element);
    }
};

/**
 * Removes a list option from a list generated by ListType
 * @param el
 */
Mautic.removeFormListOption = function (el) {
    var sortableDiv = mQuery(el).parents(\x27div.sortable\x27);
    mQuery(sortableDiv).remove();
};

/**
 * Creates a select option element with a name and label
 * @param value
 * @param label
 */
Mautic.createOption = function (value, label) {
    return mQuery(\x27<option/>\x27)
        .attr(\x27value\x27, value)
        .text(label);
}

/**
 * Updates operator select and value input format based on selected field and operator
 *
 * @param field
 * @param action
 * @param valueOnChange
 */
Mautic.updateFieldOperatorValue = function(field, action, valueOnChange, valueOnChangeArguments) {
    var fieldId = mQuery(field).attr(\x27id\x27);
    Mautic.activateLabelLoadingIndicator(fieldId);

    if (fieldId.indexOf(\x27_operator\x27) !== -1) {
        var fieldType = \x27operator\x27;
    } else if (fieldId.indexOf(\x27_field\x27) !== -1) {
        var fieldType = \x27field\x27;
    } else {
        return;
    }

    var fieldPrefix = fieldId.slice(0,-1 * fieldType.length);
    var fieldAlias = mQuery(\x27#\x27+fieldPrefix+\x27field\x27).val();
    var fieldOperator = mQuery(\x27#\x27+fieldPrefix+\x27operator\x27).val();

    Mautic.ajaxActionRequest(action, {\x27alias\x27: fieldAlias, \x27operator\x27: fieldOperator, \x27changed\x27: fieldType}, function(response) {
        if (typeof response.options != \x27undefined\x27) {
            var valueField = mQuery(\x27#\x27+fieldPrefix+\x27value\x27);
            var valueFieldAttrs = {
                \x27class\x27: valueField.attr(\x27class\x27),
                \x27id\x27: valueField.attr(\x27id\x27),
                \x27name\x27: valueField.attr(\x27name\x27).replace(/\\[\\]\$/, \x27\x27),
                \x27autocomplete\x27: valueField.attr(\x27autocomplete\x27),
                \x27value\x27: valueField.val()
            };

            if (mQuery(\x27#\x27+fieldPrefix+\x27value_chosen\x27).length) {
                valueFieldAttrs[\x27value\x27] = \x27\x27;
                Mautic.destroyChosen(valueField);
            }

            if (!mQuery.isEmptyObject(response.options) && response.fieldType !== \x27number\x27) {
                var newValueField = mQuery(\x27<select/>\x27)
                    .attr(\x27class\x27, valueFieldAttrs[\x27class\x27])
                    .attr(\x27id\x27, valueFieldAttrs[\x27id\x27])
                    .attr(\x27name\x27, valueFieldAttrs[\x27name\x27])
                    .attr(\x27autocomplete\x27, valueFieldAttrs[\x27autocomplete\x27])
                    .attr(\x27value\x27, valueFieldAttrs[\x27value\x27])
                    .removeAttr(\x27multiple\x27);

                var multiple = (fieldOperator === \x27in\x27 || fieldOperator === \x27!in\x27);
                if (multiple) {
                    newValueField.attr(\x27multiple\x27, \x27multiple\x27);

                    // Update the name
                    var newName =  newValueField.attr(\x27name\x27) + \x27[]\x27;
                    newValueField.attr(\x27name\x27, newName);
                    newValueField.attr(\x27data-placeholder\x27, mauticLang[\x27chosenChooseMore\x27]);
                }

                mQuery.each(response.options, function(value, optgroup) {
                    if (typeof optgroup === \x27object\x27) {
                        var optgroupEl = mQuery(\x27<optgroup/>\x27).attr(\x27label\x27, value);
                        mQuery.each(optgroup, function(optVal, label) {
                            var option = Mautic.createOption(optVal, label);

                            if (response.optionsAttr && response.optionsAttr[optVal]) {
                                mQuery.each(response.optionsAttr[optVal], function(optAttr, optVal) {
                                    option.attr(optAttr, optVal);
                                });
                            }

                            optgroupEl.append(option)
                        });
                        newValueField.append(optgroupEl);
                    } else {
                        var option = Mautic.createOption(value, optgroup);

                        if (response.optionsAttr && response.optionsAttr[value]) {
                            mQuery.each(response.optionsAttr[value], function(optAttr, optVal) {
                                option.attr(optAttr, optVal);
                            });
                        }

                        newValueField.append(option);
                    }
                });
                newValueField.val(valueFieldAttrs[\x27value\x27]);
                valueField.replaceWith(newValueField);

                Mautic.activateChosenSelect(newValueField);
            } else {
                var newValueField = mQuery(\x27<input/>\x27)
                    .attr(\x27type\x27, \x27text\x27)
                    .attr(\x27class\x27, valueFieldAttrs[\x27class\x27])
                    .attr(\x27id\x27, valueFieldAttrs[\x27id\x27])
                    .attr(\x27name\x27, valueFieldAttrs[\x27name\x27])
                    .attr(\x27autocomplete\x27, valueFieldAttrs[\x27autocomplete\x27])
                    .attr(\x27value\x27, valueFieldAttrs[\x27value\x27]);

                if (response.disabled) {
                    newValueField.attr(\x27value\x27, \x27\x27);
                    newValueField.prop(\x27disabled\x27, true);
                }

                valueField.replaceWith(newValueField);

                if (response.fieldType == \x27date\x27 || response.fieldType == \x27datetime\x27) {
                    Mautic.activateDateTimeInputs(newValueField, response.fieldType);
                }
            }

            if (valueOnChange && typeof valueOnChange == \x27function\x27) {
                mQuery(\x27#\x27+fieldPrefix+\x27value\x27).on(\x27change\x27, function () {
                    if (typeof valueOnChangeArguments != \x27object\x27) {
                        valueOnChangeArguments = [];
                    }
                    valueOnChangeArguments.unshift(mQuery(\x27#\x27+fieldPrefix+\x27value\x27));

                    valueOnChange.apply(null, valueOnChangeArguments);
                });
            }

            if (!mQuery.isEmptyObject(response.operators)) {
                var operatorField = mQuery(\x27#\x27+fieldPrefix+\x27operator\x27);

                Mautic.destroyChosen(operatorField);

                var operatorFieldAttrs = {
                    \x27class\x27: operatorField.attr(\x27class\x27),
                    \x27id\x27: operatorField.attr(\x27id\x27),
                    \x27name\x27: operatorField.attr(\x27name\x27),
                    \x27autocomplete\x27: operatorField.attr(\x27autocomplete\x27),
                    \x27value\x27: operatorField.val()
                };

                var newOperatorField = mQuery(\x27<select/>\x27)
                    .attr(\x27class\x27, operatorFieldAttrs[\x27class\x27])
                    .attr(\x27id\x27, operatorFieldAttrs[\x27id\x27])
                    .attr(\x27name\x27, operatorFieldAttrs[\x27name\x27])
                    .attr(\x27autocomplete\x27, operatorFieldAttrs[\x27autocomplete\x27])
                    .attr(\x27value\x27, operatorFieldAttrs[\x27value\x27])
                    .attr(\x27onchange\x27, \x27Mautic.updateLeadFieldValues(this)\x27);
                mQuery.each(response.operators, function(optionVal, optionKey) {
                    newOperatorField.append(Mautic.createOption(optionKey, optionVal));
                });
                newOperatorField.val(operatorField.val());
                operatorField.replaceWith(newOperatorField);
                Mautic.activateChosenSelect(newOperatorField);
            }
        }
        Mautic.removeLabelLoadingIndicator();
    }, false, false, \"POST\");
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/6.forms.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/6.forms.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/6.forms.js");
    }
}
