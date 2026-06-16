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

/* @bundles/PageBundle/Entity/HitRepository.php */
class __TwigTemplate_eaa86bf1098741ac9217a2c0fb2302a8 extends Template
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

namespace Mautic\\PageBundle\\Entity;

use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<Hit>
 */
class HitRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * Determine if the page hit is a unique.
     *
     * @param Page|Redirect \$page
     * @param string        \$trackingId
     */
    public function isUniquePageHit(\$page, \$trackingId, ?Lead \$lead = null): bool
    {
        \$q  = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q2 = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q2->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27h\x27);

        // If we know the lead, use that to determine uniqueness
        if (null !== \$lead && \$lead->getId()) {
            \$expr = CompositeExpression::and(\$q2->expr()->eq(\x27h.lead_id\x27, \$lead->getId()));
        } else {
            \$expr = CompositeExpression::and(\$q2->expr()->eq(\x27h.tracking_id\x27, \x27:id\x27));
            \$q->setParameter(\x27id\x27, \$trackingId);
        }

        if (\$page instanceof Page) {
            \$expr = \$expr->with(
                \$q2->expr()->eq(\x27h.page_id\x27, \$page->getId())
            );
        } elseif (\$page instanceof Redirect) {
            \$expr = \$expr->with(
                \$q2->expr()->eq(\x27h.redirect_id\x27, \$page->getId())
            );
        }

        \$q2->where(\$expr);

        \$q->select(\x27u.is_unique\x27)
            ->from(sprintf(\x27(SELECT (NOT EXISTS (%s)) is_unique)\x27, \$q2->getSQL()), \x27u\x27);

        return (bool) \$q->executeQuery()->fetchOne();
    }

    /**
     * Get a lead\x27s page hits.
     *
     * @param int|null \$leadId
     *
     * @return array
     */
    public function getLeadHits(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$query->select(\x27h.id as hitId, h.page_id, h.user_agent as userAgent, h.date_hit as dateHit, h.date_left as dateLeft, h.referer, h.source, h.source_id as sourceId, h.url, h.url_title as urlTitle, h.query, ds.client_info as clientInfo, ds.device, ds.device_os_name as deviceOsName, ds.device_brand as deviceBrand, ds.device_model as deviceModel, h.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27h\x27)
            ->leftJoin(\x27h\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27h.page_id = p.id\x27);

        if (\$leadId) {
            \$query->where(\x27h.lead_id = :leadId\x27)
            ->setParameter(\x27leadId\x27, \$leadId);
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->like(\x27p.title\x27, \x27:search\x27)
            )->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        \$query->leftjoin(\x27h\x27, MAUTIC_TABLE_PREFIX.\x27lead_devices\x27, \x27ds\x27, \x27ds.id = h.device_id\x27);

        if (isset(\$options[\x27url\x27]) && \$options[\x27url\x27]) {
            \$query->andWhere(\$query->expr()->eq(\x27h.url\x27, \$query->expr()->literal(\$options[\x27url\x27])));
        }

        return \$this->getTimelineResults(\$query, \$options, \x27p.title\x27, \x27h.date_hit\x27, [\x27query\x27], [\x27dateHit\x27, \x27dateLeft\x27], null, \x27h.id\x27);
    }

    /**
     * @return array
     */
    public function getHitCountForSource(\$source, \$sourceId = null, \$fromDate = null, \$code = 200)
    {
        \$query = \$this->createQueryBuilder(\x27h\x27);
        \$query->select(\x27count(distinct(h.trackingId)) as hitCount\x27);
        \$query->andWhere(\$query->expr()->eq(\x27h.source\x27, \$query->expr()->literal(\$source)));

        if (null != \$sourceId) {
            if (is_array(\$sourceId)) {
                \$query->andWhere(\$query->expr()->in(\x27h.sourceId\x27, \x27:sourceIds\x27))
                    ->setParameter(\x27sourceIds\x27, \$sourceId);
            } else {
                \$query->andWhere(\x27h.sourceId = :sourceId\x27)
                ->setParameter(\x27sourceId\x27, \$sourceId);
            }
        }

        if (null != \$fromDate) {
            \$query->andwhere(\$query->expr()->gte(\x27h.dateHit\x27, \x27:date\x27))
                ->setParameter(\x27date\x27, \$fromDate);
        }

        \$query->andWhere(\x27h.code = :code\x27)
        ->setParameter(\x27code\x27, \$code);

        return \$query->getQuery()->getArrayResult();
    }

    /**
     * Get an array of hits via an email clickthrough.
     *
     * @param int \$code
     */
    public function getEmailClickthroughHitCount(\$emailIds, ?\\DateTime \$fromDate = null, \$code = 200): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        if (!is_array(\$emailIds)) {
            \$emailIds = [\$emailIds];
        }

        \$q->select(\x27count(distinct(h.tracking_id)) as hit_count, h.email_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27h\x27)
            ->where(\$q->expr()->in(\x27h.email_id\x27, \$emailIds))
            ->groupBy(\x27h.email_id\x27);

        if (null != \$fromDate) {
            \$dateHelper = new DateTimeHelper(\$fromDate);
            \$q->andwhere(\$q->expr()->gte(\x27h.date_hit\x27, \x27:date\x27))
                ->setParameter(\x27date\x27, \$dateHelper->toUtcString());
        }

        \$q->andWhere(\$q->expr()->eq(\x27h.code\x27, (int) \$code));

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$hits = [];
        foreach (\$results as \$r) {
            \$hits[\$r[\x27email_id\x27]] = \$r[\x27hit_count\x27];
        }

        return \$hits;
    }

    /**
     * Count returning IP addresses.
     */
    public function countReturningIp(): int
    {
        \$q = \$this->createQueryBuilder(\x27h\x27);
        \$q->select(\x27COUNT(h.ipAddress) as returning\x27)
            ->groupBy(\x27h.ipAddress\x27)
            ->having(\$q->expr()->gt(\x27COUNT(h.ipAddress)\x27, 1));
        \$results = \$q->getQuery()->getResult();

        return count(\$results);
    }

    /**
     * Count email clickthrough.
     *
     * @return int
     */
    public function countEmailClickthrough()
    {
        \$q = \$this->createQueryBuilder(\x27h\x27);
        \$q->select(\x27COUNT(h.email) as clicks\x27);
        \$results = \$q->getQuery()->getSingleResult();

        return \$results[\x27clicks\x27];
    }

    /**
     * Count how many visitors hit some page in last X \$seconds.
     *
     * @param int  \$seconds
     * @param bool \$notLeft
     */
    public function countVisitors(\$seconds = 60, \$notLeft = false): int
    {
        \$now         = new \\DateTime();
        \$viewingTime = new \\DateInterval(\x27PT\x27.\$seconds.\x27S\x27);
        \$now->sub(\$viewingTime);
        \$query = \$this->createQueryBuilder(\x27h\x27);

        \$query->select(\x27count(h.code) as visitors\x27);

        if (\$seconds) {
            \$query->where(\$query->expr()->gte(\x27h.dateHit\x27, \x27:date\x27))
                ->setParameter(\x27date\x27, \$now);
        }

        if (\$notLeft) {
            \$query->andWhere(\$query->expr()->isNull(\x27h.dateLeft\x27));
        }

        \$result = \$query->getQuery()->getSingleResult();

        if (!isset(\$result[\x27visitors\x27])) {
            return 0;
        }

        return (int) \$result[\x27visitors\x27];
    }

    /**
     * Get the latest hit.
     *
     * @param array{
     *     leadId?: int,
     *     urls?: string[]|string|null,
     *     second_to_last?: int|null
     * } \$options
     */
    public function getLatestHit(\$options): ?\\DateTime
    {
        \$sq = \$this->_em->getConnection()->createQueryBuilder();
        \$sq->select(\x27h.date_hit\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27h\x27)
            ->orderBy(\x27h.date_hit\x27, \x27DESC\x27)
            ->setMaxResults(1);

        if (isset(\$options[\x27leadId\x27])) {
            \$sq->andWhere(
                \$sq->expr()->eq(\x27h.lead_id\x27, \$options[\x27leadId\x27])
            );
        }
        if (isset(\$options[\x27urls\x27]) && \$options[\x27urls\x27]) {
            \$inUrls = (!is_array(\$options[\x27urls\x27])) ? [\$options[\x27urls\x27]] : \$options[\x27urls\x27];
            foreach (\$inUrls as \$k => \$u) {
                \$sq->andWhere(\$sq->expr()->like(\x27h.url\x27, \x27:url_\x27.\$k))
                    ->setParameter(\x27url_\x27.\$k, \$u);
            }
        }
        if (isset(\$options[\x27second_to_last\x27])) {
            \$sq->andWhere(\$sq->expr()->neq(\x27h.id\x27, \$options[\x27second_to_last\x27]));
        }

        \$latestHit = \$sq->executeQuery()->fetchOne();

        if (!\$latestHit) {
            return null;
        }

        return new \\DateTime(\$latestHit, new \\DateTimeZone(\x27UTC\x27));
    }

    /**
     * Get the number of bounces.
     *
     * @param array|string \$pageIds
     * @param bool         \$isVariantCheck
     *
     * @return mixed[]
     */
    public function getBounces(\$pageIds, ?\\DateTime \$fromDate = null, \$isVariantCheck = false): array
    {
        \$inOrEq = (!is_array(\$pageIds)) ? \x27eq\x27 : \x27in\x27;

        \$hitsColumn = (\$isVariantCheck) ? \x27variant_hits\x27 : \x27unique_hits\x27;
        \$q          = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$pages      = \$q->select(\"p.id, p.\$hitsColumn as totalHits, p.title\")
            ->from(MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27)
            ->where(\$q->expr()->\$inOrEq(\x27p.id\x27, \$pageIds))
            ->executeQuery()
            ->fetchAllAssociative();

        \$return = [];
        foreach (\$pages as \$p) {
            \$return[\$p[\x27id\x27]] = [
                \x27totalHits\x27 => (int) \$p[\x27totalHits\x27],
                \x27bounces\x27   => 0,
                \x27rate\x27      => 0,
                \x27title\x27     => \$p[\x27title\x27],
            ];
        }

        // Get the total number of bounces - simplified query for if date_left is null, it\x27ll more than likely be a bounce or
        // else we would have recorded the date_left on a subsequent page hit
        \$q    = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$expr = \$q->expr()->and(
            \$q->expr()->\$inOrEq(\x27h.page_id\x27, \$pageIds),
            \$q->expr()->eq(\x27h.code\x27, 200),
            \$q->expr()->isNull(\x27h.date_left\x27)
        );

        if (null !== \$fromDate) {
            // make sure the date is UTC
            \$dt   = new DateTimeHelper(\$fromDate, \x27Y-m-d H:i:s\x27, \x27local\x27);
            \$expr = \$expr->with(
                \$q->expr()->gte(\x27h.date_hit\x27, \$q->expr()->literal(\$dt->toUtcString()))
            );
        }

        \$q->select(\x27count(*) as bounces, h.page_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27h\x27)
            ->where(\$expr)
            ->groupBy(\x27h.page_id\x27);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$results as \$p) {
            \$return[\$p[\x27page_id\x27]][\x27bounces\x27] = (int) \$p[\x27bounces\x27];
            \$return[\$p[\x27page_id\x27]][\x27rate\x27]    = (\$return[\$p[\x27page_id\x27]][\x27totalHits\x27]) ? round(
                (\$p[\x27bounces\x27] / \$return[\$p[\x27page_id\x27]][\x27totalHits\x27]) * 100,
                2
            ) : 0;
        }

        return (!is_array(\$pageIds)) ? \$return[\$pageIds] : \$return;
    }

    /**
     * Get array of dwell time labels with ranges.
     */
    public function getDwellTimeLabels(): array
    {
        return [
            [
                \x27label\x27 => \x27< 1m\x27,
                \x27from\x27  => 0,
                \x27till\x27  => 60,
            ],
            [
                \x27label\x27 => \x271 - 5m\x27,
                \x27from\x27  => 60,
                \x27till\x27  => 300,
            ],
            [
                \x27label\x27 => \x275 - 10m\x27,
                \x27value\x27 => 0,
                \x27from\x27  => 300,
                \x27till\x27  => 600,
            ],
            [
                \x27label\x27 => \x27> 10m\x27,
                \x27from\x27  => 600,
                \x27till\x27  => 999999,
            ],
        ];
    }

    /**
     * Get the dwell times for bunch of pages.
     */
    public function getDwellTimesForPages(array \$pageIds, array \$options): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27)
            ->leftJoin(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27ph.page_id = p.id\x27)
            ->select(\x27ph.page_id, ph.date_hit, ph.date_left, p.title\x27)
            ->orderBy(\x27ph.date_hit\x27, \x27ASC\x27)
            ->andWhere(
                \$q->expr()->and(
                    \$q->expr()->in(\x27ph.page_id\x27, \$pageIds)
                )
            );

        if (isset(\$options[\x27fromDate\x27])) {
            // make sure the date is UTC
            \$dt = new DateTimeHelper(\$options[\x27fromDate\x27]);
            \$q->andWhere(
                \$q->expr()->gte(\x27ph.date_hit\x27, \$q->expr()->literal(\$dt->toUtcString()))
            );
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        // loop to structure
        \$times  = [];
        \$titles = [];

        foreach (\$results as \$r) {
            \$dateHit  = \$r[\x27date_hit\x27] ? new \\DateTime(\$r[\x27date_hit\x27]) : 0;
            \$dateLeft = \$r[\x27date_left\x27] ? new \\DateTime(\$r[\x27date_left\x27]) : 0;

            \$titles[\$r[\x27page_id\x27]]  = \$r[\x27title\x27];
            \$times[\$r[\x27page_id\x27]][] = \$dateLeft ? (\$dateLeft->getTimestamp() - \$dateHit->getTimestamp()) : 0;
        }

        // now loop to create stats
        \$stats = [];

        foreach (\$times as \$pid => \$time) {
            \$stats[\$pid]          = \$this->countStats(\$time);
            \$stats[\$pid][\x27title\x27] = \$titles[\$pid];
        }

        return \$stats;
    }

    /**
     * Get the dwell times for bunch of URLs.
     *
     * @param string \$url
     */
    public function getDwellTimesForUrl(\$url, array \$options): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27)
            ->leftJoin(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27ph.page_id = p.id\x27)
            ->select(\x27ph.id, ph.page_id, ph.date_hit, ph.date_left, ph.tracking_id, ph.page_language, p.title\x27)
            ->orderBy(\x27ph.date_hit\x27, \x27ASC\x27)
            ->andWhere(\$q->expr()->like(\x27ph.url\x27, \x27:url\x27))
            ->setParameter(\x27url\x27, \$url);

        if (isset(\$options[\x27leadId\x27]) && \$options[\x27leadId\x27]) {
            \$q->andWhere(
                \$q->expr()->eq(\x27ph.lead_id\x27, (int) \$options[\x27leadId\x27])
            );
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$times = [];

        foreach (\$results as \$r) {
            \$dateHit  = \$r[\x27date_hit\x27] ? new \\DateTime(\$r[\x27date_hit\x27]) : 0;
            \$dateLeft = \$r[\x27date_left\x27] ? new \\DateTime(\$r[\x27date_left\x27]) : 0;
            \$times[]  = \$dateLeft ? (\$dateLeft->getTimestamp() - \$dateHit->getTimestamp()) : 0;
        }

        return \$this->countStats(\$times);
    }

    /**
     * Count stats from hit times.
     *
     * @param array \$times
     */
    public function countStats(\$times): array
    {
        return [
            \x27sum\x27     => array_sum(\$times),
            \x27min\x27     => count(\$times) ? min(\$times) : 0,
            \x27max\x27     => count(\$times) ? max(\$times) : 0,
            \x27average\x27 => count(\$times) ? round(array_sum(\$times) / count(\$times)) : 0,
            \x27count\x27   => count(\$times),
        ];
    }

    /**
     * Update a hit with the the time the user left.
     *
     * @param int \$lastHitId
     */
    public function updateHitDateLeft(\$lastHitId): void
    {
        \$dt = new DateTimeHelper();
        \$q  = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27page_hits\x27)
            ->set(\x27date_left\x27, \x27:datetime\x27)
            ->where(\x27id = \x27.(int) \$lastHitId)
            ->setParameter(\x27datetime\x27, \$dt->toUtcString());
        \$q->executeStatement();
    }

    /**
     * Get list of referers ordered by it\x27s count.
     *
     * @param \\Doctrine\\DBAL\\Query\\QueryBuilder \$query
     * @param int                               \$limit
     * @param int                               \$offset
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getReferers(\$query, \$limit = 10, \$offset = 0): array
    {
        \$query->select(\x27ph.referer, count(ph.referer) as sessions\x27)
            ->groupBy(\x27ph.referer\x27)
            ->orderBy(\x27sessions\x27, \x27DESC\x27)
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get list of referers ordered by it\x27s count.
     *
     * @param \\Doctrine\\DBAL\\Query\\QueryBuilder \$query
     * @param int                               \$limit
     * @param int                               \$offset
     * @param string                            \$column
     * @param string                            \$as
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getMostVisited(\$query, \$limit = 10, \$offset = 0, \$column = \x27p.hits\x27, \$as = \x27\x27): array
    {
        if (\$as) {
            \$as = \x27 as \"\x27.\$as.\x27\"\x27;
        }

        \$query->select(\x27p.title, p.id, \x27.\$column.\$as)
            ->where(\x27p.id IS NOT NULL\x27)
            ->groupBy(\x27p.id, p.title, \x27.\$column)
            ->orderBy(\$column, \x27DESC\x27)
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    public function updateLeadByTrackingId(\$leadId, \$newTrackingId, \$oldTrackingId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27page_hits\x27)
            ->set(\x27lead_id\x27, (int) \$leadId)
            ->set(\x27tracking_id\x27, \x27:newTrackingId\x27)
            ->where(
                \$q->expr()->eq(\x27tracking_id\x27, \x27:oldTrackingId\x27)
            )
            ->setParameters([
                \x27newTrackingId\x27 => \$newTrackingId,
                \x27oldTrackingId\x27 => \$oldTrackingId,
            ])
            ->executeStatement();
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27page_hits\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    public function getLatestHitDateByLead(int \$leadId, ?string \$trackingId = null): ?\\DateTime
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27MAX(date_hit)\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27)
            ->where(\x27lead_id = :leadId\x27)
            ->setParameter(\x27leadId\x27, \$leadId);

        if (null != \$trackingId) {
            \$q->andWhere(\x27tracking_id = :trackingId\x27)
                ->setParameter(\x27trackingId\x27, \$trackingId);
        }

        \$result = \$q->executeQuery()->fetchOne();

        return \$result ? new \\DateTime(\$result, new \\DateTimeZone(\x27UTC\x27)) : null;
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
        return "@bundles/PageBundle/Entity/HitRepository.php";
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
        return new Source("", "@bundles/PageBundle/Entity/HitRepository.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/HitRepository.php");
    }
}
