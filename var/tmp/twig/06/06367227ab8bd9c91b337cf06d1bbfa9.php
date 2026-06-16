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

/* @bundles/PageBundle/Assets/js/prefcenter.js */
class __TwigTemplate_ffbd3dd2b29bdc8be5f94b70a346a7ce extends Template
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
        yield "/** This section is only needed once per page if manually copying **/
if (typeof MauticPrefCenterLoaded === \x27undefined\x27) {
    var MauticPrefCenterLoaded = true;

    function togglePreferredChannel(channel) {
        var status = document.getElementById(channel).checked;
        const fieldsToToggle = [
            \x27frequency_number\x27,
            \x27frequency_time\x27,
            \x27contact_pause_start_date\x27,
            \x27contact_pause_end_date\x27,
            // Do we need the 4 above?
            \x27lead_channels_frequency_number\x27,
            \x27lead_channels_frequency_time\x27,
            \x27lead_channels_contact_pause_start_date\x27,
            \x27lead_channels_contact_pause_end_date\x27,
        ];
        fieldsToToggle.forEach(field => {
            const element = document.getElementById(\x27lead_contact_frequency_rules_\x27 + field + \x27_\x27 + channel);

            if (element) {
                if (status) {
                    element.removeAttribute(\x27disabled\x27);
                } else {
                    element.setAttribute(\x27disabled\x27, \x27disabled\x27);
                }
                element.dispatchEvent(new CustomEvent(\x27chosen:updated\x27));
            }
        });
    }

    function saveUnsubscribePreferences(formId) {
        var forms = document.getElementsByName(formId);
        for (var i = 0; i < forms.length; i++) {
            if (forms[i].tagName === \x27FORM\x27) {
                forms[i].submit();
            }
        }
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PageBundle/Assets/js/prefcenter.js";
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
        return new Source("", "@bundles/PageBundle/Assets/js/prefcenter.js", "/var/www/html/mautic/app/bundles/PageBundle/Assets/js/prefcenter.js");
    }
}
