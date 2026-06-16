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

/* @bundles/ReportBundle/Event/ReportBuilderEvent.php */
class __TwigTemplate_356ce857fd70d4fb37625c4f9863560f extends Template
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

namespace Mautic\\ReportBundle\\Event;

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\ReportBundle\\Builder\\MauticReportBuilder;
use Mautic\\ReportBundle\\Helper\\ReportHelper;
use Mautic\\ReportBundle\\Model\\ReportModel;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class ReportBuilderEvent extends AbstractReportEvent
{
    /**
     * Container with registered tables and columns.
     */
    private array \$tableArray = [];

    /**
     * @var string[]
     */
    private array \$supportedGraphs = [
        \x27table\x27,
        \x27bar\x27,
        \x27pie\x27,
        \x27line\x27,
    ];

    /**
     * @var mixed[]
     */
    private array \$graphArray = [];

    /**
     * @param mixed[]|Paginator|array \$leadFields list of published array of lead fields
     */
    public function __construct(
        private TranslatorInterface \$translator,
        private ChannelListHelper \$channelListHelper,
        string \$context,
        private array|Paginator \$leadFields,
        private ReportHelper \$reportHelper,
        private ?string \$reportSource = null,
    ) {
        \$this->context = \$context;
    }

    /**
     * Add a table with the specified columns to the lookup.
     *
     * The data should be an associative array with the following data:
     * \x27display_name\x27 => The translation key to display in the select list
     * \x27columns\x27      => An array containing the table\x27s columns
     *
     * @param string \$context Context for data
     * @param array  \$data    Data array for the table
     *
     * @return ReportBuilderEvent
     */
    public function addTable(\$context, array \$data, \$group = null)
    {
        \$data[\x27group\x27] = (null == \$group) ? \$context : \$group;

        foreach (\$data[\x27columns\x27] as \$column => &\$d) {
            \$d[\x27label\x27] = null !== \$d[\x27label\x27] ? \$this->translator->trans(\$d[\x27label\x27]) : \x27\x27;
            if (!isset(\$d[\x27alias\x27])) {
                \$d[\x27alias\x27] = substr(
                    \$column,
                    false !== (\$pos = strpos(\$column, \x27.\x27)) ? \$pos + 1 : 0
                );
            }
        }

        uasort(\$data[\x27columns\x27], fn (\$a, \$b) => strnatcmp((string) \$a[\x27label\x27], (string) \$b[\x27label\x27]));

        if (isset(\$data[\x27filters\x27])) {
            foreach (\$data[\x27filters\x27] as \$column => &\$d) {
                \$d[\x27label\x27] = \$this->translator->trans(\$d[\x27label\x27]);
                if (!isset(\$d[\x27alias\x27])) {
                    \$d[\x27alias\x27] = substr(
                        \$column,
                        false !== (\$pos = strpos(\$column, \x27.\x27)) ? \$pos + 1 : 0
                    );
                }
            }

            uasort(\$data[\x27filters\x27], fn (\$a, \$b) => strnatcmp((string) \$a[\x27label\x27], (string) \$b[\x27label\x27]));
        }

        \$this->tableArray[\$context] = \$data;

        if (\$this->context == \$context) {
            \$this->stopPropagation();
        }

        return \$this;
    }

    /**
     * Fetch the tables in the lookup array.
     *
     * @return array
     */
    public function getTables()
    {
        return \$this->tableArray;
    }

    /**
     * Fetch the source of the report.
     */
    public function getReportSource(): ?string
    {
        return \$this->reportSource;
    }

    /**
     * Returns standard form fields such as id, name, publish_up, etc.
     *
     * @param string \$prefix
     *
     * @return array<string,array<string,string>>
     */
    public function getStandardColumns(\$prefix, \$removeColumns = [], \$idLink = null): array
    {
        return \$this->reportHelper->getStandardColumns(\$prefix, \$removeColumns, (string) \$idLink);
    }

    /**
     * Returns lead columns.
     */
    public function getLeadColumns(\$prefix = \x27l.\x27): array
    {
        \$fields = [];

        foreach (\$this->leadFields as \$fieldArray) {
            \$fields[\$prefix.\$fieldArray[\x27alias\x27]] = [
                \x27label\x27 => \$this->translator->trans(\x27mautic.report.field.lead.label\x27, [\x27%field%\x27 => \$fieldArray[\x27label\x27]]),
                \x27type\x27  => \$this->reportHelper->getReportBuilderFieldType(\$fieldArray[\x27type\x27]),
                \x27alias\x27 => \$fieldArray[\x27alias\x27],
            ];
        }
        \$fields[\$prefix.\x27id\x27] = [
            \x27label\x27 => \x27mautic.report.field.lead.id\x27,
            \x27type\x27  => \x27int\x27,
            \x27link\x27  => \x27mautic_contact_action\x27,
            \x27alias\x27 => \x27contactId\x27,
        ];

        return \$fields;
    }

    /**
     * Get IP Address column.
     *
     * @param string \$prefix
     */
    public function getIpColumn(\$prefix = \x27i.\x27): array
    {
        return [
            \$prefix.\x27ip_address\x27 => [
                \x27label\x27 => \x27mautic.core.ipaddress\x27,
                \x27type\x27  => \x27string\x27,
            ],
        ];
    }

    /**
     * Add category columns.
     *
     * @param string \$prefix
     */
    public function getCategoryColumns(\$prefix = \x27c.\x27): array
    {
        return [
            \$prefix.\x27id\x27 => [
                \x27label\x27 => \x27mautic.report.field.category_id\x27,
                \x27type\x27  => \x27int\x27,
                \x27alias\x27 => \x27category_id\x27,
            ],
            \$prefix.\x27title\x27 => [
                \x27label\x27 => \x27mautic.report.field.category_name\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \x27category_title\x27,
            ],
        ];
    }

    /**
     * Add campaign columns joined by the campaign lead event log table.
     */
    public function getCampaignByChannelColumns(): array
    {
        return [
            \x27clel.campaign_id\x27 => [
                \x27label\x27 => \x27mautic.campaign.campaign.id\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27cmp.name\x27 => [
                \x27label\x27 => \x27mautic.campaign.campaign\x27,
                \x27type\x27  => \x27string\x27,
            ],
        ];
    }

    /**
     * @return array<MauticReportBuilder::*, mixed[]>
     */
    public function getChannelColumns(): array
    {
        \$channelColumns = [
            MauticReportBuilder::CHANNEL_COLUMN_CATEGORY_ID => [
                \x27label\x27       => \x27mautic.report.campaign.channel.category_id\x27,
                \x27type\x27        => \x27int\x27,
                \x27alias\x27       => \x27channel_category_id\x27,
                \x27channelData\x27 => [],
            ],
            MauticReportBuilder::CHANNEL_COLUMN_CREATED_BY => [
                \x27label\x27       => \x27mautic.report.campaign.channel.created_by\x27,
                \x27type\x27        => \x27int\x27,
                \x27alias\x27       => \x27channel_created_by\x27,
                \x27channelData\x27 => [],
            ],
            MauticReportBuilder::CHANNEL_COLUMN_CREATED_BY_USER => [
                \x27label\x27       => \x27mautic.report.campaign.channel.created_by_user\x27,
                \x27type\x27        => \x27string\x27,
                \x27alias\x27       => \x27channel_created_by_user\x27,
                \x27channelData\x27 => [],
            ],
            MauticReportBuilder::CHANNEL_COLUMN_DATE_ADDED => [
                \x27label\x27       => \x27mautic.report.campaign.channel.date_added\x27,
                \x27type\x27        => \x27datetime\x27,
                \x27alias\x27       => \x27channel_date_added\x27,
                \x27channelData\x27 => [],
            ],
            MauticReportBuilder::CHANNEL_COLUMN_DESCRIPTION => [
                \x27label\x27       => \x27mautic.report.campaign.channel.description\x27,
                \x27type\x27        => \x27string\x27,
                \x27alias\x27       => \x27channel_description\x27,
                \x27channelData\x27 => [],
            ],
            MauticReportBuilder::CHANNEL_COLUMN_NAME => [
                \x27label\x27       => \x27mautic.report.campaign.channel.name\x27,
                \x27type\x27        => \x27string\x27,
                \x27alias\x27       => \x27channel_name\x27,
                \x27channelData\x27 => [],
            ],
        ];

        foreach (\$this->channelListHelper->getChannels() as \$channel => \$details) {
            if (!array_key_exists(ReportModel::CHANNEL_FEATURE, \$details)) {
                continue;
            }

            \$reportDetails = \$details[ReportModel::CHANNEL_FEATURE];

            \$hasFields = array_key_exists(\x27fields\x27, \$reportDetails) && is_array(\$reportDetails[\x27fields\x27]);

            foreach (\$channelColumns as \$column => \$definition) {
                \$channelColumnName = \$hasFields && array_key_exists(\$column, \$reportDetails[\x27fields\x27])
                    ? \$reportDetails[\x27fields\x27][\$column]
                    : str_replace(\x27channel.\x27, \$channel.\x27.\x27, \$column);

                \$channelColumns[\$column][\x27channelData\x27][\$channel] = [
                    \x27prefix\x27 => \$channel,
                    \x27column\x27 => \$channelColumnName,
                ];
            }
        }

        return \$channelColumns;
    }

    /**
     * @param array \$options
     *
     * @return \$this
     */
    public function addGraph(\$context, \$type, \$graphId, \$options = [])
    {
        if (in_array(\$type, \$this->supportedGraphs)) {
            \$this->graphArray[\$context][\$graphId] = [
                \x27options\x27 => \$options,
                \x27type\x27    => \$type,
            ];
        }

        return \$this;
    }

    /**
     * Get graphs.
     *
     * @return array
     */
    public function getGraphs()
    {
        return \$this->graphArray;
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
        return "@bundles/ReportBundle/Event/ReportBuilderEvent.php";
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
        return new Source("", "@bundles/ReportBundle/Event/ReportBuilderEvent.php", "/var/www/html/mautic/app/bundles/ReportBundle/Event/ReportBuilderEvent.php");
    }
}
