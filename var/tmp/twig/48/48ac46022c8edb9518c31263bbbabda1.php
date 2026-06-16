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

/* @bundles/LeadBundle/Entity/LeadListRepository.php */
class __TwigTemplate_907ecadc76e31b36371cb952d92d7ec4 extends Template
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
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\Query\\ResultSetMapping;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

/**
 * @extends CommonRepository<LeadList>
 */
class LeadListRepository extends CommonRepository
{
    use OperatorListTrait; // @deprecated to be removed in Mautic 3. Not used inside this class.

    use ExpressionHelperTrait;
    use RegexTrait;
    use ProjectRepositoryTrait;

    /**
     * @var bool
     */
    protected \$listFiltersInnerJoinCompany = false;

    /**
     * @var EventDispatcherInterface
     */
    protected \$dispatcher;

    /**
     * Flag to check if some segment filter on a company field exists.
     *
     * @var bool
     */
    protected \$hasCompanyFilter = false;

    /**
     * @var \\Doctrine\\DBAL\\Schema\\Column[]
     */
    protected \$leadTableSchema;

    /**
     * @var \\Doctrine\\DBAL\\Schema\\Column[]
     */
    protected \$companyTableSchema;

    private function getSingleEntity(int \$id, bool \$ignoreDeleted = true): ?LeadList
    {
        try {
            \$q = \$this
                ->createQueryBuilder(\x27l\x27);
            \$q->where(\x27l.id = :listId\x27);
            if (\$ignoreDeleted) {
                \$q->andWhere(\$q->expr()->isNull(\$this->getTableAlias().\x27.deleted\x27));
            }

            return \$q->setParameter(\x27listId\x27, \$id)
                ->getQuery()
                ->getSingleResult();
        } catch (\\Exception) {
            return null;
        }
    }

    /**
     * @param int \$id
     */
    public function getEntity(\$id = 0): ?LeadList
    {
        return \$this->getSingleEntity(\$id);
    }

    public function getSoftDeletedEntity(int \$id): ?LeadList
    {
        return \$this->getSingleEntity(\$id, false);
    }

