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

/* @bundles/CoreBundle/Assets/pictograms/no--parking.svg */
class __TwigTemplate_cc562bb1e0453a1c65946aafb2409837 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36C7.53,31.36,0.64,24.47,0.64,16\tS7.53,0.64,16,0.64S31.36,7.53,31.36,16S24.47,31.36,16,31.36z M5.401,5.911C2.898,8.539,1.36,12.093,1.36,16\tc0,8.072,6.567,14.64,14.64,14.64c3.907,0,7.462-1.538,10.09-4.041l-7.367-7.367c-0.395,0.084-0.804,0.129-1.223,0.129h-6.14V26\th-0.72V11.149L5.401,5.911z M19.513,19.004l7.086,7.086c2.503-2.628,4.041-6.183,4.041-10.09c0-8.073-6.567-14.64-14.64-14.64\tc-3.907,0-7.461,1.539-10.089,4.042l4.729,4.729V8c0-0.199,0.161-0.36,0.36-0.36h6.5c3.231,0,5.86,2.628,5.86,5.86\tC23.36,16.024,21.756,18.181,19.513,19.004z M11.36,18.64h6.14c0.202,0,0.4-0.012,0.597-0.034L11.36,11.87\tC11.36,11.87,11.36,18.64,11.36,18.64z M11.36,10.851l7.583,7.583c2.134-0.625,3.696-2.6,3.696-4.934c0-2.834-2.306-5.14-5.14-5.14\th-6.14L11.36,10.851L11.36,10.851z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/no--parking.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/no--parking.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/no--parking.svg");
    }
}
