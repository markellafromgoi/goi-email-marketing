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

/* @bundles/CoreBundle/Assets/pictograms/resource-health.svg */
class __TwigTemplate_c9f09a30e37e17be3e234db52910062f extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M22,31.36h-2c-0.199,0-0.36-0.161-0.36-0.36\tv-0.64h-7.28V31c0,0.199-0.161,0.36-0.36,0.36h-2c-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36h0.64v-7.28H3.36\tV22c0,0.199-0.161,0.36-0.36,0.36H1c-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36h0.64v-7.28H1\tc-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v0.64h7.28V3.36H10\tC9.801,3.36,9.64,3.199,9.64,3V1c0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v0.64h7.28V1\tc0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-0.64v7.28h7.279V10\tc0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-0.64v7.28H31\tc0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-2c-0.199,0-0.36-0.161-0.36-0.36v-0.64h-7.28v7.279H22\tc0.199,0,0.36,0.161,0.36,0.36v2C22.36,31.199,22.199,31.36,22,31.36z M20.36,30.64h1.279v-1.28H20.36V30.64z M10.36,30.64h1.28\tv-1.28h-1.28V30.64z M12.36,29.64h7.28V29c0-0.199,0.161-0.36,0.36-0.36h0.64v-7.28h-9.28v7.279H12c0.199,0,0.36,0.161,0.36,0.36\tV29.64z M29.36,21.64h1.279v-1.28H29.36V21.64z M1.36,21.64h1.28v-1.28H1.36V21.64z M21.36,20.64h7.279V20\tc0-0.199,0.161-0.36,0.36-0.36h0.64v-7.28H29c-0.199,0-0.36-0.161-0.36-0.36v-0.64h-7.28V20.64z M11.36,20.64h9.28v-9.28h-9.28\tV20.64z M3.36,20.64h7.28v-9.28H3.36V12c0,0.199-0.161,0.36-0.36,0.36H2.36v7.28H3c0.199,0,0.36,0.161,0.36,0.36\tC3.36,20,3.36,20.64,3.36,20.64z M29.36,11.64h1.279v-1.28H29.36V11.64z M1.36,11.64h1.28v-1.28H1.36V11.64z M11.36,10.64h9.28V3.36\tH20c-0.199,0-0.36-0.161-0.36-0.36V2.36h-7.28V3c0,0.199-0.161,0.36-0.36,0.36h-0.64C11.36,3.36,11.36,10.64,11.36,10.64z M20.36,2.64h1.279V1.36H20.36V2.64z M10.36,2.64h1.28V1.36h-1.28V2.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/resource-health.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/resource-health.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/resource-health.svg");
    }
}
