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

/* @bundles/EmailBundle/Entity/Stat.php */
class __TwigTemplate_89ba7203ac651d2fbaa3dfe6add2135b extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadList;

class Stat
{
    /**
     * @var int Limit number of stored \x27openDetails\x27
     */
    public const MAX_OPEN_DETAILS = 1000;

    public const TABLE_NAME = \x27email_stats\x27;

    private ?string \$id = null;

    /**
     * @var Email|null
     */
    private \$email;

    /**
     * @var Lead|null
     */
    private \$lead;

    /**
     * @var string
     */
    private \$emailAddress;

    /**
     * @var LeadList|null
     */
    private \$list;

    /**
     * @var IpAddress|null
     */
    private \$ipAddress;

    private ?\\DateTimeInterface \$dateSent = null;

    /**
     * @var bool
     */
    private \$isRead = false;

    /**
     * @var bool
     */
    private \$isFailed = false;

    /**
     * @var bool
     */
    private \$viewedInBrowser = false;

    /**
     * @var \\DateTimeInterface|null
     */
    private \$dateRead;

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
     * @var Copy|null
     */
    private \$storedCopy;

    /**
     * @var int|null
     */
    private \$openCount = 0;

    private ?\\DateTimeInterface \$lastOpened = null;

    /**
     * @var array
     */
    private \$openDetails = [];

    /**
     * @var ArrayCollection|EmailReply[]
     */
    private \$replies;

    /**
     * @var array<string,mixed[]>
     */
    private \$changes = [];

