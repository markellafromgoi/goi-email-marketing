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

/* @MauticLead/Lead/lead.html.twig */
class __TwigTemplate_7981df79d778097592b32647015425c6 extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 6
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 10
        $context["isAnonymous"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 10, $this->source); })()), "isAnonymous", [], "any", false, false, false, 10);
        // line 11
        $context["leadName"] = (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 11, $this->source); })()), "isAnonymous", [], "any", false, false, false, 11)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 11, $this->source); })()), "primaryIdentifier", [], "any", false, false, false, 11))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 11, $this->source); })()), "primaryIdentifier", [], "any", false, false, false, 11)));
        // line 12
        $context["avatar"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 13
            yield "  ";
            if ((($tmp =  !(isset($context["isAnonymous"]) || array_key_exists("isAnonymous", $context) ? $context["isAnonymous"] : (function () { throw new RuntimeError('Variable "isAnonymous" does not exist.', 13, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 14
                yield "    <span class=\"pull-left img-wrapper img-rounded mr-10\" style=\"width:33px\"><img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\LeadBundle\Twig\Extension\LeadExtension']->getAvatar((isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 14, $this->source); })())), "html", null, true);
                yield "\" alt=\"\" /></span>
  ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 18
        $context["flag"] = (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), "core", [], "any", false, true, false, 18), "country", [], "any", true, true, false, 18) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 18, $this->source); })()), "core", [], "any", false, false, false, 18), "country", [], "any", false, false, false, 18), "value", [], "any", false, false, false, 18)))) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getCountryFlag(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 18, $this->source); })()), "core", [], "any", false, false, false, 18), "country", [], "any", false, false, false, 18), "value", [], "any", false, false, false, 18))) : (""));
        // line 19
        $context["groups"] = Twig\Extension\CoreExtension::keys((isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 19, $this->source); })()));
        // line 6
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 6);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "lead";
        yield from [];
    }

    // line 21
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 22
        yield "    ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["avatar"]) || array_key_exists("avatar", $context) ? $context["avatar"] : (function () { throw new RuntimeError('Variable "avatar" does not exist.', 22, $this->source); })()), "html", null, true);
        yield "<div class=\"pull-left mt-5\"><span class=\"span-block\">";
        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify((isset($context["leadName"]) || array_key_exists("leadName", $context) ? $context["leadName"] : (function () { throw new RuntimeError('Variable "leadName" does not exist.', 22, $this->source); })()));
        yield "</span><span class=\"span-block small ml-sm\">
    ";
        // line 23
        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 23, $this->source); })()), "secondaryIdentifier", [], "any", false, false, false, 23));
        yield "</span></div>
    ";
        // line 24
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("lead.name.after", $context);
        yield "
";
        yield from [];
    }

    // line 27
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 28
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 30
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 30, $this->source); })()), "routeBase" => "contact", "langVar" => "lead.lead", "customButtons" => [], "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 36
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 36, $this->source); })()), "lead:leads:viewown", [], "array", false, false, false, 36), CoreExtension::getAttribute($this->env, $this->source,         // line 37
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 37, $this->source); })()), "lead:leads:viewother", [], "array", false, false, false, 37), CoreExtension::getAttribute($this->env, $this->source,         // line 38
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 38, $this->source); })()), "permissionUser", [], "any", false, false, false, 38))], "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.leads")]);
        yield from [];
    }

    // line 46
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 47
        yield "    ";
        $context["canEdit"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 47, $this->source); })()), "lead:leads:editown", [], "array", false, false, false, 47), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 47, $this->source); })()), "lead:leads:editother", [], "array", false, false, false, 47), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 47, $this->source); })()), "permissionUser", [], "any", false, false, false, 47));
        // line 48
        yield "    ";
        $context["buttons"] = [];
        // line 49
        yield "
    ";
        // line 50
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), "core", [], "any", false, true, false, 50), "email", [], "any", true, true, false, 50)) {
            // line 51
            yield "        ";
            $context["emailAdress"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 51, $this->source); })()), "core", [], "any", false, false, false, 51), "email", [], "any", false, false, false, 51), "value", [], "any", false, false, false, 51);
            // line 52
            yield "        ";
            $context["sendButton"] = ["attr" => ["id" => "sendEmailButton", "data-toggle" => "ajaxmodal", "data-target" => "#MauticSharedModal", "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.email.send_email.header", ["%email%" =>             // line 57
(isset($context["emailAdress"]) || array_key_exists("emailAdress", $context) ? $context["emailAdress"] : (function () { throw new RuntimeError('Variable "emailAdress" does not exist.', 57, $this->source); })())]), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_action", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 58
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 58, $this->source); })()), "id", [], "any", false, false, false, 58), "objectAction" => "email"])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.email.send_email"), "iconClass" => "ri-mail-send-line", "primary" => true];
            // line 64
            yield "        ";
            if (Twig\Extension\CoreExtension::testEmpty((isset($context["emailAdress"]) || array_key_exists("emailAdress", $context) ? $context["emailAdress"] : (function () { throw new RuntimeError('Variable "emailAdress" does not exist.', 64, $this->source); })()))) {
                // line 65
                yield "            ";
                $context["sendButton"] = Twig\Extension\CoreExtension::merge((isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 65, $this->source); })()), ["tooltip" => "mautic.lead.email.send_email.disabled"]);
                // line 66
                yield "            ";
                $context["sendButton"] = Twig\Extension\CoreExtension::merge((isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 66, $this->source); })()), ["attr" => ["disabled" => true]]);
                // line 67
                yield "        ";
            }
            // line 68
            yield "        ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 68, $this->source); })()), [(isset($context["sendButton"]) || array_key_exists("sendButton", $context) ? $context["sendButton"] : (function () { throw new RuntimeError('Variable "sendButton" does not exist.', 68, $this->source); })())]);
            // line 69
            yield "    ";
        }
        // line 70
        yield "
    ";
        // line 71
        if ((($tmp = (isset($context["canEdit"]) || array_key_exists("canEdit", $context) ? $context["canEdit"] : (function () { throw new RuntimeError('Variable "canEdit" does not exist.', 71, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 72
            yield "        ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 72, $this->source); })()), [["attr" => ["data-toggle" => "ajaxmodal", "data-target" => "#MauticSharedModal", "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.header.contact.frequency", ["%name%" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,             // line 76
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 76, $this->source); })()), "primaryIdentifier", [], "any", false, false, false, 76))]), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_action", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 77
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 77, $this->source); })()), "id", [], "any", false, false, false, 77), "objectAction" => "contactFrequency"])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.contact.frequency"), "iconClass" => "ri-settings-5-line"]]);
            // line 82
            yield "
        ";
            // line 83
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["pointGroups"]) || array_key_exists("pointGroups", $context) ? $context["pointGroups"] : (function () { throw new RuntimeError('Variable "pointGroups" does not exist.', 83, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 84
                yield "            ";
                $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 84, $this->source); })()), [["attr" => ["data-toggle" => "ajaxmodal", "data-target" => "#MauticSharedModal", "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.groups.panel.title"), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_action", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,                 // line 89
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 89, $this->source); })()), "id", [], "any", false, false, false, 89), "objectAction" => "contactGroupPoints"])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.groups.panel.title"), "iconClass" => "ri-coins-line"]]);
                // line 94
                yield "        ";
            }
            // line 95
            yield "    ";
        }
        // line 96
        yield "
    ";
        // line 97
        if ((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("campaign:campaigns:edit")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 98
            yield "        ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 98, $this->source); })()), [["attr" => ["data-toggle" => "ajaxmodal", "data-target" => "#MauticSharedModal", "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.header.campaigns", ["%name%" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,             // line 102
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 102, $this->source); })()), "primaryIdentifier", [], "any", false, false, false, 102))]), "data-footer" => "false", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_action", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 104
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 104, $this->source); })()), "id", [], "any", false, false, false, 104), "objectAction" => "campaign"])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaigns"), "iconClass" => "ri-megaphone-line"]]);
            // line 109
            yield "    ";
        }
        // line 110
        yield "
    ";
        // line 111
        if (($this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 111, $this->source); })()), "lead:leads:deleteown", [], "array", false, false, false, 111), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 111, $this->source); })()), "lead:leads:deleteother", [], "array", false, false, false, 111), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 111, $this->source); })()), "permissionUser", [], "any", false, false, false, 111)) && (isset($context["canEdit"]) || array_key_exists("canEdit", $context) ? $context["canEdit"] : (function () { throw new RuntimeError('Variable "canEdit" does not exist.', 111, $this->source); })()))) {
            // line 112
            yield "        ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 112, $this->source); })()), [["attr" => ["data-toggle" => "ajaxmodal", "data-target" => "#MauticSharedModal", "data-header" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.header.merge", ["%name%" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,             // line 116
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 116, $this->source); })()), "primaryIdentifier", [], "any", false, false, false, 116))]), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_action", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 117
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 117, $this->source); })()), "id", [], "any", false, false, false, 117), "objectAction" => "merge"])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.merge"), "iconClass" => "ri-exchange-2-line"]]);
            // line 122
            yield "    ";
        }
        // line 123
        yield "
    ";
        // line 124
        if (($this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 124, $this->source); })()), "lead:leads:viewown", [], "array", false, false, false, 124), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 124, $this->source); })()), "lead:leads:viewother", [], "array", false, false, false, 124), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 124, $this->source); })()), "permissionUser", [], "any", false, false, false, 124)) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["enableExportPermission"]) || array_key_exists("enableExportPermission", $context) ? $context["enableExportPermission"] : (function () { throw new RuntimeError('Variable "enableExportPermission" does not exist.', 124, $this->source); })())))) {
            // line 125
            yield "        ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 125, $this->source); })()), [["attr" => ["data-toggle" => "download", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_export_action", ["contactId" => CoreExtension::getAttribute($this->env, $this->source,             // line 128
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 128, $this->source); })()), "id", [], "any", false, false, false, 128)])], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.export"), "iconClass" => "ri-export-line"]]);
            // line 133
            yield "    ";
        }
        // line 134
        yield "
    ";
        // line 135
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 136
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 136, $this->source); })()), "routeBase" => "contact", "langVar" => "lead.lead", "customButtons" =>         // line 139
(isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 139, $this->source); })()), "templateButtons" => ["edit" =>         // line 141
(isset($context["canEdit"]) || array_key_exists("canEdit", $context) ? $context["canEdit"] : (function () { throw new RuntimeError('Variable "canEdit" does not exist.', 141, $this->source); })()), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 143
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 143, $this->source); })()), "lead:leads:deleteown", [], "array", false, false, false, 143), CoreExtension::getAttribute($this->env, $this->source,         // line 144
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 144, $this->source); })()), "lead:leads:deleteother", [], "array", false, false, false, 144), CoreExtension::getAttribute($this->env, $this->source,         // line 145
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 145, $this->source); })()), "permissionUser", [], "any", false, false, false, 145))]]);
        // line 148
        yield "
