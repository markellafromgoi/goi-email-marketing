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

/* @bundles/PluginBundle/Integration/AbstractIntegration.php */
class __TwigTemplate_76a986d30c8811683f96d807a9fcb8b0 extends Template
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

namespace Mautic\\PluginBundle\\Integration;

use Doctrine\\ORM\\EntityManager;
use GuzzleHttp\\Client;
use GuzzleHttp\\Handler\\CurlHandler;
use GuzzleHttp\\HandlerStack;
use GuzzleHttp\\RequestOptions;
use Mautic\\CoreBundle\\Entity\\CommonEntity;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Helper\\CacheStorageHelper;
use Mautic\\CoreBundle\\Helper\\EncryptionHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Model\\NotificationModel;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\DoNotContact as DoNotContactModel;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\PluginBundle\\Entity\\Integration;
use Mautic\\PluginBundle\\Entity\\IntegrationEntity;
use Mautic\\PluginBundle\\Entity\\IntegrationEntityRepository;
use Mautic\\PluginBundle\\Event\\PluginIntegrationAuthCallbackUrlEvent;
use Mautic\\PluginBundle\\Event\\PluginIntegrationFormBuildEvent;
use Mautic\\PluginBundle\\Event\\PluginIntegrationFormDisplayEvent;
use Mautic\\PluginBundle\\Event\\PluginIntegrationKeyEvent;
use Mautic\\PluginBundle\\Event\\PluginIntegrationRequestEvent;
use Mautic\\PluginBundle\\Exception\\ApiErrorException;
use Mautic\\PluginBundle\\Helper\\Cleaner;
use Mautic\\PluginBundle\\Helper\\oAuthHelper;
use Mautic\\PluginBundle\\Model\\IntegrationEntityModel;
use Mautic\\PluginBundle\\PluginEvents;
use Psr\\Http\\Message\\ResponseInterface;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormBuilder;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Service\\Attribute\\Required;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @deprecated To be removed in Mautic 6.0. Please use the IntegrationsBundle instead, which is meant to be a drop-in replacement for AbstractIntegration.
 */
abstract class AbstractIntegration implements UnifiedIntegrationInterface
{
    public const FIELD_TYPE_STRING   = \x27string\x27;

    public const FIELD_TYPE_BOOL     = \x27boolean\x27;

    public const FIELD_TYPE_NUMBER   = \x27number\x27;

    public const FIELD_TYPE_DATETIME = \x27datetime\x27;

    public const FIELD_TYPE_DATE     = \x27date\x27;

    protected bool \$coreIntegration = false;

    protected Integration \$settings;

    protected array \$keys = [];

    protected ?CacheStorageHelper \$cache;

    protected ?Request \$request;

    /**
     * Used for notifications.
     *
     * @var \\Doctrine\\ORM\\Tools\\Pagination\\Paginator<\\Mautic\\UserBundle\\Entity\\User>
     */
    protected ?\\Doctrine\\ORM\\Tools\\Pagination\\Paginator \$adminUsers = null;

    protected array \$notifications              = [];

    protected ?string \$lastIntegrationError     = null;

    protected array \$mauticDuplicates           = [];

    protected array \$salesforceIdMapping        = [];

    protected array \$deleteIntegrationEntities  = [];

    protected array \$persistIntegrationEntities = [];

    protected array \$commandParameters = [];
    private \\Closure \$clientFactory;

    public function __construct(
        protected EventDispatcherInterface \$dispatcher,
        CacheStorageHelper \$cacheStorageHelper,
        protected EntityManager \$em,
        protected RequestStack \$requestStack,
        protected RouterInterface \$router,
        protected TranslatorInterface \$translator,
        protected LoggerInterface \$logger,
        protected EncryptionHelper \$encryptionHelper,
        protected LeadModel \$leadModel,
        protected CompanyModel \$companyModel,
        protected PathsHelper \$pathsHelper,
        protected NotificationModel \$notificationModel,
        protected FieldModel \$fieldModel,
        protected IntegrationEntityModel \$integrationEntityModel,
        protected DoNotContactModel \$doNotContact,
        protected FieldsWithUniqueIdentifier \$fieldsWithUniqueIdentifier,
    ) {
        \$this->cache                  = \$cacheStorageHelper->getCache(\$this->getName());
        \$this->request                = (!defined(\x27IN_MAUTIC_CONSOLE\x27)) ? \$requestStack->getCurrentRequest() : null;

        \$this->setClientFactory(fn (array \$options): Client => new Client([
            \x27handler\x27 => HandlerStack::create(new CurlHandler([
                \x27options\x27 => \$options,
            ])),
        ]));
    }

    public function setCommandParameters(array \$params): void
    {
        \$this->commandParameters = \$params;
    }

    /**
     * @return CacheStorageHelper
     */
    public function getCache()
    {
        return \$this->cache;
    }

    /**
     * @return TranslatorInterface
     */
    public function getTranslator()
    {
        return \$this->translator;
    }

    /**
     * @return bool
     */
    public function isCoreIntegration()
    {
        return \$this->coreIntegration;
    }

    /**
     * Determines what priority the integration should have against the other integrations.
     *
     * @return int
     */
    public function getPriority()
    {
        return 9999;
    }

    /**
     * Determines if DNC records should be updated by date or by priority.
     */
    public function updateDncByDate(): bool
    {
        return false;
    }

    /**
     * Returns the name of the social integration that must match the name of the file
     * For example, IcontactIntegration would need Icontact here.
     *
     * @return string
     */
    abstract public function getName();

    /**
     * Name to display for the integration. e.g. iContact  Uses value of getName() by default.
     *
     * @return string
     */
    public function getDisplayName()
    {
        return \$this->getName();
    }

    /**
     * Returns a description shown in the config form.
     *
     * @return string
     */
    public function getDescription()
    {
        return \x27\x27;
    }

    /**
     * Get icon for Integration.
     *
     * @return string
     */
    public function getIcon()
    {
        \$systemPath  = \$this->pathsHelper->getSystemPath(\x27root\x27);
        \$bundlePath  = \$this->pathsHelper->getSystemPath(\x27bundles\x27);
        \$pluginPath  = \$this->pathsHelper->getSystemPath(\x27plugins\x27);
        \$genericIcon = \$bundlePath.\x27/PluginBundle/Assets/img/generic.png\x27;

        \$name   = \$this->getName();
        \$bundle = \$this->settings->getPlugin()->getBundle();
        \$icon   = \$pluginPath.\x27/\x27.\$bundle.\x27/Assets/img/\x27.strtolower(\$name).\x27.png\x27;

        if (file_exists(\$systemPath.\x27/\x27.\$icon)) {
            return \$icon;
        }

        return \$genericIcon;
    }

    /**
     * Get the type of authentication required for this API.  Values can be none, key, oauth2 or callback
     * (will call \$this->authenticationTypeCallback).
     *
     * @return string
     */
    abstract public function getAuthenticationType();

    /**
     * Get if data priority is enabled in the integration or not default is false.
     */
    public function getDataPriority(): bool
    {
        return false;
    }

    /**
     * Get a list of supported features for this integration.
     *
     * Options are:
     *  cloud_storage - Asset remote storage
     *  public_profile - Lead social profile
     *  public_activity - Lead social activity
     *  share_button - Landing page share button
     *  sso_service - SSO using 3rd party service via sso_login and sso_login_check routes
     *  sso_form - SSO using submitted credentials through the login form
     *
     * @return array
     */
    public function getSupportedFeatures()
    {
        return [];
    }

    /**
     * Get a list of tooltips for the specified supported features.
     * This allows you to add detail / informational tooltips to your
     * supported feature checkbox group.
     *
     * Example:
     *  \x27cloud_storage\x27 => \x27mautic.integration.form.features.cloud_storage.tooltip\x27
     *
     * @return array<string, string>
     */
    public function getSupportedFeatureTooltips()
    {
        return [];
    }

    /**
     * Returns the field the integration needs in order to find the user.
     *
     * @return mixed
     */
    public function getIdentifierFields()
    {
        return [];
    }

    /**
     * Allows integration to set a custom form template.
     *
     * @return string
     */
    public function getFormTemplate()
    {
        return \x27@MauticPlugin/Integration/form.html.twig\x27;
    }

    /**
     * Allows integration to set a custom theme folder.
     *
     * @return string
     */
    public function getFormTheme()
    {
        return \x27@MauticPlugin/FormTheme/Integration/layout.html.twig\x27;
    }

    /**
     * Set the social integration entity.
     */
    public function setIntegrationSettings(Integration \$settings): void
    {
        \$this->settings = \$settings;

        \$this->keys = \$this->getDecryptedApiKeys();
    }

    /**
     * Get the social integration entity.
     *
     * @return Integration
     */
    public function getIntegrationSettings()
    {
        return \$this->settings;
    }

    /**
     * Persist settings to the database.
     */
    public function persistIntegrationSettings(): void
    {
        \$this->em->persist(\$this->settings);
        \$this->em->flush();
    }

    /**
     * Merge api keys.
     *
     * @param bool|false \$return Returns the key array rather than setting them
     *
     * @return void|array
     */
    public function mergeApiKeys(\$mergeKeys, \$withKeys = [], \$return = false)
    {
        \$settings = \$this->settings;
        if (empty(\$withKeys)) {
            \$withKeys = \$this->keys;
        }

        foreach (\$withKeys as \$k => \$v) {
            if (!empty(\$mergeKeys[\$k])) {
                \$withKeys[\$k] = \$mergeKeys[\$k];
            }
            unset(\$mergeKeys[\$k]);
        }

        // merge remaining new keys
        \$withKeys = array_merge(\$withKeys, \$mergeKeys);

        if (\$return) {
            \$this->keys = \$this->dispatchIntegrationKeyEvent(
                PluginEvents::PLUGIN_ON_INTEGRATION_KEYS_MERGE,
                \$withKeys
            );

            return \$this->keys;
        }
        \$this->encryptAndSetApiKeys(\$withKeys, \$settings);

        // reset for events that depend on rebuilding auth objects
        \$this->setIntegrationSettings(\$settings);
    }

