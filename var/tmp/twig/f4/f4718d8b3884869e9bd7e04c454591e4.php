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

/* @bundles/CoreBundle/IpLookup/ExtremeIpLookup.php */
class __TwigTemplate_983af283392a26a822cdaf5fae9c0cc6 extends Template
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

class ExtremeIpLookup extends AbstractRemoteDataLookup
{
    public string \$businessWebsite = \x27\x27;
    public string \$continent       = \x27\x27;
    public string \$countryCode     = \x27\x27;
    public string \$ipName          = \x27\x27;
    public string \$ipType          = \x27\x27;
    public string \$lat             = \x27\x27;
    public string \$lon             = \x27\x27;
    public string \$org             = \x27\x27;
    public string \$query           = \x27\x27;
    public string \$status          = \x27\x27;

    /**
     * Return attribution HTML displayed in the configuration UI.
     */
    public function getAttribution(): string
    {
        return \x27<a href=\"https://extreme-ip-lookup.com/\" target=\"_blank\">extreme-ip-lookup.com</a> is a free lookup service that does not require an api key.\x27;
    }

    /**
     * Get the URL to fetch data from.
     */
    protected function getUrl(): string
    {
        \$auth = !empty(\$this->auth) ? \x27?key=\x27.\$this->auth : \x27\x27;

        return \x27https://extreme-ip-lookup.com/json/\x27.\$this->ip.\$auth;
    }

    protected function parseResponse(\$response)
    {
        \$data = json_decode(\$response, true);

        if (\$data) {
            foreach (\$data as \$key => \$value) {
                switch (\$key) {
                    case \x27region\x27:
                        \$key = \x27region\x27;
                        break;
                    case \x27country\x27:
                        \$key = \x27country\x27;
                        break;
                    case \x27city\x27:
                        \$key = \x27city\x27;
                        break;
                    case \x27businessName\x27:
                        \$key = \x27organization\x27;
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
        return "@bundles/CoreBundle/IpLookup/ExtremeIpLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/ExtremeIpLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/ExtremeIpLookup.php");
    }
}
