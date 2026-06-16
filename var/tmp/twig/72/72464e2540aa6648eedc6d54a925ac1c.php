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

/* @bundles/EmailBundle/Stats/EmailDependencies.php */
class __TwigTemplate_aee4cc8ca4a570d9ac850480fa716a16 extends Template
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

namespace Mautic\\EmailBundle\\Stats;

use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\FormBundle\\Model\\ActionModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\PointBundle\\Model\\PointModel;
use Mautic\\PointBundle\\Model\\TriggerEventModel;
use Mautic\\ReportBundle\\Model\\ReportModel;

class EmailDependencies
{
    public function __construct(
        private CampaignModel \$campaignModel,
        private ListModel \$listModel,
        private ActionModel \$actionModel,
        private PointModel \$pointModel,
        private TriggerEventModel \$triggerEventModel,
        private ReportModel \$reportModel,
    ) {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getChannelsIds(int \$emailId): array
    {
        return [
            [
                \x27label\x27 => \x27mautic.campaign.campaigns\x27,
                \x27route\x27 => \x27mautic_campaign_index\x27,
                \x27ids\x27   => \$this->campaignModel->getCampaignIdsWithDependenciesOnEmail(\$emailId),
            ],
            [
                \x27label\x27 => \x27mautic.lead.lead.lists\x27,
                \x27route\x27 => \x27mautic_segment_index\x27,
                \x27ids\x27   => \$this->listModel->getSegmentIdsWithDependenciesOnEmail(\$emailId),
            ],
            [
                \x27label\x27 => \x27mautic.form.forms\x27,
                \x27route\x27 => \x27mautic_form_index\x27,
                \x27ids\x27   => \$this->actionModel->getFormsIdsWithDependenciesOnEmail(\$emailId),
            ],
            [
                \x27label\x27 => \x27mautic.point.actions.header.index\x27,
                \x27route\x27 => \x27mautic_point_index\x27,
                \x27ids\x27   => \$this->pointModel->getPointActionIdsWithDependenciesOnEmail(\$emailId),
            ],
            [
                \x27label\x27 => \x27mautic.point.trigger.header.index\x27,
                \x27route\x27 => \x27mautic_pointtrigger_index\x27,
                \x27ids\x27   => \$this->triggerEventModel->getPointTriggerIdsWithDependenciesOnEmail(\$emailId),
            ],
            [
                \x27label\x27 => \x27mautic.report.reports\x27,
                \x27route\x27 => \x27mautic_report_index\x27,
                \x27ids\x27   => \$this->reportModel->getReportsIdsWithDependenciesOnEmail(\$emailId),
            ],
        ];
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
        return "@bundles/EmailBundle/Stats/EmailDependencies.php";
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
        return new Source("", "@bundles/EmailBundle/Stats/EmailDependencies.php", "/var/www/html/mautic/app/bundles/EmailBundle/Stats/EmailDependencies.php");
    }
}
