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

/* @bundles/CampaignBundle/Command/TriggerCampaignCommand.php */
class __TwigTemplate_383037c097435fa090cca0f8f59e1075 extends Template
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

namespace Mautic\\CampaignBundle\\Command;

use Exception;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\CampaignRepository;
use Mautic\\CampaignBundle\\Event\\CampaignTriggerEvent;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CampaignBundle\\Executioner\\InactiveExecutioner;
use Mautic\\CampaignBundle\\Executioner\\KickoffExecutioner;
use Mautic\\CampaignBundle\\Executioner\\ScheduledExecutioner;
use Mautic\\CoreBundle\\Command\\ModeratedCommand;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ExitCode;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\ProcessSignal\\Exception\\SignalCaughtException;
use Mautic\\CoreBundle\\ProcessSignal\\ProcessSignalService;
use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;
use Mautic\\LeadBundle\\Helper\\SegmentCountCacheHelper;
use Mautic\\LeadBundle\\Model\\ListModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\NullOutput;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:campaigns:trigger\x27,
    description: \x27Trigger timed events for published campaigns.\x27
)]
class TriggerCampaignCommand extends ModeratedCommand
{
    use WriteCountTrait;

    private bool \$kickoffOnly  = false;

    private bool \$inactiveOnly = false;

    private bool \$scheduleOnly = false;

    /**
     * @var OutputInterface
     */
    protected \$output;

    private ?ContactLimiter \$limiter = null;

    private ?Campaign \$campaign = null;

    public function __construct(
        private CampaignRepository \$campaignRepository,
        private EventDispatcherInterface \$dispatcher,
        private TranslatorInterface \$translator,
        private KickoffExecutioner \$kickoffExecutioner,
        private ScheduledExecutioner \$scheduledExecutioner,
        private InactiveExecutioner \$inactiveExecutioner,
        private LoggerInterface \$logger,
        private FormatterHelper \$formatterHelper,
        private ListModel \$listModel,
        private SegmentCountCacheHelper \$segmentCountCacheHelper,
        PathsHelper \$pathsHelper,
        private CoreParametersHelper \$coreParametersHelper,
        private ProcessSignalService \$processSignalService,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27--campaign-id\x27,
                \x27-i\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Trigger events for a specific campaign.  Otherwise, all campaigns will be triggered.\x27,
                null
            )
            ->addOption(
                \x27--campaign-limit\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Limit number of contacts on a per campaign basis\x27,
                null
            )
            ->addOption(
                \x27--contact-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Trigger events for a specific contact.\x27,
                null
            )
            ->addOption(
                \x27--contact-ids\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27CSV of contact IDs to evaluate.\x27
            )
            ->addOption(
                \x27--min-contact-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Trigger events starting at a specific contact ID.\x27,
                null
            )
            ->addOption(
                \x27--max-contact-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Trigger events starting up to a specific contact ID.\x27,
                null
            )
            ->addOption(
                \x27--thread-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27The number of this current process if running multiple in parallel.\x27
            )
            ->addOption(
                \x27--max-threads\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27The maximum number of processes you intend to run in parallel.\x27
            )
            ->addOption(
                \x27--kickoff-only\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Just kickoff the campaign\x27
            )
            ->addOption(
                \x27--scheduled-only\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Just execute scheduled events\x27
            )
            ->addOption(
                \x27--inactive-only\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Just execute scheduled events\x27
            )
            ->addOption(
                \x27--batch-limit\x27,
                \x27-l\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Set batch size of contacts to process per round. Defaults to 100.\x27,
                100
            )
            ->addOption(
                \x27exclude\x27,
                \x27d\x27,
                InputOption::VALUE_IS_ARRAY | InputOption::VALUE_OPTIONAL,
                \x27Exclude a specific campaign from being triggered. Otherwise, all campaigns will be triggered.\x27,
                []
            );

