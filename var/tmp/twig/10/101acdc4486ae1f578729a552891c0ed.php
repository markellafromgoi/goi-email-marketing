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

/* @MauticEmail/Email/_list.html.twig */
class __TwigTemplate_00cd15c2de22688cab94e9480c065452 extends Template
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
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 1, $this->source); })())) > 0)) {
            // line 2
            yield "    <div class=\"table-responsive\">
        <table class=\"table table-hover email-list\">
            <thead>
            <tr>";
            // line 6
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true"]);
            // line 10
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "email", "orderBy" => "e.name", "text" => "mautic.core.name", "class" => "col-email-name"]);
            // line 17
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "email", "orderBy" => "c.title", "text" => "mautic.core.category", "class" => "visible-md visible-lg col-email-category"]);
            // line 24
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "email", "orderBy" => "e.template", "text" => "mautic.core.form.theme", "class" => "visible-md visible-lg col-email-template"]);
            // line 31
            yield "<th class=\"visible-sm visible-md visible-lg col-email-stats\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.stats"), "html", null, true);
            yield "</th>";
            // line 33
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "email", "orderBy" => "e.dateAdded", "text" => "mautic.lead.import.label.dateAdded", "class" => "visible-lg col-email-dateAdded"]);
            // line 40
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "email", "orderBy" => "e.dateModified", "defaultDir" => "DESC", "text" => "mautic.lead.import.label.dateModified", "class" => "visible-lg col-email-dateModified", "default" => true]);
            // line 49
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "email", "orderBy" => "e.createdByUser", "text" => "mautic.core.createdby", "class" => "visible-lg col-email-createdByUser"]);
            // line 56
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "email", "orderBy" => "e.id", "text" => "mautic.core.id", "class" => "visible-md visible-lg col-email-id"]);
            // line 62
            yield "</tr>
            </thead>
            <tbody>
            ";
            // line 65
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 65, $this->source); })()));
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
                // line 66
                yield "                ";
                $context["hasTranslations"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isTranslation", [true], "method", false, false, false, 66);
                // line 67
                yield "                ";
                $context["hasChildrenTranslations"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "hasTranslations", [], "method", false, false, false, 67);
                // line 68
                yield "                ";
                $context["hasVariants"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isVariant", [true], "method", false, false, false, 68);
                // line 69
                yield "                ";
                $context["hasChildrenVariants"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "hasVariants", [], "method", false, false, false, 69);
                // line 70
                yield "                ";
                $context["type"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getEmailType", [], "method", false, false, false, 70);
                // line 71
                yield "                ";
                $context["hasDraft"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "hasDraft", [], "method", false, false, false, 71);
                // line 72
                yield "                ";
                $context["mauticTemplateVars"] = Twig\Extension\CoreExtension::merge($context, ["item" => $context["item"]]);
                // line 73
                yield "                <tr id=\"row_email_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 73), "html", null, true);
                yield "\">
                    <td>
                        ";
                // line 75
                $context["edit"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 76
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 76, $this->source); })()), "email:emails:editown", [], "array", false, false, false, 76), CoreExtension::getAttribute($this->env, $this->source,                 // line 77
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 77, $this->source); })()), "email:emails:editother", [], "array", false, false, false, 77), CoreExtension::getAttribute($this->env, $this->source,                 // line 78
$context["item"], "getCreatedBy", [], "method", false, false, false, 78));
                // line 80
                yield "
                        ";
                // line 81
                $context["sendButton"] = ["attr" => ["data-toggle" => "ajax", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "send", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                 // line 84
$context["item"], "getId", [], "method", false, false, false, 84)])], "iconClass" => "ri-send-plane-line", "btnText" => "mautic.email.send"];
                // line 89
                yield "
                        ";
                // line 90
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isBackgroundSending", [], "method", false, false, false, 90)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 91
                    yield "                            ";
                    $context["sendButton"] = Twig\Extension\CoreExtension::merge((isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 91, $this->source); })()), ["attr" => ["href" => "javascript:void(0);", "disabled" => true], "tooltip" => "mautic.email.send.disabled", "btnClass" => "disabled"]);
                    // line 99
                    yield "                        ";
                }
                // line 100
                yield "
                        ";
                // line 101
                $context["previewButton"] = ["attr" => ["class" => "btn btn-ghost btn-sm btn-nospin", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("mautic_email_preview", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,                 // line 104
$context["item"], "getId", [], "method", false, false, false, 104)]), "target" => "_blank", "data-toggle" => ""], "iconClass" => "ri-external-link-line", "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.open_link"), "priority" => 100];
                // line 112
                yield "
                        ";
                // line 113
                $context["customButtons"] = ((("list" == (isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 113, $this->source); })()))) ? ([(isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 113, $this->source); })()), (isset($context["previewButton"]) || array_key_exists("previewButton", $context) ? $context["previewButton"] : (function () { throw new RuntimeError('Variable "previewButton" does not exist.', 113, $this->source); })())]) : ([(isset($context["previewButton"]) || array_key_exists("previewButton", $context) ? $context["previewButton"] : (function () { throw new RuntimeError('Variable "previewButton" does not exist.', 113, $this->source); })())]));
                // line 115
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 116
$context["item"], "templateButtons" => ["edit" =>                 // line 118
(isset($context["edit"]) || array_key_exists("edit", $context) ? $context["edit"] : (function () { throw new RuntimeError('Variable "edit" does not exist.', 118, $this->source); })()), "clone" => CoreExtension::getAttribute($this->env, $this->source,                 // line 119
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 119, $this->source); })()), "email:emails:create", [], "array", false, false, false, 119), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 121
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 121, $this->source); })()), "email:emails:deleteown", [], "array", false, false, false, 121), CoreExtension::getAttribute($this->env, $this->source,                 // line 122
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 122, $this->source); })()), "email:emails:deleteother", [], "array", false, false, false, 122), CoreExtension::getAttribute($this->env, $this->source,                 // line 123
$context["item"], "getCreatedBy", [], "method", false, false, false, 123)), "abtest" => (((!                // line 125
(isset($context["hasVariants"]) || array_key_exists("hasVariants", $context) ? $context["hasVariants"] : (function () { throw new RuntimeError('Variable "hasVariants" does not exist.', 125, $this->source); })())) && (isset($context["edit"]) || array_key_exists("edit", $context) ? $context["edit"] : (function () { throw new RuntimeError('Variable "edit" does not exist.', 125, $this->source); })())) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 125, $this->source); })()), "email:emails:create", [], "array", false, false, false, 125))], "routeBase" => "email", "customButtons" =>                 // line 128
(isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 128, $this->source); })())]);
                // line 130
                yield "</td>
                    <td>
                        <div>";
                // line 133
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" =>                 // line 134
$context["item"], "model" => "email", "status" => CoreExtension::getAttribute($this->env, $this->source,                 // line 136
$context["item"], "getSendingStatus", [], "method", false, false, false, 136)]);
                // line 138
                yield "<a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 138)]), "html", null, true);
                yield "\"
                               data-toggle=\"ajax\">
                                ";
                // line 140
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getName", [], "method", false, false, false, 140), "html", null, true);
                yield "
                                ";
                // line 141
                if (((isset($context["hasChildrenVariants"]) || array_key_exists("hasChildrenVariants", $context) ? $context["hasChildrenVariants"] : (function () { throw new RuntimeError('Variable "hasChildrenVariants" does not exist.', 141, $this->source); })()) > 0)) {
                    // line 142
                    yield "                                    <span data-toggle=\"tooltip\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.icon_tooltip.ab_test.has.children"), "html", null, true);
                    yield "\"><i class=\"ri-fw ri-organization-chart fs-14\"></i></span>
                                ";
                }
                // line 144
                yield "                                ";
                if ((($tmp = (isset($context["hasVariants"]) || array_key_exists("hasVariants", $context) ? $context["hasVariants"] : (function () { throw new RuntimeError('Variable "hasVariants" does not exist.', 144, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 145
                    yield "                                  <span data-toggle=\"tooltip\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.icon_tooltip.ab_test.has.parent"), "html", null, true);
                    yield "\"><i class=\"ri-fw ri-a-b fs-14\"></i></span>
                                ";
                }
                // line 147
                yield "                                ";
                if (((isset($context["hasChildrenTranslations"]) || array_key_exists("hasChildrenTranslations", $context) ? $context["hasChildrenTranslations"] : (function () { throw new RuntimeError('Variable "hasChildrenTranslations" does not exist.', 147, $this->source); })()) > 0)) {
                    // line 148
                    yield "                                    <span data-toggle=\"tooltip\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.icon_tooltip.has.children.translation"), "html", null, true);
                    yield "\"><i class=\"ri-fw ri-translate fs-14\"></i></span>
                                ";
                }
                // line 150
                yield "                                ";
                if ((($tmp = (isset($context["hasTranslations"]) || array_key_exists("hasTranslations", $context) ? $context["hasTranslations"] : (function () { throw new RuntimeError('Variable "hasTranslations" does not exist.', 150, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 151
                    yield "                                  <span data-toggle=\"tooltip\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.icon_tooltip.has.parent.translation"), "html", null, true);
                    yield "\"><i class=\"ri-fw ri-translate-2 fs-14\"></i></span>
                                ";
                }
                // line 153
                yield "                                ";
                if (("list" == (isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 153, $this->source); })()))) {
                    // line 154
                    yield "                                  <span data-toggle=\"tooltip\"title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.icon_tooltip.list_email"), "html", null, true);
                    yield "\"><i class=\"ri-pie-chart-line fs-14\"></i></span>
                                ";
                }
                // line 156
                yield "                                ";
                if (((isset($context["isDraftEnabled"]) || array_key_exists("isDraftEnabled", $context) ? $context["isDraftEnabled"] : (function () { throw new RuntimeError('Variable "isDraftEnabled" does not exist.', 156, $this->source); })()) && (isset($context["hasDraft"]) || array_key_exists("hasDraft", $context) ? $context["hasDraft"] : (function () { throw new RuntimeError('Variable "hasDraft" does not exist.', 156, $this->source); })()))) {
                    // line 157
                    yield "                                <span data-toggle=\"tooltip\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.icon_tooltip.has_draft"), "html", null, true);
                    yield "\">
                                    <i class=\"fa fa-fw fa-file\"></i>
                                </span>
                                ";
                }
                // line 161
                yield "                                ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("email.name", (isset($context["mauticTemplateVars"]) || array_key_exists("mauticTemplateVars", $context) ? $context["mauticTemplateVars"] : (function () { throw new RuntimeError('Variable "mauticTemplateVars" does not exist.', 161, $this->source); })()));
                yield "
                            </a>
                            ";
                // line 163
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig");
                yield "
                        </div>
                        ";
                // line 165
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDescription", [], "method", false, false, false, 165))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 166
                    yield "                            <div class=\"text-secondary mt-4\">
                                <small>";
                    // line 167
                    yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDescription", [], "method", false, false, false, 167));
                    yield "</small>
                            </div>
                        ";
                }
                // line 170
                yield "                    </td>
                    <td class=\"visible-md visible-lg\">
                        ";
                // line 172
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--expanded.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "category", [], "any", false, false, false, 172)]);
                yield "
                    </td>
                    <td class=\"visible-md visible-lg\">
                        ";
                // line 175
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getTemplate", [], "method", false, false, false, 175)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 176
                    yield "                            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemeExtension']->getThemeName(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getTemplate", [], "method", false, false, false, 176)), "html", null, true);
                    yield "
                        ";
                } else {
                    // line 178
                    yield "                            <span class=\"text-muted\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.form.default"), "html", null, true);
                    yield "</span>
                        ";
                }
                // line 180
                yield "                    </td>
                    <td class=\"visible-sm visible-md visible-lg col-stats\" data-stats=\"";
                // line 181
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 181), "html", null, true);
                yield "\">
                        ";
                // line 182
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("email.stats.above", (isset($context["mauticTemplateVars"]) || array_key_exists("mauticTemplateVars", $context) ? $context["mauticTemplateVars"] : (function () { throw new RuntimeError('Variable "mauticTemplateVars" does not exist.', 182, $this->source); })()));
                yield "
                        <span class=\"mt-xs label label-warm-gray";
                // line 183
                yield ((((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getPendingCount", [], "method", false, false, false, 183) > 0) && ("list" == CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getEmailType", [], "method", false, false, false, 183)))) ? ("") : (" hide"));
                yield "\"
                              id=\"pending-";
                // line 184
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 184), "html", null, true);
                yield "\"
                              data-toggle=\"tooltip\"
                              title=\"";
                // line 186
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.leadcount.tooltip"), "html", null, true);
                yield "\">
                          <i class=\"ri-more-fill\"></i><a href=\"";
                // line 187
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_pending") . ":") . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 187))]), "html", null, true);
                yield "\">
                              ";
                // line 188
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.leadcount", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getPendingCount", [], "method", false, false, false, 188)]), "html", null, true);
                yield "
                          </a>
                        </span>
                        <span class=\"mt-xs label label-magenta";
                // line 191
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getQueuedCount", [], "method", false, false, false, 191) > 0)) ? ("") : (" hide"));
                yield "\"
                              id=\"queued-";
                // line 192
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 192), "html", null, true);
                yield "\"
                              data-toggle=\"tooltip\"
                              title=\"";
                // line 194
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.queued.tooltip"), "html", null, true);
                yield "\">
                          <i class=\"ri-mail-send-line\"></i><a href=\"";
                // line 195
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_queued") . ":") . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 195))]), "html", null, true);
                yield "\">
                              ";
                // line 196
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.queuedcount", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getQueuedCount", [], "method", false, false, false, 196)]), "html", null, true);
                yield "
                          </a>
                        </span>
                        <span class=\"mt-xs label label-blue\" id=\"sent-count-";
                // line 199
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 199), "html", null, true);
                yield "\">
                            <i class=\"ri-mail-unread-line\"></i><a href=\"";
                // line 200
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_sent") . ":") . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 200))]), "html", null, true);
                yield "\"
                             data-toggle=\"tooltip\"
                             title=\"";
                // line 202
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.tooltip"), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.sentcount", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getSentCount", [true], "method", false, false, false, 202)]), "html", null, true);
                yield "</a>
                        </span>
                        <span class=\"mt-xs label label-teal\" id=\"read-count-";
                // line 204
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 204), "html", null, true);
                yield "\">
                            <i class=\"ri-mail-open-line\"></i><a href=\"";
                // line 205
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_read") . ":") . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 205))]), "html", null, true);
                yield "\"
                             data-toggle=\"tooltip\"
                             title=\"";
                // line 207
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.tooltip"), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.readcount", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getReadCount", [true], "method", false, false, false, 207)]), "html", null, true);
                yield "</a>
                             <span id=\"read-percent-";
                // line 208
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 208), "html", null, true);
                yield "\">
                                (";
                // line 209
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getReadPercentage", [true], "method", false, false, false, 209), "html", null, true);
                yield "%)
                            </span>
                        </span>

                        ";
                // line 213
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("email.stats", (isset($context["mauticTemplateVars"]) || array_key_exists("mauticTemplateVars", $context) ? $context["mauticTemplateVars"] : (function () { throw new RuntimeError('Variable "mauticTemplateVars" does not exist.', 213, $this->source); })()));
                yield "
                        ";
                // line 214
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("email.stats.below", (isset($context["mauticTemplateVars"]) || array_key_exists("mauticTemplateVars", $context) ? $context["mauticTemplateVars"] : (function () { throw new RuntimeError('Variable "mauticTemplateVars" does not exist.', 214, $this->source); })()));
                yield "
                    </td>
                    <td class=\"visible-lg\" title=\"";
                // line 216
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 216)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 216))) : (""));
                yield "\">
                        ";
                // line 217
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 217)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toDate(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "method", false, false, false, 217))) : (""));
                yield "
                    </td>
                    <td class=\"visible-lg\" title=\"";
                // line 219
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 219)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 219))) : (""));
                yield "\">
                        ";
                // line 220
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 220)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toDate(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "method", false, false, false, 220))) : (""));
                yield "
                    </td>
                    <td class=\"visible-lg\">";
                // line 222
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getCreatedByUser", [], "method", false, false, false, 222));
                yield "</td>
                    <td class=\"visible-md visible-lg\">";
                // line 223
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 223), "html", null, true);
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
            // line 226
            yield "            </tbody>
        </table>
    </div>
    <div class=\"panel-footer\">";
            // line 230
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" =>             // line 231
(isset($context["totalItems"]) || array_key_exists("totalItems", $context) ? $context["totalItems"] : (function () { throw new RuntimeError('Variable "totalItems" does not exist.', 231, $this->source); })()), "page" =>             // line 232
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 232, $this->source); })()), "limit" =>             // line 233
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 233, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_index"), "sessionVar" => "email"]);
            // line 237
            yield "</div>
