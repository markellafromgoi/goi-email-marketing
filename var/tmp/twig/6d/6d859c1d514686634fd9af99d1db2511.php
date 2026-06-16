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

/* @bundles/ChannelBundle/Entity/MessageQueue.php */
class __TwigTemplate_94eaee645ba283de0ede29e5a701d61f extends Template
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

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\LeadBundle\\Entity\\Lead;

class MessageQueue
{
    public const STATUS_RESCHEDULED = \x27rescheduled\x27;

    public const STATUS_PENDING     = \x27pending\x27;

    public const STATUS_SENT        = \x27sent\x27;

    public const STATUS_CANCELLED   = \x27cancelled\x27;

    public const PRIORITY_NORMAL = 2;

    public const PRIORITY_HIGH   = 1;

    /**
     * @var string
     */
    private \$id;

    /**
     * @var string
     */
    private \$channel;

    private \$channelId;

    /**
     * @var Event|null
     */
    private \$event;

    /**
     * @var Lead
     */
    private \$lead;

    /**
     * @var int
     */
    private \$priority = 2;

    /**
     * @var int
     */
    private \$maxAttempts = 3;

    /**
     * @var int
     */
    private \$attempts = 0;

    /**
     * @var bool
     */
    private \$success = false;

    /**
     * @var string
     */
    private \$status = self::STATUS_PENDING;

    /**
     * @var \\DateTimeInterface
     **/
    private \$datePublished;

    /**
     * @var \\DateTimeInterface|null
     */
    private \$scheduledDate;

    /**
     * @var \\DateTimeInterface|null
     */
    private \$lastAttempt;

    /**
     * @var \\DateTimeInterface|null
     */
    private \$dateSent;

    private \$options = [];

    /**
     * Used by listeners to note if the message had been processed in bulk.
     *
     * @var bool
     */
    private \$processed = false;

    /**
     * Used by listeners to tell the event dispatcher the message needs to be retried in 15 minutes.
     *
     * @var bool
     */
    private \$failed = false;

