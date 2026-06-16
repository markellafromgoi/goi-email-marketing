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

/* @bundles/ChannelBundle/Entity/Channel.php */
class __TwigTemplate_a9e6496f928a600be86424fe7322ff82 extends Template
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
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping\\ClassMetadata;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\CommonEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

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
        \x27groups\x27                  => [\x27channel:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27message\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27channel:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Channel extends CommonEntity implements UuidInterface
{
    use UuidTrait;

    /**
     * @var int
     */
    #[Groups([\x27channel:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27channel:read\x27, \x27channel:write\x27, \x27message:read\x27])]
    private \$channel;

    /**
     * @var int|null
     */
    #[Groups([\x27channel:read\x27, \x27channel:write\x27])]
    private \$channelId;

    /**
     * @var string
     */
    #[Groups([\x27channel:read\x27, \x27message:read\x27])]
    private \$channelName;

    /**
     * @var Message
     */
    #[Groups([\x27channel:read\x27, \x27channel:write\x27])]
    private \$message;

    /**
     * @var array
     */
    #[Groups([\x27channel:read\x27, \x27channel:write\x27])]
    private \$properties = [];

    /**
     * @var bool
     */
    #[Groups([\x27channel:read\x27, \x27channel:write\x27, \x27message:read\x27])]
    private \$isEnabled = false;

    public static function loadMetadata(ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27message_channels\x27)
                ->addIndex([\x27channel\x27, \x27channel_id\x27], \x27channel_entity_index\x27)
                ->addIndex([\x27channel\x27, \x27is_enabled\x27], \x27channel_enabled_index\x27)
                ->addUniqueConstraint([\x27message_id\x27, \x27channel\x27], \x27channel_index\x27);

        \$builder
            ->addId()
            ->addField(\x27channel\x27, \x27string\x27)
            ->addNamedField(\x27channelId\x27, \x27integer\x27, \x27channel_id\x27, true)
            ->addField(\x27properties\x27, Types::JSON)
            ->createField(\x27isEnabled\x27, \x27boolean\x27)
                ->columnName(\x27is_enabled\x27)
                ->build();

        \$builder->createManyToOne(\x27message\x27, Message::class)
                ->addJoinColumn(\x27message_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
                ->inversedBy(\x27channels\x27)
                ->isOwnershipParent()
                ->build();

        static::addUuidField(\$builder);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27messageChannel\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27channel\x27,
                    \x27channelId\x27,
                    \x27channelName\x27,
                    \x27isEnabled\x27,
                ]
            )
            ->addProperties(
                [
                    \x27properties\x27,
                    \x27message\x27,
                ]
            )
            ->build();
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return string
     */
    public function getChannel()
    {
        return \$this->channel;
    }

    /**
     * @param string \$channel
     *
     * @return Channel
     */
    public function setChannel(\$channel)
    {
        \$this->channel = \$channel;

        return \$this;
    }

    /**
     * @return int
     */
    public function getChannelId()
    {
        return \$this->channelId;
    }

    /**
     * @param int \$channelId
     *
     * @return Channel
     */
    public function setChannelId(\$channelId)
    {
        if (empty(\$channelId)) {
            \$channelId = null;
        }

        \$this->channelId = \$channelId;

        return \$this;
    }

    /**
     * @return string
     */
    public function getChannelName()
    {
        return \$this->channelName;
    }

    /**
     * @param string \$channelName
     *
     * @return Channel
     */
    public function setChannelName(\$channelName)
    {
        \$this->channelName = \$channelName;

        return \$this;
    }

    /**
     * @return Message
     */
    public function getMessage()
    {
        return \$this->message;
    }

    /**
     * @return Channel
     */
    public function setMessage(Message \$message)
    {
        \$this->message = \$message;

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
     * @return Channel
     */
    public function setProperties(array \$properties)
    {
        \$this->properties = \$properties;

        return \$this;
    }

    /**
     * @return bool
     */
    public function isEnabled()
    {
        return \$this->isEnabled;
    }

    /**
     * @param bool \$isEnabled
     *
     * @return Channel
     */
    public function setIsEnabled(\$isEnabled)
    {
        \$this->isEnabled = \$isEnabled;

        return \$this;
    }

    public function getPermissionUser(): mixed
    {
        return \$this->getMessage()->getCreatedBy();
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
        return "@bundles/ChannelBundle/Entity/Channel.php";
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
        return new Source("", "@bundles/ChannelBundle/Entity/Channel.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Entity/Channel.php");
    }
}
