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

/* @bundles/LeadBundle/Entity/LeadRepository.php */
class __TwigTemplate_1fb6c6965f25a9a244b1cdede8a79fcd extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Exception\\DriverException;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\SearchStringHelper;
use Mautic\\LeadBundle\\Controller\\ListController;
use Mautic\\LeadBundle\\Event\\LeadBuildSearchEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Mautic\\LeadBundle\\Segment\\Query\\QueryBuilder as SegmentQueryBuilder;
use Mautic\\PointBundle\\Model\\TriggerModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

/**
 * @extends CommonRepository<Lead>
 */
class LeadRepository extends CommonRepository implements CustomFieldRepositoryInterface
{
    use CustomFieldRepositoryTrait {
        prepareDbalFieldsForSave as defaultPrepareDbalFieldsForSave;
    }
    use ExpressionHelperTrait;
    use OperatorListTrait;

    private static LeadFieldRepository \$leadFieldRepository;

    /**
     * @var EventDispatcherInterface
     */
    protected \$dispatcher;

    /**
     * @var array
     */
    private \$availableSocialFields = [];

    /**
     * @var array
     */
    private \$availableSearchFields = [];

    /**
     * Required to get the color based on a lead\x27s points.
     *
     * @var TriggerModel
     */
    private \$triggerModel;

    /**
     * @var ListLeadRepository
     */
    private \$listLeadRepository;

    /**
     * Used by search functions to search social profiles.
     */
    public function setAvailableSocialFields(array \$fields): void
    {
        \$this->availableSocialFields = \$fields;
    }

    /**
     * Used by search functions to search using aliases as commands.
     */
    public function setAvailableSearchFields(array \$fields): void
    {
        \$this->availableSearchFields = \$fields;
    }

    /**
     * Sets trigger model.
     */
    public function setTriggerModel(TriggerModel \$triggerModel): void
    {
        \$this->triggerModel = \$triggerModel;
    }

    public function setDispatcher(EventDispatcherInterface \$dispatcher): void
    {
        \$this->dispatcher = \$dispatcher;
    }

    public function setListLeadRepository(ListLeadRepository \$listLeadRepository): void
    {
        \$this->listLeadRepository = \$listLeadRepository;
    }

    public function setLeadFieldRepository(LeadFieldRepository \$leadFieldRepository): void
    {
        self::\$leadFieldRepository = \$leadFieldRepository;
    }

    public static function getLeadFieldRepository(): LeadFieldRepository
    {
        return self::\$leadFieldRepository;
    }

    /**
     * Get a list of leads based on field value.
     *
     * @param string          \$field
     * @param string[]|string \$value
     * @param ?int            \$ignoreId
     * @param bool            \$indexByColumn
     *
     * @return array
     */
    public function getLeadsByFieldValue(\$field, \$value, \$ignoreId = null, \$indexByColumn = false)
    {
        \$results = \$this->getEntities([
            \x27qb\x27               => \$this->buildQueryForGetLeadsByFieldValue(\$field, \$value, \$ignoreId),
            \x27ignore_paginator\x27 => true,
        ]);

        if (!\$indexByColumn) {
            return \$results;
        }

        return array_combine(array_map(fn (Lead \$lead) => \$lead->getFieldValue(\$field), \$results), \$results);
    }

    /**
     * Builds the query for the getLeadsByFieldValue method.
     *
     * @internal
     *
     * @param string          \$field
     * @param string[]|string \$value
     * @param ?int            \$ignoreId
     *
     * @return QueryBuilder
     */
    protected function buildQueryForGetLeadsByFieldValue(\$field, \$value, \$ignoreId = null)
    {
        \$col = \x27l.\x27.\$field;

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27);

        if (\$ignoreId) {
            \$q->where(\x27l.id != :ignoreId\x27)
                ->setParameter(\x27ignoreId\x27, \$ignoreId);
        }

        if (is_array(\$value)) {
            /**
             * Bind each value to specific named parameters.
             *
             * @see https://www.doctrine-project.org/projects/doctrine-orm/en/2.6/reference/query-builder.html#line-number-0a267d5a2c69797a7656aae33fcc140d16b0a566-72
             */
            \$valueParams = [];
            for (\$i = 0; \$i < count(\$value); ++\$i) {
                \$valueParams[\x27:\x27.\$this->generateRandomParameterName()] = \$value[\$i];
            }

            \$q->andWhere(
                \$q->expr()->in(\$col, array_keys(\$valueParams))
            );

            foreach (\$valueParams as \$param => \$value) {
                \$q->setParameter(ltrim(\$param, \x27:\x27), \$value);
            }

            return \$q;
        }

        \$q->andWhere(\"\$col = :search\")->setParameter(\x27search\x27, \$value);

        return \$q;
    }

