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

/* @bundles/EmailBundle/Helper/UrlMatcher.php */
class __TwigTemplate_431d668179d738b423722b99c3a8e68f extends Template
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

class UrlMatcher
{
    /**
     * @param string[] \$urlsToCheckAgainst
     * @param string   \$urlToFind
     */
    public static function hasMatch(array \$urlsToCheckAgainst, \$urlToFind): bool
    {
        \$urlToFind = self::sanitizeUrl(\$urlToFind);

        foreach (\$urlsToCheckAgainst as \$url) {
            \$url = self::sanitizeUrl(\$url);

            if (preg_match(\x27/\x27.preg_quote(\$url, \x27/\x27).\x27/i\x27, \$urlToFind)) {
                return true;
            }
        }

        return false;
    }

    private static function sanitizeUrl(string \$url): string
    {
        // Handle escaped forward slashes as BC
        \$url = str_replace(\x27\\\\/\x27, \x27/\x27, \$url);

        // Only decode square brackets for array notation normalization
        // %5B = [ and %5D = ]
        \$url = str_replace([\x27%5B\x27, \x27%5b\x27, \x27%5D\x27, \x27%5d\x27], [\x27[\x27, \x27[\x27, \x27]\x27, \x27]\x27], \$url);

        // Normalize array parameter notation: convert [0], [1], etc. to []
        \$url = preg_replace(\x27/\\[\\d+\\]/\x27, \x27[]\x27, \$url);

        // Ignore ending slash
        \$url = rtrim(\$url, \x27/\x27);

        // Ignore http/https
        \$url = str_replace([\x27http://\x27, \x27https://\x27], \x27\x27, \$url);

        // Remove preceding //
        if (str_starts_with(\$url, \x27//\x27)) {
            \$url = str_replace(\x27//\x27, \x27\x27, \$url);
        }

        return \$url;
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
        return "@bundles/EmailBundle/Helper/UrlMatcher.php";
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
        return new Source("", "@bundles/EmailBundle/Helper/UrlMatcher.php", "/var/www/html/mautic/app/bundles/EmailBundle/Helper/UrlMatcher.php");
    }
}
