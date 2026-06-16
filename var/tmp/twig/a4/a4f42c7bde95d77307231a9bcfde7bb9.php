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

/* @bundles/LeadBundle/Entity/LeadDevice.php */
class __TwigTemplate_22a4a283db7abddf520d76fd45e2ec0e extends Template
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

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class LeadDevice
{
    /**
     * @var string
     */
    private \$id;

    /**
     * @var Lead
     */
    private \$lead;

    /**
     * @var array
     */
    private \$clientInfo = [];

    /**
     * @var string|null
     */
    private \$device;

    /**
     * @var string|null
     */
    private \$deviceOsName;

    /**
     * @var string|null
     */
    private \$deviceOsShortName;

    /**
     * @var string|null
     */
    private \$deviceOsVersion;

    /**
     * @var string|null
     */
    private \$deviceOsPlatform;

    /**
     * @var string|null
     */
    private \$deviceBrand;

    /**
     * @var string|null
     */
    private \$deviceModel;

    /**
     * @var string|null
     */
    private \$trackingId;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateAdded;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27lead_devices\x27)
            ->setCustomRepositoryClass(LeadDeviceRepository::class)
            ->addIndex([\x27date_added\x27], \x27date_added_search\x27)
            ->addIndex([\x27device\x27], \x27device_search\x27)
            ->addIndex([\x27device_os_name\x27], \x27device_os_name_search\x27)
            ->addIndex([\x27device_os_shortname\x27], \x27device_os_shortname_search\x27)
            ->addIndex([\x27device_os_version\x27], \x27device_os_version_search\x27)
            ->addIndex([\x27device_os_platform\x27], \x27device_os_platform_search\x27)
            ->addIndex([\x27device_brand\x27], \x27device_brand_search\x27)
            ->addIndex([\x27device_model\x27], \x27device_model_search\x27);

        \$builder->addBigIntIdField();

        \$builder->addLead(false, \x27CASCADE\x27, false);

        \$builder->addDateAdded();

        \$builder->createField(\x27clientInfo\x27, \x27array\x27)
            ->columnName(\x27client_info\x27)
            ->nullable()
            ->build();

        \$builder->addNullableField(\x27device\x27, \x27string\x27);

        \$builder->createField(\x27deviceOsName\x27, \x27string\x27)
            ->columnName(\x27device_os_name\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27deviceOsShortName\x27, \x27string\x27)
            ->columnName(\x27device_os_shortname\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27deviceOsVersion\x27, \x27string\x27)
            ->columnName(\x27device_os_version\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27deviceOsPlatform\x27, \x27string\x27)
            ->columnName(\x27device_os_platform\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27deviceBrand\x27, \x27string\x27)
            ->columnName(\x27device_brand\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27deviceModel\x27, \x27string\x27)
            ->columnName(\x27device_model\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27trackingId\x27, \x27string\x27)
            ->columnName(\x27tracking_id\x27)
            ->unique()
            ->nullable()
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27leadDevice\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27lead\x27,
                    \x27clientInfo\x27,
                    \x27device\x27,
                    \x27deviceBrand\x27,
                    \x27deviceModel\x27,
                    \x27deviceOsName\x27,
                    \x27deviceOsShortName\x27,
                    \x27deviceOsVersion\x27,
                    \x27deviceOsPlatform\x27,
                ]
            )
            ->build();
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    public function getSignature(): string
    {
        return md5(json_encode(\$this->clientInfo).\$this->device.\$this->deviceOsName.\$this->deviceOsPlatform.\$this->deviceBrand.\$this->deviceModel);
    }

    /**
     * @return mixed
     */
    public function getClientInfo()
    {
        return \$this->clientInfo;
    }

    /**
     * @param mixed \$clientInfo
     */
    public function setClientInfo(\$clientInfo): void
    {
        \$this->clientInfo = \$clientInfo;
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
    public function setDevice(\$device): void
    {
        \$this->device = \$device;
    }

    /**
     * @return mixed
     */
    public function getDeviceBrand()
    {
        return \$this->deviceBrand;
    }

    public function setDeviceBrand(\$brand): void
    {
        \$this->deviceBrand = \$brand;
    }

    /**
     * @return mixed
     */
    public function getDeviceModel()
    {
        return \$this->deviceModel;
    }

    /**
     * @param mixed \$deviceModel
     */
    public function setDeviceModel(\$deviceModel): void
    {
        \$this->deviceModel = \$deviceModel;
    }

    /**
     * @return string
     */
    public function getDeviceOsName()
    {
        return \$this->deviceOsName;
    }

    /**
     * @param string \$deviceOsName
     *
     * @return \$this
     */
    public function setDeviceOsName(\$deviceOsName)
    {
        \$this->deviceOsName = \$deviceOsName;

        return \$this;
    }

    /**
     * @return string
     */
    public function getDeviceOsShortName()
    {
        return \$this->deviceOsShortName;
    }

    /**
     * @param string \$deviceOsShortName
     *
     * @return \$this
     */
    public function setDeviceOsShortName(\$deviceOsShortName)
    {
        \$this->deviceOsShortName = \$deviceOsShortName;

        return \$this;
    }

    /**
     * @return string
     */
    public function getDeviceOsVersion()
    {
        return \$this->deviceOsVersion;
    }

    /**
     * @param string \$deviceOsVersion
     *
     * @return \$this
     */
    public function setDeviceOsVersion(\$deviceOsVersion)
    {
        \$this->deviceOsVersion = \$deviceOsVersion;

        return \$this;
    }

    /**
     * @return string
     */
    public function getDeviceOsPlatform()
    {
        return \$this->deviceOsPlatform;
    }

    /**
     * @param string \$deviceOsPlatform
     *
     * @return \$this
     */
    public function setDeviceOsPlatform(\$deviceOsPlatform)
    {
        \$this->deviceOsPlatform = \$deviceOsPlatform;

        return \$this;
    }

    /**
     * @return string
     */
    public function getDeviceOs()
    {
        return \$this->deviceOsName;
    }

    /**
     * @param array \$deviceOs
     */
    public function setDeviceOs(\$deviceOs): void
    {
        if (isset(\$deviceOs[\x27name\x27])) {
            \$this->deviceOsName = \$deviceOs[\x27name\x27];
        }
        if (isset(\$deviceOs[\x27short_name\x27])) {
            \$this->deviceOsShortName = \$deviceOs[\x27short_name\x27];
        }
        if (isset(\$deviceOs[\x27version\x27])) {
            \$this->deviceOsVersion = \$deviceOs[\x27version\x27];
        }
        if (isset(\$deviceOs[\x27platform\x27])) {
            \$this->deviceOsPlatform = \$deviceOs[\x27platform\x27];
        }
    }

    /**
     * @return string|null
     */
    public function getTrackingId()
    {
        return \$this->trackingId;
    }

    /**
     * @param string \$trackingId
     *
     * @return self
     */
    public function setTrackingId(\$trackingId)
    {
        \$this->trackingId = \$trackingId;

        return \$this;
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @return \$this
     */
    public function setLead(Lead \$lead)
    {
        \$this->lead = \$lead;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * @param mixed \$dateAdded
     */
    public function setDateAdded(\$dateAdded): void
    {
        \$this->dateAdded = \$dateAdded;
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
        return "@bundles/LeadBundle/Entity/LeadDevice.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadDevice.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadDevice.php");
    }
}
