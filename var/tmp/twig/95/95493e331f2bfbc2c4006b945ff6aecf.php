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

/* @bundles/CoreBundle/Assets/pictograms/supply-chain--01.svg */
class __TwigTemplate_8e7dd1e204b13df0b62e57b8dee80f7d extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M27.877,29.64H30v0.721h-3.36V27h0.721v2.114\tc1.435-0.925,2.279-2.421,2.279-4.114c0-2.559-2.081-4.64-4.64-4.64s-4.64,2.081-4.64,4.64s2.081,4.64,4.64,4.64v0.721\tc-2.955,0-5.36-2.405-5.36-5.36s2.405-5.36,5.36-5.36s5.36,2.405,5.36,5.36C30.36,26.864,29.426,28.577,27.877,29.64z M30.36,2v10\tc0,0.199-0.161,0.36-0.36,0.36h-4.64V18h-0.72v-5.64H20c-0.199,0-0.36-0.161-0.36-0.36V7.36h-7.28V12c0,0.199-0.161,0.36-0.36,0.36\tH7.36v7.28H12c0.199,0,0.36,0.161,0.36,0.36v4.64H18v0.721h-5.64V30c0,0.199-0.161,0.36-0.36,0.36H2c-0.199,0-0.36-0.161-0.36-0.36\tV20c0-0.199,0.161-0.36,0.36-0.36h4.64v-7.28H2c-0.199,0-0.36-0.161-0.36-0.36V2c0-0.199,0.161-0.36,0.36-0.36h10\tc0.199,0,0.36,0.161,0.36,0.36v4.64h7.28V2c0-0.199,0.161-0.36,0.36-0.36h10C30.199,1.64,30.36,1.801,30.36,2z M11.64,20.36H2.36\tv9.279h9.28C11.64,29.639,11.64,20.36,11.64,20.36z M11.64,2.36H2.36v9.28h9.28C11.64,11.64,11.64,2.36,11.64,2.36z M29.64,2.36\th-9.28v9.28h9.279L29.64,2.36L29.64,2.36z M8,24H6v2h2V24z M26,6h-2v2h2V6z M8,6H6v2h2V6z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/supply-chain--01.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/supply-chain--01.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/supply-chain--01.svg");
    }
}
