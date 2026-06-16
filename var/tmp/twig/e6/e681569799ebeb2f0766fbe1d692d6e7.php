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

/* @bundles/LeadBundle/Field/CustomFieldColumn.php */
class __TwigTemplate_ac2da80d5ee2f354624fa67cf3c6b36e extends Template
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

namespace Mautic\\LeadBundle\\Field;

use Doctrine\\DBAL\\Exception\\DriverException;
use Mautic\\CoreBundle\\Doctrine\\Helper\\ColumnSchemaHelper;
use Mautic\\CoreBundle\\Exception\\SchemaException;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Exception\\NoListenerException;
use Mautic\\LeadBundle\\Field\\Dispatcher\\FieldColumnDispatcher;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnCreateException;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnUpdateException;
use Mautic\\LeadBundle\\Field\\Exception\\CustomFieldLimitException;
use Psr\\Log\\LoggerInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CustomFieldColumn
{
    public function __construct(
        private ColumnSchemaHelper \$columnSchemaHelper,
        private SchemaDefinition \$schemaDefinition,
        private LoggerInterface \$logger,
        private LeadFieldSaver \$leadFieldSaver,
        private CustomFieldIndex \$customFieldIndex,
        private FieldColumnDispatcher \$fieldColumnDispatcher,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * @throws AbortColumnCreateException
     * @throws AbortColumnUpdateException
     * @throws CustomFieldLimitException
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws DriverException
     * @throws \\Doctrine\\DBAL\\Schema\\SchemaException
     * @throws SchemaException
     */
    public function createLeadColumn(LeadField \$leadField): void
    {
        \$leadsSchema = \$this->columnSchemaHelper->setName(\$leadField->getCustomFieldObject());

        // We have to check if the LeadField entity is new and the column already exists .
        // In such case we must throw an exception to warn users that the column already exists.
        try {
            \$columnExists = \$leadsSchema->checkColumnExists(\$leadField->getAlias(), \$leadField->isNew());

            if (\$columnExists && \$this->customFieldIndex->isUpdatePending(\$leadField)) {
                try {
                    \$this->fieldColumnDispatcher->dispatchPreUpdateColumnEvent(\$leadField);
                } catch (NoListenerException) {
                }
                \$this->processUpdateLeadColumn(\$leadField);
            }

            if (\$columnExists) {
                return;
            }
        } catch (SchemaException) {
            // We use slightly different error message if the column already exists in this case.
            throw new SchemaException(\$this->translator->trans(\x27mautic.lead.field.column.already.exists\x27, [\x27%field%\x27 => \$leadField->getName()], \x27validators\x27));
        }

        try {
            \$this->fieldColumnDispatcher->dispatchPreAddColumnEvent(\$leadField);
        } catch (AbortColumnCreateException \$e) {
            // Save the field metadata and throw the exception again to stop column creation.
            // As the column should be created by a background job.
            \$this->leadFieldSaver->saveLeadFieldEntityWithoutColumnCreated(\$leadField);

            throw \$e;
        }

        \$this->processCreateLeadColumn(\$leadField);
    }

    /**
     * Create the field as its own column in the leads table.
     *
     * @throws CustomFieldLimitException
     * @throws DriverException
     * @throws \\Doctrine\\DBAL\\Schema\\SchemaException
     * @throws SchemaException
     */
    public function processCreateLeadColumn(LeadField \$leadField, bool \$saveLeadField = true): void
    {
        \$leadsSchema = \$this->columnSchemaHelper->setName(\$leadField->getCustomFieldObject());

        // Check if column do not exist. This method could be called from plugins too.
        if (\$leadsSchema->checkColumnExists(\$leadField->getAlias())) {
            return;
        }

        \$schemaDefinition = \$this->schemaDefinition->getSchemaDefinitionNonStatic(
            \$leadField->getAlias(),
            \$leadField->getType(),
            (bool) \$leadField->getIsUniqueIdentifier(),
            (int) \$leadField->getCharLengthLimit()
        );

        \$leadsSchema->addColumn(\$schemaDefinition);

        try {
            \$leadsSchema->executeChanges();
        } catch (DriverException \$e) {
            \$this->logger->warning(\$e->getMessage());

            if (1118 === \$e->getCode() /* ER_TOO_BIG_ROWSIZE */) {
                throw new CustomFieldLimitException(\x27mautic.lead.field.max_column_error\x27);
            }

            throw \$e;
        }

        if (\$saveLeadField) {
            // \$leadField is a new entity (this is not executed for update), it was successfully added to the lead table > save it
            \$this->leadFieldSaver->saveLeadFieldEntity(\$leadField, true);
        }

        if (\$leadField->isIsIndex() || \$leadField->getIsUniqueIdentifier()) {
            \$this->customFieldIndex->addIndexOnColumn(\$leadField);
        }
    }

    /**
     * Updates the field column in the leads table.
     *
     * @throws DriverException
     * @throws \\Doctrine\\DBAL\\Schema\\SchemaException
     * @throws SchemaException
     */
    public function processUpdateLeadColumn(LeadField \$leadField): void
    {
        \$hasIndex = \$this->customFieldIndex->hasIndex(\$leadField);

        if (\$leadField->isIsIndex() && !\$hasIndex) {
            \$this->customFieldIndex->addIndexOnColumn(\$leadField);
        } elseif (!\$leadField->isIsIndex() && \$hasIndex) {
            \$this->customFieldIndex->dropIndexOnColumn(\$leadField);
        }

        \$this->customFieldIndex->updateUniqueIdentifierIndex(\$leadField);
    }

    /**
     * @throws SchemaException
     * @throws \\OutOfRangeException
     */
    public function updateLeadColumn(LeadField \$leadField): void
    {
        try {
            \$this->fieldColumnDispatcher->dispatchPreUpdateColumnEvent(\$leadField);
        } catch (NoListenerException) {
        } catch (AbortColumnUpdateException) { // if processing in background
            return;
        }

        \$this->processUpdateLeadColumn(\$leadField);

        \$this->processUpdateLeadColumnLength(\$leadField);
    }

    /**
     * @throws SchemaException
     * @throws \\OutOfRangeException
     */
    public function processUpdateLeadColumnLength(LeadField \$leadField): void
    {
        \$leadsSchema = \$this->columnSchemaHelper->setName(\$leadField->getCustomFieldObject());

        \$leadsSchema->updateColumnLength(\$leadField->getAlias(), \$leadField->getCharLengthLimit());

        \$leadsSchema->executeChanges();
    }

    /**
     * Register a lead field to be deleted.
     *
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws DriverException
     * @throws \\Doctrine\\DBAL\\Schema\\SchemaException
     */
    public function deleteLeadColumn(LeadField \$leadField): void
    {
        try {
            \$this->fieldColumnDispatcher->dispatchPreDeleteColumnEvent(\$leadField);
        } catch (NoListenerException) {
        } catch (AbortColumnUpdateException) { // if processing in background
            return;
        }

        \$this->processDeleteLeadColumn(\$leadField);
    }

    /**
     * Deletes the field column in the leads table.
     *
     * @throws DriverException
     * @throws \\Doctrine\\DBAL\\Schema\\SchemaException
     * @throws SchemaException
     */
    public function processDeleteLeadColumn(LeadField \$leadField): void
    {
        \$leadField->deletedId = \$leadField->getId();
        switch (\$leadField->getObject()) {
            case \x27lead\x27:
                \$this->columnSchemaHelper->setName(\x27leads\x27)->dropColumn(\$leadField->getAlias())->executeChanges();
                break;
            case \x27company\x27:
                \$this->columnSchemaHelper->setName(\x27companies\x27)->dropColumn(\$leadField->getAlias())->executeChanges();
                break;
        }

        \$this->columnSchemaHelper->dropColumn(\$leadField->getCustomFieldObject());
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
        return "@bundles/LeadBundle/Field/CustomFieldColumn.php";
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
        return new Source("", "@bundles/LeadBundle/Field/CustomFieldColumn.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/CustomFieldColumn.php");
    }
}
