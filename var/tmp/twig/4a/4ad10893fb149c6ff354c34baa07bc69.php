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

/* @bundles/LeadBundle/Entity/ListLeadRepository.php */
class __TwigTemplate_91b8414f1b39f0a32cf7cbca3fa18da3 extends Template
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
 * @extends CommonRepository<ListLead>
 */
class ListLeadRepository extends CommonRepository
{
    public const DELETE_BATCH_SIZE = 5000;

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        // First check to ensure the \$toLead doesn\x27t already exist
        \$results = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27l.leadlist_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27l\x27)
            ->where(\x27l.lead_id = \x27.\$toLeadId)
            ->executeQuery()
            ->fetchAllAssociative();

        \$lists = [];
        foreach (\$results as \$r) {
            \$lists[] = \$r[\x27leadlist_id\x27];
        }

        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId);

        if (!empty(\$lists)) {
            \$q->andWhere(
                \$q->expr()->notIn(\x27leadlist_id\x27, \$lists)
            )->executeStatement();

            // Delete remaining leads as the new lead already belongs
            \$this->_em->getConnection()->createQueryBuilder()
                ->delete(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27)
                ->where(\x27lead_id = \x27.(int) \$fromLeadId)
                ->executeStatement();
        } else {
            \$q->executeStatement();
        }
    }

    /**
     * @param mixed[] \$filters
     */
    public function getContactsCountBySegment(int \$segmentId, array \$filters = []): int
    {
        \$qb = \$this->createQueryBuilder(\x27ll\x27);
        \$qb->select(\x27count(ll.list) as count\x27)
            ->where(\x27ll.list = :segmentId\x27)
            ->setParameter(\x27segmentId\x27, \$segmentId);

        foreach (\$filters as \$colName => \$val) {
            \$entityFieldName = lcfirst(str_replace(\x27 \x27, \x27\x27, ucwords(str_replace(\x27_\x27, \x27 \x27, \$colName))));
            \$qb->andWhere(sprintf(\x27ll.%s=:%s\x27, \$entityFieldName, \$entityFieldName));
            \$qb->setParameter(\$entityFieldName, \$val);
        }

        return (int) \$qb->getQuery()->getSingleScalarResult();
    }

    public function deleteAnonymousContacts(): int
    {
        \$conn           = \$this->getEntityManager()->getConnection();
        \$tableName      = \$this->getTableName();
        \$leadsTableName = MAUTIC_TABLE_PREFIX.\x27leads\x27;
        \$tempTableName  = \x27to_delete\x27;
        \$conn->executeQuery(sprintf(\x27DROP TEMPORARY TABLE IF EXISTS %s\x27, \$tempTableName));
        \$conn->executeQuery(sprintf(\x27CREATE TEMPORARY TABLE %s select lll.leadlist_id, lll.lead_id from %s lll join %s l on l.id = lll.lead_id where l.date_identified is null;\x27, \$tempTableName, \$tableName, \$leadsTableName));
        \$deleteQuery       = sprintf(\x27DELETE lll FROM %s lll JOIN (SELECT leadlist_id, lead_id FROM %s LIMIT %d) d USING (leadlist_id, lead_id); \x27, \$tableName, \$tempTableName, self::DELETE_BATCH_SIZE);
        \$deletedRecordCount= 0;
        while (\$deletedRows = \$conn->executeQuery(\$deleteQuery)->rowCount()) {
            \$deletedRecordCount += \$deletedRows;
        }

        return \$deletedRecordCount;
    }

    public function removeLeadsByListId(int \$listId): void
    {
        \$table_name = MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27;
        \$conn       = \$this->getEntityManager()->getConnection();
        do {
            \$deletedRows = \$conn->executeStatement(
                \"DELETE FROM {\$table_name} WHERE leadlist_id = :listId LIMIT \".self::DELETE_BATCH_SIZE,
                [\x27listId\x27 => \$listId]
            );
        } while (\$deletedRows > 0);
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
        return "@bundles/LeadBundle/Entity/ListLeadRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/ListLeadRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/ListLeadRepository.php");
    }
}
