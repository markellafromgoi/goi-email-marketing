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

/* @bundles/CampaignBundle/Command/UpdateLeadCampaignsCommand.php */
class __TwigTemplate_df0c26c3c03bc33d2006830a06296a27 extends Template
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

use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\CampaignRepository;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CampaignBundle\\Membership\\MembershipBuilder;
use Mautic\\CoreBundle\\Command\\ModeratedCommand;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\NullOutput;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:campaigns:rebuild\x27,
    description: \x27Rebuild campaigns based on contact segments.\x27,
    aliases: [\x27mautic:campaigns:update\x27]
)]
class UpdateLeadCampaignsCommand extends ModeratedCommand
{
    private int \$runLimit = 0;

    private ContactLimiter \$contactLimiter;

    private bool \$quiet = false;

    public function __construct(
        private CampaignRepository \$campaignRepository,
        private TranslatorInterface \$translator,
        private MembershipBuilder \$membershipBuilder,
        private LoggerInterface \$logger,
        private FormatterHelper \$formatterHelper,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure()
    {
        \$this
            ->addOption(\x27--batch-limit\x27, \x27-l\x27, InputOption::VALUE_OPTIONAL, \x27Set batch size of contacts to process per round. Defaults to 300.\x27, 300)
            ->addOption(
                \x27--max-contacts\x27,
                \x27-m\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Set max number of contacts to process per campaign for this script execution. Defaults to all.\x27,
                0
            )
            ->addOption(
                \x27--campaign-id\x27,
                \x27-i\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Build membership for a specific campaign.  Otherwise, all campaigns will be rebuilt.\x27,
                null
            )
            ->addOption(
                \x27--contact-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Build membership for a specific contact.\x27,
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
                \x27Build membership starting at a specific contact ID.\x27,
                null
            )
            ->addOption(
                \x27--max-contact-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Build membership up to a specific contact ID.\x27,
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
                \x27exclude\x27,
                \x27d\x27,
                InputOption::VALUE_IS_ARRAY | InputOption::VALUE_OPTIONAL,
                \x27Exclude a specific campaign from being rebuilt. Otherwise, all campaigns will be rebuilt.\x27,
                []
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$id               = \$input->getOption(\x27campaign-id\x27);
        \$batchLimit       = \$input->getOption(\x27batch-limit\x27);
        \$contactMinId     = \$input->getOption(\x27min-contact-id\x27);
        \$contactMaxId     = \$input->getOption(\x27max-contact-id\x27);
        \$contactId        = \$input->getOption(\x27contact-id\x27);
        \$contactIds       = \$this->formatterHelper->simpleCsvToArray(\$input->getOption(\x27contact-ids\x27), \x27int\x27);
        \$threadId         = \$input->getOption(\x27thread-id\x27);
        \$maxThreads       = \$input->getOption(\x27max-threads\x27);
        \$this->runLimit   = \$input->getOption(\x27max-contacts\x27);
        \$this->quiet      = (bool) \$input->getOption(\x27quiet\x27);
        \$this->output     = (\$this->quiet) ? new NullOutput() : \$output;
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

        if (\$threadId && \$maxThreads && (int) \$threadId > (int) \$maxThreads) {
            \$this->output->writeln(\x27--thread-id cannot be larger than --max-thread\x27);

            return \\Symfony\\Component\\Console\\Command\\Command::FAILURE;
        }

        if (!\$this->checkRunStatus(\$input, \$output, \$id)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }

        \$this->contactLimiter = new ContactLimiter(\$batchLimit, \$contactId, \$contactMinId, \$contactMaxId, \$contactIds, \$threadId, \$maxThreads);

        if (\$id) {
            \$campaign = \$this->campaignRepository->getEntity(\$id);
            if (null === \$campaign) {
                \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.campaign.rebuild.not_found\x27, [\x27%id%\x27 => \$id]).\x27</error>\x27);

                return \\Symfony\\Component\\Console\\Command\\Command::FAILURE;
            }

            \$this->updateCampaign(\$campaign);
        } else {
            \$filter = [
                \x27iterable_mode\x27 => true,
            ];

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
            \$campaigns = \$this->campaignRepository->getEntities(\$filter);

            foreach (\$campaigns as \$campaign) {
                \$this->updateCampaign(\$campaign);

                unset(\$campaign);
            }
        }

        \$this->completeRun();

        return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
    }

    /**
     * @throws \\Exception
     */
    private function updateCampaign(Campaign \$campaign): void
    {
        if (!\$campaign->isPublished()) {
            return;
        }

        try {
            \$this->output->writeln(
                \x27<info>\x27.\$this->translator->trans(\x27mautic.campaign.rebuild.rebuilding\x27, [\x27%id%\x27 => \$campaign->getId()]).\x27</info>\x27
            );

            // Reset batch limiter
            \$this->contactLimiter->resetBatchMinContactId();

            \$this->membershipBuilder->build(\$campaign, \$this->contactLimiter, \$this->runLimit, (\$this->quiet) ? null : \$this->output);
        } catch (\\Exception \$exception) {
            if (\x27prod\x27 !== MAUTIC_ENV) {
                // Throw the exception for dev/test mode
                throw \$exception;
            }

            \$this->logger->error(\x27CAMPAIGN: \x27.\$exception->getMessage());
        }

        // Don\x27t detach in tests since this command will be ran multiple times in the same process
        if (\x27test\x27 !== MAUTIC_ENV) {
            \$this->campaignRepository->detachEntity(\$campaign);
        }

        \$this->output->writeln(\x27\x27);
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
        return "@bundles/CampaignBundle/Command/UpdateLeadCampaignsCommand.php";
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
        return new Source("", "@bundles/CampaignBundle/Command/UpdateLeadCampaignsCommand.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Command/UpdateLeadCampaignsCommand.php");
    }
}
