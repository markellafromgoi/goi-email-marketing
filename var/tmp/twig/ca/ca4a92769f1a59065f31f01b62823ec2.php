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

/* @bundles/ChannelBundle/Command/ProcessMarketingMessagesQueueCommand.php */
class __TwigTemplate_708045cf8a18df1272f72e5daab98849 extends Template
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

use Mautic\\ChannelBundle\\Model\\MessageQueueModel;
use Mautic\\CoreBundle\\Command\\ModeratedCommand;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:messages:send\x27,
    description: \x27Process sending of messages queue.\x27,
    aliases: [
        \x27mautic:campaigns:messagequeue\x27,
        \x27mautic:campaigns:messages\x27,
    ]
)]
class ProcessMarketingMessagesQueueCommand extends ModeratedCommand
{
    public function __construct(
        private TranslatorInterface \$translator,
        private MessageQueueModel \$messageQueueModel,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27--channel\x27,
                \x27-c\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Channel to use for sending messages i.e. email, sms.\x27,
                null
            )
            ->addOption(\x27--channel-id\x27, \x27-i\x27, InputOption::VALUE_REQUIRED, \x27The ID of the message i.e. email ID, sms ID.\x27)
            ->addOption(\x27--message-id\x27, \x27-m\x27, InputOption::VALUE_REQUIRED, \x27ID of a specific queued message\x27)
            ->addOption(
                \x27--limit\x27,
                \x27-l\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Maximum number of messages to process\x27,
                null
            )
            ->addOption(
                \x27--batch\x27,
                \x27-b\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Number of messages to process in each batch\x27,
                50
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$processed  = 0;
        \$channel    = \$input->getOption(\x27channel\x27);
        \$channelId  = \$input->getOption(\x27channel-id\x27);
        \$messageId  = \$input->getOption(\x27message-id\x27);
        \$limit      = \$input->getOption(\x27limit\x27) ? (int) \$input->getOption(\x27limit\x27) : null;
        \$batch      = (int) \$input->getOption(\x27batch\x27);
        \$key        = \$channel.\$channelId.\$messageId;

        if (!\$this->checkRunStatus(\$input, \$output, \$key)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }

        \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.campaign.command.process.messages\x27).\x27</info>\x27);

        if (\$messageId) {
            if (\$message = \$this->messageQueueModel->getEntity(\$messageId)) {
                \$processed = intval(\$this->messageQueueModel->processMessageQueue(\$message));
            }
        } else {
            // Process messages in batches until the limit is reached or no more messages
            do {
                \$remainingBatch = \$limit ? min(\$batch, \$limit - \$processed) : \$batch;
                \$batchProcessed = \$this->messageQueueModel->sendMessages(\$channel, \$channelId, \$remainingBatch);
                \$processed += \$batchProcessed;

                // Continue only if messages were processed and limit not reached
            } while (\$batchProcessed > 0 && (!\$limit || \$processed < \$limit));
        }

        \$output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.campaign.command.messages.sent\x27, [\x27%events%\x27 => \$processed]).\x27</comment>\x27.\"\\n\");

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
        return "@bundles/ChannelBundle/Command/ProcessMarketingMessagesQueueCommand.php";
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
        return new Source("", "@bundles/ChannelBundle/Command/ProcessMarketingMessagesQueueCommand.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Command/ProcessMarketingMessagesQueueCommand.php");
    }
}
