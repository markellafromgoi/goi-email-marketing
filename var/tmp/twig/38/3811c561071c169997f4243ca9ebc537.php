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

/* @bundles/CoreBundle/Twig/Extension/CoreHelpersExtension.php */
class __TwigTemplate_ced436e0e19967cbb02f35dd2e92168f extends Template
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

use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFilter;
use Twig\\TwigFunction;

/**
 * The main goal of this extension is to move a lot of PHP logic that was previously
 * present in PHP templates into an extension, which can then be parsed by Twig.
 */
class CoreHelpersExtension extends AbstractExtension
{
    public function __construct(
        private TranslatorInterface \$translate,
    ) {
    }

    public function getFunctions()
    {
        return [
            // Used by CoreBundle:Helper:list_filters.html.twig
            new TwigFunction(\x27getFilterAttributes\x27, [\$this, \x27getFilterAttributes\x27], [\x27is_safe\x27 => \x27all\x27]),
            // Used by CoreBundle:Helper:pagination.html.twig
            new TwigFunction(\x27getPaginationAction\x27, [\$this, \x27getPaginationAction\x27], [\x27is_safe\x27 => \x27all\x27]),
            new TwigFunction(\x27md5\x27, fn (string \$string) => md5(\$string), [\x27is_safe\x27 => \x27all\x27]),
        ];
    }

    /**
     * @return TwigFilter[]
     */
    public function getFilters(): array
    {
        return [
            new TwigFilter(\x27json_decode\x27, fn (string \$json) => json_decode(\$json, true)),
            new TwigFilter(\x27parse_str\x27, [\$this, \x27parseString\x27]),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function parseString(string \$string): array
    {
        parse_str(\$string, \$result);

        return \$result;
    }

    /**
     * @param array<string,mixed> \$filter
     *
     * @return array<string>
     */
    public function getFilterAttributes(string \$filterName, array \$filter, string \$target, string \$tmpl): array
    {
        \$attr       = [
            \x27id=\"\x27.\$filterName.\x27\"\x27,
            \x27name=\"\x27.\$filterName.\x27\"\x27,
        ];
        if (!empty(\$filter[\x27multiple\x27])) {
            \$attr[] = \x27multiple\x27;
        }

        if (!empty(\$filter[\x27placeholder\x27])) {
            \$attr[] = \x27data-placeholder=\"\x27.\$filter[\x27placeholder\x27].\x27\"\x27;
        } else {
            \$attr[] = \x27data-placeholder=\"\x27.\$this->translate->trans(\x27mautic.core.list.filter\x27).\x27\"\x27;
        }

        if (!empty(\$filter[\x27onchange\x27])) {
            \$attr[] = \x27onchange=\"\x27.\$filter[\x27onchange\x27].\x27\"\x27;
        } else {
            \$attr[] = \x27data-toggle=\"listfilter\"\x27;
            \$attr[] = \x27data-target=\"\x27.\$target.\x27\"\x27;
        }

        \$attr[] = \x27data-tmpl=\"\x27.\$tmpl.\x27\"\x27;

        if (!empty(\$filter[\x27prefix-exceptions\x27])) {
            \$attr[] = \x27data-prefix-exceptions=\"\x27.implode(\x27,\x27, \$filter[\x27prefix-exceptions\x27]).\x27\"\x27;
        }

        return \$attr;
    }

    /**
     * @param array<string,mixed> \$jsArguments
     */
    public function getPaginationAction(
        int \$page,
        bool \$active,
        string \$jsCallback,
        array \$jsArguments,
        ?string \$baseUrl,
        string \$queryString,
    ): string {
        if (!\$active) {
            return \x27href=\"javascript:void(0);\"\x27;
        }

        if (\$jsCallback) {
            if (\$jsArguments) {
                foreach (\$jsArguments as \$key => \$argument) {
                    if (is_array(\$argument)) {
                        \$jsArguments[\$key] = json_encode(\$argument);
                    } else {
                        \$jsArguments[\$key] = \"\\\"{\$jsArguments[\$key]}\\\"\";
                    }
                }

                return \x27href=\"javascript:void(0);\"\x27.\" onclick=\x27\".\$jsCallback.\x27(\x27.implode(\x27,\x27, \$jsArguments).\", \$page, this);\x27\";
            }

            return \x27href=\"javascript:void(0);\"\x27.\" onclick=\x27\".\$jsCallback.\"(\$page, this);\x27\";
        }

        return \"href=\\\"\$baseUrl/\$page{\$queryString}\\\"\";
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
        return "@bundles/CoreBundle/Twig/Extension/CoreHelpersExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/CoreHelpersExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/CoreHelpersExtension.php");
    }
}
