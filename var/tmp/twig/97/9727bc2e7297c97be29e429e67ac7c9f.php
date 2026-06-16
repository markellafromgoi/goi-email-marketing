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

/* @bundles/PluginBundle/Command/PushLeadActivityCommand.php */
class __TwigTemplate_ce154cf8684c33e241faf08237446aa0 extends Template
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

namespace Mautic\\PluginBundle\\Command;

use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:integration:pushleadactivity\x27,
    description: \x27Push lead activity to integration.\x27,
    aliases: [
        \x27mautic:integration:pushactivity\x27,
    ]
)]
class PushLeadActivityCommand extends Command
{
    public function __construct(
        private TranslatorInterface \$translator,
        private IntegrationHelper \$integrationHelper,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27--integration\x27,
                \x27-i\x27,
                InputOption::VALUE_REQUIRED,
                \x27Integration name. Integration must be enabled and authorised.\x27,
                null
            )
            ->addOption(\x27--start-date\x27, \x27-d\x27, InputOption::VALUE_REQUIRED, \x27Set start date for updated values.\x27)
            ->addOption(
                \x27--end-date\x27,
                \x27-t\x27,
                InputOption::VALUE_REQUIRED,
                \x27Set end date for updated values.\x27
            )
            ->addOption(
                \x27--time-interval\x27,
                \x27-a\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Send time interval to check updates on Salesforce, it should be a correct php formatted time interval in the past eg:(-10 minutes)\x27
            )
            ->addOption(\x27--force\x27, \x27-f\x27, InputOption::VALUE_NONE, \x27Force execution even if another process is assumed running.\x27);

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$integration = \$input->getOption(\x27integration\x27);
        \$startDate   = \$input->getOption(\x27start-date\x27);
        \$endDate     = \$input->getOption(\x27end-date\x27);
        \$interval    = \$input->getOption(\x27time-interval\x27);

        if (!\$interval) {
            \$interval = \x2715 minutes\x27;
        }
        if (!\$startDate) {
            \$startDate = date(\x27c\x27, strtotime(\x27-\x27.\$interval));
        }

        if (!\$endDate) {
            \$endDate = date(\x27c\x27);
        }

        if (\$integration) {
            \$integrationObject = \$this->integrationHelper->getIntegrationObject(\$integration);

            if (null !== \$integrationObject && method_exists(\$integrationObject, \x27pushLeadActivity\x27)) {
                \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.plugin.command.push.leads.activity\x27, [\x27%integration%\x27 => \$integration]).\x27</info>\x27);

                \$params[\x27start\x27] = \$startDate;
                \$params[\x27end\x27]   = \$endDate;

                \$processed = intval(\$integrationObject->pushLeadActivity(\$params));

                \$output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.plugin.command.push.leads.events_executed\x27, [\x27%events%\x27 => \$processed]).\x27</comment>\x27.\"\\n\");
            }
        }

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
        return "@bundles/PluginBundle/Command/PushLeadActivityCommand.php";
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
        return new Source("", "@bundles/PluginBundle/Command/PushLeadActivityCommand.php", "/var/www/html/mautic/app/bundles/PluginBundle/Command/PushLeadActivityCommand.php");
    }
}
