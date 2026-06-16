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

/* @bundles/CoreBundle/DependencyInjection/Compiler/SystemThemeTemplatePathPass.php */
class __TwigTemplate_daaa9244a5590b4e2ff5a6e4ff2d8218 extends Template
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

use Symfony\\Component\\Config\\Resource\\FileExistenceResource;
use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;

class SystemThemeTemplatePathPass implements CompilerPassInterface
{
    /**
     * Processes the container to update Twig template paths.
     *
     * This method updates the Twig template paths to pick up templates from the \"<application_dir>/themes/system\" directory.
     * It retrieves the definition of the Twig filesystem loader service and modifies it to include the system theme directory.
     * Additionally, it iterates through bundle template paths and adds them to the Twig filesystem loader.
     */
    public function process(ContainerBuilder \$container): void
    {
        if (\$container->hasDefinition(\x27twig.loader.native_filesystem\x27)) {
            // Retrieve the definition of the Twig filesystem loader service.
            \$twigFilesystemLoaderDefinition = \$container->getDefinition(\x27twig.loader.native_filesystem\x27);

            // Get the application directory from parameters
            \$applicationDir = \$container->getParameter(\x27mautic.application_dir\x27);

            // Define the system theme directory
            \$systemThemeDir = \$applicationDir.DIRECTORY_SEPARATOR.\x27themes/system\x27;

            // If the system theme directory exists, we are registering paths.
            if (file_exists(\$systemThemeDir)) {
                // Remove paths registered in TwigExtension for re-registration.
                \$twigFilesystemLoaderDefinition->removeMethodCall(\x27addPath\x27);

                // Re-register user-configured paths.
                \$paths = \$container->getDefinition(\x27twig.template_iterator\x27)->getArgument(1);
                foreach (\$paths as \$path => \$namespace) {
                    if (!\$namespace) {
                        \$twigFilesystemLoaderDefinition->addMethodCall(\x27addPath\x27, [\$path]);
                    } else {
                        \$twigFilesystemLoaderDefinition->addMethodCall(\x27addPath\x27, [\$path, \$namespace]);
                    }
                }

                // Re-register twig default_path.
                \$defaultTwigPath = \$container->getParameterBag()->get(\x27twig.default_path\x27);
                if (file_exists(\$defaultTwigPath)) {
                    \$twigFilesystemLoaderDefinition->addMethodCall(\x27addPath\x27, [\$defaultTwigPath]);
                }
                \$container->addResource(new FileExistenceResource(\$defaultTwigPath));

                // Re-register bundle paths adding `themes/system` path.
                foreach (\$this->getBundleTemplatePaths(\$container) as \$name => \$paths) {
                    \$namespace = \$this->normalizeBundleName(\$name);

                    foreach (\$paths as \$path) {
                        \$twigFilesystemLoaderDefinition->addMethodCall(\x27addPath\x27, [\$path, \$namespace]);
                    }

                    if (\$paths) {
                        // the last path must be the bundle views directory
                        \$twigFilesystemLoaderDefinition->addMethodCall(\x27addPath\x27, [\$path, \x27!\x27.\$namespace]);
                    }
                }
            }
        }
    }

    /**
     * Get the bundle template paths for registration.
     *
     * @return array<string, array<int, string>>
     */
    private function getBundleTemplatePaths(ContainerBuilder \$container): array
    {
        \$bundleHierarchy = [];
        \$applicationDir  = \$container->getParameterBag()->get(\x27mautic.application_dir\x27);
        \$systemThemeDir  = \$applicationDir.DIRECTORY_SEPARATOR.\x27themes/system\x27;
        foreach (\$container->getParameter(\x27kernel.bundles_metadata\x27) as \$name => \$bundle) {
            // Default override bundle path.
            \$defaultOverrideBundlePath = \$container->getParameterBag()->get(\x27twig.default_path\x27).\x27/bundles/\x27.\$name;

            if (file_exists(\$defaultOverrideBundlePath)) {
                \$bundleHierarchy[\$name][] = \$defaultOverrideBundlePath;
            }
            \$container->addResource(new FileExistenceResource(\$defaultOverrideBundlePath));

            // The `themes/system` override a path for bundle.
            \$bundleName              = pathinfo(\$bundle[\x27path\x27])[\x27filename\x27];
            \$themeOverrideBundlePath = \$systemThemeDir.DIRECTORY_SEPARATOR.\$bundleName;
            if (file_exists(\$dir = \$themeOverrideBundlePath.\x27/Resources/views\x27)) {
                \$bundleHierarchy[\$name][] = \$dir;
                \$container->addResource(new FileExistenceResource(\$dir));
            }

            if (file_exists(\$dir = \$bundle[\x27path\x27].\x27/Resources/views\x27) || file_exists(\$dir = \$bundle[\x27path\x27].\x27/templates\x27)) {
                \$bundleHierarchy[\$name][] = \$dir;
            }
            \$container->addResource(new FileExistenceResource(\$dir));
        }

        return \$bundleHierarchy;
    }

    private function normalizeBundleName(string \$name): string
    {
        if (str_ends_with(\$name, \x27Bundle\x27)) {
            \$name = substr(\$name, 0, -6);
        }

        return \$name;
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
        return "@bundles/CoreBundle/DependencyInjection/Compiler/SystemThemeTemplatePathPass.php";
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
        return new Source("", "@bundles/CoreBundle/DependencyInjection/Compiler/SystemThemeTemplatePathPass.php", "/var/www/html/mautic/app/bundles/CoreBundle/DependencyInjection/Compiler/SystemThemeTemplatePathPass.php");
    }
}
