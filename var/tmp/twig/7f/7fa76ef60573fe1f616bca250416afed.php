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

/* @bundles/MarketplaceBundle/Service/PluginCollector.php */
class __TwigTemplate_0617b86f7c5e45482079162c447a0a2b extends Template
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

namespace Mautic\\MarketplaceBundle\\Service;

use Mautic\\CoreBundle\\Release\\ThisRelease;
use Mautic\\MarketplaceBundle\\Api\\Connection;
use Mautic\\MarketplaceBundle\\Collection\\PackageCollection;
use Mautic\\MarketplaceBundle\\DTO\\AllowlistEntry;

class PluginCollector
{
    /**
     * @var AllowlistEntry[]
     */
    private array \$allowlistedPackages = [];

    private int \$total = 0;

    public function __construct(
        private Connection \$connection,
        private Allowlist \$allowlist,
    ) {
    }

    public function collectPackages(int \$page, int \$limit, string \$query = \x27\x27): PackageCollection
    {
        \$allowlist = \$this->allowlist->getAllowList();

        if (!empty(\$allowlist)) {
            \$this->allowlistedPackages = \$this->filterAllowlistedPackagesForCurrentMauticVersion(\$allowlist->entries);
            \$payload                   = \$this->getAllowlistedPackages(\$page, \$limit);
        } else {
            \$payload = \$this->connection->getPlugins(\$page, \$limit, \$query);
        }

        \$this->total = (int) \$payload[\x27total\x27];

        return PackageCollection::fromArray(\$payload[\x27results\x27]);
    }

    public function getTotal(): int
    {
        return \$this->total;
    }

    /**
     * @param AllowlistEntry[] \$entries
     *
     * @return AllowlistEntry[]
     */
    private function filterAllowlistedPackagesForCurrentMauticVersion(array \$entries): array
    {
        \$mauticVersion = ThisRelease::getMetadata()->getVersion();

        return array_filter(\$entries, function (AllowlistEntry \$entry) use (\$mauticVersion): bool {
            if (
                !empty(\$entry->minimumMauticVersion)
                && !version_compare(\$mauticVersion, \$entry->minimumMauticVersion, \x27>=\x27)
            ) {
                return false;
            }

            if (
                !empty(\$entry->maximumMauticVersion)
                && !version_compare(\$mauticVersion, \$entry->maximumMauticVersion, \x27<=\x27)
            ) {
                return false;
            }

            return true;
        });
    }

    /**
     * During the Marketplace beta period, we only want to show packages that are explicitly
     * allowlisted. This function only gets allowlisted packages from Packagist. Their API doesn\x27t
     * support querying multiple packages at once, so we simply do a foreach loop.
     *
     * @return array<string,mixed>
     */
    private function getAllowlistedPackages(int \$page, int \$limit): array
    {
        \$total   = count(\$this->allowlistedPackages);
        \$results = [];

        if (0 === \$total) {
            return [
                \x27total\x27   => 0,
                \x27results\x27 => [],
            ];
        }

        /** @var array<int, AllowlistEntry[]> \$chunks */
        \$chunks = array_chunk(\$this->allowlistedPackages, \$limit);
        // Array keys start at 0 but page numbers start at 1
        \$pageChunk = \$page - 1;

        foreach (\$chunks[\$pageChunk] as \$entry) {
            if (count(\$results) >= \$limit) {
                continue;
            }

            \$payload = \$this->connection->getPlugins(1, 1, \$entry->package);

            if (isset(\$payload[\x27results\x27][0])) {
                \$results[] = \$payload[\x27results\x27][0] + \$entry->toArray();
            }
        }

        return [
            \x27total\x27   => \$total,
            \x27results\x27 => \$results,
        ];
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
        return "@bundles/MarketplaceBundle/Service/PluginCollector.php";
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
        return new Source("", "@bundles/MarketplaceBundle/Service/PluginCollector.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Service/PluginCollector.php");
    }
}
