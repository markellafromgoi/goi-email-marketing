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

/* @bundles/LeadBundle/Entity/CompanyRepository.php */
class __TwigTemplate_0d84f944f284bff59bd55107ed9ebdba extends Template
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

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\ORM\\QueryBuilder;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\LeadBundle\\Event\\CompanyBuildSearchEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

/**
 * @extends CommonRepository<Company>
 */
class CompanyRepository extends CommonRepository implements CustomFieldRepositoryInterface
{
    use CustomFieldRepositoryTrait;
    use ProjectRepositoryTrait;

    /**
     * @var array
     */
    private \$availableSearchFields = [];

    /**
     * @var EventDispatcherInterface|null
     */
    private \$dispatcher;

    /**
     * Used by search functions to search using aliases as commands.
     */
    public function setAvailableSearchFields(array \$fields): void
    {
        \$this->availableSearchFields = \$fields;
    }

    public function setDispatcher(EventDispatcherInterface \$dispatcher): void
    {
        \$this->dispatcher = \$dispatcher;
    }

    /**
     * @param int \$id
     */
    public function getEntity(\$id = 0): ?Company
    {
        try {
            \$q = \$this->createQueryBuilder(\$this->getTableAlias());
            if (is_array(\$id)) {
                \$this->buildSelectClause(\$q, \$id);
                \$companyId = (int) \$id[\x27id\x27];
            } else {
                \$companyId = \$id;
            }
            \$q->andWhere(\$this->getTableAlias().\x27.id = \x27.(int) \$companyId);
            \$entity = \$q->getQuery()->getSingleResult();
        } catch (\\Exception) {
            \$entity = null;
        }

        if (null === \$entity) {
            return null;
        }

        if (\$entity->getFields()) {
            // Pulled from Doctrine memory so don\x27t make unnecessary queries as this has already happened
            return \$entity;
        }

        \$fieldValues = \$this->getFieldValues(\$id, true, \x27company\x27);
        \$entity->setFields(\$fieldValues);

        return \$entity;
    }

    /**
     * Get a list of leads.
     *
     * @return array
     */
    public function getEntities(array \$args = [])
    {
        return \$this->getEntitiesWithCustomFields(\x27company\x27, \$args);
    }

