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

/* @bundles/FormBundle/EventListener/FormImportExportSubscriber.php */
class __TwigTemplate_8a85654c1062bda67dd55e8a47ed668d extends Template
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
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Model\\FormModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class FormImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private EntityManagerInterface \$entityManager,
        private FormModel \$formModel,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private EventDispatcherInterface \$dispatcher,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onFormExport\x27, 0],
            EntityImportEvent::class        => [\x27onFormImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onFormExport(EntityExportEvent \$event): void
    {
        if (Form::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$formId       = \$event->getEntityId();

        \$form = \$this->formModel->getEntity(\$formId);
        if (!\$form) {
            return;
        }

        \$formData = [
            \x27id\x27                   => \$formId,
            \x27name\x27                 => \$form->getName(),
            \x27is_published\x27         => \$form->isPublished(),
            \x27description\x27          => \$form->getDescription(),
            \x27alias\x27                => \$form->getAlias(),
            \x27lang\x27                 => \$form->getLanguage(),
            \x27cached_html\x27          => \$form->getCachedHtml(),
            \x27post_action\x27          => \$form->getPostAction(),
            \x27template\x27             => \$form->getTemplate(),
            \x27form_type\x27            => \$form->getFormType(), // @phpstan-ignore-line
            \x27render_style\x27         => \$form->getRenderStyle(),
            \x27post_action_property\x27 => \$form->getPostActionProperty(),
            \x27form_attr\x27            => \$form->getFormAttributes(),
            \x27uuid\x27                 => \$form->getUuid(),
        ];
        \$event->addEntity(Form::ENTITY_NAME, \$formData);
        \$this->logAction(\x27export\x27, \$formId, \$formData, \x27form\x27);

        \$data           = [];

        foreach (\$form->getFields() as \$field) {
            \$subEvent = new EntityExportEvent(Field::ENTITY_NAME, (int) \$field->getId());
            \$this->dispatcher->dispatch(\$subEvent);
            \$event->addDependencies(\$subEvent->getDependencies());
            \$this->mergeExportData(\$data, \$subEvent);

            \$event->addDependencyEntity(Form::ENTITY_NAME, [
                Form::ENTITY_NAME       => (int) \$formId,
                Field::ENTITY_NAME      => (int) \$field->getId(),
            ]);
        }

        foreach (\$form->getActions() as \$action) {
            \$subEvent = new EntityExportEvent(Action::ENTITY_NAME, (int) \$action->getId());
            \$this->dispatcher->dispatch(\$subEvent);
            \$event->addDependencies(\$subEvent->getDependencies());
            \$this->mergeExportData(\$data, \$subEvent);

            \$event->addDependencyEntity(Form::ENTITY_NAME, [
                Form::ENTITY_NAME       => (int) \$formId,
                Action::ENTITY_NAME     => (int) \$action->getId(),
            ]);
        }

        foreach (\$data as \$entityName => \$entities) {
            \$event->addEntities([\$entityName => \$entities]);
        }
    }

    public function onFormImport(EntityImportEvent \$event): void
    {
        if (Form::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$formData) {
            \$form  = \$this->entityManager->getRepository(Form::class)->findOneBy([\x27uuid\x27 => \$formData[\x27uuid\x27]]);
            \$isNew = !\$form;

            \$form ??= new Form();
            \$this->serializer->denormalize(
                \$formData,
                Form::class,
                null,
                [\x27object_to_populate\x27 => \$form]
            );
            \$this->formModel->saveEntity(\$form);

            \$event->addEntityIdMap((int) \$formData[\x27id\x27], \$form->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$form->getName();
            \$stats[\$status][\x27ids\x27][]   = \$form->getId();
            ++\$stats[\$status][\x27count\x27];
            \$this->logAction(\x27import\x27, \$form->getId(), \$formData, \x27form\x27);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Form::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Form::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(Form::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Form::class], \x27form\x27);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            Form::ENTITY_NAME,
            Form::class,
            \x27name\x27,
            \$this->entityManager
        );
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
        return "@bundles/FormBundle/EventListener/FormImportExportSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/FormImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/FormImportExportSubscriber.php");
    }
}
