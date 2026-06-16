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

/* @bundles/CacheBundle/Cache/Adapter/RedisAdapterTrait.php */
class __TwigTemplate_c50cfa9b98d26a6ea33a5e6964c6af87 extends Template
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

use Mautic\\CacheBundle\\Exceptions\\InvalidArgumentException;
use Mautic\\CoreBundle\\Helper\\PRedisConnectionHelper;
use Predis\\Client;

trait RedisAdapterTrait
{
    /**
     * @param mixed[] \$servers
     */
    private function createClient(array \$servers, bool \$primaryOnly): Client
    {
        if (!isset(\$servers[\x27dsn\x27])) {
            throw new InvalidArgumentException(\x27Invalid redis configuration. No server specified.\x27);
        }

        \$options                = array_key_exists(\x27options\x27, \$servers) ? \$servers[\x27options\x27] : [];
        \$options[\x27primaryOnly\x27] = \$primaryOnly;

        return PRedisConnectionHelper::createClient(PRedisConnectionHelper::getRedisEndpoints(\$servers[\x27dsn\x27]), \$options);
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
        return "@bundles/CacheBundle/Cache/Adapter/RedisAdapterTrait.php";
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
        return new Source("", "@bundles/CacheBundle/Cache/Adapter/RedisAdapterTrait.php", "/var/www/html/mautic/app/bundles/CacheBundle/Cache/Adapter/RedisAdapterTrait.php");
    }
}
