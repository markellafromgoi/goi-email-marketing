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

/* @bundles/UserBundle/Security/Provider/UserProvider.php */
class __TwigTemplate_1ab5283bd7f2c6c04646d6989391d6e7 extends Template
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

namespace Mautic\\UserBundle\\Security\\Provider;

use Mautic\\CoreBundle\\Cache\\ResultCacheHelper;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\CoreBundle\\Helper\\EncryptionHelper;
use Mautic\\UserBundle\\Entity\\PermissionRepository;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Entity\\UserRepository;
use Mautic\\UserBundle\\Event\\UserEvent;
use Mautic\\UserBundle\\UserEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasherInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AuthenticationException;
use Symfony\\Component\\Security\\Core\\Exception\\BadCredentialsException;
use Symfony\\Component\\Security\\Core\\Exception\\UnsupportedUserException;
use Symfony\\Component\\Security\\Core\\Exception\\UserNotFoundException;
use Symfony\\Component\\Security\\Core\\User\\UserInterface;
use Symfony\\Component\\Security\\Core\\User\\UserProviderInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class UserProvider implements UserProviderInterface
{
    public function __construct(
        protected UserRepository \$userRepository,
        protected PermissionRepository \$permissionRepository,
        protected EventDispatcherInterface \$dispatcher,
        protected UserPasswordHasherInterface \$encoder,
        protected TranslatorInterface \$translator,
    ) {
    }

    /**
     * @param string \$username
     */
    public function loadUserByUsername(\$username): User
    {
        return \$this->loadUserByIdentifier(\$username);
    }

    public function loadUserByIdentifier(string \$identifier): User
    {
        \$qb = \$this->userRepository
            ->createQueryBuilder(\x27u\x27)
            ->select(\x27u, r\x27)
            ->leftJoin(\x27u.role\x27, \x27r\x27)
            ->where(\x27u.username = :username OR u.email = :username\x27)
            ->andWhere(\x27u.isPublished = :true\x27)
            ->setParameter(\x27true\x27, true, \x27boolean\x27)
            ->setParameter(\x27username\x27, \$identifier);
        \$query = \$qb->getQuery();
        ResultCacheHelper::enableOrmQueryCache(\$query, new ResultCacheOptions(User::CACHE_NAMESPACE, 5 * 60));
        \$user = \$query->getOneOrNullResult();

        if (!\$user instanceof User) {
            throw new UserNotFoundException(\$this->translator->trans(\x27mautic.user.exception.user.not_found\x27, [\x27%identifier%\x27 => \$identifier]));
        }

        // load permissions
        if (\$user->getId()) {
            \$permissions = \$this->permissionRepository->getPermissionsByRole(\$user->getRole());
            \$user->setActivePermissions(\$permissions);
        }

        return \$user;
    }

    public function refreshUser(UserInterface \$user): UserInterface
    {
        \$class = \$user::class;
        if (!\$this->supportsClass(\$class)) {
            throw new UnsupportedUserException(sprintf(\x27Instances of \"%s\" are not supported.\x27, \$class));
        }

        return \$this->loadUserByIdentifier(\$user->getUserIdentifier());
    }

    public function supportsClass(string \$class): bool
    {
        return User::class === \$class || is_subclass_of(\$class, User::class);
    }

    /**
     * Create/update user from authentication plugins.
     *
     * @param bool|true \$createIfNotExists
     *
     * @return User
     *
     * @throws BadCredentialsException
     */
    public function saveUser(User \$user, \$createIfNotExists = true)
    {
        \$isNew = !\$user->getId();

        if (\$isNew) {
            \$user = \$this->findUser(\$user);
            if (!\$user->getId() && !\$createIfNotExists) {
                throw new BadCredentialsException();
            }
        }

        // Validation for User objects returned by a plugin
        if (!\$user->getRole()) {
            throw new AuthenticationException(\x27mautic.integration.sso.error.no_role\x27);
        }

        if (!\$user->getUserIdentifier()) {
            throw new AuthenticationException(\x27mautic.integration.sso.error.no_username\x27);
        }

        if (!\$user->getEmail()) {
            throw new AuthenticationException(\x27mautic.integration.sso.error.no_email\x27);
        }

        if (!\$user->getFirstName() || !\$user->getLastName()) {
            throw new AuthenticationException(\x27mautic.integration.sso.error.no_name\x27);
        }

        // Check for plain password
        \$plainPassword = \$user->getPlainPassword();
        if (\$plainPassword) {
            // Encode plain text
            \$user->setPassword(
                \$this->encoder->hashPassword(\$user, \$plainPassword)
            );
        } elseif (!\$password = \$user->getPassword()) {
            // Generate and encode a random password
            \$user->setPassword(
                \$this->encoder->hashPassword(\$user, EncryptionHelper::generateKey())
            );
        }

        \$event = new UserEvent(\$user, \$isNew);

        if (\$this->dispatcher->hasListeners(UserEvents::USER_PRE_SAVE)) {
            \$event = \$this->dispatcher->dispatch(\$event, UserEvents::USER_PRE_SAVE);
        }

        \$this->userRepository->saveEntity(\$user);

        if (\$this->dispatcher->hasListeners(UserEvents::USER_POST_SAVE)) {
            \$this->dispatcher->dispatch(\$event, UserEvents::USER_POST_SAVE);
        }

        return \$user;
    }

    /**
     * @return User
     */
    public function findUser(User \$user)
    {
        try {
            // Try by username
            \$user = \$this->loadUserByIdentifier(\$user->getUserIdentifier());

            return \$user;
        } catch (UserNotFoundException) {
            // Try by email
            try {
                return \$this->loadUserByIdentifier(\$user->getEmail());
            } catch (UserNotFoundException) {
            }
        }

        return \$user;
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
        return "@bundles/UserBundle/Security/Provider/UserProvider.php";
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
        return new Source("", "@bundles/UserBundle/Security/Provider/UserProvider.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Provider/UserProvider.php");
    }
}
