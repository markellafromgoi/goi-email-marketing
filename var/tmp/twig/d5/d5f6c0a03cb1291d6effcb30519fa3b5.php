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

/* @bundles/ReportBundle/Scheduler/Enum/SchedulerEnum.php */
class __TwigTemplate_dd120552d0c421cfcb76dffb9d0be4cc extends Template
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

namespace Mautic\\ReportBundle\\Scheduler\\Enum;

class SchedulerEnum
{
    public const UNIT_NOW     = \x27NOW\x27;

    public const UNIT_DAILY   = \x27DAILY\x27;

    public const UNIT_WEEKLY  = \x27WEEKLY\x27; // Defined in report.js too

    public const UNIT_MONTHLY = \x27MONTHLY\x27; // Defined in report.js too

    public const DAY_MO        = \x27MO\x27;

    public const DAY_TU        = \x27TU\x27;

    public const DAY_WE        = \x27WE\x27;

    public const DAY_TH        = \x27TH\x27;

    public const DAY_FR        = \x27FR\x27;

    public const DAY_SA        = \x27SA\x27;

    public const DAY_SU        = \x27SU\x27;

    public const DAY_WEEK_DAYS = \x27WEEK_DAYS\x27;

    public const MONTH_FREQUENCY_FIRST = \x271\x27;

    public const MONTH_FREQUENCY_LAST  = \x27-1\x27;

    public static function getUnitEnumForSelect(): array
    {
        return [
            \x27mautic.report.schedule.unit.now\x27   => self::UNIT_NOW,
            \x27mautic.report.schedule.unit.day\x27   => self::UNIT_DAILY,
            \x27mautic.report.schedule.unit.week\x27  => self::UNIT_WEEKLY,
            \x27mautic.report.schedule.unit.month\x27 => self::UNIT_MONTHLY,
        ];
    }

    public static function getDayEnumForSelect(): array
    {
        return [
            \x27mautic.report.schedule.day.monday\x27    => self::DAY_MO,
            \x27mautic.report.schedule.day.tuesday\x27   => self::DAY_TU,
            \x27mautic.report.schedule.day.wednesday\x27 => self::DAY_WE,
            \x27mautic.report.schedule.day.thursday\x27  => self::DAY_TH,
            \x27mautic.report.schedule.day.friday\x27    => self::DAY_FR,
            \x27mautic.report.schedule.day.saturday\x27  => self::DAY_SA,
            \x27mautic.report.schedule.day.sunday\x27    => self::DAY_SU,
            \x27mautic.report.schedule.day.week_days\x27 => self::DAY_WEEK_DAYS,
        ];
    }

    public static function getMonthFrequencyForSelect(): array
    {
        return [
            \x27mautic.report.schedule.month_frequency.first\x27 => self::MONTH_FREQUENCY_FIRST,
            \x27mautic.report.schedule.month_frequency.last\x27  => self::MONTH_FREQUENCY_LAST,
        ];
    }

    public static function getWeekDays(): array
    {
        return [
            self::DAY_MO,
            self::DAY_TU,
            self::DAY_WE,
            self::DAY_TH,
            self::DAY_FR,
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
        return "@bundles/ReportBundle/Scheduler/Enum/SchedulerEnum.php";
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
        return new Source("", "@bundles/ReportBundle/Scheduler/Enum/SchedulerEnum.php", "/var/www/html/mautic/app/bundles/ReportBundle/Scheduler/Enum/SchedulerEnum.php");
    }
}
