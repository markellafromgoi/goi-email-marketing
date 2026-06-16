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

/* @bundles/ReportBundle/Assets/js/report.js */
class __TwigTemplate_4ce183afd0b0af9036da8062f3443502 extends Template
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
        yield "//ReportBundle
Mautic.reportOnLoad = function (container) {
    // Activate search if the container exists
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27report\x27);
    }

    // Append an index of the number of filters on the edit form
    if (mQuery(\x27div[id=report_filters]\x27).length) {
        mQuery(\x27div[id=report_filters]\x27).attr(\x27data-index\x27, Mautic.getHighestIndex(\x27report_filters\x27));
        mQuery(\x27div[id=report_tableOrder]\x27).attr(\x27data-index\x27, Mautic.getHighestIndex(\x27report_tableOrder\x27));
        mQuery(\x27div[id=report_aggregators]\x27).attr(\x27data-index\x27, Mautic.getHighestIndex(\x27report_aggregators\x27));

        if (mQuery(\x27.filter-columns\x27).length) {
            mQuery(\x27.filter-columns\x27).each(function () {
                Mautic.updateReportFilterValueInput(this, true);
                mQuery(this).on(\x27change\x27, function () {
                    Mautic.updateReportFilterValueInput(this);
                });
            });
        }
    } else {
        mQuery(\x27#report-shelves .collapse\x27).on(\x27show.bs.collapse\x27, function (e) {
            var actives = mQuery(\x27#report-shelves\x27).find(\x27.in, .collapsing\x27);
            actives.each(function (index, element) {
                mQuery(element).collapse(\x27hide\x27);
                var id = mQuery(element).attr(\x27id\x27);
                mQuery(\x27a[aria-controls=\"\x27 + id + \x27\"]\x27).addClass(\x27collapsed\x27);
            })
        })
    }
    Mautic.updateReportGlueTriggers();
    Mautic.checkSelectedGroupBy();
    Mautic.initDateRangePicker();

    var \$isScheduled = mQuery(\x27[data-report-schedule=\"isScheduled\"]\x27);
    var \$unitTypeId = mQuery(\x27[data-report-schedule=\"scheduleUnit\"]\x27);
    var \$scheduleDay = mQuery(\x27[data-report-schedule=\"scheduleDay\"]\x27);
    var \$scheduleMonthFrequency = mQuery(\x27[data-report-schedule=\"scheduleMonthFrequency\"]\x27);

    mQuery(\$isScheduled).change(function () {
        Mautic.scheduleDisplay(\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency);
    });
    mQuery(\$unitTypeId).change(function () {
        Mautic.scheduleDisplay(\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency);
    });
    mQuery(\$scheduleDay).change(function () {
        Mautic.schedulePreview(\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency);
    });
    mQuery(\$scheduleMonthFrequency).change(function () {
        Mautic.schedulePreview(\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency);
    });
    Mautic.scheduleDisplay(\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency);

    jQuery(document).ajaxComplete(function(){
        Mautic.ajaxifyForm(\x27daterange\x27);
    });
};

Mautic.scheduleDisplay = function (\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency) {
    Mautic.checkIsScheduled(\$isScheduled);

    var unitVal = mQuery(\$unitTypeId).val();
    mQuery(\x27#scheduleDay, #scheduleDay label, #scheduleMonthFrequency\x27).hide();
    if (unitVal === \x27WEEKLY\x27 || unitVal === \x27MONTHLY\x27) {
        mQuery(\x27#scheduleDay\x27).show();
    }
    if (unitVal === \x27MONTHLY\x27) {
        mQuery(\x27#scheduleMonthFrequency\x27).show();
        mQuery(\x27#scheduleDay label\x27).hide();
    } else {
        mQuery(\x27#scheduleDay label\x27).show();
    }
    if(\$isScheduled.length) {
        Mautic.schedulePreview(\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency);
    }
};

Mautic.schedulePreview = function (\$isScheduled, \$unitTypeId, \$scheduleDay, \$scheduleMonthFrequency) {
    var previewUrl = mQuery(\x27#schedule_preview_url\x27).data(\x27url\x27);
    var \$schedulePreviewData = mQuery(\x27#schedule_preview_data\x27);

    var isScheduledVal = 0;
    if (mQuery(\$isScheduled).prop(\"checked\")) { //\$isScheduled.val() does not work
        isScheduledVal = 1;
    }

    if (!isScheduledVal) {
        \$schedulePreviewData.hide();

        return;
    }
    var unitVal = mQuery(\$unitTypeId).val();
    var scheduleDayVal = mQuery(\$scheduleDay).val();
    var scheduleMonthFrequencyVal = mQuery(\$scheduleMonthFrequency).val();

    mQuery.get(
        previewUrl + \x27/\x27 + isScheduledVal + \x27/\x27 + unitVal + \x27/\x27 + scheduleDayVal + \x27/\x27 + scheduleMonthFrequencyVal,
        function( data ) {
            if (!data.html) {
                return;
            }

            mQuery(\"#schedule_preview_data_content\").html(data.html);
            \$schedulePreviewData.show();
        }
    );
};

Mautic.checkIsScheduled = function (\$isScheduled) {
    var \$scheduleForm = mQuery(\x27#schedule-container .schedule_form\x27);
    if (mQuery(\$isScheduled).prop(\"checked\")) {
        \$scheduleForm.show();
        return;
    }
    \$scheduleForm.hide();
};

/**
 * Written with inspiration from http://symfony.com/doc/current/cookbook/form/form_collections.html#allowing-new-tags-with-the-prototype
 */
Mautic.addReportRow = function (elId) {
    // Container with the prototype markup
    var prototypeHolder = mQuery(\x27div[id=\"\x27 + elId + \x27\"]\x27);

    // Fetch the index
    var index = parseInt(prototypeHolder.attr(\x27data-index\x27));
    if (!index) {
        index = 0;
    }

    index++;

    // Fetch the prototype markup
    var prototype = prototypeHolder.data(\x27prototype\x27);

    // Replace the placeholder with our index
    var output = prototype.replace(/__name__/g, index);

    // Increase the index for the next row
    prototypeHolder.attr(\x27data-index\x27, index);

    // Render the new row
    prototypeHolder.append(output);

    var newColumnId = \x27#\x27 + elId + \x27_\x27 + index + \x27_column\x27;
    if (elId == \x27report_filters\x27) {
        if (typeof Mautic.reportPrototypeFilterOptions != \x27undefined\x27) {
            // Update the column options if applicable
            mQuery(newColumnId).html(Mautic.reportPrototypeFilterOptions);
        }

        // Add `in-group` class by default
        mQuery(\x27#report_filters_\x27 + index + \x27_container\x27).addClass(\x27in-group\x27);

        mQuery(newColumnId).on(\x27change\x27, function () {
            Mautic.updateReportFilterValueInput(this);
        });
        Mautic.updateReportFilterValueInput(newColumnId);
        Mautic.updateReportGlueTriggers();
    } else if (typeof Mautic.reportPrototypeColumnOptions != \x27undefined\x27) {
        // Update the column options if applicable
        mQuery(newColumnId).html(Mautic.reportPrototypeColumnOptions.clone());
    }

    Mautic.activateChosenSelect(mQuery(\x27#\x27 + elId + \x27_\x27 + index + \x27_column\x27));
    mQuery(\"#\" + elId + \" *[data-toggle=\x27tooltip\x27]\").tooltip({html: true, container: \x27body\x27});

};

Mautic.updateReportGlueTriggers = function () {
    var filterContainer = mQuery(\x27#report_filters\x27);
    var glueEl = filterContainer.find(\x27.filter-glue\x27);

    glueEl.off(\x27change\x27);
    glueEl.on(\x27change\x27, function () {
        var \$this = mQuery(this);

        if (\$this.val() === \x27and\x27) {
            \$this.parents(\x27.panel\x27).addClass(\x27in-group\x27);
        } else {
            \$this.parents(\x27.panel\x27).removeClass(\x27in-group\x27);
        }
    });
};

Mautic.updateReportFilterValueInput = function (filterColumn, setup) {
    var definitions = (typeof Mautic.reportPrototypeFilterDefinitions != \x27undefined\x27) ? Mautic.reportPrototypeFilterDefinitions : mQuery(\x27#report_filters\x27).data(\x27filter-definitions\x27);
    var operators = (typeof Mautic.reportPrototypeFilterOperators != \x27undefined\x27) ? Mautic.reportPrototypeFilterOperators : mQuery(\x27#report_filters\x27).data(\x27filter-operators\x27);

    var newValue = mQuery(filterColumn).val();
    if (!newValue) {

        return;
    }

    var filterId = mQuery(filterColumn).attr(\x27id\x27);
    var filterType = definitions[newValue].type;

    // Get the value element
    var valueEl = mQuery(filterColumn).parent().parent().find(\x27.filter-value\x27);
    var valueVal = valueEl.val();

    var idParts = filterId.split(\"_\");
    var valueId = \x27report_filters_\x27 + idParts[2] + \x27_value\x27;
    var valueName = \x27report[filters][\x27 + idParts[2] + \x27][value]\x27;

    valueEl.data(\x27filter-type\x27, filterType);

    // Replace the condition list with operators
    var currentOperator = mQuery(\x27#report_filters_\x27 + idParts[2] + \x27_condition\x27).val();
    mQuery(\x27#report_filters_\x27 + idParts[2] + \x27_condition\x27).html(operators[newValue]);
    if (mQuery(\x27#report_filters_\x27 + idParts[2] + \x27_condition option[value=\"\x27 + currentOperator + \x27\"]\x27).length > 0) {
        mQuery(\x27#report_filters_\x27 + idParts[2] + \x27_condition\x27).val(currentOperator);
    }

    // Replace the value field appropriately
    Mautic.destroyChosen(mQuery(\x27#\x27 + valueId));

    if (filterType == \x27bool\x27 || filterType == \x27boolean\x27) {
        const yesId = valueId + \x27_1\x27;
        const noId = valueId + \x27_0\x27;
        const isYes = valueVal == \x271\x27;
        const \$template = mQuery(\x27#filterValueYesNoTemplate\x27).clone();
        const \$label = \$template.find(\x27#report_value_template_yesno_label\x27);
        const \$yesOption = \$template.find(\x27#report_value_template_yesno_1\x27);
        const \$noOption = \$template.find(\x27#report_value_template_yesno_0\x27);

        \$template.removeAttr(\x27id\x27).addClass(\x27toggle-container\x27);
        \$yesOption.attr(\x27name\x27, valueName)
            .attr(\x27id\x27, yesId);
        \$noOption.attr(\x27name\x27, valueName)
            .attr(\x27id\x27, noId);
        \$label.attr(\x27id\x27, valueId + \x27_bool-label\x27)
            .attr(\x27data-yes-id\x27, yesId)
            .attr(\x27data-no-id\x27, noId);

        if (mQuery(valueEl).is(\x27:radio\x27)) {
            mQuery(valueEl).closest(\x27.toggle-container\x27).replaceWith(\$template);
        } else {
            mQuery(valueEl).replaceWith(\$template);
        }

        if (!isYes) {
            Mautic.toggleYesNo(\$label);
        }
    } else if (mQuery(valueEl).attr(\x27type\x27) != \x27text\x27) {
        var newValueEl = mQuery(\x27<input type=\"text\" />\x27).attr({
            id: valueId,
            name: valueName,
            \x27class\x27: \"form-control filter-value\"
        });

        var replaceMe = (mQuery(valueEl).attr(\x27type\x27) == \x27radio\x27) ? mQuery(valueEl).parent().parent() : mQuery(valueEl);
        replaceMe.replaceWith(newValueEl);
    }

    if ((filterType == \x27multiselect\x27 || filterType == \x27select\x27) && typeof definitions[newValue].list != \x27undefined\x27) {
        // Activate a chosen
        var currentValue = mQuery(valueEl).val();

        var attr = {
            id: valueId,
            name: valueName,
            \"class\": \x27form-control filter-value\x27,
        };

        if (filterType == \x27multiselect\x27) {
            attr.name += \x27[]\x27;
            attr.multiple = true;
            currentValue = (typeof currentValue !== \x27undefined\x27) ? currentValue.split(\",\") : null;
        }

        var newSelect = mQuery(\x27<select />\x27, attr);

        mQuery.each(definitions[newValue].list, function (value, label) {
            var newOption = mQuery(\x27<option />\x27)
                .val(value)
                .html(label);

            if (value == currentValue && filterType != \x27multiselect\x27) {
                newOption.prop(\x27selected\x27, true);
            }

            newOption.appendTo(newSelect);
        });
        if (filterType == \x27multiselect\x27) {
            newSelect.val(currentValue);
        }
        mQuery(valueEl).replaceWith(newSelect);

        Mautic.activateChosenSelect(newSelect);
    }

    const dateTypes = [\x27datetime\x27, \x27date\x27, \x27time\x27];
    const stringComparisonOperators = [\x27like\x27, \x27notLike\x27, \x27startsWith\x27, \x27endsWith\x27, \x27contains\x27];

    if (dateTypes.includes(filterType)) {
        Mautic.activateDateTimeInputs(\x27#\x27 + valueId, filterType);
    } else if (mQuery(\x27#\x27 + valueId).hasClass(\x27calendar-activated\x27)) {
        mQuery(\x27#\x27 + valueId).datetimepicker(\x27destroy\x27);
    }

    if (dateTypes.includes(filterType)) {
        const inputElement = mQuery(\x27#\x27 + valueId);
        if (inputElement.data(\x27utc-tooltip-initialized\x27)) {
            return;
        }

        inputElement.attr(\x27data-bs-toggle\x27, \x27tooltip\x27)
            .attr(\x27data-bs-placement\x27, \x27bottom\x27)
            .attr(\x27title\x27, \x27...\x27) // Set a placeholder title, to be replaced later
            .tooltip({ trigger: \x27manual\x27 });

        inputElement.on(\x27focus\x27, function () {
            const currentOperator = mQuery(\x27#report_filters_\x27 + idParts[2] + \x27_condition\x27).val();
            const currentFilterType = mQuery(this).data(\x27filter-type\x27);
            let message = null;
            if (dateTypes.includes(currentFilterType)) {
                if (stringComparisonOperators.includes(currentOperator)) {
                    message = Mautic.translate(\x27mautic.report.filter.string_comparison_utc_tooltip\x27);
                } else {
                    message = Mautic.translate(\x27mautic.report.filter.date_comparison_timezone_tooltip\x27);
                }
                mQuery(this).attr(\x27title\x27, message).tooltip(\x27fixTitle\x27).tooltip(\x27show\x27);
            }
        }).on(\x27blur\x27, function () {
            mQuery(this).tooltip(\x27hide\x27);
        });

        inputElement.data(\x27utc-tooltip-initialized\x27, true);
    }
};

Mautic.removeReportRow = function (container) {
    mQuery(\"#\" + container + \" *[data-toggle=\x27tooltip\x27]\").tooltip(\x27destroy\x27);
    mQuery(\x27#\x27 + container).remove();
};

Mautic.updateReportSourceData = function (context) {
    Mautic.activateLabelLoadingIndicator(\x27report_source\x27);
    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \x27post\x27,
        data: \"action=report:getSourceData&context=\" + context,
        success: function (response) {
            mQuery(\x27#report_columns\x27).html(response.columns);
            mQuery(\x27#report_columns\x27).multiSelect(\x27refresh\x27);

            mQuery(\x27#report_groupBy\x27).html(response.columns);
            mQuery(\x27#report_groupBy\x27).multiSelect(\x27refresh\x27);

            // Remove any filters, they\x27re no longer valid with different column lists
            mQuery(\x27#report_filters\x27).find(\x27div\x27).remove().end();

            // Reset index
            mQuery(\x27#report_filters\x27).data(\x27index\x27, 0);

            // Update columns
            Mautic.reportPrototypeColumnOptions = mQuery(response.columns);

            // Remove order
            mQuery(\x27#report_tableOrder\x27).find(\x27div\x27).remove().end();

            // Reset index
            mQuery(\x27#report_tableOrder\x27).data(\x27index\x27, 0);
            mQuery(\x27#report_aggregators\x27).find(\x27div\x27).remove().end();
            // Reset index
            mQuery(\x27#report_aggregators\x27).data(\x27index\x27, 0);

            // Update filter list
            Mautic.reportPrototypeFilterDefinitions = response.filterDefinitions;
            Mautic.reportPrototypeFilterOptions = response.filters;
            Mautic.reportPrototypeFilterOperators = response.filterOperators;

            mQuery(\x27#report_graphs\x27).html(response.graphs);
            mQuery(\x27#report_graphs\x27).multiSelect(\x27refresh\x27);

            if (!response.graphs) {
                mQuery(\x27#graphs-container\x27).addClass(\x27hide\x27);
                mQuery(\x27#graphs-tab\x27).addClass(\x27hide\x27);
            } else {
                mQuery(\x27#graphs-container\x27).removeClass(\x27hide\x27);
                mQuery(\x27#graphs-tab\x27).removeClass(\x27hide\x27);
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function () {
            Mautic.removeLabelLoadingIndicator();
        }
    });
};

Mautic.checkReportCondition = function (selector) {
    var option = mQuery(\x27#\x27 + selector + \x27 option:selected\x27).val();
    var valueInput = selector.replace(\x27condition\x27, \x27value\x27);

    // Disable the value input if the condition is empty or notEmpty
    if (option == \x27empty\x27 || option == \x27notEmpty\x27) {
        mQuery(\x27#\x27 + valueInput).prop(\x27disabled\x27, true).trigger(\x27chosen:updated\x27);
    } else {
        mQuery(\x27#\x27 + valueInput).prop(\x27disabled\x27, false).trigger(\x27chosen:updated\x27);
    }
};

Mautic.checkSelectedGroupBy = function () {
    var selectedOption = mQuery(\"select[name=\x27report[groupBy][]\x27] option:selected\").length;
    var existingAggregators = mQuery(\"select[name*=\x27report[aggregators]\x27]\");
    if (selectedOption > 0) {
        mQuery(\x27#aggregators-button\x27).prop(\x27disabled\x27, false);
    } else {
        existingAggregators.each(function() {
            var containerId = mQuery(this).attr(\x27id\x27).replace(\x27_column\x27, \x27\x27);
            Mautic.removeReportRow(containerId + \x27_container\x27);
        });
        mQuery(\x27#aggregators-button\x27).prop(\x27disabled\x27, true);
    }
};

Mautic.getHighestIndex = function (selector) {
    var highestIndex = 1;
    var selectorChildren = mQuery(\x27#\x27 + selector + \x27 > div\x27);

    selectorChildren.each(function() {
        var index = parseInt(mQuery(this).attr(\x27id\x27).split(\x27_\x27)[2]);
        highestIndex = (index > highestIndex) ? index : highestIndex;
    });

    return parseInt(highestIndex);
};

Mautic.cloneReportRow = function (containerId) {
    // Get the existing filter container
    const container = mQuery(`#\${containerId}`);

    // Extract values from the existing filter
    const glue = container.find(\x27.filter-glue\x27).val();
    const column = container.find(\x27.filter-columns\x27).val();
    const value = container.find(\x27.filter-value:checked, .filter-value\x27).val();
    const dynamic = container.find(\x27[name*=\"[dynamic]\"]:checked\x27).val();

    // Add a new filter row using the existing add function
    Mautic.addReportRow(\x27report_filters\x27);

    // Get the new container by finding the last filter container
    const newContainer = mQuery(\x27#report_filters\x27).find(\x27> .panel.in-group\x27).last();

    // Set the \x27glue\x27 and \x27column\x27 values
    newContainer.find(\x27.filter-glue\x27).val(glue);
    const columnSelect = newContainer.find(\x27.filter-columns\x27).val(column).trigger(\x27change\x27);

    // Initialize Chosen when the select field is ready
    const initializeChosenWhenReady = (selectElement) => {
        if (selectElement.find(\x27option\x27).length > 0) {
            Mautic.destroyChosen(selectElement);
            Mautic.activateChosenSelect(selectElement);
        } else {
            setTimeout(() => initializeChosenWhenReady(selectElement), 200);
        }
    };
    initializeChosenWhenReady(columnSelect);

    // Set the \x27value\x27 field
    const newValueInput = newContainer.find(\x27.filter-value\x27);
    if (newValueInput.is(\x27select\x27)) {
        newValueInput.val(value);
        initializeChosenWhenReady(newValueInput);
    } else {
        newValueInput.val(value).prop(\x27checked\x27, true).parent().addClass(\x27active\x27);
    }

    // Set the dynamic option correctly using the toggle element
    const dynamicLabel = newContainer.find(\x27.toggle__label\x27);
    if ((dynamic === \x271\x27 && dynamicLabel.attr(\x27aria-checked\x27) !== \x27true\x27) || (dynamic === \x270\x27 && dynamicLabel.attr(\x27aria-checked\x27) !== \x27false\x27)) {
        dynamicLabel.trigger(\x27click\x27);
    }

    // Reinitialize tooltips
    newContainer.find(\"*[data-toggle=\x27tooltip\x27]\").tooltip({ html: true, container: \x27body\x27 });
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ReportBundle/Assets/js/report.js";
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
        return new Source("", "@bundles/ReportBundle/Assets/js/report.js", "/var/www/html/mautic/app/bundles/ReportBundle/Assets/js/report.js");
    }
}