    /**
     * Encrypts and saves keys to the entity.
     */
    public function encryptAndSetApiKeys(array \$keys, Integration \$entity): void
    {
        \$keys = \$this->dispatchIntegrationKeyEvent(
            PluginEvents::PLUGIN_ON_INTEGRATION_KEYS_ENCRYPT,
            \$keys
        );

        // Update keys
        \$this->keys = array_merge(\$this->keys, \$keys);

        \$encrypted = \$this->encryptApiKeys(\$keys);
        \$entity->setApiKeys(\$encrypted);
    }

    /**
     * Returns already decrypted keys.
     *
     * @return mixed
     */
    public function getKeys()
    {
        return \$this->keys;
    }

    /**
     * Returns decrypted API keys.
     *
     * @param bool \$entity
     *
     * @return array
     */
    public function getDecryptedApiKeys(\$entity = false)
    {
        static \$decryptedKeys = [];

        if (!\$entity) {
            \$entity = \$this->settings;
        }

        \$keys = \$entity->getApiKeys();

        \$serialized = serialize(\$keys);
        if (empty(\$decryptedKeys[\$serialized])) {
            \$decrypted = \$this->decryptApiKeys(\$keys, true);
            if (0 !== count(\$keys) && 0 === count(\$decrypted)) {
                \$decrypted = \$this->decryptApiKeys(\$keys);
                \$this->encryptAndSetApiKeys(\$decrypted, \$entity);
                \$this->em->flush(\$entity);
            }
            \$decryptedKeys[\$serialized] = \$this->dispatchIntegrationKeyEvent(
                PluginEvents::PLUGIN_ON_INTEGRATION_KEYS_DECRYPT,
                \$decrypted
            );
        }

        return \$decryptedKeys[\$serialized];
    }

    /**
     * Encrypts API keys.
     *
     * @return array
     */
    public function encryptApiKeys(array \$keys)
    {
        \$encrypted = [];

        foreach (\$keys as \$name => \$key) {
            \$key              = \$this->encryptionHelper->encrypt(\$key);
            \$encrypted[\$name] = \$key;
        }

        return \$encrypted;
    }

    /**
     * Decrypts API keys.
     *
     * @param bool \$mainDecryptOnly
     *
     * @return array
     */
    public function decryptApiKeys(array \$keys, \$mainDecryptOnly = false)
    {
        \$decrypted = [];

        foreach (\$keys as \$name => \$key) {
            \$key = \$this->encryptionHelper->decrypt(\$key, \$mainDecryptOnly);
            if (false === \$key) {
                continue;
            }
            \$decrypted[\$name] = \$key;
        }

        return \$decrypted;
    }

    /**
     * Get the array key for clientId.
     *
     * @return string
     */
    public function getClientIdKey()
    {
        return match (\$this->getAuthenticationType()) {
            \x27oauth1a\x27 => \x27consumer_id\x27,
            \x27oauth2\x27  => \x27client_id\x27,
            \x27key\x27     => \x27key\x27,
            default   => \x27\x27,
        };
    }

    /**
     * Get the array key for client secret.
     *
     * @return string
     */
    public function getClientSecretKey()
    {
        return match (\$this->getAuthenticationType()) {
            \x27oauth1a\x27 => \x27consumer_secret\x27,
            \x27oauth2\x27  => \x27client_secret\x27,
            \x27basic\x27   => \x27password\x27,
            default   => \x27\x27,
        };
    }

    /**
     * Array of keys to mask in the config form.
     *
     * @return array
     */
    public function getSecretKeys()
    {
        return [\$this->getClientSecretKey()];
    }

    /**
     * Get the array key for the auth token.
     *
     * @return string
     */
    public function getAuthTokenKey()
    {
        return match (\$this->getAuthenticationType()) {
            \x27oauth2\x27  => \x27access_token\x27,
            \x27oauth1a\x27 => \x27oauth_token\x27,
            default   => \x27\x27,
        };
    }

    /**
     * Get the keys for the refresh token and expiry.
     *
     * @return array
     */
    public function getRefreshTokenKeys()
    {
        return [];
    }

    /**
     * Get a list of keys required to make an API call.  Examples are key, clientId, clientSecret.
     *
     * @return array
     */
    public function getRequiredKeyFields()
    {
        return match (\$this->getAuthenticationType()) {
            \x27oauth1a\x27 => [
                \x27consumer_id\x27     => \x27mautic.integration.keyfield.consumerid\x27,
                \x27consumer_secret\x27 => \x27mautic.integration.keyfield.consumersecret\x27,
            ],
            \x27oauth2\x27 => [
                \x27client_id\x27     => \x27mautic.integration.keyfield.clientid\x27,
                \x27client_secret\x27 => \x27mautic.integration.keyfield.clientsecret\x27,
            ],
            \x27key\x27 => [
                \x27key\x27 => \x27mautic.integration.keyfield.api\x27,
            ],
            \x27basic\x27 => [
                \x27username\x27 => \x27mautic.integration.keyfield.username\x27,
                \x27password\x27 => \x27mautic.integration.keyfield.password\x27,
            ],
            default => [],
        };
    }

    /**
     * Extract the tokens returned by the oauth callback.
     *
     * @param string \$data
     * @param bool   \$postAuthorization
     *
     * @return mixed
     */
    public function parseCallbackResponse(\$data, \$postAuthorization = false)
    {
        // remove control characters that will break json_decode from parsing
        \$data = preg_replace(\x27/[[:cntrl:]]/\x27, \x27\x27, \$data);
        if (!\$parsed = json_decode(\$data, true)) {
            parse_str(\$data, \$parsed);
        }

        return \$parsed;
    }

    /**
     * Generic error parser.
     *
     * @return string|mixed[]
     */
    public function getErrorsFromResponse(\$response)
    {
        if (is_object(\$response)) {
            if (!empty(\$response->errors)) {
                \$errors = [];
                foreach (\$response->errors as \$e) {
                    \$errors[] = \$e->message;
                }

                return implode(\x27; \x27, \$errors);
            } elseif (!empty(\$response->error->message)) {
                return \$response->error->message;
            }

            return (string) \$response;
        } elseif (is_array(\$response)) {
            if (isset(\$response[\x27error_description\x27])) {
                return \$response[\x27error_description\x27];
            } elseif (isset(\$response[\x27error\x27])) {
                if (is_array(\$response[\x27error\x27])) {
                    return \$response[\x27error\x27][\x27message\x27] ?? implode(\x27, \x27, \$response[\x27error\x27]);
                }

                return \$response[\x27error\x27];
            } elseif (isset(\$response[\x27errors\x27])) {
                \$errors = [];
                foreach (\$response[\x27errors\x27] as \$err) {
                    if (is_array(\$err)) {
                        if (isset(\$err[\x27message\x27])) {
                            \$errors[] = \$err[\x27message\x27];
                        } else {
                            \$errors[] = implode(\x27, \x27, \$err);
                        }
                    } else {
                        \$errors[] = \$err;
                    }
                }

                return implode(\x27; \x27, \$errors);
            }

            return \$response;
        }

        return \$response;
    }

