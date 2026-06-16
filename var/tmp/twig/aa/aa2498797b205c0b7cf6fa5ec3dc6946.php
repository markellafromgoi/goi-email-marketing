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

/* @bundles/UserBundle/Security/Authenticator/PluginAuthenticator.php */
class __TwigTemplate_664a31948bd706d89b044b903176e958 extends Template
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

namespace Mautic\\UserBundle\\Security\\Authenticator;

use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Event\\AuthenticationEvent;
use Mautic\\UserBundle\\Security\\Authentication\\AuthenticationHandler;
use Mautic\\UserBundle\\Security\\Authentication\\Token\\Permissions\\TokenPermissions;
use Mautic\\UserBundle\\Security\\Authentication\\Token\\PluginToken;
use Mautic\\UserBundle\\Security\\Authenticator\\Passport\\Badge\\PluginBadge;
use Mautic\\UserBundle\\UserEvents;
use OAuth2\\OAuth2;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AuthenticationException;
use Symfony\\Component\\Security\\Core\\Exception\\LazyResponseException;
use Symfony\\Component\\Security\\Core\\User\\UserInterface;
use Symfony\\Component\\Security\\Core\\User\\UserProviderInterface;
use Symfony\\Component\\Security\\Http\\Authenticator\\AbstractAuthenticator;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\UserBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Passport;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\SelfValidatingPassport;
use Symfony\\Component\\Security\\Http\\Event\\InteractiveLoginEvent;
use Symfony\\Component\\Security\\Http\\SecurityEvents;
use Symfony\\Component\\Security\\Http\\SecurityRequestAttributes;

final class PluginAuthenticator extends AbstractAuthenticator
{
    public function __construct(private TokenPermissions \$tokenPermissions, private EventDispatcherInterface \$dispatcher, private IntegrationHelper \$integrationHelper, private UserProviderInterface \$userProvider, private AuthenticationHandler \$authenticationHandler, private OAuth2 \$oAuth2, private LoggerInterface \$logger, private string \$firewallName)
    {
    }

    public function supports(Request \$request): ?bool
    {
        // Pass to oAuth2 if the token is present, but try to execute in case the Request does not look like oAuth2.
        return null === \$this->oAuth2->getBearerToken(\$request) ? null : false;
    }

    public function authenticate(Request \$request): Passport
    {
        \$authenticatingService = \$request->get(\x27integration\x27);
        \\assert(null === \$authenticatingService || is_string(\$authenticatingService));
        \$token = new PluginToken(\$this->firewallName, \$authenticatingService);

        \$user               = null;
        \$response           = null;
        \$authenticated      = false;
        \$authenticatedToken = null;

        // Try authenticating with a plugin
        if (\$this->dispatcher->hasListeners(UserEvents::USER_PRE_AUTHENTICATION)) {
            \$integrations = \$this->integrationHelper->getIntegrationObjects(\$authenticatingService, [\x27sso_service\x27], false, null, true);

            \$loginCheck = \x27mautic_sso_login_check\x27 === \$request->attributes->get(\x27_route\x27);
            \$authEvent  = new AuthenticationEvent(
                null,
                \$token,
                \$this->userProvider,
                \$request,
                \$loginCheck,
                \$authenticatingService,
                \$integrations
            );
            \$authEvent = \$this->dispatcher->dispatch(\$authEvent, UserEvents::USER_PRE_AUTHENTICATION);
            \\assert(\$authEvent instanceof AuthenticationEvent);

            if (\$authenticated = \$authEvent->isAuthenticated()) {
                \$eventToken            = \$authEvent->getToken();
                \$authenticatingService = \$authEvent->getAuthenticatingService();

                // Return passport with the token set in the event, if the event set a different token.
                if (\$eventToken !== \$token) {
                    return new SelfValidatingPassport(
                        new UserBadge(\$eventToken->getUserIdentifier(), fn (): UserInterface => \$eventToken->getUser()),
                        [new PluginBadge(\$eventToken, null, \$authenticatingService)]
                    );
                }

                // Set the user in the token.
                \$user = \$authEvent->getUser();

                if (null === \$user) {
                    throw new \\RuntimeException(\x27User must be set in the authenticated token.\x27);
                }

                \$authenticatedToken = \$eventToken;
                \$authenticatedToken->setUser(\$user);
            }

            \$response = \$authEvent->getResponse();

            if (!\$authenticated && \$loginCheck && null === \$response) {
                // Set an empty JSON response
                \$response = new JsonResponse([]);
            }
        }

        // The check is intended to catch: Plugin authenticator must be authenticated and have \$user. oAuth should have a response.
        if (!\$user instanceof User && !\$authenticated && null === \$response) {
            throw new AuthenticationException(\x27mautic.user.auth.error.invalidlogin\x27);
        }

        // Otherwise if the plugin authenticator has a response, then pass it to the Symfony.
        if (null === \$user && !\$authenticated && null !== \$response) {
            throw new LazyResponseException(\$response);
        }

        return new SelfValidatingPassport(
            new UserBadge(
                \$user instanceof User ? \$user->getUserIdentifier() : \$user,
                function (string \$userIdentifier) use (\$user): UserInterface {
                    if (\$user instanceof User) {
                        return \$user;
                    }

                    return \$this->userProvider->loadUserByIdentifier(\$userIdentifier);
                }
            ),
            [new PluginBadge(\$authenticatedToken, \$response, \$authenticatingService)]
        );
    }

