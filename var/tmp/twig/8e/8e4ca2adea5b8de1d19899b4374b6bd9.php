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

/* @bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/ContactObjectHelper.php */
class __TwigTemplate_3f179457d18fabd9a4bb07b7f1836a79 extends Template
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
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Object\\Contact;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Mautic\\LeadBundle\\Exception\\ImportFailedException;
use Mautic\\LeadBundle\\Field\\FieldList;
use Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier;
use Mautic\\LeadBundle\\Model\\DoNotContact as DoNotContactModel;
use Mautic\\LeadBundle\\Model\\LeadModel;

class ContactObjectHelper implements ObjectHelperInterface
{
    private ?array \$availableFields = null;

    /**
     * @var string[]|null
     */
    private ?array \$uniqueIdentifierFields = null;

    /**
     * @var array<string,Lead>
     */
    private array \$contactsCreated = [];

    public function __construct(
        private LeadModel \$model,
        private LeadRepository \$repository,
        private Connection \$connection,
        private DoNotContactModel \$dncModel,
        private FieldList \$fieldList,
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
        \$availableFields = \$this->getAvailableFields();
        \$objectMappings  = [];

        foreach (\$objects as \$object) {
            \$fields  = \$object->getFields();
            \$contact = \$this->getContactEntity(\$fields);

            \$pseudoFields = [];
            foreach (\$fields as \$field) {
                if (in_array(\$field->getName(), \$availableFields)) {
                    \$contact->addUpdatedField(\$field->getName(), \$field->getValue()->getNormalizedValue());
                } else {
                    \$pseudoFields[\$field->getName()] = \$field;
                }
            }

            \$contact->setManipulator(new LeadManipulator(\x27integrations\x27, \x27create\x27));

            // Create the contact before processing pseudo fields
            \$this->model->saveEntity(\$contact);

            // Process the pseudo field
            \$this->processPseudoFields(\$contact, \$pseudoFields, \$object->getIntegration());

            DebugLogger::log(
                MauticSyncDataExchange::NAME,
                sprintf(
                    \x27Created lead ID %d\x27,
                    \$contact->getId()
                ),
                self::class.\x27:\x27.__FUNCTION__
            );

            \$objectMapping = new ObjectMapping();
            \$objectMapping->setLastSyncDate(\$object->getChangeDateTime())
                ->setIntegration(\$object->getIntegration())
                ->setIntegrationObjectName(\$object->getMappedObject())
                ->setIntegrationObjectId(\$object->getMappedObjectId())
                ->setInternalObjectName(Contact::NAME)
                ->setInternalObjectId(\$contact->getId());
            \$objectMappings[] = \$objectMapping;
        }

        // Detach to free RAM after all contacts are processed in case there are duplicates in the same batch
        foreach (\$this->contactsCreated as \$contact) {
            \$this->repository->detachEntity(\$contact);
        }

        // Reset contacts created for the next batch
        \$this->contactsCreated = [];

        return \$objectMappings;
    }

