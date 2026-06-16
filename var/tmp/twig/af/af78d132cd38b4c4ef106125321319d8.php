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

/* @bundles/UserBundle/Security/TimingSafeFormLoginAuthenticator.php */
class __TwigTemplate_074fc10f7967a36bd5e2226dd34f6490 extends Template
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

namespace Mautic\\UserBundle\\Security;

use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Exception\\BadRequestHttpException;
use Symfony\\Component\\PasswordHasher\\Hasher\\PasswordHasherFactoryInterface;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AuthenticationException;
use Symfony\\Component\\Security\\Core\\Exception\\UserNotFoundException;
use Symfony\\Component\\Security\\Core\\User\\PasswordUpgraderInterface;
use Symfony\\Component\\Security\\Core\\User\\UserInterface;
use Symfony\\Component\\Security\\Core\\User\\UserProviderInterface;
use Symfony\\Component\\Security\\Http\\Authenticator\\AuthenticatorInterface;
use Symfony\\Component\\Security\\Http\\Authenticator\\FormLoginAuthenticator;
use Symfony\\Component\\Security\\Http\\Authenticator\\InteractiveAuthenticatorInterface;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\CsrfTokenBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\PasswordUpgradeBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\RememberMeBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\UserBadge;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Credentials\\PasswordCredentials;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Passport;
use Symfony\\Component\\Security\\Http\\EntryPoint\\AuthenticationEntryPointInterface;
use Symfony\\Component\\Security\\Http\\SecurityRequestAttributes;

class TimingSafeFormLoginAuthenticator implements AuthenticatorInterface, AuthenticationEntryPointInterface, InteractiveAuthenticatorInterface
{
    /**
     * @var array<mixed>
     */
    private array \$options;

    /**
     * @param array<mixed> \$options
     */
    public function __construct(private FormLoginAuthenticator \$authenticator, private UserProviderInterface \$userProvider, private PasswordHasherFactoryInterface \$passwordHasherFactory, array \$options)
    {
        \$this->authenticator         = \$authenticator;
        \$this->userProvider          = \$userProvider;
        \$this->passwordHasherFactory = \$passwordHasherFactory;
        \$this->options               = array_merge([
            \x27username_parameter\x27 => \x27_username\x27,
            \x27password_parameter\x27 => \x27_password\x27,
            \x27check_path\x27         => \x27/login_check\x27,
            \x27post_only\x27          => true,
            \x27form_only\x27          => false,
            \x27enable_csrf\x27        => false,
            \x27csrf_parameter\x27     => \x27_csrf_token\x27,
            \x27csrf_token_id\x27      => \x27authenticate\x27,
        ], \$options);
    }

    public function supports(Request \$request): ?bool
    {
        return \$this->authenticator->supports(\$request);
    }

    public function authenticate(Request \$request): Passport
    {
        \$credentials           = \$this->getCredentials(\$request);
        \$passwordHasherFactory = \$this->passwordHasherFactory;
        \$userLoader            = function (string \$identifier) use (\$passwordHasherFactory, \$credentials): UserInterface {
            try {
                // Attempt to load the real user.
                return \$this->userProvider->loadUserByIdentifier(\$identifier);
            } catch (UserNotFoundException \$e) {
                // If real user is not found, provide a dummy user and still \x27check\x27 the credentials to prevent
                // user enumeration via response timing comparison.
                // We check it against a pre-calculated hash so the verify functions take roughly
                // the same amount of time, and we pass the actual entered password so the response
                // timing varies with the given password the same way it does for existing users.
                \$user = new User();
                \$passwordHasherFactory->getPasswordHasher(\$user)->verify(\x27\$2y\$13\$aAwXNyqA87lcXQQuk8Cp6eo2amRywLct29oG2uWZ8lYBeamFZ8UhK\x27, \$credentials[\x27password\x27]);
                // Rethrow exception
                throw \$e;
            }
        };

        \$userBadge = new UserBadge(\$credentials[\x27username\x27], \$userLoader);
        \$passport  = new Passport(\$userBadge, new PasswordCredentials(\$credentials[\x27password\x27]), [new RememberMeBadge()]);

        if (\$this->options[\x27enable_csrf\x27]) {
            \$passport->addBadge(new CsrfTokenBadge(\$this->options[\x27csrf_token_id\x27], \$credentials[\x27csrf_token\x27]));
        }

        if (\$this->userProvider instanceof PasswordUpgraderInterface) {
            \$passport->addBadge(new PasswordUpgradeBadge(\$credentials[\x27password\x27], \$this->userProvider));
        }

        return \$passport;
    }

