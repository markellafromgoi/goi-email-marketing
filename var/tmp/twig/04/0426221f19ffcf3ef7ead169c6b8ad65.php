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

/* @bundles/CampaignBundle/Entity/LeadEventLogRepository.php */
class __TwigTemplate_5cb464a5162208ab60edb90240190483 extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Cache\\QueryCacheProfile;
use Doctrine\\DBAL\\Types\\Types;
use Mautic\\CampaignBundle\\DTO\\EventLogStatsDto;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<LeadEventLog>
 */
class LeadEventLogRepository extends CommonRepository
{
    use TimelineTrait;
    use ContactLimiterTrait;
    use ReplicaConnectionTrait;
    public const LOG_DELETE_BATCH_SIZE = 5000;

    public function getEntities(array \$args = [])
    {
        \$alias = \$this->getTableAlias();
        \$q     = \$this
            ->createQueryBuilder(\$alias)
            ->join(\$alias.\x27.ipAddress\x27, \x27i\x27);

        if (empty(\$args[\x27campaign_id\x27])) {
            \$q->join(\$alias.\x27.event\x27, \x27e\x27)
                ->join(\$alias.\x27.campaign\x27, \x27c\x27);
        } else {
            \$q->andWhere(
                \$q->expr()->eq(\x27IDENTITY(\x27.\$this->getTableAlias().\x27.campaign)\x27, (int) \$args[\x27campaign_id\x27])
            );
        }

        if (!empty(\$args[\x27contact_id\x27])) {
            \$q->andWhere(
                \$q->expr()->eq(\x27IDENTITY(\x27.\$this->getTableAlias().\x27.lead)\x27, (int) \$args[\x27contact_id\x27])
            );
        }

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    public function getTableAlias(): string
    {
        return \x27ll\x27;
    }

    /**
     * Get a lead\x27s page event log.
     *
     * @param int|null \$leadId
     *
     * @return array
     */
    public function getLeadLogs(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()
                      ->getConnection()
                      ->createQueryBuilder()
                      ->select(\x27ll.id as log_id,
                    ll.event_id,
                    ll.campaign_id,
                    ll.date_triggered as dateTriggered,
                    e.name AS event_name,
                    e.description AS event_description,
                    e.parent_id AS parent_id,
                    e.decision_path AS decision_path,
                    c.name AS campaign_name,
                    c.description AS campaign_description,
                    ll.metadata,
                    e.type,
                    ll.is_scheduled as isScheduled,
                    ll.trigger_date as triggerDate,
                    ll.channel,
                    ll.channel_id as channel_id,
                    ll.lead_id,
                    fl.reason as fail_reason,
                    e.deleted AS event_deleted_timestamp,
                    e.redirect_event_id,
                    ll.metadata\x27)
                        ->add(\x27from\x27, [
                            \x27table\x27 => MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27,
                            \x27alias\x27 => \x27ll\x27,
                            \x27hint\x27  => \x27USE INDEX (\x27.MAUTIC_TABLE_PREFIX.\x27campaign_date_triggered)\x27,
                        ], true)
                        ->join(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27e\x27, \x27ll.event_id = e.id\x27)
                        ->join(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27ll.campaign_id = c.id\x27)
                        ->leftJoin(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_failed_log\x27, \x27fl\x27, \x27fl.log_id = ll.id\x27)
                        ->andWhere(\x27e.event_type != :eventType\x27)
                        ->setParameter(\x27eventType\x27, \x27decision\x27);

        if (\$leadId) {
            \$query->where(\x27ll.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$leadId);
        }

        if (isset(\$options[\x27scheduledState\x27])) {
            if (\$options[\x27scheduledState\x27]) {
                // Include cancelled as well
                \$query->andWhere(
                    \$query->expr()->or(
                        \$query->expr()->eq(\x27ll.is_scheduled\x27, \x27:scheduled\x27),
                        \$query->expr()->and(
                            \$query->expr()->eq(\x27ll.is_scheduled\x27, 0),
                            \$query->expr()->isNull(\x27ll.date_triggered\x27)
                        )
                    )
                );
            } else {
                \$query->andWhere(
                    \$query->expr()->eq(\x27ll.is_scheduled\x27, \x27:scheduled\x27)
                );
            }
            \$query->setParameter(\x27scheduled\x27, \$options[\x27scheduledState\x27], \x27boolean\x27);
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->or(
                    \$query->expr()->like(\x27e.name\x27, \x27:search\x27),
                    \$query->expr()->like(\x27e.description\x27, \x27:search\x27),
                    \$query->expr()->like(\x27c.name\x27, \x27:search\x27),
                    \$query->expr()->like(\x27c.description\x27, \x27:search\x27)
                )
            )->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        return \$this->getTimelineResults(\$query, \$options, \x27e.name\x27, \x27ll.date_triggered\x27, [\x27metadata\x27], [\x27dateTriggered\x27, \x27triggerDate\x27], null, \x27ll.id\x27);
    }

    /**
     * Get a lead\x27s upcoming events.
     */
    public function getUpcomingEvents(?array \$options = null): array
    {
        \$leadIps = [];

        \$query = \$this->_em->getConnection()->createQueryBuilder();
        \$query->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27ll\x27)
            ->select(\x27ll.event_id,
                    ll.campaign_id,
                    ll.trigger_date,
                    ll.lead_id,
                    e.name AS event_name,
                    e.description AS event_description,
                    c.name AS campaign_name,
                    c.description AS campaign_description,
                    ll.metadata,
                    CONCAT(CONCAT(l.firstname, \\\x27 \\\x27), l.lastname) AS lead_name\x27)
            ->leftJoin(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27e\x27, \x27e.id = ll.event_id\x27)
            ->leftJoin(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27c.id = e.campaign_id\x27)
            ->leftJoin(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = ll.lead_id\x27)
            ->where(\$query->expr()->eq(\x27ll.is_scheduled\x27, 1))
            ->andWhere(\x27ll.trigger_date > NOW()\x27);

        if (isset(\$options[\x27lead\x27])) {
            /** @var \\Mautic\\CoreBundle\\Entity\\IpAddress \$ip */
            foreach (\$options[\x27lead\x27]->getIpAddresses() as \$ip) {
                \$leadIps[] = \$ip->getId();
            }

            \$query->andWhere(\x27ll.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$options[\x27lead\x27]->getId());
        }

        if (isset(\$options[\x27type\x27])) {
            \$query->andwhere(\x27e.type = :type\x27)
            ->setParameter(\x27type\x27, \$options[\x27type\x27]);
        }

        if (isset(\$options[\x27eventType\x27])) {
            if (is_array(\$options[\x27eventType\x27])) {
                \$query->andWhere(
                    \$query->expr()->in(\x27e.event_type\x27, array_map([\$query->expr(), \x27literal\x27], \$options[\x27eventType\x27]))
                );
            } else {
                \$query->andwhere(\x27e.event_type = :eventTypes\x27)
                    ->setParameter(\x27eventTypes\x27, \$options[\x27eventType\x27]);
            }
        }

        if (isset(\$options[\x27limit\x27])) {
            \$query->setMaxResults(\$options[\x27limit\x27]);
        } else {
            \$query->setMaxResults(10);
        }

        \$query->orderBy(\x27ll.trigger_date\x27);

        if (empty(\$options[\x27canViewOthers\x27]) && isset(\$this->currentUser)) {
            \$query->andWhere(\x27c.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->currentUser->getId());
        }

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param int  \$campaignId
     * @param bool \$excludeScheduled
     * @param bool \$excludeNegative
     * @param bool \$all
     *
     * @throws \\Doctrine\\DBAL\\Cache\\CacheException
     */
    public function getCampaignLogCounts(
        \$campaignId,
        \$excludeScheduled = false,
        \$excludeNegative = true,
        \$all = false,
        ?\\DateTimeInterface \$dateFrom = null,
        ?\\DateTimeInterface \$dateTo = null,
        ?int \$eventId = null,
    ): array {
        \$join = \$all ? \x27leftJoin\x27 : \x27innerJoin\x27;

        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27o\x27);
        \$q->\$join(
            \x27o\x27,
            MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27,
            \x27l\x27,
            \x27l.campaign_id = \x27.(int) \$campaignId.\x27 and o.lead_id = l.lead_id\x27
        );

        \$expr = \$q->expr()->and(
            \$q->expr()->eq(\x27o.campaign_id\x27, (int) \$campaignId)
        );

        if (\$eventId) {
            \$expr = \$expr->with(
                \$q->expr()->eq(\x27o.event_id\x27, \$eventId)
            );
        }

        \$groupBy = \x27o.event_id\x27;
        if (\$excludeNegative) {
            \$q->select(\x27o.event_id, count(o.lead_id) as lead_count\x27);
            \$expr = \$expr->with(
                \$q->expr()->or(
                    \$q->expr()->isNull(\x27o.non_action_path_taken\x27),
                    \$q->expr()->eq(\x27o.non_action_path_taken\x27, \x27:false\x27)
                )
            );
        } else {
            \$q->select(\x27o.event_id, count(o.lead_id) as lead_count, o.non_action_path_taken\x27);
            \$groupBy .= \x27, o.non_action_path_taken\x27;
        }

        if (\$excludeScheduled) {
            \$expr = \$expr->with(
                \$q->expr()->eq(\x27o.is_scheduled\x27, \x27:false\x27)
            );
        }

        // Exclude failed events
        \$failedSq = \$this->getReplicaConnection()->createQueryBuilder();
        \$failedSq->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_failed_log\x27, \x27fe\x27)
            ->where(
                \$failedSq->expr()->eq(\x27fe.log_id\x27, \x27o.id\x27)
            );
        if (\$dateFrom && \$dateTo) {
            \$failedSq->andWhere(\x27fe.date_added BETWEEN FROM_UNIXTIME(:dateFrom) AND FROM_UNIXTIME(:dateTo)\x27)
                ->setParameter(\x27dateFrom\x27, \$dateFrom->getTimestamp(), \\PDO::PARAM_INT)
                ->setParameter(\x27dateTo\x27, \$dateTo->getTimestamp(), \\PDO::PARAM_INT);
        }
        \$expr = \$expr->with(
            sprintf(\x27NOT EXISTS (%s)\x27, \$failedSq->getSQL())
        );

