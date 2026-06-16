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

/* @MauticLead/Lead/lead_stats.html.twig */
class __TwigTemplate_7bb6078873b67687fadbf8edfcfc3a27 extends Template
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
        if (array_key_exists("emailStats", $context)) {
            // line 2
            yield "<div class=\"row\">
    <div class=\"lead-stats-title\">";
            // line 3
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.stats.email_title"), "html", null, true);
            yield "</div>
    ";
            // line 4
            yield from $this->load("@MauticCore/Modules/stat--icon.html.twig", 4)->unwrap()->yield(CoreExtension::merge($context, ["stats" => [["title" => "mautic.lead.stats.sent_count", "value" => CoreExtension::getAttribute($this->env, $this->source,             // line 8
(isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 8, $this->source); })()), "sent_count", [], "array", false, false, false, 8), "icon" => "ri-mail-send-line"], ["title" => "mautic.lead.stats.open_rate", "value" => ($this->extensions['Twig\Extension\CoreExtension']->formatNumber((CoreExtension::getAttribute($this->env, $this->source,             // line 13
(isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 13, $this->source); })()), "open_rate", [], "array", false, false, false, 13) * 100), 0) . "%"), "icon" => "ri-mail-open-line"], ["title" => "mautic.lead.stats.click_through_rate", "value" => ($this->extensions['Twig\Extension\CoreExtension']->formatNumber((CoreExtension::getAttribute($this->env, $this->source,             // line 18
(isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 18, $this->source); })()), "click_through_rate", [], "array", false, false, false, 18) * 100), 0) . "%"), "icon" => "ri-cursor-line"], ["title" => "mautic.lead.stats.click_through_open_rate", "value" => ($this->extensions['Twig\Extension\CoreExtension']->formatNumber((CoreExtension::getAttribute($this->env, $this->source,             // line 23
(isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 23, $this->source); })()), "click_through_open_rate", [], "array", false, false, false, 23) * 100), 0) . "%"), "icon" => "ri-bar-chart-line"]]]));
            // line 28
            yield "    ";
            if (((((CoreExtension::getAttribute($this->env, $this->source, (isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 28, $this->source); })()), "sent_count", [], "array", false, false, false, 28) == 0) && (CoreExtension::getAttribute($this->env, $this->source,             // line 29
(isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 29, $this->source); })()), "open_rate", [], "array", false, false, false, 29) == 0)) && (CoreExtension::getAttribute($this->env, $this->source,             // line 30
(isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 30, $this->source); })()), "click_through_rate", [], "array", false, false, false, 30) == 0)) && (CoreExtension::getAttribute($this->env, $this->source,             // line 31
(isset($context["emailStats"]) || array_key_exists("emailStats", $context) ? $context["emailStats"] : (function () { throw new RuntimeError('Variable "emailStats" does not exist.', 31, $this->source); })()), "click_through_open_rate", [], "array", false, false, false, 31) == 0))) {
                // line 33
                yield "        ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/no_information.html.twig", ["tip" => "mautic.contact.noinformation.statistics"]);
                yield "
    ";
            }
            // line 35
            yield "</div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/Lead/lead_stats.html.twig";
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
        return array (  69 => 35,  63 => 33,  61 => 31,  60 => 30,  59 => 29,  57 => 28,  55 => 23,  54 => 18,  53 => 13,  52 => 8,  51 => 4,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Lead/lead_stats.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Lead/lead_stats.html.twig");
    }
}
