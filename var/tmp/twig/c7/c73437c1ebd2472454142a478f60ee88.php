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

/* @bundles/FormBundle/Enum/Token/RedirectUrlToken.php */
class __TwigTemplate_90bfa8091f6513308244a3c5c36134b5 extends Template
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

namespace Mautic\\FormBundle\\Enum\\Token;

enum RedirectUrlToken: string
{
    case PageLink     = \x27pagelink\x27;
    case FormField    = \x27formfield\x27;
    case ContactField = \x27contactfield\x27;

    public static function createAllTokensRegex(): string
    {
        \$tokensNames = self::joinTokensNames();

        return \"/{(?<name>{\$tokensNames})=(?<value>[^{}]+)}/\";
    }

    private static function joinTokensNames(): string
    {
        \$names = [];

        foreach (self::cases() as \$token) {
            \$names[] = \$token->value;
        }

        return \\implode(\x27|\x27, \$names);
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
        return "@bundles/FormBundle/Enum/Token/RedirectUrlToken.php";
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
        return new Source("", "@bundles/FormBundle/Enum/Token/RedirectUrlToken.php", "/var/www/html/mautic/app/bundles/FormBundle/Enum/Token/RedirectUrlToken.php");
    }
}
