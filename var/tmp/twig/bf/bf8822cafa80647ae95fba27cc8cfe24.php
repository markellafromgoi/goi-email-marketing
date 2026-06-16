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

/* @bundles/DynamicContentBundle/Entity/DynamicContent.php */
class __TwigTemplate_e4e05e3a7ee92d007361721e7481492a extends Template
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

namespace Mautic\\DynamicContentBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Events;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FiltersEntityTrait;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\TranslationEntityInterface;
use Mautic\\CoreBundle\\Entity\\TranslationEntityTrait;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Entity\\VariantEntityInterface;
use Mautic\\CoreBundle\\Entity\\VariantEntityTrait;
use Mautic\\DynamicContentBundle\\DynamicContent\\TypeList;
use Mautic\\DynamicContentBundle\\Validator\\Constraints\\NoNesting;
use Mautic\\DynamicContentBundle\\Validator\\Constraints\\SlotNameType;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\Choice;
use Symfony\\Component\\Validator\\Constraints\\Count;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27dynamiccontent:dynamiccontents:viewown\x27)\"),
        new Post(security: \"is_granted(\x27dynamiccontent:dynamiccontents:create\x27)\"),
        new Get(security: \"is_granted(\x27dynamiccontent:dynamiccontents:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27dynamiccontent:dynamiccontents:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27dynamiccontent:dynamiccontents:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27dynamiccontent:dynamiccontents:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27dynamicContent:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27, \x27translationChildren\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27dynamicContent:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
/**
 * @use TranslationEntityTrait<DynamicContent>
 * @use VariantEntityTrait<DynamicContent>
 */
class DynamicContent extends FormEntity implements VariantEntityInterface, TranslationEntityInterface, UuidInterface
{
    use TranslationEntityTrait;
    use VariantEntityTrait;
    use FiltersEntityTrait;
    use UuidTrait;
    use ProjectTrait;

    public const ENTITY_NAME = \x27dynamic_content\x27;

    /**
     * @var int
     */
    #[Groups([\x27dynamicContent:read\x27])]
    private \$id;

    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private ?string \$name = null;

    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private string \$type = TypeList::HTML;

    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private ?string \$description = null;

    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private ?Category \$category = null;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$publishDown;

    /**
     * @var string|null
     */
    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$content;

    /**
     * @var array|null
     */
    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$utmTags = [];

    /**
     * @var int
     */
    #[Groups([\x27dynamicContent:read\x27])]
    private \$sentCount = 0;

    /**
     * @var ArrayCollection<Stat>
     */
    #[Groups([\x27dynamicContent:read\x27])]
    private \$stats;

    /**
     * @var bool
     */
    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$isCampaignBased = true;

    /**
     * @var string|null
     */
    #[Groups([\x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$slotName;

    public function __construct()
    {
        \$this->stats               = new ArrayCollection();
        \$this->translationChildren = new ArrayCollection();
        \$this->variantChildren     = new ArrayCollection();
        \$this->initializeProjects();
    }

    public function __clone()
    {
        \$this->id                  = null;
        \$this->sentCount           = 0;
        \$this->stats               = new ArrayCollection();
        \$this->translationChildren = new ArrayCollection();
        \$this->variantChildren     = new ArrayCollection();

        parent::__clone();
    }

    public function clearStats(): void
    {
        \$this->stats = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27dynamic_content\x27)
            ->addIndex([\x27is_campaign_based\x27], \x27is_campaign_based_index\x27)
            ->addIndex([\x27slot_name\x27], \x27slot_name_index\x27)
            ->setCustomRepositoryClass(DynamicContentRepository::class)
            ->addLifecycleEvent(\x27cleanSlotName\x27, Events::prePersist)
            ->addLifecycleEvent(\x27cleanSlotName\x27, Events::preUpdate);

        \$builder->addIdColumns();

        \$builder->addCategory();

        \$builder->addField(
            \x27type\x27,
            Types::STRING,
            [
                \x27length\x27  => 10,
                \x27default\x27 => TypeList::HTML,
            ]
        );

        \$builder->addPublishDates();

        \$builder->createField(\x27sentCount\x27, \x27integer\x27)
            ->columnName(\x27sent_count\x27)
            ->build();

        \$builder->createField(\x27content\x27, \x27text\x27)
            ->columnName(\x27content\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27utmTags\x27, Types::JSON)
            ->columnName(\x27utm_tags\x27)
            ->nullable()
            ->build();

        \$builder->createOneToMany(\x27stats\x27, \x27Stat\x27)
            ->setIndexBy(\x27id\x27)
            ->mappedBy(\x27dynamicContent\x27)
            ->cascadePersist()
            ->fetchExtraLazy()
            ->build();

        self::addTranslationMetadata(\$builder, self::class);
        self::addVariantMetadata(\$builder, self::class);
        self::addFiltersMetadata(\$builder);

        \$builder->createField(\x27isCampaignBased\x27, \x27boolean\x27)
                ->columnName(\x27is_campaign_based\x27)
                ->option(\x27default\x27, 1)
                ->build();

        \$builder->createField(\x27slotName\x27, \x27string\x27)
                ->columnName(\x27slot_name\x27)
                ->nullable()
                ->build();

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27dynamic_content_projects_xref\x27, \x27dynamic_content_id\x27);
    }

    /**
     * @throws \\Symfony\\Component\\Validator\\Exception\\ConstraintDefinitionException
     * @throws \\Symfony\\Component\\Validator\\Exception\\InvalidOptionsException
     * @throws \\Symfony\\Component\\Validator\\Exception\\MissingOptionsException
     */
    public static function loadValidatorMetaData(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new NotBlank([\x27message\x27 => \x27mautic.core.name.required\x27]));
        \$metadata->addPropertyConstraint(\x27content\x27, new NoNesting());

        \$metadata->addPropertyConstraint(\x27type\x27, new NotBlank([\x27message\x27 => \x27mautic.core.type.required\x27]));
        \$metadata->addPropertyConstraint(\x27type\x27, new Choice([\x27choices\x27 => (new TypeList())->getChoices()]));

        \$metadata->addConstraint(new SlotNameType());

        \$metadata->addConstraint(new Callback(
            function (self \$dwc, ExecutionContextInterface \$context): void {
                if (!\$dwc->getIsCampaignBased()) {
                    \$validator  = \$context->getValidator();
                    \$violations = \$validator->validate(
                        \$dwc->getSlotName(),
                        [
                            new NotBlank(
                                [
                                    \x27message\x27 => \x27mautic.dynamicContent.slot_name.notblank\x27,
                                ]
                            ),
                        ]
                    );
                    foreach (\$violations as \$violation) {
                        \$context->buildViolation(\$violation->getMessage())
                                ->atPath(\x27slotName\x27)
                                ->addViolation();
                    }
                    \$violations = \$validator->validate(
                        \$dwc->getFilters(),
                        [
                            new Count(
                                [
                                    \x27minMessage\x27 => \x27mautic.dynamicContent.filter.options.empty\x27,
                                    \x27min\x27        => 1,
                                ]
                            ),
                        ]
                    );
                    foreach (\$violations as \$violation) {
                        \$context->buildViolation(\$violation->getMessage())
                                ->atPath(\x27filters\x27)
                                ->addViolation();
                    }
                }
            },
        ));
    }

    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27dwc\x27)
            ->addListProperties([
                \x27id\x27,
                \x27name\x27,
                \x27category\x27,
                \x27type\x27,
            ])
            ->addProperties([
                \x27publishUp\x27,
                \x27publishDown\x27,
                \x27sentCount\x27,
                \x27variantParent\x27,
                \x27variantChildren\x27,
                \x27content\x27,
                \x27utmTags\x27,
                \x27filters\x27,
                \x27isCampaignBased\x27,
                \x27slotName\x27,
            ])
            ->setMaxDepth(1, \x27variantParent\x27)
            ->setMaxDepth(1, \x27variantChildren\x27)
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27dwc\x27);
    }

    protected function isChanged(\$prop, \$val)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();

        if (\x27variantParent\x27 == \$prop || \x27translationParent\x27 == \$prop || \x27category\x27 == \$prop) {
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
     * @return int|null
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return string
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
     *
     * @return \$this
     */
    public function setDescription(\$description)
    {
        \$this->description = \$description;

        return \$this;
    }

    public function setType(string \$type): void
    {
        \$type = strtolower(\$type);
        \$this->isChanged(\x27type\x27, \$type);
        \$this->type = \$type;
    }

    public function getType(): string
    {
        return \$this->type;
    }

    /**
     * @return Category
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @param Category \$category
     *
     * @return \$this
     */
    public function setCategory(\$category)
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;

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
     * @param \\DateTime \$publishUp
     *
     * @return \$this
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
    public function getPublishDown()
    {
        return \$this->publishDown;
    }

    /**
     * @param \\DateTime \$publishDown
     *
     * @return \$this
     */
    public function setPublishDown(\$publishDown)
    {
        \$this->isChanged(\x27publishDown\x27, \$publishDown);
        \$this->publishDown = \$publishDown;

        return \$this;
    }

    /**
     * @return string
     */
    public function getContent()
    {
        return \$this->content;
    }

    /**
     * @param string \$content
     *
     * @return \$this
     */
    public function setContent(\$content)
    {
        \$this->isChanged(\x27content\x27, \$content);
        \$this->content = \$content;

        return \$this;
    }

    /**
     * @param bool \$includeVariants
     *
     * @return mixed
     */
    public function getSentCount(\$includeVariants = false)
    {
        return \$includeVariants ? \$this->getAccumulativeTranslationCount(\x27getSentCount\x27) : \$this->sentCount;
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
     * @return ArrayCollection
     */
    public function getStats()
    {
        return \$this->stats;
    }

    /**
     * @return bool
     */
    public function getIsCampaignBased()
    {
        return \$this->isCampaignBased;
    }

    /**
     * @param bool \$isCampaignBased
     *
     * @return \$this
     */
    public function setIsCampaignBased(\$isCampaignBased)
    {
        \$this->isChanged(\x27isCampaignBased\x27, \$isCampaignBased);
        \$this->isCampaignBased = \$isCampaignBased;

        return \$this;
    }

    /**
     * @return string
     */
    public function getSlotName()
    {
        return \$this->slotName;
    }

    /**
     * @param string \$slotName
     *
     * @return \$this
     */
    public function setSlotName(\$slotName)
    {
        \$this->isChanged(\x27slotName\x27, \$slotName);
        \$this->slotName = \$slotName;

        return \$this;
    }

    /**
     * Lifecycle callback to clear the slot name if is_campaign is true.
     */
    public function cleanSlotName(): void
    {
        if (\$this->getIsCampaignBased()) {
            \$this->setSlotName(\x27\x27);
        }
    }

    /**
     * @return DynamicContent
     */
    public function setUtmTags(array \$utmTags)
    {
        \$this->isChanged(\x27utmTags\x27, \$utmTags);
        \$this->utmTags = \$utmTags;

        return \$this;
    }

    /**
     * @return array
     */
    public function getUtmTags()
    {
        return \$this->utmTags;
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
        return "@bundles/DynamicContentBundle/Entity/DynamicContent.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Entity/DynamicContent.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Entity/DynamicContent.php");
    }
}
