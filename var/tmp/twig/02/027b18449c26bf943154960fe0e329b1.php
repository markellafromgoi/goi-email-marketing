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

/* @MauticForm/Form/details.html.twig */
class __TwigTemplate_11ecde397432688c8adab82bb617d90a extends Template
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
            'preHeader' => [$this, 'block_preHeader'],
            'headerTitle' => [$this, 'block_headerTitle'],
            'actions' => [$this, 'block_actions'],
            'publishStatus' => [$this, 'block_publishStatus'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 16
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 16);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 18
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "form";
        yield from [];
    }

    // line 20
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 21
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 22
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 22, $this->source); })()), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 24
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 24, $this->source); })()), "form:forms:viewown", [], "array", false, false, false, 24), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 24, $this->source); })()), "form:forms:viewother", [], "array", false, false, false, 24), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 24, $this->source); })()), "createdBy", [], "any", false, false, false, 24))], "routeBase" => "form", "langVar" => "form", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.forms")]);
        // line 29
        yield "
";
        // line 30
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 30, $this->source); })()), "category", [], "any", false, false, false, 30)]);
        yield "
";
        // line 31
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig", ["item" => (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 31, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 34
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 34, $this->source); })()), "name", [], "any", false, false, false, 34), "html", null, true);
        yield from [];
    }

    // line 36
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 37
        yield "    ";
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 38
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 38, $this->source); })()), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 40
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 40, $this->source); })()), "form:forms:editown", [], "array", false, false, false, 40), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 40, $this->source); })()), "form:forms:editother", [], "array", false, false, false, 40), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 40, $this->source); })()), "createdBy", [], "any", false, false, false, 40)), "clone" => CoreExtension::getAttribute($this->env, $this->source,         // line 41
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 41, $this->source); })()), "form:forms:create", [], "array", false, false, false, 41), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 42
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 42, $this->source); })()), "form:forms:deleteown", [], "array", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 42, $this->source); })()), "form:forms:deleteother", [], "array", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 42, $this->source); })()), "createdBy", [], "any", false, false, false, 42))], "routeBase" => "form", "langVar" => "form", "customButtons" => [["attr" => ["data-toggle" => "", "target" => "_blank", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_action", ["objectAction" => "preview", "objectId" => CoreExtension::getAttribute($this->env, $this->source,         // line 51
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 51, $this->source); })()), "id", [], "any", false, false, false, 51)])], "iconClass" => "ri-camera-3-line", "btnText" => "mautic.form.form.preview", "btnClass" => "btn btn-ghost btn-nospin"], ["attr" => ["data-toggle" => "ajax", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_action", ["objectAction" => "results", "objectId" => CoreExtension::getAttribute($this->env, $this->source,         // line 60
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 60, $this->source); })()), "id", [], "any", false, false, false, 60)])], "iconClass" => "ri-database-line", "btnText" => "mautic.form.form.results"]]]);
        // line 66
        yield "
