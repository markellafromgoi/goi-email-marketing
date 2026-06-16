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

/* @bundles/CoreBundle/Helper/DateTime/DateTimeToken.php */
class __TwigTemplate_7d608227cac0c9b5f95037438e4ed78e extends Template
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

namespace Mautic\\CoreBundle\\Helper\\DateTime;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;

class DateTimeToken
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private DateTimeLocalization \$dateTimeLocalization,
    ) {
    }

    /**
     * @return array<string>
     */
    public function getTokens(string \$content, ?string \$contactTimezone = null): array
    {
        \$tokens = [];
        preg_match_all(\x27/{today(.*?)}/\x27, \$content, \$matches);
        foreach (\$matches[1] as \$key => \$modifier) {
            \$token = \$matches[0][\$key];

            if (isset(\$tokens[\$token])) {
                continue;
            }

            \$tokens[\$token] = \$this->getToday(\$modifier, \$contactTimezone);
        }

        return \$tokens;
    }

    private function getToday(string \$modifier, ?string \$contactTimezone): string
    {
        \$defaultDateFormat     = \$this->coreParametersHelper->get(\x27date_format_dateonly\x27);
        \$defaultTimeFormat     = \$this->coreParametersHelper->get(\x27date_format_timeonly\x27);
        \$defaultDatetimeFormat = sprintf(\x27%s %s\x27, \$defaultDateFormat, \$defaultTimeFormat);
        \$contactTimezone       = \$contactTimezone ?: \$this->coreParametersHelper->get(\x27default_timezone\x27, \x27UTC\x27);
        \$dateTime              = new \\DateTime(\x27now\x27, new \\DateTimeZone(\$contactTimezone));

        \$parseModifier = explode(\x27|\x27, ltrim(\$modifier, \x27|\x27));
        \$modifier      = \$parseModifier[0] ?? \x27\x27;
        \$relativeDate  = \$parseModifier[1] ?? \x27\x27;

        \$format = match (\$modifier) {
            \x27datetime\x27 => \$defaultDatetimeFormat,
            \x27date\x27     => \$defaultDateFormat,
            \x27time\x27     => \$defaultTimeFormat,
            default    => \$modifier ?: \$defaultDatetimeFormat,
        };

        if (\$relativeDate) {
            \$dateTime->modify(\$relativeDate);
        }

        return \$this->dateTimeLocalization->localize(\$dateTime->format(\$format));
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
        return "@bundles/CoreBundle/Helper/DateTime/DateTimeToken.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/DateTime/DateTimeToken.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/DateTime/DateTimeToken.php");
    }
}
