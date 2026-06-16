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

/* @bundles/LeadBundle/Helper/CustomFieldHelper.php */
class __TwigTemplate_51c76c1a03fb82339f442da8b744f4be extends Template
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

namespace Mautic\\LeadBundle\\Helper;

use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

/**
 * Helper class custom field operations.
 */
class CustomFieldHelper
{
    public const TYPE_BOOLEAN = \x27boolean\x27;

    public const TYPE_NUMBER  = \x27number\x27;

    public const TYPE_SELECT  = \x27select\x27;

    /**
     * Fixes value type for specific field types.
     *
     * @param string \$type
     * @param mixed  \$value
     *
     * @return mixed
     */
    public static function fixValueType(\$type, \$value)
    {
        if (null === \$value) {
            // do not transform null values
            return null;
        }

        return match (\$type) {
            self::TYPE_NUMBER  => is_numeric(\$value) || \x27\x27 === \$value ? (float) \$value : \$value,
            self::TYPE_BOOLEAN => (bool) \$value,
            self::TYPE_SELECT  => is_scalar(\$value) ? (string) \$value : \$value,
            default            => \$value,
        };
    }

    /**
     * @param mixed \$value This value can be at least array, string, null and maybe others
     *
     * @return mixed|string|null
     */
    public static function fieldValueTransfomer(array \$field, \$value, ?DateTimeHelper \$dateTimeHelper = null)
    {
        if (null === \$value) {
            // do not transform null values
            return null;
        }

        \$type = \$field[\x27type\x27];
        switch (\$type) {
            case \x27datetime\x27:
            case \x27date\x27:
            case \x27time\x27:
                // Not sure if this happens anywhere but just in case do not transform empty strings
                if (\x27\x27 === \$value) {
                    return null;
                }

                if (!(\$value instanceof \\DateTimeInterface) && !is_string(\$value)) {
                    throw new \\InvalidArgumentException(\x27Wrong type given. String or DateTimeInterface expected.\x27);
                }

                \$dtHelper = \$dateTimeHelper ?: new DateTimeHelper(\$value, null, \x27local\x27);
                \$dtHelper->setDateTime(\$value);

                switch (\$type) {
                    case \x27datetime\x27:
                        \$value = \$dtHelper->toUtcString(\x27Y-m-d H:i:s\x27);
                        break;
                    case \x27date\x27:
                        \$value = \$dtHelper->toUtcString(\x27Y-m-d\x27);
                        break;
                    case \x27time\x27:
                        \$value = \$dtHelper->toUtcString(\x27H:i:s\x27);
                        break;
                }
                break;
        }

        return \$value;
    }

    /**
     * Transform all fields values.
     *
     * @param mixed[] \$fields
     * @param mixed[] \$values
     *
     * @return mixed[]
     */
    public static function fieldsValuesTransformer(array \$fields, array \$values, ?DateTimeHelper \$dateTimeHelper = null): array
    {
        foreach (\$values as \$alias => &\$value) {
            if (!empty(\$fields[\$alias]) && is_array(\$fields[\$alias])) {
                \$value = self::fieldValueTransfomer(\$fields[\$alias], \$value, \$dateTimeHelper);
            }
        }

        return \$values;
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
        return "@bundles/LeadBundle/Helper/CustomFieldHelper.php";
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
        return new Source("", "@bundles/LeadBundle/Helper/CustomFieldHelper.php", "/var/www/html/mautic/app/bundles/LeadBundle/Helper/CustomFieldHelper.php");
    }
}
