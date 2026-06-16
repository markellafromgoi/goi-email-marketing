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

/* @MauticForm/Builder/field.html.twig */
class __TwigTemplate_3ed9af46b7b9d07e32cc9c85193834c2 extends Template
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
        // line 18
        yield "
";
        // line 19
        $context["template"] = "<div class=\"col-md-6\">{content}</div>";
        // line 20
        $context["properties"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "properties", [], "any", true, true, false, 20)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "properties", [], "any", false, false, false, 20), [])) : ([]));
        // line 21
        $context["validation"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "validation", [], "any", true, true, false, 21)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "validation", [], "any", false, false, false, 21)) : (null));
        // line 22
        yield "
";
        // line 23
        $context["showAttributes"] = ((((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "labelAttributes", [], "any", true, true, false, 23) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "inputAttributes", [], "any", true, true, false, 23)) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "containerAttributes", [], "any", true, true, false, 23)) || CoreExtension::getAttribute($this->env, $this->source, ($context["properties"] ?? null), "labelAttributes", [], "any", true, true, false, 23)) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "alias", [], "any", true, true, false, 23));
        // line 24
        $context["showBehavior"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "showWhenValueExists", [], "any", true, true, false, 24) || CoreExtension::getAttribute($this->env, $this->source, ($context["properties"] ?? null), "showWhenValueExists", [], "any", true, true, false, 24));
        // line 25
        $context["showConditions"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "parent", [], "any", true, true, false, 25)) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 25, $this->source); })()), "parent", [], "any", false, false, false, 25), "vars", [], "any", false, false, false, 25), "value", [], "any", false, false, false, 25)) : (null));
        // line 26
        yield "
";
        // line 27
        $context["placeholder"] = "";
        // line 28
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["properties"] ?? null), "placeholder", [], "any", true, true, false, 28)) {
            // line 29
            yield "    ";
            $context["placeholder"] = $this->getTemplateForMacro("macro_row_if_exists", $context, 29, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["properties"]) || array_key_exists("properties", $context) ? $context["properties"] : (function () { throw new RuntimeError('Variable "properties" does not exist.', 29, $this->source); })()), "placeholder"]);
            // line 30
            yield "    ";
            CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["properties"]) || array_key_exists("properties", $context) ? $context["properties"] : (function () { throw new RuntimeError('Variable "properties" does not exist.', 30, $this->source); })()), "placeholder", [], "any", false, false, false, 30), "setRendered", [], "method", false, false, false, 30);
            // line 31
            yield "    ";
            CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "properties", [], "any", false, false, false, 31), "placeholder", [], "any", false, false, false, 31), "setRendered", [], "method", false, false, false, 31);
        }
        // line 33
        yield "
";
        // line 34
        $context["customAttributes"] = "";
        // line 35
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["properties"] ?? null), "labelAttributes", [], "any", true, true, false, 35)) {
            // line 36
            yield "    ";
            $context["customAttributes"] = $this->getTemplateForMacro("macro_row_if_exists", $context, 36, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["properties"]) || array_key_exists("properties", $context) ? $context["properties"] : (function () { throw new RuntimeError('Variable "properties" does not exist.', 36, $this->source); })()), "labelAttributes"]);
            // line 37
            yield "    ";
            CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["properties"]) || array_key_exists("properties", $context) ? $context["properties"] : (function () { throw new RuntimeError('Variable "properties" does not exist.', 37, $this->source); })()), "labelAttributes", [], "any", false, false, false, 37), "setRendered", [], "method", false, false, false, 37);
            // line 38
            yield "    ";
            CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 38, $this->source); })()), "properties", [], "any", false, false, false, 38), "labelAttributes", [], "any", false, false, false, 38), "setRendered", [], "method", false, false, false, 38);
        }
        // line 40
        yield "
