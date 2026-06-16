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

/* @MauticCampaign/Campaign/Builder/_index.html.twig */
class __TwigTemplate_bfc3360a66f98772861b68782fe0b661 extends Template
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
        // line 6
        $context["route"] = ((array_key_exists("route", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 6, $this->source); })()), "mautic_campaignevent_action")) : ("mautic_campaignevent_action"));
        // line 7
        $context["decisionTileContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 8
            yield "<h3 class=\"type-heading-02 mb-lg\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.decision.header"), "html", null, true);
            yield "</h3>
<div class=\"type-helper-text-01 mb-32\">";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.decision.descr"), "html", null, true);
            yield "</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 11
        yield "
";
        // line 12
        $context["actionTileContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 13
            yield "<h3 class=\"type-heading-02 mb-lg\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.action.header"), "html", null, true);
            yield "</h3>
<div class=\"type-helper-text-01 mb-32\">";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.action.descr"), "html", null, true);
            yield "</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 16
        yield "
";
        // line 17
        $context["conditionTileContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 18
            yield "<h3 class=\"type-heading-02 mb-lg\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.condition.header"), "html", null, true);
            yield "</h3>
<div class=\"type-helper-text-01 mb-32\">";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.condition.descr"), "html", null, true);
            yield "</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 21
        yield "
<div class=\"hide\" id=\"CampaignEventPanel\">
    <div id=\"CampaignEventPanelGroups\">
        <div class=\"row\">
            <div class=\"mr-0 ml-0 pl-xs pr-xs campaign-group-container col-md-4\" id=\"DecisionGroupSelector\">
                ";
        // line 26
        yield from $this->load("@MauticCore/Components/tile.html.twig", 26)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>         // line 28
(isset($context["decisionTileContent"]) || array_key_exists("decisionTileContent", $context) ? $context["decisionTileContent"] : (function () { throw new RuntimeError('Variable "decisionTileContent" does not exist.', 28, $this->source); })()), "icon" => "ri-node-tree", "attributes" => ["data-type" => "Decision"]]));
        // line 34
        yield "            </div>
            <div class=\"mr-0 ml-0 pl-xs pr-xs campaign-group-container col-md-4\" id=\"ActionGroupSelector\">
                ";
        // line 36
        yield from $this->load("@MauticCore/Components/tile.html.twig", 36)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>         // line 38
(isset($context["actionTileContent"]) || array_key_exists("actionTileContent", $context) ? $context["actionTileContent"] : (function () { throw new RuntimeError('Variable "actionTileContent" does not exist.', 38, $this->source); })()), "icon" => "ri-function-add-line", "attributes" => ["data-type" => "Action"]]));
        // line 44
        yield "            </div>
            <div class=\"mr-0 ml-0 pl-xs pr-xs campaign-group-container col-md-4\" id=\"ConditionGroupSelector\">
                ";
        // line 46
        yield from $this->load("@MauticCore/Components/tile.html.twig", 46)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>         // line 48
(isset($context["conditionTileContent"]) || array_key_exists("conditionTileContent", $context) ? $context["conditionTileContent"] : (function () { throw new RuntimeError('Variable "conditionTileContent" does not exist.', 48, $this->source); })()), "icon" => "ri-filter-3-line", "attributes" => ["data-type" => "Condition"]]));
        // line 54
        yield "            </div>
        </div>
        <div class=\"row\">
            <div class=\"mr-0 ml-0 pl-xs pr-xs mt-xs campaign-group-container col-md-12\">
                <div id=\"CampaignPasteContainer\" class=\"panel mb-0\">
                    <div id=\"CampaignPasteDescription\" class=\"panel-body\">
                        <div><b>";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.clone.header"), "html", null, true);
        yield "</b></div>
                        <div><span class=\"text-secondary\">";
        // line 61
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.clone.name"), "html", null, true);
        yield ": </span><span data-campaign-event-clone=\"sourceEventName\"></span></div>
                        <div><span class=\"text-secondary\">";
        // line 62
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.clone.from"), "html", null, true);
        yield ": </span><span data-campaign-event-clone=\"sourceCampaignName\"></span></div>

                    </div>
                    <div class=\"panel-footer\">
                        ";
        // line 66
        yield from $this->load("@MauticCore/Helper/button.html.twig", 66)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.campaign.event.clone.insert", "size" => "md", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(        // line 71
(isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 71, $this->source); })()), ["objectAction" => "insert", "campaignId" =>         // line 73
(isset($context["campaignId"]) || array_key_exists("campaignId", $context) ? $context["campaignId"] : (function () { throw new RuntimeError('Variable "campaignId" does not exist.', 73, $this->source); })()), "anchor" => "none", "anchorEventType" => "none"]), "variant" => "ghost", "attributes" => ["id" => "EventInsertButton", "data-toggle" => "ajax", "data-target" => "CampaignEvent_", "data-ignore-formexit" => "true", "data-method" => "POST", "data-hide-loadingbar" => "true"]]]]));
        // line 89
        yield "                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id=\"CampaignEventPanelLists\" class=\"hide\">";
        // line 95
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCampaign/Campaign/Builder/_source_list.html.twig", ["campaignSources" =>         // line 96
(isset($context["campaignSources"]) || array_key_exists("campaignSources", $context) ? $context["campaignSources"] : (function () { throw new RuntimeError('Variable "campaignSources" does not exist.', 96, $this->source); })()), "campaignId" =>         // line 97
(isset($context["campaignId"]) || array_key_exists("campaignId", $context) ? $context["campaignId"] : (function () { throw new RuntimeError('Variable "campaignId" does not exist.', 97, $this->source); })())]);
        // line 100
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCampaign/Campaign/Builder/_event_list.html.twig", ["eventSettings" =>         // line 101
(isset($context["eventSettings"]) || array_key_exists("eventSettings", $context) ? $context["eventSettings"] : (function () { throw new RuntimeError('Variable "eventSettings" does not exist.', 101, $this->source); })()), "campaignId" =>         // line 102
(isset($context["campaignId"]) || array_key_exists("campaignId", $context) ? $context["campaignId"] : (function () { throw new RuntimeError('Variable "campaignId" does not exist.', 102, $this->source); })())]);
        // line 104
        yield "</div>
</div>
<div class=\"clearfix\"></div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCampaign/Campaign/Builder/_index.html.twig";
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
        return array (  155 => 104,  153 => 102,  152 => 101,  151 => 100,  149 => 97,  148 => 96,  147 => 95,  140 => 89,  138 => 73,  137 => 71,  136 => 66,  129 => 62,  125 => 61,  121 => 60,  113 => 54,  111 => 48,  110 => 46,  106 => 44,  104 => 38,  103 => 36,  99 => 34,  97 => 28,  96 => 26,  89 => 21,  83 => 19,  78 => 18,  76 => 17,  73 => 16,  67 => 14,  62 => 13,  60 => 12,  57 => 11,  51 => 9,  46 => 8,  44 => 7,  42 => 6,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Campaign/Builder/_index.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Campaign/Builder/_index.html.twig");
    }
}
