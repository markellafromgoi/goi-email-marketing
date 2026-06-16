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

/* @bundles/CoreBundle/Assets/pictograms/q-q-plot.svg */
class __TwigTemplate_9a69bb3eafe7a26055176beb7d16bcc1 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M11,12c0,0.552-0.447,1-1,1c-0.553,0-1-0.448-1-1s0.447-1,1-1S11,11.448,11,12 M15,8c0-0.552-0.447-1-1-1\tc-0.553,0-1,0.448-1,1s0.447,1,1,1S15,8.552,15,8 M21,7c0-0.552-0.447-1-1-1s-1,0.448-1,1s0.447,1,1,1S21,7.552,21,7 M10,18\tc0-0.552-0.447-1-1-1c-0.553,0-1,0.448-1,1s0.447,1,1,1S10,18.552,10,18 M13,25c0-0.552-0.447-1-1-1c-0.553,0-1,0.448-1,1\ts0.447,1,1,1S13,25.552,13,25 M28,10c0-0.552-0.447-1-1-1s-1,0.448-1,1s0.447,1,1,1S28,10.552,28,10 M31,31.36H1\tc-0.199,0-0.36-0.161-0.36-0.36V1h0.72v29.64H31V31.36z M4.254,28.255l-0.509-0.51l25-25l0.51,0.509L4.254,28.255z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/q-q-plot.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/q-q-plot.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/q-q-plot.svg");
    }
}
