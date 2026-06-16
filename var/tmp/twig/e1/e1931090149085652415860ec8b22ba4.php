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

/* @bundles/UserBundle/DependencyInjection/Compiler/FormLoginAuthenticatorOptionsPass.php */
class __TwigTemplate_1454d37676207ebf0e15870a3bcef296 extends Template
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

use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;

class FormLoginAuthenticatorOptionsPass implements CompilerPassInterface
{
    public function process(ContainerBuilder \$container): void
    {
        if (!\$container->has(\x27mautic.security.authenticator.form_login.decorator\x27)) {
            return;
        }

        \$decoratedServiceId = \x27mautic.security.authenticator.form_login.decorator.inner\x27;
        if (!\$container->has(\$decoratedServiceId)) {
            return;
        }

        \$decoratedService = \$container->getDefinition(\$decoratedServiceId);
        // Grab the options from the original definition
        \$options          = \$decoratedService->getArgument(4);

        \$decorator = \$container->getDefinition(\x27mautic.security.authenticator.form_login.decorator\x27);
        // Set the options for our decorated service
        \$decorator->replaceArgument(3, \$options);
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
        return "@bundles/UserBundle/DependencyInjection/Compiler/FormLoginAuthenticatorOptionsPass.php";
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
        return new Source("", "@bundles/UserBundle/DependencyInjection/Compiler/FormLoginAuthenticatorOptionsPass.php", "/var/www/html/mautic/app/bundles/UserBundle/DependencyInjection/Compiler/FormLoginAuthenticatorOptionsPass.php");
    }
}
