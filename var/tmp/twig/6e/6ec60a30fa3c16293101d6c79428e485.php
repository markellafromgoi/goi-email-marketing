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

/* @bundles/InstallBundle/EventListener/DoctrineEventSubscriber.php */
class __TwigTemplate_e4e03c984aa0778d6cd08eae166dcbec extends Template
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

namespace Mautic\\InstallBundle\\EventListener;

use Doctrine\\Bundle\\DoctrineBundle\\Attribute\\AsDoctrineListener;
use Doctrine\\ORM\\Tools\\Event\\GenerateSchemaEventArgs;
use Doctrine\\ORM\\Tools\\ToolEvents;
use Mautic\\LeadBundle\\Field\\SchemaDefinition;
use Mautic\\LeadBundle\\Model\\FieldModel;

#[AsDoctrineListener(ToolEvents::postGenerateSchema)]
class DoctrineEventSubscriber
{
    public function postGenerateSchema(GenerateSchemaEventArgs \$args): void
    {
        \$fieldGroups = [
            \x27leads\x27     => FieldModel::\$coreFields,
            \x27companies\x27 => FieldModel::\$coreCompanyFields,
        ];

        foreach (\$fieldGroups as \$tableName => \$fields) {
            \$fullTableName = MAUTIC_TABLE_PREFIX.\$tableName;
            if (!\$args->getSchema()->hasTable(\$fullTableName)) {
                // Ignore during plugin installations as not all tables are present in the schema.
                continue;
            }
            \$table = \$args->getSchema()->getTable(\$fullTableName);

            foreach (\$fields as \$alias => \$field) {
                if (!\$table->hasColumn(\$alias)) {
                    \$type       = \$field[\x27type\x27] ?? \x27text\x27;
                    \$definition = SchemaDefinition::getSchemaDefinition(\$alias, \$type, !empty(\$field[\x27unique\x27]));
                    \$table->addColumn(\$definition[\x27name\x27], \$definition[\x27type\x27], \$definition[\x27options\x27]);

                    if (\x27textarea\x27 !== \$type) {
                        \$table->addIndex([\$definition[\x27name\x27]], \$definition[\x27name\x27].\x27_search\x27);
                    }
                }
            }

            if (\x27leads\x27 === \$tableName) {
                // Add an attribution index
                \$table->addIndex([\x27attribution\x27, \x27attribution_date\x27], \x27contact_attribution\x27);
                // Add date added and country index
                \$table->addIndex([\x27date_added\x27, \x27country\x27], \x27date_added_country_index\x27);
            } else {
                \$table->addIndex([\x27companyname\x27, \x27companyemail\x27], \x27company_filter\x27);
                \$table->addIndex([\x27companyname\x27, \x27companycity\x27, \x27companycountry\x27, \x27companystate\x27], \x27company_match\x27);
            }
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
        return "@bundles/InstallBundle/EventListener/DoctrineEventSubscriber.php";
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
        return new Source("", "@bundles/InstallBundle/EventListener/DoctrineEventSubscriber.php", "/var/www/html/mautic/app/bundles/InstallBundle/EventListener/DoctrineEventSubscriber.php");
    }
}
