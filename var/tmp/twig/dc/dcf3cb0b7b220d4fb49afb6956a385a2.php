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

/* @bundles/EmailBundle/EventListener/DashboardBestHoursSubscriber.php */
class __TwigTemplate_09c2b7f0b0f98ab90ab59a50e000beb3 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Mautic\\EmailBundle\\Form\\Type\\DashboardBestHoursWidgetType;
use Mautic\\EmailBundle\\Model\\EmailModel;

class DashboardBestHoursSubscriber extends MainDashboardSubscriber
{
    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27email\x27;

    /**
     * Define the widget(s).
     *
     * @var string
     */
    protected \$types = [
        \x27emails.best.hours\x27 => [
            \x27formAlias\x27 => DashboardBestHoursWidgetType::class,
        ],
    ];

    /**
     * Define permissions to see those widgets.
     *
     * @var array
     */
    protected \$permissions = [
        \x27email:emails:viewown\x27,
        \x27email:emails:viewother\x27,
    ];

    public function __construct(
        protected EmailModel \$emailModel,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);
        \$canViewOthers = \$event->hasPermission(\x27email:emails:viewother\x27);

        if (\x27emails.best.hours\x27 == \$event->getType()) {
            \$widget     = \$event->getWidget();
            \$params     = \$widget->getParams();
            \$filterKeys = [\x27companyId\x27, \x27campaignId\x27, \x27segmentId\x27];

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27bar\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->emailModel->getBestHours(
                        \x27date_read\x27,
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        ArrayHelper::select(\$filterKeys, \$params),
                        \$canViewOthers,
                        \$params[\x27timeFormat\x27]
                    ),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }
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
        return "@bundles/EmailBundle/EventListener/DashboardBestHoursSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/DashboardBestHoursSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/DashboardBestHoursSubscriber.php");
    }
}
