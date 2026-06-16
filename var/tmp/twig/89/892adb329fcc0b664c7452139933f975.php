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

/* @bundles/ChannelBundle/Model/MessageQueueModel.php */
class __TwigTemplate_fdbcdbc5edada81ff338a8869409dd7d extends Template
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

namespace Mautic\\ChannelBundle\\Model;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\ChannelBundle\\ChannelEvents;
use Mautic\\ChannelBundle\\Entity\\MessageQueue;
use Mautic\\ChannelBundle\\Event\\MessageQueueBatchProcessEvent;
use Mautic\\ChannelBundle\\Event\\MessageQueueEvent;
use Mautic\\ChannelBundle\\Event\\MessageQueueProcessEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<MessageQueue>
 */
class MessageQueueModel extends FormModel
{
    /**
     * @var string A default message reschedule interval
     */
    public const DEFAULT_RESCHEDULE_INTERVAL = \x27PT15M\x27;

    public function __construct(
        protected LeadModel \$leadModel,
        protected CompanyModel \$companyModel,
        CoreParametersHelper \$coreParametersHelper,
        EntityManagerInterface \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @return \\Mautic\\ChannelBundle\\Entity\\MessageQueueRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(MessageQueue::class);
    }

    /**
     * @param int    \$attempts
     * @param int    \$priority
     * @param mixed  \$messageQueue
     * @param string \$statTableName
     * @param string \$statContactColumn
     * @param string \$statSentColumn
     */
    public function processFrequencyRules(
        array &\$leads,
        \$channel,
        \$channelId,
        \$campaignEventId = null,
        \$attempts = 3,
        \$priority = MessageQueue::PRIORITY_NORMAL,
        \$messageQueue = null,
        \$statTableName = \x27email_stats\x27,
        \$statContactColumn = \x27lead_id\x27,
        \$statSentColumn = \x27date_sent\x27,
    ): array {
        \$leadIds = array_keys(\$leads);
        \$leadIds = array_combine(\$leadIds, \$leadIds);

        /** @var \\Mautic\\LeadBundle\\Entity\\FrequencyRuleRepository \$frequencyRulesRepo */
        \$frequencyRulesRepo     = \$this->em->getRepository(\\Mautic\\LeadBundle\\Entity\\FrequencyRule::class);
        \$defaultFrequencyNumber = \$this->coreParametersHelper->get(\$channel.\x27_frequency_number\x27);
        \$defaultFrequencyTime   = \$this->coreParametersHelper->get(\$channel.\x27_frequency_time\x27);

        \$dontSendTo = \$frequencyRulesRepo->getAppliedFrequencyRules(
            \$channel,
            \$leadIds,
            \$defaultFrequencyNumber,
            \$defaultFrequencyTime,
            \$statTableName,
            \$statContactColumn,
            \$statSentColumn
        );

        \$queuedContacts = [];
        foreach (\$dontSendTo as \$frequencyRuleMet) {
            // We only deal with date intervals here (no time intervals) so it\x27s safe to use \x27P\x27
            \$scheduleInterval = new \\DateInterval(\x27P1\x27.substr(\$frequencyRuleMet[\x27frequency_time\x27], 0, 1));
            if (\$messageQueue && isset(\$messageQueue[\$frequencyRuleMet[\x27lead_id\x27]])) {
                \$this->reschedule(\$messageQueue[\$frequencyRuleMet[\x27lead_id\x27]], \$scheduleInterval);
            } else {
                // Queue this message to be processed by frequency and priority
                \$this->queue(
                    [\$leads[\$frequencyRuleMet[\x27lead_id\x27]]],
                    \$channel,
                    \$channelId,
                    \$scheduleInterval,
                    \$attempts,
                    \$priority,
                    \$campaignEventId
                );
            }
            \$queuedContacts[\$frequencyRuleMet[\x27lead_id\x27]] = \$frequencyRuleMet[\x27lead_id\x27];
            unset(\$leads[\$frequencyRuleMet[\x27lead_id\x27]]);
        }

        return \$queuedContacts;
    }

