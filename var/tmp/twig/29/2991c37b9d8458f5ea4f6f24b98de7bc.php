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

/* @bundles/CoreBundle/IpLookup/IpstackLookup.php */
class __TwigTemplate_fb4b9077625ec2c9ff34ad0b2837c86e extends Template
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

class IpstackLookup extends AbstractRemoteDataLookup
{
    public string \$country_code = \x27\x27;
    public string \$region_code  = \x27\x27;
    public string \$metro_code   = \x27\x27;

    public function getAttribution(): string
    {
        return \x27<a href=\"https://ipstack.com/\" target=\"_blank\">ipstack.com</a> is a free lookup service that leverages GeoLite2 data created by MaxMind.\x27;
    }

    protected function getUrl(): string
    {
        if (empty(\$this->auth)) {
            \$this->logger->warning(\x27FreeGeoIP has become IPStack and now requires an API key.\x27);
        }

        return \x27http://api.ipstack.com/\x27.\$this->ip.\x27?access_key=\x27.\$this->auth.\x27&output=json&legacy=1\x27;
    }

    protected function parseResponse(\$response)
    {
        \$data = json_decode(\$response);

        if (\$data) {
            foreach (\$data as \$key => \$value) {
                switch (\$key) {
                    case \x27region_name\x27:
                        \$key = \x27region\x27;
                        break;
                    case \x27country_name\x27:
                        \$key = \x27country\x27;
                        break;
                    case \x27zip\x27:
                        \$key = \x27zipcode\x27;
                        break;
                    case \x27time_zone\x27:
                        \$key = \x27timezone\x27;
                        break;
                }

                \$this->\$key = \$value;
            }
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
        return "@bundles/CoreBundle/IpLookup/IpstackLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/IpstackLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/IpstackLookup.php");
    }
}
