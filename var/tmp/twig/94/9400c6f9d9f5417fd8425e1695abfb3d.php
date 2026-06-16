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

/* @bundles/CoreBundle/Assets/pictograms/lockers.svg */
class __TwigTemplate_be63258b28796d004f95a92bb7d5049a extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M26,29.36c-0.199,0-0.36-0.161-0.36-0.36v-2\tc0-0.199,0.161-0.36,0.36-0.36s0.36,0.161,0.36,0.36v2C26.36,29.199,26.199,29.36,26,29.36z M18,29.36\tc-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36s0.36,0.161,0.36,0.36v2C18.36,29.199,18.199,29.36,18,29.36z M10,29.36c-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36s0.36,0.161,0.36,0.36v2\tC10.36,29.199,10.199,29.36,10,29.36z M26,14.36c-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36\ts0.36,0.161,0.36,0.36v2C26.36,14.199,26.199,14.36,26,14.36z M18,14.36c-0.199,0-0.36-0.161-0.36-0.36v-2\tc0-0.199,0.161-0.36,0.36-0.36s0.36,0.161,0.36,0.36v2C18.36,14.199,18.199,14.36,18,14.36z M10,14.36\tc-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36s0.36,0.161,0.36,0.36v2C10.36,14.199,10.199,14.36,10,14.36z M27.816,31.36H4c-0.199,0-0.36-0.161-0.36-0.36V1c0-0.199,0.161-0.36,0.36-0.36h23.816c0.199,0,0.36,0.161,0.36,0.36v30\tC28.177,31.199,28.016,31.36,27.816,31.36z M20.36,30.64h7.096V16.36H20.36V30.64z M12.36,30.64h7.28V16.36h-7.28\tC12.36,16.36,12.36,30.64,12.36,30.64z M4.36,30.64h7.28V16.36H4.36V30.64z M20.36,15.64h7.096V1.36H20.36V15.64z M12.36,15.64h7.28\tV1.36h-7.28C12.36,1.36,12.36,15.64,12.36,15.64z M4.36,15.64h7.28V1.36H4.36V15.64z M26,24.36h-4v-0.72h4V24.36z M18,24.36h-4\tv-0.72h4V24.36z M10,24.36H6v-0.72h4V24.36z M26,22.36h-4v-0.72h4V22.36z M18,22.36h-4v-0.72h4V22.36z M10,22.36H6v-0.72h4V22.36z M26,20.36h-4v-0.72h4V20.36z M18,20.36h-4v-0.72h4V20.36z M10,20.36H6v-0.72h4V20.36z M26,9.36h-4V8.64h4V9.36z M18,9.36h-4V8.64h4\tV9.36z M10,9.36H6V8.64h4V9.36z M26,7.36h-4V6.64h4V7.36z M18,7.36h-4V6.64h4V7.36z M10,7.36H6V6.64h4V7.36z M26,5.36h-4V4.64h4\tV5.36z M18,5.36h-4V4.64h4V5.36z M10,5.36H6V4.64h4V5.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/lockers.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/lockers.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/lockers.svg");
    }
}
