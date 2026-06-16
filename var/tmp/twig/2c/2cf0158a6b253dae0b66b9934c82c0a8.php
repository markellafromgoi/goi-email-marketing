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

/* @bundles/UserBundle/Security/Authentication/Token/Permissions/TokenPermissions.php */
class __TwigTemplate_30c8da4af011c6404aaa4870272efb20 extends Template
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

namespace Mautic\\UserBundle\\Security\\Authentication\\Token\\Permissions;

use Doctrine\\ORM\\EntityManagerInterface;
use FOS\\OAuthServerBundle\\Model\\TokenInterface as OAuthTokenInterface;
use FOS\\OAuthServerBundle\\Security\\Authenticator\\Token\\OAuthToken;
use Mautic\\ApiBundle\\Entity\\oAuth2\\AccessToken;
use Mautic\\ApiBundle\\Entity\\oAuth2\\Client;
use Mautic\\UserBundle\\Entity\\PermissionRepository;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\Storage\\TokenStorageInterface;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
use Symfony\\Component\\Security\\Core\\Exception\\UserNotFoundException;
use Symfony\\Component\\Security\\Core\\User\\UserInterface;

class TokenPermissions
{
    public function __construct(private TokenStorageInterface \$tokenStorage, private PermissionRepository \$permissionRepository, private EntityManagerInterface \$entityManager)
    {
    }

    /**
     * Set the active permissions on the current user.
     */
    public function setActivePermissionsOnAuthToken(TokenInterface|OAuthTokenInterface|null \$token = null): ?UserInterface
    {
        if (null === \$token) {
            \$token = \$this->tokenStorage->getToken();
        }

        if (null === \$token) {
            return null;
        }

        \$user = \$token->getUser();
        \\assert(null === \$user || \$user instanceof User);

        // If no user is associated with a token, it\x27s a client credentials grant type. Handle accordingly.
        if (null === \$user && (\$token instanceof OAuthToken || \$token instanceof OAuthTokenInterface)) {
            \$user = \$this->assignRoleFromToken(\$token->getToken());
        }

        if (null !== \$user) {
            \$this->setPermissionsOnUser(\$user);
        }

        if (null === \$user) {
            throw new \\RuntimeException(\x27The user should be either already set in the token, or come from assignRoleFromToken.\x27);
        }

        \$token->setUser(\$user);

        if (\$token instanceof TokenInterface) {
            \$this->tokenStorage->setToken(\$token);
        }

        return \$user;
    }

    /**
     * Handle permission for Client Credential grant type.
     */
    private function assignRoleFromToken(string \$tokenIdentifier): User
    {
        /** @var AccessToken|null \$accessToken assert ill yield phpstan error. */
        \$accessToken = \$this->entityManager->getRepository(AccessToken::class)->findOneBy([\x27token\x27 => \$tokenIdentifier]);

        if (null === \$accessToken) {
            throw new UserNotFoundException(\x27API access token not found.\x27);
        }

        \$client = \$accessToken->getClient();
        if (!\$client instanceof Client) {
            // There are no tests for this part, so an exception will reveal any inconsistencies earlier.
            throw new \\RuntimeException(\x27The client is not a valid API client.\x27);
        }

        \$role = \$client->getRole();

        // Create a pseudo user and assign the role
        \$user = new User();
        \$user->setRole(\$role);

        // Set for the audit log and the entity\x27s \"created by user\" metadata which takes the first and last name
        \$user->setFirstName(\$client->getName());
        \$user->setLastName(sprintf(\x27[%s]\x27, \$client->getId()));
        \$user->setUsername(\$user->getName());
        defined(\x27MAUTIC_AUDITLOG_USER\x27) || define(\x27MAUTIC_AUDITLOG_USER\x27, \$user->getName());

        return \$user;
    }

    private function setPermissionsOnUser(User \$user): void
    {
        if (!\$user->isAdmin() && (null === \$user->getActivePermissions() || [] === \$user->getActivePermissions())) {
            \$activePermissions = \$this->permissionRepository->getPermissionsByRole(\$user->getRole());

            \$user->setActivePermissions(\$activePermissions);
        }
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
        return "@bundles/UserBundle/Security/Authentication/Token/Permissions/TokenPermissions.php";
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
        return new Source("", "@bundles/UserBundle/Security/Authentication/Token/Permissions/TokenPermissions.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Authentication/Token/Permissions/TokenPermissions.php");
    }
}
