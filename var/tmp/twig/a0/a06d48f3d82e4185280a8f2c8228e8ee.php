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

/* @bundles/CampaignBundle/Command/SummarizeCommand.php */
class __TwigTemplate_9fb8d42e142cce5967df8469c35ddcbb extends Template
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

declare(strict_types=1);

namespace Mautic\\CampaignBundle\\Command;

use Mautic\\CampaignBundle\\Model\\SummaryModel;
use Mautic\\CoreBundle\\Command\\ModeratedCommand;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: SummarizeCommand::NAME,
    description: \x27Builds historical campaign summary statistics if they do not already exist.\x27
)]
class SummarizeCommand extends ModeratedCommand
{
    use WriteCountTrait;

    public const NAME = \x27mautic:campaigns:summarize\x27;

    public function __construct(
        private TranslatorInterface \$translator,
        private SummaryModel \$summaryModel,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure(): void
    {
        \$this
            ->addOption(
                \x27--batch-limit\x27,
                \x27-l\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Number of hours to process per batch. 1 hour is default value.\x27,
                \x271\x27
            )
            ->addOption(
                \x27--max-hours\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Optionally specify how many hours back in time you wish to summarize.\x27
            )
            ->addOption(
                \x27--rebuild\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Rebuild existing data. To be used only if database exceptions have been known to cause inaccuracies.\x27
            );

        parent::configure();
    }

    /**
     * @throws \\Doctrine\\DBAL\\Exception
     */
    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        if (!\$this->checkRunStatus(\$input, \$output)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }

        \$batchLimit = (int) \$input->getOption(\x27batch-limit\x27);
        \$maxHours   = (int) \$input->getOption(\x27max-hours\x27);
        \$rebuild    = (bool) \$input->getOption(\x27rebuild\x27);

        \$output->writeln(
            \"<info>{\$this->translator->trans(\x27mautic.campaign.summarizing\x27, [\x27%batch%\x27 => \$batchLimit])}</info>\"
        );

        \$this->summaryModel->summarize(\$output, \$batchLimit, \$maxHours, \$rebuild);

        \$this->completeRun();

        return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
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
        return "@bundles/CampaignBundle/Command/SummarizeCommand.php";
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
        return new Source("", "@bundles/CampaignBundle/Command/SummarizeCommand.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Command/SummarizeCommand.php");
    }
}
