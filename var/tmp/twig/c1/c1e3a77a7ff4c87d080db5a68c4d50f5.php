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

/* @bundles/FormBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_594464b90907a40753ffecf493143a19 extends Template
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

namespace Mautic\\FormBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Entity\\SubmissionRepository;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\LeadBundle\\Model\\CompanyReportData;
use Mautic\\LeadBundle\\Report\\DncReportService;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\Event\\ReportGraphEvent;
use Mautic\\ReportBundle\\Helper\\ReportHelper;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_FORMS           = \x27forms\x27;

    public const CONTEXT_FORM_SUBMISSION = \x27form.submissions\x27;

    public const CONTEXT_FORM_RESULT     = \x27form.results\x27;

    public function __construct(
        private CompanyReportData \$companyReportData,
        private SubmissionRepository \$submissionRepository,
        private FormModel \$formModel,
        private ReportHelper \$reportHelper,
        private CoreParametersHelper \$coreParametersHelper,
        private TranslatorInterface \$translator,
        private DncReportService \$dncReportService,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ReportEvents::REPORT_ON_BUILD          => [\x27onReportBuilder\x27, 0],
            ReportEvents::REPORT_ON_GENERATE       => [\x27onReportGenerate\x27, 0],
            ReportEvents::REPORT_ON_GRAPH_GENERATE => [\x27onReportGraphGenerate\x27, 0],
            ReportEvents::REPORT_ON_DISPLAY        => [\x27onReportDisplay\x27, 0],
        ];
    }

    /**
     * Add available tables and columns to the report builder lookup.
     */
    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$event->checkContext([self::CONTEXT_FORMS, self::CONTEXT_FORM_SUBMISSION, self::CONTEXT_FORM_RESULT])) {
            return;
        }

        // Forms
        \$prefix  = \x27f.\x27;
        \$columns = [
            \$prefix.\x27alias\x27 => [
                \x27label\x27 => \x27mautic.core.alias\x27,
                \x27type\x27  => \x27string\x27,
            ],
        ];
        \$columns = array_merge(
            \$columns,
            \$event->getStandardColumns(\$prefix, [], \x27mautic_form_action\x27),
            \$event->getCategoryColumns()
        );
        \$data = [
            \x27display_name\x27 => \x27mautic.form.forms\x27,
            \x27columns\x27      => \$columns,
        ];
        \$event->addTable(self::CONTEXT_FORMS, \$data);

        if (\$event->checkContext(self::CONTEXT_FORM_SUBMISSION)) {
            // Form submissions
            \$submissionPrefix  = \x27fs.\x27;
            \$pagePrefix        = \x27p.\x27;
            \$submissionColumns = [
                \$submissionPrefix.\x27date_submitted\x27 => [
                    \x27label\x27          => \x27mautic.form.report.submit.date_submitted\x27,
                    \x27type\x27           => \x27datetime\x27,
                    \x27groupByFormula\x27 => \x27DATE(\x27.\$submissionPrefix.\x27date_submitted)\x27,
                ],
                \$submissionPrefix.\x27referer\x27 => [
                    \x27label\x27 => \x27mautic.core.referer\x27,
                    \x27type\x27  => \x27string\x27,
                ],
                \$pagePrefix.\x27id\x27 => [
                    \x27label\x27 => \x27mautic.form.report.page_id\x27,
                    \x27type\x27  => \x27int\x27,
                    \x27link\x27  => \x27mautic_page_action\x27,
                ],
                \$pagePrefix.\x27title\x27 => [
                    \x27label\x27 => \x27mautic.form.report.page_name\x27,
                    \x27type\x27  => \x27string\x27,
                ],
            ];

            \$companyColumns = \$this->companyReportData->getCompanyData();

            \$commonColumnsAndFilters = array_merge(
                \$submissionColumns,
                \$columns,
                \$event->getCampaignByChannelColumns(),
                \$event->getLeadColumns(),
                \$event->getIpColumn(),
                \$companyColumns
            );
            \$formSubmissionColumns = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncColumns());
            \$formSubmissionFilters = array_merge(\$commonColumnsAndFilters, \$this->dncReportService->getDncFilters());

            \$data = [
                \x27display_name\x27 => \x27mautic.form.report.submission.table\x27,
                \x27columns\x27      => \$formSubmissionColumns,
                \x27filters\x27      => \$formSubmissionFilters,
            ];
            \$event->addTable(self::CONTEXT_FORM_SUBMISSION, \$data, self::CONTEXT_FORMS);

            // Register graphs
            \$context = self::CONTEXT_FORM_SUBMISSION;
            \$event->addGraph(\$context, \x27line\x27, \x27mautic.form.graph.line.submissions\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.form.table.top.referrers\x27);
            \$event->addGraph(\$context, \x27table\x27, \x27mautic.form.table.most.submitted\x27);
        }

        if (\$event->checkContext(self::CONTEXT_FORM_RESULT)) {
            \$formRepository = \$this->formModel->getRepository();
            // select only the table for an existing report, if the setting is disabled
            if (false === \$this->coreParametersHelper->get(\x27form_results_data_sources\x27)) {
                \$reportSource = empty(\$event->getContext()) ? (\$event->getReportSource() ?? \x27\x27) : \$event->getContext();

                \$id   = \$formRepository->getFormTableIdViaResults(\$reportSource);
                \$args = [
                    \x27filter\x27 => [
                        \x27force\x27 => [
                            [
                                \x27column\x27 => \x27f.id\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => \$id,
                            ],
                        ],
                    ],
                ];
            }

            \$forms = \$formRepository->getEntities(\$args ?? []);
            foreach (\$forms as \$form) {
                \$formEntity         = \$form[0];

                \$formResultsColumns = \$this->getFormResultsColumns(\$formEntity);
                \$mappedFieldValues  = \$formEntity->getMappedFieldValues();
                \$columnsMapped      = [];
                foreach (\$mappedFieldValues as \$item) {
                    \$columns        = \$this->reportHelper->getMappedObjectColumns(\$item[\x27mappedObject\x27], \$item);
                    \$columnsMapped  = array_merge(\$columnsMapped, \$columns);
                }

                \$formResultsColumns = array_merge(\$formResultsColumns, \$columnsMapped);
                \$data               = [
                    \x27display_name\x27 => \$formEntity->getId().\x27 \x27.\$formEntity->getName(),
                    \x27columns\x27      => \$formResultsColumns,
                ];

                \$resultsTableName   = \$formRepository->getResultsTableName(\$formEntity->getId(), \$formEntity->getAlias());
                \$event->addTable(self::CONTEXT_FORM_RESULT.\x27.\x27.\$resultsTableName, \$data, self::CONTEXT_FORM_RESULT);
            }
        }
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$event->checkContext([self::CONTEXT_FORMS, self::CONTEXT_FORM_SUBMISSION, self::CONTEXT_FORM_RESULT])) {
            return;
        }

        \$context = \$event->getContext();
        \$qb      = \$event->getQueryBuilder();

        switch (\$context) {
            case self::CONTEXT_FORMS:
                \$qb->from(MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27f\x27);
                \$event->addCategoryLeftJoin(\$qb, \x27f\x27);
                break;
            case self::CONTEXT_FORM_SUBMISSION:
                \$event->applyDateFilters(\$qb, \x27date_submitted\x27, \x27fs\x27);

                \$qb->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27fs\x27)
                    ->leftJoin(\x27fs\x27, MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27f\x27, \x27f.id = fs.form_id\x27)
                    ->leftJoin(\x27fs\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27p.id = fs.page_id\x27);
                \$event->addCategoryLeftJoin(\$qb, \x27f\x27);
                \$event->addLeadLeftJoin(\$qb, \x27fs\x27);
                \$event->addIpAddressLeftJoin(\$qb, \x27fs\x27);
                \$event->addCampaignByChannelJoin(\$qb, \x27f\x27, \x27form\x27);

                if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
                    \$event->addCompanyLeftJoin(\$qb);
                }

                break;
            case self::CONTEXT_FORM_RESULT.str_replace(self::CONTEXT_FORM_RESULT, \x27\x27, \$context):
                \$resultsTableName = str_replace(self::CONTEXT_FORM_RESULT.\x27.\x27, \x27\x27, \$context);

                \$qb->from(MAUTIC_TABLE_PREFIX.\$resultsTableName, \x27fr\x27)
                    ->leftJoin(\x27fr\x27, MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27fs\x27, \x27fs.id = fr.submission_id\x27);
                \$event->addLeadLeftJoin(\$qb, \x27fs\x27);
                if (\$this->companyReportData->eventHasCompanyColumns(\$event)) {
                    \$event->addCompanyLeftJoin(\$qb);
                }

                break;
        }

        \$event->setQueryBuilder(\$qb);
    }

    /**
     * Initialize the QueryBuilder object to generate reports from.
     */
    public function onReportGraphGenerate(ReportGraphEvent \$event): void
    {
        // Context check, we only want to fire for Lead reports
        if (!\$event->checkContext(self::CONTEXT_FORM_SUBMISSION)) {
            return;
        }

        \$graphs = \$event->getRequestedGraphs();
        \$qb     = \$event->getQueryBuilder();

        foreach (\$graphs as \$g) {
            \$options      = \$event->getOptions(\$g);
            \$queryBuilder = clone \$qb;
            \$chartQuery   = clone \$options[\x27chartQuery\x27];
            \$chartQuery->applyDateFilters(\$queryBuilder, \x27date_submitted\x27, \x27fs\x27);

            switch (\$g) {
                case \x27mautic.form.graph.line.submissions\x27:
                    \$chart = new LineChart(null, \$options[\x27dateFrom\x27], \$options[\x27dateTo\x27]);
                    \$chartQuery->modifyTimeDataQuery(\$queryBuilder, \x27date_submitted\x27, \x27fs\x27);
                    \$hits = \$chartQuery->loadAndBuildTimeData(\$queryBuilder);
                    \$chart->setDataset(\$options[\x27translator\x27]->trans(\$g), \$hits);
                    \$data         = \$chart->render();
                    \$data[\x27name\x27] = \$g;

                    \$event->setGraph(\$g, \$data);
                    break;

                case \x27mautic.form.table.top.referrers\x27:
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->submissionRepository->getTopReferrers(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-login-box-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_form_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;

                case \x27mautic.form.table.most.submitted\x27:
                    \$limit                  = 10;
                    \$offset                 = 0;
                    \$items                  = \$this->submissionRepository->getMostSubmitted(\$queryBuilder, \$limit, \$offset);
                    \$graphData              = [];
                    \$graphData[\x27data\x27]      = \$items;
                    \$graphData[\x27name\x27]      = \$g;
                    \$graphData[\x27iconClass\x27] = \x27ri-check-line\x27;
                    \$graphData[\x27link\x27]      = \x27mautic_form_action\x27;
                    \$event->setGraph(\$g, \$graphData);
                    break;
            }
            unset(\$queryBuilder);
        }
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        \$data = \$event->getData();

        if (\$event->checkContext([self::CONTEXT_FORM_SUBMISSION])) {
            \$data = \$this->dncReportService->processDncStatusDisplay(\$data);
        }

        \$event->setData(\$data);
    }

    /**
     * Get form fields and create the list of the form results table columns.
     *
     * @return array<string, array<string, string>>
     */
    private function getFormResultsColumns(Form \$form): array
    {
        \$prefix         = \x27fr.\x27;
        \$fields         = \$form->getFields();
        \$viewOnlyFields = \$this->formModel->getCustomComponents()[\x27viewOnlyFields\x27];

        foreach (\$fields as \$field) {
            if (!in_array(\$field->getType(), \$viewOnlyFields)) {
                \$index                      = \$prefix.\$field->getAlias();
                \$formResultsColumns[\$index] = [
                    \x27label\x27 => \$this->translator->trans(\x27mautic.form.report.form_results.label\x27, [\x27%field%\x27 => \$field->getLabel()]),
                    \x27type\x27  => \x27number\x27 === \$field->getType() ? \x27int\x27 : \x27string\x27,
                    \x27alias\x27 => \$field->getAlias(),
                ];

                if (\x27file\x27 === \$field->getType()) {
                    \$formResultsColumns[\$index][\x27link\x27]           = \x27mautic_form_file_download_by_name\x27;
                    \$formResultsColumns[\$index][\x27linkParameters\x27] = [
                        \x27fieldId\x27  => \$field->getId(),
                        \x27fileName\x27 => \x27%alias%\x27,
                    ];
                }
            }
        }

        \$formResultsColumns[\$prefix.\x27submission_id\x27] = [
            \x27label\x27 => \$this->translator->trans(\x27mautic.form.report.form_results.label\x27, [\x27%field%\x27 => \$this->translator->trans(\x27mautic.form.report.submission.id\x27)]),
            \x27type\x27  => \x27int\x27,
            \x27alias\x27 => \x27submissionId\x27,
        ];
        \$formResultsColumns[\$prefix.\x27form_id\x27]       = [
            \x27label\x27 => \$this->translator->trans(\x27mautic.form.report.form_results.label\x27, [\x27%field%\x27 => \$this->translator->trans(\x27mautic.form.report.form_id\x27)]),
            \x27type\x27  => \x27int\x27,
            \x27link\x27  => \x27mautic_form_action\x27,
            \x27alias\x27 => \x27formResultId\x27,
        ];

        return \$formResultsColumns;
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
        return "@bundles/FormBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/ReportSubscriber.php");
    }
}
