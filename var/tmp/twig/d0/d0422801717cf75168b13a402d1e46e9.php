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

/* @bundles/CoreBundle/Assets/pictograms/red-hat--applications.svg */
class __TwigTemplate_486c5186f1672383f6dee03d254e46ba extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M28,28.36H12\tc-0.199,0-0.36-0.161-0.36-0.36v-7.64H4c-0.199,0-0.36-0.161-0.36-0.36V5c0-0.199,0.161-0.36,0.36-0.36h16\tc0.199,0,0.36,0.161,0.36,0.36v7.64H28c0.199,0,0.36,0.161,0.36,0.36v15C28.36,28.199,28.199,28.36,28,28.36z M12.36,27.64h15.28\tV13.36H12.36V27.64z M4.36,19.64h7.28V13c0-0.199,0.161-0.36,0.36-0.36h7.639V5.36H4.36V19.64z M19,16.36h-4v-0.72h4V16.36z M11,8.36H7V7.64h4V8.36z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/red-hat--applications.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/red-hat--applications.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/red-hat--applications.svg");
    }
}
