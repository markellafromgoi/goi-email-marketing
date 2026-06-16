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

/* @bundles/CoreBundle/Assets/pictograms/partnership.svg */
class __TwigTemplate_d9d910c855419b6f2bb04e3bf0dab8e9 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,30.36C8.082,30.36,1.64,23.918,1.64,16\tS8.082,1.64,16,1.64S30.36,8.082,30.36,16S23.918,30.36,16,30.36z M2.36,16c0,7.521,6.119,13.64,13.64,13.64\tc5.452,0,10.167-3.215,12.349-7.849C26.634,23.963,23.977,25.36,21,25.36c-4.679,0-8.608-3.429-9.262-8.025\tC11.113,17.212,10.64,16.66,10.64,16c0-0.75,0.61-1.36,1.36-1.36s1.36,0.61,1.36,1.36c0,0.589-0.377,1.093-0.902,1.281\tc0.625,4.218,4.24,7.358,8.542,7.358c4.764,0,8.64-3.876,8.64-8.64c0-7.521-6.118-13.64-13.64-13.64\tc-5.452,0-10.167,3.215-12.349,7.85C5.367,8.037,8.023,6.64,11,6.64c4.679,0,8.607,3.429,9.263,8.025\tC20.888,14.788,21.36,15.34,21.36,16c0,0.75-0.61,1.36-1.36,1.36s-1.36-0.61-1.36-1.36c0-0.589,0.378-1.093,0.903-1.281\tC18.918,10.5,15.303,7.36,11,7.36C6.236,7.36,2.36,11.236,2.36,16z M20,15.36c-0.353,0-0.64,0.287-0.64,0.64s0.287,0.64,0.64,0.64\ts0.64-0.287,0.64-0.64S20.353,15.36,20,15.36z M12,15.36c-0.353,0-0.64,0.287-0.64,0.64s0.287,0.64,0.64,0.64s0.64-0.287,0.64-0.64\tS12.353,15.36,12,15.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/partnership.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/partnership.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/partnership.svg");
    }
}
