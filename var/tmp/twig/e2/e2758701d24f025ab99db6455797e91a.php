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

/* @bundles/LeadBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_d16577208909ff227b994a7e09f0d61d extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Mautic\\LeadBundle\\Form\\Type\\DashboardLeadsInTimeWidgetType;
use Mautic\\LeadBundle\\Form\\Type\\DashboardLeadsLifetimeWidgetType;
use Mautic\\LeadBundle\\Form\\Type\\DashboardSegmentsBuildTime;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class DashboardSubscriber extends MainDashboardSubscriber
{
    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27lead\x27;

    /**
     * Define the widget(s).
     *
     * @var string
     */
    protected \$types = [
        \x27created.leads.in.time\x27 => [
            \x27formAlias\x27 => DashboardLeadsInTimeWidgetType::class,
        ],
        \x27anonymous.vs.identified.leads\x27 => [],
        \x27lead.lifetime\x27                 => [
            \x27formAlias\x27 => DashboardLeadsLifetimeWidgetType::class,
        ],
        \x27map.of.leads\x27            => [],
        \x27top.lists\x27               => [],
        \x27segments.build.time\x27     => [
            \x27formAlias\x27 => DashboardSegmentsBuildTime::class,
        ],
        \x27top.creators\x27  => [],
        \x27top.owners\x27    => [],
        \x27created.leads\x27 => [],
    ];

    /**
     * Define permissions to see those widgets.
     *
     * @var array
     */
    protected \$permissions = [
        \x27lead:leads:viewown\x27,
        \x27lead:leads:viewother\x27,
    ];

    public function __construct(
        protected LeadModel \$leadModel,
        protected ListModel \$leadListModel,
        protected RouterInterface \$router,
        protected TranslatorInterface \$translator,
        protected DateHelper \$dateHelper,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);
        \$canViewOthers = \$event->hasPermission(\x27lead:leads:viewother\x27);

        if (\x27created.leads.in.time\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (isset(\$params[\x27flag\x27])) {
                \$params[\x27filter\x27][\x27flag\x27] = \$params[\x27flag\x27];
            }

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27line\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->leadModel->getLeadsLineChartData(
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

            return;
        }

        if (\x27anonymous.vs.identified.leads\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$event->getWidget()->getHeight() - 80,
                    \x27chartData\x27   => \$this->leadModel->getAnonymousVsIdentifiedPieChartData(\$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();

            return;
        }

        if (\x27map.of.leads\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$event->setTemplateData([
                    \x27height\x27 => \$event->getWidget()->getHeight() - 80,
                    \x27data\x27   => \$this->leadModel->getLeadMapData(\$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], [], \$canViewOthers),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/map.html.twig\x27);
            \$event->stopPropagation();

            return;
        }

        if (\x27top.lists\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the list limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$lists = \$this->leadListModel->getTopLists(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers);
                \$items = [];

                // Build table rows with links
                foreach (\$lists as &\$list) {
                    \$listUrl    = \$this->router->generate(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$list[\x27id\x27]]);
                    \$contactUrl = \$this->router->generate(\x27mautic_contact_index\x27, [\x27search\x27 => \x27segment:\x27.\$list[\x27alias\x27]]);
                    \$row        = [
                        [
                            \x27value\x27 => \$list[\x27name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$listUrl,
                        ],
                        [
                            \x27value\x27 => \$list[\x27leads\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$contactUrl,
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                        \x27mautic.lead.leads\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$lists,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();

            return;
        }

        if (\x27lead.lifetime\x27 == \$event->getType()) {
            \$params = \$event->getWidget()->getParams();

            if (empty(\$params[\x27limit\x27])) {
                // Count the list limit from the widget height
                \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
            } else {
                \$limit = \$params[\x27limit\x27];
            }

            \$maxSegmentsToshow        = 4;
            \$params[\x27filter\x27][\x27flag\x27] = [];

            if (isset(\$params[\x27flag\x27])) {
                \$params[\x27filter\x27][\x27flag\x27] = \$params[\x27flag\x27];
                \$maxSegmentsToshow        = count(\$params[\x27filter\x27][\x27flag\x27]);
            }

            \$lists = \$this->leadListModel->getLifeCycleSegments(\$maxSegmentsToshow, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers, \$params[\x27filter\x27][\x27flag\x27]);
            \$items = [];

            if (empty(\$lists)) {
                \$lists[] = [
                    \x27leads\x27 => 0,
                    \x27id\x27    => 0,
                    \x27name\x27  => \$event->getTranslator()->trans(\x27mautic.lead.all.leads\x27),
                    \x27alias\x27 => \x27\x27,
                ];
            }

            // Build table rows with links
            if (\$lists) {
                \$stages            = [];
                \$deviceGranularity = [];

                foreach (\$lists as &\$list) {
                    if (\x27\x27 != \$list[\x27alias\x27]) {
                        \$listUrl = \$this->router->generate(\x27mautic_contact_index\x27, [\x27search\x27 => \x27segment:\x27.\$list[\x27alias\x27]]);
                    } else {
                        \$listUrl = \$this->router->generate(\x27mautic_contact_index\x27, []);
                    }
                    if (\$list[\x27id\x27]) {
                        \$params[\x27filter\x27][\x27leadlist_id\x27] = [
                            \x27value\x27            => \$list[\x27id\x27],
                            \x27list_column_name\x27 => \x27t.id\x27,
                        ];
                    } else {
                        unset(\$params[\x27filter\x27][\x27leadlist_id\x27]);
                    }

                    \$column = \$this->leadListModel->getLifeCycleSegmentChartData(
                        \$params[\x27timeUnit\x27],
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        \$params[\x27dateFormat\x27],
                        \$params[\x27filter\x27],
                        \$canViewOthers,
                        \$list[\x27name\x27]
                    );
                    \$items[\x27columnName\x27][] = \$list[\x27name\x27];
                    \$items[\x27value\x27][]      = \$list[\x27leads\x27];
                    \$items[\x27link\x27][]       = \$listUrl;
                    \$items[\x27chartItems\x27][] = \$column;

                    \$stages[] = \$this->leadListModel->getStagesBarChartData(
                        \$params[\x27timeUnit\x27],
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        \$params[\x27dateFormat\x27],
                        \$params[\x27filter\x27],
                        \$canViewOthers
                    );

                    \$deviceGranularity[] = \$this->leadListModel->getDeviceGranularityData(
                        \$params[\x27timeUnit\x27],
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        \$params[\x27dateFormat\x27],
                        \$params[\x27filter\x27],
                        \$canViewOthers
                    );
                }
                \$width = 100 / count(\$lists);

                \$event->setTemplateData([
                    \x27columnName\x27  => \$items[\x27columnName\x27],
                    \x27value\x27       => \$items[\x27value\x27],
                    \x27width\x27       => \$width,
                    \x27link\x27        => \$items[\x27link\x27],
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$event->getWidget()->getHeight() - 180,
                    \x27chartItems\x27  => \$items[\x27chartItems\x27],
                    \x27stages\x27      => \$stages,
                    \x27devices\x27     => \$deviceGranularity,
                ]);
                \$event->setTemplate(\x27@MauticCore/Helper/lifecycle.html.twig\x27);
                \$event->stopPropagation();
            }

            return;
        }

        if (\x27top.owners\x27 == \$event->getType()) {
            if (!\$canViewOthers) {
                \$event->setErrorMessage(\$this->translator->trans(\x27mautic.dashboard.missing.permission\x27, [\x27%section%\x27 => \$this->bundle]));
                \$event->stopPropagation();

                return;
            }

            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the list limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$owners = \$this->leadModel->getTopOwners(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27]);
                \$items  = [];

                // Build table rows with links
                foreach (\$owners as &\$owner) {
                    \$ownerUrl = \$this->router->generate(\x27mautic_user_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$owner[\x27owner_id\x27]]);
                    \$row      = [
                        [
                            \x27value\x27 => \$owner[\x27first_name\x27].\x27 \x27.\$owner[\x27last_name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$ownerUrl,
                        ],
                        [
                            \x27value\x27 => \$owner[\x27leads\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.user.account.permissions.editname\x27,
                        \x27mautic.lead.leads\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$owners,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();

            return;
        }

        if (\x27top.creators\x27 == \$event->getType()) {
            if (!\$canViewOthers) {
                \$event->setErrorMessage(\$this->translator->trans(\x27mautic.dashboard.missing.permission\x27, [\x27%section%\x27 => \$this->bundle]));
                \$event->stopPropagation();

                return;
            }

            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the list limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$creators = \$this->leadModel->getTopCreators(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27]);
                \$items    = [];

                // Build table rows with links
                foreach (\$creators as &\$creator) {
                    \$creatorUrl = \$this->router->generate(\x27mautic_user_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$creator[\x27created_by\x27]]);
                    \$row        = [
                        [
                            \x27value\x27 => \$creator[\x27created_by_user\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$creatorUrl,
                        ],
                        [
                            \x27value\x27 => \$creator[\x27leads\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.user.account.permissions.editname\x27,
                        \x27mautic.lead.leads\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$creators,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();

            return;
        }

        if (\x27created.leads\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the leads limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$leads = \$this->leadModel->getLeadList(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers, []);
                \$items = [];

                if (empty(\$leads)) {
                    \$leads[] = [
                        \x27name\x27 => \$this->translator->trans(\x27mautic.report.report.noresults\x27),
                    ];
                }

                // Build table rows with links
                foreach (\$leads as &\$lead) {
                    \$leadUrl = isset(\$lead[\x27id\x27]) ? \$this->router->generate(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$lead[\x27id\x27]]) : \x27\x27;
                    \$type    = isset(\$lead[\x27id\x27]) ? \x27link\x27 : \x27text\x27;
                    \$row     = [
                        [
                            \x27value\x27 => \$lead[\x27name\x27],
                            \x27type\x27  => \$type,
                            \x27link\x27  => \$leadUrl,
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$leads,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();

            return;
        }

        if (\x27segments.build.time\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the list limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$segments = \$this->leadListModel->getSegmentsBuildTime(\$limit, \$params[\x27order\x27] ?? \x27desc\x27, \$params[\x27segments\x27] ?? [], \$canViewOthers);
                \$items    = [];

                // Build table rows with links
                foreach (\$segments as \$segment) {
                    \$listUrl    = \$this->router->generate(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$segment->getId()]);
                    \$buildTime  = explode(\x27:\x27, gmdate(\x27H:i:s\x27, (int) \$segment->getLastBuiltTime()));
                    \$timeString = \$this->dateHelper->formatRange(
                        new \\DateInterval(\"PT{\$buildTime[0]}H{\$buildTime[1]}M{\$buildTime[2]}S\")
                    );

                    \$row        = [
                        [
                            \x27value\x27 => \$segment->getName(),
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$listUrl,
                        ],
                        [
                            \x27value\x27 => \$segment->getCreatedByUser(),
                        ],
                        [
                            \x27value\x27 => \$timeString,
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                        \x27mautic.core.createdby\x27,
                        \x27mautic.lead.list.last_built_time\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$segments,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();

            return;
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
        return "@bundles/LeadBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/DashboardSubscriber.php");
    }
}
