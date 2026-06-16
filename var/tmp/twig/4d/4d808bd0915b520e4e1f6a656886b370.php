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

/* @bundles/CoreBundle/Assets/pictograms/chart--donut.svg */
class __TwigTemplate_0f81fce0690a241b8ed37990f144c66b extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36c-6.934,0-13.029-4.684-14.823-11.389\tc-0.051-0.191,0.062-0.389,0.254-0.44l4.825-1.293c0.092-0.024,0.19-0.013,0.273,0.036c0.083,0.048,0.143,0.126,0.167,0.219\tC7.823,22.701,11.648,25.64,16,25.64c5.315,0,9.64-4.324,9.64-9.64c0-4.352-2.938-8.177-7.146-9.303\tc-0.094-0.024-0.172-0.085-0.22-0.167c-0.048-0.083-0.061-0.181-0.036-0.273l1.293-4.825c0.051-0.191,0.246-0.306,0.44-0.254\tC26.677,2.97,31.36,9.065,31.36,16C31.36,24.47,24.47,31.36,16,31.36z M1.97,20.133C3.793,26.337,9.512,30.64,16,30.64\tc8.072,0,14.64-6.567,14.64-14.64c0-6.489-4.303-12.207-10.507-14.031l-1.107,4.132C23.361,7.423,26.36,11.443,26.36,16\tc0,5.713-4.647,10.36-10.36,10.36c-4.557,0-8.576-2.999-9.898-7.335L1.97,20.133z M6,16.36H1c-0.199,0-0.36-0.161-0.36-0.36\tC0.64,7.53,7.53,0.64,16,0.64c0.199,0,0.36,0.161,0.36,0.36v5c0,0.199-0.161,0.36-0.36,0.36c-5.315,0-9.64,4.325-9.64,9.64\tC6.36,16.199,6.199,16.36,6,16.36z M1.364,15.64h4.282c0.187-5.427,4.567-9.808,9.994-9.994V1.364\tC7.853,1.553,1.553,7.853,1.364,15.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/chart--donut.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/chart--donut.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/chart--donut.svg");
    }
}
