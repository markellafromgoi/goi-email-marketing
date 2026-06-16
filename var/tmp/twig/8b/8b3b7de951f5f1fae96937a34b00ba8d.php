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

/* @bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Definition/Category.php */
class __TwigTemplate_862f8a49bdbe0decced2864bf34e1c90 extends Template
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

namespace Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Definition;

final class Category
{
    /**
     * Message rejected due to spam or anti-abuse filters (e.g., sender blocked, spam detected, blacklists).
     */
    public const ANTISPAM       = \x27antispam\x27;

    /**
     * Message is an auto-reply (e.g., out of office, vacation response).
     */
    public const AUTOREPLY      = \x27autoreply\x27;

    /**
     * Concurrent delivery issues (e.g., too many connections or sessions).
     */
    public const CONCURRENT     = \x27concurrent\x27;

    /**
     * Message rejected due to content issues (e.g., invalid MIME, message structure, or content policy).
     */
    public const CONTENT_REJECT = \x27content_reject\x27;

    /**
     * Message rejected due to command or protocol errors (e.g., relay not permitted, authentication failed).
     */
    public const COMMAND_REJECT = \x27command_reject\x27;

    /**
     * Internal server error or misconfiguration (e.g., I/O error, system config error).
     */
    public const INTERNAL_ERROR = \x27internal_error\x27;

    /**
     * Temporary delivery failure, message may be retried (e.g., system busy, resources unavailable).
     */
    public const DEFER          = \x27defer\x27;

    /**
     * Delivery delayed, message not yet permanently failed (e.g., delivery temporarily suspended).
     */
    public const DELAYED        = \x27delayed\x27;

    /**
     * DNS configuration loop detected (e.g., MX points back to sender, mail loop).
     */
    public const DNS_LOOP       = \x27dns_loop\x27;

    /**
     * DNS or domain-related failure (e.g., host unknown, domain not found, no route to host).
     */
    public const DNS_UNKNOWN    = \x27dns_unknown\x27;

    /**
     * Recipient\x27s mailbox is full or over quota.
     */
    public const FULL           = \x27full\x27;

    /**
     * Recipient account is inactive, suspended, expired, or closed due to inactivity.
     */
    public const INACTIVE       = \x27inactive\x27;

    /**
     * Message rejected due to non-Latin characters or encoding issues.
     */
    public const LATIN_ONLY     = \x27latin_only\x27;

    /**
     * Other or uncategorized bounce reason.
     */
    public const OTHER          = \x27other\x27;

    /**
     * Message rejected due to size limits (e.g., message too large, exceeds system limit).
     */
    public const OVERSIZE       = \x27oversize\x27;

    /**
     * Out of office or auto-reply.
     */
    public const OUTOFOFFICE    = \x27outofoffice\x27;

    /**
     * Unknown recipient or address (e.g., user unknown, invalid address, not listed).
     */
    public const UNKNOWN        = \x27unknown\x27;

    /**
     * Bounce reason could not be recognized or parsed.
     */
    public const UNRECOGNIZED   = \x27unrecognized\x27;

    /**
     * Message rejected by recipient (e.g., user refused, sender not allowed).
     */
    public const USER_REJECT    = \x27user_reject\x27;

    /**
     * Warning or non-fatal issue (e.g., soft bounce, warning notification).
     */
    public const WARNING        = \x27warning\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Definition/Category.php";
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
        return new Source("", "@bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Definition/Category.php", "/var/www/html/mautic/app/bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Definition/Category.php");
    }
}
