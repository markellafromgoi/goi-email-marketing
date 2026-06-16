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

/* @bundles/CampaignBundle/Command/ExecuteEventCommand.php */
class __TwigTemplate_bdc11da38471abd6c37dbd6ade8e302d extends Template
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

use Mautic\\CampaignBundle\\Executioner\\ScheduledExecutioner;
use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:campaigns:execute\x27,
    description: \x27Execute specific scheduled events.\x27
)]
class ExecuteEventCommand extends Command
{
    use WriteCountTrait;

    public function __construct(
        private ScheduledExecutioner \$scheduledExecutioner,
        private TranslatorInterface \$translator,
        private FormatterHelper \$formatterHelper,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27--scheduled-log-ids\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27CSV of specific scheduled log IDs to execute.\x27
            )
            ->addOption(
                \x27--execution-time\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Scheduled execution time of event log\x27
            );

        parent::configure();
    }

    /**
     * @throws \\Exception
     */
    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        defined(\x27MAUTIC_CAMPAIGN_SYSTEM_TRIGGERED\x27) or define(\x27MAUTIC_CAMPAIGN_SYSTEM_TRIGGERED\x27, 1);

        \$now     = empty(\$input->getOption(\x27execution-time\x27)) ? null : new \\DateTime(\$input->getOption(\x27execution-time\x27));
        \$ids     = \$this->formatterHelper->simpleCsvToArray(\$input->getOption(\x27scheduled-log-ids\x27), \x27int\x27);
        \$counter = \$this->scheduledExecutioner->executeByIds(\$ids, \$output, \$now);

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
        return "@bundles/CampaignBundle/Command/ExecuteEventCommand.php";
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
        return new Source("", "@bundles/CampaignBundle/Command/ExecuteEventCommand.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Command/ExecuteEventCommand.php");
    }
}