    public function createToken(Passport \$passport, string \$firewallName): TokenInterface
    {
        \$pluginBadge = \$passport->getBadge(PluginBadge::class);
        \\assert(\$pluginBadge instanceof PluginBadge);
        \$userBadge = \$passport->getBadge(UserBadge::class);
        \\assert(\$userBadge instanceof UserBadge);

        // A custom token has not been set by the plugin, so create a new one. Mainly used for oAuth.
        if (null === \$token = \$pluginBadge->getPreAuthenticatedToken()) {
            \$user  = \$userBadge->getUser();
            \$token = new PluginToken(
                \$this->firewallName,
                \$pluginBadge->getAuthenticatingService(),
                \$user,
                (\$user instanceof User) ? \$user->getPassword() : \x27\x27,
                (\$user instanceof User) ? \$user->getRoles() : [],
                \$pluginBadge->getPluginResponse()
            );
        }

        \$this->tokenPermissions->setActivePermissionsOnAuthToken(\$token);

        return \$token;
    }

    public function onAuthenticationSuccess(Request \$request, TokenInterface \$token, string \$firewallName): ?Response
    {
        if (!\$token instanceof PluginToken) {
            // Maybe this need to be replaced with assert, but as no tests cover this, an exception will be noticed earlier.
            throw new \\RuntimeException(\x27Token is not a PluginToken\x27);
        }

        if (\x27api\x27 === \$this->firewallName) {
            return \$token->getResponse();
        }

        \$this->logger->info(sprintf(\x27User \"%s\" has been authenticated successfully\x27, \$token->getUserIdentifier()));

        \$session = \$request->getSession();
        \$session->remove(SecurityRequestAttributes::AUTHENTICATION_ERROR);

        \$loginEvent = new InteractiveLoginEvent(\$request, \$token);
        \$this->dispatcher->dispatch(\$loginEvent, SecurityEvents::INTERACTIVE_LOGIN);

        \$response = null;
        if (null === \$token->getResponse()) {
            \$response = \$this->authenticationHandler->onAuthenticationSuccess(\$request, \$token);
        }

        return \$response;
    }

    public function onAuthenticationFailure(Request \$request, AuthenticationException \$exception): ?Response
    {
        \$this->logger->info(sprintf(\x27Authentication request failed: %s\x27, \$exception->getMessage()));

        // Gets app/bundles/UserBundle/Security/Firewall/AuthenticationListener.php:74 and till the end of the method referenced.
        if (in_array(\$this->firewallName, [\x27api\x27, \x27v2api\x27])) {
            // Continue with another authentication.
            return null;
        }

        return \$this->authenticationHandler->onAuthenticationFailure(\$request, \$exception);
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
        return "@bundles/UserBundle/Security/Authenticator/PluginAuthenticator.php";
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
        return new Source("", "@bundles/UserBundle/Security/Authenticator/PluginAuthenticator.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Authenticator/PluginAuthenticator.php");
    }
}
