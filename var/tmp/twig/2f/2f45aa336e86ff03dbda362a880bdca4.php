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

/* @bundles/EmailBundle/Stats/EmailPeriodMetrics.php */
class __TwigTemplate_d0223f645bbdb991b288b1c83555af05 extends Template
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

namespace Mautic\\EmailBundle\\Stats;

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

class EmailPeriodMetrics
{
    private const CAMPAIGN_EVENT_SOURCE = \x27campaign.event\x27;
    private const EMAIL_SOURCE          = \x27email\x27;

    public function __construct(
        private Connection \$connection,
    ) {
    }

    /**
     * @param array<int, int> \$eventsIds
     *
     * @return array<int, array<string, int|string>>
     *
     * @throws \\Exception
     */
    public function emailMetricsPerWeekdayByCampaignEvents(array \$eventsIds, \\DateTimeImmutable \$dateFrom, \\DateTimeImmutable \$dateTo, string \$timezoneOffset): array
    {
        \$queryBuilder = \$this->connection->createQueryBuilder();
        \$daysSubQuery = \$this->createDaysSubQuery();

        \$queryBuilder
            ->select(
                \x27d.day\x27,
                \x27IFNULL(s.sent_count, 0) AS sent_count\x27,
                \x27IFNULL(r.read_count, 0) AS read_count\x27,
                \x27IFNULL(c.hit_count, 0) AS hit_count\x27
            )
            ->from(\"({\$daysSubQuery->getSQL()})\", \x27d\x27)
            ->leftJoin(\x27d\x27, \"({\$this->createClicksSubQuery()->getSQL()})\", \x27c\x27, \x27c.hit_day = d.day\x27)
            ->leftJoin(\x27d\x27, \"({\$this->createSentSubQuery()->getSQL()})\", \x27s\x27, \x27s.sent_day = d.day\x27)
            ->leftJoin(\x27d\x27, \"({\$this->createReadSubQuery()->getSQL()})\", \x27r\x27, \x27r.read_day = d.day\x27)
            ->setParameter(\x27source_ids\x27, \$eventsIds, ArrayParameterType::INTEGER)
            ->setParameter(\x27timezoneOffset\x27, \$timezoneOffset)
            ->setParameter(\x27dateFrom\x27, \$dateFrom->format(DateTimeHelper::FORMAT_DB))
            ->setParameter(\x27dateTo\x27, \$dateTo->setTime(23, 59, 59)->format(DateTimeHelper::FORMAT_DB))
            ->setParameter(\x27email_source\x27, self::EMAIL_SOURCE)
            ->setParameter(\x27campaign_event_source\x27, self::CAMPAIGN_EVENT_SOURCE)
            ->orderBy(\x27d.day\x27);

        return \$queryBuilder->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param array<int, int> \$eventsIds
     *
     * @return array<int, array<string, int|string>>
     */
    public function emailMetricsPerHourByCampaignEvents(array \$eventsIds, \\DateTimeImmutable \$dateFrom, \\DateTimeImmutable \$dateTo, string \$timezoneOffset): array
    {
        \$queryBuilder  = \$this->connection->createQueryBuilder();
        \$hoursSubQuery = \$this->createHoursSubQuery();

        \$queryBuilder
            ->select(
                \x27h.hour\x27,
                \x27IFNULL(s.sent_count, 0) AS sent_count\x27,
                \x27IFNULL(r.read_count, 0) AS read_count\x27,
                \x27IFNULL(c.hit_count, 0) AS hit_count\x27
            )
            ->from(\"({\$hoursSubQuery->getSQL()})\", \x27h\x27)
            ->leftJoin(\x27h\x27, \"({\$this->createClicksHourlySubQuery()->getSQL()})\", \x27c\x27, \x27c.hit_hour = h.hour\x27)
            ->leftJoin(\x27h\x27, \"({\$this->createSentHourlySubQuery()->getSQL()})\", \x27s\x27, \x27s.sent_hour = h.hour\x27)
            ->leftJoin(\x27h\x27, \"({\$this->createReadHourlySubQuery()->getSQL()})\", \x27r\x27, \x27r.read_hour = h.hour\x27)
            ->setParameter(\x27source_ids\x27, \$eventsIds, ArrayParameterType::INTEGER)
            ->setParameter(\x27timezoneOffset\x27, \$timezoneOffset)
            ->setParameter(\x27format\x27, \x27%H\x27)
            ->setParameter(\x27dateFrom\x27, \$dateFrom->format(DateTimeHelper::FORMAT_DB))
            ->setParameter(\x27dateTo\x27, \$dateTo->setTime(23, 59, 59)->format(\x27Y-m-d H:i:s\x27))
            ->setParameter(\x27email_source\x27, self::EMAIL_SOURCE)
            ->setParameter(\x27campaign_event_source\x27, self::CAMPAIGN_EVENT_SOURCE)
            ->orderBy(\x27h.hour\x27);

        return \$queryBuilder->executeQuery()->fetchAllAssociative();
    }

    private function createClicksSubQuery(): QueryBuilder
    {
        return \$this->connection->createQueryBuilder()
            ->select(
                \x27WEEKDAY(TIMESTAMPADD(SECOND, :timezoneOffset, ph.date_hit)) AS hit_day\x27,
                \x27COUNT(DISTINCT ph.id) AS hit_count\x27
            )
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27es\x27)
            ->join(\x27es\x27, MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27, \x27es.lead_id = ph.lead_id\x27)
            ->join(\x27es\x27, MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut\x27, \x27cut.channel_id = es.email_id AND cut.redirect_id = ph.redirect_id\x27)
            ->where(\x27ph.date_hit BETWEEN :dateFrom AND :dateTo\x27)
            ->andWhere(\x27ph.source = :email_source\x27)
            ->andWhere(\x27cut.channel = :email_source\x27)
            ->andWhere(\x27es.source = :campaign_event_source\x27)
            ->andWhere(\x27es.source_id IN (:source_ids)\x27)
            ->groupBy(\x27hit_day\x27);
    }

    private function createSentSubQuery(): QueryBuilder
    {
        return \$this->createBasicStatsSubQuery(\x27date_sent\x27, \x27sent_day\x27, \x27sent_count\x27);
    }

    private function createReadSubQuery(): QueryBuilder
    {
        return \$this->createBasicStatsSubQuery(\x27date_read\x27, \x27read_day\x27, \x27read_count\x27)
            ->andWhere(\x27es.is_read = 1\x27);
    }

    private function createClicksHourlySubQuery(): QueryBuilder
    {
        return \$this->connection->createQueryBuilder()
            ->select(
                \x27TIME_FORMAT(TIMESTAMPADD(SECOND, :timezoneOffset, ph.date_hit), :format) AS hit_hour\x27,
                \x27COUNT(DISTINCT ph.id) AS hit_count\x27
            )
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27es\x27)
            ->join(\x27es\x27, MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27ph\x27, \x27es.lead_id = ph.lead_id\x27)
            ->join(\x27es\x27, MAUTIC_TABLE_PREFIX.\x27channel_url_trackables\x27, \x27cut\x27, \x27cut.channel_id = es.email_id AND cut.redirect_id = ph.redirect_id\x27)
            ->where(\x27ph.date_hit BETWEEN :dateFrom AND :dateTo\x27)
            ->andWhere(\x27ph.source = :email_source\x27)
            ->andWhere(\x27cut.channel = :email_source\x27)
            ->andWhere(\x27es.source = :campaign_event_source\x27)
            ->andWhere(\x27es.source_id IN (:source_ids)\x27)
            ->groupBy(\x27hit_hour\x27)
            ->orderBy(\x27hit_hour\x27, \x27ASC\x27);
    }

    private function createSentHourlySubQuery(): QueryBuilder
    {
        return \$this->createBasicHourlyStatsSubQuery(\x27date_sent\x27, \x27sent_hour\x27, \x27sent_count\x27);
    }

    private function createReadHourlySubQuery(): QueryBuilder
    {
        return \$this->createBasicHourlyStatsSubQuery(\x27date_read\x27, \x27read_hour\x27, \x27read_count\x27)
            ->andWhere(\x27es.is_read = 1\x27);
    }

    private function createBasicStatsSubQuery(string \$dateColumn, string \$groupByAlias, string \$countAlias): QueryBuilder
    {
        return \$this->connection->createQueryBuilder()
            ->select(
                \"WEEKDAY(TIMESTAMPADD(SECOND, :timezoneOffset, \$dateColumn)) AS \$groupByAlias\",
                \"COUNT(id) AS \$countAlias\"
            )
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27es\x27)
            ->where(\"es.\$dateColumn IS NOT NULL\")
            ->andWhere(\"es.\$dateColumn BETWEEN :dateFrom AND :dateTo\")
            ->andWhere(\x27es.source = :campaign_event_source\x27)
            ->andWhere(\x27es.source_id IN (:source_ids)\x27)
            ->groupBy(\$groupByAlias)
            ->orderBy(\$groupByAlias);
    }

    private function createBasicHourlyStatsSubQuery(string \$dateColumn, string \$groupByAlias, string \$countAlias): QueryBuilder
    {
        return \$this->connection->createQueryBuilder()
            ->select(
                \"TIME_FORMAT(TIMESTAMPADD(SECOND, :timezoneOffset, \$dateColumn), :format) AS \$groupByAlias\",
                \"COUNT(id) AS \$countAlias\"
            )
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27es\x27)
            ->where(\"es.\$dateColumn IS NOT NULL\")
            ->andWhere(\"es.\$dateColumn BETWEEN :dateFrom AND :dateTo\")
            ->andWhere(\x27es.source = :campaign_event_source\x27)
            ->andWhere(\x27es.source_id IN (:source_ids)\x27)
            ->groupBy(\$groupByAlias)
            ->orderBy(\$groupByAlias, \x27ASC\x27)
            ->setMaxResults(24);
    }

    private function createDaysSubQuery(): QueryBuilder
    {
        \$subQuery  = \$this->connection->createQueryBuilder();
        \$daysQuery = \x270 AS day\x27;
        for (\$i = 1; \$i < 7; ++\$i) {
            \$daysQuery .= sprintf(\x27 UNION ALL SELECT %d AS day\x27, \$i);
        }

        return \$subQuery->select(\$daysQuery);
    }

    private function createHoursSubQuery(): QueryBuilder
    {
        \$subQuery    = \$this->connection->createQueryBuilder();
        \$hoursString = \x2700 AS hour\x27;
        for (\$i = 1; \$i < 24; ++\$i) {
            \$hoursString .= sprintf(\x27 UNION ALL SELECT %02d AS hour\x27, \$i);
        }

        return \$subQuery->select(\$hoursString);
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
        return "@bundles/EmailBundle/Stats/EmailPeriodMetrics.php";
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
        return new Source("", "@bundles/EmailBundle/Stats/EmailPeriodMetrics.php", "/var/www/html/mautic/app/bundles/EmailBundle/Stats/EmailPeriodMetrics.php");
    }
}
