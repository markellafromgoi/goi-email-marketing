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

/* @bundles/EmailBundle/Entity/EmailRepository.php */
class __TwigTemplate_b7d8ab9b24a1e36cdb4427e77eb0686a extends Template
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

use Doctrine\\DBAL\\Exception;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\Query;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\ChannelBundle\\Entity\\MessageQueue;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Email>
 */
class EmailRepository extends CommonRepository
{
    use ProjectRepositoryTrait;
    public const EMAILS_PREFIX        = \x27e\x27;

    public const DNC_PREFIX           = \x27dnc\x27;

    public const TRACKABLE_PREFIX     = \x27tr\x27;

    public const REDIRECT_PREFIX      = \x27pr\x27;

    /**
     * Get an array of do not email.
     *
     * @param array \$leadIds
     */
    public function getDoNotEmailList(\$leadIds = []): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27l.id, l.email\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27)
            ->leftJoin(\x27dnc\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = dnc.lead_id\x27)
            ->where(\$q->expr()->eq(\x27dnc.channel\x27, \$q->expr()->literal(\x27email\x27)))
            ->andWhere(\$q->expr()->neq(\x27l.email\x27, \$q->expr()->literal(\x27\x27)));

        if (\$leadIds) {
            \$q->andWhere(
                \$q->expr()->in(\x27l.id\x27, \$leadIds)
            );
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$dnc = [];
        foreach (\$results as \$r) {
            \$dnc[\$r[\x27id\x27]] = strtolower(\$r[\x27email\x27]);
        }

        return \$dnc;
    }

    /**
     * Check to see if an email is set as do not contact.
     *
     * @param string \$email
     *
     * @return false|array{id: numeric-string, unsubscribed: bool, bounced: bool, manual: bool, comments: string}
     */
    public function checkDoNotEmail(\$email)
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27dnc.*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27)
            ->leftJoin(\x27dnc\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = dnc.lead_id\x27)
            ->where(\$q->expr()->eq(\x27dnc.channel\x27, \$q->expr()->literal(\x27email\x27)))
            ->andWhere(\x27l.email = :email\x27)
            ->setParameter(\x27email\x27, \$email);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$dnc     = count(\$results) ? \$results[0] : null;

        if (null === \$dnc) {
            return false;
        }

        \$dnc[\x27reason\x27] = (int) \$dnc[\x27reason\x27];

        return [
            \x27id\x27           => \$dnc[\x27id\x27],
            \x27unsubscribed\x27 => (DoNotContact::UNSUBSCRIBED === \$dnc[\x27reason\x27]),
            \x27bounced\x27      => (DoNotContact::BOUNCED === \$dnc[\x27reason\x27]),
            \x27manual\x27       => (DoNotContact::MANUAL === \$dnc[\x27reason\x27]),
            \x27comments\x27     => \$dnc[\x27comments\x27],
        ];
    }

    /**
     * Delete DNC row.
     *
     * @param int \$id
     */
    public function deleteDoNotEmailEntry(\$id): void
    {
        \$this->getEntityManager()->getConnection()->delete(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, [\x27id\x27 => (int) \$id]);
    }

    /**
     * Get a list of entities.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this->getEntityManager()
            ->createQueryBuilder()
            ->select(\x27e\x27)
            ->from(Email::class, \x27e\x27, \x27e.id\x27);
        if (empty(\$args[\x27iterable_mode\x27])) {
            \$q->leftJoin(\x27e.category\x27, \x27c\x27);

            if (empty(\$args[\x27ignoreListJoin\x27]) && (!isset(\$args[\x27email_type\x27]) || \x27list\x27 == \$args[\x27email_type\x27])) {
                \$q->leftJoin(\x27e.lists\x27, \x27l\x27);
            }
        }

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * Get amounts of sent and read emails.
     *
     * @return array
     */
    public function getSentReadCount()
    {
        // Get entities
        \$q = \$this->getEntityManager()->createQueryBuilder();
        \$q->select(\x27SUM(e.sentCount) as sent_count, SUM(e.readCount) as read_count\x27)
            ->from(Email::class, \x27e\x27);
        \$results = \$q->getQuery()->getSingleResult(Query::HYDRATE_ARRAY);

        if (!isset(\$results[\x27sent_count\x27])) {
            \$results[\x27sent_count\x27] = 0;
        }
        if (!isset(\$results[\x27read_count\x27])) {
            \$results[\x27read_count\x27] = 0;
        }

        return \$results;
    }

    /**
     * @param int            \$emailId
     * @param int[]|null     \$variantIds
     * @param int[]|null     \$listIds
     * @param bool           \$countOnly
     * @param int|null       \$limit
     * @param int|null       \$minContactId
     * @param int|null       \$maxContactId
     * @param bool           \$countWithMaxMin
     * @param \\DateTime|null \$maxDate
     *
     * @return QueryBuilder|int|array
     */
    public function getEmailPendingQuery(
        \$emailId,
        \$variantIds = null,
        \$listIds = null,
        \$countOnly = false,
        \$limit = null,
        \$minContactId = null,
        \$maxContactId = null,
        \$countWithMaxMin = false,
        \$maxDate = null,
        ?int \$maxThreads = null,
        ?int \$threadId = null,
        ?\\DateTimeInterface \$sendStopDate = null,
    ) {
        // Do not include leads in the do not contact table
        \$dncQb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$dncQb->select(\x27dnc.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27)
            ->where(
                \$dncQb->expr()->and(
                    \$dncQb->expr()->eq(\x27dnc.lead_id\x27, \x27l.id\x27),
                    \$dncQb->expr()->eq(\x27dnc.channel\x27, \$dncQb->expr()->literal(\x27email\x27))
                ));

        // Do not include contacts where the message is pending in the message queue
        \$mqQb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$mqQb->select(\x27mq.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27message_queue\x27, \x27mq\x27)
            ->where(
                \$mqQb->expr()->and(
                    \$mqQb->expr()->eq(\x27mq.lead_id\x27, \x27l.id\x27),
                    \$mqQb->expr()->neq(\x27mq.status\x27, \$mqQb->expr()->literal(MessageQueue::STATUS_SENT)),
                    \$mqQb->expr()->eq(\x27mq.channel\x27, \$mqQb->expr()->literal(\x27email\x27))
                )
            );

        // Do not include leads that have already been emailed
        \$statQb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$statQb->select(\x27stat.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27stat\x27);

        \$statQb->andWhere(\$statQb->expr()->isNotNull(\x27stat.lead_id\x27));

        if (\$variantIds) {
            if (!in_array(\$emailId, \$variantIds)) {
                \$variantIds[] = (string) \$emailId;
            }
            \$statQb->andWhere(\$statQb->expr()->in(\x27stat.email_id\x27, \$variantIds));
            \$mqQb->andWhere(\$mqQb->expr()->in(\x27mq.channel_id\x27, \$variantIds));
        } else {
            \$statQb->andWhere(\$statQb->expr()->eq(\x27stat.email_id\x27, (int) \$emailId));
            \$mqQb->andWhere(\$mqQb->expr()->eq(\x27mq.channel_id\x27, (int) \$emailId));
        }

        // Only include those who belong to the associated lead lists
        if (is_null(\$listIds)) {
            // Get a list of lists associated with this email
            \$lists = \$this->getEntityManager()->getConnection()->createQueryBuilder()
                ->select(\x27el.leadlist_id\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27email_list_xref\x27, \x27el\x27)
                ->where(\x27el.email_id = \x27.(int) \$emailId)
                ->executeQuery()
                ->fetchAllAssociative();

            \$listIds = array_column(\$lists, \x27leadlist_id\x27);

            if (empty(\$listIds)) {
                // Prevent fatal error
                return (\$countOnly) ? 0 : [];
            }
        } elseif (!is_array(\$listIds)) {
            \$listIds = [\$listIds];
        }

        // Main query
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        // Only include those in associated segments
        \$segmentQb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$segmentQb->select(\x27ll.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27ll\x27)
            ->where(
                \$segmentQb->expr()->and(
                    \$segmentQb->expr()->eq(\x27ll.lead_id\x27, \x27l.id\x27),
                    \$segmentQb->expr()->in(\x27ll.leadlist_id\x27, \$listIds),
                    \$segmentQb->expr()->eq(\x27ll.manually_removed\x27, \x27:false\x27)
                )
            );

        if (null !== \$maxDate) {
            \$segmentQb->andWhere(\$segmentQb->expr()->lte(\x27ll.date_added\x27, \x27:max_date\x27));
            \$segmentQb->setParameter(\x27max_date\x27, \$maxDate, \\Doctrine\\DBAL\\Types\\Types::DATETIME_MUTABLE);
        }

        if (\$sendStopDate) {
            \$segmentQb->andWhere(\$segmentQb->expr()->lt(\x27ll.date_added\x27, \x27:sendStopDate\x27));
            \$q->setParameter(\x27sendStopDate\x27, (new DateTimeHelper(\$sendStopDate))->toUtcString());
        }

        if (\$countOnly) {
            \$q->select(\x27count(*) as count\x27);
            if (\$countWithMaxMin) {
                \$q->addSelect(\x27MIN(l.id) as min_id, MAX(l.id) as max_id\x27);
            }
        } else {
            \$q->select(\x27l.*\x27);
        }

        \$q->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->andWhere(sprintf(\x27l.id IN (%s)\x27, \$segmentQb->getSQL()))
            ->andWhere(sprintf(\x27l.id NOT IN (%s)\x27, \$dncQb->getSQL()))
            ->andWhere(sprintf(\x27l.id NOT IN (%s)\x27, \$statQb->getSQL()))
            ->andWhere(sprintf(\x27l.id NOT IN (%s)\x27, \$mqQb->getSQL()))
            ->setParameter(\x27false\x27, false, \x27boolean\x27);

        \$excludedListQb = \$this->getExcludedListQuery((int) \$emailId);

        if (\$excludedListQb) {
            \$q->andWhere(sprintf(\x27l.id NOT IN (%s)\x27, \$excludedListQb->getSQL()));
        }

        // Do not include leads which are not subscribed to the category set for email.
        \$unsubscribeLeadsQb = \$this->getCategoryUnsubscribedLeadsQuery((int) \$emailId);
        \$q->andWhere(sprintf(\x27l.id NOT IN (%s)\x27, \$unsubscribeLeadsQb->getSQL()));

        \$q = \$this->setMinMaxIds(\$q, \x27l.id\x27, \$minContactId, \$maxContactId);

        // Has an email
        \$q->andWhere(
            \$q->expr()->and(
                \$q->expr()->isNotNull(\x27l.email\x27),
                \$q->expr()->neq(\x27l.email\x27, \$q->expr()->literal(\x27\x27))
            )
        );

        if (\$threadId && \$maxThreads) {
            if (\$threadId <= \$maxThreads) {
                \$q->andWhere(\x27MOD((l.id + :threadShift), :maxThreads) = 0\x27)
                        ->setParameter(\x27threadShift\x27, \$threadId - 1, \\Doctrine\\DBAL\\ParameterType::INTEGER)
                        ->setParameter(\x27maxThreads\x27, \$maxThreads, \\Doctrine\\DBAL\\ParameterType::INTEGER);
            }
        }

        if (!empty(\$limit)) {
            \$q->setFirstResult(0)
                ->setMaxResults(\$limit);
        }

        return \$q;
    }

    /**
     * @param int        \$emailId
     * @param int[]|null \$variantIds
     * @param int[]|null \$listIds
     * @param bool       \$countOnly
     * @param int|null   \$limit
     * @param int|null   \$minContactId
     * @param int|null   \$maxContactId
     * @param bool       \$countWithMaxMin
     *
     * @return array|int
     */
    public function getEmailPendingLeads(
        \$emailId,
        \$variantIds = null,
        \$listIds = null,
        \$countOnly = false,
        \$limit = null,
        \$minContactId = null,
        \$maxContactId = null,
        \$countWithMaxMin = false,
        ?int \$maxThreads = null,
        ?int \$threadId = null,
        ?\\DateTimeInterface \$sendStopDate = null,
    ) {
        \$q = \$this->getEmailPendingQuery(
            \$emailId,
            \$variantIds,
            \$listIds,
            \$countOnly,
            \$limit,
            \$minContactId,
            \$maxContactId,
            \$countWithMaxMin,
            null,
            \$maxThreads,
            \$threadId,
            \$sendStopDate
        );

        if (!\$q instanceof QueryBuilder) {
            return \$q;
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        if (\$countOnly && \$countWithMaxMin) {
            // returns array in format [\x27count\x27 => #, [\x27min_id\x27 => #, \x27max_id\x27 => #]]
            return \$results[0];
        } elseif (\$countOnly) {
            return (isset(\$results[0])) ? \$results[0][\x27count\x27] : 0;
        }
        \$leads = [];
        foreach (\$results as \$r) {
            \$leads[\$r[\x27id\x27]] = \$r;
        }

        return \$leads;
    }

    /**
     * @param string|array<int|string> \$search
     * @param int                      \$limit
     * @param int                      \$start
     * @param bool                     \$viewOther
     * @param bool                     \$topLevel
     * @param string|null              \$emailType
     * @param int|null                 \$variantParentId
     *
     * @return array
     */
    public function getEmailList(\$search = \x27\x27, \$limit = 10, \$start = 0, \$viewOther = false, \$topLevel = false, \$emailType = null, array \$ignoreIds = [], \$variantParentId = null)
    {
        \$q = \$this->createQueryBuilder(\x27e\x27);
        \$q->select(\x27partial e.{id, subject, name, language}\x27);

        if (!empty(\$search)) {
            if (is_array(\$search)) {
                \$search = array_map(\x27intval\x27, \$search);
                \$q->andWhere(\$q->expr()->in(\x27e.id\x27, \x27:search\x27))
                    ->setParameter(\x27search\x27, \$search);
            } else {
                \$q->andWhere(\$q->expr()->like(\x27e.name\x27, \x27:search\x27))
                    ->setParameter(\x27search\x27, \"%{\$search}%\");
            }
        }

        if (!\$viewOther) {
            \$q->andWhere(\$q->expr()->eq(\x27e.createdBy\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, \$this->currentUser->getId());
        }

        if (\$topLevel) {
            // BC layer
            if (true === \$topLevel || \x271\x27 === \$topLevel) {
                \$topLevel = [\x27variant\x27, \x27translation\x27];
            } elseif (is_string(\$topLevel)) {
                \$topLevel = [\$topLevel];
            }

            foreach (\$topLevel as \$type) {
                match (\$type) {
                    \x27variant\x27     => \$q->andWhere(\$q->expr()->isNull(\x27e.variantParent\x27)),
                    \x27translation\x27 => \$q->andWhere(\$q->expr()->isNull(\x27e.translationParent\x27)),
                    default       => null, // BC: ignore unknown values
                };
            }
        }

        if (\$variantParentId) {
            \$q->andWhere(
                \$q->expr()->andX(
                    \$q->expr()->eq(\x27IDENTITY(e.variantParent)\x27, (int) \$variantParentId),
                    \$q->expr()->eq(\x27e.id\x27, (int) \$variantParentId)
                )
            );
        }

        if (!empty(\$ignoreIds)) {
            \$q->andWhere(\$q->expr()->notIn(\x27e.id\x27, \x27:emailIds\x27))
                ->setParameter(\x27emailIds\x27, \$ignoreIds);
        }

        if (!empty(\$emailType)) {
            \$q->andWhere(
                \$q->expr()->eq(\x27e.emailType\x27, \$q->expr()->literal(\$emailType))
            );
        }

        \$q->orderBy(\x27e.name\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * @return array<string, int>
     */
    public function getSentReadNotReadCount(QueryBuilder \$queryBuilder): array
    {
        \$queryBuilder->resetQueryPart(\x27groupBy\x27);
        \$queryBuilder->resetQueryParts([\x27join\x27]);

        \$queryBuilder->select(\x27SUM( e.sent_count) as sent_count, SUM( e.read_count) as read_count\x27);
        \$results = \$queryBuilder->executeQuery()->fetchAssociative();

        if (\$results) {
            \$results[\x27sent_count\x27] = (int) \$results[\x27sent_count\x27];
            \$results[\x27read_count\x27] = (int) \$results[\x27read_count\x27];
            \$results[\x27not_read\x27]   = \$results[\x27sent_count\x27] - \$results[\x27read_count\x27];
        } else {
            \$results             = [];
            \$results[\x27not_read\x27] = \$results[\x27sent_count\x27] = \$results[\x27read_count\x27] = 0;
        }

        return \$results;
    }

    public function getUnsubscribedCount(QueryBuilder \$queryBuilder): int
    {
        \$queryBuilder->resetQueryParts([\x27join\x27]);
        \$this->addDNCTableForEmails(\$queryBuilder);
        \$queryBuilder->select(\x27e.id as email_id, dnc.lead_id\x27);
        \$queryBuilder->andWhere(\x27dnc.reason=\x27.DoNotContact::UNSUBSCRIBED);

        return \$queryBuilder->executeQuery()->rowCount();
    }

    public function getUniqueClicks(QueryBuilder \$queryBuilder): int
    {
        \$this->addTrackableTablesForEmailStats(\$queryBuilder);
        \$queryBuilder->select(\x27SUM( tr.unique_hits) as `unique_clicks`\x27);

        return (int) \$queryBuilder->executeQuery()->fetchOne();
    }

    private function addTrackableTablesForEmailStats(QueryBuilder \$qb): void
    {
        \$trTable = MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27;
        \$prTable = MAUTIC_TABLE_PREFIX.\x27page_redirects\x27;

        if (!\$this->isJoined(\$qb, \$trTable, self::EMAILS_PREFIX, self::TRACKABLE_PREFIX)) {
            \$qb->leftJoin(
                self::EMAILS_PREFIX,
                \$trTable,
                self::TRACKABLE_PREFIX,
                \x27e.id = tr.channel_id AND tr.channel = \\\x27email\\\x27\x27
            );
        }
        if (!\$this->isJoined(\$qb, \$prTable, self::TRACKABLE_PREFIX, self::REDIRECT_PREFIX)) {
            \$qb->leftJoin(
                self::TRACKABLE_PREFIX,
                \$prTable,
                self::REDIRECT_PREFIX,
                \x27tr.redirect_id = pr.id\x27
            );
        }
    }

    /**
     * Add the Do Not Contact table to the query builder.
     */
    private function addDNCTableForEmails(QueryBuilder \$qb): void
    {
        \$table = MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27;

        if (!\$this->isJoined(\$qb, \$table, self::EMAILS_PREFIX, self::DNC_PREFIX)) {
            \$qb->leftJoin(
                self::EMAILS_PREFIX,
                \$table,
                self::DNC_PREFIX,
                \x27e.id = dnc.channel_id AND dnc.channel=\\\x27email\\\x27\x27
            );
        }
    }

    private function isJoined(QueryBuilder \$query, string \$table, string \$fromAlias, string \$alias): bool
    {
        \$joins = \$query->getQueryParts()[\x27join\x27][\$fromAlias] ?? null;

        if (empty(\$joins)) {
            return false;
        }

        foreach (\$joins[\$fromAlias] as \$join) {
            if (\$join[\x27joinTable\x27] == \$table && \$join[\x27joinAlias\x27] == \$alias) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|QueryBuilder \$q
     * @param object                                  \$filter
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(\$q, \$filter, [
            \x27e.name\x27,
            \x27e.subject\x27,
        ]);
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|QueryBuilder \$q
     * @param object                                  \$filter
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        [\$expr, \$parameters] = \$this->addStandardSearchCommandWhereClause(\$q, \$filter);
        if (\$expr) {
            return [\$expr, \$parameters];
        }

        \$command         = \$filter->command;
        \$unique          = \$this->generateRandomParameterName();
        \$returnParameter = false; // returning a parameter that is not used will lead to a Doctrine error

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.email.email.searchcommand.isexpired\x27):
            case \$this->translator->trans(\x27mautic.email.email.searchcommand.isexpired\x27, [], null, \x27en_US\x27):
                \$expr = sprintf(
                    \"(e.isPublished = :%1\\\$s AND e.publishDown IS NOT NULL AND e.publishDown <> \x27\x27 AND e.publishDown < CURRENT_TIMESTAMP())\",
                    \$unique
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.email.email.searchcommand.ispending\x27):
            case \$this->translator->trans(\x27mautic.email.email.searchcommand.ispending\x27, [], null, \x27en_US\x27):
                \$expr = sprintf(
                    \"(e.isPublished = :%1\\\$s AND e.publishUp IS NOT NULL AND e.publishUp <> \x27\x27 AND e.publishUp > CURRENT_TIMESTAMP())\",
                    \$unique
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.lang\x27):
                \$langUnique      = \$this->generateRandomParameterName();
                \$langValue       = \$filter->string.\x27_%\x27;
                \$forceParameters = [
                    \$langUnique => \$langValue,
                    \$unique     => \$filter->string,
                ];
                \$expr            = \x27(\x27.\$q->expr()->eq(\x27e.language\x27, \":\$unique\").\x27 OR \x27.\$q->expr()->like(\x27e.language\x27, \":\$langUnique\").\x27)\x27;
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27email_id\x27,
                    \x27email_projects_xref\x27,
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
        } elseif (\$returnParameter) {
            \$string     = (\$filter->strict) ? \$filter->string : \"%{\$filter->string}%\";
            \$parameters = [\"\$unique\" => \$string];
        }

        return [\$expr, \$parameters];
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
            \x27mautic.core.searchcommand.isuncategorized\x27,
            \x27mautic.core.searchcommand.ismine\x27,
            \x27mautic.email.email.searchcommand.isexpired\x27,
            \x27mautic.email.email.searchcommand.ispending\x27,
            \x27mautic.core.searchcommand.category\x27,
            \x27mautic.core.searchcommand.lang\x27,
            \x27mautic.project.searchcommand.name\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    /**
     * @return array<array<string>>
     */
    protected function getDefaultOrder(): array
    {
        return [
            [\x27e.name\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27e\x27;
    }

    /**
     * Resets variant_start_date, variant_read_count, variant_sent_count.
     *
     * @param string[]|string|int \$relatedIds
     * @param string              \$date
     */
    public function resetVariants(\$relatedIds, \$date): void
    {
        if (!is_array(\$relatedIds)) {
            \$relatedIds = [(string) \$relatedIds];
        }

        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->update(MAUTIC_TABLE_PREFIX.\x27emails\x27)
            ->set(\x27variant_read_count\x27, 0)
            ->set(\x27variant_sent_count\x27, 0)
            ->set(\x27variant_start_date\x27, \x27:date\x27)
            ->setParameter(\x27date\x27, \$date)
            ->where(
                \$qb->expr()->in(\x27id\x27, \$relatedIds)
            )
            ->executeStatement();
    }

    public function upCountSent(int \$id, int \$increaseBy = 1, bool \$variant = false): void
    {
        if (\$increaseBy <= 0) {
            return;
        }

        \$connection  = \$this->getEntityManager()->getConnection();
        \$updateQuery = \$connection->createQueryBuilder()
            ->update(MAUTIC_TABLE_PREFIX.\x27emails\x27)
            ->set(\x27sent_count\x27, \x27sent_count + :increaseBy\x27)
            ->where(\x27id = :id\x27);

        if (\$variant) {
            \$updateQuery->set(\x27variant_sent_count\x27, \x27variant_sent_count + :increaseBy\x27);
        }

        \$updateQuery
            ->setParameter(\x27increaseBy\x27, \$increaseBy)
            ->setParameter(\x27id\x27, \$id);

        // Try to execute 3 times before throwing the exception
        \$retrialLimit = 3;
        while (\$retrialLimit >= 0) {
            try {
                \$updateQuery->executeStatement();

                return;
            } catch (Exception \$e) {
                --\$retrialLimit;
                if (0 === \$retrialLimit) {
                    throw \$e;
                }
            }
        }
    }

    public function incrementRead(int \$emailId, string \$statId, bool \$isVariant = false): void
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$subQuery = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27es.email_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27es\x27)
            ->where(\x27es.id = :statId\x27)
            ->andWhere(\x27es.is_read = 1\x27);

        \$q->update(MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27)
            ->set(\x27read_count\x27, \x27read_count + 1\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27e.id\x27, \x27:emailId\x27),
                    \$q->expr()->notIn(\x27e.id\x27, \$subQuery->getSQL())
                )
            )
            ->setParameter(\x27emailId\x27, \$emailId)
            ->setParameter(\x27statId\x27, \$statId);

        if (\$isVariant) {
            \$q->set(\x27variant_read_count\x27, \x27variant_read_count + 1\x27);
        }

        // Try to execute 3 times before throwing the exception
        \$retrialLimit = 3;
        while (\$retrialLimit >= 0) {
            try {
                \$q->executeStatement();

                return;
            } catch (Exception \$e) {
                --\$retrialLimit;
                if (0 === \$retrialLimit) {
                    throw \$e;
                }
            }
        }
    }

    /**
     * @return iterable<Email>
     */
    public function getPublishedBroadcastsIterable(?int \$id = null): iterable
    {
        return \$this->getPublishedBroadcastsQuery(\$id)->toIterable();
    }

    private function getPublishedBroadcastsQuery(?int \$id = null): Query
    {
        \$qb   = \$this->createQueryBuilder(\$this->getTableAlias());
        \$expr = \$this->getPublishedByDateExpression(\$qb, null, true, true, false);

        \$expr->add(
            \$qb->expr()->eq(\$this->getTableAlias().\x27.emailType\x27, \$qb->expr()->literal(\x27list\x27))
        );

        if (null !== \$id && 0 !== \$id) {
            \$expr->add(
                \$qb->expr()->eq(\$this->getTableAlias().\x27.id\x27, (int) \$id)
            );
        }
        \$qb->where(\$expr);

        return \$qb->getQuery();
    }

    /**
     * Set Max and/or Min ID where conditions to the query builder.
     *
     * @param string \$column
     * @param int    \$minContactId
     * @param int    \$maxContactId
     */
    private function setMinMaxIds(QueryBuilder \$q, \$column, \$minContactId, \$maxContactId): QueryBuilder
    {
        if (\$minContactId && is_numeric(\$minContactId)) {
            \$q->andWhere(\$column.\x27 >= :minContactId\x27);
            \$q->setParameter(\x27minContactId\x27, \$minContactId);
        }

        if (\$maxContactId && is_numeric(\$maxContactId)) {
            \$q->andWhere(\$column.\x27 <= :maxContactId\x27);
            \$q->setParameter(\x27maxContactId\x27, \$maxContactId);
        }

        return \$q;
    }

    private function getCategoryUnsubscribedLeadsQuery(int \$emailId): QueryBuilder
    {
        \$qb = \$this->getEntityManager()->getConnection()
            ->createQueryBuilder();

        return \$qb->select(\x27lc.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_categories\x27, \x27lc\x27)
            ->innerJoin(\x27lc\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27e.category_id = lc.category_id\x27)
            ->where(\$qb->expr()->eq(\x27e.id\x27, \$emailId))
            ->andWhere(\x27lc.manually_removed = 1\x27);
    }

    private function getExcludedListQuery(int \$emailId): ?QueryBuilder
    {
        \$connection = \$this->getEntityManager()
            ->getConnection();
        \$excludedListIds = \$connection->createQueryBuilder()
            ->select(\x27eel.leadlist_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_list_excluded\x27, \x27eel\x27)
            ->where(\x27eel.email_id = :emailId\x27)
            ->setParameter(\x27emailId\x27, \$emailId)
            ->executeQuery()
            ->fetchFirstColumn();

        if (!\$excludedListIds) {
            return null;
        }

        \$queryBuilder = \$connection->createQueryBuilder();
        \$queryBuilder->select(\x27ll.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27ll\x27)
            ->where(\$queryBuilder->expr()->in(\x27ll.leadlist_id\x27, \$excludedListIds));

        return \$queryBuilder;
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
        return "@bundles/EmailBundle/Entity/EmailRepository.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/EmailRepository.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/EmailRepository.php");
    }
}
