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

/* @MauticReport/Report/_list.html.twig */
class __TwigTemplate_01e7fdf03bc9f83691d92d88bafc2c9f extends Template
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
        if ((($tmp = Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 1, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "    <div class=\"table-responsive panel-collapse pull out page-list\">
        <table class=\"table table-hover report-list\" id=\"reportTable\">
            <thead>
            <tr>
                ";
            // line 6
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#reportTable"]);
            // line 9
            yield "

                ";
            // line 11
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "report", "orderBy" => "r.name", "text" => "mautic.core.name", "class" => "col-report-name"]);
            // line 16
            yield "

                ";
            // line 18
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "report", "text" => "mautic.report.report.form.source", "class" => "visible-lg col-email-source"]);
            // line 22
            yield "

                ";
            // line 24
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "report", "orderBy" => "r.dateAdded", "text" => "mautic.lead.import.label.dateAdded", "class" => "visible-lg col-report-dateAdded"]);
            // line 31
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "report", "orderBy" => "r.dateModified", "dir" => "DESC", "text" => "mautic.lead.import.label.dateModified", "class" => "visible-lg col-report-dateModified", "default" => true]);
            // line 40
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "report", "orderBy" => "r.createdByUser", "text" => "mautic.core.createdby", "class" => "visible-lg col-report-createdByUser"]);
            // line 45
            yield "

                ";
            // line 47
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "report", "orderBy" => "r.id", "text" => "mautic.core.id", "class" => "col-report-id visible-md visible-lg"]);
            // line 52
            yield "
            </tr>
            </thead>
            <tbody>
            ";
            // line 56
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 56, $this->source); })()));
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
                // line 57
                yield "                <tr>
                    <td>
                        ";
                // line 59
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isScheduled", [], "any", false, false, false, 59)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 60
                    yield "                          ";
                    $context["customButtons"] = [["attr" => ["data-toggle" => "ajaxmodal", "data-target" => "#AssetPreviewModal", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_report_schedule", ["reportId" => CoreExtension::getAttribute($this->env, $this->source,                     // line 65
$context["item"], "id", [], "any", false, false, false, 65)])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.report.export.and.send"), "iconClass" => "ri-send-plane-line"]];
                    // line 71
                    yield "                        ";
                }
                // line 72
                yield "                        ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 73
