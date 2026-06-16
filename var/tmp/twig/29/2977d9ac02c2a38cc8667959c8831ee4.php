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

/* @MauticForm/Builder/_field_wrapper.html.twig */
class __TwigTemplate_f0dc7c7acb20e5217abef0be0fcc5855 extends Template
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
        // line 17
        $context["inBuilder"] = ((array_key_exists("inBuilder", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["inBuilder"]) || array_key_exists("inBuilder", $context) ? $context["inBuilder"] : (function () { throw new RuntimeError('Variable "inBuilder" does not exist.', 17, $this->source); })()), false)) : (false));
        // line 18
        $context["fieldWidthClass"] = "";
        // line 19
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "fieldWidth", [], "any", true, true, false, 19) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 19, $this->source); })()), "fieldWidth", [], "any", false, false, false, 19)))) {
            // line 20
            yield "    ";
            $context["fieldWidthClass"] = (("mauticform-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 20, $this->source); })()), "fieldWidth", [], "any", false, false, false, 20)) . "-width");
        }
        // line 22
        yield "<div class=\"form-field-wrapper\" data-sortable-id=\"mauticform_";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 22, $this->source); })()), "id", [], "any", false, false, false, 22), "html", null, true);
        yield "\">
    <div class=\"";
        // line 23
        if (( !array_key_exists("isConditional", $context) || (array_key_exists("isConditional", $context) && (false == (isset($context["isConditional"]) || array_key_exists("isConditional", $context) ? $context["isConditional"] : (function () { throw new RuntimeError('Variable "isConditional" does not exist.', 23, $this->source); })()))))) {
            yield "panel mt-40";
        } else {
            yield "panel2 tile ml-sm mt-sm";
        }
        yield " mb-0\">
            ";
        // line 24
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticForm/Builder/_actions.html.twig", ["id" => CoreExtension::getAttribute($this->env, $this->source,         // line 25
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 25, $this->source); })()), "id", [], "any", false, false, false, 25), "formId" =>         // line 26
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 26, $this->source); })()), "formName" => "", "disallowDelete" => ("button" == CoreExtension::getAttribute($this->env, $this->source,         // line 28
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 28, $this->source); })()), "type", [], "any", false, false, false, 28))], false);
        // line 29
        yield "
            <div class=\"row ml-0 mr-0\">
                ";
        // line 32
        yield "                <!-- start: \"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 32, $this->source); })()), "html", null, true);
        yield "\" -->";
        // line 33
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 33, $this->source); })()), ["field" =>         // line 34
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 34, $this->source); })()), "inForm" => true, "id" => CoreExtension::getAttribute($this->env, $this->source,         // line 36
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 36, $this->source); })()), "id", [], "any", false, false, false, 36), "formId" =>         // line 37
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 37, $this->source); })()), "mappedFields" =>         // line 38
(isset($context["mappedFields"]) || array_key_exists("mappedFields", $context) ? $context["mappedFields"] : (function () { throw new RuntimeError('Variable "mappedFields" does not exist.', 38, $this->source); })()), "inBuilder" =>         // line 39
(isset($context["inBuilder"]) || array_key_exists("inBuilder", $context) ? $context["inBuilder"] : (function () { throw new RuntimeError('Variable "inBuilder" does not exist.', 39, $this->source); })())], false);
        // line 41
        yield "<!-- end: \"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 41, $this->source); })()), "html", null, true);
        yield "\" -->
            </div>

            ";
        // line 44
        if ((($tmp = (!Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "conditions", [], "any", true, true, false, 44)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 44, $this->source); })()), "conditions", [], "any", false, false, false, 44), null)) : (null))))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "            <div class=\"mr-sm ml-sm\">
                ";
            // line 46
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "conditions", [], "any", false, true, false, 46), "expr", [], "any", true, true, false, 46) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 46, $this->source); })()), "conditions", [], "any", false, false, false, 46), "expr", [], "any", false, false, false, 46)))) {
                // line 47
                yield "                    <span class=\"inline-spacer\">
                    <span style=\"text-transform: none\">";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.form.condition.show.on"), "html", null, true);
                yield "</span>
                    <strong>";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["formFields"]) || array_key_exists("formFields", $context) ? $context["formFields"] : (function () { throw new RuntimeError('Variable "formFields" does not exist.', 49, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 49, $this->source); })()), "parent", [], "array", false, false, false, 49), [], "array", false, false, false, 49), "label", [], "array", false, false, false, 49), "html", null, true);
                yield "</strong>
                    <span style=\"text-transform: none\">
                        ";
                // line 51
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.core.operator." . Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 51, $this->source); })()), "conditions", [], "array", false, false, false, 51), "expr", [], "array", false, false, false, 51)))), "html", null, true);
                yield "
                        ";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.form.condition.select.value"), "html", null, true);
                yield "
                    </span>
                    <strong>
                        ";
                // line 55
                if ((("in" === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 55, $this->source); })()), "conditions", [], "any", false, false, false, 55), "expr", [], "any", false, false, false, 55)) && ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 55, $this->source); })()), "conditions", [], "any", false, false, false, 55), "any", [], "any", false, false, false, 55)) &&  !(0 === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 55, $this->source); })()), "conditions", [], "any", false, false, false, 55), "any", [], "any", false, false, false, 55))))) {
                    // line 56
                    yield "                            *
                        ";
                } else {
                    // line 58
                    yield "                            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 58, $this->source); })()), "conditions", [], "any", false, false, false, 58), "values", [], "any", false, false, false, 58), ", "), "html", null, true);
                    yield "
                        ";
                }
                // line 60
                yield "                    </strong>
                    </span>
                    <br>
                ";
            }
            // line 64
            yield "
            </div>
            ";
        }
        // line 67
        yield "


            ";
        // line 70
        if (((( !array_key_exists("isConditional", $context) || (array_key_exists("isConditional", $context) && ((isset($context["isConditional"]) || array_key_exists("isConditional", $context) ? $context["isConditional"] : (function () { throw new RuntimeError('Variable "isConditional" does not exist.', 70, $this->source); })()) === false))) && array_key_exists("fields", $context)) && CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 70, $this->source); })()), "type", [], "any", false, false, false, 70), Mautic\FormBundle\Enum\ConditionalFieldEnum::getConditionalFieldTypes()))) {
            // line 71
            yield "                <div class=\"row ml-15 mr-0 pb-15\">
                    <div class=\"pull-left mt-15\">
                    <a class=\"add-new-conditional-field\" href=\"\"><i class=\"ri-add-line\"></i> ";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.component.fields.conditional"), "html", null, true);
            yield "</a>
                    </div>
                    <div class=\"mt-10 col-sm-4 col-xs-12\" style=\"display:none\">
                        <select class=\"chosen form-builder-new-component\" data-placeholder=\"";
            // line 76
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.component.fields"), "html", null, true);
            yield "\">
                            <option value=\"\"></option>
                            ";
            // line 78
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 78, $this->source); })()));
            foreach ($context['_seq'] as $context["conditionalField"] => $context["conditionalFieldType"]) {
                // line 79
                yield "                                ";
                if (!CoreExtension::inFilter($context["conditionalFieldType"], (isset($context["viewOnlyFields"]) || array_key_exists("viewOnlyFields", $context) ? $context["viewOnlyFields"] : (function () { throw new RuntimeError('Variable "viewOnlyFields" does not exist.', 79, $this->source); })()))) {
                    // line 80
                    yield "                                    <option data-toggle=\"ajaxmodal\"
                                            data-target=\"#formComponentModal\"
                                            data-href=\"";
                    // line 82
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_formfield_action", ["objectAction" => "new", "type" => $context["conditionalFieldType"], "tmpl" => "field", "formId" => (isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 82, $this->source); })()), "inBuilder" => (isset($context["inBuilder"]) || array_key_exists("inBuilder", $context) ? $context["inBuilder"] : (function () { throw new RuntimeError('Variable "inBuilder" does not exist.', 82, $this->source); })()), "parent" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 82, $this->source); })()), "id", [], "any", false, false, false, 82)]), "html", null, true);
                    yield "\">
                                    ";
                    // line 83
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["conditionalField"], "html", null, true);
                    yield "
                                    </option>
                                ";
                }
                // line 86
                yield "                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['conditionalField'], $context['conditionalFieldType'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 87
            yield "                        </select>
                    </div>
                </div>
            ";
        }
        // line 91
        yield "
            ";
        // line 92
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["formFields"]) || array_key_exists("formFields", $context) ? $context["formFields"] : (function () { throw new RuntimeError('Variable "formFields" does not exist.', 92, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["field2"]) {
            // line 93
            yield "                ";
            if (( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["field2"], "parent", [], "any", false, false, false, 93)) && (CoreExtension::getAttribute($this->env, $this->source, $context["field2"], "parent", [], "any", false, false, false, 93) == CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 93, $this->source); })()), "id", [], "any", false, false, false, 93)))) {
                // line 94
                yield "                ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["field2"], "isCustom", [], "any", true, true, false, 94) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["field2"], "isCustom", [], "any", false, false, false, 94)))) {
                    // line 95
                    yield "                    ";
                    $context["params"] = CoreExtension::getAttribute($this->env, $this->source, $context["field2"], "customParameters", [], "any", false, false, false, 95);
                    // line 96
                    yield "                    ";
                    $context["template"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["params"]) || array_key_exists("params", $context) ? $context["params"] : (function () { throw new RuntimeError('Variable "params" does not exist.', 96, $this->source); })()), "template", [], "any", false, false, false, 96);
                    // line 97
                    yield "                ";
                } else {
                    // line 98
                    yield "                    ";
                    $context["template"] = (("@MauticForm/Field/" . CoreExtension::getAttribute($this->env, $this->source, $context["field2"], "type", [], "any", false, false, false, 98)) . ".html.twig");
                    // line 99
                    yield "                ";
                }
                // line 100
                yield "                ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticForm/Builder/_field_wrapper.html.twig", ["isConditional" => true, "template" =>                 // line 102
(isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 102, $this->source); })()), "field" =>                 // line 103
$context["field2"], "viewOnlyFields" =>                 // line 104
(isset($context["viewOnlyFields"]) || array_key_exists("viewOnlyFields", $context) ? $context["viewOnlyFields"] : (function () { throw new RuntimeError('Variable "viewOnlyFields" does not exist.', 104, $this->source); })()), "inForm" => true, "id" => CoreExtension::getAttribute($this->env, $this->source,                 // line 106
$context["field2"], "id", [], "any", false, false, false, 106), "formId" =>                 // line 107
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 107, $this->source); })()), "mappedFields" =>                 // line 108
(isset($context["mappedFields"]) || array_key_exists("mappedFields", $context) ? $context["mappedFields"] : (function () { throw new RuntimeError('Variable "mappedFields" does not exist.', 108, $this->source); })()), "inBuilder" =>                 // line 109
(isset($context["inBuilder"]) || array_key_exists("inBuilder", $context) ? $context["inBuilder"] : (function () { throw new RuntimeError('Variable "inBuilder" does not exist.', 109, $this->source); })()), "fields" =>                 // line 110
(isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 110, $this->source); })()), "formFields" =>                 // line 111
(isset($context["formFields"]) || array_key_exists("formFields", $context) ? $context["formFields"] : (function () { throw new RuntimeError('Variable "formFields" does not exist.', 111, $this->source); })())]);
                // line 112
                yield "
                ";
            }
            // line 114
            yield "            ";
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
        unset($context['_seq'], $context['_key'], $context['field2'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 115
        yield "    </div>

    ";
        // line 117
        yield from $this->load("@MauticForm/Builder/_labels.html.twig", 117)->unwrap()->yield(CoreExtension::merge($context, ["isConditional" => ((        // line 118
array_key_exists("isConditional", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["isConditional"]) || array_key_exists("isConditional", $context) ? $context["isConditional"] : (function () { throw new RuntimeError('Variable "isConditional" does not exist.', 118, $this->source); })()), false)) : (false))]));
        // line 120
        yield "
