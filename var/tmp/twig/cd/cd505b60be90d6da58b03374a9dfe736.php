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

/* @bundles/LeadBundle/EventListener/DoctrineSubscriber.php */
class __TwigTemplate_1e02af2a52950b2408e9210d3af07c35 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Doctrine\\Bundle\\DoctrineBundle\\Attribute\\AsDoctrineListener;
use Doctrine\\DBAL\\Types\\StringType;
use Doctrine\\ORM\\Tools\\Event\\GenerateSchemaEventArgs;
use Doctrine\\ORM\\Tools\\ToolEvents;
use Mautic\\LeadBundle\\Field\\SchemaDefinition;
use Monolog\\Logger;
use Symfony\\Component\\DependencyInjection\\Attribute\\Autowire;

#[AsDoctrineListener(ToolEvents::postGenerateSchema)]
class DoctrineSubscriber
{
    public function __construct(
        #[Autowire(service: \x27monolog.logger.mautic\x27)]
        private Logger \$logger,
    ) {
    }

    public function postGenerateSchema(GenerateSchemaEventArgs \$args): void
    {
        \$schema = \$args->getSchema();

        try {
            if (!\$schema->hasTable(MAUTIC_TABLE_PREFIX.\x27lead_fields\x27)) {
                return;
            }

            \$objects = [
                \x27lead\x27    => \x27leads\x27,
                \x27company\x27 => \x27companies\x27,
            ];

            foreach (\$objects as \$object => \$tableName) {
                \$table = \$schema->getTable(MAUTIC_TABLE_PREFIX.\$tableName);

                // get a list of fields
                \$fields = \$args->getEntityManager()->getConnection()->createQueryBuilder()
                    ->select(\x27f.alias, f.is_unique_identifer as is_unique, f.is_index, f.type, f.object\x27)
                    ->from(MAUTIC_TABLE_PREFIX.\x27lead_fields\x27, \x27f\x27)
                    ->where(\"f.object = \x27\$object\x27\")
                    ->orderBy(\x27f.field_order\x27, \x27ASC\x27)
                    ->executeQuery()
                    ->fetchAllAssociative();

                // Compile which ones are unique identifiers
                \$uniqueFields = [];
                foreach (\$fields as \$field) {
                    if (\$field[\x27is_unique\x27]) {
                        \$uniqueFields[\$field[\x27alias\x27]] = \$field[\x27alias\x27];
                    }
                    \$columnDef = SchemaDefinition::getSchemaDefinition(\$field[\x27alias\x27], \$field[\x27type\x27], !empty(\$field[\x27is_unique\x27]));

                    if (!\$table->hasColumn(\$field[\x27alias\x27])) {
                        \$table->addColumn(\$columnDef[\x27name\x27], \$columnDef[\x27type\x27], \$columnDef[\x27options\x27]);
                    }

                    if (!empty(\$field[\x27is_unique\x27]) || !empty(\$field[\x27is_index\x27])) {
                        \$table->addIndex([\$columnDef[\x27name\x27]], MAUTIC_TABLE_PREFIX.\$field[\x27alias\x27].\x27_search\x27);
                    }
                }

                // Only allow indexes for string types
                \$columns = \$table->getColumns();
                /** @var \\Doctrine\\DBAL\\Schema\\Column \$column */
                foreach (\$columns as \$column) {
                    \$type = \$column->getType();
                    \$name = \$column->getName();

                    if (!\$type instanceof StringType) {
                        unset(\$uniqueFields[\$name]);
                    }
                }

                if (count(\$uniqueFields) > 1) {
                    // Only use three to prevent max key length errors
                    asort(\$uniqueFields);
                    \$uniqueFields = array_slice(\$uniqueFields, 0, 3);
                    \$table->addIndex(\$uniqueFields, MAUTIC_TABLE_PREFIX.\x27unique_identifier_search\x27);
                }

                switch (\$object) {
                    case \x27lead\x27:
                        \$table->addIndex([\x27attribution\x27, \x27attribution_date\x27], MAUTIC_TABLE_PREFIX.\x27contact_attribution\x27);
                        \$table->addIndex([\x27date_added\x27, \x27country\x27], MAUTIC_TABLE_PREFIX.\x27date_added_country_index\x27);
                        break;
                    case \x27company\x27:
                        \$table->addIndex([\x27companyname\x27, \x27companyemail\x27], MAUTIC_TABLE_PREFIX.\x27company_filter\x27);
                        \$table->addIndex([\x27companyname\x27, \x27companycity\x27, \x27companycountry\x27, \x27companystate\x27], MAUTIC_TABLE_PREFIX.\x27company_match\x27);
                        break;
                }
            }
        } catch (\\Exception \$e) {
            if (defined(\x27MAUTIC_INSTALLER\x27)) {
                return;
            }
            // table doesn\x27t exist or something bad happened so oh well
            \$this->logger->error(\x27SCHEMA ERROR: \x27.\$e->getMessage());
        }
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
        return "@bundles/LeadBundle/EventListener/DoctrineSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/DoctrineSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/DoctrineSubscriber.php");
    }
}