    public function createToken(Passport \$passport, string \$firewallName): TokenInterface
    {
        return \$this->authenticator->createToken(\$passport, \$firewallName);
    }

    public function onAuthenticationSuccess(Request \$request, TokenInterface \$token, string \$firewallName): ?Response
    {
        return \$this->authenticator->onAuthenticationSuccess(\$request, \$token, \$firewallName);
    }

    public function onAuthenticationFailure(Request \$request, AuthenticationException \$exception): ?Response
    {
        return \$this->authenticator->onAuthenticationFailure(\$request, \$exception);
    }

    public function start(Request \$request, ?AuthenticationException \$authException = null): Response
    {
        return \$this->authenticator->start(\$request, \$authException);
    }

    public function isInteractive(): bool
    {
        return \$this->authenticator->isInteractive();
    }

    /**
     * @return array<mixed>
     */
    private function getCredentials(Request \$request): array
    {
        \$credentials               = [];
        \$credentials[\x27csrf_token\x27] = \$request->get(\$this->options[\x27csrf_parameter\x27]);

        if (\$this->options[\x27post_only\x27]) {
            \$credentials[\x27username\x27] = \$request->request->get(\$this->options[\x27username_parameter\x27]);
            \$credentials[\x27password\x27] = \$request->request->get(\$this->options[\x27password_parameter\x27], \x27\x27);
        } else {
            \$credentials[\x27username\x27] = \$request->get(\$this->options[\x27username_parameter\x27]);
            \$credentials[\x27password\x27] = \$request->get(\$this->options[\x27password_parameter\x27], \x27\x27);
        }

        if (!\\is_string(\$credentials[\x27username\x27]) && !\$credentials[\x27username\x27] instanceof \\Stringable) {
            throw new BadRequestHttpException(sprintf(\x27The key \"%s\" must be a string, \"%s\" given.\x27, \$this->options[\x27username_parameter\x27], \\gettype(\$credentials[\x27username\x27])));
        }

        \$credentials[\x27username\x27] = trim(\$credentials[\x27username\x27]);

        \$request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, \$credentials[\x27username\x27]);

        if (!\\is_string(\$credentials[\x27password\x27]) && (!\\is_object(\$credentials[\x27password\x27]) || !method_exists(\$credentials[\x27password\x27], \x27__toString\x27))) {
            throw new BadRequestHttpException(sprintf(\x27The key \"%s\" must be a string, \"%s\" given.\x27, \$this->options[\x27password_parameter\x27], \\gettype(\$credentials[\x27password\x27])));
        }

        if (!\\is_string(\$credentials[\x27csrf_token\x27] ?? \x27\x27) && (!\\is_object(\$credentials[\x27csrf_token\x27]) || !method_exists(\$credentials[\x27csrf_token\x27], \x27__toString\x27))) {
            throw new BadRequestHttpException(sprintf(\x27The key \"%s\" must be a string, \"%s\" given.\x27, \$this->options[\x27csrf_parameter\x27], \\gettype(\$credentials[\x27csrf_token\x27])));
        }

        return \$credentials;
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
        return "@bundles/UserBundle/Security/TimingSafeFormLoginAuthenticator.php";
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
        return new Source("", "@bundles/UserBundle/Security/TimingSafeFormLoginAuthenticator.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/TimingSafeFormLoginAuthenticator.php");
    }
}
