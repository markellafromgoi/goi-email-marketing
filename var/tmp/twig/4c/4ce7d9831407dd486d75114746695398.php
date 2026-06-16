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

/* @bundles/ReportBundle/Form/DataTransformer/ReportFilterDataTransformer.php */
class __TwigTemplate_ce1735698c991d23695584383f82bb2a extends Template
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

namespace Mautic\\ReportBundle\\Form\\DataTransformer;

use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Symfony\\Component\\Form\\DataTransformerInterface;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateTimeType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TimeType;

/**
 * @implements DataTransformerInterface<array<mixed>, array<mixed>>
 */
class ReportFilterDataTransformer implements DataTransformerInterface
{
    /**
     * @param array \$columns
     */
    public function __construct(
        private \$columns,
    ) {
    }

    /**
     * @return array
     */
    public function transform(mixed \$value): mixed
    {
        \$filters = \$value;
        if (!is_array(\$filters)) {
            return [];
        }

        foreach (\$filters as &\$f) {
            if (!isset(\$this->columns[\$f[\x27column\x27]])) {
                // Likely being called by form.pre_set_data after post
                return \$filters;
            }
            \$type = \$this->columns[\$f[\x27column\x27]][\x27type\x27];
            if (in_array(\$type, [\x27datetime\x27, \x27time\x27, DateTimeType::class, DateType::class, TimeType::class])) {
                // Skip datetime parsing for string-like conditions
                if (isset(\$f[\x27condition\x27]) && in_array(\$f[\x27condition\x27], [\x27like\x27, \x27notLike\x27, \x27startsWith\x27, \x27endsWith\x27, \x27contains\x27])) {
                    continue;
                }
                \$dt         = new DateTimeHelper(\$f[\x27value\x27], null, \x27utc\x27);

                if (in_array(\$type, [\x27date\x27, DateType::class])) {
                    // Pass the specific format for a date
                    \$f[\x27value\x27] = \$dt->toLocalString(\x27Y-m-d\x27);
                } elseif (in_array(\$type, [\x27time\x27, TimeType::class])) {
                    // Pass the specific format for a time
                    \$f[\x27value\x27] = \$dt->toLocalString(\x27H:i:s\x27);
                } else {
                    // Call without arguments for the default datetime format
                    \$f[\x27value\x27] = \$dt->toLocalString();
                }
            }
        }

        return \$filters;
    }

    /**
     * @return array
     */
    public function reverseTransform(mixed \$value): mixed
    {
        \$filters = \$value;
        if (!is_array(\$filters)) {
            return [];
        }

        foreach (\$filters as &\$f) {
            if (!isset(\$this->columns[\$f[\x27column\x27]])) {
                // Likely being called by form.pre_set_data after post
                return \$filters;
            }
            \$type = \$this->columns[\$f[\x27column\x27]][\x27type\x27];
            if (in_array(\$type, [\x27datetime\x27, \x27time\x27])) {
                // Skip datetime parsing for string-like conditions
                if (isset(\$f[\x27condition\x27]) && in_array(\$f[\x27condition\x27], [\x27like\x27, \x27notLike\x27, \x27startsWith\x27, \x27endsWith\x27, \x27contains\x27])) {
                    continue;
                }
                \$dt         = new DateTimeHelper(\$f[\x27value\x27], null, \x27local\x27);
                \$f[\x27value\x27] = \$dt->toUtcString();
            }
        }

        return \$filters;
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
        return "@bundles/ReportBundle/Form/DataTransformer/ReportFilterDataTransformer.php";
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
        return new Source("", "@bundles/ReportBundle/Form/DataTransformer/ReportFilterDataTransformer.php", "/var/www/html/mautic/app/bundles/ReportBundle/Form/DataTransformer/ReportFilterDataTransformer.php");
    }
}
