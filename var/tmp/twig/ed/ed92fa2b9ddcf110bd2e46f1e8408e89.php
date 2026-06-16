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

/* @bundles/PageBundle/Entity/TrackableRepository.php */
class __TwigTemplate_743a2ad59fad5eba31b30aa8df6f133c extends Template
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
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;

/**
 * @extends CommonRepository<Trackable>
 */
class TrackableRepository extends CommonRepository
{
    /**
     * Find redirects that are trackable.
     *
     * @return mixed[]
     */
    public function findByChannel(\$channel, \$channelId): array
    {
        \$q          = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$tableAlias = \$this->getTableAlias();

        return \$q->select(\x27r.redirect_id, r.url, r.id, \x27.\$tableAlias.\x27.hits, \x27.\$tableAlias.\x27.unique_hits\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_redirects\x27, \x27r\x27)
            ->innerJoin(\x27r\x27, MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \$tableAlias,
                \$q->expr()->and(
                    \$q->expr()->eq(\x27r.id\x27, \x27t.redirect_id\x27),
                    \$q->expr()->eq(\x27t.channel\x27, \x27:channel\x27),
                    \$q->expr()->eq(\x27t.channel_id\x27, (int) \$channelId)
                )
            )
            ->setParameter(\x27channel\x27, \$channel)
            ->orderBy(\x27r.url\x27)
            ->executeQuery()
            ->fetchAllAssociative();
    }

    /**
     * Get a Trackable by Redirect URL.
     *
     * @return array
     */
    public function findByUrl(\$url, \$channel, \$channelId)
    {
        \$alias = \$this->getTableAlias();
        \$q     = \$this->createQueryBuilder(\$alias)
            ->innerJoin(\"\$alias.redirect\", \x27r\x27);

        \$q->where(
            \$q->expr()->andX(
                \$q->expr()->eq(\"\$alias.channel\", \x27:channel\x27),
                \$q->expr()->eq(\"\$alias.channelId\", (int) \$channelId),
                \$q->expr()->eq(\x27r.url\x27, \x27:url\x27)
            )
        )
            ->setParameter(\x27url\x27, \$url)
            ->setParameter(\x27channel\x27, \$channel);

        \$result = \$q->getQuery()->getResult();

        return (\$result) ? \$result[0] : null;
    }

    /**
     * Get an array of Trackable entities by Redirect URLs.
     *
     * @return array
     */
    public function findByUrls(array \$urls, \$channel, \$channelId)
    {
        \$alias = \$this->getTableAlias();
        \$q     = \$this->createQueryBuilder(\$alias)
            ->innerJoin(\"\$alias.redirect\", \x27r\x27);

        \$q->where(
            \$q->expr()->andX(
                \$q->expr()->eq(\"\$alias.channel\", \x27:channel\x27),
                \$q->expr()->eq(\"\$alias.channelId\", (int) \$channelId),
                \$q->expr()->in(\x27r.url\x27, \x27:urls\x27)
            )
        )
            ->setParameter(\x27urls\x27, \$urls)
            ->setParameter(\x27channel\x27, \$channel);

        return \$q->getQuery()->getResult();
    }

    /**
     * Up the hit count.
     *
     * @param int  \$increaseBy
     * @param bool \$unique
     */
    public function upHitCount(\$redirectId, \$channel, \$channelId, \$increaseBy = 1, \$unique = false): void
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27)
            ->set(\x27hits\x27, \x27hits + \x27.(int) \$increaseBy)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27redirect_id\x27, (int) \$redirectId),
                    \$q->expr()->eq(\x27channel\x27, \x27:channel\x27),
                    \$q->expr()->eq(\x27channel_id\x27, (int) \$channelId)
                )
            )
            ->setParameter(\x27channel\x27, \$channel);

        if (\$unique) {
            \$q->set(\x27unique_hits\x27, \x27unique_hits + \x27.(int) \$increaseBy);
        }

        \$q->executeStatement();
    }

    /**
     * Get hit count.
     *
     * @param bool   \$combined
     * @param string \$countColumn
     *
     * @return array|int
     */
    public function getCount(\$channel, \$channelIds, \$listId, ?ChartQuery \$chartQuery = null, \$combined = false, \$countColumn = \x27ph.id\x27)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27count(\x27.\$countColumn.\x27) as click_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut\x27)
            ->innerJoin(\x27cut\x27, MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27, \x27ph.redirect_id = cut.redirect_id AND ph.source = cut.channel AND ph.source_id = cut.channel_id\x27);

        \$q->where(
            \x27cut.channel = :channel\x27
        )->setParameter(\x27channel\x27, \$channel);

        if (\$channelIds) {
            if (!is_array(\$channelIds)) {
                \$channelIds = [(int) \$channelIds];
            }
            \$q->andWhere(
                \$q->expr()->in(\x27cut.channel_id\x27, \$channelIds)
            );
        }

        if (\$listId) {
            if (!\$combined) {
                \$q->innerJoin(\x27ph\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27cs\x27, \x27cs.lead_id = ph.lead_id\x27);

                if (true === \$listId) {
                    \$q->addSelect(\x27cs.leadlist_id\x27)
                        ->groupBy(\x27cs.leadlist_id\x27);
                } elseif (is_array(\$listId)) {
                    \$q->andWhere(
                        \$q->expr()->in(\x27cs.leadlist_id\x27, array_map(\x27intval\x27, \$listId))
                    );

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
                        \$q->expr()->in(\x27list.leadlist_id\x27, array_map(\x27intval\x27, \$listId))
                    );

                \$q->innerJoin(\x27ph\x27, sprintf(\x27(%s)\x27, \$subQ->getSQL()), \x27cs\x27, \x27cs.lead_id = ph.lead_id\x27);
            }
        }

        if (\$chartQuery) {
            \$chartQuery->applyDateFilters(\$q, \x27date_hit\x27, \x27ph\x27);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        if ((true === \$listId || is_array(\$listId)) && !\$combined) {
            // Return array of results
            \$byList = [];
            foreach (\$results as \$result) {
                \$byList[\$result[\x27leadlist_id\x27]] = \$result[\x27click_count\x27];
            }

            return \$byList;
        }

        return (isset(\$results[0])) ? \$results[0][\x27click_count\x27] : 0;
    }

    public function getTableAlias(): string
    {
        return \x27t\x27;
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
        return "@bundles/PageBundle/Entity/TrackableRepository.php";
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
        return new Source("", "@bundles/PageBundle/Entity/TrackableRepository.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/TrackableRepository.php");
    }
}
