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

/* @bundles/StageBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_eaa84c204e0fd13bf549ce67baca423b extends Template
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

namespace Mautic\\StageBundle\\EventListener;

use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Mautic\\StageBundle\\Model\\StageModel;

class DashboardSubscriber extends MainDashboardSubscriber
{
    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27stage\x27;

    /**
     * Define the widget(s).
     *
     * @var string
     */
    protected \$types = [
        \x27stages.in.time\x27 => [],
    ];

    /**
     * Define permissions to see those widgets.
     *
     * @var array
     */
    protected \$permissions = [
        \x27stage:stages:viewown\x27,
        \x27stage:stages:viewother\x27,
    ];

    public function __construct(
        protected StageModel \$stageModel,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);
        \$canViewOthers = \$event->hasPermission(\x27stage:stages:viewother\x27);

        if (\x27stages.in.time\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27line\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->stageModel->getStageLineChartData(
                        \$params[\x27timeUnit\x27],
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        \$params[\x27dateFormat\x27],
                        [],
                        \$canViewOthers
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
        return "@bundles/StageBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/StageBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/StageBundle/EventListener/DashboardSubscriber.php");
    }
}