";
        // line 41
        $context["showProperties"] = false;
        // line 42
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "properties", [], "any", true, true, false, 42) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), "properties", [], "any", false, false, false, 42)) > 0))) {
            // line 43
            yield "    ";
            // line 44
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 44, $this->source); })()), "properties", [], "any", false, false, false, 44));
            foreach ($context['_seq'] as $context["_key"] => $context["property"]) {
                // line 45
                yield "        ";
                if ((("hidden" != CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["property"], "vars", [], "any", false, false, false, 45), "block_prefixes", [], "any", false, false, false, 45), 1, [], "array", false, false, false, 45)) && (false === CoreExtension::getAttribute($this->env, $this->source, $context["property"], "isRendered", [], "any", false, false, false, 45)))) {
                    // line 46
                    yield "            ";
                    $context["showProperties"] = true;
                    // line 47
                    yield "        ";
                }
                // line 48
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['property'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 50
        yield "
";
        // line 52
        $context["generalTabError"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "label", [], "any", true, true, false, 52) && $this->extensions['Mautic\CoreBundle\Twig\Extension\FormExtension']->containsErrors(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 52, $this->source); })()), "label", [], "any", false, false, false, 52)));
        // line 53
        $context["propertiesTabError"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "properties", [], "any", true, true, false, 53) && $this->extensions['Mautic\CoreBundle\Twig\Extension\FormExtension']->containsErrors(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 53, $this->source); })()), "properties", [], "any", false, false, false, 53)));
        // line 54
        $context["conditionsTabError"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "conditions", [], "any", true, true, false, 54) && $this->extensions['Mautic\CoreBundle\Twig\Extension\FormExtension']->containsErrors(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 54, $this->source); })()), "conditions", [], "any", false, false, false, 54)));
        // line 55
        yield "

