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

/* @MauticEmail/Email/details.html.twig */
class __TwigTemplate_90da0a25146b005e4372b4703a5f105d extends Template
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
            'headerTitle' => [$this, 'block_headerTitle'],
            'mauticContent' => [$this, 'block_mauticContent'],
            'preHeader' => [$this, 'block_preHeader'],
            'publishStatus' => [$this, 'block_publishStatus'],
            'actions' => [$this, 'block_actions'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->load((((($tmp = (isset($context["isEmbedded"]) || array_key_exists("isEmbedded", $context) ? $context["isEmbedded"] : (function () { throw new RuntimeError('Variable "isEmbedded" does not exist.', 1, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("@MauticCore/Default/raw_output.html.twig") : ("@MauticCore/Default/content.html.twig")), 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 27
        $context["variantContent"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Variant/index.html.twig", ["activeEntity" =>         // line 28
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 28, $this->source); })()), "variants" =>         // line 29
(isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 29, $this->source); })()), "abTestResults" =>         // line 30
(isset($context["abTestResults"]) || array_key_exists("abTestResults", $context) ? $context["abTestResults"] : (function () { throw new RuntimeError('Variable "abTestResults" does not exist.', 30, $this->source); })()), "model" => "email", "actionRoute" => "mautic_email_action"]);
        // line 35
        $context["showVariants"] = (array_key_exists("variantContent", $context) &&  !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::trim((isset($context["variantContent"]) || array_key_exists("variantContent", $context) ? $context["variantContent"] : (function () { throw new RuntimeError('Variable "variantContent" does not exist.', 35, $this->source); })()))));
        // line 37
        $context["translationContent"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Translation/index.html.twig", ["activeEntity" =>         // line 39
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 39, $this->source); })()), "translations" =>         // line 40
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 40, $this->source); })()), "model" => "email", "actionRoute" => "mautic_email_action"]);
        // line 46
        $context["showTranslations"] =  !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::trim((isset($context["translationContent"]) || array_key_exists("translationContent", $context) ? $context["translationContent"] : (function () { throw new RuntimeError('Variable "translationContent" does not exist.', 46, $this->source); })())));
        // line 47
        $context["emailType"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 47, $this->source); })()), "emailType", [], "any", false, false, false, 47);
        // line 49
        if ((($tmp =  !array_key_exists("emailType", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 50
            $context["emailType"] = "template";
        }
        // line 52
        $context["customButtons"] = [];
        // line 54
        if ((($tmp =  !(isset($context["isEmbedded"]) || array_key_exists("isEmbedded", $context) ? $context["isEmbedded"] : (function () { throw new RuntimeError('Variable "isEmbedded" does not exist.', 54, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 55
            if (("list" == (isset($context["emailType"]) || array_key_exists("emailType", $context) ? $context["emailType"] : (function () { throw new RuntimeError('Variable "emailType" does not exist.', 55, $this->source); })()))) {
                // line 56
                $context["sendButton"] = ["attr" => ["data-toggle" => "ajax", "href" => (((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 59
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 59, $this->source); })()), "isBackgroundSending", [], "method", false, false, false, 59)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("javascript:void(0);") : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "send", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 59, $this->source); })()), "getId", [], "method", false, false, false, 59)])))], "iconClass" => "ri-send-plane-line", "btnText" => "mautic.email.send", "primary" => true, "priority" => 500];
                // line 66
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 66, $this->source); })()), "isBackgroundSending", [], "method", false, false, false, 66)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 67
                    $context["sendButton"] = Twig\Extension\CoreExtension::merge((isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 67, $this->source); })()), ["tooltip" => "mautic.email.send.disabled"]);
                    // line 68
                    $context["sendButton"] = Twig\Extension\CoreExtension::merge((isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 68, $this->source); })()), ["attr" => ["disabled" => true]]);
                }
                // line 71
                $context["customButtons"] = Twig\Extension\CoreExtension::merge((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 71, $this->source); })()), [(isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 71, $this->source); })())]);
            }
            // line 73
            $context["sendButtons"] = [];
            // line 74
            if (("list" == (isset($context["emailType"]) || array_key_exists("emailType", $context) ? $context["emailType"] : (function () { throw new RuntimeError('Variable "emailType" does not exist.', 74, $this->source); })()))) {
                // line 75
                $context["scheduleButton"] = ["attr" => ["class" => "btn btn-tertiary btn-nospin", "data-toggle" => "ajaxmodal", "data-target" => "#MauticSharedModal", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "scheduleSend", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                 // line 80
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 80, $this->source); })()), "getId", [], "method", false, false, false, 80)]), "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.send.schedule")], "iconClass" => "ri-calendar-schedule-line", "btnText" => "mautic.email.send.schedule", "primary" => true, "priority" => 400];
                // line 88
                $context["customButtons"] = Twig\Extension\CoreExtension::merge((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 88, $this->source); })()), [(isset($context["scheduleButton"]) || array_key_exists("scheduleButton", $context) ? $context["scheduleButton"] : (function () { throw new RuntimeError('Variable "scheduleButton" does not exist.', 88, $this->source); })())]);
            }
            // line 90
            $context["sendExampleButton"] = ["attr" => ["id" => "sendEmailButton", "class" => "btn btn-tertiary btn-nospin", "data-toggle" => "ajaxmodal", "data-target" => "#MauticSharedModal", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "sendExample", "objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 96
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 96, $this->source); })()), "getId", [], "method", false, false, false, 96)]), "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.send.example")], "iconClass" => "ri-mail-send-line", "btnText" => "mautic.email.send.example", "primary" => true, "priority" => 300];
            // line 104
            $context["customButtons"] = Twig\Extension\CoreExtension::merge((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 104, $this->source); })()), [(isset($context["sendExampleButton"]) || array_key_exists("sendExampleButton", $context) ? $context["sendExampleButton"] : (function () { throw new RuntimeError('Variable "sendExampleButton" does not exist.', 104, $this->source); })())]);
            // line 105
            $context["heatmapButton"] = ["attr" => ["class" => "btn btn-tertiary btn-nospin", "data-toggle" => "email-heatmap", "data-email" => CoreExtension::getAttribute($this->env, $this->source,             // line 109
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 109, $this->source); })()), "getId", [], "method", false, false, false, 109), "data-target" => "#MauticSharedModal", "href" => "#", "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.heatmap.click_heatmap")], "iconClass" => "ri-fire-line", "btnText" => "mautic.email.heatmap.click_heatmap"];
            // line 117
            $context["customButtons"] = Twig\Extension\CoreExtension::merge((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 117, $this->source); })()), [(isset($context["heatmapButton"]) || array_key_exists("heatmapButton", $context) ? $context["heatmapButton"] : (function () { throw new RuntimeError('Variable "heatmapButton" does not exist.', 117, $this->source); })())]);
        }
        // line 121
        $context["allowAbTest"] = (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 121, $this->source); })()), "isTranslation", [true], "method", false, false, false, 121) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 121, $this->source); })()), "parent", [], "array", false, false, false, 121), "isVariant", [true], "method", false, false, false, 121))) ? (false) : (true));
        // line 1
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 3, $this->source); })()), "name", [], "any", false, false, false, 3), "html", null, true);
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "email";
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield "    ";
        if ((($tmp =  !(isset($context["isEmbedded"]) || array_key_exists("isEmbedded", $context) ? $context["isEmbedded"] : (function () { throw new RuntimeError('Variable "isEmbedded" does not exist.', 8, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>             // line 10
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 10, $this->source); })()), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,             // line 13
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 13, $this->source); })()), "email:emails:viewown", [], "array", false, false, false, 13), CoreExtension::getAttribute($this->env, $this->source,             // line 14
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 14, $this->source); })()), "email:emails:viewother", [], "array", false, false, false, 14), CoreExtension::getAttribute($this->env, $this->source,             // line 15
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 15, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 15))], "routeBase" => "email", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.emails"), "customButtons" => []]);
        }
        // line 23
        yield "    ";
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 23, $this->source); })()), "category", [], "any", false, false, false, 23)]);
        yield "
    ";
        // line 24
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig", ["item" => (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 24, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 123
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 124
        yield "    ";
        if ((($tmp =  !(isset($context["isEmbedded"]) || array_key_exists("isEmbedded", $context) ? $context["isEmbedded"] : (function () { throw new RuntimeError('Variable "isEmbedded" does not exist.', 124, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 125
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" =>             // line 126
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 126, $this->source); })()), "status" => (((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source,             // line 127
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 127, $this->source); })()), "getPublishUp", [], "method", false, false, false, 127))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("sending") : ("available")), "sendingStatus" => CoreExtension::getAttribute($this->env, $this->source,             // line 128
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 128, $this->source); })()), "getSendingStatus", [], "method", false, false, false, 128)]);
            // line 130
            yield "<div class=\"label__divider\"></div>

        ";
            // line 132
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 132)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["color" => "high-contrast", "icon" => (((            // line 135
(isset($context["emailType"]) || array_key_exists("emailType", $context) ? $context["emailType"] : (function () { throw new RuntimeError('Variable "emailType" does not exist.', 135, $this->source); })()) == "list")) ? ("ri-pie-chart-line") : ("ri-mail-open-line")), "label" => (((            // line 136
(isset($context["emailType"]) || array_key_exists("emailType", $context) ? $context["emailType"] : (function () { throw new RuntimeError('Variable "emailType" does not exist.', 136, $this->source); })()) == "list")) ? ("mautic.email.type.list.header") : ((((            // line 138
(isset($context["emailType"]) || array_key_exists("emailType", $context) ? $context["emailType"] : (function () { throw new RuntimeError('Variable "emailType" does not exist.', 138, $this->source); })()) == "template")) ? ("mautic.email.type.template.header") : ((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 138, $this->source); })())))))]]]));
            // line 141
            yield "
        ";
            // line 142
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 142, $this->source); })()), "isVariant", [], "any", false, false, false, 142) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 142, $this->source); })()), "isVariant", [true], "method", false, false, false, 142))) {
                // line 143
                yield "            ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 143)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["color" => "blue", "label" => "mautic.email.icon_tooltip.abtest", "icon" => "ri-a-b", "icon_only" => true]]]));
                // line 146
                yield "        ";
            }
            // line 147
            yield "        ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 147, $this->source); })()), "isVariant", [true], "method", false, false, false, 147)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 148
                yield "            ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 148)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["color" => "warm-gray", "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.variant_of", ["%parent%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 151
(isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 151, $this->source); })()), "parent", [], "any", false, false, false, 151), "getName", [], "method", false, false, false, 151)]), "icon" => "ri-organization-chart", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 154
(isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 154, $this->source); })()), "parent", [], "any", false, false, false, 154), "id", [], "any", false, false, false, 154)]), "data-toggle" => "ajax"]]]]));
                // line 159
                yield "        ";
            }
            // line 160
            yield "
        ";
            // line 161
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 161, $this->source); })()), "isTranslation", [], "any", false, false, false, 161) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 161, $this->source); })()), "isTranslation", [true], "method", false, false, false, 161))) {
                // line 162
                yield "            ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 162)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["color" => "blue", "label" => "mautic.core.icon_tooltip.translation", "icon" => "ri-translate", "icon_only" => true]]]));
                // line 165
                yield "        ";
            }
            // line 166
            yield "        ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 166, $this->source); })()), "isTranslation", [true], "method", false, false, false, 166)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 167
                yield "            ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 167)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["color" => "warm-gray", "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.translation_of", ["%parent%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 170
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 170, $this->source); })()), "parent", [], "any", false, false, false, 170), "name", [], "any", false, false, false, 170)]), "icon" => "ri-translate", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 173
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 173, $this->source); })()), "parent", [], "any", false, false, false, 173), "id", [], "any", false, false, false, 173)]), "data-toggle" => "ajax"]]]]));
                // line 178
                yield "        ";
            }
            // line 179
            yield "        ";
            // line 180
            yield "        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["email"] ?? null), "language", [], "any", true, true, false, 180) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 180, $this->source); })()), "language", [], "any", false, false, false, 180)))) {
                // line 181
                yield "            ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 181)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Mautic\CoreBundle\Twig\Extension\LanguageExtension']->getLanguageName(CoreExtension::getAttribute($this->env, $this->source,                 // line 183
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 183, $this->source); })()), "language", [], "any", false, false, false, 183)), "icon" => "ri-translate-2", "color" => "warm-gray", "attributes" => ["data-toggle" => "tooltip", "data-placement" => "top", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.language")]]]]));
                // line 193
                yield "        ";
            }
            // line 194
            yield "
    ";
        }
        yield from [];
    }

    // line 198
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 199
        yield "    ";
        if ((($tmp =  !(isset($context["isEmbedded"]) || array_key_exists("isEmbedded", $context) ? $context["isEmbedded"] : (function () { throw new RuntimeError('Variable "isEmbedded" does not exist.', 199, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 200
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>             // line 201
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 201, $this->source); })()), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,             // line 204
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 204, $this->source); })()), "email:emails:editown", [], "array", false, false, false, 204), CoreExtension::getAttribute($this->env, $this->source,             // line 205
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 205, $this->source); })()), "email:emails:editother", [], "array", false, false, false, 205), CoreExtension::getAttribute($this->env, $this->source,             // line 206
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 206, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 206)), "clone" => CoreExtension::getAttribute($this->env, $this->source,             // line 208
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 208, $this->source); })()), "email:emails:create", [], "array", false, false, false, 208), "abtest" => (            // line 209
(isset($context["allowAbTest"]) || array_key_exists("allowAbTest", $context) ? $context["allowAbTest"] : (function () { throw new RuntimeError('Variable "allowAbTest" does not exist.', 209, $this->source); })()) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 209, $this->source); })()), "email:emails:create", [], "array", false, false, false, 209)), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,             // line 211
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 211, $this->source); })()), "email:emails:deleteown", [], "array", false, false, false, 211), CoreExtension::getAttribute($this->env, $this->source,             // line 212
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 212, $this->source); })()), "email:emails:deleteother", [], "array", false, false, false, 212), CoreExtension::getAttribute($this->env, $this->source,             // line 213
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 213, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 213))], "routeBase" => "email", "customButtons" =>             // line 217
(isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 217, $this->source); })())]);
        }
        yield from [];
    }

    // line 222
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 223
        yield "  <!-- start: box layout -->
  <div class=\"box-layout\">
      <!-- left section -->
      <div class=\"col-md-9 height-auto\">
          <div>
              <!-- email detail header -->
              <div class=\"pr-md pl-md pt-lg pb-lg\">
                  <div class=\"box-layout\">
                      <div class=\"col-xs-10\">
                          <div>";
        // line 232
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 232, $this->source); })()), "subject", [], "any", false, false, false, 232), "html", null, true);
        yield "</div>
                          <div class=\"text-secondary\">";
        // line 233
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["emailPreview"]) || array_key_exists("emailPreview", $context) ? $context["emailPreview"] : (function () { throw new RuntimeError('Variable "emailPreview" does not exist.', 233, $this->source); })()), "html", null, true);
        yield "</div>
                      </div>
                  </div>
              </div>
              <!--/ email detail header -->

              <!-- email detail collapseable -->
              <div class=\"collapse pr-md pl-md\" id=\"email-details\">
                  <div class=\"pr-md pl-md pb-md\">
                      <div class=\"panel shd-none mb-0\">
                          <table class=\"table table-hover mb-0\">
                              <tbody>";
        // line 245
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 245, $this->source); })())]);
        // line 246
        yield "<tr>
                                  <td width=\"20%\">
                                      <span class=\"fw-b\">";
        // line 248
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.form.theme"), "html", null, true);
        yield "</span>
                                  </td>
                                  <td>";
        // line 250
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 250, $this->source); })()), "template", [], "any", false, false, false, 250), "html", null, true);
        yield "</td>
                              </tr>
                              ";
        // line 252
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 252, $this->source); })()), "fromName", [], "any", false, false, false, 252)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 253
            yield "                                  <tr>
                                      <td width=\"20%\">
                                          <span class=\"fw-b\">";
            // line 255
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.from_name"), "html", null, true);
            yield "</span>
                                      </td>
                                      <td>";
            // line 257
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 257, $this->source); })()), "fromName", [], "any", false, false, false, 257), "html", null, true);
            yield "</td>
                                  </tr>
                              ";
        }
        // line 260
        yield "                              ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 260, $this->source); })()), "fromAddress", [], "any", false, false, false, 260)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 261
            yield "                                  <tr>
                                      <td width=\"20%\">
                                          <span class=\"fw-b\">";
            // line 263
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.from_email"), "html", null, true);
            yield "</span>
                                      </td>
                                      <td>";
            // line 265
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 265, $this->source); })()), "fromAddress", [], "any", false, false, false, 265), "html", null, true);
            yield "</td>
                                  </tr>
                              ";
        }
        // line 268
        yield "                              ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 268, $this->source); })()), "replyToAddress", [], "any", false, false, false, 268)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 269
            yield "                                  <tr>
                                      <td width=\"20%\">
                                          <span class=\"fw-b\">";
            // line 271
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.reply_to_email"), "html", null, true);
            yield "</span>
                                      </td>
                                      <td>";
            // line 273
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 273, $this->source); })()), "replyToAddress", [], "any", false, false, false, 273), "html", null, true);
            yield "</td>
                                  </tr>
                              ";
        }
        // line 276
        yield "                              ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 276, $this->source); })()), "bccAddress", [], "any", false, false, false, 276)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 277
            yield "                                  <tr>
                                      <td width=\"20%\">
                                          <span class=\"fw-b\">";
            // line 279
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.bcc"), "html", null, true);
            yield "</span>
                                      </td>
                                      <td>";
            // line 281
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 281, $this->source); })()), "bccAddress", [], "any", false, false, false, 281), "html", null, true);
            yield "</td>
                                  </tr>
                              ";
        }
        // line 284
        yield "                              ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 284, $this->source); })()), "getPreheaderText", [], "method", false, false, false, 284)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 285
            yield "                                <tr>
                                    <td width=\"20%\">
                                        <span class=\"fw-b\">";
            // line 287
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.preheader_text"), "html", null, true);
            yield "</span>
                                    </td>
                                    <td>";
            // line 289
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 289, $this->source); })()), "getPreheaderText", [], "method", false, false, false, 289), "html", null, true);
            yield "</td>
                                </tr>
                              ";
        }
        // line 292
        yield "                              ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 292, $this->source); })()), "headers", [], "any", false, false, false, 292)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 293
            yield "                                  <tr>
                                      <td width=\"20%\">
                                          <span class=\"fw-b\">";
            // line 295
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.custom_headers"), "html", null, true);
            yield "</span>
                                      </td>
                                      <td>";
            // line 297
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\FormatterExtension']->simpleArrayToHtml(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 297, $this->source); })()), "headers", [], "any", false, false, false, 297));
            yield "</td>
                                  </tr>
                              ";
        }
        // line 300
        yield "                              <tr>
                                  <td width=\"20%\">
                                      <span class=\"fw-b\" data-toggle=\"tooltip\" data-placement=\"right\" title=\"";
        // line 302
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.sent.details"), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.sent"), "html", null, true);
        yield " <i class=\"ri-question-line\"></i></span>
                                  </td>
                                  <td>";
        // line 304
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 304, $this->source); })()), "sentCount", [], "any", false, false, false, 304), "html", null, true);
        yield "</td>
                              </tr>
                              <tr>
                                  <td width=\"20%\">
                                      <span class=\"fw-b\">";
        // line 308
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.delivered"), "html", null, true);
        yield "</span>
                                  </td>
                                  <td data-email-stat-delivered-for=\"";
        // line 310
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 310, $this->source); })()), "id", [], "any", false, false, false, 310), "html", null, true);
        yield "\"><div class=\"spinner\"><i class=\"ri-loader-3-line ri-spin\"></i></div></td>
                              </tr>
                              <tr>
                                  <td width=\"20%\">
                                      <span class=\"fw-b\">";
        // line 314
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.stat.read"), "html", null, true);
        yield "</span>
                                  </td>
                                  <td>";
        // line 316
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 316, $this->source); })()), "readCount", [], "any", false, false, false, 316), "html", null, true);
        yield "</td>
                              </tr>
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
              <!--/ email detail collapseable -->
          </div>

          <div>
              <!-- email detail collapseable toggler -->
              <div class=\"hr-expand nm\">
                <span data-toggle=\"tooltip\" title=\"";
        // line 329
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "\">
                    <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\" data-target=\"#email-details\">
                      <span class=\"caret\"></span> ";
        // line 331
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "
                    </a>
                </span>
              </div>
              <!--/ email detail collapseable toggler -->

              ";
        // line 337
        $context["isVariant"] = ((((isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 337, $this->source); })()) || (isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 337, $this->source); })()))) ? (((isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 337, $this->source); })()) || (isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 337, $this->source); })()))) : (0));
        // line 338
        yield "              ";
        $context["dateFrom"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 338, $this->source); })()), "children", [], "any", false, false, false, 338), "date_from", [], "array", false, false, false, 338), "vars", [], "any", false, false, false, 338), "data", [], "array", false, false, false, 338);
        // line 339
        yield "              ";
        $context["dateTo"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 339, $this->source); })()), "children", [], "any", false, false, false, 339), "date_to", [], "array", false, false, false, 339), "vars", [], "any", false, false, false, 339), "data", [], "array", false, false, false, 339);
        // line 340
        yield "
              <!-- some stats -->
              <div class=\"pt-15 pl-15 pr-15\">
                  <div class=\"row\">
                      <div class=\"col-sm-12\">
                        ";
        // line 345
        if ((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("lead:leads:viewown")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 346
            yield "                            ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/stat--icon.html.twig", ["stats" => [["title" => "mautic.email.stat.sent", "value" => CoreExtension::getAttribute($this->env, $this->source,             // line 349
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 349, $this->source); })()), "getSentCount", [true], "method", false, false, false, 349), "tooltip" => "mautic.email.stat.sent.details", "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_sent") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 351
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 351, $this->source); })()), "getId", [], "method", false, false, false, 351))]), "icon" => "ri-mail-unread-line"], ["title" => "mautic.email.stat.read", "value" => CoreExtension::getAttribute($this->env, $this->source,             // line 356
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 356, $this->source); })()), "getReadCount", [true], "method", false, false, false, 356), "desc" => (CoreExtension::getAttribute($this->env, $this->source,             // line 357
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 357, $this->source); })()), "getReadPercentage", [true], "method", false, false, false, 357) . "%"), "tooltip" => "mautic.email.stat.read.tooltip", "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_read") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 359
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 359, $this->source); })()), "getId", [], "method", false, false, false, 359))]), "icon" => "ri-mail-open-line"], ["title" => "mautic.email.stat.queued", "value" => CoreExtension::getAttribute($this->env, $this->source,             // line 364
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 364, $this->source); })()), "getQueuedCount", [], "method", false, false, false, 364), "tooltip" => "mautic.email.stat.queued.tooltip", "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_queued") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 366
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 366, $this->source); })()), "getId", [], "method", false, false, false, 366))]), "icon" => "ri-mail-send-line"], ["title" => "mautic.email.stat.pending", "value" => CoreExtension::getAttribute($this->env, $this->source,             // line 371
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 371, $this->source); })()), "getPendingCount", [], "method", false, false, false, 371), "tooltip" => "mautic.email.stat.leadcount.tooltip", "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.email_pending") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 373
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 373, $this->source); })()), "getId", [], "method", false, false, false, 373))]), "icon" => "ri-more-fill"]]]);
            // line 376
            yield "
                        ";
        }
        // line 378
        yield "                      </div>
                  </div>
              </div>
              <!--/ stats -->

              <div class=\"stats-menu pl-md mt-lg\">
                  <!-- tabs controls -->
                  <ul class=\"nav nav-tabs nav-tabs-contained\">
                      <li class=\"active\">
                          <a href=\"#stats-container\" role=\"tab\" data-toggle=\"tab\">
                              ";
        // line 388
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.thead.stats"), "html", null, true);
        yield "
                          </a>
                      </li>
                      <li>
                          <a href=\"#reads-map-container\" role=\"tab\" data-toggle=\"tab\" data-load=\"map\">
                              ";
        // line 393
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.thead.maps"), "html", null, true);
        yield "
                          </a>
                      </li>
                  </ul>
                  <!--/ tabs controls -->

                  <div class=\"date-range\">
                      ";
        // line 400
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" =>         // line 401
(isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 401, $this->source); })())]);
        // line 402
        yield "
                  </div>
              </div>

              <div class=\"stats-menu__content tab-content pa-md mb-lg shd-sm\">
                  <div class=\"tab-pane active bdr-w-0\" id=\"stats-container\">
                      <div id=\"emailGraphStats\"
                           data-graph-url=\"";
        // line 409
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_graph_stats", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 409, $this->source); })()), "id", [], "any", false, false, false, 409), "isVariant" => (isset($context["isVariant"]) || array_key_exists("isVariant", $context) ? $context["isVariant"] : (function () { throw new RuntimeError('Variable "isVariant" does not exist.', 409, $this->source); })()), "dateFrom" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFrom"]) || array_key_exists("dateFrom", $context) ? $context["dateFrom"] : (function () { throw new RuntimeError('Variable "dateFrom" does not exist.', 409, $this->source); })()), "Y-m-d"), "dateTo" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateTo"]) || array_key_exists("dateTo", $context) ? $context["dateTo"] : (function () { throw new RuntimeError('Variable "dateTo" does not exist.', 409, $this->source); })()), "Y-m-d")]), "html", null, true);
        yield "\"
                      >
                          <div class=\"spinner\">
                              <i class=\"ri-loader-3-line ri-spin\"></i>
                          </div>
                      </div>

                  </div>
                  <div class=\"tab-pane bdr-w-0\" id=\"reads-map-container\"
                       data-map-url=\"";
        // line 418
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_map_stats", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 418, $this->source); })()), "id", [], "any", false, false, false, 418), "isVariant" => (isset($context["isVariant"]) || array_key_exists("isVariant", $context) ? $context["isVariant"] : (function () { throw new RuntimeError('Variable "isVariant" does not exist.', 418, $this->source); })()), "dateFrom" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFrom"]) || array_key_exists("dateFrom", $context) ? $context["dateFrom"] : (function () { throw new RuntimeError('Variable "dateFrom" does not exist.', 418, $this->source); })()), "Y-m-d"), "dateTo" => $this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateTo"]) || array_key_exists("dateTo", $context) ? $context["dateTo"] : (function () { throw new RuntimeError('Variable "dateTo" does not exist.', 418, $this->source); })()), "Y-m-d")]), "html", null, true);
        yield "\"
                  >
                      <div class=\"spinner\">
                          <i class=\"ri-loader-3-line ri-spin\"></i>
                      </div>
                  </div>
              </div>

              ";
        // line 426
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "

              <!-- tabs controls -->
              <ul class=\"nav nav-tabs nav-tabs-contained\">
                  <li class=\"active\">
                      <a href=\"#clicks-container\" role=\"tab\" data-toggle=\"tab\">
                          ";
        // line 432
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.trackable.click_counts"), "html", null, true);
        yield "
                      </a>
                  </li>
                  <li>
                      <a href=\"#contacts-container\" role=\"tab\" data-toggle=\"tab\">
                          ";
        // line 437
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.associated.contacts"), "html", null, true);
        yield "
                      </a>
                  </li>
                  ";
        // line 440
        if ((($tmp = (isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 440, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 441
            yield "                      <li>
                          <a href=\"#variants-container\" role=\"tab\" data-toggle=\"tab\">
                              ";
            // line 443
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.variants"), "html", null, true);
            yield "
                          </a>
                      </li>
                  ";
        }
        // line 447
        yield "                  ";
        if ((($tmp = (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 447, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 448
            yield "                      <li>
                          <a href=\"#translation-container\" role=\"tab\" data-toggle=\"tab\">
                              ";
            // line 450
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.translations"), "html", null, true);
            yield "
                          </a>
                      </li>
                  ";
        }
        // line 454
        yield "              </ul>
              <!--/ tabs controls -->
          </div>

          <!-- start: tab-content -->
          <div class=\"tab-content pa-md\">
              <div class=\"tab-pane active bdr-w-0\" id=\"clicks-container\">";
        // line 461
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticPage/Trackable/click_counts.html.twig", ["trackables" =>         // line 462
(isset($context["trackables"]) || array_key_exists("trackables", $context) ? $context["trackables"] : (function () { throw new RuntimeError('Variable "trackables" does not exist.', 462, $this->source); })()), "entity" =>         // line 463
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 463, $this->source); })()), "channel" => "email"]);
        // line 466
        yield "</div>

              <div class=\"tab-pane bdr-w-0 page-list\" id=\"contacts-container\">
                  ";
        // line 469
        yield (isset($context["contacts"]) || array_key_exists("contacts", $context) ? $context["contacts"] : (function () { throw new RuntimeError('Variable "contacts" does not exist.', 469, $this->source); })());
        yield "
              </div>

              ";
        // line 472
        if ((($tmp = (isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 472, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 473
            yield "                  <!-- #variants-container -->
                  <div class=\"tab-pane bdr-w-0\" id=\"variants-container\">
                      ";
            // line 475
            yield (isset($context["variantContent"]) || array_key_exists("variantContent", $context) ? $context["variantContent"] : (function () { throw new RuntimeError('Variable "variantContent" does not exist.', 475, $this->source); })());
            yield "
                  </div>
                  <!--/ #variants-container -->
              ";
        }
        // line 479
        yield "
              <!-- #translation-container -->
              ";
        // line 481
        if ((($tmp = (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 481, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 482
            yield "                  <div class=\"tab-pane bdr-w-0\" id=\"translation-container\">
                      ";
            // line 483
            yield (isset($context["translationContent"]) || array_key_exists("translationContent", $context) ? $context["translationContent"] : (function () { throw new RuntimeError('Variable "translationContent" does not exist.', 483, $this->source); })());
            yield "
                  </div>
              ";
        }
        // line 486
        yield "              <!--/ #translation-container -->
          </div>
          ";
        // line 488
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/suggested-actions.html.twig", ["entity" =>         // line 489
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 489, $this->source); })()), "routeBase" => "email", "showVariants" =>         // line 491
(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 491, $this->source); })()), "showTranslations" =>         // line 492
(isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 492, $this->source); })()), "allowAbTest" =>         // line 493
(isset($context["allowAbTest"]) || array_key_exists("allowAbTest", $context) ? $context["allowAbTest"] : (function () { throw new RuntimeError('Variable "allowAbTest" does not exist.', 493, $this->source); })())]);
        // line 494
        yield "
      </div>
      <!--/ left section -->

      <!-- right section -->
      <div class=\"col-md-3 bdr-l height-auto\">
          <!-- preview URL -->
          <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\">
              <div class=\"panel-heading\">
                  <div class=\"panel-title\">";
        // line 503
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.preview.url"), "html", null, true);
        yield "</div>
              </div>
              <div class=\"panel-body pt-xs\">
                  ";
        // line 506
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["previewSettingsForm"] ?? null), "translation", [], "any", true, true, false, 506)) {
            // line 507
            yield "                  <div class=\"row\">
                      <div class=\"form-group col-xs-12 \">
                          <div class=\"control-label\">";
            // line 509
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.preview.show.translation"), "html", null, true);
            yield "</div>
                          ";
            // line 510
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["previewSettingsForm"]) || array_key_exists("previewSettingsForm", $context) ? $context["previewSettingsForm"] : (function () { throw new RuntimeError('Variable "previewSettingsForm" does not exist.', 510, $this->source); })()), "translation", [], "any", false, false, false, 510), 'widget');
            yield "
                      </div>
                  </div>
                  ";
        }
        // line 514
        yield "                  ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["previewSettingsForm"] ?? null), "variant", [], "any", true, true, false, 514)) {
            // line 515
            yield "                  <div class=\"row\">
                      <div class=\"form-group col-xs-12 \">
                          <div class=\"control-label\">";
            // line 517
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.preview.show.ab.variant"), "html", null, true);
            yield "</div>
                          ";
            // line 518
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["previewSettingsForm"]) || array_key_exists("previewSettingsForm", $context) ? $context["previewSettingsForm"] : (function () { throw new RuntimeError('Variable "previewSettingsForm" does not exist.', 518, $this->source); })()), "variant", [], "any", false, false, false, 518), 'widget');
            yield "
                      </div>
                  </div>
                  ";
        }
        // line 522
        yield "                  ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["previewSettingsForm"] ?? null), "contact", [], "any", true, true, false, 522)) {
            // line 523
            yield "                      <div class=\"row\">
                          <div class=\"form-group col-xs-12 \">
                              <div class=\"control-label\">";
            // line 525
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.preview.show.contact"), "html", null, true);
            yield "</div>
                              ";
            // line 526
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["previewSettingsForm"]) || array_key_exists("previewSettingsForm", $context) ? $context["previewSettingsForm"] : (function () { throw new RuntimeError('Variable "previewSettingsForm" does not exist.', 526, $this->source); })()), "contact", [], "any", false, false, false, 526), 'widget');
            yield "
                          </div>
                      </div>
                  ";
        }
        // line 530
        yield "                  <div class=\"row\">
                      <div class=\"form-group col-xs-12 \">
                          <div class=\"input-group\">
                              <div class=\"input-group-addon\">";
        // line 534
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" =>         // line 535
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 535, $this->source); })()), "model" => "email", "query" => "customToggle=publicPreview"]);
        // line 539
        yield "</div>
                              <input id=\"content_preview_url\" data-route=\"email/preview\" onclick=\"this.setSelectionRange(0, this.value.length);\" type=\"text\" class=\"form-control\" readonly value=\"";
        // line 540
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 540, $this->source); })()));
        yield "\"/>
                              <span class=\"input-group-btn\">
                                ";
        // line 542
        yield from $this->load("@MauticCore/Helper/button.html.twig", 542)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.core.open_link", "variant" => "ghost", "icon_only" => true, "icon" => "ri-external-link-line", "attributes" => ["id" => "content_preview_url_button", "type" => "button"], "onclick" => (("window.open(\"" .         // line 553
(isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 553, $this->source); })())) . "\", \"_blank\");")]]]));
        // line 557
        yield "                          </span>
                              <input type=\"hidden\" id=\"content_preview_settings_object_id\" value=\"";
        // line 558
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 558, $this->source); })()), "id", [], "any", false, false, false, 558), "html", null, true);
        yield "\">
                              <input type=\"hidden\" id=\"content_preview_settings_contact_id\" value=\"\">
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Draft preview URL -->
          ";
        // line 567
        if ((array_key_exists("draftPreviewUrl", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["draftPreviewUrl"]) || array_key_exists("draftPreviewUrl", $context) ? $context["draftPreviewUrl"] : (function () { throw new RuntimeError('Variable "draftPreviewUrl" does not exist.', 567, $this->source); })())))) {
            // line 568
            yield "          <div class=\"panel bg-transparent shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\">
              <div class=\"panel-heading\">
                  <div class=\"panel-title\">";
            // line 570
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.draft.preview.url"), "html", null, true);
            yield "</div>
              </div>
              <div class=\"panel-body pt-xs\">
                  <div class=\"input-group\">
                      <div class=\"input-group-addon\">";
            // line 575
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" => CoreExtension::getAttribute($this->env, $this->source,             // line 576
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 576, $this->source); })()), "getDraft", [], "method", false, false, false, 576), "model" => "email.email_draft", "query" => "customToggle=publicPreview"]);
            // line 580
            yield "</div>
                      <input onclick=\"this.setSelectionRange(0, this.value.length);\" type=\"text\" class=\"form-control\"
                             readonly
                             value=\"";
            // line 583
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["draftPreviewUrl"]) || array_key_exists("draftPreviewUrl", $context) ? $context["draftPreviewUrl"] : (function () { throw new RuntimeError('Variable "draftPreviewUrl" does not exist.', 583, $this->source); })()));
            yield "\"/>
                      <span class=\"input-group-btn\">
                        <button class=\"btn btn-default btn-nospin\" onclick=\"window.open(\x27";
            // line 585
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["draftPreviewUrl"]) || array_key_exists("draftPreviewUrl", $context) ? $context["draftPreviewUrl"] : (function () { throw new RuntimeError('Variable "draftPreviewUrl" does not exist.', 585, $this->source); })()), "html", null, true);
            yield "\x27, \x27_blank\x27);\">
                            <i class=\"fa fa-external-link\"></i>
                        </button>
                    </span>
                  </div>
              </div>
          </div>
          ";
        }
        // line 593
        yield "
          <!-- email usages -->
          <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\" data-fetch-email-usages=\"";
        // line 595
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 595, $this->source); })()), "id", [], "any", false, false, false, 595), "html", null, true);
        yield "\">
              <div class=\"panel-heading\">
                  <div class=\"panel-title\">";
        // line 597
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.usages"), "html", null, true);
        yield "</div>
              </div>
              <div class=\"panel-body pt-xs\">
                  <i class=\"ri-loader-3-line ri-spin\"></i>
              </div>
          </div>

          <!-- activity feed -->";
        // line 605
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/recentactivity.html.twig", ["logs" => (isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 605, $this->source); })())]);
        // line 606
        yield "</div>
      <!-- right section -->
      <input name=\"entityId\" id=\"entityId\" type=\"hidden\" value=\"";
        // line 608
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 608, $this->source); })()), "id", [], "any", false, false, false, 608));
        yield "\"/>
  </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticEmail/Email/details.html.twig";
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
        return array (  881 => 608,  877 => 606,  875 => 605,  865 => 597,  860 => 595,  856 => 593,  845 => 585,  840 => 583,  835 => 580,  833 => 576,  832 => 575,  825 => 570,  821 => 568,  819 => 567,  807 => 558,  804 => 557,  802 => 553,  801 => 542,  796 => 540,  793 => 539,  791 => 535,  790 => 534,  785 => 530,  778 => 526,  774 => 525,  770 => 523,  767 => 522,  760 => 518,  756 => 517,  752 => 515,  749 => 514,  742 => 510,  738 => 509,  734 => 507,  732 => 506,  726 => 503,  715 => 494,  713 => 493,  712 => 492,  711 => 491,  710 => 489,  709 => 488,  705 => 486,  699 => 483,  696 => 482,  694 => 481,  690 => 479,  683 => 475,  679 => 473,  677 => 472,  671 => 469,  666 => 466,  664 => 463,  663 => 462,  662 => 461,  654 => 454,  647 => 450,  643 => 448,  640 => 447,  633 => 443,  629 => 441,  627 => 440,  621 => 437,  613 => 432,  604 => 426,  593 => 418,  581 => 409,  572 => 402,  570 => 401,  569 => 400,  559 => 393,  551 => 388,  539 => 378,  535 => 376,  533 => 373,  532 => 371,  531 => 366,  530 => 364,  529 => 359,  528 => 357,  527 => 356,  526 => 351,  525 => 349,  523 => 346,  521 => 345,  514 => 340,  511 => 339,  508 => 338,  506 => 337,  497 => 331,  492 => 329,  476 => 316,  471 => 314,  464 => 310,  459 => 308,  452 => 304,  445 => 302,  441 => 300,  435 => 297,  430 => 295,  426 => 293,  423 => 292,  417 => 289,  412 => 287,  408 => 285,  405 => 284,  399 => 281,  394 => 279,  390 => 277,  387 => 276,  381 => 273,  376 => 271,  372 => 269,  369 => 268,  363 => 265,  358 => 263,  354 => 261,  351 => 260,  345 => 257,  340 => 255,  336 => 253,  334 => 252,  329 => 250,  324 => 248,  320 => 246,  318 => 245,  304 => 233,  300 => 232,  289 => 223,  282 => 222,  276 => 217,  275 => 213,  274 => 212,  273 => 211,  272 => 209,  271 => 208,  270 => 206,  269 => 205,  268 => 204,  267 => 201,  266 => 200,  263 => 199,  256 => 198,  249 => 194,  246 => 193,  244 => 183,  242 => 181,  239 => 180,  237 => 179,  234 => 178,  232 => 173,  231 => 170,  229 => 167,  226 => 166,  223 => 165,  220 => 162,  218 => 161,  215 => 160,  212 => 159,  210 => 154,  209 => 151,  207 => 148,  204 => 147,  201 => 146,  198 => 143,  196 => 142,  193 => 141,  191 => 138,  190 => 136,  189 => 135,  188 => 132,  184 => 130,  182 => 128,  181 => 127,  180 => 126,  179 => 125,  176 => 124,  169 => 123,  162 => 24,  157 => 23,  154 => 15,  153 => 14,  152 => 13,  151 => 10,  150 => 9,  147 => 8,  140 => 7,  129 => 5,  118 => 3,  114 => 1,  112 => 121,  109 => 117,  107 => 109,  106 => 105,  104 => 104,  102 => 96,  101 => 90,  98 => 88,  96 => 80,  95 => 75,  93 => 74,  91 => 73,  88 => 71,  85 => 68,  83 => 67,  81 => 66,  79 => 59,  78 => 56,  76 => 55,  74 => 54,  72 => 52,  69 => 50,  67 => 49,  65 => 47,  63 => 46,  61 => 40,  60 => 39,  59 => 37,  57 => 35,  55 => 30,  54 => 29,  53 => 28,  52 => 27,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticEmail/Email/details.html.twig", "/var/www/html/mautic/app/bundles/EmailBundle/Resources/views/Email/details.html.twig");
    }
}
