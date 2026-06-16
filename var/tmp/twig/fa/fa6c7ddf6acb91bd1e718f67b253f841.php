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

/* @bundles/CoreBundle/Helper/PRedisConnectionHelper.php */
class __TwigTemplate_50c2ea0a8a2b4027108ab90baef0d44f extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Mautic\\CoreBundle\\Predis\\Command\\Unlink;
use Mautic\\CoreBundle\\Predis\\Replication\\MasterOnlyStrategy;
use Mautic\\CoreBundle\\Predis\\Replication\\StrategyConfig;
use Predis\\Client;
use Predis\\Cluster\\ClusterStrategy;
use Predis\\Connection\\Cluster\\PredisCluster;
use Predis\\Connection\\Cluster\\RedisCluster;
use Predis\\Connection\\Replication\\SentinelReplication;

/**
 * Helper functions for simpler operations with arrays.
 */
class PRedisConnectionHelper
{
    /**
     * Transform the redis url config key into an array if needed
     * If possible also resolve the configured redis hostname to multiple IP addresses.
     *
     * @param mixed \$configuredUrls a string or an array of redis endpoints to connect to
     */
    public static function getRedisEndpoints(\$configuredUrls): iterable
    {
        if (is_iterable(\$configuredUrls)) {
            // assume arrays are already in the correct format
            return \$configuredUrls;
        }
        \$parsed = parse_url(\$configuredUrls);
        if (!\$parsed) {
            return [\$configuredUrls];
        }

        // resolve hostnames ahead of time to support dns records with multiple ip addresses
        // we need to provide each one to predis separately or it will just use a single one
        \$resolvedArray = gethostbynamel(\$parsed[\x27host\x27]);
        if (!\$resolvedArray) {
            return [\$configuredUrls];
        }

        // this will return an array of associative arrays which is supported by Predis
        return array_map(function (\$i) use (\$parsed) {
            \$parsed[\x27host\x27] = \$i;

            return \$parsed;
        }, \$resolvedArray);
    }

    /**
     * Transform the redis mautic config to an options array consumable by PRedis.
     *
     * @param array \$redisConfiguration mautic\x27s redis configuration
     */
    public static function makeRedisOptions(array \$redisConfiguration, string \$prefix = \x27\x27): array
    {
        \$redisOptions = [];

        if (\$prefix) {
            \$redisOptions[\x27prefix\x27] = \$prefix;
        }

        if (!empty(\$redisConfiguration[\x27replication\x27])) {
            \$redisOptions[\x27replication\x27] = \$redisConfiguration[\x27replication\x27];
            \$redisOptions[\x27service\x27]     = \$redisConfiguration[\x27service\x27] ?? \x27mymaster\x27;
        }

        if (!empty(\$redisConfiguration[\x27password\x27])) {
            \$redisOptions[\x27parameters\x27] = [\x27password\x27 => \$redisConfiguration[\x27password\x27]];
        }

        foreach ([\x27cluster\x27, \x27scheme\x27, \x27ssl\x27] as \$key) {
            if (isset(\$redisConfiguration[\$key])) {
                \$redisOptions[\$key] = \$redisConfiguration[\$key];
            }
        }

        return \$redisOptions;
    }

    /**
     * @param mixed[] \$endpoints
     * @param mixed[] \$inputOptions
     */
    public static function createClient(array \$endpoints, array \$inputOptions): Client
    {
        \$replication = \$inputOptions[\x27replication\x27] ?? null;

        if (\x27sentinel\x27 === \$replication) {
            \$inputOptions[\x27aggregate\x27] = fn (\$sentinels, \$options): SentinelReplication => new SentinelReplication(
                \$options->service,
                \$sentinels,
                \$options->connections,
                new MasterOnlyStrategy(StrategyConfig::fromArray(\$inputOptions))
            );
        }

        \$inputOptions[\x27commands\x27] = array_merge(
            \$inputOptions[\x27commands\x27] ?? [],
            [Unlink::ID => Unlink::class]
        );

        // Convert single-endpoint array to string to avoid Predis 3 aggregate connection error
        // This is to maintain compatibility with Predis 3 which expects a string for single endpoint
        // or an array of endpoints for multiple connections.
        if (1 === count(\$endpoints) && is_string(reset(\$endpoints))) {
            \$endpoints = reset(\$endpoints);
        }

        \$client  = new Client(\$endpoints, \$inputOptions);

        \$connection = \$client->getConnection();

        if (\$connection instanceof RedisCluster || \$connection instanceof PredisCluster) {
            \$clusterStrategy = \$connection->getClusterStrategy();

            if (\$clusterStrategy instanceof ClusterStrategy && !in_array(Unlink::ID, \$clusterStrategy->getSupportedCommands())) {
                \$clusterStrategy->setCommandHandler(Unlink::ID, [\$clusterStrategy, \x27getKeyFromAllArguments\x27]);
            }
        }

        return \$client;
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
        return "@bundles/CoreBundle/Helper/PRedisConnectionHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/PRedisConnectionHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/PRedisConnectionHelper.php");
    }
}
