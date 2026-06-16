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

/* @bundles/CoreBundle/Assets/pictograms/choose-how-to-get-started.svg */
class __TwigTemplate_e14a50f47765d53ea5c4c793f80a94aa extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M30,30.36H2\tc-0.199,0-0.36-0.161-0.36-0.36V2c0-0.199,0.161-0.36,0.36-0.36h26.64V1c0-0.199,0.161-0.36,0.36-0.36h2\tc0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-0.64V30C30.36,30.199,30.199,30.36,30,30.36z M2.36,29.64h27.28\tV3.36H29c-0.199,0-0.36-0.161-0.36-0.36V2.36H2.36V29.64z M29.36,2.64h1.279V1.36H29.36V2.64z M25,25.36H7\tc-0.199,0-0.36-0.161-0.36-0.36V7c0-0.199,0.161-0.36,0.36-0.36h16.64V6c0-0.199,0.161-0.36,0.36-0.36h2\tc0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-0.64V25C25.36,25.199,25.199,25.36,25,25.36z M7.36,24.64h17.28\tV8.36H24c-0.199,0-0.36-0.161-0.36-0.36V7.36H7.36V24.64z M24.36,7.64h1.279V6.36H24.36V7.64z M20,20.36h-8\tc-0.199,0-0.36-0.161-0.36-0.36v-8c0-0.199,0.161-0.36,0.36-0.36h6.64V11c0-0.199,0.161-0.36,0.36-0.36h2\tc0.199,0,0.36,0.161,0.36,0.36v2c0,0.199-0.161,0.36-0.36,0.36h-0.64V20C20.36,20.199,20.199,20.36,20,20.36z M12.36,19.64h7.28\tv-6.28H19c-0.199,0-0.36-0.161-0.36-0.36v-0.64h-6.28C12.36,12.36,12.36,19.64,12.36,19.64z M19.36,12.64h1.279v-1.28H19.36V12.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/choose-how-to-get-started.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/choose-how-to-get-started.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/choose-how-to-get-started.svg");
    }
}
