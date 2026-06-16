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

/* @bundles/CampaignBundle/Entity/LeadRepository.php */
class __TwigTemplate_59f3e287f5283817085d240152595223 extends Template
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

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CampaignBundle\\Entity\\Result\\CountResult;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Lead>
 */
class LeadRepository extends CommonRepository
{
    use ContactLimiterTrait;
    use ReplicaConnectionTrait;

    public const DELETE_BATCH_SIZE = 5000;

    /**
     * Get the details of leads added to a campaign.
     */
    public function getLeadDetails(\$campaignId, \$leads = null): array
    {
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->from(Lead::class, \x27lc\x27)
            ->select(\x27lc\x27)
            ->leftJoin(\x27lc.campaign\x27, \x27c\x27)
            ->leftJoin(\x27lc.lead\x27, \x27l\x27);
        \$q->where(
            \$q->expr()->eq(\x27c.id\x27, \x27:campaign\x27)
        )->setParameter(\x27campaign\x27, \$campaignId);

        if (!empty(\$leads)) {
            \$q->andWhere(
                \$q->expr()->in(\x27l.id\x27, \x27:leads\x27)
            )->setParameter(\x27leads\x27, \$leads);
        }

        \$results = \$q->getQuery()->getArrayResult();

        \$return = [];
        foreach (\$results as \$r) {
            \$return[\$r[\x27lead_id\x27]][] = \$r;
        }

        return \$return;
    }

    /**
     * Get leads for a specific campaign.
     *
     * @return array
     */
    public function getLeads(\$campaignId, \$eventId = null)
    {
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->from(Lead::class, \x27lc\x27)
            ->select(\x27lc, l\x27)
            ->leftJoin(\x27lc.campaign\x27, \x27c\x27)
            ->leftJoin(\x27lc.lead\x27, \x27l\x27);
        \$q->where(
            \$q->expr()->andX(
                \$q->expr()->eq(\x27lc.manuallyRemoved\x27, \x27:false\x27),
                \$q->expr()->eq(\x27c.id\x27, \x27:campaign\x27)
            )
        )
            ->setParameter(\x27false\x27, false, \x27boolean\x27)
            ->setParameter(\x27campaign\x27, \$campaignId);

        if (null != \$eventId) {
            \$dq = \$this->getEntityManager()->createQueryBuilder();
            \$dq->select(\x27el.id\x27)
                ->from(LeadEventLog::class, \x27ell\x27)
                ->leftJoin(\x27ell.lead\x27, \x27el\x27)
                ->leftJoin(\x27ell.event\x27, \x27ev\x27)
                ->where(
                    \$dq->expr()->eq(\x27ev.id\x27, \x27:eventId\x27)
                );

            \$q->andWhere(\x27l.id NOT IN(\x27.\$dq->getDQL().\x27)\x27)
                ->setParameter(\x27eventId\x27, \$eventId);
        }

        return \$q->getQuery()->getResult();
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        // First check to ensure the \$toLead doesn\x27t already exist
        \$results = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27cl.campaign_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(\x27cl.lead_id = \x27.\$toLeadId)
            ->executeQuery()
            ->fetchAllAssociative();

        \$campaigns = [];
        foreach (\$results as \$r) {
            \$campaigns[] = \$r[\x27campaign_id\x27];
        }

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId);

