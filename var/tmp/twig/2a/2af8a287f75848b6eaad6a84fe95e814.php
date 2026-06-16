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

/* @bundles/ChannelBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_c1b8cafbcf8bbdc6f371a1152d03a49c extends Template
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

declare(strict_types=1);

namespace Mautic\\ChannelBundle\\EventListener;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\PendingEvent;
use Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event\\ActionAccessor;
use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CampaignBundle\\Executioner\\Dispatcher\\ActionDispatcher;
use Mautic\\CampaignBundle\\Executioner\\Exception\\NoContactsFoundException;
use Mautic\\ChannelBundle\\ChannelEvents;
use Mautic\\ChannelBundle\\Form\\Type\\MessageSendType;
use Mautic\\ChannelBundle\\Model\\MessageModel;
use Mautic\\ChannelBundle\\PreferenceBuilder\\PreferenceBuilder;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    private ?Event \$pseudoEvent = null;

    private ?ArrayCollection \$mmLogs = null;

    /**
     * @var mixed[]
     */
    private array \$messageChannels = [];

    public function __construct(
        private MessageModel \$messageModel,
        private ActionDispatcher \$actionDispatcher,
        private EventCollector \$eventCollector,
        private LoggerInterface \$logger,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD       => [\x27onCampaignBuild\x27, 0],
            ChannelEvents::ON_CAMPAIGN_BATCH_ACTION => [\x27onCampaignTriggerAction\x27, 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        \$channels  = \$this->messageModel->getChannels();
        \$decisions = [];
        foreach (\$channels as \$channel) {
            if (isset(\$channel[\x27campaignDecisionsSupported\x27])) {
                \$decisions = \$decisions + \$channel[\x27campaignDecisionsSupported\x27];
            }
        }

        \$action = [
            \x27label\x27                  => \x27mautic.channel.message.send.marketing.message\x27,
            \x27description\x27            => \x27mautic.channel.message.send.marketing.message.descr\x27,
            \x27batchEventName\x27         => ChannelEvents::ON_CAMPAIGN_BATCH_ACTION,
            \x27formType\x27               => MessageSendType::class,
            \x27channel\x27                => \x27channel.message\x27,
            \x27channelIdField\x27         => \x27marketingMessage\x27,
            \x27connectionRestrictions\x27 => [
                \x27target\x27 => [
                    \x27decision\x27 => \$decisions,
                ],
            ],
            \x27timelineTemplate\x27       => \x27@MauticChannel/SubscribedEvents/Timeline/index.html.twig\x27,
            \x27timelineTemplateVars\x27   => [
                \x27messageSettings\x27 => \$channels,
            ],
        ];
        \$event->addAction(\x27message.send\x27, \$action);
    }

    /**
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogNotProcessedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws \\ReflectionException
     */
    public function onCampaignTriggerAction(PendingEvent \$pendingEvent): void
    {
        \$this->pseudoEvent = clone \$pendingEvent->getEvent();
        \$this->pseudoEvent->setCampaign(\$pendingEvent->getEvent()->getCampaign());

        \$this->mmLogs    = \$pendingEvent->getPending();
        \$campaignEvent   = \$pendingEvent->getEvent();
        \$properties      = \$campaignEvent->getProperties();
        \$messageSettings = \$this->messageModel->getChannels();
        \$id              = (int) \$properties[\x27marketingMessage\x27];

        // Set channel for the event logs
        \$pendingEvent->setChannel(\x27channel.message\x27, \$id);

        if (!isset(\$this->messageChannels[\$id])) {
            \$this->messageChannels[\$id] = \$this->messageModel->getMessageChannels(\$id);
        }

        // organize into preferred channels
        \$preferenceBuilder = new PreferenceBuilder(\$this->mmLogs, \$this->pseudoEvent, \$this->messageChannels[\$id], \$this->logger);

        // Loop until we have no more channels
        \$priority           = 1;
        \$channelPreferences = \$preferenceBuilder->getChannelPreferences();

        while (\$priority <= count(\$this->messageChannels[\$id])) {
            foreach (\$channelPreferences as \$channel => \$preferences) {
                if (!isset(\$messageSettings[\$channel][\x27campaignAction\x27])) {
                    continue;
                }

                \$channelLogs = \$preferences->getLogsByPriority(\$priority);
                if (!\$channelLogs->count()) {
                    continue;
                }

                // Marketing messages mimick campaign actions so create a pseudo event
                \$this->pseudoEvent->setEventType(Event::TYPE_ACTION)
                    ->setType(\$messageSettings[\$channel][\x27campaignAction\x27]);

                \$successfullyExecuted = \$this->sendChannelMessage(\$channelLogs, \$channel, \$this->messageChannels[\$id][\$channel]);

                \$this->passExecutedLogs(\$pendingEvent, \$successfullyExecuted, \$preferenceBuilder);
            }
            ++\$priority;
        }

        // Remove logs from failures if they are also in successful logs
        // This handles Marketing Messages with multiple channels where one channel fails but another succeeds.
        \$this->removeSuccessfulFromFailures(\$pendingEvent);

        \$pendingEvent->failRemainingPending(\$this->translator->trans(\x27mautic.channel.message.failed\x27));
    }

    /**
     * @param string \$channel
     *
     * @return bool|ArrayCollection
     *
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogNotProcessedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws \\ReflectionException
     */
    private function sendChannelMessage(ArrayCollection \$logs, \$channel, array \$messageChannel)
    {
        /** @var ActionAccessor \$config */
        \$config = \$this->eventCollector->getEventConfig(\$this->pseudoEvent);

        // Set the property set as the channel ID with the message ID
        if (\$channelIdField = \$config->getChannelIdField()) {
            \$messageChannel[\x27properties\x27][\$channelIdField] = \$messageChannel[\x27channel_id\x27];
        }

        \$this->pseudoEvent->setProperties(\$messageChannel[\x27properties\x27]);

        // Dispatch the mimicked campaign action
        \$pendingEvent = new PendingEvent(\$config, \$this->pseudoEvent, \$logs);
        \$pendingEvent->setChannel(\x27campaign.event\x27, \$messageChannel[\x27channel_id\x27]);

        \$this->actionDispatcher->dispatchEvent(
            \$config,
            \$this->pseudoEvent,
            \$logs,
            \$pendingEvent
        );

        // Record the channel metadata mainly for debugging
        \$this->recordChannelMetadata(\$pendingEvent, \$channel);

        // Remove pseudo failures so we can try the next channel
        \$success = \$pendingEvent->getSuccessful();
        \$this->removePsuedoFailures(\$success);

        unset(\$pendingEvent);

        return \$success;
    }

    private function passExecutedLogs(PendingEvent \$pendingEvent, ArrayCollection \$logs, PreferenceBuilder \$channelPreferences): void
    {
        /** @var LeadEventLog \$log */
        foreach (\$logs as \$log) {
            // Remove those successfully executed from being processed again for lower priorities
            \$channelPreferences->removeLogFromAllChannels(\$log);

            // Find the Marketing Message log and pass it
            \$mmLog = \$pendingEvent->findLogByContactId(\$log->getLead()->getId());

            // Pass these for the MM campaign event
            \$pendingEvent->pass(\$mmLog);
        }
    }

    /**
     * @param ArrayCollection<int,LeadEventLog> \$success
     */
    private function removePsuedoFailures(ArrayCollection \$success): void
    {
        foreach (\$success as \$key => \$log) {
            if (!empty(\$log->getMetadata()[\x27failed\x27])) {
                \$success->remove(\$key);
            }
        }
    }

    private function removeSuccessfulFromFailures(PendingEvent \$pendingEvent): void
    {
        \$successfulKeys = \$pendingEvent->getSuccessful()->getKeys();
        foreach (\$successfulKeys as \$key) {
            if (\$pendingEvent->getFailures()->containsKey(\$key)) {
                \$pendingEvent->getFailures()->remove(\$key);
            }
        }
    }

    private function recordChannelMetadata(PendingEvent \$pendingEvent, string \$channel): void
    {
        /** @var LeadEventLog \$log */
        foreach (\$this->mmLogs as \$log) {
            try {
                \$channelLog = \$pendingEvent->findLogByContactId(\$log->getLead()->getId());

                if (\$metadata = \$channelLog->getMetadata()) {
                    \$log->appendToMetadata([\$channel => \$metadata]);
                }
            } catch (NoContactsFoundException) {
                continue;
            }
        }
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
        return "@bundles/ChannelBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/ChannelBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/ChannelBundle/EventListener/CampaignSubscriber.php");
    }
}
