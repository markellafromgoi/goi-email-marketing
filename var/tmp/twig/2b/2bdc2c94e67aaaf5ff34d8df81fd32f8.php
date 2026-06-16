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

/* @bundles/CoreBundle/Assets/pictograms/dedicated--host.svg */
class __TwigTemplate_3da733d957f355172ac28960880ef5a4 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M30,31.36H2c-0.199,0-0.36-0.161-0.36-0.36v-8\tc0-0.199,0.161-0.36,0.36-0.36h28v0.721H2.36v7.279H30V31.36z M30,28.36c-0.625,0-1.153-0.425-1.312-1H6v-0.72h22.688\tc0.158-0.575,0.687-1,1.312-1c0.75,0,1.36,0.61,1.36,1.36S30.75,28.36,30,28.36z M30,26.36c-0.353,0-0.64,0.287-0.64,0.64\ts0.287,0.64,0.64,0.64s0.64-0.287,0.64-0.64S30.353,26.36,30,26.36z M30,20.36H2c-0.199,0-0.36-0.161-0.36-0.36v-8\tc0-0.199,0.161-0.36,0.36-0.36h28v0.72H2.36v7.28H30V20.36z M30,17.36c-0.625,0-1.153-0.425-1.312-1H6v-0.72h22.688\tc0.158-0.576,0.687-1,1.312-1c0.75,0,1.36,0.61,1.36,1.36S30.75,17.36,30,17.36z M30,15.36c-0.353,0-0.64,0.287-0.64,0.64\ts0.287,0.64,0.64,0.64s0.64-0.287,0.64-0.64S30.353,15.36,30,15.36z M30,9.36H2C1.801,9.36,1.64,9.199,1.64,9V1\tc0-0.199,0.161-0.36,0.36-0.36h28v0.72H2.36v7.28H30V9.36z M30,6.36c-0.625,0-1.153-0.424-1.312-1H6V4.64h22.688\tc0.158-0.576,0.687-1,1.312-1c0.75,0,1.36,0.61,1.36,1.36S30.75,6.36,30,6.36z M30,4.36c-0.353,0-0.64,0.287-0.64,0.64\tS29.647,5.64,30,5.64S30.64,5.353,30.64,5S30.353,4.36,30,4.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/dedicated--host.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/dedicated--host.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/dedicated--host.svg");
    }
}
