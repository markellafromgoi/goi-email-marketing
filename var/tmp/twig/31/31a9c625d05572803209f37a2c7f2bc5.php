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

/* @bundles/IntegrationsBundle/Auth/Support/Oauth2/Token/IntegrationTokenFactory.php */
class __TwigTemplate_035faf7ba91e48ad71e118caaec8b9c4 extends Template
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

namespace Mautic\\IntegrationsBundle\\Auth\\Support\\Oauth2\\Token;

use kamermans\\OAuth2\\Token\\TokenInterface;

class IntegrationTokenFactory implements TokenFactoryInterface
{
    /**
     * @param mixed[]  \$extraKeysToStore Extra keys returned by the service during the token process that needs to be captured
     * @param int|null \$defaultExpiresIn Default time in seconds that tokens are good for if not given in the response
     */
    public function __construct(
        private array \$extraKeysToStore = [],
        private ?int \$defaultExpiresIn = null,
    ) {
    }

    public function __invoke(array \$data, ?TokenInterface \$previousToken = null): IntegrationToken
    {
        \$accessToken  = null;
        \$refreshToken = null;

        // Read \"access_token\" attribute
        if (isset(\$data[\x27access_token\x27])) {
            \$accessToken = \$data[\x27access_token\x27];
        }

        // Read \"refresh_token\" attribute
        if (isset(\$data[\x27refresh_token\x27])) {
            \$refreshToken = \$data[\x27refresh_token\x27];
        } elseif (null !== \$previousToken) {
            // When requesting a new access token with a refresh token, the
            // server may not resend a new refresh token. In that case we
            // should keep the previous refresh token as valid.
            //
            // See http://tools.ietf.org/html/rfc6749#section-6
            \$refreshToken = \$previousToken->getRefreshToken();
        }

        \$expiresAt = \$this->getExpiration(\$data);

        return new IntegrationToken(\$accessToken, \$refreshToken, \$expiresAt, \$this->getExtraData(\$data));
    }

    private function getExtraData(array \$data): array
    {
        \$extraData = [];
        foreach (\$this->extraKeysToStore as \$key) {
            \$extraData[\$key] = \$data[\$key] ?? null;
        }

        return \$extraData;
    }

    /**
     * @param mixed[] \$data
     */
    private function getExpiration(array \$data): ?int
    {
        // Read the \"expires_at\" attribute
        if (isset(\$data[\x27expires_at\x27])) {
            return (int) \$data[\x27expires_at\x27];
        }

        // Read the \"expires_in\" attribute
        if (isset(\$data[\x27expires_in\x27])) {
            return time() + (int) \$data[\x27expires_in\x27];
        }

        // Facebook unfortunately breaks the spec by using \x27expires\x27 instead of \x27expires_in\x27
        if (isset(\$data[\x27expires\x27])) {
            return time() + (int) \$data[\x27expires\x27];
        }

        // Fallback to the default if set
        if (\$this->defaultExpiresIn) {
            return time() + \$this->defaultExpiresIn;
        }

        return null;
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
        return "@bundles/IntegrationsBundle/Auth/Support/Oauth2/Token/IntegrationTokenFactory.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Auth/Support/Oauth2/Token/IntegrationTokenFactory.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Auth/Support/Oauth2/Token/IntegrationTokenFactory.php");
    }
}
