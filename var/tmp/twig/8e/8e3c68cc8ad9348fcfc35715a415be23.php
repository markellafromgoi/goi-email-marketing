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

/* @bundles/MarketplaceBundle/DTO/AllowlistEntry.php */
class __TwigTemplate_638859dbfd4860f748a44b8d757792bf extends Template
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

final class AllowlistEntry
{
    public function __construct(
        /**
         * Packagist package in the format vendor/package.
         */
        public string \$package,
        /**
         * Human readable name.
         */
        public string \$displayName,
        /**
         * Minimum Mautic version in semver format (e.g. 4.1.2).
         */
        public ?string \$minimumMauticVersion,
        /**
         * Maximum Mautic version in semver format (e.g. 4.1.2).
         */
        public ?string \$maximumMauticVersion,
    ) {
    }

    /**
     * @param array<string,mixed> \$array
     */
    public static function fromArray(array \$array): AllowlistEntry
    {
        return new self(
            \$array[\x27package\x27],
            \$array[\x27display_name\x27] ?? \x27\x27,
            \$array[\x27minimum_mautic_version\x27],
            \$array[\x27maximum_mautic_version\x27]
        );
    }

    /**
     * @return array<string,string>
     */
    public function toArray(): array
    {
        return [
            \x27package\x27                => \$this->package,
            \x27display_name\x27           => \$this->displayName,
            \x27minimum_mautic_version\x27 => \$this->minimumMauticVersion,
            \x27maximum_mautic_version\x27 => \$this->maximumMauticVersion,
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
        return "@bundles/MarketplaceBundle/DTO/AllowlistEntry.php";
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
        return new Source("", "@bundles/MarketplaceBundle/DTO/AllowlistEntry.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/DTO/AllowlistEntry.php");
    }
}