        \$q->where(\$expr)
          ->setParameter(\x27false\x27, false, \x27boolean\x27)
          ->groupBy(\$groupBy);

        if (\$dateFrom && \$dateTo) {
            \$q->andWhere(\x27o.date_triggered BETWEEN FROM_UNIXTIME(:dateFrom) AND FROM_UNIXTIME(:dateTo)\x27)
                ->setParameter(\x27dateFrom\x27, \$dateFrom->getTimestamp(), \\PDO::PARAM_INT)
                ->setParameter(\x27dateTo\x27, \$dateTo->getTimestamp(), \\PDO::PARAM_INT);
        }

        if (\$this->_em->getConnection()->getConfiguration()->getResultCache()) {
            \$results = \$this->_em->getConnection()->executeCacheQuery(
                \$q->getSQL(),
                \$q->getParameters(),
                \$q->getParameterTypes(),
                new QueryCacheProfile(600)
            )->fetchAllAssociative();
        } else {
            \$results = \$q->executeQuery()->fetchAllAssociative();
        }

        \$return = [];

        // group by event id
        foreach (\$results as \$l) {
            if (!\$excludeNegative) {
                if (!isset(\$return[\$l[\x27event_id\x27]])) {
                    \$return[\$l[\x27event_id\x27]] = [
                        0 => 0,
                        1 => 0,
                    ];
                }

                \$key                          = (int) \$l[\x27non_action_path_taken\x27] ? 0 : 1;
                \$return[\$l[\x27event_id\x27]][\$key] = (int) \$l[\x27lead_count\x27];
            } else {
                \$return[\$l[\x27event_id\x27]] = (int) \$l[\x27lead_count\x27];
            }
        }

