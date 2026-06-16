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

/* @bundles/CoreBundle/Entity/CommonRepository.php */
class __TwigTemplate_a2d97a439456bc4293080eacfca61de3 extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use Doctrine\\Bundle\\DoctrineBundle\\Repository\\ServiceEntityRepository;
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\ExpressionBuilder;
use Doctrine\\Common\\Util\\ClassUtils;
use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\DBAL\\Query\\QueryBuilder as DbalQueryBuilder;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping\\ClassMetadataInfo;
use Doctrine\\ORM\\Query;
use Doctrine\\ORM\\QueryBuilder;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Cache\\ResultCacheHelper;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\CoreBundle\\Doctrine\\Paginator\\SimplePaginator;
use Mautic\\CoreBundle\\Event\\GlobalSearchEvent;
use Mautic\\CoreBundle\\Helper\\CsvHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\SearchStringHelper;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @template T of object
 *
 * @extends ServiceEntityRepository<T>
 */
class CommonRepository extends ServiceEntityRepository
{
    /**
     * @phpstan-param class-string<T>|null \$entityFQCN
     */
    public function __construct(ManagerRegistry \$registry, ?string \$entityFQCN = null)
    {
        parent::__construct(\$registry, \$entityFQCN ?? str_replace(\x27Repository\x27, \x27\x27, static::class));
    }

    /**
     * Stores the parsed columns and their negate status for addAdvancedSearchWhereClause().
     *
     * @var array
     */
    protected \$advancedFilterCommands = [];

    /**
     * @var User|null
     */
    protected \$currentUser;

    /**
     * @var TranslatorInterface
     */
    protected \$translator;

    /**
     * This eliminates chance for parameter name collision.
     *
     * @see CommonRepository::generateRandomParameterName()
     *
     * @var int
     */
    protected \$lastUsedParameterId = 0;

    /**
     * @var ExpressionBuilder|null
     */
    private \$expressionBuilder;

    /**
     * @param string \$alias
     * @param object \$entity
     *
     * @return mixed
     */
    public function checkUniqueAlias(\$alias, \$entity = null)
    {
        \$q = \$this->createQueryBuilder(\x27e\x27)
                  ->select(\x27count(e.id) as aliascount\x27)
                  ->where(\x27e.alias = :alias\x27);
        \$q->setParameter(\x27alias\x27, \$alias);

        if (!empty(\$entity) && \$entity->getId()) {
            \$q->andWhere(\x27e.id != :id\x27);
            \$q->setParameter(\x27id\x27, \$entity->getId());
        }

        \$results = \$q->getQuery()->getSingleResult();

        return \$results[\x27aliascount\x27];
    }

    /**
     * Examines the arguments passed to getEntities and converts ORM properties to dBAL column names.
     *
     * @param string \$entityClass
     */
    public function convertOrmProperties(\$entityClass, array \$args): array
    {
        \$properties = \$this->getBaseColumns(\$entityClass);

        // check force filters
        if (isset(\$args[\x27filter\x27][\x27force\x27]) && is_array(\$args[\x27filter\x27][\x27force\x27])) {
            \$this->convertOrmPropertiesToColumns(\$args[\x27filter\x27][\x27force\x27], \$properties);
        }

        if (isset(\$args[\x27filter\x27][\x27where\x27]) && is_array(\$args[\x27filter\x27][\x27where\x27])) {
            \$this->convertOrmPropertiesToColumns(\$args[\x27filter\x27][\x27where\x27], \$properties);
        }

        // check order by
        if (isset(\$args[\x27order\x27])) {
            if (is_array(\$args[\x27order\x27])) {
                foreach (\$args[\x27order\x27] as &\$o) {
                    \$alias = \x27\x27;
                    if (str_contains(\$o, \x27.\x27)) {
                        [\$alias, \$o] = explode(\x27.\x27, \$o);
                    }

                    if (in_array(\$o, \$properties)) {
                        \$o = preg_replace(\x27/(?<=\\\\w)(?=[A-Z])/\x27, \x27_\$1\x27, \$o);
                        \$o = strtolower(\$o);
                    }

                    \$o = (!empty(\$alias)) ? \$alias.\x27.\x27.\$o : \$o;
                }
            }
        }

        return \$args;
    }

    /**
     * @param class-string \$className
     *
     * @throws \\Doctrine\\ORM\\Mapping\\MappingException
     * @throws \\Exception
     */
    public function createFromArray(\$className, &\$data): object
    {
        \$entity        = new \$className();
        \$meta          = \$this->_em->getClassMetadata(\$className);
        \$ormProperties = \$this->getBaseColumns(\$className, true);

        foreach (\$ormProperties as \$property => \$dbCol) {
            if (isset(\$data[\$dbCol])) {
                \$v = \$data[\$dbCol];

                if (\$v && \$meta->hasAssociation(\$property)) {
                    \$map = \$meta->getAssociationMapping(\$property);
                    \$v   = \$this->_em->getRepository(\$map[\x27targetEntity\x27])->find(\$v);
                    if (empty(\$v)) {
                        throw new \\Exception(\x27Associate data not found\x27);
                    }
                }

                \$method = \x27set\x27.ucfirst(\$property);
                if (method_exists(\$entity, \$method)) {
                    \$entity->\$method(\$v);
                }

                unset(\$data[\$dbCol]);
            }
        }

        return \$entity;
    }

    /**
     * Delete an array of entities.
     *
     * @param array \$entities
     */
    public function deleteEntities(\$entities): void
    {
        // iterate over the results so the events are dispatched on each delete
        \$batchSize = 20;
        \$i         = 0;
        foreach (\$entities as \$entity) {
            \$this->deleteEntity(\$entity, false);

            if (0 === ++\$i % \$batchSize) {
                \$this->_em->flush();
            }
        }
        \$this->_em->flush();
    }

    /**
     * Delete an entity through the repository.
     *
     * @param object \$entity
     * @param bool   \$flush  true by default; use false if persisting in batches
     */
    public function deleteEntity(\$entity, \$flush = true): void
    {
        // delete entity
        \$this->_em->remove(\$entity);

        if (\$flush) {
            \$this->_em->flush();
        }
    }

    public function detachEntities(array \$entities): void
    {
        foreach (\$entities as \$entity) {
            \$this->getEntityManager()->detach(\$entity);
        }
    }

    /**
     * @param mixed \$entity
     */
    public function detachEntity(\$entity): void
    {
        \$this->getEntityManager()->detach(\$entity);
    }

    public function refetchEntity(object &\$entity): void
    {
        if (\$this->getEntityManager()->contains(\$entity)) {
            \$this->getEntityManager()->detach(\$entity);

            \$metadata         = \$this->getEntityManager()->getClassMetadata(ClassUtils::getClass(\$entity));
            \$identifierValues = \$metadata->getIdentifierValues(\$entity);
            if (count(\$identifierValues) > 1) {
                throw new \\RuntimeException(\x27Multiple identifiers are not supported.\x27);
            }

            \$entity = \$this->getEntity(array_pop(\$identifierValues));
        }
    }

    /**
     * @return mixed|null
     */
    public function findOneBySlugs(\$alias, \$catAlias = null, \$lang = null)
    {
        try {
            \$q = \$this->createQueryBuilder(\$this->getTableAlias())
                      ->setParameter(\x27alias\x27, \$alias);

            \$expr = \$q->expr()->andX(
                \$q->expr()->eq(\$this->getTableAlias().\x27.alias\x27, \x27:alias\x27)
            );

            \$metadata = \$this->getClassMetadata();

            if (null !== \$catAlias) {
                if (isset(\$metadata->associationMappings[\x27category\x27])) {
                    \$q->leftJoin(\$this->getTableAlias().\x27.category\x27, \x27category\x27)
                      ->setParameter(\x27catAlias\x27, \$catAlias);

                    \$expr->add(
                        \$q->expr()->eq(\x27category.alias\x27, \x27:catAlias\x27)
                    );
                } else {
                    // This entity does not have a category mapping so return null

                    return null;
                }
            }

            if (isset(\$metadata->fieldMappings[\x27language\x27])) {
                if (\$lang) {
                    // Find the landing page with the specific requested locale
                    \$q->setParameter(\x27lang\x27, \$lang);

                    \$expr->add(
                        \$q->expr()->eq(\$this->getTableAlias().\x27.language\x27, \x27:lang\x27)
                    );
                } elseif (isset(\$metadata->associationMappings[\x27translationParent\x27])) {
                    // Find the parent translation
                    \$expr->add(
                        \$q->expr()->isNull(\$this->getTableAlias().\x27.translationParent\x27)
                    );
                }
            }

            // Check for variants and return parent only
            if (isset(\$metadata->associationMappings[\x27variantParent\x27])) {
                \$expr->add(
                    \$q->expr()->isNull(\$this->getTableAlias().\x27.variantParent\x27)
                );
            }

            \$q->where(\$expr);

            \$entity = \$q->getQuery()->getSingleResult();
        } catch (\\Exception) {
            \$entity = null;
        }

        return \$entity;
    }