<div class=\"bundle-form\">
    <div class=\"bundle-form-header\">
        <h3 class=\"mb-lg\">";
        // line 59
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["fieldHeader"]) || array_key_exists("fieldHeader", $context) ? $context["fieldHeader"] : (function () { throw new RuntimeError('Variable "fieldHeader" does not exist.', 59, $this->source); })()), "html", null, true);
        yield "</h3>
    </div>

    ";
        // line 62
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 62, $this->source); })()), 'form_start');
        yield "

    <div role=\"tabpanel\">
        <ul class=\"nav nav-tabs nav-tabs-contained\" role=\"tablist\">
            <li role=\"presentation\" class=\"active\">
                <a class=\"";
        // line 67
        if ((($tmp = (isset($context["generalTabError"]) || array_key_exists("generalTabError", $context) ? $context["generalTabError"] : (function () { throw new RuntimeError('Variable "generalTabError" does not exist.', 67, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "text-danger";
        }
        yield "\" href=\"#general\" aria-controls=\"general\" role=\"tab\" data-toggle=\"tab\">
                    ";
        // line 68
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.section.general"), "html", null, true);
        yield "
                    ";
        // line 69
        if ((($tmp = (isset($context["generalTabError"]) || array_key_exists("generalTabError", $context) ? $context["generalTabError"] : (function () { throw new RuntimeError('Variable "generalTabError" does not exist.', 69, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 70
            yield "                        <i class=\"ri-alert-line\"></i>
                    ";
        }
        // line 72
        yield "                </a>
            </li>

            ";
        // line 75
        if ((($tmp = (isset($context["showConditions"]) || array_key_exists("showConditions", $context) ? $context["showConditions"] : (function () { throw new RuntimeError('Variable "showConditions" does not exist.', 75, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 76
            yield "                <li role=\"presentation\">
                    <a class=\"";
            // line 77
            if ((($tmp = (isset($context["conditionsTabError"]) || array_key_exists("conditionsTabError", $context) ? $context["conditionsTabError"] : (function () { throw new RuntimeError('Variable "conditionsTabError" does not exist.', 77, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "text-danger";
            }
            yield "\" href=\"#conditions\" aria-controls=\"conditions\" role=\"tab\" data-toggle=\"tab\">
                        ";
            // line 78
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.form.condition"), "html", null, true);
            yield "
                        ";
            // line 79
            if ((($tmp = (isset($context["conditionsTabError"]) || array_key_exists("conditionsTabError", $context) ? $context["conditionsTabError"] : (function () { throw new RuntimeError('Variable "conditionsTabError" does not exist.', 79, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 80
                yield "                            <i class=\"ri-alert-line\"></i>
                        ";
            }
            // line 82
            yield "                    </a>
                </li>
            ";
        }
        // line 85
        yield "
            ";
        // line 86
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "mappedField", [], "any", true, true, false, 86)) {
            // line 87
            yield "              <li role=\"presentation\">
                  <a href=\"#mappedfields\" aria-controls=\"mappedfields\" role=\"tab\" data-toggle=\"tab\">
                      ";
            // line 89
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.section.mappedfield"), "html", null, true);
            yield "
                  </a>
              </li>
            ";
        }
        // line 93
        yield "
            ";
        // line 94
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "isRequired", [], "any", true, true, false, 94)) {
            // line 95
            yield "              <li role=\"presentation\">
                  <a href=\"#required\" aria-controls=\"required\" role=\"tab\" data-toggle=\"tab\">
                      ";
            // line 97
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.section.validation"), "html", null, true);
            yield "
                  </a>
              </li>
            ";
        }
        // line 101
        yield "
            ";
        // line 102
        if ((($tmp = (isset($context["showProperties"]) || array_key_exists("showProperties", $context) ? $context["showProperties"] : (function () { throw new RuntimeError('Variable "showProperties" does not exist.', 102, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 103
            yield "              <li role=\"presentation\">
                  <a class=\"";
            // line 104
            if ((($tmp = (isset($context["propertiesTabError"]) || array_key_exists("propertiesTabError", $context) ? $context["propertiesTabError"] : (function () { throw new RuntimeError('Variable "propertiesTabError" does not exist.', 104, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "text-danger";
            }
            yield "\" href=\"#properties\" aria-controls=\"properties\" role=\"tab\" data-toggle=\"tab\">
                      ";
            // line 105
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.section.properties"), "html", null, true);
            yield "
                      ";
            // line 106
            if ((($tmp = (isset($context["propertiesTabError"]) || array_key_exists("propertiesTabError", $context) ? $context["propertiesTabError"] : (function () { throw new RuntimeError('Variable "propertiesTabError" does not exist.', 106, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 107
                yield "                          <i class=\"ri-alert-line\"></i>
                      ";
            }
            // line 109
            yield "                  </a>
              </li>
            ";
        }
        // line 112
        yield "
            ";
        // line 113
        if ((($tmp = (isset($context["showAttributes"]) || array_key_exists("showAttributes", $context) ? $context["showAttributes"] : (function () { throw new RuntimeError('Variable "showAttributes" does not exist.', 113, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 114
            yield "              <li role=\"presentation\">
                  <a href=\"#attributes\" aria-controls=\"attributes\" role=\"tab\" data-toggle=\"tab\">
                      ";
            // line 116
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.section.attributes"), "html", null, true);
            yield "
                  </a>
              </li>
            ";
        }
        // line 120
        yield "
            ";
        // line 121
        if ((($tmp = (isset($context["showBehavior"]) || array_key_exists("showBehavior", $context) ? $context["showBehavior"] : (function () { throw new RuntimeError('Variable "showBehavior" does not exist.', 121, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 122
            yield "              <li role=\"progressive-profiling\">
                  <a href=\"#progressive-profiling\" aria-controls=\"progressive-profiling\" role=\"tab\" data-toggle=\"tab\">
                      ";
            // line 124
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.section.progressive.profiling"), "html", null, true);
            yield "
                  </a>
              </li>
            ";
        }
        // line 128
        yield "        </ul>

        <!-- Tab panes -->
        <div class=\"tab-content pa-lg\">
            <div role=\"tabpanel\" class=\"tab-pane active\" id=\"general\">
                <div class=\"row\">
                    ";
        // line 134
        yield $this->getTemplateForMacro("macro_row_if_exists", $context, 134, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 134, $this->source); })()), "label"]);
        yield "
                    ";
        // line 135
        yield $this->getTemplateForMacro("macro_row_if_exists", $context, 135, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 135, $this->source); })()), "showLabel"]);
        yield "
                    ";
        // line 136
        yield $this->getTemplateForMacro("macro_row_if_exists", $context, 136, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 136, $this->source); })()), "saveResult"]);
        yield "
                    ";
        // line 137
        yield $this->getTemplateForMacro("macro_row_if_exists", $context, 137, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 137, $this->source); })()), "defaultValue"]);
        yield "
                    ";
        // line 138
        yield $this->getTemplateForMacro("macro_row_if_exists", $context, 138, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 138, $this->source); })()), "helpMessage"]);
        yield "
                    ";
        // line 139
        yield $this->getTemplateForMacro("macro_row_if_exists", $context, 139, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 139, $this->source); })()), "fieldWidth"]);
        yield "
                    ";
        // line 140
        yield (isset($context["placeholder"]) || array_key_exists("placeholder", $context) ? $context["placeholder"] : (function () { throw new RuntimeError('Variable "placeholder" does not exist.', 140, $this->source); })());
        yield "
                </div>
            </div>

            ";
        // line 144
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "mappedField", [], "any", true, true, false, 144)) {
            // line 145
            yield "              <div role=\"tabpanel\" class=\"tab-pane\" id=\"mappedfields\">
                  <div class=\"row\">
                      ";
            // line 147
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 147, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 147, $this->source); })()), "mappedObject"]);
            yield "
                      ";
            // line 148
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 148, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 148, $this->source); })()), "mappedField"]);
            yield "
                  </div>
              </div>
            ";
        }
        // line 152
        yield "
            ";
        // line 153
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "isRequired", [], "any", true, true, false, 153)) {
            // line 154
            yield "              <div role=\"tabpanel\" class=\"tab-pane\" id=\"required\">
                      <div class=\"row\">";
            // line 156
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "isRequired", [], "any", true, true, false, 156)) {
                yield "<div class=\"col-md-4\">";
                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 156, $this->source); })()), "isRequired", [], "any", false, false, false, 156), 'row');
                yield "</div>";
            }
            // line 157
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "validationMessage", [], "any", true, true, false, 157)) {
                yield "<div class=\"col-md-8\">";
                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 157, $this->source); })()), "validationMessage", [], "any", false, false, false, 157), 'row');
                yield "</div>";
            }
            // line 158
            yield "                      </div>
                      ";
            // line 159
            if ((($tmp = (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 159, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 160
                yield "                        <div class=\"row\">
                          ";
                // line 161
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["validation"] ?? null), "minimum", [], "any", true, true, false, 161)) {
                    // line 162
                    yield "                            <div class=\"col-md-4\">";
                    yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 162, $this->source); })()), "minimum", [], "any", false, false, false, 162), 'row');
                    yield "</div>
                          ";
                }
                // line 164
                yield "                          ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["validation"] ?? null), "min_message", [], "any", true, true, false, 164)) {
                    // line 165
                    yield "                            <div class=\"col-md-8\">";
                    yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 165, $this->source); })()), "min_message", [], "any", false, false, false, 165), 'row');
                    yield "</div>
                          ";
                }
                // line 167
                yield "                        </div>
                        <div class=\"row\">
                          ";
                // line 169
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["validation"] ?? null), "maximum", [], "any", true, true, false, 169)) {
                    // line 170
                    yield "                            <div class=\"col-md-4\">";
                    yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 170, $this->source); })()), "maximum", [], "any", false, false, false, 170), 'row');
                    yield "</div>
                          ";
                }
                // line 172
                yield "                          ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["validation"] ?? null), "max_message", [], "any", true, true, false, 172)) {
                    // line 173
                    yield "                            <div class=\"col-md-8\">";
                    yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 173, $this->source); })()), "max_message", [], "any", false, false, false, 173), 'row');
                    yield "</div>
                          ";
                }
                // line 175
                yield "                        </div>
                        <div class=\"row\">
                            ";
                // line 177
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 177, $this->source); })()));
                foreach ($context['_seq'] as $context["name"] => $context["property"]) {
                    // line 178
                    yield "                                ";
                    if (((CoreExtension::getAttribute($this->env, $this->source, ($context["validation"] ?? null), $context["name"], [], "array", true, true, false, 178) &&  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 178, $this->source); })()), $context["name"], [], "array", false, false, false, 178), "isRendered", [], "any", false, false, false, 178)) && ("labelAttributes" != $context["name"]))) {
                        // line 179
                        yield "                                  ";
                        if (("hiddin" == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 179, $this->source); })()), $context["name"], [], "array", false, false, false, 179), "vars", [], "any", false, false, false, 179), "block_prefixes", [], "any", false, false, false, 179), 1, [], "array", false, false, false, 179))) {
                            // line 180
                            yield "                                      ";
                            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 180, $this->source); })()), $context["name"], [], "array", false, false, false, 180), 'row');
                            yield "
                                  ";
                        } else {
                            // line 182
                            yield "                                      ";
                            $context["col"] = 8;
                            // line 183
                            yield "                                      ";
                            if (("chocie" == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 183, $this->source); })()), $context["name"], [], "array", false, false, false, 183), "vars", [], "any", false, false, false, 183), "block_prefixes", [], "any", false, false, false, 183), 1, [], "array", false, false, false, 183))) {
                                // line 184
                                yield "                                          ";
                                $context["col"] = 4;
                                // line 185
                                yield "                                      ";
                            }
                            // line 186
                            yield "                                      <div class=\"col-md-";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["col"]) || array_key_exists("col", $context) ? $context["col"] : (function () { throw new RuntimeError('Variable "col" does not exist.', 186, $this->source); })()), "html", null, true);
                            yield "\">
                                          ";
                            // line 187
                            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["validation"]) || array_key_exists("validation", $context) ? $context["validation"] : (function () { throw new RuntimeError('Variable "validation" does not exist.', 187, $this->source); })()), $context["name"], [], "array", false, false, false, 187), 'row');
                            yield "
                                      </div>
                                  ";
                        }
                        // line 190
                        yield "                                ";
                    }
                    // line 191
                    yield "                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['name'], $context['property'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 192
                yield "                        </div>
                      ";
            }
            // line 194
            yield "              </div>
            ";
        }
        // line 196
        yield "
            ";
        // line 197
        if ((($tmp = (isset($context["showProperties"]) || array_key_exists("showProperties", $context) ? $context["showProperties"] : (function () { throw new RuntimeError('Variable "showProperties" does not exist.', 197, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 198
            yield "              <div role=\"tabpanel\" class=\"tab-pane\" id=\"properties\">
                  ";
            // line 199
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 199, $this->source); })()), "properties", [], "any", false, false, false, 199), 'errors');
            yield "
                  ";
            // line 200
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "properties", [], "any", false, true, false, 200), "syncList", [], "any", true, true, false, 200)) {
                // line 201
                yield "                      <div class=\"row\">
                          <div class=\"col-md-12\">
                              ";
                // line 203
                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 203, $this->source); })()), "properties", [], "any", false, false, false, 203), "syncList", [], "any", false, false, false, 203), 'row');
                yield "
                          </div>
                      </div>
                  ";
            }
            // line 207
            yield "                  ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "properties", [], "any", false, true, false, 207), "list", [], "any", true, true, false, 207)) {
                // line 208
                yield "                    <div class=\"row\">
                        <div class=\"col-md-12\">
                            ";
                // line 210
                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 210, $this->source); })()), "properties", [], "any", false, false, false, 210), "list", [], "any", false, false, false, 210), 'row');
                yield "
                        </div>
                    </div>
                  ";
            }
            // line 214
            yield "                  ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "properties", [], "any", false, true, false, 214), "optionlist", [], "any", true, true, false, 214)) {
                // line 215
                yield "                      <div class=\"row\">
                          <div class=\"col-md-12\">
                              ";
                // line 217
                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 217, $this->source); })()), "properties", [], "any", false, false, false, 217), "optionlist", [], "any", false, false, false, 217), 'row');
                yield "
                          </div>
                      </div>
                  ";
            }
            // line 221
            yield "                  <div class=\"row\">
                      ";
            // line 222
            $context["i"] = 0;
            // line 223
            yield "                      ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["properties"]) || array_key_exists("properties", $context) ? $context["properties"] : (function () { throw new RuntimeError('Variable "properties" does not exist.', 223, $this->source); })()));
            foreach ($context['_seq'] as $context["name"] => $context["property"]) {
                // line 224
                yield "                        ";
                if (( !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 224, $this->source); })()), "properties", [], "any", false, false, false, 224), $context["name"], [], "array", false, false, false, 224), "isRendered", [], "any", false, false, false, 224) && !CoreExtension::inFilter($context["name"], ["labelAttributes", "placeholder"]))) {
                    // line 225
                    yield "                          ";
                    if (("hidden" == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 225, $this->source); })()), "properties", [], "any", false, false, false, 225), $context["name"], [], "array", false, false, false, 225), "vars", [], "any", false, false, false, 225), "block_prefixes", [], "any", false, false, false, 225), 1, [], "array", false, false, false, 225))) {
                        // line 226
                        yield "                              ";
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 226, $this->source); })()), "properties", [], "any", false, false, false, 226), $context["name"], [], "array", false, false, false, 226), 'row');
                        yield "
                          ";
                    } else {
                        // line 228
                        yield "                              ";
                        $context["col"] = ((("text" == $context["name"])) ? (12) : (6));
                        // line 229
                        yield "                              <div class=\"col-md-";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["col"]) || array_key_exists("col", $context) ? $context["col"] : (function () { throw new RuntimeError('Variable "col" does not exist.', 229, $this->source); })()), "html", null, true);
                        yield "\">
                                  ";
                        // line 230
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 230, $this->source); })()), "properties", [], "any", false, false, false, 230), $context["name"], [], "array", false, false, false, 230), 'row');
                        yield "
                              </div>
                              ";
                        // line 232
                        if ((6 == (isset($context["col"]) || array_key_exists("col", $context) ? $context["col"] : (function () { throw new RuntimeError('Variable "col" does not exist.', 232, $this->source); })()))) {
                            // line 233
                            yield "                                  ";
                            $context["i"] = ((isset($context["i"]) || array_key_exists("i", $context) ? $context["i"] : (function () { throw new RuntimeError('Variable "i" does not exist.', 233, $this->source); })()) + 1);
                            // line 234
                            yield "                                  ";
                            if ((0 == (isset($context["i"]) || array_key_exists("i", $context) ? $context["i"] : (function () { throw new RuntimeError('Variable "i" does not exist.', 234, $this->source); })()) % 2)) {
                                // line 235
                                yield "                                    <div class=\"clearfix\"></div>
                                  ";
                            }
                            // line 237
                            yield "                              ";
                        }
                        // line 238
                        yield "                          ";
                    }
                    // line 239
                    yield "                        ";
                }
                // line 240
                yield "                      ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['name'], $context['property'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 241
            yield "                  </div>
              </div>
            ";
        }
        // line 244
        yield "
            ";
        // line 245
        if ((($tmp = (isset($context["showAttributes"]) || array_key_exists("showAttributes", $context) ? $context["showAttributes"] : (function () { throw new RuntimeError('Variable "showAttributes" does not exist.', 245, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 246
            yield "              <div role=\"tabpanel\" class=\"tab-pane\" id=\"attributes\">
                  <div class=\"row\">
                      ";
            // line 248
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 248, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 248, $this->source); })()), "alias"]);
            yield "
                      ";
            // line 249
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 249, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 249, $this->source); })()), "labelAttributes"]);
            yield "
                      ";
            // line 250
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 250, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 250, $this->source); })()), "inputAttributes"]);
            yield "
                      ";
            // line 251
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 251, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 251, $this->source); })()), "containerAttributes"]);
            yield "
                      ";
            // line 252
            yield (isset($context["customAttributes"]) || array_key_exists("customAttributes", $context) ? $context["customAttributes"] : (function () { throw new RuntimeError('Variable "customAttributes" does not exist.', 252, $this->source); })());
            yield "
                  </div>
              </div>
            ";
        }
        // line 256
        yield "
            ";
        // line 257
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 257, $this->source); })()), "parent", [], "any", false, false, false, 257), 'row');
        yield "

            ";
        // line 259
        if ((($tmp = (isset($context["showConditions"]) || array_key_exists("showConditions", $context) ? $context["showConditions"] : (function () { throw new RuntimeError('Variable "showConditions" does not exist.', 259, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 260
            yield "                <div role=\"tabpanel\" class=\"tab-pane\" id=\"conditions\">
                    <div class=\"row\">
                        <div class=\"col-md-12\">
                            <label data-toggle=\"tooltip\" data-container=\"body\" data-placement=\"top\" data-original-title=\"";
            // line 263
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.form.condition.show.only.tooltip"), "html", null, true);
            yield "\">
                                ";
            // line 264
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.form.condition.show.only"), "html", null, true);
            yield "
                                <i class=\"ri-question-line\"></i>
                            </label>
                        </div>
                    </div>
                    <div class=\"row\">
                        <div class=\"col-md-3\">
                            <label>&nbsp;</label>
                            ";
            // line 272
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 272, $this->source); })()), "conditions", [], "any", false, false, false, 272), "expr", [], "any", false, false, false, 272), 'row');
            yield "
                        </div>
                        <div class=\"col-md-5\">
                            <label>&nbsp;</label>
                            ";
            // line 276
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 276, $this->source); })()), "conditions", [], "any", false, false, false, 276), "values", [], "any", false, false, false, 276), 'row');
            yield "
                        </div>
                        <div class=\"col-md-4\">
                            ";
            // line 279
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 279, $this->source); })()), "conditions", [], "any", false, false, false, 279), "any", [], "any", false, false, false, 279), 'row');
            yield "
                        </div>
                    </div>
                </div>
            ";
        }
        // line 284
        yield "
            ";
        // line 285
        if ((($tmp = (isset($context["showBehavior"]) || array_key_exists("showBehavior", $context) ? $context["showBehavior"] : (function () { throw new RuntimeError('Variable "showBehavior" does not exist.', 285, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 286
            yield "              <div role=\"tabpanel\" class=\"tab-pane\" id=\"progressive-profiling\">
                  <div class=\"row\">
                      ";
            // line 288
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 288, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 288, $this->source); })()), "alwaysDisplay"]);
            yield "
                      ";
            // line 289
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 289, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 289, $this->source); })()), "isAutoFill"]);
            yield "
                      ";
            // line 290
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 290, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 290, $this->source); })()), "showWhenValueExists"]);
            yield "
                      ";
            // line 291
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 291, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 291, $this->source); })()), "isReadOnly"]);
            yield "
                      ";
            // line 292
            yield $this->getTemplateForMacro("macro_row_if_exists", $context, 292, $this->getSourceContext())->macro_row_if_exists(...[(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 292, $this->source); })()), "showAfterXSubmissions"]);
            yield "
                  </div>
              </div>
            ";
        }
        // line 296
        yield "        </div>
    </div>
    ";
        // line 298
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 298, $this->source); })()), 'form_end');
        yield "
