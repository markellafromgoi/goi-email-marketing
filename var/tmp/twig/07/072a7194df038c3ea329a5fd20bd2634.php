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

/* @bundles/ReportBundle/Controller/ScheduleController.php */
class __TwigTemplate_5c05d155ea0401235c9e9303152166f8 extends Template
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

namespace Mautic\\ReportBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\ReportBundle\\Scheduler\\Date\\DateBuilder;
use Symfony\\Component\\HttpFoundation\\JsonResponse;

class ScheduleController extends CommonAjaxController
{
    public function indexAction(DateBuilder \$dateBuilder, \$isScheduled, \$scheduleUnit, \$scheduleDay, \$scheduleMonthFrequency): JsonResponse
    {
        \$dates = \$dateBuilder->getPreviewDays(\$isScheduled, \$scheduleUnit, \$scheduleDay, \$scheduleMonthFrequency);

        \$html = \$this->render(
            \x27@MauticReport/Schedule/index.html.twig\x27,
            [
                \x27dates\x27 => \$dates,
            ]
        )->getContent();

        return \$this->sendJsonResponse(
            [
                \x27html\x27 => \$html,
            ]
        );
    }

    /**
     * Sets report to schedule NOW if possible.
     *
     * @param int \$reportId
     */
    public function nowAction(\$reportId): JsonResponse
    {
        /** @var \\Mautic\\ReportBundle\\Model\\ReportModel \$model */
        \$model = \$this->getModel(\x27report\x27);

        /** @var \\Mautic\\ReportBundle\\Entity\\Report \$report */
        \$report = \$model->getEntity(\$reportId);

        /** @var \\Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions \$security */
        \$security = \$this->security;

        if (empty(\$report)) {
            \$this->addFlashMessage(\x27mautic.report.notfound\x27, [\x27%id%\x27 => \$reportId], FlashBag::LEVEL_ERROR, \x27messages\x27);

            return \$this->flushFlash();
        }

        if (!\$security->hasEntityAccess(\x27report:reports:viewown\x27, \x27report:reports:viewother\x27, \$report->getCreatedBy())) {
            \$this->addFlashMessage(\x27mautic.core.error.accessdenied\x27, [], FlashBag::LEVEL_ERROR);

            return \$this->flushFlash();
        }

        if (\$report->isScheduled()) {
            \$this->addFlashMessage(\x27mautic.report.scheduled.already\x27, [\x27%id%\x27 => \$reportId], FlashBag::LEVEL_ERROR);

            return \$this->flushFlash();
        }

        \$report->setAsScheduledNow(\$this->user->getEmail());
        \$model->saveEntity(\$report);

        \$this->addFlashMessage(
            \x27mautic.report.scheduled.to.now\x27,
            [\x27%id%\x27 => \$reportId, \x27%email%\x27 => \$this->user->getEmail()]
        );

        return \$this->flushFlash();
    }

    private function flushFlash(): JsonResponse
    {
        return new JsonResponse([\x27flashes\x27 => \$this->getFlashContent()]);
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
        return "@bundles/ReportBundle/Controller/ScheduleController.php";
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
        return new Source("", "@bundles/ReportBundle/Controller/ScheduleController.php", "/var/www/html/mautic/app/bundles/ReportBundle/Controller/ScheduleController.php");
    }
}
