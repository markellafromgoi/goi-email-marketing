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

/* @bundles/CoreBundle/Helper/UrlHelper.php */
class __TwigTemplate_84cc60dcbf386ef4817010f8647f0878 extends Template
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

class UrlHelper
{
    /**
     * Append query string to URL.
     *
     * @param string \$url
     * @param string \$appendQueryString
     *
     * @return string
     */
    public static function appendQueryToUrl(\$url, \$appendQueryString)
    {
        \$query     = parse_url(\$url, PHP_URL_QUERY);

        if (\$query) {
            \$appendQueryString = \x27&\x27.\$appendQueryString;
        } else {
            \$appendQueryString = \x27?\x27.\$appendQueryString;
        }

        \$anchorParts = explode(\x27#\x27, \$url);
        // join url without anchor + \$appendQueryString
        \$url = \$anchorParts[0].\$appendQueryString;
        // prevent & or ? twice
        \$url = str_replace([\x27&&\x27, \x27??\x27], [\x27&\x27, \x27?\x27], \$url);

        // anchor
        if (isset(\$anchorParts[1])) {
            \$url = sprintf(\x27%s#%s\x27, \$url, \$anchorParts[1]);
        }

        return \$url;
    }

    /**
     * @return string
     */
    public static function rel2abs(\$rel)
    {
        \$path = \$host = \$scheme = \x27\x27;

        \$ssl    = !empty(\$_SERVER[\x27HTTPS\x27]) && \x27on\x27 == \$_SERVER[\x27HTTPS\x27];
        \$scheme = strtolower(\$_SERVER[\x27SERVER_PROTOCOL\x27]);
        \$scheme = substr(\$scheme, 0, strpos(\$scheme, \x27/\x27)).(\$ssl ? \x27s\x27 : \x27\x27);
        \$port   = \$_SERVER[\x27SERVER_PORT\x27];
        \$port   = ((!\$ssl && \x2780\x27 == \$port) || (\$ssl && \x27443\x27 == \$port)) ? \x27\x27 : \":\$port\";
        \$host   = \$_SERVER[\x27HTTP_HOST\x27] ?? null;
        \$host ??= \$_SERVER[\x27SERVER_NAME\x27].\$port;
        \$base   = \"\$scheme://\$host\".\$_SERVER[\x27REQUEST_URI\x27];

        \$base = str_replace(\x27/index.php\x27, \x27\x27, \$base);

        /* return if already absolute URL */
        if (\x27\x27 != parse_url(\$rel, PHP_URL_SCHEME)) {
            return \$rel;
        }

        /* queries and anchors */
        if (\x27#\x27 == \$rel[0] || \x27?\x27 == \$rel[0]) {
            return \$base.\$rel;
        }

        /* after parse base URL and convert to local variables:
           \$scheme, \$host, \$path */
        \$urlPartsArray = parse_url(\$base);

        // We should have a valid URL by this point. If not, just return the original value
        if (false === \$urlPartsArray) {
            return \$rel;
        }

        extract(\$urlPartsArray);

        /* remove non-directory element from path */
        \$path = preg_replace(\x27#/[^/]*\$#\x27, \x27\x27, \$path);

        /* destroy path if relative url points to root */
        if (\x27/\x27 == \$rel[0]) {
            \$path = \x27\x27;
        }

        /* dirty absolute URL // with port number if exists */
        if (\x27\x27 != parse_url(\$base, PHP_URL_PORT)) {
            \$abs = \"\$host:\".parse_url(\$base, PHP_URL_PORT).\"\$path/\$rel\";
        } else {
            \$abs = \"\$host\$path/\$rel\";
        }
        /* replace \x27//\x27 or \x27/./\x27 or \x27/foo/../\x27 with \x27/\x27 */
        \$re = [\x27#(/\\.?/)#\x27, \x27#/(?!\\.\\.)[^/]+/\\.\\./#\x27];
        for (\$n = 1; \$n > 0;) {
            \$abs = preg_replace(\$re, \x27/\x27, \$abs, -1, \$n);
        }

        /* absolute URL is ready! */
        return \$scheme.\x27://\x27.\$abs;
    }

    /**
     * Takes a plaintext, finds all URLs in it and return the array of those URLs.
     * With exception of URLs used as a token default values.
     *
     * @param string \$text
     */
    public static function getUrlsFromPlaintext(\$text, array \$contactUrlFields = []): array
    {
        \$urls = [];
        // Check if there are any tokens that URL based fields
        foreach (\$contactUrlFields as \$field) {
            if (str_contains(\$text, \"{contactfield=\$field}\")) {
                \$urls[] = \"{contactfield=\$field}\";
            }
        }

        \$regex = \x27_(?:(?:https?|ftp)://)(?:\\S+(?::\\S*)?@)?(?:(?!10(?:\\.\\d{1,3}){3})(?!127(?:\\.\\d{1,3}){3})(?!169\\.254(?:\\.\\d{1,3}){2})(?!192\\.168(?:\\.\\d{1,3}){2})(?!172\\.(?:1[6-9]|2\\d|3[0-1])(?:\\.\\d{1,3}){2})(?:[1-9]\\d?|1\\d\\d|2[01]\\d|22[0-3])(?:\\.(?:1?\\d{1,2}|2[0-4]\\d|25[0-5])){2}(?:\\.(?:[1-9]\\d?|1\\d\\d|2[0-4]\\d|25[0-4]))|(?:(?:[a-z\\x{00a1}-\\x{ffff}0-9]+-?)*[a-z\\x{00a1}-\\x{ffff}0-9]+)(?:\\.(?:[a-z\\x{00a1}-\\x{ffff}0-9]+-?)*[a-z\\x{00a1}-\\x{ffff}0-9]+)*(?:\\.(?:[a-z\\x{00a1}-\\x{ffff}]{2,})))(?::\\d{2,5})?(?:/[^\\s]*)?_ius\x27;
        if (!preg_match_all(\$regex, \$text, \$matches)) {
            return \$urls;
        }

        \$urls = array_merge(\$urls, \$matches[0]);

        foreach (\$urls as \$key => \$url) {
            // Remove dangling punctuation
            \$urls[\$key] = \$url = self::removeTrailingNonAlphaNumeric(\$url);

            // We don\x27t want to match URLs in token default values
            // like {contactfield=website|http://ignore.this.url}
            if (preg_match_all(\"/{(.*?)\\|\".preg_quote(\$url, \x27/\x27).\x27}/\x27, \$text, \$matches)) {
                unset(\$urls[\$key]);

                // We know this is a URL due to the default so let\x27s include it as a trackable
                foreach (\$matches[1] as \$tokenKey => \$tokenContent) {
                    \$urls[] = \$matches[0][\$tokenKey];
                }
            }
        }

        return \$urls;
    }

    /**
     * Sanitize parts of the URL to make sure the URL query values are HTTP encoded.
     *
     * @param string \$url
     *
     * @return string
     */
    public static function sanitizeAbsoluteUrl(\$url)
    {
        if (!\$url) {
            return \$url;
        }

        \$url = self::sanitizeUrlScheme(\$url);
        \$url = self::sanitizeUrlPath(\$url);

        return self::sanitizeUrlQuery(\$url);
    }

    /**
     * Make sure the URL has a scheme. Defaults to HTTP if not provided.
     *
     * @param string \$url
     *
     * @return string
     */
    private static function sanitizeUrlScheme(\$url)
    {
        \$isRelative = str_starts_with(\$url, \x27//\x27);

        if (\$isRelative) {
            return \$url;
        }

        \$isMailto = str_starts_with(\$url, \x27mailto:\x27);

        if (\$isMailto) {
            return \$url;
        }

        \$containSlashes = str_contains(\$url, \x27://\x27);

        if (!\$containSlashes) {
            \$url = sprintf(\x27://%s\x27, \$url);
        }

        \$scheme = parse_url(\$url, PHP_URL_SCHEME);

        // Set default scheme to http if missing
        if (empty(\$scheme)) {
            \$url = sprintf(\x27http%s\x27, \$url);
        }

        return \$url;
    }

    /**
     * @param string \$url
     *
     * @return string
     */
    private static function sanitizeUrlPath(\$url)
    {
        \$path = parse_url(\$url, PHP_URL_PATH);

        if (!empty(\$path)) {
            \$sanitizedPath = str_replace(\x27 \x27, \x27%20\x27, \$path);
            \$url           = str_replace(\$path, \$sanitizedPath, \$url);
        }

        return \$url;
    }

    /**
     * @param string \$url
     *
     * @return string
     */
    private static function sanitizeUrlQuery(\$url)
    {
        \$query = parse_url(\$url, PHP_URL_QUERY);

        if (!empty(\$query)) {
            \$parsedQuery = Query::parse(\$query);

            if (\$parsedQuery) {
                \$queryItems = [];

                // Remove duplicate query parameters from query.
                foreach (\$parsedQuery as \$index => \$item) {
                    if (is_array(\$item) && !str_ends_with(\$index, \x27[]\x27)) {
                        \$item = array_last(\$item);
                    }

                    \$queryItems[\$index] = \$item;
                }

                \$encodedQuery = Query::build(\$queryItems, PHP_QUERY_RFC3986);
                \$url          = str_replace(\x27?\x27.\$query, \x27?\x27.\$encodedQuery, \$url);
            }
        }

        return \$url;
    }

    /**
     * @param string \$string
     *
     * @return string
     */
    private static function removeTrailingNonAlphaNumeric(\$string)
    {
        // Special handling of closing bracket
        if (str_ends_with(\$string, \x27}\x27) && preg_match(\x27/^[^{\\r\\n]*\\}.*?\$/\x27, \$string)) {
            \$string = substr(\$string, 0, -1);

            return self::removeTrailingNonAlphaNumeric(\$string);
        }

        // Ensure only alphanumeric allowed
        if (!preg_match(\"/^.*?[a-zA-Z0-9}\\/]\$/i\", \$string)) {
            \$string = substr(\$string, 0, -1);

            return self::removeTrailingNonAlphaNumeric(\$string);
        }

        return \$string;
    }

    /**
     *  This method return true with special characters in URL, for example https://domain.tld/é.pdf
     * filter_var(\$url, FILTER_VALIDATE_URL) allow only alphanumerics [0-9a-zA-Z], the special characters \"\$-_.+!*\x27(),\" [not including the quotes - ed].
     *
     * @param string \$url
     */
    public static function isValidUrl(\$url): bool
    {
        \$path = parse_url(\$url, PHP_URL_PATH);
        if (null !== \$path) {
            \$encodedPath = array_map(\x27urlencode\x27, explode(\x27/\x27, \$path));
            \$url         = str_replace(\$path, implode(\x27/\x27, \$encodedPath), \$url);
        }

        return (bool) filter_var(\$url, FILTER_VALIDATE_URL);
    }

    /**
     * Decode &amp; (HTML), &#38; (decimal) and &#x26; (hex) ampersands.
     * This even works with double encoded ampersands.
     *
     * @param string \$url
     *
     * @return string
     */
    public static function decodeAmpersands(\$url)
    {
        while (str_contains(\$url, \x27&amp;\x27) || str_contains(\$url, \x27&#38;\x27) || str_contains(\$url, \x27&#x26;\x27)) {
            \$url = str_replace([\x27&amp;\x27, \x27&#38;\x27, \x27&#x26;\x27], \x27&\x27, \$url);
        }

        return \$url;
    }

    /**
     * This method implements unicode slugs instead of transliteration.
     */
    public static function stringURLUnicodeSlug(string \$string): string
    {
        // Replace double byte whitespaces by single byte (East Asian languages)
        \$str = preg_replace(\x27/\\xE3\\x80\\x80/\x27, \x27 \x27, \$string);

        // Remove any \x27-\x27 from the string as they will be used as concatenator.
        // Would be great to let the spaces in but only Firefox is friendly with this
        \$str = str_replace(\x27-\x27, \x27 \x27, \$str);

        // Replace forbidden characters by whitespaces
        \$str = preg_replace(\x27#[:\\#\\*\"@+=;!><&\\.%()\\]\\/\\\x27\\\\\\\\|\\[]#\x27, \"\\x20\", \$str);

        // Delete all \x27?\x27
        \$str = str_replace(\x27?\x27, \x27\x27, \$str);

        // Trim white spaces at beginning and end of alias and make lowercase
        \$str = trim(strtolower(\$str));

        // Remove any duplicate whitespace and replace whitespaces by hyphens
        return preg_replace(\x27#\\x20+#\x27, \x27-\x27, \$str);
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
        return "@bundles/CoreBundle/Helper/UrlHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/UrlHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/UrlHelper.php");
    }
}
