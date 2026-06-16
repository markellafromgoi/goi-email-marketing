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

/* @bundles/CoreBundle/Assets/pictograms/curve--logistic.svg */
class __TwigTemplate_988ced154fec2583b4d9ec35f6a7e32f extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16.36,31h-0.72V16.36H1v-0.72h14.64V8.109\tl-0.971-1.456C12.877,3.965,9.878,2.36,6.648,2.36H1V1.64h5.648c3.472,0,6.694,1.725,8.62,4.613l0.372,0.558V1h0.72v6.891\tl0.971,1.456c1.791,2.688,4.79,4.293,8.021,4.293H31v0.72h-5.648c-3.472,0-6.694-1.725-8.62-4.613L16.36,9.189v6.451H31v0.72H16.36\tV31z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/curve--logistic.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/curve--logistic.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/curve--logistic.svg");
    }
}
