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

/* @bundles/AssetBundle/EventListener/AssetImportExportSubscriber.php */
class __TwigTemplate_41a6efcf922b3287f84298109671dfe1 extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class AssetImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private AssetModel \$assetModel,
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onAssetExport\x27, 0],
            EntityImportEvent::class        => [\x27onAssetImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onAssetExport(EntityExportEvent \$event): void
    {
        if (Asset::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$assetId = \$event->getEntityId();
        \$asset   = \$this->assetModel->getEntity(\$assetId);
        if (!\$asset) {
            return;
        }

        \$assetData = [
            \x27id\x27                     => \$asset->getId(),
            \x27is_published\x27           => \$asset->isPublished(),
            \x27title\x27                  => \$asset->getTitle(),
            \x27description\x27            => \$asset->getDescription(),
            \x27alias\x27                  => \$asset->getAlias(),
            \x27storage_location\x27       => \$asset->getStorageLocation(),
            \x27path\x27                   => \$asset->getPath(),
            \x27remote_path\x27            => \$asset->getRemotePath(),
            \x27original_file_name\x27     => \$asset->getOriginalFileName(),
            \x27lang\x27                   => \$asset->getLanguage(),
            \x27publish_up\x27             => \$asset->getPublishUp() ? \$asset->getPublishUp()->format(DATE_ATOM) : null,
            \x27publish_down\x27           => \$asset->getPublishDown() ? \$asset->getPublishDown()->format(DATE_ATOM) : null,
            \x27extension\x27              => \$asset->getExtension(),
            \x27mime\x27                   => \$asset->getMime(),
            \x27size\x27                   => (int) \$asset->getSize(),
            \x27disallow\x27               => \$asset->getDisallow(),
            \x27uuid\x27                   => \$asset->getUuid(),
        ];

        \$event->addEntity(Asset::ENTITY_NAME, \$assetData);
        \$log = [
            \x27bundle\x27    => \x27asset\x27,
            \x27object\x27    => \x27asset\x27,
            \x27objectId\x27  => \$asset->getId(),
            \x27action\x27    => \x27export\x27,
            \x27details\x27   => \$assetData,
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    public function onAssetImport(EntityImportEvent \$event): void
    {
        if (Asset::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            \$object = \$this->entityManager->getRepository(Asset::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27]]);
            \$isNew  = !\$object;

            \$object ??= new Asset();
            if (isset(\$element[\x27size\x27])) {
                \$element[\x27size\x27] = (int) \$element[\x27size\x27];
            }
            \$this->serializer->denormalize(
                \$element,
                Asset::class,
                null,
                [\x27object_to_populate\x27 => \$object]
            );
            \$this->assetModel->saveEntity(\$object);

            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$object->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$object->getTitle();
            \$stats[\$status][\x27ids\x27][]   = \$object->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$object->getId(), \$element);
        }
        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Asset::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Asset::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(Asset::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Asset::class]);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            Asset::ENTITY_NAME,
            Asset::class,
            \x27title\x27,
            \$this->entityManager
        );
    }

    /**
     * @param array<string, mixed> \$details
     */
    private function logAction(string \$action, int \$objectId, array \$details): void
    {
        \$this->auditLogModel->writeToLog([
            \x27bundle\x27    => \x27asset\x27,
            \x27object\x27    => \x27asset\x27,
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
        return "@bundles/AssetBundle/EventListener/AssetImportExportSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/AssetImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/AssetImportExportSubscriber.php");
    }
}
