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

/* @bundles/ChannelBundle/Entity/Message.php */
class __TwigTemplate_76cc134d32c6792fd53438dc9dcab054 extends Template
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

namespace Mautic\\ChannelBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping\\ClassMetadata;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata as ValidationClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27channel:messages:viewown\x27)\"),
        new Post(security: \"is_granted(\x27channel:messages:create\x27)\"),
        new Get(security: \"is_granted(\x27channel:messages:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27channel:messages:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27channel:messages:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27channel:messages:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27message:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27, \x27channels\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27message:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Message extends FormEntity implements UuidInterface
{
    use UuidTrait;
    use ProjectTrait;

    /**
     * @var ?int
     */
    #[Groups([\x27message:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27message:read\x27, \x27message:write\x27, \x27channel:read\x27])]
    private \$name;

    /**
     * @var ?string
     */
    #[Groups([\x27message:read\x27, \x27message:write\x27])]
    private \$description;

    /**
     * @var ?\\DateTimeInterface
     */
    #[Groups([\x27message:read\x27, \x27message:write\x27])]
    private \$publishUp;

    /**
     * @var ?\\DateTimeInterface
     */
    #[Groups([\x27message:read\x27, \x27message:write\x27])]
    private \$publishDown;

    /**
     * @var ?Category
     */
    #[Groups([\x27message:read\x27, \x27message:write\x27])]
    private \$category;

    /**
     * @var ArrayCollection<int,Channel>
     */
    #[Groups([\x27message:read\x27, \x27message:write\x27])]
    private \$channels;

    public function __clone()
    {
        \$this->id = null;
    }

    public static function loadMetadata(ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27messages\x27)
            ->setCustomRepositoryClass(MessageRepository::class)
            ->addIndex([\x27date_added\x27], \x27date_message_added\x27);

        \$builder
            ->addIdColumns()
            ->addPublishDates()
            ->addCategory();

        \$builder->createOneToMany(\x27channels\x27, Channel::class)
            ->setIndexBy(\x27channel\x27)
            ->orphanRemoval()
            ->mappedBy(\x27message\x27)
            ->cascadeMerge()
            ->cascadePersist()
            ->cascadeDetach()
            ->build();

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27message_projects_xref\x27, \x27message_id\x27);
    }

    public static function loadValidatorMetadata(ValidationClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new NotBlank([
            \x27message\x27 => \x27mautic.core.name.required\x27,
        ]));
    }

    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27message\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                ]
            )
            ->addProperties(
                [
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27channels\x27,
                    \x27category\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27message\x27);
    }

    public function __construct()
    {
        \$this->channels = new ArrayCollection();
        \$this->initializeProjects();
    }

    /**
     * @return ?int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return ?string
     */
    public function getName()
    {
        return \$this->name;
    }

    /**
     * @param ?string \$name
     *
     * @return Message
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27name\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    /**
     * @return ?string
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param ?string \$description
     *
     * @return Message
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

        return \$this;
    }

    /**
     * @return ?\\DateTimeInterface
     */
    public function getPublishUp()
    {
        return \$this->publishUp;
    }

    /**
     * @param ?\\DateTime \$publishUp
     *
     * @return Message
     */
    public function setPublishUp(\$publishUp)
    {
        \$this->isChanged(\x27publishUp\x27, \$publishUp);
        \$this->publishUp = \$publishUp;

        return \$this;
    }

    /**
     * @return ?\\DateTimeInterface
     */
    public function getPublishDown()
    {
        return \$this->publishDown;
    }

    /**
     * @param ?\\DateTime \$publishDown
     *
     * @return Message
     */
    public function setPublishDown(\$publishDown)
    {
        \$this->isChanged(\x27publishDown\x27, \$publishDown);
        \$this->publishDown = \$publishDown;

        return \$this;
    }

    /**
     * @return ?Category
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @param ?Category \$category
     *
     * @return Message
     */
    public function setCategory(\$category)
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;

        return \$this;
    }

    /**
     * @return ArrayCollection<int,Channel>
     */
    public function getChannels()
    {
        return \$this->channels;
    }

    /**
     * @param ArrayCollection<int,Channel> \$channels
     *
     * @return Message
     */
    public function setChannels(\$channels)
    {
        \$this->isChanged(\x27channels\x27, \$channels);
        \$this->channels = \$channels;

        return \$this;
    }

    public function addChannel(Channel \$channel): void
    {
        if (!\$this->channels->contains(\$channel)) {
            \$channel->setMessage(\$this);
            \$this->isChanged(\x27channels\x27, \$channel);

            \$this->channels[\$channel->getChannel()] = \$channel;
        }
    }

    public function removeChannel(Channel \$channel): void
    {
        if (\$channel->getId()) {
            \$this->isChanged(\x27channels\x27, \$channel->getId());
        }
        \$this->channels->removeElement(\$channel);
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
        return "@bundles/ChannelBundle/Entity/Message.php";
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
        return new Source("", "@bundles/ChannelBundle/Entity/Message.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Entity/Message.php");
    }
}
