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

/* @bundles/CoreBundle/DependencyInjection/Builder/BundleMetadata.php */
class __TwigTemplate_7a04ee26a640e4d79bf1e068916178dd extends Template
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

namespace Mautic\\CoreBundle\\DependencyInjection\\Builder;

class BundleMetadata
{
    /**
     * @var string
     */
    private \$directory;

    /**
     * @var string
     */
    private \$namespace;

    /**
     * @var string
     */
    private \$baseName;

    /**
     * @var string
     */
    private \$bundleName;

    /**
     * @var array<string, mixed>
     */
    private array \$metadata = [
        \x27config\x27            => [],
        \x27permissionClasses\x27 => [],
    ];

    /**
     * @param array<string, mixed> \$metadata
     */
    public function __construct(array \$metadata)
    {
        \$this->metadata = \$metadata;

        if (!isset(\$this->metadata[\x27permissionClasses\x27])) {
            \$this->metadata[\x27permissionClasses\x27] = [];
        }

        if (!isset(\$this->metadata[\x27config\x27])) {
            \$this->metadata[\x27config\x27] = [];
        }

        \$this->directory  = \$metadata[\x27directory\x27];
        \$this->namespace  = \$metadata[\x27namespace\x27];
        \$this->baseName   = \$metadata[\x27bundle\x27];
        \$this->bundleName = \$metadata[\x27symfonyBundleName\x27];
    }

    public function getDirectory(): string
    {
        return \$this->directory;
    }

    public function getNamespace(): string
    {
        return \$this->namespace;
    }

    public function getBaseName(): string
    {
        return \$this->baseName;
    }

    public function getBundleName(): string
    {
        return \$this->bundleName;
    }

    public function setConfig(array \$config): void
    {
        \$this->metadata[\x27config\x27] = \$config;
    }

    public function addPermissionClass(string \$class): void
    {
        \$this->metadata[\x27permissionClasses\x27][\$class] = \$class;
    }

    public function toArray(): array
    {
        return \$this->metadata;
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
        return "@bundles/CoreBundle/DependencyInjection/Builder/BundleMetadata.php";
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
        return new Source("", "@bundles/CoreBundle/DependencyInjection/Builder/BundleMetadata.php", "/var/www/html/mautic/app/bundles/CoreBundle/DependencyInjection/Builder/BundleMetadata.php");
    }
}
