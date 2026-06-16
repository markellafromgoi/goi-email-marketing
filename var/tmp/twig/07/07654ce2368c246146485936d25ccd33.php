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

/* @bundles/DynamicContentBundle/Controller/DynamicContentController.php */
class __TwigTemplate_da25d0b4ab27e28a790dc7c80acc8fc4 extends Template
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

namespace Mautic\\DynamicContentBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\DynamicContentBundle\\Model\\DynamicContentModel;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\PageBundle\\Model\\TrackableModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class DynamicContentController extends FormController
{
    protected function getPermissions(): array
    {
        return (array) \$this->security->isGranted(
            [
                \x27dynamiccontent:dynamiccontents:viewown\x27,
                \x27dynamiccontent:dynamiccontents:viewother\x27,
                \x27dynamiccontent:dynamiccontents:create\x27,
                \x27dynamiccontent:dynamiccontents:editown\x27,
                \x27dynamiccontent:dynamiccontents:editother\x27,
                \x27dynamiccontent:dynamiccontents:deleteown\x27,
                \x27dynamiccontent:dynamiccontents:deleteother\x27,
                \x27dynamiccontent:dynamiccontents:publishown\x27,
                \x27dynamiccontent:dynamiccontents:publishother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );
    }

    public function indexAction(Request \$request, \$page = 1)
    {
        \$model = \$this->getModel(\x27dynamicContent\x27);

        \$permissions = \$this->getPermissions();

        if (!\$permissions[\x27dynamiccontent:dynamiccontents:viewown\x27] && !\$permissions[\x27dynamiccontent:dynamiccontents:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$limit = \$request->getSession()->get(\x27mautic.dynamicContent.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        // fetch
        \$search = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.dynamicContent.filter\x27, \x27\x27));
        \$request->getSession()->set(\x27mautic.dynamicContent.filter\x27, \$search);

        \$filter = [
            \x27string\x27 => \$search,
            \x27force\x27  => [
                [\x27column\x27 => \x27e.variantParent\x27, \x27expr\x27 => \x27isNull\x27],
                [\x27column\x27 => \x27e.translationParent\x27, \x27expr\x27 => \x27isNull\x27],
            ],
        ];

        \$orderBy    = \$request->getSession()->get(\x27mautic.dynamicContent.orderby\x27, \x27e.name\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.dynamicContent.orderbydir\x27, \x27DESC\x27);

        \$entities = \$model->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        // set what page currently on so that we can return here after form submission/cancellation
        \$request->getSession()->set(\x27mautic.dynamicContent.page\x27, \$page);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        // retrieve a list of categories
        \$pageModel  = \$this->getModel(\x27page\x27);
        \\assert(\$pageModel instanceof PageModel);
        \$categories = \$pageModel->getLookupResults(\x27category\x27, \x27\x27, 0);

        return \$this->delegateView(
            [
                \x27contentTemplate\x27 => \x27@MauticDynamicContent/DynamicContent/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_dynamicContent_index\x27,
                    \x27mauticContent\x27 => \x27dynamicContent\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_dynamicContent_index\x27, [\x27page\x27 => \$page]),
                ],
                \x27viewParameters\x27 => [
                    \x27searchValue\x27 => \$search,
                    \x27items\x27       => \$entities,
                    \x27categories\x27  => \$categories,
                    \x27page\x27        => \$page,
                    \x27limit\x27       => \$limit,
                    \x27permissions\x27 => \$permissions,
                    \x27model\x27       => \$model,
                    \x27tmpl\x27        => \$tmpl,
                ],
            ]
        );
    }

    public function newAction(Request \$request, \$entity = null)
    {
        if (!\$this->security->isGranted(\x27dynamiccontent:dynamiccontents:create\x27)) {
            return \$this->accessDenied();
        }

        if (!\$entity instanceof DynamicContent) {
            \$entity = new DynamicContent();
        }

        \$model = \$this->getModel(\x27dynamicContent\x27);
        \\assert(\$model instanceof DynamicContentModel);
        \$method       = \$request->getMethod();
        \$page         = \$request->getSession()->get(\x27mautic.dynamicContent.page\x27, 1);
        \$retUrl       = \$this->generateUrl(\x27mautic_dynamicContent_index\x27, [\x27page\x27 => \$page]);
        \$action       = \$this->generateUrl(\x27mautic_dynamicContent_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$dwc          = \$request->request->all()[\x27dwc\x27] ?? [];
        \$updateSelect = \x27POST\x27 === \$method
            ? (\$dwc[\x27updateSelect\x27] ?? false)
            : \$request->get(\x27updateSelect\x27, false);
        \$form         = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27update_select\x27 => \$updateSelect]);

