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

/* @bundles/InstallBundle/Helper/SchemaHelper.php */
class __TwigTemplate_1b5f597989db7bc4d5caa01e0237d0fd extends Template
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

namespace Mautic\\InstallBundle\\Helper;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\DriverManager;
use Doctrine\\DBAL\\Platforms\\AbstractPlatform;
use Doctrine\\DBAL\\Platforms\\SqlitePlatform;
use Doctrine\\DBAL\\Schema\\AbstractSchemaManager;
use Doctrine\\DBAL\\Schema\\ForeignKeyConstraint;
use Doctrine\\DBAL\\Schema\\Index;
use Doctrine\\ORM\\EntityManager;
use Doctrine\\ORM\\ORMException;
use Doctrine\\ORM\\Tools\\SchemaTool;
use Mautic\\CoreBundle\\Release\\ThisRelease;
use Mautic\\InstallBundle\\Exception\\DatabaseVersionTooOldException;

class SchemaHelper
{
    protected Connection \$db;

    /**
     * @var EntityManager
     */
    protected \$em;

    /**
     * @var AbstractPlatform
     */
    protected \$platform;

    protected array \$dbParams;

    /**
     * @var AbstractSchemaManager<AbstractPlatform>|null
     */
    private ?AbstractSchemaManager \$schemaManager = null;

    /**
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function __construct(array \$dbParams)
    {
        // suppress display of errors as we know its going to happen while testing the connection
        ini_set(\x27display_errors\x27, \x270\x27);

        // Support for env variables
        foreach (\$dbParams as &\$v) {
            if (!empty(\$v) && is_string(\$v) && preg_match(\x27/getenv\\((.*?)\\)/\x27, \$v, \$match)) {
                \$v = (string) getenv(\$match[1]);
            }
        }

        \$dbParams[\x27charset\x27] = \x27utf8mb4\x27;
        if (isset(\$dbParams[\x27name\x27])) {
            \$dbParams[\x27dbname\x27] = \$dbParams[\x27name\x27];
            unset(\$dbParams[\x27name\x27]);
        }

        \$this->db = DriverManager::getConnection(\$dbParams);

        \$this->dbParams = \$dbParams;
    }

    public function setEntityManager(EntityManager \$em): void
    {
        \$this->em = \$em;
    }

    /**
     * Test db connection.
     */
    public function testConnection(): void
    {
        if (isset(\$this->dbParams[\x27dbname\x27])) {
            // Test connection credentials
            \$dbParams = \$this->dbParams;
            unset(\$dbParams[\x27dbname\x27]);
            \$db = DriverManager::getConnection(\$dbParams);

            \$db->connect();
            \$db->close();
        } else {
            \$this->db->connect();
            \$this->db->close();
        }
    }

    public function createDatabase(): bool
    {
        try {
            \$this->db->connect();
        } catch (\\Exception) {
            // it failed to connect so remove the dbname and try to create it
            \$dbName                   = \$this->dbParams[\x27dbname\x27];
            \$this->dbParams[\x27dbname\x27] = null;

            try {
                // database does not exist so try to create it
                \$this->getSchemaManager()->createDatabase(\$dbName);

                // close the connection and reconnect with the new database name
                \$this->db->close();

                \$this->dbParams[\x27dbname\x27] = \$dbName;
                \$this->db                 = DriverManager::getConnection(\$this->dbParams);
                \$this->db->close();
            } catch (\\Exception) {
                return false;
            }
        }

        return true;
    }

