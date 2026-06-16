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

/* @bundles/CoreBundle/Twig/Helper/FormatterHelper.php */
class __TwigTemplate_4b7ba6d86d98bd9240e7bcf9799fc0a3 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Helper;

use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\Serializer;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class FormatterHelper
{
    public const FLOAT_PRECISION = 4;

    public function __construct(
        private DateHelper \$dateHelper,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * Format a string.
     *
     * @param mixed  \$val
     * @param string \$type
     * @param bool   \$textOnly
     * @param int    \$round
     *
     * @return string
     */
    public function _(\$val, \$type = \x27html\x27, \$textOnly = false, \$round = 1)
    {
        if (empty(\$val) && \x27bool\x27 !== \$type && \x27float\x27 !== \$type) {
            return \$val;
        }

        switch (\$type) {
            case \x27array\x27:
                if (!is_array(\$val)) {
                    // assume that it\x27s serialized
                    \$unserialized = Serializer::decode(\$val);
                    if (\$unserialized) {
                        \$val = \$unserialized;
                    }
                }

                \$stringParts = [];
                foreach (\$val as \$v) {
                    if (is_array(\$v)) {
                        \$stringParts = \$this->_(\$v, \x27array\x27, \$textOnly, \$round + 1);
                    } else {
                        \$stringParts[] = InputHelper::clean(\$v);
                    }
                }
                if (1 === \$round) {
                    \$string = implode(\x27; \x27, \$stringParts);
                } else {
                    \$string = implode(\x27, \x27, \$stringParts);
                }
                break;
            case \x27datetime\x27:
                \$string = \$this->dateHelper->toFullConcat(\$val, \x27utc\x27);
                break;
            case \x27time\x27:
                \$string = \$this->dateHelper->toTime(\$val, \x27utc\x27);
                break;
            case \x27date\x27:
                \$string = \$this->dateHelper->toDate(\$val, \x27utc\x27);
                break;
            case \x27url\x27:
                \$url        = InputHelper::url(\$val);
                \$string     = (\$textOnly) ? \$url : \x27<a href=\"\x27.\$url.\x27\" target=\"_blank\">\x27.\$url.\x27</a>\x27;
                break;
            case \x27email\x27:
                \$url    = InputHelper::url(\$val);
                \$string = (\$textOnly) ? \$url : \x27<a href=\"mailto:\x27.\$url.\x27\">\x27.\$url.\x27</a>\x27;
                break;
            case \x27int\x27:
                \$string = strval((int) \$val);
                break;
            case \x27float\x27:
                \$string = number_format((float) \$val, FormatterHelper::FLOAT_PRECISION);
                break;
            case \x27html\x27:
                \$string = InputHelper::strict_html(\$val);
                break;
            case \x27bool\x27:
                \$translate = \$val ? \x27mautic.core.yes\x27 : \x27mautic.core.no\x27;
                \$string    = \$this->translator->trans(\$translate);
                break;
            default:
                \$string = InputHelper::clean(\$val);
                break;
        }

        return \$string;
    }

    /**
     * Converts array to string with provided delimiter
     * Internally, the method uses conversion to json
     * instead of simple implode to cover multidimensional arrays.
     *
     * @param mixed  \$array
     * @param string \$delimiter
     *
     * @return string
     */
    public function arrayToString(\$array, \$delimiter = \x27, \x27)
    {
        if (is_array(\$array)) {
            \$replacements = [
                \x27{\x27    => \x27(\x27,
                \x27}\x27    => \x27)\x27,
                \x27\"\x27    => \x27\x27,
                \x27,\x27    => \$delimiter,
                \x27[]\x27   => \x27undefined\x27,
                \x27null\x27 => \x27undefined\x27,
                \x27:\x27    => \x27 = \x27,
            ];
            \$json = json_encode(\$array);

            return trim(str_replace(array_keys(\$replacements), array_values(\$replacements), \$json), \x27()[]\x27);
        }

        return \$array;
    }

    /**
     * @param string                \$delimeter
     * @param array<string, string> \$array
     */
    public function simpleArrayToHtml(array \$array, \$delimeter = \x27<br />\x27): string
    {
        \$pairs = [];
        foreach (\$array as \$key => \$value) {
            \$pairs[] = \"\$key: \$value\";
        }

        return implode(\$delimeter, \$pairs);
    }

    /**
     * Takes a simple csv list like 1,2,3,4 and returns as an array.
     *
     * @param mixed       \$csv
     * @param string|null \$type
     *
     * @return array<string, string>|array<int, string>
     */
    public function simpleCsvToArray(\$csv, \$type = null): array
    {
        if (!\$csv) {
            return [];
        }

        return array_map(
            function (\$value) use (\$type) {
                \$value = trim(\$value);

                return \$this->_(\$value, \$type);
            },
            explode(\x27,\x27, \$csv)
        );
    }

    /**
     * Takes a string and returns a normalized representation of it.
     *
     * @param mixed \$string
     */
    public function normalizeStringValue(\$string): string
    {
        \$stringIsDate = \\DateTime::createFromFormat(\x27Y-m-d H:i:s\x27, \$string, new \\DateTimeZone(\x27UTC\x27));

        if (\$stringIsDate && (\$string === \$stringIsDate->format(\x27Y-m-d H:i:s\x27))) {
            return \$this->_(\$stringIsDate, \x27datetime\x27);
        }

        return \$string;
    }

    public function getName(): string
    {
        return \x27formatter\x27;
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
        return "@bundles/CoreBundle/Twig/Helper/FormatterHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/FormatterHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/FormatterHelper.php");
    }
}
