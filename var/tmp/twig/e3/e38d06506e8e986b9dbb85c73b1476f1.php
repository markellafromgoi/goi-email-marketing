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

/* @bundles/DashboardBundle/Controller/DashboardController.php */
class __TwigTemplate_aaf38aa0ba5afdd6f3afcf1e9d47860c extends Template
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

namespace Mautic\\DashboardBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\PhpVersionHelper;
use Mautic\\CoreBundle\\Release\\ThisRelease;
use Mautic\\DashboardBundle\\Dashboard\\Widget as WidgetService;
use Mautic\\DashboardBundle\\Entity\\Widget;
use Mautic\\DashboardBundle\\Form\\Type\\UploadType;
use Mautic\\DashboardBundle\\Model\\DashboardModel;
use Symfony\\Component\\Filesystem\\Exception\\IOException;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Exception\\BadRequestHttpException;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;
use Symfony\\Component\\Routing\\RouterInterface;
use Twig\\Environment;

class DashboardController extends AbstractFormController
{
    /**
     * Generates the default view.
     */
    public function indexAction(Request \$request, WidgetService \$widget, FormFactoryInterface \$formFactory, PathsHelper \$pathsHelper, RouterInterface \$urlGenerator): Response
    {
        \$model   = \$this->getModel(\x27dashboard\x27);
        \\assert(\$model instanceof DashboardModel);
        \$widgets = \$model->getWidgets();

        // Apply the default dashboard if no widget exists
        if (!count(\$widgets) && \$this->user->getId()) {
            return \$this->applyDashboardFileAction(\$request, \$pathsHelper, \$urlGenerator, \x27global.default\x27);
        }

        \$action          = \$this->generateUrl(\x27mautic_dashboard_index\x27);
        \$dateRangeFilter = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];

        // Set new date range to the session
        if (\$request->isMethod(Request::METHOD_POST)) {
            if (!empty(\$dateRangeFilter[\x27date_from\x27])) {
                \$from = new \\DateTime(\$dateRangeFilter[\x27date_from\x27]);
                \$request->getSession()->set(\x27mautic.daterange.form.from\x27, \$from->format(DateTimeHelper::FORMAT_DB_DATE_ONLY));
            }

            if (!empty(\$dateRangeFilter[\x27date_to\x27])) {
                \$to = new \\DateTime(\$dateRangeFilter[\x27date_to\x27]);
                \$request->getSession()->set(\x27mautic.daterange.form.to\x27, \$to->format(DateTimeHelper::FORMAT_DB_DATE_ONLY.\x27 23:59:59\x27));
            }

            \$model->clearDashboardCache();
        }

        // Set new date range to the session, if present in POST
        \$widget->setFilter(\$request);

        // Load date range from session
        \$filter = \$model->getDefaultFilter();

        // Set the final date range to the form
        \$dateRangeFilter[\x27date_from\x27] = \$filter[\x27dateFrom\x27]->format(WidgetService::FORMAT_HUMAN);
        \$dateRangeFilter[\x27date_to\x27]   = \$filter[\x27dateTo\x27]->format(WidgetService::FORMAT_HUMAN);
        \$dateRangeForm                = \$formFactory->create(DateRangeType::class, \$dateRangeFilter, [\x27action\x27 => \$action]);

        \$model->populateWidgetsContent(\$widgets, \$filter);
        \$releaseMetadata = ThisRelease::getMetadata();

