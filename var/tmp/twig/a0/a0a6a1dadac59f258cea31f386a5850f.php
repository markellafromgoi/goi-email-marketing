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

/* @MauticCore/Components/toggletip.html.twig */
class __TwigTemplate_4ecbd3d3f712a892265495ce9d0bd401 extends Template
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
        $context["classes"] = ["btn", "btn-nospin", "btn-ghost"];
        // line 2
        $context["is_icon_only"] =  !(array_key_exists("label", $context) && (isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 2, $this->source); })()));
        // line 3
        $context["size_class"] = ((((isset($context["is_icon_only"]) || array_key_exists("is_icon_only", $context) ? $context["is_icon_only"] : (function () { throw new RuntimeError('Variable "is_icon_only" does not exist.', 3, $this->source); })()) &&  !(array_key_exists("size", $context) && (isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 3, $this->source); })())))) ? ("btn-toggletip") : ((((array_key_exists("size", $context) && (isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 3, $this->source); })()))) ? (("btn-" . (isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 3, $this->source); })()))) : ("btn-xs"))));
        // line 4
        $context["classes"] = Twig\Extension\CoreExtension::merge((isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 4, $this->source); })()), [(isset($context["size_class"]) || array_key_exists("size_class", $context) ? $context["size_class"] : (function () { throw new RuntimeError('Variable "size_class" does not exist.', 4, $this->source); })())]);
        // line 5
        yield "
";
        // line 6
        if ((($tmp = (isset($context["is_icon_only"]) || array_key_exists("is_icon_only", $context) ? $context["is_icon_only"] : (function () { throw new RuntimeError('Variable "is_icon_only" does not exist.', 6, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 7
            yield "    ";
            $context["classes"] = Twig\Extension\CoreExtension::merge((isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 7, $this->source); })()), ["btn--icon-only", ((array_key_exists("icon", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 7, $this->source); })()), "ri-information-2-line")) : ("ri-information-2-line")), "ri-1x"]);
        } else {
            // line 9
            yield "    ";
            $context["classes"] = Twig\Extension\CoreExtension::merge((isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 9, $this->source); })()), ["gap-5"]);
        }
        // line 11
        yield "
<span data-toggle=\"tooltip\" title=\"";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("tooltip", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["tooltip"]) || array_key_exists("tooltip", $context) ? $context["tooltip"] : (function () { throw new RuntimeError('Variable "tooltip" does not exist.', 12, $this->source); })()), "mautic.core.toggletip")) : ("mautic.core.toggletip"))), "html", null, true);
        yield "\" data-placement=\"left\">
    <button type=\"button\"
        class=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join((isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 14, $this->source); })()), " "), "html", null, true);
        yield "\"
        data-toggle=\"popover\"
        data-container=\"body\"
        data-placement=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("placement", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["placement"]) || array_key_exists("placement", $context) ? $context["placement"] : (function () { throw new RuntimeError('Variable "placement" does not exist.', 17, $this->source); })()), "right")) : ("right")), "html", null, true);
        yield "\"
        data-html=\"";
        // line 18
        yield (((array_key_exists("html", $context) && (isset($context["html"]) || array_key_exists("html", $context) ? $context["html"] : (function () { throw new RuntimeError('Variable "html" does not exist.', 18, $this->source); })()))) ? ("true") : ("false"));
        yield "\"
        data-trigger=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("trigger", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["trigger"]) || array_key_exists("trigger", $context) ? $context["trigger"] : (function () { throw new RuntimeError('Variable "trigger" does not exist.', 19, $this->source); })()), "focus")) : ("focus")), "html", null, true);
        yield "\"
        ";
        // line 20
        if ((array_key_exists("selector", $context) && (isset($context["selector"]) || array_key_exists("selector", $context) ? $context["selector"] : (function () { throw new RuntimeError('Variable "selector" does not exist.', 20, $this->source); })()))) {
            yield " data-selector=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["selector"]) || array_key_exists("selector", $context) ? $context["selector"] : (function () { throw new RuntimeError('Variable "selector" does not exist.', 20, $this->source); })()), "html", null, true);
            yield "\" ";
        }
        // line 21
        yield "        ";
        if ((array_key_exists("title", $context) && (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 21, $this->source); })()))) {
            yield " title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 21, $this->source); })())), "html", null, true);
            yield "\" ";
        }
        // line 22
        yield "        ";
        if ((array_key_exists("content", $context) && (isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 22, $this->source); })()))) {
            yield " data-content=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 22, $this->source); })())), "html", null, true);
            yield "\" ";
        }
        // line 23
        yield "        aria-haspopup=\"true\"
        aria-label=\"";
        // line 24
        if ((( !(isset($context["is_icon_only"]) || array_key_exists("is_icon_only", $context) ? $context["is_icon_only"] : (function () { throw new RuntimeError('Variable "is_icon_only" does not exist.', 24, $this->source); })()) && array_key_exists("label", $context)) && (isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 24, $this->source); })()))) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 24, $this->source); })())), "html", null, true);
        } elseif ((($tmp = (isset($context["is_icon_only"]) || array_key_exists("is_icon_only", $context) ? $context["is_icon_only"] : (function () { throw new RuntimeError('Variable "is_icon_only" does not exist.', 24, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.toggletip"), "html", null, true);
        }
        yield "\"
    >
        ";
        // line 26
        if ((($tmp =  !(isset($context["is_icon_only"]) || array_key_exists("is_icon_only", $context) ? $context["is_icon_only"] : (function () { throw new RuntimeError('Variable "is_icon_only" does not exist.', 26, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 27
            yield "            <i class=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("icon", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 27, $this->source); })()), "ri-information-2-line")) : ("ri-information-2-line")), "html", null, true);
            yield " ri-1x\"></i>
        ";
        }
        // line 29
        yield "        ";
        if ((array_key_exists("label", $context) && (isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 29, $this->source); })()))) {
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 29, $this->source); })())), "html", null, true);
            yield " ";
        }
        // line 30
        yield "    </button>
</span>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/toggletip.html.twig";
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
        return array (  136 => 30,  129 => 29,  123 => 27,  121 => 26,  112 => 24,  109 => 23,  102 => 22,  95 => 21,  89 => 20,  85 => 19,  81 => 18,  77 => 17,  71 => 14,  66 => 12,  63 => 11,  59 => 9,  55 => 7,  53 => 6,  50 => 5,  48 => 4,  46 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/toggletip.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/toggletip.html.twig");
    }
}
