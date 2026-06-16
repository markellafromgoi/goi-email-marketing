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

/* @bundles/AssetBundle/Entity/Download.php */
class __TwigTemplate_b33babff80feee7b3cef9d4a7dcd81f3 extends Template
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

namespace Mautic\\AssetBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27asset:assets:viewown\x27)\"),
        new Get(security: \"is_granted(\x27asset:assets:viewown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27download:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27asset\x27, \x27ipaddress\x27, \x27email\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27download:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Download
{
    public const TABLE_NAME = \x27asset_downloads\x27;

    /**
     * @var string
     */
    #[Groups([\x27download:read\x27])]
    private \$id;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$dateDownload;

    /**
     * @var Asset|null
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$asset;

    /**
     * @var IpAddress|null
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$ipAddress;

    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private ?Lead \$lead = null;

    /**
     * @var int
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$code;

    /**
     * @var string|null
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$referer;

    /**
     * @var string
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$trackingId;

    /**
     * @var string|null
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$source;

    /**
     * @var int|null
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$sourceId;

    /**
     * @var Email|null
     */
    #[Groups([\x27download:read\x27, \x27download:write\x27])]
    private \$email;

    private ?string \$utmCampaign = null;

    private ?string \$utmContent = null;

    private ?string \$utmMedium = null;

    private ?string \$utmSource = null;

    private ?string \$utmTerm = null;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(DownloadRepository::class)
            ->addIndex([\x27tracking_id\x27], \x27download_tracking_search\x27)
            ->addIndex([\x27source\x27, \x27source_id\x27], \x27download_source_search\x27)
            ->addIndex([\x27date_download\x27], \x27asset_date_download\x27);

        \$builder->addBigIntIdField();

        \$builder->createField(\x27dateDownload\x27, \x27datetime\x27)
            ->columnName(\x27date_download\x27)
            ->build();

        \$builder->createManyToOne(\x27asset\x27, \x27Asset\x27)
            ->addJoinColumn(\x27asset_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->isOwnershipParent()
            ->build();

        \$builder->addIpAddress(true);

        \$builder->addLead(true, \x27SET NULL\x27);

        \$builder->addField(\x27code\x27, \x27integer\x27);

        \$builder->createField(\x27referer\x27, \x27text\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27trackingId\x27, \x27string\x27)
            ->columnName(\x27tracking_id\x27)
            ->build();

        \$builder->createField(\x27source\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27sourceId\x27, \x27integer\x27)
            ->columnName(\x27source_id\x27)
            ->nullable()
            ->build();

        \$builder->createManyToOne(\x27email\x27, Email::class)
            ->addJoinColumn(\x27email_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createField(\x27utmCampaign\x27, Types::STRING)
            ->columnName(\x27utm_campaign\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27utmContent\x27, Types::STRING)
            ->columnName(\x27utm_content\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27utmMedium\x27, Types::STRING)
            ->columnName(\x27utm_medium\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27utmSource\x27, Types::STRING)
            ->columnName(\x27utm_source\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27utmTerm\x27, Types::STRING)
            ->columnName(\x27utm_term\x27)
            ->nullable()
            ->build();
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @param \\DateTime \$dateDownload
     *
     * @return Download
     */
    public function setDateDownload(\$dateDownload)
    {
        \$this->dateDownload = \$dateDownload;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateDownload()
    {
        return \$this->dateDownload;
    }

    /**
     * @param int \$code
     *
     * @return Download
     */
    public function setCode(\$code)
    {
        \$this->code = \$code;

        return \$this;
    }

    /**
     * @return int
     */
    public function getCode()
    {
        return \$this->code;
    }

    /**
     * @param string \$referer
     *
     * @return Download
     */
    public function setReferer(\$referer)
    {
        \$this->referer = \$referer;

        return \$this;
    }

    /**
     * @return string
     */
    public function getReferer()
    {
        return \$this->referer;
    }

    /**
     * @return Download
     */
    public function setAsset(?Asset \$asset = null)
    {
        \$this->asset = \$asset;

        return \$this;
    }

    /**
     * @return Asset
     */
    public function getAsset()
    {
        return \$this->asset;
    }

    /**
     * @return Download
     */
    public function setIpAddress(IpAddress \$ipAddress)
    {
        \$this->ipAddress = \$ipAddress;

        return \$this;
    }

    /**
     * @return IpAddress
     */
    public function getIpAddress()
    {
        return \$this->ipAddress;
    }

    /**
     * @param int \$trackingId
     *
     * @return Download
     */
    public function setTrackingId(\$trackingId)
    {
        \$this->trackingId = \$trackingId;

        return \$this;
    }

    /**
     * @return int
     */
    public function getTrackingId()
    {
        return \$this->trackingId;
    }

    /**
     * @return mixed
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @param mixed \$lead
     */
    public function setLead(\$lead): void
    {
        \$this->lead = \$lead;
    }

    /**
     * @return mixed
     */
    public function getSource()
    {
        return \$this->source;
    }

    /**
     * @param mixed \$source
     */
    public function setSource(\$source): void
    {
        \$this->source = \$source;
    }

    /**
     * @return int
     */
    public function getSourceId()
    {
        return \$this->sourceId;
    }

    /**
     * @param mixed \$sourceId
     */
    public function setSourceId(\$sourceId): void
    {
        \$this->sourceId = (int) \$sourceId;
    }

    /**
     * @return mixed
     */
    public function getEmail()
    {
        return \$this->email;
    }

    /**
     * @param mixed \$email
     */
    public function setEmail(Email \$email): void
    {
        \$this->email = \$email;
    }

    public function getUtmCampaign(): ?string
    {
        return \$this->utmCampaign;
    }

    public function setUtmCampaign(?string \$utmCampaign): static
    {
        \$this->utmCampaign = \$utmCampaign;

        return \$this;
    }

    public function getUtmContent(): ?string
    {
        return \$this->utmContent;
    }

    public function setUtmContent(?string \$utmContent): static
    {
        \$this->utmContent = \$utmContent;

        return \$this;
    }

    public function getUtmMedium(): ?string
    {
        return \$this->utmMedium;
    }

    public function setUtmMedium(?string \$utmMedium): static
    {
        \$this->utmMedium = \$utmMedium;

        return \$this;
    }

    public function getUtmSource(): ?string
    {
        return \$this->utmSource;
    }

    public function setUtmSource(?string \$utmSource): static
    {
        \$this->utmSource = \$utmSource;

        return \$this;
    }

    public function getUtmTerm(): ?string
    {
        return \$this->utmTerm;
    }

    public function setUtmTerm(?string \$utmTerm): static
    {
        \$this->utmTerm = \$utmTerm;

        return \$this;
    }

    public function getPermissionUser(): mixed
    {
        return \$this->getAsset()->getCreatedBy();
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
        return "@bundles/AssetBundle/Entity/Download.php";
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
        return new Source("", "@bundles/AssetBundle/Entity/Download.php", "/var/www/html/mautic/app/bundles/AssetBundle/Entity/Download.php");
    }
}