    /**
     * Make a basic call using cURL to get the data.
     *
     * @param string \$url
     * @param array  \$parameters
     * @param string \$method
     * @param array  \$settings   Set \$settings[\x27return_raw\x27] to receive a ResponseInterface
     *
     * @return mixed|string|ResponseInterface
     */
    public function makeRequest(\$url, \$parameters = [], \$method = \x27GET\x27, \$settings = [])
    {
        // If not authorizing the session itself, check isAuthorized which will refresh tokens if applicable
        if (empty(\$settings[\x27authorize_session\x27])) {
            \$this->isAuthorized();
        }

        \$method   = strtoupper(\$method);
        \$authType = (empty(\$settings[\x27auth_type\x27])) ? \$this->getAuthenticationType() : \$settings[\x27auth_type\x27];

        [\$parameters, \$headers] = \$this->prepareRequest(\$url, \$parameters, \$method, \$settings, \$authType);

        if (empty(\$settings[\x27ignore_event_dispatch\x27])) {
            \$event = \$this->dispatcher->dispatch(
                new PluginIntegrationRequestEvent(\$this, \$url, \$parameters, \$headers, \$method, \$settings, \$authType),
                PluginEvents::PLUGIN_ON_INTEGRATION_REQUEST
            );

            \$headers    = \$event->getHeaders();
            \$parameters = \$event->getParameters();
        }

        if (!isset(\$settings[\x27query\x27])) {
            \$settings[\x27query\x27] = [];
        }

        if (isset(\$parameters[\x27append_to_query\x27])) {
            \$settings[\x27query\x27] = array_merge(
                \$settings[\x27query\x27],
                \$parameters[\x27append_to_query\x27]
            );

            unset(\$parameters[\x27append_to_query\x27]);
        }

        if (isset(\$parameters[\x27post_append_to_query\x27])) {
            \$postAppend = \$parameters[\x27post_append_to_query\x27];
            unset(\$parameters[\x27post_append_to_query\x27]);
        }

        if (!\$this->isConfigured()) {
            return [
                \x27error\x27 => [
                    \x27message\x27 => \$this->translator->trans(
                        \x27mautic.integration.missingkeys\x27
                    ),
                ],
            ];
        }

        if (\x27GET\x27 == \$method && !empty(\$parameters)) {
            \$parameters = array_merge(\$settings[\x27query\x27], \$parameters);
            \$query      = http_build_query(\$parameters);
            \$url .= (!str_contains(\$url, \x27?\x27)) ? \x27?\x27.\$query : \x27&\x27.\$query;
        } elseif (!empty(\$settings[\x27query\x27])) {
            \$query = http_build_query(\$settings[\x27query\x27]);
            \$url .= (!str_contains(\$url, \x27?\x27)) ? \x27?\x27.\$query : \x27&\x27.\$query;
        }

        if (isset(\$postAppend)) {
            \$url .= \$postAppend;
        }

        // Check for custom content-type header
        if (!empty(\$settings[\x27content_type\x27])) {
            \$settings[\x27encoding_headers_set\x27] = true;
            \$headers[]                        = \"Content-Type: {\$settings[\x27content_type\x27]}\";
        }

        if (\x27GET\x27 !== \$method) {
            if (!empty(\$parameters)) {
                if (\x27oauth1a\x27 == \$authType) {
                    \$parameters = http_build_query(\$parameters);
                }
                if (!empty(\$settings[\x27encode_parameters\x27])) {
                    if (\x27json\x27 == \$settings[\x27encode_parameters\x27]) {
                        // encode the arguments as JSON
                        \$parameters = json_encode(\$parameters);
                        if (empty(\$settings[\x27encoding_headers_set\x27])) {
                            \$headers[] = \x27Content-Type: application/json\x27;
                        }
                    }
                }
            } elseif (isset(\$settings[\x27post_data\x27])) {
                \$parameters = \$settings[\x27post_data\x27];
            }
        }

        /**
         * Set some cURL settings for backward compatibility
         * https://docs.guzzlephp.org/en/latest/faq.html?highlight=curl#how-can-i-add-custom-curl-options.
         */
        \$options = [
            CURLOPT_HEADER         => 1,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_FOLLOWLOCATION => 0,
            CURLOPT_REFERER        => \$this->getRefererUrl(),
            CURLOPT_USERAGENT      => \$this->getUserAgent(),
        ];

        if (isset(\$settings[\x27curl_options\x27]) && is_array(\$settings[\x27curl_options\x27])) {
            \$options = \$settings[\x27curl_options\x27] + \$options;
        }

        if (isset(\$settings[\x27ssl_verifypeer\x27])) {
            \$options[CURLOPT_SSL_VERIFYPEER] = \$settings[\x27ssl_verifypeer\x27];
        }

        \$client = \$this->makeHttpClient(\$options);

        \$parseHeaders = (isset(\$settings[\x27headers\x27])) ? array_merge(\$headers, \$settings[\x27headers\x27]) : \$headers;
        // HTTP library requires that headers are in key => value pairs
        \$headers = [];
        if (is_array(\$parseHeaders)) {
            foreach (\$parseHeaders as \$key => \$value) {
                // Ignore string keys which assume it is already parsed and avoids splitting up a value that includes colons (such as a date/time)
                if (!is_string(\$key) && str_contains(\$value, \x27:\x27)) {
                    [\$key, \$value]     = explode(\x27:\x27, \$value);
                    \$key               = trim(\$key);
                    \$value             = trim(\$value);
                }

                \$headers[\$key] = \$value;
            }
        }

        try {
            \$timeout = (isset(\$settings[\x27request_timeout\x27])) ? (int) \$settings[\x27request_timeout\x27] : 10;
            switch (\$method) {
                case \x27GET\x27:
                    \$result = \$client->get(\$url, [
                        RequestOptions::HEADERS => \$headers,
                        RequestOptions::TIMEOUT => \$timeout,
                    ]);
                    break;
                case \x27POST\x27:
                case \x27PUT\x27:
                case \x27PATCH\x27:
                    \$payloadKey = is_string(\$parameters) ? RequestOptions::BODY : RequestOptions::FORM_PARAMS;
                    \$result     = \$client->request(\$method, \$url, [
                        \$payloadKey             => \$parameters,
                        RequestOptions::HEADERS => \$headers,
                        RequestOptions::TIMEOUT => \$timeout,
                    ]);
                    break;
                case \x27DELETE\x27:
                    \$result = \$client->delete(\$url, [
                        RequestOptions::HEADERS => \$headers,
                        RequestOptions::TIMEOUT => \$timeout,
                    ]);
                    break;
            }
        } catch (\\GuzzleHttp\\Exception\\RequestException \$exception) {
            if (!empty(\$settings[\x27return_raw\x27])) {
                return \$exception->getResponse();
            }

            return [
                \x27error\x27 => [
                    \x27message\x27 => \$exception->getResponse()->getBody()->getContents(),
                    \x27code\x27    => \$exception->getCode(),
                ],
            ];
        }
        if (empty(\$settings[\x27ignore_event_dispatch\x27])) {
            \$event->setResponse(\$result);
            \$this->dispatcher->dispatch(
                \$event,
                PluginEvents::PLUGIN_ON_INTEGRATION_RESPONSE
            );
        }
        if (!empty(\$settings[\x27return_raw\x27])) {
            return \$result;
        }

        return \$this->parseCallbackResponse(\$result->getBody(), !empty(\$settings[\x27authorize_session\x27]));
    }

    /**
     * @param bool \$persist
     */
    public function createIntegrationEntity(
        \$integrationEntity,
        \$integrationEntityId,
        \$internalEntity,
        \$internalEntityId,
        ?array \$internal = null,
        \$persist = true,
    ): ?IntegrationEntity {
        \$date = (defined(\x27MAUTIC_DATE_MODIFIED_OVERRIDE\x27)) ? \\DateTime::createFromFormat(\x27U\x27, MAUTIC_DATE_MODIFIED_OVERRIDE)
            : new \\DateTime();
        \$entity = new IntegrationEntity();
        \$entity->setDateAdded(\$date)
            ->setLastSyncDate(\$date)
            ->setIntegration(\$this->getName())
            ->setIntegrationEntity(\$integrationEntity)
            ->setIntegrationEntityId(\$integrationEntityId)
            ->setInternalEntity(\$internalEntity)
            ->setInternal(\$internal)
            ->setInternalEntityId(\$internalEntityId);

        if (\$persist) {
            \$this->em->getRepository(IntegrationEntity::class)->saveEntity(\$entity);
        }

        return \$entity;
    }

    /**
     * @return IntegrationEntityRepository
     */
    public function getIntegrationEntityRepository()
    {
        return \$this->em->getRepository(IntegrationEntity::class);
    }

    /**
     * Method to prepare the request parameters. Builds array of headers and parameters.
     *
     * @return array
     */
    public function prepareRequest(\$url, \$parameters, \$method, \$settings, \$authType)
    {
        \$clientIdKey     = \$this->getClientIdKey();
        \$clientSecretKey = \$this->getClientSecretKey();
        \$authTokenKey    = \$this->getAuthTokenKey();
        \$authToken       = \x27\x27;
        if (isset(\$settings[\x27override_auth_token\x27])) {
            \$authToken = \$settings[\x27override_auth_token\x27];
        } elseif (isset(\$this->keys[\$authTokenKey])) {
            \$authToken = \$this->keys[\$authTokenKey];
        }

        // Override token parameter key if neede
        if (!empty(\$settings[\$authTokenKey])) {
            \$authTokenKey = \$settings[\$authTokenKey];
        }

        \$headers = [];

        if (!empty(\$settings[\x27authorize_session\x27])) {
            switch (\$authType) {
                case \x27oauth1a\x27:
                    \$requestTokenUrl = \$this->getRequestTokenUrl();
                    if (!array_key_exists(\x27append_callback\x27, \$settings) && !empty(\$requestTokenUrl)) {
                        \$settings[\x27append_callback\x27] = false;
                    }
                    \$oauthHelper = new oAuthHelper(\$this, \$this->request, \$settings);
                    \$headers     = \$oauthHelper->getAuthorizationHeader(\$url, \$parameters, \$method);
                    break;
                case \x27oauth2\x27:
                    if (\$bearerToken = \$this->getBearerToken(true)) {
                        \$headers = [
                            \"Authorization: Basic {\$bearerToken}\",
                            \x27Content-Type: application/x-www-form-urlencoded;charset=UTF-8\x27,
                        ];
                        \$parameters[\x27grant_type\x27] = \x27client_credentials\x27;
                    } else {
                        \$defaultGrantType = (!empty(\$settings[\x27refresh_token\x27])) ? \x27refresh_token\x27
                            : \x27authorization_code\x27;
                        \$grantType = (!isset(\$settings[\x27grant_type\x27])) ? \$defaultGrantType
                            : \$settings[\x27grant_type\x27];

                        \$useClientIdKey     = (empty(\$settings[\$clientIdKey])) ? \$clientIdKey : \$settings[\$clientIdKey];
                        \$useClientSecretKey = (empty(\$settings[\$clientSecretKey])) ? \$clientSecretKey
                            : \$settings[\$clientSecretKey];
                        \$parameters = array_merge(
                            \$parameters,
                            [
                                \$useClientIdKey     => \$this->keys[\$clientIdKey],
                                \$useClientSecretKey => \$this->keys[\$clientSecretKey] ?? \x27\x27,
                                \x27grant_type\x27        => \$grantType,
                            ]
                        );

                        if (!empty(\$settings[\x27refresh_token\x27]) && !empty(\$this->keys[\$settings[\x27refresh_token\x27]])) {
                            \$parameters[\$settings[\x27refresh_token\x27]] = \$this->keys[\$settings[\x27refresh_token\x27]];
                        }

                        if (\x27authorization_code\x27 === \$grantType) {
                            \$parameters[\x27code\x27] = \$this->request->get(\x27code\x27);
                        }
                        if (empty(\$settings[\x27ignore_redirecturi\x27])) {
                            \$callback                   = \$this->getAuthCallbackUrl();
                            \$parameters[\x27redirect_uri\x27] = \$callback;
                        }
                    }
                    break;
            }
        } else {
            switch (\$authType) {
                case \x27basic\x27:
                    \$headers = [
                        \x27Authorization\x27 => \x27Basic \x27.base64_encode(\$this->keys[\x27username\x27].\x27:\x27.\$this->keys[\x27password\x27]),
                    ];
                    break;
                case \x27oauth1a\x27:
                    \$oauthHelper = new oAuthHelper(\$this, \$this->request, \$settings);
                    \$headers     = \$oauthHelper->getAuthorizationHeader(\$url, \$parameters, \$method);
                    break;
                case \x27oauth2\x27:
                    if (\$bearerToken = \$this->getBearerToken()) {
                        \$headers = [
                            \"Authorization: Bearer {\$bearerToken}\",
                            // \"Content-Type: application/x-www-form-urlencoded;charset=UTF-8\"
                        ];
                    } else {
                        if (!empty(\$settings[\x27append_auth_token\x27])) {
                            // Workaround because \$settings cannot be manipulated here
                            \$parameters[\x27append_to_query\x27] = [
                                \$authTokenKey => \$authToken,
                            ];
                        } else {
                            \$parameters[\$authTokenKey] = \$authToken;
                        }

                        \$headers = [
                            \"oauth-token: \$authTokenKey\",
                            \"Authorization: OAuth {\$authToken}\",
                        ];
                    }
                    break;
                case \x27key\x27:
                    \$parameters[\$authTokenKey] = \$authToken;
                    break;
            }
        }

        return [\$parameters, \$headers];
    }

