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

/* @bundles/CoreBundle/Release/Metadata.php */
class __TwigTemplate_cac150fde40ad753cd024ebc55c92497 extends Template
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

namespace Mautic\\CoreBundle\\Release;

final class Metadata implements \\JsonSerializable
{
    private string \$version;

    private int \$majorVersion;

    private int \$minorVersion;

    private int \$patchVersion;

    private string \$extraVersion;

    private string \$stability;

    private string \$minSupportedPHPVersion;

    private string \$maxSupportedPHPVersion;

    /**
     * We use this property to show a warning message on the dashboard
     * if the user has a PHP version that is lower than the given version.
     * Users are warned that their PHP version won\x27t be supported by future
     * Mautic versions anymore.
     */
    private string \$showPHPVersionWarningIfUnder;

    private string \$minSupportedMauticVersion;

    private string \$announcementUrl;

    private string \$minSupportedMySqlVersion;

    private string \$minSupportedMariaDbVersion;

    public function __construct(array \$metadata)
    {
        \$this->version                      = \$metadata[\x27version\x27];
        \$this->stability                    = \$metadata[\x27stability\x27];
        \$this->minSupportedPHPVersion       = \$metadata[\x27minimum_php_version\x27];
        \$this->maxSupportedPHPVersion       = \$metadata[\x27maximum_php_version\x27];
        \$this->showPHPVersionWarningIfUnder = \$metadata[\x27show_php_version_warning_if_under\x27] ?? \x27\x27;
        \$this->minSupportedMauticVersion    = \$metadata[\x27minimum_mautic_version\x27];
        \$this->announcementUrl              = \$metadata[\x27announcement_url\x27];
        \$this->minSupportedMySqlVersion     = \$metadata[\x27minimum_mysql_version\x27] ?? \x27\x27;
        \$this->minSupportedMariaDbVersion   = \$metadata[\x27minimum_mariadb_version\x27] ?? \x27\x27;

        preg_match(\x27#^(\\d+)\\.(\\d+)\\.(\\d+)[\\. \\-]?(.*+)?\$#\x27, \$this->version, \$match);
        \$this->majorVersion = (int) \$match[1];
        \$this->minorVersion = (int) \$match[2];
        \$this->patchVersion = (int) \$match[3];
        \$this->extraVersion = \$match[4] ?? \x27\x27;
    }

    public function getVersion(): string
    {
        return \$this->version;
    }

    public function getMajorVersion(): int
    {
        return \$this->majorVersion;
    }

    public function getMinorVersion(): int
    {
        return \$this->minorVersion;
    }

    public function getPatchVersion(): int
    {
        return \$this->patchVersion;
    }

    public function getExtraVersion(): string
    {
        return \$this->extraVersion;
    }

    public function getStability(): string
    {
        return \$this->stability;
    }

    public function getMinSupportedPHPVersion(): string
    {
        return \$this->minSupportedPHPVersion;
    }

    public function getMaxSupportedPHPVersion(): string
    {
        return \$this->maxSupportedPHPVersion;
    }

    /**
     * We use this property to show a warning message on the dashboard
     * if the user has a PHP version that is lower than the given version.
     * Users are warned that their PHP version won\x27t be supported by future
     * Mautic versions anymore.
     */
    public function getShowPHPVersionWarningIfUnder(): string
    {
        return \$this->showPHPVersionWarningIfUnder;
    }

    public function getMinSupportedMauticVersion(): string
    {
        return \$this->minSupportedMauticVersion;
    }

    public function getAnnouncementUrl(): string
    {
        return \$this->announcementUrl;
    }

    public function getMinSupportedMySqlVersion(): string
    {
        return \$this->minSupportedMySqlVersion;
    }

    public function getMinSupportedMariaDbVersion(): string
    {
        return \$this->minSupportedMariaDbVersion;
    }

    /**
     * @return array<string, int|string>
     */
    public function jsonSerialize(): array
    {
        return [
            \x27version\x27                           => \$this->version,
            \x27stability\x27                         => \$this->stability,
            \x27minimum_php_version\x27               => \$this->minSupportedPHPVersion,
            \x27maximum_php_version\x27               => \$this->maxSupportedPHPVersion,
            \x27show_php_version_warning_if_under\x27 => \$this->showPHPVersionWarningIfUnder,
            \x27minimum_mautic_version\x27            => \$this->minSupportedMauticVersion,
            \x27announcement_url\x27                  => \$this->announcementUrl,
            \x27minimum_mysql_version\x27             => \$this->minSupportedMySqlVersion,
            \x27minimum_mariadb_version\x27           => \$this->minSupportedMariaDbVersion,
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
        return "@bundles/CoreBundle/Release/Metadata.php";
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
        return new Source("", "@bundles/CoreBundle/Release/Metadata.php", "/var/www/html/mautic/app/bundles/CoreBundle/Release/Metadata.php");
    }
}
