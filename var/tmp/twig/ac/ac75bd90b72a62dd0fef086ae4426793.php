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

/* @bundles/LeadBundle/EventListener/CustomFieldImportExportSubscriber.php */
class __TwigTemplate_32ed2909b52afb9bcf43a8d2774308e2 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class CustomFieldImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private FieldModel \$fieldModel,
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onLeadFieldExport\x27, 0],
            EntityImportEvent::class        => [\x27onLeadFieldImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onLeadFieldExport(EntityExportEvent \$event): void
    {
        if (LeadField::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$leadFieldId = \$event->getEntityId();
        \$leadField   = \$this->fieldModel->getEntity(\$leadFieldId);

        if (!\$leadField) {
            return;
        }

        \$leadFieldData = [
            \x27id\x27                          => \$leadField->getId(),
            \x27is_published\x27                => \$leadField->getIsPublished(),
            \x27label\x27                       => \$leadField->getLabel(),
            \x27alias\x27                       => \$leadField->getAlias(),
            \x27type\x27                        => \$leadField->getType(),
            \x27field_group\x27                 => \$leadField->getGroup(),
            \x27default_value\x27               => \$leadField->getDefaultValue(),
            \x27is_required\x27                 => \$leadField->getIsRequired(),
            \x27is_fixed\x27                    => \$leadField->getIsFixed(),
            \x27is_visible\x27                  => \$leadField->getIsVisible(),
            \x27is_short_visible\x27            => \$leadField->getIsShortVisible(),
            \x27is_listable\x27                 => \$leadField->getIsListable(),
            \x27is_publicly_updatable\x27       => \$leadField->getIsPubliclyUpdatable(),
            \x27is_unique_identifier\x27        => \$leadField->getIsUniqueIdentifier(),
            \x27char_length_limit\x27           => \$leadField->getCharLengthLimit(),
            \x27field_order\x27                 => \$leadField->getOrder(),
            \x27object\x27                      => \$leadField->getObject(),
            \x27properties\x27                  => \$leadField->getProperties(),
            \x27column_is_not_created\x27       => \$leadField->getColumnIsNotCreated(),
            \x27original_is_published_value\x27 => \$leadField->getOriginalIsPublishedValue(),
            \x27uuid\x27                        => \$leadField->getUuid(),
        ];

        \$event->addEntity(LeadField::ENTITY_NAME, \$leadFieldData);
        \$this->logAction(\x27export\x27, \$leadField->getId(), \$leadFieldData);
    }

    public function onLeadFieldImport(EntityImportEvent \$event): void
    {
        if (LeadField::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            \$field = \$this->entityManager->getRepository(LeadField::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27]]);
            \$isNew = !\$field;

            \$field ??= new LeadField();
            \$elementForDenormalize = \$element;
            unset(\$elementForDenormalize[\x27id\x27]);

            \$this->serializer->denormalize(
                \$elementForDenormalize,
                LeadField::class,
                null,
                [\x27object_to_populate\x27 => \$field]
            );

            if (\$isNew) {
                \$alias       = \$element[\x27alias\x27] ?? \$field->getAlias() ?? \x27\x27;
                \$uniqueAlias = \$this->fieldModel->generateUniqueFieldAlias(\$alias);
                \$field->setAlias(\$uniqueAlias);
            }

            \$this->fieldModel->saveEntity(\$field);
            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$field->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$field->getLabel();
            \$stats[\$status][\x27ids\x27][]   = \$field->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$field->getId(), \$element);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [LeadField::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (LeadField::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(LeadField::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => LeadField::class]);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            LeadField::ENTITY_NAME,
            LeadField::class,
            \x27label\x27,
            \$this->entityManager
        );
    }

    /**
     * @param array<string, mixed> \$details
     */
    private function logAction(string \$action, int \$objectId, array \$details): void
    {
        \$this->auditLogModel->writeToLog([
            \x27bundle\x27    => \x27lead\x27,
            \x27object\x27    => \x27leadField\x27,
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
        return "@bundles/LeadBundle/EventListener/CustomFieldImportExportSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/CustomFieldImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/CustomFieldImportExportSubscriber.php");
    }
}
