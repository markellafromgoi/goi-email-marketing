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

/* @bundles/FormBundle/Twig/Extension/FormFieldExtension.php */
class __TwigTemplate_90adec45d33d138acfdcb2656a1ee66c extends Template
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

namespace Mautic\\FormBundle\\Twig\\Extension;

use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFilter;
use Twig\\TwigFunction;

final class FormFieldExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter(\x27formFieldFlipBooleanList\x27, \x27array_flip\x27),
        ];
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27formFieldParseBooleanList\x27, [FormFieldHelper::class, \x27parseBooleanList\x27]),
            new TwigFunction(\x27formFieldParseList\x27, [FormFieldHelper::class, \x27parseList\x27]),
            new TwigFunction(\x27formFieldParseListForChoices\x27, [FormFieldHelper::class, \x27parseListForChoices\x27]),
            new TwigFunction(\x27formFieldCleanInputAttributes\x27, [\$this, \x27cleanInputAttributes\x27]),
        ];
    }

    /**
     * Clean input evil attributes to prevent XSS
     * Remove any attribute starting with \"on\" or xmlns or javascript:. Used in href, src, value, data, etc.
     */
    public function cleanInputAttributes(string \$value): string
    {
        // Remove any HTML tags
        \$value = htmlspecialchars(\$value, ENT_SUBSTITUTE, \x27UTF-8\x27, false);
        // Remove any attribute starting with \"on\" or javascript used in href, src, value, data, etc.
        preg_match(\x27/(on[A-Za-z]*\\s*=|javascript:)/i\x27, \$value, \$result);
        if (!empty(\$result)) {
            return \x27\x27;
        }

        return \$value;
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
        return "@bundles/FormBundle/Twig/Extension/FormFieldExtension.php";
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
        return new Source("", "@bundles/FormBundle/Twig/Extension/FormFieldExtension.php", "/var/www/html/mautic/app/bundles/FormBundle/Twig/Extension/FormFieldExtension.php");
    }
}
