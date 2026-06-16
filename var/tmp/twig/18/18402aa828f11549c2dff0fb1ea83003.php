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

/* @bundles/FormBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_b330f408969693ef03373b02464cedb2 extends Template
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

namespace Mautic\\FormBundle\\EventListener;

use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\FormBundle\\Model\\SubmissionModel;
use Symfony\\Component\\Routing\\RouterInterface;

class DashboardSubscriber extends MainDashboardSubscriber
{
    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27form\x27;

    /**
     * Define the widget(s).
     *
     * @var string
     */
    protected \$types = [
        \x27submissions.in.time\x27      => [],
        \x27top.submission.referrers\x27 => [],
        \x27top.submitters\x27           => [],
        \x27created.forms\x27            => [],
    ];

    /**
     * Define permissions to see those widgets.
     *
     * @var array
     */
    protected \$permissions = [
        \x27form:forms:viewown\x27,
        \x27form:forms:viewother\x27,
    ];

    public function __construct(
        protected SubmissionModel \$formSubmissionModel,
        protected FormModel \$formModel,
        private RouterInterface \$router,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        \$this->checkPermissions(\$event);
        \$canViewOthers = \$event->hasPermission(\x27form:forms:viewother\x27);

        if (\x27submissions.in.time\x27 == \$event->getType()) {
            \$widget = \$event->getWidget();
            \$params = \$widget->getParams();

            if (!\$event->isCached()) {
                \$event->setTemplateData([
                    \x27chartType\x27   => \x27line\x27,
                    \x27chartHeight\x27 => \$widget->getHeight() - 80,
                    \x27chartData\x27   => \$this->formSubmissionModel->getSubmissionsLineChartData(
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

        if (\x27top.submission.referrers\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the pages limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$referrers = \$this->formSubmissionModel->getTopSubmissionReferrers(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers);
                \$items     = [];

                // Build table rows with links
                foreach (\$referrers as &\$referrer) {
                    \$row = [
                        [
                            \x27value\x27    => \$referrer[\x27referer\x27],
                            \x27type\x27     => \x27link\x27,
                            \x27external\x27 => true,
                            \x27link\x27     => \$referrer[\x27referer\x27],
                        ],
                        [
                            \x27value\x27 => \$referrer[\x27submissions\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.form.result.thead.referrer\x27,
                        \x27mautic.form.graph.line.submissions\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$referrers,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27top.submitters\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the pages limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$submitters = \$this->formSubmissionModel->getTopSubmitters(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], \$canViewOthers);
                \$items      = [];

                // Build table rows with links
                foreach (\$submitters as &\$submitter) {
                    \$name    = \$submitter[\x27lead_id\x27];
                    \$leadUrl = \$this->router->generate(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$submitter[\x27lead_id\x27]]);
                    if (\$submitter[\x27firstname\x27] || \$submitter[\x27lastname\x27]) {
                        \$name = trim(\$submitter[\x27firstname\x27].\x27 \x27.\$submitter[\x27lastname\x27]);
                    } elseif (\$submitter[\x27email\x27]) {
                        \$name = \$submitter[\x27email\x27];
                    }

                    \$row = [
                        [
                            \x27value\x27 => \$name,
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$leadUrl,
                        ],
                        [
                            \x27value\x27 => \$submitter[\x27submissions\x27],
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.form.lead\x27,
                        \x27mautic.form.graph.line.submissions\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$submitters,
                ]);
            }

            \$event->setTemplate(\x27@MauticCore/Helper/table.html.twig\x27);
            \$event->stopPropagation();
        }

        if (\x27created.forms\x27 == \$event->getType()) {
            if (!\$event->isCached()) {
                \$params = \$event->getWidget()->getParams();

                if (empty(\$params[\x27limit\x27])) {
                    // Count the forms limit from the widget height
                    \$limit = round(((\$event->getWidget()->getHeight() - 80) / 35) - 1);
                } else {
                    \$limit = \$params[\x27limit\x27];
                }

                \$forms = \$this->formModel->getFormList(\$limit, \$params[\x27dateFrom\x27], \$params[\x27dateTo\x27], [], [\x27canViewOthers\x27 => true]);
                \$items = [];

                // Build table rows with links
                foreach (\$forms as &\$form) {
                    \$formUrl = \$this->router->generate(\x27mautic_form_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$form[\x27id\x27]]);
                    \$row     = [
                        [
                            \x27value\x27 => \$form[\x27name\x27],
                            \x27type\x27  => \x27link\x27,
                            \x27link\x27  => \$formUrl,
                        ],
                    ];
                    \$items[] = \$row;
                }

                \$event->setTemplateData([
                    \x27headItems\x27 => [
                        \x27mautic.dashboard.label.title\x27,
                    ],
                    \x27bodyItems\x27 => \$items,
                    \x27raw\x27       => \$forms,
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
        return "@bundles/FormBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/DashboardSubscriber.php");
    }
}
