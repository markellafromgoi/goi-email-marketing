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

/* @bundles/CampaignBundle/EventListener/CampaignEventSubscriber.php */
class __TwigTemplate_e941c9b8aa544d17ce0ed266cbfcc983 extends Template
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

namespace Mautic\\CampaignBundle\\EventListener;

use Doctrine\\DBAL\\Exception;
use Doctrine\\ORM\\OptimisticLockException;
use Doctrine\\ORM\\ORMException;
use Doctrine\\ORM\\TransactionRequiredException;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\EventRepository;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Event\\CampaignEvent;
use Mautic\\CampaignBundle\\Event\\EventPreview;
use Mautic\\CampaignBundle\\Event\\ExecutedEvent;
use Mautic\\CampaignBundle\\Event\\FailedEvent;
use Mautic\\CampaignBundle\\Event\\NotifyOfFailureEvent;
use Mautic\\CampaignBundle\\Event\\NotifyOfUnpublishEvent;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CampaignBundle\\Model\\Exceptions\\CampaignAlreadyUnpublishedException;
use Mautic\\CampaignBundle\\Model\\Exceptions\\CampaignVersionMismatchedException;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignEventSubscriber implements EventSubscriberInterface
{
    public const LOOPS_TO_FAIL = 100;

    private const MINIMUM_CONTACTS_FOR_DISABLE = 100;
    private const DISABLE_CAMPAIGN_THRESHOLD   = 0.35;

    public function __construct(
        private EventRepository \$eventRepository,
        private CampaignModel \$campaignModel,
        private LeadEventLogRepository \$leadEventLogRepository,
        private EventDispatcherInterface \$eventDispatcher,
        private DateHelper \$dateHelper,
    ) {
    }

    /**
     * Get the subscribed events for this listener.
     *
     * @return array<string,mixed>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_PRE_SAVE        => [\x27onCampaignPreSave\x27, 0],
            CampaignEvents::ON_EVENT_FAILED          => [\x27onEventFailed\x27, 0],
            CampaignEvents::ON_EVENT_EXECUTED        => [\x27onEventExecuted\x27, 0],
            EventPreview::class                      => [\x27onEventPreviewRequest\x27, 0],
        ];
    }

    /**
     * Reset all campaign event failed_count\x27s
     * to 0 when the campaign is published.
     */
    public function onCampaignPreSave(CampaignEvent \$event): void
    {
        \$campaign = \$event->getCampaign();
        \$changes  = \$campaign->getChanges();

        if (array_key_exists(\x27isPublished\x27, \$changes)) {
            [\$actual, \$inMemory] = \$changes[\x27isPublished\x27];

            // If we\x27re publishing the campaign
            if (false === \$actual && true === \$inMemory) {
                \$this->eventRepository->resetFailedCountsForEventsInCampaign(\$campaign);
            }
        }
    }

    /**
     * Process the FailedEvent event. Notifies users and checks
     * failed thresholds to notify CS and/or disable the campaign.
     *
     * @throws Exception
     * @throws ORMException
     * @throws OptimisticLockException
     * @throws TransactionRequiredException
     */
    public function onEventFailed(FailedEvent \$event): void
    {
        \$log                  = \$event->getLog();
        \$failedEvent          = \$log->getEvent();
        \$campaign             = \$failedEvent->getCampaign();
        \$lead                 = \$log->getLead();
        \$countFailedLeadEvent = \$this->eventRepository->getFailedCountLeadEvent(\$lead->getId(), \$failedEvent->getId());

        // Do not increase if under LOOPS_TO_FAIL || Do not increase twice
        if ((\$countFailedLeadEvent < self::LOOPS_TO_FAIL) || (\$countFailedLeadEvent > self::LOOPS_TO_FAIL
                && \$this->leadEventLogRepository->isLastFailed(\$lead->getId(), \$failedEvent->getId())
        )) {
            return;
        }
        // Increase if LOOPS_TO_FAIL or last success
        \$failedCount   = \$this->eventRepository->incrementFailedCount(\$failedEvent);
        \$contactCount  = \$campaign->getLeads()->count();
        \$failedPercent = \$contactCount ? (\$failedCount / \$contactCount) : 1;

        if (\$this->eventDispatcher->hasListeners(CampaignEvents::ON_CAMPAIGN_FAILURE_NOTIFY)) {
            \$this->eventDispatcher->dispatch(
                new NotifyOfFailureEvent(\$lead, \$failedEvent),
                CampaignEvents::ON_CAMPAIGN_FAILURE_NOTIFY
            );
        }

        if (\$contactCount >= self::MINIMUM_CONTACTS_FOR_DISABLE
            && \$failedPercent >= self::DISABLE_CAMPAIGN_THRESHOLD
            // Trigger only if published, if unpublished, do not trigger further notifications
            && \$campaign->isPublished()) {
            try {
                \$this->campaignModel->transactionalCampaignUnPublish(\$campaign);
            } catch (CampaignAlreadyUnpublishedException|CampaignVersionMismatchedException) {
                return;
            }

            if (\$this->eventDispatcher->hasListeners(CampaignEvents::ON_CAMPAIGN_UNPUBLISH_NOTIFY)) {
                \$this->eventDispatcher->dispatch(
                    new NotifyOfUnpublishEvent(\$failedEvent),
                    CampaignEvents::ON_CAMPAIGN_UNPUBLISH_NOTIFY
                );
            }
        }
    }

    /**
     * Check the fail log if the lead is recorded there. If yes it decrease the failed count. It prevents counting
     * the same failure twice.
     *
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function onEventExecuted(ExecutedEvent \$event): void
    {
        \$log                  = \$event->getLog();
        \$executedEvent        = \$log->getEvent();
        \$lead                 = \$log->getLead();
        \$leadId               = (\$lead->getId() > 0) ? \$lead->getId() : \$lead->deletedId;

        \$countFailedLeadEvent = \$this->eventRepository->getFailedCountLeadEvent(\$leadId, \$executedEvent->getId());
        // Decrease if success event and last failed
        if (!\$this->leadEventLogRepository->isLastFailed(\$leadId, \$executedEvent->getId())
            || \$countFailedLeadEvent < self::LOOPS_TO_FAIL
        ) {
            // Do not decrease if under LOOPS_TO_FAIL or last success
            return;
        }
        // Decrease if last failed and over the LOOPS_TO_FAIL
        \$this->eventRepository->decreaseFailedCount(\$executedEvent);
    }

    public function onEventPreviewRequest(EventPreview \$eventPreview): void
    {
        \$logStats = \$this->leadEventLogRepository->getEventLogStats(\$eventPreview->event->getId());

        if (\$logStats->firstExecutionDate && \$logStats->lastExecutionDate) {
            \$firstExecutionDate = new DateTimeHelper(\$logStats->firstExecutionDate);
            \$lastExecutionDate  = new DateTimeHelper(\$logStats->lastExecutionDate);

            \$eventPreview->addEventStat(
                key: \x27first_execution_date\x27,
                value: \$this->dateHelper->toText(\$firstExecutionDate->toLocalString()),
                tooltip: \$firstExecutionDate->toLocalString()
            );
            \$eventPreview->addEventStat(
                key: \x27last_execution_date\x27,
                value: \$this->dateHelper->toText(\$lastExecutionDate->toLocalString()),
                tooltip: \$lastExecutionDate->toLocalString()
            );
        }
        \$eventPreview->addEventStat(\x27total_executions\x27, \$logStats->totalExecutions);
        if (\$eventPreview->isCampaignRestartAllowed()) {
            \$eventPreview->addEventStat(\x27unique_executions\x27, \$logStats->uniqueExecutions);
            \$eventPreview->addEventStat(\x27max_rotations\x27, \$logStats->maxRotations);
        }
        \$eventPreview->addEventStat(\x27pending_executions\x27, \$logStats->pendingExecutions);

        if (in_array(\$eventPreview->event->getEventType(), [\x27condition\x27, \x27decision\x27])) {
            \$eventPreview->addEventStat(\x27negative_path_count\x27, \$logStats->negativePathCount);
            \$eventPreview->addEventStat(\x27positive_path_count\x27, \$logStats->positivePathCount);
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
        return "@bundles/CampaignBundle/EventListener/CampaignEventSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/CampaignEventSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/CampaignEventSubscriber.php");
    }
}
