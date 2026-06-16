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

/* @bundles/UserBundle/Entity/Role.php */
class __TwigTemplate_2a88506386122d010c9f9018cf76ee01 extends Template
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
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\CacheInvalidateInterface;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27user:roles:viewown\x27)\"),
        new Post(security: \"is_granted(\x27user:roles:create\x27)\"),
        new Get(security: \"is_granted(\x27user:roles:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27user:roles:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27user:roles:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27user:roles:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27role:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27permissions\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27role:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Role extends FormEntity implements CacheInvalidateInterface, UuidInterface
{
    use UuidTrait;
    public const CACHE_NAMESPACE = \x27Role\x27;
    /**
     * @var int
     */
    #[Groups([\x27role:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27role:read\x27, \x27role:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27role:read\x27, \x27role:write\x27])]
    private \$description;

    /**
     * @var bool
     */
    #[Groups([\x27role:read\x27, \x27role:write\x27])]
    private \$isAdmin = false;

    /**
     * @var ArrayCollection<int, Permission>
     */
    #[Groups([\x27role:read\x27, \x27role:write\x27])]
    private \$permissions;

    /**
     * @var array
     */
    #[Groups([\x27role:read\x27, \x27role:write\x27])]
    private \$rawPermissions;

    /**
     * @var ArrayCollection<int, User>
     */
    private \$users;

    public function __construct()
    {
        \$this->permissions = new ArrayCollection();
        \$this->users       = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27roles\x27)
            ->setCustomRepositoryClass(RoleRepository::class);

        \$builder->addIdColumns();

        \$builder->createField(\x27isAdmin\x27, \x27boolean\x27)
            ->columnName(\x27is_admin\x27)
            ->build();

        \$builder->createOneToMany(\x27permissions\x27, \x27Permission\x27)
            ->orphanRemoval()
            ->mappedBy(\x27role\x27)
            ->cascadePersist()
            ->cascadeRemove()
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27rawPermissions\x27, \x27array\x27)
            ->columnName(\x27readable_permissions\x27)
            ->build();

        \$builder->createOneToMany(\x27users\x27, \x27User\x27)
            ->mappedBy(\x27role\x27)
            ->fetchExtraLazy()
            ->build();

        static::addUuidField(\$builder);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.core.name.required\x27]
        ));
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27role\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                    \x27isAdmin\x27,
                    \x27rawPermissions\x27,
                ]
            )
            ->build();
    }

    /**
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * Set name.
     *
     * @param string \$name
     *
     * @return Role
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27name\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return \$this->name;
    }

    /**
     * Add permissions.
     *
     * @return Role
     */
    public function addPermission(Permission \$permissions)
    {
        \$permissions->setRole(\$this);

        \$this->permissions[] = \$permissions;

        return \$this;
    }

    /**
     * Remove permissions.
     */
    public function removePermission(Permission \$permissions): void
    {
        \$this->permissions->removeElement(\$permissions);
    }

    /**
     * Get permissions.
     *
     * @return \\Doctrine\\Common\\Collections\\Collection
     */
    public function getPermissions()
    {
        return \$this->permissions;
    }

    /**
     * Set description.
     *
     * @param string \$description
     *
     * @return Role
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

        return \$this;
    }

    /**
     * Get description.
     *
     * @return string
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * Set isAdmin.
     *
     * @param bool \$isAdmin
     *
     * @return Role
     */
    public function setIsAdmin(\$isAdmin)
    {
        \$this->isChanged(\x27isAdmin\x27, \$isAdmin);
        \$this->isAdmin = \$isAdmin;

        return \$this;
    }

    /**
     * Get isAdmin.
     *
     * @return bool
     */
    public function getIsAdmin()
    {
        return \$this->isAdmin;
    }

    /**
     * Get isAdmin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        return \$this->getIsAdmin();
    }

    /**
     * Simply used to store a readable format of permissions for the changelog.
     */
    public function setRawPermissions(array \$permissions): void
    {
        \$this->isChanged(\x27rawPermissions\x27, \$permissions);
        \$this->rawPermissions = \$permissions;
    }

    /**
     * Get rawPermissions.
     *
     * @return array
     */
    public function getRawPermissions()
    {
        return \$this->rawPermissions;
    }

    /**
     * Add users.
     *
     * @return Role
     */
    public function addUser(User \$users)
    {
        \$this->users[] = \$users;

        return \$this;
    }

    /**
     * Remove users.
     */
    public function removeUser(User \$users): void
    {
        \$this->users->removeElement(\$users);
    }

    /**
     * Get users.
     *
     * @return \\Doctrine\\Common\\Collections\\Collection
     */
    public function getUsers()
    {
        return \$this->users;
    }

    public function getCacheNamespacesToDelete(): array
    {
        return [
            self::CACHE_NAMESPACE,
            User::CACHE_NAMESPACE,
        ];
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
        return "@bundles/UserBundle/Entity/Role.php";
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
        return new Source("", "@bundles/UserBundle/Entity/Role.php", "/var/www/html/mautic/app/bundles/UserBundle/Entity/Role.php");
    }
}
