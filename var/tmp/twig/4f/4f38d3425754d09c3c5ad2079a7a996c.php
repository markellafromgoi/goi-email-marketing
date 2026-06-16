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

/* @bundles/UserBundle/DependencyInjection/Firewall/Factory/MauticSsoFactory.php */
class __TwigTemplate_170a2cf0044fa079ab3e55fec59a7d70 extends Template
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

namespace Mautic\\UserBundle\\DependencyInjection\\Firewall\\Factory;

use Symfony\\Bundle\\SecurityBundle\\DependencyInjection\\Security\\Factory\\AbstractFactory;
use Symfony\\Bundle\\SecurityBundle\\DependencyInjection\\Security\\Factory\\AuthenticatorFactoryInterface;
use Symfony\\Component\\DependencyInjection\\ChildDefinition;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Reference;

final class MauticSsoFactory extends AbstractFactory implements AuthenticatorFactoryInterface
{
    /**
     * Before form_login, otherwise the \\Symfony\\Component\\Security\\Http\\Authenticator\\FormLoginAuthenticator::supports
     * of form_login will return true, and the authentication will be finished with an error.
     * SSO Authenticator will be executed only if it has same options as form_login + request
     * will have \x27integration_parameter\x27 in the Request.
     */
    public const PRIORITY = -25;

    public function __construct()
    {
        \$this->addOption(\x27username_parameter\x27, \x27_username\x27);
        \$this->addOption(\x27password_parameter\x27, \x27_password\x27);
        \$this->addOption(\x27integration_parameter\x27, \x27integration\x27);
        \$this->addOption(\x27csrf_parameter\x27, \x27_csrf_token\x27);
        \$this->addOption(\x27csrf_token_id\x27, \x27authenticate\x27);
        \$this->addOption(\x27enable_csrf\x27, true);
        \$this->addOption(\x27post_only\x27, true);
        \$this->addOption(\x27form_only\x27, false);
        \$this->addOption(\x27login_path\x27, \x27/s/login\x27);
        \$this->addOption(\x27check_path\x27, \x27/s/login_check\x27);
    }

    public function createAuthenticator(ContainerBuilder \$container, string \$firewallName, array \$config, string \$userProviderId): string
    {
        \$authenticatorId = \x27security.authenticator.mautic_sso.\x27.\$firewallName;

        // use same auth handlers as in login_form
        \$authenticationSuccessHandlerId = \$this->getSuccessHandlerId(\$firewallName);
        \$formLoginSuccessHandlerId      = str_replace(\x27mautic_sso\x27, \x27form_login\x27, \$authenticationSuccessHandlerId);
        \$authenticationFailureHandlerId = \$this->getFailureHandlerId(\$firewallName);
        \$formLoginFailureHandlerId      = str_replace(\x27mautic_sso\x27, \x27form_login\x27, \$authenticationFailureHandlerId);

        \$authenticator = \$container
            ->setDefinition(\$authenticatorId, new ChildDefinition(\x27security.authenticator.mautic_sso\x27))
            ->replaceArgument(\x27\$options\x27, []) // Options will be replaced in \\Mautic\\UserBundle\\DependencyInjection\\Compiler\\SsoAuthenticatorPass
            ->replaceArgument(\x27\$userProvider\x27, new Reference(\$userProviderId))
            ->replaceArgument(\x27\$successHandler\x27, new Reference(\$formLoginSuccessHandlerId))
            ->replaceArgument(\x27\$failureHandler\x27, new Reference(\$formLoginFailureHandlerId));

        \$container->setDefinition(\$authenticatorId, \$authenticator);

        return \$authenticatorId;
    }

    public function getKey(): string
    {
        return \x27mautic-sso\x27;
    }

    public function getPriority(): int
    {
        return self::PRIORITY;
    }

    public function getPosition(): string
    {
        return \x27form\x27;
    }

    /**
     * @param array<mixed> \$config
     */
    protected function createAuthProvider(ContainerBuilder \$container, string \$id, array \$config, string \$userProviderId): string
    {
        throw new \\Exception(\x27The old authentication system is not supported with mautic-sso.\x27);
    }

    protected function getListenerId(): string
    {
        throw new \\Exception(\x27The old authentication system is not supported with mautic-sso.\x27);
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
        return "@bundles/UserBundle/DependencyInjection/Firewall/Factory/MauticSsoFactory.php";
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
        return new Source("", "@bundles/UserBundle/DependencyInjection/Firewall/Factory/MauticSsoFactory.php", "/var/www/html/mautic/app/bundles/UserBundle/DependencyInjection/Firewall/Factory/MauticSsoFactory.php");
    }
}
