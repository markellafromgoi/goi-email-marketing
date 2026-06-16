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

/* @bundles/LeadBundle/Entity/DoNotContactRepository.php */
class __TwigTemplate_a64e666961e90f06a5c1eedba93a3a06 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Doctrine\\DBAL\\ArrayParameterType;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;

/**
 * @extends CommonRepository<DoNotContact>
 */
class DoNotContactRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * Get a list of DNC entries based on channel and lead_id.
     *
     * @param string \$channel
     *
     * @return DoNotContact[]
     */
    public function getEntriesByLeadAndChannel(Lead \$lead, \$channel)
    {
        return \$this->findBy([\x27channel\x27 => \$channel, \x27lead\x27 => \$lead]);
    }

    /**
     * @param string|null                         \$channel
     * @param array<int,int|string>|int|null      \$ids
     * @param int|null                            \$reason
     * @param array<int,int|string>|int|true|null \$listId
     * @param bool                                \$combined
     *
     * @return array|int
     */
    public function getCount(\$channel = null, \$ids = null, \$reason = null, \$listId = null, ?ChartQuery \$chartQuery = null, \$combined = false)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(dnc.id) as dnc_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27);

        if (\$ids) {
            if (!is_array(\$ids)) {
                \$ids = [(int) \$ids];
            }
            \$q->where(
                \$q->expr()->in(\x27dnc.channel_id\x27, \$ids)
            );
        }

        if (\$channel) {
            \$q->andWhere(\x27dnc.channel = :channel\x27)
                ->setParameter(\x27channel\x27, \$channel);
        }

        if (\$reason) {
            \$q->andWhere(\x27dnc.reason = :reason\x27)
                ->setParameter(\x27reason\x27, \$reason);
        }

        if (\$listId) {
            if (!\$combined) {
                \$q->innerJoin(\x27dnc\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27cs\x27, \x27cs.lead_id = dnc.lead_id\x27);

                if (true === \$listId) {
                    \$q->addSelect(\x27cs.leadlist_id\x27)
                        ->groupBy(\x27cs.leadlist_id\x27);
                } elseif (is_array(\$listId)) {
                    \$q->andWhere(
                        \$q->expr()->in(\x27cs.leadlist_id\x27, \x27:segmentIds\x27)
                    );

                    \$q->setParameter(\x27segmentIds\x27, \$listId, ArrayParameterType::INTEGER);

                    \$q->addSelect(\x27cs.leadlist_id\x27)
                        ->groupBy(\x27cs.leadlist_id\x27);
                } else {
                    \$q->andWhere(\x27cs.leadlist_id = :list_id\x27)
                        ->setParameter(\x27list_id\x27, \$listId);
                }
            } else {
                \$subQ = \$this->getEntityManager()->getConnection()->createQueryBuilder();
                \$subQ->select(\x27distinct(list.lead_id)\x27)
                    ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27list\x27)
                    ->andWhere(
                        \$q->expr()->in(\x27list.leadlist_id\x27, \x27:segmentIds\x27)
                    );

                \$q->setParameter(\x27segmentIds\x27, \$listId, ArrayParameterType::INTEGER);

                \$q->innerJoin(\x27dnc\x27, sprintf(\x27(%s)\x27, \$subQ->getSQL()), \x27cs\x27, \x27cs.lead_id = dnc.lead_id\x27);
            }
        }

        if (\$chartQuery) {
            \$chartQuery->applyDateFilters(\$q, \x27date_added\x27, \x27dnc\x27);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        if ((true === \$listId || is_array(\$listId)) && !\$combined) {
            // Return list group of counts
            \$byList = [];
            foreach (\$results as \$result) {
                \$byList[\$result[\x27leadlist_id\x27]] = \$result[\x27dnc_count\x27];
            }

            return \$byList;
        }

        return (isset(\$results[0])) ? \$results[0][\x27dnc_count\x27] : 0;
    }

    /**
     * @return array
     */
    public function getTimelineStats(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$query->select(\x27dnc.id, dnc.channel, dnc.channel_id, dnc.date_added, dnc.reason, dnc.comments, dnc.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27);

        if (\$leadId) {
            \$query->where(\$query->expr()->eq(\x27dnc.lead_id\x27, (int) \$leadId));
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->like(\x27dnc.channel\x27, \$query->expr()->literal(\x27%\x27.\$options[\x27search\x27].\x27%\x27))
            );
        }

        return \$this->getTimelineResults(\$query, \$options, \x27dnc.channel\x27, \x27dnc.date_added\x27, [], [\x27date_added\x27], null, \x27dnc.id\x27);
    }

    /**
     * @param string|null    \$channel
     * @param string[]|int[] \$contacts Array of contact IDs to filter by
     *
     * @return mixed[]
     */
    public function getChannelList(\$channel, ?array \$contacts = null): array
    {
        // If no contacts are sent then stop querying for all of the DNC records as it leads to the out of memory error.
        if (is_array(\$contacts) && empty(\$contacts)) {
            return [];
        }

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27)
            ->leftJoin(\x27dnc\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = dnc.lead_id\x27);

        if (null === \$channel) {
            \$q->select(\x27dnc.channel, dnc.reason, l.id as lead_id\x27);
        } else {
            \$q->select(\x27l.id, dnc.reason\x27)
                ->where(\x27dnc.channel = :channel\x27)
                ->setParameter(\x27channel\x27, \$channel);
        }

        if (\$contacts) {
            \$q->andWhere(
                \$q->expr()->in(\x27l.id\x27, \$contacts)
            );
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$dnc = [];
        foreach (\$results as \$r) {
            if (isset(\$r[\x27lead_id\x27])) {
                if (!isset(\$dnc[\$r[\x27lead_id\x27]])) {
                    \$dnc[\$r[\x27lead_id\x27]] = [];
                }

                \$dnc[\$r[\x27lead_id\x27]][\$r[\x27channel\x27]] = \$r[\x27reason\x27];
            } else {
                \$dnc[\$r[\x27id\x27]] = \$r[\x27reason\x27];
            }
        }

        unset(\$results);

        return \$dnc;
    }

    /**
     * Get all unique combinations of reason and channel.
     *
     * @return array<int, array{reason: mixed, channel: mixed}> Array of arrays containing \x27reason\x27 and \x27channel\x27
     */
    public function getReasonChannelCombinations(): array
    {
        \$qb = \$this->createQueryBuilder(\x27dnc\x27)
            ->select(\x27DISTINCT dnc.reason, dnc.channel\x27)
            ->orderBy(\x27dnc.reason\x27, \x27ASC\x27)
            ->addOrderBy(\x27dnc.channel\x27, \x27ASC\x27);

        return \$qb->getQuery()->getResult();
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
        return "@bundles/LeadBundle/Entity/DoNotContactRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/DoNotContactRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/DoNotContactRepository.php");
    }
}
