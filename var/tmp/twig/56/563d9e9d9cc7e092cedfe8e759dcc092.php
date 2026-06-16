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

/* @bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/CompanyObjectHelper.php */
class __TwigTemplate_d8f9a88e86e5f0287c68bf3c7b6479a1 extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectHelper;

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Connection;
use Mautic\\IntegrationsBundle\\Entity\\ObjectMapping;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Mapping\\UpdatedObjectMappingDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Order\\FieldDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Order\\ObjectChangeDAO;
use Mautic\\IntegrationsBundle\\Sync\\Logger\\DebugLogger;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\CompanyRepository;
use Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier;
use Mautic\\LeadBundle\\Model\\CompanyModel;

class CompanyObjectHelper implements ObjectHelperInterface
{
    /**
     * @var string[]|null
     */
    private ?array \$uniqueIdentifierFields = null;

    /**
     * @var array<string,Company>
     */
    private array \$companiesCreated = [];

    public function __construct(
        private CompanyModel \$model,
        private CompanyRepository \$repository,
        private Connection \$connection,
        private FieldsWithUniqueIdentifier \$fieldsWithUniqueIdentifier,
    ) {
    }

    /**
     * @param ObjectChangeDAO[] \$objects
     *
     * @return ObjectMapping[]
     */
    public function create(array \$objects): array
    {
        \$objectMappings = [];
        foreach (\$objects as \$object) {
            \$fields  = \$object->getFields();
            \$company = \$this->getCompanyEntity(\$fields);

            foreach (\$fields as \$field) {
                \$company->addUpdatedField(\$field->getName(), \$field->getValue()->getNormalizedValue());
            }

            \$this->model->saveEntity(\$company);

            DebugLogger::log(
                MauticSyncDataExchange::NAME,
                sprintf(
                    \x27Created company ID %d\x27,
                    \$company->getId()
                ),
                self::class.\x27:\x27.__FUNCTION__
            );

            \$objectMapping = new ObjectMapping();
            \$objectMapping->setLastSyncDate(\$object->getChangeDateTime())
                ->setIntegration(\$object->getIntegration())
                ->setIntegrationObjectName(\$object->getMappedObject())
                ->setIntegrationObjectId(\$object->getMappedObjectId())
                ->setInternalObjectName(MauticSyncDataExchange::OBJECT_COMPANY)
                ->setInternalObjectId(\$company->getId());
            \$objectMappings[] = \$objectMapping;
        }

        // Detach to free RAM after all companies are processed in case there are duplicates in the same batch
        foreach (\$this->companiesCreated as \$company) {
            \$this->repository->detachEntity(\$company);
        }

        // Reset companies created for the next batch
        \$this->companiesCreated = [];

        return \$objectMappings;
    }

    /**
     * @param ObjectChangeDAO[] \$objects
     *
     * @return UpdatedObjectMappingDAO[]
     */
    public function update(array \$ids, array \$objects): array
    {
        \$updatedMappedObjects = [];

        if (!\$ids) {
            return \$updatedMappedObjects;
        }

        /** @var Company[] \$companies */
        \$companies = \$this->model->getEntities([\x27ids\x27 => \$ids]);
        DebugLogger::log(
            MauticSyncDataExchange::NAME,
            sprintf(
                \x27Found %d companies to update with ids %s\x27,
                count(\$companies),
                implode(\x27, \x27, \$ids)
            ),
            self::class.\x27:\x27.__FUNCTION__
        );

        foreach (\$companies as \$company) {
            /** @var ObjectChangeDAO \$changedObject */
            \$changedObject = \$objects[\$company->getId()];
            \$fields        = \$changedObject->getFields();

            foreach (\$fields as \$field) {
                \$company->addUpdatedField(\$field->getName(), \$field->getValue()->getNormalizedValue());
            }

            \$this->model->saveEntity(\$company);
            \$this->repository->detachEntity(\$company);

            DebugLogger::log(
                MauticSyncDataExchange::NAME,
                sprintf(
                    \x27Updated company ID %d\x27,
                    \$company->getId()
                ),
                self::class.\x27:\x27.__FUNCTION__
            );

            // Integration name and ID are stored in the change\x27s mappedObject/mappedObjectId
            \$updatedMappedObjects[] = new UpdatedObjectMappingDAO(
                \$changedObject->getIntegration(),
                \$changedObject->getMappedObject(),
                \$changedObject->getMappedObjectId(),
                \$changedObject->getChangeDateTime()
            );
        }

        return \$updatedMappedObjects;
    }

