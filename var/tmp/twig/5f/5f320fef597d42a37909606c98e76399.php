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

/* @MauticDynamicContent/DynamicContent/StandaloneSlotGenerator/dwc-generator.html.twig */
class __TwigTemplate_f620130944ee58eabde2862e398bb284 extends Template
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
        yield "<link rel=\"stylesheet\" type=\"text/css\" href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("app/bundles/DynamicContentBundle/Assets/css/dwc-generator.css"), "html", null, true);
        yield "\">

";
        // line 3
        $context["htmlcode"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 4
            yield "<pre class=\"dwc--generator-content-code d-flex fd-column fg-1 gap-md pa-0 fs-16 text-helper\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((("<div
    data-slot=\"dwc\"
    data-param-slot-name=\"" . CoreExtension::getAttribute($this->env, $this->source,             // line 6
(isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 6, $this->source); })()), "slotName", [], "any", false, false, false, 6)) . "\">"), "html", null, true);
            yield "<div class=\"dwc--generator-content-editable layer-two d-inline-flex gap-4 ai-center ml-lg text-primary\"><i class=\"ri-pencil-line ri-sm\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.default_content_tooltip"), "html", null, true);
            yield "\" data-toggle=\"tooltip\"></i><input class=\"form-control dwc--generator-content-input\" type=\"text\" placeholder=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.input_placeholder"), "html", null, true);
            yield "\"></div>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("</div>");
            yield "</pre>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 8
        yield "