        if (!empty(\$campaigns)) {
            \$q->andWhere(
                \$q->expr()->notIn(\x27campaign_id\x27, \$campaigns)
            )->executeStatement();

            // Delete remaining leads as the new lead already belongs
            \$this->getEntityManager()->getConnection()->createQueryBuilder()
                ->delete(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27)
                ->where(\x27lead_id = \x27.(int) \$fromLeadId)
                ->executeStatement();
        } else {
            \$q->executeStatement();
        }
    }

    /**
     * Check Lead in campaign.
     *
     * @param Lead  \$lead
     * @param array \$options
     */
    public function checkLeadInCampaigns(\$lead, \$options = []): bool
    {
        if (empty(\$options[\x27campaigns\x27])) {
            return false;
        }
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27l.campaign_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27l\x27);
        \$q->where(
            \$q->expr()->and(
                \$q->expr()->eq(\x27l.lead_id\x27, \x27:leadId\x27),
                \$q->expr()->in(\x27l.campaign_id\x27, \$options[\x27campaigns\x27])
            )
        );

        if (!empty(\$options[\x27dataAddedLimit\x27])) {
            \$q->andWhere(\$q->expr()
                ->{\$options[\x27expr\x27]}(\x27l.date_added\x27, \x27:dateAdded\x27))
                ->setParameter(\x27dateAdded\x27, \$options[\x27dateAdded\x27]);
        }

        \$q->setParameter(\x27leadId\x27, \$lead->getId());

        return (bool) \$q->executeQuery()->fetchOne();
    }

    /**
     * @param int \$campaignId
     * @param int \$decisionId
     * @param int \$parentDecisionId
     *
     * @return array<string, \\DateTimeInterface>
     */
    public function getInactiveContacts(\$campaignId, \$decisionId, \$parentDecisionId, ContactLimiter \$limiter,
        bool \$ignoreParentCheck = false): array
    {
        // Main query
        \$q = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
        \$q->select(\x27l.lead_id, l.date_added\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27l\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27l.campaign_id\x27, \x27:campaignId\x27),
                    \$q->expr()->eq(\x27l.manually_removed\x27, 0)
                )
            )
            // Order by ID so we can query by greater than X contact ID when batching
            ->orderBy(\x27l.lead_id\x27)
            ->setMaxResults(\$limiter->getBatchLimit())
            ->setParameter(\x27campaignId\x27, (int) \$campaignId)
            ->setParameter(\x27decisionId\x27, (int) \$decisionId);

        // Contact IDs
        \$this->updateQueryFromContactLimiter(\x27l\x27, \$q, \$limiter);

        // Limit to events that have not been executed or scheduled yet
        \$eventQb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
        \$eventQb->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27)
            ->where(
                \$eventQb->expr()->and(
                    \$eventQb->expr()->eq(\x27log.event_id\x27, \x27:decisionId\x27),
                    \$eventQb->expr()->eq(\x27log.lead_id\x27, \x27l.lead_id\x27),
                    \$eventQb->expr()->eq(\x27log.rotation\x27, \x27l.rotation\x27)
                )
            );
        \$q->andWhere(
            sprintf(\x27NOT EXISTS (%s)\x27, \$eventQb->getSQL())
        );

        if (\$parentDecisionId) {
            // Limit to events  whose grandparent has already been executed
            \$grandparentQb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
            \$grandparentQb->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27grandparent_log\x27)
                ->where(
                    \$grandparentQb->expr()->eq(\x27grandparent_log.event_id\x27, \x27:grandparentId\x27),
                    \$grandparentQb->expr()->eq(\x27grandparent_log.lead_id\x27, \x27l.lead_id\x27),
                    \$grandparentQb->expr()->eq(\x27grandparent_log.rotation\x27, \x27l.rotation\x27)
                );
            \$q->setParameter(\x27grandparentId\x27, (int) \$parentDecisionId);

            \$q->andWhere(
                sprintf(\x27EXISTS (%s)\x27, \$grandparentQb->getSQL())
            );
        } elseif (!\$ignoreParentCheck) {
            // Limit to events that have no grandparent and any of events was already executed by jump to event
            \$anyEventQb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
            \$anyEventQb->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27any_log\x27)
                ->where(
                    \$anyEventQb->expr()->eq(\x27any_log.lead_id\x27, \x27l.lead_id\x27),
                    \$anyEventQb->expr()->eq(\x27any_log.campaign_id\x27, \x27l.campaign_id\x27),
                    \$anyEventQb->expr()->eq(\x27any_log.rotation\x27, \x27l.rotation\x27)
                );

            \$q->andWhere(
                sprintf(\x27NOT EXISTS (%s)\x27, \$anyEventQb->getSQL())
            );
        }

        if (\$limiter->hasCampaignLimit() && \$limiter->getCampaignLimitRemaining() < \$limiter->getBatchLimit()) {
            \$q->setMaxResults(\$limiter->getCampaignLimitRemaining());
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$contacts = [];
        foreach (\$results as \$result) {
            \$contacts[\$result[\x27lead_id\x27]] = new \\DateTime(\$result[\x27date_added\x27], new \\DateTimeZone(\x27UTC\x27));
        }

        if (\$limiter->hasCampaignLimit()) {
            \$limiter->reduceCampaignLimitRemaining(count(\$contacts));
        }

        return \$contacts;
    }

    /**
     * This is approximate because the query that fetches contacts per decision is based on if the grandparent has been executed or not.
     */
    public function getInactiveContactCount(\$campaignId, array \$decisionIds, ContactLimiter \$limiter): int
    {
        // We have to loop over each decision to get a count or else any contact that has executed any single one of the decision IDs
        // will not be included potentially resulting in not having the inactive path analyzed

        \$totalCount = 0;

        foreach (\$decisionIds as \$decisionId) {
            // Main query
            \$q = \$this->getReplicaConnection()->createQueryBuilder();
            \$q->select(\x27count(*)\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27l\x27)
                ->where(
                    \$q->expr()->and(
                        \$q->expr()->eq(\x27l.campaign_id\x27, \x27:campaignId\x27),
                        \$q->expr()->eq(\x27l.manually_removed\x27, 0)
                    )
                )
                // Order by ID so we can query by greater than X contact ID when batching
                ->orderBy(\x27l.lead_id\x27)
                ->setParameter(\x27campaignId\x27, (int) \$campaignId);

            // Contact IDs
            \$this->updateQueryFromContactLimiter(\x27l\x27, \$q, \$limiter, true);

            // Limit to events that have not been executed or scheduled yet
            \$eventQb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
            \$eventQb->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27log\x27)
                ->where(
                    \$eventQb->expr()->and(
                        \$eventQb->expr()->eq(\x27log.event_id\x27, \$decisionId),
                        \$eventQb->expr()->eq(\x27log.lead_id\x27, \x27l.lead_id\x27),
                        \$eventQb->expr()->eq(\x27log.rotation\x27, \x27l.rotation\x27)
                    )
                );
            \$q->andWhere(
                sprintf(\x27NOT EXISTS (%s)\x27, \$eventQb->getSQL())
            );

            \$totalCount += (int) \$q->executeQuery()->fetchOne();
        }

        return \$totalCount;
    }

    public function getCampaignMembers(array \$contactIds, Campaign \$campaign): array
    {
        \$qb = \$this->createQueryBuilder(\x27l\x27);

        \$qb->where(
            \$qb->expr()->andX(
                \$qb->expr()->eq(\x27l.campaign\x27, \x27:campaign\x27),
                \$qb->expr()->in(\x27IDENTITY(l.lead)\x27, \x27:contactIds\x27)
            )
        )
            ->setParameter(\x27campaign\x27, \$campaign)
            ->setParameter(\x27contactIds\x27, \$contactIds, ArrayParameterType::INTEGER);

        \$results = \$qb->getQuery()->getResult();

        \$campaignMembers = [];

        /** @var Lead \$result */
        foreach (\$results as \$result) {
            \$campaignMembers[\$result->getLead()->getId()] = \$result;
        }

        return \$campaignMembers;
    }

    public function getContactRotations(array \$contactIds, \$campaignId): array
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27cl.lead_id, cl.rotation, cl.manually_removed\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27cl.campaign_id\x27, \x27:campaignId\x27),
                    \$qb->expr()->in(\x27cl.lead_id\x27, \x27:contactIds\x27)
                )
            )
            ->setParameter(\x27campaignId\x27, (int) \$campaignId)
            ->setParameter(\x27contactIds\x27, \$contactIds, ArrayParameterType::INTEGER);

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        \$contactRotations = [];
        foreach (\$results as \$result) {
            \$contactRotations[\$result[\x27lead_id\x27]] = [\x27rotation\x27 => \$result[\x27rotation\x27], \x27manually_removed\x27 => \$result[\x27manually_removed\x27]];
        }

        return \$contactRotations;
    }

    /**
     * @param int  \$campaignId
     * @param bool \$campaignCanBeRestarted
     */
    public function getCountsForCampaignContactsBySegment(\$campaignId, ContactLimiter \$limiter, \$campaignCanBeRestarted = false): CountResult
    {
        if (!\$segments = \$this->getCampaignSegments(\$campaignId)) {
            return new CountResult(0, 0, 0);
        }

        \$qb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
        \$qb->select(\x27min(ll.lead_id) as min_id, max(ll.lead_id) as max_id, count(distinct(ll.lead_id)) as the_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27ll\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27ll.manually_removed\x27, 0),
                    \$qb->expr()->in(\x27ll.leadlist_id\x27, \$segments)
                )
            );

        \$this->updateQueryFromContactLimiter(\x27ll\x27, \$qb, \$limiter, true);
        \$this->updateQueryWithExistingMembershipExclusion((int) \$campaignId, \$qb, (bool) \$campaignCanBeRestarted);

        if (!\$campaignCanBeRestarted) {
            \$this->updateQueryWithHistoryExclusion(\$campaignId, \$qb);
        }

        \$result = \$qb->executeQuery()->fetchAssociative();

        return new CountResult(\$result[\x27the_count\x27], \$result[\x27min_id\x27], \$result[\x27max_id\x27]);
    }

    /**
     * Get all contacts based on the campaigns segment
     * a limit for how many contacts to process at one time
     * and the campaign setting if a contact is allowed to restart
     * a campaign.
     *
     * @param int  \$campaignId
     * @param bool \$campaignCanBeRestarted
     *
     * @return array<int|string, string>
     */
    public function getCampaignContactsBySegments(\$campaignId, ContactLimiter \$limiter, \$campaignCanBeRestarted = false): array
    {
        if (!\$segments = \$this->getCampaignSegments(\$campaignId)) {
            return [];
        }

        \$qb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
        \$qb->select(\x27distinct(ll.lead_id) as id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27ll\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27ll.manually_removed\x27, 0),
                    \$qb->expr()->in(\x27ll.leadlist_id\x27, \$segments)
                )
            )->orderBy(\x27ll.lead_id\x27);

        \$this->updateQueryFromContactLimiter(\x27ll\x27, \$qb, \$limiter);
        \$this->updateQueryWithExistingMembershipExclusion((int) \$campaignId, \$qb, (bool) \$campaignCanBeRestarted);

        if (!\$campaignCanBeRestarted) {
            \$this->updateQueryWithHistoryExclusion(\$campaignId, \$qb);
        }

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        \$contacts = [];
        foreach (\$results as \$result) {
            \$contacts[\$result[\x27id\x27]] = \$result[\x27id\x27];
        }

        return \$contacts;
    }

    /**
     * @param int \$campaignId
     */
    public function getCountsForOrphanedContactsBySegments(\$campaignId, ContactLimiter \$limiter): CountResult
    {
        \$segments = \$this->getCampaignSegments(\$campaignId);

        \$qb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
        \$qb->select(\x27min(cl.lead_id) as min_id, max(cl.lead_id) as max_id, count(cl.lead_id) as the_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27cl.campaign_id\x27, (int) \$campaignId),
                    \$qb->expr()->eq(\x27cl.manually_removed\x27, 0),
                    \$qb->expr()->eq(\x27cl.manually_added\x27, 0)
                )
            );

        \$this->updateQueryFromContactLimiter(\x27cl\x27, \$qb, \$limiter, true);
        \$this->updateQueryWithSegmentMembershipExclusion(\$segments, \$qb);

        \$result = \$qb->executeQuery()->fetchAssociative();

        return new CountResult(\$result[\x27the_count\x27], \$result[\x27min_id\x27], \$result[\x27max_id\x27]);
    }

    public function getOrphanedContacts(\$campaignId, ContactLimiter \$limiter): array
    {
        \$segments = \$this->getCampaignSegments(\$campaignId);

        \$qb = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
        \$qb->select(\x27cl.lead_id as id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27cl.campaign_id\x27, (int) \$campaignId),
                    \$qb->expr()->eq(\x27cl.manually_removed\x27, 0),
                    \$qb->expr()->eq(\x27cl.manually_added\x27, 0)
                )
            );

        \$this->updateQueryFromContactLimiter(\x27cl\x27, \$qb, \$limiter, false);
        \$this->updateQueryWithSegmentMembershipExclusion(\$segments, \$qb);

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        \$contacts = [];
        foreach (\$results as \$result) {
            \$contacts[\$result[\x27id\x27]] = \$result[\x27id\x27];
        }

        return \$contacts;
    }

    /**
     * Takes an array of contact ID\x27s and increments
     * their current rotation in a campaign by 1.
     *
     * @param int[] \$contactIds
     * @param int   \$campaignId
     */
    public function incrementCampaignRotationForContacts(array \$contactIds, \$campaignId): void
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->set(\x27cl.rotation\x27, \x27cl.rotation + 1\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->in(\x27cl.lead_id\x27, \x27:contactIds\x27),
                    \$q->expr()->eq(\x27cl.campaign_id\x27, \x27:campaignId\x27)
                )
            )
            ->setParameter(\x27contactIds\x27, \$contactIds, ArrayParameterType::INTEGER)
            ->setParameter(\x27campaignId\x27, (int) \$campaignId)
            ->executeStatement();
    }

    private function getCampaignSegments(\$campaignId): array
    {
        // Get published segments for this campaign
        \$segmentResults = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27cl.leadlist_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref\x27, \x27cl\x27)
            ->join(\x27cl\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27ll\x27, \x27ll.id = cl.leadlist_id and ll.is_published = 1\x27)
            ->where(\x27cl.campaign_id = \x27.(int) \$campaignId)
            ->executeQuery()
            ->fetchAllAssociative();

        if (empty(\$segmentResults)) {
            // No segments so no contacts
            return [];
        }

        \$segments = [];
        foreach (\$segmentResults as \$result) {
            \$segments[] = \$result[\x27leadlist_id\x27];
        }

        return \$segments;
    }

    private function updateQueryWithExistingMembershipExclusion(int \$campaignId, QueryBuilder \$qb, bool \$campaignCanBeRestarted = false): void
    {
        \$membershipConditions = \$qb->expr()->and(
            \$qb->expr()->eq(\x27cl.lead_id\x27, \x27ll.lead_id\x27),
            \$qb->expr()->eq(\x27cl.campaign_id\x27, (int) \$campaignId)
        );

        if (\$campaignCanBeRestarted) {
            \$alreadyInCampaign           = \$qb->expr()->eq(\x27cl.manually_removed\x27, 0);
            \$removedFromCampaignManually = \$qb->expr()->and(
                \$qb->expr()->eq(\x27cl.manually_removed\x27, 1),
                \$qb->expr()->isNull(\x27cl.date_last_exited\x27),
            );

            \$membershipConditions = \$qb->expr()->and(
                \$membershipConditions,
                \$qb->expr()->or(\$alreadyInCampaign, \$removedFromCampaignManually)
            );
        }

        \$subq = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$qb->expr()->and(\$membershipConditions)
            );

        \$qb->andWhere(
            sprintf(\x27NOT EXISTS (%s)\x27, \$subq->getSQL())
        );
    }

    private function updateQueryWithSegmentMembershipExclusion(array \$segments, QueryBuilder \$qb): void
    {
        if (0 === count(\$segments)) {
            // No segments so nothing to exclude
            return;
        }

        \$subq = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27ll\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27ll.lead_id\x27, \x27cl.lead_id\x27),
                    \$qb->expr()->eq(\x27ll.manually_removed\x27, 0),
                    \$qb->expr()->in(\x27ll.leadlist_id\x27, \$segments)
                )
            );

        \$qb->andWhere(
            sprintf(\x27NOT EXISTS (%s)\x27, \$subq->getSQL())
        );
    }

    /**
     * Exclude contacts with any previous campaign history; this is mainly BC for pre 2.14.0 where the membership entry was deleted.
     */
    private function updateQueryWithHistoryExclusion(\$campaignId, QueryBuilder \$qb): void
    {
        \$subq = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27el\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27el.lead_id\x27, \x27ll.lead_id\x27),
                    \$qb->expr()->eq(\x27el.campaign_id\x27, (int) \$campaignId)
                )
            );

        \$qb->andWhere(
            sprintf(\x27NOT EXISTS (%s)\x27, \$subq->getSQL())
        );
    }

    /**
     * @return array{}|array<int, array<string, string|null>>
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function getCampaignMembersGroupByCountry(Campaign \$campaign, \\DateTimeImmutable \$dateFromObject, \\DateTimeImmutable \$dateToObject): array
    {
        \$queryBuilder      = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$leadCampaignAlias = \x27lc\x27;
        \$leadAlias         = \x27l\x27;

        \$queryBuilder->select(
            \"\$leadAlias.country\",
            \x27count(id) AS contacts\x27
        )
        ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \$leadCampaignAlias)
        ->leftJoin(
            \$leadCampaignAlias,
            MAUTIC_TABLE_PREFIX.\x27leads\x27,
            \$leadAlias,
            \"\$leadAlias.id = \$leadCampaignAlias.lead_id\"
        )
        ->andWhere(\"\$leadCampaignAlias.campaign_id = :campaign\")
        ->andWhere(\"\$leadCampaignAlias.manually_removed = :false\")
        ->andWhere(\"\$leadCampaignAlias.date_added BETWEEN :dateFrom AND :dateTo\")
        ->groupBy(\"\$leadAlias.country\")
        ->orderBy(\"\$leadAlias.country\", \x27ASC\x27)
        ->setParameter(\x27campaign\x27, \$campaign->getId())
        ->setParameter(\x27false\x27, false)
        ->setParameter(\x27dateFrom\x27, \$dateFromObject->format(\x27Y-m-d H:i:s\x27))
        ->setParameter(\x27dateTo\x27, \$dateToObject->setTime(23, 59, 59)->format(\x27Y-m-d H:i:s\x27));

        return \$queryBuilder->executeQuery()->fetchAllAssociative();
    }

    public function deleteAnonymousContacts(): int
    {
        \$conn           = \$this->getEntityManager()->getConnection();
        \$tableName      = \$this->getTableName();
        \$leadsTableName = MAUTIC_TABLE_PREFIX.\x27leads\x27;
        \$tempTableName  = \x27to_delete\x27;
        \$conn->executeQuery(sprintf(\x27DROP TEMPORARY TABLE IF EXISTS %s\x27, \$tempTableName));
        \$conn->executeQuery(sprintf(\x27CREATE TEMPORARY TABLE %s select DISTINCT lll.lead_id from %s lll join %s l on l.id = lll.lead_id where l.date_identified is null;\x27, \$tempTableName, \$tableName, \$leadsTableName));
        \$deleteQuery       = sprintf(\x27DELETE lll FROM %s lll JOIN (SELECT lead_id FROM %s LIMIT %d) d USING (lead_id); \x27, \$tableName, \$tempTableName, self::DELETE_BATCH_SIZE);
        \$deletedRecordCount= 0;
        while (\$deletedRows = \$conn->executeQuery(\$deleteQuery)->rowCount()) {
            \$deletedRecordCount += \$deletedRows;
        }

        return \$deletedRecordCount;
    }

    /**
     * @param array<int> \$campaignIds
     *
     * @return array<mixed>
     */
    public function getCampaignContactCounts(array \$campaignIds): array
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27cl.campaign_id, COUNT(DISTINCT cl.lead_id) as contact_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(\x27cl.campaign_id IN (:campaignIds)\x27)
            ->andWhere(\x27cl.manually_removed = :manuallyRemoved\x27)
            ->setParameter(\x27campaignIds\x27, \$campaignIds, ArrayParameterType::INTEGER)
            ->setParameter(\x27manuallyRemoved\x27, 0)
            ->groupBy(\x27cl.campaign_id\x27);

        return \$qb->executeQuery()->fetchAllAssociative();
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
        return "@bundles/CampaignBundle/Entity/LeadRepository.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/LeadRepository.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/LeadRepository.php");
    }
}
