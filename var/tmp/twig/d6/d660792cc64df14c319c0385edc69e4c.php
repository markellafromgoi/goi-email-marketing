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

/* @bundles/EmailBundle/Entity/Email.php */
class __TwigTemplate_21ae3959d8d892e901a15bf1f744d186 extends Template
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

namespace Mautic\\EmailBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Collection;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Events;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\DynamicContentEntityTrait;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\OptimisticLockInterface;
use Mautic\\CoreBundle\\Entity\\OptimisticLockTrait;
use Mautic\\CoreBundle\\Entity\\TranslationEntityInterface;
use Mautic\\CoreBundle\\Entity\\TranslationEntityTrait;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Entity\\VariantEntityInterface;
use Mautic\\CoreBundle\\Entity\\VariantEntityTrait;
use Mautic\\CoreBundle\\Helper\\UrlHelper;
use Mautic\\CoreBundle\\Validator\\EntityEvent;
use Mautic\\EmailBundle\\Validator\\EmailLists;
use Mautic\\EmailBundle\\Validator\\EmailOrEmailTokenList;
use Mautic\\EmailBundle\\Validator\\ScheduleDateRange;
use Mautic\\EmailBundle\\Validator\\TextOnlyDynamicContent;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\Length;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27email:emails:viewown\x27)\"),
        new Post(security: \"is_granted(\x27email:emails:create\x27)\"),
        new Get(security: \"is_granted(\x27email:emails:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27email:emails:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27email:emails:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27email:emails:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27email:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27, \x27asset\x27, \x27page\x27, \x27translationChildren\x27, \x27unsubscribeForm\x27, \x27fields\x27, \x27actions\x27, \x27lists\x27, \x27excludedLists\x27, \x27preferenceCenter\x27, \x27assetAttachments\x27, \x27variantChildren\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27email:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
/**
 * @use VariantEntityTrait<Email>
 * @use TranslationEntityTrait<Email>
 */
class Email extends FormEntity implements VariantEntityInterface, TranslationEntityInterface, UuidInterface, OptimisticLockInterface
{
    use VariantEntityTrait;
    use TranslationEntityTrait;
    use DynamicContentEntityTrait;
    use UuidTrait;
    use ProjectTrait;
    use OptimisticLockTrait;

    public const ENTITY_NAME = \x27email\x27;

    public const MAX_NAME_SUBJECT_LENGTH = 190;

    /**
     * @var int
     */
    #[Groups([\x27email:read\x27, \x27download:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$description;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$subject;

    /**
     * @var bool|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$useOwnerAsMailer;

    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private ?string \$preheaderText = null;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$fromAddress;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$fromName;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$replyToAddress;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$bccAddress;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$template;

    /**
     * @var array
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$content = [];

    /**
     * @var array
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$utmTags = [];

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$plainText;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$customHtml;

    /**
     * @var string|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$emailType = \x27template\x27;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$publishDown;

    /**
     * @var bool|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$publicPreview = false;

    /**
     * @var int
     */
    #[Groups([\x27email:read\x27, \x27download:read\x27])]
    private \$readCount = 0;

    /**
     * @var int
     */
    #[Groups([\x27email:read\x27, \x27download:read\x27])]
    private \$sentCount = 0;

    /**
     * @var int
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$revision = 1;

    /**
     * @var Category|null
     **/
    #[Groups([\x27email:read\x27, \x27email:write\x27])]
    private \$category;

    /**
     * @var ArrayCollection<LeadList>
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$lists;

    /**
     * @var ArrayCollection<LeadList>
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$excludedLists;

    /**
     * @var ArrayCollection<Stat>
     */
    private \$stats;

    /**
     * @var int
     */
    #[Groups([\x27email:read\x27, \x27download:read\x27])]
    private \$variantSentCount = 0;

    /**
     * @var int
     */
    #[Groups([\x27email:read\x27, \x27download:read\x27])]
    private \$variantReadCount = 0;

    /**
     * @var Form|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$unsubscribeForm;

    /**
     * @var Page|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$preferenceCenter;

    /**
     * @var ArrayCollection<Asset>
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$assetAttachments;

    /**
     * Used to identify the page for the builder.
     */
    private \$sessionId;

    /**
     * @var array
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$headers = [];

    /**
     * @var int
     */
    private \$pendingCount = 0;

    /**
     * @var int
     */
    #[Groups([\x27email:read\x27, \x27download:read\x27])]
    private \$queuedCount = 0;

    private ?EmailDraft \$draft = null;

    private bool \$isCloned = false;

    /**
     * In some use cases, we need to get the original email ID after it\x27s been cloned.
     *
     * @var int
     */
    private \$clonedId;

    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private bool \$continueSending = false;

    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private bool \$isDuplicate = false;

    public function __clone()
    {
        \$this->isCloned          = true;
        \$this->clonedId          = \$this->id;
        \$this->id                = null;
        \$this->sentCount         = 0;
        \$this->readCount         = 0;
        \$this->revision          = 0;
        \$this->variantSentCount  = 0;
        \$this->variantReadCount  = 0;
        \$this->variantStartDate  = null;
        \$this->emailType         = null;
        \$this->sessionId         = \x27new_\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
        \$this->plainText         = null;
        \$this->publishUp         = null;
        \$this->publishDown       = null;
        \$this->continueSending   = false;
        \$this->clearTranslations();
        \$this->clearVariants();
        \$this->clearStats();
        \$this->setDraft(null);

        parent::__clone();
    }

    public function __construct()
    {
        \$this->lists               = new ArrayCollection();
        \$this->excludedLists       = new ArrayCollection();
        \$this->stats               = new ArrayCollection();
        \$this->translationChildren = new ArrayCollection();
        \$this->variantChildren     = new ArrayCollection();
        \$this->assetAttachments    = new ArrayCollection();
        \$this->setDateAdded(new \\DateTime());
        \$this->setDateModified(new \\DateTime());
        \$this->initializeProjects();
    }

    public function clearStats(): void
    {
        \$this->stats = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27emails\x27)
            ->setCustomRepositoryClass(EmailRepository::class)
            ->addLifecycleEvent(\x27cleanUrlsInContent\x27, Events::preUpdate)
            ->addLifecycleEvent(\x27cleanUrlsInContent\x27, Events::prePersist);

        \$builder->addIdColumns();
        \$builder->addNullableField(\x27subject\x27, Types::TEXT);
        \$builder->addNullableField(\x27preheaderText\x27, Types::STRING, \x27preheader_text\x27);
        \$builder->addNullableField(\x27fromAddress\x27, Types::STRING, \x27from_address\x27);
        \$builder->addNullableField(\x27fromName\x27, Types::STRING, \x27from_name\x27);
        \$builder->addNullableField(\x27replyToAddress\x27, Types::STRING, \x27reply_to_address\x27);
        \$builder->addNullableField(\x27bccAddress\x27, Types::STRING, \x27bcc_address\x27);
        \$builder->addNullableField(\x27useOwnerAsMailer\x27, Types::BOOLEAN, \x27use_owner_as_mailer\x27);
        \$builder->addNullableField(\x27template\x27, Types::STRING);
        \$builder->addNullableField(\x27content\x27, Types::ARRAY);
        \$builder->addNullableField(\x27utmTags\x27, Types::ARRAY, \x27utm_tags\x27);
        \$builder->addNullableField(\x27plainText\x27, Types::TEXT, \x27plain_text\x27);
        \$builder->addNullableField(\x27customHtml\x27, Types::TEXT, \x27custom_html\x27);
        \$builder->addNullableField(\x27emailType\x27, Types::TEXT, \x27email_type\x27);
        \$builder->addPublishDates();
        \$builder->addField(\x27continueSending\x27, Types::BOOLEAN, [
            \x27columnName\x27 => \x27continue_sending\x27,
            \x27nullable\x27   => false,
            \x27options\x27    => [
                \x27default\x27 => false,
            ],
        ]);
        \$builder->addNamedField(\x27readCount\x27, Types::INTEGER, \x27read_count\x27);
        \$builder->addNamedField(\x27sentCount\x27, Types::INTEGER, \x27sent_count\x27);
        \$builder->addNamedField(\x27variantSentCount\x27, Types::INTEGER, \x27variant_sent_count\x27);
        \$builder->addNamedField(\x27variantReadCount\x27, Types::INTEGER, \x27variant_read_count\x27);
        \$builder->addField(\x27revision\x27, Types::INTEGER);
        \$builder->addCategory();

        \$builder->createManyToMany(\x27lists\x27, LeadList::class)
            ->setJoinTable(\x27email_list_xref\x27)
            ->setIndexBy(\x27id\x27)
            ->addInverseJoinColumn(\x27leadlist_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27email_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createManyToMany(\x27excludedLists\x27, LeadList::class)
            ->setJoinTable(\x27email_list_excluded\x27)
            ->setIndexBy(\x27id\x27)
            ->addInverseJoinColumn(\x27leadlist_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27email_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27stats\x27, \x27Stat\x27)
            ->setIndexBy(\x27id\x27)
            ->mappedBy(\x27email\x27)
            ->cascadePersist()
            ->fetchExtraLazy()
            ->build();

        self::addTranslationMetadata(\$builder, self::class);
        self::addVariantMetadata(\$builder, self::class);
        self::addDynamicContentMetadata(\$builder);

        \$builder->createManyToOne(\x27unsubscribeForm\x27, Form::class)
            ->addJoinColumn(\x27unsubscribeform_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createManyToOne(\x27preferenceCenter\x27, Page::class)
            ->addJoinColumn(\x27preference_center_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createManyToMany(\x27assetAttachments\x27, Asset::class)
            ->setJoinTable(\x27email_assets_xref\x27)
            ->addInverseJoinColumn(\x27asset_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27email_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->addField(\x27headers\x27, Types::JSON);

        \$builder->addNullableField(\x27publicPreview\x27, Types::BOOLEAN, \x27public_preview\x27);

        \$builder->createOneToOne(\x27draft\x27, EmailDraft::class)
            ->mappedBy(\x27email\x27)
            ->fetchExtraLazy()
            ->cascadeAll()
            ->build();

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27email_projects_xref\x27, \x27email_id\x27);
        self::addVersionField(\$builder);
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
            \x27name\x27,
            new Length(
                [
                    \x27max\x27        => self::MAX_NAME_SUBJECT_LENGTH,
                    \x27maxMessage\x27 => \x27mautic.email.name.length\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27subject\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.subject.required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27subject\x27,
            new Length(
                [
                    \x27max\x27        => self::MAX_NAME_SUBJECT_LENGTH,
                    \x27maxMessage\x27 => \x27mautic.email.subject.length\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27preheaderText\x27,
            new Length(
                [
                    \x27max\x27        => 130,
                    \x27maxMessage\x27 => \x27mautic.email.preheader_text.length\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27fromAddress\x27,
            new EmailOrEmailTokenList(),
        );

        \$metadata->addPropertyConstraint(
            \x27replyToAddress\x27,
            new \\Symfony\\Component\\Validator\\Constraints\\Email(
                [
                    \x27message\x27 => \x27mautic.core.email.required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27bccAddress\x27,
            new \\Symfony\\Component\\Validator\\Constraints\\Email(
                [
                    \x27message\x27 => \x27mautic.core.email.required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(\x27subject\x27, new TextOnlyDynamicContent());

        \$metadata->addConstraint(new EmailLists());
        \$metadata->addConstraint(new EntityEvent());
        \$metadata->addConstraint(new ScheduleDateRange());

        \$metadata->addConstraint(new Callback(
            function (Email \$email, ExecutionContextInterface \$context): void {
                if (\$email->isVariant()) {
                    // Get a summation of weights
                    \$parent   = \$email->getVariantParent();
                    \$children = \$parent ? \$parent->getVariantChildren() : \$email->getVariantChildren();

                    \$total = 0;
                    foreach (\$children as \$child) {
                        \$settings = \$child->getVariantSettings();
                        \$total += (int) \$settings[\x27weight\x27];
                    }

                    if (\$total > 100) {
                        \$context->buildViolation(\x27mautic.core.variant_weights_invalid\x27)
                            ->atPath(\x27variantSettings[weight]\x27)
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
        \$metadata->setGroupPrefix(\x27email\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27subject\x27,
                    \x27language\x27,
                    \x27category\x27,
                ]
            )
            ->addProperties(
                [
                    \x27fromAddress\x27,
                    \x27fromName\x27,
                    \x27replyToAddress\x27,
                    \x27bccAddress\x27,
                    \x27useOwnerAsMailer\x27,
                    \x27utmTags\x27,
                    \x27preheaderText\x27,
                    \x27customHtml\x27,
                    \x27plainText\x27,
                    \x27template\x27,
                    \x27emailType\x27,
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27publicPreview\x27,
                    \x27readCount\x27,
                    \x27sentCount\x27,
                    \x27revision\x27,
                    \x27assetAttachments\x27,
                    \x27variantStartDate\x27,
                    \x27variantSentCount\x27,
                    \x27variantReadCount\x27,
                    \x27variantParent\x27,
                    \x27variantChildren\x27,
                    \x27translationParent\x27,
                    \x27translationChildren\x27,
                    \x27unsubscribeForm\x27,
                    \x27dynamicContent\x27,
                    \x27lists\x27,
                    \x27headers\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27email\x27);
    }

    protected function isChanged(\$prop, \$val)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();

        if (\x27variantParent\x27 == \$prop || \x27translationParent\x27 == \$prop || \x27category\x27 == \$prop || \x27list\x27 == \$prop) {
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
     * @param ?string \$name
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
     * @return mixed
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param ?string \$description
     *
     * @return Email
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

        return \$this;
    }

    public function setId(int \$id): Email
    {
        \$this->id = \$id;

        return \$this;
    }

    /**
     * @return int|null
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return ?Category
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
     * @return array
     */
    public function getContent()
    {
        return \$this->content;
    }

    /**
     * @return \$this
     */
    public function setContent(\$content)
    {
        \$this->isChanged(\x27content\x27, \$content);
        \$this->content = \$content;

        return \$this;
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
     * @return mixed
     */
    public function getReadCount(\$includeVariants = false)
    {
        return (\$includeVariants) ? \$this->getAccumulativeVariantCount(\x27getReadCount\x27) : \$this->readCount;
    }

    /**
     * @return \$this
     */
    public function setReadCount(\$readCount)
    {
        \$this->readCount = \$readCount;

        return \$this;
    }

    public function getIsClone(): bool
    {
        return \$this->isCloned;
    }

    /**
     * @return mixed
     */
    public function getRevision()
    {
        return \$this->revision;
    }

    /**
     * @return \$this
     */
    public function setRevision(\$revision)
    {
        \$this->revision = \$revision;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getSessionId()
    {
        return \$this->sessionId;
    }

    /**
     * @return \$this
     */
    public function setSessionId(\$sessionId)
    {
        \$this->sessionId = \$sessionId;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getSubject()
    {
        return \$this->subject;
    }

    /**
     * @return \$this
     */
    public function setSubject(\$subject)
    {
        \$this->isChanged(\x27subject\x27, \$subject);
        \$this->subject = \$subject;

        return \$this;
    }

    /**
     * @return ?bool
     */
    public function getUseOwnerAsMailer()
    {
        return \$this->useOwnerAsMailer;
    }

    /**
     * @param bool \$useOwnerAsMailer
     *
     * @return \$this
     */
    public function setUseOwnerAsMailer(\$useOwnerAsMailer)
    {
        \$this->useOwnerAsMailer = \$useOwnerAsMailer;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getFromAddress()
    {
        return \$this->fromAddress;
    }

    /**
     * @param mixed \$fromAddress
     *
     * @return Email
     */
    public function setFromAddress(\$fromAddress)
    {
        \$this->isChanged(\x27fromAddress\x27, \$fromAddress);
        \$this->fromAddress = \$fromAddress;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getFromName()
    {
        return \$this->fromName;
    }

    /**
     * @param mixed \$fromName
     *
     * @return Email
     */
    public function setFromName(\$fromName)
    {
        \$this->isChanged(\x27fromName\x27, \$fromName);
        \$this->fromName = \$fromName;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getReplyToAddress()
    {
        return \$this->replyToAddress;
    }

    /**
     * @param mixed \$replyToAddress
     *
     * @return Email
     */
    public function setReplyToAddress(\$replyToAddress)
    {
        \$this->isChanged(\x27replyToAddress\x27, \$replyToAddress);
        \$this->replyToAddress = \$replyToAddress;

        return \$this;
    }

    public function getPreheaderText(): ?string
    {
        return \$this->preheaderText;
    }

    public function setPreheaderText(?string \$preheaderText): Email
    {
        \$this->isChanged(\x27preheaderText\x27, \$preheaderText);
        \$this->preheaderText = \$preheaderText;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getBccAddress()
    {
        return \$this->bccAddress;
    }

    /**
     * @param mixed \$bccAddress
     *
     * @return Email
     */
    public function setBccAddress(\$bccAddress)
    {
        \$this->isChanged(\x27bccAddress\x27, \$bccAddress);
        \$this->bccAddress = \$bccAddress;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getTemplate()
    {
        return \$this->template;
    }

    /**
     * @return \$this
     */
    public function setTemplate(\$template)
    {
        \$this->isChanged(\x27template\x27, \$template);
        \$this->template = \$template;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getPublishDown()
    {
        if (\$this->isSegmentEmail() && !\$this->isContinueSending()) {
            return null;
        }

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

    /**
     * @param bool \$includeVariants
     *
     * @return mixed
     */
    public function getSentCount(\$includeVariants = false)
    {
        return (\$includeVariants) ? \$this->getAccumulativeVariantCount(\x27getSentCount\x27) : \$this->sentCount;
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
    public function getVariantSentCount(\$includeVariants = false)
    {
        return (\$includeVariants) ? \$this->getAccumulativeVariantCount(\x27getVariantSentCount\x27) : \$this->variantSentCount;
    }

    /**
     * @return \$this
     */
    public function setVariantSentCount(\$variantSentCount)
    {
        \$this->variantSentCount = \$variantSentCount;

        return \$this;
    }

    /**
     * @return ArrayCollection<int, LeadList>
     */
    public function getLists()
    {
        return \$this->lists;
    }

    /**
     * Add list.
     *
     * @return Email
     */
    public function addList(LeadList \$list)
    {
        \$this->listsChangedAdd(\x27lists\x27, \$list->getId());
        \$this->lists[] = \$list;

        return \$this;
    }

    /**
     * Set the lists for this translation.
     */
    public function setLists(array \$lists = [])
    {
        \$lists = new ArrayCollection(\$lists);
        \$this->listsChangedSet(\x27lists\x27, \$this->getListKeys(\$lists));
        \$this->lists = \$lists;

        return \$this;
    }

    /**
     * Remove list.
     */
    public function removeList(LeadList \$list): void
    {
        \$this->listsChangedRemove(\x27lists\x27, \$list->getId());
        \$this->lists->removeElement(\$list);
    }

    /**
     * @return Collection<int, LeadList>
     */
    public function getExcludedLists(): Collection
    {
        return \$this->excludedLists;
    }

    public function addExcludedList(LeadList \$excludedList): void
    {
        \$this->listsChangedAdd(\x27excludedLists\x27, \$excludedList->getId());
        \$this->excludedLists->add(\$excludedList);
    }

    public function removeExcludedList(LeadList \$excludedList): void
    {
        \$this->listsChangedRemove(\x27excludedLists\x27, \$excludedList->getId());
        \$this->excludedLists->removeElement(\$excludedList);
    }

    /**
     * @return mixed
     */
    public function getPlainText()
    {
        return \$this->plainText;
    }

    /**
     * @return \$this
     */
    public function setPlainText(\$plainText)
    {
        \$this->plainText = \$plainText;

        return \$this;
    }

    public function isContinueSending(): bool
    {
        return \$this->continueSending;
    }

    public function getContinueSending(): bool
    {
        return \$this->continueSending;
    }

    public function setContinueSending(bool \$continueSending): self
    {
        \$this->isChanged(\x27continueSending\x27, \$continueSending);
        \$this->continueSending = \$continueSending;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getVariantReadCount()
    {
        return \$this->variantReadCount;
    }

    /**
     * @return \$this
     */
    public function setVariantReadCount(\$variantReadCount)
    {
        \$this->variantReadCount = \$variantReadCount;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getStats()
    {
        return \$this->stats;
    }

    /**
     * @return mixed
     */
    public function getCustomHtml()
    {
        return \$this->customHtml;
    }

    /**
     * @return \$this
     */
    public function setCustomHtml(\$customHtml)
    {
        \$this->customHtml = \$customHtml;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getUnsubscribeForm()
    {
        return \$this->unsubscribeForm;
    }

    /**
     * @return \$this
     */
    public function setUnsubscribeForm(?Form \$unsubscribeForm = null)
    {
        \$this->unsubscribeForm = \$unsubscribeForm;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getPreferenceCenter()
    {
        return \$this->preferenceCenter;
    }

    /**
     * @return \$this
     */
    public function setPreferenceCenter(?Page \$preferenceCenter = null)
    {
        \$this->isChanged(\x27preferenceCenter\x27, \$preferenceCenter);
        \$this->preferenceCenter = \$preferenceCenter;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getEmailType()
    {
        return \$this->emailType;
    }

    /**
     * @param mixed \$emailType
     *
     * @return Email
     */
    public function setEmailType(\$emailType)
    {
        \$this->emailType = \$emailType;

        return \$this;
    }

    /**
     * Add asset.
     *
     * @return Email
     */
    public function addAssetAttachment(Asset \$asset)
    {
        \$this->assetAttachments[] = \$asset;

        return \$this;
    }

    /**
     * Remove asset.
     */
    public function removeAssetAttachment(Asset \$asset): void
    {
        \$this->assetAttachments->removeElement(\$asset);
    }

    /**
     * Get assetAttachments.
     *
     * @return Collection
     */
    public function getAssetAttachments()
    {
        return \$this->assetAttachments;
    }

    /**
     * @return array
     */
    public function getHeaders()
    {
        return \$this->headers;
    }

    /**
     * @param array \$headers
     *
     * @return Email
     */
    public function setHeaders(\$headers)
    {
        \$this->headers = \$headers;

        return \$this;
    }

    /**
     * Lifecycle callback to clean URLs in the content.
     */
    public function cleanUrlsInContent(): void
    {
        if (is_string(\$this->plainText)) {
            \$this->decodeAmpersands(\$this->plainText);
        }

        if (is_string(\$this->customHtml)) {
            \$this->decodeAmpersands(\$this->customHtml);
        }
    }

    /**
     * Check all links in content and decode ampersands.
     */
    private function decodeAmpersands(string &\$content): void
    {
        if (preg_match_all(\x27/((https?|ftps?):\\/\\/)([a-zA-Z0-9-\\.{}]*[a-zA-Z0-9=}]*)(\\??)([^\\s\\\"\\]]+)?/i\x27, \$content, \$matches)) {
            foreach (\$matches[0] as \$url) {
                \$content = str_replace(\$url, UrlHelper::decodeAmpersands(\$url), \$content);
            }
        }
    }

    /**
     * Calculate Read Percentage for each Email.
     */
    public function getReadPercentage(\$includevariants = false): float|int
    {
        if (\$this->getSentCount(\$includevariants) > 0) {
            return round(\$this->getReadCount(\$includevariants) / \$this->getSentCount(\$includevariants) * 100, 2);
        }

        return 0;
    }

    /**
     * @return bool
     */
    public function getPublicPreview()
    {
        return \$this->publicPreview;
    }

    /**
     * @return bool
     */
    public function isPublicPreview()
    {
        return \$this->publicPreview;
    }

    /**
     * @param bool \$publicPreview
     *
     * @return \$this
     */
    public function setPublicPreview(\$publicPreview)
    {
        \$this->isChanged(\x27publicPreview\x27, \$publicPreview);
        \$this->publicPreview = \$publicPreview;

        return \$this;
    }

    /**
     * @param int \$count
     *
     * @return \$this
     */
    public function setQueuedCount(\$count)
    {
        \$this->queuedCount = \$count;

        return \$this;
    }

    /**
     * @return int
     */
    public function getQueuedCount()
    {
        return \$this->queuedCount;
    }

    /**
     * @param int \$count
     *
     * @return \$this
     */
    public function setPendingCount(\$count)
    {
        \$this->pendingCount = \$count;

        return \$this;
    }

    /**
     * @return int
     */
    public function getPendingCount()
    {
        return \$this->pendingCount;
    }

    public function getClonedId(): ?int
    {
        return \$this->clonedId;
    }

    public function isBackgroundSending(): bool
    {
        return \$this->isPublished() && !empty(\$this->getPublishUp()) && (\$this->getPublishUp() < new \\DateTime());
    }

    private function listsChangedAdd(string \$property, ?int \$id): void
    {
        \$this->initListChanges(\$property);
        \$this->changes[\$property][1] = array_unique(array_merge(\$this->changes[\$property][1], [\$id]));
    }

    private function listsChangedRemove(string \$property, ?int \$id): void
    {
        \$this->initListChanges(\$property);
        \$this->changes[\$property][1] = array_diff(\$this->changes[\$property][1], [\$id]);
    }

    public function getDraft(): ?EmailDraft
    {
        return \$this->draft;
    }

    public function setDraft(?EmailDraft \$draft): void
    {
        \$this->draft = \$draft;
    }

    public function hasDraft(): bool
    {
        return null !== \$this->getDraft();
    }

    public function getDraftContent(): ?string
    {
        return \$this->getDraft()?->getHtml();
    }

    /**
     * @param mixed[] \$ids
     */
    private function listsChangedSet(string \$property, array \$ids): void
    {
        \$this->initListChanges(\$property);
        \$this->changes[\$property][1] = \$ids;
    }

    private function initListChanges(string \$property): void
    {
        if (!isset(\$this->changes[\$property])) {
            \$list                     = \$this->\$property;
            \$current                  = \$this->getListKeys(\$list);
            \$this->changes[\$property] = [\$current, \$current];
        }
    }

    /**
     * @param iterable<mixed> \$list
     *
     * @return mixed[]
     */
    private function getListKeys(iterable \$list): array
    {
        \$keys = [];

        foreach (\$list as \$key => \$value) {
            \$keys[] = \$key;
        }

        return \$keys;
    }

    public function isSegmentEmail(): bool
    {
        return \x27list\x27 === \$this->getEmailType();
    }

    public function getSendingStatus(): string
    {
        \$publishStatus = \$this->getPublishStatus();

        switch (\$publishStatus) {
            case \x27published\x27:
            case \x27unpublished\x27:
                if (\$this->isSegmentEmail() && \$this->getIsPublished()) {
                    if (!\$this->isContinueSending() && !\$this->getPendingCount() && \$this->getSentCount(true)) {
                        return \x27sent\x27;
                    }

                    if (\$this->getPendingCount()) {
                        return \x27sending\x27;
                    }
                }
                break;
        }

        return \$publishStatus;
    }

    public function shouldCheckForUnpublishEmail(): bool
    {
        if (\$this->isContinueSending()) {
            return false;
        }

        if (empty(\$this->getSentCount(true))) {
            return false;
        }

        return true;
    }

    public function isDuplicate(): bool
    {
        return \$this->isDuplicate;
    }

    public function setIsDuplicate(bool \$isDuplicate): void
    {
        \$this->isDuplicate = \$isDuplicate;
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
        return "@bundles/EmailBundle/Entity/Email.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/Email.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/Email.php");
    }
}
