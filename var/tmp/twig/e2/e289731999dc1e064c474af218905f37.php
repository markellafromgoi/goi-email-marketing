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

/* @bundles/IntegrationsBundle/Config/config.php */
class __TwigTemplate_32ac0cebbe506232ab52c5451dfaaff9 extends Template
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

return [
    \x27name\x27        => \x27Integrations\x27,
    \x27description\x27 => \x27Adds support for plugin integrations\x27,
    \x27author\x27      => \x27Mautic, Inc.\x27,
    \x27routes\x27      => [
        \x27main\x27 => [
            \x27mautic_integration_config\x27 => [
                \x27path\x27       => \x27/integration/{integration}/config\x27,
                \x27controller\x27 => \x27Mautic\\IntegrationsBundle\\Controller\\ConfigController::editAction\x27,
            ],
            \x27mautic_integration_config_field_pagination\x27 => [
                \x27path\x27       => \x27/integration/{integration}/config/{object}/{page}\x27,
                \x27controller\x27 => \x27Mautic\\IntegrationsBundle\\Controller\\FieldPaginationController::paginateAction\x27,
                \x27defaults\x27   => [
                    \x27page\x27 => 1,
                ],
            ],
            \x27mautic_integration_config_field_update\x27 => [
                \x27path\x27       => \x27/integration/{integration}/config/{object}/field/{field}\x27,
                \x27controller\x27 => \x27Mautic\\IntegrationsBundle\\Controller\\UpdateFieldController::updateAction\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_integration_public_callback\x27 => [
                \x27path\x27       => \x27/integration/{integration}/callback\x27,
                \x27controller\x27 => \x27Mautic\\IntegrationsBundle\\Controller\\AuthController::callbackAction\x27,
            ],
        ],
    ],
    \x27services\x27 => [
        \x27events\x27 => [
            \x27mautic.integrations.subscriber.controller\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\EventListener\\ControllerSubscriber::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper\x27,
                    \x27controller_resolver\x27,
                ],
            ],
        ],
        \x27helpers\x27 => [
            \x27mautic.integrations.helper.variable_expresser\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Sync\\VariableExpresser\\VariableExpresserHelper::class,
            ],
            \x27mautic.integrations.helper\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Helper\\IntegrationsHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.plugin.integrations.repository.integration\x27,
                    \x27mautic.integrations.service.encryption\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.integrations.helper.auth_integrations\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Helper\\AuthIntegrationsHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper\x27,
                ],
            ],
            \x27mautic.integrations.helper.sync_integrations\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Helper\\SyncIntegrationsHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper\x27,
                    \x27mautic.integrations.internal.object_provider\x27,
                ],
            ],
            \x27mautic.integrations.helper.config_integrations\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Helper\\ConfigIntegrationsHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper\x27,
                ],
            ],
            \x27mautic.integrations.helper.builder_integrations\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Helper\\BuilderIntegrationsHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper\x27,
                ],
            ],
            \x27mautic.integrations.helper.field_validator\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Helper\\FieldValidationHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.data_exchange.mautic.field_helper\x27,
                    \x27translator\x27,
                ],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.integrations.service.encryption\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Facade\\EncryptionService::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.encryption\x27,
                ],
            ],
            \x27mautic.integrations.internal.object_provider\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectProvider::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.helper.owner_provider\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper\\OwnerProvider::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27mautic.integrations.internal.object_provider\x27,
                ],
            ],
            \x27mautic.integrations.auth_provider.api_key\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Auth\\Provider\\ApiKey\\HttpFactory::class,
            ],
            \x27mautic.integrations.auth_provider.basic_auth\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Auth\\Provider\\BasicAuth\\HttpFactory::class,
            ],
            \x27mautic.integrations.auth_provider.oauth1atwolegged\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Auth\\Provider\\Oauth1aTwoLegged\\HttpFactory::class,
            ],
            \x27mautic.integrations.auth_provider.oauth2twolegged\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Auth\\Provider\\Oauth2TwoLegged\\HttpFactory::class,
            ],
            \x27mautic.integrations.auth_provider.oauth2threelegged\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Auth\\Provider\\Oauth2ThreeLegged\\HttpFactory::class,
            ],
            \x27mautic.integrations.auth_provider.token_persistence_factory\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Auth\\Support\\Oauth2\\Token\\TokenPersistenceFactory::class,
                \x27arguments\x27 => [\x27mautic.integrations.helper\x27],
            ],
            \x27mautic.integrations.token.parser\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Helper\\TokenParser::class,
            ],
        ],
        \x27sync\x27 => [
            \x27mautic.sync.logger\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Logger\\DebugLogger::class,
                \x27arguments\x27 => [
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.integrations.helper.sync_judge\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Sync\\SyncJudge\\SyncJudge::class,
            ],
            \x27mautic.integrations.sync.data_exchange.mautic.order_executioner\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Executioner\\OrderExecutioner::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper.sync_mapping\x27,
                    \x27event_dispatcher\x27,
                    \x27mautic.integrations.internal.object_provider\x27,
                    \x27mautic.integrations.internal.reference_resolver\x27,
                    \x27mautic.integrations.internal.field_validator\x27,
                ],
            ],
            \x27mautic.integrations.internal.field_validator\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Executioner\\FieldValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.field\x27,
                    \x27mautic.integrations.sync.notification.bulk_notification\x27,
                ],
            ],
            \x27mautic.integrations.internal.reference_resolver\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Executioner\\ReferenceResolver::class,
                \x27arguments\x27 => [
                    \x27doctrine.dbal.default_connection\x27,
                ],
            ],
            \x27mautic.integrations.sync.sync_process.value_helper\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncProcess\\Direction\\Helper\\ValueHelper::class,
                \x27arguments\x27 => [],
            ],
            \x27mautic.integrations.sync.data_exchange.mautic.field_builder\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ReportBuilder\\FieldBuilder::class,
                \x27arguments\x27 => [
                    \x27router\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.field_helper\x27,
                    \x27mautic.integrations.helper.contact_object\x27,
                ],
            ],
            \x27mautic.integrations.sync.data_exchange.mautic.full_object_report_builder\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ReportBuilder\\FullObjectReportBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.data_exchange.mautic.field_builder\x27,
                    \x27mautic.integrations.internal.object_provider\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.integrations.sync.data_exchange.mautic.partial_object_report_builder\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ReportBuilder\\PartialObjectReportBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.repository.field_change\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.field_helper\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.field_builder\x27,
                    \x27mautic.integrations.internal.object_provider\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.integrations.sync.data_exchange.mautic\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.repository.field_change\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.field_helper\x27,
                    \x27mautic.integrations.helper.sync_mapping\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.full_object_report_builder\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.partial_object_report_builder\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.order_executioner\x27,
                    \x27mautic.integrations.helper.sync_date\x27,
                ],
            ],
            \x27mautic.integrations.sync.integration_process.object_change_generator\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncProcess\\Direction\\Integration\\ObjectChangeGenerator::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.sync_process.value_helper\x27,
                ],
            ],
            \x27mautic.integrations.sync.integration_process\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncProcess\\Direction\\Integration\\IntegrationSyncProcess::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper.sync_date\x27,
                    \x27mautic.integrations.helper.sync_mapping\x27,
                    \x27mautic.integrations.sync.integration_process.object_change_generator\x27,
                ],
            ],
            \x27mautic.integrations.sync.internal_process.object_change_generator\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncProcess\\Direction\\Internal\\ObjectChangeGenerator::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper.sync_judge\x27,
                    \x27mautic.integrations.sync.sync_process.value_helper\x27,
                    \x27mautic.integrations.sync.data_exchange.mautic.field_helper\x27,
                    \x27mautic.integrations.sync.notification.bulk_notification\x27,
                ],
            ],
            \x27mautic.integrations.sync.internal_process\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncProcess\\Direction\\Internal\\MauticSyncProcess::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper.sync_date\x27,
                    \x27mautic.integrations.sync.internal_process.object_change_generator\x27,
                ],
            ],
            \x27mautic.integrations.sync.service\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\SyncService\\SyncService::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.data_exchange.mautic\x27,
                    \x27mautic.integrations.helper.sync_date\x27,
                    \x27mautic.integrations.helper.sync_mapping\x27,
                    \x27mautic.integrations.sync.helper.relations\x27,
                    \x27mautic.integrations.helper.sync_integrations\x27,
                    \x27event_dispatcher\x27,
                    \x27mautic.integrations.sync.notifier\x27,
                    \x27mautic.integrations.sync.integration_process\x27,
                    \x27mautic.integrations.sync.internal_process\x27,
                ],
                \x27methodCalls\x27 => [
                    \x27initiateDebugLogger\x27 => [\x27mautic.sync.logger\x27],
                ],
            ],
            \x27mautic.integrations.helper.sync_date\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Helper\\SyncDateHelper::class,
                \x27arguments\x27 => [
                    \x27doctrine.dbal.default_connection\x27,
                ],
            ],
            \x27mautic.integrations.sync.helper.relations\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Helper\\RelationsHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.helper.sync_mapping\x27,
                ],
            ],
            \x27mautic.integrations.sync.notifier\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Notifier::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.notification.handler_container\x27,
                    \x27mautic.integrations.helper.sync_integrations\x27,
                    \x27mautic.integrations.helper.config_integrations\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.writer\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Writer::class,
                \x27arguments\x27 => [
                    \x27mautic.core.model.notification\x27,
                    \x27mautic.core.model.auditlog\x27,
                    \x27doctrine.orm.entity_manager\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.handler_container\x27 => [
                \x27class\x27 => Mautic\\IntegrationsBundle\\Sync\\Notification\\Handler\\HandlerContainer::class,
            ],
            \x27mautic.integrations.sync.notification.handler_company\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Handler\\CompanyNotificationHandler::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.notification.writer\x27,
                    \x27mautic.integrations.sync.notification.helper_user_notification\x27,
                    \x27mautic.integrations.sync.notification.helper_company\x27,
                ],
                \x27tag\x27 => \x27mautic.sync.notification_handler\x27,
            ],
            \x27mautic.integrations.sync.notification.handler_contact\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Handler\\ContactNotificationHandler::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.notification.writer\x27,
                    \x27mautic.lead.repository.lead_event_log\x27,
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.integrations.sync.notification.helper_user_summary_notification\x27,
                ],
                \x27tag\x27 => \x27mautic.sync.notification_handler\x27,
            ],
            \x27mautic.integrations.sync.notification.helper_company\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper\\CompanyHelper::class,
                \x27arguments\x27 => [
                    \x27doctrine.dbal.default_connection\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.helper_user\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper\\UserHelper::class,
                \x27arguments\x27 => [
                    \x27doctrine.dbal.default_connection\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.helper_route\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper\\RouteHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.internal.object_provider\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.helper_user_notification\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper\\UserNotificationHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.notification.writer\x27,
                    \x27mautic.integrations.sync.notification.user_notification_builder\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.user_notification_builder\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper\\UserNotificationBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.notification.helper_user\x27,
                    \x27mautic.integrations.sync.notification.helper.owner_provider\x27,
                    \x27mautic.integrations.sync.notification.helper_route\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.bulk_notification\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\BulkNotification::class,
                \x27arguments\x27 => [
                    \x27mautic.core.service.bulk_notification\x27,
                    \x27mautic.integrations.sync.notification.user_notification_builder\x27,
                    \x27doctrine.orm.entity_manager\x27,
                ],
            ],
            \x27mautic.integrations.sync.notification.helper_user_summary_notification\x27 => [
                \x27class\x27     => Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper\\UserSummaryNotificationHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.integrations.sync.notification.writer\x27,
                    \x27mautic.integrations.sync.notification.helper_user\x27,
                    \x27mautic.integrations.sync.notification.helper.owner_provider\x27,
                    \x27mautic.integrations.sync.notification.helper_route\x27,
                    \x27translator\x27,
                ],
            ],
        ],
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/IntegrationsBundle/Config/config.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Config/config.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Config/config.php");
    }
}
