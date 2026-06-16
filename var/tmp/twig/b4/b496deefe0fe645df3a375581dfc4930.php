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

/* @bundles/CoreBundle/Assets/pictograms/population--diagram.svg */
class __TwigTemplate_01ba5ea1f077f41314400113c083aecb extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16.36,31h-0.72v-2.64H1c-0.199,0-0.36-0.161-0.36-0.36v-4c0-0.199,0.161-0.36,0.36-0.36h14.64\tv-2.28H4c-0.199,0-0.36-0.161-0.36-0.36v-4c0-0.199,0.161-0.36,0.36-0.36h11.64v-2.28H7c-0.199,0-0.36-0.161-0.36-0.36v-4\tc0-0.199,0.161-0.36,0.36-0.36h8.64V7.36H10C9.801,7.36,9.64,7.199,9.64,7V3c0-0.199,0.161-0.36,0.36-0.36h5.64V1h0.72v1.64H22\tc0.199,0,0.36,0.161,0.36,0.36v4c0,0.199-0.161,0.36-0.36,0.36h-5.64v2.28H25c0.199,0,0.36,0.161,0.36,0.36v4\tc0,0.199-0.161,0.36-0.36,0.36h-8.64v2.28H28c0.199,0,0.36,0.161,0.36,0.36v4c0,0.199-0.161,0.36-0.36,0.36H16.36v2.279H31\tc0.199,0,0.36,0.161,0.36,0.36v4c0,0.199-0.161,0.36-0.36,0.36H16.36V31z M16.36,27.64h14.28v-3.28H16.36V27.64z M1.36,27.64h14.28\tv-3.28H1.36V27.64z M16.36,20.64h11.28v-3.28H16.36V20.64z M4.36,20.64h11.28v-3.28H4.36V20.64z M16.36,13.64h8.28v-3.28h-8.28\tV13.64z M7.36,13.64h8.28v-3.28H7.36V13.64z M16.36,6.64h5.28V3.36h-5.28V6.64z M10.36,6.64h5.28V3.36h-5.28\tC10.36,3.36,10.36,6.64,10.36,6.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/population--diagram.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/population--diagram.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/population--diagram.svg");
    }
}
