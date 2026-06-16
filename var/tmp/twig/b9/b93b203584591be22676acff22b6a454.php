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

/* @bundles/LeadBundle/Segment/Query/ContactSegmentQueryBuilder.php */
class __TwigTemplate_0093d67c3c765cdf49b11779729e7f2e extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Query;

use Doctrine\\DBAL\\Connection;
use Doctrine\\ORM\\EntityManager;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Event\\LeadListFilteringEvent;
use Mautic\\LeadBundle\\Event\\LeadListQueryBuilderGeneratedEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Segment\\ContactSegmentFilter;
use Mautic\\LeadBundle\\Segment\\ContactSegmentFilters;
use Mautic\\LeadBundle\\Segment\\Exception\\PluginHandledFilterException;
use Mautic\\LeadBundle\\Segment\\Exception\\SegmentQueryException;
use Mautic\\LeadBundle\\Segment\\RandomParameterName;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

/**
 * Responsible for building queries for segments.
 */
class ContactSegmentQueryBuilder
{
    use LeadBatchLimiterTrait;

    /**
     * @var array Contains segment edges mapping
     */
    private array \$dependencyMap = [];

    public function __construct(
        private EntityManager \$entityManager,
        private RandomParameterName \$randomParameterName,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    /**
     * @param int                   \$segmentId
     * @param ContactSegmentFilters \$segmentFilters
     *
     * @throws SegmentQueryException
     */
    public function assembleContactsSegmentQueryBuilder(\$segmentId, \$segmentFilters, bool \$changeAlias = false): QueryBuilder
    {
        /** @var Connection \$connection */
        \$connection = \$this->entityManager->getConnection();
        if (\$connection instanceof \\Doctrine\\DBAL\\Connections\\PrimaryReadReplicaConnection) {
            // Prefer a replica connection if available.
            \$connection->ensureConnectedToReplica();
        }

        /** @var QueryBuilder \$queryBuilder */
        \$queryBuilder = new QueryBuilder(\$connection);

        \$leadsTableAlias = \$changeAlias ? \$this->generateRandomParameterName() : Lead::DEFAULT_ALIAS;

        \$queryBuilder->select(\$leadsTableAlias.\x27.id\x27)->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \$leadsTableAlias);

        /*
         * Validate the plan, check for circular dependencies.
         *
         * the bigger count(\$plan), the higher complexity of query
         */
        \$this->getResolutionPlan(\$segmentId);

        \$params     = \$queryBuilder->getParameters();
        \$paramTypes = \$queryBuilder->getParameterTypes();

        /** @var ContactSegmentFilter \$filter */
        foreach (\$segmentFilters as \$filter) {
            try {
                \$this->dispatchPluginFilteringEvent(\$filter, \$queryBuilder);
            } catch (PluginHandledFilterException) {
                continue;
            }

            \$queryBuilder = \$filter->applyQuery(\$queryBuilder);
            // We need to collect params between union queries in this iteration,
            // because they are overwritten by new union query build
            \$params     = array_merge(\$params, \$queryBuilder->getParameters());
            \$paramTypes = array_merge(\$paramTypes, \$queryBuilder->getParameterTypes());
        }

        \$queryBuilder->setParameters(\$params, \$paramTypes);
        \$queryBuilder->applyStackLogic();

        return \$queryBuilder;
    }

    /**
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function wrapInCount(QueryBuilder \$qb): QueryBuilder
    {
        /** @var Connection \$connection */
        \$connection = \$this->entityManager->getConnection();
        if (\$connection instanceof \\Doctrine\\DBAL\\Connections\\PrimaryReadReplicaConnection) {
            // Prefer a replica connection if available.
            \$connection->ensureConnectedToReplica();
        }

        // Add count functions to the query
        \$queryBuilder = new QueryBuilder(\$connection);

        //  If there is any right join in the query we need to select its it
        \$primary = \$qb->guessPrimaryLeadContactIdColumn();

