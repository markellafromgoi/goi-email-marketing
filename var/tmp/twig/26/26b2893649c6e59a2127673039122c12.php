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

/* @bundles/LeadBundle/EventListener/ReportUtmTagSubscriber.php */
class __TwigTemplate_07be0b4a52151a90f08091294a0d444b extends Template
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

use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Report\\FieldsBuilder;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportUtmTagSubscriber implements EventSubscriberInterface
{
    public const UTM_TAG = \x27lead.utmTag\x27;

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
        ];
    }

    /**
     * Add available tables and columns to the report builder lookup.
     */
    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$event->checkContext([self::UTM_TAG])) {
            return;
        }

        \$columns           = \$this->fieldsBuilder->getLeadFieldsColumns(\x27l.\x27);
        \$companyColumns    = \$this->companyReportData->getCompanyData();
        \$leadFilter        = \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27s.\x27);

        \$utmTagColumns = [
            \x27utm.utm_campaign\x27 => [
                \x27label\x27 => \x27mautic.lead.report.utm.campaign\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27utm.utm_content\x27 => [
                \x27label\x27 => \x27mautic.lead.report.utm.content\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27utm.utm_medium\x27 => [
                \x27label\x27 => \x27mautic.lead.report.utm.medium\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27utm.utm_source\x27 => [
                \x27label\x27 => \x27mautic.lead.report.utm.source\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27utm.utm_term\x27 => [
                \x27label\x27 => \x27mautic.lead.report.utm.term\x27,
                \x27type\x27  => \x27text\x27,
            ],
        ];

        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.utm.utm_tag\x27,
            \x27columns\x27      => array_merge(\$columns, \$companyColumns, \$utmTagColumns),
            \x27filters\x27      => array_merge(\$columns, \$companyColumns, \$utmTagColumns, \$leadFilter),
        ];
        \$event->addTable(self::UTM_TAG, \$data, ReportSubscriber::GROUP_CONTACTS);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::UTM_TAG])) {
            return;
        }

        \$qb = \$event->getQueryBuilder();
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27lead_utmtags\x27, \x27utm\x27)
            ->leftJoin(\x27utm\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = utm.lead_id\x27);

        if (\$event->usesColumn([\x27u.first_name\x27, \x27u.last_name\x27])) {
            \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
        }

        if (\$event->usesColumn(\x27i.ip_address\x27)) {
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
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/EventListener/ReportUtmTagSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ReportUtmTagSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ReportUtmTagSubscriber.php");
    }
}
