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

/* @MauticCampaign/Campaign/details.html.twig */
class __TwigTemplate_b4f21c666ae1107bdafa65aa51ebd99c extends Template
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
            'preHeader' => [$this, 'block_preHeader'],
            'headerTitle' => [$this, 'block_headerTitle'],
            'actions' => [$this, 'block_actions'],
            'publishStatus' => [$this, 'block_publishStatus'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 5
(isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 5, $this->source); })()), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 8
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 8, $this->source); })()), "campaign:campaigns:viewown", [], "array", false, false, false, 8), CoreExtension::getAttribute($this->env, $this->source,         // line 9
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 9, $this->source); })()), "campaign:campaigns:viewother", [], "array", false, false, false, 9), CoreExtension::getAttribute($this->env, $this->source,         // line 10
(isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 10, $this->source); })()), "createdBy", [], "any", false, false, false, 10))], "routeBase" => "campaign", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaigns")]);
        // line 16
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 16, $this->source); })()), "category", [], "any", false, false, false, 16)]);
        yield "
";
        // line 17
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig", ["item" => (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 17, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 20
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 20, $this->source); })()), "name", [], "any", false, false, false, 20), "html", null, true);
        yield from [];
    }

    // line 22
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 23
        yield "    ";
        $context["buttons"] = [];
        // line 24
        yield "
    ";
        // line 25
        if (($this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 25, $this->source); })()), "campaign:campaigns:viewown", [], "array", false, false, false, 25), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 25, $this->source); })()), "campaign:campaigns:viewother", [], "array", false, false, false, 25), CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 25, $this->source); })()), "createdBy", [], "any", false, false, false, 25)) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["enableExportPermission"]) || array_key_exists("enableExportPermission", $context) ? $context["enableExportPermission"] : (function () { throw new RuntimeError('Variable "enableExportPermission" does not exist.', 25, $this->source); })())))) {
            // line 26
            yield "        ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 26, $this->source); })()), [["attr" => ["data-toggle" => "download", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_action", ["objectAction" => "export", "objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 29
(isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 29, $this->source); })()), "id", [], "any", false, false, false, 29)])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.export"), "iconClass" => "ri-export-line"]]);
            // line 34
            yield "    ";
        }
        // line 36
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 37
(isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 37, $this->source); })()), "customButtons" =>         // line 38
(isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 38, $this->source); })()), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 41
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 41, $this->source); })()), "campaign:campaigns:editown", [], "array", false, false, false, 41), CoreExtension::getAttribute($this->env, $this->source,         // line 42
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 42, $this->source); })()), "campaign:campaigns:editother", [], "array", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source,         // line 43
(isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 43, $this->source); })()), "createdBy", [], "any", false, false, false, 43)), "clone" => CoreExtension::getAttribute($this->env, $this->source,         // line 45
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 45, $this->source); })()), "campaign:campaigns:create", [], "array", false, false, false, 45), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 47
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 47, $this->source); })()), "campaign:campaigns:deleteown", [], "array", false, false, false, 47), CoreExtension::getAttribute($this->env, $this->source,         // line 48
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 48, $this->source); })()), "campaign:campaigns:deleteother", [], "array", false, false, false, 48), CoreExtension::getAttribute($this->env, $this->source,         // line 49
(isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 49, $this->source); })()), "createdBy", [], "any", false, false, false, 49))], "routeBase" => "campaign"]);
        yield from [];
    }

    // line 56
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 57
        yield "  ";
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" => (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 57, $this->source); })())]);
        yield "
  <div class=\"label__divider\"></div>
  
  ";
        // line 60
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["campaign"] ?? null), "allowRestart", [], "any", true, true, false, 60) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 60, $this->source); })()), "allowRestart", [], "any", false, false, false, 60) == 1))) {
            // line 61
            yield "    ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 61)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.allow_restart"), "icon" => "ri-restart-fill", "color" => "blue", "icon_only" => true]]]));
            // line 69
            yield "  ";
        }
        yield from [];
    }

    // line 72
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 73
        yield "<!-- start: box layout -->
