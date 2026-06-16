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

/* @bundles/CoreBundle/EventListener/DoctrineEventsSubscriber.php */
class __TwigTemplate_77a38af7f73f05ecefa78c7c7ca8feea extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Doctrine\\Bundle\\DoctrineBundle\\Attribute\\AsDoctrineListener;
use Doctrine\\ORM\\Event\\LoadClassMetadataEventArgs;
use Doctrine\\ORM\\Events;
use Doctrine\\ORM\\Tools\\Event\\GenerateSchemaEventArgs;
use Doctrine\\ORM\\Tools\\ToolEvents;
use Mautic\\CoreBundle\\Entity\\DeprecatedInterface;
use Symfony\\Component\\DependencyInjection\\Attribute\\Autowire;

#[AsDoctrineListener(Events::loadClassMetadata)]
#[AsDoctrineListener(ToolEvents::postGenerateSchema)]
class DoctrineEventsSubscriber
{
    private array \$deprecatedEntityTables = [];

    /**
     * @param string \$tablePrefix
     */
    public function __construct(
        #[Autowire(\x27%mautic.db_table_prefix%\x27)]
        private \$tablePrefix,
    ) {
    }

    public function loadClassMetadata(LoadClassMetadataEventArgs \$args): void
    {
        // in the installer
        if (!defined(\x27MAUTIC_TABLE_PREFIX\x27) && empty(\$this->tablePrefix)) {
            return;
        } elseif (empty(\$this->tablePrefix)) {
            \$this->tablePrefix = MAUTIC_TABLE_PREFIX;
        }

        /** @var \\Doctrine\\ORM\\Mapping\\ClassMetadataInfo \$classMetadata */
        \$classMetadata = \$args->getClassMetadata();

        // Do not re-apply the prefix in an inheritance hierarchy.
        if (\$classMetadata->isInheritanceTypeSingleTable() && !\$classMetadata->isRootEntity()) {
            return;
        }

        if (str_contains(\$classMetadata->namespace, \x27Mautic\x27)) {
            // if in the installer, use the prefix set by it rather than what is cached

            // Prefix indexes
            \$uniqueConstraints = [];
            if (isset(\$classMetadata->table[\x27uniqueConstraints\x27])) {
                foreach (\$classMetadata->table[\x27uniqueConstraints\x27] as \$name => \$uc) {
                    \$uniqueConstraints[\$this->tablePrefix.\$name] = \$uc;
                }
            }

            \$indexes = [];
            if (isset(\$classMetadata->table[\x27indexes\x27])) {
                foreach (\$classMetadata->table[\x27indexes\x27] as \$name => \$uc) {
                    \$indexes[\$this->tablePrefix.\$name] = \$uc;
                }
            }

            // Prefix the table
            \$classMetadata->setPrimaryTable(
                [
                    \x27name\x27              => \$this->tablePrefix.\$classMetadata->getTableName(),
                    \x27indexes\x27           => \$indexes,
                    \x27uniqueConstraints\x27 => \$uniqueConstraints,
                ]
            );

            foreach (\$classMetadata->getAssociationMappings() as \$fieldName => \$mapping) {
                if (\\Doctrine\\ORM\\Mapping\\ClassMetadataInfo::MANY_TO_MANY == \$mapping[\x27type\x27]
                    && isset(\$classMetadata->associationMappings[\$fieldName][\x27joinTable\x27][\x27name\x27])
                ) {
                    \$mappedTableName                                                     = \$classMetadata->associationMappings[\$fieldName][\x27joinTable\x27][\x27name\x27];
                    \$classMetadata->associationMappings[\$fieldName][\x27joinTable\x27][\x27name\x27] = \$this->tablePrefix.\$mappedTableName;
                }
            }

            // Prefix sequences if supported by the DB platform
            if (\$classMetadata->isIdGeneratorSequence()) {
                \$newDefinition                 = \$classMetadata->sequenceGeneratorDefinition;
                \$newDefinition[\x27sequenceName\x27] = \$this->tablePrefix.\$newDefinition[\x27sequenceName\x27];

                \$classMetadata->setSequenceGeneratorDefinition(\$newDefinition);
                \$em = \$args->getEntityManager();
                if (isset(\$classMetadata->idGenerator)) {
                    \$sequenceGenerator = new \\Doctrine\\ORM\\Id\\SequenceGenerator(
                        \$em->getConfiguration()->getQuoteStrategy()->getSequenceName(
                            \$newDefinition,
                            \$classMetadata,
                            \$em->getConnection()->getDatabasePlatform()
                        ),
                        \$newDefinition[\x27allocationSize\x27]
                    );
                    \$classMetadata->setIdGenerator(\$sequenceGenerator);
                }
            }

            // Note deprecated entities so they can be removed from the schema before it\x27s generated
            if (\$classMetadata->reflClass->implementsInterface(DeprecatedInterface::class)) {
                \$this->deprecatedEntityTables[] = \$classMetadata->getTableName();
            }
        }
    }

    public function postGenerateSchema(GenerateSchemaEventArgs \$args): void
    {
        \$schema = \$args->getSchema();
        \$tables = \$schema->getTables();

        foreach (\$tables as \$table) {
            if (in_array(\$table->getName(), \$this->deprecatedEntityTables)) {
                // remove table from schema
                \$schema->dropTable(\$table->getName());
            }
            // Check tables for obsolete indexes.
            // Single column indexes that are the leftmost column of another index are obsolete.
            // That leftmost column is available to look up rows.
            // @see https://dev.mysql.com/doc/refman/8.4/en/multiple-column-indexes.html
            \$pk              = \$table->getPrimaryKey();
            \$pk_first_column = \$this->trimQuotes(strtolower(\$pk->getColumns()[0]));

            foreach (\$table->getIndexes() as \$id => \$index) {
                \$index_first_column = \$this->trimQuotes(strtolower(\$index->getColumns()[0]));

                if (!\$index->isPrimary() && 1 == count(\$index->getColumns()) && \$index_first_column === \$pk_first_column) {
                    \$table->dropIndex(\$id);
                }
            }
        }
    }

    /**
     * Trim quotes from the identifier.
     */
    private function trimQuotes(string \$identifier): string
    {
        return str_replace([\x27`\x27, \x27\"\x27, \x27[\x27, \x27]\x27], \x27\x27, \$identifier);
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
        return "@bundles/CoreBundle/EventListener/DoctrineEventsSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/DoctrineEventsSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/DoctrineEventsSubscriber.php");
    }
}
