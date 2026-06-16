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

/* @bundles/FormBundle/Entity/SubmissionRepository.php */
class __TwigTemplate_6e10687ceeeef32060161f2f6bea3e86 extends Template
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

namespace Mautic\\FormBundle\\Entity;

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\Query\\QueryBuilder as DbalQueryBuilder;
use Doctrine\\ORM\\QueryBuilder;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<Submission>
 */
class SubmissionRepository extends CommonRepository
{
    use TimelineTrait;

    public function saveEntity(\$entity, \$flush = true): void
    {
        parent::saveEntity(\$entity, \$flush);

        // add the results
        \$results                  = \$entity->getResults();
        \$results[\x27submission_id\x27] = \$entity->getId();
        \$form                     = \$entity->getForm();
        \$results[\x27form_id\x27]       = \$form->getId();

        if (!empty(\$results)) {
            // Check that alias is SQL safe since it will be used for the column name
            \$databasePlatform = \$this->_em->getConnection()->getDatabasePlatform();
            \$reservedWords    = \$databasePlatform->getReservedKeywordsList();
            foreach (\$results as \$alias => \$value) {
                if (\$reservedWords->isKeyword(\$alias)) {
                    \$results[\$databasePlatform->quoteIdentifier(\$alias)] = \$value;
                    unset(\$results[\$alias]);
                }
            }

            \$this->_em->getConnection()->insert(\$this->getResultsTableName(\$form->getId(), \$form->getAlias()), \$results);
        }
    }

    public function getEntities(array \$args = [])
    {
        \$form = \$args[\x27form\x27];

        // DBAL
        if (!isset(\$args[\x27viewOnlyFields\x27])) {
            \$args[\x27viewOnlyFields\x27] = [\x27button\x27, \x27freetext\x27, \x27freehtml\x27, \x27pagebreak\x27, \x27captcha\x27];
        }
        \$viewOnlyFields = array_map(
            fn (\$value): string => \x27\"\x27.\$value.\x27\"\x27,
            \$args[\x27viewOnlyFields\x27]
        );

        // Get the list of custom fields
        \$fq = \$this->_em->getConnection()->createQueryBuilder();
        \$fq->select(\x27f.id, f.label, f.alias, f.type\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_fields\x27, \x27f\x27)
            ->where(\x27f.form_id = \x27.\$form->getId())
            ->andWhere(
                \$fq->expr()->notIn(\x27f.type\x27, \$viewOnlyFields),
                \$fq->expr()->eq(\x27f.save_result\x27, \x27:saveResult\x27)
            )
            ->orderBy(\x27f.field_order, f.id\x27, \x27ASC\x27)
            ->setParameter(\x27saveResult\x27, true);
        \$results = \$fq->executeQuery()->fetchAllAssociative();

        \$fields = [];
        foreach (\$results as \$r) {
            \$fields[\$r[\x27alias\x27]] = \$r;
        }
        unset(\$results);
        \$fieldAliases = array_keys(\$fields);

        \$dq = \$this->_em->getConnection()->createQueryBuilder();
        \$dq->select(\x27count(r.submission_id) as count\x27)
            ->from(\$this->getResultsTableName(\$form->getId(), \$form->getAlias()), \x27r\x27)
            ->innerJoin(\x27r\x27, MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27s\x27, \x27r.submission_id = s.id\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27ip_addresses\x27, \x27i\x27, \x27s.ip_id = i.id\x27)
            ->where(\x27r.form_id = \x27.\$form->getId());

        \$this->buildWhereClause(\$dq, \$args);

        // get a total count
        \$result  = \$dq->executeQuery()->fetchAllAssociative();
        \$total   = \$result[0][\x27count\x27];

        // now get the actual paginated results
        \$this->buildOrderByClause(\$dq, \$args);
        \$this->buildLimiterClauses(\$dq, \$args);

        \$dq->resetQueryPart(\x27select\x27);

        \$databasePlatform = \$this->_em->getConnection()->getDatabasePlatform();
        // Quote reserved keywords in field aliases
        \$fieldAliases = array_map(fn (\$alias) => \$databasePlatform->quoteIdentifier(\$alias), \$fieldAliases);

        \$fieldAliasSql = (!empty(\$fieldAliases)) ? \x27, r.\x27.implode(\x27,r.\x27, \$fieldAliases) : \x27\x27;
        \$dq->select(\x27r.submission_id, s.date_submitted as dateSubmitted, s.lead_id as leadId, s.referer, i.ip_address as ipAddress\x27.\$fieldAliasSql);
        \$results = \$dq->executeQuery()->fetchAllAssociative();

        // loop over results to put form submission results in something that can be assigned to the entities
        \$values         = [];
        \$flattenResults = !empty(\$args[\x27flatten_results\x27]);
        foreach (\$results as &\$result) {
            \$submissionId = \$result[\x27submission_id\x27];
            unset(\$result[\x27submission_id\x27]);

            \$values[\$submissionId] = [];
            foreach (\$result as \$k => \$r) {
                if (isset(\$fields[\$k])) {
                    if (\$flattenResults) {
                        \$values[\$submissionId][\$k] = \$r;
                    } else {
                        \$values[\$submissionId][\$k]          = \$fields[\$k];
                        \$values[\$submissionId][\$k][\x27value\x27] = \$r;
                    }
                }
            }
            \$result[\x27id\x27]      =     \$submissionId;
            \$result[\x27results\x27] = \$values[\$submissionId];
        }

        if (empty(\$args[\x27simpleResults\x27])) {
            // get an array of IDs for ORM query
            \$ids = array_keys(\$values);

            if (count(\$ids)) {
                // ORM

                // build the order by id since the order was applied above
                // unfortunately, can\x27t use MySQL\x27s FIELD function since we have to be cross-platform
                \$order = \x27(CASE\x27;
                foreach (\$ids as \$count => \$id) {
                    \$order .= \x27 WHEN s.id = \x27.\$id.\x27 THEN \x27.\$count;
                    ++\$count;
                }
                \$order .= \x27 ELSE \x27.\$count.\x27 END) AS HIDDEN ORD\x27;

                // ORM - generates lead entities
                \$returnEntities = !empty(\$args[\x27return_entities\x27]);
                \$leadSelect     = \$returnEntities ? \x27l\x27 : \x27partial l.{id}\x27;
                \$q              = \$this
                    ->createQueryBuilder(\x27s\x27);
                \$q->select(\x27s, p, i,\x27.\$leadSelect.\x27,\x27.\$order)
                    ->leftJoin(\x27s.ipAddress\x27, \x27i\x27)
                    ->leftJoin(\x27s.page\x27, \x27p\x27)
                    ->leftJoin(\x27s.lead\x27, \x27l\x27);

                // only pull the submissions as filtered via DBAL
                \$q->where(
                    \$q->expr()->in(\x27s.id\x27, \x27:ids\x27)
                )->setParameter(\x27ids\x27, \$ids);

                \$q->orderBy(\x27ORD\x27, Order::Ascending->value);
                \$results = \$returnEntities ? \$q->getQuery()->getResult() : \$q->getQuery()->getArrayResult();

                foreach (\$results as &\$r) {
                    if (\$r instanceof Submission) {
                        \$r->setResults(\$values[\$r->getId()]);
                    } else {
                        \$r[\x27results\x27] = \$values[\$r[\x27id\x27]];
                    }
                }
            }
        }

        return (!empty(\$args[\x27withTotalCount\x27])) ?
            [
                \x27count\x27   => \$total,
                \x27results\x27 => \$results,
            ] : \$results;
    }