    /**
     * Generates SQL for installation.
     *
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws ORMException
     */
    public function installSchema(): bool
    {
        \$sm = \$this->getSchemaManager();

        try {
            // check to see if the table already exist
            \$tables = \$sm->listTableNames();
        } catch (\\Exception \$e) {
            \$this->db->close();

            throw \$e;
        }

        \$this->platform = \$this->db->getDatabasePlatform();
        \$backupPrefix   = (!empty(\$this->dbParams[\x27backup_prefix\x27])) ? \$this->dbParams[\x27backup_prefix\x27] : \x27bak_\x27;

        \$metadatas = \$this->em->getMetadataFactory()->getAllMetadata();
        if (empty(\$metadatas)) {
            \$this->db->close();

            return false;
        }

        \$schemaTool    = new SchemaTool(\$this->em);
        \$installSchema = \$schemaTool->getSchemaFromMetadata(\$metadatas);
        \$mauticTables  = [];

        foreach (\$installSchema->getTables() as \$m) {
            \$tableName                = \$m->getName();
            \$mauticTables[\$tableName] = \$this->generateBackupName(\$this->dbParams[\x27table_prefix\x27], \$backupPrefix, \$tableName);
        }

        \$isSqlite = \$this->em->getConnection()->getDatabasePlatform() instanceof SqlitePlatform;
        \$sql      = \$isSqlite ? [] : [\x27SET foreign_key_checks = 0;\x27];
        if (\$this->dbParams[\x27backup_tables\x27]) {
            \$sql = array_merge(\$sql, \$this->backupExistingSchema(\$tables, \$mauticTables, \$backupPrefix));
        } else {
            \$sql = array_merge(\$sql, \$this->dropExistingSchema(\$tables, \$mauticTables));
        }

        \$sql = array_merge(\$sql, \$installSchema->toSql(\$this->platform));

        // Execute drop queries
        foreach (\$sql as \$q) {
            try {
                \$this->db->executeStatement(\$q);
            } catch (\\Exception \$exception) {
                \$this->db->close();

                throw \$exception;
            }
        }

        \$this->db->close();

        return true;
    }

    public function validateDatabaseVersion(): void
    {
        // Version strings are in the format 10.3.30-MariaDB-1:10.3.30+maria~focal-log
        \$version  = \$this->db->executeQuery(\x27SELECT VERSION()\x27)->fetchOne();

        // Platform class names are in the format Doctrine\\DBAL\\Platforms\\MariaDb1027Platform
        \$platform = strtolower(\$this->db->getDatabasePlatform()::class);
        \$metadata = ThisRelease::getMetadata();

        /**
         * The second case is for MariaDB < 10.2, where Doctrine reports it as MySQLPlatform. Here we can use a little
         * help from the version string, which contains \"MariaDB\" in that case: 10.1.48-MariaDB-1~bionic.
         */
        if (str_contains(\$platform, \x27mariadb\x27) || str_contains(strtolower(\$version), \x27mariadb\x27)) {
            \$minSupported = \$metadata->getMinSupportedMariaDbVersion();
        } elseif (str_contains(\$platform, \x27mysql\x27)) {
            \$minSupported = \$metadata->getMinSupportedMySqlVersion();
        } else {
            throw new \\Exception(\x27Invalid database platform \x27.\$platform.\x27. Mautic only supports MySQL and MariaDB!\x27);
        }

        if (version_compare(\$version, \$minSupported, \x27<\x27)) {
            throw new DatabaseVersionTooOldException(\$version);
        }
    }

