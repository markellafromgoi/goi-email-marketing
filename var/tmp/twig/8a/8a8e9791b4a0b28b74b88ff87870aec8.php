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

/* @bundles/CoreBundle/DependencyInjection/Compiler/TestPass.php */
class __TwigTemplate_f7163688fff6c5212f36d70a516e7ad3 extends Template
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

namespace Mautic\\CoreBundle\\DependencyInjection\\Compiler;

use Mautic\\CoreBundle\\Test\\PhpUnitConfigCommand;
use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Reference;

final class TestPass implements CompilerPassInterface
{
    public function process(ContainerBuilder \$container): void
    {
        // Stub Guzzle HTTP client to prevent accidental request to third parties
        \$definition = \$container->getDefinition(\x27mautic.http.client\x27);
        \$definition->setPublic(true)
            ->setFactory([\\Mautic\\CoreBundle\\Test\\Guzzle\\ClientFactory::class, \x27stub\x27])
            ->addArgument(new Reference(\\GuzzleHttp\\Handler\\MockHandler::class));

        \$container->removeAlias(\\Symfony\\Contracts\\HttpClient\\HttpClientInterface::class);
        \$container->register(\\Symfony\\Component\\HttpClient\\MockHttpClient::class, \\Symfony\\Component\\HttpClient\\MockHttpClient::class)->setAutowired(true)->setPublic(true);
        \$container->setAlias(\\Symfony\\Contracts\\HttpClient\\HttpClientInterface::class, \\Symfony\\Component\\HttpClient\\MockHttpClient::class);
        \$container->register(PhpUnitConfigCommand::class, PhpUnitConfigCommand::class)->addTag(\x27console.command\x27);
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
        return "@bundles/CoreBundle/DependencyInjection/Compiler/TestPass.php";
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
        return new Source("", "@bundles/CoreBundle/DependencyInjection/Compiler/TestPass.php", "/var/www/html/mautic/app/bundles/CoreBundle/DependencyInjection/Compiler/TestPass.php");
    }
}
