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

/* @bundles/CoreBundle/Assets/pictograms/falcon.svg */
class __TwigTemplate_26a1d7cebcde34878992ae36df2cb876 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M30.745,30.255l-17-17\tc-0.785-0.784-1.99-1.089-3.051-0.819l17.311,17.31l-0.51,0.51L9.963,12.723c-0.258,0.141-0.497,0.319-0.709,0.532\ts-0.391,0.451-0.532,0.709l15.782,15.782l-0.51,0.51L8.435,14.694c-0.066,0.259-0.1,0.529-0.1,0.806\tc0,0.855,0.327,1.652,0.919,2.245l12,12l-0.51,0.51L16.85,26.36h-1.475C7.931,26.36,1.64,20.242,1.64,13\tc0-4.045,1.803-7.828,4.947-10.379C7.355,1.998,8.312,1.649,9.28,1.64h2.003c1.185,0,2.299,0.631,2.909,1.647l0.517,0.86\tC16.188,4.254,17.36,5.493,17.36,7v1c0,0.146-0.088,0.276-0.223,0.332c-0.132,0.055-0.288,0.026-0.392-0.077\tC16.737,8.246,15.836,7.36,15,7.36s-1.737,0.886-1.746,0.895l-0.509-0.509C12.791,7.7,13.864,6.64,15,6.64\tc0.617,0,1.215,0.312,1.64,0.605V7c0-1.18-0.96-2.14-2.14-2.14c-0.126,0-0.244-0.066-0.309-0.175l-0.617-1.028\tc-0.48-0.8-1.358-1.297-2.292-1.297h-2C8.48,2.368,7.682,2.659,7.04,3.18C4.066,5.594,2.36,9.173,2.36,13\tc0,6.852,5.961,12.64,13.017,12.64h0.754l-7.385-7.385c-0.729-0.729-1.131-1.708-1.131-2.755s0.402-2.025,1.131-2.754\tc1.519-1.52,3.99-1.52,5.509,0l17,17L30.745,30.255z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/falcon.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/falcon.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/falcon.svg");
    }
}
