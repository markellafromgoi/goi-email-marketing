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

/* @bundles/CampaignBundle/Entity/LeadEventLog.php */
class __TwigTemplate_0dcf26f78b5c2a982967beb4444dbc12 extends Template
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

namespace Mautic\\CampaignBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\CoreBundle\\Entity\\OptimisticLockInterface;
use Mautic\\CoreBundle\\Entity\\OptimisticLockTrait;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\Lead as LeadEntity;

class LeadEventLog implements ChannelInterface, OptimisticLockInterface
{
    use OptimisticLockTrait;

    public const TABLE_NAME = \x27campaign_lead_event_log\x27;

    /**
     * @var string|null
     */
    private \$id;

    /**
     * @var Event
     */
    private \$event;

    /**
     * @var LeadEntity
     */
    private \$lead;

    /**
     * @var Campaign|null
     */
    private \$campaign;

    /**
     * @var IpAddress|null
     */
    private \$ipAddress;

    /**
     * @var \\DateTimeInterface|null
     **/
    private \$dateTriggered;

    /**
     * @var bool
     */
    private \$isScheduled = false;

    /**
     * @var \\DateTimeInterface|null
     */
    private \$triggerDate;

    /**
     * @var bool
     */
    private \$systemTriggered = false;

    /**
     * @var array
     */
    private \$metadata = [];

    /**
     * @var bool|null
     */
    private \$nonActionPathTaken = false;

    /**
     * @var string|null
     */
    private \$channel;

    /**
     * @var int|null
     */
    private \$channelId;

    /**
     * @var bool|null
     */
    private \$previousScheduledState;

    /**
     * @var int
     */
    private \$rotation = 1;

    /**
     * @var FailedLeadEventLog|null
     */
    private \$failedLog;

    /**
     * Subscribers can fail log with custom reschedule interval.
     *
     * @var \\DateInterval|null
     */
    private \$rescheduleInterval;

    private ?\\DateTime \$dateQueued = null;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(LeadEventLogRepository::class)
            ->addIndex([\x27is_scheduled\x27, \x27lead_id\x27], \x27campaign_event_upcoming_search\x27)
            ->addIndex([\x27campaign_id\x27, \x27is_scheduled\x27, \x27trigger_date\x27], \x27campaign_event_schedule_counts\x27)
            ->addIndex([\x27date_triggered\x27], \x27campaign_date_triggered\x27)
            ->addIndex([\x27lead_id\x27, \x27campaign_id\x27, \x27rotation\x27], \x27campaign_leads\x27)
            ->addIndex([\x27channel\x27, \x27channel_id\x27, \x27lead_id\x27], \x27campaign_log_channel\x27)
            ->addIndex([\x27campaign_id\x27, \x27event_id\x27, \x27date_triggered\x27], \x27campaign_actions\x27)
            ->addIndex([\x27campaign_id\x27, \x27date_triggered\x27, \x27event_id\x27, \x27non_action_path_taken\x27], \x27campaign_stats\x27)
            ->addIndex([\x27trigger_date\x27], \x27campaign_trigger_date_order\x27)
            ->addIndex([\x27is_scheduled\x27, \x27event_id\x27, \x27trigger_date\x27], \x27idx_scheduled_events\x27)
            ->addUniqueConstraint([\x27event_id\x27, \x27lead_id\x27, \x27rotation\x27], \x27campaign_rotation\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27event\x27, \x27Event\x27)
            ->inversedBy(\x27log\x27)
            ->addJoinColumn(\x27event_id\x27, \x27id\x27, false, false)
            ->build();

        \$builder->addLead(false, \x27CASCADE\x27);

        \$builder->addField(\x27rotation\x27, \x27integer\x27);

        \$builder->createManyToOne(\x27campaign\x27, \x27Campaign\x27)
            ->addJoinColumn(\x27campaign_id\x27, \x27id\x27)
            ->build();

        \$builder->addIpAddress(true);

        \$builder->createField(\x27dateTriggered\x27, \x27datetime\x27)
            ->columnName(\x27date_triggered\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27isScheduled\x27, \x27boolean\x27)
            ->columnName(\x27is_scheduled\x27)
            ->build();

