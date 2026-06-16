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

/* @bundles/PageBundle/Entity/PageRepository.php */
class __TwigTemplate_c64657bc4eea09f301ac8a2d639324cc extends Template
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
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Page>
 */
class PageRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    public function getEntities(array \$args = [])
    {
        \$select = [\x27p\x27];

        if (!empty(\$args[\x27submissionCount\x27])) {
            // use a subquery to get a count of submissions otherwise doctrine will not pull all of the results
            \$sq = \$this->_em->createQueryBuilder()
                ->select(\x27count(fs.id)\x27)
                ->from(\\Mautic\\FormBundle\\Entity\\Submission::class, \x27fs\x27)
                ->where(\x27fs.page = p\x27);

            \$select[] = \x27(\x27.\$sq->getDql().\x27) as submission_count\x27;
        }

        \$q = \$this->createQueryBuilder(\x27p\x27)
            ->select(\$select)
            ->leftJoin(\x27p.category\x27, \x27c\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @param string \$alias
     *
     * @return mixed
     */
    public function checkPageUniqueAlias(\$alias, \$ignoreIds = [])
    {
        \$q = \$this->createQueryBuilder(\x27e\x27)
            ->select(\x27count(e.id) as alias_count\x27)
            ->where(\x27e.alias = :alias\x27);
        \$q->setParameter(\x27alias\x27, \$alias);

        if (!empty(\$ignoreIds)) {
            \$q->andWhere(
                \$q->expr()->notIn(\x27e.id\x27, \x27:ignoreIds\x27)
            )
                ->setParameter(\x27ignoreIds\x27, \$ignoreIds);
        }

        \$results = \$q->getQuery()->getSingleResult();

        return \$results[\x27alias_count\x27];
    }

    /**
     * @param string      \$search
     * @param int         \$limit
     * @param int         \$start
     * @param bool        \$viewOther
     * @param string|bool \$topLevel
     * @param array       \$ignoreIds
     * @param array       \$extraColumns
     * @param bool        \$publishedOnly
     *
     * @return array
     */
    public function getPageList(\$search = \x27\x27, \$limit = 10, \$start = 0, \$viewOther = false, \$topLevel = false, \$ignoreIds = [], \$extraColumns = [], \$publishedOnly = false)
    {
        \$q = \$this->createQueryBuilder(\x27p\x27);
        \$q->select(sprintf(\x27partial p.{id, title, language, alias %s}\x27, empty(\$extraColumns) ? \x27\x27 : \x27,\x27.implode(\x27,\x27, \$extraColumns)));

        if (!empty(\$search)) {
            \$q->andWhere(\$q->expr()->like(\x27p.title\x27, \x27:search\x27))
                ->setParameter(\x27search\x27, \"{\$search}%\");
        }

        if (!\$viewOther) {
            \$q->andWhere(\$q->expr()->eq(\x27p.createdBy\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, \$this->currentUser->getId());
        }

        if (\x27translation\x27 == \$topLevel) {
            // only get top level pages
            \$q->andWhere(\$q->expr()->isNull(\x27p.translationParent\x27));
        } elseif (\x27variant\x27 == \$topLevel) {
            \$q->andWhere(\$q->expr()->isNull(\x27p.variantParent\x27));
        }

        if (!empty(\$ignoreIds)) {
            \$q->andWhere(\$q->expr()->notIn(\x27p.id\x27, \x27:pageIds\x27))
                ->setParameter(\x27pageIds\x27, \$ignoreIds);
        }

        if (\$publishedOnly) {
            \$q->andWhere(\$q->expr()->eq(\x27p.isPublished\x27, 1));
        }

        \$q->orderBy(\x27p.title\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            [
                \x27p.title\x27,
                \x27p.alias\x27,
            ]
        );
    }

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
            case \$this->translator->trans(\x27mautic.page.searchcommand.isexpired\x27):
            case \$this->translator->trans(\x27mautic.page.searchcommand.isexpired\x27, [], null, \x27en_US\x27):
                \$expr = sprintf(
                    \"(p.isPublished = :%1\\\$s AND p.publishDown IS NOT NULL AND p.publishDown <> \x27\x27 AND p.publishDown < CURRENT_TIMESTAMP())\",
                    \$unique
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.page.searchcommand.ispending\x27):
            case \$this->translator->trans(\x27mautic.page.searchcommand.ispending\x27, [], null, \x27en_US\x27):
                \$expr = sprintf(
                    \"(p.isPublished = :%1\\\$s AND p.publishUp IS NOT NULL AND p.publishUp <> \x27\x27 AND p.publishUp > CURRENT_TIMESTAMP())\",
                    \$unique
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.lang\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.lang\x27, [], null, \x27en_US\x27):
                \$langUnique      = \$this->generateRandomParameterName();
                \$langValue       = \$filter->string.\x27_%\x27;
                \$forceParameters = [
                    \$langUnique => \$langValue,
                    \$unique     => \$filter->string,
                ];
                \$expr            = \x27(\x27.\$q->expr()->eq(\x27p.language\x27, \":\$unique\").\x27 OR \x27.\$q->expr()->like(\x27p.language\x27, \":\$langUnique\").\x27)\x27;
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.page.searchcommand.isprefcenter\x27):
            case \$this->translator->trans(\x27mautic.page.searchcommand.isprefcenter\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->eq(\x27p.isPreferenceCenter\x27, \":\$unique\");
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27page_id\x27,
                    \x27page_projects_xref\x27,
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
            \x27mautic.page.searchcommand.isexpired\x27,
            \x27mautic.page.searchcommand.ispending\x27,
            \x27mautic.core.searchcommand.category\x27,
            \x27mautic.core.searchcommand.lang\x27,
            \x27mautic.page.searchcommand.isprefcenter\x27,
            \x27mautic.project.searchcommand.name\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    protected function getDefaultOrder(): array
    {
        return [
            [\x27p.title\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27p\x27;
    }

    /**
     * Resets variant_start_date and variant_hits.
     */
    public function resetVariants(\$relatedIds, \$date): void
    {
        if (!is_array(\$relatedIds)) {
            \$relatedIds = [(int) \$relatedIds];
        }

        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->update(MAUTIC_TABLE_PREFIX.\x27pages\x27)
            ->set(\x27variant_hits\x27, 0)
            ->set(\x27variant_start_date\x27, \x27:date\x27)
            ->setParameter(\x27date\x27, \$date)
            ->where(
                \$qb->expr()->in(\x27id\x27, \$relatedIds)
            )
            ->executeStatement();
    }

    /**
     * Up the hit count.
     *
     * @param int        \$increaseBy
     * @param bool|false \$unique
     * @param bool|false \$variant
     */
    public function upHitCount(\$id, \$increaseBy = 1, \$unique = false, \$variant = false): void
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27pages\x27)
            ->set(\x27hits\x27, \x27hits + \x27.(int) \$increaseBy)
            ->where(\x27id = \x27.(int) \$id);

        if (\$unique) {
            \$q->set(\x27unique_hits\x27, \x27unique_hits + \x27.(int) \$increaseBy);
        }

        if (\$variant) {
            \$q->set(\x27variant_hits\x27, \x27variant_hits + \x27.(int) \$increaseBy);
        }

        \$q->executeStatement();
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
        return "@bundles/PageBundle/Entity/PageRepository.php";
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
        return new Source("", "@bundles/PageBundle/Entity/PageRepository.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/PageRepository.php");
    }
}