    /**
     * Gets the properties of an ORM entity.
     *
     * @param string \$entityClass
     * @param bool   \$returnColumnNames
     *
     * @return array
     */
    public function getBaseColumns(\$entityClass, \$returnColumnNames = false)
    {
        static \$baseCols = [true => [], false => []];

        if (\$this->getEntityName() === \$entityClass) {
            if (empty(\$baseCols[\$returnColumnNames][\$entityClass])) {
                // Use metadata
                \$metadata                      = \$this->getClassMetadata();
                \$baseCols[true][\$entityClass]  = \$metadata->getColumnNames();
                \$baseCols[false][\$entityClass] = \$metadata->getFieldNames();

                foreach (\$metadata->getAssociationMappings() as \$field => \$association) {
                    if (in_array(\$association[\x27type\x27], [ClassMetadataInfo::ONE_TO_ONE, ClassMetadataInfo::MANY_TO_ONE])) {
                        \$baseCols[true][\$entityClass][]  = \$association[\x27joinColumns\x27][0][\x27name\x27];
                        \$baseCols[false][\$entityClass][] = \$field;
                    }
                }
            }

            return \$baseCols[\$returnColumnNames][\$entityClass];
        }

        return \$this->getEntityManager()->getRepository(\$entityClass)->getBaseColumns(\$entityClass, \$returnColumnNames);
    }

    /**
     * @param array<string, string|array<int, array<int|string, int|string|bool|null>>> \$filter
     */
    public function getEntitiesForGlobalSearch(array \$filter): Paginator
    {
        \$args = [
            \x27filter\x27           => \$filter,
            \x27start\x27            => 0,
            \x27limit\x27            => GlobalSearchEvent::RESULTS_LIMIT,
            \x27ignore_paginator\x27 => false,
        ];

        return \$this->getEntities(\$args);
    }

