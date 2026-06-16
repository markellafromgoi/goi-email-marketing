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

/* @bundles/CoreBundle/Config/services.php */
class __TwigTemplate_fc748108b4b2f2e83a533792ff4f5b82 extends Template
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
        \x27Doctrine\x27,
        \x27Model/IteratorExportDataModel.php\x27,
        \x27Form/EventListener/FormExitSubscriber.php\x27,
        \x27Release\x27,
        \x27Helper/Chart\x27,
        \x27Form/DataTransformer\x27,
        \x27Helper/CommandResponse.php\x27,
        \x27Helper/Language/Installer.php\x27,
        \x27Helper/PageHelper.php\x27,
        \x27Helper/Tree/IntNode.php\x27,
        \x27Helper/Update/Github/Release.php\x27,
        \x27Helper/Update/PreUpdateChecks\x27,
        \x27Predis/Replication/StrategyConfig.php\x27,
        \x27Predis/Replication/MasterOnlyStrategy.php\x27,
        \x27ProcessSignal/Exception\x27,
        \x27ProcessSignal/ProcessSignalState.php\x27,
        \x27Session/Storage/Handler/RedisSentinelSessionHandler.php\x27,
        \x27Twig/Helper/ThemeHelper.php\x27,
        \x27Translation/TranslatorLoader.php\x27,
        \x27Helper/Dsn/Dsn.php\x27,
        \x27Cache/ResultCacheOptions.php\x27,
    ];

    \$services->load(\x27Mautic\\\\CoreBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\CoreBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27);

    // Explicitly register our Twig extension with high priority
    \$services->set(Mautic\\CoreBundle\\Twig\\Extension\\OverrideIncludeExtension::class)
        ->autowire()
        ->tag(\x27twig.extension\x27, [\x27priority\x27 => 100]);

    \$services->set(\x27mautic.http.client\x27, GuzzleHttp\\Client::class)->autowire();
    \$services->set(Mautic\\CoreBundle\\Doctrine\\MigrationFactoryDecorator::class)->autowire();

    \$services->alias(GuzzleHttp\\Client::class, \x27mautic.http.client\x27);
    \$services->alias(Psr\\Http\\Client\\ClientInterface::class, \x27mautic.http.client\x27);
    \$services->alias(Symfony\\Component\\DependencyInjection\\ContainerInterface::class, \x27service_container\x27);
    \$services->alias(Symfony\\Component\\HttpKernel\\Controller\\ArgumentResolverInterface::class, \x27argument_resolver\x27);

    \$services->alias(Mautic\\CoreBundle\\Doctrine\\Provider\\VersionProviderInterface::class, Mautic\\CoreBundle\\Doctrine\\Provider\\VersionProvider::class);
    \$services->alias(\x27mautic.model.factory\x27, Mautic\\CoreBundle\\Factory\\ModelFactory::class);
    \$services->alias(\x27twig.helper.assets\x27, Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper::class);
    \$services->alias(\x27transifex.factory\x27, Mautic\\CoreBundle\\Factory\\TransifexFactory::class);
    \$services->alias(\x27mautic.helper.language\x27, Mautic\\CoreBundle\\Helper\\LanguageHelper::class);
    \$services->alias(\x27mautic.helper.email.address\x27, Mautic\\CoreBundle\\Helper\\EmailAddressHelper::class);
    \$services->alias(\x27mautic.helper.assetgeneration\x27, Mautic\\CoreBundle\\Helper\\AssetGenerationHelper::class);

    \$services->get(Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper::class)->tag(\x27twig.helper\x27, [\x27alias\x27 => \x27assets\x27]);

    \$services->get(Mautic\\CoreBundle\\Model\\NotificationModel::class)->call(\x27setDisableUpdates\x27, [\x27%mautic.security.disableUpdates%\x27]);
    \$services->alias(\x27mautic.core.model.auditlog\x27, Mautic\\CoreBundle\\Model\\AuditLogModel::class);
    \$services->alias(\x27mautic.core.model.notification\x27, Mautic\\CoreBundle\\Model\\NotificationModel::class);
    \$services->alias(\x27mautic.core.model.form\x27, Mautic\\CoreBundle\\Model\\FormModel::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Config/services.php";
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
        return new Source("", "@bundles/CoreBundle/Config/services.php", "/var/www/html/mautic/app/bundles/CoreBundle/Config/services.php");
    }
}
