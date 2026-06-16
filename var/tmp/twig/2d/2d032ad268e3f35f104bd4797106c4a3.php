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

/* @bundles/CoreBundle/Assets/pictograms/start-for-free.svg */
class __TwigTemplate_def9403a3ba70698f1d7d7c9f7ca72e7 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36C7.53,31.36,0.64,24.47,0.64,16\tS7.53,0.64,16,0.64S31.36,7.53,31.36,16S24.47,31.36,16,31.36z M9.36,29.046c1.994,1.019,4.251,1.594,6.64,1.594\ts4.646-0.575,6.64-1.594V16.36h-5.328c-0.158,0.576-0.686,1-1.312,1c-0.75,0-1.36-0.61-1.36-1.36s0.61-1.36,1.36-1.36\tc0.625,0,1.153,0.424,1.312,1h5.328V7.36H9.36V29.046z M23.36,16.36v12.292c4.253-2.484,7.148-7.052,7.275-12.292H23.36z M16,1.36\tC7.927,1.36,1.36,7.927,1.36,16c0,5.392,2.93,10.111,7.28,12.652V7c0-0.199,0.161-0.36,0.36-0.36h14c0.199,0,0.36,0.161,0.36,0.36\tv8.64h7.275C30.444,7.733,23.952,1.36,16,1.36z M16,15.36c-0.353,0-0.64,0.287-0.64,0.64s0.287,0.64,0.64,0.64s0.64-0.287,0.64-0.64\tS16.353,15.36,16,15.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/start-for-free.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/start-for-free.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/start-for-free.svg");
    }
}
