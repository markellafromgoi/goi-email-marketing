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

/* @bundles/CoreBundle/Assets/pictograms/outcome-focused.svg */
class __TwigTemplate_08471f56648f1999c146d43e3e04f5d4 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36C7.53,31.36,0.64,24.47,0.64,16\tS7.53,0.64,16,0.64S31.36,7.53,31.36,16S24.47,31.36,16,31.36z M16,1.36C7.927,1.36,1.36,7.927,1.36,16\tc0,8.072,6.567,14.64,14.64,14.64c8.072,0,14.64-6.567,14.64-14.64S24.072,1.36,16,1.36z M30.745,31.255l-3-3l0.51-0.51l3,3\tL30.745,31.255z M1.254,31.255l-0.509-0.51l3-3l0.509,0.51L1.254,31.255z M24.745,25.255l-3.385-3.386V24h-0.72v-3.36H24v0.721\th-2.131l3.386,3.385L24.745,25.255z M7.254,25.255l-0.509-0.51l3.385-3.385H8v-0.72h3.36V24h-0.72v-2.131L7.254,25.255z M16,20.36\tc-2.404,0-4.36-1.956-4.36-4.36s1.956-4.36,4.36-4.36s4.36,1.956,4.36,4.36S18.404,20.36,16,20.36z M16,12.36\tc-2.007,0-3.64,1.633-3.64,3.64s1.633,3.64,3.64,3.64s3.64-1.633,3.64-3.64S18.007,12.36,16,12.36z M24,11.36h-3.36V8h0.721v2.131\tl3.385-3.385l0.51,0.509l-3.386,3.386H24V11.36z M11.36,11.36H8v-0.72h2.131L6.746,7.254l0.509-0.509l3.386,3.385V8h0.72v3.36H11.36\tz M28.255,4.254l-0.51-0.509l3-3l0.51,0.509L28.255,4.254z M3.746,4.254l-3-3l0.509-0.509l3,3L3.746,4.254z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/outcome-focused.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/outcome-focused.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/outcome-focused.svg");
    }
}