    /**
     * @param int \$id
     */
    public function getEntity(\$id = 0): ?Submission
    {
        \$entity = parent::getEntity(\$id);

        if (null != \$entity) {
            \$form = \$entity->getForm();

            // use DBAL to get entity fields
            \$q = \$this->_em->getConnection()->createQueryBuilder();
            \$q->select(\x27*\x27)
                ->from(\$this->getResultsTableName(\$form->getId(), \$form->getAlias()), \x27r\x27)
                ->where(\x27r.submission_id = :id\x27)
                ->setParameter(\x27id\x27, \$id);
            \$results = \$q->executeQuery()->fetchAllAssociative();

            if (!empty(\$results)) {
                unset(\$results[0][\x27submission_id\x27]);
                \$entity->setResults(\$results[0]);
            }
        }

        return \$entity;
    }

    /**
     * Get all submissions that derive from a landing page.
     *
     * @param array<mixed> \$args
     *
     * @return array<mixed>
     */
    public function getEntitiesByPage(array \$args = []): array
    {
        \$activePage = \$args[\x27activePage\x27];

        \$dq = \$this->_em->getConnection()->createQueryBuilder();
        \$dq->select(\x27count(s.id) as count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27s\x27)
            ->innerJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27s.page_id = p.id\x27)
            ->leftJoin(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27ip_addresses\x27, \x27i\x27, \x27s.ip_id = i.id\x27)
            ->where(\$dq->expr()->eq(\x27s.page_id\x27, \x27:page\x27))
            ->setParameter(\x27page\x27, \$activePage->getId());

        \$this->buildWhereClause(\$dq, \$args);

        // get a total count
        \$result = \$dq->executeQuery()->fetchAllAssociative();

        \$total  = \$result[0][\x27count\x27];

        // now get the actual paginated results
        \$this->buildOrderByClause(\$dq, \$args);
        \$this->buildLimiterClauses(\$dq, \$args);