    /**
     * @return Lead[]
     */
    public function getContactsByEmail(\$email)
    {
        \$contacts = \$this->getLeadsByFieldValue(\x27email\x27, \$email);

        // Attempt to search for contacts without a + suffix
        if (empty(\$contacts) && preg_match(\x27#^(.*?)\\+(.*?)@(.*?)\$#\x27, \$email, \$parts)) {
            \$email    = \$parts[1].\x27@\x27.\$parts[3];
            \$contacts = \$this->getLeadsByFieldValue(\x27email\x27, \$email);
        }

        return \$contacts;
    }

    /**
     * @param string[] \$emails
     *
     * @return int[]|array
     */
    public function getContactIdsByEmails(array \$emails): array
    {
        \$result = \$this->getEntityManager()
            ->createQuery(\"
                SELECT c.id
                FROM Mautic\\LeadBundle\\Entity\\Lead c
                WHERE c.email IN (:emails)
            \")
            ->setParameter(\x27emails\x27, \$emails, ArrayParameterType::STRING)
            ->getArrayResult();

        return array_map(
            fn (\$row): int => (int) \$row[\x27id\x27],
            \$result
        );
    }

    /**
     * Get a list of lead entities.
     *
     * @param int \$leadId
     * @param int \$limit
     *
     * @return array
     */
    public function getLeadsByUniqueFields(\$uniqueFieldsWithData, \$leadId = null, \$limit = null)
    {
        \$results = \$this->getLeadFieldsByUniqueFields(\$uniqueFieldsWithData, \x27l.*\x27, \$leadId, \$limit);

        // Collect the IDs
        \$leads = [];
        foreach (\$results as \$r) {
            \$leads[\$r[\x27id\x27]] = \$r;
        }

        // Get entities
        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->select(\x27l\x27)
            ->from(Lead::class, \x27l\x27);

        \$q->where(
            \$q->expr()->in(\x27l.id\x27, \x27:ids\x27)
        )
            ->setParameter(\x27ids\x27, array_keys(\$leads))
            ->orderBy(\x27l.dateAdded\x27, Order::Descending->value)
            ->addOrderBy(\x27l.id\x27, Order::Descending->value);
        \$entities = \$q->getQuery()
            ->getResult();

        /** @var Lead \$lead */
        foreach (\$entities as \$lead) {
            \$lead->setAvailableSocialFields(\$this->availableSocialFields);
            if (!empty(\$this->triggerModel)) {
                \$lead->setColor(\$this->triggerModel->getColorForLeadPoints(\$lead->getPoints()));
            }

            \$lead->setFields(
                \$this->formatFieldValues(\$leads[\$lead->getId()])
            );
        }

        return \$entities;
    }

    /**
     * Get list of lead Ids by unique field data.
     *
     * @param iterable<mixed> \$uniqueFieldsWithData is an array of columns & values to filter by
     * @param int|null        \$leadId               is the current lead id. Added to query to skip and find other leads
     * @param int|null        \$limit                Limit count of results to return
     *
     * @return array<array{id: string}>
     */
    public function getLeadIdsByUniqueFields(\$uniqueFieldsWithData, ?int \$leadId = null, ?int \$limit = null): array
    {
        return \$this->getLeadFieldsByUniqueFields(\$uniqueFieldsWithData, \x27l.id\x27, \$leadId, \$limit);
    }

    /**
     * @param iterable<mixed> \$uniqueFieldsWithData
     *
     * @return array<array<mixed>>
     */
    private function getLeadFieldsByUniqueFields(\$uniqueFieldsWithData, string \$select, ?int \$leadId = null, ?int \$limit = null): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\$select)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27);

