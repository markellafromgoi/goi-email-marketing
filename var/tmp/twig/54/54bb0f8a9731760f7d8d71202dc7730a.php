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

/* @bundles/CoreBundle/Assets/pictograms/tennis--scoreboard.svg */
class __TwigTemplate_8f2beb7cf846fd055b0d554f0ea6e115 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31,26.36H1c-0.199,0-0.36-0.161-0.36-0.36\tv-3c0-0.199,0.161-0.36,0.36-0.36h0.64V6c0-0.199,0.161-0.36,0.36-0.36h4.64V5h0.72v0.64h4.28V5h0.72v0.64h7.28V5h0.721v0.64h4.279\tV5h0.721v0.64H30c0.199,0,0.36,0.161,0.36,0.36v16.64H31c0.199,0,0.36,0.161,0.36,0.36v3C31.36,26.199,31.199,26.36,31,26.36z M1.36,25.64h29.28v-2.28H1.36V25.64z M2.36,22.64h27.28V6.36h-4.28v2.28H27c0.199,0,0.36,0.161,0.36,0.36v11\tc0,0.199-0.161,0.36-0.36,0.36h-9c-0.199,0-0.36-0.161-0.36-0.36V9c0-0.199,0.161-0.36,0.36-0.36h1.64V6.36h-7.28v2.28H14\tc0.199,0,0.36,0.161,0.36,0.36v11c0,0.199-0.161,0.36-0.36,0.36H5c-0.199,0-0.36-0.161-0.36-0.36V9c0-0.199,0.161-0.36,0.36-0.36\th1.64V6.36H2.36V22.64z M18.36,19.64h8.279V9.36H25.36V10h-0.72V9.36h-4.28V10h-0.72V9.36h-1.28V19.64z M5.36,19.64h8.28V9.36h-1.28\tV10h-0.72V9.36H7.36V10H6.64V9.36H5.36V19.64z M20.36,8.64h4.279V6.36H20.36V8.64z M7.36,8.64h4.28V6.36H7.36V8.64z M24.36,17h-0.72\tv-5h0.721L24.36,17L24.36,17z M21.36,17h-0.72v-5h0.721L21.36,17L21.36,17z M11.36,17h-0.72v-5h0.72V17z M8.36,17H7.64v-5h0.72V17z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/tennis--scoreboard.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/tennis--scoreboard.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/tennis--scoreboard.svg");
    }
}
