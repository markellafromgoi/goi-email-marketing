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

/* @bundles/EmailBundle/Assets/js/send.example.js */
class __TwigTemplate_77b770ce0169d1b80d7ab316f245699b extends Template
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
 * Used in data-lookup-callback attr of form field in ExampleSendType
 * Take a look at https://github.com/twitter/typeahead.js/
 */
Mautic.activateExampleContactLookupField = function(fieldOptions, filterId) {

    const lookupElementId = \x27example_send_contact\x27;
    const action          = mQuery(\x27#\x27+ lookupElementId).attr(\x27data-chosen-lookup\x27);

    const options = {
        limit: 20,
        \x27searchKey\x27: \x27lead.lead\x27,
    };

    Mautic.activateFieldTypeahead(lookupElementId, filterId, options, action);

    mQuery(\x27#\x27+ lookupElementId).on(\"change\",function(event) {
        if (event.target.value === \x27\x27) {
            // Delete selected contact ID from hidden field
            mQuery(\x27#example_send_contact_id\x27).val(\x27\x27);
        }
    });
};

/**
 * Used in data-lookup-callback attr of form field in ExampleSendType
 */
Mautic.updateExampleContactLookupListFilter = function(field, item) {
    if (item && item.id) {
        mQuery(\x27#example_send_contact_id\x27).val(item.id);
        mQuery(field).val(item.value);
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
        return "@bundles/EmailBundle/Assets/js/send.example.js";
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
        return new Source("", "@bundles/EmailBundle/Assets/js/send.example.js", "/var/www/html/mautic/app/bundles/EmailBundle/Assets/js/send.example.js");
    }
}
