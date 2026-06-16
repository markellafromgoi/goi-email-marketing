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

/* @bundles/AssetBundle/Entity/DownloadRepository.php */
class __TwigTemplate_41f7f813e7d3a17af39088bc0b4b48c0 extends Template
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

namespace Mautic\\AssetBundle\\Entity;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<Download>
 */
class DownloadRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * Determine if the download is a unique download.
     */
    public function isUniqueDownload(\$assetId, \$trackingId): bool
    {
        \$q  = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q2 = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q2->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27, \x27d\x27);

        \$q2->where(
            \$q2->expr()->and(
                \$q2->expr()->eq(\x27d.tracking_id\x27, \x27:id\x27),
                \$q2->expr()->eq(\x27d.asset_id\x27, (int) \$assetId)
            )
        );

        \$q->select(\x27u.is_unique\x27)
            ->from(sprintf(\x27(SELECT (NOT EXISTS (%s)) is_unique)\x27, \$q2->getSQL()), \x27u\x27
            )
            ->setParameter(\x27id\x27, \$trackingId);

        return (bool) \$q->executeQuery()->fetchOne();
    }

    /**
     * Get a lead\x27s page downloads.
     *
     * @param int|null \$leadId
     *
     * @return array
     */
    public function getLeadDownloads(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27a.id as asset_id, d.date_download as dateDownload, a.title, d.id as download_id, d.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27, \x27d\x27)
            ->leftJoin(\x27d\x27, MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27, \x27d.asset_id = a.id\x27);

        if (\$leadId) {
            \$query->where(\x27d.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$leadId);
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(\x27a.title LIKE :search\x27)
                  ->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        return \$this->getTimelineResults(\$query, \$options, \x27a.title\x27, \x27d.date_download\x27, [], [\x27date_download\x27], null, \x27d.id\x27);
    }

    /**
     * Get list of assets ordered by it\x27s download count.
     *
     * @param QueryBuilder \$query
     * @param int          \$limit
     * @param int          \$offset
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getMostDownloaded(\$query, \$limit = 10, \$offset = 0): array
    {
        \$query->select(\x27a.title, a.id, count(ad.id) as downloads\x27)
            ->groupBy(\x27a.id, a.title\x27)
            ->orderBy(\x27downloads\x27, \x27DESC\x27)
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get list of asset referrals ordered by it\x27s count.
     *
     * @param QueryBuilder \$query
     * @param int          \$limit
     * @param int          \$offset
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getTopReferrers(\$query, \$limit = 10, \$offset = 0): array
    {
        \$query->select(\x27ad.referer, count(ad.referer) as downloads\x27)
            ->groupBy(\x27ad.referer\x27)
            ->orderBy(\x27downloads\x27, \x27DESC\x27)
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get pie graph data for http statuses.
     *
     * @param QueryBuilder \$query
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getHttpStatuses(\$query): array
    {
        \$query->select(\x27ad.code as status, count(ad.code) as count\x27)
            ->groupBy(\x27ad.code\x27)
            ->orderBy(\x27count\x27, \x27DESC\x27);

        \$results = \$query->executeQuery()->fetchAllAssociative();

        \$chart   = new PieChart();

        foreach (\$results as \$result) {
            \$chart->setDataset(\$result[\x27status\x27], \$result[\x27count\x27]);
        }

        return \$chart->render();
    }

    /**
     * @return array<mixed, array<string, mixed>>
     */
    public function getDownloadCountsByPage(\$pageId, ?\\DateTime \$fromDate = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27count(distinct(a.tracking_id)) as count, a.source_id as id, p.title as name, p.hits as total\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27, \x27a\x27)
            ->join(\x27a\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27a.source_id = p.id\x27);

        if (is_array(\$pageId)) {
            \$q->where(\$q->expr()->in(\x27p.id\x27, \$pageId))
                ->groupBy(\x27p.id, a.source_id, p.title, p.hits\x27);
        } else {
            \$q->where(\$q->expr()->eq(\x27p.id\x27, \x27:page\x27))
                ->setParameter(\x27page\x27, (int) \$pageId);
        }

        \$q->andWhere(\x27a.source = \"page\"\x27)
            ->andWhere(\x27a.code = 200\x27);

        if (null != \$fromDate) {
            \$dh = new DateTimeHelper(\$fromDate);
            \$q->andWhere(\$q->expr()->gte(\x27a.date_download\x27, \x27:date\x27))
                ->setParameter(\x27date\x27, \$dh->toUtcString());
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$downloads = [];
        foreach (\$results as \$r) {
            \$downloads[\$r[\x27id\x27]] = \$r;
        }

        return \$downloads;
    }

    /**
     * Get download count by email by linking emails that have been associated with a page hit that has the
     * same tracking ID as an asset download tracking ID and thus assumed happened in the same session.
     *
     * @return array<mixed, array<string, mixed>>
     */
    public function getDownloadCountsByEmail(\$emailId, ?\\DateTime \$fromDate = null): array
    {
        // link email to page hit tracking id to download tracking id
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27count(distinct(a.tracking_id)) as count, e.id, e.subject as name, e.variant_sent_count as total\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27, \x27a\x27)
            ->join(\x27a\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27a.email_id = e.id\x27);

        if (is_array(\$emailId)) {
            \$q->where(\$q->expr()->in(\x27e.id\x27, \$emailId))
                ->groupBy(\x27e.id, e.subject, e.variant_sent_count\x27);
        } else {
            \$q->where(\$q->expr()->eq(\x27e.id\x27, \x27:email\x27))
                ->setParameter(\x27email\x27, (int) \$emailId);
        }

        \$q->andWhere(\x27a.code = 200\x27);

        if (null != \$fromDate) {
            \$dh = new DateTimeHelper(\$fromDate);
            \$q->andWhere(\$q->expr()->gte(\x27a.date_download\x27, \x27:date\x27))
                ->setParameter(\x27date\x27, \$dh->toUtcString());
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$downloads = [];
        foreach (\$results as \$r) {
            \$downloads[\$r[\x27id\x27]] = \$r;
        }

        return \$downloads;
    }

    public function updateLeadByTrackingId(\$leadId, \$newTrackingId, \$oldTrackingId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27)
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
        \$q->update(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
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
        return "@bundles/AssetBundle/Entity/DownloadRepository.php";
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
        return new Source("", "@bundles/AssetBundle/Entity/DownloadRepository.php", "/var/www/html/mautic/app/bundles/AssetBundle/Entity/DownloadRepository.php");
    }
}
