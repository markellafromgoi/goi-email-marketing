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

/* @bundles/PointBundle/Controller/PointController.php */
class __TwigTemplate_1c134e90773610c047029bb650127096 extends Template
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

namespace Mautic\\PointBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\PointBundle\\Entity\\Point;
use Mautic\\PointBundle\\Model\\PointModel;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class PointController extends AbstractFormController
{
    /**
     * @param int \$page
     *
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$page = 1)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted([
            \x27point:points:view\x27,
            \x27point:points:create\x27,
            \x27point:points:edit\x27,
            \x27point:points:delete\x27,
            \x27point:points:publish\x27,
        ], \x27RETURN_ARRAY\x27);

        if (!\$permissions[\x27point:points:view\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$pageHelper = \$pageHelperFactory->make(\x27mautic.point\x27, \$page);

        \$limit      = \$pageHelper->getLimit();
        \$start      = \$pageHelper->getStart();
        \$search     = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.point.filter\x27, \x27\x27));
        \$filter     = [\x27string\x27 => \$search, \x27force\x27 => []];
        \$orderBy    = \$request->getSession()->get(\x27mautic.point.orderby\x27, \x27p.name\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.point.orderbydir\x27, \x27ASC\x27);
        \$pointModel = \$this->getModel(\x27point\x27);
        \\assert(\$pointModel instanceof PointModel);
        \$points     = \$pointModel->getEntities([
            \x27start\x27      => \$start,
            \x27limit\x27      => \$limit,
            \x27filter\x27     => \$filter,
            \x27orderBy\x27    => \$orderBy,
            \x27orderByDir\x27 => \$orderByDir,
        ]);

        \$request->getSession()->set(\x27mautic.point.filter\x27, \$search);

        \$count = count(\$points);
        if (\$count && \$count < (\$start + 1)) {
            \$lastPage  = \$pageHelper->countPage(\$count);
            \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, [\x27page\x27 => \$lastPage]);
            \$pageHelper->rememberPage(\$lastPage);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_point_index\x27,
                    \x27mauticContent\x27 => \x27point\x27,
                ],
            ]);
        }

        \$pageHelper->rememberPage(\$page);

        // get the list of actions
        \$actions = \$pointModel->getPointActions();

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27searchValue\x27 => \$search,
                \x27items\x27       => \$points,
                \x27actions\x27     => \$actions[\x27actions\x27],
                \x27page\x27        => \$page,
                \x27limit\x27       => \$limit,
                \x27permissions\x27 => \$permissions,
                \x27tmpl\x27        => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
            ],
            \x27contentTemplate\x27 => \x27@MauticPoint/Point/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_point_index\x27,
                \x27mauticContent\x27 => \x27point\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_point_index\x27, [\x27page\x27 => \$page]),
            ],
        ]);
    }

    /**
     * Generates new form and processes post data.
     *
     * @param Point \$entity
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, FormFactoryInterface \$formFactory, \$entity = null)
    {
        \$model = \$this->getModel(\x27point\x27);
        \\assert(\$model instanceof PointModel);

        if (!\$entity instanceof Point) {
            /** @var Point \$entity */
            \$entity = \$model->getEntity();
        }

        if (!\$this->security->isGranted(\x27point:points:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page       = \$request->getSession()->get(\x27mautic.point.page\x27, 1);
        \$method     = \$request->getMethod();
        \$point      = \$request->request->all()[\x27point\x27] ?? [];
        \$actionType = \x27POST\x27 === \$method ? (\$point[\x27type\x27] ?? \x27\x27) : \x27\x27;
        \$action     = \$this->generateUrl(\x27mautic_point_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$actions    = \$model->getPointActions();
        \$form       = \$model->createForm(\$entity, \$formFactory, \$action, [
            \x27pointActions\x27 => \$actions,
            \x27actionType\x27   => \$actionType,
        ]);
        \$viewParameters = [\x27page\x27 => \$page];

        // /Check for a submitted form and process it
        if (Request::METHOD_POST === \$method) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$entity);

                    \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                        \x27%name%\x27      => \$entity->getName(),
                        \x27%menu_link%\x27 => \x27mautic_point_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_point_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]),
                    ]);

                    if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, \$viewParameters);
                        \$template  = \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27;
                    } else {
                        // return edit view so that all the session stuff is loaded
                        return \$this->editAction(\$request, \$formFactory, \$entity->getId(), true);
                    }
                }
            } else {
                \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, \$viewParameters);
                \$template  = \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect([
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \$template,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_point_index\x27,
                        \x27mauticContent\x27 => \x27point\x27,
                    ],
                ]);
            }
        }

        \$themes = [\x27@MauticPoint/FormTheme/Action/_pointaction_properties_row.html.twig\x27];
        if (\$actionType && !empty(\$actions[\x27actions\x27][\$actionType][\x27formTheme\x27])) {
            \$themes[] = \$actions[\x27actions\x27][\$actionType][\x27formTheme\x27];
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27tmpl\x27       => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27entity\x27     => \$entity,
                \x27form\x27       => \$form->createView(),
                \x27actions\x27    => \$actions[\x27actions\x27],
                \x27formThemes\x27 => \$themes,
            ],
            \x27contentTemplate\x27 => \x27@MauticPoint/Point/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_point_index\x27,
                \x27mauticContent\x27 => \x27point\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_point_action\x27, [
                    \x27objectAction\x27 => (!empty(\$valid) ? \x27edit\x27 : \x27new\x27), // valid means a new form was applied
                    \x27objectId\x27     => \$entity->getId(),
                ]
                ),
            ],
        ]);
    }

    /**
     * Generates edit form and processes post data.
     *
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, FormFactoryInterface \$formFactory, \$objectId, \$ignorePost = false)
    {
        \$model = \$this->getModel(\x27point\x27);
        \\assert(\$model instanceof PointModel);
        \$entity = \$model->getEntity(\$objectId);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.point.page\x27, 1);

        \$viewParameters = [\x27page\x27 => \$page];

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => \$viewParameters,
            \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_point_index\x27,
                \x27mauticContent\x27 => \x27point\x27,
            ],
        ];

        // form not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.point.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        } elseif (!\$this->security->isGranted(\x27point:points:edit\x27)) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27point\x27);
        }

        \$method     = \$request->getMethod();
        \$point      = \$request->request->all()[\x27point\x27] ?? [];
        \$actionType = \x27POST\x27 === \$method ? (\$point[\x27type\x27] ?? \x27\x27) : \$entity->getType();

        \$action  = \$this->generateUrl(\x27mautic_point_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$actions = \$model->getPointActions();
        \$form    = \$model->createForm(\$entity, \$formFactory, \$action, [
            \x27pointActions\x27 => \$actions,
            \x27actionType\x27   => \$actionType,
        ]);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$method) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                        \x27%name%\x27      => \$entity->getName(),
                        \x27%menu_link%\x27 => \x27mautic_point_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_point_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]),
                    ]);

                    if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, \$viewParameters);
                        \$template  = \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27;
                    }
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$entity);

                \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, \$viewParameters);
                \$template  = \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    array_merge(\$postActionVars, [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                    ])
                );
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        \$themes = [\x27@MauticPoint/FormTheme/Action/_pointaction_properties_row.html.twig\x27];
        if (!empty(\$actions[\x27actions\x27][\$actionType][\x27formTheme\x27])) {
            \$themes[] = \$actions[\x27actions\x27][\$actionType][\x27formTheme\x27];
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27tmpl\x27       => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27entity\x27     => \$entity,
                \x27form\x27       => \$form->createView(),
                \x27actions\x27    => \$actions[\x27actions\x27],
                \x27formThemes\x27 => \$themes,
            ],
            \x27contentTemplate\x27 => \x27@MauticPoint/Point/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_point_index\x27,
                \x27mauticContent\x27 => \x27point\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_point_action\x27, [
                    \x27objectAction\x27 => \x27edit\x27,
                    \x27objectId\x27     => \$entity->getId(),
                ]
                ),
            ],
        ]);
    }

    /**
     * Clone an entity.
     *
     * @param int \$objectId
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function cloneAction(Request \$request, FormFactoryInterface \$formFactory, \$objectId)
    {
        \$model  = \$this->getModel(\x27point\x27);
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27point:points:create\x27)) {
                return \$this->accessDenied();
            }

            \$entity = clone \$entity;
            \$entity->setIsPublished(false);
        }

        return \$this->newAction(\$request, \$formFactory, \$entity);
    }

    /**
     * Deletes the entity.
     *
     * @param int \$objectId
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.point.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_point_index\x27,
                \x27mauticContent\x27 => \x27point\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27point\x27);
            \\assert(\$model instanceof PointModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.point.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->isGranted(\x27point:points:delete\x27)) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27point\x27);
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
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.point.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_point_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_point_index\x27,
                \x27mauticContent\x27 => \x27point\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27point\x27);
            \\assert(\$model instanceof PointModel);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.point.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->isGranted(\x27point:points:delete\x27)) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27point\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.point.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$entities),
                    ],
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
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
        return "@bundles/PointBundle/Controller/PointController.php";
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
        return new Source("", "@bundles/PointBundle/Controller/PointController.php", "/var/www/html/mautic/app/bundles/PointBundle/Controller/PointController.php");
    }
}
