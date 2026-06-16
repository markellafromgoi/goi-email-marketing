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

/* @bundles/CoreBundle/Views/Exception/traces.html.php */
class __TwigTemplate_1202e93ab49885de4b4a3629f6ea5e9b extends Template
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

\$formatArgs = function (\$args) use (&\$formatArgs) {
    \$result = [];
    foreach (\$args as \$key => \$item) {
        if (is_array(\$item) && isset(\$item[0]) && is_string(\$item[0]) && 2 === count(\$item)) {
            if (\x27object\x27 === \$item[0]) {
                \$parts          = explode(\x27\\\\\x27, \$item[1]);
                \$short          = array_pop(\$parts);
                \$formattedValue = sprintf(\x27<em>object</em>(<abbr title=\"%s\">%s</abbr>)\x27, \$item[1], \$short);
            } elseif (\x27array\x27 === \$item[0]) {
                \$formattedValue = sprintf(\x27<em>array</em>(%s)\x27, is_array(\$item[1]) ? \$formatArgs(\$item[1]) : \$item[1]);
            } elseif (\x27string\x27 === \$item[0]) {
                \$formattedValue = sprintf(\"\x27%s\x27\", htmlspecialchars(\$item[1]));
            } elseif (\x27null\x27 === \$item[0]) {
                \$formattedValue = \x27<em>null</em>\x27;
            } elseif (\x27boolean\x27 === \$item[0]) {
                \$formattedValue = \x27<em>\x27.strtolower(var_export(\$item[1], true)).\x27</em>\x27;
            } elseif (\x27resource\x27 === \$item[0]) {
                \$formattedValue = \x27<em>resource</em>\x27;
            } else {
                \$formattedValue = str_replace(\"\\n\", \x27\x27, var_export(htmlspecialchars((string) \$item[1]), true));
            }
        } elseif (is_object(\$item)) {
            \$formattedValue = \$item::class;
        } elseif (is_string(\$item)) {
            \$formattedValue = \x27<em>\x27.htmlspecialchars(\$item).\x27</em>\x27;
        } elseif (is_array(\$item)) {
            \$formattedValue = sprintf(\x27<em>array</em>(%s)\x27, \$formatArgs(\$item));
        } else {
            \$formattedValue = \x27\x27;
        }

        \$result[] = is_int(\$key) ? \$formattedValue : sprintf(\"\x27%s\x27 => %s\", \$key, \$formattedValue);
    }

    return implode(\x27, \x27, \$result);
};

echo \"<ol>\\n\";
\$root = realpath(__DIR__.\x27/../../../../../\x27);

foreach (\$traces as \$trace) {
    echo \x27<li class=\"pt-3 break-word\">\x27;
    if (isset(\$trace[\x27file\x27])) {
        \$trace[\x27file\x27] = str_replace(\$root, \x27\x27, \$trace[\x27file\x27]);
        echo \"<strong>{\$trace[\x27file\x27]}\";
        if (\$trace[\x27line\x27]) {
            echo \x27:\x27.\$trace[\x27line\x27];
        }
        echo \x27</strong> at \x27;
    }
    if (!empty(\$trace[\x27function\x27])) {
        if (isset(\$trace[\x27class\x27])) {
            echo \"{\$trace[\x27class\x27]} {\$trace[\x27type\x27]} \";
        }
        echo \" {\$trace[\x27function\x27]} ( \";
        if (!empty(\$trace[\x27args\x27])) {
            echo \$formatArgs(\$trace[\x27args\x27]);
        }
        echo \x27 )\x27;
    }
    echo \x27</li>\x27;
}
echo \"</ol>\\n\";
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Views/Exception/traces.html.php";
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
        return new Source("", "@bundles/CoreBundle/Views/Exception/traces.html.php", "/var/www/html/mautic/app/bundles/CoreBundle/Views/Exception/traces.html.php");
    }
}
