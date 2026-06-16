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

/* @bundles/CoreBundle/Assets/pictograms/graphic-intensive-workloads.svg */
class __TwigTemplate_97ad9b92487b92ec0f3216c9f974c70e extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M24,31.36h-2\tc-0.199,0-0.36-0.161-0.36-0.36v-0.64H3.36V31c0,0.199-0.161,0.36-0.36,0.36H1c-0.199,0-0.36-0.161-0.36-0.36v-2\tc0-0.199,0.161-0.36,0.36-0.36h0.64V3.36H1C0.801,3.36,0.64,3.199,0.64,3V1c0-0.199,0.161-0.36,0.36-0.36h2\tc0.199,0,0.36,0.161,0.36,0.36v0.64H30c0.199,0,0.36,0.161,0.36,0.36v28c0,0.199-0.161,0.36-0.36,0.36h-5.64V31\tC24.36,31.199,24.199,31.36,24,31.36z M22.36,30.64h1.279v-1.28H22.36V30.64z M1.36,30.64h1.28v-1.28H1.36V30.64z M24.36,29.64\th5.279V2.36H3.36V3c0,0.199-0.161,0.36-0.36,0.36H2.36v5.28h19.28V8c0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v2\tc0,0.199-0.161,0.36-0.36,0.36h-0.64v18.28H24c0.199,0,0.36,0.161,0.36,0.36V29.64z M16.36,29.64h5.28V29\tc0-0.199,0.161-0.36,0.36-0.36h0.64V10.36H22c-0.199,0-0.36-0.161-0.36-0.36V9.36H2.36v6.28H16c0.199,0,0.36,0.161,0.36,0.36V29.64z M9.36,29.64h6.28V16.36H2.36v6.28H9c0.199,0,0.36,0.161,0.36,0.36V29.64z M3.36,29.64h5.28v-6.28H2.36v5.279H3\tc0.199,0,0.36,0.161,0.36,0.36C3.36,28.999,3.36,29.64,3.36,29.64z M22.36,9.64h1.279V8.36H22.36V9.64z M1.36,2.64h1.28V1.36H1.36\tV2.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/graphic-intensive-workloads.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/graphic-intensive-workloads.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/graphic-intensive-workloads.svg");
    }
}
