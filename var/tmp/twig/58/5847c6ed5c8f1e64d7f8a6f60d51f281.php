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

/* @bundles/CoreBundle/IpLookup/IpinfodbLookup.php */
class __TwigTemplate_e4f8eb01d78a10343c2b517afb5556fd extends Template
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

class IpinfodbLookup extends AbstractRemoteDataLookup
{
    public string \$statusCode    = \x27\x27;
    public string \$statusMessage = \x27\x27;
    public string \$ipAddress     = \x27\x27;
    public string \$countryCode   = \x27\x27;

    public function getAttribution(): string
    {
        return \x27<a href=\"http://www.ipinfodb.com/\" target=\"_blank\">iPInfoDB</a> offers a free service (2 lookups per second) that leverages data from IP2Location. API key required.\x27;
    }

    protected function getUrl(): string
    {
        return \"http://api.ipinfodb.com/v3/ip-city/?key={\$this->auth}&format=json&ip={\$this->ip}\";
    }

    protected function parseResponse(\$response)
    {
        \$data = json_decode(\$response);

        if (\$data) {
            foreach (\$data as \$key => \$value) {
                switch (\$key) {
                    case \x27cityName\x27:
                        \$key = \x27city\x27;
                        break;
                    case \x27regionName\x27:
                        \$key = \x27region\x27;
                        break;
                    case \x27countryName\x27:
                        \$key = \x27country\x27;
                        break;
                    case \x27zipCode\x27:
                        \$key = \x27zipcode\x27;
                        break;
                    case \x27timeZone\x27:
                        \$key = \x27timezone\x27;
                        break;
                }

                \$this->\$key = ucfirst(\$value);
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
        return "@bundles/CoreBundle/IpLookup/IpinfodbLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/IpinfodbLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/IpinfodbLookup.php");
    }
}
