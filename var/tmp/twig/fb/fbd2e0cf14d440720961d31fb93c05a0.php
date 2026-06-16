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

/* @bundles/LeadBundle/Entity/CustomFieldRepositoryTrait.php */
class __TwigTemplate_08d5fb12e4e9427018957761588b51df extends Template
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

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\Exception;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Cache\\ResultCacheHelper;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\LeadBundle\\Controller\\ListController;
use Mautic\\LeadBundle\\Helper\\CustomFieldHelper;

trait CustomFieldRepositoryTrait
{
    protected \$useDistinctCount = false;

    /**
     * @var array
     */
    protected \$customFieldList = [];

    /**
     * @var string
     */
    protected \$uniqueIdentifiersOperator;

    /**
     * @param string \$object
     * @param array  \$args
     */
    public function getEntitiesWithCustomFields(\$object, \$args, \$resultsCallback = null)
    {
        \$skipOrdering           = \$args[\x27skipOrdering\x27] ?? false;
        [\$fields, \$fixedFields] = \$this->getCustomFieldList(\$object);

        // Fix arguments if necessary
        \$args = \$this->convertOrmProperties(\$this->getClassName(), \$args);

        // DBAL
        /** @var QueryBuilder \$dq */
        \$dq = \$args[\x27qb\x27] ?? \$this->getEntitiesDbalQueryBuilder();

        // Generate where clause first to know if we need to use distinct on primary ID or not
        \$this->useDistinctCount = false;
        \$this->buildWhereClause(\$dq, \$args);

        if (!empty(\$args[\x27withTotalCount\x27]) || !isset(\$args[\x27count\x27])) {
            // Distinct is required here to get the correct count when group by is used due to applied filters
            \$countSelect = (\$this->useDistinctCount) ? \x27COUNT(DISTINCT(\x27.\$this->getTableAlias().\x27.id))\x27 : \x27COUNT(\x27.\$this->getTableAlias().\x27.id)\x27;
            \$dq->select(\$countSelect.\x27 as count\x27);

            // Advanced search filters may have set a group by and if so, let\x27s remove it for the count.
            if (\$groupBy = \$dq->getQueryPart(\x27groupBy\x27)) {
                \$dq->resetQueryPart(\x27groupBy\x27);
            }

            // get a total count
            if (!empty(\$args[\x27totalCountTtl\x27])) {
                \$statement = ResultCacheHelper::executeCachedDbalQuery(\$this->getEntityManager()->getConnection(), \$dq, new ResultCacheOptions(\$object.\x27-total-count\x27, \$args[\x27totalCountTtl\x27]));
            } else {
                \$statement = \$dq->executeQuery();
            }

            \$result = \$statement->fetchAllAssociative();
            \$total  = (\$result) ? \$result[0][\x27count\x27] : 0;
        } else {
            \$total = \$args[\x27count\x27];
        }

        if (!\$total && !empty(\$args[\x27withTotalCount\x27])) {
            \$results = [];
        } else {
            if (isset(\$groupBy) && \$groupBy) {
                \$dq->groupBy(\$groupBy);
            }
            // now get the actual paginated results

            \$this->buildOrderByClause(\$dq, \$args);
            \$this->buildLimiterClauses(\$dq, \$args);

            \$dq->resetQueryPart(\x27select\x27);
            \$this->buildSelectClause(\$dq, \$args);

            \$results = \$dq->executeQuery()->fetchAllAssociative();
            if (isset(\$args[\x27route\x27]) && ListController::ROUTE_SEGMENT_CONTACTS == \$args[\x27route\x27]) {
                unset(\$args[\x27select\x27]); // Our purpose of getting list of ids has already accomplished. We no longer need this.
            }

            // loop over results to put fields in something that can be assigned to the entities
            \$fieldValues = [];
            \$groups      = \$this->getFieldGroups();

            foreach (\$results as \$result) {
                \$id = \$result[\x27id\x27];
                // unset all the columns that are not fields
                \$this->removeNonFieldColumns(\$result, \$fixedFields);

                foreach (\$result as \$k => \$r) {
                    if (isset(\$fields[\$k])) {
                        \$fieldValues[\$id][\$fields[\$k][\x27group\x27]][\$fields[\$k][\x27alias\x27]]          = \$fields[\$k];
                        \$fieldValues[\$id][\$fields[\$k][\x27group\x27]][\$fields[\$k][\x27alias\x27]][\x27value\x27] = \$r;
                    }
                }

                // make sure each group key is present
                foreach (\$groups as \$g) {
                    if (!isset(\$fieldValues[\$id][\$g])) {
                        \$fieldValues[\$id][\$g] = [];
                    }
                }
            }

            unset(\$results, \$fields);

            // get an array of IDs for ORM query
            \$ids = array_keys(\$fieldValues);

            if (count(\$ids)) {
                if (\$skipOrdering) {
                    \$alias = \$this->getTableAlias();
                    \$q     = \$this->getEntityManager()->createQueryBuilder();
                    \$q->select(\$alias)
                        ->from(Lead::class, \$alias, \$alias.\x27.id\x27)
                        ->indexBy(\$alias, \$alias.\x27.id\x27);
                } else {
                    // ORM

                    // build the order by id since the order was applied above
                    // unfortunately, doctrine does not have a way to natively support this and can\x27t use MySQL\x27s FIELD function
                    // since we have to be cross-platform; it\x27s way ugly

                    // We should probably totally ditch orm for leads

                    // This \"hack\" is in place to allow for custom ordering in the API.
                    // See https://github.com/mautic/mautic/pull/7494#issuecomment-600970208
                    \$order = \x27(CASE\x27;
                    foreach (\$ids as \$count => \$id) {
                        \$order .= \x27 WHEN \x27.\$this->getTableAlias().\x27.id = \x27.\$id.\x27 THEN \x27.\$count;
                        ++\$count;
                    }
                    \$order .= \x27 ELSE \x27.\$count.\x27 END) AS HIDDEN ORD\x27;

                    // ORM - generates lead entities
                    /** @var \\Doctrine\\ORM\\QueryBuilder \$q */
                    \$q = \$this->getEntitiesOrmQueryBuilder(\$order, \$args);
                    \$this->buildSelectClause(\$dq, \$args);

                    \$q->orderBy(\x27ORD\x27, Order::Ascending->value);
                }

                // only pull the leads as filtered via DBAL
                \$q->where(
                    \$q->expr()->in(\$this->getTableAlias().\x27.id\x27, \x27:entityIds\x27)
                )->setParameter(\x27entityIds\x27, \$ids);

                \$results = \$q->getQuery()
                    ->useQueryCache(false) // the query contains ID\x27s, so there is no use in caching it
                    ->getResult();

                // assign fields
                /** @var Lead \$r */
                foreach (\$results as \$r) {
                    \$id = \$r->getId();
                    \$r->setFields(\$fieldValues[\$id]);

                    if (is_callable(\$resultsCallback)) {
                        \$resultsCallback(\$r);
                    }
                }
            } else {
                \$results = [];
            }
        }

        return (!empty(\$args[\x27withTotalCount\x27])) ?
            [
                \x27count\x27   => \$total,
                \x27results\x27 => \$results,
            ] : \$results;
    }

