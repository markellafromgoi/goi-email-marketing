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

/* @bundles/IntegrationsBundle/Entity/ObjectMappingRepository.php */
class __TwigTemplate_2d2fc2ac55b13dde8823433a88df3d74 extends Template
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
use Doctrine\\DBAL\\Types\\Types;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

/**
 * @extends CommonRepository<ObjectMapping>
 */
class ObjectMappingRepository extends CommonRepository
{
    public function getInternalObject(\$integration, \$integrationObjectName, \$integrationObjectId, \$internalObjectName): ?array
    {
        return \$this->doGetInternalObject(\$integration, \$integrationObjectName, \$integrationObjectId, \$internalObjectName);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function getInternalObjectWithLock(string \$integration, string \$integrationObjectName, string \$integrationObjectId, string \$internalObjectName, string \$lock = \x27LOCK IN SHARE MODE\x27): ?array
    {
        return \$this->doGetInternalObject(\$integration, \$integrationObjectName, \$integrationObjectId, \$internalObjectName, \$lock);
    }

    /**
     * @return array|null
     */
    public function getIntegrationObject(\$integration, \$internalObjectName, \$internalObjectId, \$integrationObjectName)
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sync_object_mapping\x27, \x27i\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27i.integration\x27, \x27:integration\x27),
                    \$qb->expr()->eq(\x27i.internal_object_name\x27, \x27:internalObjectName\x27),
                    \$qb->expr()->eq(\x27i.internal_object_id\x27, \x27:internalObjectId\x27),
                    \$qb->expr()->eq(\x27i.integration_object_name\x27, \x27:integrationObjectName\x27)
                )
            )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27internalObjectName\x27, \$internalObjectName)
            ->setParameter(\x27internalObjectId\x27, \$internalObjectId)
            ->setParameter(\x27integrationObjectName\x27, \$integrationObjectName);

        \$result = \$qb->executeQuery()->fetchAssociative();

        return \$result ?: null;
    }

    /**
     * @param string \$integration
     * @param string \$oldObjectName
     * @param mixed  \$oldObjectId
     * @param string \$newObjectName
     * @param mixed  \$newObjectId
     */
    public function updateIntegrationObject(\$integration, \$oldObjectName, \$oldObjectId, \$newObjectName, \$newObjectId): int
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->update(MAUTIC_TABLE_PREFIX.\x27sync_object_mapping\x27, \x27i\x27)
            ->set(\x27integration_object_name\x27, \x27:newObjectName\x27)
            ->set(\x27integration_object_id\x27, \x27:newObjectId\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27i.integration\x27, \x27:integration\x27),
                    \$qb->expr()->eq(\x27i.integration_object_name\x27, \x27:oldObjectName\x27),
                    \$qb->expr()->eq(\x27i.integration_object_id\x27, \x27:oldObjectId\x27)
                )
            )
            ->setParameter(\x27newObjectName\x27, \$newObjectName)
            ->setParameter(\x27newObjectId\x27, \$newObjectId)
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27oldObjectName\x27, \$oldObjectName)
            ->setParameter(\x27oldObjectId\x27, \$oldObjectId);

        return \$qb->executeStatement();
    }

    public function updateInternalObjectId(int \$internalObjectId, int \$id): int
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->update(MAUTIC_TABLE_PREFIX.\x27sync_object_mapping\x27)
            ->set(\x27internal_object_id\x27, \x27:internalObjectId\x27)
            ->where(\$qb->expr()->eq(\x27id\x27, \x27:id\x27))
            ->setParameter(\x27internalObjectId\x27, \$internalObjectId)
            ->setParameter(\x27id\x27, \$id);

        return \$qb->executeStatement();
    }

    /**
     * This method allows inserting a new record when an ORM way is not possible.
     * For example, when coping with \\Doctrine\\DBAL\\Exception\\RetryableException.
     */
    public function insert(string \$integration, string \$integrationObjectName, string \$integrationObjectId, string \$internalObjectName, int \$internalObjectId, ?\\DateTimeInterface \$createdAt = null): int
    {
        \$createdAt = \$createdAt ?: new \\DateTimeImmutable();
        \$qb        = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->insert(MAUTIC_TABLE_PREFIX.\x27sync_object_mapping\x27)
            ->values([
                \x27integration\x27             => \x27:integration\x27,
                \x27integration_object_name\x27 => \x27:integrationObjectName\x27,
                \x27integration_object_id\x27   => \x27:integrationObjectId\x27,
                \x27internal_object_name\x27    => \x27:internalObjectName\x27,
                \x27internal_object_id\x27      => \x27:internalObjectId\x27,
                \x27date_created\x27            => \x27:date\x27,
                \x27last_sync_date\x27          => \x27:date\x27,
                \x27is_deleted\x27              => \x27:isDeleted\x27,
                \x27internal_storage\x27        => \x27:internalStorage\x27,
            ])
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27integrationObjectName\x27, \$integrationObjectName)
            ->setParameter(\x27integrationObjectId\x27, \$integrationObjectId)
            ->setParameter(\x27internalObjectName\x27, \$internalObjectName)
            ->setParameter(\x27internalObjectId\x27, \$internalObjectId)
            ->setParameter(\x27date\x27, \$createdAt->format(DateTimeHelper::FORMAT_DB))
            ->setParameter(\x27isDeleted\x27, false, Types::BOOLEAN)
            ->setParameter(\x27internalStorage\x27, [], Types::JSON);

        return \$qb->executeStatement();
    }

    /**
     * @param string[]|string \$objectIds
     *
     * @return \\Doctrine\\DBAL\\Driver\\Statement|int
     */
    public function markAsDeleted(string \$integration, string \$objectName, \$objectIds): int
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->update(MAUTIC_TABLE_PREFIX.\x27sync_object_mapping\x27, \x27m\x27)
            ->set(\x27is_deleted\x27, 1)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27m.integration\x27, \x27:integration\x27),
                    \$qb->expr()->eq(\x27m.integration_object_name\x27, \x27:objectName\x27)
                )
            )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27objectName\x27, \$objectName);

        if (is_array(\$objectIds)) {
            \$qb->setParameter(\x27objectId\x27, \$objectIds, ArrayParameterType::STRING);
            \$qb->andWhere(\$qb->expr()->in(\x27m.integration_object_id\x27, \x27:objectId\x27));
        } else {
            \$qb->setParameter(\x27objectId\x27, \$objectIds);
            \$qb->andWhere(\$qb->expr()->eq(\x27m.integration_object_id\x27, \x27:objectId\x27));
        }

        return \$qb->executeStatement();
    }

    public function deleteEntitiesForObject(int \$internalObjectId, string \$internalObject): void
    {
        \$qb = \$this->_em->createQueryBuilder();
        \$qb->delete(ObjectMapping::class, \x27m\x27);
        \$qb->where(\x27m.internalObjectName = :internalObject\x27);
        \$qb->andWhere(\x27m.internalObjectId = :internalObjectId\x27);
        \$qb->setParameter(\x27internalObject\x27, \$internalObject);
        \$qb->setParameter(\x27internalObjectId\x27, \$internalObjectId);
        \$qb->getQuery()->execute();
    }

    /**
     * @return ObjectMapping[]
     */
    public function getIntegrationMappingsForInternalObject(string \$internalObject, int \$internalObjectId): array
    {
        \$qb = \$this->createQueryBuilder(\x27m\x27);
        \$qb->select(\x27m\x27)
            ->where(
                \$qb->expr()->andX(
                    \$qb->expr()->eq(\x27m.internalObjectName\x27, \x27:internalObject\x27),
                    \$qb->expr()->eq(\x27m.internalObjectId\x27, \x27:internalObjectId\x27)
                )
            )
            ->setParameter(\x27internalObject\x27, \$internalObject)
            ->setParameter(\x27internalObjectId\x27, \$internalObjectId);

        return \$qb->getQuery()->getResult();
    }

    /**
     * @param string \$integration
     * @param string \$integrationObjectName
     * @param string \$integrationObjectId
     * @param string \$internalObjectName
     *
     * @return mixed[]|null
     */
    private function doGetInternalObject(\$integration, \$integrationObjectName, \$integrationObjectId, \$internalObjectName, ?string \$lock = null): ?array
    {
        \$connection = \$this->getEntityManager()->getConnection();
        \$qb         = \$connection->createQueryBuilder();
        \$qb->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sync_object_mapping\x27, \x27i\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27i.integration\x27, \x27:integration\x27),
                    \$qb->expr()->eq(\x27i.integration_object_name\x27, \x27:integrationObjectName\x27),
                    \$qb->expr()->eq(\x27i.integration_object_id\x27, \x27:integrationObjectId\x27),
                    \$qb->expr()->eq(\x27i.internal_object_name\x27, \x27:internalObjectName\x27)
                )
            )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27integrationObjectName\x27, \$integrationObjectName)
            ->setParameter(\x27integrationObjectId\x27, \$integrationObjectId)
            ->setParameter(\x27internalObjectName\x27, \$internalObjectName);

        \$lock   = \$lock ? \x27 \x27.\$lock : \x27\x27;
        \$result = \$connection->executeQuery(\$qb->getSQL().\$lock, \$qb->getParameters(), \$qb->getParameterTypes())->fetchAssociative();

        return \$result ?: null;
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
        return "@bundles/IntegrationsBundle/Entity/ObjectMappingRepository.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Entity/ObjectMappingRepository.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Entity/ObjectMappingRepository.php");
    }
}
