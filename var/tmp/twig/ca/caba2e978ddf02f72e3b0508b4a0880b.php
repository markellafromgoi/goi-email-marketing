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

/* @bundles/NotificationBundle/Entity/Stat.php */
class __TwigTemplate_e0588c4d01ef9ea81176df42e84b1abb extends Template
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

namespace Mautic\\NotificationBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\LeadBundle\\Entity\\Lead;

class Stat
{
    public const TABLE_NAME = \x27push_notification_stats\x27;
    /**
     * @var string
     */
    private \$id;

    /**
     * @var Notification|null
     */
    private \$notification;

    /**
     * @var Lead|null
     */
    private \$lead;

    /**
     * @var \\Mautic\\LeadBundle\\Entity\\LeadList|null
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
     * @var \\DateTimeInterface
     */
    private \$dateRead;

    /**
     * @var bool
     */
    private \$isClicked = false;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateClicked;

    /**
     * @var string|null
     */
    private \$trackingHash;

    /**
     * @var int|null
     */
    private \$retryCount = 0;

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
     * @var int|null
     */
    private \$clickCount;

    /**
     * @var array
     */
    private \$clickDetails = [];

    /**
     * @var \\DateTimeInterface
     */
    private \$lastClicked;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(StatRepository::class)
            ->addIndex([\x27notification_id\x27, \x27lead_id\x27], \x27stat_notification_search\x27)
            ->addIndex([\x27is_clicked\x27], \x27stat_notification_clicked_search\x27)
            ->addIndex([\x27tracking_hash\x27], \x27stat_notification_hash_search\x27)
            ->addIndex([\x27source\x27, \x27source_id\x27], \x27stat_notification_source_search\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27notification\x27, \x27Notification\x27)
            ->inversedBy(\x27stats\x27)
            ->addJoinColumn(\x27notification_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addLead(true, \x27SET NULL\x27);

        \$builder->createManyToOne(\x27list\x27, \\Mautic\\LeadBundle\\Entity\\LeadList::class)
            ->addJoinColumn(\x27list_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addIpAddress(true);

        \$builder->createField(\x27dateSent\x27, \x27datetime\x27)
            ->columnName(\x27date_sent\x27)
            ->build();

        \$builder->createField(\x27dateRead\x27, \x27datetime\x27)
            ->columnName(\x27date_read\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27isClicked\x27, \x27boolean\x27)
            ->columnName(\x27is_clicked\x27)
            ->build();

        \$builder->createField(\x27dateClicked\x27, \x27datetime\x27)
            ->columnName(\x27date_clicked\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27trackingHash\x27, \x27string\x27)
            ->columnName(\x27tracking_hash\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27retryCount\x27, \x27integer\x27)
            ->columnName(\x27retry_count\x27)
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

        \$builder->addNullableField(\x27clickCount\x27, \x27integer\x27, \x27click_count\x27);

        \$builder->addNullableField(\x27lastClicked\x27, \x27datetime\x27, \x27last_clicked\x27);

        \$builder->addNullableField(\x27clickDetails\x27, \x27array\x27, \x27click_details\x27);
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
                    \x27isClicked\x27,
                    \x27dateClicked\x27,
                    \x27retryCount\x27,
                    \x27source\x27,
                    \x27clickCount\x27,
                    \x27lastClicked\x27,
                    \x27sourceId\x27,
                    \x27trackingHash\x27,
                    \x27lead\x27,
                    \x27notification\x27,
                ]
            )
            ->build();
    }

    /**
     * @return mixed
     */
    public function getDateClicked()
    {
        return \$this->dateClicked;
    }

    /**
     * @param mixed \$dateClicked
     */
    public function setDateClicked(\$dateClicked): void
    {
        \$this->dateClicked = \$dateClicked;
    }

    /**
     * @return mixed
     */
    public function getDateSent()
    {
        return \$this->dateSent;
    }

    /**
     * @param mixed \$dateSent
     */
    public function setDateSent(\$dateSent): void
    {
        \$this->dateSent = \$dateSent;
    }

    /**
     * @return Notification
     */
    public function getNotification()
    {
        return \$this->notification;
    }

    public function setNotification(?Notification \$notification = null): void
    {
        \$this->notification = \$notification;
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @return IpAddress|null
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

    /**
     * @return mixed
     */
    public function getIsClicked()
    {
        return \$this->isClicked;
    }

    /**
     * @param mixed \$isClicked
     */
    public function setIsClicked(\$isClicked): void
    {
        \$this->isClicked = \$isClicked;
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @param mixed \$lead
     */
    public function setLead(?Lead \$lead = null): void
    {
        \$this->lead = \$lead;
    }

    /**
     * @return mixed
     */
    public function getTrackingHash()
    {
        return \$this->trackingHash;
    }

    /**
     * @param mixed \$trackingHash
     */
    public function setTrackingHash(\$trackingHash): void
    {
        \$this->trackingHash = \$trackingHash;
    }

    /**
     * @return \\Mautic\\LeadBundle\\Entity\\LeadList
     */
    public function getList()
    {
        return \$this->list;
    }

    /**
     * @param mixed \$list
     */
    public function setList(\$list): void
    {
        \$this->list = \$list;
    }

    /**
     * @return mixed
     */
    public function getRetryCount()
    {
        return \$this->retryCount;
    }

    /**
     * @param mixed \$retryCount
     */
    public function setRetryCount(\$retryCount): void
    {
        \$this->retryCount = \$retryCount;
    }

    public function upRetryCount(): void
    {
        ++\$this->retryCount;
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
     * @return mixed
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
    public function getTokens()
    {
        return \$this->tokens;
    }

    /**
     * @param mixed \$tokens
     */
    public function setTokens(\$tokens): void
    {
        \$this->tokens = \$tokens;
    }

    /**
     * @return mixed
     */
    public function getClickCount()
    {
        return \$this->clickCount;
    }

    /**
     * @param mixed \$clickCount
     *
     * @return Stat
     */
    public function setClickCount(\$clickCount)
    {
        \$this->clickCount = \$clickCount;

        return \$this;
    }

    public function addClickDetails(\$details): void
    {
        \$this->clickDetails[] = \$details;

        ++\$this->clickCount;
    }

    /**
     * Up the sent count.
     *
     * @return Stat
     */
    public function upClickCount()
    {
        \$count            = (int) \$this->clickCount + 1;
        \$this->clickCount = \$count;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getLastClicked()
    {
        return \$this->lastClicked;
    }

    /**
     * @return Stat
     */
    public function setLastClicked(\\DateTime \$lastClicked)
    {
        \$this->lastClicked = \$lastClicked;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getClickDetails()
    {
        return \$this->clickDetails;
    }

    /**
     * @param mixed \$clickDetails
     *
     * @return Stat
     */
    public function setClickDetails(\$clickDetails)
    {
        \$this->clickDetails = \$clickDetails;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateRead()
    {
        return \$this->dateRead;
    }

    /**
     * @param \\DateTime \$dateRead
     *
     * @return Stat
     */
    public function setDateRead(\$dateRead)
    {
        \$this->dateRead = \$dateRead;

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
        return "@bundles/NotificationBundle/Entity/Stat.php";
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
        return new Source("", "@bundles/NotificationBundle/Entity/Stat.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Entity/Stat.php");
    }
}
