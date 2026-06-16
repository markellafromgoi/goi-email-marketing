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

/* @bundles/WebhookBundle/Config/config.php */
class __TwigTemplate_9bb27c497193325353f808f19d7ecfbc extends Template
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
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_webhook_index\x27 => [
                \x27path\x27       => \x27/webhooks/{page}\x27,
                \x27controller\x27 => \x27Mautic\\WebhookBundle\\Controller\\WebhookController::indexAction\x27,
            ],
            \x27mautic_webhook_action\x27 => [
                \x27path\x27       => \x27/webhooks/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\WebhookBundle\\Controller\\WebhookController::executeAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_webhookstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27hooks\x27,
                \x27path\x27            => \x27/hooks\x27,
                \x27controller\x27      => Mautic\\WebhookBundle\\Controller\\Api\\WebhookApiController::class,
            ],
            \x27mautic_api_webhookevents\x27 => [
                \x27path\x27       => \x27/hooks/triggers\x27,
                \x27controller\x27 => \x27Mautic\\WebhookBundle\\Controller\\Api\\WebhookApiController::getTriggersAction\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27admin\x27 => [
            \x27items\x27 => [
                \x27mautic.webhook.webhooks\x27 => [
                    \x27id\x27        => \x27mautic_webhook_root\x27,
                    \x27access\x27    => [\x27webhook:webhooks:viewown\x27, \x27webhook:webhooks:viewother\x27],
                    \x27route\x27     => \x27mautic_webhook_index\x27,
                    \x27parent\x27    => \x27mautic.core.integrations\x27,
                    \x27iconClass\x27 => \x27ri-webhook-fill\x27,
                ],
            ],
        ],
    ],

    \x27services\x27 => [
        \x27others\x27 => [
            \x27mautic.webhook.campaign.helper\x27 => [
                \x27class\x27     => Mautic\\WebhookBundle\\Helper\\CampaignHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.http.client\x27,
                    \x27mautic.lead.model.company\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
        ],
    ],

    \x27parameters\x27 => [
        \x27webhook_limit\x27                            => 10, // How many entities can be sent in one webhook
        \x27webhook_time_limit\x27                       => 600, // How long the webhook processing can run in seconds
        \x27webhook_log_max\x27                          => 1000, // How many recent logs to keep
        \x27webhook_health_check_time\x27                => 300, // Retry webhook after this time once it marked it as unhealthy in seconds.
        \x27webhook_retry_delay\x27                      => 3600, // Retry webhook_queue entry after given time after it is failed in seconds.
        \x27clean_webhook_logs_in_background\x27         => false,
        \x27webhook_disable_limit\x27                    => 100, // How many times the webhook response can fail until the webhook will be unpublished
        \x27webhook_timeout\x27                          => 15, // How long the CURL request can wait for response before Mautic hangs up. In seconds
        \x27queue_mode\x27                               => Mautic\\WebhookBundle\\Model\\WebhookModel::IMMEDIATE_PROCESS, // Trigger the webhook immediately or queue it for faster response times
        \x27events_orderby_dir\x27                       => Doctrine\\Common\\Collections\\Order::Ascending->value, // Order the queued events chronologically or the other way around
        \x27webhook_email_details\x27                    => true, // If enabled, email related webhooks send detailed data
        \x27disable_auto_unpublish\x27                   => false, // If enabled, webhooks will not be automatically unpublished on errors
        \x27first_webhook_failure_notification_time\x27  => 3600, // 1 hour
        \x27webhook_failure_notification_interval\x27    => 86400, // 1 day
        \x27webhook_allowed_private_addresses\x27        => [],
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
        return "@bundles/WebhookBundle/Config/config.php";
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
        return new Source("", "@bundles/WebhookBundle/Config/config.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Config/config.php");
    }
}
