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

/* @bundles/CoreBundle/DependencyInjection/MauticCoreExtension.php */
class __TwigTemplate_c87020da9fb81aa71560f4b656e79e72 extends Template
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

namespace Mautic\\CoreBundle\\DependencyInjection;

use Symfony\\Component\\Config\\FileLocator;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Loader\\PhpFileLoader;
use Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension;

class MauticCoreExtension extends Extension
{
    public const DEFAULT_EXCLUDES = [
        \x27Config\x27,
        \x27Crate\x27,
        \x27DataObject\x27,
        \x27DependencyInjection\x27,
        \x27DTO\x27,
        \x27Entity\x27,
        \x27Event\x27,
        \x27Exception\x27,
        \x27Migration\x27,
        \x27Migrations\x27,
        \x27Security\x27,
        \x27Test\x27,
        \x27Tests\x27,
        \x27Views\x27,
    ];

    /**
     * @param mixed[] \$configs
     */
    public function load(array \$configs, ContainerBuilder \$container): void
    {
        // For the project:
        \$loader = new PhpFileLoader(\$container, new FileLocator(__DIR__.\x27/../../../config\x27));
        \$loader->load(\x27services.php\x27);

        // For the CoreBundle
        \$loader = new PhpFileLoader(\$container, new FileLocator(__DIR__.\x27/../Config\x27));
        \$loader->load(\x27services.php\x27);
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
        return "@bundles/CoreBundle/DependencyInjection/MauticCoreExtension.php";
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
        return new Source("", "@bundles/CoreBundle/DependencyInjection/MauticCoreExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/DependencyInjection/MauticCoreExtension.php");
    }
}
