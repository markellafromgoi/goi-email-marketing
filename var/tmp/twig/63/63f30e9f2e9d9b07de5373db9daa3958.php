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

/* @bundles/CoreBundle/Assets/pictograms/transparent-supply.svg */
class __TwigTemplate_1c85aae2461b24d917dd59df60082551 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M30,30.36h-6c-0.199,0-0.36-0.161-0.36-0.36\tv-2.64H8.5c-3.231,0-5.86-2.629-5.86-5.86s2.628-5.86,5.86-5.86H10v0.72H8.5c-2.834,0-5.14,2.306-5.14,5.14s2.306,5.14,5.14,5.14\th15.14V24c0-0.199,0.161-0.36,0.36-0.36h6c0.199,0,0.36,0.161,0.36,0.36v6C30.36,30.199,30.199,30.36,30,30.36z M24.36,29.64h5.279\tv-5.28H24.36V29.64z M21.36,22h-0.72v-3c0-0.797-0.843-1.64-1.64-1.64h-6c-0.797,0-1.64,0.843-1.64,1.64v3h-0.72v-3\tc0-1.191,1.169-2.36,2.36-2.36h6c1.191,0,2.36,1.168,2.36,2.36V22z M23.5,16.36H22v-0.72h1.5c2.834,0,5.14-2.306,5.14-5.14\ts-2.306-5.14-5.14-5.14H8.36V8c0,0.199-0.161,0.36-0.36,0.36H2C1.801,8.36,1.64,8.199,1.64,8V2c0-0.199,0.161-0.36,0.36-0.36h6\tc0.199,0,0.36,0.161,0.36,0.36v2.64H23.5c3.231,0,5.86,2.628,5.86,5.86S26.731,16.36,23.5,16.36z M2.36,7.64h5.28V2.36H2.36V7.64z M16,15.36c-1.577,0-2.86-1.283-2.86-2.86S14.423,9.64,16,9.64s2.86,1.283,2.86,2.86S17.577,15.36,16,15.36z M16,10.36\tc-1.18,0-2.14,0.96-2.14,2.14s0.96,2.14,2.14,2.14s2.14-0.96,2.14-2.14S17.18,10.36,16,10.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/transparent-supply.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/transparent-supply.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/transparent-supply.svg");
    }
}
