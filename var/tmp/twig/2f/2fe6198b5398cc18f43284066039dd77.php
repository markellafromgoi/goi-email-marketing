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

/* @bundles/CacheBundle/Cache/AbstractCacheProvider.php */
class __TwigTemplate_e44df0e48dd93e77a6999226632d15f2 extends Template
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

namespace Mautic\\CacheBundle\\Cache;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Psr\\Cache\\CacheItemInterface;
use Symfony\\Component\\Cache\\Adapter\\AdapterInterface;
use Symfony\\Component\\Cache\\CacheItem;
use Symfony\\Component\\Cache\\Psr16Cache;
use Symfony\\Component\\DependencyInjection\\ContainerInterface;

/**
 * Class CacheProvider provides a caching mechanism using adapters, it provides both PSR-6 and PSR-16.
 */
abstract class AbstractCacheProvider implements CacheProviderInterface
{
    private ?AdapterInterface \$adapter = null;
    private ?Psr16Cache \$psr16         = null;

    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private ContainerInterface \$container,
    ) {
    }

    abstract public function getCacheAdapter(): AdapterInterface;

    public function getSimpleCache(): Psr16Cache
    {
        if (is_null(\$this->psr16)) {
            \$this->psr16 = new Psr16Cache(\$this->getCacheAdapter());
        }

        return \$this->psr16;
    }

    public function getItem(\$key): CacheItem
    {
        return \$this->getCacheAdapter()->getItem(\$key);
    }

    public function getItems(array \$keys = []): iterable
    {
        return \$this->getCacheAdapter()->getItems(\$keys);
    }

    public function hasItem(\$key): bool
    {
        return \$this->getCacheAdapter()->hasItem(\$key);
    }

    public function clear(string \$prefix = \x27\x27): bool
    {
        return \$this->getCacheAdapter()->clear();
    }

    public function deleteItem(\$key): bool
    {
        return \$this->getCacheAdapter()->deleteItem(\$key);
    }

    public function deleteItems(array \$keys): bool
    {
        return \$this->getCacheAdapter()->deleteItems(\$keys);
    }

    public function save(CacheItemInterface \$item): bool
    {
        return \$this->getCacheAdapter()->save(\$item);
    }

    public function saveDeferred(CacheItemInterface \$item): bool
    {
        return \$this->getCacheAdapter()->saveDeferred(\$item);
    }

    public function commit(): bool
    {
        return \$this->getCacheAdapter()->commit();
    }

    protected function cacheAdapterFactory(string \$parameter): AdapterInterface
    {
        if (null === \$this->adapter) {
            \$service       = \$this->coreParametersHelper->get(\$parameter);
            \$this->adapter = \$this->container->get(\$service);
        }

        return \$this->adapter;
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
        return "@bundles/CacheBundle/Cache/AbstractCacheProvider.php";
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
        return new Source("", "@bundles/CacheBundle/Cache/AbstractCacheProvider.php", "/var/www/html/mautic/app/bundles/CacheBundle/Cache/AbstractCacheProvider.php");
    }
}
