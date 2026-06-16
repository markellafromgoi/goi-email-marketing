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

/* @bundles/LeadBundle/EventListener/SegmentImportExportSubscriber.php */
class __TwigTemplate_67dd9fe0dfd800c30658d2bdf4df4f16 extends Template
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
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\PluginBundle\\Model\\PluginModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class SegmentImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private ListModel \$leadListModel,
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private PluginModel \$pluginModel,
        private EventDispatcherInterface \$dispatcher,
        private FieldModel \$fieldModel,
        private IpLookupHelper \$ipLookupHelper,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onSegmentExport\x27, 0],
            EntityImportEvent::class        => [\x27onSegmentImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onSegmentExport(EntityExportEvent \$event): void
    {
        if (LeadList::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$leadListId = \$event->getEntityId();
        \$leadList   = \$this->leadListModel->getEntity(\$leadListId);
        if (!\$leadList) {
            return;
        }
        \$segmentData = [
            \x27id\x27                   => \$leadListId,
            \x27name\x27                 => \$leadList->getName(),
            \x27is_published\x27         => \$leadList->getIsPublished(),
            \x27description\x27          => \$leadList->getDescription(),
            \x27alias\x27                => \$leadList->getAlias(),
            \x27public_name\x27          => \$leadList->getPublicName(),
            \x27filters\x27              => \$leadList->getFilters(),
            \x27is_global\x27            => \$leadList->getIsGlobal(),
            \x27is_preference_center\x27 => \$leadList->getIsPreferenceCenter(),
            \x27uuid\x27                 => \$leadList->getUuid(),
        ];
        \$customFields   = \$this->fieldModel->getLeadFieldCustomFields();
        \$filters        = \$leadList->getFilters();
        \$data           = [];

        foreach (\$filters as \$filter) {
            if (isset(\$filter[\x27object\x27]) && in_array(\$filter[\x27object\x27], [\x27lead\x27, \x27company\x27], true)) {
                foreach (\$customFields as \$field) {
                    if (isset(\$filter[\x27field\x27]) && \$filter[\x27field\x27] === \$field->getAlias()) {
                        \$subEvent = new EntityExportEvent(LeadField::ENTITY_NAME, (int) \$field->getId());
                        \$this->dispatcher->dispatch(\$subEvent);
                        \$this->mergeExportData(\$data, \$subEvent);

                        \$event->addDependencyEntity(LeadList::ENTITY_NAME, [
                            LeadList::ENTITY_NAME   => (int) \$leadListId,
                            LeadField::ENTITY_NAME  => (int) \$field->getId(),
                        ]);
                    }
                }
            }
        }
        foreach (\$data as \$entityName => \$entities) {
            \$event->addEntities([\$entityName => \$entities]);
        }
        \$event->addEntity(LeadList::ENTITY_NAME, \$segmentData);
        \$this->logAction(\x27export\x27, \$leadListId, \$segmentData);
    }

    public function onSegmentImport(EntityImportEvent \$event): void
    {
        if (LeadList::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            \$segment = \$this->entityManager->getRepository(LeadList::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27]]);
            \$isNew   = !\$segment;

            \$segment ??= new LeadList();

            \$this->serializer->denormalize(
                \$element,
                LeadList::class,
                null,
                [\x27object_to_populate\x27 => \$segment]
            );
            \$this->leadListModel->saveEntity(\$segment);

            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$segment->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$segment->getName();
            \$stats[\$status][\x27ids\x27][]   = \$segment->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$segment->getId(), \$element);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [LeadList::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (LeadList::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(LeadList::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => LeadList::class]);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        if (LeadList::ENTITY_NAME !== \$event->getEntityName() || empty(\$event->getEntityData())) {
            return;
        }

        // Check for custom object dependencies first
        foreach (\$event->getEntityData() as \$item) {
            if (!empty(\$item[\x27filters\x27])) {
                foreach (\$item[\x27filters\x27] as \$filter) {
                    if (isset(\$filter[\x27object\x27]) && \x27custom_object\x27 === \$filter[\x27object\x27]) {
                        \$plugins = \$this->pluginModel->getAllPluginsConfig();
                        if (!isset(\$plugins[\x27CustomObjectsBundle\x27])) {
                            \$event->setSummary(\x27errors\x27, [\x27messages\x27 => [\x27Segment filter uses Custom Objects but the plugin CustomObjectBundle is not installed.\x27]]);

                            return;
                        }
                    }
                }
            }
        }

        // Use the trait for standard duplication check
        \$this->performDuplicationCheck(
            \$event,
            LeadList::ENTITY_NAME,
            LeadList::class,
            \x27name\x27,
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
            \x27object\x27    => \x27segment\x27,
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
        return "@bundles/LeadBundle/EventListener/SegmentImportExportSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/SegmentImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SegmentImportExportSubscriber.php");
    }
}
