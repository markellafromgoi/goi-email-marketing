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

/* @bundles/PluginBundle/Config/services.php */
class __TwigTemplate_74a1bf7cdc56ac305b6fe9ac9bf3d671 extends Template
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

use Mautic\\CoreBundle\\DependencyInjection\\MauticCoreExtension;
use Mautic\\PluginBundle\\EventListener\\CampaignSubscriber;
use Mautic\\PluginBundle\\EventListener\\FormSubscriber;
use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

use function Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\service;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
        \x27Helper/oAuthHelper.php\x27,
        \x27Integration/IntegrationObject.php\x27,
    ];

    \$services->load(\x27Mautic\\\\PluginBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\PluginBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27);

    \$services->alias(\x27mautic.plugin.model.plugin\x27, Mautic\\PluginBundle\\Model\\PluginModel::class);
    \$services->alias(\x27mautic.plugin.model.integration_entity\x27, Mautic\\PluginBundle\\Model\\IntegrationEntityModel::class);

    \$services->set(FormSubscriber::class)
        ->call(\x27setIntegrationHelper\x27, [service(\x27mautic.helper.integration\x27)]);
    \$services->set(CampaignSubscriber::class)
        ->call(\x27setIntegrationHelper\x27, [service(\x27mautic.helper.integration\x27)]);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PluginBundle/Config/services.php";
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
        return new Source("", "@bundles/PluginBundle/Config/services.php", "/var/www/html/mautic/app/bundles/PluginBundle/Config/services.php");
    }
}