    /**
     * @param bool   \$byGroup
     * @param string \$object
     *
     * @return array
     */
    public function getFieldValues(\$id, \$byGroup = true, \$object = \x27lead\x27)
    {
        // use DBAL to get entity fields
        \$q = \$this->getEntitiesDbalQueryBuilder();

        if (is_array(\$id)) {
            \$this->buildSelectClause(\$q, \$id);
            \$id = \$id[\x27id\x27];
        } else {
            \$q->select(\$this->getTableAlias().\x27.*\x27);
        }

        \$q->where(\$this->getTableAlias().\x27.id = \x27.(int) \$id);
        \$values = \$q->executeQuery()->fetchAssociative();

        return \$this->formatFieldValues(\$values, \$byGroup, \$object);
    }

    /**
     * Gets a list of unique values from fields for autocompletes.
     *
     * @param string \$search
     * @param int    \$limit
     * @param int    \$start
     *
     * @return array
     */
    public function getValueList(\$field, \$search = \x27\x27, \$limit = 10, \$start = 0)
    {
        // Includes prefix
        \$table = \$this->getEntityManager()->getClassMetadata(\$this->getClassName())->getTableName();
        \$col   = \$this->getTableAlias().\x27.\x27.\$field;
        \$q     = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\"DISTINCT \$col\")
            ->from(\$table, \x27l\x27);

        \$q->where(
            \$q->expr()->and(
                \$q->expr()->neq(\$col, \$q->expr()->literal(\x27\x27)),
                \$q->expr()->isNotNull(\$col)
            )
        );

        if (!empty(\$search)) {
            \$q->andWhere(\"\$col LIKE :search\")
                ->setParameter(\x27search\x27, \"{\$search}%\");
        }

        \$q->orderBy(\$col);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Persist an array of entities.
     *
     * @param array \$entities
     */
    public function saveEntities(\$entities): void
    {
        foreach (\$entities as \$entity) {
            // Leads cannot be batched due to requiring the ID to update the fields
            \$this->saveEntity(\$entity);
        }
    }

    public function saveEntity(\$entity, \$flush = true): void
    {
        \$this->preSaveEntity(\$entity);

        \$this->getEntityManager()->persist(\$entity);

        if (\$flush) {
            \$this->getEntityManager()->flush(\$entity);
        }

        // Includes prefix
        \$table  = \$this->getEntityManager()->getClassMetadata(\$this->getClassName())->getTableName();
        \$fields = \$entity->getUpdatedFields();
        if (method_exists(\$entity, \x27getChanges\x27)) {
            \$changes = \$entity->getChanges();

            // remove the fields that are part of changes as they were already saved via a setter
            \$fields = array_diff_key(\$fields, \$changes);
        }

        \$this->prepareDbalFieldsForSave(\$fields);

        if (!empty(\$fields)) {
            \$this->getEntityManager()->getConnection()->update(\$table, \$fields, [\x27id\x27 => \$entity->getId()]);
        }

        \$this->postSaveEntity(\$entity);
    }

    /**
     * Function to remove non custom field columns from an arrayed lead row.
     *
     * @param array \$fixedFields
     */
    protected function removeNonFieldColumns(&\$r, \$fixedFields = [])
    {
        \$baseCols = \$this->getBaseColumns(\$this->getClassName(), true);
        foreach (\$baseCols as \$c) {
            if (!isset(\$fixedFields[\$c])) {
                unset(\$r[\$c]);
            }
        }
        unset(\$r[\x27owner_id\x27]);
    }

    /**
     * @param array  \$values
     * @param bool   \$byGroup
     * @param string \$object
     */
    protected function formatFieldValues(\$values, \$byGroup = true, \$object = \x27lead\x27): array
    {
        [\$fields, \$fixedFields] = \$this->getCustomFieldList(\$object);

        \$this->removeNonFieldColumns(\$values, \$fixedFields);

        // Reorder leadValues based on field order
        \$values = array_merge(array_flip(array_keys(\$fields)), \$values);

        \$fieldValues = [];

        // loop over results to put fields in something that can be assigned to the entities
        foreach (\$values as \$k => \$r) {
            if (isset(\$fields[\$k])) {
                \$r = CustomFieldHelper::fixValueType(\$fields[\$k][\x27type\x27], \$r);

                if (!is_null(\$r)) {
                    switch (\$fields[\$k][\x27type\x27]) {
                        case \x27number\x27:
                            \$r = (float) \$r;
                            break;
                        case \x27boolean\x27:
                            \$r = (int) \$r;
                            break;
                    }
                }

                \$alias = \$fields[\$k][\x27alias\x27];

                if (\$byGroup) {
                    \$group                                = \$fields[\$k][\x27group\x27];
                    \$fieldValues[\$group][\$alias]          = \$fields[\$k];
                    \$fieldValues[\$group][\$alias][\x27value\x27] = \$r;
                } else {
                    \$fieldValues[\$alias]          = \$fields[\$k];
                    \$fieldValues[\$alias][\x27value\x27] = \$r;
                }

                unset(\$fields[\$k]);
            }
        }

        if (\$byGroup) {
            // make sure each group key is present
            \$groups = \$this->getFieldGroups();
            foreach (\$groups as \$g) {
                if (!isset(\$fieldValues[\$g])) {
                    \$fieldValues[\$g] = [];
                }
            }
        }

        return \$fieldValues;
    }

    /**
     * Retrieves the aliases of searchable fields that are indexed and published.
     *
     * @return array<int, string>
     */
    public function getSearchableFieldAliases(LeadFieldRepository \$leadFieldRepository, string \$object): array
    {
        return \$leadFieldRepository->getSearchableFieldAliases(\$object);
    }

    /**
     * @param string \$object
     *
     * @return array [\$fields, \$fixedFields]
     */
    public function getCustomFieldList(\$object)
    {
        if (empty(\$this->customFieldList)) {
            // Get the list of custom fields
            \$results = \$this->getFieldList(\$object);

            \$fields      = [];
            \$fixedFields = [];
            foreach (\$results as \$r) {
                \$fields[\$r[\x27alias\x27]] = \$r;
                if (\$r[\x27is_fixed\x27]) {
                    \$fixedFields[\$r[\x27alias\x27]] = \$r[\x27alias\x27];
                }
            }

            \$this->customFieldList = [\$fields, \$fixedFields];
        }

        return \$this->customFieldList;
    }

    protected function prepareDbalFieldsForSave(&\$fields)
    {
        // Ensure booleans are integers
        foreach (\$fields as \$field => &\$value) {
            if (is_bool(\$value)) {
                \$fields[\$field] = (int) \$value;
            }
        }
    }

    /**
     * @return array<array<int|string>|int|string>
     *
     * @throws Exception
     */
    private function getFieldList(?string \$object = null): array
    {
        // Get the list of custom fields
        \$fq = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$fq->select(
            \x27f.id, f.label, f.alias, f.type, f.field_group as \"group\", f.object, f.is_fixed, f.properties, f.default_value\x27
        )
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_fields\x27, \x27f\x27)
            ->where(\x27f.is_published = :published\x27)
            ->setParameter(\x27published\x27, true, \x27boolean\x27)
            ->addOrderBy(\x27f.field_order\x27, \x27asc\x27);

        if (null !== \$object) {
            \$fq->andWhere(\$fq->expr()->eq(\x27object\x27, \x27:object\x27))
                ->setParameter(\x27object\x27, \$object);
        }

        return \$fq->executeQuery()->fetchAllAssociative() ?: [];
    }

    /**
     * Inherit and use in class if required to do something to the entity prior to persisting.
     */
    protected function preSaveEntity(\$entity)
    {
        // Inherit and use if required
    }

    /**
     * Inherit and use in class if required to do something with the entity after persisting.
     */
    protected function postSaveEntity(\$entity)
    {
        // Inherit and use if required
    }

    public function setUniqueIdentifiersOperator(string \$uniqueIdentifiersOperator): void
    {
        \$this->uniqueIdentifiersOperator = \$uniqueIdentifiersOperator;
    }

    public function getUniqueIdentifiersWherePart(): string
    {
        if (\$this->uniqueIdentifiersOperatorIs(CompositeExpression::TYPE_AND)) {
            return \x27andWhere\x27;
        }

        return \x27orWhere\x27;
    }

    private function uniqueIdentifiersOperatorIs(string \$operator): bool
    {
        return \$this->uniqueIdentifiersOperator === \$operator;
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
        return "@bundles/LeadBundle/Entity/CustomFieldRepositoryTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/CustomFieldRepositoryTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/CustomFieldRepositoryTrait.php");
    }
}