<div class=\"row mt-lg\">
    <div class=\"col-xs-12\">
        <h2 class=\"mt-lg mb-md\">";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.deployment_options"), "html", null, true);
        yield "</h2>
        <p class=\"text-muted mb-lg\">";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.deployment_instructions"), "html", null, true);
        yield "</p>
    </div>
    <div class=\"col-xs-12 col-md-4\">
        <ul class=\"list-group\" role=\"tablist\">
            <li role=\"presentation\" class=\"list-group-item active\">
                <a href=\"#dwc--generator-html\" aria-controls=\"dwc--generator-html\" role=\"tab\" data-toggle=\"tab\">
                    <div class=\"d-flex jc-space-between mb-sm\">
                        <h4 class=\"list-group-item-heading fw-sb\">";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.html"), "html", null, true);
        yield "</h4>
                        <i class=\"ri-html5-fill ri-lg\"></i>
                    </div>
                    <p class=\"list-group-item-text\">";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.html_description"), "html", null, true);
        yield "</p>
                </a>
            </li>
            <li role=\"presentation\" class=\"list-group-item\">
                <a href=\"#dwc--generator-plugins\" aria-controls=\"dwc--generator-plugins\" role=\"tab\" data-toggle=\"tab\">
                    <div class=\"d-flex jc-space-between mb-sm\">
                        <h4 class=\"list-group-item-heading fw-sb\">";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.plugins"), "html", null, true);
        yield "</h4>
                        <i class=\"ri-apps-2-add-fill ri-lg\"></i>
                    </div>
                    <p class=\"list-group-item-text\">";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.plugins_description"), "html", null, true);
        yield "</p>
                </a>
            </li>
        </ul>
        ";
        // line 35
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticDynamicContent/DynamicContent/StandaloneSlotGenerator/dwc-generator--help.html.twig");
        yield "
    </div>
    <div class=\"col-xs-12 col-md-8 tab-content\">

        <div role=\"tabpanel\" class=\"tab-pane fade in active\" id=\"dwc--generator-html\">
            <div class=\"tile dwc--generator-wrapper\">
                <div class=\"d-flex fg-1\">
                    <div class=\"dwc--generator-toolbar pa-xs layer-two d-flex fd-column jc-space-between ai-start mr-md\">
                        ";
        // line 43
        yield from $this->load("@MauticCore/Helper/button.html.twig", 43)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["icon" => "ri-code-s-slash-line ri-lg", "label" => "mautic.dynamiccontent.generator.switch_html_tag", "icon_only" => true, "variant" => "ghost", "size" => "sm", "attributes" => ["class" => "ma-0", "type" => "button"]], ["icon" => "ri-question-line ri-lg", "label" => "mautic.dynamiccontent.generator.more_information.html", "icon_only" => true, "variant" => "ghost", "size" => "sm", "attributes" => ["class" => "ma-0", "type" => "button", "data-toggle" => "popover", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.html_tag_title"), "data-content" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.html_tag_info"), "data-container" => "body"]]]]));
        // line 73
        yield "
                    </div>
                    <div class=\"dwc--generator-content mt-md mb-sm d-flex fd-column fg-1\">
                        ";
        // line 76
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["htmlcode"]) || array_key_exists("htmlcode", $context) ? $context["htmlcode"] : (function () { throw new RuntimeError('Variable "htmlcode" does not exist.', 76, $this->source); })()), "html", null, true);
        yield "
                        <div class=\"dwc--generator-content-help text-helper small\">
                            <i class=\"ri-information-2-line\"></i>
                            ";
        // line 79
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.preview_content_discard_notice"), "html", null, true);
        yield "
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div role=\"tabpanel\" class=\"tab-pane fade\" id=\"dwc--generator-plugins\">
            <div class=\"tile dwc--generator-wrapper\">
                <div class=\"d-flex fg-1\">
                    <div class=\"dwc--generator-toolbar pa-xs layer-two d-flex fd-column jc-space-between ai-start mr-md\">
                        ";
        // line 90
        yield from $this->load("@MauticCore/Helper/button.html.twig", 90)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["icon" => "ri-brackets-line ri-lg", "label" => "mautic.dynamiccontent.generator.switch_code_wrapper", "icon_only" => true, "variant" => "ghost", "size" => "sm", "attributes" => ["class" => "ma-0", "type" => "button"]], ["icon" => "ri-question-line ri-lg", "label" => "mautic.dynamiccontent.generator.more_information.plugins", "icon_only" => true, "variant" => "ghost", "size" => "sm", "attributes" => ["class" => "ma-0", "data-toggle" => "popover", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.when_to_change_brackets"), "data-content" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.joomla_syntax_info"), "data-container" => "body", "type" => "button"]]]]));
        // line 120
        yield "
                    </div>
                    <div class=\"dwc--generator-content mt-md mb-sm d-flex fd-column fg-1\">
                        <pre class=\"dwc--generator-content-code d-flex fd-column fg-1 gap-md pa-0 fs-16 text-helper\">{mautic type=\"content\" slot=\"";
        // line 123
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 123, $this->source); })()), "slotName", [], "any", false, false, false, 123), "html", null, true);
        yield "\"} <div class=\"dwc--generator-content-editable layer-two d-inline-flex gap-4 ai-center ml-lg text-primary\"> <i class=\"ri-pencil-line ri-sm\" title=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.default_content_tooltip"), "html", null, true);
        yield "\" data-toggle=\"tooltip\"></i><input class=\"form-control dwc--generator-content-input\" type=\"text\" placeholder=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.input_placeholder"), "html", null, true);
        yield "\"></div>{/mautic}
                        </pre>
                        <div class=\"dwc--generator-content-help text-helper small\">
                            <i class=\"ri-information-2-line\"></i>
                            ";
        // line 127
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.preview_content_discard_notice"), "html", null, true);
        yield "
                        </div>
                    </div>
                </div>
            </div>
        </div>

        ";
        // line 134
        yield from $this->load("@MauticCore/Helper/button.html.twig", 134)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.dynamiccontent.generator.copy_dynamic_content_slot", "icon" => "ri-clipboard-line", "variant" => "secondary", "size" => "xl", "wide" => "true", "attributes" => ["class" => "dwc--generator-copy"]]]]));
        // line 148
        yield "
    </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticDynamicContent/DynamicContent/StandaloneSlotGenerator/dwc-generator.html.twig";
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
        return array (  181 => 148,  179 => 134,  169 => 127,  158 => 123,  153 => 120,  151 => 90,  137 => 79,  131 => 76,  126 => 73,  124 => 43,  113 => 35,  106 => 31,  100 => 28,  91 => 22,  85 => 19,  75 => 12,  71 => 11,  66 => 8,  54 => 6,  50 => 4,  48 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticDynamicContent/DynamicContent/StandaloneSlotGenerator/dwc-generator.html.twig", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Resources/views/DynamicContent/StandaloneSlotGenerator/dwc-generator.html.twig");
    }
}
