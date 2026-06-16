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

/* @bundles/CacheBundle/Config/services.php */
class __TwigTemplate_54ec341291ac1b3c92ac03b9e68eb3dc extends Template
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

    \$services->load(\x27Mautic\\\\CacheBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, MauticCoreExtension::DEFAULT_EXCLUDES).\x27}\x27);

    \$services->alias(Mautic\\CacheBundle\\Cache\\CacheProviderInterface::class, Mautic\\CacheBundle\\Cache\\CacheProvider::class);
    \$services->alias(\x27mautic.cache.provider\x27, Mautic\\CacheBundle\\Cache\\CacheProvider::class);
    \$services->alias(\x27mautic.cache.provider_tag_aware\x27, Mautic\\CacheBundle\\Cache\\CacheProviderTagAware::class);
    \$services->alias(\x27mautic.cache.adapter.redis\x27, Mautic\\CacheBundle\\Cache\\Adapter\\RedisAdapter::class);
    \$services->alias(\x27mautic.cache.adapter.redis_tag_aware\x27, Mautic\\CacheBundle\\Cache\\Adapter\\RedisTagAwareAdapter::class);

    \$services->get(Mautic\\CacheBundle\\Cache\\Adapter\\RedisAdapter::class)
        ->tag(\x27mautic.cache.adapter\x27);
    \$services->get(Mautic\\CacheBundle\\Cache\\Adapter\\RedisTagAwareAdapter::class)
        ->tag(\x27mautic.cache.adapter\x27);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CacheBundle/Config/services.php";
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
        return new Source("", "@bundles/CacheBundle/Config/services.php", "/var/www/html/mautic/app/bundles/CacheBundle/Config/services.php");
    }
}
