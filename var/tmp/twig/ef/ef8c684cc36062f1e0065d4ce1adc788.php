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

/* @bundles/ApiBundle/Controller/ClientController.php */
class __TwigTemplate_53b5ad9bec1b621869be0ea1e24904d7 extends Template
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

namespace Mautic\\ApiBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Model\\ClientModel;
use Mautic\\CoreBundle\\Controller\\AbstractStandardFormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\UserBundle\\Entity\\User;
use OAuth2\\OAuth2;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\Storage\\TokenStorageInterface;

class ClientController extends AbstractStandardFormController
{
    public function __construct(
        private ClientModel \$clientModel,
        FormFactoryInterface \$formFactory,
        FormFieldHelper \$fieldHelper,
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
        parent::__construct(\$formFactory, \$fieldHelper, \$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * Generate\x27s default client list.
     *
     * @param int \$page
     *
     * @return Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$page = 1)
    {
        if (!\$this->security->isGranted(\x27api:clients:view\x27)) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$pageHelper= \$pageHelperFactory->make(\x27mautic.api.client\x27, \$page);
        \$limit     = \$pageHelper->getLimit();
        \$start     = \$pageHelper->getStart();
        \$orderBy   = \$request->getSession()->get(\x27mautic.api.client.orderby\x27, \x27c.name\x27);
        \$orderByDir= \$request->getSession()->get(\x27mautic.api.client.orderbydir\x27, \x27ASC\x27);
        \$filter    = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.api.client.filter\x27, \x27\x27));
        \$apiMode   = \$request->get(\x27api_mode\x27, \$request->getSession()->get(\x27mautic.api.client.filter.api_mode\x27, \x27oauth2\x27));
        \$request->getSession()->set(\x27mautic.api.client.filter.api_mode\x27, \$apiMode);
        \$request->getSession()->set(\x27mautic.api.client.filter\x27, \$filter);

