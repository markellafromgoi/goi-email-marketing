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

/* @bundles/NotificationBundle/Entity/Notification.php */
class __TwigTemplate_f10efba14060a413b7a86f2ca3e73aa1 extends Template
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

namespace Mautic\\NotificationBundle\\Entity;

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
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\TranslationEntityInterface;
use Mautic\\CoreBundle\\Entity\\TranslationEntityTrait;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\LeadListAccess;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27notification:notifications:viewown\x27)\"),
        new Post(security: \"is_granted(\x27notification:notifications:create\x27)\"),
        new Get(security: \"is_granted(\x27notification:notifications:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27notification:notifications:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27notification:notifications:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27notification:notifications:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27notification:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27notification:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Notification extends FormEntity implements UuidInterface, TranslationEntityInterface
{
    use UuidTrait;
    use TranslationEntityTrait;

    /**
     * @var int
     */
    #[Groups([\x27notification:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$description;

    /**
     * @var string|null
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$url;

    /**
     * @var string
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$heading;

    /**
     * @var string
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$message;

    /**
     * @var string|null
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$button;

    /**
     * @var array
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$utmTags = [];

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$publishDown;

    /**
     * @var int
     */
    #[Groups([\x27notification:read\x27])]
    private \$readCount = 0;

    /**
     * @var int
     */
    #[Groups([\x27notification:read\x27])]
    private \$sentCount = 0;

    /**
     * @var \\Mautic\\CategoryBundle\\Entity\\Category|null
     **/
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$category;

    /**
     * @var ArrayCollection<int, LeadList>
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$lists;

    /**
     * @var ArrayCollection<int, Stat>
     */
    private \$stats;

    /**
     * @var string|null
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$notificationType = \x27template\x27;

    /**
     * @var bool
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$mobile = false;

    /**
     * @var ?array
     */
    #[Groups([\x27notification:read\x27, \x27notification:write\x27])]
    private \$mobileSettings;

    public function __clone()
    {
        \$this->id        = null;
        \$this->stats     = new ArrayCollection();
        \$this->sentCount = 0;
        \$this->readCount = 0;

        parent::__clone();
    }

    public function __construct()
    {
        \$this->lists               = new ArrayCollection();
        \$this->stats               = new ArrayCollection();
        \$this->translationChildren = new ArrayCollection();
    }

    /**
     * Clear stats.
     */
    public function clearStats(): void
    {
        \$this->stats = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27push_notifications\x27)
            ->setCustomRepositoryClass(NotificationRepository::class);

        \$builder->addIdColumns();

        \$builder->createField(\x27url\x27, \x27text\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27heading\x27, \x27text\x27)
            ->build();

        \$builder->createField(\x27message\x27, \x27text\x27)
            ->build();

        \$builder->createField(\x27button\x27, \x27text\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27utmTags\x27, \x27array\x27)
            ->columnName(\x27utm_tags\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27notificationType\x27, \x27text\x27)
            ->columnName(\x27notification_type\x27)
            ->nullable()
            ->build();

        \$builder->addPublishDates();

        \$builder->createField(\x27readCount\x27, \x27integer\x27)
            ->columnName(\x27read_count\x27)
            ->build();

        \$builder->createField(\x27sentCount\x27, \x27integer\x27)
            ->columnName(\x27sent_count\x27)
            ->build();

        \$builder->addCategory();

        \$builder->createManyToMany(\x27lists\x27, LeadList::class)
            ->setJoinTable(\x27push_notification_list_xref\x27)
            ->setIndexBy(\x27id\x27)
            ->addInverseJoinColumn(\x27leadlist_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27notification_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27stats\x27, \x27Stat\x27)
            ->setIndexBy(\x27id\x27)
            ->mappedBy(\x27notification\x27)
            ->cascadePersist()
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27mobile\x27, \x27boolean\x27)->build();

        \$builder->createField(\x27mobileSettings\x27, \x27array\x27)->build();

        static::addUuidField(\$builder);

        self::addTranslationMetadata(\$builder, self::class);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(
            \x27name\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.name.required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27heading\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.heading.required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27message\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.message.required\x27,
                ]
            )
        );

        \$metadata->addConstraint(new Callback(
            function (Notification \$notification, ExecutionContextInterface \$context): void {
                \$type = \$notification->getNotificationType();
                if (\x27list\x27 == \$type) {
                    \$validator  = \$context->getValidator();
                    \$violations = \$validator->validate(
                        \$notification->getLists(),
                        [
                            new LeadListAccess(
                                [
                                    \x27message\x27 => \x27mautic.lead.lists.required\x27,
                                ]
                            ),
                            new NotBlank(
                                [
                                    \x27message\x27 => \x27mautic.lead.lists.required\x27,
                                ]
                            ),
                        ]
                    );

                    if (count(\$violations) > 0) {
                        \$string = (string) \$violations;
                        \$context->buildViolation(\$string)
                            ->atPath(\x27lists\x27)
                            ->addViolation();
                    }
                }
            },
        ));
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27notification\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27heading\x27,
                    \x27message\x27,
                    \x27url\x27,
                    \x27language\x27,
                    \x27category\x27,
                    \x27button\x27,
                ]
            )
            ->addProperties(
                [
                    \x27utmTags\x27,
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27readCount\x27,
                    \x27sentCount\x27,
                ]
            )
            ->build();
    }

    protected function isChanged(\$prop, \$val)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();

        if (\x27category\x27 == \$prop || \x27list\x27 == \$prop) {
            \$currentId = (\$current) ? \$current->getId() : \x27\x27;
            \$newId     = (\$val) ? \$val->getId() : null;
            if (\$currentId != \$newId) {
                \$this->changes[\$prop] = [\$currentId, \$newId];
            }
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    /**
     * @return mixed
     */
    public function getName()
    {
        return \$this->name;
    }

    /**
     * @param string \$name
     *
     * @return \$this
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
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param string \$description
     */
    public function setDescription(\$description): void
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;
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
     * @return mixed
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @return \$this
     */
    public function setCategory(\$category)
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;

        return \$this;
    }

    /**
     * @return string
     */
    public function getHeading()
    {
        return \$this->heading;
    }

    /**
     * @param string \$heading
     */
    public function setHeading(\$heading): void
    {
        \$this->isChanged(\x27heading\x27, \$heading);
        \$this->heading = \$heading;
    }

    /**
     * @return string
     */
    public function getButton()
    {
        return \$this->button;
    }

    public function setButton(\$button): void
    {
        \$this->isChanged(\x27button\x27, \$button);
        \$this->button = \$button;
    }

    /**
     * @return string
     */
    public function getMessage()
    {
        return \$this->message;
    }

    /**
     * @param string \$message
     */
    public function setMessage(\$message): void
    {
        \$this->isChanged(\x27message\x27, \$message);
        \$this->message = \$message;
    }

    /**
     * @return array
     */
    public function getUtmTags()
    {
        return \$this->utmTags;
    }

    /**
     * @param array \$utmTags
     */
    public function setUtmTags(\$utmTags)
    {
        \$this->isChanged(\x27utmTags\x27, \$utmTags);
        \$this->utmTags = \$utmTags;

        return \$this;
    }

    /**
     * @return string
     */
    public function getUrl()
    {
        return \$this->url;
    }

    /**
     * @param string \$url
     */
    public function setUrl(\$url): void
    {
        \$this->isChanged(\x27url\x27, \$url);
        \$this->url = \$url;
    }

    /**
     * @return mixed
     */
    public function getReadCount()
    {
        return \$this->readCount;
    }

    /**
     * @return \$this
     */
    public function setReadCount(\$readCount)
    {
        \$this->readCount = \$readCount;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getPublishDown()
    {
        return \$this->publishDown;
    }

    /**
     * @return \$this
     */
    public function setPublishDown(\$publishDown)
    {
        \$this->isChanged(\x27publishDown\x27, \$publishDown);
        \$this->publishDown = \$publishDown;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getPublishUp()
    {
        return \$this->publishUp;
    }

    /**
     * @return \$this
     */
    public function setPublishUp(\$publishUp)
    {
        \$this->isChanged(\x27publishUp\x27, \$publishUp);
        \$this->publishUp = \$publishUp;

        return \$this;
    }

    public function getSentCount(bool \$includeVariants = false): mixed
    {
        return (\$includeVariants) ? \$this->getAccumulativeTranslationCount(\x27getSentCount\x27) : \$this->sentCount;
    }

    /**
     * @return \$this
     */
    public function setSentCount(\$sentCount)
    {
        \$this->sentCount = \$sentCount;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getLists()
    {
        return \$this->lists;
    }

    /**
     * Add list.
     *
     * @return Notification
     */
    public function addList(LeadList \$list)
    {
        \$this->lists[] = \$list;

        return \$this;
    }

    /**
     * Remove list.
     */
    public function removeList(LeadList \$list): void
    {
        \$this->lists->removeElement(\$list);
    }

    /**
     * @return mixed
     */
    public function getStats()
    {
        return \$this->stats;
    }

    /**
     * @return string
     */
    public function getNotificationType()
    {
        return \$this->notificationType;
    }

    /**
     * @param string \$notificationType
     */
    public function setNotificationType(\$notificationType): void
    {
        \$this->isChanged(\x27notificationType\x27, \$notificationType);
        \$this->notificationType = \$notificationType;
    }

    /**
     * @return bool
     */
    public function isMobile()
    {
        return \$this->mobile;
    }

    /**
     * @param bool \$mobile
     *
     * @return \$this
     */
    public function setMobile(\$mobile)
    {
        \$this->mobile = \$mobile;

        return \$this;
    }

    /**
     * @return array
     */
    public function getMobileSettings()
    {
        return \$this->mobileSettings ?? [];
    }

    /**
     * @return \$this
     */
    public function setMobileSettings(array \$mobileSettings)
    {
        \$this->mobileSettings = \$mobileSettings;

        return \$this;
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
        return "@bundles/NotificationBundle/Entity/Notification.php";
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
        return new Source("", "@bundles/NotificationBundle/Entity/Notification.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Entity/Notification.php");
    }
}