        \$dq->resetQueryPart(\x27select\x27);
        \$dq->select(\x27s.id, s.date_submitted as dateSubmitted, s.lead_id as leadId, s.form_id as formId, s.referer, i.ip_address as ipAddress\x27);
        \$results = \$dq->executeQuery()->fetchAllAssociative();

        return [
            \x27count\x27   => \$total,
            \x27results\x27 => \$results,
        ];
    }

    /**
     * @param QueryBuilder|DbalQueryBuilder \$q
     * @param array<mixed>                  \$filter
     */
    public function getFilterExpr(\$q, array \$filter, ?string \$unique = null): array
    {
        if (\x27s.date_submitted\x27 === \$filter[\x27column\x27]) {
            \$date       = (new DateTimeHelper(\$filter[\x27value\x27], \x27Y-m-d\x27))->toUtcString();
            \$date1      = \$this->generateRandomParameterName();
            \$date2      = \$this->generateRandomParameterName();
            \$parameters = [\$date1 => \$date.\x27 00:00:00\x27, \$date2 => \$date.\x27 23:59:59\x27];
            \$expr       = \$q->expr()->and(
                \$q->expr()->gte(\x27s.date_submitted\x27, \":\$date1\"),
                \$q->expr()->lte(\x27s.date_submitted\x27, \":\$date2\")
            );

            return [\$expr, \$parameters];
        }

        return parent::getFilterExpr(\$q, \$filter);
    }

    protected function getDefaultOrder(): array
    {
        return [
            [\x27s.date_submitted\x27, \x27ASC\x27],
        ];
    }

    /**
     * Fetch the base submission data from the database.
     *
     * @return array
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getSubmissions(array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->select(\x27fs.id, f.name, fs.form_id, fs.page_id, fs.date_submitted AS \"dateSubmitted\", fs.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27fs\x27)
            ->leftJoin(\x27fs\x27, MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27f\x27, \x27f.id = fs.form_id\x27);

        if (!empty(\$options[\x27leadId\x27])) {
            \$query->andWhere(\x27fs.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$options[\x27leadId\x27]);
        }

        if (!empty(\$options[\x27id\x27])) {
            \$query->andWhere(\$query->expr()->eq(\x27fs.form_id\x27, \x27:id\x27))
            ->setParameter(\x27id\x27, \$options[\x27id\x27]);
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->like(\x27f.name\x27, \x27:search\x27)
            )->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        return \$this->getTimelineResults(\$query, \$options, \x27f.name\x27, \x27fs.date_submitted\x27, [], [\x27dateSubmitted\x27], null, \x27fs.id\x27);
    }

    /**
     * Get list of forms ordered by it\x27s count.
     *
     * @param DbalQueryBuilder \$query
     * @param int              \$limit
     * @param int              \$offset
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getTopReferrers(\$query, \$limit = 10, \$offset = 0): array
    {
        \$query->select(\x27fs.referer, count(fs.referer) as sessions\x27)
            ->groupBy(\x27fs.referer\x27)
            ->orderBy(\x27sessions\x27, \x27DESC\x27)
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get list of forms ordered by it\x27s count.
     *
     * @param DbalQueryBuilder \$query
     * @param int              \$limit
     * @param int              \$offset
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getMostSubmitted(\$query, \$limit = 10, \$offset = 0, \$column = \x27fs.id\x27, \$as = \x27submissions\x27): array
    {
        \$asSelect = (\$as) ? \x27 as \x27.\$as : \x27\x27;

        \$query->select(\x27f.name as title, f.id, count(distinct \x27.\$column.\x27)\x27.\$asSelect)
            ->groupBy(\x27f.id, f.name\x27)
            ->orderBy(\$as, \x27DESC\x27)
            ->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return mixed[]
     */
    public function getSubmissionCountsByPage(\$pageId, ?\\DateTime \$fromDate = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27count(distinct(s.tracking_id)) as count, s.page_id as id, p.title as name, p.variant_hits as total\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27s\x27)
            ->join(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27s.page_id = p.id\x27);

        if (is_array(\$pageId)) {
            \$q->where(\$q->expr()->in(\x27s.page_id\x27, \$pageId))
                ->groupBy(\x27s.page_id, p.title, p.variant_hits\x27);
        } else {
            \$q->where(\$q->expr()->eq(\x27s.page_id\x27, \x27:page\x27))
                ->setParameter(\x27page\x27, (int) \$pageId);
        }

        if (null != \$fromDate) {
            \$dh = new DateTimeHelper(\$fromDate);
            \$q->andWhere(\$q->expr()->gte(\x27s.date_submitted\x27, \x27:date\x27))
                ->setParameter(\x27date\x27, \$dh->toUtcString());
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get submission count by email by linking emails that have been associated with a page hit that has the
     * same tracking ID as a form submission tracking ID and thus assumed happened in the same session.
     *
     * @return mixed[]
     */
    public function getSubmissionCountsByEmail(\$emailId, ?\\DateTime \$fromDate = null): array
    {
        // link email to page hit tracking id to form submission tracking id
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27count(distinct(s.tracking_id)) as count, e.id, e.subject as name, e.variant_sent_count as total\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27s\x27)
            ->join(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27h\x27, \x27s.tracking_id = h.tracking_id\x27)
            ->join(\x27h\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27e\x27, \x27h.email_id = e.id\x27);

        if (is_array(\$emailId)) {
            \$q->where(\$q->expr()->in(\x27e.id\x27, \$emailId))
                ->groupBy(\x27e.id, e.subject, e.variant_sent_count\x27);
        } else {
            \$q->where(\$q->expr()->eq(\x27e.id\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, (int) \$emailId);
        }

        if (null != \$fromDate) {
            \$dh = new DateTimeHelper(\$fromDate);
            \$q->andWhere(\$q->expr()->gte(\x27s.date_submitted\x27, \x27:date\x27))
                ->setParameter(\x27date\x27, \$dh->toUtcString());
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    /**
     * Validates that an array of submission IDs belong to a specific form.
     */
    public function validateSubmissions(\$ids, \$formId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27s\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27s.form_id\x27, (int) \$formId),
                    \$q->expr()->in(\x27s.id\x27, \$ids)
                )
            );

        \$validIds = [];
        \$results  = \$q->executeQuery()->fetchAllAssociative();

        foreach (\$results as \$r) {
            \$validIds[] = \$r[\x27id\x27];
        }

        return \$validIds;
    }

    /**
     * Compare a form result value with defined value for defined lead.
     *
     * @param int         \$lead         ID
     * @param int         \$form         ID
     * @param string      \$formAlias
     * @param int         \$field        alias
     * @param string      \$value        to compare with
     * @param string      \$operatorExpr for WHERE clause
     * @param string|null \$type
     */
    public function compareValue(\$lead, \$form, \$formAlias, \$field, \$value, \$operatorExpr, \$type = null): bool
    {
        // Modify operator
        switch (\$operatorExpr) {
            case \x27like\x27:
            case \x27notLike\x27:
                \$value = !str_contains(\$value, \x27%\x27) ? \x27%\x27.\$value.\x27%\x27 : \$value;
                break;
            case \x27startsWith\x27:
                \$operatorExpr    = \x27like\x27;
                \$value           = \$value.\x27%\x27;
                break;
            case \x27endsWith\x27:
                \$operatorExpr   = \x27like\x27;
                \$value          = \x27%\x27.\$value;
                break;
            case \x27contains\x27:
                \$operatorExpr   = \x27like\x27;
                \$value          = \x27%\x27.\$value.\x27%\x27;
                break;
        }

        // use DBAL to get entity fields
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27s.id\x27)
            ->from(\$this->getResultsTableName(\$form, \$formAlias), \x27r\x27)
            ->leftJoin(\x27r\x27, MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27s\x27, \x27s.id = r.submission_id\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27s.lead_id\x27, \x27:lead\x27),
                    \$q->expr()->eq(\x27s.form_id\x27, \x27:form\x27)
                )
            )
            ->setParameter(\x27lead\x27, (int) \$lead)
            ->setParameter(\x27form\x27, (int) \$form);

        match (\$type) {
            \x27boolean\x27, \x27number\x27 => \$q->andWhere(\$q->expr()->\$operatorExpr(\x27r.\x27.\$field, \$value)),
            default => \$q->andWhere(\$q->expr()->\$operatorExpr(\x27r.\x27.\$field, \x27:value\x27))
                ->setParameter(\x27value\x27, \$value),
        };

        \$result = \$q->executeQuery()->fetchAssociative();

        return !empty(\$result[\x27id\x27]);
    }

    /**
     * @param Form \$form
     */
    public function getSubmissionCounts(\$form)
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->select(\x27COUNT(fs.id) AS `total`, COUNT(DISTINCT (fs.lead_id)) AS `unique`\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27fs\x27);
        \$query->where(\$query->expr()->eq(\x27fs.form_id\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, \$form->getId());

        return \$query->executeQuery()->fetchAssociative();
    }

    /**
     * Compile and return the form result table name.
     *
     * @param int    \$formId
     * @param string \$formAlias
     */
    public function getResultsTableName(\$formId, \$formAlias): string
    {
        return MAUTIC_TABLE_PREFIX.\x27form_results_\x27.\$formId.\x27_\x27.\$formAlias;
    }

    public function getTableAlias(): string
    {
        return \x27fs\x27;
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
        return "@bundles/FormBundle/Entity/SubmissionRepository.php";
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
        return new Source("", "@bundles/FormBundle/Entity/SubmissionRepository.php", "/var/www/html/mautic/app/bundles/FormBundle/Entity/SubmissionRepository.php");
    }
}
