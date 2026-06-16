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

/* @bundles/CacheBundle/Config/config.php */
class __TwigTemplate_a15a6daaacbd0c4d6879db077b19c2a9 extends Template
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

return [
    \x27routes\x27   => [
        \x27main\x27   => [],
        \x27public\x27 => [],
        \x27api\x27    => [],
    ],
    \x27menu\x27     => [],
    \x27services\x27 => [
        \x27events\x27    => [
            \x27mautic.cache.clear_cache_subscriber\x27 => [
                \x27class\x27     => Mautic\\CacheBundle\\EventListener\\CacheClearSubscriber::class,
                \x27tags\x27      => [\x27kernel.cache_clearer\x27],
                \x27arguments\x27 => [
                    \x27mautic.cache.provider\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
        ],
        \x27other\x27     => [
            \x27mautic.cache.adapter.filesystem\x27 => [
                \x27class\x27     => Mautic\\CacheBundle\\Cache\\Adapter\\FilesystemTagAwareAdapter::class,
                \x27arguments\x27 => [
                    \x27%mautic.cache_prefix%\x27,
                    \x27%mautic.cache_lifetime%\x27,
                    \x27%mautic.tmp_path%\x27,
                ],
                \x27tag\x27       => \x27mautic.cache.adapter\x27,
            ],
            \x27mautic.cache.adapter.memcached\x27  => [
                \x27class\x27     => Mautic\\CacheBundle\\Cache\\Adapter\\MemcachedTagAwareAdapter::class,
                \x27arguments\x27 => [
                    \x27%mautic.cache_adapter_memcached%\x27,
                    \x27%mautic.cache_prefix%\x27,
                    \x27%mautic.cache_lifetime%\x27,
                ],
                \x27tag\x27       => \x27mautic.cache.adapter\x27,
            ],
        ],
        \x27models\x27    => [],
        \x27validator\x27 => [],
    ],

    \x27parameters\x27 => [
        \x27cache_adapter\x27           => \x27mautic.cache.adapter.filesystem\x27,
        \x27cache_adapter_tag_aware\x27 => \x27mautic.cache.adapter.filesystem\x27,
        \x27cache_prefix\x27            => \x27\x27,
        \x27cache_lifetime\x27          => 86400,
        \x27cache_adapter_memcached\x27 => [
            \x27servers\x27 => [\x27memcached://localhost\x27],
            \x27options\x27 => [
                \x27compression\x27          => true,
                \x27libketama_compatible\x27 => true,
                \x27serializer\x27           => \x27igbinary\x27,
            ],
        ],
        \x27cache_adapter_redis\x27     => [
            \x27dsn\x27     => \x27redis://localhost\x27,
            \x27options\x27 => [
                \x27lazy\x27           => false,
                \x27persistent\x27     => 0,
                \x27persistent_id\x27  => null,
                \x27timeout\x27        => 30,
                \x27read_timeout\x27   => 0,
                \x27retry_interval\x27 => 0,
            ],
        ],
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CacheBundle/Config/config.php";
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
        return new Source("", "@bundles/CacheBundle/Config/config.php", "/var/www/html/mautic/app/bundles/CacheBundle/Config/config.php");
    }
}
