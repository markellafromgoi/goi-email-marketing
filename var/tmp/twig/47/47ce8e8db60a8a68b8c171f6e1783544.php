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

/* @bundles/CoreBundle/Assets/pictograms/luggage.svg */
class __TwigTemplate_0b132f51b61006d4c1b2bb2344c86d01 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M20.5,31.36c-1.025,0-1.86-0.835-1.86-1.86v-0.14h-5.28v0.14c0,1.025-0.834,1.86-1.86,1.86\ts-1.86-0.835-1.86-1.86v-0.14H8c-0.199,0-0.36-0.161-0.36-0.36V9c0-0.199,0.161-0.36,0.36-0.36h4.64V1c0-0.199,0.161-0.36,0.36-0.36\th6c0.199,0,0.36,0.161,0.36,0.36v7.64H24c0.199,0,0.36,0.161,0.36,0.36v20c0,0.199-0.161,0.36-0.36,0.36h-1.64v0.14\tC22.36,30.525,21.525,31.36,20.5,31.36z M19.36,29.36v0.14c0,0.629,0.511,1.14,1.14,1.14s1.14-0.511,1.14-1.14v-0.14H19.36z M10.36,29.36v0.14c0,0.629,0.512,1.14,1.14,1.14s1.14-0.511,1.14-1.14v-0.14H10.36z M8.36,28.64h15.28V9.36H8.36V28.64z M13.36,8.64h5.28V1.36h-5.28C13.36,1.36,13.36,8.64,13.36,8.64z M21,25.36H11v-0.72h10V25.36z M21,22.36H11v-0.72h10V22.36z M21,19.36H11v-0.72h10V19.36z M21,16.36H11v-0.72h10V16.36z M21,13.36H11v-0.72h10V13.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/luggage.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/luggage.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/luggage.svg");
    }
}
