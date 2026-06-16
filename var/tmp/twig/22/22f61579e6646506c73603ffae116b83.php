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

/* @MauticCampaign/Import/_import_buttons.html.twig */
class __TwigTemplate_675a328a57671a6bcb489a1cffd45c10 extends Template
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
        yield "<div class=\"pa-sm\">
    ";
        // line 2
        yield from $this->load("@MauticCore/Helper/button.html.twig", 2)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_index"), "variant" => "primary", "icon" => "ri-list-check-2", "label" => "mautic.campaign.campaigns"], ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_import_action", ["objectAction" => "new"]), "variant" => "secondary", "icon" => "ri-import-line", "label" => "mautic.campaign.campaign.reimport"]]]));
        // line 18
        yield "
    ";
        // line 19
        $context["hasOnlyNew"] = true;
        // line 20
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["importSummary"]) || array_key_exists("importSummary", $context) ? $context["importSummary"] : (function () { throw new RuntimeError('Variable "importSummary" does not exist.', 20, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
            // line 21
            yield "        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", true, true, false, 21) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", false, false, false, 21)))) {
                // line 22
                yield "            ";
                $context["hasOnlyNew"] = false;
                // line 23
                yield "        ";
            }
            // line 24
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['group'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 25
        yield "
    ";
        // line 26
        if ((($tmp = (isset($context["hasOnlyNew"]) || array_key_exists("hasOnlyNew", $context) ? $context["hasOnlyNew"] : (function () { throw new RuntimeError('Variable "hasOnlyNew" does not exist.', 26, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 27
            yield "        ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/confirm.html.twig", ["btnClass" => "btn btn-danger btn-nospin", "message" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.undoconfirm"), "confirmText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.undo"), "confirmAction" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_import_action", ["objectAction" => "undo"]), "iconClass" => "ri-delete-bin-line", "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.undo")]);
            // line 34
            yield "
    ";
        }
        // line 36
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCampaign/Import/_import_buttons.html.twig";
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
        return array (  84 => 36,  80 => 34,  77 => 27,  75 => 26,  72 => 25,  66 => 24,  63 => 23,  60 => 22,  57 => 21,  52 => 20,  50 => 19,  47 => 18,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Import/_import_buttons.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Import/_import_buttons.html.twig");
    }
}
