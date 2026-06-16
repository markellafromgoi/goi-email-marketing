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

/* @bundles/PluginBundle/Controller/AuthController.php */
class __TwigTemplate_d2a0d134b541ed7958d4181550aeeb24 extends Template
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

namespace Mautic\\PluginBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\PluginBundle\\Event\\PluginIntegrationAuthRedirectEvent;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\PluginBundle\\PluginEvents;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;

class AuthController extends FormController
{
    /**
     * @param string \$integration
     *
     * @return JsonResponse
     */
    public function authCallbackAction(Request \$request, IntegrationHelper \$integrationHelper, \$integration): JsonResponse|RedirectResponse
    {
        \$isAjax  = \$request->isXmlHttpRequest();
        \$session = \$request->getSession();

        \$integrationObject = \$integrationHelper->getIntegrationObject(\$integration);

        // check to see if the service exists
        if (!\$integrationObject) {
            \$session->set(\x27mautic.integration.postauth.message\x27, [\x27mautic.integration.notfound\x27, [\x27%name%\x27 => \$integration], \x27error\x27]);
            if (\$isAjax) {
                return new JsonResponse([\x27url\x27 => \$this->generateUrl(\x27mautic_integration_auth_postauth\x27, [\x27integration\x27 => \$integration])]);
            }

            return new RedirectResponse(\$this->generateUrl(\x27mautic_integration_auth_postauth\x27, [\x27integration\x27 => \$integration]));
        }

        try {
            \$error = \$integrationObject->authCallback();
        } catch (\\InvalidArgumentException \$e) {
            \$session->set(\x27mautic.integration.postauth.message\x27, [\$e->getMessage(), [], \x27error\x27]);
            \$redirectUrl = \$this->generateUrl(\x27mautic_integration_auth_postauth\x27, [\x27integration\x27 => \$integration]);
            if (\$isAjax) {
                return new JsonResponse([\x27url\x27 => \$redirectUrl]);
            }

            return new RedirectResponse(\$redirectUrl);
        }

        // check for error
        if (\$error) {
            \$type    = \x27error\x27;
            \$message = \x27mautic.integration.error.oauthfail\x27;
            \$params  = [\x27%error%\x27 => \$error];
        } else {
            \$type    = \x27notice\x27;
            \$message = \x27mautic.integration.notice.oauthsuccess\x27;
            \$params  = [];
        }

        \$session->set(\x27mautic.integration.postauth.message\x27, [\$message, \$params, \$type]);

        \$identifier[\$integration] = null;
        \$socialCache              = [];
        \$userData                 = \$integrationObject->getUserData(\$identifier, \$socialCache);

        \$session->set(\x27mautic.integration.\x27.\$integration.\x27.userdata\x27, \$userData);

        return new RedirectResponse(\$this->generateUrl(\x27mautic_integration_auth_postauth\x27, [\x27integration\x27 => \$integration]));
    }

    public function authStatusAction(Request \$request, \$integration): \\Symfony\\Component\\HttpFoundation\\Response
    {
        \$postAuthTemplate = \x27@MauticPlugin/Auth/postauth.html.twig\x27;

        \$session     = \$request->getSession();
        \$postMessage = \$session->get(\x27mautic.integration.postauth.message\x27);
        \$userData    = [];

        if (isset(\$integration)) {
            \$userData = \$session->get(\x27mautic.integration.\x27.\$integration.\x27.userdata\x27);
        }

        \$message = \$type = \x27\x27;
        \$alert   = \x27success\x27;
        if (!empty(\$postMessage)) {
            \$message = \$this->translator->trans(\$postMessage[0], \$postMessage[1], \x27flashes\x27);
            \$session->remove(\x27mautic.integration.postauth.message\x27);
            \$type = \$postMessage[2];
            if (\x27error\x27 == \$type) {
                \$alert = \x27danger\x27;
            }
        }

        return \$this->render(\$postAuthTemplate, [\x27message\x27 => \$message, \x27alert\x27 => \$alert, \x27data\x27 => \$userData]);
    }

    public function authUserAction(IntegrationHelper \$integrationHelper, \$integration): RedirectResponse
    {
        \$integrationObject = \$integrationHelper->getIntegrationObject(\$integration);

        \$settings[\x27method\x27]      = \x27GET\x27;
        \$settings[\x27integration\x27] = \$integrationObject->getName();

        /** @var \\Mautic\\PluginBundle\\Integration\\AbstractIntegration \$integrationObject */
        \$event = \$this->dispatcher->dispatch(
            new PluginIntegrationAuthRedirectEvent(
                \$integrationObject,
                \$integrationObject->getAuthLoginUrl()
            ),
            PluginEvents::PLUGIN_ON_INTEGRATION_AUTH_REDIRECT
        );
        \$oauthUrl = \$event->getAuthUrl();

        return new RedirectResponse(\$oauthUrl);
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
        return "@bundles/PluginBundle/Controller/AuthController.php";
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
        return new Source("", "@bundles/PluginBundle/Controller/AuthController.php", "/var/www/html/mautic/app/bundles/PluginBundle/Controller/AuthController.php");
    }
}
