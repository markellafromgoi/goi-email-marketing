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

/* @bundles/CampaignBundle/Translations/en_US/flashes.ini */
class __TwigTemplate_15ff64a653604cf4885ccae8b3caf5ee extends Template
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
        yield "mautic.campaign.error.contact_not_in_campaign=\"The contact %contact% is not in the campaign %campaign%.\"
mautic.campaign.error.event_already_executed=\"The event %event% in the campaign %campaign% has already been executed at %dateTriggered% for the contact %contact%.\"
mautic.campaign.error.event_must_be_scheduled=\"The event %event% in the campaign %campaign% must be scheduled or marked as complete as the contact %contact% does not have a log entry yet.\"
mautic.campaign.error.edit_events.request_invalid=\"contactId and/or eventId are misssing from this item\x27s parameters.\"
mautic.campaign.error.decision_cannot_be_scheduled=\"A decision type event cannot be scheduled. Event: %event%, campaign: %campaign%, contact: %contact%.\"
mautic.campaign.error.notfound=\"No campaign with an id of %id% was found!\"
mautic.campaign.notice.batch_deleted=\"%count% campaigns have been deleted!\"
mautic.campaign.notice.import.finished=\"\x27%name%\x27 (ID: %id%) has been successfully imported.\"
mautic.campaign.error.import.file.missing=\"File \x27%file%\x27 cannot be found in the filesystem. Please try again.\"
mautic.campaign.error.export.file_not_found=\"Export file could not be created: %path%\"
mautic.campaign.error.export.no_campaigns_selected=\"No campaigns found for export.\"
mautic.campaign.error.export.no_data=\"No data found for campaign export: %objectId%\"
mautic.campaign.notice.import.undo=\"The last import has been undone successfully.\"
mautic.campaign.notice.import.undo_no_data=\"No data found for import undo.\"
mautic.campaign.notice.import.canceled=\"Campaign import canceled successfully.\"
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/Translations/en_US/flashes.ini";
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
        return new Source("", "@bundles/CampaignBundle/Translations/en_US/flashes.ini", "/var/www/html/mautic/app/bundles/CampaignBundle/Translations/en_US/flashes.ini");
    }
}
