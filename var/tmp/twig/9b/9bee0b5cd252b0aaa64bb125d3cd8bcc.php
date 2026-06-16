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

/* @bundles/EmailBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_446932fe4f2724b60857b73222fd3aa2 extends Template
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
use Mautic\\DashboardBundle\\Entity\\Widget;
use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Mautic\\EmailBundle\\Form\\Type\\DashboardEmailsInTimeWidgetType;
use Mautic\\EmailBundle\\Form\\Type\\DashboardMostHitEmailRedirectsWidgetType;
use Mautic\\EmailBundle\\Form\\Type\\DashboardSentEmailToContactsWidgetType;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Symfony\\Component\\Routing\\RouterInterface;

class DashboardSubscriber extends MainDashboardSubscriber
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
        \x27emails.in.time\x27 => [
            \x27formAlias\x27 => DashboardEmailsInTimeWidgetType::class,
        ],
        \x27sent.email.to.contacts\x27 => [
            \x27formAlias\x27 => DashboardSentEmailToContactsWidgetType::class,
        ],
        \x27most.hit.email.redirects\x27 => [
            \x27formAlias\x27 => DashboardMostHitEmailRedirectsWidgetType::class,
        ],
        \x27ignored.vs.read.emails\x27   => [],
        \x27upcoming.emails\x27          => [],
        \x27most.sent.emails\x27         => [],
        \x27most.read.emails\x27         => [],
        \x27created.emails\x27           => [],
        \x27device.granularity.email\x27 => [],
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
        private RouterInterface \$router,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);
        \$canViewOthers = \$event->hasPermission(\x27email:emails:viewother\x27);
        \$defaultLimit  = \$this->getDefaultLimit(\$event->getWidget());

        if (\x27emails.in.time\x27 == \$event->getType()) {
            \$widget     = \$event->getWidget();
            \$params     = \$widget->getParams();
            \$filterKeys = [\x27flag\x27, \x27dataset\x27, \x27companyId\x27, \x27campaignId\x27, \x27segmentId\x27];

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27line\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->emailModel->getEmailsLineChartData(
                        \$params[\x27timeUnit\x27],
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        \$params[\x27dateFormat\x27],
                        ArrayHelper::select(\$filterKeys, \$params),
                        \$canViewOthers
                    ),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27sent.email.to.contacts\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$headItems  = [
                    \x27mautic.dashboard.label.contact.id\x27,
                    \x27mautic.dashboard.label.contact.email.address\x27,
                    \x27mautic.dashboard.label.contact.open\x27,
                    \x27mautic.dashboard.label.contact.click\x27,
                    \x27mautic.dashboard.label.contact.links.clicked\x27,
                    \x27mautic.dashboard.label.email.id\x27,
                    \x27mautic.dashboard.label.email.name\x27,
                    \x27mautic.dashboard.label.segment.id\x27,
                    \x27mautic.dashboard.label.segment.name\x27,
                    \x27mautic.dashboard.label.company.id\x27,
                    \x27mautic.dashboard.label.company.name\x27,
                    \x27mautic.dashboard.label.campaign.id\x27,
                    \x27mautic.dashboard.label.campaign.name\x27,
                    \x27mautic.dashboard.label.date.sent\x27,
                    \x27mautic.dashboard.label.date.read\x27,
                ];

                \$event->setTemplateData(
                    [
                        \x27headItems\x27 => \$headItems,
                        \x27bodyItems\x27 => \$this->emailModel->getSentEmailToContactData(
                            ArrayHelper::getValue(\x27limit\x27, \$params, \$defaultLimit),
                            \$params[\x27dateFrom\x27],
                            \$params[\x27dateTo\x27],
                            [\x27groupBy\x27 => \x27sends\x27, \x27canViewOthers\x27 => \$canViewOthers],
                            ArrayHelper::getValue(\x27companyId\x27, \$params),
                            ArrayHelper::getValue(\x27campaignId\x27, \$params),
                            ArrayHelper::getValue(\x27segmentId\x27, \$params)
                        ),
                    ]
                );
            }

            \$event->setTemplate(\x27@MauticEmail/SubscribedEvents/Dashboard/Sent.email.to.contacts.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27most.hit.email.redirects\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.url\x27,
                        \x27mautic.dashboard.label.unique.hit.count\x27,
                        \x27mautic.dashboard.label.total.hit.count\x27,
                        \x27mautic.dashboard.label.email.id\x27,
                        \x27mautic.dashboard.label.email.name\x27,
                    ],
                    \x27bodyItems\x27 => \$this->emailModel->getMostHitEmailRedirects(
                        ArrayHelper::getValue(\x27limit\x27, \$params, \$defaultLimit),
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27],
                        [\x27groupBy\x27 => \x27sends\x27, \x27canViewOthers\x27 => \$canViewOthers],
                        ArrayHelper::getValue(\x27companyId\x27, \$params),
                        ArrayHelper::getValue(\x27campaignId\x27, \$params),
                        ArrayHelper::getValue(\x27segmentId\x27, \$params)
                    ),
                ]);
            }

            \$event->setTemplate(\x27@MauticEmail/SubscribedEvents/Dashboard/Most.hit.email.redirects.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27ignored.vs.read.emails\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->emailModel->getIgnoredVsReadPieChartData(\$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], [], \$canViewOthers),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27upcoming.emails\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();
            \$height = \$widget->getHeight();
            \$limit  = round((\$height - 80) / 80);

            \$upcomingEmails = \$this->emailModel->getUpcomingEmails(\$limit, \$canViewOthers);

            \$event->setTemplate(\x27@MauticDashboard/Dashboard/upcomingemails.html.twig\x27);
            \$event->setTemplateData([\x27upcomingEmails\x27 => \$upcomingEmails]);
            \$event->stopPropagation();
        }

        if (\x27most.sent.emails\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$emails = \$this->emailModel->getEmailStatList(
                    ArrayHelper::getValue(\x27limit\x27, \$params, \$defaultLimit),
                    \$params[\x27dateFrom\x27],
                    \$params[\x27dateTo\x27],
                    [],
                    [\x27groupBy\x27 => \x27sends\x27, \x27canViewOthers\x27 => \$canViewOthers]
                );
                \$items = [];

                // Build table rows with links
                foreach (\$emails as &\$email) {
                    \$emailUrl = \$this->router->generate(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$email[\x27id\x27]]);
                    \$row      = [
                        [
                            \x27value\x27 => \$email[\x27name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$emailUrl,
                        ],
                        [
                            \x27value\x27 => \$email[\x27count\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                        \x27mautic.email.label.sends\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$emails,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27most.read.emails\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$emails = \$this->emailModel->getEmailStatList(
                    ArrayHelper::getValue(\x27limit\x27, \$params, \$defaultLimit),
                    \$params[\x27dateFrom\x27],
                    \$params[\x27dateTo\x27],
                    [],
                    [\x27groupBy\x27 => \x27reads\x27, \x27canViewOthers\x27 => \$canViewOthers]
                );
                \$items = [];

                // Build table rows with links
                foreach (\$emails as &\$email) {
                    \$emailUrl = \$this->router->generate(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$email[\x27id\x27]]);
                    \$row      = [
                        [
                            \x27value\x27 => \$email[\x27name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$emailUrl,
                        ],
                        [
                            \x27value\x27 => \$email[\x27count\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                        \x27mautic.email.label.reads\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$emails,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27created.emails\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();
                \$emails = \$this->emailModel->getEmailList(
                    ArrayHelper::getValue(\x27limit\x27, \$params, \$defaultLimit),
                    \$params[\x27dateFrom\x27],
                    \$params[\x27dateTo\x27],
                    [],
                    [\x27groupBy\x27 => \x27creations\x27, \x27canViewOthers\x27 => \$canViewOthers]
                );
                \$items = [];

                // Build table rows with links
                foreach (\$emails as &\$email) {
                    \$emailUrl = \$this->router->generate(
                        \x27mautic_email_action\x27,
                        [
                            \x27objectAction\x27 => \x27view\x27,
                            \x27objectId\x27     => \$email[\x27id\x27],
                        ]
                    );
                    \$row = [
                        [
                            \x27value\x27 => \$email[\x27name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$emailUrl,
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$emails,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }
        if (\x27device.granularity.email\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27pie\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->emailModel->getDeviceGranularityPieChartData(
                        \$params[\x27dateFrom\x27],
                        \$params[\x27dateTo\x27]
                    ),
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/chart.html.twig\x27);
            \$event->stopPropagation();
        }
    }

    /**
     * Count the row limit from the widget height.
     */
    private function getDefaultLimit(Widget \$widget): float
    {
        return round(((\$widget->getHeight() - 80) / 35) - 1);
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
        return "@bundles/EmailBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/DashboardSubscriber.php");
    }
}
