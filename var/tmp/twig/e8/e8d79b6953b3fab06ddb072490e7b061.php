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

/* @bundles/CampaignBundle/Entity/Event.php */
class __TwigTemplate_14f6613a6b433fe26c289ea3fdcee806 extends Template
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

namespace Mautic\\CampaignBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Collection;
use Doctrine\\Common\\Collections\\Criteria;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Validator\\EntityEvent;
use Mautic\\LeadBundle\\Entity\\Lead as Contact;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27campaign:campaigns:viewown\x27)\"),
        new Post(security: \"is_granted(\x27campaign:campaigns:create\x27)\"),
        new Get(security: \"is_granted(\x27campaign:campaigns:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27campaign:campaigns:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27campaign:campaigns:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27campaign:campaigns:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27event:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27event:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Event implements ChannelInterface, UuidInterface
{
    use UuidTrait;

    public const TABLE_NAME = \x27campaign_events\x27;

    public const ENTITY_NAME = \x27campaign_event\x27;

    public const TYPE_DECISION  = \x27decision\x27;

    public const TYPE_ACTION    = \x27action\x27;

    public const TYPE_CONDITION = \x27condition\x27;

    public const PATH_INACTION = \x27no\x27;

    public const PATH_ACTION   = \x27yes\x27;

    public const TRIGGER_MODE_DATE      = \x27date\x27;

    public const TRIGGER_MODE_INTERVAL  = \x27interval\x27;

    public const TRIGGER_MODE_IMMEDIATE = \x27immediate\x27;

    public const TRIGGER_MODE_OPTIMIZED = \x27optimized\x27;

    public const CHANNEL_EMAIL = \x27email\x27;

    /**
     * @var int
     */
    #[Groups([\x27event:read\x27, \x27campaign:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$type;

    /**
     * @var string
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$eventType;

    /**
     * @var int
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$order = 0;

    /**
     * @var array
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$properties = [];

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerDate;

    /**
     * @var int|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerInterval = 0;

    /**
     * @var string|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerIntervalUnit;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerHour;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerRestrictedStartHour;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerRestrictedStopHour;

    /**
     * @var array|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerRestrictedDaysOfWeek = [];

    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private ?int \$triggerWindow = null;

    /**
     * @var string|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$triggerMode;

    /**
     * @var Campaign
     */
    #[Groups([\x27event:write\x27])]
    private \$campaign;

    /**
     * @var ArrayCollection<int, Event>
     **/
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$children;

    /**
     * @var Event|null
     **/
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$parent;

    /**
     * @var string|null
     **/
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$decisionPath;

    /**
     * @var string|null
     **/
    private \$tempId;

    /**
     * @var ArrayCollection<int, LeadEventLog>
     */
    private \$log;

    /**
     * Used by API to house contact specific logs.
     *
     * @var array
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27])]
    private \$contactLog = [];

    /**
     * @var string|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$channel;

    /**
     * @var string|null
     */
    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private \$channelId;

    /**
     * @var array
     */
    private \$changes = [];

    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private ?\\DateTimeInterface \$deleted = null;

    private int \$failedCount = 0;

    #[Groups([\x27event:read\x27, \x27event:write\x27, \x27campaign:read\x27])]
    private ?Event \$redirectEvent;

    /**
     * Collection of events that redirect to this event.
     *
     * @var ArrayCollection<int, Event>
     */
    private Collection \$redirectingEvents;

    public function __construct()
    {
        \$this->log               = new ArrayCollection();
        \$this->children          = new ArrayCollection();
        \$this->redirectEvent     = null;
        \$this->redirectingEvents = new ArrayCollection();
    }

    public function __clone()
    {
        \$this->tempId            = null;
        \$this->campaign          = null;
        \$this->channel           = null;
        \$this->channelId         = null;
        \$this->redirectEvent     = null;
        \$this->redirectingEvents = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(EventRepository::class)
            ->addIndex([\x27type\x27, \x27event_type\x27], \x27campaign_event_search\x27)
            ->addIndex([\x27event_type\x27], \x27campaign_event_type\x27)
            ->addIndex([\x27channel\x27, \x27channel_id\x27], \x27campaign_event_channel\x27);

        \$builder->addIdColumns();

        \$builder->createField(\x27type\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27eventType\x27, \x27string\x27)
            ->columnName(\x27event_type\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27order\x27, \x27integer\x27)
            ->columnName(\x27event_order\x27)
            ->build();

        \$builder->addField(\x27properties\x27, \x27array\x27);

        \$builder->addNullableField(\x27deleted\x27, \x27datetime\x27);

        \$builder->createManyToOne(\x27redirectEvent\x27, \x27Event\x27)
            ->cascadePersist()
            ->addJoinColumn(\x27redirect_event_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createOneToMany(\x27redirectingEvents\x27, \x27Event\x27)
            ->mappedBy(\x27redirectEvent\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27triggerDate\x27, \x27datetime\x27)
            ->columnName(\x27trigger_date\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerInterval\x27, \x27integer\x27)
            ->columnName(\x27trigger_interval\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerIntervalUnit\x27, \x27string\x27)
            ->columnName(\x27trigger_interval_unit\x27)
            ->length(1)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerHour\x27, \x27time\x27)
            ->columnName(\x27trigger_hour\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerRestrictedStartHour\x27, \x27time\x27)
            ->columnName(\x27trigger_restricted_start_hour\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerRestrictedStopHour\x27, \x27time\x27)
            ->columnName(\x27trigger_restricted_stop_hour\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerRestrictedDaysOfWeek\x27, \x27array\x27)
            ->columnName(\x27trigger_restricted_dow\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerWindow\x27, \x27integer\x27)
            ->columnName(\x27trigger_window\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27triggerMode\x27, \x27string\x27)
            ->columnName(\x27trigger_mode\x27)
            ->length(10)
            ->nullable()
            ->build();

        \$builder->createManyToOne(\x27campaign\x27, \x27Campaign\x27)
            ->inversedBy(\x27events\x27)
            ->addJoinColumn(\x27campaign_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->isOwnershipParent()
            ->build();

        \$builder->createOneToMany(\x27children\x27, \x27Event\x27)
            ->setIndexBy(\x27id\x27)
            ->setOrderBy([\x27order\x27 => \x27ASC\x27])
            ->mappedBy(\x27parent\x27)
            ->build();

        \$builder->createManyToOne(\x27parent\x27, \x27Event\x27)
            ->inversedBy(\x27children\x27)
            ->cascadePersist()
            ->addJoinColumn(\x27parent_id\x27, \x27id\x27)
            ->build();

        \$builder->createField(\x27decisionPath\x27, \x27string\x27)
            ->columnName(\x27decision_path\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27tempId\x27, \x27string\x27)
            ->columnName(\x27temp_id\x27)
            ->nullable()
            ->build();

        \$builder->createOneToMany(\x27log\x27, \x27LeadEventLog\x27)
            ->mappedBy(\x27event\x27)
            ->cascadePersist()
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27channel\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27channelId\x27, Types::STRING)
            ->columnName(\x27channel_id\x27)
            ->length(64)
            ->nullable()
            ->build();

        \$builder->createField(\x27failedCount\x27, \x27integer\x27)
            ->columnName(\x27failed_count\x27)
            ->build();

        static::addUuidField(\$builder);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27campaignEvent\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                    \x27type\x27,
                    \x27eventType\x27,
                    \x27channel\x27,
                    \x27channelId\x27,
                ]
            )
            ->addProperties(
                [
                    \x27order\x27,
                    \x27properties\x27,
                    \x27triggerDate\x27,
                    \x27triggerInterval\x27,
                    \x27triggerIntervalUnit\x27,
                    \x27triggerHour\x27,
                    \x27triggerRestrictedStartHour\x27,
                    \x27triggerRestrictedStopHour\x27,
                    \x27triggerRestrictedDaysOfWeek\x27,
                    \x27triggerMode\x27,
                    \x27decisionPath\x27,
                    \x27channel\x27,
                    \x27channelId\x27,
                    \x27parent\x27,
                    \x27children\x27,
                ]
            )
            ->setMaxDepth(1, \x27parent\x27)
            ->setMaxDepth(1, \x27children\x27)

            // Add standalone groups
            ->setGroupPrefix(\x27campaignEventStandalone\x27)
             ->addListProperties(
                 [
                     \x27id\x27,
                     \x27name\x27,
                     \x27description\x27,
                     \x27type\x27,
                     \x27eventType\x27,
                     \x27channel\x27,
                     \x27channelId\x27,
                 ]
             )
             ->addProperties(
                 [
                     \x27campaign\x27,
                     \x27order\x27,
                     \x27properties\x27,
                     \x27triggerDate\x27,
                     \x27triggerInterval\x27,
                     \x27triggerIntervalUnit\x27,
                     \x27triggerHour\x27,
                     \x27triggerRestrictedStartHour\x27,
                     \x27triggerRestrictedStopHour\x27,
                     \x27triggerRestrictedDaysOfWeek\x27,
                     \x27triggerMode\x27,
                     \x27children\x27,
                     \x27parent\x27,
                     \x27decisionPath\x27,
                 ]
             )

            // Include logs
            ->setGroupPrefix(\x27campaignEventWithLogs\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                    \x27type\x27,
                    \x27eventType\x27,
                    \x27contactLog\x27,
                    \x27triggerDate\x27,
                    \x27triggerInterval\x27,
                    \x27triggerIntervalUnit\x27,
                    \x27triggerHour\x27,
                    \x27triggerRestrictedStartHour\x27,
                    \x27triggerRestrictedStopHour\x27,
                    \x27triggerRestrictedDaysOfWeek\x27,
                    \x27triggerMode\x27,
                    \x27decisionPath\x27,
                    \x27order\x27,
                    \x27parent\x27,
                    \x27channel\x27,
                    \x27channelId\x27,
                ]
            )
            ->addProperties(
                [
                    \x27campaign\x27,
                ]
            )
             ->build();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addConstraint(new EntityEvent());
    }

    /**
     * @param string \$prop
     * @param mixed  \$val
     */
    private function isChanged(\$prop, \$val): void
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();
        if (\x27category\x27 == \$prop || \x27parent\x27 == \$prop) {
            \$currentId = (\$current) ? \$current->getId() : \x27\x27;
            \$newId     = (\$val) ? \$val->getId() : null;
            if (\$currentId != \$newId) {
                \$this->changes[\$prop] = [\$currentId, \$newId];
            }
        } elseif (\$this->\$prop != \$val) {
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

    public function nullId(): void
    {
        \$this->id = null;
    }

    /**
     * @param int \$order
     *
     * @return Event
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
     * @return Event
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
     * @return Event
     */
    public function setCampaign(Campaign \$campaign)
    {
        \$this->campaign = \$campaign;

        return \$this;
    }

    /**
     * @return Campaign
     */
    public function getCampaign()
    {
        return \$this->campaign;
    }

    /**
     * @param string \$type
     *
     * @return Event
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
     * @return Event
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
     * @return Event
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
     * @return Event
     */
    public function addLog(LeadEventLog \$log)
    {
        \$this->log[] = \$log;

        return \$this;
    }

    /**
     * Remove log.
     */
    public function removeLog(LeadEventLog \$log): void
    {
        \$this->log->removeElement(\$log);
    }

    /**
     * @return Collection
     */
    public function getLog()
    {
        return \$this->log;
    }

    /**
     * Get log for a contact and a rotation.
     *
     * @return LeadEventLog|null
     */
    public function getLogByContactAndRotation(Contact \$contact, \$rotation)
    {
        \$criteria = Criteria::create()
            ->where(Criteria::expr()->eq(\x27lead\x27, \$contact))
            ->andWhere(Criteria::expr()->eq(\x27rotation\x27, \$rotation))
            ->setMaxResults(1);

        \$log = \$this->getLog()->matching(\$criteria);

        if (count(\$log)) {
            return \$log->first();
        }

        return null;
    }

    /**
     * Add children.
     *
     * @return Event
     */
    public function addChild(Event \$children)
    {
        \$this->children[] = \$children;

        return \$this;
    }

    /**
     * Remove children.
     */
    public function removeChild(Event \$children): void
    {
        \$this->children->removeElement(\$children);
    }

    /**
     * @return ArrayCollection<int,Event>|Collection<(int|string), mixed>
     */
    public function getChildren()
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->isNull(\x27deleted\x27));

        return \$this->children->matching(\$criteria);
    }

    /**
     * @return ArrayCollection<int,Event>
     */
    public function getPositiveChildren()
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->eq(\x27decisionPath\x27, self::PATH_ACTION));

        return \$this->getChildren()->matching(\$criteria);
    }

    /**
     * @return ArrayCollection<int,Event>
     */
    public function getNegativeChildren()
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->eq(\x27decisionPath\x27, self::PATH_INACTION));

        return \$this->getChildren()->matching(\$criteria);
    }

    /**
     * @param string \$type
     *
     * @return ArrayCollection<int,Event>
     */
    public function getChildrenByType(\$type)
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->eq(\x27type\x27, \$type));

        return \$this->getChildren()->matching(\$criteria);
    }

    /**
     * @param string \$type
     *
     * @return ArrayCollection<int,Event>
     */
    public function getChildrenByEventType(\$type)
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->eq(\x27eventType\x27, \$type));

        return \$this->getChildren()->matching(\$criteria);
    }

    /**
     * Set parent.
     *
     * @return Event
     */
    public function setParent(?Event \$parent = null)
    {
        \$this->isChanged(\x27parent\x27, \$parent);
        \$this->parent = \$parent;

        return \$this;
    }

    /**
     * Remove parent.
     */
    public function removeParent(): void
    {
        \$this->isChanged(\x27parent\x27, \x27\x27);
        \$this->parent = null;
    }

    /**
     * @return ?Event
     */
    public function getParent()
    {
        return \$this->parent;
    }

    /**
     * @return mixed
     */
    public function getTriggerDate()
    {
        return \$this->triggerDate;
    }

    public function setTriggerDate(mixed \$triggerDate = \x27now\x27): void
    {
        if (is_array(\$triggerDate) && array_key_exists(\x27date\x27, \$triggerDate)) {
            \$triggerDate = new \\DateTime(\$triggerDate[\x27date\x27]);
        } elseif (is_string(\$triggerDate)) {
            \$triggerDate = new \\DateTime(\$triggerDate);
        }

        \$this->isChanged(\x27triggerDate\x27, \$triggerDate);
        \$this->triggerDate = \$triggerDate;
    }

    /**
     * @return int
     */
    public function getTriggerInterval()
    {
        return \$this->triggerInterval;
    }

    /**
     * @param int \$triggerInterval
     */
    public function setTriggerInterval(\$triggerInterval): void
    {
        \$this->isChanged(\x27triggerInterval\x27, \$triggerInterval);
        \$this->triggerInterval = \$triggerInterval;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getTriggerHour()
    {
        return \$this->triggerHour;
    }

    /**
     * @param \\DateTime|string|array<string,string> \$triggerHour
     *
     * @return Event
     */
    public function setTriggerHour(\$triggerHour)
    {
        \$triggerHour = \$this->convertToDateTime(\$triggerHour);
        \$this->isChanged(\x27triggerHour\x27, \$triggerHour ? \$triggerHour->format(\x27H:i\x27) : \$triggerHour);
        \$this->triggerHour = \$triggerHour;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getTriggerIntervalUnit()
    {
        return \$this->triggerIntervalUnit;
    }

    /**
     * @param mixed \$triggerIntervalUnit
     */
    public function setTriggerIntervalUnit(\$triggerIntervalUnit): void
    {
        \$this->isChanged(\x27triggerIntervalUnit\x27, \$triggerIntervalUnit);
        \$this->triggerIntervalUnit = \$triggerIntervalUnit;
    }

    /**
     * @return mixed
     */
    public function getEventType()
    {
        return \$this->eventType;
    }

    /**
     * @return \$this
     */
    public function setEventType(\$eventType)
    {
        \$this->isChanged(\x27eventType\x27, \$eventType);
        \$this->eventType = \$eventType;

        return \$this;
    }

    public function getTriggerWindow(): ?int
    {
        return \$this->triggerWindow;
    }

    public function setTriggerWindow(?int \$triggerWindow): Event
    {
        \$this->triggerWindow = \$triggerWindow;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getTriggerMode()
    {
        return \$this->triggerMode;
    }

    /**
     * @param mixed \$triggerMode
     */
    public function setTriggerMode(\$triggerMode): void
    {
        \$this->isChanged(\x27triggerMode\x27, \$triggerMode);
        \$this->triggerMode = \$triggerMode;
    }

    /**
     * @return mixed
     */
    public function getDecisionPath()
    {
        return \$this->decisionPath;
    }

    /**
     * @param mixed \$decisionPath
     */
    public function setDecisionPath(\$decisionPath): void
    {
        \$this->isChanged(\x27decisionPath\x27, \$decisionPath);
        \$this->decisionPath = \$decisionPath;
    }

    /**
     * @return mixed
     */
    public function getTempId()
    {
        return \$this->tempId;
    }

    /**
     * @param mixed \$tempId
     */
    public function setTempId(\$tempId): void
    {
        \$this->isChanged(\x27tempId\x27, \$tempId);
        \$this->tempId = \$tempId;
    }

    /**
     * @return mixed
     */
    public function getChannel()
    {
        return \$this->channel;
    }

    /**
     * @param mixed \$channel
     */
    public function setChannel(\$channel): void
    {
        \$this->isChanged(\x27channel\x27, \$channel);
        \$this->channel = \$channel;
    }

    /**
     * @return string
     */
    public function getChannelId()
    {
        return \$this->channelId;
    }

    /**
     * @param string|int \$channelId
     */
    public function setChannelId(\$channelId): void
    {
        \$this->isChanged(\x27channelId\x27, \$channelId);
        \$this->channelId = (string) \$channelId;
    }

    /**
     * Used by the API.
     *
     * @return LeadEventLog[]|Collection|static
     */
    public function getContactLog(?Contact \$contact = null)
    {
        if (\$this->contactLog) {
            return \$this->contactLog;
        }

        return \$this->log->matching(
            Criteria::create()
                    ->where(
                        Criteria::expr()->eq(\x27lead\x27, \$contact)
                    )
        );
    }

    /**
     * Used by the API.
     *
     * @param array \$contactLog
     *
     * @return Event
     */
    public function setContactLog(\$contactLog)
    {
        \$this->contactLog = \$contactLog;

        return \$this;
    }

    /**
     * Used by the API.
     *
     * @return Event
     */
    public function addContactLog(\$contactLog)
    {
        \$this->contactLog[] = \$contactLog;

        return \$this;
    }

    /**
     * Get the value of triggerRestrictedStartHour.
     *
     * @return \\DateTimeInterface|null
     */
    public function getTriggerRestrictedStartHour()
    {
        return \$this->triggerRestrictedStartHour;
    }

    /**
     * Set the value of triggerRestrictedStartHour.
     *
     * @param \\DateTime|null \$triggerRestrictedStartHour
     *
     * @return self
     */
    public function setTriggerRestrictedStartHour(\$triggerRestrictedStartHour)
    {
        \$triggerRestrictedStartHour = \$this->convertToDateTime(\$triggerRestrictedStartHour);

        \$this->isChanged(\x27triggerRestrictedStartHour\x27, \$triggerRestrictedStartHour ? \$triggerRestrictedStartHour->format(\x27H:i\x27) : \$triggerRestrictedStartHour);

        \$this->triggerRestrictedStartHour = \$triggerRestrictedStartHour;

        return \$this;
    }

    /**
     * Get the value of triggerRestrictedStopHour.
     *
     * @return \\DateTimeInterface|null
     */
    public function getTriggerRestrictedStopHour()
    {
        return \$this->triggerRestrictedStopHour;
    }

    /**
     * Set the value of triggerRestrictedStopHour.
     *
     * @param \\DateTime|null \$triggerRestrictedStopHour
     *
     * @return self
     */
    public function setTriggerRestrictedStopHour(\$triggerRestrictedStopHour)
    {
        \$triggerRestrictedStopHour = \$this->convertToDateTime(\$triggerRestrictedStopHour);

        \$this->isChanged(\x27triggerRestrictedStopHour\x27, \$triggerRestrictedStopHour ? \$triggerRestrictedStopHour->format(\x27H:i\x27) : \$triggerRestrictedStopHour);

        \$this->triggerRestrictedStopHour = \$triggerRestrictedStopHour;

        return \$this;
    }

    /**
     * Get the value of triggerRestrictedDaysOfWeek.
     *
     * @return array
     */
    public function getTriggerRestrictedDaysOfWeek()
    {
        return (array) \$this->triggerRestrictedDaysOfWeek;
    }

    /**
     * Set the value of triggerRestrictedDaysOfWeek.
     *
     * @return self
     */
    public function setTriggerRestrictedDaysOfWeek(?array \$triggerRestrictedDaysOfWeek = null)
    {
        \$this->triggerRestrictedDaysOfWeek = \$triggerRestrictedDaysOfWeek;
        \$this->isChanged(\x27triggerRestrictedDaysOfWeek\x27, \$triggerRestrictedDaysOfWeek);

        return \$this;
    }

    public function setDeleted(mixed \$deleted = \x27now\x27): Event
    {
        if (is_array(\$deleted) && array_key_exists(\x27date\x27, \$deleted)) {
            \$deleted = new \\DateTime(\$deleted[\x27date\x27]);
        } elseif (is_string(\$deleted)) {
            \$deleted = new \\DateTime(\$deleted);
        }

        \$this->isChanged(\x27deleted\x27, \$deleted);
        \$this->deleted = \$deleted;

        return \$this;
    }

    public function getDeleted(): ?\\DateTimeInterface
    {
        return \$this->deleted;
    }

    public function isDeleted(): bool
    {
        return !is_null(\$this->deleted);
    }

    public function getFailedCount(): int
    {
        return \$this->failedCount;
    }

    private function convertToDateTime(mixed \$triggerDate): mixed
    {
        if (empty(\$triggerDate)) {
            \$triggerDate = null;
        } elseif (is_array(\$triggerDate) && array_key_exists(\x27date\x27, \$triggerDate)) {
            \$triggerDate = new \\DateTime(\$triggerDate[\x27date\x27]);
        } elseif (is_string(\$triggerDate)) {
            \$triggerDate = new \\DateTime(\$triggerDate);
        }

        return \$triggerDate;
    }

    public function setRedirectEvent(?Event \$redirectEvent = null): Event
    {
        \$this->isChanged(\x27redirectEvent\x27, \$redirectEvent);
        \$this->redirectEvent = \$redirectEvent;

        return \$this;
    }

    public function getRedirectEvent(): ?Event
    {
        return \$this->redirectEvent;
    }

    public function shouldBeRedirected(): bool
    {
        return \$this->isDeleted() && null !== \$this->redirectEvent;
    }

    /**
     * Check if this event is used as a redirect target by any other event.
     */
    #[Groups([\x27event:read\x27, \x27campaign:read\x27])]
    public function isRedirectTarget(): bool
    {
        return \$this->redirectingEvents->count() > 0;
    }

    public function getPermissionUser(): mixed
    {
        return \$this->getCampaign()->getCreatedBy();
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
        return "@bundles/CampaignBundle/Entity/Event.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/Event.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/Event.php");
    }
}
