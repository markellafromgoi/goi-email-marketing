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

/* @bundles/CoreBundle/Cache/MiddlewareCacheWarmer.php */
class __TwigTemplate_4674c3ead27a592fcbfe630d201bfc74 extends Template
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

namespace Mautic\\CoreBundle\\Cache;

use Symfony\\Component\\HttpKernel\\CacheWarmer\\CacheWarmerInterface;

class MiddlewareCacheWarmer implements CacheWarmerInterface
{
    private ?string \$cacheFile = null;

    /**
     * @var \\SplPriorityQueue|\\ReflectionClass[]
     */
    private \\SplPriorityQueue \$specs;

    public function __construct(
        private string \$env,
    ) {
        \$this->specs     = new \\SplPriorityQueue();
    }

    /**
     * @inerhitDoc
     */
    public function warmUp(string \$cacheDirectory, ?string \$buildDir = null): array
    {
        \$this->cacheFile = sprintf(\x27%s/middlewares.cache.php\x27, \$cacheDirectory);
        \$this->createCacheFile(\$cacheDirectory);

        return [];
    }

    public function isOptional(): bool
    {
        return false;
    }

    private function createCacheFile(\$cacheDirectory): void
    {
        \$middlewarsDir = __DIR__.\x27/../../../middlewares\x27;

        \$this->loadFromDirectory(\$middlewarsDir);

        \$envDir = \$middlewarsDir.\x27/\x27.ucfirst(\$this->env);

        if (file_exists(\$envDir)) {
            \$this->loadFromDirectory(\$envDir, \$this->env);
        }

        if (file_exists(\$this->cacheFile)) {
            unlink(\$this->cacheFile);
        }

        if (false === file_exists(\$cacheDirectory)) {
            mkdir(\$cacheDirectory, 0777, true);
        }

        \$data  = [];
        \$this->specs->setExtractFlags(\\SplPriorityQueue::EXTR_DATA);

        /** @var \\ReflectionClass \$middleware */
        foreach (\$this->specs as \$middleware) {
            \$data[] = \$middleware->getName();
        }

        \$content = sprintf(\x27<?php return %s;\x27, var_export(\$data, true));

        file_put_contents(\$this->cacheFile, \$content);
    }

    private function loadFromDirectory(string \$directory, ?string \$env = null): void
    {
        \$glob = glob(\$directory.\x27/*Middleware.php\x27);

        if (!empty(\$glob)) {
            \$this->addMiddlewares(\$glob, \$env);
        }
    }

    private function addMiddlewares(array \$middlewares, ?string \$env = null): void
    {
        \$prefix = \x27Mautic\\\\Middleware\\\\\x27;

        if (\$env) {
            \$prefix .= ucfirst(\$env).\x27\\\\\x27;
        }

        foreach (\$middlewares as \$middleware) {
            \$this->push(\$prefix.basename(substr(\$middleware, 0, -4)));
        }
    }

    private function push(string \$middlewareClass): void
    {
        try {
            \$reflection = new \\ReflectionClass(\$middlewareClass);
            \$priority   = \$reflection->getConstant(\x27PRIORITY\x27);

            \$this->specs->insert(\$reflection, \$priority);
        } catch (\\ReflectionException) {
            /* If there\x27s an error getting the kernel class, it\x27s
             * an invalid middleware. If it\x27s invalid, don\x27t push
             * it to the stack
             */
        }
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
        return "@bundles/CoreBundle/Cache/MiddlewareCacheWarmer.php";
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
        return new Source("", "@bundles/CoreBundle/Cache/MiddlewareCacheWarmer.php", "/var/www/html/mautic/app/bundles/CoreBundle/Cache/MiddlewareCacheWarmer.php");
    }
}
