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

/* @bundles/CoreBundle/Twig/Extension/AppExtension.php */
class __TwigTemplate_7fb9f29a52a29167eee4cc032fbce4c0 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;
use Twig\\TwigTest;

class AppExtension extends AbstractExtension
{
    /**
     * @return TwigFunction[]
     */
    public function getFunctions()
    {
        return [
            new TwigFunction(\x27ini_get\x27, fn (\$value) => ini_get(\$value)),
            new TwigFunction(\x27is_class\x27, fn (string \$value) => class_exists(\$value)),
            new TwigFunction(\x27is_file\x27, fn (string \$value) => file_exists(\$value)),
            new TwigFunction(\x27is_function\x27, fn (string \$value) => function_exists(\$value)),
            new TwigFunction(\x27is_extension_loaded\x27, fn (string \$value) => extension_loaded(\$value)),
        ];
    }

    /**
     * @return TwigTest[]
     */
    public function getTests(): array
    {
        return [
            new TwigTest(\x27string\x27, fn (\$value) => is_string(\$value)),
            new TwigTest(\x27class\x27, fn (string \$value) => class_exists(\$value)),
            new TwigTest(\x27file\x27, fn (string \$value) => file_exists(\$value)),
            new TwigTest(\x27function\x27, fn (string \$value) => function_exists(\$value)),
        ];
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
        return "@bundles/CoreBundle/Twig/Extension/AppExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/AppExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/AppExtension.php");
    }
}
