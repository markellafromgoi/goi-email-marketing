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

/* @bundles/EmailBundle/Assets/js/email.js */
class __TwigTemplate_1d94b9096d63f3e96948ebe35eb8c0bd extends Template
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
        yield "/** EmailBundle **/
Mautic.emailOnLoad = function (container, response) {
    Mautic.internalDynamicContentItemCreateListeners = [];
    Mautic.internalDynamicContentFilterCreateListeners = [];

    if (mQuery(\x27#emailform_plainText\x27).length) {
        // @todo initiate the token dropdown
        var plaintext = mQuery(\x27#emailform_plainText\x27);

        Mautic.initAtWho(plaintext, plaintext.attr(\x27data-token-callback\x27));
        Mautic.initSelectTheme(mQuery(\x27#emailform_template\x27));
        Mautic.initEmailDynamicContent();

        Mautic.prepareVersioning(
            function (content) {
                console.log(\x27undo\x27);
            },
            function (content) {
                console.log(\x27redo\x27);
            }
        );

        // Open the builder directly when saved from the builder
        if (response && response.inBuilder) {
            Mautic.isInBuilder = true;
            Mautic.launchBuilder(\x27emailform\x27);
            Mautic.processBuilderErrors(response);
        }
    } else if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27email\x27);
    }

    if (mQuery(\x27table.email-list\x27).length) {
        var ids = [];
        mQuery(\x27td.col-stats\x27).each(function () {
            var id = mQuery(this).attr(\x27data-stats\x27);
            ids.push(id);
        });

        // Get all stats numbers in batches of 10
        while (ids.length > 0) {
            let batchIds = ids.splice(0, 1);
            Mautic.ajaxActionRequest(
                \x27email:getEmailCountStats\x27,
                {ids: batchIds},
                function (response) {
                    if (response.success && response.stats) {
                        for (var i = 0; i < response.stats.length; i++) {
                            var stat = response.stats[i];
                            if (mQuery(\x27#sent-count-\x27 + stat.id).length) {
                                if (stat.pending) {
                                    mQuery(\x27#pending-\x27 + stat.id + \x27 > a\x27).html(stat.pending);
                                    mQuery(\x27#pending-\x27 + stat.id).removeClass(\x27hide\x27);
                                }

                                if (stat.queued) {
                                    mQuery(\x27#queued-\x27 + stat.id + \x27 > a\x27).html(stat.queued);
                                    mQuery(\x27#queued-\x27 + stat.id).removeClass(\x27hide\x27);
                                }

                                mQuery(\x27#sent-count-\x27 + stat.id + \x27 > a\x27).html(stat.sentCount);
                                mQuery(\x27#read-count-\x27 + stat.id + \x27 > a\x27).html(stat.readCount);
                                mQuery(\x27#read-percent-\x27 + stat.id + \x27 > a\x27).html(stat.readPercent);
                            }
                        }
                    }
                },
                false,
                true,
                \"GET\"
            );
        }
    }

    if (mQuery(\x27#emailGraphStats\x27).length) {
        // Email detail graph - loaded via AJAX not to block loading a whole page
        var graphUrl = mQuery(\x27#emailGraphStats\x27).attr(\x27data-graph-url\x27);
        mQuery(\"#emailGraphStats\").load(graphUrl, function () {
            Mautic.renderCharts();
            Mautic.initDateRangePicker(\x27#emailGraphStats #daterange_date_from\x27, \x27#emailGraphStats #daterange_date_to\x27);
        });
    }

    var \$loadDeliveredElements = mQuery(\x27[data-email-stat-delivered-for]\x27);
    if (\$loadDeliveredElements.length) {
        \$loadDeliveredElements.each(function(i, el) {
           Mautic.loadEmailDeliveredStat(mQuery(el));
        });
    }

    var \$loadEmailUsage = mQuery(\x27[data-fetch-email-usages]\x27);
    if (\$loadEmailUsage.length) {
        \$loadEmailUsage.each(function(i, el) {
           Mautic.loadEmailUsages(mQuery(el));
        });
    }

    Mautic.initMailerIsOwnerGlobalCheck();
};

Mautic.emailOnUnload = function(id) {
    if (id === \x27#app-content\x27) {
        delete Mautic.listCompareChart;
    }

    if (typeof Mautic.ajaxActionXhrQueue !== \x27undefined\x27) {
        delete Mautic.ajaxActionXhrQueue[\x27email:getEmailCountStats\x27];
    }
};

Mautic.insertEmailBuilderToken = function(editorId, token) {
    var editor = Mautic.getEmailBuilderEditorInstances();
    editor[instance].insertText(token);
};

Mautic.getEmailAbTestWinnerForm = function(abKey) {
    if (abKey && mQuery(abKey).val() && mQuery(abKey).closest(\x27.form-group\x27).hasClass(\x27has-error\x27)) {
        mQuery(abKey).closest(\x27.form-group\x27).removeClass(\x27has-error\x27);
        if (mQuery(abKey).next().hasClass(\x27help-block\x27)) {
            mQuery(abKey).next().remove();
        }
    }

    Mautic.activateLabelLoadingIndicator(\x27emailform_variantSettings_winnerCriteria\x27);
    var emailId = mQuery(\x27#emailform_sessionId\x27).val();

    var query = \"action=email:getAbTestForm&abKey=\" + mQuery(abKey).val() + \"&emailId=\" + emailId;

    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: query,
        dataType: \"json\",
        success: function (response) {
            if (typeof response.html != \x27undefined\x27) {
                if (mQuery(\x27#emailform_variantSettings_properties\x27).length) {
                    mQuery(\x27#emailform_variantSettings_properties\x27).replaceWith(response.html);
                } else {
                    mQuery(\x27#emailform_variantSettings\x27).append(response.html);
                }

                if (response.html != \x27\x27) {
                    Mautic.onPageLoad(\x27#emailform_variantSettings_properties\x27, response);
                }
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function() {
            Mautic.removeLabelLoadingIndicator();
        }
    });
};

Mautic.submitSendForm = function () {
    Mautic.dismissConfirmation();
    mQuery(\x27.btn-send\x27).prop(\x27disabled\x27, true);
    mQuery(\x27form[name=\\\x27batch_send\\\x27]\x27).submit();
};

Mautic.emailSendOnLoad = function (container, response) {
    if (mQuery(\x27.email-send-progress\x27).length) {
        if (!mQuery(\x27#emailSendProgress\x27).length) {
            Mautic.clearModeratedInterval(\x27emailSendProgress\x27);
        } else {
            Mautic.setModeratedInterval(\x27emailSendProgress\x27, \x27sendEmailBatch\x27, 2000);
        }
    }
};

Mautic.emailSendOnUnload = function () {
    if (mQuery(\x27.email-send-progress\x27).length) {
        Mautic.clearModeratedInterval(\x27emailSendProgress\x27);
        if (typeof Mautic.sendEmailBatchXhr != \x27undefined\x27) {
            Mautic.sendEmailBatchXhr.abort();
            delete Mautic.sendEmailBatchXhr;
        }
    }
};

Mautic.sendEmailBatch = function () {
    var data = \x27id=\x27 + mQuery(\x27.progress-bar-send\x27).data(\x27email\x27) + \x27&pending=\x27 + mQuery(\x27.progress-bar-send\x27).attr(\x27aria-valuemax\x27) + \x27&batchlimit=\x27 + mQuery(\x27.progress-bar-send\x27).data(\x27batchlimit\x27);
    Mautic.sendEmailBatchXhr = Mautic.ajaxActionRequest(\x27email:sendBatch\x27, data, function (response) {
        if (response.progress) {
            if (response.progress[0] > 0) {
                mQuery(\x27.imported-count\x27).html(response.progress[0]);
                mQuery(\x27.progress-bar-send\x27).attr(\x27aria-valuenow\x27, response.progress[0]).css(\x27width\x27, response.percent + \x27%\x27);
                mQuery(\x27.progress-bar-send span.sr-only\x27).html(response.percent + \x27%\x27);
            }

            if (response.progress[0] >= response.progress[1]) {
                Mautic.clearModeratedInterval(\x27emailSendProgress\x27);

                setTimeout(function () {
                    mQuery.ajax({
                        type: \x27POST\x27,
                        showLoadingBar: false,
                        url: window.location,
                        data: \x27complete=1\x27,
                        success: function (response) {

                            if (response.newContent) {
                                // It\x27s done so pass to process page
                                Mautic.processPageContent(response);
                            }
                        }
                    });
                }, 1000);
            }
        }

        Mautic.moderatedIntervalCallbackIsComplete(\x27emailSendProgress\x27);
    });
};

Mautic.autoGeneratePlaintext = function() {
    mQuery(\x27.plaintext-spinner\x27).removeClass(\x27hide\x27);

    Mautic.ajaxActionRequest(
        \x27email:generatePlaintText\x27,
        {
            id: mQuery(\x27#emailform_sessionId\x27).val(),
            custom: mQuery(\x27#emailform_customHtml\x27).val()
        },
        function (response) {
            mQuery(\x27#emailform_plainText\x27).val(response.text);
            mQuery(\x27.plaintext-spinner\x27).addClass(\x27hide\x27);
        }
    );
};

Mautic.selectEmailType = function(emailType) {
    if (emailType == \x27list\x27) {
        mQuery(\x27#leadList\x27).removeClass(\x27hide\x27);
        mQuery(\x27#segmentTranslationParent\x27).removeClass(\x27hide\x27);
        mQuery(\x27#templateTranslationParent\x27).addClass(\x27hide\x27);
        mQuery(\x27.page-header h3\x27).text(mauticLang.newListEmail);
        // Hide scheduling options for Segment Email
        mQuery(\x27#scheduleOptions\x27).addClass(\x27hide\x27);
    } else {
        mQuery(\x27#segmentTranslationParent\x27).addClass(\x27hide\x27);
        mQuery(\x27#templateTranslationParent\x27).removeClass(\x27hide\x27);
        mQuery(\x27#leadList\x27).addClass(\x27hide\x27);
        mQuery(\x27.page-header h3\x27).text(mauticLang.newTemplateEmail);
    }

    mQuery(\x27#emailform_emailType\x27).val(emailType);

    mQuery(\x27body\x27).removeClass(\x27noscroll\x27);

    mQuery(\x27.email-type-modal\x27).remove();
    mQuery(\x27.email-type-modal-backdrop\x27).remove();
};

Mautic.getTotalAttachmentSize = function() {
    var assets = mQuery(\x27#emailform_assetAttachments\x27).val();
    if (assets) {
        assets = {
            \x27assets\x27: assets
        };
        Mautic.ajaxActionRequest(\x27email:getAttachmentsSize\x27, assets, function(response) {
            mQuery(\x27#attachment-size\x27).text(response.size);
        }, false, false, \"GET\");
    } else {
        mQuery(\x27#attachment-size\x27).text(\x270\x27);
    }
};

Mautic.standardEmailUrl = function(options) {
    if (options && options.windowUrl && options.origin) {
        var url = options.windowUrl;
        var editEmailKey = \x27/emails/edit/emailId\x27;
        var previewEmailKey = \x27/email/preview/emailId\x27;
        if (url.indexOf(editEmailKey) > -1 ||
            url.indexOf(previewEmailKey) > -1) {
            options.windowUrl = url.replace(\x27emailId\x27, mQuery(options.origin).val());
        }
    }

    return options;
};

/**
 * Enables/Disables email preview and edit. Can be triggered from campaign or form actions
 * @param opener
 * @param origin
 */
Mautic.disabledEmailAction = function(opener, origin) {
    if (typeof opener == \x27undefined\x27) {
        opener = window;
    }
    var email = opener.mQuery(origin);
    if (email.length == 0) return;
    var emailId = email.val();
    var disabled = emailId === \x27\x27 || emailId === null;

    opener.mQuery(\x27[id\$=_editEmailButton]\x27).prop(\x27disabled\x27, disabled);
    opener.mQuery(\x27[id\$=_previewEmailButton]\x27).prop(\x27disabled\x27, disabled);
};

Mautic.initEmailDynamicContent = function() {
    if (mQuery(\x27#dynamic-content-container\x27).length) {
        mQuery(\x27#emailFilters .remove-selected\x27).each( function (index, el) {
            mQuery(el).on(\x27click\x27, function () {
                mQuery(this).closest(\x27.panel\x27).animate(
                    {\x27opacity\x27: 0},
                    \x27fast\x27,
                    function () {
                        mQuery(this).remove();
                    }
                );

                if (!mQuery(\x27#emailFilters li:not(.placeholder)\x27).length) {
                    mQuery(\x27#emailFilters li.placeholder\x27).removeClass(\x27hide\x27);
                } else {
                    mQuery(\x27#emailFilters li.placeholder\x27).addClass(\x27hide\x27);
                }
            });
        });

        mQuery(\x27#addNewDynamicContent\x27).on(\x27click\x27, function (e) {
            e.preventDefault();

            Mautic.createNewDynamicContentItem();
        });

        Mautic.initDynamicContentItem();
    }
};

Mautic.createNewDynamicContentItem = function(jQueryVariant) {
    // To support the parent.mQuery from the builder
    var mQuery = (typeof jQueryVariant != \x27undefined\x27) ? jQueryVariant : window.mQuery;

    var tabHolder               = mQuery(\x27#dynamicContentTabs\x27);
    var filterHolder            = mQuery(\x27#dynamicContentContainer\x27);
    var dynamicContentPrototype = mQuery(\x27#dynamicContentPrototype\x27).data(\x27prototype\x27);
    var dynamicContentIndex     = tabHolder.find(\x27li\x27).length - 1;
    while (mQuery(\x27#emailform_dynamicContent_\x27 + dynamicContentIndex).length > 0) {
        dynamicContentIndex++; // prevent duplicate ids
    }
    var tabId                   = \x27#emailform_dynamicContent_\x27 + dynamicContentIndex;
    var tokenName               = \x27Dynamic Content \x27 + (dynamicContentIndex + 1);
    var newForm                 = dynamicContentPrototype.replace(/__name__/g, dynamicContentIndex);
    var newTab                  = mQuery(\x27<li><a role=\"tab\" data-toggle=\"tab\" href=\"\x27 + tabId + \x27\">\x27 + tokenName + \x27</a></li>\x27);

    tabHolder.append(newTab);
    filterHolder.append(newForm);

    var itemContainer = mQuery(tabId);
    var textarea      = itemContainer.find(\x27.editor\x27);
    var firstInput    = itemContainer.find(\x27input[type=\"text\"]\x27).first();

    if (Mautic.internalDynamicContentItemCreateListeners) {
        Mautic.internalDynamicContentItemCreateListeners.forEach(function(callback) {
            callback(textarea);
        });
    }

    tabHolder.find(\x27i\x27).first().removeClass(\x27ri-loader-3-line ri-spin\x27).addClass(\x27ri-add-line text-success\x27);
    newTab.find(\x27a\x27).tab(\x27show\x27);

    firstInput.focus();

    Mautic.updateDynamicContentDropdown();

    Mautic.initDynamicContentItem(tabId, mQuery, tokenName);

    return tabId;
};

Mautic.dynamicContentAddNewItemListener = function(callback) {
    Mautic.internalDynamicContentItemCreateListeners.push(callback);
}

Mautic.createNewDynamicContentFilter = function(el, jQueryVariant) {
    // To support the parent.mQuery from the builder
    var mQuery = (typeof jQueryVariant != \x27undefined\x27) ? jQueryVariant : window.mQuery;

    var \$this                = mQuery(el);
    var parentElement        = \$this.parents(\x27.panel\x27);
    var tabHolder            = parentElement.find(\x27.nav\x27);
    var filterHolder         = parentElement.find(\x27.tab-content\x27);
    var filterBlockPrototype = mQuery(\x27#filterBlockPrototype\x27);
    var filterIndex          = filterHolder.find(\x27.tab-pane\x27).length - 1;
    var dynamicContentIndex  = \$this.parents(\x27.tab-pane\x27).attr(\x27id\x27).match(/\\d+\$/)[0];

    var filterPrototype   = filterBlockPrototype.data(\x27prototype\x27);
    var filterContainerId = \x27#emailform_dynamicContent_\x27 + dynamicContentIndex + \x27_filters_\x27 + filterIndex ;
    // prevent duplicate ids
    while (mQuery(filterContainerId).length > 0) {
        filterIndex++;
        filterContainerId = \x27#emailform_dynamicContent_\x27 + dynamicContentIndex + \x27_filters_\x27 + filterIndex ;
    }
    var newTab            = mQuery(\x27<li><a role=\"tab\" data-toggle=\"tab\" href=\"\x27 + filterContainerId + \x27\">Variation \x27 + (filterIndex + 1) + \x27</a></li>\x27);
    var newForm           = filterPrototype.replace(/__name__/g, filterIndex)
        .replace(/dynamicContent_0_filters/g, \x27dynamicContent_\x27 + dynamicContentIndex + \x27_filters\x27)
        .replace(/dynamicContent]\\[0]\\[filters/g, \x27dynamicContent][\x27 + dynamicContentIndex + \x27][filters\x27);

    tabHolder.append(newTab);
    filterHolder.append(newForm);

    var filterContainer  = mQuery(filterContainerId);
    var availableFilters = filterContainer.find(\x27select[data-mautic=\"available_filters\"]\x27);
    var altTextarea      = filterContainer.find(\x27.editor\x27);
    var removeButton     = filterContainer.find(\x27.remove-item\x27);

    Mautic.activateChosenSelect(availableFilters, false, mQuery);

    availableFilters.on(\x27change\x27, function() {
        var \$this = mQuery(this);

        if (\$this.val()) {
            Mautic.addDynamicContentFilter(\$this.val(), mQuery);
            \$this.val(\x27\x27);
            \$this.trigger(\x27chosen:updated\x27);
        }
    });

    if (Mautic.internalDynamicContentFilterCreateListeners) {
        Mautic.internalDynamicContentFilterCreateListeners.forEach(function(callback) {
            callback(altTextarea);
        });
    }

    Mautic.initRemoveEvents(removeButton, mQuery);

    newTab.find(\x27a\x27).tab(\x27show\x27);

    return filterContainerId;
};

Mautic.dynamicContentAddNewFilterListener = function(callback) {
    Mautic.internalDynamicContentFilterCreateListeners.push(callback);
}

Mautic.initDynamicContentItem = function (tabId, jQueryVariant, tokenName) {
    // To support the parent.mQuery from the builder
    var mQuery = (typeof jQueryVariant != \x27undefined\x27) ? jQueryVariant : window.mQuery;

    var \$el = mQuery(\x27#dynamic-content-container\x27);
    if (\$el.length === 0){
        mQuery = parent.mQuery;
        \$el = mQuery(\x27#dynamic-content-container\x27);
    }

    if (tabId || typeof tabId != \"undefined\") {
        \$el = mQuery(tabId);
    }

    // add a click event listener for adding a new dynamic content variant
    \$el.find(\x27.addNewDynamicContentFilter\x27).on(\x27click\x27, function (e) {
        e.preventDefault();

        Mautic.createNewDynamicContentFilter(this);
    });

    if (typeof tokenName != \x27undefined\x27) {
        \$el.find(\x27.dynamic-content-token-name\x27).val(tokenName);
    }

    if (\$el.find(\x27.dynamic-content-token-name\x27).val() === \x27\x27) {
        var dynamicContent = \$el.attr(\x27id\x27).match(/\\d+\$/);
        if (dynamicContent) {
            var dynamicContentIndex  = dynamicContent[0];
            \$el.find(\x27.dynamic-content-token-name\x27).val(\x27Dynamic Content \x27 + dynamicContentIndex);
        }
    }

    Mautic.initRemoveEvents(\$el.find(\x27button.remove-selected\x27), mQuery);

    \$el.find(\x27select[data-mautic=\"available_filters\"]\x27).on(\x27change\x27, function() {
        var \$this = mQuery(this);

        if (\$this.val()) {
            Mautic.addDynamicContentFilter(\$this.val(), mQuery);
            \$this.val(\x27\x27);
            \$this.trigger(\x27chosen:updated\x27);
        }
    });

    Mautic.initRemoveEvents(\$el.find(\x27.remove-item\x27), mQuery);
};

Mautic.updateDynamicContentDropdown = function () {
    var options = [];

    mQuery(\x27#dynamicContentTabs\x27).find(\x27a[data-toggle=\"tab\"]\x27).each(function () {
        var prototype       = \x27<li><a class=\"fr-command\" data-cmd=\"dynamicContent\" data-param1=\"__tokenName__\">__tokenName__</a></li>\x27;
        var newOption       = prototype.replace(/__tokenName__/g, mQuery(this).text());

        options.push(newOption);
    });

    mQuery(\x27button[data-cmd=\"dynamicContent\"]\x27).next().find(\x27ul\x27).html(options.join(\x27\x27));
};

Mautic.initMailerIsOwnerGlobalCheck = function() {
    let radioSelector = \x27.mailer-is-owner-local\x27;
    Mautic.toggleMailerIsOwnerWarningMessage(radioSelector);
    mQuery(radioSelector).on(\x27change\x27, function() {
        Mautic.toggleMailerIsOwnerWarningMessage(radioSelector);
    });
}

Mautic.toggleMailerIsOwnerWarningMessage = function(radioSelector) {
    let checkedRadio = mQuery(radioSelector+\x27:checked\x27);
    let globalMailerIsOwnerValue = checkedRadio.attr(\x27data-global-mailer-is-onwer\x27) ? \x271\x27 : \x270\x27;
    let warningMessageId = \x27mailer-is-owner-waring\x27;

    mQuery(\x27#\x27+warningMessageId).remove();

    if (checkedRadio.val() !== globalMailerIsOwnerValue) {
        let warning = mQuery(\x27<div/>\x27);
        warning.attr(\x27id\x27, warningMessageId);
        warning.html(checkedRadio.attr(\x27data-warning\x27));
        warning.addClass(\x27alert alert-warning mt-md\x27);
        checkedRadio.closest(\x27.form-group\x27).append(warning);
    }
}

Mautic.initRemoveEvents = function (elements, jQueryVariant) {
    var mQuery = (typeof jQueryVariant != \x27undefined\x27) ? jQueryVariant : window.mQuery;
    if (elements.hasClass(\x27remove-selected\x27)) {
        elements.on(\x27click\x27, function() {
            mQuery(this).closest(\x27.panel\x27).animate(
                {\x27opacity\x27: 0},
                \x27fast\x27,
                function () {
                    mQuery(this).remove();
                }
            );
        });
    } else {
        elements.on(\x27click\x27, function (e) {
            e.preventDefault();
            var \$this         = mQuery(this);
            var parentElement = \$this.parents(\x27.tab-pane.dynamic-content\x27);

            if (\$this.hasClass(\x27remove-filter\x27)) {
                parentElement = \$this.parents(\x27.tab-pane.dynamic-content-filter\x27);
            }

            var tabLink      = mQuery(\x27a[href=\"#\x27 + parentElement.attr(\x27id\x27) + \x27\"]\x27).parent();
            var tabContainer = tabLink.parent();

            parentElement.remove();
            tabLink.remove();
            // if tabContainer is for variants, show the first one, if it is the DEC vertical list, show the second one
            if (tabContainer.hasClass(\x27tabs-left\x27) || \$this.hasClass(\x27remove-filter\x27)) {
                tabContainer.find(\x27li\x27).first().next().find(\x27a\x27).tab(\x27show\x27);
            } else {
                tabContainer.find(\x27li\x27).first().find(\x27a\x27).tab(\x27show\x27);
            }

            Mautic.updateDynamicContentDropdown();
        });
    }
};

Mautic.addDynamicContentFilter = function (selectedFilter, jQueryVariant) {
    var mQuery = (typeof jQueryVariant != \x27undefined\x27) ? jQueryVariant : window.mQuery;

    var dynamicContentItems  = mQuery(\x27.tab-pane.dynamic-content\x27);
    var activeDynamicContent = dynamicContentItems.filter(\x27:visible\x27);
    var dynamicContentIndex  = activeDynamicContent.attr(\x27id\x27).match(/\\d+\$/)[0]; //dynamicContentItems.index(activeDynamicContent);

    var dynamicContentFilterContainers      = activeDynamicContent.find(\x27div[data-filter-container]\x27);
    var activeDynamicContentFilterContainer = dynamicContentFilterContainers.filter(\x27:visible\x27);
    var dynamicContentFilterIndex           = dynamicContentFilterContainers.index(activeDynamicContentFilterContainer);

    var selectedOption  = mQuery(\x27option[data-mautic=\"available_\x27 + selectedFilter + \x27\"]\x27).first();
    var label           = selectedOption.text();

    // create a new filter
    var filterNum   = activeDynamicContentFilterContainer.children(\x27.panel\x27).length;
    var prototype   = mQuery(\x27#filterSelectPrototype\x27).data(\x27prototype\x27);
    var fieldObject = selectedOption.data(\x27field-object\x27);
    var fieldType   = selectedOption.data(\x27field-type\x27);
    var isSpecial   = (mQuery.inArray(fieldType, [\x27leadlist\x27, \x27assets\x27, \x27lead_email_received\x27, \x27tags\x27, \x27multiselect\x27, \x27boolean\x27, \x27select\x27, \x27country\x27, \x27timezone\x27, \x27region\x27, \x27stage\x27, \x27locale\x27]) != -1);

    // Update the prototype settings
    prototype = prototype.replace(/__name__/g, filterNum)
        .replace(/__label__/g, label)
        .replace(/dynamicContent_0_filters/g, \x27dynamicContent_\x27 + dynamicContentIndex + \x27_filters\x27)
        .replace(/dynamicContent]\\[0]\\[filters/g, \x27dynamicContent][\x27 + dynamicContentIndex + \x27][filters\x27)
        .replace(/filters_0_filters/g, \x27filters_\x27 + dynamicContentFilterIndex + \x27_filters\x27)
        .replace(/filters]\\[0]\\[filters/g, \x27filters][\x27 + dynamicContentFilterIndex + \x27][filters\x27);

    if (filterNum === 0) {
        prototype = prototype.replace(/in-group/g, \x27\x27);
    }

    // Convert to DOM
    prototype = mQuery(prototype);

    if (fieldObject == \x27company\x27) {
        prototype.find(\x27.object-icon\x27).removeClass(\x27ri-user-6-fill\x27).addClass(\x27ri-building-2-line\x27);
    } else {
        prototype.find(\x27.object-icon\x27).removeClass(\x27ri-building-2-line\x27).addClass(\x27ri-user-6-fill\x27);
    }

    var filterBase  = \"emailform[dynamicContent][\" + dynamicContentIndex + \"][filters][\" + dynamicContentFilterIndex + \"][filters][\" + filterNum + \"]\";
    var filterIdBase = \"emailform_dynamicContent_\" + dynamicContentIndex + \"_filters_\" + dynamicContentFilterIndex + \"_filters_\" + filterNum;

    if (isSpecial) {
        var templateField = fieldType;
        if (fieldType == \x27boolean\x27 || fieldType == \x27multiselect\x27 || fieldType == \x27leadlist\x27) {
            templateField = \x27select\x27;
        }
        var template = mQuery(\x27#templates .\x27 + templateField + \x27-template\x27).clone();
        var \$template = mQuery(template);
        var templateNameAttr = \$template.attr(\x27name\x27).replace(/__name__/g, filterNum)
            .replace(/__dynamicContentIndex__/g, dynamicContentIndex)
            .replace(/__dynamicContentFilterIndex__/g, dynamicContentFilterIndex);
        var templateIdAttr = \$template.attr(\x27id\x27).replace(/__name__/g, filterNum)
            .replace(/__dynamicContentIndex__/g, dynamicContentIndex)
            .replace(/__dynamicContentFilterIndex__/g, dynamicContentFilterIndex);

        \$template.attr(\x27name\x27, templateNameAttr);
        \$template.attr(\x27id\x27, templateIdAttr);

        prototype.find(\x27input[name=\"\x27 + filterBase + \x27[filter]\"]\x27).replaceWith(template);
    }

    if (activeDynamicContentFilterContainer.find(\x27.panel\x27).length == 0) {
        // First filter so hide the glue footer
        prototype.find(\".panel-footer\").addClass(\x27hide\x27);
    }

    prototype.find(\"input[name=\x27\" + filterBase + \"[field]\x27]\").val(selectedFilter);
    prototype.find(\"input[name=\x27\" + filterBase + \"[type]\x27]\").val(fieldType);
    prototype.find(\"input[name=\x27\" + filterBase + \"[object]\x27]\").val(fieldObject);

    var filterEl = (isSpecial) ? \"select[name=\x27\" + filterBase + \"[filter]\x27]\" : \"input[name=\x27\" + filterBase + \"[filter]\x27]\";

    activeDynamicContentFilterContainer.append(prototype);

    Mautic.initRemoveEvents(activeDynamicContentFilterContainer.find(\"button.remove-selected\"), mQuery);

    var filter = \x27#\x27 + filterIdBase + \x27_filter\x27;

    var fieldOptions = fieldCallback = \x27\x27;
    //activate fields
    if (isSpecial) {
        if (fieldType == \x27select\x27 || fieldType == \x27boolean\x27 || fieldType == \x27multiselect\x27 || fieldType == \x27leadlist\x27) {
            // Generate the options
            fieldOptions = selectedOption.data(\"field-list\");

            mQuery.each(fieldOptions, function(index, val) {
                mQuery(\x27<option>\x27).val(index).text(val).appendTo(filterEl);
            });
        }
    } else if (fieldType == \x27lookup\x27) {
        fieldCallback = selectedOption.data(\"field-callback\");
        if (fieldCallback && typeof Mautic[fieldCallback] == \x27function\x27) {
            fieldOptions = selectedOption.data(\"field-list\");
            Mautic[fieldCallback](filterIdBase + \x27_filter\x27, selectedFilter, fieldOptions);
        }
    } else if (fieldType == \x27datetime\x27) {
        mQuery(filter).datetimepicker({
            format: \x27Y-m-d H:i\x27,
            lazyInit: true,
            validateOnBlur: false,
            allowBlank: true,
            scrollMonth: false,
            scrollInput: false
        });
    } else if (fieldType == \x27date\x27) {
        mQuery(filter).datetimepicker({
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
        mQuery(filter).datetimepicker({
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
        var newDisplay = mQuery(oldFilter).clone();
        mQuery(newDisplay).attr(\x27name\x27, filterBase + \x27[display]\x27)
            .attr(\x27id\x27, filterIdBase + \x27_display\x27);

        var oldDisplay = mQuery(prototype).find(\"input[name=\x27\" + filterBase + \"[display]\x27]\");
        var newFilter = mQuery(oldDisplay).clone();
        mQuery(newFilter).attr(\x27name\x27, filterBase + \x27[filter]\x27)
            .attr(\x27id\x27, filterIdBase + \x27_filter\x27);

        mQuery(oldFilter).replaceWith(newFilter);
        mQuery(oldDisplay).replaceWith(newDisplay);

        var fieldCallback = selectedOption.data(\"field-callback\");
        if (fieldCallback && typeof Mautic[fieldCallback] == \x27function\x27) {
            fieldOptions = selectedOption.data(\"field-list\");
            Mautic[fieldCallback](filterIdBase + \x27_display\x27, selectedFilter, fieldOptions, mQuery);
        }
    } else {
        mQuery(filter).attr(\x27type\x27, fieldType);
    }

    var operators = mQuery(selectedOption).data(\x27field-operators\x27);
    mQuery(\x27#\x27 + filterIdBase + \x27_operator\x27).html(\x27\x27);
    mQuery.each(operators, function (label, value) {
        var newOption = mQuery(\x27<option/>\x27).val(value).text(label);
        newOption.appendTo(mQuery(\x27#\x27 + filterIdBase + \x27_operator\x27));
    });

    // Convert based on first option in list
    Mautic.convertDwcFilterInput(\x27#\x27 + filterIdBase + \x27_operator\x27, mQuery);
};

Mautic.copySubjectToName = function(elemSubject) {
    let elemName = mQuery(\"#emailform_name\");
    if (elemName.val() === \"\") {
        elemName.val(elemSubject.val());
    }
};

Mautic.loadEmailDeliveredStat = function(\$el) {
    var emailId = \$el.data(\x27email-stat-delivered-for\x27);
    Mautic.ajaxActionRequest(\x27email:getEmailDeliveredCount\x27, {id: emailId}, function(response){
        if (response.success) {
            var delivered = response.delivered;
            \$el.html(delivered);
        }
    }, false, true, \"GET\");
};

Mautic.loadEmailUsages = function(\$el) {
    var emailId = \$el.data(\x27fetch-email-usages\x27);
    Mautic.ajaxActionRequest(\x27email:getEmailUsages\x27, {id: emailId}, function(response){
        var usagesHtml = response.usagesHtml;
        \$el.html(usagesHtml);
    }, false, true, \"GET\");
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/Assets/js/email.js";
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
        return new Source("", "@bundles/EmailBundle/Assets/js/email.js", "/var/www/html/mautic/app/bundles/EmailBundle/Assets/js/email.js");
    }
}