</div>
";
        yield from [];
    }

    // line 11
    public function macro_row_if_exists($form = null, $field = null, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "form" => $form,
            "field" => $field,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 12
            yield "  ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 12, $this->source); })()), [], "array", true, true, false, 12)) {
                // line 13
                yield "    <div class=\"col-md-6\">
      ";
                // line 14
                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 14, $this->source); })()), [], "array", false, false, false, 14), 'row');
                yield "
    </div>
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
        return "@MauticForm/Builder/field.html.twig";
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
        return array (  741 => 14,  738 => 13,  735 => 12,  722 => 11,  714 => 298,  710 => 296,  703 => 292,  699 => 291,  695 => 290,  691 => 289,  687 => 288,  683 => 286,  681 => 285,  678 => 284,  670 => 279,  664 => 276,  657 => 272,  646 => 264,  642 => 263,  637 => 260,  635 => 259,  630 => 257,  627 => 256,  620 => 252,  616 => 251,  612 => 250,  608 => 249,  604 => 248,  600 => 246,  598 => 245,  595 => 244,  590 => 241,  584 => 240,  581 => 239,  578 => 238,  575 => 237,  571 => 235,  568 => 234,  565 => 233,  563 => 232,  558 => 230,  553 => 229,  550 => 228,  544 => 226,  541 => 225,  538 => 224,  533 => 223,  531 => 222,  528 => 221,  521 => 217,  517 => 215,  514 => 214,  507 => 210,  503 => 208,  500 => 207,  493 => 203,  489 => 201,  487 => 200,  483 => 199,  480 => 198,  478 => 197,  475 => 196,  471 => 194,  467 => 192,  461 => 191,  458 => 190,  452 => 187,  447 => 186,  444 => 185,  441 => 184,  438 => 183,  435 => 182,  429 => 180,  426 => 179,  423 => 178,  419 => 177,  415 => 175,  409 => 173,  406 => 172,  400 => 170,  398 => 169,  394 => 167,  388 => 165,  385 => 164,  379 => 162,  377 => 161,  374 => 160,  372 => 159,  369 => 158,  363 => 157,  357 => 156,  354 => 154,  352 => 153,  349 => 152,  342 => 148,  338 => 147,  334 => 145,  332 => 144,  325 => 140,  321 => 139,  317 => 138,  313 => 137,  309 => 136,  305 => 135,  301 => 134,  293 => 128,  286 => 124,  282 => 122,  280 => 121,  277 => 120,  270 => 116,  266 => 114,  264 => 113,  261 => 112,  256 => 109,  252 => 107,  250 => 106,  246 => 105,  240 => 104,  237 => 103,  235 => 102,  232 => 101,  225 => 97,  221 => 95,  219 => 94,  216 => 93,  209 => 89,  205 => 87,  203 => 86,  200 => 85,  195 => 82,  191 => 80,  189 => 79,  185 => 78,  179 => 77,  176 => 76,  174 => 75,  169 => 72,  165 => 70,  163 => 69,  159 => 68,  153 => 67,  145 => 62,  139 => 59,  133 => 55,  131 => 54,  129 => 53,  127 => 52,  124 => 50,  117 => 48,  114 => 47,  111 => 46,  108 => 45,  103 => 44,  101 => 43,  99 => 42,  97 => 41,  94 => 40,  90 => 38,  87 => 37,  84 => 36,  82 => 35,  80 => 34,  77 => 33,  73 => 31,  70 => 30,  67 => 29,  65 => 28,  63 => 27,  60 => 26,  58 => 25,  56 => 24,  54 => 23,  51 => 22,  49 => 21,  47 => 20,  45 => 19,  42 => 18,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Builder/field.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Builder/field.html.twig");
    }
}
