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

/* @bundles/CoreBundle/Assets/pictograms/firecracker.svg */
class __TwigTemplate_3a002aff668520e0fd59305c9fd71a1f extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M10,31.36c-0.092,0-0.184-0.035-0.254-0.105l-6-6\tc-0.141-0.141-0.141-0.369,0-0.51l14-14c0.141-0.141,0.369-0.141,0.51,0L21,13.491l2.417-2.417c1.419-1.419,1.419-3.729,0-5.148\tl-0.672-0.671l0.51-0.51l0.672,0.671c1.698,1.7,1.698,4.467,0,6.167L21.509,14l2.746,2.746c0.141,0.141,0.141,0.369,0,0.509l-14,14\tC10.184,31.325,10.092,31.36,10,31.36z M4.509,25L10,30.491L11.491,29L6,23.509L4.509,25z M6.509,23L12,28.491l0.991-0.991\tL7.5,22.009L6.509,23z M8.009,21.5l5.491,5.491L23.491,17L18,11.509L8.009,21.5z M21.745,4.254L20.5,3.009l-1.245,1.245l-0.51-0.509\tL19.991,2.5l-1.246-1.246l0.51-0.509L20.5,1.991l1.245-1.245l0.51,0.509L21.009,2.5l1.246,1.246L21.745,4.254z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/firecracker.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/firecracker.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/firecracker.svg");
    }
}
