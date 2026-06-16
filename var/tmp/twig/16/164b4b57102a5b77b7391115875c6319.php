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

/* @bundles/CoreBundle/Assets/pictograms/urinal--02.svg */
class __TwigTemplate_be3c589074e52a54e765713a0eedf3d1 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M7.36,31H6.64V1h0.72v2.64h2.28V2h0.72v4H9.64V4.36\tH7.36v3.28H13c0.199,0,0.36,0.161,0.36,0.36v5c0,2.007,1.633,3.64,3.64,3.64h8c0.199,0,0.36,0.161,0.36,0.36v1\tc0,4.609-3.751,8.36-8.36,8.36h-6c-1.519,0-2.859-0.781-3.64-1.963C7.36,24.397,7.36,31,7.36,31z M7.36,22\tc0,2.007,1.633,3.64,3.64,3.64h6c4.213,0,7.64-3.427,7.64-7.64v-0.64H17c-2.404,0-4.36-1.956-4.36-4.36V8.36H7.36V22z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/urinal--02.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/urinal--02.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/urinal--02.svg");
    }
}
