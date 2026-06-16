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

/* @bundles/UserBundle/Config/services.php */
class __TwigTemplate_fdf07c733382f6fe79e46b8bd9279c7d extends Template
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

use Mautic\\CoreBundle\\DependencyInjection\\MauticCoreExtension;
use Mautic\\UserBundle\\EventListener\\ApiUserSubscriber;
use Mautic\\UserBundle\\Security\\Authentication\\Token\\Permissions\\TokenPermissions;
use Mautic\\UserBundle\\Security\\Authenticator\\PluginAuthenticator;
use Mautic\\UserBundle\\Security\\Authenticator\\SsoAuthenticator;
use Mautic\\UserBundle\\Security\\EntryPoint\\MainEntryPoint;
use Mautic\\UserBundle\\Security\\Provider\\UserProvider;

use function Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\abstract_arg;

use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

use function Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\service;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
    ];

    \$services->load(\x27Mautic\\\\UserBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\UserBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);

    \$services->set(Mautic\\UserBundle\\ApiPlatform\\UserProcessor::class)
        ->args([
            service(\x27api_platform.doctrine.orm.state.persist_processor\x27),
            service(\x27security.user_password_hasher\x27),
        ])
        ->tag(\x27api_platform.state_processor\x27);

    \$services->set(\x27security.authenticator.mautic_sso\x27, SsoAuthenticator::class)
        ->abstract()
        ->args([
            \x27\$httpUtils\x27      => service(\x27security.http_utils\x27),
            \x27\$userProvider\x27   => abstract_arg(\x27user provider\x27),
            \x27\$successHandler\x27 => abstract_arg(\x27authentication success handler\x27),
            \x27\$failureHandler\x27 => abstract_arg(\x27authentication failure handler\x27),
            \x27\$options\x27        => abstract_arg(\x27options\x27),
        ]);

    \$services->set(\x27security.authenticator.mautic_api\x27, PluginAuthenticator::class)
        ->abstract()
        ->args([
            \x27\$oAuth2\x27 => service(\x27fos_oauth_server.server\x27),
        ]);

    \$services->set(Mautic\\UserBundle\\Security\\SAML\\Helper::class);
    \$services->set(\x27security.token.permissions\x27, TokenPermissions::class);

    \$services->set(UserProvider::class);
    \$services->alias(\x27mautic.user.provider\x27, UserProvider::class);

    \$services->load(\x27Mautic\\\\UserBundle\\\\Security\\\\EntryPoint\\\\\x27, \x27../Security/EntryPoint/*.php\x27);
    \$services->load(\x27Mautic\\\\UserBundle\\\\Security\\\\Authentication\\\\Token\\\\Permissions\\\\\x27, \x27../Security/Authentication/Token/Permissions/*.php\x27);

    \$services->alias(Mautic\\UserBundle\\Entity\\UserTokenRepositoryInterface::class, Mautic\\UserBundle\\Entity\\UserTokenRepository::class);

    \$services->alias(\x27mautic.user.model.role\x27, Mautic\\UserBundle\\Model\\RoleModel::class);
    \$services->alias(\x27mautic.user.model.user\x27, Mautic\\UserBundle\\Model\\UserModel::class);
    \$services->alias(\x27mautic.user.repository.user_token\x27, Mautic\\UserBundle\\Entity\\UserTokenRepository::class);
    \$services->alias(\x27mautic.user.repository\x27, Mautic\\UserBundle\\Entity\\UserRepository::class);
    \$services->alias(\x27mautic.permission.repository\x27, Mautic\\UserBundle\\Entity\\PermissionRepository::class);
    \$services->alias(\x27mautic.user.model.password_strength_estimator\x27, Mautic\\UserBundle\\Model\\PasswordStrengthEstimatorModel::class);
    \$services->get(Mautic\\UserBundle\\Form\\Validator\\Constraints\\NotWeakValidator::class)->tag(\x27validator.constraint_validator\x27);

    \$services->load(\x27Mautic\\\\UserBundle\\\\Security\\\\SAML\\Store\\\\Request\\\\\x27, \x27../Security/SAML/Store/Request/*.php\x27);
    \$services->get(Mautic\\UserBundle\\Security\\SAML\\Store\\Request\\RequestStateStore::class)
        ->arg(\x27\$prefix\x27, \x27%lightsaml.store.request_session_prefix%\x27)
        ->arg(\x27\$suffix\x27, \x27%lightsaml.store.request_session_sufix%\x27);
    \$services->get(MainEntryPoint::class)->arg(\x27\$samlEnabled\x27, \x27%env(MAUTIC_SAML_ENABLED)%\x27);
    \$services->get(ApiUserSubscriber::class)->arg(\x27\$userProvider\x27, service(\x27security.user_providers\x27));

    // Below are fixes for autowiring of SAML SpBundle.
    \$services->alias(LightSaml\\SymfonyBridgeBundle\\Bridge\\Container\\BuildContainer::class, \x27lightsaml.container.build\x27);
    \$services->load(\x27LightSaml\\\\SpBundle\\\\Controller\\\\\x27, \x27%kernel.project_dir%/vendor/javer/sp-bundle/src/LightSaml/SpBundle/Controller/*.php\x27)
        ->tag(\x27controller.service_arguments\x27);
    // Decorate the form_login class to ensure no user enumeration can
    // happen via timing attacks.
    \$services->set(\x27mautic.security.authenticator.form_login.decorator\x27, Mautic\\UserBundle\\Security\\TimingSafeFormLoginAuthenticator::class)
        ->decorate(\x27security.authenticator.form_login.main\x27)
        ->args([
            service(\x27.inner\x27),
            service(\x27mautic.user.provider\x27),
            service(\x27security.password_hasher_factory\x27),
            [], // This will be replaced by the compiler pass
        ]);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/UserBundle/Config/services.php";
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
        return new Source("", "@bundles/UserBundle/Config/services.php", "/var/www/html/mautic/app/bundles/UserBundle/Config/services.php");
    }
}
