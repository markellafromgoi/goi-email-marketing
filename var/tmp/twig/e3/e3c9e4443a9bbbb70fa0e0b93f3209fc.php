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

/* @bundles/PointBundle/EventListener/GroupImportExportSubscriber.php */
class __TwigTemplate_66f295b708c10694440ef1f6a58b6b5a extends Template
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

namespace Mautic\\PointBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\PointBundle\\Entity\\Group;
use Mautic\\PointBundle\\Model\\PointGroupModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class GroupImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private PointGroupModel \$pointGroupModel,
        private EntityManagerInterface \$entityManager,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onPointGroupExport\x27, 0],
            EntityImportEvent::class        => [\x27onPointGroupImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onPointGroupExport(EntityExportEvent \$event): void
    {
        if (Group::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$pointGroupId = \$event->getEntityId();
        \$pointGroup   = \$this->pointGroupModel->getEntity(\$pointGroupId);
        if (!\$pointGroup) {
            return;
        }

        \$pointGroupData = [
            \x27id\x27          => \$pointGroup->getId(),
            \x27name\x27        => \$pointGroup->getName(),
            \x27description\x27 => \$pointGroup->getDescription(),
            \x27is_published\x27=> \$pointGroup->isPublished(),
            \x27uuid\x27        => \$pointGroup->getUuid(),
        ];

        \$event->addEntity(Group::ENTITY_NAME, \$pointGroupData);
        \$this->logAction(\x27export\x27, \$pointGroup->getId(), \$pointGroupData);
    }

    public function onPointGroupImport(EntityImportEvent \$event): void
    {
        if (Group::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            \$group = \$this->entityManager->getRepository(Group::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27]]);
            \$isNew = !\$group;

            \$group ??= new Group();
            \$this->serializer->denormalize(
                \$element,
                Group::class,
                null,
                [\x27object_to_populate\x27 => \$group]
            );
            \$this->pointGroupModel->saveEntity(\$group);

            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$group->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$group->getName();
            \$stats[\$status][\x27ids\x27][]   = \$group->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$group->getId(), \$element);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Group::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Group::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(Group::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Group::class]);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            Group::ENTITY_NAME,
            Group::class,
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
            \x27bundle\x27    => \x27point\x27,
            \x27object\x27    => \x27pointGroup\x27,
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
        return "@bundles/PointBundle/EventListener/GroupImportExportSubscriber.php";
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
        return new Source("", "@bundles/PointBundle/EventListener/GroupImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/PointBundle/EventListener/GroupImportExportSubscriber.php");
    }
}
