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

/* @bundles/PluginBundle/Helper/oAuthHelper.php */
class __TwigTemplate_33f9d0cb4e6f3ace7a977a4c5ba58402 extends Template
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

namespace Mautic\\PluginBundle\\Helper;

use Mautic\\PluginBundle\\Integration\\UnifiedIntegrationInterface;
use Symfony\\Component\\HttpFoundation\\Request;

/**
 * Portions modified from https://code.google.com/p/simple-php-oauth/.
 */
class oAuthHelper
{
    private \$clientId;

    private \$clientSecret;

    private \$accessToken;

    private \$accessTokenSecret;

    private \$callback;

    private \$settings;

    public function __construct(
        UnifiedIntegrationInterface \$integration,
        private ?Request \$request = null,
        \$settings = [],
    ) {
        \$clientId                = \$integration->getClientIdKey();
        \$clientSecret            = \$integration->getClientSecretKey();
        \$keys                    = \$integration->getDecryptedApiKeys();
        \$this->clientId          = \$keys[\$clientId] ?? null;
        \$this->clientSecret      = \$keys[\$clientSecret] ?? null;
        \$authToken               = \$integration->getAuthTokenKey();
        \$this->accessToken       = \$keys[\$authToken] ?? \x27\x27;
        \$this->accessTokenSecret = \$settings[\x27token_secret\x27] ?? \x27\x27;
        \$this->callback          = \$integration->getAuthCallbackUrl();
        \$this->settings          = \$settings;
    }

    public function getAuthorizationHeader(\$url, \$parameters, \$method): array
    {
        // Get standard OAuth headers
        \$headers = \$this->getOauthHeaders();

        if (!empty(\$this->settings[\x27include_verifier\x27]) && \$this->request && \$this->request->query->has(\x27oauth_verifier\x27)) {
            \$headers[\x27oauth_verifier\x27] = \$this->request->query->get(\x27oauth_verifier\x27);
        }

        if (!empty(\$this->settings[\x27query\x27])) {
            // Include query in the base string if appended
            \$parameters = array_merge(\$parameters, \$this->settings[\x27query\x27]);
        }

        if (!empty(\$this->settings[\x27double_encode_basestring_parameters\x27])) {
            // Parameters must be encoded before going through buildBaseString
            array_walk(\$parameters, function (&\$val, \$key, \$oauth): void {
                \$val = \$oauth->encode(\$val);
            }, \$this);
        }

        \$signature = array_merge(\$headers, \$parameters);

        \$base_info                  = \$this->buildBaseString(\$url, \$method, \$signature);
        \$composite_key              = \$this->getCompositeKey();
        \$headers[\x27oauth_signature\x27] = base64_encode(hash_hmac(\x27sha1\x27, \$base_info, \$composite_key, true));

        return [\$this->buildAuthorizationHeader(\$headers), \x27Expect:\x27];
    }

    /**
     * Get composite key for OAuth 1 signature signing.
     */
    private function getCompositeKey(): string
    {
        if (strlen(\$this->accessTokenSecret) > 0) {
            \$composite_key = \$this->encode(\$this->clientSecret).\x27&\x27.\$this->encode(\$this->accessTokenSecret);
        } else {
            \$composite_key = \$this->encode(\$this->clientSecret).\x27&\x27;
        }

        return \$composite_key;
    }

    /**
     * Get OAuth 1.0 Headers.
     */
    private function getOauthHeaders(): array
    {
        \$oauth = [
            \x27oauth_consumer_key\x27     => \$this->clientId,
            \x27oauth_nonce\x27            => \$this->generateNonce(),
            \x27oauth_signature_method\x27 => \x27HMAC-SHA1\x27,
            \x27oauth_timestamp\x27        => time(),
            \x27oauth_version\x27          => \x271.0\x27,
        ];

        if (empty(\$this->settings[\x27authorize_session\x27]) && !empty(\$this->accessToken)) {
            \$oauth[\x27oauth_token\x27] = \$this->accessToken;
        } elseif (!empty(\$this->settings[\x27request_token\x27])) {
            // OAuth1.a access_token request that requires the retrieved request_token to be appended
            \$oauth[\x27oauth_token\x27] = \$this->settings[\x27request_token\x27];
        }

        if (!empty(\$this->settings[\x27append_callback\x27]) && !empty(\$this->callback)) {
            \$oauth[\x27oauth_callback\x27] = urlencode(\$this->callback);
        }

        return \$oauth;
    }

