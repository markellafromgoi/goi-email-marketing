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

/* @bundles/CoreBundle/Assets/pictograms/temperature--high.svg */
class __TwigTemplate_353bfd0ff509166a6c11c9db994eea27 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M12,31.36c-3.507,0-6.36-2.854-6.36-6.36c0-2.601,1.597-4.939,4-5.9V1\tc0-0.199,0.161-0.36,0.36-0.36h4c0.199,0,0.36,0.161,0.36,0.36v18.1c2.403,0.961,4,3.301,4,5.9C18.36,28.507,15.507,31.36,12,31.36z M10.36,6.36v12.989c0,0.152-0.096,0.288-0.24,0.34C7.871,20.484,6.36,22.618,6.36,25c0,3.11,2.53,5.64,5.64,5.64\ts5.64-2.529,5.64-5.64c0-2.381-1.511-4.516-3.76-5.312c-0.144-0.052-0.24-0.188-0.24-0.34V6.36H10.36z M10.36,5.64h3.28V1.36h-3.28\tV5.64z M22,18.36h-4v-0.72h4V18.36z M26,15.36h-8v-0.72h8V15.36z M22,12.36h-4v-0.72h4V12.36z M26,9.36h-8V8.64h8V9.36z M22,6.36h-4\tV5.64h4V6.36z M26,3.36h-8V2.64h8V3.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/temperature--high.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/temperature--high.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/temperature--high.svg");
    }
}
