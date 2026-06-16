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

/* @bundles/CampaignBundle/Executioner/Helper/InactiveHelper.php */
class __TwigTemplate_ded6fc4c99fc64200c71e510fc34b6c0 extends Template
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

namespace Mautic\\CampaignBundle\\Executioner\\Helper;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\EventRepository;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\InactiveContactFinder;
use Mautic\\CampaignBundle\\Executioner\\Exception\\DecisionNotApplicableException;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\EventScheduler;
use Psr\\Log\\LoggerInterface;

class InactiveHelper
{
    private ?\\DateTimeInterface \$earliestInactiveDate = null;

    public function __construct(
        private EventScheduler \$scheduler,
        private InactiveContactFinder \$inactiveContactFinder,
        private LeadEventLogRepository \$eventLogRepository,
        private EventRepository \$eventRepository,
        private LoggerInterface \$logger,
        private DecisionHelper \$decisionHelper,
    ) {
    }

    /**
     * @param ArrayCollection<int, Event> \$decisions
     */
    public function removeDecisionsWithoutNegativeChildren(ArrayCollection \$decisions): void
    {
        /**
         * @var int   \$key
         * @var Event \$decision
         */
        foreach (\$decisions as \$key => \$decision) {
            \$negativeChildren = \$decision->getNegativeChildren();
            if (!\$negativeChildren->count() && !\$decision->shouldBeRedirected()) {
                \$decisions->remove(\$key);
            }
        }
    }

    /**
     * @param int \$lastActiveEventId
     *
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException
     */
    public function removeContactsThatAreNotApplicable(
        \\DateTime \$now,
        ArrayCollection \$contacts,
        \$lastActiveEventId,
        ArrayCollection \$negativeChildren,
        Event \$event,
    ): void {
        \$contactIds                 = \$contacts->getKeys();
        \$lastActiveDates            = \$this->getLastActiveDates(\$lastActiveEventId, \$contactIds);
        \$this->earliestInactiveDate = \$now;

        foreach (\$contactIds as \$contactId) {
            try {
                \$this->decisionHelper->checkIsDecisionApplicableForContact(\$event, \$contacts->get(\$contactId));
            } catch (DecisionNotApplicableException \$e) {
                \$this->logger->debug(\$e->getMessage());
                \$contacts->remove(\$contactId);
                continue;
            }

            if (!isset(\$lastActiveDates[\$contactId])) {
                // This contact does not have a last active date so likely the event is scheduled
                \$contacts->remove(\$contactId);

                \$this->logger->debug(\x27CAMPAIGN: Contact ID# \x27.\$contactId.\x27 does not have a last active date (\x27.\$lastActiveEventId.\x27)\x27);

                continue;
            }

            \$earliestContactInactiveDate = \$this->getEarliestInactiveDate(\$negativeChildren, \$lastActiveDates[\$contactId]);
            \$this->logger->debug(
                \x27CAMPAIGN: Earliest date for inactivity for contact ID# \x27.\$contactId.\x27 is \x27.
                \$earliestContactInactiveDate->format(\x27Y-m-d H:i:s T\x27).\x27 based on last active date of \x27.
                \$lastActiveDates[\$contactId]->format(\x27Y-m-d H:i:s T\x27)
            );

            if (\$this->earliestInactiveDate < \$earliestContactInactiveDate) {
                \$this->earliestInactiveDate = \$earliestContactInactiveDate;
            }

            // If any are found to be inactive, we process or schedule all the events associated with the inactive path of a decision
            if (\$earliestContactInactiveDate > \$now) {
                \$contacts->remove(\$contactId);
                \$this->logger->debug(\x27CAMPAIGN: Contact ID# \x27.\$contactId.\x27 has been active and thus not applicable\x27);

                continue;
            }

            \$this->logger->debug(\x27CAMPAIGN: Contact ID# \x27.\$contactId.\x27 has not been active\x27);
        }
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getEarliestInactiveDateTime()
    {
        return \$this->earliestInactiveDate;
    }

    public function getCollectionByDecisionId(\$decisionId): ArrayCollection
    {
        \$collection = new ArrayCollection();

        /** @var Event|null \$decision */
        \$decision = \$this->eventRepository->find(\$decisionId);
        if (\$decision && (!\$decision->isDeleted() || \$decision->shouldBeRedirected())) {
            \$collection->set(\$decision->getId(), \$decision);
        }

        return \$collection;
    }

    /**
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException
     */
    public function getEarliestInactiveDate(ArrayCollection \$negativeChildren, \\DateTimeInterface \$lastActiveDate): ?\\DateTimeInterface
    {
        \$earliestDate = null;
        foreach (\$negativeChildren as \$event) {
            \$executionDate = \$this->scheduler->getExecutionDateTime(\$event, \$lastActiveDate);
            if (!\$earliestDate || \$executionDate < \$earliestDate) {
                \$earliestDate = \$executionDate;
            }
        }

        return \$earliestDate;
    }

    /**
     * @return array<string, \\DateTimeInterface>|null
     */
    private function getLastActiveDates(\$lastActiveEventId, array \$contactIds): ?array
    {
        // If there is a parent ID, get last active dates based on when that event was executed for the given contact
        // Otherwise, use when the contact was added to the campaign for comparison
        if (\$lastActiveEventId) {
            return \$this->eventLogRepository->getDatesExecuted(\$lastActiveEventId, \$contactIds);
        }

        return \$this->inactiveContactFinder->getDatesAdded();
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
        return "@bundles/CampaignBundle/Executioner/Helper/InactiveHelper.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/Helper/InactiveHelper.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/Helper/InactiveHelper.php");
    }
}
