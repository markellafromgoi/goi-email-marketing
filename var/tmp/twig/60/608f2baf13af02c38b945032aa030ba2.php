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

/* @bundles/CoreBundle/Entity/NotificationRepository.php */
class __TwigTemplate_c5e57e8ea9d371926bd0cbbc7dadefdf extends Template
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

/**
 * @extends CommonRepository<Notification>
 */
class NotificationRepository extends CommonRepository
{
    public function getTableAlias(): string
    {
        return \x27n\x27;
    }

    public function getDefaultOrder(): array
    {
        return [
            [\x27n.dateAdded\x27, \x27DESC\x27],
        ];
    }

    /**
     * Mark user notifications as read.
     */
    public function markAllReadForUser(\$userId): void
    {
        \$this->_em->getConnection()->update(MAUTIC_TABLE_PREFIX.\x27notifications\x27, [\x27is_read\x27 => 1], [\x27user_id\x27 => (int) \$userId]);
    }

    /**
     * Clear notifications for a user.
     *
     * @throws \\Doctrine\\DBAL\\Exception\\InvalidArgumentException
     */
    public function clearNotificationsForUser(\$userId, \$id = null, \$limit = null): void
    {
        if (!empty(\$id)) {
            \$this->getEntityManager()->getConnection()->update(
                MAUTIC_TABLE_PREFIX.\x27notifications\x27,
                [
                    \x27is_read\x27 => 1,
                ],
                [
                    \x27user_id\x27 => (int) \$userId,
                    \x27id\x27      => \$id,
                ]
            );
        } else {
            // Only mark the first 30 read
            \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
            \$qb->update(MAUTIC_TABLE_PREFIX.\x27notifications\x27)
                ->set(\x27is_read\x27, 1)
                ->where(\x27user_id = \x27.(int) \$userId.\x27 AND is_read = 0\x27)
                ->orderBy(\x27id\x27);

            if (\$limit) {
                // Doctrine API doesn\x27t support updates with limits
                \$this->getEntityManager()->getConnection()->executeStatement(
                    \$qb->getSQL().\" LIMIT \$limit\"
                );
            } else {
                \$qb->executeStatement();
            }
        }
    }

    /**
     * @return mixed|null
     */
    public function getUpstreamLastDate()
    {
        \$qb = \$this->createQueryBuilder(\x27n\x27)
            ->select(\x27partial n.{id, dateAdded}\x27)
            ->where(\x27n.type = :type\x27)
            ->setParameter(\x27type\x27, \x27upstream\x27)
            ->setMaxResults(1);

        /** @var Notification \$result */
        \$result = \$qb->getQuery()->getOneOrNullResult();

        return null === \$result ? null : \$result->getDateAdded();
    }

    /**
     * Fetch notifications for this user.
     *
     * @param bool \$includeRead
     *
     * @return array
     */
    public function getNotifications(\$userId, \$afterId = null, \$includeRead = false, \$type = null, \$limit = null)
    {
        \$qb = \$this->createQueryBuilder(\x27n\x27);

        \$expr = \$qb->expr()->andX(
            \$qb->expr()->eq(\x27IDENTITY(n.user)\x27, (int) \$userId)
        );

        if (\$afterId) {
            \$expr->add(
                \$qb->expr()->gt(\x27n.id\x27, (int) \$afterId)
            );
        }

        if (!\$includeRead) {
            \$expr->add(
                \$qb->expr()->eq(\x27n.isRead\x27, 0)
            );
        }

        if (null !== \$type) {
            \$expr->add(
                \$qb->expr()->eq(\x27n.type\x27, \x27:type\x27)
            );
            \$qb->setParameter(\x27type\x27, \$type);
        }

        \$qb->where(\$expr)
            ->orderBy(\x27n.dateAdded\x27, Order::Descending->value);

        if (\$limit) {
            \$qb->setMaxResults(\$limit);
        }

        return \$qb->getQuery()->getArrayResult();
    }

    public function isDuplicate(int \$userId, string \$deduplicate, \\DateTime \$from): bool
    {
        \$qb = \$this->getEntityManager()
            ->getConnection()
            ->createQueryBuilder();

        \$qb->select(\x271\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27notifications\x27)
            ->where(\x27user_id = :userId\x27)
            ->andWhere(\x27deduplicate = :deduplicate\x27)
            ->andWhere(\x27date_added >= :from\x27)
            ->setParameter(\x27userId\x27, \$userId)
            ->setParameter(\x27deduplicate\x27, \$deduplicate)
            ->setParameter(\x27from\x27, \$from->format(\x27Y-m-d H:i:s\x27))
            ->setMaxResults(1);

        return (bool) \$qb->executeQuery()
            ->fetchOne();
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
        return "@bundles/CoreBundle/Entity/NotificationRepository.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/NotificationRepository.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/NotificationRepository.php");
    }
}
