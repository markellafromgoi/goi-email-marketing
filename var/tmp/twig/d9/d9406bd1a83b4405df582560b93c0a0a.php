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

/* @bundles/CoreBundle/Entity/IpAddress.php */
class __TwigTemplate_aae786344cab4cc30f2fbeae20750300 extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27lead:leads:viewown\x27)\"),
        new Get(security: \"is_granted(\x27lead:leads:viewown\x27)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27ipaddress:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27ipaddress:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class IpAddress
{
    public const TABLE_NAME = \x27ip_addresses\x27;

    /**
     * Set by factory of configured IPs to not track.
     */
    #[Groups([\x27ipaddress:read\x27, \x27download:read\x27])]
    private array \$doNotTrack = [];

    /**
     * @var int
     */
    #[Groups([\x27ipaddress:read\x27, \x27ipaddress:write\x27, \x27download:read\x27])]
    private \$id;

    /**
     * @var mixed[]
     */
    #[Groups([\x27ipaddress:read\x27, \x27ipaddress:write\x27, \x27download:read\x27])]
    private \$ipDetails;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(IpAddressRepository::class)
            ->addIndex([\x27ip_address\x27], \x27ip_search\x27);

        \$builder->addId();

        \$builder->createField(\x27ipAddress\x27, \x27string\x27)
            ->columnName(\x27ip_address\x27)
            ->length(45)
            ->build();

        \$builder->createField(\x27ipDetails\x27, \x27array\x27)
            ->columnName(\x27ip_details\x27)
            ->nullable()
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27ipAddress\x27)
            ->addListProperties(
                [
                    [\x27ipAddress\x27, \x27ip\x27],
                ]
            )
            ->addProperties(
                [
                    \x27id\x27,
                    \x27ipAddress\x27,
                    \x27ipDetails\x27,
                ]
            )
            ->addGroup(\x27ipAddress\x27, true)
            ->build();
    }

    /**
     * @param string|null \$ipAddress
     */
    public function __construct(
        #[Groups([\x27ipaddress:read\x27, \x27ipaddress:write\x27, \x27download:read\x27])]
        private \$ipAddress = null,
    ) {
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return \$this
     */
    public function setIpAddress(\$ipAddress)
    {
        \$this->ipAddress = \$ipAddress;

        return \$this;
    }

    /**
     * @return string
     */
    public function getIpAddress()
    {
        return \$this->ipAddress;
    }

    /**
     * @param array<string,string> \$ipDetails
     *
     * @return IpAddress
     */
    public function setIpDetails(\$ipDetails)
    {
        \$this->ipDetails = \$ipDetails;

        return \$this;
    }

    /**
     * @return array<string,string>|null
     */
    public function getIpDetails()
    {
        return \$this->ipDetails;
    }

    /**
     * Set list of IPs to not track.
     */
    public function setDoNotTrackList(array \$ips): void
    {
        \$this->doNotTrack = \$ips;
    }

    /**
     * Get list of IPs to not track.
     *
     * @return array
     */
    public function getDoNotTrackList()
    {
        return \$this->doNotTrack;
    }

    /**
     * Determine if this IP is trackable.
     */
    public function isTrackable(): bool
    {
        foreach (\$this->doNotTrack as \$ip) {
            if (str_contains(\$ip, \x27/\x27)) {
                // has a netmask range
                // https://gist.github.com/tott/7684443
                [\$range, \$netmask]     = explode(\x27/\x27, \$ip, 2);
                \$range_decimal         = ip2long(\$range);
                \$ip_decimal            = ip2long(\$this->ipAddress);
                \$wildcard_decimal      = 2 ** (32 - \$netmask) - 1;
                \$netmask_decimal       = ~\$wildcard_decimal;

                if ((\$ip_decimal & \$netmask_decimal) == (\$range_decimal & \$netmask_decimal)) {
                    return false;
                }

                continue;
            }

            if (\$ip === \$this->ipAddress) {
                return false;
            }

            if (preg_match(\x27/\x27.str_replace(\x27.\x27, \x27\\\\.\x27, \$ip).\x27/\x27, \$this->ipAddress)) {
                return false;
            }
        }

        return true;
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
        return "@bundles/CoreBundle/Entity/IpAddress.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/IpAddress.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/IpAddress.php");
    }
}
