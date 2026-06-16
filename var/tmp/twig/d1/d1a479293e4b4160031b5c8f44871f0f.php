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

/* @bundles/CampaignBundle/Executioner/Event/DecisionExecutioner.php */
class __TwigTemplate_6542db8b8eb71c24d3f96a22bc6298f2 extends Template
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

namespace Mautic\\CampaignBundle\\Executioner\\Event;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event\\AbstractEventAccessor;
use Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event\\DecisionAccessor;
use Mautic\\CampaignBundle\\Executioner\\Dispatcher\\DecisionDispatcher;
use Mautic\\CampaignBundle\\Executioner\\Exception\\CannotProcessEventException;
use Mautic\\CampaignBundle\\Executioner\\Exception\\DecisionNotApplicableException;
use Mautic\\CampaignBundle\\Executioner\\Logger\\EventLogger;
use Mautic\\CampaignBundle\\Executioner\\Result\\EvaluatedContacts;
use Mautic\\LeadBundle\\Entity\\Lead;

class DecisionExecutioner implements EventInterface
{
    public const TYPE = \x27decision\x27;

    public function __construct(
        private EventLogger \$eventLogger,
        private DecisionDispatcher \$dispatcher,
    ) {
    }

    /**
     * @param mixed       \$passthrough
     * @param string|null \$channel
     * @param int|null    \$channelId
     *
     * @throws CannotProcessEventException
     * @throws DecisionNotApplicableException
     */
    public function evaluateForContact(DecisionAccessor \$config, Event \$event, Lead \$contact, \$passthrough = null, \$channel = null, \$channelId = null): void
    {
        if (Event::TYPE_DECISION !== \$event->getEventType()) {
            throw new CannotProcessEventException(\x27Cannot process event ID \x27.\$event->getId().\x27 as a decision.\x27);
        }

        \$log = \$this->eventLogger->buildLogEntry(\$event, \$contact);
        \$log->setChannel(\$channel);
        \$log->setChannelId(\$channelId);

        \$decisionEvent = \$this->dispatcher->dispatchRealTimeEvent(\$config, \$log, \$passthrough);

        if (!\$decisionEvent->wasDecisionApplicable()) {
            throw new DecisionNotApplicableException(\x27evaluation failed\x27);
        }

        \$this->eventLogger->persistLog(\$log);
    }

    /**
     * @throws CannotProcessEventException
     */
    public function execute(AbstractEventAccessor \$config, ArrayCollection \$logs): EvaluatedContacts
    {
        \\assert(\$config instanceof DecisionAccessor);
        \$evaluatedContacts = new EvaluatedContacts();
        \$failedLogs        = [];

        /** @var LeadEventLog \$log */
        foreach (\$logs as \$log) {
            if (Event::TYPE_DECISION !== \$log->getEvent()->getEventType()) {
                throw new CannotProcessEventException(\x27Event ID \x27.\$log->getEvent()->getId().\x27 is not a decision\x27);
            }

            try {
                /* @var DecisionAccessor \$config */
                \$this->dispatchEvent(\$config, \$log);
                \$evaluatedContacts->pass(\$log->getLead());

                // Update the date triggered timestamp
                \$log->setDateTriggered(new \\DateTime());
            } catch (DecisionNotApplicableException) {
                // Fail the contact but remove the log from being processed upstream
                // active/positive/green path while letting the InactiveExecutioner handle the inactive/negative/red paths
                \$failedLogs[] = \$log;
                \$evaluatedContacts->fail(\$log->getLead());
            }
        }

        \$this->dispatcher->dispatchDecisionResultsEvent(\$config, \$logs, \$evaluatedContacts);

        // Remove the logs
        foreach (\$failedLogs as \$log) {
            \$logs->removeElement(\$log);
        }

        return \$evaluatedContacts;
    }

    /**
     * @throws DecisionNotApplicableException
     */
    private function dispatchEvent(DecisionAccessor \$config, LeadEventLog \$log): void
    {
        \$decisionEvent = \$this->dispatcher->dispatchEvaluationEvent(\$config, \$log);

        if (!\$decisionEvent->wasDecisionApplicable()) {
            throw new DecisionNotApplicableException(\x27evaluation failed\x27);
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
        return "@bundles/CampaignBundle/Executioner/Event/DecisionExecutioner.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/Event/DecisionExecutioner.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/Event/DecisionExecutioner.php");
    }
}
