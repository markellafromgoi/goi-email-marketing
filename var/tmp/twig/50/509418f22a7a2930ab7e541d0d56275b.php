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

/* @bundles/WebhookBundle/Assets/js/webhook.js */
class __TwigTemplate_dca526d3c18911b0cfe31de19d9bd2e8 extends Template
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
        yield "Mautic.sendHookTest = function() {

    var url = mQuery(\x27#webhook_webhookUrl\x27).val();
    var secret = mQuery(\x27#webhook_secret\x27).val();
    var eventTypes = mQuery(\"#event-types input[type=\x27checkbox\x27]\");
    var selectedTypes = [];

    eventTypes.each(function() {
        var item = mQuery(this);
        if (item.is(\x27:checked\x27)) {
            selectedTypes.push(item.val());
        }
    });

    var data = {
        action: \x27webhook:sendHookTest\x27,
        url: url,
        secret: secret,
        types: selectedTypes
    };

    var spinner = mQuery(\x27#spinner\x27);

    // show the spinner
    spinner.removeClass(\x27hide\x27);

    mQuery.ajax({
        url: mauticAjaxUrl,
        data: data,
        type: \x27POST\x27,
        dataType: \"json\",
        success: function(response) {
            if (response.html) {
                mQuery(\x27#tester\x27).html(response.html);
            }
        },
        error: function (response, textStatus, errorThrown) {
            console.log(response.responseJSON);
            if (response.responseJSON.html) {
                mQuery(\x27#tester\x27).html(response.responseJSON.html);
            } else {
                Mautic.processAjaxError(response, textStatus, errorThrown);
            }
        },
        complete: function(response) {
            spinner.addClass(\x27hide\x27);
        }
    })
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/WebhookBundle/Assets/js/webhook.js";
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
        return new Source("", "@bundles/WebhookBundle/Assets/js/webhook.js", "/var/www/html/mautic/app/bundles/WebhookBundle/Assets/js/webhook.js");
    }
}