    /**
     * Build base string for OAuth 1 signature signing.
     */
    private function buildBaseString(\$baseURI, \$method, \$params): string
    {
        \$r = \$this->normalizeParameters(\$params);

        return \$method.\x27&\x27.\$this->encode(\$baseURI).\x27&\x27.\$this->encode(\$r);
    }

    /**
     * Build header for OAuth 1 authorization.
     */
    private function buildAuthorizationHeader(\$oauth): string
    {
        \$r      = \x27Authorization: OAuth \x27;
        \$values = \$this->normalizeParameters(\$oauth, true, true);

        return \$r.implode(\x27, \x27, \$values);
    }

    /**
     * Normalize parameters.
     *
     * @param bool \$encode
     * @param bool \$returnarray
     *
     * @return string|array<string,string>
     */
    private function normalizeParameters(\$parameters, \$encode = false, \$returnarray = false, \$normalized = [], \$key = \x27\x27)
    {
        // Sort by key
        ksort(\$parameters);

        foreach (\$parameters as \$k => \$v) {
            if (is_array(\$v)) {
                \$normalized = \$this->normalizeParameters(\$v, \$encode, true, \$normalized, \$k);
            } else {
                if (\$key) {
                    // Multidimensional array; using foo=baz&foo=bar rather than foo[bar]=baz&foo[baz]=bar as this is
                    // what the server expects when creating the signature
                    \$k = \$key;
                }
                if (\$encode) {
                    \$normalized[] = \$this->encode(\$k).\x27=\"\x27.\$this->encode(\$v).\x27\"\x27;
                } else {
                    \$normalized[] = \$k.\x27=\x27.\$v;
                }
            }
        }

        return \$returnarray ? \$normalized : implode(\x27&\x27, \$normalized);
    }

    /**
     * Returns an encoded string according to the RFC3986.
     */
    public function encode(\$string): string
    {
        return str_replace(\x27%7E\x27, \x27~\x27, rawurlencode(\$string));
    }

    /**
     * OAuth1.0 nonce generator.
     *
     * @param int \$bits
     */
    private function generateNonce(\$bits = 64): string
    {
        \$result          = \x27\x27;
        \$accumulatedBits = 0;
        \$random          = mt_getrandmax();
        for (\$totalBits = 0; 0 != \$random; \$random >>= 1) {
            ++\$totalBits;
        }
        \$usableBits = intval(\$totalBits / 8) * 8;

        while (\$accumulatedBits < \$bits) {
            \$bitsToAdd = min(\$totalBits - \$usableBits, \$bits - \$accumulatedBits);
            if (0 != \$bitsToAdd % 4) {
                // add bits in whole increments of 4
                \$bitsToAdd += 4 - \$bitsToAdd % 4;
            }

            // isolate leftmost \$bits_to_add from mt_rand() result
            \$moreBits = mt_rand() & ((1 << \$bitsToAdd) - 1);

            // format as hex (this will be safe)
            \$format_string = \x27%0\x27.(\$bitsToAdd / 4).\x27x\x27;
            \$result .= sprintf(\$format_string, \$moreBits);
            \$accumulatedBits += \$bitsToAdd;
        }

        return \$result;
    }

    /**
     * @param string[] \$data
     *
     * @return string[]
     */
    public static function sanitizeHeaderData(array \$data): array
    {
        foreach (\$data as &\$value) {
            if (preg_match(\x27/Authorization:\\s+(Bearer|Basic)\\s+(\\S+)/\x27, \$value, \$match)) {
                \$value = sprintf(\x27Authorization: %s %s\x27, \$match[1], \x27[REDACTED]\x27);
            }
        }

        return \$data;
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
        return "@bundles/PluginBundle/Helper/oAuthHelper.php";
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
        return new Source("", "@bundles/PluginBundle/Helper/oAuthHelper.php", "/var/www/html/mautic/app/bundles/PluginBundle/Helper/oAuthHelper.php");
    }
}
