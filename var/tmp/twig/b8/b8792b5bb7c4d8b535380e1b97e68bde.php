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

/* @bundles/SmsBundle/Entity/Sms.php */
class __TwigTemplate_0295256fc7998135a6f3dd646cf27dbb extends Template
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

namespace Mautic\\SmsBundle\\Entity;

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
use Mautic\\CoreBundle\\Entity\\TranslationEntityInterface;
use Mautic\\CoreBundle\\Entity\\TranslationEntityTrait;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Entity\\VariantEntityInterface;
use Mautic\\CoreBundle\\Entity\\VariantEntityTrait;
use Mautic\\CoreBundle\\Validator\\EntityEvent;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\LeadListAccess;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27sms:smses:viewown\x27)\"),
        new Post(security: \"is_granted(\x27sms:smses:create\x27)\"),
        new Get(security: \"is_granted(\x27sms:smses:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27sms:smses:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27sms:smses:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27sms:smses:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27sms:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27sms:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
/**
 * @use TranslationEntityTrait<Sms>
 * @use VariantEntityTrait<Sms>
 */
class Sms extends FormEntity implements UuidInterface, TranslationEntityInterface, VariantEntityInterface
{
    use UuidTrait;
    use ProjectTrait;
    use TranslationEntityTrait;
    use VariantEntityTrait;

    /**
     * @var int
     */
    #[Groups([\x27sms:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$message;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$publishDown;

    /**
     * @var int
     */
    #[Groups([\x27sms:read\x27])]
    private \$sentCount = 0;

    /**
     * @var Category|null
     **/
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$category;

    /**
     * @var ArrayCollection<int, LeadList>
     */
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$lists;

    /**
     * @var ArrayCollection<int, Stat>
     */
    private \$stats;

    /**
     * @var string|null
     */
    #[Groups([\x27sms:read\x27, \x27sms:write\x27])]
    private \$smsType = \x27template\x27;

    /**
     * @var int
     */
    #[Groups([\x27sms:read\x27])]
    private \$pendingCount = 0;

    public function __clone()
    {
        \$this->id        = null;
        \$this->stats     = new ArrayCollection();
        \$this->sentCount = 0;

        \$this->clearTranslations();

        parent::__clone();
    }

    public function __construct()
    {
        \$this->lists = new ArrayCollection();
        \$this->stats = new ArrayCollection();
        \$this->initializeProjects();
        \$this->translationChildren = new ArrayCollection();
    }

    public function clearStats(): void
    {
        \$this->stats = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27sms_messages\x27)
            ->setCustomRepositoryClass(SmsRepository::class);

        \$builder->addIdColumns();

        \$builder->createField(\x27message\x27, \x27text\x27)
            ->build();

        \$builder->createField(\x27smsType\x27, \x27text\x27)
            ->columnName(\x27sms_type\x27)
            ->nullable()
            ->build();

        \$builder->addPublishDates();

        \$builder->createField(\x27sentCount\x27, \x27integer\x27)
            ->columnName(\x27sent_count\x27)
            ->build();

        \$builder->addCategory();

        \$builder->createManyToMany(\x27lists\x27, LeadList::class)
            ->setJoinTable(\x27sms_message_list_xref\x27)
            ->setIndexBy(\x27id\x27)
            ->addInverseJoinColumn(\x27leadlist_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27sms_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27stats\x27, \x27Stat\x27)
            ->setIndexBy(\x27id\x27)
            ->mappedBy(\x27sms\x27)
            ->cascadePersist()
            ->fetchExtraLazy()
            ->build();

        self::addTranslationMetadata(\$builder, self::class);

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27sms_projects_xref\x27, \x27sms_id\x27);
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

        \$metadata->addConstraint(new Callback(
            function (Sms \$sms, ExecutionContextInterface \$context): void {
                \$type = \$sms->getSmsType();
                if (\x27list\x27 == \$type) {
                    \$validator  = \$context->getValidator();
                    \$violations = \$validator->validate(
                        \$sms->getLists(),
                        [
                            new NotBlank(
                                [
                                    \x27message\x27 => \x27mautic.lead.lists.required\x27,
                                ]
                            ),
                            new LeadListAccess(),
                        ]
                    );

                    foreach (\$violations as \$violation) {
                        \$context->buildViolation(\$violation->getMessage())
                            ->atPath(\x27lists\x27)
                            ->addViolation();
                    }
                }
            },
        ));

        \$metadata->addConstraint(new EntityEvent());
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27sms\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27message\x27,
                    \x27language\x27,
                    \x27category\x27,
                ]
            )
            ->addProperties(
                [
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27sentCount\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27sms\x27);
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
     * @return Sms
     */
    public function addList(LeadList \$list)
    {
        \$this->lists[] = \$list;

        return \$this;
    }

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
    public function getSmsType()
    {
        return \$this->smsType;
    }

    /**
     * @param string \$smsType
     */
    public function setSmsType(\$smsType): void
    {
        \$this->isChanged(\x27smsType\x27, \$smsType);
        \$this->smsType = \$smsType;
    }

    /**
     * @param int \$pendingCount
     *
     * @return Sms
     */
    public function setPendingCount(\$pendingCount)
    {
        \$this->pendingCount = \$pendingCount;

        return \$this;
    }

    /**
     * @return int
     */
    public function getPendingCount()
    {
        return \$this->pendingCount;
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
        return "@bundles/SmsBundle/Entity/Sms.php";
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
        return new Source("", "@bundles/SmsBundle/Entity/Sms.php", "/var/www/html/mautic/app/bundles/SmsBundle/Entity/Sms.php");
    }
}
