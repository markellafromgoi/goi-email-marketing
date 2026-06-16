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

/* @bundles/CoreBundle/Assets/pictograms/compost--bin.svg */
class __TwigTemplate_b1dab653ffde24b4fb39c4e5ed6ad2c5 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M26,31.36H6c-0.199,0-0.36-0.161-0.36-0.36V5.36H2V4.64h8.64V1c0-0.199,0.161-0.36,0.36-0.36h10\tc0.199,0,0.36,0.161,0.36,0.36v3.64H30v0.72h-3.64V31C26.36,31.199,26.199,31.36,26,31.36z M6.36,30.64h19.28V5.36H6.36V30.64z M11.36,4.64h9.28V1.36h-9.28V4.64z M22,25.36H10v-0.72h5.64v-4.28H14c-2.404,0-4.36-1.956-4.36-4.36v-2\tc0-0.199,0.161-0.36,0.36-0.36h2c1.529,0,2.877,0.792,3.656,1.986c0.19-2.23,2.066-3.986,4.344-3.986h2\tc0.199,0,0.36,0.161,0.36,0.36v2c0,2.404-1.956,4.36-4.36,4.36h-1.64v6.279H22V25.36z M10.36,14.36V16c0,2.007,1.633,3.64,3.64,3.64\th1.131l-2.385-2.385l0.509-0.509l2.386,2.385V18c0-2.007-1.633-3.64-3.64-3.64H10.36z M16.869,17.64H18\tc2.007,0,3.64-1.632,3.64-3.64v-1.64H20c-2.007,0-3.64,1.633-3.64,3.64v1.131l2.385-2.385l0.51,0.509L16.869,17.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/compost--bin.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/compost--bin.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/compost--bin.svg");
    }
}
