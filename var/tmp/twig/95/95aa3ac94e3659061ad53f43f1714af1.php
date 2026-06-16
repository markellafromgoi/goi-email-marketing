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

/* @bundles/CoreBundle/Assets/pictograms/product.svg */
class __TwigTemplate_d53c24b66d1c479a6e6e73bd23ed4c4d extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M24,30.36H8c-0.199,0-0.36-0.161-0.36-0.36V14.869\tl-6.386,6.386l-0.509-0.51l7-7C7.813,13.678,7.904,13.64,8,13.64h16c0.096,0,0.188,0.038,0.255,0.105l7,7l-0.51,0.51l-6.385-6.386\tV30C24.36,30.199,24.199,30.36,24,30.36z M8.36,29.64h15.28V14.36H8.36V29.64z M22.255,10.254l-0.51-0.509l5-5l0.51,0.509\tL22.255,10.254z M9.746,10.254l-5-5l0.509-0.509l5,5L9.746,10.254z M16.36,9h-0.72V2h0.72V9z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/product.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/product.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/product.svg");
    }
}
