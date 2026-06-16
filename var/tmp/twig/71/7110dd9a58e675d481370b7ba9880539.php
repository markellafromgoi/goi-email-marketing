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

/* @bundles/CampaignBundle/Translations/en_US/javascript.ini */
class __TwigTemplate_3b231c0490da01caf2a8322aac0b3557 extends Template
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
        yield "mautic.campaign.event.delete.last_event=\"You cannot delete the last event in a campaign. Please create a new action or condition event and save the campaign first, then delete this event.\"
mautic.campaign.event.delete.select_redirect=\"You must select a redirect event before proceeding. This ensures contacts will continue through the campaign flow.\"
mautic.campaign.event.delete.confirmation=\"You are about to redirect contacts from this event to another event. This action cannot be undone.\"
mautic.campaign.event.delete.error=\"An error occurred while deleting the event.\"
mautic.campaign.event.delete.generic_error=\"An error occurred while processing your request.\"
mautic.campaign.event.delete.unable_delete_last=\"Unable to delete the last event in the campaign\"
mautic.campaign.event.delete.redirect_contacts=\"Redirect existing contacts scheduled for this event to another event:\"
mautic.campaign.event.delete.redirect_event=\"Redirect Event\"
mautic.campaign.event.delete=\"Delete\"
mautic.campaign.event.total_executions=\"Total Runs\"
mautic.campaign.event.unique_executions=\"Unique Runs\"
mautic.campaign.event.pending_executions=\"Queued\"
mautic.campaign.event.max_rotations=\"Max Rotations\"
mautic.campaign.event.negative_path_count=\"Condition Not Met\"
mautic.campaign.event.positive_path_count=\"Condition Met\"
mautic.campaign.event.first_execution_date=\"Started\"
mautic.campaign.event.last_execution_date=\"Last Run\"
mautic.campaign.event.not_executed=\"This event hasn\x27t run yet\"
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/Translations/en_US/javascript.ini";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CampaignBundle/Translations/en_US/javascript.ini", "/var/www/html/mautic/app/bundles/CampaignBundle/Translations/en_US/javascript.ini");
    }
}
