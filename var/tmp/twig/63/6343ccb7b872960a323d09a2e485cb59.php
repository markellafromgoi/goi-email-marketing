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

/* @bundles/CoreBundle/Assets/pictograms/public.svg */
class __TwigTemplate_bc3a621d01717e7fab9ada309abab99f extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36C7.53,31.36,0.64,24.47,0.64,16\tS7.53,0.64,16,0.64S31.36,7.53,31.36,16S24.47,31.36,16,31.36z M16,1.36C7.927,1.36,1.36,7.927,1.36,16\tc0,8.072,6.567,14.64,14.64,14.64c8.072,0,14.64-6.567,14.64-14.64S24.072,1.36,16,1.36z M22.36,24h-0.72v-4\tc0-2.333-1.471-4.453-3.66-5.275c-0.128-0.048-0.218-0.165-0.231-0.301s0.052-0.269,0.168-0.341\tc1.079-0.673,1.724-1.825,1.724-3.082c0-2.007-1.633-3.64-3.64-3.64s-3.64,1.633-3.64,3.64c0,1.257,0.645,2.409,1.724,3.082\tc0.116,0.073,0.181,0.205,0.168,0.341c-0.014,0.136-0.104,0.253-0.232,0.301c-2.189,0.822-3.66,2.942-3.66,5.275v4H9.64v-4\tc0-2.415,1.397-4.627,3.535-5.692C12.204,13.485,11.64,12.289,11.64,11c0-2.404,1.956-4.36,4.36-4.36s4.36,1.956,4.36,4.36\tc0,1.289-0.564,2.485-1.535,3.308c2.138,1.064,3.535,3.277,3.535,5.692V24z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/public.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/public.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/public.svg");
    }
}