";
        yield from [];
    }

    // line 69
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 70
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" =>         // line 71
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 71, $this->source); })()), "status" => "available"]);
        // line 75
        $context["showNoIndex"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["activeForm"] ?? null), "noIndex", [], "any", true, true, false, 75) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 75, $this->source); })()), "noIndex", [], "any", false, false, false, 75) == 1));
        // line 76
        yield "    ";
        $context["showKiosk"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["activeForm"] ?? null), "inKioskMode", [], "any", true, true, false, 76) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 76, $this->source); })()), "inKioskMode", [], "any", false, false, false, 76) == 1));
        // line 77
        yield "    ";
        $context["showLanguage"] = (CoreExtension::getAttribute($this->env, $this->source, ($context["activeForm"] ?? null), "language", [], "any", true, true, false, 77) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 77, $this->source); })()), "language", [], "any", false, false, false, 77)));
        // line 78
        yield "
    ";
        // line 79
        if ((((isset($context["showNoIndex"]) || array_key_exists("showNoIndex", $context) ? $context["showNoIndex"] : (function () { throw new RuntimeError('Variable "showNoIndex" does not exist.', 79, $this->source); })()) || (isset($context["showKiosk"]) || array_key_exists("showKiosk", $context) ? $context["showKiosk"] : (function () { throw new RuntimeError('Variable "showKiosk" does not exist.', 79, $this->source); })())) || (isset($context["showLanguage"]) || array_key_exists("showLanguage", $context) ? $context["showLanguage"] : (function () { throw new RuntimeError('Variable "showLanguage" does not exist.', 79, $this->source); })()))) {
            // line 80
            yield "        <div class=\"label__divider\"></div>
    ";
        }
        // line 82
        yield "
    ";
        // line 83
        $context["tags"] = [];
        // line 84
        yield "
    ";
        // line 85
        if ((($tmp = (isset($context["showNoIndex"]) || array_key_exists("showNoIndex", $context) ? $context["showNoIndex"] : (function () { throw new RuntimeError('Variable "showNoIndex" does not exist.', 85, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 86
            yield "        ";
            $context["tags"] = Twig\Extension\CoreExtension::merge((isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 86, $this->source); })()), [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.tag.search_index.disabled"), "icon" => "ri-eye-off-fill", "color" => "blue", "icon_only" => true]]);
            // line 92
            yield "    ";
        }
        // line 93
        yield "
    ";
        // line 94
        if ((($tmp = (isset($context["showKiosk"]) || array_key_exists("showKiosk", $context) ? $context["showKiosk"] : (function () { throw new RuntimeError('Variable "showKiosk" does not exist.', 94, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 95
            yield "        ";
            $context["tags"] = Twig\Extension\CoreExtension::merge((isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 95, $this->source); })()), [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.tag.kioskmode.label"), "icon" => "ri-spy-fill", "color" => "blue", "icon_only" => true]]);
            // line 101
            yield "    ";
        }
        // line 102
        yield "
    ";
        // line 103
        if ((($tmp = (isset($context["showLanguage"]) || array_key_exists("showLanguage", $context) ? $context["showLanguage"] : (function () { throw new RuntimeError('Variable "showLanguage" does not exist.', 103, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 104
            yield "        ";
            $context["tags"] = Twig\Extension\CoreExtension::merge((isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 104, $this->source); })()), [["label" => $this->extensions['Mautic\CoreBundle\Twig\Extension\LanguageExtension']->getLanguageName(CoreExtension::getAttribute($this->env, $this->source,             // line 105
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 105, $this->source); })()), "language", [], "method", false, false, false, 105)), "icon" => "ri-translate-2", "color" => "warm-gray", "attributes" => ["data-toggle" => "tooltip", "data-placement" => "top", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.language")]]]);
            // line 114
            yield "    ";
        }
        // line 115
        yield "
    ";
        // line 116
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 116, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 117
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 117)->unwrap()->yield(CoreExtension::merge($context, ["tags" => (isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 117, $this->source); })())]));
            // line 118
            yield "    ";
        }
        yield from [];
    }

    // line 121
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 122
        $context["showActions"] = Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["activeFormActions"]) || array_key_exists("activeFormActions", $context) ? $context["activeFormActions"] : (function () { throw new RuntimeError('Variable "activeFormActions" does not exist.', 122, $this->source); })()));
        // line 123
        $context["previewUrl"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("mautic_form_action", ["objectAction" => "preview", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 123, $this->source); })()), "id", [], "any", false, false, false, 123)]);
        // line 124
        yield "<!-- start: box layout -->
