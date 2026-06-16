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

/* @bundles/CoreBundle/Helper/PrivateAddressChecker.php */
class __TwigTemplate_4bb14413940adbd4580d922ba7773bde extends Template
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

namespace Mautic\\CoreBundle\\Helper;

class PrivateAddressChecker
{
    private const PRIVATE_IP_RANGES = [
        \x2710.0.0.0/8\x27,      // RFC1918
        \x27172.16.0.0/12\x27,   // RFC1918
        \x27192.168.0.0/16\x27,  // RFC1918
        \x27127.0.0.0/8\x27,     // Localhost
        \x27169.254.0.0/16\x27,  // Link-local
        \x27fc00::/7\x27,        // Unique local address
        \x27fe80::/10\x27,       // Link-local address
        \x27::1/128\x27,         // Localhost IPv6
    ];

    /** @var array<string> */
    private array \$allowedPrivateAddresses = [];

    /**
     * @param callable|null \$dnsResolver
     */
    public function __construct(
        private \$dnsResolver = null,
    ) {
        \$this->dnsResolver = \$dnsResolver ?? \x27gethostbynamel\x27;
    }

    /**
     * @param array<string> \$allowedPrivateAddresses
     */
    public function setAllowedPrivateAddresses(array \$allowedPrivateAddresses): PrivateAddressChecker
    {
        \$this->allowedPrivateAddresses = \$allowedPrivateAddresses;

        return \$this;
    }

    public function isPrivateUrl(string \$url): bool
    {
        \$parsedUrl = parse_url(\$url);

        if (false === \$parsedUrl || !isset(\$parsedUrl[\x27host\x27])) {
            throw new \\InvalidArgumentException(\x27Invalid URL format\x27);
        }

        \$host = strtolower(\$parsedUrl[\x27host\x27]);

        if (\x27localhost\x27 === \$host) {
            return true;
        }

        // Handle IPv6 addresses with brackets
        if (str_starts_with(\$host, \x27[\x27) && str_ends_with(\$host, \x27]\x27)) {
            \$ip = substr(\$host, 1, -1); // Remove brackets

            return \$this->isPrivateIp(\$ip);
        }

        if (!filter_var(\$host, FILTER_VALIDATE_IP)) {
            \$ips = \$this->resolveHostName(\$host);
            foreach (\$ips as \$ip) {
                if (\$this->isPrivateIp(\$ip)) {
                    return true;
                }
            }

            return false;
        }

        return \$this->isPrivateIp(\$host);
    }

    public function isPrivateIp(string \$ip): bool
    {
        // Remove zone index if present
        if ((\$pos = strpos(\$ip, \x27%\x27)) !== false) {
            \$ip = substr(\$ip, 0, \$pos);
        }

        \$binaryIp = @inet_pton(\$ip);
        if (false === \$binaryIp) {
            return false;
        }

        foreach (self::PRIVATE_IP_RANGES as \$range) {
            [\$networkIp, \$netmask] = explode(\x27/\x27, \$range);

            \$binaryNetwork = @inet_pton(\$networkIp);
            if (false === \$binaryNetwork) {
                continue;
            }

            \$maskLen  = (int) \$netmask;
            \$numBytes = (int) (\$maskLen / 8);
            \$numBits  = \$maskLen % 8;

            if (substr(\$binaryIp, 0, \$numBytes) !== substr(\$binaryNetwork, 0, \$numBytes)) {
                continue;
            }

            if (\$numBits > 0) {
                \$mask = 0xFF << (8 - \$numBits);
                if ((ord(\$binaryIp[\$numBytes]) & \$mask) !== (ord(\$binaryNetwork[\$numBytes]) & \$mask)) {
                    continue;
                }
            }

            return true;
        }

        return false;
    }

    /**
     * Checks if the given URL is allowed based on the allowed private addresses list.
     * Returns true if the URL is either public or in the allowed private addresses list.
     */
    public function isAllowedUrl(string \$url): bool
    {
        try {
            // If it\x27s not a private URL, it\x27s allowed
            if (!\$this->isPrivateUrl(\$url)) {
                return true;
            }

            // If no allowed private addresses are set, all private URLs are forbidden
            if (empty(\$this->allowedPrivateAddresses)) {
                return false;
            }

            \$parsedUrl = parse_url(\$url);
            if (!isset(\$parsedUrl[\x27host\x27])) {
                throw new \\InvalidArgumentException(\x27Invalid URL format\x27);
            }

            \$host = strtolower(\$parsedUrl[\x27host\x27]);

            // Check if the host is directly in allowed addresses
            if (in_array(\$host, \$this->allowedPrivateAddresses, true)) {
                return true;
            }

            // Handle IPv6 addresses with brackets
            if (str_starts_with(\$host, \x27[\x27) && str_ends_with(\$host, \x27]\x27)) {
                \$host = substr(\$host, 1, -1); // Remove brackets
            }

            // If the host is an IP address, check if it\x27s in allowed addresses
            if (filter_var(\$host, FILTER_VALIDATE_IP)) {
                return in_array(\$host, \$this->allowedPrivateAddresses, true);
            }

            \$ips = \$this->resolveHostName(\$host);

            foreach (\$ips as \$ip) {
                if (in_array(\$ip, \$this->allowedPrivateAddresses, true)) {
                    return true;
                }
            }

            return false;
        } catch (\\Exception \$e) {
            throw new \\InvalidArgumentException(\x27URL validation failed: \x27.\$e->getMessage());
        }
    }

    /**
     * Resolves the given hostname to an array of IP addresses.
     *
     * @return array<string> List of resolved IPv4/IPv6 addresses
     */
    private function resolveHostName(string \$host): array
    {
        \$ips = (\$this->dnsResolver)(\$host);
        if (false === \$ips) {
            throw new \\InvalidArgumentException(\"Could not resolve hostname {\$host}\");
        }

        return \$ips;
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
        return "@bundles/CoreBundle/Helper/PrivateAddressChecker.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/PrivateAddressChecker.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/PrivateAddressChecker.php");
    }
}
