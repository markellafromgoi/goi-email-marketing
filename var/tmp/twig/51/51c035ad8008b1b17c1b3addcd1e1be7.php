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

/* @bundles/CoreBundle/Helper/Chart/DateRangeUnitTrait.php */
class __TwigTemplate_6371bde2733b562036445caef259831e extends Template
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

namespace Mautic\\CoreBundle\\Helper\\Chart;

trait DateRangeUnitTrait
{
    /**
     * Returns appropriate time unit from a date range so the line/bar charts won\x27t be too full/empty.
     */
    public function getTimeUnitFromDateRange(\\DateTimeInterface \$dateFrom, \\DateTimeInterface \$dateTo): string
    {
        \$dayDiff = \$dateTo->diff(\$dateFrom)->format(\x27%a\x27);
        \$unit    = \x27d\x27;

        if (\$dayDiff <= 1) {
            \$unit = \x27H\x27;

            \$sameDay    = \$dateTo->format(\x27d\x27) === \$dateFrom->format(\x27d\x27);
            \$hourDiff   = \$dateTo->diff(\$dateFrom)->format(\x27%h\x27);
            \$minuteDiff = \$dateTo->diff(\$dateFrom)->format(\x27%i\x27);
            if (\$sameDay && !intval(\$hourDiff) && intval(\$minuteDiff)) {
                \$unit = \x27i\x27;
            }
            \$secondDiff = \$dateTo->diff(\$dateFrom)->format(\x27%s\x27);
            if (!intval(\$minuteDiff) && intval(\$secondDiff)) {
                \$unit = \x27i\x27;
            }
        }
        if (\$dayDiff > 31) {
            \$unit = \x27W\x27;
        }
        if (\$dayDiff > 100) {
            \$unit = \x27m\x27;
        }
        if (\$dayDiff > 1000) {
            \$unit = \x27Y\x27;
        }

        return \$unit;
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
        return "@bundles/CoreBundle/Helper/Chart/DateRangeUnitTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Chart/DateRangeUnitTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Chart/DateRangeUnitTrait.php");
    }
}
