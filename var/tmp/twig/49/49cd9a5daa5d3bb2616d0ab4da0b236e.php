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

/* @bundles/CampaignBundle/Entity/SummaryRepository.php */
class __TwigTemplate_4f19018d66c8577b97cb06b0bd4bb483 extends Template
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

namespace Mautic\\CampaignBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<Summary>
 */
class SummaryRepository extends CommonRepository
{
    use TimelineTrait;
    use ContactLimiterTrait;

    public function getTableAlias(): string
    {
        return \x27s\x27;
    }

    /**
     * @return array<int|string, array<int|string, int|string>>
     */
    public function getCampaignLogCounts(
        int \$campaignId,
        ?\\DateTimeInterface \$dateFrom = null,
        ?\\DateTimeInterface \$dateTo = null,
    ): array {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(
                \x27cs.event_id\x27,
                \x27SUM(cs.scheduled_count) as scheduled_count\x27,
                \x27SUM(cs.triggered_count) as triggered_count\x27,
                \x27SUM(cs.non_action_path_taken_count) as non_action_path_taken_count\x27,
                \x27SUM(cs.failed_count) as failed_count\x27,
                \x27SUM(cs.log_counts_processed) as log_counts_processed\x27,
            )
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_summary\x27, \x27cs\x27)
            ->where(\x27cs.campaign_id = \x27.(int) \$campaignId)
            ->groupBy(\x27cs.event_id\x27);

        if (\$dateFrom && \$dateTo) {
            \$q->andWhere(\x27cs.date_triggered BETWEEN FROM_UNIXTIME(:dateFrom) AND FROM_UNIXTIME(:dateTo)\x27)
                ->setParameter(\x27dateFrom\x27, \$dateFrom->getTimestamp(), \\PDO::PARAM_INT)
                ->setParameter(\x27dateTo\x27, \$dateTo->getTimestamp(), \\PDO::PARAM_INT);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$return = [];
        // Group by event id
        foreach (\$results as \$row) {
            \$return[\$row[\x27event_id\x27]] = [
                0 => (int) \$row[\x27non_action_path_taken_count\x27],
                1 => (int) \$row[\x27triggered_count\x27] + (int) \$row[\x27scheduled_count\x27],
                2 => (int) \$row[\x27log_counts_processed\x27],
            ];
        }

        return \$return;
    }

    /**
     * Get the oldest triggered time for back-filling historical data.
     */
    public function getOldestTriggeredDate(): ?\\DateTimeInterface
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27cs.date_triggered\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_summary\x27, \x27cs\x27)
            ->orderBy(\x27cs.date_triggered\x27, \x27ASC\x27)
            ->setMaxResults(1);

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        return isset(\$results[0][\x27date_triggered\x27]) ? new \\DateTime(\$results[0][\x27date_triggered\x27]) : null;
    }

    /**
     * Regenerate summary entries for a given time frame.
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function summarize(
        \\DateTimeInterface \$dateFrom,
        \\DateTimeInterface \$dateTo,
        ?int \$campaignId = null,
        ?int \$eventId = null,
    ): void {
        \$dateFromTsActual = \$dateFrom->getTimestamp();
        \$dateToTsActual   = \$dateTo->getTimestamp();
        \$intervalInSeconds= 3600;

        \$dateFromStartWithZeroMinutes = \$dateFromTsActual - (\$dateFromTsActual % \$intervalInSeconds);
        \$numberOfIntervals            = ceil((\$dateToTsActual - \$dateFromStartWithZeroMinutes) / \$intervalInSeconds);

        for (\$interval = 0; \$interval < \$numberOfIntervals; ++\$interval) {
            \$dateFromTs = date(\x27Y-m-d H:i:s\x27, \$dateFromStartWithZeroMinutes + (\$interval * \$intervalInSeconds));
            \$dateToTs   = date(\x27Y-m-d H:i:s\x27, strtotime(\$dateFromTs) + (\$intervalInSeconds - 1));

            \$sql = \x27INSERT INTO \x27.MAUTIC_TABLE_PREFIX.\x27campaign_summary \x27.
            \x27 (campaign_id, event_id, date_triggered, scheduled_count, non_action_path_taken_count, failed_count, triggered_count, log_counts_processed) \x27.
            \x27 SELECT * FROM (SELECT \x27.
            \x27       mclel.campaign_id AS campaign_id, \x27.
            \x27       mclel.event_id AS event_id, \x27.
            \x27       \"\x27.\$dateFromTs.\x27\" AS date_triggered_i, \x27.
            \x27       SUM(IF(mclel.is_scheduled = 1 AND mclel.trigger_date > NOW(), 1, 0)) AS scheduled_count_i, \x27.
            \x27       SUM(IF(mclel.is_scheduled = 1 AND mclel.trigger_date > NOW(), 0, mclel.non_action_path_taken)) AS non_action_path_taken_count_i, \x27.
            \x27       SUM(IF((mclel.is_scheduled = 1 AND mclel.trigger_date > NOW()) OR mclel.non_action_path_taken, 0, mclefl.log_id IS NOT NULL)) AS failed_count_i, \x27.
            \x27       SUM(IF((mclel.is_scheduled = 1 AND mclel.trigger_date > NOW()) OR mclel.non_action_path_taken OR mclefl.log_id IS NOT NULL, 0, 1)) AS triggered_count_i, \x27.
            \x27       COUNT((SELECT mcl.campaign_id FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaign_leads mcl 
                WHERE mcl.campaign_id = mclel.campaign_id 
                AND mclel.lead_id = mcl.lead_id 
                AND mclel.is_scheduled = 0 
                AND mclel.date_triggered IS NOT NULL 
                AND NOT EXISTS(SELECT NULL FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_failed_log mclefl2 
                    WHERE mclefl2.log_id = mclel.id AND mclefl2.date_added BETWEEN \"\x27.\$dateFromTs.\x27\" AND \"\x27.\$dateToTs.\x27\")
            )) AS log_counts_processed_i \x27.
            \x27 FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log mclel LEFT JOIN \x27.MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_failed_log mclefl ON mclefl.log_id = mclel.id \x27.
            \x27 WHERE (mclel.date_triggered BETWEEN \"\x27.\$dateFromTs.\x27\" AND \"\x27.\$dateToTs.\x27\") \x27;
            if (\$campaignId) {
                \$sql .= \x27 AND mclel.campaign_id = \x27.\$campaignId;
            }

            if (\$eventId) {
                \$sql .= \x27 AND mclel.event_id = \x27.\$eventId;
            }

            \$sql .= \x27 GROUP BY mclel.campaign_id, mclel.event_id) AS `s` \x27.
            \x27 ON DUPLICATE KEY UPDATE \x27.
            \x27 scheduled_count = s.scheduled_count_i, \x27.
            \x27 non_action_path_taken_count = s.non_action_path_taken_count_i, \x27.
            \x27 failed_count = s.failed_count_i, \x27.
            \x27 triggered_count = s.triggered_count_i, \x27.
            \x27 log_counts_processed = s.log_counts_processed_i;\x27;

            \$this->getEntityManager()->getConnection()->executeStatement(\$sql);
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
        return "@bundles/CampaignBundle/Entity/SummaryRepository.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/SummaryRepository.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/SummaryRepository.php");
    }
}
