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

/* @bundles/CoreBundle/Assets/pictograms/ibm--z17.svg */
class __TwigTemplate_da6dd3d0dd8f50df83dc17f6cb639192 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36c-0.001,0-0.001,0-0.002,0H3.5\tc-1.577,0-2.86-1.283-2.86-2.86v-25c0-1.577,1.283-2.86,2.86-2.86h25c1.577,0,2.86,1.283,2.86,2.86v25c0,1.577-1.283,2.86-2.86,2.86\tH16.002C16.002,31.36,16.001,31.36,16,31.36z M16.36,30.64H28.5c1.18,0,2.14-0.96,2.14-2.14V16.36H16.36V30.64z M1.36,16.879V28.5\tc0,1.18,0.96,2.14,2.14,2.14h11.63L1.36,16.879z M1.859,16.36L15.64,30.131V16.36H1.859z M16.36,15.64h14.28V3.5\tc0-1.18-0.96-2.14-2.14-2.14H16.36V15.64z M1.88,15.64h13.76V1.889L1.88,15.64z M3.5,1.36c-1.18,0-2.14,0.96-2.14,2.14v11.642\tL15.15,1.36H3.5z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/ibm--z17.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/ibm--z17.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/ibm--z17.svg");
    }
}
