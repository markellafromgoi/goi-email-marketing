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

/* @bundles/CampaignBundle/Executioner/Dispatcher/LegacyEventDispatcher.php */
class __TwigTemplate_abd6e33df383d53b8aeb95c7c10c0bb8 extends Template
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

namespace Mautic\\CampaignBundle\\Executioner\\Dispatcher;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Event\\CampaignDecisionEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\CampaignBundle\\Event\\DecisionEvent;
use Mautic\\CampaignBundle\\Event\\EventArrayTrait;
use Mautic\\CampaignBundle\\Event\\ExecutedBatchEvent;
use Mautic\\CampaignBundle\\Event\\ExecutedEvent;
use Mautic\\CampaignBundle\\Event\\FailedEvent;
use Mautic\\CampaignBundle\\Event\\PendingEvent;
use Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event\\AbstractEventAccessor;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\EventScheduler;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

/**
 * @deprecated 2.13.0 to be removed in 3.0; BC support for old listeners
 */
class LegacyEventDispatcher
{
    use EventArrayTrait;

    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private EventScheduler \$scheduler,
        private LoggerInterface \$logger,
        private ContactTracker \$contactTracker,
    ) {
    }

    public function dispatchCustomEvent(
        AbstractEventAccessor \$config,
        ArrayCollection \$logs,
        \$wasBatchProcessed,
        PendingEvent \$pendingEvent,
    ): void {
        \$settings = \$config->getConfig();

        if (!isset(\$settings[\x27eventName\x27]) && !isset(\$settings[\x27callback\x27])) {
            // Bad plugin but only fail if the new event didn\x27t already process the log
            if (!\$wasBatchProcessed) {
                \$pendingEvent->failAll(\x27Invalid event configuration\x27);
            }

            return;
        }

        \$rescheduleFailures = new ArrayCollection();

        /** @var LeadEventLog \$log */
        foreach (\$logs as \$log) {
            \$this->contactTracker->setSystemContact(\$log->getLead());

            if (isset(\$settings[\x27eventName\x27])) {
                \$event  = \$this->dispatchEventName(\$settings[\x27eventName\x27], \$settings, \$log);
                \$result = \$event->getResult();
            } else {
                if (!is_callable(\$settings[\x27callback\x27])) {
                    // No use to keep trying for the other logs as it won\x27t ever work
                    break;
                }

                \$result = \$this->dispatchCallback(\$settings, \$log);
            }

            // If the new batch event was handled, the \$log was already processed so only process legacy logs if false
            if (!\$wasBatchProcessed) {
                \$this->dispatchExecutionEvent(\$config, \$log, \$result);

                if (!is_bool(\$result)) {
                    \$log->appendToMetadata(\$result);
                }

                // Dispatch new events for legacy processed logs
                if (\$this->isFailed(\$result)) {
                    \$this->processFailedLog(\$log, \$pendingEvent);

                    \$rescheduleFailures->set(\$log->getId(), \$log);

                    \$this->dispatchFailedEvent(\$config, \$log);

                    continue;
                }

                if (is_array(\$result) && !empty(\$result[\x27failed\x27]) && isset(\$result[\x27reason\x27])) {
                    \$pendingEvent->passWithError(\$log, (string) \$result[\x27reason\x27]);
                } else {
                    \$pendingEvent->pass(\$log);
                }

                \$this->dispatchExecutedEvent(\$config, \$log);
            }
        }

        if (\$rescheduleFailures->count()) {
            \$this->scheduler->rescheduleFailures(\$rescheduleFailures);
        }

        \$this->contactTracker->setSystemContact(null);
    }

    /**
     * Execute the new ON_EVENT_FAILED and ON_EVENT_EXECUTED events for logs processed by BC code.
     */
    public function dispatchExecutionEvents(AbstractEventAccessor \$config, ArrayCollection \$success, ArrayCollection \$failures): void
    {
        foreach (\$success as \$log) {
            \$this->dispatchExecutionEvent(\$config, \$log, true);
        }

        foreach (\$failures as \$log) {
            \$this->dispatchExecutionEvent(\$config, \$log, false);
        }
    }

    public function dispatchDecisionEvent(DecisionEvent \$decisionEvent): void
    {
        if (\$this->dispatcher->hasListeners(CampaignEvents::ON_EVENT_DECISION_TRIGGER)) {
            \$log   = \$decisionEvent->getLog();
            \$event = \$log->getEvent();

            \$legacyDecisionEvent = \$this->dispatcher->dispatch(
                new CampaignDecisionEvent(
                    \$log->getLead(),
                    \$event->getType(),
                    \$decisionEvent->getEventConfig()->getConfig(),
                    \$this->getLegacyEventsArray(\$log),
                    \$this->getLegacyEventsConfigArray(\$event, \$decisionEvent->getEventConfig()),
                    0 === \$event->getOrder(),
                    [\$log]
                ),
                CampaignEvents::ON_EVENT_DECISION_TRIGGER
            );

            if (\$legacyDecisionEvent->wasDecisionTriggered()) {
                \$decisionEvent->setAsApplicable();
            }
        }
    }

    private function dispatchEventName(\$eventName, array \$settings, LeadEventLog \$log): CampaignExecutionEvent
    {
        @trigger_error(\x27eventName is deprecated. Convert to using batchEventName.\x27, E_USER_DEPRECATED);

        \$campaignEvent = new CampaignExecutionEvent(
            [
                \x27eventSettings\x27   => \$settings,
                \x27eventDetails\x27    => null,
                \x27event\x27           => \$log->getEvent(),
                \x27lead\x27            => \$log->getLead(),
                \x27systemTriggered\x27 => \$log->getSystemTriggered(),
            ],
            null,
            \$log
        );

        \$this->dispatcher->dispatch(\$campaignEvent, \$eventName);

        if (\$channel = \$campaignEvent->getChannel()) {
            \$log->setChannel(\$channel);
            \$log->setChannelId(\$campaignEvent->getChannelId());
        }

        return \$campaignEvent;
    }

    /**
     * @return mixed
     */
    private function dispatchCallback(array \$settings, LeadEventLog \$log)
    {
        @trigger_error(\x27callback is deprecated. Convert to using batchEventName.\x27, E_USER_DEPRECATED);

        \$eventArray = \$this->getEventArray(\$log->getEvent());
        \$args       = [
            \x27eventSettings\x27   => \$settings,
            \x27eventDetails\x27    => null, // @todo fix when procesing decisions,
            \x27event\x27           => \$eventArray,
            \x27lead\x27            => \$log->getLead(),
            \x27systemTriggered\x27 => \$log->getSystemTriggered(),
            \x27config\x27          => \$eventArray[\x27properties\x27],
        ];

        try {
            if (is_array(\$settings[\x27callback\x27])) {
                \$reflection = new \\ReflectionMethod(\$settings[\x27callback\x27][0], \$settings[\x27callback\x27][1]);
            } elseif (str_contains(\$settings[\x27callback\x27], \x27::\x27)) {
                \$parts      = explode(\x27::\x27, \$settings[\x27callback\x27]);
                \$reflection = new \\ReflectionMethod(\$parts[0], \$parts[1]);
            } else {
                \$reflection = new \\ReflectionMethod(null, \$settings[\x27callback\x27]);
            }

            \$pass = [];
            foreach (\$reflection->getParameters() as \$param) {
                if (isset(\$args[\$param->getName()])) {
                    \$pass[] = \$args[\$param->getName()];
                } else {
                    \$pass[] = null;
                }
            }

            return \$reflection->invokeArgs(\$this, \$pass);
        } catch (\\ReflectionException) {
            return false;
        }
    }

    private function dispatchExecutionEvent(AbstractEventAccessor \$config, LeadEventLog \$log, \$result): void
    {
        \$eventArray = \$this->getEventArray(\$log->getEvent());

        \$this->dispatcher->dispatch(
            new CampaignExecutionEvent(
                [
                    \x27eventSettings\x27   => \$config->getConfig(),
                    \x27eventDetails\x27    => null, // @todo fix when procesing decisions,
                    \x27event\x27           => \$eventArray,
                    \x27lead\x27            => \$log->getLead(),
                    \x27systemTriggered\x27 => \$log->getSystemTriggered(),
                    \x27config\x27          => \$eventArray[\x27properties\x27],
                ],
                \$result,
                \$log
            ),
            CampaignEvents::ON_EVENT_EXECUTION
        );
    }

    private function dispatchExecutedEvent(AbstractEventAccessor \$config, LeadEventLog \$log): void
    {
        \$this->dispatcher->dispatch(
            new ExecutedEvent(\$config, \$log),
            CampaignEvents::ON_EVENT_EXECUTED
        );

        \$collection = new ArrayCollection();
        \$collection->set(\$log->getId(), \$log);
        \$this->dispatcher->dispatch(
            new ExecutedBatchEvent(\$config, \$log->getEvent(), \$collection),
            CampaignEvents::ON_EVENT_EXECUTED_BATCH
        );
    }

    private function dispatchFailedEvent(AbstractEventAccessor \$config, LeadEventLog \$log): void
    {
        \$this->dispatcher->dispatch(
            new FailedEvent(\$config, \$log),
            CampaignEvents::ON_EVENT_FAILED
        );
    }

    private function isFailed(\$result): bool
    {
        return
            false === \$result
            || (is_array(\$result) && isset(\$result[\x27result\x27]) && false === \$result[\x27result\x27]);
    }

    private function processFailedLog(LeadEventLog \$log, PendingEvent \$pendingEvent): void
    {
        \$this->logger->debug(
            \x27CAMPAIGN: \x27.ucfirst(\$log->getEvent()->getEventType() ?? \x27unknown event\x27).\x27 ID# \x27.\$log->getEvent()->getId().\x27 for contact ID# \x27.\$log->getLead()->getId()
        );

        \$metadata = \$log->getMetadata();

        \$reason = null;
        if (isset(\$metadata[\x27errors\x27])) {
            \$reason = (is_array(\$metadata[\x27errors\x27])) ? implode(\x27<br />\x27, \$metadata[\x27errors\x27]) : \$metadata[\x27errors\x27];
        } elseif (isset(\$metadata[\x27reason\x27])) {
            \$reason = \$metadata[\x27reason\x27];
        }

        \$pendingEvent->fail(\$log, \$reason);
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
        return "@bundles/CampaignBundle/Executioner/Dispatcher/LegacyEventDispatcher.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/Dispatcher/LegacyEventDispatcher.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/Dispatcher/LegacyEventDispatcher.php");
    }
}
