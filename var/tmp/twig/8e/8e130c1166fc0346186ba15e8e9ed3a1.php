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

/* @bundles/CoreBundle/Assets/pictograms/incident-reporter.svg */
class __TwigTemplate_ddfb986d61a7db2c589dbe9ba7724c3f extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M30,31.36H16\tc-0.127,0-0.244-0.067-0.309-0.176s-0.068-0.244-0.008-0.355l7-13c0.127-0.232,0.508-0.232,0.635,0l7,13\tc0.06,0.111,0.057,0.247-0.009,0.355C30.244,31.293,30.127,31.36,30,31.36z M16.603,30.64h12.795L23,18.76L16.603,30.64z M13,31.36\tH2c-0.199,0-0.36-0.161-0.36-0.36V3c0-0.199,0.161-0.36,0.36-0.36h5.64V2c0-0.199,0.161-0.36,0.36-0.36h1.64V1\tc0-0.199,0.161-0.36,0.36-0.36h5c0.199,0,0.36,0.161,0.36,0.36v0.64H17c0.199,0,0.36,0.161,0.36,0.36v0.64H23\tc0.199,0,0.36,0.161,0.36,0.36v12h-0.72V3.36h-5.28V4c0,0.199-0.161,0.36-0.36,0.36H8C7.801,4.36,7.64,4.199,7.64,4V3.36H2.36v27.28\tH13V31.36z M8.36,3.64h8.28V2.36H15c-0.199,0-0.36-0.161-0.36-0.36V1.36h-4.28V2c0,0.199-0.161,0.36-0.36,0.36H8.36V3.64z M23.36,27\th-0.72v-5h0.721L23.36,27L23.36,27z M16,23.36H5v-0.72h11V23.36z M18,19.36H5v-0.72h13V19.36z M20,15.36H5v-0.72h15V15.36z M20,11.36H5v-0.72h15V11.36z M23.5,29c0,0.276-0.224,0.5-0.5,0.5s-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5S23.5,28.724,23.5,29z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/incident-reporter.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/incident-reporter.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/incident-reporter.svg");
    }
}