    public function __construct()
    {
        \$this->replies = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(StatRepository::class)
            ->addIndex([\x27email_id\x27, \x27lead_id\x27], \x27stat_email_search\x27)
            ->addIndex([\x27lead_id\x27, \x27email_id\x27], \x27stat_email_search2\x27)
            ->addIndex([\x27is_failed\x27], \x27stat_email_failed_search\x27)
            ->addIndex([\x27is_read\x27, \x27date_sent\x27], \x27is_read_date_sent\x27)
            ->addIndex([\x27tracking_hash\x27], \x27stat_email_hash_search\x27)
            ->addIndex([\x27source\x27, \x27source_id\x27], \x27stat_email_source_search\x27)
            ->addIndex([\x27date_sent\x27], \x27email_date_sent\x27)
            ->addIndex([\x27date_read\x27, \x27lead_id\x27], \x27email_date_read_lead\x27)
            ->addIndex([\x27lead_id\x27, \x27date_sent\x27], \x27stat_email_lead_id_date_sent\x27)
            ->addIndex([\x27email_id\x27, \x27is_read\x27], \x27stat_email_email_id_is_read\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27email\x27, \x27Email\x27)
            ->inversedBy(\x27stats\x27)
            ->addJoinColumn(\x27email_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addLead(true, \x27SET NULL\x27);

        \$builder->createField(\x27emailAddress\x27, \x27string\x27)
            ->columnName(\x27email_address\x27)
            ->build();

        \$builder->createManyToOne(\x27list\x27, LeadList::class)
            ->addJoinColumn(\x27list_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addIpAddress(true);

        \$builder->createField(\x27dateSent\x27, \x27datetime\x27)
            ->columnName(\x27date_sent\x27)
            ->build();

        \$builder->createField(\x27isRead\x27, \x27boolean\x27)
            ->columnName(\x27is_read\x27)
            ->build();

        \$builder->createField(\x27isFailed\x27, \x27boolean\x27)
            ->columnName(\x27is_failed\x27)
            ->build();

        \$builder->createField(\x27viewedInBrowser\x27, \x27boolean\x27)
            ->columnName(\x27viewed_in_browser\x27)
            ->build();

        \$builder->createField(\x27dateRead\x27, \x27datetime\x27)
            ->columnName(\x27date_read\x27)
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

        \$builder->createManyToOne(\x27storedCopy\x27, Copy::class)
            ->addJoinColumn(\x27copy_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addNullableField(\x27openCount\x27, \x27integer\x27, \x27open_count\x27);

        \$builder->addNullableField(\x27lastOpened\x27, \x27datetime\x27, \x27last_opened\x27);

        \$builder->addNullableField(\x27openDetails\x27, \x27array\x27, \x27open_details\x27);

        \$builder->createOneToMany(\x27replies\x27, EmailReply::class)
            ->mappedBy(\x27stat\x27)
            ->fetchExtraLazy()
            ->cascadeAll()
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
                    \x27emailAddress\x27,
                    \x27ipAddress\x27,
                    \x27dateSent\x27,
                    \x27isRead\x27,
                    \x27isFailed\x27,
                    \x27dateRead\x27,
                    \x27retryCount\x27,
                    \x27source\x27,
                    \x27openCount\x27,
                    \x27lastOpened\x27,
                    \x27sourceId\x27,
                    \x27trackingHash\x27,
                    \x27viewedInBrowser\x27,
                    \x27lead\x27,
                    \x27email\x27,
                ]
            )
            ->build();
    }

    public function getDateRead(): ?\\DateTimeInterface
    {
        return \$this->dateRead;
    }

    public function setDateRead(?\\DateTimeInterface \$dateRead): void
    {
        \$dateRead = \$this->toDateTime(\$dateRead);
        \$this->addChange(\x27dateRead\x27, \$this->dateRead, \$dateRead);
        \$this->dateRead = \$dateRead;
    }

    public function getDateSent(): ?\\DateTimeInterface
    {
        return \$this->dateSent;
    }

    public function setDateSent(?\\DateTimeInterface \$dateSent): void
    {
        \$dateSent = \$this->toDateTime(\$dateSent);
        \$this->addChange(\x27dateSent\x27, \$this->dateSent, \$dateSent);
        \$this->dateSent = \$dateSent;
    }

    /**
     * @return Email|null
     */
    public function getEmail()
    {
        return \$this->email;
    }

    public function setEmail(?Email \$email = null): void
    {
        \$this->email = \$email;
    }

    public function getId(): ?string
    {
        return \$this->id;
    }

    /**
     * @return IpAddress|null
     */
    public function getIpAddress()
    {
        return \$this->ipAddress;
    }

    /**
     * @param IpAddress|null \$ip
     */
    public function setIpAddress(IpAddress \$ip): void
    {
        \$this->ipAddress = \$ip;
    }

    /**
     * @return bool
     */
    public function getIsRead()
    {
        return \$this->isRead;
    }

    /**
     * @return bool
     */
    public function isRead()
    {
        return \$this->getIsRead();
    }

    /**
     * @param bool \$isRead
     */
    public function setIsRead(\$isRead): void
    {
        \$this->addChange(\x27isRead\x27, \$this->isRead, \$isRead);
        \$this->isRead = \$isRead;
    }

    /**
     * @return Lead|null
     */
    public function getLead()
    {
        return \$this->lead;
    }

    public function setLead(?Lead \$lead = null): void
    {
        \$this->lead = \$lead;
    }

    /**
     * @return string|null
     */
    public function getTrackingHash()
    {
        return \$this->trackingHash;
    }

    /**
     * @param string|null \$trackingHash
     */
    public function setTrackingHash(\$trackingHash): void
    {
        \$this->trackingHash = \$trackingHash;
    }

    /**
     * @return LeadList|null
     */
    public function getList()
    {
        return \$this->list;
    }

    /**
     * @param LeadList|null \$list
     */
    public function setList(\$list): void
    {
        \$this->list = \$list;
    }

    /**
     * @return int
     */
    public function getRetryCount()
    {
        return \$this->retryCount;
    }

    /**
     * @param int \$retryCount
     */
    public function setRetryCount(\$retryCount): void
    {
        \$this->addChange(\x27retryCount\x27, \$this->retryCount, \$retryCount);
        \$this->retryCount = \$retryCount;
    }

    /**
     * Increase the retry count.
     */
    public function upRetryCount(): void
    {
        \$this->addChange(\x27retryCount\x27, \$this->retryCount, \$this->retryCount + 1);
        ++\$this->retryCount;
    }

    /**
     * @return bool
     */
    public function getIsFailed()
    {
        return \$this->isFailed;
    }

    /**
     * @param bool \$isFailed
     */
    public function setIsFailed(\$isFailed): void
    {
        \$this->addChange(\x27isFailed\x27, \$this->isFailed, \$isFailed);
        \$this->isFailed = \$isFailed;
    }

    /**
     * @return bool
     */
    public function isFailed()
    {
        return \$this->getIsFailed();
    }

    /**
     * @return string|null
     */
    public function getEmailAddress()
    {
        return \$this->emailAddress;
    }

    /**
     * @param string|null \$emailAddress
     */
    public function setEmailAddress(\$emailAddress): void
    {
        \$this->addChange(\x27emailAddress\x27, \$this->emailAddress, \$emailAddress);
        \$this->emailAddress = \$emailAddress;
    }

    /**
     * @return bool
     */
    public function getViewedInBrowser()
    {
        return \$this->viewedInBrowser;
    }

    /**
     * @param bool \$viewedInBrowser
     */
    public function setViewedInBrowser(\$viewedInBrowser): void
    {
        \$this->addChange(\x27viewedInBrowser\x27, \$this->viewedInBrowser, \$viewedInBrowser);
        \$this->viewedInBrowser = \$viewedInBrowser;
    }

    /**
     * @return string|null
     */
    public function getSource()
    {
        return \$this->source;
    }

    /**
     * @param string|null \$source
     */
    public function setSource(\$source): void
    {
        \$this->addChange(\x27source\x27, \$this->source, \$source);
        \$this->source = \$source;
    }

    /**
     * @return int|null
     */
    public function getSourceId()
    {
        return \$this->sourceId;
    }

    /**
     * @param int|null \$sourceId
     */
    public function setSourceId(\$sourceId): void
    {
        \$this->addChange(\x27sourceId\x27, \$this->sourceId, (int) \$sourceId);
        \$this->sourceId = (int) \$sourceId;
    }

    /**
     * @return array|null
     */
    public function getTokens()
    {
        return \$this->tokens;
    }

    public function setTokens(array \$tokens): void
    {
        \$this->tokens = \$tokens;
    }

    /**
     * @return int
     */
    public function getOpenCount()
    {
        return \$this->openCount;
    }

    /**
     * @param int \$openCount
     *
     * @return Stat
     */
    public function setOpenCount(\$openCount)
    {
        \$this->addChange(\x27openCount\x27, \$this->openCount, \$openCount);
        \$this->openCount = \$openCount;

        return \$this;
    }

    /**
     * @param string \$details
     */
    public function addOpenDetails(\$details): void
    {
        if (self::MAX_OPEN_DETAILS > \$this->getOpenCount()) {
            \$this->openDetails[] = \$details;
        }

        ++\$this->openCount;
    }

    /**
     * Up the sent count.
     *
     * @return Stat
     */
    public function upOpenCount()
    {
        \$count = (int) \$this->openCount + 1;
        \$this->addChange(\x27openCount\x27, \$this->openCount, \$count);
        \$this->openCount = \$count;

        return \$this;
    }

    public function getLastOpened(): ?\\DateTimeInterface
    {
        return \$this->lastOpened;
    }

    public function setLastOpened(?\\DateTimeInterface \$lastOpened): self
    {
        \$lastOpened = \$this->toDateTime(\$lastOpened);
        \$this->addChange(\x27lastOpened\x27, \$this->lastOpened, \$lastOpened);
        \$this->lastOpened = \$lastOpened;

        return \$this;
    }

    /**
     * @return array
     */
    public function getOpenDetails()
    {
        return \$this->openDetails;
    }

    /**
     * @return Stat
     */
    public function setOpenDetails(array \$openDetails)
    {
        \$this->openDetails = \$openDetails;

        return \$this;
    }

    /**
     * @return Copy|null
     */
    public function getStoredCopy()
    {
        return \$this->storedCopy;
    }

    /**
     * @return Stat
     */
    public function setStoredCopy(Copy \$storedCopy)
    {
        \$this->storedCopy = \$storedCopy;

        return \$this;
    }

    /**
     * @return ArrayCollection|EmailReply[]
     */
    public function getReplies()
    {
        return \$this->replies;
    }

    public function addReply(EmailReply \$reply): void
    {
        \$this->addChange(\x27replyAdded\x27, false, true);
        \$this->replies[] = \$reply;
    }

    /**
     * @return array<string,mixed[]>
     */
    public function getChanges(): array
    {
        return \$this->changes;
    }

    /**
     * @param mixed \$currentValue
     * @param mixed \$newValue
     */
    private function addChange(string \$property, \$currentValue, \$newValue): void
    {
        if (\$currentValue === \$newValue) {
            return;
        }

        \$this->changes[\$property] = [\$currentValue, \$newValue];
    }

    /**
     * @param \\DateTime|\\DateTimeImmutable|null \$dateTime
     */
    private function toDateTime(\$dateTime): ?\\DateTime
    {
        return \$dateTime instanceof \\DateTimeImmutable ? \\DateTime::createFromImmutable(\$dateTime) : \$dateTime;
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
        return "@bundles/EmailBundle/Entity/Stat.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/Stat.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/Stat.php");
    }
}
