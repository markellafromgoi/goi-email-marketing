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

/* @MauticDynamicContent/DynamicContent/form.html.twig */
class __TwigTemplate_4a2a90fb38969ce459e4b75c4ec4087c extends Template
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

        $this->blocks = [
            'mauticContent' => [$this, 'block_mauticContent'],
            'translationBase' => [$this, 'block_translationBase'],
            'headerTitle' => [$this, 'block_headerTitle'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 4
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 5
        $this->env->getRuntime("Symfony\\Component\\Form\\FormRenderer")->setTheme((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 5, $this->source); })()), ["@MauticDynamicContent/FormTheme/Filter/layout.html.twig"], true);
        // line 4
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 4);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "dynamicContent";
        yield from [];
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_translationBase(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "mautic.dynamicContent";
        yield from [];
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 11
        yield "  ";
        if (Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 11, $this->source); })()), "vars", [], "any", false, false, false, 11), "data", [], "any", false, false, false, 11), "id", [], "any", false, false, false, 11))) {
            // line 12
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamicContent.header.new"), "html", null, true);
            yield "
  ";
        } else {
            // line 14
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamicContent.header.edit", ["%name%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), "vars", [], "any", false, false, false, 14), "data", [], "any", false, false, false, 14), "name", [], "any", false, false, false, 14)]), "html", null, true);
            yield "
  ";
        }
        yield from [];
    }

    // line 18
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 19
        $context["fields"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), "vars", [], "any", false, false, false, 19), "fields", [], "any", false, false, false, 19);
        // line 20
        $context["index"] = Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::keys(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "filters", [], "any", false, false, false, 20), "vars", [], "any", false, false, false, 20), "value", [], "any", false, false, false, 20)));
        // line 21
        $context["hasMainErrors"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\FormExtension']->containsErrors((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), ["filters"]);
        // line 22
        $context["hasFilterErrors"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\FormExtension']->containsErrors(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 22, $this->source); })()), "filters", [], "any", false, false, false, 22));
        // line 24
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 24, $this->source); })()), 'form_start');
        yield "
