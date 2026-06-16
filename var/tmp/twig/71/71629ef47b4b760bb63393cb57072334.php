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

/* @bundles/ApiBundle/Config/config.php */
class __TwigTemplate_7d5b4b51a69b5cae172d50d220a53242 extends Template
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
        \x27public\x27 => [
            // OAuth2
            \x27fos_oauth_server_token\x27 => [
                \x27path\x27       => \x27/oauth/v2/token\x27,
                \x27controller\x27 => \x27fos_oauth_server.controller.token::tokenAction\x27,
                \x27method\x27     => \x27GET|POST\x27,
            ],
            \x27fos_oauth_server_authorize\x27 => [
                \x27path\x27       => \x27/oauth/v2/authorize\x27,
                \x27controller\x27 => \x27Mautic\\ApiBundle\\Controller\\oAuth2\\AuthorizeController::authorizeAction\x27,
                \x27method\x27     => \x27GET|POST\x27,
            ],
            \x27mautic_oauth2_server_auth_login\x27 => [
                \x27path\x27       => \x27/oauth/v2/authorize_login\x27,
                \x27controller\x27 => \x27Mautic\\ApiBundle\\Controller\\oAuth2\\SecurityController::loginAction\x27,
                \x27method\x27     => \x27GET|POST\x27,
            ],
            \x27mautic_oauth2_server_auth_login_check\x27 => [
                \x27path\x27       => \x27/oauth/v2/authorize_login_check\x27,
                \x27controller\x27 => \x27Mautic\\ApiBundle\\Controller\\oAuth2\\SecurityController::loginCheckAction\x27,
                \x27method\x27     => \x27GET|POST\x27,
            ],
        ],
        \x27main\x27 => [
            // Clients
            \x27mautic_client_index\x27 => [
                \x27path\x27       => \x27/credentials/{page}\x27,
                \x27controller\x27 => \x27Mautic\\ApiBundle\\Controller\\ClientController::indexAction\x27,
            ],
            \x27mautic_client_action\x27 => [
                \x27path\x27       => \x27/credentials/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\ApiBundle\\Controller\\ClientController::executeAction\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27admin\x27 => [
            \x27items\x27 => [
                \x27mautic.api.client.menu.index\x27 => [
                    \x27route\x27     => \x27mautic_client_index\x27,
                    \x27access\x27    => \x27api:clients:view\x27,
                    \x27parent\x27    => \x27mautic.core.integrations\x27,
                    \x27iconClass\x27 => \x27ri-terminal-box-line\x27,
                    \x27priority\x27  => 17,
                    \x27checks\x27    => [
                        \x27parameters\x27 => [
                            \x27api_enabled\x27 => true,
                        ],
                    ],
                ],
            ],
        ],
    ],

    \x27services\x27 => [
        \x27helpers\x27 => [
            \x27mautic.api.helper.entity_result\x27 => [
                \x27class\x27 => Mautic\\ApiBundle\\Helper\\EntityResultHelper::class,
            ],
        ],
        \x27other\x27 => [
            \x27mautic.api.oauth.event_listener\x27 => [
                \x27class\x27     => Mautic\\ApiBundle\\EventListener\\PreAuthorizationEventListener::class,
                \x27arguments\x27 => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.security\x27,
                    \x27translator\x27,
                ],
                \x27tags\x27 => [
                    \x27kernel.event_listener\x27,
                    \x27kernel.event_listener\x27,
                ],
                \x27tagArguments\x27 => [
                    [
                        \x27event\x27  => \x27fos_oauth_server.pre_authorization_process\x27,
                        \x27method\x27 => \x27onPreAuthorizationProcess\x27,
                    ],
                    [
                        \x27event\x27  => \x27fos_oauth_server.post_authorization_process\x27,
                        \x27method\x27 => \x27onPostAuthorizationProcess\x27,
                    ],
                ],
            ],
            \x27mautic.validator.oauthcallback\x27                          => [
                \x27class\x27 => Mautic\\ApiBundle\\Form\\Validator\\Constraints\\OAuthCallbackValidator::class,
                \x27tag\x27   => \x27validator.constraint_validator\x27,
            ],
            \x27mautic.api.security.voter.permission\x27 => [
                \x27class\x27     => Mautic\\ApiBundle\\Security\\Voter\\ApiPermissionVoter::class,
                \x27arguments\x27 => [
                    \x27mautic.security\x27,
                ],
                \x27tag\x27 => \x27security.voter\x27,
            ],
        ],
    ],

    \x27parameters\x27 => [
        \x27api_enabled\x27                       => false,
        \x27api_enable_basic_auth\x27             => false,
        \x27api_oauth2_access_token_lifetime\x27  => 60,
        \x27api_oauth2_refresh_token_lifetime\x27 => 14,
        \x27api_batch_max_limit\x27               => 200,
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
        return "@bundles/ApiBundle/Config/config.php";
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
        return new Source("", "@bundles/ApiBundle/Config/config.php", "/var/www/html/mautic/app/bundles/ApiBundle/Config/config.php");
    }
}