<div class=\"box-layout\">
    <!-- left section -->
    <div class=\"col-md-9 height-auto\">
        <div>
            <!-- form detail header -->
            ";
        // line 130
        yield from $this->load("@MauticCore/Helper/description--expanded.html.twig", 130)->unwrap()->yield(CoreExtension::merge($context, ["description" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 130, $this->source); })()), "description", [], "any", false, false, false, 130)]));
        // line 131
        yield "            <!--/ form detail header -->

            <!-- form detail collapseable -->
            <div class=\"collapse pr-md pl-md\" id=\"form-details\">
                <div class=\"pr-md pl-md pb-md\">
                    <div class=\"panel shd-none mb-0\">
                        <table class=\"table table-hover mb-0\">
                            <tbody>
                            ";
        // line 139
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 139, $this->source); })())]);
        yield "
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--/ form detail collapseable -->
        </div>

        <div>
            <!-- form detail collapseable toggler -->
            <div class=\"hr-expand nm\">
                <span data-toggle=\"tooltip\"
                      title=\"";
        // line 152
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.details.detail"), "html", null, true);
        yield "\">
                    <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\"
                       data-target=\"#form-details\"><span class=\"caret\"></span> ";
        // line 154
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "</a>
                </span>
            </div>
            <!--/ form detail collapseable toggler -->

            <!-- stats -->
            <div class=\"pa-md\">
                <div class=\"row\">
                    <div class=\"col-sm-12\">
                        ";
        // line 163
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/stat--icon.html.twig", ["stats" => [["title" => "mautic.form.stats.submission_counts.total", "value" => CoreExtension::getAttribute($this->env, $this->source,         // line 166
(isset($context["submissionCounts"]) || array_key_exists("submissionCounts", $context) ? $context["submissionCounts"] : (function () { throw new RuntimeError('Variable "submissionCounts" does not exist.', 166, $this->source); })()), "total", [], "array", false, false, false, 166), "tooltip" => "mautic.form.stats.submission_counts.total.desc", "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_action", ["objectAction" => "results", "objectId" => CoreExtension::getAttribute($this->env, $this->source,         // line 168
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 168, $this->source); })()), "id", [], "any", false, false, false, 168)])], ["title" => "mautic.form.stats.submission_counts.unique", "value" => CoreExtension::getAttribute($this->env, $this->source,         // line 172
(isset($context["submissionCounts"]) || array_key_exists("submissionCounts", $context) ? $context["submissionCounts"] : (function () { throw new RuntimeError('Variable "submissionCounts" does not exist.', 172, $this->source); })()), "unique", [], "array", false, false, false, 172), "tooltip" => "mautic.form.stats.submission_counts.unique.desc", "icon" => "ri-user-6-line"]]]);
        // line 176
        yield "
                        <div class=\"panel\">
                            <div class=\"panel-body box-layout\">
                                <div class=\"col-xs-6 va-m\">
                                    <h5 class=\"text-white dark-md fw-sb mb-xs\">
                                        <span class=\"ri-download-line\"></span>
                                        ";
        // line 182
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.graph.line.submissions"), "html", null, true);
        yield "
                                    </h5>
                                </div>
                                <div class=\"col-xs-6 va-m\">
                                    ";
        // line 186
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" => (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 186, $this->source); })()), "class" => "pull-right"]);
        yield "
                                </div>
                            </div>
                            <div class=\"d-flex fd-column pt-0 pl-15 pb-15 pr-15 min-h-256\">
                                ";
        // line 190
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/chart.html.twig", ["chartData" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 190, $this->source); })()), "submissionsInTime", [], "array", false, false, false, 190), "chartType" => "line", "chartHeight" => 300]);
        yield "
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ stats -->

            ";
        // line 198
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "

            <!-- tabs controls -->
            <ul class=\"nav nav-tabs nav-tabs-contained\">
                ";
        // line 202
        if ((($tmp = (isset($context["showActions"]) || array_key_exists("showActions", $context) ? $context["showActions"] : (function () { throw new RuntimeError('Variable "showActions" does not exist.', 202, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 203
            yield "                    <li class=\"active\">
                        <a href=\"#actions-container\" role=\"tab\" data-toggle=\"tab\">";
            // line 204
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.tab.actions"), "html", null, true);
            yield "</a>
                    </li>
                ";
        }
        // line 207
        yield "                <li class=\"";
        if ((($tmp =  !(isset($context["showActions"]) || array_key_exists("showActions", $context) ? $context["showActions"] : (function () { throw new RuntimeError('Variable "showActions" does not exist.', 207, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "active";
        }
        yield "\">
                    <a href=\"#fields-container\" role=\"tab\" data-toggle=\"tab\">";
        // line 208
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.tab.fields"), "html", null, true);
        yield "</a>
                </li>
            </ul>
            <!--/ tabs controls -->
        </div>

        <!-- start: tab-content -->
        <div class=\"tab-content pa-md\">
            ";
        // line 216
        if ((($tmp = (isset($context["showActions"]) || array_key_exists("showActions", $context) ? $context["showActions"] : (function () { throw new RuntimeError('Variable "showActions" does not exist.', 216, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 217
            yield "                <!-- #actions-container -->
                <div class=\"tab-pane active fade in bdr-w-0\" id=\"actions-container\">
                    ";
            // line 219
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["activeFormActions"]) || array_key_exists("activeFormActions", $context) ? $context["activeFormActions"] : (function () { throw new RuntimeError('Variable "activeFormActions" does not exist.', 219, $this->source); })()));
            foreach ($context['_seq'] as $context["group"] => $context["groupActions"]) {
                // line 220
                yield "                        <h5 class=\"fw-sb mb-xs\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::titleCase($this->env->getCharset(), $context["group"]), "html", null, true);
                yield "</h5>
                        <ul class=\"list-group\">
                            ";
                // line 223
                yield "                            ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable($context["groupActions"]);
                foreach ($context['_seq'] as $context["_key"] => $context["action"]) {
                    // line 224
                    yield "                                <li class=\"list-group-item\">
                                    <div class=\"box-layout\">
                                        ";
                    // line 226
                    $context["icon"] = null;
                    // line 227
                    yield "                                        ";
                    if (("lead" == $context["group"])) {
                        // line 228
                        yield "                                          ";
                        $context["icon"] = "ri-user-6-fill";
                        // line 229
                        yield "                                        ";
                    } elseif (("asset" == $context["group"])) {
                        // line 230
                        yield "                                          ";
                        $context["icon"] = "ri-download-cloud-2-line";
                        // line 231
                        yield "                                        ";
                    }
                    // line 232
                    yield "                                        ";
                    if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 232, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 233
                        yield "                                            <div class=\"col-md-1 va-m\">
                                                <h3><span class=\"fa ";
                        // line 234
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 234, $this->source); })()), "html", null, true);
                        yield " text-white dark-xs\"></span></h3>
                                            </div>
                                        ";
                    }
                    // line 237
                    yield "                                        <div class=\"col-md-7 va-m\">
                                            <h5 class=\"fw-sb text-interactive mb-xs\">";
                    // line 238
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "name", [], "any", false, false, false, 238), "html", null, true);
                    yield "</h5>
                                            <h6 class=\"text-white dark-sm\">";
                    // line 239
                    yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "description", [], "any", false, false, false, 239));
                    yield "</h6>
                                        </div>
                                        <div class=\"col-md-4 va-m text-right\">
                                            <em class=\"text-white dark-sm\">";
                    // line 242
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["availableActions"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["action"], "type", [], "any", false, false, false, 242), [], "array", true, true, false, 242)) {
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["availableActions"]) || array_key_exists("availableActions", $context) ? $context["availableActions"] : (function () { throw new RuntimeError('Variable "availableActions" does not exist.', 242, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["action"], "type", [], "any", false, false, false, 242), [], "array", false, false, false, 242), "label", [], "array", false, false, false, 242)), "html", null, true);
                    } else {
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "type", [], "any", false, false, false, 242), "html", null, true);
                    }
                    yield "</em>
                                        </div>
                                    </div>
                                </li>
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['action'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 247
                yield "                        </ul>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['group'], $context['groupActions'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 249
            yield "                </div>
                <!--/ #actions-container -->
            ";
        }
        // line 252
        yield "
            <!-- #fields-container -->
            <div class=\"tab-pane fade ";
        // line 254
        if ((($tmp =  !(isset($context["showActions"]) || array_key_exists("showActions", $context) ? $context["showActions"] : (function () { throw new RuntimeError('Variable "showActions" does not exist.', 254, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "active in";
        }
        yield " bdr-w-0\" id=\"fields-container\">
                <h5 class=\"fw-sb mb-xs\">";
        // line 255
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field"), "html", null, true);
        yield "</h5>
                <ul class=\"list-group mb-xs\">
                    ";
        // line 258
        yield "                    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["activeFormFields"]) || array_key_exists("activeFormFields", $context) ? $context["activeFormFields"] : (function () { throw new RuntimeError('Variable "activeFormFields" does not exist.', 258, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["field"]) {
            // line 259
            yield "                      ";
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["field"], "parent", [], "any", false, false, false, 259)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 260
                yield "                      <li class=\"list-group-item\">
                          ";
                // line 261
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticForm/Form/_details_fields_list.html.twig", ["field" => $context["field"]]);
                yield "
                      </li>
                      ";
            }
            // line 264
            yield "                      ";
            // line 265
            yield "                      ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["activeFormFields"]) || array_key_exists("activeFormFields", $context) ? $context["activeFormFields"] : (function () { throw new RuntimeError('Variable "activeFormFields" does not exist.', 265, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["fieldChild"]) {
                // line 266
                yield "                          ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["fieldChild"], "parent", [], "any", false, false, false, 266) == CoreExtension::getAttribute($this->env, $this->source, $context["field"], "id", [], "any", false, false, false, 266))) {
                    // line 267
                    yield "                              <li class=\"list-group-item ml-20\">
                                  ";
                    // line 268
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticForm/Form/_details_fields_list.html.twig", ["field" => $context["fieldChild"]]);
                    yield "
                              </li>
                          ";
                }
                // line 271
                yield "                      ";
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
            unset($context['_seq'], $context['_key'], $context['fieldChild'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 272
            yield "                    ";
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
        unset($context['_seq'], $context['_key'], $context['field'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 273
        yield "                </ul>
            </div>
            <!--/ #fields-container -->
        </div>
        <!--/ end: tab-content -->
    </div>
    <!--/ left section -->

    <!-- right section -->
    <div class=\"col-md-3 bdr-l height-auto\">
        <!-- form HTML -->
        <div class=\"pa-md\">
            ";
        // line 285
        $context["aboveFoldContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 286
            yield "                <h4 class=\"fw-b mb-lg\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.header.copy"), "html", null, true);
            yield "</h4>
                ";
            // line 287
            yield from $this->load("@MauticCore/Components/pictogram.html.twig", 287)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "embed", "size" => 64, "color" => "var(--icon-interactive)"]));
            // line 292
            yield "            ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 293
        yield "
            ";
        // line 294
        $context["belowFoldContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 295
            yield "                <h5 class=\"mt-lg fw-b\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.header.landingpages"), "html", null, true);
            yield "</h5>
                <p class=\"mt-xs mb-lg\">";
            // line 296
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.landingpages"), "html", null, true);
            yield "</p>
                <h5 class=\"mt-lg mb-sm fw-b\">";
            // line 297
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.header.external_cms"), "html", null, true);
            yield "</h5>
                ";
            // line 298
            yield from $this->load("@MauticCore/Helper/button.html.twig", 298)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.form.form.header.embedded", "variant" => "tertiary", "size" => "sm", "wide" => true, "attributes" => ["data-toggle" => "modal", "data-target" => "#modal-automatic-copy"]], ["label" => "mautic.form.form.header.selfhosted", "variant" => "tertiary", "size" => "sm", "wide" => true, "attributes" => ["data-toggle" => "modal", "data-target" => "#modal-manual-copy", "class" => "ml-0"]]]]));
            // line 323
            yield "            ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 324
        yield "
            ";
        // line 325
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/tile.html.twig", ["type" => "expandable-interactive", "aboveFoldContent" =>         // line 327
(isset($context["aboveFoldContent"]) || array_key_exists("aboveFoldContent", $context) ? $context["aboveFoldContent"] : (function () { throw new RuntimeError('Variable "aboveFoldContent" does not exist.', 327, $this->source); })()), "belowFoldContent" =>         // line 328
(isset($context["belowFoldContent"]) || array_key_exists("belowFoldContent", $context) ? $context["belowFoldContent"] : (function () { throw new RuntimeError('Variable "belowFoldContent" does not exist.', 328, $this->source); })())]);
        // line 329
        yield "
        </div>
        <!--/ form HTML -->

        <!-- preview URL -->
        <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\">
            <div class=\"panel-heading\">
                <div class=\"panel-title\">";
        // line 336
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.preview"), "html", null, true);
        yield "</div>
            </div>
            <div class=\"panel-body pt-xs\">
                <div class=\"row\">
                    <div class=\"form-group col-xs-12\">
                        <div class=\"input-group\">
                            <input type=\"text\" class=\"form-control\" readonly 
                                   aria-label=\"";
        // line 343
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.page.preview.url"), "html", null, true);
        yield "\"
                                   value=\"";
        // line 344
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 344, $this->source); })()));
        yield "\"
                                   onclick=\"this.setSelectionRange(0, this.value.length);\"
                                   onfocus=\"this.setSelectionRange(0, this.value.length);\"/>
                            <span class=\"input-group-btn\">
                                ";
        // line 348
        yield from $this->load("@MauticCore/Helper/button.html.twig", 348)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.core.open_link", "variant" => "ghost", "size" => "md", "icon_only" => true, "icon" => "ri-external-link-line", "attributes" => ["type" => "button"], "onclick" => (("window.open(\"" . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(        // line 359
(isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 359, $this->source); })()), "js")) . "\", \"_blank\");")]]]));
        // line 363
        yield "                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ preview URL -->

        <hr class=\"hr-w-2\" style=\"width:50%\">

        ";
        // line 374
        yield "        <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mb-0\">
            <!-- recent activity -->
            ";
        // line 376
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/recentactivity.html.twig", ["logs" => (isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 376, $this->source); })())]);
        yield "
        </div>
    </div>
    <!--/ right section -->

    ";
        // line 381
        $context["automaticCopyModalContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 382
            yield "        <p>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.automaticcopy"), "html", null, true);
            yield "</p>
        <h3>";
            // line 383
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.automaticcopy.js"), "html", null, true);
            yield "</h3>
        ";
            // line 384
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/code-snippet.html.twig", ["variant" => "single", "innerText" => (("<script type=\"text/javascript\" src=\"" . $this->extensions['Symfony\Bridge\Twig\Extension\HttpFoundationExtension']->generateAbsoluteUrl($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_generateform", ["id" => CoreExtension::getAttribute($this->env, $this->source,             // line 386
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 386, $this->source); })()), "id", [], "any", false, false, false, 386)]))) . "\"></script>")]);
            // line 387
            yield "
        <h3 class=\"pt-lg\">";
            // line 388
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.automaticcopy.iframe"), "html", null, true);
            yield "</h3>
        ";
            // line 389
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/code-snippet.html.twig", ["variant" => "single", "innerText" => (((("<iframe src=\"" . $this->extensions['Symfony\Bridge\Twig\Extension\HttpFoundationExtension']->generateAbsoluteUrl($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_preview", ["id" => CoreExtension::getAttribute($this->env, $this->source,             // line 391
(isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 391, $this->source); })()), "id", [], "any", false, false, false, 391)]))) . "\" width=\"300\" height=\"300\" title=\"") . $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.iframe.title")) . "\"><p>Your browser does not support iframes.</p></iframe>")]);
            // line 392
            yield "
        <i>";
            // line 393
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.automaticcopy.iframe.note"), "html", null, true);
            yield "</i>
    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 395
        yield "
    ";
        // line 396
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/modal.html.twig", ["id" => "modal-automatic-copy", "modalLabel" => "mautic.form.form.header.copy", "modalHeading" => "mautic.form.form.header.embedded", "modalContent" =>         // line 400
(isset($context["automaticCopyModalContent"]) || array_key_exists("automaticCopyModalContent", $context) ? $context["automaticCopyModalContent"] : (function () { throw new RuntimeError('Variable "automaticCopyModalContent" does not exist.', 400, $this->source); })()), "buttons" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close"), "variant" => "primary", "attributes" => ["data-dismiss" => "modal"]]]]);
        // line 410
        yield "

    ";
        // line 412
        $context["manualCopyModalContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 413
            yield "        <p>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.selfhosted"), "html", null, true);
            yield "</p>

        <h4 class=\"mt-sm mb-sm\">";
            // line 415
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.selfhosted.script"), "html", null, true);
            yield "</h4>
        ";
            // line 416
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/code-snippet.html.twig", ["variant" => "multi", "innerText" =>             // line 418
(isset($context["formScript"]) || array_key_exists("formScript", $context) ? $context["formScript"] : (function () { throw new RuntimeError('Variable "formScript" does not exist.', 418, $this->source); })())]);
            // line 419
            yield "

        <h4 class=\"mt-sm mb-sm\">";
            // line 421
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.help.selfhosted.body"), "html", null, true);
            yield "</h4>
        ";
            // line 422
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/code-snippet.html.twig", ["variant" => "multi", "innerText" =>             // line 424
(isset($context["formContent"]) || array_key_exists("formContent", $context) ? $context["formContent"] : (function () { throw new RuntimeError('Variable "formContent" does not exist.', 424, $this->source); })())]);
            // line 425
            yield "
    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 427
        yield "
    ";
        // line 428
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/modal.html.twig", ["id" => "modal-manual-copy", "modalLabel" => "mautic.form.form.header.copy", "modalHeading" => "mautic.form.form.header.selfhosted", "modalContent" =>         // line 432
(isset($context["manualCopyModalContent"]) || array_key_exists("manualCopyModalContent", $context) ? $context["manualCopyModalContent"] : (function () { throw new RuntimeError('Variable "manualCopyModalContent" does not exist.', 432, $this->source); })()), "buttons" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close"), "variant" => "primary", "attributes" => ["data-dismiss" => "modal"]]]]);
        // line 442
        yield "
