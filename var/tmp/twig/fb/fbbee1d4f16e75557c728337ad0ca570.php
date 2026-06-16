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

/* @bundles/CoreBundle/Twig/Helper/DateHelper.php */
class __TwigTemplate_8163e0fbc400503ddd79fec8e146a38e extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Helper;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class DateHelper
{
    /**
     * @var string[]
     */
    private array \$formats;

    private DateTimeHelper \$helper;

    /**
     * @param string \$dateFullFormat
     * @param string \$dateShortFormat
     * @param string \$dateOnlyFormat
     * @param string \$timeOnlyFormat
     */
    public function __construct(
        \$dateFullFormat,
        \$dateShortFormat,
        \$dateOnlyFormat,
        \$timeOnlyFormat,
        private TranslatorInterface \$translator,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
        \$this->formats = [
            \x27datetime\x27 => \$dateFullFormat,
            \x27short\x27    => \$dateShortFormat,
            \x27date\x27     => \$dateOnlyFormat,
            \x27time\x27     => \$timeOnlyFormat,
        ];

        \$this->helper               = new DateTimeHelper(\x27\x27, \x27Y-m-d H:i:s\x27, \x27local\x27);
    }

    /**
     * @param string           \$type
     * @param \\DateTime|string \$datetime
     * @param string           \$timezone
     * @param string           \$fromFormat
     *
     * @return string
     */
    private function format(\$type, \$datetime, \$timezone, \$fromFormat)
    {
        if (empty(\$datetime)) {
            return \x27\x27;
        }
        \$this->helper->setDateTime(\$datetime, \$fromFormat, \$timezone);

        return \$this->helper->toLocalString(
            \$this->formats[\$type]
        );
    }

    /**
     * Returns full date. eg. October 8, 2014 21:19.
     *
     * @param \\DateTime|string \$datetime
     * @param string           \$timezone
     * @param string           \$fromFormat
     *
     * @return string
     */
    public function toFull(\$datetime, \$timezone = \x27local\x27, \$fromFormat = \x27Y-m-d H:i:s\x27)
    {
        return \$this->format(\x27datetime\x27, \$datetime, \$timezone, \$fromFormat);
    }

    /**
     * Returns date and time concat eg 2014-08-02 5:00am.
     *
     * @param \\DateTime|string \$datetime
     * @param string           \$timezone
     * @param string           \$fromFormat
     *
     * @return string
     */
    public function toFullConcat(\$datetime, \$timezone = \x27local\x27, \$fromFormat = \x27Y-m-d H:i:s\x27)
    {
        \$this->helper->setDateTime(\$datetime, \$fromFormat, \$timezone);

        return \$this->helper->toLocalString(
            \$this->formats[\x27date\x27].\x27 \x27.\$this->formats[\x27time\x27]
        );
    }

    /**
     * Returns short date format eg Sun, Oct 8.
     *
     * @param \\DateTime|string \$datetime
     * @param string           \$timezone
     * @param string           \$fromFormat
     *
     * @return string
     */
    public function toShort(\$datetime, \$timezone = \x27local\x27, \$fromFormat = \x27Y-m-d H:i:s\x27)
    {
        return \$this->format(\x27short\x27, \$datetime, \$timezone, \$fromFormat);
    }

    /**
     * Returns date only e.g. 2014-08-09.
     *
     * @param \\DateTime|string \$datetime
     * @param string           \$timezone
     * @param string           \$fromFormat
     *
     * @return string
     */
    public function toDate(\$datetime, \$timezone = \x27local\x27, \$fromFormat = \x27Y-m-d H:i:s\x27)
    {
        return \$this->format(\x27date\x27, \$datetime, \$timezone, \$fromFormat);
    }

    /**
     * Returns time only e.g. 21:19.
     *
     * @param \\DateTime|string \$datetime
     * @param string           \$timezone
     * @param string           \$fromFormat
     *
     * @return string
     */
    public function toTime(\$datetime, \$timezone = \x27local\x27, \$fromFormat = \x27Y-m-d H:i:s\x27)
    {
        return \$this->format(\x27time\x27, \$datetime, \$timezone, \$fromFormat);
    }

