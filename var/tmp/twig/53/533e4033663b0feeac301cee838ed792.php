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

/* @MauticSms/Sms/details.html.twig */
class __TwigTemplate_af6ef276951f8c1a9db82e7f88332d57 extends Template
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
            'headerTitle' => [$this, 'block_headerTitle'],
            'preHeader' => [$this, 'block_preHeader'],
            'actions' => [$this, 'block_actions'],
            'publishStatus' => [$this, 'block_publishStatus'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 2
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        if ((($tmp =  !(isset($context["isEmbedded"]) || array_key_exists("isEmbedded", $context) ? $context["isEmbedded"] : (function () { throw new RuntimeError('Variable "isEmbedded" does not exist.', 1, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
        }
        // line 80
        $context["smsType"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 80, $this->source); })()), "getSmsType", [], "method", false, false, false, 80);
        // line 81
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["smsType"]) || array_key_exists("smsType", $context) ? $context["smsType"] : (function () { throw new RuntimeError('Variable "smsType" does not exist.', 81, $this->source); })()))) {
            // line 82
            $context["smsType"] = "template";
        }
        // line 85
        $context["translationContent"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Translation/index.html.twig", ["activeEntity" =>         // line 87
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 87, $this->source); })()), "translations" =>         // line 88
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 88, $this->source); })()), "model" => "sms", "actionRoute" => "mautic_sms_action"]);
        // line 93
        $context["showTranslations"] =  !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::trim((isset($context["translationContent"]) || array_key_exists("translationContent", $context) ? $context["translationContent"] : (function () { throw new RuntimeError('Variable "translationContent" does not exist.', 93, $this->source); })())));
        // line 2
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "sms";
        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 6, $this->source); })()), "getName", [], "method", false, false, false, 6), "html", null, true);
        yield from [];
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 9
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 11
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 11, $this->source); })()), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 14
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 14, $this->source); })()), "sms:smses:viewown", [], "array", false, false, false, 14), CoreExtension::getAttribute($this->env, $this->source,         // line 15
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 15, $this->source); })()), "sms:smses:viewother", [], "array", false, false, false, 15), CoreExtension::getAttribute($this->env, $this->source,         // line 16
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 16, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 16))], "routeBase" => "sms", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.sms.smses")]);
        // line 23
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 23, $this->source); })()), "category", [], "any", false, false, false, 23)]);
        yield "
";
        // line 24
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig", ["item" => (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 24, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 27
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 28
        yield "    ";
        $context["customButtons"] = [];
        // line 29
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 31
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 31, $this->source); })()), "customButtons" => ((        // line 32
array_key_exists("customButtons", $context)) ? ((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 32, $this->source); })())) : ([])), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 35
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 35, $this->source); })()), "sms:smses:editown", [], "array", false, false, false, 35), CoreExtension::getAttribute($this->env, $this->source,         // line 36
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 36, $this->source); })()), "sms:smses:editother", [], "array", false, false, false, 36), CoreExtension::getAttribute($this->env, $this->source,         // line 37
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 37, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 37)), "clone" => CoreExtension::getAttribute($this->env, $this->source,         // line 39
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 39, $this->source); })()), "sms:smses:create", [], "array", false, false, false, 39), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 41
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 41, $this->source); })()), "sms:smses:deleteown", [], "array", false, false, false, 41), CoreExtension::getAttribute($this->env, $this->source,         // line 42
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 42, $this->source); })()), "sms:smses:deleteother", [], "array", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source,         // line 43
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 43, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 43))], "routeBase" => "sms"]);
        yield from [];
    }

    // line 51
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 52
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" =>         // line 53
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 53, $this->source); })()), "status" => (((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source,         // line 54
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 54, $this->source); })()), "getPublishUp", [], "method", false, false, false, 54))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("sending") : ("available"))]);
        // line 56
        yield "<div class=\"label__divider\"></div>
