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

/* @MauticForm/Result/_list.html.twig */
class __TwigTemplate_47b69b0c4f39f0f956db2e8f28436e84 extends Template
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
        // line 13
        $context["formId"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), "id", [], "any", false, false, false, 13);
        // line 14
        yield "<div class=\"table-responsive table-responsive-force\">
    <table class=\"table table-hover formresult-list\" id=\"formResultTable\">
        <thead>
            <tr>
                ";
        // line 18
        if ((($tmp = (isset($context["canDelete"]) || array_key_exists("canDelete", $context) ? $context["canDelete"] : (function () { throw new RuntimeError('Variable "canDelete" does not exist.', 18, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 19
            yield "                  ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#formResultTable"]);
            // line 22
            yield "
                ";
        }
        // line 24
        yield "
                ";
        // line 25
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => ("formresult." .         // line 26
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 26, $this->source); })())), "orderBy" => "s.id", "text" => "mautic.form.report.submission.id", "class" => "col-formresult-id", "filterBy" => "s.id"]);
        // line 31
        yield "

                ";
        // line 33
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => ("formresult." .         // line 34
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 34, $this->source); })())), "orderBy" => "s.lead_id", "text" => "mautic.lead.report.contact_id", "class" => "col-formresult-lead-id", "filterBy" => "s.lead_id"]);
        // line 39
        yield "

                ";
        // line 41
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => ("formresult." .         // line 42
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 42, $this->source); })())), "orderBy" => "s.date_submitted", "text" => "mautic.form.result.thead.date", "class" => "col-formresult-date", "default" => true, "filterBy" => "s.date_submitted", "dataToggle" => "date"]);
        // line 49
        yield "

                ";
        // line 51
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => ("formresult." .         // line 52
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 52, $this->source); })())), "orderBy" => "i.ip_address", "text" => "mautic.core.ipaddress", "class" => "col-formresult-ip", "filterBy" => "i.ip_address"]);
        // line 57
        yield "

                ";
        // line 59
        $context["fields"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 59, $this->source); })()), "fields", [], "any", false, false, false, 59);
        // line 60
        yield "                ";
        $context["fieldCount"] = (((($tmp = (isset($context["canDelete"]) || array_key_exists("canDelete", $context) ? $context["canDelete"] : (function () { throw new RuntimeError('Variable "canDelete" does not exist.', 60, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (4) : (3));
        // line 61
        yield "                ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 61, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["f"]) {
            // line 62
            yield "                    ";
            if ((!CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["f"], "type", [], "any", false, false, false, 62), (isset($context["viewOnlyFields"]) || array_key_exists("viewOnlyFields", $context) ? $context["viewOnlyFields"] : (function () { throw new RuntimeError('Variable "viewOnlyFields" does not exist.', 62, $this->source); })())) && (true == CoreExtension::getAttribute($this->env, $this->source, $context["f"], "saveResult", [], "any", false, false, false, 62)))) {
                // line 63
                yield "                      ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => ("formresult." .                 // line 64
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 64, $this->source); })())), "orderBy" => ("r." . CoreExtension::getAttribute($this->env, $this->source,                 // line 65
$context["f"], "alias", [], "any", false, false, false, 65)), "text" => CoreExtension::getAttribute($this->env, $this->source,                 // line 66
$context["f"], "label", [], "any", false, false, false, 66), "class" => ("col-formresult-field col-formresult-field" . CoreExtension::getAttribute($this->env, $this->source,                 // line 67
$context["f"], "id", [], "any", false, false, false, 67)), "filterBy" => ("r." . CoreExtension::getAttribute($this->env, $this->source,                 // line 68
$context["f"], "alias", [], "any", false, false, false, 68))]);
                // line 69
                yield "
                      ";
                // line 70
                $context["fieldCount"] = ((isset($context["fieldCount"]) || array_key_exists("fieldCount", $context) ? $context["fieldCount"] : (function () { throw new RuntimeError('Variable "fieldCount" does not exist.', 70, $this->source); })()) + 1);
                // line 71
                yield "                    ";
            }
            // line 72
            yield "                ";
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
        unset($context['_seq'], $context['_key'], $context['f'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 73
        yield "            </tr>
        </thead>
        <tbody>
        ";
        // line 76
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 76, $this->source); })())) > 0)) {
            // line 77
            yield "          ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 77, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 78
                yield "              ";
                $context["item"] = Twig\Extension\CoreExtension::merge($context["item"], ["name" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.results.name", ["%id%" => CoreExtension::getAttribute($this->env, $this->source,                 // line 79
$context["item"], "id", [], "any", false, false, false, 79)])]);
                // line 81
                yield "              <tr>
                  ";
                // line 82
                if ((($tmp = (isset($context["canDelete"]) || array_key_exists("canDelete", $context) ? $context["canDelete"] : (function () { throw new RuntimeError('Variable "canDelete" does not exist.', 82, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 83
                    yield "                  <td>
                      ";
                    // line 84
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                     // line 85
$context["item"], "templateButtons" => ["delete" =>                     // line 86
(isset($context["canDelete"]) || array_key_exists("canDelete", $context) ? $context["canDelete"] : (function () { throw new RuntimeError('Variable "canDelete" does not exist.', 86, $this->source); })())], "route" => "mautic_form_results_action", "langVar" => "form.results", "query" => ["formId" =>                     // line 89
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 89, $this->source); })()), "objectAction" => "delete"]]);
                    // line 90
                    yield "
                  </td>
                  ";
                }
                // line 93
                yield "
                  <td>";
                // line 94
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 94));
                yield "</td>
                  <td>
                      ";
                // line 96
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "leadId", [], "any", true, true, false, 96) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "leadId", [], "any", false, false, false, 96)))) {
                    // line 97
                    yield "                        <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "leadId", [], "any", false, false, false, 97)]), "html", null, true);
                    yield "\" data-toggle=\"ajax\">
                            ";
                    // line 98
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "leadId", [], "any", false, false, false, 98));
                    yield "
                        </a>
                      ";
                }
                // line 101
                yield "                  </td>
                  <td>";
                // line 102
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFull(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "dateSubmitted", [], "array", false, false, false, 102), "UTC");
                yield "</td>
                  <td>";
                // line 103
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "ipAddress", [], "array", false, false, false, 103));
                yield "</td>
                  ";
                // line 104
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "results", [], "any", false, false, false, 104));
                foreach ($context['_seq'] as $context["key"] => $context["r"]) {
                    // line 105
                    yield "                      ";
                    $context["isTextarea"] = ("textarea" == CoreExtension::getAttribute($this->env, $this->source, $context["r"], "type", [], "any", false, false, false, 105));
                    // line 106
                    yield "                      <td ";
                    if ((($tmp = (isset($context["isTextarea"]) || array_key_exists("isTextarea", $context) ? $context["isTextarea"] : (function () { throw new RuntimeError('Variable "isTextarea" does not exist.', 106, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "class=\"long-text\"";
                    }
                    yield ">
                          ";
                    // line 107
                    if ((($tmp = (isset($context["isTextarea"]) || array_key_exists("isTextarea", $context) ? $context["isTextarea"] : (function () { throw new RuntimeError('Variable "isTextarea" does not exist.', 107, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 108
                        yield "                              ";
                        yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "value", [], "any", false, false, false, 108)));
                        yield "
                          ";
                    } elseif (("file" == CoreExtension::getAttribute($this->env, $this->source,                     // line 109
$context["r"], "type", [], "any", false, false, false, 109))) {
                        // line 110
                        yield "                              <a href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_file_download", ["submissionId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "array", false, false, false, 110), "field" => $context["key"]]), "html", null, true);
                        yield "\">
                                  ";
                        // line 111
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "value", [], "any", false, false, false, 111));
                        yield "
                              </a>
                          ";
                    } else {
                        // line 114
                        yield "                              ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "value", [], "any", false, false, false, 114));
                        yield "
                          ";
                    }
                    // line 116
                    yield "                      </td>
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['key'], $context['r'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 118
                yield "              </tr>
          ";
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
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 120
            yield "        ";
        } else {
            // line 121
            yield "            <tr>
                <td colspan=\"";
            // line 122
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["fieldCount"]) || array_key_exists("fieldCount", $context) ? $context["fieldCount"] : (function () { throw new RuntimeError('Variable "fieldCount" does not exist.', 122, $this->source); })()), "html", null, true);
            yield "\">
                    ";
            // line 123
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
            yield "
                </td>
            </tr>
        ";
        }
        // line 127
        yield "        </tbody>
    </table>
</div>
<div class=\"panel-footer\">
    ";
        // line 131
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" =>         // line 132
(isset($context["totalCount"]) || array_key_exists("totalCount", $context) ? $context["totalCount"] : (function () { throw new RuntimeError('Variable "totalCount" does not exist.', 132, $this->source); })()), "page" =>         // line 133
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 133, $this->source); })()), "limit" =>         // line 134
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 134, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_results", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,         // line 135
(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 135, $this->source); })()), "id", [], "any", false, false, false, 135)]), "sessionVar" => ("formresult." .         // line 136
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 136, $this->source); })()))]);
        // line 137
        yield "
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticForm/Result/_list.html.twig";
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
        return array (  317 => 137,  315 => 136,  314 => 135,  313 => 134,  312 => 133,  311 => 132,  310 => 131,  304 => 127,  297 => 123,  293 => 122,  290 => 121,  287 => 120,  272 => 118,  265 => 116,  259 => 114,  253 => 111,  248 => 110,  246 => 109,  241 => 108,  239 => 107,  232 => 106,  229 => 105,  225 => 104,  221 => 103,  217 => 102,  214 => 101,  208 => 98,  203 => 97,  201 => 96,  196 => 94,  193 => 93,  188 => 90,  186 => 89,  185 => 86,  184 => 85,  183 => 84,  180 => 83,  178 => 82,  175 => 81,  173 => 79,  171 => 78,  153 => 77,  151 => 76,  146 => 73,  132 => 72,  129 => 71,  127 => 70,  124 => 69,  122 => 68,  121 => 67,  120 => 66,  119 => 65,  118 => 64,  116 => 63,  113 => 62,  95 => 61,  92 => 60,  90 => 59,  86 => 57,  84 => 52,  83 => 51,  79 => 49,  77 => 42,  76 => 41,  72 => 39,  70 => 34,  69 => 33,  65 => 31,  63 => 26,  62 => 25,  59 => 24,  55 => 22,  52 => 19,  50 => 18,  44 => 14,  42 => 13,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Result/_list.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Result/_list.html.twig");
    }
}
