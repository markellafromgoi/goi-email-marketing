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

/* @bundles/CoreBundle/Assets/pictograms/person--07.svg */
class __TwigTemplate_4390507e3efa34de4867b04f0a8667fc extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M18.36,30h-0.72V20c0-0.199,0.161-0.36,0.36-0.36h3c0.353,0,0.64-0.287,0.64-0.64v-2\tc0-0.353-0.287-0.64-0.64-0.64H11c-0.353,0-0.64,0.287-0.64,0.64v2c0,0.353,0.287,0.64,0.64,0.64h3c0.199,0,0.36,0.161,0.36,0.36v10\th-0.72v-9.64H11c-0.75,0-1.36-0.61-1.36-1.36v-2c0-0.75,0.61-1.36,1.36-1.36h10c0.75,0,1.36,0.61,1.36,1.36v2\tc0,0.75-0.61,1.36-1.36,1.36h-2.64V30z M21,13.36H11c-0.75,0-1.36-0.61-1.36-1.36v-2c0-0.75,0.61-1.36,1.36-1.36h10\tc0.75,0,1.36,0.61,1.36,1.36v2C22.36,12.75,21.75,13.36,21,13.36z M11,9.36c-0.353,0-0.64,0.287-0.64,0.64v2\tc0,0.353,0.287,0.64,0.64,0.64h10c0.353,0,0.64-0.287,0.64-0.64v-2c0-0.353-0.287-0.64-0.64-0.64H11z M16,7.36\tc-1.577,0-2.86-1.283-2.86-2.86S14.423,1.64,16,1.64s2.86,1.283,2.86,2.86S17.577,7.36,16,7.36z M16,2.36\tc-1.18,0-2.14,0.96-2.14,2.14S14.82,6.64,16,6.64s2.14-0.96,2.14-2.14S17.18,2.36,16,2.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/person--07.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/person--07.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/person--07.svg");
    }
}
