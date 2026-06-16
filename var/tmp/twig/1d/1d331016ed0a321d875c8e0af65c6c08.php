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

/* @bundles/CoreBundle/Helper/CacheStorageHelper.php */
class __TwigTemplate_fc3e6160b8a3923b24c1d56abafd2619 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Doctrine\\DBAL\\Connection;
use Symfony\\Component\\Cache\\Adapter\\DoctrineDbalAdapter;
use Symfony\\Component\\Cache\\Adapter\\FilesystemAdapter;

/**
 * @deprecated This helper is deprecated in favor of CacheBundle
 */
class CacheStorageHelper
{
    public const ADAPTOR_DATABASE = \x27db\x27;

    public const ADAPTOR_FILESYSTEM = \x27fs\x27;

    /**
     * @var array
     */
    protected \$cache = [];

    /**
     * @var DoctrineDbalAdapter|FilesystemAdapter
     */
    protected \$cacheAdaptor;

    protected string \$cacheDir;

    /**
     * Semi BC support for pre 2.6.0.
     *
     * @deprecated 2.6.0 to be removed in 3.0
     *
     * @var array
     */
    protected \$expirations = [];

    /**
     * @param mixed  \$cacheDir
     * @param mixed  \$namespace
     * @param int    \$defaultExpiration
     * @param string \$adaptor
     */
    public function __construct(
        protected \$adaptor,
        protected \$namespace = null,
        protected ?Connection \$connection = null,
        \$cacheDir = null,
        protected \$defaultExpiration = 0,
    ) {
        \$this->cacheDir          = \$cacheDir.\x27/data\x27;

        // @deprecated BC support for pre 2.6.0 to be removed in 3.0
        if (!in_array(\$adaptor, [self::ADAPTOR_DATABASE, self::ADAPTOR_FILESYSTEM])) {
            if (file_exists(\$adaptor)) {
                \$this->cacheDir = \$adaptor.\x27/data\x27;
            } else {
                throw new \\InvalidArgumentException(\x27cache directory either not set or does not exist; use the container\\\x27s mautic.helper.cache_storage service.\x27);
            }

            \$this->adaptor = self::ADAPTOR_FILESYSTEM;
        }

        \$this->setCacheAdaptor();
    }

    public function getAdaptorClassName(): string
    {
        return \$this->cacheAdaptor::class;
    }

    /**
     * @return bool
     *
     * @throws \\Psr\\Cache\\InvalidArgumentException
     */
    public function set(\$name, \$data, \$expiration = null)
    {
        \$cacheItem = \$this->cacheAdaptor->getItem(\$name);

        if (null !== \$expiration) {
            \$cacheItem->expiresAfter((int) \$expiration);
        } elseif (\$data === \$cacheItem->get()) {
            // Exact same data so don\x27t update the cache unless expiration is set

            return false;
        }

        \$cacheItem->set(\$data);

        return \$this->cacheAdaptor->save(\$cacheItem);
    }

    /**
     * @param int \$maxAge @deprecated 2.6.0 to be removed in 3.0; set expiration when using set()
     *
     * @return bool|mixed
     *
     * @throws \\Psr\\Cache\\InvalidArgumentException
     */
    public function get(\$name, \$maxAge = null)
    {
        if (0 === \$maxAge) {
            return false;
        } elseif (null !== \$maxAge) {
        }

        \$cacheItem = \$this->cacheAdaptor->getItem(\$name);
        if (\$cacheItem->isHit()) {
            return \$cacheItem->get();
        }

        return false;
    }

    public function delete(\$name): void
    {
        \$this->cacheAdaptor->deleteItem(\$name);
    }

    /**
     * @return bool
     */
    public function has(\$name)
    {
        return \$this->cacheAdaptor->hasItem(\$name);
    }

    /**
     * Wipes out the cache directory.
     */
    public function clear(): void
    {
        \$this->cacheAdaptor->clear();
    }

    /**
     * @return CacheStorageHelper
     */
    public function getCache(\$namespace = null, \$defaultExpiration = 0)
    {
        if (!\$namespace) {
            return \$this;
        }

        if (null === \$defaultExpiration) {
            \$defaultExpiration = \$this->defaultExpiration;
        }

        if (!isset(\$this->cache[\$namespace])) {
            \$this->cache[\$namespace] = new self(\$this->adaptor, \$namespace, \$this->connection, \$this->cacheDir, (int) \$defaultExpiration);
        }

        return \$this->cache[\$namespace];
    }

    /**
     * Creates adapter.
     */
    protected function setCacheAdaptor()
    {
        switch (\$this->adaptor) {
            case self::ADAPTOR_DATABASE:
                \$namespace          = (\$this->namespace) ? InputHelper::alphanum(\$this->namespace, false, \x27-\x27, [\x27-\x27, \x27+\x27, \x27.\x27]) : \x27\x27;

                \$this->cacheAdaptor = new DoctrineDbalAdapter(
                    \$this->connection, \$namespace, \$this->defaultExpiration, [\x27db_table\x27 => MAUTIC_TABLE_PREFIX.\x27cache_items\x27]
                );
                break;
            case self::ADAPTOR_FILESYSTEM:
                \$namespace          = (\$this->namespace) ? InputHelper::alphanum(\$this->namespace, false, \x27_\x27, [\x27_\x27, \x27-\x27, \x27+\x27, \x27.\x27]) : \x27\x27;
                \$this->cacheAdaptor = new FilesystemAdapter(\$namespace, \$this->defaultExpiration, \$this->cacheDir);
                break;

            default:
                throw new \\InvalidArgumentException(\x27Cache adaptor not supported.\x27);
        }
    }

    /**
     * Kept since it was public prior to deprecation.
     *
     * @deprecated 2.6.0 to be removed in 3.0
     */
    public function touchDir(): void
    {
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
        return "@bundles/CoreBundle/Helper/CacheStorageHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/CacheStorageHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/CacheStorageHelper.php");
    }
}