    /**
     * Returns date/time like Today, 10:00 AM.
     *
     * @param string|int<min, -1>|int<1, max>|\\DateTime \$datetime
     * @param string                                    \$timezone
     * @param string                                    \$fromFormat
     * @param bool                                      \$forceDateForNonText If true, return as full date/time rather than \"29 days ago\"
     */
    public function toText(\$datetime, \$timezone = \x27local\x27, \$fromFormat = \x27Y-m-d H:i:s\x27, \$forceDateForNonText = false): string
    {
        if (empty(\$datetime)) {
            return \x27\x27;
        }

        \$this->helper->setDateTime(\$datetime, \$fromFormat, \$timezone);

        \$textDate = \$this->helper->getTextDate();
        \$dt       = \$this->helper->getLocalDateTime();

        if (\$textDate) {
            return \$this->translator->trans(\x27mautic.core.date.\x27.\$textDate, [\x27%time%\x27 => \$dt->format(\$this->coreParametersHelper->get(\x27date_format_timeonly\x27))]);
        }
        \$interval = \$this->helper->getDiff(\x27now\x27, null, true);

        if (\$interval->invert && !\$forceDateForNonText) {
            // In the past
            return \$this->translator->trans(\x27mautic.core.date.ago\x27, [\x27%days%\x27 => \$interval->days]);
        }

        // In the future
        return \$this->toFullConcat(\$datetime, \$timezone, \$fromFormat);
    }

    /**
     * Format DateInterval into humanly readable format.
     * Example: 55 minutes 49 seconds.
     * It doesn\x27t return zero values like 0 years.
     */
    public function formatRange(\\DateInterval \$range): string
    {
        \$formated  = [];
        \$timeUnits = [\x27y\x27 => \x27year\x27, \x27m\x27 => \x27month\x27, \x27d\x27 => \x27day\x27, \x27h\x27 => \x27hour\x27, \x27i\x27 => \x27minute\x27, \x27s\x27 => \x27second\x27];

        foreach (\$timeUnits as \$key => \$unit) {
            if (\$range->{\$key}) {
                \$formated[] = \$this->translator->trans(
                    \x27mautic.core.date.\x27.\$unit,
                    [\x27%count%\x27 => \$range->{\$key}]
                );
            }
        }

        if (empty(\$formated)) {
            return \$this->translator->trans(\x27mautic.core.date.less.than.second\x27);
        }

        return implode(\x27 \x27, \$formated);
    }

    /**
     * @return string
     */
    public function getFullFormat()
    {
        return \$this->formats[\x27datetime\x27];
    }

    /**
     * @return string
     */
    public function getDateFormat()
    {
        return \$this->formats[\x27date\x27];
    }

    /**
     * @return string
     */
    public function getTimeFormat()
    {
        return \$this->formats[\x27time\x27];
    }

    /**
     * @return string
     */
    public function getShortFormat()
    {
        return \$this->formats[\x27short\x27];
    }

    public function getName(): string
    {
        return \x27date\x27;
    }

    /**
     * Returns a humanized date string like \"X hours ago\".
     *
     * @param \\DateTime|string \$datetime
     */
    public function toHumanized(\$datetime, string \$timezone = \x27local\x27, string \$fromFormat = \x27Y-m-d H:i:s\x27): string
    {
        if (empty(\$datetime)) {
            return \x27\x27;
        }

        \$this->helper->setDateTime(\$datetime, \$fromFormat, \$timezone);
        \$date = \$this->helper->getDateTime();

        // Use default timezone if \x27local\x27 is provided
        \$nowTimezone = (\x27local\x27 === \$timezone) ? date_default_timezone_get() : \$timezone;
        \$now         = new \\DateTime(\x27now\x27, new \\DateTimeZone(\$nowTimezone));

        \$diff = \$now->diff(\$date);

        if (\$diff->y > 0) {
            return \$this->translator->trans(\x27mautic.core.date.years.ago\x27, [\x27%count%\x27 => \$diff->y]);
        }
        if (\$diff->m > 0) {
            return \$this->translator->trans(\x27mautic.core.date.months.ago\x27, [\x27%count%\x27 => \$diff->m]);
        }
        if (\$diff->d > 0) {
            return \$this->translator->trans(\x27mautic.core.date.days.ago\x27, [\x27%count%\x27 => \$diff->d]);
        }
        if (\$diff->h > 0) {
            return \$this->translator->trans(\x27mautic.core.date.hours.ago\x27, [\x27%count%\x27 => \$diff->h]);
        }
        if (\$diff->i > 0) {
            return \$this->translator->trans(\x27mautic.core.date.minutes.ago\x27, [\x27%count%\x27 => \$diff->i]);
        }

        return \$this->translator->trans(\x27mautic.core.date.just.now\x27);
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
        return "@bundles/CoreBundle/Twig/Helper/DateHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/DateHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/DateHelper.php");
    }
}
