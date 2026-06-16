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

/* @bundles/FormBundle/Entity/Form.php */
class __TwigTemplate_c9bec5143a2033ceffc8564dab17febc extends Template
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
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Collection;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\FormBundle\\Validator\\Constraint\\IsPostActionRedirectUrl;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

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
        \x27groups\x27                  => [\x27form:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27, \x27fields\x27, \x27actions\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27form:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Form extends FormEntity implements UuidInterface
{
    use UuidTrait;

    use ProjectTrait;

    public const ENTITY_NAME = \x27forms\x27;

    /**
     * @var int
     */
    #[Groups([\x27form:read\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$id;

    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private ?string \$language = null;

    /**
     * @var string
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$formAttributes;

    /**
     * @var string|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$alias;

    /**
     * @var Category|null
     **/
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$category;

    /**
     * @var string|null
     */
    #[Groups([\x27form:read\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$cachedHtml;

    /**
     * @var string
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$postAction = \x27message\x27;

    /**
     * @var string|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$postActionProperty;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$publishDown;

    /**
     * @var ArrayCollection<int, Field>
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$fields;

    /**
     * @var ArrayCollection<string, Action>
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$actions;

    /**
     * @var string|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$template;

    /**
     * @var bool|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$inKioskMode = false;

    /**
     * @var bool|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$renderStyle = false;

    /**
     * @var Collection<int, Submission>
     */
    #[Groups([\x27form:read\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private Collection \$submissions;

    #[Groups([\x27form:read\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    public int \$submission_count = 0;

    /**
     * @var string|null
     *
     * @deprecated since Mautic 7.1, will be removed in 8.0. Form types are no longer used.
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$formType = \x27standalone\x27;

    /**
     * @var bool|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$noIndex;

    /**
     * @var int|null
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27, \x27email:read\x27])]
    private \$progressiveProfilingLimit;

    /**
     * This var is used to cache the result once gained from the loop.
     *
     * @var bool
     */
    #[Groups([\x27form:read\x27, \x27form:write\x27, \x27download:read\x27, \x27campaign:read\x27])]
    private \$usesProgressiveProfiling;

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    public function __construct()
    {
        \$this->fields      = new ArrayCollection();
        \$this->actions     = new ArrayCollection();
        \$this->submissions = new ArrayCollection();
        \$this->noIndex     = true;
        \$this->initializeProjects();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27forms\x27)
            ->setCustomRepositoryClass(FormRepository::class);

        \$builder->addIdColumns();

        \$builder->addField(\x27alias\x27, \x27string\x27);

        \$builder->createField(\x27language\x27, \x27string\x27)
            ->columnName(\x27lang\x27)
            ->nullable()
            ->build();

        \$builder->addNullableField(\x27formAttributes\x27, \x27string\x27, \x27form_attr\x27);

        \$builder->addCategory();

        \$builder->createField(\x27cachedHtml\x27, \x27text\x27)
            ->columnName(\x27cached_html\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27postAction\x27, \x27string\x27)
            ->columnName(\x27post_action\x27)
            ->build();

        \$builder->createField(\x27postActionProperty\x27, Types::TEXT)
            ->columnName(\x27post_action_property\x27)
            ->nullable()
            ->build();

        \$builder->addPublishDates();

        \$builder->createOneToMany(\x27fields\x27, \x27Field\x27)
            ->setIndexBy(\x27id\x27)
            ->setOrderBy([\x27order\x27 => \x27ASC\x27, \x27id\x27 => \x27ASC\x27])
            ->mappedBy(\x27form\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27actions\x27, \x27Action\x27)
            ->setIndexBy(\x27id\x27)
            ->setOrderBy([\x27order\x27 => \x27ASC\x27])
            ->mappedBy(\x27form\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27template\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27inKioskMode\x27, \x27boolean\x27)
            ->columnName(\x27in_kiosk_mode\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27renderStyle\x27, \x27boolean\x27)
            ->columnName(\x27render_style\x27)
            ->nullable()
            ->build();

        \$builder->createOneToMany(\x27submissions\x27, \x27Submission\x27)
            ->setOrderBy([\x27dateSubmitted\x27 => \x27DESC\x27])
            ->mappedBy(\x27form\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->addNullableField(\x27formType\x27, \x27string\x27, \x27form_type\x27);

        \$builder->createField(\x27noIndex\x27, \x27boolean\x27)
            ->columnName(\x27no_index\x27)
            ->nullable()
            ->build();

        \$builder->addNullableField(\x27progressiveProfilingLimit\x27, Types::INTEGER, \x27progressive_profiling_limit\x27);

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27form_projects_xref\x27, \x27form_id\x27);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.core.name.required\x27,
            \x27groups\x27  => [\x27form\x27],
        ]));

        \$metadata->addPropertyConstraint(\x27postActionProperty\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.form.form.postactionproperty_message.notblank\x27,
            \x27groups\x27  => [\x27messageRequired\x27],
        ]));

        \$metadata->addPropertyConstraint(\x27postActionProperty\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.form.form.postactionproperty_redirect.notblank\x27,
            \x27groups\x27  => [\x27urlRequired\x27],
        ]));

        \$metadata->addPropertyConstraint(\x27postActionProperty\x27, new IsPostActionRedirectUrl(groups: [\x27urlRequired\x27]));

        \$metadata->addPropertyConstraint(\x27postActionProperty\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.form.form.postactionproperty_hideform.notblank\x27,
            \x27groups\x27  => [\x27hideformRequired\x27],
        ]));

        \$metadata->addPropertyConstraint(\x27progressiveProfilingLimit\x27, new Assert\\GreaterThan([
            \x27value\x27   => 0,
            \x27message\x27 => \x27mautic.form.form.progressive_profiling_limit.error\x27,
            \x27groups\x27  => [\x27progressiveProfilingLimit\x27],
        ]));
    }

    public static function determineValidationGroups(\\Symfony\\Component\\Form\\Form \$form): array
    {
        \$data   = \$form->getData();
        \$groups = [\x27form\x27];

        \$postAction = \$data->getPostAction();

        if (\x27message\x27 == \$postAction) {
            \$groups[] = \x27messageRequired\x27;
        } elseif (\x27redirect\x27 == \$postAction) {
            \$groups[] = \x27urlRequired\x27;
        } elseif (\x27hideform\x27 == \$postAction) {
            \$groups[] = \x27hideformRequired\x27;
        }

        if (\x27\x27 != \$data->getProgressiveProfilingLimit()) {
            \$groups[] = \x27progressiveProfilingLimit\x27;
        }

        return \$groups;
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27form\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27alias\x27,
                    \x27category\x27,
                ],
            )
            ->addProperties(
                [
                    \x27description\x27,
                    \x27cachedHtml\x27,
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27fields\x27,
                    \x27actions\x27,
                    \x27template\x27,
                    \x27inKioskMode\x27,
                    \x27renderStyle\x27,
                    \x27formType\x27,
                    \x27postAction\x27,
                    \x27postActionProperty\x27,
                    \x27noIndex\x27,
                    \x27formAttributes\x27,
                    \x27language\x27,
                ],
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27form\x27);
    }

    protected function isChanged(\$prop, \$val)
    {
        if (\x27actions\x27 == \$prop || \x27fields\x27 == \$prop) {
            // changes are already computed so just add them
            \$this->changes[\$prop][\$val[0] ?? \x27\x27] = \$val[1];
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @param string \$name
     *
     * @return Form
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
     * @param string \$description
     *
     * @return Form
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
    public function getDescription(\$truncate = false, \$length = 45)
    {
        if (\$truncate) {
            if (strlen(\$this->description) > \$length) {
                return substr(\$this->description, 0, \$length).\x27...\x27;
            }
        }

        return \$this->description;
    }

    /**
     * @param string \$cachedHtml
     *
     * @return Form
     */
    public function setCachedHtml(\$cachedHtml)
    {
        \$this->cachedHtml = \$cachedHtml;

        return \$this;
    }

    /**
     * @return string
     */
    public function getCachedHtml()
    {
        return \$this->cachedHtml;
    }

    /**
     * @return bool|null
     */
    public function getRenderStyle()
    {
        return \$this->renderStyle;
    }

    /**
     * @param string \$postAction
     *
     * @return Form
     */
    public function setPostAction(\$postAction)
    {
        \$this->isChanged(\x27postAction\x27, \$postAction);
        \$this->postAction = \$postAction;

        return \$this;
    }

    /**
     * @return string
     */
    public function getPostAction()
    {
        return \$this->postAction;
    }

    /**
     * @param string \$postActionProperty
     *
     * @return Form
     */
    public function setPostActionProperty(\$postActionProperty)
    {
        \$this->isChanged(\x27postActionProperty\x27, \$postActionProperty);
        \$this->postActionProperty = \$postActionProperty;

        return \$this;
    }

    public function getPostActionProperty(): ?string
    {
        if (\x27return\x27 === \$this->getPostAction()) {
            return null;
        }

        return \$this->postActionProperty;
    }

    public function getResultCount(): int
    {
        return count(\$this->submissions);
    }

    /**
     * @param \\DateTime \$publishUp
     *
     * @return Form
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
    public function getPublishUp()
    {
        return \$this->publishUp;
    }

    /**
     * @param \\DateTime \$publishDown
     *
     * @return Form
     */
    public function setPublishDown(\$publishDown)
    {
        \$this->isChanged(\x27publishDown\x27, \$publishDown);
        \$this->publishDown = \$publishDown;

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
     * @param int|string \$key
     *
     * @return Form
     */
    public function addField(\$key, Field \$field)
    {
        if (\$changes = \$field->getChanges()) {
            \$this->isChanged(\x27fields\x27, [\$key, \$changes]);
        }
        \$this->fields[\$key] = \$field;

        return \$this;
    }

    /**
     * @param int|string \$key
     */
    public function removeField(\$key, Field \$field): void
    {
        if (\$changes = \$field->getChanges()) {
            \$this->isChanged(\x27fields\x27, [\$key, \$changes]);
        }
        \$this->fields->removeElement(\$field);
    }

    /**
     * @return ArrayCollection<int, Field>
     */
    public function getFields()
    {
        return \$this->fields;
    }

    public function getFieldAliases(): array
    {
        \$aliases = [];
        \$fields  = \$this->getFields();

        if (\$fields) {
            foreach (\$fields as \$field) {
                \$aliases[] = \$field->getAlias();
            }
        }

        return \$aliases;
    }

    /**
     * Loops through the form fields and returns an array of fields with mapped data.
     *
     * @return array<int, array<string, int|string>>
     */
    public function getMappedFieldValues(): array
    {
        return array_filter(
            array_map(
                fn (Field \$field): array => [
                    \x27formFieldId\x27  => \$field->getId(),
                    \x27mappedObject\x27 => \$field->getMappedObject(),
                    \x27mappedField\x27  => \$field->getMappedField(),
                ],
                \$this->getFields()->getValues(),
            ),
            fn (\$elem) => isset(\$elem[\x27mappedObject\x27]) && isset(\$elem[\x27mappedField\x27]),
        );
    }

    /**
     * Loops trough the form fields and returns a simple array of mapped object keys if any.
     *
     * @return string[]
     */
    public function getMappedFieldObjects(): array
    {
        return array_values(
            array_filter(
                array_unique(
                    \$this->getFields()->map(
                        fn (Field \$field) => \$field->getMappedObject(),
                    )->toArray(),
                ),
            ),
        );
    }

    /**
     * @param string \$alias
     *
     * @return Form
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
     * @return Form
     */
    public function addSubmission(Submission \$submissions)
    {
        \$this->submissions[] = \$submissions;

        return \$this;
    }

    public function removeSubmission(Submission \$submissions): void
    {
        \$this->submissions->removeElement(\$submissions);
    }

    /**
     * @return Collection|Submission[]
     */
    public function getSubmissions()
    {
        return \$this->submissions;
    }

    /**
     * @param int|string \$key
     *
     * @return Form
     */
    public function addAction(\$key, Action \$action)
    {
        if (\$changes = \$action->getChanges()) {
            \$this->isChanged(\x27actions\x27, [\$key, \$changes]);
        }
        \$this->actions[\$key] = \$action;

        return \$this;
    }

    public function removeAction(Action \$action): void
    {
        \$this->actions->removeElement(\$action);
    }

    /**
     * Removes all actions.
     */
    public function clearActions(): void
    {
        \$this->actions = new ArrayCollection();
    }

    /**
     * @return ArrayCollection<string, Action>
     */
    public function getActions()
    {
        return \$this->actions;
    }

    /**
     * @return mixed
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @param mixed \$category
     */
    public function setCategory(\$category): void
    {
        \$this->category = \$category;
    }

    /**
     * @return mixed
     */
    public function getTemplate()
    {
        return \$this->template;
    }

    /**
     * @param mixed \$template
     */
    public function setTemplate(\$template): void
    {
        \$this->template = \$template;
    }

    /**
     * @return mixed
     */
    public function getInKioskMode()
    {
        return \$this->inKioskMode;
    }

    /**
     * @param mixed \$inKioskMode
     */
    public function setInKioskMode(\$inKioskMode): void
    {
        \$this->inKioskMode = \$inKioskMode;
    }

    /**
     * @param mixed \$renderStyle
     */
    public function setRenderStyle(\$renderStyle): void
    {
        \$this->renderStyle = \$renderStyle;
    }

    /**
     * @return mixed
     */
    public function isInKioskMode()
    {
        return \$this->getInKioskMode();
    }

    /**
     * @deprecated since Mautic 7.1, will be removed in 8.0. Form types are no longer used.
     *
     * @return mixed
     */
    public function getFormType()
    {
        trigger_deprecation(\x27mautic/mautic\x27, \x277.1\x27, \x27Form::getFormType() is deprecated and will be removed in 8.0.\x27);

        return \$this->formType;
    }

    /**
     * @deprecated since Mautic 7.1, will be removed in 8.0. Form types are no longer used.
     *
     * @param mixed \$formType
     *
     * @return Form
     */
    public function setFormType(\$formType)
    {
        trigger_deprecation(\x27mautic/mautic\x27, \x277.1\x27, \x27Form::setFormType() is deprecated and will be removed in 8.0.\x27);
        \$this->formType = \$formType;

        return \$this;
    }

    /**
     * @param bool|null \$noIndex
     */
    public function setNoIndex(\$noIndex): void
    {
        \$sanitizedNoIndex = null === \$noIndex ? null : (bool) \$noIndex;
        \$this->isChanged(\x27noIndex\x27, \$sanitizedNoIndex);
        \$this->noIndex = \$sanitizedNoIndex;
    }

    /**
     * @return bool|null
     */
    public function getNoIndex()
    {
        return \$this->noIndex;
    }

    /**
     * @param string \$formAttributes
     *
     * @return Form
     */
    public function setFormAttributes(\$formAttributes)
    {
        \$this->isChanged(\x27formAttributes\x27, \$formAttributes);
        \$this->formAttributes = \$formAttributes;

        return \$this;
    }

    /**
     * @return string
     */
    public function getFormAttributes()
    {
        return \$this->formAttributes;
    }

    public function setLanguage(?string \$language): self
    {
        \$this->isChanged(\x27language\x27, \$language);
        \$this->language = \$language;

        return \$this;
    }

    public function getLanguage(): ?string
    {
        return \$this->language;
    }

    /**
     * @deprecated since Mautic 7.1, will be removed in 8.0. All forms can now be used in campaigns.
     */
    public function isStandalone(): bool
    {
        trigger_deprecation(\x27mautic/mautic\x27, \x277.1\x27, \x27Form::isStandalone() is deprecated and will be removed in 8.0.\x27);

        return \x27campaign\x27 != \$this->formType;
    }

    /**
     * Generate a form name for HTML attributes.
     *
     * @param string[] \$allowedCharacters
     */
    public function generateFormName(?string \$name = null, array \$allowedCharacters = []): string
    {
        \$name = strtolower(
            InputHelper::alphanum(
                InputHelper::transliterate(
                    \$name ?? \$this->name
                ),
                false,
                null,
                \$allowedCharacters
            )
        );

        return (empty(\$name)) ? \x27form-\x27.\$this->id : \$name;
    }

    /**
     * Check if some Progressive Profiling setting is turned on on any of the form fields.
     *
     * @return bool
     */
    public function usesProgressiveProfiling()
    {
        if (null !== \$this->usesProgressiveProfiling) {
            return \$this->usesProgressiveProfiling;
        }

        // Progressive profiling must be turned off in the kiosk mode
        if (false === \$this->getInKioskMode()) {
            if (\x27\x27 != \$this->getProgressiveProfilingLimit()) {
                \$this->usesProgressiveProfiling = true;

                return \$this->usesProgressiveProfiling;
            }

            // Search for a field with a progressive profiling setting on
            foreach (\$this->fields->toArray() as \$field) {
                if (false === \$field->getShowWhenValueExists() || \$field->getShowAfterXSubmissions() > 0) {
                    \$this->usesProgressiveProfiling = true;

                    return \$this->usesProgressiveProfiling;
                }
            }
        }

        \$this->usesProgressiveProfiling = false;

        return \$this->usesProgressiveProfiling;
    }

    /**
     * @param int \$progressiveProfilingLimit
     *
     * @return Form
     */
    public function setProgressiveProfilingLimit(\$progressiveProfilingLimit)
    {
        \$this->isChanged(\x27progressiveProfilingLimit\x27, \$progressiveProfilingLimit);
        \$this->progressiveProfilingLimit = \$progressiveProfilingLimit;

        return \$this;
    }

    /**
     * @return int
     */
    public function getProgressiveProfilingLimit()
    {
        return \$this->progressiveProfilingLimit;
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
        return "@bundles/FormBundle/Entity/Form.php";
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
        return new Source("", "@bundles/FormBundle/Entity/Form.php", "/var/www/html/mautic/app/bundles/FormBundle/Entity/Form.php");
    }
}
