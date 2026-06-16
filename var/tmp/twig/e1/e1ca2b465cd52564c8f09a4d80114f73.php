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

/* @bundles/LeadBundle/Segment/ContactSegmentService.php */
class __TwigTemplate_043ee51aed83a501446e0d6575412791 extends Template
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

namespace Mautic\\LeadBundle\\Segment;

use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Segment\\Query\\ContactSegmentQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\LeadBatchLimiterTrait;
use Mautic\\LeadBundle\\Segment\\Query\\QueryBuilder;

class ContactSegmentService
{
    use LeadBatchLimiterTrait;

    public function __construct(
        private ContactSegmentFilterFactory \$contactSegmentFilterFactory,
        private ContactSegmentQueryBuilder \$contactSegmentQueryBuilder,
        private \\Psr\\Log\\LoggerInterface \$logger,
    ) {
    }

    /**
     * @return array<int,mixed[]>
     *
     * @throws Exception\\SegmentQueryException
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function getNewLeadListLeadsCount(LeadList \$segment, array \$batchLimiters): array
    {
        \$segmentFilters = \$this->contactSegmentFilterFactory->getSegmentFilters(\$segment, \$batchLimiters);

        if (!count(\$segmentFilters)) {
            \$this->logger->debug(\x27Segment QB: Segment has no filters\x27, [\x27segmentId\x27 => \$segment->getId()]);

            return [
                \$segment->getId() => [
                    \x27count\x27 => \x270\x27,
                    \x27maxId\x27 => \x270\x27,
                ],
            ];
        }

        \$qb = \$this->getNewSegmentContactsQuery(\$segment, \$batchLimiters);

        \$this->addLeadAndMinMaxLimiters(\$qb, \$batchLimiters, \x27leads\x27, \x27id\x27);

        if (!empty(\$batchLimiters[\x27excludeVisitors\x27])) {
            \$this->excludeVisitors(\$qb);
        }

        \$qb = \$this->contactSegmentQueryBuilder->wrapInCount(\$qb);

        \$this->logger->debug(\x27Segment QB: Create SQL: \x27.\$qb->getDebugOutput(), [\x27segmentId\x27 => \$segment->getId()]);

        \$result = \$this->timedFetch(\$qb, \$segment->getId());

        return [\$segment->getId() => \$result];
    }

    /**
     * @param array|null \$batchLimiters for debug purpose only
     *
     * @throws \\Exception
     */
    public function getTotalLeadListLeadsCount(LeadList \$segment, ?array \$batchLimiters = null): array
    {
        \$segmentFilters = \$this->contactSegmentFilterFactory->getSegmentFilters(\$segment);

        if (!count(\$segmentFilters)) {
            \$this->logger->debug(\x27Segment QB: Segment has no filters\x27, [\x27segmentId\x27 => \$segment->getId()]);

            return [
                \$segment->getId() => [
                    \x27count\x27 => \x270\x27,
                    \x27maxId\x27 => \x270\x27,
                ],
            ];
        }

        \$qb = \$this->getTotalSegmentContactsQuery(\$segment);

        if (!empty(\$batchLimiters[\x27excludeVisitors\x27])) {
            \$this->excludeVisitors(\$qb);
        }

        \$qb = \$this->contactSegmentQueryBuilder->wrapInCount(\$qb);

        \$this->logger->debug(\x27Segment QB: Create SQL: \x27.\$qb->getDebugOutput(), [\x27segmentId\x27 => \$segment->getId()]);

        \$result = \$this->timedFetch(\$qb, \$segment->getId());

        return [\$segment->getId() => \$result];
    }

    /**
     * @param int \$limit
     *
     * @return array<int,mixed[]>
     *
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws Exception\\SegmentQueryException
     */
    public function getNewLeadListLeads(LeadList \$segment, array \$batchLimiters, \$limit = 1000): array
    {
        \$queryBuilder = \$this->getNewLeadListLeadsQueryBuilder(\$segment, \$batchLimiters);
        \$queryBuilder->setMaxResults(\$limit);

        \$result = \$this->timedFetchAll(\$queryBuilder, \$segment->getId());

        return [\$segment->getId() => \$result];
    }

    /**
     * @param mixed[] \$batchLimiters
     */
    public function getNewLeadListLeadsQueryBuilder(LeadList \$segment, array \$batchLimiters, bool \$addNewContactsRestrictions = true): QueryBuilder
    {
        \$queryBuilder    = \$this->getNewSegmentContactsQuery(\$segment, \$batchLimiters, \$addNewContactsRestrictions);
        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);

        // Prepend the DISTINCT to the beginning of the select array
        \$select = \$queryBuilder->getQueryPart(\x27select\x27);

