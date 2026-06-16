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

/* @bundles/CoreBundle/Assets/js/9.modals.js */
class __TwigTemplate_11c5c8245443603864e7eec467b21088 extends Template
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
        yield "Mautic.modalContentXhr = {};
Mautic.activeModal = \x27\x27;
Mautic.backgroundedModal = \x27\x27;

/**
 * Load a modal with ajax content
 *
 * @param el
 * @param event
 *
 * @returns {boolean}
 */
Mautic.ajaxifyModal = function (el, event) {
    let element = mQuery(el);

    if (element.hasClass(\x27disabled\x27)) {
        return false;
    }

    mQuery(\x27body\x27).addClass(\x27noscroll\x27);

    let target = element.attr(\x27data-target\x27);
    let route = element.attr(\x27data-href\x27) ? element.attr(\x27data-href\x27) : element.attr(\x27href\x27);

    if (route.indexOf(\x27javascript\x27) >= 0) {
        return false;
    }

    let method = element.attr(\x27data-method\x27) ? element.attr(\x27data-method\x27) : \x27GET\x27;
    let header = element.attr(\x27data-header\x27);
    let footer = element.attr(\x27data-footer\x27);
    let modalOpenCallback = element.attr(\x27data-modal-open-callback\x27) ? element.attr(\x27data-modal-open-callback\x27) : null;
    let modalCloseCallback = element.attr(\x27data-modal-close-callback\x27) ? element.attr(\x27data-modal-close-callback\x27) : null;
    let preventDismissal = element.attr(\x27data-prevent-dismiss\x27);
    let formData = element.data(\x27form-data\x27) ? element.data(\x27form-data\x27) : {};

    if (preventDismissal) {
        // Reset
        element.removeAttr(\x27data-prevent-dismiss\x27);
    }

    /*
     * If we have an onLoadCallback, proxy it through this function so that
     * we can pass the element to the callback. The callback must exist on
     * the window.Mautic object.
     */
    let modalOpenCallbackReal = null;
    if (modalOpenCallback && window[\"Mautic\"].hasOwnProperty(modalOpenCallback)) {
        modalOpenCallbackReal = function() {
            Mautic[modalOpenCallback](el);
        };
    }

    let modalCloseCallbackReal = null;
    if (modalCloseCallback && window[\"Mautic\"].hasOwnProperty(modalOpenCallback)) {
        modalCloseCallbackReal = function() {
            Mautic[modalCloseCallback](el);
        };
    }

    Mautic.loadAjaxModal(target, route, method, header, footer, preventDismissal, modalOpenCallbackReal, modalCloseCallbackReal, formData);
};

/**
 * Retrieve ajax content for modal
 * @param target
 * @param route
 * @param method
 * @param header
 * @param footer
 * @param preventDismissal
 * @param modalOpenCallback
 * @param modalCloseCallback
 * @param formData
 */
Mautic.loadAjaxModal = function (target, route, method, header, footer, preventDismissal, modalOpenCallback, modalCloseCallback, formData = {}) {
    let element = mQuery(target);

    if (element.find(\x27.loading-placeholder\x27).length) {
        element.find(\x27.loading-placeholder\x27).removeClass(\x27hide\x27);
        element.find(\x27.modal-body-content\x27).addClass(\x27hide\x27);

        if (element.find(\x27.modal-loading-bar\x27).length) {
            element.find(\x27.modal-loading-bar\x27).addClass(\x27active\x27);
        }
    }

    if (footer == \x27false\x27) {
        element.find(\".modal-footer\").addClass(\x27hide\x27);
    }

    //move the modal to the body tag to get around positioned div issues
    element.one(\x27show.bs.modal\x27, function () {
        if (header) {
            // use text instead of html method to prevent XSS
            element.find(\".modal-title\").text(header);
        }

        if (footer && footer != \x27false\x27) {
            element.find(\".modal-footer\").html(header);
        }

        if (modalOpenCallback) {
            modalOpenCallback();
        }
    });

    //clean slate upon close
    element.one(\x27hidden.bs.modal\x27, function () {
        if (typeof Mautic.modalContentXhr[target] != \x27undefined\x27) {
            Mautic.modalContentXhr[target].abort();
            delete Mautic.modalContentXhr[target];
        }

        mQuery(\x27body\x27).removeClass(\x27noscroll\x27);

        let response = {};
        if (Mautic.modalMauticContent) {
            response.mauticContent = Mautic.modalMauticContent;
            delete Mautic.modalMauticContent;
        }

        if (modalCloseCallback) {
            modalCloseCallback();
        }

        //unload
        Mautic.onPageUnload(target, response);

        Mautic.resetModal(target);
    });

    // Check if dismissal is allowed
    if (typeof element.data(\x27bs.modal\x27) !== \x27undefined\x27 && typeof element.data(\x27bs.modal\x27).options !== \x27undefined\x27) {
        if (preventDismissal) {
            element.data(\x27bs.modal\x27).options.keyboard = false;
            element.data(\x27bs.modal\x27).options.backdrop = \x27static\x27;
        } else {
            element.data(\x27bs.modal\x27).options.keyboard = true;
            element.data(\x27bs.modal\x27).options.backdrop = true;
        }
    } else {
        if (preventDismissal) {
            element.modal({
                backdrop: \x27static\x27,
                keyboard: false
            });
        } else {
            element.modal({
                backdrop: true,
                keyboard: true
            });
        }
    }

    Mautic.showModal(target);

    if (typeof Mautic.modalContentXhr == \x27undefined\x27) {
        Mautic.modalContentXhr = {};
    } else if (typeof Mautic.modalContentXhr[target] != \x27undefined\x27) {
        Mautic.modalContentXhr[target].abort();
    }

    Mautic.modalContentXhr[target] = mQuery.ajax({
        url: route,
        type: method,
        dataType: \"json\",
        data: formData,
        success: function (response) {
            if (response) {
                Mautic.processModalContent(response, target);
            }
            Mautic.stopIconSpinPostEvent();
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown, null, target);
            Mautic.stopIconSpinPostEvent();
        },
        complete: function () {
            Mautic.stopModalLoadingBar(target);
            delete Mautic.modalContentXhr[target];
        }
    });
};

/**
 * Clears content from a shared modal
 * @param target
 */
Mautic.resetModal = function (target) {
    if (mQuery(target).hasClass(\x27in\x27)) {
        return;
    }

    mQuery(target + \" .modal-title\").html(\x27\x27);
    mQuery(target + \" .modal-body-content\").html(\x27\x27);

    if (mQuery(target + \" loading-placeholder\").length) {
        mQuery(target + \" loading-placeholder\").removeClass(\x27hide\x27);
    }
    if (mQuery(target + \" .modal-footer\").length) {
        var hasFooterButtons = mQuery(target + \" .modal-footer .modal-form-buttons\").length;
        mQuery(target + \" .modal-footer\").html(\x27\x27);
        if (hasFooterButtons) {
            //add footer buttons
            mQuery(\x27<div class=\"modal-form-buttons\" />\x27).appendTo(target + \" .modal-footer\");
        }
        mQuery(target + \" .modal-footer\").removeClass(\x27hide\x27);
    }
};

/**
 * Handles modal content post ajax request
 * @param response
 * @param target
 */
Mautic.processModalContent = function (response, target) {
    Mautic.stopIconSpinPostEvent();

    if (response.error) {
        if (response.errors) {
            alert(response.errors[0].message);
        } else if (response.error.message) {
            alert(response.error.message);
        } else {
            alert(response.error);
        }

        return;
    }

    if (response.sessionExpired || (response.closeModal && response.newContent && !response.updateModalContent)) {
        mQuery(target).modal(\x27hide\x27);
        mQuery(\x27body\x27).removeClass(\x27modal-open\x27);
        mQuery(\x27.modal-backdrop\x27).remove();
        //assume the content is to refresh main app
        Mautic.processPageContent(response);
    } else {

        if (response.notifications) {
            Mautic.setNotifications(response.notifications);
        }

        if (response.callback) {
            window[\"Mautic\"][response.callback].apply(\x27window\x27, [response]);
            return;
        }

        if (response.target) {
            mQuery(response.target).html(response.newContent);

            //activate content specific stuff
            Mautic.onPageLoad(response.target, response, true);
        } else if (response.newContent) {
            //load the content
            if (mQuery(target + \x27 .loading-placeholder\x27).length) {
                mQuery(target + \x27 .loading-placeholder\x27).addClass(\x27hide\x27);
                mQuery(target + \x27 .modal-body-content\x27).html(response.newContent);
                mQuery(target + \x27 .modal-body-content\x27).removeClass(\x27hide\x27);
            } else {
                mQuery(target + \x27 .modal-body\x27).html(response.newContent);
            }
        }

        //activate content specific stuff
        Mautic.onPageLoad(target, response, true);
        Mautic.modalMauticContent = false;
        if (response.closeModal) {
            mQuery(\x27body\x27).removeClass(\x27noscroll\x27);
            mQuery(target).modal(\x27hide\x27);

            if (!response.updateModalContent) {
                Mautic.onPageUnload(target, response);
            }
        } else {
            // Note for the hidden event
            Mautic.modalMauticContent = response.mauticContent ? response.mauticContent : false;
        }
    }
};

/**
 * Display confirmation modal
 */
Mautic.showConfirmation = function (el, customMessage) {
    var precheck = mQuery(el).data(\x27precheck\x27);

    if (precheck) {
        if (typeof precheck == \x27function\x27) {
            if (!precheck()) {
                return;
            }
        } else if (typeof Mautic[precheck] == \x27function\x27) {
            if (!Mautic[precheck]()) {
                return;
            }
        }
    }

    var message = customMessage ?? mQuery(el).data(\x27message\x27);
    var confirmText = mQuery(el).data(\x27confirm-text\x27);
    var confirmAction = mQuery(el).attr(\x27href\x27);
    var confirmCallback = mQuery(el).data(\x27confirm-callback\x27);
    var cancelText = mQuery(el).data(\x27cancel-text\x27);
    var cancelCallback = mQuery(el).data(\x27cancel-callback\x27);
    const confirmBtnClass = mQuery(el).data(\x27confirm-btn-class\x27)
        ? mQuery(el).data(\x27confirm-btn-class\x27) : \x27btn btn-danger\x27;

    var confirmContainer = mQuery(\"<div />\").attr({\"class\": \"modal fade confirmation-modal\"});
    var confirmDialogDiv = mQuery(\"<div />\").attr({\"class\": \"modal-dialog\"});
    var confirmContentDiv = mQuery(\"<div />\").attr({\"class\": \"modal-content\"});
    var confirmFooterDiv = mQuery(\"<div />\").attr({\"class\": \"modal-body text-center\"});
    var confirmHeaderDiv = mQuery(\"<div />\").attr({\"class\": \"modal-header\"});
    confirmHeaderDiv.append(mQuery(\x27<h4 />\x27).attr({\"class\": \"modal-title\"}).text(message));
    var confirmButton = mQuery(\x27<button type=\"button\" />\x27)
        .attr(\"id\", \"confirm\")
        .addClass(confirmBtnClass)
        .css(\"marginRight\", \"5px\")
        .css(\"marginLeft\", \"5px\")
        .click(function () {
            if (typeof Mautic[confirmCallback] === \"function\") {
                window[\"Mautic\"][confirmCallback].apply(\x27window\x27, [confirmAction, el]);
            }
        })
        .html(confirmText);
    if (cancelText) {
        var cancelButton = mQuery(\x27<button type=\"button\" />\x27)
            .addClass(\"btn btn-primary\")
            .click(function () {
                if (cancelCallback && typeof Mautic[cancelCallback] === \"function\") {
                    window[\"Mautic\"][cancelCallback].apply(\x27window\x27, [el]);
                } else {
                    Mautic.dismissConfirmation();
                }
            })
            .html(cancelText);
    }

    if (typeof cancelButton != \x27undefined\x27) {
        confirmFooterDiv.append(cancelButton);
    }

    if (confirmText) {
        confirmFooterDiv.append(confirmButton);
    }

    confirmContentDiv.append(confirmHeaderDiv);
    confirmContentDiv.append(confirmFooterDiv);

    confirmContainer.append(confirmDialogDiv.append(confirmContentDiv));
    mQuery(\x27body\x27).append(confirmContainer);

    mQuery(\x27.confirmation-modal\x27).on(\x27hidden.bs.modal\x27, function () {
        mQuery(this).remove();
    });

    mQuery(\x27.confirmation-modal\x27).modal(\x27show\x27);
};

/**
 * Dismiss confirmation modal
 */
Mautic.dismissConfirmation = function () {
    if (mQuery(\x27.confirmation-modal\x27).length) {
        mQuery(\x27.confirmation-modal\x27).modal(\x27hide\x27);
    }
};

/**
 * Close the given modal and redirect to a URL
 *
 * @param el
 * @param url
 */
Mautic.closeModalAndRedirect = function(el, url) {
    Mautic.startModalLoadingBar(el);

    Mautic.loadContent(url);

    mQuery(\x27body\x27).removeClass(\x27noscroll\x27);
};

/**
 * Open modal route when a specific value is selected from a select list
 *
 * @param el
 * @param url
 * @param header
 */
Mautic.loadAjaxModalBySelectValue = function (el, value, route, header) {
    var selectVal = mQuery(el).val();
    var hasValue = (selectVal == value);
    if (!hasValue && mQuery.isArray(selectVal)) {
        hasValue = (mQuery.inArray(value, selectVal) !== -1);
    }
    if (hasValue) {
        // Remove it from the select
        route = route + (route.indexOf(\x27?\x27) > -1 ? \x27&\x27 : \x27?\x27) + \x27modal=1&contentOnly=1&updateSelect=\x27 + mQuery(el).attr(\x27id\x27);
        mQuery(el).find(\x27option[value=\"\x27 + value + \x27\"]\x27).prop(\x27selected\x27, false);
        mQuery(el).trigger(\"chosen:updated\");
        Mautic.loadAjaxModal(\x27#MauticSharedModal\x27, route, \x27get\x27, header);
    }
};

/**
 * Push active modal to the background and bring it back once this one closes
 *
 * @param target
 */
Mautic.showModal = function(target) {
    if (mQuery(\x27.modal.in\x27).length) {
        // another modal is activated so let\x27s stack

        // is this modal within another modal?
        if (mQuery(target).closest(\x27.modal\x27).length) {
            // the modal has to be moved outside of it\x27s parent for this to work so take note where it needs to
            // moved back to
            mQuery(\x27<div />\x27).attr(\x27data-modal-placeholder\x27, target).insertAfter(mQuery(target));

            mQuery(target).attr(\x27data-modal-moved\x27, 1);

            mQuery(target).appendTo(\x27body\x27);
        }

        var activeModal = mQuery(\x27.modal.in .modal-dialog:not(:has(.aside))\x27).parents(\x27.modal\x27).last(),
            targetModal  = mQuery(target);

        if (activeModal.length && activeModal.attr(\x27id\x27) !== targetModal.attr(\x27id\x27)) {
            targetModal.attr(\x27data-previous-modal\x27, \x27#\x27+activeModal.attr(\x27id\x27));
            activeModal.find(\x27.modal-dialog\x27).addClass(\x27aside\x27);
            var stackedDialogCount = mQuery(\x27.modal.in .modal-dialog.aside\x27).length;
            if (stackedDialogCount <= 5) {
                activeModal.find(\x27.modal-dialog\x27).addClass(\x27aside-\x27 + stackedDialogCount);
            }

            mQuery(target).on(\x27hide.bs.modal\x27, function () {
                var modal = mQuery(this);
                var previous = modal.attr(\x27data-previous-modal\x27);

                if (previous) {
                    mQuery(previous).find(\x27.modal-dialog\x27).removeClass(\x27aside\x27);
                    mQuery(modal).attr(\x27data-previous-modal\x27, undefined);
                }

                if (mQuery(modal).attr(\x27data-modal-moved\x27)) {
                    mQuery(\x27[data-modal-placeholder]\x27).replaceWith(mQuery(modal));
                    mQuery(modal).attr(\x27data-modal-moved\x27, undefined);
                }
            });
        }
    }

    mQuery(target).modal(\x27show\x27);
};


";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/9.modals.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/9.modals.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/9.modals.js");
    }
}
