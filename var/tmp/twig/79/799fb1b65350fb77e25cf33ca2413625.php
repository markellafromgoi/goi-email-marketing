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

/* @bundles/CoreBundle/Assets/pictograms/star.svg */
class __TwigTemplate_d51f76c7989010e5a23a2d23550138a2 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M7.333,29.36c-0.076,0-0.151-0.024-0.215-0.071\tc-0.128-0.096-0.178-0.264-0.123-0.413l3.569-9.733L1.8,13.299c-0.132-0.088-0.191-0.252-0.145-0.404\tC1.702,12.744,1.841,12.64,2,12.64h10.732l2.923-9.744c0.091-0.305,0.599-0.305,0.689,0l2.923,9.744H30\tc0.158,0,0.299,0.104,0.345,0.255s-0.013,0.316-0.146,0.404l-8.764,5.843l3.569,9.733c0.055,0.149,0.005,0.317-0.123,0.413\tc-0.128,0.095-0.305,0.094-0.431-0.001L16,22.95l-8.451,6.338C7.485,29.336,7.41,29.36,7.333,29.36z M16,22.14\tc0.076,0,0.152,0.024,0.216,0.072l7.694,5.771l-3.248-8.858c-0.058-0.156,0-0.331,0.139-0.424l8.01-5.34H19\tc-0.159,0-0.299-0.104-0.345-0.256L16,4.253l-2.655,8.851C13.299,13.256,13.159,13.36,13,13.36H3.189L11.2,18.7\tc0.138,0.093,0.195,0.268,0.138,0.424L8.09,27.982l7.694-5.771C15.848,22.164,15.924,22.14,16,22.14z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/star.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/star.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/star.svg");
    }
}
