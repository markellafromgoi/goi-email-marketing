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

/* @bundles/WebhookBundle/Command/ProcessWebhookQueuesCommand.php */
class __TwigTemplate_157c8c6dd44651499a878b4ebd16bbb2 extends Template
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

namespace Mautic\\WebhookBundle\\Command;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\WebhookBundle\\Model\\WebhookModel;
use Mautic\\WebhookBundle\\Service\\WebhookService;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;

/**
 * CLI Command to process queued webhook payloads.
 */
#[AsCommand(
    name: ProcessWebhookQueuesCommand::COMMAND_NAME,
    description: \x27Process queued webhook payloads\x27
)]
class ProcessWebhookQueuesCommand extends Command
{
    public const COMMAND_NAME = \x27mautic:webhooks:process\x27;

    public function __construct(private WebhookModel \$webhookModel,
        private CoreParametersHelper \$coreParametersHelper,
        private WebhookService \$webhookService,
    ) {
        parent::__construct();
    }

    /**
     * {@inheritdoc}
     */
    protected function configure()
    {
        \$this->addOption(
            \x27--webhook-id\x27,
            \x27-i\x27,
            InputOption::VALUE_OPTIONAL,
            \x27Process payload for a specific webhook.  If not specified, all webhooks will be processed.\x27,
            null
        )
            ->addOption(
                \x27--min-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Sets the minimum webhook queue ID to process (so called range mode).\x27,
                null
            )
            ->addOption(
                \x27--max-id\x27,
                null,
                InputOption::VALUE_OPTIONAL,
                \x27Sets the maximum webhook queue ID to process (so called range mode).\x27,
                null
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        // check to make sure we are in queue mode
        if (\$this->coreParametersHelper->get(\x27queue_mode\x27) != \$this->webhookModel::COMMAND_PROCESS) {
            \$output->writeLn(\x27Webhook Bundle is in immediate process mode. To use the command function change to command mode.\x27);

            return Command::SUCCESS;
        }

        \$id    = \$input->getOption(\x27webhook-id\x27);
        \$minId = (int) \$input->getOption(\x27min-id\x27);
        \$maxId = (int) \$input->getOption(\x27max-id\x27);

        \$queueRangeMode = false;

        \$healthyWebhookTime     = \$this->webhookService->getHealthyWebhookTime();
        if (\$id) {
            \$webhook        = \$this->webhookModel->getEntity(\$id);
            \$webhooks       = (null !== \$webhook && \$webhook->isPublished()
                && \$this->webhookService->isWebhookHealthy(\$webhook)) ? [\$id => \$webhook] : [];
            \$queueRangeMode = \$minId && \$maxId;
        } else {
            // make sure we only get published / healthy webhook entities
            \$webhooks = \$this->webhookModel->getEntities(
                [
                    \x27filter\x27 => [
                        \x27where\x27 => [
                            [
                                \x27expr\x27 => \x27andX\x27,
                                \x27val\x27  => [
                                    [
                                        \x27column\x27 => \x27e.isPublished\x27,
                                        \x27expr\x27   => \x27eq\x27,
                                        \x27value\x27  => 1,
                                    ],
                                    [
                                        \x27expr\x27 => \x27orX\x27,
                                        \x27val\x27  => [
                                            [
                                                \x27column\x27 => \x27e.markedUnhealthyAt\x27,
                                                \x27expr\x27   => \x27lt\x27,
                                                \x27value\x27  => \$healthyWebhookTime->format(DateTimeHelper::FORMAT_DB),
                                            ],
                                            [
                                                \x27column\x27 => \x27e.markedUnhealthyAt\x27,
                                                \x27expr\x27   => \x27isNull\x27,
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ]
            );
        }

        if (!count(\$webhooks)) {
            \$output->writeln(\x27<error>No published/Healthy webhooks found. Try again later.</error>\x27);

            return Command::FAILURE;
        }

        \$output->writeLn(\x27<info>Processing Webhooks</info>\x27);

        try {
            if (\$queueRangeMode) {
                \$webhookLimit = \$this->webhookModel->getWebhookLimit();

                if (1 > \$webhookLimit) {
                    throw new \\InvalidArgumentException(\x27`webhook limit` parameter must be greater than zero.\x27);
                }

                for (; \$minId <= \$maxId; \$minId += \$webhookLimit) {
                    \$this->webhookModel
                        ->setMinQueueId(\$minId)
                        ->setMaxQueueId(min(\$minId + \$webhookLimit - 1, \$maxId));
                    \$this->webhookModel->processWebhook(current(\$webhooks));
                }
            } else {
                \$this->webhookModel->processWebhooks(\$webhooks);
            }
        } catch (\\Exception \$e) {
            \$output->writeLn(\x27<error>\x27.\$e->getMessage().\x27</error>\x27);
            \$output->writeLn(\x27<error>\x27.\$e->getTraceAsString().\x27</error>\x27);

            return Command::FAILURE;
        }

        \$output->writeLn(\x27<info>Webhook Processing Complete</info>\x27);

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
        return "@bundles/WebhookBundle/Command/ProcessWebhookQueuesCommand.php";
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
        return new Source("", "@bundles/WebhookBundle/Command/ProcessWebhookQueuesCommand.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Command/ProcessWebhookQueuesCommand.php");
    }
}
