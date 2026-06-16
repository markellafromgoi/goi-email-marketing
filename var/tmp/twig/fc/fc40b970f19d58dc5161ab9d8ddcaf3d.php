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

/* @MauticCore/Components/list-unordered.html.twig */
class __TwigTemplate_b300b3c3c8e78582f10ae13ddbe81eb4 extends Template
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
        // line 15
        yield "
";
        // line 16
        yield $this->getTemplateForMacro("macro_render_nested_list", $context, 16, $this->getSourceContext())->macro_render_nested_list(...[(isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 16, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 1
    public function macro_render_nested_list($items = null, $level = 0, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "items" => $items,
            "level" => $level,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield "    ";
            if (is_iterable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 2, $this->source); })()))) {
                // line 3
                yield "        <ul class=\"list list--unordered list--bullets";
                if (((isset($context["level"]) || array_key_exists("level", $context) ? $context["level"] : (function () { throw new RuntimeError('Variable "level" does not exist.', 3, $this->source); })()) > 0)) {
                    yield " list--nested";
                }
                yield "\">
            ";
                // line 4
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 4, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 5
                    yield "                <li class=\"list__item\">
                    <span class=\"list__item__label\">";
                    // line 6
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 6)), "html", null, true);
                    yield "</span>
                </li>
                ";
                    // line 8
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "children", [], "any", true, true, false, 8) && is_iterable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "children", [], "any", false, false, false, 8)))) {
                        // line 9
                        yield "                    ";
                        yield $this->getTemplateForMacro("macro_render_nested_list", $context, 9, $this->getSourceContext())->macro_render_nested_list(...[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "children", [], "any", false, false, false, 9), ((isset($context["level"]) || array_key_exists("level", $context) ? $context["level"] : (function () { throw new RuntimeError('Variable "level" does not exist.', 9, $this->source); })()) + 1)]);
                        yield "
                ";
                    }
                    // line 11
                    yield "            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 12
                yield "        </ul>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/list-unordered.html.twig";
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
        return array (  101 => 12,  95 => 11,  89 => 9,  87 => 8,  82 => 6,  79 => 5,  75 => 4,  68 => 3,  65 => 2,  52 => 1,  45 => 16,  42 => 15,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/list-unordered.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/list-unordered.html.twig");
    }
}
