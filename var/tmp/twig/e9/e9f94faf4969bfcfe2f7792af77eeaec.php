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

/* @bundles/SmsBundle/Broadcast/BroadcastQuery.php */
class __TwigTemplate_367add45899b972ba6799f0b6e724c70 extends Template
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

namespace Mautic\\SmsBundle\\Broadcast;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CampaignBundle\\Entity\\ContactLimiterTrait;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\ChannelBundle\\Entity\\MessageQueue;
use Mautic\\SmsBundle\\Entity\\Sms;
use Mautic\\SmsBundle\\Model\\SmsModel;

class BroadcastQuery
{
    use ContactLimiterTrait;

    /**
     * @var \\Doctrine\\DBAL\\Query\\QueryBuilder
     */
    private \$query;

    public function __construct(
        private EntityManager \$entityManager,
        private SmsModel \$smsModel,
    ) {
    }

    public function getPendingContacts(Sms \$sms, ContactLimiter \$contactLimiter): array
    {
        \$query = \$this->getBasicQuery(\$sms);
        \$query->select(\x27DISTINCT l.id, ll.id as listId\x27);
        \$this->updateQueryFromContactLimiter(\x27lll\x27, \$query, \$contactLimiter);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return bool|string
     */
    public function getPendingCount(Sms \$sms)
    {
        \$query = \$this->getBasicQuery(\$sms);
        \$query->select(\x27COUNT(DISTINCT l.id)\x27);

        return \$query->executeQuery()->fetchOne();
    }

    /**
     * @return \\Doctrine\\DBAL\\Query\\QueryBuilder
     */
    private function getBasicQuery(Sms \$sms)
    {
        \$this->query = \$this->smsModel->getRepository()->getSegmentsContactsQuery(\$sms->getId());
        \$this->query->andWhere(
            \$this->query->expr()->or(
                \$this->query->expr()->or(
                    \$this->query->expr()->isNotNull(\x27l.mobile\x27),
                    \$this->query->expr()->neq(\x27l.mobile\x27, \$this->query->expr()->literal(\x27\x27))
                ),
                \$this->query->expr()->or(
                    \$this->query->expr()->isNotNull(\x27l.phone\x27),
                    \$this->query->expr()->neq(\x27l.phone\x27, \$this->query->expr()->literal(\x27\x27))
                )
            )
        );
        \$this->excludeStatsRecords(\$sms->getId());
        \$this->excludeDnc();
        \$this->excludeQueue();

        return \$this->query;
    }

    private function excludeStatsRecords(int \$smsId): void
    {
        // Do not include leads that have already received text message
        \$statQb = \$this->entityManager->getConnection()->createQueryBuilder();
        \$statQb->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sms_message_stats\x27, \x27stat\x27)
            ->where(
                \$statQb->expr()->and(
                    \$statQb->expr()->eq(\x27stat.lead_id\x27, \x27l.id\x27),
                    \$statQb->expr()->eq(\x27stat.sms_id\x27, \$smsId)
                )
            );

        \$this->query->andWhere(sprintf(\x27NOT EXISTS (%s)\x27, \$statQb->getSQL()));
    }

    private function excludeDnc(): void
    {
        // Do not include leads in the do not contact table
        \$dncQb = \$this->entityManager->getConnection()->createQueryBuilder();
        \$dncQb->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27)
            ->where(
                \$dncQb->expr()->and(
                    \$dncQb->expr()->eq(\x27dnc.lead_id\x27, \x27l.id\x27),
                    \$dncQb->expr()->eq(\x27dnc.channel\x27, \$dncQb->expr()->literal(\x27sms\x27))
                )
            );
        \$this->query->andWhere(sprintf(\x27NOT EXISTS (%s)\x27, \$dncQb->getSQL()));
    }

    private function excludeQueue(): void
    {
        // Do not include contacts where the message is pending in the message queue
        \$mqQb = \$this->entityManager->getConnection()->createQueryBuilder();
        \$mqQb->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27message_queue\x27, \x27mq\x27)
            ->where(
                \$mqQb->expr()->and(
                    \$mqQb->expr()->eq(\x27mq.lead_id\x27, \x27l.id\x27),
                    \$mqQb->expr()->neq(\x27mq.status\x27, \$mqQb->expr()->literal(MessageQueue::STATUS_SENT)),
                    \$mqQb->expr()->eq(\x27mq.channel\x27, \$mqQb->expr()->literal(\x27sms\x27))
                )
            );
        \$this->query->andWhere(sprintf(\x27NOT EXISTS (%s)\x27, \$mqQb->getSQL()));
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
        return "@bundles/SmsBundle/Broadcast/BroadcastQuery.php";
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
        return new Source("", "@bundles/SmsBundle/Broadcast/BroadcastQuery.php", "/var/www/html/mautic/app/bundles/SmsBundle/Broadcast/BroadcastQuery.php");
    }
}
