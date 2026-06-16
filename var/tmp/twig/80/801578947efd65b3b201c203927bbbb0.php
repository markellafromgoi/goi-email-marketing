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

/* @bundles/ReportBundle/Config/config.php */
class __TwigTemplate_b5d8a46ea12cffeb94dcae6405a6cd11 extends Template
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

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_report_index\x27 => [
                \x27path\x27       => \x27/reports/{page}\x27,
                \x27controller\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27,
            ],
            \x27mautic_report_export\x27 => [
                \x27path\x27       => \x27/reports/view/{objectId}/export/{format}\x27,
                \x27controller\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::exportAction\x27,
                \x27defaults\x27   => [
                    \x27format\x27 => \x27csv\x27,
                ],
            ],
            \x27mautic_report_download\x27 => [
                \x27path\x27       => \x27/reports/download/{reportId}/{format}\x27,
                \x27controller\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::downloadAction\x27,
                \x27defaults\x27   => [
                    \x27format\x27 => \x27csv\x27,
                ],
            ],
            \x27mautic_report_view\x27 => [
                \x27path\x27       => \x27/reports/view/{objectId}/{reportPage}\x27,
                \x27controller\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::viewAction\x27,
                \x27defaults\x27   => [
                    \x27reportPage\x27 => 1,
                ],
                \x27requirements\x27 => [
                    \x27reportPage\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_report_schedule_preview\x27 => [
                \x27path\x27       => \x27/reports/schedule/preview/{isScheduled}/{scheduleUnit}/{scheduleDay}/{scheduleMonthFrequency}\x27,
                \x27controller\x27 => \x27Mautic\\ReportBundle\\Controller\\ScheduleController::indexAction\x27,
                \x27defaults\x27   => [
                    \x27isScheduled\x27            => 0,
                    \x27scheduleUnit\x27           => \x27\x27,
                    \x27scheduleDay\x27            => \x27\x27,
                    \x27scheduleMonthFrequency\x27 => \x27\x27,
                ],
            ],
            \x27mautic_report_schedule\x27 => [
                \x27path\x27       => \x27/reports/schedule/{reportId}/now\x27,
                \x27controller\x27 => \x27Mautic\\ReportBundle\\Controller\\ScheduleController::nowAction\x27,
            ],
            \x27mautic_report_action\x27 => [
                \x27path\x27       => \x27/reports/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::executeAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_reportsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27reports\x27,
                \x27path\x27            => \x27/reports\x27,
                \x27controller\x27      => Mautic\\ReportBundle\\Controller\\Api\\ReportApiController::class,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27mautic.report.reports\x27 => [
                \x27route\x27     => \x27mautic_report_index\x27,
                \x27iconClass\x27 => \x27ri-file-chart-2-fill\x27,
                \x27access\x27    => [
                    \x27report:reports:viewown\x27,
                    \x27report:reports:viewother\x27,
                ],
                \x27priority\x27 => 20,
            ],
        ],
    ],

    \x27services\x27 => [
        \x27helpers\x27 => [
            \x27mautic.report.helper.report\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Helper\\ReportHelper::class,
                \x27alias\x27     => \x27report\x27,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
        ],
        \x27validator\x27 => [
            \x27mautic.report.validator.schedule_is_valid_validator\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Validator\\ScheduleIsValidValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.report.model.scheduler_builder\x27,
                ],
                \x27tag\x27 => \x27validator.constraint_validator\x27,
            ],
        ],
        \x27other\x27 => [
            \x27mautic.report.model.scheduler_builder\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Builder\\SchedulerBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.report.model.scheduler_template_factory\x27,
                ],
            ],
            \x27mautic.report.model.scheduler_template_factory\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Factory\\SchedulerTemplateFactory::class,
                \x27arguments\x27 => [],
            ],
            \x27mautic.report.model.scheduler_date_builder\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Date\\DateBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.report.model.scheduler_builder\x27,
                ],
            ],
            \x27mautic.report.model.scheduler_planner\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Model\\SchedulerPlanner::class,
                \x27arguments\x27 => [
                    \x27mautic.report.model.scheduler_date_builder\x27,
                    \x27doctrine.orm.default_entity_manager\x27,
                ],
            ],
            \x27mautic.report.model.send_schedule\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Model\\SendSchedule::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.mailer\x27,
                    \x27mautic.report.model.message_schedule\x27,
                    \x27mautic.report.model.file_handler\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.report.model.file_handler\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Model\\FileHandler::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.file_path_resolver\x27,
                    \x27mautic.helper.file_properties\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.report.model.message_schedule\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Scheduler\\Model\\MessageSchedule::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27router\x27,
                ],
            ],
            \x27mautic.report.model.report_data_adapter\x27 => [
                \x27class\x27     => Mautic\\ReportBundle\\Adapter\\ReportDataAdapter::class,
                \x27arguments\x27 => [
                    \x27mautic.report.model.report\x27,
                ],
            ],
        ],
    ],

    \x27parameters\x27 => [
        \x27report_temp_dir\x27                     => \x27%mautic.application_dir%/media/files/temp\x27,
        \x27report_export_batch_size\x27            => 1000,
        \x27report_export_max_filesize_in_bytes\x27 => 5_000_000,
        \x27csv_always_enclose\x27                  => false,
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ReportBundle/Config/config.php";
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
        return new Source("", "@bundles/ReportBundle/Config/config.php", "/var/www/html/mautic/app/bundles/ReportBundle/Config/config.php");
    }
}
