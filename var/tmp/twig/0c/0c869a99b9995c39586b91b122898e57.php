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

/* @bundles/CoreBundle/Doctrine/AbstractMauticMigration.php */
class __TwigTemplate_e5583d3e5c75c46292083beadd0f2650 extends Template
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

declare(strict_types=1);

namespace Mautic\\CoreBundle\\Doctrine;

use Doctrine\\DBAL\\Schema\\Schema;
use Doctrine\\Migrations\\AbstractMigration;
use Doctrine\\Migrations\\Exception\\AbortMigration;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\DependencyInjection\\ContainerInterface;

abstract class AbstractMauticMigration extends AbstractMigration
{
    protected const TABLE_NAME = null;

    /**
     * @var string
     */
    public const COLUMN_TYPE_SIGNED = \x27SIGNED\x27;

    /**
     * @var string
     */
    public const COLUMN_TYPE_UNSIGNED = \x27UNSIGNED\x27;

    protected ContainerInterface \$container;

    /**
     * Supported platforms.
     *
     * @var string[]
     */
    protected array \$supported = [\x27mysql\x27];

    /**
     * Database prefix.
     */
    protected string \$prefix;

    /**
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws AbortMigration
     *
     * @todo remove this method to make it absctract for Mautic 6
     */
    public function up(Schema \$schema): void
    {
        \$platform = DatabasePlatform::getDatabasePlatform(\$this->platform);

        // Abort the migration if the platform is unsupported
        \$this->abortIf(!in_array(\$platform, \$this->supported), \x27The database platform is unsupported for migrations\x27);

        \$function = \$platform.\x27Up\x27;

        if (method_exists(\$this, \$function)) {
            \$this->\$function(\$schema);
        }
    }

    public function down(Schema \$schema): void
    {
        // Not supported
    }

    public function setContainer(?ContainerInterface \$container = null): void
    {
        \$this->container = \$container;
        \$this->prefix    = (string) \$container->get(CoreParametersHelper::class)->get(\x27db_table_prefix\x27, \x27\x27);
    }

    /**
     * Finds/creates the local name for constraints and indexes.
     *
     * @return string
     */
    protected function findPropertyName(\$table, \$type, \$suffix)
    {
        static \$schemaManager;
        static \$tables = [];

        if (empty(\$schemaManager)) {
            \$schemaManager = \$this->connection->createSchemaManager();
        }

        // Prepend prefix
        \$table = \$this->prefix.\$table;

        if (!array_key_exists(\$table, \$tables)) {
            \$tables[\$table] = [];
        }

        \$type   = strtolower(\$type);
        \$suffix = strtolower(substr(\$suffix, -4));

        switch (\$type) {
            case \x27fk\x27:
                if (!array_key_exists(\x27fk\x27, \$tables[\$table])) {
                    \$keys = \$schemaManager->listTableForeignKeys(\$table);
                    /** @var \\Doctrine\\DBAL\\Schema\\ForeignKeyConstraint \$k */
                    foreach (\$keys as \$k) {
                        \$name                       = strtolower(\$k->getName());
                        \$key                        = substr(\$name, -4);
                        \$tables[\$table][\x27fk\x27][\$key] = \$name;
                    }
                }

                \$localName = \$tables[\$table][\x27fk\x27][\$suffix];

                break;
            case \x27idx\x27:
            case \x27uniq\x27:
                if (!array_key_exists(\x27idx\x27, \$tables[\$table])) {
                    \$tables[\$table][\x27idx\x27] = [
                        \x27idx\x27  => [],
                        \x27uniq\x27 => [],
                    ];

                    \$indexes = \$schemaManager->listTableIndexes(\$table);

                    /** @var \\Doctrine\\DBAL\\Schema\\Index \$i */
                    foreach (\$indexes as \$i) {
                        \$name   = strtolower(\$i->getName());
                        \$isIdx  = stripos(\$name, \x27idx\x27);
                        \$isUniq = stripos(\$name, \x27uniq\x27);

                        if (false !== \$isIdx || false !== \$isUniq) {
                            \$key     = substr(\$name, -4);
                            \$keyType = (false !== \$isIdx) ? \x27idx\x27 : \x27uniq\x27;

                            \$tables[\$table][\x27idx\x27][\$keyType][\$key] = \$name;
                        }
                    }
                }

                \$localName = \$tables[\$table][\x27idx\x27][\$type][\$suffix];

                break;
        }

        return strtoupper(\$localName);
    }

    /**
     * Generate the  name for the property.
     *
     * @return string
     */
    protected function generatePropertyName(\$table, \$type, array \$columnNames)
    {
        \$columnNames = array_merge([\$this->prefix.\$table], \$columnNames);
        \$hash        = implode(
            \x27\x27,
            array_map(
                fn (\$column): string => dechex(crc32(\$column)),
                \$columnNames
            )
        );

        return substr(strtoupper(\$type.\x27_\x27.\$hash), 0, 63);
    }

    /**
     * Generate index and foreign constraint.
     *
     * @return array [idx, fk]
     */
    protected function generateKeys(\$table, array \$columnNames)
    {
        return [
            \$this->generatePropertyName(\$table, \x27idx\x27, \$columnNames),
            \$this->generatePropertyName(\$table, \x27fk\x27, \$columnNames),
        ];
    }

    /**
     * Use this when you\x27re doing a migration that
     * purposely does not have any SQL statements,
     * such as when moving data using the query builder.
     */
    protected function suppressNoSQLStatementError()
    {
        \$this->addSql(\x27SELECT \"This migration did not generate select statements.\" AS purpose\x27);
    }

    /**
     * This method will remove the burden of getting prefixed table name in individual migration file.
     * Individual migration files just need to keep a protected constant TABLE_NAME.
     */
    protected function getPrefixedTableName(?string \$tableName = null): string
    {
        if (null === \$tableName) {
            \$tableName = static::TABLE_NAME;
        }

        return \$this->prefix.\$tableName;
    }

    protected function getColumnTypeSignedOrUnsigned(Schema \$schema, string \$tableName, string \$columnName): string
    {
        \$pagesTable  = \$schema->getTable(\$this->getPrefixedTableName(\$tableName));
        \$idColumn    = \$pagesTable->getColumn(\$columnName);
        \$idDataType  = self::COLUMN_TYPE_SIGNED;

        if (true === \$idColumn->getUnsigned()) {
            \$idDataType = self::COLUMN_TYPE_UNSIGNED;
        }

        return \$idDataType;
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
        return "@bundles/CoreBundle/Doctrine/AbstractMauticMigration.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/AbstractMauticMigration.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/AbstractMauticMigration.php");
    }
}
