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

/* @bundles/LeadBundle/Segment/Decorator/Date/DateOptionFactory.php */
class __TwigTemplate_83a3cfab3a5e59906b224ba959028fc3 extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Decorator\\Date;

use Mautic\\LeadBundle\\Segment\\ContactSegmentFilterCrate;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Day\\DateDayToday;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Day\\DateDayTomorrow;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Day\\DateDayYesterday;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Month\\DateMonthLast;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Month\\DateMonthNext;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Month\\DateMonthThis;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Other\\DateAnniversary;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Other\\DateDefault;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Other\\DateRelativeInterval;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Week\\DateWeekLast;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Week\\DateWeekNext;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Week\\DateWeekThis;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Year\\DateYearLast;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Year\\DateYearNext;
use Mautic\\LeadBundle\\Segment\\Decorator\\Date\\Year\\DateYearThis;
use Mautic\\LeadBundle\\Segment\\Decorator\\DateDecorator;
use Mautic\\LeadBundle\\Segment\\Decorator\\FilterDecoratorInterface;
use Mautic\\LeadBundle\\Segment\\RelativeDate;

class DateOptionFactory
{
    public function __construct(
        private DateDecorator \$dateDecorator,
        private RelativeDate \$relativeDate,
        private TimezoneResolver \$timezoneResolver,
    ) {
    }

    public function getDateOption(ContactSegmentFilterCrate \$leadSegmentFilterCrate): FilterDecoratorInterface
    {
        \$originalValue        = \$leadSegmentFilterCrate->getFilter();
        \$relativeDateStrings  = \$this->relativeDate->getRelativeDateStrings();
        \$dateOptionParameters = new DateOptionParameters(\$leadSegmentFilterCrate, \$relativeDateStrings, \$this->timezoneResolver);
        \$timeframe            = \$dateOptionParameters->getTimeframe();

        if (!\$timeframe) {
            return new DateDefault(\$this->dateDecorator, \$originalValue);
        }

        switch (\$timeframe) {
            case \x27birthday\x27:
            case \x27anniversary\x27:
            case str_contains(\$timeframe, \x27anniversary\x27)
                || str_contains(\$timeframe, \x27birthday\x27):
                return new DateAnniversary(\$this->dateDecorator, \$dateOptionParameters);
            case \x27today\x27:
                return new DateDayToday(\$this->dateDecorator, \$dateOptionParameters);
            case \x27tomorrow\x27:
                return new DateDayTomorrow(\$this->dateDecorator, \$dateOptionParameters);
            case \x27yesterday\x27:
                return new DateDayYesterday(\$this->dateDecorator, \$dateOptionParameters);
            case \x27week_last\x27:
                return new DateWeekLast(\$this->dateDecorator, \$dateOptionParameters);
            case \x27week_next\x27:
                return new DateWeekNext(\$this->dateDecorator, \$dateOptionParameters);
            case \x27week_this\x27:
                return new DateWeekThis(\$this->dateDecorator, \$dateOptionParameters);
            case \x27month_last\x27:
                return new DateMonthLast(\$this->dateDecorator, \$dateOptionParameters);
            case \x27month_next\x27:
                return new DateMonthNext(\$this->dateDecorator, \$dateOptionParameters);
            case \x27month_this\x27:
                return new DateMonthThis(\$this->dateDecorator, \$dateOptionParameters);
            case \x27year_last\x27:
                return new DateYearLast(\$this->dateDecorator, \$dateOptionParameters);
            case \x27year_next\x27:
                return new DateYearNext(\$this->dateDecorator, \$dateOptionParameters);
            case \x27year_this\x27:
                return new DateYearThis(\$this->dateDecorator, \$dateOptionParameters);
            case str_contains(\$timeframe[0], \x27-\x27) // -5 days
                || str_contains(\$timeframe[0], \x27+\x27) // +5 days
                || false !== \$this->isRelativeFormatsPresent(\$timeframe):
                return new DateRelativeInterval(\$this->dateDecorator, \$originalValue, \$dateOptionParameters);
            default:
                return new DateDefault(\$this->dateDecorator, \$originalValue);
        }
    }

    protected function isRelativeFormatsPresent(string \$timeframe): bool
    {
        \$notations = [
            \x27first day of \x27, // first day of January 2021
            \x27last day of \x27, // last day of January 2021
            \x27 ago\x27, // 5 days ago
        ];

        foreach (\$notations as \$notation) {
            if (str_contains(\$timeframe, \$notation)) {
                return true;
            }
        }

        return false;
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
        return "@bundles/LeadBundle/Segment/Decorator/Date/DateOptionFactory.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Decorator/Date/DateOptionFactory.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Decorator/Date/DateOptionFactory.php");
    }
}
