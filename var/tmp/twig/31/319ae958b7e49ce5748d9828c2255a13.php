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

/* @bundles/FormBundle/Finder/Tokens/RedirectUrlTokensFinder.php */
class __TwigTemplate_866d7d49e253d8379d26d2641fcc9cf1 extends Template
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

declare(strict_types=1);

namespace Mautic\\FormBundle\\Finder\\Tokens;

use Mautic\\FormBundle\\DTO\\TokenDto;
use Mautic\\FormBundle\\Enum\\Token\\RedirectUrlToken;

final readonly class RedirectUrlTokensFinder
{
    public function hasTokens(string \$url): bool
    {
        \$tokensRegex = RedirectUrlToken::createAllTokensRegex();

        return \\preg_match_all(\$tokensRegex, \$url) > 0;
    }

    public function replaceTokensWithDummyData(string \$url): string
    {
        \$tokensRegex = RedirectUrlToken::createAllTokensRegex();
        \\preg_match_all(\$tokensRegex, \$url, \$matches);

        \$names  = \$matches[\x27name\x27];
        \$values = \$matches[\x27value\x27];
        \$result = \$url;

        foreach (\$names as \$index => \$name) {
            \$value = \$values[\$index];

            \$token       = new TokenDto(\$name, \$value);
            \$replacement = \$this->createTokenReplacement(\$name, \$index + 1);

            \$result = \\str_replace(\$token->toString(), \$replacement, \$result);
        }

        return \$result;
    }

    private function createTokenReplacement(string \$name, int \$position): string
    {
        if (\$name === RedirectUrlToken::PageLink->value) {
            return \x27https://example.com\x27;
        }

        return \\sprintf(\x27%s-%d\x27, \$name, \$position);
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
        return "@bundles/FormBundle/Finder/Tokens/RedirectUrlTokensFinder.php";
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
        return new Source("", "@bundles/FormBundle/Finder/Tokens/RedirectUrlTokensFinder.php", "/var/www/html/mautic/app/bundles/FormBundle/Finder/Tokens/RedirectUrlTokensFinder.php");
    }
}
