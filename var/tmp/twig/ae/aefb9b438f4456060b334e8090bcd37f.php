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

/* @bundles/SmsBundle/DependencyInjection/Compiler/SmsTransportPass.php */
class __TwigTemplate_2a887940e448cca8addd1d078f32412d extends Template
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

namespace Mautic\\SmsBundle\\DependencyInjection\\Compiler;

use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Reference;

class SmsTransportPass implements CompilerPassInterface
{
    private ?ContainerBuilder \$container = null;

    public function process(ContainerBuilder \$container): void
    {
        \$this->container = \$container;

        \$this->registerTransports();
        \$this->registerCallbacks();
    }

    private function registerTransports(): void
    {
        if (!\$this->container->has(\x27mautic.sms.transport_chain\x27)) {
            return;
        }

        \$definition     = \$this->container->getDefinition(\x27mautic.sms.transport_chain\x27);
        \$taggedServices = \$this->container->findTaggedServiceIds(\x27mautic.sms_transport\x27);
        foreach (\$taggedServices as \$id => \$tags) {
            \$definition->addMethodCall(\x27addTransport\x27, [
                \$id,
                new Reference(\$id),
                !empty(\$tags[0][\x27alias\x27]) ? \$tags[0][\x27alias\x27] : \$id,
                !empty(\$tags[0][\x27integrationAlias\x27]) ? \$tags[0][\x27integrationAlias\x27] : \$id,
            ]);
        }
    }

    private function registerCallbacks(): void
    {
        if (!\$this->container->has(\x27mautic.sms.callback_handler_container\x27)) {
            return;
        }

        \$definition     = \$this->container->getDefinition(\x27mautic.sms.callback_handler_container\x27);
        \$taggedServices = \$this->container->findTaggedServiceIds(\x27mautic.sms_callback_handler\x27);
        foreach (\$taggedServices as \$id => \$tags) {
            \$definition->addMethodCall(\x27registerHandler\x27, [
                new Reference(\$id),
            ]);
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
        return "@bundles/SmsBundle/DependencyInjection/Compiler/SmsTransportPass.php";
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
        return new Source("", "@bundles/SmsBundle/DependencyInjection/Compiler/SmsTransportPass.php", "/var/www/html/mautic/app/bundles/SmsBundle/DependencyInjection/Compiler/SmsTransportPass.php");
    }
}
