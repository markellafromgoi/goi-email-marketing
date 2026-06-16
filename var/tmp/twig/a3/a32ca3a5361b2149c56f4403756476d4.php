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

/* @MauticLead/List/details.html.twig */
class __TwigTemplate_508bcbf5d59dbd2fea456ca1eb7b6bc1 extends Template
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
        // line 17
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 17);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 19
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "list";
        yield from [];
    }

    // line 21
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 22
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 23
(isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 23, $this->source); })()), "customButtons" => ((        // line 24
array_key_exists("customButtons", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 24, $this->source); })()), [])) : ([])), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 26
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 26, $this->source); })()), Twig\Extension\CoreExtension::constant("Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions::LISTS_VIEW_OWN"), [], "array", false, false, false, 26), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 26, $this->source); })()), Twig\Extension\CoreExtension::constant("Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions::LISTS_VIEW_OTHER"), [], "array", false, false, false, 26), CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 26, $this->source); })()), "createdBy", [], "any", false, false, false, 26))], "routeBase" => "segment", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.lists")]);
        // line 31
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 31, $this->source); })()), "category", [], "any", false, false, false, 31)]);
        yield "
";
        // line 32
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig", ["item" => (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 32, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 35
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 35, $this->source); })()), "name", [], "any", false, false, false, 35), "html", null, true);
        yield from [];
    }

    // line 37
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 38
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 39
(isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 39, $this->source); })()), "customButtons" => ((        // line 40
array_key_exists("customButtons", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 40, $this->source); })()), [])) : ([])), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 42
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 42, $this->source); })()), Twig\Extension\CoreExtension::constant("Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions::LISTS_EDIT_OWN"), [], "array", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 42, $this->source); })()), Twig\Extension\CoreExtension::constant("Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions::LISTS_EDIT_OTHER"), [], "array", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 42, $this->source); })()), "createdBy", [], "any", false, false, false, 42)), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 43
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 43, $this->source); })()), Twig\Extension\CoreExtension::constant("Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions::LISTS_DELETE_OWN"), [], "array", false, false, false, 43), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 43, $this->source); })()), Twig\Extension\CoreExtension::constant("Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions::LISTS_DELETE_OTHER"), [], "array", false, false, false, 43), CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 43, $this->source); })()), "createdBy", [], "any", false, false, false, 43)), "clone" => CoreExtension::getAttribute($this->env, $this->source,         // line 44
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 44, $this->source); })()), Twig\Extension\CoreExtension::constant("Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions::LISTS_CREATE"), [], "array", false, false, false, 44)], "routeBase" => "segment"]);
        yield from [];
    }

    // line 50
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 51
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" => (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 51, $this->source); })())]);
        // line 52
        yield "<div class=\"label__divider\"></div>
    ";
        // line 54
        yield "    ";
        $context["segmentType"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["list"] ?? null), "filters", [], "any", true, true, false, 54) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 54, $this->source); })()), "filters", [], "any", false, false, false, 54)) > 0))) ? ("dynamic") : ("static"));
        // line 55
        yield "    ";
        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 55)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((("mautic.lead.tag." .         // line 58
(isset($context["segmentType"]) || array_key_exists("segmentType", $context) ? $context["segmentType"] : (function () { throw new RuntimeError('Variable "segmentType" does not exist.', 58, $this->source); })())) . "_segment")), "icon" => "ri-pie-chart-line", "color" => "high-contrast", "attributes" => ["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((("mautic.lead.tag." .         // line 62
(isset($context["segmentType"]) || array_key_exists("segmentType", $context) ? $context["segmentType"] : (function () { throw new RuntimeError('Variable "segmentType" does not exist.', 62, $this->source); })())) . "_segment.tooltip")), "data-toggle" => "tooltip", "tooltip-placement" => "top"]]]]));
        // line 69
        yield "
    ";
        // line 71
        yield "    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["list"] ?? null), "isGlobal", [], "any", true, true, false, 71) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 71, $this->source); })()), "isGlobal", [], "any", false, false, false, 71) == 1))) {
            // line 72
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 72)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.list.form.isglobal"), "icon" => "ri-group-2-fill", "color" => "blue", "icon_only" => true]]]));
            // line 82
            yield "    ";
        }
        // line 83
        yield "
    ";
        // line 85
        yield "    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["list"] ?? null), "isPreferenceCenter", [], "any", true, true, false, 85) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 85, $this->source); })()), "isPreferenceCenter", [], "any", false, false, false, 85) == 1))) {
            // line 86
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 86)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.list.form.isPreferenceCenter"), "icon" => "ri-equalizer-2-fill", "color" => "blue", "icon_only" => true]]]));
            // line 96
            yield "    ";
        }
        yield from [];
    }

    // line 99
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 100
        $context["hasSegmentMembershipFilter"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 100, $this->source); })()), "hasFilterTypeOf", ["leadlist"], "method", false, false, false, 100);
        // line 101
        yield "<!-- start: box layout -->
