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

/* @bundles/ApiBundle/Assets/js/api.js */
class __TwigTemplate_926629e9ede85cf0762280d4d44f471d extends Template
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
        yield "//ApiBundle
Mautic.clientOnLoad = function (container) {
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27api.client\x27);
    }
};

Mautic.refreshApiClientForm = function(url, modeEl) {
    var mode = mQuery(modeEl).val();

    if (mQuery(\x27#client_redirectUris\x27).length) {
        mQuery(\x27#client_redirectUris\x27).prop(\x27disabled\x27, true);
    } else {
        mQuery(\x27#client_callback\x27).prop(\x27disabled\x27, true);
    }
    mQuery(\x27#client_name\x27).prop(\x27disabled\x27, true);

    Mautic.loadContent(url + \x27/\x27 + mode);
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ApiBundle/Assets/js/api.js";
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
        return new Source("", "@bundles/ApiBundle/Assets/js/api.js", "/var/www/html/mautic/app/bundles/ApiBundle/Assets/js/api.js");
    }
}
