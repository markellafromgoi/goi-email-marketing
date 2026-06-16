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

/* @bundles/ChannelBundle/Entity/MessageQueueRepository.php */
class __TwigTemplate_6404b6fccb6987660ec675875d963284 extends Template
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

namespace Mautic\\ChannelBundle\\Entity;

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\ArrayParameterType;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<MessageQueue>
 */
class MessageQueueRepository extends CommonRepository
{
    use TimelineTrait;

    public function findMessage(\$channel, \$channelId, \$leadId)
    {
        \$results = \$this->createQueryBuilder(\x27mq\x27)
            ->where(\x27IDENTITY(mq.lead) = :leadId\x27)
            ->andWhere(\x27mq.channel = :channel\x27)
            ->andWhere(\x27mq.channelId = :channelId\x27)
            ->setParameter(\x27leadId\x27, \$leadId)
            ->setParameter(\x27channel\x27, \$channel)
            ->setParameter(\x27channelId\x27, \$channelId)
            ->getQuery()
            ->getResult();

        return (\$results) ? \$results[0] : null;
    }

    /**
     * @return array<int, MessageQueue>
     */
    public function getQueuedMessages(\$limit, \$processStarted, \$channel = null, \$channelId = null)
    {
        \$q = \$this->createQueryBuilder(\x27mq\x27);

        \$q->where(\$q->expr()->eq(\x27mq.success\x27, \x27:success\x27))
            ->andWhere(\$q->expr()->lt(\x27mq.attempts\x27, \x27mq.maxAttempts\x27))
            ->andWhere(\x27mq.lastAttempt is null or mq.lastAttempt < :processStarted\x27)
            ->andWhere(\x27mq.scheduledDate <= :processStarted\x27)
            ->setParameter(\x27success\x27, false, \x27boolean\x27)
            ->setParameter(\x27processStarted\x27, \$processStarted)
            ->indexBy(\x27mq\x27, \x27mq.id\x27);

        \$q->orderBy(\x27mq.priority, mq.scheduledDate\x27, Order::Ascending->value);

        if (\$limit) {
            \$q->setMaxResults((int) \$limit);
        }

        if (\$channel) {
            \$q->andWhere(\$q->expr()->eq(\x27mq.channel\x27, \x27:channel\x27))
                ->setParameter(\x27channel\x27, \$channel);

            if (\$channelId) {
                \$q->andWhere(\$q->expr()->eq(\x27mq.channelId\x27, (int) \$channelId));
            }
        }

        return \$q->getQuery()->getResult();
    }

    public function getQueuedChannelCount(\$channel, ?array \$ids = null): int
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$expr = \$q->expr()->and(
            \$q->expr()->eq(\$this->getTableAlias().\x27.channel\x27, \x27:channel\x27),
            \$q->expr()->neq(\$this->getTableAlias().\x27.status\x27, \x27:status\x27)
        );

        if (!empty(\$ids)) {
            \$expr = \$expr->with(
                \$q->expr()->in(\$this->getTableAlias().\x27.channel_id\x27, \$ids)
            );
        }

        return (int) \$q->select(\x27count(*)\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27message_queue\x27, \$this->getTableAlias())
            ->where(\$expr)
            ->setParameter(\x27channel\x27, \$channel)
            ->setParameter(\x27status\x27, MessageQueue::STATUS_SENT)
            ->setParameter(\x27ids\x27, \$ids, ArrayParameterType::INTEGER)
            ->executeQuery()
            ->fetchOne();
    }

    /**
     * Get a lead\x27s point log.
     *
     * @param int|null \$leadId
     *
     * @return array
     */
    public function getLeadTimelineEvents(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27message_queue\x27, \x27mq\x27)
            ->select(\x27mq.id, mq.lead_id, mq.channel as channelName, mq.channel_id as channelId,
            mq.priority as priority, mq.attempts, mq.success, mq.status, mq.date_published as dateAdded,
            mq.scheduled_date as scheduledDate, mq.last_attempt as lastAttempt, mq.date_sent as dateSent\x27);

        if (\$leadId) {
            \$query->where(\x27mq.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$leadId);
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->like(\x27mq.channel\x27, \x27:search\x27)
            )->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        return \$this->getTimelineResults(\$query, \$options, \x27mq.channel\x27, \x27mq.date_published\x27, [], [\x27dateAdded\x27], null, \x27mq.id\x27);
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
        return "@bundles/ChannelBundle/Entity/MessageQueueRepository.php";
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
        return new Source("", "@bundles/ChannelBundle/Entity/MessageQueueRepository.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Entity/MessageQueueRepository.php");
    }
}
