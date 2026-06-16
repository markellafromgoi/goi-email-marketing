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

/* @bundles/LeadBundle/EventListener/ReportDNCSubscriber.php */
class __TwigTemplate_34af46bf8ba92cb9ec7aea0c48c82c4c extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\LeadBundle\\Helper\\DncFormatterHelper;
use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Report\\FieldsBuilder;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;

class ReportDNCSubscriber implements EventSubscriberInterface
{
    public const DNC = \x27contact.dnc\x27;

    public function __construct(
        private FieldsBuilder \$fieldsBuilder,
        private CompanyReportData \$companyReportData,
        private RouterInterface \$router,
        private ChannelListHelper \$channelListHelper,
        private DncFormatterHelper \$dncFormatter,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ReportEvents::REPORT_ON_BUILD    => [\x27onReportBuilder\x27, 0],
            ReportEvents::REPORT_ON_GENERATE => [\x27onReportGenerate\x27, 0],
            ReportEvents::REPORT_ON_DISPLAY  => [\x27onReportDisplay\x27, 0],
        ];
    }

    /**
     * Add available tables and columns to the report builder lookup.
     */
    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$event->checkContext([self::DNC])) {
            return;
        }

        \$columns            = \$this->fieldsBuilder->getLeadFieldsColumns(\x27l.\x27);
        \$companyColumns     = \$this->companyReportData->getCompanyData();
        \$leadFilters        = \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27s.\x27);

        \$dncColumns = [
            \x27dnc.reason\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dnc_reason\x27,
                \x27type\x27  => \x27select\x27,
                \x27list\x27  => \$this->dncFormatter->getDncReasons(),
            ],
            \x27dnc.comments\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dnc_comment\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27dnc.date_added\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dnc_date_added\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \x27dnc.channel\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dnc_channel\x27,
                \x27type\x27  => \x27html\x27,
            ],
            \x27dnc.channel_id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dnc_channel_id\x27,
                \x27type\x27  => \x27html\x27,
            ],
        ];

        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.dnc\x27,
            \x27columns\x27      => array_merge(\$columns, \$companyColumns, \$dncColumns),
            \x27filters\x27      => array_merge(\$columns, \$companyColumns, \$dncColumns, \$leadFilters),
        ];
        \$event->addTable(self::DNC, \$data, ReportSubscriber::GROUP_CONTACTS);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::DNC])) {
            return;
        }

        \$qb = \$event->getQueryBuilder();
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27);
        \$qb->leftJoin(\x27dnc\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = dnc.lead_id\x27);

        if (\$event->hasColumn([\x27u.first_name\x27, \x27u.last_name\x27]) || \$event->hasFilter([\x27u.first_name\x27, \x27u.last_name\x27])) {
            \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
        }

        if (\$event->hasColumn(\x27i.ip_address\x27) || \$event->hasFilter(\x27i.ip_address\x27)) {
            \$event->addLeadIpAddressLeftJoin(\$qb);
        }

        if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
            \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27companies_lead\x27, \x27l.id = companies_lead.lead_id\x27);
            \$qb->leftJoin(\x27companies_lead\x27, MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27comp\x27, \x27companies_lead.company_id = comp.id\x27);
        }

        if (\$event->hasFilter(\x27s.leadlist_id\x27)) {
            \$qb->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27s\x27, \x27s.lead_id = l.id AND s.manually_removed = 0\x27);
        }

        \$event->setQueryBuilder(\$qb);
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        if (!\$event->checkContext([self::DNC])) {
            return;
        }

        \$data = \$event->getData();

        if (isset(\$data[0][\x27reason\x27]) || isset(\$data[0][\x27channel\x27]) || isset(\$data[0][\x27channel_id\x27])) {
            foreach (\$data as &\$row) {
                if (isset(\$row[\x27reason\x27])) {
                    \$row[\x27reason\x27] = \$this->dncFormatter->getDncReasonLabel(\$row[\x27reason\x27]);
                }

                if (isset(\$row[\x27channel\x27]) && isset(\$row[\x27channel_id\x27])) {
                    \$href              = \$this->router->generate(\x27mautic_\x27.\$row[\x27channel\x27].\x27_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$row[\x27channel_id\x27]]);
                    \$row[\x27channel\x27]    = \x27<a href=\"\x27.\$href.\x27\" data-toggle=\"ajax\">\x27.\$this->channelListHelper->getChannelLabel(\$row[\x27channel\x27]).\x27</a>\x27;
                    \$row[\x27channel_id\x27] = \x27<a href=\"\x27.\$href.\x27\" data-toggle=\"ajax\">\x27.\$row[\x27channel_id\x27].\x27</a>\x27;
                }
                if (isset(\$row[\x27channel\x27])) {
                    \$row[\x27channel\x27] = \$this->channelListHelper->getChannelLabel(\$row[\x27channel\x27]);
                }
            }

            \$event->setData(\$data);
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
        return "@bundles/LeadBundle/EventListener/ReportDNCSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ReportDNCSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ReportDNCSubscriber.php");
    }
}
