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

/* @bundles/CategoryBundle/Assets/js/category.js */
class __TwigTemplate_fed99f252ad371bebdb5b2f489708848 extends Template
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
        yield "/** CategoryBundle **/

Mautic.categoryOnLoad = function (container, response) {
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27category\x27);
    }

    if (response && response.inForm) {
        var newOption = mQuery(\x27<option />\x27).val(response.categoryId);
        newOption.html(response.categoryName);

        mQuery(\".category-select option:last\").prev().before(newOption);
        newOption.prop(\x27selected\x27, true);

        mQuery(\x27.category-select\x27).val(response.categoryId).trigger(\"chosen:updated\");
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
        return "@bundles/CategoryBundle/Assets/js/category.js";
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
        return new Source("", "@bundles/CategoryBundle/Assets/js/category.js", "/var/www/html/mautic/app/bundles/CategoryBundle/Assets/js/category.js");
    }
}
