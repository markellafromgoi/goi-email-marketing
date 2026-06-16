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

/* @bundles/EmailBundle/Helper/PlainTextHelper.php */
class __TwigTemplate_3a60f0ddf823e32d6bb346a7612f665e extends Template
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

namespace Mautic\\EmailBundle\\Helper;

class PlainTextHelper
{
    public const ENCODING = \x27UTF-8\x27;

    /**
     * Contains the HTML content to convert.
     */
    protected string \$html = \x27\x27;

    /**
     * Contains the converted, formatted text.
     *
     * @var string
     */
    protected \$text;

    /**
     * Maximum width of the formatted text, in columns.
     *
     * Set this value to 0 (or less) to ignore word wrapping
     * and not constrain text to a fixed-width column.
     *
     * @var int
     */
    protected \$width = 70;

    /**
     * List of preg* regular expression patterns to search for,
     * used in conjunction with \$replace.
     *
     * @var array
     *
     * @see \$replace
     */
    protected \$search = [
        \"/\\r/\",                                           // Non-legal carriage return
        \"/[\\n\\t]+/\",                                      // Newlines and tabs
        \x27/<head[^>]*>.*?<\\/head>/i\x27,                      // <head>
        \x27/<script[^>]*>.*?<\\/script>/i\x27,                  // <script>s -- which strip_tags supposedly has problems with
        \x27/<style[^>]*>.*?<\\/style>/i\x27,                    // <style>s -- which strip_tags supposedly has problems with
        \x27/<p[^>]*>/i\x27,                                    // <P>
        \x27/<br[^>]*>/i\x27,                                   // <br>
        \x27/<i[^>]*>(.*?)<\\/i>/i\x27,                          // <i>
        \x27/<em[^>]*>(.*?)<\\/em>/i\x27,                        // <em>
        \x27/(<ul[^>]*>|<\\/ul>)/i\x27,                          // <ul> and </ul>
        \x27/(<ol[^>]*>|<\\/ol>)/i\x27,                          // <ol> and </ol>
        \x27/(<dl[^>]*>|<\\/dl>)/i\x27,                          // <dl> and </dl>
        \x27/<li[^>]*>(.*?)<\\/li>/i\x27,                        // <li> and </li>
        \x27/<dd[^>]*>(.*?)<\\/dd>/i\x27,                        // <dd> and </dd>
        \x27/<dt[^>]*>(.*?)<\\/dt>/i\x27,                        // <dt> and </dt>
        \x27/<li[^>]*>/i\x27,                                   // <li>
        \x27/<hr[^>]*>/i\x27,                                   // <hr>
        \x27/<div[^>]*>/i\x27,                                  // <div>
        \x27/(<table[^>]*>|<\\/table>)/i\x27,                    // <table> and </table>
        \x27/(<tr[^>]*>|<\\/tr>)/i\x27,                          // <tr> and </tr>
        \x27/<td[^>]*>(.*?)<\\/td>/i\x27,                        // <td> and </td>
        \x27/<span class=\"_html2text_ignore\">.+?<\\/span>/i\x27, // <span class=\"_html2text_ignore\">...</span>
    ];

    /**
     * List of pattern replacements corresponding to patterns searched.
     *
     * @var array
     *
     * @see \$search
     */
    protected \$replace = [
        \x27\x27,                              // Non-legal carriage return
        \x27 \x27,                             // Newlines and tabs
        \x27\x27,                              // <head>
        \x27\x27,                              // <script>s -- which strip_tags supposedly has problems with
        \x27\x27,                              // <style>s -- which strip_tags supposedly has problems with
        \"\\n\\n\",                          // <P>
        \"\\n\",                            // <br>
        \x27_\\\\1_\x27,                         // <i>
        \x27_\\\\1_\x27,                         // <em>
        \"\\n\\n\",                          // <ul> and </ul>
        \"\\n\\n\",                          // <ol> and </ol>
        \"\\n\\n\",                          // <dl> and </dl>
        \"\\t* \\\\1\\n\",                     // <li> and </li>
        \" \\\\1\\n\",                        // <dd> and </dd>
        \"\\t* \\\\1\",                       // <dt> and </dt>
        \"\\n\\t* \",                        // <li>
        \"\\n-------------------------\\n\", // <hr>
        \"<div>\\n\",                       // <div>
        \"\\n\\n\",                          // <table> and </table>
        \"\\n\",                            // <tr> and </tr>
        \"\\t\\t\\\\1\\n\",                     // <td> and </td>
        \x27\x27,                               // <span class=\"_html2text_ignore\">...</span>
    ];