";
        yield from [];
    }

    // line 151
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 152
        yield "<!-- start: box layout -->
<div class=\"box-layout\">
    <!-- left section -->
    <div class=\"col-md-9 height-auto\">
        <div>
            <!--/ lead detail header -->

            <!-- lead detail collapseable -->
            <div class=\"collapse pr-md pl-md\" id=\"lead-details\">
                <ul class=\"pt-md nav nav-tabs nav-tabs-contained\" role=\"tablist\">
                    ";
        // line 162
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["groups"]) || array_key_exists("groups", $context) ? $context["groups"] : (function () { throw new RuntimeError('Variable "groups" does not exist.', 162, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["g"]) {
            // line 163
            yield "                        ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 163, $this->source); })()), $context["g"], [], "array", false, false, false, 163))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 164
                yield "                            <li class=\"";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 164)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "active";
                }
                yield "\">
                                <a href=\"#";
                // line 165
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["g"], "html", null, true);
                yield "\" class=\"group\" data-toggle=\"tab\">
                                    ";
                // line 166
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.lead.field.group." . $context["g"])), "html", null, true);
                yield "
                                </a>
                            </li>
                        ";
            }
            // line 170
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
        unset($context['_seq'], $context['_key'], $context['g'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 171
        yield "                        <li>
                            <a href=\"#devices\" class=\"group\" data-toggle=\"tab\">";
        // line 172
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.devices"), "html", null, true);
        yield "</a>
                        </li>
                    <li>
                        <a href=\"#lead-stats\" class=\"group\" data-toggle=\"tab\">";
        // line 175
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.stats"), "html", null, true);
        yield "</a>
                    </li>
                </ul>

                <!-- start: tab-content -->
                <div class=\"tab-content pa-md\">
                    ";
        // line 181
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["groups"]) || array_key_exists("groups", $context) ? $context["groups"] : (function () { throw new RuntimeError('Variable "groups" does not exist.', 181, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
            // line 182
            yield "                        <div class=\"tab-pane fade ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 182)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "in active";
            }
            yield " bdr-w-0\" id=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["group"], "html", null, true);
            yield "\">
                            <div class=\"pr-md pl-md pb-md\">
                                <div class=\"panel shd-none mb-0\">
                                    <table class=\"table table-hover mb-0\">
                                        <tbody>
                                        ";
            // line 187
            if (("core" == $context["group"])) {
                // line 188
                yield "                                          ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 188, $this->source); })())]);
                yield "
                                        ";
            }
            // line 190
            yield "                                        ";
            $context["no_result"] = true;
            // line 191
            yield "                                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 191, $this->source); })()), $context["group"], [], "array", false, false, false, 191));
            foreach ($context['_seq'] as $context["_key"] => $context["field"]) {
                // line 192
                yield "                                            ";
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 192))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 193
                    yield "                                                ";
                    $context["no_result"] = false;
                    // line 194
                    yield "                                                <tr>
                                                    <td width=\"20%\"><span class=\"fw-b textTitle\">";
                    // line 195
                    yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "label", [], "any", false, false, false, 195));
                    yield "</span></td>
                                                    <td>
                                                        ";
                    // line 197
                    if (((("core" == $context["group"]) && ("country" == CoreExtension::getAttribute($this->env, $this->source, $context["field"], "alias", [], "any", false, false, false, 197))) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["flag"]) || array_key_exists("flag", $context) ? $context["flag"] : (function () { throw new RuntimeError('Variable "flag" does not exist.', 197, $this->source); })())))) {
                        // line 198
                        yield "                                                            <img class=\"mr-sm\" src=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["flag"]) || array_key_exists("flag", $context) ? $context["flag"] : (function () { throw new RuntimeError('Variable "flag" does not exist.', 198, $this->source); })()), "html", null, true);
                        yield "\" alt=\"\" style=\"max-height: 24px;\"/>
                                                            <span class=\"mt-1\">";
                        // line 199
                        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 199));
                        yield "</span>
                                                        ";
                    } else {
                        // line 201
                        yield "                                                            ";
                        if (("multiselect" == CoreExtension::getAttribute($this->env, $this->source, $context["field"], "type", [], "any", false, false, false, 201))) {
                            // line 202
                            yield "                                                                ";
                            if (is_iterable(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 202))) {
                                // line 203
                                yield "                                                                    ";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 203), ", "), "html", null, true);
                                yield "
                                                                ";
                            } else {
                                // line 205
                                yield "                                                                    ";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::replace($this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "normalizedValue", [], "any", false, false, false, 205)), ["|" => ", "]), "html", null, true);
                                yield "
                                                                ";
                            }
                            // line 207
                            yield "                                                            ";
                        } elseif (("url" == CoreExtension::getAttribute($this->env, $this->source, $context["field"], "type", [], "any", false, false, false, 207))) {
                            // line 208
                            yield "                                                                <a href=\"";
                            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 208));
                            yield "\" target=\"_blank\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 208), "html", null, true);
                            yield "</a>
                                                            ";
                        } elseif (("html" == CoreExtension::getAttribute($this->env, $this->source,                         // line 209
$context["field"], "type", [], "any", false, false, false, 209))) {
                            // line 210
                            yield "                                                                <div style=\"resize: vertical; overflow: auto\">";
                            yield CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 210);
                            yield "</div>
                                                            ";
                        } elseif (("datetime" == CoreExtension::getAttribute($this->env, $this->source,                         // line 211
$context["field"], "type", [], "any", false, false, false, 211))) {
                            // line 212
                            yield "                                                                ";
                            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "value", [], "any", false, false, false, 212), "UTC");
                            yield "
                                                            ";
                        } else {
                            // line 214
                            yield "                                                                ";
                            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["field"], "normalizedValue", [], "any", false, false, false, 214));
                            yield "
                                                            ";
                        }
                        // line 216
                        yield "                                                        ";
                    }
                    // line 217
                    yield "                                                    </td>
                                                </tr>
                                            ";
                }
                // line 220
                yield "                                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['field'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 221
            yield "
                                        ";
            // line 222
            if ((($tmp = (isset($context["no_result"]) || array_key_exists("no_result", $context) ? $context["no_result"] : (function () { throw new RuntimeError('Variable "no_result" does not exist.', 222, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 223
                yield "                                            <tr><td colspan=\"2\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.group.no_data"), "html", null, true);
                yield "</td></tr>
                                        ";
            }
            // line 225
            yield "
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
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
        unset($context['_seq'], $context['_key'], $context['group'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 232
        yield "                        <div class=\"tab-pane fade bdr-w-0\" id=\"devices\">
                            ";
        // line 233
        if ((($tmp = (isset($context["devices"]) || array_key_exists("devices", $context) ? $context["devices"] : (function () { throw new RuntimeError('Variable "devices" does not exist.', 233, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 234
            yield "                                ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Lead/_devices.html.twig", ["devices" => (isset($context["devices"]) || array_key_exists("devices", $context) ? $context["devices"] : (function () { throw new RuntimeError('Variable "devices" does not exist.', 234, $this->source); })())]);
            yield "
                            ";
        } else {
            // line 236
            yield "                                ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/no_information.html.twig", ["tip" => "mautic.contact.noinformation.devices"]);
            yield "
                            ";
        }
        // line 238
        yield "                        </div>
                    <div class=\"tab-pane fade bdr-w-0\" id=\"lead-stats\" data-target-url=\"";
        // line 239
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_stats", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 239, $this->source); })()), "id", [], "any", false, false, false, 239)]), "html", null, true);
        yield "\">
                        <div class=\"spinner\"><i class=\"ri-loader-3-line ri-spin\"></i></div>
                    </div>
                </div>
            </div>
            <!--/ lead detail collapseable -->
        </div>

        <div>
            <!-- lead detail collapseable toggler -->
            <div class=\"hr-expand nm\">
                <span data-toggle=\"tooltip\" title=\"";
        // line 250
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "\">
                    <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\" data-target=\"#lead-details\">
                       <span class=\"caret\"></span>
                       ";
        // line 253
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "
                    </a>
                </span>
            </div>
            <!--/ lead detail collapseable toggler -->

            ";
        // line 259
        if ((($tmp =  !(isset($context["isAnonymous"]) || array_key_exists("isAnonymous", $context) ? $context["isAnonymous"] : (function () { throw new RuntimeError('Variable "isAnonymous" does not exist.', 259, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 260
            yield "                <div class=\"pa-md\">
                    <div class=\"row\">
                        <div class=\"col-sm-12\">
                            <div class=\"panel\">
                                <div class=\"panel-body box-layout\">
                                    <div class=\"col-xs-8 va-m\">
                                        <h5 class=\"text-white dark-md fw-sb mb-xs\">";
            // line 266
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.header.engagements"), "html", null, true);
            yield "</h5>
                                    </div>
                                    <div class=\"col-xs-4 va-t text-right\">
                                        <h3 class=\"text-white dark-sm\"><span class=\"ri-eye-line\"></span></h3>
                                    </div>
                                </div>
                                <div class=\"d-flex fd-column pt-0 pl-15 pb-15 pr-15 min-h-256\">
                                    ";
            // line 273
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/chart.html.twig", ["chartData" => (isset($context["engagementData"]) || array_key_exists("engagementData", $context) ? $context["engagementData"] : (function () { throw new RuntimeError('Variable "engagementData" does not exist.', 273, $this->source); })()), "chartType" => "line", "chartHeight" => 250]);
            yield "
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            ";
        }
        // line 280
        yield "        </div>

        <div class=\"pa-md\">
            <!-- tabs controls -->
            <ul class=\"nav nav-tabs nav-tabs-contained mt-10\">
                <li class=\"active\">
                    <a href=\"#timeline-container\" role=\"tab\" data-toggle=\"tab\">
                        <span size=\"sm\" class=\"label label-primary mr-sm\" id=\"TimelineCount\">
                            ";
        // line 288
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["events"]) || array_key_exists("events", $context) ? $context["events"] : (function () { throw new RuntimeError('Variable "events" does not exist.', 288, $this->source); })()), "total", [], "any", false, false, false, 288), "html", null, true);
        yield "
                        </span>
                        ";
        // line 290
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.tab.history"), "html", null, true);
        yield "
                    </a>
                </li>
                <li class=\"\">
                    <a href=\"#notes-container\" role=\"tab\" data-toggle=\"tab\">
                        <span size=\"sm\" class=\"label label-primary mr-sm\" id=\"NoteCount\">
                            ";
        // line 296
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["noteCount"]) || array_key_exists("noteCount", $context) ? $context["noteCount"] : (function () { throw new RuntimeError('Variable "noteCount" does not exist.', 296, $this->source); })()), "html", null, true);
        yield "
                        </span>
                        ";
        // line 298
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.tab.notes"), "html", null, true);
        yield "
                    </a>
                </li>
                ";
        // line 301
        if ((($tmp =  !(isset($context["isAnonymous"]) || array_key_exists("isAnonymous", $context) ? $context["isAnonymous"] : (function () { throw new RuntimeError('Variable "isAnonymous" does not exist.', 301, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 302
            yield "                    <li class=\"\">
                        <a href=\"#social-container\" role=\"tab\" data-toggle=\"tab\">
                        <span size=\"sm\" class=\"label label-primary mr-sm\" id=\"SocialCount\">
                            ";
            // line 305
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["socialProfiles"]) || array_key_exists("socialProfiles", $context) ? $context["socialProfiles"] : (function () { throw new RuntimeError('Variable "socialProfiles" does not exist.', 305, $this->source); })())), "html", null, true);
            yield "
                        </span>
                            ";
            // line 307
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.tab.social"), "html", null, true);
            yield "
                        </a>
                    </li>
                ";
        }
        // line 311
        yield "                <li class=\"\">
                    <a href=\"#integration-container\" role=\"tab\" data-toggle=\"tab\">
                    <span size=\"sm\" class=\"label label-primary mr-sm\" id=\"IntegrationCount\">
                        ";
        // line 314
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["integrations"]) || array_key_exists("integrations", $context) ? $context["integrations"] : (function () { throw new RuntimeError('Variable "integrations" does not exist.', 314, $this->source); })())), "html", null, true);
        yield "
                    </span>
                        ";
        // line 316
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.tab.integration"), "html", null, true);
        yield "
                    </a>
                </li>
                <li class=\"\">
                    <a href=\"#auditlog-container\" role=\"tab\" data-toggle=\"tab\">
                    <span size=\"sm\" class=\"label label-primary mr-sm\" id=\"AuditLogCount\">
                        ";
        // line 322
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["auditlog"]) || array_key_exists("auditlog", $context) ? $context["auditlog"] : (function () { throw new RuntimeError('Variable "auditlog" does not exist.', 322, $this->source); })()), "total", [], "any", false, false, false, 322), "html", null, true);
        yield "
                    </span>
                        ";
        // line 324
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.tab.auditlog"), "html", null, true);
        yield "
                    </a>
                </li>
                    <li class=\"\">
                        <a href=\"#place-container\" role=\"tab\" data-toggle=\"tab\" id=\"load-lead-map\">
                        <span size=\"sm\" class=\"label label-primary mr-sm\" id=\"PlaceCount\">
                            ";
        // line 330
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["places"]) || array_key_exists("places", $context) ? $context["places"] : (function () { throw new RuntimeError('Variable "places" does not exist.', 330, $this->source); })())), "html", null, true);
        yield "
                        </span>
                            ";
        // line 332
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.tab.places"), "html", null, true);
        yield "
                        </a>
                    </li>
                ";
        // line 335
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("tabs", $context);
        yield "
            </ul>
            <!--/ tabs controls -->

            <!-- start: tab-content -->
            <div class=\"tab-content pa-md\">
                <!-- #history-container -->
                <div class=\"tab-pane fade in active bdr-w-0\" id=\"timeline-container\">
                    ";
        // line 343
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Timeline/list.html.twig", ["events" => (isset($context["events"]) || array_key_exists("events", $context) ? $context["events"] : (function () { throw new RuntimeError('Variable "events" does not exist.', 343, $this->source); })()), "lead" => (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 343, $this->source); })())]);
        yield "
                </div>
                <!--/ #history-container -->

                <!-- #notes-container -->
                <div class=\"tab-pane fade bdr-w-0\" id=\"notes-container\">
                    ";
        // line 349
        yield $this->env->getRuntime('Symfony\Bridge\Twig\Extension\HttpKernelRuntime')->renderFragment(Symfony\Bridge\Twig\Extension\HttpKernelExtension::controller("Mautic\\LeadBundle\\Controller\\NoteController::indexAction", ["leadId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 349, $this->source); })()), "id", [], "any", false, false, false, 349), "ignoreAjax" => 1]));
        yield "
                </div>
                <!--/ #notes-container -->

                <!-- #social-container -->
                ";
        // line 354
        if ((($tmp =  !(isset($context["isAnonymous"]) || array_key_exists("isAnonymous", $context) ? $context["isAnonymous"] : (function () { throw new RuntimeError('Variable "isAnonymous" does not exist.', 354, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 355
            yield "                    <div class=\"tab-pane fade bdr-w-0\" id=\"social-container\">
                        ";
            // line 356
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Social/index.html.twig", ["lead" =>             // line 357
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 357, $this->source); })()), "socialProfiles" =>             // line 358
(isset($context["socialProfiles"]) || array_key_exists("socialProfiles", $context) ? $context["socialProfiles"] : (function () { throw new RuntimeError('Variable "socialProfiles" does not exist.', 358, $this->source); })()), "socialProfileUrls" =>             // line 359
(isset($context["socialProfileUrls"]) || array_key_exists("socialProfileUrls", $context) ? $context["socialProfileUrls"] : (function () { throw new RuntimeError('Variable "socialProfileUrls" does not exist.', 359, $this->source); })())]);
            // line 360
            yield "
                    </div>
                ";
        }
        // line 363
        yield "                <!--/ #social-container -->

                <!-- #integration-container -->
                <div class=\"tab-pane fade bdr-w-0\" id=\"integration-container\">
                    ";
        // line 367
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Integration/index.html.twig", ["lead" =>         // line 368
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 368, $this->source); })()), "integrations" =>         // line 369
(isset($context["integrations"]) || array_key_exists("integrations", $context) ? $context["integrations"] : (function () { throw new RuntimeError('Variable "integrations" does not exist.', 369, $this->source); })())]);
        // line 370
        yield "
                </div>
                <!--/ #integration-container -->

                <!-- #auditlog-container -->
                <div class=\"tab-pane fade bdr-w-0\" id=\"auditlog-container\">
                    ";
        // line 376
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Auditlog/_list.html.twig", ["lead" =>         // line 377
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 377, $this->source); })()), "events" =>         // line 378
(isset($context["auditlog"]) || array_key_exists("auditlog", $context) ? $context["auditlog"] : (function () { throw new RuntimeError('Variable "auditlog" does not exist.', 378, $this->source); })())]);
        // line 379
        yield "
                </div>
                <!--/ #auditlog-container -->

                <!-- custom content -->
                ";
        // line 384
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("tabs.content", $context);
        yield "
                <!-- end: custom content -->

                <!-- #place-container -->
                    <div class=\"tab-pane fade bdr-w-0\" id=\"place-container\">
                        ";
        // line 389
        if (( !(isset($context["places"]) || array_key_exists("places", $context) ? $context["places"] : (function () { throw new RuntimeError('Variable "places" does not exist.', 389, $this->source); })()) &&  !$this->extensions['Mautic\CoreBundle\Twig\Extension\ConfigExtension']->get("ip_lookup_auth"))) {
            // line 390
            yield "                            ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/no_information.html.twig", ["tip" => "mautic.contact.noinformation.places"]);
            // line 392
            yield "
                        ";
        }
        // line 394
        yield "                        ";
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Lead/_map.html.twig", ["places" => (isset($context["places"]) || array_key_exists("places", $context) ? $context["places"] : (function () { throw new RuntimeError('Variable "places" does not exist.', 394, $this->source); })())]);
        yield "
                    </div>
                <!--/ #place-container -->
            </div>
            <!--/ end: tab-content -->
        </div>

    </div>
    <!--/ left section -->

    <!-- right section -->
    <div class=\"col-md-3 bdr-l height-auto\">
        <!-- form HTML -->
        <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mb-0\">
            ";
        // line 408
        if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 408, $this->source); })()), "isAnonymous", [], "any", false, false, false, 408)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 409
            yield "                <div class=\"lead-avatar-panel\">
                    <div class=\"avatar-collapser hr-expand nm\">
                        <a href=\"javascript:void(0)\"
                            class=\"arrow text-secondary text-center ";
            // line 412
            if (("expanded" != (isset($context["avatarPanelState"]) || array_key_exists("avatarPanelState", $context) ? $context["avatarPanelState"] : (function () { throw new RuntimeError('Variable "avatarPanelState" does not exist.', 412, $this->source); })()))) {
                yield "collapsed";
            }
            yield "\"
                            data-toggle=\"collapse\"
                            data-target=\"#lead-avatar-block\">
                            <span class=\"caret\"></span>
                        </a>
                    </div>
                    <div class=\"collapse ";
            // line 418
            if (("expanded" == (isset($context["avatarPanelState"]) || array_key_exists("avatarPanelState", $context) ? $context["avatarPanelState"] : (function () { throw new RuntimeError('Variable "avatarPanelState" does not exist.', 418, $this->source); })()))) {
                yield "in";
            }
            yield "\" id=\"lead-avatar-block\">
                        <img class=\"img-responsive\" src=\"";
            // line 419
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\LeadBundle\Twig\Extension\LeadExtension']->getAvatar((isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 419, $this->source); })())), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["leadName"]) || array_key_exists("leadName", $context) ? $context["leadName"] : (function () { throw new RuntimeError('Variable "leadName" does not exist.', 419, $this->source); })()));
            yield "\"/>
                    </div>
                </div>
            ";
        }
        // line 423
        yield "            <div class=\"mt-sm points-panel text-center\">
                <h1 style=\"";
        // line 424
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 424, $this->source); })()), "color", [], "any", false, false, false, 424))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "font-color:";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 424, $this->source); })()), "color", [], "any", false, false, false, 424), "html", null, true);
            yield " !important;";
        }
        yield "\">
                    ";
        // line 425
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.points.count", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 425, $this->source); })()), "points", [], "any", false, false, false, 425)]), "html", null, true);
        yield "
                </h1>
                <hr/>
                ";
        // line 428
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 428, $this->source); })()), "stage", [], "any", false, false, false, 428)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 429
            yield "                    ";
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 429, $this->source); })()), "stage", [], "any", false, false, false, 429), "name", [], "any", false, false, false, 429));
            yield "<hr>
                ";
        }
        // line 431
        yield "            </div>

            ";
        // line 433
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 433, $this->source); })()), "groupScores", [], "any", false, false, false, 433))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 434
            yield "                <div class=\"panel-heading\">
                    <div class=\"panel-title\">
                        ";
            // line 436
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.groups.panel.title"), "html", null, true);
            yield "
                    </div>
                </div>

                <div class=\"panel-body pt-sm group-points-panel\">
                    ";
            // line 441
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 441, $this->source); })()), "groupScores", [], "any", false, false, false, 441));
            foreach ($context['_seq'] as $context["_key"] => $context["groupScore"]) {
                // line 442
                yield "                        <div class=\"row\">
                            <h6 class=\"fw-sb col-md-6\">
                                ";
                // line 444
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["groupScore"], "group", [], "any", false, false, false, 444), "name", [], "any", false, false, false, 444), "html", null, true);
                yield "
                            </h6>
                            <p class=\"text-secondary col-md-6\">
                                ";
                // line 447
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.points.count", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, $context["groupScore"], "score", [], "any", false, false, false, 447)]), "html", null, true);
                yield "
                            </p>
                        </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['groupScore'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 451
            yield "                </div>
            ";
        }
        // line 453
        yield "
            ";
        // line 454
        if ((($tmp = (isset($context["doNotContact"]) || array_key_exists("doNotContact", $context) ? $context["doNotContact"] : (function () { throw new RuntimeError('Variable "doNotContact" does not exist.', 454, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 455
            yield "                ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Lead/_dnc_large.html.twig", ["doNotContact" => (isset($context["doNotContact"]) || array_key_exists("doNotContact", $context) ? $context["doNotContact"] : (function () { throw new RuntimeError('Variable "doNotContact" does not exist.', 455, $this->source); })())]);
            yield "
            ";
        }
        // line 457
        yield "            ";
        if ((($tmp = (isset($context["doNotContactSms"]) || array_key_exists("doNotContactSms", $context) ? $context["doNotContactSms"] : (function () { throw new RuntimeError('Variable "doNotContactSms" does not exist.', 457, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 458
            yield "                ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Lead/_dnc_large.html.twig", ["doNotContact" => (isset($context["doNotContactSms"]) || array_key_exists("doNotContactSms", $context) ? $context["doNotContactSms"] : (function () { throw new RuntimeError('Variable "doNotContactSms" does not exist.', 458, $this->source); })())]);
            yield "
            ";
        }
        // line 460
        yield "            <div class=\"panel-heading\">
                <div class=\"panel-title\">
                    ";
        // line 462
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.header.contact"), "html", null, true);
        yield "
                </div>
            </div>
            <div class=\"panel-body pt-sm\">
            ";
        // line 466
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 466, $this->source); })()), "owner", [], "any", false, false, false, 466)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 467
            yield "                <h6 class=\"fw-sb\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.field.owner"), "html", null, true);
            yield "</h6>
                <p class=\"text-secondary\">";
            // line 468
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 468, $this->source); })()), "owner", [], "any", false, false, false, 468), "name", [], "any", false, false, false, 468));
            yield "</p>
            ";
        }
        // line 470
        yield "
                <h6 class=\"fw-sb\">
                    ";
        // line 472
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.address"), "html", null, true);
        yield "
                </h6>
                <address class=\"text-secondary\">
                    ";
        // line 475
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), "core", [], "any", false, true, false, 475), "address1", [], "any", true, true, false, 475)) {
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 475, $this->source); })()), "core", [], "any", false, false, false, 475), "address1", [], "any", false, false, false, 475), "value", [], "any", false, false, false, 475));
            yield "<br>";
        }
        // line 476
        yield "                    ";
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), "core", [], "any", false, true, false, 476), "address2", [], "any", true, true, false, 476)) {
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 476, $this->source); })()), "core", [], "any", false, false, false, 476), "address2", [], "any", false, false, false, 476), "value", [], "any", false, false, false, 476));
            yield "<br>";
        }
        // line 477
        yield "                    ";
        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 477, $this->source); })()), "location", [], "any", false, false, false, 477));
        yield "
                    ";
        // line 478
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), "core", [], "any", false, true, false, 478), "zipcode", [], "any", true, true, false, 478)) {
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 478, $this->source); })()), "core", [], "any", false, false, false, 478), "zipcode", [], "any", false, false, false, 478), "value", [], "any", false, false, false, 478));
        }
        // line 479
        yield "                    <br>
                </address>

                <h6 class=\"fw-sb\">";
        // line 482
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.type.email"), "html", null, true);
        yield "</h6>
                <p class=\"text-secondary\">";
        // line 483
        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 483, $this->source); })()), "core", [], "any", false, false, false, 483), "email", [], "any", false, false, false, 483), "value", [], "any", false, false, false, 483));
        yield "</p>

                ";
        // line 485
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), "core", [], "any", false, true, false, 485), "phone", [], "any", true, true, false, 485)) {
            // line 486
            yield "                    <h6 class=\"fw-sb\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.type.tel.home"), "html", null, true);
            yield "</h6>
                    <p class=\"text-secondary\">";
            // line 487
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 487, $this->source); })()), "core", [], "any", false, false, false, 487), "phone", [], "any", false, false, false, 487), "value", [], "any", false, false, false, 487));
            yield "</p>
                ";
        }
        // line 489
        yield "
                ";
        // line 490
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), "core", [], "any", false, true, false, 490), "mobile", [], "any", true, true, false, 490)) {
            // line 491
            yield "                    <h6 class=\"fw-sb\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.type.tel.mobile"), "html", null, true);
            yield "</h6>
                    <p class=\"text-secondary mb-0\">";
            // line 492
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 492, $this->source); })()), "core", [], "any", false, false, false, 492), "mobile", [], "any", false, false, false, 492), "value", [], "any", false, false, false, 492));
            yield "</p>
                ";
        }
        // line 494
        yield "            </div>
        </div>
        <!--/ form HTML -->

            <hr class=\"hr-w-2\" style=\"width:50%\">

            <div class=\"panel shd-none bdr-rds-0 bdr-w-0\">
                <div class=\"panel-heading\">
                    <div class=\"panel-title\">";
        // line 502
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.upcoming.events"), "html", null, true);
        yield "</div>
                </div>
                ";
        // line 504
        if ((($tmp =  !(isset($context["upcomingEvents"]) || array_key_exists("upcomingEvents", $context) ? $context["upcomingEvents"] : (function () { throw new RuntimeError('Variable "upcomingEvents" does not exist.', 504, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 505
            yield "                    ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/no_information.html.twig", ["tip" => "mautic.contact.noinformation.upcoming"]);
            yield "
                ";
        }
        // line 507
        yield "                <div class=\"panel-body pt-sm\">
                    <ul class=\"media-list media-list-feed\">
                        ";
        // line 509
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["upcomingEvents"]) || array_key_exists("upcomingEvents", $context) ? $context["upcomingEvents"] : (function () { throw new RuntimeError('Variable "upcomingEvents" does not exist.', 509, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["event"]) {
            // line 510
            yield "                            ";
            $context["metadata"] = Mautic\CoreBundle\Helper\Serializer::decode(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "metadata", [], "any", false, false, false, 510));
            // line 511
            yield "                            ";
            $context["errors"] = false;
            // line 512
            yield "                            ";
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["metadata"] ?? null), "errors", [], "any", true, true, false, 512) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["metadata"]) || array_key_exists("metadata", $context) ? $context["metadata"] : (function () { throw new RuntimeError('Variable "metadata" does not exist.', 512, $this->source); })()), "errors", [], "any", false, false, false, 512)))) {
                // line 513
                yield "                                ";
                $context["errors"] = ((is_iterable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["metadata"]) || array_key_exists("metadata", $context) ? $context["metadata"] : (function () { throw new RuntimeError('Variable "metadata" does not exist.', 513, $this->source); })()), "errors", [], "any", false, false, false, 513))) ? (Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, (isset($context["metadata"]) || array_key_exists("metadata", $context) ? $context["metadata"] : (function () { throw new RuntimeError('Variable "metadata" does not exist.', 513, $this->source); })()), "errors", [], "any", false, false, false, 513), "<br/>")) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["metadata"]) || array_key_exists("metadata", $context) ? $context["metadata"] : (function () { throw new RuntimeError('Variable "metadata" does not exist.', 513, $this->source); })()), "errors", [], "any", false, false, false, 513)));
                // line 514
                yield "                            ";
            }
            // line 515
            yield "                            <li class=\"media\">
                                <div class=\"media-object pull-left mt-xs\">
                                    <span class=\"figure\"></span>
                                </div>
                                <div class=\"media-body\">
                                    ";
            // line 520
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.upcoming.event.triggered.at", ["%event%" => CoreExtension::getAttribute($this->env, $this->source,             // line 521
$context["event"], "event_name", [], "any", false, false, false, 521), "%link%" => (((("<a href=\"" . $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 522
$context["event"], "campaign_id", [], "any", false, false, false, 522)])) . "\" data-toggle=\"ajax\">") . CoreExtension::getAttribute($this->env, $this->source, $context["event"], "campaign_name", [], "any", false, false, false, 522)) . "</a>")]));
            // line 523
            yield "
                                    ";
            // line 524
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["errors"]) || array_key_exists("errors", $context) ? $context["errors"] : (function () { throw new RuntimeError('Variable "errors" does not exist.', 524, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 525
                yield "                                      <i class=\"ri-alert-line text-danger\" data-toggle=\"tooltip\" title=\"";
                yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify((isset($context["errors"]) || array_key_exists("errors", $context) ? $context["errors"] : (function () { throw new RuntimeError('Variable "errors" does not exist.', 525, $this->source); })()));
                yield "\"></i>
                                    ";
            }
            // line 527
            yield "                                    <p class=\"fs-12 dark-sm timeline-campaign-event-date-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "event_id", [], "any", false, false, false, 527), "html", null, true);
            yield "\">
                                      ";
            // line 528
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFull(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "trigger_date", [], "any", false, false, false, 528), "utc");
            yield "
                                    </p>
                                </div>
                            </li>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['event'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 533
        yield "                    </ul>
                </div>
            </div>

        <div class=\"pa-sm\">
            ";
        // line 538
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 538, $this->source); })()), "tags", [], "any", false, false, false, 538)) <= 8)) {
            // line 539
            yield "                ";
            // line 540
            yield "                ";
            $context["tagContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 541
                yield "                <div class=\"d-flex jc-space-between\">
                    <span class=\"fw-b ellipsis mb-md\">";
                // line 542
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.tags"), "html", null, true);
                yield "</span>
                    <i class=\"ri-hashtag\" aria-hidden=\"true\"></i>
                </div>
                <div class=\"d-flex fw-wrap gap-xs mt-xs\">
                    ";
                // line 546
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 546, $this->source); })()), "tags", [], "any", false, false, false, 546)) > 0)) {
                    // line 547
                    yield "                        ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 547, $this->source); })()), "tags", [], "any", false, false, false, 547));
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
                    foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
                        // line 548
                        yield "                            <div id=\"tagLabel";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "id", [], "any", false, false, false, 548), "html", null, true);
                        yield "\">
                                ";
                        // line 549
                        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 549)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source,                         // line 550
