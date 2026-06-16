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

/* @bundles/LeadBundle/Controller/LeadDetailsTrait.php */
class __TwigTemplate_76951ef9e1535c688d96469b546ee011 extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\CoreBundle\\Entity\\AuditLogRepository;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\HttpFoundation\\RequestStack;

trait LeadDetailsTrait
{
    private ?RequestStack \$requestStack = null;

    /**
     * @param int \$page
     */
    protected function getAllEngagements(array \$leads, ?array \$filters = null, ?array \$orderBy = null, \$page = 1, \$limit = 25): array
    {
        \$session = \$this->requestStack->getCurrentRequest()->getSession();

        if (null == \$filters) {
            \$filters = \$session->get(
                \x27mautic.plugin.timeline.filters\x27,
                [
                    \x27search\x27        => \x27\x27,
                    \x27includeEvents\x27 => [],
                    \x27excludeEvents\x27 => [],
                ]
            );
        }

        if (null == \$orderBy) {
            if (!\$session->has(\x27mautic.plugin.timeline.orderby\x27)) {
                \$session->set(\x27mautic.plugin.timeline.orderby\x27, \x27timestamp\x27);
                \$session->set(\x27mautic.plugin.timeline.orderbydir\x27, \x27DESC\x27);
            }

            \$orderBy = [
                \$session->get(\x27mautic.plugin.timeline.orderby\x27),
                \$session->get(\x27mautic.plugin.timeline.orderbydir\x27),
            ];
        }

        // prepare result object
        \$result = [
            \x27events\x27   => [],
            \x27filters\x27  => \$filters,
            \x27order\x27    => \$orderBy,
            \x27types\x27    => [],
            \x27total\x27    => 0,
            \x27page\x27     => \$page,
            \x27limit\x27    => \$limit,
            \x27maxPages\x27 => 0,
        ];

        // get events for each contact
        foreach (\$leads as \$lead) {
            //  if (!\$lead->getEmail()) continue; // discard contacts without email

            /** @var LeadModel \$model */
            \$model       = \$this->getModel(\x27lead\x27);
            \$engagements = \$model->getEngagements(\$lead, \$filters, \$orderBy, \$page, \$limit);
            \$events      = \$engagements[\x27events\x27];
            \$types       = \$engagements[\x27types\x27];

            // inject lead into events
            foreach (\$events as &\$event) {
                \$event[\x27leadId\x27]    = \$lead->getId();
                \$event[\x27leadEmail\x27] = \$lead->getEmail();
                \$event[\x27leadName\x27]  = \$lead->getName() ?: \$lead->getEmail();
            }

            \$result[\x27events\x27] = array_merge(\$result[\x27events\x27], \$events);
            \$result[\x27types\x27]  = array_merge(\$result[\x27types\x27], \$types);
            \$result[\x27total\x27] += \$engagements[\x27total\x27];
        }

        \$result[\x27maxPages\x27] = (\$limit <= 0) ? 1 : round(ceil(\$result[\x27total\x27] / \$limit));

        usort(\$result[\x27events\x27], [\$this, \x27cmp\x27]); // sort events by

        // now all events are merged, let\x27s limit to   \$limit
        array_splice(\$result[\x27events\x27], \$limit);

        \$result[\x27total\x27] = count(\$result[\x27events\x27]);

        return \$result;
    }

    /**
     * Makes sure that the event filter array is in the right format.
     *
     * @param mixed \$filters
     *
     * @return array
     *
     * @throws InvalidArgumentException if not an array
     */
    public function sanitizeEventFilter(\$filters)
    {
        if (!is_array(\$filters)) {
            throw new \\InvalidArgumentException(\x27filters parameter must be an array\x27);
        }

        if (!isset(\$filters[\x27search\x27])) {
            \$filters[\x27search\x27] = \x27\x27;
        }

        if (!isset(\$filters[\x27includeEvents\x27])) {
            \$filters[\x27includeEvents\x27] = [];
        }

        if (!isset(\$filters[\x27excludeEvents\x27])) {
            \$filters[\x27excludeEvents\x27] = [];
        }

        return \$filters;
    }

    private function cmp(\$a, \$b): int
    {
        return \$b[\x27timestamp\x27] <=> \$a[\x27timestamp\x27];
    }

    /**
     * Get a list of places for the lead based on IP location.
     */
    protected function getPlaces(Lead \$lead): array
    {
        // Get Places from IP addresses
        \$places = [];
        if (\$lead->getIpAddresses()->count() > 0) {
            foreach (\$lead->getIpAddresses() as \$ip) {
                if (\$details = \$ip->getIpDetails()) {
                    if (!empty(\$details[\x27latitude\x27]) && !empty(\$details[\x27longitude\x27])) {
                        \$name = \x27N/A\x27;
                        if (!empty(\$details[\x27city\x27])) {
                            \$name = \$details[\x27city\x27];
                        } elseif (!empty(\$details[\x27region\x27])) {
                            \$name = \$details[\x27region\x27];
                        }
                        \$place = [
                            \x27latLng\x27 => [\$details[\x27latitude\x27], \$details[\x27longitude\x27]],
                            \x27name\x27   => \$name,
                        ];
                        \$places[] = \$place;
                    }
                }
            }
        }

        return \$places;
    }

