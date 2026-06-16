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

/* @bundles/CoreBundle/Assets/pictograms/bug--virus--malware.svg */
class __TwigTemplate_3bbdcc45b0dda40ce1dc6906ec939c24 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M28.745,31.255l-4.723-4.724\tC22.532,28.834,19.94,30.36,17,30.36h-2c-2.941,0-5.532-1.526-7.022-3.829l-4.723,4.724l-0.509-0.51l4.855-4.855\tC6.988,24.728,6.64,23.403,6.64,22v-3.501l-5.526,1.843l-0.228-0.684L6.64,17.74V12c0-1.403,0.348-2.727,0.961-3.89L2.746,3.254\tl0.509-0.509l4.723,4.723c1.075-1.661,2.724-2.917,4.663-3.489V1h0.72v2.801C13.89,3.696,14.439,3.64,15,3.64h2\tc0.561,0,1.109,0.056,1.64,0.161V1h0.721v2.979c1.938,0.572,3.587,1.829,4.662,3.489l4.723-4.723l0.51,0.509L24.398,8.11\tc0.614,1.163,0.962,2.486,0.962,3.89v5.74l5.754,1.918l-0.229,0.684l-5.525-1.843V22c0,1.403-0.348,2.728-0.962,3.89l4.856,4.855\tL28.745,31.255z M16.36,29.64H17c4.213,0,7.64-3.427,7.64-7.64v-9.64h-8.28V29.64z M7.36,12.36V22c0,4.213,3.427,7.64,7.64,7.64\th0.64V12.36H7.36z M7.368,11.64h17.264C24.443,7.594,21.092,4.36,17,4.36h-2C10.908,4.36,7.557,7.594,7.368,11.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/bug--virus--malware.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/bug--virus--malware.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/bug--virus--malware.svg");
    }
}
