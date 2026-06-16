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

/* @bundles/CoreBundle/Controller/AbstractStandardFormController.php */
class __TwigTemplate_0ec7a30787feb80ffc2d6751d348703d extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Entity\\OptimisticLockInterface;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AbstractCommonModel;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

abstract class AbstractStandardFormController extends AbstractFormController
{
    use FormErrorMessagesTrait;

    public function __construct(
        protected FormFactoryInterface \$formFactory,
        protected FormFieldHelper \$fieldHelper,
        ManagerRegistry \$managerRegistry,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        parent::__construct(\$managerRegistry, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * Get this controller\x27s model name.
     */
    abstract protected function getModelName(): string;

    /**
     * Support non-index pages such as modal forms.
     */
    protected function generateUrl(string \$route, array \$parameters = [], int \$referenceType = UrlGeneratorInterface::ABSOLUTE_PATH): string
    {
        if (false === \$route) {
            return false;
        }

        return parent::generateUrl(\$route, \$parameters, \$referenceType);
    }

    /**
     * Modify the cloned entity prior to sending through editAction.
     *
     * @return array of arguments for editAction
     */
    protected function afterEntityClone(\$newEntity, \$entity)
    {
        return [\$newEntity, true];
    }

    /**
     * Called after the entity has been persisted allowing for custom preperation of \$entity prior to viewAction.
     */
    protected function afterEntitySave(\$entity, Form \$form, \$action, \$pass = null)
    {
    }

    /**
     * Called after the form is validated on POST.
     */
    protected function afterFormProcessed(\$isValid, \$entity, Form \$form, \$action, \$isClone = false)
    {
    }

    /**
     * Deletes a group of entities.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    protected function batchDeleteStandard(Request \$request)
    {
        \$page      = \$request->getSession()->get(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\$this->getIndexRoute(), [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \$this->getControllerBase().\x27::\x27.\$this->getPostActionControllerAction(\x27batchDelete\x27).\x27Action\x27,
            \x27passthroughVars\x27 => [
                \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
            ],
        ];

        if (\x27POST\x27 == \$request->getMethod()) {
            \$model     = \$this->getModel(\$this->getModelName());
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \$this->getTranslatedString(\x27error.notfound\x27),
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->checkActionPermission(\x27batchDelete\x27, \$entity)) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \$this->getModelName(), true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \$this->getTranslatedString(\x27notice.batch_deleted\x27),
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$entities),
                    ],
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            \$this->getPostActionRedirectArguments(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => \$flashes,
                    ]
                ),
                \x27batchDelete\x27
            )
        );
    }

    /**
     * Modify entity prior to persisting or perform custom validation on the form.
     *
     * @return mixed Whatever is returned will be passed into afterEntitySave; pass false to fail validation
     */
    protected function beforeEntitySave(\$entity, Form \$form, \$action, \$objectId = null, \$isClone = false): bool
    {
        return true;
    }

    /**
     * Do anything necessary before the form is checked for POST and processed.
     */
    protected function beforeFormProcessed(\$entity, Form \$form, \$action, \$isPost, \$objectId = null, \$isClone = false)
    {
    }

    /**
     * @return bool|mixed
     */
    protected function checkActionPermission(\$action, \$entity = null, \$objectId = null)
    {
        \$permissionUser = 0;

        if (\$entity) {
            \$permissionUser = method_exists(\$entity, \x27getPermissionUser\x27) ? \$entity->getPermissionUser() : \$entity->getCreatedBy();
        }

        if (\$entity) {
            return match (\$action) {
                \x27new\x27 => \$this->security->isGranted(\$this->getPermissionBase().\x27:create\x27),
                \x27view\x27, \x27index\x27 => (\$entity) ? \$this->security->hasEntityAccess(
                    \$this->getPermissionBase().\x27:viewown\x27,
                    \$this->getPermissionBase().\x27:viewother\x27,
                    \$permissionUser
                ) : \$this->security->isGranted(\$this->getPermissionBase().\x27:view\x27),
                \x27clone\x27 => \$this->security->isGranted(\$this->getPermissionBase().\x27:create\x27)
                && \$this->security->hasEntityAccess(
                    \$this->getPermissionBase().\x27:viewown\x27,
                    \$this->getPermissionBase().\x27:viewother\x27,
                    \$permissionUser
                ),
                \x27delete\x27, \x27batchDelete\x27 => \$this->security->hasEntityAccess(
                    \$this->getPermissionBase().\x27:deleteown\x27,
                    \$this->getPermissionBase().\x27:deleteother\x27,
                    \$permissionUser
                ),
                default => \$this->security->hasEntityAccess(
                    \$this->getPermissionBase().\x27:\x27.\$action.\x27own\x27,
                    \$this->getPermissionBase().\x27:\x27.\$action.\x27other\x27,
                    \$permissionUser
                ),
            };
        }

        return match (\$action) {
            \x27new\x27 => \$this->security->isGranted(\$this->getPermissionBase().\x27:create\x27),
            \x27view\x27, \x27index\x27 => \$this->security->isGranted(\$this->getPermissionBase().\x27:view\x27),
            \x27clone\x27 => \$this->security->isGranted(\$this->getPermissionBase().\x27:create\x27)
            && \$this->security->isGranted(\$this->getPermissionBase().\x27:view\x27),
            \x27delete\x27, \x27batchDelete\x27 => \$this->security->isGranted(\$this->getPermissionBase().\x27:delete\x27),
            default => \$this->security->isGranted(\$this->getPermissionBase().\x27:\x27.\$action),
        };
    }

    /**
     * Clone an entity.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    protected function cloneStandard(Request \$request, \$objectId)
    {
        \$model  = \$this->getModel(\$this->getModelName());
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            if (!\$this->checkActionPermission(\x27clone\x27, \$entity)) {
                return \$this->accessDenied();
            }

            \$newEntity = clone \$entity;

            if (\$arguments = \$this->afterEntityClone(\$newEntity, \$entity)) {
                array_unshift(\$arguments, \$request);

                return call_user_func_array([\$this, \x27editAction\x27], \$arguments);
            }

            return \$this->editAction(\$request, \$newEntity, true);
        }

        return \$this->newAction(\$request);
    }

    /**
     * Deletes the entity.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    protected function deleteStandard(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\$this->getIndexRoute(), [\x27page\x27 => \$page]);
        \$flashes   = [];
        \$model     = \$this->getModel(\$this->getModelName());
        \$entity    = \$model->getEntity(\$objectId);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \$this->getControllerBase().\x27::\x27.\$this->getPostActionControllerAction(\x27delete\x27).\x27Action\x27,
            \x27passthroughVars\x27 => [
                \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
            ],
            \x27entity\x27 => \$entity,
        ];

        if (\x27POST\x27 == \$request->getMethod()) {
            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \$this->getTranslatedString(\x27error.notfound\x27),
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->checkActionPermission(\x27delete\x27, \$entity)) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \$this->getModelName());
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
            \$this->getPostActionRedirectArguments(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => \$flashes,
                    ]
                ),
                \x27delete\x27
            )
        );
    }

    /**
     * @param bool \$ignorePost
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     *
     * @throws \\Exception
     */
    protected function editStandard(Request \$request, \$objectId, \$ignorePost = false)
    {
        \$isClone = false;
        \$model   = \$this->getModel(\$this->getModelName());
        if (!\$model instanceof FormModel) {
            throw new \\Exception(\$model::class.\x27 must extend \x27.FormModel::class);
        }

        \$entity = \$this->getFormEntity(\x27edit\x27, \$objectId, \$isClone);

        // set the return URL
        \$returnUrl      = \$this->generateUrl(\$this->getIndexRoute());
        \$page           = \$request->getSession()->get(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, 1);
        \$viewParameters = [\x27page\x27 => \$page];

        \$template = \$this->getControllerBase().\x27::\x27.\$this->getPostActionControllerAction(\x27edit\x27).\x27Action\x27;

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => \$viewParameters,
            \x27contentTemplate\x27 => \$template,
            \x27passthroughVars\x27 => [
                \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
            ],
            \x27entity\x27 => \$entity,
        ];

        // form not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                \$this->getPostActionRedirectArguments(
                    array_merge(
                        \$postActionVars,
                        [
                            \x27flashes\x27 => [
                                [
                                    \x27type\x27    => \x27error\x27,
                                    \x27msg\x27     => \$this->getTranslatedString(\x27error.notfound\x27),
                                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                                ],
                            ],
                        ]
                    ),
                    \x27edit\x27
                )
            );
        } elseif ((!\$isClone && !\$this->checkActionPermission(\x27edit\x27, \$entity)) || (\$isClone && !\$this->checkActionPermission(\x27create\x27))) {
            // deny access if the entity is not a clone and don\x27t have permission to edit or is a clone and don\x27t have permission to create
            return \$this->accessDenied();
        } elseif (!\$isClone && \$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \$this->getModelName());
        }

        \$options = \$this->getEntityFormOptions();
        \$action  = \$this->generateUrl(\$this->getActionRoute(), [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form    = \$model->createForm(\$entity, \$this->formFactory, \$action, \$options);

        \$isPost = !\$ignorePost && \x27POST\x27 == \$request->getMethod();
        \$this->beforeFormProcessed(\$entity, \$form, \x27edit\x27, \$isPost, \$objectId, \$isClone);
        \$this->setOptimisticLockVersion(\$entity, \$form);

        // /Check for a submitted form and process it
        if (\$isPost) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    if (\$valid = \$this->checkOptimisticLockVersion(\$entity, \$form, \$isClone) && \$this->beforeEntitySave(\$entity, \$form, \x27edit\x27, \$objectId, \$isClone)) {
                        \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                        \$this->afterEntitySave(\$entity, \$form, \x27edit\x27, \$valid);

                        \$this->addFlashMessage(
                            \x27mautic.core.notice.updated\x27,
                            [
                                \x27%name%\x27      => \$entity->getName(),
                                \x27%menu_link%\x27 => \$this->getIndexRoute(),
                                \x27%url%\x27       => \$this->generateUrl(
                                    \$this->getActionRoute(),
                                    [
                                        \x27objectAction\x27 => \x27edit\x27,
                                        \x27objectId\x27     => \$entity->getId(),
                                    ]
                                ),
                            ]
                        );

                        if (\$entity->getId() !== \$objectId) {
                            // No longer a clone - this is important for Apply
                            \$objectId = \$entity->getId();
                        }

                        if (!\$this->isFormApplied(\$form) && method_exists(\$this, \x27viewAction\x27)) {
                            \$viewParameters                    = [\x27objectId\x27 => \$objectId, \x27objectAction\x27 => \x27view\x27];
                            \$returnUrl                         = \$this->generateUrl(\$this->getActionRoute(), \$viewParameters);
                            \$postActionVars[\x27contentTemplate\x27] = \$this->getControllerBase().\x27::viewAction\x27;
                        }
                    }

                    \$this->afterFormProcessed(\$valid, \$entity, \$form, \x27edit\x27, \$isClone);
                }
            } else {
                if (!\$isClone) {
                    // unlock the entity
                    \$model->unlockEntity(\$entity);
                }

                \$returnUrl = \$this->generateUrl(\$this->getIndexRoute(), \$viewParameters);
            }

            if (\$cancelled || (\$valid && !\$this->isFormApplied(\$form))) {
                return \$this->postActionRedirect(
                    \$this->getPostActionRedirectArguments(
                        array_merge(
                            \$postActionVars,
                            [
                                \x27returnUrl\x27      => \$returnUrl,
                                \x27viewParameters\x27 => \$viewParameters,
                            ]
                        ),
                        \x27edit\x27
                    )
                );
            } elseif (\$valid) {
                // Rebuild the form with new action so that apply doesn\x27t keep creating a clone
                \$action = \$this->generateUrl(\$this->getActionRoute(), [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$entity->getId()]);
                \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);
                \$this->beforeFormProcessed(\$entity, \$form, \x27edit\x27, false, \$isClone);
                \$this->setOptimisticLockVersion(\$entity, \$form);
            }
        } elseif (!\$isClone) {
            \$model->lockEntity(\$entity);
        }

        \$delegateArgs = [
            \x27viewParameters\x27 => [
                \x27permissionBase\x27  => \$this->getPermissionBase(),
                \x27mauticContent\x27   => \$this->getJsLoadMethodPrefix(),
                \x27actionRoute\x27     => \$this->getActionRoute(),
                \x27indexRoute\x27      => \$this->getIndexRoute(),
                \x27tablePrefix\x27     => \$model->getRepository()->getTableAlias(),
                \x27modelName\x27       => \$this->getModelName(),
                \x27translationBase\x27 => \$this->getTranslationBase(),
                \x27tmpl\x27            => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27entity\x27          => \$entity,
                \x27form\x27            => \$this->getFormView(\$form, \x27edit\x27),
            ],
            \x27contentTemplate\x27 => \$this->getTemplateName(\x27form.html.twig\x27),
            \x27passthroughVars\x27 => [
                \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
                \x27route\x27         => \$this->generateUrl(
                    \$this->getActionRoute(),
                    [
                        \x27objectAction\x27 => \x27edit\x27,
                        \x27objectId\x27     => \$entity->getId(),
                    ]
                ),
                \x27validationError\x27 => \$this->getFormErrorForBuilder(\$form),
            ],
            \x27objectId\x27 => \$objectId,
            \x27entity\x27   => \$entity,
        ];

        return \$this->delegateView(
            \$this->getViewArguments(\$delegateArgs, \x27edit\x27)
        );
    }

    /**
     * Get action route.
     *
     * @return string
     */
    protected function getActionRoute()
    {
        return \x27mautic_\x27.str_replace(\x27mautic_\x27, \x27\x27, \$this->getRouteBase().\x27_action\x27);
    }

    /**
     * Get controller base if different than MauticCoreBundle:Standard.
     *
     * @return string
     */
    protected function getControllerBase()
    {
        return static::class;
    }

    /**
     * @param bool \$isClone
     */
    protected function getFormEntity(\$action, &\$objectId = null, &\$isClone = false)
    {
        \$model = \$this->getModel(\$this->getModelName());

        switch (\$action) {
            case \x27new\x27:
                \$entity = \$model->getEntity();
                break;
            case \x27edit\x27:
                /* @var \$entity FormEntity */
                if (is_object(\$objectId)) {
                    \$entity   = \$objectId;
                    \$isClone  = true;
                    \$objectId = (!empty(\$this->sessionId)) ? \$this->sessionId : \x27mautic_\x27.sha1(uniqid(mt_rand(), true));
                } elseif (str_contains(\$objectId, \x27mautic_\x27)) {
                    \$isClone = true;
                    \$entity  = \$model->getEntity();
                } else {
                    \$entity = \$model->getEntity(\$objectId);
                }
                break;
        }

        return \$entity;
    }

    /**
     * Set custom form themes, etc.
     */
    protected function getFormView(FormInterface \$form, \$action): FormView
    {
        return \$form->createView();
    }

    /**
     * Get items for index list.
     */
    protected function getIndexItems(\$start, \$limit, \$filter, \$orderBy, \$orderByDir, array \$args = [])
    {
        \$items = \$this->getModel(\$this->getModelName())->getEntities(
            array_merge(
                [
                    \x27start\x27      => \$start,
                    \x27limit\x27      => \$limit,
                    \x27filter\x27     => \$filter,
                    \x27orderBy\x27    => \$orderBy,
                    \x27orderByDir\x27 => \$orderByDir,
                ],
                \$args
            )
        );

        \$count = count(\$items);

        return [\$count, \$items];
    }

    /**
     * Get index route.
     *
     * @return string
     */
    protected function getIndexRoute()
    {
        return \x27mautic_\x27.str_replace(\x27mautic_\x27, \x27\x27, \$this->getRouteBase().\x27_index\x27);
    }

    /**
     * Get the name of the JS onLoad and onUnload methods for ajax.
     *
     * @return mixed
     */
    protected function getJsLoadMethodPrefix()
    {
        return \$this->getModelName();
    }

    /**
     * Get the permission base from the model.
     *
     * @return string
     */
    protected function getPermissionBase()
    {
        return \$this->getModel(\$this->getModelName())->getPermissionBase();
    }

    /**
     * Amend the parameters sent through postActionRedirect.
     */
    protected function getPostActionRedirectArguments(array \$args, \$action): array
    {
        return \$args;
    }

    /**
     * @return string
     */
    protected function getPostActionControllerAction(\$action)
    {
        return \x27index\x27;
    }

    /**
     * Get the route base for getIndexRoute() and getActionRoute() if they do not meet the mautic_*_index and mautic_*_action standards.
     *
     * @return mixed
     */
    protected function getRouteBase()
    {
        return \$this->getModelName();
    }

    /**
     * Provide the name of the column which is used for default ordering.
     *
     * @return string
     */
    protected function getDefaultOrderColumn()
    {
        return \x27name\x27;
    }

    /**
     * Provide the direction for default ordering.
     *
     * @return string
     */
    protected function getDefaultOrderDirection()
    {
        return \x27ASC\x27;
    }

    /**
     * @return mixed
     */
    protected function getSessionBase(\$objectId = null)
    {
        \$base = \$this->getModelName();

        if (null !== \$objectId) {
            \$base .= \x27.\x27.\$objectId;
        }

        return \$base;
    }

    /**
     * Get the template file.
     *
     * @return string
     */
    protected function getTemplateName(\$file)
    {
        \$namespaces = [
            \$this->getTemplateBase(),
            \x27@MauticCore/Standard\x27,
        ];

        foreach (\$namespaces as \$namespace) {
            if (\$this->container->get(\x27twig\x27)->getLoader()->exists(\$namespace.\x27/\x27.\$file)) {
                return \$namespace.\x27/\x27.\$file;
            }
        }

        throw new \\Exception(\"Template {\$file} not found in any of the following places: \".implode(\x27, \x27, \$namespaces).\x27.\x27);
    }

    /**
     * Get template base different than @MauticCore/Standard.
     *
     * @return string
     */
    protected function getTemplateBase()
    {
        return \x27@MauticCore/Standard\x27;
    }

    /**
     * Get custom or core translation.
     *
     * @return string
     */
    protected function getTranslatedString(\$string)
    {
        return \$this->translator->hasId(\$this->getTranslationBase().\x27.\x27.\$string) ? \$this->getTranslationBase()
            .\x27.\x27.\$string : \x27mautic.core.\x27.\$string;
    }

    /**
     * Get the base to override core translation keys.
     *
     * @return string
     */
    protected function getTranslationBase()
    {
        return \x27mautic.\x27.\$this->getModelName();
    }

    /**
     * Amend the parameters sent through delegateView.
     */
    protected function getViewArguments(array \$args, \$action): array
    {
        return \$args;
    }

    /**
     * Return array of options for the form when it\x27s being created.
     *
     * @return array
     */
    protected function getEntityFormOptions()
    {
        return [];
    }

    /**
     * Return array of options update select response.
     *
     * @param string \$updateSelect HTML id of the select
     * @param object \$entity
     * @param string \$nameMethod   name of the entity method holding the name
     * @param string \$groupMethod  name of the entity method holding the select group
     *
     * @return array
     */
    protected function getUpdateSelectParams(\$updateSelect, \$entity, \$nameMethod = \x27getName\x27, \$groupMethod = \x27getLanguage\x27)
    {
        \$options = [
            \x27updateSelect\x27 => \$updateSelect,
            \x27id\x27           => \$entity->getId(),
            \x27name\x27         => \$entity->\$nameMethod(),
        ];

        if (\$groupMethod) {
            \$options[\x27group\x27] = \$entity->\$groupMethod();
        }

        return \$options;
    }

    /**
     * @param string \$timezone
     *
     * @return array
     */
    protected function getViewDateRange(Request \$request, \$objectId, \$returnUrl, \$timezone = \x27local\x27, &\$dateRangeForm = null)
    {
        \$name            = \$this->getSessionBase(\$objectId).\x27.view.daterange\x27;
        \$method          = (\x27POST\x27 === \$request->getMethod()) ? \x27request\x27 : \x27query\x27;
        \$dateRangeValues = \$request->\$method->all()[\x27daterange\x27] ?? \$request->getSession()->get(\$name, []);
        \$request->getSession()->set(\$name, \$dateRangeValues);

        \$dateRangeForm = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$returnUrl]);
        \$dateFrom      = new \\DateTime(\$dateRangeForm[\x27date_from\x27]->getData());
        \$dateFrom->setTime(0, 0, 0);
        \$dateTo = new \\DateTime(\$dateRangeForm[\x27date_to\x27]->getData());
        \$dateTo->setTime(24, 59, 59);

        if (\x27utc\x27 === \$timezone) {
            \$dateFrom = clone \$dateFrom;
            \$dateFrom->setTimezone(new \\DateTimeZone(\x27utc\x27));
            \$dateTo = clone \$dateTo;
            \$dateTo->setTimezone(new \\DateTimeZone(\x27utc\x27));
        }

        return [\$dateFrom, \$dateTo];
    }

    /**
     * @param int \$page
     */
    protected function indexStandard(Request \$request, \$page = null): Response
    {
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \$this->getPermissionBase().\x27:view\x27,
                \$this->getPermissionBase().\x27:viewown\x27,
                \$this->getPermissionBase().\x27:viewother\x27,
                \$this->getPermissionBase().\x27:create\x27,
                \$this->getPermissionBase().\x27:edit\x27,
                \$this->getPermissionBase().\x27:editown\x27,
                \$this->getPermissionBase().\x27:editother\x27,
                \$this->getPermissionBase().\x27:delete\x27,
                \$this->getPermissionBase().\x27:deleteown\x27,
                \$this->getPermissionBase().\x27:deleteother\x27,
                \$this->getPermissionBase().\x27:publish\x27,
                \$this->getPermissionBase().\x27:publishown\x27,
                \$this->getPermissionBase().\x27:publishother\x27,
            ],
            \x27RETURN_ARRAY\x27,
            null,
            true
        );

        if (!\$this->checkActionPermission(\x27index\x27)) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$session = \$request->getSession();
        if (empty(\$page)) {
            \$page = \$session->get(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, 1);
        }

        // set limits
        \$limit = \$session->get(\x27mautic.\x27.\$this->getSessionBase().\x27.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.\x27.\$this->getSessionBase().\x27.filter\x27, \x27\x27));
        \$session->set(\x27mautic.\x27.\$this->getSessionBase().\x27.filter\x27, \$search);

        \$filter = [\x27string\x27 => \$search, \x27force\x27 => []];

        \$model = \$this->getModel(\$this->getModelName());
        \$repo  = \$model->getRepository();

        if (!\$permissions[\$this->getPermissionBase().\x27:viewother\x27]) {
            \$filter[\x27force\x27][] = [\x27column\x27 => \$repo->getTableAlias().\x27.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()];
        }

        \$orderBy    = \$session->get(\x27mautic.\x27.\$this->getSessionBase().\x27.orderby\x27, \$repo->getTableAlias().\x27.\x27.\$this->getDefaultOrderColumn());
        \$orderByDir = \$session->get(\x27mautic.\x27.\$this->getSessionBase().\x27.orderbydir\x27, \$this->getDefaultOrderDirection());

        [\$count, \$items] = \$this->getIndexItems(\$start, \$limit, \$filter, \$orderBy, \$orderByDir);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            \$lastPage = (1 === \$count) ? 1 : (((ceil(\$count / \$limit)) ?: 1) ?: 1);

            \$session->set(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\$this->getIndexRoute(), [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect(
                \$this->getPostActionRedirectArguments(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                        \x27contentTemplate\x27 => \$this->getControllerBase().\x27::\x27.\$this->getPostActionControllerAction(\x27index\x27).\x27Action\x27,
                        \x27passthroughVars\x27 => [
                            \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
                        ],
                    ],
                    \x27index\x27
                )
            );
        }

        // set what page currently on so that we can return here after form submission/cancellation
        \$session->set(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, \$page);

        \$viewParameters = [
            \x27permissionBase\x27  => \$this->getPermissionBase(),
            \x27mauticContent\x27   => \$this->getJsLoadMethodPrefix(),
            \x27sessionVar\x27      => \$this->getSessionBase(),
            \x27actionRoute\x27     => \$this->getActionRoute(),
            \x27indexRoute\x27      => \$this->getIndexRoute(),
            \x27tablePrefix\x27     => \$model->getRepository()->getTableAlias(),
            \x27modelName\x27       => \$this->getModelName(),
            \x27translationBase\x27 => \$this->getTranslationBase(),
            \x27searchValue\x27     => \$search,
            \x27items\x27           => \$items,
            \x27totalItems\x27      => \$count,
            \x27page\x27            => \$page,
            \x27limit\x27           => \$limit,
            \x27permissions\x27     => \$permissions,
            \x27tmpl\x27            => \$request->get(\x27tmpl\x27, \x27index\x27),
        ];

        return \$this->delegateView(
            \$this->getViewArguments(
                [
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \$this->getTemplateName(\x27list.html.twig\x27),
                    \x27passthroughVars\x27 => [
                        \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
                        \x27route\x27         => \$this->generateUrl(\$this->getIndexRoute(), [\x27page\x27 => \$page]),
                    ],
                ],
                \x27index\x27
            )
        );
    }

    /**
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     *
     * @throws \\Exception
     */
    protected function newStandard(Request \$request)
    {
        \$entity = \$this->getFormEntity(\x27new\x27);

        if (!\$this->checkActionPermission(\x27new\x27)) {
            return \$this->accessDenied();
        }

        \$model = \$this->getModel(\$this->getModelName());
        if (!\$model instanceof FormModel) {
            throw new \\Exception(\$model::class.\x27 must extend \x27.FormModel::class);
        }

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, 1);

        \$options = \$this->getEntityFormOptions();
        \$action  = \$this->generateUrl(\$this->getActionRoute(), [\x27objectAction\x27 => \x27new\x27]);
        \$form    = \$model->createForm(\$entity, \$this->formFactory, \$action, \$options);

        // /Check for a submitted form and process it
        \$isPost = \x27POST\x27 === \$request->getMethod();
        \$this->beforeFormProcessed(\$entity, \$form, \x27new\x27, \$isPost);

        if (\$isPost) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    if (\$valid = \$this->beforeEntitySave(\$entity, \$form, \x27new\x27)) {
                        \$model->saveEntity(\$entity);
                        \$this->afterEntitySave(\$entity, \$form, \x27new\x27, \$valid);

                        if (method_exists(\$this, \x27viewAction\x27)) {
                            \$viewParameters = [\x27objectId\x27 => \$entity->getId(), \x27objectAction\x27 => \x27view\x27];
                            \$returnUrl      = \$this->generateUrl(\$this->getActionRoute(), \$viewParameters);
                            \$template       = \$this->getControllerBase().\x27::viewAction\x27;
                        } else {
                            \$viewParameters = [\x27page\x27 => \$page];
                            \$returnUrl      = \$this->generateUrl(\$this->getIndexRoute(), \$viewParameters);
                            \$template       = \$this->getControllerBase().\x27::\x27.\$this->getPostActionControllerAction(\x27new\x27).\x27Action\x27;
                        }
                    }
                }

                \$this->afterFormProcessed(\$valid, \$entity, \$form, \x27new\x27);
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\$this->getIndexRoute(), \$viewParameters);
                \$template       = \$this->getControllerBase().\x27::\x27.\$this->getPostActionControllerAction(\x27new\x27).\x27Action\x27;
            }

            \$passthrough = [
                \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
            ];

            if (\$isInPopup = isset(\$form[\x27updateSelect\x27])) {
                \$template    = false;
                \$passthrough = array_merge(
                    \$passthrough,
                    \$this->getUpdateSelectParams(\$form[\x27updateSelect\x27]->getData(), \$entity)
                );
            }

            if (\$cancelled || (\$valid && !\$this->isFormApplied(\$form))) {
                if (\$isInPopup) {
                    \$passthrough[\x27closeModal\x27] = true;
                }

                return \$this->postActionRedirect(
                    \$this->getPostActionRedirectArguments(
                        [
                            \x27returnUrl\x27       => \$returnUrl,
                            \x27viewParameters\x27  => \$viewParameters,
                            \x27contentTemplate\x27 => \$template,
                            \x27passthroughVars\x27 => \$passthrough,
                            \x27entity\x27          => \$entity,
                        ],
                        \x27new\x27
                    )
                );
            } elseif (\$valid && \$this->isFormApplied(\$form)) {
                return \$this->editAction(\$request, \$entity->getId(), true);
            }
        }

        \$delegateArgs = [
            \x27viewParameters\x27 => [
                \x27permissionBase\x27  => \$this->getPermissionBase(),
                \x27mauticContent\x27   => \$this->getJsLoadMethodPrefix(),
                \x27actionRoute\x27     => \$this->getActionRoute(),
                \x27indexRoute\x27      => \$this->getIndexRoute(),
                \x27tablePrefix\x27     => \$model->getRepository()->getTableAlias(),
                \x27modelName\x27       => \$this->getModelName(),
                \x27translationBase\x27 => \$this->getTranslationBase(),
                \x27tmpl\x27            => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27entity\x27          => \$entity,
                \x27form\x27            => \$this->getFormView(\$form, \x27new\x27),
            ],
            \x27contentTemplate\x27 => \$this->getTemplateName(\x27form.html.twig\x27),
            \x27passthroughVars\x27 => [
                \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
                \x27route\x27         => \$this->generateUrl(
                    \$this->getActionRoute(),
                    [
                        \x27objectAction\x27 => (!empty(\$valid) ? \x27edit\x27 : \x27new\x27), // valid means a new form was applied
                        \x27objectId\x27     => (\$entity) ? \$entity->getId() : 0,
                    ]
                ),
                \x27validationError\x27 => \$this->getFormErrorForBuilder(\$form),
            ],
            \x27entity\x27 => \$entity,
            \x27form\x27   => \$form,
        ];

        return \$this->delegateView(
            \$this->getViewArguments(\$delegateArgs, \x27new\x27)
        );
    }

    /**
     * @param string|null \$name
     */
    protected function setListFilters(\$name = null)
    {
        return parent::setListFilters(\$name ?: \$this->getSessionBase());
    }

    /**
     * @param string|null \$logObject
     * @param string|null \$logBundle
     * @param string|null \$listPage
     * @param string      \$itemName
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    protected function viewStandard(Request \$request, \$objectId, \$logObject = null, \$logBundle = null, \$listPage = null, \$itemName = \x27item\x27)
    {
        \$model    = \$this->getModel(\$this->getModelName());
        \$entity   = \$model->getEntity(\$objectId);

        if (null === \$entity) {
            \$page = \$request->getSession()->get(\x27mautic.\x27.\$this->getSessionBase().\x27.page\x27, 1);

            return \$this->postActionRedirect(
                \$this->getPostActionRedirectArguments(
                    [
                        \x27returnUrl\x27       => \$this->generateUrl(\$this->getIndexRoute(), [\x27page\x27 => \$page]),
                        \x27viewParameters\x27  => [\x27page\x27 => \$page],
                        \x27contentTemplate\x27 => \$this->getControllerBase().\x27::\x27.\$this->getPostActionControllerAction(\x27view\x27).\x27Action\x27,
                        \x27passthroughVars\x27 => [
                            \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
                        ],
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \$this->getTranslatedString(\x27error.notfound\x27),
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ],
                    \x27view\x27
                )
            );
        } elseif (!\$this->checkActionPermission(\x27view\x27, \$entity)) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        // Audit log entries
        \$logs = (\$logObject) ? \$this->getModel(\x27core.auditlog\x27)->getLogForObject(\$logObject, \$objectId, \$entity->getDateAdded(), 10, \$logBundle) : [];

        // Generate route
        \$routeVars = [
            \x27objectAction\x27 => \x27view\x27,
            \x27objectId\x27     => \$entity->getId(),
        ];
        if (null !== \$listPage) {
            \$routeVars[\x27listPage\x27] = \$listPage;
        }
        \$route = \$this->generateUrl(\$this->getActionRoute(), \$routeVars);

        \$delegateArgs = [
            \x27viewParameters\x27 => [
                \$itemName     => \$entity,
                \x27logs\x27        => \$logs,
                \x27tmpl\x27        => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27details\x27) : \x27details\x27,
                \x27permissions\x27 => \$this->security->isGranted(
                    [
                        \$this->getPermissionBase().\x27:view\x27,
                        \$this->getPermissionBase().\x27:viewown\x27,
                        \$this->getPermissionBase().\x27:viewother\x27,
                        \$this->getPermissionBase().\x27:create\x27,
                        \$this->getPermissionBase().\x27:edit\x27,
                        \$this->getPermissionBase().\x27:editown\x27,
                        \$this->getPermissionBase().\x27:editother\x27,
                        \$this->getPermissionBase().\x27:delete\x27,
                        \$this->getPermissionBase().\x27:deleteown\x27,
                        \$this->getPermissionBase().\x27:deleteother\x27,
                        \$this->getPermissionBase().\x27:publish\x27,
                        \$this->getPermissionBase().\x27:publishown\x27,
                        \$this->getPermissionBase().\x27:publishother\x27,
                    ],
                    \x27RETURN_ARRAY\x27,
                    null,
                    true
                ),
                \x27enableExportPermission\x27 => \$this->security->isAdmin() || \$this->security->isGranted(\$entity::ENTITY_NAME.\x27:export:enable\x27, \x27MATCH_ONE\x27),
            ],
            \x27contentTemplate\x27 => \$this->getTemplateName(\x27details.html.twig\x27),
            \x27passthroughVars\x27 => [
                \x27mauticContent\x27 => \$this->getJsLoadMethodPrefix(),
                \x27route\x27         => \$route,
            ],
            \x27objectId\x27 => \$objectId,
            \x27entity\x27   => \$entity,
        ];

        return \$this->delegateView(
            \$this->getViewArguments(\$delegateArgs, \x27view\x27)
        );
    }

    protected function getDataForExport(AbstractCommonModel \$model, array \$args, ?callable \$resultsCallback = null, ?int \$start = 0)
    {
        return parent::getDataForExport(\$model, \$args, \$resultsCallback, \$start);
    }

    /**
     * If the \$entity supports optimistic locking, entity\x27s current version is set to the \$form for a later comparison.
     *
     * @param mixed \$entity
     */
    protected function setOptimisticLockVersion(\$entity, FormInterface \$form): void
    {
        if (!\$entity instanceof OptimisticLockInterface) {
            return;
        }

        \$form->get(\$entity->getVersionField())
            ->setData(\$entity->getVersion());
    }

    /**
     * If the \$entity supports optimistic locking, entity\x27s current version is compared to the value in the \$form.
     *
     * @param mixed \$entity
     */
    protected function checkOptimisticLockVersion(\$entity, FormInterface \$form, bool \$isClone): bool
    {
        if (\$isClone || !\$entity instanceof OptimisticLockInterface) {
            return true;
        }

        \$version = (int) \$form->get(\$entity->getVersionField())
            ->getData();

        if (!\$version) {
            throw new \\LogicException(sprintf(\x27A version is required for entities that implement \"%s\"\x27, OptimisticLockInterface::class));
        }

        if (\$version !== \$entity->getVersion()) {
            \$form->addError(
                new FormError(
                    \$this->translator->trans(\x27mautic.core.optimistic_lock.changed_by_someone_else_error\x27)
                )
            );

            return false;
        }

        \$entity->markForVersionIncrement();

        return true;
    }

    public function returnOptimizedResponse(Request \$request, FormInterface \$form, string \$link, string \$content, string \$route, array \$data = []): ?JsonResponse
    {
        if (\$request->request->get(\x27is_optimized_response\x27, false)) {
            return new JsonResponse(
                \$data + [
                    \x27activeLink\x27      => \$link,
                    \x27mauticContent\x27   => \$content,
                    \x27route\x27           => \$route,
                    \x27validationError\x27 => \$this->getFormErrorForBuilder(\$form),
                    \x27flashes\x27         => \$this->getFlashContent(),
                ]
            );
        }

        return null;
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
        return "@bundles/CoreBundle/Controller/AbstractStandardFormController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/AbstractStandardFormController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/AbstractStandardFormController.php");
    }
}