";
        // line 57
        $context["tags"] = [["color" => "high-contrast", "icon" => (((        // line 60
(isset($context["smsType"]) || array_key_exists("smsType", $context) ? $context["smsType"] : (function () { throw new RuntimeError('Variable "smsType" does not exist.', 60, $this->source); })()) == "list")) ? ("ri-pie-chart-line") : ("ri-message-2-line")), "label" => (((        // line 61
(isset($context["smsType"]) || array_key_exists("smsType", $context) ? $context["smsType"] : (function () { throw new RuntimeError('Variable "smsType" does not exist.', 61, $this->source); })()) == "list")) ? ("mautic.sms.type.list.header") : ((((        // line 63
(isset($context["smsType"]) || array_key_exists("smsType", $context) ? $context["smsType"] : (function () { throw new RuntimeError('Variable "smsType" does not exist.', 63, $this->source); })()) == "template")) ? ("mautic.sms.type.template.header") : ((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 63, $this->source); })())))))]];
        // line 66
        yield "
";
        // line 68
        $context["tags"] = Twig\Extension\CoreExtension::merge(Twig\Extension\CoreExtension::merge((isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 68, $this->source); })()), (((CoreExtension::getAttribute($this->env, $this->source,         // line 69
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 69, $this->source); })()), "isTranslation", [], "any", false, false, false, 69) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 69, $this->source); })()), "isTranslation", [true], "method", false, false, false, 69))) ? ([["color" => "warm-gray", "label" => "mautic.core.icon_tooltip.translation"]]) : ([]))), (((($tmp = CoreExtension::getAttribute($this->env, $this->source,         // line 72
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 72, $this->source); })()), "isTranslation", [true], "method", false, false, false, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ([["color" => "warm-gray", "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.translation_of", ["%parent%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 73
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 73, $this->source); })()), "parent", [], "any", false, false, false, 73), "name", [], "any", false, false, false, 73)]), "icon" => "ri-translate"]]) : ([])));
        // line 76
        yield "
";
        // line 77
        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 77)->unwrap()->yield(CoreExtension::merge($context, ["tags" => (isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 77, $this->source); })())]));
        yield from [];
    }

    // line 95
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 96
        yield "<!-- start: box layout -->
