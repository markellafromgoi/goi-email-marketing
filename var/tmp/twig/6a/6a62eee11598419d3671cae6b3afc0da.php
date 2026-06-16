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

/* @bundles/UserBundle/DependencyInjection/Compiler/OAuthReplacePass.php */
class __TwigTemplate_53b6ce4079995d6e6a24999d70d274b6 extends Template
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

namespace Mautic\\UserBundle\\DependencyInjection\\Compiler;

use Mautic\\UserBundle\\Security\\Authenticator\\Oauth2Authenticator;
use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;

class OAuthReplacePass implements CompilerPassInterface
{
    public function process(ContainerBuilder \$container): void
    {
        if (!\$container->hasDefinition(\x27fos_oauth_server.security.authenticator.manager\x27)) {
            return;
        }

        \$oAuthAuthenticatorDefinition = \$container->getDefinition(\x27fos_oauth_server.security.authenticator.manager\x27);
        \$oAuthAuthenticatorDefinition->setClass(Oauth2Authenticator::class);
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
        return "@bundles/UserBundle/DependencyInjection/Compiler/OAuthReplacePass.php";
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
        return new Source("", "@bundles/UserBundle/DependencyInjection/Compiler/OAuthReplacePass.php", "/var/www/html/mautic/app/bundles/UserBundle/DependencyInjection/Compiler/OAuthReplacePass.php");
    }
}