";
        } else {
            // line 239
            yield "    ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 239, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 240
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
            } else {
                // line 242
                yield "        <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
            ";
                // line 243
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 244
                    yield "                <div class=\"mt-32 mb-md\">
                    ";
                    // line 245
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 245)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "mail--verse", "size" => "80"]));
                    // line 249
                    yield "                </div>                
            ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 251
                yield "
            ";
                // line 252
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => "mautic.email.contentblock.heading", "subheading" => "mautic.email.contentblock.subheading", "copy" => "mautic.email.contentblock.copy", "childContainer" =>                 // line 256
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 256, $this->source); })())]);
                // line 257
                yield "
        </div>
    ";
            }
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticEmail/Email/_list.html.twig";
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
        return array (  468 => 257,  466 => 256,  465 => 252,  462 => 251,  457 => 249,  455 => 245,  452 => 244,  450 => 243,  447 => 242,  444 => 240,  441 => 239,  437 => 237,  435 => 233,  434 => 232,  433 => 231,  432 => 230,  427 => 226,  410 => 223,  406 => 222,  401 => 220,  397 => 219,  392 => 217,  388 => 216,  383 => 214,  379 => 213,  372 => 209,  368 => 208,  362 => 207,  357 => 205,  353 => 204,  346 => 202,  341 => 200,  337 => 199,  331 => 196,  327 => 195,  323 => 194,  318 => 192,  314 => 191,  308 => 188,  304 => 187,  300 => 186,  295 => 184,  291 => 183,  287 => 182,  283 => 181,  280 => 180,  274 => 178,  268 => 176,  266 => 175,  260 => 172,  256 => 170,  250 => 167,  247 => 166,  245 => 165,  240 => 163,  234 => 161,  226 => 157,  223 => 156,  217 => 154,  214 => 153,  208 => 151,  205 => 150,  199 => 148,  196 => 147,  190 => 145,  187 => 144,  181 => 142,  179 => 141,  175 => 140,  169 => 138,  167 => 136,  166 => 134,  165 => 133,  161 => 130,  159 => 128,  158 => 125,  157 => 123,  156 => 122,  155 => 121,  154 => 119,  153 => 118,  152 => 116,  151 => 115,  149 => 113,  146 => 112,  144 => 104,  143 => 101,  140 => 100,  137 => 99,  134 => 91,  132 => 90,  129 => 89,  127 => 84,  126 => 81,  123 => 80,  121 => 78,  120 => 77,  119 => 76,  118 => 75,  112 => 73,  109 => 72,  106 => 71,  103 => 70,  100 => 69,  97 => 68,  94 => 67,  91 => 66,  74 => 65,  69 => 62,  67 => 56,  65 => 49,  63 => 40,  61 => 33,  57 => 31,  55 => 24,  53 => 17,  51 => 10,  49 => 6,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticEmail/Email/_list.html.twig", "/var/www/html/mautic/app/bundles/EmailBundle/Resources/views/Email/_list.html.twig");
    }
}