<div class=\"box-layout\">
    <!-- left section -->
    <div class=\"col-md-7 col-lg-9 height-auto\">
        <div>
            <!-- page detail header -->
            <!-- sms detail collapseable toggler -->
            <div class=\"collapse pr-md pl-md\" id=\"sms-details\">
                <div class=\"pr-md pl-md pb-md\">
                    <div class=\"panel shd-none mb-0\">
                        <table class=\"table table-hover mb-0\">
                            <tbody>";
        // line 108
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 108, $this->source); })())]);
        // line 109
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 109, $this->source); })()), "getSmsType", [], "method", false, false, false, 109) == "list")) {
            // line 110
            yield "                                    <tr>
                                        <td width=\"20%\"><span class=\"fw-b textTitle\">";
            // line 111
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.lists"), "html", null, true);
            yield "</span></td>
                                        <td>
                                            ";
            // line 113
            $context["segments"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 113, $this->source); })()), "getLists", [], "any", false, false, false, 113);
            // line 114
            yield "                                            ";
            $context["segmentNames"] = Twig\Extension\CoreExtension::map($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), CoreExtension::getAttribute($this->env, $this->source, (isset($context["segments"]) || array_key_exists("segments", $context) ? $context["segments"] : (function () { throw new RuntimeError('Variable "segments" does not exist.', 114, $this->source); })()), "toArray", [], "any", false, false, false, 114), function ($__segment__) use ($context, $macros) { $context["segment"] = $__segment__; return CoreExtension::getAttribute($this->env, $this->source, (isset($context["segment"]) || array_key_exists("segment", $context) ? $context["segment"] : (function () { throw new RuntimeError('Variable "segment" does not exist.', 114, $this->source); })()), "getName", [], "any", false, false, false, 114); });
            // line 115
            yield "                                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join((isset($context["segmentNames"]) || array_key_exists("segmentNames", $context) ? $context["segmentNames"] : (function () { throw new RuntimeError('Variable "segmentNames" does not exist.', 115, $this->source); })()), ", "), "html", null, true);
            yield "
                                        </td>
                                    </tr>
                                ";
        }
        // line 119
        yield "                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
            <!--/ sms detail collapseable toggler -->
        <div>
            <div class=\"hr-expand nm\">
                <span data-toggle=\"tooltip\" title=\"Detail\">
                    <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\" data-target=\"#sms-details\">
                        <span class=\"caret\"></span> ";
        // line 130
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "
                    </a>
                </span>
            </div>
            <!-- some stats -->
            <div class=\"pa-md\">
                <div class=\"row\">
                    <div class=\"col-sm-12\">
                        ";
        // line 138
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["security"]) || array_key_exists("security", $context) ? $context["security"] : (function () { throw new RuntimeError('Variable "security" does not exist.', 138, $this->source); })()), "isGranted", ["lead:leads:viewown"], "method", false, false, false, 138)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 139
            yield "                        ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/stat--icon.html.twig", ["stats" => [["title" => "mautic.lead.lead.contacts.sms_sent", "value" => CoreExtension::getAttribute($this->env, $this->source,             // line 142
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 142, $this->source); })()), "sentCount", [], "any", false, false, false, 142), "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.sms_sent") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 144
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 144, $this->source); })()), "id", [], "any", false, false, false, 144))]), "icon" => "ri-message-2-line"]]]);
            // line 148
            yield "
                        ";
        }
        // line 150
        yield "                        <div class=\"panel\">
                            <div class=\"panel-body box-layout\">
                                <div class=\"col-md-3 va-m\">
                                    <h5 class=\"text-white dark-md fw-sb mb-xs\">
                                        <span class=\"ri-line-chart-fill\"></span>
                                        ";
        // line 155
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.stats"), "html", null, true);
        yield "
                                    </h5>
                                </div>
                                <div class=\"col-md-9 va-m\">";
        // line 159
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" => (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 159, $this->source); })()), "class" => "pull-right"]);
        // line 160
        yield "</div>
                            </div>
                            <div class=\"d-flex fd-column pt-0 pl-15 pb-15 pr-15 min-h-256\">";
        // line 163
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/chart.html.twig", ["chartData" => (isset($context["entityViews"]) || array_key_exists("entityViews", $context) ? $context["entityViews"] : (function () { throw new RuntimeError('Variable "entityViews" does not exist.', 163, $this->source); })()), "chartType" => "line", "chartHeight" => 300]);
        // line 164
        yield "</div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ stats -->

            ";
        // line 171
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "

            <!-- tabs controls -->
            <ul class=\"nav nav-tabs nav-tabs-contained\">
                <li class=\"active\">
                    <a href=\"#clicks-container\" role=\"tab\" data-toggle=\"tab\">
                        ";
        // line 177
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.trackable.click_counts"), "html", null, true);
        yield "
                    </a>
                </li>
                <li class=\"\">
                    <a href=\"#contacts-container\" role=\"tab\" data-toggle=\"tab\">
                        ";
        // line 182
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.leads"), "html", null, true);
        yield "
                    </a>
                </li>

                ";
        // line 186
        if ((($tmp = (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 186, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 187
            yield "                    <li>
                        <a href=\"#translation-container\" role=\"tab\" data-toggle=\"tab\">
                            ";
            // line 189
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.translations"), "html", null, true);
            yield "
                        </a>
                    </li>
                ";
        }
        // line 193
        yield "            </ul>
            <!--/ tabs controls -->
        </div>

        <!-- start: tab-content -->
        <div class=\"tab-content pa-md\">
            <div class=\"tab-pane active bdr-w-0\" id=\"clicks-container\">";
        // line 200
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticPage/Trackable/click_counts.html.twig", ["trackables" =>         // line 201
(isset($context["trackables"]) || array_key_exists("trackables", $context) ? $context["trackables"] : (function () { throw new RuntimeError('Variable "trackables" does not exist.', 201, $this->source); })()), "entity" =>         // line 202
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 202, $this->source); })()), "channel" => "sms"]);
        // line 205
        yield "</div>

            <div class=\"tab-pane fade in bdr-w-0 page-list\" id=\"contacts-container\">
                ";
        // line 208
        yield (isset($context["contacts"]) || array_key_exists("contacts", $context) ? $context["contacts"] : (function () { throw new RuntimeError('Variable "contacts" does not exist.', 208, $this->source); })());
        yield "
            </div>

            ";
        // line 211
        if ((($tmp = (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 211, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 212
            yield "                <div class=\"tab-pane bdr-w-0\" id=\"translation-container\">
                    ";
            // line 213
            yield (isset($context["translationContent"]) || array_key_exists("translationContent", $context) ? $context["translationContent"] : (function () { throw new RuntimeError('Variable "translationContent" does not exist.', 213, $this->source); })());
            yield "
                </div>
            ";
        }
        // line 216
        yield "        </div>
        <!-- end: tab-content -->
    </div>
    <!--/ left section -->

    <!-- right section -->
    <div class=\"col-md-5 col-lg-3 height-auto\">
        <!-- activity feed -->
        <div class=\"mb-48\" style=\"zoom: 0.8;\">";
        // line 224
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticSms/Sms/preview.html.twig");
        yield "</div>";
        // line 225
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/recentactivity.html.twig", ["logs" => (isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 225, $this->source); })())]);
        // line 226
        yield "</div>
    <!--/ right section -->
    <input name=\"entityId\" id=\"entityId\" type=\"hidden\" value=\"";
        // line 228
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 228, $this->source); })()), "getId", [], "method", false, false, false, 228), "html", null, true);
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
        return "@MauticSms/Sms/details.html.twig";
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
        return array (  378 => 228,  374 => 226,  372 => 225,  369 => 224,  359 => 216,  353 => 213,  350 => 212,  348 => 211,  342 => 208,  337 => 205,  335 => 202,  334 => 201,  333 => 200,  325 => 193,  318 => 189,  314 => 187,  312 => 186,  305 => 182,  297 => 177,  288 => 171,  279 => 164,  277 => 163,  273 => 160,  271 => 159,  265 => 155,  258 => 150,  254 => 148,  252 => 144,  251 => 142,  249 => 139,  247 => 138,  236 => 130,  223 => 119,  215 => 115,  212 => 114,  210 => 113,  205 => 111,  202 => 110,  200 => 109,  198 => 108,  185 => 96,  178 => 95,  173 => 77,  170 => 76,  168 => 73,  167 => 72,  166 => 69,  165 => 68,  162 => 66,  160 => 63,  159 => 61,  158 => 60,  157 => 57,  154 => 56,  152 => 54,  151 => 53,  150 => 52,  143 => 51,  138 => 43,  137 => 42,  136 => 41,  135 => 39,  134 => 37,  133 => 36,  132 => 35,  131 => 32,  130 => 31,  129 => 29,  126 => 28,  119 => 27,  112 => 24,  108 => 23,  106 => 16,  105 => 15,  104 => 14,  103 => 11,  102 => 9,  95 => 8,  84 => 6,  73 => 5,  68 => 2,  66 => 93,  64 => 88,  63 => 87,  62 => 85,  59 => 82,  57 => 81,  55 => 80,  52 => 1,  45 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticSms/Sms/details.html.twig", "/var/www/html/mautic/app/bundles/SmsBundle/Resources/views/Sms/details.html.twig");
    }
}