    /**
     * Get a list of lists.
     *
     * @param string \$alias
     * @param string \$id
     * @param bool   \$justPublished if false, returns all published and unpublished segments
     *
     * @return array
     */
    public function getLists(?User \$user = null, \$alias = \x27\x27, \$id = \x27\x27, bool \$justPublished = true)
    {
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->from(LeadList::class, \x27l\x27, \x27l.id\x27);

        \$q->select(\x27partial l.{id, name, alias}\x27);

        if (\$justPublished) {
            \$q->andWhere(\$q->expr()->eq(\x27l.isPublished\x27, \x27:true\x27))
                ->setParameter(\x27true\x27, true, \x27boolean\x27);
        }

        if (\$user) {
            \$q->andWhere(\$q->expr()->eq(\x27l.isGlobal\x27, \x27:true\x27));
            \$q->orWhere(\x27l.createdBy = :user\x27);
            \$q->setParameter(\x27user\x27, \$user->getId());
        }

        if (!empty(\$alias)) {
            \$q->andWhere(\x27l.alias = :alias\x27);
            \$q->setParameter(\x27alias\x27, \$alias);
        }

        if (!empty(\$id)) {
            \$q->andWhere(
                \$q->expr()->neq(\x27l.id\x27, \$id)
            );
        }

        \$q->andWhere(\$q->expr()->isNull(\$this->getTableAlias().\x27.deleted\x27));

        \$q->orderBy(\x27l.name\x27);

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Get lists for a specific lead.
     *
     * @param int|Lead[] \$lead                 Lead ID or array of Leads
     * @param bool       \$forList
     * @param bool       \$singleArrayHydration
     * @param bool       \$isPublic
     *
     * @return mixed
     */
    public function getLeadLists(\$lead, \$forList = false, \$singleArrayHydration = false, \$isPublic = false, \$isPreferenceCenter = false)
    {
        if (is_array(\$lead)) {
            \$q = \$this->getEntityManager()->createQueryBuilder()
                ->from(LeadList::class, \x27l\x27, \x27l.id\x27);

            if (\$forList) {
                \$q->select(\x27partial l.{id, alias, name}, partial il.{lead, list, dateAdded, manuallyAdded, manuallyRemoved}\x27);
            } else {
                \$q->select(\x27l, partial lead.{id}\x27);
            }

            \$q->leftJoin(\x27l.leads\x27, \x27il\x27)
                ->leftJoin(\x27il.lead\x27, \x27lead\x27);

            \$q->where(
                \$q->expr()->andX(
                    \$q->expr()->in(\x27lead.id\x27, \x27:leads\x27),
                    \$q->expr()->in(\x27il.manuallyRemoved\x27, \x27:false\x27)
                )
            )
                ->setParameter(\x27leads\x27, \$lead)
                ->setParameter(\x27false\x27, false, \x27boolean\x27);

            if (\$isPublic) {
                \$q->andWhere(\$q->expr()->eq(\x27l.isGlobal\x27, \x27:isPublic\x27))
                    ->setParameter(\x27isPublic\x27, true, \x27boolean\x27);
            }
            if (\$isPreferenceCenter) {
                \$q->andWhere(\$q->expr()->eq(\x27l.isPreferenceCenter\x27, \x27:isPreferenceCenter\x27))
                    ->setParameter(\x27isPreferenceCenter\x27, true, \x27boolean\x27);
            }
            \$result = \$q->getQuery()->getArrayResult();
            \$return = [];
            foreach (\$result as \$r) {
                foreach (\$r[\x27leads\x27] as \$l) {
                    \$return[\$l[\x27lead_id\x27]][\$r[\x27id\x27]] = \$r;
                }
            }

            return \$return;
        }
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->from(LeadList::class, \x27l\x27, \x27l.id\x27);

        if (\$forList) {
            \$q->select(\x27partial l.{id, alias, name}, partial il.{lead, list, dateAdded, manuallyAdded, manuallyRemoved}\x27);
        } else {
            \$q->select(\x27l\x27);
        }

        \$q->leftJoin(\x27l.leads\x27, \x27il\x27);

        \$q->where(
            \$q->expr()->andX(
                \$q->expr()->eq(\x27IDENTITY(il.lead)\x27, (int) \$lead),
                \$q->expr()->in(\x27il.manuallyRemoved\x27, \x27:false\x27)
            )
        )
            ->setParameter(\x27false\x27, false, \x27boolean\x27);

        if (\$isPublic) {
            \$q->andWhere(\$q->expr()->eq(\x27l.isGlobal\x27, \x27:isPublic\x27))
                ->setParameter(\x27isPublic\x27, true, \x27boolean\x27);
        }

        if (\$isPreferenceCenter) {
            \$q->andWhere(\$q->expr()->eq(\x27l.isPreferenceCenter\x27, \x27:isPreferenceCenter\x27))
                ->setParameter(\x27isPreferenceCenter\x27, true, \x27boolean\x27);
        }

        return (\$singleArrayHydration) ? \$q->getQuery()->getArrayResult() : \$q->getQuery()->getResult();
    }

    /**
     * Check Lead segments by ids.
     */
    public function checkLeadSegmentsByIds(Lead \$lead, \$ids): bool
    {
        if (empty(\$ids)) {
            return false;
        }

        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27ll.leadlist_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27ll\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->in(\x27ll.leadlist_id\x27, \x27:ids\x27),
                    \$qb->expr()->eq(\x27ll.lead_id\x27, \x27:leadId\x27),
                    \$qb->expr()->eq(\x27ll.manually_removed\x27, 0)
                )
            )
            ->setParameter(\x27leadId\x27, \$lead->getId())
            ->setParameter(\x27ids\x27, \$ids, ArrayParameterType::INTEGER);

