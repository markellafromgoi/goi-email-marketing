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

/* @bundles/PageBundle/Entity/RedirectRepository.php */
class __TwigTemplate_81c76f8764d010830a2a165346bba45c extends Template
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

use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Redirect>
 */
class RedirectRepository extends CommonRepository
{
    /**
     * @return array
     */
    public function findByUrls(array \$urls)
    {
        \$q = \$this->createQueryBuilder(\x27r\x27);

        \$expr = \$q->expr()->andX(
            \$q->expr()->in(\x27r.url\x27, \x27:urls\x27)
        );

        \$q->where(\$expr)
            ->setParameter(\x27urls\x27, \$urls);

        return \$q->getQuery()->getResult();
    }

    /**
     * Up the hit count.
     *
     * @param int        \$increaseBy
     * @param bool|false \$unique
     */
    public function upHitCount(\$id, \$increaseBy = 1, \$unique = false): void
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27page_redirects\x27)
            ->set(\x27hits\x27, \x27hits + \x27.(int) \$increaseBy)
            ->where(\x27id = \x27.(int) \$id);

        if (\$unique) {
            \$q->set(\x27unique_hits\x27, \x27unique_hits + \x27.(int) \$increaseBy);
        }

        \$q->executeStatement();
    }

    /**
     * @param int      \$limit
     * @param int|null \$createdByUserId
     * @param int|null \$companyId
     * @param int|null \$campaignId
     * @param int|null \$segmentId
     */
    public function getMostHitEmailRedirects(
        \$limit,
        \\DateTime \$dateFrom,
        \\DateTime \$dateTo,
        \$createdByUserId = null,
        \$companyId = null,
        \$campaignId = null,
        \$segmentId = null,
    ): array {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->addSelect(\x27pr.url\x27)
            ->addSelect(\x27count(ph.id) as hits\x27)
            ->addSelect(\x27count(distinct ph.tracking_id) as unique_hits\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27)
            ->join(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27page_redirects\x27, \x27pr\x27, \x27pr.id = ph.redirect_id\x27)
            ->join(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27es\x27, \x27ph.source = \\\x27email\\\x27 and ph.source_id = es.email_id and ph.lead_id = es.lead_id\x27)
            ->join(\x27es\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27es.email_id = e.id\x27)
            ->addSelect(\x27e.id AS email_id\x27)
            ->addSelect(\x27e.name AS email_name\x27);

        if (null !== \$createdByUserId) {
            \$q->andWhere(\x27e.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$createdByUserId);
        }

        \$q->andWhere(\x27ph.date_hit BETWEEN :dateFrom AND :dateTo\x27)
            ->setParameter(\x27dateFrom\x27, \$dateFrom->format(\x27Y-m-d H:i:s\x27))
            ->setParameter(\x27dateTo\x27, \$dateTo->format(\x27Y-m-d H:i:s\x27));

        \$q->leftJoin(\x27es\x27, MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27ce\x27, \x27es.source = \"campaign.event\" and es.source_id = ce.id\x27)
            ->leftJoin(\x27ce\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27campaign\x27, \x27ce.campaign_id = campaign.id\x27)
            ->addSelect(\x27campaign.id AS campaign_id\x27)
            ->addSelect(\x27campaign.name AS campaign_name\x27);

        if (null !== \$campaignId) {
            \$q->andWhere(\x27ce.campaign_id = :campaignId\x27)
                ->setParameter(\x27campaignId\x27, \$campaignId);
        }

        if (!empty(\$companyId)) {
            \$sb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

            \$sb->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27)
                ->where(
                    \$sb->expr()->and(
                        \$sb->expr()->eq(\x27cl.company_id\x27, \x27:companyId\x27),
                        \$sb->expr()->eq(\x27cl.lead_id\x27, \x27ph.lead_id\x27)
                    )
                );

            \$q->andWhere(
                sprintf(\x27EXISTS (%s)\x27, \$sb->getSQL())
            )
                ->setParameter(\x27companyId\x27, \$companyId);
        }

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

            \$q->andWhere(
                sprintf(\x27EXISTS (%s)\x27, \$sb->getSQL())
            )
                ->setParameter(\x27segmentId\x27, \$segmentId);
        }

        \$q->groupBy(\x27pr.id, pr.url, e.id, e.name, campaign.id, campaign.name\x27);

        \$q->setMaxResults(\$limit);

        \$q->orderBy(\x27hits\x27, \x27DESC\x27);

        return \$q->executeQuery()->fetchAllAssociative();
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
        return "@bundles/PageBundle/Entity/RedirectRepository.php";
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
        return new Source("", "@bundles/PageBundle/Entity/RedirectRepository.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/RedirectRepository.php");
    }
}
