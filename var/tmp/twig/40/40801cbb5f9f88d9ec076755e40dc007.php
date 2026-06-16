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

/* @bundles/CoreBundle/Assets/pictograms/person--05.svg */
class __TwigTemplate_26dca7f522b8c524780a59b6c89204e5 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M18.36,30h-0.72v-9c0-0.048,0.01-0.095,0.028-0.139l3.845-9.23c0.215-0.515,0.161-1.077-0.148-1.541\tC21.055,9.626,20.558,9.36,20,9.36h-8c-0.558,0-1.055,0.266-1.364,0.73c-0.31,0.464-0.364,1.026-0.149,1.542l3.845,9.23\tc0.018,0.044,0.027,0.091,0.027,0.139v9h-0.72v-8.928l-3.817-9.164c-0.305-0.73-0.225-1.56,0.214-2.218\tC10.476,9.033,11.209,8.64,12,8.64h8c0.791,0,1.524,0.393,1.963,1.051s0.519,1.487,0.214,2.218l-3.816,9.164L18.36,30L18.36,30z M16,7.36c-1.577,0-2.86-1.283-2.86-2.86S14.423,1.64,16,1.64s2.86,1.283,2.86,2.86S17.577,7.36,16,7.36z M16,2.36\tc-1.18,0-2.14,0.96-2.14,2.14S14.82,6.64,16,6.64s2.14-0.96,2.14-2.14S17.18,2.36,16,2.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/person--05.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/person--05.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/person--05.svg");
    }
}
