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

/* @bundles/SmsBundle/Entity/StatRepository.php */
class __TwigTemplate_29c637b7e4cc319f3fb9c6647c5f73b2 extends Template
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

namespace Mautic\\SmsBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<Stat>
 */
class StatRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * @return mixed
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getSmsStatus(\$trackingHash)
    {
        \$q = \$this->createQueryBuilder(\x27s\x27);
        \$q->select(\x27s\x27)
            ->leftJoin(\x27s.lead\x27, \x27l\x27)
            ->leftJoin(\x27s.sms\x27, \x27e\x27)
            ->where(
                \$q->expr()->eq(\x27s.trackingHash\x27, \x27:hash\x27)
            )
            ->setParameter(\x27hash\x27, \$trackingHash);

        \$result = \$q->getQuery()->getResult();

        return (!empty(\$result)) ? \$result[0] : null;
    }

    public function getSentStats(\$smsId, \$listId = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sms_messages_stats\x27, \x27s\x27)
            ->where(\x27s.sms_id = :sms\x27)
            ->setParameter(\x27sms\x27, \$smsId);

        if (\$listId) {
            \$q->andWhere(\x27s.list_id = :list\x27)
                ->setParameter(\x27list\x27, \$listId);
        }

        \$result = \$q->executeQuery()->fetchAllAssociative();

        // index by lead
        \$stats = [];
        foreach (\$result as \$r) {
            \$stats[\$r[\x27lead_id\x27]] = \$r[\x27lead_id\x27];
        }

        unset(\$result);

        return \$stats;
    }

    /**
     * @param int|array \$smsIds
     * @param int       \$listId
     *
     * @return int
     */
    public function getSentCount(\$smsIds = null, \$listId = null)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(s.id) as sent_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sms_message_stats\x27, \x27s\x27);

        if (\$smsIds) {
            if (!is_array(\$smsIds)) {
                \$smsIds = [(int) \$smsIds];
            }
            \$q->where(
                \$q->expr()->in(\x27s.sms_id\x27, \$smsIds)
            );
        }

        if (\$listId) {
            \$q->andWhere(\x27s.list_id = \x27.(int) \$listId);
        }

        \$q->andWhere(\x27s.is_failed = :false\x27)
            ->setParameter(\x27false\x27, false, \x27boolean\x27);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        return (isset(\$results[0])) ? \$results[0][\x27sent_count\x27] : 0;
    }

    /**
     * Get a lead\x27s email stat.
     *
     * @param int \$leadId
     *
     * @return array
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getLeadStats(\$leadId, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->from(MAUTIC_TABLE_PREFIX.\x27sms_message_stats\x27, \x27s\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27sms_messages\x27, \x27e\x27, \x27s.sms_id = e.id\x27);

        if (\$leadId) {
            \$query->andWhere(
                \$query->expr()->eq(\x27s.lead_id\x27, \x27:leadId\x27)
            )->setParameter(\x27leadId\x27, \$leadId);
        }

        if (!empty(\$options[\x27basic_select\x27])) {
            \$query->select(
                \x27s.sms_id, s.id, s.date_sent as dateSent, e.name, e.name as sms_name,  s.is_failed as isFailed\x27
            );
        } else {
            \$query->select(
                \x27s.sms_id, s.id, s.date_sent as dateSent, e.name, e.name as sms_name, e.message, e.sms_type as type, s.is_failed as isFailed, s.list_id, l.name as list_name, s.tracking_hash as idHash, s.lead_id, s.details\x27
            )
                ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27l\x27, \x27s.list_id = l.id\x27);
        }

        if (isset(\$options[\x27state\x27])) {
            \$state = \$options[\x27state\x27];
            if (\x27failed\x27 == \$state) {
                \$query->andWhere(
                    \$query->expr()->eq(\x27s.is_failed\x27, 1)
                );
            }
        }
        \$state = \x27sent\x27;

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->or(
                    \$query->expr()->like(\x27e.name\x27, \$query->expr()->literal(\x27%\x27.\$options[\x27search\x27].\x27%\x27))
                )
            );
        }

        if (isset(\$options[\x27fromDate\x27]) && \$options[\x27fromDate\x27]) {
            \$dt = new DateTimeHelper(\$options[\x27fromDate\x27]);
            \$query->andWhere(
                \$query->expr()->gte(\x27s.date_sent\x27, \$query->expr()->literal(\$dt->toUtcString()))
            );
        }

        return \$this->getTimelineResults(
            \$query,
            \$options,
            \x27e.name\x27,
            \x27s.date_\x27.\$state
        );
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27sms_message_stats\x27)
            ->set(\x27sms_id\x27, (int) \$toLeadId)
            ->where(\x27sms_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    /**
     * Delete a stat.
     */
    public function deleteStat(\$id): void
    {
        \$this->_em->getConnection()->delete(MAUTIC_TABLE_PREFIX.\x27sms_message_stats\x27, [\x27id\x27 => (int) \$id]);
    }

    public function getTableAlias(): string
    {
        return \x27s\x27;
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
        return "@bundles/SmsBundle/Entity/StatRepository.php";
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
        return new Source("", "@bundles/SmsBundle/Entity/StatRepository.php", "/var/www/html/mautic/app/bundles/SmsBundle/Entity/StatRepository.php");
    }
}