<div class=\"box-layout\">
    <div class=\"col-md-9 height-auto\">
        <div class=\"row\">
            <div class=\"col-xs-12\">
                <ul class=\"nav nav-tabs nav-tabs-contained\">
                    <li class=\"active\">
                        <a href=\"#details\" role=\"tab\" data-toggle=\"tab\" class=\"";
        // line 31
        if ((($tmp = (isset($context["hasMainErrors"]) || array_key_exists("hasMainErrors", $context) ? $context["hasMainErrors"] : (function () { throw new RuntimeError('Variable "hasMainErrors" does not exist.', 31, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "text-danger";
        }
        yield "\">
                            ";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "
                            ";
        // line 33
        if ((($tmp = (isset($context["hasMainErrors"]) || array_key_exists("hasMainErrors", $context) ? $context["hasMainErrors"] : (function () { throw new RuntimeError('Variable "hasMainErrors" does not exist.', 33, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 34
            yield "                                <i class=\"ri-alert-line\"></i>
                            ";
        }
        // line 36
        yield "                        </a>
                    </li>
                    <li class=\"";
        // line 38
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 38, $this->source); })()), "vars", [], "any", false, false, false, 38), "value", [], "any", false, false, false, 38), "isCampaignBased", [], "any", false, false, false, 38) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "updateSelect", [], "any", true, true, false, 38))) {
            yield "hide";
        }
        yield "\" id=\"dwcFiltersTab\">
                        <a href=\"#filters\" role=\"tab\" data-toggle=\"tab\" class=\"";
        // line 39
        if ((($tmp = (isset($context["hasFilterErrors"]) || array_key_exists("hasFilterErrors", $context) ? $context["hasFilterErrors"] : (function () { throw new RuntimeError('Variable "hasFilterErrors" does not exist.', 39, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "text-danger";
        }
        yield "\">
                            ";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.filters"), "html", null, true);
        yield "
                            ";
        // line 41
        if ((($tmp = (isset($context["hasFilterErrors"]) || array_key_exists("hasFilterErrors", $context) ? $context["hasFilterErrors"] : (function () { throw new RuntimeError('Variable "hasFilterErrors" does not exist.', 41, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 42
            yield "                                <i class=\"ri-alert-line\"></i>
                            ";
        }
        // line 44
        yield "                        </a>
                    </li>
                </ul>

                <!-- start: tab-content -->
                <div class=\"tab-content pa-md\">
                    <div class=\"tab-pane fade in active bdr-w-0\" id=\"details\">
                        <div class=\"row\">
                            <div class=\"col-md-6\">
                                ";
        // line 53
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 53, $this->source); })()), "name", [], "any", false, false, false, 53), 'row');
        yield "
                            </div>
                        </div>
                        <div class=\"row\">
                            <div class=\"col-xs-12\">
                                ";
        // line 58
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 58, $this->source); })()), "content", [], "any", false, false, false, 58), 'row');
        yield "
                            </div>
                        </div>
                    </div>
                    <div class=\"tab-pane fade bdr-w-0\" id=\"filters\">
                        ";
        // line 63
        if (((isset($context["hasFilterErrors"]) || array_key_exists("hasFilterErrors", $context) ? $context["hasFilterErrors"] : (function () { throw new RuntimeError('Variable "hasFilterErrors" does not exist.', 63, $this->source); })()) &&  !("" === $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 63, $this->source); })()), "filters", [], "any", false, false, false, 63), 'errors')))) {
            // line 64
            yield "                            <div class=\"has-error alert alert-danger\" role=\"alert\" style=\"padding:5px 10px 0 10px;\">
                                ";
            // line 65
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 65, $this->source); })()), "filters", [], "any", false, false, false, 65), 'errors');
            yield "
                            </div>
                        ";
        }
        // line 68
        yield "                        <div class=\"dwc-filter bdr-w-0\" id=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 68, $this->source); })()), "vars", [], "any", false, false, false, 68), "id", [], "any", false, false, false, 68), "html", null, true);
        yield "\">
                            <div class=\"row\">
                                <div class=\"col-xs-7\">
                                    <label>";
        // line 71
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Filters"), "html", null, true);
        yield "</label>
                                </div>
                                <div class=\"col-xs-5\">
                                    <div class=\"form-group\">
                                        <div class=\"available-filters mb-md pl-0\"
                                             data-prototype=\"";
        // line 76
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "filters", [], "any", false, false, false, 76), "vars", [], "any", false, false, false, 76), "prototype", [], "any", false, false, false, 76), 'widget'));
        yield "\"
                                             data-index=\"";
        // line 77
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((isset($context["index"]) || array_key_exists("index", $context) ? $context["index"] : (function () { throw new RuntimeError('Variable "index" does not exist.', 77, $this->source); })()) + 1), "html", null, true);
        yield "\">
                                            <select class=\"chosen form-control\" id=\"available_filters\">
                                                <option value=\"\"></option>
                                                ";
        // line 80
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 80, $this->source); })()));
        foreach ($context['_seq'] as $context["object"] => $context["field"]) {
            // line 81
            yield "                                                    ";
            $context["icon"] = ((("company" == $context["object"])) ? ("building") : ("user"));
            // line 82
            yield "                                                    <optgroup label=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.lead." . $context["object"])), "html", null, true);
            yield "\">
                                                        ";
            // line 83
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["field"]);
            foreach ($context['_seq'] as $context["value"] => $context["params"]) {
                // line 84
                yield "                                                            ";
                $context["list"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["params"], "properties", [], "any", false, true, false, 84), "list", [], "any", true, true, false, 84)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["params"], "properties", [], "any", false, false, false, 84), "list", [], "any", false, false, false, 84), [])) : ([]));
                // line 85
                yield "                                                            ";
                if (("boolean" === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["params"], "properties", [], "any", false, false, false, 85), "type", [], "any", false, false, false, 85))) {
                    // line 86
                    yield "                                                              ";
                    $context["choices"] = Twig\Extension\CoreExtension::reverse($this->env->getCharset(), Mautic\FormBundle\Helper\FormFieldHelper::parseBooleanList((isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 86, $this->source); })())));
                    // line 87
                    yield "                                                            ";
                } else {
                    // line 88
                    yield "                                                              ";
                    $context["choices"] = Mautic\LeadBundle\Helper\FormFieldHelper::parseListForChoices((isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 88, $this->source); })()));
                    // line 89
                    yield "                                                            ";
                }
                // line 90
                yield "                                                            ";
                $context["callback"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["params"], "properties", [], "any", false, true, false, 90), "callback", [], "any", true, true, false, 90)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["params"], "properties", [], "any", false, false, false, 90), "callback", [], "any", false, false, false, 90), "")) : (""));
                // line 91
                yield "                                                            ";
                $context["operators"] = CoreExtension::getAttribute($this->env, $this->source, $context["params"], "operators", [], "any", false, false, false, 91);
                // line 92
                yield "                                                            <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["value"]);
                yield "\"
                                                                    id=\"available_";
                // line 93
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["object"], "html", null, true);
                yield "_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["value"], "html", null, true);
                yield "\"
                                                                    data-field-object=\"";
                // line 94
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["object"], "html", null, true);
                yield "\"
                                                                    data-field-type=\"";
                // line 95
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["params"], "properties", [], "any", false, false, false, 95), "type", [], "any", false, false, false, 95), "html", null, true);
                yield "\"
                                                                    data-field-list=\"";
                // line 96
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode((isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 96, $this->source); })())), "html", null, true);
                yield "\"
                                                                    data-field-callback=\"";
                // line 97
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["callback"]) || array_key_exists("callback", $context) ? $context["callback"] : (function () { throw new RuntimeError('Variable "callback" does not exist.', 97, $this->source); })()), "html", null, true);
                yield "\"
                                                                    data-field-operators=\"";
                // line 98
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode((isset($context["operators"]) || array_key_exists("operators", $context) ? $context["operators"] : (function () { throw new RuntimeError('Variable "operators" does not exist.', 98, $this->source); })())), "html", null, true);
                yield "\"
                                                                    class=\"segment-filter ";
                // line 99
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 99, $this->source); })()), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["params"], "label", [], "any", false, false, false, 99)), "html", null, true);
                yield "</option>
                                                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['value'], $context['params'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 101
            yield "                                                    </optgroup>
                                                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['object'], $context['field'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 103
        yield "                                            </select>
                                        </div>
                                        <div class=\"clearfix\"></div>
                                    </div>
                                </div>
                            </div>
                            <div class=\"row\">
                                <div class=\"col-md-12\">
                                    <div class=\"selected-filters\" id=\"dwc_filters\" data-filter-container>
                                        ";
        // line 112
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 112, $this->source); })()), "filters", [], "any", false, false, false, 112), 'widget');
        yield "
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class=\"col-md-3 height-auto bdr-l\">
        <div class=\"pr-lg pl-lg pt-md pb-md\">
            ";
        // line 124
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 124, $this->source); })()), "type", [], "any", false, false, false, 124), 'row');
        yield "
            ";
        // line 125
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 125, $this->source); })()), "category", [], "any", false, false, false, 125), 'row');
        yield "
            ";
        // line 126
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 126, $this->source); })()), "projects", [], "any", false, false, false, 126), 'row');
        yield "
            ";
        // line 127
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 127, $this->source); })()), "language", [], "any", false, false, false, 127), 'row');
        yield "
            ";
        // line 128
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 128, $this->source); })()), "translationParent", [], "any", false, false, false, 128), 'row');
        yield "
            <div id=\"publishStatus\">
                ";
        // line 130
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 130, $this->source); })()), "isPublished", [], "any", false, false, false, 130), 'row');
        yield "
            </div>
            ";
        // line 132
        if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "updateSelect", [], "any", true, true, false, 132)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 133
            yield "                ";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 133, $this->source); })()), "isCampaignBased", [], "any", false, false, false, 133), 'row');
            yield "
            ";
        }
        // line 135
        yield "            <div id=\"slotNameDiv\" class=\"";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 135, $this->source); })()), "vars", [], "any", false, false, false, 135), "value", [], "any", false, false, false, 135), "isCampaignBased", [], "any", false, false, false, 135)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "hide";
        }
        yield "\">
                ";
        // line 136
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 136, $this->source); })()), "slotName", [], "any", false, false, false, 136), 'row');
        yield "
            </div>
            <hr/>
            ";
        // line 139
        yield from $this->load("@MauticCore/FormTheme/Fields/_utm_tags_fields.html.twig", 139)->unwrap()->yield($context);
        // line 140
        yield "            <div class=\"hide\">
                ";
        // line 141
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 141, $this->source); })()), "publishUp", [], "any", false, false, false, 141), 'row');
        yield "
                ";
        // line 142
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 142, $this->source); })()), "publishDown", [], "any", false, false, false, 142), 'row');
        yield "
                ";
        // line 143
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 143, $this->source); })()), 'rest');
        yield "
            </div>
        </div>
    </div>
