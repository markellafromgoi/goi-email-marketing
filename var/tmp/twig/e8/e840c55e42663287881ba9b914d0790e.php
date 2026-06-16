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

/* @bundles/FormBundle/EventListener/ActionImportExportSubscriber.php */
class __TwigTemplate_bbf80ba4c6176d15e77f2ca99515a41b extends Template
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
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UuidHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Model\\ActionModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class ActionImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private EntityManagerInterface \$entityManager,
        private ActionModel \$actionModel,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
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
        if (Action::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$actionId = \$event->getEntityId();
        \$action   = \$this->actionModel->getEntity(\$actionId);

        if (!\$action instanceof Action) {
            return;
        }

        \$actionData = [
            \x27id\x27           => \$action->getId(),
            \x27uuid\x27         => \$action->getUuid(),
            \x27name\x27         => \$action->getName(),
            \x27description\x27  => \$action->getDescription(),
            \x27type\x27         => \$action->getType(),
            \x27action_order\x27 => \$action->getOrder(),
            \x27properties\x27   => \$action->getProperties(),
            \x27form\x27         => \$action->getForm()->getId(),
        ];

        \$event->addEntity(Action::ENTITY_NAME, \$actionData);
        \$this->logAction(\x27export\x27, \$actionId, \$actionData, \x27formAction\x27);

        \$data = [];

        if (
            isset(\$actionData[\x27properties\x27][\x27asset\x27])
            && !empty(\$actionData[\x27properties\x27][\x27asset\x27])
        ) {
            \$assetId  = (int) \$actionData[\x27properties\x27][\x27asset\x27];
            \$subEvent = new EntityExportEvent(Asset::ENTITY_NAME, \$assetId);
            \$this->dispatcher->dispatch(\$subEvent);
            \$this->mergeExportData(\$data, \$subEvent);

            \$event->addDependencyEntity(Action::ENTITY_NAME, [
                Action::ENTITY_NAME => \$actionId,
                Asset::ENTITY_NAME  => \$assetId,
            ]);
        }
        foreach (\$data as \$entityName => \$entities) {
            \$event->addEntities([\$entityName => \$entities]);
        }
    }

    public function onImport(EntityImportEvent \$event): void
    {
        if (Action::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$actionData) {
            \$action = \$this->entityManager->getRepository(Action::class)->findOneBy([\x27uuid\x27 => \$actionData[\x27uuid\x27]]);
            \$isNew  = !\$action;
            \$action ??= new Action();

            if (!empty(\$actionData[\x27form\x27])) {
                \$form = \$this->entityManager->getRepository(Form::class)->find(\$actionData[\x27form\x27]);
                if (\$form instanceof Form) {
                    \$action->setForm(\$form);
                    unset(\$actionData[\x27form\x27]);
                }
            }

            if (isset(\$actionData[\x27properties\x27]) && is_string(\$actionData[\x27properties\x27])) {
                \$decoded                  = json_decode(\$actionData[\x27properties\x27], true);
                \$actionData[\x27properties\x27] = is_array(\$decoded) ? \$decoded : [];
            }

            \$this->serializer->denormalize(
                \$actionData,
                Action::class,
                null,
                [\x27object_to_populate\x27 => \$action]
            );

            \$this->actionModel->saveEntity(\$action);
            \$event->addEntityIdMap((int) \$actionData[\x27id\x27], \$action->getId());

            \$status                      = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][]   = \$action->getName();
            \$stats[\$status][\x27ids\x27][]     = \$action->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$action->getId(), \$actionData, \x27formAction\x27);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Action::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Action::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }

        foreach (\$summary[\x27ids\x27] as \$id) {
            \$action = \$this->entityManager->getRepository(Action::class)->find(\$id);
            if (\$action) {
                \$this->entityManager->remove(\$action);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Action::class], \x27formAction\x27);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        if (Action::ENTITY_NAME !== \$event->getEntityName() || empty(\$event->getEntityData())) {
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

            \$existing = \$this->entityManager->getRepository(Action::class)->findOneBy([\x27uuid\x27 => \$item[\x27uuid\x27]]);
            if (\$existing) {
                \$summary[EntityImportEvent::UPDATE][\x27names\x27][] = \$existing->getName();
                \$summary[EntityImportEvent::UPDATE][\x27uuids\x27][] = \$existing->getUuid();
            } else {
                \$summary[EntityImportEvent::NEW][\x27names\x27][] = \$item[\x27name\x27] ?? \x27Unnamed action\x27;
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
                \$event->setSummary(\$type, [Action::ENTITY_NAME => \$data]);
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
        return "@bundles/FormBundle/EventListener/ActionImportExportSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/ActionImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/ActionImportExportSubscriber.php");
    }
}
