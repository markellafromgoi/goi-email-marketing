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

/* @bundles/UserBundle/DependencyInjection/Firewall/Factory/PluginFactory.php */
class __TwigTemplate_17d7c6e872fbf35493851e0829e555b6 extends Template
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

namespace Mautic\\UserBundle\\DependencyInjection\\Firewall\\Factory;

use Symfony\\Bundle\\SecurityBundle\\DependencyInjection\\Security\\Factory\\AuthenticatorFactoryInterface;
use Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition;
use Symfony\\Component\\DependencyInjection\\ChildDefinition;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Reference;

class PluginFactory implements AuthenticatorFactoryInterface
{
    public const PRIORITY = -30;

    public function createAuthenticator(ContainerBuilder \$container, string \$firewallName, array \$config, string \$userProviderId): string
    {
        \$authenticatorId = \x27security.authentication.provider.mautic.\x27.\$firewallName;

        \$authenticator = \$container
            ->setDefinition(\$authenticatorId, new ChildDefinition(\x27security.authenticator.mautic_api\x27))
            ->replaceArgument(\x27\$firewallName\x27, \$firewallName)
            ->replaceArgument(\x27\$userProvider\x27, new Reference(\$userProviderId));

        \$container->setDefinition(\$authenticatorId, \$authenticator);

        return \$authenticatorId;
    }

    public function getPriority(): int
    {
        return self::PRIORITY;
    }

    public function getKey(): string
    {
        return \x27mautic_plugin_auth\x27;
    }

    public function addConfiguration(NodeDefinition \$node): void
    {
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
        return "@bundles/UserBundle/DependencyInjection/Firewall/Factory/PluginFactory.php";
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
        return new Source("", "@bundles/UserBundle/DependencyInjection/Firewall/Factory/PluginFactory.php", "/var/www/html/mautic/app/bundles/UserBundle/DependencyInjection/Firewall/Factory/PluginFactory.php");
    }
}
