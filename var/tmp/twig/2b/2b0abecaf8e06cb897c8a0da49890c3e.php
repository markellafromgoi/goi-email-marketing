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

/* @bundles/CampaignBundle/Executioner/KickoffExecutioner.php */
class __TwigTemplate_5f77a491fc464f9f5c49f8d9aec6b787 extends Template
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

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\KickoffContactFinder;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CampaignBundle\\Executioner\\Exception\\NoContactsFoundException;
use Mautic\\CampaignBundle\\Executioner\\Exception\\NoEventsFoundException;
use Mautic\\CampaignBundle\\Executioner\\Helper\\EventRedirectionHelper;
use Mautic\\CampaignBundle\\Executioner\\Result\\Counter;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\EventScheduler;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException;
use Mautic\\CoreBundle\\Event\\JobExtendTimeEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ProgressBarHelper;
use Mautic\\CoreBundle\\ProcessSignal\\ProcessSignalService;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Output\\NullOutput;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class KickoffExecutioner implements ExecutionerInterface
{
    private ?ContactLimiter \$limiter = null;

    private ?Campaign \$campaign = null;

    private ?OutputInterface \$output = null;

    private ?\\Symfony\\Component\\Console\\Helper\\ProgressBar \$progressBar = null;

    private ?\\Doctrine\\Common\\Collections\\ArrayCollection \$rootEvents = null;

    private ?Counter \$counter = null;

    public function __construct(
        private LoggerInterface \$logger,
        private KickoffContactFinder \$kickoffContactFinder,
        private TranslatorInterface \$translator,
        private EventExecutioner \$executioner,
        private EventScheduler \$scheduler,
        private ProcessSignalService \$processSignalService,
        private CoreParametersHelper \$coreParametersHelper,
        private EventDispatcherInterface \$eventDispatcher,
        private EventRedirectionHelper \$redirectionHelper,
        private EntityManagerInterface \$entityManager,
    ) {
    }

    /**
     * @return Counter
     *
     * @throws Dispatcher\\Exception\\LogNotProcessedException
     * @throws Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws Exception\\CannotProcessEventException
     * @throws NotSchedulableException
     */
    public function execute(Campaign \$campaign, ContactLimiter \$limiter, ?OutputInterface \$output = null)
    {
        \$this->campaign = \$campaign;
        \$this->limiter  = \$limiter;
        \$this->output   = \$output ?: new NullOutput();
        \$this->counter  = new Counter();

        try {
            \$this->prepareForExecution();
            \$this->executeOrScheduleEvent();
        } catch (NoContactsFoundException) {
            \$this->logger->debug(\x27CAMPAIGN: No more contacts to process\x27);
        } catch (NoEventsFoundException) {
            \$this->logger->debug(\x27CAMPAIGN: No events to process\x27);
        } finally {
            if (\$this->progressBar) {
                \$this->progressBar->finish();
            }
            if (\$this->coreParametersHelper->get(\x27campaign_use_summary\x27)) {
                \$this->executioner->persistSummaries();
            }
        }

        return \$this->counter;
    }

    /**
     * @throws NoEventsFoundException
     */
    private function prepareForExecution(): void
    {
        \$this->logger->debug(\x27CAMPAIGN: Triggering kickoff events\x27);

        \$this->rootEvents = \$this->campaign->getRootEvents();
        \$totalRootEvents  = \$this->rootEvents->count();
        if (!\$totalRootEvents) {
            throw new NoEventsFoundException();
        }
        \$this->logger->debug(\x27CAMPAIGN: Processing the following events: \x27.implode(\x27, \x27, \$this->rootEvents->getKeys()));
        \$totalKickoffEvents = 0;
        if (!\$this->output instanceof NullOutput) {
            \$totalContacts      = \$this->kickoffContactFinder->getContactCount(\$this->campaign->getId(), \$this->rootEvents->getKeys(), \$this->limiter);
            \$totalKickoffEvents = \$totalRootEvents * \$totalContacts;

            \$this->output->writeln(
                \$this->translator->trans(
                    \x27mautic.campaign.trigger.event_count\x27,
                    [
                        \x27%events%\x27 => \$totalKickoffEvents,
                        \x27%batch%\x27  => \$this->limiter->getBatchLimit(),
                    ]
                )
            );

            if (!\$totalKickoffEvents) {
                throw new NoEventsFoundException();
            }
        }

        \$this->progressBar = ProgressBarHelper::init(\$this->output, \$totalKickoffEvents);
        \$this->progressBar->start();
    }

    /**
     * @throws Dispatcher\\Exception\\LogNotProcessedException
     * @throws Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws Exception\\CannotProcessEventException
     * @throws NoContactsFoundException
     * @throws NotSchedulableException
     */
    private function executeOrScheduleEvent(): void
    {
        // Use the same timestamp across all contacts processed
        \$now = new \\DateTime();
        \$this->counter->advanceEventCount(\$this->rootEvents->count());

        // Loop over contacts until the entire campaign is executed
        \$contacts = \$this->kickoffContactFinder->getContacts(\$this->campaign->getId(), \$this->limiter);
        while (\$contacts && \$contacts->count()) {
            \$batchMinContactId = max(\$contacts->getKeys()) + 1;
            \$rootEvents        = clone \$this->rootEvents;

            /** @var Event \$event */
            foreach (\$rootEvents as \$key => \$event) {
                \$this->eventDispatcher->dispatch(new JobExtendTimeEvent());
                \$this->progressBar->advance(\$contacts->count());
                \$this->counter->advanceEvaluated(\$contacts->count());
                \$this->entityManager->refresh(\$event);
                \$event = \$this->redirectionHelper->handleEventRedirection(\$event, \$rootEvents, \$key);

                try {
                    // Get the date the event would be executed on as if it was based on days only
                    \$executionDate = \$this->scheduler->getExecutionDateTime(\$event, \$now);
                    \$this->logger->debug(
                        \x27CAMPAIGN: Event ID# \x27.\$event->getId().
                        \x27 to be executed on \x27.\$executionDate->format(\x27Y-m-d H:i:s e\x27).
                        \x27 compared to \x27.\$now->format(\x27Y-m-d H:i:s e\x27)
                    );

                    // Adjust the hour based on contact timezone if applicable
                    \$this->scheduler->validateAndScheduleEventForContacts(\$event, \$executionDate, \$contacts, \$now);

                    \$this->counter->advanceTotalScheduled(\$contacts->count());
                    \$rootEvents->remove(\$key);

                    continue;
                } catch (NotSchedulableException) {
                    // Execute the event
                }
            }

            if (\$rootEvents->count()) {
                // Execute the events for the batch of contacts
                \$this->executioner->executeEventsForContacts(\$rootEvents, \$contacts, \$this->counter);
            }

            \$this->kickoffContactFinder->clear(\$contacts);

            if (\$this->limiter->getContactId()) {
                // No use making another call
                break;
            }

            \$this->processSignalService->throwExceptionIfSignalIsCaught();

            \$this->logger->debug(\x27CAMPAIGN: Fetching the next batch of kickoff contacts starting with contact ID \x27.\$batchMinContactId);
            \$this->limiter->setBatchMinContactId(\$batchMinContactId);
            // Get the next batch
            \$contacts = \$this->kickoffContactFinder->getContacts(\$this->campaign->getId(), \$this->limiter);
            \$this->eventDispatcher->dispatch(new JobExtendTimeEvent());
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
        return "@bundles/CampaignBundle/Executioner/KickoffExecutioner.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/KickoffExecutioner.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/KickoffExecutioner.php");
    }
}