        foreach (\$uniqueFieldsWithData as \$col => \$val) {
            \$q->{\$this->getUniqueIdentifiersWherePart()}(\"l.\$col = :\".\$col)
                ->setParameter(\$col, \$val);
        }

        // if we have a lead ID lets use it
        if (\$leadId > 0) {
            // make sure that its not the id we already have
            \$q->andWhere(\x27l.id != \x27.\$leadId);
        }

        if (\$limit > 0) {
            \$q->setMaxResults(\$limit);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param string \$email
     * @param bool   \$all   Set to true to return all matching lead id\x27s
     *
     * @return array|null
     */
    public function getLeadByEmail(\$email, \$all = false)
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(\x27email = :search\x27)
            ->setParameter(\x27search\x27, \$email);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        if (count(\$result)) {
            return \$all ? \$result : \$result[0];
        }

        return null;
    }

    /**
     * Get leads by IP address.
     *
     * @param bool \$byId
     *
     * @return array
     */
    public function getLeadsByIp(\$ip, \$byId = false)
    {
        \$q = \$this->createQueryBuilder(\x27l\x27)
            ->leftJoin(\x27l.ipAddresses\x27, \x27i\x27);
        \$col = (\$byId) ? \x27i.id\x27 : \x27i.ipAddress\x27;
        \$q->where(\$col.\x27 = :ip\x27)
            ->setParameter(\x27ip\x27, \$ip)
            ->orderBy(\x27l.dateAdded\x27, Order::Descending->value);
        \$results = \$q->getQuery()->getResult();

        /** @var Lead \$lead */
        foreach (\$results as \$lead) {
            \$lead->setAvailableSocialFields(\$this->availableSocialFields);
        }

        return \$results;
    }

    /**
     * @return array
     */
    public function getLead(\$id)
    {
        \$fq = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$fq->select(\x27l.*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(\x27l.id = \x27.\$id);
        \$results = \$fq->executeQuery()->fetchAllAssociative();

        return \$results[0] ?? [];
    }

    public function exists(string \$id): bool
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$query->select(\x271\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(\x27l.id = :id\x27)
            ->setParameter(\x27id\x27, \$id);

        return (bool) \$query->executeQuery()->fetchOne();
    }

    /**
     * @param int \$id
     */
    public function getEntity(\$id = 0): ?Lead
    {
        try {
            \$q = \$this->createQueryBuilder(\$this->getTableAlias());
            if (is_array(\$id)) {
                \$this->buildSelectClause(\$q, \$id);
                \$contactId = (int) \$id[\x27id\x27];
            } else {
                \$q->select(\x27l, u, i\x27)
                    ->leftJoin(\x27l.ipAddresses\x27, \x27i\x27)
                    ->leftJoin(\x27l.owner\x27, \x27u\x27);
                \$contactId = \$id;
            }
            \$q->andWhere(\$this->getTableAlias().\x27.id = :id\x27)
                ->setParameter(\x27id\x27, (int) \$contactId);
            \$entity = \$q->getQuery()->getSingleResult();
        } catch (\\Exception) {
            \$entity = null;
        }

        if (null === \$entity) {
            return \$entity;
        }

        if (\$entity->getFields()) {
            // Pulled from Doctrine memory so don\x27t make unnecessary queries as this has already happened
            return \$entity;
        }

        if (!empty(\$this->triggerModel)) {
            \$entity->setColor(\$this->triggerModel->getColorForLeadPoints(\$entity->getPoints()));
        }

        \$fieldValues = \$this->getFieldValues(\$id);
        \$entity->setFields(\$fieldValues);

        \$entity->setAvailableSocialFields(\$this->availableSocialFields);

        return \$entity;
    }

    /**
     * Get a contact entity with the primary company data populated.
     *
     * The primary company data will be a flat array on the entity
     * with a key of `primaryCompany`
     *
     * @param mixed \$entity
     *
     * @return mixed|null
     */
    public function getEntityWithPrimaryCompany(\$entity)
    {
        if (is_int(\$entity)) {
            \$entity = \$this->getEntity(\$entity);
        }

        if (\$entity instanceof Lead) {
            \$id        = \$entity->getId();
            \$companies = \$this->getEntityManager()->getRepository(Company::class)->getCompaniesForContacts([\$id]);

            if (!empty(\$companies[\$id])) {
                \$primary = null;

                foreach (\$companies as \$company) {
                    if (isset(\$company[\x27is_primary\x27]) && 1 == \$company[\x27is_primary\x27]) {
                        \$primary = \$company;
                    }
                }

                if (empty(\$primary)) {
                    \$primary = \$companies[\$id][0];
                }

                \$entity->setPrimaryCompany(\$primary);
            }
        }

        return \$entity;
    }

    /**
     * Get a list of leads.
     *
     * @return array
     */
    public function getEntities(array \$args = [])
    {
        \$contacts = \$this->getEntitiesWithCustomFields(
            \x27lead\x27,
            \$args,
            function (\$r): void {
                if (!empty(\$this->triggerModel)) {
                    \$r->setColor(\$this->triggerModel->getColorForLeadPoints(\$r->getPoints()));
                }
                \$r->setAvailableSocialFields(\$this->availableSocialFields);
            }
        );

        \$contactCount = isset(\$contacts[\x27results\x27]) ? count(\$contacts[\x27results\x27]) : count(\$contacts);
        if (\$contactCount && (!empty(\$args[\x27withPrimaryCompany\x27]) || !empty(\$args[\x27withChannelRules\x27]))) {
            \$withTotalCount = (array_key_exists(\x27withTotalCount\x27, \$args) && \$args[\x27withTotalCount\x27]);
            /** @var Lead[] \$tmpContacts */
            \$tmpContacts = (\$withTotalCount) ? \$contacts[\x27results\x27] : \$contacts;

            \$withCompanies   = !empty(\$args[\x27withPrimaryCompany\x27]);
            \$withPreferences = !empty(\$args[\x27withChannelRules\x27]);
            \$contactIds      = array_keys(\$tmpContacts);

            if (\$withCompanies) {
                \$companies = \$this->getEntityManager()->getRepository(Company::class)->getCompaniesForContacts(\$contactIds);
            }

            if (\$withPreferences) {
                /** @var FrequencyRuleRepository \$frequencyRepo */
                \$frequencyRepo  = \$this->getEntityManager()->getRepository(FrequencyRule::class);
                \$frequencyRules = \$frequencyRepo->getFrequencyRules(null, \$contactIds);

                /** @var DoNotContactRepository \$dncRepository */
                \$dncRepository = \$this->getEntityManager()->getRepository(DoNotContact::class);
                \$dncRules      = \$dncRepository->getChannelList(null, \$contactIds);
            }

            foreach (\$contactIds as \$id) {
                if (\$withCompanies && isset(\$companies[\$id]) && !empty(\$companies[\$id])) {
                    \$primary = null;

                    // Try to find the primary company
                    foreach (\$companies[\$id] as \$company) {
                        if (1 == \$company[\x27is_primary\x27]) {
                            \$primary = \$company;
                        }
                    }

                    // If no primary was found, just grab the first
                    if (empty(\$primary)) {
                        \$primary = \$companies[\$id][0];
                    }

                    if (is_array(\$tmpContacts[\$id])) {
                        \$tmpContacts[\$id][\x27primaryCompany\x27] = \$primary;
                    } elseif (\$tmpContacts[\$id] instanceof Lead) {
                        \$tmpContacts[\$id]->setPrimaryCompany(\$primary);
                    }
                }

                if (\$withPreferences) {
                    \$contactFrequencyRules = \$frequencyRules[\$id] ?? [];
                    \$contactDncRules       = \$dncRules[\$id] ?? [];

                    \$channelRules = Lead::generateChannelRules(\$contactFrequencyRules, \$contactDncRules);
                    if (is_array(\$tmpContacts[\$id])) {
                        \$tmpContacts[\$id][\x27channelRules\x27] = \$channelRules;
                    } elseif (\$tmpContacts[\$id] instanceof Lead) {
                        \$tmpContacts[\$id]->setChannelRules(\$channelRules);
                    }
                }
            }

            if (\$withTotalCount) {
                \$contacts[\x27results\x27] = \$tmpContacts;
            } else {
                \$contacts = \$tmpContacts;
            }
        }

        return \$contacts;
    }

    public function getFieldGroups(): array
    {
        return [\x27core\x27, \x27social\x27, \x27personal\x27, \x27professional\x27];
    }

    /**
     * @return QueryBuilder
     */
    public function getEntitiesDbalQueryBuilder()
    {
        \$alias = \$this->getTableAlias();

        return (new SegmentQueryBuilder(\$this->getEntityManager()->getConnection()))
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \$alias);
    }

    /**
     * @param mixed[] \$args
     *
     * @return \\Doctrine\\ORM\\QueryBuilder
     */
    public function getEntitiesOrmQueryBuilder(\$order, array \$args=[])
    {
        \$alias           = \$this->getTableAlias();
        \$select          = [\$alias, \x27u\x27, \$order];
        \$q               = \$this->getEntityManager()->createQueryBuilder();
        \$joinIpAddresses = \$args[\x27joinIpAddresses\x27] ?? true;

        if (\$joinIpAddresses) {
            \$select[] = \x27i\x27;
        }

        \$q->select(\$select)
            ->from(Lead::class, \$alias, \$alias.\x27.id\x27)
            ->leftJoin(\$alias.\x27.owner\x27, \x27u\x27)
            ->indexBy(\$alias, \$alias.\x27.id\x27);

        if (\$joinIpAddresses) {
            \$q->leftJoin(\$alias.\x27.ipAddresses\x27, \x27i\x27);
        }

        return \$q;
    }

    /**
     * Get contacts for a specific channel entity.
     *
     * @param array      \$args             same as getEntity/getEntities
     * @param string     \$joinTable
     * @param int        \$entityId
     * @param array      \$filters
     * @param string     \$entityColumnName
     * @param array|null \$additionalJoins  [ [\x27type\x27 => \x27join|leftJoin\x27, \x27from_alias\x27 => \x27\x27, \x27table\x27 => \x27\x27, \x27condition\x27 => \x27\x27], ... ]
     */
    public function getEntityContacts(
        \$args,
        \$joinTable,
        \$entityId,
        \$filters = [],
        \$entityColumnName = \x27id\x27,
        ?array \$additionalJoins = null,
        \$contactColumnName = \x27lead_id\x27,
        ?\\DateTimeInterface \$dateFrom = null,
        ?\\DateTimeInterface \$dateTo = null,
    ): array {
        \$qb = \$this->getEntitiesDbalQueryBuilder();

        if (empty(\$contactColumnName)) {
            \$contactColumnName = \x27lead_id\x27;
        }

        \$joinCondition = \$qb->expr()->and(
            \$qb->expr()->eq(\$this->getTableAlias().\x27.id\x27, \x27entity.\x27.\$contactColumnName)
        );

        if (\$entityId && \$entityColumnName) {
            \$joinCondition = \$joinCondition->with(
                \$qb->expr()->eq(\"entity.{\$entityColumnName}\", (int) \$entityId)
            );
        }

        if (!empty(\$joinTable)) {
            \$qb->join(
                \$this->getTableAlias(),
                MAUTIC_TABLE_PREFIX.\$joinTable,
                \x27entity\x27,
                \$joinCondition
            );
        }

        if (is_array(\$additionalJoins)) {
            foreach (\$additionalJoins as \$t) {
                \$qb->{\$t[\x27type\x27]}(
                    \$t[\x27from_alias\x27],
                    MAUTIC_TABLE_PREFIX.\$t[\x27table\x27],
                    \$t[\x27alias\x27],
                    \$t[\x27condition\x27]
                );
            }
        }

        if (\$filters) {
            \$expr = null;
            foreach (\$filters as \$column => \$value) {
                if (is_array(\$value)) {
                    \$this->buildWhereClauseFromArray(\$qb, [\$value]);
                } else {
                    if (!str_contains(\$column, \x27.\x27)) {
                        \$column = \"entity.\$column\";
                    }
                    if (null === \$expr) {
                        \$expr = CompositeExpression::and(\$qb->expr()->eq(\$column, \$qb->createNamedParameter(\$value)));
                        \$qb->andWhere(\$expr);
                        continue;
                    }
                    \$expr = \$expr->with(
                        \$qb->expr()->eq(\$column, \$qb->createNamedParameter(\$value))
                    );
                    \$qb->andWhere(\$expr);
                }
            }
        }

        \$args[\x27qb\x27]    = \$qb;
        \$args[\x27count\x27] = (ListController::ROUTE_SEGMENT_CONTACTS == \$args[\x27route\x27]) ? \$this->listLeadRepository->getContactsCountBySegment(\$entityId, \$filters) : null;

        if (\$dateFrom && \$dateTo) {
            \$qb->andWhere(\x27entity.date_added BETWEEN FROM_UNIXTIME(:dateFrom) AND FROM_UNIXTIME(:dateTo)\x27)
                ->setParameter(\x27dateFrom\x27, \$dateFrom->getTimestamp(), \\PDO::PARAM_INT)
                ->setParameter(\x27dateTo\x27, \$dateTo->getTimestamp(), \\PDO::PARAM_INT);
        }

        return \$this->getEntities(\$args);
    }

    /**
     * Adds the \"catch all\" where clause to the QueryBuilder.
     *
     * @param \\Doctrine\\ORM\\QueryBuilder|QueryBuilder \$q
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        \$customFields       = \$this->getSearchableFieldAliases(\$this->getEntityManager()->getRepository(LeadField::class), \x27lead\x27);
        \$availableForSearch = array_map(fn (\$alias) => \x27l.\x27.\$alias, \$customFields);

        \$columns = array_merge(
            [
                \x27l.firstname\x27,
                \x27l.lastname\x27,
                \x27l.email\x27,
                \x27l.company\x27,
                \x27l.city\x27,
                \x27l.state\x27,
                \x27l.zipcode\x27,
                \x27l.country\x27,
            ],
            \$this->availableSocialFields,
            \$availableForSearch,
        );

        return \$this->addStandardCatchAllWhereClause(\$q, \$filter, \$columns);
    }

    /**
     * Adds the command where clause to the QueryBuilder.
     *
     * @param QueryBuilder \$q
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        \$command             = \$filter->command;
        \$string              = \$filter->string;
        \$unique              = \$this->generateRandomParameterName();
        \$returnParameter     = false; // returning a parameter that is not used will lead to a Doctrine error
        [\$expr, \$parameters] = parent::addSearchCommandWhereClause(\$q, \$filter);

        // DBAL QueryBuilder does not have an expr()->not() function; boo!!

        // This will be switched by some commands that use join tables as NOT EXISTS queries will be used
        \$exprType = (\$filter->not) ? \x27negate_expr\x27 : \x27expr\x27;

        \$operators = OperatorOptions::getFilterExpressionFunctions();
        \$operators = array_merge(\$operators, [
            \x27null\x27 => [
                \x27expr\x27        => \x27isNull\x27,
                \x27negate_expr\x27 => \x27isNotNull\x27,
            ],
        ]);

        \$innerJoinTables = (isset(\$this->advancedFilterCommands[\$command])
            && SearchStringHelper::COMMAND_NEGATE !== \$this->advancedFilterCommands[\$command]);
        \$likeExpr = \$operators[\x27like\x27][\$exprType];
        \$eqExpr   = \$operators[\x27=\x27][\$exprType];
        \$nullExpr = \$operators[\x27null\x27][\$exprType];
        \$inExpr   = \$operators[\x27in\x27][\$exprType];
        switch (\$command) {
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.isanonymous\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.isanonymous\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->\$nullExpr(\x27l.date_identified\x27);
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->\$eqExpr(\x27l.owner_id\x27, \$this->currentUser->getId());
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.isunowned\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.isunowned\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->or(
                    \$q->expr()->\$eqExpr(\x27l.owner_id\x27, 0),
                    \$q->expr()->\$nullExpr(\x27l.owner_id\x27)
                );
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.owner\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.owner\x27, [], null, \x27en_US\x27):
                \$q->leftJoin(\$this->getTableAlias(), MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27, \"u.id = {\$this->getTableAlias()}.owner_id\");
                \$expr = \$q->expr()->or(
                    \$q->expr()->\$likeExpr(\x27u.first_name\x27, \x27:\x27.\$unique),
                    \$q->expr()->\$likeExpr(\x27u.last_name\x27, \x27:\x27.\$unique)
                );
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->or(
                    \$q->expr()->\$likeExpr(\x27l.firstname\x27, \":\$unique\"),
                    \$q->expr()->\$likeExpr(\x27l.lastname\x27, \":\$unique\")
                );
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.email\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.email\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->\$likeExpr(\x27l.email\x27, \":\$unique\");
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.list\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.list\x27, [], null, \x27en_US\x27):
                \$sq = \$this->getEntityManager()->getConnection()->createQueryBuilder();
                \$sq->select(\x271\x27)
                    ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27lla\x27)
                    ->where(
                        \$q->expr()->and(
                            \$q->expr()->eq(\x27l.id\x27, \x27lla.lead_id\x27),
                            \$q->expr()->eq(\x27lla.manually_removed\x27, 0),
                            \$q->expr()->in(\x27lla.leadlist_id\x27, \":\$unique\")
                        )
                    );
                \$from = \$q->getQueryPart(\x27from\x27)[0];
                \$q->resetQueryPart(\x27from\x27);
                \$q->add(\x27from\x27, [\x27hint\x27 => \x27USE INDEX FOR JOIN (\x27.MAUTIC_TABLE_PREFIX.\x27lead_date_added)\x27] + \$from, true);

                \$filter->strict  = true;
                \$q->andWhere((\$filter->not ? \x27NOT EXISTS\x27 : \x27EXISTS\x27).\x27(\x27.\$sq->getSQL().\x27)\x27);
                \$q->setParameter(\$unique, \$this->getListIdsByAlias(\$string) ?: [0], ArrayParameterType::INTEGER);
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.company_id\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.company_id\x27, [], null, \x27en_US\x27):
                \$this->applySearchQueryRelationship(
                    \$q,
                    [
                        [
                            \x27from_alias\x27 => \x27l\x27,
                            \x27table\x27      => \x27companies_leads\x27,
                            \x27alias\x27      => \x27comp_lead\x27,
                            \x27condition\x27  => \x27l.id = comp_lead.lead_id\x27,
                        ],
                    ],
                    \$innerJoinTables,
                    \$this->generateFilterExpression(\$q, \x27comp_lead.company_id\x27, \$eqExpr, \$unique, null)
                );
                \$filter->strict  = true;
                \$returnParameter = true;

                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.ip\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ip\x27, [], null, \x27en_US\x27):
                \$this->applySearchQueryRelationship(
                    \$q,
                    [
                        [
                            \x27from_alias\x27 => \x27l\x27,
                            \x27table\x27      => \x27lead_ips_xref\x27,
                            \x27alias\x27      => \x27ip_lead\x27,
                            \x27condition\x27  => \x27l.id = ip_lead.lead_id\x27,
                        ],
                        [
                            \x27from_alias\x27 => \x27ip_lead\x27,
                            \x27table\x27      => \x27ip_addresses\x27,
                            \x27alias\x27      => \x27ip\x27,
                            \x27condition\x27  => \x27ip_lead.ip_id = ip.id\x27,
                        ],
                    ],
                    \$innerJoinTables,
                    \$this->generateFilterExpression(\$q, \x27ip.ip_address\x27, \$likeExpr, \$unique, null)
                );
                \$returnParameter = true;

                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.duplicate\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.duplicate\x27, [], null, \x27en_US\x27):
                \$prateek  = explode(\x27+\x27, \$string);
                \$imploder = [];

                foreach (\$prateek as \$value) {
                    \$list       = \$this->getEntityManager()->getRepository(LeadList::class)->findOneByAlias(\$value);
                    \$imploder[] = ((!empty(\$list)) ? (int) \$list->getId() : 0);
                }

                // logic. In query, Sum(manually_removed) should be less than the current)
                \$pluck    = count(\$imploder);
                \$imploder = (string) implode(\x27,\x27, \$imploder);

                \$sq = \$this->getEntityManager()->getConnection()->createQueryBuilder();
                \$sq->select(\x27duplicate.lead_id\x27)
                    ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27duplicate\x27)
                    ->where(
                        \$q->expr()->and(
                            \$q->expr()->in(\x27duplicate.leadlist_id\x27, \$imploder),
                            \$q->expr()->eq(\x27duplicate.manually_removed\x27, 0)
                        )
                    )
                    ->groupBy(\x27duplicate.lead_id\x27)
                    ->having(\"COUNT(duplicate.lead_id) = \$pluck\");

                \$expr            = \$q->expr()->\$inExpr(\x27l.id\x27, sprintf(\x27(%s)\x27, \$sq->getSQL()));
                \$returnParameter = true;

                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.tag\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.tag\x27, [], null, \x27en_US\x27):
                \$this->applySearchQueryRelationship(
                    \$q,
                    [
                        [
                            \x27from_alias\x27 => \x27l\x27,
                            \x27table\x27      => \x27lead_tags_xref\x27,
                            \x27alias\x27      => \x27xtag\x27,
                            \x27condition\x27  => \x27l.id = xtag.lead_id\x27,
                        ],
                        [
                            \x27from_alias\x27 => \x27xtag\x27,
                            \x27table\x27      => \x27lead_tags\x27,
                            \x27alias\x27      => \x27tag\x27,
                            \x27condition\x27  => \x27xtag.tag_id = tag.id\x27,
                        ],
                    ],
                    \$innerJoinTables,
                    \$this->generateFilterExpression(\$q, \x27tag.tag\x27, \$likeExpr, \$unique, null)
                );
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.company\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.company\x27, [], null, \x27en_US\x27):
                \$this->applySearchQueryRelationship(
                    \$q,
                    [
                        [
                            \x27from_alias\x27 => \x27l\x27,
                            \x27table\x27      => \x27companies_leads\x27,
                            \x27alias\x27      => \x27comp_lead\x27,
                            \x27condition\x27  => \x27l.id = comp_lead.lead_id\x27,
                        ],
                        [
                            \x27from_alias\x27 => \x27comp_lead\x27,
                            \x27table\x27      => \x27companies\x27,
                            \x27alias\x27      => \x27comp\x27,
                            \x27condition\x27  => \x27comp_lead.company_id = comp.id\x27,
                        ],
                    ],
                    \$innerJoinTables,
                    \$this->generateFilterExpression(\$q, \x27comp.companyname\x27, \$likeExpr, \$unique, null)
                );
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.stage\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.stage\x27, [], null, \x27en_US\x27):
                \$this->applySearchQueryRelationship(
                    \$q,
                    [
                        [
                            \x27from_alias\x27 => \x27l\x27,
                            \x27table\x27      => \x27stages\x27,
                            \x27alias\x27      => \x27s\x27,
                            \x27condition\x27  => \x27l.stage_id = s.id\x27,
                        ],
                    ],
                    \$innerJoinTables,
                    \$this->generateFilterExpression(\$q, \x27s.name\x27, \$likeExpr, \$unique, null)
                );
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.dnc\x27):
            case \$this->translator->trans(\x27mautic.lead.lead.searchcommand.dnc\x27, [], null, \x27en_US\x27):
                \$anyKeyword   = \$this->translator->trans(\x27mautic.lead.lead.searchcommand.dnc.any\x27);
                \$anyKeywordEn = \$this->translator->trans(\x27mautic.lead.lead.searchcommand.dnc.any\x27, [], null, \x27en_US\x27);
                \$sq           = \$this->getEntityManager()->getConnection()->createQueryBuilder();
                \$sq->select(\x271\x27)
                    ->from(MAUTIC_TABLE_PREFIX.\x27lead_donotcontact\x27, \x27dnc\x27)
                    ->where(\$q->expr()->eq(\x27l.id\x27, \x27dnc.lead_id\x27));

                if (\$string === \$anyKeyword || \$string === \$anyKeywordEn) {
                    \$returnParameter = false;
                } else {
                    \$sq->andWhere(\$q->expr()->eq(\x27dnc.channel\x27, \":\$unique\"));
                    \$returnParameter = true;
                }
                \$expr           = (\$filter->not ? \x27NOT EXISTS\x27 : \x27EXISTS\x27).\x27 (\x27.\$sq->getSQL().\x27)\x27;
                \$filter->strict = true;
                break;
            default:
                if (in_array(\$command, \$this->availableSearchFields)) {
                    \$expr = \$q->expr()->\$likeExpr(\"l.\$command\", \":\$unique\");
                }
                \$returnParameter = true;
                break;
        }

        if (\$this->dispatcher) {
            \$event = new LeadBuildSearchEvent(\$filter->string, \$filter->command, \$unique, \$filter->not, \$q);
            \$this->dispatcher->dispatch(\$event, LeadEvents::LEAD_BUILD_SEARCH_COMMANDS);
            if (\$event->isSearchDone()) {
                \$returnParameter = \$event->getReturnParameters();
                \$filter->strict  = \$event->getStrict();
                \$expr            = \$event->getSubQuery();
                \$parameters      = array_merge(\$parameters, \$event->getParameters());
            }
        }

        if (\$returnParameter) {
            \$string              = (\$filter->strict) ? \$filter->string : \"{\$filter->string}%\";
            \$parameters[\$unique] = \$string;
        }

        return [
            \$expr,
            \$parameters,
        ];
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.lead.lead.searchcommand.isanonymous\x27,
            \x27mautic.core.searchcommand.ismine\x27,
            \x27mautic.lead.lead.searchcommand.isunowned\x27,
            \x27mautic.lead.lead.searchcommand.list\x27,
            \x27mautic.lead.lead.searchcommand.campaign_membership\x27,
            \x27mautic.core.searchcommand.name\x27,
            \x27mautic.lead.lead.searchcommand.company\x27,
            \x27mautic.lead.lead.searchcommand.company_id\x27,
            \x27mautic.core.searchcommand.email\x27,
            \x27mautic.lead.lead.searchcommand.owner\x27,
            \x27mautic.core.searchcommand.ip\x27,
            \x27mautic.lead.lead.searchcommand.tag\x27,
            \x27mautic.lead.lead.searchcommand.stage\x27,
            \x27mautic.lead.lead.searchcommand.duplicate\x27,
            \x27mautic.lead.lead.searchcommand.email_sent\x27,
            \x27mautic.lead.lead.searchcommand.email_read\x27,
            \x27mautic.lead.lead.searchcommand.email_queued\x27,
            \x27mautic.lead.lead.searchcommand.email_pending\x27,
            \x27mautic.lead.lead.searchcommand.page_source\x27,
            \x27mautic.lead.lead.searchcommand.page_source_id\x27,
            \x27mautic.lead.lead.searchcommand.import_id\x27,
            \x27mautic.lead.lead.searchcommand.import_action\x27,
            \x27mautic.lead.lead.searchcommand.page_id\x27,
            \x27mautic.lead.lead.searchcommand.sms_sent\x27,
            \x27mautic.lead.lead.searchcommand.web_sent\x27,
            \x27mautic.lead.lead.searchcommand.mobile_sent\x27,
            \x27mautic.lead.lead.searchcommand.dnc\x27,
        ];

        if (!empty(\$this->availableSearchFields)) {
            \$commands = array_merge(\$commands, \$this->availableSearchFields);
        }

        return array_merge(\$commands, parent::getSearchCommands());
    }

    /**
     * Returns the array of columns with the default order.
     */
    protected function getDefaultOrder(): array
    {
        return [
            [\x27l.last_active\x27, \x27DESC\x27],
        ];
    }

    /**
     * Updates lead\x27s lastActive with now date/time.
     *
     * @param int \$leadId
     */
    public function updateLastActive(\$leadId, ?\\DateTimeInterface \$lastActiveDate = null): void
    {
        if (!\$leadId) {
            // Prevent unnecessary queries like:
            // `UPDATE leads SET last_active = ... WHERE id IS NULL`
            return;
        }

        \$dt     = new DateTimeHelper(\$lastActiveDate ?? \x27\x27);
        \$fields = [\x27last_active\x27 => \$dt->toUtcString()];

        \$this->getEntityManager()->getConnection()->update(MAUTIC_TABLE_PREFIX.\x27leads\x27, \$fields, [\x27id\x27 => \$leadId]);
    }

    /**
     * Gets the ID of the latest ID.
     *
     * @return int
     */
    public function getMaxLeadId()
    {
        \$result = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27max(id) as max_lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->executeQuery()
            ->fetchAllAssociative();

        return \$result[0][\x27max_lead_id\x27];
    }

    /**
     * Gets names, signature and email of the user(lead owner).
     *
     * @param int \$ownerId
     *
     * @return array|false
     */
    public function getLeadOwner(\$ownerId)
    {
        if (!\$ownerId) {
            return false;
        }

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27u.id, u.first_name, u.last_name, u.email, u.position, u.signature\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27)
            ->where(\x27u.id = :ownerId\x27)
            ->setParameter(\x27ownerId\x27, (int) \$ownerId);

        \$result = \$q->executeQuery()->fetchAssociative();

        // Fix the HTML markup
        if (is_array(\$result)) {
            foreach (\$result as &\$field) {
                \$field = is_string(\$field) ? html_entity_decode(\$field) : \$field;
            }
        }

        return \$result;
    }

    /**
     * Check Lead segments by ids.
     *
     * @param array<int> \$stages
     */
    public function isContactInOneOfStages(Lead \$lead, array \$stages = []): bool
    {
        if (empty(\$stages)) {
            return false;
        }

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27s.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27stages\x27, \x27s\x27);
        \$q->join(\x27s\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.stage_id = s.id\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->in(\x27s.id\x27, \x27:stageIds\x27),
                    \$q->expr()->eq(\x27l.id\x27, \x27:leadId\x27)
                )
            )
            ->setParameter(\x27stageIds\x27, \$stages, ArrayParameterType::INTEGER)
            ->setParameter(\x27leadId\x27, \$lead->getId());

