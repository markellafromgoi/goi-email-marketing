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

/* @bundles/PageBundle/EventListener/PageImportExportSubscriber.php */
class __TwigTemplate_1ad25528c0638b6c83968028bf683909 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class PageImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private PageModel \$pageModel,
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onPageExport\x27, 0],
            EntityImportEvent::class        => [\x27onPageImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onPageExport(EntityExportEvent \$event): void
    {
        if (Page::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$pageId = \$event->getEntityId();
        \$page   = \$this->pageModel->getEntity(\$pageId);
        if (!\$page) {
            return;
        }

        \$pageData = [
            \x27id\x27                   => \$page->getId(),
            \x27is_published\x27         => \$page->isPublished(),
            \x27title\x27                => \$page->getTitle(),
            \x27alias\x27                => \$page->getAlias(),
            \x27template\x27             => \$page->getTemplate(),
            \x27custom_html\x27          => \$page->getCustomHtml(),
            \x27content\x27              => \$page->getContent(),
            \x27publish_up\x27           => \$page->getPublishUp() ? \$page->getPublishUp()->format(DATE_ATOM) : null,
            \x27publish_down\x27         => \$page->getPublishDown() ? \$page->getPublishDown()->format(DATE_ATOM) : null,
            \x27hits\x27                 => \$page->getHits(),
            \x27unique_hits\x27          => \$page->getUniqueHits(),
            \x27variant_hits\x27         => \$page->getVariantHits(),
            \x27revision\x27             => \$page->getRevision(),
            \x27meta_description\x27     => \$page->getMetaDescription(),
            \x27head_script\x27          => \$page->getHeadScript(),
            \x27footer_script\x27        => \$page->getFooterScript(),
            \x27redirect_type\x27        => \$page->getRedirectType(),
            \x27redirect_url\x27         => \$page->getRedirectUrl(),
            \x27is_preference_center\x27 => \$page->getIsPreferenceCenter(),
            \x27no_index\x27             => \$page->getNoIndex(),
            \x27lang\x27                 => \$page->getLanguage(),
            \x27variant_settings\x27     => \$page->getVariantSettings(),
            \x27uuid\x27                 => \$page->getUuid(),
        ];

        \$event->addEntity(Page::ENTITY_NAME, \$pageData);
        \$this->logAction(\x27export\x27, \$page->getId(), \$pageData);
    }

    public function onPageImport(EntityImportEvent \$event): void
    {
        if (Page::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            \$object = \$this->entityManager->getRepository(Page::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27]]);
            \$isNew  = !\$object;

            \$object ??= new Page();
            \$this->serializer->denormalize(
                \$element,
                Page::class,
                null,
                [\x27object_to_populate\x27 => \$object]
            );
            \$this->pageModel->saveEntity(\$object);

            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$object->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$object->getTitle();
            \$stats[\$status][\x27ids\x27][]   = \$object->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$object->getId(), \$element);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Page::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Page::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(Page::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Page::class]);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            Page::ENTITY_NAME,
            Page::class,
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
            \x27bundle\x27    => \x27page\x27,
            \x27object\x27    => \x27page\x27,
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
        return "@bundles/PageBundle/EventListener/PageImportExportSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/PageImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/PageImportExportSubscriber.php");
    }
}
