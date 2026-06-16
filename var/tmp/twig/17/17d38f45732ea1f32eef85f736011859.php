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

/* @bundles/LeadBundle/Entity/LeadFieldRepository.php */
class __TwigTemplate_aeb782ed85b8334359a1221758c4441e extends Template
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
use Doctrine\\DBAL\\ParameterType;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\InputHelper;

/**
 * @extends CommonRepository<LeadField>
 */
class LeadFieldRepository extends CommonRepository
{
    /**
     * @var array<int|string, array<string,mixed>>|null
     */
    private ?array \$fields = null;

    /**
     * Retrieves array of aliases used to ensure unique alias for new fields.
     *
     * @param int    \$exludingId
     * @param bool   \$publishedOnly
     * @param bool   \$includeEntityFields
     * @param string \$object              name of object using the custom fields
     */
    public function getAliases(\$exludingId, \$publishedOnly = false, \$includeEntityFields = true, \$object = \x27lead\x27): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27l.alias\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_fields\x27, \x27l\x27);

        if (!empty(\$exludingId)) {
            \$q->where(\x27l.id != :id\x27)
                ->setParameter(\x27id\x27, \$exludingId);
        }

        if (\$publishedOnly) {
            \$q->andWhere(
                \$q->expr()->eq(\x27is_published\x27, \x27:true\x27)
            )
                ->setParameter(\x27true\x27, true, \x27boolean\x27);
        }

        if (\$object) {
            \$q->andWhere(
                \$q->expr()->eq(\x27l.object\x27, \x27:object\x27)
            )->setParameter(\x27object\x27, \$object);
        }

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$aliases = [];
        foreach (\$results as \$item) {
            \$aliases[] = \$item[\x27alias\x27];
        }

        if (\$includeEntityFields) {
            // add lead main column names to prevent attempt to create a field with the same name
            \$leadRepo = \$this->_em->getRepository(Lead::class)->getBaseColumns(Lead::class, true);
            \$aliases  = array_merge(\$aliases, \$leadRepo);
        }

        return \$aliases;
    }

    /**
     * @return array<int|string, array<string, mixed>>
     */
    public function getFields(): array
    {
        if (!isset(\$this->fields)) {
            \$fq = \$this->getEntityManager()->getConnection()->createQueryBuilder();
            \$fq->select(\x27f.id, f.label, f.alias, f.type, f.field_group as \"group\", f.object, f.is_fixed, f.properties, f.default_value\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27lead_fields\x27, \x27f\x27)
                ->where(\x27f.is_published = :published\x27)
                ->setParameter(\x27published\x27, true, \x27boolean\x27)
                ->addOrderBy(\x27f.field_order\x27, \x27asc\x27);
            \$results = \$fq->executeQuery()->fetchAllAssociative();

            \$this->fields = array_column(\$results, null, \x27alias\x27);
        }

        return \$this->fields;
    }

    /**
     * @return LeadField[]
     */
    public function getFieldsForObject(string \$object): array
    {
        \$queryBuilder = \$this->_em->createQueryBuilder();
        \$queryBuilder->select(\$this->getTableAlias());
        \$queryBuilder->from(\$this->getEntityName(), \$this->getTableAlias(), \"{\$this->getTableAlias()}.id\");
        \$queryBuilder->where(\"{\$this->getTableAlias()}.object = :object\");
        \$queryBuilder->andWhere(\"{\$this->getTableAlias()}.isPublished = 1\");
        \$queryBuilder->orderBy(\"{\$this->getTableAlias()}.label\");
        \$queryBuilder->setParameter(\x27object\x27, \$object);

        return \$queryBuilder->getQuery()->execute();
    }

    /**
     * Retrieves the aliases of searchable fields that are indexed and published.
     *
     * @return string[]
     */
    public function getSearchableFieldAliases(?string \$object = null): array
    {
        \$fq = \$this->createQueryBuilder(\$this->getTableAlias());
        \$fq->select(\$this->getTableAlias().\x27.alias\x27)
            ->andWhere(\$fq->expr()->eq(\$this->getTableAlias().\x27.isIndex\x27, true))
            ->andWhere(\$fq->expr()->eq(\$this->getTableAlias().\x27.isPublished\x27, true));

        if (!empty(\$object)) {
            \$fq->andWhere(\$fq->expr()->eq(\$this->getTableAlias().\x27.object\x27, \x27:object\x27))
                ->setParameter(\x27object\x27, \$object, ParameterType::STRING);
        }

        \$results = \$fq->getQuery()->getResult();

        return array_column(\$results, \x27alias\x27);
    }

    public function getTableAlias(): string
    {
        return \x27f\x27;
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     * @param object                                                       \$filter
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            [
                \x27f.label\x27,
                \x27f.alias\x27,
            ]
        );
    }

    /**
     * @return string[][]
     */
    protected function getDefaultOrder(): array
    {
        return [
            [\x27f.order\x27, \x27ASC\x27],
        ];
    }

    /**
     * Get field aliases for lead table columns.
     *
     * @param string \$object name of object using the custom fields
     */
    public function getFieldAliases(\$object = \x27lead\x27): array
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder();

        return \$qb->select(\x27f.alias, f.is_unique_identifer as is_unique, f.type, f.object\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27lead_fields\x27, \x27f\x27)
                ->where(\$qb->expr()->eq(\x27object\x27, \x27:object\x27))
                ->setParameter(\x27object\x27, \$object)
                ->orderBy(\x27f.field_order\x27, \x27ASC\x27)
                ->executeQuery()
                ->fetchAllAssociative();
    }

    /**
     * @return ArrayCollection<int,LeadField>
     */
    public function getListablePublishedFields(): ArrayCollection
    {
        \$queryBuilder = \$this->_em->createQueryBuilder();
        \$queryBuilder->select(\$this->getTableAlias());
        \$queryBuilder->from(\$this->getEntityName(), \$this->getTableAlias(), \"{\$this->getTableAlias()}.id\");
        \$queryBuilder->where(\"{\$this->getTableAlias()}.isListable = 1\");
        \$queryBuilder->andWhere(\"{\$this->getTableAlias()}.isPublished = 1\");
        \$queryBuilder->orderBy(\"{\$this->getTableAlias()}.object\");

        return new ArrayCollection(\$queryBuilder->getQuery()->execute());
    }

    /**
     * Add company left join.
     *
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    private function addCompanyLeftJoin(\$q): void
    {
        \$q->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27companies_lead\x27, \x27l.id = companies_lead.lead_id\x27);
        \$q->leftJoin(\x27companies_lead\x27, MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27company\x27, \x27companies_lead.company_id = company.id\x27);
    }

    /**
     * Return property by field alias and join tables.
     *
     * @param string                                                       \$field
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    public function getPropertyByField(\$field, \$q): string
    {
        \$columnAlias = \x27l.\x27;
        // Join company tables If we\x27re trying search by company fields
        if (in_array(\$field, array_column(\$this->getFieldAliases(\x27company\x27), \x27alias\x27))) {
            \$this->addCompanyLeftJoin(\$q);
            \$columnAlias = \x27company.\x27;
        } elseif (in_array(\$field, [\x27utm_campaign\x27, \x27utm_content\x27, \x27utm_medium\x27, \x27utm_source\x27, \x27utm_term\x27])) {
            \$q->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_utmtags\x27, \x27u\x27, \x27l.id = u.lead_id\x27);
            \$columnAlias = \x27u.\x27;
        }

        return \$columnAlias.\$field;
    }

    /**
     * Compare a form result value with defined value for defined lead.
     *
     * @param int    \$lead         ID
     * @param string \$field        alias
     * @param mixed  \$value        to compare with
     * @param string \$operatorExpr for WHERE clause
     *
     * @return bool
     */
    public function compareValue(\$lead, \$field, \$value, \$operatorExpr, ?string \$fieldType = null)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27);

        if (\x27tags\x27 === \$field) {
            // Special reserved tags field
            \$q->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_tags_xref\x27, \x27x\x27, \x27l.id = x.lead_id\x27)
                ->join(\x27x\x27, MAUTIC_TABLE_PREFIX.\x27lead_tags\x27, \x27t\x27, \x27x.tag_id = t.id\x27)
                ->where(
                    \$q->expr()->and(
                        \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27),
                        \$q->expr()->eq(\x27t.tag\x27, \x27:value\x27)
                    )
                )
                ->setParameter(\x27lead\x27, (int) \$lead)
                ->setParameter(\x27value\x27, \$value);

            \$result = \$q->executeQuery()->fetchAssociative();

            if ((\x27eq\x27 === \$operatorExpr) || (\x27like\x27 === \$operatorExpr)) {
                return !empty(\$result[\x27id\x27]);
            } elseif ((\x27neq\x27 === \$operatorExpr) || (\x27notLike\x27 === \$operatorExpr)) {
                return empty(\$result[\x27id\x27]);
            }

            return false;
        }
        \$property = \$this->getPropertyByField(\$field, \$q);
        if (\x27empty\x27 === \$operatorExpr || \x27notEmpty\x27 === \$operatorExpr) {
            \$doesSupportEmptyValue            = !in_array(\$fieldType, [\x27date\x27, \x27datetime\x27], true);
            \$compositeExpression              = (\x27empty\x27 === \$operatorExpr) ?
                \$q->expr()->or(
                    \$q->expr()->isNull(\$property),
                    \$doesSupportEmptyValue ? \$q->expr()->eq(\$property, \$q->expr()->literal(\x27\x27)) : null
                )
                :
                \$q->expr()->and(
                    \$q->expr()->isNotNull(\$property),
                    \$doesSupportEmptyValue ? \$q->expr()->neq(\$property, \$q->expr()->literal(\x27\x27)) : null
                );
            \$q->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27),
                    \$compositeExpression
                )
            )
              ->setParameter(\x27lead\x27, (int) \$lead);
        } elseif (\x27regexp\x27 === \$operatorExpr || \x27notRegexp\x27 === \$operatorExpr) {
            if (\x27regexp\x27 === \$operatorExpr) {
                \$where = \$property.\x27 REGEXP  :value\x27;
            } else {
                \$where = \$property.\x27 NOT REGEXP  :value\x27;
            }

            \$q->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27),
                    \$q->expr()->and(\$where)
                )
            )
              ->setParameter(\x27lead\x27, (int) \$lead)
              ->setParameter(\x27value\x27, \$value);
        } elseif (\x27in\x27 === \$operatorExpr || \x27notIn\x27 === \$operatorExpr) {
            \$values   = (!is_array(\$value)) ? [\$value] : \$value;
            \$operator = str_starts_with(\$operatorExpr, \x27not\x27) ? \x27NOT REGEXP\x27 : \x27REGEXP\x27;
            \$expr     = \$q->expr()->and(
                \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27)
            );

            \$innerExpr  = [];
            \$paramCount = 0;
            foreach (\$values as \$v) {
                // Don\x27t use InputHelper::clean() to avoid converting special characters to HTML entities
                \$paramName   = \x27value\x27.\$paramCount++;
                \$v           = trim((string) \$v, \"\x27\");
                \$innerExpr[] = \$property.\" \$operator :\".\$paramName;
                \$q->setParameter(\$paramName, \"\\\\|?\$v\\\\|?\");
            }

            if (str_starts_with(\$operatorExpr, \x27not\x27)) {
                \$expr = \$expr->with(\$q->expr()->or(
                    \$q->expr()->isNull(\$property),
                    \$q->expr()->and(...\$innerExpr)
                ));
            } else {
                \$expr = \$expr->with(\$q->expr()->or(...\$innerExpr));
            }

            \$q->where(\$expr)
                ->setParameter(\x27lead\x27, (int) \$lead);
        } else {
            \$expr = \$q->expr()->and(
                \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27)
            );

            if (\x27neq\x27 === \$operatorExpr) {
                // include null
                \$expr = \$expr->with(
                    \$q->expr()->or(
                        \$q->expr()->\$operatorExpr(\$property, \x27:value\x27),
                        \$q->expr()->isNull(\$property)
                    )
                );
            } else {
                switch (\$operatorExpr) {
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

                \$expr = \$expr->with(
                    \$q->expr()->\$operatorExpr(\$property, \x27:value\x27)
                );
            }

            \$q->where(\$expr)
              ->setParameter(\x27lead\x27, (int) \$lead)
              ->setParameter(\x27value\x27, \$value);
        }
        if (str_starts_with(\$property, \x27u.\x27)) {
            // Match only against the latest UTM properties.
            \$q->orderBy(\x27u.date_added\x27, \x27DESC\x27);
            \$q->setMaxResults(1);
        }
        \$result = \$q->executeQuery()->fetchAssociative();

        return !empty(\$result[\x27id\x27]);
    }

    /**
     * Compare a form result value with empty value for defined lead.
     */
    public function compareEmptyDateValue(int \$lead, string \$field, string \$operatorExpr): bool
    {
        \$q        = \$this->_em->getConnection()->createQueryBuilder();
        \$property = \$this->getPropertyByField(\$field, \$q);
        \$q->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27),
                    (\x27empty\x27 === \$operatorExpr) ?
                        \$q->expr()->isNull(\$property)
                        :
                        \$q->expr()->isNotNull(\$property)
                )
            )
            ->setParameter(\x27lead\x27, \$lead, \\PDO::PARAM_INT);
        \$result = \$q->executeQuery()->fetchAssociative();

        return !empty(\$result[\x27id\x27]);
    }

    /**
     * Compare a form result value with defined date value for defined lead.
     *
     * @param int    \$lead  ID
     * @param int    \$field alias
     * @param string \$value to compare with
     */
    public function compareDateValue(\$lead, \$field, \$value): bool
    {
        \$q        = \$this->_em->getConnection()->createQueryBuilder();
        \$property = \$this->getPropertyByField(\$field, \$q);
        \$q->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27),
                    \$q->expr()->eq(\$property, \x27:value\x27)
                )
            )
            ->setParameter(\x27lead\x27, (int) \$lead)
            ->setParameter(\x27value\x27, \$value);

        \$result = \$q->executeQuery()->fetchAssociative();

        return !empty(\$result[\x27id\x27]);
    }

    /**
     * Compare a form result value with defined date value ( only day and month compare for
     * events such as anniversary) for defined lead.
     *
     * @param int    \$lead  ID
     * @param int    \$field alias
     * @param object \$value Date object to compare with
     */
    public function compareDateMonthValue(\$lead, \$field, \$value): bool
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27l.id\x27, \x27:lead\x27),
                    \$q->expr()->eq(\"MONTH(l. \$field)\", \x27:month\x27),
                    \$q->expr()->eq(\"DAY(l. \$field)\", \x27:day\x27)
                )
            )
            ->setParameter(\x27lead\x27, (int) \$lead)
            ->setParameter(\x27month\x27, \$value->format(\x27m\x27))
            ->setParameter(\x27day\x27, \$value->format(\x27d\x27));

        \$result = \$q->executeQuery()->fetchAssociative();

        return !empty(\$result[\x27id\x27]);
    }

    public function getFieldThatIsMissingColumn(): ?LeadField
    {
        \$qb = \$this->createQueryBuilder(\$this->getTableAlias());
        \$qb->where(\$qb->expr()->eq(\"{\$this->getTableAlias()}.columnIsNotCreated\", 1));
        \$qb->orderBy(\"{\$this->getTableAlias()}.dateAdded\", Order::Ascending->value);
        \$qb->setMaxResults(1);

        return \$qb->getQuery()->getOneOrNullResult();
    }

    /**
     * @return LeadField[]
     */
    public function getFieldsByType(\$type)
    {
        return \$this->findBy([\x27type\x27 => \$type]);
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
            \x27mautic.core.searchcommand.ismine\x27,
            \x27mautic.lead.field.searchcommand.isindexed\x27,
            \x27mautic.lead.field.searchcommand.isunique\x27,
            \x27mautic.lead.field.searchcommand.type\x27,
            \x27mautic.lead.field.searchcommand.group\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    /**
     * @return mixed[]
     */
    public function getFieldSchemaData(string \$object): array
    {
        return \$this->_em->createQueryBuilder()
            ->select(\x27f.alias, f.label, f.type, f.isUniqueIdentifer, f.charLengthLimit\x27)
            ->from(\$this->getEntityName(), \x27f\x27, \x27f.alias\x27)
            ->where(\x27f.object = :object\x27)
            ->setParameter(\x27object\x27, \$object)
            ->getQuery()
            ->execute();
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     * @param \\StdClass                                                    \$filter
     *
     * @return mixed[]
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        [\$expr, \$parameters] = \$this->addStandardSearchCommandWhereClause(\$q, \$filter);
        if (\$expr) {
            return [\$expr, \$parameters];
        }

        \$command         = \$filter->command;
        \$unique          = \$this->generateRandomParameterName();
        \$returnParameter = false; // returning a parameter that is not used will lead to a Doctrine error
        \$prefix          = \$this->getTableAlias();

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.lead.field.searchcommand.isindexed\x27):
                \$expr            = \$q->expr()->eq(\$prefix.\x27.isIndex\x27, \":\$unique\");
                \$forceParameters = [\$unique => true];
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.field.searchcommand.isunique\x27):
                \$expr            = \$q->expr()->eq(\$prefix.\x27.isUniqueIdentifer\x27, \":\$unique\");
                \$forceParameters = [\$unique => true];
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.field.searchcommand.type\x27):
                \$forceParameters = [
                    \$unique     => \$filter->string,
                ];
                \$expr            = \$q->expr()->like(\$prefix.\x27.type\x27, \":\$unique\");
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.lead.field.searchcommand.group\x27):
                \$forceParameters = [
                    \$unique     => \$filter->string,
                ];
                \$expr            = \$q->expr()->like(\$prefix.\x27.group\x27, \":\$unique\");
                \$returnParameter = true;
                break;
        }

        if (\$expr && \$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        if (!empty(\$forceParameters)) {
            \$parameters = \$forceParameters;
        } elseif (\$returnParameter) {
            \$string     = (\$filter->strict) ? \$filter->string : \"%{\$filter->string}%\";
            \$parameters = [\"\$unique\" => \$string];
        }

        return [\$expr, \$parameters];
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
        return "@bundles/LeadBundle/Entity/LeadFieldRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadFieldRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadFieldRepository.php");
    }
}
