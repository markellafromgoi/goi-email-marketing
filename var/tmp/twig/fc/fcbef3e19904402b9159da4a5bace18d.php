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

/* @bundles/CoreBundle/Helper/AbstractFormFieldHelper.php */
class __TwigTemplate_5b7b179e85d2cb4e912d208aa0dd93a8 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Mautic\\CoreBundle\\Helper\\ListParser\\ArrayListParser;
use Mautic\\CoreBundle\\Helper\\ListParser\\BarListParser;
use Mautic\\CoreBundle\\Helper\\ListParser\\Exception\\FormatNotSupportedException;
use Mautic\\CoreBundle\\Helper\\ListParser\\JsonListParser;
use Mautic\\CoreBundle\\Helper\\ListParser\\ListParserInterface;
use Mautic\\CoreBundle\\Helper\\ListParser\\ValueListParser;
use Mautic\\CoreBundle\\Translation\\Translator;

abstract class AbstractFormFieldHelper
{
    /**
     * Json encoded format.
     */
    public const FORMAT_JSON = \x27json\x27;

    /**
     * Bar format value1|value2.
     */
    public const FORMAT_BAR = \x27bar\x27;

    /**
     * Simple value => label array.
     */
    public const FORMAT_SIMPLE_ARRAY = \x27simple_array\x27;

    /**
     * Array [[\x27value\x27 => \x27value\x27, \x27label\x27 => \x27label\x27] ..].
     */
    public const FORMAT_ARRAY = \x27array\x27;

    /**
     * @var string
     */
    protected \$translationKeyPrefix;

    /**
     * @var Translator
     */
    protected \$translator;

    /**
     * @return mixed
     */
    abstract public function setTranslationKeyPrefix();

    /**
     * @return mixed
     */
    abstract public function getTypes();

    public function __construct()
    {
        \$this->setTranslationKeyPrefix();
    }

    public function setTranslator(Translator \$translator): void
    {
        \$this->translator = \$translator;
    }

    /**
     * @param array \$customFields
     *
     * @return array
     */
    public function getChoiceList(\$customFields = [])
    {
        \$choices = [];

        foreach (\$this->getTypes() as \$v => \$type) {
            \$choices[\$this->translator->transConditional(\"mautic.core.type.{\$v}\", \"{\$this->translationKeyPrefix}{\$v}\")] = \$v;
        }

        foreach (\$customFields as \$v => \$f) {
            \$choices[\$this->translator->trans(\$f[\x27label\x27])] = \$v;
        }

        ksort(\$choices);

        return \$choices;
    }

    /**
     * Format a string into an array.
     *
     * @param mixed \$list                      List to parse
     * @param bool  \$removeEmpty               @deprecated Kept for BC with method signature
     * @param bool  \$deprecatedIgnoreNumerical @deprecated Flag was introduced to support boolean choice lists; use parseBooleanList instead
     *
     * @return array
     */
    public static function parseList(\$list, \$removeEmpty = true, \$deprecatedIgnoreNumerical = false)
    {
        if (\$deprecatedIgnoreNumerical) {
            // BC support for support
            return static::parseBooleanList(\$list);
        }

        return static::parseChoiceList(
            self::parseListsWithParsers(
                \$list,
                [
                    new JsonListParser(),
                    new BarListParser(),
                    new ValueListParser(),
                    new ArrayListParser(),
                ]
            )
        );
    }

    /**
     * Same as parseList method above but it will return labels as keys.
     *
     * @param mixed \$list
     *
     * @return mixed[]
     */
    public static function parseListForChoices(\$list): array
    {
        return static::parseChoiceList(
            self::parseListsWithParsers(
                \$list,
                [
                    new JsonListParser(),
                    new BarListParser(),
                    new ValueListParser(),
                    new ArrayListParser(),
                ]
            ),
            true
        );
    }

    /**
     * @param mixed \$list
     *
     * @return mixed[]
     */
    public static function parseBooleanList(\$list): array
    {
        return static::parseChoiceList(
            self::parseListsWithParsers(
                \$list,
                [
                    new JsonListParser(),
                    new BarListParser(),
                    new ValueListParser(),
                ]
            )
        );
    }

    /**
     * @return mixed[]|string|false
     */
    public static function formatList(string \$format, \$choices)
    {
        switch (\$format) {
            case self::FORMAT_JSON:
                return json_encode(\$choices);
            case self::FORMAT_BAR:
                return implode(\x27|\x27, \$choices);
            case self::FORMAT_SIMPLE_ARRAY:
                if (isset(\$choices[0]) && isset(\$choices[0][\x27label\x27])) {
                    \$array = [];

                    foreach (\$choices as \$choice) {
                        \$array[\$choice[\x27value\x27]] = \$choice[\x27label\x27];
                    }

                    return \$array;
                }

                return \$choices;
            case self::FORMAT_ARRAY:
                \$array = [];
                foreach (\$choices as \$value => \$label) {
                    \$array[] = [
                        \x27label\x27 => \$label,
                        \x27value\x27 => \$value,
                    ];
                }

                return \$array;
        }

        return false;
    }

    protected static function parseChoiceList(array \$list, bool \$labelsAsKeys = false)
    {
        \$choices = [];
        foreach (\$list as \$value => \$label) {
            if (is_array(\$label) && array_key_exists(\x27value\x27, \$label)) {
                \$value = \$label[\x27value\x27];
                \$label = \$label[\x27label\x27];

                if (\x27\x27 === \$value || null === \$value) {
                    // Value is empty which can\x27t work as a key
                    continue;
                }

                \$choices = self::appendChoice(\$choices, \$label, \$value, \$labelsAsKeys);

                continue;
            }

            if ((\x27\x27 === \$label || null === \$label) && (\x27\x27 === \$value || null === \$value)) {
                // Both label and value are empty which can\x27t work as choices
                continue;
            }

            if (is_array(\$label)) {
                // Process the label as an array as this is likely an option group
                \$key = trim(html_entity_decode(\$value, ENT_QUOTES));

                \$choices[\$key] = static::parseChoiceList(\$label);
                continue;
            }

            \$choices = self::appendChoice(\$choices, \$label, \$value, \$labelsAsKeys);
        }

        return \$choices;
    }

    /**
     * @param mixed[] \$choices
     *
     * @return mixed[]
     */
    private static function appendChoice(array \$choices, string \$label, string \$value, bool \$labelsAsKeys = false): array
    {
        \$label = trim(html_entity_decode(\$label, ENT_QUOTES));
        \$value = trim(html_entity_decode(\$value, ENT_QUOTES));

        if (\$labelsAsKeys) {
            \$choices[\$label] = \$value;
        } else {
            \$choices[\$value] = \$label;
        }

        return \$choices;
    }

    /**
     * @param mixed                 \$list
     * @param ListParserInterface[] \$parsers
     *
     * @return mixed[]
     */
    private static function parseListsWithParsers(\$list, array \$parsers): array
    {
        foreach (\$parsers as \$parser) {
            try {
                \$list = \$parser->parse(\$list);
            } catch (FormatNotSupportedException) {
                continue;
            }
        }

        return \$list;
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
        return "@bundles/CoreBundle/Helper/AbstractFormFieldHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/AbstractFormFieldHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/AbstractFormFieldHelper.php");
    }
}
