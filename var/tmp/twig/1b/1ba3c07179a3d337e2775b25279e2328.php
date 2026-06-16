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

/* @bundles/CoreBundle/Helper/CsvHelper.php */
class __TwigTemplate_805001697e6f2bf490a39254c9ae22a7 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

final class CsvHelper
{
    /**
     * @return mixed[]|false
     */
    public static function csv_to_array(string \$filename = \x27\x27, string \$separator = \x27,\x27, string \$enclosure = \x27\"\x27, string \$escape = \x27\\\\\x27): array|false
    {
        if (!file_exists(\$filename) || !is_readable(\$filename)) {
            return false;
        }

        \$header = null;
        \$data   = [];
        if (false !== (\$handle = fopen(\$filename, \x27r\x27))) {
            while (false !== (\$row = fgetcsv(\$handle, 1000, \$separator, \$enclosure, \$escape))) {
                if (!\$header) {
                    \$header = \$row;
                } else {
                    \$data[] = array_combine(\$header, \$row);
                }
            }
            fclose(\$handle);
        }

        return \$data;
    }

    /**
     * @param string[] \$headers
     *
     * @return string[]
     */
    public static function sanitizeHeaders(array \$headers): array
    {
        return array_map(fn (\$header) => trim(\$header), \$headers);
    }

    /**
     * @param string[] \$headers
     *
     * @return string[]
     */
    public static function convertHeadersIntoFields(array \$headers): array
    {
        sort(\$headers);

        \$importedFields = [];

        foreach (\$headers as \$header) {
            \$fieldName = strtolower(InputHelper::alphanum(\$header, false, \x27_\x27));

            // Skip columns with empty names as they cannot be mapped.
            if (!empty(\$fieldName)) {
                \$importedFields[\$fieldName] = \$header;
            }
        }

        return \$importedFields;
    }

    /**
     * @param resource \$stream
     * @param mixed[]  \$data
     */
    public static function putCsv(\$stream, array \$data, string \$separator = \x27,\x27, string \$enclosure = \x27\"\x27, string \$escape = \x27\\\\\x27): int|false
    {
        return fputcsv(\$stream, \$data, \$separator, \$enclosure, \$escape);
    }

    /**
     * @return mixed[]
     */
    public static function strGetCsv(string \$string, string \$separator = \x27,\x27, string \$enclosure = \x27\"\x27, string \$escape = \x27\\\\\x27): array
    {
        return str_getcsv(\$string, \$separator, \$enclosure, \$escape);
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
        return "@bundles/CoreBundle/Helper/CsvHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/CsvHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/CsvHelper.php");
    }
}
