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

/* @bundles/CoreBundle/Assets/pictograms/network--of-devices.svg */
class __TwigTemplate_099920c69ca4e32b9ef34ef8b825b278 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M3,31.36H1c-0.199,0-0.36-0.161-0.36-0.36\tv-2c0-0.199,0.161-0.36,0.36-0.36h0.64V2c0-0.199,0.161-0.36,0.36-0.36h26.64V1c0-0.199,0.161-0.36,0.36-0.36h2\tc0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-0.64V30c0,0.199-0.161,0.36-0.36,0.36H3.36V31\tC3.36,31.199,3.199,31.36,3,31.36z M1.36,30.64h1.28v-1.28H1.36V30.64z M3.36,29.64h26.28v-6.28H9.36V24\tc0,0.199-0.161,0.36-0.36,0.36H7c-0.199,0-0.36-0.161-0.36-0.36v-0.64H2.36v5.279H3c0.199,0,0.36,0.161,0.36,0.36\tC3.36,28.999,3.36,29.64,3.36,29.64z M7.36,23.64h1.28v-1.28H7.36V23.64z M9.36,22.64h20.28v-6.28H17.36V17\tc0,0.199-0.161,0.36-0.36,0.36h-2c-0.199,0-0.36-0.161-0.36-0.36v-0.64H2.36v6.28h4.28V22c0-0.199,0.161-0.36,0.36-0.36h2\tc0.199,0,0.36,0.161,0.36,0.36V22.64z M15.36,16.64h1.28v-1.28h-1.28V16.64z M17.36,15.64h12.28V9.36h-5.28V10\tc0,0.199-0.161,0.36-0.36,0.36h-2c-0.199,0-0.36-0.161-0.36-0.36V9.36H2.36v6.28h12.28V15c0-0.199,0.161-0.36,0.36-0.36h2\tc0.199,0,0.36,0.161,0.36,0.36V15.64z M22.36,9.64h1.279V8.36H22.36V9.64z M24.36,8.64h5.279V3.36H29c-0.199,0-0.36-0.161-0.36-0.36\tV2.36H2.36v6.28h19.28V8c0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36C24.36,8,24.36,8.64,24.36,8.64z M29.36,2.64\th1.279V1.36H29.36V2.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/network--of-devices.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/network--of-devices.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/network--of-devices.svg");
    }
}
