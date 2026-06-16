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

/* @bundles/PointBundle/Entity/TriggerEvent.php */
class __TwigTemplate_161c53db450037bc3536b809714e2eef extends Template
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
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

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
        \x27groups\x27                  => [\x27trigger_event:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27trigger_event:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class TriggerEvent implements UuidInterface
{
    use UuidTrait;

    /**
     * @var int|null
     */
    #[Groups([\x27trigger_event:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27trigger_event:read\x27, \x27trigger_event:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27trigger_event:read\x27, \x27trigger_event:write\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27trigger_event:read\x27, \x27trigger_event:write\x27])]
    private \$type;

    /**
     * @var int
     */
    #[Groups([\x27trigger_event:read\x27, \x27trigger_event:write\x27])]
    private \$order = 0;

    /**
     * @var array
     */
    #[Groups([\x27trigger_event:read\x27, \x27trigger_event:write\x27])]
    private \$properties = [];

    /**
     * @var Trigger
     */
    #[Groups([\x27trigger_event:read\x27, \x27trigger_event:write\x27])]
    private \$trigger;

    /**
     * @var ArrayCollection<int,LeadTriggerLog>
     */
    private \$log;

    /**
     * @var array
     */
    private \$changes;

    public function __clone(): void
    {
        \$this->id = null;
    }

    public function __construct()
    {
        \$this->log = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27point_trigger_events\x27)
            ->setCustomRepositoryClass(TriggerEventRepository::class)
            ->addIndex([\x27type\x27], \x27trigger_type_search\x27);

        \$builder->addIdColumns();

        \$builder->createField(\x27type\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27order\x27, \x27integer\x27)
            ->columnName(\x27action_order\x27)
            ->build();

        \$builder->addField(\x27properties\x27, \x27array\x27);

        \$builder->createManyToOne(\x27trigger\x27, \x27Trigger\x27)
            ->inversedBy(\x27events\x27)
            ->addJoinColumn(\x27trigger_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->isOwnershipParent()
            ->build();

        \$builder->createOneToMany(\x27log\x27, \x27LeadTriggerLog\x27)
            ->mappedBy(\x27event\x27)
            ->cascadePersist()
            ->cascadeRemove()
            ->fetchExtraLazy()
            ->build();

        static::addUuidField(\$builder);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27trigger\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                    \x27type\x27,
                    \x27order\x27,
                    \x27properties\x27,
                ]
            )
            ->build();
    }

    private function isChanged(\$prop, \$val): void
    {
        if (\$this->\$prop != \$val) {
            \$this->changes[\$prop] = [\$this->\$prop, \$val];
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
     * @param int \$order
     *
     * @return TriggerEvent
     */
    public function setOrder(\$order)
    {
        \$this->isChanged(\x27order\x27, \$order);

        \$this->order = \$order;

        return \$this;
    }

    /**
     * @return int
     */
    public function getOrder()
    {
        return \$this->order;
    }

    /**
     * @param array \$properties
     *
     * @return TriggerEvent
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
     * @return self
     */
    public function setTrigger(Trigger \$trigger)
    {
        \$this->trigger = \$trigger;

        return \$this;
    }

    /**
     * @return Trigger
     */
    public function getTrigger()
    {
        return \$this->trigger;
    }

    /**
     * @param string \$type
     *
     * @return TriggerEvent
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
     * @return TriggerEvent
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
     * @return TriggerEvent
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
    public function addLog(LeadTriggerLog \$log)
    {
        \$this->log[] = \$log;

        return \$this;
    }

    public function removeLog(LeadTriggerLog \$log): void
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

    public function getPermissionUser(): mixed
    {
        return \$this->getTrigger()->getCreatedBy();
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
        return "@bundles/PointBundle/Entity/TriggerEvent.php";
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
        return new Source("", "@bundles/PointBundle/Entity/TriggerEvent.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/TriggerEvent.php");
    }
}
