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

/* @bundles/CoreBundle/Assets/pictograms/code--generation--chat.svg */
class __TwigTemplate_dd194073f16df083f652dea8d8fda414 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M13.334,19.134l-0.669-0.268l4-10\tl0.668,0.268L13.334,19.134z M19.255,18.255l-0.51-0.51L22.491,14l-3.746-3.746l0.51-0.509L23.509,14L19.255,18.255z M10.746,18.255\tL6.491,14l4.255-4.254l0.509,0.509L7.509,14l3.745,3.745L10.746,18.255z M15.322,30.161l-0.644-0.322l3-6\tC17.74,23.717,17.864,23.64,18,23.64h6c2.007,0,3.64-1.633,3.64-3.64v-7h0.721v7c0,2.404-1.956,4.36-4.36,4.36h-5.777L15.322,30.161\tz M15,24.36H6c-2.404,0-4.36-1.956-4.36-4.36V8c0-2.404,1.956-4.36,4.36-4.36h13v0.72H6C3.993,4.36,2.36,5.993,2.36,8v12\tc0,2.007,1.633,3.64,3.64,3.64h9V24.36z M28.36,7h-0.72V4.36H25V3.64h2.64V1h0.721v2.64H31v0.72h-2.64V7z M28.5,10.5h-1v-1h1V10.5z M22.5,3.5h-1v1h1V3.5z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/code--generation--chat.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/code--generation--chat.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/code--generation--chat.svg");
    }
}