        return (bool) \$q->executeQuery()->fetchOne();
    }

    /**
     * Check lead owner.
     *
     * @param array \$ownerIds
     */
    public function checkLeadOwner(Lead \$lead, \$ownerIds = []): bool
    {
        if (empty(\$ownerIds)) {
            return false;
        }

        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27u.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27)
            ->join(\x27u\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.owner_id = u.id\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->in(\x27u.id\x27, \x27:ownerIds\x27),
                    \$q->expr()->eq(\x27l.id\x27, \x27:leadId\x27)
                )
            )
            ->setParameter(\x27ownerIds\x27, implode(\x27,\x27, \$ownerIds))
            ->setParameter(\x27leadId\x27, \$lead->getId());

        return (bool) \$q->executeQuery()->fetchOne();
    }

    public function getContacts(array \$contactIds): array
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->select(\x27l.*\x27)->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(
                \$qb->expr()->in(\x27l.id\x27, \$contactIds)
            );

        \$results = \$qb->executeQuery()->fetchAllAssociative();

        if (\$results) {
            \$contacts = [];
            foreach (\$results as \$result) {
                \$contacts[\$result[\x27id\x27]] = \$result;
            }

            return \$contacts;
        }

        return [];
    }

    /**
     * @return ArrayCollection<int, Lead>
     */
    public function getContactCollection(array \$ids): ArrayCollection
    {
        if (empty(\$ids)) {
            return new ArrayCollection();
        }

        \$contacts = \$this->getEntities(
            [
                \x27filter\x27             => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27l.id\x27,
                            \x27expr\x27   => \x27in\x27,
                            \x27value\x27  => \$ids,
                        ],
                    ],
                ],
                \x27orderBy\x27            => \x27l.id\x27,
                \x27orderByDir\x27         => \x27asc\x27,
                \x27withPrimaryCompany\x27 => true,
                \x27withChannelRules\x27   => true,
            ]
        );

        return new ArrayCollection(\$contacts);
    }

    public function getTableAlias(): string
    {
        return \x27l\x27;
    }

    /**
     * Get the count of identified contacts.
     */
    public function getIdentifiedContactCount(): int
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27count(*)\x27)
            ->from(\$this->getTableName(), \$this->getTableAlias());

        \$qb->where(
            \$qb->expr()->isNotNull(\$this->getTableAlias().\x27.date_identified\x27)
        );

        return (int) \$qb->executeQuery()->fetchOne();
    }

    /**
     * @param string[] \$uniqueFields
     */
    public function getContactCountWithDuplicateValues(array \$uniqueFields): int
    {
        \$sql = \$this->buildDuplicateValuesQuery(\$uniqueFields);
        \$qb  = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27count(*)\x27)->from(sprintf(\x27(%s)\x27, \$sql), \x27sub\x27);

        return (int) \$qb->executeQuery()->fetchOne();
    }

    /**
     * @param string[] \$uniqueFields
     *
     * @return string[]
     */
    public function getDuplicatedContactIds(array \$uniqueFields): array
    {
        return \$this->getEntityManager()->getConnection()->fetchFirstColumn(
            \$this->buildDuplicateValuesQuery(\$uniqueFields)
        );
    }

    /**
     * Get the next contact after an specific ID; mainly used in deduplication.
     */
    public function getNextIdentifiedContact(\$lastId): ?Lead
    {
        \$alias = \$this->getTableAlias();
        \$qb    = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\"\$alias.id\")
            ->from(\$this->getTableName(), \$this->getTableAlias());

        \$qb->where(
            \$qb->expr()->and(
                \$qb->expr()->gt(\"\$alias.id\", (int) \$lastId),
                \$qb->expr()->isNotNull(\"\$alias.date_identified\")
            )
        )
            ->orderBy(\"\$alias.id\")
            ->setMaxResults(1);

        \$next = \$qb->executeQuery()->fetchOne();

        return (\$next) ? \$this->getEntity(\$next) : null;
    }

    /**
     * @param array \$tables          \$tables[0] should be primary table
     * @param bool  \$innerJoinTables
     * @param mixed \$whereExpression
     * @param mixed \$having
     */
    public function applySearchQueryRelationship(QueryBuilder \$q, array \$tables, \$innerJoinTables, \$whereExpression = null, \$having = null): void
    {
        \$primaryTable = \$tables[0];
        unset(\$tables[0]);

        \$joinType = (\$innerJoinTables) ? \x27join\x27 : \x27leftJoin\x27;

        \$this->useDistinctCount = true;
        if (!preg_match(\x27/\"\x27.preg_quote(\$primaryTable[\x27alias\x27], \x27/\x27).\x27\"/i\x27, json_encode(\$q->getQueryPart(\x27join\x27)))) {
            \$q->\$joinType(
                \$primaryTable[\x27from_alias\x27],
                MAUTIC_TABLE_PREFIX.\$primaryTable[\x27table\x27],
                \$primaryTable[\x27alias\x27],
                \$primaryTable[\x27condition\x27]
            );
        }
        foreach (\$tables as \$table) {
            \$exists = false;
            \$joins  = \$q->getQueryPart(\x27join\x27);

            if (isset(\$joins[\$table[\x27from_alias\x27]])) {
                foreach (\$joins[\$table[\x27from_alias\x27]] as \$standingJoin) {
                    if (\$standingJoin[\x27joinAlias\x27] === \$table[\x27alias\x27]) { // There can be just one alias
                        \$exists = true;
                        break;
                    }
                }
            }

            if (!\$exists) {
                \$q->\$joinType(
                    \$table[\x27from_alias\x27],
                    MAUTIC_TABLE_PREFIX.\$table[\x27table\x27],
                    \$table[\x27alias\x27],
                    \$table[\x27condition\x27]
                );
            }
        }

        if (\$whereExpression) {
            \$q->andWhere(\$whereExpression);
        }

        if (\$having) {
            \$q->andHaving(\$having);
        }
        \$q->groupBy(\x27l.id\x27);
    }

    /**
     * @param int \$tries
     */
    protected function updateContactPoints(array \$changes, \$id, \$tries = 1): int
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->update(MAUTIC_TABLE_PREFIX.\x27leads\x27)
            ->where(\x27id = \x27.\$id);

        \$ph = 0;
        // Keep operator in same order as was used in Lead::adjustPoints() in order to be congruent with what was calculated in PHP
        // Again ignoring Aunt Sally here (PEMDAS)
        foreach (\$changes as \$operator => \$points) {
            \$qb->set(\x27points\x27, \x27points \x27.\$operator.\x27 :points\x27.\$ph)
                ->setParameter(\x27points\x27.\$ph, \$points, \\PDO::PARAM_INT);

            ++\$ph;
        }

        try {
            \$qb->executeStatement();
        } catch (DriverException \$exception) {
            \$message = \$exception->getMessage();

            if (str_contains(\$message, \x27Deadlock\x27) && \$tries <= 3) {
                ++\$tries;

                \$this->updateContactPoints(\$changes, \$id, \$tries);
            }
        }

        // Query new points
        return (int) \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27l.points\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(\x27l.id = \x27.\$id)
            ->executeQuery()
            ->fetchOne();
    }

    /**
     * @param Lead \$entity
     */
    protected function postSaveEntity(\$entity)
    {
        // Check if points need to be appended
        if (\$entity->getPointChanges()) {
            \$newPoints = \$this->updateContactPoints(\$entity->getPointChanges(), \$entity->getId());

            // Set actual points so that code using getPoints knows the true value
            \$entity->setActualPoints(\$newPoints);

            \$changes = \$entity->getChanges();

            if (isset(\$changes[\x27points\x27])) {
                // Let\x27s adjust the points to be more accurate in the change log
                \$changes[\x27points\x27][1] = \$newPoints;
                \$entity->setChanges(\$changes);
            }
        }
    }

    protected function prepareDbalFieldsForSave(&\$fields)
    {
        // Do not save points as they are handled by postSaveEntity
        unset(\$fields[\x27points\x27]);

        \$this->defaultPrepareDbalFieldsForSave(\$fields);
    }

    /**
     * @param string[] \$uniqueFields
     */
    private function buildDuplicateValuesQuery(array \$uniqueFields): string
    {
        \$fieldsAliases = array_map(fn (\$uniqueField) => \$this->getTableAlias().\x27.\x27.\$uniqueField, \$uniqueFields);

        if (\$this->uniqueIdentifiersOperatorIs(CompositeExpression::TYPE_AND)) {
            return \$this->getDuplicateValuesQuery(\$fieldsAliases)->getSQL();
        }

        \$queries = array_map(
            fn (\$fieldAlias) => \$this->getDuplicateValuesQuery([\$fieldAlias])->getSQL(),
            \$fieldsAliases
        );

        \$unionQueries = implode(\x27 UNION \x27, \$queries);

        return \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27minId\x27)
            ->from(\"({\$unionQueries})\", \x27duplicate_values\x27)
            ->groupBy(\x27minId\x27);
    }

    /**
     * @param string[] \$fieldsAliases
     */
    private function getDuplicateValuesQuery(array \$fieldsAliases): QueryBuilder
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(array_merge([\"MIN({\$this->getTableAlias()}.id) as minId\"], \$fieldsAliases))
            ->from(\$this->getTableName(), \$this->getTableAlias());

        \$andWhere = [\$qb->expr()->isNotNull(\$this->getTableAlias().\x27.date_identified\x27)];

        foreach (\$fieldsAliases as \$field) {
            \$andWhere[] = \$qb->expr()->isNotNull(\$field);
        }

        \$qb->where(\$qb->expr()->and(...\$andWhere));
        \$qb->groupBy(\$fieldsAliases);
        \$qb->having(\x27count(*) > 1\x27);

        return \$qb;
    }

    /**
     * @return string[]
     */
    private function getListIdsByAlias(string \$alias): array
    {
        return \$this->getEntityManager()
            ->getConnection()
            ->createQueryBuilder()
            ->select(\x27list.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27list\x27)
            ->where(\x27list.alias = :alias\x27)
            ->setParameter(\x27alias\x27, \$alias)
            ->executeQuery()
            ->fetchFirstColumn();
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
        return "@bundles/LeadBundle/Entity/LeadRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadRepository.php");
    }
}
