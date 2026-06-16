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

/* @bundles/CoreBundle/Assets/pictograms/systems-devops--build.svg */
class __TwigTemplate_8c24ea3dcf9bbfa21b1a2cd47b10074b extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M15.819,30.311l-12-7C3.708,23.246,3.64,23.128,3.64,23V9h0.72v13.793l11.821,6.896\tL15.819,30.311z M30,29.36h-6.5c-0.199,0-0.36-0.161-0.36-0.36v-6.14H17c-0.199,0-0.36-0.161-0.36-0.36V16\tc0-0.199,0.161-0.36,0.36-0.36h6.5c0.199,0,0.36,0.161,0.36,0.36v6.14H30c0.199,0,0.36,0.161,0.36,0.36V29\tC30.36,29.199,30.199,29.36,30,29.36z M23.86,28.64h5.779v-5.78H23.86V28.64z M17.36,22.14h5.779v-5.78H17.36V22.14z M8.36,16H7.64\tV6h0.72V16z M28.36,15h-0.72V9.207L16,2.417l-3.64,2.116V13h-0.72V4.325c0-0.128,0.068-0.247,0.179-0.311l4-2.325\tc0.112-0.065,0.251-0.065,0.362,0l12,7C28.292,8.753,28.36,8.872,28.36,9V15z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/systems-devops--build.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/systems-devops--build.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/systems-devops--build.svg");
    }
}
