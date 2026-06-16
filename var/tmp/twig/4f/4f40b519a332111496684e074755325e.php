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

/* @MauticCampaign/Campaign/event_delete_modal.html.twig */
class __TwigTemplate_7692b43cc36d9059ce59ee1629aaf697 extends Template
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
        yield "<div class=\"modal fade\" id=\"campaignEventDeleteModal\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"campaignEventDeleteModalLabel\">
    <div class=\"modal-dialog\" role=\"document\">
        <div class=\"modal-content\">
            <div class=\"modal-header\">
                <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-label=\"Close\"><span aria-hidden=\"true\">&times;</span></button>
                <h4 class=\"modal-title\" id=\"campaignEventDeleteModalLabel\">";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.delete"), "html", null, true);
        yield "</h4>
            </div>
            <div class=\"modal-body\">
                <form id=\"campaignEventDeleteForm\">
                    <div class=\"form-group\">
                        <label for=\"campaignEventDeleteRedirect\" id=\"campaignEventDeleteRedirectLabel\">";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.delete.redirect_description"), "html", null, true);
        yield "</label>
                        <select class=\"form-control required\" id=\"campaignEventDeleteRedirect\">
                            <option value=\"\">";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.delete.do_not_redirect"), "html", null, true);
        yield "</option>
                        </select>
                    </div>
                    <input type=\"hidden\" id=\"campaignEventDeleteUrl\" value=\"\">
                    <input type=\"hidden\" id=\"campaignEventDeleteTarget\" value=\"\">
                    <input type=\"hidden\" id=\"campaignEventDeleteCampaignId\" value=\"\">

                    <div id=\"campaignEventDeleteWarning\" class=\"alert alert-warning mt-2\" style=\"display: none; margin-top: 15px;\">
                        <span class=\"warning-message\"></span><br/><br/>
                        <button type=\"button\" class=\"btn btn-danger btn-sm\" id=\"campaignEventDeleteFinalConfirm\">";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.form.confirm"), "html", null, true);
        yield "</button>
                        <button type=\"button\" class=\"btn btn-default btn-sm\" id=\"campaignEventDeleteCancel\">";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.form.cancel"), "html", null, true);
        yield "</button>
                    </div>
                </form>
            </div>
            <div class=\"modal-footer\">
                <button type=\"button\" class=\"btn btn-default\" data-dismiss=\"modal\">";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.form.cancel"), "html", null, true);
        yield "</button>
                <button type=\"button\" class=\"btn btn-danger\" id=\"campaignEventDeleteConfirm\">";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.event.delete.redirect_event"), "html", null, true);
        yield "</button>
            </div>
        </div>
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
        return "@MauticCampaign/Campaign/event_delete_modal.html.twig";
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
        return array (  90 => 29,  86 => 28,  78 => 23,  74 => 22,  62 => 13,  57 => 11,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Campaign/event_delete_modal.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Campaign/event_delete_modal.html.twig");
    }
}