    /**
     * @return mixed[]
     */
    protected function getEngagementData(Lead \$lead, ?\\DateTime \$fromDate = null, ?\\DateTime \$toDate = null): array
    {
        \$translator = \$this->translator;

        if (null == \$fromDate) {
            \$fromDate = new \\DateTime(\x27first day of this month 00:00:00\x27);
            \$fromDate->modify(\x27-6 months\x27);
        }
        if (null == \$toDate) {
            \$toDate = new \\DateTime();
        }

        \$lineChart  = new LineChart(null, \$fromDate, \$toDate);
        \$chartQuery = new ChartQuery(\$this->doctrine->getConnection(), \$fromDate, \$toDate);

        /** @var LeadModel \$model */
        \$model       = \$this->getModel(\x27lead\x27);
        \$engagements = \$model->getEngagementCount(\$lead, \$fromDate, \$toDate, \x27m\x27, \$chartQuery);
        \$lineChart->setDataset(\$translator->trans(\x27mautic.lead.graph.line.all_engagements\x27), \$engagements[\x27byUnit\x27]);

        \$pointStats = \$chartQuery->fetchSumTimeData(\x27lead_points_change_log\x27, \x27date_added\x27, [\x27lead_id\x27 => \$lead->getId()], \x27delta\x27);
        \$lineChart->setDataset(\$translator->trans(\x27mautic.lead.graph.line.points\x27), \$pointStats);

        return \$lineChart->render();
    }

