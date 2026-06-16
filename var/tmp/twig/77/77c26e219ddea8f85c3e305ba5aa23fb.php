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

/* @bundles/ReportBundle/Crate/ReportDataResult.php */
class __TwigTemplate_0494675afee260ab77ee01458c43453f extends Template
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

namespace Mautic\\ReportBundle\\Crate;

use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;

class ReportDataResult
{
    private int \$totalResults;

    /**
     * @var array
     */
    private \$data;

    private array \$headers = [];

    private array \$types = [];

    /**
     * @var array<string>
     */
    private array \$columnKeys = [];

    /**
     * @var array<mixed>
     */
    private array \$graphs = [];

    private ?\\DateTime \$dateFrom;

    private ?\\DateTime \$dateTo;

    private ?int \$limit;

    private int \$page;

    /**
     * @param array<mixed> \$data
     * @param array<mixed> \$totals
     */
    public function __construct(
        array \$data,
        private array \$totals = [],
        private int \$preBatchSize = 0,
        private bool \$isLastBatch = true,
    ) {
        if (
            !array_key_exists(\x27data\x27, \$data)
            || !array_key_exists(\x27dataColumns\x27, \$data)
            || !array_key_exists(\x27columns\x27, \$data)
        ) {
            throw new \\InvalidArgumentException(\"Keys \x27data\x27, \x27dataColumns\x27 and \x27columns\x27 have to be provided\");
        }

        \$this->totalResults = (int) \$data[\x27totalResults\x27];
        \$this->data         = \$data[\x27data\x27];
        \$this->graphs       = \$data[\x27graphs\x27] ?? [];
        \$this->dateFrom     = \$data[\x27dateFrom\x27] ?? null;
        \$this->dateTo       = \$data[\x27dateTo\x27] ?? null;
        \$this->limit        = isset(\$data[\x27limit\x27]) ? (int) \$data[\x27limit\x27] : null;
        \$this->page         = isset(\$data[\x27page\x27]) ? (int) \$data[\x27page\x27] : 1;
        \$this->columnKeys   = isset(\$this->data[0]) ? array_keys(\$this->data[0]) : [];

        \$this->buildHeader(\$data);
        \$this->buildTypes(\$data);
        \$this->buildTotals(\$data[\x27aggregatorColumns\x27] ?? []);
    }

    public function getTotalResults(): int
    {
        return \$this->totalResults;
    }

    /**
     * @return array
     */
    public function getData()
    {
        return \$this->data;
    }

    public function getDataCount(): int
    {
        return count(\$this->data);
    }

    /**
     * @return array
     */
    public function getHeaders()
    {
        return \$this->headers;
    }

    /**
     * @param string \$column
     *
     * @return string
     */
    public function getType(\$column)
    {
        return \$this->types[\$column] ?? \x27string\x27;
    }

    /**
     * @return array<mixed>
     */
    public function getTotals(): array
    {
        return \$this->totals;
    }

    /**
     * @return array<mixed>
     */
    public function getGraphs(): array
    {
        return \$this->graphs;
    }

    public function getDateTo(): ?\\DateTime
    {
        return \$this->dateTo;
    }

    public function getDateFrom(): ?\\DateTime
    {
        return \$this->dateFrom;
    }

    /**
     * @return array<string>
     */
    public function getTotalsToExport(FormatterHelper \$formatterHelper): array
    {
        if (empty(\$this->totals)) {
            return [];
        }

        foreach (\$this->columnKeys as \$key) {
            if (isset(\$this->totals[\$key])) {
                \$type            = \$this->getType(\$key);
                \$totalsRow[\$key] = \$formatterHelper->_(\$this->totals[\$key], \$type, true);
            } else {
                \$totalsRow[\$key] = \x27\x27;
            }
        }

        return \$totalsRow ?? [];
    }

    public function isLastPage(): bool
    {
        // No limit set
        if (empty(\$this->limit)) {
            return true;
        }

        return \$this->page == ceil(\$this->totalResults / \$this->limit);
    }

    /**
     * @return array<int, string>
     */
    public function getColumnKeys(): array
    {
        return \$this->columnKeys;
    }

    /**
     * @param array \$data
     */
    private function buildHeader(\$data): void
    {
        foreach (\$this->columnKeys as \$k) {
            \$dataColumn      = \$data[\x27dataColumns\x27][\$k];
            \$label           = \$data[\x27columns\x27][\$dataColumn][\x27label\x27];

            // Aggregated column
            if (isset(\$data[\x27aggregatorColumns\x27][\$k])) {
                \$this->headers[] = str_replace(\$dataColumn, \$label, \$k);
            } else {
                \$this->headers[] = \$data[\x27columns\x27][\$dataColumn][\x27label\x27];
            }
        }
    }

    /**
     * @param array \$data
     */
    private function buildTypes(\$data): void
    {
        foreach (\$this->columnKeys as \$k) {
            if (isset(\$data[\x27aggregatorColumns\x27]) && array_key_exists(\$k, \$data[\x27aggregatorColumns\x27])) {
                \$this->types[\$k] = (str_starts_with(\$k, \x27AVG\x27)) ? \x27float\x27 : \x27int\x27;
            } else {
                \$dataColumn      = \$data[\x27dataColumns\x27][\$k];
                \$this->types[\$k] = \$data[\x27columns\x27][\$dataColumn][\x27type\x27];
            }
        }
    }

    /**
     * @param array<mixed> \$aggregatorVal
     */
    public function calcTotal(string \$calcFunction, int \$rowsCount, array &\$aggregatorVal, ?float \$previousVal = null): float|int|null
    {
        switch (\$calcFunction) {
            case \x27COUNT\x27:
            case \x27SUM\x27:
                return (\$previousVal ?? 0) + array_sum(\$aggregatorVal);
            case \x27AVG\x27:
                \$sum = (\$previousVal ?? 0) + array_sum(\$aggregatorVal);
                if (\$this->isLastBatch) {
                    return round(\$sum / \$rowsCount, FormatterHelper::FLOAT_PRECISION);
                }

                return \$sum;
            case \x27MAX\x27:
                if (!is_null(\$previousVal)) {
                    \$aggregatorVal[] = \$previousVal;
                }

                return max(\$aggregatorVal);
            case \x27MIN\x27:
                if (!is_null(\$previousVal)) {
                    \$aggregatorVal[] = \$previousVal;
                }

                return min(\$aggregatorVal);
            default:
                return \$previousVal;
        }
    }

    /**
     * @param array<string> \$aggregators
     */
    private function buildTotals(array \$aggregators): void
    {
        \$dataCount = count(\$this->data) + \$this->preBatchSize;

        if (\$aggregators && !empty(array_keys(\$this->data))) {
            foreach (\$aggregators as \$j => \$v) {
                \$aggregatorVal = array_column(\$this->data, \$j);

                if (\$aggregatorVal) {
                    \$calcFunc         = \$this->getAggregatorCalcFunc(\$j, \$v);
                    \$this->totals[\$j] = \$this->calcTotal(\$calcFunc, \$dataCount, \$aggregatorVal, \$this->totals[\$j] ?? null);
                }
            }
        }
    }

    private function getAggregatorCalcFunc(string \$index, string \$value): string
    {
        return trim(str_replace(\$value, \x27\x27, \$index));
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
        return "@bundles/ReportBundle/Crate/ReportDataResult.php";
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
        return new Source("", "@bundles/ReportBundle/Crate/ReportDataResult.php", "/var/www/html/mautic/app/bundles/ReportBundle/Crate/ReportDataResult.php");
    }
}
