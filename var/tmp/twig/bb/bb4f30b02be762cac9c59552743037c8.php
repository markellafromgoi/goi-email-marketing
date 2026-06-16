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

/* @bundles/CoreBundle/Assets/pictograms/document--conversion.svg */
class __TwigTemplate_6b87f0bbfb27bb0d91ea48c27227d96d extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31,31.36H19c-0.199,0-0.36-0.161-0.36-0.36v-1.639H7c-0.199,0-0.36-0.161-0.36-0.36v-5.64H1\tc-0.199,0-0.36-0.161-0.36-0.36v-14c0-0.199,0.161-0.36,0.36-0.36h5.645v-5.64c0-0.199,0.161-0.36,0.36-0.36H18.64V1\tc0-0.199,0.161-0.36,0.36-0.36h12c0.199,0,0.36,0.161,0.36,0.36v4c0,0.199-0.161,0.36-0.36,0.36H19c-0.199,0-0.36-0.161-0.36-0.36\tV3.361H7.364v5.28H13c0.199,0,0.36,0.161,0.36,0.36v6.641h5.28v-1.641c0-0.199,0.161-0.36,0.36-0.36h12\tc0.199,0,0.36,0.161,0.36,0.36v4c0,0.199-0.161,0.36-0.36,0.36H19c-0.199,0-0.36-0.161-0.36-0.36v-1.639h-5.28v6.639\tc0,0.199-0.161,0.36-0.36,0.36H7.36v5.279h11.28V27c0-0.199,0.161-0.36,0.36-0.36h12c0.199,0,0.36,0.161,0.36,0.36v4\tC31.36,31.199,31.199,31.36,31,31.36z M19.36,30.64h11.28v-3.28H19.36V30.64z M1.36,22.641h11.28V9.361H1.36V22.641z M19.36,17.641\th11.28v-3.279H19.36V17.641z M19.36,4.64h11.28V1.36H19.36V4.64z M11.004,19.361h-8V18.64h8V19.361z M11.004,16.36h-8v-0.72h8V16.36\tz M11.004,13.361h-8v-0.72h8V13.361z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/document--conversion.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/document--conversion.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/document--conversion.svg");
    }
}