    /**
     * @return mixed[]
     */
    protected function getAuditlogs(Lead \$lead, ?array \$filters = null, ?array \$orderBy = null, int \$page = 1, int \$limit = 25): array
    {
        \$session = \$this->requestStack->getCurrentRequest()->getSession();

        if (null == \$filters) {
            \$filters = \$session->get(
                \x27mautic.lead.\x27.\$lead->getId().\x27.auditlog.filters\x27,
                [
                    \x27search\x27        => \x27\x27,
                    \x27includeEvents\x27 => [],
                    \x27excludeEvents\x27 => [],
                ]
            );
        }

        if (null == \$orderBy) {
            if (!\$session->has(\x27mautic.lead.\x27.\$lead->getId().\x27.auditlog.orderby\x27)) {
                \$session->set(\x27mautic.lead.\x27.\$lead->getId().\x27.auditlog.orderby\x27, \x27al.dateAdded\x27);
                \$session->set(\x27mautic.lead.\x27.\$lead->getId().\x27.auditlog.orderbydir\x27, \x27DESC\x27);
            }

            \$orderBy = [
                \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.auditlog.orderby\x27),
                \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.auditlog.orderbydir\x27),
            ];
        }

        // Audit Log
        /** @var AuditLogModel \$auditlogModel */
        \$auditlogModel = \$this->getModel(\x27core.auditlog\x27);
        /** @var AuditLogRepository \$repo */
        \$repo     = \$auditlogModel->getRepository();
        \$logCount = \$repo->getAuditLogsCount(\$lead, \$filters);
        \$logs     = \$repo->getAuditLogs(\$lead, \$filters, \$orderBy, \$page, \$limit);

        \$logEvents = array_map(fn (\$l): array => [
            \x27eventType\x27       => \$l[\x27action\x27],
            \x27userName\x27        => \$l[\x27userName\x27],
            \x27timestamp\x27       => \$l[\x27dateAdded\x27],
            \x27details\x27         => \$l[\x27details\x27],
            \x27contentTemplate\x27 => \x27@MauticLead/Auditlog/details.html.twig\x27,
        ], \$logs);

        \$types = [
            \x27delete\x27     => \$this->translator->trans(\x27mautic.lead.event.delete\x27),
            \x27create\x27     => \$this->translator->trans(\x27mautic.lead.event.create\x27),
            \x27identified\x27 => \$this->translator->trans(\x27mautic.lead.event.identified\x27),
            \x27ipadded\x27    => \$this->translator->trans(\x27mautic.lead.event.ipadded\x27),
            \x27merge\x27      => \$this->translator->trans(\x27mautic.lead.event.merge\x27),
            \x27update\x27     => \$this->translator->trans(\x27mautic.lead.event.update\x27),
        ];

        return [
            \x27events\x27   => \$logEvents,
            \x27filters\x27  => \$filters,
            \x27order\x27    => \$orderBy,
            \x27types\x27    => \$types,
            \x27total\x27    => \$logCount,
            \x27page\x27     => \$page,
            \x27limit\x27    => \$limit,
            \x27maxPages\x27 => ceil(\$logCount / \$limit),
        ];
    }

    /**
     * @param int \$page
     * @param int \$limit
     */
    protected function getEngagements(Lead \$lead, ?array \$filters = null, ?array \$orderBy = null, \$page = 1, \$limit = 25): array
    {
        \$session = \$this->requestStack->getCurrentRequest()->getSession();

        if (null == \$filters) {
            \$filters = \$session->get(
                \x27mautic.lead.\x27.\$lead->getId().\x27.timeline.filters\x27,
                [
                    \x27search\x27        => \x27\x27,
                    \x27includeEvents\x27 => [],
                    \x27excludeEvents\x27 => [],
                ]
            );
        }

        if (null == \$orderBy) {
            if (!\$session->has(\x27mautic.lead.\x27.\$lead->getId().\x27.timeline.orderby\x27)) {
                \$session->set(\x27mautic.lead.\x27.\$lead->getId().\x27.timeline.orderby\x27, \x27timestamp\x27);
                \$session->set(\x27mautic.lead.\x27.\$lead->getId().\x27.timeline.orderbydir\x27, \x27DESC\x27);
            }

            \$orderBy = [
                \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.timeline.orderby\x27),
                \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.timeline.orderbydir\x27),
            ];
        }
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);

        return \$model->getEngagements(\$lead, \$filters, \$orderBy, \$page, \$limit);
    }

    /**
     * Get an array with engagements and points of a contact.
     */
    protected function getStatsCount(Lead \$lead, ?\\DateTime \$fromDate = null, ?\\DateTime \$toDate = null): array
    {
        if (null == \$fromDate) {
            \$fromDate = new \\DateTime(\x27first day of this month 00:00:00\x27);
            \$fromDate->modify(\x27-6 months\x27);
        }
        if (null == \$toDate) {
            \$toDate = new \\DateTime();
        }

        /** @var LeadModel \$model */
        \$model       = \$this->getModel(\x27lead\x27);
        \$chartQuery  = new ChartQuery(\$this->doctrine->getConnection(), \$fromDate, \$toDate);

        \$engagements = \$model->getEngagementCount(\$lead, \$fromDate, \$toDate, \x27m\x27, \$chartQuery);
        \$pointStats  = \$chartQuery->fetchSumTimeData(\x27lead_points_change_log\x27, \x27date_added\x27, [\x27lead_id\x27 => \$lead->getId()], \x27delta\x27);

        return [
            \x27engagements\x27 => \$engagements,
            \x27points\x27      => \$pointStats,
        ];
    }

    /**
     * Get an array to create company\x27s engagements graph.
     *
     * @param array \$contacts
     */
    protected function getCompanyEngagementData(\$contacts): array
    {
        \$engagements = [0, 0, 0, 0, 0, 0];
        \$points      = [0, 0, 0, 0, 0, 0];
        foreach (\$contacts as \$contact) {
            /** @var LeadModel \$model */
            \$model = \$this->getModel(\x27lead.lead\x27);

            if (!isset(\$contact[\x27lead_id\x27])) {
                continue;
            }

            \$lead = \$model->getEntity(\$contact[\x27lead_id\x27]);

            if (!\$lead instanceof Lead) {
                continue;
            }
            \$model->getRepository()->refetchEntity(\$lead);
            \$engagementsData = \$this->getStatsCount(\$lead);

            \$engagements = array_map(fn (\$a, \$b) => \$a + \$b, \$engagementsData[\x27engagements\x27][\x27byUnit\x27], \$engagements);
            \$points      = array_map(fn (\$points_first_user, \$points_second_user) => \$points_first_user + \$points_second_user, \$engagementsData[\x27points\x27], \$points);
        }

        return [
            \x27engagements\x27 => \$engagements,
            \x27points\x27      => \$points,
        ];
    }

    /**
     * Get company graph for points and engagements.
     *
     * @return array<string, mixed>
     */
    protected function getCompanyEngagementsForGraph(\$contacts): array
    {
        \$graphData  = \$this->getCompanyEngagementData(\$contacts);
        \$translator = \$this->translator;

        \$fromDate = new \\DateTime(\x27first day of this month 00:00:00\x27);
        \$fromDate->modify(\x27-6 months\x27);

        \$toDate = new \\DateTime();

        \$lineChart  = new LineChart(null, \$fromDate, \$toDate);

        \$lineChart->setDataset(\$translator->trans(\x27mautic.lead.graph.line.all_engagements\x27), \$graphData[\x27engagements\x27]);

        \$lineChart->setDataset(\$translator->trans(\x27mautic.lead.graph.line.points\x27), \$graphData[\x27points\x27]);

        return \$lineChart->render();
    }

    protected function getScheduledCampaignEvents(Lead \$lead): array
    {
        // Upcoming events from Campaign Bundle
        /** @var \\Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository \$leadEventLogRepository */
        \$leadEventLogRepository = \$this->doctrine->getManager()->getRepository(\\Mautic\\CampaignBundle\\Entity\\LeadEventLog::class);

        return \$leadEventLogRepository->getUpcomingEvents(
            [
                \x27lead\x27      => \$lead,
                \x27eventType\x27 => [\x27action\x27, \x27condition\x27],
            ]
        );
    }

    #[\\Symfony\\Contracts\\Service\\Attribute\\Required]
    public function setRequestStackLeadDetailsTrait(?RequestStack \$requestStack): void
    {
        \$this->requestStack = \$requestStack;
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
        return "@bundles/LeadBundle/Controller/LeadDetailsTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/LeadDetailsTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/LeadDetailsTrait.php");
    }
}