</div>
<!--/ end: box layout -->

<input type=\"hidden\" name=\"entityId\" id=\"entityId\" value=\"";
        // line 446
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeForm"]) || array_key_exists("activeForm", $context) ? $context["activeForm"] : (function () { throw new RuntimeError('Variable "activeForm" does not exist.', 446, $this->source); })()), "id", [], "any", false, false, false, 446));
        yield "\"/>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticForm/Form/details.html.twig";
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
        return array (  743 => 446,  737 => 442,  735 => 432,  734 => 428,  731 => 427,  726 => 425,  724 => 424,  723 => 422,  719 => 421,  715 => 419,  713 => 418,  712 => 416,  708 => 415,  702 => 413,  700 => 412,  696 => 410,  694 => 400,  693 => 396,  690 => 395,  684 => 393,  681 => 392,  679 => 391,  678 => 389,  674 => 388,  671 => 387,  669 => 386,  668 => 384,  664 => 383,  659 => 382,  657 => 381,  649 => 376,  645 => 374,  633 => 363,  631 => 359,  630 => 348,  623 => 344,  619 => 343,  609 => 336,  600 => 329,  598 => 328,  597 => 327,  596 => 325,  593 => 324,  589 => 323,  587 => 298,  583 => 297,  579 => 296,  574 => 295,  572 => 294,  569 => 293,  565 => 292,  563 => 287,  558 => 286,  556 => 285,  542 => 273,  528 => 272,  514 => 271,  508 => 268,  505 => 267,  502 => 266,  484 => 265,  482 => 264,  476 => 261,  473 => 260,  470 => 259,  452 => 258,  447 => 255,  441 => 254,  437 => 252,  432 => 249,  425 => 247,  410 => 242,  404 => 239,  400 => 238,  397 => 237,  391 => 234,  388 => 233,  385 => 232,  382 => 231,  379 => 230,  376 => 229,  373 => 228,  370 => 227,  368 => 226,  364 => 224,  359 => 223,  353 => 220,  349 => 219,  345 => 217,  343 => 216,  332 => 208,  325 => 207,  319 => 204,  316 => 203,  314 => 202,  307 => 198,  296 => 190,  289 => 186,  282 => 182,  274 => 176,  272 => 172,  271 => 168,  270 => 166,  269 => 163,  257 => 154,  252 => 152,  236 => 139,  226 => 131,  224 => 130,  216 => 124,  214 => 123,  212 => 122,  205 => 121,  199 => 118,  196 => 117,  194 => 116,  191 => 115,  188 => 114,  186 => 105,  184 => 104,  182 => 103,  179 => 102,  176 => 101,  173 => 95,  171 => 94,  168 => 93,  165 => 92,  162 => 86,  160 => 85,  157 => 84,  155 => 83,  152 => 82,  148 => 80,  146 => 79,  143 => 78,  140 => 77,  137 => 76,  135 => 75,  133 => 71,  132 => 70,  125 => 69,  119 => 66,  117 => 60,  116 => 51,  115 => 42,  114 => 41,  113 => 40,  112 => 38,  110 => 37,  103 => 36,  92 => 34,  85 => 31,  81 => 30,  78 => 29,  76 => 24,  75 => 22,  74 => 21,  67 => 20,  56 => 18,  45 => 16,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Form/details.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Form/details.html.twig");
    }
}
