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

/* @bundles/UserBundle/MauticUserBundle.php */
class __TwigTemplate_15514ee76d893d8474d23813eacfc444 extends Template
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

namespace Mautic\\UserBundle;

use Mautic\\UserBundle\\DependencyInjection\\Compiler\\FormLoginAuthenticatorOptionsPass;
use Mautic\\UserBundle\\DependencyInjection\\Compiler\\OAuthReplacePass;
use Mautic\\UserBundle\\DependencyInjection\\Compiler\\SsoAuthenticatorPass;
use Mautic\\UserBundle\\DependencyInjection\\Firewall\\Factory\\MauticSsoFactory;
use Mautic\\UserBundle\\DependencyInjection\\Firewall\\Factory\\PluginFactory;
use Symfony\\Bundle\\SecurityBundle\\DependencyInjection\\SecurityExtension;
use Symfony\\Component\\DependencyInjection\\Compiler\\PassConfig;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\HttpKernel\\Bundle\\Bundle;

class MauticUserBundle extends Bundle
{
    public function build(ContainerBuilder \$container): void
    {
        parent::build(\$container);

        \$extension = \$container->getExtension(\x27security\x27);
        \\assert(\$extension instanceof SecurityExtension);
        \$extension->addAuthenticatorFactory(new PluginFactory());
        \$extension->addAuthenticatorFactory(new MauticSsoFactory());

        \$container->addCompilerPass(new OAuthReplacePass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 0);
        \$container->addCompilerPass(new SsoAuthenticatorPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 0);
        \$container->addCompilerPass(new FormLoginAuthenticatorOptionsPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 0);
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
        return "@bundles/UserBundle/MauticUserBundle.php";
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
        return new Source("", "@bundles/UserBundle/MauticUserBundle.php", "/var/www/html/mautic/app/bundles/UserBundle/MauticUserBundle.php");
    }
}