$context["tag"], "tag", [], "any", false, false, false, 550)), "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_tagmanager_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 552
$context["tag"], "id", [], "any", false, false, false, 552)]), "data-toggle" => "ajax"], "color" => "blue", "type" => "dismissible", "dismissible_onclick" => (((("Mautic.removeTagFromLead(this, " . CoreExtension::getAttribute($this->env, $this->source,                         // line 557
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 557, $this->source); })()), "id", [], "any", false, false, false, 557)) . ", ") . CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "id", [], "any", false, false, false, 557)) . ", event);")]]]));
                        // line 559
                        yield "                            </div>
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
                    unset($context['_seq'], $context['_key'], $context['tag'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 561
                    yield "                    ";
                } else {
                    // line 562
                    yield "                        <p class=\"text-helper\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.tags.no_results"), "html", null, true);
                    yield "</p>
                    ";
                }
                // line 564
                yield "                    </div>
                ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 566
            yield "                
                ";
            // line 567
            yield from $this->load("@MauticCore/Components/tile.html.twig", 567)->unwrap()->yield(CoreExtension::merge($context, ["type" => "base", "content" =>             // line 569
(isset($context["tagContent"]) || array_key_exists("tagContent", $context) ? $context["tagContent"] : (function () { throw new RuntimeError('Variable "tagContent" does not exist.', 569, $this->source); })())]));
            // line 571
            yield "            ";
        } else {
            // line 572
            yield "                ";
            // line 573
            yield "                ";
            $context["firstEightTags"] = Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 573, $this->source); })()), "tags", [], "any", false, false, false, 573), 0, 8);
            // line 574
            yield "                ";
            $context["remainingTags"] = Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 574, $this->source); })()), "tags", [], "any", false, false, false, 574), 8);
            // line 575
            yield "                
                ";
            // line 576
            $context["aboveContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 577
                yield "                <div class=\"d-flex jc-space-between\">
                    <span class=\"fw-b ellipsis mb-md\">";
                // line 578
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.tags"), "html", null, true);
                yield "</span>
                    <i class=\"ri-hashtag\" aria-hidden=\"true\"></i>
                </div>
                    <div class=\"d-flex fw-wrap gap-xs\">
                    ";
                // line 582
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["firstEightTags"]) || array_key_exists("firstEightTags", $context) ? $context["firstEightTags"] : (function () { throw new RuntimeError('Variable "firstEightTags" does not exist.', 582, $this->source); })()));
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
                foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
                    // line 583
                    yield "                        <div id=\"tagLabel";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "id", [], "any", false, false, false, 583), "html", null, true);
                    yield "\">
                            ";
                    // line 584
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 584)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source,                     // line 585
$context["tag"], "tag", [], "any", false, false, false, 585)), "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_tagmanager_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                     // line 587
$context["tag"], "id", [], "any", false, false, false, 587)]), "data-toggle" => "ajax"], "color" => "blue", "type" => "dismissible", "dismissible_onclick" => (((("Mautic.removeTagFromLead(this, " . CoreExtension::getAttribute($this->env, $this->source,                     // line 592
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 592, $this->source); })()), "id", [], "any", false, false, false, 592)) . ", ") . CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "id", [], "any", false, false, false, 592)) . ", event);")]]]));
                    // line 594
                    yield "                        </div>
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
                unset($context['_seq'], $context['_key'], $context['tag'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 596
                yield "                    </div>
                ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 598
            yield "                
                ";
            // line 599
            $context["belowContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 600
                yield "                <div class=\"d-flex fw-wrap gap-xs mt-xs\">
                    ";
                // line 601
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["remainingTags"]) || array_key_exists("remainingTags", $context) ? $context["remainingTags"] : (function () { throw new RuntimeError('Variable "remainingTags" does not exist.', 601, $this->source); })()));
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
                foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
                    // line 602
                    yield "                        <div id=\"tagLabel";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "id", [], "any", false, false, false, 602), "html", null, true);
                    yield "\">
                            ";
                    // line 603
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 603)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source,                     // line 604
$context["tag"], "tag", [], "any", false, false, false, 604)), "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_tagmanager_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                     // line 606
$context["tag"], "id", [], "any", false, false, false, 606)]), "data-toggle" => "ajax"], "color" => "blue", "type" => "dismissible", "dismissible_onclick" => (((("Mautic.removeTagFromLead(this, " . CoreExtension::getAttribute($this->env, $this->source,                     // line 611
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 611, $this->source); })()), "id", [], "any", false, false, false, 611)) . ", ") . CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "id", [], "any", false, false, false, 611)) . ", event);")]]]));
                    // line 613
                    yield "                        </div>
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
                unset($context['_seq'], $context['_key'], $context['tag'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 615
                yield "                    </div>
                ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 617
            yield "                
                ";
            // line 618
            yield from $this->load("@MauticCore/Components/tile.html.twig", 618)->unwrap()->yield(CoreExtension::merge($context, ["type" => "expandable-interactive", "aboveFoldContent" =>             // line 620
(isset($context["aboveContent"]) || array_key_exists("aboveContent", $context) ? $context["aboveContent"] : (function () { throw new RuntimeError('Variable "aboveContent" does not exist.', 620, $this->source); })()), "belowFoldContent" =>             // line 621
(isset($context["belowContent"]) || array_key_exists("belowContent", $context) ? $context["belowContent"] : (function () { throw new RuntimeError('Variable "belowContent" does not exist.', 621, $this->source); })())]));
            // line 623
            yield "            ";
        }
        // line 624
        yield "        </div>
        <div class=\"pa-sm panel-companies layout--size-0\">
            ";
        // line 626
        if ((array_key_exists("companies", $context) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["companies"]) || array_key_exists("companies", $context) ? $context["companies"] : (function () { throw new RuntimeError('Variable "companies" does not exist.', 626, $this->source); })())) > 0))) {
            // line 627
            yield "                ";
            $context["companiesList"] = [];
            // line 628
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["companies"]) || array_key_exists("companies", $context) ? $context["companies"] : (function () { throw new RuntimeError('Variable "companies" does not exist.', 628, $this->source); })()));
            foreach ($context['_seq'] as $context["key"] => $context["company"]) {
                // line 629
                yield "                    ";
                $context["companiesList"] = Twig\Extension\CoreExtension::merge((isset($context["companiesList"]) || array_key_exists("companiesList", $context) ? $context["companiesList"] : (function () { throw new RuntimeError('Variable "companiesList" does not exist.', 629, $this->source); })()), [["label" => $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source,                 // line 630
$context["company"], "companyname", [], "any", false, false, false, 630)), "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_company_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                 // line 631
$context["company"], "id", [], "any", false, false, false, 631)]), "icon" => (((CoreExtension::getAttribute($this->env, $this->source,                 // line 632
$context["company"], "is_primary", [], "any", false, false, false, 632) == 1)) ? ("ri-user-star-fill") : ("")), "button" => ["onclick" => (((("Mautic.setAsPrimaryCompany(" . CoreExtension::getAttribute($this->env, $this->source,                 // line 634
$context["company"], "id", [], "any", false, false, false, 634)) . ", ") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 634, $this->source); })()), "id", [], "any", false, false, false, 634)) . ");"), "icon" => "ri-check-line", "size" => "lg", "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.company.set.primary")]]]);
                // line 640
                yield "                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['company'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 641
            yield "
                ";
            // line 642
            $context["tileContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 643
                yield "                <div class=\"ma-neg-local\">
                    ";
                // line 644
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/contained-list.html.twig", ["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.companies"), "items" =>                 // line 646
(isset($context["companiesList"]) || array_key_exists("companiesList", $context) ? $context["companiesList"] : (function () { throw new RuntimeError('Variable "companiesList" does not exist.', 646, $this->source); })()), "variant" => "interactive-actions"]);
                // line 648
                yield "
                </div>
                ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 651
            yield "
                ";
            // line 652
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/tile.html.twig", ["type" => "base", "content" =>             // line 654
(isset($context["tileContent"]) || array_key_exists("tileContent", $context) ? $context["tileContent"] : (function () { throw new RuntimeError('Variable "tileContent" does not exist.', 654, $this->source); })())]);
            // line 655
            yield "
            ";
        } else {
            // line 657
            yield "                ";
            $context["content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 658
                yield "                <div class=\"d-flex jc-space-between\">
                    <span class=\"fw-b ellipsis mb-md\">";
                // line 659
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.companies"), "html", null, true);
                yield "</span>
                    <i class=\"ri-building-line\" aria-hidden=\"true\"></i>
                </div>
                <p class=\"text-helper\">";
                // line 662
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.companies.no_results"), "html", null, true);
                yield "</p>
                <div class=\"clearfix\"></div>
                ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 665
            yield "                
                ";
            // line 666
            yield from $this->load("@MauticCore/Components/tile.html.twig", 666)->unwrap()->yield(CoreExtension::merge($context, ["type" => "base", "content" => (isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 666, $this->source); })())]));
            // line 667
            yield "            ";
        }
        // line 668
        yield "        </div>
        <div class=\"pa-sm\">
            ";
        // line 670
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["lists"] ?? null), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 670, $this->source); })()), "id", [], "any", false, false, false, 670), [], "array", true, true, false, 670) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lists"]) || array_key_exists("lists", $context) ? $context["lists"] : (function () { throw new RuntimeError('Variable "lists" does not exist.', 670, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 670, $this->source); })()), "id", [], "any", false, false, false, 670), [], "array", false, false, false, 670)) > 0))) {
            // line 671
            yield "                ";
            $context["segments"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["lists"]) || array_key_exists("lists", $context) ? $context["lists"] : (function () { throw new RuntimeError('Variable "lists" does not exist.', 671, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 671, $this->source); })()), "id", [], "any", false, false, false, 671), [], "array", false, false, false, 671);
            // line 672
            yield "                ";
            $context["classes"] = ["gray", "red", "magenta", "purple", "blue", "cyan", "teal", "green"];
            // line 673
            yield "                
                ";
            // line 674
            if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["segments"]) || array_key_exists("segments", $context) ? $context["segments"] : (function () { throw new RuntimeError('Variable "segments" does not exist.', 674, $this->source); })())) <= 8)) {
                // line 675
                yield "                    ";
                $context["content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 676
                    yield "                        <div class=\"d-flex jc-space-between\">
                            <span class=\"fw-b ellipsis mb-md\">";
                    // line 677
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.lists"), "html", null, true);
                    yield "</span>
                            <i class=\"ri-pie-chart-line\" aria-hidden=\"true\"></i>
                        </div>
                        <div class=\"d-flex fw-wrap gap-xs\">
                            ";
                    // line 681
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["segments"]) || array_key_exists("segments", $context) ? $context["segments"] : (function () { throw new RuntimeError('Variable "segments" does not exist.', 681, $this->source); })()));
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
                    foreach ($context['_seq'] as $context["key"] => $context["list"]) {
                        // line 682
                        yield "                                ";
                        $context["tag"] = ["label" => $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source,                         // line 683
$context["list"], "name", [], "any", false, false, false, 683)), "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_segment_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 685
$context["list"], "id", [], "any", false, false, false, 685)]), "data-toggle" => "ajax"], "color" => Twig\Extension\CoreExtension::cycle(                        // line 688
(isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 688, $this->source); })()), $context["key"])];
                        // line 690
                        yield "                                ";
                        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 690)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [(isset($context["tag"]) || array_key_exists("tag", $context) ? $context["tag"] : (function () { throw new RuntimeError('Variable "tag" does not exist.', 690, $this->source); })())]]));
                        // line 691
                        yield "                            ";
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
                    unset($context['_seq'], $context['key'], $context['list'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 692
                    yield "                        </div>
                    ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 694
                yield "                    
                    ";
                // line 695
                yield from $this->load("@MauticCore/Components/tile.html.twig", 695)->unwrap()->yield(CoreExtension::merge($context, ["type" => "base", "content" => (isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 695, $this->source); })())]));
                // line 696
                yield "                ";
            } else {
                // line 697
                yield "                    ";
                $context["aboveContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 698
                    yield "                        <div class=\"d-flex jc-space-between\">
                            <span class=\"fw-b ellipsis mb-md\">";
                    // line 699
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.lists"), "html", null, true);
                    yield "</span>
                            <i class=\"ri-pie-chart-line\" aria-hidden=\"true\"></i>
                        </div>
                        <div class=\"d-flex fw-wrap gap-xs\">
                            ";
                    // line 703
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["segments"]) || array_key_exists("segments", $context) ? $context["segments"] : (function () { throw new RuntimeError('Variable "segments" does not exist.', 703, $this->source); })()), 0, 8));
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
                    foreach ($context['_seq'] as $context["key"] => $context["list"]) {
                        // line 704
                        yield "                                ";
                        $context["tag"] = ["label" => $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source,                         // line 705
$context["list"], "name", [], "any", false, false, false, 705)), "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_segment_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 707
$context["list"], "id", [], "any", false, false, false, 707)]), "data-toggle" => "ajax"], "color" => Twig\Extension\CoreExtension::cycle(                        // line 710
(isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 710, $this->source); })()), $context["key"])];
                        // line 712
                        yield "                            ";
                        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 712)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [(isset($context["tag"]) || array_key_exists("tag", $context) ? $context["tag"] : (function () { throw new RuntimeError('Variable "tag" does not exist.', 712, $this->source); })())]]));
                        // line 713
                        yield "                        ";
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
                    unset($context['_seq'], $context['key'], $context['list'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 714
                    yield "                        </div>
                    ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 716
                yield "                    
                    ";
                // line 717
                $context["belowContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 718
                    yield "                        <div class=\"d-flex fw-wrap gap-xs mt-xs\">
                        ";
                    // line 719
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["segments"]) || array_key_exists("segments", $context) ? $context["segments"] : (function () { throw new RuntimeError('Variable "segments" does not exist.', 719, $this->source); })()), 8));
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
                    foreach ($context['_seq'] as $context["key"] => $context["list"]) {
                        // line 720
                        yield "                            ";
                        $context["tag"] = ["label" => $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source,                         // line 721
$context["list"], "name", [], "any", false, false, false, 721)), "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_segment_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 723
$context["list"], "id", [], "any", false, false, false, 723)]), "data-toggle" => "ajax"], "color" => Twig\Extension\CoreExtension::cycle(                        // line 726
(isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 726, $this->source); })()), ($context["key"] + 8))];
                        // line 728
                        yield "                            ";
                        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 728)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [(isset($context["tag"]) || array_key_exists("tag", $context) ? $context["tag"] : (function () { throw new RuntimeError('Variable "tag" does not exist.', 728, $this->source); })())]]));
                        // line 729
                        yield "                        ";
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
                    unset($context['_seq'], $context['key'], $context['list'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 730
                    yield "                        </div>
                    ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 732
                yield "                    
                    ";
                // line 733
                yield from $this->load("@MauticCore/Components/tile.html.twig", 733)->unwrap()->yield(CoreExtension::merge($context, ["type" => "expandable-interactive", "aboveFoldContent" =>                 // line 735
(isset($context["aboveContent"]) || array_key_exists("aboveContent", $context) ? $context["aboveContent"] : (function () { throw new RuntimeError('Variable "aboveContent" does not exist.', 735, $this->source); })()), "belowFoldContent" =>                 // line 736
(isset($context["belowContent"]) || array_key_exists("belowContent", $context) ? $context["belowContent"] : (function () { throw new RuntimeError('Variable "belowContent" does not exist.', 736, $this->source); })())]));
                // line 738
                yield "                ";
            }
            // line 739
            yield "            ";
        } else {
            // line 740
            yield "                ";
            $context["content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 741
                yield "                <div class=\"d-flex jc-space-between\">
                    <span class=\"fw-b ellipsis mb-md\">";
                // line 742
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.lists"), "html", null, true);
                yield "</span>
                    <i class=\"ri-pie-chart-line\" aria-hidden=\"true\"></i>
                </div>
                <p class=\"text-helper\">";
                // line 745
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.lists.no_results"), "html", null, true);
                yield "</p>
                <div class=\"clearfix\"></div>
                ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 748
            yield "                
                ";
            // line 749
            yield from $this->load("@MauticCore/Components/tile.html.twig", 749)->unwrap()->yield(CoreExtension::merge($context, ["type" => "base", "content" => (isset($context["content"]) || array_key_exists("content", $context) ? $context["content"] : (function () { throw new RuntimeError('Variable "content" does not exist.', 749, $this->source); })())]));
            // line 750
            yield "            ";
        }
        // line 751
        yield "        </div>

          <div class=\"clearfix\"></div>
        </div>
    </div>
    <!--/ right section -->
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
        return "@MauticLead/Lead/lead.html.twig";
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
        return array (  1636 => 751,  1633 => 750,  1631 => 749,  1628 => 748,  1621 => 745,  1615 => 742,  1612 => 741,  1609 => 740,  1606 => 739,  1603 => 738,  1601 => 736,  1600 => 735,  1599 => 733,  1596 => 732,  1591 => 730,  1577 => 729,  1574 => 728,  1572 => 726,  1571 => 723,  1570 => 721,  1568 => 720,  1551 => 719,  1548 => 718,  1546 => 717,  1543 => 716,  1538 => 714,  1524 => 713,  1521 => 712,  1519 => 710,  1518 => 707,  1517 => 705,  1515 => 704,  1498 => 703,  1491 => 699,  1488 => 698,  1485 => 697,  1482 => 696,  1480 => 695,  1477 => 694,  1472 => 692,  1458 => 691,  1455 => 690,  1453 => 688,  1452 => 685,  1451 => 683,  1449 => 682,  1432 => 681,  1425 => 677,  1422 => 676,  1419 => 675,  1417 => 674,  1414 => 673,  1411 => 672,  1408 => 671,  1406 => 670,  1402 => 668,  1399 => 667,  1397 => 666,  1394 => 665,  1387 => 662,  1381 => 659,  1378 => 658,  1375 => 657,  1371 => 655,  1369 => 654,  1368 => 652,  1365 => 651,  1359 => 648,  1357 => 646,  1356 => 644,  1353 => 643,  1351 => 642,  1348 => 641,  1342 => 640,  1340 => 634,  1339 => 632,  1338 => 631,  1337 => 630,  1335 => 629,  1330 => 628,  1327 => 627,  1325 => 626,  1321 => 624,  1318 => 623,  1316 => 621,  1315 => 620,  1314 => 618,  1311 => 617,  1306 => 615,  1291 => 613,  1289 => 611,  1288 => 606,  1287 => 604,  1286 => 603,  1281 => 602,  1264 => 601,  1261 => 600,  1259 => 599,  1256 => 598,  1251 => 596,  1236 => 594,  1234 => 592,  1233 => 587,  1232 => 585,  1231 => 584,  1226 => 583,  1209 => 582,  1202 => 578,  1199 => 577,  1197 => 576,  1194 => 575,  1191 => 574,  1188 => 573,  1186 => 572,  1183 => 571,  1181 => 569,  1180 => 567,  1177 => 566,  1172 => 564,  1166 => 562,  1163 => 561,  1148 => 559,  1146 => 557,  1145 => 552,  1144 => 550,  1143 => 549,  1138 => 548,  1120 => 547,  1118 => 546,  1111 => 542,  1108 => 541,  1105 => 540,  1103 => 539,  1101 => 538,  1094 => 533,  1083 => 528,  1078 => 527,  1072 => 525,  1070 => 524,  1067 => 523,  1065 => 522,  1064 => 521,  1063 => 520,  1056 => 515,  1053 => 514,  1050 => 513,  1047 => 512,  1044 => 511,  1041 => 510,  1037 => 509,  1033 => 507,  1027 => 505,  1025 => 504,  1020 => 502,  1010 => 494,  1005 => 492,  1000 => 491,  998 => 490,  995 => 489,  990 => 487,  985 => 486,  983 => 485,  978 => 483,  974 => 482,  969 => 479,  965 => 478,  960 => 477,  954 => 476,  949 => 475,  943 => 472,  939 => 470,  934 => 468,  929 => 467,  927 => 466,  920 => 462,  916 => 460,  910 => 458,  907 => 457,  901 => 455,  899 => 454,  896 => 453,  892 => 451,  882 => 447,  876 => 444,  872 => 442,  868 => 441,  860 => 436,  856 => 434,  854 => 433,  850 => 431,  844 => 429,  842 => 428,  836 => 425,  828 => 424,  825 => 423,  816 => 419,  810 => 418,  799 => 412,  794 => 409,  792 => 408,  774 => 394,  770 => 392,  767 => 390,  765 => 389,  757 => 384,  750 => 379,  748 => 378,  747 => 377,  746 => 376,  738 => 370,  736 => 369,  735 => 368,  734 => 367,  728 => 363,  723 => 360,  721 => 359,  720 => 358,  719 => 357,  718 => 356,  715 => 355,  713 => 354,  705 => 349,  696 => 343,  685 => 335,  679 => 332,  674 => 330,  665 => 324,  660 => 322,  651 => 316,  646 => 314,  641 => 311,  634 => 307,  629 => 305,  624 => 302,  622 => 301,  616 => 298,  611 => 296,  602 => 290,  597 => 288,  587 => 280,  577 => 273,  567 => 266,  559 => 260,  557 => 259,  548 => 253,  542 => 250,  528 => 239,  525 => 238,  519 => 236,  513 => 234,  511 => 233,  508 => 232,  488 => 225,  482 => 223,  480 => 222,  477 => 221,  471 => 220,  466 => 217,  463 => 216,  457 => 214,  451 => 212,  449 => 211,  444 => 210,  442 => 209,  435 => 208,  432 => 207,  426 => 205,  420 => 203,  417 => 202,  414 => 201,  409 => 199,  404 => 198,  402 => 197,  397 => 195,  394 => 194,  391 => 193,  388 => 192,  383 => 191,  380 => 190,  374 => 188,  372 => 187,  359 => 182,  342 => 181,  333 => 175,  327 => 172,  324 => 171,  310 => 170,  303 => 166,  299 => 165,  292 => 164,  289 => 163,  272 => 162,  260 => 152,  253 => 151,  247 => 148,  245 => 145,  244 => 144,  243 => 143,  242 => 141,  241 => 139,  240 => 136,  239 => 135,  236 => 134,  233 => 133,  231 => 128,  229 => 125,  227 => 124,  224 => 123,  221 => 122,  219 => 117,  218 => 116,  216 => 112,  214 => 111,  211 => 110,  208 => 109,  206 => 104,  205 => 102,  203 => 98,  201 => 97,  198 => 96,  195 => 95,  192 => 94,  190 => 89,  188 => 84,  186 => 83,  183 => 82,  181 => 77,  180 => 76,  178 => 72,  176 => 71,  173 => 70,  170 => 69,  167 => 68,  164 => 67,  161 => 66,  158 => 65,  155 => 64,  153 => 58,  152 => 57,  150 => 52,  147 => 51,  145 => 50,  142 => 49,  139 => 48,  136 => 47,  129 => 46,  124 => 38,  123 => 37,  122 => 36,  121 => 30,  120 => 28,  113 => 27,  106 => 24,  102 => 23,  95 => 22,  88 => 21,  77 => 8,  72 => 6,  70 => 19,  68 => 18,  60 => 14,  57 => 13,  55 => 12,  53 => 11,  51 => 10,  44 => 6,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Lead/lead.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Lead/lead.html.twig");
    }
}
