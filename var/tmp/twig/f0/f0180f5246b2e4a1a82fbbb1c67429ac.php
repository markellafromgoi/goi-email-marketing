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

/* @bundles/UserBundle/Controller/UserController.php */
class __TwigTemplate_13b5624a90a61c450c0764a3d816df7d extends Template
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

namespace Mautic\\UserBundle\\Controller;

use JMS\\Serializer\\SerializerInterface;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\UserBundle\\Form\\Type\\ContactType;
use Mautic\\UserBundle\\Model\\RoleModel;
use Mautic\\UserBundle\\Model\\UserModel;
use Mautic\\UserBundle\\Security\\SAML\\Helper as SAMLHelper;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasherInterface;

class UserController extends FormController
{
    /**
     * Generate\x27s default user list.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, int \$page = 1)
    {
        if (!\$this->security->isGranted(\x27user:users:view\x27)) {
            return \$this->accessDenied();
        }
        \$pageHelper = \$pageHelperFactory->make(\x27mautic.user\x27, \$page);

        \$this->setListFilters();

        \$currentUserId = \$this->user->getId();
        \$limit         = \$pageHelper->getLimit();
        \$start         = \$pageHelper->getStart();
        \$orderBy       = \$request->getSession()->get(\x27mautic.user.orderby\x27, \x27u.lastName, u.firstName, u.username\x27);
        \$orderByDir    = \$request->getSession()->get(\x27mautic.user.orderbydir\x27, \x27ASC\x27);
        \$search        = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.user.filter\x27, \x27\x27));
        \$search        = html_entity_decode(\$search);
        \$request->getSession()->set(\x27mautic.user.filter\x27, \$search);

        // do some default filtering
        \$filter = [\x27string\x27 => \$search, \x27force\x27 => \x27\x27];
        \$tmpl   = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;
        \$users  = \$this->getModel(\x27user.user\x27)->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]);

        // Check to see if the number of pages match the number of users
        \$count = count(\$users);
        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            \$lastPage = \$pageHelper->countPage(\$count);
            \$pageHelper->rememberPage(\$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_user_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27      => \$returnUrl,
                \x27viewParameters\x27 => [
                    \x27page\x27 => \$lastPage,
                    \x27tmpl\x27 => \$tmpl,
                ],
                \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_user_index\x27,
                    \x27mauticContent\x27 => \x27user\x27,
                ],
            ]);
        }

        \$pageHelper->rememberPage(\$page);

        return \$this->delegateView([
            \x27viewParameters\x27  => [
                \x27items\x27         => \$users,
                \x27searchValue\x27   => \$search,
                \x27page\x27          => \$page,
                \x27limit\x27         => \$limit,
                \x27tmpl\x27          => \$tmpl,
                \x27currentUserId\x27 => \$currentUserId,
                \x27permissions\x27   => [
                    \x27create\x27 => \$this->security->isGranted(\x27user:users:create\x27),
                    \x27edit\x27   => \$this->security->isGranted(\x27user:users:editother\x27),
                    \x27delete\x27 => \$this->security->isGranted(\x27user:users:deleteother\x27),
                ],
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/User/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27         => \$this->generateUrl(\x27mautic_user_index\x27, [\x27page\x27 => \$page]),
                \x27mauticContent\x27 => \x27user\x27,
            ],
        ]);
    }

    /**
     * Generate\x27s form and processes new post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|Response
     */
    public function newAction(Request \$request, LanguageHelper \$languageHelper, UserPasswordHasherInterface \$hasher, SAMLHelper \$samlHelper)
    {
        if (!\$this->security->isGranted(\x27user:users:create\x27)) {
            return \$this->accessDenied();
        }

        /** @var UserModel \$model */
        \$model = \$this->getModel(\x27user.user\x27);

        // retrieve the user entity
        \$user = \$model->getEntity();

        // set the return URL for post actions
        \$returnUrl = \$this->generateUrl(\x27mautic_user_index\x27);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.user.page\x27, 1);

