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

/* @bundles/CoreBundle/Assets/pictograms/steel.svg */
class __TwigTemplate_9633ecf80f286e0c195b99e89fefb4db extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31,31.36H1c-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36h0.64v-1.28H1\tc-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36h5.851l7.639-7.639c-1.096-0.554-1.85-1.691-1.85-3.001\tc0-1.731,1.316-3.161,3-3.341V1h0.72v10c0,0.199-0.161,0.36-0.36,0.36c-1.456,0-2.64,1.185-2.64,2.64\tc0,1.115,0.695,2.071,1.674,2.457l0.712-0.711c0.141-0.141,0.368-0.141,0.509,0l0.712,0.711c0.979-0.386,1.673-1.342,1.673-2.457\th0.721c0,1.31-0.754,2.447-1.851,3.001l7.64,7.639H31c0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-0.64v1.279H31\tc0.199,0,0.36,0.161,0.36,0.36v2C31.36,31.199,31.199,31.36,31,31.36z M1.36,30.64h29.28v-1.28H1.36V30.64z M2.36,28.64h27.28v-1.28\tH2.36V28.64z M30,26.64h0.64v-1.28H1.36v1.279L30,26.64L30,26.64z M7.869,24.64h16.262l-7.368-7.367\tc-0.49,0.115-1.036,0.115-1.526,0L7.869,24.64z M15.872,16.637c0.085,0.005,0.171,0.005,0.256,0L16,16.509L15.872,16.637z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/steel.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/steel.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/steel.svg");
    }
}
