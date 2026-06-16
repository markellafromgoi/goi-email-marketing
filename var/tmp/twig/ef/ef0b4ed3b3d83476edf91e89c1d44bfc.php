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

/* @MauticCore/Helper/nav_tabs.html.twig */
class __TwigTemplate_032c7939b0b1bd5e604ac5a01c7ce9d0 extends Template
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
        // line 7
        yield "
<div class=\"tabs-container\">
    ";
        // line 10
        yield "    <ul class=\"nav nav-tabs ";
        if ((((array_key_exists("style", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 10, $this->source); })()), "line")) : ("line")) == "line")) {
            yield "nav-tabs-line";
        } else {
            yield "nav-tabs-contained";
        }
        yield "\" role=\"tablist\">
        ";
        // line 11
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tabs"]) || array_key_exists("tabs", $context) ? $context["tabs"] : (function () { throw new RuntimeError('Variable "tabs" does not exist.', 11, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["tab"]) {
            // line 12
            $context["tabId"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", true, true, false, 12)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", false, false, false, 12), $this->getTemplateForMacro("macro_generateTabId", $context, 12, $this->getSourceContext())->macro_generateTabId(...[CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "title", [], "any", false, false, false, 12)]))) : ($this->getTemplateForMacro("macro_generateTabId", $context, 12, $this->getSourceContext())->macro_generateTabId(...[CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "title", [], "any", false, false, false, 12)])));
            // line 13
            yield "<li role=\"presentation\"";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 13)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " class=\"active\"";
            }
            yield ">
                <a href=\"#";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["tabId"]) || array_key_exists("tabId", $context) ? $context["tabId"] : (function () { throw new RuntimeError('Variable "tabId" does not exist.', 14, $this->source); })()), "html", null, true);
            yield "\"
                   aria-controls=\"";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["tabId"]) || array_key_exists("tabId", $context) ? $context["tabId"] : (function () { throw new RuntimeError('Variable "tabId" does not exist.', 15, $this->source); })()), "html", null, true);
            yield "\"
                   role=\"tab\"
                   data-toggle=\"tab\">";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "title", [], "any", false, false, false, 17)), "html", null, true);
            yield "</a>
            </li>
        ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tab'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 20
        yield "    </ul>

    ";
        // line 23
        yield "    <div class=\"tab-content ";
        if ((((array_key_exists("style", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 23, $this->source); })()), "")) : ("")) == "contained")) {
            yield "contained";
        }
        yield "\">
        ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tabs"]) || array_key_exists("tabs", $context) ? $context["tabs"] : (function () { throw new RuntimeError('Variable "tabs" does not exist.', 24, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["tab"]) {
            // line 25
            $context["tabId"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", true, true, false, 25)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", false, false, false, 25), $this->getTemplateForMacro("macro_generateTabId", $context, 25, $this->getSourceContext())->macro_generateTabId(...[CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "title", [], "any", false, false, false, 25)]))) : ($this->getTemplateForMacro("macro_generateTabId", $context, 25, $this->getSourceContext())->macro_generateTabId(...[CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "title", [], "any", false, false, false, 25)])));
            // line 26
            yield "<div role=\"tabpanel\"
                 class=\"tab-pane fade";
            // line 27
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 27)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " in active";
            }
            if ((((array_key_exists("style", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 27, $this->source); })()), "line")) : ("line")) == "contained")) {
                yield " layer-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("layer", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["layer"]) || array_key_exists("layer", $context) ? $context["layer"] : (function () { throw new RuntimeError('Variable "layer" does not exist.', 27, $this->source); })()), "two")) : ("two")), "html", null, true);
            }
            yield "\"
                 id=\"";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["tabId"]) || array_key_exists("tabId", $context) ? $context["tabId"] : (function () { throw new RuntimeError('Variable "tabId" does not exist.', 28, $this->source); })()), "html", null, true);
            yield "\">
                ";
            // line 29
            yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "content", [], "any", false, false, false, 29);
            yield "
            </div>
        ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tab'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 32
        yield "    </div>
</div>
";
        yield from [];
    }

    // line 2
    public function macro_generateTabId($translationKey = null, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "translationKey" => $translationKey,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 3
            $context["parts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), (isset($context["translationKey"]) || array_key_exists("translationKey", $context) ? $context["translationKey"] : (function () { throw new RuntimeError('Variable "translationKey" does not exist.', 3, $this->source); })()), ".");
            // line 4
            $context["lastParts"] = Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["parts"]) || array_key_exists("parts", $context) ? $context["parts"] : (function () { throw new RuntimeError('Variable "parts" does not exist.', 4, $this->source); })()),  -2);
            // line 5
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::lower($this->env->getCharset(), Twig\Extension\CoreExtension::join((isset($context["lastParts"]) || array_key_exists("lastParts", $context) ? $context["lastParts"] : (function () { throw new RuntimeError('Variable "lastParts" does not exist.', 5, $this->source); })()), "-")), "html", null, true);
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Helper/nav_tabs.html.twig";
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
        return array (  194 => 5,  192 => 4,  190 => 3,  178 => 2,  171 => 32,  154 => 29,  150 => 28,  140 => 27,  137 => 26,  135 => 25,  118 => 24,  111 => 23,  107 => 20,  90 => 17,  85 => 15,  81 => 14,  74 => 13,  72 => 12,  55 => 11,  46 => 10,  42 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Helper/nav_tabs.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Helper/nav_tabs.html.twig");
    }
}
