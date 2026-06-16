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

/* @bundles/CoreBundle/Assets/pictograms/hpi.svg */
class __TwigTemplate_b9b197d69392eaf3ee261812e0512f92 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M10,15.36H6c-0.199,0-0.36-0.161-0.36-0.36v-4.64H1c-0.199,0-0.36-0.161-0.36-0.36V6\tc0-0.199,0.161-0.36,0.36-0.36h4.64V1c0-0.199,0.161-0.36,0.36-0.36h4c0.199,0,0.36,0.161,0.36,0.36v4.64H15\tc0.199,0,0.36,0.161,0.36,0.36v4c0,0.199-0.161,0.36-0.36,0.36h-4.64V15C10.36,15.199,10.199,15.36,10,15.36z M6.36,14.64h3.28V10\tc0-0.199,0.161-0.36,0.36-0.36h4.64V6.36H10C9.801,6.36,9.64,6.199,9.64,6V1.36H6.36V6c0,0.199-0.161,0.36-0.36,0.36H1.36v3.28H6\tc0.199,0,0.36,0.161,0.36,0.36V14.64z M29.36,31h-0.72V5.869l-1.385,1.385l-0.51-0.509L29,4.491l2.255,2.255l-0.51,0.509\tL29.36,5.869V31z M24.36,31h-0.72V10.869l-1.385,1.385l-0.51-0.509L24,9.491l2.255,2.255l-0.51,0.509L24.36,10.87V31z M19.36,31\th-0.72V15.869l-1.385,1.386l-0.509-0.509L19,14.491l2.255,2.255l-0.51,0.509l-1.385-1.386V31z M14.36,31h-0.72V20.869l-1.386,1.386\tl-0.509-0.51L14,19.491l2.254,2.254l-0.509,0.51l-1.386-1.386L14.36,31L14.36,31z M9.36,31H8.64v-5.131l-1.386,1.386l-0.509-0.51\tL9,24.491l2.254,2.254l-0.509,0.51L9.36,25.869V31z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/hpi.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/hpi.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/hpi.svg");
    }
}
