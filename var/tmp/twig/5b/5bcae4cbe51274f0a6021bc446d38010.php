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

/* @bundles/CoreBundle/IpLookup/TelizeLookup.php */
class __TwigTemplate_a12a292b839c5ffbe196802e6045581b extends Template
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

class TelizeLookup extends AbstractRemoteDataLookup
{
    public string \$offset         = \x27\x27;
    public string \$area_code      = \x27\x27;
    public string \$dma_code       = \x27\x27;
    public string \$country_code3  = \x27\x27;
    public string \$continent_code = \x27\x27;
    public string \$country_code   = \x27\x27;
    public string \$region_code    = \x27\x27;

    public function getAttribution(): string
    {
        return \x27<a href=\"https://market.mashape.com/fcambus/telize/\" target=\"_blank\">Telize</a> is a paid lookup service.\x27;
    }

    protected function getUrl(): string
    {
        return \"https://telize-v1.p.mashape.com/geoip/{\$this->ip}\";
    }

    protected function getHeaders(): array
    {
        return [
            \x27X-Mashape-Key\x27 => \$this->auth,
            \x27Accept\x27        => \x27application/json\x27,
        ];
    }

    /**
     * Populates properties with obtained data from the service.
     *
     * @param mixed \$response Response from the service
     */
    protected function parseResponse(\$response)
    {
        \$data = json_decode(\$response);

        if (\$data) {
            foreach (\$data as \$key => \$value) {
                if (\x27postal_code\x27 == \$key) {
                    \$key = \x27zipcode\x27;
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
        return "@bundles/CoreBundle/IpLookup/TelizeLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/TelizeLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/TelizeLookup.php");
    }
}
