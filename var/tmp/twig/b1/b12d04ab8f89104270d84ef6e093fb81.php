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

/* @bundles/CampaignBundle/Model/SummaryModel.php */
class __TwigTemplate_5e1dc227144983ff218bec6dba6763a0 extends Template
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

namespace Mautic\\CampaignBundle\\Model;

use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Entity\\Summary;
use Mautic\\CampaignBundle\\Entity\\SummaryRepository;
use Mautic\\CoreBundle\\Helper\\ProgressBarHelper;
use Mautic\\CoreBundle\\Model\\AbstractCommonModel;
use Symfony\\Component\\Console\\Output\\OutputInterface;

/**
 * @extends AbstractCommonModel<Summary>
 */
class SummaryModel extends AbstractCommonModel
{
    private array \$logData = [];

    /**
     * Collapse Event Log entities into insert/update queries for the campaign summary.
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function updateSummary(iterable \$logs): void
    {
        \$now = new \\DateTime();

        /** @var LeadEventLog \$log */
        foreach (\$logs as \$log) {
            if (!\$log->getDateTriggered()) {
                // This shouldn\x27t normally happen but it\x27s possible to have a log without a date triggered
                // as it is a nullable field and it can be created without date triggered for example via API.
                continue;
            }

            \$timestamp = \$log->getDateTriggered()->getTimestamp();
            \$timestamp -= (\$timestamp % 3600);
            \$dateFrom = \$now->setTimestamp(\$timestamp);
            \$dateTo   = (clone \$dateFrom)->modify(\x27+1 hour -1 second\x27);

            \$campaign  = \$log->getCampaign();
            \$event     = \$log->getEvent();
            \$key       = \$campaign->getId().\x27.\x27.\$event->getId().\x27.\x27.\$timestamp;

            \$this->logData[\$key] = [
                \x27campaignId\x27 => \$campaign->getId(),
                \x27eventId\x27    => \$event->getId(),
                \x27dateFrom\x27   => \$dateFrom,
                \x27dateTo\x27     => \$dateTo,
            ];
        }

        if (count(\$this->logData) >= 100) {
            \$this->persistSummaries();
        }
    }

    public function getRepository(): SummaryRepository
    {
        return \$this->em->getRepository(Summary::class);
    }

    public function getPermissionBase(): string
    {
        return \x27campaign:campaigns\x27;
    }

    /**
     * Summarize all of history.
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function summarize(OutputInterface \$output, int \$hoursPerBatch = 1, ?int \$maxHours = null, bool \$rebuild = false): void
    {
        \$start = null;

        if (!\$rebuild) {
            \$start = \$this->getRepository()->getOldestTriggeredDate();
        }

        // Start with the current hour.
        \$start ??= new \\DateTime(\x27+1 hour\x27);
        \$start->setTimestamp(\$start->getTimestamp() - (\$start->getTimestamp() % 3600));
        \$end = \$this->getCampaignLeadEventLogRepository()->getOldestTriggeredDate();

        if (!\$end) {
            \$output->writeln(\x27There are no records in the campaign lead event log table. Nothing to summarize.\x27);

            return;
        }

        \$end       = \$end->setTimestamp(\$end->getTimestamp() - (\$end->getTimestamp() % 3600));
        \$startedAt = new \\DateTime();
        \$output->writeln(\x27<comment>Started at: \x27.\$startedAt->format(\x27Y-m-d H:i:s\x27).\x27</comment>\x27);

        if (\$end <= \$start) {
            \$hours = (\$end->diff(\$start)->days * 24) + \$end->diff(\$start)->h;

            if (\$maxHours && \$hours > \$maxHours) {
                \$end = clone \$start;
                \$end = \$end->sub(new \\DateInterval(\x27PT\x27.\$maxHours.\x27H\x27));
            }

            \$progressBar = ProgressBarHelper::init(\$output, \$hours);
            \$progressBar->start();

            \$interval = new \\DateInterval(\x27PT\x27.\$hoursPerBatch.\x27H\x27);
            \$dateFrom = clone \$start;
            \$dateTo   = (clone \$start)->modify(\x27-1 second\x27);

            do {
                \$dateFrom          = \$dateFrom->sub(\$interval);
                \$dateFromFormatted = \$dateFrom->format(\x27Y-m-d H:i:s\x27);
                \$dateToFormatted   = \$dateTo->format(\x27Y-m-d H:i:s\x27);
                \$output->write(\"\\t\".\$dateFromFormatted.\x27 - \x27.\$dateToFormatted);
                \$this->getRepository()->summarize(\$dateFrom, \$dateTo);
                \$progressBar->advance(\$hoursPerBatch);
                \$dateTo = \$dateTo->sub(\$interval);
            } while (\$end < \$dateFrom);

            \$progressBar->finish();

            \$output->writeln(\"\\n\".\x27<info>Updating summary for log counts processed</info>\x27);
        }

        \$this->outputProcessTime(\$startedAt, \$output);
    }

    public function getCampaignLeadEventLogRepository(): LeadEventLogRepository
    {
        return \$this->em->getRepository(LeadEventLog::class);
    }

    /**
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function persistSummaries(): void
    {
        foreach (\$this->logData as \$log) {
            \$dateFrom   = \$log[\x27dateFrom\x27];
            \$dateTo     = \$log[\x27dateTo\x27];
            \$campaignId = \$log[\x27campaignId\x27];
            \$eventId    = \$log[\x27eventId\x27];
            \$this->getRepository()->summarize(\$dateFrom, \$dateTo, \$campaignId, \$eventId);
        }
    }

    private function outputProcessTime(\\DateTime \$startedAt, OutputInterface \$output): void
    {
        \$endedAt = new \\DateTime();
        \$output->writeln(\"\\n\".\x27<comment>Ended at: \x27.\$endedAt->format(\x27Y-m-d H:i:s\x27).\x27</comment>\x27);
        \$completedInterval = \$startedAt->diff(\$endedAt);
        \$output->writeln(\x27<info>Summary completed in: \x27.\$completedInterval->format(\x27%H:%I:%S\x27).\x27</info>\x27);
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
        return "@bundles/CampaignBundle/Model/SummaryModel.php";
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
        return new Source("", "@bundles/CampaignBundle/Model/SummaryModel.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Model/SummaryModel.php");
    }
}
