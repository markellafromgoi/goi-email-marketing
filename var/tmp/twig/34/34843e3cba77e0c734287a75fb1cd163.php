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

/* @MauticCore/Helper/form_selecttype.html.twig */
class __TwigTemplate_4dcf8dc2e63b266481c0d84129493795 extends Template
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
        yield "<script>
    ";
        // line 2
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["mauticLang"]) || array_key_exists("mauticLang", $context) ? $context["mauticLang"] : (function () { throw new RuntimeError('Variable "mauticLang" does not exist.', 2, $this->source); })()));
        foreach ($context['_seq'] as $context["key"] => $context["string"]) {
            // line 3
            yield "    mauticLang.";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
            yield " = \"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans($context["string"]), "html", null, true);
            yield "\";
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['key'], $context['string'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 5
        yield "</script>
<div class=\"";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["typePrefix"]) || array_key_exists("typePrefix", $context) ? $context["typePrefix"] : (function () { throw new RuntimeError('Variable "typePrefix" does not exist.', 6, $this->source); })()), "html", null, true);
        yield "-type-modal-backdrop\" style=\"width: 100%; height: 100%; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: #000000; opacity: 0.9; z-index: 9000\"></div>

<div class=\"modal fade in ";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["typePrefix"]) || array_key_exists("typePrefix", $context) ? $context["typePrefix"] : (function () { throw new RuntimeError('Variable "typePrefix" does not exist.', 8, $this->source); })()), "html", null, true);
        yield "-type-modal\" style=\"display: block; z-index: 9999;\">
    <div class=\"modal-dialog\">
        <div class=\"modal-content\">
            <div class=\"modal-header\">
                <a href=\"javascript: void(0);\" onclick=\"Mautic.closeModalAndRedirect(\x27.";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["typePrefix"]) || array_key_exists("typePrefix", $context) ? $context["typePrefix"] : (function () { throw new RuntimeError('Variable "typePrefix" does not exist.', 12, $this->source); })()), "html", null, true);
        yield "-type-modal\x27, \x27";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath((isset($context["cancelUrl"]) || array_key_exists("cancelUrl", $context) ? $context["cancelUrl"] : (function () { throw new RuntimeError('Variable "cancelUrl" does not exist.', 12, $this->source); })()));
        yield "\x27);\" class=\"close\">
                    <span aria-hidden=\"true\">&times;</span>
                </a>
                <h4 class=\"modal-title\">";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["header"]) || array_key_exists("header", $context) ? $context["header"] : (function () { throw new RuntimeError('Variable "header" does not exist.', 15, $this->source); })())), "html", null, true);
        yield "</h4>
                <div class=\"modal-loading-bar\"></div>
            </div>
            <div class=\"modal-body form-select-modal\">
                <div class=\"d-flex row-no-gutters fw-nowrap-lg gap-md\">
                    <div class=\"col-md-6\">

                        ";
        // line 22
        $context["typeOneContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 23
            yield "                        <h3 class=\"mb-48\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["typeOneHeader"]) || array_key_exists("typeOneHeader", $context) ? $context["typeOneHeader"] : (function () { throw new RuntimeError('Variable "typeOneHeader" does not exist.', 23, $this->source); })())), "html", null, true);
            yield "</h3>
                        ";
            // line 24
            if ((array_key_exists("typeOnePictogram", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeOnePictogram"]) || array_key_exists("typeOnePictogram", $context) ? $context["typeOnePictogram"] : (function () { throw new RuntimeError('Variable "typeOnePictogram" does not exist.', 24, $this->source); })())))) {
                // line 25
                yield "                            <div class=\"mb-md\">
                                ";
                // line 26
                yield from $this->load("@MauticCore/Components/pictogram.html.twig", 26)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" =>                 // line 27
(isset($context["typeOnePictogram"]) || array_key_exists("typeOnePictogram", $context) ? $context["typeOnePictogram"] : (function () { throw new RuntimeError('Variable "typeOnePictogram" does not exist.', 27, $this->source); })()), "size" => "64", "color" => "var(--icon-interactive)"]));
                // line 31
                yield "                            </div>
                        ";
            }
            // line 33
            yield "                        ";
            if ((array_key_exists("typeOneDescription", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeOneDescription"]) || array_key_exists("typeOneDescription", $context) ? $context["typeOneDescription"] : (function () { throw new RuntimeError('Variable "typeOneDescription" does not exist.', 33, $this->source); })())))) {
                // line 34
                yield "                            <div class=\"mb-md\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["typeOneDescription"]) || array_key_exists("typeOneDescription", $context) ? $context["typeOneDescription"] : (function () { throw new RuntimeError('Variable "typeOneDescription" does not exist.', 34, $this->source); })())), "html", null, true);
                yield "</div>
                        ";
            }
            // line 36
            yield "
                        ";
            // line 37
            if ((array_key_exists("typeOneTag", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeOneTag"]) || array_key_exists("typeOneTag", $context) ? $context["typeOneTag"] : (function () { throw new RuntimeError('Variable "typeOneTag" does not exist.', 37, $this->source); })())))) {
                // line 38
                yield "                            ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 38)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" =>                 // line 40
(isset($context["typeOneTag"]) || array_key_exists("typeOneTag", $context) ? $context["typeOneTag"] : (function () { throw new RuntimeError('Variable "typeOneTag" does not exist.', 40, $this->source); })()), "color" => "brand"]]]));
                // line 44
                yield "                        ";
            }
            // line 45
            yield "                    

                        ";
            // line 47
            if ((array_key_exists("typeOneDifferences", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeOneDifferences"]) || array_key_exists("typeOneDifferences", $context) ? $context["typeOneDifferences"] : (function () { throw new RuntimeError('Variable "typeOneDifferences" does not exist.', 47, $this->source); })())))) {
                // line 48
                yield "                            <div class=\"layer-two mt-sm text-secondary\">
                                ";
                // line 49
                yield from $this->load("@MauticCore/Components/list--styled.html.twig", 49)->unwrap()->yield(CoreExtension::merge($context, ["type" => "unordered", "style" => "none", "items" =>                 // line 52
(isset($context["typeOneDifferences"]) || array_key_exists("typeOneDifferences", $context) ? $context["typeOneDifferences"] : (function () { throw new RuntimeError('Variable "typeOneDifferences" does not exist.', 52, $this->source); })())]));
                // line 54
                yield "                            </div>
                        ";
            }
            // line 56
            yield "                        ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 57
        yield "
                        ";
        // line 58
        yield from $this->load("@MauticCore/Components/tile.html.twig", 58)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "onclick" =>         // line 60
(isset($context["typeOneOnClick"]) || array_key_exists("typeOneOnClick", $context) ? $context["typeOneOnClick"] : (function () { throw new RuntimeError('Variable "typeOneOnClick" does not exist.', 60, $this->source); })()), "content" =>         // line 61
(isset($context["typeOneContent"]) || array_key_exists("typeOneContent", $context) ? $context["typeOneContent"] : (function () { throw new RuntimeError('Variable "typeOneContent" does not exist.', 61, $this->source); })()), "icon" => ((        // line 62
array_key_exists("typeOneIconClass", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["typeOneIconClass"]) || array_key_exists("typeOneIconClass", $context) ? $context["typeOneIconClass"] : (function () { throw new RuntimeError('Variable "typeOneIconClass" does not exist.', 62, $this->source); })()), "")) : (""))]));
        // line 64
        yield "                    </div>
                    <div class=\"col-md-6\">
                        ";
        // line 66
        $context["typeTwoContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 67
            yield "                        <h3 class=\"mb-48\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["typeTwoHeader"]) || array_key_exists("typeTwoHeader", $context) ? $context["typeTwoHeader"] : (function () { throw new RuntimeError('Variable "typeTwoHeader" does not exist.', 67, $this->source); })())), "html", null, true);
            yield "</h3>
                        ";
            // line 68
            if ((array_key_exists("typeTwoPictogram", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeTwoPictogram"]) || array_key_exists("typeTwoPictogram", $context) ? $context["typeTwoPictogram"] : (function () { throw new RuntimeError('Variable "typeTwoPictogram" does not exist.', 68, $this->source); })())))) {
                // line 69
                yield "                        <div class=\"mb-md\">
                            ";
                // line 70
                yield from $this->load("@MauticCore/Components/pictogram.html.twig", 70)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" =>                 // line 71
(isset($context["typeTwoPictogram"]) || array_key_exists("typeTwoPictogram", $context) ? $context["typeTwoPictogram"] : (function () { throw new RuntimeError('Variable "typeTwoPictogram" does not exist.', 71, $this->source); })()), "size" => "64", "color" => "var(--icon-interactive)"]));
                // line 75
                yield "                        </div>
                        ";
            }
            // line 77
            yield "                        ";
            if ((array_key_exists("typeTwoDescription", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeTwoDescription"]) || array_key_exists("typeTwoDescription", $context) ? $context["typeTwoDescription"] : (function () { throw new RuntimeError('Variable "typeTwoDescription" does not exist.', 77, $this->source); })())))) {
                // line 78
                yield "                            <div class=\"mb-md\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["typeTwoDescription"]) || array_key_exists("typeTwoDescription", $context) ? $context["typeTwoDescription"] : (function () { throw new RuntimeError('Variable "typeTwoDescription" does not exist.', 78, $this->source); })())), "html", null, true);
                yield "</div>
                        ";
            }
            // line 80
            yield "
                        ";
            // line 81
            if ((array_key_exists("typeTwoTag", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeTwoTag"]) || array_key_exists("typeTwoTag", $context) ? $context["typeTwoTag"] : (function () { throw new RuntimeError('Variable "typeTwoTag" does not exist.', 81, $this->source); })())))) {
                // line 82
                yield "                            ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 82)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" =>                 // line 84
(isset($context["typeTwoTag"]) || array_key_exists("typeTwoTag", $context) ? $context["typeTwoTag"] : (function () { throw new RuntimeError('Variable "typeTwoTag" does not exist.', 84, $this->source); })()), "color" => "brand"]]]));
                // line 88
                yield "                        ";
            }
            // line 89
            yield "
                        ";
            // line 90
            if ((array_key_exists("typeTwoDifferences", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["typeTwoDifferences"]) || array_key_exists("typeTwoDifferences", $context) ? $context["typeTwoDifferences"] : (function () { throw new RuntimeError('Variable "typeTwoDifferences" does not exist.', 90, $this->source); })())))) {
                // line 91
                yield "                            <div class=\"layer-two mt-sm text-secondary\">
                                ";
                // line 92
                yield from $this->load("@MauticCore/Components/list--styled.html.twig", 92)->unwrap()->yield(CoreExtension::merge($context, ["type" => "unordered", "style" => "none", "items" =>                 // line 95
(isset($context["typeTwoDifferences"]) || array_key_exists("typeTwoDifferences", $context) ? $context["typeTwoDifferences"] : (function () { throw new RuntimeError('Variable "typeTwoDifferences" does not exist.', 95, $this->source); })())]));
                // line 97
                yield "                            </div>
                        ";
            }
            // line 99
            yield "                        ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 100
        yield "
                        ";
        // line 101
        yield from $this->load("@MauticCore/Components/tile.html.twig", 101)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "onclick" =>         // line 103
