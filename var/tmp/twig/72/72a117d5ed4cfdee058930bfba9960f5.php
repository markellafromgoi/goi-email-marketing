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

/* @bundles/CoreBundle/Assets/pictograms/sap.svg */
class __TwigTemplate_c817208463611d440223704a33797d59 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M8,25.36c-0.625,0-1.153-0.425-1.312-1H1\tc-0.199,0-0.36-0.161-0.36-0.36V8c0-0.199,0.161-0.36,0.36-0.36h18.688c0.158-0.576,0.687-1,1.312-1s1.153,0.424,1.312,1H31\tc0.139,0,0.266,0.08,0.325,0.205s0.042,0.274-0.046,0.382l-13,16C18.211,24.312,18.108,24.36,18,24.36H9.312\tC9.153,24.936,8.625,25.36,8,25.36z M8,23.36c-0.353,0-0.64,0.287-0.64,0.64S7.647,24.64,8,24.64c0.353,0,0.64-0.287,0.64-0.64\tS8.353,23.36,8,23.36z M9.312,23.64h8.518L30.244,8.36h-7.933c-0.158,0.576-0.687,1-1.312,1s-1.153-0.424-1.312-1H1.36v15.28h5.329\tc0.158-0.575,0.686-1,1.312-1S9.153,23.064,9.312,23.64z M21,7.36c-0.353,0-0.64,0.287-0.64,0.64S20.647,8.64,21,8.64\tS21.64,8.353,21.64,8S21.353,7.36,21,7.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/sap.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/sap.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/sap.svg");
    }
}
