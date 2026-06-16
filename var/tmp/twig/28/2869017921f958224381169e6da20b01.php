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

/* @bundles/CoreBundle/DependencyInjection/Compiler/TwigPass.php */
class __TwigTemplate_3b5947c72f3a23010a0960f357c6828a extends Template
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

namespace Mautic\\CoreBundle\\DependencyInjection\\Compiler;

use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Reference;

class TwigPass implements CompilerPassInterface
{
    public function process(ContainerBuilder \$container): void
    {
        if (\$container->hasDefinition(AssetsHelper::class)) {
            \$container->getDefinition(AssetsHelper::class)
                ->addMethodCall(\x27setPathsHelper\x27, [new Reference(\x27mautic.helper.paths\x27)])
                ->addMethodCall(\x27setAssetHelper\x27, [new Reference(\x27mautic.helper.assetgeneration\x27)])
                ->addMethodCall(\x27setBuilderIntegrationsHelper\x27, [new Reference(\x27mautic.integrations.helper.builder_integrations\x27)])
                ->addMethodCall(\x27setInstallService\x27, [new Reference(\x27mautic.install.service\x27)])
                ->addMethodCall(\x27setSiteUrl\x27, [\x27%mautic.site_url%\x27])
                ->addMethodCall(\x27setVersion\x27, [\x27%mautic.secret_key%\x27, MAUTIC_VERSION]);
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
        return "@bundles/CoreBundle/DependencyInjection/Compiler/TwigPass.php";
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
        return new Source("", "@bundles/CoreBundle/DependencyInjection/Compiler/TwigPass.php", "/var/www/html/mautic/app/bundles/CoreBundle/DependencyInjection/Compiler/TwigPass.php");
    }
}
