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

/* @bundles/UserBundle/Controller/ProfileController.php */
class __TwigTemplate_c4740b9f6cd7f754b088682737618740 extends Template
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

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Model\\UserModel;
use Mautic\\UserBundle\\Security\\SAML\\Helper as SAMLHelper;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasherInterface;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\Storage\\TokenStorageInterface;

class ProfileController extends FormController
{
    /**
     * Generate\x27s account profile.
     */
    public function indexAction(Request \$request, LanguageHelper \$languageHelper, UserPasswordHasherInterface \$hasher,
        TokenStorageInterface \$tokenStorage, SAMLHelper \$samlHelper): Response|RedirectResponse
    {
        // get current user
        \$me = \$tokenStorage->getToken()->getUser();
        \\assert(\$me instanceof User);
        /** @var UserModel \$model */
        \$model = \$this->getModel(\x27user\x27);

        // set some permissions
        \$permissions = [
            \x27apiAccess\x27 => (\$this->coreParametersHelper->get(\x27api_enabled\x27)) ?
                \$this->security->isGranted(\x27api:access:full\x27)
                : 0,
            \x27editName\x27     => \$this->security->isGranted(\x27user:profile:editname\x27),
            \x27editUsername\x27 => \$this->security->isGranted(\x27user:profile:editusername\x27),
            \x27editPosition\x27 => \$this->security->isGranted(\x27user:profile:editposition\x27),
            \x27editEmail\x27    => \$this->security->isGranted(\x27user:profile:editemail\x27),
        ];

        \$action = \$this->generateUrl(\x27mautic_user_account\x27);
        \$form   = \$model->createForm(\$me, \$this->formFactory, \$action, [\x27in_profile\x27 => true]);

        \$overrides = [];

        // make sure this user has access to edit privileged fields
        foreach (\$permissions as \$permName => \$hasAccess) {
            if (\x27apiAccess\x27 == \$permName) {
                continue;
            }

            if (!\$hasAccess) {
                // set the value to its original
                switch (\$permName) {
                    case \x27editName\x27:
                        \$overrides[\x27firstName\x27] = \$me->getFirstName();
                        \$overrides[\x27lastName\x27]  = \$me->getLastName();
                        \$form->remove(\x27firstName\x27);
                        \$form->add(
                            \x27firstName_unbound\x27,
                            TextType::class,
                            [
                                \x27label\x27      => \x27mautic.core.firstname\x27,
                                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                                \x27mapped\x27     => false,
                                \x27disabled\x27   => true,
                                \x27data\x27       => \$me->getFirstName(),
                                \x27required\x27   => false,
                            ]
                        );

                        \$form->remove(\x27lastName\x27);
                        \$form->add(
                            \x27lastName_unbound\x27,
                            TextType::class,
                            [
                                \x27label\x27      => \x27mautic.core.lastname\x27,
                                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                                \x27mapped\x27     => false,
                                \x27disabled\x27   => true,
                                \x27data\x27       => \$me->getLastName(),
                                \x27required\x27   => false,
                            ]
                        );
                        break;

                    case \x27editUsername\x27:
                        \$overrides[\x27username\x27] = \$me->getUserIdentifier();
                        \$form->remove(\x27username\x27);
                        \$form->add(
                            \x27username_unbound\x27,
                            TextType::class,
                            [
                                \x27label\x27      => \x27mautic.core.username\x27,
                                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                                \x27mapped\x27     => false,
                                \x27disabled\x27   => true,
                                \x27data\x27       => \$me->getUserIdentifier(),
                                \x27required\x27   => false,
                            ]
                        );
                        break;
                    case \x27editPosition\x27:
                        \$overrides[\x27position\x27] = \$me->getPosition();
                        \$form->remove(\x27position\x27);
                        \$form->add(
                            \x27position_unbound\x27,
                            TextType::class,
                            [
                                \x27label\x27      => \x27mautic.core.position\x27,
                                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                                \x27mapped\x27     => false,
                                \x27disabled\x27   => true,
                                \x27data\x27       => \$me->getPosition(),
                                \x27required\x27   => false,
                            ]
                        );
                        break;
                    case \x27editEmail\x27:
                        \$overrides[\x27email\x27] = \$me->getEmail();
                        \$form->remove(\x27email\x27);
                        \$form->add(
                            \x27email_unbound\x27,
                            TextType::class,
                            [
                                \x27label\x27      => \x27mautic.core.type.email\x27,
                                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                                \x27mapped\x27     => false,
                                \x27disabled\x27   => true,
                                \x27data\x27       => \$me->getEmail(),
                                \x27required\x27   => false,
                            ]
                        );
                        break;
                }
            }
        }

        // Check for a submitted form and process it
        \$submitted = \$request->getSession()->get(\x27formProcessed\x27, 0);
        if (\x27POST\x27 === \$request->getMethod() && !\$submitted) {
            \$request->getSession()->set(\x27formProcessed\x27, 1);

            // check to see if the password needs to be rehashed
            \$formUser              = \$request->request->all()[\x27user\x27] ?? [];
            \$submittedPassword     = \$formUser[\x27plainPassword\x27][\x27password\x27] ?? null;
            \$overrides[\x27password\x27] = \$model->checkNewPassword(\$me, \$hasher, \$submittedPassword);
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$this->isFormValid(\$form)) {
                    foreach (\$overrides as \$k => \$v) {
                        \$func = \x27set\x27.ucfirst(\$k);
                        \$me->\$func(\$v);
                    }

                    // form is valid so process the data
                    \$model->saveEntity(\$me);

                    // check if the user\x27s locale has been downloaded already, fetch it if not
                    \$installedLanguages = \$languageHelper->getSupportedLanguages();

                    if (\$me->getLocale() && !array_key_exists(\$me->getLocale(), \$installedLanguages)) {
                        \$fetchLanguage = \$languageHelper->extractLanguagePackage(\$me->getLocale());

                        // If there is an error, we need to reset the user\x27s locale to the default
                        if (\$fetchLanguage[\x27error\x27]) {
                            \$me->setLocale(null);
                            \$model->saveEntity(\$me);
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

                    // Update timezone and locale
                    \$tz = \$me->getTimezone();
                    if (empty(\$tz)) {
                        \$tz = \$this->coreParametersHelper->getDefaultTimezone();
                    }
                    \$request->getSession()->set(\x27_timezone\x27, \$tz);

                    \$locale = \$me->getLocale();
                    if (empty(\$locale)) {
                        \$locale = \$this->coreParametersHelper->get(\x27locale\x27);
                    }
                    \$request->getSession()->set(\x27_locale\x27, \$locale);

                    \$returnUrl = \$this->generateUrl(\x27mautic_user_account\x27);

                    return \$this->postActionRedirect(
                        [
                            \x27returnUrl\x27       => \$returnUrl,
                            \x27contentTemplate\x27 => \x27Mautic\\UserBundle\\Controller\\ProfileController::indexAction\x27,
                            \x27passthroughVars\x27 => [
                                \x27mauticContent\x27 => \x27user\x27,
                            ],
                            \x27flashes\x27 => [ // success
                                [
                                    \x27type\x27 => \x27notice\x27,
                                    \x27msg\x27  => \x27mautic.user.account.notice.updated\x27,
                                ],
                            ],
                        ]
                    );
                }
            } else {
                return \$this->redirectToRoute(\x27mautic_dashboard_index\x27);
            }
        }
        \$request->getSession()->set(\x27formProcessed\x27, 0);

        \$isSamlUser    = \$samlHelper->isSamlSession();
        if (\$isSamlUser) {
            \$form->remove(\x27plainPassword\x27);
        }

        \$parameters = [
            \x27permissions\x27       => \$permissions,
            \x27me\x27                => \$me,
            \x27userForm\x27          => \$form->createView(),
            \x27isSamlUser\x27        => \$isSamlUser,
            \x27authorizedClients\x27 => \$this->forward(\x27Mautic\\ApiBundle\\Controller\\ClientController::authorizedClientsAction\x27)->getContent(),
        ];

        return \$this->delegateView(
            [
                \x27viewParameters\x27  => \$parameters,
                \x27contentTemplate\x27 => \x27@MauticUser/Profile/index.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27route\x27         => \$this->generateUrl(\x27mautic_user_account\x27),
                    \x27mauticContent\x27 => \x27user\x27,
                ],
            ]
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
        return "@bundles/UserBundle/Controller/ProfileController.php";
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
        return new Source("", "@bundles/UserBundle/Controller/ProfileController.php", "/var/www/html/mautic/app/bundles/UserBundle/Controller/ProfileController.php");
    }
}
