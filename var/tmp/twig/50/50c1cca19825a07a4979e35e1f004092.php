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

/* @bundles/CoreBundle/Doctrine/Helper/TableSchemaHelper.php */
class __TwigTemplate_20bdb11a3ce6d312aad7128966741141 extends Template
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
use Doctrine\\DBAL\\Schema\\Schema;
use Mautic\\CoreBundle\\Exception\\SchemaException;

/**
 * Used to manipulate creation/removal of tables.
 */
class TableSchemaHelper
{
    /**
     * @var \\Doctrine\\DBAL\\Schema\\AbstractSchemaManager<\\Doctrine\\DBAL\\Platforms\\AbstractMySQLPlatform>
     */
    protected \\Doctrine\\DBAL\\Schema\\AbstractSchemaManager \$sm;

    /**
     * @var Schema
     */
    protected \$schema;

    /**
     * @var string[]
     */
    protected array \$dropTables = [];

    /**
     * @var string[]
     */
    protected array \$addTables = [];

    /**
     * @param string \$prefix
     */
    public function __construct(
        protected Connection \$db,
        protected \$prefix,
        protected ColumnSchemaHelper \$columnHelper,
    ) {
        \$this->sm = \$db->createSchemaManager();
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
     * Add an array of tables to db.
     *
     * @return \$this
     *
     * @throws SchemaException
     */
    public function addTables(array \$tables)
    {
        // ensure none of the tables exist before manipulating the schema
        foreach (\$tables as \$table) {
            if (empty(\$table[\x27name\x27])) {
                throw new SchemaException(\x27Table is missing required name key.\x27);
            }

            \$this->checkTableExists(\$table[\x27name\x27], true);
        }

        // now add the tables
        foreach (\$tables as \$table) {
            \$this->addTables[] = \$table;
            \$this->addTable(\$table, false);
        }

        return \$this;
    }

    /**
     * Add a table to the db.
     *
     *                     [\x27name\x27]    string (required) unique name of table; cannot already exist
     *                     [\x27columns\x27] array  (optional) Array of columns to add in the format of
     *                     array(
     *                     array(
     *                     \x27name\x27    => \x27column_name\x27, //required
     *                     \x27type\x27    => \x27string\x27,  //optional, defaults to text
     *                     \x27options\x27 => array(...) //optional, column options
     *                     ),
     *                     ...
     *                     )
     *                     [\x27options\x27] array  (optional) Defining options for table
     *                     array(
     *                     \x27primaryKey\x27 => array(),
     *                     \x27uniqueIndex\x27 => array()
     *                     )
     *
     * @return \$this
     *
     * @throws SchemaException
     */
    public function addTable(array \$table, \$checkExists = true, \$dropExisting = false)
    {
        if (empty(\$table[\x27name\x27])) {
            throw new SchemaException(\x27Table is missing required name key.\x27);
        }

        if (\$checkExists || \$dropExisting) {
            \$throwException = (\$dropExisting) ? false : true;
            if (\$this->checkTableExists(\$table[\x27name\x27], \$throwException) && \$dropExisting) {
                \$this->deleteTable(\$table[\x27name\x27]);
            }
        }

        \$this->addTables[] = \$table;

        \$options = \$table[\x27options\x27] ?? [];
        \$columns = \$table[\x27columns\x27] ?? [];

        \$newTable = \$this->getSchema()->createTable(\$this->prefix.\$table[\x27name\x27]);

        if (!empty(\$columns)) {
            // just to make sure a same name column is not added
            \$columnsAdded = [];
            foreach (\$columns as \$column) {
                if (empty(\$column[\x27name\x27])) {
                    throw new SchemaException(\x27A column is missing required name key.\x27);
                }

                if (!in_array(\$column[\x27name\x27], \$columnsAdded, true)) {
                    \$type       = \$column[\x27type\x27] ?? \x27text\x27;
                    \$colOptions = \$column[\x27options\x27] ?? [];

                    \$newTable->addColumn(\$column[\x27name\x27], \$type, \$colOptions);
                    \$columnsAdded[] = \$column[\x27name\x27];
                }
            }
        }

        if (!empty(\$options)) {
            foreach (\$options as \$option => \$value) {
                \$func = (\x27uniqueIndex\x27 == \$option ? \x27add\x27 : \x27set\x27).ucfirst(\$option);
                \$newTable->\$func(\$value);
            }
        }

        return \$this;
    }

    /**
     * @return \$this
     *
     * @throws SchemaException
     */
    public function deleteTable(\$table)
    {
        if (\$this->checkTableExists(\$table)) {
            \$this->dropTables[] = \$table;
        }

        return \$this;
    }

    /**
     * Executes the changes.
     */
    public function executeChanges(): void
    {
        \$platform = \$this->db->getDatabasePlatform();

        foreach (\$this->dropTables as \$t) {
            \$this->sm->dropTable(\$this->prefix.\$t);
        }

        \$sql = \$this->getSchema()->toSql(\$platform);

        foreach (\$sql as \$s) {
            \$this->db->executeStatement(\$s);
        }

        // reset schema
        \$this->schema     = new Schema([], [], \$this->sm->createSchemaConfig());
        \$this->dropTables = \$this->addTables = [];
    }

    /**
     * Determine if a table exists.
     *
     * @param string \$table
     * @param bool   \$throwException
     *
     * @throws SchemaException
     */
    public function checkTableExists(\$table, \$throwException = false): bool
    {
        if (\$this->sm->tablesExist([\$this->prefix.\$table])) {
            if (\$throwException) {
                throw new SchemaException(\$this->prefix.\"\$table already exists\");
            }

            return true;
        }

        return false;
    }

    private function getSchema(): Schema
    {
        if (\$this->schema) {
            return \$this->schema;
        }

        if (\$this->db instanceof \\Doctrine\\DBAL\\Connections\\PrimaryReadReplicaConnection) {
            \$params       = \$this->db->getParams();
            \$schemaConfig = new \\Doctrine\\DBAL\\Schema\\SchemaConfig();
            \$schemaConfig->setName(\$params[\x27master\x27][\x27dbname\x27]);
            \$this->schema = new Schema([], [], \$schemaConfig);
        } else {
            \$this->schema = new Schema([], [], \$this->sm->createSchemaConfig());
        }

        return \$this->schema;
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
        return "@bundles/CoreBundle/Doctrine/Helper/TableSchemaHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/Helper/TableSchemaHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/Helper/TableSchemaHelper.php");
    }
}
