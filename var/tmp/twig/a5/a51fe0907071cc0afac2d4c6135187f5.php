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

/* @bundles/CoreBundle/Assets/pictograms/flexible--infrastructure.svg */
class __TwigTemplate_f2c4e539892ddae1c410fe3ffdce4d19 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M20.5,12.5c-0.3,0-0.5-0.2-0.5-0.5s0.2-0.5,0.5-0.5S21,11.7,21,12S20.8,12.5,20.5,12.5z M21,19c0-0.3-0.2-0.5-0.5-0.5S20,18.7,20,19s0.2,0.5,0.5,0.5S21,19.3,21,19z M17,18.6h-6v0.7h6V18.6z M17,11.6h-6v0.7h6V11.6z M23.4,10c0-0.2-0.2-0.4-0.4-0.4H9c-0.2,0-0.4,0.2-0.4,0.4v5c0,0.2,0.2,0.4,0.4,0.4h14c0.2,0,0.4-0.2,0.4-0.4V10z M22.6,14.6H9.4\tv-4.3h13.3V14.6z M23,16.6H9c-0.2,0-0.4,0.2-0.4,0.4v5c0,0.2,0.2,0.4,0.4,0.4h14c0.2,0,0.4-0.2,0.4-0.4v-5\tC23.4,16.8,23.2,16.6,23,16.6z M22.6,21.6H9.4v-4.3h13.3V21.6z M12,4.4c1.1,0,1.6,0.6,1.6,1.6v3h0.7V6c0-1.5-0.9-2.4-2.4-2.4H2.9\tl2.4-2.4L4.7,0.7L1.5,4l3.3,3.3l0.5-0.5L2.9,4.4H12z M20.6,1.9V9h0.7V1.9l2.4,2.4l0.5-0.5L21,0.5l-3.3,3.3l0.5,0.5L20.6,1.9z M11.4,30.1V23h-0.7v7.1l-2.4-2.4l-0.5,0.5l3.3,3.3l3.3-3.3l-0.5-0.5L11.4,30.1z M27.3,24.7l-0.5,0.5l2.4,2.4H20\tc-1.1,0-1.6-0.6-1.6-1.6v-3h-0.7v3c0,1.5,0.9,2.4,2.4,2.4h9.1l-2.4,2.4l0.5,0.5l3.3-3.3L27.3,24.7z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/flexible--infrastructure.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/flexible--infrastructure.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/flexible--infrastructure.svg");
    }
}
