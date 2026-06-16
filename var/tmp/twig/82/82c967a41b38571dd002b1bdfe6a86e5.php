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

/* @bundles/EmailBundle/EventListener/EmailImportExportSubscriber.php */
class __TwigTemplate_909abbdf9449f2cdf271d23540f55e06 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\EventListener\\ImportExportTrait;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\PageBundle\\Entity\\Page;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface;

final class EmailImportExportSubscriber implements EventSubscriberInterface
{
    use ImportExportTrait;

    public function __construct(
        private EmailModel \$emailModel,
        private EntityManagerInterface \$entityManager,
        private EventDispatcherInterface \$dispatcher,
        private AuditLogModel \$auditLogModel,
        private IpLookupHelper \$ipLookupHelper,
        private DenormalizerInterface \$serializer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EntityExportEvent::class        => [\x27onEmailExport\x27, 0],
            EntityImportEvent::class        => [\x27onEmailImport\x27, 0],
            EntityImportUndoEvent::class    => [\x27onUndoImport\x27, 0],
            EntityImportAnalyzeEvent::class => [\x27onDuplicationCheck\x27, 0],
        ];
    }

    public function onEmailExport(EntityExportEvent \$event): void
    {
        if (Email::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$emailId = \$event->getEntityId();
        \$email   = \$this->emailModel->getEntity(\$emailId);
        if (!\$email) {
            return;
        }

        \$emailData = [
            \x27id\x27                   => \$email->getId(),
            \x27translation_parent_id\x27=> \$email->getTranslationParent()?->getId(),
            \x27variant_parent_id\x27    => \$email->getVariantParent()?->getId(),
            \x27unsubscribeform_id\x27   => \$email->getUnsubscribeForm()?->getId(),
            \x27preference_center_id\x27 => \$email->getPreferenceCenter()?->getId(),
            \x27is_published\x27         => \$email->getIsPublished(),
            \x27name\x27                 => \$email->getName(),
            \x27description\x27          => \$email->getDescription(),
            \x27subject\x27              => \$email->getSubject(),
            \x27preheader_text\x27       => \$email->getPreheaderText(),
            \x27from_name\x27            => \$email->getFromName(),
            \x27use_owner_as_mailer\x27  => \$email->getUseOwnerAsMailer(),
            \x27template\x27             => \$email->getTemplate(),
            \x27content\x27              => \$email->getContent(),
            \x27utm_tags\x27             => \$email->getUtmTags(),
            \x27plain_text\x27           => \$email->getPlainText(),
            \x27custom_html\x27          => \$email->getCustomHtml(),
            \x27email_type\x27           => \$email->getEmailType(),
            \x27publish_up\x27           => \$email->getPublishUp()?->format(DATE_ATOM),
            \x27publish_down\x27         => \$email->getPublishDown()?->format(DATE_ATOM),
            \x27revision\x27             => \$email->getRevision(),
            \x27lang\x27                 => \$email->getLanguage(),
            \x27variant_settings\x27     => \$email->getVariantSettings(),
            \x27variant_start_date\x27   => \$email->getVariantStartDate()?->format(DATE_ATOM),
            \x27dynamic_content\x27      => \$email->getDynamicContent(),
            \x27headers\x27              => \$email->getHeaders(),
            \x27public_preview\x27       => \$email->getPublicPreview(),
            \x27uuid\x27                 => \$email->getUuid(),
        ];

        \$event->addEntity(Email::ENTITY_NAME, \$emailData);
        \$this->logAction(\x27export\x27, \$emailId, \$emailData);

        \$assets = \$email->getAssetAttachments();
        foreach (\$assets as \$asset) {
            \$subEvent = new EntityExportEvent(Asset::ENTITY_NAME, (int) \$asset->getId());
            \$this->dispatcher->dispatch(\$subEvent);
            \$event->addEntities(\$subEvent->getEntities());
            \$event->addDependencyEntity(Email::ENTITY_NAME, [
                Email::ENTITY_NAME  => (int) \$emailId,
                Asset::ENTITY_NAME  => (int) \$asset->getId(),
            ]);
        }

        \$form = \$email->getUnsubscribeForm();
        if (\$form) {
            \$subEvent = new EntityExportEvent(Form::ENTITY_NAME, (int) \$form->getId());
            \$this->dispatcher->dispatch(\$subEvent);
            \$event->addEntities(\$subEvent->getEntities());
            \$event->addDependencyEntity(Email::ENTITY_NAME, [
                Email::ENTITY_NAME => (int) \$emailId,
                Form::ENTITY_NAME  => (int) \$form->getId(),
            ]);
        }
        \$page = \$email->getPreferenceCenter();
        if (\$page) {
            \$subEvent = new EntityExportEvent(Page::ENTITY_NAME, (int) \$page->getId());
            \$this->dispatcher->dispatch(\$subEvent);
            \$event->addEntities(\$subEvent->getEntities());
            \$event->addDependencyEntity(Email::ENTITY_NAME, [
                Email::ENTITY_NAME => (int) \$emailId,
                Page::ENTITY_NAME  => (int) \$page->getId(),
            ]);
        }
    }

    public function onEmailImport(EntityImportEvent \$event): void
    {
        if (Email::ENTITY_NAME !== \$event->getEntityName() || !\$event->getEntityData()) {
            return;
        }

        \$stats = [
            EntityImportEvent::NEW    => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27ids\x27 => [], \x27count\x27 => 0],
        ];

        foreach (\$event->getEntityData() as \$element) {
            \$email = \$this->entityManager->getRepository(Email::class)->findOneBy([\x27uuid\x27 => \$element[\x27uuid\x27]]);
            \$isNew = !\$email;

            \$email ??= new Email();
            \$unsubscribeForm = !empty(\$element[\x27unsubscribeform_id\x27])
                ? \$this->entityManager->getRepository(Form::class)->find(\$element[\x27unsubscribeform_id\x27])
                : null;

            \$preferenceCenter = !empty(\$element[\x27preference_center_id\x27])
                ? \$this->entityManager->getRepository(Page::class)->find(\$element[\x27preference_center_id\x27])
                : null;

            \$email->setUnsubscribeForm(\$unsubscribeForm);
            \$email->setPreferenceCenter(\$preferenceCenter);

            \$this->serializer->denormalize(
                \$element,
                Email::class,
                null,
                [\x27object_to_populate\x27 => \$email]
            );
            \$this->emailModel->saveEntity(\$email);

            \$event->addEntityIdMap((int) \$element[\x27id\x27], \$email->getId());

            \$status                    = \$isNew ? EntityImportEvent::NEW : EntityImportEvent::UPDATE;
            \$stats[\$status][\x27names\x27][] = \$email->getName();
            \$stats[\$status][\x27ids\x27][]   = \$email->getId();
            ++\$stats[\$status][\x27count\x27];

            \$this->logAction(\x27import\x27, \$email->getId(), \$element);
        }

        foreach (\$stats as \$status => \$info) {
            if (\$info[\x27count\x27] > 0) {
                \$event->setStatus(\$status, [Email::ENTITY_NAME => \$info]);
            }
        }
    }

    public function onUndoImport(EntityImportUndoEvent \$event): void
    {
        if (Email::ENTITY_NAME !== \$event->getEntityName()) {
            return;
        }

        \$summary  = \$event->getSummary();

        if (!isset(\$summary[\x27ids\x27]) || empty(\$summary[\x27ids\x27])) {
            return;
        }
        foreach (\$summary[\x27ids\x27] as \$id) {
            \$entity = \$this->entityManager->getRepository(Email::class)->find(\$id);

            if (\$entity) {
                \$this->entityManager->remove(\$entity);
                \$this->logAction(\x27undo_import\x27, \$id, [\x27deletedEntity\x27 => Email::class]);
            }
        }

        \$this->entityManager->flush();
    }

    public function onDuplicationCheck(EntityImportAnalyzeEvent \$event): void
    {
        \$this->performDuplicationCheck(
            \$event,
            Email::ENTITY_NAME,
            Email::class,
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
            \x27bundle\x27    => \x27email\x27,
            \x27object\x27    => \x27email\x27,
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
        return "@bundles/EmailBundle/EventListener/EmailImportExportSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/EmailImportExportSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/EmailImportExportSubscriber.php");
    }
}
