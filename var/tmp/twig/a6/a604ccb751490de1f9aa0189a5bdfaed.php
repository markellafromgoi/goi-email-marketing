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

/* @bundles/CoreBundle/Entity/AuditLogRepository.php */
class __TwigTemplate_d03cf59174d3d4e11030f00edb9dcbbd extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\Exception as DBALException;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;
use Mautic\\UserBundle\\Entity\\User;

/**
 * @extends CommonRepository<AuditLog>
 */
class AuditLogRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * @return int
     */
    public function getAuditLogsCount(Lead \$lead, ?array \$filters = null)
    {
        \$query = \$this->_em->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27audit_log\x27, \x27al\x27)
            ->select(\x27count(*)\x27)
            ->where(\x27al.object = \\\x27lead\\\x27\x27)
            ->andWhere(\x27al.object_id = :id\x27)
            ->setParameter(\x27id\x27, \$lead->getId());

        if (is_array(\$filters) && !empty(\$filters[\x27search\x27])) {
            \$query->andWhere(\x27al.details LIKE :search\x27)
                ->setParameter(\x27search\x27, \x27%\x27.\$filters[\x27search\x27].\x27%\x27);
        }

        if (is_array(\$filters) && !empty(\$filters[\x27includeEvents\x27])) {
            \$includeList = \"\x27\".implode(\"\x27,\x27\", \$filters[\x27includeEvents\x27]).\"\x27\";
            \$query->andWhere(\x27al.action in (\x27.\$includeList.\x27)\x27);
        }

        if (is_array(\$filters) && !empty(\$filters[\x27excludeEvents\x27])) {
            \$excludeList = \"\x27\".implode(\"\x27,\x27\", \$filters[\x27excludeEvents\x27]).\"\x27\";
            \$query->andWhere(\x27al.action not in (\x27.\$excludeList.\x27)\x27);
        }

        return \$query->executeQuery()->fetchOne();
    }

    /**
     * @param int \$page
     * @param int \$limit
     *
     * @return array
     */
    public function getAuditLogs(Lead \$lead, ?array \$filters = null, ?array \$orderBy = null, \$page = 1, \$limit = 25)
    {
        \$query = \$this->createQueryBuilder(\x27al\x27)
            ->select(\x27al.userName, al.userId, al.bundle, al.object, al.objectId, al.action, al.details, al.dateAdded, al.ipAddress\x27)
            ->where(\x27al.bundle = \\\x27lead\\\x27\x27)
            ->andWhere(\x27al.object = \\\x27lead\\\x27\x27)
            ->andWhere(\x27al.objectId = :id\x27)
            ->setParameter(\x27id\x27, \$lead->getId());

        if (is_array(\$filters) && !empty(\$filters[\x27search\x27])) {
            \$query->andWhere(\x27al.details LIKE :search\x27)
                ->setParameter(\x27search\x27, \x27%\x27.\$filters[\x27search\x27].\x27%\x27);
        }

        if (is_array(\$filters) && !empty(\$filters[\x27includeEvents\x27])) {
            \$includeList = \"\x27\".implode(\"\x27,\x27\", \$filters[\x27includeEvents\x27]).\"\x27\";
            \$query->andWhere(\x27al.action in (\x27.\$includeList.\x27)\x27);
        }

        if (is_array(\$filters) && !empty(\$filters[\x27excludeEvents\x27])) {
            \$excludeList = \"\x27\".implode(\"\x27,\x27\", \$filters[\x27excludeEvents\x27]).\"\x27\";
            \$query->andWhere(\x27al.action not in (\x27.\$excludeList.\x27)\x27);
        }

        if (0 === \$page) {
            \$page = 1;
        }
        \$query->setFirstResult((\$page - 1) * \$limit);
        \$query->setMaxResults(\$limit);

        if (is_array(\$orderBy)) {
            \$orderdir = \x27ASC\x27;
            \$order    = \x27id\x27;
            if (isset(\$orderBy[0])) {
                \$order = \$orderBy[0];
            }
            if (isset(\$orderBy[1])) {
                \$orderdir = \$orderBy[1];
            }
            if (!str_starts_with(\$order, \x27al.\x27)) {
                \$order = \x27al.\x27.\$order;
            }

            \$query->orderBy(\$order, \$orderdir);
        }

        return \$query->getQuery()->getArrayResult();
    }

    /**
     * @return array
     */
    public function getAuditLogsForLeads(array \$listOfContacts, ?array \$filters = null, ?array \$orderBy = null, \$dateAdded = null)
    {
        \$query = \$this->createQueryBuilder(\x27al\x27)
            ->select(\x27al.userName, al.userId, al.bundle, al.object, al.objectId, al.action, al.details, al.dateAdded, al.ipAddress\x27)
            ->where(\x27al.bundle = \\\x27lead\\\x27\x27)
            ->andWhere(\x27al.object = \\\x27lead\\\x27\x27);
        \$query
            ->andWhere(\$query->expr()->in(\x27al.objectId\x27, \$listOfContacts));

        if (is_array(\$filters) && !empty(\$filters[\x27search\x27])) {
            \$query->andWhere(\x27al.details LIKE :search\x27)
                ->setParameter(\x27search\x27, \x27%\x27.\$filters[\x27search\x27].\x27%\x27);
        }

        if (is_array(\$filters) && !empty(\$filters[\x27includeEvents\x27])) {
            \$includeList = \"\x27\".implode(\"\x27,\x27\", \$filters[\x27includeEvents\x27]).\"\x27\";
            \$query->andWhere(\x27al.action in (\x27.\$includeList.\x27)\x27);
        }

        if (\$dateAdded) {
            \$query->andWhere(\$query->expr()->gte(\x27al.dateAdded\x27, \x27:dateAdded\x27))->setParameter(\x27dateAdded\x27, \$dateAdded);
        }

        if (is_array(\$filters) && !empty(\$filters[\x27excludeEvents\x27])) {
            \$excludeList = \"\x27\".implode(\"\x27,\x27\", \$filters[\x27excludeEvents\x27]).\"\x27\";
            \$query->andWhere(\x27al.action not in (\x27.\$excludeList.\x27)\x27);
        }

        if (is_array(\$orderBy)) {
            \$orderdir = \x27DESC\x27;
            \$order    = \x27id\x27;
            if (isset(\$orderBy[0])) {
                \$order = \$orderBy[0];
            }
            if (isset(\$orderBy[1])) {
                \$orderdir = \$orderBy[1];
            }
            if (!str_starts_with(\$order, \x27al.\x27)) {
                \$order = \x27al.\x27.\$order;
            }

            \$query->orderBy(\$order, \$orderdir);
        }

        return \$query->getQuery()->getArrayResult();
    }

    /**
     * Get array of objects which belongs to the object.
     *
     * @param string|null \$object
     * @param string|null \$id
     * @param int         \$limit
     *
     * @return array
     */
    public function getLogForObject(\$object = null, \$id = null, \$limit = 10, \$afterDate = null, \$bundle = null)
    {
        \$query = \$this->createQueryBuilder(\x27al\x27)
            ->select(\x27al.userName, al.userId, al.bundle, al.object, al.objectId, al.action, al.details, al.dateAdded, al.ipAddress\x27)
            ->where(\x27al.object != :category\x27)
            ->setParameter(\x27category\x27, \x27category\x27);

        if (null != \$object && null !== \$id) {
            \$query
                ->andWhere(\x27al.object = :object\x27)
                ->andWhere(\x27al.objectId = :id\x27)
                ->setParameter(\x27object\x27, \$object)
                ->setParameter(\x27id\x27, \$id);
        }

        if (\$bundle) {
            \$query->andWhere(\x27al.bundle = :bundle\x27)
                ->setParameter(\x27bundle\x27, \$bundle);
        }

        // Prevent InnoDB shared IDs
        if (\$afterDate) {
            \$query->andWhere(
                \$query->expr()->gte(\x27al.dateAdded\x27, \x27:date\x27)
            )
                ->setParameter(\x27date\x27, \$afterDate);
        }

        \$query->orderBy(\x27al.dateAdded\x27, Order::Descending->value)
            ->setMaxResults(\$limit);

        return \$query->getQuery()->getArrayResult();
    }

    /**
     * @return array
     */
    public function getLeadIpLogs(?Lead \$lead = null, array \$options = [])
    {
        \$qb  = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$sqb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$sqb
            ->select(\x27MAX(l.date_added) as date_added, MIN(l.id) as id, l.ip_address, l.object_id as lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27audit_log\x27, \x27l\x27)
            ->where(
                \$sqb->expr()->and(
                    \$sqb->expr()->eq(\x27l.bundle\x27, \$sqb->expr()->literal(\x27lead\x27)),
                    \$sqb->expr()->eq(\x27l.object\x27, \$sqb->expr()->literal(\x27lead\x27)),
                    \$sqb->expr()->eq(\x27l.action\x27, \$sqb->expr()->literal(\x27ipadded\x27))
                )
            )
            ->groupBy(\x27l.ip_address\x27);

        if (\$lead instanceof Lead) {
            \$dateTimeFormat = \x27Y-m-d H:i:s\x27;

            // Just a check to ensure reused IDs (happens with innodb) doesn\x27t infect data
            \$dateTimeHelper = new DateTimeHelper(\$lead->getDateAdded(), \$dateTimeFormat, \x27local\x27);

            \$sqb->andWhere(
                \$sqb->expr()->and(
                    \$sqb->expr()->eq(\x27l.object_id\x27, \$lead->getId()),
                    \$sqb->expr()->gte(\x27l.date_added\x27, \$sqb->expr()->literal(\$dateTimeHelper->toUtcString(\$dateTimeFormat)))
                )
            );
        }

        \$qb
            ->select(\x27ip.date_added, ip.ip_address, ip.lead_id, ip.id\x27)
            ->from(sprintf(\x27(%s)\x27, \$sqb->getSQL()), \x27ip\x27);

        return \$this->getTimelineResults(\$qb, \$options, \x27ip.ip_address\x27, \x27ip.date_added\x27, [], [\x27date_added\x27]);
    }

    /**
     * @return array<mixed>
     */
    public function getLogsForUser(User \$user, int \$limit = 15): array
    {
        \$query = \$this->createQueryBuilder(\x27al\x27)
            ->select(\x27al.userName, al.userId, al.bundle, al.object,
            al.objectId, al.action, al.details, al.dateAdded, al.ipAddress\x27)
            ->where(\x27al.bundle = \\\x27user\\\x27\x27)
            ->andWhere(\x27al.userId = :user_id\x27)
            ->setParameter(\x27user_id\x27, \$user->getId())
            ->orderBy(\x27al.dateAdded\x27, \x27DESC\x27)
            ->setMaxResults(\$limit);

        return \$query->getQuery()->getArrayResult();
    }

    /**
     * @throws DBALException
     */
    public function anonymizeAllIpAddress(): int
    {
        \$table_name = \$this->getTableName();
        \$sql        = \"UPDATE {\$table_name} SET ip_address = \x27*.*.*.*\x27 WHERE ip_address != \x27*.*.*.*\x27\";
        \$conn       = \$this->getEntityManager()->getConnection();

        return \$conn->executeStatement(\$sql);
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
        return "@bundles/CoreBundle/Entity/AuditLogRepository.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/AuditLogRepository.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/AuditLogRepository.php");
    }
}