    /**
     * @return \\Doctrine\\DBAL\\Query\\QueryBuilder
     */
    public function getEntitiesDbalQueryBuilder()
    {
        return \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \$this->getTableAlias());
    }

    /**
     * @param mixed[] \$args
     *
     * @return QueryBuilder
     */
    public function getEntitiesOrmQueryBuilder(\$order, array \$args=[])
    {
        \$q = \$this->getEntityManager()->createQueryBuilder();
        \$q->select(\$this->getTableAlias().\x27,\x27.\$order)
            ->from(Company::class, \$this->getTableAlias(), \$this->getTableAlias().\x27.id\x27);

        return \$q;
    }

    /**
     * Get the groups available for fields.
     */
    public function getFieldGroups(): array
    {
        return [\x27core\x27, \x27professional\x27, \x27other\x27];
    }

    /**
     * Get companies by lead.
     */
    public function getCompaniesByLeadId(\$leadId, \$companyId = null): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$q->select(\x27comp.*, cl.is_primary\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27comp\x27)
            ->leftJoin(\x27comp\x27, MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27, \x27cl.company_id = comp.id\x27)
            ->where(\x27cl.lead_id = :leadId\x27)
            ->setParameter(\x27leadId\x27, \$leadId)
            ->orderBy(\x27cl.is_primary\x27, \x27DESC\x27);

        if (\$companyId) {
            \$q->andWhere(\x27comp.id = :companyId\x27)->setParameter(\x27companyId\x27, \$companyId);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    public function getTableAlias(): string
    {
        return \x27comp\x27;
    }

    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        \$customFields       = \$this->getSearchableFieldAliases(\$this->getEntityManager()->getRepository(LeadField::class), \x27company\x27);
        \$availableForSearch = array_map(fn (\$alias) => \x27comp.\x27.\$alias, \$customFields);

        \$columns = array_merge(
            [
                \x27comp.companyname\x27,
                \x27comp.companyemail\x27,
            ],
            \$availableForSearch,
        );

        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            \$columns
        );
    }

    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        [\$expr, \$parameters]     = \$this->addStandardSearchCommandWhereClause(\$q, \$filter);
        \$unique                  = \$this->generateRandomParameterName();
        \$returnParameter         = true;
        \$command                 = \$filter->command;

        if (in_array(\$command, [
            \$this->translator->trans(\x27mautic.project.searchcommand.name\x27),
            \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27),
        ])) {
            return \$this->handleProjectFilter(
                \$this->_em->getConnection()->createQueryBuilder(),
                \x27company_id\x27,
                \x27company_projects_xref\x27,
                \$this->getTableAlias(),
                \$filter->string,
                \$filter->not
            );
        }

        if (in_array(\$command, \$this->availableSearchFields)) {
            \$expr = \$q->expr()->like(\$this->getTableAlias().\".\$command\", \":\$unique\");
        }

        if (\$this->dispatcher) {
            \$event = new CompanyBuildSearchEvent(\$filter->string, \$filter->command, \$unique, \$filter->not, \$q);
            \$this->dispatcher->dispatch(\$event, LeadEvents::COMPANY_BUILD_SEARCH_COMMANDS);
            if (\$event->isSearchDone()) {
                \$returnParameter = \$event->getReturnParameters();
                \$filter->strict  = \$event->getStrict();
                \$expr            = \$event->getSubQuery();
                \$parameters      = array_merge(\$parameters, \$event->getParameters());
            }
        }

        if (\$returnParameter) {
            \$string              = (\$filter->strict) ? \$filter->string : \"%{\$filter->string}%\";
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
        \$commands = array_merge([\x27mautic.project.searchcommand.name\x27], \$this->getStandardSearchCommands());
        if (!empty(\$this->availableSearchFields)) {
            \$commands = array_merge(\$commands, \$this->availableSearchFields);
        }

        return \$commands;
    }

    /**
     * @param bool   \$user
     * @param string \$id
     *
     * @return array|mixed
     */
    public function getCompanies(\$user = false, \$id = \x27\x27)
    {
        \$q                = \$this->_em->getConnection()->createQueryBuilder();
        static \$companies = [];

        if (\$user) {
            \$user = \$this->currentUser;
        }

        \$key = (int) \$id;
        if (isset(\$companies[\$key])) {
            return \$companies[\$key];
        }

        \$q->select(\x27comp.*, cl.is_primary\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27comp\x27)
            ->leftJoin(\x27comp\x27, MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27, \x27cl.company_id = comp.id\x27);

        if (!empty(\$id)) {
            \$q->where(
                \$q->expr()->eq(\x27comp.id\x27, \$id)
            );
        }

        if (\$user) {
            \$q->andWhere(\x27comp.created_by = :user\x27);
            \$q->setParameter(\x27user\x27, \$user->getId());
        }

        \$q->orderBy(\x27comp.companyname\x27, \x27ASC\x27);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$companies[\$key] = \$results;

        return \$results;
    }

    /**
     * Get a count of leads that belong to the company.
     *
     * @return array
     */
    public function getLeadCount(\$companyIds)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(cl.lead_id) as thecount, cl.company_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27);

        \$returnArray = is_array(\$companyIds);

        if (!\$returnArray) {
            \$companyIds = [\$companyIds];
        }

        \$q->where(
            \$q->expr()->in(\x27cl.company_id\x27, \$companyIds)
        )
            ->groupBy(\x27cl.company_id\x27);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        \$return = [];
        foreach (\$result as \$r) {
            \$return[\$r[\x27company_id\x27]] = \$r[\x27thecount\x27];
        }

        // Ensure lists without leads have a value
        foreach (\$companyIds as \$l) {
            if (!isset(\$return[\$l])) {
                \$return[\$l] = 0;
            }
        }

        return (\$returnArray) ? \$return : \$return[\$companyIds[0]];
    }

    /**
     * Get a list of lists.
     *
     * @return array
     */
    public function identifyCompany(\$companyName, \$city = null, \$country = null, \$state = null)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        if (empty(\$companyName)) {
            return [];
        }
        \$q->select(\x27comp.id, comp.companyname, comp.companycity, comp.companycountry, comp.companystate\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27comp\x27);

        \$q->where(
            \$q->expr()->eq(\x27comp.companyname\x27, \x27:companyName\x27)
        )->setParameter(\x27companyName\x27, \$companyName);

        if (\$city) {
            \$q->andWhere(
                \$q->expr()->eq(\x27comp.companycity\x27, \x27:city\x27)
            )->setParameter(\x27city\x27, \$city);
        }
        if (\$country) {
            \$q->andWhere(
                \$q->expr()->eq(\x27comp.companycountry\x27, \x27:country\x27)
            )->setParameter(\x27country\x27, \$country);
        }
        if (\$state) {
            \$q->andWhere(
                \$q->expr()->eq(\x27comp.companystate\x27, \x27:state\x27)
            )->setParameter(\x27state\x27, \$state);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        return (\$results) ? \$results[0] : null;
    }

    public function getCompaniesForContacts(array \$contacts): array
    {
        if (!\$contacts) {
            return [];
        }

        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27c.*, l.lead_id, l.is_primary\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27c\x27)
            ->join(\x27c\x27, MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27l\x27, \x27l.company_id = c.id\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->in(\x27l.lead_id\x27, \$contacts)
                )
            )
            ->orderBy(\x27l.date_added, l.company_id\x27, \x27DESC\x27); // primary should be [0]

        \$companies = \$qb->executeQuery()->fetchAllAssociative();

        // Group companies per contact
        \$contactCompanies = [];
        foreach (\$companies as \$company) {
            if (!isset(\$contactCompanies[\$company[\x27lead_id\x27]])) {
                \$contactCompanies[\$company[\x27lead_id\x27]] = [];
            }

            \$contactCompanies[\$company[\x27lead_id\x27]][] = \$company;
        }

        return \$contactCompanies;
    }

    /**
     * Get companies grouped by column.
     *
     * @param \\Doctrine\\DBAL\\Query\\QueryBuilder \$query
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getCompaniesByGroup(\$query, \$column): array
    {
        \$query->select(\x27count(comp.id) as companies, \x27.\$column)
            ->addGroupBy(\$column)
            ->andWhere(
                \$query->expr()->and(
                    \$query->expr()->isNotNull(\$column),
                    \$query->expr()->neq(\$column, \$query->expr()->literal(\x27\x27))
                )
            );

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param int \$limit
     * @param int \$offset
     *
     * @return mixed
     */
    public function getMostCompanies(\$query, \$limit = 10, \$offset = 0)
    {
        \$query->setMaxResults(\$limit)
            ->setFirstResult(\$offset);

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * @param string \$valueColumn
     */
    public function getAjaxSimpleList(
        ?CompositeExpression \$expr = null,
        array \$parameters = [],
        \$labelColumn = null,
        \$valueColumn = \x27id\x27,
        int \$limit = 10,
        int \$start = 0,
    ): array {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$alias = \$prefix = \$this->getTableAlias();
        if (!empty(\$prefix)) {
            \$prefix .= \x27.\x27;
        }

        \$tableName = \$this->_em->getClassMetadata(\$this->getEntityName())->getTableName();

        \$class      = \x27\\\\\x27.\$this->getClassName();
        \$reflection = new \\ReflectionClass(new \$class());

        // Get the label column if necessary
        if (null == \$labelColumn) {
            if (\$reflection->hasMethod(\x27getTitle\x27)) {
                \$labelColumn = \x27title\x27;
            } else {
                \$labelColumn = \x27name\x27;
            }
        }

        \$labelExpression = \$prefix.\x27 companyname as label\x27;

        \$q->select(\$prefix.\$valueColumn.\x27 as value, \x27.\$labelExpression)
            ->from(\$tableName, \$alias)
            ->orderBy(\$prefix.\$labelColumn);

        if (null !== \$expr && \$expr->count()) {
            \$q->where(\$expr);
        }

        if (!empty(\$parameters)) {
            \$q->setParameters(\$parameters);
        }

        // Published only
        if (\$reflection->hasMethod(\x27getIsPublished\x27)) {
            \$q->andWhere(
                \$q->expr()->eq(\$prefix.\x27is_published\x27, \x27:true\x27)
            )
                ->setParameter(\x27true\x27, true, \x27boolean\x27);
        }

        if (\$limit > 0) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get list of company Ids by unique field data.
     *
     * @param iterable<mixed> \$uniqueFieldsWithData An array of columns & values to filter by
     * @param int|null        \$companyId            The current company id. Added to query to skip and find other companies
     * @param int|null        \$limit                Limit count of results to return
     *
     * @return array<array{id: string}>
     */
    public function getCompanyIdsByUniqueFields(\$uniqueFieldsWithData, ?int \$companyId = null, ?int \$limit = null): array
    {
        return \$this->getCompanyFieldsByUniqueFields(\$uniqueFieldsWithData, \x27c.id\x27, \$companyId, \$limit);
    }

    /**
     * Get list of company Ids by unique field data.
     *
     * @param iterable<mixed> \$uniqueFieldsWithData An array of columns & values to filter by
     * @param int|null        \$companyId            The current company id. Added to query to skip and find other companies
     * @param int|null        \$limit                Limit count of results to return
     *
     * @return array<array{id: string}>
     */
    public function getCompanyFieldsByUniqueFields(\$uniqueFieldsWithData, string \$select, ?int \$companyId = null, ?int \$limit = null): array
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\$select)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27c\x27);

        // loop through the fields and
        foreach (\$uniqueFieldsWithData as \$col => \$val) {
            \$q->{\$this->getUniqueIdentifiersWherePart()}(\"c.\$col = :\".\$col)
                ->setParameter(\$col, \$val);
        }

        // if we have a company ID lets use it
        if (\$companyId > 0) {
            // make sure that it\x27s not the id we already have
            \$q->andWhere(\x27c.id != :companyId\x27)
                ->setParameter(\x27companyId\x27, \$companyId);
        }

        if (\$limit > 0) {
            \$q->setMaxResults(\$limit);
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return Company[]
     */
    public function getCompaniesByUniqueFields(array \$uniqueFieldsWithData, ?int \$companyId = null, ?int \$limit = null): array
    {
        \$results = \$this->getCompanyFieldsByUniqueFields(\$uniqueFieldsWithData, \x27c.*\x27, \$companyId, \$limit);

        // Collect the IDs
        \$companies = [];
        foreach (\$results as \$r) {
            \$companies[(int) \$r[\x27id\x27]] = \$r;
        }

        \$q = \$this->getEntityManager()->createQueryBuilder()
            ->select(\x27c\x27)
            ->from(Company::class, \x27c\x27);

        \$q->where(
            \$q->expr()->in(\x27c.id\x27, \x27:ids\x27)
        )
            ->setParameter(\x27ids\x27, array_keys(\$companies))
            ->orderBy(\x27c.dateAdded\x27, Order::Descending->value)
            ->addOrderBy(\x27c.id\x27, Order::Descending->value);

        \$entities = \$q->getQuery()
            ->getResult();

        /** @var Company \$company */
        foreach (\$entities as \$company) {
            \$company->setFields(
                \$this->formatFieldValues(\$companies[\$company->getId()], true, \x27company\x27)
            );
        }

        return \$entities;
    }

    /**
     * @return array<string[]>
     */
    public function getCompanyLookupData(string \$filterVal): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27id, companyname, companycity, companystate\x27)
            ->from(MAUTIC_TABLE_PREFIX.Company::TABLE_NAME)
            ->where(\$q->expr()->eq(\x27is_published\x27, true))
            ->andWhere(\$q->expr()->like(\x27companyname\x27, \x27:filterVar\x27))
            ->setParameter(\x27filterVar\x27, \x27%\x27.\$filterVal.\x27%\x27)
            ->orderBy(\x27companyname\x27)
            ->setMaxResults(50);

        return \$q->executeQuery()->fetchAllAssociative();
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
        return "@bundles/LeadBundle/Entity/CompanyRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/CompanyRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/CompanyRepository.php");
    }
}
