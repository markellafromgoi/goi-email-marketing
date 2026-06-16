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

/* @bundles/AssetBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_269b37e54995b5bc352465e27aaec666 extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Symfony\\Component\\Routing\\RouterInterface;

class DashboardSubscriber extends MainDashboardSubscriber
{
    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27asset\x27;

    /**
     * Define the widget(s).
     *
     * @var array
     */
    protected \$types = [
        \x27asset.downloads.in.time\x27        => [],
        \x27unique.vs.repetitive.downloads\x27 => [],
        \x27popular.assets\x27                 => [],
        \x27created.assets\x27                 => [],
    ];

    /**
     * Define permissions to see those widgets.
     *
     * @var array
     */
    protected \$permissions = [
        \x27asset:assets:viewown\x27,
        \x27asset:assets:viewother\x27,
    ];

    public function __construct(
        protected AssetModel \$assetModel,
        protected RouterInterface \$router,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);
        \$canViewOthers = \$event->hasPermission(\x27asset:assets:viewother\x27);

        if (\x27asset.downloads.in.time\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27line\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->assetModel->getDownloadsLineChartData(
                        \$params[\x27timeUnit\x27],
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        \$params[\x27dateFormat\x27],
                        \$canViewOthers
                    ),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27unique.vs.repetitive.downloads\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$event->getWidget()->getHeight() - 80,
                    \x27chartData\x27   => \$this->assetModel->getUniqueVsRepetitivePieChartData(\$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27popular.assets\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the pages limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$assets = \$this->assetModel->getPopularAssets(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers);
                \$items  = [];

                // Build table rows with links
                foreach (\$assets as &\$asset) {
                    \$assetUrl = \$this->router->generate(\x27mautic_asset_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$asset[\x27id\x27]]);
                    \$row      = [
                        [
                            \x27value\x27 => \$asset[\x27title\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$assetUrl,
                        ],
                        [
                            \x27value\x27 => \$asset[\x27download_count\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                        \x27mautic.dashboard.label.downloads\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$assets,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27created.assets\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the assets limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$assets = \$this->assetModel->getAssetList(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], [], [\x27canViewOthers\x27 => \$canViewOthers]);
                \$items  = [];

                // Build table rows with links
                foreach (\$assets as &\$asset) {
                    \$assetUrl = \$this->router->generate(\x27mautic_asset_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$asset[\x27id\x27]]);
                    \$row      = [
                        [
                            \x27value\x27 => \$asset[\x27name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$assetUrl,
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$assets,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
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
        return "@bundles/AssetBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/DashboardSubscriber.php");
    }
}