(isset($context["typeTwoOnClick"]) || array_key_exists("typeTwoOnClick", $context) ? $context["typeTwoOnClick"] : (function () { throw new RuntimeError('Variable "typeTwoOnClick" does not exist.', 103, $this->source); })()), "content" =>         // line 104
(isset($context["typeTwoContent"]) || array_key_exists("typeTwoContent", $context) ? $context["typeTwoContent"] : (function () { throw new RuntimeError('Variable "typeTwoContent" does not exist.', 104, $this->source); })()), "icon" => ((        // line 105
array_key_exists("typeTwoIconClass", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["typeTwoIconClass"]) || array_key_exists("typeTwoIconClass", $context) ? $context["typeTwoIconClass"] : (function () { throw new RuntimeError('Variable "typeTwoIconClass" does not exist.', 105, $this->source); })()), "")) : (""))]));
        // line 107
        yield "                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Helper/form_selecttype.html.twig";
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
        return array (  232 => 107,  230 => 105,  229 => 104,  228 => 103,  227 => 101,  224 => 100,  220 => 99,  216 => 97,  214 => 95,  213 => 92,  210 => 91,  208 => 90,  205 => 89,  202 => 88,  200 => 84,  198 => 82,  196 => 81,  193 => 80,  187 => 78,  184 => 77,  180 => 75,  178 => 71,  177 => 70,  174 => 69,  172 => 68,  167 => 67,  165 => 66,  161 => 64,  159 => 62,  158 => 61,  157 => 60,  156 => 58,  153 => 57,  149 => 56,  145 => 54,  143 => 52,  142 => 49,  139 => 48,  137 => 47,  133 => 45,  130 => 44,  128 => 40,  126 => 38,  124 => 37,  121 => 36,  115 => 34,  112 => 33,  108 => 31,  106 => 27,  105 => 26,  102 => 25,  100 => 24,  95 => 23,  93 => 22,  83 => 15,  75 => 12,  68 => 8,  63 => 6,  60 => 5,  49 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Helper/form_selecttype.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Helper/form_selecttype.html.twig");
    }
}
