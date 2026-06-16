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

/* @bundles/PageBundle/Entity/VideoHit.php */
class __TwigTemplate_62ca09245fddbd25436cb058502ac9e8 extends Template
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
use Mautic\\LeadBundle\\Entity\\Lead;

class VideoHit
{
    public const TABLE_NAME = \x27video_hits\x27;
    /**
     * @var int
     */
    private \$id;

    /**
     * @var string
     */
    private \$guid;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateHit;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateLeft;

    /**
     * @var int|null
     */
    private \$timeWatched;

    /**
     * @var int|null
     */
    private \$duration;

    /**
     * @var Redirect
     */
    private \$redirect;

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
     * @var string|null
     */
    private \$channel;

    /**
     * @var int|null
     */
    private \$channelId;

    /**
     * @var array
     */
    private \$query = [];

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(VideoHitRepository::class)
            ->addIndex([\x27date_hit\x27], \x27video_date_hit\x27)
            ->addIndex([\x27channel\x27, \x27channel_id\x27], \x27video_channel_search\x27)
            ->addIndex([\x27guid\x27, \x27lead_id\x27], \x27video_guid_lead_search\x27);

        \$builder->addId();

        \$builder->createField(\x27dateHit\x27, \x27datetime\x27)
            ->columnName(\x27date_hit\x27)
            ->build();

        \$builder->createField(\x27dateLeft\x27, \x27datetime\x27)
            ->columnName(\x27date_left\x27)
            ->nullable()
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

        \$builder->createField(\x27userAgent\x27, \x27text\x27)
            ->columnName(\x27user_agent\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27remoteHost\x27, \x27string\x27)
            ->columnName(\x27remote_host\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27guid\x27, \x27string\x27)
            ->columnName(\x27guid\x27)
            ->build();

        \$builder->createField(\x27pageLanguage\x27, \x27string\x27)
            ->columnName(\x27page_language\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27browserLanguages\x27, \x27array\x27)
            ->columnName(\x27browser_languages\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27channel\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27channelId\x27, \x27integer\x27)
            ->columnName(\x27channel_id\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27timeWatched\x27, \x27integer\x27)
            ->columnName(\x27time_watched\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27duration\x27, \x27integer\x27)
            ->columnName(\x27duration\x27)
            ->nullable()
            ->build();

        \$builder->addNullableField(\x27query\x27, \x27array\x27);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27hit\x27)
            ->addProperties(
                [
                    \x27dateHit\x27,
                    \x27dateLeft\x27,
                    \x27lead\x27,
                    \x27ipAddress\x27,
                    \x27country\x27,
                    \x27region\x27,
                    \x27city\x27,
                    \x27isp\x27,
                    \x27code\x27,
                    \x27referer\x27,
                    \x27url\x27,
                    \x27urlTitle\x27,
                    \x27userAgent\x27,
                    \x27remoteHost\x27,
                    \x27pageLanguage\x27,
                    \x27browserLanguages\x27,
                    \x27source\x27,
                    \x27sourceId\x27,
                    \x27query\x27,
                    \x27timeWatched\x27,
                    \x27guid\x27,
                ]
            )
            ->build();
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
     * Set dateHit.
     *
     * @param \\DateTime \$dateHit
     *
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * Set userAgent.
     *
     * @param string \$userAgent
     *
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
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
     * Set pageLanguage.
     *
     * @param string \$pageLanguage
     *
     * @return VideoHit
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
     * @return VideoHit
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
     * @return VideoHit
     */
    public function setLead(Lead \$lead)
    {
        \$this->lead = \$lead;

        return \$this;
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
     * @return VideoHit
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
     * @return VideoHit
     */
    public function setChannelId(\$channelId)
    {
        \$this->channelId = (int) \$channelId;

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
     * @return VideoHit
     */
    public function setRedirect(Redirect \$redirect)
    {
        \$this->redirect = \$redirect;

        return \$this;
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
     * @return VideoHit
     */
    public function setQuery(\$query)
    {
        \$this->query = \$query;

        return \$this;
    }

    /**
     * @return int
     */
    public function getTimeWatched()
    {
        return \$this->timeWatched;
    }

    /**
     * @return VideoHit
     */
    public function setTimeWatched(\$timeWatched)
    {
        \$this->timeWatched = \$timeWatched;

        return \$this;
    }

    /**
     * @return string
     */
    public function getGuid()
    {
        return \$this->guid;
    }

    /**
     * @param string \$guid
     *
     * @return VideoHit
     */
    public function setGuid(\$guid)
    {
        \$this->guid = \$guid;

        return \$this;
    }

    /**
     * @return int
     */
    public function getDuration()
    {
        return \$this->duration;
    }

    /**
     * @param int \$duration
     *
     * @return VideoHit
     */
    public function setDuration(\$duration)
    {
        \$this->duration = \$duration;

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
        return "@bundles/PageBundle/Entity/VideoHit.php";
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
        return new Source("", "@bundles/PageBundle/Entity/VideoHit.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/VideoHit.php");
    }
}