        \$builder->createField(\x27triggerDate\x27, \x27datetime\x27)
            ->columnName(\x27trigger_date\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27systemTriggered\x27, \x27boolean\x27)
            ->columnName(\x27system_triggered\x27)
            ->build();

        \$builder->createField(\x27metadata\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27channel\x27, \x27string\x27)
                ->nullable()
                ->build();

        \$builder->addNamedField(\x27channelId\x27, \x27integer\x27, \x27channel_id\x27, true);

        \$builder->addNullableField(\x27nonActionPathTaken\x27, \x27boolean\x27, \x27non_action_path_taken\x27);

        \$builder->createOneToOne(\x27failedLog\x27, \x27FailedLeadEventLog\x27)
            ->mappedBy(\x27log\x27)
            ->fetchExtraLazy()
            ->cascadeAll()
            ->build();

        \$builder->createField(\x27dateQueued\x27, Types::DATETIME_MUTABLE)
            ->columnName(\x27date_queued\x27)
            ->nullable()
            ->build();

        self::addVersionField(\$builder);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27campaignEventLog\x27)
            ->addProperties(
                [
                    \x27ipAddress\x27,
                    \x27dateTriggered\x27,
                    \x27isScheduled\x27,
                    \x27triggerDate\x27,
                    \x27metadata\x27,
                    \x27nonActionPathTaken\x27,
                    \x27channel\x27,
                    \x27channelId\x27,
                    \x27rotation\x27,
                ]
            )

            // Add standalone groups
            ->setGroupPrefix(\x27campaignEventStandaloneLog\x27)
            ->addProperties(
                [
                    \x27event\x27,
                    \x27lead\x27,
                    \x27campaign\x27,
                    \x27ipAddress\x27,
                    \x27dateTriggered\x27,
                    \x27isScheduled\x27,
                    \x27triggerDate\x27,
                    \x27metadata\x27,
                    \x27nonActionPathTaken\x27,
                    \x27channel\x27,
                    \x27channelId\x27,
                    \x27rotation\x27,
                ]
            )
            ->build();
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getDateTriggered()
    {
        return \$this->dateTriggered;
    }

    /**
     * @return \$this
     */
    public function setDateTriggered(?\\DateTimeInterface \$dateTriggered = null)
    {
        \$this->dateTriggered = \$dateTriggered;
        if (null !== \$dateTriggered) {
            \$this->setIsScheduled(false);
        }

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
     * @return \$this
     */
    public function setIpAddress(IpAddress \$ipAddress)
    {
        \$this->ipAddress = \$ipAddress;

        return \$this;
    }

    /**
     * @return LeadEntity|null
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @return \$this
     */
    public function setLead(LeadEntity \$lead)
    {
        \$this->lead = \$lead;

        return \$this;
    }

    /**
     * @return Event|null
     */
    public function getEvent()
    {
        return \$this->event;
    }

    /***
     * @param \$event
     *
     * @return \$this
     */
    public function setEvent(Event \$event)
    {
        \$this->event = \$event;

        if (!\$this->campaign) {
            \$this->setCampaign(\$event->getCampaign());
        }

        return \$this;
    }

    /**
     * @return bool
     */
    public function getIsScheduled()
    {
        return \$this->isScheduled;
    }

    /**
     * @param bool \$isScheduled
     *
     * @return \$this
     */
    public function setIsScheduled(\$isScheduled)
    {
        if (null === \$this->previousScheduledState) {
            \$this->previousScheduledState = \$this->isScheduled;
        }

        \$this->isScheduled = \$isScheduled;

        return \$this;
    }

    /**
     * If isScheduled was changed, this will have the previous state.
     *
     * @return bool|null
     */
    public function getPreviousScheduledState()
    {
        return \$this->previousScheduledState;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getTriggerDate()
    {
        return \$this->triggerDate;
    }

    /**
     * @return \$this
     */
    public function setTriggerDate(?\\DateTimeInterface \$triggerDate = null, ?string \$note = null)
    {
        \$this->triggerDate = \$triggerDate;
        \$this->setIsScheduled(true);
        \$this->logTriggerDateChange(\$triggerDate, \$note);

        return \$this;
    }

    private function logTriggerDateChange(?\\DateTimeInterface \$newTriggerDate, ?string \$note): void
    {
        \$this->metadata[\x27triggerDateLog\x27] ??= [];
        \$this->metadata[\x27triggerDateLog\x27][] = [
            \x27date\x27      => (new \\DateTime())->format(DateTimeHelper::FORMAT_DB),
            \x27changedTo\x27 => \$newTriggerDate ? \$newTriggerDate->format(DateTimeHelper::FORMAT_DB) : null,
            \x27note\x27      => \$note,
        ];
    }

    /**
     * @return Campaign|null
     */
    public function getCampaign()
    {
        return \$this->campaign;
    }

    /**
     * @return \$this
     */
    public function setCampaign(Campaign \$campaign)
    {
        \$this->campaign = \$campaign;

        return \$this;
    }

    /**
     * @return bool
     */
    public function getSystemTriggered()
    {
        return \$this->systemTriggered;
    }

    /**
     * @param bool \$systemTriggered
     *
     * @return \$this
     */
    public function setSystemTriggered(\$systemTriggered)
    {
        \$this->systemTriggered = \$systemTriggered;

        return \$this;
    }

    /**
     * @return bool
     */
    public function getNonActionPathTaken()
    {
        return \$this->nonActionPathTaken;
    }

    /**
     * @param bool \$nonActionPathTaken
     *
     * @return \$this
     */
    public function setNonActionPathTaken(\$nonActionPathTaken)
    {
        \$this->nonActionPathTaken = \$nonActionPathTaken;

        return \$this;
    }

    /**
     * @return mixed[]|null
     */
    public function getMetadata()
    {
        return \$this->metadata;
    }

    /**
     * @param mixed[] \$metadata
     */
    public function appendToMetadata(\$metadata): void
    {
        if (!is_array(\$metadata)) {
            // Assumed output for timeline BC for <2.14
            \$metadata = [\x27timeline\x27 => \$metadata];
        }

        \$this->metadata = array_merge(\$this->metadata, \$metadata);
    }

    /**
     * @param mixed[] \$metadata
     *
     * @return \$this
     */
    public function setMetadata(\$metadata)
    {
        if (!is_array(\$metadata)) {
            // Assumed output for timeline
            \$metadata = [\x27timeline\x27 => \$metadata];
        }

        \$this->metadata = \$metadata;

        return \$this;
    }

    /**
     * @return string|null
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
     * @return int|null
     */
    public function getChannelId()
    {
        return \$this->channelId;
    }

    /**
     * @param int|null \$channelId
     */
    public function setChannelId(\$channelId): void
    {
        \$this->channelId = \$channelId;
    }

    /**
     * @return int|null
     */
    public function getRotation()
    {
        return \$this->rotation;
    }

    /**
     * @param int \$rotation
     *
     * @return LeadEventLog
     */
    public function setRotation(\$rotation)
    {
        \$this->rotation = (int) \$rotation;

        return \$this;
    }

    /**
     * @return FailedLeadEventLog|null
     */
    public function getFailedLog()
    {
        return \$this->failedLog;
    }

    /**
     * @return \$this
     */
    public function setFailedLog(?FailedLeadEventLog \$log = null)
    {
        \$this->failedLog = \$log;

        return \$this;
    }

    public function isFailed(): bool
    {
        \$log = \$this->getFailedLog();

        return !empty(\$log);
    }

    public function isSuccess(): bool
    {
        return !\$this->isFailed();
    }

    public function setRescheduleInterval(?\\DateInterval \$interval): void
    {
        \$this->rescheduleInterval = \$interval;
    }

    public function getRescheduleInterval(): ?\\DateInterval
    {
        return \$this->rescheduleInterval;
    }

    public function getDateQueued(): ?\\DateTime
    {
        return \$this->dateQueued;
    }

    public function setDateQueued(?\\DateTime \$dateQueued): LeadEventLog
    {
        \$this->dateQueued = \$dateQueued;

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
        return "@bundles/CampaignBundle/Entity/LeadEventLog.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/LeadEventLog.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/LeadEventLog.php");
    }
}
