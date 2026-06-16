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

/* @bundles/CampaignBundle/Model/EventModel.php */
class __TwigTemplate_644eeb31b2eec42b793052a9377dc05d extends Template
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

namespace Mautic\\CampaignBundle\\Model;

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Event\\DeleteEvent;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Model\\FormModel;

/**
 * @extends FormModel<Event>
 */
class EventModel extends FormModel
{
    /**
     * @return \\Mautic\\CampaignBundle\\Entity\\EventRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Event::class);
    }

    /**
     * @return \\Mautic\\CampaignBundle\\Entity\\CampaignRepository
     */
    public function getCampaignRepository()
    {
        return \$this->em->getRepository(Campaign::class);
    }

    /**
     * @return LeadEventLogRepository
     */
    public function getLeadEventLogRepository()
    {
        return \$this->em->getRepository(LeadEventLog::class);
    }

    public function getPermissionBase(): string
    {
        return \x27campaign:campaigns\x27;
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Event
    {
        if (null === \$id) {
            return new Event();
        }

        return parent::getEntity(\$id);
    }

    /**
     * Deletes campaign events and sets their redirect targets.
     */
    public function deleteEvents(\$currentEvents, \$deletedEvents): void
    {
        \$deletedKeys = [];
        \$deletedData = [];

        foreach (\$deletedEvents as \$k => \$deleteInfo) {
            \$eventId       = \$deleteInfo[\x27id\x27];
            \$redirectEvent = \$deleteInfo[\x27redirectEvent\x27] ?? null;

            if (str_starts_with(\$eventId, \x27new\x27) || isset(\$currentEvents[\$eventId])) {
                unset(\$deletedEvents[\$k]);
                continue;
            }

            \$deletedKeys[] = \$eventId;
            \$deletedData[] = [
                \x27id\x27              => \$eventId,
                \x27redirectEvent\x27   => \$redirectEvent instanceof Event ? \$redirectEvent->getId() : \$redirectEvent,
            ];
        }

        if (\$deletedKeys) {
            \$this->getRepository()->nullEventRelationships(\$deletedKeys);
            \$this->getRepository()->setEventsAsDeletedWithRedirect(\$deletedData);
            \$this->dispatcher->dispatch(new DeleteEvent(\$deletedKeys), CampaignEvents::ON_EVENT_DELETE);
        }
    }

    public function deleteEventsByCampaignId(int \$campaignId): void
    {
        \$eventIds = \$this->getRepository()->getCampaignEventIds(\$campaignId);
        \$this->deleteEventsByEventIds(\$eventIds);
    }

    /**
     * @param string[] \$eventIds
     */
    public function deleteEventsByEventIds(array \$eventIds): void
    {
        \$deletedData = array_map(fn (\$id) => [\x27id\x27 => (int) \$id, \x27redirectEvent\x27 => null], \$eventIds);
        \$this->getRepository()->setEventsAsDeletedWithRedirect(\$deletedData);
        \$this->dispatcher->dispatch(new DeleteEvent(\$eventIds), CampaignEvents::ON_AFTER_EVENTS_DELETE);
    }

    /**
     * Get line chart data of campaign events.
     *
     * @param string \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string \$dateFormat
     * @param array  \$filter
     * @param bool   \$canViewOthers
     */
    public function getEventLineChartData(\$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$dateFormat = null, \$filter = [], \$canViewOthers = true): array
    {
        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$q     = \$query->prepareTimeDataQuery(\x27campaign_lead_event_log\x27, \x27date_triggered\x27, \$filter);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27c.id = t.campaign_id\x27)
                ->andWhere(\x27c.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$data = \$query->loadAndBuildTimeData(\$q);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.campaign.triggered.events\x27), \$data);

        return \$chart->render();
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
        return "@bundles/CampaignBundle/Model/EventModel.php";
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
        return new Source("", "@bundles/CampaignBundle/Model/EventModel.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Model/EventModel.php");
    }
}
