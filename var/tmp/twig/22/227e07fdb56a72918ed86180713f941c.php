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

/* @bundles/LeadBundle/Entity/LeadField.php */
class __TwigTemplate_509bac00e6ca49f569c5e6f81def05f5 extends Template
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
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\CacheInvalidateInterface;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\LeadBundle\\Field\\DTO\\CustomFieldObject;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\FieldAliasKeyword;
use Mautic\\LeadBundle\\Validator\\LeadFieldMinimumLength;
use Symfony\\Bridge\\Doctrine\\Validator\\Constraints\\UniqueEntity;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27lead:leads:viewown\x27)\"),
        new Post(security: \"is_granted(\x27lead:leads:create\x27)\"),
        new Get(security: \"is_granted(\x27lead:leads:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27lead:leads:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27lead:leads:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27lead:leads:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27leadfield:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27leadfield:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class LeadField extends FormEntity implements CacheInvalidateInterface, UuidInterface
{
    use UuidTrait;

    public const MAX_VARCHAR_LENGTH      = 191;
    public const CACHE_NAMESPACE         = \x27LeadField\x27;
    public const TYPES_SUPPORTING_LENGTH = [
        \x27text\x27,
        \x27select\x27,
        \x27phone\x27,
        \x27url\x27,
        \x27email\x27,
    ];
    public const ENTITY_NAME        = \x27lead_field\x27;

    /**
     * @var int
     */
    #[Groups([\x27leadfield:read\x27])]
    private \$id;

    private bool \$isCloned = false;

    /**
     * @var string
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$label;

    /**
     * @var string
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$alias;

    /**
     * @var string
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$type = \x27text\x27;

    /**
     * @var string|null
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$group = \x27core\x27;

    /**
     * @var string|null
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$defaultValue;

    /**
     * @var bool
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isRequired = false;

    /**
     * @var bool
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isFixed = false;

    /**
     * @var bool
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isVisible = true;

    /**
     * @var bool
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isShortVisible = false;

    /**
     * @var bool
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isListable = true;

    /**
     * @var bool
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isPubliclyUpdatable = false;

    /**
     * @var bool|null
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isUniqueIdentifer = false;

    /**
     * Workaround for incorrectly spelled \$isUniqueIdentifer.
     *
     * @var bool
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$isUniqueIdentifier = false;

    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private ?int \$charLengthLimit = 64;

    /**
     * @var int|null
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$order = 1;

    /**
     * @var string|null
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$object = \x27lead\x27;

    /**
     * @var array
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$properties = [];

    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private bool \$isIndex = false;

    /**
     * The column in lead_fields table was not created yet if this property is true.
     * Entity cannot be published and we cannot work with it until column is created.
     */
    #[Groups([\x27leadfield:read\x27])]
    private bool \$columnIsNotCreated = false;

    /**
     * The column in lead_fields table was not removed yet if this property is true.
     */
    #[Groups([\x27leadfield:read\x27])]
    private bool \$columnIsNotRemoved = false;

    /**
     * This property contains an original value for \$isPublished.
     * \$isPublished is always set on false if \$columnIsNotCreated is true.
     */
    #[Groups([\x27leadfield:read\x27])]
    private bool \$originalIsPublishedValue = false;

    /**
     * @var CustomFieldObject
     */
    private \$customFieldObject;

    public function __clone()
    {
        \$this->id         = null;
        \$this->isCloned   = true;
        \$this->order      =  0;
        \$this->isFixed    = false;

        parent::__clone();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->addLifecycleEvent(\x27identifierWorkaround\x27, \x27postLoad\x27);

        \$builder->setTable(\x27lead_fields\x27)
            ->setCustomRepositoryClass(LeadFieldRepository::class)
            ->addIndex([\x27object\x27, \x27field_order\x27, \x27is_published\x27], \x27idx_object_field_order_is_published\x27);

        \$builder->addId();

        \$builder->addField(\x27label\x27, \x27string\x27);

        \$builder->addField(\x27alias\x27, \x27string\x27);

        \$builder->createField(\x27type\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27group\x27, \x27string\x27)
            ->columnName(\x27field_group\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27defaultValue\x27, \x27string\x27)
            ->columnName(\x27default_value\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27isRequired\x27, \x27boolean\x27)
            ->columnName(\x27is_required\x27)
            ->build();

        \$builder->createField(\x27isFixed\x27, \x27boolean\x27)
            ->columnName(\x27is_fixed\x27)
            ->build();

        \$builder->createField(\x27isVisible\x27, \x27boolean\x27)
            ->columnName(\x27is_visible\x27)
            ->build();

        \$builder->createField(\x27isShortVisible\x27, \x27boolean\x27)
            ->columnName(\x27is_short_visible\x27)
            ->nullable(false)
            ->option(\x27default\x27, false)
            ->build();

        \$builder->createField(\x27isListable\x27, \x27boolean\x27)
            ->columnName(\x27is_listable\x27)
            ->build();

        \$builder->createField(\x27isPubliclyUpdatable\x27, \x27boolean\x27)
            ->columnName(\x27is_publicly_updatable\x27)
            ->build();

        \$builder->addNullableField(\x27isUniqueIdentifer\x27, \x27boolean\x27, \x27is_unique_identifer\x27);

        \$builder->createField(\x27isIndex\x27, \x27boolean\x27)
            ->columnName(\x27is_index\x27)
            ->option(\x27default\x27, false)
            ->nullable(false)
            ->build();

        \$builder->createField(\x27charLengthLimit\x27, \x27integer\x27)
            ->columnName(\x27char_length_limit\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27order\x27, \x27integer\x27)
            ->columnName(\x27field_order\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27object\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27properties\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27columnIsNotCreated\x27, \x27boolean\x27)
            ->columnName(\x27column_is_not_created\x27)
            ->option(\x27default\x27, false)
            ->build();

        \$builder->createField(\x27columnIsNotRemoved\x27, Types::BOOLEAN)
            ->columnName(\x27column_is_not_removed\x27)
            ->option(\x27default\x27, false)
            ->build();

        \$builder->createField(\x27originalIsPublishedValue\x27, \x27boolean\x27)
            ->columnName(\x27original_is_published_value\x27)
            ->option(\x27default\x27, false)
            ->build();

        static::addUuidField(\$builder);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27label\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.lead.field.label.notblank\x27]
        ));

        \$metadata->addPropertyConstraint(\x27label\x27, new Assert\\Length([
            \x27max\x27        => 191,
            \x27maxMessage\x27 => \x27mautic.lead.field.label.maxlength\x27,
        ]));

        \$metadata->addConstraint(new UniqueEntity([
            \x27fields\x27  => [\x27alias\x27],
            \x27message\x27 => \x27mautic.lead.field.alias.unique\x27,
        ]));

        \$metadata->addConstraint(new Assert\\Callback(
            function (LeadField \$field, ExecutionContextInterface \$context): void {
                \$violations = \$context->getValidator()->validate(\$field, [new FieldAliasKeyword()]);

                if (\$violations->count() > 0) {
                    \$context->buildViolation(\$violations->get(0)->getMessage())
                        ->atPath(\x27alias\x27)
                        ->addViolation();
                }
            },
        ));

        \$metadata->addConstraint(new LeadFieldMinimumLength());
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27leadField\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27label\x27,
                    \x27alias\x27,
                    \x27type\x27,
                    \x27group\x27,
                    \x27order\x27,
                    \x27object\x27,
                ]
            )
            ->addProperties(
                [
                    \x27defaultValue\x27,
                    \x27isRequired\x27,
                    \x27isFixed\x27,
                    \x27isListable\x27,
                    \x27isVisible\x27,
                    \x27isVisible\x27,
                    \x27isShortVisible\x27,
                    \x27isUniqueIdentifier\x27,
                    \x27isPubliclyUpdatable\x27,
                    \x27properties\x27,
                    \x27isIndex\x27,
                    \x27charLengthLimit\x27,
                ]
            )
            ->build();
    }

    public function setId(?int \$id = null): void
    {
        \$this->id = \$id;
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

    public function getIsCloned(): bool
    {
        return \$this->isCloned;
    }

    /**
     * Set label.
     *
     * @param string \$label
     *
     * @return LeadField
     */
    public function setLabel(\$label)
    {
        \$this->isChanged(\x27label\x27, \$label);
        \$this->label = \$label;

        return \$this;
    }

    /**
     * Get label.
     *
     * @return string
     */
    public function getLabel()
    {
        return \$this->label;
    }

    /**
     * Proxy function to setLabel().
     *
     * @param string \$label
     *
     * @return LeadField
     */
    public function setName(\$label)
    {
        \$this->isChanged(\x27label\x27, \$label);

        return \$this->setLabel(\$label);
    }

    /**
     * Proxy function for getLabel().
     *
     * @return string
     */
    public function getName()
    {
        return \$this->getLabel();
    }

    /**
     * Set type.
     *
     * @param string \$type
     *
     * @return LeadField
     */
    public function setType(\$type)
    {
        \$this->isChanged(\x27type\x27, \$type);
        \$this->type = \$type;

        return \$this;
    }

    /**
     * Get type.
     *
     * @return string
     */
    public function getType()
    {
        return \$this->type;
    }

    /**
     * Set defaultValue.
     *
     * @param string|array<string> \$defaultValue
     *
     * @return LeadField
     */
    public function setDefaultValue(\$defaultValue)
    {
        \$defaultValue = is_array(\$defaultValue) ? implode(\x27|\x27, \$defaultValue) : \$defaultValue;
        \$this->isChanged(\x27defaultValue\x27, \$defaultValue);
        \$this->defaultValue = \$defaultValue;

        return \$this;
    }

    /**
     * Get defaultValue.
     *
     * @return string
     */
    public function getDefaultValue()
    {
        return \$this->defaultValue;
    }

    /**
     * Set isRequired.
     *
     * @param bool \$isRequired
     *
     * @return LeadField
     */
    public function setIsRequired(\$isRequired)
    {
        \$this->isChanged(\x27isRequired\x27, \$isRequired);
        \$this->isRequired = \$isRequired;

        return \$this;
    }

    /**
     * Get isRequired.
     *
     * @return bool
     */
    public function getIsRequired()
    {
        return \$this->isRequired;
    }

    /**
     * Proxy to getIsRequired().
     *
     * @return bool
     */
    public function isRequired()
    {
        return \$this->getIsRequired();
    }

    /**
     * Set isFixed.
     *
     * @param bool \$isFixed
     *
     * @return LeadField
     */
    public function setIsFixed(\$isFixed)
    {
        \$this->isFixed = \$isFixed;

        return \$this;
    }

    /**
     * Get isFixed.
     *
     * @return bool
     */
    public function getIsFixed()
    {
        return \$this->isFixed;
    }

    /**
     * Proxy to getIsFixed().
     *
     * @return bool
     */
    public function isFixed()
    {
        return \$this->getIsFixed();
    }

    /**
     * @param mixed[] \$properties
     *
     * @return LeadField
     */
    public function setProperties(\$properties)
    {
        \$this->isChanged(\x27properties\x27, \$properties);
        \$this->properties = \$properties;

        return \$this;
    }

    /**
     * @return mixed[]
     */
    public function getProperties()
    {
        return \$this->properties;
    }

    /**
     * Set order.
     *
     * @param int \$order
     *
     * @return LeadField
     */
    public function setOrder(\$order)
    {
        \$this->isChanged(\x27order\x27, \$order);
        \$this->order = \$order;

        return \$this;
    }

    /**
     * Get object.
     *
     * @return string
     */
    public function getObject()
    {
        return \$this->object;
    }

    public function setCharLengthLimit(?int \$charLengthLimit): LeadField
    {
        \$this->isChanged(\x27charLengthLimit\x27, \$charLengthLimit);
        \$this->charLengthLimit = \$charLengthLimit;

        return \$this;
    }

    public function getCharLengthLimit(): ?int
    {
        return \$this->charLengthLimit;
    }

    public function getCustomFieldObject(): string
    {
        if (!\$this->customFieldObject) {
            \$this->customFieldObject = new CustomFieldObject(\$this);
        }

        return \$this->customFieldObject->getObject();
    }

    /**
     * Set object.
     *
     * @param string \$object
     *
     * @return LeadField
     */
    public function setObject(\$object)
    {
        \$this->isChanged(\x27object\x27, \$object);
        \$this->object = \$object;

        return \$this;
    }

    /**
     * Get order.
     *
     * @return int
     */
    public function getOrder()
    {
        return \$this->order;
    }

    /**
     * Set isVisible.
     *
     * @param bool \$isVisible
     *
     * @return LeadField
     */
    public function setIsVisible(\$isVisible)
    {
        \$this->isChanged(\x27isVisible\x27, \$isVisible);
        \$this->isVisible = \$isVisible;

        return \$this;
    }

    /**
     * Get isVisible.
     *
     * @return bool
     */
    public function getIsVisible()
    {
        return \$this->isVisible;
    }

    /**
     * Proxy to getIsVisible().
     *
     * @return bool
     */
    public function isVisible()
    {
        return \$this->getIsVisible();
    }

    public function setIsShortVisible(?bool \$isShortVisible): self
    {
        \$isShortVisible ??= false;
        \$this->isChanged(\x27isShortVisible\x27, \$isShortVisible);
        \$this->isShortVisible = \$isShortVisible;

        return \$this;
    }

    /**
     * Get isShortVisible.
     *
     * @return bool
     */
    public function getIsShortVisible()
    {
        return \$this->isShortVisible;
    }

    /**
     * Proxy to getIsShortVisible().
     *
     * @return bool
     */
    public function isShortVisible()
    {
        return \$this->getIsShortVisible();
    }

    /**
     * Get the unique identifer state of the field.
     *
     * @return bool
     */
    public function getIsUniqueIdentifer()
    {
        return \$this->isUniqueIdentifer;
    }

    /**
     * Set the unique identifer state of the field.
     *
     * @param mixed \$isUniqueIdentifer
     *
     * @return LeadField
     */
    public function setIsUniqueIdentifer(\$isUniqueIdentifer)
    {
        if (\$isUniqueIdentifer) {
            \$this->isIndex = true;
        }

        \$this->isUniqueIdentifer = \$this->isUniqueIdentifier = \$isUniqueIdentifer;

        return \$this;
    }

    /**
     * Wrapper for incorrectly spelled setIsUniqueIdentifer.
     *
     * @return bool
     */
    public function getIsUniqueIdentifier()
    {
        return \$this->getIsUniqueIdentifer();
    }

    /**
     * Wrapper for incorrectly spelled setIsUniqueIdentifer.
     *
     * @param mixed \$isUniqueIdentifier
     *
     * @return LeadField
     */
    public function setIsUniqueIdentifier(\$isUniqueIdentifier)
    {
        return \$this->setIsUniqueIdentifer(\$isUniqueIdentifier);
    }

    /**
     * Set alias.
     *
     * @param string \$alias
     *
     * @return LeadField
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
     * Set isListable.
     *
     * @param bool \$isListable
     *
     * @return LeadField
     */
    public function setIsListable(\$isListable)
    {
        \$this->isChanged(\x27isListable\x27, \$isListable);
        \$this->isListable = \$isListable;

        return \$this;
    }

    /**
     * Get isListable.
     *
     * @return bool
     */
    public function getIsListable()
    {
        return \$this->isListable;
    }

    /**
     * Proxy to getIsListable().
     *
     * @return bool
     */
    public function isListable()
    {
        return \$this->getIsListable();
    }

    /**
     * @return mixed
     */
    public function getGroup()
    {
        return \$this->group;
    }

    /**
     * @param mixed \$group
     */
    public function setGroup(\$group): void
    {
        \$this->group = \$group;
    }

    /**
     * @return mixed
     */
    public function getIsPubliclyUpdatable()
    {
        return \$this->isPubliclyUpdatable;
    }

    /**
     * @param mixed \$isPubliclyUpdatable
     */
    public function setIsPubliclyUpdatable(\$isPubliclyUpdatable): void
    {
        \$this->isPubliclyUpdatable = (bool) \$isPubliclyUpdatable;
    }

    /**
     * Workaround for mispelled isUniqueIdentifer.
     */
    public function identifierWorkaround(): void
    {
        \$this->isUniqueIdentifier = \$this->isUniqueIdentifer;
    }

    public function isNew(): bool
    {
        return \$this->getId() ? false : true;
    }

    public function getColumnIsNotCreated(): bool
    {
        return \$this->columnIsNotCreated;
    }

    public function getColumnIsNotRemoved(): bool
    {
        return \$this->columnIsNotRemoved;
    }

    public function setColumnIsNotCreated(): void
    {
        \$this->columnIsNotCreated       = true;
        \$this->originalIsPublishedValue = \$this->getIsPublished();
        \$this->setIsPublished(false);
    }

    public function setColumnIsNotRemoved(): void
    {
        \$this->columnIsNotRemoved = true;
        \$this->setIsPublished(false);
    }

    public function setColumnWasCreated(): void
    {
        \$this->columnIsNotCreated = false;
        \$this->setIsPublished(\$this->getOriginalIsPublishedValue());
    }

    public function disablePublishChange(): bool
    {
        return \x27email\x27 === \$this->getAlias() || \$this->getColumnIsNotCreated() || \$this->getColumnIsNotRemoved();
    }

    public function getOriginalIsPublishedValue(): bool
    {
        return (bool) \$this->originalIsPublishedValue;
    }

    public function getCacheNamespacesToDelete(): array
    {
        return [self::CACHE_NAMESPACE];
    }

    public function isIsIndex(): bool
    {
        return \$this->isIndex;
    }

    public function setIsIndex(?bool \$indexable): void
    {
        \$this->isIndex = \$indexable ?? false;
    }

    public function supportsLength(): bool
    {
        return in_array(\$this->type, self::TYPES_SUPPORTING_LENGTH);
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
        return "@bundles/LeadBundle/Entity/LeadField.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadField.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadField.php");
    }
}