</div>
";
        // line 148
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 148, $this->source); })()), 'form_end');
        // line 150
        $context["templates"] = ["countries" => "country-template", "regions" => "region-template", "timezones" => "timezone-template", "select" => "select-template", "lists" => "leadlist-template", "campaign" => "campaign-template", "deviceTypes" => "device_type-template", "deviceBrands" => "device_brand-template", "deviceOs" => "device_os-template", "emails" => "lead_email_received-template", "tags" => "tags-template", "stage" => "stage-template", "locales" => "locale-template", "globalcategory" => "globalcategory-template"];
        // line 166
        yield "<div class=\"hide\" id=\"templates\">
    ";
        // line 167
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["templates"]) || array_key_exists("templates", $context) ? $context["templates"] : (function () { throw new RuntimeError('Variable "templates" does not exist.', 167, $this->source); })()));
        foreach ($context['_seq'] as $context["dataKey"] => $context["template"]) {
            // line 168
            yield "        <select class=\"form-control not-chosen ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["template"], "html", null, true);
            yield "\"
                ";
            // line 169
            if (("tags" == $context["dataKey"])) {
                yield "data-placeholder=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.tags.select_or_create"), "html", null, true);
                yield "\"";
            }
            // line 170
            yield "                ";
            if (("tags" == $context["dataKey"])) {
                yield "data-no-results-text=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.tags.enter_to_create"), "html", null, true);
                yield "\"";
            }
            // line 171
            yield "                ";
            if (("tags" == $context["dataKey"])) {
                yield "data-allow-add=\"true\"";
            }
            // line 172
            yield "                ";
            if (("tags" == $context["dataKey"])) {
                yield "onchange=\"Mautic.createLeadTag(this)\"";
            }
            // line 173
            yield "                name=\"dwc[filters][__name__][filter]\"
                id=\"dwc_filters___name___filter\">
            ";
            // line 175
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "vars", [], "any", false, true, false, 175), $context["dataKey"], [], "array", true, true, false, 175)) {
                // line 176
                yield "                ";
                $context["index"] = 0;
                // line 177
                yield "                ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 177, $this->source); })()), "vars", [], "any", false, false, false, 177), $context["dataKey"], [], "array", false, false, false, 177));
                foreach ($context['_seq'] as $context["label"] => $context["value"]) {
                    // line 178
                    yield "                    ";
                    if (is_iterable($context["value"])) {
                        // line 179
                        yield "                        <optgroup label=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true);
                        yield "\">
                        ";
                        // line 180
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable($context["value"]);
                        foreach ($context['_seq'] as $context["optionLabel"] => $context["optionValue"]) {
                            // line 181
                            yield "                            ";
                            if (($context["dataKey"] == "regions")) {
                                // line 182
                                yield "                                ";
                                $context["optionValue"] = (isset($context["index"]) || array_key_exists("index", $context) ? $context["index"] : (function () { throw new RuntimeError('Variable "index" does not exist.', 182, $this->source); })());
                                // line 183
                                yield "                                ";
                                $context["index"] = ((isset($context["index"]) || array_key_exists("index", $context) ? $context["index"] : (function () { throw new RuntimeError('Variable "index" does not exist.', 183, $this->source); })()) + 1);
                                // line 184
                                yield "                            ";
                            }
                            // line 185
                            yield "                            <option value=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["optionValue"], "html", null, true);
                            yield "\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["optionLabel"], "html", null, true);
                            yield "</option>
                        ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['optionLabel'], $context['optionValue'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 187
                        yield "                        </optgroup>
                    ";
                    } elseif ((("lists" !=                     // line 188
$context["dataKey"]) || (array_key_exists("currentListId", $context) && ($context["value"] != (isset($context["currentListId"]) || array_key_exists("currentListId", $context) ? $context["currentListId"] : (function () { throw new RuntimeError('Variable "currentListId" does not exist.', 188, $this->source); })()))))) {
                        // line 189
                        yield "                        <option value=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["value"], "html", null, true);
                        yield "\">";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true);
                        yield "</option>
                    ";
                    }
                    // line 191
                    yield "                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['label'], $context['value'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 192
                yield "            ";
            }
            // line 193
            yield "        </select>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['dataKey'], $context['template'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 195
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticDynamicContent/DynamicContent/form.html.twig";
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
        return array (  533 => 195,  526 => 193,  523 => 192,  517 => 191,  509 => 189,  507 => 188,  504 => 187,  493 => 185,  490 => 184,  487 => 183,  484 => 182,  481 => 181,  477 => 180,  472 => 179,  469 => 178,  464 => 177,  461 => 176,  459 => 175,  455 => 173,  450 => 172,  445 => 171,  438 => 170,  432 => 169,  427 => 168,  423 => 167,  420 => 166,  418 => 150,  416 => 148,  408 => 143,  404 => 142,  400 => 141,  397 => 140,  395 => 139,  389 => 136,  382 => 135,  376 => 133,  374 => 132,  369 => 130,  364 => 128,  360 => 127,  356 => 126,  352 => 125,  348 => 124,  333 => 112,  322 => 103,  315 => 101,  305 => 99,  301 => 98,  297 => 97,  293 => 96,  289 => 95,  285 => 94,  279 => 93,  274 => 92,  271 => 91,  268 => 90,  265 => 89,  262 => 88,  259 => 87,  256 => 86,  253 => 85,  250 => 84,  246 => 83,  241 => 82,  238 => 81,  234 => 80,  228 => 77,  224 => 76,  216 => 71,  209 => 68,  203 => 65,  200 => 64,  198 => 63,  190 => 58,  182 => 53,  171 => 44,  167 => 42,  165 => 41,  161 => 40,  155 => 39,  149 => 38,  145 => 36,  141 => 34,  139 => 33,  135 => 32,  129 => 31,  119 => 24,  117 => 22,  115 => 21,  113 => 20,  111 => 19,  104 => 18,  95 => 14,  89 => 12,  86 => 11,  79 => 10,  68 => 8,  57 => 7,  52 => 4,  50 => 5,  43 => 4,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticDynamicContent/DynamicContent/form.html.twig", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Resources/views/DynamicContent/form.html.twig");
    }
}