    /**
     * List of preg* regular expression patterns to search for,
     * used in conjunction with \$entReplace.
     *
     * @var array
     *
     * @see \$entReplace
     */
    protected \$entSearch = [
        \x27/&#153;/i\x27,                                     // TM symbol in win-1252
        \x27/&#151;/i\x27,                                     // m-dash in win-1252
        \x27/&(amp|#38);/i\x27,                                // Ampersand: see converter()
        \x27/[ ]{2,}/\x27,                                     // Runs of spaces, post-handling
    ];

    /**
     * List of pattern replacements corresponding to patterns searched.
     *
     * @var array
     *
     * @see \$entSearch
     */
    protected \$entReplace = [
        \x27™\x27,         // TM symbol
        \x27—\x27,         // m-dash
        \x27|+|amp|+|\x27, // Ampersand: see converter()
        \x27 \x27,         // Runs of spaces, post-handling
    ];

    /**
     * List of preg* regular expression patterns to search for
     * and replace using callback function.
     *
     * @var array
     */
    protected \$callbackSearch = [
        \x27/<(h)[123456]( [^>]*)?>(.*?)<\\/h[123456]>/i\x27,           // h1 - h6
        \x27/<(b)( [^>]*)?>(.*?)<\\/b>/i\x27,                           // <b>
        \x27/<(strong)( [^>]*)?>(.*?)<\\/strong>/i\x27,                 // <strong>
        \x27/<(th)( [^>]*)?>(.*?)<\\/th>/i\x27,                         // <th> and </th>
        \x27/<(a) [^>]*href=(\"|\\\x27)([^\"\\\x27]+)\\2([^>]*)>(.*?)<\\/a>/is\x27,  // <a href=\"\">
    ];

    /**
     * List of preg* regular expression patterns to search for in PRE body,
     * used in conjunction with \$preReplace.
     *
     * @var array
     *
     * @see \$preReplace
     */
    protected \$preSearch = [
        \"/\\n/\",
        \"/\\t/\",
        \x27/ /\x27,
        \x27/<pre[^>]*>/\x27,
        \x27/<\\/pre>/\x27,
    ];

    /**
     * List of pattern replacements corresponding to patterns searched for PRE body.
     *
     * @var array
     *
     * @see \$preSearch
     */
    protected \$preReplace = [
        \x27<br>\x27,
        \x27&nbsp;&nbsp;&nbsp;&nbsp;\x27,
        \x27&nbsp;\x27,
        \x27\x27,
        \x27\x27,
    ];

    /**
     * Temporary workspace used during PRE processing.
     *
     * @var string
     */
    protected \$preContent = \x27\x27;

    /**
     * Indicates whether content in the \$html variable has been converted yet.
     *
     * @var bool
     *
     * @see \$html, \$text
     */
    protected \$converted = false;

    /**
     * Contains URL addresses from links to be rendered in plain text.
     *
     * @var array
     *
     * @see buildlinkList()
     */
    protected \$linkList = [];

    /**
     * Various configuration options (able to be set in the constructor).
     *
     * @var array<string, mixed>
     */
    protected array \$options = [
        \x27do_links\x27 => \x27inline\x27, // \x27none\x27
        // \x27inline\x27 (show links inline)
        // \x27nextline\x27 (show links on the next line)
        // \x27table\x27 (if a table of link URLs should be listed after the text.

        \x27width\x27 => 70,          //  Maximum width of the formatted text, in columns.
        //  Set this value to 0 (or less) to ignore word wrapping
        //  and not constrain text to a fixed-width column.

        \x27base_url\x27 => \x27\x27,

        \x27preview_length\x27 => 119, // Maximum length of the preview text
    ];

    /**
     * @param array<string, mixed> \$options Set configuration options
     */
    public function __construct(array \$options = [])
    {
        \$this->options = array_merge(\$this->options, \$options);
    }

    /**
     * Set the source HTML.
     *
     * @param string|null \$html HTML source content
     *
     * @return PlainTextHelper
     */
    public function setHtml(\$html)
    {
        \$this->html      = \$html ?? \x27\x27;
        \$this->converted = false;

        return \$this;
    }

    /**
     * Returns the text, converted from HTML.
     */
    public function getText(): string
    {
        if (!\$this->converted) {
            \$this->convert();
        }

        return trim(\$this->text);
    }

    public function getPreview(): string
    {
        \$textContent = \$this->getText();
        \$preview     = trim(substr(\$textContent, 0, \$this->options[\x27preview_length\x27]));

        // If the text is longer than the preview length, append an ellipsis
        if (strlen(\$textContent) > \$this->options[\x27preview_length\x27]) {
            \$preview .= \x27...\x27;
        }

        return \$preview;
    }

    protected function convert()
    {
        \$this->linkList = [];

        \$text = trim(stripslashes(\$this->html));

        \$this->converter(\$text);

        if (\$this->linkList) {
            \$text .= \"\\n\\nLinks:\\n------\\n\";
            foreach (\$this->linkList as \$i => \$url) {
                \$text .= \x27[\x27.(\$i + 1).\x27] \x27.\$url.\"\\n\";
            }
        }

        \$this->text = \$text;

        \$this->converted = true;
    }

    protected function converter(&\$text)
    {
        \$this->convertBlockquotes(\$text);
        \$this->convertPre(\$text);
        \$text = preg_replace(\$this->search, \$this->replace, \$text);
        \$text = preg_replace_callback(\$this->callbackSearch, [\$this, \x27pregCallback\x27], \$text);
        \$text = strip_tags(\$text);
        \$text = preg_replace(\$this->entSearch, \$this->entReplace, \$text);
        \$text = html_entity_decode(\$text, ENT_QUOTES, self::ENCODING);

        // Remove unknown/unhandled entities (this cannot be done in search-and-replace block)
        \$text = preg_replace(\x27/&([a-zA-Z0-9]{2,6}|#[0-9]{2,4});/\x27, \x27\x27, \$text);

        // Convert \"|+|amp|+|\" into \"&\", need to be done after handling of unknown entities
        // This properly handles situation of \"&amp;quot;\" in input string
        \$text = str_replace(\x27|+|amp|+|\x27, \x27&\x27, \$text);

        // Normalise empty lines
        \$text = preg_replace(\"/\\n\\s+\\n/\", \"\\n\\n\", \$text);
        \$text = preg_replace(\"/[\\n]{3,}/\", \"\\n\\n\", \$text);

        // remove leading empty lines (can be produced by eg. P tag on the beginning)
        \$text = ltrim(\$text, \"\\n\");

        if (\$this->options[\x27width\x27] > 0) {
            \$text = \$this->linewrap(\$text, \$this->options[\x27width\x27]);
        }
    }

    /**
     * Helper function called by preg_replace() on link replacement.
     *
     * Maintains an internal list of links to be displayed at the end of the
     * text, with numeric indices to the original point in the text they
     * appeared. Also makes an effort at identifying and handling absolute
     * and relative links.
     *
     * @param string \$link    URL of the link
     * @param string \$display Part of the text to associate number with
     *
     * @return string
     */
    protected function buildlinkList(\$link, \$display, ?string \$linkOverride = null)
    {
        \$linkMethod = \$linkOverride ?: \$this->options[\x27do_links\x27];
        if (\x27none\x27 == \$linkMethod) {
            return \$display;
        }

        // Ignored link types
        if (preg_match(\x27!^(javascript:|mailto:|#)!i\x27, \$link)) {
            return \$display;
        }

        if (preg_match(\x27!^([a-z][a-z0-9.+-]+:)!i\x27, \$link) || preg_match(\x27!({|%7B)(.*?)(}|%7D)!\x27, \$link)) {
            \$url = \$link;
        } else {
            \$url = \$this->options[\x27base_url\x27];
            if (!str_starts_with(\$link, \x27/\x27)) {
                \$url .= \x27/\x27;
            }
            \$url .= \$link;
        }

        if (\x27table\x27 == \$linkMethod) {
            if (false === (\$index = array_search(\$url, \$this->linkList))) {
                \$index            = count(\$this->linkList);
                \$this->linkList[] = \$url;
            }

            return \$display.\x27 [\x27.(\$index + 1).\x27]\x27;
        } elseif (\x27nextline\x27 == \$linkMethod) {
            return \$display.\"\\n[\".\$url.\x27]\x27;
        }   // link_method defaults to inline

        return \$display.\x27 [\x27.\$url.\x27]\x27;
    }

    protected function convertPre(&\$text)
    {
        // get the content of PRE element
        while (preg_match(\x27/<pre[^>]*>(.*)<\\/pre>/ismU\x27, \$text, \$matches)) {
            \$this->preContent = \$matches[1];

            // Run our defined tags search-and-replace with callback
            \$this->preContent = preg_replace_callback(
                \$this->callbackSearch,
                [\$this, \x27pregCallback\x27],
                \$this->preContent
            );

            // convert the content
            \$this->preContent = sprintf(
                \x27<div><br>%s<br></div>\x27,
                preg_replace(\$this->preSearch, \$this->preReplace, \$this->preContent)
            );

            // replace the content (use callback because content can contain \$0 variable)
            \$text = preg_replace_callback(
                \x27/<pre[^>]*>.*<\\/pre>/ismU\x27,
                [\$this, \x27pregPreCallback\x27],
                \$text,
                1
            );

            // free memory
            \$this->preContent = \x27\x27;
        }
    }

    /**
     * Helper function for BLOCKQUOTE body conversion.
     *
     * @param string \$text HTML content
     */
    protected function convertBlockquotes(&\$text)
    {
        if (preg_match_all(\x27/<\\/*blockquote[^>]*>/i\x27, \$text, \$matches, PREG_OFFSET_CAPTURE)) {
            \$start  = 0;
            \$taglen = 0;
            \$level  = 0;
            \$diff   = 0;
            foreach (\$matches[0] as \$m) {
                if (\x27<\x27 == \$m[0][0] && \x27/\x27 == \$m[0][1]) {
                    --\$level;
                    if (\$level < 0) {
                        \$level = 0; // malformed HTML: go to next blockquote
                    } elseif (\$level > 0) {
                        // skip inner blockquote
                    } else {
                        \$end = \$m[1];
                        \$len = \$end - \$taglen - \$start;
                        // Get blockquote content
                        \$body = substr(\$text, \$start + \$taglen - \$diff, \$len);

                        // Set text width
                        \$pWidth = \$this->options[\x27width\x27];
                        if (\$this->options[\x27width\x27] > 0) {
                            \$this->options[\x27width\x27] -= 2;
                        }
                        // Convert blockquote content
                        \$body = trim(\$body);
                        \$this->converter(\$body);
                        // Add citation markers and create PRE block
                        \$body = preg_replace(\x27/((^|\\n)>*)/\x27, \x27\\\\1> \x27, trim(\$body));
                        \$body = \x27<pre>\x27.htmlspecialchars(\$body).\x27</pre>\x27;
                        // Re-set text width
                        \$this->options[\x27width\x27] = \$pWidth;
                        // Replace content
                        \$text = substr(\$text, 0, \$start - \$diff)
                            .\$body.substr(\$text, \$end + strlen(\$m[0]) - \$diff);

                        \$diff = \$len + \$taglen + strlen(\$m[0]) - strlen(\$body);
                        unset(\$body);
                    }
                } else {
                    if (0 == \$level) {
                        \$start  = \$m[1];
                        \$taglen = strlen(\$m[0]);
                    }
                    ++\$level;
                }
            }
        }
    }

    /**
     * Callback function for preg_replace_callback use.
     *
     * @param array \$matches PREG matches
     *
     * @return string
     */
    protected function pregCallback(\$matches)
    {
        switch (strtolower(\$matches[1])) {
            case \x27b\x27:
            case \x27strong\x27:
                return \$matches[3];
            case \x27th\x27:
                return \$this->toupper(\"\\t\\t\".\$matches[3].\"\\n\");
            case \x27h\x27:
                return \$this->toupper(\"\\n\\n\".\$matches[3].\"\\n\\n\");
            case \x27a\x27:
                // override the link method
                \$linkOverride = null;
                if (preg_match(\x27/_html2text_link_(\\w+)/\x27, \$matches[4], \$linkOverrideMatch)) {
                    \$linkOverride = \$linkOverrideMatch[1];
                }
                // Remove spaces in URL (#1487805)
                \$url = str_replace(\x27 \x27, \x27\x27, \$matches[3]);

                return \$this->buildlinkList(\$url, \$matches[5], \$linkOverride);
        }

        return \x27\x27;
    }

    /**
     * Callback function for preg_replace_callback use in PRE content handler.
     *
     * @param array \$matches PREG matches
     *
     * @return string
     */
    protected function pregPreCallback(/* @noinspection PhpUnusedParameterInspection */ \$matches)
    {
        return \$this->preContent;
    }

    /**
     * Strtoupper function with HTML tags and entities handling.
     *
     * @param string \$str Text to convert
     *
     * @return string Converted text
     */
    private function toupper(\$str): string
    {
        // string can contain HTML tags
        \$chunks = preg_split(\x27/(<[^>]*>)/\x27, \$str, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);

        // convert toupper only the text between HTML tags
        foreach (\$chunks as \$i => \$chunk) {
            if (\x27<\x27 != \$chunk[0]) {
                \$chunks[\$i] = \$this->strtoupper(\$chunk);
            }
        }

        return implode(\x27\x27, \$chunks);
    }

    /**
     * Strtoupper multibyte wrapper function with HTML entities handling.
     *
     * @param string \$str Text to convert
     *
     * @return string Converted text
     */
    private function strtoupper(\$str): string
    {
        \$str = html_entity_decode(\$str, ENT_COMPAT, self::ENCODING);

        if (function_exists(\x27mb_strtoupper\x27)) {
            \$str = mb_strtoupper(\$str, self::ENCODING);
        } else {
            \$str = strtoupper(\$str);
        }

        return htmlspecialchars(\$str, ENT_COMPAT, self::ENCODING);
    }

    /**
     * @param string     \$breakline
     * @param bool|false \$cut
     */
    private function linewrap(\$text, \$width, \$breakline = \"\\n\", \$cut = false): string
    {
        \$lines = explode(\"\\n\", \$text);
        \$text  = \x27\x27;
        foreach (\$lines as \$line) {
            \$text .= trim(wordwrap(trim(\$line), \$width, \$breakline, \$cut));
            \$text .= \"\\n\";
        }

        return \$text;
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
        return "@bundles/EmailBundle/Helper/PlainTextHelper.php";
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
        return new Source("", "@bundles/EmailBundle/Helper/PlainTextHelper.php", "/var/www/html/mautic/app/bundles/EmailBundle/Helper/PlainTextHelper.php");
    }
}
