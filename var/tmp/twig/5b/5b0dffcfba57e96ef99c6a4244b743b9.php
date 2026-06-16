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

/* @MauticCore/Components/list--styled.html.twig */
class __TwigTemplate_7141cf0b0808eac2f2b73d371fe4378f extends Template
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
        $context["listTag"] = ((((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 1, $this->source); })()) == "ordered")) ? ("ol") : ("ul"));
        // line 2
        $context["listClass"] = Twig\Extension\CoreExtension::join(["list", (((        // line 4
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 4, $this->source); })()) == "ordered")) ? ("list--ordered") : ("list--unordered")), (((        // line 5
(isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 5, $this->source); })()) == "alphabet")) ? ("list--alphabet") : ((((        // line 6
(isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 6, $this->source); })()) == "numbers")) ? ("list--numbers") : ((((        // line 7
(isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 7, $this->source); })()) == "checkmark")) ? ("list--check") : ((((        // line 8
(isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 8, $this->source); })()) == "none")) ? ("list--none") : (""))))))))], " ");
        // line 10
        yield "
<";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["listTag"]) || array_key_exists("listTag", $context) ? $context["listTag"] : (function () { throw new RuntimeError('Variable "listTag" does not exist.', 11, $this->source); })()), "html", null, true);
        yield " class=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["listClass"]) || array_key_exists("listClass", $context) ? $context["listClass"] : (function () { throw new RuntimeError('Variable "listClass" does not exist.', 11, $this->source); })()), "html", null, true);
        yield "\">
    ";
        // line 12
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 12, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 13
            yield "        <li class=\"list__item\">
            ";
            // line 14
            if (CoreExtension::inFilter((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 14, $this->source); })()), ["alphabet", "numbers", "checkmark"])) {
                // line 15
                yield "                <span class=\"list__item__marker list__item__marker--";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("color", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["color"]) || array_key_exists("color", $context) ? $context["color"] : (function () { throw new RuntimeError('Variable "color" does not exist.', 15, $this->source); })()), "neutral")) : ("neutral")), "html", null, true);
                yield "\" aria-hidden=\"true\">
                    ";
                // line 16
                if (((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 16, $this->source); })()) == "alphabet")) {
                    // line 17
                    yield "                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 17) % 26), 1), "html", null, true);
                    yield "
                    ";
                } elseif ((                // line 18
(isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 18, $this->source); })()) == "numbers")) {
                    // line 19
                    yield "                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 19) + 1), "html", null, true);
                    yield "
                    ";
                } elseif ((                // line 20
(isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 20, $this->source); })()) == "checkmark")) {
                    // line 21
                    yield "                        <i class=\"ri-check-line\"></i>
                    ";
                }
                // line 23
                yield "                </span>
            ";
            }
            // line 25
            yield "            <span class=\"list__item__label\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans($context["item"]), "html", null, true);
            yield "</span>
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
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 28
        yield "</";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["listTag"]) || array_key_exists("listTag", $context) ? $context["listTag"] : (function () { throw new RuntimeError('Variable "listTag" does not exist.', 28, $this->source); })()), "html", null, true);
        yield ">
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/list--styled.html.twig";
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
        return array (  129 => 28,  111 => 25,  107 => 23,  103 => 21,  101 => 20,  96 => 19,  94 => 18,  89 => 17,  87 => 16,  82 => 15,  80 => 14,  77 => 13,  60 => 12,  54 => 11,  51 => 10,  49 => 8,  48 => 7,  47 => 6,  46 => 5,  45 => 4,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/list--styled.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/list--styled.html.twig");
    }
}
