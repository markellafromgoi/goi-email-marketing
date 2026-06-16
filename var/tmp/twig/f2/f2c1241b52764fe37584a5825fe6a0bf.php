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

/* @bundles/IntegrationsBundle/Integration/BasicIntegration.php */
class __TwigTemplate_3a95c7a30fe6e20fce898b68570737e0 extends Template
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

namespace Mautic\\IntegrationsBundle\\Integration;

use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\IntegrationInterface;
use Mautic\\PluginBundle\\Entity\\Integration;

abstract class BasicIntegration implements IntegrationInterface
{
    use ConfigurationTrait;

    public function getDisplayName(): string
    {
        return \$this->getName();
    }

    public function setIntegrationSettings(Integration \$integration): void
    {
        \$this->setIntegrationConfiguration(\$integration);
    }

    public function getIntegrationSettings(): ?Integration
    {
        return \$this->hasIntegrationConfiguration() ? \$this->getIntegrationConfiguration() : null;
    }

    /**
     * @return string[]
     */
    public function getSupportedFeatures(): array
    {
        return [];
    }

    public function getPriority(): int
    {
        return 1;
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
        return "@bundles/IntegrationsBundle/Integration/BasicIntegration.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Integration/BasicIntegration.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Integration/BasicIntegration.php");
    }
}
