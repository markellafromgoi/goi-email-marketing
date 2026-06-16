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

/* @bundles/LeadBundle/Helper/SegmentCountCacheHelper.php */
class __TwigTemplate_ecf6abde3af944cbe6fdad961512c7ae extends Template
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

namespace Mautic\\LeadBundle\\Helper;

use Mautic\\CacheBundle\\Cache\\CacheProviderInterface;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Psr\\Cache\\InvalidArgumentException;

class SegmentCountCacheHelper
{
    public function __construct(
        private CacheProviderInterface \$cacheProvider,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    /**
     * @throws InvalidArgumentException
     */
    public function getSegmentContactCount(int \$segmentId): int
    {
        return (int) \$this->cacheProvider->getItem(\$this->generateCacheKey(\$segmentId))->get();
    }

    /**
     * @throws InvalidArgumentException
     */
    public function setSegmentContactCount(int \$segmentId, int \$count): void
    {
        \$item = \$this->cacheProvider->getItem(\$this->generateCacheKey(\$segmentId));
        \$item->set(\$count);

        \$ttl = \$this->coreParametersHelper->get(\x27segment_api_count_cache_ttl\x27, 43200);
        if (\$ttl) {
            \$item->expiresAfter(\$ttl);
        }

        \$this->cacheProvider->save(\$item);

        if (\$this->hasSegmentIdForReCount(\$segmentId)) {
            \$this->cacheProvider->deleteItem(\$this->generateCacheKeyForRecount(\$segmentId));
        }
    }

    /**
     * @throws InvalidArgumentException
     */
    public function hasSegmentContactCount(int \$segmentId): bool
    {
        return \$this->cacheProvider->hasItem(\$this->generateCacheKey(\$segmentId));
    }

    /**
     * @throws InvalidArgumentException
     */
    public function hasSegmentIdForReCount(int \$segmentId): bool
    {
        return \$this->cacheProvider->hasItem(\$this->generateCacheKeyForRecount(\$segmentId));
    }

    /**
     * @throws InvalidArgumentException
     */
    public function invalidateSegmentContactCount(int \$segmentId): void
    {
        \$item = \$this->cacheProvider->getItem(\$this->generateCacheKeyForRecount(\$segmentId));
        \$item->set(true);
        \$this->cacheProvider->save(\$item);
    }

    /**
     * @throws InvalidArgumentException
     */
    public function incrementSegmentContactCount(int \$segmentId): void
    {
        \$count = \$this->hasSegmentContactCount(\$segmentId) ? \$this->getSegmentContactCount(\$segmentId) : 0;
        \$this->setSegmentContactCount(\$segmentId, ++\$count);
    }

    /**
     * @throws InvalidArgumentException
     */
    public function deleteSegmentContactCount(int \$segmentId): void
    {
        if (\$this->hasSegmentContactCount(\$segmentId)) {
            \$this->cacheProvider->deleteItem(\$this->generateCacheKey(\$segmentId));
        }
    }

    /**
     * @throws InvalidArgumentException
     */
    public function decrementSegmentContactCount(int \$segmentId): void
    {
        if (\$this->hasSegmentContactCount(\$segmentId)) {
            \$count = \$this->getSegmentContactCount(\$segmentId);

            if (\$count <= 0) {
                \$count = 1;
            }

            \$this->setSegmentContactCount(\$segmentId, --\$count);
        }
    }

    private function generateCacheKey(int \$segmentId): string
    {
        return sprintf(\x27%s.%s.%s\x27, \x27segment\x27, \$segmentId, \x27lead\x27);
    }

    private function generateCacheKeyForRecount(int \$segmentId): string
    {
        return sprintf(\x27%s.%s\x27, \$this->generateCacheKey(\$segmentId), \x27recount\x27);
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
        return "@bundles/LeadBundle/Helper/SegmentCountCacheHelper.php";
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
        return new Source("", "@bundles/LeadBundle/Helper/SegmentCountCacheHelper.php", "/var/www/html/mautic/app/bundles/LeadBundle/Helper/SegmentCountCacheHelper.php");
    }
}
