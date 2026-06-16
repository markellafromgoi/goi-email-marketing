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

/* @bundles/CoreBundle/IpLookup/AbstractMaxmindLookup.php */
class __TwigTemplate_b0035a8149a52cdb29da917981c8f0f7 extends Template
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

use Mautic\\CoreBundle\\IpLookup\\DoNotSellList\\MaxMindDoNotSellList;

abstract class AbstractMaxmindLookup extends AbstractRemoteDataLookup
{
    /**
     * @return string
     */
    public function getAttribution()
    {
        return \x27<a href=\"https://www.maxmind.com/en/geoip2-precision-services\" target=\"_blank\">MaxMind Precision Services</a> is a pay per query lookup service that offers solutions with multiple levels of accuracy and details.\x27;
    }

    abstract protected function getName(): string;

    /**
     * @return array
     */
    protected function getHeaders()
    {
        if (!\$this->auth) {
            throw new \\InvalidArgumentException(\x27Maxmind Authentication key canot be empty.\x27);
        }

        return [\x27Authorization\x27 => \x27Basic \x27.base64_encode(\$this->auth)];
    }

    /**
     * @return string
     */
    protected function getUrl()
    {
        \$url = \x27https://geoip.maxmind.com/geoip/v2.1/\x27;

        match (\$this->getName()) {
            \x27maxmind_country\x27   => \$url .= \x27country\x27,
            \x27maxmind_precision\x27 => \$url .= \x27city\x27,
            \x27maxmind_omni\x27      => \$url .= \x27insights\x27,
            default             => \$url.\"/{\$this->ip}\",
        };

        return \$url.\"/{\$this->ip}\";
    }

    protected function parseResponse(\$response)
    {
        \$data = json_decode(\$response);

        if (\$data) {
            if (empty(\$data->error)) {
                if (isset(\$data->postal)) {
                    \$this->zipcode = \$data->postal->code;
                }
                if (isset(\$data->country)) {
                    \$this->country = \$data->country->names->en;
                }
                if (isset(\$data->city)) {
                    \$this->city    = \$data->city->names->en;
                }

                if (isset(\$data->subdivisions[0])) {
                    if (count(\$data->subdivisions) > 1) {
                        // Use the first listed as the country and second as state
                        // UK -> England -> Winchester
                        \$this->country = \$data->subdivisions[0]->names->en;
                        \$this->region  = \$data->subdivisions[1]->names->en;
                    } else {
                        \$this->region = \$data->subdivisions[0]->names->en;
                    }
                }

                \$this->latitude  = \$data->location->latitude;
                \$this->longitude = \$data->location->longitude;
                \$this->timezone  = \$data->location->time_zone;

                if (isset(\$data->traits->isp)) {
                    \$this->isp = \$data->traits->isp;
                }

                if (isset(\$data->traits->organization)) {
                    \$this->organization = \$data->traits->organization;
                }
            } elseif (null !== \$this->logger) {
                \$this->logger->warning(\x27IP LOOKUP: \x27.\$data->error);
            }
        }
    }

    protected function shouldPerformLookup(): bool
    {
        if (!isset(\$this->ip)) {
            return false;
        }

        \$doNotSellList = new MaxMindDoNotSellList(\$this->coreParametersHelper);

        \$ip = \$this->ip;
        \$doNotSellList->loadList();
        \$ipMatch = array_filter(\$doNotSellList->getList(), fn (\$item): bool => \$doNotSellList->stripCIDR(\$item[\x27value\x27]) == \$ip);

        return !boolval(count(\$ipMatch));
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
        return "@bundles/CoreBundle/IpLookup/AbstractMaxmindLookup.php";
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
        return new Source("", "@bundles/CoreBundle/IpLookup/AbstractMaxmindLookup.php", "/var/www/html/mautic/app/bundles/CoreBundle/IpLookup/AbstractMaxmindLookup.php");
    }
}
