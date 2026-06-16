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

/* @bundles/CampaignBundle/Executioner/RealTimeExecutioner.php */
class __TwigTemplate_c04658fa4e1eb9877e6a1e7ffdb5724d extends Template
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

namespace Mautic\\CampaignBundle\\Executioner;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\EventRepository;
use Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event\\DecisionAccessor;
use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CampaignBundle\\Executioner\\Event\\DecisionExecutioner as Executioner;
use Mautic\\CampaignBundle\\Executioner\\Exception\\CampaignNotExecutableException;
use Mautic\\CampaignBundle\\Executioner\\Exception\\DecisionNotApplicableException;
use Mautic\\CampaignBundle\\Executioner\\Helper\\DecisionHelper;
use Mautic\\CampaignBundle\\Executioner\\Helper\\EventRedirectionHelper;
use Mautic\\CampaignBundle\\Executioner\\Result\\Responses;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\EventScheduler;
use Mautic\\CampaignBundle\\Helper\\ChannelExtractor;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Psr\\Log\\LoggerInterface;

class RealTimeExecutioner
{
    /**
     * @var Lead
     */
    private \$contact;

    /**
     * @var array
     */
    private \$events;

    private ?Responses \$responses = null;

    public function __construct(
        private LoggerInterface \$logger,
        private LeadModel \$leadModel,
        private EventRepository \$eventRepository,
        private EventExecutioner \$executioner,
        private Executioner \$decisionExecutioner,
        private EventCollector \$collector,
        private EventScheduler \$scheduler,
        private ContactTracker \$contactTracker,
        private DecisionHelper \$decisionHelper,
        private EventRedirectionHelper \$redirectionHelper,
    ) {
    }

    /**
     * @param string      \$type
     * @param mixed       \$passthrough
     * @param string|null \$channel
     * @param int|null    \$channelId
     *
     * @return Responses
     *
     * @throws Dispatcher\\Exception\\LogNotProcessedException
     * @throws Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws Exception\\CannotProcessEventException
     * @throws Scheduler\\Exception\\NotSchedulableException
     */
    public function execute(\$type, \$passthrough = null, \$channel = null, \$channelId = null)
    {
        \$this->responses = new Responses();
        \$now             = new \\DateTime();

        \$this->logger->debug(\x27CAMPAIGN: Campaign triggered for event type \x27.\$type.\x27(\x27.\$channel.\x27 / \x27.\$channelId.\x27)\x27);

        // Kept for BC support although not sure we need this
        defined(\x27MAUTIC_CAMPAIGN_NOT_SYSTEM_TRIGGERED\x27) or define(\x27MAUTIC_CAMPAIGN_NOT_SYSTEM_TRIGGERED\x27, 1);

        try {
            \$this->fetchCurrentContact();
        } catch (CampaignNotExecutableException \$exception) {
            \$this->logger->debug(\x27CAMPAIGN: \x27.\$exception->getMessage());

            return \$this->responses;
        }

        try {
            \$this->fetchCampaignData(\$type);
        } catch (CampaignNotExecutableException \$exception) {
            \$this->logger->debug(\x27CAMPAIGN: \x27.\$exception->getMessage());

            return \$this->responses;
        }

        /** @var Event \$event */
        foreach (\$this->events as \$event) {
            \$event = \$this->redirectionHelper->handleEventRedirection(\$event, null, null);

            try {
                \$this->evaluateDecisionForContact(\$event, \$passthrough, \$channel, \$channelId);
            } catch (DecisionNotApplicableException \$exception) {
                \$this->logger->debug(\x27CAMPAIGN: Event ID \x27.\$event->getId().\x27 is not applicable (\x27.\$exception->getMessage().\x27)\x27);

                continue;
            }

            \$children = \$event->getPositiveChildren();
            if (!\$children->count()) {
                \$this->logger->debug(\x27CAMPAIGN: Event ID \x27.\$event->getId().\x27 has no positive children\x27);

                continue;
            }

            \$this->executeAssociatedEvents(\$children, \$now);
        }

        // Save any changes to the contact done by the listeners
        if (\$this->contact->getChanges()) {
            \$this->leadModel->saveEntity(\$this->contact, false);
        }

        return \$this->responses;
    }

