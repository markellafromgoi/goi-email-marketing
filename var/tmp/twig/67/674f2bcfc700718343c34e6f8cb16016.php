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

/* @bundles/CoreBundle/Assets/pictograms/generate--ai.svg */
class __TwigTemplate_412f8dcfd1988e95bb5cffb232ed419d extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16.424,21.001l-0.98-2.886h-3.95l-0.98,2.886\th-1.19l3.418-9.777h1.499l3.418,9.777H16.424z M13.497,12.316h-0.07l-1.653,4.762h3.376L13.497,12.316z M18.814,21.001v-0.98h1.373\tv-7.816h-1.373v-0.98h3.922v0.98h-1.373v7.816h1.373v0.98H18.814z M30,30.36H2c-0.199,0-0.36-0.161-0.36-0.36V2\tc0-0.199,0.161-0.36,0.36-0.36h12v0.72H2.36v27.28h27.28V18h0.721v12C30.36,30.199,30.199,30.36,30,30.36z M30.36,14h-0.72v-2h0.721\tL30.36,14L30.36,14z M26.36,10h-0.72V6.36H22V5.64h3.64V2h0.721v3.64H30v0.72h-3.64V10z M20,2.36h-2V1.64h2V2.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/generate--ai.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/generate--ai.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/generate--ai.svg");
    }
}
