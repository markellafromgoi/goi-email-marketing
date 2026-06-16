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

/* @bundles/PluginBundle/Entity/IntegrationEntityRepository.php */
class __TwigTemplate_ae2e9d5ebf7025e478450917b5213122 extends Template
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

namespace Mautic\\PluginBundle\\Entity;

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<IntegrationEntity>
 */
class IntegrationEntityRepository extends CommonRepository
{
    /**
     * @param array<int>|int|null               \$internalEntityIds
     * @param mixed                             \$startDate
     * @param mixed                             \$endDate
     * @param bool                              \$push
     * @param int                               \$start
     * @param int                               \$limit
     * @param int|string|array<int|string>|null \$integrationEntityIds
     */
    public function getIntegrationsEntityId(
        \$integration,
        \$integrationEntity,
        \$internalEntity,
        \$internalEntityIds = null,
        \$startDate = null,
        \$endDate = null,
        \$push = false,
        \$start = 0,
        \$limit = 0,
        \$integrationEntityIds = null,
    ): array {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27DISTINCT(i.integration_entity_id), i.id, i.internal_entity_id, i.integration_entity, i.internal_entity\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27, \x27i\x27);

        \$q->where(\x27i.integration = :integration\x27)
            ->andWhere(\x27i.internal_entity = :internalEntity\x27)
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27internalEntity\x27, \$internalEntity);

        if (\$integrationEntity) {
            \$q->andWhere(\x27i.integration_entity = :integrationEntity\x27)
                ->setParameter(\x27integrationEntity\x27, \$integrationEntity);
        }

        if (\x27lead\x27 === \$internalEntity) {
            \$joinCondition = \$q->expr()->and(
                \$q->expr()->eq(\x27l.id\x27, \x27i.internal_entity_id\x27)
            );

            if (\$push) {
                \$joinCondition->with(
                    \$q->expr()->gte(\x27l.last_active\x27, \x27:startDate\x27)
                );
                \$q->setParameter(\x27startDate\x27, \$startDate);
            }

            \$q->join(\x27i\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \$joinCondition);
        }

        if (\$internalEntityIds) {
            if (is_array(\$internalEntityIds)) {
                \$q->andWhere(\x27i.internal_entity_id in (:internalEntityIds)\x27)
                    ->setParameter(\x27internalEntityIds\x27, \$internalEntityIds, ArrayParameterType::STRING);
            } else {
                \$q->andWhere(\x27i.internal_entity_id = :internalEntityId\x27)
                    ->setParameter(\x27internalEntityId\x27, \$internalEntityIds);
            }
        }

        if (\$startDate and !\$push) {
            \$q->andWhere(\x27i.last_sync_date >= :startDate\x27)
                ->setParameter(\x27startDate\x27, \$startDate);
        }

        if (\$endDate and !\$push) {
            \$q->andWhere(\x27i.last_sync_date <= :endDate\x27)
                ->setParameter(\x27endDate\x27, \$endDate);
        }

        if (\$integrationEntityIds) {
            if (is_array(\$integrationEntityIds)) {
                \$q->andWhere(\x27i.integration_entity_id in (:integrationEntityIds)\x27)
                    ->setParameter(\x27integrationEntityIds\x27, \$integrationEntityIds, ArrayParameterType::STRING);
            } else {
                \$q->andWhere(\x27i.integration_entity_id = :integrationEntityId\x27)
                    ->setParameter(\x27integrationEntityId\x27, \$integrationEntityIds);
            }
        }

        if (\$start) {
            \$q->setFirstResult((int) \$start);
        }

        if (\$limit) {
            \$q->setMaxResults((int) \$limit);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return array
     */
    public function getIntegrationEntity(\$integration, \$integrationEntity, \$internalEntity, \$internalEntityId, \$leadFields = null)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27, \x27i\x27)
            ->join(\x27i\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = i.internal_entity_id\x27);
        \$q->select(\x27i.integration_entity_id, i.integration_entity, i.id, i.internal_entity_id\x27);
        if (\$leadFields) {
            \$q->addSelect(\$leadFields);
        }

        \$q->where(
            \$q->expr()->and(
                \$q->expr()->eq(\x27i.integration\x27, \x27:integration\x27),
                \$q->expr()->eq(\x27i.internal_entity\x27, \x27:internalEntity\x27),
                \$q->expr()->eq(\x27i.integration_entity\x27, \x27:integrationEntity\x27),
                \$q->expr()->eq(\x27i.internal_entity_id\x27, (int) \$internalEntityId)
            )
        )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27internalEntity\x27, \$internalEntity)
            ->setParameter(\x27integrationEntity\x27, \$integrationEntity)
            ->setMaxResults(1);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        return (\$results) ? \$results[0] : null;
    }

    /**
     * @return IntegrationEntity[]
     */
    public function getIntegrationEntities(\$integration, \$integrationEntity, \$internalEntity, \$internalEntityIds)
    {
        \$q = \$this->createQueryBuilder(\x27i\x27, \x27i.internalEntityId\x27);

        \$q->where(
            \$q->expr()->andX(
                \$q->expr()->eq(\x27i.integration\x27, \x27:integration\x27),
                \$q->expr()->eq(\x27i.internalEntity\x27, \x27:internalEntity\x27),
                \$q->expr()->eq(\x27i.integrationEntity\x27, \x27:integrationEntity\x27),
                \$q->expr()->in(\x27i.internalEntityId\x27, \x27:internalEntityIds\x27)
            )
        )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27internalEntity\x27, \$internalEntity)
            ->setParameter(\x27integrationEntity\x27, \$integrationEntity)
            ->setParameter(\x27internalEntityIds\x27, \$internalEntityIds);

        return \$q->getQuery()->getResult();
    }

    /**
     * @param int          \$limit
     * @param array|string \$integrationEntity
     * @param array        \$excludeIntegrationIds
     *
     * @return mixed[]
     */
    public function findLeadsToUpdate(
        \$integration,
        \$internalEntity,
        \$leadFields,
        \$limit = 25,
        \$fromDate = null,
        \$toDate = null,
        \$integrationEntity = [\x27Contact\x27, \x27Lead\x27],
        \$excludeIntegrationIds = [],
    ): array {
        if (\x27company\x27 == \$internalEntity) {
            \$joinTable = \x27companies\x27;
        } else {
            \$joinTable = \x27leads\x27;
        }
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27, \x27i\x27)
            ->join(\x27i\x27, MAUTIC_TABLE_PREFIX.\$joinTable, \x27l\x27, \x27l.id = i.internal_entity_id\x27);

        if (false === \$limit) {
            \$q->select(\x27count(i.integration_entity_id) as total\x27);

            if (\$integrationEntity) {
                \$q->addSelect(\x27i.integration_entity\x27);
            }
        } else {
            \$q->select(\x27i.integration_entity_id, i.integration_entity, i.id, i.internal_entity_id,\x27.\$leadFields);
        }

        \$q->where(\x27i.integration = :integration\x27);

        if (\$integrationEntity) {
            if (!is_array(\$integrationEntity)) {
                \$integrationEntity = [\$integrationEntity];
            }
            \$sub = null;
            foreach (\$integrationEntity as \$key => \$entity) {
                if (null === \$sub) {
                    \$sub = CompositeExpression::or(\$q->expr()->eq(\x27i.integration_entity\x27, \x27:entity\x27.\$key));
                    \$q->setParameter(\x27entity\x27.\$key, \$entity);
                    continue;
                }

                \$sub->with(\$q->expr()->eq(\x27i.integration_entity\x27, \x27:entity\x27.\$key));
                \$q->setParameter(\x27entity\x27.\$key, \$entity);
            }
            \$q->andWhere(\$sub);
        }

        \$q->andWhere(\x27i.internal_entity = :internalEntity\x27)
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27internalEntity\x27, \$internalEntity);

        if (!empty(\$excludeIntegrationIds)) {
            \$q->andWhere(
                \$q->expr()->notIn(
                    \x27i.integration_entity_id\x27,
                    array_map(
                        fn (\$x): string => \"\x27\".\$x.\"\x27\",
                        \$excludeIntegrationIds
                    )
                )
            );
        }

        \$q->andWhere(
            \$q->expr()->and(
                \$q->expr()->isNotNull(\x27i.integration_entity_id\x27),
                \$q->expr()->or(
                    \$q->expr()->and(
                        \$q->expr()->isNotNull(\x27i.last_sync_date\x27),
                        \$q->expr()->gt(\x27l.date_modified\x27, \x27i.last_sync_date\x27)
                    ),
                    \$q->expr()->and(
                        \$q->expr()->isNull(\x27i.last_sync_date\x27),
                        \$q->expr()->isNotNull(\x27l.date_modified\x27),
                        \$q->expr()->gt(\x27l.date_modified\x27, \x27l.date_added\x27)
                    )
                )
            )
        );

        if (\x27lead\x27 == \$internalEntity) {
            \$q->andWhere(
                \$q->expr()->and(\$q->expr()->isNotNull(\x27l.email\x27)));
        } else {
            \$q->andWhere(
                \$q->expr()->and(\$q->expr()->isNotNull(\x27l.companyname\x27)));
        }

        if (\$fromDate) {
            if (\$toDate) {
                \$q->andWhere(
                    \$q->expr()->comparison(\x27l.date_modified\x27, \x27BETWEEN\x27, \x27:dateFrom and :dateTo\x27)
                )
                    ->setParameter(\x27dateFrom\x27, \$fromDate)
                    ->setParameter(\x27dateTo\x27, \$toDate);
            } else {
                \$q->andWhere(
                    \$q->expr()->gte(\x27l.date_modified\x27, \x27:dateFrom\x27)
                )
                    ->setParameter(\x27dateFrom\x27, \$fromDate);
            }
        } elseif (\$toDate) {
            \$q->andWhere(
                \$q->expr()->lte(\x27l.date_modified\x27, \x27:dateTo\x27)
            )
                ->setParameter(\x27dateTo\x27, \$toDate);
        }

        // Group by email to prevent duplicates from affecting this

        if (false === \$limit and \$integrationEntity) {
            \$q->groupBy(\x27i.integration_entity\x27)->having(\x27total\x27);
        }
        if (\$limit) {
            \$q->setMaxResults(\$limit);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$leads   = [];

        if (\$integrationEntity) {
            foreach (\$integrationEntity as \$entity) {
                \$leads[\$entity] = (false === \$limit) ? 0 : [];
            }
        }

        foreach (\$results as \$result) {
            if (\$integrationEntity) {
                if (false === \$limit) {
                    \$leads[\$result[\x27integration_entity\x27]] = (int) \$result[\x27total\x27];
                } else {
                    \$leads[\$result[\x27integration_entity\x27]][\$result[\x27internal_entity_id\x27]] = \$result;
                }
            } else {
                \$leads[\$result[\x27internal_entity_id\x27]] = \$result[\x27internal_entity_id\x27];
            }
        }

        return \$leads;
    }

    /**
     * @param int \$limit
     *
     * @return array|int
     */
    public function findLeadsToCreate(\$integration, \$leadFields, \$limit = 25, \$fromDate = null, \$toDate = null, \$internalEntity = \x27lead\x27)
    {
        if (\x27company\x27 == \$internalEntity) {
            \$joinTable = \x27companies\x27;
        } else {
            \$joinTable = \x27leads\x27;
        }
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\$joinTable, \x27l\x27);

        if (false === \$limit) {
            \$q->select(\x27count(*) as total\x27);
        } else {
            \$q->select(\x27l.id as internal_entity_id,\x27.\$leadFields);
        }
        if (\x27company\x27 == \$internalEntity) {
            \$q->where(\x27not exists (select null from \x27.MAUTIC_TABLE_PREFIX
                .\x27integration_entity i where i.integration = :integration and i.internal_entity LIKE \"\x27.\$internalEntity.\x27%\" and i.internal_entity_id = l.id)\x27)
                ->setParameter(\x27integration\x27, \$integration);
        } else {
            \$q->where(\x27l.date_identified is not null\x27)
                ->andWhere(
                    \x27not exists (select null from \x27.MAUTIC_TABLE_PREFIX
                    .\x27integration_entity i where i.integration = :integration and i.internal_entity LIKE \"\x27.\$internalEntity.\x27%\" and i.internal_entity_id = l.id)\x27
                )
                ->setParameter(\x27integration\x27, \$integration);
        }

        if (\x27company\x27 == \$internalEntity) {
            \$q->andWhere(\x27l.companyname is not null\x27);
        } else {
            \$q->andWhere(\x27l.email is not null\x27);
        }
        if (\$limit) {
            \$q->setMaxResults(\$limit);
        }

        if (\$fromDate) {
            if (\$toDate) {
                \$q->andWhere(
                    \$q->expr()->or(
                        \$q->expr()->and(
                            \$q->expr()->isNotNull(\x27l.date_modified\x27),
                            \$q->expr()->comparison(\x27l.date_modified\x27, \x27BETWEEN\x27, \x27:dateFrom and :dateTo\x27)
                        ),
                        \$q->expr()->and(
                            \$q->expr()->isNull(\x27l.date_modified\x27),
                            \$q->expr()->comparison(\x27l.date_added\x27, \x27BETWEEN\x27, \x27:dateFrom and :dateTo\x27)
                        )
                    )
                )
                    ->setParameter(\x27dateFrom\x27, \$fromDate)
                    ->setParameter(\x27dateTo\x27, \$toDate);
            } else {
                \$q->andWhere(
                    \$q->expr()->or(
                        \$q->expr()->and(
                            \$q->expr()->isNotNull(\x27l.date_modified\x27),
                            \$q->expr()->gte(\x27l.date_modified\x27, \x27:dateFrom\x27)
                        ),
                        \$q->expr()->and(
                            \$q->expr()->isNull(\x27l.date_modified\x27),
                            \$q->expr()->gte(\x27l.date_added\x27, \x27:dateFrom\x27)
                        )
                    )
                )
                    ->setParameter(\x27dateFrom\x27, \$fromDate);
            }
        } elseif (\$toDate) {
            \$q->andWhere(
                \$q->expr()->or(
                    \$q->expr()->and(
                        \$q->expr()->isNotNull(\x27l.date_modified\x27),
                        \$q->expr()->lte(\x27l.date_modified\x27, \x27:dateTo\x27)
                    ),
                    \$q->expr()->and(
                        \$q->expr()->isNull(\x27l.date_modified\x27),
                        \$q->expr()->lte(\x27l.date_added\x27, \x27:dateTo\x27)
                    )
                )
            )
                ->setParameter(\x27dateTo\x27, \$toDate);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        if (false === \$limit) {
            return (int) \$results[0][\x27total\x27];
        }

        \$leads = [];
        foreach (\$results as \$result) {
            \$leads[\$result[\x27internal_entity_id\x27]] = \$result;
        }

        return \$leads;
    }

    /**
     * @return int
     */
    public function getIntegrationEntityCount(\$leadId, \$integration = null, \$integrationEntity = null, \$internalEntity = null)
    {
        return \$this->getIntegrationEntityByLead(\$leadId, \$integration, \$integrationEntity, \$internalEntity, false);
    }

    /**
     * @param int|bool \$limit
     *
     * @return array|int
     */
    public function getIntegrationEntityByLead(\$leadId, \$integration = null, \$integrationEntity = null, \$internalEntity = null, \$limit = 100)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27, \x27i\x27);

        if (false === \$limit) {
            \$q->select(\x27count(*) as total\x27);
        } else {
            \$q->select(\x27i.integration, i.integration_entity, i.integration_entity_id, i.date_added, i.last_sync_date, i.internal\x27);
        }

        \$q->where(\x27i.internal not like \\\x27%error%\\\x27 and i.integration_entity_id is not null\x27);
        \$q->orderBy(\x27i.last_sync_date\x27, \x27DESC\x27);

        if (empty(\$integration)) {
            // get list of published integrations
            \$pq = \$this->_em->getConnection()->createQueryBuilder()
                ->select(\x27p.name\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27plugin_integration_settings\x27, \x27p\x27)
                ->where(\x27p.is_published = 1\x27);
            \$rows    = \$pq->executeQuery()->fetchAllAssociative();
            \$plugins = array_map(static fn (\$i): string => \"\x27{\$i[\x27name\x27]}\x27\", \$rows);
            if (count(\$plugins) > 0) {
                \$q->andWhere(\$q->expr()->in(\x27i.integration\x27, \$plugins));
            } else {
                return [];
            }
        } else {
            \$q->andWhere(\$q->expr()->eq(\x27i.integration\x27, \x27:integration\x27));
            \$q->setParameter(\x27integration\x27, \$integration);
        }

        \$q->andWhere(
            \$q->expr()->and(
                \"i.internal_entity=\x27lead\x27\",
                \$q->expr()->eq(\x27i.internal_entity_id\x27, \x27:internalEntityId\x27)
            )
        );

        \$q->setParameter(\x27internalEntityId\x27, \$leadId);

        if (!empty(\$internalEntity)) {
            \$q->andWhere(\$q->expr()->eq(\x27i.internalEntity\x27, \x27:internalEntity\x27));
            \$q->setParameter(\x27internalEntity\x27, \$internalEntity);
        }

        if (!empty(\$integrationEntity)) {
            \$q->andWhere(\$q->expr()->eq(\x27i.integrationEntity\x27, \x27:integrationEntity\x27));
            \$q->setParameter(\x27integrationEntity\x27, \$integrationEntity);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        if (false === \$limit && count(\$results) > 0) {
            return (int) \$results[0][\x27total\x27];
        }

        return \$results;
    }

    public function markAsDeleted(array \$integrationIds, \$integration, \$internalEntityType): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27)
            ->set(\x27internal_entity\x27, \x27:entity\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27integration\x27, \x27:integration\x27),
                    \$q->expr()->in(\x27integration_entity_id\x27, array_map([\$q->expr(), \x27literal\x27], \$integrationIds))
                )
            )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27entity\x27, \$internalEntityType.\x27-deleted\x27)
            ->executeStatement();
    }

    public function findLeadsToDelete(\$internalEntity, \$leadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->delete(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27);

        \$q->where(\x27internal_entity_id = :leadId\x27)
            ->andWhere(\$q->expr()->like(\x27internal_entity\x27, \x27:internalEntity\x27))
            ->setParameter(\x27leadId\x27, \$leadId)
            ->setParameter(\x27internalEntity\x27, \$internalEntity)
            ->executeStatement();
    }

    public function updateErrorLeads(\$internalEntity, \$leadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->update(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27)
            ->set(\x27internal_entity\x27, \x27:lead\x27)->setParameter(\x27lead\x27, \x27lead\x27);

        \$q->where(\x27internal_entity_id = :leadId\x27)
            ->andWhere(\$q->expr()->isNotNull(\x27integration_entity_id\x27))
            ->andWhere(\$q->expr()->eq(\x27internal_entity\x27, \x27:internalEntity\x27))
            ->setParameter(\x27leadId\x27, \$leadId)
            ->setParameter(\x27internalEntity\x27, \$internalEntity)
            ->executeStatement();

        \$z = \$this->_em->getConnection()->createQueryBuilder()
            ->delete(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27integration_entity\x27);

        \$z->where(\x27internal_entity_id = :leadId\x27)
            ->andWhere(\$q->expr()->isNull(\x27integration_entity_id\x27))
            ->andWhere(\$q->expr()->like(\x27internal_entity\x27, \x27:internalEntity\x27))
            ->setParameter(\x27leadId\x27, \$leadId)
            ->setParameter(\x27internalEntity\x27, \$internalEntity)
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
        return "@bundles/PluginBundle/Entity/IntegrationEntityRepository.php";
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
        return new Source("", "@bundles/PluginBundle/Entity/IntegrationEntityRepository.php", "/var/www/html/mautic/app/bundles/PluginBundle/Entity/IntegrationEntityRepository.php");
    }
}