    /**
     * Generate the auth login URL.  Note that if oauth2, response_type=code is assumed.  If this is not the case,
     * override this function.
     *
     * @return string
     */
    public function getAuthLoginUrl()
    {
        \$authType = \$this->getAuthenticationType();

        if (\x27oauth2\x27 == \$authType) {
            \$callback    = \$this->getAuthCallbackUrl();
            \$clientIdKey = \$this->getClientIdKey();
            \$state       = \$this->getAuthLoginState();
            \$url         = \$this->getAuthenticationUrl()
                .\x27?client_id=\x27.\$this->keys[\$clientIdKey]
                .\x27&response_type=code\x27
                .\x27&redirect_uri=\x27.urlencode(\$callback)
                .\x27&state=\x27.\$state;

            if (\$scope = \$this->getAuthScope()) {
                \$url .= \x27&scope=\x27.urlencode(\$scope);
            }

            if (\$this->requestStack->getCurrentRequest()?->hasSession()) {
                \$this->requestStack->getSession()->set(\$this->getName().\x27_csrf_token\x27, \$state);
            }

            return \$url;
        }

        return \$this->router->generate(
            \x27mautic_integration_auth_callback\x27,
            [\x27integration\x27 => \$this->getName()]
        );
    }

    /**
     * State variable to append to login url (usually used in oAuth flows).
     *
     * @return string
     */
    public function getAuthLoginState()
    {
        return hash(\x27sha1\x27, uniqid(mt_rand()));
    }

    /**
     * Get the scope for auth flows.
     *
     * @return string
     */
    public function getAuthScope()
    {
        return \x27\x27;
    }

    /**
     * Gets the URL for the built in oauth callback.
     *
     * @return string
     */
    public function getAuthCallbackUrl()
    {
        \$defaultUrl = \$this->router->generate(
            \x27mautic_integration_auth_callback\x27,
            [\x27integration\x27 => \$this->getName()],
            UrlGeneratorInterface::ABSOLUTE_URL // absolute
        );

        /** @var PluginIntegrationAuthCallbackUrlEvent \$event */
        \$event = \$this->dispatcher->dispatch(
            new PluginIntegrationAuthCallbackUrlEvent(\$this, \$defaultUrl),
            PluginEvents::PLUGIN_ON_INTEGRATION_GET_AUTH_CALLBACK_URL
        );

        return \$event->getCallbackUrl();
    }

    /**
     * Retrieves and stores tokens returned from oAuthLogin.
     *
     * @param mixed[] \$settings
     * @param mixed[] \$parameters
     *
     * @return bool|string false if no error; otherwise the error string
     *
     * @throws ApiErrorException if OAuth2 state does not match
     */
    public function authCallback(\$settings = [], \$parameters = [])
    {
        \$authType = \$this->getAuthenticationType();

        switch (\$authType) {
            case \x27oauth2\x27:
                if (\$this->requestStack->getCurrentRequest()?->hasSession()) {
                    \$state      = \$this->requestStack->getSession()->get(\$this->getName().\x27_csrf_token\x27, false);
                    \$givenState = (\$this->request->isXmlHttpRequest()) ? \$this->request->request->get(\x27state\x27) : \$this->request->get(\x27state\x27);

                    if (\$state && \$state !== \$givenState) {
                        \$this->requestStack->getSession()->remove(\$this->getName().\x27_csrf_token\x27);
                        throw new ApiErrorException(\$this->translator->trans(\x27mautic.integration.auth.invalid.state\x27));
                    }
                }

                if (!empty(\$settings[\x27use_refresh_token\x27])) {
                    // Try refresh token
                    \$refreshTokenKeys = \$this->getRefreshTokenKeys();

                    if (!empty(\$refreshTokenKeys)) {
                        [\$refreshTokenKey, \$expiryKey] = \$refreshTokenKeys;

                        \$settings[\x27refresh_token\x27] = \$refreshTokenKey;
                    }
                }
                break;

            case \x27oauth1a\x27:
                // After getting request_token and authorizing, post back to access_token
                \$settings[\x27append_callback\x27]  = true;
                \$settings[\x27include_verifier\x27] = true;

                // Get request token returned from Twitter and submit it to get access_token
                \$settings[\x27request_token\x27] = (\$this->request) ? \$this->request->get(\x27oauth_token\x27) : \x27\x27;

                break;
        }

        \$settings[\x27authorize_session\x27] = true;

        \$method = (!isset(\$settings[\x27method\x27])) ? \x27POST\x27 : \$settings[\x27method\x27];
        \$data   = \$this->makeRequest(\$this->getAccessTokenUrl(), \$parameters, \$method, \$settings);

        return \$this->extractAuthKeys(\$data);
    }

    /**
     * Extacts the auth keys from response and saves entity.
     *
     * @return bool|string false if no error; otherwise the error string
     */
    public function extractAuthKeys(\$data, \$tokenOverride = null)
    {
        // check to see if an entity exists
        \$entity = \$this->getIntegrationSettings();
        if (null == \$entity) {
            \$entity = new Integration();
            \$entity->setName(\$this->getName());
        }
        // Prepare the keys for extraction such as renaming, setting expiry, etc
        \$data = \$this->prepareResponseForExtraction(\$data);

        // parse the response
        \$authTokenKey = \$tokenOverride ?: \$this->getAuthTokenKey();
        if (is_array(\$data) && isset(\$data[\$authTokenKey])) {
            \$keys      = \$this->mergeApiKeys(\$data, null, true);
            \$encrypted = \$this->encryptApiKeys(\$keys);
            \$entity->setApiKeys(\$encrypted);

            if (\$this->requestStack->getCurrentRequest()?->hasSession()) {
                \$this->requestStack->getSession()->set(\$this->getName().\x27_tokenResponse\x27, \$data);
            }

            \$error = false;
        } elseif (is_array(\$data) && isset(\$data[\x27access_token\x27])) {
            if (\$this->requestStack->getCurrentRequest()?->hasSession()) {
                \$this->requestStack->getSession()->set(\$this->getName().\x27_tokenResponse\x27, \$data);
            }
            \$error = false;
        } else {
            \$error = \$this->getErrorsFromResponse(\$data);
            if (empty(\$error)) {
                \$error = \$this->translator->trans(
                    \x27mautic.integration.error.genericerror\x27,
                    [],
                    \x27flashes\x27
                );
            }
        }

        // save the data
        \$this->em->persist(\$entity);
        \$this->em->flush();

        \$this->setIntegrationSettings(\$entity);

        return \$error;
    }

    /**
     * Called in extractAuthKeys before key comparison begins to give opportunity to set expiry, rename keys, etc.
     *
     * @return mixed
     */
    public function prepareResponseForExtraction(\$data)
    {
        return \$data;
    }

