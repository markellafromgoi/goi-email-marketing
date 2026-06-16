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

/* @bundles/LeadBundle/Entity/FrequencyRuleRepository.php */
class __TwigTemplate_c0c5412cd2b9986db65b2c221190c7b5 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<FrequencyRule>
 */
class FrequencyRuleRepository extends CommonRepository
{
    /**
     * @param string      \$channel
     * @param array       \$leadIds
     * @param string|null \$defaultFrequencyNumber
     * @param string|null \$defaultFrequencyTime
     * @param string      \$statTable
     * @param string      \$statSentColumn
     * @param string      \$statContactColumn
     */
    public function getAppliedFrequencyRules(
        \$channel,
        \$leadIds,
        \$defaultFrequencyNumber,
        \$defaultFrequencyTime,
        \$statTable = \x27email_stats\x27,
        \$statContactColumn = \x27lead_id\x27,
        \$statSentColumn = \x27date_sent\x27,
    ): array {
        if (empty(\$leadIds)) {
            return [];
        }

        \$frequencyRuleViolations = \$this->getCustomFrequencyRuleViolations(\$channel, \$leadIds, \$statTable, \$statContactColumn, \$statSentColumn);

        if (!\$this->validateDefaultParameters(\$defaultFrequencyNumber, \$defaultFrequencyTime)) {
            // It makes no sense to calculate default rule violations
            // if default parameters are not valid
            return \$frequencyRuleViolations;
        }

        \$defaultRuleViolations = \$this->getDefaultFrequencyRuleViolations(\$leadIds, \$defaultFrequencyNumber, \$defaultFrequencyTime, \$statTable, \$statContactColumn, \$statSentColumn);

        return array_merge(\$frequencyRuleViolations, \$defaultRuleViolations);
    }

    private function validateDefaultParameters(mixed \$number, mixed \$time): bool
    {
        return \$number && \$time;
    }

    public function getFrequencyRules(\$channel = null, \$leadIds = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(
            \x27fr.id, fr.frequency_time, fr.frequency_number, fr.channel, fr.preferred_channel, fr.pause_from_date, fr.pause_to_date, fr.lead_id\x27
        )
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_frequencyrules\x27, \x27fr\x27);

        if (\$channel) {
            \$q->andWhere(\x27fr.channel = :channel\x27)
                ->setParameter(\x27channel\x27, \$channel);
        }

        \$groupByLeads = is_array(\$leadIds);
        if (\$leadIds) {
            if (\$groupByLeads) {
                \$q->andWhere(
                    \$q->expr()->in(\x27fr.lead_id\x27, \$leadIds)
                );
            } else {
                \$q->andWhere(\x27fr.lead_id = :leadId\x27)
                    ->setParameter(\x27leadId\x27, (int) \$leadIds);
            }
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$frequencyRules = [];

        foreach (\$results as \$result) {
            if (\$groupByLeads) {
                if (!isset(\$frequencyRules[\$result[\x27lead_id\x27]])) {
                    \$frequencyRules[\$result[\x27lead_id\x27]] = [];
                }

                \$frequencyRules[\$result[\x27lead_id\x27]][\$result[\x27channel\x27]] = \$result;
            } else {
                \$frequencyRules[\$result[\x27channel\x27]] = \$result;
            }
        }

        return \$frequencyRules;
    }

