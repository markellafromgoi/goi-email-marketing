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

/* @bundles/CoreBundle/IpLookup/GeobytesLookup.php */
class __TwigTemplate_9e77b6c40d40bddc78a8bcecd8e1ebc7 extends Template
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

class GeobytesLookup extends AbstractRemoteDataLookup
{
    public string \$forwarderfor        = \x27\x27;
    public string \$remoteip            = \x27\x27;
    public string \$ipaddress           = \x27\x27;
    public string \$certainty           = \x27\x27;
    public string \$internet            = \x27\x27;
    public string \$regionlocationcode  = \x27\x27;
    public string \$code                = \x27\x27;
    public string \$locationcode        = \x27\x27;
    public string \$cityid              = \x27\x27;
    public string \$fqcn                = \x27\x27;
    public string \$capital             = \x27\x27;
    public string \$nationalitysingular = \x27\x27;
    public string \$population          = \x27\x27;
    public string \$nationalityplural   = \x27\x27;
    public string \$mapreference        = \x27\x27;
    public string \$currency            = \x27\x27;
    public string \$currencycode        = \x27\x27;
    public string \$title               = \x27\x27;

    public function getAttribution(): string
    {
        return \x27<a href=\"http://geobytes.com/\" target=\"_blank\">Geobytes</a> offers both free (16,000 lookups per hour) and VIP (paid) offerings.\x27;
    }

    protected function getUrl(): string
    {
        return \"http://getcitydetails.geobytes.com/GetCityDetails?fqcn={\$this->ip}\";
    }

    protected function parseResponse(\$response)
    {
        \$data = json_decode(\$response);
        foreach (\$data as \$key => \$value) {
            \$key        = str_replace(\x27geobytes\x27, \x27\x27, \$key);
            \$this->\$key = \$value;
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
        return "@bundles/CoreBundle/IpLookup/GeobytesLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/GeobytesLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/GeobytesLookup.php");
    }
}
