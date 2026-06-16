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

/* @bundles/MarketplaceBundle/DTO/PackageDetail.php */
class __TwigTemplate_bd49f68954d0b523b0297f8c4c24d9b6 extends Template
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

namespace Mautic\\MarketplaceBundle\\DTO;

use Mautic\\MarketplaceBundle\\Collection\\MaintainerCollection;
use Mautic\\MarketplaceBundle\\Collection\\VersionCollection;

final class PackageDetail
{
    public function __construct(
        public PackageBase \$packageBase,
        public VersionCollection \$versions,
        public MaintainerCollection \$maintainers,
        public GitHubInfo \$githubInfo,
        public int \$monthlyDownloads,
        public int \$dailyDownloads,
        public \\DateTimeInterface \$time,
    ) {
    }

    public static function fromArray(array \$array): self
    {
        return new self(
            new PackageBase(
                \$array[\x27name\x27],
                \"https://packagist.org/packages/{\$array[\x27name\x27]}\",
                \$array[\x27repository\x27],
                \$array[\x27description\x27],
                (int) \$array[\x27downloads\x27][\x27total\x27],
                (int) \$array[\x27favers\x27],
                \$array[\x27type\x27] ?? null,
                \$array[\x27display_name\x27] ?? null
            ),
            VersionCollection::fromArray(\$array[\x27versions\x27]),
            MaintainerCollection::fromArray(\$array[\x27maintainers\x27]),
            new GitHubInfo(
                \$array[\x27github_stars\x27],
                \$array[\x27github_watchers\x27],
                \$array[\x27github_forks\x27],
                \$array[\x27github_open_issues\x27]
            ),
            \$array[\x27downloads\x27][\x27monthly\x27],
            \$array[\x27downloads\x27][\x27daily\x27],
            new \\DateTimeImmutable(\$array[\x27time\x27])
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
        return "@bundles/MarketplaceBundle/DTO/PackageDetail.php";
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
        return new Source("", "@bundles/MarketplaceBundle/DTO/PackageDetail.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/DTO/PackageDetail.php");
    }
}
