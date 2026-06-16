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

/* @bundles/CoreBundle/Assets/pictograms/aed-defibrillator.svg */
class __TwigTemplate_88a6f77af01767bd73de1043b6a21eef extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,29.36c-0.096,0-0.188-0.038-0.256-0.106\tL2.976,16.373l0,0c-1.506-1.52-2.336-3.535-2.336-5.675c0-2.157,0.83-4.181,2.336-5.701s3.509-2.356,5.64-2.358\tc0.001,0,0.002,0,0.004,0c2.131,0,4.135,0.837,5.642,2.358L16,6.751l1.738-1.754c1.508-1.521,3.512-2.358,5.643-2.358\tc0.003,0,0.006,0,0.008,0c2.13,0.002,4.131,0.839,5.636,2.358c1.506,1.52,2.336,3.54,2.336,5.688s-0.83,4.168-2.336,5.688\tL16.256,29.254C16.188,29.322,16.096,29.36,16,29.36z M3.487,15.866L16,28.488l12.513-12.622c1.372-1.384,2.127-3.225,2.127-5.181\tc0-1.957-0.755-3.797-2.127-5.181c-1.369-1.381-3.188-2.142-5.124-2.144c-0.003,0-0.006,0-0.008,0c-1.938,0-3.759,0.761-5.131,2.144\tl-1.994,2.012c-0.136,0.137-0.376,0.137-0.512,0L13.75,5.504C12.379,4.121,10.557,3.36,8.62,3.36c-0.001,0-0.002,0-0.004,0\tC6.678,3.361,4.857,4.123,3.487,5.504C2.116,6.888,1.36,8.733,1.36,10.698C1.36,12.647,2.116,14.482,3.487,15.866L3.487,15.866z M14.312,23.179l-0.625-0.357l3.691-6.461H14c-0.128,0-0.247-0.068-0.312-0.18c-0.064-0.111-0.065-0.248-0.001-0.359l4-7\tl0.625,0.357L14.62,15.64H18c0.128,0,0.247,0.068,0.312,0.18c0.064,0.111,0.064,0.248,0.001,0.359L14.312,23.179z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/aed-defibrillator.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/aed-defibrillator.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/aed-defibrillator.svg");
    }
}
