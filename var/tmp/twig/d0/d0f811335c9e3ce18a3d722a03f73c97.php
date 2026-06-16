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

/* @bundles/DynamicContentBundle/EventListener/DynamicContentImportExportSubscriber.php */
class __TwigTemplate_825a13112243a4ba8c7be380bece64dc extends Template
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

namespace Mautic\\DynamicContentBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\DynamicContentBundle\\Model\\DynamicContentModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class DynamicContentImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private DynamicContentModel \$dynamicContentModel,
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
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
        if (DynamicContent::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$object = \$this->dynamicContentModel->getEntity(\$event->getEntityId());
        if (!\$object) {
            return;
        }

        \$data = [
            \x27id\x27                     => \$object->getId(),
            \x27translation_parent_id\x27  => \$object->getTranslationParent(),
            \x27variant_parent_id\x27      => \$object->getVariantParent(),
            \x27is_published\x27           => \$object->getIsPublished(),
            \x27name\x27                   => \$object->getName(),
            \x27description\x27            => \$object->getDescription(),
            \x27publish_up\x27             => \$object->getPublishUp(),
            \x27publish_down\x27           => \$object->getPublishDown(),
            \x27content\x27                => \$object->getContent(),
            \x27utm_tags\x27               => \$object->getUtmTags(),
            \x27lang\x27                   => \$object->getLanguage(),
            \x27variant_settings\x27       => \$object->getVariantSettings(),
            \x27variant_start_date\x27     => \$object->getVariantStartDate(),
            \x27filters\x27                => \$object->getFilters(),
            \x27is_campaign_based\x27      => \$object->getIsCampaignBased(),
            \x27slot_name\x27              => \$object->getSlotName(),
            \x27uuid\x27                   => \$object->getUuid(),
        ];
        \$event->addEntity(DynamicContent::ENTITY_NAME, \$data);

        \$this->logAction(\x27export\x27, \$object->getId(), \$data);
    }

    public function onImport(EntityImportEvent \$event): void
    {
        if (DynamicContent::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            \$object = \$this->entityManager->getRepository(DynamicContent::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27]]);
            \$isNew  = !\$object;

            \$object ??= new DynamicContent();
            \$this->serializer->denormalize(
                \$element,
                DynamicContent::class,
                null,
                [\x27object_to_populate\x27 => \$object]
            );

            \$this->dynamicContentModel->saveEntity(\$object);

            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$object->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$object->getName();
            \$stats[\$status][\x27ids\x27][]   = \$object->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$object->getId(), \$element);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [DynamicContent::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (DynamicContent::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(DynamicContent::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => DynamicContent::class]);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            DynamicContent::ENTITY_NAME,
            DynamicContent::class,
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
            \x27bundle\x27    => \x27dynamicContent\x27,
            \x27object\x27    => \x27dynamicContent\x27,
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
        return "@bundles/DynamicContentBundle/EventListener/DynamicContentImportExportSubscriber.php";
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
        return new Source("", "@bundles/DynamicContentBundle/EventListener/DynamicContentImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/EventListener/DynamicContentImportExportSubscriber.php");
    }
}
