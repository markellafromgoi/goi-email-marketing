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

/* @bundles/IntegrationsBundle/IntegrationEvents.php */
class __TwigTemplate_3e568a4fe7e4620703917b3185ad459d extends Template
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

namespace Mautic\\IntegrationsBundle;

final class IntegrationEvents
{
    /**
     * The mautic.integration.sync_post_execute_integration event is dispatched after a sync is executed.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\SyncEvent object.
     *
     * @var string
     */
    public const INTEGRATION_POST_EXECUTE = \x27mautic.integration.sync_post_execute_integration\x27;

    /**
     * The mautic.integration.config_form_loaded event is dispatched when config page for integration is loaded.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\FormLoadEvent object.
     *
     * @var string
     */
    public const INTEGRATION_CONFIG_FORM_LOAD = \x27mautic.integration.config_form_loaded\x27;

    /**
     * The mautic.integration.config_before_save event is dispatched prior to an integration\x27s configuration is saved.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\ConfigSaveEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_CONFIG_BEFORE_SAVE = \x27mautic.integration.config_before_save\x27;

    /**
     * The mautic.integration.config_after_save event is dispatched after an integration\x27s configuration is saved.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\ConfigSaveEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_CONFIG_AFTER_SAVE = \x27mautic.integration.config_after_save\x27;

    /**
     * The mautic.integration.config_before_save event is dispatched prior to an integration\x27s configuration is saved.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\ConfigAuthUrlEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_CONFIG_ON_GENERATE_AUTH_URL = \x27mautic.integration.INTEGRATION_CONFIG_ON_GENERATE_AUTH_URL\x27;

    /**
     * The mautic.integration.keys_before_encryption event is dispatched prior to encrypting keys to be stored into the database.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\KeysEncryptionEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_KEYS_BEFORE_ENCRYPTION = \x27mautic.integration.keys_before_encryption\x27;

    /**
     * The mautic.integration.keys_after_decryption event is dispatched after fetching and decrypting keys from the database.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\KeysDecryptionEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_KEYS_AFTER_DECRYPTION = \x27mautic.integration.keys_after_decryption\x27;

    /**
     * The mautic.integration.mautic_sync_field_load event is dispatched when Mautic sync fields are build.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\MauticSyncFieldsLoadEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_MAUTIC_SYNC_FIELDS_LOAD = \x27mautic.integration.mautic_sync_field_load\x27;

    /**
     * The mautic.integration.INTEGRATION_COLLECT_INTERNAL_OBJECTS event is dispatched when a list of Mautic internal objects is build.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalObjectEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_COLLECT_INTERNAL_OBJECTS = \x27mautic.integration.INTEGRATION_COLLECT_INTERNAL_OBJECTS\x27;

    /**
     * The mautic.integration.INTEGRATION_CREATE_INTERNAL_OBJECTS event is dispatched when a list of Mautic internal objects should be created.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalObjectCreateEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_CREATE_INTERNAL_OBJECTS = \x27mautic.integration.INTEGRATION_CREATE_INTERNAL_OBJECTS\x27;

    /**
     * The mautic.integration.INTEGRATION_UPDATE_INTERNAL_OBJECTS event is dispatched when a list of Mautic internal objects should be updated.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalObjectUpdateEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_UPDATE_INTERNAL_OBJECTS = \x27mautic.integration.INTEGRATION_UPDATE_INTERNAL_OBJECTS\x27;

    /**
     * The mautic.integration.INTEGRATION_FIND_INTERNAL_RECORDS event is dispatched when a list of Mautic internal object records by ID is requested.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalObjectFindEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_FIND_INTERNAL_RECORDS = \x27mautic.integration.INTEGRATION_FIND_INTERNAL_RECORDS\x27;

    /**
     * The mautic.integration.INTEGRATION_FIND_OWNER_IDS event is dispatched when a list of Mautic internal owner IDs by internal object ID is requested.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalObjectFindEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_FIND_OWNER_IDS = \x27mautic.integration.INTEGRATION_FIND_OWNER_IDS\x27;

    /**
     * The mautic.integration.INTEGRATION_BUILD_INTERNAL_OBJECT_ROUTE event is dispatched when a Mautic internal object route is requested.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalObjectOwnerEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_BUILD_INTERNAL_OBJECT_ROUTE = \x27mautic.integration.INTEGRATION_BUILD_INTERNAL_OBJECT_ROUTE\x27;

    /**
     * This event is dispatched when a tokens are being built to represent links to mapped integration objects.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\MappedIntegrationObjectTokenEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_OBJECT_TOKEN_EVENT = \x27mautic.integration.INTEGRATION_OBJECT_TOKEN_EVENT\x27;

    /**
     * This event is dispatched when a Mautic contact field changes are about to be stored to the sync_object_field_change_report table.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalContactEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_BEFORE_CONTACT_FIELD_CHANGES = \x27mautic.integration.INTEGRATION_BEFORE_CONTACT_FIELD_CHANGES\x27;

    /**
     * This event is dispatched when a Mautic company field changes are about to be stored to the sync_object_field_change_report table.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalCompanyEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_BEFORE_COMPANY_FIELD_CHANGES = \x27mautic.integration.INTEGRATION_BEFORE_COMPANY_FIELD_CHANGES\x27;

    /**
     * The mautic.integration.INTEGRATION_FIND_INTERNAL_RECORD event is dispatched when a list of Mautic internal object record by ID is requested.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalObjectFindByIdEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_FIND_INTERNAL_RECORD = \x27mautic.integration.INTEGRATION_FIND_INTERNAL_RECORD\x27;

    /**
     * This event is dispatched when a Mautic contact field changes are about to be used in full object report builder.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalContactEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_BEFORE_FULL_CONTACT_REPORT_BUILD = \x27mautic.integration.INTEGRATION_BEFORE_FULL_CONTACT_REPORT_BUILD\x27;

    /**
     * This event is dispatched when a Mautic company field changes are about to be used in full object report builder.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\InternalCompanyEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_BEFORE_FULL_COMPANY_REPORT_BUILD = \x27mautic.integration.INTEGRATION_BEFORE_FULL_COMPANY_REPORT_BUILD\x27;

    /**
     * This event is dispatched when a batch of objects have synced from an integration to Mautic after the sync engine has processed everything
     * so that listeners can then act on mappings stored in the sync_object_mapping table.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\CompletedSyncIterationEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_BATCH_SYNC_COMPLETED_INTEGRATION_TO_MAUTIC = \x27mautic.integration.INTEGRATION_BATCH_SYNC_COMPLETED_INTEGRATION_TO_MAUTIC\x27;

    /**
     * This event is dispatched when a batch of objects have synced from Mautic to the integration after the sync engine has processed everything
     * so that listeners can then act on mappings stored in the sync_object_mapping table.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\CompletedSyncIterationEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_BATCH_SYNC_COMPLETED_MAUTIC_TO_INTEGRATION = \x27mautic.integration.INTEGRATION_BATCH_SYNC_COMPLETED_MAUTIC_TO_INTEGRATION\x27;

    /**
     * This event is dispatched when api keys is updated/inserted.
     *
     * The event listener receives a Mautic\\IntegrationsBundle\\Event\\KeysSaveEvent instance.
     *
     * @var string
     */
    public const INTEGRATION_API_KEYS_BEFORE_SAVE = \x27mautic.integration.INTEGRATION_API_KEYS_BEFORE_SAVE\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/IntegrationsBundle/IntegrationEvents.php";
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
        return new Source("", "@bundles/IntegrationsBundle/IntegrationEvents.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/IntegrationEvents.php");
    }
}
