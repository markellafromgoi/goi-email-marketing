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

/* @bundles/CampaignBundle/Entity/EventRepository.php */
class __TwigTemplate_306cabf821cc279c68261f3de3333242 extends Template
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

namespace Mautic\\CampaignBundle\\Entity;

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\ORM\\Query\\Expr;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\EmailBundle\\Entity\\Email;

/**
 * @extends CommonRepository<Event>
 */
class EventRepository extends CommonRepository
{
    /**
     * Get a list of entities.
     *
     * @param mixed[] \$args
     *
     * @return \\Doctrine\\ORM\\Tools\\Pagination\\Paginator<object>|object[]|mixed[]
     */
    public function getEntities(array \$args = [])
    {
        \$select = \x27e\x27;
        \$q      = \$this
            ->createQueryBuilder(\x27e\x27)
            ->join(\x27e.campaign\x27, \x27c\x27);

        if (!empty(\$args[\x27campaign_id\x27])) {
            \$q->andWhere(
                \$q->expr()->eq(\x27IDENTITY(e.campaign)\x27, (int) \$args[\x27campaign_id\x27])
            );
        }

        if (empty(\$args[\x27ignore_children\x27])) {
            \$select .= \x27, ec, ep\x27;
            \$q->leftJoin(\x27e.children\x27, \x27ec\x27)
                ->leftJoin(\x27e.parent\x27, \x27ep\x27);
        }

        \$q->select(\$select);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @param int    \$contactId
     * @param string \$type
     *
     * @return array
     */
    public function getContactPendingEvents(\$contactId, \$type)
    {
        // Limit to events that hasn\x27t been executed or scheduled yet
        \$eventQb = \$this->getEntityManager()->createQueryBuilder();
        \$eventQb->select(\x27IDENTITY(log_event.event)\x27)
            ->from(LeadEventLog::class, \x27log_event\x27)
            ->where(
                \$eventQb->expr()->andX(
                    \$eventQb->expr()->eq(\x27log_event.event\x27, \x27e\x27),
                    \$eventQb->expr()->eq(\x27log_event.lead\x27, \x27l.lead\x27),
                    \$eventQb->expr()->eq(\x27log_event.rotation\x27, \x27l.rotation\x27)
                )
            );

        // Limit to events that has no parent or whose parent has already been executed
        \$parentQb = \$this->getEntityManager()->createQueryBuilder();
        \$parentQb->select(\x27parent_log_event.id\x27)
            ->from(LeadEventLog::class, \x27parent_log_event\x27)
            ->where(
                \$parentQb->expr()->eq(\x27parent_log_event.event\x27, \x27e.parent\x27),
                \$parentQb->expr()->eq(\x27parent_log_event.lead\x27, \x27l.lead\x27),
                \$parentQb->expr()->eq(\x27parent_log_event.rotation\x27, \x27l.rotation\x27),
                \$parentQb->expr()->eq(\x27parent_log_event.isScheduled\x27, 0)
            );

        \$q = \$this->createQueryBuilder(\x27e\x27, \x27e.id\x27);
        \$q->select(\x27e,c\x27)
            ->innerJoin(\x27e.campaign\x27, \x27c\x27)
            ->innerJoin(\x27c.leads\x27, \x27l\x27)
            ->where(
                \$q->expr()->andX(
                    \$q->expr()->eq(\x27c.isPublished\x27, 1),
                    \$q->expr()->orX(
                        \$q->expr()->isNull(\x27c.publishUp\x27),
                        \$q->expr()->lt(\x27c.publishUp\x27, \x27CURRENT_TIMESTAMP()\x27),
                    ),
                    \$q->expr()->orX(
                        \$q->expr()->isNull(\x27c.publishDown\x27),
                        \$q->expr()->gt(\x27c.publishDown\x27, \x27CURRENT_TIMESTAMP()\x27),
                    ),
                    \$q->expr()->isNull(\x27c.deleted\x27),
                    \$q->expr()->eq(\x27e.type\x27, \x27:type\x27),
                    \$q->expr()->eq(\x27IDENTITY(l.lead)\x27, \x27:contactId\x27),
                    \$q->expr()->eq(\x27l.manuallyRemoved\x27, 0),
                    \$q->expr()->notIn(\x27e.id\x27, \$eventQb->getDQL()),
                    \$q->expr()->orX(
                        \$q->expr()->isNull(\x27e.parent\x27),
                        \$q->expr()->exists(\$parentQb->getDQL())
                    )
                )
            )
            ->setParameter(\x27type\x27, \$type)
            ->setParameter(\x27contactId\x27, (int) \$contactId);

        return \$q->getQuery()->getResult();
    }

    /**
     * Get array of events by parent.
     *
     * @param int         \$parentId
     * @param string|null \$decisionPath
     * @param string|null \$eventType
     *
     * @return array
     */
    public function getEventsByParent(\$parentId, \$decisionPath = null, \$eventType = null)
    {
        \$q = \$this->getEntityManager()->createQueryBuilder();

        \$q->select(\x27e\x27)
            ->from(Event::class, \x27e\x27, \x27e.id\x27)
            ->where(
                \$q->expr()->eq(\x27IDENTITY(e.parent)\x27, (int) \$parentId)
            );

        if (null !== \$decisionPath) {
            \$q->andWhere(
                \$q->expr()->eq(\x27e.decisionPath\x27, \x27:decisionPath\x27)
            )
                ->setParameter(\x27decisionPath\x27, \$decisionPath);
        }

        if (null !== \$eventType) {
            \$q->andWhere(
                \$q->expr()->eq(\x27e.eventType\x27, \x27:eventType\x27)
            )
              ->setParameter(\x27eventType\x27, \$eventType);
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Fetch Email entities assigned to a campaign via email events.
     *
     * @return Email[]
     */
    public function getCampaignEmailEvents(int \$campaignId): array
    {
        \$qb = \$this->getEntityManager()->createQueryBuilder();

        return \$qb
            ->select(\x27DISTINCT em\x27)
            ->from(Event::class, \x27e\x27)
            ->innerJoin(
                Email::class,
                \x27em\x27,
                Expr\\Join::WITH,
                \$qb->expr()->eq(\x27em.id\x27, \x27e.channelId\x27)
            )
            ->where(
                \$qb->expr()->andX(
                    \$qb->expr()->eq(\x27e.campaign\x27, \x27:campaignId\x27),
                    \$qb->expr()->eq(\x27e.channel\x27, \x27:channel\x27),
                    \$qb->expr()->isNull(\x27e.deleted\x27)
                )
            )
            ->setParameter(\x27campaignId\x27, \$campaignId)
            ->setParameter(\x27channel\x27, Event::CHANNEL_EMAIL)
            ->getQuery()
            ->getResult();
    }

    /**
     * @param int  \$campaignId
     * @param bool \$ignoreDeleted
     *
     * @return array<int,mixed[]>
     */
    public function getCampaignEvents(\$campaignId, \$ignoreDeleted = true): array
    {
        \$q = \$this->getEntityManager()->createQueryBuilder();
        \$q->select(\x27e, IDENTITY(e.parent)\x27)
            ->from(Event::class, \x27e\x27, \x27e.id\x27)
            ->where(
                \$q->expr()->eq(\x27IDENTITY(e.campaign)\x27, (int) \$campaignId)
            )
            ->orderBy(\x27e.order\x27, Order::Ascending->value);

        if (\$ignoreDeleted) {
            \$q->andWhere(\$q->expr()->isNull(\x27e.deleted\x27));
        }

        \$results = \$q->getQuery()->getArrayResult();

        // Fix the parent ID
        \$events = [];
        foreach (\$results as \$id => \$r) {
            \$r[0][\x27parent_id\x27] = \$r[1];
            \$events[\$id]       = \$r[0];
        }
        unset(\$results);

        return \$events;
    }

    /**
     * @return string[]
     */
    public function getCampaignEventIds(int \$campaignId): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27e.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.Event::TABLE_NAME, \x27e\x27)
            ->where(\$q->expr()->eq(\x27e.campaign_id\x27, \$campaignId));

        return array_column(\$q->executeQuery()->fetchAllAssociative(), \x27id\x27);
    }

    /**
     * Get array of events with stats.
     *
     * @param array \$args
     *
     * @return array
     */
    public function getEvents(\$args = [])
    {
        \$q = \$this->createQueryBuilder(\x27e\x27)
            ->select(\x27e, ec, ep\x27)
            ->join(\x27e.campaign\x27, \x27c\x27)
            ->leftJoin(\x27e.children\x27, \x27ec\x27)
            ->leftJoin(\x27e.parent\x27, \x27ep\x27)
            ->orderBy(\x27e.order\x27);

        if (!empty(\$args[\x27campaigns\x27])) {
            \$q->andWhere(\$q->expr()->in(\x27e.campaign\x27, \x27:campaigns\x27))
                ->setParameter(\x27campaigns\x27, \$args[\x27campaigns\x27]);
        }

        if (isset(\$args[\x27positivePathOnly\x27])) {
            \$q->andWhere(
                \$q->expr()->orX(
                    \$q->expr()->neq(
                        \x27e.decisionPath\x27,
                        \$q->expr()->literal(\x27no\x27)
                    ),
                    \$q->expr()->isNull(\x27e.decisionPath\x27)
                )
            );
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Null event parents in preparation for deleI\x27lting a campaign.
     *
     * @param int \$campaignId
     */
    public function nullEventParents(\$campaignId): void
    {
        \$this->getEntityManager()->getConnection()->update(
            MAUTIC_TABLE_PREFIX.\x27campaign_events\x27,
            [\x27parent_id\x27   => null],
            [\x27campaign_id\x27 => (int) \$campaignId]
        );
    }

    /**
     * Null event parents in preparation for deleting events from a campaign.
     *
     * @param string[] \$events
     */
    public function nullEventRelationships(\$events): void
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->update(MAUTIC_TABLE_PREFIX.\x27campaign_events\x27)
            ->set(\x27parent_id\x27, \x27:null\x27)
            ->setParameter(\x27null\x27, null)
            ->where(
                \$qb->expr()->in(\x27parent_id\x27, \$events)
            )
            ->executeStatement();
    }

    /**
     * @param string[] \$eventIds
     */
    public function deleteEvents(array \$eventIds): void
    {
        \$qb = \$this->getEntityManager()->createQueryBuilder();
        \$qb->delete(Event::class, \x27e\x27)
            ->where(\$qb->expr()->in(\x27e.id\x27, \x27:event_ids\x27))
            ->setParameter(\x27event_ids\x27, \$eventIds, ArrayParameterType::INTEGER)
            ->getQuery()
            ->execute();
    }

    /**
     * Sets events as deleted and updates their redirect_event_id.
     * Also handles redirection chain updates for other events that point to the deleted events.
     *
     * @param array<int, array{id: int, redirectEvent: ?int}> \$eventData Array of event data
     */
    public function setEventsAsDeletedWithRedirect(array \$eventData): void
    {
        if (empty(\$eventData)) {
            return;
        }

        \$dateTime = (new \\DateTime())->format(DateTimeHelper::FORMAT_DB);
        \$conn     = \$this->getEntityManager()->getConnection();

        // First, get all events current state in one query
        \$eventIds = array_column(\$eventData, \x27id\x27);
        \$qbSelect = \$conn->createQueryBuilder();
        \$qbSelect->select(\x27id, deleted\x27)
            ->from(MAUTIC_TABLE_PREFIX.Event::TABLE_NAME)
            ->where(\$qbSelect->expr()->in(\x27id\x27, \x27:eventIds\x27))
            ->setParameter(\x27eventIds\x27, \$eventIds, ArrayParameterType::INTEGER);

        \$eventStates = [];
        foreach (\$qbSelect->executeQuery()->fetchAllAssociative() as \$row) {
            \$eventStates[\$row[\x27id\x27]] = \$row[\x27deleted\x27];
        }

        foreach (\$eventData as \$eventId => \$eventInfo) {
            \$eventId       = \$eventInfo[\x27id\x27];
            \$redirectEvent = \$eventInfo[\x27redirectEvent\x27] ?? null;

            if (!empty(\$eventStates[\$eventId])) {
                unset(\$eventData[\$eventId]);
                continue;
            }

            \$qb = \$conn->createQueryBuilder();
            \$qb->update(MAUTIC_TABLE_PREFIX.Event::TABLE_NAME)
                ->set(\x27deleted\x27, \x27:deleted\x27)
                ->setParameter(\x27deleted\x27, \$dateTime);

            if (null !== \$redirectEvent) {
                \$qb->set(\x27redirect_event_id\x27, \x27:redirectEvent\x27)
                   ->setParameter(\x27redirectEvent\x27, \$redirectEvent);
            }

            \$qb->where(\$qb->expr()->eq(\x27id\x27, \x27:eventId\x27))
               ->setParameter(\x27eventId\x27, \$eventId)
               ->executeStatement();
        }

        if (!empty(\$eventData)) {
            \$this->updateRedirectionChains(\$eventData);
        }
    }

    /**
     * Update redirection chains for other events that point to deleted events.
     * For each deleted event, find all events that redirect to it and update them
     * to redirect to the deleted event\x27s redirect target.
     *
     * @param array<int, array{id: int, redirectEvent: ?int}> \$eventData Array of event data
     */
    private function updateRedirectionChains(array \$eventData): void
    {
        \$conn = \$this->getEntityManager()->getConnection();

        foreach (\$eventData as \$eventInfo) {
            \$redirectTarget = \$eventInfo[\x27redirectEvent\x27] ?? null;

            \$updateQb = \$conn->createQueryBuilder();
            \$updateQb->update(MAUTIC_TABLE_PREFIX.Event::TABLE_NAME)
                ->set(\x27redirect_event_id\x27, \x27:newRedirectId\x27)
                ->where(\x27redirect_event_id = :deletedEventId\x27)
                ->setParameter(\x27newRedirectId\x27, \$redirectTarget)
                ->setParameter(\x27deletedEventId\x27, \$eventInfo[\x27id\x27]);
            \$updateQb->executeStatement();
        }
    }

    public function getTableAlias(): string
    {
        return \x27e\x27;
    }

    /**
     * For the API.
     *
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        return \$this->getStandardSearchCommands();
    }

    /**
     * Get an array of events that have been triggered by this lead.
     */
    public function getLeadTriggeredEvents(\$leadId): array
    {
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->select(\x27e, c, l\x27)
            ->from(Event::class, \x27e\x27)
            ->join(\x27e.campaign\x27, \x27c\x27)
            ->join(\x27e.log\x27, \x27l\x27);

        // make sure the published up and down dates are good
        \$q->where(\$q->expr()->eq(\x27IDENTITY(l.lead)\x27, (int) \$leadId));

        \$results = \$q->getQuery()->getArrayResult();

        \$return = [];
        foreach (\$results as \$r) {
            \$return[\$r[\x27id\x27]] = \$r;
        }

        return \$return;
    }

    /**
     * {@inheritdoc}
     *
     * For the API
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            [
                \$this->getTableAlias().\x27.name\x27,
            ]
        );
    }

    /**
     * {@inheritdoc}
     *
     * For the API
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardSearchCommandWhereClause(\$q, \$filter);
    }

    /**
     * Update the failed count using DBAL to avoid
     * race conditions and deadlocks.
     */
    public function incrementFailedCount(Event \$event): int
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27campaign_events\x27)
            ->set(\x27failed_count\x27, \x27failed_count + 1\x27)
            ->where(\$q->expr()->eq(\x27id\x27, \x27:id\x27))
            ->setParameter(\x27id\x27, \$event->getId());

        \$q->executeStatement();

        return \$this->getFailedCount(\$event);
    }

