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

/* @bundles/CoreBundle/Helper/EmojiHelper.php */
class __TwigTemplate_a7ddf638978d1bcfa8e1d8daeef3e6f8 extends Template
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

/**
 * Helper class for Emoji unicodes.
 *
 * Build from modified https://github.com/iamcal/php-emoji
 */
class EmojiHelper
{
    /**
     * Convert to html.
     */
    public static function toHtml(string \$text, string \$from = \x27emoji\x27): string
    {
        return self::emojiConvert(\$text, \$from, \x27html\x27);
    }

    /**
     * Convert to emoji.
     */
    public static function toEmoji(string \$text, string \$from = \x27html\x27): string
    {
        return self::emojiConvert(\$text, \$from, \x27emoji\x27);
    }

    /**
     * Convert to short code.
     */
    public static function toShort(string \$text, string \$from = \x27emoji\x27): string
    {
        return self::emojiConvert(\$text, \$from, \x27short\x27);
    }

    /**
     * Converts emojis.
     */
    private static function emojiConvert(string \$text, string \$from, string \$to): string
    {
        \$maps = [];
        switch (\$from) {
            case \x27html\x27:
                switch (\$to) {
                    case \x27emoji\x27:
                        \$maps[] = \x27HtmlToUnicode\x27;
                        break;
                    case \x27short\x27:
                        \$maps[] = \x27HtmlToUnicode\x27;
                        \$maps[] = \x27UnicodeToShort\x27;
                        break;
                }
                break;
            case \x27emoji\x27:
                switch (\$to) {
                    case \x27html\x27:
                        \$maps[] = \x27UnicodeToHtml\x27;
                        break;
                    case \x27short\x27:
                        \$maps[] = \x27UnicodeToShort\x27;
                        break;
                }
                break;
            case \x27short\x27:
                switch (\$to) {
                    case \x27html\x27:
                        \$maps[] = \x27ShortToUnicode\x27;
                        \$maps[] = \x27UnicodeToHtml\x27;
                        break;
                    case \x27emoji\x27:
                        \$maps[] = \x27ShortToUnicode\x27;
                        break;
                }
                break;
        }

        foreach (\$maps as \$useMap) {
            \$mapClass = \"Mautic\\\\CoreBundle\\\\Helper\\\\EmojiMap\\\\{\$useMap}EmojiMap\";
            \$text     = str_replace(array_keys(\$mapClass::\$map), \$mapClass::\$map, \$text);

            if (isset(\$mapClass::\$exceptions)) {
                \$text = str_replace(array_keys(\$mapClass::\$exceptions), \$mapClass::\$exceptions, \$text);
            }
        }

        if (\x27emoji\x27 !== \$to) {
            // Parse out missed emojis
            \$text = self::removeEmoji(\$text);
        }

        return \$text;
    }

    /**
     * Remove emojis from text.
     */
    private static function removeEmoji(string \$text): string
    {
        return preg_replace(\x27/([0-9#][\\x{20E3}])|[\\x{00ae}\\x{00a9}\\x{203C}\\x{2047}\\x{2048}\\x{2049}\\x{3030}\\x{303D}\\x{2139}\\x{2122}\\x{3297}\\x{3299}][\\x{FE00}-\\x{FEFF}]?|[\\x{2190}-\\x{21FF}][\\x{FE00}-\\x{FEFF}]?|[\\x{2300}-\\x{23FF}][\\x{FE00}-\\x{FEFF}]?|[\\x{2460}-\\x{24FF}][\\x{FE00}-\\x{FEFF}]?|[\\x{25A0}-\\x{25FF}][\\x{FE00}-\\x{FEFF}]?|[\\x{2600}-\\x{27BF}][\\x{FE00}-\\x{FEFF}]?|[\\x{2900}-\\x{297F}][\\x{FE00}-\\x{FEFF}]?|[\\x{2B00}-\\x{2BF0}][\\x{FE00}-\\x{FEFF}]?|[\\x{1F000}-\\x{1F6FF}][\\x{FE00}-\\x{FEFF}]?/u\x27, \x27\x27, \$text);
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
        return "@bundles/CoreBundle/Helper/EmojiHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/EmojiHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/EmojiHelper.php");
    }
}
