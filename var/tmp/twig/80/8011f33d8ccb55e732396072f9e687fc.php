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

/* @bundles/IntegrationsBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_6ec4dd888b32d99bb19e43530001c28d extends Template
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

namespace Mautic\\IntegrationsBundle\\EventListener;

use Mautic\\IntegrationsBundle\\Entity\\FieldChange;
use Mautic\\IntegrationsBundle\\Entity\\FieldChangeRepository;
use Mautic\\IntegrationsBundle\\Entity\\ObjectMappingRepository;
use Mautic\\IntegrationsBundle\\Event\\InternalCompanyEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalContactEvent;
use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Exception\\InvalidValueException;
use Mautic\\IntegrationsBundle\\Helper\\SyncIntegrationsHelper;
use Mautic\\IntegrationsBundle\\IntegrationEvents;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Object\\Contact;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange;
use Mautic\\IntegrationsBundle\\Sync\\VariableExpresser\\VariableExpresserHelperInterface;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Event as Events;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private FieldChangeRepository \$fieldChangeRepo,
        private ObjectMappingRepository \$objectMappingRepository,
        private VariableExpresserHelperInterface \$variableExpressor,
        private SyncIntegrationsHelper \$syncIntegrationsHelper,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LEAD_POST_SAVE      => [\x27onLeadPostSave\x27, 0],
            LeadEvents::LEAD_POST_DELETE    => [\x27onLeadPostDelete\x27, 255],
            LeadEvents::COMPANY_POST_SAVE   => [\x27onCompanyPostSave\x27, 0],
            LeadEvents::COMPANY_POST_DELETE => [\x27onCompanyPostDelete\x27, 255],
            LeadEvents::LEAD_COMPANY_CHANGE => [\x27onLeadCompanyChange\x27, 128],
        ];
    }

    /**
     * @throws IntegrationNotFoundException
     * @throws ObjectNotFoundException
     */
    public function onLeadPostSave(Events\\LeadEvent \$event): void
    {
        \$lead = \$event->getLead();
        if (\$lead->isAnonymous()) {
            // Do not track visitor changes
            return;
        }

        if (defined(\x27MAUTIC_INTEGRATION_SYNC_IN_PROGRESS\x27)) {
            // Don\x27t track changes just made by an active sync
            return;
        }

        if (!\$this->syncIntegrationsHelper->hasObjectSyncEnabled(Contact::NAME)) {
            // Only track if an integration is syncing with contacts
            return;
        }

        \$changes = \$lead->getChanges(true);

        if (!empty(\$changes[\x27owner\x27])) {
            // Force record of owner change if present in changelist
            \$changes[\x27fields\x27][\x27owner_id\x27] = \$changes[\x27owner\x27];
        }

        if (!empty(\$changes[\x27points\x27])) {
            // Add ability to update points custom field in target
            \$changes[\x27fields\x27][\x27points\x27] = \$changes[\x27points\x27];
        }

        if (isset(\$changes[\x27fields\x27])) {
            \$this->recordFieldChanges(\$changes[\x27fields\x27], \$lead->getId(), Lead::class, \$lead);
        }

        if (isset(\$changes[\x27dnc_channel_status\x27])) {
            \$dncChanges = [];
            foreach (\$changes[\x27dnc_channel_status\x27] as \$channel => \$change) {
                \$oldValue = \$change[\x27old_reason\x27] ?? \x27\x27;
                \$newValue = \$change[\x27reason\x27];

                \$dncChanges[\x27mautic_internal_dnc_\x27.\$channel] = [\$oldValue, \$newValue];
            }

            \$this->recordFieldChanges(\$dncChanges, \$lead->getId(), Lead::class, \$lead);
        }
    }

    public function onLeadPostDelete(Events\\LeadEvent \$event): void
    {
        if (\$event->getLead()->isAnonymous()) {
            return;
        }

        \$this->fieldChangeRepo->deleteEntitiesForObject((int) \$event->getLead()->deletedId, Lead::class);
        \$this->objectMappingRepository->deleteEntitiesForObject((int) \$event->getLead()->deletedId, MauticSyncDataExchange::OBJECT_CONTACT);
    }

    /**
     * @throws IntegrationNotFoundException
     * @throws ObjectNotFoundException
     */
    public function onCompanyPostSave(Events\\CompanyEvent \$event): void
    {
        if (defined(\x27MAUTIC_INTEGRATION_SYNC_IN_PROGRESS\x27)) {
            // Don\x27t track changes just made by an active sync
            return;
        }

        if (!\$this->syncIntegrationsHelper->hasObjectSyncEnabled(MauticSyncDataExchange::OBJECT_COMPANY)) {
            // Only track if an integration is syncing with companies
            return;
        }

        \$company = \$event->getCompany();
        \$changes = \$company->getChanges(true);

        if (!empty(\$changes[\x27owner\x27])) {
            // Force record of owner change if present in changelist
            \$changes[\x27fields\x27][\x27owner_id\x27] = \$changes[\x27owner\x27];
        }

        if (!isset(\$changes[\x27fields\x27])) {
            return;
        }

        \$this->recordFieldChanges(\$changes[\x27fields\x27], \$company->getId(), Company::class, \$company);
    }

    public function onCompanyPostDelete(Events\\CompanyEvent \$event): void
    {
        \$this->fieldChangeRepo->deleteEntitiesForObject((int) \$event->getCompany()->deletedId, Company::class);
        \$this->objectMappingRepository->deleteEntitiesForObject((int) \$event->getCompany()->deletedId, MauticSyncDataExchange::OBJECT_COMPANY);
    }

    public function onLeadCompanyChange(Events\\LeadChangeCompanyEvent \$event): void
    {
        \$lead = \$event->getLead();

        // This mechanism is not able to record multiple company changes.
        \$changes[\x27company\x27] = [
            0 => \x27\x27,
            1 => \$lead->getCompany(),
        ];

        \$this->recordFieldChanges(\$changes, \$lead->getId(), Lead::class, \$lead);
    }

    /**
     * @param int \$objectId
     *
     * @throws IntegrationNotFoundException
     */
    private function recordFieldChanges(array \$fieldChanges, \$objectId, string \$objectType, object \$object): void
    {
        \$toPersist     = [];
        \$changedFields = [];
        \$objectId      = (int) \$objectId;

        foreach (\$this->syncIntegrationsHelper->getEnabledIntegrations() as \$integrationName) {
            try {
                \$this->dispatchBeforeFieldChangesEvent(\$integrationName, \$object);
            } catch (InvalidValueException) {
                continue; // Do not record changes for object and integration that has an invalid value.
            }

            foreach (\$fieldChanges as \$key => [\$oldValue, \$newValue]) {
                \$valueDAO          = \$this->variableExpressor->encodeVariable(\$newValue);
                \$changedFields[]   = \$key;
                \$fieldChangeEntity = (new FieldChange())
                    ->setObjectType(\$objectType)
                    ->setObjectId(\$objectId)
                    ->setModifiedAt(new \\DateTime())
                    ->setColumnName(\$key)
                    ->setColumnType(\$valueDAO->getType())
                    ->setColumnValue(\$valueDAO->getValue())
                    ->setIntegration(\$integrationName);

                \$toPersist[] = \$fieldChangeEntity;
            }
        }

        \$this->fieldChangeRepo->deleteEntitiesForObjectByColumnName(\$objectId, \$objectType, \$changedFields);
        \$this->fieldChangeRepo->saveEntities(\$toPersist);
        \$this->fieldChangeRepo->detachEntities(\$toPersist);
    }

    /**
     * @throws InvalidValueException
     */
    private function dispatchBeforeFieldChangesEvent(string \$integrationName, object \$object): void
    {
        if (\$object instanceof Lead) {
            if (\$this->dispatcher->hasListeners(IntegrationEvents::INTEGRATION_BEFORE_CONTACT_FIELD_CHANGES)) {
                \$this->dispatcher->dispatch(
                    new InternalContactEvent(\$integrationName, \$object),
                    IntegrationEvents::INTEGRATION_BEFORE_CONTACT_FIELD_CHANGES
                );
            }

            return;
        }

        if (\$object instanceof Company) {
            if (\$this->dispatcher->hasListeners(IntegrationEvents::INTEGRATION_BEFORE_COMPANY_FIELD_CHANGES)) {
                \$this->dispatcher->dispatch(
                    new InternalCompanyEvent(\$integrationName, \$object),
                    IntegrationEvents::INTEGRATION_BEFORE_COMPANY_FIELD_CHANGES
                );
            }

            return;
        }

        throw new InvalidValueException(\x27An object type should be specified. None matches.\x27);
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
        return "@bundles/IntegrationsBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/IntegrationsBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/EventListener/LeadSubscriber.php");
    }
}
