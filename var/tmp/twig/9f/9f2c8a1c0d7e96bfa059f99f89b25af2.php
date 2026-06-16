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

/* @bundles/UserBundle/Security/Authenticator/SsoAuthenticator.php */
class __TwigTemplate_350e4e7f643dc88543ab3dd4d70ef1fa extends Template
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
use Mautic\\UserBundle\\Security\\Authentication\\Token\\PluginToken;
use Mautic\\UserBundle\\UserEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Exception\\BadRequestHttpException;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AuthenticationException;
use Symfony\\Component\\Security\\Core\\Exception\\BadCredentialsException;
use Symfony\\Component\\Security\\Core\\Exception\\UserNotFoundException;
use Symfony\\Component\\Security\\Core\\User\\UserProviderInterface;
use Symfony\\Component\\Security\\Http\\Authentication\\AuthenticationFailureHandlerInterface;
use Symfony\\Component\\Security\\Http\\Authentication\\AuthenticationSuccessHandlerInterface;
use Symfony\\Component\\Security\\Http\\Authenticator\\AbstractAuthenticator;
use Symfony\\Component\\Security\\Http\\Authenticator\\InteractiveAuthenticatorInterface;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\CsrfTokenBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\RememberMeBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\UserBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Credentials\\PasswordCredentials;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Passport;
use Symfony\\Component\\Security\\Http\\HttpUtils;
use Symfony\\Component\\Security\\Http\\SecurityRequestAttributes;

/**
 * This is a modified copy of the \\Symfony\\Component\\Security\\Http\\Authenticator\\FormLoginAuthenticator
 * Replaces \\Mautic\\UserBundle\\Security\\Authenticator\\FormAuthenticator.
 */
final class SsoAuthenticator extends AbstractAuthenticator implements InteractiveAuthenticatorInterface
{
    /**
     * @var array<mixed>
     */
    private array \$options;

    /**
     * @param array<mixed> \$options
     */
    public function __construct(array \$options, private HttpUtils \$httpUtils, private UserProviderInterface \$userProvider, private AuthenticationSuccessHandlerInterface \$successHandler, private AuthenticationFailureHandlerInterface \$failureHandler, private IntegrationHelper \$integrationHelper, private EventDispatcherInterface \$dispatcher)
    {
        if ([] === \$options) {
            throw new \\RuntimeException(\x27\$options parameter is empty. Did you forgot to configure?\x27);
        }

        \$this->options           = array_merge([
            \x27username_parameter\x27    => \x27_username\x27,
            \x27password_parameter\x27    => \x27_password\x27,
            \x27integration_parameter\x27 => \x27integration\x27,
            \x27post_only\x27             => true,
            \x27enable_csrf\x27           => true,
            \x27csrf_parameter\x27        => \x27_csrf_token\x27,
            \x27csrf_token_id\x27         => \x27authenticate\x27,
        ], \$options);
    }

    public function supports(Request \$request): bool
    {
        if (true === \$this->options[\x27post_only\x27] && !\$request->isMethod(Request::METHOD_POST)) {
            return false;
        }

        if (!\$this->httpUtils->checkRequestPath(\$request, \$this->options[\x27check_path\x27])) {
            return false;
        }

        if (true === \$this->options[\x27form_only\x27] && \x27form\x27 !== \$request->getContentTypeFormat()) {
            return false;
        }

        if (true === \$this->options[\x27post_only\x27]) {
            return \$request->request->has(\$this->options[\x27integration_parameter\x27]);
        }

        return \$request->query->has(\$this->options[\x27integration_parameter\x27])
            || \$request->request->has(\$this->options[\x27integration_parameter\x27]);
    }

