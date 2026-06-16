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

/* @bundles/CoreBundle/Assets/pictograms/mobile--development.svg */
class __TwigTemplate_2f424a524031e346b10a09968c2c0f0b extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M29,2.5C29,2.776,28.776,3,28.5,3\tS28,2.776,28,2.5S28.224,2,28.5,2S29,2.224,29,2.5z M26.5,2C26.224,2,26,2.224,26,2.5S26.224,3,26.5,3S27,2.776,27,2.5\tS26.776,2,26.5,2z M24.5,2C24.224,2,24,2.224,24,2.5S24.224,3,24.5,3S25,2.776,25,2.5S24.776,2,24.5,2z M22.5,26\tc0-0.276-0.224-0.5-0.5-0.5s-0.5,0.224-0.5,0.5s0.224,0.5,0.5,0.5S22.5,26.276,22.5,26z M8.341,16.114l-0.683-0.228l2-6l0.683,0.228\tL8.341,16.114z M11.254,15.254l-0.509-0.509L12.491,13l-1.745-1.746l0.509-0.509L13.509,13L11.254,15.254z M6.746,15.254L4.491,13\tl2.255-2.254l0.509,0.509L5.509,13l1.745,1.746L6.746,15.254z M28,31.36H16v-0.72h12V31.36z M28,28.36H16\tc-0.199,0-0.36-0.161-0.36-0.36v-5.64H1c-0.199,0-0.36-0.161-0.36-0.36V1c0-0.199,0.161-0.36,0.36-0.36h30\tc0.199,0,0.36,0.161,0.36,0.36v21c0,0.199-0.161,0.36-0.36,0.36h-2.64V28C28.36,28.199,28.199,28.36,28,28.36z M16.36,27.64h11.28\tv-3.28H16.36V27.64z M16.36,23.64h11.28V7.36H16.36V23.64z M28.36,21.64h2.279V4.36H1.36v17.28h14.28V7\tc0-0.199,0.161-0.36,0.36-0.36h12c0.199,0,0.36,0.161,0.36,0.36V21.64z M1.36,3.64h29.28V1.36H1.36V3.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/mobile--development.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/mobile--development.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/mobile--development.svg");
    }
}
