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

/* @bundles/UserBundle/Security/Authenticator/Oauth2Authenticator.php */
class __TwigTemplate_2c4c8322614581d6e8ff157f222b0630 extends Template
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

namespace Mautic\\UserBundle\\Security\\Authenticator;

use OAuth2\\OAuth2ServerException;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Exception\\AuthenticationException;

class Oauth2Authenticator extends \\FOS\\OAuthServerBundle\\Security\\Authenticator\\Oauth2Authenticator
{
    public function supports(Request \$request): ?bool
    {
        // needed until the oAuth2 library will not be updated to 4.0.5
        return null !== \$this->serverService->getBearerToken(\$request);
    }

    /**
     * A BC compatible response.
     */
    public function onAuthenticationFailure(Request \$request, AuthenticationException \$exception): ?Response
    {
        \$previous = \$exception->getPrevious();
        if (\$previous instanceof OAuth2ServerException) {
            return \$previous->getHttpResponse();
        }

        return parent::onAuthenticationFailure(\$request, \$exception);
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
        return "@bundles/UserBundle/Security/Authenticator/Oauth2Authenticator.php";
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
        return new Source("", "@bundles/UserBundle/Security/Authenticator/Oauth2Authenticator.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Authenticator/Oauth2Authenticator.php");
    }
}