    public function authenticate(Request \$request): Passport
    {
        \$credentials           = \$this->getCredentials(\$request);
        \$authenticatingService = \$credentials[\x27integration\x27] ?? null;

        \$passport = new Passport(
            new UserBadge(\$credentials[\x27username\x27], function (string \$userIdentifier) use (\$request, \$authenticatingService, \$credentials): ?User {
                /** @var User|null \$user */
                \$user = null;

                try {
                    \$user = \$this->userProvider->loadUserByIdentifier(\$userIdentifier);
                } catch (UserNotFoundException) {
                    // Do nothing. Will try to authenticate by username.
                }

                // Try authenticating with a plugin
                \$integrations = \$this->integrationHelper->getIntegrationObjects(\$authenticatingService, [\x27sso_form\x27], false, null, true);

                \$token = new PluginToken(
                    null,
                    \$authenticatingService,
                    \$userIdentifier,
                    null !== \$user ? (\$credentials[\x27password\x27] ?? null) : \x27\x27,
                    null !== \$user ? \$user->getRoles() : [],
                );

                \$authEvent = new AuthenticationEvent(
                    \$user ?? \$userIdentifier,
                    \$token,
                    \$this->userProvider,
                    \$request,
                    false,
                    \$authenticatingService,
                    \$integrations
                );

                if (\$this->dispatcher->hasListeners(UserEvents::USER_FORM_AUTHENTICATION)) {
                    \$authEvent = \$this->dispatcher->dispatch(\$authEvent, UserEvents::USER_FORM_AUTHENTICATION);
                }

                if (\$authEvent->isAuthenticated()) {
                    \$user = \$authEvent->getUser();

                    // This line is most likely will never happen. Keep it until this is thoroughly tested manually.
                    if (null !== \$user && !\$user instanceof User) {
                        return null;
                    }

                    return \$user;
                }

                if (\$authEvent->isFailed()) {
                    throw new AuthenticationException(\$authEvent->getFailedAuthenticationMessage());
                }

                if (!\$user instanceof User) {
                    return null;
                }

                return \$user;
            }),
            new PasswordCredentials(\$credentials[\x27password\x27] ?? null),
            [new RememberMeBadge()]
        );

        if (\$this->options[\x27enable_csrf\x27]) {
            \$passport->addBadge(new CsrfTokenBadge(\$this->options[\x27csrf_token_id\x27], \$credentials[\x27csrf_token\x27]));
        }

        return \$passport;
    }

    public function onAuthenticationSuccess(Request \$request, TokenInterface \$token, string \$firewallName): ?Response
    {
        return \$this->successHandler->onAuthenticationSuccess(\$request, \$token);
    }

    public function onAuthenticationFailure(Request \$request, AuthenticationException \$exception): Response
    {
        return \$this->failureHandler->onAuthenticationFailure(\$request, \$exception);
    }

    /**
     * @return array<string, mixed>
     */
    private function getCredentials(Request \$request): array
    {
        \$credentials               = [];
        \$credentials[\x27csrf_token\x27] = \$request->get(\$this->options[\x27csrf_parameter\x27]);

        if (\$this->options[\x27post_only\x27]) {
            \$credentials[\x27username\x27]    = \$request->request->get(\$this->options[\x27username_parameter\x27]);
            \$credentials[\x27password\x27]    = \$request->request->get(\$this->options[\x27password_parameter\x27]) ?? \x27\x27;
            \$credentials[\x27integration\x27] = \$request->request->get(\$this->options[\x27integration_parameter\x27]);
        } else {
            \$credentials[\x27username\x27]    = \$request->get(\$this->options[\x27username_parameter\x27]);
            \$credentials[\x27password\x27]    = \$request->get(\$this->options[\x27password_parameter\x27]) ?? \x27\x27;
            \$credentials[\x27integration\x27] = \$request->get(\$this->options[\x27integration_parameter\x27]);
        }

        if (!\\is_string(\$credentials[\x27username\x27])) {
            throw new BadRequestHttpException(sprintf(\x27The key \"%s\" must be a string, \"%s\" given.\x27, \$this->options[\x27username_parameter\x27], \\gettype(\$credentials[\x27username\x27])));
        }

        \$credentials[\x27username\x27] = trim(\$credentials[\x27username\x27]);

        if (\\strlen(\$credentials[\x27username\x27]) > UserBadge::MAX_USERNAME_LENGTH) {
            throw new BadCredentialsException(\x27Invalid username.\x27);
        }

        if (null !== \$credentials[\x27integration\x27] && !\\is_string(\$credentials[\x27integration\x27])) {
            throw new BadRequestHttpException(sprintf(\x27The key \"%s\" must be a string or null, \"%s\" given.\x27, \$this->options[\x27integration_parameter\x27], \\gettype(\$credentials[\x27integration\x27])));
        }

        \$request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, \$credentials[\x27username\x27]);

        if (!\\is_string(\$credentials[\x27password\x27])) {
            throw new BadRequestHttpException(sprintf(\x27The key \"%s\" must be a string, \"%s\" given.\x27, \$this->options[\x27password_parameter\x27], \\gettype(\$credentials[\x27password\x27])));
        }

        return \$credentials;
    }

    public function isInteractive(): bool
    {
        return true;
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
        return "@bundles/UserBundle/Security/Authenticator/SsoAuthenticator.php";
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
        return new Source("", "@bundles/UserBundle/Security/Authenticator/SsoAuthenticator.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Authenticator/SsoAuthenticator.php");
    }
}
