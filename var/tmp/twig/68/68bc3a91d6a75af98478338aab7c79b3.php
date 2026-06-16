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

/* @bundles/FormBundle/Entity/Action.php */
class __TwigTemplate_5843350afa7057788ecb758852b40a09 extends Template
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
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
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
        \x27groups\x27                  => [\x27action:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27action:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Action implements UuidInterface
{
    use UuidTrait;
    public const ENTITY_NAME = \x27form_action\x27;

    /**
     * @var int
     */
    #[Groups([\x27action:read\x27, \x27form:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27action:read\x27, \x27action:write\x27, \x27form:read\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27action:read\x27, \x27action:write\x27, \x27form:read\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27action:read\x27, \x27action:write\x27, \x27form:read\x27])]
    private \$type;

    /**
     * @var int
     */
    #[Groups([\x27action:read\x27, \x27action:write\x27, \x27form:read\x27])]
    private \$order = 0;

    /**
     * @var array
     */
    #[Groups([\x27action:read\x27, \x27action:write\x27, \x27form:read\x27])]
    private \$properties = [];

    /**
     * @var Form|null
     */
    #[Groups([\x27action:read\x27, \x27action:write\x27, \x27form:read\x27])]
    private \$form;

    /**
     * @var array
     */
    private \$changes;

    public function __clone()
    {
        \$this->id   = null;
        \$this->form = null;
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27form_actions\x27)
            ->setCustomRepositoryClass(ActionRepository::class)
            ->addIndex([\x27type\x27], \x27form_action_type_search\x27);

        \$builder->addIdColumns();

        \$builder->createField(\x27type\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27order\x27, \x27integer\x27)
            ->columnName(\x27action_order\x27)
            ->build();

        \$builder->addField(\x27properties\x27, \x27array\x27);

        \$builder->createManyToOne(\x27form\x27, \x27Form\x27)
            ->inversedBy(\x27actions\x27)
            ->addJoinColumn(\x27form_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->isOwnershipParent()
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
                    \x27name\x27,
                    \x27description\x27,
                    \x27type\x27,
                    \x27order\x27,
                    \x27properties\x27,
                ]
            )
            ->build();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27type\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.core.name.required\x27,
            \x27groups\x27  => [\x27action\x27],
        ]));
    }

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
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * Set order.
     *
     * @param int \$order
     *
     * @return Action
     */
    public function setOrder(\$order)
    {
        \$this->isChanged(\x27order\x27, \$order);

        \$this->order = \$order;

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
     * Set properties.
     *
     * @param array \$properties
     *
     * @return Action
     */
    public function setProperties(\$properties)
    {
        \$this->isChanged(\x27properties\x27, \$properties);

        \$this->properties = \$properties;

        return \$this;
    }

    /**
     * Get properties.
     *
     * @return array
     */
    public function getProperties()
    {
        return \$this->properties;
    }

    /**
     * Set form.
     *
     * @return Action
     */
    public function setForm(Form \$form)
    {
        \$this->form = \$form;

        return \$this;
    }

    /**
     * Get form.
     *
     * @return Form|null
     */
    public function getForm()
    {
        return \$this->form;
    }

    /**
     * Set type.
     *
     * @param string \$type
     *
     * @return Action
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

    public function convertToArray(): array
    {
        return get_object_vars(\$this);
    }

    /**
     * Set description.
     *
     * @param string \$description
     *
     * @return Action
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

        return \$this;
    }

    /**
     * Get description.
     *
     * @return string
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * Set name.
     *
     * @param string \$name
     *
     * @return Action
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27name\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return \$this->name;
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
        return "@bundles/FormBundle/Entity/Action.php";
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
        return new Source("", "@bundles/FormBundle/Entity/Action.php", "/var/www/html/mautic/app/bundles/FormBundle/Entity/Action.php");
    }
}
