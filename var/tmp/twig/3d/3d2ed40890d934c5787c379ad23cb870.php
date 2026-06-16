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

/* @MauticCore/Components/pictogram.html.twig */
class __TwigTemplate_4a18bcf6dc83920519326a0fee747882 extends Template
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
        $context["svg_path"] = (("@MauticCore/Assets/pictograms/" . (isset($context["pictogram"]) || array_key_exists("pictogram", $context) ? $context["pictogram"] : (function () { throw new RuntimeError('Variable "pictogram" does not exist.', 1, $this->source); })())) . ".svg");
        // line 2
        yield "
<div class=\"pictogram animation--slide-in-up pictogram--size-";
        // line 3
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 3, $this->source); })()), "html", null, true);
        yield "\" style=\"fill: ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("color", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["color"]) || array_key_exists("color", $context) ? $context["color"] : (function () { throw new RuntimeError('Variable "color" does not exist.', 3, $this->source); })()), "var(--icon-primary)")) : ("var(--icon-primary)")), "html", null, true);
        yield "\">
    ";
        // line 4
        yield Twig\Extension\CoreExtension::source($this->env, (isset($context["svg_path"]) || array_key_exists("svg_path", $context) ? $context["svg_path"] : (function () { throw new RuntimeError('Variable "svg_path" does not exist.', 4, $this->source); })()));
        yield "
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/pictogram.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  53 => 4,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/pictogram.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/pictogram.html.twig");
    }
}