    /**
     * Get a list of entities.
     *
     * @param array<string,mixed> \$args
     *
     * @return object[]|array<int,mixed>|iterable<object>|\\Doctrine\\ORM\\Internal\\Hydration\\IterableResult<object>|Paginator<object>|SimplePaginator<mixed>
     */
    public function getEntities(array \$args = [])
    {
        \$alias = \$this->getTableAlias();

        if (isset(\$args[\x27qb\x27])) {
            \$q = \$args[\x27qb\x27];
        } else {
            \$q = \$this->_em
                ->createQueryBuilder()
                ->select(\$alias)
                ->from(\$this->getEntityName(), \$alias, \"{\$alias}.id\");

            if (\$this->getClassMetadata()->hasAssociation(\x27category\x27)) {
                \$q->leftJoin(\$this->getTableAlias().\x27.category\x27, \x27cat\x27);
            }
        }

        \$this->buildClauses(\$q, \$args);
        \$query = \$q->getQuery();

        if (isset(\$args[\x27result_cache\x27])) {
            if (!\$args[\x27result_cache\x27] instanceof ResultCacheOptions) {
                throw new \\InvalidArgumentException(sprintf(\x27The value of the key \"result_cache\" must be an instance of \"%s\"\x27, ResultCacheOptions::class));
            }

            ResultCacheHelper::enableOrmQueryCache(\$query, \$args[\x27result_cache\x27]);
        }

        if (isset(\$args[\x27hydration_mode\x27])) {
            \$hydrationMode = constant(\x27\\\\Doctrine\\\\ORM\\\\Query::\x27.strtoupper(\$args[\x27hydration_mode\x27]));
            \$query->setHydrationMode(\$hydrationMode);
        } else {
            \$hydrationMode = Query::HYDRATE_OBJECT;
        }

        if (array_key_exists(\x27iterable_mode\x27, \$args) && true === \$args[\x27iterable_mode\x27]) {
            // Hydrate one by one
            return \$query->toIterable([], \$hydrationMode);
        }

        if (empty(\$args[\x27ignore_paginator\x27])) {
            if (!empty(\$args[\x27use_simple_paginator\x27])) {
                // FAST paginator that can handle only simple queries using no joins or ManyToOne joins.
                return new SimplePaginator(\$query);
            }

            // SLOW paginator that can handle complex queries using oneToMany/ManyToMany joins.
            return new Paginator(\$query, false);
        }

        // All results
        return \$query->getResult(\$hydrationMode);
    }

    /**
     * Get a single entity.
     *
     * @param int \$id
     */
    public function getEntity(\$id = 0): ?object
    {
        try {
            if (is_array(\$id)) {
                \$q = \$this->createQueryBuilder(\$this->getTableAlias());
                \$this->buildSelectClause(\$q, \$id[\x27select\x27]);
                \$q->where(\$this->getTableAlias().\x27.id = :id\x27)
                ->setParameter(\x27id\x27, (int) \$id[\x27id\x27]);
                \$entity = \$q->getQuery()->getSingleResult();
            } else {
                \$entity = \$this->find((int) \$id);
            }
        } catch (\\Exception) {
            \$entity = null;
        }

        return \$entity;
    }

    /**
     * @return ExpressionBuilder
     */
    public function getExpressionBuilder()
    {
        if (null === \$this->expressionBuilder) {
            \$this->expressionBuilder = new ExpressionBuilder();
        }

        return \$this->expressionBuilder;
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$q
     * @param array<mixed>                  \$filter
     */
    public function getFilterExpr(\$q, array \$filter, ?string \$unique = null): array
    {
        \$unique    = (\$unique) ?: \$this->generateRandomParameterName();
        \$parameter = [];

        if (isset(\$filter[\x27group\x27])) {
            \$expr = \$q->expr()->orX();
            foreach (\$filter[\x27group\x27] as \$orGroup) {
                \$groupExpr = \$q->expr()->andX();
                foreach (\$orGroup as \$subFilter) {
                    [\$subExpr, \$subParameters] = \$this->getFilterExpr(\$q, \$subFilter);

                    \$groupExpr->add(\$subExpr);
                    if (!empty(\$subParameters)) {
                        \$parameter = array_merge(\$parameter, \$subParameters);
                    }
                }
                \$expr->add(\$groupExpr);
            }
        } elseif (str_contains(\$filter[\x27column\x27], \x27,\x27)) {
            \$columns      = explode(\x27,\x27, \$filter[\x27column\x27]);
            \$expr         = \$q->expr()->orX();
            \$setParameter = false;
            foreach (\$columns as \$c) {
                \$subFilter           = \$filter;
                \$subFilter[\x27column\x27] = trim(\$c);

                [\$subExpr, \$parameterUsed] = \$this->getFilterExpr(\$q, \$subFilter, \$unique);

                if (\$parameterUsed) {
                    \$setParameter = true;
                }

                \$expr->add(\$subExpr);
            }
            if (\$setParameter) {
                \$parameter = [\$unique => \$filter[\x27value\x27]];
            }
        } else {
            \$func = (!empty(\$filter[\x27operator\x27])) ? \$filter[\x27operator\x27] : \$filter[\x27expr\x27];

            if (in_array(\$func, [\x27isNull\x27, \x27isNotNull\x27])) {
                \$expr = \$q->expr()->{\$func}(\$filter[\x27column\x27]);
            } elseif (in_array(\$func, [\x27in\x27, \x27notIn\x27])) {
                \$expr = \$q->expr()->{\$func}(\$filter[\x27column\x27], \x27:\x27.\$unique);
                \$q->setParameter(\$unique, \$filter[\x27value\x27], ArrayParameterType::STRING);
            } elseif (in_array(\$func, [\x27like\x27, \x27notLike\x27])) {
                if (isset(\$filter[\x27strict\x27]) && !\$filter[\x27strict\x27]) {
                    if (is_numeric(\$filter[\x27value\x27])) {
                        // Postgres doesn\x27t like using \"LIKE\" with numbers
                        \$func = (\x27like\x27 == \$func) ? \x27eq\x27 : \x27neq\x27;
                    } else {
                        \$filter[\x27value\x27] = \"%{\$filter[\x27value\x27]}%\";
                    }
                }
                \$expr      = \$q->expr()->{\$func}(\$filter[\x27column\x27], \x27:\x27.\$unique);
                \$parameter = [\$unique => \$filter[\x27value\x27]];
            } else {
                if (isset(\$filter[\x27strict\x27]) && !\$filter[\x27strict\x27]) {
                    \$filter[\x27value\x27] = \"%{\$filter[\x27value\x27]}%\";
                }
                \$expr      = \$q->expr()->{\$func}(\$filter[\x27column\x27], \x27:\x27.\$unique);
                \$parameter = [\$unique => \$filter[\x27value\x27]];
            }
            if (!empty(\$filter[\x27not\x27])) {
                \$expr = \$q->expr()->not(\$expr);
            }
        }

        return [\$expr, \$parameter];
    }

    /**
     * Returns a andX Expr() that takes into account isPublished, publishUp and publishDown dates
     * The Expr() sets a :now and :true parameter that must be set in the calling function.
     *
     * @param string|null \$alias
     * @param bool        \$setNowParameter
     * @param bool        \$setTrueParameter
     * @param bool        \$allowNullForPublishedUp Allow entities without a published up date
     *
     * @return mixed
     */
    public function getPublishedByDateExpression(
        \$q,
        \$alias = null,
        \$setNowParameter = true,
        \$setTrueParameter = true,
        \$allowNullForPublishedUp = true,
    ) {
        \$isORM = \$q instanceof QueryBuilder;

        if (null === \$alias) {
            \$alias = \$this->getTableAlias();
        }

        if (\$setNowParameter) {
            \$now = new \\DateTime();
            if (!\$isORM) {
                \$dtHelper = new DateTimeHelper(\$now, \x27Y-m-d H:i:s\x27, \x27local\x27);
                \$now      = \$dtHelper->toUtcString();
            }
            \$q->setParameter(\x27now\x27, \$now);
        }

        if (\$setTrueParameter) {
            \$q->setParameter(\x27true\x27, true, \x27boolean\x27);
        }

        if (\$isORM) {
            \$pub     = \x27isPublished\x27;
            \$pubUp   = \x27publishUp\x27;
            \$pubDown = \x27publishDown\x27;
        } else {
            \$pub     = \x27is_published\x27;
            \$pubUp   = \x27publish_up\x27;
            \$pubDown = \x27publish_down\x27;
        }

        \$expr = \$q->expr()->andX(
            \$q->expr()->eq(\"\$alias.\$pub\", \x27:true\x27),
            \$q->expr()->orX(
                \$q->expr()->isNull(\"\$alias.\$pubDown\"),
                \$q->expr()->gte(\"\$alias.\$pubDown\", \x27:now\x27)
            )
        );

        if (\$allowNullForPublishedUp) {
            \$expr->add(
                \$q->expr()->orX(
                    \$q->expr()->isNull(\"\$alias.\$pubUp\"),
                    \$q->expr()->lte(\"\$alias.\$pubUp\", \x27:now\x27)
                )
            );
        } else {
            \$expr->add(
                \$q->expr()->andX(
                    \$q->expr()->isNotNull(\"\$alias.\$pubUp\"),
                    \$q->expr()->lte(\"\$alias.\$pubUp\", \x27:now\x27)
                )
            );
        }

        return \$expr;
    }

    /**
     * Get an array of rows from one table using DBAL.
     *
     * @param int \$start
     * @param int \$limit
     */
    public function getRows(\$start = 0, \$limit = 100, array \$order = [], array \$where = [], ?array \$select = null, array \$allowedJoins = []): array
    {
        \$alias    = \$this->getTableAlias();
        \$metadata = \$this->getClassMetadata();
        \$table    = \$metadata->getTableName();
        \$q        = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(*)\x27)
            ->from(\$table, \$alias);

        // Join associations for permission filtering
        \$this->buildDbalJoinsFromAssociations(\$q, \$metadata->getAssociationMappings(), \$alias, \$allowedJoins);

        \$this->buildWhereClauseFromArray(\$q, \$where);

        \$count = \$q->executeQuery()->fetchOne();

        if (\$select) {
            foreach (\$select as &\$column) {
                if (!str_contains(\$column, \x27.\x27)) {
                    \$column = \$alias.\x27.\x27.\$column;
                }
            }
            \$selectString = implode(\x27, \x27, \$select);
        } else {
            \$selectString = \$alias.\x27.*\x27;
        }

        \$q->resetQueryPart(\x27select\x27)
          ->select(\$selectString)
          ->setFirstResult(\$start)
          ->setMaxResults(\$limit);

        \$this->buildOrderByClauseFromArray(\$q, \$order);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        return [
            \x27total\x27   => \$count,
            \x27results\x27 => \$results,
        ];
    }

    /**
     * Returns a single value for a single row.
     *
     * @param int    \$id
     * @param string \$column
     *
     * @return string|null
     */
    public function getValue(\$id, \$column)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\$this->getTableAlias().\x27.\x27.\$column)
            ->from(\$this->getClassMetadata()->getTableName(), \$this->getTableAlias())
            ->where(\$this->getTableAlias().\x27.id = :id\x27)
            ->setParameter(\x27id\x27, \$id);

        \$result = \$q->executeQuery()->fetchAssociative();

        return \$result[\$column] ?? null;
    }

    /**
     * Array of search commands supported by the repository.
     *
     * @return string[]|array<string, string[]>
     */
    public function getSearchCommands(): array
    {
        return [\x27mautic.core.searchcommand.ids\x27];
    }

    /**
     * Gets a list of published entities as an array id => label.
     *
     * @param array  \$parameters   Parameters used in \$expr
     * @param string \$labelColumn  Column that houses the label
     * @param string \$valueColumn  Column that houses the value
     * @param string \$extraColumns String of extra select columns
     * @param int    \$limit        Limit for results
     *
     * @return mixed[]
     */
    public function getSimpleList(?CompositeExpression \$expr = null, array \$parameters = [], \$labelColumn = null, \$valueColumn = \x27id\x27, \$extraColumns = null, \$limit = 0): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$alias = \$prefix = \$this->getTableAlias();
        if (!empty(\$prefix)) {
            \$prefix .= \x27.\x27;
        }

        \$tableName = \$this->_em->getClassMetadata(\$this->getEntityName())->getTableName();

        \$class      = \x27\\\\\x27.\$this->getClassName();
        \$reflection = new \\ReflectionClass(new \$class());

        // Get the label column if necessary
        if (null == \$labelColumn) {
            \$labelColumn = \$reflection->hasMethod(\x27getTitle\x27) ? \x27title\x27 : \x27name\x27;
        }

        \$q->select(\$prefix.\$valueColumn.\x27 as value, \x27.\$prefix.\$labelColumn.\x27 as label\x27.(\$extraColumns ? \", \$extraColumns\" : \x27\x27))
          ->from(\$tableName, \$alias)
          ->orderBy(\$prefix.\$labelColumn);

        if (null !== \$expr && \$expr->count()) {
            \$q->where(\$expr);
        }

        foreach (\$parameters as \$key => \$value) {
            \$q->setParameter(\$key, \$value, is_array(\$value) ? ArrayParameterType::STRING : null);
        }

        // Published only
        if (\$reflection->hasMethod(\x27getIsPublished\x27)) {
            \$q->andWhere(
                \$q->expr()->eq(\$prefix.\x27is_published\x27, \x27:true\x27)
            )
              ->setParameter(\x27true\x27, true, \x27boolean\x27);
        }

        if (\$limit) {
            \$q->setMaxResults((int) \$limit);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return string[]
     */
    public function getStandardSearchCommands(): array
    {
        return [
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
            \x27mautic.core.searchcommand.isuncategorized\x27,
            \x27mautic.core.searchcommand.ismine\x27,
            \x27mautic.core.searchcommand.category\x27,
            \x27mautic.core.searchcommand.ids\x27,
        ];
    }

    /**
     * @return literal-string
     */
    public function getTableAlias(): string
    {
        return \x27e\x27;
    }

    /**
     * @return mixed[]
     */
    public function getTableColumns(): array
    {
        \$columns = \$this->getClassMetadata()->getColumnNames();

        if (\$associations = \$this->getClassMetadata()->getAssociationMappings()) {
            foreach (\$associations as \$association) {
                if (!empty(\$association[\x27joinColumnFieldNames\x27])) {
                    \$columns = array_merge(\$columns, array_values(\$association[\x27joinColumnFieldNames\x27]));
                }
            }
        }

        natcasesort(\$columns);

        return array_values(\$columns);
    }

    /**
     * Returns entity table name.
     *
     * @return string
     */
    public function getTableName()
    {
        return \$this->getClassMetadata()->getTableName();
    }

    /**
     * Persist an array of entities.
     *
     * @param array|ArrayCollection \$entities
     */
    public function saveEntities(\$entities): void
    {
        // iterate over the results so the events are dispatched on each delete
        \$batchSize = 20;
        \$i         = 0;

        foreach (\$entities as \$entity) {
            \$this->saveEntity(\$entity, false);

            if (0 === ++\$i % \$batchSize) {
                \$this->getEntityManager()->flush();
            }
        }
        \$this->getEntityManager()->flush();
    }

    /**
     * Save an entity through the repository.
     *
     * @param object \$entity
     * @param bool   \$flush  true by default; use false if persisting in batches
     */
    public function saveEntity(\$entity, \$flush = true): void
    {
        \$this->getEntityManager()->persist(\$entity);

        if (\$flush) {
            \$this->getEntityManager()->flush();
        }
    }

    /**
     * Insert entity if it does not exist, update if it does.
     * ID is set to the enity after upsert.
     * Main reason to use this over fetch/save is to avoid race conditions.
     *
     * Warning: This method use DBAL, not ORM. It will save only the entity you send it.
     * It will NOT save the entity\x27s associations. Entity manager won\x27t know that the entity was flushed.
     */
    public function upsert(object \$entity): void
    {
        \$connection = \$this->getEntityManager()->getConnection();
        \$metadata   = \$this->getClassMetadata();
        \$identifier = \$metadata->getSingleIdentifierFieldName();
        \$makeUpdate = fn (string \$column) => \"{\$column} = VALUES({\$column})\";
        \$columns    = [];
        \$values     = [];
        \$types      = [];
        \$set        = [];
        \$update     = [];
        \$hasId      = \$metadata->containsForeignIdentifier;
        \$fieldNames = \$metadata->getFieldNames();

        if (\$entity instanceof OptimisticLockInterface) {
            \$fieldNames = array_diff(\$fieldNames, [\$entity->getVersionField()]);
        }

        foreach (\$fieldNames as \$fieldName) {
            \$value = \$metadata->getFieldValue(\$entity, \$fieldName);
            if (\$metadata->isIdentifier(\$fieldName)) {
                if (\$value) {
                    \$hasId = true;
                } elseif (\$fieldName === \$identifier) {
                    // https://bugs.php.net/bug.php?id=76896
                    // mysql_last_insert_id might return 0 if our insert updates a row
                    // Call LAST_INSERT_ID() for the column to ensure the correct value
                    \$column   = \$metadata->getColumnName(\$fieldName);
                    \$update[] = \"{\$column} = LAST_INSERT_ID({\$column})\";
                    continue;
                } else {
                    continue;
                }
            }
            \$column    = \$metadata->getColumnName(\$fieldName);
            \$columns[] = \$column;
            \$values[]  = \$value;
            \$types[]   = \$metadata->getTypeOfField(\$fieldName);
            \$set[]     = \x27?\x27;
            \$update[]  = \$makeUpdate(\$column);
        }

        foreach (\$metadata->getAssociationNames() as \$fieldName) {
            \$assocEntity = \$metadata->getFieldValue(\$entity, \$fieldName);
            if (!\$metadata->isAssociationWithSingleJoinColumn(\$fieldName) || !is_object(\$assocEntity)) {
                continue;
            }
            \$idCol     = ucfirst(\$metadata->getSingleAssociationReferencedJoinColumnName(\$fieldName));
            \$idGetter  = \"get{\$idCol}\";
            \$column    = \$metadata->getSingleAssociationJoinColumnName(\$fieldName);
            \$columns[] = \$column;
            \$values[]  = \$assocEntity->\$idGetter();
            \$types[]   = Types::STRING;
            \$set[]     = \x27?\x27;
            \$update[]  = \$makeUpdate(\$column);
        }

        \$numberOfRowsAffected = \$connection->executeStatement(
            \x27INSERT INTO \x27.\$this->getTableName().\x27 (\x27.implode(\x27, \x27, \$columns).\x27)\x27.
            \x27 VALUES (\x27.implode(\x27, \x27, \$set).\x27)\x27.
            \x27 ON DUPLICATE KEY UPDATE \x27.implode(\x27, \x27, \$update),
            \$values,
            \$types
        );

        if (\$entity instanceof UpsertInterface) {
            \$entity->setHasBeenInserted(UpsertInterface::ROWS_AFFECTED_ON_INSERT === \$numberOfRowsAffected);
            \$entity->setHasBeenUpdated(UpsertInterface::ROWS_AFFECTED_ON_UPDATE === \$numberOfRowsAffected);
        }
        if (\$hasId) {
            return;
        }

        \$id = (int) \$connection->lastInsertId();

        \$metadata->setFieldValue(\$entity, \$identifier, \$id);
    }

    /**
     * Set the current user (i.e. from security context) for use within repositories.
     *
     * @param User \$user
     */
    public function setCurrentUser(\$user): void
    {
        if (!\$user instanceof User) {
            // just create a blank user entity
            \$user = new User();
        }
        \$this->currentUser = \$user;
    }

    public function setTranslator(TranslatorInterface \$translator): void
    {
        \$this->translator = \$translator;
    }

    /**
     * Validate array for one order by condition.
     *
     * @param array \$clause [\x27col\x27 => \x27column_a\x27, \x27dir\x27 => \x27ASC\x27]
     *
     * @return array
     *
     * @throws \\InvalidArgumentException
     */
    protected function validateOrderByClause(\$clause)
    {
        \$msg = \x27\"%s\" is missing in the order by clause array.\x27;
        if (empty(\$clause[\x27col\x27])) {
            throw new \\InvalidArgumentException(sprintf(\$msg, \x27col\x27));
        }

        if (empty(\$clause[\x27dir\x27])) {
            \$clause[\x27dir\x27] = \x27ASC\x27;
        }

        \$clause[\x27dir\x27] = \$this->sanitize(strtoupper(\$clause[\x27dir\x27]));
        \$clause[\x27col\x27] = \$this->sanitize(\$clause[\x27col\x27], [\x27_.\x27]);

        return \$clause;
    }

    /**
     * Validate the array for one where condition.
     *
     * @param array \$clause [\x27expr\x27 => \x27expression\x27, \x27col\x27 => \x27DB column\x27, \x27val\x27 => \x27value to search for\x27]
     *
     * @throws \\InvalidArgumentException
     */
    protected function validateWhereClause(array \$clause): array
    {
        \$msg = \x27\"%s\" is missing in the where clause array.\x27;
        if (empty(\$clause[\x27expr\x27])) {
            throw new \\InvalidArgumentException(sprintf(\$msg, \x27expr\x27));
        }

        if (empty(\$clause[\x27col\x27]) && empty(\$clause[\x27column\x27])) {
            throw new \\InvalidArgumentException(sprintf(\$msg, \x27col\x27));
        }

        if (!array_key_exists(\x27val\x27, \$clause) && !array_key_exists(\x27value\x27, \$clause)) {
            \$clause[\x27val\x27] = \x27\x27;
        }

        \$clause[\x27expr\x27] = \$this->sanitize(\$clause[\x27expr\x27]);
        \$clause[\x27col\x27]  = \$this->sanitize(\$clause[\x27column\x27] ?? \$clause[\x27col\x27], [\x27_\x27, \x27.\x27]);
        if (isset(\$clause[\x27value\x27])) {
            \$clause[\x27val\x27] = \$clause[\x27value\x27];
        }
        unset(\$clause[\x27value\x27], \$clause[\x27column\x27]);

        // Value will be sanitized by Doctrine

        return \$clause;
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$qb
     * @param \\StdClass|mixed[]             \$filters
     *
     * @return mixed[]
     */
    protected function addAdvancedSearchWhereClause(\$qb, \$filters): array
    {
        \$parseFilters = [];
        if (isset(\$filters->root[0])) {
            // Function is determined by the second clause type
            \$type         = (isset(\$filters->root[1])) ? \$filters->root[1]->type : \$filters->root[0]->type;
            \$parseFilters = &\$filters->root;
        } elseif (isset(\$filters->children[0])) {
            \$type         = (isset(\$filters->children[1])) ? \$filters->children[1]->type : \$filters->children[0]->type;
            \$parseFilters = &\$filters->children;
        } elseif (is_array(\$filters)) {
            \$type         = (isset(\$filters[1])) ? \$filters[1]->type : \$filters[0]->type;
            \$parseFilters = &\$filters;
        }

        if (empty(\$type)) {
            \$type = \x27and\x27;
        }

        \$parameters  = [];
        \$expressions = \$qb->expr()->{\"{\$type}X\"}();

        if (\$parseFilters) {
            \$this->parseSearchFilters(\$parseFilters, \$qb, \$expressions, \$parameters);
        }

        return [\$expressions, \$parameters];
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$qb
     * @param \\StdClass                     \$filter
     */
    protected function addCatchAllWhereClause(\$qb, \$filter): array
    {
        foreach ([\x27name\x27, \x27title\x27] as \$column) {
            if (\$this->getClassMetadata()->hasField(\$column)) {
                return \$this->addStandardCatchAllWhereClause(
                    \$qb,
                    \$filter,
                    [
                        \$this->getTableAlias().\x27.\x27.\$column,
                    ]
                );
            }
        }

        return [
            false,
            [],
        ];
    }

    /**
     * Unique handling for \$filter->not since dbal does not support the not() function with it\x27s QueryBuilder.
     *
     * @param QueryBuilder \$q
     * @param object       \$filter
     */
    protected function addDbalCatchAllWhereClause(&\$q, \$filter, array \$columns): array
    {
        \$unique = \$this->generateRandomParameterName(); // ensure that the string has a unique parameter identifier
        \$string = (\$filter->strict) ? \$filter->string : \"{\$filter->string}\";
        if (\$filter->not) {
            \$xFunc    = \x27andX\x27;
            \$exprFunc = \x27notLike\x27;
        } else {
            \$xFunc    = \x27orX\x27;
            \$exprFunc = \x27like\x27;
        }
        \$expr = \$q->expr()->\$xFunc();

        foreach (\$columns as \$column) {
            \$expr->add(
                \$q->expr()->\$exprFunc(\$column, \":\$unique\")
            );
        }

        return [
            \$expr,
            [\"\$unique\" => \$string],
        ];
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$q
     * @param \\StdClass                     \$filter
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        \$command = \$filter->command;
        \$expr    = false;

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.core.searchcommand.ids\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ids\x27, [], null, \x27en_US\x27):
                \$expr = \$this->getIdsExpr(\$q, \$filter);
                break;
        }

        return [
            \$expr,
            [],
        ];
    }

    /**
     * @param QueryBuilder \$q
     * @param object       \$filter
     */
    protected function addStandardCatchAllWhereClause(&\$q, \$filter, array \$columns): array
    {
        \$unique = \$this->generateRandomParameterName(); // ensure that the string has a unique parameter identifier
        \$string = \$filter->string;

        if (!\$filter->strict) {
            if (!str_contains(\$string, \x27%\x27)) {
                \$string = \"%\$string%\";
            }
        }

        \$ormQb = true;

        if (\$q instanceof QueryBuilder) {
            \$xFunc    = \x27orX\x27;
            \$exprFunc = \x27like\x27;
        } else {
            \$ormQb = false;
            if (\$filter->not) {
                \$xFunc    = \x27andX\x27;
                \$exprFunc = \x27notLike\x27;
            } else {
                \$xFunc    = \x27orX\x27;
                \$exprFunc = \x27like\x27;
            }
        }

        \$expr = \$q->expr()->\$xFunc();
        foreach (\$columns as \$col) {
            \$expr->add(
                \$q->expr()->\$exprFunc(\$col, \":\$unique\")
            );
        }

        if (\$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        return [
            \$expr,
            [\"\$unique\" => \$string],
        ];
    }

    /**
     * @param DbalQueryBuilder|QueryBuilder \$q
     * @param \\StdClass                     \$filter
     */
    protected function addStandardSearchCommandWhereClause(&\$q, \$filter): array
    {
        \$command         = \$filter->command;
        \$unique          = \$this->generateRandomParameterName();
        \$returnParameter = true; // returning a parameter that is not used will lead to a Doctrine error
        \$expr            = false;
        \$prefix          = \$this->getTableAlias();
        \$isDbalQB        = \$q instanceof DbalQueryBuilder;

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.core.searchcommand.ispublished\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ispublished\x27, [], null, \x27en_US\x27):
                \$column          = \$isDbalQB ? \x27is_published\x27 : \x27isPublished\x27;
                \$expr            = \$q->expr()->eq(\"{\$prefix}.{\$column}\", \":{\$unique}\");
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27, [], null, \x27en_US\x27):
                \$column          = \$isDbalQB ? \x27is_published\x27 : \x27isPublished\x27;
                \$expr            = \$q->expr()->eq(\"{\$prefix}.{\$column}\", \":{\$unique}\");
                \$forceParameters = [\$unique => false];
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.isuncategorized\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.isuncategorized\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->orX(
                    \$q->expr()->isNull(\"\$prefix.category\"),
                    \$q->expr()->eq(\"\$prefix.category\", \$q->expr()->literal(\x27\x27))
                );
                \$returnParameter = false;
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27, [], null, \x27en_US\x27):
                \$column          = \$isDbalQB ? \x27created_by\x27 : \x27createdBy\x27;
                \$expr            = \$q->expr()->eq(\"{\$prefix}.{\$column}\", \":{\$unique}\");
                \$forceParameters = [\$unique => \$this->currentUser->getId()];
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.category\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.category\x27, [], null, \x27en_US\x27):
                // Find the category prefix
                \$joins     = \$q->getDQLPart(\x27join\x27);
                \$catPrefix = false;
                foreach (\$joins as \$joinStatements) {
                    /** @var Query\\Expr\\Join \$join */
                    foreach (\$joinStatements as \$join) {
                        if (str_contains(\$join->getJoin(), \x27.category\x27)) {
                            \$catPrefix = \$join->getAlias();
                            break;
                        }
                    }
                    if (false !== \$catPrefix) {
                        break;
                    }
                }
                if (false === \$catPrefix) {
                    \$catPrefix = \x27c\x27;
                }
                \$expr           = \$q->expr()->like(\"{\$catPrefix}.alias\", \":{\$unique}\");
                \$filter->strict = true;
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.ids\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ids\x27, [], null, \x27en_US\x27):
                \$expr            = \$this->getIdsExpr(\$q, \$filter);
                \$returnParameter = false;
                break;
        }

        if (\$expr && \$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        if (!empty(\$forceParameters)) {
            \$parameters = \$forceParameters;
        } elseif (!\$returnParameter) {
            \$parameters = [];
        } else {
            \$string = \$filter->string;
            if (!\$filter->strict) {
                if (!str_contains(\$string, \x27%\x27)) {
                    \$string = \"\$string%\";
                }
            }

            \$parameters = [\"\$unique\" => \$string];
        }

        return [\$expr, \$parameters];
    }

    protected function appendExpression(\$appendTo, \$expr)
    {
        if (\$expr instanceof CompositeExpression || \$expr instanceof Query\\Expr\\Composite) {
            if (\$expr->count()) {
                \$appendTo->add(\$expr);
            }
        } elseif (!empty(\$expr)) {
            \$appendTo->add(\$expr);
        }
    }

    /**
     * @param QueryBuilder \$q
     */
    protected function buildClauses(\$q, array \$args): bool
    {
        \$this->buildSelectClause(\$q, \$args);
        \$this->buildIndexByClause(\$q, \$args);
        \$this->buildWhereClause(\$q, \$args);
        \$this->buildOrderByClause(\$q, \$args);
        \$this->buildLimiterClauses(\$q, \$args);

        return true;
    }

    protected function buildDbalJoinsFromAssociations(DbalQueryBuilder \$q, \$associations, \$alias, array \$allowed): bool
    {
        \$joinAdded = false;
        foreach (\$associations as \$property => \$association) {
            \$subJoinAdded  = false;
            \$targetMetdata = \$this->_em->getRepository(\$association[\x27targetEntity\x27])->getClassMetadata();
            if (\$propertyAllowedJoins = preg_grep(\x27/^\x27.\$property.\x27\\..*/\x27, \$allowed)) {
                foreach (\$propertyAllowedJoins as \$key => \$join) {
                    \$propertyAllowedJoins[\$key] = str_replace(\$property.\x27.\x27, \x27\x27, \$join);
                }

                \$subJoinAdded = \$this->buildDbalJoinsFromAssociations(\$q, \$targetMetdata->getAssociationMappings(), \$property, \$propertyAllowedJoins);
            }

            if (\$subJoinAdded || in_array(\$property, \$allowed)) {
                // Unset the property so that it\x27s not used again in other the next level
                unset(\$allowed[\$property]);
                \$targetTable = \$targetMetdata->getTableName();
                \$hasNullable = false;
                \$joinColumns = [];
                foreach (\$association[\x27joinColumns\x27] as \$join) {
                    if (!empty(\$join[\x27nullable\x27])) {
                        \$hasNullable = true;
                    }

                    \$joinColumns[] = \$alias.\x27.\x27.\$join[\x27name\x27].\x27 = \x27.\$property.\x27.\x27.\$join[\x27referencedColumnName\x27];
                }

                \$joinType = (\$hasNullable) ? \x27leftJoin\x27 : \x27join\x27;
                \$q->\$joinType(\$alias, \$targetTable, \$property, implode(\x27 AND \x27, \$joinColumns));
                \$joinAdded = true;
            }
        }

        return \$joinAdded;
    }

    protected function buildIndexByClause(\$q, array \$args)
    {
        if (!empty(\$args[\x27index_by\x27])) {
            if (is_array(\$args[\x27index_by\x27])) {
                [\$indexAlias, \$indexBy] = \$args[\x27index_by\x27];
            } else {
                \$indexAlias = \$this->getTableAlias();
                \$indexBy    = \$args[\x27index_by\x27];
            }
            if (!str_starts_with(\$indexBy, \$indexAlias)) {
                \$indexBy = \$indexAlias.\x27.\x27.\$indexBy;
            }
            \$q->indexBy(\$indexAlias, \$indexBy);
        }
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$q
     */
    protected function buildLimiterClauses(\$q, array \$args): void
    {
        \$start = array_key_exists(\x27start\x27, \$args) ? \$args[\x27start\x27] : 0;
        \$limit = array_key_exists(\x27limit\x27, \$args) ? \$args[\x27limit\x27] : 0;

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
              ->setMaxResults(\$limit);
        }
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$q
     */
    protected function buildOrderByClause(\$q, array \$args): void
    {
        \$orderBy = array_key_exists(\x27orderBy\x27, \$args) ? \$args[\x27orderBy\x27] : \x27\x27;

        if (!empty(\$args[\x27filter\x27][\x27order\x27])) {
            \$this->buildOrderByClauseFromArray(\$q, \$args[\x27filter\x27][\x27order\x27]);
        } elseif (empty(\$orderBy)) {
            \$defaultOrder = \$this->getDefaultOrder();

            foreach (\$defaultOrder as \$order) {
                \$q->addOrderBy(\$order[0], \$order[1]);
            }
        } else {
            \$orderByDir = \$this->sanitize(
                array_key_exists(\x27orderByDir\x27, \$args) ? \$args[\x27orderByDir\x27] : \x27\x27
            );
            // add direction after each column
            \$parts = explode(\x27,\x27, \$orderBy);
            foreach (\$parts as \$order) {
                \$order = \$this->sanitize(\$order, [\x27_\x27, \x27.\x27]);

                \$q->addOrderBy(\$order, \$orderByDir);
            }
        }
    }

    /**
     * Build order by from an array.
     *
     * @param QueryBuilder|DbalQueryBuilder \$query
     * @param array                         \$clauses [[\x27col\x27 => \x27column_a\x27, \x27dir\x27 => \x27ASC\x27]]
     */
    protected function buildOrderByClauseFromArray(\$query, array \$clauses): void
    {
        foreach (\$clauses as \$clause) {
            \$clause = \$this->validateOrderByClause(\$clause);
            \$column = (!str_contains(\$clause[\x27col\x27], \x27.\x27)) ? \$this->getTableAlias().\x27.\x27.\$clause[\x27col\x27] : \$clause[\x27col\x27];
            \$query->addOrderBy(\$column, \$clause[\x27dir\x27]);
        }
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$q
     */
    protected function buildSelectClause(\$q, array \$args)
    {
        \$isOrm = \$q instanceof QueryBuilder;
        if (isset(\$args[\x27select\x27])) {
            // Build a custom select
            if (is_string(\$args[\x27select\x27])) {
                \$args[\x27select\x27] = explode(\x27,\x27, \$args[\x27select\x27]);
            }

            \$selects = [];
            foreach (\$args[\x27select\x27] as \$select) {
                if (str_contains(\$select, \x27.\x27)) {
                    [\$alias, \$select] = explode(\x27.\x27, \$select);
                } else {
                    \$alias = \$this->getTableAlias();
                }

                if (!isset(\$selects[\$alias])) {
                    \$selects[\$alias] = [];
                }

                \$selects[\$alias][] = \$select;
            }

            \$partials    = [];
            \$ormColumns  = \$this->getBaseColumns(\$this->getClassName());
            \$dbalColumns = \$this->getTableColumns();
            foreach (\$selects as \$alias => \$columns) {
                if (\$isOrm) {
                    if (\$columns = array_intersect(\$columns, \$ormColumns)) {
                        \$columns    = array_map([\$this, \x27sanitize\x27], \$columns);
                        \$partials[] = \x27partial \x27.\$alias.\x27.{\x27.implode(\x27,\x27, \$columns).\x27}\x27;
                    }
                } else {
                    if (\$columns = array_intersect(\$columns, \$dbalColumns)) {
                        foreach (\$columns as \$column) {
                            \$partials[] = \$alias.\x27.\x27.\$this->sanitize(\$column);
                        }
                    }
                }
            }

            if (\$partials) {
                \$newSelect = implode(\x27, \x27, \$partials);
                \$select    = (\$isOrm) ? \$q->getDQLPart(\x27select\x27) : \$q->getQueryPart(\x27select\x27);
                if (\$isOrm) {
                    \$q->select(\$newSelect);
                } else {
                    if (!\$select || \$this->getTableAlias() === \$select || \$this->getTableAlias().\x27.*\x27 === \$select) {
                        \$q->select(\$newSelect);
                    } elseif (is_string(\$select) && str_contains(\$select, \$this->getTableAlias().\x27,\x27)) {
                        \$q->select(str_replace(\$this->getTableAlias().\x27,\x27, \$newSelect.\x27,\x27, \$select));
                    } elseif (is_string(\$select) && str_contains(\$select, \$this->getTableAlias().\x27.*,\x27)) {
                        \$q->select(str_replace(\$this->getTableAlias().\x27.*,\x27, \$newSelect.\x27,\x27, \$select));
                    }
                }
            }
        }

        if (\$isOrm) {
            if (!\$q->getDQLPart(\x27select\x27)) {
                \$q->select(\$this->getTableAlias());
            }
        } else {
            if (!\$q->getQueryPart(\x27select\x27)) {
                \$q->select(\$this->getTableAlias().\x27.*\x27);
            }
        }
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$q
     */
    protected function buildWhereClause(\$q, array \$args)
    {
        \$filter                    = array_key_exists(\x27filter\x27, \$args) ? \$args[\x27filter\x27] : \x27\x27;
        \$filterHelper              = new SearchStringHelper();
        \$advancedFilters           = new \\stdClass();
        \$advancedFilters->root     = [];
        \$advancedFilters->commands = [];
        // Reset advanced filter commands to be used in search query building
        \$this->advancedFilterCommands = [];
        \$advancedFilterStrings        = [];
        \$queryParameters              = [];
        \$queryExpression              = \$q->expr()->andX();

        if (isset(\$args[\x27ids\x27])) {
            \$ids   = array_map(\x27intval\x27, \$args[\x27ids\x27]);
            \$param = \$this->generateRandomParameterName();
            if (\$q instanceof QueryBuilder) {
                \$queryExpression->add(
                    \$q->expr()->in(\$this->getTableAlias().\x27.id\x27, \x27:\x27.\$param)
                );
                \$queryParameters[\$param] = \$ids;
            } else {
                \$queryExpression->add(
                    \$q->expr()->in(\$this->getTableAlias().\x27.id\x27, \x27:\x27.\$param)
                );
                \$q->setParameter(\$param, \$ids, ArrayParameterType::INTEGER);
            }
        } elseif (!empty(\$args[\x27ownedBy\x27])) {
            \$queryExpression->add(
                \$q->expr()->in(\$this->getTableAlias().\x27.\x27.\$args[\x27ownedBy\x27][0], (string) \$args[\x27ownedBy\x27][1])
            );
        }

        if (!empty(\$filter)) {
            if (is_array(\$filter)) {
                if (!empty(\$filter[\x27where\x27])) {
                    // build clauses from array
                    \$this->buildWhereClauseFromArray(\$q, \$filter[\x27where\x27]);
                }
                if (!empty(\$filter[\x27criteria\x27]) || !empty(\$filter[\x27force\x27])) {
                    \$criteria = !empty(\$filter[\x27criteria\x27]) ? \$filter[\x27criteria\x27] : \$filter[\x27force\x27];
                    if (is_array(\$criteria)) {
                        // defined columns with keys of column, expr, value
                        foreach (\$criteria as \$criterion) {
                            if (\$criterion instanceof Query\\Expr || \$criterion instanceof CompositeExpression) {
                                \$queryExpression->add(\$criterion);

                                if (isset(\$criterion->parameters) && is_array(\$criterion->parameters)) {
                                    \$queryParameters = array_merge(\$queryParameters, \$criterion->parameters);
                                    unset(\$criterion->parameters);
                                }
                            } elseif (is_array(\$criterion)) {
                                [\$expr, \$parameters] = \$this->getFilterExpr(\$q, \$criterion);
                                \$queryExpression->add(\$expr);
                                if (is_array(\$parameters)) {
                                    \$queryParameters = array_merge(\$queryParameters, \$parameters);
                                }
                            } else {
                                // string so parse as advanced search
                                \$advancedFilterStrings[] = \$criterion;
                            }
                        }
                    } else {
                        // string so parse as advanced search
                        \$advancedFilterStrings[] = \$criteria;
                    }
                }

                if (!empty(\$filter[\x27string\x27])) {
                    \$advancedFilterStrings[] = \$filter[\x27string\x27];
                }
            } else {
                \$advancedFilterStrings[] = \$filter;
            }

            if (!empty(\$advancedFilterStrings)) {
                foreach (\$advancedFilterStrings as \$parseString) {
                    \$parsed = \$filterHelper->parseString(\$parseString);

                    \$advancedFilters->root = array_merge(\$advancedFilters->root, \$parsed->root);
                    \$filterHelper->mergeCommands(\$advancedFilters, \$parsed->commands);
                }
                \$this->advancedFilterCommands = \$advancedFilters->commands;

                [\$expr, \$parameters] = \$this->addAdvancedSearchWhereClause(\$q, \$advancedFilters);
                \$this->appendExpression(\$queryExpression, \$expr);

                if (is_array(\$parameters)) {
                    \$queryParameters = array_merge(\$queryParameters, \$parameters);
                }
            }
        }

        // parse the filter if set
        if (\$queryExpression->count()) {
            \$q->andWhere(\$queryExpression);
        }

        // Parameters have to be set even if there are no expressions just in case a search command
        // passed back a parameter it used
        foreach (\$queryParameters as \$k => \$v) {
            if (true === \$v || false === \$v) {
                \$q->setParameter(\$k, \$v, \x27boolean\x27);
            } else {
                \$q->setParameter(\$k, \$v);
            }
        }
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$query
     * @param array                         \$clauses [[\x27expr\x27 => \x27expression\x27, \x27col\x27 => \x27DB column\x27, \x27val\x27 => \x27value to search for\x27]]
     */
    protected function buildWhereClauseFromArray(\$query, array \$clauses, \$expr = null)
    {
        \$columnValue = [\x27eq\x27, \x27neq\x27, \x27lt\x27, \x27lte\x27, \x27gt\x27, \x27gte\x27, \x27like\x27, \x27notLike\x27, \x27in\x27, \x27notIn\x27, \x27between\x27, \x27notBetween\x27];
        \$justColumn  = [\x27isNull\x27, \x27isNotNull\x27, \x27isEmpty\x27, \x27isNotEmpty\x27];
        \$andOr       = [\x27andX\x27, \x27orX\x27];

        if (\$clauses && is_array(\$clauses)) {
            foreach (\$clauses as \$clause) {
                if (!empty(\$clause[\x27internal\x27]) && \x27formula\x27 === \$clause[\x27expr\x27]) {
                    \$whereClause = array_key_exists(\x27value\x27, \$clause) ? \$clause[\x27value\x27] : \$clause[\x27val\x27];
                    if (\$expr) {
                        \$expr->add(\$whereClause);
                    } else {
                        \$query->andWhere(\$whereClause);
                    }

                    continue;
                }

                if (in_array(\$clause[\x27expr\x27], \$andOr)) {
                    \$composite = \$query->expr()->{\$clause[\x27expr\x27]}();
                    \$this->buildWhereClauseFromArray(\$query, \$clause[\x27val\x27], \$composite);

                    if (null === \$expr) {
                        \$query->andWhere(\$composite);
                    } else {
                        \$expr->add(\$composite);
                    }
                } else {
                    \$clause = \$this->validateWhereClause(\$clause);
                    \$column = (!str_contains(\$clause[\x27col\x27], \x27.\x27)) ? \$this->getTableAlias().\x27.\x27.\$clause[\x27col\x27] : \$clause[\x27col\x27];

                    \$whereClause = null;
                    switch (\$clause[\x27expr\x27]) {
                        case \x27between\x27:
                        case \x27notBetween\x27:
                            if (is_array(\$clause[\x27val\x27]) && 2 === count(\$clause[\x27val\x27])) {
                                \$not   = \x27notBetween\x27 === \$clause[\x27expr\x27] ? \x27 NOT\x27 : \x27\x27;
                                \$param = \$this->generateRandomParameterName();
                                \$query->setParameter(\$param, \$clause[\x27val\x27][0]);
                                \$param2 = \$this->generateRandomParameterName();
                                \$query->setParameter(\$param2, \$clause[\x27val\x27][1]);

                                \$whereClause = \$column.\$not.\x27 BETWEEN :\x27.\$param.\x27 AND :\x27.\$param2;
                            }
                            break;
                        case \x27isEmpty\x27:
                        case \x27isNotEmpty\x27:
                            if (\x27isEmpty\x27 === \$clause[\x27expr\x27]) {
                                \$whereClause = \$query->expr()->orX(
                                    \$query->expr()->eq(\$column, \$query->expr()->literal(\x27\x27)),
                                    \$query->expr()->isNull(\$column)
                                );
                            } else {
                                \$whereClause = \$query->expr()->andX(
                                    \$query->expr()->neq(\$column, \$query->expr()->literal(\x27\x27)),
                                    \$query->expr()->isNotNull(\$column)
                                );
                            }
                            break;
                        case \x27in\x27:
                        case \x27notIn\x27:
                            \$parsed = CsvHelper::strGetCsv(html_entity_decode(\$clause[\x27val\x27]), \x27,\x27, \x27\"\x27);

                            \$param = \$this->generateRandomParameterName();
                            \$arg   = count(\$parsed) > 1 ? \$parsed : array_shift(\$parsed);

                            if (is_array(\$arg)) {
                                \$whereClause = \$query->expr()->{\$clause[\x27expr\x27]}(\$column, \x27:\x27.\$param);
                                \$query->setParameter(\$param, \$arg, ArrayParameterType::STRING);
                            } else {
                                \$expression  = \x27in\x27 === \$clause[\x27expr\x27] ? \x27eq\x27 : \x27neq\x27;
                                \$whereClause = \$query->expr()->{\$expression}(\$column, \x27:\x27.\$param);
                                \$query->setParameter(\$param, \$arg);
                            }
                            break;
                        default:
                            if (method_exists(\$query->expr(), \$clause[\x27expr\x27])) {
                                if (in_array(\$clause[\x27expr\x27], \$columnValue)) {
                                    \$param       = \$this->generateRandomParameterName();
                                    \$whereClause = \$query->expr()->{\$clause[\x27expr\x27]}(\$column, \x27:\x27.\$param);
                                    \$query->setParameter(\$param, \$clause[\x27val\x27]);
                                } elseif (in_array(\$clause[\x27expr\x27], \$justColumn)) {
                                    \$whereClause = \$query->expr()->{\$clause[\x27expr\x27]}(\$column);
                                }
                            }
                    }

                    if (\$whereClause) {
                        if (\$expr) {
                            \$expr->add(\$whereClause);
                        } else {
                            \$query->andWhere(\$whereClause);
                        }
                    }
                }
            }
        }
    }

    /**
     * Generate a unique parameter name from int using base conversion.
     * This eliminates chance for parameter name collision and provides unique result for each number.
     * Duplicate method because of DI refactoring difficulty.
     *
     * @see \\Mautic\\LeadBundle\\Segment\\RandomParameterName
     * @see https://stackoverflow.com/questions/307486/short-unique-id-in-php/1516430#1516430
     */
    public function generateRandomParameterName(): string
    {
        \$value = base_convert((string) \$this->lastUsedParameterId, 10, 36);

        ++\$this->lastUsedParameterId;

        return \x27par\x27.\$value;
    }

    protected function getDefaultOrder(): array
    {
        return [];
    }

    /**
     * @return mixed
     */
    protected function getIdsExpr(&\$q, \$filter)
    {
        if (\$ids = array_map(\x27intval\x27, explode(\x27,\x27, \$filter->string))) {
            return \$q->expr()->in(\$this->getTableAlias().\x27.id\x27, \$ids);
        }

        return false;
    }

    /**
     * Test to see if a given command is supported by the repository.
     *
     * @param string \$command
     * @param string \$subcommand
     */
    protected function isSupportedSearchCommand(&\$command, &\$subcommand): bool
    {
        \$commands = \$this->getSearchCommands();
        foreach (\$commands as \$k => \$c) {
            if (is_array(\$c)) {
                // subcommands
                if (\$this->translator->trans(\$k) == \$command || \$this->translator->trans(\$k, [], null, \x27en_US\x27) == \$command) {
                    foreach (\$c as \$subc) {
                        if (\$this->translator->trans(\$subc) == \$subcommand || \$this->translator->trans(\$subc, [], null, \x27en_US\x27) == \$subcommand) {
                            return true;
                        }
                    }
                }
            } elseif (\$this->translator->trans(\$c) == \$command || \$this->translator->trans(\$c, [], null, \x27en_US\x27) == \$command) {
                return true;
            } elseif (\$this->translator->trans(\$c) == \"{\$command}:{\$subcommand}\"
                || \$this->translator->trans(\$c, [], null, \x27en_US\x27) == \"{\$command}:{\$subcommand}\"
            ) {
                \$command    = \"{\$command}:{\$subcommand}\";
                \$subcommand = \x27\x27;

                return true;
            }
        }

        return false;
    }

    /**
     * @param \\StdClass                     \$parseFilters
     * @param QueryBuilder|DbalQueryBuilder \$qb
     */
    protected function parseSearchFilters(\$parseFilters, \$qb, \$expressions, &\$parameters)
    {
        foreach (\$parseFilters as \$f) { /** @phpstan-ignore-line we are iterating over StdClass. We should refactor this into a collection of DTO objects in M6 */
            if (isset(\$f->children)) {
                [\$expr, \$params] = \$this->addAdvancedSearchWhereClause(\$qb, \$f);
            } else {
                if (!empty(\$f->command)) {
                    if (\$this->isSupportedSearchCommand(\$f->command, \$f->string)) {
                        [\$expr, \$params] = \$this->addSearchCommandWhereClause(\$qb, \$f);
                    } else {
                        // treat the command:string as if its a single word
                        \$f->string       = \$f->command.\x27:\x27.\$f->string;
                        \$f->not          = false;
                        \$f->strict       = true;
                        [\$expr, \$params] = \$this->addCatchAllWhereClause(\$qb, \$f);
                    }
                } elseif (\$f->string) {
                    [\$expr, \$params] = \$this->addCatchAllWhereClause(\$qb, \$f);
                }
            }
            if (!empty(\$params)) {
                \$parameters = array_merge(\$parameters, \$params);
            }

            \$this->appendExpression(\$expressions, \$expr);
        }
    }

    /**
     * Sanitizes a string to alphanum plus characters in the second argument.
     *
     * @param string \$sqlAttr
     * @param array  \$allowedCharacters
     */
    protected function sanitize(\$sqlAttr, \$allowedCharacters = []): string
    {
        return InputHelper::alphanum(\$sqlAttr, false, null, \$allowedCharacters);
    }

    private function convertOrmPropertiesToColumns(array &\$filters, array \$properties): void
    {
        foreach (\$filters as &\$f) {
            \$key   = (isset(\$f[\x27col\x27])) ? \x27col\x27 : \x27column\x27;
            \$col   = \$f[\$key];
            \$alias = \x27\x27;
            if (str_contains(\$col, \x27.\x27)) {
                [\$alias, \$col] = explode(\x27.\x27, \$col);
            }

            if (in_array(\$col, \$properties)) {
                \$col = preg_replace(\x27/(?<=\\\\w)(?=[A-Z])/\x27, \x27_\$1\x27, \$col);
                \$col = strtolower(\$col);
            }

            \$f[\$key] = (!empty(\$alias)) ? \$alias.\x27.\x27.\$col : \$col;
        }
    }

    /**
     * Checks if table contains any rows.
     */
    protected function tableHasRows(string \$table): bool
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->select(\x27null\x27)
            ->from(\$table)
            ->setMaxResults(1);

        return (bool) count(\$query->executeQuery()->fetchAllAssociative());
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
        return "@bundles/CoreBundle/Entity/CommonRepository.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/CommonRepository.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/CommonRepository.php");
    }
}
