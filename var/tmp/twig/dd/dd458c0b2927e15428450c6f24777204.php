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

/* @bundles/CampaignBundle/Command/ValidateEventCommand.php */
class __TwigTemplate_bb8653d4245079429249f9e04d8682b9 extends Template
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

use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CampaignBundle\\Executioner\\InactiveExecutioner;
use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:campaigns:validate\x27,
    description: \x27Validate if a contact has been inactive for a decision and execute events if so.\x27
)]
class ValidateEventCommand extends Command
{
    use WriteCountTrait;

    public function __construct(
        private InactiveExecutioner \$inactiveExecution,
        private TranslatorInterface \$translator,
        private FormatterHelper \$formatterHelper,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27--decision-id\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27ID of the decision to evaluate.\x27
            )
            ->addOption(
                \x27--contact-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Evaluate for specific contact\x27
            )
            ->addOption(
                \x27--contact-ids\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27CSV of contact IDs to evaluate.\x27
            );

        parent::configure();
    }

    /**
     * @throws \\Exception
     */
    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        defined(\x27MAUTIC_CAMPAIGN_SYSTEM_TRIGGERED\x27) or define(\x27MAUTIC_CAMPAIGN_SYSTEM_TRIGGERED\x27, 1);

        \$decisionId = \$input->getOption(\x27decision-id\x27);
        \$contactId  = \$input->getOption(\x27contact-id\x27);

        if (is_numeric(\$decisionId)) {
            \$decisionId = (int) \$decisionId;
        }

        if (is_numeric(\$contactId)) {
            \$contactId = (int) \$contactId;
        }

        \$contactIds = \$this->formatterHelper->simpleCsvToArray(\$input->getOption(\x27contact-ids\x27), \x27int\x27);

        if (!\$contactIds && !\$contactId) {
            \$output->writeln(
                \"\\n\".
                \x27<comment>\x27.\$this->translator->trans(\x27mautic.campaign.trigger.events_executed\x27, [\x27%count%\x27 => 0])
                .\x27</comment>\x27
            );

            return Command::SUCCESS;
        }

        \$limiter = new ContactLimiter(null, \$contactId, null, null, \$contactIds);
        \$counter = \$this->inactiveExecution->validate(\$decisionId, \$limiter, \$output);

        \$this->writeCounts(\$output, \$this->translator, \$counter);

        return Command::SUCCESS;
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
        return "@bundles/CampaignBundle/Command/ValidateEventCommand.php";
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
        return new Source("", "@bundles/CampaignBundle/Command/ValidateEventCommand.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Command/ValidateEventCommand.php");
    }
}
