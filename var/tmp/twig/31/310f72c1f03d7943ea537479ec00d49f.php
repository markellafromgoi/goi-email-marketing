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

/* @bundles/LeadBundle/Config/services.php */
class __TwigTemplate_67db85401b7fb50f1a793525918023c8 extends Template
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

use Mautic\\CoreBundle\\DependencyInjection\\MauticCoreExtension;
use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
        \x27Deduplicate/Exception\x27,
        \x27Field/DTO\x27,
        \x27Field/Event\x27,
        \x27Segment/ContactSegmentFilter.php\x27,
        \x27Segment/ContactSegmentFilterCrate.php\x27,
        \x27Segment/Decorator\x27,
        \x27Segment/DoNotContact\x27,
        \x27Segment/IntegrationCampaign\x27,
        \x27Segment/Query\x27,
        \x27Segment/Stat\x27,
    ];

    \$services->load(\x27Mautic\\\\LeadBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\LeadBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);
    \$services->alias(\x27mautic.lead.model.lead\x27, Mautic\\LeadBundle\\Model\\LeadModel::class);
    \$services->get(Mautic\\LeadBundle\\Entity\\CompanyRepository::class)
        ->call(\x27setUniqueIdentifiersOperator\x27, [\x27%mautic.company_unique_identifiers_operator%\x27]);
    \$services->get(Mautic\\LeadBundle\\Entity\\LeadRepository::class)
        ->call(\x27setUniqueIdentifiersOperator\x27, [\x27%mautic.contact_unique_identifiers_operator%\x27])
        ->call(\x27setListLeadRepository\x27, [\\Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\service(\x27mautic.lead.repository.list_lead\x27)])
        ->call(\x27setLeadFieldRepository\x27, [\\Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\service(\x27mautic.lead.repository.field\x27)]);

    \$services->alias(\x27mautic.lead.model.field\x27, Mautic\\LeadBundle\\Model\\FieldModel::class);
    \$services->alias(\x27mautic.lead.model.list\x27, Mautic\\LeadBundle\\Model\\ListModel::class);
    \$services->alias(\x27mautic.lead.model.note\x27, Mautic\\LeadBundle\\Model\\NoteModel::class);
    \$services->alias(\x27mautic.lead.model.device\x27, Mautic\\LeadBundle\\Model\\DeviceModel::class);
    \$services->alias(\x27mautic.lead.model.company\x27, Mautic\\LeadBundle\\Model\\CompanyModel::class);
    \$services->alias(\x27mautic.lead.model.import\x27, Mautic\\LeadBundle\\Model\\ImportModel::class);
    \$services->alias(\x27mautic.lead.model.tag\x27, Mautic\\LeadBundle\\Model\\TagModel::class);
    \$services->alias(\x27mautic.lead.model.company_report_data\x27, Mautic\\LeadBundle\\Model\\CompanyReportData::class);
    \$services->alias(\x27mautic.lead.model.dnc\x27, Mautic\\LeadBundle\\Model\\DoNotContact::class);
    \$services->alias(\x27mautic.lead.model.segment.action\x27, Mautic\\LeadBundle\\Model\\SegmentActionModel::class);
    \$services->alias(\x27mautic.lead.model.ipaddress\x27, Mautic\\LeadBundle\\Model\\IpAddressModel::class);
    \$services->alias(\x27mautic.lead.model.export_scheduler\x27, Mautic\\LeadBundle\\Model\\ContactExportSchedulerModel::class);
    \$services->alias(\x27mautic.lead.repository.company\x27, Mautic\\LeadBundle\\Entity\\CompanyRepository::class);
    \$services->alias(\x27mautic.lead.repository.company_lead\x27, Mautic\\LeadBundle\\Entity\\CompanyLeadRepository::class);
    \$services->alias(\x27mautic.lead.repository.stages_lead_log\x27, Mautic\\LeadBundle\\Entity\\StagesChangeLogRepository::class);
    \$services->alias(\x27mautic.lead.repository.dnc\x27, Mautic\\LeadBundle\\Entity\\DoNotContactRepository::class);
    \$services->alias(\x27mautic.lead.repository.lead\x27, Mautic\\LeadBundle\\Entity\\LeadRepository::class);
    \$services->alias(\x27mautic.lead.repository.list_lead\x27, Mautic\\LeadBundle\\Entity\\ListLeadRepository::class);
    \$services->alias(\x27mautic.lead.repository.frequency_rule\x27, Mautic\\LeadBundle\\Entity\\FrequencyRuleRepository::class);
    \$services->alias(\x27mautic.lead.repository.lead_event_log\x27, Mautic\\LeadBundle\\Entity\\LeadEventLogRepository::class);
    \$services->alias(\x27mautic.lead.repository.lead_device\x27, Mautic\\LeadBundle\\Entity\\LeadDeviceRepository::class);
    \$services->alias(\x27mautic.lead.repository.lead_list\x27, Mautic\\LeadBundle\\Entity\\LeadListRepository::class);
    \$services->alias(\x27mautic.lead.repository.points_change_log\x27, Mautic\\LeadBundle\\Entity\\PointsChangeLogRepository::class);
    \$services->alias(\x27mautic.lead.repository.merged_records\x27, Mautic\\LeadBundle\\Entity\\MergeRecordRepository::class);
    \$services->alias(\x27mautic.lead.repository.field\x27, Mautic\\LeadBundle\\Entity\\LeadFieldRepository::class);
    \$services->alias(\x27mautic.company.deduper\x27, Mautic\\LeadBundle\\Deduplicate\\CompanyDeduper::class);
    \$services->alias(\x27mautic.lead.helper.contact_request_helper\x27, Mautic\\LeadBundle\\Helper\\ContactRequestHelper::class);
    \$services->alias(\x27mautic.lead.helper.dnc_formatter_helper\x27, Mautic\\LeadBundle\\Helper\\DncFormatterHelper::class);
    \$services->alias(\x27mautic.tracker.contact\x27, Mautic\\LeadBundle\\Tracker\\ContactTracker::class);
    \$services->alias(\x27mautic.lead.field.settings.background_service\x27, Mautic\\LeadBundle\\Field\\BackgroundService::class);
    \$services->alias(\x27mautic.lead.report.dnc_report_service\x27, Mautic\\LeadBundle\\Report\\DncReportService::class);
    \$services->alias(\x27mautic.helper.segment.count.cache\x27, Mautic\\LeadBundle\\Helper\\SegmentCountCacheHelper::class);
    \$services->get(Mautic\\LeadBundle\\Validator\\Constraints\\SegmentDateValidator::class)->tag(\x27validator.constraint_validator\x27);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/Config/services.php";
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
        return new Source("", "@bundles/LeadBundle/Config/services.php", "/var/www/html/mautic/app/bundles/LeadBundle/Config/services.php");
    }
}
