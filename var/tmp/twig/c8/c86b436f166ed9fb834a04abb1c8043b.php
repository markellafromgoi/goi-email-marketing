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

/* @bundles/DynamicContentBundle/Entity/StatRepository.php */
class __TwigTemplate_07f43751ba6c434c9a974856e7a80276 extends Template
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

namespace Mautic\\DynamicContentBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<Stat>
 */
class StatRepository extends CommonRepository
{
    use TimelineTrait;

    public function getSentStats(\$dynamicContentId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27dynamic_content_stats\x27, \x27s\x27)
            ->where(\x27s.dynamic_content_id = :dynamic_content\x27)
            ->setParameter(\x27dynamic_content\x27, \$dynamicContentId);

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
     * @param int|array \$dynamicContentIds
     *
     * @return int
     */
    public function getSentCount(\$dynamicContentIds = null)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(s.id) as sent_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27dynamic_content_stats\x27, \x27s\x27);

        if (\$dynamicContentIds) {
            if (!is_array(\$dynamicContentIds)) {
                \$dynamicContentIds = [(int) \$dynamicContentIds];
            }
            \$q->where(
                \$q->expr()->in(\x27s.dynamic_content_id\x27, \$dynamicContentIds)
            );
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        return (isset(\$results[0])) ? \$results[0][\x27sent_count\x27] : 0;
    }

    /**
     * Get sent counts based grouped by dynamic content Id.
     *
     * @param array \$dynamicContentIds
     */
    public function getSentCounts(\$dynamicContentIds = [], ?\\DateTime \$fromDate = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.dynamic_content_id, count(s.id) as sent_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27dynamic_content_stats\x27, \x27s\x27)
            ->andWhere(
                \$q->expr()->in(\x27e.dynamic_content_id\x27, \$dynamicContentIds)
            );

        if (null !== \$fromDate) {
            // make sure the date is UTC
            \$dt = new DateTimeHelper(\$fromDate);
            \$q->andWhere(
                \$q->expr()->gte(\x27e.date_sent\x27, \$q->expr()->literal(\$dt->toUtcString()))
            );
        }
        \$q->groupBy(\x27e.dynamic_content_id\x27);

        // get a total number of sent DC stats first
        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$counts = [];

        foreach (\$results as \$r) {
            \$counts[\$r[\x27dynamic_content_id\x27]] = \$r[\x27sent_count\x27];
        }

        return \$counts;
    }

    /**
     * Get a lead\x27s dynamic content stat.
     *
     * @param int|null \$leadId
     *
     * @return array
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getLeadStats(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$query->select(\x27dc.id AS dynamic_content_id, s.id, s.date_sent as dateSent, dc.name, s.sent_details as sentDetails, s.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27dynamic_content_stats\x27, \x27s\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27dynamic_content\x27, \x27dc\x27, \x27dc.id = s.dynamic_content_id\x27);

        if (\$leadId) {
            \$query->where(\x27s.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$leadId);
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(\x27dc.name LIKE :search\x27)
                ->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        return \$this->getTimelineResults(\$query, \$options, \x27dc.name\x27, \x27s.date_sent\x27, [\x27sentDetails\x27], [\x27dateSent\x27], null, \x27s.id\x27);
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27dynamic_content_stats\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    /**
     * Delete a stat.
     */
    public function deleteStat(\$id): void
    {
        \$this->_em->getConnection()->delete(MAUTIC_TABLE_PREFIX.\x27dynamic_content_stats\x27, [\x27id\x27 => (int) \$id]);
    }

    public function getTableAlias(): string
    {
        return \x27s\x27;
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
        return "@bundles/DynamicContentBundle/Entity/StatRepository.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Entity/StatRepository.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Entity/StatRepository.php");
    }
}
