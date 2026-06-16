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

/* @bundles/PageBundle/Entity/Page.php */
class __TwigTemplate_f9d804a120bf631a753e499257d09103 extends Template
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

namespace Mautic\\PageBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\OptimisticLockInterface;
use Mautic\\CoreBundle\\Entity\\OptimisticLockTrait;
use Mautic\\CoreBundle\\Entity\\TranslationEntityInterface;
use Mautic\\CoreBundle\\Entity\\TranslationEntityTrait;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Entity\\VariantEntityInterface;
use Mautic\\CoreBundle\\Entity\\VariantEntityTrait;
use Mautic\\CoreBundle\\Validator\\EntityEvent;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27page:pages:viewown\x27)\"),
        new Post(security: \"is_granted(\x27page:pages:create\x27)\"),
        new Get(security: \"is_granted(\x27page:pages:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27page:pages:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27page:pages:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27page:pages:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27page:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27, \x27translationChildren\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27page:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
/**
 * @use TranslationEntityTrait<Page>
 * @use VariantEntityTrait<Page>
 */
class Page extends FormEntity implements TranslationEntityInterface, VariantEntityInterface, UuidInterface, OptimisticLockInterface
{
    use TranslationEntityTrait;
    use VariantEntityTrait;
    use UuidTrait;
    use ProjectTrait;
    use OptimisticLockTrait;

    public const ENTITY_NAME = \x27page\x27;

    public const TABLE_NAME = \x27pages\x27;

    /**
     * @var int
     */
    #[Groups([\x27page:read\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$title;

    /**
     * @var string
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$alias;

    /**
     * @var string|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$template;

    /**
     * @var string|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$customHtml;

    /**
     * @var array
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$content = [];

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$publishDown;

    /**
     * @var int
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$hits = 0;

    /**
     * @var int
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$uniqueHits = 0;

    /**
     * @var int
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$variantHits = 0;

    /**
     * @var int
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$revision = 1;

    /**
     * @var string|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$metaDescription;

    /**
     * @var string|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$headScript;

    /**
     * @var string|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$footerScript;

    /**
     * @var string|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$redirectType;

    /**
     * @var string|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$redirectUrl;

    /**
     * @var Category|null
     **/
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$category;

    /**
     * @var bool|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$isPreferenceCenter;

    /**
     * @var bool|null
     */
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$noIndex;

    /**
     * Used to identify the page for the builder.
     */
    private \$sessionId;

    private ?PageDraft \$draft = null;

    private bool \$isCloned = false;

    private ?int \$cloneObjectId = null;

    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private ?bool \$publicPreview = true;

    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private bool \$isDuplicate = false;

    public function __clone()
    {
        \$this->cloneObjectId = (int) \$this->id;
        \$this->isCloned      = true;
        \$this->id            = null;
        \$this->sessionId     = \x27new_\x27.hash(\x27sha1\x27, uniqid((string) mt_rand()));
        \$this->clearTranslations();
        \$this->clearVariants();
        \$this->setDraft(null);

        parent::__clone();
    }

    public function __construct()
    {
        \$this->translationChildren = new \\Doctrine\\Common\\Collections\\ArrayCollection();
        \$this->variantChildren     = new \\Doctrine\\Common\\Collections\\ArrayCollection();
        \$this->initializeProjects();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(PageRepository::class)
            ->addIndex([\x27alias\x27], \x27page_alias_search\x27);

        \$builder->addId();

        \$builder->addField(\x27title\x27, \x27string\x27);

        \$builder->addField(\x27alias\x27, \x27string\x27);

        \$builder->addNullableField(\x27template\x27, \x27string\x27);

        \$builder->createField(\x27customHtml\x27, \x27text\x27)
            ->columnName(\x27custom_html\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27content\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->addPublishDates();

        \$builder->addField(\x27hits\x27, \x27integer\x27);

        \$builder->createField(\x27uniqueHits\x27, \x27integer\x27)
            ->columnName(\x27unique_hits\x27)
            ->build();

        \$builder->createField(\x27variantHits\x27, \x27integer\x27)
            ->columnName(\x27variant_hits\x27)
            ->build();

        \$builder->addField(\x27revision\x27, \x27integer\x27);

        \$builder->createField(\x27metaDescription\x27, \x27string\x27)
            ->columnName(\x27meta_description\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27headScript\x27, \x27text\x27)
            ->columnName(\x27head_script\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27footerScript\x27, \x27text\x27)
            ->columnName(\x27footer_script\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27redirectType\x27, \x27string\x27)
            ->columnName(\x27redirect_type\x27)
            ->nullable()
            ->length(100)
            ->build();

        \$builder->createField(\x27redirectUrl\x27, \x27string\x27)
            ->columnName(\x27redirect_url\x27)
            ->nullable()
            ->length(2048)
            ->build();

        \$builder->addCategory();

        \$builder->createField(\x27isPreferenceCenter\x27, \x27boolean\x27)
            ->columnName(\x27is_preference_center\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27noIndex\x27, \x27boolean\x27)
            ->columnName(\x27no_index\x27)
            ->nullable()
            ->build();

        \$builder->createOneToOne(\x27draft\x27, PageDraft::class)
            ->mappedBy(\x27page\x27)
            ->fetchExtraLazy()
            ->cascadeAll()
            ->build();

        \$builder->addNullableField(\x27publicPreview\x27, Types::BOOLEAN, \x27public_preview\x27);

        self::addTranslationMetadata(\$builder, self::class);
        self::addVariantMetadata(\$builder, self::class);
        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27page_projects_xref\x27, \x27page_id\x27);
        self::addVersionField(\$builder);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27title\x27, new NotBlank([
            \x27message\x27 => \x27mautic.core.title.required\x27,
        ]));

        \$metadata->addConstraint(new Callback(
            function (Page \$page, ExecutionContextInterface \$context): void {
                \$type = \$page->getRedirectType();
                if (!is_null(\$type)) {
                    \$validator  = \$context->getValidator();
                    \$violations = \$validator->validate(
                        \$page->getRedirectUrl(),
                        [
                            new Assert\\Url(),
                            new NotBlank([\x27message\x27 => \x27mautic.core.value.required\x27]),
                        ],
                    );

                    foreach (\$violations as \$violation) {
                        \$context->buildViolation(\$violation->getMessage())
                            ->atPath(\x27redirectUrl\x27)
                            ->addViolation();
                    }
                }

                if (\$page->isVariant()) {
                    // Get a summation of weights
                    \$parent   = \$page->getVariantParent();
                    \$children = \$parent ? \$parent->getVariantChildren() : \$page->getVariantChildren();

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

        \$metadata->addConstraint(new EntityEvent());
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27page\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27title\x27,
                    \x27alias\x27,
                    \x27category\x27,
                ]
            )
            ->addProperties(
                [
                    \x27language\x27,
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27hits\x27,
                    \x27uniqueHits\x27,
                    \x27variantHits\x27,
                    \x27revision\x27,
                    \x27metaDescription\x27,
                    \x27redirectType\x27,
                    \x27redirectUrl\x27,
                    \x27isPreferenceCenter\x27,
                    \x27noIndex\x27,
                    \x27variantSettings\x27,
                    \x27variantStartDate\x27,
                    \x27variantParent\x27,
                    \x27variantChildren\x27,
                    \x27translationParent\x27,
                    \x27translationChildren\x27,
                    \x27template\x27,
                    \x27customHtml\x27,
                ]
            )
            ->setMaxDepth(1, \x27variantParent\x27)
            ->setMaxDepth(1, \x27variantChildren\x27)
            ->setMaxDepth(1, \x27translationParent\x27)
            ->setMaxDepth(1, \x27translationChildren\x27)
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27page\x27);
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
     * Set title.
     *
     * @param string \$title
     *
     * @return Page
     */
    public function setTitle(\$title)
    {
        \$this->isChanged(\x27title\x27, \$title);
        \$this->title = \$title;

        return \$this;
    }

    /**
     * Get title.
     *
     * @return string
     */
    public function getTitle()
    {
        return \$this->title;
    }

    /**
     * Set alias.
     *
     * @param string \$alias
     *
     * @return Page
     */
    public function setAlias(\$alias)
    {
        \$this->isChanged(\x27alias\x27, \$alias);
        \$this->alias = \$alias;

        return \$this;
    }

    /**
     * Get alias.
     *
     * @return string
     */
    public function getAlias()
    {
        return \$this->alias;
    }

    /**
     * Set content.
     *
     * @param array<string> \$content
     *
     * @return Page
     */
    public function setContent(\$content)
    {
        \$this->isChanged(\x27content\x27, \$content);
        \$this->content = \$content;

        return \$this;
    }

    /**
     * Get content.
     *
     * @return array<string>
     */
    public function getContent()
    {
        return \$this->content;
    }

    /**
     * Set publishUp.
     *
     * @param \\DateTime \$publishUp
     *
     * @return Page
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
     * @return Page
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
     * Set hits.
     *
     * @param int \$hits
     *
     * @return Page
     */
    public function setHits(\$hits)
    {
        \$this->hits = \$hits;

        return \$this;
    }

    /**
     * Get hits.
     *
     * @param bool \$includeVariants
     *
     * @return int|mixed
     */
    public function getHits(\$includeVariants = false)
    {
        return (\$includeVariants) ? \$this->getAccumulativeVariantCount(\x27getHits\x27) : \$this->hits;
    }

    /**
     * Set revision.
     *
     * @param int \$revision
     *
     * @return Page
     */
    public function setRevision(\$revision)
    {
        \$this->revision = \$revision;

        return \$this;
    }

    /**
     * Get revision.
     *
     * @return int
     */
    public function getRevision()
    {
        return \$this->revision;
    }

    /**
     * Set metaDescription.
     *
     * @param string \$metaDescription
     *
     * @return Page
     */
    public function setMetaDescription(\$metaDescription)
    {
        \$this->isChanged(\x27metaDescription\x27, \$metaDescription);
        \$this->metaDescription = \$metaDescription;

        return \$this;
    }

    /**
     * Get metaDescription.
     *
     * @return string
     */
    public function getMetaDescription()
    {
        return \$this->metaDescription;
    }

    /**
     * Set headScript.
     *
     * @param string \$headScript
     *
     * @return Page
     */
    public function setHeadScript(\$headScript)
    {
        \$this->headScript = \$headScript;

        return \$this;
    }

    /**
     * Get headScript.
     *
     * @return string
     */
    public function getHeadScript()
    {
        return \$this->headScript;
    }

    /**
     * Set footerScript.
     *
     * @param string \$footerScript
     *
     * @return Page
     */
    public function setFooterScript(\$footerScript)
    {
        \$this->footerScript = \$footerScript;

        return \$this;
    }

    /**
     * Get footerScript.
     *
     * @return string
     */
    public function getFooterScript()
    {
        return \$this->footerScript;
    }

    /**
     * @param ?string \$redirectType
     *
     * @return Page
     */
    public function setRedirectType(\$redirectType)
    {
        \$this->isChanged(\x27redirectType\x27, \$redirectType);
        \$this->redirectType = \$redirectType;

        return \$this;
    }

    /**
     * @return ?string
     */
    public function getRedirectType()
    {
        return \$this->redirectType;
    }

    /**
     * Set redirectUrl.
     *
     * @param string \$redirectUrl
     *
     * @return Page
     */
    public function setRedirectUrl(\$redirectUrl)
    {
        \$this->isChanged(\x27redirectUrl\x27, \$redirectUrl);
        \$this->redirectUrl = \$redirectUrl;

        return \$this;
    }

    /**
     * Get redirectUrl.
     *
     * @return string
     */
    public function getRedirectUrl()
    {
        return \$this->redirectUrl;
    }

    /**
     * Set category.
     *
     * @return Page
     */
    public function setCategory(?Category \$category = null)
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;

        return \$this;
    }

    /**
     * Get category.
     *
     * @return Category
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @param bool|null \$isPreferenceCenter
     *
     * @return Page
     */
    public function setIsPreferenceCenter(\$isPreferenceCenter)
    {
        \$sanitizedValue = null === \$isPreferenceCenter ? null : (bool) \$isPreferenceCenter;
        \$this->isChanged(\x27isPreferenceCenter\x27, \$sanitizedValue);
        \$this->isPreferenceCenter = \$sanitizedValue;

        return \$this;
    }

    /**
     * @return bool|null
     */
    public function getIsPreferenceCenter()
    {
        return \$this->isPreferenceCenter;
    }

    /**
     * @param bool|null \$noIndex
     */
    public function setNoIndex(\$noIndex): void
    {
        \$sanitizedValue = null === \$noIndex ? null : (bool) \$noIndex;
        \$this->isChanged(\x27noIndex\x27, \$sanitizedValue);
        \$this->noIndex = \$sanitizedValue;
    }

    /**
     * @return bool|null
     */
    public function getNoIndex()
    {
        return \$this->noIndex;
    }

    /**
     * Set sessionId.
     *
     * @param string \$id
     *
     * @return Page
     */
    public function setSessionId(\$id)
    {
        \$this->sessionId = \$id;

        return \$this;
    }

    /**
     * Get sessionId.
     *
     * @return string
     */
    public function getSessionId()
    {
        return \$this->sessionId;
    }

    /**
     * Set template.
     *
     * @param string \$template
     *
     * @return Page
     */
    public function setTemplate(\$template)
    {
        \$this->isChanged(\x27template\x27, \$template);
        \$this->template = \$template;

        return \$this;
    }

    /**
     * Get template.
     *
     * @return string
     */
    public function getTemplate()
    {
        return \$this->template;
    }

    protected function isChanged(\$prop, \$val)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();

        if (\x27translationParent\x27 == \$prop || \x27variantParent\x27 == \$prop || \x27category\x27 == \$prop) {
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
     * Set uniqueHits.
     *
     * @param int \$uniqueHits
     *
     * @return Page
     */
    public function setUniqueHits(\$uniqueHits)
    {
        \$this->uniqueHits = \$uniqueHits;

        return \$this;
    }

    /**
     * Get uniqueHits.
     *
     * @return int
     */
    public function getUniqueHits(\$includeVariants = false)
    {
        return (\$includeVariants) ? \$this->getAccumulativeVariantCount(\x27getUniqueHits\x27) : \$this->uniqueHits;
    }

    /**
     * @param bool \$includeVariants
     *
     * @return int|mixed
     */
    public function getVariantHits(\$includeVariants = false)
    {
        return (\$includeVariants) ? \$this->getAccumulativeVariantCount(\x27getVariantHits\x27) : \$this->variantHits;
    }

    /**
     * @param mixed \$variantHits
     */
    public function setVariantHits(\$variantHits): void
    {
        \$this->variantHits = \$variantHits;
    }

    /**
     * @return mixed
     */
    public function getCustomHtml()
    {
        return \$this->customHtml;
    }

    /**
     * @param mixed \$customHtml
     */
    public function setCustomHtml(\$customHtml): void
    {
        \$this->customHtml = \$customHtml;
    }

    public function hasDraft(): bool
    {
        return !is_null(\$this->getDraft());
    }

    public function getDraftContent(): ?string
    {
        return \$this->hasDraft() ? \$this->getDraft()->getHtml() : null;
    }

    public function getDraft(): ?PageDraft
    {
        return \$this->draft;
    }

    public function setDraft(?PageDraft \$draft): void
    {
        \$this->draft = \$draft;
    }

    public function getIsClone(): bool
    {
        return \$this->isCloned;
    }

    public function getCloneObjectId(): int
    {
        return \$this->cloneObjectId;
    }

    public function getPublicPreview(): bool
    {
        return \$this->publicPreview;
    }

    public function isPublicPreview(): bool
    {
        return \$this->publicPreview;
    }

    public function setPublicPreview(bool \$publicPreview): self
    {
        \$this->isChanged(\x27publicPreview\x27, \$publicPreview);
        \$this->publicPreview = \$publicPreview;

        return \$this;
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
        return "@bundles/PageBundle/Entity/Page.php";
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
        return new Source("", "@bundles/PageBundle/Entity/Page.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/Page.php");
    }
}
