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

/* @MauticCampaign/Campaign/Tab/_details.html.twig */
class __TwigTemplate_3a2b5c81013c51388cd0a0054d7483b3 extends Template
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
        yield "<div class=\"table-responsive campaign-changelog\">
    <ul class=\"media-list media-list-feed\">
        <li class=\"media\">
            <!-- Changelog : Events -->
            ";
        // line 5
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["details"] ?? null), "events", [], "any", true, true, false, 5)) {
            // line 6
            yield "                ";
            $context["changeSet"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["details"]) || array_key_exists("details", $context) ? $context["details"] : (function () { throw new RuntimeError('Variable "details" does not exist.', 6, $this->source); })()), "events", [], "any", false, false, false, 6);
            // line 7
            yield "                ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["changeSet"] ?? null), "removed", [], "any", true, true, false, 7)) {
                // line 8
                yield "                    ";
                $context["key"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::keys(CoreExtension::getAttribute($this->env, $this->source, (isset($context["changeSet"]) || array_key_exists("changeSet", $context) ? $context["changeSet"] : (function () { throw new RuntimeError('Variable "changeSet" does not exist.', 8, $this->source); })()), "removed", [], "any", false, false, false, 8)));
                // line 9
                yield "                    <div class=\"table-caption text-danger\">
                        <strong>";
                // line 10
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.changelog.event_removed"), "html", null, true);
                yield "</strong><br>
                        ";
                // line 11
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.changelog.event_removed_details", ["%event_name%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 12
(isset($context["changeSet"]) || array_key_exists("changeSet", $context) ? $context["changeSet"] : (function () { throw new RuntimeError('Variable "changeSet" does not exist.', 12, $this->source); })()), "removed", [], "any", false, false, false, 12), (isset($context["key"]) || array_key_exists("key", $context) ? $context["key"] : (function () { throw new RuntimeError('Variable "key" does not exist.', 12, $this->source); })()), [], "array", false, false, false, 12), "%event_id%" =>                 // line 13
(isset($context["key"]) || array_key_exists("key", $context) ? $context["key"] : (function () { throw new RuntimeError('Variable "key" does not exist.', 13, $this->source); })())]), "html", null, true);
                // line 14
                yield "
                    </div>
                ";
            }
            // line 17
            yield "                ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["changeSet"] ?? null), "added", [], "any", true, true, false, 17)) {
                // line 18
                yield "                    ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["changeSet"]) || array_key_exists("changeSet", $context) ? $context["changeSet"] : (function () { throw new RuntimeError('Variable "changeSet" does not exist.', 18, $this->source); })()), "added", [], "any", false, false, false, 18));
                foreach ($context['_seq'] as $context["key"] => $context["change"]) {
                    // line 19
                    yield "                        ";
                    $context["subChanges"] = CoreExtension::getAttribute($this->env, $this->source, $context["change"], 1, [], "array", false, false, false, 19);
                    // line 20
                    yield "                        ";
                    if (is_iterable((isset($context["subChanges"]) || array_key_exists("subChanges", $context) ? $context["subChanges"] : (function () { throw new RuntimeError('Variable "subChanges" does not exist.', 20, $this->source); })()))) {
                        // line 21
                        yield "                            <div class=\"table-wrapper media-body\">
                                <table class=\"table table-striped table-bordered\">
                                    <caption class=\"table-caption text-success\">
                                        <strong>";
                        // line 24
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.changelog.event_updated"), "html", null, true);
                        yield "</strong><br>
                                        ";
                        // line 25
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.changelog.event_updated_details", ["%event_id%" =>                         // line 26
$context["key"]]), "html", null, true);
                        // line 27
                        yield "
                                    </caption>
                                    <thead class=\"thead-dark\">
                                    <tr>
                                        <th>";
                        // line 31
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.field"), "html", null, true);
                        yield "</th>
                                        <th>";
                        // line 32
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.old_value"), "html", null, true);
                        yield "</th>
                                        <th>";
                        // line 33
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.new_value"), "html", null, true);
                        yield "</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    ";
                        // line 37
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["subChanges"]) || array_key_exists("subChanges", $context) ? $context["subChanges"] : (function () { throw new RuntimeError('Variable "subChanges" does not exist.', 37, $this->source); })()));
                        foreach ($context['_seq'] as $context["subKey"] => $context["subChange"]) {
                            // line 38
                            yield "                                        <tr>
                                            <td>";
                            // line 39
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["subKey"], "html", null, true);
                            yield "</td>
                                            <td>
                                                <pre
                                                    class=\"text-muted\">";
                            // line 42
                            yield ((((CoreExtension::getAttribute($this->env, $this->source, $context["subChange"], 0, [], "array", false, false, false, 42) === []) || (null === CoreExtension::getAttribute($this->env, $this->source, $context["subChange"], 0, [], "array", false, false, false, 42)))) ? ("\"\"") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["subChange"], 0, [], "array", false, false, false, 42), Twig\Extension\CoreExtension::constant("JSON_PRETTY_PRINT")), "html", null, true)));
                            yield "</pre>
                                            </td>
                                            <td>
                                                <pre
                                                    class=\"text-muted\">";
                            // line 46
                            yield ((((CoreExtension::getAttribute($this->env, $this->source, $context["subChange"], 1, [], "array", false, false, false, 46) === []) || (null === CoreExtension::getAttribute($this->env, $this->source, $context["subChange"], 1, [], "array", false, false, false, 46)))) ? ("") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["subChange"], 1, [], "array", false, false, false, 46), Twig\Extension\CoreExtension::constant("JSON_PRETTY_PRINT")), "html", null, true)));
                            yield "</pre>
                                            </td>
                                        </tr>
                                    ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['subKey'], $context['subChange'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 50
                        yield "                                    </tbody>
                                </table>
                            </div>
                            <hr />
                        ";
                    }
                    // line 55
                    yield "                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['key'], $context['change'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 56
                yield "                ";
            }
            // line 57
            yield "            ";
        }
        // line 58
        yield "            <!-- Changelog : Events Ends -->
            
            <!-- Changelog : Source list -->
            ";
        // line 61
        $context["sourceDetails"] = Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), (isset($context["details"]) || array_key_exists("details", $context) ? $context["details"] : (function () { throw new RuntimeError('Variable "details" does not exist.', 61, $this->source); })()), function ($__value__, $__key__) use ($context, $macros) { $context["value"] = $__value__; $context["key"] = $__key__; return ((isset($context["key"]) || array_key_exists("key", $context) ? $context["key"] : (function () { throw new RuntimeError('Variable "key" does not exist.', 61, $this->source); })()) == "lists"); });
        // line 62
        yield "            ";
        if (( !Twig\Extension\CoreExtension::testEmpty((isset($context["sourceDetails"]) || array_key_exists("sourceDetails", $context) ? $context["sourceDetails"] : (function () { throw new RuntimeError('Variable "sourceDetails" does not exist.', 62, $this->source); })())) && CoreExtension::getAttribute($this->env, $this->source, ($context["sourceDetails"] ?? null), "lists", [], "any", true, true, false, 62))) {
            // line 63
            yield "                <div class=\"table-wrapper media-body\">
                    <table class=\"table table-striped table-bordered\">
                        <caption class=\"table-caption text-success\">
                            <strong>";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.changelog.source.updated"), "html", null, true);
            yield "</strong>
                        </caption>
                        <thead class=\"thead-dark\">
                        <tr>
                            <th>";
            // line 70
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.field"), "html", null, true);
            yield "</th>
                            <th>";
            // line 71
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.new_value"), "html", null, true);
            yield "</th>
                        </tr>
                        </thead>
                        <tbody>
                        ";
            // line 75
            $context["listsUpdates"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["sourceDetails"]) || array_key_exists("sourceDetails", $context) ? $context["sourceDetails"] : (function () { throw new RuntimeError('Variable "sourceDetails" does not exist.', 75, $this->source); })()), "lists", [], "any", false, false, false, 75);
            // line 76
            yield "                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["listsUpdates"]) || array_key_exists("listsUpdates", $context) ? $context["listsUpdates"] : (function () { throw new RuntimeError('Variable "listsUpdates" does not exist.', 76, $this->source); })()));
            foreach ($context['_seq'] as $context["key"] => $context["value"]) {
                // line 77
                yield "                            <tr>
                                <td>";
                // line 78
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.leadsource.header"), "html", null, true);
                yield " - ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), $context["key"]), "html", null, true);
                yield "</td>
                                <td>
                                    ";
                // line 80
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode($context["value"], Twig\Extension\CoreExtension::constant("JSON_PRETTY_PRINT")), "html", null, true);
                yield "
                                </td>
                            </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['value'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 84
            yield "                        </tbody>
                    </table>
                </div>
                <hr />
            ";
        }
        // line 89
        yield "            <!-- Changelog : Source list end -->
            
            <!-- Changelog : Rest of the meta -->
            ";
        // line 92
        $context["filteredDetails"] = Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), (isset($context["details"]) || array_key_exists("details", $context) ? $context["details"] : (function () { throw new RuntimeError('Variable "details" does not exist.', 92, $this->source); })()), function ($__value__, $__key__) use ($context, $macros) { $context["value"] = $__value__; $context["key"] = $__key__; return (((isset($context["key"]) || array_key_exists("key", $context) ? $context["key"] : (function () { throw new RuntimeError('Variable "key" does not exist.', 92, $this->source); })()) != "events") && ((isset($context["key"]) || array_key_exists("key", $context) ? $context["key"] : (function () { throw new RuntimeError('Variable "key" does not exist.', 92, $this->source); })()) != "lists")); });
        // line 93
        yield "            ";
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["filteredDetails"]) || array_key_exists("filteredDetails", $context) ? $context["filteredDetails"] : (function () { throw new RuntimeError('Variable "filteredDetails" does not exist.', 93, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 94
            yield "                <div class=\"table-wrapper media-body\">
                    <table class=\"table table-striped table-bordered\">
                        <caption class=\"table-caption text-success\">
                            <strong>";
            // line 97
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.changelog.settings_updated"), "html", null, true);
            yield "</strong>
                        </caption>
                        <thead class=\"thead-dark\">
                        <tr>
                            <th>";
            // line 101
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.field"), "html", null, true);
            yield "</th>
                            <th>";
            // line 102
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.old_value"), "html", null, true);
            yield "</th>
                            <th>";
            // line 103
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.audit.log.new_value"), "html", null, true);
            yield "</th>
                        </tr>
                        </thead>
                        <tbody>
                        ";
            // line 107
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["filteredDetails"]) || array_key_exists("filteredDetails", $context) ? $context["filteredDetails"] : (function () { throw new RuntimeError('Variable "filteredDetails" does not exist.', 107, $this->source); })()));
            foreach ($context['_seq'] as $context["key"] => $context["value"]) {
                // line 108
                yield "                            ";
                if (((($context["key"] != "events") && CoreExtension::getAttribute($this->env, $this->source, $context["value"], 0, [], "array", true, true, false, 108)) && CoreExtension::getAttribute($this->env, $this->source, $context["value"], 1, [], "array", true, true, false, 108))) {
                    // line 109
                    yield "                                <tr>
                                    <td>";
                    // line 110
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["key"], "html", null, true);
                    yield "</td>
                                    <td>
                                            <pre class=\"text-muted\">";
                    // line 112
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["value"], 0, [], "array", false, false, false, 112), Twig\Extension\CoreExtension::constant("JSON_PRETTY_PRINT")), "html", null, true);
                    yield "</pre>
                                    </td>
                                    <td>
                                            <pre class=\"text-muted\">";
                    // line 115
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["value"], 1, [], "array", false, false, false, 115), Twig\Extension\CoreExtension::constant("JSON_PRETTY_PRINT")), "html", null, true);
                    yield "</pre>
                                    </td>
                                </tr>
                            ";
                }
                // line 119
                yield "                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['value'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 120
            yield "                        </tbody>
                    </table>
                </div>
                <hr />
            ";
        }
        // line 125
        yield "            <!-- Changelog : Rest of the meta End-->
        </li>
    </ul>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCampaign/Campaign/Tab/_details.html.twig";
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
        return array (  316 => 125,  309 => 120,  303 => 119,  296 => 115,  290 => 112,  285 => 110,  282 => 109,  279 => 108,  275 => 107,  268 => 103,  264 => 102,  260 => 101,  253 => 97,  248 => 94,  245 => 93,  243 => 92,  238 => 89,  231 => 84,  221 => 80,  214 => 78,  211 => 77,  206 => 76,  204 => 75,  197 => 71,  193 => 70,  186 => 66,  181 => 63,  178 => 62,  176 => 61,  171 => 58,  168 => 57,  165 => 56,  159 => 55,  152 => 50,  142 => 46,  135 => 42,  129 => 39,  126 => 38,  122 => 37,  115 => 33,  111 => 32,  107 => 31,  101 => 27,  99 => 26,  98 => 25,  94 => 24,  89 => 21,  86 => 20,  83 => 19,  78 => 18,  75 => 17,  70 => 14,  68 => 13,  67 => 12,  66 => 11,  62 => 10,  59 => 9,  56 => 8,  53 => 7,  50 => 6,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Campaign/Tab/_details.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Campaign/Tab/_details.html.twig");
    }
}