    /**
     * @throws Dispatcher\\Exception\\LogNotProcessedException
     * @throws Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws Exception\\CannotProcessEventException
     * @throws Scheduler\\Exception\\NotSchedulableException
     */
    private function executeAssociatedEvents(ArrayCollection \$children, \\DateTime \$now): void
    {
        \$children = clone \$children;

        /** @var Event \$child */
        foreach (\$children as \$key => \$child) {
            \$child = \$this->redirectionHelper->handleEventRedirection(\$child, \$children, \$key);

            \$executionDate = \$this->scheduler->getExecutionDateTime(\$child, \$now);
            \$this->logger->debug(
                \x27CAMPAIGN: Event ID# \x27.\$child->getId().
                \x27 to be executed on \x27.\$executionDate->format(\x27Y-m-d H:i:s e\x27)
            );

            if (\$this->scheduler->shouldSchedule(\$executionDate, \$now)) {
                \$this->scheduler->scheduleForContact(\$child, \$executionDate, \$this->contact);

                \$children->remove(\$key);
            }
        }

        if (\$children->count()) {
            \$this->executioner->executeEventsForContact(\$children, \$this->contact, \$this->responses);
        }
    }

    /**
     * @param mixed       \$passthrough
     * @param string|null \$channel
     * @param int|null    \$channelId
     *
     * @throws DecisionNotApplicableException
     * @throws Exception\\CannotProcessEventException
     */
    private function evaluateDecisionForContact(Event \$event, \$passthrough = null, \$channel = null, \$channelId = null): void
    {
        \$this->logger->debug(\x27CAMPAIGN: Executing \x27.\$event->getType().\x27 ID \x27.\$event->getId().\x27 for contact ID \x27.\$this->contact->getId());

        \$this->decisionHelper->checkIsDecisionApplicableForContact(\$event, \$this->contact, \$channel, \$channelId);

        /** @var DecisionAccessor \$config */
        \$config = \$this->collector->getEventConfig(\$event);
        \$this->decisionExecutioner->evaluateForContact(\$config, \$event, \$this->contact, \$passthrough, \$channel, \$channelId);
    }

    /**
     * @throws CampaignNotExecutableException
     */
    private function fetchCurrentContact(): void
    {
        \$this->contact = \$this->contactTracker->getContact();
        if (!\$this->contact instanceof Lead || !\$this->contact->getId()) {
            throw new CampaignNotExecutableException(\x27Unidentifiable contact\x27);
        }

        \$this->logger->debug(\x27CAMPAIGN: Current contact ID# \x27.\$this->contact->getId());
    }

    /**
     * @throws CampaignNotExecutableException
     */
    private function fetchCampaignData(\$type): void
    {
        if (!\$this->events = \$this->eventRepository->getContactPendingEvents(\$this->contact->getId(), \$type)) {
            throw new CampaignNotExecutableException(\x27Contact does not have any applicable \x27.\$type.\x27 associations.\x27);
        }

        // 2.14 BC break workaround - pre 2.14 had a bug that recorded channelId for decisions as 1 regardless of actually ID
        // if channelIdField was an array and only one item was selected. That caused the channel ID check in evaluateDecisionForContact
        // to fail resulting in the decision never being evaluated. Therefore we are going to self heal these decisions.
        /** @var Event \$event */
        foreach (\$this->events as \$event) {
            if (\x271\x27 === \$event->getChannelId()) {
                ChannelExtractor::setChannel(\$event, \$event, \$this->collector->getEventConfig(\$event));

                \$this->eventRepository->saveEntity(\$event);
            }
        }

        \$this->logger->debug(\x27CAMPAIGN: Found \x27.count(\$this->events).\x27 events to analyze for contact ID \x27.\$this->contact->getId());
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
        return "@bundles/CampaignBundle/Executioner/RealTimeExecutioner.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/RealTimeExecutioner.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/RealTimeExecutioner.php");
    }
}
