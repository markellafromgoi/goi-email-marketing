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

/* @bundles/CoreBundle/Assets/pictograms/ibm--engineering-systems-design-rhapsody.svg */
class __TwigTemplate_3db34cacd4167a6f5ef319d804b45672 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M3,9.36h6\tc0.199,0,0.36-0.161,0.36-0.36V3c0-0.199-0.161-0.36-0.36-0.36H3C2.801,2.64,2.64,2.801,2.64,3v6C2.64,9.199,2.801,9.36,3,9.36z M3.36,3.36h5.28v5.28H3.36V3.36z M6.36,25.64H20v0.721H6c-0.199,0-0.36-0.161-0.36-0.36V12.869l-3.386,3.385l-0.509-0.509L6,11.491\tl4.254,4.255l-0.509,0.509L6.36,12.869V25.64z M29,22.64h-6c-0.199,0-0.36,0.161-0.36,0.36v6c0,0.199,0.161,0.36,0.36,0.36h6\tc0.199,0,0.36-0.161,0.36-0.36v-6C29.36,22.801,29.199,22.64,29,22.64z M28.64,28.64h-5.28v-5.28h5.279L28.64,28.64L28.64,28.64z M25.64,19.131V6.36H12V5.64h14c0.199,0,0.36,0.161,0.36,0.36v13.131l3.385-3.385l0.51,0.509L26,20.509l-4.255-4.254l0.51-0.509\tL25.64,19.131z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/ibm--engineering-systems-design-rhapsody.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/ibm--engineering-systems-design-rhapsody.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/ibm--engineering-systems-design-rhapsody.svg");
    }
}
