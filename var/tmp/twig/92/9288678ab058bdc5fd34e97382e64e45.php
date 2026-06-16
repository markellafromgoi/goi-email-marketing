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

/* @bundles/UserBundle/Controller/SecurityController.php */
class __TwigTemplate_773c388432a1ed274d98970da25abdaf extends Template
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

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Controller\\CommonController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\UserBundle\\Exception\\WeakPasswordException;
use Mautic\\UserBundle\\Security\\SAML\\Helper as SAMLHelper;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\Session\\SessionInterface;
use Symfony\\Component\\HttpKernel\\Event\\RequestEvent;
use Symfony\\Component\\HttpKernel\\KernelEvents;
use Symfony\\Component\\Security\\Core\\Authorization\\AuthorizationCheckerInterface;
use Symfony\\Component\\Security\\Core\\Exception;
use Symfony\\Component\\Security\\Http\\Authentication\\AuthenticationUtils;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class SecurityController extends CommonController implements EventSubscriberInterface
{
    public function __construct(
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        ?RequestStack \$requestStack,
        ?CorePermissions \$security,
        private AuthorizationCheckerInterface \$authorizationChecker,
    ) {
        parent::__construct(\$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    public function onRequest(RequestEvent \$event): void
    {
        \$controller = \$event->getRequest()->attributes->get(\x27_controller\x27);
        \\assert(is_string(\$controller));

        if (!str_contains(\$controller, self::class)) {
            return;
        }

        // redirect user if they are already authenticated
        if (\$this->authorizationChecker->isGranted(\x27IS_AUTHENTICATED_FULLY\x27)
            || \$this->authorizationChecker->isGranted(\x27IS_AUTHENTICATED_REMEMBERED\x27)
        ) {
            \$redirectUrl = \$this->generateUrl(\x27mautic_dashboard_index\x27);
            \$event->setResponse(new RedirectResponse(\$redirectUrl));
        }
    }

    /**
     * Generates login form and processes login.
     */
    public function loginAction(Request \$request, AuthenticationUtils \$authenticationUtils, IntegrationHelper \$integrationHelper, TranslatorInterface \$translator): Response
    {
        \$error = \$authenticationUtils->getLastAuthenticationError();

        if (null !== \$error) {
            if (\$error instanceof WeakPasswordException) {
                \$this->addFlash(FlashBag::LEVEL_ERROR, \$translator->trans(\x27mautic.user.auth.error.weakpassword\x27, [], \x27flashes\x27));

                return \$this->forward(\x27Mautic\\UserBundle\\Controller\\PublicController::passwordResetAction\x27);
            } elseif (\$error instanceof Exception\\BadCredentialsException) {
                \$msg = \x27mautic.user.auth.error.invalidlogin\x27;
            } elseif (\$error instanceof Exception\\DisabledException) {
                \$msg = \x27mautic.user.auth.error.disabledaccount\x27;
            } elseif (\$error instanceof Exception\\AuthenticationException) {
                \$msg = \$error->getMessageKey();
            } else {
                \$msg = \$error->getMessage();
            }

            \$messageVars = \$error instanceof Exception\\AuthenticationException ? \$error->getMessageData() : [];
            \$this->addFlashMessage(\$msg, \$messageVars, FlashBag::LEVEL_ERROR, null);
        }
        \$request->query->set(\x27tmpl\x27, \x27login\x27);

        // Get a list of SSO integrations
        \$integrations = \$integrationHelper->getIntegrationObjects(null, [\x27sso_service\x27], true, null, true);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27last_username\x27 => \$authenticationUtils->getLastUsername(),
                \x27integrations\x27  => \$integrations,
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/Security/login.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27          => \$this->generateUrl(\x27login\x27),
                \x27mauticContent\x27  => \x27user\x27,
                \x27sessionExpired\x27 => true,
            ],
        ]);
    }

    /**
     * Do nothing.
     */
    public function loginCheckAction(): void
    {
    }

    /**
     * The plugin should be handling this in it\x27s listener.
     */
    public function ssoLoginAction(\$integration): RedirectResponse
    {
        return new RedirectResponse(\$this->generateUrl(\x27login\x27));
    }

    /**
     * The plugin should be handling this in it\x27s listener.
     */
    public function ssoLoginCheckAction(\$integration): RedirectResponse
    {
        // The plugin should be handling this in it\x27s listener

        return new RedirectResponse(\$this->generateUrl(\x27login\x27));
    }

    public function samlLoginRetryAction(Request \$request, SAMLHelper \$samlHelper, SessionInterface \$session): Response
    {
        if (!\$samlHelper->isSamlEnabled()) {
            return new RedirectResponse(\$this->generateUrl(\x27login\x27));
        }

        \$session->invalidate();

        \$this->addFlashMessage(\x27mautic.user.security.saml.clearsession\x27, [], FlashBag::LEVEL_ERROR);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27loginRoute\x27 => \$this->generateUrl(\x27lightsaml_sp.discovery\x27),
            ],
            \x27contentTemplate\x27 => \x27@MauticUser/Security/saml_login_retry.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27          => \$this->generateUrl(\x27mautic_base_index\x27),
                \x27mauticContent\x27  => \x27user\x27,
                \x27sessionExpired\x27 => true,
            ],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => \x27onRequest\x27,
        ];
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
        return "@bundles/UserBundle/Controller/SecurityController.php";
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
        return new Source("", "@bundles/UserBundle/Controller/SecurityController.php", "/var/www/html/mautic/app/bundles/UserBundle/Controller/SecurityController.php");
    }
}