<div class=\"box-layout\">
    <!-- left section -->
    <div class=\"col-md-9 height-auto\">
        <div>
            <!-- campaign detail header -->
            ";
        // line 79
        yield from $this->load("@MauticCore/Helper/description--expanded.html.twig", 79)->unwrap()->yield(CoreExtension::merge($context, ["description" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 79, $this->source); })()), "description", [], "any", false, false, false, 79)]));
        // line 80
        yield "            <!--/ campaign detail header -->

            <!-- campaign detail collapseable -->
            <div class=\"collapse pr-md pl-md\" id=\"campaign-details\">
                <div class=\"pr-md pl-md pb-md\">
                    <div class=\"panel shd-none mb-0\">
                        <table class=\"table table-hover mb-0\">
                            <tbody>
                            <tr>
                                <td width=\"20%\"><span class=\"fw-b textTitle\">
                                    ";
        // line 90
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaignconfig.campaign_republish_behavior"), "html", null, true);
        yield "
                                </td>
                                <td>
                                    ";
        // line 93
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.campaignconfig.campaign_republish_behavior." . ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 93, $this->source); })()), "republishBehavior", [], "any", false, false, false, 93)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 93, $this->source); })()), "republishBehavior", [], "any", false, false, false, 93)) : ("use_global")))), "html", null, true);
        yield "
                                </td>
                            </tr>
                            <tr>
                                <td width=\"20%\"><span class=\"fw-b textTitle\">
                                    ";
        // line 98
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.last.publish.date"), "html", null, true);
        yield "
                                    <span data-toggle=\"tooltip\"  title=\"";
        // line 99
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.last.publish.date.tooltip"), "html", null, true);
        yield "\">
                                        <i class=\"fa fa-question-circle\"></i>
                                    </span>
                                </td>
                                <td>
                                    ";
        // line 104
        yield (((($tmp = (isset($context["lastPublishDate"]) || array_key_exists("lastPublishDate", $context) ? $context["lastPublishDate"] : (function () { throw new RuntimeError('Variable "lastPublishDate" does not exist.', 104, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat((isset($context["lastPublishDate"]) || array_key_exists("lastPublishDate", $context) ? $context["lastPublishDate"] : (function () { throw new RuntimeError('Variable "lastPublishDate" does not exist.', 104, $this->source); })()))) : ("N/A"));
        yield "
                                </td>
                            </tr>
                            ";
        // line 107
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 107, $this->source); })())]);
        yield "
                            ";
        // line 108
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["sources"]) || array_key_exists("sources", $context) ? $context["sources"] : (function () { throw new RuntimeError('Variable "sources" does not exist.', 108, $this->source); })()));
        foreach ($context['_seq'] as $context["sourceType"] => $context["typeNames"]) {
            // line 109
            yield "                              ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty($context["typeNames"])) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 110
                yield "                                <tr>
                                    <td width=\"20%\"><span class=\"fw-b textTitle\">
                                      ";
                // line 112
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.campaign.leadsource." . $context["sourceType"])), "html", null, true);
                yield "
                                    </td>
                                    <td>
                                        ";
                // line 115
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join($context["typeNames"], ", "), "html", null, true);
                yield "
                                    </td>
                                </tr>
                              ";
            }
            // line 119
            yield "                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['sourceType'], $context['typeNames'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 120
        yield "                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--/ campaign detail collapseable -->
        </div>

        <div>
            <!-- campaign detail collapseable toggler -->
            <div class=\"hr-expand nm\">
                <span data-toggle=\"tooltip\" title=\"Detail\">
                    <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\"
                       data-target=\"#campaign-details\"><span
                            class=\"caret\"></span> ";
        // line 134
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "</a>
                </span>
            </div>
            <!--/ campaign detail collapseable toggler -->

            ";
        // line 139
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("left.section.top", $context);
        yield "
            ";
        // line 140
        $context["dateFrom"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 140, $this->source); })()), "children", [], "any", false, false, false, 140), "date_from", [], "array", false, false, false, 140), "vars", [], "any", false, false, false, 140), "data", [], "array", false, false, false, 140);
        // line 141
        yield "            ";
        $context["dateTo"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 141, $this->source); })()), "children", [], "any", false, false, false, 141), "date_to", [], "array", false, false, false, 141), "vars", [], "any", false, false, false, 141), "data", [], "array", false, false, false, 141);
        // line 142
        yield "            <!-- some stats -->
            <div class=\"stats-menu pl-md mt-lg\">
                <!-- tabs controls -->
                <ul class=\"nav nav-tabs nav-tabs-contained\">
                    <li class=\"active\">
                        <a href=\"#stats-container\" role=\"tab\" data-toggle=\"tab\">
                            ";
        // line 148
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.stats"), "html", null, true);
        yield "
                        </a>
                    </li>
                    ";
        // line 151
        if ((($tmp = ((array_key_exists("showEmailStats", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["showEmailStats"]) || array_key_exists("showEmailStats", $context) ? $context["showEmailStats"] : (function () { throw new RuntimeError('Variable "showEmailStats" does not exist.', 151, $this->source); })()), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 152
            yield "                        <li>
                            <a href=\"#campaign-email-stats\" role=\"tab\" data-toggle=\"tab\" data-load=\"campaign-email-stats\">
                                ";
            // line 154
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.email_stats"), "html", null, true);
            yield "
                            </a>
                        </li>
                    ";
        }
        // line 158
        yield "                    <li>
                        <a href=\"#reads-map-container\" role=\"tab\" data-toggle=\"tab\" data-load=\"map\">
                            ";
        // line 160
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.thead.maps"), "html", null, true);
        yield "
                        </a>
                    </li>
                </ul>
                <!--/ tabs controls -->
                <div class=\"date-range\">
                    ";
        // line 166
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" =>         // line 167
(isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 167, $this->source); })())]);
        // line 168
        yield "
                </div>
            </div>
            <div class=\"stats-menu__content tab-content pa-md mb-lg shd-sm\">
                <div class=\"tab-pane active bdr-w-0\" id=\"stats-container\">
                    <div id=\"campaign-graph-div\" data-target-url=\"";
        // line 173
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_graph", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 173, $this->source); })()), "id", [], "any", false, false, false, 173), "dateFrom" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFrom"]) || array_key_exists("dateFrom", $context) ? $context["dateFrom"] : (function () { throw new RuntimeError('Variable "dateFrom" does not exist.', 173, $this->source); })()), "Y-m-d"), "dateTo" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateTo"]) || array_key_exists("dateTo", $context) ? $context["dateTo"] : (function () { throw new RuntimeError('Variable "dateTo" does not exist.', 173, $this->source); })()), "Y-m-d")]), "html", null, true);
        yield "\">
                        <div class=\"spinner\"><i class=\"fa fa-spin fa-spinner\"></i></div>
                        <div class=\"clearfix\"></div>
                    </div>
                </div>
                <div class=\"tab-pane bdr-w-0\" id=\"reads-map-container\"
                     data-map-url=\"";
        // line 179
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_map_stats", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 179, $this->source); })()), "id", [], "any", false, false, false, 179), "dateFrom" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFrom"]) || array_key_exists("dateFrom", $context) ? $context["dateFrom"] : (function () { throw new RuntimeError('Variable "dateFrom" does not exist.', 179, $this->source); })()), "Y-m-d"), "dateTo" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateTo"]) || array_key_exists("dateTo", $context) ? $context["dateTo"] : (function () { throw new RuntimeError('Variable "dateTo" does not exist.', 179, $this->source); })()), "Y-m-d")]), "html", null, true);
        yield "\">
                    <div class=\"spinner\">
                        <i class=\"ri-loader-3-line ri-spin\"></i>
                    </div>
                </div>
                ";
        // line 184
        if ((($tmp = ((array_key_exists("showEmailStats", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["showEmailStats"]) || array_key_exists("showEmailStats", $context) ? $context["showEmailStats"] : (function () { throw new RuntimeError('Variable "showEmailStats" does not exist.', 184, $this->source); })()), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 185
            yield "                <div class=\"tab-pane bdr-w-0\" id=\"campaign-email-stats\">
                    <div class=\"row\">
                        <div class=\"col-md-6\">
                            <h4 class=\"text-muted ml-20 mb-md\">";
            // line 188
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.email_stats.weekday"), "html", null, true);
            yield "</h4>
                            <div data-campaign-email-stats-weekdays=\"";
            // line 189
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_metrics_email_weekdays", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 189, $this->source); })()), "id", [], "any", false, false, false, 189), "dateFrom" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFrom"]) || array_key_exists("dateFrom", $context) ? $context["dateFrom"] : (function () { throw new RuntimeError('Variable "dateFrom" does not exist.', 189, $this->source); })()), "Y-m-d"), "dateTo" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateTo"]) || array_key_exists("dateTo", $context) ? $context["dateTo"] : (function () { throw new RuntimeError('Variable "dateTo" does not exist.', 189, $this->source); })()), "Y-m-d")]), "html", null, true);
            yield "\">
                                <div class=\"d-flex jc-center ai-center\">
                                    <div class=\"spinner fs-42\">
                                        <i class=\"ri-loader-3-line ri-spin\"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class=\"col-md-6\">
                            <h4 class=\"text-muted ml-20 mb-md\">";
            // line 198
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.email_stats.hour"), "html", null, true);
            yield "</h4>
                            <div data-campaign-email-stats-hours=\"";
            // line 199
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_metrics_email_hours", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 199, $this->source); })()), "id", [], "any", false, false, false, 199), "dateFrom" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFrom"]) || array_key_exists("dateFrom", $context) ? $context["dateFrom"] : (function () { throw new RuntimeError('Variable "dateFrom" does not exist.', 199, $this->source); })()), "Y-m-d"), "dateTo" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateTo"]) || array_key_exists("dateTo", $context) ? $context["dateTo"] : (function () { throw new RuntimeError('Variable "dateTo" does not exist.', 199, $this->source); })()), "Y-m-d")]), "html", null, true);
            yield "\">
                                <div class=\"d-flex jc-center ai-center\">
                                    <div class=\"spinner fs-42\">
                                        <i class=\"ri-loader-3-line ri-spin\"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                ";
        }
        // line 210
        yield "            </div>
            <!--/ stats -->

            ";
        // line 213
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "

            <!-- tabs controls -->
            <ul class=\"nav nav-tabs nav-tabs-contained\" id=\"campaign_nav_header_ul\">
                <li class=\"active\" id=\"preview_li\">
                    <a href=\"#preview-container\" role=\"tab\" data-toggle=\"tab\">
                        ";
        // line 219
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.preview.header"), "html", null, true);
        yield "
                    </a>
                </li>
                <li class=\"\" id=\"decisions_li\">
                    <a href=\"#decisions-container\" role=\"tab\" data-toggle=\"tab\">
                        ";
        // line 224
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.decisions.header"), "html", null, true);
        yield "
                    </a>
                </li>
                <li class=\"\" id=\"actions_li\">
                    <a href=\"#actions-container\" role=\"tab\" data-toggle=\"tab\">
                        ";
        // line 229
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.actions.header"), "html", null, true);
        yield "
                    </a>
                </li>
                <li class=\"\" id=\"conditions_li\">
                    <a href=\"#conditions-container\" role=\"tab\" data-toggle=\"tab\">
                        ";
        // line 234
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.conditions.header"), "html", null, true);
        yield "
                    </a>
                </li>
                <li class=\"\">
                    <a href=\"#leads-container\" role=\"tab\" data-toggle=\"tab\">
                        ";
        // line 239
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.leads"), "html", null, true);
        yield "
                    </a>
                </li>
                ";
        // line 242
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("tabs", $context);
        yield "
            </ul>
            <!--/ tabs controls -->
        </div>

        <!-- start: tab-content -->
        <div class=\"tab-content pa-md\" id=\"campaign-tab-content\"
             data-event-target-url=\"";
        // line 249
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_event_stats", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 249, $this->source); })()), "id", [], "any", false, false, false, 249), "dateFromValue" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFrom"]) || array_key_exists("dateFrom", $context) ? $context["dateFrom"] : (function () { throw new RuntimeError('Variable "dateFrom" does not exist.', 249, $this->source); })()), "Y-m-d"), "dateToValue" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateTo"]) || array_key_exists("dateTo", $context) ? $context["dateTo"] : (function () { throw new RuntimeError('Variable "dateTo" does not exist.', 249, $this->source); })()), "Y-m-d")]), "html", null, true);
        yield "\">
            <!-- #events-container -->
                <div class=\"active tab-pane fade in bdr-w-0\" id=\"preview-container\">
                    <div class=\"spinner\"><i class=\"fa fa-spin fa-spinner\"></i></div>
                    <div class=\"clearfix\"></div>
                </div>
                <div class=\"tab-pane fade in bdr-w-0\" id=\"decisions-container\">
                    <div class=\"spinner\"><i class=\"fa fa-spin fa-spinner\"></i></div>
                    <div class=\"clearfix\"></div>
                </div>
                <div class=\"tab-pane fade in bdr-w-0\" id=\"actions-container\">
                    <div class=\"spinner\"><i class=\"fa fa-spin fa-spinner\"></i></div>
                    <div class=\"clearfix\"></div>
                </div>
                <div class=\"tab-pane fade in bdr-w-0\" id=\"conditions-container\">
                    <div class=\"spinner\"><i class=\"fa fa-spin fa-spinner\"></i></div>
                    <div class=\"clearfix\"></div>
                </div>
            <!--/ #events-container -->
            <div class=\"tab-pane fade in bdr-w-0 page-list\"
                 id=\"leads-container\"
                 data-target-url=\"";
        // line 270
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_contacts", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["campaign"]) || array_key_exists("campaign", $context) ? $context["campaign"] : (function () { throw new RuntimeError('Variable "campaign" does not exist.', 270, $this->source); })()), "id", [], "any", false, false, false, 270), "page" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 270, $this->source); })()), "session", [], "any", false, false, false, 270), "get", ["mautic.campaign.contact.page", 1], "method", false, false, false, 270)]), "html", null, true);
        yield "\">
                <div class=\"spinner\"><i class=\"ri-loader-3-line ri-spin\"></i></div>
                <div class=\"clearfix\"></div>
            </div>
            ";
        // line 274
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("tabs.content", $context);
        yield "
        </div>
        <!--/ end: tab-content -->

        ";
        // line 278
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("left.section.bottom", $context);
        yield "
    </div>
    <!--/ left section -->

    <!-- right section -->
    ";
        // line 283
        $context["right_top"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("right.section.top", $context);
        // line 284
        yield "    ";
        $context["right_bottom"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("right.section.bottom", $context);
        // line 285
        yield "    ";
        if (((isset($context["right_top"]) || array_key_exists("right_top", $context) ? $context["right_top"] : (function () { throw new RuntimeError('Variable "right_top" does not exist.', 285, $this->source); })()) || (isset($context["right_bottom"]) || array_key_exists("right_bottom", $context) ? $context["right_bottom"] : (function () { throw new RuntimeError('Variable "right_bottom" does not exist.', 285, $this->source); })()))) {
            // line 286
            yield "        <div class=\"col-md-3 bdr-l height-auto\">
            ";
            // line 287
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["right_top"]) || array_key_exists("right_top", $context) ? $context["right_top"] : (function () { throw new RuntimeError('Variable "right_top" does not exist.', 287, $this->source); })()), "html", null, true);
            yield "
            ";
            // line 288
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["right_bottom"]) || array_key_exists("right_bottom", $context) ? $context["right_bottom"] : (function () { throw new RuntimeError('Variable "right_bottom" does not exist.', 288, $this->source); })()), "html", null, true);
            yield "
        </div>
    ";
        }
        // line 291
        yield "    <!--/ right section -->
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
        return "@MauticCampaign/Campaign/details.html.twig";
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
        return array (  516 => 291,  510 => 288,  506 => 287,  503 => 286,  500 => 285,  497 => 284,  495 => 283,  487 => 278,  480 => 274,  473 => 270,  449 => 249,  439 => 242,  433 => 239,  425 => 234,  417 => 229,  409 => 224,  401 => 219,  392 => 213,  387 => 210,  373 => 199,  369 => 198,  357 => 189,  353 => 188,  348 => 185,  346 => 184,  338 => 179,  329 => 173,  322 => 168,  320 => 167,  319 => 166,  310 => 160,  306 => 158,  299 => 154,  295 => 152,  293 => 151,  287 => 148,  279 => 142,  276 => 141,  274 => 140,  270 => 139,  262 => 134,  246 => 120,  240 => 119,  233 => 115,  227 => 112,  223 => 110,  220 => 109,  216 => 108,  212 => 107,  206 => 104,  198 => 99,  194 => 98,  186 => 93,  180 => 90,  168 => 80,  166 => 79,  158 => 73,  151 => 72,  145 => 69,  142 => 61,  140 => 60,  133 => 57,  126 => 56,  121 => 49,  120 => 48,  119 => 47,  118 => 45,  117 => 43,  116 => 42,  115 => 41,  114 => 38,  113 => 37,  112 => 36,  109 => 34,  107 => 29,  105 => 26,  103 => 25,  100 => 24,  97 => 23,  90 => 22,  79 => 20,  72 => 17,  68 => 16,  66 => 10,  65 => 9,  64 => 8,  63 => 5,  62 => 4,  55 => 3,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Campaign/details.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Campaign/details.html.twig");
    }
}
