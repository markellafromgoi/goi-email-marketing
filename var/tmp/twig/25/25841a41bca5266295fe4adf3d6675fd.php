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

/* @bundles/ReportBundle/Form/Type/ReportType.php */
class __TwigTemplate_52204ddbc565c479fa7b40de6b0796d6 extends Template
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

namespace Mautic\\ReportBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\ReportBundle\\Entity\\Report;
use Mautic\\ReportBundle\\Model\\ReportModel;
use Mautic\\ReportBundle\\Scheduler\\Enum\\SchedulerEnum;
use Mautic\\UserBundle\\Form\\Type\\UserListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Report>
 */
class ReportType extends AbstractType
{
    public function __construct(
        private ReportModel \$reportModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27report\x27, \$options));

        // Only add these fields if we\x27re in edit mode
        if (!(\$options[\x27attr\x27][\x27readonly\x27] ?? false)) {
            \$builder->add(
                \x27name\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.core.name\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                    \x27required\x27   => true,
                ]
            );

            \$builder->add(
                \x27description\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.core.description\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
                    \x27required\x27   => false,
                ]
            );

            \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
                \x27label\x27 => \x27mautic.core.form.available\x27,
            ]);

            \$data = \$options[\x27data\x27]->getSystem();
            \$builder->add(
                \x27system\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27      => \x27mautic.report.report.form.issystem\x27,
                    \x27data\x27       => \$data,
                    \x27attr\x27       => [
                        \x27tooltip\x27 => \x27mautic.report.report.form.issystem.tooltip\x27,
                    ],
                    \x27no_label\x27   => \x27mautic.lead.list.form.isglobal.no\x27,
                ]
            );

            \$builder->add(
                \x27createdBy\x27,
                UserListType::class,
                [
                    \x27label\x27      => \x27mautic.report.report.form.owner\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27required\x27 => false,
                    \x27multiple\x27 => false,
                ]
            );
            \$builder->add(
                \x27settings\x27,
                ReportSettingsType::class,
                [
                    \x27label\x27      => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.email.utm_tags.tooltip\x27,
                    ],
                    \x27data\x27     => \$options[\x27data\x27]->getSettings(),
                    \x27required\x27 => false,
                ]
            );

            // Quickly build the table source list for use in the selector
            \$tables = \$this->buildTableSourceList(\$options[\x27table_list\x27]);

            // Build a list of data sources
            \$builder->add(
                \x27source\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => \$tables,
                    \x27expanded\x27          => false,
                    \x27multiple\x27          => false,
                    \x27label\x27             => \x27mautic.report.report.form.source\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27placeholder\x27       => false,
                    \x27required\x27          => false,
                    \x27attr\x27              => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27tooltip\x27  => \x27mautic.report.report.form.source.help\x27,
                        \x27onchange\x27 => \x27Mautic.updateReportSourceData(this.value)\x27,
                    ],
                ]
            );

            \$formModifier = function (FormInterface \$form, \$source, \$currentColumns, \$currentGraphs, \$formData) use (\$tables): void {
                if (empty(\$source)) {
                    \$firstGroup           = array_key_first(\$tables);
                    \$firstKeyInFirstGroup = array_key_first(\$tables[\$firstGroup]);
                    \$source               = \$tables[\$firstGroup][\$firstKeyInFirstGroup];
                }

                \$columns           = \$this->reportModel->getColumnList(\$source);
                \$groupByColumns    = \$this->reportModel->getColumnList(\$source, true);
                \$filters           = \$this->reportModel->getFilterList(\$source);
                \$filterDefinitions = htmlspecialchars(json_encode(\$filters->definitions), ENT_QUOTES, \x27UTF-8\x27);
                \$operatorHtml      = htmlspecialchars(json_encode(\$filters->operatorHtml), ENT_QUOTES, \x27UTF-8\x27);

                if (is_array(\$currentColumns)) {
                    \$orderColumns = array_values(\$currentColumns);
                    \$order        = htmlspecialchars(json_encode(\$orderColumns), ENT_QUOTES, \x27UTF-8\x27);
                } else {
                    \$order = \x27[]\x27;
                }

                // Build the columns selector
                \$form->add(
                    \x27columns\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27           => array_flip(\$columns->choices),
                        \x27label\x27             => false,
                        \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                        \x27required\x27          => false,
                        \x27multiple\x27          => true,
                        \x27expanded\x27          => false,
                        \x27attr\x27              => [
                            \x27class\x27         => \x27form-control multiselect\x27,
                            \x27data-order\x27    => \$order,
                            \x27data-sortable\x27 => \x27true\x27,
                        ],
                    ]
                );

                // Build the columns selector
                \$form->add(
                    \x27groupBy\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27           => array_flip(\$groupByColumns->choices),
                        \x27label\x27             => false,
                        \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                        \x27required\x27          => false,
                        \x27multiple\x27          => true,
                        \x27expanded\x27          => false,
                        \x27attr\x27              => [
                            \x27class\x27         => \x27form-control multiselect\x27,
                            \x27data-sortable\x27 => \x27true\x27,
                            \x27onchange\x27      => \x27Mautic.checkSelectedGroupBy()\x27,
                        ],
                    ]
                );

                // Build the filter selector
                \$form->add(
                    \x27filters\x27,
                    ReportFiltersType::class,
                    [
                        \x27entry_type\x27    => FilterSelectorType::class,
                        \x27label\x27         => false,
                        \x27entry_options\x27 => [
                            \x27filterList\x27   => \$filters->choices,
                            \x27operatorList\x27 => \$filters->operatorChoices,
                            \x27required\x27     => false,
                        ],
                        \x27allow_add\x27    => true,
                        \x27allow_delete\x27 => true,
                        \x27prototype\x27    => true,
                        \x27required\x27     => false,
                        \x27attr\x27         => [
                            \x27data-filter-definitions\x27 => \$filterDefinitions,
                            \x27data-filter-operators\x27   => \$operatorHtml,
                        ],
                        \x27filters\x27 => \$filters->definitions,
                        \x27report\x27  => \$formData,
                    ]
                );

                // Build the filter selector
                \$form->add(
                    \x27aggregators\x27,
                    CollectionType::class,
                    [
                        \x27entry_type\x27    => AggregatorType::class,
                        \x27label\x27         => false,
                        \x27entry_options\x27 => [
                            \x27columnList\x27 => \$columns->choices,
                            \x27required\x27   => false,
                        ],
                        \x27allow_add\x27    => true,
                        \x27allow_delete\x27 => true,
                        \x27prototype\x27    => true,
                        \x27required\x27     => false,
                    ]
                );

                \$form->add(
                    \x27tableOrder\x27,
                    CollectionType::class,
                    [
                        \x27entry_type\x27    => TableOrderType::class,
                        \x27label\x27         => false,
                        \x27entry_options\x27 => [
                            \x27columnList\x27 => \$columns->choices,
                            \x27required\x27   => false,
                        ],
                        \x27allow_add\x27    => true,
                        \x27allow_delete\x27 => true,
                        \x27prototype\x27    => true,
                        \x27required\x27     => false,
                    ]
                );

                // Templates for values
                \$form->add(
                    \x27value_template_yesno\x27,
                    YesNoButtonGroupType::class,
                    [
                        \x27label\x27  => false,
                        \x27mapped\x27 => false,
                        \x27attr\x27   => [
                            \x27class\x27 => \x27filter-value\x27,
                        ],
                        \x27data\x27    => 1,
                        \x27choices\x27 => [
                            \x27mautic.core.form.no\x27      => 0,
                            \x27mautic.core.form.yes\x27     => 1,
                            \x27mautic.core.filter.clear\x27 => 2,
                        ],
                    ]
                );

                \$graphList = \$this->reportModel->getGraphList(\$source);
                if (is_array(\$currentGraphs)) {
                    \$orderColumns = array_values(\$currentGraphs);
                    \$order        = htmlspecialchars(json_encode(\$orderColumns), ENT_QUOTES, \x27UTF-8\x27);
                } else {
                    \$order = \x27[]\x27;
                }

                \$form->add(
                    \x27graphs\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27           => array_flip(\$graphList->choices),
                        \x27label\x27             => \x27mautic.report.report.form.graphs\x27,
                        \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                        \x27required\x27          => false,
                        \x27multiple\x27          => true,
                        \x27expanded\x27          => false,
                        \x27attr\x27              => [
                            \x27class\x27         => \x27form-control multiselect\x27,
                            \x27data-order\x27    => \$order,
                            \x27data-sortable\x27 => \x27true\x27,
                        ],
                    ]
                );
            };

            // Scheduler
            \$builder->add(
                \x27isScheduled\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27      => \x27mautic.report.schedule.isScheduled\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-report-schedule\x27 => \x27isScheduled\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27toAddress\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.report.schedule.toAddress.label\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27required\x27   => false,
                    \x27attr\x27       => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27preaddon\x27 => \x27ri-mail-line\x27,
                        \x27tooltip\x27  => \x27mautic.report.schedule.toAddress.tooltip\x27,
                    ],
                ]
            );

            \$builder->add(
                \x27scheduleUnit\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => SchedulerEnum::getUnitEnumForSelect(),
                    \x27expanded\x27          => false,
                    \x27multiple\x27          => false,
                    \x27label\x27             => \x27mautic.report.schedule.every\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27placeholder\x27       => false,
                    \x27required\x27          => false,
                    \x27attr\x27              => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-report-schedule\x27 => \x27scheduleUnit\x27,
                    ],
                ]
            );

            \$builder->add(
                \x27scheduleDay\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => SchedulerEnum::getDayEnumForSelect(),
                    \x27expanded\x27          => false,
                    \x27multiple\x27          => false,
                    \x27label\x27             => \x27mautic.report.schedule.day\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27placeholder\x27       => false,
                    \x27required\x27          => false,
                    \x27attr\x27              => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-report-schedule\x27 => \x27scheduleDay\x27,
                    ],
                ]
            );

            \$builder->add(
                \x27scheduleMonthFrequency\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => SchedulerEnum::getMonthFrequencyForSelect(),
                    \x27expanded\x27          => false,
                    \x27multiple\x27          => false,
                    \x27label\x27             => \x27mautic.report.schedule.month_frequency\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27placeholder\x27       => false,
                    \x27required\x27          => false,
                    \x27attr\x27              => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-report-schedule\x27 => \x27scheduleMonthFrequency\x27,
                    ],
                ]
            );

            \$builder->addEventListener(
                FormEvents::PRE_SET_DATA,
                function (FormEvent \$event) use (\$formModifier): void {
                    \$data = \$event->getData();
                    \$formModifier(\$event->getForm(), \$data->getSource(), \$data->getColumns(), \$data->getGraphs(), \$data);
                }
            );

            \$builder->addEventListener(
                FormEvents::PRE_SUBMIT,
                function (FormEvent \$event) use (\$formModifier): void {
                    \$data    = \$event->getData();
                    \$graphs  = \$data[\x27graphs\x27] ?? [];
                    \$columns = \$data[\x27columns\x27] ?? [];
                    \$source  = \$data[\x27source\x27] ?? null;
                    \$formModifier(\$event->getForm(), \$source, \$columns, \$graphs, \$data);
                }
            );

            \$builder->addEventListener(
                FormEvents::PRE_SUBMIT,
                function (FormEvent \$event): void {
                    \$data = \$event->getData();

                    if (SchedulerEnum::UNIT_NOW === \$data[\x27scheduleUnit\x27] || SchedulerEnum::UNIT_DAILY === \$data[\x27scheduleUnit\x27]) {
                        unset(\$data[\x27scheduleDay\x27], \$data[\x27scheduleMonthFrequency\x27]);
                    } elseif (SchedulerEnum::UNIT_WEEKLY === \$data[\x27scheduleUnit\x27]) {
                        unset(\$data[\x27scheduleMonthFrequency\x27]);
                    }

                    \$event->setData(\$data);
                }
            );

            \$builder->add(\x27buttons\x27, FormButtonsType::class);
        }

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => Report::class,
                \x27table_list\x27 => [],
            ]
        );
    }

    /**
     * Extracts the keys from the table_list option and builds an array of tables for the select list.
     *
     * @param array \$tables Array with the table list and columns
     */
    private function buildTableSourceList(\$tables): array
    {
        \$temp = array_keys(\$tables);

        // Create an array of tables, the key is the value stored in the database and the value is what the user sees
        \$list = [];

        foreach (\$temp as \$table) {
            \$list[\x27mautic.report.group.\x27.\$tables[\$table][\x27group\x27]][\$tables[\$table][\x27display_name\x27]] = \$table;
        }

        return \$list;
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
        return "@bundles/ReportBundle/Form/Type/ReportType.php";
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
        return new Source("", "@bundles/ReportBundle/Form/Type/ReportType.php", "/var/www/html/mautic/app/bundles/ReportBundle/Form/Type/ReportType.php");
    }
}
