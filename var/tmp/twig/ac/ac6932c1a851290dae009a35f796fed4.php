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

/* @bundles/ReportBundle/Controller/ReportController.php */
class __TwigTemplate_68ad6bdd428d11dc5fda71dd5a05df56 extends Template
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

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\EventListener\\ReportSubscriber;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\ReportBundle\\Crate\\ReportDataResult;
use Mautic\\ReportBundle\\Entity\\Report;
use Mautic\\ReportBundle\\Form\\Type\\DynamicFiltersType;
use Mautic\\ReportBundle\\Model\\ExportResponse;
use Mautic\\ReportBundle\\Model\\ReportModel;
use Mautic\\ReportBundle\\Scheduler\\Model\\FileHandler;
use Symfony\\Component\\HttpFoundation;
use Symfony\\Component\\HttpFoundation\\BinaryFileResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\ResponseHeaderBag;

class ReportController extends FormController
{
    /**
     * @param int \$page
     *
     * @return HttpFoundation\\JsonResponse|HttpFoundation\\RedirectResponse|Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$page = 1)
    {
        /* @type \\Mautic\\ReportBundle\\Model\\ReportModel \$model */
        \$model = \$this->getModel(\x27report\x27);

        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27report:reports:viewown\x27,
                \x27report:reports:viewother\x27,
                \x27report:reports:create\x27,
                \x27report:reports:editown\x27,
                \x27report:reports:editother\x27,
                \x27report:reports:deleteown\x27,
                \x27report:reports:deleteother\x27,
                \x27report:reports:publishown\x27,
                \x27report:reports:publishother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27report:reports:viewown\x27] && !\$permissions[\x27report:reports:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$pageHelper        = \$pageHelperFactory->make(\x27mautic.report\x27, \$page);

        \$limit  = \$pageHelper->getLimit();
        \$start  = \$pageHelper->getStart();
        \$search = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.report.filter\x27, \x27\x27));
        \$filter = [\x27string\x27 => \$search, \x27force\x27 => []];
        \$request->getSession()->set(\x27mautic.report.filter\x27, \$search);

        if (!\$permissions[\x27report:reports:viewother\x27]) {
            \$filter[\x27force\x27][] = [\x27column\x27 => \x27r.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()];
        }

        if (!\$this->security->isAdmin()) {
            \$filter[\x27force\x27][] = [\x27column\x27 => \x27r.source\x27, \x27expr\x27 => \x27neq\x27, \x27value\x27 => ReportSubscriber::CONTEXT_AUDIT_LOG];
        }

        \$orderBy    = \$request->getSession()->get(\x27mautic.report.orderby\x27, \x27r.dateModified\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.report.orderbydir\x27, \$this->getDefaultOrderDirection());

        \$reports    = \$model->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$count = count(\$reports);
        if (\$count && \$count < (\$start + 1)) {
            \$lastPage  = \$pageHelper->countPage(\$count);
            \$returnUrl = \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$lastPage]);
            \$pageHelper->rememberPage(\$lastPage);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_report_index\x27,
                        \x27mauticContent\x27 => \x27report\x27,
                    ],
                ]
            );
        }

        \$pageHelper->rememberPage(\$page);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27searchValue\x27 => \$search,
                    \x27items\x27       => \$reports,
                    \x27totalItems\x27  => \$count,
                    \x27page\x27        => \$page,
                    \x27limit\x27       => \$limit,
                    \x27permissions\x27 => \$permissions,
                    \x27model\x27       => \$model,
                    \x27tmpl\x27        => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27security\x27    => \$this->security,
                ],
                \x27contentTemplate\x27 => \x27@MauticReport/Report/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_report_index\x27,
                    \x27mauticContent\x27 => \x27report\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$page]),
                ],
            ]
        );
    }

    /**
     * @param int \$objectId
     */
    public function cloneAction(ReportModel \$model, Request \$request, \$objectId): Response
    {
        \$entity = \$model->getEntity(\$objectId);

        if (\$entity) {
            if (!\$this->security->isGranted(\x27report:reports:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27report:reports:viewown\x27,
                    \x27report:reports:viewother\x27,
                    \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }

            \$entity = clone \$entity;
            \$entity->setId(null);
            \$entity->setIsPublished(false);
        }

        return \$this->newAction(\$model, \$request, \$entity);
    }

    /**
     * Deletes the entity.
     *
     * @return array<string, string|array<string, string>>|bool|HttpFoundation\\JsonResponse|HttpFoundation\\RedirectResponse|Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.report.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_report_index\x27,
                \x27mauticContent\x27 => \x27report\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27report\x27);
            \\assert(\$model instanceof ReportModel);
            \$entity = \$model->getEntity(\$objectId);

            \$check = \$this->checkEntityAccess(
                \$postActionVars,
                \$entity,
                \$objectId,
                [\x27report:reports:deleteown\x27, \x27report:reports:deleteother\x27],
                \$model,
                \x27report\x27
            );
            if (true !== \$check) {
                return \$check;
            }

            \$model->deleteEntity(\$entity);

            \$identifier = \$this->translator->trans(\$entity->getName());
            \$flashes[]  = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$identifier,
                    \x27%id%\x27   => \$objectId,
                ],
            ];
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(
                \$postActionVars,
                [
                    \x27flashes\x27 => \$flashes,
                ]
            )
        );
    }

    /**
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.report.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_report_index\x27,
                \x27mauticContent\x27 => \x27report\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27report\x27);
            \\assert(\$model instanceof ReportModel);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.report.report.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27report:reports:deleteown\x27,
                    \x27report:reports:deleteother\x27,
                    \$entity->getCreatedBy()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27report\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.report.report.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$entities),
                    ],
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(
                \$postActionVars,
                [
                    \x27flashes\x27 => \$flashes,
                ]
            )
        );
    }

    /**
     * Generates edit form and processes post data.
     *
     * @param int  \$objectId   Item ID
     * @param bool \$ignorePost Flag to ignore POST data
     *
     * @return HttpFoundation\\JsonResponse|HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false)
    {
        \$model = \$this->getModel(\x27report\x27);
        \\assert(\$model instanceof ReportModel);
        \$entity  = \$model->getEntity(\$objectId);
        \$session = \$request->getSession();
        \$page    = \$session->get(\x27mautic.report.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_report_index\x27,
                \x27mauticContent\x27 => \x27report\x27,
            ],
        ];

        // not found
        \$check = \$this->checkEntityAccess(
            \$postActionVars,
            \$entity,
            \$objectId,
            [\x27report:reports:viewown\x27, \x27report:reports:viewother\x27],
            \$model,
            \x27report\x27
        );
        if (true !== \$check) {
            return \$check;
        }

        // Create the form
        \$action = \$this->generateUrl(\x27mautic_report_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                // Columns have to be reset in order for Symfony to honor the new submitted order
                \$oldColumns = \$entity->getColumns();
                \$entity->setColumns([]);
                \$oldSchedule = \$entity->isScheduled() ? \$entity->getSchedule() : null;

                \$newSchedule[\x27schedule_unit\x27]            = \$request->request->all()[\x27report\x27][\x27scheduleUnit\x27];
                \$newSchedule[\x27schedule_day\x27]             = \$request->request->all()[\x27report\x27][\x27scheduleDay\x27];
                \$newSchedule[\x27schedule_month_frequency\x27] = \$request->request->all()[\x27report\x27][\x27scheduleMonthFrequency\x27];

                if (\$oldSchedule != \$newSchedule) {
                    \$entity->setHasScheduleChanged(true);
                }

                \$oldGraphs = \$entity->getGraphs();
                \$entity->setGraphs([]);
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.updated\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_report_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_report_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ]
                            ),
                        ]
                    );

                    \$returnUrl = \$this->generateUrl(
                        \x27mautic_report_view\x27,
                        [
                            \x27objectId\x27 => \$entity->getId(),
                        ]
                    );
                    \$viewParams = [\x27objectId\x27 => \$entity->getId()];
                    \$template   = \x27Mautic\\ReportBundle\\Controller\\ReportController::viewAction\x27;
                } else {
                    // reset old columns
                    \$entity->setColumns(\$oldColumns);
                    \$entity->setGraphs(\$oldGraphs);
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$entity);

                \$returnUrl  = \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$page]);
                \$viewParams = [\x27report\x27 => \$page];
                \$template   = \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                // Clear session items in case columns changed
                \$session->remove(\x27mautic.report.\x27.\$entity->getId().\x27.orderby\x27);
                \$session->remove(\x27mautic.report.\x27.\$entity->getId().\x27.orderbydir\x27);

                return \$this->postActionRedirect(
                    array_merge(
                        \$postActionVars,
                        [
                            \x27returnUrl\x27       => \$returnUrl,
                            \x27viewParameters\x27  => \$viewParams,
                            \x27contentTemplate\x27 => \$template,
                        ]
                    )
                );
            } elseif (\$valid) {
                // Rebuild the form for updated columns
                \$form = \$model->createForm(\$entity, \$this->formFactory, \$action);
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27report\x27 => \$entity,
                    \x27form\x27   => \$form->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticReport/Report/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_report_index\x27,
                    \x27mauticContent\x27 => \x27report\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_report_action\x27,
                        [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]
                    ),
                ],
            ]
        );
    }

    public function newAction(ReportModel \$model, Request \$request, ?Report \$entity = null): Response
    {
        if (!\$this->security->isGranted(\x27report:reports:create\x27)) {
            return \$this->accessDenied();
        }

        if (!\$entity instanceof Report) {
            \$entity = \$model->getEntity();
        }

        \$session = \$request->getSession();
        \$page    = \$session->get(\x27mautic.report.page\x27, 1);

        \$action = \$this->generateUrl(\x27mautic_report_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (Request::METHOD_POST === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$entity);

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.created\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_report_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_report_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ]
                            ),
                        ]
                    );

                    if (!\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        // return edit view so that all the session stuff is loaded
                        return \$this->editAction(\$request, \$entity->getId(), true);
                    }

                    \$viewParameters = [\x27objectId\x27 => \$entity->getId()];
                    \$returnUrl      = \$this->generateUrl(\x27mautic_report_view\x27, \$viewParameters);
                    \$template       = \x27Mautic\\ReportBundle\\Controller\\ReportController::viewAction\x27;
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_report_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                        \x27passthroughVars\x27 => [
                            \x27activeLink\x27    => \x27#mautic_report_index\x27,
                            \x27mauticContent\x27 => \x27report\x27,
                        ],
                    ]
                );
            }
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27report\x27 => \$entity,
                    \x27form\x27   => \$form->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticReport/Report/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_report_index\x27,
                    \x27mauticContent\x27 => \x27report\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_report_action\x27,
                        [
                            \x27objectAction\x27 => \x27new\x27,
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Shows a report.
     *
     * @param int \$objectId   Report ID
     * @param int \$reportPage
     *
     * @return HttpFoundation\\JsonResponse|Response
     */
    public function viewAction(Request \$request, \$objectId, \$reportPage = 1)
    {
        \$model = \$this->getModel(\x27report\x27);
        \\assert(\$model instanceof ReportModel);
        \$entity   = \$model->getEntity(\$objectId);
        \$security = \$this->security;

        if (null === \$entity) {
            \$page = \$request->getSession()->get(\x27mautic.report.page\x27, 1);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$page]),
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_report_index\x27,
                        \x27mauticContent\x27 => \x27report\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.report.report.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$security->hasEntityAccess(\x27report:reports:viewown\x27, \x27report:reports:viewother\x27, \$entity->getCreatedBy())) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$mysqlFormat = \x27Y-m-d\x27;
        \$session     = \$request->getSession();

        // Init the forms
        \$action = \$this->generateUrl(\x27mautic_report_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);

        // Get the date range filter values from the request of from the session
        \$dateRangeValues = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];

        if (!empty(\$dateRangeValues[\x27date_from\x27])) {
            \$from = new \\DateTime(\$dateRangeValues[\x27date_from\x27]);
            \$session->set(\x27mautic.report.date.from\x27, \$from->format(\$mysqlFormat));
        } elseif (\$fromDate = \$session->get(\x27mautic.report.date.from\x27)) {
            \$dateRangeValues[\x27date_from\x27] = \$fromDate;
        }
        if (!empty(\$dateRangeValues[\x27date_to\x27])) {
            \$to = new \\DateTime(\$dateRangeValues[\x27date_to\x27]);
            \$session->set(\x27mautic.report.date.to\x27, \$to->format(\$mysqlFormat));
        } elseif (\$toDate = \$session->get(\x27mautic.report.date.to\x27)) {
            \$dateRangeValues[\x27date_to\x27] = \$toDate;
        }

        \$dateRangeForm = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);
        if (\x27POST\x27 === \$request->getMethod() && \$request->request->has(\x27daterange\x27)) {
            if (\$this->isFormValid(\$dateRangeForm)) {
                \$to                         = new \\DateTime(\$dateRangeForm[\x27date_to\x27]->getData());
                \$dateRangeValues[\x27date_to\x27] = \$to->format(\$mysqlFormat);
                \$session->set(\x27mautic.report.date.to\x27, \$dateRangeValues[\x27date_to\x27]);

                \$from                         = new \\DateTime(\$dateRangeForm[\x27date_from\x27]->getData());
                \$dateRangeValues[\x27date_from\x27] = \$from->format(\$mysqlFormat);
                \$session->set(\x27mautic.report.date.from\x27, \$dateRangeValues[\x27date_from\x27]);
            }
        }

        // Setup dynamic filters
        \$filterDefinitions = \$model->getFilterList(\$entity->getSource());
        /** @var array \$dynamicFilters */
        \$dynamicFilters = \$session->get(\x27mautic.report.\x27.\$objectId.\x27.filters\x27, []);
        \$filterSettings = [];

        if (count(\$dynamicFilters) > 0 && count(\$entity->getFilters()) > 0) {
            foreach (\$entity->getFilters() as \$filter) {
                foreach (\$dynamicFilters as \$dfcol => \$dfval) {
                    if (1 === \$filter[\x27dynamic\x27] && \$filter[\x27column\x27] === \$dfcol) {
                        \$dynamicFilters[\$dfcol][\x27expr\x27] = \$filter[\x27condition\x27];
                        break;
                    }
                }
            }
        }

        foreach (\$dynamicFilters as \$filter) {
            \$filterSettings[\$filterDefinitions->definitions[\$filter[\x27column\x27]][\x27alias\x27]] = \$filter[\x27value\x27];
        }

        foreach (\$entity->getFilters() as \$filter) {
            if (!isset(\$filter[\x27dynamic\x27]) || 1 !== \$filter[\x27dynamic\x27]) {
                continue;
            }

            \$column     = \$filter[\x27column\x27] ?? null;
            \$definition = (null !== \$column) ? (\$filterDefinitions->definitions[\$column] ?? []) : [];
            \$alias      = \$definition[\x27alias\x27] ?? null;

            if (null === \$alias || isset(\$filterSettings[\$alias])) {
                continue;
            }

            \$value = \$filter[\x27value\x27] ?? null;
            if (\x27\x27 === \$value || null === \$value) {
                \$default = \$definition[\x27defaultValue\x27] ?? null;
                if (\x27\x27 !== \$default && null !== \$default) {
                    \$value = \$default;
                }
            }

            if (\x27\x27 !== \$value && null !== \$value) {
                \$filterSettings[\$alias] = \$value;
            }
        }

        \$dynamicFilterForm = \$this->formFactory->create(
            DynamicFiltersType::class,
            \$filterSettings,
            [
                \x27action\x27            => \$action,
                \x27report\x27            => \$entity,
                \x27filterDefinitions\x27 => \$filterDefinitions,
            ]
        );

        \$reportData = \$model->getReportData(
            \$entity,
            \$this->formFactory,
            [
                \x27dynamicFilters\x27 => \$dynamicFilters,
                \x27paginate\x27       => true,
                \x27reportPage\x27     => \$reportPage,
                \x27dateFrom\x27       => new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
                \x27dateTo\x27         => new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
            ]
        );

        \$reportDataResult = new ReportDataResult(\$reportData);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27data\x27             => \$reportData[\x27data\x27],
                    \x27columns\x27          => \$reportData[\x27columns\x27],
                    \x27dataColumns\x27      => \$reportData[\x27dataColumns\x27],
                    \x27totalResults\x27     => \$reportData[\x27totalResults\x27],
                    \x27debug\x27            => \$reportData[\x27debug\x27],
                    \x27report\x27           => \$entity,
                    \x27reportPage\x27       => \$reportPage,
                    \x27graphs\x27           => \$reportData[\x27graphs\x27],
                    \x27reportDataResult\x27 => \$reportDataResult,
                    \x27tmpl\x27             => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27limit\x27            => \$reportData[\x27limit\x27],
                    \x27permissions\x27      => \$security->isGranted(
                        [
                            \x27report:reports:viewown\x27,
                            \x27report:reports:viewother\x27,
                            \x27report:reports:create\x27,
                            \x27report:reports:editown\x27,
                            \x27report:reports:editother\x27,
                            \x27report:reports:deleteown\x27,
                            \x27report:reports:deleteother\x27,
                        ],
                        \x27RETURN_ARRAY\x27
                    ),
                    \x27dateRangeForm\x27          => \$dateRangeForm->createView(),
                    \x27dynamicFilterForm\x27      => \$dynamicFilterForm->createView(),
                    \x27enableExportPermission\x27 => \$this->security->isAdmin() || \$this->security->isGranted(\x27report:export:enable\x27, \x27MATCH_ONE\x27),
                    \x27baseUrl\x27                => \$this->generateUrl(
                        \x27mautic_report_view\x27,
                        [
                            \x27objectId\x27   => \$objectId,
                            \x27reportPage\x27 => \$reportPage,
                        ]
                    ),
                ],
                \x27contentTemplate\x27 => \$reportData[\x27contentTemplate\x27],
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_report_index\x27,
                    \x27mauticContent\x27 => \x27report\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_report_view\x27,
                        [
                            \x27objectId\x27   => \$entity->getId(),
                            \x27reportPage\x27 => \$reportPage,
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Checks access to an entity.
     *
     * @param array<mixed> \$postActionVars
     * @param array<mixed> \$permissions
     *
     * @return array<string, string|array<string, string>>|bool|HttpFoundation\\JsonResponse|HttpFoundation\\RedirectResponse|Response
     */
    private function checkEntityAccess(array \$postActionVars, ?Report \$entity, int \$objectId, array \$permissions, ReportModel \$model, string \$modelName)
    {
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.report.report.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->hasEntityAccess(\$permissions[0], \$permissions[1], \$entity->getCreatedBy())) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \$modelName);
        }

        return true;
    }

    /**
     * @param int    \$objectId
     * @param string \$format
     *
     * @return Response
     *
     * @throws \\Exception
     */
    public function exportAction(Request \$request, \$objectId, \$format = \x27csv\x27)
    {
        /** @var ReportModel \$model */
        \$model    = \$this->getModel(\x27report\x27);
        \$entity   = \$model->getEntity(\$objectId);
        \$security = \$this->security;

        if (null === \$entity) {
            \$page = \$request->getSession()->get(\x27mautic.report.page\x27, 1);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_report_index\x27, [\x27page\x27 => \$page]),
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\ReportBundle\\Controller\\ReportController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_report_index\x27,
                        \x27mauticContent\x27 => \x27report\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.report.report.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$security->hasEntityAccess(\x27report:reports:viewown\x27, \x27report:reports:viewother\x27, \$entity->getCreatedBy())) {
            return \$this->accessDenied();
        } elseif (!\$this->security->isAdmin() && !\$this->security->isGranted(\x27report:export:enable\x27, \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$session  = \$request->getSession();
        \$fromDate = \$session->get(\x27mautic.report.date.from\x27, (new \\DateTime(\x27-30 days\x27))->format(\x27Y-m-d\x27));
        \$toDate   = \$session->get(\x27mautic.report.date.to\x27, (new \\DateTime())->format(\x27Y-m-d\x27));

        \$date    = (new DateTimeHelper())->toLocalString();
        \$name    = str_replace(\x27 \x27, \x27_\x27, \$date).\x27_\x27.InputHelper::alphanum(\$entity->getName(), false, \x27-\x27);
        \$options = [\x27dateFrom\x27 => new \\DateTime(\$fromDate), \x27dateTo\x27 => new \\DateTime(\$toDate)];

        \$dynamicFilters            = \$session->get(\x27mautic.report.\x27.\$objectId.\x27.filters\x27, []);
        \$options[\x27dynamicFilters\x27] = \$dynamicFilters;

        if (\x27csv\x27 === \$format) {
            \$response = new HttpFoundation\\StreamedResponse(
                function () use (\$model, \$entity, \$format, \$options): void {
                    \$options[\x27paginate\x27]        = true;
                    \$options[\x27ignoreGraphData\x27] = true;
                    \$options[\x27limit\x27]           = (int) \$this->coreParametersHelper->get(\x27report_export_batch_size\x27, 1000);
                    \$options[\x27page\x27]            = 1;
                    \$handle                     = fopen(\x27php://output\x27, \x27r+\x27);
                    \$batchTotals                = [];
                    \$batchDataSize              = 0;
                    do {
                        \$reportData = \$model->getReportData(\$entity, null, \$options);

                        // Calculate number of pages only once
                        if (1 === \$options[\x27page\x27]) {
                            \$totalPages = (int) ceil(\$reportData[\x27totalResults\x27] / \$options[\x27limit\x27]);
                        }

                        // Build the data rows
                        \$isLastBatch      = (isset(\$totalPages) && \$totalPages === \$options[\x27page\x27]);
                        \$reportDataResult = new ReportDataResult(\$reportData, \$batchTotals, \$batchDataSize, \$isLastBatch);

                        // Store batch totals and size
                        \$batchTotals = \$reportDataResult->getTotals();
                        \$batchDataSize += \$reportDataResult->getDataCount();

                        // Note this so that it\x27s not recalculated on each batch
                        \$options[\x27totalResults\x27] = \$reportData[\x27totalResults\x27];

                        \$model->exportResults(\$format, \$entity, \$reportDataResult, \$handle, \$options[\x27page\x27]);
                        ++\$options[\x27page\x27];
                    } while (!empty(\$reportData[\x27data\x27]));

                    fclose(\$handle);
                }
            );
            \$fileName = \$name.\x27.\x27.\$format;
            ExportResponse::setResponseHeaders(\$response, \$fileName);
        } else {
            if (\x27xlsx\x27 === \$format) {
                \$options[\x27ignoreGraphData\x27] = true;
            }
            \$reportData       = \$model->getReportData(\$entity, null, \$options);
            \$reportDataResult = new ReportDataResult(\$reportData);
            \$response         = \$model->exportResults(\$format, \$entity, \$reportDataResult);
        }

        return \$response;
    }

    /**
     * @param int    \$reportId
     * @param string \$format
     *
     * @return BinaryFileResponse
     *
     * @throws \\Exception
     */
    public function downloadAction(FileHandler \$fileHandler, \$reportId, \$format = \x27csv\x27)
    {
        if (\x27csv\x27 !== \$format) {
            throw new \\Exception(\$this->translator->trans(\x27mautic.format.invalid\x27, [\x27%format%\x27 => \$format, \x27%validFormats%\x27 => \x27csv\x27]));
        }

        /** @var ReportModel \$model */
        \$model = \$this->getModel(\x27report\x27);

        /** @var Report \$report */
        \$report = \$model->getEntity(\$reportId);

        /** @var \\Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions \$security */
        \$security = \$this->security;

        if (empty(\$report)) {
            return \$this->notFound(\$this->translator->trans(\x27mautic.report.notfound\x27, [\x27%id%\x27 => \$reportId]));
        }

        if (!\$security->hasEntityAccess(\x27report:reports:viewown\x27, \x27report:reports:viewother\x27, \$report->getCreatedBy())) {
            return \$this->accessDenied();
        }

        if (!\$fileHandler->compressedCsvFileForReportExists(\$report)) {
            if (\$report->isScheduled()) {
                \$message = \x27mautic.report.download.missing\x27;
            } else {
                \$message = \x27mautic.report.download.missing.but.scheduled\x27;
                \$report->setAsScheduledNow(\$this->user->getEmail());
                \$model->saveEntity(\$report);
            }

            return \$this->notFound(\$this->translator->trans(\$message, [\x27%id%\x27 => \$reportId]));
        }

        \$response = new BinaryFileResponse(\$fileHandler->getPathToCompressedCsvFileForReport(\$report));

        \$response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, \"report-{\$report->getId()}.zip\");

        return \$response;
    }

    protected function getDefaultOrderDirection(): string
    {
        return \x27DESC\x27;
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
        return "@bundles/ReportBundle/Controller/ReportController.php";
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
        return new Source("", "@bundles/ReportBundle/Controller/ReportController.php", "/var/www/html/mautic/app/bundles/ReportBundle/Controller/ReportController.php");
    }
}
