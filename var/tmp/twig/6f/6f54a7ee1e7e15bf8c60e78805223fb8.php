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

/* @bundles/CoreBundle/Helper/InputHelper.php */
class __TwigTemplate_19a80aeb3794865f79d533a0bd7f3aa7 extends Template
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

use GuzzleHttp\\Psr7\\Query;
use Joomla\\Filter\\InputFilter;

class InputHelper
{
    /**
     * String filter.
     */
    private static ?InputFilter \$stringFilter = null;

    /**
     * HTML filter.
     */
    private static ?InputFilter \$htmlFilter = null;

    private static ?InputFilter \$strictHtmlFilter = null;

    /**
     * Adjust the boolean values from text to boolean.
     * Do not convert null to false.
     * Do not convert invalid values to false, but return null.
     *
     * @param bool|int|string|null \$value
     *
     * @return bool|null
     */
    public static function boolean(\$value)
    {
        return match (strtoupper((string) \$value)) {
            \x27T\x27, \x27Y\x27 => true,
            \x27F\x27, \x27N\x27 => false,
            default => filter_var(\$value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
        };
    }

    /**
     * @param bool \$html
     * @param bool \$strict
     *
     * @return InputFilter
     */
    private static function getFilter(\$html = false, \$strict = false)
    {
        if (empty(self::\$htmlFilter)) {
            // Most of Mautic\x27s HTML uses include full HTML documents so use blacklist method
            self::\$htmlFilter               = new InputFilter([], [], 1, 1);
            self::\$htmlFilter->blockedTags  = [
                \x27applet\x27,
                \x27bgsound\x27,
                \x27base\x27,
                \x27basefont\x27,
                \x27embed\x27,
                \x27frame\x27,
                \x27frameset\x27,
                \x27ilayer\x27,
                \x27layer\x27,
                \x27object\x27,
            ];

            self::\$htmlFilter->blockedAttributes = [
                \x27codebase\x27,
                \x27dynsrc\x27,
                \x27lowsrc\x27,
            ];

            // Strict HTML - basic one liner formating really
            self::\$strictHtmlFilter = new InputFilter(
                [
                    \x27b\x27,
                    \x27i\x27,
                    \x27u\x27,
                    \x27em\x27,
                    \x27strong\x27,
                    \x27a\x27,
                    \x27span\x27,
                ], [], 0, 1);

            self::\$strictHtmlFilter->blockedAttributes = [
                \x27codebase\x27,
                \x27dynsrc\x27,
                \x27lowsrc\x27,
            ];

            // Standard behavior if HTML is not specifically used
            self::\$stringFilter = new InputFilter();
        }

        return match (true) {
            \$html   => (\$strict) ? self::\$strictHtmlFilter : self::\$htmlFilter,
            default => self::\$stringFilter,
        };
    }

    /**
     * Wrapper to InputHelper.
     *
     * @return mixed
     */
    public static function __callStatic(\$name, \$arguments)
    {
        return self::getFilter()->clean(\$arguments[0], \$name);
    }

    /**
     * Wrapper function to clean inputs.  \$mask can be an array of keys as the field names and values as the cleaning
     * function to be used for the specific field.
     *
     * @param mixed \$value
     * @param mixed \$mask
     * @param bool  \$urldecode
     *
     * @return mixed
     */
    public static function _(\$value, \$mask = \x27clean\x27, \$urldecode = false)
    {
        if (is_array(\$value)) {
            foreach (\$value as \$k => &\$v) {
                \$useMask = \x27filter\x27;
                if (is_array(\$mask)) {
                    if (array_key_exists(\$k, \$mask)) {
                        if (is_array(\$mask[\$k])) {
                            \$useMask = \$mask[\$k];
                        } elseif (method_exists(self::class, \$mask[\$k])) {
                            \$useMask = \$mask[\$k];
                        }
                    } elseif (is_array(\$v)) {
                        // Likely a collection so use the same mask
                        \$useMask = \$mask;
                    }
                } elseif (method_exists(self::class, \$mask)) {
                    \$useMask = \$mask;
                }

                if (is_array(\$v)) {
                    \$v = self::_(\$v, \$useMask, \$urldecode);
                } elseif (\x27filter\x27 === \$useMask) {
                    \$v = self::getFilter()->clean(\$v, \$useMask);
                } elseif (null !== \$v) {
                    \$v = self::\$useMask(\$v, \$urldecode);
                }
            }

            return \$value;
        } elseif (null === \$value) {
            return \$value;
        } elseif (is_string(\$mask) && method_exists(self::class, \$mask)) {
            return self::\$mask(\$value, \$urldecode);
        }

        return self::getFilter()->clean(\$value, \$mask);
    }

    /**
     * Cleans value by HTML-escaping \x27\"<>& and characters with ASCII value less than 32.
     *
     * @param bool|false \$urldecode
     *
     * @return mixed|string
     */
    public static function clean(\$value, \$urldecode = false)
    {
        if (is_array(\$value)) {
            foreach (\$value as &\$v) {
                \$v = self::clean(\$v, \$urldecode);
            }

            return \$value;
        } elseif (\$urldecode) {
            \$value = urldecode(\$value);
        }

        return filter_var(\$value, FILTER_SANITIZE_SPECIAL_CHARS);
    }

    /**
     * Strips tags.
     */
    public static function string(string \$value, bool \$urldecode = false): string
    {
        if (\$urldecode) {
            \$value = urldecode(\$value);
        }

        return self::filter_string_polyfill(\$value);
    }

    /**
     * Strips non-alphanumeric characters.
     *
     * @param string[] \$allowedCharacters
     */
    public static function alphanum(string \$value, bool \$urldecode = false, ?string \$convertSpacesTo = null, array \$allowedCharacters = []): string
    {
        if (\$urldecode) {
            \$value = urldecode(\$value);
        }

        if (\$convertSpacesTo) {
            \$value               = str_replace(\x27 \x27, \$convertSpacesTo, \$value);
            \$allowedCharacters[] = \$convertSpacesTo;
        }

        \$delimiter = \x27~\x27;
        if (false && in_array(\$delimiter, \$allowedCharacters)) {
            \$delimiter = \x27#\x27;
        }

        if (!empty(\$allowedCharacters)) {
            \$regex = \$delimiter.\x27[^0-9a-z\x27.preg_quote(implode(\x27\x27, \$allowedCharacters)).\x27]+\x27.\$delimiter.\x27i\x27;
        } else {
            \$regex = \$delimiter.\x27[^0-9a-z]+\x27.\$delimiter.\x27i\x27;
        }

        return trim(preg_replace(\$regex, \x27\x27, (string) \$value));
    }

    /**
     * Returns a satnitized string which can be used in a file system.
     * Attaches the file extension if provided.
     *
     * @param string \$value
     * @param string \$extension
     *
     * @return string
     */
    public static function filename(\$value, \$extension = null)
    {
        \$value = str_replace(\x27 \x27, \x27_\x27, \$value);

        \$sanitized = preg_replace(\"/[^a-z0-9\\.\\_-]/\", \x27\x27, strtolower(\$value));
        \$sanitized = preg_replace(\"/^\\.\\./\", \x27\x27, strtolower(\$sanitized));

        if (null === \$extension) {
            return \$sanitized;
        }

        return sprintf(\x27%s.%s\x27, \$sanitized, \$extension);
    }

    /**
     * Returns raw value.
     *
     * @param bool|false \$urldecode
     *
     * @return string
     */
    public static function raw(\$value, \$urldecode = false)
    {
        if (\$urldecode) {
            \$value = urldecode(\$value);
        }

        return \$value;
    }

    /**
     * Removes all characters except those allowed in URLs.
     *
     * @param bool|false         \$urldecode
     * @param array<string>|null \$allowedProtocols
     * @param mixed              \$defaultProtocol
     * @param array<string>      \$removeQuery
     * @param bool|false         \$ignoreFragment
     *
     * @return mixed|string
     */
    public static function url(\$value, \$urldecode = false, \$allowedProtocols = null, \$defaultProtocol = null, \$removeQuery = [], \$ignoreFragment = false)
    {
        if (\$urldecode) {
            \$value = urldecode(\$value);
        }

        if (empty(\$allowedProtocols)) {
            \$allowedProtocols = [\x27https\x27, \x27http\x27, \x27ftp\x27];
        }
        if (empty(\$defaultProtocol)) {
            \$defaultProtocol = \x27http\x27;
        }

        \$value = filter_var(\$value, FILTER_SANITIZE_URL);
        \$parts = parse_url(\$value);

        if (!\$parts || !filter_var(\$value, FILTER_VALIDATE_URL)) {
            // This is a bad URL so just clean the whole thing and return it
            return self::clean(\$value);
        }

        \$parts[\x27scheme\x27] ??= \$defaultProtocol;
        if (!in_array(\$parts[\x27scheme\x27], \$allowedProtocols)) {
            \$parts[\x27scheme\x27] = \$defaultProtocol;
        }

        if (!empty(\$parts[\x27query\x27])) {
            \$query = Query::parse(\$parts[\x27query\x27]);

            // remove specified keys from the query
            foreach (\$removeQuery as \$q) {
                if (isset(\$query[\$q])) {
                    unset(\$query[\$q]);
                }
            }

            // http_build_query urlencodes to RFC 1738 by default.
            // We change the encoding_type to RFC3986 so that spaces aren\x27t encoded as +.
            \$parts[\x27query\x27] = Query::build(\$query, PHP_QUERY_RFC3986);
        }

        return
            // already clean due to the exclusion list above
            (!empty(\$parts[\x27scheme\x27]) ? \$parts[\x27scheme\x27].\x27://\x27 : \x27\x27).
            // strip tags that could be embedded in the username or password
            (!empty(\$parts[\x27user\x27]) ? strip_tags(\$parts[\x27user\x27]).\x27:\x27 : \x27\x27).
            (!empty(\$parts[\x27pass\x27]) ? strip_tags(\$parts[\x27pass\x27]).\x27@\x27 : \x27\x27).
            // should be caught by FILTER_VALIDATE_URL if the host has invalid characters
            (!empty(\$parts[\x27host\x27]) ? \$parts[\x27host\x27] : \x27\x27).
            // type cast to int
            (!empty(\$parts[\x27port\x27]) ? \x27:\x27.(int) \$parts[\x27port\x27] : \x27\x27).
            // strip tags that could be embedded in a path
            (!empty(\$parts[\x27path\x27]) ? strip_tags(\$parts[\x27path\x27]) : \x27\x27).
            // cleaned through the parse_str (urldecode) and http_build_query (urlencode) above
            (!empty(\$parts[\x27query\x27]) ? \x27?\x27.\$parts[\x27query\x27] : \x27\x27).
            // strip tags that could be embedded in the fragment
            (!\$ignoreFragment && !empty(\$parts[\x27fragment\x27]) ? \x27#\x27.strip_tags(\$parts[\x27fragment\x27]) : \x27\x27);
    }

    /**
     * Removes all characters except those allowed in emails.
     *
     * @param bool|false \$urldecode
     */
    public static function email(\$value, \$urldecode = false): string
    {
        if (\$urldecode) {
            \$value = urldecode(\$value);
        }

        \$value = substr(\$value, 0, 254);
        \$value = filter_var(\$value, FILTER_SANITIZE_EMAIL);

        return trim(\$value);
    }

    /**
     * Returns a clean array.
     *
     * @param bool|false \$urldecode
     *
     * @return array|mixed|string
     */
    public static function cleanArray(\$value, \$urldecode = false)
    {
        \$value = self::clean(\$value, \$urldecode);

        // Return empty array for empty values
        if (empty(\$value)) {
            return [];
        }

        // Put a value into array if not an array
        if (!is_array(\$value)) {
            \$value = [\$value];
        }

        return \$value;
    }

    /**
     * Returns clean HTML.
     *
     * @param string[]|string \$value
     *
     * @return mixed|string
     */
    public static function html(\$value)
    {
        if (is_array(\$value)) {
            foreach (\$value as &\$val) {
                \$val = self::html(\$val);
            }
        } else {
            // Special handling for doctype
            \$doctypeFound = preg_match(\x27/(<!DOCTYPE(.*?)>)/is\x27, (string) \$value, \$doctype);
            // Special handling for CDATA tags
            \$value = str_replace([\x27<![CDATA[\x27, \x27]]>\x27], [\x27<mcdata>\x27, \x27</mcdata>\x27], (string) \$value, \$cdataCount);
            // Special handling for conditional blocks
            preg_match_all(\"/<!--\\[if(.*?)\\]>(.*?)(?:\\<\\!\\-\\-)?<!\\[endif\\]-->/is\", \$value, \$matches);
            if (!empty(\$matches[0])) {
                \$from = [];
                \$to   = [];
                foreach (\$matches[0] as \$key=>\$match) {
                    \$from[]   = \$match;
                    \$startTag = \x27<mcondition>\x27;
                    \$endTag   = \x27</mcondition>\x27;
                    if (str_contains(\$match, \x27<!--<![endif]-->\x27)) {
                        \$startTag = \x27<mconditionnonoutlook>\x27;
                        \$endTag   = \x27</mconditionnonoutlook>\x27;
                    }
                    \$to[] = \$startTag.\x27<mif>\x27.\$matches[1][\$key].\x27</mif>\x27.\$matches[2][\$key].\$endTag;
                }
                \$value = str_replace(\$from, \$to, \$value);
            }

            // Special handling for XML tags used in Outlook optimized emails <o:*/> and <w:/>
            \$value = preg_replace_callback(
                \"/<\\/*[o|w|v]:[^>]*>/is\",
                fn (\$matches): string => \x27<mencoded>\x27.htmlspecialchars(\$matches[0]).\x27</mencoded>\x27,
                \$value, -1, \$needsDecoding);

            // Special handling for script tags
            \$value = preg_replace_callback(
                \"/<script>(.*?)<\\/script>/is\",
                fn (\$matches): string => \x27<mscript>\x27.base64_encode(\$matches[0]).\x27</mscript>\x27,
                \$value, -1, \$needsScriptDecoding);

            // Special handling for HTML comments
            \$value = str_replace([\x27<!-->\x27, \x27<!--\x27, \x27-->\x27], [\x27<mcomment></mcomment>\x27, \x27<mcomment>\x27, \x27</mcomment>\x27], \$value, \$commentCount);

            // Check for non-ASCII characters
            \$hasUnicode = mb_check_encoding(\$value, \x27UTF-8\x27) && preg_match(\x27/[^\\x00-\\x7F]/\x27, \$value);

            \$value = self::getFilter(true)->clean(\$value, \$hasUnicode ? \x27raw\x27 : \x27html\x27);

            // After cleaning encode the value
            \$value = \$hasUnicode ? rawurldecode(\$value) : \$value;

            // Was a doctype found?
            if (\$doctypeFound && false === \$hasUnicode) {
                \$value = \"\$doctype[0]\$value\";
            }

            if (\$cdataCount) {
                \$value = str_replace([\x27<mcdata>\x27, \x27</mcdata>\x27], [\x27<![CDATA[\x27, \x27]]>\x27], \$value);
            }

            if (!empty(\$matches[0])) {
                // Special handling for conditional blocks
                \$value = preg_replace(\"/<mconditionnonoutlook><mif>(.*?)<\\/mif>(.*?)<\\/mconditionnonoutlook>/is\", \x27<!--[if\$1]>\$2<!--<![endif]-->\x27, \$value);
                \$value = preg_replace(\"/<mcondition><mif>(.*?)<\\/mif>(.*?)<\\/mcondition>/is\", \x27<!--[if\$1]>\$2<![endif]-->\x27, \$value);
            }

            if (\$commentCount) {
                \$value = str_replace([\x27<mcomment>\x27, \x27</mcomment>\x27], [\x27<!--\x27, \x27-->\x27], \$value);
            }

            if (\$needsDecoding) {
                \$value = preg_replace_callback(
                    \"/<mencoded>(.*?)<\\/mencoded>/is\",
                    fn (\$matches): string => htmlspecialchars_decode(\$matches[1]),
                    \$value);
            }

            if (\$needsScriptDecoding) {
                \$value = preg_replace_callback(
                    \"/<mscript>(.*?)<\\/mscript>/is\",
                    fn (\$matches): string => base64_decode(\$matches[1]),
                    \$value);
            }
        }

        return \$value;
    }

    /**
     * Allows tags \x27b\x27, \x27i\x27, \x27u\x27, \x27em\x27, \x27strong\x27, \x27a\x27, \x27span\x27.
     *
     * @return mixed|string
     */
    public static function strict_html(\$value)
    {
        if (is_array(\$value)) {
            foreach (\$value as &\$val) {
                \$val = self::strict_html(\$val);
            }
        }

        return self::getFilter(true, true)->clean(\$value, \x27html\x27);
    }

    /**
     * Converts UTF8 into Latin.
     */
    public static function transliterate(\$value): string|false
    {
        \$transId = \x27Any-Latin; Latin-ASCII\x27;
        if (function_exists(\x27transliterator_transliterate\x27) && \$trans = \\Transliterator::create(\$transId)) {
            // Use intl by default
            return \$trans->transliterate((string) \$value);
        }

        return \\URLify::transliterate((string) \$value);
    }

    public static function transliterateFilename(string \$filename): string
    {
        \$pathInfo = pathinfo(\$filename);
        \$filename = self::alphanum(self::transliterate(\$pathInfo[\x27filename\x27]), false, \x27-\x27);
        if (isset(\$pathInfo[\x27extension\x27])) {
            \$filename .= \x27.\x27.\$pathInfo[\x27extension\x27];
        }

        return \$filename;
    }

    public static function minifyHTML(string \$html): string
    {
        if (\x27\x27 === trim(\$html)) {
            return \$html;
        }
        // Remove extra white-space(s) between HTML attribute(s)
        \$html = preg_replace_callback(\x27#<([^\\/\\s<>!]+)(?:\\s+([^<>]*?)\\s*|\\s*)(\\/?)>#s\x27, fn (\$matches): string => \x27<\x27.\$matches[1].preg_replace(
            \x27#([^\\s=]+)(\\=([\\\x27\"]?)(.*?)\\3)?(\\s+|\$)#s\x27,
            \x27 \$1\$2\x27,
            \$matches[2]
        ).\$matches[3].\x27>\x27, str_replace(\"\\r\", \x27\x27, \$html));
        // Minify inline CSS declaration(s)
        if (str_contains(\$html, \x27 style=\x27)) {
            \$html = preg_replace_callback(\x27#<([^<]+?)\\s+style=([\\\x27\"])(.*?)\\2(?=[\\/\\s>])#s\x27, fn (\$matches): string => \x27<\x27.\$matches[1].\x27 style=\x27.\$matches[2].self::minifyCss(\$matches[3]).\$matches[2], \$html);
        }

        \$html = preg_replace(
            [
                // t = text
                // o = tag open
                // c = tag close
                // Keep important white-space(s) after self-closing HTML tag(s)
                \x27#<(img|input)(>| .*?>)#s\x27,
                // Remove a line break and two or more white-space(s) between tag(s)
                \x27#(<!--.*?-->)|(>)(?:\\n*|\\s{2,})(<)|^\\s*|\\s*\$#s\x27,
                \x27#(<!--.*?-->)|(?<!\\>)\\s+(<\\/.*?>)|(<[^\\/]*?>)\\s+(?!\\<)#s\x27,
                // t+c || o+t
                \x27#(<!--.*?-->)|(<[^\\/]*?>)\\s+(<[^\\/]*?>)|(<\\/.*?>)\\s+(<\\/.*?>)#s\x27,
                // o+o || c+c
                \x27#(<!--.*?-->)|(<\\/.*?>)\\s+(\\s)(?!\\<)|(?<!\\>)\\s+(\\s)(<[^\\/]*?\\/?>)|(<[^\\/]*?\\/?>)\\s+(\\s)(?!\\<)#s\x27,
                // c+t || t+o || o+t -- separated by long white-space(s)
                \x27#(<!--.*?-->)|(<[^\\/]*?>)\\s+(<\\/.*?>)#s\x27,
                // empty tag
                \x27#<(img|input)(>| .*?>)<\\/\\1>#s\x27,
                // reset previous fix
                \x27#(&nbsp;)&nbsp;(?![<\\s])#\x27,
                // clean up ...
                \x27#(?<=\\>)(&nbsp;)(?=\\<)#\x27,
                // --ibid
            ],
            [
                \x27<\$1\$2</\$1>\x27,
                \x27\$1\$2\$3\x27,
                \x27\$1\$2\$3\x27,
                \x27\$1\$2\$3\$4\$5\x27,
                \x27\$1\$2\$3\$4\$5\$6\$7\x27,
                \x27\$1\$2\$3\x27,
                \x27<\$1\$2\x27,
                \x27\$1 \x27,
                \x27\$1\x27,
            ],
            \$html
        );

        return str_replace([\"\\r\", \"\\n\"], \x27 \x27, \$html);
    }

    private static function minifyCss(string \$css): string
    {
        \$css = preg_replace(\x27/\\s*([:;{}])\\s*/\x27, \x27\$1\x27, preg_replace(\x27/\\s+/\x27, \x27 \x27, \$css));
        // Remove comments
        \$css = preg_replace(\x27/\\/\\*[^*]*\\*+([^\\/*][^*]*\\*+)*\\//\x27, \x27\x27, \$css);
        // Remove whitespace
        \$css = preg_replace(\x27/\\s+/\x27, \x27 \x27, \$css);
        // Remove leading and trailing whitespace
        \$css = trim(\$css);
        // Replace multiple semicolons with one
        \$css = preg_replace(\x27/;(?=;)/\x27, \x27\x27, \$css);
        // Replace multiple whitespaces with one
        \$css = preg_replace(\x27/(\\s+)/\x27, \x27 \x27, \$css);
        // Replace 0(px,em,%, etc) with 0
        \$css = preg_replace(\x27/(:| )0(\\.\\d+)?(%|em|ex|px|in|cm|mm|pt|pc)/i\x27, \x27\${1}0\x27, \$css);

        return \$css;
    }

    /**
     * Needed to support PHP 8.1 without changing behavior.
     *
     * @see https://stackoverflow.com/questions/69207368/constant-filter-sanitize-string-is-deprecated
     */
    private static function filter_string_polyfill(string \$string): string
    {
        return preg_replace(\x27/\\x00|<[^>]*>?/\x27, \x27\x27, \$string);
    }

    /**
     * Strip disallowed HTML tags from a string.
     *
     * @param string[] \$allowedTags
     */
    public static function stripTags(string \$input, array \$allowedTags = []): string
    {
        \$allowed = implode(\x27\x27, array_map(fn (\$tag) => \"<\$tag>\", \$allowedTags));

        return strip_tags(\$input, \$allowed);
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
        return "@bundles/CoreBundle/Helper/InputHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/InputHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/InputHelper.php");
    }
}