<div class=\"box-layout\">
    <!-- left section -->
    <div class=\"col-md-9 height-auto\">
        <div>
            <!-- page detail header -->
            <!-- segment detail collapseable toggler -->
            ";
        // line 108
        yield from $this->load("@MauticCore/Helper/description--expanded.html.twig", 108)->unwrap()->yield(CoreExtension::merge($context, ["description" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 108, $this->source); })()), "description", [], "any", false, false, false, 108)]));
        // line 109
        yield "            <div class=\"collapse pr-md pl-md\" id=\"segment-details\">
                <div class=\"pr-md pl-md pb-md\">
                    <div class=\"panel shd-none mb-0\">
                        <table class=\"table table-hover mb-0\">
                            <tbody>
                            ";
        // line 114
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 114, $this->source); })())]);
        yield "
                            <tr>
                                <td width=\"20%\"><span class=\"fw-b textTitle\">";
        // line 116
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.leads"), "html", null, true);
        yield "</span></td>
                                <td>";
        // line 117
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["segmentCount"]) || array_key_exists("segmentCount", $context) ? $context["segmentCount"] : (function () { throw new RuntimeError('Variable "segmentCount" does not exist.', 117, $this->source); })()), "html", null, true);
        yield "</td>
                            </tr>
                            ";
        // line 119
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 119, $this->source); })()), "lastBuiltTime", [], "any", false, false, false, 119)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 120
            yield "                            <tr>
                                <td width=\"20%\"><span class=\"fw-b textTitle\">";
            // line 121
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.list.last_built_time"), "html", null, true);
            yield "</span></td>
                                <td>
                                    ";
            // line 123
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.date.second", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 123, $this->source); })()), "lastBuiltTime", [], "any", false, false, false, 123)]), "html", null, true);
            yield " (";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFull(CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 123, $this->source); })()), "lastBuiltDate", [], "any", false, false, false, 123));
            yield ")
                                </td>
                            </tr>
                            ";
        }
        // line 127
        yield "                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--/ segment detail collapseable toggler -->
        <div>
            <div class=\"hr-expand nm\">
                <span data-toggle=\"tooltip\" title=\"Detail\">
                    <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\" data-target=\"#segment-details\">
                        <span class=\"caret\"></span> ";
        // line 138
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "
                    </a>
                </span>
            </div>
            <!-- some stats -->

            <!--/ stats -->
            <div class=\"pa-md\">
                <div class=\"row\">
                    <div class=\"col-sm-12\">
                        ";
        // line 148
        if ((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("lead:leads:viewown")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 149
            yield "                            ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/stat--icon.html.twig", ["stats" => [["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.segments.total.contacts"), "value" =>             // line 152
(isset($context["segmentCount"]) || array_key_exists("segmentCount", $context) ? $context["segmentCount"] : (function () { throw new RuntimeError('Variable "segmentCount" does not exist.', 152, $this->source); })()), "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.list") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 153
(isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 153, $this->source); })()), "alias", [], "any", false, false, false, 153))]), "icon" => "ri-group-line"], ["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.segments.active.contacts"), "value" =>             // line 158
(isset($context["activeSegmentCount"]) || array_key_exists("activeSegmentCount", $context) ? $context["activeSegmentCount"] : (function () { throw new RuntimeError('Variable "activeSegmentCount" does not exist.', 158, $this->source); })()), "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (((((($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.list") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 159
(isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 159, $this->source); })()), "alias", [], "any", false, false, false, 159)) . " !") . $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.dnc")) . ":") . $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.dnc.any"))]), "icon" => "ri-user-follow-line", "tooltip" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.segments.active.contacts.tooltip")]]]);
            // line 163
            yield "
                        ";
        }
        // line 165
        yield "                        <div class=\"panel\">
                            <div class=\"panel-body box-layout\">
                                <div class=\"col-md-3 va-m\">
                                    <h5 class=\"text-white dark-md fw-sb mb-xs\">
                                        <span class=\"ri-line-chart-fill\"></span>
                                        ";
        // line 170
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.segment.stats"), "html", null, true);
        yield "
                                    </h5>
                                </div>
                                <div class=\"col-md-9 va-m\">
                                    ";
        // line 174
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" =>         // line 175
(isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 175, $this->source); })()), "class" => "pull-right"]);
        // line 177
        yield "
                                </div>
                            </div>
                            <div class=\"d-flex fd-column pt-0 pl-15 pb-15 pr-15 min-h-256\">
                                ";
        // line 181
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/chart.html.twig", ["chartData" =>         // line 182
(isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 182, $this->source); })()), "chartType" => "line", "chartHeight" => 300]);
        // line 185
        yield "
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            ";
        // line 192
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "

            <!-- tabs controls -->
            <!-- search bar-->
            <form method=\"post\" action=\"";
        // line 196
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_segment_contacts", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 196, $this->source); })()), "id", [], "any", false, false, false, 196)]), "html", null, true);
        yield "\" class=\"panel\" id=\"segment-contact-filters\">
                ";
        // line 197
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["events"] ?? null), "types", [], "any", true, true, false, 197) && is_iterable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["events"]) || array_key_exists("events", $context) ? $context["events"] : (function () { throw new RuntimeError('Variable "events" does not exist.', 197, $this->source); })()), "types", [], "any", false, false, false, 197)))) {
            // line 198
            yield "                    <div class=\"history-search panel-footer text-secondary\">
                        <div class=\"col-sm-5\">
                            <select name=\"includeEvents[]\" multiple=\"multiple\" class=\"form-control bdr-w-0\" data-placeholder=\"";
            // line 200
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.filter.bundles.include.placeholder"), "html", null, true);
            yield "\">
                                ";
            // line 201
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["events"]) || array_key_exists("events", $context) ? $context["events"] : (function () { throw new RuntimeError('Variable "events" does not exist.', 201, $this->source); })()), "types", [], "any", false, false, false, 201));
            foreach ($context['_seq'] as $context["typeKey"] => $context["typeName"]) {
                // line 202
                yield "                                    <option value=\"";
                yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify($context["typeKey"]);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["typeName"], "html", null, true);
                yield "</option>
                                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['typeKey'], $context['typeName'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 204
            yield "                            </select>
                        </div>
                    </div>
                ";
        }
        // line 208
        yield "            </form>

            <!--/ search bar -->
            <ul class=\"nav nav-tabs nav-tabs-contained\">
                <li class=\"active\">
                    <a href=\"#contacts-container\" role=\"tab\" data-toggle=\"tab\">";
        // line 213
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.leads"), "html", null, true);
        yield "</a>
                </li>
                ";
        // line 215
        if ((($tmp = (isset($context["hasSegmentMembershipFilter"]) || array_key_exists("hasSegmentMembershipFilter", $context) ? $context["hasSegmentMembershipFilter"] : (function () { throw new RuntimeError('Variable "hasSegmentMembershipFilter" does not exist.', 215, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 216
            yield "                  <li>
                      <a id=\"segment-dependencies\" href=\"#segment-dependencies-container\" role=\"tab\" data-toggle=\"tab\">";
            // line 217
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.segment.dependencies"), "html", null, true);
            yield "</a>
                  </li>
                ";
        }
        // line 220
        yield "                <li>
                    <a id=\"campaign-share-tab\" href=\"#campaign-container\" role=\"tab\" data-toggle=\"tab\">";
        // line 221
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.campaign.share"), "html", null, true);
        yield "</a>
                </li>
            </ul>
            <!--/ tabs controls -->
        </div>

        <!-- start: tab-content -->
        <div class=\"tab-content pa-md\">
            <div class=\"tab-pane active bdr-w-0 page-list\"
                 id=\"contacts-container\"
                 data-target-url=\"";
        // line 231
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_segment_contacts", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 231, $this->source); })()), "id", [], "any", false, false, false, 231), "page" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 231, $this->source); })()), "session", [], "any", false, false, false, 231), "get", ["mautic.segment.contact.page", 1], "method", false, false, false, 231)]), "html", null, true);
        yield "\">
              <div class=\"spinner\"><i class=\"ri-loader-3-line ri-spin\"></i></div>
            </div>

            ";
        // line 235
        if ((($tmp = (isset($context["hasSegmentMembershipFilter"]) || array_key_exists("hasSegmentMembershipFilter", $context) ? $context["hasSegmentMembershipFilter"] : (function () { throw new RuntimeError('Variable "hasSegmentMembershipFilter" does not exist.', 235, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 236
            yield "              <div class=\"tab-pane bdr-w-0 page-list\" id=\"segment-dependencies-container\"></div>
            ";
        }
        // line 238
        yield "
            <div class=\"tab-pane bdr-w-0 page-list\" id=\"campaign-container\">
                <div id=\"campaign-share-container\" style=\"position: relative\">
                    <table id=\"campaign-share-table\" class=\"table table-hover mb-0\">
                        <thead>
                        <tr>
                            <th>";
        // line 244
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign"), "html", null, true);
        yield "</th>
                            <th>";
        // line 245
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.share"), "html", null, true);
        yield "</th>
                        </tr>
                        </thead>
                        <tbody>
                        ";
        // line 249
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["campaignStats"]) || array_key_exists("campaignStats", $context) ? $context["campaignStats"] : (function () { throw new RuntimeError('Variable "campaignStats" does not exist.', 249, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["stat"]) {
            // line 250
            yield "                            <tr>
                                <td>
                                    <a href=\"";
            // line 252
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "id", [], "any", false, false, false, 252)]), "html", null, true);
            yield "\" data-toggle=\"ajax\">";
            // line 253
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "name", [], "any", false, false, false, 253), "html", null, true);
            // line 254
            yield "</a>
                                </td>
                                <td width=\"20%\">
                                    <span class=\"campaign-share-stat\" data-value=\"";
            // line 257
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "id", [], "any", false, false, false, 257), "html", null, true);
            yield "\"
                                          id=\"campaign-share-stat-";
            // line 258
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "id", [], "any", false, false, false, 258), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "share", [], "any", false, false, false, 258), "html", null, true);
            yield "</span> %
                                </td>
                            </tr>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['stat'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 262
        yield "                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end: tab-content -->
    </div>
    <!--/ left section -->

    <!-- right section -->
    <div class=\"col-md-3 bdr-l height-auto\">
        ";
        // line 273
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/usage.html.twig", ["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.segments.usages"), "stats" =>         // line 275
(isset($context["usageStats"]) || array_key_exists("usageStats", $context) ? $context["usageStats"] : (function () { throw new RuntimeError('Variable "usageStats" does not exist.', 275, $this->source); })()), "noUsages" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.segments.no_usages")]);
        // line 277
        yield "

        <!-- activity feed -->
        ";
        // line 280
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/recentactivity.html.twig", ["logs" => (isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 280, $this->source); })())]);
        yield "
    </div>
    <!--/ right section -->
    <input name=\"entityId\" id=\"entityId\" type=\"hidden\" value=\"";
        // line 283
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["list"]) || array_key_exists("list", $context) ? $context["list"] : (function () { throw new RuntimeError('Variable "list" does not exist.', 283, $this->source); })()), "id", [], "any", false, false, false, 283));
        yield "\" />
