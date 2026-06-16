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

/* @bundles/IntegrationsBundle/DependencyInjection/Compiler/SyncIntegrationsPass.php */
class __TwigTemplate_609a4b001221c329dd95d5a72f7d9b3a extends Template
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

namespace Mautic\\IntegrationsBundle\\DependencyInjection\\Compiler;

use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Reference;

class SyncIntegrationsPass implements CompilerPassInterface
{
    public function process(ContainerBuilder \$container): void
    {
        \$taggedServices         = \$container->findTaggedServiceIds(\x27mautic.sync_integration\x27);
        \$syncIntegrationsHelper = \$container->findDefinition(\x27mautic.integrations.helper.sync_integrations\x27);

        foreach (\$taggedServices as \$id => \$tags) {
            \$syncIntegrationsHelper->addMethodCall(\x27addIntegration\x27, [new Reference(\$id)]);
        }

        \$taggedServices   = \$container->findTaggedServiceIds(\x27mautic.sync.notification_handler\x27);
        \$handlerContainer = \$container->findDefinition(\x27mautic.integrations.sync.notification.handler_container\x27);

        foreach (\$taggedServices as \$id => \$tags) {
            \$handlerContainer->addMethodCall(\x27registerHandler\x27, [new Reference(\$id)]);
        }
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
        return "@bundles/IntegrationsBundle/DependencyInjection/Compiler/SyncIntegrationsPass.php";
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
        return new Source("", "@bundles/IntegrationsBundle/DependencyInjection/Compiler/SyncIntegrationsPass.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/DependencyInjection/Compiler/SyncIntegrationsPass.php");
    }
}
