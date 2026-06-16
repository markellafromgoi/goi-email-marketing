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

/* @bundles/ChannelBundle/Command/SendChannelBroadcastCommand.php */
class __TwigTemplate_7a522a978d6a43c5e6ec513fc89393e5 extends Template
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

namespace Mautic\\ChannelBundle\\Command;

use Mautic\\ChannelBundle\\ChannelEvents;
use Mautic\\ChannelBundle\\Event\\ChannelBroadcastEvent;
use Mautic\\CoreBundle\\Command\\ModeratedCommand;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Helper\\Table;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to send a scheduled broadcast.
 */
#[AsCommand(
    name: \x27mautic:broadcasts:send\x27,
    description: \x27Process contacts pending to receive a channel broadcast.\x27
)]
class SendChannelBroadcastCommand extends ModeratedCommand
{
    public function __construct(
        private TranslatorInterface \$translator,
        private EventDispatcherInterface \$dispatcher,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure()
    {
        \$this
            ->setHelp(
                <<<\x27EOT\x27
                The <info>%command.name%</info> command is send a channel broadcast to pending contacts.

<info>php %command.full_name% --channel=email --id=3</info>
EOT
            )
            ->setDefinition(
                [
                    new InputOption(
                        \x27channel\x27, \x27c\x27, InputOption::VALUE_OPTIONAL,
                        \x27A specific channel to process broadcasts for pending contacts.\x27
                    ),
                    new InputOption(
                        \x27id\x27, \x27i\x27, InputOption::VALUE_OPTIONAL,
                        \x27The ID for a specifc channel to process broadcasts for pending contacts.\x27
                    ),
                    new InputOption(
                        \x27min-contact-id\x27, null, InputOption::VALUE_OPTIONAL,
                        \x27Min contact ID to filter recipients.\x27
                    ),
                    new InputOption(
                        \x27max-contact-id\x27, null, InputOption::VALUE_OPTIONAL,
                        \x27Max contact ID to filter recipients.\x27
                    ),
                    new InputOption(
                        \x27limit\x27, \x27l\x27, InputOption::VALUE_OPTIONAL,
                        \x27Limit how many contacts to load from database to process.\x27
                    ),
                    new InputOption(
                        \x27batch\x27, \x27b\x27, InputOption::VALUE_OPTIONAL,
                        \x27Limit how many messages to send at once.\x27
                    ),
                ]
            )->addOption(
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
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$channel       = \$input->getOption(\x27channel\x27);
        \$channelId     = \$input->getOption(\x27id\x27);
        \$limit         = \$input->getOption(\x27limit\x27);
        \$batch         = \$input->getOption(\x27batch\x27);
        \$minContactId  = \$input->getOption(\x27min-contact-id\x27);
        \$maxContactId  = \$input->getOption(\x27max-contact-id\x27);
        \$threadId      = \$input->getOption(\x27thread-id\x27);
        \$maxThreads    = \$input->getOption(\x27max-threads\x27);
        \$key           = sprintf(\x27%s-%s-%s-%s\x27, \$channel, \$channelId, \$threadId, \$maxThreads);

        if (is_numeric(\$limit)) {
            \$limit = (int) \$limit;
        }

        if (is_numeric(\$batch)) {
            \$batch = (int) \$batch;
        }

        if (is_numeric(\$minContactId)) {
            \$minContactId = (int) \$minContactId;
        }

        if (is_numeric(\$maxContactId)) {
            \$maxContactId = (int) \$maxContactId;
        }

        if (is_numeric(\$threadId)) {
            \$threadId = (int) \$threadId;
        }

        if (is_numeric(\$maxThreads)) {
            \$maxThreads = (int) \$maxThreads;
        }

        if (\$threadId && \$maxThreads) {
            if ((int) \$threadId > (int) \$maxThreads) {
                \$output->writeln(\x27--thread-id cannot be larger than --max-thread\x27);

                return \\Symfony\\Component\\Console\\Command\\Command::FAILURE;
            }
        }

        if (!\$this->checkRunStatus(\$input, \$output, \$key)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }

        \$event = new ChannelBroadcastEvent(\$channel, \$channelId, \$output);

        if (\$limit) {
            \$event->setLimit((int) \$limit);
        }

        if (\$batch) {
            \$event->setBatch((int) \$batch);
        }

        if (\$minContactId) {
            \$event->setMinContactIdFilter((int) \$minContactId);
        }

        if (\$maxContactId) {
            \$event->setMaxContactIdFilter((int) \$maxContactId);
        }

        if (\$threadId) {
            \$event->setThreadId((int) \$threadId);
        }

        if (\$maxThreads) {
            \$event->setMaxThreads((int) \$maxThreads);
        }

        \$this->dispatcher->dispatch(\$event, ChannelEvents::CHANNEL_BROADCAST);

        \$results = \$event->getResults();

        \$rows = [];
        foreach (\$results as \$channel => \$counts) {
            \$rows[] = [\$channel, \$counts[\x27success\x27], \$counts[\x27failed\x27]];
        }

        // Put a blank line after anything the event spits out
        \$output->writeln(\x27\x27);
        \$output->writeln(\x27\x27);

        \$table = new Table(\$output);
        \$table
            ->setHeaders([\$this->translator->trans(\x27mautic.core.channel\x27), \$this->translator->trans(\x27mautic.core.channel.broadcast_success_count\x27), \$this->translator->trans(\x27mautic.core.channel.broadcast_failed_count\x27)])
            ->setRows(\$rows);
        \$table->render();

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
        return "@bundles/ChannelBundle/Command/SendChannelBroadcastCommand.php";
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
        return new Source("", "@bundles/ChannelBundle/Command/SendChannelBroadcastCommand.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Command/SendChannelBroadcastCommand.php");
    }
}
