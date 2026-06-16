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

/* @bundles/CampaignBundle/Helper/CampaignContactCountHelper.php */
class __TwigTemplate_06b2837b2d7a776da1670a5717e9d787 extends Template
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

namespace Mautic\\CampaignBundle\\Helper;

use Mautic\\CacheBundle\\Cache\\CacheProviderInterface;
use Mautic\\CampaignBundle\\Entity\\LeadRepository;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

class CampaignContactCountHelper
{
    private const CACHE_TTL = 43200;

    public function __construct(
        private CacheProviderInterface \$cacheProvider,
        private CoreParametersHelper \$coreParametersHelper,
        private LeadRepository \$campaignLeadRepository,
    ) {
    }

    /**
     * @param array<int> \$campaignIds
     *
     * @return array<mixed>
     */
    public function getContactCounts(array \$campaignIds): array
    {
        \$contactCounts = \$campaignIdsForCountFromDb = [];
        foreach (\$campaignIds as \$campaignId) {
            \$cacheKey = \$this->generateCacheKey(\$campaignId);
            if (\$this->cacheProvider->hasItem(\$cacheKey)) {
                \$contactCounts[\$campaignId] = \$this->cacheProvider->getItem(\$cacheKey)->get();
            } else {
                \$campaignIdsForCountFromDb[] = \$campaignId;
            }
        }

        if (empty(\$campaignIdsForCountFromDb)) {
            return \$contactCounts;
        }

        \$campaignContactCounts = \$this->campaignLeadRepository->getCampaignContactCounts(\$campaignIdsForCountFromDb);

        foreach (\$campaignContactCounts as \$count) {
            \$campaignId = (int) \$count[\x27campaign_id\x27];

            \$contactCountDetail = [
                \x27contactCount\x27   => (int) \$count[\x27contact_count\x27],
                \x27countFetchedAt\x27 => (new DateTimeHelper())->getUtcDateTime()->format(DATE_ATOM),
            ];
            \$contactCounts[\$campaignId] = \$contactCountDetail;
            \$this->setContactCountInCache(\$campaignId, \$contactCountDetail);
        }

        return \$contactCounts;
    }

    /**
     * @param mixed[] \$contactCountDetail
     */
    private function setContactCountInCache(int \$campaignId, array \$contactCountDetail): void
    {
        \$item = \$this->cacheProvider->getItem(\$this->generateCacheKey(\$campaignId));
        \$item->set(\$contactCountDetail);
        \$item->expiresAfter(
            \$this->coreParametersHelper->get(\x27campaign_contact_count_cache_ttl\x27, self::CACHE_TTL)
        );
        \$this->cacheProvider->save(\$item);
    }

    private function generateCacheKey(int \$campaignId): string
    {
        return sprintf(\x27%s.%s.%s\x27, \x27campaign\x27, \$campaignId, \x27lead\x27);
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
        return "@bundles/CampaignBundle/Helper/CampaignContactCountHelper.php";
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
        return new Source("", "@bundles/CampaignBundle/Helper/CampaignContactCountHelper.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Helper/CampaignContactCountHelper.php");
    }
}
