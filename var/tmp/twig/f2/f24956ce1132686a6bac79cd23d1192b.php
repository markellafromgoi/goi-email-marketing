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

/* @bundles/ProjectBundle/Controller/ProjectController.php */
class __TwigTemplate_cad95748dffd1a32bf7e8a452980eafd extends Template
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

declare(strict_types=1);

namespace Mautic\\ProjectBundle\\Controller;

use Doctrine\\DBAL\\Exception\\ForeignKeyConstraintViolationException;
use Doctrine\\ORM\\EntityNotFoundException;
use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\ProjectBundle\\Entity\\Project;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectAddEntityType;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectEntityType;
use Mautic\\ProjectBundle\\Model\\ProjectModel;
use Mautic\\ProjectBundle\\Security\\Permissions\\ProjectPermissions;
use Mautic\\ProjectBundle\\Service\\ProjectEntityLoaderService;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;

final class ProjectController extends AbstractFormController
{
    public const ROUTE_INDEX     = \x27mautic_project_index\x27;
    private const ROUTE_ACTION   = \x27mautic_project_action\x27;
    private const LINK_ID_INDEX  = \x27#\x27.self::ROUTE_INDEX;
    private const TEMPLATE_INDEX = \x27Mautic\\ProjectBundle\\Controller\\ProjectController::indexAction\x27;
    private const TEMPLATE_FORM  = \x27@MauticProject/Project/form.html.twig\x27;

