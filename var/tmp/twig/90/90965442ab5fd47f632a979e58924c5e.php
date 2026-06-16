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

/* @MauticCore/Components/tile.html.twig */
class __TwigTemplate_ac3c178b1a86abb6ae17c2b0366b04fb extends Template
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
        if ((($tmp =  !array_key_exists("type", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "    ";
            $context["type"] = "base";
        }
        // line 4
        yield "
";
        // line 6
        if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 6, $this->source); })()) == "base")) {
            // line 7
            yield "    <div class=\"tile ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("className", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["className"]) || array_key_exists("className", $context) ? $context["className"] : (function () { throw new RuntimeError('Variable "className" does not exist.', 7, $this->source); })()), "")) : ("")), "html", null, true);
            yield "\" id=\"tile-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::random($this->env->getCharset()), "html", null, true);
            yield "\">
        ";
            // line 8
            yield (isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 8, $this->source); })());
            yield "

        ";
            // line 10
            if (array_key_exists("button", $context)) {
                // line 11
                yield "        <div class=\"tile__button-wrapper mt-md\">
            ";
                // line 12
                $context["button"] = (isset($context["button"]) || array_key_exists("button", $context) ? $context["button"] : (function () { throw new RuntimeError('Variable "button" does not exist.', 12, $this->source); })());
                // line 13
                yield "            ";
                if (( !CoreExtension::getAttribute($this->env, $this->source, ($context["button"] ?? null), "variant", [], "any", true, true, false, 13) || (CoreExtension::getAttribute($this->env, $this->source, (isset($context["button"]) || array_key_exists("button", $context) ? $context["button"] : (function () { throw new RuntimeError('Variable "button" does not exist.', 13, $this->source); })()), "variant", [], "any", false, false, false, 13) != "link"))) {
                    // line 14
                    yield "                ";
                    $context["button"] = Twig\Extension\CoreExtension::merge((isset($context["button"]) || array_key_exists("button", $context) ? $context["button"] : (function () { throw new RuntimeError('Variable "button" does not exist.', 14, $this->source); })()), ["variant" => "tertiary", "wide" => true]);
                    // line 15
                    yield "            ";
                }
                // line 16
                yield "            ";
                yield from $this->load("@MauticCore/Helper/button.html.twig", 16)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [(isset($context["button"]) || array_key_exists("button", $context) ? $context["button"] : (function () { throw new RuntimeError('Variable "button" does not exist.', 16, $this->source); })())]]));
                // line 17
                yield "        </div>
        ";
            }
            // line 19
            yield "    </div>

";
        } elseif ((        // line 22
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 22, $this->source); })()) == "clickable")) {
            // line 23
            yield "    ";
            if ((array_key_exists("href", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 23, $this->source); })())))) {
                // line 24
                yield "        <a class=\"tile tile--clickable ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("className", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["className"]) || array_key_exists("className", $context) ? $context["className"] : (function () { throw new RuntimeError('Variable "className" does not exist.', 24, $this->source); })()), "")) : ("")), "html", null, true);
                yield "\" id=\"clickable-tile-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::random($this->env->getCharset()), "html", null, true);
                yield "\" href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 24, $this->source); })()), "html", null, true);
                yield "\" ";
                if ((array_key_exists("attributes", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 24, $this->source); })())))) {
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 24, $this->source); })()));
                    foreach ($context['_seq'] as $context["attr_key"] => $context["attr_value"]) {
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attr_key"], "html", null, true);
                        yield "=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attr_value"], "html", null, true);
                        yield "\" ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['attr_key'], $context['attr_value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                }
                yield ">
            ";
                // line 25
                yield (isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 25, $this->source); })());
                yield "
            ";
                // line 26
                if (array_key_exists("icon", $context)) {
                    // line 27
                    yield "                <div class=\"tile-icon\">
                    <i class=\"";
                    // line 28
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 28, $this->source); })()), "html", null, true);
                    yield "\" aria-hidden=\"true\"></i>
                </div>
            ";
                }
                // line 31
                yield "        </a>
    ";
            } else {
                // line 33
                yield "        <button type=\"button\" class=\"tile tile--clickable\" id=\"clickable-tile-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::random($this->env->getCharset()), "html", null, true);
                yield "\" ";
                if (array_key_exists("onclick", $context)) {
                    yield "onclick=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["onclick"]) || array_key_exists("onclick", $context) ? $context["onclick"] : (function () { throw new RuntimeError('Variable "onclick" does not exist.', 33, $this->source); })()), "html", null, true);
                    yield "\"";
                }
                yield " ";
                if ((array_key_exists("attributes", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 33, $this->source); })())))) {
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 33, $this->source); })()));
                    foreach ($context['_seq'] as $context["attr_key"] => $context["attr_value"]) {
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attr_key"], "html", null, true);
                        yield "=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attr_value"], "html", null, true);
                        yield "\" ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['attr_key'], $context['attr_value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                }
                yield ">
            ";
                // line 34
                yield (isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 34, $this->source); })());
                yield "
            ";
                // line 35
                if (array_key_exists("icon", $context)) {
                    // line 36
                    yield "                <div class=\"tile-icon\">
                    <i class=\"";
                    // line 37
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 37, $this->source); })()), "html", null, true);
                    yield "\" aria-hidden=\"true\"></i>
                </div>
            ";
                }
                // line 40
                yield "        </button>
    ";
            }
            // line 42
            yield "