        \$clients = \$this->clientModel->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$count = count(\$clients);
        if (\$count && \$count < (\$start + 1)) {
            \$lastPage  = \$pageHelper->countPage(\$count);
            \$returnUrl = \$this->generateUrl(\x27mautic_client_index\x27, [\x27page\x27 => \$lastPage]);
            \$pageHelper->rememberPage(\$lastPage);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\ApiBundle\\Controller\\ClientController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_client_index\x27,
                        \x27mauticContent\x27 => \x27client\x27,
                    ],
                ]
            );
        }

        \$pageHelper->rememberPage(\$page);

        // filters
        \$filters = [];

        // api options
        \$apiOptions           = [];
        \$apiOptions[\x27oauth2\x27] = \x27OAuth 2\x27;
        \$filters[\x27api_mode\x27]  = [
            \x27values\x27  => [\$apiMode],
            \x27options\x27 => \$apiOptions,
        ];

        return \$this->delegateView(
            [
                \x27viewParameters\x27  => [
                    \x27items\x27       => \$clients,
                    \x27page\x27        => \$page,
                    \x27limit\x27       => \$limit,
                    \x27permissions\x27 => [
                        \x27create\x27 => \$this->security->isGranted(\x27api:clients:create\x27),
                        \x27edit\x27   => \$this->security->isGranted(\x27api:clients:editother\x27),
                        \x27delete\x27 => \$this->security->isGranted(\x27api:clients:deleteother\x27),
                    ],
                    \x27tmpl\x27        => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27searchValue\x27 => \$filter,
                    \x27filters\x27     => \$filters,
                ],
                \x27contentTemplate\x27 => \x27@MauticApi/Client/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27route\x27         => \$this->generateUrl(\x27mautic_client_index\x27, [\x27page\x27 => \$page]),
                    \x27mauticContent\x27 => \x27client\x27,
                ],
            ]
        );
    }

    public function authorizedClientsAction(TokenStorageInterface \$tokenStorage): Response
    {
        \$me = \$tokenStorage->getToken()->getUser();
        \\assert(\$me instanceof User);
        \$clients = \$this->clientModel->getUserClients(\$me);

        return \$this->render(\x27@MauticApi/Client/authorized.html.twig\x27, [\x27clients\x27 => \$clients]);
    }

    /**
     * @param int \$clientId
     */
    public function revokeAction(Request \$request, \$clientId): Response
    {
        \$success = 0;
        \$flashes = [];

        if (\x27POST\x27 == \$request->getMethod()) {
            \$client = \$this->clientModel->getEntity(\$clientId);

            if (null === \$client) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.api.client.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$clientId],
                ];
            } else {
                \$name = \$client->getName();

                \$this->clientModel->revokeAccess(\$client);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.api.client.notice.revoked\x27,
                    \x27msgVars\x27 => [
                        \x27%name%\x27 => \$name,
                    ],
                ];
            }
        }

        return \$this->postActionRedirect(
            [
                \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_user_account\x27),
                \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\ProfileController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27success\x27 => \$success,
                ],
                \x27flashes\x27 => \$flashes,
            ]
        );
    }

    /**
     * @param mixed \$objectId
     *
     * @return array|JsonResponse|RedirectResponse|Response
     */
    public function newAction(Request \$request, \$objectId = 0)
    {
        if (!\$this->security->isGranted(\x27api:clients:create\x27)) {
            return \$this->accessDenied();
        }

        \$apiMode = (0 === \$objectId) ? \$request->getSession()->get(\x27mautic.client.filter.api_mode\x27, \x27oauth2\x27) : \$objectId;
        \$request->getSession()->set(\x27mautic.client.filter.api_mode\x27, \$apiMode);

        \$this->clientModel->setApiMode(\$apiMode);

        // retrieve the entity
        \$client = \$this->clientModel->getEntity();

        // set the return URL for post actions
        \$returnUrl = \$this->generateUrl(\x27mautic_client_index\x27);

        // get the user form factory
        \$action = \$this->generateUrl(\x27mautic_client_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$form   = \$this->clientModel->createForm(\$client, \$this->formFactory, \$action);

        // remove the client id and secret fields as they\x27ll be auto generated
        \$form->remove(\x27randomId\x27);
        \$form->remove(\x27secret\x27);
        \$form->remove(\x27publicId\x27);
        \$form->remove(\x27consumerKey\x27);
        \$form->remove(\x27consumerSecret\x27);

        // /Check for a submitted form and process it
        if (\x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    // If the admin is creating API credentials, enable \x27Client Credential\x27 grant type
                    /** @var User \$user */
                    \$user = \$this->getUser();
                    if (ClientModel::API_MODE_OAUTH2 == \$apiMode && \$user->getRole()->isAdmin()) {
                        \$client->addGrantType(OAuth2::GRANT_TYPE_CLIENT_CREDENTIALS);
                    }
                    \$client->setRole(\$user->getRole());
                    \$this->clientModel->saveEntity(\$client);
                    \$this->addFlashMessage(
                        \x27mautic.api.client.notice.created\x27,
                        [
                            \x27%name%\x27         => \$client->getName(),
                            \x27%clientId%\x27     => \$client->getPublicId(),
                            \x27%clientSecret%\x27 => \$client->getSecret(),
                            \x27%url%\x27          => \$this->generateUrl(
                                \x27mautic_client_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$client->getId(),
                                ]
                            ),
                        ]
                    );
                }
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27contentTemplate\x27 => \x27Mautic\\ApiBundle\\Controller\\ClientController::indexAction\x27,
                        \x27passthroughVars\x27 => [
                            \x27activeLink\x27    => \x27#mautic_client_index\x27,
                            \x27mauticContent\x27 => \x27client\x27,
                        ],
                    ]
                );
            } elseif (\$valid) {
                return \$this->editAction(\$request, \$client->getId(), true);
            }
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$form->createView(),
                    \x27tmpl\x27 => \$request->get(\x27tmpl\x27, \x27form\x27),
                ],
                \x27contentTemplate\x27 => \x27@MauticApi/Client/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_client_new\x27,
                    \x27route\x27         => \$action,
                    \x27mauticContent\x27 => \x27client\x27,
                ],
            ]
        );
    }

    /**
     * Generates edit form and processes post data.
     *
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false)
    {
        if (!\$this->security->isGranted(\x27api:clients:editother\x27)) {
            return \$this->accessDenied();
        }

        \$client    = \$this->clientModel->getEntity(\$objectId);
        \$returnUrl = \$this->generateUrl(\x27mautic_client_index\x27);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27contentTemplate\x27 => \x27Mautic\\ApiBundle\\Controller\\ClientController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_client_index\x27,
                \x27mauticContent\x27 => \x27client\x27,
            ],
        ];

        // client not found
        if (null === \$client) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.api.client.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (\$this->clientModel->isLocked(\$client)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$client, \x27api.client\x27);
        }

        \$action = \$this->generateUrl(\x27mautic_client_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$this->clientModel->createForm(\$client, \$this->formFactory, \$action);

        // remove api_mode field
        \$form->remove(\x27api_mode\x27);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$request->getMethod()) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$this->clientModel->saveEntity(\$client, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());
                    \$this->addFlashMessage(
                        \x27mautic.core.notice.updated\x27,
                        [
                            \x27%name%\x27      => \$client->getName(),
                            \x27%menu_link%\x27 => \x27mautic_client_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_client_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$client->getId(),
                                ]
                            ),
                        ]
                    );

                    if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        return \$this->postActionRedirect(\$postActionVars);
                    }
                }
            } else {
                // unlock the entity
                \$this->clientModel->unlockEntity(\$client);

                return \$this->postActionRedirect(\$postActionVars);
            }
        } else {
            // lock the entity
            \$this->clientModel->lockEntity(\$client);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$form->createView(),
                    \x27tmpl\x27 => \$request->get(\x27tmpl\x27, \x27form\x27),
                ],
                \x27contentTemplate\x27 => \x27@MauticApi/Client/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_client_index\x27,
                    \x27route\x27         => \$action,
                    \x27mauticContent\x27 => \x27client\x27,
                ],
            ]
        );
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
        if (!\$this->security->isGranted(\x27api:clients:delete\x27)) {
            return \$this->accessDenied();
        }

        \$returnUrl = \$this->generateUrl(\x27mautic_client_index\x27);
        \$success   = 0;
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27contentTemplate\x27 => \x27Mautic\\ApiBundle\\Controller\\ClientController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_client_index\x27,
                \x27success\x27       => \$success,
                \x27mauticContent\x27 => \x27client\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            \$entity = \$this->clientModel->getEntity(\$objectId);
            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.api.client.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (\$this->clientModel->isLocked(\$entity)) {
                // deny access if the entity is locked
                return \$this->isLocked(\$postActionVars, \$entity, \x27api.client\x27);
            } else {
                \$this->clientModel->deleteEntity(\$entity);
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
        }

        return \$this->postActionRedirect(
            array_merge(
                \$postActionVars,
                [
                    \x27flashes\x27 => \$flashes,
                ]
            )
        );
    }

    public function getModelName(): string
    {
        return \x27api.client\x27;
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
        return "@bundles/ApiBundle/Controller/ClientController.php";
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
        return new Source("", "@bundles/ApiBundle/Controller/ClientController.php", "/var/www/html/mautic/app/bundles/ApiBundle/Controller/ClientController.php");
    }
}
