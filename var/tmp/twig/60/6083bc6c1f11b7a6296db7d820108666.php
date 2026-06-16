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

/* @bundles/WebhookBundle/Entity/LogRepository.php */
class __TwigTemplate_8a79d94921ab2a7c1af109aec326f132 extends Template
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

namespace Mautic\\WebhookBundle\\Entity;

use Doctrine\\DBAL\\ParameterType;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Log>
 */
class LogRepository extends CommonRepository
{
    private const LOG_DELETE_BATCH_SIZE = 5000;

    /**
     * @return int[]
     */
    public function getWebhooksBasedOnLogLimit(int \$logMaxLimit): array
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder();
        \$qb->select(\x27webhook_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27webhook_logs\x27, \$this->getTableAlias())
            ->groupBy(\x27webhook_id\x27)
            ->having(\x27count(id) > :logMaxLimit\x27)
            ->setParameter(\x27logMaxLimit\x27, \$logMaxLimit);

        return array_map(
            static fn (\$row): int => (int) \$row[\x27webhook_id\x27],
            \$qb->executeQuery()->fetchAllAssociative()
        );
    }

    /**
     * Retains a rolling number of log records for a webhook id.
     */
    public function removeLimitExceedLogs(int \$webHookId, int \$logMax): int
    {
        \$deletedLogs   = 0;
        \$table_name    = \$this->getTableName();
        \$conn          = \$this->getEntityManager()->getConnection();

        \$id = \$conn->createQueryBuilder()
            ->select(\x27id\x27)
            ->from(\$table_name)
            ->where(\x27webhook_id = \x27.\$webHookId)
            ->orderBy(\x27id\x27, \x27DESC\x27)
            ->setMaxResults(1)
            ->setFirstResult(\$logMax) // if log max limit is 1000 then it will fetch id of 1001\x27th record from last and we will delete all log which have id less than or equal to this id.
            ->executeQuery()->fetchOne();

        if (\$id) {
            \$sql = \"DELETE FROM {\$table_name} WHERE webhook_id = (?) and id <= (?) LIMIT \".self::LOG_DELETE_BATCH_SIZE;
            while (\$rows = \$conn->executeStatement(\$sql, [\$webHookId, \$id], [ParameterType::INTEGER, ParameterType::INTEGER])) {
                \$deletedLogs += \$rows;
            }
        }

        return \$deletedLogs;
    }

    /**
     * Lets assume that all HTTP status codes 2** are a success.
     * This method will count the latest success codes until the \$limit
     * and divide them with the all requests until the limit.
     *
     * 0 = 100% responses failed
     * 1 = 100% responses are successful
     * null = no log rows yet
     *
     * @param int \$webhookId
     * @param int \$limit
     *
     * @return float|null
     */
    public function getSuccessVsErrorStatusCodeRatio(\$webhookId, \$limit)
    {
        // Generate query to select last X = \$limit rows
        \$selectqb = \$this->_em->getConnection()->createQueryBuilder();
        \$selectqb->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27webhook_logs\x27, \$this->getTableAlias())
            ->where(\$this->getTableAlias().\x27.webhook_id = :webhookId\x27)
            ->setFirstResult(0)
            ->setMaxResults(\$limit)
            ->orderBy(\$this->getTableAlias().\x27.date_added\x27, \x27DESC\x27);

        // Count all responses
        \$countAllQb = \$this->_em->getConnection()->createQueryBuilder();
        \$countAllQb->select(\x27COUNT(\x27.\$this->getTableAlias().\x27.id) AS thecount\x27)
            ->from(sprintf(\x27(%s)\x27, \$selectqb->getSQL()), \$this->getTableAlias())
            ->setParameter(\x27webhookId\x27, \$webhookId);

        \$result = \$countAllQb->executeQuery()->fetchAssociative();

        if (isset(\$result[\x27thecount\x27])) {
            \$allCount = (int) \$result[\x27thecount\x27];
        } else {
            return null;
        }

        // Count successful responses
        \$countSuccessQb = \$this->_em->getConnection()->createQueryBuilder();
        \$countSuccessQb->select(\x27COUNT(\x27.\$this->getTableAlias().\x27.id) AS thecount\x27)
            ->from(sprintf(\x27(%s)\x27, \$selectqb->getSQL()), \$this->getTableAlias())
            ->andWhere(\$countSuccessQb->expr()->gte(\$this->getTableAlias().\x27.status_code\x27, 200))
            ->andWhere(\$countSuccessQb->expr()->lt(\$this->getTableAlias().\x27.status_code\x27, 300))
            ->setParameter(\x27webhookId\x27, \$webhookId);

        \$result = \$countSuccessQb->executeQuery()->fetchAssociative();

        if (isset(\$result[\x27thecount\x27])) {
            \$successCount = (int) \$result[\x27thecount\x27];
        }

        if (!empty(\$allCount) && isset(\$successCount)) {
            return \$successCount / \$allCount;
        }

        return null;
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
        return "@bundles/WebhookBundle/Entity/LogRepository.php";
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
        return new Source("", "@bundles/WebhookBundle/Entity/LogRepository.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Entity/LogRepository.php");
    }
}