    /**
     * Unfortunately the CompanyRepository doesn\x27t give us what we need so we have to write our own queries.
     *
     * @param int \$start
     * @param int \$limit
     */
    public function findObjectsBetweenDates(\\DateTimeInterface \$from, \\DateTimeInterface \$to, \$start, \$limit): array
    {
        \$qb = \$this->connection->createQueryBuilder();
        \$qb->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27c\x27)
            ->where(
                \$qb->expr()->or(
                    \$qb->expr()->and(
                        \$qb->expr()->isNotNull(\x27c.date_modified\x27),
                        \$qb->expr()->comparison(\x27c.date_modified\x27, \x27BETWEEN\x27, \x27:dateFrom and :dateTo\x27)
                    ),
                    \$qb->expr()->and(
                        \$qb->expr()->isNull(\x27c.date_modified\x27),
                        \$qb->expr()->comparison(\x27c.date_added\x27, \x27BETWEEN\x27, \x27:dateFrom and :dateTo\x27)
                    )
                )
            )
            ->setParameter(\x27dateFrom\x27, \$from->format(\x27Y-m-d H:i:s\x27))
            ->setParameter(\x27dateTo\x27, \$to->format(\x27Y-m-d H:i:s\x27))
            ->setFirstResult(\$start)
            ->setMaxResults(\$limit);

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    public function findObjectsByIds(array \$ids): array
    {
        if (!count(\$ids)) {
            return [];
        }

        \$qb = \$this->connection->createQueryBuilder();
        \$qb->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27c\x27)
            ->where(
                \$qb->expr()->in(\x27id\x27, \$ids)
            );

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    public function findObjectsByFieldValues(array \$fields): array
    {
        \$q = \$this->connection->createQueryBuilder()
            ->select(\x27c.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27c\x27);

        foreach (\$fields as \$col => \$val) {
            // Use andWhere because Mautic treats conflicting unique identifiers as different objects
            \$q->{\$this->repository->getUniqueIdentifiersWherePart()}(\"c.\$col = :\".\$col)
                ->setParameter(\$col, \$val);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    public function findOwnerIds(array \$objectIds): array
    {
        if (empty(\$objectIds)) {
            return [];
        }

        \$qb = \$this->connection->createQueryBuilder();
        \$qb->select(\x27c.owner_id, c.id\x27);
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27c\x27);
        \$qb->where(\x27c.owner_id IS NOT NULL\x27);
        \$qb->andWhere(\x27c.id IN (:objectIds)\x27);
        \$qb->setParameter(\x27objectIds\x27, \$objectIds, ArrayParameterType::INTEGER);

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    public function findObjectById(int \$id): ?Company
    {
        return \$this->repository->getEntity(\$id);
    }

    public function setFieldValues(Company \$company): void
    {
        \$this->model->setFieldValues(\$company, []);
    }

    /**
     * @return string[]
     */
    private function getUniqueIdentifierFields(): array
    {
        if (null === \$this->uniqueIdentifierFields) {
            \$uniqueIdentifierFields       = \$this->fieldsWithUniqueIdentifier->getFieldsWithUniqueIdentifier([\x27object\x27 => MauticSyncDataExchange::OBJECT_COMPANY]);
            \$this->uniqueIdentifierFields = array_keys(\$uniqueIdentifierFields);
        }

        return \$this->uniqueIdentifierFields;
    }

    /**
     * @param FieldDAO[] \$fields
     */
    private function getCompanyEntity(array \$fields): Company
    {
        \$uniqueIdentifierFields = \$this->getUniqueIdentifierFields();

        // Create a key based on the concatenation of unique identifier values
        \$companyKey = \x27\x27;
        foreach (\$uniqueIdentifierFields as \$uniqueIdentifierField) {
            if (isset(\$fields[\$uniqueIdentifierField])) {
                \$companyKey .= strtolower(\$fields[\$uniqueIdentifierField]->getValue()->getNormalizedValue());
            }
        }

        // Check if a company with matching values was created in the same batch as another
        if (!empty(\$companyKey) && isset(\$this->companiesCreated[\$companyKey])) {
            return \$this->companiesCreated[\$companyKey];
        }

        // Create a new company but ensure a unique key
        \$companyKey = \$companyKey ?: uniqid();

        return \$this->companiesCreated[\$companyKey] = new Company();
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
        return "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/CompanyObjectHelper.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/CompanyObjectHelper.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/CompanyObjectHelper.php");
    }
}
