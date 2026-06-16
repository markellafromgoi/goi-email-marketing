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

/* @bundles/IntegrationsBundle/Migrations/Version_0_0_1.php */
class __TwigTemplate_0a6f88ecdf3da34ce648210231c036e9 extends Template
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

namespace Mautic\\IntegrationsBundle\\Migrations;

use Doctrine\\DBAL\\Schema\\Schema;
use Doctrine\\DBAL\\Schema\\SchemaException;
use Mautic\\IntegrationsBundle\\Migration\\AbstractMigration;

class Version_0_0_1 extends AbstractMigration
{
    private string \$table = \x27sync_object_mapping\x27;

    protected function isApplicable(Schema \$schema): bool
    {
        try {
            return !\$schema->getTable(\$this->concatPrefix(\$this->table))->hasColumn(\x27integration_reference_id\x27);
        } catch (SchemaException) {
            return false;
        }
    }

    protected function up(): void
    {
        \$this->addSql(\"
            ALTER TABLE `{\$this->concatPrefix(\$this->table)}`
            DROP INDEX `{\$this->concatPrefix(\x27integration_object\x27)}`
        \");

        \$this->addSql(\"
            ALTER TABLE `{\$this->concatPrefix(\$this->table)}`
            ADD `integration_reference_id` varchar(191) NULL AFTER `internal_object_name`
        \");

        \$this->addSql(\"
            CREATE INDEX {\$this->concatPrefix(\x27integration_object\x27)}
            ON {\$this->concatPrefix(\$this->table)}(integration, integration_object_name, integration_object_id, integration_reference_id);
        \");

        \$this->addSql(\"
            CREATE INDEX {\$this->concatPrefix(\x27integration_reference\x27)}
            ON {\$this->concatPrefix(\$this->table)}(integration, integration_object_name, integration_reference_id, integration_object_id);
        \");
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
        return "@bundles/IntegrationsBundle/Migrations/Version_0_0_1.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Migrations/Version_0_0_1.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Migrations/Version_0_0_1.php");
    }
}
