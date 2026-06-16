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

/* @bundles/CoreBundle/Assets/pictograms/fuel.svg */
class __TwigTemplate_3150392a0febb0c900d89000ccb2698a extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M26,31.36H6c-1.301,0-2.36-1.059-2.36-2.36V6c0-1.179,0.869-2.159,2-2.333V1c0-0.199,0.161-0.36,0.36-0.36h10\tc0.199,0,0.36,0.161,0.36,0.36v2.64H26c1.302,0,2.36,1.059,2.36,2.36v23C28.36,30.302,27.302,31.36,26,31.36z M6,4.36\tC5.096,4.36,4.36,5.096,4.36,6v23c0,0.904,0.736,1.64,1.64,1.64h20c0.904,0,1.64-0.735,1.64-1.64V6c0-0.904-0.735-1.64-1.64-1.64H6z M6.36,3.64h9.28V1.36H6.36V3.64z M23,24.36c-0.092,0-0.185-0.035-0.255-0.105l-14-14c-0.141-0.141-0.141-0.368,0-0.509\ts0.368-0.141,0.509,0l14,14c0.141,0.141,0.141,0.369,0,0.51C23.185,24.325,23.092,24.36,23,24.36z M9,24.36\tc-0.092,0-0.184-0.035-0.254-0.105c-0.141-0.141-0.141-0.369,0-0.51l5-5c0.141-0.141,0.368-0.141,0.509,0s0.141,0.369,0,0.51l-5,5\tC9.184,24.325,9.092,24.36,9,24.36z M18,15.36c-0.092,0-0.185-0.035-0.255-0.105c-0.141-0.141-0.141-0.368,0-0.509l5-5\tc0.141-0.141,0.369-0.141,0.51,0s0.141,0.368,0,0.509l-5,5C18.185,15.325,18.092,15.36,18,15.36z M25,1.64h-4v0.72h4V1.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/fuel.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/fuel.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/fuel.svg");
    }
}
