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

/* @bundles/CoreBundle/Assets/pictograms/systems-devops--test.svg */
class __TwigTemplate_2b0b5f9507c0b0b09809490bc963be92 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M23.25,30.36c-3.921,0-7.11-3.189-7.11-7.11s3.189-7.11,7.11-7.11s7.11,3.189,7.11,7.11\tS27.171,30.36,23.25,30.36z M23.25,16.86c-3.523,0-6.39,2.867-6.39,6.39s2.867,6.39,6.39,6.39s6.39-2.866,6.39-6.39\tS26.773,16.86,23.25,16.86z M15.819,30.311l-12-7C3.708,23.246,3.64,23.128,3.64,23V9h0.72v13.793l11.821,6.896L15.819,30.311z M23,26.36c-0.092,0-0.185-0.035-0.255-0.105L20.189,23.7l0.51-0.51L23,25.491l4.002-4.004l0.51,0.51l-4.257,4.258\tC23.185,26.325,23.092,26.36,23,26.36z M8.36,16H7.64V6h0.72V16z M28.36,15h-0.72V9.207L16,2.417l-3.64,2.116V13h-0.72V4.325\tc0-0.128,0.068-0.247,0.179-0.311l4-2.325c0.112-0.065,0.251-0.065,0.362,0l12,7C28.292,8.753,28.36,8.872,28.36,9V15z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/systems-devops--test.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/systems-devops--test.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/systems-devops--test.svg");
    }
}
