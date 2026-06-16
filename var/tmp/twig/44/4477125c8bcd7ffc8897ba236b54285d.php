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

/* @bundles/PageBundle/Helper/TrackingHelper.php */
class __TwigTemplate_d266203375ecf90163cbf75edb568212 extends Template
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

namespace Mautic\\PageBundle\\Helper;

use Mautic\\CacheBundle\\Cache\\CacheProvider;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\Serializer;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Psr\\Cache\\CacheItemInterface;
use Psr\\Cache\\InvalidArgumentException;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class TrackingHelper
{
    public function __construct(
        protected ContactTracker \$contactTracker,
        protected CacheProvider \$cache,
        protected CoreParametersHelper \$coreParametersHelper,
        protected RequestStack \$requestStack,
    ) {
    }

    /**
     * @return array<string, \x27facebook_pixel\x27|\x27google_analytics\x27>
     */
    public function getEnabledServices(): array
    {
        \$keys = [
            \x27google_analytics\x27 => \x27Google Analytics\x27,
            \x27facebook_pixel\x27   => \x27Facebook Pixel\x27,
        ];
        \$result = [];
        foreach (\$keys as \$key => \$service) {
            if (\$id = \$this->coreParametersHelper->get(\$key.\x27_id\x27)) {
                \$result[\$service] = \$key;
            }
        }

        return \$result;
    }

    /**
     * @return string|null
     */
    private function getCacheKey()
    {
        \$lead = \$this->contactTracker->getContact();

        return \$lead instanceof Lead ? \x27mtc-tracking-pixel-events-\x27.\$lead->getId() : null;
    }

    /**
     * @param mixed[] \$values
     *
     * @throws InvalidArgumentException
     */
    public function updateCacheItem(array \$values): void
    {
        \$cacheKey = \$this->getCacheKey();
        if (null !== \$cacheKey) {
            \$item = \$this->cache->getItem(\$cacheKey);
            \$item->set(serialize(array_merge(\$values, \$this->getCacheItem())));
            \$item->expiresAfter(86400); // one day in seconds

            \$this->cache->save(\$item);
        }
    }

    /**
     * @return mixed[]
     *
     * @throws InvalidArgumentException
     */
    public function getCacheItem(bool \$remove = false): array
    {
        \$cacheKey   = \$this->getCacheKey();
        \$cacheValue = [];

        /* @var CacheItemInterface \$item */
        if (null !== \$cacheKey) {
            \$item = \$this->cache->getItem(\$cacheKey);
            if (\$item->isHit()) {
                \$cacheValue = Serializer::decode(\$item->get(), [\x27allowed_classes\x27 => false]);
                if (\$remove) {
                    \$this->cache->deleteItem(\$cacheKey);
                }
            }
        }

        return (array) \$cacheValue;
    }

    /**
     * @return bool|mixed
     */
    public function displayInitCode(\$service)
    {
        \$pixelId = \$this->coreParametersHelper->get(\$service.\x27_id\x27);

        if (\$pixelId && \$this->coreParametersHelper->get(\$service.\x27_landingpage_enabled\x27) && \$this->isLandingPage()) {
            return \$pixelId;
        }
        if (\$pixelId && \$this->coreParametersHelper->get(\$service.\x27_trackingpage_enabled\x27) && !\$this->isLandingPage()) {
            return \$pixelId;
        }

        return false;
    }

    /**
     * @return Lead|null
     */
    public function getLead()
    {
        return \$this->contactTracker->getContact();
    }

    public function getAnonymizeIp()
    {
        return \$this->coreParametersHelper->get(\x27google_analytics_anonymize_ip\x27);
    }

    protected function isLandingPage(): bool
    {
        \$server = \$this->requestStack->getCurrentRequest()->server;
        if (!str_contains((string) \$server->get(\x27HTTP_REFERER\x27), \$this->coreParametersHelper->get(\x27site_url\x27))) {
            return false;
        }

        return true;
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
        return "@bundles/PageBundle/Helper/TrackingHelper.php";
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
        return new Source("", "@bundles/PageBundle/Helper/TrackingHelper.php", "/var/www/html/mautic/app/bundles/PageBundle/Helper/TrackingHelper.php");
    }
}
