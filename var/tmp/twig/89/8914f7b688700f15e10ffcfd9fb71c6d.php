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

/* @bundles/CoreBundle/Twig/Extension/FormatterExtension.php */
class __TwigTemplate_430e984db1120fd27d09cbfefc4d7428 extends Template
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

use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFilter;
use Twig\\TwigFunction;

class FormatterExtension extends AbstractExtension
{
    public function __construct(
        protected FormatterHelper \$formatterHelper,
    ) {
    }

    public function getFilters()
    {
        return [
            new TwigFilter(\x27formatter_simple_array_to_html\x27, [\$this, \x27simpleArrayToHtml\x27], [\x27is_safe\x27 => [\x27html\x27]]),
        ];
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27format\x27, [\$this, \x27_\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27normalizeStringValue\x27, [\$this, \x27normalizeStringValue\x27]),
            new TwigFunction(\x27formatter_simple_array_to_html\x27, [\$this, \x27simpleArrayToHtml\x27], [\x27is_safe\x27 => [\x27html\x27]]),
        ];
    }

    /**
     * Format a string.
     *
     * @param mixed \$val
     */
    public function _(\$val, string \$type = \x27html\x27, bool \$textOnly = false, int \$round = 1): string
    {
        return (string) \$this->formatterHelper->_(\$val, \$type, \$textOnly, \$round);
    }

    /**
     * @see FormatterHelper::normalizeStringValue
     */
    public function normalizeStringValue(string \$string): string
    {
        return \$this->formatterHelper->normalizeStringValue(\$string);
    }

    /**
     * @param array<mixed> \$array
     */
    public function simpleArrayToHtml(array \$array, string \$delimeter = \x27<br />\x27): string
    {
        return \$this->formatterHelper->simpleArrayToHtml(\$array, \$delimeter);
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
        return "@bundles/CoreBundle/Twig/Extension/FormatterExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/FormatterExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/FormatterExtension.php");
    }
}
