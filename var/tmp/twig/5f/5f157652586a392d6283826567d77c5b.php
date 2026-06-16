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

/* @bundles/CoreBundle/Assets/pictograms/flexibility.svg */
class __TwigTemplate_93eeb9f2b6526fc87191a547e0b21149 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M19.36,31h-0.72V16c0-1.301,1.059-2.36,2.36-2.36\th9.131l-2.386-2.386l0.51-0.509L31.509,14l-3.254,3.255l-0.51-0.509l2.386-2.386H21c-0.904,0-1.64,0.736-1.64,1.64V31z M16.36,31\th-0.72V1.869l-2.386,2.385l-0.509-0.509L16,0.491l3.255,3.255l-0.51,0.509L16.36,1.869V31z M13.36,31h-0.72V21\tc0-0.904-0.736-1.64-1.64-1.64H1.869l2.385,2.385l-0.509,0.51L0.491,19l3.255-3.254l0.509,0.509L1.869,18.64H11\tc1.301,0,2.36,1.059,2.36,2.36V31z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/flexibility.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/flexibility.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/flexibility.svg");
    }
}
