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

/* @bundles/PageBundle/Entity/Hit.php */
class __TwigTemplate_0aa74327d45e36b2d143a1b5b0ef6e68 extends Template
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

namespace Mautic\\PageBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadDevice;

class Hit
{
    public const TABLE_NAME = \x27page_hits\x27;
    /**
     * @var string
     */
    private \$id;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateHit;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateLeft;

    private ?Page \$page = null;

    /**
     * @var Redirect|null
     */
    private \$redirect;

    /**
     * @var Email|null
     */
    private \$email;

    /**
     * @var Lead|null
     */
    private \$lead;

    /**
     * @var IpAddress|null
     */
    private \$ipAddress;

    /**
     * @var string|null
     */
    private \$country;

    /**
     * @var string|null
     */
    private \$region;

    /**
     * @var string|null
     */
    private \$city;

    /**
     * @var string|null
     */
    private \$isp;

    /**
     * @var string|null
     */
    private \$organization;

    /**
     * @var int
     */
    private \$code;

    private \$referer;

    private \$url;

    /**
     * @var string|null
     */
    private \$urlTitle;

    /**
     * @var string|null
     */
    private \$userAgent;

    /**
     * @var string|null
     */
    private \$remoteHost;

    /**
     * @var string|null
     */
    private \$pageLanguage;

    /**
     * @var array<string>
     */
    private \$browserLanguages = [];

    /**
     * @var string
     **/
    private \$trackingId;

    /**
     * @var string|null
     */
    private \$source;

    /**
     * @var int|null
     */
    private \$sourceId;

    /**
     * @var array
     */
    private \$query = [];

    /**
     * @var LeadDevice|null
     */
    private \$device;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(HitRepository::class)
            ->addIndex([\x27tracking_id\x27], \x27page_hit_tracking_search\x27)
            ->addIndex([\x27code\x27], \x27page_hit_code_search\x27)
            ->addIndex([\x27source\x27, \x27source_id\x27], \x27page_hit_source_search\x27)
            ->addIndex([\x27date_hit\x27, \x27date_left\x27], \x27date_hit_left_index\x27)
            ->addIndexWithOptions([\x27url\x27], \x27page_hit_url\x27, [\x27lengths\x27 => [0 => 128]]);

        \$builder->addBigIntIdField();

        \$builder->createField(\x27dateHit\x27, \x27datetime\x27)
            ->columnName(\x27date_hit\x27)
            ->build();

        \$builder->createField(\x27dateLeft\x27, \x27datetime\x27)
            ->columnName(\x27date_left\x27)
            ->nullable()
            ->build();

