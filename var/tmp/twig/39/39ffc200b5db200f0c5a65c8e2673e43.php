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

/* @bundles/NotificationBundle/Config/config.php */
class __TwigTemplate_d55e0e6ef4c99c6ce8088a341d692c3f extends Template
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

return [
    \x27services\x27 => [
        \x27events\x27 => [
            \x27mautic.notification.campaignbundle.subscriber\x27 => [
                \x27class\x27     => Mautic\\NotificationBundle\\EventListener\\CampaignSubscriber::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.integration\x27,
                    \x27mautic.notification.model.notification\x27,
                    \x27mautic.notification.api\x27,
                    \x27event_dispatcher\x27,
                    \x27mautic.lead.model.dnc\x27,
                    \x27translator\x27,
                ],
            ],
        ],
        \x27helpers\x27 => [
            \x27mautic.helper.notification\x27 => [
                \x27class\x27     => Mautic\\NotificationBundle\\Helper\\NotificationHelper::class,
                \x27alias\x27     => \x27notification_helper\x27,
                \x27arguments\x27 => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27twig.helper.assets\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.helper.integration\x27,
                    \x27router\x27,
                    \x27request_stack\x27,
                    \x27mautic.lead.model.dnc\x27,
                ],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.notification.api\x27 => [
                \x27class\x27     => Mautic\\NotificationBundle\\Api\\OneSignalApi::class,
                \x27arguments\x27 => [
                    \x27mautic.http.client\x27,
                    \x27mautic.page.model.trackable\x27,
                    \x27mautic.helper.integration\x27,
                ],
                \x27alias\x27 => \x27notification_api\x27,
            ],
        ],
        \x27integrations\x27 => [
            \x27mautic.integration.onesignal\x27 => [
                \x27class\x27     => Mautic\\NotificationBundle\\Integration\\OneSignalIntegration::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27mautic.helper.cache_storage\x27,
                    \x27doctrine.orm.entity_manager\x27,
                    \x27request_stack\x27,
                    \x27router\x27,
                    \x27translator\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.helper.encryption\x27,
                    \x27mautic.lead.model.lead\x27,
                    \x27mautic.lead.model.company\x27,
                    \x27mautic.helper.paths\x27,
                    \x27mautic.core.model.notification\x27,
                    \x27mautic.lead.model.field\x27,
                    \x27mautic.plugin.model.integration_entity\x27,
                    \x27mautic.lead.model.dnc\x27,
                    \x27mautic.lead.field.fields_with_unique_identifier\x27,
                ],
            ],
        ],
    ],
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_notification_index\x27 => [
                \x27path\x27       => \x27/notifications/{page}\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\NotificationController::indexAction\x27,
            ],
            \x27mautic_notification_action\x27 => [
                \x27path\x27       => \x27/notifications/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\NotificationController::executeAction\x27,
            ],
            \x27mautic_notification_contacts\x27 => [
                \x27path\x27       => \x27/notifications/view/{objectId}/contact/{page}\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\NotificationController::contactsAction\x27,
            ],
            \x27mautic_mobile_notification_index\x27 => [
                \x27path\x27       => \x27/mobile_notifications/{page}\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::indexAction\x27,
            ],
            \x27mautic_mobile_notification_action\x27 => [
                \x27path\x27       => \x27/mobile_notifications/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::executeAction\x27,
            ],
            \x27mautic_mobile_notification_contacts\x27 => [
                \x27path\x27       => \x27/mobile_notifications/view/{objectId}/contact/{page}\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::contactsAction\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_receive_notification\x27 => [
                \x27path\x27       => \x27/notification/receive\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\Api\\NotificationApiController::receiveAction\x27,
            ],
            \x27mautic_subscribe_notification\x27 => [
                \x27path\x27       => \x27/notification/subscribe\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\Api\\NotificationApiController::subscribeAction\x27,
            ],
            \x27mautic_notification_popup\x27 => [
                \x27path\x27       => \x27/notification\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\PopupController::indexAction\x27,
            ],

            // JS / Manifest URL\x27s
            \x27mautic_onesignal_worker\x27 => [
                \x27path\x27       => \x27/OneSignalSDKWorker.js\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\JsController::workerAction\x27,
            ],
            \x27mautic_onesignal_updater\x27 => [
                \x27path\x27       => \x27/OneSignalSDKUpdaterWorker.js\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\JsController::updaterAction\x27,
            ],
            \x27mautic_onesignal_manifest\x27 => [
                \x27path\x27       => \x27/manifest.json\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\JsController::manifestAction\x27,
            ],
            \x27mautic_app_notification\x27 => [
                \x27path\x27       => \x27/notification/appcallback\x27,
                \x27controller\x27 => \x27Mautic\\NotificationBundle\\Controller\\AppCallbackController::indexAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_notificationsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27notifications\x27,
                \x27path\x27            => \x27/notifications\x27,
                \x27controller\x27      => Mautic\\NotificationBundle\\Controller\\Api\\NotificationApiController::class,
            ],
        ],
    ],
    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.notification.notifications\x27 => [
                    \x27route\x27  => \x27mautic_notification_index\x27,
                    \x27access\x27 => [\x27notification:notifications:viewown\x27, \x27notification:notifications:viewother\x27],
                    \x27checks\x27 => [
                        \x27integration\x27 => [
                            \x27OneSignal\x27 => [
                                \x27enabled\x27 => true,
                            ],
                        ],
                    ],
                    \x27parent\x27   => \x27mautic.core.channels\x27,
                    \x27priority\x27 => 80,
                ],
                \x27mautic.notification.mobile_notifications\x27 => [
                    \x27route\x27  => \x27mautic_mobile_notification_index\x27,
                    \x27access\x27 => [\x27notification:mobile_notifications:viewown\x27, \x27notification:mobile_notifications:viewother\x27],
                    \x27checks\x27 => [
                        \x27integration\x27 => [
                            \x27OneSignal\x27 => [
                                \x27enabled\x27  => true,
                                \x27features\x27 => [
                                    \x27mobile\x27,
                                ],
                            ],
                        ],
                    ],
                    \x27parent\x27   => \x27mautic.core.channels\x27,
                    \x27priority\x27 => 65,
                ],
            ],
        ],
    ],
    // \x27categories\x27 => [
    //    \x27notification\x27 => null
    // ],
    \x27parameters\x27 => [
        \x27notification_enabled\x27                        => false,
        \x27notification_landing_page_enabled\x27           => true,
        \x27notification_tracking_page_enabled\x27          => false,
        \x27notification_app_id\x27                         => null,
        \x27notification_rest_api_key\x27                   => null,
        \x27notification_safari_web_id\x27                  => null,
        \x27gcm_sender_id\x27                               => \x27482941778795\x27,
        \x27notification_subdomain_name\x27                 => null,
        \x27welcomenotification_enabled\x27                 => true,
        \x27campaign_send_notification_to_author\x27        => true,
        \x27campaign_notification_email_addresses\x27       => null,
        \x27webhook_send_notification_to_author\x27         => true,
        \x27webhook_notification_email_addresses\x27        => null,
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
        return "@bundles/NotificationBundle/Config/config.php";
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
        return new Source("", "@bundles/NotificationBundle/Config/config.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Config/config.php");
    }
}