    /**
     * Update the failed count using DBAL to avoid
     * race conditions and deadlocks.
     */
    public function decreaseFailedCount(Event \$event): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27campaign_events\x27)
            ->set(\x27failed_count\x27, \x27failed_count - 1\x27)
            ->where(\$q->expr()->eq(\x27id\x27, \x27:id\x27))
            ->andWhere(\$q->expr()->gt(\x27failed_count\x27, 0))
            ->setParameter(\x27id\x27, \$event->getId());

        \$q->executeStatement();
    }

    /**
     * Get the up to date failed count
     * for the given Event.
     */
    public function getFailedCount(Event \$event): int
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27failed_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_events\x27)
            ->where(\$q->expr()->eq(\x27id\x27, \x27:id\x27))
            ->setParameter(\x27id\x27, \$event->getId());

        return (int) \$q->executeQuery()->fetchOne();
    }

    /**
     * Reset the failed_count\x27s for all events
     * within the given Campaign.
     */
    public function resetFailedCountsForEventsInCampaign(Campaign \$campaign): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27campaign_events\x27)
            ->set(\x27failed_count\x27, \x27:failedCount\x27)
            ->where(\$q->expr()->eq(\x27campaign_id\x27, \x27:campaignId\x27))
            ->setParameter(\x27failedCount\x27, 0)
            ->setParameter(\x27campaignId\x27, \$campaign->getId());

        \$q->executeStatement();
    }

    /**
     * Get the count of failed event for Lead/Event.
     */
    public function getFailedCountLeadEvent(int \$leadId, int \$eventId): int
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27count(le.id)\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27le\x27)
            ->innerJoin(\x27le\x27, MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_failed_log\x27, \x27fle\x27, \x27le.id = fle.log_id\x27)
            ->where(\x27le.lead_id = :leadId\x27)
            ->andWhere(\x27le.event_id = :eventId\x27)
            ->setParameters([\x27leadId\x27 => \$leadId, \x27eventId\x27 => \$eventId]);

        return (int) \$q->executeQuery()->fetchOne();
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
        return "@bundles/CampaignBundle/Entity/EventRepository.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/EventRepository.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/EventRepository.php");
    }
}