        return \$return;
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        // First check to ensure the \$toLead doesn\x27t already exist
        \$results = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27cl.event_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27cl\x27)
            ->where(\x27cl.lead_id = \x27.\$toLeadId)
            ->executeQuery()
            ->fetchAllAssociative();
        \$exists = [];
        foreach (\$results as \$r) {
            \$exists[] = \$r[\x27event_id\x27];
        }

        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId);

        if (!empty(\$exists)) {
            \$q->andWhere(
                \$q->expr()->notIn(\x27event_id\x27, \$exists)
            )->executeStatement();

            // Delete remaining leads as the new lead already belongs
            \$this->_em->getConnection()->createQueryBuilder()
                ->delete(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27)
                ->where(\x27lead_id = \x27.(int) \$fromLeadId)
                ->executeStatement();
        } else {
            \$q->executeStatement();
        }
    }

    public function getChartQuery(\$options): array
    {
        \$chartQuery = new ChartQuery(\$this->getReplicaConnection(), \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);

        // Load points for selected period
        \$query = \$this->getReplicaConnection()->createQueryBuilder();
        \$query->select(\x27ll.id, ll.date_triggered\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27ll\x27)
            ->join(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27e\x27, \x27e.id = ll.event_id\x27);

        if (isset(\$options[\x27channel\x27])) {
            \$query->andWhere(\x27e.channel = \x27.\$query->expr()->literal(\$options[\x27channel\x27]));
        }

        if (isset(\$options[\x27channelId\x27])) {
            \$query->andWhere(\x27e.channel_id = \x27.(int) \$options[\x27channelId\x27]);
        }

        if (isset(\$options[\x27type\x27])) {
            \$query->andWhere(\x27e.type = \x27.\$query->expr()->literal(\$options[\x27type\x27]));
        }

        if (isset(\$options[\x27logChannel\x27])) {
            \$query->andWhere(\x27ll.channel = \x27.\$query->expr()->literal(\$options[\x27logChannel\x27]));
        }

        if (isset(\$options[\x27logChannelId\x27])) {
            \$query->andWhere(\x27ll.channel_id = \x27.(int) \$options[\x27logChannelId\x27]);
        }

        \$isScheduled = isset(\$options[\x27is_scheduled\x27]) ? 1 : 0;
        \$query->andWhere(\x27ll.is_scheduled = \x27.\$isScheduled);

        return \$chartQuery->fetchTimeData(\x27(\x27.\$query.\x27)\x27, \x27date_triggered\x27);
    }

    /**
     * @param int \$eventId
     *
     * @return ArrayCollection
     *
     * @throws \\Doctrine\\ORM\\Query\\QueryException
     */
    public function getScheduled(\$eventId, \\DateTime \$now, ContactLimiter \$limiter)
    {
        if (\$limiter->hasCampaignLimit() && 0 === \$limiter->getCampaignLimitRemaining()) {
            return new ArrayCollection();
        }

        \$this->getReplicaConnection(\$limiter);

        \$q = \$this->createQueryBuilder(\x27o\x27);

        \$q->select(\x27o, e, c\x27)
            ->indexBy(\x27o\x27, \x27o.id\x27)
            ->innerJoin(\x27o.event\x27, \x27e\x27)
            ->innerJoin(\x27e.campaign\x27, \x27c\x27)
            ->where(
                \$q->expr()->andX(
                    \$q->expr()->eq(\x27IDENTITY(o.event)\x27, \x27:eventId\x27),
                    \$q->expr()->eq(\x27o.isScheduled\x27, \x27:true\x27),
                    \$q->expr()->lte(\x27o.triggerDate\x27, \x27:now\x27),
                    \$q->expr()->eq(\x27c.isPublished\x27, 1)
                )
            )
            ->setParameter(\x27eventId\x27, (int) \$eventId)
            ->setParameter(\x27now\x27, \$now)
            ->setParameter(\x27true\x27, true, Types::BOOLEAN);

        \$this->updateOrmQueryFromContactLimiter(\x27o\x27, \$q, \$limiter);

        if (\$limiter->hasCampaignLimit() && \$limiter->getCampaignLimitRemaining() < \$limiter->getBatchLimit()) {
            \$q->setMaxResults(\$limiter->getCampaignLimitRemaining());
        }

        \$result = new ArrayCollection(\$q->getQuery()->getResult());

        if (\$limiter->hasCampaignLimit()) {
            \$limiter->reduceCampaignLimitRemaining(\$result->count());
        }

        return \$result;
    }

    /**
     * @throws \\Doctrine\\ORM\\Query\\QueryException
     */
    public function getScheduledByIds(array \$ids): ArrayCollection
    {
        \$this->getReplicaConnection();
        \$q = \$this->createQueryBuilder(\x27o\x27);

        \$q->select(\x27o, e, c\x27)
            ->indexBy(\x27o\x27, \x27o.id\x27)
            ->innerJoin(\x27o.event\x27, \x27e\x27)
            ->innerJoin(\x27e.campaign\x27, \x27c\x27)
            ->where(
                \$q->expr()->andX(
                    \$q->expr()->in(\x27o.id\x27, \$ids),
                    \$q->expr()->eq(\x27o.isScheduled\x27, 1),
                    \$q->expr()->eq(\x27c.isPublished\x27, 1),
                    \$q->expr()->isNull(\x27c.deleted\x27)
                )
            );

        return new ArrayCollection(\$q->getQuery()->getResult());
    }

    /**
     * @param int \$campaignId
     */
    public function getScheduledCounts(\$campaignId, \\DateTime \$date, ContactLimiter \$limiter): array
    {
        \$now = clone \$date;
        \$now->setTimezone(new \\DateTimeZone(\x27UTC\x27));

        \$q = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();

        \$expr = \$q->expr()->and(
            \$q->expr()->eq(\x27l.campaign_id\x27, \x27:campaignId\x27),
            \$q->expr()->eq(\x27l.is_scheduled\x27, \x27:true\x27),
            \$q->expr()->lte(\x27l.trigger_date\x27, \x27:now\x27),
            \$q->expr()->eq(\x27c.is_published\x27, 1)
        );

        \$this->updateQueryFromContactLimiter(\x27l\x27, \$q, \$limiter, true);

        \$results = \$q->select(\x27COUNT(*) as event_count, l.event_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27l\x27)
            ->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27l.campaign_id = c.id\x27)
            ->where(\$expr)
            ->setParameter(\x27campaignId\x27, (int) \$campaignId)
            ->setParameter(\x27now\x27, \$now->format(\x27Y-m-d H:i:s\x27))
            ->setParameter(\x27true\x27, true, \\PDO::PARAM_BOOL)
            ->groupBy(\x27l.event_id\x27)
            ->executeQuery()
            ->fetchAllAssociative();

        \$events = [];

        foreach (\$results as \$result) {
            \$events[\$result[\x27event_id\x27]] = (int) \$result[\x27event_count\x27];
        }

        return \$events;
    }

    public function getDatesExecuted(\$eventId, array \$contactIds): array
    {
        \$qb = \$this->getReplicaConnection()->createQueryBuilder();
        \$qb->select(\x27log.lead_id, log.date_triggered, log.is_scheduled\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27log.event_id\x27, \$eventId),
                    \$qb->expr()->in(\x27log.lead_id\x27, \$contactIds)
                )
            );

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        \$dates = [];
        foreach (\$results as \$result) {
            \$dates[\$result[\x27lead_id\x27]] = new \\DateTime(\$result[\x27date_triggered\x27], new \\DateTimeZone(\x27UTC\x27));
            if (1 === (int) \$result[\x27is_scheduled\x27]) {
                unset(\$dates[\$result[\x27lead_id\x27]]);
            }
        }

        return \$dates;
    }

    public function getOldestTriggeredDate(): ?\\DateTime
    {
        \$qb = \$this->getReplicaConnection()->createQueryBuilder();
        \$qb->select(\x27log.date_triggered\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27)
            ->orderBy(\x27log.date_triggered\x27, \x27ASC\x27)
            ->setMaxResults(1);

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        return isset(\$results[0][\x27date_triggered\x27]) ? new \\DateTime(\$results[0][\x27date_triggered\x27]) : null;
    }

    /**
     * @param int \$contactId
     * @param int \$campaignId
     * @param int \$rotation
     */
    public function hasBeenInCampaignRotation(\$contactId, \$campaignId, \$rotation): bool
    {
        \$qb = \$this->getReplicaConnection()->createQueryBuilder();
        \$qb->select(\x27log.rotation\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27log.lead_id\x27, \x27:contactId\x27),
                    \$qb->expr()->eq(\x27log.campaign_id\x27, \x27:campaignId\x27),
                    \$qb->expr()->in(\x27log.rotation\x27, \x27:rotation\x27)
                )
            )
            ->setParameter(\x27contactId\x27, (int) \$contactId)
            ->setParameter(\x27campaignId\x27, (int) \$campaignId)
            ->setParameter(\x27rotation\x27, (int) \$rotation)
            ->setMaxResults(1);

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        return !empty(\$results);
    }

    /**
     * @param string \$message
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function unscheduleEvents(Lead \$campaignMember, \$message): void
    {
        \$contactId  = \$campaignMember->getLead()->getId();
        \$campaignId = \$campaignMember->getCampaign()->getId();
        \$rotation   = \$campaignMember->getRotation();
        \$dateAdded  = (new \\DateTime(\x27now\x27, new \\DateTimeZone(\x27UTC\x27)))->format(\x27Y-m-d H:i:s\x27);
        // Insert entries into the failed log so it\x27s known why they were never executed
        \$prefix = MAUTIC_TABLE_PREFIX;
        \$sql    = <<<SQL
REPLACE INTO {\$prefix}campaign_lead_event_failed_log( `log_id`, `date_added`, `reason`)
SELECT id, :dateAdded as date_added, :message as reason from {\$prefix}campaign_lead_event_log
WHERE is_scheduled = 1 AND lead_id = :contactId AND campaign_id = :campaignId AND rotation = :rotation
SQL;

        \$connection = \$this->getEntityManager()->getConnection();
        \$stmt       = \$connection->prepare(\$sql);
        \$stmt->bindValue(\x27dateAdded\x27, \$dateAdded, \\PDO::PARAM_STR);
        \$stmt->bindValue(\x27message\x27, \$message, \\PDO::PARAM_STR);
        \$stmt->bindValue(\x27contactId\x27, \$contactId, \\PDO::PARAM_INT);
        \$stmt->bindValue(\x27campaignId\x27, \$campaignId, \\PDO::PARAM_INT);
        \$stmt->bindValue(\x27rotation\x27, \$rotation, \\PDO::PARAM_INT);
        \$stmt->executeStatement();

        // Now unschedule them
        \$qb = \$connection->createQueryBuilder();
        \$qb->update(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27)
            ->set(\x27is_scheduled\x27, 0)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27is_scheduled\x27, 1),
                    \$qb->expr()->eq(\x27lead_id\x27, \x27:contactId\x27),
                    \$qb->expr()->eq(\x27campaign_id\x27, \x27:campaignId\x27),
                    \$qb->expr()->eq(\x27rotation\x27, \x27:rotation\x27)
                )
            )
            ->setParameters(
                [
                    \x27contactId\x27     => (int) \$contactId,
                    \x27campaignId\x27    => (int) \$campaignId,
                    \x27rotation\x27      => (int) \$rotation,
                ]
            )
            ->executeStatement();
    }

    public function removeEventLogsByCampaignId(int \$campaignId): void
    {
        \$table_name    = \$this->getTableName();
        \$sql           = \"DELETE FROM {\$table_name} WHERE campaign_id = (?) LIMIT \".self::LOG_DELETE_BATCH_SIZE;
        \$conn          = \$this->getEntityManager()->getConnection();
        \$deleteEntries = true;
        while (\$deleteEntries) {
            \$deleteEntries = \$conn->executeStatement(\$sql, [\$campaignId], [Types::INTEGER]);
        }
    }

    /**
     * Check if last lead/event failed.
     *
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function isLastFailed(int \$leadId, int \$eventId): bool
    {
        /** @var LeadEventLog \$log */
        \$log = \$this->findOneBy([\x27lead\x27 => \$leadId, \x27event\x27 => \$eventId], [\x27dateTriggered\x27 => \x27DESC\x27]);

        if (null !== \$log && null !== \$log->getFailedLog()) {
            return true;
        }

        return false;
    }

    public function deleteAnonymousContacts(): int
    {
        \$conn           = \$this->getEntityManager()->getConnection();
        \$tableName      = \$this->getTableName();
        \$leadsTableName = MAUTIC_TABLE_PREFIX.\x27leads\x27;
        \$tempTableName  = \x27to_delete\x27;
        \$conn->executeQuery(sprintf(\x27DROP TEMPORARY TABLE IF EXISTS %s\x27, \$tempTableName));
        \$conn->executeQuery(sprintf(\x27CREATE TEMPORARY TABLE %s select id AS lead_id from %s where date_identified is null;\x27, \$tempTableName, \$leadsTableName));
        \$deleteQuery       = sprintf(\x27DELETE lll FROM %s lll JOIN (SELECT lead_id FROM %s LIMIT %d) d USING (lead_id); \x27, \$tableName, \$tempTableName, self::LOG_DELETE_BATCH_SIZE);
        \$deletedRecordCount= 0;
        while (\$deletedRows = \$conn->executeQuery(\$deleteQuery)->rowCount()) {
            \$deletedRecordCount += \$deletedRows;
        }

        return \$deletedRecordCount;
    }

    /**
     * @param string[] \$ids
     */
    public function markEventLogsQueued(array \$ids): void
    {
        if (!\$ids) {
            return;
        }

        \$this->getEntityManager()
            ->getConnection()
            ->createQueryBuilder()
            ->update(\$this->getTableName())
            ->set(\x27date_queued\x27, \x27NOW()\x27)
            ->where(\x27id IN (:ids)\x27)
            ->setParameter(\x27ids\x27, \$ids, ArrayParameterType::STRING)
            ->executeStatement();
    }

    public function getEventLogStats(int \$eventId): EventLogStatsDto
    {
        \$qb = \$this->getReplicaConnection()->createQueryBuilder();
        \$qb->select(
            \x27COUNT(log.id) as total_logs\x27,
            \x27COUNT(DISTINCT log.lead_id) as unique_executions\x27,
            \x27SUM(log.is_scheduled) as pending_executions\x27,
            \x27SUM(CASE WHEN log.non_action_path_taken = 1 AND log.is_scheduled = 0 THEN 1 ELSE 0 END) as negative_path_count\x27,
            \x27SUM(CASE WHEN log.non_action_path_taken = 0 AND log.is_scheduled = 0 THEN 1 ELSE 0 END) as positive_path_count\x27,
            \x27MIN(log.date_triggered) as first_execution_date\x27,
            \x27MAX(log.date_triggered) as last_execution_date\x27,
            \x27MAX(log.rotation) as max_rotations\x27,
        )
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27log.event_id\x27, \x27:eventId\x27)
                )
            )
            ->setParameter(\x27eventId\x27, \$eventId)
            ->groupBy(\x27log.event_id\x27);

        \$result = \$qb->executeQuery()->fetchAssociative();

        if (false === \$result) {
            return new EventLogStatsDto();
        }

        \$totalLogs         = (int) (\$result[\x27total_logs\x27] ?? 0);
        \$pendingExecutions = (int) (\$result[\x27pending_executions\x27] ?? 0);
        \$uniqueExecutions  = (int) (\$result[\x27unique_executions\x27] ?? 0);
        \$maxRotations      = (int) (\$result[\x27max_rotations\x27] ?? 0);

        return new EventLogStatsDto(
            totalExecutions: \$totalLogs - \$pendingExecutions,
            uniqueExecutions: \$uniqueExecutions,
            pendingExecutions: \$pendingExecutions,
            maxRotations: \$maxRotations,
            negativePathCount: (int) (\$result[\x27negative_path_count\x27] ?? 0),
            positivePathCount: (int) (\$result[\x27positive_path_count\x27] ?? 0),
            firstExecutionDate: \$result[\x27first_execution_date\x27] ? new \\DateTimeImmutable(\$result[\x27first_execution_date\x27]) : null,
            lastExecutionDate: \$result[\x27last_execution_date\x27] ? new \\DateTimeImmutable(\$result[\x27last_execution_date\x27]) : null
        );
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
        return "@bundles/CampaignBundle/Entity/LeadEventLogRepository.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/LeadEventLogRepository.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/LeadEventLogRepository.php");
    }
}
