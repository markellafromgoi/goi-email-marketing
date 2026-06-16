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

/* @bundles/PageBundle/Entity/VideoHitRepository.php */
class __TwigTemplate_dc3cf76893fd530797a054cadc71a6d7 extends Template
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
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<VideoHit>
 */
class VideoHitRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * Get video hit info for lead timeline.
     *
     * @param int|null \$leadId
     *
     * @return array
     */
    public function getTimelineStats(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$query->select(\x27h.id, h.url, h.date_hit, h.time_watched, h.duration, h.referer, h.user_agent\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27video_hits\x27, \x27h\x27);

        if (\$leadId) {
            \$query->where(\$query->expr()->eq(\x27h.lead_id\x27, (int) \$leadId));
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->like(\x27h.url\x27, \x27:search\x27)
            )->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        return \$this->getTimelineResults(\$query, \$options, \x27h.url\x27, \x27h.date_hit\x27, [], [\x27date_hit\x27], null, \x27h.id\x27);
    }

    /**
     * @param string \$guid
     *
     * @return VideoHit
     */
    public function getHitForLeadByGuid(Lead \$lead, \$guid)
    {
        \$result = \$this->findOneBy([\x27guid\x27 => \$guid, \x27lead\x27 => \$lead]);

        return \$result ?: new VideoHit();
    }

    /**
     * Get a lead\x27s page hits.
     *
     * @param int \$leadId
     *
     * @return array
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getLeadHits(\$leadId, array \$options = [])
    {
        \$query = \$this->createQueryBuilder(\x27h\x27);
        \$query->select(\x27h.userAgent, h.dateHit, h.dateLeft, h.referer, h.channel, h.channelId, h.url, h.duration, h.query, h.timeWatched\x27)
            ->where(\x27h.lead = :leadId\x27)
            ->setParameter(\x27leadId\x27, (int) \$leadId);

        if (isset(\$options[\x27url\x27]) && \$options[\x27url\x27]) {
            \$query->andWhere(\$query->expr()->eq(\x27h.url\x27, \$query->expr()->literal(\$options[\x27url\x27])));
        }

        return \$query->getQuery()->getArrayResult();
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
        \$query->select(\x27h.referer, count(h.referer) as sessions\x27)
            ->groupBy(\x27h.referer\x27)
            ->orderBy(\x27sessions\x27, \x27DESC\x27)
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27video_hits\x27)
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
        return "@bundles/PageBundle/Entity/VideoHitRepository.php";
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
        return new Source("", "@bundles/PageBundle/Entity/VideoHitRepository.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/VideoHitRepository.php");
    }
}
