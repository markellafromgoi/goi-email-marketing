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

/* @bundles/CoreBundle/Helper/IpLookupHelper.php */
class __TwigTemplate_cb2c196517bb44b3b4ddb6f45c403f19 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\CoreBundle\\Entity\\IpAddressRepository;
use Mautic\\CoreBundle\\IpLookup\\AbstractLookup;
use Mautic\\LeadBundle\\Tracker\\Factory\\DeviceDetectorFactory\\DeviceDetectorFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class IpLookupHelper
{
    /**
     * @var array
     */
    protected \$doNotTrackIps;

    /**
     * @var array
     */
    protected \$doNotTrackBots;

    /**
     * @var array
     */
    protected \$doNotTrackInternalIps;

    /**
     * @var array
     */
    protected \$trackPrivateIPRanges;

    /**
     * @var string
     */
    private \$realIp;

    private CoreParametersHelper \$coreParametersHelper;

    /**
     * @var array<string, IpAddress>
     */
    private static array \$ipAddresses = [];

    public function __construct(
        protected RequestStack \$requestStack,
        protected EntityManager \$em,
        CoreParametersHelper \$coreParametersHelper,
        private DeviceDetectorFactoryInterface \$deviceDetectorFactory,
        protected ?AbstractLookup \$ipLookup = null,
    ) {
        \$this->doNotTrackIps         = \$coreParametersHelper->get(\x27do_not_track_ips\x27);
        \$this->doNotTrackBots        = \$coreParametersHelper->get(\x27do_not_track_bots\x27);
        \$this->doNotTrackInternalIps = \$coreParametersHelper->get(\x27do_not_track_internal_ips\x27);
        \$this->trackPrivateIPRanges  = \$coreParametersHelper->get(\x27track_private_ip_ranges\x27);
        \$this->coreParametersHelper  = \$coreParametersHelper;
    }

    /**
     * Guess the IP address from current session.
     *
     * @return string
     */
    public function getIpAddressFromRequest()
    {
        \$request = \$this->getRequest();

        if (null !== \$request) {
            \$ipHolders = [
                \x27HTTP_CLIENT_IP\x27,
                \x27HTTP_X_FORWARDED_FOR\x27,
                \x27HTTP_X_FORWARDED\x27,
                \x27HTTP_X_CLUSTER_CLIENT_IP\x27,
                \x27HTTP_FORWARDED_FOR\x27,
                \x27HTTP_FORWARDED\x27,
                \x27REMOTE_ADDR\x27,
            ];

            foreach (\$ipHolders as \$key) {
                if (\$request->server->get(\$key)) {
                    \$ip = trim(\$request->server->get(\$key));

                    if (str_contains(\$ip, \x27,\x27)) {
                        \$ip = \$this->getClientIpFromProxyList(\$ip);
                    }

                    // Validate IP
                    if (null !== \$ip && \$this->ipIsValid(\$ip)) {
                        return \$ip;
                    }
                }
            }
        }

        // if everything else fails
        return \x27127.0.0.1\x27;
    }

    /**
     * Get an IpAddress entity for current session or for passed in IP address.
     *
     * @param string \$ip
     *
     * @return IpAddress
     */
    public function getIpAddress(\$ip = null)
    {
        \$isIpAnonymizationEnabled = (bool) \$this->coreParametersHelper->get(\x27anonymize_ip\x27);

        if (null === \$ip) {
            \$ip = \$this->getIpAddressFromRequest();
        }

        if (empty(\$ip) || !\$this->ipIsValid(\$ip)) {
            // assume local as the ip is empty
            \$ip = \x27127.0.0.1\x27;
        }

        \$this->realIp = \$ip;

        if (\$isIpAnonymizationEnabled) {
            \$ip = \x27*.*.*.*\x27;
        }

        if (!isset(self::\$ipAddresses[\$ip])) {
            /** @var IpAddressRepository \$repo */
            \$repo      = \$this->em->getRepository(IpAddress::class);
            \$ipAddress = \$repo->findOneByIpAddress(\$ip);
            \$saveIp    = (null === \$ipAddress);

            if (null === \$ipAddress) {
                \$ipAddress = new IpAddress();
                \$ipAddress->setIpAddress(\$ip);
            }

            // Ensure the do not track list is inserted
            if (!is_array(\$this->doNotTrackIps)) {
                \$this->doNotTrackIps = [];
            }

            if (!is_array(\$this->doNotTrackBots)) {
                \$this->doNotTrackBots = [];
            }

            if (!is_array(\$this->doNotTrackInternalIps)) {
                \$this->doNotTrackInternalIps = [];
            }

            \$doNotTrack = array_merge(\$this->doNotTrackIps, \$this->doNotTrackInternalIps);

            \$ipAddress->setDoNotTrackList(\$doNotTrack);

            if (\$ipAddress->isTrackable() && \$request = \$this->getRequest()) {
                \$userAgent = \$request->headers->get(\x27User-Agent\x27, \x27\x27);
                foreach (\$this->doNotTrackBots as \$bot) {
                    if (str_contains(\$userAgent, \$bot)) {
                        \$doNotTrack[] = \$ip;
                        \$ipAddress->setDoNotTrackList(\$doNotTrack);
                        break;
                    }
                }

                // second check for bots  https://github.com/matomo-org/device-detector
                \$deviceDetector = \$this->deviceDetectorFactory->create(\$userAgent);
                \$deviceDetector->parse();
                if (\$deviceDetector->isBot()) {
                    \$doNotTrack[] = \$ip;
                    \$ipAddress->setDoNotTrackList(\$doNotTrack);
                }
            }

            \$details = \$ipAddress->getIpDetails();
            if (\$ipAddress->isTrackable() && !\$isIpAnonymizationEnabled && empty(\$details[\x27city\x27])) {
                // Get the IP lookup service

                // Fetch the data
                if (\$this->ipLookup) {
                    \$details = \$this->getIpDetails(\$ip);

                    \$ipAddress->setIpDetails(\$details);

                    // Save new details
                    \$saveIp = true;
                }
            }

            if (\$saveIp) {
                \$repo->saveEntity(\$ipAddress);
            }

            self::\$ipAddresses[\$ip] = \$ipAddress;
        }

        return self::\$ipAddresses[\$ip];
    }

    /**
     * @param string \$ip
     *
     * @return array
     */
    public function getIpDetails(\$ip)
    {
        if (\$this->ipLookup) {
            return \$this->ipLookup->setIpAddress(\$ip)->getDetails();
        }

        return [];
    }

    /**
     * Validates if an IP address if valid.
     */
    public function ipIsValid(\$ip): string|bool
    {
        \$filterFlagNoPrivRange = \$this->trackPrivateIPRanges ? 0 : FILTER_FLAG_NO_PRIV_RANGE;

        return filter_var(
            \$ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6 | \$filterFlagNoPrivRange | FILTER_FLAG_NO_RES_RANGE
        );
    }

    /**
     * Resets cache.
     */
    public function reset(): void
    {
        self::\$ipAddresses = [];
    }

    protected function getClientIpFromProxyList(\$ip)
    {
        // Proxies are included
        \$ips = explode(\x27,\x27, \$ip);
        array_walk(
            \$ips,
            function (&\$val): void {
                \$val = trim(\$val);
            }
        );

        if (\$this->doNotTrackInternalIps) {
            \$ips = array_diff(\$ips, \$this->doNotTrackInternalIps);
        }

        // https://en.wikipedia.org/wiki/X-Forwarded-For
        // X-Forwarded-For: client, proxy1, proxy2
        foreach (\$ips as \$ip) {
            if (\$this->ipIsValid(\$ip)) {
                return \$ip;
            }
        }

        return null;
    }

    /**
     * @return string
     */
    public function getRealIp()
    {
        return \$this->realIp;
    }

    /**
     * Determine if the current request should be tracked.
     *
     * Checks for privacy signals and bot indicators:
     * - HEAD requests (bots/monitoring tools)
     * - Prefetch/prerender requests (browser speculation)
     * - Sec-GPC: 1 (Global Privacy Control - legally required by CCPA)
     * - DNT: 1 (Do Not Track - user preference)
     * - Known bots (existing IP/User-Agent filtering)
     */
    public function isRequestTrackable(): bool
    {
        \$request = \$this->requestStack->getCurrentRequest();

        if (null === \$request) {
            return \$this->getIpAddress()->isTrackable();
        }
\t // Google Image Proxy carve-out: GIP represents a real Gmail user opening an email.
   \t // It sends prefetch-style headers and originates from Google IPs — both would
   \t // otherwise cause a false non-trackable result. Bypass all signal checks for GIP.
   \t if (str_contains((string) \$request->server->get(\x27HTTP_USER_AGENT\x27), \x27GoogleImageProxy\x27)) {
       \t     return true;
   \t }

        // Skip HEAD requests - often used by bots/monitoring tools
        if (\$request->isMethod(\x27HEAD\x27)) {
            return false;
        }

        // Skip prefetch requests (browser prefetching links)
        \$purpose = \$request->headers->get(\x27Purpose\x27) ?? \$request->headers->get(\x27Sec-Purpose\x27);
        if (\$purpose && in_array(strtolower(\$purpose), [\x27prefetch\x27, \x27prerender\x27], true)) {
            return false;
        }

        // Respect privacy signals - Global Privacy Control (legally required in California/CCPA)
        \$secGpc = trim((string) (\$request->headers->get(\x27Sec-GPC\x27) ?? \$request->server->get(\x27HTTP_SEC_GPC\x27)));
        if (\x271\x27 === \$secGpc) {
            return false;
        }

        // Respect Do Not Track header
        \$dnt = trim((string) (\$request->headers->get(\x27DNT\x27) ?? \$request->server->get(\x27HTTP_DNT\x27)));
        if (\x271\x27 === \$dnt) {
            return false;
        }

        // Use existing IP/User-Agent based bot filtering
        return \$this->getIpAddress()->isTrackable();
    }

    private function getRequest(): ?Request
    {
        return \$this->requestStack->getCurrentRequest();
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
        return "@bundles/CoreBundle/Helper/IpLookupHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/IpLookupHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/IpLookupHelper.php");
    }
}
