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

/* @bundles/LeadBundle/Field/SchemaDefinition.php */
class __TwigTemplate_ba44ccffa3665b3b0632ba664c8bc628 extends Template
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

namespace Mautic\\LeadBundle\\Field;

use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class SchemaDefinition
{
    /**
     * Max length of VARCHAR fields.
     * Fields: charLengthLimit.
     */
    public const MAX_VARCHAR_LENGTH = 191;

    /**
     * Get the MySQL database type based on the field type
     * Use a static function so that it\x27s accessible from DoctrineSubscriber
     * without causing a circular service injection error.
     */
    public static function getSchemaDefinition(string \$alias, string \$type, bool \$isUnique = false, ?int \$length = null): array
    {
        \$options = [\x27notnull\x27 => false];

        // Unique is always a string in order to control index length
        if (\$isUnique) {
            return [
                \x27name\x27    => \$alias,
                \x27type\x27    => \x27string\x27,
                \x27options\x27 => \$options,
            ];
        }

        switch (\$type) {
            case \x27datetime\x27:
            case \x27date\x27:
            case \x27time\x27:
            case \x27boolean\x27:
                \$schemaType = \$type;
                break;
            case \x27number\x27:
                \$schemaType = \x27float\x27;
                break;
            case \x27timezone\x27:
            case \x27locale\x27:
            case \x27country\x27:
            case \x27email\x27:
            case \x27lookup\x27:
            case \x27select\x27:
            case \x27region\x27:
            case \x27tel\x27:
            case \x27url\x27:
                \$schemaType        = \x27string\x27;
                \$options[\x27length\x27] = \$length ?: self::MAX_VARCHAR_LENGTH;
                break;
            case \x27text\x27:
                \$schemaType        = (str_contains(\$alias, \x27description\x27)) ? \x27text\x27 : \x27string\x27;
                \$options[\x27length\x27] = \$length;
                break;
            case \x27multiselect\x27:
                \$schemaType        = \x27text\x27;
                \$options[\x27length\x27] = 65535;
                break;
            case \x27html\x27:
            default:
                \$schemaType = \x27text\x27;
        }

        if (\x27string\x27 === \$schemaType && empty(\$options[\x27length\x27])) {
            \$options[\x27length\x27] = self::MAX_VARCHAR_LENGTH;
        }

        return [
            \x27name\x27    => \$alias,
            \x27type\x27    => \$schemaType,
            \x27options\x27 => \$options,
        ];
    }

    /**
     * @param mixed[] \$schemaDefinition
     */
    public static function getFieldCharLengthLimit(array \$schemaDefinition): ?int
    {
        \$length = \$schemaDefinition[\x27options\x27][\x27length\x27] ?? null;
        \$type   = \$schemaDefinition[\x27type\x27] ?? null;

        return match (\$type) {
            \x27string\x27 => \$length ?? ClassMetadataBuilder::MAX_VARCHAR_INDEXED_LENGTH,
            \x27text\x27   => \$length,
            default  => null,
        };
    }

    /**
     * Get the MySQL database type based on the field type.
     */
    public function getSchemaDefinitionNonStatic(string \$alias, string \$type, bool \$isUnique = false, ?int \$length = null): array
    {
        return self::getSchemaDefinition(\$alias, \$type, \$isUnique, \$length);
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
        return "@bundles/LeadBundle/Field/SchemaDefinition.php";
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
        return new Source("", "@bundles/LeadBundle/Field/SchemaDefinition.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/SchemaDefinition.php");
    }
}