    public function getPreferredChannel(\$leadId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27fr.id, fr.frequency_time, fr.frequency_number, fr.channel, fr.pause_from_date, fr.pause_to_date\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_frequencyrules\x27, \x27fr\x27);
        \$q->where(\x27fr.preferred_channel = :preferredChannel\x27)
            ->setParameter(\x27preferredChannel\x27, true, \x27boolean\x27);
        if (\$leadId) {
            \$q->andWhere(\x27fr.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$leadId);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param string \$channel
     * @param string \$statTable
     * @param string \$statContactColumn
     * @param string \$statSentColumn
     */
    private function getCustomFrequencyRuleViolations(\$channel, array \$leadIds, \$statTable, \$statContactColumn, \$statSentColumn): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q->select(\"ch.\$statContactColumn, fr.frequency_number, fr.frequency_time\")
            ->from(MAUTIC_TABLE_PREFIX.\$statTable, \x27ch\x27)
            ->join(\x27ch\x27, MAUTIC_TABLE_PREFIX.\x27lead_frequencyrules\x27, \x27fr\x27, \"ch.{\$statContactColumn} = fr.lead_id\");

        if (\$channel) {
            \$q->andWhere(\x27fr.channel = :channel\x27)
                ->setParameter(\x27channel\x27, \$channel);
        }

        // Preferred channel is stored in this table so they may not have a frequency rule defined but just a preference so exclude them
        \$q->andWhere(\x27fr.frequency_time IS NOT NULL AND fr.frequency_number IS NOT NULL\x27);

        // Calculate the rule timeframe
        \$q->andWhere(
            \x27(ch.\x27.\$statSentColumn.\x27 >= case fr.frequency_time
                 when \\\x27MONTH\\\x27 then DATE_SUB(NOW(),INTERVAL 1 MONTH)
                 when \\\x27DAY\\\x27 then DATE_SUB(NOW(),INTERVAL 1 DAY)
                 when \\\x27WEEK\\\x27 then DATE_SUB(NOW(),INTERVAL 1 WEEK)
                end)\x27
        );

        \$q->andWhere(
            \$q->expr()->in(\"ch.\$statContactColumn\", \$leadIds)
        );

        \$q->groupBy(\"ch.\$statContactColumn, fr.frequency_time, fr.frequency_number\");

        \$q->having(\"count(ch.\$statContactColumn) >= fr.frequency_number\");

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param string \$defaultFrequencyNumber
     * @param string \$defaultFrequencyTime
     * @param string \$statTable
     * @param string \$statContactColumn
     * @param string \$statSentColumn
     *
     * @return array
     */
    private function getDefaultFrequencyRuleViolations(
        array \$leadIds,
        \$defaultFrequencyNumber,
        \$defaultFrequencyTime,
        \$statTable,
        \$statContactColumn,
        \$statSentColumn,
    ) {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$query->select(\"ch.\$statContactColumn\")
            ->from(MAUTIC_TABLE_PREFIX.\$statTable, \x27ch\x27);

        switch (\$defaultFrequencyTime) {
            case \x27MONTH\x27:
                \$since = new \\DateTime(\x27-1 month\x27, new \\DateTimeZone(\x27UTC\x27));
                break;
            case \x27WEEK\x27:
                \$since = new \\DateTime(\x27-1 week\x27, new \\DateTimeZone(\x27UTC\x27));
                break;
            case \x27DAY\x27:
                \$since = new \\DateTime(\x27-1 day\x27, new \\DateTimeZone(\x27UTC\x27));
                break;
            default:
                return [];
        }

        \$query->andWhere(\x27ch.\x27.\$statSentColumn.\x27 >= :frequencyTime\x27)
            ->setParameter(\x27frequencyTime\x27, \$since->format(\x27Y-m-d H:i:s\x27));

        \$query->andWhere(
            \$query->expr()->in(\"ch.\$statContactColumn\", \$leadIds)
        );

        \$hasCustomRules = \$this->tableHasRows(MAUTIC_TABLE_PREFIX.\x27lead_frequencyrules\x27);
        // We don\x27t need to check if users have custom rules if there are no records inside that table
        if (\$hasCustomRules) {
            // Exclude contacts with custom rules defined
            \$subQuery = \$this->getEntityManager()->getConnection()->createQueryBuilder();
            \$subQuery->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27lead_frequencyrules\x27, \x27fr\x27)
                ->where(\"fr.lead_id = ch.{\$statContactColumn}\")
                ->andWhere(\x27fr.frequency_time IS NOT NULL AND fr.frequency_number IS NOT NULL\x27);
            \$query->andWhere(
                sprintf(\x27NOT EXISTS (%s)\x27, \$subQuery->getSQL())
            );
        }

        \$query->groupBy(\"ch.\$statContactColumn\");

        \$query->having(\"count(ch.\$statContactColumn) >= :defaultNumber\")
            ->setParameter(\x27defaultNumber\x27, \$defaultFrequencyNumber);

        \$results = \$query->executeQuery()->fetchAllAssociative();

        foreach (\$results as \$key => \$result) {
            \$results[\$key][\x27frequency_number\x27] = \$defaultFrequencyNumber;
            \$results[\$key][\x27frequency_time\x27]   = \$defaultFrequencyTime;
        }

        return \$results;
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
        return "@bundles/LeadBundle/Entity/FrequencyRuleRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/FrequencyRuleRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/FrequencyRuleRepository.php");
    }
}
