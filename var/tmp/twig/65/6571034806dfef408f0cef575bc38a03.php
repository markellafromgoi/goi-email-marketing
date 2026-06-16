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

/* @bundles/NotificationBundle/Controller/MobileNotificationController.php */
class __TwigTemplate_e7f4c93ba131cafe2e8c9569ffa5fb2a extends Template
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

namespace Mautic\\NotificationBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\LeadBundle\\Controller\\EntityContactsTrait;
use Mautic\\NotificationBundle\\Entity\\Notification;
use Mautic\\NotificationBundle\\Model\\NotificationModel;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class MobileNotificationController extends FormController
{
    use EntityContactsTrait;

    /**
     * @param int \$page
     *
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, \$page = 1)
    {
        /** @var NotificationModel \$model */
        \$model = \$this->getModel(\x27notification\x27);

        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27notification:mobile_notifications:viewown\x27,
                \x27notification:mobile_notifications:viewother\x27,
                \x27notification:mobile_notifications:create\x27,
                \x27notification:mobile_notifications:editown\x27,
                \x27notification:mobile_notifications:editother\x27,
                \x27notification:mobile_notifications:deleteown\x27,
                \x27notification:mobile_notifications:deleteother\x27,
                \x27notification:mobile_notifications:publishown\x27,
                \x27notification:mobile_notifications:publishother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27notification:mobile_notifications:viewown\x27] && !\$permissions[\x27notification:mobile_notifications:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$session = \$request->getSession();

        // set limits
        \$limit = \$session->get(\x27mautic.mobile_notification.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.mobile_notification.filter\x27, \x27\x27));
        \$session->set(\x27mautic.mobile_notification.filter\x27, \$search);

        \$filter = [
            \x27string\x27 => \$search,
            \x27where\x27  => [
                [
                    \x27expr\x27 => \x27eq\x27,
                    \x27col\x27  => \x27mobile\x27,
                    \x27val\x27  => 1,
                ],
                [
                    \x27expr\x27 => \x27isNull\x27,
                    \x27col\x27  => \x27translationParent\x27,
                ],
            ],
        ];

        if (!\$permissions[\x27notification:mobile_notifications:viewother\x27]) {
            \$filter[\x27force\x27][] =
                [\x27column\x27 => \x27e.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()];
        }

        \$orderBy    = \$session->get(\x27mautic.mobile_notification.orderby\x27, \x27e.name\x27);
        \$orderByDir = \$session->get(\x27mautic.mobile_notification.orderbydir\x27, \x27DESC\x27);

        \$notifications = \$model->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$count = count(\$notifications);
        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (floor(\$count / \$limit)) ?: 1;
            }

            \$session->set(\x27mautic.mobile_notification.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_mobile_notification_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_mobile_notification_index\x27,
                        \x27mauticContent\x27 => \x27mobile_notification\x27,
                    ],
                ]
            );
        }
        \$session->set(\x27mautic.mobile_notification.page\x27, \$page);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27searchValue\x27 => \$search,
                    \x27items\x27       => \$notifications,
                    \x27totalItems\x27  => \$count,
                    \x27page\x27        => \$page,
                    \x27limit\x27       => \$limit,
                    \x27tmpl\x27        => \$request->get(\x27tmpl\x27, \x27index\x27),
                    \x27permissions\x27 => \$permissions,
                    \x27model\x27       => \$model,
                    \x27security\x27    => \$this->security,
                ],
                \x27contentTemplate\x27 => \x27@MauticNotification/MobileNotification/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_mobile_notification_index\x27,
                    \x27mauticContent\x27 => \x27mobile_notification\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_mobile_notification_index\x27, [\x27page\x27 => \$page]),
                ],
            ]
        );
    }

    /**
     * Loads a specific form into the detailed panel.
     *
     * @return JsonResponse|Response
     */
    public function viewAction(Request \$request, \$objectId)
    {
        /** @var NotificationModel \$model */
        \$model    = \$this->getModel(\x27notification\x27);
        \$security = \$this->security;

        /** @var Notification \$notification */
        \$notification = \$model->getEntity(\$objectId);
        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.mobile_notification.page\x27, 1);

        if (null === \$notification) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_mobile_notification_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_mobile_notification_index\x27,
                        \x27mauticContent\x27 => \x27mobile_notification\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.notification.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27notification:mobile_notifications:viewown\x27,
            \x27notification:mobile_notifications:viewother\x27,
            \$notification->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        // Audit Log
        \$auditLogModel = \$this->getModel(\x27core.auditlog\x27);
        \\assert(\$auditLogModel instanceof AuditLogModel);
        \$logs = \$auditLogModel->getLogForObject(\x27notification\x27, \$notification->getId(), \$notification->getDateAdded());

        // Init the date range filter form
        \$dateRangeValues = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];
        \$action          = \$this->generateUrl(\x27mautic_mobile_notification_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm   = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);
        \$entityViews     = \$model->getHitsLineChartData(
            null,
            new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
            new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
            null,
            [\x27notification_id\x27 => \$notification->getId()]
        );

        // Get click through stats
        \$trackableLinks = \$model->getNotificationClickStats(\$notification->getId());

        [\$translationParent, \$translationChildren] = \$notification->getTranslations();

        return \$this->delegateView([
            \x27returnUrl\x27      => \$this->generateUrl(\x27mautic_mobile_notification_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$notification->getId()]),
            \x27viewParameters\x27 => [
                \x27notification\x27 => \$notification,
                \x27trackables\x27   => \$trackableLinks,
                \x27logs\x27         => \$logs,
                \x27permissions\x27  => \$security->isGranted([
                    \x27notification:mobile_notifications:viewown\x27,
                    \x27notification:mobile_notifications:viewother\x27,
                    \x27notification:mobile_notifications:create\x27,
                    \x27notification:mobile_notifications:editown\x27,
                    \x27notification:mobile_notifications:editother\x27,
                    \x27notification:mobile_notifications:deleteown\x27,
                    \x27notification:mobile_notifications:deleteother\x27,
                    \x27notification:mobile_notifications:publishown\x27,
                    \x27notification:mobile_notifications:publishother\x27,
                ], \x27RETURN_ARRAY\x27),
                \x27security\x27    => \$security,
                \x27entityViews\x27 => \$entityViews,
                \x27contacts\x27    => \$this->forward(
                    \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::contactsAction\x27,
                    [
                        \x27objectId\x27   => \$notification->getId(),
                        \x27page\x27       => \$request->getSession()->get(\x27mautic.mobile_notification.contact.page\x27, 1),
                        \x27ignoreAjax\x27 => true,
                    ]
                )->getContent(),
                \x27dateRangeForm\x27 => \$dateRangeForm->createView(),
                \x27translations\x27  => [
                    \x27parent\x27   => \$translationParent,
                    \x27children\x27 => \$translationChildren,
                ],
            ],
            \x27contentTemplate\x27 => \x27@MauticNotification/MobileNotification/details.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_mobile_notification_index\x27,
                \x27mauticContent\x27 => \x27mobile_notification\x27,
            ],
        ]);
    }

    /**
     * Generates new form and processes post data.
     *
     * @param Notification \$entity
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, IntegrationHelper \$integrationHelper, \$entity = null)
    {
        /** @var NotificationModel \$model */
        \$model = \$this->getModel(\x27notification\x27);

        if (!\$entity instanceof Notification) {
            /** @var Notification \$entity */
            \$entity = \$model->getEntity();
        }

        \$method  = \$request->getMethod();
        \$session = \$request->getSession();

        if (!\$this->security->isGranted(\x27notification:mobile_notifications:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page         = \$session->get(\x27mautic.mobile_notification.page\x27, 1);
        \$action       = \$this->generateUrl(\x27mautic_mobile_notification_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$notification = \$request->request->all()[\x27notification\x27] ?? [];
        \$updateSelect = \x27POST\x27 === \$method
            ? (\$notification[\x27updateSelect\x27] ?? false)
            : \$request->get(\x27updateSelect\x27, false);

        if (\$updateSelect) {
            \$entity->setNotificationType(\x27template\x27);
        }

        // create the form
        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27update_select\x27 => \$updateSelect]);

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$entity);

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.created\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_mobile_notification_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_mobile_notification_action\x27,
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
                        \$returnUrl = \$this->generateUrl(\x27mautic_mobile_notification_action\x27, \$viewParameters);
                        \$template  = \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::viewAction\x27;
                    } else {
                        // return edit view so that all the session stuff is loaded
                        return \$this->editAction(\$request, \$integrationHelper, \$entity->getId(), true);
                    }
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_mobile_notification_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::indexAction\x27;
                // clear any modified content
                \$session->remove(\x27mautic.mobile_notification.\x27.\$entity->getId().\x27.content\x27);
            }

            \$passthrough = [
                \x27activeLink\x27    => \x27mautic_mobile_notification_index\x27,
                \x27mauticContent\x27 => \x27mobile_notification\x27,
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
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                        \x27passthroughVars\x27 => \$passthrough,
                    ]
                );
            }
        }

        \$integration = \$integrationHelper->getIntegrationObject(\x27OneSignal\x27);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27         => \$form->createView(),
                    \x27notification\x27 => \$entity,
                    \x27integration\x27  => \$integration,
                ],
                \x27contentTemplate\x27 => \x27@MauticNotification/MobileNotification/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_mobile_notification_index\x27,
                    \x27mauticContent\x27 => \x27mobile_notification\x27,
                    \x27updateSelect\x27  => InputHelper::clean(\$request->query->get(\x27updateSelect\x27)),
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_mobile_notification_action\x27,
                        [
                            \x27objectAction\x27 => \x27new\x27,
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * @param bool \$ignorePost
     * @param bool \$forceTypeSelection
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, IntegrationHelper \$integrationHelper, \$objectId, \$ignorePost = false, \$forceTypeSelection = false)
    {
        /** @var NotificationModel \$model */
        \$model   = \$this->getModel(\x27notification\x27);
        \$method  = \$request->getMethod();
        \$entity  = \$model->getEntity(\$objectId);
        \$session = \$request->getSession();
        \$page    = \$session->get(\x27mautic.mobile_notification.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_mobile_notification_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_mobile_notification_index\x27,
                \x27mauticContent\x27 => \x27mobile_notification\x27,
            ],
        ];

        // not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.notification.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27notification:mobile_notifications:viewown\x27,
            \x27notification:mobile_notifications:viewother\x27,
            \$entity->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27notification\x27);
        }

        // Create the form
        \$action       = \$this->generateUrl(\x27mautic_mobile_notification_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$notification = \$request->request->all()[\x27notification\x27] ?? [];
        \$updateSelect = \x27POST\x27 === \$method
            ? (\$notification[\x27updateSelect\x27] ?? false)
            : \$request->get(\x27updateSelect\x27, false);

        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27update_select\x27 => \$updateSelect]);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.updated\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_mobile_notification_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_mobile_notification_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ]
                            ),
                        ],
                        \x27warning\x27
                    );
                }
            } else {
                // clear any modified content
                \$session->remove(\x27mautic.mobile_notification.\x27.\$objectId.\x27.content\x27);
                // unlock the entity
                \$model->unlockEntity(\$entity);
            }

            \$template    = \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::viewAction\x27;
            \$passthrough = [
                \x27activeLink\x27    => \x27mautic_mobile_notification_index\x27,
                \x27mauticContent\x27 => \x27mobile_notification\x27,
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
                \$viewParameters = [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$entity->getId(),
                ];

                return \$this->postActionRedirect(
                    array_merge(
                        \$postActionVars,
                        [
                            \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_mobile_notification_action\x27, \$viewParameters),
                            \x27viewParameters\x27  => \$viewParameters,
                            \x27contentTemplate\x27 => \$template,
                            \x27passthroughVars\x27 => \$passthrough,
                        ]
                    )
                );
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        \$integration = \$integrationHelper->getIntegrationObject(\x27OneSignal\x27);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27               => \$form->createView(),
                    \x27notification\x27       => \$entity,
                    \x27forceTypeSelection\x27 => \$forceTypeSelection,
                    \x27integration\x27        => \$integration,
                ],
                \x27contentTemplate\x27 => \x27@MauticNotification/MobileNotification/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_mobile_notification_index\x27,
                    \x27mauticContent\x27 => \x27mobile_notification\x27,
                    \x27updateSelect\x27  => InputHelper::clean(\$request->query->get(\x27updateSelect\x27)),
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_mobile_notification_action\x27,
                        [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Clone an entity.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function cloneAction(Request \$request, IntegrationHelper \$integrationHelper, \$objectId)
    {
        \$model  = \$this->getModel(\x27notification\x27);
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27notification:mobile_notifications:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27notification:mobile_notifications:viewown\x27,
                    \x27notification:mobile_notifications:viewother\x27,
                    \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }

            \$entity      = clone \$entity;
            \$session     = \$request->getSession();
            \$contentName = \x27mautic.mobile_notification.\x27.\$entity->getId().\x27.content\x27;

            \$session->set(\$contentName, \$entity->getContent());
        }

        return \$this->newAction(\$request, \$integrationHelper, \$entity);
    }

    /**
     * Deletes the entity.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.mobile_notification.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_mobile_notification_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_mobile_notification_index\x27,
                \x27mauticContent\x27 => \x27mobile_notification\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27notification\x27);
            \\assert(\$model instanceof NotificationModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.notification.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27notification:mobile_notifications:deleteown\x27,
                \x27notification:mobile_notifications:deleteother\x27,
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
        \$page      = \$request->getSession()->get(\x27mautic.mobile_notification.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_mobile_notification_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\NotificationBundle\\Controller\\MobileNotificationController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_mobile_notification_index\x27,
                \x27mauticContent\x27 => \x27mobile_notification\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27notification\x27);
            \\assert(\$model instanceof NotificationModel);
            \$ids = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));

            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.notification.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27notification:mobile_notifications:viewown\x27,
                    \x27notification:mobile_notifications:viewother\x27,
                    \$entity->getCreatedBy()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27notification\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.notification.notice.batch_deleted\x27,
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

    public function previewAction(\$objectId): Response
    {
        /** @var NotificationModel \$model */
        \$model        = \$this->getModel(\x27notification\x27);
        \$notification = \$model->getEntity(\$objectId);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27notification\x27 => \$notification,
                ],
                \x27contentTemplate\x27 => \x27@MauticNotification/MobileNotification/preview.html.twig\x27,
            ]
        );
    }

    /**
     * @param int \$page
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function contactsAction(
        Request \$request,
        PageHelperFactoryInterface \$pageHelperFactory,
        \$objectId,
        \$page = 1,
    ) {
        return \$this->generateContactsGrid(
            \$request,
            \$pageHelperFactory,
            \$objectId,
            \$page,
            \x27notification:mobile_notifications:view\x27,
            \x27mobile_notification\x27,
            \x27push_notification_stats\x27,
            \x27mobile_notification\x27,
            \x27notification_id\x27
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
        return "@bundles/NotificationBundle/Controller/MobileNotificationController.php";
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
        return new Source("", "@bundles/NotificationBundle/Controller/MobileNotificationController.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Controller/MobileNotificationController.php");
    }
}