</div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticForm/Builder/_field_wrapper.html.twig";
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
        return array (  277 => 120,  275 => 118,  274 => 117,  270 => 115,  256 => 114,  252 => 112,  250 => 111,  249 => 110,  248 => 109,  247 => 108,  246 => 107,  245 => 106,  244 => 104,  243 => 103,  242 => 102,  240 => 100,  237 => 99,  234 => 98,  231 => 97,  228 => 96,  225 => 95,  222 => 94,  219 => 93,  202 => 92,  199 => 91,  193 => 87,  187 => 86,  181 => 83,  177 => 82,  173 => 80,  170 => 79,  166 => 78,  161 => 76,  155 => 73,  151 => 71,  149 => 70,  144 => 67,  139 => 64,  133 => 60,  127 => 58,  123 => 56,  121 => 55,  115 => 52,  111 => 51,  106 => 49,  102 => 48,  99 => 47,  97 => 46,  94 => 45,  92 => 44,  85 => 41,  83 => 39,  82 => 38,  81 => 37,  80 => 36,  79 => 34,  78 => 33,  74 => 32,  70 => 29,  68 => 28,  67 => 26,  66 => 25,  65 => 24,  57 => 23,  52 => 22,  48 => 20,  46 => 19,  44 => 18,  42 => 17,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Builder/_field_wrapper.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Builder/_field_wrapper.html.twig");
    }
}
