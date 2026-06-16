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

/* @bundles/LeadBundle/Helper/CustomFieldValueHelper.php */
class __TwigTemplate_2ffc3ce00fd950276e25e8f421c3730a extends Template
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

use Mautic\\CoreBundle\\Helper\\Serializer;

/**
 * Helper class custom field operations.
 */
class CustomFieldValueHelper
{
    public const TYPE_BOOLEAN     = \x27boolean\x27;

    public const TYPE_SELECT      = \x27select\x27;

    public const TYPE_MULTISELECT = \x27multiselect\x27;

    public static function normalizeValues(array \$customFields): array
    {
        if (isset(\$customFields[\x27core\x27])) {
            foreach (\$customFields as \$group => \$fields) {
                foreach (\$fields as \$alias => \$field) {
                    if (is_array(\$field)) {
                        \$customFields[\$group][\$alias][\x27normalizedValue\x27] = self::normalizeValue(\$field);
                    }
                }
            }
        } else {
            foreach (\$customFields as \$alias => &\$field) {
                if (is_array(\$field)) {
                    \$customFields[\$alias][\x27normalizedValue\x27] = self::normalizeValue(\$field);
                }
            }
        }

        return \$customFields;
    }

    /**
     * @return mixed
     */
    public static function normalizeValue(array \$field)
    {
        \$value      = \$field[\x27value\x27] ?? \x27\x27;
        \$type       = \$field[\x27type\x27] ?? null;
        \$properties = \$field[\x27properties\x27] ?? null;

        return self::normalize(\$value, \$type, \$properties);
    }

    /**
     * @param string \$value
     *
     * @return string
     */
    public static function setValueFromPropertiesList(array \$properties, \$value)
    {
        if (isset(\$properties[\x27list\x27]) && is_array(\$properties[\x27list\x27])) {
            \$list = \$properties[\x27list\x27];
            if (!is_array(\$list)) {
                return \$value;
            }
            foreach (\$list as \$property) {
                if (isset(\$property[\$value])) {
                    return \$property[\$value];
                } elseif (isset(\$property[\x27value\x27]) && \$property[\x27value\x27] == \$value) {
                    return \$property[\x27label\x27];
                }
            }
        }

        return \$value;
    }

    /**
     * @param mixed                          \$value
     * @param string|null                    \$type
     * @param string|array<int, string>|null \$properties
     *
     * @return mixed|string
     */
    public static function normalize(\$value, \$type, \$properties)
    {
        if (\x27\x27 !== \$value && \$type && \$properties) {
            if (!is_array(\$properties)) {
                \$properties = Serializer::decode(\$properties);
            }
            switch (\$type) {
                case self::TYPE_BOOLEAN:
                    foreach (\$properties as \$key => \$property) {
                        if (\x27yes\x27 === \$key && !isset(\$properties[1])) {
                            \$properties[1] = \$property;
                        } elseif (\x27no\x27 === \$key && !isset(\$properties[0])) {
                            \$properties[0] = \$property;
                        }
                    }
                    if (isset(\$properties[\$value])) {
                        \$value = \$properties[\$value];
                    }
                    break;
                case self::TYPE_SELECT:
                    \$value = self::setValueFromPropertiesList(\$properties, \$value);
                    break;
                case self::TYPE_MULTISELECT:
                    \$values = explode(\x27|\x27, \$value);
                    foreach (\$values as &\$val) {
                        \$val = self::setValueFromPropertiesList(\$properties, \$val);
                    }
                    \$value = implode(\x27|\x27, \$values);
                    break;
            }
        }

        return \$value;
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
        return "@bundles/LeadBundle/Helper/CustomFieldValueHelper.php";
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
        return new Source("", "@bundles/LeadBundle/Helper/CustomFieldValueHelper.php", "/var/www/html/mautic/app/bundles/LeadBundle/Helper/CustomFieldValueHelper.php");
    }
}
