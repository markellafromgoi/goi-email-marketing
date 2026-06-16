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

/* @bundles/CoreBundle/Assets/pictograms/document--security.svg */
class __TwigTemplate_67d019a071c4a784570e1ad5e36c5c42 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M24.5,31.36c-3.782,0-6.86-3.078-6.86-6.86V17c0-0.199,0.161-0.36,0.36-0.36h13\tc0.199,0,0.36,0.161,0.36,0.36v7.5C31.36,28.282,28.282,31.36,24.5,31.36z M18.36,17.36v7.14c0,3.386,2.754,6.14,6.14,6.14\ts6.14-2.754,6.14-6.14v-7.14H18.36z M16,31.36H1c-0.199,0-0.36-0.161-0.36-0.36V1c0-0.199,0.161-0.36,0.36-0.36h18\tc0.096,0,0.188,0.038,0.255,0.105l6,6C25.322,6.813,25.36,6.904,25.36,7v7h-0.72V7.36H19c-0.199,0-0.36-0.161-0.36-0.36V1.36H1.36\tv29.28H16V31.36z M19.36,6.64h4.771L19.36,1.869V6.64z M15,27.36H5v-0.72h10V27.36z M15,23.36H5v-0.72h10V23.36z M15,19.36H5v-0.72\th10V19.36z M5,15.36v-0.72h10v0.72H5z M21,11.36H5v-0.72h16V11.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/document--security.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/document--security.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/document--security.svg");
    }
}
