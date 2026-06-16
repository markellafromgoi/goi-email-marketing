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

/* @bundles/CoreBundle/IpLookup/IP2LocationBinLookup.php */
class __TwigTemplate_d59a2009b08b2e0dbe5b02d727e122cc extends Template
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

use IP2Location\\Database;

class IP2LocationBinLookup extends AbstractLocalDataLookup
{
    public function getAttribution(): string
    {
        return \x27IP2Location Local Bin File DB9BIN only\x27;
    }

    /**
     * @return string
     */
    public function getLocalDataStoreFilepath()
    {
        return \$this->getDataDir();
    }

    /**
     * @return string
     */
    public function getRemoteDateStoreDownloadUrl()
    {
        \$usernamePass = explode(\x27:\x27, \$this->auth);
        \$data         = [];

        if (isset(\$usernamePass[0]) && isset(\$usernamePass[1])) {
            \$data[\x27login\x27]       = \$usernamePass[0];
            \$data[\x27password\x27]    = \$usernamePass[1];
            \$data[\x27productcode\x27] = \x27DB9BIN\x27;
            \$queryString         = http_build_query(\$data);
            // the system gets the file name from end of remove file path url so use hardedcoded name
            \$queryString .= \x27&filename=/ip2locaion.zip\x27;

            return \x27https://www.ip2location.com/download?\x27.\$queryString;
        }
        \$this->logger->warning(\x27Both username and password are required\x27);
    }

    /**
     * Extract the IP from the local database.
     */
    protected function lookup()
    {
        try {
            \$reader = new Database(\$this->getLocalDataStoreFilepath().\x27/IP-COUNTRY-REGION-CITY-LATITUDE-LONGITUDE-ZIPCODE.BIN\x27, Database::FILE_IO);
            \$record = \$reader->lookup(\$this->ip, Database::ALL);

            if (isset(\$record[\x27countryName\x27])) {
                \$this->country   = \$record[\x27countryName\x27];
                \$this->region    = \$record[\x27regionName\x27];
                \$this->city      = \$record[\x27cityName\x27];
                \$this->latitude  = \$record[\x27latitude\x27];
                \$this->longitude = \$record[\x27longitude\x27];
                \$this->zipcode   = \$record[\x27zipCode\x27];
                \$this->isp       = \$record[\x27isp\x27];
                \$this->timezone  = \$record[\x27timeZone\x27];
            }
        } catch (\\Exception \$exception) {
            if (\$this->logger) {
                \$this->logger->warning(\x27IP LOOKUP: \x27.\$exception->getMessage());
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
        return "@bundles/CoreBundle/IpLookup/IP2LocationBinLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/IP2LocationBinLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/IP2LocationBinLookup.php");
    }
}
