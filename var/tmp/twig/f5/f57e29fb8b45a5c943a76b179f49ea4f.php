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

/* @bundles/CampaignBundle/Assets/js/campaign-event-delete-modal.js */
class __TwigTemplate_5eec4416061bec18c6eb67035a76ba7d extends Template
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
        yield "Mautic.changeIconToSpinner = function(iconElement) {
    if (iconElement && iconElement.length) {
        iconElement.removeClass(\x27fa-times\x27).addClass(\x27fa-spinner fa-spin\x27);
    }
};

Mautic.campaignEventDeleteModal = {
    modal: null,
    confirmButton: null,
    finalConfirmButton: null,
    cancelButton: null,
    redirectSelect: null,
    redirectLabel: null,
    warningDiv: null,

    /**
     * Initialize the event delete modal functionality
     */
    init: function() {
        this.modal = mQuery(\x27#campaignEventDeleteModal\x27);
        this.confirmButton = mQuery(\x27#campaignEventDeleteConfirm\x27);
        this.finalConfirmButton = mQuery(\x27#campaignEventDeleteFinalConfirm\x27);
        this.cancelButton = mQuery(\x27#campaignEventDeleteCancel\x27);
        this.redirectSelect = mQuery(\x27#campaignEventDeleteRedirect\x27);
        this.redirectLabel = mQuery(\x27#campaignEventDeleteRedirectLabel\x27);
        this.warningDiv = mQuery(\x27#campaignEventDeleteWarning\x27);

        // Configure modal options for better UX
        this.modal.modal({
            show: false,       // Don\x27t show on initialization
            backdrop: true,    // Allow clicking outside to close
            keyboard: true     // Allow ESC key to close
        });

        // Make sure any existing event handlers are removed
        this.finalConfirmButton.off(\x27click\x27);
        this.confirmButton.off(\x27click\x27);
        this.cancelButton.off(\x27click\x27);
        this.modal.off(\x27hidden.bs.modal\x27);

        // Handle the initial \"Redirect Event\" button click
        this.confirmButton.on(\x27click\x27, () => {
            // If the button is disabled (as in the case of the last event), do nothing
            if (this.confirmButton.prop(\x27disabled\x27)) {
                return;
            }

            const selectedEventId = this.redirectSelect.val();

            // Since we\x27re now enforcing redirection is always required, validate selection
            if (!selectedEventId) {
                this.redirectSelect.addClass(\x27error\x27);
                this.warningDiv.removeClass(\x27alert-warning\x27).addClass(\x27alert-danger\x27).show();
                this.warningDiv.find(\x27.warning-message\x27).html(
                    Mautic.translate(\x27mautic.campaign.event.delete.select_redirect\x27)
                );

                // Hide confirmation/cancel buttons in error state
                this.finalConfirmButton.hide();
                this.cancelButton.hide();
                return;
            }

            this.redirectSelect.removeClass(\x27error\x27);
            this.warningDiv.removeClass(\x27alert-danger\x27).addClass(\x27alert-warning\x27);

            // Disable the \"Redirect Event\" button while showing confirmation
            this.confirmButton.prop(\x27disabled\x27, true);

            // Show warning message with confirmation/cancel buttons
            const warningMessage = Mautic.translate(\x27mautic.campaign.event.delete.confirmation\x27);

            this.warningDiv.find(\x27.warning-message\x27).text(warningMessage);
            this.warningDiv.show();
        });

        // Handle the \"Cancel\" button inside warning message
        this.cancelButton.on(\x27click\x27, () => {
            this.warningDiv.hide();

            // Re-enable the \"Redirect Event\" button when canceling the confirmation
            this.confirmButton.prop(\x27disabled\x27, false);
        });

        // Handle the final \"Confirm\" button click
        this.finalConfirmButton.off(\x27click\x27).on(\x27click\x27, () => {
            const eventId = mQuery(\x27#campaignEventDeleteTarget\x27).val();
            const redirectTo = this.redirectSelect.val();
            const deleteUrl = mQuery(\x27#campaignEventDeleteUrl\x27).val();

            // Disable all buttons during request
            this.modal.find(\x27button\x27).prop(\x27disabled\x27, true);

            this.deleteEventWithRedirect(eventId, deleteUrl, redirectTo);
        });

        // Reset the modal when it\x27s closed (via any method - X button, clicking outside, ESC key)
        this.modal.on(\x27hidden.bs.modal\x27, () => {
            // Reset form elements
            this.redirectSelect.removeClass(\x27error\x27);
            this.warningDiv.hide().removeClass(\x27alert-danger\x27).addClass(\x27alert-warning\x27);

            // Always ensure the \"Redirect Event\" button is re-enabled and properly styled
            // This handles the case when modal is closed during confirmation state
            this.confirmButton.removeClass(\x27btn-default\x27).addClass(\x27btn-danger\x27).prop(\x27disabled\x27, false);

            // Re-enable all buttons in the modal for next time
            this.modal.find(\x27button\x27).prop(\x27disabled\x27, false);

            // Make sure action buttons are visible for next time
            this.finalConfirmButton.show();
            this.cancelButton.show();

            // Clear any selected value in the dropdown
            this.redirectSelect.val(\x27\x27);

            // Re-enable any buttons on the builder canvas that may have been disabled
            mQuery(\x27.btns-builder\x27).find(\x27button\x27).prop(\x27disabled\x27, false);

            const sourceButton = this.modal.data(\x27sourceButton\x27);
            if (sourceButton && sourceButton.length) {
                // Reset the icon on the specific button that was clicked
                sourceButton.find(\x27i\x27).removeClass(\x27fa-spinner fa-spin\x27).addClass(\x27fa-times\x27);
            } else {
                // Fallback: Reset all delete button icons
                const \$deleteIcons = mQuery(\"#CampaignCanvas .list-campaign-event a[data-toggle=\x27ajax-delete\x27] i\");
                \$deleteIcons.each(function() {
                    const \$icon = mQuery(this);
                    if (\$icon.hasClass(\x27fa-spinner\x27)) {
                        \$icon.removeClass(\x27fa-spinner fa-spin\x27).addClass(\x27fa-times\x27);
                    }
                });
            }

            // Clean up all stored data
            mQuery(\x27#campaignEventDeleteTarget\x27).val(\x27\x27);
            mQuery(\x27#campaignEventDeleteUrl\x27).val(\x27\x27);
            mQuery(\x27#campaignEventDeleteCampaignId\x27).val(\x27\x27);
            this.modal.removeData(\x27sourceButton\x27);

            // Give the browser a moment to process everything before allowing new modal operations
            setTimeout(() => {
                // Re-initialize all delete button event handlers
                if (typeof Mautic.campaignBuilderInstance !== \x27undefined\x27) {
                    mQuery(\"#CampaignCanvas .list-campaign-event a[data-toggle=\x27ajax-delete\x27]\").each(function() {
                        // First remove any existing click handlers to avoid duplicates and then re-add.
                        mQuery(this).off(\x27click.ajax\x27).on(\x27click.ajax\x27, Mautic.handleEventDeleteClick);
                    });
                }
            }, 100);
        });
    },

    /**
     * Populate the event dropdown with available events from the campaign
     *
     * @param {string} currentEventId - The ID of the event being deleted
     */
    populateEventOptions: function(currentEventId) {
        // Clear existing options including the default \"Do not Redirect\" option
        this.redirectSelect.empty();

        // Get available events using the shared function from campaign.js
        const availableEvents = Mautic.getCampaignBuilderEventOptions(currentEventId);

        if (availableEvents.length === 0) {
            // Show an error message - can\x27t delete the last event
            this.redirectLabel.html(`<span class=\x27text-danger\x27>\${Mautic.translate(\x27mautic.campaign.event.delete.unable_delete_last\x27)}</span>`);
            this.redirectSelect.removeClass(\x27required\x27);
            this.confirmButton.removeClass(\x27btn-danger\x27).addClass(\x27btn-default\x27).text(Mautic.translate(\x27mautic.campaign.event.delete\x27));
            this.confirmButton.prop(\x27disabled\x27, true);

            // Add error message
            this.warningDiv.removeClass(\x27alert-warning\x27).addClass(\x27alert-danger\x27).show();
            this.warningDiv.find(\x27.warning-message\x27).html(
                Mautic.translate(\x27mautic.campaign.event.delete.last_event\x27)
            );

            // The confirm/cancel buttons are directly inside the warningDiv, not in a container
            this.finalConfirmButton.hide();
            this.cancelButton.hide();

            // Hide the redirect select since we\x27re blocking the deletion
            this.redirectSelect.closest(\x27.form-group\x27).addClass(\x27hide\x27);

            return;
        }

        // Make sure buttons are visible for other cases
        this.finalConfirmButton.show();
        this.cancelButton.show();

        // Since we now enforce that redirect selection is always mandatory
        // and we\x27re checking for total events first, if we get here we know there are multiple events
        this.redirectLabel.html(`\${Mautic.translate(\x27mautic.campaign.event.delete.redirect_contacts\x27)} <span class=\x27text-danger\x27>*</span>`);
        this.confirmButton.removeClass(\x27btn-default\x27).addClass(\x27btn-danger\x27).text(Mautic.translate(\x27mautic.campaign.event.delete.redirect_event\x27));
        this.confirmButton.prop(\x27disabled\x27, false);

        // Show the select field
        this.redirectSelect.closest(\x27.form-group\x27).removeClass(\x27hide\x27);

        // Add all available events to the select
        mQuery.each(availableEvents, (index, event) => {
            const optionLabel = \x27(\x27 + event.eventType.charAt(0).toUpperCase() + event.eventType.slice(1).toLowerCase() + \x27) \x27 + event.name;
            mQuery(\"<option />\", { value: event.id, text: optionLabel }).appendTo(this.redirectSelect);
        });

        // Select the first option by default
        if (this.redirectSelect.find(\x27option\x27).length > 0) {
            this.redirectSelect.find(\x27option\x27).first().prop(\x27selected\x27, true);
        }

        // Refresh the select if it\x27s using chosen
        if (this.redirectSelect.data(\x27chosen\x27)) {
            this.redirectSelect.trigger(\x27chosen:updated\x27);
        }

        // Hide any previous error messages
        this.warningDiv.hide();
    },

    /**
     * Check if an event has a delay configured
     *
     * @param {string} eventId - The event ID to check
     * @returns {boolean} - True if the event has a delay
     */
    hasDelay: function(eventId) {
        if (typeof Mautic.campaignBuilderCanvasEvents === \x27undefined\x27
            || !Mautic.campaignBuilderCanvasEvents[eventId]) {
            return false;
        }

        const event = Mautic.campaignBuilderCanvasEvents[eventId];
        return !(event.triggerMode && event.triggerMode === \x27immediate\x27);
    },

    /**
     * Check if an event is used as a redirect target by any other event
     *
     * @param {string} eventId - The event ID to check
     * @returns {boolean} - True if the event is used as a redirect target
     */
    isRedirectTarget: function(eventId) {
        // Check for deleted events within the campaign builder that haven\x27t been saved yet.
        if (Mautic.campaignBuilderCampaignElements.deletedEvents) {
            for (let i = 0; i < Mautic.campaignBuilderCampaignElements.deletedEvents.length; i++) {
                if (Mautic.campaignBuilderCampaignElements.deletedEvents[i].redirectEvent === eventId) {
                    return true;
                }
            }
        }

        // If none found, load changes from the persisted Event entity.
        if (typeof Mautic.campaignBuilderCanvasEvents !== \x27undefined\x27 &&
            Mautic.campaignBuilderCanvasEvents[eventId] &&
            typeof Mautic.campaignBuilderCanvasEvents[eventId].isRedirectTarget !== \x27undefined\x27) {
            return Mautic.campaignBuilderCanvasEvents[eventId].isRedirectTarget;
        }

        return false;
    },

    /**
     * Handle deletion of newly added unsaved events (ID starts with \"new\")
     *
     * @param {string} eventId - The event ID to delete
     */
    handleNewEventDeletion: function(eventId) {
        // Remove the event from the canvas
        if (typeof Mautic.campaignBuilderInstance !== \x27undefined\x27) {
            Mautic.campaignBuilderInstance.remove(document.getElementById(\x27CampaignEvent_\x27 + eventId));
        }

        // Update all campaign builder data structures to mark the event as deleted
        if (Mautic.campaignBuilderCanvasEvents[eventId]) {
            // Mark the event as deleted
            Mautic.campaignBuilderCanvasEvents[eventId].deleted = true;
        }

        // Update any references in the campaign builder elements
        if (typeof Mautic.campaignBuilderCampaignElements.modifiedEvents !== \x27undefined\x27) {
            delete Mautic.campaignBuilderCampaignElements.modifiedEvents[eventId];
        }

        // Delete from the campaign event positions
        delete Mautic.campaignBuilderEventPositions[\x27CampaignEvent_\x27 + eventId];

        // Reset the spinner icon on the delete button
        const deleteButton = mQuery(\x27#CampaignEvent_\x27 + eventId).find(\x27a[data-toggle=\"ajax-delete\"] i\x27);
        if (deleteButton.length) {
            deleteButton.removeClass(\x27fa-spinner fa-spin\x27).addClass(\x27fa-times\x27);
        }
    },

    /**
     * Check if an event should bypass the modal (can be directly deleted)
     *
     * @param {string} eventId - The event ID to check
     * @returns {boolean} - True if modal should be bypassed
     */
    shouldBypassModal: function(eventId) {
        if (typeof Mautic.campaignBuilderCanvasEvents === \x27undefined\x27
            || !Mautic.campaignBuilderCanvasEvents[eventId]) {
            return false;
        }

        const event = Mautic.campaignBuilderCanvasEvents[eventId];

        // Never bypass for decision events or if this event is used as a redirect target
        if (event.eventType === \x27decision\x27 || this.isRedirectTarget(eventId)) {
            return false;
        }

        // Bypass if event has no delay
        return !this.hasDelay(eventId);
    },

    /**
     * Open the delete modal for a specific event
     *
     * @param {string} eventId - The ID of the event to delete
     * @param {string} deleteUrl - The URL to send the delete request to
     * @param {string} campaignId - The ID of the campaign
     */
    openForEvent: function(eventId, deleteUrl, campaignId) {
        // Check if this is a newly added unsaved event (ID starts with \"new\")
        if (eventId.startsWith(\x27new\x27)) {
            this.handleNewEventDeletion(eventId);
            return;
        }

        // Check if we should bypass the modal using the preloaded information
        const shouldBypass = this.shouldBypassModal(eventId);
        if (shouldBypass) {
            // Directly delete the event without showing modal
            this.deleteEventDirectly(eventId, deleteUrl);
        } else {
            // Show the modal for redirect confirmation
            this.showModalForEventDelete(eventId, deleteUrl, campaignId);
        }
    },

    /**
     * Show the modal for event deletion.
     */
    showModalForEventDelete: function(eventId, deleteUrl, campaignId) {
        // Ensure any previous state is cleared
        this.warningDiv.hide().removeClass(\x27alert-danger\x27).addClass(\x27alert-warning\x27);
        this.modal.find(\x27button\x27).prop(\x27disabled\x27, false);

        // Set hidden field values
        mQuery(\x27#campaignEventDeleteTarget\x27).val(eventId);
        mQuery(\x27#campaignEventDeleteUrl\x27).val(deleteUrl);
        mQuery(\x27#campaignEventDeleteCampaignId\x27).val(campaignId);

        // Populate the event options dropdown
        this.populateEventOptions(eventId);

        // Configure modal options to ensure proper handling
        const modalOptions = {
            backdrop: true,  // Clicking outside will close the modal
            keyboard: true   // ESC key will close the modal
        };

        // Store reference to the original button for cleanup
        const deleteButton = mQuery(\x27#CampaignEvent_\x27 + eventId).find(\x27a[data-toggle=\"ajax-delete\"]\x27);
        this.modal.data(\x27sourceButton\x27, deleteButton).modal(modalOptions).modal(\x27show\x27);
    },

    /**
     * Delete an event directly without showing modal (for events that can bypass modal)
     *
     * @param {string} eventId - The event ID to delete
     * @param {string} deleteUrl - The delete URL
     */
    deleteEventDirectly: function(eventId, deleteUrl) {
        // Start loading icon on the delete button
        const deleteButton = mQuery(\x27#CampaignEvent_\x27 + eventId).find(\x27a[data-toggle=\"ajax-delete\"]\x27);
        const iconElement = deleteButton.find(\x27i\x27);
        Mautic.startIconSpinOnEvent(deleteButton);

        // Use the shared delete function with no redirect
        Mautic.campaignBuilderDeleteEvent(
            eventId,
            null, // No redirect for direct deletions
            deleteUrl,
            // Success callback
            (response) => {
                Mautic.stopIconSpinPostEvent();
                if (!response.success) {
                    alert(response.message || Mautic.translate(\x27mautic.campaign.event.delete.error\x27));
                    // Reset the delete button icon on error
                    if (iconElement && iconElement.length) {
                        iconElement.removeClass(\x27fa-spinner fa-spin\x27).addClass(\x27fa-times\x27);
                    }
                }
            },
            // Error callback
            (response) => {
                Mautic.stopIconSpinPostEvent();
                alert(Mautic.translate(\x27mautic.campaign.event.delete.generic_error\x27));
                // Reset the delete button icon on error
                if (iconElement && iconElement.length) {
                    iconElement.removeClass(\x27fa-spinner fa-spin\x27).addClass(\x27fa-times\x27);
                }
            }
        );
    },

    /**
     * Delete an event with redirect (called from modal)
     *
     * @param {string} eventId - The event ID to delete
     * @param {string} deleteUrl - The delete URL
     * @param {string} redirectEventId - The redirect event ID
     */
    deleteEventWithRedirect: function(eventId, deleteUrl, redirectEventId) {
        // Start loading icon on the delete button
        const deleteButton = mQuery(\x27#CampaignEvent_\x27 + eventId).find(\x27a[data-toggle=\"ajax-delete\"]\x27);
        Mautic.startIconSpinOnEvent(deleteButton);

        // Use the shared delete function with redirect
        Mautic.campaignBuilderDeleteEvent(
            eventId,
            redirectEventId,
            deleteUrl,
            // Success callback
            (response) => {
                Mautic.stopIconSpinPostEvent();
                if (response.success) {
                    // Close the modal on success
                    this.modal.modal(\x27hide\x27);
                } else {
                    // Show error message in modal
                    this.warningDiv.removeClass(\x27alert-warning\x27).addClass(\x27alert-danger\x27);
                    this.warningDiv.find(\x27.warning-message\x27).text(response.message || Mautic.translate(\x27mautic.campaign.event.delete.error\x27));
                    // Re-enable buttons
                    this.modal.find(\x27button\x27).prop(\x27disabled\x27, false);
                }
            },
            // Error callback
            (response) => {
                Mautic.stopIconSpinPostEvent();
                // Show generic error message in modal
                this.warningDiv.removeClass(\x27alert-warning\x27).addClass(\x27alert-danger\x27);
                this.warningDiv.find(\x27.warning-message\x27).text(Mautic.translate(\x27mautic.campaign.event.delete.generic_error\x27));
                // Re-enable buttons
                this.modal.find(\x27button\x27).prop(\x27disabled\x27, false);
            }
        );
    }
};

/**
 * Gets available campaign events for a dropdown list
 *
 * @param {string} currentEventId - The current event ID to exclude from the list
 * @returns {Array} Array of available events objects with id, name and eventType
 */
Mautic.getCampaignBuilderEventOptions = function(currentEventId) {
    const availableEvents = [];

    if (typeof Mautic.campaignBuilderCanvasEvents !== \x27undefined\x27) {
        for (const eventId in Mautic.campaignBuilderCanvasEvents) {
            const event = Mautic.campaignBuilderCanvasEvents[eventId];

            if (eventId !== currentEventId &&
                !event.deleted &&
                !eventId.startsWith(\x27new\x27) &&
                event.eventType !== \x27decision\x27) {
                availableEvents.push({
                    id: eventId,
                    name: event.name,
                    eventType: event.eventType
                });
            }
        }
    }

    return availableEvents;
};

/**
 * Reinitialize delete handlers for newly added events
 * This should be called after campaign save or when new events are added
 */
Mautic.reinitializeCampaignEventDeleteHandlers = function() {

    // Initialize the modal if needed
    if (typeof Mautic.campaignEventDeleteModal !== \x27undefined\x27) {
        Mautic.campaignEventDeleteModal.init();
    }

    // Set up delete handlers for all event delete buttons
    mQuery(\"#CampaignCanvas .list-campaign-event a[data-toggle=\x27ajax-delete\x27]\").each(function() {
        // First remove any existing click handlers to avoid duplicates and then re-add.
        mQuery(this).off(\x27click.ajax\x27).on(\x27click.ajax\x27, Mautic.handleEventDeleteClick);
    });
};

/**
 * Ensure all event handlers are properly initialized in the campaign builder
 * This can be called directly when needed to fix event binding issues
 */
Mautic.ensureCampaignEventHandlers = function() {
    if (mQuery(\x27#CampaignCanvas\x27).length) {
        // Make sure event delete handlers are initialized
        Mautic.reinitializeCampaignEventDeleteHandlers();

        // Refresh jsPlumb connections
        if (typeof Mautic.campaignBuilderInstance !== \x27undefined\x27) {
            Mautic.campaignBuilderInstance.repaintEverything();
        }
    }
};

// Initialize the modal functionality when the DOM is ready
mQuery(document).ready(function() {
    Mautic.campaignEventDeleteModal.init();

    // Set up a callback for when the campaign is saved
    mQuery(document).on(\x27mauticCampaignBuilderCanvasLoaded\x27, function() {
        Mautic.ensureCampaignEventHandlers();
    });
});

/**
 * Handles the campaign event delete click
 *
 * @param {Event} event The click event
 */
Mautic.handleEventDeleteClick = function(event) {
    event.preventDefault();

    // Change the icon to a spinner
    const \$deleteLink = mQuery(this);
    const \$iconElement = \$deleteLink.find(\x27i\x27);
    Mautic.changeIconToSpinner(\$iconElement);

    // Get the event ID and URL
    const parentId = \$deleteLink.closest(\x27.list-campaign-event\x27).attr(\x27id\x27);
    const eventId = parentId.replace(\x27CampaignEvent_\x27, \x27\x27);
    const deleteUrl = \$deleteLink.attr(\x27href\x27);
    const campaignId = mQuery(\x27#campaignId\x27).val();

    // Open the delete modal
    Mautic.campaignEventDeleteModal.openForEvent(eventId, deleteUrl, campaignId);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/Assets/js/campaign-event-delete-modal.js";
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
        return new Source("", "@bundles/CampaignBundle/Assets/js/campaign-event-delete-modal.js", "/var/www/html/mautic/app/bundles/CampaignBundle/Assets/js/campaign-event-delete-modal.js");
    }
}
