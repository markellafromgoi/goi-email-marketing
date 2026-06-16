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

/* @bundles/CoreBundle/Assets/pictograms/hybrid--cloud--infrastructure.svg */
class __TwigTemplate_97d18a5ff5138bc9411b06b67256f88e extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M26,26.5\tc0,0.276-0.224,0.5-0.5,0.5S25,26.776,25,26.5s0.224-0.5,0.5-0.5S26,26.224,26,26.5z M27,29.36h-6c-0.199,0-0.36-0.161-0.36-0.36v-4\tc0-0.199,0.161-0.36,0.36-0.36h2.64v-2.28h-7.28v2.279H19c0.199,0,0.36,0.161,0.36,0.36v4c0,0.199-0.161,0.36-0.36,0.36h-6\tc-0.199,0-0.36-0.161-0.36-0.36v-4c0-0.199,0.161-0.36,0.36-0.36h2.64V22.36H8.36v2.279H11c0.199,0,0.36,0.161,0.36,0.36v4\tc0,0.199-0.161,0.36-0.36,0.36H5c-0.199,0-0.36-0.161-0.36-0.36v-4c0-0.199,0.161-0.36,0.36-0.36h2.64V22\tc0-0.199,0.161-0.36,0.36-0.36h7.64v-2.281c-0.632,0-1.195,0.001-1.64,0.002H7.5c-3.783,0-6.86-3.078-6.86-6.86S3.717,5.64,7.5,5.64\th1.239c1.63-3.09,4.775-5,8.261-5c5.04,0,9.163,4.005,9.354,9H26.5c2.68,0,4.86,2.18,4.86,4.86s-2.181,4.86-4.86,4.86H24\tc-0.01,0-0.02-0.001-0.029-0.002c-0.27-0.006-4.477-0.005-7.611-0.001v2.282H24c0.199,0,0.36,0.161,0.36,0.36v2.64H27\tc0.199,0,0.36,0.161,0.36,0.36v4C27.36,29.199,27.199,29.36,27,29.36z M21.36,28.64h5.279v-3.28H21.36V28.64z M15.36,28.64h3.28\tv-3.28h-3.28V28.64z M13.36,28.64h1.28v-1.28h-1.28V28.64z M5.36,28.64h5.28v-1.28H5.36V28.64z M13.36,26.64h1.28v-1.28h-1.28V26.64\tz M5.36,26.64h5.28v-1.28H5.36V26.64z M19.936,18.634c2.728,0,3.696,0.01,4.064,0.04V18.64h2.5c2.283,0,4.14-1.857,4.14-4.14\ts-1.856-4.14-4.14-4.14H26c-0.199,0-0.36-0.161-0.36-0.36c0-4.764-3.876-8.64-8.64-8.64c-3.285,0-6.242,1.84-7.719,4.801\tC9.22,6.283,9.096,6.36,8.959,6.36H7.5c-3.386,0-6.14,2.754-6.14,6.14s2.754,6.14,6.14,6.14H14\tC16.578,18.637,18.5,18.634,19.936,18.634z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/hybrid--cloud--infrastructure.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/hybrid--cloud--infrastructure.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/hybrid--cloud--infrastructure.svg");
    }
}
