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

/* @bundles/PageBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_a380c3787d0cbd1656677a7e10c089f5 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Mautic\\PageBundle\\Form\\Type\\DashboardHitsInTimeWidgetType;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Component\\Routing\\RouterInterface;

class DashboardSubscriber extends MainDashboardSubscriber
{
    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27page\x27;

    /**
     * Define the widget(s).
     *
     * @var string
     */
    protected \$types = [
        \x27page.hits.in.time\x27 => [
            \x27formAlias\x27 => DashboardHitsInTimeWidgetType::class,
        ],
        \x27unique.vs.returning.leads\x27 => [],
        \x27dwell.times\x27               => [],
        \x27popular.pages\x27             => [],
        \x27created.pages\x27             => [],
        \x27device.granularity\x27        => [],
    ];

    /**
     * Define permissions to see those widgets.
     *
     * @var array
     */
    protected \$permissions = [
        \x27page:pages:viewown\x27,
        \x27page:pages:viewother\x27,
    ];

    public function __construct(
        protected PageModel \$pageModel,
        protected RouterInterface \$router,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);
        \$canViewOthers = \$event->hasPermission(\x27page:pages:viewother\x27);

        if (\x27page.hits.in.time\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (isset(\$params[\x27flag\x27])) {
                \$params[\x27filter\x27][\x27flag\x27] = \$params[\x27flag\x27];
            }

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27line\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->pageModel->getHitsLineChartData(
                        \$params[\x27timeUnit\x27],
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        \$params[\x27dateFormat\x27],
                        \$params[\x27filter\x27],
                        \$canViewOthers
                    ),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27unique.vs.returning.leads\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$event->getWidget()->getHeight() - 80,
                    \x27chartData\x27   => \$this->pageModel->getUniqueVsReturningPieChartData(\$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27dwell.times\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$event->getWidget()->getHeight() - 80,
                    \x27chartData\x27   => \$this->pageModel->getDwellTimesPieChartData(\$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], [], \$canViewOthers),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27popular.pages\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the pages limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$pages = \$this->pageModel->getPopularPages(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], [], \$canViewOthers);
                \$items = [];

                // Build table rows with links
                foreach (\$pages as &\$page) {
                    \$pageUrl = \$this->router->generate(\x27mautic_page_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$page[\x27id\x27]]);
                    \$row     = [
                        [
                            \x27value\x27 => \$page[\x27title\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$pageUrl,
                        ],
                        [
                            \x27value\x27 => \$page[\x27hits\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                        \x27mautic.dashboard.label.hits\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$pages,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27created.pages\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the pages limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$pages = \$this->pageModel->getPageList(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], [], \$canViewOthers);
                \$items = [];

                // Build table rows with links
                foreach (\$pages as &\$page) {
                    \$pageUrl = \$this->router->generate(\x27mautic_page_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$page[\x27id\x27]]);
                    \$row     = [
                        [
                            \x27value\x27 => \$page[\x27name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$pageUrl,
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$pages,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27device.granularity\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->pageModel->getDeviceGranularityData(
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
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
        return "@bundles/PageBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/DashboardSubscriber.php");
    }
}
