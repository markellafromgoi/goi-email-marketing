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

/* @bundles/CoreBundle/Assets/pictograms/read-only.svg */
class __TwigTemplate_c4fa18f041a4afb13eaa3094003ac8ad extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M1,31.36c-0.094,0-0.186-0.037-0.254-0.105\tc-0.104-0.104-0.134-0.262-0.077-0.396l3-7c0.018-0.042,0.044-0.081,0.077-0.113L13.491,14L0.746,1.254l0.509-0.509l30,30\tl-0.51,0.51L18,18.509l-9.746,9.746c-0.032,0.032-0.07,0.058-0.113,0.076l-7,3C1.096,31.351,1.048,31.36,1,31.36z M2.472,28.48\tl-0.786,1.834l1.833-0.786L2.472,28.48z M2.777,27.768l1.455,1.456l3.408-1.461V26.36H6c-0.199,0-0.36-0.161-0.36-0.36v-1.64H4.237\tL2.777,27.768z M6.36,25.64H8c0.199,0,0.36,0.161,0.36,0.36v1.131L17.491,18L14,14.509l-9.131,9.13H6c0.199,0,0.36,0.161,0.36,0.36\tV25.64z M20.255,16.254l-0.51-0.509L25.991,9.5L22.5,6.009l-6.246,6.245l-0.509-0.509L26.452,1.039c0.531-0.53,1.393-0.53,1.924,0\tl2.586,2.586c0.257,0.256,0.398,0.598,0.398,0.961s-0.142,0.705-0.398,0.961L20.255,16.254z M23.009,5.5L26.5,8.991L27.491,8\tL24,4.509L23.009,5.5z M24.509,4L28,7.491l2.452-2.452c0.121-0.121,0.188-0.282,0.188-0.453s-0.066-0.332-0.188-0.452l-2.586-2.586\tc-0.248-0.249-0.656-0.249-0.904,0L24.509,4z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/read-only.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/read-only.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/read-only.svg");
    }
}
