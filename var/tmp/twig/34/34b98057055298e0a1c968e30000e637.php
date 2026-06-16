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

/* @bundles/ChannelBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_b089c7480b171ed3cdba34d075c580f4 extends Template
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

namespace Mautic\\ChannelBundle\\EventListener;

use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_MESSAGE_CHANNEL = \x27message.channel\x27;

    public function __construct(
        private CompanyReportData \$companyReportData,
        private RouterInterface \$router,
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
        if (!\$event->checkContext([self::CONTEXT_MESSAGE_CHANNEL])) {
            return;
        }

        // message queue
        \$prefix  = \x27mq.\x27;
        \$columns = [
            \$prefix.\x27channel\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.channel\x27,
                \x27type\x27  => \x27html\x27,
            ],
            \$prefix.\x27channel_id\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.channel_id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27priority\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.priority\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27max_attempts\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.max_attempts\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27attempts\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.attempts\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27success\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.success\x27,
                \x27type\x27  => \x27boolean\x27,
            ],
            \$prefix.\x27status\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.status\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27last_attempt\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.last_attempt\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \$prefix.\x27date_sent\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.date_sent\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \$prefix.\x27scheduled_date\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.scheduled_date\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \$prefix.\x27date_published\x27 => [
                \x27label\x27 => \x27mautic.message.queue.report.date_published\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
        ];

        \$companyColumns = \$this->companyReportData->getCompanyData();

        \$columns = array_merge(
            \$columns,
            \$event->getLeadColumns(),
            \$companyColumns
        );

        \$event->addTable(
            self::CONTEXT_MESSAGE_CHANNEL,
            [
                \x27display_name\x27 => \x27mautic.message.queue\x27,
                \x27columns\x27      => \$columns,
            ]
        );
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::CONTEXT_MESSAGE_CHANNEL])) {
            return;
        }

        \$queryBuilder = \$event->getQueryBuilder();
        \$queryBuilder->from(MAUTIC_TABLE_PREFIX.\x27message_queue\x27, \x27mq\x27)
            ->leftJoin(\x27mq\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = mq.lead_id\x27);

        if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
            \$event->addCompanyLeftJoin(\$queryBuilder);
        }

        \$event->setQueryBuilder(\$queryBuilder);
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        \$data = \$event->getData();
        if (\$event->checkContext([self::CONTEXT_MESSAGE_CHANNEL])) {
            if (isset(\$data[0][\x27channel\x27]) && isset(\$data[0][\x27channel_id\x27])) {
                foreach (\$data as &\$row) {
                    \$href = \$this->router->generate(\x27mautic_\x27.\$row[\x27channel\x27].\x27_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$row[\x27channel_id\x27]]);
                    if (isset(\$row[\x27channel\x27])) {
                        \$row[\x27channel\x27] = \x27<a href=\"\x27.\$href.\x27\">\x27.\$row[\x27channel\x27].\x27</a>\x27;
                    }
                    unset(\$row);
                }
            }
        }

        \$event->setData(\$data);
        unset(\$data);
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
        return "@bundles/ChannelBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/ChannelBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/ChannelBundle/EventListener/ReportSubscriber.php");
    }
}
