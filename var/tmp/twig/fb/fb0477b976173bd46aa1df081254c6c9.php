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

/* @bundles/CoreBundle/Doctrine/Helper/ColumnSchemaHelper.php */
class __TwigTemplate_0e525978f11afd2697278dfbb0daca3f extends Template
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

namespace Mautic\\CoreBundle\\Doctrine\\Helper;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Schema\\Comparator;
use Doctrine\\DBAL\\Schema\\Table;
use Mautic\\CoreBundle\\Exception\\SchemaException;
use Mautic\\LeadBundle\\Entity\\LeadField;

/**
 * Used to manipulate the schema of an existing table.
 */
class ColumnSchemaHelper
{
    /**
     * @var \\Doctrine\\DBAL\\Schema\\AbstractSchemaManager<\\Doctrine\\DBAL\\Platforms\\AbstractMySQLPlatform>
     */
    protected \\Doctrine\\DBAL\\Schema\\AbstractSchemaManager \$sm;

    /**
     * @var string
     */
    protected \$tableName;

    /**
     * @var Table
     */
    protected \$fromTable;

    /**
     * @var Table
     */
    protected \$toTable;

    private \$columns;

    /**
     * @param string \$prefix
     */
    public function __construct(
        protected Connection \$db,
        protected \$prefix,
    ) {
        \$this->sm = \$db->createSchemaManager();
    }

    /**
     * Set the table to be manipulated.
     *
     * @param bool \$addPrefix
     *
     * @return \$this
     *
     * @throws SchemaException
     */
    public function setName(\$table, \$addPrefix = true)
    {
        \$this->tableName = (\$addPrefix) ? \$this->prefix.\$table : \$table;

        // make sure the table exists
        \$this->checkTableExists(\$this->tableName, true);

        // use the to schema to get table details so that changes will be calculated
        \$this->fromTable = \$this->sm->introspectTable(\$this->tableName);
        \$this->toTable   = clone \$this->fromTable;

        return \$this;
    }

    /**
     * Get the SchemaManager.
     *
     * @return \\Doctrine\\DBAL\\Schema\\AbstractSchemaManager<\\Doctrine\\DBAL\\Platforms\\AbstractMySQLPlatform>
     */
    public function getSchemaManager()
    {
        return \$this->sm;
    }

    /**
     * Get table details.
     *
     * @return Table
     */
    public function getTable()
    {
        return \$this->toTable;
    }

    /**
     * Get array of Doctrine\\DBAL\\Schema\\Column instances for the table.
     *
     * @return array
     */
    public function getColumns()
    {
        if (empty(\$this->columns)) {
            \$this->columns = \$this->toTable->getColumns();
        }

        return \$this->columns;
    }

    /**
     * Add an array of columns to the table.
     *
     * @throws SchemaException
     */
    public function addColumns(array \$columns): void
    {
        // ensure none of the columns exist before manipulating the schema
        foreach (\$columns as \$column) {
            if (empty(\$column[\x27name\x27])) {
                throw new SchemaException(\x27Column is missing required name key.\x27);
            }

            \$this->checkColumnExists(\$column[\x27name\x27], true);
        }

        // now add the columns
        foreach (\$columns as \$column) {
            \$this->addColumn(\$column, false);
        }
    }

    /**
     * Add a column to the table.
     *
     *                           [\x27name\x27]    string (required) unique name of column; cannot already exist
     *                           [\x27type\x27]    string (optional) Doctrine type for column; defaults to text
     *                           [\x27options\x27] array  (optional) Defining options for column
     *
     * @param bool \$checkExists Check if table exists; pass false if this has already been done
     *
     * @return \$this
     *
     * @throws SchemaException
     */
    public function addColumn(array \$column, \$checkExists = true)
    {
        if (empty(\$column[\x27name\x27])) {
            throw new SchemaException(\x27Column is missing required name key.\x27);
        }

        if (\$checkExists) {
            \$this->checkColumnExists(\$column[\x27name\x27], true);
        }

        \$type    = \$column[\x27type\x27] ?? \x27text\x27;
        \$options = \$column[\x27options\x27] ?? [];

        \$this->toTable->addColumn(\$column[\x27name\x27], \$type, \$options);

        return \$this;
    }

    /**
     * @throws SchemaException
     * @throws \\OutOfRangeException
     */
    public function updateColumnLength(string \$column, ?int \$length): ColumnSchemaHelper
    {
        if (empty(\$column)) {
            throw new SchemaException(\x27The column name is should not be empty/missing.\x27);
        }

        if (null !== \$length && (\$length < 1 || \$length > LeadField::MAX_VARCHAR_LENGTH)) {
            throw new \\OutOfRangeException(\x27Column length should be between 1 and 191.\x27);
        }

        \$this->toTable->modifyColumn(\$column, [\x27length\x27 => \$length]);

        return \$this;
    }

    /**
     * Drops a column from table.
     *
     * @return \$this
     */
    public function dropColumn(\$columnName)
    {
        if (\$this->checkColumnExists(\$columnName)) {
            \$this->toTable->dropColumn(\$columnName);
        }

        return \$this;
    }

    /**
     * Computes and executes the changes.
     */
    public function executeChanges(): void
    {
        // create a table diff
        \$comparator = new Comparator();
        \$diff       = \$comparator->compareTables(\$this->fromTable, \$this->toTable);

        if (!\$diff->isEmpty()) {
            \$this->sm->alterTable(\$diff);
        }
    }

    /**
     * Determine if a column already exists.
     *
     * @param string \$column
     * @param bool   \$throwException
     *
     * @throws SchemaException
     */
    public function checkColumnExists(\$column, \$throwException = false): bool
    {
        // check to ensure column doesn\x27t exist
        if (\$this->toTable->hasColumn(\$column)) {
            if (\$throwException) {
                throw new SchemaException(\"The column {\$column} already exists in {\$this->tableName}\");
            }

            return true;
        }

        return false;
    }

    /**
     * Determine if a table exists.
     *
     * @param bool|false \$throwException
     *
     * @throws SchemaException
     */
    public function checkTableExists(\$table, \$throwException = false): bool
    {
        if (!\$this->sm->tablesExist([\$table])) {
            if (\$throwException) {
                throw new SchemaException(\"Table \$table does not exist!\");
            }

            return false;
        }

        return true;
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
        return "@bundles/CoreBundle/Doctrine/Helper/ColumnSchemaHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/Helper/ColumnSchemaHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/Helper/ColumnSchemaHelper.php");
    }
}
