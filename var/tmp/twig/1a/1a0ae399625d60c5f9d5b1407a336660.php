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

/* @bundles/CampaignBundle/Entity/CampaignRepository.php */
class __TwigTemplate_051f2edd6e2a2818b67f8f64737deb89 extends Template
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

use Doctrine\\DBAL\\Cache\\QueryCacheProfile;
use Doctrine\\DBAL\\Exception;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Query\\Expr;
use Mautic\\CampaignBundle\\Entity\\Result\\CountResult;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Campaign>
 */
class CampaignRepository extends CommonRepository
{
    use ContactLimiterTrait;
    use ReplicaConnectionTrait;
    use ProjectRepositoryTrait;

    public function getEntities(array \$args = [])
    {
        \$q = \$this->getEntityManager()->createQueryBuilder();
        \$q->select(\$this->getTableAlias().\x27, cat\x27)
            ->from(Campaign::class, \$this->getTableAlias(), \$this->getTableAlias().\x27.id\x27)
            ->leftJoin(\$this->getTableAlias().\x27.category\x27, \x27cat\x27);

        if (!empty(\$args[\x27joinLists\x27])) {
            \$q->leftJoin(\$this->getTableAlias().\x27.lists\x27, \x27l\x27);
        }

        if (!empty(\$args[\x27joinForms\x27])) {
            \$q->leftJoin(\$this->getTableAlias().\x27.forms\x27, \x27f\x27);
        }
        \$q->where(\$q->expr()->isNull(\$this->getTableAlias().\x27.deleted\x27));
        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    public function setCampaignAsDeleted(int \$campaignId): void
    {
        \$dateTime = (new \\DateTime())->format(\x27Y-m-d H:i:s\x27);

        \$this->getEntityManager()->getConnection()->update(
            MAUTIC_TABLE_PREFIX.Event::TABLE_NAME,
            [\x27deleted\x27     => \$dateTime],
            [\x27campaign_id\x27 => \$campaignId]
        );

        \$this->getEntityManager()->getConnection()->update(
            MAUTIC_TABLE_PREFIX.Campaign::TABLE_NAME,
            [\x27deleted\x27   => \$dateTime, \x27is_published\x27 => 0],
            [\x27id\x27        => \$campaignId]
        );
    }

    /**
     * Returns a list of all published (and active) campaigns (optionally for a specific lead).
     *
     * @param bool \$forList   If true, returns ID and name only
     * @param bool \$viewOther If true, returns all the campaigns
     *
     * @return array
     */
    public function getPublishedCampaigns(\$specificId = null, ?int \$leadId = null, \$forList = false, \$viewOther = false)
    {
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->from(Campaign::class, \x27c\x27, \x27c.id\x27);

        if (\$forList && \$leadId) {
            \$q->select(\x27partial c.{id, name}, partial l.{campaign, lead, dateAdded, manuallyAdded, manuallyRemoved}, partial ll.{id}\x27);
        } elseif (\$forList) {
            \$q->select(\x27partial c.{id, name}, partial ll.{id}\x27);
        } else {
            \$q->select(\x27c, l, partial ll.{id}\x27)
                ->leftJoin(\x27c.events\x27, \x27e\x27)
                ->leftJoin(\x27e.log\x27, \x27o\x27);
        }

        if (\$leadId || !\$forList) {
            \$q->leftJoin(\x27c.leads\x27, \x27l\x27);
        }

        \$q->leftJoin(\x27c.lists\x27, \x27ll\x27)
            ->where(\$this->getPublishedByDateExpression(\$q));

        if (!\$viewOther) {
            \$q->andWhere(\$q->expr()->eq(\x27c.createdBy\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, \$this->currentUser->getId());
        }

        if (!empty(\$specificId)) {
            \$q->andWhere(
                \$q->expr()->eq(\x27c.id\x27, (int) \$specificId)
            );
        }

        if (!empty(\$leadId)) {
            \$q->andWhere(
                \$q->expr()->eq(\x27IDENTITY(l.lead)\x27, (int) \$leadId)
            );
            \$q->andWhere(
                \$q->expr()->eq(\x27l.manuallyRemoved\x27, \x27:manuallyRemoved\x27)
            )->setParameter(\x27manuallyRemoved\x27, false);
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Returns a list of all published (and active) campaigns that specific lead lists are part of.
     *
     * @param int|array \$leadLists
     */
    public function getPublishedCampaignsByLeadLists(\$leadLists): array
    {
        if (!is_array(\$leadLists)) {
            \$leadLists = [(int) \$leadLists];
        } else {
            foreach (\$leadLists as &\$id) {
                \$id = (int) \$id;
            }
        }

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27c.id, c.name, ll.leadlist_id as list_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27);

        \$q->join(\x27c\x27, MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref\x27, \x27ll\x27, \x27c.id = ll.campaign_id\x27)
            ->where(\$this->getPublishedByDateExpression(\$q));

        \$q->andWhere(
            \$q->expr()->in(\x27ll.leadlist_id\x27, \$leadLists)
        );

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$campaigns = [];
        foreach (\$results as \$result) {
            if (!isset(\$campaigns[\$result[\x27id\x27]])) {
                \$campaigns[\$result[\x27id\x27]] = [
                    \x27id\x27    => \$result[\x27id\x27],
                    \x27name\x27  => \$result[\x27name\x27],
                    \x27lists\x27 => [],
                ];
            }

            \$campaigns[\$result[\x27id\x27]][\x27lists\x27][\$result[\x27list_id\x27]] = [
                \x27id\x27 => \$result[\x27list_id\x27],
            ];
        }

        return \$campaigns;
    }

    /**
     * Get array of list IDs assigned to this campaign.
     *
     * @param int|null \$id
     */
    public function getCampaignListIds(\$id = null): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref\x27, \x27cl\x27);

        if (\$id) {
            \$q->select(\x27cl.leadlist_id\x27)
                ->where(
                    \$q->expr()->eq(\x27cl.campaign_id\x27, \$id)
                );
        } else {
            // Retrieve a list of unique IDs that are assigned to a campaign
            \$q->select(\x27DISTINCT cl.leadlist_id\x27);
        }

        \$lists   = [];
        \$results = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$results as \$r) {
            \$lists[] = \$r[\x27leadlist_id\x27];
        }

        return \$lists;
    }