        parent::configure();
    }

    /**
     * @throws \\Exception
     */
    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$fn = fn (int \$signal) => \$output->writeln(sprintf(\x27Signal %d caught.\x27, \$signal));
        \$this->processSignalService->registerSignalHandler(\$fn);

        \$quiet              = \$input->getOption(\x27quiet\x27);
        \$this->output       = \$quiet ? new NullOutput() : \$output;
        \$this->kickoffOnly  = \$input->getOption(\x27kickoff-only\x27);
        \$this->scheduleOnly = \$input->getOption(\x27scheduled-only\x27);
        \$this->inactiveOnly = \$input->getOption(\x27inactive-only\x27);

        \$id               = \$input->getOption(\x27campaign-id\x27);
        \$batchLimit       = \$input->getOption(\x27batch-limit\x27);
        \$campaignLimit    = \$input->getOption(\x27campaign-limit\x27);
        \$contactMinId     = \$input->getOption(\x27min-contact-id\x27);
        \$contactMaxId     = \$input->getOption(\x27max-contact-id\x27);
        \$contactId        = \$input->getOption(\x27contact-id\x27);
        \$contactIds       = \$this->formatterHelper->simpleCsvToArray(\$input->getOption(\x27contact-ids\x27), \x27int\x27);
        \$threadId         = \$input->getOption(\x27thread-id\x27);
        \$maxThreads       = \$input->getOption(\x27max-threads\x27);
        \$excludeCampaigns = \$input->getOption(\x27exclude\x27);

        if (is_numeric(\$id)) {
            \$id = (int) \$id;
        }

        if (is_numeric(\$maxThreads)) {
            \$maxThreads = (int) \$maxThreads;
        }

        if (is_numeric(\$threadId)) {
            \$threadId = (int) \$threadId;
        }

        if (is_numeric(\$contactMaxId)) {
            \$contactMaxId = (int) \$contactMaxId;
        }

        if (is_numeric(\$contactMinId)) {
            \$contactMinId = (int) \$contactMinId;
        }

        if (is_numeric(\$contactId)) {
            \$contactId = (int) \$contactId;
        }

        if (is_numeric(\$campaignLimit)) {
            \$campaignLimit = (int) \$campaignLimit;
        }

        if (\$threadId && \$maxThreads && (int) \$threadId > (int) \$maxThreads) {
            \$this->output->writeln(\x27--thread-id cannot be larger than --max-thread\x27);

            return \\Symfony\\Component\\Console\\Command\\Command::FAILURE;
        }

        \$this->limiter = new ContactLimiter(\$batchLimit, \$contactId, \$contactMinId, \$contactMaxId, \$contactIds, \$threadId, \$maxThreads, \$campaignLimit);

        defined(\x27MAUTIC_CAMPAIGN_SYSTEM_TRIGGERED\x27) or define(\x27MAUTIC_CAMPAIGN_SYSTEM_TRIGGERED\x27, 1);

        \$moderationKey = sprintf(\x27%s-%s\x27, \$id, \$threadId);
        if (!\$this->checkRunStatus(\$input, \$this->output, \$moderationKey)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }
        try {
            // Specific campaign;
            if (\$id) {
                \$statusCode = ExitCode::SUCCESS;
                /** @var Campaign \$campaign */
                if (\$campaign = \$this->campaignRepository->getEntity(\$id)) {
                    \$this->triggerCampaign(\$campaign);
                } else {
                    \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.campaign.rebuild.not_found\x27, [\x27%id%\x27 => \$id]).\x27</error>\x27);
                    \$statusCode = ExitCode::FAILURE;
                }
                \$this->completeRun();

                return (int) \$statusCode;
            }
            // All published campaigns
            \$filter = [
                \x27iterable_mode\x27 => true,
                \x27orderBy\x27       => \x27c.dateAdded\x27,
                \x27orderByDir\x27    => \x27DESC\x27,
            ];

            // exclude excluded campaigns
            if (is_array(\$excludeCampaigns) && count(\$excludeCampaigns) > 0) {
                \$filter[\x27filter\x27] = [
                    \x27force\x27 => [
                        [
                            \x27expr\x27   => \x27notIn\x27,
                            \x27column\x27 => \$this->campaignRepository->getTableAlias().\x27.id\x27,
                            \x27value\x27  => \$excludeCampaigns,
                        ],
                    ],
                ];
            }

            /** @var \\Doctrine\\ORM\\Internal\\Hydration\\IterableResult \$campaigns */
            \$campaigns = \$this->campaignRepository->getEntities(\$filter);

            foreach (\$campaigns as \$campaign) {
                \$this->triggerCampaign(\$campaign);
                if (\$this->limiter->hasCampaignLimit()) {
                    \$this->limiter->resetCampaignLimitRemaining();
                }
            }

            \$this->completeRun();

            return ExitCode::SUCCESS;
        } catch (SignalCaughtException) {
            \$exitCode = ExitCode::TERMINATED;
        }

        return \$exitCode;
    }

    /**
     * @return bool
     */
    protected function dispatchTriggerEvent(Campaign \$campaign)
    {
        if (\$this->dispatcher->hasListeners(CampaignEvents::CAMPAIGN_ON_TRIGGER)) {
            /** @var CampaignTriggerEvent \$event */
            \$event = \$this->dispatcher->dispatch(
                new CampaignTriggerEvent(\$campaign),
                CampaignEvents::CAMPAIGN_ON_TRIGGER
            );

            return \$event->shouldTrigger();
        }

        return true;
    }

    /**
     * @throws \\Exception
     */
    private function triggerCampaign(Campaign \$campaign): void
    {
        if (!\$campaign->isPublished()) {
            return;
        }

        if (!\$this->dispatchTriggerEvent(\$campaign)) {
            return;
        }

        \$this->campaign = \$campaign;

        try {
            \$this->output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.campaign.trigger.triggering\x27, [\x27%id%\x27 => \$campaign->getId()]).\x27</info>\x27);
            // Reset batch limiter
            \$this->limiter->resetBatchMinContactId();

            // Execute starting events
            if (!\$this->inactiveOnly && !\$this->scheduleOnly) {
                \$this->executeKickoff();
            }

            // Reset batch limiter
            \$this->limiter->resetBatchMinContactId();

            // Execute scheduled events
            if (!\$this->inactiveOnly && !\$this->kickoffOnly) {
                \$this->executeScheduled();
            }

            // Reset batch limiter
            \$this->limiter->resetBatchMinContactId();

            // Execute inactive events
            if (!\$this->scheduleOnly && !\$this->kickoffOnly) {
                \$this->executeInactive();
            }
        } catch (SignalCaughtException \$e) {
            throw \$e;
        } catch (\\Exception \$exception) {
            if (\x27prod\x27 !== MAUTIC_ENV) {
                // Throw the exception for dev/test mode
                throw \$exception;
            }

            \$this->logger->error(\x27CAMPAIGN: \x27.\$exception->getMessage());
        } finally {
            // Update campaign linked segment cache count.
            \$this->updateCampaignSegmentContactCount(\$campaign);
        }

        // Don\x27t detach in tests since this command will be ran multiple times in the same process
        if (\x27test\x27 !== MAUTIC_ENV) {
            \$this->campaignRepository->detachEntity(\$campaign);
        }
    }

    /**
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogNotProcessedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Exception\\CannotProcessEventException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException
     */
    private function executeKickoff(): void
    {
        // trigger starting action events for newly added contacts
        \$this->output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.campaign.trigger.starting\x27).\x27</comment>\x27);

        \$counter = \$this->kickoffExecutioner->execute(\$this->campaign, \$this->limiter, \$this->output);

        \$this->writeCounts(\$this->output, \$this->translator, \$counter);
    }

    /**
     * @throws \\Doctrine\\ORM\\Query\\QueryException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogNotProcessedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Exception\\CannotProcessEventException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException
     */
    private function executeScheduled(): void
    {
        \$this->output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.campaign.trigger.scheduled\x27).\x27</comment>\x27);

        \$counter = \$this->scheduledExecutioner->execute(\$this->campaign, \$this->limiter, \$this->output);

        \$this->writeCounts(\$this->output, \$this->translator, \$counter);
    }

    /**
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogNotProcessedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogPassedAndFailedException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Exception\\CannotProcessEventException
     * @throws \\Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException
     */
    private function executeInactive(): void
    {
        // find and trigger \"no\" path events
        \$this->output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.campaign.trigger.negative\x27).\x27</comment>\x27);

        \$counter = \$this->inactiveExecutioner->execute(\$this->campaign, \$this->limiter, \$this->output);

        \$this->writeCounts(\$this->output, \$this->translator, \$counter);
    }

    /**
     * @throws \\Exception
     */
    private function updateCampaignSegmentContactCount(Campaign \$campaign): void
    {
        \$segmentIds                     = \$this->campaignRepository->getCampaignListIds((int) \$campaign->getId());
        \$updateSegmentCountInBackground = \$this->coreParametersHelper->get(\x27update_segment_contact_count_in_background\x27, false);
        foreach (\$segmentIds as \$segmentId) {
            if (\$updateSegmentCountInBackground) {
                \$this->segmentCountCacheHelper->invalidateSegmentContactCount(\$segmentId);
            } else {
                \$totalLeadCount = \$this->listModel->getRepository()->getLeadCount(\$segmentId);
                \$this->segmentCountCacheHelper->setSegmentContactCount(\$segmentId, (int) \$totalLeadCount);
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
        return "@bundles/CampaignBundle/Command/TriggerCampaignCommand.php";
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
        return new Source("", "@bundles/CampaignBundle/Command/TriggerCampaignCommand.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Command/TriggerCampaignCommand.php");
    }
}
