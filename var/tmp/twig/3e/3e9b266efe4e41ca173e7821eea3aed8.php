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

/* @bundles/ProjectBundle/Entity/Project.php */
class __TwigTemplate_cdc024a8f90033625264fe07bc773cdd extends Template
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

namespace Mautic\\ProjectBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping\\ClassMetadata as OrmClassMetadata;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\ProjectBundle\\Validator\\Constraints\\UniqueName;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27project:projects:view\x27)\"),
        new Post(security: \"is_granted(\x27project:projects:create\x27)\"),
        new Get(security: \"is_granted(\x27project:projects:view\x27)\"),
        new Put(security: \"is_granted(\x27project:projects:edit\x27)\"),
        new Patch(security: \"is_granted(\x27project:projects:edit\x27)\"),
        new Delete(security: \"is_granted(\x27project:projects:delete\x27)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27project:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27project:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Project extends FormEntity implements UuidInterface
{
    use UuidTrait;

    public const TABLE_NAME = \x27projects\x27;

    #[Groups([\x27project:read\x27])]
    private ?int \$id = null;

    #[Groups([\x27project:read\x27, \x27project:write\x27])]
    private ?string \$description = null;

    #[Groups([\x27project:read\x27, \x27project:write\x27])]
    private ?string \$name = null;

    /**
     * @var mixed[]
     */
    #[Groups([\x27project:read\x27, \x27project:write\x27])]
    private array \$properties = [];

    /**
     * Transient property to store the count of entities associated with this project.
     * This is not persisted to the database.
     */
    public int \$entitiesCount = 0;

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    public static function loadMetadata(OrmClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(ProjectRepository::class)
            ->addUniqueConstraint([\x27name\x27], \x27unique_project_name\x27);

        \$builder->addIdColumns();

        \$builder->addField(\x27properties\x27, Types::JSON);

        static::addUuidField(\$builder);
    }

    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27project\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                ]
            )
            ->addProperties(
                [
                    \x27description\x27,
                    \x27properties\x27,
                ]
            )
            ->build();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(
            \x27name\x27,
            new NotBlank([\x27message\x27 => \x27mautic.core.name.required\x27])
        );
        \$metadata->addConstraint(new UniqueName());
    }

    public function getId(): ?int
    {
        return \$this->id;
    }

    public function getDescription(): ?string
    {
        return \$this->description;
    }

    public function setDescription(?string \$description): void
    {
        \$this->isChanged(\x27description\x27, \$description);

        \$this->description = \$description;
    }

    public function getName(): ?string
    {
        return \$this->name;
    }

    public function setName(?string \$name): void
    {
        \$this->isChanged(\x27name\x27, \$name);

        \$this->name = \$name;
    }

    /**
     * @return mixed[]
     */
    public function getProperties(): array
    {
        return \$this->properties;
    }

    /**
     * @param mixed[] \$properties
     */
    public function setProperties(array \$properties): void
    {
        \$this->isChanged(\x27properties\x27, \$properties);

        \$this->properties = \$properties;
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
        return "@bundles/ProjectBundle/Entity/Project.php";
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
        return new Source("", "@bundles/ProjectBundle/Entity/Project.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Entity/Project.php");
    }
}
