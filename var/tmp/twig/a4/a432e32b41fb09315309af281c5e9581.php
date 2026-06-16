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

/* @bundles/SmsBundle/Config/config.php */
class __TwigTemplate_535f1f94c0793e809cf97e6a078a8337 extends Template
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
        \x27helpers\x27 => [
            \x27mautic.helper.sms\x27 => [
                \x27class\x27     => Mautic\\SmsBundle\\Helper\\SmsHelper::class,
                \x27arguments\x27 => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.lead.model.lead\x27,
                    \x27mautic.helper.phone_number\x27,
                    \x27mautic.sms.model.sms\x27,
                    \x27mautic.helper.integration\x27,
                    \x27mautic.lead.model.dnc\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
                \x27alias\x27 => \x27sms_helper\x27,
            ],
        ],
        \x27other\x27 => [
            \x27mautic.sms.transport_chain\x27 => [
                \x27class\x27     => Mautic\\SmsBundle\\Sms\\TransportChain::class,
                \x27arguments\x27 => [
                    \x27%mautic.sms_transport%\x27,
                    \x27mautic.helper.integration\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.sms.callback_handler_container\x27 => [
                \x27class\x27 => Mautic\\SmsBundle\\Callback\\HandlerContainer::class,
            ],
            \x27mautic.sms.helper.contact\x27 => [
                \x27class\x27     => Mautic\\SmsBundle\\Helper\\ContactHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.lead\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27mautic.helper.phone_number\x27,
                ],
            ],
            \x27mautic.sms.helper.reply\x27 => [
                \x27class\x27     => Mautic\\SmsBundle\\Helper\\ReplyHelper::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.tracker.contact\x27,
                ],
            ],
            \x27mautic.sms.twilio.configuration\x27 => [
                \x27class\x27        => Mautic\\SmsBundle\\Integration\\Twilio\\Configuration::class,
                \x27arguments\x27    => [
                    \x27mautic.helper.integration\x27,
                ],
            ],
            \x27mautic.sms.twilio.transport\x27 => [
                \x27class\x27        => Mautic\\SmsBundle\\Integration\\Twilio\\TwilioTransport::class,
                \x27arguments\x27    => [
                    \x27mautic.sms.twilio.configuration\x27,
                    \x27monolog.logger.mautic\x27,
                ],
                \x27tag\x27          => \x27mautic.sms_transport\x27,
                \x27tagArguments\x27 => [
                    \x27integrationAlias\x27 => \x27Twilio\x27,
                ],
                \x27serviceAliases\x27 => [
                    \x27sms_api\x27,
                    \x27mautic.sms.api\x27,
                ],
            ],
            \x27mautic.sms.twilio.callback\x27 => [
                \x27class\x27     => Mautic\\SmsBundle\\Integration\\Twilio\\TwilioCallback::class,
                \x27arguments\x27 => [
                    \x27mautic.sms.helper.contact\x27,
                    \x27mautic.sms.twilio.configuration\x27,
                ],
                \x27tag\x27   => \x27mautic.sms_callback_handler\x27,
            ],
            \x27mautic.sms.broadcast.executioner\x27 => [
                \x27class\x27        => Mautic\\SmsBundle\\Broadcast\\BroadcastExecutioner::class,
                \x27arguments\x27    => [
                    \x27mautic.sms.model.sms\x27,
                    \x27mautic.sms.broadcast.query\x27,
                    \x27translator\x27,
                    \x27mautic.lead.repository.lead\x27,
                ],
            ],
            \x27mautic.sms.broadcast.query\x27 => [
                \x27class\x27        => Mautic\\SmsBundle\\Broadcast\\BroadcastQuery::class,
                \x27arguments\x27    => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.sms.model.sms\x27,
                ],
            ],
        ],
        \x27integrations\x27 => [
            \x27mautic.integration.twilio\x27 => [
                \x27class\x27     => Mautic\\SmsBundle\\Integration\\TwilioIntegration::class,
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
            \x27mautic_sms_index\x27 => [
                \x27path\x27       => \x27/sms/{page}\x27,
                \x27controller\x27 => \x27Mautic\\SmsBundle\\Controller\\SmsController::indexAction\x27,
            ],
            \x27mautic_sms_action\x27 => [
                \x27path\x27       => \x27/sms/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\SmsBundle\\Controller\\SmsController::executeAction\x27,
            ],
            \x27mautic_sms_contacts\x27 => [
                \x27path\x27       => \x27/sms/view/{objectId}/contact/{page}\x27,
                \x27controller\x27 => \x27Mautic\\SmsBundle\\Controller\\SmsController::contactsAction\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_sms_callback\x27 => [
                \x27path\x27       => \x27/sms/{transport}/callback\x27,
                \x27controller\x27 => \x27Mautic\\SmsBundle\\Controller\\ReplyController::callbackAction\x27,
            ],
            /* @deprecated as this was Twilio specific */
            \x27mautic_receive_sms\x27 => [
                \x27path\x27       => \x27/sms/receive\x27,
                \x27controller\x27 => \x27Mautic\\SmsBundle\\Controller\\ReplyController::callbackAction\x27,
                \x27defaults\x27   => [
                    \x27transport\x27 => \x27twilio\x27,
                ],
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_smsesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27smses\x27,
                \x27path\x27            => \x27/smses\x27,
                \x27controller\x27      => Mautic\\SmsBundle\\Controller\\Api\\SmsApiController::class,
            ],
            \x27mautic_api_smses_send\x27 => [
                \x27path\x27       => \x27/smses/{id}/contact/{contactId}/send\x27,
                \x27controller\x27 => \x27Mautic\\SmsBundle\\Controller\\Api\\SmsApiController::sendAction\x27,
            ],
        ],
    ],
    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.sms.smses\x27 => [
                    \x27route\x27  => \x27mautic_sms_index\x27,
                    \x27access\x27 => [\x27sms:smses:viewown\x27, \x27sms:smses:viewother\x27],
                    \x27parent\x27 => \x27mautic.core.channels\x27,
                    \x27checks\x27 => [
                        \x27integration\x27 => [
                            \x27Twilio\x27 => [
                                \x27enabled\x27 => true,
                            ],
                        ],
                    ],
                    \x27priority\x27 => 70,
                ],
            ],
        ],
    ],
    \x27categories\x27 => [
        \x27sms\x27 => null,
    ],
    \x27parameters\x27 => [
        \x27sms_enabled\x27                                                      => false,
        \x27sms_username\x27                                                     => null,
        \x27sms_password\x27                                                     => null,
        \x27sms_messaging_service_sid\x27                                        => null,
        \x27sms_frequency_number\x27                                             => 0,
        \x27sms_frequency_time\x27                                               => \x27DAY\x27,
        \x27sms_transport\x27                                                    => \x27mautic.sms.twilio.transport\x27,
        Mautic\\SmsBundle\\Form\\Type\\ConfigType::SMS_DISABLE_TRACKABLE_URLS  => false,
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
        return "@bundles/SmsBundle/Config/config.php";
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
        return new Source("", "@bundles/SmsBundle/Config/config.php", "/var/www/html/mautic/app/bundles/SmsBundle/Config/config.php");
    }
}
