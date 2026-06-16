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

/* @bundles/PointBundle/Entity/Point.php */
class __TwigTemplate_9cccb0acbf4d620f3f550c1e94127429 extends Template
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

namespace Mautic\\PointBundle\\Entity;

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
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Helper\\IntHelper;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27point:triggers:viewown\x27)\"),
        new Post(security: \"is_granted(\x27point:triggers:create\x27)\"),
        new Get(security: \"is_granted(\x27point:triggers:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27point:triggers:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27point:triggers:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27point:triggers:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27point:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27point:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Point extends FormEntity implements UuidInterface
{
    use UuidTrait;
    use ProjectTrait;
    public const ENTITY_NAME = \x27point\x27;

    /**
     * @var int
     */
    #[Groups([\x27point:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$type;

    /**
     * @var bool
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$repeatable = false;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$publishDown;

    /**
     * @var int
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$delta = 0;

    /**
     * @var array
     */
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$properties = [];

    /**
     * @var ArrayCollection<int,LeadPointLog>
     */
    private \$log;

    /**
     * @var Category|null
     **/
    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private \$category;

    #[Groups([\x27point:read\x27, \x27point:write\x27])]
    private ?Group \$group = null;

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    public function __construct()
    {
        \$this->log = new ArrayCollection();
        \$this->initializeProjects();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27points\x27)
            ->setCustomRepositoryClass(PointRepository::class)
            ->addIndex([\x27type\x27], \x27point_type_search\x27);

        \$builder->addIdColumns();

        \$builder->createField(\x27type\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->addPublishDates();

        \$builder->createField(\x27repeatable\x27, \x27boolean\x27)
            ->build();

        \$builder->addField(\x27delta\x27, \x27integer\x27);

        \$builder->addField(\x27properties\x27, \x27array\x27);

        \$builder->createOneToMany(\x27log\x27, \x27LeadPointLog\x27)
            ->mappedBy(\x27point\x27)
            ->cascadePersist()
            ->cascadeRemove()
            ->fetchExtraLazy()
            ->build();

        \$builder->addCategory();

        \$builder->createManyToOne(\x27group\x27, Group::class)
            ->addJoinColumn(\x27group_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27point_projects_xref\x27, \x27point_id\x27);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.core.name.required\x27,
        ]));

        \$metadata->addPropertyConstraint(\x27type\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.point.type.notblank\x27,
        ]));

        \$metadata->addPropertyConstraint(\x27delta\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.point.delta.notblank\x27,
        ]));

        \$metadata->addPropertyConstraint(\x27delta\x27, new Assert\\Range([
            \x27min\x27 => IntHelper::MIN_INTEGER_VALUE,
            \x27max\x27 => IntHelper::MAX_INTEGER_VALUE,
        ]));
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27point\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27category\x27,
                    \x27type\x27,
                    \x27description\x27,
                ]
            )
            ->addProperties(
                [
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27delta\x27,
                    \x27properties\x27,
                    \x27repeatable\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27point\x27);
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @param array \$properties
     *
     * @return self
     */
    public function setProperties(\$properties)
    {
        \$this->isChanged(\x27properties\x27, \$properties);

        \$this->properties = \$properties;

        return \$this;
    }

    /**
     * @return array
     */
    public function getProperties()
    {
        return \$this->properties;
    }

    /**
     * @param string \$type
     *
     * @return self
     */
    public function setType(\$type)
    {
        \$this->isChanged(\x27type\x27, \$type);
        \$this->type = \$type;

        return \$this;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return \$this->type;
    }

    public function convertToArray(): array
    {
        return get_object_vars(\$this);
    }

    /**
     * @param string \$description
     *
     * @return self
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

        return \$this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param string \$name
     *
     * @return self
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

    /**
     * @return self
     */
    public function addLog(LeadPointLog \$log)
    {
        \$this->log[] = \$log;

        return \$this;
    }

    public function removeLog(LeadPointLog \$log): void
    {
        \$this->log->removeElement(\$log);
    }

    /**
     * @return \\Doctrine\\Common\\Collections\\Collection
     */
    public function getLog()
    {
        return \$this->log;
    }

    /**
     * @param \\DateTime \$publishUp
     *
     * @return Point
     */
    public function setPublishUp(\$publishUp)
    {
        \$this->isChanged(\x27publishUp\x27, \$publishUp);
        \$this->publishUp = \$publishUp;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getPublishUp()
    {
        return \$this->publishUp;
    }

    /**
     * @param \\DateTime \$publishDown
     *
     * @return Point
     */
    public function setPublishDown(\$publishDown)
    {
        \$this->isChanged(\x27publishDown\x27, \$publishDown);
        \$this->publishDown = \$publishDown;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getPublishDown()
    {
        return \$this->publishDown;
    }

    /**
     * @return mixed
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @param mixed \$category
     */
    public function setCategory(\$category): void
    {
        \$this->category = \$category;
    }

    /**
     * @return mixed
     */
    public function getDelta()
    {
        return \$this->delta;
    }

    /**
     * @param mixed \$delta
     */
    public function setDelta(\$delta): void
    {
        \$this->delta = (int) \$delta;
    }

    /**
     * @param bool \$repeatable
     *
     * @return Point
     */
    public function setRepeatable(\$repeatable)
    {
        \$this->isChanged(\x27repeatable\x27, \$repeatable);
        \$this->repeatable = \$repeatable;

        return \$this;
    }

    /**
     * @return bool
     */
    public function getRepeatable()
    {
        return \$this->repeatable;
    }

    public function getGroup(): ?Group
    {
        return \$this->group;
    }

    public function setGroup(?Group \$group): void
    {
        \$this->group = \$group;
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
        return "@bundles/PointBundle/Entity/Point.php";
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
        return new Source("", "@bundles/PointBundle/Entity/Point.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/Point.php");
    }
}
