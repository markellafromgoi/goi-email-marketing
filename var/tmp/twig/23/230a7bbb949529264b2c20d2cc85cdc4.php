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

/* @MauticCore/Components/content-block.html.twig */
class __TwigTemplate_ec5fb2565083e0f6aa5123dd1d5971b3 extends Template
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
        yield "<div class=\"";
        if ((array_key_exists("hasBorder", $context) && (isset($context["hasBorder"]) || array_key_exists("hasBorder", $context) ? $context["hasBorder"] : (function () { throw new RuntimeError('Variable "hasBorder" does not exist.', 1, $this->source); })()))) {
            yield "mb-64";
        } else {
            yield "mb-160";
        }
        yield "\">
    ";
        // line 2
        if (array_key_exists("heading", $context)) {
            // line 3
            yield "    <div aria-level=\"2\" class=\"content-block__heading type-fluid-heading-05 mb-32\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["heading"]) || array_key_exists("heading", $context) ? $context["heading"] : (function () { throw new RuntimeError('Variable "heading" does not exist.', 3, $this->source); })())), "html", null, true);
            yield "</div>
    ";
        }
        // line 5
        yield "    
    ";
        // line 6
        if (array_key_exists("subheading", $context)) {
            // line 7
            yield "    <div class=\"content-block__subheading type-heading-03 mb-32\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["subheading"]) || array_key_exists("subheading", $context) ? $context["subheading"] : (function () { throw new RuntimeError('Variable "subheading" does not exist.', 7, $this->source); })())), "html", null, true);
            yield "</div>
    ";
        }
        // line 9
        yield "    
    ";
        // line 10
        if (array_key_exists("copy", $context)) {
            // line 11
            yield "        ";
            if (is_iterable((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 11, $this->source); })()))) {
                // line 12
                yield "            ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 12, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 13
                    yield "                <div class=\"content-block__copy type-body-02 mb-lg\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans($context["item"]), "html", null, true);
                    yield "</div>
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 15
                yield "        ";
            } else {
                // line 16
                yield "            <div class=\"content-block__copy type-body-02 mb-lg\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 16, $this->source); })())), "html", null, true);
                yield "</div>
        ";
            }
            // line 18
            yield "    ";
        }
        // line 19
        yield "    
    ";
        // line 20
        if (array_key_exists("childContainer", $context)) {
            // line 21
            yield "        ";
            yield (isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 21, $this->source); })());
            yield "
    ";
        }
        // line 23
        yield "    
    ";
        // line 24
        if ((array_key_exists("cta", $context) && (isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 24, $this->source); })()))) {
            // line 25
            yield "    <div class=\"mt-32\">
        ";
            // line 26
            $context["cta"] = Twig\Extension\CoreExtension::merge((isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 26, $this->source); })()), ["variant" => "link", "icon" => "ri-arrow-right-line", "href" => CoreExtension::getAttribute($this->env, $this->source,             // line 29
(isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 29, $this->source); })()), "link", [], "any", false, false, false, 29)]);
            // line 31
            yield "        ";
            yield from $this->load("@MauticCore/Helper/button.html.twig", 31)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [(isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 31, $this->source); })())]]));
            // line 32
            yield "    </div>
    ";
        }
        // line 34
        yield "    
    ";
        // line 35
        if ((array_key_exists("hasBorder", $context) && (isset($context["hasBorder"]) || array_key_exists("hasBorder", $context) ? $context["hasBorder"] : (function () { throw new RuntimeError('Variable "hasBorder" does not exist.', 35, $this->source); })()))) {
            // line 36
            yield "    <hr class=\"mt-64\">
    ";
        }
        // line 38
        yield "</div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/content-block.html.twig";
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
        return array (  142 => 38,  138 => 36,  136 => 35,  133 => 34,  129 => 32,  126 => 31,  124 => 29,  123 => 26,  120 => 25,  118 => 24,  115 => 23,  109 => 21,  107 => 20,  104 => 19,  101 => 18,  95 => 16,  92 => 15,  83 => 13,  78 => 12,  75 => 11,  73 => 10,  70 => 9,  64 => 7,  62 => 6,  59 => 5,  53 => 3,  51 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/content-block.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/content-block.html.twig");
    }
}
