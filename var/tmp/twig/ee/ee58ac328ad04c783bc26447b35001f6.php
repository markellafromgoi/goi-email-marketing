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

/* @bundles/CategoryBundle/Entity/Category.php */
class __TwigTemplate_11f967b40f9c8c31c04b9fd646c336a0 extends Template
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

namespace Mautic\\CategoryBundle\\Entity;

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
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(),
        new Post(security: \"is_granted(\x27category:categories:create\x27)\"),
        new Get(security: \"is_granted(\x27category:categories:view\x27)\"),
        new Put(security: \"is_granted(\x27category:categories:edit\x27)\"),
        new Patch(security: \"is_granted(\x27category:categories:edit\x27)\"),
        new Delete(security: \"is_granted(\x27category:categories:delete\x27)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27category:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27category:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Category extends FormEntity implements UuidInterface
{
    use UuidTrait;

    /**
     * @var int
     */
    #[Groups([\x27category:read\x27, \x27stage:read\x27, \x27asset:read\x27, \x27download:read\x27, \x27event:read\x27, \x27leadcategory:read\x27, \x27notification:read\x27, \x27dynamicContent:read\x27, \x27webhook:read\x27, \x27sms:read\x27, \x27page:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27point:read\x27, \x27trigger:read\x27, \x27message:read\x27, \x27focus:read\x27, \x27form:read\x27, \x27beeFreeRow:read\x27, \x27segment:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27category:read\x27, \x27category:write\x27, \x27stage:read\x27, \x27asset:read\x27, \x27download:read\x27, \x27event:read\x27, \x27leadcategory:read\x27, \x27notification:read\x27, \x27dynamicContent:read\x27, \x27webhook:read\x27, \x27sms:read\x27, \x27page:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27point:read\x27, \x27trigger:read\x27, \x27message:read\x27, \x27focus:read\x27, \x27form:read\x27, \x27beeFreeRow:read\x27, \x27segment:read\x27])]
    private \$title;

    /**
     * @var string|null
     */
    #[Groups([\x27category:read\x27, \x27category:write\x27, \x27stage:read\x27, \x27asset:read\x27, \x27download:read\x27, \x27event:read\x27, \x27leadcategory:read\x27, \x27notification:read\x27, \x27dynamicContent:read\x27, \x27webhook:read\x27, \x27sms:read\x27, \x27page:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27point:read\x27, \x27trigger:read\x27, \x27message:read\x27, \x27focus:read\x27, \x27form:read\x27, \x27beeFreeRow:read\x27, \x27segment:read\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27category:read\x27, \x27category:write\x27, \x27stage:read\x27, \x27asset:read\x27, \x27download:read\x27, \x27event:read\x27, \x27leadcategory:read\x27, \x27notification:read\x27, \x27dynamicContent:read\x27, \x27webhook:read\x27, \x27sms:read\x27, \x27page:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27point:read\x27, \x27trigger:read\x27, \x27message:read\x27, \x27focus:read\x27, \x27form:read\x27, \x27beeFreeRow:read\x27, \x27segment:read\x27])]
    private \$alias;

    /**
     * @var string|null
     */
    #[Groups([\x27category:read\x27, \x27category:write\x27, \x27stage:read\x27, \x27asset:read\x27, \x27download:read\x27, \x27event:read\x27, \x27leadcategory:read\x27, \x27notification:read\x27, \x27dynamicContent:read\x27, \x27webhook:read\x27, \x27sms:read\x27, \x27page:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27point:read\x27, \x27trigger:read\x27, \x27message:read\x27, \x27focus:read\x27, \x27form:read\x27, \x27beeFreeRow:read\x27, \x27segment:read\x27])]
    private \$color;

    /**
     * @var string
     */
    #[Groups([\x27category:read\x27, \x27category:write\x27, \x27stage:read\x27, \x27asset:read\x27, \x27download:read\x27, \x27event:read\x27, \x27leadcategory:read\x27, \x27notification:read\x27, \x27dynamicContent:read\x27, \x27webhook:read\x27, \x27sms:read\x27, \x27page:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27point:read\x27, \x27trigger:read\x27, \x27message:read\x27, \x27focus:read\x27, \x27form:read\x27, \x27beeFreeRow:read\x27, \x27segment:read\x27])]
    private \$bundle;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27categories\x27)
            ->setCustomRepositoryClass(CategoryRepository::class)
            ->addIndex([\x27alias\x27], \x27category_alias_search\x27);

        \$builder->addIdColumns(\x27title\x27);

        \$builder->addField(\x27alias\x27, \x27string\x27);

        \$builder->createField(\x27color\x27, \x27string\x27)
            ->nullable()
            ->length(7)
            ->build();

        \$builder->createField(\x27bundle\x27, \x27string\x27)
            ->length(50)
            ->build();

        static::addUuidField(\$builder);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(
            \x27title\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.title.required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27bundle\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.value.required\x27,
                ]
            )
        );
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27category\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27title\x27,
                    \x27alias\x27,
                    \x27description\x27,
                    \x27color\x27,
                    \x27bundle\x27,
                ]
            )
            ->build();
    }

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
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
     * @return Category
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
     * @return Category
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
     * Set description.
     *
     * @param string \$description
     *
     * @return Category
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
     * @param string \$color
     */
    public function setColor(\$color): void
    {
        \$this->isChanged(\x27color\x27, \$color);
        \$this->color = \$color;
    }

    /**
     * Get color.
     *
     * @return string
     */
    public function getColor()
    {
        return \$this->color;
    }

    /**
     * Set bundle.
     *
     * @param string \$bundle
     */
    public function setBundle(\$bundle): void
    {
        \$this->isChanged(\x27bundle\x27, \$bundle);
        \$this->bundle = \$bundle;
    }

    /**
     * Get bundle.
     *
     * @return string
     */
    public function getBundle()
    {
        return \$this->bundle;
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
        return "@bundles/CategoryBundle/Entity/Category.php";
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
        return new Source("", "@bundles/CategoryBundle/Entity/Category.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Entity/Category.php");
    }
}