    public function indexAction(Request \$request, ProjectModel \$projectModel, CorePermissions \$corePermissions, ProjectEntityLoaderService \$entityLoader, int \$page = 1): Response
    {
        \$session = \$request->getSession();

        \$permissions = \$corePermissions->isGranted([
            ProjectPermissions::CAN_VIEW,
            ProjectPermissions::CAN_EDIT,
            ProjectPermissions::CAN_CREATE,
            ProjectPermissions::CAN_DELETE,
        ], \x27RETURN_ARRAY\x27);

        if (!\$permissions[ProjectPermissions::CAN_VIEW]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$limit = \$session->get(\x27mautic.project.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.projects.filter\x27, \x27\x27));
        \$session->set(\x27mautic.projects.filter\x27, \$search);

        \$orderBy    = \$session->get(\x27mautic.projects.orderby\x27, \x27p.dateModified\x27);
        \$orderByDir = \$session->get(\x27mautic.projects.orderbydir\x27, \x27DESC\x27);
        \$filter     = \x27\x27;

        if (\$search) {
            \$filter = [\x27string\x27 => \$search];
        }

        \$tmpl  = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;
        \$items = \$projectModel->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        // Calculate entity counts for each project
        \$entityTypes = \$entityLoader->getEntityTypesWithViewPermissions();
        foreach (\$items as \$project) {
            \$projectEntities = \$entityLoader->getProjectEntities(\$project, \$entityTypes);
            \$totalCount      = 0;
            foreach (\$projectEntities as \$entityData) {
                \$totalCount += \$entityData[\x27count\x27];
            }
            \$project->entitiesCount = \$totalCount;
        }

        \$count = count(\$items);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (ceil(\$count / \$limit)) ?: 1;
            }
            \$session->set(\x27mautic.projects.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(self::ROUTE_INDEX, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27      => \$returnUrl,
                \x27viewParameters\x27 => [
                    \x27page\x27 => \$lastPage,
                    \x27tmpl\x27 => \$tmpl,
                ],
                \x27contentTemplate\x27 => self::TEMPLATE_INDEX,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => self::LINK_ID_INDEX,
                    \x27mauticContent\x27 => \x27project\x27,
                ],
            ]);
        }

        \$session->set(\x27mautic.project.page\x27, \$page);

        return \$this->delegateView([
            \x27viewParameters\x27  => [
                \x27items\x27         => \$items,
                \x27page\x27          => \$page,
                \x27limit\x27         => \$limit,
                \x27permissions\x27   => \$permissions,
                \x27security\x27      => \$corePermissions,
                \x27tmpl\x27          => \$tmpl,
                \x27currentUser\x27   => \$this->user,
                \x27searchValue\x27   => \$search,
            ],
            \x27contentTemplate\x27 => \x27@MauticProject/Project/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => self::LINK_ID_INDEX,
                \x27route\x27         => \$this->generateUrl(self::ROUTE_INDEX, [\x27page\x27 => \$page]),
                \x27mauticContent\x27 => \x27projects\x27,
            ],
        ]);
    }

    public function newAction(Request \$request, ProjectModel \$projectModel, FormFactoryInterface \$formFactory, CorePermissions \$corePermissions): Response
    {
        if (!\$corePermissions->isGranted(ProjectPermissions::CAN_CREATE)) {
            return \$this->accessDenied();
        }

        \$project   = new Project();
        \$page      = \$request->getSession()->get(\x27mautic.project.page\x27, 1);
        \$returnUrl = \$this->generateUrl(self::ROUTE_INDEX, [\x27page\x27 => \$page]);
        \$action    = \$this->generateUrl(self::ROUTE_ACTION, [\x27objectAction\x27 => \x27new\x27]);

        \$form = \$this->buildForm(\$project, \$action, \$formFactory);

        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid     = \$this->isFormValid(\$form);
            \$cancelled = \$this->isFormCancelled(\$form);
            if (!\$cancelled && \$valid) {
                \$projectModel->saveEntity(\$project);
                \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                    \x27%name%\x27      => \$project->getName(),
                    \x27%menu_link%\x27 => self::ROUTE_INDEX,
                    \x27%url%\x27       => \$this->generateUrl(self::ROUTE_ACTION, [
                        \x27objectAction\x27 => \x27edit\x27,
                        \x27objectId\x27     => \$project->getId(),
                    ]),
                ]);
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect([
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => self::TEMPLATE_INDEX,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => self::LINK_ID_INDEX,
                        \x27mauticContent\x27 => \x27project\x27,
                    ],
                ]);
            }

            if (\$valid) {
                return \$this->editAction(\$project->getId(), \$request, \$projectModel, \$formFactory, \$corePermissions, true);
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27   => \$form->createView(),
                \x27entity\x27 => \$project,
            ],
            \x27contentTemplate\x27 => self::TEMPLATE_FORM,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => self::LINK_ID_INDEX,
                \x27route\x27         => \$this->generateUrl(self::ROUTE_ACTION, [\x27objectAction\x27 => \x27new\x27]),
                \x27mauticContent\x27 => \x27project\x27,
            ],
        ]);
    }

    public function editAction(string|int \$objectId, Request \$request, ProjectModel \$projectModel, FormFactoryInterface \$formFactory, CorePermissions \$corePermissions, bool \$ignorePost = false): Response
    {
        if (!\$corePermissions->isGranted(ProjectPermissions::CAN_EDIT)) {
            return \$this->accessDenied();
        }

        \$postActionVars = \$this->getPostActionVars(\$request, \$objectId);

        try {
            /** @var ?Project \$project */
            \$project = \$projectModel->getEntity(\$objectId);

            if (!\$project instanceof Project) {
                throw new EntityNotFoundException(sprintf(\x27Project with id %s not found.\x27, \$objectId));
            }

            \$action = \$this->generateUrl(self::ROUTE_ACTION, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
            \$form   = \$this->buildForm(\$project, \$action, \$formFactory);

            if (!\$ignorePost && \x27POST\x27 === \$request->getMethod()) {
                if (\$this->isFormCancelled(\$form)) {
                    return \$this->postActionRedirect(\$postActionVars);
                }

                if (\$this->isFormValid(\$form)) {
                    \$projectModel->saveEntity(\$project, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                        \x27%name%\x27      => \$project->getName(),
                        \x27%menu_link%\x27 => self::ROUTE_INDEX,
                        \x27%url%\x27       => \$this->generateUrl(self::ROUTE_ACTION, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$project->getId(),
                        ]),
                    ]);

                    if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        \$contentTemplate                     = self::TEMPLATE_FORM;
                        \$postActionVars[\x27contentTemplate\x27]   = \$contentTemplate;
                        \$postActionVars[\x27forwardController\x27] = false;
                        \$postActionVars[\x27returnUrl\x27]         = \$this->generateUrl(self::ROUTE_ACTION, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$project->getId(),
                        ]);

                        // Re-create the form once more with the fresh project and action.
                        // The alias was empty on redirect after cloning.
                        \$editAction = \$this->generateUrl(self::ROUTE_ACTION, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$project->getId()]);
                        \$form       = \$this->buildForm(\$project, \$editAction, \$formFactory);

                        \$postActionVars[\x27viewParameters\x27] = [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27entity\x27       => \$project,
                            \x27objectId\x27     => \$project->getId(),
                            \x27form\x27         => \$form->createView(),
                        ];

                        return \$this->postActionRedirect(\$postActionVars);
                    }

                    // Redirect to view action after successful edit
                    \$viewUrl = \$this->generateUrl(self::ROUTE_ACTION, [
                        \x27objectAction\x27 => \x27view\x27,
                        \x27objectId\x27     => \$project->getId(),
                    ]);

                    return \$this->redirect(\$viewUrl);
                }
            }

            return \$this->delegateView([
                \x27viewParameters\x27 => [
                    \x27form\x27           => \$form->createView(),
                    \x27entity\x27         => \$project,
                    \x27currentProject\x27 => \$project->getId(),
                ],
                \x27contentTemplate\x27 => self::TEMPLATE_FORM,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => self::LINK_ID_INDEX,
                    \x27route\x27         => \$action,
                    \x27mauticContent\x27 => \x27project\x27,
                ],
            ]);
        } catch (AccessDeniedException) {
            return \$this->accessDenied();
        } catch (EntityNotFoundException) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.project.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        }
    }

    /**
     * @return array<mixed>
     */
    private function getPostActionVars(Request \$request, string|int|null \$objectId = null): array
    {
        if (\$objectId) {
            \$returnUrl       = \$this->generateUrl(self::ROUTE_ACTION, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
            \$viewParameters  = [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId];
            \$contentTemplate = \x27Mautic\\ProjectBundle\\Controller\\ProjectController::viewAction\x27;
        } else {
            \$page            = \$request->getSession()->get(\x27mautic.project.page\x27, 1);
            \$returnUrl       = \$this->generateUrl(self::ROUTE_INDEX, [\x27page\x27 => \$page]);
            \$viewParameters  = [\x27page\x27 => \$page];
            \$contentTemplate = self::TEMPLATE_INDEX;
        }

        return [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => \$viewParameters,
            \x27contentTemplate\x27 => \$contentTemplate,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => self::LINK_ID_INDEX,
                \x27mauticContent\x27 => \x27project\x27,
            ],
        ];
    }

    public function viewAction(string|int \$objectId, Request \$request, ProjectModel \$projectModel, CorePermissions \$corePermissions, ProjectEntityLoaderService \$entityLoader): Response
    {
        /** @var ?Project \$project */
        \$project = \$projectModel->getEntity(\$objectId);

        \$page = \$request->getSession()->get(\x27mautic.project.page\x27, 1);
        if (null === \$project) {
            \$returnUrl = \$this->generateUrl(self::ROUTE_INDEX, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$page],
                \x27contentTemplate\x27 => self::TEMPLATE_INDEX,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => self::LINK_ID_INDEX,
                    \x27mauticContent\x27 => \x27project\x27,
                ],
                \x27flashes\x27 => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.project.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        }

        if (!\$corePermissions->isGranted(ProjectPermissions::CAN_VIEW)) {
            return \$this->accessDenied();
        }

        \$entityTypes     = \$entityLoader->getEntityTypesWithViewPermissions();
        \$projectEntities = \$entityLoader->getProjectEntities(\$project, \$entityTypes);

        return \$this->delegateView([
            \x27returnUrl\x27      => \$this->generateUrl(self::ROUTE_ACTION, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$project->getId()]),
            \x27viewParameters\x27 => [
                \x27project\x27         => \$project,
                \x27projectEntities\x27 => \$projectEntities,
                \x27entityTypes\x27     => \$entityTypes,
            ],
            \x27contentTemplate\x27 => \x27@MauticProject/Project/details.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => self::LINK_ID_INDEX,
                \x27mauticContent\x27 => \x27project\x27,
            ],
        ]);
    }

    public function deleteAction(string \$objectId, Request \$request, ProjectModel \$projectModel, CorePermissions \$corePermissions): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.project.page\x27, 1);
        \$returnUrl = \$this->generateUrl(self::ROUTE_INDEX, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => self::TEMPLATE_INDEX,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => self::LINK_ID_INDEX,
                \x27mauticContent\x27 => \x27project\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var ?Project \$project */
            \$project = \$projectModel->getEntity(\$objectId);

            if (null === \$project) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.project.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$corePermissions->isGranted(ProjectPermissions::CAN_DELETE)) {
                return \$this->accessDenied();
            }

            \$projectModel->deleteEntity(\$project);

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$project->getName(),
                    \x27%id%\x27   => \$objectId,
                ],
            ];
        }

        return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
    }

    public function batchDeleteAction(Request \$request, ProjectModel \$projectModel, CorePermissions \$corePermissions): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.project.page\x27, 1);
        \$returnUrl = \$this->generateUrl(self::ROUTE_INDEX, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => self::TEMPLATE_INDEX,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => self::LINK_ID_INDEX,
                \x27mauticContent\x27 => \x27project\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$projectModel->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.project.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$corePermissions->isGranted(ProjectPermissions::CAN_DELETE)) {
                    \$flashes[] = \$this->accessDenied(true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                try {
                    \$entities = \$projectModel->deleteEntities(\$deleteIds);
                } catch (ForeignKeyConstraintViolationException) {
                    \$flashes[] = [
                        \x27type\x27 => \x27notice\x27,
                        \x27msg\x27  => \x27mautic.project.error.cannotbedeleted\x27,
                    ];

                    return \$this->postActionRedirect(
                        array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes])
                    );
                }

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.project.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$entities),
                    ],
                ];
            }
        }

        return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
    }

    public function selectEntityTypeAction(Request \$request, ProjectModel \$projectModel, CorePermissions \$corePermissions, ProjectEntityLoaderService \$entityLoader): Response
    {
        if (!\$corePermissions->isGranted(ProjectPermissions::CAN_EDIT)) {
            return \$this->accessDenied();
        }

        \$projectId = \$request->get(\x27objectId\x27);

        /** @var ?Project \$project */
        \$project = \$projectModel->getEntity(\$projectId);
        if (!\$project instanceof Project) {
            return \$this->notFound();
        }

        // Get available entity types
        \$entityTypes = \$entityLoader->getEntityTypesWithEditPermissions();

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27project\x27     => \$project,
                \x27entityTypes\x27 => \$entityTypes,
            ],
            \x27contentTemplate\x27 => \x27@MauticProject/Project/select_entity_type_modal.html.twig\x27,
        ]);
    }

    public function addEntityAction(Request \$request, ProjectModel \$projectModel, CorePermissions \$corePermissions, FormFactoryInterface \$formFactory, ProjectEntityLoaderService \$entityLoader): Response
    {
        if (!\$corePermissions->isGranted(ProjectPermissions::CAN_EDIT)) {
            return \$this->accessDenied();
        }

        \$projectId  = \$request->get(\x27objectId\x27);
        \$entityType = \$request->get(\x27entityType\x27);

        /** @var ?Project \$project */
        \$project = \$projectModel->getEntity(\$projectId);
        if (!\$project instanceof Project) {
            return \$this->notFound();
        }

        // Validate entity type
        \$entityTypes = \$entityLoader->getEntityTypesWithEditPermissions();
        if (!isset(\$entityTypes[\$entityType])) {
            \$returnUrl = \$this->generateUrl(self::ROUTE_ACTION, [
                \x27objectAction\x27 => \x27view\x27,
                \x27objectId\x27     => \$projectId,
            ]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$projectId],
                \x27contentTemplate\x27 => \x27Mautic\\ProjectBundle\\Controller\\ProjectController::viewAction\x27,
                \x27passthroughVars\x27 => [
                    \x27closeModal\x27 => 1,
                    \x27route\x27      => false,
                ],
                \x27flashes\x27 => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.project.error.invalid_entity_type\x27,
                        \x27msgVars\x27 => [\x27%type%\x27 => \$entityType],
                    ],
                ],
            ]);
        }

        // Generate the form action URL
        \$action = \$this->generateUrl(\x27mautic_project_action\x27, [
            \x27objectAction\x27 => \x27addEntity\x27,
            \x27objectId\x27     => \$project->getId(),
            \x27entityType\x27   => \$entityType,
        ]);

        // Create the form
        \$form = \$formFactory->create(ProjectAddEntityType::class, [], [
            \x27action\x27     => \$action,
            \x27entityType\x27 => \$entityType,
            \x27projectId\x27  => \$project->getId(),
        ]);

        if (\x27POST\x27 === \$request->getMethod()) {
            \$flashes   = [];
            \$returnUrl = \$this->generateUrl(self::ROUTE_ACTION, [
                \x27objectAction\x27 => \x27view\x27,
                \x27objectId\x27     => \$projectId,
            ]);

            \$postActionVars = [
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$projectId],
                \x27contentTemplate\x27 => \x27Mautic\\ProjectBundle\\Controller\\ProjectController::viewAction\x27,
                \x27passthroughVars\x27 => [
                    \x27closeModal\x27 => 1,
                    \x27route\x27      => false,
                ],
            ];

            \$isCancelled = \$this->isFormCancelled(\$form);
            \$isValid     = \$this->isFormValid(\$form);

            if (\$isCancelled || !\$isValid) {
                return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
            }

            \$data      = \$form->getData();
            \$entityIds = \$data[\x27entityIds\x27] ?? [];

            if (empty(\$entityIds)) {
                return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
            }

            // Get entity types configuration
            \$entityTypes = \$entityLoader->getEntityTypesWithEditPermissions();
            if (!isset(\$entityTypes[\$entityType])) {
                \$flashes[] = [
                    \x27type\x27 => \x27error\x27,
                    \x27msg\x27  => \x27mautic.core.error.badrequest\x27,
                ];

                return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
            }

            \$entityConfig = \$entityTypes[\$entityType];
            \$addedCount   = 0;

            foreach (\$entityIds as \$entityId) {
                \$entity = \$entityConfig->model->getEntity(\$entityId);
                if (!\$entity) {
                    continue;
                }

                // Check if entity is not already in project
                if (\$entity->getProjects()->contains(\$project)) {
                    continue;
                }

                \$entity->addProject(\$project);
                \$this->doctrine->getManager()->persist(\$entity);
                ++\$addedCount;
            }

            if (\$addedCount > 0) {
                \$this->doctrine->getManager()->flush();
                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.project.notice.entities_added\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27   => \$addedCount,
                        \x27%project%\x27 => \$project->getName(),
                    ],
                ];
            } else {
                \$flashes[] = [
                    \x27type\x27 => \x27notice\x27,
                    \x27msg\x27  => \x27mautic.project.notice.no_entities_added\x27,
                ];
            }

            return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27       => \$form->createView(),
                \x27project\x27    => \$project,
                \x27entityType\x27 => \$entityType,
            ],
            \x27contentTemplate\x27 => \x27@MauticProject/Project/add_entity_modal.html.twig\x27,
        ]);
    }

    public function removeAction(Request \$request, ProjectModel \$projectModel, CorePermissions \$corePermissions, ProjectEntityLoaderService \$entityLoader): Response
    {
        if (!\$corePermissions->isGranted(ProjectPermissions::CAN_EDIT)) {
            return \$this->accessDenied();
        }

        \$projectId  = \$request->get(\x27objectId\x27);
        \$entityType = \$request->get(\x27entityType\x27);
        \$entityId   = \$request->get(\x27entityId\x27);
        \$flashes    = [];

        \$returnUrl = \$this->generateUrl(self::ROUTE_ACTION, [
            \x27objectAction\x27 => \x27view\x27,
            \x27objectId\x27     => \$projectId,
        ]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$projectId],
            \x27contentTemplate\x27 => \x27Mautic\\ProjectBundle\\Controller\\ProjectController::viewAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => self::LINK_ID_INDEX,
                \x27mauticContent\x27 => \x27project\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var ?Project \$project */
            \$project = \$projectModel->getEntity(\$projectId);
            if (!\$project instanceof Project) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.project.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$projectId],
                ];

                return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
            }

            // Get entity types configuration
            \$entityTypes = \$entityLoader->getEntityTypesWithEditPermissions();
            if (!isset(\$entityTypes[\$entityType])) {
                \$flashes[] = [
                    \x27type\x27 => \x27error\x27,
                    \x27msg\x27  => \x27mautic.core.error.badrequest\x27,
                ];

                return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
            }

            \$entityConfig = \$entityTypes[\$entityType];
            \$entity       = \$entityConfig->model->getEntity(\$entityId);

            if (!\$entity) {
                \$flashes[] = [
                    \x27type\x27 => \x27error\x27,
                    \x27msg\x27  => \x27mautic.core.error.notfound\x27,
                ];

                return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
            }

            // Remove the project from the entity\x27s projects collection
            \$entity->removeProject(\$project);
            \$this->doctrine->getManager()->persist(\$entity);
            \$this->doctrine->getManager()->flush();

            \$entityName = method_exists(\$entity, \x27getName\x27) ? \$entity->getName() : (method_exists(\$entity, \x27getTitle\x27) ? \$entity->getTitle() : \$entity->getId());

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.project.notice.item_removed\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27    => \$entityName,
                    \x27%project%\x27 => \$project->getName(),
                ],
            ];
        }

        return \$this->postActionRedirect(array_merge(\$postActionVars, [\x27flashes\x27 => \$flashes]));
    }

    /**
     * @return FormInterface<FormInterface>&FormInterface
     */
    private function buildForm(Project \$project, string \$action, FormFactoryInterface \$formFactory): FormInterface
    {
        return \$formFactory->create(ProjectEntityType::class, \$project, [\x27action\x27 => \$action]);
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
        return "@bundles/ProjectBundle/Controller/ProjectController.php";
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
        return new Source("", "@bundles/ProjectBundle/Controller/ProjectController.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Controller/ProjectController.php");
    }
}