";
        } elseif ((        // line 44
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 44, $this->source); })()) == "expandable")) {
            // line 45
            yield "    ";
            $context["randomId"] = Twig\Extension\CoreExtension::random($this->env->getCharset());
            // line 46
            yield "    <button type=\"button\"
            class=\"tile tile--expandable collapsed ";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("className", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["className"]) || array_key_exists("className", $context) ? $context["className"] : (function () { throw new RuntimeError('Variable "className" does not exist.', 47, $this->source); })()), "")) : ("")), "html", null, true);
            yield "\"
            data-toggle=\"collapse\"
            data-target=\"#collapse-";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 49, $this->source); })()), "html", null, true);
            yield "\"
            aria-expanded=\"false\"
            aria-controls=\"collapse-";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 51, $this->source); })()), "html", null, true);
            yield "\"
            title=\"";
            // line 52
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.interact_to_expand_tile"), "html", null, true);
            yield "\"
            id=\"expandable-tile-";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 53, $this->source); })()), "html", null, true);
            yield "\"
            tabindex=\"0\">
        <div>
            <div class=\"tile-content\">
                <div class=\"tile-content__above-the-fold\">
                    ";
            // line 58
            yield (isset($context["aboveFoldContent"]) || array_key_exists("aboveFoldContent", $context) ? $context["aboveFoldContent"] : (function () { throw new RuntimeError('Variable "aboveFoldContent" does not exist.', 58, $this->source); })());
            yield "
                </div>
            </div>
            <div class=\"tile__chevron\">
                <i class=\"ri-arrow-down-s-line\"></i>
            </div>
            <div class=\"collapse\" id=\"collapse-";
            // line 64
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 64, $this->source); })()), "html", null, true);
            yield "\">
                <div class=\"tile-content\">
                    <div class=\"tile-content__below-the-fold\">
                        ";
            // line 67
            yield (isset($context["belowFoldContent"]) || array_key_exists("belowFoldContent", $context) ? $context["belowFoldContent"] : (function () { throw new RuntimeError('Variable "belowFoldContent" does not exist.', 67, $this->source); })());
            yield "
                    </div>
                </div>
            </div>
        </div>
    </button>

