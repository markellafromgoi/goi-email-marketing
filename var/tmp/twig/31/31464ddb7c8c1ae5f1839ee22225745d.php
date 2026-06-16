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

/* @bundles/LeadBundle/Command/ContactScheduledExportCommand.php */
class __TwigTemplate_95a8d75c2690914b5da098f4a06f9ebc extends Template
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

namespace Mautic\\LeadBundle\\Command;

use Mautic\\CoreBundle\\Helper\\ExitCode;
use Mautic\\CoreBundle\\ProcessSignal\\Exception\\SignalCaughtException;
use Mautic\\CoreBundle\\ProcessSignal\\ProcessSignalService;
use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;
use Mautic\\LeadBundle\\Event\\ContactExportSchedulerEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\ContactExportSchedulerModel;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

#[AsCommand(
    name: ContactScheduledExportCommand::COMMAND_NAME,
    description: \x27Export contacts which are scheduled in `contact_export_scheduler` table.\x27
)]
class ContactScheduledExportCommand extends Command
{
    private const PICK_SCHEDULED_EXPORTS_LIMIT = 10;

    public const COMMAND_NAME                  = \x27mautic:contacts:scheduled_export\x27;

    public function __construct(
        private ContactExportSchedulerModel \$contactExportSchedulerModel,
        private EventDispatcherInterface \$eventDispatcher,
        private FormatterHelper \$formatterHelper,
        private ProcessSignalService \$processSignalService,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
            ->addOption(
                \x27--ids\x27,
                null,
                InputOption::VALUE_REQUIRED,
                \x27Comma separated contact_export_scheduler ids.\x27
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$this->processSignalService->registerSignalHandler(
            fn (int \$signal) => \$output->writeln(sprintf(\x27Signal %d caught.\x27, \$signal))
        );

        \$ids = \$this->formatterHelper->simpleCsvToArray(\$input->getOption(\x27ids\x27), \x27int\x27);

        if (\$ids) {
            \$contactExportSchedulers = \$this->contactExportSchedulerModel->getRepository()->findBy([\x27id\x27 => \$ids]);
        } else {
            \$contactExportSchedulers = \$this->contactExportSchedulerModel->getRepository()
                ->findBy([], [], self::PICK_SCHEDULED_EXPORTS_LIMIT);
        }

        \$count = 0;

        try {
            foreach (\$contactExportSchedulers as \$contactExportScheduler) {
                \$contactExportSchedulerEvent = new ContactExportSchedulerEvent(\$contactExportScheduler);
                \$this->eventDispatcher->dispatch(\$contactExportSchedulerEvent, LeadEvents::CONTACT_EXPORT_PREPARE_FILE);
                \$this->eventDispatcher->dispatch(\$contactExportSchedulerEvent, LeadEvents::CONTACT_EXPORT_SEND_EMAIL);
                \$this->eventDispatcher->dispatch(\$contactExportSchedulerEvent, LeadEvents::POST_CONTACT_EXPORT_SEND_EMAIL);
                ++\$count;
            }

            \$output->writeln(\x27Contact export email(s) sent: \x27.\$count);

            return ExitCode::SUCCESS;
        } catch (SignalCaughtException) {
            return ExitCode::TERMINATED;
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
        return "@bundles/LeadBundle/Command/ContactScheduledExportCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Command/ContactScheduledExportCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Command/ContactScheduledExportCommand.php");
    }
}
