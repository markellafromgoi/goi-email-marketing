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

/* @bundles/IntegrationsBundle/Entity/FieldChangeRepository.php */
class __TwigTemplate_54df410ee2c9b95eb16babe380b95a7e extends Template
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

declare(strict_types=1);

namespace Mautic\\IntegrationsBundle\\Entity;

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\LeadBundle\\Entity\\Lead;

/**
 * @extends CommonRepository<FieldChange>
 */
class FieldChangeRepository extends CommonRepository
{
    /**
     * Takes an object id & type and deletes all entities
     * that match the given column names.
     */
    public function deleteEntitiesForObjectByColumnName(int \$objectId, string \$objectType, array \$columnNames): void
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb
            ->delete(MAUTIC_TABLE_PREFIX.\x27sync_object_field_change_report\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27object_type\x27, \x27:objectType\x27),
                    \$qb->expr()->eq(\x27object_id\x27, \x27:objectId\x27),
                    \$qb->expr()->in(\x27column_name\x27, \x27:columnNames\x27)
                )
            )
            ->setParameter(\x27objectType\x27, \$objectType)
            ->setParameter(\x27objectId\x27, \$objectId)
            ->setParameter(\x27columnNames\x27, \$columnNames, ArrayParameterType::STRING)
            ->executeStatement();
    }

    /**
     * Takes an object id & type and deletes all entities that match.
     */
    public function deleteEntitiesForObject(int \$objectId, string \$objectType, ?string \$integration = null, ?\\DateTimeInterface \$toDateTime = null): void
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$expr = CompositeExpression::and(\$qb->expr()->eq(\x27object_type\x27, \x27:objectType\x27), \$qb->expr()->eq(\x27object_id\x27, \x27:objectId\x27));
        if (\$integration) {
            \$expr = \$expr->with(
                \$qb->expr()->eq(\x27integration\x27, \x27:integration\x27)
            );
            \$qb->setParameter(\x27integration\x27, \$integration);
        }

        if (null !== \$toDateTime) {
            \$expr = \$expr->with(\$qb->expr()->lte(\x27modified_at\x27, \x27:toDateTime\x27));
            \$qb->setParameter(\x27toDateTime\x27, \$toDateTime->format(\x27Y-m-d H:i:s\x27));
        }

        \$qb->setParameter(\x27objectType\x27, \$objectType)
            ->setParameter(\x27objectId\x27, \$objectId);

        \$qb
            ->delete(MAUTIC_TABLE_PREFIX.\x27sync_object_field_change_report\x27)
            ->where(\$expr)
            ->executeStatement();
    }

    /**
     * @param int|null \$afterObjectId
     * @param int      \$objectCount
     */
    public function findChangesBefore(string \$integration, string \$objectType, \\DateTimeInterface \$toDateTime, \$afterObjectId = null, \$objectCount = 100): array
    {
        // Get a list of object IDs so that we can get complete snapshots of the objects
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb
            ->select(\x27f.object_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sync_object_field_change_report\x27, \x27f\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27f.integration\x27, \x27:integration\x27),
                    \$qb->expr()->eq(\x27f.object_type\x27, \x27:objectType\x27),
                    \$qb->expr()->lte(\x27f.modified_at\x27, \x27:toDateTime\x27)
                )
            );
        if (Lead::class === \$objectType) {
            \$qb->join(\x27f\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = f.object_id\x27);
        }
        \$qb->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27objectType\x27, \$objectType)
            ->setParameter(\x27toDateTime\x27, \$toDateTime->format(\x27Y-m-d H:i:s\x27))
            ->orderBy(\x27f.object_id\x27)
            ->groupBy(\x27f.object_id\x27)
            ->setMaxResults(\$objectCount);

        if (\$afterObjectId) {
            \$qb->andWhere(
                \$qb->expr()->gt(\x27f.object_id\x27, (int) \$afterObjectId)
            );
        }

        \$objectIds = \$qb->executeQuery()->fetchFirstColumn();

        if (!\$objectIds) {
            return [];
        }

        // Get all the field changes for the requested objects
        \$qb
            ->resetQueryParts()
            ->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sync_object_field_change_report\x27, \x27f\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27f.integration\x27, \x27:integration\x27),
                    \$qb->expr()->eq(\x27f.object_type\x27, \x27:objectType\x27),
                    \$qb->expr()->in(\x27f.object_id\x27, \$objectIds)
                )
            )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27objectType\x27, \$objectType)
            // 1. We must sort by f.object_id. Otherwise values stored in PartialObjectReportBuilder::lastProcessedTrackedId will be incorrect.
            // 2. Newer updated fields must override older updated fields
            ->orderBy(\x27f.object_id, f.modified_at\x27, \x27ASC\x27);

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param int \$objectId
     */
    public function findChangesForObject(string \$integration, string \$objectType, \$objectId): array
    {
        // Get a list of object IDs so that we can get complete snapshots of the objects
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb
            ->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sync_object_field_change_report\x27, \x27f\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27f.integration\x27, \x27:integration\x27),
                    \$qb->expr()->eq(\x27f.object_type\x27, \x27:objectType\x27),
                    \$qb->expr()->eq(\x27f.object_id\x27, \x27:objectId\x27)
                )
            )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27objectType\x27, \$objectType)
            ->setParameter(\x27objectId\x27, (int) \$objectId)
            ->orderBy(\x27f.modified_at\x27); // Newer updated fields must override older updated fields

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    public function deleteOrphanLeadChanges(): int
    {
        \$totalDeleted      = 0;
        \$limit             = 1000;
        \$totalLimit        = 100000;
        \$deletedInLastLoop = \$limit;

        while (\$totalDeleted < \$totalLimit && \$deletedInLastLoop === \$limit && \$deleted = \$this->doDeleteOrphanLeadChanges(\$limit)) {
            \$deletedInLastLoop = \$deleted;
            \$totalDeleted += \$deleted;
        }

        return \$totalDeleted;
    }

    private function doDeleteOrphanLeadChanges(int \$limit): int
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->select(\x27f.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sync_object_field_change_report\x27, \x27f\x27)
            ->leftJoin(\x27f\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = f.object_id\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27object_type\x27, \x27:objectType\x27),
                    \$qb->expr()->isNull(\x27l.id\x27)
                )
            )
            ->setMaxResults(\$limit)
            ->setParameter(\x27objectType\x27, Lead::class);

        \$objectIds = \$qb->executeQuery()->fetchFirstColumn();

        if (!\$objectIds) {
            return 0;
        }

        \$qb2 = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb2->delete(MAUTIC_TABLE_PREFIX.\x27sync_object_field_change_report\x27)
            ->where(
                \$qb2->expr()->in(\x27id\x27, \x27:ids\x27)
            )
            ->setParameter(\x27ids\x27, \$objectIds, ArrayParameterType::INTEGER);

        return \$qb2->executeStatement();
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
        return "@bundles/IntegrationsBundle/Entity/FieldChangeRepository.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Entity/FieldChangeRepository.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Entity/FieldChangeRepository.php");
    }
}
