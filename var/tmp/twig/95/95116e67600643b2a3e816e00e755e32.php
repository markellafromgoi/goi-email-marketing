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

/* @bundles/EmailBundle/Entity/StatRepository.php */
class __TwigTemplate_793169719e7bccc8c717bc956c7d6361 extends Template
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

namespace Mautic\\EmailBundle\\Entity;

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Exception;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<Stat>
 */
class StatRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * @return mixed
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getEmailStatus(\$trackingHash)
    {
        \$q = \$this->createQueryBuilder(\x27s\x27);
        \$q->select(\x27s\x27)
            ->leftJoin(\x27s.lead\x27, \x27l\x27)
            ->leftJoin(\x27s.email\x27, \x27e\x27)
            ->where(
                \$q->expr()->eq(\x27s.trackingHash\x27, \x27:hash\x27)
            )
            ->setParameter(\x27hash\x27, \$trackingHash);
        \$result = \$q->getQuery()->getResult();

        return (!empty(\$result)) ? \$result[0] : null;
    }

    /**
     * @param int \$contactId
     * @param int \$emailId
     *
     * @return array
     */
    public function getUniqueClickedLinksPerContactAndEmail(\$contactId, \$emailId)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27distinct ph.url, ph.date_hit\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27)
            ->where(\x27ph.email_id = :emailId\x27)
            ->andWhere(\x27ph.lead_id = :leadId\x27)
            ->setParameter(\x27leadId\x27, \$contactId)
            ->setParameter(\x27emailId\x27, \$emailId);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$result as \$row) {
            \$data[\$row[\x27date_hit\x27]] = \$row[\x27url\x27];
        }

        return \$data;
    }

    /**
     * @param int      \$limit
     * @param int|null \$createdByUserId
     * @param int|null \$companyId
     * @param int|null \$campaignId
     * @param int|null \$segmentId
     */
    public function getSentEmailToContactData(
        \$limit,
        \\DateTime \$dateFrom,
        \\DateTime \$dateTo,
        \$createdByUserId = null,
        \$companyId = null,
        \$campaignId = null,
        \$segmentId = null,
    ): array {
        \$columnMap = [
            \x27s.id\x27            => \x27id\x27,
            \x27s.lead_id\x27       => \x27lead_id\x27,
            \x27s.email_address\x27 => \x27email_address\x27,
            \x27s.is_read\x27       => \x27is_read\x27,
            \x27s.email_id\x27      => \x27email_id\x27,
            \x27s.date_sent\x27     => \x27date_sent\x27,
            \x27s.date_read\x27     => \x27date_read\x27,
            \x27e.name\x27          => \x27email_name\x27,
            \x27c.id\x27            => \x27company_id\x27,
            \x27c.companyname\x27   => \x27company_name\x27,
            \x27campaign.id\x27     => \x27campaign_id\x27,
            \x27campaign.name\x27   => \x27campaign_name\x27,
            \x27ll.id\x27           => \x27segment_id\x27,
            \x27ll.name\x27         => \x27segment_name\x27,
        ];

        \$selectColumns = array_map(
            static fn (string \$column, string \$alias): string => sprintf(\x27%s AS %s\x27, \$column, \$alias),
            array_keys(\$columnMap),
            array_values(\$columnMap)
        );

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(...\$selectColumns)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27s\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27s.email_id = e.id\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27, \x27ph.source = \\\x27email\\\x27 and ph.source_id = s.email_id and ph.lead_id = s.lead_id\x27)
            ->addSelect(\x27COUNT(ph.id) AS link_hits\x27);

        if (null !== \$createdByUserId) {
            \$q->andWhere(\x27e.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$createdByUserId);
        }

        \$q->andWhere(\x27s.date_sent BETWEEN :dateFrom AND :dateTo\x27)
            ->setParameter(\x27dateFrom\x27, \$dateFrom->format(\x27Y-m-d H:i:s\x27))
            ->setParameter(\x27dateTo\x27, \$dateTo->format(\x27Y-m-d H:i:s\x27));

        \$companyJoinOnExpr = \x27s.lead_id = cl.lead_id\x27;
        if (empty(\$companyId)) {
            // Must force a one to one relationship when no specific company filter is applied.
            \$companyJoinOnExpr .= \x27 AND cl.is_primary = 1\x27;
        }

        \$q->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27, \$companyJoinOnExpr)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27c\x27, \x27cl.company_id = c.id\x27);

        if (!empty(\$companyId)) {
            \$q->andWhere(\x27cl.company_id = :companyId\x27)
                ->setParameter(\x27companyId\x27, \$companyId);
        }

        \$q->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27ce\x27, \x27s.source = \"campaign.event\" and s.source_id = ce.id\x27)
            ->leftJoin(\x27ce\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27campaign\x27, \x27ce.campaign_id = campaign.id\x27);

        if (null !== \$campaignId) {
            \$q->andWhere(\x27ce.campaign_id = :campaignId\x27)
                ->setParameter(\x27campaignId\x27, \$campaignId);
        }

        \$q->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27ll\x27, \x27s.list_id = ll.id\x27);

        if (null !== \$segmentId) {
            \$sb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
            \$sb->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27lll\x27)
                ->where(
                    \$sb->expr()->and(
                        \$sb->expr()->eq(\x27lll.leadlist_id\x27, \x27:segmentId\x27),
                        \$sb->expr()->eq(\x27lll.lead_id\x27, \x27ph.lead_id\x27),
                        \$sb->expr()->eq(\x27lll.manually_removed\x27, 0)
                    )
                );

            // Filter for both broadcasts and campaign related segments
            \$q->andWhere(
                \$q->expr()->or(
                    \$q->expr()->eq(\x27s.list_id\x27, \x27:segmentId\x27),
                    \$q->expr()->and(
                        \$q->expr()->isNull(\x27s.list_id\x27),
                        sprintf(\x27EXISTS (%s)\x27, \$sb->getSQL())
                    )
                )
            )
                ->setParameter(\x27segmentId\x27, \$segmentId);
        }

        \$q->setMaxResults(\$limit);
        \$q->groupBy(...array_keys(\$columnMap));
        \$q->orderBy(\x27s.id\x27, \x27DESC\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param array<int,int|string>|int|null      \$emailIds
     * @param array<int,int|string>|int|true|null \$listId
     */
    public function getSentStats(\$emailIds, \$listId = null): array
    {
        if (!is_array(\$emailIds)) {
            \$emailIds = [(int) \$emailIds];
        }

        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27s\x27)
            ->where(
                \$q->expr()->in(\x27s.email_id\x27, \$emailIds)
            );

        if (\$listId) {
            \$q->andWhere(\x27s.list_id = :list\x27)
                ->setParameter(\x27list\x27, \$listId);
        }

        \$result = \$q->executeQuery()->fetchAllAssociative();

        // index by lead
        \$stats = [];
        foreach (\$result as \$r) {
            \$stats[\$r[\x27lead_id\x27]] = \$r[\x27lead_id\x27];
        }

        unset(\$result);

        return \$stats;
    }

    /**
     * @param array<int,int|string>|int|null      \$emailIds
     * @param array<int,int|string>|int|true|null \$listId
     * @param bool                                \$combined
     *
     * @return array|int
     */
    public function getSentCount(\$emailIds = null, \$listId = null, ?ChartQuery \$chartQuery = null, \$combined = false)
    {
        return \$this->getStatusCount(\x27is_sent\x27, \$emailIds, \$listId, \$chartQuery, \$combined);
    }

    /**
     * @param array<int,int|string>|int|null \$emailIds
     * @param array<int,int|string>|int|null \$listId
     * @param bool                           \$combined
     *
     * @return array|int
     */
    public function getReadCount(\$emailIds = null, \$listId = null, ?ChartQuery \$chartQuery = null, \$combined = false)
    {
        return \$this->getStatusCount(\x27is_read\x27, \$emailIds, \$listId, \$chartQuery, \$combined);
    }

    /**
     * @param array<int,int|string>|int|null      \$emailIds
     * @param array<int,int|string>|int|true|null \$listId
     * @param bool                                \$combined
     *
     * @return array|int
     */
    public function getFailedCount(\$emailIds = null, \$listId = null, ?ChartQuery \$chartQuery = null, \$combined = false)
    {
        return \$this->getStatusCount(\x27is_failed\x27, \$emailIds, \$listId, \$chartQuery, \$combined);
    }

    /**
     * @param string                              \$column
     * @param array<int,int|string>|int|null      \$emailIds
     * @param array<int,int|string>|int|true|null \$listId
     * @param bool                                \$combined
     *
     * @return array|int
     */
    public function getStatusCount(\$column, \$emailIds = null, \$listId = null, ?ChartQuery \$chartQuery = null, \$combined = false)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(s.id) as count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27s\x27);

        if (\$emailIds) {
            if (!is_array(\$emailIds)) {
                \$emailIds = [(int) \$emailIds];
            }
            \$q->where(
                \$q->expr()->in(\x27s.email_id\x27, \$emailIds)
            );
        }

        if (\$listId) {
            if (!\$combined) {
                if (true === \$listId) {
                    \$q->addSelect(\x27s.list_id\x27)
                        ->groupBy(\x27s.list_id\x27);
                } elseif (is_array(\$listId)) {
                    \$q->andWhere(
                        \$q->expr()->in(\x27s.list_id\x27, \x27:segmentIds\x27)
                    );
                    \$q->setParameter(\x27segmentIds\x27, \$listId, ArrayParameterType::INTEGER);

                    \$q->addSelect(\x27s.list_id\x27)
                        ->groupBy(\x27s.list_id\x27);
                } else {
                    \$q->andWhere(\x27s.list_id = :list_id\x27)
                        ->setParameter(\x27list_id\x27, \$listId);
                }
            } else {
                \$subQ = \$this->getEntityManager()->getConnection()->createQueryBuilder();
                \$subQ->select(\x27null\x27)
                    ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27list\x27)
                    ->andWhere(
                        \$q->expr()->and(
                            \$q->expr()->in(\x27list.leadlist_id\x27, array_map(\x27intval\x27, \$listId)),
                            \$q->expr()->eq(\x27list.lead_id\x27, \x27s.lead_id\x27)
                        )
                    );

                \$q->andWhere(sprintf(\x27EXISTS (%s)\x27, \$subQ->getSQL()));
            }
        }

        if (\x27is_sent\x27 === \$column) {
            \$q->andWhere(\x27s.is_failed = :false\x27)
                ->setParameter(\x27false\x27, false, \x27boolean\x27);
        } else {
            \$q->andWhere(\$column.\x27 = :true\x27)
                ->setParameter(\x27true\x27, true, \x27boolean\x27);
        }

        if (\$chartQuery) {
            if (\x27is_read\x27 === \$column) {
                \$chartQuery->applyDateFilters(\$q, \x27date_read\x27, \x27s\x27);
            } else {
                \$chartQuery->applyDateFilters(\$q, \x27date_sent\x27, \x27s\x27);
            }
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        if ((true === \$listId || is_array(\$listId)) && !\$combined) {
            // Return list group of counts
            \$byList = [];
            foreach (\$results as \$result) {
                \$byList[\$result[\x27list_id\x27]] = \$result[\x27count\x27];
            }

            return \$byList;
        }

        return (isset(\$results[0])) ? \$results[0][\x27count\x27] : 0;
    }

    /**
     * @param array<int,int|string>|int \$emailIds
     */
    public function getOpenedRates(\$emailIds, ?\\DateTime \$fromDate = null): array
    {
        \$inIds = (!is_array(\$emailIds)) ? [\$emailIds] : \$emailIds;

        \$sq = \$this->_em->getConnection()->createQueryBuilder();
        \$sq->select(\x27e.email_id, count(e.id) as the_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27e\x27)
            ->where(
                \$sq->expr()->and(
                    \$sq->expr()->eq(\x27e.is_failed\x27, \x27:false\x27),
                    \$sq->expr()->in(\x27e.email_id\x27, \$inIds)
                )
            )->setParameter(\x27false\x27, false, \x27boolean\x27);

        if (null !== \$fromDate) {
            // make sure the date is UTC
            \$dt = new DateTimeHelper(\$fromDate);
            \$sq->andWhere(
                \$sq->expr()->gte(\x27e.date_sent\x27, \$sq->expr()->literal(\$dt->toUtcString()))
            );
        }
        \$sq->groupBy(\x27e.email_id\x27);

        // get a total number of sent emails first
        \$totalCounts = \$sq->executeQuery()->fetchAllAssociative();

        \$return = [];
        foreach (\$inIds as \$id) {
            \$return[\$id] = [
                \x27totalCount\x27 => 0,
                \x27readCount\x27  => 0,
                \x27readRate\x27   => 0,
            ];
        }

        foreach (\$totalCounts as \$t) {
            if (null != \$t[\x27email_id\x27]) {
                \$return[\$t[\x27email_id\x27]][\x27totalCount\x27] = (int) \$t[\x27the_count\x27];
            }
        }

        // now get a read count
        \$sq->andWhere(\x27e.is_read = :true\x27)
            ->setParameter(\x27true\x27, true, \x27boolean\x27);
        \$readCounts = \$sq->executeQuery()->fetchAllAssociative();

        foreach (\$readCounts as \$r) {
            \$return[\$r[\x27email_id\x27]][\x27readCount\x27] = (int) \$r[\x27the_count\x27];
            \$return[\$r[\x27email_id\x27]][\x27readRate\x27]  = (\$return[\$r[\x27email_id\x27]][\x27totalCount\x27]) ?
                round((\$r[\x27the_count\x27] / \$return[\$r[\x27email_id\x27]][\x27totalCount\x27]) * 100, 2) :
                0;
        }

        return (!is_array(\$emailIds)) ? \$return[\$emailIds] : \$return;
    }

    /**
     * @param array<int,int|string>|int \$emailIds
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOpenedStatIds(\$emailIds = null, \$listId = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27s.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27s\x27);

        if (\$emailIds) {
            if (!is_array(\$emailIds)) {
                \$emailIds = [(int) \$emailIds];
            }
            \$q->where(
                \$q->expr()->in(\x27s.email_id\x27, \$emailIds)
            );
        }

        \$q->andWhere(\x27open_count > 0\x27);

        if (\$listId) {
            \$q->andWhere(\x27s.list_id = \x27.(int) \$listId);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a lead\x27s email stat.
     *
     * @param int \$leadId
     *
     * @return array
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getLeadStats(\$leadId, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27s\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27s.email_id = e.id\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27email_copies\x27, \x27ec\x27, \x27s.copy_id = ec.id\x27);

        if (\$leadId) {
            \$query->andWhere(\x27s.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$leadId);
        }

        if (!empty(\$options[\x27basic_select\x27])) {
            \$query->select(
                \x27s.email_id, s.id, s.date_read as dateRead, s.date_sent as dateSent, e.subject, e.name as email_name, s.is_read as isRead, s.is_failed as isFailed, ec.subject as storedSubject\x27
            );
        } else {
            \$query->select(
                \x27s.email_id, s.id, s.date_read as dateRead, s.date_sent as dateSent,e.subject, e.name as email_name, s.is_read as isRead, s.is_failed as isFailed, s.viewed_in_browser as viewedInBrowser, s.retry_count as retryCount, s.list_id, l.name as list_name, s.tracking_hash as idHash, s.open_details as openDetails, ec.subject as storedSubject, s.lead_id\x27
            )
                ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27l\x27, \x27s.list_id = l.id\x27);
        }

        \$timestampColumn = \x27s.date_sent\x27;

        if (isset(\$options[\x27state\x27])) {
            \$state = \$options[\x27state\x27];
            if (\x27read\x27 == \$state) {
                \$timestampColumn = \x27s.date_read\x27;
                \$query->andWhere(
                    \$query->expr()->eq(\x27s.is_read\x27, 1)
                );
            } elseif (\x27failed\x27 == \$state) {
                \$query->andWhere(
                    \$query->expr()->eq(\x27s.is_failed\x27, 1)
                );
            }
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->or(
                    \$query->expr()->like(\x27ec.subject\x27, \x27:search\x27),
                    \$query->expr()->like(\x27e.subject\x27, \x27:search\x27),
                    \$query->expr()->like(\x27e.name\x27, \x27:search\x27)
                )
            )->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        if (isset(\$options[\x27fromDate\x27]) && \$options[\x27fromDate\x27]) {
            \$dt = new DateTimeHelper(\$options[\x27fromDate\x27]);
            \$query->andWhere(
                \$query->expr()->gte(\$timestampColumn, \x27:fromDate\x27)
            )->setParameter(\x27fromDate\x27, \$dt->toUtcString());
        }

        \$timeToReadParser = function (&\$stat): void {
            \$dateSent = new DateTimeHelper(\$stat[\x27dateSent\x27]);
            if (!empty(\$stat[\x27dateSent\x27]) && !empty(\$stat[\x27dateRead\x27])) {
                \$stat[\x27timeToRead\x27] = \$dateSent->getDiff(\$stat[\x27dateRead\x27]);
            } else {
                \$stat[\x27timeToRead\x27] = false;
            }
        };

        return \$this->getTimelineResults(
            \$query,
            \$options,
            \x27storedSubject, e.subject\x27,
            \$timestampColumn,
            [\x27openDetails\x27],
            [\x27dateRead\x27, \x27dateSent\x27],
            \$timeToReadParser,
            \x27s.id\x27
        );
    }

    /**
     * Get counts for Sent, Read and Failed emails.
     *
     * @param QueryBuilder \$query
     *
     * @return array
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getIgnoredReadFailed(\$query = null)
    {
        \$query->select(\x27count(es.id) as sent, count(CASE WHEN es.is_read THEN 1 ELSE null END) as \"read\", count(CASE WHEN es.is_failed THEN 1 ELSE null END) as failed\x27);

        \$results = \$query->executeQuery()->fetchAssociative();

        if (\$results) {
            \$results[\x27ignored\x27] = \$results[\x27sent\x27] - \$results[\x27read\x27] - \$results[\x27failed\x27];
            unset(\$results[\x27sent\x27]);
        } else {
            \$results[\x27ignored\x27] = \$results[\x27sent\x27] = \$results[\x27read\x27] = \$results[\x27failed\x27]  = 0;
        }

        return \$results;
    }

    /**
     * Get pie graph data for Sent, Read and Failed email count.
     *
     * @param QueryBuilder \$query
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getMostEmails(\$query, \$limit = 10, \$offset = 0): array
    {
        \$query
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get sent counts based grouped by email Id.
     *
     * @param array \$emailIds
     */
    public function getSentCounts(\$emailIds = [], ?\\DateTime \$fromDate = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27e.email_id, count(e.id) as sentcount\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27e\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->in(\x27e.email_id\x27, \$emailIds),
                    \$q->expr()->eq(\x27e.is_failed\x27, \x27:false\x27)
                )
            )->setParameter(\x27false\x27, false, \x27boolean\x27);

        if (null !== \$fromDate) {
            // make sure the date is UTC
            \$dt = new DateTimeHelper(\$fromDate);
            \$q->andWhere(
                \$q->expr()->gte(\x27e.date_read\x27, \$q->expr()->literal(\$dt->toUtcString()))
            );
        }
        \$q->groupBy(\x27e.email_id\x27);

        // get a total number of sent emails first
        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$counts = [];

        foreach (\$results as \$r) {
            \$counts[\$r[\x27email_id\x27]] = \$r[\x27sentcount\x27];
        }

        return \$counts;
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27email_stats\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    /**
     * Delete a stat.
     */
    public function deleteStat(\$id): void
    {
        \$this->getEntityManager()->getConnection()->delete(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, [\x27id\x27 => (int) \$id]);
    }

    public function deleteStats(array \$ids): void
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->delete(MAUTIC_TABLE_PREFIX.\x27email_stats\x27)
            ->where(
                \$qb->expr()->in(\x27id\x27, \$ids)
            )
            ->executeStatement();
    }

    public function getTableAlias(): string
    {
        return \x27s\x27;
    }

    /**
     * @return array
     */
    public function findContactEmailStats(\$leadId, \$emailId)
    {
        return \$this->createQueryBuilder(\x27s\x27)
            ->where(\x27IDENTITY(s.lead) = :leadId AND IDENTITY(s.email) =  :emailId\x27)
            ->setParameter(\x27leadId\x27, (int) \$leadId)
            ->setParameter(\x27emailId\x27, (int) \$emailId)
            ->getQuery()
            ->getResult();
    }

    public function checkContactSentEmail(int \$contactId, int \$emailId): bool
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27s\x27);
        \$query->select(\x271\x27)
            ->where(\x27s.email_id = :emailId\x27)
            ->andWhere(\x27s.lead_id = :contactId\x27)
            ->andWhere(\x27is_failed = 0\x27)
            ->setParameter(\x27emailId\x27, \$emailId)
            ->setParameter(\x27contactId\x27, \$contactId)
            ->setMaxResults(1);

        return (bool) \$query->executeQuery()->fetchOne();
    }

    /**
     * @return array Formatted as [contactId => sentCount]
     */
    public function getSentCountForContacts(array \$contacts, \$emailId): array
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27s\x27);
        \$query->select(\x27count(s.id) as sent_count, s.lead_id\x27)
            ->where(\x27s.email_id = :email\x27)
            ->andWhere(\x27s.lead_id in (:contacts)\x27)
            ->andWhere(\x27s.is_failed = 0\x27)
            ->setParameter(\x27email\x27, \$emailId)
            ->setParameter(\x27contacts\x27, \$contacts, ArrayParameterType::INTEGER)
            ->groupBy(\x27s.lead_id\x27);

        \$results = \$query->executeQuery()->fetchAllAssociative();

        \$contacts = [];
        foreach (\$results as \$result) {
            \$contacts[\$result[\x27lead_id\x27]] = \$result[\x27sent_count\x27];
        }

        return \$contacts;
    }

    /**
     * @param array<int> \$contacts
     *
     * @return array<int, array<string, int|float>>
     *
     * @throws Exception
     */
    public function getStatsSummaryForContacts(array \$contacts): array
    {
        \$queryBuilder               = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$subQueryBuilder            = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$leadAlias     = \x27l\x27; // leads
        \$statsAlias    = \x27es\x27; // email_stats
        \$subQueryAlias = \x27sq\x27; // sub query
        \$cutAlias      = \x27cut\x27; // channel_url_trackables
        \$pageHitsAlias = \x27ph\x27; // page_hits

        // use sub query to get page hits for and unique page hits selected contacts
        \$subQueryBuilder->select(
            \"COUNT({\$pageHitsAlias}.id) AS hits\",
            \"COUNT(DISTINCT({\$pageHitsAlias}.redirect_id)) AS unique_hits\",
            \"{\$cutAlias}.channel_id\",
            \"{\$pageHitsAlias}.lead_id\"
        )
            ->from(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \$cutAlias)
            ->join(
                \$cutAlias,
                MAUTIC_TABLE_PREFIX.\x27page_hits\x27,
                \$pageHitsAlias,
                \"{\$cutAlias}.redirect_id = {\$pageHitsAlias}.redirect_id AND {\$cutAlias}.channel_id = {\$pageHitsAlias}.source_id\"
            )
            ->where(\"{\$cutAlias}.channel = \x27email\x27 AND {\$pageHitsAlias}.source = \x27email\x27\")
            ->andWhere(\"{\$pageHitsAlias}.lead_id in (:contacts)\")
            ->setParameter(\x27contacts\x27, \$contacts, ArrayParameterType::INTEGER)
            ->groupBy(\"{\$cutAlias}.channel_id, {\$pageHitsAlias}.lead_id\");

        // main query
        \$queryBuilder->select(
            \"{\$leadAlias}.id AS `lead_id`\",
            \"COUNT({\$statsAlias}.id) AS `sent_count`\",
            \"SUM(IF({\$statsAlias}.is_read IS NULL, 0, {\$statsAlias}.is_read)) AS `read_count`\",
            \"SUM(IF({\$subQueryAlias}.hits is NULL, 0, 1)) AS `clicked_through_count`\",
        )->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \$statsAlias)
            ->rightJoin(
                \$statsAlias,
                MAUTIC_TABLE_PREFIX.\x27leads\x27,
                \$leadAlias,
                \"{\$statsAlias}.lead_id=l.id\"
            )->leftJoin(
                \$statsAlias,
                \"({\$subQueryBuilder->getSQL()})\",
                \$subQueryAlias,
                \"{\$statsAlias}.email_id = {\$subQueryAlias}.channel_id AND {\$statsAlias}.lead_id = {\$subQueryAlias}.lead_id\"
            )->andWhere(\"{\$leadAlias}.id in (:contacts)\")
            ->setParameter(\x27contacts\x27, \$contacts, ArrayParameterType::INTEGER)
            ->groupBy(\"{\$leadAlias}.id\");

        \$results = \$queryBuilder->executeQuery()->fetchAllAssociative();

        \$contacts = [];
        foreach (\$results as \$result) {
            \$sentCount    = (int) \$result[\x27sent_count\x27];
            \$readCount    = (int) \$result[\x27read_count\x27];
            \$clickedCount = (int) \$result[\x27clicked_through_count\x27];

            \$contacts[(int) \$result[\x27lead_id\x27]] = [
                \x27sent_count\x27              => \$sentCount,
                \x27read_count\x27              => \$readCount,
                \x27clicked_count\x27           => \$clickedCount,
                \x27open_rate\x27               => round(\$sentCount > 0 ? (\$readCount / \$sentCount) : 0, 4),
                \x27click_through_rate\x27      => round(\$sentCount > 0 ? (\$clickedCount / \$sentCount) : 0, 4),
                \x27click_through_open_rate\x27 => round(\$readCount > 0 ? (\$clickedCount / \$readCount) : 0, 4),
            ];
        }

        return \$contacts;
    }

    /**
     * @param array<int> \$eventIds
     *
     * @return array<int, array{
     *   sent_count: int,
     *   read_count: int,
     *   clicked_count: int,
     *   open_rate: float,
     *   click_through_rate: float,
     *   click_through_open_rate: float
     * }>
     */
    public function getStatsSummaryForCampaignEvents(array \$eventIds): array
    {
        \$queryBuilder    = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$subQueryBuilder = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$eventAlias     = \x27e\x27;  // campaign events
        \$statsAlias     = \x27es\x27; // email_stats
        \$subQueryAlias  = \x27sq\x27; // sub query
        \$pageHitsAlias  = \x27ph\x27;  // page_hits

        // sub query to get page hits for emails sent through campaign events
        \$subQueryBuilder->select(
            \"{\$statsAlias}.id AS stat_id\",
            \"COUNT(DISTINCT {\$pageHitsAlias}.id) AS hits\"
        )
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \$statsAlias)
            ->join(
                \$statsAlias,
                MAUTIC_TABLE_PREFIX.\x27page_hits\x27,
                \$pageHitsAlias,
                \"{\$pageHitsAlias}.email_id = {\$statsAlias}.email_id AND {\$pageHitsAlias}.lead_id = {\$statsAlias}.lead_id\"
            )
            ->where(\"{\$pageHitsAlias}.source = \x27email\x27\")
            ->andWhere(\"{\$statsAlias}.source = \x27campaign.event\x27 AND {\$statsAlias}.source_id IN (:events)\")
            ->setParameter(\x27events\x27, \$eventIds, ArrayParameterType::INTEGER)
            ->groupBy(\"{\$statsAlias}.id\");

        // main query
        \$queryBuilder->select(
            \"{\$eventAlias}.id AS `event_id`\",
            \"COUNT({\$statsAlias}.id) AS `sent_count`\",
            \"SUM(IF({\$statsAlias}.is_read IS NULL, 0, {\$statsAlias}.is_read)) AS `read_count`\",
            \"COUNT(DISTINCT CASE WHEN {\$subQueryAlias}.hits > 0 THEN {\$statsAlias}.id END) AS `clicked_through_count`\"
        )->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \$statsAlias)
            ->rightJoin(
                \$statsAlias,
                MAUTIC_TABLE_PREFIX.\x27campaign_events\x27,
                \$eventAlias,
                \"{\$statsAlias}.source_id = {\$eventAlias}.id AND {\$statsAlias}.source = \x27campaign.event\x27\"
            )->leftJoin(
                \$statsAlias,
                \"({\$subQueryBuilder->getSQL()})\",
                \$subQueryAlias,
                \"{\$statsAlias}.id = {\$subQueryAlias}.stat_id\"
            )->andWhere(\"{\$eventAlias}.id IN (:events)\")
            ->setParameter(\x27events\x27, \$eventIds, ArrayParameterType::INTEGER)
            ->groupBy(\"{\$eventAlias}.id\");

        \$results = \$queryBuilder->executeQuery()->fetchAllAssociative();

        \$events = [];
        foreach (\$results as \$result) {
            \$sentCount    = (int) \$result[\x27sent_count\x27];
            \$readCount    = (int) \$result[\x27read_count\x27];
            \$clickedCount = (int) \$result[\x27clicked_through_count\x27];

            \$events[(int) \$result[\x27event_id\x27]] = [
                \x27sent_count\x27              => \$sentCount,
                \x27read_count\x27              => \$readCount,
                \x27clicked_count\x27           => \$clickedCount,
                \x27open_rate\x27               => round(\$sentCount > 0 ? (\$readCount / \$sentCount) : 0, 4),
                \x27click_through_rate\x27      => round(\$sentCount > 0 ? (\$clickedCount / \$sentCount) : 0, 4),
                \x27click_through_open_rate\x27 => round(\$readCount > 0 ? (\$clickedCount / \$readCount) : 0, 4),
            ];
        }

        return \$events;
    }

    /**
     * @param array<int|string> \$emailsIds
     * @param array<int>        \$eventsIds
     *
     * @return array<int, array<string, int|string>>
     *
     * @throws Exception
     */
    public function getStatsSummaryByCountry(\\DateTimeImmutable \$dateFrom, \\DateTimeImmutable \$dateTo, array \$emailsIds, string \$sourceType = \x27email\x27, array \$eventsIds = []): array
    {
        \$queryBuilder               = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$subQueryBuilder            = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$leadAlias     = \x27l\x27; // leads
        \$statsAlias    = \x27es\x27; // email_stats
        \$subQueryAlias = \x27sq\x27; // sub query
        \$cutAlias      = \x27cut\x27; // channel_url_trackables
        \$pageHitsAlias = \x27ph\x27; // page_hits

        // use sub query to get page hits for and unique page hits selected contacts
        \$subQueryBuilder->select(
            \"COUNT({\$pageHitsAlias}.id) AS hits\",
            \"COUNT(DISTINCT({\$pageHitsAlias}.redirect_id)) AS unique_hits\",
            \"{\$cutAlias}.channel_id\",
            \"{\$pageHitsAlias}.lead_id\"
        )
            ->from(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \$cutAlias)
            ->join(
                \$cutAlias,
                MAUTIC_TABLE_PREFIX.\x27page_hits\x27,
                \$pageHitsAlias,
                \"{\$cutAlias}.redirect_id = {\$pageHitsAlias}.redirect_id AND {\$cutAlias}.channel_id = {\$pageHitsAlias}.source_id\"
            )
            ->where(\"{\$cutAlias}.channel = \x27email\x27 AND {\$pageHitsAlias}.source = \x27email\x27\")
            ->andWhere(\"{\$cutAlias}.channel_id in (:emails)\")
            ->groupBy(\"{\$cutAlias}.channel_id, {\$pageHitsAlias}.lead_id\");

        // main query
        \$queryBuilder->addSelect(
            \"COUNT({\$statsAlias}.id) AS `sent_count`\",
            \"SUM(IF({\$statsAlias}.is_read IS NULL, 0, {\$statsAlias}.is_read)) AS `read_count`\",
            \"SUM(IF({\$subQueryAlias}.hits is NULL, 0, 1)) AS `clicked_through_count`\",
        )->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \$statsAlias)
            ->rightJoin(
                \$statsAlias,
                MAUTIC_TABLE_PREFIX.\x27leads\x27,
                \$leadAlias,
                \"{\$statsAlias}.lead_id=l.id\"
            )->leftJoin(
                \$statsAlias,
                \"({\$subQueryBuilder->getSQL()})\",
                \$subQueryAlias,
                \"{\$statsAlias}.email_id = {\$subQueryAlias}.channel_id AND {\$statsAlias}.lead_id = {\$subQueryAlias}.lead_id\"
            );

        switch (\$sourceType) {
            case \x27campaign\x27:
                \$queryBuilder->addSelect(\"{\$leadAlias}.country AS `country`\")
                    ->andWhere(\"{\$statsAlias}.source_id in (:events)\")
                    ->andWhere(\"{\$statsAlias}.source = :source\")
                    ->setParameter(\x27emails\x27, \$emailsIds, ArrayParameterType::INTEGER)
                    ->setParameter(\x27events\x27, \$eventsIds, ArrayParameterType::INTEGER)
                    ->setParameter(\x27source\x27, \x27campaign.event\x27);
                break;
            case \x27email\x27:
                \$queryBuilder->addSelect(\"{\$leadAlias}.country AS `country`\")
                    ->andWhere(\"{\$statsAlias}.email_id in (:emails)\")
                    ->setParameter(\x27emails\x27, \$emailsIds, ArrayParameterType::INTEGER);
        }

        \$queryBuilder->groupBy(\"{\$leadAlias}.country\")
                    ->orderBy(\"{\$leadAlias}.country\", \x27ASC\x27);
        \$queryBuilder->andWhere(\"{\$statsAlias}.date_sent BETWEEN :dateFrom AND :dateTo\");
        \$queryBuilder->setParameter(\x27dateFrom\x27, \$dateFrom->format(DateTimeHelper::FORMAT_DB));
        \$queryBuilder->setParameter(\x27dateTo\x27, \$dateTo->setTime(23, 59, 59)->format(\x27Y-m-d H:i:s\x27));

        return \$queryBuilder->executeQuery()->fetchAllAssociative();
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
        return "@bundles/EmailBundle/Entity/StatRepository.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/StatRepository.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/StatRepository.php");
    }
}
