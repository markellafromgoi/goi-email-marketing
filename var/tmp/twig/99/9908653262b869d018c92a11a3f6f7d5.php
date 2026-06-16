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

/* @bundles/FormBundle/Entity/Field.php */
class __TwigTemplate_2d73eb638975fd1b062c5bcabf9c89e2 extends Template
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

namespace Mautic\\FormBundle\\Entity;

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
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\FormBundle\\ProgressiveProfiling\\DisplayManager;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27form:forms:viewown\x27)\"),
        new Post(security: \"is_granted(\x27form:forms:create\x27)\"),
        new Get(security: \"is_granted(\x27form:forms:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27form:forms:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27form:forms:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27form:forms:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27field:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27field:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Field implements UuidInterface
{
    use UuidTrait;

    public const TABLE_NAME  = \x27form_fields\x27;
    public const ENTITY_NAME = \x27form_field\x27;

    /**
     * @var int
     */
    #[Groups([\x27field:read\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$label;

    /**
     * @var bool|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$showLabel = true;

    /**
     * @var string
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$alias;

    /**
     * @var string
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$type;

    /**
     * @var bool
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$isCustom = false;

    /**
     * @var array
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$customParameters = [];

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$defaultValue;

    /**
     * @var bool
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$isRequired = false;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$validationMessage;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$helpMessage;

    /**
     * @var int|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$order = 0;

    /**
     * @var array
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$properties = [];

    /**
     * @var array
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$validation = [];

    /**
     * @var array<string,mixed>|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$conditions = [];

    /**
     * @var Form|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$form;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$labelAttributes;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$inputAttributes;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$containerAttributes;

    /**
     * @var string|null
     *
     * @deprecated, to be removed in Mautic 4. Use mappedObject and mappedField instead.
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$leadField;

    /**
     * @var bool|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$saveResult = true;

    /**
     * @var bool|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$isAutoFill = false;

    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private bool \$isReadOnly = false;

    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private string \$fieldWidth = \x27100%\x27;

    /**
     * @var array
     */
    private \$changes;

    private \$sessionId;

    /**
     * @var bool|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$showWhenValueExists;

    /**
     * @var int|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$showAfterXSubmissions;

    /**
     * @var bool|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$alwaysDisplay;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$parent;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$mappedObject;

    /**
     * @var string|null
     */
    #[Groups([\x27field:read\x27, \x27field:write\x27, \x27form:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$mappedField;

    public ?int \$deletedId = null;

    public function __clone()
    {
        \$this->id   = null;
        \$this->form = null;
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(FieldRepository::class)
            ->addIndex([\x27type\x27], \x27form_field_type_search\x27);

        \$builder->addId();
        \$builder->addField(\x27label\x27, Types::TEXT);
        \$builder->addNullableField(\x27showLabel\x27, Types::BOOLEAN, \x27show_label\x27);
        \$builder->addField(\x27alias\x27, Types::STRING);
        \$builder->addField(\x27type\x27, Types::STRING);
        \$builder->addNamedField(\x27isCustom\x27, Types::BOOLEAN, \x27is_custom\x27);
        \$builder->addNullableField(\x27customParameters\x27, Types::ARRAY, \x27custom_parameters\x27);
        \$builder->addNullableField(\x27defaultValue\x27, Types::TEXT, \x27default_value\x27);
        \$builder->addNamedField(\x27isRequired\x27, Types::BOOLEAN, \x27is_required\x27);
        \$builder->addNullableField(\x27validationMessage\x27, Types::TEXT, \x27validation_message\x27);
        \$builder->addNullableField(\x27helpMessage\x27, Types::TEXT, \x27help_message\x27);
        \$builder->addNullableField(\x27order\x27, Types::INTEGER, \x27field_order\x27);
        \$builder->addNullableField(\x27properties\x27, Types::ARRAY);
        \$builder->addNullableField(\x27validation\x27, Types::JSON);

        \$builder->addNullableField(\x27parent\x27, \x27string\x27, \x27parent_id\x27);
        \$builder->addNullableField(\x27conditions\x27, \x27json\x27);

        \$builder->createManyToOne(\x27form\x27, \x27Form\x27)
            ->inversedBy(\x27fields\x27)
            ->addJoinColumn(\x27form_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->isOwnershipParent()
            ->build();

        \$builder->addNullableField(\x27labelAttributes\x27, Types::STRING, \x27label_attr\x27);
        \$builder->addNullableField(\x27inputAttributes\x27, Types::STRING, \x27input_attr\x27);
        \$builder->addNullableField(\x27containerAttributes\x27, Types::STRING, \x27container_attr\x27);
        \$builder->addNullableField(\x27leadField\x27, Types::STRING, \x27lead_field\x27);
        \$builder->addNullableField(\x27saveResult\x27, Types::BOOLEAN, \x27save_result\x27);
        \$builder->addNullableField(\x27isAutoFill\x27, Types::BOOLEAN, \x27is_auto_fill\x27);

        \$builder->createField(\x27isReadOnly\x27, Types::BOOLEAN)
            ->columnName(\x27is_read_only\x27)
            ->option(\x27default\x27, false)
            ->build();

        \$builder->addNullableField(\x27showWhenValueExists\x27, Types::BOOLEAN, \x27show_when_value_exists\x27);
        \$builder->addNullableField(\x27showAfterXSubmissions\x27, Types::INTEGER, \x27show_after_x_submissions\x27);
        \$builder->addNullableField(\x27alwaysDisplay\x27, Types::BOOLEAN, \x27always_display\x27);
        \$builder->addNullableField(\x27mappedObject\x27, Types::STRING, \x27mapped_object\x27);
        \$builder->addNullableField(\x27mappedField\x27, Types::STRING, \x27mapped_field\x27);
        \$builder->createField(\x27fieldWidth\x27, Types::STRING)
            ->columnName(\x27field_width\x27)
            ->length(50)
            ->option(\x27default\x27, \x27100%\x27)
            ->build();
        static::addUuidField(\$builder);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27form\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27label\x27,
                    \x27showLabel\x27,
                    \x27alias\x27,
                    \x27type\x27,
                    \x27defaultValue\x27,
                    \x27isRequired\x27,
                    \x27validationMessage\x27,
                    \x27helpMessage\x27,
                    \x27order\x27,
                    \x27properties\x27,
                    \x27validation\x27,
                    \x27parent\x27,
                    \x27conditions\x27,
                    \x27labelAttributes\x27,
                    \x27inputAttributes\x27,
                    \x27containerAttributes\x27,
                    \x27leadField\x27, // @deprecated, to be removed in Mautic 4. Use mappedObject and mappedField instead.
                    \x27saveResult\x27,
                    \x27isAutoFill\x27,
                    \x27isReadOnly\x27,
                    \x27mappedObject\x27,
                    \x27mappedField\x27,
                    \x27fieldWidth\x27,
                ]
            )
            ->build();
    }

    /**
     * @param string \$prop
     * @param mixed  \$val
     */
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
     * @param string \$label
     *
     * @return Field
     */
    public function setLabel(\$label)
    {
        \$this->isChanged(\x27label\x27, \$label);
        \$this->label = \$label;

        return \$this;
    }

    /**
     * @return string
     */
    public function getLabel()
    {
        return \$this->label;
    }

    /**
     * @param string \$alias
     *
     * @return Field
     */
    public function setAlias(\$alias)
    {
        \$this->isChanged(\x27alias\x27, \$alias);
        \$this->alias = \$alias;

        return \$this;
    }

    /**
     * @return string
     */
    public function getAlias()
    {
        return \$this->alias;
    }

    /**
     * @param string \$type
     *
     * @return Field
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

    /**
     * @param string \$defaultValue
     *
     * @return Field
     */
    public function setDefaultValue(\$defaultValue)
    {
        \$this->isChanged(\x27defaultValue\x27, \$defaultValue);
        \$this->defaultValue = \$defaultValue;

        return \$this;
    }

    /**
     * @return string
     */
    public function getDefaultValue()
    {
        return \$this->defaultValue;
    }

    /**
     * @param bool \$isRequired
     *
     * @return Field
     */
    public function setIsRequired(\$isRequired)
    {
        \$this->isChanged(\x27isRequired\x27, \$isRequired);
        \$this->isRequired = \$isRequired;

        return \$this;
    }

    /**
     * @return bool
     */
    public function getIsRequired()
    {
        return \$this->isRequired;
    }

    /**
     * Proxy function to getIsRequired.
     *
     * @return bool
     */
    public function isRequired()
    {
        return \$this->getIsRequired();
    }

    /**
     * @param int \$order
     *
     * @return Field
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
     * @return Field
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
     * @param array \$validation
     *
     * @return Field
     */
    public function setValidation(\$validation)
    {
        \$this->isChanged(\x27validation\x27, \$validation);
        \$this->validation = \$validation;

        return \$this;
    }

    /**
     * @return array
     */
    public function getValidation()
    {
        return \$this->validation;
    }

    /**
     * @param string \$validationMessage
     *
     * @return Field
     */
    public function setValidationMessage(\$validationMessage)
    {
        \$this->isChanged(\x27validationMessage\x27, \$validationMessage);
        \$this->validationMessage = \$validationMessage;

        return \$this;
    }

    /**
     * @return string
     */
    public function getValidationMessage()
    {
        return \$this->validationMessage;
    }

    /**
     * @return Field
     */
    public function setForm(Form \$form)
    {
        \$this->form = \$form;

        return \$this;
    }

    /**
     * @return Form|null
     */
    public function getForm()
    {
        return \$this->form;
    }

    /**
     * @param string \$labelAttributes
     *
     * @return Field
     */
    public function setLabelAttributes(\$labelAttributes)
    {
        \$this->isChanged(\x27labelAttributes\x27, \$labelAttributes);
        \$this->labelAttributes = \$labelAttributes;

        return \$this;
    }

    /**
     * @return string
     */
    public function getLabelAttributes()
    {
        return \$this->labelAttributes;
    }

    /**
     * @param string \$inputAttributes
     *
     * @return Field
     */
    public function setInputAttributes(\$inputAttributes)
    {
        \$this->isChanged(\x27inputAttributes\x27, \$inputAttributes);
        \$this->inputAttributes = \$inputAttributes;

        return \$this;
    }

    /**
     * @return string
     */
    public function getInputAttributes()
    {
        return \$this->inputAttributes;
    }

    /**
     * @return mixed
     */
    public function getContainerAttributes()
    {
        return \$this->containerAttributes;
    }

    /**
     * @return \$this
     */
    public function setContainerAttributes(\$containerAttributes)
    {
        \$this->containerAttributes = \$containerAttributes;

        return \$this;
    }

    /**
     * @return array<string,mixed>
     */
    public function convertToArray(): array
    {
        return get_object_vars(\$this);
    }

    /**
     * @param bool \$showLabel
     *
     * @return Field
     */
    public function setShowLabel(\$showLabel)
    {
        \$this->isChanged(\x27showLabel\x27, \$showLabel);
        \$this->showLabel = \$showLabel;

        return \$this;
    }

    /**
     * @return bool
     */
    public function getShowLabel()
    {
        return \$this->showLabel;
    }

    /**
     * Proxy function to getShowLabel().
     *
     * @return bool
     */
    public function showLabel()
    {
        return \$this->getShowLabel();
    }

    /**
     * @param string \$helpMessage
     *
     * @return Field
     */
    public function setHelpMessage(\$helpMessage)
    {
        \$this->isChanged(\x27helpMessage\x27, \$helpMessage);
        \$this->helpMessage = \$helpMessage;

        return \$this;
    }

    /**
     * @return string
     */
    public function getHelpMessage()
    {
        return \$this->helpMessage;
    }

    /**
     * @param bool \$isCustom
     *
     * @return Field
     */
    public function setIsCustom(\$isCustom)
    {
        \$this->isCustom = \$isCustom;

        return \$this;
    }

    /**
     * @return bool
     */
    public function getIsCustom()
    {
        return \$this->isCustom;
    }

    /**
     * Proxy function to getIsCustom().
     *
     * @return bool
     */
    public function isCustom()
    {
        return \$this->getIsCustom();
    }

    /**
     * @param array \$customParameters
     *
     * @return Field
     */
    public function setCustomParameters(\$customParameters)
    {
        \$this->customParameters = \$customParameters;

        return \$this;
    }

    /**
     * @return array
     */
    public function getCustomParameters()
    {
        return \$this->customParameters;
    }

    /**
     * @return mixed
     */
    public function getSessionId()
    {
        return \$this->sessionId;
    }

    /**
     * @param mixed \$sessionId
     */
    public function setSessionId(\$sessionId): void
    {
        \$this->sessionId = \$sessionId;
    }

    /**
     * @deprecated, to be removed in Mautic 4. Use mappedObject and mappedField instead.
     *
     * @return mixed
     */
    public function getLeadField()
    {
        return \$this->leadField;
    }

    /**
     * @deprecated, to be removed in Mautic 4. Use mappedObject and mappedField instead.
     *
     * @param mixed \$leadField
     */
    public function setLeadField(\$leadField): void
    {
        \$this->leadField = \$leadField;
    }

    /**
     * @return mixed
     */
    public function getSaveResult()
    {
        return \$this->saveResult;
    }

    /**
     * @param mixed \$saveResult
     */
    public function setSaveResult(\$saveResult): void
    {
        \$this->saveResult = \$saveResult;
    }

    /**
     * @return bool
     */
    public function getIsAutoFill()
    {
        return \$this->isAutoFill;
    }

    /**
     * @param mixed \$isAutoFill
     */
    public function setIsAutoFill(\$isAutoFill): void
    {
        \$this->isAutoFill = \$isAutoFill;
    }

    /**
     * @return bool
     */
    public function getShowWhenValueExists()
    {
        return \$this->showWhenValueExists;
    }

    /**
     * @param bool \$showWhenValueExists
     */
    public function setShowWhenValueExists(\$showWhenValueExists): void
    {
        \$this->showWhenValueExists = \$showWhenValueExists;
    }

    /**
     * @return int
     */
    public function getShowAfterXSubmissions()
    {
        return \$this->showAfterXSubmissions;
    }

    /**
     * @param int \$showAfterXSubmissions
     */
    public function setShowAfterXSubmissions(\$showAfterXSubmissions): void
    {
        \$this->showAfterXSubmissions = \$showAfterXSubmissions;
    }

    /**
     * Decide if the field should be displayed based on thr progressive profiling conditions.
     *
     * @param array|null \$submissions
     */
    public function showForContact(\$submissions = null, ?Lead \$lead = null, ?Form \$form = null, ?DisplayManager \$displayManager = null): bool
    {
        // Always show in the kiosk mode
        if (null !== \$form && true === \$form->getInKioskMode()) {
            return true;
        }

        // Hide the field if there is the submission count limit and hide it until the limit is overcame
        if (!\$this->alwaysDisplay && \$this->showAfterXSubmissions > 0 && null !== \$submissions && \$this->showAfterXSubmissions > count(\$submissions)) {
            return false;
        }

        if (!\$this->alwaysDisplay && false === \$this->showWhenValueExists) {
            // Hide the field if there is the value condition and if we already know the value for this field
            if (\$submissions) {
                foreach (\$submissions as \$submission) {
                    if (!empty(\$submission[\$this->alias]) && !\$this->isAutoFill) {
                        return false;
                    }
                }
            }

            // Hide the field if the value is already known from the lead profile
            if (null !== \$lead
                && \$this->mappedField
                && \x27contact\x27 === \$this->mappedObject
                && !empty(\$lead->getFieldValue(\$this->mappedField))
                && !\$this->isAutoFill
            ) {
                return false;
            }
        }

        if (\$displayManager && \$displayManager->useProgressiveProfilingLimit()) {
            if (!\$displayManager->showForField(\$this)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Was field displayed.
     *
     * @param mixed[] \$data
     */
    public function showForConditionalField(array \$data): bool
    {
        if (!\$parentField = \$this->findParentFieldInForm()) {
            return true;
        }

        if (!isset(\$data[\$parentField->getAlias() ?? \x27\x27])) {
            return false;
        }

        \$sendValues = \$data[\$parentField->getAlias() ?? \x27\x27];
        if (!is_array(\$sendValues)) {
            \$sendValues = [\$sendValues];
        }

        foreach (\$sendValues as \$value) {
            // any value
            if (\x27\x27 !== \$value && !empty(\$this->conditions[\x27any\x27])) {
                return true;
            }

            if (\x27notIn\x27 === \$this->conditions[\x27expr\x27]) {
                // value not matched
                if (\x27\x27 !== \$value && !in_array(InputHelper::clean(\$value), \$this->conditions[\x27values\x27])) {
                    return true;
                }
            } elseif (in_array(InputHelper::clean(\$value), \$this->conditions[\x27values\x27])) {
                return true;
            }
        }

        return false;
    }

    public function isCaptchaType(): bool
    {
        return \x27captcha\x27 === \$this->type;
    }

    public function isFileType(): bool
    {
        return \x27file\x27 === \$this->type;
    }

    public function hasChoices(): bool
    {
        \$properties = \$this->getProperties();

        return \x27checkboxgrp\x27 === \$this->getType()
            || (key_exists(\x27multiple\x27, \$properties) && 1 === \$properties[\x27multiple\x27]);
    }

    /**
     * @return bool
     */
    public function isAlwaysDisplay()
    {
        return \$this->alwaysDisplay;
    }

    /**
     * @param bool \$alwaysDisplay
     */
    public function setAlwaysDisplay(\$alwaysDisplay): void
    {
        \$this->alwaysDisplay = \$alwaysDisplay;
    }

    /**
     * @return array<string, mixed>
     */
    public function getConditions()
    {
        return \$this->conditions;
    }

    /**
     * @param array<string, mixed> \$conditions
     *
     * @return Field
     */
    public function setConditions(\$conditions)
    {
        \$this->isChanged(\x27conditions\x27, \$conditions);
        \$this->conditions = \$conditions;

        return \$this;
    }

    /**
     * @param string \$parent
     *
     * @return Field
     */
    public function setParent(\$parent)
    {
        \$this->isChanged(\x27parent\x27, \$parent);
        \$this->parent = \$parent;

        return \$this;
    }

    /**
     * @return string
     */
    public function getParent()
    {
        return \$this->parent;
    }

    private function findParentFieldInForm(): ?Field
    {
        if (!\$this->parent) {
            return null;
        }

        \$fields = \$this->getForm()->getFields();
        foreach (\$fields as \$field) {
            if (intval(\$field->getId()) === intval(\$this->parent)) {
                return \$field;
            }
        }

        return null;
    }

    public function getMappedObject(): ?string
    {
        return \$this->mappedObject;
    }

    public function setMappedObject(?string \$mappedObject): void
    {
        \$this->mappedObject = \$mappedObject;
        \$this->resetLeadFieldIfValueIsEmpty(\$mappedObject);
    }

    public function getMappedField(): ?string
    {
        return \$this->mappedField;
    }

    public function setMappedField(?string \$mappedField): void
    {
        \$this->mappedField = \$mappedField;
        \$this->resetLeadFieldIfValueIsEmpty(\$mappedField);
    }

    private function resetLeadFieldIfValueIsEmpty(?string \$value): void
    {
        if (\$value) {
            return;
        }

        /**
         * Ignoring this line because the leadField is deprecated and will be removed in Mautic 4.
         * Todo: Use mappedObject or mappedField instead.
         *
         * @phpstan-ignore-next-line
         */
        \$this->leadField = null;
    }

    public function isAutoFillReadOnly(): bool
    {
        return \$this->isAutoFill && \$this->isReadOnly;
    }

    public function getFieldWidth(): string
    {
        return empty(\$this->fieldWidth) ? \x27100%\x27 : \$this->fieldWidth;
    }

    public function setFieldWidth(?string \$fieldWidth): Field
    {
        \$this->isChanged(\x27fieldWidth\x27, \$fieldWidth);
        \$this->fieldWidth = \$fieldWidth;

        return \$this;
    }

    public function setIsReadOnly(?bool \$isReadOnly): void
    {
        \$this->isReadOnly = \$isReadOnly ?? false;
    }

    public function getPermissionUser(): mixed
    {
        return \$this->getForm()?->getCreatedBy();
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
        return "@bundles/FormBundle/Entity/Field.php";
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
        return new Source("", "@bundles/FormBundle/Entity/Field.php", "/var/www/html/mautic/app/bundles/FormBundle/Entity/Field.php");
    }
}
