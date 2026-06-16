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

/* @bundles/FormBundle/EventListener/FieldImportExportSubscriber.php */
class __TwigTemplate_57e98f085cbb44ec107ea58935e22ada extends Template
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

namespace Mautic\\FormBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UuidHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Model\\FieldModel as LeadFieldModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class FieldImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private FieldModel \$fieldModel,
        private LeadFieldModel \$leadFieldModel,
        private EventDispatcherInterface \$dispatcher,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onExport\x27, 0],
            EntityImportEvent::class        => [\x27onImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onExport(EntityExportEvent \$event): void
    {
        if (Field::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$fieldId = \$event->getEntityId();
        \$field   = \$this->fieldModel->getEntity(\$fieldId);

        if (!\$field instanceof Field) {
            return;
        }

        \$fieldData = [
            \x27id\x27                        => \$field->getId(),
            \x27uuid\x27                      => \$field->getUuid(),
            \x27label\x27                     => \$field->getLabel(),
            \x27show_label\x27                => \$field->getShowLabel(),
            \x27alias\x27                     => \$field->getAlias(),
            \x27type\x27                      => \$field->getType(),
            \x27is_custom\x27                 => \$field->isCustom(),
            \x27custom_parameters\x27         => \$field->getCustomParameters(),
            \x27default_value\x27             => \$field->getDefaultValue(),
            \x27is_required\x27               => \$field->isRequired(),
            \x27validation_message\x27        => \$field->getValidationMessage(),
            \x27help_message\x27              => \$field->getHelpMessage(),
            \x27field_order\x27               => \$field->getOrder(),
            \x27properties\x27                => \$field->getProperties(),
            \x27validation\x27                => \$field->getValidation(),
            \x27parent_id\x27                 => \$field->getParent(),
            \x27conditions\x27                => \$field->getConditions(),
            \x27label_attr\x27                => \$field->getLabelAttributes(),
            \x27input_attr\x27                => \$field->getInputAttributes(),
            \x27container_attr\x27            => \$field->getContainerAttributes(),
            \x27save_result\x27               => \$field->getSaveResult(),
            \x27is_auto_fill\x27              => \$field->getIsAutoFill(),
            \x27show_when_value_exists\x27    => \$field->getShowWhenValueExists(),
            \x27show_after_x_submissions\x27  => \$field->getShowAfterXSubmissions(),
            \x27mapped_object\x27             => \$field->getMappedObject(),
            \x27mapped_field\x27              => \$field->getMappedField(),
            \x27form\x27                      => \$field->getForm()->getId(),
        ];
        \$event->addEntity(Field::ENTITY_NAME, \$fieldData);
        \$this->logAction(\x27export\x27, \$fieldId, \$fieldData, \x27formField\x27);

        \$data = [];

        if (isset(\$fieldData[\x27mapped_object\x27]) && isset(\$fieldData[\x27mapped_field\x27]) && in_array(\$fieldData[\x27mapped_object\x27], [\x27contact\x27, \x27company\x27], true)) {
            \$customFields   = \$this->leadFieldModel->getLeadFieldCustomFields();
            foreach (\$customFields as \$object) {
                if (isset(\$fieldData[\x27mapped_field\x27]) && \$fieldData[\x27mapped_field\x27] === \$object->getAlias()) {
                    \$subEvent = new EntityExportEvent(LeadField::ENTITY_NAME, (int) \$object->getId());
                    \$this->dispatcher->dispatch(\$subEvent);
                    \$this->mergeExportData(\$data, \$subEvent);

                    \$event->addDependencyEntity(Form::ENTITY_NAME, [
                        Field::ENTITY_NAME       => (int) \$fieldId,
                        LeadField::ENTITY_NAME   => (int) \$object->getId(),
                    ]);
                }
            }
        }

        foreach (\$data as \$entityName => \$entities) {
            \$event->addEntities([\$entityName => \$entities]);
        }
    }

    public function onImport(EntityImportEvent \$event): void
    {
        if (Field::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$fieldData) {
            \$field = \$this->entityManager->getRepository(Field::class)->findOneBy([\x27uuid\x27 => \$fieldData[\x27uuid\x27]]);
            \$isNew = !\$field;
            \$field ??= new Field();

            foreach ([\x27properties\x27, \x27validation\x27, \x27custom_parameters\x27, \x27conditions\x27, \x27label_attr\x27, \x27input_attr\x27, \x27container_attr\x27] as \$jsonField) {
                if (isset(\$fieldData[\$jsonField]) && is_string(\$fieldData[\$jsonField])) {
                    \$decoded               = json_decode(\$fieldData[\$jsonField], true);
                    \$fieldData[\$jsonField] = is_array(\$decoded) ? \$decoded : [];
                }
            }

            // Form mapping
            if (!empty(\$fieldData[\x27form\x27])) {
                \$form = \$this->entityManager->getRepository(Form::class)->find(\$fieldData[\x27form\x27]);
                if (\$form instanceof Form) {
                    \$field->setForm(\$form);
                    unset(\$fieldData[\x27form\x27]);
                }
            }

            \$this->serializer->denormalize(
                \$fieldData,
                Field::class,
                null,
                [\x27object_to_populate\x27 => \$field]
            );

            \$this->fieldModel->saveEntity(\$field);
            \$event->addEntityIdMap((int) \$fieldData[\x27id\x27], \$field->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$field->getLabel() ?? \$field->getAlias();
            \$stats[\$status][\x27ids\x27][]   = \$field->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$field->getId(), \$fieldData, \x27formField\x27);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Field::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Field::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }

        foreach (\$summary[\x27ids\x27] as \$id) {
            \$field = \$this->entityManager->getRepository(Field::class)->find(\$id);

            if (\$field) {
                \$this->entityManager->remove(\$field);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Field::class], \x27formField\x27);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        if (Field::ENTITY_NAME !== \$event->getEntityName() || empty(\$event->getEntityData())) {
            return;
        }

        \$summary = [
            EntityImportEvent::NEW    => [\x27names\x27 => []],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27uuids\x27 => []],
            \x27errors\x27                  => [],
        ];

        foreach (\$event->getEntityData() as \$item) {
            if (!empty(\$item[\x27uuid\x27]) && !UuidHelper::isValidUuid(\$item[\x27uuid\x27])) {
                \$summary[\x27errors\x27][] = sprintf(\x27Invalid UUID format for %s\x27, \$event->getEntityName());
                break;
            }

            \$existing = \$this->entityManager->getRepository(Field::class)->findOneBy([\x27uuid\x27 => \$item[\x27uuid\x27]]);
            if (\$existing) {
                \$summary[EntityImportEvent::UPDATE][\x27names\x27][] = \$existing->getLabel() ?? \$existing->getAlias();
                \$summary[EntityImportEvent::UPDATE][\x27uuids\x27][] = \$existing->getUuid();
            } else {
                \$summary[EntityImportEvent::NEW][\x27names\x27][] = \$item[\x27label\x27] ?? \$item[\x27alias\x27] ?? \x27Unnamed field\x27;
            }
        }

        foreach (\$summary as \$type => \$data) {
            if (\x27errors\x27 === \$type) {
                if (count(\$data) > 0) {
                    \$event->setSummary(\x27errors\x27, [\x27messages\x27 => \$data]);
                }
                break;
            }

            if (isset(\$data[\x27names\x27]) && count(\$data[\x27names\x27]) > 0) {
                \$event->setSummary(\$type, [Field::ENTITY_NAME => \$data]);
            }
        }
    }

    /**
     * @param array<string, mixed> \$details
     */
    private function logAction(string \$action, int \$objectId, array \$details, string \$object): void
    {
        \$this->auditLogModel->writeToLog([
            \x27bundle\x27    => \x27form\x27,
            \x27object\x27    => \$object,
            \x27objectId\x27  => \$objectId,
            \x27action\x27    => \$action,
            \x27details\x27   => \$details,
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ]);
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
        return "@bundles/FormBundle/EventListener/FieldImportExportSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/FieldImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/FieldImportExportSubscriber.php");
    }
}
