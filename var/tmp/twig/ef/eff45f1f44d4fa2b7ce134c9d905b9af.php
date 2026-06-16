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

/* @bundles/CoreBundle/Helper/Chart/AbstractChart.php */
class __TwigTemplate_44cad6cf9383f543b4fb3c8d2481d828 extends Template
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

use Mautic\\CoreBundle\\Helper\\ColorHelper;

abstract class AbstractChart
{
    use DateRangeUnitTrait;

    /**
     * Datasets of the chart.
     *
     * @var array
     */
    protected \$datasets = [];

    /**
     * Labels of the time axe.
     *
     * @var array
     */
    protected \$labels = [];

    /**
     * Date from.
     *
     * @var \\DateTimeInterface|\\DateTime
     */
    protected \$dateFrom;

    /**
     * Date to.
     *
     * @var \\DateTimeInterface|\\DateTime
     */
    protected \$dateTo;

    /**
     * Timezone data is requested to be in.
     *
     * @var \\DateTimeZone
     */
    protected \$timezone;

    /**
     * Time unit.
     *
     * @var string
     */
    protected \$unit;

    /**
     * True if unit is H, i, or s.
     *
     * @var bool
     */
    protected \$isTimeUnit = false;

    /**
     * amount of items.
     *
     * @var int
     */
    protected \$amount;

    /**
     * Default Mautic colors.
     *
     * @var array
     */
    public \$colors = [\x27#4E5D9D\x27, \x27#00B49C\x27, \x27#FD9572\x27, \x27#FDB933\x27, \x27#757575\x27, \x27#9C4E5C\x27, \x27#694535\x27, \x27#596935\x27];

    /**
     * Get chart time unit.
     *
     * @return string
     */
    public function getUnit()
    {
        return \$this->unit;
    }

    /**
     * Create a DateInterval time unit.
     *
     * @param string \$unit
     *
     * @return \\DateInterval
     */
    public function getUnitInterval(\$unit = null)
    {
        if (!\$unit) {
            \$unit = \$this->unit;
        }

        \$isTime = in_array(\$unit, [\x27H\x27, \x27i\x27, \x27s\x27]) ? \x27T\x27 : \x27\x27;

        if (\x27i\x27 == \$unit) {
            \$unit = \x27M\x27;
        }

        return new \\DateInterval(\x27P\x27.\$isTime.\x271\x27.strtoupper(\$unit));
    }

    /**
     * Helper function to shorten/truncate a string.
     *
     * @param string \$string
     * @param int    \$length
     * @param string \$append
     *
     * @return string
     */
    public static function truncate(\$string, \$length = 100, \$append = \x27...\x27)
    {
        \$string = trim(\$string);

        if (strlen(\$string) > \$length) {
            \$string = wordwrap(\$string, \$length);
            \$string = explode(\"\\n\", \$string, 2);
            \$string = \$string[0].\$append;
        }

        return \$string;
    }

    /**
     * Sets the clones of the date range and validates it.
     */
    public function setDateRange(\\DateTimeInterface \$dateFrom, \\DateTimeInterface \$dateTo): void
    {
        \$this->timezone = \$dateFrom->getTimezone();
        /** @var \\DateTime \$dateFrom */
        \$this->dateFrom = clone \$dateFrom;
        /** @var \\DateTime \$dateTo */
        \$this->dateTo   = clone \$dateTo;

        // a diff of two identical dates returns 0, but we expect 24 hours
        if (\$dateFrom == \$dateTo) {
            \$this->dateTo->modify(\x27+1 day\x27);
        }

        // If today, adjust dateTo to be end of today if unit is not time based or to the current hour if it is
        if (!\$this->isTimeUnit) {
            \$this->dateTo->setTime(23, 59, 59);

            return;
        }

        // If time aware and the to date is today, set the stats to the current hour to avoid empty future hours in graphs
        \$now = new \\DateTime();
        if (\$now->format(\x27Y-m-d\x27) === \$this->dateTo->format(\x27Y-m-d\x27)) {
            \$this->dateTo = \$now;
        }
    }

    /**
     * Modify the date to add one current time unit to it and subtract 1 second.
     * Can be used to get the current day results.
     */
    public function addOneUnitMinusOneSec(\\DateTime|\\DateTimeImmutable &\$date): \\DateTime|\\DateTimeImmutable
    {
        return \$date->add(\$this->getUnitInterval())->modify(\x27-1 sec\x27);
    }

    /**
     * Count amount of time slots of a time unit from a date range.
     *
     * @return int
     */
    public function countAmountFromDateRange()
    {
        switch (\$this->unit) {
            case \x27s\x27:
                \$value  = (int) \$this->dateTo->diff(\$this->dateFrom)->format(\x27%s\x27);
                \$amount = \$value + 1;
                break;
            case \x27i\x27:
                \$value  = (int) \$this->dateTo->diff(\$this->dateFrom)->format(\x27%i\x27);
                \$amount = \$value + 1;
                break;
            case \x27d\x27:
                \$value  = (int) \$this->dateTo->diff(\$this->dateFrom)->format(\x27%a\x27);
                \$amount = \$value + 1;
                break;
            case \x27W\x27:
                \$dayAmount = (int) \$this->dateTo->diff(\$this->dateFrom)->format(\x27%a\x27);
                \$amount    = (int) (ceil(\$dayAmount / 7) + 1);
                break;
            case \x27m\x27:
                \$dateDiff = \$this->dateTo->diff(\$this->dateFrom);
                \$years    = (int) \$dateDiff->format(\x27%y\x27);
                \$months   = (int) \$dateDiff->format(\x27%m\x27);
                \$amount   = \$years * 12 + \$months;

                // Add 1 month if there are some days left
                if ((int) \$dateDiff->format(\x27%d\x27) > 0) {
                    ++\$amount;
                }

                // Add 1 month if count of days are greater or equal than in date to
                if ((int) \$this->dateFrom->format(\x27d\x27) >= (int) \$this->dateTo->format(\x27d\x27)) {
                    ++\$amount;
                }
                break;
            case \x27H\x27:
                \$dateDiff = \$this->dateTo->diff(\$this->dateFrom);
                \$amount   = \$dateDiff->h + \$dateDiff->days * 24;
                ++\$amount;
                break;
            default:
                \$value  = (int) \$this->dateTo->diff(\$this->dateFrom)->format(\x27%\x27.\$this->unit);
                \$amount = \$value + 1;
                break;
        }

        return \$amount;
    }

    /**
     * Generate unique color for the dataset.
     *
     * @param int \$datasetId
     *
     * @return ColorHelper
     */
    public function configureColorHelper(\$datasetId)
    {
        \$colorHelper = new ColorHelper();

        if (isset(\$this->colors[\$datasetId])) {
            \$color = \$colorHelper->setHex(\$this->colors[\$datasetId]);
        } else {
            \$color = \$colorHelper->buildRandomColor();
        }

        return \$color;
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
        return "@bundles/CoreBundle/Helper/Chart/AbstractChart.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Chart/AbstractChart.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Chart/AbstractChart.php");
    }
}
