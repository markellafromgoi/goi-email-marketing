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

/* @bundles/EmailBundle/Assets/js/batch.js */
class __TwigTemplate_e55e22a72116ce493063b4dc181cfc63 extends Template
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
        yield "//EmailBundle (Copied from app/bundles/LeadBundle/Assets/js/lead.js)
Mautic.emailBatchSubmit = function() {
    if (Mautic.batchActionPrecheck(\"\")) {
        if (mQuery(\x27#email_batch_newCategory\x27).val()) {
            const \$emailBatchIds = mQuery(\x27#email_batch_ids\x27);
            if (\$emailBatchIds.length) {
                \$emailBatchIds.val(Mautic.getCheckedListIds(false, true));
            }

            return true;
        }

    }

    return false;
};

function setCategory(id, newCategory) {
    const tr = document.querySelector(\"#row_email_\" + id);
    const div = tr.querySelector(\"div.d-flex.ai-center.gap-xs\");
    const span = div.querySelector(\"span\");

    div.textContent = newCategory.name;
    span.style = \"background: #\" + newCategory.color + \";\"

    div.prepend(span);
}

Mautic.emailBatchSubmitCallback = function( response ) {
    mQuery(\x27#MauticSharedModal\x27).modal(\x27hide\x27);
    console.log(\"Received: \" + JSON.stringify(response));
    response.affected.forEach( function(id){
        setCategory(id, response.newCategory);
    });
}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/Assets/js/batch.js";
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
        return new Source("", "@bundles/EmailBundle/Assets/js/batch.js", "/var/www/html/mautic/app/bundles/EmailBundle/Assets/js/batch.js");
    }
}
