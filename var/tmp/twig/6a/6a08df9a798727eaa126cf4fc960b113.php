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

/* @bundles/CoreBundle/Assets/js/2.config.js */
class __TwigTemplate_65711728260b333d67042d740375653d extends Template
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
        yield "Mautic.downloadIpLookupDataStore = function() {
    var ipService = mQuery(\x27#config_coreconfig_ip_lookup_service\x27).val();
    var ipAuth = mQuery(\x27#config_coreconfig_ip_lookup_auth\x27).val();

    mQuery(\x27#iplookup_fetch_button_container .ri-loader-3-line\x27).removeClass(\x27hide\x27);

    Mautic.ajaxActionRequest(\x27downloadIpLookupDataStore\x27, {
        service: ipService,
        auth: ipAuth
    }, function (response) {
        mQuery(\x27#iplookup_fetch_button_container .ri-loader-3-line\x27).addClass(\x27hide\x27);

        if (response.message) {
            mQuery(\x27#iplookup_fetch_button_container\x27).parent().removeClass(\x27has-error\x27).addClass(\x27has-success\x27);
            mQuery(\x27#iplookup_fetch_button_container\x27).next(\x27.help-block\x27).html(response.message);
        } else if (response.error) {
            mQuery(\x27#iplookup_fetch_button_container\x27).parent().removeClass(\x27has-success\x27).addClass(\x27has-error\x27);
            mQuery(\x27#iplookup_fetch_button_container\x27).next(\x27.help-block\x27).html(response.error);
        }
    }, false, false, \x27GET\x27);
};

Mautic.getIpLookupFormConfig = function() {
    var ipService = mQuery(\x27#config_coreconfig_ip_lookup_service\x27).val();

    Mautic.activateLabelLoadingIndicator(\x27config_coreconfig_ip_lookup_service\x27);

    Mautic.ajaxActionRequest(\x27getIpLookupForm\x27, {
        service: ipService
    }, function (response) {
        Mautic.removeLabelLoadingIndicator();

        mQuery(\x27#ip_lookup_config_container\x27).html(response.html);
        mQuery(\x27#ip_lookup_attribution\x27).html(response.attribution);
    }, false, false, \"GET\");
};

Mautic.configOnLoad = function(container) {
    document.querySelectorAll(\x27input[type=\"radio\"][data-attribute-toggle]\x27).forEach(radio => {
        const attributeName = radio.dataset.attributeToggle;
        const modifiedName = attributeName.replace(\x27-\x27, \x27_\x27);
        const hiddenInput = document.querySelector(`input[type=\"hidden\"][id*=\"\${modifiedName}\"]`);

        if (hiddenInput && hiddenInput.value) {
            const correspondingRadio = document.querySelector(
                `input[name=\"\${attributeName}\"][data-attribute-value=\"\${hiddenInput.value}\"]`
            );
            if (correspondingRadio) correspondingRadio.checked = true;
        } else if (radio.checked && hiddenInput) {
            hiddenInput.value = radio.dataset.attributeValue;
        }
    });

    document.querySelectorAll(\x27input[type=\"radio\"][data-attribute-toggle]\x27).forEach(radio => {
        radio.addEventListener(\x27change\x27, function() {
            if (this.checked) {
                const attributeName = this.dataset.attributeToggle;
                const modifiedName = attributeName.replace(\x27-\x27, \x27_\x27);
                const hiddenInput = document.querySelector(`input[type=\"hidden\"][id*=\"\${modifiedName}\"]`);
                if (hiddenInput) hiddenInput.value = this.dataset.attributeValue;
            }
        });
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
        return "@bundles/CoreBundle/Assets/js/2.config.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/2.config.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/2.config.js");
    }
}