    /**
     * Adds messages to the queue.
     *
     * @param array    \$leads
     * @param string   \$channel
     * @param int      \$channelId
     * @param int      \$maxAttempts
     * @param int      \$priority
     * @param int|null \$campaignEventId
     * @param array    \$options
     */
    public function queue(
        \$leads,
        \$channel,
        \$channelId,
        \\DateInterval \$scheduledInterval,
        \$maxAttempts = 1,
        \$priority = 1,
        \$campaignEventId = null,
        \$options = [],
    ): bool {
        \$messageQueues = [];

        \$scheduledDate = (new \\DateTime())->add(\$scheduledInterval);

        foreach (\$leads as \$lead) {
            \$leadId = (is_array(\$lead)) ? \$lead[\x27id\x27] : \$lead->getId();
            if (!empty(\$this->getRepository()->findMessage(\$channel, \$channelId, \$leadId))) {
                continue;
            }

            \$messageQueue = new MessageQueue();
            if (\$campaignEventId) {
                \$messageQueue->setEvent(\$this->em->getReference(\\Mautic\\CampaignBundle\\Entity\\Event::class, \$campaignEventId));
            }
            \$messageQueue->setChannel(\$channel);
            \$messageQueue->setChannelId(\$channelId);
            \$messageQueue->setDatePublished(new \\DateTime());
            \$messageQueue->setMaxAttempts(\$maxAttempts);
            \$messageQueue->setLead(
                (\$lead instanceof Lead) ? \$lead : \$this->em->getReference(Lead::class, \$leadId)
            );
            \$messageQueue->setPriority(\$priority);
            \$messageQueue->setScheduledDate(\$scheduledDate);
            \$messageQueue->setOptions(\$options);

            \$messageQueues[] = \$messageQueue;
        }

        if (\$messageQueues) {
            \$this->saveEntities(\$messageQueues);
            \$messageQueueRepository = \$this->getRepository();
            \$messageQueueRepository->detachEntities(\$messageQueues);
        }

        return true;
    }

    public function sendMessages(\$channel = null, \$channelId = null, int \$limit = 50): int
    {
        // Note when the process started for batch purposes
        \$processStarted = new \\DateTime();
        \$counter        = 0;

        foreach (\$this->getRepository()->getQueuedMessages(\$limit, \$processStarted, \$channel, \$channelId) as \$queue) {
            \$counter += \$this->processMessageQueue(\$queue);
            \$event   = \$queue->getEvent();

            if (\$event) {
                \$this->em->detach(\$event);
            }
            \$this->em->detach(\$queue);
        }

        return \$counter;
    }

