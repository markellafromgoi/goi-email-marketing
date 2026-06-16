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

/* @bundles/PointBundle/Entity/Trigger.php */
class __TwigTemplate_9daf6ebc78a4eb4ef7308247cfd66f01 extends Template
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
        \x27groups\x27                  => [\x27trigger:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27, \x27events\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27trigger:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Trigger extends FormEntity implements UuidInterface
{
    use UuidTrait;
    use ProjectTrait;
    public const ENTITY_NAME = \x27point_trigger\x27;

    /**
     * @var int
     */
    #[Groups([\x27trigger:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$description;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$publishDown;

    /**
     * @var int
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$points = 0;

    /**
     * @var string
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$color = \x27a0acb8\x27;

    /**
     * @var bool
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$triggerExistingLeads = false;

    /**
     * @var Category|null
     **/
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$category;

    /**
     * @var ArrayCollection<int, TriggerEvent>
     */
    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private \$events;

    #[Groups([\x27trigger:read\x27, \x27trigger:write\x27])]
    private ?Group \$group = null;

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    public function __construct()
    {
        \$this->events = new ArrayCollection();
        \$this->initializeProjects();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27point_triggers\x27)
            ->setCustomRepositoryClass(TriggerRepository::class);

        \$builder->addIdColumns();

        \$builder->addPublishDates();

        \$builder->addField(\x27points\x27, \x27integer\x27);

        \$builder->createField(\x27color\x27, \x27string\x27)
            ->length(7)
            ->build();

        \$builder->createField(\x27triggerExistingLeads\x27, \x27boolean\x27)
            ->columnName(\x27trigger_existing_leads\x27)
            ->build();

        \$builder->addCategory();

        \$builder->createOneToMany(\x27events\x27, \x27TriggerEvent\x27)
            ->setIndexBy(\x27id\x27)
            ->setOrderBy([\x27order\x27 => \x27ASC\x27])
            ->mappedBy(\x27trigger\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createManyToOne(\x27group\x27, Group::class)
            ->addJoinColumn(\x27group_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27point_trigger_projects_xref\x27, \x27point_trigger_id\x27);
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
        \$metadata->setGroupPrefix(\x27trigger\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27category\x27,
                    \x27description\x27,
                ]
            )
            ->addProperties(
                [
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27points\x27,
                    \x27color\x27,
                    \x27events\x27,
                    \x27triggerExistingLeads\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27trigger\x27);
    }

    /**
     * @param string \$prop
     * @param mixed  \$val
     */
    protected function isChanged(\$prop, \$val)
    {
        if (\x27events\x27 == \$prop) {
            // changes are already computed so just add them
            \$this->changes[\$prop][\$val[0] ?? \x27\x27] = \$val[1];
        } else {
            parent::isChanged(\$prop, \$val);
        }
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
     * Set description.
     *
     * @param string \$description
     *
     * @return Trigger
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
     * Set name.
     *
     * @param string \$name
     *
     * @return Trigger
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
     * Add events.
     *
     * @return Point
     */
    public function addTriggerEvent(\$key, TriggerEvent \$event)
    {
        if (\$changes = \$event->getChanges()) {
            \$this->isChanged(\x27events\x27, [\$key, \$changes]);
        }
        \$this->events[\$key] = \$event;

        return \$this;
    }

    /**
     * Remove events.
     */
    public function removeTriggerEvent(TriggerEvent \$event): void
    {
        \$this->events->removeElement(\$event);
    }

    /**
     * Get events.
     *
     * @return \\Doctrine\\Common\\Collections\\Collection
     */
    public function getEvents()
    {
        return \$this->events;
    }

    /**
     * Set publishUp.
     *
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
     * Get publishUp.
     *
     * @return \\DateTimeInterface
     */
    public function getPublishUp()
    {
        return \$this->publishUp;
    }

    /**
     * Set publishDown.
     *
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
     * Get publishDown.
     *
     * @return \\DateTimeInterface
     */
    public function getPublishDown()
    {
        return \$this->publishDown;
    }

    /**
     * @return mixed
     */
    public function getPoints()
    {
        return \$this->points;
    }

    /**
     * @param mixed \$points
     */
    public function setPoints(\$points): void
    {
        \$this->isChanged(\x27points\x27, \$points);
        \$this->points = \$points;
    }

    /**
     * @return mixed
     */
    public function getColor()
    {
        return \$this->color;
    }

    /**
     * @param mixed \$color
     */
    public function setColor(\$color): void
    {
        \$this->color = \$color;
    }

    /**
     * @return mixed
     */
    public function getTriggerExistingLeads()
    {
        return \$this->triggerExistingLeads;
    }

    /**
     * @param mixed \$triggerExistingLeads
     */
    public function setTriggerExistingLeads(\$triggerExistingLeads): void
    {
        \$this->triggerExistingLeads = \$triggerExistingLeads;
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

    public function getGroup(): ?Group
    {
        return \$this->group;
    }

    public function setGroup(Group \$group): void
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
        return "@bundles/PointBundle/Entity/Trigger.php";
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
        return new Source("", "@bundles/PointBundle/Entity/Trigger.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/Trigger.php");
    }
}
