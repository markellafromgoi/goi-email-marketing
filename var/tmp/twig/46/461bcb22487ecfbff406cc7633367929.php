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

/* @bundles/EmailBundle/Entity/StatDevice.php */
class __TwigTemplate_9ae601225ff83582322e4759b83b5899 extends Template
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

namespace Mautic\\EmailBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\LeadBundle\\Entity\\LeadDevice;

class StatDevice
{
    public const TABLE_NAME = \x27email_stats_devices\x27;
    /**
     * @var string
     */
    private \$id;

    private ?Stat \$stat = null;

    /**
     * @var LeadDevice|null
     */
    private \$device;

    /**
     * @var IpAddress|null
     */
    private \$ipAddress;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateOpened;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(StatDeviceRepository::class)
            ->addIndex([\x27date_opened\x27], \x27date_opened_search\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27device\x27, LeadDevice::class)
            ->addJoinColumn(\x27device_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->createManyToOne(\x27stat\x27, \x27Stat\x27)
            ->addJoinColumn(\x27stat_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->addIpAddress(true);

        \$builder->createField(\x27dateOpened\x27, \x27datetime\x27)
            ->columnName(\x27date_opened\x27)
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27stat\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27device\x27,
                    \x27ipAddress\x27,
                    \x27stat\x27,
                ]
            )
            ->build();
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @return IpAddress
     */
    public function getIpAddress()
    {
        return \$this->ipAddress;
    }

    /**
     * @param mixed \$ip
     */
    public function setIpAddress(IpAddress \$ip): void
    {
        \$this->ipAddress = \$ip;
    }

    public function getStat(): ?Stat
    {
        return \$this->stat;
    }

    public function setStat(?Stat \$stat): void
    {
        \$this->stat = \$stat;
    }

    /**
     * @return mixed
     */
    public function getDateOpened()
    {
        return \$this->dateOpened;
    }

    /**
     * @param mixed \$dateOpened
     */
    public function setDateOpened(\$dateOpened): void
    {
        \$this->dateOpened = \$dateOpened;
    }

    /**
     * @return mixed
     */
    public function getDevice()
    {
        return \$this->device;
    }

    /**
     * @param mixed \$device
     */
    public function setDevice(LeadDevice \$device): void
    {
        \$this->device = \$device;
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
        return "@bundles/EmailBundle/Entity/StatDevice.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/StatDevice.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/StatDevice.php");
    }
}
