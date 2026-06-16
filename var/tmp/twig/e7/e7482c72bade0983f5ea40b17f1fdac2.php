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

/* @bundles/LeadBundle/Segment/Query/QueryBuilder.php */
class __TwigTemplate_3866e71247ff74f0097a30a3bdd9fd0e extends Template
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

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\DBAL\\Query\\QueryBuilder as BaseQueryBuilder;
use Mautic\\LeadBundle\\Segment\\Query\\Expression\\ExpressionBuilder;

class QueryBuilder extends BaseQueryBuilder
{
    private ?ExpressionBuilder \$_expr = null;

    /**
     * Unprocessed logic for segment processing.
     */
    private array \$logicStack = [];

    public function __construct(
        private Connection \$connection,
    ) {
        parent::__construct(\$connection);
    }

    /**
     * @return ExpressionBuilder
     */
    public function expr()
    {
        if (!is_null(\$this->_expr)) {
            return \$this->_expr;
        }

        \$this->_expr = new ExpressionBuilder(\$this->connection);

        return \$this->_expr;
    }

    public function setParameter(\$key, \$value, \$type = null)
    {
        if (str_starts_with(\$key, \x27:\x27)) {
            // For consistency sake, remove the :
            \$key = substr(\$key, 1);
            @\\trigger_error(\x27Using query key with \":\" is deprecated. Use key without \":\" instead.\x27, \\E_USER_DEPRECATED);
        }

        if (is_bool(\$value)) {
            \$value = (int) \$value;
        }

        return parent::setParameter(\$key, \$value, \$type);
    }

    /**
     * @param string \$queryPartName
     * @param mixed  \$value
     *
     * @return \$this
     */
    public function setQueryPart(\$queryPartName, \$value)
    {
        \$this->resetQueryPart(\$queryPartName);
        \$this->add(\$queryPartName, \$value);

        return \$this;
    }

    public function getSQL()
    {
        \$sql   = &\$this->parentProperty(\x27sql\x27);
        \$state = &\$this->parentProperty(\x27state\x27);

        if (null !== \$sql && 1 /* self::STATE_CLEAN */ === \$state) {
            return \$sql;
        }

        \$sql = match (\$this->getType()) { /** @phpstan-ignore-line this method is deprecated. We\x27ll have to find a way how to refactor this method. */
            3 /* self::INSERT */ => \$this->parentMethod(\x27getSQLForInsert\x27),
            1 /* self::DELETE */ => \$this->parentMethod(\x27getSQLForDelete\x27),
            2 /* self::UPDATE */ => \$this->parentMethod(\x27getSQLForUpdate\x27),
            default              => \$this->getSQLForSelect(),
        };

        \$state = 1 /* self::STATE_CLEAN */;

        return \$sql;
    }

    private function getSQLForSelect(): string
    {
        \$sqlParts = \$this->getQueryParts();

        \$query = \x27SELECT \x27.(\$sqlParts[\x27distinct\x27] ? \x27DISTINCT \x27 : \x27\x27).
            implode(\x27, \x27, \$sqlParts[\x27select\x27]);

        \$query .= (\$sqlParts[\x27from\x27] ? \x27 FROM \x27.implode(\x27, \x27, \$this->getFromClauses()) : \x27\x27)
            .(null !== \$sqlParts[\x27where\x27] ? \x27 WHERE \x27.(\$sqlParts[\x27where\x27]) : \x27\x27)
            .(\$sqlParts[\x27groupBy\x27] ? \x27 GROUP BY \x27.implode(\x27, \x27, \$sqlParts[\x27groupBy\x27]) : \x27\x27)
            .(null !== \$sqlParts[\x27having\x27] ? \x27 HAVING \x27.(\$sqlParts[\x27having\x27]) : \x27\x27)
            .(\$sqlParts[\x27orderBy\x27] ? \x27 ORDER BY \x27.implode(\x27, \x27, \$sqlParts[\x27orderBy\x27]) : \x27\x27);

        if (\$this->parentMethod(\x27isLimitQuery\x27)) {
            return \$this->connection->getDatabasePlatform()->modifyLimitQuery(
                \$query,
                \$this->getMaxResults(),
                \$this->getFirstResult()
            );
        }

        return \$query;
    }

    /**
     * @return string[]
     */
    private function getFromClauses(): array
    {
        \$fromClauses  = [];
        \$knownAliases = [];

        // Loop through all FROM clauses
        foreach (\$this->getQueryParts()[\x27from\x27] as \$from) {
            if (null === \$from[\x27alias\x27]) {
                \$tableSql       = \$from[\x27table\x27];
                \$tableReference = \$from[\x27table\x27];
            } else {
                \$tableSql       = \$from[\x27table\x27].\x27 \x27.\$from[\x27alias\x27];
                \$tableReference = \$from[\x27alias\x27];
            }

            if (isset(\$from[\x27hint\x27])) {
                \$tableSql .= \x27 \x27.\$from[\x27hint\x27];
            }

            \$knownAliases[\$tableReference] = true;

            \$fromClauses[\$tableReference] = \$tableSql.\\Closure::bind(
                fn (\$tableReference, &\$knownAliases) => \$this->{\x27getSQLForJoins\x27}(\$tableReference, \$knownAliases),
                \$this,
                parent::class
            )(\$tableReference, \$knownAliases);
        }

        \$this->parentMethod(\x27verifyAllAliasesAreKnown\x27, \$knownAliases);

        return \$fromClauses;
    }

    /**
     * @param string \$alias
     *
     * @return string|false
     */
    public function getJoinCondition(\$alias)
    {
        \$parts = \$this->getQueryParts();
        foreach (\$parts[\x27join\x27][\x27l\x27] as \$joinedTable) {
            if (\$joinedTable[\x27joinAlias\x27] == \$alias) {
                return \$joinedTable[\x27joinCondition\x27];
            }
        }

        return false;
    }

    /**
     * Add AND condition to existing table alias.
     *
     * @return \$this
     *
     * @throws QueryException
     */
    public function addJoinCondition(\$alias, \$expr)
    {
        \$result = \$parts = \$this->getQueryPart(\x27join\x27);

        foreach (\$parts as \$tbl => \$joins) {
            foreach (\$joins as \$key => \$join) {
                if (\$join[\x27joinAlias\x27] == \$alias) {
                    \$result[\$tbl][\$key][\x27joinCondition\x27] = \$join[\x27joinCondition\x27].\x27 and (\x27.\$expr.\x27)\x27;
                    \$inserted                            = true;
                }
            }
        }

        if (!isset(\$inserted)) {
            throw new QueryException(\x27Inserting condition to nonexistent join \x27.\$alias);
        }

        \$this->setQueryPart(\x27join\x27, \$result);

        return \$this;
    }

    /**
     * @return \$this
     */
    public function replaceJoinCondition(\$alias, \$expr)
    {
        \$parts = \$this->getQueryPart(\x27join\x27);
        foreach (\$parts[\x27l\x27] as \$key => \$part) {
            if (\$part[\x27joinAlias\x27] == \$alias) {
                \$parts[\x27l\x27][\$key][\x27joinCondition\x27] = \$expr;
            }
        }

        \$this->setQueryPart(\x27join\x27, \$parts);

        return \$this;
    }

    /**
     * @return QueryBuilder
     */
    public function setParametersPairs(\$parameters, \$filterParameters)
    {
        if (!is_array(\$parameters)) {
            return \$this->setParameter(\$parameters, \$filterParameters);
        }

        foreach (\$parameters as \$parameter) {
            \$parameterValue = array_shift(\$filterParameters);
            \$this->setParameter(\$parameter, \$parameterValue);
        }

        return \$this;
    }

    /**
     * @return array|bool|string
     */
    public function getTableAlias(string \$table, \$joinType = null)
    {
        if (is_null(\$joinType)) {
            \$tables = \$this->getTableAliases();

            return \$tables[\$table] ?? false;
        }

        \$tableJoins = \$this->getTableJoins(\$table);

        foreach (\$tableJoins as \$tableJoin) {
            if (\$tableJoin[\x27joinType\x27] == \$joinType) {
                return \$tableJoin[\x27joinAlias\x27];
            }
        }

        return false;
    }

    /**
     * @return mixed[]
     */
    public function getTableJoins(string \$tableName): array
    {
        \$found = [];
        foreach (\$this->getQueryParts()[\x27join\x27] as \$join) {
            foreach (\$join as \$joinPart) {
                if (\$tableName == \$joinPart[\x27joinTable\x27]) {
                    \$found[] = \$joinPart;
                }
            }
        }

        return count(\$found) ? \$found : [];
    }

    /**
     * Functions returns either the \x27lead.id\x27 or the primary key from right joined table.
     *
     * @return string
     */
    public function guessPrimaryLeadContactIdColumn()
    {
        \$parts     = \$this->getQueryParts();
        \$leadTable = \$parts[\x27from\x27][0][\x27alias\x27];

        if (\x27orp\x27 === \$leadTable) {
            return \x27orp.lead_id\x27;
        }

        if (!isset(\$parts[\x27join\x27][\$leadTable])) {
            return \$leadTable.\x27.id\x27;
        }

        \$joins     = \$parts[\x27join\x27][\$leadTable];

        foreach (\$joins as \$join) {
            if (\x27right\x27 == \$join[\x27joinType\x27]) {
                \$matches = null;
                if (preg_match(\x27/\x27.\$leadTable.\x27\\.id \\= ([^\\ ]+)/i\x27, \$join[\x27joinCondition\x27], \$matches)) {
                    return \$matches[1];
                }
            }
        }

        return \$leadTable.\x27.id\x27;
    }

    /**
     * Return aliases of all currently registered tables.
     *
     * @return array
     */
    public function getTableAliases()
    {
        \$queryParts = \$this->getQueryParts();
        \$tables     = array_reduce(\$queryParts[\x27from\x27], function (\$result, \$item) {
            \$result[\$item[\x27table\x27]] = \$item[\x27alias\x27];

            return \$result;
        }, []);

        foreach (\$queryParts[\x27join\x27] as \$join) {
            foreach (\$join as \$joinPart) {
                \$tables[\$joinPart[\x27joinTable\x27]] = \$joinPart[\x27joinAlias\x27];
            }
        }

        return \$tables;
    }

    /**
     * @param string \$table
     */
    public function isJoinTable(\$table): bool
    {
        \$queryParts = \$this->getQueryParts();

        foreach (\$queryParts[\x27join\x27] as \$join) {
            foreach (\$join as \$joinPart) {
                if (\$joinPart[\x27joinTable\x27] == \$table) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @return mixed|string
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function getDebugOutput()
    {
        \$params = \$this->getParameters();
        \$sql    = \$this->getSQL();
        foreach (\$params as \$key=>\$val) {
            if (!is_int(\$val) && !is_float(\$val) && !is_array(\$val)) {
                \$val = \"\x27\$val\x27\";
            } elseif (is_array(\$val)) {
                if (ArrayParameterType::STRING === \$this->getParameterType(\$key)) {
                    \$val = array_map(static fn (\$value) => \"\x27\$value\x27\", \$val);
                }
                \$val = implode(\x27, \x27, \$val);
            }
            \$sql = str_replace(\":{\$key}\", \$val, \$sql);
        }

        return \$sql;
    }

    public function hasLogicStack(): bool
    {
        return count(\$this->logicStack) > 0;
    }

    /**
     * @return array
     */
    public function getLogicStack()
    {
        return \$this->logicStack;
    }

    public function popLogicStack(): array
    {
        \$stack            = \$this->logicStack;
        \$this->logicStack = [];

        return \$stack;
    }

    /**
     * @return \$this
     */
    private function addLogicStack(\$expression)
    {
        \$this->logicStack[] = \$expression;

        return \$this;
    }

    /**
     * This function assembles correct logic for segment processing, this is to replace andWhere and orWhere (virtualy
     *  as they need to be kept). You may not use andWhere in filters!!!
     */
    public function addLogic(\$expression, \$glue): void
    {
        // little setup
        \$glue = strtolower(\$glue);

        //  Different handling
        if (\x27or\x27 == \$glue) {
            //  Is this the first condition in query builder?
            if (!is_null(\$this->getQueryPart(\x27where\x27))) {
                // Are the any queued conditions?
                if (\$this->hasLogicStack()) {
                    // We need to apply current stack to the query builder
                    \$this->applyStackLogic();
                }
                // We queue current expression to stack
                \$this->addLogicStack(\$expression);
            } else {
                \$this->andWhere(\$expression);
            }
        } else {
            //  Glue is AND
            if (\$this->hasLogicStack()) {
                \$this->addLogicStack(\$expression);
            } else {
                \$this->andWhere(\$expression);
            }
        }
    }

    /**
     * Apply content of stack.
     *
     * @return \$this
     */
    public function applyStackLogic()
    {
        if (\$this->hasLogicStack()) {
            \$stackGroupExpression = new CompositeExpression(CompositeExpression::TYPE_AND, \$this->popLogicStack());
            \$this->orWhere(\$stackGroupExpression);
        }

        return \$this;
    }

    public function createQueryBuilder(?Connection \$connection = null): QueryBuilder
    {
        return new self(\$connection ?: \$this->connection);
    }

    /**
     * @return mixed
     *
     * @noinspection PhpPassByRefInspection
     */
    private function &parentProperty(string \$property)
    {
        return \\Closure::bind(fn &() => \$this->\$property, \$this, parent::class)();
    }

    /**
     * @param mixed ...\$arguments
     *
     * @return mixed
     */
    private function parentMethod(string \$method, ...\$arguments)
    {
        return \\Closure::bind(fn () => \$this->\$method(...\$arguments), \$this, parent::class)();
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
        return "@bundles/LeadBundle/Segment/Query/QueryBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/QueryBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/QueryBuilder.php");
    }
}
