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

/* @bundles/PointBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_361b27a335b33c804802ab26bb5a7b2b extends Template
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

namespace Mautic\\PointBundle\\EventListener;

use Mautic\\LeadBundle\\Report\\FieldsBuilder;
use Mautic\\PointBundle\\Entity\\Group;
use Mautic\\PointBundle\\Entity\\GroupContactScore;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_GROUP_SCORE = \x27group.score\x27;

    public const GROUP_PREFIX        = \x27pl\x27;

    public const GROUP_SCORE_PREFIX  = \x27ls\x27;

    public const GROUP_COLUMNS = [
        self::GROUP_PREFIX.\x27.id\x27 => [
            \x27alias\x27 => \x27group_id\x27,
            \x27label\x27 => \x27mautic.point.report.group_id\x27,
            \x27type\x27  => \x27int\x27,
        ],
        self::GROUP_PREFIX.\x27.name\x27 => [
            \x27alias\x27 => \x27group_name\x27,
            \x27label\x27 => \x27mautic.point.report.group_name\x27,
            \x27type\x27  => \x27string\x27,
        ],
        self::GROUP_SCORE_PREFIX.\x27.score\x27 => [
            \x27alias\x27 => \x27group_score\x27,
            \x27label\x27 => \x27mautic.point.report.group_score\x27,
            \x27type\x27  => \x27int\x27,
        ],
    ];

    /**
     * @var string[]
     */
    private array \$reportContexts = [
        self::CONTEXT_GROUP_SCORE,
    ];

    public function __construct(
        private FieldsBuilder \$fieldsBuilder,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ReportEvents::REPORT_ON_BUILD          => [\x27onReportBuilder\x27, -10],
            ReportEvents::REPORT_ON_GENERATE       => [\x27onReportGenerate\x27, -10],
        ];
    }

    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$event->checkContext(\$this->reportContexts)) {
            return;
        }

        if (\$event->checkContext(self::CONTEXT_GROUP_SCORE)) {
            \$columns = array_merge(
                self::GROUP_COLUMNS,
                \$event->getLeadColumns()
            );
            \$filters = array_merge(
                \$columns,
                \$this->fieldsBuilder->getLeadFilter(\x27l.\x27, \x27s.\x27)
            );
            \$data = [
                \x27display_name\x27 => \x27mautic.point.group.report.table\x27,
                \x27columns\x27      => \$columns,
                \x27filters\x27      => \$filters,
            ];
            \$event->addTable(self::CONTEXT_GROUP_SCORE, \$data, \x27contacts\x27);
        }
    }

    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext(\$this->reportContexts)) {
            return;
        }

        \$qb = \$event->getQueryBuilder();

        if (\$event->checkContext(self::CONTEXT_GROUP_SCORE)) {
            \$qb->from(MAUTIC_TABLE_PREFIX.GroupContactScore::TABLE_NAME, self::GROUP_SCORE_PREFIX)
                ->leftJoin(self::GROUP_SCORE_PREFIX, MAUTIC_TABLE_PREFIX.Group::TABLE_NAME, self::GROUP_PREFIX, self::GROUP_SCORE_PREFIX.\x27.group_id = \x27.self::GROUP_PREFIX.\x27.id\x27)
                ->leftJoin(self::GROUP_SCORE_PREFIX, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, self::GROUP_SCORE_PREFIX.\x27.contact_id = l.id\x27);

            if (\$event->hasFilter(\x27s.leadlist_id\x27)) {
                \$qb->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27s\x27, \x27s.lead_id = l.id AND s.manually_removed = 0\x27);
            }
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
        return "@bundles/PointBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/PointBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/PointBundle/EventListener/ReportSubscriber.php");
    }
}
