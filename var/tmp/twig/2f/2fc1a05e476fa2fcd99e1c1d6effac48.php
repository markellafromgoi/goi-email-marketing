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

/* @bundles/CampaignBundle/Controller/CampaignMetricsController.php */
class __TwigTemplate_a0f115b5a433c11aa4f6c0a921d3f040 extends Template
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

namespace Mautic\\CampaignBundle\\Controller;

use Mautic\\CampaignBundle\\Event\\EventPreview;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CampaignBundle\\Model\\EventModel;
use Mautic\\CoreBundle\\Helper\\Chart\\BarChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Stats\\EmailPeriodMetrics;
use Symfony\\Bundle\\FrameworkBundle\\Controller\\AbstractController;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Response;

class CampaignMetricsController extends AbstractController
{
    public function __construct(
        private Translator \$translator,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function emailWeekdaysAction(
        EmailPeriodMetrics \$emailPeriodMetrics,
        CampaignModel \$model,
        int \$objectId,
        string \$dateFrom = \x27\x27,
        string \$dateTo = \x27\x27,
    ): Response {
        \$entity               = \$model->getEntity(\$objectId);
        \$eventsIds            = \$entity->getEmailSendEvents()->getKeys();
        \$dateFromObject       = new \\DateTimeImmutable(\$dateFrom);
        \$dateToObject         = new \\DateTimeImmutable(\$dateTo);

        \$dateTimeHelper        = new DateTimeHelper();
        \$defaultTimezoneOffset = \$dateTimeHelper->getLocalDateTime()->format(\x27Z\x27);
        \$stats                 = \$emailPeriodMetrics->emailMetricsPerWeekdayByCampaignEvents(\$eventsIds, \$dateFromObject, \$dateToObject, \$defaultTimezoneOffset);

        \$chart  = new BarChart([
            \$this->translator->trans(\x27mautic.core.date.monday\x27),
            \$this->translator->trans(\x27mautic.core.date.tuesday\x27),
            \$this->translator->trans(\x27mautic.core.date.wednesday\x27),
            \$this->translator->trans(\x27mautic.core.date.thursday\x27),
            \$this->translator->trans(\x27mautic.core.date.friday\x27),
            \$this->translator->trans(\x27mautic.core.date.saturday\x27),
            \$this->translator->trans(\x27mautic.core.date.sunday\x27),
        ]);

        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.sent\x27), array_column(\$stats, \x27sent_count\x27));
        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.read\x27), array_column(\$stats, \x27read_count\x27));
        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.click\x27), array_column(\$stats, \x27hit_count\x27));

        return \$this->render(
            \x27@MauticCore/Helper/chart.html.twig\x27,
            [
                \x27chartData\x27   => \$chart->render(),
                \x27chartType\x27   => \x27bar\x27,
                \x27chartHeight\x27 => 300,
            ]
        );
    }

    public function emailHoursAction(
        EmailPeriodMetrics \$emailPeriodMetrics,
        CampaignModel \$model,
        int \$objectId,
        string \$dateFrom = \x27\x27,
        string \$dateTo = \x27\x27,
    ): Response {
        \$entity               = \$model->getEntity(\$objectId);
        \$eventsIds            = \$entity->getEmailSendEvents()->getKeys();
        \$dateFromObject       = new \\DateTimeImmutable(\$dateFrom);
        \$dateToObject         = new \\DateTimeImmutable(\$dateTo);

        \$dateTimeHelper        = new DateTimeHelper();
        \$defaultTimezoneOffset = \$dateTimeHelper->getLocalDateTime()->format(\x27Z\x27);

        \$stats = \$emailPeriodMetrics->emailMetricsPerHourByCampaignEvents(\$eventsIds, \$dateFromObject, \$dateToObject, \$defaultTimezoneOffset);

        \$hoursRange = range(0, 23);
        \$labels     = [];

        \$timeFormat = \$this->coreParametersHelper->get(\x27date_format_timeonly\x27);

        foreach (\$hoursRange as \$hour) {
            \$startTime = (new \\DateTime())->setTime(\$hour, 0);
            \$endTime   = (new \\DateTime())->setTime((\$hour + 1) % 24, 0);

            \$labels[] = \$startTime->format(\$timeFormat).\x27 - \x27.\$endTime->format(\$timeFormat);
        }

        \$chart  = new BarChart(\$labels);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.sent\x27), array_column(\$stats, \x27sent_count\x27));
        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.read\x27), array_column(\$stats, \x27read_count\x27));
        \$chart->setDataset(\$this->translator->trans(\x27mautic.email.click\x27), array_column(\$stats, \x27hit_count\x27));

        return \$this->render(
            \x27@MauticCore/Helper/chart.html.twig\x27,
            [
                \x27chartData\x27   => \$chart->render(),
                \x27chartType\x27   => \x27hour\x27,
                \x27chartHeight\x27 => 300,
            ]
        );
    }

    public function eventDetailsAction(
        EventDispatcherInterface \$eventDispatcher,
        EventModel \$eventModel,
        int \$objectId,
    ): JsonResponse {
        \$event    = \$eventModel->getEntity(\$objectId);

        if (!\$event) {
            return \$this->json([
                \x27message\x27 => \$this->translator->trans(\x27mautic.core.error.notfound\x27, [], \x27flashes\x27),
            ], Response::HTTP_NOT_FOUND);
        }

        \$eventDetailsAction = new EventPreview(\$event);
        \$eventDispatcher->dispatch(\$eventDetailsAction);

        return \$this->json(\$eventDetailsAction->eventStats);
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
        return "@bundles/CampaignBundle/Controller/CampaignMetricsController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/CampaignMetricsController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/CampaignMetricsController.php");
    }
}
