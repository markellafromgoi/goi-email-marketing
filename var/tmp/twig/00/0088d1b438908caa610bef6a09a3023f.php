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

/* @bundles/CoreBundle/Assets/pictograms/idea.svg */
class __TwigTemplate_e26e9e8c465d481f81860f0d96062b4c extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M19,31.36h-6v-0.72h6V31.36z M20,29.36h-8v-0.72h8V29.36z M20,27.36h-8v-0.72h8V27.36z M20,25.36h-8\tc-0.199,0-0.36-0.161-0.36-0.36v-1.453c0-1.622,0-4.073-2.041-6.195c-1.908-1.986-2.959-4.503-2.959-7.087\tc0-5.397,4.111-9.624,9.36-9.624s9.36,4.227,9.36,9.624c0,2.584-1.051,5.102-2.959,7.086c-2.041,2.123-2.041,4.574-2.041,6.196V25\tC20.36,25.199,20.199,25.36,20,25.36z M12.36,24.64h7.28v-1.093c0-1.632,0-4.363,2.242-6.695c1.778-1.851,2.758-4.19,2.758-6.588\tc0-4.993-3.795-8.904-8.64-8.904s-8.64,3.911-8.64,8.904c0,2.398,0.979,4.737,2.758,6.588c2.242,2.332,2.242,5.063,2.242,6.695\tC12.36,23.547,12.36,24.64,12.36,24.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/idea.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/idea.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/idea.svg");
    }
}
