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

/* @MauticCore/Exception/traces.html.twig */
class __TwigTemplate_82d92f246b76653838e8b24ed90bf5b7 extends Template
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
        // line 58
        yield "
";
        // line 59
        $context["root"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\ExceptionExtension']->getRoot();
        // line 60
        yield "
<ol>
";
        // line 62
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["traces"]) || array_key_exists("traces", $context) ? $context["traces"] : (function () { throw new RuntimeError('Variable "traces" does not exist.', 62, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["trace"]) {
            // line 63
            yield "    <li class=\"pt-3 break-word\">
    ";
            // line 64
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "file", [], "any", true, true, false, 64) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "file", [], "any", false, false, false, 64)))) {
                // line 65
                yield "        ";
                $context["traceFile"] = Twig\Extension\CoreExtension::join(Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "file", [], "any", false, false, false, 65), (isset($context["root"]) || array_key_exists("root", $context) ? $context["root"] : (function () { throw new RuntimeError('Variable "root" does not exist.', 65, $this->source); })())), "");
                // line 66
                yield "        <strong>
            ";
                // line 67
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["traceFile"]) || array_key_exists("traceFile", $context) ? $context["traceFile"] : (function () { throw new RuntimeError('Variable "traceFile" does not exist.', 67, $this->source); })()), "html", null, true);
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "file", [], "any", true, true, false, 67) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "file", [], "any", false, false, false, 67)))) {
                    yield ":";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "line", [], "any", false, false, false, 67), "html", null, true);
                }
                // line 68
                yield "        </strong>
        at
    ";
            }
            // line 71
            yield "    ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "function", [], "any", true, true, false, 71) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "function", [], "any", false, false, false, 71)))) {
                // line 72
                yield "        ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "class", [], "any", true, true, false, 72)) {
                    // line 73
                    yield "            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "class", [], "any", false, false, false, 73), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "type", [], "any", false, false, false, 73), "html", null, true);
                    yield "
        ";
                }
                // line 75
                yield "        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "function", [], "any", false, false, false, 75), "html", null, true);
                yield " (
        ";
                // line 76
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "args", [], "any", true, true, false, 76) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "args", [], "any", false, false, false, 76)))) {
                    // line 77
                    yield "            
            ";
                    // line 78
                    yield $this->getTemplateForMacro("macro_formatArgs", $context, 78, $this->getSourceContext())->macro_formatArgs(...[CoreExtension::getAttribute($this->env, $this->source, $context["trace"], "args", [], "any", false, false, false, 78)]);
                    yield "
            
        ";
                }
                // line 81
                yield "        )
    ";
            }
            // line 83
            yield "    </li>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['trace'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 85
        yield "</ol>
