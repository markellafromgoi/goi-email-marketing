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

/* @bundles/PluginBundle/Bundle/PluginDatabase.php */
class __TwigTemplate_bbed8f0901f4ab196e3d23f776331f2b extends Template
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

namespace Mautic\\PluginBundle\\Bundle;

use Doctrine\\DBAL\\Connection;
use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\Mapping\\ClassMetadata;
use Doctrine\\ORM\\Tools\\SchemaTool;
use Mautic\\IntegrationsBundle\\Migration\\Engine;
use Mautic\\PluginBundle\\Entity\\Plugin;
use Symfony\\Component\\DependencyInjection\\Attribute\\Autowire;

class PluginDatabase
{
    private readonly string \$mauticDbPrefix;

    public function __construct(
        private readonly EntityManagerInterface \$em,
        private readonly Connection \$connection,
        #[Autowire(env: \x27MAUTIC_TABLE_PREFIX\x27)]
        ?string \$mauticDbPrefix,
    ) {
        \$this->mauticDbPrefix = \$mauticDbPrefix ?? \x27\x27;
    }

    /**
     * Install plugin schema based on Doctrine metadata.
     *
     * @param array<class-string, ClassMetadata> \$metadata
     *
     * @throws \\Exception
     */
    public function installPluginSchema(array \$metadata, ?bool \$installedSchema = null): void
    {
        if (null !== \$installedSchema) {
            // Schema already exists, so no need to proceed
            return;
        }

        \$schemaTool     = new SchemaTool(\$this->em);
        \$installQueries = \$schemaTool->getCreateSchemaSql(array_values(\$metadata));
        \$connection     = \$this->connection;

        foreach (\$installQueries as \$q) {
            // Check if the query is a DDL statement
            if (self::isDDLStatement(\$q)) {
                // Execute DDL statements outside of a transaction
                \$connection->executeStatement(\$q);
            } else {
                // For non-DDL statements, use transactions
                try {
                    \$connection->beginTransaction();
                    \$connection->executeStatement(\$q);
                    \$connection->commit();
                } catch (\\Exception \$e) {
                    // Rollback only for non-DDL statements
                    if (\$connection->isTransactionActive()) {
                        \$connection->rollBack();
                    }
                    throw \$e;
                }
            }
        }
    }

    /**
     * @throws \\Exception
     */
    public function onPluginUpdate(Plugin \$plugin): void
    {
        \$migrationEngine = new Engine(
            \$this->em,
            \$this->mauticDbPrefix,
            __DIR__.\x27/../../../../plugins/\x27.\$plugin->getBundle(),
            \$plugin->getBundle()
        );

        \$migrationEngine->up();
    }

    /**
     * @param array<int, ClassMetadata> \$metadata
     */
    public function dropPluginSchema(array \$metadata): void
    {
        \$db          = \$this->em->getConnection();
        \$schemaTool  = new SchemaTool(\$this->em);
        \$dropQueries = \$schemaTool->getDropSchemaSQL(\$metadata);

        \$db->beginTransaction();
        try {
            foreach (\$dropQueries as \$q) {
                \$db->executeStatement(\$q);
            }

            \$db->commit();
        } catch (\\Exception \$e) {
            \$db->rollback();

            throw \$e;
        }
    }

    private static function isDDLStatement(string \$query): bool|int
    {
        return preg_match(\x27/^(CREATE|ALTER|DROP|RENAME|TRUNCATE|COMMENT)\\s/i\x27, \$query);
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
        return "@bundles/PluginBundle/Bundle/PluginDatabase.php";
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
        return new Source("", "@bundles/PluginBundle/Bundle/PluginDatabase.php", "/var/www/html/mautic/app/bundles/PluginBundle/Bundle/PluginDatabase.php");
    }
}