        \$currentSelects = [];
        foreach (\$qb->getQueryParts()[\x27select\x27] as \$select) {
            if (\$select != \$primary) {
                \$currentSelects[] = \$select;
            }
        }

        \$qb->select(\x27DISTINCT \x27.\$primary.\x27 as leadIdPrimary\x27);
        foreach (\$currentSelects as \$select) {
            \$qb->addSelect(\$select);
        }

        \$queryBuilder->select(\x27count(leadIdPrimary) count, max(leadIdPrimary) maxId, min(leadIdPrimary) minId\x27)
            ->from(\x27(\x27.\$qb->getSQL().\x27)\x27, \x27sss\x27);

        \$queryBuilder->setParameters(\$qb->getParameters(), \$qb->getParameterTypes());

        return \$queryBuilder;
    }

    /**
     * Restrict the query to NEW members of segment.
     *
     * @param array<string, mixed> \$batchLimiters
     *
     * @throws QueryException
     */
    public function addNewContactsRestrictions(QueryBuilder \$queryBuilder, int \$segmentId, array \$batchLimiters = []): QueryBuilder
    {
        \$leadsTableAlias    = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$expr               = \$queryBuilder->expr();
        \$tableAlias         = \$this->generateRandomParameterName();
        \$segmentIdParameter = \":{\$tableAlias}segmentId\";

        \$segmentQueryBuilder = \$queryBuilder->createQueryBuilder()
            ->select(\$tableAlias.\x27.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \$tableAlias)
            ->andWhere(\$expr->eq(\$tableAlias.\x27.leadlist_id\x27, \$segmentIdParameter));

        \$queryBuilder->setParameter(\"{\$tableAlias}segmentId\", \$segmentId);

        \$this->addLeadAndMinMaxLimiters(\$segmentQueryBuilder, \$batchLimiters, \x27lead_lists_leads\x27);

        \$queryBuilder->andWhere(\$expr->notIn(\$leadsTableAlias.\x27.id\x27, \$segmentQueryBuilder->getSQL()));

        return \$queryBuilder;
    }

    public function addManuallySubscribedQuery(QueryBuilder \$queryBuilder, int \$leadListId): QueryBuilder
    {
        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$tableAlias      = \$this->generateRandomParameterName();

        \$existsQueryBuilder = \$queryBuilder->createQueryBuilder();

        \$existsQueryBuilder
            ->select(\x27null\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \$tableAlias)
            ->andWhere(\$queryBuilder->expr()->eq(\$tableAlias.\x27.leadlist_id\x27, intval(\$leadListId)))
            ->andWhere(
                \$queryBuilder->expr()->or(
                    \$queryBuilder->expr()->eq(\$tableAlias.\x27.manually_added\x27, 1),
                    \$queryBuilder->expr()->eq(\$tableAlias.\x27.manually_removed\x27, \$queryBuilder->expr()->literal(\x27\x27))
                )
            );

        \$existingQueryWherePart = \$existsQueryBuilder->getQueryPart(\x27where\x27);
        \$existsQueryBuilder->where(\"\$leadsTableAlias.id = \$tableAlias.lead_id\");
        \$existsQueryBuilder->andWhere(\$existingQueryWherePart);

        \$queryBuilder->orWhere(
            \$queryBuilder->expr()->exists(\$existsQueryBuilder->getSQL())
        );

        return \$queryBuilder;
    }

    /**
     * @throws QueryException
     */
    public function addManuallyUnsubscribedQuery(QueryBuilder \$queryBuilder, int \$leadListId): QueryBuilder
    {
        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$tableAlias      = \$this->generateRandomParameterName();
        \$queryBuilder->leftJoin(
            \$leadsTableAlias,
            MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27,
            \$tableAlias,
            \$leadsTableAlias.\x27.id = \x27.\$tableAlias.\x27.lead_id and \x27.\$tableAlias.\x27.leadlist_id = \x27.intval(\$leadListId)
        );
        \$queryBuilder->addJoinCondition(\$tableAlias, \$queryBuilder->expr()->eq(\$tableAlias.\x27.manually_removed\x27, 1));
        \$queryBuilder->andWhere(\$queryBuilder->expr()->isNull(\$tableAlias.\x27.lead_id\x27));

        return \$queryBuilder;
    }

    public function queryBuilderGenerated(LeadList \$segment, QueryBuilder \$queryBuilder): void
    {
        if (!\$this->dispatcher->hasListeners(LeadEvents::LIST_FILTERS_QUERYBUILDER_GENERATED)) {
            return;
        }

        \$event = new LeadListQueryBuilderGeneratedEvent(\$segment, \$queryBuilder);
        \$this->dispatcher->dispatch(\$event, LeadEvents::LIST_FILTERS_QUERYBUILDER_GENERATED);
    }

    /**
     * Generate a unique parameter name.
     */
    private function generateRandomParameterName(): string
    {
        return \$this->randomParameterName->generateRandomParameterName();
    }

    /**
     * @throws PluginHandledFilterException
     */
    private function dispatchPluginFilteringEvent(ContactSegmentFilter \$filter, QueryBuilder \$queryBuilder): void
    {
        if (\$this->dispatcher->hasListeners(LeadEvents::LIST_FILTERS_ON_FILTERING)) {
            //  This has to run for every filter
            \$filterCrate = \$filter->contactSegmentFilterCrate->getArray();

            \$alias = \$this->generateRandomParameterName();
            \$event = new LeadListFilteringEvent(\$filterCrate, null, \$alias, \$filterCrate[\x27operator\x27], \$queryBuilder, \$this->entityManager);
            \$this->dispatcher->dispatch(\$event, LeadEvents::LIST_FILTERS_ON_FILTERING);
            if (\$event->isFilteringDone()) {
                \$queryBuilder->addLogic(\$event->getSubQuery(), \$filter->getGlue());

                throw new PluginHandledFilterException();
            }
        }
    }

    /**
     * Returns array with plan for processing.
     *
     * @param int   \$segmentId
     * @param array \$seen
     * @param array \$resolved
     *
     * @return array
     *
     * @throws SegmentQueryException
     */
    private function getResolutionPlan(\$segmentId, \$seen = [], &\$resolved = [])
    {
        \$seen[] = \$segmentId;

        if (!isset(\$this->dependencyMap[\$segmentId])) {
            \$this->dependencyMap[\$segmentId] = \$this->getSegmentEdges(\$segmentId);
        }

        \$edges = \$this->dependencyMap[\$segmentId];

        foreach (\$edges as \$edge) {
            if (!in_array(\$edge, \$resolved)) {
                if (in_array(\$edge, \$seen)) {
                    throw new SegmentQueryException(\x27Circular reference detected.\x27);
                }
                \$this->getResolutionPlan(\$edge, \$seen, \$resolved);
            }
        }

        \$resolved[] = \$segmentId;

        return \$resolved;
    }

    /**
     * @param int \$segmentId
     */
    private function getSegmentEdges(\$segmentId): array
    {
        \$segment = \$this->entityManager->getRepository(LeadList::class)->find(\$segmentId);
        if (null === \$segment) {
            return [];
        }

        \$segmentFilters = \$segment->getFilters();
        \$segmentEdges   = [];

        foreach (\$segmentFilters as \$segmentFilter) {
            if (isset(\$segmentFilter[\x27field\x27]) && \x27leadlist\x27 === \$segmentFilter[\x27field\x27]) {
                \$bcFilter     = \$segmentFilter[\x27filter\x27] ?? [];
                \$filterEdges  = \$segmentFilter[\x27properties\x27][\x27filter\x27] ?? \$bcFilter;
                \$segmentEdges = array_merge(\$segmentEdges, \$filterEdges);
            }
        }

        return \$segmentEdges;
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
        return "@bundles/LeadBundle/Segment/Query/ContactSegmentQueryBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/ContactSegmentQueryBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/ContactSegmentQueryBuilder.php");
    }
}
