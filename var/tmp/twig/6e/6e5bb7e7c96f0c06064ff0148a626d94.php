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

/* @bundles/LeadBundle/EventListener/SegmentLogReportSubscriber.php */
class __TwigTemplate_68255f09f3479609b2f511f8c5ac5ddc extends Template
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

class SegmentLogReportSubscriber implements EventSubscriberInterface
{
    public const SEGMENT_LOG = \x27segment.log\x27;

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
        if (!\$event->checkContext([self::SEGMENT_LOG])) {
            return;
        }

        \$columns = \$this->fieldsBuilder->getLeadFieldsColumns(\x27l.\x27);

        \$filters                        = \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27log_added.\x27);
        \$filters[\x27log_added.object_id\x27] = \$filters[\x27log_added.leadlist_id\x27];
        unset(\$filters[\x27log_added.leadlist_id\x27]);

        \$segmentColumns = [
            \x27log_added.object_id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.segment.id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27log_added.date_added\x27 => [
                \x27label\x27 => \x27mautic.lead.report.segment.date_added\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \x27log_removed.date_added\x27 => [
                \x27label\x27 => \x27mautic.lead.report.segment.date_removed\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
        ];

        \$data = [
            \x27display_name\x27 => \x27mautic.lead.report.segment.log\x27,
            \x27columns\x27      => array_merge(\$columns, \$segmentColumns),
            \x27filters\x27      => array_merge(\$segmentColumns, \$filters),
        ];
        \$event->addTable(self::SEGMENT_LOG, \$data, ReportSubscriber::GROUP_CONTACTS);

        unset(\$columns, \$filters, \$segmentColumns, \$data);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::SEGMENT_LOG])) {
            return;
        }

        \$qb = \$event->getQueryBuilder();
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_event_log\x27, \x27log_added\x27, \$this->generateLeftJoinCondition(\x27log_added\x27, \x27added\x27))
            ->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_event_log\x27, \x27log_removed\x27, \$this->generateLeftJoinCondition(\x27log_removed\x27, \x27removed\x27).\x27 AND log_removed.object_id = log_added.object_id \x27);

        \$qb->andWhere(
            \$qb->expr()->or(
                \$qb->expr()->isNotNull(\x27log_added.date_added\x27),
                \$qb->expr()->isNotNull(\x27log_removed.date_added\x27)
            )
        );

        \$dateFrom = \$event->getOptions()[\x27dateFrom\x27] ?? (new \\DateTime(\x27-30 days\x27));
        \$dateTo   = \$event->getOptions()[\x27dateTo\x27] ?? (new \\DateTime());

        \$qb->setParameter(\x27dateFrom\x27, \$dateFrom->format(\x27Y-m-d H:i:s\x27));
        \$qb->setParameter(\x27dateTo\x27, \$dateTo->format(\x27Y-m-d H:i:s\x27));

        if (!\$event->hasGroupBy()) {
            \$qb->groupBy(\x27l.id,log_added.object_id\x27);
        }

        if (\$event->hasColumn([\x27u.first_name\x27, \x27u.last_name\x27]) || \$event->hasFilter([\x27u.first_name\x27, \x27u.last_name\x27])) {
            \$qb->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \x27u.id = l.owner_id\x27);
        }
        if (\$event->hasColumn(\x27i.ip_address\x27) || \$event->hasFilter(\x27i.ip_address\x27)) {
            \$event->addLeadIpAddressLeftJoin(\$qb);
        }

        \$event->setQueryBuilder(\$qb);
    }

    /**
     * @param string \$alias
     * @param string \$action
     */
    private function generateLeftJoinCondition(\$alias, \$action): string
    {
        return \x27l.id = \x27.\$alias.\x27.lead_id  AND \x27.\$alias.\x27.bundle = \\\x27lead\\\x27 AND \x27.\$alias.\x27.object = \\\x27segment\\\x27  AND \x27.\$alias.\x27.`action` =\\\x27\x27.\$action.\x27\\\x27 AND \x27.\$alias.\x27.date_added BETWEEN :dateFrom AND :dateTo\x27;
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
        return "@bundles/LeadBundle/EventListener/SegmentLogReportSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/SegmentLogReportSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SegmentLogReportSubscriber.php");
    }
}
