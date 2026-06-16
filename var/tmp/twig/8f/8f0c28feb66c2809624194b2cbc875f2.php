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

/* @MauticCampaign/Import/_summary_table.html.twig */
class __TwigTemplate_e7a2e2734787dc2f1fe67f65d47b8196 extends Template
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
        $context["summaryId"] = ((array_key_exists("tableId", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["tableId"]) || array_key_exists("tableId", $context) ? $context["tableId"] : (function () { throw new RuntimeError('Variable "tableId" does not exist.', 1, $this->source); })()), "summaryTable")) : ("summaryTable"));
        // line 2
        $context["showLinks"] = ((array_key_exists("showLinks", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["showLinks"]) || array_key_exists("showLinks", $context) ? $context["showLinks"] : (function () { throw new RuntimeError('Variable "showLinks" does not exist.', 2, $this->source); })()), false)) : (false));
        // line 3
        $context["isAnalyzeStage"] = ((array_key_exists("isAnalyzeStage", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["isAnalyzeStage"]) || array_key_exists("isAnalyzeStage", $context) ? $context["isAnalyzeStage"] : (function () { throw new RuntimeError('Variable "isAnalyzeStage" does not exist.', 3, $this->source); })()), false)) : (false));
        // line 4
        yield "
<div class=\"pa-sm mt-md mb-lg\">
    ";
        // line 6
        if (array_key_exists("heading", $context)) {
            // line 7
            yield "        <h4 class=\"pa-sm\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["heading"]) || array_key_exists("heading", $context) ? $context["heading"] : (function () { throw new RuntimeError('Variable "heading" does not exist.', 7, $this->source); })()), "html", null, true);
            yield "</h4>
    ";
        }
        // line 9
        yield "
    <table class=\"table table-hover\" id=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["summaryId"]) || array_key_exists("summaryId", $context) ? $context["summaryId"] : (function () { throw new RuntimeError('Variable "summaryId" does not exist.', 10, $this->source); })()), "html", null, true);
        yield "\">
        <thead>
            <tr>
                <th class=\"text-center\">";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.entity"), "html", null, true);
        yield "</th>
                <th class=\"text-center\">";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.name"), "html", null, true);
        yield "</th>
                <th class=\"text-center\">";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.actions.header"), "html", null, true);
        yield "</th>
            </tr>
        </thead>
        <tbody>
            ";
        // line 19
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 19, $this->source); })()));
        foreach ($context['_seq'] as $context["entityKey"] => $context["details"]) {
            // line 20
            yield "                ";
            $context["entity"] = Twig\Extension\CoreExtension::replace($context["entityKey"], ["_create" => "", "_update" => ""]);
            // line 21
            yield "
                ";
            // line 22
            $context["entityTranslations"] = ["point_group" => "mautic.point.group.header.index", "page" => "mautic.page.page", "lists" => "mautic.segment.segment", "lead_field" => "mautic.lead.field.header.index", "form_field" => "mautic.form.field", "form_action" => "mautic.form.actions", "forms" => "mautic.form.form", "email" => "mautic.email.email", "dynamic_content" => "mautic.dynamicContent.dynamicContent", "campaign_event" => "mautic.campaign.events", "asset" => "mautic.asset.asset", "campaign" => "mautic.campaign.campaign"];
            // line 36
            yield "
                ";
            // line 37
            $context["translatedEntity"] = (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["entityTranslations"]) || array_key_exists("entityTranslations", $context) ? $context["entityTranslations"] : (function () { throw new RuntimeError('Variable "entityTranslations" does not exist.', 37, $this->source); })()), (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 37, $this->source); })()), [], "array", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["entityTranslations"]) || array_key_exists("entityTranslations", $context) ? $context["entityTranslations"] : (function () { throw new RuntimeError('Variable "entityTranslations" does not exist.', 37, $this->source); })()), (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 37, $this->source); })()), [], "array", false, false, false, 37))) : (Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 37, $this->source); })()))));
            // line 38
            yield "
                ";
            // line 39
            $context["names"] = ((is_iterable(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "names", [], "any", false, false, false, 39))) ? (CoreExtension::getAttribute($this->env, $this->source, $context["details"], "names", [], "any", false, false, false, 39)) : ([CoreExtension::getAttribute($this->env, $this->source, $context["details"], "names", [], "any", false, false, false, 39)]));
            // line 40
            yield "                ";
            if ((($tmp = (isset($context["isAnalyzeStage"]) || array_key_exists("isAnalyzeStage", $context) ? $context["isAnalyzeStage"] : (function () { throw new RuntimeError('Variable "isAnalyzeStage" does not exist.', 40, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 41
                yield "                    ";
                $context["ids"] = ((is_iterable(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "uuids", [], "any", false, false, false, 41))) ? (CoreExtension::getAttribute($this->env, $this->source, $context["details"], "uuids", [], "any", false, false, false, 41)) : ([CoreExtension::getAttribute($this->env, $this->source, $context["details"], "uuids", [], "any", false, false, false, 41)]));
                // line 42
                yield "                ";
            } else {
                // line 43
                yield "                    ";
                $context["ids"] = ((is_iterable(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "ids", [], "any", false, false, false, 43))) ? (CoreExtension::getAttribute($this->env, $this->source, $context["details"], "ids", [], "any", false, false, false, 43)) : ([CoreExtension::getAttribute($this->env, $this->source, $context["details"], "ids", [], "any", false, false, false, 43)]));
                // line 44
                yield "                ";
            }
            // line 45
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(0, (Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["names"]) || array_key_exists("names", $context) ? $context["names"] : (function () { throw new RuntimeError('Variable "names" does not exist.', 45, $this->source); })())) - 1)));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 46
                yield "                    <tr>
                        <td class=\"text-center\"><strong>";
                // line 47
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["translatedEntity"]) || array_key_exists("translatedEntity", $context) ? $context["translatedEntity"] : (function () { throw new RuntimeError('Variable "translatedEntity" does not exist.', 47, $this->source); })()), "html", null, true);
                yield "</strong></td>
                        <td>
                            ";
                // line 49
                if ((((isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 49, $this->source); })()) == "campaign") && (isset($context["showLinks"]) || array_key_exists("showLinks", $context) ? $context["showLinks"] : (function () { throw new RuntimeError('Variable "showLinks" does not exist.', 49, $this->source); })()))) {
                    // line 50
                    yield "                                <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["ids"]) || array_key_exists("ids", $context) ? $context["ids"] : (function () { throw new RuntimeError('Variable "ids" does not exist.', 50, $this->source); })()), $context["i"], [], "array", false, false, false, 50)]), "html", null, true);
                    yield "\">
                                    ";
                    // line 51
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["names"]) || array_key_exists("names", $context) ? $context["names"] : (function () { throw new RuntimeError('Variable "names" does not exist.', 51, $this->source); })()), $context["i"], [], "array", false, false, false, 51), "html", null, true);
                    yield "
                                </a>
                            ";
                } else {
                    // line 54
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["names"]) || array_key_exists("names", $context) ? $context["names"] : (function () { throw new RuntimeError('Variable "names" does not exist.', 54, $this->source); })()), $context["i"], [], "array", false, false, false, 54), "html", null, true);
                    yield "
                            ";
                }
                // line 56
                yield "                        </td>
                        <td class=\"text-center\">
                            ";
                // line 58
                if ((($tmp = (isset($context["isAnalyzeStage"]) || array_key_exists("isAnalyzeStage", $context) ? $context["isAnalyzeStage"] : (function () { throw new RuntimeError('Variable "isAnalyzeStage" does not exist.', 58, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 59
                    yield "                                ";
                    if (((isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 59, $this->source); })()) == "campaign_event")) {
                        // line 60
                        yield "                                    ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.follow_campaign_action"), "html", null, true);
                        yield "
                                ";
                    } elseif ((                    // line 61
(isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 61, $this->source); })()) == "form_field")) {
                        // line 62
                        yield "                                    ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.follow_form"), "html", null, true);
                        yield "
                                ";
                    } elseif ((                    // line 63
(isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 63, $this->source); })()) == "form_action")) {
                        // line 64
                        yield "                                    ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.follow_form"), "html", null, true);
                        yield "
                                 ";
                    } elseif ((is_string($_v0 =                     // line 65
$context["entityKey"]) && is_string($_v1 = "_update") && str_ends_with($_v0, $_v1))) {
                        // line 66
                        yield "                                    <select name=\"importAction[";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 66, $this->source); })()), "html", null, true);
                        yield "][";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["ids"]) || array_key_exists("ids", $context) ? $context["ids"] : (function () { throw new RuntimeError('Variable "ids" does not exist.', 66, $this->source); })()), $context["i"], [], "array", false, false, false, 66), "html", null, true);
                        yield "]\" class=\"form-control input-sm\">
                                        <option value=\"update\" selected>";
                        // line 67
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.update_entity"), "html", null, true);
                        yield "</option>
                                        <option value=\"create\">";
                        // line 68
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.create_entity"), "html", null, true);
                        yield "</option>
                                    </select>
                                ";
                    } else {
                        // line 71
                        yield "                                    ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "status", [], "any", false, false, false, 71), "html", null, true);
                        yield "
                                ";
                    }
                    // line 73
                    yield "                            ";
                } else {
                    // line 74
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "status", [], "any", false, false, false, 74), "html", null, true);
                    yield "
                            ";
                }
                // line 76
                yield "                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 79
            yield "            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['entityKey'], $context['details'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 80
        yield "        </tbody>
    </table>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCampaign/Import/_summary_table.html.twig";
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
        return array (  229 => 80,  223 => 79,  215 => 76,  209 => 74,  206 => 73,  200 => 71,  194 => 68,  190 => 67,  183 => 66,  181 => 65,  176 => 64,  174 => 63,  169 => 62,  167 => 61,  162 => 60,  159 => 59,  157 => 58,  153 => 56,  147 => 54,  141 => 51,  136 => 50,  134 => 49,  129 => 47,  126 => 46,  121 => 45,  118 => 44,  115 => 43,  112 => 42,  109 => 41,  106 => 40,  104 => 39,  101 => 38,  99 => 37,  96 => 36,  94 => 22,  91 => 21,  88 => 20,  84 => 19,  77 => 15,  73 => 14,  69 => 13,  63 => 10,  60 => 9,  54 => 7,  52 => 6,  48 => 4,  46 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Import/_summary_table.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Import/_summary_table.html.twig");
    }
}
