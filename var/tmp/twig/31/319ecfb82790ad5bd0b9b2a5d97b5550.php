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

/* @bundles/IntegrationsBundle/Sync/Helper/MappingHelper.php */
class __TwigTemplate_f6f2f81a176fa4345dc945717ba569ef extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\Helper;

use Mautic\\IntegrationsBundle\\Entity\\ObjectMapping;
use Mautic\\IntegrationsBundle\\Entity\\ObjectMappingRepository;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectFindEvent;
use Mautic\\IntegrationsBundle\\IntegrationEvents;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Mapping\\MappingManualDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Mapping\\RemappedObjectDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Mapping\\UpdatedObjectMappingDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Order\\ObjectChangeDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Report\\ObjectDAO;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\FieldNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectDeletedException;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotSupportedException;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectProvider;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange;
use Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class MappingHelper
{
    public function __construct(
        private FieldsWithUniqueIdentifier \$fieldsWithUniqueIdentifier,
        private ObjectMappingRepository \$objectMappingRepository,
        private ObjectProvider \$objectProvider,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    /**
     * @throws ObjectDeletedException
     * @throws ObjectNotFoundException
     * @throws ObjectNotSupportedException
     */
    public function findMauticObject(MappingManualDAO \$mappingManualDAO, string \$internalObjectName, ObjectDAO \$integrationObjectDAO): ObjectDAO
    {
        // Check if this contact is already tracked
        if (\$internalObject = \$this->objectMappingRepository->getInternalObject(
            \$mappingManualDAO->getIntegration(),
            \$integrationObjectDAO->getObject(),
            \$integrationObjectDAO->getObjectId(),
            \$internalObjectName
        )) {
            if (\$internalObject[\x27is_deleted\x27]) {
                throw new ObjectDeletedException();
            }

            return new ObjectDAO(
                \$internalObjectName,
                \$internalObject[\x27internal_object_id\x27],
                new \\DateTime(\$internalObject[\x27last_sync_date\x27], new \\DateTimeZone(\x27UTC\x27))
            );
        }

        // We don\x27t know who this is so search Mautic
        \$uniqueIdentifierFields = \$this->fieldsWithUniqueIdentifier->getFieldsWithUniqueIdentifier([\x27object\x27 => \$internalObjectName]);
        \$identifiers            = [];

        foreach (\$uniqueIdentifierFields as \$field => \$fieldLabel) {
            try {
                \$integrationField = \$mappingManualDAO->getIntegrationMappedField(\$integrationObjectDAO->getObject(), \$internalObjectName, \$field);
                if (\$integrationValue = \$integrationObjectDAO->getField(\$integrationField)) {
                    \$identifiers[\$field] = \$integrationValue->getValue()->getNormalizedValue();
                }
            } catch (FieldNotFoundException) {
            }
        }

        if (empty(\$identifiers)) {
            // No fields found to search for contact so return null
            return new ObjectDAO(\$internalObjectName, null);
        }

        try {
            \$event = new InternalObjectFindEvent(
                \$this->objectProvider->getObjectByName(\$internalObjectName)
            );
        } catch (ObjectNotFoundException) {
            // Throw this exception for BC.
            throw new ObjectNotSupportedException(MauticSyncDataExchange::NAME, \$internalObjectName);
        }

        \$event->setFieldValues(\$identifiers);

        \$this->dispatcher->dispatch(
            \$event,
            IntegrationEvents::INTEGRATION_FIND_INTERNAL_RECORDS,
        );

        \$foundObjects = \$event->getFoundObjects();

        if (!\$foundObjects) {
            // No contacts were found
            return new ObjectDAO(\$internalObjectName, null);
        }

        // Match found!
        \$objectId = \$foundObjects[0][\x27id\x27];

        // Let\x27s store the relationship since we know it
        \$objectMapping = new ObjectMapping();
        \$objectMapping->setLastSyncDate(\$integrationObjectDAO->getChangeDateTime())
            ->setIntegration(\$mappingManualDAO->getIntegration())
            ->setIntegrationObjectName(\$integrationObjectDAO->getObject())
            ->setIntegrationObjectId(\$integrationObjectDAO->getObjectId())
            ->setInternalObjectName(\$internalObjectName)
            ->setInternalObjectId(\$objectId);
        \$this->saveObjectMapping(\$objectMapping);

        return new ObjectDAO(\$internalObjectName, \$objectId);
    }

    /**
     * Returns corresponding Mautic entity class name for the given Mautic object.
     *
     * @throws ObjectNotSupportedException
     */
    public function getMauticEntityClassName(string \$internalObject): string
    {
        try {
            return \$this->objectProvider->getObjectByName(\$internalObject)->getEntityName();
        } catch (ObjectNotFoundException) {
            // Throw this exception instead to keep BC.
            throw new ObjectNotSupportedException(MauticSyncDataExchange::NAME, \$internalObject);
        }
    }

    /**
     * @throws ObjectDeletedException
     */
    public function findIntegrationObject(string \$integration, string \$integrationObjectName, ObjectDAO \$internalObjectDAO): ObjectDAO
    {
        if (\$integrationObject = \$this->objectMappingRepository->getIntegrationObject(
            \$integration,
            \$internalObjectDAO->getObject(),
            \$internalObjectDAO->getObjectId(),
            \$integrationObjectName
        )) {
            if (\$integrationObject[\x27is_deleted\x27]) {
                throw new ObjectDeletedException();
            }

            return new ObjectDAO(
                \$integrationObjectName,
                \$integrationObject[\x27integration_object_id\x27],
                new \\DateTime(\$integrationObject[\x27last_sync_date\x27], new \\DateTimeZone(\x27UTC\x27))
            );
        }

        return new ObjectDAO(\$integrationObjectName, null);
    }

    /**
     * @param ObjectMapping[] \$mappings
     */
    public function saveObjectMappings(array \$mappings): void
    {
        foreach (\$mappings as \$mapping) {
            \$this->saveObjectMapping(\$mapping);
        }
    }

    public function updateObjectMappings(array \$mappings): void
    {
        foreach (\$mappings as \$mapping) {
            try {
                \$this->updateObjectMapping(\$mapping);
            } catch (ObjectNotFoundException) {
                continue;
            }
        }
    }

    /**
     * @param RemappedObjectDAO[] \$mappings
     */
    public function remapIntegrationObjects(array \$mappings): void
    {
        foreach (\$mappings as \$mapping) {
            \$this->objectMappingRepository->updateIntegrationObject(
                \$mapping->getIntegration(),
                \$mapping->getOldObjectName(),
                \$mapping->getOldObjectId(),
                \$mapping->getNewObjectName(),
                \$mapping->getNewObjectId()
            );
        }
    }

    /**
     * @param ObjectChangeDAO[] \$objects
     */
    public function markAsDeleted(array \$objects): void
    {
        foreach (\$objects as \$object) {
            \$this->objectMappingRepository->markAsDeleted(\$object->getIntegration(), \$object->getObject(), \$object->getObjectId());
        }
    }

    private function saveObjectMapping(ObjectMapping \$objectMapping): void
    {
        \$this->objectMappingRepository->saveEntity(\$objectMapping);
        \$this->objectMappingRepository->detachEntity(\$objectMapping);
    }

    /**
     * @throws ObjectNotFoundException
     */
    private function updateObjectMapping(UpdatedObjectMappingDAO \$updatedObjectMappingDAO): void
    {
        /** @var ObjectMapping \$objectMapping */
        \$objectMapping = \$this->objectMappingRepository->findOneBy(
            [
                \x27integration\x27           => \$updatedObjectMappingDAO->getIntegration(),
                \x27integrationObjectName\x27 => \$updatedObjectMappingDAO->getIntegrationObjectName(),
                \x27integrationObjectId\x27   => \$updatedObjectMappingDAO->getIntegrationObjectId(),
            ]
        );

        if (!\$objectMapping) {
            throw new ObjectNotFoundException(\$updatedObjectMappingDAO->getIntegrationObjectName().\x27:\x27.\$updatedObjectMappingDAO->getIntegrationObjectId());
        }

        \$objectMapping->setLastSyncDate(\$updatedObjectMappingDAO->getObjectModifiedDate());

        \$this->saveObjectMapping(\$objectMapping);

        // Make the ObjectMapping available to the IntegrationEvents::INTEGRATION_BATCH_SYNC_COMPLETED_* events
        \$updatedObjectMappingDAO->setObjectMapping(\$objectMapping);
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
        return "@bundles/IntegrationsBundle/Sync/Helper/MappingHelper.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/Helper/MappingHelper.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/Helper/MappingHelper.php");
    }
}
