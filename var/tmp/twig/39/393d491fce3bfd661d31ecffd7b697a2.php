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

/* @bundles/UserBundle/Security/Authentication/AuthenticationHandler.php */
class __TwigTemplate_d106bad1398bff5e1346594a466d9eab extends Template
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

namespace Mautic\\UserBundle\\Security\\Authentication;

use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AuthenticationException;
use Symfony\\Component\\Security\\Http\\Authentication\\AuthenticationFailureHandlerInterface;
use Symfony\\Component\\Security\\Http\\Authentication\\AuthenticationSuccessHandlerInterface;
use Symfony\\Component\\Security\\Http\\SecurityRequestAttributes;

class AuthenticationHandler implements AuthenticationSuccessHandlerInterface, AuthenticationFailureHandlerInterface
{
    public function __construct(
        private RouterInterface \$router,
    ) {
    }

    public function onAuthenticationSuccess(Request \$request, TokenInterface \$token): ?Response
    {
        // Remove post_logout if set
        \$request->getSession()->remove(\x27post_logout\x27);

        \$format = \$request->request->get(\x27format\x27);

        if (\x27json\x27 == \$format) {
            \$array    = [\x27success\x27 => true];
            \$response = new Response(json_encode(\$array));
            \$response->headers->set(\x27Content-Type\x27, \x27application/json\x27);

            return \$response;
        }
        \$redirectUrl = \$request->getSession()->get(\x27_security.main.target_path\x27, \$this->router->generate(\x27mautic_dashboard_index\x27));

        return new RedirectResponse(\$redirectUrl);
    }

    public function onAuthenticationFailure(Request \$request, AuthenticationException \$exception): Response
    {
        // Remove post_logout if set
        \$request->getSession()->remove(\x27post_logout\x27);

        \$format = \$request->request->get(\x27format\x27);

        if (\x27json\x27 == \$format) {
            \$array    = [\x27success\x27 => false, \x27message\x27 => \$exception->getMessage()];
            \$response = new Response(json_encode(\$array));
            \$response->headers->set(\x27Content-Type\x27, \x27application/json\x27);

            return \$response;
        }
        \$request->getSession()->set(SecurityRequestAttributes::AUTHENTICATION_ERROR, \$exception);

        return new RedirectResponse(\$this->router->generate(\x27login\x27));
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
        return "@bundles/UserBundle/Security/Authentication/AuthenticationHandler.php";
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
        return new Source("", "@bundles/UserBundle/Security/Authentication/AuthenticationHandler.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Authentication/AuthenticationHandler.php");
    }
}
