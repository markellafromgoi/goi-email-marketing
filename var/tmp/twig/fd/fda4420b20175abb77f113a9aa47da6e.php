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

/* @bundles/LeadBundle/Entity/CustomFieldEntityTrait.php */
class __TwigTemplate_8a5e9b20d8008bc06418fb3ff37ed309 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\LeadBundle\\Field\\SchemaDefinition;
use Mautic\\LeadBundle\\Helper\\CustomFieldHelper;
use Mautic\\LeadBundle\\Helper\\CustomFieldValueHelper;

trait CustomFieldEntityTrait
{
    /**
     * Used by Mautic to populate the fields pulled from the DB.
     *
     * @var array
     */
    protected \$fields = [];

    /**
     * Just a place to store updated field values so we don\x27t have to loop through them again comparing.
     *
     * @var array
     */
    protected \$updatedFields = [];

    /**
     * A place events can use to pass data around on the object to prevent issues like creating a contact and having it processed to be sent back
     * to the origin of creation in a webhook.
     *
     * @var array
     */
    protected \$eventData = [];

    /**
     * @return bool
     */
    public function __get(\$name)
    {
        return \$this->getFieldValue(strtolower(\$name));
    }

    /**
     * @return \$this
     */
    public function __set(\$name, \$value)
    {
        return \$this->addUpdatedField(strtolower(\$name), \$value);
    }

    /**
     * @param string \$name
     *
     * @return mixed
     */
    public function __call(\$name, \$arguments)
    {
        \$isSetter = str_starts_with(\$name, \x27set\x27);
        \$isGetter = str_starts_with(\$name, \x27get\x27);

        if ((\$isSetter && array_key_exists(0, \$arguments)) || \$isGetter) {
            \$fieldRequested = mb_strtolower(mb_substr(\$name, 3));
            \$fields         = \$this->getProfileFields();

            if (array_key_exists(\$fieldRequested, \$fields)) {
                return (\$isSetter) ? \$this->addUpdatedField(\$fieldRequested, \$arguments[0]) : \$this->getFieldValue(\$fieldRequested);
            }
        }

        return parent::__call(\$name, \$arguments);
    }

    public function setFields(\$fields): void
    {
        \$this->fields = CustomFieldValueHelper::normalizeValues(\$fields);
    }

    /**
     * @param bool \$ungroup
     *
     * @return array
     */
    public function getFields(\$ungroup = false)
    {
        if (\$ungroup && isset(\$this->fields[\x27core\x27])) {
            \$return = [];
            foreach (\$this->fields as \$fields) {
                \$return += \$fields;
            }

            return \$return;
        }

        return \$this->fields;
    }

    /**
     * Add an updated field to persist to the DB and to note changes.
     *
     * @param string \$oldValue
     *
     * @return \$this
     */
    public function addUpdatedField(\$alias, \$value, \$oldValue = null)
    {
        // Don\x27t allow overriding ID
        if (\x27id\x27 === \$alias) {
            return \$this;
        }

        \$property = (defined(\x27self::FIELD_ALIAS\x27)) ? str_replace(self::FIELD_ALIAS, \x27\x27, \$alias) : \$alias;
        \$field    = \$this->getField(\$alias);
        \$setter   = \x27set\x27.ucfirst(\$property);

        if (null == \$oldValue) {
            \$oldValue = \$this->getFieldValue(\$alias);
        } elseif (\$field) {
            \$oldValue = CustomFieldHelper::fixValueType(\$field[\x27type\x27], \$oldValue);
        }

        if (property_exists(\$this, \$property) && method_exists(\$this, \$setter)) {
            // Fixed custom field so use the setter but don\x27t get caught in a loop such as a custom field called \"notes\"
            // Set empty value as null
            if (\x27\x27 === \$value) {
                \$value = null;
            }
            \$this->\$setter(\$value);
        }

        if (is_string(\$value)) {
            \$value = trim(\$value);
            if (\x27\x27 === \$value) {
                // Ensure value is null for consistency
                \$value = null;

                if (\x27\x27 === \$oldValue) {
                    \$oldValue = null;
                }
            }
        } elseif (is_array(\$value)) {
            // Flatten the array
            \$value = implode(\x27|\x27, \$value);
        }

        if (\$field) {
            \$value = CustomFieldHelper::fixValueType(\$field[\x27type\x27], \$value);
        }

        if (\$oldValue !== \$value && !((\x27\x27 === \$oldValue && null === \$value) || (null === \$oldValue && \x27\x27 === \$value))) {
            \$this->addChange(\x27fields\x27, [\$alias => [\$oldValue, \$value]]);
            \$this->updatedFields[\$alias] = \$value;
        }

        return \$this;
    }