$context["item"], "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 75
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 75, $this->source); })()), "report:reports:editown", [], "array", false, false, false, 75), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 75, $this->source); })()), "report:reports:editother", [], "array", false, false, false, 75), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "createdBy", [], "any", false, false, false, 75)), "clone" => CoreExtension::getAttribute($this->env, $this->source,                 // line 76
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 76, $this->source); })()), "report:reports:create", [], "array", false, false, false, 76), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 77
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 77, $this->source); })()), "report:reports:deleteown", [], "array", false, false, false, 77), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 77, $this->source); })()), "report:reports:deleteother", [], "array", false, false, false, 77), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "createdBy", [], "any", false, false, false, 77))], "routeBase" => "report", "langVar" => "report.report", "customButtons" => ((                // line 81
array_key_exists("customButtons", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 81, $this->source); })()), [])) : ([]))]);
                // line 82
                yield "
                    </td>
                    <td>
                        <div>
                            ";
                // line 86
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" => $context["item"], "model" => "report.report"]);
                yield "
                            <a href=\"";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_report_view", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 87)]), "html", null, true);
                yield "\" data-toggle=\"ajax\">
                                ";
                // line 88
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 88));
                yield "
                            </a>
                            ";
                // line 90
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isScheduled", [], "any", false, false, false, 90)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 91
                    yield "                                <label class=\"control-label\" data-toggle=\"tooltip\"
                                       data-container=\"body\" data-placement=\"top\" title=\"\"
                                       data-original-title=\"";
                    // line 93
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.report.is.scheduled"), "html", null, true);
                    yield "\">
                                    <i class=\"ri-fw ri-send-plane-line\"></i></label>
                            ";
                }
                // line 96
                yield "                        </div>
                        ";
                // line 97
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "description", [], "any", false, false, false, 97)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 98
                    yield "                            <div class=\"text-secondary mt-4\">
                                <small>";
                    // line 99
                    yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "description", [], "any", false, false, false, 99));
                    yield "</small>
                            </div>
                        ";
                }
                // line 102
                yield "                    </td>

                    <td>";
                // line 104
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["model"] ?? null), "getTableData", [], "method", false, true, false, 104), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getSource", [], "method", false, false, false, 104), [], "array", false, true, false, 104), "display_name", [], "array", true, true, false, 104) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["model"]) || array_key_exists("model", $context) ? $context["model"] : (function () { throw new RuntimeError('Variable "model" does not exist.', 104, $this->source); })()), "getTableData", [], "method", false, false, false, 104), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getSource", [], "method", false, false, false, 104), [], "array", false, false, false, 104), "display_name", [], "array", false, false, false, 104)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["model"]) || array_key_exists("model", $context) ? $context["model"] : (function () { throw new RuntimeError('Variable "model" does not exist.', 104, $this->source); })()), "getTableData", [], "method", false, false, false, 104), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getSource", [], "method", false, false, false, 104), [], "array", false, false, false, 104), "display_name", [], "array", false, false, false, 104)) : (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getSource", [], "method", false, false, false, 104)))), "html", null, true);
                yield "</td>

                    <td class=\"visible-lg\" title=\"";
                // line 106
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 106)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 106))) : (""));
                yield "\">
                        ";
                // line 107
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 107)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toDate(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 107))) : (""));
                yield "
                    </td>
                    <td class=\"visible-lg\" title=\"";
                // line 109
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 109)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 109))) : (""));
                yield "\">
                        ";
                // line 110
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 110)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toDate(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 110))) : (""));
                yield "
                    </td>
                    <td class=\"visible-lg\">";
                // line 112
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getCreatedByUser", [], "method", false, false, false, 112));
                yield "</td>

                    <td class=\"visible-md visible-lg\">";
                // line 114
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 114), "html", null, true);
                yield "</td>
                </tr>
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
            // line 117
            yield "            </tbody>
        </table>
        <div class=\"panel-footer\">
            ";
            // line 120
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" =>             // line 121
(isset($context["totalItems"]) || array_key_exists("totalItems", $context) ? $context["totalItems"] : (function () { throw new RuntimeError('Variable "totalItems" does not exist.', 121, $this->source); })()), "page" =>             // line 122
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 122, $this->source); })()), "limit" =>             // line 123
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 123, $this->source); })()), "menuLinkId" => "mautic_report_index", "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_report_index"), "sessionVar" => "report"]);
            // line 127
            yield "
        </div>
    </div>
";
        } else {
            // line 131
            yield "    ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
            yield "
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticReport/Report/_list.html.twig";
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
        return array (  234 => 131,  228 => 127,  226 => 123,  225 => 122,  224 => 121,  223 => 120,  218 => 117,  201 => 114,  196 => 112,  191 => 110,  187 => 109,  182 => 107,  178 => 106,  173 => 104,  169 => 102,  163 => 99,  160 => 98,  158 => 97,  155 => 96,  149 => 93,  145 => 91,  143 => 90,  138 => 88,  134 => 87,  130 => 86,  124 => 82,  122 => 81,  121 => 77,  120 => 76,  119 => 75,  118 => 73,  116 => 72,  113 => 71,  111 => 65,  109 => 60,  107 => 59,  103 => 57,  86 => 56,  80 => 52,  78 => 47,  74 => 45,  72 => 40,  70 => 31,  68 => 24,  64 => 22,  62 => 18,  58 => 16,  56 => 11,  52 => 9,  50 => 6,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticReport/Report/_list.html.twig", "/var/www/html/mautic/app/bundles/ReportBundle/Resources/views/Report/_list.html.twig");
    }
}