        return (bool) \$qb->executeQuery()->fetchOne();
    }

    /**
     * Return a list of global lists.
     *
     * @return array
     */
    public function getGlobalLists()
    {
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->from(LeadList::class, \x27l\x27, \x27l.id\x27);

        \$q->select(\x27partial l.{id, name, alias}\x27)
            ->where(\$q->expr()->eq(\x27l.isPublished\x27, \x27true\x27))
            ->setParameter(\x27true\x27, true, \x27boolean\x27)
            ->andWhere(\$q->expr()->eq(\x27l.isGlobal\x27, \x27:true\x27))
            ->orderBy(\x27l.name\x27);

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Return a list of global lists.
     *
     * @return array
     */
    public function getPreferenceCenterList()
    {
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->from(LeadList::class, \x27l\x27, \x27l.id\x27);

        \$q->select(\x27partial l.{id, name, publicName, alias}\x27)
            ->where(\$q->expr()->eq(\x27l.isPublished\x27, \x27true\x27))
            ->setParameter(\x27true\x27, true, \x27boolean\x27)
            ->andWhere(\$q->expr()->eq(\x27l.isPreferenceCenter\x27, \x27:true\x27))
            ->orderBy(\x27l.name\x27);

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Get a count of leads that belong to the list.
     *
     * @param int|int[] \$listIds
     *
     * @return array|int
     *
     * @throws \\Exception
     */
    public function getLeadCount(\$listIds)
    {
        if (!is_array(\$listIds)) {
            \$listIds = [\$listIds];
        }

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27count(l.lead_id) as thecount, l.leadlist_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27l\x27);

        \$countListIds = count(\$listIds);

        if (1 === \$countListIds) {
            \$q          = \$this->forceUseIndex(\$q, MAUTIC_TABLE_PREFIX.\x27manually_removed\x27);
            \$expression = \$q->expr()->eq(\x27l.leadlist_id\x27, \$listIds[0]);
        } else {
            \$expression = \$q->expr()->in(\x27l.leadlist_id\x27, \$listIds);
        }

        \$q->where(
            \$expression,
            \$q->expr()->eq(\x27l.manually_removed\x27, \x27:false\x27)
        )
            ->setParameter(\x27false\x27, false, \x27boolean\x27)
            ->groupBy(\x27l.leadlist_id\x27);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        \$return = [];
        foreach (\$result as \$r) {
            \$return[\$r[\x27leadlist_id\x27]] = (int) \$r[\x27thecount\x27];
        }

        // Ensure lists without leads have a value
        foreach (\$listIds as \$l) {
            if (!isset(\$return[\$l])) {
                \$return[\$l] = 0;
            }
        }

        return (1 === \$countListIds) ? \$return[\$listIds[0]] : \$return;
    }

    private function forceUseIndex(QueryBuilder \$qb, string \$indexName): QueryBuilder
    {
        \$fromPart             = \$qb->getQueryPart(\x27from\x27);
        \$fromPart[0][\x27alias\x27] = sprintf(\x27%s USE INDEX (%s)\x27, \$fromPart[0][\x27alias\x27], \$indexName);
        \$qb->resetQueryPart(\x27from\x27);
        \$qb->from(\$fromPart[0][\x27table\x27], \$fromPart[0][\x27alias\x27]);

        return \$qb;
    }

    public function arrangeFilters(\$filters): array
    {
        \$objectFilters = [];
        if (empty(\$filters)) {
            \$objectFilters[\x27lead\x27][] = \$filters;
        }
        foreach (\$filters as \$filter) {
            \$object = \$filter[\x27object\x27] ?? \x27lead\x27;
            switch (\$object) {
                case \x27company\x27:
                    \$objectFilters[\x27company\x27][] = \$filter;
                    break;
                default:
                    \$objectFilters[\x27lead\x27][] = \$filter;
                    break;
            }
        }

        return \$objectFilters;
    }

    public function setDispatcher(EventDispatcherInterface \$dispatcher): void
    {
        \$this->dispatcher = \$dispatcher;
    }

    /**
     * @return QueryBuilder
     */
    protected function createFilterExpressionSubQuery(\$table, \$alias, \$column, \$value, array &\$parameters, \$leadId = null, array \$subQueryFilters = [])
    {
        \$subQb   = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$subExpr = [];

        foreach (\$subQueryFilters as \$subColumn => \$subParameter) {
            \$subExpr[] = \$subQb->expr()->eq(\$subColumn, \":\$subParameter\");
        }

        if (\x27leads\x27 !== \$table) {
            \$subExpr[] = \$subQb->expr()->eq(\$alias.\x27.lead_id\x27, \x27l.id\x27);
        }

        // Specific lead
        if (!empty(\$leadId)) {
            \$columnName = (\x27leads\x27 === \$table) ? \x27id\x27 : \x27lead_id\x27;
            \$subExpr[]  = \$subQb->expr()->eq(\$alias.\x27.\x27.\$columnName, \$leadId);
        }

        if (null !== \$value && !empty(\$column)) {
            \$subFilterParamter = \$this->generateRandomParameterName();
            \$subFunc           = \x27eq\x27;
            if (is_array(\$value)) {
                \$subFunc                        = \x27in\x27;
                \$subExpr[]                      = \$subQb->expr()->in(sprintf(\x27%s.%s\x27, \$alias, \$column), \":\$subFilterParamter\");
                \$parameters[\$subFilterParamter] = [\x27value\x27 => \$value, \x27type\x27 => ArrayParameterType::STRING];
            } else {
                \$parameters[\$subFilterParamter] = \$value;
            }

            \$subExpr = \$subQb->expr()->\$subFunc(sprintf(\x27%s.%s\x27, \$alias, \$column), \":\$subFilterParamter\");
        }

        \$subQb->expr()->and(...\$subExpr);

        \$subQb->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\$table, \$alias)
            ->where(\$subExpr);

        return \$subQb;
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|QueryBuilder \$q
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            [
                \x27l.name\x27,
                \x27l.alias\x27,
            ]
        );
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|QueryBuilder \$q
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        [\$expr, \$parameters] = parent::addStandardSearchCommandWhereClause(\$q, \$filter);
        if (\$expr) {
            return [\$expr, \$parameters];
        }

        \$command         = \$filter->command;
        \$unique          = \$this->generateRandomParameterName();
        \$returnParameter = false; // returning a parameter that is not used will lead to a Doctrine error

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.lead.list.searchcommand.isglobal\x27):
            case \$this->translator->trans(\x27mautic.lead.list.searchcommand.isglobal\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->eq(\x27l.isGlobal\x27, \":\$unique\");
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->like(\x27l.name\x27, \x27:\x27.\$unique);
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.list.searchcommand.filters_field\x27):
            case \$this->translator->trans(\x27mautic.lead.list.searchcommand.filters_field\x27, [], null, \x27en_US\x27):
                \$pattern         = sprintf(\x27%%s:5:\"field\";s:%d:\"%s\"%%\x27, strlen(\$filter->string), \$filter->string);
                \$expr            = \$q->expr()->like(\x27l.filters\x27, \x27:\x27.\$unique);
                \$forceParameters = [\$unique => \$pattern];
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27leadlist_id\x27,
                    \x27lead_list_projects_xref\x27,
                    \x27l\x27,
                    \$filter->string,
                    \$filter->not
                );
        }

        if (!empty(\$forceParameters)) {
            \$parameters = \$forceParameters;
        } elseif (\$returnParameter) {
            \$string     = (\$filter->strict) ? \$filter->string : \"%{\$filter->string}%\";
            \$parameters = [\"\$unique\" => \$string];
        }

        return [
            \$expr,
            \$parameters,
        ];
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.lead.list.searchcommand.isglobal\x27,
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
            \x27mautic.core.searchcommand.name\x27,
            \x27mautic.core.searchcommand.ismine\x27,
            \x27mautic.core.searchcommand.category\x27,
            \x27mautic.lead.list.searchcommand.filters_field\x27,
            \x27mautic.project.searchcommand.name\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    public function getRelativeDateStrings(): array
    {
        \$keys = self::getRelativeDateTranslationKeys();

        \$strings = [];
        foreach (\$keys as \$key) {
            \$strings[\$key] = \$this->translator->trans(\$key);
        }

        return \$strings;
    }

    public static function getRelativeDateTranslationKeys(): array
    {
        return [
            \x27mautic.lead.list.month_last\x27,
            \x27mautic.lead.list.month_next\x27,
            \x27mautic.lead.list.month_this\x27,
            \x27mautic.lead.list.today\x27,
            \x27mautic.lead.list.tomorrow\x27,
            \x27mautic.lead.list.yesterday\x27,
            \x27mautic.lead.list.week_last\x27,
            \x27mautic.lead.list.week_next\x27,
            \x27mautic.lead.list.week_this\x27,
            \x27mautic.lead.list.year_last\x27,
            \x27mautic.lead.list.year_next\x27,
            \x27mautic.lead.list.year_this\x27,
            \x27mautic.lead.list.anniversary\x27,
        ];
    }

    /**
     * @return array<array<string>>
     */
    protected function getDefaultOrder(): array
    {
        return [
            [\x27l.name\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27l\x27;
    }

    public function leadListExists(int \$id): bool
    {
        \$tableName = MAUTIC_TABLE_PREFIX.\x27lead_lists\x27;
        \$result    = (int) \$this->getEntityManager()->getConnection()
            ->executeQuery(\"SELECT EXISTS(SELECT 1 FROM {\$tableName} WHERE id = {\$id})\")
            ->fetchOne();

        return 1 === \$result;
    }

    /**
     * Returns array of campaigns related to this segment.
     *
     * @return array<int, string>
     */
    public function getSegmentCampaigns(int \$segmentId): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27clx.campaign_id, c.name\x27)
            ->distinct()
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref\x27, \x27clx\x27)
            ->join(\x27clx\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27c.id = clx.campaign_id\x27);
        \$q->where(
            \$q->expr()->eq(\x27clx.leadlist_id\x27, \$segmentId)
        );

        \$lists   = [];
        \$results = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$results as \$row) {
            \$lists[\$row[\x27campaign_id\x27]] = \$row[\x27name\x27];
        }

        return \$lists;
    }

    public function isContactInAnySegment(int \$contactId): bool
    {
        \$tableName = MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27;

        \$sql = <<<SQL
            SELECT leadlist_id 
            FROM \$tableName
            WHERE lead_id = ?
                AND manually_removed = 0
            LIMIT 1
SQL;

        \$segmentIds = \$this->getEntityManager()->getConnection()
            ->executeQuery(
                \$sql,
                [\$contactId],
                [\\PDO::PARAM_INT]
            )
            ->fetchFirstColumn();

        return !empty(\$segmentIds);
    }

    public function isNotContactInAnySegment(int \$contactId): bool
    {
        return !\$this->isContactInAnySegment(\$contactId);
    }

    /**
     * @param int[] \$expectedSegmentIds
     */
    public function isContactInSegments(int \$contactId, array \$expectedSegmentIds): bool
    {
        \$segmentIds = \$this->fetchContactToSegmentIdsRelationships(\$contactId, \$expectedSegmentIds);

        return !empty(\$segmentIds);
    }

    /**
     * @param int[] \$expectedSegmentIds
     */
    public function isNotContactInSegments(int \$contactId, array \$expectedSegmentIds): bool
    {
        \$segmentIds = \$this->fetchContactToSegmentIdsRelationships(\$contactId, \$expectedSegmentIds);

        if (empty(\$segmentIds)) {
            return true; // Contact is not associated wit any segment
        }

        foreach (\$expectedSegmentIds as \$expectedSegmentId) {
            if (in_array(\$expectedSegmentId, \$segmentIds)) { // No exact type comparison used!
                return false;
            }
        }

        return true;
    }

    /**
     * @param int[] \$expectedSegmentIds
     */
    public function isContactInAllSegments(int \$contactId, array \$expectedSegmentIds): bool
    {
        \$segmentIds = \$this->fetchContactToSegmentIdsRelationships(\$contactId, \$expectedSegmentIds);

        return count(\$segmentIds) === count(\$expectedSegmentIds);
    }

    /**
     * @param int[] \$expectedSegmentIds
     */
    public function isNotContactInAllSegments(int \$contactId, array \$expectedSegmentIds): bool
    {
        \$segmentIds = \$this->fetchContactToSegmentIdsRelationships(\$contactId, \$expectedSegmentIds);

        return [] === \$segmentIds;
    }

    /**
     * @param int[] \$expectedSegmentIds
     *
     * @return int[]
     */
    private function fetchContactToSegmentIdsRelationships(int \$contactId, array \$expectedSegmentIds): array
    {
        \$tableName = MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27;

        \$sql = <<<SQL
            SELECT leadlist_id 
            FROM \$tableName
            WHERE lead_id = ?
                AND leadlist_id IN (?)
                AND manually_removed = 0
SQL;

        return \$this->getEntityManager()->getConnection()
            ->executeQuery(
                \$sql,
                [\$contactId, \$expectedSegmentIds],
                [
                    \\PDO::PARAM_INT,
                    ArrayParameterType::INTEGER,
                ]
            )
            ->fetchFirstColumn();
    }

    public function setSegmentAsDeleted(int \$leadListId): void
    {
        \$dateTime = (new \\DateTimeImmutable())->format(DateTimeHelper::FORMAT_DB);

        \$this->getEntityManager()->getConnection()->update(
            MAUTIC_TABLE_PREFIX.LeadList::TABLE_NAME,
            [\x27deleted\x27   => \$dateTime, \x27is_published\x27 => 0],
            [\x27id\x27        => \$leadListId]
        );
    }

    /**
     * @return mixed[]
     */
    public function getAllSegments(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27title\x27, \x27title\x27);
        \$rsm->addScalarResult(\x27item_id\x27, \x27item_id\x27);
        \$rsm->addScalarResult(\x27is_published\x27, \x27is_published\x27);
        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            ll.name as title, 
            ll.id as item_id,
            ll.is_published as is_published
            FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_lists ll\x27, \$rsm);

        return \$query->getResult();
    }

    /**
     * @return mixed[]
     */
    public function getCampaignEntryPoints(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27item_id\x27, \x27item_id\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            leadlist_id as item_id
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaign_leadlist_xref
            GROUP BY leadlist_id\x27, \$rsm);

        return \$query->getResult();
    }

    /**
     * @return mixed[]
     */
    public function getEmailIncludeExcludeList(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27item_id\x27, \x27item_id\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            leadlist_id as item_id
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27email_list_xref 
            GROUP BY leadlist_id\x27, \$rsm);

        \$included = \$query->getResult();

        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27item_id\x27, \x27item_id\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            leadlist_id as item_id
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27email_list_excluded 
            GROUP BY leadlist_id\x27, \$rsm);

        \$excluded = \$query->getResult();

        return array_merge(\$included, \$excluded);
    }

    /**
     * @return mixed[]
     */
    public function getCampaignChangeSegmentAction(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27properties\x27, \x27properties\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            properties 
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaign_events ce 
        WHERE ce.type = \\\x27lead.changelist\\\x27\x27, \$rsm);

        \$segmentIds = [];
        foreach (\$query->getResult() as \$property) {
            \$property       = unserialize(\$property[\x27properties\x27]);
            \$segmentIds     = array_merge(\$property[\x27addToLists\x27], \$property[\x27removeFromLists\x27], \$segmentIds);
        }

        return array_map(fn (\$segment) => [\x27item_id\x27 => (string) \$segment], \$segmentIds);
    }

    /**
     * @return mixed[]
     */
    public function getFilterSegmentsAction(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27filters\x27, \x27filters\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            filters 
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \$rsm);

        \$childSegmentIds = [];

        foreach (\$query->getResult() as \$rowFilters) {
            \$segmentMembershipFilters = array_filter(
                unserialize(\$rowFilters[\x27filters\x27]),
                fn (array \$filter) => \x27leadlist\x27 === \$filter[\x27type\x27]
            );

            foreach (\$segmentMembershipFilters as \$filter) {
                if (is_array(\$filter[\x27properties\x27][\x27filter\x27])) {
                    foreach (\$filter[\x27properties\x27][\x27filter\x27] as \$childSegmentId) {
                        \$childSegmentIds[] = [\x27item_id\x27 => (string) \$childSegmentId];
                    }
                }
            }
        }

        return \$childSegmentIds;
    }

    /**
     * @return mixed[]
     */
    public function getLeadListLeads(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27item_id\x27, \x27item_id\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            leadlist_id as item_id
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_lists_leads
            GROUP BY leadlist_id\x27, \$rsm);

        return \$query->getResult();
    }

    /**
     * @return mixed[]
     */
    public function getNotificationIncludedList(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27item_id\x27, \x27item_id\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            leadlist_id as item_id
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27push_notification_list_xref
            GROUP BY leadlist_id\x27, \$rsm);

        return \$query->getResult();
    }

    /**
     * @return mixed[]
     */
    public function getSMSIncludedList(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27item_id\x27, \x27item_id\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            leadlist_id as item_id
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27sms_message_list_xref
            GROUP BY leadlist_id\x27, \$rsm);

        return \$query->getResult();
    }

    /**
     * @return mixed[]
     */
    public function getFormAction(): array
    {
        \$rsm = new ResultSetMapping();
        \$rsm->addScalarResult(\x27properties\x27, \x27properties\x27);

        \$query = \$this->getEntityManager()->createNativeQuery(\x27SELECT 
            properties 
        FROM \x27.MAUTIC_TABLE_PREFIX.\x27form_actions fa 
        WHERE fa.type = \\\x27lead.changelist\\\x27\x27, \$rsm);

        \$segmentIds = [];
        foreach (\$query->getResult() as \$property) {
            \$property       = unserialize(\$property[\x27properties\x27]);
            \$segmentIds     = array_merge(\$property[\x27addToLists\x27], \$property[\x27removeFromLists\x27], \$segmentIds);
        }

        return array_map(fn (\$segment) => [\x27item_id\x27 => (string) \$segment], \$segmentIds);
    }

    /**
     * @return int[]
     */
    public function getLeadSegmentIds(int \$leadId): array
    {
        \$qb = \$this->getEntityManager()->createQueryBuilder();
        \$qb->select(\x27ll.id\x27)
            ->from(LeadList::class, \x27ll\x27)
            ->innerJoin(\x27ll.leads\x27, \x27l\x27)
            ->where(
                \$qb->expr()->eq(\x27l.lead\x27, \x27:leadId\x27)
            )
            ->setParameter(\x27leadId\x27, \$leadId);
        \$result = \$qb->getQuery()->getArrayResult();

        return array_column(\$result, \x27id\x27);
    }

    /**
     * Get segment IDs for a contact.
     *
     * @param string \$contactId Contact ID (supports BIGINT UNSIGNED)
     *
     * @return int[]
     */
    public function getContactSegmentIds(string \$contactId): array
    {
        \$result = \$this->getEntityManager()
            ->getConnection()
            ->createQueryBuilder()
            ->select(\x27ll.leadlist_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27ll\x27)
            ->innerJoin(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27l\x27, \x27ll.leadlist_id = l.id\x27)
            ->where(\x27ll.lead_id = :contactId\x27)
            ->andWhere(\x27ll.manually_removed = 0\x27)
            ->andWhere(\x27l.is_published = 1\x27)
            ->setParameter(\x27contactId\x27, \$contactId)
            ->orderBy(\x27ll.leadlist_id\x27, \x27ASC\x27)
            ->executeQuery()
            ->fetchAllNumeric();

        return array_map(fn (\$row) => (int) \$row[0], \$result);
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
        return "@bundles/LeadBundle/Entity/LeadListRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadListRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadListRepository.php");
    }
}
