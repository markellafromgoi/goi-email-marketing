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

/* @MauticCampaign/Import/_import_error_block.html.twig */
class __TwigTemplate_4b56488f8eabbef90a1d7dc25ad68909 extends Template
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
        yield "<div class=\"justify-content-center\">
    <ul class=\"text-danger\">
        ";
        // line 4
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(((CoreExtension::getAttribute($this->env, $this->source, ($context["importSummary"] ?? null), "errors", [], "any", true, true, false, 4)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["importSummary"]) || array_key_exists("importSummary", $context) ? $context["importSummary"] : (function () { throw new RuntimeError('Variable "importSummary" does not exist.', 4, $this->source); })()), "errors", [], "any", false, false, false, 4), [])) : ([])));
        foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
            // line 5
            yield "            <li>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["error"], "html", null, true);
            yield "</li>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['error'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 7
        yield "
        ";
        // line 9
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(((array_key_exists("analyzeSummary", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["analyzeSummary"]) || array_key_exists("analyzeSummary", $context) ? $context["analyzeSummary"] : (function () { throw new RuntimeError('Variable "analyzeSummary" does not exist.', 9, $this->source); })()), [])) : ([])));
        foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
            // line 10
            yield "            ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["group"], "errors", [], "any", true, true, false, 10) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["group"], "errors", [], "any", false, true, false, 10), "messages", [], "any", true, true, false, 10))) {
                // line 11
                yield "                ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["group"], "errors", [], "any", false, false, false, 11), "messages", [], "any", false, false, false, 11));
                foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                    // line 12
                    yield "                    <li>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                    yield "</li>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 14
                yield "            ";
            }
            // line 15
            yield "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['group'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 16
        yield "    </ul>
</div>

<div class=\"justify-content-center gap-3 mt-md\">
    ";
        // line 20
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/confirm.html.twig", ["btnClass" => "btn btn-danger btn-nospin", "message" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.cancelmessage"), "confirmText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.cancelconfirm"), "confirmAction" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_import_action", ["objectAction" => "cancel"]), "iconClass" => "ri-delete-bin-line", "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.cancel")]);
        // line 27
        yield "
</div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCampaign/Import/_import_error_block.html.twig";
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
        return array (  102 => 27,  100 => 20,  94 => 16,  88 => 15,  85 => 14,  76 => 12,  71 => 11,  68 => 10,  63 => 9,  60 => 7,  51 => 5,  46 => 4,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Import/_import_error_block.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Import/_import_error_block.html.twig");
    }
}