    /**
     * @throws \\Doctrine\\DBAL\\Exception
     */
    protected function backupExistingSchema(\$tables, \$mauticTables, \$backupPrefix): array
    {
        \$sql = [];
        \$sm  = \$this->getSchemaManager();

        // backup existing tables
        \$backupRestraints = \$backupSequences = \$backupIndexes = \$backupTables = \$dropSequences = \$dropTables = [];

        // cycle through the first time to drop all the foreign keys
        foreach (\$tables as \$t) {
            if (!isset(\$mauticTables[\$t]) && !in_array(\$t, \$mauticTables)) {
                // Not an applicable table
                continue;
            }

            \$restraints = \$sm->listTableForeignKeys(\$t);

            if (isset(\$mauticTables[\$t])) {
                // to be backed up
                \$backupRestraints[\$mauticTables[\$t]] = \$restraints;
                \$backupTables[\$t]                    = \$mauticTables[\$t];
                \$backupIndexes[\$t]                   = \$sm->listTableIndexes(\$t);
            } else {
                // existing backup to be dropped
                \$dropTables[] = \$t;
            }

            foreach (\$restraints as \$restraint) {
                \$sql[] = \$this->platform->getDropForeignKeySQL(\$restraint, \$t);
            }
        }

        // now drop all the backup tables
        foreach (\$dropTables as \$t) {
            \$sql[] = \$this->platform->getDropTableSQL(\$t);
        }

        // now backup tables
        foreach (\$backupTables as \$t => \$backup) {
            // drop old indexes
            /** @var Index \$oldIndex */
            foreach (\$backupIndexes[\$t] as \$indexName => \$oldIndex) {
                if (\x27primary\x27 == \$indexName) {
                    continue;
                }

                \$oldName = \$oldIndex->getName();
                \$newName = \$this->generateBackupName(\$this->dbParams[\x27table_prefix\x27], \$backupPrefix, \$oldName);

                \$newIndex = new Index(
                    \$newName,
                    \$oldIndex->getColumns(),
                    \$oldIndex->isUnique(),
                    \$oldIndex->isPrimary(),
                    \$oldIndex->getFlags(),
                    \$oldIndex->getOptions()
                );

                \$newIndexes[] = \$newIndex;
                \$sql[]        = \$this->platform->getDropIndexSQL(\$oldIndex, \$t);
            }

            // rename table
            \$queries = \$this->platform->getRenameTableSQL(\$t, \$backup);
            \$sql     = array_merge(\$sql, \$queries);

            // create new index
            if (!empty(\$newIndexes)) {
                foreach (\$newIndexes as \$newIndex) {
                    \$sql[] = \$this->platform->getCreateIndexSQL(\$newIndex, \$backup);
                }
                unset(\$newIndexes);
            }
        }

        // apply foreign keys to backup tables
        foreach (\$backupRestraints as \$table => \$oldRestraints) {
            foreach (\$oldRestraints as \$or) {
                \$foreignTable     = \$or->getForeignTableName();
                \$foreignTableName = \$this->generateBackupName(\$this->dbParams[\x27table_prefix\x27], \$backupPrefix, \$foreignTable);
                \$r                = new ForeignKeyConstraint(
                    \$or->getLocalColumns(),
                    \$foreignTableName,
                    \$or->getForeignColumns(),
                    \$backupPrefix.\$or->getName(),
                    \$or->getOptions()
                );
                \$sql[] = \$this->platform->getCreateForeignKeySQL(\$r, \$table);
            }
        }

        return \$sql;
    }

    protected function dropExistingSchema(\$tables, \$mauticTables): array
    {
        \$sql = [];

        // drop tables
        foreach (\$tables as \$t) {
            if (isset(\$mauticTables[\$t])) {
                \$sql[] = \$this->platform->getDropTableSQL(\$t);
            }
        }

        return \$sql;
    }

    /**
     * @return mixed|string
     */
    protected function generateBackupName(\$prefix, \$backupPrefix, \$name)
    {
        if (empty(\$prefix) || !str_contains(\$name, \$prefix)) {
            return \$backupPrefix.\$name;
        }

        return str_replace(\$prefix, \$backupPrefix, \$name);
    }

    /**
     * @return AbstractSchemaManager<AbstractPlatform>
     */
    private function getSchemaManager(): AbstractSchemaManager
    {
        if (null !== \$this->schemaManager) {
            return \$this->schemaManager;
        }

        return \$this->schemaManager = \$this->db->createSchemaManager();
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
        return "@bundles/InstallBundle/Helper/SchemaHelper.php";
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
        return new Source("", "@bundles/InstallBundle/Helper/SchemaHelper.php", "/var/www/html/mautic/app/bundles/InstallBundle/Helper/SchemaHelper.php");
    }
}
