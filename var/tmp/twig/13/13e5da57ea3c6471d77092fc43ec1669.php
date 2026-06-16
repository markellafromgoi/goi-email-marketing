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

/* @bundles/CoreBundle/Assets/pictograms/select--product.svg */
class __TwigTemplate_c30d2e743a170f0cc56ed7716bf7c24c extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M23,10.509l-2.255-2.255l0.51-0.509L23,9.491l3.745-3.745l0.51,0.509L23,10.509z M30.36,30V18\tc0-0.199-0.161-0.36-0.36-0.36H18c-0.199,0-0.36,0.161-0.36,0.36v12c0,0.199,0.161,0.36,0.36,0.36h12\tC30.199,30.36,30.36,30.199,30.36,30z M18.36,18.36h11.28v11.28H18.36V18.36z M14.36,30V18c0-0.199-0.161-0.36-0.36-0.36H2\tc-0.199,0-0.36,0.161-0.36,0.36v12c0,0.199,0.161,0.36,0.36,0.36h12C14.199,30.36,14.36,30.199,14.36,30z M2.36,18.36h11.28v11.28\tH2.36V18.36z M30.36,14V2c0-0.199-0.161-0.36-0.36-0.36H18c-0.199,0-0.36,0.161-0.36,0.36v12c0,0.199,0.161,0.36,0.36,0.36h12\tC30.199,14.36,30.36,14.199,30.36,14z M18.36,2.36h11.28v11.28H18.36V2.36z M14.36,14V2c0-0.199-0.161-0.36-0.36-0.36H2\tC1.801,1.64,1.64,1.801,1.64,2v12c0,0.199,0.161,0.36,0.36,0.36h12C14.199,14.36,14.36,14.199,14.36,14z M2.36,2.36h11.28v11.28\tH2.36V2.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/select--product.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/select--product.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/select--product.svg");
    }
}
