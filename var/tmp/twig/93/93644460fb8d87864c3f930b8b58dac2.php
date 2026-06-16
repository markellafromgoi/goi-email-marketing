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

/* @bundles/CoreBundle/IpLookup/AbstractLookup.php */
class __TwigTemplate_4f7c60ee1c97ee0c7aa8932a6b695eac extends Template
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

namespace Mautic\\CoreBundle\\IpLookup;

use GuzzleHttp\\Client;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Psr\\Log\\LoggerInterface;

abstract class AbstractLookup
{
    public \$city         = \x27\x27;

    public \$region       = \x27\x27;

    public \$zipcode      = \x27\x27;

    public \$country      = \x27\x27;

    public \$latitude     = \x27\x27;

    public \$longitude    = \x27\x27;

    public \$isp          = \x27\x27;

    public \$organization = \x27\x27;

    public \$timezone     = \x27\x27;

    public \$extra        = \x27\x27;

    /**
     * @var string|null IP Address
     */
    protected \$ip;

    /**
     * Return attribution HTML displayed in the configuration UI.
     *
     * @return string
     */
    abstract public function getAttribution();

    /**
     * Executes the lookup of the IP address.
     */
    abstract protected function lookup();

    public function __construct(
        protected ?string \$auth = null,
        protected \$config = null,
        protected ?string \$cacheDir = null,
        protected ?LoggerInterface \$logger = null,
        protected ?Client \$client = null,
        protected ?CoreParametersHelper \$coreParametersHelper = null,
    ) {
    }

    /**
     * @return \$this
     */
    public function setIpAddress(\$ip)
    {
        \$this->ip = \$ip;

        if (\$this->shouldPerformLookup()) {
            // Fetch details from the service
            \$this->lookup();
        }

        return \$this;
    }

    /**
     * Return details of the IP address lookup.
     *
     * @return array
     */
    public function getDetails()
    {
        return [
            \x27city\x27         => \$this->city,
            \x27region\x27       => \$this->region,
            \x27zipcode\x27      => \$this->zipcode,
            \x27country\x27      => \$this->country,
            \x27latitude\x27     => \$this->latitude,
            \x27longitude\x27    => \$this->longitude,
            \x27isp\x27          => \$this->isp,
            \x27organization\x27 => \$this->organization,
            \x27timezone\x27     => \$this->timezone,
            \x27extra\x27        => \$this->extra,
        ];
    }

    protected function shouldPerformLookup(): bool
    {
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
        return "@bundles/CoreBundle/IpLookup/AbstractLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/AbstractLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/AbstractLookup.php");
    }
}
