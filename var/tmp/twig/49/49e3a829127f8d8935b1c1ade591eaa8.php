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

/* @bundles/UserBundle/Config/config.php */
class __TwigTemplate_1eb8d8932952925815e75fcf312668ac extends Template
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
    \x27menu\x27 => [
        \x27admin\x27 => [
            \x27mautic.user_management\x27 => [
                \x27id\x27        => \x27mautic_user_management_root\x27,
                \x27priority\x27  => 17,
                \x27access\x27    => [\x27user:users:view\x27, \x27user:roles:view\x27],
            ],
            \x27mautic.user.users\x27 => [
                \x27access\x27    => \x27user:users:view\x27,
                \x27route\x27     => \x27mautic_user_index\x27,
                \x27parent\x27    => \x27mautic.user_management\x27,
                \x27iconClass\x27 => \x27ri-user-settings-line\x27,
            ],
            \x27mautic.user.roles\x27 => [
                \x27access\x27    => \x27user:roles:view\x27,
                \x27route\x27     => \x27mautic_role_index\x27,
                \x27parent\x27    => \x27mautic.user_management\x27,
                \x27iconClass\x27 => \x27ri-shield-user-line\x27,
            ],
        ],
    ],

    \x27routes\x27 => [
        \x27main\x27 => [
            \x27login\x27 => [
                \x27path\x27       => \x27/login\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\SecurityController::loginAction\x27,
            ],
            \x27mautic_user_logincheck\x27 => [
                \x27path\x27       => \x27/login_check\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\SecurityController::loginCheckAction\x27,
            ],
            \x27mautic_user_logout\x27 => [
                \x27path\x27 => \x27/logout\x27,
            ],
            \x27mautic_sso_login\x27 => [
                \x27path\x27       => \x27/sso_login/{integration}\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\SecurityController::ssoLoginAction\x27,
            ],
            \x27mautic_sso_login_check\x27 => [
                \x27path\x27       => \x27/sso_login_check/{integration}\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\SecurityController::ssoLoginCheckAction\x27,
            ],
            \x27lightsaml_sp.login\x27 => [
                \x27path\x27       => \x27/saml/login\x27,
                \x27controller\x27 => \x27LightSaml\\SpBundle\\Controller\\DefaultController::loginAction\x27,
            ],
            \x27lightsaml_sp.login_check\x27 => [
                \x27path\x27 => \x27/saml/login_check\x27,
            ],
            \x27mautic_user_index\x27 => [
                \x27path\x27       => \x27/users/{page}\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::indexAction\x27,
            ],
            \x27mautic_user_action\x27 => [
                \x27path\x27       => \x27/users/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::executeAction\x27,
            ],
            \x27mautic_role_index\x27 => [
                \x27path\x27       => \x27/roles/{page}\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\RoleController::indexAction\x27,
            ],
            \x27mautic_role_action\x27 => [
                \x27path\x27       => \x27/roles/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\RoleController::executeAction\x27,
            ],
            \x27mautic_user_account\x27 => [
                \x27path\x27       => \x27/account\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\ProfileController::indexAction\x27,
            ],
        ],

        \x27api\x27 => [
            \x27mautic_api_usersstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27users\x27,
                \x27path\x27            => \x27/users\x27,
                \x27controller\x27      => Mautic\\UserBundle\\Controller\\Api\\UserApiController::class,
            ],
            \x27mautic_api_getself\x27 => [
                \x27path\x27       => \x27/users/self\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\Api\\UserApiController::getSelfAction\x27,
            ],
            \x27mautic_api_checkpermission\x27 => [
                \x27path\x27       => \x27/users/{id}/permissioncheck\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\Api\\UserApiController::isGrantedAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_getuserroles\x27 => [
                \x27path\x27       => \x27/users/list/roles\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\Api\\UserApiController::getRolesAction\x27,
            ],
            \x27mautic_api_rolesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27roles\x27,
                \x27path\x27            => \x27/roles\x27,
                \x27controller\x27      => Mautic\\UserBundle\\Controller\\Api\\RoleApiController::class,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_user_passwordreset\x27 => [
                \x27path\x27       => \x27/passwordreset\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\PublicController::passwordResetAction\x27,
            ],
            \x27mautic_user_passwordresetconfirm\x27 => [
                \x27path\x27       => \x27/passwordresetconfirm\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\PublicController::passwordResetConfirmAction\x27,
            ],
            \x27lightsaml_sp.metadata\x27 => [
                \x27path\x27       => \x27/saml/metadata.xml\x27,
                \x27controller\x27 => \x27LightSaml\\SpBundle\\Controller\\DefaultController::metadataAction\x27,
            ],
            \x27lightsaml_sp.discovery\x27 => [
                \x27path\x27       => \x27/saml/discovery\x27,
                \x27controller\x27 => \x27LightSaml\\SpBundle\\Controller\\DefaultController::discoveryAction\x27,
            ],
            \x27mautic_saml_login_retry\x27 => [
                \x27path\x27       => \x27/saml/login_retry\x27,
                \x27controller\x27 => \x27Mautic\\UserBundle\\Controller\\SecurityController::samlLoginRetryAction\x27,
            ],
        ],
    ],

    \x27services\x27 => [
        \x27other\x27 => [
            // Authentication
            \x27mautic.user.manager\x27 => [
                \x27class\x27     => Doctrine\\ORM\\EntityManager::class,
                \x27arguments\x27 => Mautic\\UserBundle\\Entity\\User::class,
                \x27factory\x27   => [\x27@doctrine\x27, \x27getManagerForClass\x27],
            ],
            \x27mautic.permission.manager\x27 => [
                \x27class\x27     => Doctrine\\ORM\\EntityManager::class,
                \x27arguments\x27 => Mautic\\UserBundle\\Entity\\Permission::class,
                \x27factory\x27   => [\x27@doctrine\x27, \x27getManagerForClass\x27],
            ],
            \x27mautic.security.authentication_handler\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\Authentication\\AuthenticationHandler::class,
                \x27arguments\x27 => [
                    \x27router\x27,
                ],
            ],
            \x27mautic.security.logout_handler\x27 => [
                \x27class\x27        => Mautic\\UserBundle\\EventListener\\LogoutListener::class,
                \x27tagArguments\x27 => [
                    \x27event\x27      => Symfony\\Component\\Security\\Http\\Event\\LogoutEvent::class,
                ],
                \x27tag\x27          => \x27kernel.event_listener\x27,
                \x27arguments\x27    => [
                    \x27mautic.user.model.user\x27,
                    \x27event_dispatcher\x27,
                    \x27mautic.helper.user\x27,
                ],
            ],

            // SAML
            \x27mautic.security.saml.credential_store\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\SAML\\Store\\CredentialsStore::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                    \x27%mautic.saml_idp_entity_id%\x27,
                ],
                \x27tag\x27       => \x27lightsaml.own_credential_store\x27,
            ],

            \x27mautic.security.saml.trust_store\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\SAML\\Store\\TrustOptionsStore::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                    \x27%mautic.saml_idp_entity_id%\x27,
                ],
                \x27tag\x27       => \x27lightsaml.trust_options_store\x27,
            ],

            \x27mautic.security.saml.entity_descriptor_provider\x27 => [
                \x27class\x27     => LightSaml\\Builder\\EntityDescriptor\\SimpleEntityDescriptorBuilder::class,
                \x27factory\x27   => [Mautic\\UserBundle\\Security\\SAML\\EntityDescriptorProviderFactory::class, \x27build\x27],
                \x27arguments\x27 => [
                    \x27%lightsaml.own.entity_id%\x27,
                    \x27router\x27,
                    \x27%lightsaml.route.login_check%\x27,
                    \x27lightsaml.own.credential_store\x27,
                ],
            ],

            \x27mautic.security.saml.entity_descriptor_store\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\SAML\\Store\\EntityDescriptorStore::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
                \x27tag\x27       => \x27lightsaml.idp_entity_store\x27,
            ],

            \x27mautic.security.saml.id_store\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\SAML\\Store\\IdStore::class,
                \x27arguments\x27 => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27lightsaml.system.time_provider\x27,
                ],
            ],

            \x27mautic.security.saml.username_mapper\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\SAML\\User\\UserMapper::class,
                \x27arguments\x27 => [
                    [
                        \x27email\x27     => \x27%mautic.saml_idp_email_attribute%\x27,
                        \x27username\x27  => \x27%mautic.saml_idp_username_attribute%\x27,
                        \x27firstname\x27 => \x27%mautic.saml_idp_firstname_attribute%\x27,
                        \x27lastname\x27  => \x27%mautic.saml_idp_lastname_attribute%\x27,
                    ],
                ],
            ],

            \x27mautic.security.saml.user_creator\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\SAML\\User\\UserCreator::class,
                \x27arguments\x27 => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.security.saml.username_mapper\x27,
                    \x27mautic.user.model.user\x27,
                    \x27security.password_hasher\x27,
                    \x27%mautic.saml_idp_default_role%\x27,
                ],
            ],
            \x27mautic.security.user_token_setter\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Security\\UserTokenSetter::class,
                \x27arguments\x27 => [\x27mautic.user.model.user\x27, \x27security.token_storage\x27],
            ],
            \x27mautic.user.model.user_token_service\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\Model\\UserToken\\UserTokenService::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.random\x27,
                    \x27mautic.user.repository.user_token\x27,
                ],
            ],
        ],
        \x27fixtures\x27 => [
            \x27mautic.user.fixture.role\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\DataFixtures\\ORM\\LoadRoleData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.user.model.role\x27],
            ],
            \x27mautic.user.fixture.user\x27 => [
                \x27class\x27     => Mautic\\UserBundle\\DataFixtures\\ORM\\LoadUserData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27security.password_hasher\x27],
            ],
        ],
    ],
    \x27parameters\x27 => [
        \x27saml_idp_metadata\x27            => \x27\x27,
        \x27saml_idp_entity_id\x27           => \x27\x27,
        \x27saml_idp_own_certificate\x27     => \x27\x27,
        \x27saml_idp_own_private_key\x27     => \x27\x27,
        \x27saml_idp_own_password\x27        => \x27\x27,
        \x27saml_idp_email_attribute\x27     => \x27\x27,
        \x27saml_idp_username_attribute\x27  => \x27\x27,
        \x27saml_idp_firstname_attribute\x27 => \x27\x27,
        \x27saml_idp_lastname_attribute\x27  => \x27\x27,
        \x27saml_idp_default_role\x27        => \x27\x27,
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
        return "@bundles/UserBundle/Config/config.php";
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
        return new Source("", "@bundles/UserBundle/Config/config.php", "/var/www/html/mautic/app/bundles/UserBundle/Config/config.php");
    }
}
