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

/* @bundles/CoreBundle/Assets/pictograms/ibm--elm-dcc.svg */
class __TwigTemplate_00d52f16689cc8b55e76f77d7a2d3329 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M27,31.36H5c-0.199,0-0.36-0.161-0.36-0.36V1\tc0-0.199,0.161-0.36,0.36-0.36h22c0.199,0,0.36,0.161,0.36,0.36v30C27.36,31.199,27.199,31.36,27,31.36z M5.36,30.64h21.28v-9.28\tH5.36V30.64z M5.36,20.64h21.28v-9.28H5.36V20.64z M5.36,10.64h21.28V1.36H5.36V10.64z M11,6c0,0.552-0.448,1-1,1S9,6.552,9,6\ts0.448-1,1-1S11,5.448,11,6z M10,15c-0.552,0-1,0.448-1,1s0.448,1,1,1s1-0.448,1-1S10.552,15,10,15z M10,25c-0.552,0-1,0.448-1,1\ts0.448,1,1,1s1-0.448,1-1S10.552,25,10,25z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/ibm--elm-dcc.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/ibm--elm-dcc.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/ibm--elm-dcc.svg");
    }
}
