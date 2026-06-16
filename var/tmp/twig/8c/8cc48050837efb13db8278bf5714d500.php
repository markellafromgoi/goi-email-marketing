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

/* @bundles/CoreBundle/Assets/pictograms/file--transfer.svg */
class __TwigTemplate_4ea48dde51d0c5587a3dce3b516fe71a extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31.36,31h-0.72v-5.64H22c-0.199,0-0.36-0.161-0.36-0.36v-8.64H1.36V31H0.64V16\tc0-0.199,0.161-0.36,0.36-0.36h21c0.096,0,0.188,0.038,0.255,0.105l9,9c0.067,0.067,0.105,0.159,0.105,0.255\tC31.36,25,31.36,31,31.36,31z M22.36,24.64h7.771l-7.771-7.771V24.64z M31,13.36H1c-0.199,0-0.36-0.161-0.36-0.36V1h0.72v11.64\th29.28V1h0.721v12C31.36,13.199,31.199,13.36,31,13.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/file--transfer.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/file--transfer.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/file--transfer.svg");
    }
}
