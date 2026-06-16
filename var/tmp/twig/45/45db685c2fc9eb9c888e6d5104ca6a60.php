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

/* @bundles/UserBundle/Controller/PublicController.php */
class __TwigTemplate_056ee36e6b084a5acbac9b637be35eab extends Template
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
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Form\\Type\\PasswordResetConfirmType;
use Mautic\\UserBundle\\Form\\Type\\PasswordResetType;
use Mautic\\UserBundle\\Model\\UserModel;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasherInterface;

class PublicController extends FormController
{
    /**
     * Generates a new password for the user and emails it to them.
     */
    public function passwordResetAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\RedirectResponse|\\Symfony\\Component\\HttpFoundation\\Response
    {
        /** @var UserModel \$model */
        \$model = \$this->getModel(\x27user\x27);

        \$data   = [\x27identifier\x27 => \x27\x27];
        \$action = \$this->generateUrl(\x27mautic_user_passwordreset\x27);
        \$form   = \$this->formFactory->create(PasswordResetType::class, \$data, [\x27action\x27 => \$action]);

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$request->getMethod()) {
            if (\$isValid = \$this->isFormValid(\$form)) {
                // find the user
                \$data = \$form->getData();
                \$user = \$model->getRepository()->findByIdentifier(\$data[\x27identifier\x27]);

                /**
                 * Calculation of time to standardize fix response for vulnerability
                 * Users enumeration - forgot password. Constant response time is 1s.
                 */
                \$desiredTime = 1.0;
                \$startTime   = microtime(true);

                try {
                    if (null !== \$user) {
                        \$model->sendResetEmail(\$user);
                    }
                    \$this->addFlashMessage(\x27mautic.user.user.notice.passwordreset\x27);
                } catch (\\Exception) {
                    \$this->addFlashMessage(\x27mautic.user.user.notice.passwordreset.error\x27, [], \x27error\x27);
                }

                \$endTime       = microtime(true);
                \$executionTime = \$endTime - \$startTime;

                if (\$executionTime < \$desiredTime) {
                    usleep((int) ((\$desiredTime - \$executionTime) * 1000000));
                }

                return \$this->redirectToRoute(\x27login\x27);
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$form->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/Security/reset.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27 => \$action,
            ],
        ]);
    }

    public function passwordResetConfirmAction(Request \$request, UserPasswordHasherInterface \$hasher): mixed
    {
        /** @var UserModel \$model */
        \$model = \$this->getModel(\x27user\x27);

        \$data   = [\x27identifier\x27 => \x27\x27, \x27password\x27 => \x27\x27, \x27password_confirm\x27 => \x27\x27];
        \$action = \$this->generateUrl(\x27mautic_user_passwordresetconfirm\x27);
        \$form   = \$this->formFactory->create(PasswordResetConfirmType::class, [], [\x27action\x27 => \$action]);
        \$token  = \$request->query->get(\x27token\x27);

        if (\$token) {
            \$request->getSession()->set(\x27resetToken\x27, \$token);
        }

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$request->getMethod()) {
            if (\$isValid = \$this->isFormValid(\$form)) {
                // find the user
                \$data = \$form->getData();
                /** @var User \$user */
                \$user = \$model->getRepository()->findByIdentifier(\$data[\x27identifier\x27]);

                if (null == \$user) {
                    \$this->addFlashMessage(\x27mautic.user.user.notice.passwordreset.success\x27);

                    return \$this->redirectToRoute(\x27login\x27);
                }
                if (\$request->getSession()->has(\x27resetToken\x27)) {
                    \$resetToken = \$request->getSession()->get(\x27resetToken\x27);

                    if (\$model->confirmResetToken(\$user, \$resetToken)) {
                        \$encodedPassword = \$model->checkNewPassword(\$user, \$hasher, \$data[\x27plainPassword\x27]);
                        \$user->setPassword(\$encodedPassword);
                        \$model->saveEntity(\$user);

                        \$this->addFlashMessage(\x27mautic.user.user.notice.passwordreset.success\x27);

                        \$request->getSession()->remove(\x27resetToken\x27);

                        return \$this->redirectToRoute(\x27login\x27);
                    }

                    return \$this->delegateView([
                        \x27viewParameters\x27 => [
                            \x27form\x27 => \$form->createView(),
                        ],
                        \x27contentTemplate\x27 => \x27@MauticUser/Security/resetconfirm.html.twig\x27,
                        \x27passthroughVars\x27 => [
                            \x27route\x27 => \$action,
                        ],
                    ]);
                }
                \$this->addFlashMessage(\x27mautic.user.user.notice.passwordreset.missingtoken\x27);

                return \$this->redirectToRoute(\x27mautic_user_passwordresetconfirm\x27);
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$form->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/Security/resetconfirm.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27 => \$action,
            ],
        ]);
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
        return "@bundles/UserBundle/Controller/PublicController.php";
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
        return new Source("", "@bundles/UserBundle/Controller/PublicController.php", "/var/www/html/mautic/app/bundles/UserBundle/Controller/PublicController.php");
    }
}
