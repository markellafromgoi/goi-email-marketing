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

/* @bundles/CacheBundle/Cache/Adapter/RedisTagAwareAdapter.php */
class __TwigTemplate_6697323859738bd4dd190d6456744537 extends Template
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

namespace Mautic\\CacheBundle\\Cache\\Adapter;

use Symfony\\Component\\Cache\\Adapter\\RedisAdapter;
use Symfony\\Component\\Cache\\Adapter\\TagAwareAdapter;
use Symfony\\Component\\DependencyInjection\\Attribute\\Autowire;

class RedisTagAwareAdapter extends TagAwareAdapter
{
    use RedisAdapterTrait;

    /**
     * @param mixed[] \$servers
     */
    public function __construct(
        #[Autowire(env: \x27json:MAUTIC_CACHE_ADAPTER_REDIS\x27)]
        array \$servers,

        #[Autowire(env: \x27string:MAUTIC_CACHE_PREFIX\x27)]
        string \$namespace,

        #[Autowire(env: \x27int:MAUTIC_CACHE_LIFETIME\x27)]
        int \$lifetime,

        #[Autowire(env: \x27bool:MAUTIC_REDIS_PRIMARY_ONLY\x27)]
        bool \$primaryOnly)
    {
        \$client = \$this->createClient(\$servers, \$primaryOnly);

        parent::__construct(
            new RedisAdapter(\$client, \$namespace, \$lifetime),
            new RedisAdapter(\$client, \$namespace.\x27.tags.\x27, \$lifetime)
        );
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
        return "@bundles/CacheBundle/Cache/Adapter/RedisTagAwareAdapter.php";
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
        return new Source("", "@bundles/CacheBundle/Cache/Adapter/RedisTagAwareAdapter.php", "/var/www/html/mautic/app/bundles/CacheBundle/Cache/Adapter/RedisTagAwareAdapter.php");
    }
}
