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

/* @bundles/StatsBundle/Aggregate/Calculator.php */
class __TwigTemplate_5161a02e2c9a53a1851bed8e40167f3c extends Template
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

namespace Mautic\\StatsBundle\\Aggregate;

use Mautic\\StatsBundle\\Aggregate\\Collection\\DAO\\StatDAO;
use Mautic\\StatsBundle\\Aggregate\\Collection\\DAO\\StatsDAO;
use Mautic\\StatsBundle\\Aggregate\\Helper\\CalculatorHelper;

class Calculator
{
    public function __construct(
        private StatsDAO \$statsDAO,
        private ?\\DateTimeInterface \$fromDateTime = null,
        private ?\\DateTimeInterface \$toDateTime = null,
    ) {
    }

    /**
     * @param string \$labelFormat
     *
     * @throws \\Exception
     */
    public function getSumsByYear(\$labelFormat = \x27Y\x27): StatDAO
    {
        \$statDAO  = new StatDAO();
        \$lastYear = \$this->fromDateTime ? \$this->fromDateTime->format(\x27Y\x27) : null;

        foreach (\$this->statsDAO->getYears() as \$thisYear => \$stats) {
            CalculatorHelper::fillInMissingYears(\$statDAO, \$lastYear, \$thisYear, \$labelFormat);

            \$statDAO->addStat(
                CalculatorHelper::getYearLabel(\$thisYear, \$labelFormat),
                \$stats->getSum()
            );

            \$lastYear = \$thisYear;
        }

        if (\$this->toDateTime) {
            CalculatorHelper::fillInMissingYears(\$statDAO, \$lastYear, \$this->toDateTime->format(\x27Y\x27), \$labelFormat);
        }

        return \$statDAO;
    }

    /**
     * @param string \$labelFormat
     *
     * @throws \\Exception
     */
    public function getSumsByMonth(\$labelFormat = \x27Y-m\x27): StatDAO
    {
        \$statDAO   = new StatDAO();
        \$lastMonth = \$this->fromDateTime ? \$this->fromDateTime->format(\x27Y-m\x27) : null;

        foreach (\$this->statsDAO->getMonths() as \$thisMonth => \$stats) {
            CalculatorHelper::fillInMissingMonths(\$statDAO, \$lastMonth, \$thisMonth, \$labelFormat);

            \$statDAO->addStat(
                CalculatorHelper::getMonthLabel(\$thisMonth, \$labelFormat),
                \$stats->getSum()
            );

            \$lastMonth = \$thisMonth;
        }

        if (\$this->toDateTime) {
            CalculatorHelper::fillInMissingMonths(\$statDAO, \$lastMonth, \$this->toDateTime->format(\x27Y-m\x27), \$labelFormat);
        }

        return \$statDAO;
    }

    /**
     * @param string \$labelFormat
     *
     * @throws \\Exception
     */
    public function getSumsByDay(\$labelFormat = \x27Y-m-d\x27): StatDAO
    {
        \$statDAO   = new StatDAO();
        \$yesterday = \$this->fromDateTime ? \$this->fromDateTime->format(\x27Y-m-d\x27) : null;

        foreach (\$this->statsDAO->getDays() as \$today => \$stats) {
            CalculatorHelper::fillInMissingDays(\$statDAO, \$yesterday, \$today, \$labelFormat);

            \$statDAO->addStat(
                CalculatorHelper::getDayLabel(\$today, \$labelFormat),
                \$stats->getSum()
            );

            \$yesterday = \$today;
        }

        if (\$this->toDateTime) {
            CalculatorHelper::fillInMissingDays(\$statDAO, \$yesterday, \$this->toDateTime->format(\x27Y-m-d\x27), \$labelFormat);
        }

        return \$statDAO;
    }

    /**
     * @param string \$labelFormat
     *
     * @throws \\Exception
     */
    public function getSumsByWeek(\$labelFormat = \x27Y-W\x27): StatDAO
    {
        \$statDAO   = new StatDAO();
        \$yesterday = \$this->fromDateTime ? \$this->fromDateTime->format(\x27Y-W\x27) : null;

        foreach (\$this->statsDAO->getWeeks() as \$today => \$stats) {
            CalculatorHelper::fillInMissingWeeks(\$statDAO, \$yesterday, \$today, \$labelFormat);

            \$statDAO->addStat(
                \$today,
                \$stats->getCount()
            );

            \$yesterday = \$today;
        }

        \$yesterday = (new \\DateTime(CalculatorHelper::getWeekDateString(\$yesterday)))->modify(\x27+1 week\x27)->format(\x27Y-W\x27);

        if (\$this->toDateTime) {
            /** @var \\DateTime \$tomorrow */
            \$tomorrow = clone \$this->toDateTime;
            CalculatorHelper::fillInMissingWeeks(\$statDAO, \$yesterday, \$tomorrow->modify(\x27+1 week\x27)->format(\x27Y-W\x27), \$labelFormat);
        }

        return \$statDAO;
    }

    /**
     * @param string \$labelFormat
     *
     * @throws \\Exception
     */
    public function getCountsByHour(\$labelFormat = \x27Y-m-d H\x27): StatDAO
    {
        \$statDAO  = new StatDAO();
        \$lastHour = \$this->fromDateTime ? \$this->fromDateTime->format(\x27Y-m-d H\x27) : null;

        foreach (\$this->statsDAO->getHours() as \$thisHour => \$stats) {
            CalculatorHelper::fillInMissingHours(\$statDAO, \$lastHour, \$thisHour, \$labelFormat);

            \$statDAO->addStat(
                CalculatorHelper::getHourLabel(\$thisHour, \$labelFormat),
                \$stats->getCount()
            );

            \$lastHour = \$thisHour;
        }

        if (\$this->toDateTime) {
            CalculatorHelper::fillInMissingHours(\$statDAO, \$lastHour, \$this->toDateTime->format(\x27Y-m-d H\x27), \$labelFormat);
        }

        return \$statDAO;
    }

    public function getSum(): StatDAO
    {
        \$statDAO = new StatDAO();
        \$sum     = 0;

        foreach (\$this->statsDAO->getYears() as \$stats) {
            \$sum += \$stats->getSum();
        }

        return \$statDAO;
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
        return "@bundles/StatsBundle/Aggregate/Calculator.php";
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
        return new Source("", "@bundles/StatsBundle/Aggregate/Calculator.php", "/var/www/html/mautic/app/bundles/StatsBundle/Aggregate/Calculator.php");
    }
}