        // We are removing it because we will have to add it later
        // to make sure it\x27s the first column in the query
        \$key = array_search(\$leadsTableAlias.\x27.id\x27, \$select);
        if (false !== \$key) {
            unset(\$select[\$key]);
        }

        // We only need to use distinct if we join other tables to the leads table
        \$join     = \$queryBuilder->getQueryPart(\x27join\x27);
        \$distinct = is_array(\$join) && (0 < count(\$join)) ? \x27DISTINCT \x27 : \x27\x27;
        // Make sure that leads.id is the first column
        array_unshift(\$select, \$distinct.\$leadsTableAlias.\x27.id\x27);
        \$queryBuilder->resetQueryPart(\x27select\x27);
        \$queryBuilder->select(\$select);

        \$this->logger->debug(\x27Segment QB: Create Leads SQL: \x27.\$queryBuilder->getDebugOutput(), [\x27segmentId\x27 => \$segment->getId()]);

        \$this->addLeadAndMinMaxLimiters(\$queryBuilder, \$batchLimiters, \x27leads\x27, \x27id\x27);

        if (!empty(\$batchLimiters[\x27dateTime\x27])) {
            // Only leads in the list at the time of count
            \$queryBuilder->andWhere(
                \$queryBuilder->expr()->or(
                    \$queryBuilder->expr()->lte(\$leadsTableAlias.\x27.date_added\x27, \$queryBuilder->expr()->literal(\$batchLimiters[\x27dateTime\x27])),
                    \$queryBuilder->expr()->isNull(\$leadsTableAlias.\x27.date_added\x27)
                )
            );
        }

        if (!empty(\$batchLimiters[\x27excludeVisitors\x27])) {
            \$this->excludeVisitors(\$queryBuilder);
        }

