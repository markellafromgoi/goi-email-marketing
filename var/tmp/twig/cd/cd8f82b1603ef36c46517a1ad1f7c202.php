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

/* @bundles/UserBundle/Security/Authenticator/Passport/Badge/PluginBadge.php */
class __TwigTemplate_b5673a0a2d30fe1de6cfef49d8b4b496 extends Template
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

namespace Mautic\\UserBundle\\Security\\Authenticator\\Passport\\Badge;

use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\BadgeInterface;

class PluginBadge implements BadgeInterface
{
    public function __construct(private ?TokenInterface \$preAuthenticatedToken, private ?Response \$pluginResponse, private ?string \$authenticatingService)
    {
    }

    public function getPreAuthenticatedToken(): ?TokenInterface
    {
        return \$this->preAuthenticatedToken;
    }

    public function getPluginResponse(): ?Response
    {
        return \$this->pluginResponse;
    }

    public function getAuthenticatingService(): ?string
    {
        return \$this->authenticatingService;
    }

    public function isResolved(): bool
    {
        return null !== \$this->preAuthenticatedToken || null !== \$this->pluginResponse;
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
        return "@bundles/UserBundle/Security/Authenticator/Passport/Badge/PluginBadge.php";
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
        return new Source("", "@bundles/UserBundle/Security/Authenticator/Passport/Badge/PluginBadge.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Authenticator/Passport/Badge/PluginBadge.php");
    }
}
