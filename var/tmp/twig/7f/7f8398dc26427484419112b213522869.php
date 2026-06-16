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

/* @bundles/LeadBundle/Assets/js/lead.js */
class __TwigTemplate_e2c09ce3349545e8b7d29a83aa7b6a10 extends Template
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
        yield "//LeadBundle
Mautic.companyOnLoad = function (container, response) {

    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27lead.company\x27);
    }
    Mautic.loadAndProcessPageContent(\x27#company_contact_engagement\x27);
    Mautic.loadAndProcessPageContent(\x27#contacts-table\x27);
}
Mautic.leadOnLoad = function (container, response) {
    Mautic.addKeyboardShortcut(\x27a\x27, \x27Quick add a New Contact\x27, function(e) {
        if(mQuery(\x27a.quickadd\x27).length) {
            mQuery(\x27a.quickadd\x27).click();
        } else if (mQuery(\x27a.btn-leadnote-add\x27).length) {
            mQuery(\x27a.btn-leadnote-add\x27).click();
        }
    }, \x27contact pages\x27);

    Mautic.addKeyboardShortcut(\x27v\x27, \x27Toggle View\x27, function(e) {
        if (mQuery(\x27.shuffle-grid\x27).length) {
            // If the card view is currently active, switch to table view
            mQuery(\x27#table-view\x27).click();
        } else {
            // If the table view is currently active, switch to card view
            mQuery(\x27#card-view\x27).click();
        }
    }, \x27contact pages\x27);

    //Prevent single combo keys from initiating within lead note
    Mousetrap.stopCallback = function(e, element, combo) {
        if (element.id == \x27leadnote_text\x27 && combo != \x27mod+enter\x27) {
            return true;
        }

        // if the element has the class \"mousetrap\" then no need to stop
        if ((\x27 \x27 + element.className + \x27 \x27).indexOf(\x27 mousetrap \x27) > -1) {
            return false;
        }

        // stop for input, select, and textarea
        return element.tagName == \x27INPUT\x27 || element.tagName == \x27SELECT\x27 || element.tagName == \x27TEXTAREA\x27 || (element.contentEditable && element.contentEditable == \x27true\x27);
    };

    // Timeline filters
    var timelineForm = mQuery(container + \x27 #timeline-filters\x27);
    if (timelineForm.length) {
        timelineForm.on(\x27change\x27, function() {
            timelineForm.submit();
        }).on(\x27keyup\x27, function() {
            timelineForm.delay(200).submit();
        }).on(\x27submit\x27, function(e) {
            e.preventDefault();
            Mautic.refreshLeadTimeline(timelineForm);
        });

        var toggleTimelineDetails = function (el) {
            var activateDetailsState = mQuery(el).hasClass(\x27active\x27);

            if (activateDetailsState) {
                mQuery(\x27#timeline-details-\x27+detailsId).addClass(\x27hide\x27);
                mQuery(el).removeClass(\x27active\x27);
            } else {
                mQuery(\x27#timeline-details-\x27+detailsId).removeClass(\x27hide\x27);
                mQuery(el).addClass(\x27active\x27);
            }
        };

        Mautic.leadTimelineOnLoad(container, response);
        Mautic.leadAuditlogOnLoad(container, response);
    }

    // Auditlog filters
    var auditlogForm = mQuery(container + \x27 #auditlog-filters\x27);
    if (auditlogForm.length) {
        auditlogForm.on(\x27change\x27, function() {
            auditlogForm.submit();
        }).on(\x27keyup\x27, function() {
            auditlogForm.delay(200).submit();
        }).on(\x27submit\x27, function(e) {
            e.preventDefault();
            Mautic.refreshLeadAuditLog(auditlogForm);
        });
    }

    //Note type filters
    var noteForm = mQuery(container + \x27 #note-filters\x27);
    if (noteForm.length) {
        noteForm.on(\x27change\x27, function() {
            noteForm.submit();
        }).on(\x27keyup\x27, function() {
            noteForm.delay(200).submit();
        }).on(\x27submit\x27, function(e) {
            e.preventDefault();
            Mautic.refreshLeadNotes(noteForm);
        });
    }

    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27lead.lead\x27);
    }

    if (mQuery(container + \x27 #notes-container\x27).length) {
        Mautic.activateSearchAutocomplete(\x27NoteFilter\x27, \x27lead.note\x27);
    }

    if (mQuery(\x27#lead_preferred_profile_image\x27).length) {
        mQuery(\x27#lead_preferred_profile_image\x27).on(\x27change\x27, function() {
            if (mQuery(this).val() == \x27custom\x27) {
                mQuery(\x27#customAvatarContainer\x27).slideDown(\x27fast\x27);
            } else {
                mQuery(\x27#customAvatarContainer\x27).slideUp(\x27fast\x27);
            }
        })
    }

    if (mQuery(\x27.lead-avatar-panel\x27).length) {
        mQuery(\x27.lead-avatar-panel .avatar-collapser a.arrow\x27).on(\x27click\x27, function() {
            setTimeout(function() {
                var status = (mQuery(\x27#lead-avatar-block\x27).hasClass(\x27in\x27) ? \x27expanded\x27 : \x27collapsed\x27);
                Cookies.set(\x27mautic_lead_avatar_panel\x27, status, {expires: 30});
            }, 500);
        });
    }

    if (mQuery(\x27#anonymousLeadButton\x27).length) {
        var searchValue = mQuery(\x27#list-search\x27).typeahead(\x27val\x27).toLowerCase();
        var string      = mQuery(\x27#anonymousLeadButton\x27).data(\x27anonymous\x27).toLowerCase();

        if (searchValue.indexOf(string) >= 0 && searchValue.indexOf(\x27!\x27 + string) == -1) {
            mQuery(\x27#anonymousLeadButton\x27).addClass(\x27btn-primary\x27);
        } else {
            mQuery(\x27#anonymousLeadButton\x27).removeClass(\x27btn-primary\x27);
        }
    }

    var leadMap = [];

    mQuery(document).on(\x27shown.bs.tab\x27, \x27a#load-lead-map\x27,  () => {
        leadMap = Mautic.initMap(\x27#place-container\x27, \x27markers\x27);
    });

    mQuery(\x27a[data-toggle=\"tab\"]\x27).not(\x27a#load-lead-map\x27).on(\x27shown.bs.tab\x27, function (e) {
        if (leadMap.length) {
            leadMap.destroyMap();
            leadMap = undefined;
        }
    });

    Mautic.initUniqueIdentifierFields();

    if (mQuery(container + \x27 .panel-companies\x27).length) {
        mQuery(container + \x27 .panel-companies .ri-check-line\x27).tooltip({html: true});
    }

    // Adding behavior to be able to create new tags by pressing the `Escape` key
    // when the search field is active (ie: the tag name we are typing is a substring of an existing tag)
    mQuery(\x27#lead_tags_chosen input\x27).keyup(function(el) {
        const newTag = mQuery(\x27#lead_tags_chosen input\x27).val();
        if (el.key === \"Escape\" && newTag !== \x27\x27) {
            const selectElement = mQuery(\x27#lead_tags\x27).get();
            const selectedValues = mQuery(\x27#lead_tags\x27).val();
            const payload = [...selectedValues, newTag];

            Mautic.activateLabelLoadingIndicator(mQuery(selectElement).attr(\x27id\x27));
            Mautic.ajaxActionRequest(\x27lead:addLeadTags\x27, {tags: JSON.stringify(payload)}, function(response) {
                if (response.tags) {
                    mQuery(\x27#\x27 + mQuery(selectElement).attr(\x27id\x27)).html(response.tags);
                    mQuery(\x27#\x27 + mQuery(selectElement).attr(\x27id\x27)).trigger(\x27chosen:updated\x27);
                }

                Mautic.removeLabelLoadingIndicator();
            });
        }
    });

    Mautic.lazyLoadContactStatsOnLeadLoad();
};

Mautic.leadTimelineOnLoad = function (container, response) {
    mQuery(\"#contact-timeline a[data-activate-details=\x27all\x27]\").on(\x27click\x27, function() {
        var \$icon = mQuery(this).find(\x27span\x27).first();
        if (\$icon.hasClass(\x27ri-arrow-down-s-line\x27)) {
            mQuery(\"#contact-timeline a[data-activate-details!=\x27all\x27]\").each(function () {
                var detailsId = mQuery(this).data(\x27activate-details\x27);
                if (detailsId && mQuery(\x27#timeline-details-\x27 + detailsId).length) {
                    mQuery(\x27#timeline-details-\x27 + detailsId).removeClass(\x27hide\x27);
                    mQuery(this).addClass(\x27active\x27);
                }
            });
            \$icon.removeClass(\x27ri-arrow-down-s-line\x27).addClass(\x27ri-arrow-up-s-line\x27);
        } else {
            mQuery(\"#contact-timeline a[data-activate-details!=\x27all\x27]\").each(function () {
                var detailsId = mQuery(this).data(\x27activate-details\x27);
                if (detailsId && mQuery(\x27#timeline-details-\x27 + detailsId).length) {
                    mQuery(\x27#timeline-details-\x27 + detailsId).addClass(\x27hide\x27);
                    mQuery(this).removeClass(\x27active\x27);
                }
            });
            \$icon.removeClass(\x27ri-arrow-up-s-line\x27).addClass(\x27ri-arrow-down-s-line\x27);
        }
    });

    mQuery(\"#contact-timeline a[data-activate-details!=\x27all\x27]\").on(\x27click\x27, function() {
        var detailsId = mQuery(this).data(\x27activate-details\x27);
        var \$icon = mQuery(this).find(\x27span\x27).first();
        if (detailsId && mQuery(\x27#timeline-details-\x27 + detailsId).length) {
            var activateDetailsState = mQuery(this).hasClass(\x27active\x27);
            if (activateDetailsState) {
                mQuery(\x27#timeline-details-\x27 + detailsId).addClass(\x27hide\x27);
                mQuery(this).removeClass(\x27active\x27);
                \$icon.removeClass(\x27ri-arrow-up-s-line\x27).addClass(\x27ri-arrow-down-s-line\x27);
            } else {
                mQuery(\x27#timeline-details-\x27 + detailsId).removeClass(\x27hide\x27);
                mQuery(this).addClass(\x27active\x27);
                \$icon.removeClass(\x27ri-arrow-down-s-line\x27).addClass(\x27ri-arrow-up-s-line\x27);
            }
        }
    });

    if (response && typeof response.timelineCount !== \x27undefined\x27) {
        mQuery(\x27#TimelineCount\x27).html(response.timelineCount);
    }
};

Mautic.leadAuditlogOnLoad = function (container, response) {
    mQuery(\"#contact-auditlog a[data-activate-details=\x27all\x27]\").on(\x27click\x27, function() {
        var \$icon = mQuery(this).find(\x27span\x27).first();
        if (\$icon.hasClass(\x27ri-arrow-down-s-line\x27)) {
            mQuery(\"#contact-auditlog a[data-activate-details!=\x27all\x27]\").each(function () {
                var detailsId = mQuery(this).data(\x27activate-details\x27);
                if (detailsId && mQuery(\x27#auditlog-details-\x27 + detailsId).length) {
                    mQuery(\x27#auditlog-details-\x27 + detailsId).removeClass(\x27hide\x27);
                    mQuery(this).addClass(\x27active\x27);
                }
            });
            \$icon.removeClass(\x27ri-arrow-down-s-line\x27).addClass(\x27ri-arrow-up-s-line\x27);
        } else {
            mQuery(\"#contact-auditlog a[data-activate-details!=\x27all\x27]\").each(function () {
                var detailsId = mQuery(this).data(\x27activate-details\x27);
                if (detailsId && mQuery(\x27#auditlog-details-\x27 + detailsId).length) {
                    mQuery(\x27#auditlog-details-\x27 + detailsId).addClass(\x27hide\x27);
                    mQuery(this).removeClass(\x27active\x27);
                }
            });
            \$icon.removeClass(\x27ri-arrow-up-s-line\x27).addClass(\x27ri-arrow-down-s-line\x27);
        }
    });

    mQuery(\"#contact-auditlog a[data-activate-details!=\x27all\x27]\").on(\x27click\x27, function() {
        var detailsId = mQuery(this).data(\x27activate-details\x27);
        var \$icon = mQuery(this).find(\x27span\x27).first();
        if (detailsId && mQuery(\x27#auditlog-details-\x27 + detailsId).length) {
            var activateDetailsState = mQuery(this).hasClass(\x27active\x27);
            if (activateDetailsState) {
                mQuery(\x27#auditlog-details-\x27 + detailsId).addClass(\x27hide\x27);
                mQuery(this).removeClass(\x27active\x27);
                \$icon.removeClass(\x27ri-arrow-up-s-line\x27).addClass(\x27ri-arrow-down-s-line\x27);
            } else {
                mQuery(\x27#auditlog-details-\x27 + detailsId).removeClass(\x27hide\x27);
                mQuery(this).addClass(\x27active\x27);
                \$icon.removeClass(\x27ri-arrow-down-s-line\x27).addClass(\x27ri-arrow-up-s-line\x27);
            }
        }
    });
};

Mautic.leadOnUnload = function(id) {
    if (typeof MauticVars.moderatedIntervals[\x27leadListLiveUpdate\x27] != \x27undefined\x27) {
        Mautic.clearModeratedInterval(\x27leadListLiveUpdate\x27);
    }

    if (typeof Mautic.mapObjects !== \x27undefined\x27) {
        delete Mautic.mapObjects;
    }
};

Mautic.getLeadId = function() {
    return mQuery(\x27input#leadId\x27).val();
}

Mautic.leadlistOnLoad = function(container, response) {
    const segmentCountElem = mQuery(\x27span.col-count\x27);

    if (segmentCountElem.length) {
        segmentCountElem.each(function() {
            const elem = mQuery(this);
            const id = elem.attr(\x27data-id\x27);

            Mautic.ajaxActionRequest(
                \x27lead:getLeadCount\x27,
                {id: id},
                function (response) {
                    elem.className = response.className;
                    elem.children(\x27a\x27).html(response.html);
                },
                false,
                true,
                \"GET\"
            );
        });
    }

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
        mQuery(\x27#available_segment_filters\x27).on(\x27change\x27, function() {
            if (mQuery(this).val()) {
                Mautic.addLeadListFilter(mQuery(this).val(),mQuery(\x27option:selected\x27,this).data(\x27field-object\x27));
                mQuery(this).val(\x27\x27);
                mQuery(this).trigger(\x27chosen:updated\x27);
            }
        });

        mQuery(\x27#\x27 + prefix + \x27_filters .segment-filter\x27).each( function (index, filter) {
            Mautic.segmentFilter().attachEvents(mQuery(filter));
        });

        var bodyOverflow = {};
        mQuery(\x27#\x27 + prefix + \x27_filters\x27).sortable({
            items: \x27.filter--row\x27,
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

    jQuery(document).ajaxComplete(function(){
        Mautic.ajaxifyForm(\x27daterange\x27);
    });

    Mautic.attachJsUiOnFilterForms();
};

/**
 * Trigger event so plugins could attach other JS magic to the form.
 */
Mautic.triggerOnPropertiesFormLoadedEvent = function(selector, filterValue) {
    mQuery(\x27#leadlist_filters\x27).trigger(\x27filter.properties.form.loaded\x27, [selector, filterValue]);
};

Mautic.attachJsUiOnFilterForms = function() {
    mQuery(\x27#leadlist_filters\x27).on(\x27filter.properties.form.loaded\x27, function(event, selector, filterValue) {
        Mautic.activateChosenSelect(selector + \x27_properties select\x27);
        var fieldType = mQuery(selector + \x27_type\x27).val();
        var fieldAlias = mQuery(selector + \x27_field\x27).val();
        var filterFieldEl = mQuery(selector + \x27_properties_filter\x27);

        if (filterValue) {
            filterFieldEl.val(filterValue);
            if (filterFieldEl.is(\x27select\x27)) {
                filterFieldEl.trigger(\x27chosen:updated\x27);
            }
        }

        if (fieldType === \x27lookup\x27) {
            Mautic.activateLookupTypeahead(filterFieldEl.parent());
        } else if (fieldType === \x27datetime\x27) {
            filterFieldEl.datetimepicker({
                format: \x27Y-m-d H:i\x27,
                lazyInit: true,
                validateOnBlur: false,
                allowBlank: true,
                scrollMonth: false,
                scrollInput: false
            });
        } else if (fieldType === \x27date\x27) {
            filterFieldEl.datetimepicker({
                timepicker: false,
                format: \x27Y-m-d\x27,
                lazyInit: true,
                validateOnBlur: false,
                allowBlank: true,
                scrollMonth: false,
                scrollInput: false,
                closeOnDateSelect: true
            });
        } else if (fieldType === \x27time\x27) {
            filterFieldEl.datetimepicker({
                datepicker: false,
                format: \x27H:i\x27,
                lazyInit: true,
                validateOnBlur: false,
                allowBlank: true,
                scrollMonth: false,
                scrollInput: false
            });
        } else if (fieldType === \x27lookup_id\x27) {
            var displayFieldEl = mQuery(selector + \x27_properties_display\x27);
            var fieldCallback = displayFieldEl.attr(\x27data-field-callback\x27);
            if (fieldCallback && typeof Mautic[fieldCallback] === \x27function\x27) {
                var fieldOptions = displayFieldEl.attr(\x27data-field-list\x27);
                Mautic[fieldCallback](selector.replace(\x27#\x27, \x27\x27) + \x27_properties_display\x27, fieldAlias, fieldOptions);
            }
        }
        mQuery(\x27.chosen-search-input\x27).on(\x27keypress\x27, function (event) {
            if ( event.which === 13 ) event.preventDefault();
        })
    });

    // Trigger event so plugins could attach other JS magic to the form.
    mQuery(\x27#leadlist_filters .panel\x27).each(function() {
        Mautic.triggerOnPropertiesFormLoadedEvent(\x27#\x27 + mQuery(this).attr(\x27id\x27));
    });
};

Mautic.reorderSegmentFilters = function() {
    // Update the filter numbers sot that they are ordered correctly when processed and grouped server side
    var counter = 0;

    var prefix = \x27leadlist\x27;
    var parent = mQuery(\x27.dynamic-content-filter, .dwc-filter\x27);
    if (parent.length) {
        prefix = parent.attr(\x27id\x27);
    }

    const \$filters = mQuery(\x27#\x27 + prefix + \x27_filters .filter--row\x27);

    \$filters.each(function() {
        const \$filter = mQuery(this);
        \$filter.attr(\x27id\x27,prefix + \x27_filters_\x27+counter);
        Mautic.updateFilterPositioning(\$filter.find(\x27select.glue-select\x27).first());
        \$filter.find(\x27[id^=\"\x27 + prefix + \x27_filters_\"]\x27).each(function() {
            const \$element = mQuery(this);
            var id     = \$element.attr(\x27id\x27);
            var name   = \$element.attr(\x27name\x27);
            var suffix = id.split(/[_]+/).pop();

            var isProperties = id.includes(\"_properties_\");

            if (prefix + \x27_filters___name___filter\x27 === id) {
                return true;
            }

            if (name) {
                if (isProperties) {
                    const suffixIdMatch = id.match(/_properties_(.*)\$/);
                    const suffixNameMatch = name.match(/\\[properties\\](.*)\$/);
                    const suffixId = suffixIdMatch ? suffixIdMatch[1] : suffix;
                    const suffixName = suffixNameMatch ? suffixNameMatch[1] : suffix;
                    var newName = prefix + \x27[filters][\x27 + counter + \x27][properties]\x27 + suffixName;
                    suffix = \x27properties_\x27 + suffixId;
                } else {
                    var newName = prefix + \x27[filters][\x27 + counter + \x27][\x27 + suffix + \x27]\x27;
                    if (name.slice(-2) === \x27[]\x27) {
                        newName += \x27[]\x27;
                    }
                }
                \$element.attr(\x27name\x27, newName);
            }
            \$element.attr(\x27id\x27, prefix + \x27_filters_\x27+counter+\x27_\x27+suffix);

            // Destroy the chosen and recreate
            if (\$element.is(\x27select\x27) && suffix === \x27properties_filter\x27) {
                Mautic.destroyChosen(\$element);
                Mautic.activateChosenSelect(\$element);
            }

            Mautic.segmentFilter().showCopyBasedOnGlue(\$filter);

            if (mQuery(this).is(\x27:radio\x27) && id.includes(\"_dateTypeMode_\")) {
                if (mQuery(this).closest(\x27label\x27).hasClass(\x27active\x27)) {
                    mQuery(this).click();
                }
            }
        });

        \$filter.find(\x27.panel-heading\x27).css(\x27width\x27, \x27\x27); // Something is setting width. Remove it.

        ++counter;
    });

    const panelClass = prefix === \x27leadlist\x27 ? \x27.panel-glue\x27 : \x27.panel-heading\x27;
    mQuery(\x27#\x27+prefix+\x27_filters \x27+panelClass).removeClass(\x27hide\x27);
    const \$firstPanel = \$filters.first();
    \$firstPanel.find(panelClass).addClass(\x27hide\x27);
    \$firstPanel.find(\x27.copy-filter-group\x27).removeClass(\x27hide\x27);

    const \$tooltips = \$filters.find(\"*[data-toggle=\x27tooltip\x27]\");
    \$tooltips.each(function() {
        mQuery(this).tooltip({html: true, container: \x27body\x27});
    });
};

Mautic.convertLeadFilterInput = function(el) {
    var operatorSelect = mQuery(el);
    // Extract the filter number
    var regExp = /_filters_(\\d+)_operator/;
    var matches = regExp.exec(operatorSelect.attr(\x27id\x27));
    var filterNum = matches[1];
    var fieldAlias = mQuery(\x27#leadlist_filters_\x27+filterNum+\x27_field\x27);
    var fieldObject = mQuery(\x27#leadlist_filters_\x27+filterNum+\x27_object\x27);
    var filterValue = mQuery(\x27#leadlist_filters_\x27+filterNum+\x27_properties_filter\x27).val();
    var filterId  = \x27#leadlist_filters_\x27 + filterNum + \x27_properties_filter\x27;

    Mautic.loadFilterForm(filterNum, fieldObject.val(), fieldAlias.val(), operatorSelect.val(), function(propertiesFields) {
        var selector = \x27#leadlist_filters_\x27+filterNum;
        mQuery(selector+\x27_properties\x27).html(propertiesFields);

        Mautic.ajaxifyForm(\x27leadlist\x27);

        Mautic.triggerOnPropertiesFormLoadedEvent(selector, filterValue);
    });

    Mautic.setProcessorForFilterValue(filterId, operatorSelect.val());
};

Mautic.setFilterValuesProcessor = function () {
    mQuery(\x27.filter-operator\x27).each(function (index) {
        let filterId = \"#\" + mQuery(\x27.filter-value\x27).eq(index).attr(\x27id\x27);
        Mautic.setProcessorForFilterValue(filterId, mQuery(this).val())
    });
};

Mautic.setProcessorForFilterValue = function (filterId, operator) {
    let isInOperator = (operator == \x27in\x27 || operator == \x27!in\x27);
    if (isInOperator && mQuery(filterId).attr(\x27type\x27) === \x27text\x27) {
        mQuery(filterId).on(\x27paste\x27, function (e) {
            let value  = e.originalEvent.clipboardData.getData(\x27text\x27);
            value = value.replace(/\\r?\\n/g, \x27|\x27);
            if (value.slice(-1) === \x27|\x27) {
                value = value.slice(0, -1);
            }
            mQuery(filterId).val(value);
            e.preventDefault();
        });
    } else {
        mQuery(filterId).off(\x27paste\x27);
    }
};

/**
 * Adds values to the lookup_id form after user selects a typeahead option.
 */
Mautic.updateLookupListFilter = function(field, item) {
    if (item && item.id) {
        var filterField = \x27#\x27+field.replace(\x27_display\x27, \x27_filter\x27);
        mQuery(filterField).val(item.id);
        mQuery(field).val(item.name);
    }
};

Mautic.activateSegmentFilterTypeahead = function(displayId, filterId, fieldOptions, mQueryObject) {

    var mQueryBackup = mQuery;

    if (typeof mQueryObject === \x27function\x27) {
        mQuery = mQueryObject;
    }

    mQuery(\x27#\x27 + displayId).attr(\x27data-lookup-callback\x27, \x27updateLookupListFilter\x27);

    Mautic.activateFieldTypeahead(displayId, filterId, [], mQuery(\x27#\x27 + displayId).data(\x27action\x27) || \x27lead:fieldList\x27);

    mQuery = mQueryBackup;
};

Mautic.loadFilterForm = function(filterNum, fieldObject, fieldAlias, operator, resultHtml, search = null) {
    mQuery.ajax({
        showLoadingBar: true,
        url: mauticAjaxUrl,
        type: \x27POST\x27,
        data: {
            action: \x27lead:loadSegmentFilterForm\x27,
            fieldAlias: fieldAlias,
            fieldObject: fieldObject,
            operator: operator,
            filterNum: filterNum,
            search: search,
        },
        dataType: \x27json\x27,
        success: function (response) {
            Mautic.stopPageLoadingBar();
            resultHtml(response.viewParameters.form);
            if (fieldAlias == \x27lead_asset_download\x27) {
                Mautic.handleAssetDownloadSearch(filterNum, fieldObject, fieldAlias, operator, resultHtml, search);
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        }
    });
}

Mautic.addLeadListFilter = function (elId, elObj) {
    var filterId = \x27#available_\x27 + elObj + \x27_\x27 + elId;
    var filterOption = mQuery(filterId);

    // Create a new filter

    var filterNum = Mautic.segmentFilter().getFilterCount();
    var prototypeStr = mQuery(\x27.available-filters\x27).data(\x27prototype\x27);
    var fieldType = filterOption.data(\x27field-type\x27);
    var fieldObject = filterOption.data(\x27field-object\x27);
    var label = filterOption.data(\x27field-label\x27);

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

    if (Mautic.segmentFilter().getFilterCount() === 0) {
        // First filter so hide the glue footer
        prototype.find(\".panel-glue\").addClass(\x27hide\x27);
    }

    const filterTypeIcon = filterOption.data(\x27field-icon\x27);
    prototype.find(\x27.object-icon\x27).removeClass(\x27ri-shapes-line\x27).addClass(filterTypeIcon);

    prototype.find(\".inline-spacer\").append(fieldObject);

    Mautic.segmentFilter().attachEvents(prototype);

    prototype.find(\"input[name=\x27\" + filterBase + \"[field]\x27]\").val(elId);
    prototype.find(\"input[name=\x27\" + filterBase + \"[type]\x27]\").val(fieldType);
    prototype.find(\"input[name=\x27\" + filterBase + \"[object]\x27]\").val(fieldObject);
    prototype.appendTo(\x27#\x27 + prefix + \x27_filters\x27);

    var operators = filterOption.data(\x27field-operators\x27);
    mQuery(\x27#\x27 + filterIdBase + \x27operator\x27).html(\x27\x27);
    mQuery.each(operators, function (label, value) {
        var newOption = mQuery(\x27<option/>\x27).val(value).text(label);
        newOption.appendTo(mQuery(\x27#\x27 + filterIdBase + \x27operator\x27));
    });

    // Convert based on first option in list
    Mautic.convertLeadFilterInput(\x27#\x27 + filterIdBase + \x27operator\x27);

    // Reposition if applicable
    Mautic.updateFilterPositioning(mQuery(\x27#\x27 + filterIdBase + \x27glue\x27));

    Mautic.segmentFilter().showCopyBasedOnGlue(prototype);
};

Mautic.segmentFilter = function() {

    const attachEvents = function(\$filter) {
        _attachCopyEvents(\$filter);
        _attachRemoveEvents(\$filter);
        _attachGlueEvents(\$filter);
    };

    const getFilterCount = function() {
        return mQuery(\x27.selected-filters\x27).children(\x27.filter--row\x27).length;
    };

    const showCopyBasedOnGlue = function(\$filter) {
        const \$glue = \$filter.find(\x27select.glue-select\x27);
        const \$copyButton = \$filter.find(\x27.copy-filter-group\x27);
        if (\$glue.val() === \x27and\x27 && !_isFirstFilter(\$filter)) {
            \$copyButton.addClass(\x27hide\x27);
        } else {
            \$copyButton.removeClass(\x27hide\x27);
        }
    };

    const _attachGlueEvents = function(\$filter) {
        showCopyBasedOnGlue(\$filter);
        \$filter.find(\x27select.glue-select\x27).on(\x27change\x27, function () {
            showCopyBasedOnGlue(\$filter);
        });
    };

    const _isFirstFilter = function(\$filter) {
        return \$filter.prev().length === 0;
    }

    const _attachRemoveEvents = function(\$filter) {
        \$filter.find(\x27a.remove-selected\x27).each(function (index, el) {
            mQuery(el).on(\x27click\x27, function () {
                \$filter.animate(
                    {\x27opacity\x27: 0},
                    \x27fast\x27,
                    function () {
                        // Remove existing tooltip
                        mQuery(\x27*[role=\"tooltip\"]\x27).tooltip(\x27destroy\x27);
                        mQuery(this).remove();
                        Mautic.reorderSegmentFilters();
                    }
                );
            });
        });
    };

    const _attachCopyEvents = function(\$filter) {
        \$filter.find(\x27.copy-filter-group\x27).on(\x27click\x27, function(event) {
            event.preventDefault();
            \$copyButton = mQuery(this);
            \$filter = \$copyButton.closest(\x27.segment-filter\x27);
            _cloneFilter(\$filter);
            let groupEnded = false;
            \$filter.nextAll().each(function(i, element) {
                \$nextFilter = mQuery(element);
                if (!\$nextFilter.hasClass(\x27in-group\x27)) {
                    groupEnded = true;
                }
                if (groupEnded) {
                    return;
                }
                _cloneFilter(\$nextFilter);
            });
        });
    };

    /**
     * Set selected param for options otherwise they won\x27t be cloned as selected.
     */
    const _setSelectedOptions = function(\$filter) {
        \$filter.find(\x27select option\x27).each(function() {
            const \$option = mQuery(this);
            \$option.attr(\x27selected\x27,  \$option.is(\x27:selected\x27) ? \x27selected\x27 : null);
        });
    }

    const _cloneFilter = function(\$origin) {
        \$origin.find(\x27.properties-form .choice-wrapper select\x27).chosen(\x27destroy\x27);
        _setSelectedOptions(\$origin);
        const \$clone = \$origin.clone(false);

        if (!\$origin.hasClass(\x27in-group\x27)) {
            const \$glueWrapper = \$clone.find(\x27.panel-glue\x27);
            \$glueWrapper.find(\x27select\x27).val(\x27or\x27);
            \$glueWrapper.removeClass(\x27hide\x27);
        }

        // Hide the \"When\" text in the cloned filter
        \$clone.find(\x27.filter--condition-when\x27).addClass(\x27hide\x27);

        const \$filters = \$origin.closest(\x27.selected-filters\x27);

        \$filters.append(\$clone);
        Mautic.reorderSegmentFilters();
        Mautic.triggerOnPropertiesFormLoadedEvent(\x27#\x27 + \$clone.attr(\x27id\x27));
        attachEvents(\$clone);
    }

    return {
        attachEvents,
        getFilterCount,
        showCopyBasedOnGlue,
    };
}



Mautic.leadfieldOnLoad = function (container) {
    if (mQuery(container + \x27 .leadfield-list\x27).length) {
        var bodyOverflow = {};
        mQuery(container + \x27 .leadfield-list tbody\x27).sortable({
            handle: \x27.ri-draggable\x27,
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
            scroll: false,
            axis: \x27y\x27,
            containment: container + \x27 .leadfield-list\x27,
            stop: function(e, ui) {
                // Restore original overflow
                mQuery(\x27body\x27).css(bodyOverflow);

                // Get the page and limit
                mQuery.ajax({
                    type: \"POST\",
                    url: mauticAjaxUrl + \"?action=lead:reorder&limit=\" + mQuery(\x27.pagination-limit\x27).val() + \x27&page=\x27 + mQuery(\x27.pagination li.active a span\x27).first().text(),
                    data: mQuery(container + \x27 .leadfield-list tbody\x27).sortable(\"serialize\")
                });
            }
        });
    }

    if (mQuery(container + \x27 form[name=\"leadfield\"]\x27).length) {
        Mautic.updateLeadFieldProperties(mQuery(\x27#leadfield_type\x27).val(), true);
    }

};

Mautic.updateLeadFieldProperties = function(selectedVal, onload) {
    let isMultiselect = selectedVal === \x27multiselect\x27 ? true : false;
    if (selectedVal === \x27multiselect\x27) {
        // Use select
        selectedVal = \x27select\x27;
    }

    mQuery(\x27#leadfield_properties [data-toggle=\"tooltip\"]\x27).tooltip(\x27destroy\x27);

    if (mQuery(\x27#field-templates .\x27 + selectedVal).length) {
        mQuery(\x27#leadfield_properties\x27).html(
            mQuery(\x27#field-templates .\x27 + selectedVal).html()
                .replace(/leadfield_properties_template/g, \x27leadfield_properties\x27)
        );
        mQuery(\"#leadfield_properties *[data-toggle=\x27sortablelist\x27]\").each(function (index) {
            var sortableList = mQuery(this);
            Mautic.activateSortable(this);
            // Using an interval so removing, adding, updating and reordering are accounted for
            var contactFieldListOptions = mQuery(\x27#leadfield_properties\x27).find(\x27input\x27).map(function() {
                return mQuery(this).val();
            }).get().join();
            var updateDefaultValuesetInterval = setInterval(function() {
                var evalListOptions = mQuery(\x27#leadfield_properties\x27).find(\x27input\x27).map(function() {
                    return mQuery(this).val();
                }).get().join();
                if (mQuery(\x27#leadfield_properties_itemcount\x27).length) {
                    if (contactFieldListOptions != evalListOptions) {
                        contactFieldListOptions = evalListOptions;
                        var selected = mQuery(\x27#leadfield_defaultValue\x27).val();
                        mQuery(\x27#leadfield_defaultValue\x27).html(\x27<option value=\"\"></option>\x27);
                        var labels = mQuery(\x27#leadfield_properties\x27).find(\x27input.sortable-label\x27);
                        if (labels.length) {
                            labels.each(function () {
                                // label/value pairs
                                var label = mQuery(this).val();
                                var val = mQuery(this).closest(\x27.row\x27).find(\x27input.sortable-value\x27).first().val();
                                mQuery(\x27<option value=\"\x27 + val + \x27\">\x27 + label + \x27</option>\x27).appendTo(mQuery(\x27#leadfield_defaultValue\x27));
                            });
                        } else {
                            mQuery(\x27#leadfield_properties .list-sortable\x27).find(\x27input\x27).each(function () {
                                var val = mQuery(this).val();
                                mQuery(\x27<option value=\"\x27 + val + \x27\">\x27 + val + \x27</option>\x27).appendTo(mQuery(\x27#leadfield_defaultValue\x27));
                            });
                        }

                        mQuery(\x27#leadfield_defaultValue\x27).val(selected);
                        mQuery(\x27#leadfield_defaultValue\x27).trigger(\x27chosen:updated\x27);
                    }
                } else {
                    clearInterval(updateDefaultValuesetInterval);
                    delete contactFieldListOptions;
                }
            }, 500);
        });

        mQuery(\x27#leadfield_properties [data-toggle=\"tooltip\"]\x27).tooltip();
    } else if (!mQuery(\x27#leadfield_properties .\x27 + selectedVal).length) {
        mQuery(\x27#leadfield_properties\x27).html(\x27\x27);
    }

    if (selectedVal == \x27time\x27) {
        mQuery(\x27#leadfield_isListable\x27).closest(\x27.row\x27).addClass(\x27hide\x27);
    } else {
        mQuery(\x27#leadfield_isListable\x27).closest(\x27.row\x27).removeClass(\x27hide\x27);
    }

    // Switch default field if applicable
    var defaultValueField = mQuery(\x27#leadfield_defaultValue\x27);
    if (defaultValueField.hasClass(\x27calendar-activated\x27)) {
        defaultValueField.datetimepicker(\x27destroy\x27).removeClass(\x27calendar-activated\x27);
    } else if (mQuery(\x27#leadfield_defaultValue_chosen\x27).length) {
        Mautic.destroyChosen(defaultValueField);
    }

    var defaultFieldType = mQuery(\x27input[name=\"leadfield[defaultValue]\"]\x27).attr(\x27type\x27);
    var tempType = selectedVal;
    var html = \x27\x27;
    var isSelect = false;
    var defaultVal = defaultValueField.val();
    switch (selectedVal) {
        case \x27boolean\x27:
            if (defaultFieldType != \x27radio\x27) {
                // Convert to a boolean type
                html = \x27<div id=\"leadfield_default_template_boolean\">\x27 + mQuery(\x27#field-templates .default_template_boolean\x27).html() + \x27</div>\x27;
            }
            break;
        case \x27country\x27:
        case \x27region\x27:
        case \x27locale\x27:
        case \x27timezone\x27:
            html = mQuery(\x27#field-templates .default_template_\x27 + selectedVal).html();
            isSelect = true;
            break;
        case \x27select\x27:
        case \x27lookup\x27:
            html = mQuery(\x27#field-templates .default_template_select\x27).html();
            tempType = \x27select\x27;
            isSelect = true;
            break;
        case \x27textarea\x27:
            html = mQuery(\x27#field-templates .default_template_textarea\x27).html();
            break;
        default:
            html = mQuery(\x27#field-templates .default_template_text\x27).html();
            tempType = \x27text\x27;

            if (html != undefined && (selectedVal == \x27number\x27 || selectedVal == \x27tel\x27 || selectedVal == \x27url\x27 || selectedVal == \x27email\x27)) {
                var replace = \x27type=\"text\"\x27;
                var regex = new RegExp(replace, \"g\");
                html = html.replace(regex, \x27type=\"\x27 + selectedVal + \x27\"\x27);
            }

            break;
    }

    if (html && !onload) {
        var replace = \x27default_template_\x27 + tempType;
        var regex = new RegExp(replace, \"g\");
        html = html.replace(regex, \x27defaultValue\x27)
        defaultValueField.replaceWith(mQuery(html));
        mQuery(\x27#leadfield_defaultValue\x27).val(defaultVal);
        if (isMultiselect) {
            mQuery(\x27#leadfield_defaultValue\x27).attr(\x27multiple\x27, \x27multiple\x27);
            mQuery(\x27#leadfield_defaultValue\x27).attr(\x27name\x27, mQuery(\x27#leadfield_defaultValue\x27).attr(\x27name\x27)+\x27[]\x27);
        }
    }

    if (selectedVal === \x27datetime\x27 || selectedVal === \x27date\x27 || selectedVal === \x27time\x27) {
        Mautic.activateDateTimeInputs(\x27#leadfield_defaultValue\x27, selectedVal);
    } else if (isSelect) {
       Mautic.activateChosenSelect(\x27#leadfield_defaultValue\x27);
    }
};

Mautic.updateLeadFieldBooleanLabels = function(el, label) {
    mQuery(\x27#leadfield_defaultValue_\x27 + label).parent().find(\x27span\x27).text(
        mQuery(el).val()
    );
};

Mautic.updateLeadFieldOrderChoiceList = function () {
    formData = {
        \x27object\x27: mQuery(\x27#leadfield_object\x27).val(),
        \x27group\x27: mQuery(\x27#leadfield_group\x27).val()
    };
    Mautic.ajaxActionRequest(\x27lead:updateLeadFieldOrderChoiceList\x27, formData, function(response) {
        if (response) {
            mQuery(\x27#leadfield_order_container\x27).html(response);
            Mautic.activateChosenSelect(\x27#leadfield_order\x27);
            mQuery(\x27label[for=leadfield_order]\x27).tooltip({html: true});
        }
    });
}

Mautic.refreshLeadSocialProfile = function(network, leadId, event) {
    var query = \"action=lead:updateSocialProfile&network=\" + network + \"&lead=\" + leadId;
    mQuery.ajax({
        showLoadingBar: true,
        url: mauticAjaxUrl,
        type: \"POST\",
        data: query,
        dataType: \"json\",
        success: function (response) {
            if (response.success) {
                if (response.completeProfile) {
                    mQuery(\x27#social-container\x27).html(response.completeProfile);
                    mQuery(\x27#SocialCount\x27).html(response.socialCount);
                } else {
                    //loop through each network
                    mQuery.each(response.profiles, function (index, value) {
                        if (mQuery(\x27#\x27 + index + \x27CompleteProfile\x27).length) {
                            mQuery(\x27#\x27 + index + \x27CompleteProfile\x27).html(value.newContent);
                        }
                    });
                }
            }
            Mautic.stopPageLoadingBar();
            Mautic.stopIconSpinPostEvent();
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        }
    });

    Mautic.setFilterValuesProcessor();
};

Mautic.clearLeadSocialProfile = function(network, leadId, event) {
    Mautic.startIconSpinOnEvent(event);
    var query = \"action=lead:clearSocialProfile&network=\" + network + \"&lead=\" + leadId;
    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: query,
        dataType: \"json\",
        success: function (response) {
            if (response.success) {
                //activate the click to remove the panel
                mQuery(\x27.\x27 + network + \x27-panelremove\x27).click();
                if (response.completeProfile) {
                    mQuery(\x27#social-container\x27).html(response.completeProfile);
                }
                mQuery(\x27#SocialCount\x27).html(response.socialCount);
            }

            Mautic.stopIconSpinPostEvent();
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
            Mautic.stopIconSpinPostEvent();
        }
    });
};

Mautic.refreshLeadAuditLog = function(form) {
    Mautic.postForm(mQuery(form), function (response) {
        response.target = \x27#auditlog-table\x27;
        mQuery(\x27#AuditLogCount\x27).html(response.auditLogCount);
        Mautic.processPageContent(response);
    });
};

Mautic.refreshLeadTimeline = function(form) {
    Mautic.postForm(mQuery(form), function (response) {
        response.target = \x27#timeline-table\x27;
        mQuery(\x27#TimelineCount\x27).html(response.timelineCount);
        Mautic.processPageContent(response);
    });
};

Mautic.refreshLeadNotes = function(form) {
    Mautic.postForm(mQuery(form), function (response) {
        response.target = \x27#NoteList\x27;
        mQuery(\x27#NoteCount\x27).html(response.noteCount);
        Mautic.processPageContent(response);
    });
};

Mautic.refreshSegmentContacts = function(form) {
    Mautic.postForm(mQuery(form), function (response) {
        response.target = \x27#contacts-container\x27;
        Mautic.processPageContent(response);
    });
};

Mautic.toggleLeadList = function(toggleId, leadId, listId) {
    var action = mQuery(\x27#\x27 + toggleId).hasClass(\x27ri-toggle-fill\x27) ? \x27remove\x27 : \x27add\x27;
    var query = \"action=lead:toggleLeadList&leadId=\" + leadId + \"&listId=\" + listId + \"&listAction=\" + action;

    Mautic.toggleLeadSwitch(toggleId, query, action);
};

Mautic.togglePreferredChannel = function(channel) {
    if (channel === \x27all\x27) {
        var channelsForm = mQuery(\x27form[name=\"contact_channels\"]\x27);
        var status = channelsForm.find(\x27#contact_channels_subscribed_channels_0:checked\x27).length;
        channelsForm.find(\x27tbody input:checkbox\x27).each(function() {
            if (this.checked != status) {
                this.checked = status;
                Mautic.setPreferredChannel(this.value);
            }
        });
    } else {
        Mautic.setPreferredChannel(channel);
    }
};

Mautic.setPreferredChannel = function(channel) {
    mQuery( \x27#frequency_\x27 + channel ).slideToggle();
    mQuery( \x27#frequency_\x27 + channel ).removeClass(\x27hide\x27);
    if (mQuery(\x27#\x27 + channel)[0].checked) {
        mQuery(\x27#is-contactable-\x27 + channel).removeClass(\x27text-secondary\x27);
        mQuery(\x27#lead_contact_frequency_rules_frequency_number_\x27 + channel).prop(\"disabled\" , false).trigger(\"chosen:updated\");
        mQuery(\x27#preferred_\x27 + channel).prop(\"disabled\" , false);
        mQuery(\x27#lead_contact_frequency_rules_frequency_time_\x27 + channel).prop(\"disabled\" , false).trigger(\"chosen:updated\");
        mQuery(\x27#lead_contact_frequency_rules_contact_pause_start_date_\x27 + channel).prop(\"disabled\" , false);
        mQuery(\x27#lead_contact_frequency_rules_contact_pause_end_date_\x27 + channel).prop(\"disabled\" , false);
    } else {
        mQuery(\x27#is-contactable-\x27 + channel).addClass(\x27text-secondary\x27);
        mQuery(\x27#lead_contact_frequency_rules_frequency_number_\x27 + channel).prop(\"disabled\" , true).trigger(\"chosen:updated\");
        mQuery(\x27#preferred_\x27 + channel).prop(\"disabled\" , true);
        mQuery(\x27#lead_contact_frequency_rules_frequency_time_\x27 + channel).prop(\"disabled\" , true).trigger(\"chosen:updated\");
        mQuery(\x27#lead_contact_frequency_rules_contact_pause_start_date_\x27 + channel).prop(\"disabled\" , true);
        mQuery(\x27#lead_contact_frequency_rules_contact_pause_end_date_\x27 + channel).prop(\"disabled\" , true);
    }
};

Mautic.toggleCompanyLead = function(toggleId, leadId, companyId) {
    var action = mQuery(\x27#\x27 + toggleId).hasClass(\x27ri-toggle-fill\x27) ? \x27remove\x27 : \x27add\x27;
    var query = \"action=lead:toggleCompanyLead&leadId=\" + leadId + \"&companyId=\" + companyId + \"&companyAction=\" + action;
    Mautic.toggleLeadSwitch(toggleId, query, action);
};

Mautic.toggleLeadCampaign = function(toggleId, leadId, campaignId) {
    var action = mQuery(\x27#\x27 + toggleId).hasClass(\x27ri-toggle-fill\x27) ? \x27remove\x27 : \x27add\x27;
    var query  = \"action=lead:toggleLeadCampaign&leadId=\" + leadId + \"&campaignId=\" + campaignId + \"&campaignAction=\" + action;

    Mautic.toggleLeadSwitch(toggleId, query, action);
};

Mautic.toggleLeadSwitch = function(toggleId, query, action) {
    var toggleOn  = \x27ri-toggle-fill text-success\x27;
    var toggleOff = \x27ri-toggle-line text-danger\x27;
    var spinClass = \x27ri-spin ri-loader-3-line \x27;

    if (action == \x27remove\x27) {
        //switch it on
        mQuery(\x27#\x27 + toggleId).removeClass(toggleOn).addClass(spinClass + \x27text-danger\x27);
    } else {
        mQuery(\x27#\x27 + toggleId).removeClass(toggleOff).addClass(spinClass + \x27text-success\x27);
    }

    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: query,
        dataType: \"json\",
        success: function (response) {
            mQuery(\x27#\x27 + toggleId).removeClass(spinClass);
            if (!response.success) {
                //return the icon back
                if (action == \x27remove\x27) {
                    //switch it on
                    mQuery(\x27#\x27 + toggleId).removeClass(toggleOff).addClass(toggleOn);
                } else {
                    mQuery(\x27#\x27 + toggleId).removeClass(toggleOn).addClass(toggleOff);
                }
            } else {
                if (action == \x27remove\x27) {
                    //switch it on
                    mQuery(\x27#\x27 + toggleId).removeClass(toggleOn).addClass(toggleOff);
                } else {
                    mQuery(\x27#\x27 + toggleId).removeClass(toggleOff).addClass(toggleOn);
                }
            }
        },
        error: function (request, textStatus, errorThrown) {
            //return the icon back
            mQuery(\x27#\x27 + toggleId).removeClass(spinClass);

            if (action == \x27remove\x27) {
                //switch it on
                mQuery(\x27#\x27 + toggleId).removeClass(toggleOff).addClass(toggleOn);
            } else {
                mQuery(\x27#\x27 + toggleId).removeClass(toggleOn).addClass(toggleOff);
            }
        }
    });
};

Mautic.leadNoteOnLoad = function (container, response) {
    if (response.noteHtml) {
        var el = \x27#LeadNote\x27 + response.noteId;
        if (mQuery(el).length) {
            mQuery(el).replaceWith(response.noteHtml);
        } else {
            mQuery(\x27#LeadNotes\x27).prepend(response.noteHtml);
        }

        Mautic.makeModalsAlive(mQuery(el + \" *[data-toggle=\x27ajaxmodal\x27]\"));
        Mautic.makeConfirmationsAlive(mQuery(el+\x27 a[data-toggle=\"confirmation\"]\x27));
        Mautic.makeLinksAlive(mQuery(el + \" a[data-toggle=\x27ajax\x27]\"));
    } else if (response.deleteId && mQuery(\x27#LeadNote\x27 + response.deleteId).length) {
        mQuery(\x27#LeadNote\x27 + response.deleteId).remove();
    }

    if (response.upNoteCount || response.noteCount || response.downNoteCount) {
        var noteCountWrapper = mQuery(\x27#NoteCount\x27);
        var count = parseInt(noteCountWrapper.text().trim());

        if (response.upNoteCount) {
            count++;
        } else if (response.downNoteCount) {
            count--;
        } else {
            count = parseInt(response.noteCount);
        }

        noteCountWrapper.text(count);
    }
};

Mautic.showSocialMediaImageModal = function(imgSrc) {
    mQuery(\x27#socialImageModal img\x27).attr(\x27src\x27, imgSrc);
    mQuery(\x27#socialImageModal\x27).modal(\x27show\x27);
};

Mautic.leadImportOnLoad = function (container, response) {
    if (!mQuery(\x27#leadImportProgress\x27).length) {
        Mautic.clearModeratedInterval(\x27leadImportProgress\x27);
    } else {
        Mautic.setModeratedInterval(\x27leadImportProgress\x27, \x27reloadLeadImportProgress\x27, 3000);
    }
};

Mautic.reloadLeadImportProgress = function() {
    if (!mQuery(\x27#leadImportProgress\x27).length) {
        Mautic.clearModeratedInterval(\x27leadImportProgress\x27);
    } else {
        // Get progress separate so there\x27s no delay while the import batches
        Mautic.ajaxActionRequest(\x27lead:getImportProgress\x27, {}, function(response) {
            if (response.progress) {
                if (response.progress[0] > 0) {
                    mQuery(\x27.imported-count\x27).html(response.progress[0]);
                    mQuery(\x27.progress-bar-import\x27).attr(\x27aria-valuenow\x27, response.progress[0]).css(\x27width\x27, response.percent + \x27%\x27);
                    mQuery(\x27.progress-bar-import span.sr-only\x27).html(response.percent + \x27%\x27);
                }
            }
        }, false, false, \"GET\");

        // Initiate import
        mQuery.ajax({
            showLoadingBar: false,
            url: window.location + \x27?importbatch=1\x27,
            success: function(response) {
                Mautic.moderatedIntervalCallbackIsComplete(\x27leadImportProgress\x27);

                if (response.newContent) {
                    // It\x27s done so pass to process page
                    Mautic.processPageContent(response);
                }
            }
        });
    }
};

Mautic.removeBounceStatus = function (el, dncId, channel) {
    mQuery(el).removeClass(\x27ri-close-line\x27).addClass(\x27ri-loader-3-line ri-spin\x27);

    Mautic.ajaxActionRequest(\x27lead:removeBounceStatus\x27, {\x27id\x27: dncId, \x27channel\x27: channel}, function() {
        mQuery(\x27#bounceLabel\x27 + dncId).tooltip(\x27destroy\x27);
        mQuery(\x27#bounceLabel\x27 + dncId).fadeOut(300, function() { mQuery(this).remove(); });
    });
};

Mautic.removeTagFromLead = function (el, leadId, tagId, event) {
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    mQuery(el).find(\x27i\x27).removeClass(\x27ri-close-line\x27).addClass(\x27ri-loader-3-line ri-spin\x27);

    Mautic.ajaxActionRequest(\x27lead:removeTagFromLead\x27, {\x27leadId\x27: leadId, \x27tagId\x27: tagId}, function() {
        mQuery(\x27#tagLabel\x27 + tagId).fadeOut(300, function() { mQuery(this).remove(); });
    });

};

Mautic.toggleLiveLeadListUpdate = function () {
    if (typeof MauticVars.moderatedIntervals[\x27leadListLiveUpdate\x27] == \x27undefined\x27) {
        Mautic.setModeratedInterval(\x27leadListLiveUpdate\x27, \x27updateLeadList\x27, 5000);
        mQuery(\x27#liveModeButton\x27).addClass(\x27active\x27);
    } else {
        Mautic.clearModeratedInterval(\x27leadListLiveUpdate\x27);
        mQuery(\x27#liveModeButton\x27).removeClass(\x27active\x27);
    }
};

Mautic.updateLeadList = function () {
    var maxLeadId = mQuery(\x27#liveModeButton\x27).data(\x27max-id\x27);
    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"get\",
        data: \"action=lead:getNewLeads&maxId=\" + maxLeadId,
        dataType: \"json\",
        success: function (response) {
            if (response.leads) {
                if (response.indexMode == \x27list\x27) {
                    mQuery(\x27#leadTable tbody\x27).prepend(response.leads);
                } else {
                    if (mQuery(\x27.shuffle-grid\x27).length) {
                        //give a slight delay in order for images to load so that shuffle starts out with correct dimensions
                        var Shuffle = window.Shuffle,
                            element = document.querySelector(\x27.shuffle-grid\x27),
                            shuffleOptions = {
                                itemSelector: \x27.shuffle-item\x27
                            };

                        // Using global variable to make it available outside of the scope of this function
                        window.leadsShuffleInstance = new Shuffle(element, shuffleOptions);
                        var items = mQuery(response.leads);
                        mQuery(\x27.shuffle-grid\x27).prepend(items);
                        window.leadsShuffleInstance.shuffle(\x27appended\x27, items.children(shuffleOptions.itemSelector).toArray());
                        window.leadsShuffleInstance.shuffle(\x27update\x27);
                    }

                    mQuery(\x27#liveModeButton\x27).data(\x27max-id\x27, response.maxId);
                }
            }

            if (typeof IdleTimer != \x27undefined\x27 && !IdleTimer.isIdle()) {
                // Remove highlighted classes
                if (response.indexMode == \x27list\x27) {
                    mQuery(\x27#leadTable tr.warning\x27).each(function() {
                        var that = this;
                        setTimeout(function() {
                            mQuery(that).removeClass(\x27warning\x27, 1000)
                        }, 5000);
                    });
                } else {
                    mQuery(\x27.shuffle-grid .highlight\x27).each(function() {
                        var that = this;
                        setTimeout(function() {
                            mQuery(that).removeClass(\x27highlight\x27, 1000, function() {
                                mQuery(that).css(\x27border-top-color\x27, mQuery(that).data(\x27color\x27));
                            })
                        }, 5000);
                    });
                }
            }

            if (response.maxId) {
                mQuery(\x27#liveModeButton\x27).data(\x27max-id\x27, response.maxId);
            }

            Mautic.moderatedIntervalCallbackIsComplete(\x27leadListLiveUpdate\x27);
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);

            Mautic.moderatedIntervalCallbackIsComplete(\x27leadListLiveUpdate\x27);
        }
    });
};

Mautic.toggleAnonymousLeads = function() {
    var searchValue = mQuery(\x27#list-search\x27).typeahead(\x27val\x27);
    var string      = mQuery(\x27#anonymousLeadButton\x27).data(\x27anonymous\x27).toLowerCase();

    if (searchValue.toLowerCase().indexOf(\x27!\x27 + string) == 0) {
        searchValue = searchValue.replace(\x27!\x27 + string, string);
        mQuery(\x27#anonymousLeadButton\x27).addClass(\x27btn-primary\x27);
    } else if (searchValue.toLowerCase().indexOf(string) == -1) {
        if (searchValue) {
            searchValue = searchValue + \x27 \x27 + string;
        } else {
            searchValue = string;
        }
        mQuery(\x27#anonymousLeadButton\x27).addClass(\x27btn-primary\x27);
    } else {
        searchValue = mQuery.trim(searchValue.replace(string, \x27\x27));
        mQuery(\x27#anonymousLeadButton\x27).removeClass(\x27btn-primary\x27);
    }
    searchValue = searchValue.replace(\"  \", \" \");
    Mautic.setSearchFilter(null, \x27list-search\x27, searchValue);
};

Mautic.getLeadEmailContent = function (el) {
    var id = (mQuery.type( el ) === \"string\") ? el : mQuery(el).attr(\x27id\x27);
    Mautic.activateLabelLoadingIndicator(id);

    var inModal = mQuery(\x27#\x27+id).closest(\x27modal\x27).length;
    if (inModal) {
        mQuery(\x27#MauticSharedModal .btn-primary\x27).prop(\x27disabled\x27, true);
    }

    Mautic.ajaxActionRequest(\x27lead:getEmailTemplate\x27, {\x27template\x27: mQuery(el).val()}, function(response) {
        if (inModal) {
            mQuery(\x27#MauticSharedModal .btn-primary\x27).prop(\x27disabled\x27, false);
        }
        var idPrefix = id.replace(\x27templates\x27, \x27\x27);
        var bodyEl = (mQuery(\x27#\x27+idPrefix+\x27message\x27).length) ? \x27#\x27+idPrefix+\x27message\x27 : \x27#\x27+idPrefix+\x27body\x27;

        ckEditors.get( mQuery(bodyEl)[0] ).setData(response.body);

        mQuery(bodyEl).val(response.body);
        mQuery(\x27#\x27+idPrefix+\x27subject\x27).val(response.subject);

        Mautic.removeLabelLoadingIndicator();
    }, false, false, \"GET\");
};

Mautic.updateLeadTags = function () {
    Mautic.activateLabelLoadingIndicator(\x27lead_tags_tags\x27);
    var formData = mQuery(\x27form[name=\"lead_tags\"]\x27).serialize();
    Mautic.ajaxActionRequest(\x27lead:updateLeadTags\x27, formData, function(response) {
        if (response.tags) {
            mQuery(\x27#lead_tags_tags\x27).html(response.tags);
            mQuery(\x27#lead_tags_tags\x27).trigger(\x27chosen:updated\x27);
        }
        Mautic.removeLabelLoadingIndicator();
    });
};

Mautic.createLeadTag = function (el) {
    var newFound = false;
    mQuery(\x27#\x27 + mQuery(el).attr(\x27id\x27) + \x27 :selected\x27).each(function(i, selected) {
        if (!mQuery.isNumeric(mQuery(selected).val())) {
            newFound = true;
        }
    });

    if (!newFound) {
        return;
    }

    Mautic.activateLabelLoadingIndicator(mQuery(el).attr(\x27id\x27));

    var tags = JSON.stringify(mQuery(el).val());

    Mautic.ajaxActionRequest(\x27lead:addLeadTags\x27, {tags: tags}, function(response) {
        if (response.tags) {
            mQuery(\x27#\x27 + mQuery(el).attr(\x27id\x27)).html(response.tags);
            mQuery(\x27#\x27 + mQuery(el).attr(\x27id\x27)).trigger(\x27chosen:updated\x27);
        }

        Mautic.removeLabelLoadingIndicator();
    });
};

Mautic.createLeadUtmTag = function (el) {
    var newFound = false;
    mQuery(\x27#\x27 + mQuery(el).attr(\x27id\x27) + \x27 :selected\x27).each(function(i, selected) {
        if (!mQuery.isNumeric(mQuery(selected).val())) {
            newFound = true;
        }
    });

    if (!newFound) {
        return;
    }

    Mautic.activateLabelLoadingIndicator(mQuery(el).attr(\x27id\x27));

    var utmtags = JSON.stringify(mQuery(el).val());

    Mautic.ajaxActionRequest(\x27lead:addLeadUtmTags\x27, {utmtags: utmtags}, function(response) {
        if (response.tags) {
            mQuery(\x27#\x27 + mQuery(el).attr(\x27id\x27)).html(response.utmtags);
            mQuery(\x27#\x27 + mQuery(el).attr(\x27id\x27)).trigger(\x27chosen:updated\x27);
        }

        Mautic.removeLabelLoadingIndicator();
    });
};

Mautic.leadBatchSubmit = function() {
    if (Mautic.batchActionPrecheck()) {
        if (mQuery(\x27#lead_batch_remove\x27).val() || mQuery(\x27#lead_batch_add\x27).val() || mQuery(\x27#lead_batch_dnc_reason\x27).length || mQuery(\x27#lead_batch_stage_addstage\x27).length || mQuery(\x27#lead_batch_owner_addowner\x27).length || mQuery(\x27#contact_channels_ids\x27).length || mQuery(\x27#batch_tag_tags_add_tags\x27).val() || mQuery(\x27#batch_tag_tags_remove_tags\x27).val()) {
            var ids = Mautic.getCheckedListIds(false, true);

            if (mQuery(\x27#lead_batch_ids\x27).length) {
                mQuery(\x27#lead_batch_ids\x27).val(ids);
            } else if (mQuery(\x27#lead_batch_dnc_reason\x27).length) {
                mQuery(\x27#lead_batch_dnc_ids\x27).val(ids);
            } else if (mQuery(\x27#lead_batch_stage_addstage\x27).length) {
                mQuery(\x27#lead_batch_stage_ids\x27).val(ids);
            } else if (mQuery(\x27#lead_batch_owner_addowner\x27).length) {
                mQuery(\x27#lead_batch_owner_ids\x27).val(ids);
            } else if (mQuery(\x27#contact_channels_ids\x27).length) {
                mQuery(\x27#contact_channels_ids\x27).val(ids);
            } else if (mQuery(\x27#batch_tag_ids\x27).length) {
                mQuery(\x27#batch_tag_ids\x27).val(ids);
            }

            return true;
        }

    }

    mQuery(\x27#MauticSharedModal\x27).modal(\x27hide\x27);

    return false;
};

Mautic.updateLeadFieldValues = function (field) {
    mQuery(\x27.condition-custom-date-row\x27).hide();
    Mautic.updateFieldOperatorValue(field, \x27lead:updateLeadFieldValues\x27, Mautic.updateLeadFieldValueOptions, [true]);
};

Mautic.updateLeadFieldValueOptions = function (field, updating) {
    var fieldId = mQuery(field).attr(\x27id\x27);
    var fieldPrefix = fieldId.slice(0, -5);

    if (\x27date\x27 === mQuery(\x27#\x27+fieldPrefix + \x27operator\x27).val()) {
        var customOption = mQuery(field).find(\x27option[data-custom=1]\x27);
        var value        = mQuery(field).val();

        var customSelected = mQuery(customOption).prop(\x27selected\x27);
        if (customSelected) {
            if (!updating) {
                // -/+ P/PT number unit
                var regex = /(\\+|-)(PT?)([0-9]*)([DMHY])\$/g;
                var match = regex.exec(value);
                if (match) {
                    var interval = (\x27-\x27 === match[1]) ? match[1] + match[3] : match[3];
                    var unit = (\x27PT\x27 === match[2] && \x27M\x27 === match[4]) ? \x27i\x27 : match[4];

                    mQuery(\x27#lead-field-custom-date-interval\x27).val(interval);
                    mQuery(\x27#lead-field-custom-date-unit\x27).val(unit.toLowerCase());
                }
            } else {
                var interval = mQuery(\x27#lead-field-custom-date-interval\x27).val();
                var unit = mQuery(\x27#lead-field-custom-date-unit\x27).val();

                // Convert interval/unit into PHP a DateInterval format
                var prefix = (\"i\" == unit || \"h\" == unit) ? \"PT\" : \"P\";
                // DateInterval uses M for minutes instead of i
                if (\"i\" === unit) {
                    unit = \"m\";
                }

                unit = unit.toUpperCase();

                var operator = \"+\";
                if (parseInt(interval) < 0) {
                    operator = \"-\";
                    interval = -1 * parseInt(interval);
                }
                var newValue = operator + prefix + interval + unit;
                customOption.attr(\x27value\x27, newValue);
            }
            mQuery(\x27.condition-custom-date-row\x27).show();
        } else {
            mQuery(\x27.condition-custom-date-row\x27).hide();
        }
    } else {
        mQuery(\x27.condition-custom-date-row\x27).hide();
    }
};

Mautic.toggleTimelineMoreVisiblity = function (el) {
    if (mQuery(el).is(\x27:visible\x27)) {
        mQuery(el).slideUp(\x27fast\x27);
        mQuery(el).next().text(mauticLang[\x27showMore\x27]);
    } else {
        mQuery(el).slideDown(\x27fast\x27);
        mQuery(el).next().text(mauticLang[\x27hideMore\x27]);
    }
};

Mautic.displayUniqueIdentifierWarning = function (el) {
    if (mQuery(el).val() === \"0\") {
        mQuery(\x27.unique-identifier-warning\x27).fadeOut(\x27fast\x27);
    } else {
        mQuery(\x27.unique-identifier-warning\x27).fadeIn(\x27fast\x27);
    }
};

Mautic.initUniqueIdentifierFields = function() {
    var uniqueFields = mQuery(\x27[data-unique-identifier]\x27);
    if (uniqueFields.length) {
        uniqueFields.on(\x27change\x27, function() {
            var input = mQuery(this);
            var request = {
                field: input.data(\x27unique-identifier\x27),
                value: input.val(),
                ignore: mQuery(\x27#lead_unlockId\x27).val()
            };
            Mautic.ajaxActionRequest(\x27lead:getLeadIdsByFieldValue\x27, request, function(response) {
                if (response.items !== \x27undefined\x27 && response.items.length) {
                    var warning = mQuery(\x27<div class=\"exists-warning\" />\x27).text(response.existsMessage);
                    mQuery.each(response.items, function(i, item) {
                        if (i > 0) {
                            warning.append(mQuery(\x27<span>, </span>\x27));
                        }

                        var link = mQuery(\x27<a/>\x27)
                            .attr(\x27href\x27, item.link)
                            .attr(\x27target\x27, \x27_blank\x27)
                            .text(item.name+\x27 (\x27+item.id+\x27)\x27);
                        warning.append(link);
                    });
                    warning.appendTo(input.parent());
                } else {
                    input.parent().find(\x27div.exists-warning\x27).remove();
                }
            }, false, false, \"GET\");
        });
    }
};

Mautic.updateFilterPositioning = function (el) {
    var \$el       = mQuery(el);
    var \$parentEl = \$el.closest(\x27.filter--row\x27);
    var list      = \$parentEl.parent().children(\x27.filter--row\x27);
    const isFirst = list.index(\$parentEl) === 0;

    if (isFirst) {
        \$el.val(\x27and\x27);
    }

    if (\$el.val() === \x27and\x27 && !isFirst) {
        \$parentEl.addClass(\x27in-group\x27);
    } else {
        \$parentEl.removeClass(\x27in-group\x27);
    }
};

Mautic.setAsPrimaryCompany = function (companyId,leadId){
    Mautic.ajaxActionRequest(\x27lead:setAsPrimaryCompany\x27, {\x27companyId\x27: companyId, \x27leadId\x27: leadId}, function(response) {
        if (response.success) {
            // Update the company icon
            mQuery(\x27.panel-companies .ri-user-star-fill\x27).removeClass(\x27ri-user-star-fill\x27);
            mQuery(\x27.panel-companies .contained-list-item__content[href\$=\"/\x27 + response.newPrimary + \x27\"]\x27).find(\x27i\x27).addClass(\x27ri-user-star-fill\x27);
        }
    });
};

Mautic.handleAssetDownloadSearch = function(filterNum, fieldObject, fieldAlias, operator, resultHtml, search) {
    var assetDownloadFilter = mQuery(\x27#leadlist_filters_\x27 + filterNum + \x27_properties_filter\x27);
    var assetDownloadInput = mQuery(\x27#leadlist_filters_\x27 + filterNum + \x27_properties input\x27);
    var assetDownloadProperties = mQuery(\x27#leadlist_filters_\x27 + filterNum + \x27_properties\x27);
    assetDownloadFilter.on(\x27chosen:no_results\x27, function () {
        var search = assetDownloadInput.val();
        mQuery(\x27#leadlist_filters_\x27 + filterNum + \x27_properties .chosen-drop\x27).remove();
        clearTimeout(mQuery.data(this, \x27timer\x27));
        var existingOptions = mQuery(\x27#leadlist_filters_\x27 + filterNum + \x27_properties_filter option\x27);
        mQuery(assetDownloadProperties).data(\x27existing-options\x27, existingOptions);
        mQuery(this).data(\x27timer\x27, setTimeout(function () {
            assetDownloadInput.width(\x27auto\x27).prop(\x27disabled\x27, true).val(Mautic.translate(\x27mautic.core.lookup.loading_data\x27));
            Mautic.loadFilterForm(filterNum, fieldObject, fieldAlias, operator, resultHtml, search)
        }, 1000, search))
    });
    var existingOptions = mQuery(assetDownloadProperties).data(\x27existing-options\x27);
    assetDownloadFilter.append(existingOptions);
    assetDownloadFilter.trigger(\x27chosen:updated\x27);
    if (mQuery(\x27#leadlist_filters_\x27 + filterNum + \x27_properties_filter option\x27).length === 0 ) {
        assetDownloadInput.val(mauticLang[\x27chosenNoResults\x27]);
    }
    else if (search !== null) {
        assetDownloadFilter.trigger(\x27chosen:open.chosen\x27)
    }
};

Mautic.listOnLoad = function(container, response) {
    Mautic.loadAndProcessPageContent(\x27#contacts-container\x27);

    const segmentDependenciesTab = mQuery(\x27a#segment-dependencies\x27);
    let segmentDependenciesLoaded = false;
    let jsPlumbData = null;

    if (segmentDependenciesTab.length) {
        mQuery(document).on(\x27shown.bs.tab\x27, \x27a[data-toggle=\"tab\"]\x27, function (e) {
            if (!mQuery(e.target).attr(\x27id\x27) === \x27segment-dependencies\x27) {
                return;
            }

            if (!segmentDependenciesLoaded) {
                segmentDependenciesLoaded = true;
                mQuery.ajax({
                    showLoadingBar: true,
                    url: mauticAjaxUrl,
                    type: \x27GET\x27,
                    data: {
                        action: \x27lead:getSegmentDependencyTree\x27,
                        id: mQuery(\x27input#entityId\x27).val()
                    },
                    dataType: \x27json\x27,
                    success: function (response) {
                        Mautic.stopPageLoadingBar();
                        Mautic.renderSegmentTree(\x27#segment-dependencies-container\x27, response);
                        jsPlumbData = response;
                    },
                    error: function (request, textStatus, errorThrown) {
                        Mautic.processAjaxError(request, textStatus, errorThrown);
                    }
                });
            } else if (jsPlumbData) {
                Mautic.renderSegmentTree(\x27#segment-dependencies-container\x27, jsPlumbData);
            }
        });

        mQuery(document).on(\x27hide.bs.tab\x27, \x27a[data-toggle=\"tab\"]\x27, function (e) {
            if (!mQuery(e.target).attr(\x27id\x27) !== \x27segment-dependencies\x27) {
                Mautic.cleanSegmentDependencies();
            }
        });
    }
};

Mautic.listOnUnload = function() {
    Mautic.cleanSegmentDependencies();
}

/**
 *  JsPlumb has a problem with z-index when using tabs or change content by ajax so we need to re-initialize it.
 */
Mautic.cleanSegmentDependencies = function() {
    mQuery(\x27.jtk-connector\x27).remove();
    mQuery(\x27#segment-dependencies-container\x27).empty();
}

Mautic.renderSegmentTree = function(containerId, data) {
    Mautic.cleanSegmentDependencies(); // Make sure there is no tree rendered already

    const plumbInstance = jsPlumb.getInstance({
        elementsDraggable:false,
        container: document.querySelector(containerId)
    });

    const wrapper = mQuery(containerId);
    const nodes = {};

    for (let level = 0; level < data.levels.length; level++) {
        const row = mQuery(\x27<div class=\"segment-level\" id=\"segment-level-\x27+level+\x27\"></div>\x27);
        wrapper.append(row);
        for (let index = 0; index < data.levels[level].nodes.length; index++) {
            const nodeData = data.levels[level].nodes[index];
            const node = Mautic.buildSegmentDependencyNode(nodeData);
            row.append(node);
            nodes[nodeData[\x27id\x27]] = node;
        }
    }

    for (let index = 0; index < data.edges.length; index++) {
        const edge = data.edges[index];
        plumbInstance.connect({
            source:nodes[edge.source],
            target:nodes[edge.target],
            connector: \x27Flowchart\x27,
            anchor: [\x27Top\x27, \x27Bottom\x27],
            endpoint:\"Blank\",
        });
    }

    return plumbInstance;
}

Mautic.buildSegmentDependencyNode = function(nodeData) {
    let message = \x27\x27;
    let hasMessageClass = \x27\x27;

    if (nodeData[\x27message\x27]) {
        message = \x27<span class=\"segment-dependency-message text-danger\">\x27+nodeData[\x27message\x27]+\x27</span>\x27;
        hasMessageClass = \x27 has-message\x27;
    }

    const link = \x27<a href=\"\x27+nodeData[\x27link\x27]+\x27\" data-toggle=\"ajax\">\x27+nodeData[\x27name\x27]+\x27</a>\x27;

    const node = mQuery(\x27<div class=\"segment-node\x27+hasMessageClass+\x27\" id=\"segment-node\x27+nodeData[\x27id\x27]+\x27\">\x27+link+message+\x27</div>\x27);

    return node;
}

Mautic.loadAndProcessPageContent = function(containerId) {
    const container = mQuery(containerId);

    // Load the contacts only if the container exists.
    if (!container.length) {
        return;
    }

    const segmentContactUrl = container.data(\x27target-url\x27);
    mQuery.get(segmentContactUrl, function(response) {
        response.target = containerId;
        Mautic.processPageContent(response);
    });
};

Mautic.lazyLoadContactStatsOnLeadLoad = function() {
    const containerId = \x27#lead-stats\x27;
    const container = mQuery(containerId);

    // Load the contact stats only if the container exists.
    if (!container.length) {
        return;
    }

    const contactStatsUrl = container.data(\x27target-url\x27);
    mQuery.get(contactStatsUrl, function(response) {
        response.target = containerId;
        Mautic.processPageContent(response);
    });
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/Assets/js/lead.js";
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
        return new Source("", "@bundles/LeadBundle/Assets/js/lead.js", "/var/www/html/mautic/app/bundles/LeadBundle/Assets/js/lead.js");
    }
}