        \$model->populateWidgetPreviews(\$widgets);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27security\x27      => \$this->security,
                \x27widgets\x27       => \$widgets,
                \x27dateRangeForm\x27 => \$dateRangeForm->createView(),
                \x27phpVersion\x27    => [
                    \x27isOutdated\x27 => version_compare(PHP_VERSION, \$releaseMetadata->getShowPHPVersionWarningIfUnder(), \x27lt\x27),
                    \x27version\x27    => PhpVersionHelper::getCurrentSemver(),
                ],
            ],
            \x27contentTemplate\x27 => \x27@MauticDashboard/Dashboard/index.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_dashboard_index\x27,
                \x27mauticContent\x27 => \x27dashboard\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_dashboard_index\x27),
            ],
        ]);
    }

    public function widgetAction(Request \$request, WidgetService \$widgetService, Environment \$twig, \$widgetId): JsonResponse
    {
        if (!\$request->isXmlHttpRequest()) {
            throw new NotFoundHttpException(\x27Not found.\x27);
        }

        \$widgetService->setFilter(\$request);
        \$widget        = \$widgetService->get((int) \$widgetId);

        if (!\$widget) {
            throw new NotFoundHttpException(\x27Not found.\x27);
        }

        \$content = \$twig->render(
            \x27@MauticDashboard/Dashboard/widget.html.twig\x27,
            [\x27widget\x27 => \$widget]
        );

        return new JsonResponse([
            \x27success\x27      => 1,
            \x27widgetId\x27     => \$widgetId,
            \x27widgetHtml\x27   => \$content,
            \x27widgetWidth\x27  => \$widget->getWidth(),
            \x27widgetHeight\x27 => \$widget->getHeight(),
        ]);
    }

    /**
     * Generate new dashboard widget and processes post data.
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function newAction(Request \$request, FormFactoryInterface \$formFactory)
    {
        // retrieve the entity
        \$widget = new Widget();

        \$model  = \$this->getModel(\x27dashboard\x27);
        \\assert(\$model instanceof DashboardModel);
        \$action = \$this->generateUrl(\x27mautic_dashboard_action\x27, [\x27objectAction\x27 => \x27new\x27]);

        // get the user form factory
        \$form       = \$model->createForm(\$widget, \$formFactory, \$action);
        \$closeModal = false;
        \$valid      = false;

        // /Check for a submitted form and process it
        if (\$request->isMethod(Request::METHOD_POST)) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$closeModal = true;

                    // form is valid so process the data
                    \$model->saveEntity(\$widget);
                }
            } else {
                \$closeModal = true;
            }
        }

        if (\$closeModal) {
            // just close the modal
            \$passthroughVars = [
                \x27closeModal\x27    => 1,
                \x27mauticContent\x27 => \x27widget\x27,
            ];

            \$filter = \$model->getDefaultFilter();
            \$model->populateWidgetContent(\$widget, \$filter);

            if (\$valid && !\$cancelled) {
                \$passthroughVars[\x27upWidgetCount\x27] = 1;
                \$passthroughVars[\x27widgetHtml\x27]    = \$this->renderView(\x27@MauticDashboard/Widget/detail.html.twig\x27, [
                    \x27widget\x27 => \$widget,
                ]);
                \$passthroughVars[\x27widgetId\x27]     = \$widget->getId();
                \$passthroughVars[\x27widgetWidth\x27]  = \$widget->getWidth();
                \$passthroughVars[\x27widgetHeight\x27] = \$widget->getHeight();
                \$this->addFlashMessage(\x27mautic.dashboard.widget.created\x27);
            }
            \$passthroughVars[\x27flashes\x27] = \$this->getFlashContent();

            return new JsonResponse(\$passthroughVars);
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$form->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticDashboard/Widget/form.html.twig\x27,
        ]);
    }

    /**
     * edit widget and processes post data.
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function editAction(Request \$request, FormFactoryInterface \$formFactory, \$objectId)
    {
        \$model  = \$this->getModel(\x27dashboard\x27);
        \\assert(\$model instanceof DashboardModel);
        \$widget = \$model->getEntity(\$objectId);
        \$action = \$this->generateUrl(\x27mautic_dashboard_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);

        // get the user form factory
        \$form       = \$model->createForm(\$widget, \$formFactory, \$action);
        \$closeModal = false;
        \$valid      = false;
        // /Check for a submitted form and process it
        if (\$request->isMethod(Request::METHOD_POST)) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$closeModal = true;

                    // form is valid so process the data
                    \$model->saveEntity(\$widget);
                }
            } else {
                \$closeModal = true;
            }
        }

        if (\$closeModal) {
            // just close the modal
            \$passthroughVars = [
                \x27closeModal\x27    => 1,
                \x27mauticContent\x27 => \x27widget\x27,
            ];

            \$filter = \$model->getDefaultFilter();
            \$model->populateWidgetContent(\$widget, \$filter);

            if (\$valid && !\$cancelled) {
                \$passthroughVars[\x27upWidgetCount\x27] = 1;
                \$passthroughVars[\x27widgetHtml\x27]    = \$this->renderView(\x27@MauticDashboard/Widget/detail.html.twig\x27, [
                    \x27widget\x27 => \$widget,
                ]);
                \$passthroughVars[\x27widgetId\x27]     = \$widget->getId();
                \$passthroughVars[\x27widgetWidth\x27]  = \$widget->getWidth();
                \$passthroughVars[\x27widgetHeight\x27] = \$widget->getHeight();
            }

            return new JsonResponse(\$passthroughVars);
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$form->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticDashboard/Widget/form.html.twig\x27,
        ]);
    }

    /**
     * Deletes entity if exists.
     *
     * @param int \$objectId
     */
    public function deleteAction(Request \$request, \$objectId): Response
    {
        if (!\$request->isXmlHttpRequest()) {
            throw new BadRequestHttpException();
        }

        \$flashes = [];
        \$success = 0;

        /** @var DashboardModel \$model */
        \$model  = \$this->getModel(\x27dashboard\x27);
        \$entity = \$model->getEntity(\$objectId);

        if (\$entity) {
            \$model->deleteEntity(\$entity);
            \$name      = \$entity->getName();
            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$name,
                    \x27%id%\x27   => \$objectId,
                ],
            ];
            \$success = 1;
        } else {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.api.client.error.notfound\x27,
                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
            ];
        }

        return \$this->postActionRedirect(
            [
                \x27success\x27 => \$success,
                \x27flashes\x27 => \$flashes,
            ]
        );
    }

    /**
     * Saves the widgets of current user into a json and stores it for later as a file.
     *
     * @return Response
     */
    public function saveAction(Request \$request)
    {
        // Accept only AJAX POST requests because those are check for CSRF tokens
        if (!\$request->isMethod(Request::METHOD_POST) || !\$request->isXmlHttpRequest()) {
            return \$this->accessDenied();
        }

        \$name = \$this->getNameFromRequest(\$request);

        /** @var DashboardModel \$dashboardModel */
        \$dashboardModel = \$this->getModel(\x27dashboard\x27);
        try {
            \$dashboardModel->saveSnapshot(\$name);
            \$type = \x27notice\x27;
            \$msg  = \$this->translator->trans(\x27mautic.dashboard.notice.save\x27, [
                \x27%name%\x27    => \$name,
                \x27%viewUrl%\x27 => \$this->generateUrl(
                    \x27mautic_dashboard_action\x27,
                    [
                        \x27objectAction\x27 => \x27import\x27,
                    ]
                ),
            ], \x27flashes\x27);
        } catch (IOException \$e) {
            \$type = \x27error\x27;
            \$msg  = \$this->translator->trans(\x27mautic.dashboard.error.save\x27, [
                \x27%msg%\x27 => \$e->getMessage(),
            ], \x27flashes\x27);
        }

        return \$this->postActionRedirect(
            [
                \x27flashes\x27 => [
                    [
                        \x27type\x27 => \$type,
                        \x27msg\x27  => \$msg,
                    ],
                ],
            ]
        );
    }

    /**
     * Exports the widgets of current user into a json file and downloads it.
     */
    public function exportAction(Request \$request): JsonResponse
    {
        \$dashboardModel = \$this->getModel(\x27dashboard\x27);
        \\assert(\$dashboardModel instanceof DashboardModel);
        \$filename = InputHelper::filename(\$this->getNameFromRequest(\$request), \x27json\x27);
        \$response = new JsonResponse(\$dashboardModel->toArray(\$filename));
        \$response->setEncodingOptions(\$response->getEncodingOptions() | JSON_PRETTY_PRINT);
        \$response->headers->set(\x27Content-Type\x27, \x27application/force-download\x27);
        \$response->headers->set(\x27Content-Type\x27, \x27application/octet-stream\x27);
        \$response->headers->set(\x27Content-Disposition\x27, \x27attachment; filename=\"\x27.\$filename.\x27\"\x27);
        \$response->headers->set(\x27Expires\x27, \x270\x27);
        \$response->headers->set(\x27Cache-Control\x27, \x27must-revalidate\x27);
        \$response->headers->set(\x27Pragma\x27, \x27public\x27);

        return \$response;
    }

    /**
     * Exports the widgets of current user into a json file.
     */
    public function deleteDashboardFileAction(Request \$request, PathsHelper \$pathsHelper): RedirectResponse
    {
        \$file = \$request->get(\x27file\x27);

        \$parts = explode(\x27.\x27, \$file);
        \$type  = array_shift(\$parts);
        \$name  = implode(\x27.\x27, \$parts);

        \$dir  = \$pathsHelper->getSystemPath(\"dashboard.\$type\");
        \$path = \$dir.\x27/\x27.\$name.\x27.json\x27;

        if (file_exists(\$path) && is_writable(\$path)) {
            unlink(\$path);
        }

        return \$this->redirectToRoute(\x27mautic_dashboard_action\x27, [\x27objectAction\x27 => \x27import\x27]);
    }

    /**
     * Applies dashboard layout.
     *
     * @param string|null \$file
     */
    public function applyDashboardFileAction(Request \$request, PathsHelper \$pathsHelper, RouterInterface \$urlGenerator, \$file = null): RedirectResponse
    {
        if (!\$file) {
            \$file = \$request->get(\x27file\x27);
        }

        \$parts = explode(\x27.\x27, \$file);
        \$type  = array_shift(\$parts);
        \$name  = implode(\x27.\x27, \$parts);

        \$dir  = \$pathsHelper->getSystemPath(\"dashboard.\$type\");
        \$path = \$dir.\x27/\x27.\$name.\x27.json\x27;

        if (!file_exists(\$path) || !is_readable(\$path)) {
            \$this->addFlashMessage(\x27mautic.dashboard.upload.filenotfound\x27, [], \x27error\x27, \x27validators\x27);

            return \$this->redirectToRoute(\x27mautic_dashboard_action\x27, [\x27objectAction\x27 => \x27import\x27]);
        }

        \$widgets = json_decode(file_get_contents(\$path), true);
        if (isset(\$widgets[\x27widgets\x27])) {
            \$widgets = \$widgets[\x27widgets\x27];
        }

        if (\$widgets) {
            /** @var DashboardModel \$model */
            \$model = \$this->getModel(\x27dashboard\x27);

            \$model->clearDashboardCache();

            \$currentWidgets = \$model->getWidgets();

            if (count(\$currentWidgets)) {
                foreach (\$currentWidgets as \$widget) {
                    \$model->deleteEntity(\$widget);
                }
            }

            \$filter = \$model->getDefaultFilter();
            foreach (\$widgets as \$widget) {
                \$widget = \$model->populateWidgetEntity(\$widget);
                \$model->saveEntity(\$widget);
            }
        }

        return \$this->redirect(\$urlGenerator->generate(\x27mautic_dashboard_index\x27));
    }

    public function importAction(Request \$request, FormFactoryInterface \$formFactory, PathsHelper \$pathsHelper): Response
    {
        \$preview = \$request->get(\x27preview\x27);

        /** @var DashboardModel \$model */
        \$model = \$this->getModel(\x27dashboard\x27);

        \$directories = [
            \x27user\x27   => \$pathsHelper->getSystemPath(\x27dashboard.user\x27),
            \x27global\x27 => \$pathsHelper->getSystemPath(\x27dashboard.global\x27),
        ];

        \$action = \$this->generateUrl(\x27mautic_dashboard_action\x27, [\x27objectAction\x27 => \x27import\x27]);
        \$form   = \$formFactory->create(UploadType::class, [], [\x27action\x27 => \$action]);

        if (\$request->isMethod(Request::METHOD_POST)) {
            if (!\$this->isFormCancelled(\$form)) {
                if (\$this->isFormValid(\$form)) {
                    \$fileData = \$form[\x27file\x27]->getData();
                    if (!empty(\$fileData)) {
                        \$extension = pathinfo(\$fileData->getClientOriginalName(), PATHINFO_EXTENSION);
                        if (\x27json\x27 === \$extension) {
                            \$fileData->move(\$directories[\x27user\x27], \$fileData->getClientOriginalName());
                        } else {
                            \$form->addError(
                                new FormError(
                                    \$this->translator->trans(\x27mautic.core.not.allowed.file.extension\x27, [\x27%extension%\x27 => \$extension], \x27validators\x27)
                                )
                            );
                        }
                    } else {
                        \$form->addError(
                            new FormError(
                                \$this->translator->trans(\x27mautic.dashboard.upload.filenotfound\x27, [], \x27validators\x27)
                            )
                        );
                    }
                }
            }
        }

        \$dashboardFiles = [\x27user\x27 => [], \x27gobal\x27 => []];
        \$dashboards     = [];

        if (is_readable(\$directories[\x27user\x27])) {
            // User specific layouts
            chdir(\$directories[\x27user\x27]);
            \$dashboardFiles[\x27user\x27] = glob(\x27*.json\x27);
        }

        if (is_readable(\$directories[\x27global\x27])) {
            // Global dashboards
            chdir(\$directories[\x27global\x27]);
            \$dashboardFiles[\x27global\x27] = glob(\x27*.json\x27);
        }

        foreach (\$dashboardFiles as \$type => \$dirDashboardFiles) {
            \$tempDashboard = [];
            foreach (\$dirDashboardFiles as \$dashId => \$dashboard) {
                \$dashboard = str_replace(\x27.json\x27, \x27\x27, \$dashboard);
                \$config    = json_decode(
                    file_get_contents(\$directories[\$type].\x27/\x27.\$dirDashboardFiles[\$dashId]),
                    true
                );

                // Check for name, description, etc
                \$tempDashboard[\$dashboard] = [
                    \x27type\x27        => \$type,
                    \x27name\x27        => \$config[\x27name\x27] ?? \$dashboard,
                    \x27description\x27 => \$config[\x27description\x27] ?? \x27\x27,
                    \x27widgets\x27     => \$config[\x27widgets\x27] ?? \$config,
                ];
            }

            // Sort by name
            uasort(\$tempDashboard,
                fn (\$a, \$b): int => strnatcasecmp(\$a[\x27name\x27], \$b[\x27name\x27])
            );

            \$dashboards = array_merge(
                \$dashboards,
                \$tempDashboard
            );
        }

        if (\$preview && isset(\$dashboards[\$preview])) {
            // @todo check is_writable
            \$widgets = \$dashboards[\$preview][\x27widgets\x27];
            \$filter  = \$model->getDefaultFilter();
            \$model->populateWidgetsContent(\$widgets, \$filter);
        } else {
            \$widgets = [];
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27       => \$form->createView(),
                    \x27dashboards\x27 => \$dashboards,
                    \x27widgets\x27    => \$widgets,
                    \x27preview\x27    => \$preview,
                ],
                \x27contentTemplate\x27 => \x27@MauticDashboard/Dashboard/import.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_dashboard_index\x27,
                    \x27mauticContent\x27 => \x27dashboardImport\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_dashboard_action\x27,
                        [
                            \x27objectAction\x27 => \x27import\x27,
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Gets name from request and defaults it to the timestamp if not provided.
     *
     * @throws \\Exception
     */
    private function getNameFromRequest(Request \$request): string
    {
        return \$request->get(\x27name\x27, (new \\DateTime())->format(\x27Y-m-dTH:i:s\x27));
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
        return "@bundles/DashboardBundle/Controller/DashboardController.php";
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
        return new Source("", "@bundles/DashboardBundle/Controller/DashboardController.php", "/var/www/html/mautic/app/bundles/DashboardBundle/Controller/DashboardController.php");
    }
}
