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

/* @bundles/CoreBundle/Assets/pictograms/containers--02.svg */
class __TwigTemplate_38e231326f585f3c97268bfb10e4c7c2 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M29,31.36H3c-1.301,0-2.36-1.059-2.36-2.36V3\tc0-1.301,1.059-2.36,2.36-2.36h13v0.72H3C2.096,1.36,1.36,2.096,1.36,3v26c0,0.904,0.736,1.64,1.64,1.64h26\tc0.904,0,1.64-0.735,1.64-1.64V16h0.721v13C31.36,30.302,30.302,31.36,29,31.36z M25,25.36H7c-0.199,0-0.36-0.161-0.36-0.36V7\tc0-0.199,0.161-0.36,0.36-0.36h9c0.199,0,0.36,0.161,0.36,0.36v8.64H25c0.199,0,0.36,0.161,0.36,0.36v9\tC25.36,25.199,25.199,25.36,25,25.36z M16.36,24.64h8.28v-8.28h-8.28V24.64z M7.36,24.64h8.28v-8.28H7.36V24.64z M7.36,15.64h8.28\tV7.36H7.36V15.64z M31,10.36h-9c-0.199,0-0.36-0.161-0.36-0.36V1c0-0.199,0.161-0.36,0.36-0.36h9c0.199,0,0.36,0.161,0.36,0.36v9\tC31.36,10.199,31.199,10.36,31,10.36z M22.36,9.64h8.279V1.36H22.36V9.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/containers--02.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/containers--02.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/containers--02.svg");
    }
}