";
        yield from [];
    }

    // line 1
    public function macro_formatArgs($args = null, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "args" => $args,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield "    ";
            $context["result"] = [];
            // line 3
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["args"]) || array_key_exists("args", $context) ? $context["args"] : (function () { throw new RuntimeError('Variable "args" does not exist.', 3, $this->source); })()));
            foreach ($context['_seq'] as $context["key"] => $context["item"]) {
                // line 4
                yield "        ";
                // line 5
                yield "        ";
                if (((((is_iterable($context["item"]) && (Twig\Extension\CoreExtension::length($this->env->getCharset(),                 // line 6
$context["item"]) == 2)) && CoreExtension::getAttribute($this->env, $this->source,                 // line 7
$context["item"], 0, [], "array", true, true, false, 7)) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source,                 // line 8
$context["item"], 0, [], "array", false, false, false, 8))) &&  !is_iterable(CoreExtension::getAttribute($this->env, $this->source,                 // line 9
$context["item"], 0, [], "array", false, false, false, 9)))) {
                    // line 10
                    yield "
            ";
                    // line 11
                    if (("object" == CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", false, false, false, 11))) {
                        // line 12
                        yield "                ";
                        $context["parts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 12), "\\");
                        // line 13
                        yield "                ";
                        $context["short"] = Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["parts"]) || array_key_exists("parts", $context) ? $context["parts"] : (function () { throw new RuntimeError('Variable "parts" does not exist.', 13, $this->source); })()), 0,  -1);
                        // line 14
                        yield "                ";
                        $context["formattedValue"] = (((("<em>object</em>(<abbr title=\"" . CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 14)) . "\">") . Twig\Extension\CoreExtension::last($this->env->getCharset(), (isset($context["parts"]) || array_key_exists("parts", $context) ? $context["parts"] : (function () { throw new RuntimeError('Variable "parts" does not exist.', 14, $this->source); })()))) . "</abbr>)");
                        // line 15
                        yield "            ";
                    } elseif (("array" == CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", false, false, false, 15))) {
                        // line 16
                        yield "                ";
                        $context["s"] = ((is_iterable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 16))) ? ($this->getTemplateForMacro("macro_formatArgs", $context, 16, $this->getSourceContext())->macro_formatArgs(...[CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 16)])) : (CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 16)));
                        // line 17
                        yield "                ";
                        $context["formattedValue"] = (("<em>array</em>(" . (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 17, $this->source); })())) . ")");
                        // line 18
                        yield "            ";
                    } elseif (("string" == CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", false, false, false, 18))) {
                        // line 19
                        yield "                ";
                        $context["formattedValue"] = (("\x27" . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 19))) . "\x27");
                        // line 20
                        yield "            ";
                    } elseif (("null" == CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", false, false, false, 20))) {
                        // line 21
                        yield "                ";
                        $context["formattedValue"] = "<em>null</em>";
                        // line 22
                        yield "            ";
                    } elseif (("boolean" == CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", false, false, false, 22))) {
                        // line 23
                        yield "                ";
                        $context["s"] = json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 23));
                        // line 24
                        yield "                ";
                        $context["s"] = Twig\Extension\CoreExtension::lower($this->env->getCharset(), (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 24, $this->source); })()));
                        // line 25
                        yield "                ";
                        $context["formattedValue"] = (("<em>" . (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 25, $this->source); })())) . "</em>");
                        // line 26
                        yield "            ";
                    } elseif (("resource" == CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", false, false, false, 26))) {
                        // line 27
                        yield "                ";
                        $context["formattedValue"] = "<em>resource</em>";
                        // line 28
                        yield "            ";
                    } else {
                        // line 29
                        yield "                ";
                        $context["s"] = $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], 1, [], "array", false, false, false, 29));
                        // line 30
                        yield "                ";
                        $context["s"] = json_encode($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 30, $this->source); })())));
                        // line 31
                        yield "                ";
                        $context["s"] = Twig\Extension\CoreExtension::replace((isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 31, $this->source); })()), ["
" => ""]);
                        // line 32
                        yield "                ";
                        $context["formattedValue"] = (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 32, $this->source); })());
                        // line 33
                        yield "            ";
                    }
                    // line 34
                    yield "        ";
                    // line 35
                    yield "        ";
                } elseif (((is_iterable($context["item"]) && Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["item"])) && CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", true, true, false, 35))) {
                    // line 36
                    yield "            ";
                    $context["formattedValue"] = ("<em>array</em>" . $this->getTemplateForMacro("macro_formatArgs", $context, 36, $this->getSourceContext())->macro_formatArgs(...[$context["item"]]));
                    // line 37
                    yield "        ";
                    // line 38
                    yield "        ";
                } elseif (((is_iterable($context["item"]) && Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["item"])) &&  !CoreExtension::getAttribute($this->env, $this->source, $context["item"], 0, [], "array", true, true, false, 38))) {
                    // line 39
                    yield "            ";
                    $context["formattedValue"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "class", [], "any", false, false, false, 39);
                    // line 40
                    yield "        ";
                    // line 41
                    yield "        ";
                } elseif ((( !is_iterable($context["item"]) &&  !Twig\Extension\CoreExtension::testEmpty($context["item"])) && Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["item"]))) {
                    // line 42
                    yield "            ";
                    $context["formattedValue"] = (("<em>" . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["item"])) . "</em>");
                    // line 43
                    yield "        ";
                } else {
                    // line 44
                    yield "            ";
                    $context["formattedValue"] = "";
                    // line 45
                    yield "        ";
                }
                // line 46
                yield "
        ";
                // line 48
                yield "        ";
                $context["newResult"] = ((CoreExtension::matches("/^\\d+\$/", $context["key"])) ? ((isset($context["formattedValue"]) || array_key_exists("formattedValue", $context) ? $context["formattedValue"] : (function () { throw new RuntimeError('Variable "formattedValue" does not exist.', 48, $this->source); })())) : (((("\x27" . $context["key"]) . "\x27 => ") . (isset($context["formattedValue"]) || array_key_exists("formattedValue", $context) ? $context["formattedValue"] : (function () { throw new RuntimeError('Variable "formattedValue" does not exist.', 48, $this->source); })()))));
                // line 49
                yield "        ";
                $context["result"] = Twig\Extension\CoreExtension::merge((isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 49, $this->source); })()), [(isset($context["newResult"]) || array_key_exists("newResult", $context) ? $context["newResult"] : (function () { throw new RuntimeError('Variable "newResult" does not exist.', 49, $this->source); })())]);
                // line 50
                yield "
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 52
            yield "
    ";
            // line 54
            yield "    ";
            yield Twig\Extension\CoreExtension::join((isset($context["result"]) || array_key_exists("result", $context) ? $context["result"] : (function () { throw new RuntimeError('Variable "result" does not exist.', 54, $this->source); })()), ", ");
            yield " 
    ";
            // line 56
            yield "
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Exception/traces.html.twig";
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
        return array (  282 => 56,  277 => 54,  274 => 52,  267 => 50,  264 => 49,  261 => 48,  258 => 46,  255 => 45,  252 => 44,  249 => 43,  246 => 42,  243 => 41,  241 => 40,  238 => 39,  235 => 38,  233 => 37,  230 => 36,  227 => 35,  225 => 34,  222 => 33,  219 => 32,  215 => 31,  212 => 30,  209 => 29,  206 => 28,  203 => 27,  200 => 26,  197 => 25,  194 => 24,  191 => 23,  188 => 22,  185 => 21,  182 => 20,  179 => 19,  176 => 18,  173 => 17,  170 => 16,  167 => 15,  164 => 14,  161 => 13,  158 => 12,  156 => 11,  153 => 10,  151 => 9,  150 => 8,  149 => 7,  148 => 6,  146 => 5,  144 => 4,  139 => 3,  136 => 2,  124 => 1,  118 => 85,  111 => 83,  107 => 81,  101 => 78,  98 => 77,  96 => 76,  91 => 75,  83 => 73,  80 => 72,  77 => 71,  72 => 68,  66 => 67,  63 => 66,  60 => 65,  58 => 64,  55 => 63,  51 => 62,  47 => 60,  45 => 59,  42 => 58,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Exception/traces.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Exception/traces.html.twig");
    }
}
