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

/* @bundles/CategoryBundle/Controller/CategoryController.php */
class __TwigTemplate_2993b427b554b83c3a545782ffa6968a extends Template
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

namespace Mautic\\CategoryBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CategoryBundle\\CategoryEvents;
use Mautic\\CategoryBundle\\Event\\CategoryTypesEvent;
use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Exception\\RecordCanNotBeDeletedException;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\SubmitButton;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

class CategoryController extends AbstractFormController
{
    public function __construct(
        private FormFactoryInterface \$formFactory,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        parent::__construct(\$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * @param int    \$objectId
     * @param string \$objectModel
     */
    public function executeCategoryAction(Request \$request, \$bundle, \$objectAction, \$objectId = 0, \$objectModel = \x27\x27): Response
    {
        if (method_exists(\$this, \$objectAction.\x27Action\x27)) {
            return \$this->forward(
                static::class.\x27::\x27.\$objectAction.\x27Action\x27,
                [
                    \x27bundle\x27      => \$bundle,
                    \x27objectId\x27    => \$objectId,
                    \x27objectModel\x27 => \$objectModel,
                ],
                \$request->query->all()
            );
        }

        return \$this->accessDenied();
    }

    /**
     * @param int \$page
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function indexAction(Request \$request, \$bundle, \$page = 1)
    {
        \$session = \$request->getSession();

        \$search = \$request->query->get(\x27search\x27, \$session->get(\x27mautic.category.filter\x27, \x27\x27));
        \$bundle = \$request->query->get(\x27bundle\x27, \$session->get(\x27mautic.category.type\x27, \$bundle));

        if (\$bundle) {
            \$session->set(\x27mautic.category.type\x27, \$bundle);
        }

        // hack to make pagination work for default list view
        if (\x27all\x27 == \$bundle) {
            \$bundle = \x27category\x27;
        }

        \$session->set(\x27mautic.category.filter\x27, \$search);

        // set some permissions
        \$categoryModel  = \$this->getModel(\x27category\x27);
        \\assert(\$categoryModel instanceof CategoryModel);
        \$permissionBase = \$categoryModel->getPermissionBase(\$bundle);
        \$permissions    = \$this->security->isGranted(
            [
                \$permissionBase.\x27:view\x27,
                \$permissionBase.\x27:create\x27,
                \$permissionBase.\x27:edit\x27,
                \$permissionBase.\x27:delete\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\$permissionBase.\x27:view\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$viewParams = [
            \x27page\x27   => \$page,
            \x27bundle\x27 => \$bundle,
        ];

        // set limits
        \$limit = \$session->get(\x27mautic.category.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$filter = [\x27string\x27 => \$search];

        if (\x27category\x27 != \$bundle) {
            \$filter[\x27force\x27] = [
                [
                    \x27column\x27 => \x27c.bundle\x27,
                    \x27expr\x27   => \x27eq\x27,
                    \x27value\x27  => \$bundle,
                ],
            ];
        }

        \$orderBy    = \$request->getSession()->get(\x27mautic.category.orderby\x27, \x27c.title\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.category.orderbydir\x27, \x27DESC\x27);

        \$entities = \$categoryModel->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$count = count(\$entities);
        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (ceil(\$count / \$limit)) ?: 1;
            }
            \$viewParams[\x27page\x27] = \$lastPage;
            \$session->set(\x27mautic.category.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_category_index\x27, \$viewParams);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\CategoryBundle\\Controller\\CategoryController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_\x27.\$bundle.\x27category_index\x27,
                        \x27mauticContent\x27 => \x27category\x27,
                    ],
                ]
            );
        }

        \$categoryTypes = [\x27category\x27 => \$this->translator->trans(\x27mautic.core.select\x27)];

        \$dispatcher = \$this->dispatcher;
        if (\$dispatcher->hasListeners(CategoryEvents::CATEGORY_ON_BUNDLE_LIST_BUILD)) {
            \$event = new CategoryTypesEvent();
            \$dispatcher->dispatch(\$event, CategoryEvents::CATEGORY_ON_BUNDLE_LIST_BUILD);
            \$categoryTypes = array_merge(\$categoryTypes, \$event->getCategoryTypes());
        }

        // set what page currently on so that we can return here after form submission/cancellation
        \$session->set(\x27mautic.category.page\x27, \$page);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        return \$this->delegateView(
            [
                \x27returnUrl\x27      => \$this->generateUrl(\x27mautic_category_index\x27, \$viewParams),
                \x27viewParameters\x27 => [
                    \x27bundle\x27         => \$bundle,
                    \x27permissionBase\x27 => \$permissionBase,
                    \x27searchValue\x27    => \$search,
                    \x27items\x27          => \$entities,
                    \x27page\x27           => \$page,
                    \x27limit\x27          => \$limit,
                    \x27permissions\x27    => \$permissions,
                    \x27tmpl\x27           => \$tmpl,
                    \x27categoryTypes\x27  => \$categoryTypes,
                ],
                \x27contentTemplate\x27 => \x27@MauticCategory/Category/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_\x27.\$bundle.\x27category_index\x27,
                    \x27mauticContent\x27 => \x27category\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_category_index\x27, \$viewParams),
                ],
            ]
        );
    }

    /**
     * Generates new form and processes post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, \$bundle)
    {
        \$model = \$this->getModel(\x27category\x27);
        \\assert(\$model instanceof CategoryModel);
        \$session    = \$request->getSession();
        \$entity     = \$model->getEntity();
        \$success    = 0;
        \$cancelled  = \$valid  = false;
        \$method     = \$request->getMethod();
        \$inForm     = \$this->getInFormValue(\$request, \$method);

        // not found
        if (!\$this->security->isGranted(\$model->getPermissionBase(\$bundle).\x27:create\x27)) {
            return \$this->modalAccessDenied();
        }
        // Create the form
        \$action = \$this->generateUrl(\x27mautic_category_action\x27, [
            \x27objectAction\x27 => \x27new\x27,
            \x27bundle\x27       => \$bundle,
        ]);
        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27bundle\x27 => \$bundle, \x27show_bundle_select\x27 => \x27category\x27 === \$bundle]);
        \$form[\x27inForm\x27]->setData(\$inForm);
        // /Check for a submitted form and process it
        if (Request::METHOD_POST === \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success = 1;

                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(\x27mautic.category.notice.created\x27, [
                        \x27%name%\x27 => \$entity->getTitle(),
                    ]);
                }
            } else {
                \$success = 1;
            }
        }

        \$closeModal = (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()));

        if (\$closeModal) {
            if (\$inForm) {
                return new JsonResponse([
                    \x27mauticContent\x27 => \x27category\x27,
                    \x27closeModal\x27    => 1,
                    \x27inForm\x27        => 1,
                    \x27categoryName\x27  => \$entity->getTitle(),
                    \x27categoryId\x27    => \$entity->getId(),
                ]);
            }

            \$viewParameters = [
                \x27page\x27   => \$session->get(\x27mautic.category.page\x27),
                \x27bundle\x27 => \$bundle,
            ];

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_category_index\x27, \$viewParameters),
                \x27viewParameters\x27  => \$viewParameters,
                \x27contentTemplate\x27 => \x27Mautic\\CategoryBundle\\Controller\\CategoryController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_\x27.\$bundle.\x27category_index\x27,
                    \x27mauticContent\x27 => \x27category\x27,
                    \x27closeModal\x27    => 1,
                ],
            ]);
        } elseif (!empty(\$valid)) {
            // return edit view to prevent duplicates
            return \$this->editAction(\$request, \$bundle, \$entity->getId(), true);
        }

        return \$this->ajaxAction(
            \$request,
            [
                \x27contentTemplate\x27 => \x27@MauticCategory/Category/form.html.twig\x27,
                \x27viewParameters\x27  => [
                    \x27form\x27           => \$form->createView(),
                    \x27activeCategory\x27 => \$entity,
                    \x27bundle\x27         => \$bundle,
                ],
                \x27passthroughVars\x27 => [
                    \x27mauticContent\x27 => \x27category\x27,
                    \x27success\x27       => \$success,
                    \x27route\x27         => false,
                ],
            ]
        );
    }

    /**
     * Generates edit form and processes post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, \$bundle, \$objectId, \$ignorePost = false)
    {
        \$session = \$request->getSession();
        \$model   = \$this->getModel(\x27category\x27);
        \\assert(\$model instanceof CategoryModel);
        \$entity    = \$model->getEntity(\$objectId);
        \$success   = \$closeModal   = 0;
        \$cancelled = \$valid = false;
        \$method    = \$request->getMethod();
        \$inForm    = \$this->getInFormValue(\$request, \$method);
        \$response  = null;
        // not found
        if (null === \$entity) {
            \$closeModal = true;
        } elseif (!\$this->security->isGranted(\$model->getPermissionBase(\$bundle).\x27:edit\x27)) {
            \$response = \$this->modalAccessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            \$flashMsg = \$this->isLocked([], \$entity, \x27category\x27, true);
            \$this->addFlashMessage(\$flashMsg[\x27msg\x27], \$flashMsg[\x27msgVars\x27], FlashBag::LEVEL_ERROR);

            \$response = new JsonResponse([
                \x27closeModal\x27 => true,
                \x27flashes\x27    => \$this->getFlashContent(),
            ]);
        }

        if (null !== \$response) {
            return \$response;
        }

        // Create the form
        \$action = \$this->generateUrl(
            \x27mautic_category_action\x27,
            [
                \x27objectAction\x27 => \x27edit\x27,
                \x27objectId\x27     => \$objectId,
                \x27bundle\x27       => \$bundle,
            ]
        );
        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27bundle\x27 => \$bundle]);
        \$form[\x27inForm\x27]->setData(\$inForm);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success = 1;

                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(
                        \x27mautic.category.notice.updated\x27,
                        [
                            \x27%name%\x27 => \$entity->getTitle(),
                        ]
                    );

                    /** @var SubmitButton \$applySubmitButton */
                    \$applySubmitButton = \$form->get(\x27buttons\x27)->get(\x27apply\x27);
                    if (\$applySubmitButton->isClicked()) {
                        // Rebuild the form with new action so that apply doesn\x27t keep creating a clone
                        \$action = \$this->generateUrl(
                            \x27mautic_category_action\x27,
                            [
                                \x27objectAction\x27 => \x27edit\x27,
                                \x27objectId\x27     => \$entity->getId(),
                                \x27bundle\x27       => \$bundle,
                            ]
                        );
                        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27bundle\x27 => \$bundle]);
                    }
                }
            } else {
                \$success = 1;

                // unlock the entity
                \$model->unlockEntity(\$entity);
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        \$closeModal = (\$closeModal || \$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()));

        if (\$closeModal) {
            if (\$inForm) {
                \$response = new JsonResponse(
                    [
                        \x27mauticContent\x27 => \x27category\x27,
                        \x27closeModal\x27    => 1,
                        \x27inForm\x27        => 1,
                        \x27categoryName\x27  => \$entity->getTitle(),
                        \x27categoryId\x27    => \$entity->getId(),
                    ]
                );
            } else {
                \$viewParameters = [
                    \x27page\x27   => \$session->get(\x27mautic.category.page\x27),
                    \x27bundle\x27 => \$bundle,
                ];

                \$response = \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_category_index\x27, \$viewParameters),
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \x27Mautic\\CategoryBundle\\Controller\\CategoryController::indexAction\x27,
                        \x27passthroughVars\x27 => [
                            \x27activeLink\x27    => \x27#mautic_\x27.\$bundle.\x27category_index\x27,
                            \x27mauticContent\x27 => \x27category\x27,
                            \x27closeModal\x27    => 1,
                        ],
                    ]
                );
            }
        } else {
            \$response = \$this->ajaxAction(
                \$request,
                [
                    \x27contentTemplate\x27 => \x27@MauticCategory/Category/form.html.twig\x27,
                    \x27viewParameters\x27  => [
                        \x27form\x27           => \$form->createView(),
                        \x27activeCategory\x27 => \$entity,
                        \x27bundle\x27         => \$bundle,
                    ],
                    \x27passthroughVars\x27 => [
                        \x27mauticContent\x27 => \x27category\x27,
                        \x27success\x27       => \$success,
                        \x27route\x27         => false,
                    ],
                ]
            );
        }

        return \$response;
    }

    /**
     * Deletes the entity.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$bundle, \$objectId)
    {
        \$session    = \$request->getSession();
        \$page       = \$session->get(\x27mautic.category.page\x27, 1);
        \$viewParams = [
            \x27page\x27   => \$page,
            \x27bundle\x27 => \$bundle,
        ];
        \$returnUrl = \$this->generateUrl(\x27mautic_category_index\x27, \$viewParams);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => \$viewParams,
            \x27contentTemplate\x27 => \x27Mautic\\CategoryBundle\\Controller\\CategoryController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_\x27.\$bundle.\x27category_index\x27,
                \x27mauticContent\x27 => \x27category\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model  = \$this->getModel(\x27category\x27);
            \\assert(\$model instanceof CategoryModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.category.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->isGranted(\$model->getPermissionBase(\$bundle).\x27:delete\x27)) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27category.category\x27);
            }

            try {
                \$model->deleteEntity(\$entity);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%name%\x27 => \$entity->getTitle(),
                        \x27%id%\x27   => \$objectId,
                    ],
                ];
            } catch (RecordCanNotBeDeletedException \$exception) {
                \$postActionVars[\x27responseCode\x27] = Response::HTTP_UNPROCESSABLE_ENTITY;
                \$flashes[]                      = [
                    \x27type\x27 => \x27notice\x27,
                    \x27msg\x27  => \$exception->getMessage(),
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Deletes a group of entities.
     *
     * @param string \$bundle
     */
    public function batchDeleteAction(Request \$request, \$bundle): Response
    {
        \$session    = \$request->getSession();
        \$page       = \$session->get(\x27mautic.category.page\x27, 1);
        \$viewParams = [
            \x27page\x27   => \$page,
            \x27bundle\x27 => \$bundle,
        ];
        \$returnUrl = \$this->generateUrl(\x27mautic_category_index\x27, \$viewParams);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => \$viewParams,
            \x27contentTemplate\x27 => \x27Mautic\\CategoryBundle\\Controller\\CategoryController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_\x27.\$bundle.\x27category_index\x27,
                \x27mauticContent\x27 => \x27category\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27category\x27);
            \\assert(\$model instanceof CategoryModel);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks and delete
            \$deletedExceptions = [];
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.category.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->isGranted(\$model->getPermissionBase(\$bundle).\x27:delete\x27)) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27category\x27, true);
                } else {
                    try {
                        // Delete everything we are able to
                        \$model->deleteEntity(\$entity);
                        \$deleteIds[] = \$objectId;
                    } catch (RecordCanNotBeDeletedException \$exception) {
                        \$deletedExceptions[] = \$exception;
                    }
                }
            }

            if (!empty(\$deleteIds)) {
                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.category.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$deleteIds),
                    ],
                ];
            }

            foreach (\$deletedExceptions as \$deletedException) {
                \$flashes[] = [
                    \x27type\x27 => \x27notice\x27,
                    \x27msg\x27  => \$deletedException->getMessage(),
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    private function getInFormValue(Request \$request, string \$method): int
    {
        \$inForm = \$request->get(\x27inForm\x27, 0);
        if (Request::METHOD_POST == \$method) {
            \$category_form = \$request->request->all()[\x27category_form\x27] ?? [];
            \$inForm        = \$category_form[\x27inForm\x27] ?? 0;
        }

        return (int) \$inForm;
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
        return "@bundles/CategoryBundle/Controller/CategoryController.php";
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
        return new Source("", "@bundles/CategoryBundle/Controller/CategoryController.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Controller/CategoryController.php");
    }
}
