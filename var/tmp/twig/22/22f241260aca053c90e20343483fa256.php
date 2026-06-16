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

/* @bundles/PointBundle/Controller/TriggerController.php */
class __TwigTemplate_304f79e8b54bcdd05d6498df01e2b68d extends Template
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

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\PointBundle\\Entity\\Trigger;
use Mautic\\PointBundle\\Model\\TriggerEventModel;
use Mautic\\PointBundle\\Model\\TriggerModel;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class TriggerController extends FormController
{
    /**
     * @param int \$page
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$page = 1)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted([
            \x27point:triggers:view\x27,
            \x27point:triggers:create\x27,
            \x27point:triggers:edit\x27,
            \x27point:triggers:delete\x27,
            \x27point:triggers:publish\x27,
        ], \x27RETURN_ARRAY\x27);

        if (!\$permissions[\x27point:triggers:view\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$pageHelper = \$pageHelperFactory->make(\x27mautic.point.trigger\x27, \$page);

        \$limit      = \$pageHelper->getLimit();
        \$start      = \$pageHelper->getStart();
        \$search     = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.point.trigger.filter\x27, \x27\x27));
        \$filter     = [\x27string\x27 => \$search, \x27force\x27 => []];
        \$orderBy    = \$request->getSession()->get(\x27mautic.point.trigger.orderby\x27, \x27t.name\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.point.trigger.orderbydir\x27, \x27ASC\x27);
        \$triggers   = \$this->getModel(\x27point.trigger\x27)->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$request->getSession()->set(\x27mautic.point.trigger.filter\x27, \$search);

        \$count = count(\$triggers);
        if (\$count && \$count < (\$start + 1)) {
            \$lastPage  = \$pageHelper->countPage(\$count);
            \$returnUrl = \$this->generateUrl(\x27mautic_pointtrigger_index\x27, [\x27page\x27 => \$lastPage]);
            \$pageHelper->rememberPage(\$lastPage);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                    \x27mauticContent\x27 => \x27pointTrigger\x27,
                ],
            ]);
        }

        \$pageHelper->rememberPage(\$page);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27searchValue\x27 => \$search,
                \x27items\x27       => \$triggers,
                \x27page\x27        => \$page,
                \x27limit\x27       => \$limit,
                \x27permissions\x27 => \$permissions,
                \x27tmpl\x27        => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
            ],
            \x27contentTemplate\x27 => \x27@MauticPoint/Trigger/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                \x27mauticContent\x27 => \x27pointTrigger\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_pointtrigger_index\x27, [\x27page\x27 => \$page]),
            ],
        ]);
    }

    /**
     * View a specific trigger.
     *
     * @param int \$objectId
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function viewAction(Request \$request, \$objectId)
    {
        \$entity = \$this->getModel(\x27point.trigger\x27)->getEntity(\$objectId);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.point.trigger.page\x27, 1);

        \$permissions = \$this->security->isGranted([
            \x27point:triggers:view\x27,
            \x27point:triggers:create\x27,
            \x27point:triggers:edit\x27,
            \x27point:triggers:delete\x27,
            \x27point:triggers:publish\x27,
        ], \x27RETURN_ARRAY\x27);

        if (null === \$entity) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_pointtrigger_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$page],
                \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                    \x27mauticContent\x27 => \x27pointTrigger\x27,
                ],
                \x27flashes\x27 => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.point.trigger.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        } elseif (!\$permissions[\x27point:triggers:view\x27]) {
            return \$this->accessDenied();
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27entity\x27      => \$entity,
                \x27page\x27        => \$page,
                \x27permissions\x27 => \$permissions,
            ],
            \x27contentTemplate\x27 => \x27@MauticPoint/Trigger/details.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                \x27mauticContent\x27 => \x27pointTrigger\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_pointtrigger_action\x27, [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$entity->getId(), ]
                ),
            ],
        ]);
    }

    /**
     * Generates new form and processes post data.
     *
     * @param array<mixed> \$triggerEvents
     */
    public function newAction(Request \$request, ?Trigger \$entity = null, array \$triggerEvents = []): Response
    {
        /** @var TriggerModel \$model */
        \$model = \$this->getModel(\x27point.trigger\x27);

        if (!\$entity instanceof Trigger) {
            /** @var Trigger \$entity */
            \$entity = \$model->getEntity();
        }

        \$session   = \$request->getSession();
        \$sessionId = \$this->getSessionBase();

        if (!\$this->security->isGranted(\x27point:triggers:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.point.trigger.page\x27, 1);

        // set added/updated events
        \$addEvents     = \$session->get(\x27mautic.point.\x27.\$sessionId.\x27.triggerevents.modified\x27, []);
        if (!empty(\$triggerEvents)) {
            \$addEvents += \$triggerEvents;
            \$session->set(\x27mautic.point.\x27.\$sessionId.\x27.triggerevents.modified\x27, \$triggerEvents);
        }
        \$deletedEvents = \$session->get(\x27mautic.point.\x27.\$sessionId.\x27.triggerevents.deleted\x27, []);

        \$action = \$this->generateUrl(\x27mautic_pointtrigger_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);
        \$form->get(\x27sessionId\x27)->setData(\$sessionId);

        // Check for a submitted form and process it
        if (\x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // only save events that are not to be deleted
                    \$events = array_diff_key(\$addEvents, array_flip(\$deletedEvents));

                    // make sure that at least one action is selected
                    if (empty(\$events)) {
                        // set the error
                        \$form->addError(new FormError(
                            \$this->translator->trans(\x27mautic.core.value.required\x27, [], \x27validators\x27)
                        ));
                        \$valid = false;
                    } else {
                        \$model->setEvents(\$entity, \$events);

                        \$model->saveEntity(\$entity);

                        \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_pointtrigger_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(\x27mautic_pointtrigger_action\x27, [
                                \x27objectAction\x27 => \x27edit\x27,
                                \x27objectId\x27     => \$entity->getId(),
                            ]),
                        ]);

                        if (!\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                            // unset the clone session.
                            \$this->clearSessionComponents(\$request, \$sessionId);

                            // return edit view so that all the session stuff is loaded
                            return \$this->editAction(\$request, \$entity->getId(), true);
                        }
                    }
                }
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_pointtrigger_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27;

                // clear temporary fields
                \$this->clearSessionComponents(\$request, \$sessionId);

                return \$this->postActionRedirect([
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \$template,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                        \x27mauticContent\x27 => \x27pointTrigger\x27,
                    ],
                ]);
            }
        } elseif (!empty(\$triggerEvents)) {
            // The clone part, no need to clear session here.
            \$addEvents     = \$triggerEvents;
            \$deletedEvents = [];
        } else {
            // clear out existing fields in case the form was refreshed, browser closed, etc
            \$this->clearSessionComponents(\$request, \$sessionId);
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27events\x27        => \$model->getEventGroups(),
                \x27triggerEvents\x27 => \$addEvents,
                \x27deletedEvents\x27 => \$deletedEvents,
                \x27tmpl\x27          => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27entity\x27        => \$entity,
                \x27form\x27          => \$form->createView(),
                \x27sessionId\x27     => \$sessionId,
            ],
            \x27contentTemplate\x27 => \x27@MauticPoint/Trigger/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                \x27mauticContent\x27 => \x27pointTrigger\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_pointtrigger_action\x27, [
                    \x27objectAction\x27 => (!empty(\$valid) ? \x27edit\x27 : \x27new\x27), // valid means a new form was applied
                    \x27objectId\x27     => \$entity->getId(), ]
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
     * @return JsonResponse|Response
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false)
    {
        /** @var TriggerModel \$model */
        \$model      = \$this->getModel(\x27point.trigger\x27);
        \$entity     = \$model->getEntity(\$objectId);
        \$session    = \$request->getSession();
        \$cleanSlate = true;

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.point.trigger.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_pointtrigger_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                \x27mauticContent\x27 => \x27pointTrigger\x27,
            ],
        ];

        // form not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.point.trigger.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        } elseif (!\$this->security->isGranted(\x27point:triggers:edit\x27)) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27point.trigger\x27);
        }

        \$action = \$this->generateUrl(\x27mautic_pointtrigger_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);
        \$form->get(\x27sessionId\x27)->setData(\$objectId);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                // set added/updated events
                \$addEvents     = \$session->get(\x27mautic.point.\x27.\$objectId.\x27.triggerevents.modified\x27, []);
                \$deletedEvents = \$session->get(\x27mautic.point.\x27.\$objectId.\x27.triggerevents.deleted\x27, []);
                \$events        = array_diff_key(\$addEvents, array_flip(\$deletedEvents));

                if (\$valid = \$this->isFormValid(\$form)) {
                    // make sure that at least one field is selected
                    if (empty(\$events)) {
                        // set the error
                        \$form->addError(new FormError(
                            \$this->translator->trans(\x27mautic.core.value.required\x27, [], \x27validators\x27)
                        ));
                        \$valid = false;
                    } else {
                        \$model->setEvents(\$entity, \$events);

                        // form is valid so process the data
                        \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                        // delete entities
                        if (count(\$deletedEvents)) {
                            \$triggerEventModel = \$this->getModel(\x27point.triggerevent\x27);
                            \\assert(\$triggerEventModel instanceof TriggerEventModel);
                            \$triggerEventModel->deleteEntities(\$deletedEvents);
                        }

                        \$session->set(\x27mautic.point.\x27.\$objectId.\x27.triggerevents.modified\x27, \$events);
                        \$session->set(\x27mautic.point.\x27.\$objectId.\x27.triggerevents.deleted\x27, []);

                        \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_pointtrigger_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(\x27mautic_pointtrigger_action\x27, [
                                \x27objectAction\x27 => \x27edit\x27,
                                \x27objectId\x27     => \$entity->getId(),
                            ]),
                        ]);
                    }
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$entity);
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_pointtrigger_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27;

                // remove fields from session
                \$this->clearSessionComponents(\$request, \$objectId);

                return \$this->postActionRedirect(
                    array_merge(\$postActionVars, [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                    ])
                );
            } elseif (\$form->get(\x27buttons\x27)->get(\x27apply\x27)->isClicked()) {
                // do not clear session, just reload view with updated session
                \$cleanSlate = false;
            }
        } else {
            \$cleanSlate = true;

            // lock the entity
            \$model->lockEntity(\$entity);
        }

        \$triggerEvents   = [];

        if (\$cleanSlate) {
            // clean slate
            \$this->clearSessionComponents(\$request, \$objectId);

            // load existing events into session
            \$existingActions = \$entity->getEvents()->toArray();
            foreach (\$existingActions as \$a) {
                \$id     = \$a->getId();
                \$action = \$a->convertToArray();
                unset(\$action[\x27form\x27]);
                \$triggerEvents[\$id] = \$action;
            }
            \$session->set(\x27mautic.point.\x27.\$objectId.\x27.triggerevents.modified\x27, \$triggerEvents);
            \$deletedEvents = [];
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27events\x27        => \$model->getEventGroups(),
                \x27triggerEvents\x27 => \$triggerEvents,
                \x27deletedEvents\x27 => \$deletedEvents,
                \x27tmpl\x27          => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27entity\x27        => \$entity,
                \x27form\x27          => \$form->createView(),
                \x27sessionId\x27     => \$objectId,
            ],
            \x27contentTemplate\x27 => \x27@MauticPoint/Trigger/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                \x27mauticContent\x27 => \x27pointTrigger\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_pointtrigger_action\x27, [
                    \x27objectAction\x27 => \x27edit\x27,
                    \x27objectId\x27     => \$entity->getId(), ]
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
    public function cloneAction(Request \$request, \$objectId)
    {
        /** @var TriggerModel \$model */
        \$model  = \$this->getModel(\x27point.trigger\x27);
        /** @var Trigger \$entity */
        \$entity = \$model->getEntity(\$objectId);

        \$triggerEvents = [];

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27point:triggers:create\x27)) {
                return \$this->accessDenied();
            }

            \$existingActions = \$entity->getEvents()->toArray();

            \$entity = clone \$entity;
            \$entity->setIsPublished(false);
            foreach (\$existingActions as \$key => \$action) {
                \$action      = clone \$action;
                \$action->setTrigger(\$entity);
                \$entity->addTriggerEvent(\$key, \$action);
                \$actionArray = \$action->convertToArray();
                unset(\$actionArray[\x27form\x27]);
                \$triggerEvents[] = \$actionArray;
            }
        }

        return \$this->newAction(\$request, \$entity, \$triggerEvents);
    }

    /**
     * Deletes the entity.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.point.trigger.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_pointtrigger_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                \x27mauticContent\x27 => \x27pointTrigger\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27point.trigger\x27);
            \\assert(\$model instanceof TriggerModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.point.trigger.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->isGranted(\x27point:triggers:delete\x27)) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27point.trigger\x27);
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
        \$page      = \$request->getSession()->get(\x27mautic.point.trigger.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_pointtrigger_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_pointtrigger_index\x27,
                \x27mauticContent\x27 => \x27pointTrigger\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27point.trigger\x27);
            \\assert(\$model instanceof TriggerModel);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.point.trigger.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->isGranted(\x27point:triggers:delete\x27)) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27point.trigger\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.point.trigger.notice.batch_deleted\x27,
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

    /**
     * Clear field and events from the session.
     */
    private function clearSessionComponents(Request \$request, \$sessionId): void
    {
        \$session = \$request->getSession();
        \$session->remove(\x27mautic.point.\x27.\$sessionId.\x27.triggerevents.modified\x27);
        \$session->remove(\x27mautic.point.\x27.\$sessionId.\x27.triggerevents.deleted\x27);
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
        return "@bundles/PointBundle/Controller/TriggerController.php";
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
        return new Source("", "@bundles/PointBundle/Controller/TriggerController.php", "/var/www/html/mautic/app/bundles/PointBundle/Controller/TriggerController.php");
    }
}
