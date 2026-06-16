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

/* @bundles/CoreBundle/Helper/Chart/LineChart.php */
class __TwigTemplate_e38c97b0486816aad6bccbc9d7610c7b extends Template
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

/**
 * Line chart requires the same data as Bar chart.
 */
class LineChart extends AbstractChart implements ChartInterface
{
    /**
     * Match date/time unit to a humanly readable label
     * {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}.
     *
     * @var array
     */
    protected \$labelFormats = [
        \x27s\x27 => \x27H:i:s\x27,
        \x27i\x27 => \x27H:i\x27,
        \x27H\x27 => \x27M j ga\x27,
        \x27d\x27 => \x27M j, y\x27,
        \x27D\x27 => \x27M j, y\x27, // (\x27D\x27 is BC. Can be removed when all charts use this class)
        \x27W\x27 => \x27\\W\\e\\e\\k W\x27, // (Week is escaped here so it\x27s not interpreted when creating labels)
        \x27m\x27 => \x27M Y\x27,
        \x27M\x27 => \x27M Y\x27, // (\x27M\x27 is BC. Can be removed when all charts use this class)
        \x27Y\x27 => \x27Y\x27,
    ];

    /**
     * Defines the basic chart values, generates the time axe labels from it.
     *
     * @param string|null \$unit       {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param \\DateTime   \$dateFrom
     * @param \\DateTime   \$dateTo
     * @param string      \$dateFormat
     */
    public function __construct(
        ?string \$unit = null,
        \$dateFrom = null,
        \$dateTo = null,
        protected \$dateFormat = null,
    ) {
        \$this->unit       = \$unit ?? \$this->getTimeUnitFromDateRange(\$dateFrom, \$dateTo);
        \$this->isTimeUnit = in_array(\$this->unit, [\x27H\x27, \x27i\x27, \x27s\x27]);
        \$this->setDateRange(\$dateFrom, \$dateTo);
        \$this->amount     = \$this->countAmountFromDateRange();
        \$this->generateTimeLabels(\$this->amount);
        \$this->dateTo = \$this->addOneUnitMinusOneSec(\$this->dateTo);
    }

    /**
     * @return array{labels: mixed[], datasets: mixed[]}
     */
    public function render(): array
    {
        return [
            \x27labels\x27   => \$this->labels,
            \x27datasets\x27 => \$this->datasets,
        ];
    }

    /**
     * Define a dataset by name and data. Method will add the rest.
     *
     * @param string \$label
     *
     * @return \$this
     */
    public function setDataset(\$label, array \$data)
    {
        \$datasetId = count(\$this->datasets);

        \$baseData = [
            \x27label\x27 => \$label,
            \x27data\x27  => \$data,
        ];

        \$this->datasets[] = array_merge(\$baseData, \$this->generateColors(\$datasetId));

        return \$this;
    }

    /**
     * Generate array of labels from the form data.
     *
     * @param int \$amount
     */
    public function generateTimeLabels(\$amount): void
    {
        if (!isset(\$this->labelFormats[\$this->unit])) {
            throw new \\UnexpectedValueException(\x27Date/Time unit \"\x27.\$this->unit.\x27\" is not available for a label.\x27);
        }

        /** @var \\DateTime \$date */
        \$date    = clone \$this->dateFrom;
        \$oneUnit = \$this->getUnitInterval();
        \$format  = !empty(\$this->dateFormat) ? \$this->dateFormat : \$this->labelFormats[\$this->unit];

        for (\$i = 0; \$i < \$amount; ++\$i) {
            \$this->labels[] = \$date->format(\$format);

            // Special case for months because PHP behaves weird with February
            if (\x27m\x27 === \$this->unit) {
                \$date->modify(\x27first day of next month\x27);
            } else {
                \$date->add(\$oneUnit);
            }
        }
    }

    /**
     * Generate unique color for the dataset.
     *
     * @param int \$datasetId
     */
    public function generateColors(\$datasetId): array
    {
        \$color = \$this->configureColorHelper(\$datasetId);

        return [
            \x27backgroundColor\x27           => \$color->toRgba(0.1),
            \x27borderColor\x27               => \$color->toRgba(0.8),
            \x27pointHoverBackgroundColor\x27 => \$color->toRgba(1),
            \x27pointHoverBorderColor\x27     => \$color->toRgba(1),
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
        return "@bundles/CoreBundle/Helper/Chart/LineChart.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Chart/LineChart.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Chart/LineChart.php");
    }
}
