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

/* @bundles/CoreBundle/Assets/pictograms/popsicle.svg */
class __TwigTemplate_f4af7185802cddaf719399df8395230d extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36c-0.75,0-1.36-0.61-1.36-1.36v-6.64H9\tc-0.199,0-0.36-0.161-0.36-0.36V8c0-4.058,3.302-7.36,7.36-7.36c4.059,0,7.36,3.302,7.36,7.36v15c0,0.199-0.161,0.36-0.36,0.36\th-5.64V30C17.36,30.75,16.75,31.36,16,31.36z M15.36,23.36V30c0,0.353,0.287,0.64,0.64,0.64s0.64-0.287,0.64-0.64v-6.64H15.36z M9.36,22.64h13.28V8c0-3.661-2.979-6.64-6.64-6.64S9.36,4.339,9.36,8V22.64z M19.36,19h-0.72V6h0.721L19.36,19L19.36,19z M13.36,19\th-0.72V6h0.72V19z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/popsicle.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/popsicle.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/popsicle.svg");
    }
}