    /**
     * @param ObjectChangeDAO[] \$objects
     *
     * @return UpdatedObjectMappingDAO[]
     */
    public function update(array \$ids, array \$objects): array
    {
        /** @var Lead[] \$contacts */
        \$contacts = \$this->model->getEntities([\x27ids\x27 => \$ids]);
        DebugLogger::log(
            MauticSyncDataExchange::NAME,
            sprintf(
                \x27Found %d leads to update with ids %s\x27,
                count(\$contacts),
                implode(\x27, \x27, \$ids)
            ),
            self::class.\x27:\x27.__FUNCTION__
        );

        \$availableFields      = \$this->getAvailableFields();
        \$updatedMappedObjects = [];

        foreach (\$contacts as \$contact) {
            /** @var ObjectChangeDAO \$changedObject */
            \$changedObject = \$objects[\$contact->getId()];

            \$fields = \$changedObject->getFields();

            \$pseudoFields = [];
            foreach (\$fields as \$field) {
                if (in_array(\$field->getName(), \$availableFields)) {
                    \$contact->addUpdatedField(\$field->getName(), \$field->getValue()->getNormalizedValue());
                } else {
                    \$pseudoFields[\$field->getName()] = \$field;
                }
            }

            \$contact->setManipulator(new LeadManipulator(\x27integrations\x27, \x27update\x27));

            // Create the contact before processing pseudo fields
            \$this->model->saveEntity(\$contact);

            // Process the pseudo field
            \$this->processPseudoFields(\$contact, \$pseudoFields, \$changedObject->getIntegration());

            \$this->repository->detachEntity(\$contact);

            DebugLogger::log(
                MauticSyncDataExchange::NAME,
                sprintf(
                    \x27Updated lead ID %d\x27,
                    \$contact->getId()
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
     * Unfortunately the LeadRepository doesn\x27t give us what we need so we have to write our own queries.
     *
     * @param int \$start
     * @param int \$limit
     */
    public function findObjectsBetweenDates(\\DateTimeInterface \$from, \\DateTimeInterface \$to, \$start, \$limit): array
    {
        \$qb = \$this->connection->createQueryBuilder();
        \$qb->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->isNotNull(\x27l.date_identified\x27),
                    \$qb->expr()->or(
                        \$qb->expr()->and(
                            \$qb->expr()->isNotNull(\x27l.date_modified\x27),
                            \$qb->expr()->gte(\x27l.date_modified\x27, \x27:dateFrom\x27),
                            \$qb->expr()->lt(\x27l.date_modified\x27, \x27:dateTo\x27)
                        ),
                        \$qb->expr()->and(
                            \$qb->expr()->isNull(\x27l.date_modified\x27),
                            \$qb->expr()->gte(\x27l.date_added\x27, \x27:dateFrom\x27),
                            \$qb->expr()->lt(\x27l.date_added\x27, \x27:dateTo\x27)
                        )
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
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(
                \$qb->expr()->in(\x27id\x27, \$ids)
            );

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    public function findObjectsByFieldValues(array \$fields): array
    {
        \$q = \$this->connection->createQueryBuilder()
            ->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27);

        foreach (\$fields as \$col => \$val) {
            // Use andWhere because Mautic treats conflicting unique identifiers as different objects
            \$q->{\$this->repository->getUniqueIdentifiersWherePart()}(\"l.\$col = :\".\$col)
                ->setParameter(\$col, \$val);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    public function getDoNotContactStatus(int \$contactId, string \$channel): int
    {
        \$q = \$this->connection->createQueryBuilder();

        \$q->select(\x27dnc.reason\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27dnc.lead_id\x27, \x27:contactId\x27),
                    \$q->expr()->eq(\x27dnc.channel\x27, \x27:channel\x27)
                )
            )
            ->setParameter(\x27contactId\x27, \$contactId)
            ->setParameter(\x27channel\x27, \$channel)
            ->setMaxResults(1);

        \$status = \$q->executeQuery()->fetchOne();

        if (false === \$status) {
            return DoNotContact::IS_CONTACTABLE;
        }

        return (int) \$status;
    }

    public function findOwnerIds(array \$objectIds): array
    {
        if (empty(\$objectIds)) {
            return [];
        }

        \$qb = \$this->connection->createQueryBuilder();
        \$qb->select(\x27c.owner_id, c.id\x27);
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27c\x27);
        \$qb->where(\x27c.owner_id IS NOT NULL\x27);
        \$qb->andWhere(\x27c.id IN (:objectIds)\x27);
        \$qb->setParameter(\x27objectIds\x27, \$objectIds, ArrayParameterType::INTEGER);

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    public function findObjectById(int \$id): ?Lead
    {
        return \$this->repository->getEntity(\$id);
    }

    /**
     * @throws ImportFailedException
     */
    public function setFieldValues(Lead \$lead): void
    {
        \$this->model->setFieldValues(\$lead, []);
    }

    private function getAvailableFields(): array
    {
        if (null === \$this->availableFields) {
            \$availableFields       = \$this->fieldList->getFieldList(false, false);
            \$this->availableFields = array_keys(\$availableFields);
        }

        return \$this->availableFields;
    }

    /**
     * @return string[]
     */
    private function getUniqueIdentifierFields(): array
    {
        if (null === \$this->uniqueIdentifierFields) {
            \$uniqueIdentifierFields       = \$this->fieldsWithUniqueIdentifier->getFieldsWithUniqueIdentifier([\x27object\x27 => MauticSyncDataExchange::OBJECT_CONTACT]);
            \$this->uniqueIdentifierFields = array_keys(\$uniqueIdentifierFields);
        }

        return \$this->uniqueIdentifierFields;
    }

    /**
     * @param FieldDAO[] \$fields
     */
    private function processPseudoFields(Lead \$contact, array \$fields, string \$integration): void
    {
        foreach (\$fields as \$name => \$field) {
            if (str_starts_with(\$name, \x27mautic_internal_dnc_\x27)) {
                \$channel   = str_replace(\x27mautic_internal_dnc_\x27, \x27\x27, \$name);

                \$dncReason = \$this->getDoNotContactReason(\$field->getValue()->getNormalizedValue());

                if (DoNotContact::IS_CONTACTABLE === \$dncReason) {
                    \$this->dncModel->removeDncForContact(\$contact->getId(), \$channel);

                    continue;
                }
                \$this->dncModel->addDncForContact(
                    \$contact->getId(),
                    \$channel,
                    \$dncReason,
                    \$integration,
                    true,
                    true,
                    true
                );
            }

            if (\x27owner_id\x27 == \$name) {
                \$ownerId = \$field->getValue()->getNormalizedValue();
                \$this->model->updateLeadOwner(\$contact, \$ownerId);
            }

            // Ignore all others as unrecognized
        }
    }

    private function getDoNotContactReason(\$value): int
    {
        \$value = (int) \$value;

        if (in_array(\$value, [DoNotContact::BOUNCED, DoNotContact::UNSUBSCRIBED, DoNotContact::MANUAL, DoNotContact::IS_CONTACTABLE])) {
            return \$value;
        }

        // Assume manually removed
        return DoNotContact::MANUAL;
    }

    /**
     * @param FieldDAO[] \$fields
     */
    private function getContactEntity(array \$fields): Lead
    {
        \$uniqueIdentifierFields = \$this->getUniqueIdentifierFields();

        // Create a key based on the concatenation of unique identifier values
        \$contactKey = \x27\x27;
        foreach (\$uniqueIdentifierFields as \$uniqueIdentifierField) {
            if (isset(\$fields[\$uniqueIdentifierField])) {
                \$contactKey .= strtolower(\$fields[\$uniqueIdentifierField]->getValue()->getNormalizedValue());
            }
        }

        // Check if a contact with matching values was created in the same batch as another
        if (!empty(\$contactKey) && isset(\$this->contactsCreated[\$contactKey])) {
            return \$this->contactsCreated[\$contactKey];
        }

        // Create a new contact but ensure a unique key
        \$contactKey = \$contactKey ?: uniqid();

        return \$this->contactsCreated[\$contactKey] = new Lead();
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
        return "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/ContactObjectHelper.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/ContactObjectHelper.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ObjectHelper/ContactObjectHelper.php");
    }
}
