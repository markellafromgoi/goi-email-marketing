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

/* @bundles/CoreBundle/Assets/pictograms/pill--bottle--01.svg */
class __TwigTemplate_379b449d5c561caeb0a7d6db3d57cdfa extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M24,31.36H8c-0.199,0-0.36-0.161-0.36-0.36V7.36H6C5.801,7.36,5.64,7.199,5.64,7V1\tc0-0.199,0.161-0.36,0.36-0.36h20c0.199,0,0.36,0.161,0.36,0.36v6c0,0.199-0.161,0.36-0.36,0.36h-1.64V31\tC24.36,31.199,24.199,31.36,24,31.36z M8.36,30.64h15.28v-4.28H8.36V30.64z M8.36,25.64h15.28V12.36H8.36V25.64z M8.36,11.64h15.28\tV7.36H8.36V11.64z M24,6.64h1.64V1.36h-1.28V5h-0.72V1.36h-3.28V5h-0.72V1.36h-3.28V5h-0.72V1.36h-3.28V5h-0.72V1.36H8.36V5H7.64\tV1.36H6.36v5.28C6.36,6.64,24,6.64,24,6.64z M21,20.36H11v-0.72h10V20.36z M21,18.36H11v-0.72h10V18.36z M16,15.36h-5v-0.72h5V15.36\tz\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/pill--bottle--01.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/pill--bottle--01.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/pill--bottle--01.svg");
    }
}