        if (Request::METHOD_POST === \$method) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$model->saveEntity(\$entity);

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.created\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_dynamicContent_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_dynamicContent_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ]
                            ),
                        ]
                    );

                    if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        \$viewParameters = [
                            \x27objectAction\x27 => \x27view\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ];
                        \$retUrl   = \$this->generateUrl(\x27mautic_dynamicContent_action\x27, \$viewParameters);
                        \$template = \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::viewAction\x27;
                    } else {
                        // return edit view so that all the session stuff is loaded
                        return \$this->editAction(\$request, \$entity->getId(), true);
                    }
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$retUrl         = \$this->generateUrl(\x27mautic_dynamicContent_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::indexAction\x27;
            }

            \$passthrough = [
                \x27activeLink\x27    => \x27#mautic_dynamicContent_index\x27,
                \x27mauticContent\x27 => \x27dynamicContent\x27,
            ];

            // Check to see if this is a popup
            if (isset(\$form[\x27updateSelect\x27])) {
                \$template    = false;
                \$passthrough = array_merge(
                    \$passthrough,
                    [
                        \x27updateSelect\x27 => \$form[\x27updateSelect\x27]->getData(),
                        \x27id\x27           => \$entity->getId(),
                        \x27name\x27         => \$entity->getName(),
                        \x27group\x27        => \$entity->getLanguage(),
                    ]
                );
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$retUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                        \x27passthroughVars\x27 => \$passthrough,
                    ]
                );
            } elseif (\$valid) {
                return \$this->editAction(\$request, \$entity->getId(), true);
            }
        }

        \$passthrough[\x27route\x27] = \$action;

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$form->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticDynamicContent/DynamicContent/form.html.twig\x27,
                \x27passthroughVars\x27 => \$passthrough,
            ]
        );
    }

    /**
     * Generate\x27s edit form and processes post data.
     *
     * @param bool|false \$ignorePost
     *
     * @return array|JsonResponse|RedirectResponse|Response
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false)
    {
        /** @var DynamicContentModel \$model */
        \$model  = \$this->getModel(\x27dynamicContent\x27);
        \$entity = \$model->getEntity(\$objectId);
        \$page   = \$request->getSession()->get(\x27mautic.dynamicContent.page\x27, 1);
        \$retUrl = \$this->generateUrl(\x27mautic_dynamicContent_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$retUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_dynamicContent_index\x27,
                \x27mauticContent\x27 => \x27dynamicContent\x27,
            ],
        ];

        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.dynamicContent.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->hasEntityAccess(true, \x27dynamiccontent:dynamiccontents:editother\x27, \$entity->getCreatedBy())) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27dynamicContent\x27);
        }

        \$action       = \$this->generateUrl(\x27mautic_dynamicContent_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$method       = \$request->getMethod();
        \$dwc          = \$request->request->all()[\x27dwc\x27] ?? [];
        \$updateSelect = \x27POST\x27 === \$method
            ? (\$dwc[\x27updateSelect\x27] ?? false)
            : \$request->get(\x27updateSelect\x27, false);

        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27update_select\x27 => \$updateSelect]);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$method) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.updated\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_dynamicContent_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_dynamicContent_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ]
                            ),
                        ]
                    );
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$entity);
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->viewAction(\$request, \$entity->getId());
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27          => \$form->createView(),
                    \x27currentListId\x27 => \$objectId,
                ],
                \x27contentTemplate\x27 => \x27@MauticDynamicContent/DynamicContent/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_dynamicContent_index\x27,
                    \x27route\x27         => \$action,
                    \x27mauticContent\x27 => \x27dynamicContent\x27,
                ],
            ]
        );
    }

    /**
     * Loads a specific form into the detailed panel.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function viewAction(Request \$request, \$objectId)
    {
        \$model = \$this->getModel(\x27dynamicContent\x27);
        \\assert(\$model instanceof DynamicContentModel);
        \$security = \$this->security;
        \$entity   = \$model->getEntity(\$objectId);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.dynamicContent.page\x27, 1);

        if (null === \$entity) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_dynamicContent_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_dynamicContent_index\x27,
                        \x27mauticContent\x27 => \x27dynamicContent\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.dynamicContent.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$security->hasEntityAccess(
            \x27dynamiccontent:dynamiccontents:viewown\x27,
            \x27dynamiccontent:dynamiccontents:viewother\x27,
            \$entity->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        /* @var DynamicContent \$parent */
        /* @var DynamicContent[] \$children */
        [\$translationParent, \$translationChildren] = \$entity->getTranslations();

        // Audit Log
        \$auditLogModel = \$this->getModel(\x27core.auditlog\x27);
        \\assert(\$auditLogModel instanceof AuditLogModel);
        \$logs          = \$auditLogModel->getLogForObject(\x27dynamicContent\x27, \$entity->getId(), \$entity->getDateAdded());

        // Init the date range filter form
        \$dateRangeValues = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];
        \$action          = \$this->generateUrl(\x27mautic_dynamicContent_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm   = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);
        \$entityViews     = \$model->getHitsLineChartData(
            null,
            new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
            new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
            null,
            [\x27dynamic_content_id\x27 => \$entity->getId(), \x27flag\x27 => \x27total_and_unique\x27]
        );

        \$trackableModel = \$this->getModel(\x27page.trackable\x27);
        \\assert(\$trackableModel instanceof TrackableModel);
        \$trackables = \$trackableModel->getTrackableList(\x27dynamicContent\x27, \$entity->getId());

        return \$this->delegateView(
            [
                \x27returnUrl\x27       => \$action,
                \x27contentTemplate\x27 => \x27@MauticDynamicContent/DynamicContent/details.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_dynamicContent_index\x27,
                    \x27mauticContent\x27 => \x27dynamicContent\x27,
                ],
                \x27viewParameters\x27 => [
                    \x27entity\x27       => \$entity,
                    \x27permissions\x27  => \$this->getPermissions(),
                    \x27logs\x27         => \$logs,
                    \x27isEmbedded\x27   => \$request->get(\x27isEmbedded\x27) ?: false,
                    \x27translations\x27 => [
                        \x27parent\x27   => \$translationParent,
                        \x27children\x27 => \$translationChildren,
                    ],
                    \x27trackables\x27    => \$trackables,
                    \x27entityViews\x27   => \$entityViews,
                    \x27dateRangeForm\x27 => \$dateRangeForm->createView(),
                ],
            ]
        );
    }

    /**
     * @return JsonResponse|RedirectResponse|Response
     */
    public function cloneAction(Request \$request, \$objectId)
    {
        \$model  = \$this->getModel(\x27dynamicContent\x27);
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27dynamiccontent:dynamiccontents:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27dynamiccontent:dynamiccontents:viewown\x27,
                    \x27dynamiccontent:dynamiccontents:viewother\x27,
                    \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }

            \$entity = clone \$entity;
        }

        return \$this->newAction(\$request, \$entity);
    }

    /**
     * Deletes the entity.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.dynamicContent.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_dynamicContent_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_dynamicContent_index\x27,
                \x27mauticContent\x27 => \x27dynamicContent\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model  = \$this->getModel(\x27dynamicContent\x27);
            \\assert(\$model instanceof DynamicContentModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.dynamicContent.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];

                return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
            } elseif (!\$this->security->hasEntityAccess(
                \x27dynamiccontent:dynamiccontents:deleteown\x27,
                \x27dynamiccontent:dynamiccontents:deleteother\x27,
                \$entity->getCreatedBy()
            )
            ) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27notification\x27);
            }

            \$model->deleteEntity(\$entity);

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$entity->getName(),
                    \x27%id%\x27   => \$objectId,
                ],
            ];
        } // else don\x27t do anything

        return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
    }

    /**
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.dynamicContent.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_dynamicContent_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_dynamicContent_index\x27,
                \x27mauticContent\x27 => \x27dynamicContent\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27dynamicContent\x27);
            \\assert(\$model instanceof DynamicContentModel);
            \$ids = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));

            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.dynamicContent.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27dynamiccontent:dynamiccontents:viewown\x27,
                    \x27dynamiccontent:dynamiccontents:viewother\x27,
                    \$entity->getCreatedBy()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27dynamicContent\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.dynamicContent.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$entities),
                    ],
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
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
        return "@bundles/DynamicContentBundle/Controller/DynamicContentController.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Controller/DynamicContentController.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Controller/DynamicContentController.php");
    }
}
