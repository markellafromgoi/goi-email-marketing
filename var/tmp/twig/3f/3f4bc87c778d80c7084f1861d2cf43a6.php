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

/* @bundles/CoreBundle/Assets/pictograms/notifications.svg */
class __TwigTemplate_c624789e0528a853270aa6bc55788246 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31,28.86c-0.094,0-0.186-0.037-0.255-0.105\tL25.35,23.36H3c-1.301,0-2.36-1.059-2.36-2.36V5c0-1.301,1.059-2.36,2.36-2.36h26c1.302,0,2.36,1.059,2.36,2.36v23.5\tc0,0.146-0.088,0.277-0.223,0.333C31.093,28.851,31.047,28.86,31,28.86z M3,3.36C2.096,3.36,1.36,4.096,1.36,5v16\tc0,0.904,0.736,1.64,1.64,1.64h22.5c0.096,0,0.188,0.038,0.255,0.105l4.885,4.886V5c0-0.904-0.735-1.64-1.64-1.64\tC29,3.36,3,3.36,3,3.36z M25,17.36H7v-0.72h18V17.36z M25,13.36H7v-0.72h18V13.36z M25,9.36H7V8.64h18V9.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/notifications.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/notifications.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/notifications.svg");
    }
}
