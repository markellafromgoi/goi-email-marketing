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

/* @bundles/LeadBundle/Entity/Lead.php */
class __TwigTemplate_51182087ab7082d7ab1b310a16257bb1 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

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
use Doctrine\\Common\\Collections\\Order;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\CoreBundle\\Entity\\SkipModifiedInterface;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\UniqueCustomField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\NotificationBundle\\Entity\\PushID;
use Mautic\\PointBundle\\Entity\\Group;
use Mautic\\PointBundle\\Entity\\GroupContactScore;
use Mautic\\StageBundle\\Entity\\Stage;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    shortName: \x27Contacts\x27,
    operations: [
        new GetCollection(uriTemplate: \x27/contacts\x27, security: \"is_granted(\x27lead:leads:viewown\x27)\"),
        new Post(uriTemplate: \x27/contacts\x27, security: \"is_granted(\x27lead:leads:create\x27)\"),
        new Get(uriTemplate: \x27/contacts/{id}\x27, security: \"is_granted(\x27lead:leads:viewown\x27, object)\"),
        new Put(uriTemplate: \x27/contacts/{id}\x27, security: \"is_granted(\x27lead:leads:editown\x27, object)\"),
        new Patch(uriTemplate: \x27/contacts/{id}\x27, security: \"is_granted(\x27lead:leads:editother\x27, object)\"),
        new Delete(uriTemplate: \x27/contacts/{id}\x27, security: \"is_granted(\x27lead:leads:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27contact:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27owner\x27, \x27stage\x27, \x27tags\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27contact:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Lead extends FormEntity implements CustomFieldEntityInterface, IdentifierFieldEntityInterface, SkipModifiedInterface
{
    use CustomFieldEntityTrait;

    public const FIELD_ALIAS     = \x27\x27;

    public const POINTS_ADD      = \x27plus\x27;

    public const POINTS_SUBTRACT = \x27minus\x27;

    public const POINTS_MULTIPLY = \x27times\x27;

    public const POINTS_DIVIDE   = \x27divide\x27;

    public const POINTS_SET      = \x27set\x27;

    public const DEFAULT_ALIAS   = \x27l\x27;

    /**
     * Used to determine social identity.
     *
     * @var array
     */
    private \$availableSocialFields = [];

    /**
     * @var string
     */
    #[Groups([\x27contact:read\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$id;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$title;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$firstname;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$lastname;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$company;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$position;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$email;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$phone;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$mobile;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$address1;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$address2;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$city;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$state;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$zipcode;

    /**
     * @var string|null
     */
    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$timezone;

    #[Groups([\x27contact:read\x27, \x27contact:write\x27])]
    private \$country;

    /**
     * @var User|null
     */
    #[Groups([\x27contact:read\x27, \x27contact:write\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$owner;

    /**
     * @var int
     */
    #[Groups([\x27contact:read\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$points = 0;

    /**
     * @var array
     */
    private \$pointChanges = [];

    /**
     * @var int|null
     */
    private \$updatedPoints;

    /**
     * @var Collection<int, PointsChangeLog>
     */
    private \$pointsChangeLog;

    private ?int \$actualPoints = null;

    /**
     * @var Collection<int, CompanyChangeLog>
     */
    private \$companyChangeLog;

    /**
     * @var Collection<string, DoNotContact>
     */
    private \$doNotContact;

    /**
     * @var Collection<string, IpAddress>
     */
    private \$ipAddresses;

    /**
     * @var Collection<int, PushID>
     */
    private \$pushIds;

    /**
     * @var ArrayCollection<int, LeadEventLog>
     */
    private \$eventLog;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27contact:read\x27])]
    private \$lastActive;

    /**
     * @var array
     */
    private \$internal = [];

    /**
     * @var array
     */
    private \$socialCache = [];

    /**
     * Used to populate trigger color.
     *
     * @var string
     */
    private \$color;

    /**
     * @var LeadManipulator
     */
    private \$manipulator;

    /**
     * @var bool
     */
    private \$newlyCreated = false;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27contact:read\x27])]
    private \$dateIdentified;

    /**
     * @var Collection<int, LeadNote>
     */
    private \$notes;

    /**
     * @var string|null
     */
    private \$preferredProfileImage = \x27gravatar\x27;

    /**
     * @var bool
     */
    public \$imported = false;

    /**
     * @var Collection<string, Tag>
     */
    #[Groups([\x27contact:read\x27, \x27contact:write\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$tags;

    /**
     * @var Stage|null
     */
    #[Groups([\x27contact:read\x27, \x27contact:write\x27, \x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$stage;

    /**
     * @var Collection<int, StagesChangeLog>
     */
    private \$stageChangeLog;

    /**
     * @var Collection<int, UtmTag>
     */
    private \$utmtags;

    /**
     * @var Collection<int, FrequencyRule>
     */
    private \$frequencyRules;

    /**
     * @var ArrayCollection<int,GroupContactScore>
     */
    private \$groupScores;

    private int \$previousId = 0;

    private \$primaryCompany;

    /**
     * Used to determine order of preferred channels.
     *
     * @var array
     */
    private \$channelRules = [];

    public function __construct()
    {
        \$this->ipAddresses      = new ArrayCollection();
        \$this->pushIds          = new ArrayCollection();
        \$this->eventLog         = new ArrayCollection();
        \$this->doNotContact     = new ArrayCollection();
        \$this->pointsChangeLog  = new ArrayCollection();
        \$this->tags             = new ArrayCollection();
        \$this->stageChangeLog   = new ArrayCollection();
        \$this->frequencyRules   = new ArrayCollection();
        \$this->companyChangeLog = new ArrayCollection();
        \$this->groupScores      = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27leads\x27)
            ->setCustomRepositoryClass(LeadRepository::class)
            ->addLifecycleEvent(\x27checkDateIdentified\x27, \x27preUpdate\x27)
            ->addLifecycleEvent(\x27checkDateIdentified\x27, \x27prePersist\x27)
            ->addLifecycleEvent(\x27checkAttributionDate\x27, \x27preUpdate\x27)
            ->addLifecycleEvent(\x27checkAttributionDate\x27, \x27prePersist\x27)
            ->addLifecycleEvent(\x27checkDateAdded\x27, \x27prePersist\x27)
            ->addIndex([\x27date_added\x27], \x27lead_date_added\x27)
            ->addIndex([\x27date_modified\x27], \x27lead_date_modified\x27)
            ->addIndex([\x27date_identified\x27], \x27date_identified\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27owner\x27, User::class)
            ->fetchLazy()
            ->addJoinColumn(\x27owner_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createField(\x27points\x27, \x27integer\x27)
            ->build();

        \$builder->createOneToMany(\x27pointsChangeLog\x27, \x27PointsChangeLog\x27)
            ->orphanRemoval()
            ->setOrderBy([\x27dateAdded\x27 => \x27DESC\x27])
            ->mappedBy(\x27lead\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27companyChangeLog\x27, \x27CompanyChangeLog\x27)
            ->orphanRemoval()
            ->setOrderBy([\x27dateAdded\x27 => \x27DESC\x27])
            ->mappedBy(\x27lead\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27doNotContact\x27, DoNotContact::class)
            ->orphanRemoval()
            ->mappedBy(\x27lead\x27)
            ->cascadePersist()
            ->cascadeDetach()
            ->cascadeMerge()
            ->fetchExtraLazy()
            ->build();

        \$builder->createManyToMany(\x27ipAddresses\x27, IpAddress::class)
            ->setJoinTable(\x27lead_ips_xref\x27)
            ->addInverseJoinColumn(\x27ip_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27lead_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->setIndexBy(\x27ipAddress\x27)
            ->cascadeDetach()
            ->cascadeMerge()
            ->cascadePersist()
            ->build();

        \$builder->createOneToMany(\x27pushIds\x27, PushID::class)
            ->orphanRemoval()
            ->mappedBy(\x27lead\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27eventLog\x27, LeadEventLog::class)
            ->mappedBy(\x27lead\x27)
            ->cascadePersist()
            ->cascadeMerge()
            ->cascadeDetach()
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27lastActive\x27, \x27datetime\x27)
            ->columnName(\x27last_active\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27internal\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27socialCache\x27, \x27array\x27)
            ->columnName(\x27social_cache\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27dateIdentified\x27, \x27datetime\x27)
            ->columnName(\x27date_identified\x27)
            ->nullable()
            ->build();

        \$builder->createOneToMany(\x27notes\x27, \x27LeadNote\x27)
            ->orphanRemoval()
            ->setOrderBy([\x27dateAdded\x27 => \x27DESC\x27])
            ->mappedBy(\x27lead\x27)
            ->cascadeDetach()
            ->cascadeMerge()
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27preferredProfileImage\x27, \x27string\x27)
            ->columnName(\x27preferred_profile_image\x27)
            ->nullable()
            ->build();

        \$builder->createManyToMany(\x27tags\x27, Tag::class)
            ->setJoinTable(\x27lead_tags_xref\x27)
            ->addInverseJoinColumn(\x27tag_id\x27, \x27id\x27, false)
            ->addJoinColumn(\x27lead_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->setOrderBy([\x27tag\x27 => \x27ASC\x27])
            ->setIndexBy(\x27tag\x27)
            ->fetchLazy()
            ->cascadeMerge()
            ->cascadePersist()
            ->cascadeDetach()
            ->build();

        \$builder->createManyToOne(\x27stage\x27, Stage::class)
            ->cascadePersist()
            ->cascadeMerge()
            ->cascadeDetach()
            ->addJoinColumn(\x27stage_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createOneToMany(\x27stageChangeLog\x27, \x27StagesChangeLog\x27)
            ->orphanRemoval()
            ->setOrderBy([\x27dateAdded\x27 => \x27DESC\x27])
            ->mappedBy(\x27lead\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27utmtags\x27, UtmTag::class)
            ->orphanRemoval()
            ->mappedBy(\x27lead\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27frequencyRules\x27, FrequencyRule::class)
            ->orphanRemoval()
            ->setIndexBy(\x27channel\x27)
            ->setOrderBy([\x27dateAdded\x27 => \x27DESC\x27])
            ->mappedBy(\x27lead\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27groupScores\x27, GroupContactScore::class)
            ->mappedBy(\x27contact\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        self::loadFixedFieldMetadata(
            \$builder,
            [
                \x27title\x27,
                \x27firstname\x27,
                \x27lastname\x27,
                \x27company\x27,
                \x27position\x27,
                \x27email\x27,
                \x27phone\x27,
                \x27mobile\x27,
                \x27address1\x27,
                \x27address2\x27,
                \x27city\x27,
                \x27state\x27,
                \x27zipcode\x27,
                \x27timezone\x27,
                \x27country\x27,
            ],
            FieldModel::\$coreFields
        );
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setRoot(\x27lead\x27)
            ->setGroupPrefix(\x27leadBasic\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27points\x27,
                    \x27color\x27,
                    \x27title\x27,
                    \x27firstname\x27,
                    \x27lastname\x27,
                    \x27company\x27,
                    \x27position\x27,
                    \x27email\x27,
                    \x27phone\x27,
                    \x27mobile\x27,
                    \x27address1\x27,
                    \x27address2\x27,
                    \x27city\x27,
                    \x27state\x27,
                    \x27zipcode\x27,
                    \x27timezone\x27,
                    \x27country\x27,
                ]
            )
            ->setGroupPrefix(\x27lead\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27points\x27,
                    \x27color\x27,
                    \x27fields\x27,
                ]
            )
            ->addProperties(
                [
                    \x27lastActive\x27,
                    \x27owner\x27,
                    \x27ipAddresses\x27,
                    \x27tags\x27,
                    \x27utmtags\x27,
                    \x27stage\x27,
                    \x27dateIdentified\x27,
                    \x27preferredProfileImage\x27,
                    \x27doNotContact\x27,
                    \x27frequencyRules\x27,
                ]
            )
            ->build();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addConstraint(new UniqueCustomField([\x27object\x27 => \x27lead\x27]));
    }

    public static function getDefaultIdentifierFields(): array
    {
        return [
            \x27firstname\x27,
            \x27lastname\x27,
            \x27company\x27,
            \x27email\x27,
        ];
    }

    /**
     * @param string     \$prop
     * @param mixed      \$val
     * @param mixed|null \$oldValue
     */
    protected function isChanged(\$prop, \$val, \$oldValue = null)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$oldValue ?? \$this->\$getter();
        if (\x27owner\x27 == \$prop) {
            if (\$current && !\$val) {
                \$this->changes[\x27owner\x27] = [\$current->getId(), \$val];
            } elseif (!\$current && \$val) {
                \$this->changes[\x27owner\x27] = [\$current, \$val->getId()];
            } elseif (\$current && \$val && \$current->getId() != \$val->getId()) {
                \$this->changes[\x27owner\x27] = [\$current->getId(), \$val->getId()];
            }
        } elseif (\x27ipAddresses\x27 == \$prop) {
            \$this->changes[\x27ipAddresses\x27] = [\x27\x27, \$val->getIpAddress()]; // Kept for BC. Not a good way to track changes on a collection

            if (empty(\$this->changes[\x27ipAddressList\x27])) {
                \$this->changes[\x27ipAddressList\x27] = [];
            }

            \$this->changes[\x27ipAddressList\x27][\$val->getIpAddress()] = \$val;
        } elseif (\x27tags\x27 == \$prop) {
            if (\$val instanceof Tag) {
                \$this->changes[\x27tags\x27][\x27added\x27][] = \$val->getTag();
            } else {
                \$this->changes[\x27tags\x27][\x27removed\x27][] = \$val;
            }
        } elseif (\x27utmtags\x27 == \$prop) {
            if (\$val instanceof UtmTag) {
                if (\$val->getUtmContent()) {
                    \$this->changes[\x27utmtags\x27] = [\x27utm_content\x27, \$val->getUtmContent()];
                }
                if (\$val->getUtmMedium()) {
                    \$this->changes[\x27utmtags\x27] = [\x27utm_medium\x27, \$val->getUtmMedium()];
                }
                if (\$val->getUtmCampaign()) {
                    \$this->changes[\x27utmtags\x27] = [\x27utm_campaign\x27, \$val->getUtmCampaign()];
                }
                if (\$val->getUtmTerm()) {
                    \$this->changes[\x27utmtags\x27] = [\x27utm_term\x27, \$val->getUtmTerm()];
                }
                if (\$val->getUtmSource()) {
                    \$this->changes[\x27utmtags\x27] = [\x27utm_source\x27, \$val->getUtmSource()];
                }
            }
        } elseif (\x27frequencyRules\x27 == \$prop) {
            if (!isset(\$this->changes[\x27frequencyRules\x27])) {
                \$this->changes[\x27frequencyRules\x27] = [];
            }

            if (\$val instanceof FrequencyRule) {
                \$channel = \$val->getChannel();

                \$this->changes[\x27frequencyRules\x27][\$channel] = \$val->getChanges();
            } else {
                \$this->changes[\x27frequencyRules\x27][\x27removed\x27][] = \$val;
            }
        } elseif (\x27stage\x27 == \$prop) {
            if (\$current && !\$val) {
                \$this->changes[\x27stage\x27] = [\$current->getId(), \$val];
            } elseif (!\$current && \$val) {
                \$this->changes[\x27stage\x27] = [\$current, \$val->getId()];
            } elseif (\$current && \$val && \$current->getId() != \$val->getId()) {
                \$this->changes[\x27stage\x27] = [\$current->getId(), \$val->getId()];
            }
        } elseif (\x27points\x27 == \$prop && \$current != \$val) {
            \$this->changes[\x27points\x27] = [\$current, \$val];
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    public function convertToArray(): array
    {
        return get_object_vars(\$this);
    }

    /**
     * Set id.
     *
     * @param int \$id
     *
     * @return Lead
     */
    public function setId(\$id)
    {
        \$this->id = (string) \$id;

        return \$this;
    }

    /**
     * Get id.
     */
    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * Set owner.
     *
     * @return Lead
     */
    public function setOwner(?User \$owner = null)
    {
        \$this->isChanged(\x27owner\x27, \$owner);
        \$this->owner = \$owner;

        return \$this;
    }

    /**
     * @return User|null
     */
    public function getOwner()
    {
        return \$this->owner;
    }

    /**
     * Returns the user to be used for permissions.
     *
     * @return User|int
     */
    public function getPermissionUser()
    {
        return \$this->getOwner() ?? \$this->getCreatedBy();
    }

    public function addIpAddress(IpAddress \$ipAddress): self
    {
        if (!\$ipAddress->isTrackable()) {
            return \$this;
        }

        \$ip = \$ipAddress->getIpAddress();
        if (null !== \$ip && !isset(\$this->ipAddresses[\$ip])) {
            \$this->isChanged(\x27ipAddresses\x27, \$ipAddress);
            \$this->ipAddresses[\$ip] = \$ipAddress;
        }

        return \$this;
    }

    public function removeIpAddress(IpAddress \$ipAddress): void
    {
        \$this->ipAddresses->removeElement(\$ipAddress);
    }

    /**
     * @return Collection
     */
    public function getIpAddresses()
    {
        return \$this->ipAddresses;
    }

    /**
     * Get full name.
     *
     * @param bool \$lastFirst
     *
     * @return string
     */
    public function getName(\$lastFirst = false)
    {
        \$firstName = \$this->getFirstname();
        \$lastName  = \$this->getLastname();

        \$fullName = \x27\x27;
        if (\$lastFirst && \$firstName && \$lastName) {
            \$fullName = \$lastName.\x27, \x27.\$firstName;
        } elseif (\$firstName && \$lastName) {
            \$fullName = \$firstName.\x27 \x27.\$lastName;
        } elseif (\$firstName) {
            \$fullName = \$firstName;
        } elseif (\$lastName) {
            \$fullName = \$lastName;
        }

        return \$fullName;
    }

    /**
     * Get preferred locale.
     *
     * @return string
     */
    public function getPreferredLocale()
    {
        if (isset(\$this->updatedFields[\x27preferred_locale\x27])) {
            return \$this->updatedFields[\x27preferred_locale\x27];
        }

        if (!empty(\$this->fields[\x27core\x27][\x27preferred_locale\x27][\x27value\x27])) {
            return \$this->fields[\x27core\x27][\x27preferred_locale\x27][\x27value\x27];
        }

        return \x27\x27;
    }

    /**
     * Get the primary identifier for the lead.
     *
     * @param bool \$lastFirst
     *
     * @return string
     */
    public function getPrimaryIdentifier(\$lastFirst = false)
    {
        if (\$name = \$this->getName(\$lastFirst)) {
            return \$name;
        } elseif (\$this->getCompany()) {
            return \$this->getCompany();
        } elseif (\$this->getEmail()) {
            return \$this->getEmail();
        } elseif (\$socialIdentity = \$this->getFirstSocialIdentity()) {
            return \$socialIdentity;
        } elseif (count(\$ips = \$this->getIpAddresses())) {
            return \$ips->first()->getIpAddress();
        }

        return \x27mautic.lead.lead.anonymous\x27;
    }

    /**
     * Get the secondary identifier for the lead; mainly company.
     *
     * @return string
     */
    public function getSecondaryIdentifier()
    {
        if (\$this->getCompany()) {
            return \$this->getCompany();
        }

        return \x27\x27;
    }

    /**
     * Get the location for the lead.
     */
    public function getLocation(): string
    {
        \$location = \x27\x27;

        if (\$this->getCity()) {
            \$location .= \$this->getCity().\x27, \x27;
        }

        if (\$this->getState()) {
            \$location .= \$this->getState().\x27, \x27;
        }

        if (\$this->getCountry()) {
            \$location .= \$this->getCountry().\x27, \x27;
        }

        return rtrim(\$location, \x27, \x27);
    }

    /**
     * Point changes are tracked and will be persisted as a direct DB query to avoid PHP memory overwrites with concurrent requests
     * The risk in this is that the \$changes[\x27points\x27] may not be accurate but at least no points are lost.
     *
     * @param int    \$points
     * @param string \$operator
     *
     * @return Lead
     */
    public function adjustPoints(\$points, \$operator = self::POINTS_ADD)
    {
        if (!\$points = (int) \$points) {
            return \$this;
        }

        // Use \$updatedPoints in an attempt to keep track in the \$changes log although this may not be accurate if the DB updates the points rather
        // than PHP memory
        if (null == \$this->updatedPoints) {
            \$this->updatedPoints = \$this->points;
        }
        \$oldPoints = \$this->updatedPoints;

        switch (\$operator) {
            case self::POINTS_ADD:
                \$this->updatedPoints += \$points;
                \$operator = \x27+\x27;
                break;
            case self::POINTS_SUBTRACT:
                \$this->updatedPoints -= \$points;
                \$operator = \x27-\x27;
                break;
            case self::POINTS_MULTIPLY:
                \$this->updatedPoints *= \$points;
                \$operator = \x27*\x27;
                break;
            case self::POINTS_DIVIDE:
                \$this->updatedPoints /= \$points;
                \$operator = \x27/\x27;
                break;
            default:
                throw new \\UnexpectedValueException(\x27Invalid operator\x27);
        }

        // Keep track of point changes to make a direct DB query
        // Ignoring Aunt Sally here (PEMDAS)
        if (!isset(\$this->pointChanges[\$operator])) {
            \$this->pointChanges[\$operator] = 0;
        }
        \$this->pointChanges[\$operator] += \$points;

        \$this->isChanged(\x27points\x27, (int) \$this->updatedPoints, (int) \$oldPoints);

        return \$this;
    }

    /**
     * @return array
     */
    public function getPointChanges()
    {
        return \$this->pointChanges;
    }

    /**
     * Set points.
     *
     * @param int \$points
     *
     * @return Lead
     */
    public function setPoints(\$points)
    {
        \$this->isChanged(\x27points\x27, \$points);
        \$this->points = (int) \$points;

        // Something is setting points directly so reset points updated by database
        \$this->resetPointChanges();

        return \$this;
    }

    /**
     * Get points.
     *
     * @return int
     */
    public function getPoints()
    {
        if (null !== \$this->actualPoints) {
            return \$this->actualPoints;
        } elseif (null !== \$this->updatedPoints) {
            return \$this->updatedPoints;
        }

        return \$this->points;
    }

    /**
     * Set by the repository method when points are updated and requeried directly on the DB side.
     */
    public function setActualPoints(\$points): void
    {
        \$this->actualPoints = (int) \$points;
        \$this->pointChanges = [];
    }

    /**
     * Reset point changes.
     *
     * @return \$this
     */
    public function resetPointChanges()
    {
        \$this->actualPoints  = null;
        \$this->pointChanges  = [];
        \$this->updatedPoints = null;

        return \$this;
    }

    /**
     * Creates a points change entry.
     */
    public function addPointsChangeLogEntry(string \$type, string \$name, string \$action, int \$pointChanges, IpAddress \$ip, ?Group \$group = null): void
    {
        if (0 === \$pointChanges) {
            // No need to record no change
            return;
        }

        // Create a new points change event
        \$event = new PointsChangeLog();
        \$event->setType(\$type);
        \$event->setEventName(\$name);
        \$event->setActionName(\$action);
        \$event->setDateAdded(new \\DateTime());
        \$event->setDelta(\$pointChanges);
        \$event->setIpAddress(\$ip);
        \$event->setLead(\$this);
        if (\$group) {
            \$event->setGroup(\$group);
        }
        \$this->addPointsChangeLog(\$event);
    }

    /**
     * Add pointsChangeLog.
     *
     * @return Lead
     */
    public function addPointsChangeLog(PointsChangeLog \$pointsChangeLog)
    {
        \$this->pointsChangeLog[] = \$pointsChangeLog;

        return \$this;
    }

    /**
     * Creates a points change entry.
     */
    public function stageChangeLogEntry(\$stage, \$name, \$action): void
    {
        // create a new points change event
        \$event = new StagesChangeLog();
        \$event->setStage(\$stage);
        \$event->setEventName(\$name);
        \$event->setActionName(\$action);
        \$event->setDateAdded(new \\DateTime());
        \$event->setLead(\$this);
        \$this->stageChangeLog(\$event);
    }

    /**
     * Add StagesChangeLog.
     *
     * @return Lead
     */
    public function stageChangeLog(StagesChangeLog \$stageChangeLog)
    {
        \$this->stageChangeLog[] = \$stageChangeLog;

        return \$this;
    }

    /**
     * @return Collection<int, StagesChangeLog>
     */
    public function getStageChangeLog()
    {
        return \$this->stageChangeLog;
    }

    /**
     * Remove pointsChangeLog.
     */
    public function removePointsChangeLog(PointsChangeLog \$pointsChangeLog): void
    {
        \$this->pointsChangeLog->removeElement(\$pointsChangeLog);
    }

    /**
     * Get pointsChangeLog.
     *
     * @return Collection
     */
    public function getPointsChangeLog()
    {
        return \$this->pointsChangeLog;
    }

    public function addCompanyChangeLogEntry(\$type, \$name, \$action, \$company = null): ?CompanyChangeLog
    {
        if (!\$company) {
            // No need to record a null delta
            return null;
        }

        // Create a new company change event
        \$event = new CompanyChangeLog();
        \$event->setType(\$type);
        \$event->setEventName(\$name);
        \$event->setActionName(\$action);
        \$event->setDateAdded(new \\DateTime());
        \$event->setCompany(\$company);
        \$event->setLead(\$this);
        \$this->addCompanyChangeLog(\$event);

        return \$event;
    }

    /**
     * Add Company ChangeLog.
     *
     * @return Lead
     */
    public function addCompanyChangeLog(CompanyChangeLog \$companyChangeLog)
    {
        \$this->companyChangeLog[] = \$companyChangeLog;

        return \$this;
    }

    /**
     * @return ArrayCollection<int,CompanyChangeLog>
     */
    public function getCompanyChangeLog()
    {
        return \$this->companyChangeLog;
    }

    /**
     * @param bool \$enabled
     * @param bool \$mobile
     *
     * @return \$this
     */
    public function addPushIDEntry(\$identifier, \$enabled = true, \$mobile = false)
    {
        \$entity = new PushID();

        /** @var PushID \$id */
        foreach (\$this->pushIds as \$id) {
            if (\$id->getPushID() === \$identifier) {
                if (\$id->isEnabled() === \$enabled) {
                    return \$this;
                }
                \$entity = \$id;
                \$this->removePushID(\$id);
            }
        }

        \$entity->setPushID(\$identifier);
        \$entity->setLead(\$this);
        \$entity->setEnabled(\$enabled);
        \$entity->setMobile(\$mobile);

        \$this->addPushID(\$entity);

        \$this->isChanged(\x27pushIds\x27, \$this->pushIds);

        return \$this;
    }

    /**
     * @return \$this
     */
    public function addPushID(PushID \$pushID)
    {
        \$this->pushIds[] = \$pushID;

        return \$this;
    }

    public function removePushID(PushID \$pushID): void
    {
        \$this->pushIds->removeElement(\$pushID);
    }

    /**
     * @return Collection<int, PushID>
     */
    public function getPushIDs()
    {
        return \$this->pushIds;
    }

    /**
     * @return \$this
     */
    public function addEventLog(LeadEventLog \$log)
    {
        \$this->eventLog[] = \$log;
        \$log->setLead(\$this);

        return \$this;
    }

    public function removeEventLog(LeadEventLog \$eventLog): void
    {
        \$this->eventLog->removeElement(\$eventLog);
    }

    public function getLastEventLogByAction(string \$action): ?LeadEventLog
    {
        \$criteria = Criteria::create()
            ->where(Criteria::expr()->eq(\x27action\x27, \$action))
            ->orderBy([\x27dateAdded\x27 => Order::Descending->value])
            ->setFirstResult(0)
            ->setMaxResults(1);

        return \$this->eventLog->matching(\$criteria)->first() ?: null;
    }

    /**
     * @return \$this
     */
    public function addDoNotContactEntry(DoNotContact \$doNotContact)
    {
        \$this->changes[\x27dnc_channel_status\x27][\$doNotContact->getChannel()] = [
            \x27reason\x27   => \$doNotContact->getReason(),
            \x27comments\x27 => \$doNotContact->getComments(),
        ];

        \$this->doNotContact[\$doNotContact->getChannel()] = \$doNotContact;

        return \$this;
    }

    public function removeDoNotContactEntry(DoNotContact \$doNotContact): void
    {
        \$this->changes[\x27dnc_channel_status\x27][\$doNotContact->getChannel()] = [
            \x27reason\x27     => DoNotContact::IS_CONTACTABLE,
            \x27old_reason\x27 => \$doNotContact->getReason(),
            \x27comments\x27   => \$doNotContact->getComments(),
        ];

        \$this->doNotContact->removeElement(\$doNotContact);
    }

    /**
     * @return Collection<string, DoNotContact>
     */
    public function getDoNotContact(): Collection
    {
        return \$this->doNotContact;
    }

    /**
     * Set internal storage.
     */
    public function setInternal(\$internal): void
    {
        \$this->internal = \$internal;
    }

    /**
     * Get internal storage.
     *
     * @return mixed
     */
    public function getInternal()
    {
        return \$this->internal;
    }

    /**
     * Set social cache.
     */
    public function setSocialCache(\$cache): void
    {
        \$this->socialCache = \$cache;
    }

    /**
     * Get social cache.
     *
     * @return mixed
     */
    public function getSocialCache()
    {
        return \$this->socialCache;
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

    public function isAnonymous(): bool
    {
        return !(\$this->getName()
            || \$this->getFirstname()
            || \$this->getLastname()
            || \$this->getCompany()
            || \$this->getEmail()
            || \$this->getFirstSocialIdentity()
        );
    }

    public function wasAnonymous(): bool
    {
        return null == \$this->dateIdentified && false === \$this->isAnonymous();
    }

    /**
     * @return bool
     */
    protected function getFirstSocialIdentity()
    {
        if (isset(\$this->fields[\x27social\x27])) {
            foreach (\$this->fields[\x27social\x27] as \$social) {
                if (!empty(\$social[\x27value\x27])) {
                    return \$social[\x27value\x27];
                }
            }
        } elseif (!empty(\$this->updatedFields)) {
            foreach (\$this->availableSocialFields as \$social) {
                if (!empty(\$this->updatedFields[\$social])) {
                    return \$this->updatedFields[\$social];
                }
            }
        }

        return false;
    }

    /**
     * @return self
     */
    public function setManipulator(?LeadManipulator \$manipulator = null)
    {
        \$this->manipulator = \$manipulator;

        return \$this;
    }

    /**
     * @return LeadManipulator|null
     */
    public function getManipulator()
    {
        return \$this->manipulator;
    }

    /**
     * @return bool
     */
    public function isNewlyCreated()
    {
        return \$this->newlyCreated;
    }

    /**
     * @param bool \$newlyCreated Created
     */
    public function setNewlyCreated(\$newlyCreated): void
    {
        \$this->newlyCreated = \$newlyCreated;
    }

    /**
     * @return mixed
     */
    public function getNotes()
    {
        return \$this->notes;
    }

    /**
     * @param string \$source
     */
    public function setPreferredProfileImage(\$source): void
    {
        \$this->preferredProfileImage = \$source;
    }

    /**
     * @return string
     */
    public function getPreferredProfileImage()
    {
        return \$this->preferredProfileImage;
    }

    /**
     * @return mixed
     */
    public function getDateIdentified()
    {
        return \$this->dateIdentified;
    }

    /**
     * @param mixed \$dateIdentified
     */
    public function setDateIdentified(\$dateIdentified): void
    {
        \$this->isChanged(\x27dateIdentified\x27, \$dateIdentified);
        \$this->dateIdentified = \$dateIdentified;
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
    public function setLastActive(\$lastActive): void
    {
        \$this->changes[\x27dateLastActive\x27] = [\$this->lastActive, \$lastActive];
        \$this->lastActive                = \$lastActive;
    }

    public function setAvailableSocialFields(array \$availableSocialFields): void
    {
        \$this->availableSocialFields = \$availableSocialFields;
    }

    /**
     * Add tag.
     *
     * @return Lead
     */
    public function addTag(Tag \$tag)
    {
        \$this->isChanged(\x27tags\x27, \$tag);
        \$this->tags[\$tag->getTag()] = \$tag;

        return \$this;
    }

    /**
     * Remove tag.
     */
    public function removeTag(Tag \$tag): void
    {
        \$this->isChanged(\x27tags\x27, \$tag->getTag());
        \$this->tags->removeElement(\$tag);
    }

    /**
     * Get tags.
     *
     * @return mixed
     */
    public function getTags()
    {
        return \$this->tags;
    }

    /**
     * Set tags.
     *
     * @return \$this
     */
    public function setTags(\$tags)
    {
        \$this->tags = \$tags;

        return \$this;
    }

    /**
     * Get utm tags.
     *
     * @return mixed
     */
    public function getUtmTags()
    {
        return \$this->utmtags;
    }

    /**
     * Set utm tags.
     *
     * @return \$this
     */
    public function setUtmTags(\$utmTags)
    {
        \$this->isChanged(\x27utmtags\x27, \$utmTags);
        \$this->utmtags[] = \$utmTags;

        return \$this;
    }

    public function removeUtmTagEntry(UtmTag \$utmTag): void
    {
        \$this->changes[\x27utmtags\x27] = [\x27removed\x27, \x27UtmTagID:\x27.\$utmTag->getId()];
        \$this->utmtags->removeElement(\$utmTag);
    }

    /**
     * Set stage.
     *
     * @return Stage
     */
    public function setStage(?Stage \$stage = null)
    {
        \$this->isChanged(\x27stage\x27, \$stage);
        \$this->stage = \$stage;

        return \$this;
    }

    /**
     * Get stage.
     *
     * @return Stage|null
     */
    public function getStage()
    {
        return \$this->stage;
    }

    /**
     * Set frequency rules.
     *
     * @param FrequencyRule[] \$frequencyRules
     *
     * @return Lead
     */
    public function setFrequencyRules(\$frequencyRules)
    {
        \$this->frequencyRules = new ArrayCollection(\$frequencyRules);

        return \$this;
    }

    /**
     * Get frequency rules.
     *
     * @return Collection<int, FrequencyRule>
     */
    public function getFrequencyRules()
    {
        return \$this->frequencyRules;
    }

    /**
     * Remove frequencyRule.
     */
    public function removeFrequencyRule(FrequencyRule \$frequencyRule): void
    {
        \$this->isChanged(\x27frequencyRules\x27, \$frequencyRule->getId(), false);
        \$this->frequencyRules->removeElement(\$frequencyRule);
    }

    /**
     * Add frequency rule.
     */
    public function addFrequencyRule(FrequencyRule \$frequencyRule): void
    {
        \$this->isChanged(\x27frequencyRules\x27, \$frequencyRule, false);
        \$this->frequencyRules[] = \$frequencyRule;
    }

    /**
     * Get attribution value.
     */
    public function getAttribution(): float
    {
        return (float) \$this->getFieldValue(\x27attribution\x27);
    }

    /**
     * If there is an attribution amount but no date, insert today\x27s date.
     */
    public function checkAttributionDate(): void
    {
        \$attribution     = \$this->getFieldValue(\x27attribution\x27);
        \$attributionDate = \$this->getFieldValue(\x27attribution_date\x27);

        if (!empty(\$attribution) && empty(\$attributionDate)) {
            \$this->addUpdatedField(\x27attribution_date\x27, (new \\DateTime())->format(\x27Y-m-d\x27));
        } elseif (empty(\$attribution) && !empty(\$attributionDate)) {
            \$this->addUpdatedField(\x27attribution_date\x27, null);
        }
    }

    /**
     * Set date identified.
     */
    public function checkDateIdentified(): void
    {
        if (\$this->wasAnonymous()) {
            \$this->dateIdentified            = new \\DateTime();
            \$this->changes[\x27dateIdentified\x27] = [\x27\x27, \$this->dateIdentified];
        }
    }

    /**
     * Set date added if not already set.
     */
    public function checkDateAdded(): void
    {
        if (null === \$this->getDateAdded()) {
            \$this->setDateAdded(new \\DateTime());
        }
    }

    /**
     * @return mixed
     */
    public function getPrimaryCompany()
    {
        return \$this->primaryCompany;
    }

    /**
     * @param mixed \$primaryCompany
     *
     * @return Lead
     */
    public function setPrimaryCompany(\$primaryCompany)
    {
        \$this->primaryCompany = \$primaryCompany;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getTitle()
    {
        return \$this->title;
    }

    /**
     * @param mixed \$title
     *
     * @return Lead
     */
    public function setTitle(\$title)
    {
        \$this->isChanged(\x27title\x27, \$title);
        \$this->title = \$title;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getFirstname()
    {
        return \$this->firstname;
    }

    /**
     * @param mixed \$firstname
     *
     * @return Lead
     */
    public function setFirstname(\$firstname)
    {
        \$this->isChanged(\x27firstname\x27, \$firstname);
        \$this->firstname = \$firstname;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getLastname()
    {
        return \$this->lastname;
    }

    /**
     * @param mixed \$lastname
     *
     * @return Lead
     */
    public function setLastname(\$lastname)
    {
        \$this->isChanged(\x27lastname\x27, \$lastname);
        \$this->lastname = \$lastname;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getPosition()
    {
        return \$this->position;
    }

    /**
     * @param mixed \$position
     *
     * @return Lead
     */
    public function setPosition(\$position)
    {
        \$this->isChanged(\x27position\x27, \$position);
        \$this->position = \$position;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getPhone()
    {
        return \$this->phone;
    }

    /**
     * @param mixed \$phone
     *
     * @return Lead
     */
    public function setPhone(\$phone)
    {
        \$this->isChanged(\x27phone\x27, \$phone);
        \$this->phone = \$phone;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getMobile()
    {
        return \$this->mobile;
    }

    /**
     * @param mixed \$mobile
     *
     * @return Lead
     */
    public function setMobile(\$mobile)
    {
        \$this->isChanged(\x27mobile\x27, \$mobile);
        \$this->mobile = \$mobile;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getLeadPhoneNumber()
    {
        return \$this->getMobile() ?: \$this->getPhone();
    }

    /**
     * @return mixed
     */
    public function getAddress1()
    {
        return \$this->address1;
    }

    /**
     * @param mixed \$address1
     *
     * @return Lead
     */
    public function setAddress1(\$address1)
    {
        \$this->isChanged(\x27address1\x27, \$address1);
        \$this->address1 = \$address1;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getAddress2()
    {
        return \$this->address2;
    }

    /**
     * @param mixed \$address2
     *
     * @return Lead
     */
    public function setAddress2(\$address2)
    {
        \$this->isChanged(\x27address2\x27, \$address2);
        \$this->address2 = \$address2;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getCity()
    {
        return \$this->city;
    }

    /**
     * @param mixed \$city
     *
     * @return Lead
     */
    public function setCity(\$city)
    {
        \$this->isChanged(\x27city\x27, \$city);
        \$this->city = \$city;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getState()
    {
        return \$this->state;
    }

    /**
     * @param mixed \$state
     *
     * @return Lead
     */
    public function setState(\$state)
    {
        \$this->isChanged(\x27state\x27, \$state);
        \$this->state = \$state;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getZipcode()
    {
        return \$this->zipcode;
    }

    /**
     * @param mixed \$zipcode
     *
     * @return Lead
     */
    public function setZipcode(\$zipcode)
    {
        \$this->isChanged(\x27zipcode\x27, \$zipcode);
        \$this->zipcode = \$zipcode;

        return \$this;
    }

    /**
     * @return string
     */
    public function getTimezone()
    {
        return \$this->timezone;
    }

    /**
     * @param string \$timezone
     *
     * @return Lead
     */
    public function setTimezone(\$timezone)
    {
        \$this->isChanged(\x27timezone\x27, \$timezone);
        \$this->timezone = \$timezone;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getCountry()
    {
        return \$this->country;
    }

    /**
     * @param mixed \$country
     *
     * @return Lead
     */
    public function setCountry(\$country)
    {
        \$this->isChanged(\x27country\x27, \$country);
        \$this->country = \$country;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getCompany()
    {
        return \$this->company;
    }

    /**
     * @param mixed \$company
     *
     * @return Lead
     */
    public function setCompany(\$company)
    {
        \$this->isChanged(\x27company\x27, \$company);
        \$this->company = \$company;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getEmail()
    {
        return \$this->email;
    }

    /**
     * @param mixed \$email
     *
     * @return Lead
     */
    public function setEmail(\$email)
    {
        \$this->isChanged(\x27email\x27, \$email);
        \$this->email = \$email;

        return \$this;
    }

    /**
     * Returns array of rules with preferred channels first.
     *
     * @return mixed
     */
    public function getChannelRules()
    {
        if (null === \$this->channelRules) {
            \$frequencyRules = \$this->getFrequencyRules()->toArray();
            \$dnc            = \$this->getDoNotContact();
            \$dncChannels    = [];
            /** @var DoNotContact \$record */
            foreach (\$dnc as \$record) {
                \$dncChannels[\$record->getChannel()] = \$record->getReason();
            }

            \$this->channelRules = self::generateChannelRules(\$frequencyRules, \$dncChannels);
        }

        return \$this->channelRules;
    }

    /**
     * @return \$this
     */
    public function setChannelRules(array \$rules)
    {
        \$this->channelRules = \$rules;

        return \$this;
    }

    /**
     * Used mostly when batching to generate preferred channels without hydrating associations one at a time.
     *
     * @return array<mixed, array<\x27dnc\x27|\x27frequency\x27, mixed>>
     */
    public static function generateChannelRules(array \$frequencyRules, array \$dncRules): array
    {
        \$rules             = [];
        \$dncFrequencyRules = [];
        foreach (\$frequencyRules as \$rule) {
            if (\$rule instanceof FrequencyRule) {
                \$ruleArray = [
                    \x27channel\x27           => \$rule->getChannel(),
                    \x27pause_from_date\x27   => \$rule->getPauseFromDate(),
                    \x27pause_to_date\x27     => \$rule->getPauseToDate(),
                    \x27preferred_channel\x27 => \$rule->getPreferredChannel(),
                    \x27frequency_time\x27    => \$rule->getFrequencyTime(),
                    \x27frequency_number\x27  => \$rule->getFrequencyNumber(),
                ];

                if (array_key_exists(\$rule->getChannel(), \$dncRules)) {
                    \$dncFrequencyRules[\$rule->getChannel()] = \$ruleArray;
                } else {
                    \$rules[\$rule->getChannel()] = \$ruleArray;
                }
            } else {
                // Already an array
                break;
            }
        }

        if (count(\$rules)) {
            \$frequencyRules = \$rules;
        }

        /* @var FrequencyRule \$rule */
        usort(
            \$frequencyRules,
            function (\$a, \$b): int {
                if (\$a[\x27pause_from_date\x27] && \$a[\x27pause_to_date\x27]) {
                    \$now = new \\DateTime();
                    if (\$now >= \$a[\x27pause_from_date\x27] && \$now <= \$a[\x27pause_to_date\x27]) {
                        // A is paused so give lower preference
                        return 1;
                    }
                }

                if (\$a[\x27preferred_channel\x27] === \$b[\x27preferred_channel\x27]) {
                    if (!\$a[\x27frequency_time\x27] || !\$b[\x27frequency_time\x27] || !\$a[\x27frequency_number\x27] || !\$b[\x27frequency_number\x27]) {
                        return 0;
                    }

                    // Order by which ever can be sent more frequent
                    if (\$a[\x27frequency_time\x27] === \$b[\x27frequency_time\x27]) {
                        if (\$a[\x27frequency_number\x27] === \$b[\x27frequency_number\x27]) {
                            return 0;
                        }

                        return (\$a[\x27frequency_number\x27] > \$b[\x27frequency_number\x27]) ? -1 : 1;
                    }
                    \$convertToMonth = fn (\$number, \$unit) => match (\$unit) {
                        FrequencyRule::TIME_MONTH => (int) \$number,
                        FrequencyRule::TIME_WEEK  => \$number * 4,
                        FrequencyRule::TIME_DAY   => \$number * 30,
                        default                   => \$number,
                    };

                    \$aFrequency = \$convertToMonth(\$a[\x27frequency_number\x27], \$a[\x27frequency_time\x27]);
                    \$bFrequency = \$convertToMonth(\$b[\x27frequency_number\x27], \$b[\x27frequency_time\x27]);

                    return \$bFrequency <=> \$aFrequency;
                }

                return (\$a[\x27preferred_channel\x27] > \$b[\x27preferred_channel\x27]) ? -1 : 1;
            }
        );

        \$rules = [];
        foreach (\$frequencyRules as \$rule) {
            \$rules[\$rule[\x27channel\x27]] = [
                \x27frequency\x27 => \$rule,
                \x27dnc\x27       => DoNotContact::IS_CONTACTABLE,
            ];
        }

        if (count(\$dncRules)) {
            foreach (\$dncRules as \$channel => \$reason) {
                \$rules[\$channel] = [
                    \x27frequency\x27 => \$dncFrequencyRules[\$channel] ?? null,
                    \x27dnc\x27       => \$reason,
                ];
            }
        }

        return \$rules;
    }

    public function setPreviousId(int \$id): void
    {
        \$this->previousId = \$id;
    }

    public function getPreviousId(): int
    {
        return \$this->previousId;
    }

    /**
     * @return ArrayCollection<int,GroupContactScore>
     */
    public function getGroupScores(): Collection
    {
        return \$this->groupScores;
    }

    public function getGroupScore(Group \$group): ?GroupContactScore
    {
        foreach (\$this->groupScores as \$groupScore) {
            if (\$groupScore->getGroup() === \$group) {
                return \$groupScore;
            }
        }

        return null;
    }

    /**
     * @param ArrayCollection<int,GroupContactScore> \$groupScores
     */
    public function setGroupScores(\$groupScores): void
    {
        \$this->groupScores = \$groupScores;
    }

    public function addGroupScore(GroupContactScore \$groupContactScore): Lead
    {
        \$this->groupScores[] = \$groupContactScore;

        return \$this;
    }

    public function removeGroupScore(GroupContactScore \$groupContactScore): void
    {
        \$this->groupScores->removeElement(\$groupContactScore);
    }

    /**
     * Do not update modified_by and date_modified fields if only DNC or manipulator was changed.
     * Avoid unnecessary update queries.
     */
    public function shouldSkipSettingModifiedProperties(): bool
    {
        \$changes = \$this->changes;

        unset(\$changes[\x27dnc_channel_status\x27]);
        unset(\$changes[\x27manipulator\x27]);

        return !(bool) count(\$changes);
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
        return "@bundles/LeadBundle/Entity/Lead.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/Lead.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/Lead.php");
    }
}