        return \$queryBuilder;
    }

    /**
     * @throws Exception\\SegmentQueryException
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function getOrphanedLeadListLeadsCount(LeadList \$segment, array \$batchLimiters = []): array
    {
        \$queryBuilder = \$this->getOrphanedLeadListLeadsQueryBuilder(\$segment, \$batchLimiters);
        \$queryBuilder = \$this->contactSegmentQueryBuilder->wrapInCount(\$queryBuilder);

        \$this->logger->debug(\x27Segment QB: Orphan Leads Count SQL: \x27.\$queryBuilder->getDebugOutput(), [\x27segmentId\x27 => \$segment->getId()]);

        \$result = \$this->timedFetch(\$queryBuilder, \$segment->getId());

        return [\$segment->getId() => \$result];
    }

    /**
     * @param int|null \$limit
     *
     * @throws Exception\\SegmentQueryException
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function getOrphanedLeadListLeads(LeadList \$segment, array \$batchLimiters = [], \$limit = null): array
    {
        \$queryBuilder = \$this->getOrphanedLeadListLeadsQueryBuilder(\$segment, \$batchLimiters, \$limit);

        \$this->logger->debug(\x27Segment QB: Orphan Leads SQL: \x27.\$queryBuilder->getDebugOutput(), [\x27segmentId\x27 => \$segment->getId()]);

        \$result = \$this->timedFetchAll(\$queryBuilder, \$segment->getId());

        return [\$segment->getId() => \$result];
    }

    /**
     * @param array<string, mixed> \$batchLimiters
     *
     * @throws Exception\\SegmentQueryException
     * @throws \\Exception
     */
    private function getNewSegmentContactsQuery(LeadList \$segment, array \$batchLimiters = [], bool \$addNewContactsRestrictions = true): QueryBuilder
    {
        \$queryBuilder = \$this->contactSegmentQueryBuilder->assembleContactsSegmentQueryBuilder(
            \$segment->getId(),
            \$this->contactSegmentFilterFactory->getSegmentFilters(\$segment, \$batchLimiters)
        );

        if (\$addNewContactsRestrictions) {
            \$queryBuilder = \$this->contactSegmentQueryBuilder->addNewContactsRestrictions(\$queryBuilder, (int) \$segment->getId(), \$batchLimiters);
        }

        \$this->contactSegmentQueryBuilder->queryBuilderGenerated(\$segment, \$queryBuilder);

        return \$queryBuilder;
    }

    /**
     * @throws Exception\\SegmentQueryException
     * @throws \\Exception
     */
    private function getTotalSegmentContactsQuery(LeadList \$segment): QueryBuilder
    {
        \$segmentFilters = \$this->contactSegmentFilterFactory->getSegmentFilters(\$segment);

        \$queryBuilder = \$this->contactSegmentQueryBuilder->assembleContactsSegmentQueryBuilder(\$segment->getId(), \$segmentFilters);
        \$queryBuilder = \$this->contactSegmentQueryBuilder->addManuallySubscribedQuery(\$queryBuilder, \$segment->getId());

        return \$this->contactSegmentQueryBuilder->addManuallyUnsubscribedQuery(\$queryBuilder, \$segment->getId());
    }

    /**
     * @param int|null \$limit
     *
     * @return QueryBuilder
     *
     * @throws Exception\\SegmentQueryException
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function getOrphanedLeadListLeadsQueryBuilder(LeadList \$segment, array \$batchLimiters = [], \$limit = null)
    {
        \$segmentFilters = \$this->contactSegmentFilterFactory->getSegmentFilters(\$segment, \$batchLimiters);

        \$queryBuilder = \$this->contactSegmentQueryBuilder->assembleContactsSegmentQueryBuilder(\$segment->getId(), \$segmentFilters);

        \$this->addLeadAndMinMaxLimiters(\$queryBuilder, \$batchLimiters, \x27leads\x27, \x27id\x27);

        \$this->contactSegmentQueryBuilder->queryBuilderGenerated(\$segment, \$queryBuilder);

        \$expr = \$queryBuilder->expr();
        \$qbO  = \$queryBuilder->createQueryBuilder();
        \$qbO->select(\x27orp.lead_id as id, orp.leadlist_id\x27);
        \$qbO->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27orp\x27);
        \$qbO->setParameters(\$queryBuilder->getParameters(), \$queryBuilder->getParameterTypes());
        \$qbO->andWhere(\$expr->eq(\x27orp.leadlist_id\x27, \x27:orpsegid\x27));
        \$qbO->andWhere(\$expr->eq(\x27orp.manually_added\x27, \$expr->literal(0)));
        \$qbO->andWhere(\$expr->notIn(\x27orp.lead_id\x27, \$queryBuilder->getSQL()));
        \$qbO->setParameter(\x27orpsegid\x27, \$segment->getId());
        \$this->addLeadAndMinMaxLimiters(\$qbO, \$batchLimiters, \x27lead_lists_leads\x27);

        if (\$limit) {
            \$qbO->setMaxResults((int) \$limit);
        }

        return \$qbO;
    }

    private function excludeVisitors(QueryBuilder \$queryBuilder): void
    {
        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$queryBuilder->andWhere(\$queryBuilder->expr()->isNotNull(\$leadsTableAlias.\x27.date_identified\x27));
    }

    /***** DEBUG *****/

    /**
     * Formatting helper.
     *
     * @return string
     */
    private function formatPeriod(\$inputSeconds)
    {
        \$now = \\DateTime::createFromFormat(\x27U.u\x27, number_format(\$inputSeconds, 6, \x27.\x27, \x27\x27));

        return \$now->format(\x27H:i:s.u\x27);
    }

    /**
     * @param int \$segmentId
     *
     * @return mixed
     *
     * @throws \\Exception
     */
    private function timedFetch(QueryBuilder \$qb, \$segmentId)
    {
        try {
            \$start = microtime(true);

            \$result = \$qb->executeQuery()->fetchAssociative();

            \$end = microtime(true) - \$start;

            \$this->logger->debug(\x27Segment QB: Query took: \x27.\$this->formatPeriod(\$end).\x27, Result count: \x27.count(\$result), [\x27segmentId\x27 => \$segmentId]);
        } catch (\\Exception \$e) {
            \$this->logger->error(
                \x27Segment QB: Query Exception: \x27.\$e->getMessage(),
                [
                    \x27query\x27      => \$qb->getSQL(),
                    \x27parameters\x27 => \$qb->getParameters(),
                ]
            );
            throw \$e;
        }

        return \$result;
    }

    /**
     * @param int \$segmentId
     *
     * @return mixed
     *
     * @throws \\Exception
     */
    private function timedFetchAll(QueryBuilder \$qb, \$segmentId)
    {
        try {
            \$start  = microtime(true);
            \$result = \$qb->executeQuery()->fetchAllAssociative();

            \$end = microtime(true) - \$start;

            \$this->logger->debug(
                \x27Segment QB: Query took: \x27.\$this->formatPeriod(\$end).\x27ms. Result count: \x27.count(\$result),
                [\x27segmentId\x27 => \$segmentId]
            );
        } catch (\\Exception \$e) {
            \$this->logger->error(
                \x27Segment QB: Query Exception: \x27.\$e->getMessage(),
                [
                    \x27query\x27      => \$qb->getSQL(),
                    \x27parameters\x27 => \$qb->getParameters(),
                ]
            );
            throw \$e;
        }

        return \$result;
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
        return "@bundles/LeadBundle/Segment/ContactSegmentService.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/ContactSegmentService.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/ContactSegmentService.php");
    }
}
