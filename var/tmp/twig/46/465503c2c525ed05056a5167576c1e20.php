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

/* @MauticCore/Components/content-group.html.twig */
class __TwigTemplate_150d5c1771a8ce201074f3be6eaeccbe extends Template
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
        yield "<div class=\"mt-32 mb-48\">
    ";
        // line 2
        if (array_key_exists("heading", $context)) {
            // line 3
            yield "    <div aria-level=\"3\" class=\"content-block__heading type-fluid-heading-04 mb-32\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["heading"]) || array_key_exists("heading", $context) ? $context["heading"] : (function () { throw new RuntimeError('Variable "heading" does not exist.', 3, $this->source); })())), "html", null, true);
            yield "</div>
    ";
        }
        // line 5
        yield "    
    ";
        // line 6
        if (array_key_exists("copy", $context)) {
            // line 7
            yield "        ";
            if (is_iterable((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 7, $this->source); })()))) {
                // line 8
                yield "            ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 8, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 9
                    yield "                <div class=\"content-block__copy type-body-02 mb-lg\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans($context["item"]), "html", null, true);
                    yield "</div>
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 11
                yield "        ";
            } else {
                // line 12
                yield "            <div class=\"content-block__copy type-body-02 mb-lg\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 12, $this->source); })())), "html", null, true);
                yield "</div>
        ";
            }
            // line 14
            yield "    ";
        }
        // line 15
        yield "    
    ";
        // line 16
        if (array_key_exists("childContainer", $context)) {
            // line 17
            yield "        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 17, $this->source); })()), "html", null, true);
            yield "
    ";
        }
        // line 19
        yield "    
    ";
        // line 20
        if ((array_key_exists("cta", $context) && (isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 20, $this->source); })()))) {
            // line 21
            yield "    <div class=\"mt-32\">
        ";
            // line 22
            $context["cta"] = Twig\Extension\CoreExtension::merge((isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 22, $this->source); })()), ["variant" => "link", "icon" => "ri-arrow-right-line", "href" => CoreExtension::getAttribute($this->env, $this->source,             // line 25
(isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 25, $this->source); })()), "link", [], "any", false, false, false, 25)]);
            // line 27
            yield "        ";
            yield from $this->load("@MauticCore/Helper/button.html.twig", 27)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [(isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 27, $this->source); })())]]));
            // line 28
            yield "    </div>
    ";
        }
        // line 30
        yield "</div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/content-group.html.twig";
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
        return array (  116 => 30,  112 => 28,  109 => 27,  107 => 25,  106 => 22,  103 => 21,  101 => 20,  98 => 19,  92 => 17,  90 => 16,  87 => 15,  84 => 14,  78 => 12,  75 => 11,  66 => 9,  61 => 8,  58 => 7,  56 => 6,  53 => 5,  47 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/content-group.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/content-group.html.twig");
    }
}