    public function processMessageQueue(\$queue): int
    {
        if (!is_array(\$queue)) {
            if (!\$queue instanceof MessageQueue) {
                throw new \\InvalidArgumentException(\x27\$queue must be an instance of \x27.MessageQueue::class);
            }

            \$queue = [\$queue->getId() => \$queue];
        }

        \$counter   = 0;
        \$contacts  = [];
        \$byChannel = [];

        // Lead entities will not have profile fields populated due to the custom field use - therefore to optimize resources,
        // get a list of leads to fetch details all at once along with company details for dynamic email content, etc
        /** @var MessageQueue \$message */
        foreach (\$queue as \$message) {
            if (\$message->getLead()) {
                \$contacts[\$message->getId()] = \$message->getLead()->getId();
            }
        }
        if (!empty(\$contacts)) {
            \$contactData = \$this->leadModel->getRepository()->getContacts(\$contacts);
            foreach (\$contacts as \$messageId => \$contactId) {
                \$queue[\$messageId]->getLead()->setFields(\$contactData[\$contactId]);
            }
        }
        // Group queue by channel and channel ID - this make it possible for processing listeners to batch process such as
        // sending emails in batches to 3rd party transactional services via HTTP APIs
        foreach (\$queue as \$key => \$message) {
            if (MessageQueue::STATUS_SENT == \$message->getStatus()) {
                unset(\$queue[\$key]);
                continue;
            }

            \$messageChannel   = \$message->getChannel() ?? \x27\x27;
            \$messageChannelId = \$message->getChannelId();
            if (!\$messageChannelId) {
                \$messageChannelId = 0;
            }

            if (!isset(\$byChannel[\$messageChannel])) {
                \$byChannel[\$messageChannel] = [];
            }
            if (!isset(\$byChannel[\$messageChannel][\$messageChannelId])) {
                \$byChannel[\$messageChannel][\$messageChannelId] = [];
            }

            \$byChannel[\$messageChannel][\$messageChannelId][] = \$message;
        }

        // First try to batch process each channel
        foreach (\$byChannel as \$messageChannel => \$channelMessages) {
            foreach (\$channelMessages as \$messageChannelId => \$messages) {
                \$event  = new MessageQueueBatchProcessEvent(\$messages, \$messageChannel, \$messageChannelId);
                \$ignore = null;
                \$this->dispatchEvent(\x27process_batch_message_queue\x27, \$ignore, false, \$event);
            }
        }
        unset(\$byChannel);

        // Now check to see if the message was processed by the listener and if not
        // send it through a single process event listener
        foreach (\$queue as \$message) {
            if (!\$message->isProcessed()) {
                \$event = new MessageQueueProcessEvent(\$message);
                \$this->dispatchEvent(\x27process_message_queue\x27, \$message, false, \$event);
            }

            if (\$message->isSuccess()) {
                ++\$counter;
                \$message->setSuccess();
                \$message->setLastAttempt(new \\DateTime());
                \$message->setDateSent(new \\DateTime());
                \$message->setStatus(MessageQueue::STATUS_SENT);
            } elseif (\$message->isFailed()) {
                // Failure such as email delivery issue or something so retry in a short time
                \$this->reschedule(\$message, new \\DateInterval(self::DEFAULT_RESCHEDULE_INTERVAL));
            } // otherwise assume the listener did something such as rescheduling the message
        }

        // add listener
        \$this->saveEntities(\$queue);

        return \$counter;
    }

    /**
     * @param bool \$persist
     */
    public function reschedule(\$message, \\DateInterval \$rescheduleInterval, \$leadId = null, \$channel = null, \$channelId = null, \$persist = false): void
    {
        if (!\$message instanceof MessageQueue && \$leadId && \$channel && \$channelId) {
            \$message = \$this->getRepository()->findMessage(\$channel, \$channelId, \$leadId);
            \$persist = true;
        }

        if (!\$message) {
            return;
        }

        \$message->setAttempts(\$message->getAttempts() + 1);
        \$message->setLastAttempt(new \\DateTime());
        \$rescheduleTo = clone \$message->getScheduledDate();

        \$rescheduleTo->add(\$rescheduleInterval);
        \$message->setScheduledDate(\$rescheduleTo);
        \$message->setStatus(MessageQueue::STATUS_RESCHEDULED);

        if (\$persist) {
            \$this->saveEntity(\$message);
        }

        // Mark as processed for listeners
        \$message->setProcessed();
    }

    /**
     * @param array \$channelIds
     */
    public function getQueuedChannelCount(\$channel, \$channelIds = []): int
    {
        return \$this->getRepository()->getQueuedChannelCount(\$channel, \$channelIds);
    }

    /**
     * @param ?object \$entity
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        switch (\$action) {
            case \x27process_message_queue\x27:
                \$name = ChannelEvents::PROCESS_MESSAGE_QUEUE;
                break;
            case \x27process_batch_message_queue\x27:
                \$name = ChannelEvents::PROCESS_MESSAGE_QUEUE_BATCH;
                break;
            case \x27post_save\x27:
                \$name = ChannelEvents::MESSAGE_QUEUED;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new MessageQueueEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }
            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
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
        return "@bundles/ChannelBundle/Model/MessageQueueModel.php";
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
        return new Source("", "@bundles/ChannelBundle/Model/MessageQueueModel.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Model/MessageQueueModel.php");
    }
}