    /**
     * Get the array of updated fields.
     *
     * @return array
     */
    public function getUpdatedFields()
    {
        return \$this->updatedFields;
    }

    /**
     * @param string      \$field
     * @param string|null \$group
     *
     * @return mixed
     */
    public function getFieldValue(\$field, \$group = null)
    {
        if (property_exists(\$this, \$field)) {
            \$value = \$this->{\x27get\x27.ucfirst(\$field)}();

            if (null !== \$value) {
                return \$value;
            }
        }

        if (array_key_exists(\$field, \$this->updatedFields)) {
            return \$this->updatedFields[\$field];
        }

        if (\$field = \$this->getField(\$field, \$group)) {
            return CustomFieldHelper::fixValueType(\$field[\x27type\x27], \$field[\x27value\x27]);
        }

        return null;
    }

    /**
     * Get field details.
     *
     * @param string \$key
     * @param string \$group
     *
     * @return array|false
     */
    public function getField(\$key, \$group = null)
    {
        if (\$group && isset(\$this->fields[\$group][\$key])) {
            return \$this->fields[\$group][\$key];
        }

        foreach (\$this->fields as \$groupFields) {
            foreach (\$groupFields as \$name => \$details) {
                if (\$name == \$key) {
                    return \$details;
                }
            }
        }

        return false;
    }

    /**
     * @return mixed[]
     */
    public function getProfileFields()
    {
        if (isset(\$this->fields[\x27core\x27])) {
            \$fieldValues = [
                \x27id\x27 => \$this->id,
            ];

            foreach (\$this->fields as \$group => \$fields) {
                if (\x27all\x27 === \$group) {
                    continue;
                }

                foreach (\$fields as \$alias => \$field) {
                    \$fieldValues[\$alias] = \$field[\x27value\x27];
                }
            }

            return array_merge(\$fieldValues, \$this->updatedFields);
        }
        // The fields are already flattened

        return \$this->fields;
    }

    public function hasFields(): bool
    {
        return !empty(\$this->fields);
    }

    public function getEventData(\$key)
    {
        return \$this->eventData[\$key] ?? null;
    }

    /**
     * @return \$this
     */
    public function setEventData(\$key, \$value)
    {
        \$this->eventData[\$key] = \$value;

        return \$this;
    }

    protected static function loadFixedFieldMetadata(ClassMetadataBuilder \$builder, array \$fields, array \$customFieldDefinitions)
    {
        foreach (\$fields as \$fieldProperty) {
            \$field = (defined(\x27self::FIELD_ALIAS\x27)) ? self::FIELD_ALIAS.\$fieldProperty : \$fieldProperty;

            \$type = \x27text\x27;
            if (isset(\$customFieldDefinitions[\$field]) && !empty(\$customFieldDefinitions[\$field][\x27type\x27])) {
                \$type = \$customFieldDefinitions[\$field][\x27type\x27];
            }

            \$builder->addNamedField(
                \$fieldProperty,
                SchemaDefinition::getSchemaDefinition(\$field, \$type, !empty(\$customFieldDefinitions[\$field][\x27unique\x27]))[\x27type\x27],
                \$field,
                true
            );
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
        return "@bundles/LeadBundle/Entity/CustomFieldEntityTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/CustomFieldEntityTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/CustomFieldEntityTrait.php");
    }
}
