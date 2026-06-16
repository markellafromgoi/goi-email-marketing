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

/* @bundles/UserBundle/Assets/js/user.js */
class __TwigTemplate_4ffcf0234ef6947cd5d4984426fd6a98 extends Template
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
        yield "//UserBundle
Mautic.userOnLoad = function (container) {
    if (mQuery(container + \x27 form[name=\"user\"]\x27).length) {
        if (mQuery(\x27#user_position\x27).length) {
            Mautic.activateTypeahead(\x27#user_position\x27, { displayKey: \x27position\x27 });
        }
    } else {
        if (mQuery(container + \x27 #list-search\x27).length) {
            Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27user.user\x27);
        }
    }

    /**
     * Initializes radio button states for UI settings and updates hidden inputs
     * when settings are changed.
     */
    // Initialize radio buttons based on hidden input values
    document.querySelectorAll(\x27input[type=\"radio\"][data-attribute-toggle]\x27).forEach(radio => {
        const attributeName = radio.dataset.attributeToggle;
        const hiddenInput = document.getElementById(`user_preferences_\${attributeName.replace(\x27-\x27, \x27_\x27)}`);

        if (hiddenInput && hiddenInput.value) {
            // If hidden input has a value, set the corresponding radio
            const correspondingRadio = document.querySelector(
                `input[name=\"\${attributeName}\"][data-attribute-value=\"\${hiddenInput.value}\"]`
            );
            if (correspondingRadio) correspondingRadio.checked = true;
        } else if (radio.checked) {
            // Use the checked state from the HTML as the default
            if (hiddenInput) {
                hiddenInput.value = radio.dataset.attributeValue;
            }
        }
    });

    // Handle radio button changes - update hidden inputs and HTML attributes
    document.querySelectorAll(\x27input[type=\"radio\"][data-attribute-toggle]\x27).forEach(radio => {
        radio.addEventListener(\x27change\x27, function() {
            if (this.checked) {
                const attributeName = this.dataset.attributeToggle;
                const hiddenInput = document.getElementById(`user_preferences_\${attributeName.replace(\x27-\x27, \x27_\x27)}`);

                // Update hidden input value
                if (hiddenInput) {
                    hiddenInput.value = this.dataset.attributeValue;
                }
            }
        });
    });

    document.querySelector(\x27[id^=\"user_buttons_save_toolbar\"]\x27).addEventListener(\x27click\x27, function() {
        // Re-apply all current preferences after clicking save
        document.querySelectorAll(\x27input[type=\"radio\"][data-attribute-toggle]:checked\x27).forEach(radio => {
            const attributeToggle = radio.dataset.attributeToggle;
            const attributeValue = radio.dataset.attributeValue;
            document.documentElement.setAttribute(attributeToggle, attributeValue);
        });
    });

};

Mautic.roleOnLoad = function (container, response) {
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27user.role\x27);
    }

    if (response && response.permissionList) {
        MauticVars.permissionList = response.permissionList;
    }
    Mautic.togglePermissionVisibility();
};

/**
 * Toggles permission panel visibility for roles
 */
Mautic.togglePermissionVisibility = function () {
    //add a very slight delay in order for the clicked on checkbox to be selected since the onclick action
    //is set to the parent div
    setTimeout(function () {
        if (mQuery(\x27#role_isAdmin_0\x27).prop(\x27checked\x27)) {
            mQuery(\x27#rolePermissions\x27).removeClass(\x27hide\x27);
            mQuery(\x27#isAdminMessage\x27).addClass(\x27hide\x27);
            mQuery(\x27#permissions-tab\x27).removeClass(\x27disabled\x27);
        } else {
            mQuery(\x27#rolePermissions\x27).addClass(\x27hide\x27);
            mQuery(\x27#isAdminMessage\x27).removeClass(\x27hide\x27);
            mQuery(\x27#permissions-tab\x27).addClass(\x27disabled\x27);
        }
    }, 10);
};

/**
 * Toggle permissions, update ratio, etc
 *
 * @param changedPermission
 * @param bundle
 */
Mautic.onPermissionChange = function (changedPermission, bundle) {
    var granted = 0;

    if (mQuery(changedPermission).prop(\x27checked\x27)) {
        if (mQuery(changedPermission).val() == \x27full\x27) {
            //uncheck all of the others
            mQuery(changedPermission).closest(\x27.choice-wrapper\x27).find(\"label input:checkbox:checked\").map(function () {
                if (mQuery(this).val() != \x27full\x27) {
                    mQuery(this).prop(\x27checked\x27, false);
                    mQuery(this).parent().toggleClass(\x27active\x27);
                }
            })
        } else {
            //uncheck full
            mQuery(changedPermission).closest(\x27.choice-wrapper\x27).find(\"label input:checkbox:checked\").map(function () {
                if (mQuery(this).val() == \x27full\x27) {
                    granted = granted - 1;
                    mQuery(this).prop(\x27checked\x27, false);
                    mQuery(this).parent().toggleClass(\x27active\x27);
                }
            })
        }
    }

    //update granted numbers
    if (mQuery(\x27.\x27 + bundle + \x27_granted\x27).length) {
        var granted = 0;
        var levelPerms = MauticVars.permissionList[bundle];
        mQuery.each(levelPerms, function (level, perms) {
            mQuery.each(perms, function (index, perm) {
                var isChecked = mQuery(\x27input[data-permission=\"\x27 + bundle + \x27:\x27 + level + \x27:\x27 + perm + \x27\"]\x27).prop(\x27checked\x27);
                if (perm == \x27full\x27) {
                    if (isChecked) {
                        if (perms.length === 1) {
                            granted++;
                        } else {
                            granted += perms.length - 1;
                        }
                    }
                } else if (isChecked) {
                    granted++;
                }
            });
        });
        mQuery(\x27.\x27 + bundle + \x27_granted\x27).html(granted);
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
        return "@bundles/UserBundle/Assets/js/user.js";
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
        return new Source("", "@bundles/UserBundle/Assets/js/user.js", "/var/www/html/mautic/app/bundles/UserBundle/Assets/js/user.js");
    }
}
