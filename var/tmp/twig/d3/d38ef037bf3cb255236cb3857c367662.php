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

/* @bundles/UserBundle/Controller/RoleController.php */
class __TwigTemplate_19fb6faad18fc9e5a495a3f0c0a9f61d extends Template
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

namespace Mautic\\UserBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\UserBundle\\Entity;
use Mautic\\UserBundle\\Entity\\PermissionRepository;
use Mautic\\UserBundle\\Entity\\UserRepository;
use Mautic\\UserBundle\\Model\\RoleModel;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Exception\\PreconditionRequiredHttpException;

class RoleController extends FormController
{
    /**
     * @param int|string|null \$objectId
     *
     * @return string
     */
    protected function getSessionBase(\$objectId = null)
    {
        \$base = \x27role\x27;

        if (null !== \$objectId) {
            \$base .= \x27.\x27.\$objectId;
        }

        return \$base;
    }

    /**
     * Generate\x27s default role list view.
     *
     * @param int \$page
     *
     * @return Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$page = 1)
    {
        if (!\$this->security->isGranted(\x27user:roles:view\x27)) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$pageHelper = \$pageHelperFactory->make(\x27mautic.role\x27, \$page);

        \$limit      = \$pageHelper->getLimit();
        \$start      = \$pageHelper->getStart();
        \$orderBy    = \$request->getSession()->get(\x27mautic.role.orderby\x27, \x27r.name\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.role.orderbydir\x27, \x27ASC\x27);
        \$filter     = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.role.filter\x27, \x27\x27));
        \$tmpl       = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;
        \$model      = \$this->getModel(\x27user.role\x27);
        \\assert(\$model instanceof RoleModel);
        \$items = \$model->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$request->getSession()->set(\x27mautic.role.filter\x27, \$filter);

        \$count = count(\$items);
        if (\$count && \$count < (\$start + 1)) {
            \$lastPage  = \$pageHelper->countPage(\$count);
            \$returnUrl = \$this->generateUrl(\x27mautic_role_index\x27, [\x27page\x27 => \$lastPage]);
            \$pageHelper->rememberPage(\$lastPage);

            return \$this->postActionRedirect([
                \x27returnUrl\x27      => \$returnUrl,
                \x27viewParameters\x27 => [
                    \x27page\x27 => \$lastPage,
                    \x27tmpl\x27 => \$tmpl,
                ],
                \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\RoleController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_role_index\x27,
                    \x27mauticContent\x27 => \x27role\x27,
                ],
            ]);
        }

        \$pageHelper->rememberPage(\$page);

        return \$this->delegateView([
            \x27viewParameters\x27  => [
                \x27items\x27       => \$items,
                \x27searchValue\x27 => \$filter,
                \x27page\x27        => \$page,
                \x27limit\x27       => \$limit,
                \x27tmpl\x27        => \$tmpl,
                \x27permissions\x27 => [
                    \x27create\x27 => \$this->security->isGranted(\x27user:roles:create\x27),
                    \x27edit\x27   => \$this->security->isGranted(\x27user:roles:edit\x27),
                    \x27delete\x27 => \$this->security->isGranted(\x27user:roles:delete\x27),
                ],
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/Role/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27         => \$this->generateUrl(\x27mautic_role_index\x27, [\x27page\x27 => \$page]),
                \x27mauticContent\x27 => \x27role\x27,
            ],
        ]);
    }

    /**
     * Generate\x27s new role form and processes post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request)
    {
        if (!\$this->security->isGranted(\x27user:roles:create\x27)) {
            return \$this->accessDenied();
        }

        // retrieve the entity
        \$entity = new Entity\\Role();
        \$model  = \$this->getModel(\x27user.role\x27);
        \\assert(\$model instanceof RoleModel);

        // set the return URL for post actions
        \$returnUrl = \$this->generateUrl(\x27mautic_role_index\x27);

        // set the page we came from
        \$page   = \$request->getSession()->get(\x27mautic.role.page\x27, 1);
        \$action = \$this->generateUrl(\x27mautic_role_action\x27, [\x27objectAction\x27 => \x27new\x27]);

        // get the user form factory
        \$permissionsConfig = \$this->getPermissionsConfig(\$entity);
        \$form              = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27permissionsConfig\x27 => \$permissionsConfig[\x27config\x27]]);

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // set the permissions
                    \$role        = \$request->request->all()[\x27role\x27] ?? [];
                    \$permissions = \$role[\x27permissions\x27] ?? null;
                    \$model->setRolePermissions(\$entity, \$permissions);

                    // form is valid so process the data
                    \$model->saveEntity(\$entity);

                    \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                        \x27%name%\x27      => \$entity->getName(),
                        \x27%menu_link%\x27 => \x27mautic_role_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_role_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]),
                    ]);
                }
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect([
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\RoleController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_role_index\x27,
                        \x27mauticContent\x27 => \x27role\x27,
                    ],
                ]);
            } elseif (\$valid) {
                return \$this->editAction(\$request, \$entity->getId(), true);
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27              => \$form->createView(),
                \x27permissionsConfig\x27 => \$permissionsConfig,
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/Role/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27     => \x27#mautic_role_new\x27,
                \x27route\x27          => \$this->generateUrl(\x27mautic_role_action\x27, [\x27objectAction\x27 => \x27new\x27]),
                \x27mauticContent\x27  => \x27role\x27,
                \x27permissionList\x27 => \$permissionsConfig[\x27list\x27],
            ],
        ]);
    }

    /**
     * Generate\x27s role edit form and processes post data.
     *
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|Response
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false)
    {
        if (!\$this->security->isGranted(\x27user:roles:edit\x27)) {
            return \$this->accessDenied();
        }

        /** @var RoleModel \$model */
        \$model  = \$this->getModel(\x27user.role\x27);
        \$entity = \$model->getEntity(\$objectId);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.role.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_role_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\RoleController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_role_index\x27,
                \x27mauticContent\x27 => \x27role\x27,
            ],
        ];

        // user not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.user.role.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27user.role\x27);
        }

        \$permissionsConfig = \$this->getPermissionsConfig(\$entity);
        \$action            = \$this->generateUrl(\x27mautic_role_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form              = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27permissionsConfig\x27 => \$permissionsConfig[\x27config\x27]]);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$request->getMethod()) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // set the permissions
                    \$role        = \$request->request->all()[\x27role\x27] ?? [];
                    \$permissions = \$role[\x27permissions\x27] ?? null;
                    \$model->setRolePermissions(\$entity, \$permissions);

                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                        \x27%name%\x27      => \$entity->getName(),
                        \x27%menu_link%\x27 => \x27mautic_role_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_role_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]),
                    ]);
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$entity);
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(\$postActionVars);
            }
            // the form has to be rebuilt because the permissions were updated
            \$permissionsConfig = \$this->getPermissionsConfig(\$entity);
            \$form              = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27permissionsConfig\x27 => \$permissionsConfig[\x27config\x27]]);
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27              => \$form->createView(),
                \x27permissionsConfig\x27 => \$permissionsConfig,
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/Role/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27     => \x27#mautic_role_index\x27,
                \x27route\x27          => \$action,
                \x27mauticContent\x27  => \x27role\x27,
                \x27permissionList\x27 => \$permissionsConfig[\x27list\x27],
            ],
        ]);
    }

    private function getPermissionsConfig(Entity\\Role \$role): array
    {
        \$permissionObjects = \$this->security->getPermissionObjects();
        \$translator        = \$this->translator;
        \$permissionRepo    = \$this->doctrine->getRepository(Entity\\Permission::class);
        \\assert(\$permissionRepo instanceof PermissionRepository);

        \$permissionsArray = (\$role->getId()) ? \$permissionRepo->getPermissionsByRole(\$role, true) : [];

        \$permissions     = [];
        \$permissionsList = [];
        /** @var \\Mautic\\CoreBundle\\Security\\Permissions\\AbstractPermissions \$object */
        foreach (\$permissionObjects as \$object) {
            if (!is_object(\$object)) {
                continue;
            }

            if (\$object->isEnabled()) {
                \$bundle = \$object->getName();
                \$label  = \$translator->trans(\"mautic.{\$bundle}.permissions.header\");

                // convert the permission bits from the db into readable names
                \$data = \$object->convertBitsToPermissionNames(\$permissionsArray);

                // get the ratio of granted/total
                [\$granted, \$total] = \$object->getPermissionRatio(\$data);

                \$permissions[\$bundle] = [
                    \x27label\x27            => \$label,
                    \x27permissionObject\x27 => \$object,
                    \x27ratio\x27            => [\$granted, \$total],
                    \x27data\x27             => \$data,
                ];

                \$perms = \$object->getPermissions();
                foreach (\$perms as \$level => \$perm) {
                    \$levelPerms = array_keys(\$perm);
                    \$object->parseForJavascript(\$levelPerms);
                    \$permissionsList[\$bundle][\$level] = \$levelPerms;
                }
            }
        }

        // order permissions by label
        uasort(\$permissions, fn (\$a, \$b): int => strnatcmp(\$a[\x27label\x27], \$b[\x27label\x27]));

        return [\x27config\x27 => \$permissions, \x27list\x27 => \$permissionsList];
    }

    /**
     * Delete\x27s a role.
     *
     * @param int \$objectId
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        if (!\$this->security->isGranted(\x27user:roles:delete\x27)) {
            return \$this->accessDenied();
        }

        \$page           = \$request->getSession()->get(\x27mautic.role.page\x27, 1);
        \$returnUrl      = \$this->generateUrl(\x27mautic_role_index\x27, [\x27page\x27 => \$page]);
        \$success        = 0;
        \$flashes        = [];
        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\RoleController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_role_index\x27,
                \x27success\x27       => \$success,
                \x27mauticContent\x27 => \x27role\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            try {
                \$model = \$this->getModel(\x27user.role\x27);
                \\assert(\$model instanceof RoleModel);
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.user.role.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (\$model->isLocked(\$entity)) {
                    return \$this->isLocked(\$postActionVars, \$entity, \x27user.role\x27);
                } else {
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
                }
            } catch (PreconditionRequiredHttpException \$e) {
                \$flashes[] = [
                    \x27type\x27 => \x27error\x27,
                    \x27msg\x27  => \$e->getMessage(),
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
     */
    public function batchDeleteAction(Request \$request, RoleModel \$model): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.role.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_role_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\RoleController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_role_index\x27,
                \x27mauticContent\x27 => \x27role\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27\x27));
            \$deleteIds = [];
            \$userRepo  = \$this->doctrine->getRepository(Entity\\User::class);
            \\assert(\$userRepo instanceof UserRepository);

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);
                \$users  = \$userRepo->findByRole(\$entity);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.user.role.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (count(\$users)) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.user.role.error.deletenotallowed\x27,
                        \x27msgVars\x27 => [\x27%name%\x27 => \$entity->getName()],
                    ];
                } elseif (!\$this->security->isGranted(\x27user:roles:delete\x27)) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27user.role\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.user.role.notice.batch_deleted\x27,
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
        return "@bundles/UserBundle/Controller/RoleController.php";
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
        return new Source("", "@bundles/UserBundle/Controller/RoleController.php", "/var/www/html/mautic/app/bundles/UserBundle/Controller/RoleController.php");
    }
}
