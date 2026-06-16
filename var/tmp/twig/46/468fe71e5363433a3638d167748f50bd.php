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

/* @bundles/UserBundle/Entity/Permission.php */
class __TwigTemplate_09b83e23e3a29c75ea6112d7fcaced45 extends Template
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
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\CacheInvalidateInterface;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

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
        \x27groups\x27                  => [\x27permission:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27permission:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Permission implements CacheInvalidateInterface, UuidInterface
{
    use UuidTrait;

    public const CACHE_NAMESPACE = \x27Permission\x27;

    /**
     * @var int
     */
    #[Groups([\x27permission:read\x27, \x27role:read\x27])]
    protected \$id;

    /**
     * @var string
     */
    #[Groups([\x27permission:read\x27, \x27permission:write\x27, \x27role:read\x27])]
    protected \$bundle;

    /**
     * @var string
     */
    #[Groups([\x27permission:read\x27, \x27permission:write\x27, \x27role:read\x27])]
    protected \$name;

    /**
     * @var Role
     */
    #[Groups([\x27permission:read\x27, \x27permission:write\x27, \x27role:read\x27])]
    protected \$role;

    /**
     * @var int
     */
    #[Groups([\x27permission:read\x27, \x27permission:write\x27, \x27role:read\x27])]
    protected \$bitwise;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27permissions\x27)
            ->setCustomRepositoryClass(PermissionRepository::class)
            ->addUniqueConstraint([\x27bundle\x27, \x27name\x27, \x27role_id\x27], \x27unique_perm\x27);

        \$builder->addId();

        \$builder->createField(\x27bundle\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27name\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createManyToOne(\x27role\x27, \x27Role\x27)
            ->inversedBy(\x27permissions\x27)
            ->addJoinColumn(\x27role_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->isOwnershipParent()
            ->build();

        \$builder->addField(\x27bitwise\x27, \x27integer\x27);

        static::addUuidField(\$builder);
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
     * Set bundle.
     *
     * @param string \$bundle
     *
     * @return Permission
     */
    public function setBundle(\$bundle)
    {
        \$this->bundle = \$bundle;

        return \$this;
    }

    /**
     * Get bundle.
     *
     * @return string
     */
    public function getBundle()
    {
        return \$this->bundle;
    }

    /**
     * Set bitwise.
     *
     * @param int \$bitwise
     *
     * @return Permission
     */
    public function setBitwise(\$bitwise)
    {
        \$this->bitwise = \$bitwise;

        return \$this;
    }

    /**
     * Get bitwise.
     *
     * @return int
     */
    public function getBitwise()
    {
        return \$this->bitwise;
    }

    /**
     * Set role.
     *
     * @return Permission
     */
    public function setRole(?Role \$role = null)
    {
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
     * Set name.
     *
     * @param string \$name
     *
     * @return Permission
     */
    public function setName(\$name)
    {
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

    public function getCacheNamespacesToDelete(): array
    {
        return [self::CACHE_NAMESPACE];
    }

    public function getPermissionUser(): mixed
    {
        return \$this->getRole()->getCreatedBy();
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
        return "@bundles/UserBundle/Entity/Permission.php";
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
        return new Source("", "@bundles/UserBundle/Entity/Permission.php", "/var/www/html/mautic/app/bundles/UserBundle/Entity/Permission.php");
    }
}
