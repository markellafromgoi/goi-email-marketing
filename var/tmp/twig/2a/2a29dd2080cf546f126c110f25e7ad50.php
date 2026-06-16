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

/* @bundles/CoreBundle/Assets/pictograms/streamline.svg */
class __TwigTemplate_43a3e63dc3d7966072a6845d05a6bf09 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M8.5,26.36c-1.577,0-2.86-1.283-2.86-2.86v-15c0-1.18-0.96-2.14-2.14-2.14S1.36,7.32,1.36,8.5V11H0.64\tV8.5c0-1.577,1.283-2.86,2.86-2.86S6.36,6.923,6.36,8.5v15c0,1.18,0.96,2.14,2.14,2.14s2.14-0.96,2.14-2.14v-11\tc0-1.577,1.283-2.86,2.86-2.86s2.86,1.283,2.86,2.86v7c0,1.18,0.96,2.14,2.14,2.14s2.14-0.96,2.14-2.14v-1\tc0-1.577,1.283-2.86,2.86-2.86h6.631l-2.386-2.386l0.51-0.509L31.509,16l-3.254,3.255l-0.51-0.51l2.386-2.385H23.5\tc-1.18,0-2.14,0.96-2.14,2.14v1c0,1.577-1.283,2.86-2.86,2.86s-2.86-1.283-2.86-2.86v-7c0-1.18-0.96-2.14-2.14-2.14\ts-2.14,0.96-2.14,2.14v11C11.36,25.077,10.077,26.36,8.5,26.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/streamline.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/streamline.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/streamline.svg");
    }
}
