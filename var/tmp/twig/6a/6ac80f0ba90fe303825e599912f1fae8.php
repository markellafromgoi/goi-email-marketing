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

/* @bundles/CoreBundle/Assets/pictograms/ibm--engineering-requirement-doors.svg */
class __TwigTemplate_072e3e3aa405a4808a95d2844a5a8509 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M18,16c0.552,0,1,0.448,1,1\ts-0.448,1-1,1s-1-0.448-1-1S17.448,16,18,16z M21.36,30V2c0-0.199-0.161-0.36-0.36-0.36H2C1.801,1.64,1.64,1.801,1.64,2v28\tc0,0.199,0.161,0.36,0.36,0.36h19C21.199,30.36,21.36,30.199,21.36,30z M2.36,2.36h18.28v27.28H2.36V2.36z M30.36,28V4\tc0-0.199-0.161-0.36-0.36-0.36h-7v0.72h6.64v23.28H23v0.721h7C30.199,28.36,30.36,28.199,30.36,28z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/ibm--engineering-requirement-doors.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/ibm--engineering-requirement-doors.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/ibm--engineering-requirement-doors.svg");
    }
}
