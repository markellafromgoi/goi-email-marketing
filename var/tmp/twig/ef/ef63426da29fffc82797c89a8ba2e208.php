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

/* @bundles/ApiBundle/Controller/oAuth2/SecurityController.php */
class __TwigTemplate_18b08b1273fb0f5e5b926fe0ded44998 extends Template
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

namespace Mautic\\ApiBundle\\Controller\\oAuth2;

use Mautic\\CoreBundle\\Controller\\CommonController;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Exception;
use Symfony\\Component\\Security\\Http\\SecurityRequestAttributes;

class SecurityController extends CommonController
{
    public function loginAction(Request \$request): Response
    {
        \$session = \$request->getSession();

        // get the login error if there is one
        if (\$request->attributes->has(SecurityRequestAttributes::AUTHENTICATION_ERROR)) {
            \$error = \$request->attributes->get(SecurityRequestAttributes::AUTHENTICATION_ERROR);
        } else {
            \$error = \$session->get(SecurityRequestAttributes::AUTHENTICATION_ERROR);
            \$session->remove(SecurityRequestAttributes::AUTHENTICATION_ERROR);
        }
        if (!empty(\$error)) {
            if (\$error instanceof Exception\\BadCredentialsException) {
                \$msg = \x27mautic.user.auth.error.invalidlogin\x27;
            } else {
                \$msg = \$error->getMessage();
            }
            \$this->addFlashMessage(\$msg, [], \x27error\x27, null, false);
        }

        if (\$session->has(\x27_security.target_path\x27)) {
            if (str_contains(\$session->get(\x27_security.target_path\x27), \$this->generateUrl(\x27fos_oauth_server_authorize\x27))) {
                \$session->set(\x27_fos_oauth_server.ensure_logout\x27, true);
            }
        }

        return \$this->render(
            \x27@MauticApi/Security/login.html.twig\x27,
            [
                \x27last_username\x27 => \$session->get(SecurityRequestAttributes::LAST_USERNAME),
                \x27route\x27         => \x27mautic_oauth2_server_auth_login_check\x27,
            ]
        );
    }

    public function loginCheckAction(): Response
    {
        return new Response(\x27\x27, 400);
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
        return "@bundles/ApiBundle/Controller/oAuth2/SecurityController.php";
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
        return new Source("", "@bundles/ApiBundle/Controller/oAuth2/SecurityController.php", "/var/www/html/mautic/app/bundles/ApiBundle/Controller/oAuth2/SecurityController.php");
    }
}
