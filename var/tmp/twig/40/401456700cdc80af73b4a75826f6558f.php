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

/* @bundles/MarketplaceBundle/DTO/Version.php */
class __TwigTemplate_846bc114e6798813b29893499bc7b88c extends Template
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

final class Version
{
    public function __construct(
        public string \$version,
        public array \$license,
        public \\DateTimeInterface \$time,
        public string \$homepage,
        public string \$issues,
        public string \$wiki,
        public array \$require,
        public array \$keywords,
        public ?string \$type,
        public ?string \$directoryName,
        public ?string \$displayName,
    ) {
    }

    public static function fromArray(array \$array): Version
    {
        return new self(
            \$array[\x27version\x27],
            \$array[\x27license\x27],
            new \\DateTimeImmutable(\$array[\x27time\x27]),
            \$array[\x27homepage\x27],
            \$array[\x27support\x27][\x27issues\x27] ?? \x27\x27,
            \$array[\x27support\x27][\x27wiki\x27] ?? \x27\x27,
            \$array[\x27require\x27] ?? [],
            \$array[\x27keywords\x27] ?? [],
            \$array[\x27type\x27] ?? null,
            \$array[\x27extra\x27][\x27install-directory-name\x27] ?? null,
            \$array[\x27extra\x27][\x27display-name\x27] ?? null
        );
    }

    /**
     * Consider a version stable if it is in SemVer fomrat \"d.d.d\".
     */
    public function isStable(): bool
    {
        return 1 === preg_match(\x27/^(\\d+\\.)?(\\d+\\.)?(\\*|\\d+)\$/\x27, \$this->version);
    }

    /**
     * Consider a version pre-release if it is in fomrat \"d.d.d-s\".
     */
    public function isPreRelease(): bool
    {
        return 1 === preg_match(\x27#^(\\d+\\.)?(\\d+\\.)?(\\d+)(-[a-z0-9]+)?\$#i\x27, \$this->version);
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
        return "@bundles/MarketplaceBundle/DTO/Version.php";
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
        return new Source("", "@bundles/MarketplaceBundle/DTO/Version.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/DTO/Version.php");
    }
}
