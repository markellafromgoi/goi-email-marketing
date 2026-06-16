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

/* @bundles/EmailBundle/Config/config.php */
class __TwigTemplate_d86bd0072b803969e5fe60ccd414a162 extends Template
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
            \x27mautic_email_batch_categories_view\x27 => [
                \x27path\x27       => \x27/emails/batch/categories/view\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\BatchEmailController::indexAction\x27,
            ],
            \x27mautic_email_batch_categories_set\x27 => [
                \x27path\x27       => \x27/emails/batch/categories/set\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\BatchEmailController::execAction\x27,
            ],
            \x27mautic_email_index\x27 => [
                \x27path\x27       => \x27/emails/{page}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
            ],
            \x27mautic_email_graph_stats\x27 => [
                \x27path\x27       => \x27/emails-graph-stats/{objectId}/{isVariant}/{dateFrom}/{dateTo}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailGraphStatsController::viewAction\x27,
            ],
            \x27mautic_email_map_stats\x27 => [
                \x27path\x27       => \x27/emails-map-stats/{objectId}/{isVariant}/{dateFrom}/{dateTo}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailMapStatsController::viewAction\x27,
            ],
            \x27mautic_email_action\x27 => [
                \x27path\x27       => \x27/emails/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::executeAction\x27,
            ],
            \x27mautic_email_contacts\x27 => [
                \x27path\x27       => \x27/emails/view/{objectId}/contact/{page}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::contactsAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_emailstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27emails\x27,
                \x27path\x27            => \x27/emails\x27,
                \x27controller\x27      => Mautic\\EmailBundle\\Controller\\Api\\EmailApiController::class,
            ],
            \x27mautic_api_sendemail\x27 => [
                \x27path\x27       => \x27/emails/{id}/send\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\Api\\EmailApiController::sendAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_sendcontactemail\x27 => [
                \x27path\x27       => \x27/emails/{id}/contact/{leadId}/send\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\Api\\EmailApiController::sendLeadAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_reply\x27 => [
                \x27path\x27       => \x27/emails/reply/{trackingHash}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\Api\\EmailApiController::replyAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_plugin_tracker\x27 => [
                \x27path\x27         => \x27/plugin/{integration}/tracking.gif\x27,
                \x27controller\x27   => \x27Mautic\\EmailBundle\\Controller\\PublicController::pluginTrackingGifAction\x27,
                \x27requirements\x27 => [
                    \x27integration\x27 => \x27.+\x27,
                ],
            ],
            \x27mautic_email_tracker\x27 => [
                \x27path\x27       => \x27/email/{idHash}.gif\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::trackingImageAction\x27,
            ],
            \x27mautic_email_webview\x27 => [
                \x27path\x27       => \x27/email/view/{idHash}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::indexAction\x27,
            ],
            \x27mautic_email_unsubscribe\x27 => [
                \x27path\x27       => \x27/email/unsubscribe/{idHash}/{urlEmail}/{secretHash}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::unsubscribeAction\x27,
                \x27defaults\x27   => [\x27urlEmail\x27 => null, \x27secretHash\x27 => null],
            ],
            \x27mautic_email_unsubscribe_all\x27 => [
                \x27path\x27       => \x27/email/dnc/{idHash}/{urlEmail}/{secretHash}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::unsubscribeAllAction\x27,
                \x27defaults\x27   => [\x27urlEmail\x27 => null, \x27secretHash\x27 => null],
            ],
            \x27mautic_email_resubscribe\x27 => [
                \x27path\x27       => \x27/email/resubscribe/{idHash}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::resubscribeAction\x27,
            ],
            \x27mautic_mailer_transport_callback\x27 => [
                \x27path\x27       => \x27/mailer/callback\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::mailerCallbackAction\x27,
            ],
            \x27mautic_email_preview\x27 => [
                \x27path\x27       => \x27/email/preview/{objectId}/{objectType}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::previewAction\x27,
                \x27defaults\x27   => [
                    \x27objectType\x27    => null,
                ],
            ],
        ],
    ],
    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.email.emails\x27 => [
                    \x27route\x27    => \x27mautic_email_index\x27,
                    \x27access\x27   => [\x27email:emails:viewown\x27, \x27email:emails:viewother\x27],
                    \x27parent\x27   => \x27mautic.core.channels\x27,
                    \x27priority\x27 => 100,
                ],
            ],
        ],
    ],
    \x27categories\x27 => [
        \x27email\x27 => [
            \x27class\x27 => Mautic\\EmailBundle\\Entity\\Email::class,
        ],
    ],
    \x27services\x27 => [
        \x27other\x27 => [
            \x27mautic.di.env_processor.mailerdsn\x27 => [
                \x27class\x27 => Mautic\\EmailBundle\\DependencyInjection\\EnvProcessor\\MailerDsnEnvVarProcessor::class,
                \x27tag\x27   => \x27container.env_var_processor\x27,
            ],
            \x27mautic.message.search.contact\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\MonitoredEmail\\Search\\ContactFinder::class,
                \x27arguments\x27 => [
                    \x27mautic.email.repository.stat\x27,
                    \x27mautic.lead.repository.lead\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.message.processor.unsubscribe\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Unsubscribe::class,
                \x27arguments\x27 => [
                    \x27mailer.default_transport\x27,
                    \x27mautic.message.search.contact\x27,
                    \x27translator\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.lead.model.dnc\x27,
                ],
            ],
            \x27mautic.message.processor.feedbackloop\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\MonitoredEmail\\Processor\\FeedbackLoop::class,
                \x27arguments\x27 => [
                    \x27mautic.message.search.contact\x27,
                    \x27translator\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.lead.model.dnc\x27,
                ],
            ],
            \x27mautic.validator.email\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Helper\\EmailValidator::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.email.fetcher\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\MonitoredEmail\\Fetcher::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.mailbox\x27,
                    \x27event_dispatcher\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.email.helper.stats_collection\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Helper\\StatsCollectionHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.email.stats.helper_container\x27,
                ],
            ],
            \x27mautic.email.stats.helper_container\x27 => [
                \x27class\x27 => Mautic\\EmailBundle\\Stats\\StatHelperContainer::class,
            ],
            \x27mautic.email.stats.helper_bounced\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Stats\\Helper\\BouncedHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.stats.aggregate.collector\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27mautic.generated.columns.provider\x27,
                    \x27mautic.helper.user\x27,
                ],
                \x27tag\x27 => \x27mautic.email_stat_helper\x27,
            ],
            \x27mautic.email.stats.helper_clicked\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Stats\\Helper\\ClickedHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.stats.aggregate.collector\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27mautic.generated.columns.provider\x27,
                    \x27mautic.helper.user\x27,
                ],
                \x27tag\x27 => \x27mautic.email_stat_helper\x27,
            ],
            \x27mautic.email.stats.helper_failed\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Stats\\Helper\\FailedHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.stats.aggregate.collector\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27mautic.generated.columns.provider\x27,
                    \x27mautic.helper.user\x27,
                ],
                \x27tag\x27 => \x27mautic.email_stat_helper\x27,
            ],
            \x27mautic.email.stats.helper_opened\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Stats\\Helper\\OpenedHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.stats.aggregate.collector\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27mautic.generated.columns.provider\x27,
                    \x27mautic.helper.user\x27,
                ],
                \x27tag\x27 => \x27mautic.email_stat_helper\x27,
            ],
            \x27mautic.email.stats.helper_sent\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Stats\\Helper\\SentHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.stats.aggregate.collector\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27mautic.generated.columns.provider\x27,
                    \x27mautic.helper.user\x27,
                ],
                \x27tag\x27 => \x27mautic.email_stat_helper\x27,
            ],
            \x27mautic.email.stats.helper_unsubscribed\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Stats\\Helper\\UnsubscribedHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.stats.aggregate.collector\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27mautic.generated.columns.provider\x27,
                    \x27mautic.helper.user\x27,
                ],
                \x27tag\x27 => \x27mautic.email_stat_helper\x27,
            ],
        ],
        \x27validator\x27 => [
            \x27mautic.email.validator.multiple_emails_valid_validator\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Validator\\MultipleEmailsValidValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.validator.email\x27,
                ],
                \x27tag\x27 => \x27validator.constraint_validator\x27,
            ],
            \x27mautic.email.validator.email_or_token_list_validator\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\Validator\\EmailOrEmailTokenListValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.validator.email\x27,
                    \x27mautic.lead.validator.custom_field\x27,
                ],
                \x27tag\x27 => \x27validator.constraint_validator\x27,
            ],
        ],
        \x27fixtures\x27 => [
            \x27mautic.email.fixture.email\x27 => [
                \x27class\x27     => Mautic\\EmailBundle\\DataFixtures\\ORM\\LoadEmailData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.email.model.email\x27],
            ],
        ],
    ],
    \x27parameters\x27 => [
        \x27mailer_from_name\x27               => \x27Mautic\x27,
        \x27mailer_from_email\x27              => \x27email@yoursite.com\x27,
        \x27mailer_reply_to_email\x27          => null,
        \x27mailer_return_path\x27             => null,
        \x27mailer_address_length_limit\x27    => 320,
        \x27mailer_append_tracking_pixel\x27   => true,
        \x27mailer_convert_embed_images\x27    => false,
        \x27mailer_custom_headers\x27          => [],
        \x27mailer_dsn\x27                     => \x27smtp://localhost:1025\x27,
        \x27unsubscribe_text\x27               => null,
        \x27webview_text\x27                   => null,
        \x27unsubscribe_message\x27            => null,
        \x27resubscribe_message\x27            => null,
        \x27monitored_email\x27                => [
            \x27general\x27 => [
                \x27address\x27         => null,
                \x27host\x27            => null,
                \x27port\x27            => \x27993\x27,
                \x27encryption\x27      => \x27/ssl\x27,
                \x27user\x27            => null,
                \x27password\x27        => null,
                \x27use_attachments\x27 => false,
            ],
            \x27EmailBundle_bounces\x27 => [
                \x27address\x27           => null,
                \x27host\x27              => null,
                \x27port\x27              => \x27993\x27,
                \x27encryption\x27        => \x27/ssl\x27,
                \x27user\x27              => null,
                \x27password\x27          => null,
                \x27override_settings\x27 => 0,
                \x27folder\x27            => null,
            ],
            \x27EmailBundle_unsubscribes\x27 => [
                \x27address\x27           => null,
                \x27host\x27              => null,
                \x27port\x27              => \x27993\x27,
                \x27encryption\x27        => \x27/ssl\x27,
                \x27user\x27              => null,
                \x27password\x27          => null,
                \x27override_settings\x27 => 0,
                \x27folder\x27            => null,
            ],
            \x27EmailBundle_replies\x27 => [
                \x27address\x27           => null,
                \x27host\x27              => null,
                \x27port\x27              => \x27993\x27,
                \x27encryption\x27        => \x27/ssl\x27,
                \x27user\x27              => null,
                \x27password\x27          => null,
                \x27override_settings\x27 => 0,
                \x27folder\x27            => null,
            ],
        ],
        \x27mailer_is_owner\x27                                                   => false,
        \x27default_signature_text\x27                                            => null,
        \x27email_frequency_number\x27                                            => 0,
        \x27email_frequency_time\x27                                              => \x27DAY\x27,
        \x27show_contact_preferences\x27                                          => false,
        \x27show_contact_frequency\x27                                            => false,
        \x27show_contact_pause_dates\x27                                          => false,
        \x27show_contact_preferred_channels\x27                                   => false,
        \x27show_contact_categories\x27                                           => false,
        \x27show_contact_segments\x27                                             => false,
        \x27disable_trackable_urls\x27                                            => false,
        \x27email_draft_enabled\x27                                               => false,
        \x27theme_email_default\x27                                               => \x27blank\x27,
        \x27mailer_memory_msg_limit\x27                                           => 100,
        Mautic\\EmailBundle\\Form\\Type\\ConfigType::MINIFY_EMAIL_HTML          => false,
        \x27bot_helper_bot_ratio_threshold\x27                                    => 0.6,
        \x27bot_helper_time_email_threshold\x27                                   => 2, // seconds
        \x27bot_helper_blocked_user_agents\x27                                    => [
            // Example of real-world user agents used by bots:
            \x27Googlebot/2.1 (+http://www.google.com/bot.html)\x27,
            \x27LinkedInBot/1.0 (compatible; Mozilla/5.0; Jakarta Commons-HttpClient/3.1 +http://www.linkedin.com)\x27,
        ],
        \x27bot_helper_blocked_ip_addresses\x27                                   => [],
        \x27smime_signing_enabled\x27                                             => false,
        \x27smime_certificates_path\x27                                           => \x27%kernel.project_dir%/var/smime_certificates\x27,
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
        return "@bundles/EmailBundle/Config/config.php";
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
        return new Source("", "@bundles/EmailBundle/Config/config.php", "/var/www/html/mautic/app/bundles/EmailBundle/Config/config.php");
    }
}
