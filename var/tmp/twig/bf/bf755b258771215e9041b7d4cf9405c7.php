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

/* @bundles/CoreBundle/Assets/pictograms/forklift.svg */
class __TwigTemplate_a552e94f2bcaa46da858777681e6b503 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31,16.64h-4.64V5c0-0.199-0.161-0.36-0.36-0.36H16c-0.163,0-0.306,0.109-0.348,0.267l-4,14.967\tl0.009,0.002C11.647,19.915,11.64,19.957,11.64,20v2.701c-0.772-0.148-1.617-0.006-2.28,0.367V8.36H12V7.64H9\tC8.801,7.64,8.64,7.801,8.64,8v15.61c-0.617,0.609-1,1.456-1,2.39c0,1.853,1.507,3.36,3.36,3.36c1.731,0,3.161-1.316,3.341-3h8.318\tc0.18,1.684,1.609,3,3.341,3s3.161-1.316,3.341-3H31c0.199,0,0.36-0.161,0.36-0.36v-9C31.36,16.801,31.199,16.64,31,16.64z M11,28.64c-1.456,0-2.64-1.184-2.64-2.64s1.185-2.64,2.64-2.64s2.64,1.184,2.64,2.64S12.456,28.64,11,28.64z M16.64,25.64h-2.299\tc-0.13-1.213-0.908-2.235-1.981-2.712V20.36h4.28V25.64z M12.46,19.64l1.176-4.4l3.894-2.248l0.57,0.988\tc0.066,0.115,0.188,0.18,0.312,0.18c0.062,0,0.123-0.015,0.18-0.048c0.173-0.1,0.231-0.32,0.132-0.492l-1.499-2.598\tc-0.1-0.172-0.319-0.231-0.492-0.132c-0.172,0.1-0.231,0.32-0.132,0.492l0.57,0.987L13.9,14.257l2.378-8.897h9.363v11.28H19\tc-0.12,0-0.232,0.06-0.3,0.16l-1.893,2.839L12.46,19.64L12.46,19.64z M26,28.64c-1.456,0-2.64-1.184-2.64-2.64s1.184-2.64,2.64-2.64\ts2.64,1.184,2.64,2.64S27.456,28.64,26,28.64z M30.64,25.64h-1.299c-0.18-1.684-1.609-3-3.341-3s-3.161,1.316-3.341,3H17.36v-5.53\tl1.832-2.749H30.64V25.64z M5.64,13h0.72v14c0,0.199-0.161,0.36-0.36,0.36H1v-0.72h4.64V13z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/forklift.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/forklift.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/forklift.svg");
    }
}
