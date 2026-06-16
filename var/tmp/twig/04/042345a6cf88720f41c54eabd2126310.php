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

/* @bundles/CoreBundle/Assets/js/14.content.preview.js */
class __TwigTemplate_054d0d24cba70d64e1d1504fc02b5efe extends Template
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
        yield "/**
 * Email & page preview URL builder
 */
Mautic.contentPreviewUrlGenerator = {

    urlBase : \x27email/preview\x27,
    lastUsedObjectId : false,
    contactId: false,

    init() {
        this.lastUsedObjectId = mQuery(\x27#content_preview_settings_object_id\x27).val();
    },

    /**
     * @param element mQuery representation
     * @returns {boolean|string}
     */
    getElementValue(element) {

        const value = element.val()

        if (value === undefined || value.length === 0) {
            return false;
        }

        return value;
    },

    /**
     * @param {string} elementId
     * @param {string} value
     * @returns {boolean|string}
     */
    setElementValue(elementId, value) {

        const element = mQuery(elementId);

        const hasOption = mQuery(elementId +  \x27 option[value=\"\x27 + value + \x27\"]\x27);

        if (hasOption.length > 0) {
            // This value exists in other chosen element
            element.val(value);
        } else {
            // Value does not exists
            element.val(\"\");
        }

        // Update chosen UI
        mQuery(element).trigger(\x27chosen:updated\x27);
    },


    regenerateUrl : function(newValue, changedElement) {

        this.urlBase = mQuery(\"#content_preview_url\").attr(\x27data-route\x27);

        changedElement  = mQuery(changedElement);
        const elementId = changedElement.attr(\x27id\x27);

        const value = this.getElementValue(changedElement);

        if (elementId === \x27content_preview_settings_variant\x27) {
            this.setElementValue(\x27#content_preview_settings_translation\x27, value);
        }

        if (elementId === \x27content_preview_settings_translation\x27) {
            this.setElementValue(\x27#content_preview_settings_variant\x27, value);
        }

        if (elementId === \x27content_preview_settings_contact_id\x27) {
            if (newValue === \x27\x27) {
                this.contactId = false;
            } else {
                this.contactId = value;
            }
            newValue = this.lastUsedObjectId;
        } else if (value !== false) {
            this.lastUsedObjectId = newValue = value;
        }

        let previewUrl = mauticBaseUrl + this.urlBase + \x27/\x27 + newValue;

        if (this.contactId !== false) {
            previewUrl = previewUrl + \x27?contactId=\x27 + this.contactId;
        }

        // Update url in preview input
        mQuery(\x27#content_preview_url\x27).val(previewUrl);
        // Update URL in preview button
        mQuery(\x27#content_preview_url_button\x27).attr(\x27onClick\x27, \"window.open(\x27\" + previewUrl + \"\x27, \x27_blank\x27);\");
    }
}

/**
 * Used in data-lookup-callback attr of form field in ContentPreviewSettingsType
 */
Mautic.updatePreviewContactLookupListFilter = function(field, item) {
    if (item && item.id) {
        mQuery(\x27#content_preview_settings_contact_id\x27).val(item.id);
        mQuery(field).val(item.value);
        Mautic.contentPreviewUrlGenerator.regenerateUrl(
            item.id,
            mQuery(\x27#content_preview_settings_contact_id\x27)
        );
    }
};

/**
 * Used in data-lookup-callback attr of form field in ContentPreviewSettingsType
 * Take a look at https://github.com/twitter/typeahead.js/
 */
Mautic.activatePreviewContactLookupField = function(fieldOptions, filterId) {

    const lookupElementId = \x27content_preview_settings_contact\x27;
    const action          = mQuery(\x27#\x27 + lookupElementId).attr(\x27data-chosen-lookup\x27);

    const options = {
        limit: 20,
        \x27searchKey\x27: \x27lead.lead\x27,
    };

    Mautic.activateFieldTypeahead(lookupElementId, filterId, options, action);
    Mautic.contentPreviewUrlGenerator.init();

    mQuery(\x27#content_preview_settings_contact\x27).on(\x27change\x27,function(event) {
        if (event.target.value === \x27\x27) {
            // Delete selected contact ID from URL and hidden input
            Mautic.contentPreviewUrlGenerator.regenerateUrl(\x27\x27, mQuery(\x27#content_preview_settings_contact_id\x27));
            mQuery(\x27#content_preview_settings_contact_id\x27).val(\x27\x27);
        }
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
        return "@bundles/CoreBundle/Assets/js/14.content.preview.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/14.content.preview.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/14.content.preview.js");
    }
}
