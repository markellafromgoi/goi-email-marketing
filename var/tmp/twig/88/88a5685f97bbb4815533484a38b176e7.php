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

/* @bundles/LeadBundle/EventListener/ReportDevicesSubscriber.php */
class __TwigTemplate_a29d687b23bcfea4dbf5f4d4d323e15c extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Report\\FieldsBuilder;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportDevicesSubscriber implements EventSubscriberInterface
{
    public const DEVICES = \x27contact.devices\x27;

    public function __construct(
        private FieldsBuilder \$fieldsBuilder,
        private CompanyReportData \$companyReportData,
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
        if (!\$event->checkContext([self::DEVICES])) {
            return;
        }

        \$columns        = \$this->fieldsBuilder->getLeadFieldsColumns(\x27l.\x27);
        \$companyColumns = \$this->companyReportData->getCompanyData();
        \$filters        = \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27s.\x27);

        \$devicesColumns = [
            \x27dev.date_added\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_date_added\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \x27dev.client_info\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_client_info\x27,
                \x27type\x27  => \x27html\x27,
            ],
            \x27dev.device\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_device\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27dev.device_os_name\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_device_os_name\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27dev.device_os_version\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_device_os_version\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27dev.device_os_platform\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_device_os_platform\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27dev.device_brand\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_device_brand\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27dev.device_model\x27 => [
                \x27label\x27 => \x27mautic.lead.report.dev_device_model\x27,
                \x27type\x27  => \x27text\x27,
            ],
        ];

        \$devicesFilters = \$devicesColumns;
        unset(\$devicesFilters[\x27dev.client_info\x27]);

        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.devices\x27,
            \x27columns\x27      => array_merge(\$columns, \$companyColumns, \$devicesColumns),
            \x27filters\x27      => array_merge(\$filters, \$devicesFilters),
        ];
        \$event->addTable(self::DEVICES, \$data, ReportSubscriber::GROUP_CONTACTS);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::DEVICES])) {
            return;
        }

        \$qb = \$event->getQueryBuilder();
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27lead_devices\x27, \x27dev\x27);
        \$qb->leftJoin(\x27dev\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = dev.lead_id\x27);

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
        if (!\$event->checkContext([self::DEVICES])) {
            return;
        }

        \$data = \$event->getData();
        if (isset(\$data[0][\x27client_info\x27])) {
            foreach (\$data as &\$row) {
                \$clientInfo         = unserialize(\$row[\x27client_info\x27]);
                \$row[\x27client_info\x27] = (is_array(\$clientInfo) && isset(\$clientInfo[\x27name\x27])) ? \$clientInfo[\x27name\x27] : \x27\x27;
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
        return "@bundles/LeadBundle/EventListener/ReportDevicesSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ReportDevicesSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ReportDevicesSubscriber.php");
    }
}