</div>
<!--/ end: box layout -->
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/List/details.html.twig";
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
        return array (  473 => 283,  467 => 280,  462 => 277,  460 => 275,  459 => 273,  446 => 262,  434 => 258,  430 => 257,  425 => 254,  423 => 253,  420 => 252,  416 => 250,  412 => 249,  405 => 245,  401 => 244,  393 => 238,  389 => 236,  387 => 235,  380 => 231,  367 => 221,  364 => 220,  358 => 217,  355 => 216,  353 => 215,  348 => 213,  341 => 208,  335 => 204,  324 => 202,  320 => 201,  316 => 200,  312 => 198,  310 => 197,  306 => 196,  299 => 192,  290 => 185,  288 => 182,  287 => 181,  281 => 177,  279 => 175,  278 => 174,  271 => 170,  264 => 165,  260 => 163,  258 => 159,  257 => 158,  256 => 153,  255 => 152,  253 => 149,  251 => 148,  238 => 138,  225 => 127,  216 => 123,  211 => 121,  208 => 120,  206 => 119,  201 => 117,  197 => 116,  192 => 114,  185 => 109,  183 => 108,  174 => 101,  172 => 100,  165 => 99,  159 => 96,  156 => 86,  153 => 85,  150 => 83,  147 => 82,  144 => 72,  141 => 71,  138 => 69,  136 => 62,  135 => 58,  133 => 55,  130 => 54,  127 => 52,  125 => 51,  118 => 50,  113 => 44,  112 => 43,  111 => 42,  110 => 40,  109 => 39,  108 => 38,  101 => 37,  90 => 35,  83 => 32,  79 => 31,  77 => 26,  76 => 24,  75 => 23,  74 => 22,  67 => 21,  56 => 19,  45 => 17,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/List/details.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/List/details.html.twig");
    }
}
