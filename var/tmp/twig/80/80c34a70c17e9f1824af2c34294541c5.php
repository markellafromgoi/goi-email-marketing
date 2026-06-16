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

/* @bundles/CoreBundle/Assets/pictograms/code--generation--inline.svg */
class __TwigTemplate_eb93fc756ecf438fd09efa8af1575506 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M28.5,10.5h-1v-1h1V10.5z M22.5,3.5h-1\tv1h1V3.5z M28,28.36H2c-0.199,0-0.36-0.161-0.36-0.36V4c0-0.199,0.161-0.36,0.36-0.36h17v0.72H2.36v2.28H19v0.72H8.36v20.28h19.28\tV13h0.721v15C28.36,28.199,28.199,28.36,28,28.36z M2.36,27.64h5.28V7.36H2.36V27.64z M23,22.36h-2v-0.72h2V22.36z M19,22.36h-8\tv-0.72h8V22.36z M23,19.36h-8v-0.72h8V19.36z M13,19.36h-2v-0.72h2V19.36z M23,16.36h-2v-0.72h2V16.36z M19,16.36h-8v-0.72h8V16.36z M23,13.36h-8v-0.72h8V13.36z M13,13.36h-2v-0.72h2V13.36z M28.36,7h-0.72V4.36H25V3.64h2.64V1h0.721v2.64H31v0.72h-2.64V7z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/code--generation--inline.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/code--generation--inline.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/code--generation--inline.svg");
    }
}
