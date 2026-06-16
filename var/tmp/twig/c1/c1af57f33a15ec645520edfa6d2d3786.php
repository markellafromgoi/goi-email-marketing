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

/* @bundles/LeadBundle/EventListener/SegmentReportSubscriber.php */
class __TwigTemplate_7addc52642c290a2d0e8d5dd911c8ca5 extends Template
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

use Mautic\\LeadBundle\\Report\\FieldsBuilder;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class SegmentReportSubscriber implements EventSubscriberInterface
{
    public const SEGMENT_MEMBERSHIP = \x27segment.membership\x27;

    public function __construct(
        private FieldsBuilder \$fieldsBuilder,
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
        if (!\$event->checkContext([self::SEGMENT_MEMBERSHIP])) {
            return;
        }

        \$columns = \$this->fieldsBuilder->getLeadFieldsColumns(\x27l.\x27);

        \$filters = \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27lll.\x27);

        \$segmentColumns = [
            \x27lll.manually_removed\x27 => [
                \x27label\x27 => \x27mautic.lead.report.segment.manually_removed\x27,
                \x27type\x27  => \x27bool\x27,
            ],
            \x27lll.manually_added\x27 => [
                \x27label\x27 => \x27mautic.lead.report.segment.manually_added\x27,
                \x27type\x27  => \x27bool\x27,
            ],
        ];

        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.segment.membership\x27,
            \x27columns\x27      => array_merge(\$columns, \$segmentColumns, \$event->getStandardColumns(\x27s.\x27, [\x27publish_up\x27, \x27publish_down\x27])),
            \x27filters\x27      => \$filters,
        ];
        \$event->addTable(self::SEGMENT_MEMBERSHIP, \$data, ReportSubscriber::GROUP_CONTACTS);

        unset(\$columns, \$filters, \$segmentColumns, \$data);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::SEGMENT_MEMBERSHIP])) {
            return;
        }

        \$qb = \$event->getQueryBuilder();
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27lll\x27)
            ->leftJoin(\x27lll\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = lll.lead_id\x27)
            ->leftJoin(\x27lll\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27s\x27, \x27s.id = lll.leadlist_id\x27)
            ->andWhere(\x27lll.manually_removed = 0\x27);

        if (\$event->usesColumn([\x27u.first_name\x27, \x27u.last_name\x27])) {
            \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
        }

        if (\$event->usesColumn(\x27i.ip_address\x27)) {
            \$event->addLeadIpAddressLeftJoin(\$qb);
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
        return "@bundles/LeadBundle/EventListener/SegmentReportSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/SegmentReportSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SegmentReportSubscriber.php");
    }
}