    /**
     * Get array of list IDs => name assigned to this campaign.
     */
    public function getCampaignListSources(\$id): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27cl.leadlist_id, l.name\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref\x27, \x27cl\x27)
            ->join(\x27cl\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27l\x27, \x27l.id = cl.leadlist_id\x27);
        \$q->where(
            \$q->expr()->eq(\x27cl.campaign_id\x27, \$id)
        );

        \$lists   = [];
        \$results = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$results as \$r) {
            \$lists[\$r[\x27leadlist_id\x27]] = \$r[\x27name\x27];
        }

        return \$lists;
    }

    /**
     * Get array of form IDs => name assigned to this campaign.
     */
    public function getCampaignFormSources(\$id): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27cf.form_id, f.name\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_form_xref\x27, \x27cf\x27)
            ->join(\x27cf\x27, MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27f\x27, \x27f.id = cf.form_id\x27);
        \$q->where(
            \$q->expr()->eq(\x27cf.campaign_id\x27, \$id)
        );

        \$forms   = [];
        \$results = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$results as \$r) {
            \$forms[\$r[\x27form_id\x27]] = \$r[\x27name\x27];
        }

        return \$forms;
    }

    /**
     * @return array
     */
    public function findByFormId(\$formId)
    {
        \$q = \$this->createQueryBuilder(\x27c\x27)
            ->join(\x27c.forms\x27, \x27f\x27);
        \$q->where(
            \$q->expr()->eq(\x27f.id\x27, \$formId)
        );

        return \$q->getQuery()->getResult();
    }

    public function getTableAlias(): string
    {
        return \x27c\x27;
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(\$q, \$filter, [
            \x27c.name\x27,
            \x27c.description\x27,
        ]);
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        [\$expr, \$parameters] = \$this->addStandardSearchCommandWhereClause(\$q, \$filter);
        if (\$expr) {
            return [\$expr, \$parameters];
        }

        \$unique  = \$this->generateRandomParameterName();

        switch (\$filter->command) {
            case \$this->translator->trans(\x27mautic.campaign.campaign.searchcommand.isexpired\x27):
            case \$this->translator->trans(\x27mautic.campaign.campaign.searchcommand.isexpired\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->and(
                    \$q->expr()->eq(\x27c.isPublished\x27, \":\$unique\"),
                    \$q->expr()->isNotNull(\x27c.publishDown\x27),
                    \$q->expr()->neq(\x27c.publishDown\x27, \$q->expr()->literal(\x27\x27)),
                    \$q->expr()->lt(\x27c.publishDown\x27, \x27CURRENT_TIMESTAMP()\x27)
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.campaign.campaign.searchcommand.ispending\x27):
            case \$this->translator->trans(\x27mautic.campaign.campaign.searchcommand.ispending\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->and(
                    \$q->expr()->eq(\x27c.isPublished\x27, \":\$unique\"),
                    \$q->expr()->isNotNull(\x27c.publishUp\x27),
                    \$q->expr()->neq(\x27c.publishUp\x27, \$q->expr()->literal(\x27\x27)),
                    \$q->expr()->gt(\x27c.publishUp\x27, \x27CURRENT_TIMESTAMP()\x27)
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27campaign_id\x27,
                    \x27campaign_projects_xref\x27,
                    \$this->getTableAlias(),
                    \$filter->string,
                    \$filter->not
                );
        }

        if (\$expr && \$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        if (!empty(\$forceParameters)) {
            \$parameters = \$forceParameters;
        }

        return [\$expr, \$parameters];
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        return array_merge([
            \x27mautic.campaign.campaign.searchcommand.isexpired\x27,
            \x27mautic.campaign.campaign.searchcommand.ispending\x27,
            \x27mautic.project.searchcommand.name\x27,
        ], \$this->getStandardSearchCommands());
    }

    /**
     * Get a list of popular (by logs) campaigns.
     *
     * @param int \$limit
     */
    public function getPopularCampaigns(\$limit = 10): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q->select(\x27count(cl.ip_id) as hits, c.id AS campaign_id, c.name\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27cl\x27)
            ->leftJoin(\x27cl\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27cl.campaign_id = c.id\x27)
            ->orderBy(\x27hits\x27, \x27DESC\x27)
            ->groupBy(\x27c.id, c.name\x27)
            ->setMaxResults(\$limit);

        \$expr = \$this->getPublishedByDateExpression(\$q, \x27c\x27);
        \$q->where(\$expr);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    public function getCountsForPendingContacts(\$campaignId, array \$pendingEvents, ContactLimiter \$limiter): CountResult
    {
        \$q = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();

        \$q->select(\x27min(cl.lead_id) as min_id, max(cl.lead_id) as max_id, count(cl.lead_id) as the_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27cl.campaign_id\x27, (int) \$campaignId),
                    \$q->expr()->eq(\x27cl.manually_removed\x27, \x27:false\x27)
                )
            )
            ->setParameter(\x27false\x27, false, \x27boolean\x27);

        \$this->updateQueryFromContactLimiter(\x27cl\x27, \$q, \$limiter, true);

        if (count(\$pendingEvents) > 0) {
            \$sq = \$this->getEntityManager()->getConnection()->createQueryBuilder();
            \$sq->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27e\x27)
                ->where(
                    \$sq->expr()->and(
                        \$sq->expr()->eq(\x27cl.lead_id\x27, \x27e.lead_id\x27),
                        \$sq->expr()->eq(\x27e.rotation\x27, \x27cl.rotation\x27),
                        \$sq->expr()->in(\x27e.event_id\x27, \$pendingEvents)
                    )
                );
            \$this->updateQueryFromContactLimiter(\x27e\x27, \$sq, \$limiter, true);

            \$q->andWhere(
                sprintf(\x27NOT EXISTS (%s)\x27, \$sq->getSQL())
            );
        }

        \$result = \$q->executeQuery()->fetchAssociative();

        return new CountResult(\$result[\x27the_count\x27], \$result[\x27min_id\x27], \$result[\x27max_id\x27]);
    }

    /**
     * Get pending contact IDs for a campaign.
     */
    public function getPendingContactIds(\$campaignId, ContactLimiter \$limiter): array
    {
        if (\$limiter->hasCampaignLimit() && 0 === \$limiter->getCampaignLimitRemaining()) {
            return [];
        }

        \$q = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();

        \$q->select(\x27cl.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27cl.campaign_id\x27, (int) \$campaignId),
                    \$q->expr()->eq(\x27cl.manually_removed\x27, \x27:false\x27)
                )
            )
            ->setParameter(\x27false\x27, false, \x27boolean\x27)
            ->orderBy(\x27cl.lead_id\x27, \x27ASC\x27);

        \$this->updateQueryFromContactLimiter(\x27cl\x27, \$q, \$limiter);

        // Only leads that have not started the campaign
        \$sq = \$this->getReplicaConnection(\$limiter)->createQueryBuilder();
        \$sq->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27e\x27)
            ->where(
                \$sq->expr()->and(
                    \$sq->expr()->eq(\x27e.lead_id\x27, \x27cl.lead_id\x27),
                    \$sq->expr()->eq(\x27e.campaign_id\x27, (int) \$campaignId),
                    \$sq->expr()->eq(\x27e.rotation\x27, \x27cl.rotation\x27)
                )
            );

        \$q->andWhere(
            sprintf(\x27NOT EXISTS (%s)\x27, \$sq->getSQL())
        );

        if (\$limiter->hasCampaignLimit() && \$limiter->getCampaignLimitRemaining() < \$limiter->getBatchLimit()) {
            \$q->setMaxResults(\$limiter->getCampaignLimitRemaining());
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$leads   = [];
        foreach (\$results as \$r) {
            \$leads[] = \$r[\x27lead_id\x27];
        }
        unset(\$results);

        if (\$limiter->hasCampaignLimit()) {
            \$limiter->reduceCampaignLimitRemaining(count(\$leads));
        }

        return \$leads;
    }

    /**
     * Get a count of leads that belong to the campaign.
     *
     * @param int   \$campaignId
     * @param int   \$leadId        Optional lead ID to check if lead is part of campaign
     * @param array \$pendingEvents List of specific events to rule out
     *
     * @throws \\Doctrine\\DBAL\\Cache\\CacheException
     *
     * @deprecated
     */
    public function getCampaignLeadCount(\$campaignId, \$leadId = null, \$pendingEvents = [], ?\\DateTimeInterface \$dateFrom = null, ?\\DateTimeInterface \$dateTo = null): int
    {
        \$q = \$this->getReplicaConnection()->createQueryBuilder();

        \$q->select(\x27count(cl.lead_id) as lead_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27cl.campaign_id\x27, (int) \$campaignId),
                    \$q->expr()->eq(\x27cl.manually_removed\x27, \x27:false\x27)
                )
            )
            ->setParameter(\x27false\x27, false, Types::BOOLEAN);

        if (\$leadId) {
            \$q->andWhere(
                \$q->expr()->eq(\x27cl.lead_id\x27, (int) \$leadId)
            );
        }

        if (\$dateFrom && \$dateTo) {
            \$q->andWhere(\x27cl.date_added BETWEEN FROM_UNIXTIME(:dateFrom) AND FROM_UNIXTIME(:dateTo)\x27)
                ->setParameter(\x27dateFrom\x27, \$dateFrom->getTimestamp(), \\PDO::PARAM_INT)
                ->setParameter(\x27dateTo\x27, \$dateTo->getTimestamp(), \\PDO::PARAM_INT);
        }

        if (count(\$pendingEvents) > 0) {
            \$sq = \$this->getReplicaConnection()->createQueryBuilder();
            \$sq->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log\x27, \x27e\x27)
                ->where(
                    \$sq->expr()->and(
                        \$sq->expr()->eq(\x27cl.lead_id\x27, \x27e.lead_id\x27),
                        \$sq->expr()->in(\x27e.event_id\x27, \$pendingEvents)
                    )
                );

            if (\$dateFrom && \$dateTo) {
                \$sq->andWhere(\x27cl.date_triggered BETWEEN FROM_UNIXTIME(:dateFrom) AND FROM_UNIXTIME(:dateTo)\x27)
                    ->setParameter(\x27dateFrom\x27, \$dateFrom->getTimestamp(), \\PDO::PARAM_INT)
                    ->setParameter(\x27dateTo\x27, \$dateTo->getTimestamp(), \\PDO::PARAM_INT);
            }

            \$q->andWhere(
                sprintf(\x27NOT EXISTS (%s)\x27, \$sq->getSQL())
            );
        }

        if (\$this->getReplicaConnection()->getConfiguration()->getResultCache()) {
            \$results = \$this->getReplicaConnection()->executeCacheQuery(
                \$q->getSQL(),
                \$q->getParameters(),
                \$q->getParameterTypes(),
                new QueryCacheProfile(600)
            )->fetchAllAssociative();
        } else {
            \$results = \$q->executeQuery()->fetchAllAssociative();
        }

        return (int) \$results[0][\x27lead_count\x27];
    }

    /**
     * Returns true if the campaign has at least one lead.
     */
    public function hasCampaignLeads(int \$campaignId): bool
    {
        \$q = \$this->getReplicaConnection()->createQueryBuilder();

        \$q->select(\x271\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27cl.campaign_id\x27, \x27:campaignId\x27),
                    \$q->expr()->eq(\x27cl.manually_removed\x27, \x270\x27)
                )
            )
            ->setParameter(\x27campaignId\x27, \$campaignId)
            ->setMaxResults(1);

        if (\$this->getReplicaConnection()->getConfiguration()->getResultCache()) {
            \$results = \$this->getReplicaConnection()->executeCacheQuery(
                \$q->getSQL(),
                \$q->getParameters(),
                \$q->getParameterTypes(),
                new QueryCacheProfile(600)
            )->fetchAllAssociative();
        } else {
            \$results = \$q->executeQuery()->fetchAllAssociative();
        }

        return (bool) \$results;
    }

    /**
     * Get lead data of a campaign.
     *
     * @param int        \$start
     * @param bool|false \$limit
     * @param array      \$select
     *
     * @return mixed[]
     */
    public function getCampaignLeads(\$campaignId, \$start = 0, \$limit = false, \$select = [\x27cl.lead_id\x27]): array
    {
        \$q = \$this->getReplicaConnection()->createQueryBuilder();

        \$q->select(\$select)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27cl.campaign_id\x27, (int) \$campaignId),
                    \$q->expr()->eq(\x27cl.manually_removed\x27, \x27:false\x27)
                )
            )
            ->setParameter(\x27false\x27, false, \x27boolean\x27)
            ->orderBy(\x27cl.lead_id\x27, \x27ASC\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return mixed
     */
    public function getContactSingleSegmentByCampaign(\$contactId, \$campaignId)
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        return \$q->select(\x27ll.id, ll.name\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27ll\x27)
            ->join(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27lll\x27, \x27lll.leadlist_id = ll.id and lll.lead_id = :contactId and lll.manually_removed = 0\x27)
            ->join(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref\x27, \x27clx\x27, \x27clx.leadlist_id = ll.id and clx.campaign_id = :campaignId\x27)
            ->setParameter(\x27contactId\x27, (int) \$contactId)
            ->setParameter(\x27campaignId\x27, (int) \$campaignId)
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchAssociative();
    }

    /**
     * @param int   \$segmentId
     * @param array \$campaignIds
     */
    public function getCampaignsSegmentShare(\$segmentId, \$campaignIds = []): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27c.id, c.name, ROUND(IFNULL(COUNT(DISTINCT t.lead_id)/COUNT(DISTINCT cl.lead_id)*100, 0),1) segmentCampaignShare\x27);
        \$q->from(MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27)
            ->leftJoin(\x27c\x27, MAUTIC_TABLE_PREFIX.\x27campaign_leads\x27, \x27cl\x27, \x27cl.campaign_id = c.id AND cl.manually_removed = 0\x27)
            ->leftJoin(\x27cl\x27,
                \x27(SELECT lll.lead_id AS ll, lll.lead_id FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_lists_leads lll WHERE lll.leadlist_id = \x27.\$segmentId
                .\x27 AND lll.manually_removed = 0)\x27,
                \x27t\x27,
                \x27t.lead_id = cl.lead_id\x27
            );
        \$q->groupBy(\x27c.id\x27);

        if (!empty(\$campaignIds)) {
            \$q->where(\$q->expr()->in(\x27c.id\x27, \$campaignIds));
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Searches for emails assigned to campaign and returns associative array of email ids in format:.
     *
     *  array (size=1)
     *      0 =>
     *          array (size=2)
     *              \x27channelId\x27 => int 18
     *
     * or empty array if nothing found.
     *
     * @param int \$id
     *
     * @deprecated The method is deprecated and will be removed in Mautic 8.x.
     * Use the `\\Mautic\\CampaignBundle\\Entity\\EventRepository::getCampaignEmailEvents()` method instead.
     * @see EventRepository::getCampaignEmailEvents
     */
    #[\\Deprecated(\x27The method is deprecated and will be removed in Mautic 8.x. Use the `\\Mautic\\CampaignBundle\\Entity\\EventRepository::getCampaignEmailEvents()` method instead.\x27)]
    public function fetchEmailIdsById(\$id): array
    {
        \$emails = \$this->getEntityManager()
            ->createQueryBuilder()
            ->select(\x27e.channelId\x27)
            ->from(Campaign::class, \$this->getTableAlias(), \$this->getTableAlias().\x27.id\x27)
            ->leftJoin(
                \$this->getTableAlias().\x27.events\x27,
                \x27e\x27,
                Expr\\Join::WITH,
                \"e.channel = \x27\".Event::CHANNEL_EMAIL.\"\x27\"
            )
            ->where(\$this->getTableAlias().\x27.id = :id\x27)
            ->setParameter(\x27id\x27, \$id)
            ->andWhere(\x27e.channelId IS NOT NULL\x27)
            ->getQuery()
            ->setHydrationMode(\\Doctrine\\ORM\\Query::HYDRATE_ARRAY)
            ->getResult();

        \$return = [];
        foreach (\$emails as \$email) {
            // Every channelId represents e-mail ID
            \$return[] = \$email[\x27channelId\x27]; // mautic_campaign_events.channel_id
        }

        return \$return;
    }

    /**
     * @return array<int, int>
     */
    public function getCampaignIdsWithDependenciesOnEmail(int \$emailId): array
    {
        \$query = \$this->getEntityManager()
            ->createQueryBuilder()
            ->select(\$this->getTableAlias().\x27.id\x27)
            ->distinct()
            ->from(Campaign::class, \$this->getTableAlias(), \$this->getTableAlias().\x27.id\x27)
            ->leftJoin(
                \$this->getTableAlias().\x27.events\x27,
                \x27e\x27,
                Expr\\Join::WITH,
                \"e.channel = \x27\".Event::CHANNEL_EMAIL.\"\x27\"
            )
            ->where(\x27e.channelId = :emailId\x27)
            ->setParameter(\x27emailId\x27, \$emailId)
            ->getQuery();

        return array_unique(array_map(fn (\$val): int => (int) \$val, \$query->getSingleColumnResult()));
    }

    /**
     * @return array<string, mixed>
     *
     * @throws Exception
     */
    public function getCampaignPublishAndVersionData(int \$campaignId): array
    {
        \$result = \$this->getEntityManager()->getConnection()
            ->executeQuery(
                \x27SELECT is_published, version FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaigns WHERE id = ? FOR UPDATE\x27,
                [\$campaignId],
                [\\PDO::PARAM_INT]
            )->fetchAssociative();

        return \$result ?: [];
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
        return "@bundles/CampaignBundle/Entity/CampaignRepository.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/CampaignRepository.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/CampaignRepository.php");
    }
}
