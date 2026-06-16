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

/* @bundles/StageBundle/Entity/Stage.php */
class __TwigTemplate_6648baa080775a8c92dc733e6331cdb1 extends Template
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

namespace Mautic\\StageBundle\\Entity;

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
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27stage:stages:viewown\x27)\"),
        new Post(security: \"is_granted(\x27stage:stages:create\x27)\"),
        new Get(security: \"is_granted(\x27stage:stages:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27stage:stages:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27stage:stages:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27stage:stages:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27stage:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27stage:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Stage extends FormEntity implements UuidInterface
{
    use UuidTrait;
    use ProjectTrait;

    /**
     * @var int
     */
    #[Groups([\x27stage:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27stage:read\x27, \x27stage:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27stage:read\x27, \x27stage:write\x27])]
    private \$description;

    /**
     * @var int
     */
    #[Groups([\x27stage:read\x27, \x27stage:write\x27])]
    private \$weight = 0;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27stage:read\x27, \x27stage:write\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27stage:read\x27, \x27stage:write\x27])]
    private \$publishDown;

    /**
     * @var ArrayCollection<int,LeadStageLog>
     */
    private \$log;

    /**
     * @var Category|null
     **/
    #[Groups([\x27stage:read\x27, \x27stage:write\x27])]
    private \$category;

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
        \$builder->setTable(\x27stages\x27)
            ->setCustomRepositoryClass(StageRepository::class);

        \$builder->addIdColumns();

        \$builder->createField(\x27weight\x27, \x27integer\x27)
            ->build();

        \$builder->addPublishDates();

        \$builder->createOneToMany(\x27log\x27, \x27LeadStageLog\x27)
            ->mappedBy(\x27stage\x27)
            ->cascadePersist()
            ->cascadeRemove()
            ->fetchExtraLazy()
            ->build();

        \$builder->addCategory();

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27stage_projects_xref\x27, \x27stage_id\x27);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.core.name.required\x27,
        ]));
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27stage\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27category\x27,
                    \x27weight\x27,
                    \x27description\x27,
                ]
            )
            ->addProperties(
                [
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27stage\x27);
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    public function setWeight(\$type): self
    {
        \$this->weight = (int) \$type;

        return \$this;
    }

    /**
     * @return int
     */
    public function getWeight()
    {
        return \$this->weight;
    }

    public function convertToArray(): array
    {
        return get_object_vars(\$this);
    }

    /**
     * @param string \$description
     */
    public function setDescription(\$description): self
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
     */
    public function setName(\$name): self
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

    public function addLog(LeadStageLog \$log): self
    {
        \$this->log[] = \$log;

        return \$this;
    }

    public function removeLog(LeadStageLog \$log): void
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
     */
    public function setPublishUp(\$publishUp): self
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
     */
    public function setPublishDown(\$publishDown): Stage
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
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/StageBundle/Entity/Stage.php";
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
        return new Source("", "@bundles/StageBundle/Entity/Stage.php", "/var/www/html/mautic/app/bundles/StageBundle/Entity/Stage.php");
    }
}