    /**
     * Checks to see if the integration is configured by checking that required keys are populated.
     */
    public function isConfigured(): bool
    {
        \$requiredTokens = \$this->getRequiredKeyFields();
        foreach (\$requiredTokens as \$token => \$label) {
            if (empty(\$this->keys[\$token])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Checks if an integration is authorized and/or authorizes the request.
     *
     * @return bool
     */
    public function isAuthorized()
    {
        if (!\$this->isConfigured()) {
            return false;
        }

        \$type         = \$this->getAuthenticationType();
        \$authTokenKey = \$this->getAuthTokenKey();

        switch (\$type) {
            case \x27oauth1a\x27:
            case \x27oauth2\x27:
                \$refreshTokenKeys = \$this->getRefreshTokenKeys();
                if (!isset(\$this->keys[\$authTokenKey])) {
                    \$valid = false;
                } elseif (!empty(\$refreshTokenKeys)) {
                    [\$refreshTokenKey, \$expiryKey] = \$refreshTokenKeys;
                    if (!empty(\$this->keys[\$refreshTokenKey]) && !empty(\$expiryKey) && isset(\$this->keys[\$expiryKey])
                        && time() > \$this->keys[\$expiryKey]
                    ) {
                        // token has expired so try to refresh it
                        \$error = \$this->authCallback([\x27refresh_token\x27 => \$refreshTokenKey]);
                        \$valid = (empty(\$error));
                    } else {
                        // The refresh token doesn\x27t have an expiry so the integration will have to check for expired sessions and request new token
                        \$valid = true;
                    }
                } else {
                    \$valid = true;
                }
                break;
            case \x27key\x27:
                \$valid = isset(\$this->keys[\x27api_key\x27]);
                break;
            case \x27rest\x27:
                \$valid = isset(\$this->keys[\$authTokenKey]);
                break;
            case \x27basic\x27:
                \$valid = (!empty(\$this->keys[\x27username\x27]) && !empty(\$this->keys[\x27password\x27]));
                break;
            default:
                \$valid = true;
                break;
        }

        return \$valid;
    }

    /**
     * Get the URL required to obtain an oauth2 access token.
     *
     * @return string
     */
    public function getAccessTokenUrl()
    {
        return \x27\x27;
    }

    /**
     * Get the authentication/login URL for oauth2 access.
     *
     * @return string
     */
    public function getAuthenticationUrl()
    {
        return \x27\x27;
    }

    /**
     * Get request token for oauth1a authorization request.
     *
     * @param array \$settings
     *
     * @return mixed|string
     */
    public function getRequestToken(\$settings = [])
    {
        // Child classes can easily pass in custom settings this way
        \$settings = array_merge(
            [\x27authorize_session\x27 => true, \x27append_callback\x27 => false, \x27ssl_verifypeer\x27 => true],
            \$settings
        );

        // init result to empty string
        \$result = \x27\x27;

        \$url = \$this->getRequestTokenUrl();
        if (!empty(\$url)) {
            \$result = \$this->makeRequest(
                \$url,
                [],
                \x27POST\x27,
                \$settings
            );
        }

        return \$result;
    }

    /**
     * Url to post in order to get the request token if required; leave empty if not required.
     *
     * @return string
     */
    public function getRequestTokenUrl()
    {
        return \x27\x27;
    }

    /**
     * Generate a bearer token.
     *
     * @return string
     */
    public function getBearerToken(\$inAuthorization = false)
    {
        return \x27\x27;
    }

    /**
     * Get an array of public activity.
     *
     * @return array|void
     */
    public function getPublicActivity(\$identifier, &\$socialCache)
    {
        return [];
    }

    /**
     * Get an array of public data.
     *
     * @return mixed[]|void
     */
    public function getUserData(\$identifier, &\$socialCache)
    {
        return [];
    }

    /**
     * Generates current URL to set as referer for curl calls.
     */
    protected function getRefererUrl(): ?string
    {
        return (\$this->request) ? \$this->request->getRequestUri() : null;
    }

    /**
     * Generate a user agent string.
     *
     * @return string
     */
    protected function getUserAgent()
    {
        return (\$this->request) ? \$this->request->server->get(\x27HTTP_USER_AGENT\x27) : null;
    }

    /**
     * Get a list of available fields from the connecting API.
     *
     * @param mixed[] \$settings
     *
     * @return mixed[]
     */
    public function getAvailableLeadFields(array \$settings = []): array
    {
        if (empty(\$settings[\x27ignore_field_cache\x27])) {
            \$cacheSuffix = \$settings[\x27cache_suffix\x27] ?? \x27\x27;
            if (\$fields = \$this->cache->get(\x27leadFields\x27.\$cacheSuffix)) {
                return \$fields;
            }
        }

        return [];
    }

    /**
     * @return array
     */
    public function cleanUpFields(Integration \$entity, array \$mauticLeadFields, array \$mauticCompanyFields)
    {
        \$featureSettings        = \$entity->getFeatureSettings();
        \$submittedFields        = \$featureSettings[\x27leadFields\x27] ?? [];
        \$submittedCompanyFields = \$featureSettings[\x27companyFields\x27] ?? [];
        \$submittedObjects       = \$featureSettings[\x27objects\x27] ?? [];
        \$missingRequiredFields  = [];

        // add special case in order to prevent it from being removed
        \$mauticLeadFields[\x27mauticContactId\x27]                   = \x27\x27;
        \$mauticLeadFields[\x27mauticContactTimelineLink\x27]         = \x27\x27;
        \$mauticLeadFields[\x27mauticContactIsContactableByEmail\x27] = \x27\x27;

        // make sure now non-existent aren\x27t saved
        \$settings = [
            \x27ignore_field_cache\x27 => false,
        ];
        \$settings[\x27feature_settings\x27][\x27objects\x27] = \$submittedObjects;
        \$availableIntegrationFields              = \$this->getAvailableLeadFields(\$settings);
        \$leadFields                              = [];

        /**
         * @param \$mappedFields
         * @param \$integrationFields
         * @param \$mauticFields
         * @param \$fieldType
         */
        \$cleanup = function (&\$mappedFields, \$integrationFields, \$mauticFields, \$fieldType) use (&\$missingRequiredFields, &\$featureSettings): void {
            \$updateKey    = (\x27companyFields\x27 === \$fieldType) ? \x27update_mautic_company\x27 : \x27update_mautic\x27;
            \$removeFields = array_keys(array_diff_key(\$mappedFields, \$integrationFields));

            // Find all the mapped fields that no longer exist in Mautic
            if (\$nonExistentFields = array_diff(\$mappedFields, array_keys(\$mauticFields))) {
                // Remove those fields
                \$removeFields = array_merge(\$removeFields, array_keys(\$nonExistentFields));
            }

            foreach (\$removeFields as \$field) {
                unset(\$mappedFields[\$field]);

                if (isset(\$featureSettings[\$updateKey])) {
                    unset(\$featureSettings[\$updateKey][\$field]);
                }
            }

            // Check that the remaining fields have an updateKey set
            foreach (\$mappedFields as \$field => \$mauticField) {
                if (!isset(\$featureSettings[\$updateKey][\$field])) {
                    // Assume it\x27s mapped to Mautic
                    \$featureSettings[\$updateKey][\$field] = 1;
                }
            }

            // Check if required fields are missing
            \$required = \$this->getRequiredFields(\$integrationFields, \$fieldType);
            if (array_diff_key(\$required, \$mappedFields)) {
                \$missingRequiredFields[\$fieldType] = true;
            }
        };

        if (\$submittedObjects) {
            if (in_array(\x27company\x27, \$submittedObjects)) {
                // special handling for company fields
                if (isset(\$availableIntegrationFields[\x27company\x27])) {
                    \$cleanup(\$submittedCompanyFields, \$availableIntegrationFields[\x27company\x27], \$mauticCompanyFields, \x27companyFields\x27);
                    \$featureSettings[\x27companyFields\x27] = \$submittedCompanyFields;
                    unset(\$availableIntegrationFields[\x27company\x27]);
                }
            }

            // Rest of the objects are merged and assumed to be leadFields
            // BC compatibility If extends fields to objects - 0 === contacts
            if (isset(\$availableIntegrationFields[0])) {
                \$leadFields = array_merge(\$leadFields, \$availableIntegrationFields[0]);
            }

            foreach (\$submittedObjects as \$object) {
                if (isset(\$availableIntegrationFields[\$object])) {
                    \$leadFields = array_merge(\$leadFields, \$availableIntegrationFields[\$object]);
                }
            }
        } else {
            // Cleanup assuming there are no objects as keys
            \$leadFields = \$availableIntegrationFields;
        }

        if (!empty(\$leadFields)) {
            \$cleanup(\$submittedFields, \$leadFields, \$mauticLeadFields, \x27leadFields\x27);
            \$featureSettings[\x27leadFields\x27] = \$submittedFields;
        }

        \$entity->setFeatureSettings(\$featureSettings);

        return \$missingRequiredFields;
    }

    /**
     * @param string \$fieldType
     *
     * @return array
     */
    public function getRequiredFields(array \$fields, \$fieldType = \x27\x27)
    {
        // use \$fieldType to determine if email should be required. we use email as unique identifier for contacts only,
        // if any other fieldType use integrations own field types
        \$requiredFields = [];
        foreach (\$fields as \$field => \$details) {
            if (\x27leadFields\x27 === \$fieldType) {
                if ((is_array(\$details) && !empty(\$details[\x27required\x27])) || \x27email\x27 === \$field
                    || (isset(\$details[\x27optionLabel\x27])
                        && \x27email\x27 == strtolower(
                            \$details[\x27optionLabel\x27]
                        ))
                ) {
                    \$requiredFields[\$field] = \$field;
                }
            } else {
                if (is_array(\$details) && !empty(\$details[\x27required\x27])
                ) {
                    \$requiredFields[\$field] = \$field;
                }
            }
        }

        return \$requiredFields;
    }

    /**
     * Match lead data with integration fields.
     *
     * @param Lead|mixed[] \$lead
     * @param mixed[]      \$config
     *
     * @return mixed[]
     */
    public function populateLeadData(\$lead, \$config = [])
    {
        if (!isset(\$config[\x27leadFields\x27])) {
            \$config = \$this->mergeConfigToFeatureSettings(\$config);

            if (empty(\$config[\x27leadFields\x27])) {
                return [];
            }
        }

        if (\$lead instanceof Lead) {
            \$fields = \$lead->getProfileFields();
            \$leadId = \$lead->getId();
        } else {
            \$fields = \$lead;
            \$leadId = \$lead[\x27id\x27];
        }

        \$object          = \$config[\x27object\x27] ?? null;
        \$leadFields      = \$config[\x27leadFields\x27];
        \$availableFields = \$this->getAvailableLeadFields(\$config);

        if (\$object) {
            \$availableFields = \$availableFields[\$config[\x27object\x27]];
        } else {
            \$availableFields = \$availableFields[0] ?? \$availableFields;
        }

        \$unknown = \$this->translator->trans(\x27mautic.integration.form.lead.unknown\x27);
        \$matched = [];

        foreach (\$availableFields as \$key => \$field) {
            \$integrationKey = \$matchIntegrationKey = \$this->convertLeadFieldKey(\$key, \$field);
            if (!isset(\$config[\x27leadFields\x27][\$integrationKey])) {
                continue;
            }

            if (isset(\$leadFields[\$integrationKey])) {
                if (\x27mauticContactTimelineLink\x27 === \$leadFields[\$integrationKey]) {
                    \$matched[\$integrationKey] = \$this->getContactTimelineLink(\$leadId);

                    continue;
                }
                if (\x27mauticContactIsContactableByEmail\x27 === \$leadFields[\$integrationKey]) {
                    \$matched[\$integrationKey] = \$this->getLeadDoNotContact(\$leadId);

                    continue;
                }
                if (\x27mauticContactId\x27 === \$leadFields[\$integrationKey]) {
                    \$matched[\$integrationKey] = \$lead->getId();
                    continue;
                }
                \$mauticKey = \$leadFields[\$integrationKey];
                if (isset(\$fields[\$mauticKey]) && \x27\x27 !== \$fields[\$mauticKey]) {
                    \$matched[\$matchIntegrationKey] = \$this->cleanPushData(
                        \$fields[\$mauticKey],
                        \$field[\x27type\x27] ?? \x27string\x27
                    );
                }
            }

            if (!empty(\$field[\x27required\x27]) && empty(\$matched[\$matchIntegrationKey])) {
                \$matched[\$matchIntegrationKey] = \$unknown;
            }
        }

        return \$matched;
    }

    /**
     * Match Company data with integration fields.
     *
     * @return array
     */
    public function populateCompanyData(\$entity, \$config = [])
    {
        if (!isset(\$config[\x27companyFields\x27])) {
            \$config = \$this->mergeConfigToFeatureSettings(\$config);

            if (empty(\$config[\x27companyFields\x27])) {
                return [];
            }
        }

        if (\$entity instanceof Lead) {
            \$fields = \$entity->getPrimaryCompany();
        } else {
            \$fields = \$entity[\x27primaryCompany\x27];
        }

        \$companyFields   = \$config[\x27companyFields\x27];
        \$availableFields = \$this->getAvailableLeadFields(\$config)[\x27company\x27];
        \$unknown         = \$this->translator->trans(\x27mautic.integration.form.lead.unknown\x27);
        \$matched         = [];

        foreach (\$availableFields as \$key => \$field) {
            \$integrationKey = \$this->convertLeadFieldKey(\$key, \$field);

            if (isset(\$companyFields[\$key])) {
                \$mauticKey = \$companyFields[\$key];
                if (isset(\$fields[\$mauticKey]) && !empty(\$fields[\$mauticKey])) {
                    \$matched[\$integrationKey] = \$this->cleanPushData(\$fields[\$mauticKey], \$field[\x27type\x27] ?? \x27string\x27);
                }
            }

            if (!empty(\$field[\x27required\x27]) && empty(\$matched[\$integrationKey])) {
                \$matched[\$integrationKey] = \$unknown;
            }
        }

        return \$matched;
    }

    /**
     * Takes profile data from an integration and maps it to Mautic\x27s lead fields.
     *
     * @param array       \$config
     * @param string|null \$object
     *
     * @return array
     */
    public function populateMauticLeadData(\$data, \$config = [], \$object = null)
    {
        // Glean supported fields from what was returned by the integration
        \$gleanedData = \$data;

        if (null == \$object) {
            \$object = \x27lead\x27;
        }
        if (\x27company\x27 == \$object) {
            if (!isset(\$config[\x27companyFields\x27])) {
                \$config = \$this->mergeConfigToFeatureSettings(\$config);

                if (empty(\$config[\x27companyFields\x27])) {
                    return [];
                }
            }

            \$fields = \$config[\x27companyFields\x27];
        }
        if (\x27lead\x27 == \$object) {
            if (!isset(\$config[\x27leadFields\x27])) {
                \$config = \$this->mergeConfigToFeatureSettings(\$config);

                if (empty(\$config[\x27leadFields\x27])) {
                    return [];
                }
            }
            \$fields = \$config[\x27leadFields\x27];
        }

        \$matched = [];
        foreach (\$gleanedData as \$key => \$field) {
            if (isset(\$fields[\$key]) && isset(\$gleanedData[\$key])
                && \$this->translator->trans(\x27mautic.integration.form.lead.unknown\x27) !== \$gleanedData[\$key]
            ) {
                \$matched[\$fields[\$key]] = \$gleanedData[\$key];
            }
        }

        return \$matched;
    }

    /**
     * Create or update existing Mautic lead from the integration\x27s profile data.
     *
     * @param mixed      \$data        Profile data from integration
     * @param bool|true  \$persist     Set to false to not persist lead to the database in this method
     * @param array|null \$socialCache
     * @param mixed|null \$identifiers
     *
     * @return Lead
     */
    public function getMauticLead(\$data, \$persist = true, \$socialCache = null, \$identifiers = null)
    {
        if (is_object(\$data)) {
            // Convert to array in all levels
            \$data = json_encode(json_decode(\$data, true));
        } elseif (is_string(\$data)) {
            // Assume JSON
            \$data = json_decode(\$data, true);
        }

        // Match that data with mapped lead fields
        \$matchedFields = \$this->populateMauticLeadData(\$data);

        if (empty(\$matchedFields)) {
            return;
        }

        // Find unique identifier fields used by the integration
        /** @var LeadModel \$leadModel */
        \$leadModel           = \$this->leadModel;
        \$uniqueLeadFields    = \$this->fieldsWithUniqueIdentifier->getFieldsWithUniqueIdentifier();
        \$uniqueLeadFieldData = [];

        foreach (\$matchedFields as \$leadField => \$value) {
            if (array_key_exists(\$leadField, \$uniqueLeadFields) && !empty(\$value)) {
                \$uniqueLeadFieldData[\$leadField] = \$value;
            }
        }

        // Default to new lead
        \$lead = new Lead();
        \$lead->setNewlyCreated(true);

        if (count(\$uniqueLeadFieldData)) {
            \$existingLeads = \$this->em->getRepository(Lead::class)
                ->getLeadsByUniqueFields(\$uniqueLeadFieldData);

            if (!empty(\$existingLeads)) {
                \$lead = array_shift(\$existingLeads);
            }
        }

        \$leadModel->setFieldValues(\$lead, \$matchedFields, false, false);

        // Update the social cache
        \$leadSocialCache = \$lead->getSocialCache();
        if (!isset(\$leadSocialCache[\$this->getName()])) {
            \$leadSocialCache[\$this->getName()] = [];
        }

        if (null !== \$socialCache) {
            \$leadSocialCache[\$this->getName()] = array_merge(\$leadSocialCache[\$this->getName()], \$socialCache);
        }

        // Check for activity while here
        if (null !== \$identifiers && in_array(\x27public_activity\x27, \$this->getSupportedFeatures())) {
            \$this->getPublicActivity(\$identifiers, \$leadSocialCache[\$this->getName()]);
        }

        \$lead->setSocialCache(\$leadSocialCache);

        // Update the internal info integration object that has updated the record
        if (isset(\$data[\x27internal\x27])) {
            \$internalInfo                   = \$lead->getInternal();
            \$internalInfo[\$this->getName()] = \$data[\x27internal\x27];
            \$lead->setInternal(\$internalInfo);
        }

        if (\$persist && !empty(\$lead->getChanges(true))) {
            // Only persist if instructed to do so as it could be that calling code needs to manipulate the lead prior to executing event listeners
            try {
                \$lead->setManipulator(new LeadManipulator(
                    \x27plugin\x27,
                    \$this->getName(),
                    null,
                    \$this->getDisplayName()
                ));
                \$leadModel->saveEntity(\$lead, false);
            } catch (\\Exception \$exception) {
                \$this->logger->warning(\$exception->getMessage());

                return;
            }
        }

        return \$lead;
    }

    /**
     * Merges a config from integration_list with feature settings.
     *
     * @param array \$config
     *
     * @return array|mixed
     */
    public function mergeConfigToFeatureSettings(\$config = [])
    {
        \$featureSettings = \$this->settings->getFeatureSettings();

        if (isset(\$config[\x27config\x27])
            && (empty(\$config[\x27integration\x27])
                || (!empty(\$config[\x27integration\x27])
                    && \$config[\x27integration\x27] == \$this->getName()))
        ) {
            \$featureSettings = array_merge(\$featureSettings, \$config[\x27config\x27]);
        }

        return \$featureSettings;
    }

    /**
     * Return key recognized by integration.
     */
    public function convertLeadFieldKey(string \$key, \$field): string
    {
        return \$key;
    }

    /**
     * Sets whether fields should be sorted alphabetically or by the order the integration feeds.
     */
    public function sortFieldsAlphabetically(): bool
    {
        return true;
    }

    /**
     * Used to match local field name with remote field name.
     *
     * @param string \$field
     * @param string \$subfield
     *
     * @return mixed
     */
    public function matchFieldName(\$field, \$subfield = \x27\x27)
    {
        if (!empty(\$field) && !empty(\$subfield)) {
            return \$subfield.ucfirst(\$field);
        }

        return \$field;
    }

    /**
     * Convert and assign the data to assignable fields.
     *
     * @param mixed \$data
     *
     * @return array
     */
    protected function matchUpData(\$data)
    {
        \$info      = [];
        \$available = \$this->getAvailableLeadFields();

        foreach (\$available as \$field => \$fieldDetails) {
            if (is_array(\$data)) {
                if (!isset(\$data[\$field])) {
                    \$info[\$field] = \x27\x27;
                    continue;
                }
                \$values = \$data[\$field];
            } else {
                if (!isset(\$data->\$field)) {
                    \$info[\$field] = \x27\x27;
                    continue;
                }
                \$values = \$data->\$field;
            }

            switch (\$fieldDetails[\x27type\x27]) {
                case \x27string\x27:
                case \x27boolean\x27:
                    \$info[\$field] = \$values;
                    break;
                case \x27object\x27:
                    foreach (\$fieldDetails[\x27fields\x27] as \$f) {
                        if (isset(\$values->\$f)) {
                            \$fn = \$this->matchFieldName(\$field, \$f);

                            \$info[\$fn] = \$values->\$f;
                        }
                    }
                    break;
                case \x27array_object\x27:
                    \$objects = [];
                    if (!empty(\$values)) {
                        foreach (\$values as \$v) {
                            if (isset(\$v->value)) {
                                \$objects[] = \$v->value;
                            }
                        }
                    }
                    \$fn = (isset(\$fieldDetails[\x27fields\x27][0])) ? \$this->matchFieldName(
                        \$field,
                        \$fieldDetails[\x27fields\x27][0]
                    ) : \$field;
                    \$info[\$fn] = implode(\x27; \x27, \$objects);

                    break;
            }
        }

        return \$info;
    }

    /**
     * Get the path to the profile templates for this integration.
     */
    public function getSocialProfileTemplate()
    {
        return null;
    }

    /**
     * Checks to ensure an image still exists before caching.
     *
     * @param string \$url
     */
    public function checkImageExists(\$url): bool
    {
        \$ch = curl_init(\$url);
        curl_setopt(\$ch, CURLOPT_NOBODY, true);
        curl_setopt(
            \$ch,
            CURLOPT_USERAGENT,
            \x27Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13\x27
        );
        curl_exec(\$ch);
        \$retcode = curl_getinfo(\$ch, CURLINFO_HTTP_CODE);
        curl_close(\$ch);

        return 200 == \$retcode;
    }

    /**
     * @return NotificationModel
     */
    public function getNotificationModel()
    {
        return \$this->notificationModel;
    }

    public function logIntegrationError(\\Exception \$e, ?Lead \$contact = null): void
    {
        \$logger = \$this->logger;

        if (\$e instanceof ApiErrorException) {
            if (null === \$this->adminUsers) {
                \$this->adminUsers = \$this->em->getRepository(\\Mautic\\UserBundle\\Entity\\User::class)->getEntities(
                    [
                        \x27filter\x27 => [
                            \x27force\x27 => [
                                [
                                    \x27column\x27 => \x27r.isAdmin\x27,
                                    \x27expr\x27   => \x27eq\x27,
                                    \x27value\x27  => true,
                                ],
                            ],
                        ],
                    ]
                );
            }

            \$errorMessage = \$e->getMessage();
            \$errorHeader  = \$this->getTranslator()->trans(
                \x27mautic.integration.error\x27,
                [
                    \x27%name%\x27 => \$this->getName(),
                ]
            );

            if (\$contact || \$contact = \$e->getContact()) {
                // Append a link to the contact
                \$contactId   = \$contact->getId();
                \$contactName = \$contact->getPrimaryIdentifier();
            } elseif (\$contactId = \$e->getContactId()) {
                \$contactName = \$this->getTranslator()->trans(\x27mautic.integration.error.generic_contact_name\x27, [\x27%id%\x27 => \$contactId]);
            }

            \$this->lastIntegrationError = \$errorHeader.\x27: \x27.\$errorMessage;

            if (\$contactId) {
                \$contactLink = \$this->router->generate(
                    \x27mautic_contact_action\x27,
                    [
                        \x27objectAction\x27 => \x27view\x27,
                        \x27objectId\x27     => \$contactId,
                    ],
                    UrlGeneratorInterface::ABSOLUTE_URL
                );
                \$errorMessage .= \x27 <a href=\"\x27.\$contactLink.\x27\">\x27.\$contactName.\x27</a>\x27;
            }

            // Prevent a flood of the same messages
            \$messageHash = md5(\$errorMessage);
            if (!array_key_exists(\$messageHash, \$this->notifications)) {
                foreach (\$this->adminUsers as \$user) {
                    \$this->getNotificationModel()->addNotification(
                        \$errorMessage,
                        \$this->getName(),
                        false,
                        \$errorHeader,
                        \x27text-danger ri-error-warning-line\x27,
                        null,
                        \$user
                    );
                }

                \$this->notifications[\$messageHash] = true;
            }
        }

        \$logger->error(\x27INTEGRATION ERROR: \x27.\$this->getName().\x27 - \x27.((\x27dev\x27 == MAUTIC_ENV) ? (string) \$e : \$e->getMessage()));
    }

    /**
     * @return string|null
     */
    public function getLastIntegrationError()
    {
        return \$this->lastIntegrationError;
    }

    /**
     * @return \$this
     */
    public function resetLastIntegrationError()
    {
        \$this->lastIntegrationError = null;

        return \$this;
    }

    /**
     * Returns notes specific to sections of the integration form (if applicable).
     *
     * @return array<mixed>
     */
    public function getFormNotes(\$section)
    {
        if (\x27leadfield_match\x27 == \$section) {
            return [\x27mautic.integration.form.field_match_notes\x27, \x27info\x27];
        }

        return [\x27\x27, \x27info\x27];
    }

    /**
     * Allows appending extra data to the config.
     *
     * @param FormBuilder|Form \$builder
     * @param array            \$data
     * @param string           \$formArea Section of form being built keys|features|integration
     *                                   keys can be used to store login/request related settings; keys are encrypted
     *                                   features can be used for configuring share buttons, etc
     *                                   integration is called when adding an integration to events like point triggers,
     *                                   campaigns actions, forms actions, etc
     */
    public function appendToForm(&\$builder, \$data, \$formArea): void
    {
    }

    /**
     * @param FormBuilderInterface \$builder
     * @param array<mixed>         \$options
     */
    public function modifyForm(\$builder, \$options): void
    {
        \$this->dispatcher->dispatch(
            new PluginIntegrationFormBuildEvent(\$this, \$builder, \$options),
            PluginEvents::PLUGIN_ON_INTEGRATION_FORM_BUILD
        );
    }

    /**
     * Returns settings for the integration form.
     *
     * @return array<string, mixed>
     */
    public function getFormSettings(): array
    {
        \$type               = \$this->getAuthenticationType();
        \$enableDataPriority = \$this->getDataPriority();
        switch (\$type) {
            case \x27oauth1a\x27:
            case \x27oauth2\x27:
                \$callback              = true;
                \$requiresAuthorization = true;
                break;
            default:
                \$callback              = false;
                \$requiresAuthorization = false;
                break;
        }

        return [
            \x27requires_callback\x27      => \$callback,
            \x27requires_authorization\x27 => \$requiresAuthorization,
            \x27default_features\x27       => [],
            \x27enable_data_priority\x27   => \$enableDataPriority,
        ];
    }

    /**
     * @return array
     */
    public function getFormDisplaySettings()
    {
        /** @var PluginIntegrationFormDisplayEvent \$event */
        \$event = \$this->dispatcher->dispatch(
            new PluginIntegrationFormDisplayEvent(\$this, \$this->getFormSettings()),
            PluginEvents::PLUGIN_ON_INTEGRATION_FORM_DISPLAY
        );

        return \$event->getSettings();
    }

    /**
     * Get available fields for choices in the config UI.
     *
     * @param mixed[] \$settings
     *
     * @return mixed[]
     */
    public function getFormLeadFields(array \$settings = [])
    {
        if (isset(\$settings[\x27feature_settings\x27][\x27objects\x27][\x27company\x27])) {
            unset(\$settings[\x27feature_settings\x27][\x27objects\x27][\x27company\x27]);
        }

        return (\$this->isAuthorized()) ? \$this->getAvailableLeadFields(\$settings) : [];
    }

    /**
     * Get available company fields for choices in the config UI.
     *
     * @param array \$settings
     *
     * @return array
     */
    public function getFormCompanyFields(\$settings = [])
    {
        \$settings[\x27feature_settings\x27][\x27objects\x27][\x27company\x27] = \x27company\x27;

        return (\$this->isAuthorized()) ? \$this->getAvailableLeadFields(\$settings) : [];
    }

    /**
     * returns template to render on popup window after trying to run OAuth.
     *
     * @return string|null
     */
    public function getPostAuthTemplate()
    {
        return null;
    }

    /**
     * @return string
     */
    public function getContactTimelineLink(\$contactId)
    {
        return \$this->router->generate(
            \x27mautic_plugin_timeline_view\x27,
            [\x27integration\x27 => \$this->getName(), \x27leadId\x27 => \$contactId],
            UrlGeneratorInterface::ABSOLUTE_URL
        );
    }

    /**
     * @param array \$keys
     *
     * @return array
     */
    protected function dispatchIntegrationKeyEvent(\$eventName, \$keys = [])
    {
        /** @var PluginIntegrationKeyEvent \$event */
        \$event = \$this->dispatcher->dispatch(
            new PluginIntegrationKeyEvent(\$this, \$keys),
            \$eventName
        );

        return \$event->getKeys();
    }

    /**
     * Cleans the identifier for api calls.
     *
     * @param mixed \$identifier
     *
     * @return string
     */
    protected function cleanIdentifier(\$identifier)
    {
        if (is_array(\$identifier)) {
            foreach (\$identifier as &\$i) {
                \$i = urlencode(\$i);
            }
        } else {
            \$identifier = urlencode(\$identifier);
        }

        return \$identifier;
    }

    /**
     * @param string \$fieldType
     *
     * @return bool|float|string
     */
    public function cleanPushData(\$value, \$fieldType = self::FIELD_TYPE_STRING)
    {
        return Cleaner::clean(\$value, \$fieldType);
    }

    /**
     * @return \\Monolog\\Logger|LoggerInterface
     */
    public function getLogger()
    {
        return \$this->logger;
    }

    /**
     * @param bool|\\Exception \$error
     *
     * @return int Number ignored due to being duplicates
     *
     * @throws ApiErrorException
     * @throws \\Exception
     */
    protected function cleanupFromSync(&\$leadsToSync = [], \$error = false)
    {
        \$duplicates = 0;
        if (\$this->mauticDuplicates) {
            // Create integration entities for these to be ignored until they are updated
            foreach (\$this->mauticDuplicates as \$id => \$dup) {
                \$this->persistIntegrationEntities[] = \$this->createIntegrationEntity(\x27Lead\x27, null, \$dup, \$id, [], false);
                ++\$duplicates;
            }

            \$this->mauticDuplicates = [];
        }

        \$integrationEntityRepo = \$this->getIntegrationEntityRepository();
        if (!empty(\$leadsToSync)) {
            // Let\x27s only sync thos that have actual changes to prevent a loop
            \$integrationEntityRepo->saveEntities(\$leadsToSync);
            \$integrationEntityRepo->deleteEntity(\$leadsToSync);
            \$leadsToSync = [];
        }

        // Persist updated entities if applicable
        if (\$this->persistIntegrationEntities) {
            \$integrationEntityRepo->saveEntities(\$this->persistIntegrationEntities);
            \$this->persistIntegrationEntities = [];
        }

        // If there are any deleted, mark it as so to prevent them from being queried over and over or recreated
        if (\$this->deleteIntegrationEntities) {
            \$integrationEntityRepo->deleteEntities(\$this->deleteIntegrationEntities);
            \$this->deleteIntegrationEntities = [];
        }
        \$integrationEntityRepo->deleteEntities(\$this->deleteIntegrationEntities);

        if (\$error) {
            if (\$error instanceof \\Exception) {
                throw \$error;
            }

            throw new ApiErrorException(\$error);
        }

        return \$duplicates;
    }

    /**
     * @param array \$mapping array of [\$mauticId => [\x27entity\x27 => FormEntity, \x27integration_entity_id\x27 => \$integrationId]]
     * @param array \$params
     */
    protected function buildIntegrationEntities(array \$mapping, \$integrationEntity, \$internalEntity, \$params = [])
    {
        \$integrationEntityRepo = \$this->getIntegrationEntityRepository();
        \$integrationEntities   = \$integrationEntityRepo->getIntegrationEntities(
            \$this->getName(),
            \$integrationEntity,
            \$internalEntity,
            array_keys(\$mapping)
        );

        // Find those that don\x27t exist and create them
        \$createThese = array_diff_key(\$mapping, \$integrationEntities);

        foreach (\$mapping as \$internalEntityId => \$entity) {
            if (is_array(\$entity)) {
                \$integrationEntityId  = \$entity[\x27integration_entity_id\x27];
                \$internalEntityObject = \$entity[\x27entity\x27];
            } else {
                \$integrationEntityId  = \$entity;
                \$internalEntityObject = null;
            }

            if (isset(\$createThese[\$internalEntityId])) {
                \$entity = \$this->createIntegrationEntity(
                    \$integrationEntity,
                    \$integrationEntityId,
                    \$internalEntity,
                    \$internalEntityId,
                    [],
                    false
                );
                \$entity->setLastSyncDate(\$this->getLastSyncDate(\$internalEntityObject, \$params, false));
                \$integrationEntities[\$internalEntityId] = \$entity;
            } else {
                \$integrationEntities[\$internalEntityId]->setLastSyncDate(\$this->getLastSyncDate(\$internalEntityObject, \$params, false));
            }
        }

        \$integrationEntityRepo->saveEntities(\$integrationEntities);
        \$integrationEntityRepo->detachEntities(\$integrationEntities);
    }

    /**
     * @param CommonEntity|null \$entity
     * @param array             \$params
     * @param bool              \$ignoreEntityChanges
     *
     * @return bool|\\DateTime|null
     */
    protected function getLastSyncDate(\$entity = null, \$params = [], \$ignoreEntityChanges = true)
    {
        \$isNew = (\$entity instanceof FormEntity) && \$entity->isNew();
        if (!\$isNew && !\$ignoreEntityChanges && isset(\$params[\x27start\x27]) && \$entity && method_exists(\$entity, \x27getChanges\x27)) {
            // Check to see if this contact was modified prior to the fetch so that the push catches it
            /** @var FormEntity \$entity */
            \$changes = \$entity->getChanges(true);
            if (empty(\$changes) || isset(\$changes[\x27dateModified\x27])) {
                \$startSyncDate      = \\DateTime::createFromFormat(\\DateTime::ISO8601, \$params[\x27start\x27]);
                \$entityDateModified = \$entity->getDateModified();

                if (isset(\$changes[\x27dateModified\x27])) {
                    \$originalDateModified = \\DateTime::createFromFormat(\\DateTime::ISO8601, \$changes[\x27dateModified\x27][0]);
                } elseif (\$entityDateModified) {
                    \$originalDateModified = \$entityDateModified;
                } else {
                    \$originalDateModified = \$entity->getDateAdded();
                }

                if (\$originalDateModified >= \$startSyncDate) {
                    // Return null so that the push sync catches
                    return null;
                }
            }
        }

        return (defined(\x27MAUTIC_DATE_MODIFIED_OVERRIDE\x27)) ? \\DateTime::createFromFormat(\x27U\x27, MAUTIC_DATE_MODIFIED_OVERRIDE)
            : new \\DateTime();
    }

    /**
     * @return mixed
     */
    public function prepareFieldsForSync(\$fields, \$keys, \$object = null)
    {
        return \$fields;
    }

    /**
     * Function used to format unformated fields coming from FieldsTypeTrait
     * (usually used in campaign actions).
     *
     * @return array
     */
    public function formatMatchedFields(\$fields)
    {
        \$formattedFields = [];

        if (isset(\$fields[\x27m_1\x27])) {
            \$xfields = count(\$fields) / 3;
            for (\$i = 1; \$i < \$xfields; ++\$i) {
                if (isset(\$fields[\x27i_\x27.\$i]) && isset(\$fields[\x27m_\x27.\$i])) {
                    \$formattedFields[\$fields[\x27i_\x27.\$i]] = \$fields[\x27m_\x27.\$i];
                } else {
                    continue;
                }
            }
        }

        if (!empty(\$formattedFields)) {
            \$fields = \$formattedFields;
        }

        return \$fields;
    }

    /**
     * @param string \$channel
     *
     * @return int
     */
    public function getLeadDoNotContact(\$leadId, \$channel = \x27email\x27)
    {
        \$isDoNotContact = 0;
        if (\$lead = \$this->leadModel->getEntity(\$leadId)) {
            \$isContactableReason = \$this->doNotContact->isContactable(\$lead, \$channel);
            if (DoNotContact::IS_CONTACTABLE !== \$isContactableReason) {
                \$isDoNotContact = 1;
            }
        }

        return \$isDoNotContact;
    }

    /**
     * Get pseudo fields from mautic, these are lead properties we want to map to integration fields.
     *
     * @return mixed
     */
    public function getCompoundMauticFields(\$lead)
    {
        if (\$lead[\x27internal_entity_id\x27]) {
            \$lead[\x27mauticContactId\x27]                   = \$lead[\x27internal_entity_id\x27];
            \$lead[\x27mauticContactTimelineLink\x27]         = \$this->getContactTimelineLink(\$lead[\x27internal_entity_id\x27]);
            \$lead[\x27mauticContactIsContactableByEmail\x27] = \$this->getLeadDoNotContact(\$lead[\x27internal_entity_id\x27]);
        }

        return \$lead;
    }

    /**
     * @return bool
     */
    public function isCompoundMauticField(\$fieldName)
    {
        \$compoundFields = [
            \x27mauticContactTimelineLink\x27 => \x27mauticContactTimelineLink\x27,
            \x27mauticContactId\x27           => \x27mauticContactId\x27,
        ];

        if (true === \$this->updateDncByDate()) {
            \$compoundFields[\x27mauticContactIsContactableByEmail\x27] = \x27mauticContactIsContactableByEmail\x27;
        }

        return isset(\$compoundFields[\$fieldName]);
    }

    /**
     * Update the record in each system taking the last modified record.
     *
     * @param string \$channel
     *
     * @return int
     */
    public function getLeadDoNotContactByDate(\$channel, \$records, \$object, \$lead, \$integrationData, \$params = [])
    {
        return \$records;
    }

    /**
     * @param callable(mixed[]): Client \$clientFactory
     */
    public function setClientFactory(callable \$clientFactory): void
    {
        \$this->clientFactory = \\Closure::fromCallable(\$clientFactory);
    }

    /**
     * Because so many integrations extend this class and mautic.http.client is not in the
     * constructor at the time of writing, let\x27s just create a new client here. In addition,
     * we add some custom cURL options.
     *
     * @param mixed[] \$options
     */
    protected function makeHttpClient(array \$options): Client
    {
        return (\$this->clientFactory)(\$options);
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
        return "@bundles/PluginBundle/Integration/AbstractIntegration.php";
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
        return new Source("", "@bundles/PluginBundle/Integration/AbstractIntegration.php", "/var/www/html/mautic/app/bundles/PluginBundle/Integration/AbstractIntegration.php");
    }
}
