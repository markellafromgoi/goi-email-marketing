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

/* @bundles/LeadBundle/Segment/Stat/SegmentDependencies.php */
class __TwigTemplate_175e601a2aa3b449e97c942288d00cff extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Stat;

use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\FormBundle\\Model\\ActionModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\PointBundle\\Model\\TriggerEventModel;
use Mautic\\ReportBundle\\Model\\ReportModel;

class SegmentDependencies
{
    public function __construct(
        private EmailModel \$emailModel,
        private CampaignModel \$campaignModel,
        private ActionModel \$actionModel,
        private ListModel \$listModel,
        private TriggerEventModel \$triggerEventModel,
        private ReportModel \$reportModel,
    ) {
    }

    public function getChannelsIds(\$segmentId): array
    {
        \$usage   = [];
        \$usage[] = [
            \x27label\x27 => \x27mautic.email.emails\x27,
            \x27route\x27 => \x27mautic_email_index\x27,
            \x27ids\x27   => \$this->emailModel->getEmailsIdsWithDependenciesOnSegment(\$segmentId),
        ];

        \$usage[] = [
            \x27label\x27 => \x27mautic.campaign.campaigns\x27,
            \x27route\x27 => \x27mautic_campaign_index\x27,
            \x27ids\x27   => \$this->campaignModel->getCampaignIdsWithDependenciesOnSegment(\$segmentId),
        ];

        \$usage[] = [
            \x27label\x27 => \x27mautic.lead.lead.lists\x27,
            \x27route\x27 => \x27mautic_segment_index\x27,
            \x27ids\x27   => \$this->listModel->getSegmentsWithDependenciesOnSegment(\$segmentId, \x27id\x27),
        ];

        \$usage[] = [
            \x27label\x27 => \x27mautic.report.reports\x27,
            \x27route\x27 => \x27mautic_report_index\x27,
            \x27ids\x27   => \$this->reportModel->getReportsIdsWithDependenciesOnSegment(\$segmentId),
        ];

        \$usage[] = [
            \x27label\x27 => \x27mautic.form.forms\x27,
            \x27route\x27 => \x27mautic_form_index\x27,
            \x27ids\x27   => \$this->actionModel->getFormsIdsWithDependenciesOnSegment(\$segmentId),
        ];

        \$usage[] = [
            \x27label\x27 => \x27mautic.point.trigger.header.index\x27,
            \x27route\x27 => \x27mautic_pointtrigger_index\x27,
            \x27ids\x27   => \$this->triggerEventModel->getReportIdsWithDependenciesOnSegment(\$segmentId),
        ];

        return \$usage;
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
        return "@bundles/LeadBundle/Segment/Stat/SegmentDependencies.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Stat/SegmentDependencies.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Stat/SegmentDependencies.php");
    }
}
