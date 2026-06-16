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

/* @bundles/LeadBundle/Translations/en_US/flashes.ini */
class __TwigTemplate_2a453e2f4345096f6178545a6a692b1d extends Template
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
        yield "mautic.company.notice.batch_deleted=\"{0} 0 companies deleted|{1} 1 company deleted|]1,Inf[ %count% company deleted\"
mautic.company.notice.merged=\"%secondary% merged into %primary%\"
mautic.company.error.notfound=\"Company not found.\"
mautic.email.batch_emails_affected=\"{0} 0 emails affected|{1} 1 email affected|]1,Inf[ %count% emails affected\"
mautic.lead.batch_leads_affected=\"{0} 0 contacts affected|{1} 1 contact affected|]1,Inf[ %count% contacts affected\"
mautic.lead.email.error.failed=\"Failed to send to %email%: %error%\"
mautic.lead.email.notice.sent=\"&quot;%subject%&quot; sent to %email%\"
mautic.lead.field.error.notfound=\"No field with an id of %id% was found!\"
mautic.lead.field.notice.batch_deleted=\"%count% fields have been deleted!\"
mautic.lead.lead.error.notfound=\"No contact with an id of %id% was found!\"
mautic.lead.lead.notice.addedtolists=\"<a href=\x27%url%\x27 data-toggle=\x27ajax\x27 data-menu-link=\x27mautic_contact_index\x27><strong>%name% (%id%)</strong></a> has been added to %list%.\"
mautic.lead.lead.notice.batch_deleted=\"%count% contacts have been deleted!\"
mautic.lead.lead.notice.merged=\"Contacts have been merged!\"
mautic.lead.lead.notice.removedfromlists=\"<a href=\x27%url%\x27 data-toggle=\x27ajax\x27 data-menu-link=\x27mautic_contact_index\x27><strong>%name% (%id%)</strong></a> has been removed from %list%.\"
mautic.lead.list.error.notfound=\"No segment with an id of %id% was found!\"
mautic.lead.list.error.cannot.delete=\"Segment cannot be deleted, it is required by %segments%.\"
mautic.lead.list.error.cannot.delete.batch=\"%segments% cannot be deleted, it is required by other segments.\"
mautic.lead.list.notice.batch_deleted=\"%count% segments have been deleted!\"
mautic.lead.list.frequency.rules.msg=\"No \"
mautic.lead.batch.import.created=\"Import process was successfully created. You will be notified when finished.\"
mautic.lead.batch.import.created.unpublished=\"The import process was successfully created. But it will not be processed as you do not have permission to publish.\"
mautic.import.file.missing=\"File \x27%file%\x27 cannot be found in the filesystem. Please try again.\"
mautic.lead.export.being.prepared=\"File is queued for processing. The file will be sent to your email address \x27%user_email%\x27. You can download the file from the link provided in the email.\"
mautic.lead.export.limit.exceeded=\"Export limit exceeded. You are trying to export %total% contacts, but the limit is set to %limit% contacts. Please refine your filter criteria to reduce the number of contacts.\"
mautic.lead.note.created=\"Note created successfully\"
mautic.lead.event.donotcontact_channel_contactable=\"Contact is now contactable on the %channel% channel.\"
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/Translations/en_US/flashes.ini";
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
        return new Source("", "@bundles/LeadBundle/Translations/en_US/flashes.ini", "/var/www/html/mautic/app/bundles/LeadBundle/Translations/en_US/flashes.ini");
    }
}
