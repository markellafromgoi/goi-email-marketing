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

/* @bundles/LeadBundle/Controller/FieldController.php */
class __TwigTemplate_df9d287e35cb6a798a9c4510e6691150 extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Exception\\DeleteEntitiesDependencyException;
use Mautic\\CoreBundle\\Exception\\DeleteEntityDependencyException;
use Mautic\\CoreBundle\\Exception\\SchemaException;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnCreateException;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnUpdateException;
use Mautic\\LeadBundle\\Helper\\FieldAliasHelper;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class FieldController extends FormController
{
    /**
     * Generate\x27s default list view.
     *
     * @param int \$page
     *
     * @return array|JsonResponse|RedirectResponse|Response
     */
    public function indexAction(Request \$request, FieldModel \$fieldModel, \$page = 1)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted([\x27lead:fields:view\x27, \x27lead:fields:full\x27], \x27RETURN_ARRAY\x27);

        \$session = \$request->getSession();

        if (!\$permissions[\x27lead:fields:view\x27] && !\$permissions[\x27lead:fields:full\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$limit  = \$session->get(\x27mautic.leadfield.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.leadfield.filter\x27, \x27\x27));
        \$session->set(\x27mautic.leadfield.filter\x27, \$search);

        // do some default filtering
        \$orderBy    = \$request->getSession()->get(\x27mautic.leadfield.orderby\x27, \x27f.order\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.leadfield.orderbydir\x27, \x27ASC\x27);

        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$fields = \$fieldModel->getEntities([
            \x27start\x27      => \$start,
            \x27limit\x27      => \$limit,
            \x27filter\x27     => [
                \x27string\x27 => \$search,
                \x27force\x27  => [
                    [
                        \x27column\x27 => \x27f.columnIsNotRemoved\x27,
                        \x27value\x27  => false,
                        \x27expr\x27   => \x27eq\x27,
                    ],
                ],
            ],
            \x27orderBy\x27    => \$orderBy,
            \x27orderByDir\x27 => \$orderByDir,
        ]);
        \$count = count(\$fields);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (ceil(\$count / \$limit)) ?: 1;
            }
            \$session->set(\x27mautic.leadfield.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_contactfield_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                    \x27mauticContent\x27 => \x27leadfield\x27,
                ],
            ]);
        }

        // set what page currently on so that we can return here after form submission/cancellation
        \$session->set(\x27mautic.leadfield.page\x27, \$page);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27items\x27       => \$fields,
                \x27searchValue\x27 => \$search,
                \x27permissions\x27 => \$permissions,
                \x27tmpl\x27        => \$tmpl,
                \x27totalItems\x27  => \$count,
                \x27limit\x27       => \$limit,
                \x27page\x27        => \$page,
            ],
            \x27contentTemplate\x27 => \x27@MauticLead/Field/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_contactfield_index\x27, [\x27page\x27 => \$page]),
                \x27mauticContent\x27 => \x27leadfield\x27,
            ],
        ]);
    }

    /**
     * Generate\x27s new form and processes post data.
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function newAction(Request \$request, ?LeadField \$entity = null)
    {
        if (!\$this->security->isGranted(\x27lead:fields:full\x27)) {
            return \$this->accessDenied();
        }

        // retrieve the entity
        \$field = \$entity instanceof LeadField ? \$entity : new LeadField();

        /** @var FieldModel \$model */
        \$model = \$this->getModel(\x27lead.field\x27);
        // set the return URL for post actions
        \$returnUrl = \$this->generateUrl(\x27mautic_contactfield_index\x27);
        \$action    = \$this->generateUrl(\x27mautic_contactfield_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        // get the user form factory
        \$form = \$model->createForm(\$field, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$requestData = \$request->request->all();
                    if (isset(\$requestData[\x27leadfield\x27][\x27properties\x27])) {
                        \$result = \$model->setFieldProperties(\$field, \$requestData[\x27leadfield\x27][\x27properties\x27]);
                        if (true !== \$result) {
                            // set the error
                            \$form->get(\x27properties\x27)->addError(
                                new FormError(
                                    \$this->translator->trans(\$result, [], \x27validators\x27)
                                )
                            );
                            \$valid = false;
                        }
                    }

                    if (\$valid) {
                        \$flashMessage = \x27mautic.core.notice.created\x27;
                        try {
                            // form is valid so process the data
                            \$model->saveEntity(\$field);
                        } catch (\\Doctrine\\DBAL\\Exception \$ee) {
                            \$flashMessage = \$ee->getMessage();
                        } catch (AbortColumnCreateException) {
                            \$flashMessage = \$this->translator->trans(\x27mautic.lead.field.pushed_to_background\x27);
                        } catch (SchemaException \$e) {
                            \$flashMessage = \$e->getMessage();
                            \$form[\x27alias\x27]->addError(new FormError(\$e->getMessage()));
                            \$valid = false;
                        } catch (\\Exception \$e) {
                            \$form[\x27alias\x27]->addError(
                                new FormError(
                                    \$this->translator->trans(\x27mautic.lead.field.failed\x27, [\x27%error%\x27 => \$e->getMessage()], \x27validators\x27)
                                )
                            );
                            \$valid = false;
                        }
                        \$this->addFlashMessage(
                            \$flashMessage,
                            [
                                \x27%name%\x27      => \$field->getLabel(),
                                \x27%menu_link%\x27 => \x27mautic_contactfield_index\x27,
                                \x27%url%\x27       => \$this->generateUrl(
                                    \x27mautic_contactfield_action\x27,
                                    [
                                        \x27objectAction\x27 => \x27edit\x27,
                                        \x27objectId\x27     => \$field->getId(),
                                    ]
                                ),
                            ]
                        );
                    }
                }
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::indexAction\x27,
                        \x27passthroughVars\x27 => [
                            \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                            \x27mauticContent\x27 => \x27leadfield\x27,
                        ],
                    ]
                );
            } elseif (\$valid) {
                return \$this->editAction(\$request, \$field->getId(), true);
            } elseif (!\$valid) {
                // some bug in Symfony prevents repopulating list options on errors
                \$field   = \$form->getData();
                \$newForm = \$model->createForm(\$field, \$this->formFactory, \$action);
                \$this->copyErrorsRecursively(\$form, \$newForm);
                \$form = \$newForm;
            }
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27      => \$form->createView(),
                    \x27leadField\x27 => \$entity,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Field/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_contactfield_action\x27, [\x27objectAction\x27 => \x27new\x27]),
                    \x27mauticContent\x27 => \x27leadfield\x27,
                ],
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
        if (!\$this->security->isGranted(\x27lead:fields:full\x27)) {
            return \$this->accessDenied();
        }

        /** @var FieldModel \$model */
        \$model = \$this->getModel(\x27lead.field\x27);
        \$field = \$model->getEntity(\$objectId);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_contactfield_index\x27);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                \x27mauticContent\x27 => \x27leadfield\x27,
            ],
        ];
        // list not found
        if (null === \$field) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.lead.field.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        } elseif (\$model->isLocked(\$field)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$field, \x27lead.field\x27);
        }

        \$action = \$this->generateUrl(\x27mautic_contactfield_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$field, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$requestData = \$request->request->all();
                    if (isset(\$requestData[\x27leadfield\x27][\x27properties\x27])) {
                        \$result = \$model->setFieldProperties(\$field, \$requestData[\x27leadfield\x27][\x27properties\x27]);
                        if (true !== \$result) {
                            // set the error
                            \$form->get(\x27properties\x27)->addError(new FormError(
                                \$this->translator->trans(\$result, [], \x27validators\x27)
                            ));
                            \$valid = false;
                        }
                    }

                    if (\$valid) {
                        \$flashMessage = \x27mautic.core.notice.updated\x27;

                        // form is valid so process the data
                        try {
                            \$model->saveEntity(\$field, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());
                        } catch (AbortColumnUpdateException) {
                            \$flashMessage = \$this->translator->trans(\x27mautic.lead.field.update_pushed_to_background\x27);
                        } catch (SchemaException \$e) {
                            \$flashMessage = \$e->getMessage();
                            \$form[\x27alias\x27]->addError(new FormError(\$e->getMessage()));
                            \$valid = false;
                        }

                        \$this->addFlashMessage(\$flashMessage, [
                            \x27%name%\x27      => \$field->getLabel(),
                            \x27%menu_link%\x27 => \x27mautic_contactfield_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(\x27mautic_contactfield_action\x27, [
                                \x27objectAction\x27 => \x27edit\x27,
                                \x27objectId\x27     => \$field->getId(),
                            ]),
                        ]);
                    }
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$field);
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    array_merge(\$postActionVars, [
                        \x27viewParameters\x27  => [\x27objectId\x27 => \$field->getId()],
                        \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::indexAction\x27,
                    ]
                    )
                );
            } elseif (\$valid) {
                // Rebuild the form with new action so that apply doesn\x27t keep creating a clone
                \$action = \$this->generateUrl(\x27mautic_contactfield_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$field->getId()]);
                \$form   = \$model->createForm(\$field, \$this->formFactory, \$action);
            } else {
                // some bug in Symfony prevents repopulating list options on errors
                \$field   = \$form->getData();
                \$newForm = \$model->createForm(\$field, \$this->formFactory, \$action);
                \$this->copyErrorsRecursively(\$form, \$newForm);
                \$form = \$newForm;
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$field);
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$form->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticLead/Field/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                \x27route\x27         => \$action,
                \x27mauticContent\x27 => \x27leadfield\x27,
            ],
        ]);
    }

    /**
     * Clone an entity.
     */
    public function cloneAction(Request \$request, FieldAliasHelper \$fieldAliasHelper, FieldModel \$fieldModel, \$objectId): RedirectResponse|Response
    {
        \$entity = \$fieldModel->getEntity(\$objectId);

        if (!\$entity) {
            throw \$this->createNotFoundException(\x27Entity not found\x27);
        }

        \$clone = clone \$entity;

        \$fieldAliasHelper->makeAliasUnique(\$clone);

        \$action    = \$this->generateUrl(\x27mautic_contactfield_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$form      = \$fieldModel->createForm(\$clone, \$this->formFactory, \$action);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27      => \$form->createView(),
                \x27leadField\x27 => \$clone,
            ],
            \x27contentTemplate\x27 => \x27@MauticLead/Field/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_contactfield_action\x27, [\x27objectAction\x27 => \x27clone\x27, \x27objectId\x27 => \$objectId]),
                \x27mauticContent\x27 => \x27leadfield\x27,
            ],
        ]);
    }

    /**
     * Delete a field.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        if (!\$this->security->isGranted(\x27lead:fields:full\x27)) {
            return \$this->accessDenied();
        }

        \$returnUrl = \$this->generateUrl(\x27mautic_contactfield_index\x27);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var FieldModel \$model */
            \$model = \$this->getModel(\x27lead.field\x27);
            \$field = \$model->getEntity(\$objectId);

            if (null === \$field) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.lead.field.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (\$model->isLocked(\$field)) {
                return \$this->isLocked(\$postActionVars, \$field, \x27lead.field\x27);
            } elseif (\$field->isFixed()) {
                // cannot delete fixed fields
                return \$this->accessDenied();
            }

            try {
                \$model->deleteEntity(\$field);
                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%name%\x27 => \$field->getLabel(),
                        \x27%id%\x27   => \$objectId,
                    ],
                ];
            } catch (DeleteEntityDependencyException \$exception) {
                foreach (\$exception->getErrors() as \$error) {
                    \$flashes[] = [
                        \x27type\x27 => \x27error\x27,
                        \x27msg\x27  => \$error,
                    ];
                }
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
     * @return Response
     */
    public function batchDeleteAction(Request \$request)
    {
        if (!\$this->security->isGranted(\x27lead:fields:full\x27)) {
            return \$this->accessDenied();
        }

        \$returnUrl = \$this->generateUrl(\x27mautic_contactfield_index\x27);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contactfield_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var FieldModel \$model */
            \$model     = \$this->getModel(\x27lead.field\x27);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$flashes = array_merge(\$flashes,
                    \$this->checkEntityForDeletion(\$objectId, \$deleteIds, \$postActionVars));
            }

            // Delete everything we are able to
            if (\$deleteIds) {
                try {
                    \$entities = \$model->deleteEntities(\$deleteIds);
                    if (\$entities) {
                        \$flashes[] = [
                            \x27type\x27    => \x27notice\x27,
                            \x27msg\x27     => \x27mautic.lead.field.notice.batch_deleted\x27,
                            \x27msgVars\x27 => [
                                \x27%count%\x27 => count(\$entities),
                            ],
                        ];
                    }
                } catch (DeleteEntitiesDependencyException \$e) {
                    \$flashes = array_merge(\$flashes, \$this->handleDeleteEntitiesDependencyException(\$e));
                }
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Check if the entity can be deleted and add it to the deleteIds array if it can.
     * Return an array of flash messages if the entity cannot be deleted.
     *
     * @param array<int>                                  \$deleteIds
     * @param array<string, array<string, string>|string> \$postActionVars
     *
     * @return array<int, array<string, mixed>>
     */
    private function checkEntityForDeletion(int \$objectId, array &\$deleteIds, array \$postActionVars): array
    {
        /** @var FieldModel \$model */
        \$model     = \$this->getModel(\x27lead.field\x27);
        \$entity    = \$model->getEntity(\$objectId);
        \$flashes   = [];
        if (null === \$entity) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.lead.field.error.notfound\x27,
                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
            ];
        } elseif (\$entity->isFixed()) {
            \$flashes[] = \$this->accessDenied(true);
        } elseif (\$model->isLocked(\$entity)) {
            \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27lead.field\x27, true);
        } else {
            \$deleteIds[] = \$objectId;
        }

        return \$flashes;
    }

    /**
     * Handles dependency exceptions when deleting batch entities.
     *
     * @param DeleteEntitiesDependencyException \$e the exception that was thrown during the delete process
     *
     * @return array<int, array<string, mixed>>
     */
    private function handleDeleteEntitiesDependencyException(DeleteEntitiesDependencyException \$e): array
    {
        \$flashes                = [];
        \$deletedEntities        = \$e->getDeletedEntities();
        \$unableToDeleteEntities = \$e->getUnableToDeleteEntities();

        if (\$deletedEntities) {
            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.lead.field.notice.batch_deleted\x27,
                \x27msgVars\x27 => [\x27%count%\x27 => count(\$deletedEntities)],
            ];
        }

        if (\$unableToDeleteEntities) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.core.notice.used.fields\x27,
                \x27msgVars\x27 => [
                    \x27%fields%\x27 => implode(\x27, \x27, array_map(fn (\$entity) => \$entity->getName().\x27 (\x27.\$entity->getId().\x27)\x27, \$unableToDeleteEntities)),
                ],
            ];
        }

        return \$flashes;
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
        return "@bundles/LeadBundle/Controller/FieldController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/FieldController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/FieldController.php");
    }
}
