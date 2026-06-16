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

/* @bundles/CampaignBundle/Translations/en_US/validators.ini */
class __TwigTemplate_81d4fdaa5967b00c39c1c4e3e00875ec extends Template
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
        yield "mautic.campaign.form.events.notempty=\"At least one event is required. Use the Launch Campaign Builder button to add one.\"
mautic.campaign.form.sources.notempty=\"At least one contact source is required. Use the Launch Campaign Builder button to add one.\"
mautic.campaign.infiniteloop.immediate=\"Campaign cannot restart itself without a delay. Please add at least 30 minute delay.\"
mautic.campaign.infiniteloop.interval=\"Your delay is only %count% minutes. It must be at least 30 minutes.\"
mautic.campaign.form.events.orphan=\"One or more events are orphaned and must be linked to a node before proceeding. Please connect all orphan events to maintain a valid campaign flow.\"
mautic.config.peak_interaction_timer.best_default_hour.validation.range=\x27The end hour must be after the start hour.\x27
mautic.campaign.import.nofile=\"Please select a valid campaign import file.\"
mautic.campaign.import.incorrectfile=\"The uploaded file is not a valid campaign import file. Please upload a properly formatted campaign import file.\"
mautic.campaign.import.analyze.error=\"%data%\"
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/Translations/en_US/validators.ini";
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
        return new Source("", "@bundles/CampaignBundle/Translations/en_US/validators.ini", "/var/www/html/mautic/app/bundles/CampaignBundle/Translations/en_US/validators.ini");
    }
}
