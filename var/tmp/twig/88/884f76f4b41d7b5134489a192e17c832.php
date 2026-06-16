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

/* @bundles/CoreBundle/Assets/pictograms/person--03.svg */
class __TwigTemplate_398fd99155153716f17ce17e11c305e3 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M18.36,30h-0.72v-9c0-0.151,0.096-0.287,0.238-0.339c1.136-0.41,1.762-1.285,1.762-2.462V13\tc0-2.007-1.633-3.64-3.64-3.64s-3.64,1.633-3.64,3.64v5.21c0,1.17,0.626,2.041,1.762,2.451c0.143,0.052,0.237,0.188,0.237,0.339v9\th-0.72v-8.756c-1.275-0.551-2-1.644-2-3.034V13c0-2.404,1.956-4.36,4.36-4.36s4.36,1.956,4.36,4.36v5.199\tc0,1.396-0.726,2.494-2,3.045V30H18.36z M16,7.36c-1.577,0-2.86-1.283-2.86-2.86S14.423,1.64,16,1.64s2.86,1.283,2.86,2.86\tS17.577,7.36,16,7.36z M16,2.36c-1.18,0-2.14,0.96-2.14,2.14S14.82,6.64,16,6.64s2.14-0.96,2.14-2.14S17.18,2.36,16,2.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/person--03.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/person--03.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/person--03.svg");
    }
}
