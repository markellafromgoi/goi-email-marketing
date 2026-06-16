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

/* @MauticCore/Components/uishell.html.twig */
class __TwigTemplate_26be2a5e9596df131ca82019cc0463d9 extends Template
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
        yield "<header aria-label=\"";
        yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 1), "HeaderName", [], "any", true, true, false, 1)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 1, $this->source); })()), "children", [], "any", false, false, false, 1), "HeaderName", [], "any", false, false, false, 1), "prefix", [], "any", false, false, false, 1) . " ") . $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 1, $this->source); })()), "children", [], "any", false, false, false, 1), "HeaderName", [], "any", false, false, false, 1), "children", [], "any", false, false, false, 1))), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 1, $this->source); })()), "ariaLabel", [], "any", false, false, false, 1)), "html", null, true)));
        yield "\" class=\"header\">
    ";
        // line 2
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 2), "skipToContent", [], "any", true, true, false, 2)) {
            // line 3
            yield "    <a class=\"skip-to-content ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 3), "skipToContent", [], "any", false, true, false, 3), "className", [], "any", true, true, false, 3)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 3, $this->source); })()), "children", [], "any", false, false, false, 3), "skipToContent", [], "any", false, false, false, 3), "className", [], "any", false, false, false, 3), "")) : ("")), "html", null, true);
            yield "\" href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 3, $this->source); })()), "children", [], "any", false, false, false, 3), "skipToContent", [], "any", false, false, false, 3), "href", [], "any", false, false, false, 3), "html", null, true);
            yield "\" tabindex=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 3), "skipToContent", [], "any", false, true, false, 3), "tabIndex", [], "any", true, true, false, 3)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 3, $this->source); })()), "children", [], "any", false, false, false, 3), "skipToContent", [], "any", false, false, false, 3), "tabIndex", [], "any", false, false, false, 3), 0)) : (0)), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 3, $this->source); })()), "children", [], "any", false, false, false, 3), "skipToContent", [], "any", false, false, false, 3), "children", [], "any", false, false, false, 3)), "html", null, true);
            yield "</a>
    ";
        }
        // line 5
        yield "
    ";
        // line 6
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 6), "HeaderMenuButton", [], "any", true, true, false, 6)) {
            // line 7
            yield "    <button aria-expanded=\"false\" aria-label=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 7, $this->source); })()), "children", [], "any", false, false, false, 7), "HeaderMenuButton", [], "any", false, false, false, 7), "ariaLabel", [], "any", false, false, false, 7)), "html", null, true);
            yield "\" class=\"header__action header__menu-trigger header__menu-toggle header__menu-toggle__hidden ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 7), "HeaderMenuButton", [], "any", false, true, false, 7), "className", [], "any", true, true, false, 7)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 7, $this->source); })()), "children", [], "any", false, false, false, 7), "HeaderMenuButton", [], "any", false, false, false, 7), "className", [], "any", false, false, false, 7), "")) : ("")), "html", null, true);
            yield "\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 7, $this->source); })()), "children", [], "any", false, false, false, 7), "HeaderMenuButton", [], "any", false, false, false, 7), "ariaLabel", [], "any", false, false, false, 7)), "html", null, true);
            yield "\" type=\"button\" onclick=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 7), "HeaderMenuButton", [], "any", false, true, false, 7), "onClick", [], "any", true, true, false, 7)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 7, $this->source); })()), "children", [], "any", false, false, false, 7), "HeaderMenuButton", [], "any", false, false, false, 7), "onClick", [], "any", false, false, false, 7), "")) : ("")), "html", null, true);
            yield "\">
        ";
            // line 8
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 8), "HeaderMenuButton", [], "any", false, true, false, 8), "renderMenuIcon", [], "any", true, true, false, 8)) {
                // line 9
                yield "        <i class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 9, $this->source); })()), "children", [], "any", false, false, false, 9), "HeaderMenuButton", [], "any", false, false, false, 9), "renderMenuIcon", [], "any", false, false, false, 9), "html", null, true);
                yield " fs-16\"></i>
        ";
            }
            // line 11
            yield "    </button>
    ";
        }
        // line 13
        yield "
    ";
        // line 14
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 14), "HeaderName", [], "any", true, true, false, 14)) {
            // line 15
            yield "    <a ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 15), "HeaderName", [], "any", false, true, false, 15), "href", [], "any", true, true, false, 15)) {
                yield "href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 15, $this->source); })()), "children", [], "any", false, false, false, 15), "HeaderName", [], "any", false, false, false, 15), "href", [], "any", false, false, false, 15), "html", null, true);
                yield "\"";
            }
            yield " class=\"header__name ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 15), "HeaderName", [], "any", false, true, false, 15), "className", [], "any", true, true, false, 15)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 15, $this->source); })()), "children", [], "any", false, false, false, 15), "HeaderName", [], "any", false, false, false, 15), "className", [], "any", false, false, false, 15), "")) : ("")), "html", null, true);
            yield "\">
        ";
            // line 16
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 16), "HeaderName", [], "any", false, true, false, 16), "prefix", [], "any", true, true, false, 16)) {
                // line 17
                yield "        <span class=\"header__name--prefix\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 17, $this->source); })()), "children", [], "any", false, false, false, 17), "HeaderName", [], "any", false, false, false, 17), "prefix", [], "any", false, false, false, 17)), "html", null, true);
                yield "</span>
        ";
            }
            // line 19
            yield "        &nbsp;";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 19, $this->source); })()), "children", [], "any", false, false, false, 19), "HeaderName", [], "any", false, false, false, 19), "children", [], "any", false, false, false, 19)), "html", null, true);
            yield "
    </a>
    ";
        }
        // line 22
        yield "
    ";
        // line 23
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 23), "HeaderNavigation", [], "any", true, true, false, 23)) {
            // line 24
            yield "    <nav ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 24), "HeaderName", [], "any", true, true, false, 24)) {
                yield "aria-label=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 24), "HeaderName", [], "any", false, true, false, 24), "prefix", [], "any", true, true, false, 24)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 24, $this->source); })()), "children", [], "any", false, false, false, 24), "HeaderName", [], "any", false, false, false, 24), "prefix", [], "any", false, false, false, 24), "")) : (""))), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 24, $this->source); })()), "children", [], "any", false, false, false, 24), "HeaderName", [], "any", false, false, false, 24), "children", [], "any", false, false, false, 24)), "html", null, true);
                yield "\"";
            }
            yield " class=\"header__nav ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 24), "HeaderNavigation", [], "any", false, true, false, 24), "className", [], "any", true, true, false, 24)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 24, $this->source); })()), "children", [], "any", false, false, false, 24), "HeaderNavigation", [], "any", false, false, false, 24), "className", [], "any", false, false, false, 24), "")) : ("")), "html", null, true);
            yield "\">
        <ul class=\"header__menu-bar\">
            ";
            // line 26
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 26, $this->source); })()), "children", [], "any", false, false, false, 26), "HeaderNavigation", [], "any", false, false, false, 26), "children", [], "any", false, false, false, 26));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 27
                yield "                ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", true, true, false, 27)) {
                    // line 28
                    yield "                <li ";
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, true, false, 28), "role", [], "any", true, true, false, 28)) {
                        yield "role=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, false, false, 28), "role", [], "any", false, false, false, 28), "html", null, true);
                        yield "\"";
                    }
                    yield " ";
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, true, false, 28), "className", [], "any", true, true, false, 28)) {
                        yield "class=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, false, false, 28), "className", [], "any", false, false, false, 28), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                    <";
                    // line 29
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, true, false, 29), "as", [], "any", true, true, false, 29)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, false, false, 29), "as", [], "any", false, false, false, 29), "a")) : ("a")), "html", null, true);
                    yield " href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, false, false, 29), "href", [], "any", false, false, false, 29), "html", null, true);
                    yield "\" class=\"header__menu-item\" tabindex=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, true, false, 29), "tabIndex", [], "any", true, true, false, 29)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, false, false, 29), "tabIndex", [], "any", false, false, false, 29), 0)) : (0)), "html", null, true);
                    yield "\">
                        <span class=\"text-truncate--end\">";
                    // line 30
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, false, false, 30), "children", [], "any", false, false, false, 30)), "html", null, true);
                    yield "</span>
                    </";
                    // line 31
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, true, false, 31), "as", [], "any", true, true, false, 31)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuItem", [], "any", false, false, false, 31), "as", [], "any", false, false, false, 31), "a")) : ("a")), "html", null, true);
                    yield ">
                </li>
                ";
                } elseif (CoreExtension::getAttribute($this->env, $this->source,                 // line 33
$context["item"], "HeaderMenu", [], "any", true, true, false, 33)) {
                    // line 34
                    yield "                <li class=\"header__submenu dropdown ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, true, false, 34), "className", [], "any", true, true, false, 34)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 34), "className", [], "any", false, false, false, 34), "")) : ("")), "html", null, true);
                    yield "\">
                    <a aria-haspopup=\"menu\" aria-expanded=\"false\" 
                       class=\"header__menu-item header__menu-title dropdown-toggle ";
                    // line 36
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 36), "isActive", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "header__menu-item--current";
                    }
                    yield "\" 
                       href=\"#\" tabindex=\"";
                    // line 37
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, true, false, 37), "tabIndex", [], "any", true, true, false, 37)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 37), "tabIndex", [], "any", false, false, false, 37), 0)) : (0)), "html", null, true);
                    yield "\" 
                       aria-label=\"";
                    // line 38
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 38), "menuLinkName", [], "any", false, false, false, 38)), "html", null, true);
                    yield "\"
                       ";
                    // line 39
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, true, false, 39), "onClick", [], "any", true, true, false, 39)) {
                        yield "onclick=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 39), "onClick", [], "any", false, false, false, 39), "html", null, true);
                        yield "\"";
                    }
                    // line 40
                    yield "                       ";
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, true, false, 40), "onKeyDown", [], "any", true, true, false, 40)) {
                        yield "onkeydown=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 40), "onKeyDown", [], "any", false, false, false, 40), "html", null, true);
                        yield "\"";
                    }
                    // line 41
                    yield "                       ";
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, true, false, 41), "onBlur", [], "any", true, true, false, 41)) {
                        yield "onblur=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 41), "onBlur", [], "any", false, false, false, 41), "html", null, true);
                        yield "\"";
                    }
                    // line 42
                    yield "                       data-toggle=\"dropdown\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 42), "menuLinkName", [], "any", false, false, false, 42)), "html", null, true);
                    yield "
                        <svg focusable=\"false\" preserveAspectRatio=\"xMidYMid meet\" fill=\"currentColor\" width=\"16\" height=\"16\" viewBox=\"0 0 16 16\" aria-hidden=\"true\" class=\"header__menu-arrow\" xmlns=\"http://www.w3.org/2000/svg\">
                            <path d=\"M8 11L3 6 3.7 5.3 8 9.6 12.3 5.3 13 6z\"></path>
                        </svg>
                    </a>
                    <ul aria-label=\"";
                    // line 47
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 47), "menuLinkName", [], "any", false, false, false, 47)), "html", null, true);
                    yield "\" class=\"header__menu dropdown-menu\" role=\"menu\">
                        ";
                    // line 48
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenu", [], "any", false, false, false, 48), "renderMenuContent", [], "any", false, false, false, 48));
                    foreach ($context['_seq'] as $context["_key"] => $context["menuItem"]) {
                        // line 49
                        yield "                            ";
                        if (CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", true, true, false, 49)) {
                            // line 50
                            yield "                            <li ";
                            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, true, false, 50), "role", [], "any", true, true, false, 50)) {
                                yield "role=\"";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, false, false, 50), "role", [], "any", false, false, false, 50), "html", null, true);
                                yield "\"";
                            }
                            yield " ";
                            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, true, false, 50), "className", [], "any", true, true, false, 50)) {
                                yield "class=\"";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, false, false, 50), "className", [], "any", false, false, false, 50), "html", null, true);
                                yield "\"";
                            }
                            yield ">
                                <";
                            // line 51
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, true, false, 51), "as", [], "any", true, true, false, 51)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, false, false, 51), "as", [], "any", false, false, false, 51), "a")) : ("a")), "html", null, true);
                            yield " href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, false, false, 51), "href", [], "any", false, false, false, 51), "html", null, true);
                            yield "\" class=\"header__menu-item dropdown-item\" tabindex=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, true, false, 51), "tabIndex", [], "any", true, true, false, 51)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, false, false, 51), "tabIndex", [], "any", false, false, false, 51), 0)) : (0)), "html", null, true);
                            yield "\">
                                    <span class=\"text-truncate--end\">";
                            // line 52
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, false, false, 52), "children", [], "any", false, false, false, 52)), "html", null, true);
                            yield "</span>
                                </";
                            // line 53
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, true, false, 53), "as", [], "any", true, true, false, 53)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["menuItem"], "HeaderMenuItem", [], "any", false, false, false, 53), "as", [], "any", false, false, false, 53), "a")) : ("a")), "html", null, true);
                            yield ">
                            </li>
                            ";
                        }
                        // line 56
                        yield "                        ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['menuItem'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 57
                    yield "                    </ul>
                </li>
                ";
                } elseif (CoreExtension::getAttribute($this->env, $this->source,                 // line 59
$context["item"], "HeaderMenuDropdown", [], "any", true, true, false, 59)) {
                    // line 60
                    yield "                <li class=\"header__submenu dropdown ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, true, false, 60), "className", [], "any", true, true, false, 60)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, false, false, 60), "className", [], "any", false, false, false, 60), "")) : ("")), "html", null, true);
                    yield "\">
                    <a aria-haspopup=\"menu\" aria-expanded=\"false\" 
                       class=\"header__menu-item header__menu-title dropdown-toggle\" 
                       href=\"#\" tabindex=\"";
                    // line 63
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, true, false, 63), "tabIndex", [], "any", true, true, false, 63)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, false, false, 63), "tabIndex", [], "any", false, false, false, 63), 0)) : (0)), "html", null, true);
                    yield "\" 
                       aria-label=\"";
                    // line 64
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, false, false, 64), "menuLinkName", [], "any", false, false, false, 64)), "html", null, true);
                    yield "\"
                       data-toggle=\"dropdown\">";
                    // line 65
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, false, false, 65), "menuLinkName", [], "any", false, false, false, 65)), "html", null, true);
                    yield "
                        <svg focusable=\"false\" preserveAspectRatio=\"xMidYMid meet\" fill=\"currentColor\" width=\"16\" height=\"16\" viewBox=\"0 0 16 16\" aria-hidden=\"true\" class=\"header__menu-arrow\" xmlns=\"http://www.w3.org/2000/svg\">
                            <path d=\"M8 11L3 6 3.7 5.3 8 9.6 12.3 5.3 13 6z\"></path>
                        </svg>
                    </a>
                    <div aria-label=\"";
                    // line 70
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, false, false, 70), "menuLinkName", [], "any", false, false, false, 70)), "html", null, true);
                    yield "\" class=\"header__menu header__menu--custom dropdown-menu\" role=\"menu\">
                        ";
                    // line 71
                    yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderMenuDropdown", [], "any", false, false, false, 71), "renderMenuContent", [], "any", false, false, false, 71);
                    yield "
                    </div>
                </li>
                ";
                }
                // line 75
                yield "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 76
            yield "        </ul>
    </nav>
    ";
        }
        // line 79
        yield "
    ";
        // line 80
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 80), "HeaderGlobal", [], "any", true, true, false, 80)) {
            // line 81
            yield "    <div class=\"header__global ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["Header"] ?? null), "children", [], "any", false, true, false, 81), "HeaderGlobal", [], "any", false, true, false, 81), "className", [], "any", true, true, false, 81)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 81, $this->source); })()), "children", [], "any", false, false, false, 81), "HeaderGlobal", [], "any", false, false, false, 81), "className", [], "any", false, false, false, 81), "")) : ("")), "html", null, true);
            yield "\">
        ";
            // line 82
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["Header"]) || array_key_exists("Header", $context) ? $context["Header"] : (function () { throw new RuntimeError('Variable "Header" does not exist.', 82, $this->source); })()), "children", [], "any", false, false, false, 82), "HeaderGlobal", [], "any", false, false, false, 82), "children", [], "any", false, false, false, 82));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 83
                yield "            ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", true, true, false, 83)) {
                    // line 84
                    yield "            <span data-toggle=\"tooltip\" data-placement=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, true, false, 84), "tooltipAlignment", [], "any", true, true, false, 84)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, false, false, 84), "tooltipAlignment", [], "any", false, false, false, 84), "bottom")) : ("bottom")), "html", null, true);
                    yield "\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, true, false, 84), "ariaLabel", [], "any", true, true, false, 84)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, false, false, 84), "ariaLabel", [], "any", false, false, false, 84), "")) : (""))), "html", null, true);
                    yield "\">
                <div class=\"tooltip-trigger__wrapper\">
                    <button aria-label=\"";
                    // line 86
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, true, false, 86), "ariaLabel", [], "any", true, true, false, 86)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, false, false, 86), "ariaLabel", [], "any", false, false, false, 86), "")) : (""))), "html", null, true);
                    yield "\"
                        class=\"header__action btn btn--lg layout--size-lg btn-ghost btn--icon-only ";
                    // line 87
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, true, false, 87), "className", [], "any", true, true, false, 87)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, false, false, 87), "className", [], "any", false, false, false, 87), "")) : ("")), "html", null, true);
                    yield "\"
                        type=\"button\" onclick=\"";
                    // line 88
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, true, false, 88), "onClick", [], "any", true, true, false, 88)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, false, false, 88), "onClick", [], "any", false, false, false, 88), "")) : ("")), "html", null, true);
                    yield "\">
                        <i class=\"";
                    // line 89
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalAction", [], "any", false, false, false, 89), "renderActionIcon", [], "any", false, false, false, 89), "html", null, true);
                    yield " fs-20\"></i>
                    </button>
                </div>
            </span>
            ";
                } elseif (CoreExtension::getAttribute($this->env, $this->source,                 // line 93
$context["item"], "HeaderGlobalDropdown", [], "any", true, true, false, 93)) {
                    // line 94
                    yield "            <div class=\"dropdown\">
                <span data-toggle=\"tooltip\" data-placement=\"";
                    // line 95
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, true, false, 95), "tooltipAlignment", [], "any", true, true, false, 95)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, false, false, 95), "tooltipAlignment", [], "any", false, false, false, 95), "bottom")) : ("bottom")), "html", null, true);
                    yield "\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, true, false, 95), "ariaLabel", [], "any", true, true, false, 95)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, false, false, 95), "ariaLabel", [], "any", false, false, false, 95), "")) : (""))), "html", null, true);
                    yield "\">
                    <div class=\"tooltip-trigger__wrapper\">
                        <button aria-label=\"";
                    // line 97
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, true, false, 97), "ariaLabel", [], "any", true, true, false, 97)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, false, false, 97), "ariaLabel", [], "any", false, false, false, 97), "")) : (""))), "html", null, true);
                    yield "\"
                            class=\"header__action btn btn--lg layout--size-lg btn-ghost btn--icon-only btn-nospin ";
                    // line 98
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, true, false, 98), "className", [], "any", true, true, false, 98)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, false, false, 98), "className", [], "any", false, false, false, 98), "")) : ("")), "html", null, true);
                    yield " dropdown-toggle\"
                            type=\"button\" 
                            data-toggle=\"dropdown\" 
                            aria-haspopup=\"true\" 
                            aria-expanded=\"false\">
                            <i class=\"";
                    // line 103
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, false, false, 103), "renderDropdownIcon", [], "any", false, false, false, 103), "html", null, true);
                    yield " fs-20\"></i>
                        </button>
                        <div class=\"dropdown-menu dropdown-menu-right\">
                            ";
                    // line 106
                    yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "HeaderGlobalDropdown", [], "any", false, false, false, 106), "renderMenuContent", [], "any", false, false, false, 106);
                    yield "
                        </div>
                    </div>
                </span>
            </div>
            ";
                }
                // line 112
                yield "        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 113
            yield "    </div>
    ";
        }
        // line 115
        yield "</header>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/uishell.html.twig";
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
        return array (  423 => 115,  419 => 113,  413 => 112,  404 => 106,  398 => 103,  390 => 98,  386 => 97,  379 => 95,  376 => 94,  374 => 93,  367 => 89,  363 => 88,  359 => 87,  355 => 86,  347 => 84,  344 => 83,  340 => 82,  335 => 81,  333 => 80,  330 => 79,  325 => 76,  319 => 75,  312 => 71,  308 => 70,  300 => 65,  296 => 64,  292 => 63,  285 => 60,  283 => 59,  279 => 57,  273 => 56,  267 => 53,  263 => 52,  255 => 51,  240 => 50,  237 => 49,  233 => 48,  229 => 47,  220 => 42,  213 => 41,  206 => 40,  200 => 39,  196 => 38,  192 => 37,  186 => 36,  180 => 34,  178 => 33,  173 => 31,  169 => 30,  161 => 29,  146 => 28,  143 => 27,  139 => 26,  125 => 24,  123 => 23,  120 => 22,  113 => 19,  107 => 17,  105 => 16,  94 => 15,  92 => 14,  89 => 13,  85 => 11,  79 => 9,  77 => 8,  66 => 7,  64 => 6,  61 => 5,  49 => 3,  47 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/uishell.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/uishell.html.twig");
    }
}
