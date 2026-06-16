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

/* @bundles/WebhookBundle/Entity/WebhookQueueRepository.php */
class __TwigTemplate_717d5c607390e981539214ae55d4a980 extends Template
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

use Doctrine\\DBAL\\ArrayParameterType;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

/**
 * @extends CommonRepository<WebhookQueue>
 */
class WebhookQueueRepository extends CommonRepository
{
    /**
     * Deletes all the webhook queues by ID.
     *
     * @param \$idList array of webhookqueue IDs
     */
    public function deleteQueuesById(array \$idList): void
    {
        // don\x27t process the list if there are no items in it
        if (!count(\$idList)) {
            return;
        }

        \$qb = \$this->_em->getConnection()->createQueryBuilder();
        \$qb->delete(MAUTIC_TABLE_PREFIX.\x27webhook_queue\x27)
            ->where(
                \$qb->expr()->in(\x27id\x27, \$idList)
            )
            ->executeStatement();
    }

    /**
     * @param array<int> \$idList
     */
    public function incrementRetryCount(array \$idList): void
    {
        if (!count(\$idList)) {
            return;
        }

        \$qb = \$this->_em->getConnection()->createQueryBuilder();
        \$qb->update(MAUTIC_TABLE_PREFIX.\x27webhook_queue\x27)
            ->where(
                \$qb->expr()->in(\x27id\x27, \x27:ids\x27)
            )
            ->set(\x27retries\x27, \x27retries + 1\x27)
            ->set(\x27date_modified\x27, \x27:date_modified\x27)
            ->setParameter(\x27ids\x27, \$idList, ArrayParameterType::INTEGER)
            ->setParameter(\x27date_modified\x27, (new \\DateTimeImmutable())->format(DateTimeHelper::FORMAT_DB))
            ->executeStatement();
    }

    /**
     * Check if there is webhook to process.
     */
    public function exists(int \$id): bool
    {
        \$qb     = \$this->_em->getConnection()->createQueryBuilder();
        \$result = \$qb->select(\$this->getTableAlias().\x27.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27webhook_queue\x27, \$this->getTableAlias())
            ->where(\$this->getTableAlias().\x27.webhook_id = :id\x27)
            ->setParameter(\x27id\x27, \$id)
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchOne();

        return (bool) \$result;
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
        return "@bundles/WebhookBundle/Entity/WebhookQueueRepository.php";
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
        return new Source("", "@bundles/WebhookBundle/Entity/WebhookQueueRepository.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Entity/WebhookQueueRepository.php");
    }
}
