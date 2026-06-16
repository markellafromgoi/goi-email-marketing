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

/* @bundles/NotificationBundle/Entity/StatRepository.php */
class __TwigTemplate_7dd0e49a93928f99766add54092eb8b6 extends Template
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

namespace Mautic\\NotificationBundle\\Entity;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

/**
 * @extends CommonRepository<Stat>
 */
class StatRepository extends CommonRepository
{
    /**
     * @return mixed
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getNotificationStatus(\$trackingHash)
    {
        \$q = \$this->createQueryBuilder(\x27s\x27);
        \$q->select(\x27s\x27)
            ->leftJoin(\x27s.lead\x27, \x27l\x27)
            ->leftJoin(\x27s.notification\x27, \x27e\x27)
            ->where(
                \$q->expr()->eq(\x27s.trackingHash\x27, \x27:hash\x27)
            )
            ->setParameter(\x27hash\x27, \$trackingHash);

        \$result = \$q->getQuery()->getResult();

        return (!empty(\$result)) ? \$result[0] : null;
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function getSentStats(\$notificationId, \$listId = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27push_notification_stats\x27, \x27s\x27)
            ->where(\x27s.notification_id = :notification\x27)
            ->setParameter(\x27notification\x27, \$notificationId);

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
     * @param int|array \$notificationIds
     * @param int       \$listId
     *
     * @return int
     */
    public function getSentCount(\$notificationIds = null, \$listId = null)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(s.id) as sent_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27push_notification_stats\x27, \x27s\x27);

        if (\$notificationIds) {
            if (!is_array(\$notificationIds)) {
                \$notificationIds = [(int) \$notificationIds];
            }
            \$q->where(
                \$q->expr()->in(\x27s.notification_id\x27, \$notificationIds)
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
     * @param array|int \$notificationIds
     * @param int       \$listId
     *
     * @return int
     */
    public function getReadCount(\$notificationIds = null, \$listId = null)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(s.id) as read_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27push_notification_stats\x27, \x27s\x27);

        if (\$notificationIds) {
            if (!is_array(\$notificationIds)) {
                \$notificationIds = [(int) \$notificationIds];
            }
            \$q->where(
                \$q->expr()->in(\x27s.notification_id\x27, \$notificationIds)
            );
        }

        if (\$listId) {
            \$q->andWhere(\x27s.list_id = \x27.(int) \$listId);
        }

        \$q->andWhere(\x27is_read = :true\x27)
            ->setParameter(\x27true\x27, true, \x27boolean\x27);
        \$results = \$q->executeQuery()->fetchAllAssociative();

        return (isset(\$results[0])) ? \$results[0][\x27read_count\x27] : 0;
    }

    /**
     * Get pie graph data for Sent, Read and Failed notifications count.
     *
     * @param QueryBuilder \$query
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getMostNotifications(\$query, \$limit = 10, \$offset = 0): array
    {
        \$query
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get sent counts based grouped by notification Id.
     *
     * @param array \$notificationIds
     */
    public function getSentCounts(\$notificationIds = [], ?\\DateTime \$fromDate = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.notification_id, count(n.id) as sentcount\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27push_notification_stats\x27, \x27s\x27)
            ->where(
                \$q->expr()->in(\x27s.notification_id\x27, \$notificationIds)
            );

        if (null !== \$fromDate) {
            // make sure the date is UTC
            \$dt = new DateTimeHelper(\$fromDate);
            \$q->andWhere(
                \$q->expr()->gte(\x27s.date_read\x27, \$q->expr()->literal(\$dt->toUtcString()))
            );
        }
        \$q->groupBy(\x27s.notification_id\x27);

        // get a total number of sent notifications first
        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$counts = [];

        foreach (\$results as \$r) {
            \$counts[\$r[\x27notification_id\x27]] = \$r[\x27sentcount\x27];
        }

        return \$counts;
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27push_notification_stats\x27)
            ->set(\x27notification_id\x27, (int) \$toLeadId)
            ->where(\x27notification_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    /**
     * Delete a stat.
     */
    public function deleteStat(\$id): void
    {
        \$this->_em->getConnection()->delete(MAUTIC_TABLE_PREFIX.\x27push_notification_stats\x27, [\x27id\x27 => (int) \$id]);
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
        return "@bundles/NotificationBundle/Entity/StatRepository.php";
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
        return new Source("", "@bundles/NotificationBundle/Entity/StatRepository.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Entity/StatRepository.php");
    }
}