    /**
     * @var bool
     */
    private \$metadataUpdated = false;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27message_queue\x27)
            ->setCustomRepositoryClass(MessageQueueRepository::class)
            ->addIndex([\x27status\x27], \x27message_status_search\x27)
            ->addIndex([\x27date_sent\x27], \x27message_date_sent\x27)
            ->addIndex([\x27scheduled_date\x27], \x27message_scheduled_date\x27)
            ->addIndex([\x27priority\x27], \x27message_priority\x27)
            ->addIndex([\x27success\x27], \x27message_success\x27)
            ->addIndex([\x27channel\x27, \x27channel_id\x27], \x27message_channel_search\x27)
            ->addIndex([\x27date_published\x27], \x27message_queue_date_published\x27);

        \$builder->addBigIntIdField();

        \$builder->addField(\x27channel\x27, \x27string\x27);
        \$builder->addNamedField(\x27channelId\x27, \x27integer\x27, \x27channel_id\x27);

        \$builder->createManyToOne(\x27event\x27, Event::class)
            ->addJoinColumn(\x27event_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->addLead(false, \x27CASCADE\x27, false);

        \$builder->createField(\x27priority\x27, \x27smallint\x27)
            ->columnName(\x27priority\x27)
            ->build();

        \$builder->createField(\x27maxAttempts\x27, \x27smallint\x27)
            ->columnName(\x27max_attempts\x27)
            ->build();

        \$builder->createField(\x27attempts\x27, \x27smallint\x27)
            ->columnName(\x27attempts\x27)
            ->build();

        \$builder->createField(\x27success\x27, \x27boolean\x27)
            ->columnName(\x27success\x27)
            ->build();

        \$builder->createField(\x27status\x27, \x27string\x27)
            ->columnName(\x27status\x27)
            ->build();

        \$builder->createField(\x27datePublished\x27, \x27datetime\x27)
            ->columnName(\x27date_published\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27scheduledDate\x27, \x27datetime\x27)
            ->columnName(\x27scheduled_date\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27lastAttempt\x27, \x27datetime\x27)
            ->columnName(\x27last_attempt\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27dateSent\x27, \x27datetime\x27)
            ->columnName(\x27date_sent\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27options\x27, \x27array\x27)
            ->nullable()
            ->build();
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @return int
     */
    public function getAttempts()
    {
        return \$this->attempts;
    }

    /**
     * @param int \$attempts
     */
    public function setAttempts(\$attempts): void
    {
        \$this->attempts = \$attempts;
    }

    /**
     * @return array
     */
    public function getOptions()
    {
        return \$this->options;
    }

    /**
     * @param array \$options
     */
    public function setOptions(\$options): void
    {
        \$this->options[] = \$options;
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
     */
    public function setChannel(\$channel): void
    {
        \$this->channel = \$channel;
    }

    /**
     * @return mixed
     */
    public function getChannelId()
    {
        return \$this->channelId;
    }

    /**
     * @param mixed \$channelId
     *
     * @return MessageQueue
     */
    public function setChannelId(\$channelId)
    {
        \$this->channelId = \$channelId;

        return \$this;
    }

    /**
     * @return Event|null
     */
    public function getEvent()
    {
        return \$this->event;
    }

    /**
     * @return MessageQueue
     */
    public function setEvent(Event \$event)
    {
        \$this->event = \$event;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDatePublished()
    {
        return \$this->datePublished;
    }

    /**
     * @param \\DateTime \$datePublished
     */
    public function setDatePublished(\$datePublished): void
    {
        \$this->datePublished = \$datePublished;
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
     */
    public function setDateSent(\$dateSent): void
    {
        \$this->dateSent = \$dateSent;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getLastAttempt()
    {
        return \$this->lastAttempt;
    }

    /**
     * @param \\DateTime \$lastAttempt
     */
    public function setLastAttempt(\$lastAttempt): void
    {
        \$this->lastAttempt = \$lastAttempt;
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    public function setLead(Lead \$lead): void
    {
        \$this->lead = \$lead;
    }

    /**
     * @return int
     */
    public function getMaxAttempts()
    {
        return \$this->maxAttempts;
    }

    /**
     * @param int \$maxAttempts
     */
    public function setMaxAttempts(\$maxAttempts): void
    {
        \$this->maxAttempts = \$maxAttempts;
    }

    /**
     * @return int
     */
    public function getPriority()
    {
        return \$this->priority;
    }

    /**
     * @param int \$priority
     */
    public function setPriority(\$priority): void
    {
        \$this->priority = \$priority;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getScheduledDate()
    {
        return \$this->scheduledDate;
    }

    /**
     * @param mixed \$scheduledDate
     */
    public function setScheduledDate(\$scheduledDate): void
    {
        \$this->scheduledDate = \$scheduledDate;
    }

    /**
     * @return string
     */
    public function getStatus()
    {
        return \$this->status;
    }

    /**
     * @param string \$status
     */
    public function setStatus(\$status): void
    {
        \$this->status = \$status;
    }

    /**
     * @return bool
     */
    public function getSuccess()
    {
        return \$this->success;
    }

    /**
     * @return bool
     */
    public function isSuccess()
    {
        return \$this->success;
    }

    /**
     * @param bool \$success
     */
    public function setSuccess(\$success = true): void
    {
        \$this->success = \$success;
    }

    /**
     * @return bool
     */
    public function isFailed()
    {
        return \$this->failed;
    }

    /**
     * @param bool \$failed
     *
     * @return MessageQueue
     */
    public function setFailed(\$failed = true)
    {
        \$this->failed = \$failed;

        return \$this;
    }

    /**
     * @return bool
     */
    public function isProcessed()
    {
        return \$this->processed;
    }

    /**
     * @param bool \$processed
     *
     * @return MessageQueue
     */
    public function setProcessed(\$processed = true)
    {
        \$this->processed = \$processed;

        return \$this;
    }

    /**
     * @return array|mixed
     */
    public function getMetadata()
    {
        return \$this->options[\x27metadata\x27] ?? [];
    }

    public function setMetadata(array \$metadata = []): void
    {
        \$this->metadataUpdated     = true;
        \$this->options[\x27metadata\x27] = \$metadata;
    }

    /**
     * @return bool
     */
    public function wasMetadataUpdated()
    {
        return \$this->metadataUpdated;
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
        return "@bundles/ChannelBundle/Entity/MessageQueue.php";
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
        return new Source("", "@bundles/ChannelBundle/Entity/MessageQueue.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Entity/MessageQueue.php");
    }
}
