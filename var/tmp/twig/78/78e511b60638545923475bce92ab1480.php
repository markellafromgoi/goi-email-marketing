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

/* @bundles/CoreBundle/Assets/pictograms/ibm--z-open-enterprise-languages.svg */
class __TwigTemplate_334b22efc9f81fba52d8c26e19de0e17 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M23.255,30.255l-0.51-0.51\tL27.491,25l-4.746-4.745l0.51-0.51L28.509,25L23.255,30.255z M19.745,30.255L14.491,25l5.254-5.255l0.51,0.51L15.509,25l4.746,4.745\tL19.745,30.255z M23.36,14.36h-0.72V5.64h0.721L23.36,14.36L23.36,14.36z M19.36,14.36h-0.72V5.64h0.721L19.36,14.36L19.36,14.36z M7.36,14.36H6.64V5.64h0.72C7.36,5.64,7.36,14.36,7.36,14.36z M11,27.36H3c-0.199,0-0.36-0.161-0.36-0.36V3\tc0-0.199,0.161-0.36,0.36-0.36h24c0.199,0,0.36,0.161,0.36,0.36v14h-0.72V3.36H3.36v23.28H11V27.36z M14,14.36h-3\tc-0.75,0-1.36-0.61-1.36-1.36V7c0-0.75,0.61-1.36,1.36-1.36h3c0.75,0,1.36,0.61,1.36,1.36v6C15.36,13.75,14.75,14.36,14,14.36z M11,6.36c-0.353,0-0.64,0.287-0.64,0.64v6c0,0.353,0.287,0.64,0.64,0.64h3c0.353,0,0.64-0.287,0.64-0.64V7\tc0-0.353-0.287-0.64-0.64-0.64H11z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/ibm--z-open-enterprise-languages.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/ibm--z-open-enterprise-languages.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/ibm--z-open-enterprise-languages.svg");
    }
}
