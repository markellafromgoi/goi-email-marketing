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

/* @bundles/LeadBundle/Services/ContactSegmentFilterDictionary.php */
class __TwigTemplate_9c673909387d18766edf1f61316780b8 extends Template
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
        yield "<?php

namespace Mautic\\LeadBundle\\Services;

use Mautic\\LeadBundle\\Event\\SegmentDictionaryGenerationEvent;
use Mautic\\LeadBundle\\Exception\\FilterNotFoundException;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\BaseFilterQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\ChannelClickQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\DoNotContactFilterQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\ForeignFuncFilterQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\ForeignValueFilterQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\IntegrationCampaignFilterQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\SessionsFilterQueryBuilder;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class ContactSegmentFilterDictionary
{
    /**
     * @var mixed[]
     */
    private \$filters = [];

    public function __construct(
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    /**
     * @return mixed[]
     */
    public function getFilters()
    {
        if (empty(\$this->filters)) {
            \$this->setDefaultFilters();
            \$this->fetchFiltersFromSubscribers();
        }

        return \$this->filters;
    }

    /**
     * @param string \$filterKey
     *
     * @return mixed[]
     *
     * @throws FilterNotFoundException
     */
    public function getFilter(\$filterKey)
    {
        if (array_key_exists(\$filterKey, \$this->getFilters())) {
            return \$this->filters[\$filterKey];
        }

        throw new FilterNotFoundException(\"Filter \x27{\$filterKey}\x27 does not exist\");
    }

    /**
     * @param string \$filterKey
     * @param string \$property
     *
     * @return string|int
     *
     * @throws FilterNotFoundException
     */
    public function getFilterProperty(\$filterKey, \$property)
    {
        \$filter = \$this->getFilter(\$filterKey);

        if (array_key_exists(\$property, \$filter)) {
            return \$filter[\$property];
        }

        throw new FilterNotFoundException(\"Filter \x27{\$filterKey}\x27 does not have property \x27{\$property}\x27 exist\");
    }

    private function setDefaultFilters(): void
    {
        \$this->filters[\x27lead_email_read_count\x27]         = [
            \x27type\x27                => ForeignFuncFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27       => \x27email_stats\x27,
            \x27foreign_table_field\x27 => \x27lead_id\x27,
            \x27table\x27               => \x27leads\x27,
            \x27table_field\x27         => \x27id\x27,
            \x27func\x27                => \x27sum\x27,
            \x27field\x27               => \x27open_count\x27,
            \x27null_value\x27          => 0,
        ];
        \$this->filters[\x27lead_email_received\x27]           = [
            \x27type\x27                => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table_field\x27 => \x27lead_id\x27,
            \x27foreign_table\x27       => \x27email_stats\x27,
            \x27field\x27               => \x27email_id\x27,
            \x27where\x27               => \x27email_stats.is_read = 1\x27,
        ];
        \$this->filters[\x27hit_url_count\x27]                 = [
            \x27type\x27                => ForeignFuncFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27       => \x27page_hits\x27,
            \x27foreign_table_field\x27 => \x27lead_id\x27,
            \x27table\x27               => \x27leads\x27,
            \x27table_field\x27         => \x27id\x27,
            \x27func\x27                => \x27count\x27,
            \x27field\x27               => \x27id\x27,
        ];
        \$this->filters[\x27lead_email_read_date\x27]          = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27email_stats\x27,
            \x27field\x27         => \x27date_read\x27,
        ];
        \$this->filters[\x27lead_email_sent_date\x27]          = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27email_stats\x27,
            \x27field\x27         => \x27date_sent\x27,
        ];
        \$this->filters[\x27hit_url_date\x27]                  = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
            \x27field\x27         => \x27date_hit\x27,
        ];
        \$this->filters[\x27dnc_bounced\x27]                   = [
            \x27type\x27 => DoNotContactFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27dnc_bounced_sms\x27]               = [
            \x27type\x27 => DoNotContactFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27dnc_unsubscribed\x27]              = [
            \x27type\x27 => DoNotContactFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27dnc_manual_email\x27]     = [
            \x27type\x27 => DoNotContactFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27dnc_unsubscribed_sms\x27]          = [
            \x27type\x27 => DoNotContactFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27dnc_manual_sms\x27]     = [
            \x27type\x27 => DoNotContactFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27leadlist\x27]                      = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_lists_leads\x27,
            \x27field\x27         => \x27leadlist_id\x27,
            \x27where\x27         => \x27lead_lists_leads.manually_removed = 0\x27,
        ];
        \$this->filters[\x27globalcategory\x27]                = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_categories\x27,
            \x27field\x27         => \x27category_id\x27,
        ];
        \$this->filters[\x27tags\x27]                          = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_tags_xref\x27,
            \x27field\x27         => \x27tag_id\x27,
        ];
        \$this->filters[\x27lead_email_sent\x27]               = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27email_stats\x27,
            \x27field\x27         => \x27email_id\x27,
        ];
        \$this->filters[\x27device_type\x27]                   = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_devices\x27,
            \x27field\x27         => \x27device\x27,
        ];
        \$this->filters[\x27device_brand\x27]                  = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_devices\x27,
            \x27field\x27         => \x27device_brand\x27,
        ];
        \$this->filters[\x27device_os\x27]                     = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_devices\x27,
            \x27field\x27         => \x27device_os_name\x27,
        ];
        \$this->filters[\x27device_model\x27]                  = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_devices\x27,
            \x27field\x27         => \x27device_model\x27,
        ];
        \$this->filters[\x27stage\x27]                         = [
            \x27type\x27          => BaseFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27leads\x27,
            \x27field\x27         => \x27stage_id\x27,
        ];
        \$this->filters[\x27notification\x27]                  = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27push_ids\x27,
            \x27field\x27         => \x27id\x27,
        ];
        \$this->filters[\x27page_id\x27]                       = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
            \x27foreign_field\x27 => \x27page_id\x27,
        ];
        \$this->filters[\x27redirect_id\x27]                   = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
            \x27foreign_field\x27 => \x27redirect_id\x27,
        ];
        \$this->filters[\x27source\x27]                        = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
            \x27foreign_field\x27 => \x27source\x27,
        ];
        \$this->filters[\x27hit_url\x27]                       = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
            \x27field\x27         => \x27url\x27,
        ];
        \$this->filters[\x27referer\x27]                       = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
        ];
        \$this->filters[\x27source_id\x27]                     = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
        ];
        \$this->filters[\x27url_title\x27]                     = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27page_hits\x27,
        ];
        \$this->filters[\x27email_id\x27] = [ // kept as email_id for BC
            \x27type\x27 => ChannelClickQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27email_clicked_link_date\x27] = [
            \x27type\x27 => ChannelClickQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27sms_clicked_link\x27] = [
            \x27type\x27  => ChannelClickQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27sms_clicked_link_date\x27] = [
            \x27type\x27  => ChannelClickQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27sessions\x27]              = [
            \x27type\x27 => SessionsFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27integration_campaigns\x27] = [
            \x27type\x27 => IntegrationCampaignFilterQueryBuilder::getServiceId(),
        ];
        \$this->filters[\x27utm_campaign\x27]          = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_utmtags\x27,
        ];
        \$this->filters[\x27utm_content\x27]           = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_utmtags\x27,
        ];
        \$this->filters[\x27utm_medium\x27]            = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_utmtags\x27,
        ];
        \$this->filters[\x27utm_source\x27]            = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_utmtags\x27,
        ];
        \$this->filters[\x27utm_term\x27]              = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27lead_utmtags\x27,
        ];
        \$this->filters[\x27campaign\x27]              = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27campaign_leads\x27,
            \x27field\x27         => \x27campaign_id\x27,
            \x27where\x27         => \x27campaign_leads.manually_removed = 0\x27,
        ];
        \$this->filters[\x27lead_asset_download\x27]   = [
            \x27type\x27          => ForeignValueFilterQueryBuilder::getServiceId(),
            \x27foreign_table\x27 => \x27asset_downloads\x27,
            \x27field\x27         => \x27asset_id\x27,
        ];
    }

    /**
     * Other bundles can add more filters by subscribing to this event.
     */
    private function fetchFiltersFromSubscribers(): void
    {
        if (\$this->dispatcher->hasListeners(LeadEvents::SEGMENT_DICTIONARY_ON_GENERATE)) {
            \$event = new SegmentDictionaryGenerationEvent(\$this->filters);
            \$this->dispatcher->dispatch(\$event, LeadEvents::SEGMENT_DICTIONARY_ON_GENERATE);
            \$this->filters = \$event->getTranslations();
        }
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/Services/ContactSegmentFilterDictionary.php";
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
        return new Source("", "@bundles/LeadBundle/Services/ContactSegmentFilterDictionary.php", "/var/www/html/mautic/app/bundles/LeadBundle/Services/ContactSegmentFilterDictionary.php");
    }
}
