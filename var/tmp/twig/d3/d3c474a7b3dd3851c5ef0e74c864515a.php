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

/* @bundles/CoreBundle/Assets/pictograms/chart--scatterplot.svg */
class __TwigTemplate_cf912c4b34e82387f39870bebe17adec extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16.359,31h-0.72V16.36H1v-0.72h14.64V1h0.72v14.64H31v0.72H16.359V31z M25,2\tc0-0.552-0.448-1-1-1s-1,0.448-1,1s0.448,1,1,1S25,2.552,25,2z M24,31c-0.552,0-1-0.448-1-1s0.448-1,1-1s1,0.448,1,1\tS24.552,31,24,31z M24,12c-0.552,0-1-0.448-1-1s0.448-1,1-1s1,0.448,1,1S24.552,12,24,12z M24,24c-0.552,0-1-0.448-1-1s0.448-1,1-1\ts1,0.448,1,1S24.552,24,24,24z M28,24c-0.552,0-1-0.448-1-1s0.448-1,1-1s1,0.448,1,1S28.552,24,28,24z M4,24c-0.552,0-1-0.448-1-1\ts0.448-1,1-1s1,0.448,1,1S4.552,24,4,24z M4,12c-0.552,0-1-0.448-1-1s0.448-1,1-1s1,0.448,1,1S4.552,12,4,12z M8,12\tc-0.552,0-1-0.448-1-1s0.448-1,1-1s1,0.448,1,1S8.552,12,8,12z M8,3C7.447,3,7,2.552,7,2s0.448-1,1-1s1,0.448,1,1S8.552,3,8,3z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/chart--scatterplot.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/chart--scatterplot.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/chart--scatterplot.svg");
    }
}
