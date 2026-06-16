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

/* @bundles/EmailBundle/MonitoredEmail/Processor/Address.php */
class __TwigTemplate_687dc50b9823c0674fac1e13df78ed77 extends Template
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

namespace Mautic\\EmailBundle\\MonitoredEmail\\Processor;

class Address
{
    /**
     * @param string \$addresses String of email address from an email header
     */
    public static function parseList(\$addresses): array
    {
        \$results         = [];
        \$parsedAddresses = imap_rfc822_parse_adrlist(\$addresses, \x27default.domain.name\x27);
        foreach (\$parsedAddresses as \$parsedAddress) {
            if (
                isset(\$parsedAddress->host)
                && \x27.SYNTAX-ERROR.\x27 != \$parsedAddress->host
                && \x27default.domain.name\x27 != \$parsedAddress->host
            ) {
                \$email           = \$parsedAddress->mailbox.\x27@\x27.\$parsedAddress->host;
                \$name            = \$parsedAddress->personal ?? null;
                \$results[\$email] = \$name;
            }
        }

        return \$results;
    }

    public static function parseAddressForStatHash(\$address): ?string
    {
        if (preg_match(\x27#^(.*?)\\+(.*?)@(.*?)\$#\x27, \$address, \$parts)) {
            if (strstr(\$parts[2], \x27_\x27)) {
                // Has an ID hash so use it to find the lead
                [\$ignore, \$hashId] = explode(\x27_\x27, \$parts[2]);

                return \$hashId;
            }
        }

        return null;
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
        return "@bundles/EmailBundle/MonitoredEmail/Processor/Address.php";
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
        return new Source("", "@bundles/EmailBundle/MonitoredEmail/Processor/Address.php", "/var/www/html/mautic/app/bundles/EmailBundle/MonitoredEmail/Processor/Address.php");
    }
}
