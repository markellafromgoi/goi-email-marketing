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

/* @bundles/LeadBundle/Report/DncReportService.php */
class __TwigTemplate_ee6cd40a3ffe5ba8c2fb45008eea6fb9 extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\Report;

use Mautic\\LeadBundle\\Entity\\DoNotContact as DNC;
use Mautic\\LeadBundle\\Helper\\DncFormatterHelper;
use Mautic\\LeadBundle\\Model\\DoNotContact;

class DncReportService
{
    public const DEFAULT_DNC_OPTIONS = [
        [\x27reason\x27 => DNC::UNSUBSCRIBED, \x27channel\x27 => \x27email\x27],
        [\x27reason\x27 => DNC::BOUNCED, \x27channel\x27 => \x27email\x27],
        [\x27reason\x27 => DNC::MANUAL, \x27channel\x27 => \x27email\x27],
    ];

    public function __construct(
        private DoNotContact \$doNotContactModel,
        private DncFormatterHelper \$dncFormatterHelper,
    ) {
    }

    /**
     * Returns the configuration for DNC columns used in reports.
     *
     * @return array<string, array<string, string>> an associative array defining DNC columns, including alias, label, type, and SQL formula
     */
    public function getDncColumns(): array
    {
        return [
            \x27dnc_preferences\x27 => [
                \x27alias\x27   => \x27dnc_preferences\x27,
                \x27label\x27   => \x27mautic.lead.report.dnc_preferences\x27,
                \x27type\x27    => \x27string\x27,
                \x27formula\x27 => \x27(SELECT GROUP_CONCAT(CONCAT(dnc.reason, \\\x27:\\\x27, dnc.channel) ORDER BY dnc.date_added DESC SEPARATOR \\\x27,\\\x27) FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_donotcontact dnc WHERE dnc.lead_id = l.id)\x27,
            ],
        ];
    }

    /**
     * Returns the configuration for DNC filters used in reports.
     *
     * @return array<string, array<string, mixed>> an associative array defining DNC filters, including label, type, list options, and operators
     */
    public function getDncFilters(): array
    {
        \$dncOptions    = \$this->doNotContactModel->getReasonChannelCombinations();
        \$mergedOptions = array_unique(
            array_merge(\$dncOptions, self::DEFAULT_DNC_OPTIONS),
            SORT_REGULAR
        );

        \$listOptions = [];
        foreach (\$mergedOptions as \$dncOption) {
            \$key               = \"{\$dncOption[\x27channel\x27]}:{\$dncOption[\x27reason\x27]}\";
            \$label             = \$this->dncFormatterHelper->printReasonWithChannel(\$dncOption[\x27reason\x27], \$dncOption[\x27channel\x27]);
            \$listOptions[\$key] = \$label;
        }

        return [
            \x27dnc_preferences\x27 => [
                \x27label\x27     => \x27mautic.lead.report.dnc_preferences\x27,
                \x27type\x27      => \x27multiselect\x27,
                \x27list\x27      => \$listOptions,
                \x27operators\x27 => [
                    \x27in\x27       => \x27mautic.core.operator.in\x27,
                    \x27notIn\x27    => \x27mautic.core.operator.notin\x27,
                    \x27empty\x27    => \x27mautic.core.operator.isempty\x27,
                    \x27notEmpty\x27 => \x27mautic.core.operator.isnotempty\x27,
                ],
            ],
        ];
    }

    /**
     * Processes and formats the DNC status display for each entry in the data array.
     *
     * @param array<int, array<string, mixed>> \$data an array of data rows, each containing a \x27dnc_preferences\x27 key
     *
     * @return array<int, array<string, mixed>> the modified data array with formatted \x27dnc_preferences\x27 entries
     */
    public function processDncStatusDisplay(array \$data): array
    {
        if (empty(\$data) || !array_key_exists(\x27dnc_preferences\x27, \$data[0])) {
            return \$data;
        }

        foreach (\$data as &\$row) {
            if (!empty(\$row[\x27dnc_preferences\x27])) {
                \$dncEntries = explode(\x27,\x27, \$row[\x27dnc_preferences\x27]);
                \$dncText    = array_map(function (\$entry) {
                    [\$reason, \$channel] = explode(\x27:\x27, \$entry);

                    return \$this->dncFormatterHelper->printReasonWithChannel((int) \$reason, \$channel);
                }, \$dncEntries);

                \$row[\x27dnc_preferences\x27] = implode(\x27, \x27, \$dncText);
            }
        }

        return \$data;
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
        return "@bundles/LeadBundle/Report/DncReportService.php";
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
        return new Source("", "@bundles/LeadBundle/Report/DncReportService.php", "/var/www/html/mautic/app/bundles/LeadBundle/Report/DncReportService.php");
    }
}
