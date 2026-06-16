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

/* @bundles/ApiBundle/Entity/oAuth2/Client.php */
class __TwigTemplate_84aa068fc5a9dd6015afd0b1d703de18 extends Template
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

namespace Mautic\\ApiBundle\\Entity\\oAuth2;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping as ORM;
use FOS\\OAuthServerBundle\\Model\\Client as BaseClient;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\UserBundle\\Entity\\Role;
use Mautic\\UserBundle\\Entity\\User;
use OAuth2\\OAuth2;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

class Client extends BaseClient
{
    /**
     * @var int
     */
    protected \$id;

    /**
     * @var string
     */
    protected \$name;

    /**
     * @var ArrayCollection<int, User>
     */
    protected \$users;

    /**
     * @var ArrayCollection
     */
    protected \$authCodes;

    protected ?string \$randomId = null;

    protected ?string \$secret = null;

    /**
     * @var array<string>
     */
    protected array \$redirectUris = [];

    /**
     * @var array<string>
     */
    protected array \$allowedGrantTypes;

    protected ?Role \$role = null;

    public function __construct()
    {
        parent::__construct();

        \$this->allowedGrantTypes = [
            OAuth2::GRANT_TYPE_AUTH_CODE,
            OAuth2::GRANT_TYPE_REFRESH_TOKEN,
        ];

        \$this->users     = new ArrayCollection();
        \$this->authCodes = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27oauth2_clients\x27)
            ->setCustomRepositoryClass(ClientRepository::class)
            ->addIndex([\x27random_id\x27], \x27client_id_search\x27);

        \$builder->addIdColumns(\x27name\x27, false);

        \$builder->createManyToMany(\x27users\x27, User::class)
            ->setJoinTable(\x27oauth2_user_client_xref\x27)
            ->addInverseJoinColumn(\x27user_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27client_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27randomId\x27, \x27string\x27)
            ->columnName(\x27random_id\x27)
            ->build();

        \$builder->addField(\x27secret\x27, \x27string\x27);

        \$builder->createField(\x27redirectUris\x27, \x27array\x27)
            ->columnName(\x27redirect_uris\x27)
            ->build();

        \$builder->createField(\x27allowedGrantTypes\x27, \x27array\x27)
            ->columnName(\x27allowed_grant_types\x27)
            ->build();

        \$builder->createManyToOne(\x27role\x27, Role::class)
            ->addJoinColumn(\x27role_id\x27, \x27id\x27, true, false)
            ->cascadePersist()
            ->build();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.core.name.required\x27]
        ));

        \$metadata->addPropertyConstraint(\x27redirectUris\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.api.client.redirecturis.notblank\x27]
        ));
    }

    /**
     * @var array
     */
    protected \$changes;

    protected function isChanged(\$prop, \$val)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();
        if (\$current != \$val) {
            \$this->changes[\$prop] = [\$current, \$val];
        }
    }

    /**
     * @return array
     */
    public function getChanges()
    {
        return \$this->changes;
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @param string \$name
     *
     * @return Client
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27name\x27, \$name);

        \$this->name = \$name;

        return \$this;
    }

    /**
     * @return string
     */
    public function getName()
    {
        return \$this->name;
    }

    public function setRedirectUris(array \$redirectUris): void
    {
        \$this->isChanged(\x27redirectUris\x27, \$redirectUris);

        \$this->redirectUris = \$redirectUris;
    }

    /**
     * @return Client
     */
    public function addAuthCode(AuthCode \$authCodes)
    {
        \$this->authCodes[] = \$authCodes;

        return \$this;
    }

    public function removeAuthCode(AuthCode \$authCodes): void
    {
        \$this->authCodes->removeElement(\$authCodes);
    }

    /**
     * @return \\Doctrine\\Common\\Collections\\Collection
     */
    public function getAuthCodes()
    {
        return \$this->authCodes;
    }

    /**
     * Determines if a client attempting API access is already authorized by the user.
     *
     * @return bool
     */
    public function isAuthorizedClient(User \$user)
    {
        \$users = \$this->getUsers();

        return \$users->contains(\$user);
    }

    /**
     * @return Client
     */
    public function addUser(User \$users)
    {
        \$this->users[] = \$users;

        return \$this;
    }

    public function removeUser(User \$users): void
    {
        \$this->users->removeElement(\$users);
    }

    /**
     * @return \\Doctrine\\Common\\Collections\\Collection
     */
    public function getUsers()
    {
        return \$this->users;
    }

    /**
     * Add Authorization Grant Type.
     */
    public function addGrantType(string \$grantType): Client
    {
        \$this->allowedGrantTypes[] = \$grantType;

        return \$this;
    }

    public function getRole(): Role
    {
        return \$this->role;
    }

    public function setRole(Role \$role): void
    {
        \$this->role = \$role;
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
        return "@bundles/ApiBundle/Entity/oAuth2/Client.php";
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
        return new Source("", "@bundles/ApiBundle/Entity/oAuth2/Client.php", "/var/www/html/mautic/app/bundles/ApiBundle/Entity/oAuth2/Client.php");
    }
}
