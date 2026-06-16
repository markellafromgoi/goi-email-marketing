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

/* @bundles/SmsBundle/Entity/Stat.php */
class __TwigTemplate_9158c6057a5a9e2c243bb89749f5d3fb extends Template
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

namespace Mautic\\SmsBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadList;

class Stat
{
    public const TABLE_NAME = \x27sms_message_stats\x27;

    /**
     * @var string
     */
    private \$id;

    /**
     * @var Sms|null
     */
    private \$sms;

    /**
     * @var Lead|null
     */
    private \$lead;

    /**
     * @var LeadList|null
     */
    private \$list;

    /**
     * @var IpAddress|null
     */
    private \$ipAddress;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateSent;

    /**
     * @var string|null
     */
    private \$trackingHash;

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
    private \$tokens = [];

    /**
     * @var array
     */
    private \$details = [];

    /**
     * @var bool|null
     */
    private \$isFailed = false;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(StatRepository::class)
            ->addIndex([\x27sms_id\x27, \x27lead_id\x27], \x27stat_sms_search\x27)
            ->addIndex([\x27tracking_hash\x27], \x27stat_sms_hash_search\x27)
            ->addIndex([\x27source\x27, \x27source_id\x27], \x27stat_sms_source_search\x27)
            ->addIndex([\x27is_failed\x27], \x27stat_sms_failed_search\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27sms\x27, \x27Sms\x27)
            ->inversedBy(\x27stats\x27)
            ->addJoinColumn(\x27sms_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addLead(true, \x27SET NULL\x27);

        \$builder->createManyToOne(\x27list\x27, LeadList::class)
            ->addJoinColumn(\x27list_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addIpAddress(true);

        \$builder->createField(\x27dateSent\x27, \x27datetime\x27)
            ->columnName(\x27date_sent\x27)
            ->build();

        \$builder->createField(\x27isFailed\x27, \x27boolean\x27)
            ->columnName(\x27is_failed\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27trackingHash\x27, \x27string\x27)
            ->columnName(\x27tracking_hash\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27source\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27sourceId\x27, \x27integer\x27)
            ->columnName(\x27source_id\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27tokens\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->addField(\x27details\x27, Types::JSON);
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
                    \x27ipAddress\x27,
                    \x27dateSent\x27,
                    \x27isFailed\x27,
                    \x27source\x27,
                    \x27sourceId\x27,
                    \x27trackingHash\x27,
                    \x27lead\x27,
                    \x27sms\x27,
                    \x27details\x27,
                ]
            )
            ->build();
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @return Sms
     */
    public function getSms()
    {
        return \$this->sms;
    }

    /**
     * @return Stat
     */
    public function setSms(Sms \$sms)
    {
        \$this->sms = \$sms;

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
     * @return Stat
     */
    public function setLead(Lead \$lead)
    {
        \$this->lead = \$lead;

        return \$this;
    }

    /**
     * @return LeadList
     */
    public function getList()
    {
        return \$this->list;
    }

    /**
     * @return Stat
     */
    public function setList(LeadList \$list)
    {
        \$this->list = \$list;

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
     * @return Stat
     */
    public function setIpAddress(IpAddress \$ipAddress)
    {
        \$this->ipAddress = \$ipAddress;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateSent()
    {
        return \$this->dateSent;
    }

    /**
     * @param \\DateTime \$dateSent
     *
     * @return Stat
     */
    public function setDateSent(\$dateSent)
    {
        \$this->dateSent = \$dateSent;

        return \$this;
    }

    /**
     * @return string
     */
    public function getTrackingHash()
    {
        return \$this->trackingHash;
    }

    /**
     * @param string \$trackingHash
     *
     * @return Stat
     */
    public function setTrackingHash(\$trackingHash)
    {
        \$this->trackingHash = \$trackingHash;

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
     * @return Stat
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
     * @return Stat
     */
    public function setSourceId(\$sourceId)
    {
        \$this->sourceId = \$sourceId;

        return \$this;
    }

    /**
     * @return array
     */
    public function getTokens()
    {
        return \$this->tokens;
    }

    /**
     * @return Stat
     */
    public function setTokens(array \$tokens)
    {
        \$this->tokens = \$tokens;

        return \$this;
    }

    /**
     * @param bool \$isFailed
     *
     * @return Stat
     */
    public function setIsFailed(\$isFailed)
    {
        \$this->isFailed = \$isFailed;

        return \$this;
    }

    /**
     * @return bool
     */
    public function isFailed()
    {
        return \$this->isFailed;
    }

    /**
     * @return array
     */
    public function getDetails()
    {
        return \$this->details;
    }

    /**
     * @param array \$details
     *
     * @return Stat
     */
    public function setDetails(\$details)
    {
        \$this->details = \$details;

        return \$this;
    }

    /**
     * @param string \$type
     * @param string \$detail
     *
     * @return Stat
     */
    public function addDetail(\$type, \$detail)
    {
        \$this->details[\$type][] = \$detail;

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
        return "@bundles/SmsBundle/Entity/Stat.php";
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
        return new Source("", "@bundles/SmsBundle/Entity/Stat.php", "/var/www/html/mautic/app/bundles/SmsBundle/Entity/Stat.php");
    }
}
