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

/* @bundles/IntegrationsBundle/Config/services.php */
class __TwigTemplate_30c1797547eebda1d502d53f783d7eb4 extends Template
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
use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
        \x27Helper/FieldFilterHelper.php\x27,
        \x27Helper/FieldMergerHelper.php\x27,
        \x27Auth/Support/Oauth2/Token\x27,
        \x27Sync/DAO\x27,
        \x27Sync/Exception\x27,
        \x27Sync/SyncDataExchange/Internal/Executioner/Exception\x27,
        \x27Sync/SyncProcess/SyncProcess.php\x27,
        \x27Integration/IntegrationObject.php\x27,
    ];

    \$services->load(\x27Mautic\\\\IntegrationsBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\IntegrationsBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);

    \$services->alias(\x27mautic.integrations.repository.field_change\x27, Mautic\\IntegrationsBundle\\Entity\\FieldChangeRepository::class);
    \$services->alias(\x27mautic.integrations.repository.object_mapping\x27, Mautic\\IntegrationsBundle\\Entity\\ObjectMappingRepository::class);
    \$services->alias(\x27mautic.plugin.integrations.repository.integration\x27, Mautic\\PluginBundle\\Entity\\IntegrationRepository::class);
    \$services->alias(\x27mautic.integrations.helper.contact_object\x27, Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectHelper\\ContactObjectHelper::class);
    \$services->alias(\x27mautic.integrations.helper.company_object\x27, Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectHelper\\CompanyObjectHelper::class);
    \$services->alias(\x27mautic.integrations.sync.data_exchange.mautic.field_helper\x27, Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Helper\\FieldHelper::class);
    \$services->alias(\x27mautic.integrations.helper.sync_mapping\x27, Mautic\\IntegrationsBundle\\Sync\\Helper\\MappingHelper::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/IntegrationsBundle/Config/services.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Config/services.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Config/services.php");
    }
}
