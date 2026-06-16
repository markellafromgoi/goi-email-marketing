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

/* @bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/Executioner/FieldValidator.php */
class __TwigTemplate_412deed4bfb54d2b2112b839c142a154 extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Executioner;

use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Order\\ObjectChangeDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Value\\NormalizedValueDAO;
use Mautic\\IntegrationsBundle\\Sync\\Notification\\BulkNotification;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Executioner\\Exception\\FieldSchemaNotFoundException;
use Mautic\\LeadBundle\\Entity\\LeadFieldRepository;
use Mautic\\LeadBundle\\Field\\SchemaDefinition;

final class FieldValidator implements FieldValidatorInterface
{
    /**
     * @var mixed[]
     */
    private array \$fieldSchemaData = [];

    public function __construct(
        private LeadFieldRepository \$leadFieldRepository,
        private BulkNotification \$bulkNotification,
    ) {
    }

    /**
     * @param ObjectChangeDAO[] \$changedObjects
     */
    public function validateFields(string \$objectName, array \$changedObjects): void
    {
        foreach (\$changedObjects as \$changedObject) {
            foreach (\$changedObject->getFields() as \$field) {
                \$fieldName = \$field->getName();

                try {
                    \$schema = \$this->getFieldSchema(\$objectName, \$fieldName);
                } catch (FieldSchemaNotFoundException) {
                    continue;
                }

                \$fieldValue       = \$field->getValue();
                \$normalizedValue  = \$fieldValue->getNormalizedValue();
                \$schemaDefinition = SchemaDefinition::getSchemaDefinition(
                    \$schema[\x27alias\x27],
                    \$schema[\x27type\x27],
                    \$schema[\x27isUniqueIdentifer\x27],
                    \$schema[\x27charLengthLimit\x27]
                );

                if (is_string(\$normalizedValue) && !\$this->isFieldLengthValid(\$schemaDefinition, \$normalizedValue)) {
                    \$changedObject->removeField(\$fieldName);
                    \$message = sprintf(\"Custom field \x27%s\x27 with value \x27%s\x27 exceeded maximum allowed length and was ignored during the sync.\", \$schema[\x27label\x27], \$normalizedValue);
                    \$this->addNotification(\$message, \$changedObject, \$fieldName, \x27length\x27);
                    continue;
                }

                if (!\$this->isFieldTypeValid(\$schemaDefinition, \$fieldValue)) {
                    \$changedObject->removeField(\$fieldName);
                    \$message = sprintf(\"Custom field \x27%s\x27 of type \x27%s\x27 did not match integration type \x27%s\x27 and was ignored during the sync.\", \$schema[\x27label\x27], \$schema[\x27type\x27], \$fieldValue->getType());
                    \$this->addNotification(\$message, \$changedObject, \$fieldName, \x27type\x27);
                    continue;
                }
            }
        }

        \$this->bulkNotification->flush();
    }

    /**
     * @param mixed[] \$schemaDefinition
     */
    private function isFieldLengthValid(array \$schemaDefinition, string \$normalizedValue): bool
    {
        \$schemaLength = SchemaDefinition::getFieldCharLengthLimit(\$schemaDefinition);

        if (null === \$schemaLength) {
            return true;
        }

        \$actualLength = mb_strlen(\$normalizedValue);

        return \$actualLength <= \$schemaLength;
    }

    /**
     * @param mixed[] \$schemaDefinition
     */
    private function isFieldTypeValid(array \$schemaDefinition, NormalizedValueDAO \$field): bool
    {
        return match (\$schemaDefinition[\x27type\x27]) {
            \x27date\x27, \x27datetime\x27, \x27time\x27, \x27boolean\x27 => \$field->getType() === \$schemaDefinition[\x27type\x27],
            \x27float\x27 => in_array(\$field->getType(), [
                NormalizedValueDAO::DOUBLE_TYPE,
                NormalizedValueDAO::FLOAT_TYPE,
                NormalizedValueDAO::INT_TYPE,
            ]),
            default => true,
        };
    }

    /**
     * @return mixed[]
     *
     * @throws FieldSchemaNotFoundException
     */
    private function getFieldSchema(string \$object, string \$alias): array
    {
        if (!isset(\$this->fieldSchemaData[\$object])) {
            \$this->fieldSchemaData[\$object] = \$this->leadFieldRepository->getFieldSchemaData(\$object);
        }

        if (!isset(\$this->fieldSchemaData[\$object][\$alias])) {
            throw new FieldSchemaNotFoundException(\$object, \$alias);
        }

        return \$this->fieldSchemaData[\$object][\$alias];
    }

    private function addNotification(string \$message, ObjectChangeDAO \$changedObject, string \$fieldName, string \$type): void
    {
        \$integrationName       = \$changedObject->getIntegration();
        \$integrationObjectName = \$changedObject->getObject();
        \$integrationObjectId   = \$changedObject->getMappedObjectId();
        \$deduplicateValue      = \$integrationName.\x27-\x27.\$integrationObjectName.\x27-\x27.\$fieldName.\x27-\x27.\$type;

        \$this->bulkNotification->addNotification(
            \$deduplicateValue,
            sprintf(\x27%s Your %s integration plugin may be configured improperly.\x27, \$message, \$integrationName),
            \$integrationName,
            sprintf(\x27%s %s\x27, \$integrationObjectId, \$integrationObjectName),
            \$integrationObjectName,
            0,
            sprintf(\x27%s %s %s\x27, \$integrationName, \$integrationObjectName, \$integrationObjectId)
        );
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
        return "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/Executioner/FieldValidator.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/Executioner/FieldValidator.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/Executioner/FieldValidator.php");
    }
}
