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

/* @bundles/UserBundle/Entity/User.php */
class __TwigTemplate_ef5a7824108310abc83fe10dde138083 extends Template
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

namespace Mautic\\UserBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\CacheInvalidateInterface;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\UserBundle\\Form\\Validator\\Constraints\\NotWeak;
use Symfony\\Bridge\\Doctrine\\Validator\\Constraints\\UniqueEntity;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Security\\Core\\User\\EquatableInterface;
use Symfony\\Component\\Security\\Core\\User\\PasswordAuthenticatedUserInterface;
use Symfony\\Component\\Security\\Core\\User\\UserInterface;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    shortName: \x27User\x27,
    operations: [
        new GetCollection(uriTemplate: \x27/users\x27, security: \"is_granted(\x27user:users:viewown\x27)\"),
        new Post(uriTemplate: \x27/users\x27, security: \"is_granted(\x27user:users:create\x27)\", processor: \\Mautic\\UserBundle\\ApiPlatform\\UserProcessor::class),
        new Get(uriTemplate: \x27/users/{id}\x27, security: \"is_granted(\x27user:users:viewown\x27, object)\"),
        new Put(uriTemplate: \x27/users/{id}\x27, security: \"is_granted(\x27user:users:editown\x27, object)\", processor: \\Mautic\\UserBundle\\ApiPlatform\\UserProcessor::class),
        new Patch(uriTemplate: \x27/users/{id}\x27, security: \"is_granted(\x27user:users:editother\x27, object)\", processor: \\Mautic\\UserBundle\\ApiPlatform\\UserProcessor::class),
        new Delete(uriTemplate: \x27/users/{id}\x27, security: \"is_granted(\x27user:users:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27user:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27user:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class User extends FormEntity implements UserInterface, EquatableInterface, PasswordAuthenticatedUserInterface, CacheInvalidateInterface
{
    public const CACHE_NAMESPACE = \x27User\x27;

    /**
     * @var ?int
     */
    #[Groups([\x27user:read\x27])]
    protected \$id;

    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    protected ?string \$username = null;

    /**
     * @var string
     */
    protected \$password;

    /**
     * Used for when updating the password.
     *
     * @var ?string
     */
    #[Groups([\x27user:write\x27])]
    private \$plainPassword;

    /**
     * Used for updating account.
     *
     * @var ?string
     */
    private \$currentPassword;

    /**
     * @var string
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$firstName;

    /**
     * @var string
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$lastName;

    /**
     * @var string
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$email;

    /**
     * @var string|null
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$position;

    /**
     * @var Role
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$role;

    /**
     * @var string|null
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$timezone = \x27\x27;

    /**
     * @var string|null
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$locale = \x27\x27;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27user:read\x27])]
    private \$lastLogin;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27user:read\x27])]
    private \$lastActive;

    /**
     * Stores active role permissions.
     */
    private \$activePermissions;

    /**
     * @var array
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$preferences = [];

    /**
     * @var string|null
     */
    #[Groups([\x27user:read\x27, \x27user:write\x27])]
    private \$signature;

    /**
     * @param bool \$guest
     */
    public function __construct(
        private \$guest = false,
    ) {
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27users\x27)
            ->setCustomRepositoryClass(UserRepository::class);

        \$builder->addId();

        \$builder->createField(\x27username\x27, \x27string\x27)
            ->length(191)
            ->unique()
            ->build();

        \$builder->createField(\x27password\x27, \x27string\x27)
            ->length(64)
            ->build();

        \$builder->createField(\x27firstName\x27, \x27string\x27)
            ->columnName(\x27first_name\x27)
            ->length(191)
            ->build();

        \$builder->createField(\x27lastName\x27, \x27string\x27)
            ->columnName(\x27last_name\x27)
            ->length(191)
            ->build();

        \$builder->createField(\x27email\x27, \x27string\x27)
            ->length(191)
            ->unique()
            ->build();

        \$builder->createField(\x27position\x27, \x27string\x27)
            ->length(191)
            ->nullable()
            ->build();

        \$builder->createManyToOne(\x27role\x27, \x27Role\x27)
            ->inversedBy(\x27users\x27)
            ->cascadeMerge()
            ->addJoinColumn(\x27role_id\x27, \x27id\x27, false)
            ->build();

        \$builder->createField(\x27timezone\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27locale\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27lastLogin\x27, \x27datetime\x27)
            ->columnName(\x27last_login\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27lastActive\x27, \x27datetime\x27)
            ->columnName(\x27last_active\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27preferences\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27signature\x27, \x27text\x27)
            ->nullable()
            ->build();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27username\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.user.user.username.notblank\x27]
        ));

        \$metadata->addConstraint(new UniqueEntity(
            [
                \x27fields\x27           => [\x27username\x27],
                \x27message\x27          => \x27mautic.user.user.username.unique\x27,
                \x27repositoryMethod\x27 => \x27checkUniqueUsernameEmail\x27,
            ]
        ));

        \$metadata->addPropertyConstraint(\x27firstName\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.user.user.firstname.notblank\x27]
        ));

        \$metadata->addPropertyConstraint(\x27lastName\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.user.user.lastname.notblank\x27]
        ));

        \$metadata->addPropertyConstraint(\x27email\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.user.user.email.valid\x27]
        ));

        \$metadata->addPropertyConstraint(\x27email\x27, new Assert\\Email(
            [
                \x27message\x27 => \x27mautic.user.user.email.valid\x27,
                \x27groups\x27  => [\x27SecondPass\x27],
            ]
        ));

        \$metadata->addConstraint(new UniqueEntity(
            [
                \x27fields\x27           => [\x27email\x27],
                \x27message\x27          => \x27mautic.user.user.email.unique\x27,
                \x27repositoryMethod\x27 => \x27checkUniqueUsernameEmail\x27,
            ]
        ));

        \$metadata->addPropertyConstraint(\x27position\x27, new Assert\\Length(
            [
                \x27max\x27        => 191,
                \x27maxMessage\x27 => \x27mautic.user.user.position.toolong\x27,
            ]
        ));

        \$metadata->addPropertyConstraint(\x27role\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.user.user.role.notblank\x27]
        ));

        \$metadata->addPropertyConstraint(\x27plainPassword\x27, new Assert\\NotBlank(
            [
                \x27message\x27 => \x27mautic.user.user.password.notblank\x27,
                \x27groups\x27  => [\x27CheckPasswordNotBlank\x27],
            ]
        ));

        \$metadata->addPropertyConstraint(\x27plainPassword\x27, new Assert\\Length(
            [
                \x27min\x27        => 6,
                \x27minMessage\x27 => \x27mautic.user.user.password.minlength\x27,
                \x27groups\x27     => [\x27CheckPassword\x27],
            ]
        ));

        \$metadata->addPropertyConstraint(\x27plainPassword\x27, new NotWeak(
            [
                \x27message\x27    => \x27mautic.user.user.password.weak\x27,
                \x27groups\x27     => [\x27CheckPassword\x27],
            ]
        ));

        \$metadata->setGroupSequence([\x27User\x27, \x27SecondPass\x27, \x27CheckPassword\x27]);
    }

    public static function determineValidationGroups(Form \$form): array
    {
        \$data   = \$form->getData();
        \$groups = [\x27User\x27, \x27SecondPass\x27];
        if (\$data instanceof User) {
            \$isNewUser        = !\$data->getId();
            \$hasPlainPassword = !empty(\$data->getPlainPassword());

            if (\$isNewUser) {
                \$groups[] = \$hasPlainPassword ? \x27CheckPassword\x27 : \x27CheckPasswordNotBlank\x27;
            } elseif (\$hasPlainPassword) {
                \$groups[] = \x27CheckPassword\x27;
            }
        }

        return \$groups;
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27user\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27username\x27,
                    \x27firstName\x27,
                    \x27lastName\x27,
                ]
            )
            ->addProperties(
                [
                    \x27email\x27,
                    \x27position\x27,
                    \x27role\x27,
                    \x27timezone\x27,
                    \x27locale\x27,
                    \x27lastLogin\x27,
                    \x27lastActive\x27,
                    \x27signature\x27,
                ]
            )
            ->build();
    }

    protected function isChanged(\$prop, \$val)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();
        if (\x27role\x27 == \$prop) {
            if (\$current && !\$val) {
                \$this->changes[\x27role\x27] = [\$current->getName().\x27 (\x27.\$current->getId().\x27)\x27, \$val];
            } elseif (!\$this->role && \$val) {
                \$this->changes[\x27role\x27] = [\$current, \$val->getName().\x27 (\x27.\$val->getId().\x27)\x27];
            } elseif (\$current && \$val && \$current->getId() != \$val->getId()) {
                \$this->changes[\x27role\x27] = [
                    \$current->getName().\x27(\x27.\$current->getId().\x27)\x27,
                    \$val->getName().\x27(\x27.\$val->getId().\x27)\x27,
                ];
            }
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    public function getUsername(): ?string
    {
        return \$this->username;
    }

    public function getUserIdentifier(): string
    {
        return \$this->username ?? \x27\x27;
    }

    public function getSalt(): ?string
    {
        // bcrypt generates its own salt
        return null;
    }

    public function getPassword(): ?string
    {
        return \$this->password;
    }

    /**
     * Get plain password.
     *
     * @return ?string
     */
    public function getPlainPassword()
    {
        return \$this->plainPassword;
    }

    /**
     * Get current password (that a user has typed into a form).
     *
     * @return ?string
     */
    public function getCurrentPassword()
    {
        return \$this->currentPassword;
    }

    public function getRoles(): array
    {
        \$roles = [];

        if (\$this->username) {
            \$roles = [
                (\$this->isAdmin()) ? \x27ROLE_ADMIN\x27 : \x27ROLE_USER\x27,
            ];

            if (defined(\x27MAUTIC_API_REQUEST\x27) && MAUTIC_API_REQUEST) {
                \$roles[] = \x27ROLE_API\x27;
            }
        }

        return \$roles;
    }

    #[\\Deprecated]
    public function eraseCredentials(): void
    {
    }

    /**
     * @return array<int, mixed>
     */
    public function __serialize(): array
    {
        \$this->plainPassword   = null;
        \$this->currentPassword = null;

        return [
            \$this->id,
            \$this->username,
            \$this->password,
            \$this->isPublished(),
        ];
    }

    /**
     * @param array<int, mixed> \$data
     */
    public function __unserialize(array \$data): void
    {
        [
            \$this->id,
            \$this->username,
            \$this->password,
            \$published,
        ] = \$data;
        \$this->setIsPublished(\$published);
    }

    /**
     * @return ?int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * Set username.
     *
     * @param string \$username
     *
     * @return User
     */
    public function setUsername(\$username)
    {
        \$this->isChanged(\x27username\x27, \$username);
        \$this->username = \$username;

        return \$this;
    }

    /**
     * Set password.
     *
     * @param string \$password
     *
     * @return User
     */
    public function setPassword(\$password)
    {
        \$this->password = \$password;

        return \$this;
    }

    /**
     * Set plain password.
     *
     * @return User
     */
    public function setPlainPassword(\$plainPassword)
    {
        \$this->plainPassword = \$plainPassword;

        return \$this;
    }

    /**
     * Set current password.
     *
     * @return User
     */
    public function setCurrentPassword(\$currentPassword)
    {
        \$this->currentPassword = \$currentPassword;

        return \$this;
    }

    /**
     * Set firstName.
     *
     * @param string \$firstName
     *
     * @return User
     */
    public function setFirstName(\$firstName)
    {
        \$this->isChanged(\x27firstName\x27, \$firstName);
        \$this->firstName = \$firstName;

        return \$this;
    }

    /**
     * Get firstName.
     *
     * @return string
     */
    public function getFirstName()
    {
        return \$this->firstName;
    }

    /**
     * Set lastName.
     *
     * @param string \$lastName
     *
     * @return User
     */
    public function setLastName(\$lastName)
    {
        \$this->isChanged(\x27lastName\x27, \$lastName);
        \$this->lastName = \$lastName;

        return \$this;
    }

    /**
     * Get lastName.
     *
     * @return string
     */
    public function getLastName()
    {
        return \$this->lastName;
    }

    /**
     * Get full name.
     *
     * @param bool \$lastFirst
     */
    public function getName(\$lastFirst = false): string
    {
        return (\$lastFirst) ? \$this->lastName.\x27, \x27.\$this->firstName : \$this->firstName.\x27 \x27.\$this->lastName;
    }

    /**
     * Set email.
     *
     * @param string \$email
     *
     * @return User
     */
    public function setEmail(\$email)
    {
        \$this->isChanged(\x27email\x27, \$email);
        \$this->email = \$email;

        return \$this;
    }

    /**
     * Get email.
     *
     * @return string
     */
    public function getEmail()
    {
        return \$this->email;
    }

    /**
     * Set role.
     *
     * @return User
     */
    public function setRole(?Role \$role = null)
    {
        \$this->isChanged(\x27role\x27, \$role);
        \$this->role = \$role;

        return \$this;
    }

    /**
     * Get role.
     *
     * @return Role
     */
    public function getRole()
    {
        return \$this->role;
    }

    /**
     * Set active permissions.
     *
     * @return User
     */
    public function setActivePermissions(array \$permissions)
    {
        \$this->activePermissions = \$permissions;

        return \$this;
    }

    /**
     * Get active permissions.
     *
     * @return mixed
     */
    public function getActivePermissions()
    {
        return \$this->activePermissions;
    }

    /**
     * Set position.
     *
     * @param string \$position
     *
     * @return User
     */
    public function setPosition(\$position)
    {
        \$this->isChanged(\x27position\x27, \$position);
        \$this->position = \$position;

        return \$this;
    }

    /**
     * Get position.
     *
     * @return string
     */
    public function getPosition()
    {
        return \$this->position;
    }

    /**
     * Set timezone.
     *
     * @param string \$timezone
     *
     * @return User
     */
    public function setTimezone(\$timezone)
    {
        \$this->isChanged(\x27timezone\x27, \$timezone);
        \$this->timezone = \$timezone;

        return \$this;
    }

    /**
     * Get timezone.
     *
     * @return string
     */
    public function getTimezone()
    {
        return \$this->timezone;
    }

    /**
     * @return User
     */
    public function setLocale(?string \$locale)
    {
        \$this->isChanged(\x27locale\x27, \$locale);
        \$this->locale = \$locale;

        return \$this;
    }

    /**
     * Get locale.
     *
     * @return string
     */
    public function getLocale()
    {
        return \$this->locale;
    }

    /**
     * Determines if user is admin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        if (null !== \$this->role) {
            return \$this->role->isAdmin();
        }

        return false;
    }

    /**
     * @return mixed
     */
    public function getLastLogin()
    {
        return \$this->lastLogin;
    }

    /**
     * @param mixed \$lastLogin
     */
    public function setLastLogin(\$lastLogin = null): void
    {
        if (empty(\$lastLogin)) {
            \$lastLogin = new \\DateTime();
        }
        \$this->lastLogin = \$lastLogin;
    }

    /**
     * @return mixed
     */
    public function getLastActive()
    {
        return \$this->lastActive;
    }

    /**
     * @param mixed \$lastActive
     */
    public function setLastActive(\$lastActive = null): void
    {
        if (empty(\$lastActive)) {
            \$lastActive = new \\DateTime();
        }
        \$this->lastActive = \$lastActive;
    }

    /**
     * @return mixed
     */
    public function getPreferences()
    {
        return \$this->preferences;
    }

    /**
     * @param mixed \$preferences
     */
    public function setPreferences(array \$preferences): void
    {
        \$this->preferences = \$preferences;
    }

    /**
     * Set signature.
     *
     * @param string \$signature
     *
     * @return User
     */
    public function setSignature(\$signature)
    {
        \$this->isChanged(\x27signature\x27, \$signature);
        \$this->signature = \$signature;

        return \$this;
    }

    /**
     * Get signature.
     *
     * @return string
     */
    public function getSignature()
    {
        return \$this->signature;
    }

    /**
     * Needed for SAML to work correctly.
     */
    public function isEqualTo(UserInterface \$user): bool
    {
        if (!\$user instanceof self) {
            return false;
        }

        \$thisUser = \$this->getId().\$this->getUserIdentifier().\$this->getPassword();
        \$thatUser = \$user->getId().\$user->getUserIdentifier().\$user->getPassword();

        return \$thisUser === \$thatUser;
    }

    /**
     * @return bool
     */
    public function isGuest()
    {
        return \$this->guest;
    }

    public function getCacheNamespacesToDelete(): array
    {
        return [self::CACHE_NAMESPACE];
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
        return "@bundles/UserBundle/Entity/User.php";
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
        return new Source("", "@bundles/UserBundle/Entity/User.php", "/var/www/html/mautic/app/bundles/UserBundle/Entity/User.php");
    }
}