";
        } elseif ((        // line 75
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 75, $this->source); })()) == "expandable-interactive")) {
            // line 76
            yield "    ";
            $context["randomId"] = Twig\Extension\CoreExtension::random($this->env->getCharset());
            // line 77
            yield "    <div class=\"tile tile--expandable tile--expandable--interactive\" id=\"expandable-tile-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 77, $this->source); })()), "html", null, true);
            yield "\">
        <div>
            <div class=\"tile-content\">
                <div class=\"tile-content__above-the-fold\">
                    ";
            // line 81
            yield (isset($context["aboveFoldContent"]) || array_key_exists("aboveFoldContent", $context) ? $context["aboveFoldContent"] : (function () { throw new RuntimeError('Variable "aboveFoldContent" does not exist.', 81, $this->source); })());
            yield "
                </div>
            </div>
            <button type=\"button\"
                    data-toggle=\"collapse\"
                    data-target=\"#collapse-";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 86, $this->source); })()), "html", null, true);
            yield "\"
                    aria-expanded=\"false\"
                    aria-controls=\"expandable-tile-interactive-";
            // line 88
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 88, $this->source); })()), "html", null, true);
            yield "\"
                    aria-label=\"";
            // line 89
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.interact_to_expand_tile"), "html", null, true);
            yield "\"
                    class=\"tile__chevron tile__chevron--interactive collapsed\">
                <i class=\"ri-arrow-down-s-line\"></i>
            </button>
            <div class=\"collapse\" id=\"collapse-";
            // line 93
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 93, $this->source); })()), "html", null, true);
            yield "\">
                <div class=\"tile-content\" id=\"expandable-tile-interactive-";
            // line 94
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["randomId"]) || array_key_exists("randomId", $context) ? $context["randomId"] : (function () { throw new RuntimeError('Variable "randomId" does not exist.', 94, $this->source); })()), "html", null, true);
            yield "\">
                    <div class=\"tile-content__below-the-fold\">
                        ";
            // line 96
            yield (isset($context["belowFoldContent"]) || array_key_exists("belowFoldContent", $context) ? $context["belowFoldContent"] : (function () { throw new RuntimeError('Variable "belowFoldContent" does not exist.', 96, $this->source); })());
            yield "
                    </div>
                </div>
            </div>
        </div>
    </div>

";
        } elseif ((        // line 104
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 104, $this->source); })()) == "mini")) {
            // line 105
            yield "    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("href", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 105, $this->source); })()), "#")) : ("#")), "html", null, true);
            yield "\" class=\"tile tile--clickable ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("className", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["className"]) || array_key_exists("className", $context) ? $context["className"] : (function () { throw new RuntimeError('Variable "className" does not exist.', 105, $this->source); })()), "")) : ("")), "html", null, true);
            yield "\" ";
            if ((array_key_exists("attributes", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 105, $this->source); })())))) {
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 105, $this->source); })()));
                foreach ($context['_seq'] as $context["attr_key"] => $context["attr_value"]) {
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attr_key"], "html", null, true);
                    yield "=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attr_value"], "html", null, true);
                    yield "\" ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['attr_key'], $context['attr_value'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
            }
            yield ">
        <div class=\"d-flex jc-space-between ai-center\">
            <div class=\"tile-title\">";
            // line 107
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 107, $this->source); })())), "html", null, true);
            yield "</div>
            ";
            // line 108
            if (array_key_exists("icon", $context)) {
                // line 109
                yield "                <div class=\"tile-icon\">
                    <i class=\"";
                // line 110
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 110, $this->source); })()), "html", null, true);
                yield " text-interactive\"></i>
                </div>
            ";
            }
            // line 113
            yield "        </div>
    </a>
";
        }
        // line 115
        yield " ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/tile.html.twig";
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
        return array (  345 => 115,  340 => 113,  334 => 110,  331 => 109,  329 => 108,  325 => 107,  303 => 105,  301 => 104,  291 => 96,  286 => 94,  282 => 93,  275 => 89,  271 => 88,  266 => 86,  258 => 81,  250 => 77,  247 => 76,  245 => 75,  235 => 67,  229 => 64,  220 => 58,  212 => 53,  208 => 52,  204 => 51,  199 => 49,  194 => 47,  191 => 46,  188 => 45,  186 => 44,  183 => 42,  179 => 40,  173 => 37,  170 => 36,  168 => 35,  164 => 34,  139 => 33,  135 => 31,  129 => 28,  126 => 27,  124 => 26,  120 => 25,  97 => 24,  94 => 23,  92 => 22,  88 => 19,  84 => 17,  81 => 16,  78 => 15,  75 => 14,  72 => 13,  70 => 12,  67 => 11,  65 => 10,  60 => 8,  53 => 7,  51 => 6,  48 => 4,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/tile.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/tile.html.twig");
    }
}