        \$builder->createManyToOne(\x27page\x27, \x27Page\x27)
            ->addJoinColumn(\x27page_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createManyToOne(\x27redirect\x27, \x27Redirect\x27)
            ->addJoinColumn(\x27redirect_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createManyToOne(\x27email\x27, Email::class)
            ->addJoinColumn(\x27email_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addLead(true, \x27SET NULL\x27);

        \$builder->addIpAddress(true);

        \$builder->createField(\x27country\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27region\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27city\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27isp\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27organization\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->addField(\x27code\x27, \x27integer\x27);

        \$builder->createField(\x27referer\x27, \x27text\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27url\x27, \x27text\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27urlTitle\x27, \x27string\x27)
            ->columnName(\x27url_title\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27userAgent\x27, \x27text\x27)
            ->columnName(\x27user_agent\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27remoteHost\x27, \x27string\x27)
            ->columnName(\x27remote_host\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27pageLanguage\x27, \x27string\x27)
            ->columnName(\x27page_language\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27browserLanguages\x27, \x27array\x27)
            ->columnName(\x27browser_languages\x27)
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

        \$builder->addNullableField(\x27query\x27, \x27array\x27);

        \$builder->createManyToOne(\x27device\x27, LeadDevice::class)
            ->addJoinColumn(\x27device_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->cascadePersist()
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27hit\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27dateHit\x27,
                    \x27dateLeft\x27,
                    \x27page\x27,
                    \x27redirect\x27,
                    \x27email\x27,
                    \x27lead\x27,
                    \x27ipAddress\x27,
                    \x27country\x27,
                    \x27region\x27,
                    \x27city\x27,
                    \x27isp\x27,
                    \x27organization\x27,
                    \x27code\x27,
                    \x27referer\x27,
                    \x27url\x27,
                    \x27urlTitle\x27,
                    \x27userAgent\x27,
                    \x27remoteHost\x27,
                    \x27pageLanguage\x27,
                    \x27browserLanguages\x27,
                    \x27trackingId\x27,
                    \x27source\x27,
                    \x27sourceId\x27,
                    \x27query\x27,
                ]
            )
            ->build();
    }

    /**
     * Get id.
     */
    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * Set dateHit.
     *
     * @param \\DateTime \$dateHit
     *
     * @return Hit
     */
    public function setDateHit(\$dateHit)
    {
        \$this->dateHit = \$dateHit;

        return \$this;
    }

    /**
     * Get dateHit.
     *
     * @return \\DateTimeInterface
     */
    public function getDateHit()
    {
        return \$this->dateHit;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateLeft()
    {
        return \$this->dateLeft;
    }

    /**
     * @param \\DateTime \$dateLeft
     *
     * @return Hit
     */
    public function setDateLeft(\$dateLeft)
    {
        \$this->dateLeft = \$dateLeft;

        return \$this;
    }

    /**
     * Set country.
     *
     * @param string \$country
     *
     * @return Hit
     */
    public function setCountry(\$country)
    {
        \$this->country = \$country;

        return \$this;
    }

    /**
     * Get country.
     *
     * @return string
     */
    public function getCountry()
    {
        return \$this->country;
    }

    /**
     * Set region.
     *
     * @param string \$region
     *
     * @return Hit
     */
    public function setRegion(\$region)
    {
        \$this->region = \$region;

        return \$this;
    }

    /**
     * Get region.
     *
     * @return string
     */
    public function getRegion()
    {
        return \$this->region;
    }

    /**
     * Set city.
     *
     * @param string \$city
     *
     * @return Hit
     */
    public function setCity(\$city)
    {
        \$this->city = \$city;

        return \$this;
    }

    /**
     * Get city.
     *
     * @return string
     */
    public function getCity()
    {
        return \$this->city;
    }

    /**
     * Set isp.
     *
     * @param string \$isp
     *
     * @return Hit
     */
    public function setIsp(\$isp)
    {
        \$this->isp = \$isp;

        return \$this;
    }

    /**
     * Get isp.
     *
     * @return string
     */
    public function getIsp()
    {
        return \$this->isp;
    }

    /**
     * Set organization.
     *
     * @param string \$organization
     *
     * @return Hit
     */
    public function setOrganization(\$organization)
    {
        \$this->organization = \$organization;

        return \$this;
    }

    /**
     * Get organization.
     *
     * @return string
     */
    public function getOrganization()
    {
        return \$this->organization;
    }

    /**
     * Set code.
     *
     * @param int \$code
     *
     * @return Hit
     */
    public function setCode(\$code)
    {
        \$this->code = \$code;

        return \$this;
    }

    /**
     * Get code.
     *
     * @return int
     */
    public function getCode()
    {
        return \$this->code;
    }

    /**
     * Set referer.
     *
     * @param string \$referer
     *
     * @return Hit
     */
    public function setReferer(\$referer)
    {
        \$this->referer = \$referer;

        return \$this;
    }

    /**
     * Get referer.
     *
     * @return string
     */
    public function getReferer()
    {
        return \$this->referer;
    }

    /**
     * Set url.
     *
     * @param string \$url
     *
     * @return Hit
     */
    public function setUrl(\$url)
    {
        \$this->url = \$url;

        return \$this;
    }

    /**
     * Get url.
     *
     * @return string
     */
    public function getUrl()
    {
        return \$this->url;
    }

    /**
     * Set url title.
     *
     * @param string \$urlTitle
     *
     * @return Hit
     */
    public function setUrlTitle(\$urlTitle)
    {
        \$urlTitle       = mb_strlen(\$urlTitle) <= 191 ? \$urlTitle : mb_substr(\$urlTitle, 0, 191);
        \$this->urlTitle = \$urlTitle;

        return \$this;
    }

    /**
     * Get url title.
     *
     * @return string
     */
    public function getUrlTitle()
    {
        return \$this->urlTitle;
    }

    /**
     * Set userAgent.
     *
     * @param string \$userAgent
     *
     * @return Hit
     */
    public function setUserAgent(\$userAgent)
    {
        \$this->userAgent = \$userAgent;

        return \$this;
    }

    /**
     * Get userAgent.
     *
     * @return string
     */
    public function getUserAgent()
    {
        return \$this->userAgent;
    }

    /**
     * Set remoteHost.
     *
     * @param string \$remoteHost
     *
     * @return Hit
     */
    public function setRemoteHost(\$remoteHost)
    {
        \$this->remoteHost = \$remoteHost;

        return \$this;
    }

    /**
     * Get remoteHost.
     *
     * @return string
     */
    public function getRemoteHost()
    {
        return \$this->remoteHost;
    }

    /**
     * Set page.
     *
     * @return Hit
     */
    public function setPage(?Page \$page = null)
    {
        \$this->page = \$page;

        return \$this;
    }

    /**
     * @return ?Page
     */
    public function getPage()
    {
        return \$this->page;
    }

    /**
     * @return Hit
     */
    public function setIpAddress(IpAddress \$ipAddress)
    {
        \$this->ipAddress = \$ipAddress;

        return \$this;
    }

    /**
     * @return IpAddress|null
     */
    public function getIpAddress()
    {
        return \$this->ipAddress;
    }

    /**
     * @param string \$trackingId
     *
     * @return Hit
     */
    public function setTrackingId(\$trackingId)
    {
        \$this->trackingId = \$trackingId;

        return \$this;
    }

    /**
     * Get trackingId.
     *
     * @return string|null
     */
    public function getTrackingId()
    {
        return \$this->trackingId;
    }

    /**
     * Set pageLanguage.
     *
     * @param string \$pageLanguage
     *
     * @return Hit
     */
    public function setPageLanguage(\$pageLanguage)
    {
        \$this->pageLanguage = \$pageLanguage;

        return \$this;
    }

    /**
     * Get pageLanguage.
     *
     * @return string
     */
    public function getPageLanguage()
    {
        return \$this->pageLanguage;
    }

    /**
     * Set browserLanguages.
     *
     * @param array<string> \$browserLanguages
     *
     * @return Hit
     */
    public function setBrowserLanguages(\$browserLanguages)
    {
        \$this->browserLanguages = \$browserLanguages;

        return \$this;
    }

    /**
     * Get browserLanguages.
     *
     * @return array<string>
     */
    public function getBrowserLanguages()
    {
        return \$this->browserLanguages;
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @return Hit
     */
    public function setLead(Lead \$lead)
    {
        \$this->lead = \$lead;

        return \$this;
    }

    /**
     * @return string
     */
    public function getSource()
    {
        return \$this->source;
    }

    /**
     * @param string \$source
     *
     * @return Hit
     */
    public function setSource(\$source)
    {
        \$this->source = \$source;

        return \$this;
    }

    /**
     * @return int
     */
    public function getSourceId()
    {
        return \$this->sourceId;
    }

    /**
     * @param int \$sourceId
     *
     * @return Hit
     */
    public function setSourceId(\$sourceId)
    {
        \$this->sourceId = (int) \$sourceId;

        return \$this;
    }

    /**
     * @return Redirect
     */
    public function getRedirect()
    {
        return \$this->redirect;
    }

    /**
     * @return Hit
     */
    public function setRedirect(Redirect \$redirect)
    {
        \$this->redirect = \$redirect;

        return \$this;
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

    /**
     * @return array
     */
    public function getQuery()
    {
        return \$this->query;
    }

    /**
     * @param array \$query
     *
     * @return Hit
     */
    public function setQuery(\$query)
    {
        \$this->query = \$query;

        return \$this;
    }

    /**
     * @return LeadDevice
     */
    public function getDeviceStat()
    {
        return \$this->device;
    }

    /**
     * @return Hit
     */
    public function setDeviceStat(LeadDevice \$device)
    {
        \$this->device = \$device;

        return \$this;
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
        return "@bundles/PageBundle/Entity/Hit.php";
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
        return new Source("", "@bundles/PageBundle/Entity/Hit.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/Hit.php");
    }
}
