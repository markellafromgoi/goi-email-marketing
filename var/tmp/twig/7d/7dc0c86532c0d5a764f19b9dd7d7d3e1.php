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

/* @bundles/NotificationBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_1b9d28f0048b1822499f0953de595f8a extends Template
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

namespace Mautic\\NotificationBundle\\EventListener;

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\PendingEvent;
use Mautic\\CoreBundle\\Event\\TokenReplacementEvent;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\DoNotContact as DoNotContactModel;
use Mautic\\NotificationBundle\\Api\\AbstractNotificationApi;
use Mautic\\NotificationBundle\\Entity\\Notification;
use Mautic\\NotificationBundle\\Event\\NotificationSendEvent;
use Mautic\\NotificationBundle\\Form\\Type\\MobileNotificationSendType;
use Mautic\\NotificationBundle\\Form\\Type\\NotificationSendType;
use Mautic\\NotificationBundle\\Model\\NotificationModel;
use Mautic\\NotificationBundle\\NotificationEvents;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Psr\\Http\\Message\\ResponseInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    /**
     * @var string
     */
    public const EVENT_ACTION_SEND_MOBILE_NOTIFICATION = \x27notification.send_mobile_notification\x27;

    /**
     * @var string
     */
    public const EVENT_ACTION_SEND_NOTIFICATION = \x27notification.send_notification\x27;

    /**
     * The maximum number of `include_player_ids` that can be sent within a single request.
     *
     * @var int
     */
    protected const MAX_PLAYER_IDS_PER_REQUEST = 2000;

    public function __construct(
        private IntegrationHelper \$integrationHelper,
        private NotificationModel \$notificationModel,
        private AbstractNotificationApi \$notificationApi,
        private EventDispatcherInterface \$dispatcher,
        private DoNotContactModel \$doNotContact,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD            => [\x27onCampaignBuild\x27, 0],
            NotificationEvents::ON_CAMPAIGN_BATCH_ACTION => [\x27onCampaignBatchAction\x27, 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        \$integration = \$this->integrationHelper->getIntegrationObject(\x27OneSignal\x27);

        if (!\$integration || false === \$integration->getIntegrationSettings()->getIsPublished()) {
            return;
        }

        \$features = \$integration->getSupportedFeatures();

        if (in_array(\x27mobile\x27, \$features)) {
            \$event->addAction(
                static::EVENT_ACTION_SEND_MOBILE_NOTIFICATION,
                [
                    \x27label\x27            => \x27mautic.notification.campaign.send_mobile_notification\x27,
                    \x27description\x27      => \x27mautic.notification.campaign.send_mobile_notification.tooltip\x27,
                    \x27batchEventName\x27   => NotificationEvents::ON_CAMPAIGN_BATCH_ACTION,
                    \x27formType\x27         => MobileNotificationSendType::class,
                    \x27formTypeOptions\x27  => [\x27update_select\x27 => \x27campaignevent_properties_notification\x27],
                    \x27formTheme\x27        => \x27@MauticNotification/FormTheme/NotificationSendList/_notificationsend_list_row.html.twig\x27,
                    \x27timelineTemplate\x27 => \x27@MauticNotification/SubscribedEvents/Timeline/index.html.twig\x27,
                    \x27channel\x27          => \x27mobile_notification\x27,
                    \x27channelIdField\x27   => \x27mobile_notification\x27,
                ]
            );
        }

        \$event->addAction(
            static::EVENT_ACTION_SEND_NOTIFICATION,
            [
                \x27label\x27            => \x27mautic.notification.campaign.send_notification\x27,
                \x27description\x27      => \x27mautic.notification.campaign.send_notification.tooltip\x27,
                \x27batchEventName\x27   => NotificationEvents::ON_CAMPAIGN_BATCH_ACTION,
                \x27formType\x27         => NotificationSendType::class,
                \x27formTypeOptions\x27  => [\x27update_select\x27 => \x27campaignevent_properties_notification\x27],
                \x27formTheme\x27        => \x27@MauticNotification/FormTheme/NotificationSendList/_notificationsend_list_row.html.twig\x27,
                \x27timelineTemplate\x27 => \x27@MauticNotification/SubscribedEvents/Timeline/index.html.twig\x27,
                \x27channel\x27          => \x27notification\x27,
                \x27channelIdField\x27   => \x27notification\x27,
            ]
        );
    }

    public function onCampaignBatchAction(PendingEvent \$event): void
    {
        if (!\$event->checkContext(static::EVENT_ACTION_SEND_NOTIFICATION) && !\$event->checkContext(static::EVENT_ACTION_SEND_MOBILE_NOTIFICATION)) {
            return;
        }

        \$notificationId = \$event->getEvent()->getProperties()[\x27notification\x27] ?? null;
        \$notification   = \$notificationId ? \$this->notificationModel->getEntity((int) \$notificationId) : null;

        if (!\$notification) {
            \$event->passAllWithError(\$this->translator->trans(\x27mautic.notification.campaign.failed.missing_entity\x27));

            return;
        }

        if (!\$notification->getIsPublished()) {
            \$event->passAllWithError(\$this->translator->trans(\x27mautic.notification.campaign.failed.unpublished\x27));

            return;
        }

        \$event->setChannel(\x27notification\x27, \$notification->getId());

        if (\$notification->getUrl()) {
            \$this->sendNotificationPerLead(\$notification, \$event);
        } else {
            \$this->sendNotificationsInBatches(\$notification, \$event);
        }
    }

    private function sendNotificationPerLead(Notification \$notification, PendingEvent \$event): void
    {
        foreach (\$event->getPending() as \$log) {
            if (!\$this->isLeadContactable(\$event, \$log)) {
                continue;
            }

            \$playerIds = \$this->getLeadPlayerIds(\$event, \$log);

            if (!\$playerIds) {
                continue;
            }

            \$sendNotification = \$this->buildNotificationToSend(\$notification, \$log->getLead());
            \$response         = \$this->notificationApi->sendNotification(\$playerIds, \$sendNotification);
            \$this->processResponse(\$response, \$event, \$log, \$notification, \$sendNotification);
        }
    }

    private function sendNotificationsInBatches(Notification \$notification, PendingEvent \$event): void
    {
        \$batches       = \$this->buildBatches(\$event, \$notification);
        \$processedLogs = [];

        foreach (\$batches as \$batch) {
            \$sendNotification = \$batch[\x27sendNotification\x27];
            \$playerIdsChunks  = array_chunk(\$batch[\x27playerIds\x27], static::MAX_PLAYER_IDS_PER_REQUEST, true);

            foreach (\$playerIdsChunks as \$playerIdsChunk) {
                \$playerIds = array_keys(\$playerIdsChunk);
                \$response  = \$this->notificationApi->sendNotification(\$playerIds, \$sendNotification);

                foreach (\$playerIdsChunk as \$log) {
                    if (!isset(\$processedLogs[\$log->getId()])) {
                        \$processedLogs[\$log->getId()] = \$log;
                        \$this->processResponse(\$response, \$event, \$log, \$notification, \$sendNotification);
                    }
                }
            }
        }
    }

    private function isLeadContactable(PendingEvent \$event, LeadEventLog \$log): bool
    {
        \$contactable = DoNotContact::IS_CONTACTABLE === \$this->doNotContact->isContactable(\$log->getLead(), \x27notification\x27);

        if (!\$contactable) {
            \$event->passWithError(\$log, \$this->translator->trans(\x27mautic.notification.campaign.failed.not_contactable\x27));
        }

        return \$contactable;
    }

    /**
     * @return string[]
     */
    private function getLeadPlayerIds(PendingEvent \$event, LeadEventLog \$log): array
    {
        \$playerIds = [];

        foreach (\$log->getLead()->getPushIDs() as \$pushID) {
            // Skip non-mobile PushIDs if this is a mobile event
            if (\$event->checkContext(static::EVENT_ACTION_SEND_MOBILE_NOTIFICATION) && !\$pushID->isMobile()) {
                continue;
            }

            // Skip mobile PushIDs if this is a non-mobile event
            if (\$event->checkContext(static::EVENT_ACTION_SEND_NOTIFICATION) && \$pushID->isMobile()) {
                continue;
            }

            \$playerIds[] = \$pushID->getPushID();
        }

        if (!\$playerIds) {
            \$event->passWithError(\$log, \$this->translator->trans(\x27mautic.notification.campaign.failed.not_subscribed\x27));
        }

        return \$playerIds;
    }

    private function buildNotificationToSend(Notification \$notification, Lead \$lead): Notification
    {
        [\$ignore, \$notification] = \$this->notificationModel->getTranslatedEntity(\$notification, \$lead);
        \\assert(\$notification instanceof Notification);

        /** @var TokenReplacementEvent \$tokenEvent */
        \$tokenEvent = \$this->dispatcher->dispatch(
            new TokenReplacementEvent(
                \$notification->getMessage(),
                \$lead,
                [\x27channel\x27 => [\x27notification\x27, \$notification->getId()]]
            ),
            NotificationEvents::TOKEN_REPLACEMENT
        );

        /** @var NotificationSendEvent \$sendEvent */
        \$sendEvent = \$this->dispatcher->dispatch(
            new NotificationSendEvent(\$tokenEvent->getContent(), \$notification->getHeading(), \$lead),
            NotificationEvents::NOTIFICATION_ON_SEND
        );

        if (\$url = \$notification->getUrl()) {
            \$url = \$this->notificationApi->convertToTrackedUrl(
                \$url,
                [
                    \x27notification\x27 => \$notification->getId(),
                    \x27lead\x27         => \$lead->getId(),
                ],
                \$notification
            );
        }

        // prevent rewrite notification entity
        \$sendNotification = clone \$notification;
        \$sendNotification->setUrl(\$url);
        \$sendNotification->setMessage(\$sendEvent->getMessage());
        \$sendNotification->setHeading(\$sendEvent->getHeading());

        return \$sendNotification;
    }

    private function processResponse(ResponseInterface \$response, PendingEvent \$event, LeadEventLog \$log, Notification \$notification, Notification \$sendNotification): void
    {
        // if for some reason the call failed, tell mautic to try again
        if (200 !== \$response->getStatusCode()) {
            \$event->fail(\$log, sprintf(\x27%s (%s)\x27, (string) \$response->getBody(), \$response->getStatusCode()));

            return;
        }

        \$this->notificationModel->createStatEntry(\$notification, \$log->getLead(), \x27campaign.event\x27, \$event->getEvent()->getId());
        \$this->notificationModel->getRepository()->upCount(\$notification->getId());

        \$result = [
            \x27status\x27  => \x27mautic.notification.timeline.status.delivered\x27,
            \x27type\x27    => \x27mautic.notification.notification\x27,
            \x27id\x27      => \$notification->getId(),
            \x27name\x27    => \$notification->getName(),
            \x27heading\x27 => \$sendNotification->getHeading(),
            \x27content\x27 => \$sendNotification->getMessage(),
        ];
        \$log->appendToMetadata(\$result);
        \$event->pass(\$log);
    }

    /**
     * @return array<string,mixed[]>
     */
    private function buildBatches(PendingEvent \$event, Notification \$notification): array
    {
        \$batches = [];

        foreach (\$event->getPending() as \$log) {
            if (!\$this->isLeadContactable(\$event, \$log)) {
                continue;
            }

            \$playerIds = \$this->getLeadPlayerIds(\$event, \$log);

            if (!\$playerIds) {
                continue;
            }

            \$sendNotification = \$this->buildNotificationToSend(\$notification, \$log->getLead());
            \$uniqueKey        = md5(sprintf(\x27[%s][%s]\x27, \$sendNotification->getHeading(), \$sendNotification->getMessage()));

            if (!isset(\$batches[\$uniqueKey])) {
                \$batches[\$uniqueKey] = [
                    \x27sendNotification\x27 => \$sendNotification,
                    \x27playerIds\x27        => [],
                ];
            }

            foreach (\$playerIds as \$playerId) {
                \$batches[\$uniqueKey][\x27playerIds\x27][\$playerId] = \$log;
            }
        }

        return \$batches;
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
        return "@bundles/NotificationBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/NotificationBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/NotificationBundle/EventListener/CampaignSubscriber.php");
    }
}