        // get the user form factory
        \$action = \$this->generateUrl(\x27mautic_user_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$form   = \$model->createForm(\$user, \$this->formFactory, \$action);

        // Check for a submitted form and process it
        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                // check to see if the password needs to be rehashed
                \$formUser          = \$request->request->all()[\x27user\x27] ?? [];
                \$submittedPassword = \$formUser[\x27plainPassword\x27][\x27password\x27] ?? null;
                \$password          = \$model->checkNewPassword(\$user, \$hasher, \$submittedPassword);

                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$user->setPassword(\$password);
                    \$model->saveEntity(\$user);

                    // check if the user\x27s locale has been downloaded already, fetch it if not
                    \$installedLanguages = \$languageHelper->getSupportedLanguages();

                    if (\$user->getLocale() && !array_key_exists(\$user->getLocale(), \$installedLanguages)) {
                        \$fetchLanguage = \$languageHelper->extractLanguagePackage(\$user->getLocale());

                        // If there is an error, we need to reset the user\x27s locale to the default
                        if (\$fetchLanguage[\x27error\x27]) {
                            \$user->setLocale(null);
                            \$model->saveEntity(\$user);
                            \$message     = \x27mautic.core.could.not.set.language\x27;
                            \$messageVars = [];

                            if (isset(\$fetchLanguage[\x27message\x27])) {
                                \$message = \$fetchLanguage[\x27message\x27];
                            }

                            if (isset(\$fetchLanguage[\x27vars\x27])) {
                                \$messageVars = \$fetchLanguage[\x27vars\x27];
                            }

                            \$this->addFlashMessage(\$message, \$messageVars);
                        }
                    }

                    \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                        \x27%name%\x27      => \$user->getName(),
                        \x27%menu_link%\x27 => \x27mautic_user_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_user_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$user->getId(),
                        ]),
                    ]);
                }
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect([
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page, \x27isSamlUser\x27 => false],
                    \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_user_index\x27,
                        \x27mauticContent\x27 => \x27user\x27,
                    ],
                ]);
            } elseif (\$valid) {
                return \$this->editAction(\$request, \$languageHelper, \$hasher, \$samlHelper, \$user->getId(), true);
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27  => [\x27form\x27 => \$form->createView(), \x27isSamlUser\x27 => false],
            \x27contentTemplate\x27 => \x27@MauticUser/User/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_user_new\x27,
                \x27route\x27         => \$action,
                \x27mauticContent\x27 => \x27user\x27,
            ],
        ]);
    }

    /**
     * Generates edit form and processes post data.
     *
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|Response
     */
    public function editAction(Request \$request, LanguageHelper \$languageHelper, UserPasswordHasherInterface \$hasher, SAMLHelper \$samlHelper, \$objectId, \$ignorePost = false)
    {
        if (!\$this->security->isGranted(\x27user:users:edit\x27)) {
            return \$this->accessDenied();
        }
        \$model = \$this->getModel(\x27user.user\x27);
        \\assert(\$model instanceof UserModel);
        \$user = \$model->getEntity(\$objectId);
        if (null === \$user) {
            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_user_index\x27),
                \x27flashes\x27         => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.user.user.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        }
        \$oldEmail = \$user->getEmail();

        /** @var AuditLogModel \$auditLogModel */
        \$auditLogModel      = \$this->getModel(\x27core.auditlog\x27);
        \$auditLogRepository = \$auditLogModel->getRepository();
        \$userActivity       = \$auditLogRepository->getLogsForUser(\$user);
        \$users              = \$model->getEntities();

        \$roleModel = \$this->getModel(\x27user.role\x27);
        \\assert(\$roleModel instanceof RoleModel);
        \$roleRepository     = \$roleModel->getRepository();
        \$roles              = \$roleRepository->getEntities();

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.user.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_user_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_user_index\x27,
                \x27mauticContent\x27 => \x27user\x27,
            ],
        ];

        if (\$model->isLocked(\$user)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$user, \x27user.user\x27);
        }

        \$action = \$this->generateUrl(\x27mautic_user_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$user, \$this->formFactory, \$action);

        \$isSamlUser    = \$samlHelper->isSamlSession();
        if (\$isSamlUser) {
            \$form->remove(\x27plainPassword\x27);
        }

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$request->getMethod()) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                // check to see if the password needs to be rehashed
                \$formUser          = \$request->request->all()[\x27user\x27] ?? [];
                \$submittedPassword = \$formUser[\x27plainPassword\x27][\x27password\x27] ?? null;
                \$password          = \$model->checkNewPassword(\$user, \$hasher, \$submittedPassword);
                \$newEmail          = \$formUser[\x27email\x27] ?? null;

                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$user->setPassword(\$password);
                    \$model->saveEntity(\$user, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());
                    if (!empty(\$submittedPassword)) {
                        \$model->sendChangePasswordInfo(\$user);
                    }

                    if (\$newEmail !== \$oldEmail) {
                        \$model->sendChangeEmailInfo(\$oldEmail, \$user);
                    }

                    // check if the user\x27s locale has been downloaded already, fetch it if not
                    \$installedLanguages = \$languageHelper->getSupportedLanguages();

                    if (\$user->getLocale() && !array_key_exists(\$user->getLocale(), \$installedLanguages)) {
                        \$fetchLanguage = \$languageHelper->extractLanguagePackage(\$user->getLocale());

                        // If there is an error, we need to reset the user\x27s locale to the default
                        if (\$fetchLanguage[\x27error\x27]) {
                            \$user->setLocale(null);
                            \$model->saveEntity(\$user);
                            \$message     = \x27mautic.core.could.not.set.language\x27;
                            \$messageVars = [];

                            if (isset(\$fetchLanguage[\x27message\x27])) {
                                \$message = \$fetchLanguage[\x27message\x27];
                            }

                            if (isset(\$fetchLanguage[\x27vars\x27])) {
                                \$messageVars = \$fetchLanguage[\x27vars\x27];
                            }

                            \$this->addFlashMessage(\$message, \$messageVars);
                        }
                    }

                    \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                        \x27%name%\x27      => \$user->getName(),
                        \x27%menu_link%\x27 => \x27mautic_user_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_user_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$user->getId(),
                        ]),
                    ]);
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$user);
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(\$postActionVars);
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$user);
        }

        return \$this->delegateView([
            \x27viewParameters\x27  => [
                \x27form\x27                   => \$form->createView(),
                \x27logs\x27                   => \$userActivity,
                \x27users\x27                  => \$users,
                \x27roles\x27                  => \$roles,
                \x27editAction\x27             => true,
                \x27isSamlUser\x27             => \$isSamlUser,
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/User/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_user_index\x27,
                \x27route\x27         => \$action,
                \x27mauticContent\x27 => \x27user\x27,
            ],
        ]);
    }

    /**
     * Deletes a user object.
     *
     * @param int \$objectId
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        if (!\$this->security->isGranted(\x27user:users:delete\x27)) {
            return \$this->accessDenied();
        }

        \$currentUser    = \$this->user;
        \$page           = \$request->getSession()->get(\x27mautic.user.page\x27, 1);
        \$returnUrl      = \$this->generateUrl(\x27mautic_user_index\x27, [\x27page\x27 => \$page]);
        \$success        = 0;
        \$flashes        = [];
        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_user_index\x27,
                \x27route\x27         => \$returnUrl,
                \x27success\x27       => \$success,
                \x27mauticContent\x27 => \x27user\x27,
            ],
        ];
        if (\x27POST\x27 === \$request->getMethod()) {
            // ensure the user logged in is not getting deleted
            if ((int) \$currentUser->getId() !== (int) \$objectId) {
                \$model = \$this->getModel(\x27user.user\x27);
                \\assert(\$model instanceof UserModel);
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.user.user.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (\$model->isLocked(\$entity)) {
                    return \$this->isLocked(\$postActionVars, \$entity, \x27user.user\x27);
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
            } else {
                \$flashes[] = [
                    \x27type\x27 => \x27error\x27,
                    \x27msg\x27  => \x27mautic.user.user.error.cannotdeleteself\x27,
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
     * Contacts a user.
     *
     * @param int \$objectId
     */
    public function contactAction(Request \$request, SerializerInterface \$serializer, MailHelper \$mailer, IpLookupHelper \$ipLookupHelper, \$objectId): Response|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
    {
        \$model = \$this->getModel(\x27user.user\x27);
        \$user  = \$model->getEntity(\$objectId);

        // user not found
        if (null === \$user) {
            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_dashboard_index\x27),
                \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::contactAction\x27,
                \x27flashes\x27         => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.user.user.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        }

        \$action = \$this->generateUrl(\x27mautic_user_action\x27, [\x27objectAction\x27 => \x27contact\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$this->createForm(ContactType::class, [], [\x27action\x27 => \$action]);

        \$currentUser = \$this->user;

        if (\x27POST\x27 === \$request->getMethod()) {
            \$contact   = \$request->request->all()[\x27contact\x27] ?? [];
            \$formUrl   = \$contact[\x27returnUrl\x27] ?? \x27\x27;
            \$returnUrl = \$formUrl ? urldecode(\$formUrl) : \$this->generateUrl(\x27mautic_dashboard_index\x27);
            \$valid     = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$subject = InputHelper::clean(\$form->get(\x27msg_subject\x27)->getData());
                    \$body    = InputHelper::clean(\$form->get(\x27msg_body\x27)->getData());

                    \$mailer->setFrom(\$currentUser->getEmail(), \$currentUser->getName());
                    \$mailer->setSubject(\$subject);
                    \$mailer->setTo(\$user->getEmail(), \$user->getName());
                    \$mailer->setBody(\$body);
                    \$mailer->send();

                    \$reEntity = \$form->get(\x27entity\x27)->getData();
                    if (empty(\$reEntity)) {
                        \$bundle   = \$object   = \x27user\x27;
                        \$entityId = \$user->getId();
                    } else {
                        \$bundle = \$object = \$reEntity;
                        if (strpos(\$reEntity, \x27:\x27)) {
                            [\$bundle, \$object] = explode(\x27:\x27, \$reEntity);
                        }
                        \$entityId = \$form->get(\x27id\x27)->getData();
                    }

                    \$details = \$serializer->serialize([
                        \x27from\x27    => \$currentUser->getName(),
                        \x27to\x27      => \$user->getName(),
                        \x27subject\x27 => \$subject,
                        \x27message\x27 => \$body,
                    ], \x27json\x27);

                    \$log = [
                        \x27bundle\x27    => \$bundle,
                        \x27object\x27    => \$object,
                        \x27objectId\x27  => \$entityId,
                        \x27action\x27    => \x27communication\x27,
                        \x27details\x27   => \$details,
                        \x27ipAddress\x27 => \$ipLookupHelper->getIpAddressFromRequest(),
                    ];
                    \$auditLogModel = \$this->getModel(\x27core.auditlog\x27);
                    \\assert(\$auditLogModel instanceof AuditLogModel);
                    \$auditLogModel->writeToLog(\$log);

                    \$this->addFlashMessage(\x27mautic.user.user.notice.messagesent\x27, [\x27%name%\x27 => \$user->getName()]);
                }
            }
            if (\$cancelled || \$valid) {
                return \$this->redirect(\$returnUrl);
            }
        } else {
            \$reEntityId = (int) \$request->get(\x27id\x27);
            \$reSubject  = InputHelper::clean(\$request->get(\x27subject\x27));
            \$returnUrl  = InputHelper::clean(\$request->get(\x27returnUrl\x27, \$this->generateUrl(\x27mautic_dashboard_index\x27)));
            \$reEntity   = InputHelper::clean(\$request->get(\x27entity\x27));

            \$form->get(\x27entity\x27)->setData(\$reEntity);
            \$form->get(\x27id\x27)->setData(\$reEntityId);
            \$form->get(\x27returnUrl\x27)->setData(\$returnUrl);

            if (!empty(\$reEntity) && !empty(\$reEntityId)) {
                /** @var FormModel<object> \$model */
                \$model  = \$this->getModel(\$reEntity);
                \$entity = \$model->getEntity(\$reEntityId);

                if (null !== \$entity) {
                    \$subject = \$model->getUserContactSubject(\$reSubject, \$entity);
                    \$form->get(\x27msg_subject\x27)->setData(\$subject);
                }
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$form->createView(),
                \x27user\x27 => \$user,
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/User/contact.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27         => \$action,
                \x27mauticContent\x27 => \x27user\x27,
            ],
        ]);
    }

    /**
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.user.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_user_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\UserController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_user_index\x27,
                \x27mauticContent\x27 => \x27user\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27user\x27);
            \\assert(\$model instanceof UserModel);
            \$ids         = json_decode(\$request->query->get(\x27ids\x27, \x27\x27));
            \$deleteIds   = [];
            \$currentUser = \$this->user;

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if ((int) \$currentUser->getId() === (int) \$objectId) {
                    \$flashes[] = [
                        \x27type\x27 => \x27error\x27,
                        \x27msg\x27  => \x27mautic.user.user.error.cannotdeleteself\x27,
                    ];
                } elseif (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.user.user.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->isGranted(\x27user:users:delete\x27)) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27user\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.user.user.notice.batch_deleted\x27,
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
        return "@bundles/UserBundle/Controller/UserController.php";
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
        return new Source("", "@bundles/UserBundle/Controller/UserController.php", "/var/www/html/mautic/app/bundles/UserBundle/Controller/UserController.php");
    }
}
