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

/* @bundles/CoreBundle/Config/config.php */
class __TwigTemplate_eaed788e10b9f15e6dd72b9f637692a0 extends Template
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
            \x27mautic_core_ajax\x27 => [
                \x27path\x27       => \x27/ajax\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\AjaxController::delegateAjaxAction\x27,
            ],
            \x27mautic_core_form_action\x27 => [
                \x27path\x27       => \x27/action/{objectAction}/{objectModel}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\FormController::executeAction\x27,
                \x27defaults\x27   => [
                    \x27objectModel\x27 => \x27\x27,
                ],
            ],
            \x27mautic_core_file_action\x27 => [
                \x27path\x27       => \x27/file/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\FileController::executeAction\x27,
            ],
            \x27mautic_themes_index\x27 => [
                \x27path\x27       => \x27/themes\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\ThemeController::indexAction\x27,
            ],
            \x27mautic_themes_action\x27 => [
                \x27path\x27       => \x27/themes/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\ThemeController::executeAction\x27,
            ],
            \x27mautic_core_keep_alive\x27 => [
                \x27path\x27       => \x27/keep-alive\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\KeepAliveController::keepAliveAction\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_js\x27 => [
                \x27path\x27       => \x27/mtc.js\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\JsController::indexAction\x27,
            ],
            \x27mautic_base_index\x27 => [
                \x27path\x27       => \x27/\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\DefaultController::indexAction\x27,
            ],
            \x27mautic_secure_root\x27 => [
                \x27path\x27       => \x27/s\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\DefaultController::redirectSecureRootAction\x27,
            ],
            \x27mautic_secure_root_slash\x27 => [
                \x27path\x27       => \x27/s/\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\DefaultController::redirectSecureRootAction\x27,
            ],
            \x27mautic_remove_trailing_slash\x27 => [
                \x27path\x27         => \x27/{url}\x27,
                \x27controller\x27   => \x27Mautic\\CoreBundle\\Controller\\CommonController::removeTrailingSlashAction\x27,
                \x27method\x27       => \x27GET\x27,
                \x27requirements\x27 => [
                    \x27url\x27 => \x27.*/\$\x27,
                ],
            ],
        ],
        \x27api\x27 => [
            \x27mautic_core_api_file_list\x27 => [
                \x27path\x27       => \x27/files/{dir}\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\FileApiController::listAction\x27,
            ],
            \x27mautic_core_api_file_create\x27 => [
                \x27path\x27       => \x27/files/{dir}/new\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\FileApiController::createAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_core_api_file_delete\x27 => [
                \x27path\x27       => \x27/files/{dir}/{file}/delete\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\FileApiController::deleteAction\x27,
                \x27method\x27     => \x27DELETE\x27,
            ],
            \x27mautic_core_api_theme_list\x27 => [
                \x27path\x27       => \x27/themes\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\ThemeApiController::listAction\x27,
            ],
            \x27mautic_core_api_theme_get\x27 => [
                \x27path\x27       => \x27/themes/{theme}\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\ThemeApiController::getAction\x27,
            ],
            \x27mautic_core_api_theme_create\x27 => [
                \x27path\x27       => \x27/themes/new\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\ThemeApiController::newAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_core_api_theme_delete\x27 => [
                \x27path\x27       => \x27/themes/{theme}/delete\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\ThemeApiController::deleteAction\x27,
                \x27method\x27     => \x27DELETE\x27,
            ],
            \x27mautic_core_api_stats\x27 => [
                \x27path\x27       => \x27/stats/{table}\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\Api\\StatsApiController::listAction\x27,
                \x27defaults\x27   => [
                    \x27table\x27 => \x27\x27,
                ],
            ],
        ],
    ],
    \x27menu\x27 => [
        \x27main\x27 => [
            \x27mautic.core.components\x27 => [
                \x27id\x27        => \x27mautic_components_root\x27,
                \x27iconClass\x27 => \x27ri-archive-2-fill\x27,
                \x27priority\x27  => 60,
            ],
            \x27mautic.core.channels\x27 => [
                \x27id\x27        => \x27mautic_channels_root\x27,
                \x27iconClass\x27 => \x27ri-remote-control-fill\x27,
                \x27priority\x27  => 40,
            ],
        ],
        \x27admin\x27 => [
            \x27mautic.core.general\x27 => [
                \x27id\x27        => \x27mautic_general_root\x27,
                \x27priority\x27  => 15,
            ],
            \x27mautic.theme.menu.index\x27 => [
                \x27route\x27     => \x27mautic_themes_index\x27,
                \x27iconClass\x27 => \x27ri-pantone-line\x27,
                \x27id\x27        => \x27mautic_themes_index\x27,
                \x27access\x27    => \x27core:themes:view\x27,
                \x27parent\x27    => \x27mautic.core.general\x27,
                \x27priority\x27  => 18,
            ],
            \x27mautic.core.integrations\x27 => [
                \x27id\x27        => \x27mautic_integrations_root\x27,
                \x27priority\x27  => 15,
            ],
        ],
        \x27extra\x27 => [
            \x27priority\x27 => -1000,
            \x27items\x27    => [
                \x27name\x27     => \x27extra\x27,
                \x27children\x27 => [],
            ],
        ],
        \x27profile\x27 => [
            \x27priority\x27 => -1000,
            \x27items\x27    => [
                \x27name\x27     => \x27profile\x27,
                \x27children\x27 => [],
            ],
        ],
    ],
    \x27services\x27 => [
        \x27main\x27 => [
            \x27mautic.core.service.flashbag\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Service\\FlashBag::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27request_stack\x27,
                    \x27mautic.core.model.notification\x27,
                ],
            ],
            \x27mautic.core.service.bulk_notification\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Service\\BulkNotification::class,
                \x27arguments\x27 => [
                    \x27mautic.core.model.notification\x27,
                ],
            ],
            \x27mautic.core.service.local_file_adapter\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Service\\LocalFileAdapterService::class,
                \x27arguments\x27 => [
                    \x27%env(resolve:MAUTIC_EL_FINDER_PATH)%\x27,
                ],
            ],
            \x27mautic.core.service.log_processor\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Monolog\\LogProcessor::class,
                \x27tags\x27      => [\x27monolog.processor\x27],
            ],
        ],
        \x27events\x27 => [
            \x27mautic.core.subscriber.router\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\EventListener\\RouterSubscriber::class,
                \x27arguments\x27 => [
                    \x27router\x27,
                    \x27%router.request_context.scheme%\x27,
                    \x27%router.request_context.host%\x27,
                    \x27%request_listener.https_port%\x27,
                    \x27%request_listener.http_port%\x27,
                    \x27%router.request_context.base_url%\x27,
                ],
            ],
        ],
        \x27forms\x27 => [
            \x27mautic.form.type.dynamic_content_filter_entry_filters\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Form\\Type\\DynamicContentFilterEntryFiltersType::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27mautic.lead.model.list\x27,
                ],
                \x27methodCalls\x27 => [
                    \x27setConnection\x27 => [
                        \x27database_connection\x27,
                    ],
                ],
            ],
        ],
        \x27helpers\x27 => [
            \x27mautic.helper.app_version\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\AppVersion::class,
            ],
            \x27mautic.helper.twig.menu\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\MenuHelper::class,
                \x27arguments\x27 => [\x27knp_menu.helper\x27],
                \x27alias\x27     => \x27menu\x27,
            ],
            \x27mautic.helper.twig.date\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\DateHelper::class,
                \x27arguments\x27 => [
                    \x27%mautic.date_format_full%\x27,
                    \x27%mautic.date_format_short%\x27,
                    \x27%mautic.date_format_dateonly%\x27,
                    \x27%mautic.date_format_timeonly%\x27,
                    \x27translator\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
                \x27alias\x27 => \x27date\x27,
            ],
            \x27mautic.helper.twig.gravatar\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\GravatarHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.twig.default_avatar\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27request_stack\x27,
                ],
                \x27alias\x27     => \x27gravatar\x27,
            ],
            \x27mautic.helper.twig.analytics\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\AnalyticsHelper::class,
                \x27alias\x27     => \x27analytics\x27,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.helper.twig.config\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\ConfigHelper::class,
                \x27alias\x27     => \x27config\x27,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.helper.twig.mautibot\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Twig\\Helper\\MautibotHelper::class,
                \x27alias\x27 => \x27mautibot\x27,
            ],
            \x27mautic.helper.twig.button\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\ButtonHelper::class,
                \x27arguments\x27 => [
                    \x27twig\x27,
                    \x27translator\x27,
                    \x27event_dispatcher\x27,
                ],
                \x27alias\x27 => \x27buttons\x27,
            ],
            \x27mautic.helper.twig.content\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\ContentHelper::class,
                \x27arguments\x27 => [
                    \x27twig\x27,
                    \x27event_dispatcher\x27,
                ],
                \x27alias\x27 => \x27content\x27,
            ],
            \x27mautic.helper.twig.formatter\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.twig.date\x27,
                    \x27translator\x27,
                ],
                \x27alias\x27 => \x27formatter\x27,
            ],
            \x27mautic.helper.twig.version\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\VersionHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.app_version\x27,
                ],
                \x27alias\x27 => \x27version\x27,
            ],
            \x27mautic.helper.twig.security\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Twig\\Helper\\SecurityHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.security\x27,
                    \x27request_stack\x27,
                    \x27event_dispatcher\x27,
                    \x27security.csrf.token_manager\x27,
                ],
                \x27alias\x27 => \x27security\x27,
            ],
            \x27mautic.helper.paths\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\PathsHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.user\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27%kernel.cache_dir%\x27,
                    \x27%kernel.logs_dir%\x27,
                    \x27%mautic.application_dir%\x27,
                ],
            ],
            \x27mautic.helper.ip_lookup\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\IpLookupHelper::class,
                \x27arguments\x27 => [
                    \x27request_stack\x27,
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.lead.factory.device_detector_factory\x27,
                    \x27mautic.ip_lookup\x27,
                ],
            ],
            \x27mautic.helper.user\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\UserHelper::class,
                \x27arguments\x27 => [
                    \x27security.token_storage\x27,
                ],
            ],
            \x27mautic.helper.core_parameters\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\CoreParametersHelper::class,
                \x27arguments\x27 => [
                    \x27service_container\x27,
                ],
                \x27serviceAlias\x27 => \x27mautic.config\x27,
            ],
            \x27mautic.helper.bundle\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\BundleHelper::class,
                \x27arguments\x27 => [
                    \x27%mautic.bundles%\x27,
                    \x27%mautic.plugin.bundles%\x27,
                ],
            ],
            \x27mautic.helper.phone_number\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\PhoneNumberHelper::class,
            ],
            \x27mautic.helper.input_helper\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\InputHelper::class,
            ],
            \x27mautic.helper.file_uploader\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\FileUploader::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.file_path_resolver\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.helper.file_path_resolver\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\FilePathResolver::class,
                \x27arguments\x27 => [
                    \x27symfony.filesystem\x27,
                    \x27mautic.helper.input_helper\x27,
                ],
            ],
            \x27mautic.helper.file_properties\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\FileProperties::class,
            ],
            \x27mautic.helper.trailing_slash\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\TrailingSlashHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.helper.token_builder\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\BuilderTokenHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.security\x27,
                    \x27mautic.model.factory\x27,
                    \x27database_connection\x27,
                    \x27mautic.helper.user\x27,
                ],
            ],
            \x27mautic.helper.token_builder.factory\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\BuilderTokenHelperFactory::class,
                \x27arguments\x27 => [
                    \x27mautic.security\x27,
                    \x27mautic.model.factory\x27,
                    \x27database_connection\x27,
                    \x27mautic.helper.user\x27,
                ],
            ],
            \x27mautic.helper.maxmind_do_not_sell_download\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\MaxMindDoNotSellDownloadHelper::class,
                \x27arguments\x27 => [
                    \x27%mautic.ip_lookup_auth%\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.native.connector\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.helper.update_checks\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\PreUpdateCheckHelper::class,
            ],
        ],
        \x27menus\x27 => [
            \x27mautic.menu.main\x27 => [
                \x27alias\x27 => \x27main\x27,
            ],
            \x27mautic.menu.admin\x27 => [
                \x27alias\x27   => \x27admin\x27,
                \x27options\x27 => [
                    \x27template\x27 => \x27@MauticCore/Menu/admin.html.twig\x27,
                ],
            ],
            \x27mautic.menu.extra\x27 => [
                \x27alias\x27   => \x27extra\x27,
                \x27options\x27 => [
                    \x27template\x27 => \x27@MauticCore/Menu/extra.html.twig\x27,
                ],
            ],
            \x27mautic.menu.profile\x27 => [
                \x27alias\x27   => \x27profile\x27,
                \x27options\x27 => [
                    \x27template\x27 => \x27@MauticCore/Menu/profile_inline.html.twig\x27,
                ],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.cache.warmer.middleware\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Cache\\MiddlewareCacheWarmer::class,
                \x27tag\x27       => \x27kernel.cache_warmer\x27,
                \x27arguments\x27 => [
                    \x27%kernel.environment%\x27,
                ],
            ],
            /* @deprecated to be removed in Mautic 4. Use \x27mautic.filesystem\x27 instead. */
            \x27symfony.filesystem\x27 => [
                \x27class\x27 => Symfony\\Component\\Filesystem\\Filesystem::class,
            ],
            \x27mautic.filesystem\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\Filesystem::class,
            ],
            \x27symfony.finder\x27 => [
                \x27class\x27 => Symfony\\Component\\Finder\\Finder::class,
            ],
            // Error handler
            \x27mautic.core.errorhandler.subscriber\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\EventListener\\ErrorHandlingListener::class,
                \x27arguments\x27 => [
                    \x27monolog.logger.mautic\x27,
                    \x27monolog.logger\x27,
                    \"@=container.has(\x27monolog.logger.chrome\x27) ? container.get(\x27monolog.logger.chrome\x27) : null\",
                ],
                \x27tag\x27 => \x27kernel.event_subscriber\x27,
            ],

            // Configurator (used in installer and managing global config]
            \x27mautic.configurator\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Configurator\\Configurator::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.paths\x27,
                ],
            ],

            // System uses
            \x27mautic.di.env_processor.nullable\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\DependencyInjection\\EnvProcessor\\NullableProcessor::class,
                \x27tag\x27   => \x27container.env_var_processor\x27,
            ],
            \x27mautic.di.env_processor.int_nullable\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\DependencyInjection\\EnvProcessor\\IntNullableProcessor::class,
                \x27tag\x27   => \x27container.env_var_processor\x27,
            ],
            \x27mautic.di.env_processor.mauticconst\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\DependencyInjection\\EnvProcessor\\MauticConstProcessor::class,
                \x27tag\x27   => \x27container.env_var_processor\x27,
            ],
            \x27mautic.cipher.openssl\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Security\\Cryptography\\Cipher\\Symmetric\\OpenSSLCipher::class,
                \x27arguments\x27 => [\x27%kernel.environment%\x27],
            ],
            \x27mautic.route_loader\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Loader\\RouteLoader::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
                \x27tag\x27 => \x27routing.loader\x27,
            ],
            \x27mautic.security\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.user\x27,
                    \x27translator\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27%mautic.bundles%\x27,
                    \x27%mautic.plugin.bundles%\x27,
                ],
            ],
            \x27mautic.page.helper.factory\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Factory\\PageHelperFactory::class,
                \x27arguments\x27 => [
                    \x27request_stack\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.translation.loader\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Loader\\TranslationLoader::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.bundle\x27,
                    \x27mautic.helper.paths\x27,
                ],
                \x27tag\x27       => \x27translation.loader\x27,
                \x27alias\x27     => \x27mautic\x27,
            ],
            \x27mautic.database.version.provider\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Doctrine\\Provider\\VersionProvider::class,
                \x27arguments\x27 => [\x27database_connection\x27, \x27mautic.helper.core_parameters\x27],
            ],
            \x27mautic.generated.columns.provider\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Doctrine\\Provider\\GeneratedColumnsProvider::class,
                \x27arguments\x27 => [\x27mautic.database.version.provider\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.generated.columns.doctrine.listener\x27 => [
                \x27class\x27        => Mautic\\CoreBundle\\EventListener\\DoctrineGeneratedColumnsListener::class,
                \x27tag\x27          => \x27doctrine.event_listener\x27,
                \x27tagArguments\x27 => [
                    \x27event\x27 => \x27postGenerateSchema\x27,
                    \x27lazy\x27  => true,
                ],
                \x27arguments\x27 => [
                    \x27mautic.generated.columns.provider\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.exception.listener\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\EventListener\\ExceptionListener::class,
                \x27arguments\x27 => [
                    \x27router\x27,
                    \x27Mautic\\CoreBundle\\Controller\\ExceptionController::showAction\x27,
                    \x27monolog.logger.mautic\x27,
                ],
                \x27tag\x27          => \x27kernel.event_listener\x27,
                \x27tagArguments\x27 => [
                    \x27event\x27    => \x27kernel.exception\x27,
                    \x27method\x27   => \x27onKernelException\x27,
                    \x27priority\x27 => 253,
                ],
            ],
            // Helpers
            \x27mautic.helper.cookie\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\CookieHelper::class,
                \x27arguments\x27 => [
                    \x27%mautic.cookie_path%\x27,
                    \x27%mautic.cookie_domain%\x27,
                    \x27%mautic.cookie_secure%\x27,
                    \x27%mautic.cookie_httponly%\x27,
                    \x27request_stack\x27,
                ],
                \x27tag\x27 => \x27kernel.event_subscriber\x27,
            ],
            \x27mautic.helper.cache_storage\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\CacheStorageHelper::class,
                \x27arguments\x27 => [
                    \x27\"db\"\x27,
                    \x27%mautic.db_table_prefix%\x27,
                    \x27doctrine.dbal.default_connection\x27,
                    \x27%kernel.cache_dir%\x27,
                ],
            ],
            \x27mautic.helper.update\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\UpdateHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.paths\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.http.client\x27,
                    \x27mautic.helper.update.release_parser\x27,
                    \x27mautic.helper.update_checks\x27,
                ],
            ],
            \x27mautic.helper.update.release_parser\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\Update\\Github\\ReleaseParser::class,
                \x27arguments\x27 => [
                    \x27mautic.http.client\x27,
                ],
            ],
            \x27mautic.helper.cache\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\CacheHelper::class,
                \x27arguments\x27 => [
                    \x27%kernel.cache_dir%\x27,
                    \x27request_stack\x27,
                    \x27mautic.helper.paths\x27,
                    \x27kernel\x27,
                ],
            ],
            \x27mautic.helper.theme\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\ThemeHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.paths\x27,
                    \x27twig\x27,
                    \x27translator\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.filesystem\x27,
                    \x27symfony.finder\x27,
                    \x27mautic.integrations.helper.builder_integrations\x27,
                ],
                \x27methodCalls\x27 => [
                    \x27setDefaultTheme\x27 => [
                        \x27%mautic.theme%\x27,
                    ],
                ],
            ],
            \x27mautic.helper.encryption\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\EncryptionHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.cipher.openssl\x27,
                ],
            ],
            \x27mautic.helper.url\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\UrlHelper::class,
            ],
            \x27mautic.helper.composer\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\ComposerHelper::class,
                \x27arguments\x27 => [
                    \x27kernel\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            // Menu
            \x27mautic.helper.menu\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Menu\\MenuHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.security\x27,
                    \x27request_stack\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.helper.integration\x27,
                ],
            ],
            \x27mautic.helper.hash\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\HashHelper\\HashHelper::class,
            ],
            \x27mautic.helper.random\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\RandomHelper\\RandomHelper::class,
            ],
            \x27mautic.helper.command\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\CommandHelper::class,
                \x27arguments\x27 => \x27kernel\x27,
            ],
            \x27mautic.menu_renderer\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Menu\\MenuRenderer::class,
                \x27arguments\x27 => [
                    \x27knp_menu.matcher\x27,
                    \x27twig\x27,
                ],
                \x27tag\x27   => \x27knp_menu.renderer\x27,
                \x27alias\x27 => \x27mautic\x27,
            ],
            \x27mautic.menu.builder\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Menu\\MenuBuilder::class,
                \x27arguments\x27 => [
                    \x27knp_menu.factory\x27,
                    \x27knp_menu.matcher\x27,
                    \x27event_dispatcher\x27,
                    \x27mautic.helper.menu\x27,
                ],
            ],
            // IP Lookup
            \x27mautic.ip_lookup.factory\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Factory\\IpLookupFactory::class,
                \x27arguments\x27 => [
                    \x27%mautic.ip_lookup_services%\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.http.client\x27,
                    \x27%kernel.cache_dir%\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.ip_lookup\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\IpLookup\\AbstractLookup::class, // bogus just to make cache compilation happy
                \x27factory\x27   => [\x27@mautic.ip_lookup.factory\x27, \x27getService\x27],
                \x27arguments\x27 => [
                    \x27%mautic.ip_lookup_service%\x27,
                    \x27%mautic.ip_lookup_auth%\x27,
                    \x27%mautic.ip_lookup_config%\x27,
                    \x27mautic.http.client\x27,
                ],
            ],
            \x27mautic.native.connector\x27 => [
                \x27class\x27     => Symfony\\Contracts\\HttpClient\\HttpClientInterface::class,
                \x27factory\x27   => [Symfony\\Component\\HttpClient\\HttpClient::class, \x27create\x27],
            ],

            \x27twig.controller.exception.class\x27 => Mautic\\CoreBundle\\Controller\\ExceptionController::class,

            \x27mautic.doctrine.loader.mautic_fixtures_loader\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Doctrine\\Loader\\MauticFixturesLoader::class,
                \x27arguments\x27 => [
                    \x27doctrine.fixtures.loader\x27,
                ],
            ],
            // Schema
            \x27mautic.schema.helper.column\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Doctrine\\Helper\\ColumnSchemaHelper::class,
                \x27arguments\x27 => [
                    \x27database_connection\x27,
                    \x27%mautic.db_table_prefix%\x27,
                ],
            ],
            \x27mautic.schema.helper.index\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Doctrine\\Helper\\IndexSchemaHelper::class,
                \x27arguments\x27 => [
                    \x27database_connection\x27,
                    \x27%mautic.db_table_prefix%\x27,
                ],
            ],
            \x27mautic.schema.helper.table\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Doctrine\\Helper\\TableSchemaHelper::class,
                \x27arguments\x27 => [
                    \x27database_connection\x27,
                    \x27%mautic.db_table_prefix%\x27,
                    \x27mautic.schema.helper.column\x27,
                ],
            ],
            \x27mautic.form.list.validator.circular\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Form\\Validator\\Constraints\\CircularDependencyValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.list\x27,
                    \x27request_stack\x27,
                ],
                \x27tag\x27 => \x27validator.constraint_validator\x27,
            ],
            \x27mautic.maxmind.doNotSellList\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\IpLookup\\DoNotSellList\\MaxMindDoNotSellList::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            // Logger
            \x27mautic.monolog.handler\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Monolog\\Handler\\FileLogHandler::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.monolog.fulltrace.formatter\x27,
                ],
            ],

            // Update steps
            \x27mautic.update.step_provider\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Update\\StepProvider::class,
            ],
            \x27mautic.update.step.delete_cache\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Update\\Step\\DeleteCacheStep::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.cache\x27,
                    \x27translator\x27,
                ],
                \x27tag\x27 => \x27mautic.update_step\x27,
            ],
            \x27mautic.update.step.finalize\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Update\\Step\\FinalizeUpdateStep::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27mautic.helper.paths\x27,
                    \x27request_stack\x27,
                    \x27mautic.helper.app_version\x27,
                ],
                \x27tag\x27 => \x27mautic.update_step\x27,
            ],
            \x27mautic.update.step.install_new_files\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Update\\Step\\InstallNewFilesStep::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27mautic.helper.update\x27,
                    \x27mautic.helper.paths\x27,
                ],
                \x27tag\x27 => \x27mautic.update_step\x27,
            ],
            \x27mautic.update.step.remove_deleted_files\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Update\\Step\\RemoveDeletedFilesStep::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27mautic.helper.paths\x27,
                    \x27monolog.logger.mautic\x27,
                ],
                \x27tag\x27 => \x27mautic.update_step\x27,
            ],
            \x27mautic.update.step.update_schema\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Update\\Step\\UpdateSchemaStep::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27service_container\x27,
                ],
                \x27tag\x27 => \x27mautic.update_step\x27,
            ],
            \x27mautic.update.step.update_translations\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Update\\Step\\UpdateTranslationsStep::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27mautic.helper.language\x27,
                    \x27monolog.logger.mautic\x27,
                ],
                \x27tag\x27 => \x27mautic.update_step\x27,
            ],
            \x27mautic.update.step.checks\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Update\\Step\\PreUpdateChecksStep::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27mautic.helper.update\x27,
                ],
                \x27tag\x27 => \x27mautic.update_step\x27,
            ],
            \x27mautic.update.checks.php\x27 => [
                \x27class\x27 => Mautic\\CoreBundle\\Helper\\Update\\PreUpdateChecks\\CheckPhpVersion::class,
                \x27tag\x27   => \x27mautic.update_check\x27,
            ],
            \x27mautic.update.checks.database\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Helper\\Update\\PreUpdateChecks\\CheckDatabaseDriverAndVersion::class,
                \x27arguments\x27 => [
                    \x27doctrine.orm.default_entity_manager\x27,
                ],
                \x27tag\x27 => \x27mautic.update_check\x27,
            ],
        ],
        \x27validator\x27 => [
            \x27mautic.core.validator.file_upload\x27 => [
                \x27class\x27     => Mautic\\CoreBundle\\Validator\\FileUploadValidator::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                ],
            ],
        ],
    ],

    \x27ip_lookup_services\x27 => [
        \x27extreme-ip\x27 => [
            \x27display_name\x27 => \x27Extreme-IP\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\ExtremeIpLookup::class,
        ],
        \x27freegeoip\x27 => [
            \x27display_name\x27 => \x27Ipstack.com\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\IpstackLookup::class,
        ],
        \x27geobytes\x27 => [
            \x27display_name\x27 => \x27Geobytes\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\GeobytesLookup::class,
        ],
        \x27geoips\x27 => [
            \x27display_name\x27 => \x27GeoIPs\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\GeoipsLookup::class,
        ],
        \x27ipinfodb\x27 => [
            \x27display_name\x27 => \x27IPInfoDB\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\IpinfodbLookup::class,
        ],
        \x27maxmind_country\x27 => [
            \x27display_name\x27 => \x27MaxMind - Country Geolocation\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\MaxmindCountryLookup::class,
        ],
        \x27maxmind_omni\x27 => [
            \x27display_name\x27 => \x27MaxMind - Insights (formerly Omni]\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\MaxmindOmniLookup::class,
        ],
        \x27maxmind_precision\x27 => [
            \x27display_name\x27 => \x27MaxMind - GeoIP2 Precision\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\MaxmindPrecisionLookup::class,
        ],
        \x27maxmind_download\x27 => [
            \x27display_name\x27 => \x27MaxMind - GeoLite2 City Download\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\MaxmindDownloadLookup::class,
        ],
        \x27telize\x27 => [
            \x27display_name\x27 => \x27Telize\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\TelizeLookup::class,
        ],
        \x27ip2loctionlocal\x27 => [
            \x27display_name\x27 => \x27IP2Location Local Bin File\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\IP2LocationBinLookup::class,
        ],
        \x27ip2loctionapi\x27 => [
            \x27display_name\x27 => \x27IP2Location Web Service\x27,
            \x27class\x27        => Mautic\\CoreBundle\\IpLookup\\IP2LocationAPILookup::class,
        ],
    ],

    \x27parameters\x27 => [
        \x27site_url\x27                        => \x27\x27,
        \x27webroot\x27                         => \x27\x27,
        \x27404_page\x27                        => \x27\x27,
        \x27cache_path\x27                      => \x27%kernel.project_dir%/var/cache\x27,
        \x27log_path\x27                        => \x27%kernel.project_dir%/var/logs\x27,
        \x27max_log_files\x27                   => 7,
        \x27log_file_name\x27                   => \x27mautic_%kernel.environment%.php\x27,
        \x27image_path\x27                      => \x27media/images\x27,
        \x27media_path\x27                      => \x27media\x27,
        \x27tmp_path\x27                        => \x27%kernel.project_dir%/var/tmp\x27,
        \x27theme\x27                           => \x27blank\x27,
        \x27theme_import_allowed_extensions\x27 => [\x27json\x27, \x27twig\x27, \x27css\x27, \x27js\x27, \x27htm\x27, \x27html\x27, \x27txt\x27, \x27jpg\x27, \x27jpeg\x27, \x27png\x27, \x27gif\x27],
        \x27brand_name\x27                      => \x27Your Brand (configurable)\x27,
        \x27primary_brand_color\x27             => \x27000000\x27,
        \x27rounded_corners\x27                 => \x270\x27,
        \x27db_driver\x27                       => \x27pdo_mysql\x27,
        \x27db_host\x27                         => \x27127.0.0.1\x27,
        \x27db_port\x27                         => 3306,
        \x27db_name\x27                         => \x27\x27,
        \x27db_user\x27                         => \x27\x27,
        \x27db_password\x27                     => \x27\x27,
        \x27db_table_prefix\x27                 => \x27\x27,
        \x27db_host_ro\x27                      => null,
        \x27locale\x27                          => \x27en_US\x27,
        \x27secret_key\x27                      => \x27temp\x27,
        \x27dev_hosts\x27                       => [],
        \x27trusted_hosts\x27                   => [],
        \x27trusted_proxies\x27                 => [],
        \x27validate_remote_domains\x27         => false, // whether to validate remote domains in remote URLs
        \x27allowed_remote_domains\x27          => [],
        \x27rememberme_key\x27                  => \x27%mautic.secret_key%\x27,
        \x27rememberme_lifetime\x27             => 7_776_000, // 90 days in seconds
        \x27rememberme_path\x27                 => \x27/\x27,
        \x27rememberme_domain\x27               => \x27\x27,
        \x27default_pagelimit\x27               => 30,
        \x27default_timezone\x27                => \x27UTC\x27,
        \x27date_format_full\x27                => \x27F j, Y g:i a T\x27,
        \x27date_format_short\x27               => \x27D, M d\x27,
        \x27date_format_dateonly\x27            => \x27F j, Y\x27,
        \x27date_format_timeonly\x27            => \x27g:i a\x27,
        \x27ip_lookup_service\x27               => \x27maxmind_download\x27,
        \x27ip_lookup_auth\x27                  => \x27\x27,
        \x27ip_lookup_config\x27                => [],
        \x27ip_lookup_create_organization\x27   => false,
        \x27transifex_api_token\x27             => \x27\x27,
        \x27update_stability\x27                => \x27stable\x27,
        \x27cookie_path\x27                     => \x27/\x27,
        \x27cookie_domain\x27                   => \x27\x27,
        \x27cookie_secure\x27                   => true,
        \x27cookie_httponly\x27                 => false,
        \x27do_not_track_ips\x27                => [],
        \x27do_not_track_bots\x27               => [
            \x27MSNBOT\x27,
            \x27msnbot-media\x27,
            \x27bingbot\x27,
            \x27Googlebot\x27,
            \x27Google Web Preview\x27,
            \x27Mediapartners-Google\x27,
            \x27Baiduspider\x27,
            \x27Ezooms\x27,
            \x27YahooSeeker\x27,
            \x27Slurp\x27,
            \x27AltaVista\x27,
            \x27AVSearch\x27,
            \x27Mercator\x27,
            \x27Scooter\x27,
            \x27InfoSeek\x27,
            \x27Ultraseek\x27,
            \x27Lycos\x27,
            \x27Wget\x27,
            \x27YandexBot\x27,
            \x27Java/1.4.1_04\x27,
            \x27SiteBot\x27,
            \x27Exabot\x27,
            \x27AhrefsBot\x27,
            \x27MJ12bot\x27,
            \x27NetSeer crawler\x27,
            \x27TurnitinBot\x27,
            \x27magpie-crawler\x27,
            \x27Nutch Crawler\x27,
            \x27CMS Crawler\x27,
            \x27rogerbot\x27,
            \x27Domnutch\x27,
            \x27ssearch_bot\x27,
            \x27XoviBot\x27,
            \x27digincore\x27,
            \x27fr-crawler\x27,
            \x27SeznamBot\x27,
            \x27Seznam screenshot-generator\x27,
            \x27Facebot\x27,
            \x27facebookexternalhit\x27,
            \x27SimplePie\x27,
            \x27Riddler\x27,
            \x27007ac9 Crawler\x27,
            \x27360Spider\x27,
            \x27A6-Indexer\x27,
            \x27ADmantX\x27,
            \x27AHC\x27,
            \x27AISearchBot\x27,
            \x27APIs-Google\x27,
            \x27Aboundex\x27,
            \x27AddThis\x27,
            \x27Adidxbot\x27,
            \x27AdsBot-Google\x27,
            \x27AdsTxtCrawler\x27,
            \x27AdvBot\x27,
            \x27Ahrefs\x27,
            \x27AlphaBot\x27,
            \x27Amazon CloudFront\x27,
            \x27AndersPinkBot\x27,
            \x27Apache-HttpClient\x27,
            \x27Apercite\x27,
            \x27AppEngine-Google\x27,
            \x27Applebot\x27,
            \x27ArchiveBot\x27,
            \x27BDCbot\x27,
            \x27BIGLOTRON\x27,
            \x27BLEXBot\x27,
            \x27BLP_bbot\x27,
            \x27BTWebClient\x27,
            \x27BUbiNG\x27,
            \x27Baidu-YunGuanCe\x27,
            \x27Barkrowler\x27,
            \x27BehloolBot\x27,
            \x27BingPreview\x27,
            \x27BomboraBot\x27,
            \x27Bot.AraTurka.com\x27,
            \x27BoxcarBot\x27,
            \x27BrandVerity\x27,
            \x27Buck\x27,
            \x27CC Metadata Scaper\x27,
            \x27CCBot\x27,
            \x27CapsuleChecker\x27,
            \x27Cliqzbot\x27,
            \x27CloudFlare-AlwaysOnline\x27,
            \x27Companybook-Crawler\x27,
            \x27ContextAd Bot\x27,
            \x27CrunchBot\x27,
            \x27CrystalSemanticsBot\x27,
            \x27CyberPatrol\x27,
            \x27DareBoost\x27,
            \x27Datafeedwatch\x27,
            \x27Daum\x27,
            \x27DeuSu\x27,
            \x27developers.google.com\x27,
            \x27Diffbot\x27,
            \x27Digg Deeper\x27,
            \x27Digincore bot\x27,
            \x27Discordbot\x27,
            \x27Disqus\x27,
            \x27DnyzBot\x27,
            \x27Domain Re-Animator Bot\x27,
            \x27DomainStatsBot\x27,
            \x27DuckDuckBot\x27,
            \x27DuckDuckGo-Favicons-Bot\x27,
            \x27EZID\x27,
            \x27Embedly\x27,
            \x27EveryoneSocialBot\x27,
            \x27ExtLinksBot\x27,
            \x27FAST Enterprise Crawler\x27,
            \x27FAST-WebCrawler\x27,
            \x27Feedfetcher-Google\x27,
            \x27Feedly\x27,
            \x27Feedspotbot\x27,
            \x27FemtosearchBot\x27,
            \x27Fetch\x27,
            \x27Fever\x27,
            \x27Flamingo_SearchEngine\x27,
            \x27FlipboardProxy\x27,
            \x27Fyrebot\x27,
            \x27GarlikCrawler\x27,
            \x27Genieo\x27,
            \x27Gigablast\x27,
            \x27Gigabot\x27,
            \x27GingerCrawler\x27,
            \x27Gluten Free Crawler\x27,
            \x27GnowitNewsbot\x27,
            \x27Go-http-client\x27,
            \x27Google-Adwords-Instant\x27,
            \x27Gowikibot\x27,
            \x27GrapeshotCrawler\x27,
            \x27Grobbot\x27,
            \x27HTTrack\x27,
            \x27Hatena\x27,
            \x27IAS crawler\x27,
            \x27ICC-Crawler\x27,
            \x27IndeedBot\x27,
            \x27InterfaxScanBot\x27,
            \x27IstellaBot\x27,
            \x27James BOT\x27,
            \x27Jamie\\\x27s Spider\x27,
            \x27Jetslide\x27,
            \x27Jetty\x27,
            \x27Jugendschutzprogramm-Crawler\x27,
            \x27K7MLWCBot\x27,
            \x27Kemvibot\x27,
            \x27KosmioBot\x27,
            \x27Landau-Media-Spider\x27,
            \x27Laserlikebot\x27,
            \x27Leikibot\x27,
            \x27Linguee Bot\x27,
            \x27LinkArchiver\x27,
            \x27LinkedInBot\x27,
            \x27LivelapBot\x27,
            \x27Luminator-robots\x27,
            \x27Mail.RU_Bot\x27,
            \x27Mastodon\x27,
            \x27MauiBot\x27,
            \x27Mediatoolkitbot\x27,
            \x27MegaIndex\x27,
            \x27MeltwaterNews\x27,
            \x27MetaJobBot\x27,
            \x27MetaURI\x27,
            \x27Miniflux\x27,
            \x27MojeekBot\x27,
            \x27Moreover\x27,
            \x27MuckRack\x27,
            \x27Multiviewbot\x27,
            \x27NING\x27,
            \x27NerdByNature.Bot\x27,
            \x27NetcraftSurveyAgent\x27,
            \x27Netvibes\x27,
            \x27Nimbostratus-Bot\x27,
            \x27Nuzzel\x27,
            \x27Ocarinabot\x27,
            \x27OpenHoseBot\x27,
            \x27OrangeBot\x27,
            \x27OutclicksBot\x27,
            \x27PR-CY.RU\x27,
            \x27PaperLiBot\x27,
            \x27Pcore-HTTP\x27,
            \x27PhantomJS\x27,
            \x27PiplBot\x27,
            \x27PocketParser\x27,
            \x27Primalbot\x27,
            \x27PrivacyAwareBot\x27,
            \x27Pulsepoint\x27,
            \x27Python-urllib\x27,
            \x27Qwantify\x27,
            \x27RankActiveLinkBot\x27,
            \x27RetrevoPageAnalyzer\x27,
            \x27SBL-BOT\x27,
            \x27SEMrushBot\x27,
            \x27SEOkicks\x27,
            \x27SWIMGBot\x27,
            \x27SafeDNSBot\x27,
            \x27SafeSearch microdata crawler\x27,
            \x27ScoutJet\x27,
            \x27Scrapy\x27,
            \x27Screaming Frog SEO Spider\x27,
            \x27SemanticScholarBot\x27,
            \x27SimpleCrawler\x27,
            \x27Siteimprove.com\x27,
            \x27SkypeUriPreview\x27,
            \x27Slack-ImgProxy\x27,
            \x27Slackbot\x27,
            \x27Snacktory\x27,
            \x27SocialRankIOBot\x27,
            \x27Sogou\x27,
            \x27Sonic\x27,
            \x27StorygizeBot\x27,
            \x27SurveyBot\x27,
            \x27Sysomos\x27,
            \x27TangibleeBot\x27,
            \x27TelegramBot\x27,
            \x27Teoma\x27,
            \x27Thinklab\x27,
            \x27TinEye\x27,
            \x27ToutiaoSpider\x27,
            \x27Traackr.com\x27,
            \x27Trove\x27,
            \x27TweetmemeBot\x27,
            \x27Twitterbot\x27,
            \x27Twurly\x27,
            \x27Upflow\x27,
            \x27UptimeRobot\x27,
            \x27UsineNouvelleCrawler\x27,
            \x27Veoozbot\x27,
            \x27WeSEE:Search\x27,
            \x27WhatsApp\x27,
            \x27Xenu Link Sleuth\x27,
            \x27Y!J\x27,
            \x27YaK\x27,
            \x27Yahoo Link Preview\x27,
            \x27Yeti\x27,
            \x27YisouSpider\x27,
            \x27Zabbix\x27,
            \x27ZoominfoBot\x27,
            \x27ZumBot\x27,
            \x27ZuperlistBot\x27,
            \x27^LCC \x27,
            \x27acapbot\x27,
            \x27acoonbot\x27,
            \x27adbeat_bot\x27,
            \x27adscanner\x27,
            \x27aiHitBot\x27,
            \x27antibot\x27,
            \x27arabot\x27,
            \x27archive.org_bot\x27,
            \x27axios\x27,
            \x27backlinkcrawler\x27,
            \x27betaBot\x27,
            \x27bibnum.bnf\x27,
            \x27binlar\x27,
            \x27bitlybot\x27,
            \x27blekkobot\x27,
            \x27blogmuraBot\x27,
            \x27bnf.fr_bot\x27,
            \x27bot-pge.chlooe.com\x27,
            \x27botify\x27,
            \x27brainobot\x27,
            \x27buzzbot\x27,
            \x27cXensebot\x27,
            \x27careerbot\x27,
            \x27centurybot9\x27,
            \x27changedetection\x27,
            \x27check_http\x27,
            \x27citeseerxbot\x27,
            \x27coccoc\x27,
            \x27collection@infegy.com\x27,
            \x27content crawler spider\x27,
            \x27contxbot\x27,
            \x27convera\x27,
            \x27crawler4j\x27,
            \x27curl\x27,
            \x27datagnionbot\x27,
            \x27dcrawl\x27,
            \x27deadlinkchecker\x27,
            \x27discobot\x27,
            \x27domaincrawler\x27,
            \x27dotbot\x27,
            \x27drupact\x27,
            \x27ec2linkfinder\x27,
            \x27edisterbot\x27,
            \x27electricmonk\x27,
            \x27elisabot\x27,
            \x27epicbot\x27,
            \x27eright\x27,
            \x27europarchive.org\x27,
            \x27exabot\x27,
            \x27ezooms\x27,
            \x27filterdb.iss.net\x27,
            \x27findlink\x27,
            \x27findthatfile\x27,
            \x27findxbot\x27,
            \x27fluffy\x27,
            \x27fuelbot\x27,
            \x27g00g1e.net\x27,
            \x27g2reader-bot\x27,
            \x27gnam gnam spider\x27,
            \x27google-xrawler\x27,
            \x27grub.org\x27,
            \x27gslfbot\x27,
            \x27heritrix\x27,
            \x27http_get\x27,
            \x27httpunit\x27,
            \x27ia_archiver\x27,
            \x27ichiro\x27,
            \x27imrbot\x27,
            \x27integromedb\x27,
            \x27intelium_bot\x27,
            \x27ip-web-crawler.com\x27,
            \x27ips-agent\x27,
            \x27iskanie\x27,
            \x27it2media-domain-crawler\x27,
            \x27jyxobot\x27,
            \x27lb-spider\x27,
            \x27libwww\x27,
            \x27linkapediabot\x27,
            \x27linkdex\x27,
            \x27lipperhey\x27,
            \x27lssbot\x27,
            \x27lssrocketcrawler\x27,
            \x27ltx71\x27,
            \x27mappydata\x27,
            \x27memorybot\x27,
            \x27mindUpBot\x27,
            \x27mlbot\x27,
            \x27moatbot\x27,
            \x27msnbot\x27,
            \x27msrbot\x27,
            \x27nerdybot\x27,
            \x27netEstate NE Crawler\x27,
            \x27netresearchserver\x27,
            \x27newsharecounts\x27,
            \x27newspaper\x27,
            \x27niki-bot\x27,
            \x27nutch\x27,
            \x27okhttp\x27,
            \x27omgili\x27,
            \x27openindexspider\x27,
            \x27page2rss\x27,
            \x27panscient\x27,
            \x27phpcrawl\x27,
            \x27pingdom\x27,
            \x27pinterest\x27,
            \x27postrank\x27,
            \x27proximic\x27,
            \x27psbot\x27,
            \x27purebot\x27,
            \x27python-requests\x27,
            \x27redditbot\x27,
            \x27scribdbot\x27,
            \x27seekbot\x27,
            \x27semanticbot\x27,
            \x27sentry\x27,
            \x27seoscanners\x27,
            \x27seznambot\x27,
            \x27sistrix crawler\x27,
            \x27sitebot\x27,
            \x27siteexplorer.info\x27,
            \x27smtbot\x27,
            \x27spbot\x27,
            \x27speedy\x27,
            \x27summify\x27,
            \x27tagoobot\x27,
            \x27toplistbot\x27,
            \x27tracemyfile\x27,
            \x27trendictionbot\x27,
            \x27turnitinbot\x27,
            \x27twengabot\x27,
            \x27um-LN\x27,
            \x27urlappendbot\x27,
            \x27vebidoobot\x27,
            \x27vkShare\x27,
            \x27voilabot\x27,
            \x27wbsearchbot\x27,
            \x27web-archive-net.com.bot\x27,
            \x27webcompanycrawler\x27,
            \x27webmon\x27,
            \x27wget\x27,
            \x27wocbot\x27,
            \x27woobot\x27,
            \x27woriobot\x27,
            \x27wotbox\x27,
            \x27xovibot\x27,
            \x27yacybot\x27,
            \x27yandex.com\x27,
            \x27yanga\x27,
            \x27yoozBot\x27,
            \x27zgrab\x27,
        ],
        \x27do_not_track_internal_ips\x27           => [],
        \x27track_private_ip_ranges\x27             => false,
        \x27link_shortener_url\x27                  => null,
        \x27shortener_email_enable\x27              => false,
        \x27shortener_sms_enable\x27                => true,
        \x27cached_data_timeout\x27                 => 10,
        \x27batch_sleep_time\x27                    => 1,
        \x27batch_campaign_sleep_time\x27           => false,
        \x27transliterate_page_title\x27            => false,
        \x27cors_restrict_domains\x27               => true,
        \x27cors_valid_domains\x27                  => [],
        \x27headers_sts\x27                         => false,
        \x27headers_sts_expire_time\x27             => 60,
        \x27headers_sts_subdomains\x27              => false,
        \x27headers_sts_preload\x27                 => false,
        \x27max_entity_lock_time\x27                => 0,
        \x27default_daterange_filter\x27            => \x27-1 month\x27,
        \x27debug\x27                               => false,
        \x27anonymize_ip_address_in_background\x27  => false,
        \x27rss_notification_url\x27                => \x27\x27,
        \x27motd_url\x27                            => \x27https://mautic.github.io/motd/motd.json\x27,
        \x27motd_cache_path\x27                     => \x27%mautic.cache_path%/motd.json\x27,
        \x27motd_cache_ttl\x27                      => 3600,
        \x27translations_list_url\x27               => \x27https://language-packs.mautic.com/manifest.json\x27,
        \x27translations_fetch_url\x27              => \x27https://language-packs.mautic.com/\x27,
        \x27stats_update_url\x27                    => \x27https://updates.mautic.org/stats/send\x27, // set to empty in config file to disable
        \x27install_source\x27                      => \x27Mautic\x27,
        \x27system_update_url\x27                   => \x27https://api.github.com/repos/mautic/mautic/releases\x27,
        \x27editor_fonts\x27                        => [
            [
                \x27name\x27 => \x27Arial\x27,
                \x27font\x27 => \x27Arial, Helvetica Neue, Helvetica, sans-serif\x27,
            ],
            [
                \x27name\x27 => \x27Bitter\x27,
                \x27font\x27 => \x27Bitter, Georgia, Times, Times New Roman, serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Bitter\x27,
            ],
            [
                \x27name\x27 => \x27Courier New\x27,
                \x27font\x27 => \x27Courier New, Courier, Lucida Sans Typewriter, Lucida Typewriter, monospace\x27,
            ],
            [
                \x27name\x27 => \x27Droid Serif\x27,
                \x27font\x27 => \x27Droid Serif, Georgia, Times, Times New Roman, serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Droid+Serif\x27,
            ],
            [
                \x27name\x27 => \x27Georgia\x27,
                \x27font\x27 => \x27Georgia, Times, Times New Roman, serif\x27,
            ],
            [
                \x27name\x27 => \x27Helvetica\x27,
                \x27font\x27 => \x27Helvetica Neue, Helvetica, Arial, sans-serif\x27,
            ],
            [
                \x27name\x27 => \x27Lato\x27,
                \x27font\x27 => \x27Lato, Tahoma, Verdana, Segoe, sans-serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Lato\x27,
            ],
            [
                \x27name\x27 => \x27Lucida Sans Unicode\x27,
                \x27font\x27 => \x27Lucida Sans Unicode, Lucida Grande, Lucida Sans, Geneva, Verdana, sans-serif\x27,
            ],
            [
                \x27name\x27 => \x27Montserrat\x27,
                \x27font\x27 => \x27Montserrat, Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Montserrat\x27,
            ],
            [
                \x27name\x27 => \x27Open Sans\x27,
                \x27font\x27 => \x27Open Sans, Helvetica Neue, Helvetica, Arial, sans-serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Open+Sans\x27,
            ],
            [
                \x27name\x27 => \x27Roboto\x27,
                \x27font\x27 => \x27Roboto, Tahoma, Verdana, Segoe, sans-serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Roboto\x27,
            ],
            [
                \x27name\x27 => \x27Source Sans Pro\x27,
                \x27font\x27 => \x27Source Sans Pro, Tahoma, Verdana, Segoe, sans-serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Source+Sans+Pro\x27,
            ],
            [
                \x27name\x27 => \x27Tahoma\x27,
                \x27font\x27 => \x27Tahoma, Geneva, Segoe, sans-serif\x27,
            ],
            [
                \x27name\x27 => \x27Times New Roman\x27,
                \x27font\x27 => \x27TimesNewRoman, Times New Roman, Times, Beskerville, Georgia, serif\x27,
            ],
            [
                \x27name\x27 => \x27Trebuchet MS\x27,
                \x27font\x27 => \x27Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif\x27,
            ],
            [
                \x27name\x27 => \x27Ubuntu\x27,
                \x27font\x27 => \x27Ubuntu, Tahoma, Verdana, Segoe, sans-serif\x27,
                \x27url\x27  => \x27https://fonts.googleapis.com/css?family=Ubuntu\x27,
            ],
            [
                \x27name\x27 => \x27Verdana\x27,
                \x27font\x27 => \x27Verdana, Geneva, sans-serif\x27,
            ],
            [
                \x27name\x27 => \x27ヒラギノ角ゴ Pro W3\x27,
                \x27font\x27 => \x27ヒラギノ角ゴ Pro W3, Hiragino Kaku Gothic Pro,Osaka, メイリオ, Meiryo, ＭＳ Ｐゴシック, MS PGothic, sans-serif\x27,
            ],
            [
                \x27name\x27 => \x27メイリオ\x27,
                \x27font\x27 => \x27メイリオ, Meiryo, ＭＳ Ｐゴシック, MS PGothic, ヒラギノ角ゴ Pro W3, Hiragino Kaku Gothic Pro,Osaka, sans-serif\x27,
            ],
        ],
        \x27composer_updates\x27                                        => false,
        \x27redis_primary_only\x27                                      => false,
        Mautic\\CoreBundle\\Shortener\\Shortener::SHORTENER_SERVICE  => null,
        \x27gdpr_user_purge_threshold\x27                               => 1095, // Minimum no. of days a user has to be inactive to get picked up by `mautic:maintenance:cleanup --gdpr`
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
        return "@bundles/CoreBundle/Config/config.php";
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
        return new Source("", "@bundles/CoreBundle/Config/config.php", "/var/www/html/mautic/app/bundles/CoreBundle/Config/config.php");
    }
}
