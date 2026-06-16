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

/* @MauticCampaign/Campaign/Tab/recent-activity-tabcontent.html.twig */
class __TwigTemplate_698328cbc89858bfd3717fcd6ebab5f4 extends Template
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
        yield "<div class=\"tab-pane fade in bdr-w-0 page-list\" id=\"recent-activity-container\">
    <!-- auditlog -->
    <div class=\"table-responsive\">
        <table class=\"table table-hover\" id=\"campaign-auditlog\">
            <tr>
                <th class=\"timeline-icon np\"></th>
                <th class=\"table-expand np\">
                    <a class=\"table-expand-button\" data-activate-details=\"all\" data-toggle=\"tooltip\" title=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.timeline.toggle_details"), "html", null, true);
        yield "\">
                        <span class=\"ri-arrow-down-s-line\"></span>
                    </a>
                </th>
                ";
        // line 12
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["text" => "mautic.campaign.timeline.user_name", "class" => "timeline-name", "target" => "#recent-activity-container"]);
        // line 16
        yield "
                ";
        // line 17
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["text" => "mautic.audit_log.report.action", "class" => "visible-md visible-lg timeline-type", "target" => "#recent-activity-container"]);
        // line 21
        yield "
                ";
        // line 22
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["text" => "mautic.lead.timeline.event_timestamp", "class" => "visible-md visible-lg timeline-timestamp", "target" => "#recent-activity-container"]);
        // line 26
        yield "
            </tr>
            <tbody>
            ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 29, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["log"]) {
            // line 30
            yield "                ";
            $context["counter"] = (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 30) + 1);
            // line 31
            yield "                ";
            $context["icon"] = "ri-history-line";
            // line 32
            yield "                ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["log"], "action", [], "any", false, false, false, 32) == "create")) {
                // line 33
                yield "                    ";
                $context["icon"] = "ri-check-line";
                // line 34
                yield "                ";
            }
            // line 35
            yield "                ";
            $context["rowStripe"] = Twig\Extension\CoreExtension::cycle(["", "timeline-row-highlighted"], CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 35));
            // line 36
            yield "                <tr class=\"timeline-row ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["rowStripe"]) || array_key_exists("rowStripe", $context) ? $context["rowStripe"] : (function () { throw new RuntimeError('Variable "rowStripe" does not exist.', 36, $this->source); })()), "html", null, true);
            yield "\">
                    <td class=\"timeline-icon np\">
                        <span class=\"fa ri-fw ";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["icon"]) || array_key_exists("icon", $context) ? $context["icon"] : (function () { throw new RuntimeError('Variable "icon" does not exist.', 38, $this->source); })()), "html", null, true);
            yield "\"></span>
                    </td>
                    <td class=\"table-expand np\">
                        ";
            // line 41
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["log"], "action", [], "any", false, false, false, 41) != "create")) {
                // line 42
                yield "                        <a href=\"javascript:void(0);\"
                           data-activate-details=\"";
                // line 43
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["counter"]) || array_key_exists("counter", $context) ? $context["counter"] : (function () { throw new RuntimeError('Variable "counter" does not exist.', 43, $this->source); })()), "html", null, true);
                yield "\"
                           class=\"table-expand-button\"
                           data-toggle=\"tooltip\"
                           title=\"";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.timeline.toggle_details"), "html", null, true);
                yield "\">
                            <span class=\"ri-arrow-down-s-line\"></span>
                        </a>
                        ";
            }
            // line 50
            yield "                    </td>
                    <td class=\"timeline-name\">";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "userName", [], "any", false, false, false, 51), "html", null, true);
            yield "</td>
                    <td class=\"timeline-type\">";
            // line 52
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.campaign.event." . CoreExtension::getAttribute($this->env, $this->source, $context["log"], "action", [], "any", false, false, false, 52))), "html", null, true);
            yield "
                    </td>
                    <td class=\"timeline-timestamp\">";
            // line 54
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toText(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "dateAdded", [], "any", false, false, false, 54), "local", "Y-m-d H:i:s", true);
            yield "</td>
                </tr>
                ";
            // line 56
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["log"], "action", [], "any", false, false, false, 56) != "create")) {
                // line 57
                yield "                <tr class=\"timeline-row ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["rowStripe"]) || array_key_exists("rowStripe", $context) ? $context["rowStripe"] : (function () { throw new RuntimeError('Variable "rowStripe" does not exist.', 57, $this->source); })()), "html", null, true);
                yield " timeline-details hide\" id=\"auditlog-details-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["counter"]) || array_key_exists("counter", $context) ? $context["counter"] : (function () { throw new RuntimeError('Variable "counter" does not exist.', 57, $this->source); })()), "html", null, true);
                yield "\">
                    <td colspan=\"5\">";
                // line 59
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCampaign/Campaign/Tab/_details.html.twig", ["details" => ((CoreExtension::getAttribute($this->env, $this->source, $context["log"], "details", [], "any", true, true, false, 59)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["log"], "details", [], "any", false, false, false, 59), [])) : ([]))]);
                // line 60
                yield "</td>
                </tr>
                ";
            }
            // line 63
            yield "            ";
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
        unset($context['_seq'], $context['_key'], $context['log'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 64
        yield "            </tbody>
        </table>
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
        return "@MauticCampaign/Campaign/Tab/recent-activity-tabcontent.html.twig";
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
        return array (  187 => 64,  173 => 63,  168 => 60,  166 => 59,  159 => 57,  157 => 56,  152 => 54,  147 => 52,  143 => 51,  140 => 50,  133 => 46,  127 => 43,  124 => 42,  122 => 41,  116 => 38,  110 => 36,  107 => 35,  104 => 34,  101 => 33,  98 => 32,  95 => 31,  92 => 30,  75 => 29,  70 => 26,  68 => 22,  65 => 21,  63 => 17,  60 => 16,  58 => 12,  51 => 8,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Campaign/Tab/recent-activity-tabcontent.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Campaign/Tab/recent-activity-tabcontent.html.twig");
    }
}
